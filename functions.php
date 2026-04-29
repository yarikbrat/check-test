<?php

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Check for missing dependencies.
 */
$vendor_exists = file_exists( __DIR__ . '/vendor/autoload.php' );
if ( ! $vendor_exists ) {
	render_error_notice( '"vendor" directory not found.', 'Please run `composer install` in the theme directory.' );

	return;
}

$bootstrap_exists = file_exists( __DIR__ . '/app/bootstrap.php' );
if ( ! $bootstrap_exists ) {
	render_error_notice( 'Cannot find bootstrap.php. Theme might be incomplete or corrupted' );

	return;
}

$constants_exists = file_exists( __DIR__ . '/app/constants.php' );
if ( ! $constants_exists ) {
	render_error_notice( 'Cannot find constants.php. Theme might be incomplete or corrupted' );

	return;
}

/**
 * Load the Baseline theme.
 *
 * This file serves as the entry point for the theme, loading dependencies,
 * bootstrapping modules, and initializing the core system.
 */

require_once __DIR__ . '/app/constants.php';
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/app/bootstrap.php';

use Baseline\Kernel\Core;

/**
 * Theme setup and initialization.
 */
function baseline_theme_setup(): void {

	// Check if Core is available.
	if ( ! class_exists( Core::class ) ) {
		render_error_notice( 'Baseline\Core class is missing. Check Composer autoload configuration.' );
	}
}

add_action( 'after_setup_theme', 'baseline_theme_setup' );

/**
 * Renders an error notice in the WordPress admin interface.
 *
 * @param string $message The primary error message to display.
 * @param string $fix_message Optional. A suggested fix or additional information.
 *
 * @return void
 */
function render_error_notice( string $message, string $fix_message = '' ): void {
	// Start building the notice HTML structure with the main message.
	$notice = '<div class="notice notice-error"><p>' . wp_kses_post( $message ) . '</p>';

	// Conditionally append the fix message if provided.
	if ( ! empty( $fix_message ) ) {
		$notice .= '<p><b>' . wp_kses_post( $fix_message ) . '</b></p>';
	}

	// Close the notice div and output the complete HTML.
	$notice .= '</div>';

	error_log( $message . $fix_message );

	add_action(
		'admin_notices',
		function () use ( $notice ) {
			echo wp_kses_post( $notice );
		}
	);
}
