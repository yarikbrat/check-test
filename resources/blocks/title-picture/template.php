<?php
/**
 * @var array $template The template for the inner blocks.
 */

if ( ! defined( 'WPINC' ) ) {
	exit(); // Prevent direct access
}
?>

<section class="title-picture">
	<div class="inner-wrapper">
		<InnerBlocks
			allowedBlocks="<?= esc_attr( wp_json_encode( [ 'core/heading', 'core/paragraph', 'core/image', 'core/spacer' ] ) ); ?>"
			template="<?= esc_attr( wp_json_encode( $template ) ); ?>" class="inner-content" />
	</div>
</section>
