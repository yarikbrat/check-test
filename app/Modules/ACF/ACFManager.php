<?php
declare( strict_types=1 );

namespace Baseline\Modules\ACF;

use Baseline\Interfaces\Registrable;
use Baseline\Traits\Loadable;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class ACFManager.
 *
 * Manages Advanced Custom Fields configuration and settings.
 */
class ACFManager implements Registrable {
	use Loadable;

	/**
	 * Register ACF-related functionality.
	 *
	 * @return void
	 */
	public function register(): void {
		// Set ACF JSON save and load paths.
		add_filter( 'acf/settings/save_json', [ $this, 'acf_json_save_path' ] );
		add_filter( 'acf/settings/load_json', [ $this, 'acf_json_load_paths' ] );
	}

	/**
	 * Set the path for saving ACF JSON files.
	 *
	 * @param string $path Current save path.
	 *
	 * @return string Modified save path.
	 */
	public function acf_json_save_path( string $path ): string {
		// Save ACF JSON files to theme's acf-json directory.
		$acf_json_path = get_template_directory() . '/fields-data';

		// Create directory if it doesn't exist.
		if ( ! file_exists( $acf_json_path ) ) {
			wp_mkdir_p( $acf_json_path );
		}

		return $acf_json_path;
	}

	/**
	 * Set the paths for loading ACF JSON files.
	 *
	 * @param array $paths Current load paths.
	 *
	 * @return array Modified load paths.
	 */
	public function acf_json_load_paths( array $paths ): array {
		// Remove original path (optional).
		unset( $paths[0] );

		// Add theme's acf-json directory to load paths.
		$paths[] = get_template_directory() . '/fields-data';

		return $paths;
	}
}
