<?php
/**
 * Template Name: Cotizar reparación
 *
 * Step-by-step quote wizard (js/quote.js). Prices come from the "Precios del cotizador" admin page (window.MNR_PRICES).
 *
 * @package mnr
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

  <main id="content">

  <section class="page-hero on-dark">
    <div class="wrap">
      <nav class="breadcrumb" aria-label="Estás en">
        <a href="<?php echo esc_url( mnr_home_url() ); ?>">Inicio</a>
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"></path></svg>
        <span class="current" aria-current="page">Cotizar reparación</span>
      </nav>
      <h1>Cotizá tu reparación</h1>
      <p class="page-hero__lead">Respondé unas preguntas y te mostramos un precio estimado. Menos de un minuto, sin compromiso.</p>
    </div>
  </section>

  <!-- Quote wizard -->
  <section class="section--tight wiz-section">
    <div class="wrap">
      <div class="quote-layout">
        <!-- Mobile: the summary is a collapsible bar above the wizard -->
        <details class="wiz-sum-m">
          <summary><span>Tu cotización</span><span class="wiz-sum-m__now" id="wiz-summary-m-now"></span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg></summary>
          <div class="quote-summary" id="wiz-summary-m"></div>
        </details>

        <div class="wiz-box">
          <div class="wiz-progress" id="wiz-progress"></div>
          <button type="button" class="wiz-back" id="wiz-back" disabled><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path></svg> Atrás</button>
          <div id="wiz-body" aria-live="polite"></div>
        </div>

        <aside class="quote-aside" aria-label="Resumen y ayuda">
          <div class="quote-summary" id="wiz-summary"></div>
          <div class="quote-secure">
            <span class="quote-secure__ic"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path><path d="m9 12 2 2 4-4"></path></svg></span>
            <div><b>Para qué usamos estos datos</b><span>Solo para calcular la estimación y armar el mensaje de WhatsApp. No se guardan en el sitio<?php if ( mnr_privacy_url() ) : ?> (<a href="<?php echo esc_url( mnr_privacy_url() ); ?>">privacidad</a>)<?php endif; ?>.</span></div>
          </div>
          <div class="quote-help">
            <b>¿Preferís hablar directamente?</b>
            <p>Escribinos y te respondemos en nuestro horario de atención.</p>
            <a href="#" data-wa-static class="btn btn--wa btn--block"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.71.306 1.263.489 1.694.625.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347M12.05 21.785h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.999-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"></path></svg> WhatsApp</a>
          </div>
        </aside>
      </div>
    </div>
  </section>

  <!-- How it works -->
  <section class="section--tight">
    <div class="wrap">
      <div class="section-head">
        <h2>Cómo funciona la cotización</h2>
      </div>
      <ol class="sv-steps sv-steps--row">
        <li><span class="sv-steps__n" aria-hidden="true">01</span><div><h3>Respondé preguntas</h3><p>Contanos sobre tu equipo y el problema.</p></div></li>
        <li><span class="sv-steps__n" aria-hidden="true">02</span><div><h3>Te mostramos la estimación</h3><p>Un rango de precio orientativo, el tiempo aproximado y la garantía.</p></div></li>
        <li><span class="sv-steps__n" aria-hidden="true">03</span><div><h3>La enviás por WhatsApp</h3><p>El mensaje se arma solo con todos tus datos.</p></div></li>
        <li><span class="sv-steps__n" aria-hidden="true">04</span><div><h3>Coordinamos la reparación</h3><p>Confirmamos el valor final tras el diagnóstico, antes de reparar.</p></div></li>
      </ol>
    </div>
  </section>

  <!-- FAQ -->
  <section id="faq" class="h-faq">
    <div class="wrap h-faq__grid h-faq__grid--solo">
      <div class="h-faq__aside">
        <div class="h-faq__head">
          <h2>Preguntas frecuentes</h2>
          <p class="h-faq__more">¿Tenés otra duda? <a href="<?php echo esc_url( mnr_wa_link() ); ?>" target="_blank" rel="noopener">Escribinos por WhatsApp</a>.</p>
        </div>
      </div>
      <div class="faq-list">
<?php mnr_faq_items( 'quote' ); ?>
      </div>
    </div>
  </section>

  </main>

<?php
get_footer();
