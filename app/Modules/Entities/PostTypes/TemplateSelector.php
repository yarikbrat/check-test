<?php
declare( strict_types=1 );

namespace Baseline\Modules\Entities\PostTypes;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class Template Selector.
 *
 * Example CPT for demo purposes.
 */
class TemplateSelector extends AbstractPostType {

	/**
	 * Get the post type slug.
	 *
	 * @return string
	 */
	protected function get_slug(): string {
		return 'template_selector';
	}

	/**
	 * Get the singular label.
	 *
	 * @return string
	 */
	protected function get_singular_label(): string {
		return 'Template Selector';
	}

	/**
	 * Get the plural label.
	 *
	 * @return string
	 */
	protected function get_plural_label(): string {
		return 'Template Selectors';
	}

	/**
	 * Get the custom arguments.
	 *
	 * @return array
	 */
	protected function get_custom_args(): array {
		return [
			'supports' => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
		];
	}
}
