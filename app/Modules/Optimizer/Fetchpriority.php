<?php

declare( strict_types=1 );

namespace Baseline\Modules\Optimizer;

use Baseline\Helpers\Core\OptimizationHelper;

/**
 * Class Fetchpriority.
 *
 * This class handles the optimization of fetch priority for critical images in the page's first block.
 * Specifically, it targets the hero block with a video background to prioritize loading its poster image.
 */
class Fetchpriority {

	/**
	 * Constructor.
	 *
	 * Initializes the class by hooking into the 'template_redirect' action to generate fetch priorities.
	 */
	public function __construct() {
		add_action( 'template_redirect', [ $this, 'generate_priority' ] );
	}

	/**
	 * Generate fetch priority hints.
	 *
	 * Analyzes the first block in the post content and delegates to specific handlers based on block type.
	 * This helps browsers prioritize loading critical above-the-fold resources.
	 */
	public function generate_priority(): void {
		$first_block = $this->get_first_block();
		if ( ! $first_block ) {
			return;
		}

		if ( $first_block['name'] === 'baseline/hero' ) {
			$this->handle_hero_block( $first_block );
		}
	}

	/**
	 * Handle fetch priority for the hero block.
	 *
	 * Checks for video background and prioritizes the poster image if present.
	 *
	 * @param array $block The parsed first block data.
	 */
	private function handle_hero_block( array $block ): void {
		$background_type = $block['data']['background_background_type'] ?? '';
		$image_url       = false;

		if ( $background_type === 'video' ) {
			$image_url = $this->get_hero_video_poster_url( $block );
		}

		if ( $image_url ) {
			OptimizationHelper::add_fetchpriority( 'high', 'image', esc_url( $image_url ) );
		}
	}

	/**
	 * Retrieve the URL of the hero block's video poster image.
	 *
	 * @param array $block The parsed hero block data.
	 * @return string|false The full-size image URL or false if not available.
	 */
	private function get_hero_video_poster_url( array $block ): string|false {
		$poster_id = $block['data']['background_background_video_poster'] ?? 0;
		if ( empty( $poster_id ) ) {
			return false;
		}

		$poster_src = wp_get_attachment_image_src( $poster_id, 'full' );
		if ( empty( $poster_src ) || empty( $poster_src[0] ) ) {
			return false;
		}

		return $poster_src[0];
	}

	/**
	 * Get the first block from the current post content.
	 *
	 * Parses the post content into Gutenberg blocks and extracts details from the first block.
	 * Returns false in admin context or if no valid blocks are found.
	 *
	 * @return array|false Associative array with 'name', 'data', and 'inner_blocks' keys, or false on failure.
	 */
	private function get_first_block(): bool|array {
		// Skip processing in admin areas to avoid unnecessary operations.
		if ( is_admin() ) {
			return false;
		}

		global $post;

		// Ensure we have a valid post object.
		if ( ! $post || ! is_a( $post, 'WP_Post' ) ) {
			return false;
		}

		// Retrieve raw post content without filters for accurate block parsing.
		$content = get_the_content( null, false, $post );
		if ( empty( $content ) ) {
			return false;
		}

		// Parse content into blocks.
		$blocks = parse_blocks( $content );
		if ( empty( $blocks ) || empty( $blocks[0]['blockName'] ) ) {
			return false;
		}

		$first_block = $blocks[0];

		return [
			'name'         => $first_block['blockName'],
			'data'         => $first_block['attrs']['data'] ?? [],
			'inner_blocks' => $first_block['innerBlocks'] ?? [],
		];
	}
}
