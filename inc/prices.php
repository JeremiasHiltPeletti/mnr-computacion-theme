<?php
/**
 * "Precios del cotizador" admin page: the owner edits the repair reasons and
 * prices for each device, plus the phone price tiers. Stored in the mnr_prices
 * option and passed to the quote page as window.MNR_PRICES (read by js/quote.js).
 *
 * Reasons can be edited, added, reordered and removed (with an icon picker).
 * "Otro problema" is always appended last and is not editable: it shows no
 * price and leads straight to WhatsApp.
 *
 * @package mnr
 */

defined( 'ABSPATH' ) || exit;

const MNR_DEVICES = array(
	'pc'       => 'PC de escritorio',
	'notebook' => 'Notebook',
	'phone'    => 'Celular',
	'cameras'  => 'Cámaras',
);
// Tier labels are shown to users and double as keys in the stored data.
const MNR_TIERS = array( 'Gama baja/entrada', 'Gama media', 'Gama alta' );

/**
 * Factory prices (the ones from the original static site).
 *
 * @return array
 */
function mnr_prices_defaults() {
	$row  = fn( $label, $icon, $min = 0, $max = 0, $time = '', $note = '', $caveat = '', $tier = 0 ) => compact( 'label', 'icon', 'min', 'max', 'time', 'note', 'caveat', 'tier' );
	$slow = 'Hay que revisar el equipo para confirmar la causa: no es lo mismo que esté lento por temperatura que por un disco dañado, poca memoria o software. El presupuesto final depende de eso.';
	return array(
		'devices' => array(
			'pc'       => array(
				$row( 'Mantenimiento completo', 'wrench', 50000, 50000, '24-48 hs' ),
				$row( 'Instalación de Windows', 'settings', 40000, 40000, '24 hs' ),
				$row( 'Flasheo de BIOS', 'cpu', 60000, 60000, '48-72 hs' ),
				$row( 'No enciende', 'power', 25000, 45000, '48-72 hs' ),
				$row( 'Está lenta', 'gauge', 20000, 38000, '24-48 hs', '', $slow ),
				$row( 'Se reinicia', 'refresh-cw', 25000, 42000, '48-72 hs' ),
				$row( 'Pantalla azul', 'monitor-x', 22000, 40000, '48-72 hs' ),
				$row( 'Virus', 'shield-alert', 15000, 26000, '24 hs' ),
				$row( 'Quiero mejorarla', 'trending-up', 30000, 95000, '48-72 hs' ),
			),
			'notebook' => array(
				$row( 'Mantenimiento completo', 'wrench', 50000, 50000, '24-48 hs' ),
				$row( 'Instalación de Windows', 'settings', 40000, 40000, '24 hs' ),
				$row( 'Flasheo de BIOS', 'cpu', 60000, 60000, '48-72 hs' ),
				$row( 'No enciende', 'power', 28000, 55000, '48-72 hs' ),
				$row( 'Está lenta', 'gauge', 22000, 40000, '24-48 hs', '', $slow ),
				$row( 'Se reinicia', 'refresh-cw', 26000, 46000, '48-72 hs' ),
				$row( 'Pantalla azul', 'monitor-x', 24000, 44000, '48-72 hs' ),
				$row( 'Virus', 'shield-alert', 15000, 26000, '24 hs' ),
				$row( 'Quiero mejorarla', 'trending-up', 32000, 110000, '48-72 hs' ),
			),
			'phone'    => array(
				$row( 'No enciende', 'power', 0, 0, '', '', '', 1 ),
				$row( 'Pantalla rota', 'smartphone', 0, 0, '', '', '', 1 ),
				$row( 'No carga', 'battery-charging', 0, 0, '', '', '', 1 ),
				$row( 'Batería', 'battery-low', 0, 0, '', '', '', 1 ),
				$row( 'Software / virus', 'shield-alert', 12000, 22000, '24 hs' ),
			),
			'cameras'  => array(
				$row( 'No graban', 'video-off', 15000, 32000, '48-72 hs' ),
				$row( 'Sin acceso remoto', 'wifi-off', 12000, 24000, '24-48 hs' ),
				$row( 'Instalación nueva', 'plus', 60000, 60000, '3-5 días', '+ materiales' ),
				$row( 'Ampliar sistema', 'layers', 30000, 95000, '2-4 días' ),
			),
		),
		'tiers'   => array(
			'Gama baja/entrada' => array( 40000, 75000, '24-48 hs' ),
			'Gama media'        => array( 70000, 120000, '24-48 hs' ),
			'Gama alta'         => array( 110000, 190000, '48-72 hs' ),
		),
	);
}

