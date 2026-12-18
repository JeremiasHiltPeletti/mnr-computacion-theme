<?php
/**
 * Versioned data migrations.
 *
 * Version 1 of the theme stored everything under Spanish names (post types,
 * meta keys, option keys). Version 2 moved the code to English, so sites that
 * already have content need their stored data renamed once. Each step is
 * idempotent: running it on an already migrated (or empty) site changes nothing.
 *
 * The current schema version lives in the `mnr_schema_version` option. A fresh
 * install runs the steps too; they find nothing to rename and just record the
 * version.
 *
 * @package mnr
 */

defined( 'ABSPATH' ) || exit;

const MNR_SCHEMA_VERSION = 2;

// Priority 1: before the post types are registered (priority 10), so the
// request that runs the migration already sees the renamed content.
add_action( 'init', 'mnr_maybe_migrate', 1 );

/**
 * Runs pending migrations once. A short-lived lock stops two concurrent
 * requests from migrating at the same time.
 */
function mnr_maybe_migrate() {
	$current = (int) get_option( 'mnr_schema_version', 1 );
	if ( $current >= MNR_SCHEMA_VERSION ) {
		return;
	}
	// add_option() fails if the row exists, which makes it an atomic lock.
	if ( ! add_option( 'mnr_migration_lock', time(), '', false ) ) {
		if ( time() - (int) get_option( 'mnr_migration_lock' ) < 5 * MINUTE_IN_SECONDS ) {
			return;
		}
		update_option( 'mnr_migration_lock', time(), false ); // Stale lock from a crashed run.
	}

	if ( $current < 2 ) {
		mnr_migrate_to_english();
	}

	update_option( 'mnr_schema_version', MNR_SCHEMA_VERSION );
	delete_option( 'mnr_migration_lock' );

	// Direct SQL bypasses the object cache (Memcached on production): drop it,
	// rebuild rewrite rules for the renamed post type and purge the page cache.
	wp_cache_flush();
	add_action( 'init', 'flush_rewrite_rules', 999 );
	if ( function_exists( 'mnr_purge_cache' ) ) {
		add_action( 'init', 'mnr_purge_cache', 1000 );
	}
}

/**
 * Schema 1 → 2: Spanish storage names to English.
 */
