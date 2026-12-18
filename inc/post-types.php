<?php
/**
 * Content types the owner edits: Services, Works, Reviews and FAQs
 * (plus the work category taxonomy).
 *
 * @package mnr
 */

defined( 'ABSPATH' ) || exit;

/**
 * Spanish admin labels for a post type.
 *
 * @param string $singular Singular noun ("servicio").
 * @param string $plural   Plural noun ("servicios").
 * @param bool   $feminine Whether the noun is feminine ("nueva reseña").
 * @return array
 */
function mnr_post_type_labels( $singular, $plural, $feminine = false ) {
	$singular_title = ucfirst( $singular );
	$plural_title   = ucfirst( $plural );
	$new            = $feminine ? 'nueva' : 'nuevo';
	return array(
		'name'               => $plural_title,
		'singular_name'      => $singular_title,
		'menu_name'          => $plural_title,
		'add_new'            => "Agregar $singular",
		'add_new_item'       => "Agregar $singular",
		'new_item'           => ucfirst( $new ) . " $singular",
		'edit_item'          => "Editar $singular",
		'view_item'          => "Ver $singular",
		'all_items'          => ( $feminine ? 'Todas las ' : 'Todos los ' ) . $plural,
		'search_items'       => "Buscar $plural",
		'not_found'          => "No hay $plural.",
		'not_found_in_trash' => "No hay $plural en la papelera.",
		'item_updated'       => $singular_title . ( $feminine ? ' actualizada.' : ' actualizado.' ),
		'item_published'     => $singular_title . ( $feminine ? ' publicada.' : ' publicado.' ),
	);
}

add_action(
	'init',
	function () {
		// Services: each one has its own page at /servicios/<slug>/ (public Spanish URL).
		register_post_type(
			'mnr_service',
			array(
				'labels'          => mnr_post_type_labels( 'servicio', 'servicios' ),
				'public'          => true,
				'has_archive'     => false,
				'show_in_rest'    => false,
				'menu_position'   => 4,
				'menu_icon'       => 'dashicons-hammer',
				'supports'        => array( 'title', 'page-attributes' ),
				'rewrite'         => array( 'slug' => 'servicios', 'with_front' => false ),
				'capability_type' => 'page',
				'map_meta_cap'    => true,
			)
		);

		// Works: gallery photos. They have no page of their own.
		$labels                          = mnr_post_type_labels( 'trabajo', 'trabajos' );
		$labels['featured_image']        = 'Foto del trabajo';
		$labels['set_featured_image']    = 'Elegir la foto';
		$labels['remove_featured_image'] = 'Quitar la foto';
		$labels['use_featured_image']    = 'Usar como foto del trabajo';
		register_post_type(
			'mnr_work',
			array(
				'labels'          => $labels,
				'public'          => false,
				'show_ui'         => true,
				'show_in_rest'    => false,
				'menu_position'   => 5,
				'menu_icon'       => 'dashicons-format-gallery',
				'supports'        => array( 'title', 'thumbnail', 'page-attributes' ),
				'capability_type' => 'page',
				'map_meta_cap'    => true,
			)
		);
		register_taxonomy(
			'mnr_work_category',
			'mnr_work',
			array(
				'labels'            => array(
					'name'          => 'Categorías',
					'singular_name' => 'Categoría',
					'add_new_item'  => 'Agregar categoría',
					'edit_item'     => 'Editar categoría',
					'search_items'  => 'Buscar categorías',
					'not_found'     => 'No hay categorías.',
				),
				'public'            => false,
				'show_ui'           => true,
				'show_admin_column' => true,
				'hierarchical'      => true, // Checkboxes instead of a tag input.
				'show_in_rest'      => false,
				'rewrite'           => false,
			)
		);

		register_post_type(
			'mnr_review',
			array(
				'labels'          => mnr_post_type_labels( 'reseña', 'reseñas', true ),
				'public'          => false,
				'show_ui'         => true,
				'show_in_rest'    => false,
				'menu_position'   => 6,
				'menu_icon'       => 'dashicons-star-filled',
				'supports'        => array( 'title', 'page-attributes' ),
				'capability_type' => 'page',
				'map_meta_cap'    => true,
			)
		);

		$labels              = mnr_post_type_labels( 'pregunta', 'preguntas frecuentes', true );
		$labels['all_items'] = 'Todas las preguntas';
		register_post_type(
			'mnr_faq',
			array(
				'labels'          => $labels,
				'public'          => false,
				'show_ui'         => true,
				'show_in_rest'    => false,
				'menu_position'   => 7,
				'menu_icon'       => 'dashicons-editor-help',
				'supports'        => array( 'title', 'page-attributes' ),
				'capability_type' => 'page',
				'map_meta_cap'    => true,
			)
		);
	}
);

// Classic editor everywhere: the theme does not use blocks.
add_filter( 'use_block_editor_for_post_type', '__return_false' );

