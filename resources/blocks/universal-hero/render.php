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

$eyebrow     = $fields['eyebrow'] ?? '';
$title       = $fields['title'] ?? '';
$subtitle    = $fields['subtitle'] ?? '';
$buttons     = $fields['buttons'] ?? [];
$theme_color = $fields['theme_color'] ?? 'violet';
$show_grid   = $fields['show_grid'] ?? true;
$show_orbs   = $fields['show_orbs'] ?? true;

$right_content_type = $fields['right_content_type'] ?? 'none';
$image              = ImageHelper::prepare_image_props( $fields['image'] ?? null );
$form_shortcode     = $fields['form_shortcode'] ?? '';
$stats              = $fields['stats'] ?? [];

// Classes
$classes = [ 'universal-hero' ];
$classes[] = 'is-theme-' . $theme_color;
if ( $right_content_type !== 'none' ) {
	$classes[] = 'has-right-content';
}
if ( ! empty( $block['className'] ) ) {
	$classes[] = $block['className'];
}

require 'template.php';
