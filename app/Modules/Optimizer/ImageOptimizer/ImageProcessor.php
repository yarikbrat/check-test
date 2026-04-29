<?php

declare( strict_types=1 );

namespace Baseline\Modules\Optimizer\ImageOptimizer;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class ImageProcessor.
 *
 * Handles image optimization, WebP conversion, and content replacement.
 */
class ImageProcessor {

	/**
	 * Settings instance.
	 *
	 * @var Settings
	 */
	private Settings $settings;

	/**
	 * Initialize processor with settings.
	 *
	 * @param Settings $settings Settings instance.
	 */
	public function __construct( Settings $settings ) {
		$this->settings = $settings;
	}

	/**
	 * Optimize a single image file.
	 *
	 * @param string $file_path Path to the image file.
	 *
	 * @return void True if optimized, false otherwise.
	 */
	public function optimize_image( string $file_path ): void {
		$image_info = getimagesize( $file_path );

		if ( ! $image_info ) {
			return; // Not an image
		}

		$mime_type = $image_info['mime'];

		match ( $mime_type ) {
			'image/jpeg' => $this->optimize_jpeg( $file_path ),
			'image/png' => $this->optimize_png( $file_path ),
			'image/webp' => $this->optimize_webp( $file_path ),
			default => false,
		};
	}

	/**
	 * Optimize JPEG image.
	 *
	 * @param string $file_path Path to JPEG file.
	 *
	 * @return bool True if optimized.
	 */
	private function optimize_jpeg( string $file_path ): bool {
		if ( ! function_exists( 'imagecreatefromjpeg' ) ) {
			return false;
		}

		$image = imagecreatefromjpeg( $file_path );
		if ( ! $image ) {
			return false;
		}

		imagejpeg( $image, $file_path, $this->settings->get_jpeg_quality() );
		imagedestroy( $image );

		return true;
	}

	/**
	 * Optimize PNG image.
	 *
	 * @param string $file_path Path to PNG file.
	 *
	 * @return bool True if optimized.
	 */
	private function optimize_png( string $file_path ): bool {
		if ( ! function_exists( 'imagecreatefrompng' ) ) {
			return false;
		}

		$image = imagecreatefrompng( $file_path );
		if ( ! $image ) {
			return false;
		}

		imagepng( $image, $file_path, $this->settings->get_png_compression() );
		imagedestroy( $image );

		return true;
	}

	/**
	 * Optimize WebP image.
	 *
	 * @param string $file_path Path to WebP file.
	 *
	 * @return bool True if optimized.
	 */
	private function optimize_webp( string $file_path ): bool {
		if ( ! function_exists( 'imagecreatefromwebp' ) || ! function_exists( 'imagewebp' ) ) {
			return false;
		}

		$image = imagecreatefromwebp( $file_path );
		if ( ! $image ) {
			return false;
		}

		imagewebp( $image, $file_path, $this->settings->get_webp_quality() );
		imagedestroy( $image );

		return true;
	}

	/**
	 * Convert image to WebP format.
	 *
	 * @param string $file_path Path to the source image file.
	 *
	 * @return void True if converted successfully.
	 */
	public function convert_to_webp( string $file_path ): void {
		if ( ! function_exists( 'imagewebp' ) ) {
			return; // WebP not supported
		}

		$image_info = getimagesize( $file_path );
		if ( ! $image_info ) {
			return;
		}

		$mime_type = $image_info['mime'];
		$webp_path = $this->get_webp_path( $file_path );

		// Skip if WebP already exists
		if ( file_exists( $webp_path ) ) {
			return;
		}

		$image = null;
		switch ( $mime_type ) {
			case 'image/jpeg':
				$image = imagecreatefromjpeg( $file_path );
				break;
			case 'image/png':
				$image = imagecreatefrompng( $file_path );
				if ( $image ) {
					// Convert palette images to truecolor for WebP compatibility
					if ( function_exists( 'imagepalettetotruecolor' ) && ! imageistruecolor( $image ) ) {
						imagepalettetotruecolor( $image );
					}

					// Preserve transparency for PNG
					imagealphablending( $image, false );
					imagesavealpha( $image, true );
				}
				break;
			case 'image/webp':
				return;
			default:
				error_log( 'WebP conversion failed: unsupported mime type ' . $mime_type . ' for ' . $file_path );

				return;
		}

		if ( ! $image ) {
			error_log( 'WebP conversion failed: cannot create image resource from ' . $file_path );

			return;
		}

		// Convert to WebP with quality setting and error checking
		$result = imagewebp( $image, $webp_path, $this->settings->get_webp_quality() );
		imagedestroy( $image );

		// Clean up failed or empty files
		if ( ! $result || ( file_exists( $webp_path ) && filesize( $webp_path ) === 0 ) ) {
			if ( file_exists( $webp_path ) ) {
				$size = filesize( $webp_path );
				error_log( 'Removing failed WebP file (size: ' . $size . ' bytes): ' . $webp_path );
				unlink( $webp_path );
			}
		}
	}

