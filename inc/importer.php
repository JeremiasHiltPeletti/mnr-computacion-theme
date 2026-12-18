<?php
/**
 * Initial content importer: loads everything from the static site into WordPress
 * (services, works, reviews, FAQs, pages, settings, prices and the photos into
 * the media library). Source data lives in seed/.
 *
 * Ways to run it:
 *   - Admin: Tools → Importar contenido inicial. Handles ONE file per request
 *     (each photo generates its variants) to stay under shared-hosting time and
 *     memory limits. If it stops, pressing the button again resumes: anything
 *     already imported is skipped.
 *   - WP-CLI: wp mnr import [--force]
 *
 * Safe to repeat: existing content is neither duplicated nor overwritten
 * (except with "force", which restores the original texts).
 *
 * @package mnr
 */

defined( 'ABSPATH' ) || exit;

/** Decoded seed/content.json. */
function mnr_seed() {
	static $data = null;
	if ( null === $data ) {
		$data = json_decode( (string) file_get_contents( MNR_DIR . '/seed/content.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme file.
	}
	return $data;
}

/**
 * Alt texts for the seed photos (taken from the static site).
 *
 * @return array file => alt
 */
function mnr_seed_alts() {
	$data = mnr_seed();
	$alts = array(
		'hero.webp'   => 'Técnico de MNR Computación, con guantes, colocando un procesador en una motherboard sobre el banco de trabajo',
		'taller.webp' => 'Banco de trabajo del taller con tres monitores, estación de soldadura, fuente de laboratorio, multímetro y manta antiestática azul',
		'svc4.webp'   => 'Cámaras de seguridad',
	);
	foreach ( $data['services'] as $s ) {
		$alts[ $s['photo'] ]   = $alts[ $s['photo'] ] ?? $s['photo_alt'];
		$alts[ $s['photo_a'] ] = $s['photo_a_alt'];
		$alts[ $s['photo_b'] ] = $s['photo_b_alt'];
		if ( ! empty( $s['home'] ) ) {
			$alts[ $s['home']['photo'] ] = $s['home']['alt'];
		} elseif ( ! empty( $s['card'] ) ) {
			$alts[ $s['card']['photo'] ] = $alts[ $s['card']['photo'] ] ?? $s['card']['alt'];
		}
	}
	$alts['sv-camaras-main.webp'] = 'Cámara de seguridad instalada bajo el alero de un comercio';
	foreach ( $data['works'] as $w ) {
		$alts[ $w['file'] ] = $w['title'];
	}
	return $alts;
}

/**
 * Step list: one photo or PDF per step, then the content as the last step.
 *
 * @return array
 */
function mnr_import_steps() {
	$steps = array();
	foreach ( glob( MNR_DIR . '/seed/photos/*.webp' ) as $f ) {
		$steps[] = array( 'media', 'photos/' . basename( $f ) );
	}
	foreach ( mnr_seed()['works'] as $w ) {
		$steps[] = array( 'media', 'works/' . $w['file'] );
	}
	foreach ( glob( MNR_DIR . '/seed/*.pdf' ) as $f ) {
		$steps[] = array( 'media', basename( $f ) );
	}
	$steps[] = array( 'content', '' );
	return $steps;
}

/**
 * Attachment ID imported from a seed file (0 if not imported yet).
 *
 * @param string $file File name (folder is ignored).
 * @return int
 */
function mnr_seed_attachment( $file ) {
	if ( ! $file ) {
		return 0;
	}
	$q = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_mnr_seed', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- admin-only import lookup.
			'meta_value'     => basename( $file ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- admin-only import lookup.
		)
	);
	return $q ? (int) $q[0] : 0;
}

/**
 * Imports a file from seed/ into the media library.
 *
 * @param string $rel Path inside seed/.
 * @return string Log line.
 * @throws Exception When the sideload fails.
 */
function mnr_import_media( $rel ) {
	$file = basename( $rel );
	if ( mnr_seed_attachment( $file ) ) {
		return "ya estaba: $file";
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = wp_tempnam( $file );
	copy( MNR_DIR . '/seed/' . $rel, $tmp );
	$title = mnr_seed_alts()[ $file ] ?? preg_replace( '/\.\w+$/', '', $file );
	$id    = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), 0, $title );
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged, WordPress.WP.AlternativeFunctions.unlink_unlink -- temp file may already be gone.
		throw new Exception( "no se pudo importar $file: " . $id->get_error_message() );
	}
	update_post_meta( $id, '_mnr_seed', $file );
	if ( isset( mnr_seed_alts()[ $file ] ) ) {
		update_post_meta( $id, '_wp_attachment_image_alt', mnr_seed_alts()[ $file ] );
	}
	return "importado: $file";
}

