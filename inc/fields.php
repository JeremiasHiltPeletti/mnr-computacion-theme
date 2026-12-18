<?php
/**
 * Field boxes (meta boxes) for Services, Works, Reviews, FAQs and Pages.
 * WordPress APIs only: add_meta_box + post meta (no plugins).
 * Every field is stored as _mnr_<field>.
 *
 * @package mnr
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field definitions per post type, grouped into boxes.
 *
 * Types: text, textarea, lines (one item per line), html (text with bold),
 * select, number, checkbox, image, pdf, icon, faq (question/answer pairs).
 * Each field is [type, label, help, options].
 *
 * @return array
 */
function mnr_field_groups() {
	$seo = array(
		'title'   => 'Google y redes sociales',
		'context' => 'normal',
		'fields'  => array(
			'seo_title'       => array( 'text', 'Título para Google', 'Es el título azul que aparece en Google y en la pestaña del navegador. Si lo dejás vacío se arma solo.' ),
			'seo_description' => array( 'textarea', 'Descripción para Google', 'El texto gris debajo del título en Google y al compartir el enlace por WhatsApp. Ideal: entre 120 y 160 letras.', array( 'counter' => 160 ) ),
		),
	);
	return array(
		'mnr_service' => array(
			'page'   => array(
				'title'  => 'Página del servicio',
				'fields' => array(
					'short_name' => array( 'text', 'Nombre corto', 'El que aparece en el menú y arriba del título. Ej.: Celulares.' ),
					'icon'       => array( 'icon', 'Ícono' ),
					'lead'       => array( 'textarea', 'Bajada', 'La frase grande debajo del título.' ),
					'body'       => array( 'textarea', 'Primer párrafo' ),
					'intro'      => array( 'text', 'Frase antes de la lista', 'Ej.: En cada reparación hacemos esto:' ),
					'checks'     => array( 'lines', 'Qué incluye', 'Un punto por renglón.' ),
					'features'   => array( 'textarea', 'Características del servicio' ),
					'price'      => array( 'text', 'Precio orientativo', 'Ej.: Desde $50.000. Si lo dejás vacío dice "Presupuesto sin cargo". (Los precios del cotizador se editan aparte, en "Precios del cotizador".)' ),
					'turnaround' => array( 'text', 'Tiempo típico', 'Ej.: 48 a 72 h. Si lo dejás vacío dice "Según el caso".' ),
					'note'       => array( 'html', 'Nota destacada (opcional)', 'Un recuadro con un ícono de información. Para poner algo en negrita: <code>&lt;strong&gt;texto&lt;/strong&gt;</code>.' ),
				),
			),
			'photos' => array(
				'title'  => 'Fotos y folleto',
				'fields' => array(
					'photo'    => array( 'image', 'Foto principal', 'Horizontal (16:9), la grande de arriba. Ideal 1400 px de ancho.' ),
					'photo_a'  => array( 'image', 'Foto de detalle 1', 'Horizontal (4:3).' ),
					'photo_b'  => array( 'image', 'Foto de detalle 2', 'Horizontal (4:3).' ),
					'brochure' => array( 'pdf', 'Folleto (PDF, opcional)', 'Si hay uno, aparece "Descargar folleto (PDF)".' ),
				),
			),
			'faq'    => array(
				'title'  => 'Preguntas sobre este servicio',
				'fields' => array(
					'faq' => array( 'faq', 'Preguntas', 'Si no cargás ninguna, la sección no aparece.' ),
				),
			),
			'card'   => array(
				'title'  => 'Tarjeta en la página Servicios y lugar en el menú',
				'fields' => array(
					'card_photo'    => array( 'image', 'Foto de la tarjeta', 'Si la dejás vacía se usa la foto principal.' ),
					'card_text'     => array( 'textarea', 'Texto de la tarjeta' ),
					'menu_group'    => array( 'select', 'Grupo en el menú', 'En el menú del celular los servicios se agrupan así.', array( 'options' => array( 'Reparación' => 'Reparación', 'Instalación' => 'Instalación', 'Productos' => 'Productos' ) ) ),
					'menu_position' => array( 'number', 'Posición en el menú', 'Número: el 1 va primero.' ),
				),
			),
			'home'   => array(
				'title'  => 'Tarjeta en la página de inicio',
				'fields' => array(
					'home_size'       => array( 'select', '¿Se muestra en el inicio?', 'Grande: una sola (la principal). Medianas: dos, al lado de la grande. Chicas: abajo, en fila.', array( 'options' => array( '' => 'No se muestra', 'xl' => 'Sí, tarjeta grande', 'row' => 'Sí, tarjeta mediana', 'small' => 'Sí, tarjeta chica' ) ) ),
					'home_title'      => array( 'text', 'Título en el inicio', 'Si lo dejás vacío se usa el nombre del servicio.' ),
					'home_turnaround' => array( 'text', 'Plazo (opcional)', 'Ej.: Entrega en 48 a 72 h.' ),
					'home_text'       => array( 'textarea', 'Texto corto' ),
					'home_link_text'  => array( 'text', 'Texto del enlace', 'Ej.: Ver celulares.' ),
					'home_order'      => array( 'number', 'Orden en el inicio', 'Número: el 1 va primero.' ),
				),
			),
			'seo'    => $seo,
		),
		'mnr_work'    => array(
			'details' => array(
				'title'  => 'Datos del trabajo',
				'fields' => array(
					'featured' => array( 'checkbox', 'Mostrar en la página de inicio', 'En el inicio se ven las fotos marcadas (ideal: 8), en el orden de la columna "Orden".' ),
				),
			),
		),
		'mnr_review'  => array(
			'details' => array(
				'title'  => 'Reseña',
				'fields' => array(
					'text'     => array( 'textarea', 'Texto de la reseña', 'Copiala tal cual de Google, sin comillas.' ),
					'rating'   => array( 'select', 'Estrellas', '', array( 'options' => array( '5' => '★★★★★ (5)', '4' => '★★★★ (4)', '3' => '★★★ (3)', '2' => '★★ (2)', '1' => '★ (1)' ) ) ),
					'service'  => array( 'text', 'Servicio (opcional)', 'Ej.: Mantenimiento de PC. Si lo completás, se muestra debajo del nombre.' ),
					'date'     => array( 'text', 'Fecha (opcional)', 'Ej.: octubre de 2026. Si la completás, se muestra debajo del nombre.' ),
					'featured' => array( 'checkbox', 'Mostrar en la página de inicio', 'La primera (según el orden) sale más grande.' ),
				),
			),
		),
		'mnr_faq'     => array(
			'details' => array(
				'title'  => 'Respuesta',
				'fields' => array(
					'answer'    => array( 'textarea', 'Respuesta', '', array( 'rows' => 5 ) ),
					'placement' => array( 'select', 'Dónde se muestra', '', array( 'options' => array( 'home' => 'Página de inicio', 'quote' => 'Página Cotizar reparación' ) ) ),
				),
			),
		),
		'page'        => array( 'seo' => $seo ),
	);
}

