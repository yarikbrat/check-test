import {
	applyFormat,
	registerFormatType,
	removeFormat,
	unregisterFormatType,
} from '@wordpress/rich-text';
import { BlockControls, URLPopover } from '@wordpress/block-editor';
import { useEffect, useState } from '@wordpress/element';
import {
	Button,
	SelectControl,
	TextControl,
	ToggleControl,
	ToolbarButton,
	ToolbarGroup,
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import domReady from '@wordpress/dom-ready';
import './link-popover.css';

/**
 * Link component
 */

// List of allowed where the link can be added
const ALLOWED_BLOCKS = ['core/paragraph', 'core/heading', 'core/list-item'];

// List of link types
const LINK_TYPES = [
	{ label: 'Button', value: 'button' },
	{ label: 'Link', value: 'link' },
];

// List of button colors
const BUTTON_COLORS = [
	{ label: 'None', value: '' },
	{ label: 'Primary', value: 'btn-primary' },
];

domReady(() => {
	const formatType = wp.data.select('core/rich-text').getFormatType('core/link');

	if (formatType) {
		unregisterFormatType('core/link');
	}

	registerFormatType('core/link', {
		title: 'Link',
		tagName: 'a',
		className: null,
		attributes: {
			rel: 'rel',
			url: 'href',
			target: 'target',
			class: 'class',
		},

		edit({ isActive, activeAttributes, value, onChange }) {
			const selectedBlock = useSelect((select) => {
				return select('core/block-editor').getSelectedBlock();
			}, []);

			if (selectedBlock && !ALLOWED_BLOCKS.includes(selectedBlock.name)) {
				return null;
			}

			const [isAddingLink, setIsAddingLink] = useState(false);
			const [url, setUrl] = useState(activeAttributes.url || '');

			const parseClass = (classAttr = '') => {
				// If classAttr is undefined or null, return default values
				if (!classAttr) {
					return { type: 'button', color: '', linkColor: '' };
				}

				const classList = classAttr.split(' ').filter(Boolean);

				let type = 'button';
				if (classList.includes('baseline-link') && !classList.includes('blue-arrow-link'))
					type = 'link';
				if (classList.includes('baseline-button')) type = 'button';

				let color = '';
				for (const colorOption of BUTTON_COLORS) {
					if (colorOption.value && classList.includes(colorOption.value)) {
						color = colorOption.value;
						break;
					}
				}
				let linkColor = '';
				for (const linkColorOption of []) {
					if (linkColorOption.value && classList.includes(linkColorOption.value)) {
						linkColor = linkColorOption.value;
						break;
					}
				}

				return { type, color, linkColor };
			};
			const initial = parseClass(activeAttributes.class || '');

			const [linkType, setLinkType] = useState(initial.type);
			const [buttonColor, setButtonColor] = useState(initial.color);
			const [linkColor, setLinkColor] = useState(initial.linkColor);

			const [nofollow, setNofollow] = useState(activeAttributes.rel?.includes('nofollow') || false);
			const [openInNewTab, setOpenInNewTab] = useState(
				activeAttributes.target === '_blank' || false,
			);
			const [relNoRefNoOp, setRelNoRefNoOp] = useState(
				activeAttributes.rel?.includes('noopener noreferrer') || false,
			);

			const [showAdvancedOptions, setShowAdvancedOptions] = useState(false);

			useEffect(() => {
				if (isActive) {
					setUrl(activeAttributes.url || '');
					setNofollow(activeAttributes.rel?.includes('nofollow') || false);
					setOpenInNewTab(activeAttributes.target === '_blank' || false);
					setRelNoRefNoOp(activeAttributes.rel?.includes('noopener noreferrer') || false);

					const initial = parseClass(activeAttributes.class || '');

					setLinkType(initial.type);
					setButtonColor(initial.color);
					setLinkColor(initial.linkColor);
				}
			}, [isActive, activeAttributes]);

			const togglePopover = () => {
				if (!isAddingLink) {
					setUrl(activeAttributes.url || '');
					setNofollow(activeAttributes.rel?.includes('nofollow') || false);
					setOpenInNewTab(activeAttributes.target === '_blank' || false);
					setRelNoRefNoOp(activeAttributes.rel?.includes('noopener noreferrer') || false);

					const initial = parseClass(activeAttributes.class || '');

					setLinkType(initial.type);
					setButtonColor(initial.color);
					setLinkColor(initial.linkColor);
				}
				setIsAddingLink(!isAddingLink);
			};

			const closePopover = () => {
				setIsAddingLink(false);
			};

			const buildClassName = () => {
				if (linkType === 'button') {
					let classes = ['baseline-button'];
					if (buttonColor) classes.push(buttonColor);
					return classes.join(' ');
				} else {
					let classes = ['baseline-link'];
					if (linkColor) classes.push(linkColor);
					return classes.join(' ');
				}
			};

			const addLink = () => {
				if (typeof url !== 'string') return;
				let newAttributes = {
					url: url,
					rel: (nofollow ? 'nofollow ' : '') + (relNoRefNoOp ? 'noopener noreferrer' : ''),
					target: openInNewTab ? '_blank' : '_self',
				};
				newAttributes.class = buildClassName();
				try {
					const newValue = applyFormat(value, {
						type: 'core/link',
						attributes: newAttributes,
					});
					onChange(newValue);
				} catch (e) {
					console.error('Error applying format:', e);
				}
				setIsAddingLink(false);
			};

			const removeLink = () => {
				onChange(removeFormat(value, 'core/link'));
				setIsAddingLink(false);
			};

			const toggleAdvancedOptions = () => {
				setShowAdvancedOptions(!showAdvancedOptions);
			};

			return (
				<>
					<BlockControls>
						<ToolbarGroup>
							<ToolbarButton
								icon="admin-links"
								title="Link Options"
								isActive={isActive}
								onClick={togglePopover}
								className="baseline-link-button"
							/>
						</ToolbarGroup>
					</BlockControls>

					{isAddingLink && (
						<URLPopover
							onClose={closePopover}
							className="baseline-link-popover"
							placement="left-start"
						>
							<div className="baseline-link-controls">
								<TextControl
									label="URL"
									value={url}
									onChange={(newUrl) => setUrl(newUrl)}
									__next40pxDefaultSize
									__nextHasNoMarginBottom
								/>
								<SelectControl
									label="Link Type"
									value={linkType}
									options={LINK_TYPES}
									onChange={setLinkType}
									__next40pxDefaultSize
									__nextHasNoMarginBottom
								/>
								{linkType === 'button' && (
									<SelectControl
										label="Button color"
										value={buttonColor}
										options={BUTTON_COLORS}
										onChange={setButtonColor}
										__next40pxDefaultSize
										__nextHasNoMarginBottom
									/>
								)}
								<Button
									onClick={toggleAdvancedOptions}
									aria-expanded={showAdvancedOptions}
									aria-controls="advanced-options"
									className="advanced-options-button"
								>
									Advanced options {showAdvancedOptions ? '▲' : '▼'}
								</Button>
								<div
									id="advanced-options"
									className={`advanced-options ${showAdvancedOptions ? 'expanded' : 'collapsed'}`}
								>
									<ToggleControl
										label="Open in new tab"
										checked={openInNewTab}
										onChange={setOpenInNewTab}
										__nextHasNoMarginBottom
									/>
									<ToggleControl
										label='Add "nofollow"'
										checked={nofollow}
										onChange={setNofollow}
										__nextHasNoMarginBottom
									/>
									<ToggleControl
										label='Add "noopener noreferrer"'
										checked={relNoRefNoOp}
										onChange={setRelNoRefNoOp}
										__nextHasNoMarginBottom
									/>
								</div>
								<div className="baseline-link-buttons">
									<Button isPrimary onClick={addLink}>
										Update Link
									</Button>
									<Button isDestructive onClick={removeLink} className="baseline-link-remove">
										Remove Link
									</Button>
								</div>
							</div>
						</URLPopover>
					)}
				</>
			);
		},
	});
});