/**
 * Finds a seeded post by its seed key, or creates it.
 *
 * @param string $type  Post type.
 * @param string $key   Unique seed key (stored in _mnr_seed).
 * @param array  $data  Arguments for wp_insert_post().
 * @param bool   $force Overwrite when it already exists.
 * @return array [ id, is_new_or_updated ]
 * @throws Exception When the insert fails.
 */
function mnr_seed_post( $type, $key, $data, $force ) {
	$q = get_posts(
		array(
			'post_type'      => $type,
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_mnr_seed', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- admin-only import lookup.
			'meta_value'     => $key,        // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- admin-only import lookup.
		)
	);
	if ( $q && ! $force ) {
		return array( (int) $q[0], false );
	}
	$data += array( 'post_type' => $type, 'post_status' => 'publish' );
	if ( $q ) {
		$data['ID'] = (int) $q[0];
	}
	$id = wp_insert_post( wp_slash( $data ), true );
	if ( is_wp_error( $id ) ) {
		throw new Exception( $id->get_error_message() );
	}
	update_post_meta( $id, '_mnr_seed', $key );
	return array( (int) $id, true );
}

/**
 * Saves a post's _mnr_* fields.
 *
 * @param int   $id     Post ID.
 * @param array $fields field => value (empty values delete the meta).
 */
function mnr_seed_meta( $id, $fields ) {
	foreach ( $fields as $k => $v ) {
		if ( '' === $v || null === $v || array() === $v ) {
			delete_post_meta( $id, "_mnr_$k" );
		} else {
			update_post_meta( $id, "_mnr_$k", wp_slash( $v ) );
		}
	}
}

/**
 * Creates services, works, reviews, FAQs, pages, settings and prices.
 *
 * @param bool $force Restore the original texts even if they already exist.
 * @return string Summary.
 */
