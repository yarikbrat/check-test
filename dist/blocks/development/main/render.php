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
$allowed_blocks = [ 'core/heading', 'core/paragraph', 'baseline/development-code', 'baseline/development-cards-wrapper', 'baseline/development-card', 'core/spacer' ];

// Template
$template = [
	BlockHelper::template_block('core/spacer', [
		'height'       => '200px',
		'hideOnMobile' => false,
		'mobileHeight' => 70,
	]),

	BlockHelper::template_block('core/heading', [
		'level'   => 3,
		'content' => 'Lorem Ipsum',
	]),

	BlockHelper::template_block('core/paragraph', [
		'content' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.',
	]),

	BlockHelper::template_block( 'baseline/development-code' ),

	BlockHelper::template_block('core/spacer', [
		'height'       => '54px',
		'hideOnMobile' => false,
		'mobileHeight' => 10,
	]),

	BlockHelper::template_block( 'baseline/development-cards-wrapper' ),

	BlockHelper::template_block('core/spacer', [
		'height'       => '200px',
		'hideOnMobile' => false,
		'mobileHeight' => 82,
	]),
];

$background_image = '';
if ( ! empty( $fields['background_image'] ) ) {
	$background_image = ' style="background-image: url(' . esc_url( $fields['background_image'] ) . ')"';
}

require 'template.php';
