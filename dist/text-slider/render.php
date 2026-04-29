<?php
if ( ! defined( 'WPINC' ) ) {
	exit();
}

$anchor         = $block['anchor'] ?? '';
$extra_classes  = ! empty( $block['className'] ) ? ' ' . esc_attr( $block['className'] ) : '';
$desktop_slides = max( 1, absint( get_field( 'number_of_slides' ) ?: 4 ) );

// On frontend render $content directly — no extra InnerBlocks wrapper div
if ( ! is_admin() ) {
	?>
	<section class="text-slider-wrapper<?= $extra_classes ?>"<?= $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '' ?> data-desktop-slides="<?= esc_attr( $desktop_slides ); ?>">
		<div class="text-slider swiper">
			<?= $content ?>
			<div class="swiper-pagination"></div>
		</div>
	</section>
	<?php
	return;
}

$allowed_blocks = [ 'baseline/text-slider-slide' ];
$template       = [
	[ 'baseline/text-slider-slide' ],
	[ 'baseline/text-slider-slide' ],
	[ 'baseline/text-slider-slide' ],
	[ 'baseline/text-slider-slide' ],
];

require 'template.php';