function mnr_import_content( $force = false ) {
	$data = mnr_seed();
	$att  = 'mnr_seed_attachment';
	$log  = array();

	// Work categories, in the order the filters show them. Term slugs are public URLs: keep Spanish.
	foreach ( array( 'computacion' => 'Computación', 'celulares' => 'Celulares', 'camaras' => 'Cámaras de seguridad' ) as $slug => $name ) {
		if ( ! term_exists( $slug, 'mnr_work_category' ) ) {
			wp_insert_term( $name, 'mnr_work_category', array( 'slug' => $slug ) );
		}
	}

	$n = 0;
	foreach ( $data['services'] as $s ) {
		list( $id, $is_new ) = mnr_seed_post(
			'mnr_service',
			'service:' . $s['slug'],
			array( 'post_title' => $s['title'], 'post_name' => $s['slug'], 'menu_order' => $s['order'] ),
			$force
		);
		if ( ! $is_new ) {
			continue;
		}
		$h = $s['home'] ?? null;
		mnr_seed_meta(
			$id,
			array(
				'short_name'      => $s['short_name'],
				'icon'            => $s['icon'],
				'lead'            => $s['lead'],
				'body'            => $s['body'],
				'intro'           => $s['intro'],
				'checks'          => $s['checks'],
				'features'        => $s['features'],
				'price'           => $s['price'],
				'turnaround'      => $s['turnaround'],
				'note'            => $s['note'],
				'faq'             => $s['faq'],
				'photo'           => $att( $s['photo'] ),
				'photo_a'         => $att( $s['photo_a'] ),
				'photo_b'         => $att( $s['photo_b'] ),
				'brochure'        => $att( $s['brochure'] ),
				'card_photo'      => $att( $s['card']['photo'] ?? '' ),
				'card_text'       => $s['card']['text'] ?? '',
				'menu_group'      => $s['menu']['group'] ?? 'Reparación',
				'menu_position'   => $s['menu']['position'] ?? $s['order'],
				'home_size'       => $h ? $h['size'] : '',
				// Only store a home title when it differs from the post title.
				'home_title'      => $h && $h['title'] !== $s['title'] ? $h['title'] : '',
				'home_turnaround' => $h ? $h['turnaround'] : '',
				'home_text'       => $h ? $h['text'] : '',
				'home_link_text'  => $h ? $h['link_text'] : '',
				'home_order'      => $h ? $h['order'] : '',
				'seo_title'       => '',
				'seo_description' => '',
			)
		);
		++$n;
	}
	$log[] = "servicios nuevos o actualizados: $n";

	$n = 0;
	foreach ( $data['works'] as $w ) {
		list( $id, $is_new ) = mnr_seed_post( 'mnr_work', 'work:' . $w['file'], array( 'post_title' => $w['title'], 'menu_order' => $w['order'] ), $force );
		if ( ! $is_new ) {
			continue;
		}
		$photo = $att( $w['file'] );
		if ( $photo ) {
			set_post_thumbnail( $id, $photo );
		}
		wp_set_object_terms( $id, $w['category'], 'mnr_work_category' );
		mnr_seed_meta( $id, array( 'featured' => $w['featured'] ? 1 : '', 'color' => $w['color'], 'color_source' => $photo ) );
		++$n;
	}
	$log[] = "trabajos nuevos o actualizados: $n";

	$n = 0;
	foreach ( $data['reviews'] as $i => $r ) {
		list( $id, $is_new ) = mnr_seed_post( 'mnr_review', 'review:' . sanitize_title( $r['name'] ), array( 'post_title' => $r['name'], 'menu_order' => $i + 1 ), $force );
		if ( ! $is_new ) {
			continue;
		}
		// Service and date are not shown on the site yet: left empty so the home
		// page looks the same. The owner fills them in from Reseñas.
		mnr_seed_meta( $id, array( 'text' => $r['text'], 'rating' => (string) $r['rating'], 'featured' => 1, 'service' => '', 'date' => '' ) );
		++$n;
	}
	$log[] = "reseñas nuevas o actualizadas: $n";

	$n     = 0;
	$order = array();
	foreach ( $data['faqs'] as $q ) {
		$order[ $q['placement'] ] = ( $order[ $q['placement'] ] ?? 0 ) + 1;
		list( $id, $is_new )      = mnr_seed_post( 'mnr_faq', 'faq:' . $q['placement'] . ':' . sanitize_title( $q['question'] ), array( 'post_title' => $q['question'], 'menu_order' => $order[ $q['placement'] ] ), $force );
		if ( ! $is_new ) {
			continue;
		}
		mnr_seed_meta( $id, array( 'answer' => $q['answer'], 'placement' => $q['placement'] ) );
		++$n;
	}
	$log[] = "preguntas nuevas o actualizadas: $n";

	// Pages: template key => [ page template file, slug ]. Slugs are public URLs, so they stay Spanish.
	$pages = array(
		'home'     => array( '', 'inicio' ),
		'services' => array( 'page-services.php', 'servicios' ),
		'quote'    => array( 'page-quote.php', 'cotizar' ),
		'contact'  => array( 'page-contact.php', 'contacto' ),
		'works'    => array( 'page-works.php', 'trabajos' ),
		'privacy'  => array( '', 'politica-de-privacidad' ),
		'terms'    => array( '', MNR_TERMS_SLUG ),
	);
	foreach ( $data['pages'] as $k => $p ) {
		list( $template, $slug ) = $pages[ $k ];
		$post                    = array( 'post_title' => $p['title'], 'post_name' => $slug );
		if ( isset( $p['content'] ) ) {
			$post['post_content'] = $p['content'];
		}
		list( $id, $is_new ) = mnr_seed_post( 'page', 'page:' . $k, $post, $force );
		if ( $template ) {
			update_post_meta( $id, '_wp_page_template', $template );
		}
		if ( $is_new ) {
			mnr_seed_meta( $id, array( 'seo_title' => $p['seo_title'], 'seo_description' => $p['seo_description'] ) );
		}
		if ( 'home' === $k ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $id );
		}
		if ( 'privacy' === $k ) {
			update_option( 'wp_page_for_privacy_policy', $id );
		}
	}
	$log[] = 'páginas listas (Inicio como portada, Política de privacidad en Ajustes → Privacidad)';

	// Settings: only when never saved (or with force). Missing photos are always filled in.
	$settings = get_option( 'mnr_settings' );
	if ( ! is_array( $settings ) || $force ) {
		$settings = mnr_settings_defaults();
	}
	$photos = array(
		'hero_photo'      => 'hero.webp',
		'cameras_photo_a' => 'sv-camaras-main.webp',
		'cameras_photo_b' => 'img-0075.webp',
		'workshop_photo'  => 'taller.webp',
	);
	foreach ( $photos as $k => $f ) {
		if ( empty( $settings[ $k ] ) ) {
			$settings[ $k ] = $att( $f );
		}
	}
	$cmp_defaults = mnr_settings_defaults()['comparisons'];
	$pairs        = array( array( 'img-0150.webp', 'img-0161.webp' ), array( 'img-6444.webp', 'img-6459.webp' ) );
	foreach ( $pairs as $i => $pair ) {
		$c = ( $settings['comparisons'][ $i ] ?? array() ) + $cmp_defaults[ $i ];
		if ( empty( $c['before'] ) ) {
			$c['before'] = $att( $pair[0] );
		}
		if ( empty( $c['after'] ) ) {
			$c['after'] = $att( $pair[1] );
		}
		$settings['comparisons'][ $i ] = $c;
	}
	update_option( 'mnr_settings', $settings );

	if ( ! is_array( get_option( 'mnr_prices' ) ) || $force ) {
		update_option( 'mnr_prices', mnr_prices_defaults(), false );
	}
	$log[] = 'ajustes y precios listos';

	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	flush_rewrite_rules();
	update_option( 'mnr_imported', wp_date( 'Y-m-d H:i' ), false );
	return implode( "\n", $log );
}

