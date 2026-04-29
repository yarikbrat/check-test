<?php
/**
 * @var array $template The template for the inner blocks.
 */

if ( ! defined( 'WPINC' ) ) {
	exit(); // Prevent direct access
}
?>
<InnerBlocks
	allowedBlocks="<?= esc_attr( wp_json_encode( [ 'core/image', 'core/paragraph', 'core/heading', 'core/spacer' ] ) ); ?>"
	template="<?= esc_attr( wp_json_encode( $template ) ); ?>" class="card-item" />
