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

// Template
$template = [
	BlockHelper::template_block('core/spacer', [
		'height'       => '200px',
		'hideOnMobile' => false,
		'mobileHeight' => 65,
	]),

	BlockHelper::template_block('core/heading', [
		'level'   => 2,
		'content' => 'Lorem Ipsum',
	]),

	BlockHelper::template_block('core/paragraph', [
		'content' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.',
	]),

	BlockHelper::template_block('core/spacer', [
		'height'       => '100px',
		'hideOnMobile' => false,
		'mobileHeight' => 59,
	]),
];

require 'template.php';
