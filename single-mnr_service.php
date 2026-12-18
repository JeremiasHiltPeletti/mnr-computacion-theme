<?php
/**
 * Single service page (/servicios/<slug>/). All content and the cover photo
 * are rendered server-side, so no JS is needed to fill them in.
 *
 * @package mnr
 */

defined( 'ABSPATH' ) || exit;

get_header();
the_post();

$mnr_id         = get_the_ID();
$mnr_title      = get_the_title();
$mnr_short_name = mnr_short_name( $mnr_id );
$mnr_price      = mnr_field( $mnr_id, 'price' );
$mnr_price      = $mnr_price ? $mnr_price : 'Presupuesto sin cargo';
$mnr_turnaround = mnr_field( $mnr_id, 'turnaround' );
$mnr_turnaround = $mnr_turnaround ? $mnr_turnaround : 'Según el caso';
$mnr_quote_url  = mnr_url( 'quote' ) . '#' . get_post_field( 'post_name', $mnr_id );
$mnr_faq        = (array) mnr_field( $mnr_id, 'faq' );
$mnr_note       = mnr_field( $mnr_id, 'note' );
$mnr_brochure   = (int) mnr_field( $mnr_id, 'brochure' );
$mnr_arrow      = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
$mnr_check      = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg>';
$mnr_all        = array();
foreach ( mnr_services_menu() as $mnr_list ) {
	foreach ( $mnr_list as $mnr_s ) {
		$mnr_all[] = $mnr_s;
	}
}
?>

  <main id="content">

  <!-- Service hero: title, key facts and CTA -->
  <section class="page-hero sv-hero on-dark">
    <div class="wrap sv-hero__grid">
      <div class="sv-hero__text">
        <nav class="breadcrumb" aria-label="Estás en">
          <a href="<?php echo esc_url( mnr_home_url() ); ?>">Inicio</a>
          <?php echo mnr_svg_chevron(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?>

          <a href="<?php echo esc_url( mnr_url( 'services' ) ); ?>">Servicios</a>
          <?php echo mnr_svg_chevron(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?>

          <span class="current" id="svc-crumb" aria-current="page"><?php echo esc_html( $mnr_short_name ); ?></span>
        </nav>
        <h1 id="svc-title"><?php echo esc_html( $mnr_title ); ?></h1>
        <p class="page-hero__lead" id="svc-lead"><?php echo esc_html( mnr_field( $mnr_id, 'lead' ) ); ?></p>
        <dl class="sv-facts">
          <div><dt>Precio</dt><dd id="svc-price"><?php echo esc_html( $mnr_price ); ?></dd></div>
          <div><dt>Tiempo típico</dt><dd id="svc-time"><?php echo esc_html( $mnr_turnaround ); ?></dd></div>
          <div><dt>Garantía</dt><dd id="svc-warranty">30 días, por escrito</dd></div>
        </dl>
        <div class="sv-hero__cta">
          <a class="btn btn--primary btn--lg" href="<?php echo esc_url( $mnr_quote_url ); ?>" id="svc-quote-cta">Cotizar este servicio <?php echo mnr_svg_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?></a>
          <a href="<?php echo esc_url( mnr_wa_link( '¡Hola MNR Computación! Quiero consultar por: ' . $mnr_title . '.' ) ); ?>" target="_blank" rel="noopener" class="h-textlink" id="svc-wa">o consultanos por WhatsApp</a>
        </div>
      </div>
      <div class="sv-hero__media"><?php echo mnr_img( (int) mnr_field( $mnr_id, 'photo' ), 'mnr-720', MNR_SIZES['service'], array( 'id' => 'svc-cover', 'alt' => $mnr_title, 'loading' => false, 'fetchpriority' => 'high' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- mnr_img() escapes its attributes. ?></div>
    </div>
  </section>

  <!-- Mobile and tablet: service switcher (desktop uses the sidebar instead) -->
  <nav class="sv-switch" aria-label="Cambiar de servicio">
    <details class="sv-switch__dd">
      <summary>
        <span class="sv-switch__now"><small>Estás viendo</small><b id="svc-switch-now"><?php echo esc_html( $mnr_short_name ); ?></b></span>
        <span class="sv-switch__cta">Otros servicios <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></span>
      </summary>
      <div class="sv-switch__list">
<?php foreach ( $mnr_all as $mnr_s ) : $mnr_on = $mnr_s->ID === $mnr_id; ?>
          <a data-slug="<?php echo esc_attr( $mnr_s->post_name ); ?>" href="<?php echo esc_url( get_permalink( $mnr_s ) ); ?>"<?php echo $mnr_on ? ' class="is-active" aria-current="page"' : ''; ?>><?php echo esc_html( mnr_short_name( $mnr_s ) ); ?><?php echo $mnr_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?></a>
<?php endforeach; ?>
      </div>
    </details>
  </nav>

  <section class="section sv-main">
    <div class="wrap">
      <div class="svc-layout">
        <aside class="svc-side" aria-label="Servicios y resumen">
          <div class="svc-side__box">
            <h2>Todos los servicios</h2>
            <div class="svc-side__nav">
<?php foreach ( $mnr_all as $mnr_s ) : $mnr_on = $mnr_s->ID === $mnr_id; ?>
              <a data-slug="<?php echo esc_attr( $mnr_s->post_name ); ?>" href="<?php echo esc_url( get_permalink( $mnr_s ) ); ?>"<?php echo $mnr_on ? ' class="is-active" aria-current="page"' : ''; ?>><?php echo esc_html( mnr_short_name( $mnr_s ) ); ?></a>
<?php endforeach; ?>
            </div>
          </div>
          <div class="svc-side__sum">
            <p class="svc-side__name" id="svc-sum-name"><?php echo esc_html( $mnr_short_name ); ?></p>
            <dl>
              <div><dt>Precio</dt><dd id="svc-sum-price"><?php echo esc_html( $mnr_price ); ?></dd></div>
              <div><dt>Tiempo</dt><dd id="svc-sum-time"><?php echo esc_html( $mnr_turnaround ); ?></dd></div>
              <div><dt>Garantía</dt><dd>30 días</dd></div>
            </dl>
            <a class="btn btn--primary btn--block" href="<?php echo esc_url( $mnr_quote_url ); ?>" id="svc-quote-side">Cotizar este servicio</a>
<?php if ( $mnr_brochure ) : ?>
            <a href="<?php echo esc_url( wp_get_attachment_url( $mnr_brochure ) ); ?>" class="svc-side__pdf" id="svc-brochure" target="_blank" rel="noopener"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 22a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h8a2.4 2.4 0 0 1 1.704.706l3.588 3.588A2.4 2.4 0 0 1 20 8v12a2 2 0 0 1-2 2z"></path><path d="M14 2v5a1 1 0 0 0 1 1h5"></path><path d="M10 9H8"></path><path d="M16 13H8"></path><path d="M16 17H8"></path></svg> Descargar folleto (PDF)</a>
<?php endif; ?>
          </div>
        </aside>

        <div class="svc-detail">
          <p class="svc-detail__body" id="svc-body"><?php echo esc_html( mnr_field( $mnr_id, 'body' ) ); ?></p>

          <h2>Qué incluye</h2>
          <p class="svc-detail__intro" id="svc-intro"><?php echo esc_html( mnr_field( $mnr_id, 'intro' ) ); ?></p>
          <ul class="svc-checks" id="svc-checks"><?php foreach ( (array) mnr_field( $mnr_id, 'checks' ) as $mnr_c ) { echo '<li class="svc-check">' . mnr_icon( 'check' ) . '<span>' . esc_html( $mnr_c ) . '</span></li>'; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup built from escaped parts. ?></ul>

          <div class="svc-detail__pics">
            <div class="svc-detail__pic"><?php echo mnr_img( (int) mnr_field( $mnr_id, 'photo_a' ), 'mnr-800', MNR_SIZES['detail'], array( 'id' => 'svc-picA', 'alt' => $mnr_short_name . ': detalle del trabajo' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- mnr_img() escapes its attributes. ?></div>
            <div class="svc-detail__pic"><?php echo mnr_img( (int) mnr_field( $mnr_id, 'photo_b' ), 'mnr-800', MNR_SIZES['detail'], array( 'id' => 'svc-picB', 'alt' => $mnr_short_name . ': otro detalle del trabajo' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- mnr_img() escapes its attributes. ?></div>
          </div>

          <h2>Cómo es el proceso</h2>
          <ol class="sv-steps">
            <li><span class="sv-steps__n" aria-hidden="true">01</span><div><h3>Recepción y diagnóstico</h3><p>Revisamos el equipo hasta encontrar la causa de la falla.</p></div></li>
            <li><span class="sv-steps__n" aria-hidden="true">02</span><div><h3>Presupuesto claro</h3><p>Sin cargo y sin costos ocultos. Vos decidís si avanzamos.</p></div></li>
            <li><span class="sv-steps__n" aria-hidden="true">03</span><div><h3>Trabajo con aviso</h3><p>Te avisamos por WhatsApp en cada etapa.</p></div></li>
            <li><span class="sv-steps__n" aria-hidden="true">04</span><div><h3>Prueba y entrega</h3><p>Lo entregamos probado, con la garantía por escrito.</p></div></li>
          </ol>

          <h2>Características del servicio</h2>
          <p class="svc-detail__body" id="svc-features"><?php echo esc_html( mnr_field( $mnr_id, 'features' ) ); ?></p>
<?php if ( $mnr_note ) : ?>
          <div class="svc-note" id="svc-note"><span class="icon-chip"><?php echo mnr_icon( 'info' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?></span><p><?php echo wp_kses( $mnr_note, array( 'strong' => array(), 'b' => array(), 'em' => array(), 'a' => array( 'href' => array(), 'target' => array(), 'rel' => array() ) ) ); ?></p></div>
<?php endif; ?>
<?php if ( $mnr_faq ) : ?>

          <div id="svc-faq-wrap">
            <h2>Preguntas sobre este servicio</h2>
            <div class="faq-list" id="svc-faq"><?php foreach ( $mnr_faq as $mnr_f ) { echo '<details class="faq-item" name="svc-faq"><summary class="faq-q"><span>' . esc_html( $mnr_f[0] ) . '</span><span class="faq-q__ic" aria-hidden="true"></span></summary><div class="faq-a"><p>' . esc_html( $mnr_f[1] ) . '</p></div></details>'; } ?></div>
          </div>
<?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <section class="section--tight sv-cta">
    <div class="wrap">
      <div class="dark-panel cta-banner">
        <div class="cta-banner__text">
          <h2>¿Querés saber cuánto sale?</h2>
          <p>Con el cotizador tenés un precio estimado según tu caso, antes de escribirnos.</p>
          <div class="svc-perks">
            <span class="svc-perk"><?php echo $mnr_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?> Menos de un minuto</span>
            <span class="svc-perk"><?php echo $mnr_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?> Precio orientativo</span>
            <span class="svc-perk"><?php echo $mnr_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?> Sin compromiso</span>
          </div>
        </div>
        <a class="btn btn--secondary btn--lg" href="<?php echo esc_url( $mnr_quote_url ); ?>" id="svc-quote-cta2">Calcular precio estimado <?php echo mnr_svg_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?></a>
      </div>
    </div>
  </section>

  </main>

<?php
get_footer();
