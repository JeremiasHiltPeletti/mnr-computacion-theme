<?php
/**
 * Legal pages support: links to the privacy policy and the terms, the ARCA
 * "Data Fiscal" badge, and shortcodes that keep the legal pages in sync with
 * "Ajustes de MNR" (business data and service terms are edited in one place).
 *
 * The pages themselves are ordinary WordPress pages rendered by page.php:
 * "Política de privacidad" (Settings → Privacy) and "Términos y condiciones"
 * (slug terminos-y-condiciones).
 *
 * @package mnr
 */

defined( 'ABSPATH' ) || exit;

/** Slug of the terms page. */
const MNR_TERMS_SLUG = 'terminos-y-condiciones';

/**
 * URL of the published privacy policy page, or '' when there is none.
 *
 * @return string
 */
function mnr_privacy_url() {
	return (string) get_privacy_policy_url();
}

/**
 * URL of the published terms page, or '' when there is none.
 *
 * @return string
 */
function mnr_terms_url() {
	$page = get_page_by_path( MNR_TERMS_SLUG );
	return $page && 'publish' === $page->post_status ? (string) get_permalink( $page ) : '';
}

/**
 * Short notice shown where personal data is collected (contact form, quote).
 * Ley 25.326 art. 6 asks to inform before collecting; the full text lives on
 * the privacy page.
 *
 * @return string HTML.
 */
function mnr_privacy_notice() {
	$text = 'Usamos estos datos solo para responder tu consulta por WhatsApp; no los guardamos en este sitio.';
	$url  = mnr_privacy_url();
	if ( $url ) {
		$text .= ' <a href="' . esc_url( $url ) . '">Política de privacidad</a>.';
	}
	return $text;
}

/* --------------------------------------------------------------- Shortcodes */

/**
 * [mnr_business_data]: who is responsible for the site and the data
 * (trade name, holder, CUIT, address, email, WhatsApp), from the settings.
 *
 * @return string
 */
function mnr_business_data_shortcode() {
	$rows = array(
		'Nombre comercial' => 'MNR Computación',
		'Titular'          => esc_html( (string) mnr_setting( 'legal_name' ) ),
		'CUIT'             => esc_html( (string) mnr_setting( 'tax_id' ) ),
		'Domicilio'        => esc_html( mnr_address() ),
		'Email'            => mnr_setting( 'email' ) ? '<a href="mailto:' . esc_attr( antispambot( mnr_setting( 'email' ) ) ) . '">' . esc_html( antispambot( mnr_setting( 'email' ) ) ) . '</a>' : '',
		'WhatsApp'         => mnr_setting( 'phone' ) ? '<a href="' . esc_url( mnr_wa_link() ) . '" target="_blank" rel="noopener">' . esc_html( mnr_setting( 'phone' ) ) . '</a>' : '',
	);
	$html = '';
	foreach ( array_filter( $rows ) as $label => $value ) {
		$html .= '<li><b>' . esc_html( $label ) . ':</b> ' . $value . '</li>';
	}
	return '<ul class="mnr-business">' . $html . '</ul>';
}
add_shortcode( 'mnr_business_data', 'mnr_business_data_shortcode' );

/**
 * [mnr_service_terms]: the service terms from the settings (the same ones
 * the "Condiciones de servicio" dialog shows).
 *
 * @return string
 */
function mnr_service_terms_shortcode() {
	$html = '';
	foreach ( (array) mnr_setting( 'terms' ) as $term ) {
		if ( ! empty( $term[0] ) ) {
			$html .= '<h3>' . esc_html( $term[0] ) . '</h3><p>' . esc_html( $term[1] ?? '' ) . '</p>';
		}
	}
	return $html;
}
add_shortcode( 'mnr_service_terms', 'mnr_service_terms_shortcode' );

/* ------------------------------------------------------------------- Footer */

/** Legal links and the Data Fiscal badge for the footer bar. */
function mnr_footer_legal() {
	$links = array_filter(
		array(
			'Política de privacidad' => mnr_privacy_url(),
			'Términos y condiciones' => mnr_terms_url(),
		)
	);
	echo '<nav class="site-footer__legal" aria-label="Legales">';
	foreach ( $links as $label => $url ) {
		echo '<a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
	}
	echo '<a href="#condiciones" data-terms>Condiciones de servicio</a>';
	echo '</nav>';
}

/** ARCA "Data Fiscal" badge (Formulario 960/D), only once its link is set. */
function mnr_footer_data_fiscal() {
	$data_fiscal = (string) mnr_setting( 'data_fiscal_url' );
	if ( ! $data_fiscal ) {
		return;
	}
	// Local copy of ARCA's badge (their snippet loads it over plain http).
	printf(
		'<a class="site-footer__fiscal" href="%s" target="_F960AFIPInfo" rel="noopener"><img src="%s" srcset="%s 2x" width="44" height="60" alt="Data Fiscal (ARCA)" loading="lazy" decoding="async"></a>',
		esc_url( $data_fiscal ),
		esc_url( mnr_asset( 'assets/img/data-fiscal.webp' ) ),
		esc_url( mnr_asset( 'assets/img/data-fiscal-2x.webp' ) )
	);
}
