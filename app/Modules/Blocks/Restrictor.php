<?php

declare(strict_types=1);

namespace Baseline\Modules\Blocks;

use WP_Block_Editor_Context;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class BlockRestrict.
 *
 * Handles the restriction of Gutenberg blocks based on post type and user role.
 */
class Restrictor {

	/**
	 * Constructor
	 */
	public function __construct() {
		add_filter( 'allowed_block_types_all', [ self::class, 'allowed_blocks' ], 10, 2 );
	}

	/**
	 * Filters allowed blocks based on post type and user role.
	 *
	 * @param array|bool              $allowed_block_types Allowed block types.
	 * @param WP_Block_Editor_Context $editor Block editor context.
	 *
	 * @return array|bool $allowed_block_types Modified allowed block types.
	 */
	public static function allowed_blocks( mixed $allowed_block_types, WP_Block_Editor_Context $editor ): array|bool {
		// Define the allowed block types.
		$allowed_block_types = [ 'core/heading', 'core/paragraph', 'core/list', 'core/list-item', 'core/image', 'core/block', 'core/table', 'core/spacer' ];

		$post = $editor->post ?? null;
		if ( $post && $post->post_type === 'blog' ) {
			$allowed_block_types = array_merge( $allowed_block_types, static::get_blog_blocks() );
		}

		if ( $post && $post->post_type === 'page' ) {
			$allowed_block_types = array_merge( $allowed_block_types, static::get_page_blocks() );
		}

		// Remove duplicates.
		return array_unique( $allowed_block_types );
	}

	/**
	 * Returns a list of allowed Gutenberg blocks for pages
	 *
	 * @return array List of allowed blocks
	 */
	private static function get_page_blocks(): array {
		return [
			'baseline/universal-hero-v2',
			'baseline/homepage-hero-v2',
			'baseline/simple-test',
			'baseline/universal-hero',
			'baseline/hero-banner',
			'baseline/example-block',
			'baseline/development',
			'baseline/development-code',
			'baseline/development-cards-wrapper',
			'baseline/development-card',
			'baseline/logo-strip',
			'baseline/title-picture',
			'baseline/metrics',
			'baseline/metrics-feature',
			'baseline/metrics-cards',
			'baseline/metrics-card-item',
			'baseline/homepage-hero',
			'baseline/metrics-feature-wrapper',
			'baseline/metrics-feature-list',
			'baseline/metrics-feature-lef-part',
			'baseline/metrics-feature-item',
			'baseline/testimonials',
			'baseline/testimonials-slide',
			'baseline/testimonial-slide-author',
			'baseline/testimonial-slide-author-icon',
			'baseline/testimonial-slide-logo',
			'baseline/text-carousel',
			'baseline/text-carousel-slide',
			'core/group',
		];
	}

	/**
	 * Returns a list of allowed Gutenberg blocks for posts
	 *
	 * @return array List of allowed blocks
	 */
	private static function get_blog_blocks(): array {
		return [ 'core/footnotes', 'core/separator', 'core/quote' ];
	}
}
