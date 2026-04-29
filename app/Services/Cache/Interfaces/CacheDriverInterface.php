<?php

declare( strict_types=1 );

namespace Baseline\Services\Cache\Interfaces;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Interface CacheDriverInterface.
 *
 * Contract for cache drivers.
 */
interface CacheDriverInterface {

	/**
	 * Get a value from cache.
	 *
	 * @param string     $key Cache key.
	 * @param mixed|null $fallback Default value if not found.
	 *
	 * @return mixed Cached value or default.
	 */
	public function get( string $key, mixed $fallback = null ): mixed;

	/**
	 * Store a value in cache.
	 *
	 * @param string $key Cache key.
	 * @param mixed  $value Value to cache.
	 * @param int    $ttl Time to live in seconds.
	 *
	 * @return bool True on success, false on failure.
	 */
	public function set( string $key, mixed $value, int $ttl ): bool;

	/**
	 * Delete a value from cache.
	 *
	 * @param string $key Cache key.
	 *
	 * @return bool True on success, false on failure.
	 */
	public function delete( string $key ): bool;

	/**
	 * Check if a cache key exists.
	 *
	 * @param string $key Cache key.
	 *
	 * @return bool True if exists, false otherwise.
	 */
	public function exists( string $key ): bool;

	/**
	 * Clear all cache entries.
	 *
	 * @return bool True on success, false on failure.
	 */
	public function flush(): bool;
}
