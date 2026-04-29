<?php

declare( strict_types=1 );

namespace Baseline\Services\Language\Providers;

use Baseline\Services\Cache\CacheService;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class WPMLService
 *
 * Service for language-related functionality based on WPML.
 */
class WPML {

	/**
	 * Get current language code.
	 *
	 * @return string Language code (e.g. 'en', 'jp')
	 */
	public function get_current_language(): string {

		// Use WPML API to get the current language
		$current_language = apply_filters( 'wpml_current_language', null );

		// If the current language is not set, return 'en'
		return $current_language ?: 'en';
	}

	/**
	 * Get all available languages.
	 *
	 * @param array  $excluded Array of language codes to exclude.
	 * @param string $type 'code' or 'full'.
	 *
	 * @return array Array of languages
	 */
	public function get_available_languages( array $excluded = array(), string $type = 'code' ): array {

		$cache_key = 'wpml_available_languages_' . md5( json_encode( $excluded ) . $type );

		if ( CacheService::exists( $cache_key ) ) {
			return CacheService::get( $cache_key );
		}

		// Use WPML API to get all active languages
		$languages = apply_filters( 'wpml_active_languages', null, 'skip_missing=0' );

		// If the languages are not an array, return ['en']
		if ( ! is_array( $languages ) ) {
			return array( 'en' );
		}

		// Filter out excluded languages
		$languages = array_diff_key( $languages, array_flip( $excluded ) );

		if ( $type === 'code' ) {
			return array_keys( $languages );
		}

		// Cache the result
		CacheService::set( $cache_key, $languages, DAY_IN_SECONDS );

		return $languages;
	}

	/**
	 * Check if a specific language is active.
	 *
	 * @param string $language_code Language code to check.
	 *
	 * @return bool True if language is active.
	 */
	public function is_language_active( string $language_code ): bool {
		$available_languages = $this->get_available_languages();

		return in_array( $language_code, $available_languages, true );
	}

	/**
	 * Get the full name of a language.
	 *
	 * @param string $language_code Language code.
	 *
	 * @return string The full name of the language.
	 */
	public function get_full_name( string $language_code ): string {
		return CacheService::remember(
			'wpml_full_name_' . $language_code,
			function () use ( $language_code ) {
				// Get all active languages
				$languages = apply_filters( 'wpml_active_languages', null, 'skip_missing=0' );

				// Check if the language code exists in the active languages
				if ( ! empty( $languages ) && isset( $languages[ $language_code ] ) ) {

					// Return the native name of the language, properly escaped
					return esc_html( $languages[ $language_code ]['native_name'] );
				}

				// Fallback to the language code if not found
				return esc_html( $language_code );
			},
			300
		);
	}

	/**
	 * Get language specific template.
	 *
	 * @param array $templates Array of templates keyed by language code.
	 * @param array $default_template Default template to use if no language match.
	 *
	 * @return array The selected template
	 */
	public function get_language_template( array $templates, array $default_template ): array {
		$current_language = $this->get_current_language();

		return $templates[ $current_language ] ?? $default_template;
	}

	/**
	 * Gets the WPML SitePress instance if available.
	 *
	 * @return object|null SitePress instance or null if not available.
	 */
	public function get_sitepress(): ?object {
		// Check if WPML is active
		if ( ! function_exists( 'icl_object_id' ) ) {
			return null;
		}

		// Try to get the global instance first
		global $sitepress;
		if ( $sitepress && is_object( $sitepress ) ) {
			return $sitepress;
		}

		// Try to get via filter as fallback
		return apply_filters( 'wpml_object_id', null, 'sitepress_instance' );
	}

	/**
	 * Switches the current language for WPML.
	 *
	 * @param string|null $lang_code The language code to switch to.
	 *
	 * @return string|null Previous language code or null if switching failed.
	 */
	public function switch_language( ?string $lang_code ): ?string {

		if ( empty( $lang_code ) ) {
			return null;
		}

		try {
			// Store current language
			$current_lang = $this->get_current_language();

			// Switch language using WPML API
			do_action( 'wpml_switch_language', $lang_code );

			return $current_lang;
		} catch ( \Exception $e ) {
			return null;
		}
	}

