<?php

declare( strict_types=1 );

namespace Baseline\Modules\Optimizer;

use Baseline\Interfaces\Registrable;
use Baseline\Traits\Loadable;
use Baseline\Modules\Optimizer\ImageOptimizer\ImageOptimizer;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class OptimizerManager.
 */
class OptimizerManager implements Registrable {
	use Loadable;

	/**
	 * Register the ImageOptimizerManager module.
	 */
	public function register(): void {

		new ImageOptimizer();
		new Fetchpriority();
	}
}
