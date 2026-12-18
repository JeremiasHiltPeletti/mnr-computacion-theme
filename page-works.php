<?php
/**
 * Template Name: Trabajos (galería)
 *
 * Filterable gallery with a lightbox (src/js/works.js). Photos come from the
 * "Trabajos" post type via window.MNR_WORKS.
 *
 * @package mnr
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

  <main id="content">

  <!-- Page header -->
    <section class="page-hero on-dark">
    <div class="wrap">
      <nav class="breadcrumb" aria-label="Estás en">
        <a href="<?php echo esc_url( mnr_home_url() ); ?>">Inicio</a>
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"></path></svg>
        <span class="current" aria-current="page">Trabajos</span>
      </nav>
      <h1>Trabajos realizados</h1>
      <p class="page-hero__lead">Fotos reales del taller: reparaciones, mantenimientos, armados e instalaciones. Tocá cualquiera para verla en grande.</p>
    </div>
  </section>

  <!-- Works gallery -->
  <section class="section">
    <div class="wrap">
      <div class="works-filters" role="group" aria-label="Filtrar trabajos">
<?php mnr_works_filters(); ?>      </div>

      <div class="works works--js" id="works"></div>
      <p class="works-empty" id="works-empty" hidden>Todavía no hay fotos en esta categoría.</p>
    </div>
  </section>

  </main>

  <!-- Lightbox -->
  <div class="lb" id="lb" hidden role="dialog" aria-modal="true" aria-label="Visor de fotos">
    <button type="button" class="lb__close" id="lb-close" aria-label="Cerrar"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg></button>
    <button type="button" class="lb__nav lb__nav--prev" id="lb-prev" aria-label="Foto anterior"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left"><path d="m15 18-6-6 6-6"></path></svg></button>
    <button type="button" class="lb__nav lb__nav--next" id="lb-next" aria-label="Foto siguiente"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right"><path d="m9 18 6-6-6-6"></path></svg></button>
    <figure class="lb__figure">
      <img class="lb__img" id="lb-img" alt="">
      <figcaption class="lb__cap"><span id="lb-title"></span><span class="lb__count" id="lb-count"></span></figcaption>
    </figure>
  </div>

<?php
get_footer();
