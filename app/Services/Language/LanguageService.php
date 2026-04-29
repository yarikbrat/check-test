<?php

declare( strict_types=1 );

namespace Baseline\Services\Language;

use Baseline\Services\Language\Providers\WPML;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class LanguageService
 *
 * Main service for language-related functionality, providing a unified API
 * for different language plugins (WPML, Polylang, etc.)
 */
class LanguageService {

	/**
	 * Language provider instance
	 *
	 * @var WPML
	 */
	protected WPML $provider;

	/**
	 * Constructor
	 */
	public function __construct() {
		$this->provider = new WPML();
	}

	/**
	 * Get current language code.
	 *
	 * @return string Language code (e.g. 'en', 'jp')
	 */
	public function get_current_language(): string {
		return $this->provider->get_current_language();
	}

	/**
	 * Get all available languages.
	 *
	 * @param array  $excluded Array of language codes to exclude.
	 * @param string $type 'code' or 'full'.
	 *
	 * @return array Array of languages.
	 */
	public function get_available_languages( array $excluded = array(), string $type = 'code' ): array {
		return $this->provider->get_available_languages( $excluded, $type );
	}

	/**
	 * Check if a language is active.
	 *
	 * @param string $language_code Language code to check.
	 *
	 * @return bool True if language is active.
	 */
	public function is_language_active( string $language_code ): bool {
		return $this->provider->is_language_active( $language_code );
	}

	/**
	 * Get the full name of a language.
	 *
	 * @param string $language_code Language code.
	 *
	 * @return string The full name of the language.
	 */
	public function get_full_name( string $language_code ): string {
		return $this->provider->get_full_name( $language_code );
	}

	/**
	 * Get language specific template.
	 *
	 * @param array $templates Array of templates keyed by language code.
	 * @param array $default_template Default template to use if no language match.
	 *
	 * @return array The selected template.
	 */
	public function get_language_template( array $templates, array $default_template ): array {
		return $this->provider->get_language_template( $templates, $default_template );
	}

	/**
	 * Switches the current language for WPML.
	 *
	 * @param string|null $lang_code The language code to switch to.
	 *
	 * @return string|null Previous language code or null if switching failed.
	 */
	public function switch_language( ?string $lang_code ): ?string {
		return $this->provider->switch_language( $lang_code );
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
		return $this->provider->check_page_exists_in_language( $uri, $lang );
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
		$this->provider->set_global_language_filters( $lang );
	}

	/**
	 * Get the default language code
	 *
	 * @return string Default language code
	 */
	public function get_default_language(): string {
		return $this->provider->get_default_language();
	}

	/**
	 * Get language code for a specific post
	 *
	 * @param int $post_id Post ID.
	 *
	 * @return string|null Language code or null if not found
	 */
	public function get_post_language_code( int $post_id ): ?string {
		return $this->provider->get_post_language_code( $post_id );
	}

	/**
	 * Get active languages from the language plugin
	 *
	 * @return array List of active languages.
	 */
	public static function get_active_languages(): array {
		return WPML::get_active_languages();
	}

	/**
	 * Remove language code from URI
	 *
	 * @param string $uri The URI to process.
	 *
	 * @return string The URI without language code.
	 */
	public static function remove_language_from_uri( string $uri ): string {
		return WPML::remove_language_from_uri( $uri );
	}
}
