<?php
/**
 * @var array $block The block settings and attributes.
 * @var string $content The block inner HTML.
 * @var bool $is_preview True during backend preview render.
 */

if ( ! defined( 'WPINC' ) ) {
	exit();
}

if ( ! is_admin() ) {
	echo '<div class="swiper-slide text-slider__slide">' . wp_kses_post( $content ) . '</div>';
	return;
}

require 'template.php';
