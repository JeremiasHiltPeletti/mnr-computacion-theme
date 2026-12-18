<?php
/**
 * "Ajustes de MNR" admin page: contact details, opening hours, terms of
 * service, Google rating and home page photos. Everything is stored in a
 * single option (mnr_settings) through the WordPress Settings API.
 *
 * @package mnr
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default values (the ones the original static site used).
 *
 * @return array
 */
function mnr_settings_defaults() {
	$open = fn( $opens, $closes ) => array( 'open' => 1, 'opens' => $opens, 'closes' => $closes );
	return array(
		'phone'               => '+54 9 343 000-0000',
		'whatsapp'            => '5493430000000',
		'email'               => 'hola@example.com',
		'street'              => 'Calle Ejemplo 123',
		'postcode'            => 'E3100',
		'city'                => 'Paraná',
		'province'            => 'Entre Ríos',
		'map_url'             => '',
		'instagram'           => 'https://www.instagram.com/example/',
		// Legal identity shown on the legal pages ([mnr_business_data]) and in
		// the footer. Empty values are simply left out.
		'legal_name'          => '',
		'tax_id'              => '',
		'data_fiscal_url'     => '',
		'hours'               => array(
			0 => array( 'open' => 0, 'opens' => '', 'closes' => '' ),
			1 => $open( '16:00', '21:00' ),
			2 => $open( '09:00', '15:00' ),
			3 => $open( '16:00', '21:00' ),
			4 => $open( '09:00', '15:00' ),
			5 => $open( '16:00', '21:00' ),
			6 => $open( '12:00', '15:00' ),
		),
		// Same terms the customer signs on the service order, in the same order:
		// "Recepción del equipo" goes last because it accepts the ones above.
		'terms'               => array(
			array( 'Trabajos adicionales', 'Si durante la revisión o reparación se detectaran fallas adicionales o trabajos no contemplados inicialmente, MNR Computación informará al cliente el trabajo a realizar y su costo antes de efectuarlo, requiriendo su autorización.' ),
			array( 'Retiro del equipo', 'Una vez notificado el cliente de que el equipo se encuentra disponible para su retiro, contará con un plazo de 30 días corridos para retirarlo. Transcurrido dicho plazo, podrá aplicarse un arancel diario en concepto de almacenaje. Pasados 60 días corridos desde la notificación, sin que el equipo haya sido retirado ni el cliente haya establecido comunicación con MNR Computación, la situación podrá ser considerada como abandono del equipo, de conformidad con la normativa vigente.' ),
			array( 'Garantía', 'Los trabajos realizados cuentan con una garantía de 30 días corridos desde la entrega del equipo, aplicable exclusivamente a la reparación efectuada. La garantía no comprende daños ocasionados por golpes, humedad, manipulación por terceros, mal uso, fallas de otros componentes ni problemas que no guarden relación con el trabajo realizado.' ),
			array( 'Recepción del equipo', 'El cliente declara entregar el equipo en las condiciones detalladas en esta Orden de Servicio y acepta las condiciones aquí indicadas y los trabajos que posteriormente autorice.' ),
		),
		'google_rating'       => '',
		'google_review_count' => '',
		'google_url'          => '',
		'hero_photo'          => 0,
		'cameras_photo_a'     => 0,
		'cameras_photo_b'     => 0,
		'workshop_photo'      => 0,
		'comparisons'         => array(
			array( 'before' => 0, 'after' => 0, 'title' => 'Mantenimiento de PC de escritorio', 'text' => 'Deslizá para comparar.', 'aria' => 'Comparar antes y después de la limpieza de la PC' ),
			array( 'before' => 0, 'after' => 0, 'title' => 'Limpieza de disipador de notebook', 'text' => '', 'aria' => 'Comparar antes y después de la limpieza del disipador de la notebook' ),
		),
	);
}

add_action(
	'admin_init',
	function () {
		register_setting(
			'mnr_settings_group',
			'mnr_settings',
			array(
				'type'              => 'array',
				'sanitize_callback' => 'mnr_sanitize_settings',
				'default'           => array(),
			)
		);
	}
);

