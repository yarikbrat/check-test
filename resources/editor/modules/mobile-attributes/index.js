import { InspectorControls } from '@wordpress/block-editor';
import { createHigherOrderComponent } from '@wordpress/compose';
import { PanelBody, SelectControl, TextControl, ToggleControl } from '@wordpress/components';
import { select, useSelect } from '@wordpress/data';
import { Fragment } from '@wordpress/element';
import { addFilter } from '@wordpress/hooks';

/**
 * MOBILE ATTRIBUTES
 * -----------------
 * Extends all Gutenberg blocks with custom mobile-specific attributes:
 * - mobileContentWidth, mobileWideWidth, mobileAlignment
 * - mobileFontSize, hideOnMobile
 * - mobilePaddingTop/Right/Bottom/Left
 * - mobileMarginTop/Right/Bottom/Left  (supports "auto")
 *
 * Set ALLOWED_POST_TYPES to an array (e.g. ['page', 'post']) to restrict
 * which post types show the panel. null = all post types.
 */

const ALLOWED_POST_TYPES = null;

const ATTR_CONTENT    = 'bslMobileContentWidth';
const ATTR_WIDE       = 'bslMobileWideWidth';
const ATTR_ALIGN      = 'bslMobileAlignment';
const ATTR_FONT_SIZE  = 'bslMobileFontSize';
const ATTR_HIDE       = 'bslHideOnMobile';
const ATTR_PAD_TOP    = 'bslMobilePaddingTop';
const ATTR_PAD_RIGHT  = 'bslMobilePaddingRight';
const ATTR_PAD_BOTTOM = 'bslMobilePaddingBottom';
const ATTR_PAD_LEFT   = 'bslMobilePaddingLeft';
const ATTR_MAR_TOP    = 'bslMobileMarginTop';
const ATTR_MAR_RIGHT  = 'bslMobileMarginRight';
const ATTR_MAR_BOTTOM = 'bslMobileMarginBottom';
const ATTR_MAR_LEFT   = 'bslMobileMarginLeft';

const RESPONSIVE_CLASS      = 'has-bsl-mobile-width';
const RESPONSIVE_FONT_CLASS = 'has-bsl-mobile-font-size';
const HIDE_MOBILE_CLASS     = 'bsl-hide-on-mobile';
const ALIGN_CLASS_PREFIX    = 'has-bsl-mobile-align-';
const PAD_TOP_CLASS         = 'has-bsl-mobile-pad-top';
const PAD_RIGHT_CLASS       = 'has-bsl-mobile-pad-right';
const PAD_BOTTOM_CLASS      = 'has-bsl-mobile-pad-bottom';
const PAD_LEFT_CLASS        = 'has-bsl-mobile-pad-left';
const MAR_TOP_CLASS         = 'has-bsl-mobile-mar-top';
const MAR_RIGHT_CLASS       = 'has-bsl-mobile-mar-right';
const MAR_BOTTOM_CLASS      = 'has-bsl-mobile-mar-bottom';
const MAR_LEFT_CLASS        = 'has-bsl-mobile-mar-left';

const NUMERIC_PATTERN        = /^\d+(\.\d+)?$/;
const SIZE_WITH_UNIT_PATTERN = /^\d+(\.\d+)?\s*(px|rem|em|vw|vh|%)$/i;
const ALLOWED_ALIGNMENTS     = ['left', 'center', 'right'];

const MOBILE_ALIGNMENT_OPTIONS = [
	{ label: 'Default', value: '' },
	{ label: 'Left',    value: 'left' },
	{ label: 'Center',  value: 'center' },
	{ label: 'Right',   value: 'right' },
];

// Converts user input to a safe CSS value.
// "400" → "400px"; "90%" → "90%"; "auto" → "auto"; invalid → "".
function normalizeSizeValue(value) {
	if (value === null || value === undefined) return '';

	const v = String(value).trim();
	if (!v) return '';

	if (v.toLowerCase() === 'auto') return 'auto';
	if (NUMERIC_PATTERN.test(v)) return `${v}px`;

	const match = v.match(SIZE_WITH_UNIT_PATTERN);
	if (!match) return '';

	const num  = v.replace(/\s*(px|rem|em|vw|vh|%)$/i, '');
	const unit = match[2].toLowerCase();
	return `${num}${unit}`;
}

