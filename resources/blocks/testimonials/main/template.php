<?php
/**
 * @var array $fields The ACF fields for the block.
 * @var array $allowed_blocks The allowed blocks for the inner blocks.
 * @var array $template The template for the inner blocks.
 * @var string $background_image The background image for the block.
 */

if ( ! defined( 'WPINC' ) ) {
	exit(); // Prevent direct access
} ?>

<section class="testimonials">
	<div>
		<div class="inner-wrapper">
			<div class="testimonials-slider swiper">

				<InnerBlocks allowedBlocks="<?= esc_attr( wp_json_encode( $allowed_blocks ?? [] ) ); ?>"
					template="<?= esc_attr( wp_json_encode( $template ?? [] ) ); ?>" class="swiper-wrapper" />

			</div>
			<div class="testimonials-slider-nav">
				<div class="testimonials-slider-button-prev">
					<svg width="41" height="41" viewBox="0 0 41 41" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M16.7036 12.1482L25.2937 20.7382L16.7036 29.3283" stroke="#3A86FF" stroke-width="2" />
						<circle cx="20.5" cy="20.5" r="19.5" stroke="#3A86FF" stroke-width="2" />
					</svg>
				</div>
				<div class="testimonials-slider-button-next">
					<svg width="41" height="41" viewBox="0 0 41 41" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M16.7036 12.1482L25.2937 20.7382L16.7036 29.3283" stroke="#3A86FF" stroke-width="2" />
						<circle cx="20.5" cy="20.5" r="19.5" stroke="#3A86FF" stroke-width="2" />
					</svg>
				</div>
			</div>
		</div>
	</div>
</section>
