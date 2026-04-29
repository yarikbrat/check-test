<?php
/**
 * Constants file for the Baseline theme.
 *
 * This file defines global constants used throughout the theme.
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit(); // Exit if accessed directly.
}

/**
 * Environment setting.
 */
if ( ! defined( 'ENV' ) ) {
	define( 'ENV', getenv( 'ENV' ) ?: 'local' );
}

/**
 * Absolute path to the app directory.
 */
if ( ! defined( 'APP_DIR' ) ) {
	define( 'APP_DIR', get_template_directory() . '/app/' );
}

/**
 * Absolute path to the build directory.
 */
if ( ! defined( 'BUILD_PATH' ) ) {
	define( 'BUILD_PATH', get_template_directory() . '/dist/' );
}

/**
 * URL to the build directory.
 */
if ( ! defined( 'BUILD_DIR' ) ) {
	define( 'BUILD_DIR', get_template_directory_uri() . '/dist/' );
}

/**
 * Absolute path to the data directory.
 */
if ( ! defined( 'DATA_PATH' ) ) {
	define( 'DATA_PATH', get_template_directory() . '/data/' );
}

/**
 * Frontend URL.
 */
if ( ! defined( 'FRONTEND_URL' ) ) {
	define( 'FRONTEND_URL', home_url() );
}

/**
 * Absolute path to the resources' directory.
 */
if ( ! defined( 'RESOURCES_PATH' ) ) {
	define( 'RESOURCES_PATH', get_template_directory() . '/resources/' );
}
