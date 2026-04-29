<?php
declare(strict_types=1);

namespace Baseline\Helpers\Media;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class ImageHelper
 *
 * Helper class for image processing in a Baseline WordPress theme.
 * Provides methods for preparing image properties, generating placeholders,
 * fetching image data by ID, and rendering image HTML.
 */
class ImageHelper {

	/**
	 * Filters and prepares an image properties array for consistent usage across the theme.
	 *
	 * This method takes raw image data  from ACF and transforms it into a standardized array of properties.
	 * It handles missing data by providing fallback values, ensuring safe and predictable output for rendering.
	 *
	 * @param mixed      $image_props The raw image properties array or data to be processed.
	 * @param array|null $classes Optional array of CSS classes to add to the image during rendering.
	 * @param array      $placeholder_params Optional parameters for placeholder image generation [width, height, text].
	 *
	 * @return array|null The filtered image properties array
	 */
	public static function prepare_image_props( mixed $image_props, ?array $classes = null, array $placeholder_params = [] ): ?array {
		$is_placeholder = false;

		// Check for image source in multiple possible keys and fallback to a placeholder if not found.
		$src = '';
		if ( ! empty( $image_props['src'] ) ) {
			$src = $image_props['src'];
		}
		if ( ! empty( $image_props['url'] ) ) {
			$src = $image_props['url'];
		}

		$src = esc_url( $src );

		if ( empty( $src ) ) {
			$width          = ! empty( $placeholder_params[0] ) ? (int) $placeholder_params[0] : 500;
			$height         = ! empty( $placeholder_params[1] ) ? (int) $placeholder_params[1] : 500;
			$text           = ! empty( $placeholder_params[2] ) ? esc_html( $placeholder_params[2] ) : '';
			$src            = PlaceholderHelper::generate_data_uri( $width, $height, $text );
			$is_placeholder = true;
		}

		return [
			'src'            => $src,
			'width'          => intval( $image_props['width'] ?? 0 ),
			'height'         => intval( $image_props['height'] ?? 0 ),
			'alt'            => esc_attr( $image_props['alt'] ?? '' ),
			'classes'        => is_array( $classes ) ? $classes : [],
			'is_placeholder' => $is_placeholder,
		];
	}

	/**
	 * Generates HTML markup for a placeholder image.
	 *
	 * This method creates an `<img>` tag with a placeholder image URL.
	 *
	 * @param int    $width Width of the placeholder image.
	 * @param int    $height Height of the placeholder image.
	 * @param string $text Optional text to be included in the placeholder image.
	 *
	 * @return string The HTML markup for the placeholder image.
	 */
	public static function render_placeholder_image( int $width, int $height, string $text = '' ): string {
		return PlaceholderHelper::generate_html( $width, $height, $text );
	}

	/**
	 * Retrieves image data from the WordPress media library by image ID.
	 *
	 * This method fetches metadata for a specific image using WordPress core functions.
	 *
	 * @param int        $image_id The ID of the image in the WordPress media library.
	 * @param array|null $classes Optional array of CSS classes to add to the image during rendering.
	 *
	 * @return array|null Image properties including src, width, height, and alt text
	 */
	public static function get_image_by_id( int $image_id, ?array $classes = null ): ?array {
		$image = wp_get_attachment_image_src( $image_id, 'full' );

		// Check if the image exists
		if ( ! $image ) {
			return null;
		}

		$alt = get_post_meta( $image_id, '_wp_attachment_image_alt', true );

		return [
			'src'            => esc_url( $image[0] ),
			'width'          => intval( $image[1] ),
			'height'         => intval( $image[2] ),
			'alt'            => esc_attr( $alt ),
			'is_placeholder' => false,
			'classes'        => is_array( $classes ) ? $classes : [],
		];
	}

	/**
	 * Generates HTML markup for an image based on provided properties.
	 *
	 * This method creates a sanitized `<img>` tag with attributes derived from the image properties.
	 * It is used for rendering images in the WordPress admin interface, particularly for block previews.
	 *
	 * @param array|null $image_props The image properties array from prepare_image_props().
	 *
	 * @return string|null The HTML markup for the image.
	 */
	public static function render_image( ?array $image_props ): ?string {
		if ( ! $image_props ) {
			return null;
		}

		// Extract properties from the array for building the HTML tag
		$src     = $image_props['src'] ?? '';
		$alt     = $image_props['alt'] ?? '';
		$classes = $image_props['classes'] ?? [];

		// Prepare attributes
		$alt_attr = ! empty( $alt ) ? ' alt="' . esc_attr( $alt ) . '"' : '';

		// Prepare class attribute
		$class_attr = '';
		if ( is_array( $classes ) && ! empty( $classes ) ) {
			$sanitized_classes = array_map( 'sanitize_html_class', $classes );
			$class_attr        = ' class="' . esc_attr( implode( ' ', $sanitized_classes ) ) . '"';
		}

		// Build the HTML using a template string approach
		return sprintf( '<img src="%s"%s%s />', $image_props['is_placeholder'] ? $src : esc_url( $src ), $alt_attr, $class_attr );
	}
}
