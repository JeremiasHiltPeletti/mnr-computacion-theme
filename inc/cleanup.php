<?php
/**
 * Removes from the public site what WordPress adds by default and the theme
 * does not use. Each removal is one request or one code block less per page
 * (PageSpeed). wp-admin is left alone.
 *
 * @package mnr
 */

defined( 'ABSPATH' ) || exit;

// Emoji detection script and styles (the site uses none).
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
add_filter( 'emoji_svg_url', '__return_false' );

// <head> tags this site has no use for.
remove_action( 'wp_head', 'wp_generator' );                    // WordPress version.
remove_action( 'wp_head', 'rsd_link' );                        // EditURI / RSD.
remove_action( 'wp_head', 'wlwmanifest_link' );                // Windows Live Writer.
remove_action( 'wp_head', 'wp_shortlink_wp_head' );            // ?p=123.
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );   // oEmbed.
remove_action( 'wp_head', 'rest_output_link_wp_head' );        // REST API link.
remove_action( 'wp_head', 'feed_links', 2 );                   // No blog.
remove_action( 'wp_head', 'feed_links_extra', 3 );
remove_action( 'wp_head', 'rel_canonical' );                   // seo.php prints the canonical.
remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head' );
remove_action( 'template_redirect', 'wp_shortlink_header', 11 );
remove_action( 'template_redirect', 'rest_output_link_header', 11 );
add_filter( 'the_generator', '__return_empty_string' );

// Global block styles (theme.json) and duotone SVG filters.
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_classic_theme_styles' );

// sizes="auto" and its fix-up CSS: the theme sets the exact sizes for every image.
add_filter( 'wp_img_tag_add_auto_sizes', '__return_false' );

/**
 * Image loading hints are set per template (hero with high priority, the rest
 * lazy). Without this WordPress guesses and puts fetchpriority="high" on the
 * first large image it finds, even when it is not the one seen first.
 */
add_filter(
	'wp_get_loading_optimization_attributes',
	function ( $attrs ) {
		return is_admin() ? $attrs : array();
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		// Block library CSS: the theme renders no Gutenberg blocks.
		foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'global-styles', 'classic-theme-styles', 'core-block-supports', 'wp-img-auto-sizes-contain' ) as $handle ) {
			wp_dequeue_style( $handle );
			wp_deregister_style( $handle );
		}
		wp_dequeue_script( 'wp-embed' );
		// Dashicons are only needed by the admin bar.
		if ( ! is_user_logged_in() ) {
			wp_dequeue_style( 'dashicons' );
			/*
			 * No theme script needs jQuery, so guests never download it.
			 * Tradeoff: any plugin that enqueues a front-end script depending on
			 * 'jquery' will silently not load for guests (WordPress drops scripts
			 * with a missing dependency) while still working for logged-in users,
			 * which makes such breakage easy to miss. Remove this line if a plugin
			 * with front-end jQuery is ever added.
			 */
			wp_deregister_script( 'jquery' );
		}
	},
	100
);

// Load core block styles per block instead of as one stylesheet.
add_filter( 'should_load_separate_core_block_assets', '__return_true' );
add_filter( 'wp_should_load_block_assets_on_demand', '__return_true' );

// No oEmbed (embedding this site elsewhere) and no XML-RPC.
add_filter( 'xmlrpc_enabled', '__return_false' );
add_action(
	'init',
	function () {
		remove_action( 'rest_api_init', 'wp_oembed_register_route' );
		remove_filter( 'oembed_dataparse', 'wp_filter_oembed_result', 10 );
	}
);

/*
 * Simpler admin for the owner: there is no blog and no comments, so Posts and
 * Comments are hidden. Remove these hooks if a blog is ever added.
 */
add_action(
	'admin_menu',
	function () {
		remove_menu_page( 'edit.php' );
		remove_menu_page( 'edit-comments.php' );
	}
);
add_action(
	'admin_bar_menu',
	function ( $bar ) {
		$bar->remove_node( 'comments' );
		$bar->remove_node( 'new-post' );
	},
	999
);
// Comments and pings closed site-wide.
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