// Custom title placeholder per post type.
add_filter(
	'enter_title_here',
	function ( $placeholder, $post ) {
		$placeholders = array(
			'mnr_service' => 'Nombre completo del servicio (ej.: Reparación de celulares)',
			'mnr_work'    => 'Qué muestra la foto (ej.: Cambio de pasta térmica)',
			'mnr_review'  => 'Nombre de quien dejó la reseña',
			'mnr_faq'     => 'La pregunta (ej.: ¿Qué métodos de pago aceptan?)',
		);
		return $placeholders[ $post->post_type ] ?? $placeholder;
	},
	10,
	2
);

/* -------------------------------------------- List table columns */

add_filter(
	'manage_mnr_work_posts_columns',
	function ( $columns ) {
		return array(
			'cb'                         => $columns['cb'],
			'mnr_photo'                  => 'Foto',
			'title'                      => 'Título',
			'taxonomy-mnr_work_category' => 'Categoría',
			'mnr_featured'               => 'En la home',
			'mnr_order'                  => 'Orden',
		);
	}
);
add_filter(
	'manage_mnr_service_posts_columns',
	function ( $columns ) {
		return array(
			'cb'        => $columns['cb'],
			'mnr_photo' => 'Foto',
			'title'     => 'Servicio',
			'mnr_home'  => 'En la home',
			'mnr_order' => 'Orden',
		);
	}
);
add_filter(
	'manage_mnr_review_posts_columns',
	function ( $columns ) {
		return array(
			'cb'           => $columns['cb'],
			'title'        => 'Nombre',
			'mnr_text'     => 'Reseña',
			'mnr_featured' => 'En la home',
			'mnr_order'    => 'Orden',
		);
	}
);
add_filter(
	'manage_mnr_faq_posts_columns',
	function ( $columns ) {
		return array(
			'cb'            => $columns['cb'],
			'title'         => 'Pregunta',
			'mnr_placement' => 'Dónde se muestra',
			'mnr_order'     => 'Orden',
		);
	}
);
foreach ( array( 'mnr_work', 'mnr_service', 'mnr_review', 'mnr_faq' ) as $mnr_post_type ) {
	add_action(
		"manage_{$mnr_post_type}_posts_custom_column",
		function ( $column, $id ) {
			switch ( $column ) {
				case 'mnr_photo':
					// Works use the featured image; services use their card photo.
					$photo = 'mnr_work' === get_post_type( $id ) ? get_post_thumbnail_id( $id ) : (int) get_post_meta( $id, '_mnr_card_photo', true );
					echo $photo ? wp_get_attachment_image( $photo, 'thumbnail', false, array( 'style' => 'width:60px;height:60px;object-fit:cover;border-radius:4px' ) ) : '—';
					break;
				case 'mnr_featured':
					echo get_post_meta( $id, '_mnr_featured', true ) ? '★ Sí' : '—';
					break;
				case 'mnr_home':
					$sizes = array( 'xl' => 'Grande', 'row' => 'Mediana', 'small' => 'Chica' );
					echo esc_html( $sizes[ get_post_meta( $id, '_mnr_home_size', true ) ] ?? '—' );
					break;
				case 'mnr_text':
					echo esc_html( wp_trim_words( (string) get_post_meta( $id, '_mnr_text', true ), 14 ) );
					break;
				case 'mnr_placement':
					echo 'quote' === get_post_meta( $id, '_mnr_placement', true ) ? 'Cotizar reparación' : 'Inicio';
					break;
				case 'mnr_order':
					echo (int) get_post_field( 'menu_order', $id );
					break;
			}
		},
		10,
		2
	);
}
unset( $mnr_post_type );

// Admin lists use the same order as the site.
add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( is_admin() && $query->is_main_query() && in_array( $query->get( 'post_type' ), array( 'mnr_service', 'mnr_work', 'mnr_review', 'mnr_faq' ), true ) && ! $query->get( 'orderby' ) ) {
			$query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'ASC' ) );
		}
	}
);

// Save notices per post type ("Servicio guardado." instead of "Entrada actualizada.").
add_filter(
	'post_updated_messages',
	function ( $messages ) {
		global $post;
		// post type => [label, has a public page].
		$post_types = array( 'mnr_service' => array( 'Servicio', true ), 'mnr_work' => array( 'Trabajo', false ), 'mnr_review' => array( 'Reseña', false ), 'mnr_faq' => array( 'Pregunta', false ) );
		foreach ( $post_types as $post_type => $data ) {
			list( $label, $is_public ) = $data;
			$feminine = in_array( $post_type, array( 'mnr_review', 'mnr_faq' ), true );
			$view     = $is_public && $post ? ' <a href="' . esc_url( get_permalink( $post ) ) . '" target="_blank">Ver en el sitio</a>' : '';
			$saved    = $feminine ? 'guardada' : 'guardado';

			$messages[ $post_type ]     = array_fill( 0, 11, '' );
			$messages[ $post_type ][1]  = "$label $saved. Los cambios ya se ven en el sitio.$view";
			$messages[ $post_type ][4]  = "$label $saved.$view";
			$messages[ $post_type ][6]  = ( $feminine ? 'Publicada' : 'Publicado' ) . ". Ya se ve en el sitio.$view";
			$messages[ $post_type ][7]  = "$label $saved.";
			$messages[ $post_type ][8]  = "$label $saved.";
			$messages[ $post_type ][10] = 'Borrador guardado.';
		}
		return $messages;
	}
);
