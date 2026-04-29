<?php

declare( strict_types=1 );

namespace Baseline\Services\Cache\Drivers;

use Baseline\Services\Cache\Interfaces\CacheDriverInterface;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class ObjectCacheDriver
 *
 * WordPress Object Cache driver implementation
 */
class ObjectCacheDriver implements CacheDriverInterface {

	/**
	 * Cache group for our data
	 */
	const CACHE_GROUP = 'baseline_cache';

	/**
	 * Get a value from cache.
	 *
	 * @param string     $key Cache key.
	 * @param mixed|null $fallback Default value if not found.
	 *
	 * @return mixed Cached value or default.
	 */
	public function get( string $key, mixed $fallback = null ): mixed {
		$value = wp_cache_get( $key, self::CACHE_GROUP );

		return $value !== false ? $value : $fallback;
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
		return wp_cache_set( $key, $value, self::CACHE_GROUP, $ttl );
	}

	/**
	 * Delete a value from cache.
	 *
	 * @param string $key Cache key.
	 *
	 * @return bool True on success, false on failure.
	 */
	public function delete( string $key ): bool {
		return wp_cache_delete( $key, self::CACHE_GROUP );
	}

	/**
	 * Check if a cache key exists.
	 *
	 * @param string $key Cache key.
	 *
	 * @return bool True if exists, false otherwise.
	 */
	public function exists( string $key ): bool {
		return wp_cache_get( $key, self::CACHE_GROUP ) !== false;
	}

	/**
	 * Clear all cache entries.
	 *
	 * @return bool True on success, false on failure.
	 */
	public function flush(): bool {
		return wp_cache_flush();
	}
}
