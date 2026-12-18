<?php
/**
 * Site header: <head>, top bar with navigation and the mobile menu.
 *
 * @package mnr
 */

defined( 'ABSPATH' ) || exit;

$mnr_tpl  = mnr_template();
$mnr_home = 'home' === $mnr_tpl ? '#top' : mnr_home_url();
$mnr_svc  = in_array( $mnr_tpl, array( 'services', 'service' ), true );
$mnr_menu = mnr_services_menu();
// "Current page" marker for the desktop and mobile navigation.
$mnr_act = function ( $key, $mobile = false ) use ( $mnr_tpl, $mnr_svc ) {
	$on = ( 'services' === $key ) ? $mnr_svc : ( $key === $mnr_tpl );
	if ( ! $on ) {
		return '';
	}
	return $mobile ? ' aria-current="page"' : ' aria-current="page" class="is-active"';
};
?><!DOCTYPE html>
<html lang="es-AR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="theme-color" content="#0a1238">
<?php mnr_head_icons(); ?>
  <script>document.documentElement.classList.add('js')</script>
  <?php mnr_head_seo(); ?>
  <?php mnr_head_preload(); ?>
  <?php mnr_head_css(); ?>
<?php wp_head(); ?>
</head>
<body class="<?php echo 'home' === $mnr_tpl ? 'site home' : 'site'; ?>">
<?php wp_body_open(); ?>
  <a class="h-skip" href="#content">Saltar al contenido</a>
  <!-- Header and navigation -->
  <header class="site-header">
    <script>try{var n=performance.getEntriesByType('navigation')[0];if(n&&n.type!=='navigate'&&sessionStorage.getItem('mnr-hdr:'+location.pathname)==='1')document.currentScript.parentNode.classList.add('is-scrolled','no-anim')}catch(e){}</script>
    <div class="wrap site-header__inner">
      <a aria-label="MNR Computación, inicio" class="brand" href="<?php echo esc_url( $mnr_home ); ?>"><img class="brand__light" decoding="async" src="<?php echo esc_url( mnr_asset( 'assets/img/logo-1x.webp' ) ); ?>" alt="MNR Computación" width="238" height="72" srcset="<?php echo esc_attr( mnr_asset( 'assets/img/logo-1x.webp' ) ); ?> 1x, <?php echo esc_attr( mnr_asset( 'assets/img/logo-2x.webp' ) ); ?> 2x"><img class="brand__dark" decoding="async" src="<?php echo esc_url( mnr_asset( 'assets/img/logo-dark-1x.webp' ) ); ?>" alt="" width="259" height="80" srcset="<?php echo esc_attr( mnr_asset( 'assets/img/logo-dark-1x.webp' ) ); ?> 1x, <?php echo esc_attr( mnr_asset( 'assets/img/logo-dark-2x.webp' ) ); ?> 2x"></a>
      <nav class="nav" aria-label="Principal">
        <a href="<?php echo esc_url( $mnr_home ); ?>"<?php echo $mnr_act( 'home' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed attribute string. ?>>Inicio</a>
        <div class="nav__dd">
          <a<?php echo $mnr_act( 'services' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed attribute string. ?> href="<?php echo esc_url( mnr_url( 'services' ) ); ?>">Servicios <svg class="h-dd-chev" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg></a>
          <div class="nav__menu" id="services-menu">
            <div class="nav__menu-inner">
              <a class="nav__menu-all" href="<?php echo esc_url( mnr_url( 'services' ) ); ?>">Todos los servicios</a>
<?php foreach ( $mnr_menu as $mnr_list ) : foreach ( $mnr_list as $mnr_s ) : ?>
              <a href="<?php echo esc_url( get_permalink( $mnr_s ) ); ?>"><?php echo esc_html( mnr_short_name( $mnr_s ) ); ?></a>
<?php endforeach; endforeach; ?>
            </div>
          </div>
        </div>
        <a<?php echo $mnr_act( 'works' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed attribute string. ?> href="<?php echo esc_url( mnr_url( 'works' ) ); ?>">Trabajos</a>
        <a<?php echo $mnr_act( 'contact' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed attribute string. ?> href="<?php echo esc_url( mnr_url( 'contact' ) ); ?>">Contacto</a>
      </nav>
      <div class="header-actions">
        <a class="btn btn--primary h-header-cta" href="<?php echo esc_url( mnr_url( 'quote' ) ); ?>">Cotizar reparación</a>
        <button type="button" class="hamburger" data-menu-toggle aria-controls="mobile-menu-panel" aria-expanded="false" aria-label="Abrir menú"><span class="hamburger__bars" aria-hidden="true"><i></i><i></i></span></button>
      </div>
    </div>
    <div class="mobile-menu" id="mobile-menu-panel" data-mobile-menu>
      <nav class="mm" aria-label="Menú móvil">
        <div class="mm__top">
          <a href="<?php echo esc_url( $mnr_home ); ?>"<?php echo $mnr_act( 'home', true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed attribute string. ?>>Inicio</a>
          <a<?php echo $mnr_act( 'services', true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed attribute string. ?> href="<?php echo esc_url( mnr_url( 'services' ) ); ?>">Servicios</a>
          <a<?php echo $mnr_act( 'works', true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed attribute string. ?> href="<?php echo esc_url( mnr_url( 'works' ) ); ?>">Trabajos</a>
          <a<?php echo $mnr_act( 'contact', true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed attribute string. ?> href="<?php echo esc_url( mnr_url( 'contact' ) ); ?>">Contacto</a>
          <a<?php echo $mnr_act( 'quote', true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed attribute string. ?> href="<?php echo esc_url( mnr_url( 'quote' ) ); ?>">Cotizar reparación</a>
        </div>
<?php foreach ( $mnr_menu as $mnr_group => $mnr_list ) : ?>
        <div class="mm__group">
          <p class="mm__label"><?php echo esc_html( $mnr_group ); ?></p>
<?php foreach ( $mnr_list as $mnr_s ) : ?>
          <a href="<?php echo esc_url( get_permalink( $mnr_s ) ); ?>"><?php echo esc_html( mnr_short_name( $mnr_s ) ); ?><?php echo mnr_svg_chevron(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?></a>
<?php endforeach; ?>
        </div>
<?php endforeach; ?>
      </nav>
      <div class="mm__foot">
        <a href="<?php echo esc_url( mnr_wa_link() ); ?>" target="_blank" rel="noopener" class="btn btn--wa"><?php echo mnr_svg_whatsapp(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?> Escribinos por WhatsApp</a>
        <p class="mm__status status" data-status><span class="status__dot" aria-hidden="true"></span><span data-status-text>Lun a Sáb · <?php echo esc_html( mnr_setting( 'street' ) . ', ' . mnr_setting( 'city' ) ); ?></span></p>
      </div>
    </div>
  </header>
