<?php
declare(strict_types=1);

namespace Baseline\Helpers\Media;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class PlaceholderHelper.
 *
 * Helper class for generating placeholder images with text overlay.
 * Supports responsive text scaling for images of any size.
 */
class PlaceholderHelper {

	/**
	 * Default placeholder configuration
	 */
	private const DEFAULT_BG_COLOR        = '#CCCCCC';
	private const DEFAULT_TEXT_COLOR      = '#969696';
	private const DEFAULT_FONT_SIZE_RATIO = 0.8; // Font size as ratio of image width

	/**
	 * Generates a placeholder image with optional text overlay.
	 *
	 * Creates a dynamic placeholder image with specified dimensions.
	 * If text is not provided, displays width x height dimensions.
	 * Text size automatically scales based on image dimensions.
	 *
	 * @param int         $width The width of the placeholder image in pixels.
	 * @param int         $height The height of the placeholder image in pixels.
	 * @param string|null $text Optional text to display on the placeholder.
	 * @param string      $bg_color Background color in hex format (default: #CCCCCC).
	 * @param string      $text_color Text color in hex format (default: #969696).
	 *
	 * @return string|false The image data as a PNG string or false on failure.
	 */
	public static function generate( int $width, int $height, ?string $text = null, string $bg_color = self::DEFAULT_BG_COLOR, string $text_color = self::DEFAULT_TEXT_COLOR ): string|false {
		// Validate dimensions
		if ( $width <= 0 || $height <= 0 ) {
			return false;
		}

		// Create image resource
		$image = imagecreatetruecolor( $width, $height );
		if ( ! $image ) {
			return false;
		}

		// Allocate colors
		$bg_color_rgb   = self::hex_to_rgb( $bg_color );
		$text_color_rgb = self::hex_to_rgb( $text_color );

		$bg_color_allocated   = imagecolorallocate( $image, $bg_color_rgb['r'], $bg_color_rgb['g'], $bg_color_rgb['b'] );
		$text_color_allocated = imagecolorallocate( $image, $text_color_rgb['r'], $text_color_rgb['g'], $text_color_rgb['b'] );

		if ( ! $bg_color_allocated || ! $text_color_allocated ) {
			imagedestroy( $image );

			return false;
		}

		// Fill background
		imagefilledrectangle( $image, 0, 0, $width - 1, $height - 1, $bg_color_allocated );

		// Prepare text to display
		$display_text = ! empty( $text ) ? $text : $width . 'x' . $height;

		// Calculate responsive font size
		$font_size = self::calculate_font_size( $width, $height, $display_text );

		// Draw text centered on the image
		self::draw_centered_text( $image, $display_text, $width, $height, $font_size, $text_color_allocated );

		// Capture image output
		ob_start();
		imagepng( $image );
		$image_data = ob_get_clean();

		// Clean up
		imagedestroy( $image );

		return $image_data;
	}

	/**
	 * Generates a placeholder image and outputs it directly as PNG.
	 *
	 * Sets appropriate headers and outputs the image directly to the browser.
	 * Useful for serving placeholder images via URL endpoints.
	 *
	 * @param int         $width The width of the placeholder image in pixels.
	 * @param int         $height The height of the placeholder image in pixels.
	 * @param string|null $text Optional text to display on the placeholder.
	 * @param string      $bg_color Background color in hex format.
	 * @param string      $text_color Text color in hex format.
	 *
	 * @return void
	 */
	public static function output( int $width, int $height, ?string $text = null, string $bg_color = self::DEFAULT_BG_COLOR, string $text_color = self::DEFAULT_TEXT_COLOR ): void {
		$image_data = self::generate( $width, $height, $text, $bg_color, $text_color );

		if ( ! $image_data ) {
			wp_die( 'Failed to generate placeholder image' );
		}

		// Set headers for PNG image
		header( 'Content-Type: image/png' );
		header( 'Content-Length: ' . strlen( $image_data ) );
		header( 'Cache-Control: public, max-age=31536000' );
		header( 'Expires: ' . gmdate( 'D, d M Y H:i:s T', time() + 31536000 ) );

		echo esc_html( $image_data );
		exit();
	}

	/**
	 * Generates a data URI for a placeholder image.
	 *
	 * Returns a base64-encoded data URI that can be used directly in HTML img src attributes.
	 * Useful for inline placeholder images without requiring separate HTTP requests.
	 *
	 * @param int         $width The width of the placeholder image in pixels.
	 * @param int         $height The height of the placeholder image in pixels.
	 * @param string|null $text Optional text to display on the placeholder.
	 * @param string      $bg_color Background color in hex format.
	 * @param string      $text_color Text color in hex format.
	 *
	 * @return string|false The data URI string or false on failure.
	 */
	public static function generate_data_uri( int $width, int $height, ?string $text = null, string $bg_color = self::DEFAULT_BG_COLOR, string $text_color = self::DEFAULT_TEXT_COLOR ): string|false {
		$image_data = self::generate( $width, $height, $text, $bg_color, $text_color );

		if ( ! $image_data ) {
			return false;
		}

								// phpcs:ignore
								return 'data:image/png;base64,' . base64_encode($image_data);
	}

