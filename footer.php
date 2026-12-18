<?php
/**
 * Site footer, floating WhatsApp button and document close.
 * The "Condiciones de servicio" dialog is built by site.js from the terms
 * saved in the MNR settings (window.MNR_SITE.terms).
 *
 * @package mnr
 */

defined( 'ABSPATH' ) || exit;

$mnr_home = 'home' === mnr_template() ? '#top' : mnr_home_url();
?>

  <!-- Footer -->
  <footer class="site-footer">
    <div class="wrap site-footer__grid">
      <div>
        <a aria-label="MNR Computación, inicio" class="brand" href="<?php echo esc_url( $mnr_home ); ?>"><img src="<?php echo esc_url( mnr_asset( 'assets/img/logo-1x.webp' ) ); ?>" alt="MNR Computación" width="238" height="72" loading="lazy" srcset="<?php echo esc_attr( mnr_asset( 'assets/img/logo-1x.webp' ) ); ?> 1x, <?php echo esc_attr( mnr_asset( 'assets/img/logo-2x.webp' ) ); ?> 2x" decoding="async"></a>
        <p class="site-footer__about">Reparación de computadoras y celulares, instalación de cámaras de seguridad y mantenimiento, con garantía escrita.</p>
        <p class="site-footer__about"><?php echo esc_html( mnr_address() ); ?></p>
<?php mnr_footer_data_fiscal(); ?>
      </div>
      <div>
        <div class="site-footer__title">Páginas</div>
        <div class="site-footer__links">
          <a href="<?php echo esc_url( $mnr_home ); ?>">Inicio</a>
          <a href="<?php echo esc_url( mnr_url( 'services' ) ); ?>">Servicios</a>
          <a href="<?php echo esc_url( mnr_url( 'works' ) ); ?>">Trabajos</a>
          <a href="<?php echo esc_url( mnr_url( 'quote' ) ); ?>">Cotizar reparación</a>
          <a href="<?php echo esc_url( mnr_url( 'contact' ) ); ?>">Contacto</a>
        </div>
      </div>
      <div>
        <div class="site-footer__title">Servicios</div>
        <div class="site-footer__links">
<?php foreach ( mnr_services_menu() as $mnr_list ) : foreach ( $mnr_list as $mnr_s ) : ?>
          <a href="<?php echo esc_url( get_permalink( $mnr_s ) ); ?>"><?php echo esc_html( mnr_short_name( $mnr_s ) ); ?></a>
<?php endforeach; endforeach; ?>
        </div>
      </div>
      <div>
        <div class="site-footer__title">Atención</div>
<?php mnr_hours_footer(); ?>
        <div class="site-footer__social">
<?php if ( mnr_setting( 'instagram' ) ) : ?>
          <a href="<?php echo esc_url( mnr_setting( 'instagram' ) ); ?>" target="_blank" rel="noopener" aria-label="Instagram de MNR Computación"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg></a>
<?php endif; ?>
          <a href="<?php echo esc_url( mnr_wa_link() ); ?>" target="_blank" rel="noopener" aria-label="WhatsApp de MNR Computación"><?php echo mnr_svg_whatsapp(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?></a>
        </div>
      </div>
    </div>
    <div class="site-footer__bar"><span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> MNR Computación. Todos los derechos reservados.</span><?php mnr_footer_legal(); ?></div>
    <a href="<?php echo esc_url( mnr_wa_link() ); ?>" target="_blank" rel="noopener" class="wa-fab is-hidden no-anim" aria-label="Consultar por WhatsApp"><?php echo mnr_svg_whatsapp(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?><span class="wa-fab__label">Consultar por WhatsApp</span></a>
  </footer>

<?php wp_footer(); ?>
</body>
</html>
