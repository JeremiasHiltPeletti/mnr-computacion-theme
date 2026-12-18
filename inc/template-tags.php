<?php
/**
 * Template helpers: settings, icons, photos, opening hours, links.
 *
 * Note: tools/build.py reads this file (along with header.php and footer.php)
 * to find the CSS classes used by the shared markup. If a function here prints
 * a new class, write it out in full (never assembled from parts).
 *
 * @package mnr
 */

defined( 'ABSPATH' ) || exit;

/* ----------------------------------------------------------------- Settings */

/**
 * A value from "Ajustes de MNR" (or its default if it was never saved).
 *
 * @param string $key Setting key.
 * @return mixed
 */
function mnr_setting( $key ) {
	$values = wp_parse_args( (array) get_option( 'mnr_settings', array() ), mnr_settings_defaults() );
	return $values[ $key ] ?? null;
}

/* -------------------------------------------------------------------- Icons */

/**
 * Lucide icon bodies keyed by name (inc/icons.json), loaded once per request.
 *
 * @return array
 */
function mnr_icons() {
	static $icons = null;
	if ( null === $icons ) {
		$icons = (array) json_decode( file_get_contents( MNR_DIR . '/inc/icons.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme file.
	}
	return $icons;
}

/**
 * Inline Lucide SVG icon (same markup js/icons.js used to draw).
 *
 * @param string $name  Icon name (see inc/icons.json).
 * @param string $class Extra class.
 * @return string
 */
function mnr_icon( $name, $class = '' ) {
	$icons = mnr_icons();
	if ( empty( $icons[ $name ] ) ) {
		return '';
	}
	$classes = 'lucide lucide-' . $name . ( $class ? ' ' . $class : '' );
	return '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="' . esc_attr( $classes ) . '">' . $icons[ $name ] . '</svg>';
}

/** Names of every available icon (for the admin icon pickers). */
function mnr_available_icons() {
	return array_keys( mnr_icons() );
}

/**
 * Spanish label for each icon in the admin picker (the owner should not need
 * to know Lucide's technical names).
 *
 * @param string $icon Technical name.
 * @return string
 */
function mnr_icon_tag( $icon ) {
	$labels = array(
		'arrow-left' => 'Flecha izquierda',
		'arrow-right' => 'Flecha derecha',
		'arrow-up-right' => 'Flecha diagonal',
		'badge-check' => 'Sello de aprobado',
		'calculator' => 'Calculadora',
		'calendar-check' => 'Calendario',
		'cctv' => 'Cámara de seguridad',
		'check' => 'Tilde',
		'check-circle-2' => 'Tilde en círculo',
		'chevron-down' => 'Flecha abajo',
		'chevrons-right' => 'Doble flecha',
		'clipboard-list' => 'Lista',
		'clock' => 'Reloj',
		'cpu' => 'Procesador / BIOS',
		'database-backup' => 'Copia de seguridad',
		'file-check-2' => 'Documento aprobado',
		'file-text' => 'Documento',
		'flame' => 'Fuego / temperatura',
		'gauge' => 'Velocímetro (lento)',
		'gift' => 'Regalo',
		'git-branch' => 'Ramificación',
		'handshake' => 'Apretón de manos',
		'help-circle' => 'Signo de pregunta',
		'image' => 'Imagen',
		'info' => 'Información',
		'keyboard' => 'Teclado',
		'laptop' => 'Notebook',
		'list-checks' => 'Lista con tildes',
		'lock' => 'Candado',
		'mail' => 'Correo',
		'map-pin' => 'Ubicación',
		'menu' => 'Menú',
		'message-circle' => 'Mensaje',
		'message-square' => 'Chat',
		'monitor' => 'Monitor / PC',
		'navigation' => 'Navegación',
		'package-check' => 'Paquete entregado',
		'phone' => 'Teléfono',
		'power-off' => 'Apagado',
		'power' => 'Encendido (no enciende)',
		'route' => 'Recorrido',
		'search' => 'Lupa',
		'search-check' => 'Lupa con tilde',
		'settings' => 'Engranaje (Windows)',
		'shield-check' => 'Escudo con tilde',
		'sliders-horizontal' => 'Ajustes',
		'smartphone' => 'Celular',
		'star' => 'Estrella',
		'stethoscope' => 'Diagnóstico',
		'users' => 'Personas',
		'wallet' => 'Billetera',
		'wrench' => 'Llave (mantenimiento)',
		'zap' => 'Rayo',
		'battery-charging' => 'Batería cargando',
		'battery-low' => 'Batería baja',
		'layers' => 'Capas (ampliar)',
		'monitor-x' => 'Pantalla azul',
		'plus' => 'Más (nuevo)',
		'refresh-cw' => 'Reinicio',
		'shield-alert' => 'Escudo (virus)',
		'trending-up' => 'Mejorar',
		'video-off' => 'Cámara apagada',
		'wifi-off' => 'Sin wifi',
		'rotate-ccw' => 'Volver atrás',
		'sparkles' => 'Brillos (limpieza)',
	);
	return $labels[ $icon ] ?? ucfirst( str_replace( '-', ' ', $icon ) );
}

/** WhatsApp logo (filled), the same SVG as the static site. */
function mnr_svg_whatsapp() {
	return '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.71.306 1.263.489 1.694.625.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347M12.05 21.785h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.999-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"></path></svg>';
}

/** Right chevron (mobile menu, lists). */
function mnr_svg_chevron() {
	return '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"></path></svg>';
}

/** Right arrow ("Ver …" buttons). */
function mnr_svg_arrow() {
	return '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>';
}

/* -------------------------------------------------------------------- Links */

/**
 * WhatsApp link with a prefilled message.
 *
 * @param string $text Message (not encoded).
 * @return string
 */
function mnr_wa_link( $text = '¡Hola MNR Computación! Quiero hacer una consulta.' ) {
	$number = preg_replace( '/\D+/', '', (string) mnr_setting( 'whatsapp' ) );
	return 'https://wa.me/' . $number . ( '' !== $text ? '?text=' . rawurlencode( $text ) : '' );
}

/**
 * URL of one of the theme pages, by template key ('services', 'quote',
 * 'contact', 'works'). Looks the page up by its template so a renamed page
 * still works, then by its (Spanish, public) slug.
 *
 * @param string $key Template key.
 * @return string
 */
function mnr_url( $key ) {
	static $cache = array();
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}
	$slugs = array(
		'services' => 'servicios',
		'quote'    => 'cotizar',
		'contact'  => 'contacto',
		'works'    => 'trabajos',
	);
	$slug  = $slugs[ $key ] ?? $key;
	$found = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- single-row lookup, cached per request.
			'meta_value'     => "page-$key.php",     // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- single-row lookup, cached per request.
		)
	);
	if ( $found ) {
		$id = $found[0];
	} else {
		$page = get_page_by_path( $slug );
		$id   = $page ? $page->ID : 0;
	}
	$cache[ $key ] = $id ? get_permalink( $id ) : home_url( "/$slug/" );
	return $cache[ $key ];
}

