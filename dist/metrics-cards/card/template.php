<?php
/**
 * @var array $template The template for the inner blocks.
 */

if ( ! defined( 'WPINC' ) ) {
	exit(); // Prevent direct access
}
?>

<InnerBlocks allowedBlocks="<?= esc_attr( wp_json_encode( [ 'core/heading', 'core/paragraph' ] ) ); ?>"
	template="<?= esc_attr( wp_json_encode( $template ) ); ?>" class="metric" />