	/**
	 * Checks if a page exists in the specified language by URI.
	 *
	 * @param string $uri The URI to check.
	 * @param string $lang The language code to check against.
	 *
	 * @return array Associative array with 'exists' (bool) and 'post_id' (int|null).
	 */
	public function check_page_exists_in_language( string $uri, string $lang ): array {
		$result = array(
			'exists'  => false,
			'post_id' => null,
		);

		if ( ! function_exists( 'icl_object_id' ) || empty( $uri ) ) {
			return $result;
		}

		// Handle homepage URIs as a special case
		if ( $this->is_homepage_uri( $uri, $lang ) ) {
			return $this->resolve_homepage( $lang );
		}

		// Resolve URI to post ID, trying different URL variations
		$post_id = $this->resolve_uri_to_post_id( $uri );
		if ( $post_id ) {
			$post_type = get_post_type( $post_id );

			// Check if this post has a translation in the requested language
			$translated_id    = apply_filters( 'wpml_object_id', $post_id, $post_type, false, $lang );
			$result['exists'] = ! empty( $translated_id );

			// Use the translated post ID if it exists
			if ( $result['exists'] ) {
				$result['post_id'] = $translated_id;
			}
		}

		return $result;
	}

	/**
	 * Determines if the given URI represents a homepage.
	 *
	 * @param string $uri The URI to check.
	 * @param string $lang The language code.
	 *
	 * @return bool True if the URI is a homepage URI, false otherwise.
	 */
	private function is_homepage_uri( string $uri, string $lang ): bool {
		return $uri === '/' || $uri === '/' . $lang || $uri === '/' . $lang . '/';
	}

	/**
	 * Resolves the homepage ID for the given language.
	 *
	 * @param string $lang The language code.
	 *
	 * @return array Associative array with 'exists' (bool) and 'post_id' (int|null).
	 */
	private function resolve_homepage( string $lang ): array {
		$result = array(
			'exists'  => false,
			'post_id' => null,
		);

		$front_page_id = get_option( 'page_on_front' );
		if ( $front_page_id ) {
			$translated_id    = apply_filters( 'wpml_object_id', $front_page_id, 'page', false, $lang );
			$result['exists'] = ! empty( $translated_id );
			if ( $result['exists'] ) {
				$result['post_id'] = $translated_id;
			}
		}

		return $result;
	}

	/**
	 * Resolves a URI to a post ID by trying different URL variations.
	 *
	 * @param string $uri The URI to resolve.
	 *
	 * @return int|null The post ID if resolved, null otherwise.
	 */
	private function resolve_uri_to_post_id( string $uri ): ?int {
		$url     = site_url( $uri );
		$post_id = url_to_postid( $url );

		// Try without trailing slash if not found
		if ( ! $post_id ) {
			$url     = untrailingslashit( $url );
			$post_id = url_to_postid( $url );
		}

		// Try with trailing slash if still not found
		if ( ! $post_id ) {
			$url     = trailingslashit( $url );
			$post_id = url_to_postid( $url );
		}

		return $post_id ?: null;
	}

	/**
	 * Sets up global language filters to ensure all content is loaded in the correct language.
	 * Also configures ACF if available.
	 *
	 * @param string $lang Language code to set.
	 *
	 * @return void
	 */
	public function set_global_language_filters( string $lang ): void {

		// Set up global language filter
		add_filter(
			'wpml_current_language',
			function () use ( $lang ) {
				return $lang;
			},
			100
		);
	}

	/**
	 * Get the default language code.
	 *
	 * @return string Default language code.
	 */
	public function get_default_language(): string {
		$default_lang = apply_filters( 'wpml_default_language', 'en' );

		return (string) $default_lang;
	}

	/**
	 * Get language code for a specific post.
	 *
	 * @param int $post_id Post ID.
	 *
	 * @return string|null Language code or null if not found.
	 */
	public function get_post_language_code( int $post_id ): ?string {
		$post_language = apply_filters( 'wpml_post_language_details', null, $post_id );

		if ( $post_language && ! empty( $post_language['language_code'] ) ) {
			return $post_language['language_code'];
		}

		return null;
	}

	/**
	 * Get active languages from WPML
	 *
	 * @return array List of active languages.
	 */
	public static function get_active_languages(): array {
		return CacheService::remember(
			'wpml_active_languages',
			function () {
				$languages = apply_filters( 'wpml_active_languages', null, array( 'skip_missing' => 0 ) );
				if ( ! $languages ) {
					return array();
				}

				return $languages;
			},
			300
		);
	}

	/**
	 * Remove language code from URI
	 *
	 * @param string $uri The URI to process.
	 *
	 * @return string The URI without language code.
	 */
	public static function remove_language_from_uri( string $uri ): string {
		$active_languages = self::get_active_languages();

		foreach ( $active_languages as $lang_code => $lang_data ) {
			$prefix = '/' . $lang_code . '/';
			if ( str_starts_with( $uri, $prefix ) ) {
				$uri = substr( $uri, strlen( $prefix ) - 1 );
				break;
			}
		}

		return $uri;
	}
}
