<?php
/**
 * Template Name: Contacto
 *
 * Short form (builds a WhatsApp message), contact details, opening hours and map.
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
        <span class="current" aria-current="page">Contacto</span>
      </nav>
      <h1>Visitanos o escribinos</h1>
      <p class="page-hero__lead">Acercate al taller de <?php echo esc_html( mnr_setting( 'street' ) ); ?> o escribinos por WhatsApp. <span class="status" data-status><span class="status__dot" aria-hidden="true"></span><span data-status-text>Atendemos de lunes a sábado</span></span></p>
    </div>
  </section>

  <section class="section--tight">
    <div class="wrap">
      <div class="contact-grid">
        <div>
          <!-- Short form: builds the WhatsApp message (sends nothing to any server) -->
          <form class="cform" id="cform" novalidate>
            <h2>Contanos qué necesitás</h2>
            <p class="cform__lead">Completá estos tres datos y abrimos WhatsApp con el mensaje armado. Es opcional: también podés escribirnos directo.</p>
            <div class="field">
              <label for="cf-name">Tu nombre</label>
              <input id="cf-name" name="name" type="text" autocomplete="given-name" required aria-describedby="cf-name-e">
              <p class="field__err" id="cf-name-e" hidden>Escribí tu nombre para que sepamos cómo llamarte.</p>
            </div>
            <div class="field">
              <label for="cf-device">Equipo o servicio</label>
              <select id="cf-device" name="device" required aria-describedby="cf-device-e">
                <option value="">Elegí una opción</option>
                <option>PC de escritorio</option>
                <option>Notebook</option>
                <option>Celular</option>
                <option>Cámaras de seguridad</option>
                <option>Recuperación de datos</option>
                <option>Armado de PC</option>
                <option>Insumos</option>
                <option>Otro</option>
              </select>
              <p class="field__err" id="cf-device-e" hidden>Elegí el equipo o el servicio que necesitás.</p>
            </div>
            <div class="field">
              <label for="cf-problem">¿Qué le pasa o qué necesitás?</label>
              <textarea id="cf-problem" name="problem" rows="4" required aria-describedby="cf-problem-h cf-problem-e"></textarea>
              <p class="field__help" id="cf-problem-h">Con una o dos líneas alcanza. Por ejemplo: “no enciende desde ayer”.</p>
              <p class="field__err" id="cf-problem-e" hidden>Contanos en pocas palabras qué le pasa al equipo.</p>
            </div>
            <button type="submit" class="btn btn--wa btn--lg btn--block"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.71.306 1.263.489 1.694.625.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347M12.05 21.785h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.999-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"></path></svg> Enviar por WhatsApp</button>
            <p class="field__help cform__privacy"><?php echo wp_kses( mnr_privacy_notice(), array( 'a' => array( 'href' => true ) ) ); ?></p>
          </form>
        </div>

        <div class="contact-side">
          <div class="contact-list">
            <a class="contact-card" href="<?php echo esc_url( mnr_map_url() ); ?>" target="_blank" rel="noopener">
              <span class="icon-chip"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"></path><circle cx="12" cy="10" r="3"></circle></svg></span>
              <div><b>Dirección</b><span><?php echo esc_html( mnr_address() ); ?></span></div>
            </a>
            <a class="contact-card" href="<?php echo esc_url( mnr_wa_link() ); ?>" target="_blank" rel="noopener">
              <span class="icon-chip"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.992 16.342a2 2 0 0 1 .094 1.167l-1.065 3.29a1 1 0 0 0 1.236 1.168l3.413-.998a2 2 0 0 1 1.099.092 10 10 0 1 0-4.777-4.719"></path></svg></span>
              <div><b>WhatsApp</b><span><?php echo esc_html( mnr_setting( 'phone' ) ); ?></span></div>
            </a>
            <a class="contact-card" href="mailto:<?php echo esc_attr( mnr_setting( 'email' ) ); ?>">
              <span class="icon-chip"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"></path><rect x="2" y="4" width="20" height="16" rx="2"></rect></svg></span>
              <div><b>Email</b><span><?php echo esc_html( mnr_setting( 'email' ) ); ?></span></div>
            </a>
          </div>
          <table class="hours hours--light">
            <caption>Horarios de atención</caption>
            <tbody>
<?php mnr_hours_rows( '              ' ); ?>            </tbody>
          </table>
        </div>
      </div>

      <div class="contact-map">
        <?php
        /*
         * Map facade: instead of loading Google Maps up front (about 500 KB of
         * third-party scripts), show a static OpenStreetMap image of the area and
         * load the interactive map only when it is tapped (site.js).
         */
        ?>
        <div class="contact-map__frame" data-map="<?php echo esc_url( mnr_map_embed() ); ?>" data-map-title="<?php echo esc_attr( 'Mapa: MNR Computación, ' . mnr_setting( 'street' ) . ', ' . mnr_setting( 'city' ) ); ?>">
          <button type="button" class="contact-map__facade" aria-label="Ver mapa interactivo de la ubicación de MNR Computación">
            <img src="<?php echo esc_url( mnr_asset( 'assets/img/map-700.webp' ) ); ?>" srcset="<?php echo esc_attr( mnr_asset( 'assets/img/map-700.webp' ) ); ?> 700w, <?php echo esc_attr( mnr_asset( 'assets/img/map-1400.webp' ) ); ?> 1400w" sizes="(min-width:1240px) 1180px, 94vw" width="1400" height="700" alt="" loading="lazy" decoding="async">
            <svg class="contact-map__pin" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 44" width="32" height="44" aria-hidden="true"><path d="M16 0C7.2 0 0 7 0 15.7 0 27.5 16 44 16 44s16-16.5 16-28.3C32 7 24.8 0 16 0Z" fill="#d93025"/><circle cx="16" cy="15.5" r="6" fill="#fff"/></svg>
            <span class="contact-map__cta">Ver mapa interactivo</span>
          </button>
          <a class="contact-map__osm" href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">© OpenStreetMap</a>
        </div>
        <p class="contact-map__note">Al tocar el mapa se carga Google Maps, que puede usar sus propias cookies.<?php if ( mnr_privacy_url() ) : ?> <a href="<?php echo esc_url( mnr_privacy_url() . '#cookies' ); ?>">Más información</a>.<?php endif; ?></p>
        <a href="<?php echo esc_url( mnr_map_url() ); ?>" target="_blank" rel="noopener" class="btn btn--secondary btn--lg"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="3 11 22 2 13 21 11 13 3 11"></polygon></svg> Cómo llegar</a>
      </div>
    </div>
  </section>

  </main>

<?php
get_footer();
