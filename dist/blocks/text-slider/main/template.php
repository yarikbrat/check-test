<?php
/**
 * @var array $allowed_blocks
 * @var array $template
 * @var string $extra_classes
 * @var string $anchor
 * @var int $desktop_slides
 */

if ( ! defined( 'WPINC' ) ) {
	exit();
}
?>
<section class="text-slider-wrapper<?= $extra_classes ?>"<?= $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '' ?> data-desktop-slides="<?= esc_attr( $desktop_slides ); ?>">
	<div class="text-slider swiper">
		<InnerBlocks
			allowedBlocks="<?= esc_attr( wp_json_encode( $allowed_blocks ) ); ?>"
			template="<?= esc_attr( wp_json_encode( $template ) ); ?>"
			class="swiper-wrapper"
		/>
		<div class="swiper-pagination"></div>
	</div>
</section>
