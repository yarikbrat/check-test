<?php

declare( strict_types=1 );

namespace Baseline\Modules\CacheCleaner;

use Baseline\Interfaces\Registrable;
use Baseline\Traits\Loadable;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class CacheManager
 *
 * Manages cache operations for the Baseline WordPress theme.
 */
class CacheCleanerManager implements Registrable {

	use Loadable;

	/**
	 * Registers the Cache manager.
	 *
	 * @return void
	 */
	public function register(): void {
		// Register admin bar menu.
		add_action( 'admin_bar_menu', [ Admin::class, 'add_flush_cache_button' ], 100 );

		// Register hooks.
		Backend::register_hooks();
	}
}