add_action(
	'add_meta_boxes',
	function ( $post_type, $post ) {
		$groups = mnr_field_groups()[ $post_type ] ?? array();
		foreach ( $groups as $id => $group ) {
			add_meta_box( "mnr_$id", $group['title'], 'mnr_render_field_box', $post_type, $group['context'] ?? 'normal', 'high', array( 'group' => $group ) );
		}
		if ( 'page' === $post_type && mnr_page_template_key( $post->ID ) ) {
			add_meta_box( 'mnr_notice', 'Cómo se edita esta página', 'mnr_render_page_notice_box', 'page', 'normal', 'high' );
		}
		if ( 'mnr_service' === $post_type ) {
			remove_meta_box( 'pageparentdiv', 'mnr_service', 'side' );
			add_meta_box( 'mnr_order', 'Orden en la página Servicios', 'mnr_render_order_box', 'mnr_service', 'side' );
		}
		if ( in_array( $post_type, array( 'mnr_work', 'mnr_review', 'mnr_faq' ), true ) ) {
			remove_meta_box( 'pageparentdiv', $post_type, 'side' );
			add_meta_box( 'mnr_order', 'Orden', 'mnr_render_order_box', $post_type, 'side' );
		}
	},
	10,
	2
);

/**
 * "Orden" box. Replaces "Page Attributes", whose other fields are unused.
 *
 * @param WP_Post $post Post.
 */
