<?php

declare( strict_types=1 );

namespace Baseline\Kernel;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class Dependencies.
 *
 * Manages and checks external plugin dependencies required for the theme.
 */
class Dependencies {

	/**
	 * List of required plugins with their details.
	 *
	 * @var array Array of required plugins.
	 */
	private static array $required_plugins = [
		'wordpress-seo' => [
			'name'        => 'Yoast SEO',
			'slug'        => 'wordpress-seo/wp-seo.php',
			'min_version' => '24.9',
			'url'         => 'https://ru.wordpress.org/plugins/wordpress-seo/',
		],
	];

	/**
	 * Minimum required PHP version.
	 *
	 * @var string Minimum required PHP version.
	 */
	private static string $min_php_version = '8.2.0';

	/**
	 * Checks if all required plugins are installed and active.
	 *
	 * @return bool True if all dependencies are met, false otherwise.
	 */
	public static function check(): bool {
		$all_met = true;

		// Check PHP version
		if ( version_compare( PHP_VERSION, self::$min_php_version, '<' ) ) {
			$all_met = false;
			render_error_notice( 'Baseline theme requires PHP version ' . esc_html( self::$min_php_version ) . ' or higher.', 'Current version: ' . esc_html( PHP_VERSION ) );
		}

		foreach ( self::$required_plugins as $plugin ) {
			if ( ! self::is_plugin_active( $plugin['slug'] ) ) {
				$all_met = false;
				render_error_notice(
					esc_html( $plugin['name'] ) . ' is required.',
					'Install it from <a href="' . esc_html( $plugin['url'] ) . '">here</a>. '
				);
			} elseif ( ! self::check_plugin_version( $plugin['slug'], $plugin['min_version'] ) ) {
				$all_met = false;
				render_error_notice( esc_html( $plugin['name'] ) . ' requires version ' . esc_html( $plugin['min_version'] ) . ' or higher.' );
			}
		}

		return $all_met;
	}

	/**
	 * Checks if a plugin is active.
	 *
	 * @param string $plugin_slug The plugin's main file (e.g., 'wp-graphql/wp-graphql.php').
	 *
	 * @return bool True if the plugin is active, false otherwise.
	 */
	private static function is_plugin_active( string $plugin_slug ): bool {

		// Get the list of active plugins as an array
		$active_plugins = (array) get_option( 'active_plugins', [] );

		// Check if the plugin is present in the list of active plugins
		return in_array( $plugin_slug, $active_plugins, true );
	}

	/**
	 * Checks if the plugin version meets the minimum requirement.
	 *
	 * @param string $plugin_slug The plugin's main file.
	 * @param string $min_version Minimum required version.
	 *
	 * @return bool True if the plugin version is greater than or equal to the minimum version, false otherwise.
	 */
	private static function check_plugin_version( string $plugin_slug, string $min_version ): bool {
		if ( ! function_exists( 'get_plugin_data' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$plugin_data     = get_plugin_data( WP_PLUGIN_DIR . '/' . $plugin_slug, false, false );
		$current_version = $plugin_data['Version'] ?? '0.0.0';

		return version_compare( $current_version, $min_version, '>=' );
	}
}
