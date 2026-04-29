<?php
/**
 * @var array $fields The ACF fields for the block.
 */

if ( ! defined( 'WPINC' ) ) {
	exit(); // Prevent direct access
} ?>
<div class="swiper-slide">
	<?php
	$allowed_blocks_json = wp_json_encode([
		'baseline/testimonial-slide-logo',
		'core/paragraph',
		'baseline/testimonial-slide-author',
	]);
	$template_json       = wp_json_encode([
		[ 'baseline/testimonial-slide-logo' ],
		[
			'core/paragraph',
			[
				'content' =>
					'Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim ad minim veniam quis',
			],
		],
		[ 'baseline/testimonial-slide-author' ],
	]);
	?>
	<InnerBlocks allowedBlocks="<?= esc_attr( $allowed_blocks_json ); ?>" template="<?= esc_attr( $template_json ); ?>" />
</div>
