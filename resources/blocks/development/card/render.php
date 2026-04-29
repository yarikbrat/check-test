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

// Allowed blocks
$allowed_blocks = [
	'core/image',
	'core/heading',
	'core/paragraph',
];

// Template
$template = [
	BlockHelper::template_block('core/heading', [
		'level'   => 4,
		'content' => 'Card 1',
	]),
	BlockHelper::template_block( 'core/paragraph', [ 'content' => 'Lorem Ipsum is simply dummy text...' ] ),
];

require 'template.php';
