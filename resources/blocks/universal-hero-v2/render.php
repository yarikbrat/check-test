<?php
/**
 * @var array $block The block settings and attributes.
 */

use Baseline\Helpers\Media\ImageHelper;

if ( ! defined( 'WPINC' ) ) {
	exit();
}

$fields = get_fields() ?: [];

// Process title for *asterisks* -> <span class="accent">...</span>
$title = $fields['title'] ?? '';
$title = preg_replace('/\*(.*?)\*/', '<span class="accent">$1</span>', $title);

// Prepare data for template
$data = [
	'eyebrow'            => $fields['eyebrow'] ?? '',
	'eyebrow_dot_color'  => $fields['eyebrow_dot_color'] ?? 'default',
	'title'              => $title,
	'title_size'         => $fields['title_size'] ?? 'default',
	'subtitle'           => $fields['subtitle'] ?? '',
	'buttons'            => $fields['buttons'] ?? [],
	'trust_items'        => $fields['trust_items'] ?? [],
	'theme_color'        => $fields['theme_color'] ?? 'violet',
	'padding_size'       => $fields['padding_size'] ?? 'default',
	'show_grid'          => $fields['show_grid'] ?? true,
	'show_orbs'          => $fields['show_orbs'] ?? true,
	'alignment'          => $fields['alignment'] ?? 'left',
	'right_content_type' => $fields['right_content_type'] ?? 'none',
	'stats_position'     => $fields['stats_position'] ?? 'below',
	'image'              => ImageHelper::prepare_image_props( $fields['image'] ?? null ),
	'form_shortcode'     => $fields['form_shortcode'] ?? '',
	'compliance_cards'   => $fields['compliance_cards'] ?? [],
	'stats'              => $fields['stats'] ?? [],
	'anchor'             => $block['anchor'] ?? '',
	'class_name'         => $block['className'] ?? '',
];

require 'template.php';