function mnr_render_order_box( $post ) {
	printf( '<p><input type="number" name="menu_order" value="%d" style="width:6em"></p><p class="description">Número: el 1 va primero.</p>', (int) $post->menu_order );
}

/**
 * Template key of a page built by the theme ('home', 'services', 'quote'…), or ''.
 *
 * @param int $id Page ID.
 * @return string
 */
function mnr_page_template_key( $id ) {
	if ( (int) get_option( 'page_on_front' ) === (int) $id ) {
		return 'home';
	}
	$template = get_page_template_slug( $id );
	return preg_match( '/^page-(services|quote|contact|works)\.php$/', (string) $template, $m ) ? $m[1] : '';
}

/**
 * Notice for pages the theme builds itself: the editor content is not used.
 *
 * @param WP_Post $post Page.
 */
function mnr_render_page_notice_box( $post ) {
	$messages = array(
		'home'     => 'Los servicios, trabajos, reseñas y preguntas del inicio se editan en sus menús (Servicios, Trabajos, Reseñas, Preguntas frecuentes). Las fotos principales y los comparadores "antes y después", en <b>Ajustes de MNR</b>.',
		'services' => 'La lista sale de <b>Servicios</b>: cada tarjeta tiene su foto y su texto en el servicio.',
		'quote'    => 'Los precios se editan en <b>Precios del cotizador</b>; las preguntas, en <b>Preguntas frecuentes</b> (las marcadas para "Cotizar reparación").',
		'contact'  => 'Dirección, WhatsApp, email y horarios se editan en <b>Ajustes de MNR</b>.',
		'works'    => 'Las fotos se agregan en <b>Trabajos</b>.',
	);
	$key = mnr_page_template_key( $post->ID );
	echo '<p>Esta página la arma el tema: el texto del editor de abajo no se muestra en el sitio.</p><p>' . wp_kses_post( $messages[ $key ] ?? '' ) . '</p><p>Desde acá podés cambiar el título y la descripción para Google.</p>';
}

/**
 * Renders a field box.
 *
 * @param WP_Post $post Post.
 * @param array   $box  Meta box data; args.group holds the group definition.
 */
function mnr_render_field_box( $post, $box ) {
	wp_nonce_field( 'mnr_fields', 'mnr_fields_nonce' );
	echo '<div class="mnr-fields">';
	foreach ( $box['args']['group']['fields'] as $key => $def ) {
		mnr_render_field( $post->ID, $key, $def );
	}
	echo '</div>';
}

/**
 * Renders one field.
 *
 * @param int    $id  Post ID.
 * @param string $key Field key.
 * @param array  $def Definition [type, label, help, options].
 */
