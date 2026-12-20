<?php
/**
 * Emoji
 *
 * Removes the emoji detection script and styles WordPress adds to every page.
 * Browsers render emoji natively, so the script only adds weight.
 *
 * @package EmmaEssentials
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Remove WordPress emoji scripts, styles and filters.
 *
 * Unhook with `remove_action( 'init', 'emma_essentials_disable_emoji' )` to keep them.
 *
 * @since 1.0.0
 */
function emma_essentials_disable_emoji() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'embed_head', 'print_emoji_detection_script' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'tiny_mce_plugins', 'emma_essentials_remove_tinymce_emoji' );
	add_filter( 'emoji_svg_url', '__return_false' );
}
add_action( 'init', 'emma_essentials_disable_emoji' );

/**
 * Remove the emoji plugin from TinyMCE.
 *
 * @since 1.0.0
 *
 * @param array $plugins TinyMCE plugins.
 * @return array
 */
function emma_essentials_remove_tinymce_emoji( $plugins ) {
	return is_array( $plugins ) ? array_diff( $plugins, array( 'wpemoji' ) ) : $plugins;
}
