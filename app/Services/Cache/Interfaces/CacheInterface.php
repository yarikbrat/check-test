<?php

declare( strict_types=1 );

namespace Baseline\Services\Cache\Interfaces;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Interface CacheInterface.
 *
 * Contract for cache services.
 */
interface CacheInterface {
	/**
	 * Get a value from cache by key.
	 *
	 * @param string $key The cache key.
	 * @return mixed The cached value or null if not found.
	 */
	public static function get( string $key ): mixed;

	/**
	 * Set a value to cache by key.
	 *
	 * @param string $key The cache key.
	 * @param mixed  $value The value to cache.
	 * @param int    $expire The expiration time in seconds (0 for no expiration).
	 * @return bool True if the value was set, false otherwise.
	 */
	public static function set( string $key, mixed $value, int $expire = 0 ): bool;

	/**
	 * Delete a value from cache by key.
	 *
	 * @param string $key The cache key.
	 * @return bool True if the value was deleted, false otherwise.
	 */
	public static function delete( string $key ): bool;

	/**
	 * Check if a key exists in cache.
	 *
	 * @param string $key The cache key.
	 * @return bool True if the key exists, false otherwise.
	 */
	public static function exists( string $key ): bool;

	/**
	 * Get a value from cache or generate and cache it if not found.
	 *
	 * @param string   $key The cache key.
	 * @param callable $callback The callback to generate the value if not in cache.
	 * @param int      $expire The expiration time in seconds (0 for no expiration).
	 * @return mixed The cached or generated value.
	 */
	public static function remember( string $key, callable $callback, int $expire = 0 ): mixed;

	/**
	 * Flush the entire cache.
	 *
	 * @return bool True if the cache was flushed, false otherwise.
	 */
	public static function flush(): bool;
}
