<?php

declare( strict_types=1 );

namespace Baseline\Modules\Optimizer\ImageOptimizer;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class Settings.
 *
 * Handles image optimizer configuration and admin interface.
 */
class Settings {

	/**
	 * Quality for JPEG compression (0-100).
	 *
	 * @var int
	 */
	private int $jpeg_quality = 85;

	/**
	 * Quality for PNG compression (0-9).
	 *
	 * @var int
	 */
	private int $png_compression = 6;

	/**
	 * Enable WebP conversion.
	 *
	 * @var bool
	 */
	private bool $enable_webp = true;

	/**
	 * WebP quality (0-100).
	 *
	 * @var int
	 */
	private int $webp_quality = 75;

	/**
	 * Initialize settings and admin menu.
	 */
	public function __construct() {
		// Only register admin hooks on admin pages
		if ( is_admin() ) {
			add_action( 'admin_menu', [ $this, 'add_admin_menu' ] );
			add_action( 'admin_init', [ $this, 'register_settings' ] );
		}
	}

	/**
	 * Get JPEG quality setting.
	 *
	 * @return int JPEG quality.
	 */
	public function get_jpeg_quality(): int {
		return (int) get_option( 'baseline_jpeg_quality', $this->jpeg_quality );
	}

	/**
	 * Get PNG compression setting.
	 *
	 * @return int PNG compression level.
	 */
	public function get_png_compression(): int {
		return (int) get_option( 'baseline_png_compression', $this->png_compression );
	}

	/**
	 * Get WebP enabled setting.
	 *
	 * @return bool Whether WebP conversion is enabled.
	 */
	public function is_webp_enabled(): bool {
		return (bool) get_option( 'baseline_enable_webp', $this->enable_webp );
	}

	/**
	 * Get WebP quality setting.
	 *
	 * @return int WebP quality.
	 */
	public function get_webp_quality(): int {
		return (int) get_option( 'baseline_webp_quality', $this->webp_quality );
	}

	/**
	 * Add admin menu item.
	 */
	public function add_admin_menu(): void {
		add_submenu_page(
			'tools.php',
			'Image Optimizer Settings',
			'Image Optimizer',
			'manage_options',
			'mos-image-optimizer',
			[ $this, 'admin_page' ]
		);
	}

	/**
	 * Register settings.
	 */
	public function register_settings(): void {
		register_setting(
			'baseline_image_optimizer',
			'baseline_jpeg_quality',
			[
				'type'              => 'integer',
				'sanitize_callback' => [ $this, 'sanitize_jpeg_quality' ],
				'default'           => 85,
			]
		);
		register_setting(
			'baseline_image_optimizer',
			'baseline_png_compression',
			[
				'type'              => 'integer',
				'sanitize_callback' => [ $this, 'sanitize_png_compression' ],
				'default'           => 6,
			]
		);
		register_setting(
			'baseline_image_optimizer',
			'baseline_enable_webp',
			[
				'type'              => 'boolean',
				'sanitize_callback' => [ $this, 'sanitize_boolean' ],
				'default'           => true,
			]
		);
		register_setting(
			'baseline_image_optimizer',
			'baseline_webp_quality',
			[
				'type'              => 'integer',
				'sanitize_callback' => [ $this, 'sanitize_webp_quality' ],
				'default'           => 75,
			]
		);
	}

	/**
	 * Sanitize JPEG quality value.
	 *
	 * @param mixed $value Input value.
	 *
	 * @return int Sanitized value.
	 */
	public function sanitize_jpeg_quality( mixed $value ): int {
		$quality = (int) $value;

		return max( 0, min( 100, $quality ) );
	}

	/**
	 * Sanitize PNG compression value.
	 *
	 * @param mixed $value Input value.
	 *
	 * @return int Sanitized value.
	 */
	public function sanitize_png_compression( mixed $value ): int {
		$compression = (int) $value;

		return max( 0, min( 9, $compression ) );
	}

	/**
	 * Sanitize WebP quality value.
	 *
	 * @param mixed $value Input value.
	 *
	 * @return int Sanitized value.
	 */
	public function sanitize_webp_quality( mixed $value ): int {
		$quality = (int) $value;

		return max( 0, min( 100, $quality ) );
	}

	/**
	 * Sanitize boolean value.
	 *
	 * @param mixed $value Input value.
	 *
	 * @return bool Sanitized value.
	 */
	public function sanitize_boolean( mixed $value ): bool {

		return (bool) $value;
	}

	/**
	 * Render admin page.
	 */
	public function admin_page(): void {
		?>
		<div class="wrap">
			<h1>Image Optimizer Settings</h1>
			<form method="post" action="options.php">
		<?php
		settings_fields( 'baseline_image_optimizer' );
		do_settings_sections( 'baseline_image_optimizer' );
		?>
				<table class="form-table">
					<tr>
						<th scope="row">
							<label for="baseline_jpeg_quality">JPEG Quality (0-100)</label>
						</th>
						<td>
							<input type="number" id="baseline_jpeg_quality" name="baseline_jpeg_quality"
									value="<?php echo esc_attr( $this->get_jpeg_quality() ); ?>"
									min="0" max="100" class="small-text">
							<p class="description">Quality for JPEG compression. Higher values mean better quality but larger files.</p>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="baseline_png_compression">PNG Compression (0-9)</label>
						</th>
						<td>
							<input type="number" id="baseline_png_compression" name="baseline_png_compression"
									value="<?php echo esc_attr( $this->get_png_compression() ); ?>"
									min="0" max="9" class="small-text">
							<p class="description">Compression level for PNG images. Higher values mean smaller files but slower processing.</p>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="baseline_webp_quality">WebP Quality (0-100)</label>
						</th>
						<td>
							<input type="number" id="baseline_webp_quality" name="baseline_webp_quality"
									value="<?php echo esc_attr( $this->get_webp_quality() ); ?>"
									min="0" max="100" class="small-text">
							<p class="description">Quality for WebP conversion. Higher values mean better quality but larger files.</p>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="baseline_enable_webp">Enable WebP Conversion</label>
						</th>
						<td>
							<input type="checkbox" id="baseline_enable_webp" name="baseline_enable_webp"
									value="1" <?php checked( $this->is_webp_enabled() ); ?>>
							<p class="description">Convert images to WebP format for better compression and browser support.</p>
						</td>
					</tr>
				</table>
		<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
}
