<?php
declare( strict_types=1 );

namespace Baseline\Modules\Entities\Taxonomies;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class BlogCategory
 *
 * Blog Author taxonomy for blogs
 */
class BlogCategory extends AbstractTaxonomy {

	/**
	 * Get the slug for the blog category taxonomy
	 *
	 * @return string
	 */
	protected function get_slug(): string {
		return 'blog_category';
	}

	/**
	 * Get the post types for the blog category taxonomy
	 *
	 * @return array
	 */
	protected function get_post_types(): array {
		return [ 'post', 'blog' ];
	}

	/**
	 * Get the singular label for the blog category taxonomy
	 *
	 * @return string
	 */
	protected function get_singular_label(): string {
		return 'Blog Category';
	}

	/**
	 * Get the plural label for the blog category taxonomy
	 *
	 * @return string
	 */
	protected function get_plural_label(): string {
		return 'Blog Categories';
	}

	/**
	 * Get the arguments for the blog category taxonomy
	 *
	 * @return array
	 */
	protected function get_custom_args(): array {
		return [
			'hierarchical' => false,
			'show_in_rest' => false,
		];
	}
}
