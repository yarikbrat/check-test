<?php

declare( strict_types=1 );

namespace Baseline\Modules\Assets;

/**
 * Class RemoveDefaults
 *
 * Removes default WordPress assets, scripts, styles, and meta tags to optimize the theme.
 * Handles disabling emojis, WPML blocks, default styles, and unnecessary meta tags.
 */
class RemoveDefaults {

	/**
	 * Init the RemoveDefaults module.
	 */
	public function __construct() {
		// Disable CSS concatenation for wpvip
		add_filter( 'css_do_concat', '__return_false' );

		// Disable WPML Blocks UI
		add_action( 'enqueue_block_assets', [ $this, 'disable_wpml_blocks_ui' ] );

		// Disable emojis
		add_action( 'init', [ $this, 'disable_emojis' ] );

		// Remove default styles
		add_action( 'wp_enqueue_scripts', [ $this, 'remove_default_styles' ], 100 );
		add_filter( 'should_load_separate_core_block_assets', '__return_false', 99 );

		// Remove default meta tags
		add_action( 'init', [ $this, 'remove_default_meta' ] );
	}

	/**
	 * Disable WPML Blocks.
	 *
	 * @return void
	 */
	public function disable_wpml_blocks_ui(): void {
		wp_dequeue_script( 'wpml-blocks-ui' );
		wp_deregister_style( 'wpml-blocks-ui' );
	}

	/**
	 * Disable emojis.
	 *
	 * @return void
	 */
	public function disable_emojis(): void {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
		add_filter( 'tiny_mce_plugins', [ $this, 'disable_emojis_tinymce' ] );
		add_filter( 'wp_resource_hints', [ $this, 'disable_emojis_remove_dns_prefetch' ], 10, 2 );
	}

	/**
	 * Filter function used to remove the tinymce emoji plugin.
	 *
	 * @param array $plugins Array of plugins.
	 *
	 * @return array Difference between the two arrays
	 */
	public function disable_emojis_tinymce( array $plugins ): array {
		return array_diff( $plugins, [ 'wpemoji' ] );
	}

	/**
	 * Remove emoji CDN hostname from DNS prefetching hints.
	 *
	 * @param array  $urls URLs to print for resource hints.
	 * @param string $relation_type The relation type the URLs are printed for.
	 *
	 * @return array Difference between the two arrays.
	 */
	public function disable_emojis_remove_dns_prefetch( array $urls, string $relation_type ): array {
		if ( $relation_type === 'dns-prefetch' ) {
			// This filter is documented in wp-includes/formatting.php.
			$emoji_svg_url = apply_filters( 'emoji_svg_url', 'https://s.w.org/images/core/emoji/2/svg/' );

			$urls = array_diff( $urls, [ $emoji_svg_url ] );
		}

		return $urls;
	}

	/**
	 * Remove default styles.
	 *
	 * @return void
	 */
	public function remove_default_styles(): void {

		if ( ! is_admin() ) {
			// Remove wp-block-library styles.
			wp_dequeue_style( 'wp-block-library' );
			wp_deregister_style( 'wp-block-library' );

			// Remove wp global styles.
			wp_dequeue_style( 'global-styles' );
			wp_deregister_style( 'global-styles' );

			// Remove wp img auto sizes contain.
			wp_dequeue_style( 'wp-img-auto-sizes-contain' );
			wp_deregister_style( 'wp-img-auto-sizes-contain' );

		}
	}

	/**
	 * Remove default meta tags.
	 *
	 * @return void
	 */
	public function remove_default_meta(): void {
		// Remove meta name="generator".
		remove_action( 'wp_head', 'wp_generator' );

		// Remove RSD link.
		remove_action( 'wp_head', 'rsd_link' );

		// Remove Windows Live Writer.
		remove_action( 'wp_head', 'wlwmanifest_link' );

		// Remove short link.
		remove_action( 'wp_head', 'wp_shortlink_wp_head' );

		// Remove rel="https://api.w.org/"
		remove_action( 'wp_head', 'rest_output_link_wp_head' );

		// Remove RSS and Feed's
		remove_action( 'wp_head', 'feed_links', 2 );
		remove_action( 'wp_head', 'feed_links_extra', 3 );

		// Remove oEmbed links
		remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );

		// Remove oEmbed host JS
		remove_action( 'wp_head', 'wp_oembed_add_host_js' );
	}
}