function appendClassName(className, cls) {
	const classes = String(className || '').split(/\s+/).filter(Boolean);
	if (!classes.includes(cls)) classes.push(cls);
	return classes.join(' ');
}

function stripManagedMobileClasses(className) {
	return String(className || '')
		.split(/\s+/)
		.filter(Boolean)
		.filter(
			(t) =>
				t !== RESPONSIVE_CLASS &&
				t !== RESPONSIVE_FONT_CLASS &&
				t !== HIDE_MOBILE_CLASS &&
				t !== PAD_TOP_CLASS &&
				t !== PAD_RIGHT_CLASS &&
				t !== PAD_BOTTOM_CLASS &&
				t !== PAD_LEFT_CLASS &&
				t !== MAR_TOP_CLASS &&
				t !== MAR_RIGHT_CLASS &&
				t !== MAR_BOTTOM_CLASS &&
				t !== MAR_LEFT_CLASS &&
				!t.startsWith(ALIGN_CLASS_PREFIX),
		)
		.join(' ');
}

function hasManagedMobileClasses(className) {
	return String(className || '')
		.split(/\s+/)
		.filter(Boolean)
		.some(
			(t) =>
				t === RESPONSIVE_CLASS ||
				t === RESPONSIVE_FONT_CLASS ||
				t === HIDE_MOBILE_CLASS ||
				t === PAD_TOP_CLASS ||
				t === PAD_RIGHT_CLASS ||
				t === PAD_BOTTOM_CLASS ||
				t === PAD_LEFT_CLASS ||
				t === MAR_TOP_CLASS ||
				t === MAR_RIGHT_CLASS ||
				t === MAR_BOTTOM_CLASS ||
				t === MAR_LEFT_CLASS ||
				t.startsWith(ALIGN_CLASS_PREFIX),
		);
}

function buildManagedMobileClassName(className, attributes, cssVars, alignmentClass) {
	let next = stripManagedMobileClasses(className);

	if (cssVars['--bsl-mobile-content-width'] || cssVars['--bsl-mobile-wide-width']) {
		next = appendClassName(next, RESPONSIVE_CLASS);
	}
	if (cssVars['--bsl-mobile-font-size'])     next = appendClassName(next, RESPONSIVE_FONT_CLASS);
	if (cssVars['--bsl-mobile-padding-top'])   next = appendClassName(next, PAD_TOP_CLASS);
	if (cssVars['--bsl-mobile-padding-right']) next = appendClassName(next, PAD_RIGHT_CLASS);
	if (cssVars['--bsl-mobile-padding-bottom'])next = appendClassName(next, PAD_BOTTOM_CLASS);
	if (cssVars['--bsl-mobile-padding-left'])  next = appendClassName(next, PAD_LEFT_CLASS);
	if (cssVars['--bsl-mobile-margin-top'])    next = appendClassName(next, MAR_TOP_CLASS);
	if (cssVars['--bsl-mobile-margin-right'])  next = appendClassName(next, MAR_RIGHT_CLASS);
	if (cssVars['--bsl-mobile-margin-bottom']) next = appendClassName(next, MAR_BOTTOM_CLASS);
	if (cssVars['--bsl-mobile-margin-left'])   next = appendClassName(next, MAR_LEFT_CLASS);
	if (alignmentClass)                        next = appendClassName(next, alignmentClass);
	if (attributes[ATTR_HIDE])                 next = appendClassName(next, HIDE_MOBILE_CLASS);

	return next;
}

