<?php

declare( strict_types=1 );

namespace Baseline\Modules\Optimizer\ImageOptimizer;

use WP_Post;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class ImageOptimizer.
 */
class ImageOptimizer {

	/**
	 * Settings instance.
	 *
	 * @var Settings
	 */
	private Settings $settings;

	/**
	 * Image processor instance.
	 *
	 * @var ImageProcessor
	 */
	private ImageProcessor $processor;

	/**
	 * Init the ImageOptimizer module.
	 */
	public function __construct() {
		// Start session early to ensure WebP detection works
		if ( session_status() === PHP_SESSION_NONE ) {
			session_start();
		}

		$this->settings  = new Settings();
		$this->processor = new ImageProcessor( $this->settings );

		add_filter( 'wp_handle_upload', [ $this, 'optimize_uploaded_image' ], 10, 2 );
		add_filter( 'wp_generate_attachment_metadata', [ $this, 'optimize_image_sizes' ], 10, 2 );
		add_action( 'delete_attachment', [ $this, 'delete_webp_files' ], 10, 2 );

		// WebP replacement filters
		add_filter( 'the_content', [ $this, 'replace_images_with_webp' ], 10, 1 );
		add_filter( 'post_thumbnail_html', [ $this, 'replace_images_with_webp' ], 10, 1 );
		add_filter( 'wp_get_attachment_image_src', [ $this, 'replace_attachment_image_src' ], 10, 4 );
		add_filter( 'wp_calculate_image_srcset', [ $this, 'replace_srcset_with_webp' ], 10, 5 );
	}


	/**
	 * Optimize the uploaded image.
	 *
	 * @param array  $upload Upload data.
	 * @param string $context Upload context.
	 *
	 * @return array Modified upload data.
	 */
	public function optimize_uploaded_image( array $upload, string $context ): array {
		if ( isset( $upload['file'] ) && file_exists( $upload['file'] ) ) {
			$this->processor->optimize_image( $upload['file'] );

			// Create WebP version for optimized image
			if ( $this->settings->is_webp_enabled() ) {
				$this->processor->convert_to_webp( $upload['file'] );
			}
		}

		return $upload;
	}

	/**
	 * Optimize generated image sizes.
	 *
	 * @param array $metadata Attachment metadata.
	 * @param int   $attachment_id Attachment ID.
	 *
	 * @return array Modified metadata.
	 */
	public function optimize_image_sizes( array $metadata, int $attachment_id ): array {
		$upload_dir = wp_upload_dir();
		$base_dir   = $upload_dir['basedir'];

		if ( isset( $metadata['sizes'] ) && is_array( $metadata['sizes'] ) ) {
			foreach ( $metadata['sizes'] as $size => $size_data ) {
				if ( isset( $size_data['file'] ) ) {
					$file_path = $base_dir . '/' . dirname( $metadata['file'] ) . '/' . $size_data['file'];
					if ( file_exists( $file_path ) ) {
						$this->processor->optimize_image( $file_path );
						if ( $this->settings->is_webp_enabled() ) {
							$this->processor->convert_to_webp( $file_path );
						}
					}
				}
			}
		}

		// Optimize original if it's an image
		$original_path = $base_dir . '/' . $metadata['file'];
		if ( file_exists( $original_path ) ) {
			$this->processor->optimize_image( $original_path );
			if ( $this->settings->is_webp_enabled() ) {
				$this->processor->convert_to_webp( $original_path );
			}
		}

		return $metadata;
	}


	/**
	 * Replace image URLs in content with WebP versions.
	 *
	 * @param string $content The content.
	 *
	 * @return string Modified content.
	 */
	public function replace_images_with_webp( string $content ): string {
		return $this->processor->replace_images_with_webp( $content );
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
		return $this->processor->replace_attachment_image_src( $image, $attachment_id, $size, $icon );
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
		return $this->processor->replace_srcset_with_webp( $sources, $size_array, $image_src, $image_meta, $attachment_id );
	}

	/**
	 * Delete WebP files when attachment is deleted.
	 *
	 * @param int     $attachment_id Attachment ID.
	 * @param WP_Post $post Post object.
	 */
	public function delete_webp_files( int $attachment_id, WP_Post $post ): void {
		// Only process image attachments
		if ( ! wp_attachment_is_image( $attachment_id ) ) {
			return;
		}

		$metadata = wp_get_attachment_metadata( $attachment_id );
		if ( ! $metadata ) {
			return;
		}

		$upload_dir = wp_upload_dir();
		$base_dir   = $upload_dir['basedir'];

		// Delete WebP for original image
		if ( isset( $metadata['file'] ) ) {
			$original_path = $base_dir . '/' . $metadata['file'];
			$this->processor->delete_webp( $original_path );
		}

		// Delete WebP for all image sizes
		if ( isset( $metadata['sizes'] ) && is_array( $metadata['sizes'] ) ) {
			foreach ( $metadata['sizes'] as $size => $size_data ) {
				if ( isset( $size_data['file'] ) ) {
					$size_path = $base_dir . '/' . dirname( $metadata['file'] ) . '/' . $size_data['file'];
					$this->processor->delete_webp( $size_path );
				}
			}
		}
	}
}
