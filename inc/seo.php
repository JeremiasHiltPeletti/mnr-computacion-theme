<?php
/**
 * SEO: <title>, meta description, canonical, Open Graph / Twitter, favicons
 * and JSON-LD (LocalBusiness on the home page, FAQPage on home and quote).
 * Every URL comes from home_url() or the theme folder: nothing is hard-coded.
 *
 * @package mnr
 */

defined( 'ABSPATH' ) || exit;

const MNR_BRAND = 'MNR Computación';

/**
 * Page title (the <title> text).
 *
 * @return string
 */
function mnr_seo_title() {
	if ( is_singular() ) {
		$id    = get_queried_object_id();
		$title = trim( (string) get_post_meta( $id, '_mnr_seo_title', true ) );
		if ( $title ) {
			return $title;
		}
		if ( is_singular( 'mnr_service' ) ) {
			return get_the_title( $id ) . ' en Paraná | ' . MNR_BRAND;
		}
		if ( is_front_page() ) {
			return MNR_BRAND;
		}
		return get_the_title( $id ) . ' | ' . MNR_BRAND;
	}
	if ( is_404() ) {
		return 'Página no encontrada | ' . MNR_BRAND;
	}
	return MNR_BRAND;
}

/**
 * Meta description.
 *
 * @return string
 */
function mnr_seo_description() {
	if ( is_singular() ) {
		$id          = get_queried_object_id();
		$description = trim( (string) get_post_meta( $id, '_mnr_seo_description', true ) );
		if ( $description ) {
			return $description;
		}
		if ( is_singular( 'mnr_service' ) ) {
			return (string) get_post_meta( $id, '_mnr_lead', true );
		}
	}
	return (string) get_bloginfo( 'description' );
}

/**
 * Canonical URL.
 *
 * @return string
 */
function mnr_seo_url() {
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		return get_permalink( get_queried_object_id() );
	}
	return home_url( add_query_arg( array() ) );
}

/**
 * Print the SEO tags. Called from header.php.
 */
function mnr_head_seo() {
	$title       = mnr_seo_title();
	$description = mnr_seo_description();
	$url         = mnr_seo_url();
	// Versioned (?v=<hash>): when the image changes so does the URL, and WhatsApp/Facebook re-fetch it.
	$image = mnr_asset( 'assets/img/og.jpg' );
	echo '<title>' . esc_html( $title ) . "</title>\n";
	if ( $description ) {
		echo '  <meta name="description" content="' . esc_attr( $description ) . "\">\n";
	}
	if ( ! is_404() ) {
		echo '  <link rel="canonical" href="' . esc_url( $url ) . "\">\n";
	}
	$og = array(
		'og:type'         => 'website',
		'og:locale'       => 'es_AR',
		'og:site_name'    => MNR_BRAND,
		'og:title'        => $title,
		'og:description'  => $description,
		'og:url'          => $url,
		'og:image'        => $image,
		'og:image:width'  => '1200',
		'og:image:height' => '630',
		'og:image:alt'    => 'Técnico de MNR Computación trabajando sobre una motherboard en el taller de Paraná',
	);
	foreach ( $og as $k => $v ) {
		printf( "  <meta property=\"%s\" content=\"%s\">\n", esc_attr( $k ), esc_attr( $v ) );
	}
	$twitter = array(
		'twitter:card'        => 'summary_large_image',
		'twitter:title'       => $title,
		'twitter:description' => $description,
		'twitter:image'       => $image,
	);
	foreach ( $twitter as $k => $v ) {
		printf( "  <meta name=\"%s\" content=\"%s\">\n", esc_attr( $k ), esc_attr( $v ) );
	}
}

/**
 * Favicons. The 48×48 favicon.ico belongs in the site root
 * (public_html/favicon.ico): copy it from assets/img/favicon.ico on install
 * (see README). If it is missing, the link points to the theme's copy.
 */
function mnr_head_icons() {
	$ico = file_exists( ABSPATH . 'favicon.ico' ) ? home_url( '/favicon.ico' ) : MNR_URI . '/assets/img/favicon.ico';
	printf( "  <link rel=\"icon\" href=\"%s\" sizes=\"48x48\">\n", esc_url( $ico ) );
	printf( "  <link rel=\"icon\" type=\"image/svg+xml\" href=\"%s\">\n", esc_url( mnr_asset( 'assets/img/favicon.svg' ) ) );
	printf( "  <link rel=\"apple-touch-icon\" href=\"%s\">\n", esc_url( mnr_asset( 'assets/img/apple-touch-icon.png' ) ) );
	printf( "  <link rel=\"icon\" type=\"image/png\" sizes=\"192x192\" href=\"%s\">\n", esc_url( mnr_asset( 'assets/img/icon-192.png' ) ) );
}
// The theme prints its own icons; skip the Customizer site icon so they are not duplicated.
remove_action( 'wp_head', 'wp_site_icon', 99 );

