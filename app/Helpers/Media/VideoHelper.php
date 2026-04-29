<?php
declare( strict_types=1 );

namespace Baseline\Helpers\Media;

use Baseline\Helpers\Core\OptimizationHelper;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class VideoHelper
 *
 * Helper class for video processing in a Baseline WordPress theme.
 * Provides methods for preparing video data and generating video HTML markup.
 */
class VideoHelper {

	/**
	 * Processes and organizes video data into a structured array for consistent usage.
	 *
	 * This method takes raw video field data (typically from ACF) and transforms it into
	 * a standardized array. It handles video URLs, mime types, and associated poster images,
	 * ensuring safe and predictable output for rendering in the admin interface.
	 *
	 * @param array|null $fields The fields array containing video and poster.
	 *
	 * @return array Structured array of video and poster
	 */
	public static function get_video_array( ?array $fields ): array {

		$video_url       = $fields['video_file']['url'] ?? $fields['video']['url'] ?? null;
		$video_mime_type = $fields['video_file']['mime_type'] ?? $fields['video']['mime_type'] ?? null;

		$video     = ! empty( $video_url ) ? esc_url( $video_url ) : null;
		$mime_type = ! empty( $video_mime_type ) ? $video_mime_type : null;

		$poster = null;
		// Process poster image using ImageHelper to ensure consistent image data structure.
		if ( $fields['poster'] ) {
			$image_props = ImageHelper::prepare_image_props( $fields['poster'] );
			$poster      = ! empty( $image_props && ! empty( $image_props['src'] ) ) ? esc_url( $image_props['src'] ) : null;
		}

		return [
			'source'    => 'local',
			'video_url' => $video,
			'mime_type' => $mime_type,
			'poster'    => $poster,
		];
	}

	/**
	 * Generates HTML markup for a video element based on provided data.
	 *
	 * This method creates a sanitized <video> tag.
	 *
	 * @param array $data The video data array from get_video_array().
	 * @param array $attributes Optional attributes for the video element.
	 *
	 * @return string The HTML markup for the video element.
	 */
	public static function get_video_html( array $data, array $attributes = [] ): string {

		// Fallback to a placeholder image if video URL is not available.
		$video_url       = $data['video']['url'] ?? $data['video_file']['url'] ?? $data['video_url'] ?? null;
		$video_mime_type = $data['video']['mime_type'] ?? $data['video_file']['mime_type'] ?? $data['mime_type'] ?? null;
		$source          = $data['video']['source'] ?? $data['video_file']['source'] ?? $data['source'] ?? null;
		$poster          = $data['video']['poster'] ?? $data['video_file']['poster'] ?? $data['poster'] ?? null;

		$url = ! empty( $video_url ) ? esc_url( $video_url ) : null;

		if ( empty( $url ) ) {
			return ImageHelper::generate_placeholder_image( 1920, 800, 'Video' );
		}

		$html = '<video';

		if ( ! empty( $attributes ) ) {
			foreach ( $attributes as $key => $value ) {
				$html .= ' ' . esc_attr( $key ) . '="' . esc_attr( $value ) . '"';
			}
		}

		// Add poster image if available for a visual thumbnail before playback
		if ( ! empty( $poster ) ) {
			$html .= ' poster="' . $poster . '"';
		}

		// Add source element only for local videos with a valid URL
		if ( ! empty( $source ) && $source === 'local' ) {
			$html .= ' data-src="' . $url . '"';
		}

		$html .= '>';

		$html .= '</video>';

		return $html;
	}

