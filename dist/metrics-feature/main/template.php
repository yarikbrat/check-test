<?php
/**
 * @var array $template The template for the inner blocks.
 * @var array $allowed_blocks The allowed blocks for the inner blocks.
 */

if ( ! defined( 'WPINC' ) ) {
	exit(); // Prevent direct access
}
?>

<section class="metrics-feature">
	<div>
		<InnerBlocks allowedBlocks="<?= esc_attr( wp_json_encode( $allowed_blocks ) ); ?>"
			template="<?= esc_attr( wp_json_encode( $template ) ); ?>" class="inner-wrapper" />

	</div>
</section>
