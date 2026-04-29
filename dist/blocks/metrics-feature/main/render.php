<?php
/**
 * @var array $block The block settings and attributes.
 * @var string $content The block inner HTML.
 * @var bool $is_preview True during backend preview render.
 * @var int $post_id The post ID the block is rendering content against.
 * @var array $context The context provided to the block by the post or its parent block.
 */

use Baseline\Helpers\Core\BlockHelper;

if ( ! defined( 'WPINC' ) ) {
	exit(); // Prevent direct access
}

// Get all the fields for the block
$fields = get_fields() ?: [];

// Allowed blocks
$allowed_blocks = [ 'core/heading', 'core/paragraph', 'core/image', 'baseline/metrics-cards', 'core/spacer', 'baseline/metrics-feature-wrapper' ];

// Template
$template = [
	BlockHelper::template_block('core/spacer', [
		'height'       => '200px',
		'hideOnMobile' => false,
		'mobileHeight' => 70,
	]),

	BlockHelper::template_block( 'baseline/metrics-feature-wrapper' ),

	BlockHelper::template_block('core/spacer', [
		'height'       => '45px',
		'hideOnMobile' => false,
		'mobileHeight' => 69,
	]),

	BlockHelper::template_block( 'baseline/metrics-cards' ),

	BlockHelper::template_block('core/spacer', [
		'height'       => '100px',
		'hideOnMobile' => false,
		'mobileHeight' => 33,
	]),
];

require 'template.php';
