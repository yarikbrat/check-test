<?php
/**
 * @var array $block The block settings and attributes.
 * @var string $content The block inner HTML.
 * @var bool $is_preview True during backend preview render.
 * @var int $post_id The post ID the block is rendering content against.
 * @var array $context The context provided to the block by the post or its parent block.
 */

use Baseline\Helpers\Core\BlockHelper;
use Baseline\Helpers\Media\ImageHelper;

if ( ! defined( 'WPINC' ) ) {
	exit(); // Prevent direct access
}

// Get all the fields for the block
$fields   = get_fields() ?: [];
$img_html = '';

if ( ! empty( $fields['image'] ) ) {
	$img      = ImageHelper::prepare_image_props( $fields['image'] );
	$img_html = ImageHelper::render_image( $img );
} elseif ( is_admin() ) {
	$img_html = ImageHelper::render_placeholder_image( 120, 60 );
}

// Template
$template = [
	BlockHelper::template_block('core/heading', [
		'level'   => 3,
		'content' => 'Title...',
	]),
	BlockHelper::template_block( 'core/paragraph', [ 'content' => 'Lorem Ipsum is simply dummy text...' ] ),
];

require 'template.php';
