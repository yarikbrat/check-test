<?php
declare( strict_types=1 );

namespace Baseline\Helpers\Media;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class BackgroundHelper
 *
 * Helper class for background content processing in a Baseline WordPress theme.
 * This class acts as a coordinator, delegating specific tasks related to background images
 * and videos to specialized utility classes like ImageHelper and VideoHelper.
 */
class BackgroundHelper {

	/**
	 * Generates the HTML for a background image based on provided data.
	 *
	 * This method checks if background data is available and constructs
	 * a CSS style attribute for setting the background image.
	 *
	 * @param array|null $background The background image data, typically from ACF fields.
	 * @return string The HTML attribute string or an empty string if no background is set.
	 */
	public static function get_background_image_html( ?array $background ): string {
		// Check if background data is provided and not empty to avoid errors
		if ( ! empty( $background ) ) {
			// Safely construct and return the style attribute with the image URL
			return ' style="background-image: url(' . $background['src'] . ')"';
		}

		// Return an empty string if no background is provided
		return '';
	}

	/**
	 * Comment
	 *
	 * @param array $fields Fields.
	 *
	 * @return array|null
	 */
	public static function get_background_image_array( array $fields ): ?array {
		if ( ! empty( $fields['background_image'] ) ) {
			return ImageHelper::prepare_image_props( $fields['background_image'] );
		}

		return null;
	}

	/**
	 * Generates HTML markup for background content, either images or video, based on the provided data.
	 *
	 * This method determines the type of background content ('images' or 'video') and delegates
	 * the HTML generation to the appropriate utility class.
	 *
	 * @param array|null $background The background data array containing the type and content details.
	 *
	 * @return string The HTML markup for the background content.
	 */
	public static function get_background_images_or_video_html( ?array $background ): string {
		if ( ! empty( $background['type'] ) && $background['type'] === 'images' ) {
			return self::get_background_images_html( $background );
		} elseif ( ! empty( $background['type'] ) && $background['type'] === 'video' ) {
			return VideoHelper::get_video_html(
				$background['video'],
				[
					'autoplay' => 'true',
					'muted'    => 'true',
					'loop'     => 'true',
				]
			);
		}

		// Fallback to placeholder if no valid background type is provided
		return ImageHelper::generate_placeholder_image( 1920, 800 );
	}

	/**
	 * Processes background fields from ACF or other sources to return structured data for images or video.
	 *
	 * @param array $fields The fields array containing background data from ACF.
	 *
	 * @return array|null Structured array of background data with 'type' and content details or null
	 */
	public static function get_background_images_or_video_array( array $fields ): ?array {
		$background      = null;
		$background_type = ! empty( $fields['background']['background_type'] ) ? esc_html( $fields['background']['background_type'] ) : null;

		if ( $background_type === 'video' && ! empty( $fields['background']['background_video'] ) ) {
			$background = [
				'type'  => 'video',
				'video' => VideoHelper::get_video_array( $fields['background']['background_video'] ),
			];
		} elseif ( $background_type === 'images' && ! empty( $fields['background']['background_images'] ) ) {
			$background         = self::get_background_images_array( $fields['background'] );
			$background['type'] = 'images';
		}

		return $background;
	}

	/**
	 * Processes and organizes background images for responsive display across different breakpoints.
	 *
	 * Delegates the image preparation to ImageHelper for consistent image handling. This method
	 * transforms raw field data from ACF into a structured array organized by breakpoints
	 * (mobile, tablet, desktop) for responsive rendering in the admin interface or frontend previews.
	 *
	 * @param array $fields The fields array containing background_images data from ACF.
	 *
	 * @return array Structured array of background images with breakpoints.
	 */
	public static function get_background_images_array( array $fields ): array {
		// Define breakpoints and their corresponding labels
		$sizes             = [
			320 => 'mobile',
			768 => 'tablet',
			992 => 'desktop',
		];
		$background_images = [
			'images'  => [],
			'default' => null,
		];

		// Early return if no background images
		if ( empty( $fields['background_images'] ) || ! is_array( $fields['background_images'] ) ) {
			return $background_images;
		}

		$group              = $fields['background_images'];
		$largest_breakpoint = 0;
		$largest_image      = null;

		// Process images for each breakpoint
		foreach ( $sizes as $breakpoint => $label ) {
			if ( empty( $group[ $label ] ) || ! is_array( $group[ $label ] ) ) {
				continue;
			}

			$image                         = ImageHelper::prepare_image_props( $group[ $label ] );
			$image['breakpoint']           = $breakpoint;
			$background_images['images'][] = $image;

			// Track largest breakpoint for default image
			if ( $breakpoint > $largest_breakpoint ) {
				$largest_breakpoint = $breakpoint;
				$largest_image      = $image;
			}
		}

		// Set default image to largest breakpoint
		if ( $largest_image ) {
			$background_images['default'] = $largest_image;
		}

		// Sort images by breakpoint in descending order (largest first)
		usort(
			$background_images['images'],
			function ( $a, $b ) {
				return $b['breakpoint'] <=> $a['breakpoint'];
			}
		);

		return $background_images;
	}

	/**
	 * Renders responsive background images as HTML picture element for display in the admin interface.
	 *
	 * Creates a `<picture>` element with appropriate `<source>` elements for different breakpoints
	 * and a fallback `<img>` element.
	 *
	 * @param array  $background_images Structured array from get_background_images_array().
	 * @param string $placeholder_size Placeholder image size in 'WIDTHxHEIGHT' format.
	 *
	 * @return string HTML markup for the picture element representing responsive background images.
	 */
	public static function get_background_images_html( array $background_images, string $placeholder_size = '1920x800' ): string {
		$html = '<picture class="background-images">';

		// Add source elements for each breakpoint
		if ( ! empty( $background_images['images'] ) && is_array( $background_images['images'] ) ) {
			foreach ( $background_images['images'] as $image ) {
				if ( ! isset( $image['src'] ) || ! isset( $image['breakpoint'] ) ) {
					continue;
				}

				$html .= sprintf(
					'<source media="(min-width: %dpx)" srcset="%s">',
					esc_attr( $image['breakpoint'] ),
					esc_url( $image['src'] )
				);
			}
		}

		// Add fallback img element
		if ( ! empty( $background_images['default'] ) && ! empty( $background_images['default']['src'] ) ) {
			$html .= sprintf(
				'<img src="%s" alt="%s" loading="eager">',
				esc_url( $background_images['default']['src'] ),
				esc_attr( $background_images['default']['alt'] ?? '' )
			);
		} else {
			// Use placeholder as last resort
			$html .= sprintf(
				'<img src="%s" alt="" loading="eager">',
				PlaceholderHelper::generate_data_uri( 1920, 800 )
			);
		}

		$html .= '</picture>';

		return $html;
	}
}