/**
 * Published FAQs for a placement ('home' or 'quote'), in order.
 *
 * @param string $placement Placement key.
 * @return WP_Post[]
 */
function mnr_faqs( $placement ) {
	return get_posts(
		array(
			'post_type'      => 'mnr_faq',
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
			'meta_key'       => '_mnr_placement', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- a few dozen FAQ posts at most.
			'meta_value'     => $placement,       // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- a few dozen FAQ posts at most.
		)
	);
}

/**
 * Print a <script type="application/ld+json"> block.
 *
 * @param array $data Structured data.
 */
function mnr_jsonld( $data ) {
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON encoded with JSON_HEX_TAG, so it cannot close the <script>.
	echo "  <script type=\"application/ld+json\">\n" . wp_json_encode( $data, JSON_HEX_TAG | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "\n  </script>\n";
}

add_action(
	'wp_head',
	function () {
		$template = mnr_template();
		if ( 'home' === $template ) {
			$home  = home_url( '/' );
			$hours = array();
			foreach ( mnr_hours_groups() as $group ) {
				if ( ! $group['open'] ) {
					continue;
				}
				$days    = array_map( fn( $d ) => MNR_DAYS_EN[ $d ], $group['days'] );
				$hours[] = array(
					'@type'     => 'OpeningHoursSpecification',
					'dayOfWeek' => 1 === count( $days ) ? $days[0] : $days,
					'opens'     => str_pad( $group['opens'], 5, '0', STR_PAD_LEFT ),
					'closes'    => str_pad( $group['closes'], 5, '0', STR_PAD_LEFT ),
				);
			}
			$offers = array();
			foreach ( mnr_services_menu() as $services ) {
				foreach ( $services as $service ) {
					$offers[] = array(
						'@type'       => 'Offer',
						'itemOffered' => array(
							'@type' => 'Service',
							'name'  => mnr_short_name( $service ),
							'url'   => get_permalink( $service ),
						),
					);
				}
			}
			$business = array(
				'@context'                  => 'https://schema.org',
				'@type'                     => array( 'LocalBusiness', 'ComputerStore' ),
				'@id'                       => $home . '#negocio',
				'name'                      => MNR_BRAND,
				'description'               => 'Servicio técnico en Paraná: reparación de PC, notebooks y celulares, instalación de Windows, armado de PC, recuperación de datos, venta de insumos e instalación de cámaras de seguridad.',
				'url'                       => $home,
				'image'                     => MNR_URI . '/assets/img/og.jpg',
				'logo'                      => MNR_URI . '/assets/img/logo-dark.webp',
				'telephone'                 => mnr_setting( 'phone' ),
				'email'                     => mnr_setting( 'email' ),
				'address'                   => array(
					'@type'           => 'PostalAddress',
					'streetAddress'   => mnr_setting( 'street' ),
					'addressLocality' => mnr_setting( 'city' ),
					'addressRegion'   => mnr_setting( 'province' ),
					'postalCode'      => mnr_setting( 'postcode' ),
					'addressCountry'  => 'AR',
				),
				'areaServed'                => array( '@type' => 'City', 'name' => mnr_setting( 'city' ) ),
				'openingHoursSpecification' => $hours,
			);
			if ( mnr_setting( 'google_rating' ) && mnr_setting( 'google_review_count' ) ) {
				$business['aggregateRating'] = array(
					'@type'       => 'AggregateRating',
					'ratingValue' => (string) mnr_setting( 'google_rating' ),
					'reviewCount' => (string) mnr_setting( 'google_review_count' ),
				);
			}
			$business['sameAs']          = array_values( array_filter( array( mnr_setting( 'instagram' ), mnr_setting( 'google_url' ) ) ) );
			$business['hasOfferCatalog'] = array( '@type' => 'OfferCatalog', 'name' => 'Servicios', 'itemListElement' => $offers );
			mnr_jsonld( $business );
		}
		if ( 'home' === $template || 'quote' === $template ) {
			$faqs = mnr_faqs( $template );
			if ( $faqs ) {
				mnr_jsonld(
					array(
						'@context'   => 'https://schema.org',
						'@type'      => 'FAQPage',
						'mainEntity' => array_map(
							fn( $faq ) => array(
								'@type'          => 'Question',
								'name'           => get_the_title( $faq ),
								'acceptedAnswer' => array( '@type' => 'Answer', 'text' => (string) get_post_meta( $faq->ID, '_mnr_answer', true ) ),
							),
							$faqs
						),
					)
				);
			}
		}
	},
	20
);