// Anyone who can edit pages can edit the settings (no need to be an administrator).
add_filter( 'option_page_capability_mnr_settings_group', fn() => 'edit_pages' );

add_action(
	'admin_menu',
	function () {
		add_menu_page( 'Ajustes de MNR', 'Ajustes de MNR', 'edit_pages', 'mnr-settings', 'mnr_settings_page', 'dashicons-store', 3 );
	}
);

/**
 * Sanitizes and validates the submitted form.
 *
 * Invalid values keep their previous stored value and add an error notice.
 *
 * @param array $input Submitted values.
 * @return array
 */
function mnr_sanitize_settings( $input ) {
	$input    = is_array( $input ) ? wp_unslash( $input ) : array();
	$defaults = mnr_settings_defaults();
	$output   = (array) get_option( 'mnr_settings', array() );
	$errors   = array();

	foreach ( array( 'phone', 'street', 'postcode', 'city', 'province', 'legal_name' ) as $key ) {
		if ( isset( $input[ $key ] ) ) {
			$output[ $key ] = sanitize_text_field( $input[ $key ] );
		}
	}
	if ( isset( $input['whatsapp'] ) ) {
		$number = preg_replace( '/\D+/', '', $input['whatsapp'] );
		if ( strlen( $number ) < 10 ) {
			$errors[] = 'El número de WhatsApp parece incompleto: tiene que tener código de país y de área, sin espacios. Ejemplo: 5493430000000.';
		} else {
			$output['whatsapp'] = $number;
		}
	}
	if ( isset( $input['email'] ) ) {
		$email = sanitize_email( $input['email'] );
		if ( $email ) {
			$output['email'] = $email;
		} else {
			$errors[] = 'El email no es válido; quedó el anterior.';
		}
	}
	if ( isset( $input['tax_id'] ) ) {
		$tax_id = preg_replace( '/\D+/', '', $input['tax_id'] );
		if ( '' === $tax_id ) {
			$output['tax_id'] = '';
		} elseif ( 11 === strlen( $tax_id ) ) {
			$output['tax_id'] = substr( $tax_id, 0, 2 ) . '-' . substr( $tax_id, 2, 8 ) . '-' . substr( $tax_id, 10 );
		} else {
			$errors[] = 'El CUIT tiene que tener 11 números. Ejemplo: 20-12345678-9.';
		}
	}
	if ( isset( $input['data_fiscal_url'] ) ) {
		$url  = esc_url_raw( trim( $input['data_fiscal_url'] ) );
		$host = (string) wp_parse_url( $url, PHP_URL_HOST );
		if ( '' === $url || preg_match( '/(^|\.)(afip|arca)\.gob\.ar$/', $host ) ) {
			$output['data_fiscal_url'] = $url;
		} else {
			$errors[] = 'El enlace de Data Fiscal tiene que ser el que da ARCA (empieza con https://qr.arca.gob.ar o https://qr.afip.gob.ar).';
		}
	}
	foreach ( array( 'map_url', 'instagram', 'google_url' ) as $key ) {
		if ( isset( $input[ $key ] ) ) {
			$output[ $key ] = esc_url_raw( trim( $input[ $key ] ) );
		}
	}

	// Opening hours.
	if ( isset( $input['hours'] ) && is_array( $input['hours'] ) ) {
		$hours = array();
		for ( $day = 0; $day < 7; $day++ ) {
			$row    = $input['hours'][ $day ] ?? array();
			$open   = ! empty( $row['open'] );
			$opens  = preg_match( '/^\d{1,2}:\d{2}$/', $row['opens'] ?? '' ) ? $row['opens'] : '';
			$closes = preg_match( '/^\d{1,2}:\d{2}$/', $row['closes'] ?? '' ) ? $row['closes'] : '';
			if ( $open && ( ! $opens || ! $closes || strcmp( str_pad( $opens, 5, '0', STR_PAD_LEFT ), str_pad( $closes, 5, '0', STR_PAD_LEFT ) ) >= 0 ) ) {
				$errors[]      = 'Revisá el horario del ' . MNR_DAYS[ $day ] . ': la hora de cierre tiene que ser posterior a la de apertura. Ese día quedó como estaba.';
				$hours[ $day ] = $output['hours'][ $day ] ?? $defaults['hours'][ $day ];
				continue;
			}
			$hours[ $day ] = array( 'open' => $open ? 1 : 0, 'opens' => $opens, 'closes' => $closes );
		}
		$output['hours'] = $hours;
	}

	// Terms of service: list of [title, text] pairs; incomplete rows are dropped.
	if ( isset( $input['terms'] ) && is_array( $input['terms'] ) ) {
		$terms = array();
		foreach ( $input['terms'] as $term ) {
			$title = sanitize_text_field( $term[0] ?? '' );
			$text  = sanitize_textarea_field( $term[1] ?? '' );
			if ( '' !== $title && '' !== $text ) {
				$terms[] = array( $title, $text );
			}
		}
		$output['terms'] = $terms;
	}

	// Google: rating accepts a decimal comma and is stored with one decimal ("4.9", "5.0").
	if ( isset( $input['google_rating'] ) ) {
		$rating = str_replace( ',', '.', trim( $input['google_rating'] ) );
		if ( '' === $rating || ( is_numeric( $rating ) && $rating >= 1 && $rating <= 5 ) ) {
			$output['google_rating'] = '' === $rating ? '' : rtrim( rtrim( number_format( (float) $rating, 1, '.', '' ), '0' ), '.' );
			if ( '' !== $output['google_rating'] && false === strpos( $output['google_rating'], '.' ) ) {
				$output['google_rating'] .= '.0';
			}
		} else {
			$errors[] = 'El puntaje de Google tiene que ser un número entre 1 y 5 (por ejemplo 4,9).';
		}
	}
	if ( isset( $input['google_review_count'] ) ) {
		$output['google_review_count'] = '' === trim( $input['google_review_count'] ) ? '' : (string) absint( $input['google_review_count'] );
	}

	// Photos.
	foreach ( array( 'hero_photo', 'cameras_photo_a', 'cameras_photo_b', 'workshop_photo' ) as $key ) {
		if ( isset( $input[ $key ] ) ) {
			$output[ $key ] = absint( $input[ $key ] );
		}
	}
	if ( isset( $input['comparisons'] ) && is_array( $input['comparisons'] ) ) {
		$comparisons = array();
		foreach ( array( 0, 1 ) as $i ) {
			$row               = $input['comparisons'][ $i ] ?? array();
			$comparisons[ $i ] = array(
				'before' => absint( $row['before'] ?? 0 ),
				'after'  => absint( $row['after'] ?? 0 ),
				'title'  => sanitize_text_field( $row['title'] ?? '' ),
				'text'   => sanitize_text_field( $row['text'] ?? '' ),
				'aria'   => sanitize_text_field( $row['aria'] ?? '' ),
			);
		}
		$output['comparisons'] = $comparisons;
	}

	foreach ( $errors as $error ) {
		add_settings_error( 'mnr_settings', 'mnr_' . md5( $error ), $error, 'error' );
	}
	if ( ! $errors ) {
		add_settings_error( 'mnr_settings', 'mnr_ok', 'Listo: los cambios ya se ven en el sitio.', 'success' );
	}
	return $output;
}