/** Saved prices, or the factory ones. */
function mnr_prices() {
	$prices = get_option( 'mnr_prices' );
	return is_array( $prices ) && ! empty( $prices['devices'] ) ? $prices : mnr_prices_defaults();
}

/**
 * Data for js/quote.js (window.MNR_PRICES). Tier-priced rows carry no min/max,
 * which is how the script tells them apart.
 *
 * @return array
 */
function mnr_prices_js() {
	$prices = mnr_prices();
	$out    = array(
		'devices' => array(),
		'tiers'   => array(),
	);
	foreach ( MNR_DEVICES as $device => $name ) {
		$out['devices'][ $device ] = array();
		foreach ( (array) ( $prices['devices'][ $device ] ?? array() ) as $row ) {
			$item = array(
				'label' => $row['label'],
				'icon'  => $row['icon'],
			);
			if ( empty( $row['tier'] ) ) {
				$item += array(
					'min'  => (int) $row['min'],
					'max'  => (int) $row['max'],
					'time' => $row['time'],
				);
				if ( '' !== $row['note'] ) {
					$item['note'] = $row['note'];
				}
			}
			if ( '' !== $row['caveat'] ) {
				$item['caveat'] = $row['caveat'];
			}
			$out['devices'][ $device ][] = $item;
		}
	}
	foreach ( MNR_TIERS as $tier ) {
		$range                 = $prices['tiers'][ $tier ] ?? mnr_prices_defaults()['tiers'][ $tier ];
		$out['tiers'][ $tier ] = array( (int) $range[0], (int) $range[1], $range[2] );
	}
	return $out;
}

add_action(
	'admin_menu',
	function () {
		add_menu_page( 'Precios del cotizador', 'Precios del cotizador', 'edit_pages', 'mnr-prices', 'mnr_prices_page', 'dashicons-calculator', 4 );
	}
);

/**
 * Parses a typed price: "50.000", "$ 50000" → 50000; '' when there is no number.
 *
 * @param mixed $value Raw input.
 * @return int|string
 */
function mnr_price_number( $value ) {
	$digits = preg_replace( '/\D+/', '', (string) $value );
	return '' === $digits ? '' : (int) $digits;
}

