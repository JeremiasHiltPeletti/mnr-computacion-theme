<?php
/**
 * Theme supports, image sizes and compression quality.
 *
 * @package mnr
 */

defined( 'ABSPATH' ) || exit;

/**
 * Widths generated for every uploaded photo. They match what the old static
 * site's image script produced (service photos 240…1280, gallery up to 1200,
 * hero 1040 and 1448). WordPress builds the srcset from them, so phones
 * download the variant that fits.
 */
const MNR_IMAGE_WIDTHS = array( 240, 280, 320, 400, 480, 560, 640, 720, 800, 960, 1040, 1152, 1200, 1280, 1448 );

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'script', 'style', 'gallery', 'caption' ) );
		foreach ( MNR_IMAGE_WIDTHS as $w ) {
			add_image_size( "mnr-$w", $w, 0, false ); // Proportional height, no crop.
		}
	}
);

/**
 * The default WordPress sizes (300, 768, 1024, 1536, 2048) are covered by the
 * widths above. "thumbnail" (150×150) stays because the media library uses it.
 */
add_filter(
	'intermediate_image_sizes_advanced',
	function ( $sizes ) {
		foreach ( array( 'medium', 'medium_large', 'large', '1536x1536', '2048x2048' ) as $s ) {
			unset( $sizes[ $s ] );
		}
		return $sizes;
	}
);

// Allow srcset up to 1600 px (the hero uses 1448).
add_filter( 'max_srcset_image_width', fn() => 1600 );

/**
 * Base WebP/JPEG quality: 74 for small variants, 70 for large ones (with more
 * pixels, artifacts are less visible at display size). mnr_compress_variant()
 * lowers it further for heavy files.
 */
add_filter(
	'wp_editor_set_quality',
	function ( $quality, $mime = '', $size = array() ) {
		if ( 'image/webp' !== $mime && 'image/jpeg' !== $mime ) {
			return $quality;
		}
		$w = is_array( $size ) && ! empty( $size['width'] ) ? (int) $size['width'] : 0;
		return $w > 900 ? 70 : 74;
	},
	10,
	3
);

// Uploaded JPEGs (e.g. phone photos) still get WebP variants.
add_filter(
	'image_editor_output_format',
	function ( $formats ) {
		$formats['image/jpeg'] = 'image/webp';
		return $formats;
	}
);

/**
 * Adaptive compression: after WordPress writes each variant, if it weighs more
 * than 0.15 bytes per pixel it is re-saved at lower quality (8 points at a
 * time, never below 42). Lighthouse flags "increase compression" from about
 * 0.167. Only detailed photos (dust, circuit boards) get recompressed; flat
 * ones stay as they are.
 */
const MNR_MAX_BYTES_PER_PIXEL = 0.15;

add_filter(
	'image_make_intermediate_size',
	function ( $file ) {
		mnr_compress_variant( $file );
		return $file;
	}
);

/**
 * Recompress a WebP/JPEG file in place if it exceeds MNR_MAX_BYTES_PER_PIXEL.
 *
 * @param string $file Absolute file path.
 */
function mnr_compress_variant( $file ) {
	static $busy = false; // save() fires the filter again: prevents recursion.
	if ( $busy || ! is_string( $file ) || false !== strpos( $file, '.mnr-tmp' ) || ! preg_match( '/\.(webp|jpe?g)$/i', $file ) || ! file_exists( $file ) ) {
		return;
	}
	$dim = @getimagesize( $file ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged -- unreadable images are skipped, not reported.
	if ( ! $dim ) {
		return;
	}
	$limit = $dim[0] * $dim[1] * MNR_MAX_BYTES_PER_PIXEL;
	if ( filesize( $file ) <= $limit ) {
		return;
	}
	$tmp  = $file . '.mnr-tmp.' . pathinfo( $file, PATHINFO_EXTENSION );
	$busy = true;
	foreach ( array( 66, 58, 50, 42 ) as $q ) {
		$editor = wp_get_image_editor( $file );
		if ( is_wp_error( $editor ) ) {
			break;
		}
		$editor->set_quality( $q );
		$saved = $editor->save( $tmp );
		if ( is_wp_error( $saved ) || ! file_exists( $tmp ) ) {
			break;
		}
		clearstatcache( true, $tmp );
		if ( filesize( $tmp ) <= $limit || 42 === $q ) {
			if ( filesize( $tmp ) < filesize( $file ) ) {
				rename( $tmp, $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.rename_rename -- same-directory swap of a file WordPress just wrote.
			}
			break;
		}
	}
	$busy = false;
	if ( file_exists( $tmp ) ) {
		@unlink( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged, WordPress.WP.AlternativeFunctions.unlink_unlink -- best-effort temp file cleanup.
	}
}
