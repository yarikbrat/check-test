import { registerPlugin } from '@wordpress/plugins';
import { Modal, Button, SelectControl } from '@wordpress/components';
import { useState, useEffect } from '@wordpress/element';
import { useSelect, useDispatch } from '@wordpress/data';
import { createBlock } from '@wordpress/blocks';

/**
 * Provides a simplified interface for selecting blocks template while creating a new post
 */
const ResourceTemplateSelector = () => {
	// Get current post type and content
	const currentPostType = useSelect((select) => select('core/editor').getCurrentPostType(), []);
	const currentContent = useSelect((select) => select('core/editor').getEditedPostContent(), []);
	const currentTitle = useSelect(
		(select) => select('core/editor').getEditedPostAttribute('title'),
		[],
	);

	// Block editor dispatch functions
	const { insertBlocks } = useDispatch('core/block-editor');

	// Component state
	const [modalVisible, setModalVisible] = useState(false);
	const [resourceType, setResourceType] = useState('with-inner-page');

	// Show modal when creating a new resource entry
	useEffect(() => {
		if (currentPostType === 'template_selector' && !currentContent && currentTitle === '') {
			setModalVisible(true);
		}
	}, [currentPostType, currentContent]);

	// Handle template selection and block insertion
	const applyResourceTemplate = () => {
		// Only create blocks for the "with inner page" option
		if (resourceType === 'with-inner-page') {
			// Create resource blocks structure based on PHP template array
			const resourceBlocks = [
				createBlock('core/paragraph', {
					placeholder: 'Start typing your resource content here.',
				}),
			];

			// Insert the blocks into the editor
			insertBlocks(resourceBlocks);
		} else {
			// For "without inner page" - activate disable_inner_page field
			if (typeof acf !== 'undefined') {
				// Find the disable_inner_page field - need to get the actual field key
				const fields = acf.getFields();
				const disableField = fields.find(
					(field) =>
						field.get('name') === 'disable_inner_page' ||
						field.get('key').indexOf('disable_inner_page') !== -1,
				);

				if (disableField && disableField.$el.find('input.acf-switch-input').length) {
					disableField.$el.find('input.acf-switch-input').trigger('click');
				}
			}
		}

		// Close the modal after selection
		setModalVisible(false);
	};

	return (
		<>
			{modalVisible && (
				<Modal
					title="Select Resource Type"
					onRequestClose={() => setModalVisible(false)}
					className="template-modal"
				>
					<div className="selector-container">
						<div className="type-selection">
							<SelectControl
								label="Resource Type"
								value={resourceType}
								options={[
									{
										label: 'Resource with inner page',
										value: 'with-inner-page',
									},
									{
										label: 'Resource without inner page',
										value: 'without-inner-page',
									},
								]}
								onChange={setResourceType}
								className="select-control"
								__nextHasNoMarginBottom
								__next40pxDefaultSize
							/>
						</div>
						{resourceType === 'without-inner-page' && (
							<div className="info-box">
								<p>
									<strong> Note: </strong> When selecting "Resource without inner page", no blocks
									will be created and no single page will be generated.You only need to fill in the
									Title and Excerpt fields.{' '}
								</p>{' '}
							</div>
						)}
						<div className="action-buttons">
							<Button isPrimary onClick={applyResourceTemplate} className="apply-button">
								Apply Selection{' '}
							</Button>{' '}
						</div>{' '}
					</div>{' '}
				</Modal>
			)}{' '}
		</>
	);
};

// Register the plugin
registerPlugin('resource-template-selector', {
	render: ResourceTemplateSelector,
	icon: 'portfolio',
});