/** Front page URL. */
function mnr_home_url() {
	return home_url( '/' );
}

/* ----------------------------------------------------------------- Services */

/**
 * All published services, in the order of the Services page.
 *
 * @return WP_Post[]
 */
function mnr_services() {
	static $list = null;
	if ( null === $list ) {
		$list = get_posts(
			array(
				'post_type'      => 'mnr_service',
				'post_status'    => 'publish',
				'posts_per_page' => 50,
				'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
			)
		);
	}
	return $list;
}

/**
 * Services grouped as in the menu: [ 'Reparación' => [post, …], … ].
 *
 * @return array
 */
function mnr_services_menu() {
	$groups = array();
	$order  = array();
	foreach ( mnr_services() as $service ) {
		$group              = get_post_meta( $service->ID, '_mnr_menu_group', true );
		$group              = $group ? $group : 'Reparación';
		$groups[ $group ][] = $service;
	}
	foreach ( $groups as $group => $list ) {
		usort( $list, fn( $a, $b ) => (int) get_post_meta( $a->ID, '_mnr_menu_position', true ) <=> (int) get_post_meta( $b->ID, '_mnr_menu_position', true ) );
		$groups[ $group ] = $list;
		$order[ $group ]  = (int) get_post_meta( $list[0]->ID, '_mnr_menu_position', true );
	}
	uksort( $groups, fn( $a, $b ) => $order[ $a ] <=> $order[ $b ] );
	return $groups;
}

