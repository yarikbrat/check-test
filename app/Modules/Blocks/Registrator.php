<?php

declare( strict_types=1 );

namespace Baseline\Modules\Blocks;

use Baseline\Services\Cache\CacheService;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class BlockRegister
 *
 * Handles the registration of Gutenberg blocks in the WordPress theme
 * Refactored to use dedicated classes for scanning, parsing, and asset registration.
 */
class Registrator {

	/**
	 * Constructor
	 */
	public function __construct() {
		// Register block categories
		add_filter( 'block_categories_all', [ self::class, 'register_block_categories' ] );

		// Register blocks
		add_action( 'init', [ self::class, 'register_blocks' ] );
	}

	/**
	 * Register block categories.
	 *
	 * @param array $categories Array of block categories.
	 *
	 * @return array Modified array of block categories.
	 */
	public static function register_block_categories( array $categories ): array {
		return array_merge(
			$categories,
			[
				[
					'slug'  => 'archives',
					'title' => 'Archives',
				],
				[
					'slug'  => 'singles',
					'title' => 'Singles',
				],
				[
					'slug'  => 'sections',
					'title' => 'Sections',
				],
				[
					'slug'  => 'common',
					'title' => 'Common',
				],
			]
		);
	}

	/**
	 * Registers all Gutenberg blocks from specified directories
	 *
	 * This function iterates through the 'blocks' directory within the build path,
	 * identifies all JSON files which define block types, and registers each block type
	 *
	 * @return void
	 */
	public static function register_blocks(): void {
		// Get the cache key
		$cache_key = 'blocks';

		// Forced scan for development
		$blocks = self::scan_block_files();
/*
		if ( defined( 'ENV' ) && ENV === 'local' ) {
			$blocks = self::scan_block_files();
		} else {
			$blocks = CacheService::remember(
				$cache_key,
				function () {
					return self::scan_block_files();
				},
				DAY_IN_SECONDS
			);
		}
*/
		// Register each block with the correct version
		foreach ( $blocks as $block_data ) {
			register_block_type( $block_data );
		}
	}

	/**
	 * Scans the build directory for block.json files.
	 *
	 * This method recursively searches the BUILD_PATH directory for JSON files that define Gutenberg blocks.
	 *
	 * @return array Array of file paths to block.json files
	 */
	public static function scan_block_files(): array {
		// Ensure the build directory exists and is accessible
		if ( ! defined( 'BUILD_PATH' ) || ! is_dir( BUILD_PATH ) ) {
			return [];
		}

		// Set up recursive directory iterator to scan all subdirectories
		$directory = new RecursiveDirectoryIterator( BUILD_PATH );
		$iterator  = new RecursiveIteratorIterator( $directory );

		$json_files = [];

		// Find all .json files in the directory tree
		foreach ( $iterator as $file ) {
			if ( $file->isFile() && $file->getExtension() === 'json' ) {
				$json_files[] = $file->getPathname();
			}
		}

		return $json_files;
	}
}
