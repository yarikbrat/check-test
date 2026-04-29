<?php
if ( ! defined( 'WPINC' ) ) {
	exit();
}

$template_json = wp_json_encode( [
	[
		'core/image',
		[
			'align'    => 'center',
			'sizeSlug' => 'full',
			'style'    => [
				'spacing' => [
					'margin' => [ 'top' => '0px', 'bottom' => '16px' ],
				],
			],
			'width'    => '50px',
		],
	],
	[
		'core/paragraph',
		[
			'align'   => 'center',
			'content' => '<strong>Lorem ipsum dolor</strong>',
		],
	],
] );
?>
<div class="text-slider__slide">
	<InnerBlocks template="<?= esc_attr( $template_json ); ?>" />
</div>
