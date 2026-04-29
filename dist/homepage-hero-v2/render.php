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
$stats    = $fields['stats'] ?? [];

// Helper: Parse *asterisks* to original .accent spans
$formatted_title = preg_replace('/\*(.*?)\*/', '<span class="accent">$1</span>', $title);

require 'template.php';
