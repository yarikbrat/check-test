<?php
/**
 * @var array $template The template for the left inner blocks.
 */

use Baseline\Helpers\Core\BlockHelper;

if ( ! defined( 'WPINC' ) ) {
	exit(); // Prevent direct access
}
?>

<InnerBlocks allowedBlocks="<?= esc_attr( wp_json_encode( [ 'metrics-feature-lef-part', 'metrics-feature-list' ] ) ); ?>"
	template="<?= esc_attr( wp_json_encode( $template ) ); ?>" class="top-part" />
