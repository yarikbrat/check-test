<?php

declare( strict_types=1 );

namespace Baseline\Modules\Patterns;

use Baseline\Interfaces\Registrable;
use Baseline\Traits\Loadable;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class PatternsManager.
 *
 * Handles the management of Gutenberg patterns in the WordPress theme.
 */
class PatternsManager implements Registrable {

	use Loadable;

	/**
	 * Register the patterns manager.
	 *
	 * @return void
	 */
	public function register(): void {
		// Disable core block patterns.
		add_action(
			'after_setup_theme',
			function () {
				remove_theme_support( 'core-block-patterns' );
			}
		);

		// Disable remote block patterns.
		add_filter( 'should_load_remote_block_patterns', fn() => false );
	}
}
