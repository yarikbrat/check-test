<?php
/**
 * Configuration file for the Baseline theme.
 *
 * Defines the list of modules to be loaded by the bootstrap process. Each module
 * must implement the Registrable interface and use the Loadable trait to register
 * itself with Core.
 *
 * To add a new module, append its fully qualified class name to the 'modules' array.
 * To disable a module, simply remove it from this list without deleting its file.
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

return [
	// List of modules to be bootstrapped
	'modules' => [
		'Baseline\Modules\ACF\ACFManager', // Advanced Custom Fields configuration
		'Baseline\Modules\Assets\AssetsManager', // Assets manager for enqueuing scripts and styles
		'Baseline\Modules\Blocks\BlocksManager', // Custom blocks
		'Baseline\Modules\CacheCleaner\CacheCleanerManager', // Cache cleaner for Cache service
		'Baseline\Modules\Entities\EntitiesManager', // Custom Post Types and taxonomies
		'Baseline\Modules\Optimizer\OptimizerManager', // Image optimization on upload
		'Baseline\Modules\Media\MediaManager', // Media manager for media files handling
		'Baseline\Modules\Patterns\PatternsManager', // Patterns
		'Baseline\Modules\TemplateModifier\TemplateModifierManager', // Template modifier for custom fields
		'Baseline\Modules\Yoast\YoastManager', // Yoast SEO enhancements
	],
	'cache'   => 'file', // Cache driver (file, object). For local development use file, for production use object.
];
