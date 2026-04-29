<?php
/**
 * @var array $template The template for the inner blocks.
 */

if ( ! defined( 'WPINC' ) ) {
	exit(); // Prevent direct access
}
?>

<InnerBlocks allowedBlocks="<?= esc_attr( wp_json_encode( [ 'metrics-card' ] ) ); ?>"
	template="<?= esc_attr( wp_json_encode( $template ) ); ?>" class="metrics-cards" />
