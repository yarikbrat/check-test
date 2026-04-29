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

// Allowed blocks
$allowed_blocks = [ 'baseline/testimonials-slide' ];
$template       = [ [ 'baseline/testimonials-slide' ], [ 'baseline/testimonials-slide' ], [ 'baseline/testimonials-slide' ] ];

require 'template.php';
