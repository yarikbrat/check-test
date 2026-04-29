import { registerFormatType, toggleFormat } from '@wordpress/rich-text';
import { RichTextToolbarButton } from '@wordpress/block-editor';
import { select } from '@wordpress/data';
import { createElement } from '@wordpress/element';

const TYPE = 'baseline/underline';
const TITLE = 'Underline';

/**
 * Register custom inline format: Underline
 */
registerFormatType(TYPE, {
	title: 'Underline',
	tagName: 'span',
	className: 'underline',
	attributes: {
		class: 'class',
	},

	edit({ isActive, value, onChange }) {
		const selectedBlock = select('core/block-editor').getSelectedBlock();

		if (!selectedBlock || selectedBlock.name !== 'core/paragraph') {
			return null;
		}

		return createElement(RichTextToolbarButton, {
			icon: 'editor-underline',
			title: TITLE,
			isActive,
			onClick: () => {
				onChange(
					toggleFormat(value, {
						type: TYPE,
						attributes: {
							class: 'underline',
						},
					}),
				);
			},
		});
	},
});
