<?php
declare(strict_types=1);

namespace Baseline\Utils;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class ImageUtils
 *
 * Helper class for image processing in a headless WordPress theme.
 * Provides methods for preparing image properties, generating placeholders,
 * fetching image data by ID, and rendering image HTML.
 */
class ImageUtils {

	/**
	 * Get logos for a specific post, falling back to default logos if custom logos are not set.
	 *
	 * @param int $post_id The post ID to fetch logos for.
	 *
	 * @return array Associative array with 'default' and 'sticky' logo configurations.
	 */
	public static function get_logos( int $post_id ): array {
		$fields           = get_fields( $post_id ) ?? [];
		$use_custom_logos = $fields['use_custom_logos'] ?? false;

		if ( ! $use_custom_logos ) {
			return self::get_logos_by_slug( self::get_default_logo_slug() );
		}

		$selected_slug = $fields['logos_group'] ?? '';

		return is_string( $selected_slug ) && $selected_slug !== '' ? self::get_logos_by_slug( $selected_slug ) : [];
	}

	/**
	 * Retrieve logos from options by group slug.
	 *
	 * @param string $slug The slug of the logo group to retrieve.
	 *
	 * @return array Associative array with 'default' and 'sticky' logo configurations.
	 */
	private static function get_logos_by_slug( string $slug ): array {
		$logo_groups = get_field( 'logos', 'option' ) ?? [];

		if ( ! is_array( $logo_groups ) ) {
			return [];
		}

		foreach ( $logo_groups as $group ) {
			if ( ( $group['group_slug'] ?? '' ) === $slug ) {
				return [
					'default' => self::prepare_image_props( $group['default'], [ 'default-logo' ], '310x24' ?? [] ),
					'sticky'  => self::prepare_image_props( $group['sticky'], [ 'sticky-logo' ], '123x16' ?? [] ),
				];
			}
		}

		return [];
	}

	/**
	 * Get the default logo group slug from options.
	 *
	 * @return string The default logo group slug.
	 */
	private static function get_default_logo_slug(): string {
		return get_field( 'default_logos', 'option' ) ?? '';
	}

	/**
	 * Filters and prepares an image properties array for consistent usage across the theme.
	 *
	 * This method takes raw image data  from ACF and transforms it into a standardized array of properties.
	 * It handles missing data by providing fallback values, ensuring safe and predictable output for rendering.
	 *
	 * @param mixed       $image_props The raw image properties array or data to be processed.
	 * @param array|null  $classes Optional array of CSS classes to add to the image during rendering.
	 * @param string|null $size Optional size for the placeholder image in 'WIDTHxHEIGHT'.
	 *
	 * @return array|null The filtered image properties array
	 */
	public static function prepare_image_props( mixed $image_props, ?array $classes = null, ?string $size = null ): ?array {
		$is_placeholder = false;
		$size           = $size ?? '600x400';

		// Check for image source in multiple possible keys and fallback to a placeholder if not found.
		if ( ! empty( $image_props['src'] ) ) {
			$src = $image_props['src'];
		} elseif ( ! empty( $image_props['url'] ) ) {
			$src = $image_props['url'];
		}

		if ( empty( $src ) ) {
			$src            = self::generate_placeholder_image_url( $size );
			$is_placeholder = true;
		}

		return [
			'src'            => esc_url( $src ),
			'width'          => intval( $image_props['width'] ?? 0 ),
			'height'         => intval( $image_props['height'] ?? 0 ),
			'alt'            => esc_attr( $image_props['alt'] ?? '' ),
			'classes'        => is_array( $classes ) ? $classes : [],
			'is_placeholder' => $is_placeholder,
		];
	}

	/**
	 * Generates a URL for a placeholder image to be used when actual image data is unavailable.
	 *
	 * This method creates a URL to an external placeholder image service with the specified dimensions.
	 * It is useful for providing visual feedback in the admin interface when an image is missing or loading.
	 *
	 * @param string $size The size of the placeholder image in 'WIDTHxHEIGHT' format.
	 * @param string $text Optional text to be included in the placeholder image.
	 *
	 * @return string The URL of the placeholder image.
	 */
	public static function generate_placeholder_image_url( string $size, string $text = '' ): string {
		$placeholder_url = 'https://placehold.co/' . $size;

		// Append optional text to the placeholder URL for better context in the image
		if ( ! empty( $text ) ) {
			$placeholder_url .= '?text=' . rawurlencode( $text );
		}

		return $placeholder_url;
	}

	/**
	 * Generates HTML markup for a placeholder image.
	 *
	 * This method creates an `<img>` tag with a placeholder image URL.
	 *
	 * @param string $size The size of the placeholder image in 'WIDTHxHEIGHT' format.
	 * @param string $text Optional text to be included in the placeholder image.
	 *
	 * @return string The HTML markup for the placeholder image.
	 */
	public static function generate_placeholder_image( string $size, string $text = '' ): string {
		return '<picture><img src="' . self::generate_placeholder_image_url( $size, $text ) . '" alt="Placeholder Image (' . $size . ')" /></picture>';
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
		$src = $image_props['src'] ?? '';
		if ( empty( $src ) ) {
			$src = $image_props['url'] ?? '';
		}
		$alt     = $image_props['alt'] ?? '';
		$classes = $image_props['classes'] ?? [];

		// Prepare attributes
		$alt_attr = ! empty( $alt ) ? ' alt="' . esc_attr( $alt ) . '"' : ' alt=""';

		// Prepare class attribute
		$class_attr = '';
		if ( is_array( $classes ) && ! empty( $classes ) ) {
			$sanitized_classes = array_map( 'sanitize_html_class', $classes );
			$class_attr        = ' class="' . esc_attr( implode( ' ', $sanitized_classes ) ) . '"';
		}

		// Build the HTML using a template string approach
		return sprintf( '<img src="%s"%s%s />', esc_url( $src ), $alt_attr, $class_attr );
	}
}