function mnr_migrate_to_english() {
	global $wpdb;

	$post_types = array(
		'servicio' => 'mnr_service',
		'trabajo'  => 'mnr_work',
		'resena'   => 'mnr_review',
		'pregunta' => 'mnr_faq',
	);
	foreach ( $post_types as $old => $new ) {
		$wpdb->update( $wpdb->posts, array( 'post_type' => $new ), array( 'post_type' => $old ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- one-off bulk rename, cache flushed afterwards.
		// Menu items that point at a service keep working.
		$wpdb->update( $wpdb->postmeta, array( 'meta_value' => $new ), array( 'meta_key' => '_menu_item_object', 'meta_value' => $old ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.SlowDBQuery -- one-off bulk rename.
	}

	$wpdb->update( $wpdb->term_taxonomy, array( 'taxonomy' => 'mnr_work_category' ), array( 'taxonomy' => 'categoria_trabajo' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- one-off bulk rename.

	$meta_keys = array(
		'corto'        => 'short_name',
		'icono'        => 'icon',
		'cuerpo'       => 'body',
		'precio'       => 'price',
		'tiempo'       => 'turnaround',
		'nota'         => 'note',
		'foto'         => 'photo',
		'foto_a'       => 'photo_a',
		'foto_b'       => 'photo_b',
		'folleto'      => 'brochure',
		'listado_foto' => 'card_photo',
		'listado_desc' => 'card_text',
		'menu_grupo'   => 'menu_group',
		'menu_pos'     => 'menu_position',
		'home_tipo'    => 'home_size',
		'home_titulo'  => 'home_title',
		'home_plazo'   => 'home_turnaround',
		'home_texto'   => 'home_text',
		'home_enlace'  => 'home_link_text',
		'home_orden'   => 'home_order',
		'seo_titulo'   => 'seo_title',
		'seo_desc'     => 'seo_description',
		'destacada'    => 'featured',
		'texto'        => 'text',
		'estrellas'    => 'rating',
		'servicio'     => 'service',
		'fecha'        => 'date',
		'respuesta'    => 'answer',
		'donde'        => 'placement',
		'color_de'     => 'color_source',
		'semilla'      => 'seed',
	);
	foreach ( $meta_keys as $old => $new ) {
		$wpdb->update( $wpdb->postmeta, array( 'meta_key' => "_mnr_$new" ), array( 'meta_key' => "_mnr_$old" ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.SlowDBQuery -- one-off bulk rename.
	}

	$meta_values = array(
		array( '_mnr_home_size', 'chica', 'small' ),
		array( '_mnr_placement', 'inicio', 'home' ),
		array( '_mnr_placement', 'cotizar', 'quote' ),
		array( '_wp_page_template', 'page-servicios.php', 'page-services.php' ),
		array( '_wp_page_template', 'page-cotizar.php', 'page-quote.php' ),
		array( '_wp_page_template', 'page-contacto.php', 'page-contact.php' ),
		array( '_wp_page_template', 'page-trabajos.php', 'page-works.php' ),
	);
	foreach ( $meta_values as list( $key, $old, $new ) ) {
		$wpdb->update( $wpdb->postmeta, array( 'meta_value' => $new ), array( 'meta_key' => $key, 'meta_value' => $old ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.SlowDBQuery -- one-off bulk rename.
	}

	// Import markers ("servicio:<slug>", "pagina:cotizar"…) so a later re-import
	// recognises the existing posts instead of creating duplicates.
	$prefixes = array(
		'servicio:'         => 'service:',
		'trabajo:'          => 'work:',
		'resena:'           => 'review:',
		'pregunta:inicio:'  => 'faq:home:',
		'pregunta:cotizar:' => 'faq:quote:',
		'pagina:inicio'     => 'page:home',
		'pagina:servicios'  => 'page:services',
		'pagina:cotizar'    => 'page:quote',
		'pagina:contacto'   => 'page:contact',
		'pagina:trabajos'   => 'page:works',
	);
	$markers  = $wpdb->get_results( $wpdb->prepare( "SELECT meta_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key = %s AND meta_value LIKE %s", '_mnr_seed', '%:%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- one-off migration read.
	foreach ( $markers as $row ) {
		foreach ( $prefixes as $old => $new ) {
			if ( 0 === strpos( $row->meta_value, $old ) ) {
				$wpdb->update( $wpdb->postmeta, array( 'meta_value' => $new . substr( $row->meta_value, strlen( $old ) ) ), array( 'meta_id' => (int) $row->meta_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.SlowDBQuery -- one-off rename by primary key.
				break;
			}
		}
	}

	$settings = get_option( 'mnr_ajustes' );
	if ( is_array( $settings ) && false === get_option( 'mnr_settings', false ) ) {
		update_option( 'mnr_settings', mnr_migrate_settings( $settings ) );
	}
	delete_option( 'mnr_ajustes' );

	$prices = get_option( 'mnr_precios' );
	if ( is_array( $prices ) && false === get_option( 'mnr_prices', false ) ) {
		update_option( 'mnr_prices', mnr_migrate_prices( $prices ), false );
	}
	delete_option( 'mnr_precios' );

	$imported = get_option( 'mnr_importado' );
	if ( false !== $imported && false === get_option( 'mnr_imported', false ) ) {
		update_option( 'mnr_imported', $imported, false );
	}
	delete_option( 'mnr_importado' );
}

/**
 * Renames the keys of an array, leaving unknown keys as they are.
 *
 * @param array $data Source array.
 * @param array $map  Old key => new key.
 * @return array
 */
function mnr_rename_keys( array $data, array $map ) {
	$out = array();
	foreach ( $data as $key => $value ) {
		$out[ $map[ $key ] ?? $key ] = $value;
	}
	return $out;
}

/**
 * The `mnr_ajustes` option in the `mnr_settings` shape.
 *
 * @param array $old Stored value.
 * @return array
 */
function mnr_migrate_settings( array $old ) {
	$new = mnr_rename_keys(
		$old,
		array(
			'telefono'       => 'phone',
			'calle'          => 'street',
			'cp'             => 'postcode',
			'ciudad'         => 'city',
			'provincia'      => 'province',
			'mapa_url'       => 'map_url',
			'horarios'       => 'hours',
			'condiciones'    => 'terms',
			'google_puntaje' => 'google_rating',
			'google_resenas' => 'google_review_count',
			'foto_hero'      => 'hero_photo',
			'foto_cam_a'     => 'cameras_photo_a',
			'foto_cam_b'     => 'cameras_photo_b',
			'foto_taller'    => 'workshop_photo',
			'cmp'            => 'comparisons',
		)
	);
	if ( isset( $new['hours'] ) && is_array( $new['hours'] ) ) {
		foreach ( $new['hours'] as $day => $row ) {
			$new['hours'][ $day ] = mnr_rename_keys(
				(array) $row,
				array(
					'abierto' => 'open',
					'abre'    => 'opens',
					'cierra'  => 'closes',
				)
			);
		}
	}
	if ( isset( $new['comparisons'] ) && is_array( $new['comparisons'] ) ) {
		foreach ( $new['comparisons'] as $i => $row ) {
			$new['comparisons'][ $i ] = mnr_rename_keys(
				(array) $row,
				array(
					'antes'   => 'before',
					'despues' => 'after',
					'titulo'  => 'title',
					'texto'   => 'text',
				)
			);
		}
	}
	return $new;
}

/**
 * The `mnr_precios` option in the `mnr_prices` shape.
 *
 * @param array $old Stored value.
 * @return array
 */
function mnr_migrate_prices( array $old ) {
	$new     = mnr_rename_keys( $old, array( 'equipos' => 'devices', 'gamas' => 'tiers' ) );
	$devices = array();
	foreach ( (array) ( $new['devices'] ?? array() ) as $device => $rows ) {
		$device = array(
			'celular' => 'phone',
			'camaras' => 'cameras',
		)[ $device ] ?? $device;
		foreach ( (array) $rows as $i => $row ) {
			$rows[ $i ] = mnr_rename_keys( (array) $row, array( 'gama' => 'tier' ) );
		}
		$devices[ $device ] = $rows;
	}
	$new['devices'] = $devices;
	return $new;
}
