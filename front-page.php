<?php
/**
 * Front page. Section copy lives here (see README: "Qué está fijo en el tema");
 * services, works, reviews, FAQs, photos, contact details and opening hours
 * come from what is edited in the admin.
 *
 * @package mnr
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

  <main id="content">

  <!-- Section anchor ids (camaras, servicios, garantia, ...) stay Spanish: they are public URLs. -->

  <!-- 1. Hero -->
  <section id="top" class="hm-hero on-dark" data-fab-hide>
    <div class="hm-hero__photo"><?php echo mnr_img( (int) mnr_setting( 'hero_photo' ), 'mnr-800', MNR_SIZES['hero'], array( 'loading' => false, 'fetchpriority' => 'high', 'decoding' => false ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- mnr_img() escapes its attributes. ?></div>
    <div class="wrap hm-hero__inner">
      <div class="hm-hero__text">
        <h1>Reparamos PC, notebooks y celulares en Paraná</h1>
        <p class="hm-hero__lead">También instalamos cámaras de seguridad. Antes de tocar nada te pasamos el diagnóstico y el presupuesto.</p>
        <div class="hm-hero__cta">
          <a class="btn btn--primary btn--lg" href="<?php echo esc_url( mnr_url( 'quote' ) ); ?>">Cotizar reparación <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a>
          <a href="<?php echo esc_url( mnr_wa_link( '¡Hola MNR Computación! Quiero solicitar un diagnóstico. Mi equipo es: ' ) ); ?>" target="_blank" rel="noopener" class="h-textlink hm-hero__alt">o escribinos por WhatsApp</a>
        </div>
        <ul class="hm-hero__proof" aria-label="Por qué confiar en MNR Computación">
          <li class="hm-hero__rating"><span class="stars" role="img" aria-label="5 estrellas en Google"></span><span><?php if ( mnr_google_rating() ) : ?><b><?php echo esc_html( mnr_google_rating() ); ?></b> <?php endif; ?>en Google<?php if ( mnr_setting( 'google_review_count' ) ) : ?> (<?php echo esc_html( mnr_setting( 'google_review_count' ) ); ?> reseñas)<?php endif; ?></span></li>
          <li><b>+500</b> reparaciones desde 2021</li>
          <li><b>30 días</b> de garantía escrita</li>
        </ul>
        <p class="hm-hero__status"><span class="status" data-status><span class="status__dot" aria-hidden="true"></span><span data-status-text>Lunes a sábado</span></span><span class="hm-hero__addr"><?php echo esc_html( mnr_setting( 'street' ) ); ?></span></p>
      </div>
    </div>
  </section>

  <!-- 2. Key figures -->
  <section class="figs" aria-labelledby="figs-t">
    <div class="wrap">
      <h2 class="sr-only" id="figs-t">Plazos y costos del taller</h2>
      <dl class="figs__row">
        <div class="figs__item"><dd>Sin cargo</dd><dt>El diagnóstico y el presupuesto</dt></div>
        <div class="figs__item"><dd>En el día</dd><dt>El diagnóstico, en la mayoría de los casos</dt></div>
        <div class="figs__item"><dd>24 a 72 h</dd><dt>Lo que demora la mayoría de las reparaciones</dt></div>
        <div class="figs__item"><dd>3 a 5 días</dd><dt>Una instalación nueva de cámaras</dt></div>
      </dl>
    </div>
  </section>

  <!-- 3. Symptoms: each card opens the quote wizard with device and reason preselected. Query values stay Spanish (public URLs). -->
  <section class="sym" aria-labelledby="sym-t">
    <div class="wrap">
      <div class="sec-head">
        <h2 id="sym-t">¿Qué le pasa a tu PC, notebook o celular?</h2>
        <p>Elegí lo que más se parece a tu caso. Abrimos el cotizador con eso ya cargado y en menos de un minuto tenés un precio estimado.</p>
      </div>
      <ul class="sym__grid">
        <li><a class="sym__card" href="<?php echo esc_url( mnr_url( 'quote' ) ); ?>?equipo=notebook&amp;motivo=lenta"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 14 4-4"></path><path d="M3.34 19a10 10 0 1 1 17.32 0"></path></svg><span class="sym__t">La notebook está muy lenta</span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a></li>
        <li><a class="sym__card" href="<?php echo esc_url( mnr_url( 'quote' ) ); ?>?equipo=pc&amp;motivo=no-enciende"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2v10"></path><path d="M18.4 6.6a9 9 0 1 1-12.77.04"></path></svg><span class="sym__t">La PC no enciende</span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a></li>
        <li><a class="sym__card" href="<?php echo esc_url( mnr_url( 'quote' ) ); ?>?equipo=celular&amp;motivo=pantalla-rota"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="14" height="20" x="5" y="2" rx="2" ry="2"></rect><path d="M12 18h.01"></path></svg><span class="sym__t">Se rompió la pantalla del celular</span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a></li>
        <li><a class="sym__card" href="<?php echo esc_url( mnr_url( 'quote' ) ); ?>?equipo=celular&amp;motivo=no-carga"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m11 7-3 5h4l-3 5"></path><path d="M14.856 6H16a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-2.935"></path><path d="M22 14v-4"></path><path d="M5.14 18H4a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h2.936"></path></svg><span class="sym__t">El celular se mojó o no carga</span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a></li>
        <li><a class="sym__card" href="<?php echo esc_url( mnr_url( 'quote' ) ); ?>?equipo=pc&amp;motivo=pantalla-azul"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m14.5 12.5-5-5"></path><path d="m9.5 12.5 5-5"></path><rect width="20" height="14" x="2" y="3" rx="2"></rect><path d="M12 17v4"></path><path d="M8 21h8"></path></svg><span class="sym__t">Pantalla azul o se reinicia sola</span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a></li>
        <li><a class="sym__card" href="<?php echo esc_url( mnr_wa_link( '¡Hola MNR Computación! Perdí archivos y quiero saber si se pueden recuperar. El dispositivo es: ' ) ); ?>" target="_blank" rel="noopener"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><ellipse cx="12" cy="5" rx="9" ry="3"></ellipse><path d="M3 12a9 3 0 0 0 5 2.69"></path><path d="M21 9.3V5"></path><path d="M3 5v14a9 3 0 0 0 6.47 2.88"></path><path d="M12 12v4h4"></path><path d="M13 20a5 5 0 0 0 9-3 4.5 4.5 0 0 0-4.5-4.5c-1.33 0-2.54.54-3.41 1.41L12 16"></path></svg><span class="sym__t">Perdí archivos o el disco no abre</span><span class="note">Consulta por WhatsApp</span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h10v10"></path><path d="M7 17 17 7"></path></svg></a></li>
        <li><a class="sym__card" href="<?php echo esc_url( mnr_url( 'quote' ) ); ?>?equipo=camaras&amp;motivo=instalacion-nueva"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16.75 12h3.632a1 1 0 0 1 .894 1.447l-2.034 4.069a1 1 0 0 1-1.708.134l-2.124-2.97"></path><path d="M17.106 9.053a1 1 0 0 1 .447 1.341l-3.106 6.211a1 1 0 0 1-1.342.447L3.61 12.3a2.92 2.92 0 0 1-1.3-3.91L3.69 5.6a2.92 2.92 0 0 1 3.92-1.3z"></path><path d="M2 19h3.76a2 2 0 0 0 1.8-1.1L9 15"></path><path d="M2 21v-4"></path><path d="M7 9h.01"></path></svg><span class="sym__t">Quiero instalar cámaras</span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a></li>
        <li><a class="sym__card sym__card--other" href="<?php echo esc_url( mnr_url( 'quote' ) ); ?>"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="M9 9.5a3 2.5 0 016 0c0 2-2 2-3 3.5"></path><path d="M12 17h.01"></path></svg><span class="sym__t">Es otra cosa</span><span class="note">Abrir el cotizador</span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a></li>
      </ul>
    </div>
  </section>

  <!-- 4. Security cameras -->
  <section id="camaras" class="cam on-dark" aria-labelledby="cam-t">
    <div class="wrap cam__grid">
      <div class="cam__media">
        <?php echo mnr_img( (int) mnr_setting( 'cameras_photo_a' ), 'mnr-800', MNR_SIZES['cam_a'], array( 'class' => 'cam__img cam__img--a' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- mnr_img() escapes its attributes. ?>
        <?php echo mnr_img( (int) mnr_setting( 'cameras_photo_b' ), 'mnr-800', MNR_SIZES['cam_b'], array( 'class' => 'cam__img cam__img--b' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- mnr_img() escapes its attributes. ?>
        <p class="cam__brands">Trabajamos con EZVIZ y TP-Link Tapo</p>
      </div>
      <div class="cam__text">
        <h2 id="cam-t">Cámaras de seguridad que ves desde el celular</h2>
        <p class="cam__lead">Vamos al lugar, definimos con vos qué puntos cubrir y dejamos todo instalado, configurado y explicado. Con el cableado prolijo y sin apps con publicidad.</p>
        <ul class="cam__perks">
          <li><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="14" height="20" x="5" y="2" rx="2" ry="2"></rect><path d="M12 18h.01"></path></svg><span><b>Las ves desde el celular</b>Estés donde estés, con acceso remoto.</span></li>
          <li><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.985 12.486a9 9 0 1 1-9.473-9.472c.405-.022.617.46.402.803a6 6 0 0 0 8.268 8.268c.344-.215.825-.004.803.401"></path></svg><span><b>Visión nocturna en alta definición</b>Se ve claro también de noche.</span></li>
          <li><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 19a1 1 0 0 1-1-1v-2a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2a1 1 0 0 1-1 1z"></path><path d="M17 21v-2"></path><path d="M19 14V6.5a1 1 0 0 0-7 0v11a1 1 0 0 1-7 0V10"></path><path d="M21 21v-2"></path><path d="M3 5V3"></path><path d="M4 10a2 2 0 0 1-2-2V6a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2a2 2 0 0 1-2 2z"></path><path d="M7 5V3"></path></svg><span><b>Cableado prolijo</b>Instalación ordenada, en tu casa o comercio.</span></li>
          <li><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"></path><circle cx="12" cy="10" r="3"></circle></svg><span><b>Asesoramiento sin cargo en el lugar</b>Relevamos antes de presupuestar.</span></li>
        </ul>
        <div class="cam__paths">
          <a class="cam__path" href="<?php echo esc_url( mnr_wa_link( '¡Hola MNR Computación! Quiero instalar cámaras de seguridad en mi casa. ¿Podemos coordinar una visita técnica?' ) ); ?>" target="_blank" rel="noopener"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"></path><path d="M3 10a2 2 0 0 1 .709-1.528l7-6a2 2 0 0 1 2.582 0l7 6A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path></svg><span><b>Para tu casa</b>Entrada, patio y cochera.</span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h10v10"></path><path d="M7 17 17 7"></path></svg></a>
          <a class="cam__path" href="<?php echo esc_url( mnr_wa_link( '¡Hola MNR Computación! Quiero instalar cámaras de seguridad en mi comercio. ¿Podemos coordinar una visita técnica?' ) ); ?>" target="_blank" rel="noopener"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 21v-5a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v5"></path><path d="M17.774 10.31a1.12 1.12 0 0 0-1.549 0 2.5 2.5 0 0 1-3.451 0 1.12 1.12 0 0 0-1.548 0 2.5 2.5 0 0 1-3.452 0 1.12 1.12 0 0 0-1.549 0 2.5 2.5 0 0 1-3.77-3.248l2.889-4.184A2 2 0 0 1 7 2h10a2 2 0 0 1 1.653.873l2.895 4.192a2.5 2.5 0 0 1-3.774 3.244"></path><path d="M4 10.95V19a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8.05"></path></svg><span><b>Para tu comercio</b>Salón, caja y depósito.</span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h10v10"></path><path d="M7 17 17 7"></path></svg></a>
        </div>
        <div class="cam__cta">
          <a href="<?php echo esc_url( mnr_wa_link( '¡Hola MNR Computación! Quiero pedir una visita técnica para instalar cámaras de seguridad. El lugar es: ' ) ); ?>" target="_blank" rel="noopener" class="btn btn--primary btn--lg">Pedir visita técnica</a>
          <a class="h-textlink" href="<?php echo esc_url( mnr_service_url( 'camaras' ) ); ?>">Ver cómo es la instalación</a>
        </div>
        <p class="cam__meta">Una instalación nueva lleva de 3 a 5 días. También hacemos mantenimiento y ampliaciones.</p>
      </div>
    </div>
  </section>

  <!-- 5. Services: editorial grid (one large card + medium ones) -->
  <section id="servicios" class="svc" aria-labelledby="svc-t">
    <div class="wrap">
      <div class="sec-head sec-head--row">
        <h2 id="svc-t">Lo que hacemos en el taller de <?php echo esc_html( trim( preg_replace( '/\s*\d.*$/', '', (string) mnr_setting( 'street' ) ) ) ); ?></h2>
        <a class="h-textlink" href="<?php echo esc_url( mnr_url( 'services' ) ); ?>">Ver todos los servicios</a>
      </div>
      <div class="svc__grid">
<?php mnr_home_services(); ?>
      </div>

      <!-- Quote wizard shortcut -->
      <div class="qbar">
        <div class="qbar__text">
          <h3>Calculá un precio estimado en menos de un minuto</h3>
          <p>Elegí tu equipo, contanos la falla y te mostramos un rango orientativo. No te obliga a nada y nos llega por WhatsApp con todos los datos.</p>
        </div>
        <div class="qbar__opts" role="group" aria-label="Abrir el cotizador con tu equipo">
          <a class="qbar__opt" href="<?php echo esc_url( mnr_url( 'quote' ) ); ?>#pc"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="14" x="2" y="3" rx="2"></rect><line x1="8" x2="16" y1="21" y2="21"></line><line x1="12" x2="12" y1="17" y2="21"></line></svg><span>PC de escritorio</span></a>
          <a class="qbar__opt" href="<?php echo esc_url( mnr_url( 'quote' ) ); ?>#notebook"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 5a2 2 0 0 1 2 2v8.526a2 2 0 0 0 .212.897l1.068 2.127a1 1 0 0 1-.9 1.45H3.62a1 1 0 0 1-.9-1.45l1.068-2.127A2 2 0 0 0 4 15.526V7a2 2 0 0 1 2-2z"></path><path d="M20.054 15.987H3.946"></path></svg><span>Notebook</span></a>
          <a class="qbar__opt" href="<?php echo esc_url( mnr_url( 'quote' ) ); ?>#celular"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="14" height="20" x="5" y="2" rx="2" ry="2"></rect><path d="M12 18h.01"></path></svg><span>Celular</span></a>
          <a class="qbar__opt" href="<?php echo esc_url( mnr_url( 'quote' ) ); ?>#camaras"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16.75 12h3.632a1 1 0 0 1 .894 1.447l-2.034 4.069a1 1 0 0 1-1.708.134l-2.124-2.97"></path><path d="M17.106 9.053a1 1 0 0 1 .447 1.341l-3.106 6.211a1 1 0 0 1-1.342.447L3.61 12.3a2.92 2.92 0 0 1-1.3-3.91L3.69 5.6a2.92 2.92 0 0 1 3.92-1.3z"></path><path d="M2 19h3.76a2 2 0 0 0 1.8-1.1L9 15"></path><path d="M2 21v-4"></path><path d="M7 9h.01"></path></svg><span>Cámaras</span></a>
        </div>
      </div>
    </div>
  </section>

  <!-- 6. Written warranty: the service order, on display -->
  <section id="garantia" class="ord" aria-labelledby="ord-t">
    <div class="wrap ord__grid">
      <div class="ord__text">
        <h2 id="ord-t">Antes de reparar, sabés qué falla tiene y cuánto va a costar</h2>
        <p class="ord__lead">Al dejar tu equipo firmás una orden de servicio. Ahí queda escrito qué trajiste, qué falla tiene, cuánto sale y qué cubre la garantía.</p>
        <ul class="ord__list">
          <li><h3>Presupuesto claro</h3><p>Te explicamos la falla y el costo antes de empezar. Solo reparamos con tu aprobación.</p></li>
          <li><h3>Avisos por WhatsApp</h3><p>Te avisamos cómo avanza el trabajo, sin que tengas que preguntar.</p></li>
          <li><h3>Privacidad de tus datos</h3><p>No accedemos a tu información personal sin tu permiso.</p></li>
          <li><h3>Garantía escrita</h3><p>Cubre la reparación que hicimos y queda firmada en la orden.</p></li>
        </ul>
        <a href="#condiciones" data-terms class="h-textlink">Leer las condiciones de servicio</a>
      </div>
      <!-- Illustrative service order: the data is sample data. -->
      <figure class="ord__fig">
        <div class="order" role="img" aria-label="Ejemplo de orden de servicio de MNR Computación: equipo, falla declarada, diagnóstico, presupuesto aprobado, firmas y garantía de 30 días">
          <div class="order__head">
            <img src="<?php echo esc_url( mnr_asset( 'assets/img/logo-dark-1x.webp' ) ); ?>" width="259" height="80" alt="" loading="lazy" decoding="async" srcset="<?php echo esc_attr( mnr_asset( 'assets/img/logo-dark-1x.webp' ) ); ?> 1x, <?php echo esc_attr( mnr_asset( 'assets/img/logo-dark-2x.webp' ) ); ?> 2x">
            <div><b>Orden de servicio</b></div>
          </div>
          <dl class="order__rows">
            <div><dt>Equipo</dt><dd>Notebook Lenovo IdeaPad 3</dd></div>
            <div><dt>Falla declarada</dt><dd>Se calienta y se apaga sola</dd></div>
            <div><dt>Diagnóstico</dt><dd>Disipador obstruido y pasta térmica seca</dd></div>
            <div><dt>Trabajo</dt><dd>Mantenimiento completo</dd></div>
            <div class="order__total"><dt>Presupuesto</dt><dd><span class="order__price">$ 50.000</span><span class="order__stamp">Aprobado por el cliente</span></dd></div>
          </dl>
          <div class="order__foot">
            <div class="order__sign"><span></span>Firma del cliente</div>
            <div class="order__sign"><span></span>Firma del técnico</div>
            <div class="order__war"><b>30 días</b>de garantía sobre la reparación</div>
          </div>
        </div>
      </figure>
    </div>
  </section>

  <!-- 7. Process -->
  <section id="proceso" class="proc" aria-labelledby="proc-t">
    <div class="wrap">
      <div class="sec-head sec-head--split">
        <h2 id="proc-t">Así es una reparación en MNR</h2>
        <p>Revisamos cada equipo según su falla. Antes de trabajar te explicamos qué necesita, qué opciones tenés y cuánto cuesta. Y lo probamos antes de entregarlo.</p>
      </div>
      <figure class="proc__photo">
        <?php echo mnr_img( (int) mnr_setting( 'workshop_photo' ), 'mnr-800', MNR_SIZES['workshop'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- mnr_img() escapes its attributes. ?>
      </figure>
      <ol class="proc__steps">
        <li class="pstep"><span class="pstep__n" aria-hidden="true">01</span><h3>Recepción y diagnóstico</h3><p>Recibimos tu equipo y lo revisamos hasta encontrar la causa de la falla, casi siempre en el día.</p></li>
        <li class="pstep"><span class="pstep__n" aria-hidden="true">02</span><h3>Presupuesto claro</h3><p>Te pasamos el presupuesto sin cargo y sin costos ocultos. Vos decidís si avanzamos.</p></li>
        <li class="pstep"><span class="pstep__n" aria-hidden="true">03</span><h3>Reparación con aviso</h3><p>Reparamos con repuestos de calidad y te avisamos por WhatsApp en cada etapa. La mayoría sale en 24 a 72 h.</p></li>
        <li class="pstep"><span class="pstep__n" aria-hidden="true">04</span><h3>Prueba y entrega</h3><p>Te entregamos el equipo probado y funcionando, con 30 días de garantía por escrito.</p></li>
      </ol>
    </div>
  </section>

  <!-- 8. Works: before/after + gallery -->
  <section id="galeria" class="jobs on-dark" aria-labelledby="jobs-t">
    <div class="wrap">
      <div class="sec-head sec-head--row">
        <h2 id="jobs-t">Equipos que pasaron por el taller</h2>
        <a class="h-textlink" href="<?php echo esc_url( mnr_url( 'works' ) ); ?>">Ver todos los trabajos</a>
      </div>
      <div class="jobs__cmp">
<?php mnr_home_comparisons(); ?>
      </div>
      <div class="works works--home">
<?php mnr_home_works(); ?>
      </div>
      <div class="jobs__more"><a class="btn btn--on-dark-outline" href="<?php echo esc_url( mnr_url( 'works' ) ); ?>">Ver todos los trabajos <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a></div>
    </div>
  </section>

  <!-- 9. Reviews -->
  <section id="opiniones" class="revs" aria-labelledby="revs-t">
    <div class="wrap">
      <div class="sec-head sec-head--row">
        <h2 id="revs-t">Reseñas de clientes en Google</h2>
        <div class="revs__sum">
          <p class="revs__score"><span class="gmark" aria-hidden="true"><svg class="gmark__g" viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg></span><?php if ( mnr_google_rating() ) : ?><b><?php echo esc_html( mnr_google_rating() ); ?></b><?php endif; ?><span class="stars" role="img" aria-label="5 estrellas en Google"></span></p><?php if ( mnr_setting( 'google_review_count' ) ) : ?><span><?php echo esc_html( mnr_setting( 'google_review_count' ) ); ?> reseñas</span><?php endif; ?>
          <?php if ( mnr_setting( 'google_url' ) ) : ?><a class="h-textlink" href="<?php echo esc_url( mnr_setting( 'google_url' ) ); ?>" target="_blank" rel="noopener">Ver todas en Google</a><?php endif; ?>
        </div>
      </div>
      <ul class="revs__grid">
<?php mnr_home_reviews(); ?>
      </ul>
    </div>
  </section>

  <!-- 10. FAQ -->
  <section id="faq" class="faqs" aria-labelledby="faq-t">
    <div class="wrap faqs__grid">
      <div class="faqs__aside">
        <h2 id="faq-t">Preguntas frecuentes</h2>
        <figure class="faqs__card">
          <figcaption>
            <b>¿Tenés otra duda?</b>
            <span>Escribinos y vemos tu caso.</span>
            <span class="status" data-status><span class="status__dot" aria-hidden="true"></span><span data-status-text>Lunes a sábado</span></span>
            <a href="<?php echo esc_url( mnr_wa_link() ); ?>" target="_blank" rel="noopener" class="btn btn--wa"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.71.306 1.263.489 1.694.625.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347M12.05 21.785h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.999-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"></path></svg> Preguntar por WhatsApp</a>
            <a href="mailto:<?php echo esc_attr( mnr_setting( 'email' ) ); ?>" class="h-textlink"><?php echo esc_html( mnr_setting( 'email' ) ); ?></a>
          </figcaption>
        </figure>
      </div>
      <div class="faq-list">
<?php mnr_faq_items( 'home' ); ?>
      </div>
    </div>
  </section>

  <!-- 11. Closing contact -->
  <section id="contacto" class="fin on-dark" data-fab-hide aria-labelledby="fin-t">
    <div class="wrap fin__grid">
      <div class="fin__main">
        <h2 id="fin-t">Escribinos o pasá por el taller</h2>
        <p class="fin__lead">Decinos qué equipo tenés y qué le pasa, o qué servicio necesitás. El presupuesto no tiene costo.</p>
        <div class="fin__cta">
          <a href="<?php echo esc_url( mnr_wa_link() ); ?>" target="_blank" rel="noopener" class="btn btn--wa btn--lg"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.71.306 1.263.489 1.694.625.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347M12.05 21.785h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.999-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"></path></svg> Escribir por WhatsApp</a>
        </div>
        <p class="fin__mail"><a class="h-textlink" href="mailto:<?php echo esc_attr( mnr_setting( 'email' ) ); ?>"><?php echo esc_html( mnr_setting( 'email' ) ); ?></a></p>
      </div>
      <div class="fin__card">
        <a class="map" href="<?php echo esc_url( mnr_map_url() ); ?>" target="_blank" rel="noopener">
          <span class="map__pin" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"></path><circle cx="12" cy="10" r="3"></circle></svg></span>
          <span class="map__addr"><b><?php echo esc_html( mnr_setting( 'street' ) ); ?></b><?php echo esc_html( mnr_locality() ); ?></span>
          <span class="map__go">Cómo llegar <span class="sr-only">(abre Google Maps)</span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h10v10"></path><path d="M7 17 17 7"></path></svg></span>
        </a>
        <table class="hours">
          <caption><span class="status" data-status><span class="status__dot" aria-hidden="true"></span><span data-status-text>Horarios de atención</span></span></caption>
          <tbody>
<?php mnr_hours_rows(); ?>          </tbody>
        </table>
      </div>
    </div>
  </section>

  </main>

<?php
get_footer();
