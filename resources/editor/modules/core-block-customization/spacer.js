import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';
import { Fragment } from '@wordpress/element';
import { ToggleControl, PanelBody, RangeControl } from '@wordpress/components';
import { InspectorControls } from '@wordpress/block-editor';

/**
 * Add custom attributes to spacer block.
 *
 * @param {Object} settings - Block settings
 * @param {string} name - Block name
 * @returns {Object} Modified settings
 */
function addSpacerAttribute(settings, name) {
	if (typeof settings.attributes !== 'undefined') {
		if (name === 'core/spacer') {
			settings.attributes = Object.assign(settings.attributes, {
				hideOnMobile: {
					type: 'boolean',
					default: false,
				},
				mobileHeight: {
					type: 'number',
					default: 40,
				},
			});
		}
	}
	return settings;
}

addFilter('blocks.registerBlockType', 'baseline/spacer-custom-attribute', addSpacerAttribute);

/**
 * Add advanced controls to spacer block in inspector.
 *
 * @param {Function} BlockEdit - Original BlockEdit component
 * @returns {Function} Enhanced BlockEdit component
 */
const spacerAdvancedControls = createHigherOrderComponent((BlockEdit) => {
	return (props) => {
		const { attributes, setAttributes, isSelected } = props;
		return (
			<Fragment>
				<BlockEdit {...props} />{' '}
				{isSelected && props.name === 'core/spacer' && (
					<InspectorControls>
						<PanelBody title="Responsive">
							<ToggleControl
								label="Hide on mobile"
								checked={!!attributes.hideOnMobile}
								onChange={(newVal) =>
									setAttributes({
										hideOnMobile: newVal,
									})
								}
							/>{' '}
							{!attributes.hideOnMobile && (
								<RangeControl
									label="Mobile height (px)"
									value={attributes.mobileHeight}
									onChange={(newVal) =>
										setAttributes({
											mobileHeight: newVal,
										})
									}
									min={0}
									max={400}
									step={1}
									help="Overrides spacer height on mobile devices"
								/>
							)}{' '}
						</PanelBody>{' '}
					</InspectorControls>
				)}{' '}
			</Fragment>
		);
	};
}, 'spacerAdvancedControls');

addFilter('editor.BlockEdit', 'baseline/spacer-advanced-control', spacerAdvancedControls);

/**
 * Apply custom classes and styles to spacer block on save.
 *
 * @param {Object} extraProps - Block props
 * @param {Object} blockType - Block type
 * @param {Object} attributes - Block attributes
 * @returns {Object} Modified props
 */
function spacerApplyExtraClass(extraProps, blockType, attributes) {
	const { hideOnMobile, mobileHeight } = attributes;

	if (typeof hideOnMobile !== 'undefined' && hideOnMobile) {
		extraProps.className = extraProps.className + ' hide-on-mobile';
	}

	if (typeof mobileHeight !== 'undefined' && mobileHeight) {
		extraProps.style = {
			...(extraProps.style || {}),
			'--spacer-mobile-height': mobileHeight + 'px',
		};
	}

	return extraProps;
}

addFilter('blocks.getSaveContent.extraProps', 'baseline/spacer-apply-class', spacerApplyExtraClass);