function mnr_render_field( $id, $key, $def ) {
	list( $type, $label ) = $def;
	$help    = $def[2] ?? '';
	$options = $def[3] ?? array();
	$value   = get_post_meta( $id, "_mnr_$key", true );
	$name    = "mnr[$key]";
	$field   = "mnr-$key";
	echo '<div class="mnr-field mnr-field--' . esc_attr( $type ) . '">';
	if ( 'checkbox' === $type ) {
		printf( '<label><input type="checkbox" name="%s" value="1" %s> <b>%s</b></label>', esc_attr( $name ), checked( (bool) $value, true, false ), esc_html( $label ) );
	} else {
		printf( '<label class="mnr-field__label" for="%s">%s</label>', esc_attr( $field ), esc_html( $label ) );
	}
	switch ( $type ) {
		case 'text':
			printf( '<input type="text" class="large-text" id="%s" name="%s" value="%s">', esc_attr( $field ), esc_attr( $name ), esc_attr( $value ) );
			break;
		case 'number':
			printf( '<input type="number" id="%s" name="%s" value="%s" style="width:6em">', esc_attr( $field ), esc_attr( $name ), esc_attr( $value ) );
			break;
		case 'textarea':
		case 'html':
			printf( '<textarea class="large-text" rows="%d" id="%s" name="%s"%s>%s</textarea>', (int) ( $options['rows'] ?? 3 ), esc_attr( $field ), esc_attr( $name ), isset( $options['counter'] ) ? ' data-counter="' . (int) $options['counter'] . '"' : '', esc_textarea( $value ) );
			break;
		case 'lines':
			printf( '<textarea class="large-text" rows="6" id="%s" name="%s">%s</textarea>', esc_attr( $field ), esc_attr( $name ), esc_textarea( implode( "\n", (array) $value ) ) );
			break;
		case 'select':
			printf( '<select id="%s" name="%s">', esc_attr( $field ), esc_attr( $name ) );
			foreach ( $options['options'] as $option_value => $option_label ) {
				printf( '<option value="%s" %s>%s</option>', esc_attr( $option_value ), selected( (string) $value, (string) $option_value, false ), esc_html( $option_label ) );
			}
			echo '</select>';
			break;
		case 'icon':
			printf( '<span class="mnr-icon"><select id="%s" name="%s" class="mnr-icon__select">', esc_attr( $field ), esc_attr( $name ) );
			foreach ( mnr_available_icons() as $icon ) {
				printf( '<option value="%1$s" %2$s>%1$s</option>', esc_attr( $icon ), selected( $value, $icon, false ) );
			}
			echo '</select> <span class="mnr-icon__preview" aria-hidden="true"></span></span>';
			break;
		case 'image':
			mnr_field_media( $name, $value, 'image' );
			break;
		case 'pdf':
			mnr_field_media( $name, $value, 'application/pdf' );
			break;
		case 'faq':
			echo '<div class="mnr-repeater" data-name="' . esc_attr( $name ) . '">';
			foreach ( (array) $value as $i => $pair ) {
				mnr_faq_row( $name, $i, $pair[0] ?? '', $pair[1] ?? '' );
			}
			echo '<p><button type="button" class="button mnr-add" data-template="faq">+ Agregar pregunta</button></p></div>';
			// Row template cloned by admin.js, which fills in {{name}} and {{i}}.
			echo '<script type="text/html" id="tmpl-mnr-faq">';
			mnr_faq_row( '{{name}}', '{{i}}', '', '' );
			echo '</script>';
			break;
	}
	if ( $help ) {
		echo '<p class="description">' . wp_kses( $help, array( 'code' => array(), 'b' => array() ) ) . '</p>';
	}
	echo '</div>';
}

/**
 * One question/answer row of the FAQ repeater.
 *
 * @param string     $name     Base field name.
 * @param int|string $i        Row index.
 * @param string     $question Question.
 * @param string     $answer   Answer.
 */
function mnr_faq_row( $name, $i, $question, $answer ) {
	printf(
		'<div class="mnr-repeater__row"><input type="text" class="large-text" name="%1$s[%2$s][0]" value="%3$s" placeholder="Pregunta"><textarea class="large-text" rows="3" name="%1$s[%2$s][1]" placeholder="Respuesta">%4$s</textarea><p class="mnr-repeater__actions"><button type="button" class="button mnr-move-up">↑ Subir</button> <button type="button" class="button mnr-move-down">↓ Bajar</button> <button type="button" class="button-link mnr-remove">Quitar</button></p></div>',
		esc_attr( $name ),
		esc_attr( $i ),
		esc_attr( $question ),
		esc_textarea( $answer )
	);
}

/**
 * Sanitizes a submitted value according to its field type.
 *
 * @param string $type  Field type.
 * @param mixed  $value Submitted value.
 * @return mixed '' or an empty array means "delete the meta".
 */