function stripManagedMobileCssVars(style) {
	if (!style) return {};
	const s = { ...style };
	delete s['--bsl-mobile-content-width'];
	delete s['--bsl-mobile-wide-width'];
	delete s['--bsl-mobile-font-size'];
	delete s['--bsl-mobile-padding-top'];
	delete s['--bsl-mobile-padding-right'];
	delete s['--bsl-mobile-padding-bottom'];
	delete s['--bsl-mobile-padding-left'];
	delete s['--bsl-mobile-margin-top'];
	delete s['--bsl-mobile-margin-right'];
	delete s['--bsl-mobile-margin-bottom'];
	delete s['--bsl-mobile-margin-left'];
	return s;
}

function getMobileCssVars(attributes) {
	const contentWidth = normalizeSizeValue(attributes[ATTR_CONTENT]);
	const wideWidth    = normalizeSizeValue(attributes[ATTR_WIDE]);
	const fontSize     = normalizeSizeValue(attributes[ATTR_FONT_SIZE]);
	const padTop       = normalizeSizeValue(attributes[ATTR_PAD_TOP]);
	const padRight     = normalizeSizeValue(attributes[ATTR_PAD_RIGHT]);
	const padBottom    = normalizeSizeValue(attributes[ATTR_PAD_BOTTOM]);
	const padLeft      = normalizeSizeValue(attributes[ATTR_PAD_LEFT]);
	const marTop       = normalizeSizeValue(attributes[ATTR_MAR_TOP]);
	const marRight     = normalizeSizeValue(attributes[ATTR_MAR_RIGHT]);
	const marBottom    = normalizeSizeValue(attributes[ATTR_MAR_BOTTOM]);
	const marLeft      = normalizeSizeValue(attributes[ATTR_MAR_LEFT]);

	if (!contentWidth && !wideWidth && !fontSize &&
	    !padTop && !padRight && !padBottom && !padLeft &&
	    !marTop && !marRight && !marBottom && !marLeft) {
		return null;
	}

	const vars = {};
	if (contentWidth) vars['--bsl-mobile-content-width']  = contentWidth;
	if (wideWidth)    vars['--bsl-mobile-wide-width']     = wideWidth;
	if (fontSize)     vars['--bsl-mobile-font-size']      = fontSize;
	if (padTop)       vars['--bsl-mobile-padding-top']    = padTop;
	if (padRight)     vars['--bsl-mobile-padding-right']  = padRight;
	if (padBottom)    vars['--bsl-mobile-padding-bottom'] = padBottom;
	if (padLeft)      vars['--bsl-mobile-padding-left']   = padLeft;
	if (marTop)       vars['--bsl-mobile-margin-top']     = marTop;
	if (marRight)     vars['--bsl-mobile-margin-right']   = marRight;
	if (marBottom)    vars['--bsl-mobile-margin-bottom']  = marBottom;
	if (marLeft)      vars['--bsl-mobile-margin-left']    = marLeft;
	return vars;
}

function normalizeMobileAlignment(value) {
	const v = String(value || '').trim().toLowerCase();
	return ALLOWED_ALIGNMENTS.includes(v) ? v : '';
}

function getMobileAlignmentClass(attributes) {
	const align = normalizeMobileAlignment(attributes[ATTR_ALIGN]);
	return align ? `${ALIGN_CLASS_PREFIX}${align}` : '';
}

function getCurrentEditorPostType() {
	const fromStore = select('core/editor')?.getCurrentPostType?.();
	if (fromStore) return fromStore;

	const fromBody = document.body?.className?.match(
		/(?:^|\s)post-type-([a-z0-9_-]+)(?:\s|$)/i,
	)?.[1];
	if (fromBody) return fromBody;

	return new URLSearchParams(window.location.search).get('post_type') || '';
}

function isAllowedPostType(postType) {
	return !ALLOWED_POST_TYPES || ALLOWED_POST_TYPES.includes(postType);
}

function isCurrentEditorPostTypeAllowed() {
	return isAllowedPostType(getCurrentEditorPostType());
}