	/**
	 * Generates an HTML img tag with a placeholder image.
	 *
	 * Creates a complete img element with a data URI placeholder.
	 *
	 * @param int         $width The width of the placeholder image in pixels.
	 * @param int         $height The height of the placeholder image in pixels.
	 * @param string|null $text Optional text to display on the placeholder.
	 * @param array       $attributes Optional HTML attributes for the img tag.
	 * @param string      $bg_color Background color in hex format.
	 * @param string      $text_color Text color in hex format.
	 *
	 * @return string|false The HTML img tag or false on failure.
	 */
	public static function generate_html( int $width, int $height, ?string $text = null, array $attributes = [], string $bg_color = self::DEFAULT_BG_COLOR, string $text_color = self::DEFAULT_TEXT_COLOR ): string|false {
		$data_uri = self::generate_data_uri( $width, $height, $text, $bg_color, $text_color );

		if ( ! $data_uri ) {
			return false;
		}

		// Build attributes string
		$attr_string = '';
		foreach ( $attributes as $key => $value ) {
			$attr_string .= ' ' . esc_attr( $key ) . '="' . esc_attr( $value ) . '"';
		}

		return sprintf( '<img src="%s" alt="Placeholder %dx%d"%s />', $data_uri, $width, $height, $attr_string );
	}

	/**
	 * Calculates responsive font size based on image dimensions and text length.
	 *
	 * Uses a ratio-based approach to ensure text is readable on both small and large images.
	 * Adjusts size based on text length to prevent overflow and ensures text fits within
	 * both width and height constraints.
	 *
	 * @param int    $width Image width in pixels.
	 * @param int    $height Image height in pixels.
	 * @param string $text Text to be displayed.
	 *
	 * @return int Font size in pixels.
	 */
	private static function calculate_font_size( int $width, int $height, string $text ): int {
		// Calculate font size based on width constraint
		$width_based_size = max( 1, (int) ( $width * self::DEFAULT_FONT_SIZE_RATIO ) );

		// Calculate font size based on height constraint (more conservative for short images)
		// For typical text, height should be about 1.5x the font size
		$height_based_size = max( 1, (int) ( $height / 1.5 ) );

		// Use the smaller of the two constraints to ensure text fits
		$base_size = min( $width_based_size, $height_based_size );

		// Adjust for text length to prevent horizontal overflow
		$text_length = strlen( $text );
		if ( $text_length > 15 ) {
			$base_size = (int) ( $base_size * 0.7 );
		} elseif ( $text_length > 25 ) {
			$base_size = (int) ( $base_size * 0.5 );
		}

		// Additional adjustment for very short images (height less than 60% of width)
		if ( $height < $width * 0.6 ) {
			$base_size = (int) ( $base_size * 0.8 );
		}

		// Clamp font size between 8 and 72 pixels
		return max( 8, min( 72, $base_size ) );
	}

	/**
	 * Draws centered text on an image using Roboto TrueType font.
	 *
	 * Uses Roboto font for consistent, modern typography. Automatically scales
	 * text based on image dimensions and falls back to built-in font if unavailable.
	 *
	 * @param resource $image GD image resource.
	 * @param string   $text Text to draw.
	 * @param int      $width Image width.
	 * @param int      $height Image height.
	 * @param int      $font_size Desired font size in pixels.
	 * @param int      $color Allocated color resource.
	 *
	 * @return void
	 */
	private static function draw_centered_text( $image, string $text, int $width, int $height, int $font_size, int $color ): void {
		// Path to Roboto font
		$font_path = RESOURCES_PATH . 'fonts/Roboto/Roboto-Regular.ttf';

		// Try to use Roboto TrueType font
		if ( file_exists( $font_path ) ) {
			$bbox = imageftbbox( $font_size, 0, $font_path, $text );

			if ( $bbox !== false ) {
				// Calculate text dimensions from bounding box
				$text_width  = $bbox[2] - $bbox[0];
				$text_height = $bbox[1] - $bbox[7];

				$x = (int) ( ( $width - $text_width ) / 2 );
				$y = (int) ( ( $height - $text_height ) / 2 + $text_height );

				imagefttext( $image, $font_size, 0, $x, $y, $color, $font_path, $text );

				return;
			}
		}

		// Fallback to built-in font if Roboto is not available
		$gd_font = 2;
		if ( $font_size > 40 ) {
			$gd_font = 5;
		} elseif ( $font_size > 20 ) {
			$gd_font = 4;
		} elseif ( $font_size > 12 ) {
			$gd_font = 3;
		}

		$text_width  = imagefontwidth( $gd_font ) * strlen( $text );
		$text_height = imagefontheight( $gd_font );

		$x = (int) ( ( $width - $text_width ) / 2 );
		$y = (int) ( ( $height - $text_height ) / 2 );

		imagestring( $image, $gd_font, $x, $y, $text, $color );
	}

	/**
	 * Converts a hex color to RGB array.
	 *
	 * @param string $hex Hex color code (e.g., '#CCCCCC' or 'CCCCCC').
	 *
	 * @return array Array with 'r', 'g', 'b' keys containing RGB values (0-255).
	 */
	private static function hex_to_rgb( string $hex ): array {
		$hex = ltrim( $hex, '#' );

		if ( strlen( $hex ) === 6 ) {
			$r = hexdec( substr( $hex, 0, 2 ) );
			$g = hexdec( substr( $hex, 2, 2 ) );
			$b = hexdec( substr( $hex, 4, 2 ) );
		} else {
			// Default to gray if invalid hex
			$r = 204;
			$g = 204;
			$b = 204;
		}

		return [
			'r' => $r,
			'g' => $g,
			'b' => $b,
		];
	}
}
