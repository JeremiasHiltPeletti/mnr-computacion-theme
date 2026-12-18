#!/usr/bin/env python3
"""
MNR theme build
===============
Hand-edited sources:

    src/css/site.css + src/css/home.css     (styles)
    src/js/*.js                             (readable scripts)
    *.php                                   (templates)

After changing any of them, run from the theme folder:

    python3 tools/build.py

Output (all in dist/, which is what the deployed theme uses):

  1. dist/css/<template>.css: the CSS for each template (home, services,
     service, quote, contact, works, generic), purged of rules whose
     classes/ids appear neither in that template's PHP (plus header.php,
     footer.php and the helpers in inc/template-tags.php) nor in the scripts
     it loads, then minified. inc/head.php inlines it in <head> as <style>
     blocks of up to 32 KB, separated here by the /*--*/ marker.
  2. dist/fonts.html: a <script> that registers the subset fonts from base64
     with FontFace (no font swap flash), plus a <noscript> fallback. The theme
     URL is written as %THEME_URI% and replaced by PHP.
  3. dist/js/<name>.min.js: the scripts, minified with esbuild.

Idempotent: safe to run any number of times.
"""
import base64, io, json, os, re, shutil, subprocess, sys

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))

# PHP files that render markup shared by every page.
COMMON = ['header.php', 'footer.php', 'inc/template-tags.php', 'inc/legal.php']
# Template key -> (its own PHP files, extra CSS, scripts it loads)
TEMPLATES = {
    'home':     (['front-page.php'], ['src/css/home.css'], ['site']),
    'services': (['page-services.php'], [], ['site']),
    'service':  (['single-mnr_service.php'], [], ['site']),
    'quote':    (['page-quote.php'], [], ['icons', 'site', 'quote']),
    'contact':  (['page-contact.php'], [], ['site']),
    'works':    (['page-works.php'], [], ['site', 'works']),
    'generic':  (['page.php', 'index.php', '404.php'], [], ['site']),
}
SPLIT = '/*--*/'

# ----------------------------------------------------------------------- CSS

def minify(css):
    css = re.sub(r"/\*.*?\*/", "", css, flags=re.S)
    keep = []
    def stash(m):
        keep.append(m.group(0)); return f"\0{len(keep)-1}\0"
    css = re.sub(r'"(?:\\.|[^"\\])*"|\'(?:\\.|[^\'\\])*\'|url\([^)]*\)', stash, css)
    css = re.sub(r"\s+", " ", css)
    css = re.sub(r"\s*([{};,>])\s*", r"\1", css)
    css = css.replace(";}", "}")
    css = re.sub(r"\0(\d+)\0", lambda m: keep[int(m.group(1))], css)
    return css.strip()

def blocks(css):
    """Split CSS into top-level (prelude, body) pairs; body is None for statements."""
    out, i, n = [], 0, len(css)
    while i < n:
        j = css.find('{', i)
        if j < 0:
            rest = css[i:].strip()
            if rest: out.append((rest, None))
            break
        semi = css.find(';', i)
        if 0 <= semi < j and css[i:semi].strip().startswith('@'):
            out.append((css[i:semi + 1].strip(), None)); i = semi + 1; continue
        depth, k = 1, j + 1
        while k < n and depth:
            c = css[k]
            if c == '{': depth += 1
            elif c == '}': depth -= 1
            elif c in '"\'':
                k = css.find(c, k + 1)
            k += 1
        out.append((css[i:j].strip(), css[j + 1:k - 1]))
        i = k
    return out

def split_selectors(sel):
    parts, depth, cur = [], 0, ''
    for c in sel:
        if c in '([': depth += 1
        elif c in ')]': depth -= 1
        if c == ',' and depth == 0:
            parts.append(cur); cur = ''
        else:
            cur += c
    parts.append(cur)
    return [p.strip() for p in parts if p.strip()]

def strip_pseudo_args(sel, funcs=(':not', ':is', ':where')):
    """Drop :not()/:is()/:where() and their arguments: they never make a selector dead."""
    for f in funcs:
        while True:
            i = sel.find(f + '(')
            if i < 0: break
            depth, k = 0, i + len(f)
            while k < len(sel):
                if sel[k] == '(': depth += 1
                elif sel[k] == ')':
                    depth -= 1
                    if depth == 0: break
                k += 1
            sel = sel[:i] + sel[k + 1:]
    return sel

def selector_used(sel, tokens, prefixes):
    """True if every class, id and attribute name in the selector appears in the sources."""
    s = strip_pseudo_args(sel)
    s = re.sub(r'\[[^\]]*\]', lambda m: ' ' if re.match(r'\[([\w-]+)', m.group(0)) and
               re.match(r'\[([\w-]+)', m.group(0)).group(1) in tokens else ' .__never__', s)
    for name in re.findall(r'[.#]([A-Za-z_][\w-]*)', s.replace('\\:', ':')):
        if name in tokens or any(name.startswith(p) for p in prefixes):
            continue
        return False
    return True

def purge(css, tokens, prefixes):
    out = []
    for prelude, body in blocks(css):
        if body is None:
            out.append(prelude); continue
        if prelude.startswith(('@media', '@supports', '@layer', '@container')):
            inner = purge(body, tokens, prefixes)
            if inner.strip(): out.append(prelude + '{' + inner + '}')
            continue
        if prelude.startswith('@'):
            out.append(prelude + '{' + body + '}'); continue
        used = [s for s in split_selectors(prelude) if selector_used(s, tokens, prefixes)]
        if used:
            out.append(','.join(used) + '{' + body + '}')
    return ''.join(out)

