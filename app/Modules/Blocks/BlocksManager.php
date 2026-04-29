<?php

declare( strict_types=1 );

namespace Baseline\Modules\Blocks;

use Baseline\Interfaces\Registrable;
use Baseline\Traits\Loadable;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class BlocksManager
 *
 * Central manager for the WordPress Gutenberg blocks system.
 */
class BlocksManager implements Registrable {

	use Loadable;

	/**
	 * Initializes the block management system.
	 *
	 * @return void
	 */
	public function register(): void {
		// Initialize block registration system
		new Registrator();

		// Initialize block restriction
		new Restrictor();

		// Initialize block dependencies
		new Dependencies();
	}
}