/**
 * Media library picker (driven by admin/admin.js).
 *
 * @param string $name Field name.
 * @param int    $id   Current attachment ID.
 * @param string $type 'image' or 'application/pdf'.
 */
function mnr_field_media( $name, $id, $type = 'image' ) {
	$id      = absint( $id );
	$preview = '';
	if ( $id && 'image' === $type ) {
		$preview = wp_get_attachment_image( $id, 'thumbnail', false, array( 'style' => 'max-width:150px;height:auto' ) );
	} elseif ( $id ) {
		$preview = '<a href="' . esc_url( wp_get_attachment_url( $id ) ) . '" target="_blank">' . esc_html( basename( (string) get_attached_file( $id ) ) ) . '</a>';
	}
	printf(
		'<div class="mnr-media" data-type="%1$s"><input type="hidden" name="%2$s" value="%3$s"><div class="mnr-media__preview">%4$s</div><button type="button" class="button mnr-media__choose">%5$s</button> <button type="button" class="button-link mnr-media__remove"%6$s>Quitar</button></div>',
		esc_attr( $type ),
		esc_attr( $name ),
		$id ? esc_attr( $id ) : '',
		$preview, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup from wp_get_attachment_image() or built from escaped parts.
		'image' === $type ? 'Elegir foto' : 'Elegir archivo',
		$id ? '' : ' hidden'
	);
}

