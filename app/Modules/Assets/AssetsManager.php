<?php

declare( strict_types=1 );

namespace Baseline\Modules\Assets;

use Baseline\Interfaces\Registrable;
use Baseline\Traits\Loadable;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class AssetsManager
 *
 * Manages the registration of asset-related modules, including enqueuing and removing defaults.
 */
class AssetsManager implements Registrable {

	use Loadable;

	/**
	 * Registers the asset modules with WordPress.
	 *
	 * Initializes RemoveDefaults and Enqueue classes.
	 *
	 * @return void
	 */
	public function register(): void {

		// Remove default styles and scripts
		new RemoveDefaults();

		// Enqueue assets
		new Enqueue();

		// Apply mobile CSS vars/classes to rendered block markup on the frontend
		new MobileAttributes();
	}
}
