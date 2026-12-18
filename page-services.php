<?php
/**
 * Template Name: Servicios (listado)
 *
 * Grid with every service, sorted by each one's "Orden en la página Servicios" field.
 *
 * @package mnr
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

  <main id="content">

  <!-- Header -->
    <section class="page-hero on-dark">
    <div class="wrap">
      <nav class="breadcrumb" aria-label="Estás en">
        <a href="<?php echo esc_url( mnr_home_url() ); ?>">Inicio</a>
        <?php echo mnr_svg_chevron(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?>

        <span class="current" aria-current="page">Servicios</span>
      </nav>
      <h1>Qué hacemos en el taller</h1>
      <p class="page-hero__lead">Reparamos, instalamos cámaras, armamos PC y vendemos insumos. Elegí un servicio para ver qué incluye, cuánto demora y cómo cotizarlo.</p>
    </div>
  </section>

  <!-- Services grid -->
  <section class="section section--soft1">
    <div class="wrap">
      <div class="svc-grid">
<?php
foreach ( mnr_services() as $mnr_i => $mnr_s ) :
	$mnr_photo = (int) mnr_field( $mnr_s->ID, 'card_photo' );
	$mnr_photo = $mnr_photo ? $mnr_photo : (int) mnr_field( $mnr_s->ID, 'photo' );
	// The first row (3 cards on desktop) is above the fold: load it eagerly with high priority.
	$mnr_img_args = $mnr_i < 3 ? array( 'loading' => false, 'fetchpriority' => 'high' ) : array();
	?>
        <a class="svc-vcard" href="<?php echo esc_url( get_permalink( $mnr_s ) ); ?>">
          <div class="svc-vcard__media"><?php echo mnr_img( $mnr_photo, 'mnr-800', MNR_SIZES['card'], $mnr_img_args ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- mnr_img() escapes its attributes. ?></div>
          <div class="svc-vcard__icon" hidden><?php echo mnr_icon( (string) mnr_field( $mnr_s->ID, 'icon' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?></div>
          <div class="svc-vcard__body">
            <h2><?php echo esc_html( get_the_title( $mnr_s ) ); ?></h2>
            <p><?php echo esc_html( mnr_field( $mnr_s->ID, 'card_text' ) ); ?></p>
            <span class="svc-vcard__more">Ver detalles <?php echo mnr_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?></span>
          </div>
        </a>
<?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="section--tight">
    <div class="wrap">
      <div class="dark-panel cta-banner">
        <div class="cta-banner__text">
          <h2>¿No encontraste la reparación que buscabas?</h2>
          <p>Contanos qué equipo tenés y cuál es el problema. En menos de un minuto tenés un precio estimado, antes de escribirnos.</p>
        </div>
        <a class="btn btn--accent btn--lg" href="<?php echo esc_url( mnr_url( 'quote' ) ); ?>"><?php echo mnr_icon( 'wrench' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?> Cotizar reparación</a>
      </div>
    </div>
  </section>

  </main>
<?php
// Legacy links from the static site: servicio.html#camaras is 301-redirected to
// /servicios/#camaras (the browser keeps the hash) and is sent on to /servicios/camaras/ here.
$mnr_service_links = array();
foreach ( mnr_services() as $mnr_s ) {
	$mnr_service_links[ $mnr_s->post_name ] = get_permalink( $mnr_s );
}
?>
  <script>(function(m,h){h=location.hash.slice(1);if(h&&m[h])location.replace(m[h])})(<?php echo wp_json_encode( $mnr_service_links, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON encoded with JSON_HEX_TAG. ?>)</script>

<?php
get_footer();