// blocks.registerBlockType — inject mobile attributes into every block definition.
function withMobileAttributes(settings) {
	if (!settings?.name || !isCurrentEditorPostTypeAllowed()) return settings;

	return {
		...settings,
		attributes: {
			...(settings.attributes || {}),
			[ATTR_CONTENT]:    { type: 'string',  default: '' },
			[ATTR_WIDE]:       { type: 'string',  default: '' },
			[ATTR_ALIGN]:      { type: 'string',  default: '' },
			[ATTR_FONT_SIZE]:  { type: 'string',  default: '' },
			[ATTR_HIDE]:       { type: 'boolean', default: false },
			[ATTR_PAD_TOP]:    { type: 'string',  default: '' },
			[ATTR_PAD_RIGHT]:  { type: 'string',  default: '' },
			[ATTR_PAD_BOTTOM]: { type: 'string',  default: '' },
			[ATTR_PAD_LEFT]:   { type: 'string',  default: '' },
			[ATTR_MAR_TOP]:    { type: 'string',  default: '' },
			[ATTR_MAR_RIGHT]:  { type: 'string',  default: '' },
			[ATTR_MAR_BOTTOM]: { type: 'string',  default: '' },
			[ATTR_MAR_LEFT]:   { type: 'string',  default: '' },
		},
	};
}

const SIZE_HELP = 'px, rem, %, vw, auto. Number only = px.';

// editor.BlockEdit — add "Mobile Attributes" panel to the block inspector.
const withMobileAttributesInspector = createHigherOrderComponent((BlockEdit) => {
	return (props) => {
		const { attributes, setAttributes, isSelected } = props;

		const postType = useSelect((reg) => reg('core/editor')?.getCurrentPostType?.(), []);
		const allowed = !ALLOWED_POST_TYPES || ALLOWED_POST_TYPES.includes(postType);

		if (!isSelected || !allowed) return <BlockEdit {...props} />;

		return (
			<Fragment>
				<BlockEdit {...props} />
				<InspectorControls>
					<PanelBody title="Mobile Attributes" initialOpen={false}>
						<TextControl
							label="Mobile content width"
							help={SIZE_HELP}
							value={attributes[ATTR_CONTENT] || ''}
							onChange={(v) => setAttributes({ [ATTR_CONTENT]: v })}
						/>
						<TextControl
							label="Mobile wide width"
							help={SIZE_HELP}
							value={attributes[ATTR_WIDE] || ''}
							onChange={(v) => setAttributes({ [ATTR_WIDE]: v })}
						/>
						<TextControl
							label="Mobile font size"
							help="px, rem, em. Number only = px."
							value={attributes[ATTR_FONT_SIZE] || ''}
							onChange={(v) => setAttributes({ [ATTR_FONT_SIZE]: v })}
						/>

						<hr style={{ margin: '16px 0' }} />
						<p style={{ fontWeight: 600, marginBottom: '12px' }}>Mobile Padding</p>
						<TextControl label="Top"    help={SIZE_HELP} placeholder="e.g. 20px" value={attributes[ATTR_PAD_TOP]    || ''} onChange={(v) => setAttributes({ [ATTR_PAD_TOP]:    v })} />
						<TextControl label="Right"  help={SIZE_HELP} placeholder="e.g. 20px" value={attributes[ATTR_PAD_RIGHT]  || ''} onChange={(v) => setAttributes({ [ATTR_PAD_RIGHT]:  v })} />
						<TextControl label="Bottom" help={SIZE_HELP} placeholder="e.g. 20px" value={attributes[ATTR_PAD_BOTTOM] || ''} onChange={(v) => setAttributes({ [ATTR_PAD_BOTTOM]: v })} />
						<TextControl label="Left"   help={SIZE_HELP} placeholder="e.g. 20px" value={attributes[ATTR_PAD_LEFT]   || ''} onChange={(v) => setAttributes({ [ATTR_PAD_LEFT]:   v })} />

						<hr style={{ margin: '16px 0' }} />
						<p style={{ fontWeight: 600, marginBottom: '12px' }}>Mobile Margin</p>
						<TextControl label="Top"    help={SIZE_HELP} placeholder="e.g. 20px or auto" value={attributes[ATTR_MAR_TOP]    || ''} onChange={(v) => setAttributes({ [ATTR_MAR_TOP]:    v })} />
						<TextControl label="Right"  help={SIZE_HELP} placeholder="e.g. 20px or auto" value={attributes[ATTR_MAR_RIGHT]  || ''} onChange={(v) => setAttributes({ [ATTR_MAR_RIGHT]:  v })} />
						<TextControl label="Bottom" help={SIZE_HELP} placeholder="e.g. 20px or auto" value={attributes[ATTR_MAR_BOTTOM] || ''} onChange={(v) => setAttributes({ [ATTR_MAR_BOTTOM]: v })} />
						<TextControl label="Left"   help={SIZE_HELP} placeholder="e.g. 20px or auto" value={attributes[ATTR_MAR_LEFT]   || ''} onChange={(v) => setAttributes({ [ATTR_MAR_LEFT]:   v })} />

						<hr style={{ margin: '16px 0' }} />

						<SelectControl
							label="Mobile alignment"
							help="Block alignment on tablet/mobile."
							value={normalizeMobileAlignment(attributes[ATTR_ALIGN])}
							options={MOBILE_ALIGNMENT_OPTIONS}
							onChange={(v) => setAttributes({ [ATTR_ALIGN]: v })}
						/>
						<ToggleControl
							label="Hide on mobile"
							help="Hide this block entirely on mobile devices."
							checked={!!attributes[ATTR_HIDE]}
							onChange={(v) => setAttributes({ [ATTR_HIDE]: v })}
						/>
					</PanelBody>
				</InspectorControls>
			</Fragment>
		);
	};
}, 'withMobileAttributesInspector');

