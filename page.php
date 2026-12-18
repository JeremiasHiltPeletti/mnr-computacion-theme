<?php
/**
 * Generic page (e.g. "Política de privacidad"): title + editor content.
 *
 * @package mnr
 */

defined( 'ABSPATH' ) || exit;

get_header();
the_post();
?>

  <main id="content">

    <section class="page-hero on-dark">
    <div class="wrap">
      <nav class="breadcrumb" aria-label="Estás en">
        <a href="<?php echo esc_url( mnr_home_url() ); ?>">Inicio</a>
        <?php echo mnr_svg_chevron(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup. ?>

        <span class="current" aria-current="page"><?php the_title(); ?></span>
      </nav>
      <h1><?php the_title(); ?></h1>
    </div>
  </section>

  <section class="section">
    <div class="wrap mnr-text">
      <?php the_content(); ?>
    </div>
  </section>

  </main>

<?php
get_footer();