	/**
	 * Extracts video details from an embed code.
	 *
	 * @param mixed $embed_code The embed code.
	 *
	 * @return array|false An array with video details or false if not found.
	 */
	public static function acf_oembed( mixed $embed_code ): array|false {
		$details = false;

		if ( ! is_string( $embed_code ) ) {
			return false;
		}

		if ( preg_match(
			'/.*?src="https:\/\/www\.youtube(-nocookie)?\.com\/embed\/([^"\?]+).*?".*?>/',
			$embed_code,
			$matches
		) ) {
			if ( isset( $matches[2] ) ) {
				$details = [
					'embed_url' => 'https://www.youtube.com/embed/' . $matches[2],
					'type'      => 'youtube',
				];
			}
		} elseif ( str_contains( $embed_code, 'play.vidyard.com' ) ) {
			$vidyard_data = self::get_vidyard_data( $embed_code );
			if ( $vidyard_data ) {
				$details         = $vidyard_data;
				$details['type'] = 'vidyard';
			}
		} elseif ( preg_match( '/.*?src="https:\/\/player\.vimeo\.com\/video\/([^"\?]+).*?".*?>/', $embed_code, $matches ) ) {
			if ( isset( $matches[1] ) ) {
				$details = [
					'embed_url' => 'https://player.vimeo.com/video/' . $matches[1],
					'type'      => 'vimeo',
				];
			}
		}

		return $details;
	}

	/**
	 * Extracts Vidyard data from an embed code OR a direct URL and returns it as an array.
	 * Returns false if the data cannot be found.
	 *
	 * @param mixed $embed_code The embed code or URL containing the Vidyard data.
	 *
	 * @return array|false
	 */
	public static function get_vidyard_data( mixed $embed_code ): array|false {
		$data       = [];
		$embed_code = trim( $embed_code );

		if ( preg_match( '#play\.vidyard\.com/([a-zA-Z0-9]+)#', $embed_code, $url_matches ) ) {

			$uuid              = $url_matches[1];
			$data['uuid']      = $uuid;
			$data['embed_url'] = 'https://play.vidyard.com/' . $uuid;
			$data['thumb']     = 'https://play.vidyard.com/' . $uuid . '.jpg';

		} else {

			$html_embed = strip_tags( $embed_code, '<img>' );

			if ( $html_embed && preg_match( '/data-uuid="([^"]*)"/', $html_embed, $uuid_matches ) ) {
				$data['uuid']      = $uuid_matches[1];
				$data['embed_url'] = 'https://play.vidyard.com/' . $uuid_matches[1];
			}

			if ( $html_embed && preg_match( '/src="([^"]*)"/', $html_embed, $src_matches ) ) {
				$data['thumb'] = $src_matches[1];
			}
		}

		return ! empty( $data ) ? $data : false;
	}

	/**
	 * Formats the image data into an HTML image or an array, based on the return_array flag.
	 *
	 * @param mixed $image The image data.
	 * @param array $classes Classes to be added to the image.
	 * @param bool  $return_array Whether to return the image data as an array.
	 * @param bool  $skip_paceholder Whether to skip the placeholder image.
	 *
	 * @return string|array
	 */
	public static function acf_image( mixed $image, array $classes = [], bool $return_array = false, bool $skip_paceholder = false ): string|array {

		if ( $skip_paceholder ) {
			$placeholder = '';
		}

		$placeholder = 'https://placehold.co/600x400';

		// check form url of src key
		if ( empty( $image['url'] ) && empty( $image['src'] ) ) {
			$url = $placeholder;
		}

		if ( ! empty( $image['url'] ) ) {
			$url = esc_url( $image['url'] );
		}

		if ( ! empty( $image['src'] ) ) {
			$url = esc_url( $image['src'] );
		}

		$alt          = ! empty( $image['alt'] ) ? esc_attr( $image['alt'] ) : '';
		$width        = ! empty( $image['width'] ) ? (int) $image['width'] : 300;
		$height       = ! empty( $image['height'] ) ? (int) $image['height'] : 300;
		$class_string = esc_attr( trim( implode( ' ', $classes ) ) );

		$image_data = [
			'url'     => $url,
			'src'     => $url,
			'classes' => $class_string,
			'width'   => $width,
			'height'  => $height,
			'alt'     => $alt,
		];

		if ( $return_array ) {
			return $image_data;
		}

		return sprintf(
			'<img src="%s" class="%s" alt="%s">',
			$image_data['url'],
			$image_data['classes'],
			$image_data['alt']
		);
	}
}