// editor.BlockListBlock — apply CSS vars + classes in editor for live preview.
const withMobileAttributesEditorWrapper = createHigherOrderComponent((BlockListBlock) => {
	return (props) => {
		if (!isCurrentEditorPostTypeAllowed()) return <BlockListBlock {...props} />;

		const cssVars        = getMobileCssVars(props.attributes);
		const alignmentClass = getMobileAlignmentClass(props.attributes);
		const hasManagedClasses = hasManagedMobileClasses(props.className);
		const isHidden       = props.attributes[ATTR_HIDE];

		if (!cssVars && !alignmentClass && !isHidden && !hasManagedClasses) {
			return <BlockListBlock {...props} />;
		}

		const wrapperProps = {
			...(props.wrapperProps || {}),
			style: {
				...(props.wrapperProps?.style || {}),
				...(cssVars || {}),
			},
		};

		return (
			<BlockListBlock
				{...props}
				className={buildManagedMobileClassName(
					props.className,
					props.attributes,
					cssVars || {},
					alignmentClass,
				)}
				wrapperProps={wrapperProps}
			/>
		);
	};
}, 'withMobileAttributesEditorWrapper');

// blocks.getSaveContent.extraProps — persist CSS vars + classes into saved HTML.
function withMobileAttributesSaveProps(extraProps, blockType, attributes) {
	if (!isCurrentEditorPostTypeAllowed()) return extraProps;

	const cssVars        = getMobileCssVars(attributes);
	const alignmentClass = getMobileAlignmentClass(attributes);
	const className      = buildManagedMobileClassName(
		extraProps.className,
		attributes,
		cssVars || {},
		alignmentClass,
	);
	const baseStyle = stripManagedMobileCssVars(extraProps.style);

	return {
		...extraProps,
		className,
		style: { ...baseStyle, ...(cssVars || {}) },
	};
}

addFilter('blocks.registerBlockType',         'bsl/mobile-attributes',                withMobileAttributes);
addFilter('editor.BlockEdit',                 'bsl/mobile-attributes-inspector',      withMobileAttributesInspector);
addFilter('editor.BlockListBlock',            'bsl/mobile-attributes-editor-wrapper', withMobileAttributesEditorWrapper);
addFilter('blocks.getSaveContent.extraProps', 'bsl/mobile-attributes-save-props',     withMobileAttributesSaveProps);
