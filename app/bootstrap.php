<?php
/**
 * Bootstraps modules based on a configuration file.
 *
 * This function reads the list of module class names from config.php and triggers
 * their registration via the Loadable trait. It relies on Composer's PSR-4 autoloading
 * to load the module files when their classes are referenced.
 */

declare(strict_types=1);

use Baseline\Kernel\Core;
use Baseline\Interfaces\Registrable;
use Baseline\Services\Cache\CacheService;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Bootstraps modules based on a configuration file.
 *
 * @return void
 */
function bootstrap_modules(): void {
	// Load the configuration file containing the list of modules
	$config = require __DIR__ . '/config.php';

	// Initialize CacheService with FileCacheDriver for persistent caching
	CacheService::set_driver( CacheService::create_driver( $config['cache'] ?? 'file' ) );

	// Check if the 'modules' key exists in the config
	if ( ! isset( $config['modules'] ) || ! is_array( $config['modules'] ) ) {
		add_action('admin_notices', function () {
			render_error_notice( 'Error: No valid "modules" array found in config.php' );
		});

		return;
	}
	// Iterate over each module class name specified in the config
	array_walk( $config['modules'], 'register_module' );

	// Initialize the Core class
	Core::get_instance()->init();
}

/**
 * Registers a module class.
 *
 * @param string $class_name The class name to register.
 *
 * @return void
 */
function register_module( string $class_name ): void {
	try {
		if ( class_exists( $class_name ) ) {
			$reflection = new \ReflectionClass( $class_name );

			if ( $reflection->implementsInterface( Registrable::class ) && ! $reflection->isAbstract() ) {
				$class_name::load();
			}
		} else {
			error_log( "Class $class_name does not exist or failed to autoload" );
		}
	} catch ( \ReflectionException $e ) {
		error_log( "Reflection error for class $class_name: " . $e->getMessage() );
	}
}

// Execute the bootstrapping process
try {
	bootstrap_modules();
} catch ( \Exception $e ) {
	error_log( $e->getMessage() );
}
