<?php
/**
 * MNR Computación theme: entry point.
 *
 * The code lives in inc/, one file per concern:
 *   setup.php          theme supports, image sizes, WebP quality
 *   migrations.php     upgrades stored data between theme versions (mnr_schema_version)
 *   cleanup.php        removes what WordPress adds and the site does not use (emoji, jQuery, blocks…)
 *   template-tags.php  helpers used by the templates (icons, images, hours, links)
 *   settings.php       "Ajustes de MNR" settings page (phone, hours, terms, home photos…)
 *   post-types.php     post types: services, works, reviews, FAQs
 *   fields.php         meta boxes for each post type and for pages
 *   prices.php         "Precios del cotizador" settings page
 *   head.php           inlined CSS and fonts, scripts, hero preload
 *   seo.php            title, description, canonical, Open Graph, JSON-LD, favicons
 *   importer.php       seed content importer (admin screen and WP-CLI: wp mnr import)
 *   cache.php          LiteSpeed page cache headers and purging on save
 *   legal.php          privacy/terms links, Data Fiscal badge, legal shortcodes
 *
 * @package mnr
 */

defined( 'ABSPATH' ) || exit;

define( 'MNR_VERSION', '1.2.2' );
define( 'MNR_DIR', get_template_directory() );
define( 'MNR_URI', get_template_directory_uri() );

foreach ( array( 'setup', 'migrations', 'cleanup', 'template-tags', 'settings', 'legal', 'post-types', 'fields', 'prices', 'head', 'seo', 'importer', 'cache' ) as $mnr_file ) {
	require_once MNR_DIR . "/inc/{$mnr_file}.php";
}
unset( $mnr_file );
