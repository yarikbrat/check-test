<?php
declare( strict_types=1 );

namespace Baseline\Helpers\Core;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class BlockHelper.
 *
 * Base helper class for general-purpose functions used across a Baseline WordPress theme.
 */
class BlockHelper {

	/**
	 * Render a placeholder for the admin editor.
	 *
	 * @param string $title The title of the placeholder.
	 * @param string $instructions The instructions for the placeholder.
	 *
	 * @return void
	 */
	public static function admin_placeholder( string $title, string $instructions ): void {

		if ( is_admin() ) {
			echo '<div class="components-placeholder block-editor-media-placeholder is-large">
            <div class="components-placeholder__label">
                ' . esc_html( $title ) . '
            </div>
            <div class="components-placeholder__instructions">' . esc_html( $instructions ) . '</div>
        </div>';
		}
	}

	/**
	 * Helper function to easily create a template block for use in ACF inner blocks templates.
	 *
	 * @param string $name The name of the block.
	 * @param array  $attrs The attributes for the block.
	 * @param array  $inner The inner blocks for the block.
	 *
	 * @return array The template block.
	 */
	public static function template_block( string $name, array $attrs = [], array $inner = [] ): array {
		return [ $name, $attrs, $inner ];
	}
}
