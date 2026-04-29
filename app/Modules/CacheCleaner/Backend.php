<?php

declare( strict_types=1 );

namespace Baseline\Modules\CacheCleaner;

use Baseline\Services\Cache\CacheService;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class Backend.
 *
 * Handles cache operations for the backend of the Baseline WordPress theme.
 * Provides functionality to flush backend cache including object cache and rewrite rules.
 */
class Backend {

	/**
	 * Register hooks for backend cache operations.
	 *
	 * @return void
	 */
	public static function register_hooks(): void {
		// AJAX handler for cache flush.
		add_action( 'wp_ajax_flush_backend_cache', [ self::class, 'flush_backend_cache' ] );
	}

	/**
	 * Flushes the backend cache including object cache and rewrite rules.
	 * Verifies nonce for security before performing the flush operation.
	 *
	 * @return void
	 */
	public static function flush_backend_cache(): void {
		// Verify nonce for security.
		if ( ! check_ajax_referer( 'flush_cache_nonce', '_wpnonce', false ) ) {
			wp_send_json_error( [ 'message' => 'Security check failed. Please try again.' ] );

			return;
		}

		// Check user permissions.
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( [ 'message' => 'You do not have permission to perform this action.' ] );

			return;
		}

		// Clear all object cache.
		CacheService::flush();

		// Flush permalink rewrites to ensure URL structures are updated.
		flush_rewrite_rules();

		// Send success response.
		wp_send_json_success( [ 'message' => 'Backend cache has been flushed successfully.' ] );
	}
}
