<?php
declare( strict_types=1 );

namespace Baseline\Modules\Yoast;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

use Baseline\Interfaces\Registrable;
use Baseline\Traits\Loadable;

/**
 * Class Yoast.
 *
 * Module for Yoast SEO integrations, serving as the entry point for various Yoast-related functionalities.
 */
class YoastManager implements Registrable {
	use Loadable;

	/**
	 * Register the YoastManager module.
	 *
	 * This method should be called once during theme initialization.
	 */
	public function register(): void {
		// Initialize breadcrumbs functionality
		Breadcrumbs::init();
		Sitemap::init();
	}

	/**
	 * Get breadcrumbs array for a post.
	 *
	 * @param int $post_id Post ID.
	 *
	 * @return array Breadcrumbs data.
	 */
	public static function get_breadcrumbs_array( int $post_id ): array {
		return Breadcrumbs::get_breadcrumbs_array( $post_id );
	}

	/**
	 * Render breadcrumbs HTML for a post.
	 *
	 * @param int $post_id Post ID.
	 *
	 * @return string HTML markup.
	 */
	public static function render_breadcrumbs( int $post_id ): string {
		return Breadcrumbs::render_breadcrumbs( $post_id );
	}
}
