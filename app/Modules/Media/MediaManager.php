<?php
declare( strict_types=1 );

namespace Baseline\Modules\Media;

use Baseline\Interfaces\Registrable;
use Baseline\Traits\Loadable;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class MediaManager.
 *
 * Manages media-related functionality, including file uploads and handling.
 */
class MediaManager implements Registrable {
	use Loadable;

	/**
	 * Register the media manager hooks.
	 *
	 * @return void
	 */
	public function register(): void {

		// Allow SVG uploads.
		add_filter( 'upload_mimes', [ $this, 'allow_svg_uploads' ] );

		// Theme-specific setup and initialization.
		add_theme_support( 'post-thumbnails' );

		// Add SVG security checks.
		add_filter( 'wp_handle_upload_prefilter', [ $this, 'sanitize_svg_uploads' ] );

		// Change upload size limit.
		add_filter(
			'upload_size_limit',
			fn() => 100 * 1024 * 1024 // 100MB.
		);
	}

	/**
	 * Allow SVG uploads by adding SVG to the list of allowed mime types.
	 *
	 * @param array $mimes Array of allowed mime types.
	 *
	 * @return array Modified array of mime types.
	 */
	public function allow_svg_uploads( array $mimes ): array {
		$mimes['svg'] = 'image/svg+xml';

		return $mimes;
	}

	/**
	 * Sanitize SVG uploads to prevent XSS attacks.
	 *
	 * This method checks if the uploaded file is an SVG and sanitizes it
	 * by removing potentially harmful content like scripts, event handlers,
	 * and external references.
	 *
	 * @param array $file The file being uploaded.
	 *
	 * @return array The file array, possibly with an error message.
	 */
	public function sanitize_svg_uploads( array $file ): array {
		// Only process SVG files.
		if ( $file['type'] !== 'image/svg+xml' ) {
			return $file;
		}

		// Check if file exists.
		if ( ! file_exists( $file['tmp_name'] ) ) {
			$file['error'] = 'SVG file does not exist';

			return $file;
		}

		// Read the SVG file content.
		$svg_content = file_get_contents( $file['tmp_name'] );
		if ( $svg_content === false ) {
			$file['error'] = 'Could not read SVG file';

			return $file;
		}

		// Check for potentially harmful content.
		$harmful_patterns = [
			// Scripts.
			'/<script[\s\S]*?>[\s\S]*?<\/script>/i',
			// JavaScript event handlers.
			'/on\w+="[^"]*"/i',
			'/on\w+=\'[^\']*\'/i',
			// External references.
			'/<use[^>]*xlink:href=["\'](https?:|javascript:)[^"\']*["\'][^>]*>/i',
			// Data URIs.
			'/data:[^;]*;base64/i',
			// iframes.
			'/<iframe[\s\S]*?>[\s\S]*?<\/iframe>/i',
			// Objects.
			'/<object[\s\S]*?>[\s\S]*?<\/object>/i',
			// Embeds.
			'/<embed[\s\S]*?>[\s\S]*?<\/embed>/i',
			// JavaScript URLs.
			'/javascript:/i',
			// Eval.
			'/eval\(/i',
		];

		foreach ( $harmful_patterns as $pattern ) {
			if ( preg_match( $pattern, $svg_content ) ) {
				$file['error'] = 'SVG file contains potentially harmful content';

				return $file;
			}
		}

		// Basic structure validation.
		if ( ! preg_match( '/<svg[\s\S]*?>/i', $svg_content ) ) {
			$file['error'] = 'Invalid SVG file structure';

			return $file;
		}

		// Sanitize the SVG content (remove any potentially harmful elements).
		$sanitized_content = preg_replace(
			[
				'/<script[\s\S]*?>[\s\S]*?<\/script>/i',
				'/on\w+="[^"]*"/i',
				'/on\w+=\'[^\']*\'/i',
				'/<iframe[\s\S]*?>[\s\S]*?<\/iframe>/i',
				'/<object[\s\S]*?>[\s\S]*?<\/object>/i',
				'/<embed[\s\S]*?>[\s\S]*?<\/embed>/i',
			],
			'',
			$svg_content
		);

		// Write the sanitized content back to the file.
		if ( file_put_contents( $file['tmp_name'], $sanitized_content ) === false ) {
			$file['error'] = 'Could not write sanitized SVG file';

			return $file;
		}

		return $file;
	}
}
