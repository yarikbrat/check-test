<?php

declare( strict_types=1 );

namespace Baseline\Services\Cache\Drivers;

use Baseline\Services\Cache\Interfaces\CacheDriverInterface;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class FileCacheDriver
 *
 * File-based cache driver implementation
 */
class FileCacheDriver implements CacheDriverInterface {

	/**
	 * Cache directory path.
	 *
	 * @var string
	 */
	private string $cache_dir;

	/**
	 * Constructor.
	 *
	 * @param string $cache_dir Cache directory path.
	 */
	public function __construct( string $cache_dir = '' ) {

		$this->cache_dir = $cache_dir ?: WP_CONTENT_DIR . '/cache/baseline';

		if ( ! is_dir( $this->cache_dir ) ) {
			wp_mkdir_p( $this->cache_dir );
		}
	}

	/**
	 * Get a value from cache.
	 *
	 * @param string     $key Cache key.
	 * @param mixed|null $fallback Default value if not found.
	 *
	 * @return mixed Cached value or default.
	 */
	public function get( string $key, mixed $fallback = null ): mixed {
		$file = $this->get_file_path( $key );

		if ( ! file_exists( $file ) ) {
			return $fallback;
		}

		$data = @unserialize( file_get_contents( $file ) ); // phpcs:ignore

		if ( ! is_array( $data ) || ! isset( $data['value'], $data['expires'] ) ) {
			return $fallback;
		}

		if ( $data['expires'] > 0 && time() > $data['expires'] ) {
			$this->delete( $key );

			return $fallback;
		}

		return $data['value'];
	}

	/**
	 * Store a value in cache.
	 *
	 * @param string $key Cache key.
	 * @param mixed  $value Value to cache.
	 * @param int    $ttl Time to live in seconds.
	 *
	 * @return bool True on success, false on failure.
	 */
	public function set( string $key, mixed $value, int $ttl ): bool {
		$file = $this->get_file_path( $key );
		$data = [
			'value'   => $value,
			'expires' => $ttl > 0 ? time() + $ttl : 0,
		];

		return (bool) file_put_contents( $file, serialize( $data ) ); // phpcs:ignore
	}

	/**
	 * Delete a value from cache.
	 *
	 * @param string $key Cache key.
	 *
	 * @return bool True on success, false on failure.
	 */
	public function delete( string $key ): bool {
		$file = $this->get_file_path( $key );

		if ( file_exists( $file ) ) {
			return unlink( $file );
		}

		return false;
	}

	/**
	 * Check if a cache key exists.
	 *
	 * @param string $key Cache key.
	 *
	 * @return bool True if exists, false otherwise.
	 */
	public function exists( string $key ): bool {
		$file = $this->get_file_path( $key );

		if ( ! file_exists( $file ) ) {
			return false;
		}

		$data = @unserialize( file_get_contents( $file ) ); // phpcs:ignore

		if ( ! is_array( $data ) || ! isset( $data['expires'] ) ) {
			return false;
		}

		if ( $data['expires'] > 0 && time() > $data['expires'] ) {
			$this->delete( $key );

			return false;
		}

		return true;
	}

	/**
	 * Clear all cache entries.
	 *
	 * @return bool True on success, false on failure.
	 */
	public function flush(): bool {
		$files = glob( $this->cache_dir . '/*.cache' );

		if ( ! $files ) {
			return true;
		}

		$success = true;
		foreach ( $files as $file ) {
			if ( ! unlink( $file ) ) {
				$success = false;
			}
		}

		return $success;
	}

	/**
	 * Get file path for cache key.
	 *
	 * @param string $key Cache key.
	 *
	 * @return string File path.
	 */
	private function get_file_path( string $key ): string {
		return $this->cache_dir . '/' . md5( $key ) . '.cache';
	}
}
