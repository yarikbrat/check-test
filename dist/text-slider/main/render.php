<?php
/**
 * @var array $block The block settings and attributes.
 * @var string $content The block inner HTML.
 * @var bool $is_preview True during backend preview render.
 * @var int $post_id The post ID the block is rendering content against.
 * @var array $context The context provided to the block by the post or its parent block.
 */

if ( ! defined( 'WPINC' ) ) {
	exit();
}

$anchor        = isset( $block['anchor'] ) ? $block['anchor'] : '';
$extra_classes = ! empty( $block['className'] ) ? ' ' . esc_attr( $block['className'] ) : '';
$desktop_slides = max( 1, absint( get_field( 'number_of_slides' ) ?: 4 ) );

$allowed_blocks = [ 'baseline/text-carousel-slide' ];
$template       = [
	[ 'baseline/text-carousel-slide' ],
	[ 'baseline/text-carousel-slide' ],
	[ 'baseline/text-carousel-slide' ],
	[ 'baseline/text-carousel-slide' ],
];

require 'template.php';