function mnr_sanitize_field( $type, $value ) {
	switch ( $type ) {
		case 'text':
		case 'select':
		case 'icon':
			return sanitize_text_field( (string) $value );
		case 'number':
			return '' === trim( (string) $value ) ? '' : (int) $value;
		case 'textarea':
			return sanitize_textarea_field( (string) $value );
		case 'html':
			return trim( wp_kses( (string) $value, array( 'strong' => array(), 'b' => array(), 'em' => array(), 'a' => array( 'href' => array(), 'target' => array(), 'rel' => array() ) ) ) );
		case 'lines':
			return array_values( array_filter( array_map( 'sanitize_text_field', preg_split( '/\r?\n/', (string) $value ) ), 'strlen' ) );
		case 'checkbox':
			return $value ? 1 : '';
		case 'image':
		case 'pdf':
			return absint( $value ) ? absint( $value ) : '';
		case 'faq':
			$pairs = array();
			foreach ( (array) $value as $pair ) {
				$question = sanitize_text_field( $pair[0] ?? '' );
				$answer   = sanitize_textarea_field( $pair[1] ?? '' );
				if ( '' !== $question && '' !== $answer ) {
					$pairs[] = array( $question, $answer );
				}
			}
			return $pairs;
	}
	return '';
}

add_action(
	'save_post',
	function ( $id, $post ) {
		if ( ! isset( $_POST['mnr_fields_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['mnr_fields_nonce'] ), 'mnr_fields' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $id ) || ! current_user_can( 'edit_post', $id ) ) {
			return;
		}
		$input = isset( $_POST['mnr'] ) && is_array( $_POST['mnr'] ) ? wp_unslash( $_POST['mnr'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per field below.
		foreach ( mnr_field_groups()[ $post->post_type ] ?? array() as $group ) {
			foreach ( $group['fields'] as $key => $def ) {
				$value = mnr_sanitize_field( $def[0], $input[ $key ] ?? '' );
				if ( '' === $value || array() === $value ) {
					delete_post_meta( $id, "_mnr_$key" );
				} else {
					update_post_meta( $id, "_mnr_$key", $value );
				}
			}
		}
	},
	10,
	2
);

/**
 * Stores the average color of a work's photo; the gallery paints it as the
 * placeholder while the photo loads. Recomputed only when the featured image
 * changes, because it decodes the whole file.
 *
 * @param int $id Work post ID.
 */
function mnr_work_color( $id ) {
	$photo = get_post_thumbnail_id( $id );
	if ( ! $photo || (int) get_post_meta( $id, '_mnr_color_source', true ) === (int) $photo ) {
		return;
	}
	$path = get_attached_file( $photo );
	if ( ! $path || ! is_readable( $path ) || ! function_exists( 'imagecreatefromstring' ) ) {
		return;
	}
	$image = @imagecreatefromstring( (string) file_get_contents( $path ) ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged, WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local file; GD warns on formats it cannot decode.
	if ( ! $image ) {
		return;
	}
	// Resampling to 1x1 averages every pixel.
	$pixel = imagecreatetruecolor( 1, 1 );
	imagecopyresampled( $pixel, $image, 0, 0, 0, 0, 1, 1, imagesx( $image ), imagesy( $image ) );
	$color = imagecolorat( $pixel, 0, 0 );
	update_post_meta( $id, '_mnr_color', sprintf( '#%02x%02x%02x', ( $color >> 16 ) & 255, ( $color >> 8 ) & 255, $color & 255 ) );
	update_post_meta( $id, '_mnr_color_source', $photo );
}
add_action( 'save_post_mnr_work', fn( $id ) => mnr_work_color( $id ), 20 );

// Theme-built pages ignore the editor content, so hide the editor to avoid confusion.
add_action(
	'admin_head-post.php',
	function () {
		global $post;
		if ( $post && 'page' === $post->post_type && mnr_page_template_key( $post->ID ) ) {
			echo '<style>#postdivrich{display:none}</style>';
		}
	}
);
