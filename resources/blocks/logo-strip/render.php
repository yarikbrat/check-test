<?php
/**
 * @var array $block The block settings and attributes.
 * @var string $content The block inner HTML.
 * @var bool $is_preview True during backend preview render.
 * @var int $post_id The post ID the block is rendering content against.
 * @var array $context The context provided to the block by the post or its parent block.
 */

use Baseline\Helpers\Media\ImageHelper;

if ( ! defined( 'WPINC' ) ) {
	exit(); // Prevent direct access
}

// Get all the fields for the block
$fields = get_fields() ?: [];
$data   = [];
if ( ! empty( $fields['repeater'] ) && is_array( $fields['repeater'] ) ) {
	foreach ( $fields['repeater'] as $slide ) {
		if ( isset( $slide['image'] ) ) {
			$img    = ImageHelper::prepare_image_props( $slide['image'], [], [ 160, 51 ] );
			$data[] = ImageHelper::render_image( $img );
		}
	}
}

if ( empty( $data ) && is_admin() ) {
	for ( $i = 1; $i <= 4; $i++ ) {
		$data[] = ImageHelper::render_placeholder_image( 160, 51 );
	}
}

require 'template.php';