def strip_noise(text):
    """Drop comments and PHP variable names before collecting tokens.

    Only markup and string literals can produce a class or id, so comments
    ("the reviews grid…") and variables ($gallery) must not keep CSS rules alive.
    """
    text = re.sub(r'/\*.*?\*/|<!--.*?-->', ' ', text, flags=re.S)
    # A PHP // comment ends at the line break or at ?>, whichever comes first.
    text = re.sub(r'(?<![:\w"\'\\])//(?:(?!\?>)[^\n])*', ' ', text)
    return re.sub(r'\$\w+', ' ', text)

def collect_tokens(texts):
    """Every identifier-like word in the sources, plus string prefixes concatenated in JS ('is-' + x)."""
    tokens, prefixes = set(), set()
    for t in map(strip_noise, texts):
        tokens.update(re.findall(r'[A-Za-z_][\w-]*', t))
        prefixes.update(re.findall(r'[\'"]([A-Za-z_][\w-]*[-_])[\'"]\s*\+', t))
    return tokens, prefixes

def chunk(css, max_size=32 * 1024):
    """Join rules into chunks of at most max_size, separated by SPLIT."""
    parts, current = [], ''
    for prelude, body in blocks(css):
        rule = prelude if body is None else prelude + '{' + body + '}'
        if current and len(current) + len(rule) > max_size:
            parts.append(current); current = ''
        current += rule
    if current:
        parts.append(current)
    return SPLIT.join(parts)

# --------------------------------------------------------------------- Fonts

WEB_FAMILIES = ('Archivo', 'Public Sans')

def extract_fonts(css):
    """Remove @font-face rules from the CSS and build the FontFace script + <noscript>."""
    rules, defs, fallback = [], [], []
    def replace(m):
        rule, family = m.group(0), m.group(1)
        if family not in WEB_FAMILIES:
            fallback.append(rule); return ''
        url = re.search(r"url\(['\"]?(?:\.\./)?(assets/fonts/[\w-]+\.woff2)", rule)
        weight = re.search(r"font-weight:\s*([\d ]+)", rule)
        path = os.path.join(ROOT, url.group(1)) if url else ''
        if not url or not os.path.isfile(path):
            return rule
        b64 = base64.b64encode(open(path, 'rb').read()).decode('ascii')
        defs.append([family, b64, (weight.group(1).strip() if weight else '400')])
        rules.append(rule.replace("url('../assets/", "url('%THEME_URI%/assets/"))
        return ''
    css = re.sub(r"@font-face\s*\{[^}]*?font-family:\s*['\"]([^'\"]+)['\"][^}]*\}", replace, css)
    script = ("<script>(function(){if(!window.FontFace||!document.fonts)return;"
              "function b(s){var r=atob(s),u=new Uint8Array(r.length);for(var i=0;i<r.length;i++)u[i]=r.charCodeAt(i);return u.buffer}"
              + json.dumps(defs, separators=(',', ':')) +
              ".forEach(function(f){try{document.fonts.add(new FontFace(f[0],b(f[1]),{weight:f[2],style:'normal',display:'swap'}))}catch(e){}})})()</script>")
    noscript = "<noscript><style>" + "".join(rules + fallback) + "</style></noscript>"
    return css, script + noscript

# ------------------------------------------------------------------------ JS

def esbuild_cmd():
    local = os.environ.get('ESBUILD')
    if local and os.path.exists(local):
        return [local]
    for cand in (['esbuild'], ['npx', '--yes', 'esbuild@0.24.0']):
        if shutil.which(cand[0]):
            return cand
    return None

def minify_js():
    cmd = esbuild_cmd()
    os.makedirs(os.path.join(ROOT, 'dist/js'), exist_ok=True)
    for f in sorted(os.listdir(os.path.join(ROOT, 'src/js'))):
        if not f.endswith('.js'):
            continue
        src = os.path.join(ROOT, 'src/js', f)
        dst = os.path.join(ROOT, 'dist/js', f[:-3] + '.min.js')
        if cmd:
            r = subprocess.run(cmd + [src, '--minify', '--target=es2017', '--legal-comments=none',
                                      f'--outfile={dst}', '--log-level=warning'], capture_output=True, text=True)
            if r.returncode == 0:
                print(f'  ✓ dist/js/{f[:-3]}.min.js  {os.path.getsize(dst) / 1024:.1f} KB')
                continue
            print('  ⚠  esbuild failed on', f, r.stderr.strip()[:300])
        shutil.copy(src, dst)
        print(f'  ⚠  dist/js/{f[:-3]}.min.js NOT minified (esbuild not found)')

# ---------------------------------------------------------------------- main

def read(rel):
    return io.open(os.path.join(ROOT, rel), encoding='utf-8').read()

def main():
    os.makedirs(os.path.join(ROOT, 'dist/css'), exist_ok=True)
    minify_js()
    base = read('src/css/site.css')
    common = [read(f) for f in COMMON]
    fonts = None
    for name, (files, extra, scripts) in TEMPLATES.items():
        css = base + ''.join('\n' + read(e) for e in extra)
        texts = common + [read(a) for a in files] + [read(f'src/js/{s}.js') for s in scripts]
        tokens, prefixes = collect_tokens(texts)
        before = len(minify(css))
        css = minify(purge(minify(css), tokens, prefixes))
        css, f = extract_fonts(css)
        fonts = fonts or f
        io.open(os.path.join(ROOT, f'dist/css/{name}.css'), 'w', encoding='utf-8').write(chunk(css))
        print("  ✓ dist/css/%-14s CSS %5.1f → %5.1f KB" % (name + '.css', before / 1024, len(css) / 1024))
    io.open(os.path.join(ROOT, 'dist/fonts.html'), 'w', encoding='utf-8').write(fonts)
    print('  ✓ dist/fonts.html  %.1f KB' % (len(fonts) / 1024))
    print('Done.')

if __name__ == '__main__':
    sys.exit(main())