/**
 * Short name of a service (the one in the menu).
 *
 * @param WP_Post|int $service Service.
 * @return string
 */
function mnr_short_name( $service ) {
	$service = get_post( $service );
	$short   = get_post_meta( $service->ID, '_mnr_short_name', true );
	return $short ? $short : get_the_title( $service );
}

/**
 * A service field.
 *
 * @param int    $id    Service ID.
 * @param string $field Field name (without the _mnr_ prefix).
 * @return mixed
 */
function mnr_field( $id, $field ) {
	return get_post_meta( $id, '_mnr_' . $field, true );
}

/* ------------------------------------------------------------------- Photos */

/**
 * Responsive <img> for a media library photo with an explicit sizes.
 *
 * @param int    $id    Attachment ID.
 * @param string $size  Size used for src (srcset includes them all).
 * @param string $sizes sizes attribute (displayed width per viewport).
 * @param array  $attrs Other attributes (class, alt, loading, fetchpriority…).
 * @return string
 */
function mnr_img( $id, $size, $sizes, $attrs = array() ) {
	if ( ! $id || ! wp_attachment_is_image( $id ) ) {
		return '';
	}
	$attrs = array_merge(
		array(
			'class'    => '',
			'loading'  => 'lazy',
			'decoding' => 'async',
			'sizes'    => $sizes,
		),
		$attrs
	);
	if ( '' === $attrs['class'] ) {
		unset( $attrs['class'] );
		add_filter( 'wp_get_attachment_image_attributes', 'mnr_strip_class', 99 );
	}
	// false = omit the attribute (the hero has neither loading nor decoding, as in the static site).
	foreach ( array( 'loading', 'decoding' ) as $attr ) {
		if ( false === $attrs[ $attr ] ) {
			unset( $attrs[ $attr ] );
			add_filter( 'wp_get_attachment_image_attributes', 'loading' === $attr ? 'mnr_strip_loading' : 'mnr_strip_decoding', 99 );
		}
	}
	$html = wp_get_attachment_image( $id, $size, false, $attrs );
	remove_filter( 'wp_get_attachment_image_attributes', 'mnr_strip_class', 99 );
	remove_filter( 'wp_get_attachment_image_attributes', 'mnr_strip_loading', 99 );
	remove_filter( 'wp_get_attachment_image_attributes', 'mnr_strip_decoding', 99 );
	return $html;
}

/**
 * Drops loading (mnr_img filter).
 *
 * @param array $attrs Attributes.
 * @return array
 */
function mnr_strip_loading( $attrs ) {
	unset( $attrs['loading'] );
	return $attrs;
}

/**
 * Drops decoding (mnr_img filter).
 *
 * @param array $attrs Attributes.
 * @return array
 */
function mnr_strip_decoding( $attrs ) {
	unset( $attrs['decoding'] );
	return $attrs;
}

/**
 * Drops WordPress's attachment-… class (the CSS does not use it).
 *
 * @param array $attrs Attributes.
 * @return array
 */
function mnr_strip_class( $attrs ) {
	unset( $attrs['class'] );
	return $attrs;
}

/**
 * Alt text of a media library photo.
 *
 * @param int $id Attachment ID.
 * @return string
 */
function mnr_alt( $id ) {
	return trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
}

/* ------------------------------------------------------------ Opening hours */

