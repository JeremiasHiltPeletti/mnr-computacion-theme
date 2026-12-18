#!/bin/bash
# Builds mnr-theme.zip next to the theme folder, ready for
# Appearance → Themes → Upload Theme.
# The archive's top folder is always "mnr" (the theme slug WordPress installs
# it under), whatever the local folder is called. src/ and tools/ are left out
# because the server only needs the built dist/.
set -e
THEME_DIR="$(cd "$(dirname "$0")/.." && pwd)"
OUT="$(dirname "$THEME_DIR")/mnr-theme.zip"
STAGE="$(mktemp -d)"
trap 'rm -rf "$STAGE"' EXIT
ln -s "$THEME_DIR" "$STAGE/mnr"   # zip follows symlinks, so files are stored under mnr/.
rm -f "$OUT"
(cd "$STAGE" && zip -rq "$OUT" mnr -x 'mnr/src/*' 'mnr/tools/*' 'mnr/.git*' 'mnr/RENAME_MAP.md' '*/__pycache__/*' '*.DS_Store')
echo "Done: $OUT ($(du -h "$OUT" | cut -f1))"
