<?php
/**
 * Fallback template (required by WordPress). The site has no blog, so anything
 * that lands here is shown as a generic page.
 *
 * @package mnr
 */

defined( 'ABSPATH' ) || exit;

if ( have_posts() && is_singular() ) {
	require __DIR__ . '/page.php';
	return;
}
require __DIR__ . '/404.php';
