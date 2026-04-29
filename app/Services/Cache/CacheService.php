<?php

declare( strict_types=1 );

namespace Baseline\Services\Cache;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

use Baseline\Services\Cache\Interfaces\CacheDriverInterface;
use Baseline\Services\Cache\Drivers\ObjectCacheDriver;
use Baseline\Services\Cache\Drivers\FileCacheDriver;
use Baseline\Services\Cache\Interfaces\CacheInterface;

/**
 * Class CacheService.
 *
 * A simple cache service for the Baseline WordPress theme using different cache drivers.
 */
class CacheService implements CacheInterface {

	/**
	 * Cache prefix for all cache keys.
	 *
	 * @var string
	 */
	private static string $prefix = 'Baseline_';

	/**
	 * Cache driver instance.
	 *
	 * @var CacheDriverInterface|null
	 */
	private static ?CacheDriverInterface $driver = null;

	/**
	 * Set the cache driver
	 *
	 * @param CacheDriverInterface $driver The cache driver to use.
	 */
	public static function set_driver( CacheDriverInterface $driver ): void {
		self::$driver = $driver;
	}

	/**
	 * Create a cache driver by type.
	 *
	 * @param string $type The driver type ('object', 'file', 'array').
	 * @param array  $config Configuration options for the driver.
	 *
	 * @return CacheDriverInterface The created driver.
	 */
	public static function create_driver( string $type, array $config = [] ): CacheDriverInterface {
		return match ( $type ) {
			'file' => new FileCacheDriver( $config['cache_dir'] ?? '' ),
			default => new ObjectCacheDriver(),
		};
	}

	/**
	 * Get the current cache driver.
	 *
	 * @return CacheDriverInterface The cache driver.
	 */
	private static function get_driver(): CacheDriverInterface {
		if ( self::$driver === null ) {
			self::$driver = new ObjectCacheDriver();
		}

		return self::$driver;
	}

	/**
	 * Get a value from cache by key.
	 *
	 * @param string $key The cache key.
	 *
	 * @return mixed The cached value or false if not found.
	 */
	public static function get( string $key ): mixed {
		$cache_key = self::$prefix . $key;

		return self::get_driver()->get( $cache_key );
	}

	/**
	 * Set a value to cache by key.
	 *
	 * @param string $key The cache key.
	 * @param mixed  $value The value to cache.
	 * @param int    $expire The expiration time in seconds (0 for no expiration).
	 *
	 * @return bool True if the value was set, false otherwise.
	 */
	public static function set( string $key, mixed $value, int $expire = 0 ): bool {
		$cache_key = self::$prefix . $key;

		return self::get_driver()->set( $cache_key, $value, $expire );
	}

	/**
	 * Delete a value from cache by key.
	 *
	 * @param string $key The cache key.
	 *
	 * @return bool True if the value was deleted, false otherwise.
	 */
	public static function delete( string $key ): bool {
		$cache_key = self::$prefix . $key;

		return self::get_driver()->delete( $cache_key );
	}

	/**
	 * Check if a key exists in cache.
	 *
	 * @param string $key The cache key.
	 *
	 * @return bool True if the key exists, false otherwise.
	 */
	public static function exists( string $key ): bool {
		$cache_key = self::$prefix . $key;

		return self::get_driver()->exists( $cache_key );
	}

	/**
	 * Get a value from cache or generate and cache it if not found.
	 *
	 * @param string   $key The cache key.
	 * @param callable $callback The callback to generate the value if not in cache.
	 * @param int      $expire The expiration time in seconds (0 for no expiration).
	 *
	 * @return mixed The cached or generated value.
	 */
	public static function remember( string $key, callable $callback, int $expire = 0 ): mixed {
		$cache_key = self::$prefix . $key;
		$value     = self::get_driver()->get( $cache_key );

		if ( $value === null ) {
			$value = $callback();
			self::get_driver()->set( $cache_key, $value, $expire );
		}

		return $value;
	}

	/**
	 * Flush the entire cache.
	 *
	 * @return bool True if the cache was flushed, false otherwise.
	 */
	public static function flush(): bool {
		return self::get_driver()->flush();
	}
}
