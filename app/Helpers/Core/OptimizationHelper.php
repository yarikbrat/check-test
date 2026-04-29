<?php
declare( strict_types=1 );

namespace Baseline\Helpers\Core;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class OptimizationHelper.
 *
 * Helper class for page optimization features, such as preloading resources and adding critical CSS.
 */
class OptimizationHelper {

	/**
	 * Array to store critical CSS.
	 *
	 * @var array
	 */
	private static array $critical_css = [];

	/**
	 * Flag to ensure wp_head hook for critical CSS is added only once.
	 *
	 * @var bool
	 */
	private static bool $critical_css_hook_added = false;

	/**
	 * Adds a preload link to the wp_head for a resource with fetchpriority.
	 *
	 * @param string $priority The fetchpriority value (e.g., 'high').
	 * @param string $type The resource type (e.g., 'image').
	 * @param string $href The URL of the resource to preload.
	 *
	 * @return void
	 */
	public static function add_fetchpriority( string $priority, string $type, string $href ): void {
		add_action(
			'wp_head',
			function () use ( $priority, $type, $href ) {
				echo '<link rel="preload" fetchpriority="' . esc_attr( $priority ) . '" as="' . esc_attr( $type ) . '" href="' . esc_url( $href ) . '" type="' . esc_attr( $type ) . '/webp">' . "\n";
			}
		);
	}

	/**
	 * Adds critical CSS to be output in wp_head.
	 *
	 * @param string $css The CSS string to add.
	 *
	 * @return void
	 */
	public static function add_critical_css( string $css ): void {
		self::$critical_css[] = $css;

		if ( ! self::$critical_css_hook_added ) {
			add_action(
				'wp_head',
				function () {
					if ( ! empty( self::$critical_css ) ) {
						echo '<style>' . esc_html( implode( '', self::$critical_css ) ) . '</style>' . "\n";
					}
				},
				10
			);
			self::$critical_css_hook_added = true;
		}
	}
}
