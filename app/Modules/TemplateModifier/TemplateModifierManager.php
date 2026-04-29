<?php

declare( strict_types=1 );

namespace Baseline\Modules\TemplateModifier;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

use Baseline\Interfaces\Registrable;
use Baseline\Traits\Loadable;

/**
 * Class TemplateModifierManager.
 *
 * Manages template modifications based on custom fields.
 * Allows for page redirection or 404 responses based on ACF field settings.
 */
class TemplateModifierManager implements Registrable {
	use Loadable;

	/**
	 * Registers all necessary WordPress action hooks.
	 *
	 * @return void
	 */
	public function register(): void {
		// Hook into template_redirect to modify page behavior
		add_action( 'template_redirect', [ $this, 'template_redirect' ] );

		// Template include filter
		add_filter( 'template_include', [ $this, 'load_from_templates_folder' ], 99 );
	}

	/**
	 * Handles the template redirect logic based on the current post's custom fields.
	 *
	 * The method evaluates Advanced Custom Fields (ACF) to determine whether to redirect the user to
	 * another URL, display a 404 error page, or take no action.
	 *
	 * @return void
	 */
	public function template_redirect(): void {

		if ( is_search() ) {
			return;
		}

		// Get the current post object.
		global $post;

		// Exit if no post is available.
		if ( ! $post ) {
			return;
		}

		// Get all fields.
		$fields = get_fields( $post->ID );

		// Check if the page has been disabled via ACF field.
		if ( empty( $fields['disable_inner_page'] ) ) {
			return;
		}

		// Handle redirect action.
		if ( ! empty( $fields['action'] ) && $fields['action'] === 'redirect' ) {

			// Perform the redirect if URL is available.
			if ( ! empty( $fields['redirect_to'] ) ) {
				wp_safe_redirect( esc_url( $fields['redirect_to'] ) );
				exit();
			}
		}

		// Default action: Show 404 page.
		$this->show_404_page();
	}

	/**
	 * Loads a template from the theme's templates directory.
	 *
	 * @param string $template The template path.
	 *
	 * @return string
	 */
	public function load_from_templates_folder( string $template ): string {
		$filename = basename( $template );
		$custom   = get_stylesheet_directory() . '/templates/' . $filename;

		return file_exists( $custom ) ? $custom : $template;
	}

	/**
	 * Sets up and displays a 404 error page.
	 *
	 * @return void
	 */
	private function show_404_page(): void {
		global $wp_query;

		// Set WordPress query to 404.
		$wp_query->set_404();

		// Set proper HTTP headers.
		status_header( 404 );
		nocache_headers();

		// Load and display the 404 template.
		include get_404_template();
		exit();
	}
}
