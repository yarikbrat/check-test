<?php

declare( strict_types=1 );

namespace Baseline\Modules\Assets;

use Baseline\Services\Cache\CacheService;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class Enqueue
 *
 * Handles enqueuing of assets (JavaScript and CSS) for different WordPress entrypoints using Vite manifest.
 * Supports caching of manifest data via CacheService.
 */
class Enqueue {

	/**
	 * DM Sans variable font URL used in legacy theme.
	 */
	private const DM_SANS_URL = 'https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,900;1,9..40,400;1,9..40,700&display=swap';

	/**
	 * Init the Enqueue module.
	 */
	public function __construct() {
		if ( ! defined( 'BUILD_PATH' ) || ! defined( 'BUILD_DIR' ) ) {
			render_error_notice( 'One of the required constants (BUILD_PATH, BUILD_DIR) is not defined. Please check your configuration.' );

			return;
		}

		// Keep typography parity with legacy theme by loading DM Sans variable font.
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_google_fonts' ], 0 );
		add_action( 'enqueue_block_assets', [ $this, 'enqueue_google_fonts' ], 0 );

		// Enqueue assets for the frontend
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_frontend_assets' ] );

		// Enqueue assets for the editor iframe
		add_action( 'enqueue_block_assets', [ $this, 'enqueue_editor_iframe_assets' ], 1 );

		// Enqueue third party assets into editor and iframe
		add_action( 'enqueue_block_assets', [ $this, 'enqueue_third_party_assets' ], 1 );

		// Enqueue assets for the admin area
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_assets' ] );

		// Enqueue assets for the editor
		add_action( 'enqueue_block_editor_assets', [ $this, 'enqueue_editor_assets' ] );
	}

	/**
	 * Enqueue Google fonts used by frontend and editor contexts.
	 *
	 * @return void
	 */
	public function enqueue_google_fonts(): void {
		wp_enqueue_style(
			'baseline-dm-sans',
			self::DM_SANS_URL,
			[],
			null
		);
	}

	/**
	 * Enqueue iframe assets.
	 *
	 * @return void
	 */
	public function enqueue_editor_iframe_assets(): void {

		// Enqueue assets for the editor iframe only in the admin area
		$is_editor = apply_filters( 'should_load_block_editor_scripts_and_styles', true );
		if ( is_admin() && ! $is_editor ) {
			$this->enqueue_assets( 'editor-iframe' );
		}
	}

	/**
	 * Because dynamic imports work very badly in an editor iframe,
	 * we put the libraries into a normal bundle file and load it
	 * inside the iframe only in the admin area.
	 *
	 * @return void
	 */
	public function enqueue_third_party_assets(): void {

		// Enqueue third party assets into editor and iframe
		if ( is_admin() ) {
			$this->enqueue_assets( 'third-party' );
		}
	}

	/**
	 * Enqueue assets for the editor.
	 *
	 * @return void
	 */
	public function enqueue_editor_assets(): void {

		$deps = [
			'yoast-seo-block-editor',
			'yoast-seo-post-edit',
			'yoast-seo-admin-global',
			'acf',
			'acf-pro-input',
			'select2',
		];

		$this->enqueue_assets( 'editor', $deps );
	}

	/**
	 * Enqueue assets for the admin area.
	 *
	 * @return void
	 */
	public function enqueue_admin_assets(): void {
		$this->enqueue_assets( 'admin' );
	}

	/**
	 * Enqueue assets for the frontend.
	 *
	 * @return void
	 */
	public function enqueue_frontend_assets(): void {
		$this->enqueue_assets( 'frontend' );
	}

	/**
	 * Enqueue assets by entrypoint.
	 *
	 * This method adds the specified entrypoint's JavaScript and CSS files to the WordPress queue
	 * It checks for the existence of asset metadata and handles errors appropriately.
	 *
	 * @param string $entrypoint The entrypoint to enqueue (e.g., 'editor', 'frontend').
	 * @param array  $js_dependencies Additional dependencies to enqueue javascript.
	 * @param array  $css_dependencies Additional dependencies to enqueue styles.
	 *
	 * @return void
	 */
	private function enqueue_assets( string $entrypoint, array $js_dependencies = [], array $css_dependencies = [] ): void {

		// Check if the asset file exists
		$metadata = $this->get_asset_metadata( BUILD_PATH . $entrypoint . '.asset.php' );

		if ( ! is_array( $metadata ) ) {
			$message     = 'AssetsManager: Metadata not found for entrypoint: ' . esc_html( $entrypoint ) . '.<br>';
			$fix_message = 'Run the following code inside the theme directory:<br><strong>npm i && npm run build</strong>';
			render_error_notice( $message, $fix_message );

			return;
		}

		$metadata['dependencies'] = $metadata['dependencies'] ?? [];

		// Add additional dependencies
		$js_dependencies = array_merge( $metadata['dependencies'], $js_dependencies );

		wp_enqueue_script(
			'baseline-' . $entrypoint,
			BUILD_DIR . $entrypoint . '.js',
			$js_dependencies,
			$metadata['version'],
			[ 'in_footer' => true ]
		);

		wp_enqueue_style(
			'baseline-' . $entrypoint,
			BUILD_DIR . $entrypoint . '.css',
			$css_dependencies,
			$metadata['version']
		);
	}


	/**
	 * Get asset metadata.
	 *
	 * @param string $file The asset file path.
	 *
	 * @return array|false The asset metadata or false if not found.
	 */
	private function get_asset_metadata( string $file ): ?array {

		// Get the cache key
		$cache_key = 'asset_metadata_' . basename( $file );

		// Get the asset file path
		if ( ! file_exists( $file ) ) {
			return null;
		}

		return CacheService::remember(
			$cache_key,
			function () use ( $file ) {

				// Include the asset file to get the metadata
				$asset_data = include $file;

				return [
					'dependencies' => $asset_data['dependencies'],
					'version'      => $asset_data['version'],
				];
			},
			DAY_IN_SECONDS
		);
	}
}