/** "Ajustes de MNR" screen. */
function mnr_settings_page() {
	$s     = wp_parse_args( (array) get_option( 'mnr_settings', array() ), mnr_settings_defaults() );
	$n     = 'mnr_settings';
	$input = fn( $key, $type = 'text', $extra = '' ) => printf( '<input type="%s" class="regular-text" name="%s[%s]" value="%s" %s>', esc_attr( $type ), esc_attr( $n ), esc_attr( $key ), esc_attr( $s[ $key ] ), $extra ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $extra is a hard-coded attribute string.
	?>
	<div class="wrap mnr-admin">
		<h1>Ajustes de MNR</h1>
		<p class="mnr-help">Estos datos se usan en todo el sitio: encabezado, pie de página, botones de WhatsApp, página de contacto y la ficha para Google. Cambiá lo que necesites y tocá <b>Guardar cambios</b> al final.</p>
		<?php settings_errors( 'mnr_settings' ); ?>
		<form method="post" action="options.php">
			<?php settings_fields( 'mnr_settings_group' ); ?>

			<h2>Datos de contacto</h2>
			<table class="form-table" role="presentation">
				<tr><th><label>WhatsApp (número)</label></th><td><?php $input( 'whatsapp', 'text', 'inputmode="numeric"' ); ?><p class="description">Con código de país y de área, sin espacios ni signos. Ejemplo: <code>5493430000000</code>. Lo usan todos los botones de WhatsApp y el cotizador.</p></td></tr>
				<tr><th><label>Teléfono (como se muestra)</label></th><td><?php $input( 'phone' ); ?><p class="description">Ejemplo: +54 9 343 000-0000</p></td></tr>
				<tr><th><label>Email</label></th><td><?php $input( 'email', 'email' ); ?></td></tr>
				<tr><th><label>Calle y número</label></th><td><?php $input( 'street' ); ?></td></tr>
				<tr><th><label>Código postal</label></th><td><?php $input( 'postcode' ); ?></td></tr>
				<tr><th><label>Ciudad</label></th><td><?php $input( 'city' ); ?></td></tr>
				<tr><th><label>Provincia</label></th><td><?php $input( 'province' ); ?></td></tr>
				<tr><th><label>Enlace "Cómo llegar"</label></th><td><?php $input( 'map_url', 'url' ); ?><p class="description">Opcional. Si lo dejás vacío se arma solo con la dirección de arriba.</p></td></tr>
				<tr><th><label>Instagram</label></th><td><?php $input( 'instagram', 'url' ); ?></td></tr>
			</table>

			<h2>Datos legales</h2>
			<p class="mnr-help">Aparecen en la Política de privacidad y en los Términos y condiciones (donde está el código <code>[mnr_business_data]</code>). Si un dato queda vacío, no se muestra.</p>
			<table class="form-table" role="presentation">
				<tr><th><label>Titular o razón social</label></th><td><?php $input( 'legal_name' ); ?><p class="description">Nombre de la persona o empresa inscripta en ARCA.</p></td></tr>
				<tr><th><label>CUIT</label></th><td><?php $input( 'tax_id', 'text', 'inputmode="numeric" placeholder="20-12345678-9" style="width:12em"' ); ?></td></tr>
				<tr><th><label>Enlace de Data Fiscal (ARCA)</label></th><td><?php $input( 'data_fiscal_url', 'url' ); ?><p class="description">En ARCA, servicio "Data Fiscal" (Formulario 960/D), se genera un código QR con un enlace. Pegá acá ese enlace y el pie de página muestra el sello de Data Fiscal.</p></td></tr>
			</table>

			<h2>Horarios de atención</h2>
			<p class="mnr-help">Se usan en el cartel "Abierto ahora / Cerrado", en las tablas de horarios (inicio, contacto y pie de página) y en la ficha para Google. Los días con el mismo horario se agrupan solos.</p>
			<table class="widefat striped mnr-hours">
				<thead><tr><th>Día</th><th>¿Abre?</th><th>Abre</th><th>Cierra</th></tr></thead>
				<tbody>
				<?php foreach ( array( 1, 2, 3, 4, 5, 6, 0 ) as $day ) : $row = $s['hours'][ $day ] ?? array(); ?>
					<tr>
						<td><b><?php echo esc_html( ucfirst( MNR_DAYS[ $day ] ) ); ?></b></td>
						<td><label><input type="checkbox" name="<?php echo esc_attr( "{$n}[hours][$day][open]" ); ?>" value="1" <?php checked( ! empty( $row['open'] ) ); ?>> Abierto</label></td>
						<td><input type="time" name="<?php echo esc_attr( "{$n}[hours][$day][opens]" ); ?>" value="<?php echo esc_attr( $row['opens'] ?? '' ); ?>"></td>
						<td><input type="time" name="<?php echo esc_attr( "{$n}[hours][$day][closes]" ); ?>" value="<?php echo esc_attr( $row['closes'] ?? '' ); ?>"></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
			<p class="description">Si cambiás los horarios, revisá también la descripción para Google de la página Contacto (Páginas → Contacto), que los menciona.</p>

			<h2>Condiciones de servicio</h2>
			<p class="mnr-help">Son las que aparecen en la ventana "Condiciones de servicio" (enlace del pie de página). Se muestran en este orden; dejá <b>Recepción del equipo</b> al final, porque dice que el cliente acepta las de arriba.</p>
			<div class="mnr-repeater" data-name="<?php echo esc_attr( $n ); ?>[terms]">
				<?php foreach ( (array) $s['terms'] as $i => $term ) : ?>
					<div class="mnr-repeater__row">
						<input type="text" class="large-text" name="<?php echo esc_attr( "{$n}[terms][$i][0]" ); ?>" value="<?php echo esc_attr( $term[0] ); ?>" placeholder="Título">
						<textarea class="large-text" rows="3" name="<?php echo esc_attr( "{$n}[terms][$i][1]" ); ?>" placeholder="Texto"><?php echo esc_textarea( $term[1] ); ?></textarea>
						<p class="mnr-repeater__actions"><button type="button" class="button mnr-move-up">↑ Subir</button> <button type="button" class="button mnr-move-down">↓ Bajar</button> <button type="button" class="button-link mnr-remove">Quitar</button></p>
					</div>
				<?php endforeach; ?>
				<p><button type="button" class="button mnr-add" data-template="term">+ Agregar condición</button></p>
			</div>

			<h2>Google</h2>
			<p class="mnr-help">Mientras estén vacíos no se muestran (como hoy). Cuando los completes, aparecen en el inicio: el puntaje junto a las estrellas y el enlace "Ver todas en Google".</p>
			<table class="form-table" role="presentation">
				<tr><th><label>Puntaje en Google</label></th><td><?php $input( 'google_rating', 'text', 'placeholder="4,9" style="width:6em"' ); ?></td></tr>
				<tr><th><label>Cantidad de reseñas</label></th><td><?php $input( 'google_review_count', 'number', 'min="0" style="width:6em"' ); ?></td></tr>
				<tr><th><label>Enlace a la ficha de Google Maps</label></th><td><?php $input( 'google_url', 'url' ); ?></td></tr>
			</table>

			<h2>Fotos de la página de inicio</h2>
			<table class="form-table" role="presentation">
				<tr><th>Foto principal (arriba de todo)</th><td><?php mnr_field_media( "{$n}[hero_photo]", $s['hero_photo'] ); ?><p class="description">Horizontal, idealmente de 1448 px de ancho o más. El texto de la foto ("texto alternativo") se edita en Medios.</p></td></tr>
				<tr><th>Cámaras: foto grande</th><td><?php mnr_field_media( "{$n}[cameras_photo_a]", $s['cameras_photo_a'] ); ?></td></tr>
				<tr><th>Cámaras: foto chica</th><td><?php mnr_field_media( "{$n}[cameras_photo_b]", $s['cameras_photo_b'] ); ?><p class="description">Vertical (3:4).</p></td></tr>
				<tr><th>Foto del taller ("Así es una reparación")</th><td><?php mnr_field_media( "{$n}[workshop_photo]", $s['workshop_photo'] ); ?></td></tr>
			</table>

			<h2>Antes y después (inicio)</h2>
			<p class="mnr-help">Los dos comparadores que se deslizan. El primero va con fotos verticales y el segundo con fotos horizontales; las dos fotos de cada par tienen que tener la misma forma.</p>
			<?php foreach ( array( 0, 1 ) as $i ) : $cmp = $s['comparisons'][ $i ] ?? array(); ?>
				<h3>Comparador <?php echo (int) $i + 1; ?></h3>
				<table class="form-table" role="presentation">
					<tr><th>Foto "Antes"</th><td><?php mnr_field_media( "{$n}[comparisons][$i][before]", $cmp['before'] ?? 0 ); ?></td></tr>
					<tr><th>Foto "Después"</th><td><?php mnr_field_media( "{$n}[comparisons][$i][after]", $cmp['after'] ?? 0 ); ?></td></tr>
					<tr><th><label>Título</label></th><td><input type="text" class="regular-text" name="<?php echo esc_attr( "{$n}[comparisons][$i][title]" ); ?>" value="<?php echo esc_attr( $cmp['title'] ?? '' ); ?>"></td></tr>
					<tr><th><label>Texto chico (opcional)</label></th><td><input type="text" class="regular-text" name="<?php echo esc_attr( "{$n}[comparisons][$i][text]" ); ?>" value="<?php echo esc_attr( $cmp['text'] ?? '' ); ?>"></td></tr>
					<tr><th><label>Descripción para lectores de pantalla</label></th><td><input type="text" class="large-text" name="<?php echo esc_attr( "{$n}[comparisons][$i][aria]" ); ?>" value="<?php echo esc_attr( $cmp['aria'] ?? '' ); ?>"></td></tr>
				</table>
			<?php endforeach; ?>

			<?php submit_button( 'Guardar cambios' ); ?>
		</form>
		<script type="text/html" id="tmpl-mnr-term">
			<div class="mnr-repeater__row">
				<input type="text" class="large-text" name="{{name}}[{{i}}][0]" value="" placeholder="Título">
				<textarea class="large-text" rows="3" name="{{name}}[{{i}}][1]" placeholder="Texto"></textarea>
				<p class="mnr-repeater__actions"><button type="button" class="button mnr-move-up">↑ Subir</button> <button type="button" class="button mnr-move-down">↓ Bajar</button> <button type="button" class="button-link mnr-remove">Quitar</button></p>
			</div>
		</script>
	</div>
	<?php
}

/* Admin styles and scripts (media picker, repeaters, prices), only on the theme's own screens. */
add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		$screen     = get_current_screen();
		$our_pages  = array( 'toplevel_page_mnr-settings', 'toplevel_page_mnr-prices', 'tools_page_mnr-import' );
		$post_types = array( 'mnr_service', 'mnr_work', 'mnr_review', 'mnr_faq', 'page' );
		if ( ! in_array( $hook, $our_pages, true ) && ! ( $screen && in_array( $screen->post_type, $post_types, true ) && 'post' === $screen->base ) ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'mnr-admin', MNR_URI . '/admin/admin.css', array(), MNR_VERSION );
		wp_enqueue_script( 'mnr-admin', MNR_URI . '/admin/admin.js', array( 'jquery' ), MNR_VERSION, true );
		wp_add_inline_script(
			'mnr-admin',
			'window.MNR_ADMIN = ' . wp_json_encode( array( 'icons' => mnr_icons() ), JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . ';',
			'before'
		);
	}
);
