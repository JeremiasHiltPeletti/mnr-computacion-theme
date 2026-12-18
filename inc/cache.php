<?php
/**
 * LiteSpeed page cache (Hostinger's web server).
 *
 * If the LiteSpeed Cache plugin is active, it decides what gets cached and
 * this file only asks it to purge everything when MNR settings, prices or
 * content change. Without the plugin, the theme drives the cache itself.
 *
 * Without a cache, WordPress rebuilds every page on each visit: 200 to 350 ms
 * before the first byte. With it, LiteSpeed serves the stored HTML in a few
 * milliseconds.
 *
 * How it works:
 *   - Public pages for logged-out visitors are sent with
 *     X-LiteSpeed-Cache-Control: public. LiteSpeed keeps them for a week.
 *   - Every save in wp-admin (a service, a photo, MNR settings, prices…)
 *     sends X-LiteSpeed-Purge: * and empties the whole cache. The site is
 *     small, so rebuilding everything is cheap and the owner sees changes
 *     immediately without thinking about the cache.
 *   - Logged-in users never get the cached copy: the .htaccess rule
 *     ("MNR LiteSpeed" block) handles that.
 *
 * To purge manually: save anything in wp-admin, or use
 * hPanel → Performance → Clear cache.
 *
 * @package mnr
 */

defined( 'ABSPATH' ) || exit;

const MNR_CACHE_TTL = 604800; // One week, in seconds.

/**
 * Whether the LiteSpeed Cache plugin is active (it loads before the theme).
 *
 * @return bool
 */
function mnr_cache_plugin_active() {
	return defined( 'LSCWP_V' );
}

add_action(
	'template_redirect',
	function () {
		if ( mnr_cache_plugin_active() || headers_sent() ) {
			return;
		}
		$method   = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_key( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : '';
		$no_cache = is_user_logged_in() || ! in_array( $method, array( 'GET', 'HEAD' ), true )
			|| is_404() || is_search() || is_preview() || is_feed() || post_password_required();
		if ( $no_cache ) {
			header( 'X-LiteSpeed-Cache-Control: no-cache' );
			return;
		}
		header( 'X-LiteSpeed-Cache-Control: public,max-age=' . MNR_CACHE_TTL );
		header( 'X-LiteSpeed-Tag: mnr' );
	},
	0
);

/**
 * Purge the whole page cache (at most once per request).
 */
function mnr_purge_cache() {
	static $done = false;
	if ( $done ) {
		return;
	}
	$done = true;
	if ( mnr_cache_plugin_active() ) {
		do_action( 'litespeed_purge_all' );
	} elseif ( ! headers_sent() ) {
		header( 'X-LiteSpeed-Purge: *', false );
	}
}

// Content: services, works, reviews, FAQs, pages and media.
foreach ( array( 'save_post', 'deleted_post', 'trashed_post', 'untrashed_post', 'edit_attachment', 'delete_attachment', 'created_term', 'edited_term', 'delete_term', 'wp_update_nav_menu', 'switch_theme', 'upgrader_process_complete', 'customize_save_after' ) as $mnr_hook ) {
	add_action( $mnr_hook, 'mnr_purge_cache' );
}
unset( $mnr_hook );

/**
 * Purge when an option that affects the front end changes: MNR settings and
 * prices (any option starting with "mnr"), plus the WordPress settings that
 * change what visitors see (site name, front page, permalinks, indexing…).
 *
 * @param string $option Option name.
 */
function mnr_purge_on_option( $option ) {
	$public = array( 'blogname', 'blogdescription', 'site_icon', 'show_on_front', 'page_on_front', 'permalink_structure', 'blog_public', 'timezone_string', 'date_format', 'time_format' );
	if ( 0 === strpos( $option, 'mnr' ) || in_array( $option, $public, true ) ) {
		mnr_purge_cache();
	}
}
add_action( 'updated_option', 'mnr_purge_on_option' );
add_action( 'added_option', 'mnr_purge_on_option' );