	/**
	 * Delete WebP file for a given image path.
	 *
	 * @param string $file_path Original file path.
	 *
	 * @return bool True if deleted successfully.
	 */
	public function delete_webp( string $file_path ): bool {
		$webp_path = $this->get_webp_path( $file_path );

		if ( file_exists( $webp_path ) ) {
			return unlink( $webp_path );
		}

		return false;
	}

	/**
	 * Get WebP file path for a given image path.
	 *
	 * @param string $file_path Original file path.
	 *
	 * @return string WebP file path.
	 */
	private function get_webp_path( string $file_path ): string {
		$path_info = pathinfo( $file_path );

		return $path_info['dirname'] . '/' . $path_info['filename'] . '.webp';
	}

	/**
	 * Get WebP URL for an image URL, with fallback to original.
	 *
	 * @param string $image_url Original image URL.
	 *
	 * @return string WebP URL if exists and browser supports, otherwise original URL.
	 */
	public function get_webp_url( string $image_url ): string {
		if ( ! WebpSupport::browser_supports_webp() ) {
			return $image_url;
		}

		$webp_url  = $this->url_to_webp_url( $image_url );
		$webp_path = $this->url_to_path( $webp_url );

		$exists = file_exists( $webp_path );

		return $exists ? $webp_url : $image_url;
	}

	/**
	 * Convert image URL to WebP URL.
	 *
	 * @param string $url Original URL.
	 *
	 * @return string WebP URL.
	 */
	private function url_to_webp_url( string $url ): string {
		return preg_replace( '/\.(jpe?g|png)$/i', '.webp', $url );
	}

	/**
	 * Convert URL to file path.
	 *
	 * @param string $url URL.
	 *
	 * @return string File path.
	 */
	private function url_to_path( string $url ): string {
		$upload_dir = wp_upload_dir();

		return str_replace( $upload_dir['baseurl'], $upload_dir['basedir'], $url );
	}

	/**
	 * Replace image URLs in content with WebP versions.
	 *
	 * @param string $content The content.
	 *
	 * @return string Modified content.
	 */
	public function replace_images_with_webp( string $content ): string {
		if ( ! $this->settings->is_webp_enabled() || ! WebpSupport::browser_supports_webp() ) {
			return $content;
		}

		return preg_replace_callback(
			'/<img([^>]+)src=["\']([^"\']+\.(jpe?g|png))["\']([^>]*)>/i',
			[ $this, 'replace_img_src_with_webp' ],
			$content
		);
	}

	/**
	 * Callback for replacing image src with WebP.
	 *
	 * @param array $matches Regex matches.
	 *
	 * @return string Replaced image tag.
	 */
	private function replace_img_src_with_webp( array $matches ): string {
		$original_src = $matches[2];
		$webp_src     = $this->get_webp_url( $original_src );

		if ( $webp_src !== $original_src ) {
			return '<img' . $matches[1] . 'src="' . esc_url( $webp_src ) . '"' . $matches[4] . '>';
		}

		return $matches[0];
	}

	/**
	 * Replace attachment image source with WebP.
	 *
	 * @param bool|array   $image Image data array or false.
	 * @param int          $attachment_id Attachment ID.
	 * @param string|int[] $size Size name or array.
	 * @param bool         $icon Whether the image should fall back to a mime type icon.
	 *
	 * @return array|false Modified image data.
	 */
	public function replace_attachment_image_src( bool|array $image, int $attachment_id, array|string $size, bool $icon ): bool|array {
		if ( ! $this->settings->is_webp_enabled() || ! WebpSupport::browser_supports_webp() || ! is_array( $image ) ) {
			return $image;
		}

		$image[0] = $this->get_webp_url( $image[0] );

		return $image;
	}

	/**
	 * Replace srcset URLs with WebP versions.
	 *
	 * @param array  $sources Sources array.
	 * @param array  $size_array Size array.
	 * @param string $image_src Image source.
	 * @param array  $image_meta Image metadata.
	 * @param int    $attachment_id Attachment ID.
	 *
	 * @return array Modified sources.
	 */
	public function replace_srcset_with_webp( array $sources, array $size_array, string $image_src, array $image_meta, int $attachment_id ): array {
		if ( ! $this->settings->is_webp_enabled() || ! WebpSupport::browser_supports_webp() ) {
			return $sources;
		}

		foreach ( $sources as $key => $source ) {
			if ( isset( $source['url'] ) ) {
				$sources[ $key ]['url'] = $this->get_webp_url( $source['url'] );
			}
		}

		return $sources;
	}
}
