<?php
/**
 * @var array $fields The ACF fields for the block.
 * @var array $allowed_blocks The allowed blocks for the inner blocks.
 * @var array $template The template for the inner blocks.
 * @var string $background_image The background image for the block.
 */

if ( ! defined( 'WPINC' ) ) {
	exit(); // Prevent direct access
}
?>


<section class="development"<?= esc_html( $background_image ); ?>>
	<div>
		<div class="inner-wrapper">
			<InnerBlocks
					allowedBlocks="<?= esc_attr( wp_json_encode( $allowed_blocks ) ); ?>"
					template="<?= esc_attr( wp_json_encode( $template ) ); ?>"
					class="inner-content"
			/>
		</div>
	</div>
</section>