add_action(
	'admin_post_mnr_save_prices',
	function () {
		if ( ! current_user_can( 'edit_pages' ) ) {
			wp_die( 'No tenés permiso para cambiar los precios.' );
		}
		check_admin_referer( 'mnr_prices' );
		$back = admin_url( 'admin.php?page=mnr-prices' );

		if ( isset( $_POST['restore'] ) ) {
			update_option( 'mnr_prices', mnr_prices_defaults(), false );
			wp_safe_redirect( add_query_arg( 'mnr', 'restored', $back ) );
			exit;
		}

		$in     = isset( $_POST['p'] ) && is_array( $_POST['p'] ) ? wp_unslash( $_POST['p'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per field below.
		$errors = array();
		$new    = array(
			'devices' => array(),
			'tiers'   => array(),
		);
		$icons  = mnr_available_icons();

		foreach ( MNR_DEVICES as $device => $name ) {
			$seen                      = array();
			$new['devices'][ $device ] = array();
			foreach ( array_values( (array) ( $in['devices'][ $device ] ?? array() ) ) as $i => $row ) {
				$label = sanitize_text_field( $row['label'] ?? '' );
				$item  = array(
					'label'  => $label,
					'icon'   => in_array( $row['icon'] ?? '', $icons, true ) ? $row['icon'] : 'wrench',
					'min'    => mnr_price_number( $row['min'] ?? '' ),
					'max'    => mnr_price_number( $row['max'] ?? '' ),
					'time'   => sanitize_text_field( $row['time'] ?? '' ),
					'note'   => sanitize_text_field( $row['note'] ?? '' ),
					'caveat' => sanitize_textarea_field( $row['caveat'] ?? '' ),
					'tier'   => 'phone' === $device && ! empty( $row['tier'] ) ? 1 : 0,
				);
				$where = "$name, fila " . ( $i + 1 ) . ( $label ? " ($label)" : '' );
				// A completely empty row (added by mistake) is skipped.
				if ( '' === $label && '' === $item['min'] && '' === $item['max'] && '' === $item['time'] ) {
					continue;
				}
				if ( '' === $label ) {
					$errors[] = "$where: falta el nombre del motivo.";
				} elseif ( 0 === strcasecmp( $label, 'Otro problema' ) ) {
					$errors[] = "$where: \"Otro problema\" ya está siempre al final; no hace falta agregarlo.";
				} elseif ( isset( $seen[ mb_strtolower( $label ) ] ) ) {
					$errors[] = "$where: el motivo está repetido.";
				}
				$seen[ mb_strtolower( $label ) ] = true;
				if ( ! $item['tier'] ) {
					if ( '' === $item['min'] || '' === $item['max'] ) {
						$errors[] = "$where: completá el precio mínimo y el máximo (si es un precio fijo, poné el mismo número en los dos).";
					} elseif ( $item['min'] > $item['max'] ) {
						$errors[] = "$where: el mínimo ($" . number_format( $item['min'], 0, ',', '.' ) . ') es mayor que el máximo ($' . number_format( $item['max'], 0, ',', '.' ) . ').';
					} elseif ( 0 === $item['max'] ) {
						$errors[] = "$where: el precio no puede ser $0.";
					}
					if ( '' === $item['time'] ) {
						$errors[] = "$where: completá el tiempo estimado (ej.: 24-48 hs).";
					}
				}
				$item['min']                 = (int) $item['min'];
				$item['max']                 = (int) $item['max'];
				$new['devices'][ $device ][] = $item;
			}
			if ( ! $new['devices'][ $device ] ) {
				$errors[] = "$name: tiene que quedar al menos un motivo.";
			}
		}
		foreach ( MNR_TIERS as $i => $tier ) {
			$range = $in['tiers'][ $i ] ?? array();
			$min   = mnr_price_number( $range[0] ?? '' );
			$max   = mnr_price_number( $range[1] ?? '' );
			$time  = sanitize_text_field( $range[2] ?? '' );
			if ( '' === $min || '' === $max || '' === $time ) {
				$errors[] = "Celular, $tier: completá mínimo, máximo y tiempo.";
			} elseif ( $min > $max ) {
				$errors[] = "Celular, $tier: el mínimo es mayor que el máximo.";
			}
			$new['tiers'][ $tier ] = array( (int) $min, (int) $max, $time );
		}

		if ( $errors ) {
			// Nothing is saved: back to the form with what was typed and the errors.
			set_transient(
				'mnr_prices_draft_' . get_current_user_id(),
				array(
					'data'   => $new,
					'errors' => $errors,
				),
				10 * MINUTE_IN_SECONDS
			);
			wp_safe_redirect( add_query_arg( 'mnr', 'error', $back ) );
			exit;
		}
		update_option( 'mnr_prices', $new, false );
		wp_safe_redirect( add_query_arg( 'mnr', 'saved', $back ) );
		exit;
	}
);

/**
 * One reason row in the price table.
 *
 * @param string     $device Device key.
 * @param int|string $i      Row index ('{{i}}' in the JS template).
 * @param array      $row    Row data.
 */
function mnr_price_row( $device, $i, $row ) {
	$name   = "p[devices][$device][$i]";
	$format = fn( $v ) => '' === $v ? '' : number_format( (int) $v, 0, ',', '.' );
	?>
	<tr class="mnr-price<?php echo ! empty( $row['tier'] ) ? ' is-tier' : ''; ?>">
		<td class="mnr-price__move"><button type="button" class="button-link mnr-move-up" aria-label="Subir">↑</button><button type="button" class="button-link mnr-move-down" aria-label="Bajar">↓</button></td>
		<td><input type="text" name="<?php echo esc_attr( $name ); ?>[label]" value="<?php echo esc_attr( $row['label'] ); ?>" placeholder="Ej.: No enciende" required></td>
		<td><span class="mnr-icon"><select name="<?php echo esc_attr( $name ); ?>[icon]" class="mnr-icon__select">
			<?php foreach ( mnr_available_icons() as $icon ) : ?>
				<option value="<?php echo esc_attr( $icon ); ?>" <?php selected( $row['icon'], $icon ); ?>><?php echo esc_html( mnr_icon_tag( $icon ) ); ?></option>
			<?php endforeach; ?>
		</select> <span class="mnr-icon__preview" aria-hidden="true"></span></span></td>
		<?php if ( 'phone' === $device ) : ?>
			<td class="mnr-price__tier"><label><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[tier]" value="1" <?php checked( ! empty( $row['tier'] ) ); ?>> Según gama</label></td>
		<?php endif; ?>
		<td class="mnr-price__num"><span>$</span><input type="text" inputmode="numeric" name="<?php echo esc_attr( $name ); ?>[min]" value="<?php echo esc_attr( $format( $row['min'] ) ); ?>"></td>
		<td class="mnr-price__num"><span>$</span><input type="text" inputmode="numeric" name="<?php echo esc_attr( $name ); ?>[max]" value="<?php echo esc_attr( $format( $row['max'] ) ); ?>"></td>
		<td class="mnr-price__text"><input type="text" name="<?php echo esc_attr( $name ); ?>[time]" value="<?php echo esc_attr( $row['time'] ); ?>" placeholder="24-48 hs"></td>
		<td class="mnr-price__text"><input type="text" name="<?php echo esc_attr( $name ); ?>[note]" value="<?php echo esc_attr( $row['note'] ); ?>" placeholder="Opcional"></td>
		<td><textarea rows="2" name="<?php echo esc_attr( $name ); ?>[caveat]" placeholder="Opcional"><?php echo esc_textarea( $row['caveat'] ); ?></textarea></td>
		<td><button type="button" class="button-link mnr-remove">Quitar</button></td>
	</tr>
	<?php
}

/** "Precios del cotizador" screen. */
function mnr_prices_page() {
	$prices = mnr_prices();
	$errors = array();
	$status = isset( $_GET['mnr'] ) ? sanitize_key( $_GET['mnr'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only display flag.
	if ( 'error' === $status ) {
		$draft = get_transient( 'mnr_prices_draft_' . get_current_user_id() );
		if ( $draft ) {
			$prices = $draft['data'];
			$errors = $draft['errors'];
			delete_transient( 'mnr_prices_draft_' . get_current_user_id() );
		}
	}
	$format = fn( $v ) => number_format( (int) $v, 0, ',', '.' );
	// Blank row rendered into the JS template that admin.js clones for "+ Agregar motivo".
	$blank = array(
		'label'  => '',
		'icon'   => 'wrench',
		'min'    => '',
		'max'    => '',
		'time'   => '',
		'note'   => '',
		'caveat' => '',
		'tier'   => 0,
	);
	?>
	<div class="wrap mnr-admin mnr-prices">
		<h1>Precios del cotizador</h1>
		<p class="mnr-help">Son los precios que calcula la página <a href="<?php echo esc_url( mnr_url( 'quote' ) ); ?>" target="_blank">Cotizar reparación</a>. Escribí los números sin puntos o con puntos, como te quede cómodo (50000 o 50.000). Si el precio es fijo, poné el mismo número en <b>mínimo</b> y <b>máximo</b>. Al guardar, el cotizador ya calcula con los precios nuevos.</p>
		<p class="mnr-help"><b>Nota junto al precio:</b> texto corto que va pegado al precio (por ejemplo «+ materiales»). <b>Aclaración:</b> explicación que aparece debajo del resultado, para los casos en que el precio depende de lo que se encuentre al revisar el equipo. Las dos son opcionales.</p>
		<?php if ( 'saved' === $status ) : ?>
			<div class="notice notice-success is-dismissible"><p><b>Precios guardados.</b> El cotizador ya calcula con estos valores.</p></div>
		<?php elseif ( 'restored' === $status ) : ?>
			<div class="notice notice-success is-dismissible"><p>Se volvieron a cargar los precios originales.</p></div>
		<?php elseif ( $errors ) : ?>
			<div class="notice notice-error"><p><b>No se guardó nada todavía.</b> Corregí esto y volvé a tocar "Guardar precios":</p><ul><?php foreach ( $errors as $error ) { echo '<li>• ' . esc_html( $error ) . '</li>'; } ?></ul></div>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="mnr_save_prices">
			<?php wp_nonce_field( 'mnr_prices' ); ?>

			<?php foreach ( MNR_DEVICES as $device => $name ) : ?>
				<h2><?php echo esc_html( $name ); ?></h2>
				<?php if ( 'phone' === $device ) : ?>
					<p class="description">Los motivos marcados <b>Según gama</b> no usan mínimo y máximo: el precio sale de la tabla de gamas de más abajo, según el modelo que escribe el cliente.</p>
				<?php endif; ?>
				<div class="mnr-table-wrap"><table class="widefat mnr-price-table" data-device="<?php echo esc_attr( $device ); ?>">
					<thead><tr>
						<th></th><th>Motivo</th><th>Ícono</th>
						<?php if ( 'phone' === $device ) : ?><th>Precio</th><?php endif; ?>
						<th>Mínimo</th><th>Máximo</th><th>Tiempo</th><th>Nota junto al precio</th><th>Aclaración (opcional)</th><th></th>
					</tr></thead>
					<tbody>
						<?php foreach ( array_values( (array) ( $prices['devices'][ $device ] ?? array() ) ) as $i => $row ) { mnr_price_row( $device, $i, $row + array( 'tier' => 0, 'note' => '', 'caveat' => '' ) ); } ?>
					</tbody>
					<tfoot>
						<tr class="mnr-price--fixed"><td></td><td colspan="<?php echo 'phone' === $device ? 9 : 8; ?>"><b>Otro problema</b> — siempre al final. No muestra precio: lleva a escribir por WhatsApp.</td></tr>
					</tfoot>
				</table></div>
				<p><button type="button" class="button mnr-add-price" data-device="<?php echo esc_attr( $device ); ?>">+ Agregar motivo</button></p>
				<script type="text/html" id="tmpl-mnr-price-<?php echo esc_attr( $device ); ?>"><?php mnr_price_row( $device, '{{i}}', $blank ); ?></script>
			<?php endforeach; ?>

			<h2>Celular: precio según la gama</h2>
			<p class="description">La gama se detecta sola con el modelo que escribe el cliente (si no lo sabe, se usa la gama baja). Mano de obra + repuesto.</p>
			<table class="widefat mnr-price-table mnr-tier-table">
				<thead><tr><th>Gama</th><th>Mínimo</th><th>Máximo</th><th>Tiempo</th></tr></thead>
				<tbody>
				<?php
				foreach ( MNR_TIERS as $i => $tier ) :
					$range = $prices['tiers'][ $tier ] ?? array( '', '', '' );
					?>
					<tr>
						<td><b><?php echo esc_html( $tier ); ?></b></td>
						<td class="mnr-price__num"><span>$</span><input type="text" inputmode="numeric" name="p[tiers][<?php echo (int) $i; ?>][0]" value="<?php echo esc_attr( '' === $range[0] ? '' : $format( $range[0] ) ); ?>"></td>
						<td class="mnr-price__num"><span>$</span><input type="text" inputmode="numeric" name="p[tiers][<?php echo (int) $i; ?>][1]" value="<?php echo esc_attr( '' === $range[1] ? '' : $format( $range[1] ) ); ?>"></td>
						<td class="mnr-price__text"><input type="text" name="p[tiers][<?php echo (int) $i; ?>][2]" value="<?php echo esc_attr( $range[2] ); ?>"></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>

			<p class="submit">
				<button type="submit" class="button button-primary button-hero">Guardar precios</button>
				<button type="submit" name="restore" value="1" class="button button-link-delete" onclick="return confirm('¿Volver a los precios originales? Se pierden los cambios que hiciste.');">Volver a los precios originales</button>
			</p>
		</form>
	</div>
	<?php
}
