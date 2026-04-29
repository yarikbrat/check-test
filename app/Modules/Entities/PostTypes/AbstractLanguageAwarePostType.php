<?php
declare( strict_types=1 );

namespace Baseline\Modules\Entities\PostTypes;

use Baseline\Services\Language\LanguageService;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class LanguageAwarePostType.
 *
 * Abstract class for post types that require language-specific functionality.
 */
abstract class AbstractLanguageAwarePostType extends AbstractPostType {

	/**
	 * Language service instance.
	 *
	 * @var LanguageService
	 */
	protected LanguageService $language_service;

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->language_service = new LanguageService();
	}

	/**
	 * Get language-specific arguments for the post type.
	 *
	 * @param string $language Language code.
	 *
	 * @return array Language-specific arguments.
	 */
	abstract protected function get_language_specific_args( string $language ): array;

	/**
	 * Get the arguments for register_post_type.
	 *
	 * This method extends the parent method to include language-specific arguments.
	 *
	 * @return array Arguments to use for registering the post type.
	 */
	protected function get_args(): array {

		// Get the parent arguments.
		$args = parent::get_args();

		// Get the language-specific arguments.
		$current_language = $this->language_service->get_current_language();
		$language_args    = $this->get_language_specific_args( $current_language );

		// Merge the arguments.
		return array_merge( $args, $language_args );
	}
}
