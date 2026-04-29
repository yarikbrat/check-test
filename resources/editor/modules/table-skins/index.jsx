import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';
import { InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl } from '@wordpress/components';

/**
 * Component to add skins control to table block
 */
const withInspectorControls = createHigherOrderComponent((BlockEdit) => {
	return (props) => {
		if (props.name === 'core/table') {
			const {
				attributes: { skin },
				setAttributes,
				isSelected,
			} = props;

			return (
				<div className={`skin-${skin} nice-table`}>
					<BlockEdit {...props} />{' '}
					{isSelected && (
						<InspectorControls>
							<PanelBody title="Skin">
								<SelectControl
									label="Select skin"
									value={skin}
									options={[
										{
											label: 'Default',
											value: 'default',
										},
										{
											label: 'Colored',
											value: 'colored',
										},
										{
											label: 'Blue head',
											value: 'blue-head',
										},
									]}
									onChange={(newSkin) => {
										setAttributes({
											skin: newSkin,
										});
									}}
								/>{' '}
							</PanelBody>{' '}
						</InspectorControls>
					)}{' '}
				</div>
			);
		}

		return <BlockEdit {...props} />;
	};
}, 'withInspectorControls');
addFilter('editor.BlockEdit', 'baseline/with-inspector-controls', withInspectorControls);

const addSkinAttribute = (settings, name) => {
	if (name === 'core/table') {
		settings.attributes = {
			...settings.attributes,
			skin: {
				type: 'string',
				default: 'default',
			},
		};
	}

	return settings;
};
addFilter('blocks.registerBlockType', 'baseline/add-skin-attribute', addSkinAttribute);

const addSkinClass = (extraProps, blockType, attributes) => {
	if (blockType.name === 'core/table') {
		extraProps.className = `${extraProps.className} skin-${attributes.skin}`;
	}

	return extraProps;
};
addFilter('blocks.getSaveContent.extraProps', 'baseline/add-skin-class', addSkinClass);