const MNR_DAYS        = array( 'domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado' );
const MNR_DAYS_PLURAL = array( 'Domingos', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábados' );
const MNR_DAYS_SHORT  = array( 'Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb' );
const MNR_DAYS_EN     = array( 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' );

/**
 * "16:00" → "16"; "9:30" → "9:30".
 *
 * @param string $time Time as HH:MM.
 * @return string
 */
function mnr_format_time( $time ) {
	list( $hours, $minutes ) = array_map( 'intval', explode( ':', $time . ':0' ) );
	return $minutes ? sprintf( '%d:%02d', $hours, $minutes ) : (string) $hours;
}

/**
 * Normalized opening hours for the 7 days (0 = Sunday).
 *
 * @return array [ day => [ 'open' => bool, 'opens' => 'HH:MM', 'closes' => 'HH:MM' ] ]
 */
function mnr_hours() {
	$saved = (array) mnr_setting( 'hours' );
	$hours = array();
	for ( $day = 0; $day < 7; $day++ ) {
		$row           = $saved[ $day ] ?? array();
		$hours[ $day ] = array(
			'open'   => ! empty( $row['open'] ) && ! empty( $row['opens'] ) && ! empty( $row['closes'] ),
			'opens'  => $row['opens'] ?? '',
			'closes' => $row['closes'] ?? '',
		);
	}
	return $hours;
}

/**
 * Groups days that share the same hours, Monday to Sunday.
 * E.g. [ [ 'days' => [1,3,5], 'opens' => '16:00', 'closes' => '21:00', 'open' => true ], … ]
 *
 * @return array
 */
function mnr_hours_groups() {
	$hours  = mnr_hours();
	$groups = array();
	foreach ( array( 1, 2, 3, 4, 5, 6, 0 ) as $day ) {
		$row = $hours[ $day ];
		$key = $row['open'] ? $row['opens'] . '-' . $row['closes'] : 'closed';
		if ( ! isset( $groups[ $key ] ) ) {
			$groups[ $key ] = $row + array( 'days' => array() );
		}
		$groups[ $key ]['days'][] = $day;
	}
	return array_values( $groups );
}

/**
 * Label for a group of days: "Lunes, miércoles y viernes", "Sábados",
 * "Lunes a viernes"; short form: "Lun, Mié y Vie".
 *
 * @param int[] $days  Days (0 = Sunday).
 * @param bool  $short Short form (footer).
 * @return string
 */
function mnr_days_label( $days, $short = false ) {
	if ( 1 === count( $days ) ) {
		return MNR_DAYS_PLURAL[ $days[0] ];
	}
	$names = $short ? MNR_DAYS_SHORT : MNR_DAYS;
	// Three or more consecutive days (Monday = 1 … Sunday = 7): "Lunes a viernes".
	$positions = array_map( fn( $day ) => 0 === $day ? 7 : $day, $days );
	if ( count( $positions ) >= 3 && max( $positions ) - min( $positions ) === count( $positions ) - 1 ) {
		$label = $names[ $days[0] ] . ' a ' . $names[ end( $days ) ];
	} else {
		$list  = array_map( fn( $day ) => $names[ $day ], $days );
		$last  = array_pop( $list );
		$label = implode( ', ', $list ) . ' y ' . $last;
	}
	return $short ? $label : mb_strtoupper( mb_substr( $label, 0, 1 ) ) . mb_substr( $label, 1 );
}

/**
 * Footer opening-hours rows (open days only).
 */
function mnr_hours_footer() {
	foreach ( mnr_hours_groups() as $group ) {
		if ( ! $group['open'] ) {
			continue;
		}
		printf(
			'        <div class="site-footer__hours" data-days="%s"><span>%s</span><span>%s a %s h</span></div>' . "\n",
			esc_attr( implode( ',', $group['days'] ) ),
			esc_html( mnr_days_label( $group['days'], true ) ),
			esc_html( mnr_format_time( $group['opens'] ) ),
			esc_html( mnr_format_time( $group['closes'] ) )
		);
	}
}

/**
 * <tr> rows of the opening-hours table (home and contact), including "Cerrado".
 *
 * @param string $indent Whitespace before each row.
 */
function mnr_hours_rows( $indent = '            ' ) {
	foreach ( mnr_hours_groups() as $group ) {
		printf(
			'%s<tr data-days="%s"><th scope="row"><span class="hours__day">%s <span class="hours__today" data-today-mark hidden>Hoy</span></span></th><td>%s</td></tr>' . "\n",
			$indent, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- whitespace passed by the template.
			esc_attr( implode( ',', $group['days'] ) ),
			esc_html( mnr_days_label( $group['days'] ) ),
			esc_html( $group['open'] ? mnr_format_time( $group['opens'] ) . ' a ' . mnr_format_time( $group['closes'] ) . ' h' : 'Cerrado' )
		);
	}
}

/**
 * Opening hours for site.js ("open/closed" badge and "Hoy"): [null, [16, 21], …]
 * with decimal hours (9:30 = 9.5).
 *
 * @return array
 */
function mnr_hours_js() {
	$decimal = function ( $time ) {
		list( $hours, $minutes ) = array_map( 'intval', explode( ':', $time . ':0' ) );
		return $minutes ? round( $hours + $minutes / 60, 4 ) : $hours;
	};
	$out = array();
	foreach ( mnr_hours() as $row ) {
		$out[] = $row['open'] ? array( $decimal( $row['opens'] ), $decimal( $row['closes'] ) ) : null;
	}
	return $out;
}

/* ------------------------------------------------------------------ Address */

/** "Calle Ejemplo 123, E3100 Paraná, Entre Ríos" */
function mnr_address() {
	return trim( mnr_setting( 'street' ) . ', ' . trim( mnr_setting( 'postcode' ) . ' ' . mnr_setting( 'city' ) ) . ', ' . mnr_setting( 'province' ), ', ' );
}

/** "E3100 Paraná, Entre Ríos" */
function mnr_locality() {
	return trim( trim( mnr_setting( 'postcode' ) . ' ' . mnr_setting( 'city' ) ) . ', ' . mnr_setting( 'province' ), ', ' );
}

/** "Cómo llegar" link (Google Maps). */
function mnr_map_url() {
	$url = trim( (string) mnr_setting( 'map_url' ) );
	return $url ? $url : 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( mnr_address() );
}

/** Embedded map URL on the contact page. */
function mnr_map_embed() {
	return 'https://www.google.com/maps?q=' . rawurlencode( mnr_address() ) . '&output=embed';
}

/* ------------------------------------------------------------------- Google */

/**
 * Google rating for display ("4,9"), or '' when not set.
 *
 * @return string
 */
function mnr_google_rating() {
	$rating = trim( (string) mnr_setting( 'google_rating' ) );
	return '' === $rating ? '' : str_replace( '.', ',', $rating );
}

/* ---------------------------------------------------------- Template blocks */

/**
 * URL of a service by slug.
 *
 * @param string $slug Slug.
 * @return string
 */
function mnr_service_url( $slug ) {
	foreach ( mnr_services() as $service ) {
		if ( $service->post_name === $slug ) {
			return get_permalink( $service );
		}
	}
	return mnr_url( 'services' );
}

/** Google logo on reviews. */
function mnr_svg_google() {
	return '<svg class="gmark__g" viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>';
}

/**
 * Home service cards: one large, two medium and the rest small (per each
 * service's "Tarjeta en la página de inicio" setting).
 */
function mnr_home_services() {
	$classes = array(
		'xl'    => 'scard scard--xl',
		'row'   => 'scard scard--row',
		'small' => 'scard',
	);
	$list   = array_filter( mnr_services(), fn( $service ) => isset( $classes[ get_post_meta( $service->ID, '_mnr_home_size', true ) ] ) );
	$weight = array(
		'xl'    => 0,
		'row'   => 1,
		'small' => 2,
	);
	usort(
		$list,
		function ( $a, $b ) use ( $weight ) {
			$size_a = $weight[ get_post_meta( $a->ID, '_mnr_home_size', true ) ];
			$size_b = $weight[ get_post_meta( $b->ID, '_mnr_home_size', true ) ];
			return array( $size_a, (int) get_post_meta( $a->ID, '_mnr_home_order', true ) ) <=> array( $size_b, (int) get_post_meta( $b->ID, '_mnr_home_order', true ) );
		}
	);
	foreach ( $list as $service ) {
		$size       = get_post_meta( $service->ID, '_mnr_home_size', true );
		$photo      = (int) mnr_field( $service->ID, 'card_photo' );
		$photo      = $photo ? $photo : (int) mnr_field( $service->ID, 'photo' );
		$title      = mnr_field( $service->ID, 'home_title' );
		$turnaround = mnr_field( $service->ID, 'home_turnaround' );
		$link_text  = mnr_field( $service->ID, 'home_link_text' );
		echo '        <a class="' . esc_attr( $classes[ $size ] ) . '" href="' . esc_url( get_permalink( $service ) ) . "\">\n";
		echo '          <span class="scard__media">' . mnr_img( $photo, 'mnr-800', MNR_SIZES[ 'home_' . $size ] ) . "</span>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() markup.
		echo "          <span class=\"scard__body\">\n";
		echo '            <span class="scard__t">' . esc_html( $title ? $title : get_the_title( $service ) ) . "</span>\n";
		if ( $turnaround ) {
			echo '            <span class="scard__time">' . esc_html( $turnaround ) . "</span>\n";
		}
		echo '            <span class="scard__d">' . esc_html( mnr_field( $service->ID, 'home_text' ) ) . "</span>\n";
		echo '            <span class="scard__go">' . esc_html( $link_text ? $link_text : 'Ver más' ) . ' ' . mnr_svg_arrow() . "</span>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG.
		echo "          </span>\n        </a>\n";
	}
}

/** The two before/after comparisons on the home page ("Ajustes de MNR"). */
function mnr_home_comparisons() {
	$handle = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 7-5 5 5 5"></path><path d="m15 7 5 5-5 5"></path></svg>';
	foreach ( (array) mnr_setting( 'comparisons' ) as $i => $cmp ) {
		if ( empty( $cmp['before'] ) || empty( $cmp['after'] ) ) {
			continue;
		}
		$tall  = 0 === $i;
		$sizes = MNR_SIZES[ $tall ? 'cmp_tall' : 'cmp_wide' ];
		echo '        <figure class="' . ( $tall ? 'cmpfig cmpfig--tall' : 'cmpfig' ) . "\">\n";
		echo "          <div class=\"cmp\" data-cmp style=\"--pos:50%\">\n";
		echo '            ' . mnr_img( (int) $cmp['after'], 'mnr-800', $sizes, array( 'class' => 'cmp__after' ) ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() markup.
		echo '            ' . mnr_img( (int) $cmp['before'], 'mnr-800', $sizes, array( 'class' => 'cmp__before' ) ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() markup.
		echo "            <span class=\"cmp__lab cmp__lab--a\" aria-hidden=\"true\">Antes</span><span class=\"cmp__lab cmp__lab--b\" aria-hidden=\"true\">Después</span>\n";
		echo '            <span class="cmp__handle" aria-hidden="true">' . $handle . "</span>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG.
		echo '            <input class="cmp__range" type="range" min="0" max="100" value="50" step="1" aria-label="' . esc_attr( $cmp['aria'] ? $cmp['aria'] : 'Comparar antes y después' ) . "\">\n";
		echo "          </div>\n";
		echo '          <figcaption><b>' . esc_html( $cmp['title'] ) . '</b>' . esc_html( $cmp['text'] ) . "</figcaption>\n";
		echo "        </figure>\n";
	}
}

/** Featured gallery photos on the home page. */
function mnr_home_works() {
	$works = get_posts(
		array(
			'post_type'      => 'mnr_work',
			'post_status'    => 'publish',
			'posts_per_page' => 10,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
			'meta_key'       => '_mnr_featured', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- small, capped query.
			'meta_value'     => '1',             // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- small, capped query.
		)
	);
	foreach ( $works as $work ) {
		$id   = get_post_thumbnail_id( $work );
		$meta = $id ? wp_get_attachment_metadata( $id ) : array();
		if ( empty( $meta['width'] ) ) {
			continue;
		}
		$color = get_post_meta( $work->ID, '_mnr_color', true );
		echo '        <a class="work" href="' . esc_url( mnr_url( 'works' ) ) . '" aria-label="Ver todos los trabajos"' . ( $color ? ' style="background:' . esc_attr( $color ) . '"' : '' ) . '>';
		echo mnr_img( $id, 'mnr-800', MNR_SIZES['home_work'], array( 'style' => 'aspect-ratio:' . (int) $meta['width'] . '/' . (int) $meta['height'], 'alt' => get_the_title( $work ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() markup.
		echo "</a>\n";
	}
}

/**
 * Rating stars (a single <span>; the star is a CSS mask).
 *
 * @param int    $count Star count (1 to 5).
 * @param string $aria  Screen reader text.
 * @return string
 */
function mnr_stars( $count, $aria ) {
	$count = max( 1, min( 5, (int) $count ) );
	$style = 5 === $count ? '' : ' style="width:calc(var(--s) * ' . $count . ' + ' . ( 2 * ( $count - 1 ) ) . 'px)"';
	return '<span class="stars" role="img" aria-label="' . esc_attr( $aria ) . '"' . $style . '></span>';
}

/** Featured reviews on the home page. */
function mnr_home_reviews() {
	$reviews = get_posts(
		array(
			'post_type'      => 'mnr_review',
			'post_status'    => 'publish',
			'posts_per_page' => 12,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
			'meta_key'       => '_mnr_featured', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- small, capped query.
			'meta_value'     => '1',             // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- small, capped query.
		)
	);
	foreach ( $reviews as $i => $review ) {
		$rating = (int) get_post_meta( $review->ID, '_mnr_rating', true );
		$rating = $rating ? $rating : 5;
		$meta   = array_filter( array( get_post_meta( $review->ID, '_mnr_service', true ), get_post_meta( $review->ID, '_mnr_date', true ) ) );
		echo '        <li class="' . ( 0 === $i ? 'rev rev--lead' : 'rev' ) . "\">\n";
		echo '          <blockquote>“' . esc_html( get_post_meta( $review->ID, '_mnr_text', true ) ) . "”</blockquote>\n";
		echo '          <footer><span class="gmark" aria-hidden="true">' . mnr_svg_google() . '</span><span class="rev__who"><b>' . esc_html( get_the_title( $review ) ) . '</b>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG; title escaped.
		if ( $meta ) {
			echo '<span class="rev__meta">' . esc_html( implode( ' · ', $meta ) ) . '</span>';
		}
		echo '<span class="rev__stars">' . mnr_stars( $rating, $rating . ' de 5 estrellas' ) . "</span></span></footer>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup built from escaped parts.
		echo "        </li>\n";
	}
}

/**
 * FAQ entries (<details>) for a placement: 'home' or 'quote'.
 *
 * @param string $placement Placement.
 */
function mnr_faq_items( $placement ) {
	foreach ( mnr_faqs( $placement ) as $faq ) {
		echo "        <details class=\"faq-item\" name=\"faq\">\n";
		echo '          <summary class="faq-q"><span>' . esc_html( get_the_title( $faq ) ) . "</span><span class=\"faq-q__ic\" aria-hidden=\"true\"></span></summary>\n";
		echo '          <div class="faq-a"><p>' . esc_html( get_post_meta( $faq->ID, '_mnr_answer', true ) ) . "</p></div>\n";
		echo "        </details>\n";
	}
}

/** Gallery filter buttons: "Todos" plus one per work category. */
function mnr_works_filters() {
	echo "        <button type=\"button\" class=\"works-filter is-active\" data-cat=\"todos\" aria-pressed=\"true\">Todos</button>\n";
	$terms = get_terms(
		array(
			'taxonomy'   => 'mnr_work_category',
			'hide_empty' => true,
			'orderby'    => 'term_id',
		)
	);
	foreach ( is_wp_error( $terms ) ? array() : $terms as $term ) {
		printf( "        <button type=\"button\" class=\"works-filter\" data-cat=\"%s\" aria-pressed=\"false\">%s</button>\n", esc_attr( $term->slug ), esc_html( $term->name ) );
	}
}
