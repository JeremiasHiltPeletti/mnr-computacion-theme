<?php
/**
 * Not found page.
 *
 * @package mnr
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

  <main id="content">

    <section class="page-hero on-dark">
    <div class="wrap">
      <h1>No encontramos esta página</h1>
      <p class="page-hero__lead">Puede que el enlace esté mal escrito o que la página ya no exista.</p>
    </div>
  </section>

  <section class="section--tight">
    <div class="wrap">
      <div class="dark-panel cta-banner">
        <div class="cta-banner__text">
          <h2>¿Qué estabas buscando?</h2>
          <p>Mirá todos los servicios o calculá el precio de tu reparación.</p>
        </div>
        <a class="btn btn--accent btn--lg" href="<?php echo esc_url( mnr_url( 'services' ) ); ?>">Ver los servicios</a>
      </div>
    </div>
  </section>

  </main>

<?php
get_footer();
