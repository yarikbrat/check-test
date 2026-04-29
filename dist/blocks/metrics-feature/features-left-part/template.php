<?php
/**
 * @var array $template The template for the left inner blocks.
 */

use Baseline\Helpers\Core\BlockHelper;

if ( ! defined( 'WPINC' ) ) {
	exit(); // Prevent direct access
}
?>

<InnerBlocks allowedBlocks="<?= esc_attr( wp_json_encode( [ 'core/heading', 'core/paragraph' ] ) ); ?>"
	template="<?= esc_attr( wp_json_encode( $template ) ); ?>" class="left-part" />
