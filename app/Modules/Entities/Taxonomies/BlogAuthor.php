<?php
declare( strict_types=1 );

namespace Baseline\Modules\Entities\Taxonomies;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class BlogAuthor
 *
 * Blog Author taxonomy for blogs
 */
class BlogAuthor extends AbstractTaxonomy {

	/**
	 * Get the slug for the blog author taxonomy
	 *
	 * @return string
	 */
	protected function get_slug(): string {
		return 'blog_author';
	}

	/**
	 * Get the post types for the blog author taxonomy
	 *
	 * @return array
	 */
	protected function get_post_types(): array {
		return [ 'blog', 'post' ];
	}

	/**
	 * Get the singular label for the blog author taxonomy
	 *
	 * @return string
	 */
	protected function get_singular_label(): string {
		return 'Blog Author';
	}

	/**
	 * Get the plural label for the blog author taxonomy
	 *
	 * @return string
	 */
	protected function get_plural_label(): string {
		return 'Blog Authors';
	}

	/**
	 * Get the arguments for the blog author taxonomy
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
