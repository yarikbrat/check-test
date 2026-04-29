<?php
/**
 * @var array $block The block settings and attributes.
 * @var string $content The block inner HTML.
 * @var bool $is_preview True during backend preview render.
 * @var int $post_id The post ID the block is rendering content against.
 * @var array $context The context provided to the block by the post or its parent block.
 */

if ( ! defined( 'WPINC' ) ) {
	exit(); // Prevent direct access
}

// On the frontend render without editor containers
if ( ! is_admin() ) {
	echo '<div class="swiper-slide">' . wp_kses_post( $content ) . '</div>';
	return;
}

// In admin use template.php for InnerBlocks structure
require 'template.php';
