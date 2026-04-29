<?php
/**
 * @var array $template The template for the inner blocks.
 * @var string $img_html The HTML for the image.
 */

if ( ! defined( 'WPINC' ) ) {
	exit(); // Prevent direct access
}
?>

<div class="feature">
	<?php if ( ! empty( $img_html ) ) { ?>
	<figure>
		<?php //phpcs:ignore
		echo $img_html; ?>
	</figure>
	<?php } ?>
	<InnerBlocks allowedBlocks="<?= esc_attr( wp_json_encode( [ 'core/heading', 'core/paragraph' ] ) ); ?>"
		template="<?= esc_attr( wp_json_encode( $template ) ); ?>" class="wrapp" />
</div>
