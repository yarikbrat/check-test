<?php
declare( strict_types=1 );

namespace Baseline\Helpers\Core;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

use Baseline\Services\Cache\CacheService;
use Baseline\Services\Language\LanguageService;
use WP_Block_Type_Registry;

/**
 * Class CommonHelper.
 *
 * Base helper class for general-purpose functions used across a Baseline WordPress theme.
 */
class CommonHelper {

	/**
	 * Converts a snake_case string to camelCase.
	 *
	 * @param string $str The snake_case string to convert.
	 *
	 * @return string The camelCase string.
	 */
	public static function snake_to_camel( string $str ): string {

		// Convert the string to lowercase
		$str = strtolower( $str );

		// Replace spaces with underscores
		$str = str_replace( ' ', '_', $str );

		// Split the string into parts
		$parts = explode( '_', $str );

		// Initialize the camelCased string
		$camel_cased = strtolower( array_shift( $parts ) );

		// Iterate over the parts and uppercase the first letter of each part
		foreach ( $parts as $part ) {
			$camel_cased .= ucfirst( $part );
		}

		// Return the camelCased string
		return $camel_cased;
	}

	/**
	 * Replaces domain and parts of the URL to match the FRONTEND_URL.
	 *
	 * @param string $url The URL to replace.
	 *
	 * @return string The modified URL.
	 */
	public static function filter_frontend_url( string $url ): string {
		if ( defined( 'FRONTEND_URL' ) ) {
			$site_domain     = parse_url( get_site_url(), PHP_URL_HOST );
			$frontend_domain = parse_url( FRONTEND_URL, PHP_URL_HOST );

			$url = str_replace( $site_domain, $frontend_domain, $url );
		}

		// Replace blog taxonomies
		$url = str_replace( '/blog_author', '/blog/author', $url );
		$url = str_replace( '/blog_category/', '/blog?category=', $url );
		$url = str_replace( '/announcement_type/', '/press-releases?category=', $url );

		return $url;
	}

	/**
	 * Format a timestamp into a human-readable date string.
	 *
	 * @param string $timestamp The timestamp to format.
	 *
	 * @return string The formatted date.
	 */
	public static function format_date( string $timestamp = '' ): string {

		$language_service = new LanguageService();
		$language         = $language_service->get_current_language();

		if ( in_array( $language, [ 'zh', 'ja', 'tw' ], true ) ) {
			return date_i18n( 'Y 年 m 月 j 日', strtotime( $timestamp ) );
		}

		$t      = $timestamp ? strtotime( $timestamp ) : time();
		$day    = (int) gmdate( 'j', $t );
		$suffix = match ( $day ) {
			1, 21, 31 => 'st',
			2, 22 => 'nd',
			3, 23 => 'rd',
			default => 'th',
		};

		return date_i18n( 'F j', $t ) . $suffix . date_i18n( ', Y', $t );
	}

	/**
	 * Retrieves the correct link for a post, considering custom fields for redirection.
	 * If the resource has 'disable_inner_page' set and a 'redirect_to' URL specified, it uses that URL.
	 * Otherwise, it returns the default permalink for the post.
	 *
	 * @param int $post_id The ID of the resource post.
	 *
	 * @return string The resource link, either the custom redirect URL or the default permalink.
	 */
	public static function get_real_post_link( int $post_id ): string {
		$link   = get_the_permalink( $post_id );
		$fields = get_fields( $post_id );
		if ( ! empty( $fields['disable_inner_page'] ) && ! empty( $fields['redirect_to'] ) ) {
			$link = $fields['redirect_to'];

			if ( ! str_contains( $link, 'http' ) || ! str_contains( $link, 'https' ) || ! defined( 'FRONTEND_URL' ) ) {
				$link = FRONTEND_URL . $link;
			}
		}

		return $link;
	}

	/**
	 * Escapes HTML tags from a string.
	 *
	 * @param string $str The string to escape.
	 * @param array  $allowed_tags The allowed tags.
	 *
	 * @return string The escaped string.
	 */
	public static function esc_html( string $str, array $allowed_tags = [] ): string {
		$str = str_replace( "\r", '', $str );
		$str = str_replace( "\n", '', $str );

		$allowed_html = [];

		// Temporary fix
		if ( empty( $allowed_tags ) ) {
			$allowed_html = [
				'span' => [
					'style' => [],
				],
				'u'    => [],
				'br'   => [],
			];
		} else {
			foreach ( $allowed_tags as $tag ) {
				if ( $tag === 'span' ) {
					$allowed_html[ $tag ] = [ 'style' => [] ];
				} else {
					$allowed_html[ $tag ] = [];
				}
			}
		}

		return wp_kses( $str, $allowed_html );
	}
}
