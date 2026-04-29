import { addFilter } from '@wordpress/hooks';

/**
 * Component to disable unwanted controls from core blocks
 */

function removeUnwantedSupport(settings, name) {
	// For image blocks, remove crop and resize
	if (name === 'core/image') {
		settings = {
			...settings,
			usesContext: settings.usesContext.filter(
				(contextName) => contextName !== 'allowResize' || contextName !== 'imageCrop',
			),
		};
	}

	// For other blocks, remove unwanted supports
	const blocks = [
		'core/image',
		'core/paragraph',
		'core/list',
		'core/list-item',
		'core/table',
		'core/quote',
		'core/footnotes',
		'core/separator',
	];
	if (blocks.includes(name)) {
		settings.supports = {
			...settings.supports,
			__experimentalBorder: false,
			__experimentalStyle: false,
			filter: false,
			color: false,
			anchor: false,
			spacing: false,
			typography: false,
			border: false,
			align: false,
			transforms: false,
			shadow: false,
		};

		// Removes any predefined block styles
		delete settings.styles;
	}

	// For heading blocks, remove unwanted supports but keep anchor support
	if (name === 'core/heading') {
		settings.supports = {
			...settings.supports,
			__experimentalBorder: false,
			__experimentalStyle: false,
			filter: false,
			color: false,
			spacing: false,
			typography: false,
			border: false,
			align: false,
			transforms: false,
			shadow: false,
		};

		// Removes any predefined block styles
		delete settings.styles;
	}

	return settings;
}

// Apply the filter to modify settings for specific blocks
addFilter(
	'blocks.registerBlockType',
	'baseline/disable-core-block-controls',
	removeUnwantedSupport,
);
