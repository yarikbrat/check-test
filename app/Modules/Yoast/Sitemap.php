<?php

declare( strict_types=1 );

namespace Baseline\Modules\Yoast;

use Baseline\Helpers\Core\CommonHelper;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class Sitemap.
 *
 * Handles the sitemap functionality.
 */
class Sitemap {

	/**
	 * Initialize sitemap functionality.
	 */
	public static function init(): void {
		// Exclude posts from sitemap.
		add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', [ self::class, 'exclude_posts_from_sitemap' ], 10, 2 );

		// Replace URL in sitemap.
		add_filter( 'wpseo_sitemap_url', [ self::class, 'replace_url' ] );
	}

	/**
	 * Exclude posts from sitemap based on ACF field.
	 *
	 * @return array Array of post IDs.
	 */
	public static function exclude_posts_from_sitemap(): array {

		$post_types = get_post_types(
			[
				'public'   => true,
				'_builtin' => false,
			]
		);

		return get_posts(
			[
				'post_type'   => $post_types,
				'post_status' => 'publish',
				'numberposts' => - 1,
				'fields'      => 'ids',
				'meta_key'    => 'disable_inner_page',
				'meta_value'  => 1,
			]
		);
	}

	/**
	 * Replace URL in sitemap.
	 *
	 * @param string $url Original URL.
	 *
	 * @return string Modified URL.
	 */
	public static function replace_url( string $url ): string {
		return CommonHelper::filter_frontend_url( $url );
	}
}
