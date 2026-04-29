<?php
/**
 * @var array $block The block settings and attributes.
 */

if ( ! defined( 'WPINC' ) ) {
	exit();
}

$fields = get_fields() ?: [];

// Content
$eyebrow  = $fields['eyebrow'] ?? '';
$title    = $fields['title'] ?? '';
$subtitle = $fields['subtitle'] ?? '';
$buttons  = $fields['buttons'] ?? [];

// Media Logic
$media_type = $fields['media_type'] ?? 'none';
$image      = $fields['image'] ?? null;
$form_id    = $fields['form_id'] ?? '';

// Settings
$theme     = $fields['theme'] ?? 'violet';
$show_grid = $fields['show_grid'] ?? true;

// Helper: Parse *asterisks* to gradient spans
$formatted_title = preg_replace('/\*(.*?)\*/', '<span class="text-gradient">$1</span>', esc_html($title));

// Classes
$container_classes = [
    'universal-hero',
    'is-theme-' . $theme,
    $show_grid ? 'has-bg-grid' : '',
    'media-' . $media_type
];

require 'template.php';
