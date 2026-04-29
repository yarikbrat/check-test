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
	exit();
}

$fields = get_fields() ?: [];

$title    = $fields['title'] ?? 'Welcome to Our Site';
$subtitle = $fields['subtitle'] ?? 'Discover something amazing below';

$image_desktop = ImageHelper::prepare_image_props( $fields['background_image_desktop'] ?? null );
$image_mobile  = ImageHelper::prepare_image_props( $fields['background_image_mobile'] ?? null );

$has_desktop = ! empty( $fields['background_image_desktop'] );
$has_mobile  = ! empty( $fields['background_image_mobile'] );

require 'template.php';