/**
 * Runs one step.
 *
 * @param int  $i     Step index.
 * @param bool $force Force.
 * @return string
 * @throws Exception When the step does not exist.
 */
function mnr_import_step( $i, $force = false ) {
	$steps = mnr_import_steps();
	if ( ! isset( $steps[ $i ] ) ) {
		throw new Exception( 'paso inexistente' );
	}
	list( $type, $arg ) = $steps[ $i ];
	return 'media' === $type ? mnr_import_media( $arg ) : mnr_import_content( $force );
}

/* --------------------------------------------------------------- Admin */

add_action(
	'admin_menu',
	function () {
		add_management_page( 'Importar contenido inicial', 'Importar contenido inicial', 'manage_options', 'mnr-import', 'mnr_import_page' );
	}
);

/** Importer screen. Steps run one by one over AJAX so each request stays short. */
function mnr_import_page() {
	$done  = get_option( 'mnr_imported' );
	$total = count( mnr_import_steps() );
	?>
	<div class="wrap mnr-admin">
		<h1>Importar contenido inicial</h1>
		<p class="mnr-help">Carga el contenido del sitio original: los 8 servicios, las fotos de trabajos, las reseñas, las preguntas frecuentes, las páginas (Inicio, Servicios, Cotizar reparación, Contacto y Trabajos), los ajustes y los precios del cotizador. Las fotos se suben a la biblioteca de medios <b>de a una</b> (son <?php echo (int) $total - 1; ?> archivos): puede tardar unos minutos. No cierres esta pestaña mientras corre; si se corta, volvé a tocar el botón y sigue donde quedó.</p>
		<p class="mnr-help">Se puede repetir sin miedo: lo que ya existe no se duplica ni se modifica.</p>
		<?php if ( $done ) : ?>
			<div class="notice notice-info"><p>Ya se importó el <?php echo esc_html( $done ); ?>. Si lo corrés de nuevo, sólo agrega lo que falte.</p></div>
		<?php endif; ?>
		<p><label><input type="checkbox" id="mnr-force"> Volver a poner los textos, ajustes y precios originales (pisa los cambios que hayas hecho en servicios, trabajos, reseñas, preguntas, ajustes y precios)</label></p>
		<p><button type="button" class="button button-primary button-hero" id="mnr-import">Importar contenido inicial</button></p>
		<p><progress id="mnr-progress" max="<?php echo (int) $total; ?>" value="0" style="width:100%;max-width:820px" hidden></progress></p>
		<div class="mnr-import__log" id="mnr-log" hidden></div>
	</div>
	<script>
	(function () {
		var btn = document.getElementById('mnr-import'), log = document.getElementById('mnr-log'), bar = document.getElementById('mnr-progress');
		var total = <?php echo (int) $total; ?>, nonce = <?php echo wp_json_encode( wp_create_nonce( 'mnr_import' ), JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON-encoded with JSON_HEX_TAG. ?>;
		function writeLine(t) { log.hidden = false; log.textContent += t + '\n'; log.scrollTop = log.scrollHeight; }
		// Runs step i; retries twice before giving up so a flaky request does not stop the import.
		function runStep(i, attempts) {
			if (i >= total) { writeLine('✔ Listo. Ya podés ver el sitio.'); btn.disabled = false; btn.textContent = 'Importar de nuevo'; return; }
			var fd = new FormData();
			fd.append('action', 'mnr_import_step'); fd.append('i', i); fd.append('_ajax_nonce', nonce);
			fd.append('force', document.getElementById('mnr-force').checked ? '1' : '');
			fetch(ajaxurl, { method: 'POST', body: fd, credentials: 'same-origin' })
				.then(function (r) { return r.json(); })
				.then(function (r) {
					if (!r.success) throw new Error(r.data || 'error');
					writeLine((i + 1) + '/' + total + ' ' + r.data); bar.value = i + 1; runStep(i + 1, 0);
				})
				.catch(function (e) {
					if (attempts < 2) { writeLine('… reintentando (' + e.message + ')'); setTimeout(function () { runStep(i, attempts + 1); }, 2000); return; }
					writeLine('✖ Se cortó en el paso ' + (i + 1) + ': ' + e.message + '. Tocá el botón otra vez para seguir.');
					btn.disabled = false; btn.textContent = 'Seguir importando';
				});
		}
		btn.addEventListener('click', function () {
			btn.disabled = true; bar.hidden = false; log.textContent = ''; writeLine('Empezando…'); runStep(0, 0);
		});
	})();
	</script>
	<?php
}

add_action(
	'wp_ajax_mnr_import_step',
	function () {
		check_ajax_referer( 'mnr_import' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( 'sin permiso' );
		}
		wp_raise_memory_limit( 'image' );
		@set_time_limit( 120 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged -- may be disabled on shared hosting.
		try {
			wp_send_json_success( mnr_import_step( absint( $_POST['i'] ?? 0 ), ! empty( $_POST['force'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce checked by check_ajax_referer() above.
		} catch ( Throwable $e ) {
			wp_send_json_error( $e->getMessage() );
		}
	}
);

// Admin notice until the content has been imported (hidden on the importer screen itself).
add_action(
	'admin_notices',
	function () {
		if ( get_option( 'mnr_imported' ) || ! current_user_can( 'manage_options' ) || ( isset( $_GET['page'] ) && 'mnr-import' === $_GET['page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only screen check.
			return;
		}
		echo '<div class="notice notice-warning"><p><b>Tema MNR:</b> falta cargar el contenido del sitio. <a href="' . esc_url( admin_url( 'tools.php?page=mnr-import' ) ) . '">Ir a Herramientas → Importar contenido inicial</a>.</p></div>';
	}
);

// On theme activation: rebuild rewrite rules so /servicios/<slug>/ resolves.
add_action( 'after_switch_theme', 'flush_rewrite_rules' );

/* -------------------------------------------------------------- WP-CLI */

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	/**
	 * Imports the MNR theme's initial content.
	 *
	 * ## OPTIONS
	 *
	 * [--force]
	 * : Restore the original texts, settings and prices even if they already exist.
	 *
	 * ## EXAMPLES
	 *
	 *     wp mnr import
	 */
	WP_CLI::add_command(
		'mnr import',
		function ( $args, $assoc ) {
			$force = ! empty( $assoc['force'] );
			$steps = mnr_import_steps();
			foreach ( $steps as $i => $step ) {
				try {
					WP_CLI::log( sprintf( '%d/%d %s', $i + 1, count( $steps ), mnr_import_step( $i, $force ) ) );
				} catch ( Throwable $e ) {
					WP_CLI::error( $e->getMessage() );
				}
			}
			WP_CLI::success( 'Contenido inicial importado.' );
		}
	);
}
