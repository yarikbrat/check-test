/******/ (() => { // webpackBootstrap
/******/ 	"use strict";
/******/ 	var __webpack_modules__ = ({

/***/ "./resources/editor/modules/block-preview/index.js"
/*!*********************************************************!*\
  !*** ./resources/editor/modules/block-preview/index.js ***!
  \*********************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _wordpress_dom_ready__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @wordpress/dom-ready */ "@wordpress/dom-ready");
/* harmony import */ var _wordpress_dom_ready__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_wordpress_dom_ready__WEBPACK_IMPORTED_MODULE_0__);


// Define constants for namespace and preview image filename
const BLOCK_NAMESPACE = 'baseline';
const PREVIEW_IMAGE_FILENAME = 'preview.webp';

// Cache to store image existence check results and pending promises
const imageCache = new Map();
const pendingPromises = new Map();

// Debounce utility to limit handler execution
function debounce(func, wait) {
  let timeout;
  return function (...args) {
    clearTimeout(timeout);
    timeout = setTimeout(() => func.apply(this, args), wait);
  };
}
_wordpress_dom_ready__WEBPACK_IMPORTED_MODULE_0___default()(() => {
  // Debounced handler to prevent rapid repeated calls
  const handleMouseOver = debounce(e => {
    // Get the preview container element
    const previewContainer = document.querySelector('.block-editor-inserter__preview-content-missing');
    if (!previewContainer) {
      return;
    }

    // Check if the mouse is over a block item
    const hoveredBlock = e.target.closest('.block-editor-block-types-list__item');
    if (!hoveredBlock) {
      return;
    }

    // Extract block classes and find the one matching the namespace
    const blockClasses = hoveredBlock.className.split(' ');
    const blockClassPrefix = `editor-block-list-item-${BLOCK_NAMESPACE}-`;
    const blockClass = blockClasses.find(cls => cls.startsWith(blockClassPrefix));
    if (!blockClass) {
      return;
    }

    // Extract the block name by removing the prefix
    const blockName = blockClass.replace(blockClassPrefix, '');
    const blockData = wp.data.select('core/blocks').getBlockType(`${BLOCK_NAMESPACE}/${blockName}`);

    // Construct image URL from a block path
    let imageUrl = '';
    if (blockData.path) {
      const wpContentIndex = blockData.path.indexOf('wp-content');
      if (wpContentIndex !== -1) {
        const relativePath = blockData.path.substring(wpContentIndex);
        imageUrl = `${window.location.origin}/${relativePath}/${PREVIEW_IMAGE_FILENAME}`;
      }
    }
    if (imageUrl) {
      // Check cache for an existing result
      if (imageCache.has(imageUrl)) {
        const isImageValid = imageCache.get(imageUrl);
        if (isImageValid) {
          applyImageStyles(previewContainer, imageUrl);
        } else {
          resetImageStyles(previewContainer);
        }
        return;
      }

      // Check if a fetch is already pending for this URL
      if (pendingPromises.has(imageUrl)) {
        // Await the existing promise
        pendingPromises.get(imageUrl).then(() => {
          const isImageValid = imageCache.get(imageUrl);
          if (isImageValid) {
            applyImageStyles(previewContainer, imageUrl);
          } else {
            resetImageStyles(previewContainer);
          }
        });
        return;
      }

      // Start a new fetch and store the promise
      const fetchPromise = fetch(imageUrl, {
        method: 'HEAD'
      }).then(response => {
        const isImageValid = response.ok;
        imageCache.set(imageUrl, isImageValid); // Store result in cache
        pendingPromises.delete(imageUrl); // Clear pending promise
        if (isImageValid) {
          applyImageStyles(previewContainer, imageUrl);
        } else {
          resetImageStyles(previewContainer);
        }
      }).catch(() => {
        imageCache.set(imageUrl, false); // Cache as invalid on error
        pendingPromises.delete(imageUrl); // Clear pending promise
        resetImageStyles(previewContainer);
      });
      pendingPromises.set(imageUrl, fetchPromise);
    } else {
      resetImageStyles(previewContainer);
    }
  }, 100); // Debounce with 100ms delay

  // Attach debounced handler to mouseover event
  document.addEventListener('mouseover', handleMouseOver);

  // Apply image styles to the preview container
  function applyImageStyles(container, imageUrl) {
    container.style.background = `url(${imageUrl}) no-repeat center`;
    container.style.backgroundSize = 'contain';
    container.style.fontSize = '0px';
  }

  // Reset preview container styles
  function resetImageStyles(container) {
    container.style.background = '';
    container.style.backgroundSize = '';
    container.style.fontSize = '';
  }
});

/***/ },

/***/ "./resources/editor/modules/core-block-customization/index.js"
/*!********************************************************************!*\
  !*** ./resources/editor/modules/core-block-customization/index.js ***!
  \********************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _spacer__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./spacer */ "./resources/editor/modules/core-block-customization/spacer.js");
/**
 * Component to add custom attributes and controls to core blocks.
 */

// core/spacer


/***/ },

/***/ "./resources/editor/modules/core-block-customization/spacer.js"
/*!*********************************************************************!*\
  !*** ./resources/editor/modules/core-block-customization/spacer.js ***!
  \*********************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _wordpress_hooks__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @wordpress/hooks */ "@wordpress/hooks");
/* harmony import */ var _wordpress_hooks__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_wordpress_hooks__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _wordpress_compose__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! @wordpress/compose */ "@wordpress/compose");
/* harmony import */ var _wordpress_compose__WEBPACK_IMPORTED_MODULE_1___default = /*#__PURE__*/__webpack_require__.n(_wordpress_compose__WEBPACK_IMPORTED_MODULE_1__);
/* harmony import */ var _wordpress_element__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! @wordpress/element */ "@wordpress/element");
/* harmony import */ var _wordpress_element__WEBPACK_IMPORTED_MODULE_2___default = /*#__PURE__*/__webpack_require__.n(_wordpress_element__WEBPACK_IMPORTED_MODULE_2__);
/* harmony import */ var _wordpress_components__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! @wordpress/components */ "@wordpress/components");
/* harmony import */ var _wordpress_components__WEBPACK_IMPORTED_MODULE_3___default = /*#__PURE__*/__webpack_require__.n(_wordpress_components__WEBPACK_IMPORTED_MODULE_3__);
/* harmony import */ var _wordpress_block_editor__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! @wordpress/block-editor */ "@wordpress/block-editor");
/* harmony import */ var _wordpress_block_editor__WEBPACK_IMPORTED_MODULE_4___default = /*#__PURE__*/__webpack_require__.n(_wordpress_block_editor__WEBPACK_IMPORTED_MODULE_4__);
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! react/jsx-runtime */ "react/jsx-runtime");
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_5___default = /*#__PURE__*/__webpack_require__.n(react_jsx_runtime__WEBPACK_IMPORTED_MODULE_5__);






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
          default: false
        },
        mobileHeight: {
          type: 'number',
          default: 40
        }
      });
    }
  }
  return settings;
}
(0,_wordpress_hooks__WEBPACK_IMPORTED_MODULE_0__.addFilter)('blocks.registerBlockType', 'baseline/spacer-custom-attribute', addSpacerAttribute);

/**
 * Add advanced controls to spacer block in inspector.
 *
 * @param {Function} BlockEdit - Original BlockEdit component
 * @returns {Function} Enhanced BlockEdit component
 */
const spacerAdvancedControls = (0,_wordpress_compose__WEBPACK_IMPORTED_MODULE_1__.createHigherOrderComponent)(BlockEdit => {
  return props => {
    const {
      attributes,
      setAttributes,
      isSelected
    } = props;
    return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_5__.jsxs)(_wordpress_element__WEBPACK_IMPORTED_MODULE_2__.Fragment, {
      children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_5__.jsx)(BlockEdit, {
        ...props
      }), ' ', isSelected && props.name === 'core/spacer' && /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_5__.jsxs)(_wordpress_block_editor__WEBPACK_IMPORTED_MODULE_4__.InspectorControls, {
        children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_5__.jsxs)(_wordpress_components__WEBPACK_IMPORTED_MODULE_3__.PanelBody, {
          title: "Responsive",
          children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_5__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_3__.ToggleControl, {
            label: "Hide on mobile",
            checked: !!attributes.hideOnMobile,
            onChange: newVal => setAttributes({
              hideOnMobile: newVal
            })
          }), ' ', !attributes.hideOnMobile && /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_5__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_3__.RangeControl, {
            label: "Mobile height (px)",
            value: attributes.mobileHeight,
            onChange: newVal => setAttributes({
              mobileHeight: newVal
            }),
            min: 0,
            max: 400,
            step: 1,
            help: "Overrides spacer height on mobile devices"
          }), ' ']
        }), ' ']
      }), ' ']
    });
  };
}, 'spacerAdvancedControls');
(0,_wordpress_hooks__WEBPACK_IMPORTED_MODULE_0__.addFilter)('editor.BlockEdit', 'baseline/spacer-advanced-control', spacerAdvancedControls);

/**
 * Apply custom classes and styles to spacer block on save.
 *
 * @param {Object} extraProps - Block props
 * @param {Object} blockType - Block type
 * @param {Object} attributes - Block attributes
 * @returns {Object} Modified props
 */
function spacerApplyExtraClass(extraProps, blockType, attributes) {
  const {
    hideOnMobile,
    mobileHeight
  } = attributes;
  if (typeof hideOnMobile !== 'undefined' && hideOnMobile) {
    extraProps.className = extraProps.className + ' hide-on-mobile';
  }
  if (typeof mobileHeight !== 'undefined' && mobileHeight) {
    extraProps.style = {
      ...(extraProps.style || {}),
      '--spacer-mobile-height': mobileHeight + 'px'
    };
  }
  return extraProps;
}
(0,_wordpress_hooks__WEBPACK_IMPORTED_MODULE_0__.addFilter)('blocks.getSaveContent.extraProps', 'baseline/spacer-apply-class', spacerApplyExtraClass);

/***/ },

/***/ "./resources/editor/modules/disable-core-block-controls/index.js"
/*!***********************************************************************!*\
  !*** ./resources/editor/modules/disable-core-block-controls/index.js ***!
  \***********************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _wordpress_hooks__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @wordpress/hooks */ "@wordpress/hooks");
/* harmony import */ var _wordpress_hooks__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_wordpress_hooks__WEBPACK_IMPORTED_MODULE_0__);


/**
 * Component to disable unwanted controls from core blocks
 */

function removeUnwantedSupport(settings, name) {
  // For image blocks, remove crop and resize
  if (name === 'core/image') {
    settings = {
      ...settings,
      usesContext: settings.usesContext.filter(contextName => contextName !== 'allowResize' || contextName !== 'imageCrop')
    };
  }

  // For other blocks, remove unwanted supports
  const blocks = ['core/image', 'core/paragraph', 'core/list', 'core/list-item', 'core/table', 'core/quote', 'core/footnotes', 'core/separator'];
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
      shadow: false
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
      shadow: false
    };

    // Removes any predefined block styles
    delete settings.styles;
  }
  return settings;
}

// Apply the filter to modify settings for specific blocks
(0,_wordpress_hooks__WEBPACK_IMPORTED_MODULE_0__.addFilter)('blocks.registerBlockType', 'baseline/disable-core-block-controls', removeUnwantedSupport);

/***/ },

/***/ "./resources/editor/modules/disable-links-inside-editor/index.jsx"
/*!************************************************************************!*\
  !*** ./resources/editor/modules/disable-links-inside-editor/index.jsx ***!
  \************************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _wordpress_hooks__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @wordpress/hooks */ "@wordpress/hooks");
/* harmony import */ var _wordpress_hooks__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_wordpress_hooks__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _wordpress_element__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! @wordpress/element */ "@wordpress/element");
/* harmony import */ var _wordpress_element__WEBPACK_IMPORTED_MODULE_1___default = /*#__PURE__*/__webpack_require__.n(_wordpress_element__WEBPACK_IMPORTED_MODULE_1__);
/* harmony import */ var _wordpress_data__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! @wordpress/data */ "@wordpress/data");
/* harmony import */ var _wordpress_data__WEBPACK_IMPORTED_MODULE_2___default = /*#__PURE__*/__webpack_require__.n(_wordpress_data__WEBPACK_IMPORTED_MODULE_2__);
/* harmony import */ var _wordpress_notices__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! @wordpress/notices */ "@wordpress/notices");
/* harmony import */ var _wordpress_notices__WEBPACK_IMPORTED_MODULE_3___default = /*#__PURE__*/__webpack_require__.n(_wordpress_notices__WEBPACK_IMPORTED_MODULE_3__);
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! react/jsx-runtime */ "react/jsx-runtime");
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_4___default = /*#__PURE__*/__webpack_require__.n(react_jsx_runtime__WEBPACK_IMPORTED_MODULE_4__);





/**
 * Component to disable link clicks inside the block editor.
 * Works even if the editor is rendered inside an iframe.
 *
 * @param {Function} BlockEdit - Original BlockEdit component.
 * @returns {Function} Enhanced BlockEdit component.
 */

const index = BlockEdit => {
  return props => {
    const {
      createWarningNotice
    } = (0,_wordpress_data__WEBPACK_IMPORTED_MODULE_2__.useDispatch)(_wordpress_notices__WEBPACK_IMPORTED_MODULE_3__.store);
    (0,_wordpress_element__WEBPACK_IMPORTED_MODULE_1__.useLayoutEffect)(() => {
      const frame = requestAnimationFrame(() => {
        // Find the iframe where the block editor lives
        const editorIframe = document.querySelector('iframe[name="editor-canvas"]');
        if (!editorIframe || !editorIframe.contentDocument) return;

        // Query the block's DOM element inside the iframe using its clientId
        const iframeDoc = editorIframe.contentDocument;
        const container = iframeDoc.querySelector(`[data-block="${props.clientId}"]`);
        if (!container) return;

        /**
         * Handles click events inside the block.
         * Prevents link navigation and shows a warning.
         *
         * @param {MouseEvent} e
         */
        const clickHandler = e => {
          const link = e.target.closest('a');
          if (link && container.contains(link)) {
            const hasRichTextBoundary = link.dataset.richTextFormatBoundary || Array.from(link.querySelectorAll('*')).some(child => child.dataset.richTextFormatBoundary);
            if (!hasRichTextBoundary) {
              e.preventDefault();
              createWarningNotice('Links are disabled in the editor.', {
                type: 'snackbar'
              }).then();
            }
          }
        };
        container.addEventListener('click', clickHandler);

        // Cleanup on unmount
        return () => {
          container.removeEventListener('click', clickHandler);
          cancelAnimationFrame(frame);
        };
      });
      return () => cancelAnimationFrame(frame);
    }, [props.clientId]);
    return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_4__.jsx)(BlockEdit, {
      ...props
    });
  };
};
(0,_wordpress_hooks__WEBPACK_IMPORTED_MODULE_0__.addFilter)('editor.BlockEdit', 'baseline/aria-disabled-links', index);

/***/ },

/***/ "./resources/editor/modules/disable-stretchy/index.js"
/*!************************************************************!*\
  !*** ./resources/editor/modules/disable-stretchy/index.js ***!
  \************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _wordpress_dom_ready__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @wordpress/dom-ready */ "@wordpress/dom-ready");
/* harmony import */ var _wordpress_dom_ready__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_wordpress_dom_ready__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _wordpress_blocks__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! @wordpress/blocks */ "@wordpress/blocks");
/* harmony import */ var _wordpress_blocks__WEBPACK_IMPORTED_MODULE_1___default = /*#__PURE__*/__webpack_require__.n(_wordpress_blocks__WEBPACK_IMPORTED_MODULE_1__);



/**
 * Component to remove stretchy variations from core blocks released in WordPress 6.9
 */
_wordpress_dom_ready__WEBPACK_IMPORTED_MODULE_0___default()(() => {
  (0,_wordpress_blocks__WEBPACK_IMPORTED_MODULE_1__.unregisterBlockVariation)('core/paragraph', 'stretchy-paragraph');
  (0,_wordpress_blocks__WEBPACK_IMPORTED_MODULE_1__.unregisterBlockVariation)('core/heading', 'stretchy-heading');
});

/***/ },

/***/ "./resources/editor/modules/format-underline/index.js"
/*!************************************************************!*\
  !*** ./resources/editor/modules/format-underline/index.js ***!
  \************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _wordpress_rich_text__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @wordpress/rich-text */ "@wordpress/rich-text");
/* harmony import */ var _wordpress_rich_text__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_wordpress_rich_text__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _wordpress_block_editor__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! @wordpress/block-editor */ "@wordpress/block-editor");
/* harmony import */ var _wordpress_block_editor__WEBPACK_IMPORTED_MODULE_1___default = /*#__PURE__*/__webpack_require__.n(_wordpress_block_editor__WEBPACK_IMPORTED_MODULE_1__);
/* harmony import */ var _wordpress_data__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! @wordpress/data */ "@wordpress/data");
/* harmony import */ var _wordpress_data__WEBPACK_IMPORTED_MODULE_2___default = /*#__PURE__*/__webpack_require__.n(_wordpress_data__WEBPACK_IMPORTED_MODULE_2__);
/* harmony import */ var _wordpress_element__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! @wordpress/element */ "@wordpress/element");
/* harmony import */ var _wordpress_element__WEBPACK_IMPORTED_MODULE_3___default = /*#__PURE__*/__webpack_require__.n(_wordpress_element__WEBPACK_IMPORTED_MODULE_3__);




const TYPE = 'baseline/underline';
const TITLE = 'Underline';

/**
 * Register custom inline format: Underline
 */
(0,_wordpress_rich_text__WEBPACK_IMPORTED_MODULE_0__.registerFormatType)(TYPE, {
  title: 'Underline',
  tagName: 'span',
  className: 'underline',
  attributes: {
    class: 'class'
  },
  edit({
    isActive,
    value,
    onChange
  }) {
    const selectedBlock = (0,_wordpress_data__WEBPACK_IMPORTED_MODULE_2__.select)('core/block-editor').getSelectedBlock();
    if (!selectedBlock || selectedBlock.name !== 'core/paragraph') {
      return null;
    }
    return (0,_wordpress_element__WEBPACK_IMPORTED_MODULE_3__.createElement)(_wordpress_block_editor__WEBPACK_IMPORTED_MODULE_1__.RichTextToolbarButton, {
      icon: 'editor-underline',
      title: TITLE,
      isActive,
      onClick: () => {
        onChange((0,_wordpress_rich_text__WEBPACK_IMPORTED_MODULE_0__.toggleFormat)(value, {
          type: TYPE,
          attributes: {
            class: 'underline'
          }
        }));
      }
    });
  }
});

/***/ },

/***/ "./resources/editor/modules/link-popover/index.jsx"
/*!*********************************************************!*\
  !*** ./resources/editor/modules/link-popover/index.jsx ***!
  \*********************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _wordpress_rich_text__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @wordpress/rich-text */ "@wordpress/rich-text");
/* harmony import */ var _wordpress_rich_text__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_wordpress_rich_text__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _wordpress_block_editor__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! @wordpress/block-editor */ "@wordpress/block-editor");
/* harmony import */ var _wordpress_block_editor__WEBPACK_IMPORTED_MODULE_1___default = /*#__PURE__*/__webpack_require__.n(_wordpress_block_editor__WEBPACK_IMPORTED_MODULE_1__);
/* harmony import */ var _wordpress_element__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! @wordpress/element */ "@wordpress/element");
/* harmony import */ var _wordpress_element__WEBPACK_IMPORTED_MODULE_2___default = /*#__PURE__*/__webpack_require__.n(_wordpress_element__WEBPACK_IMPORTED_MODULE_2__);
/* harmony import */ var _wordpress_components__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! @wordpress/components */ "@wordpress/components");
/* harmony import */ var _wordpress_components__WEBPACK_IMPORTED_MODULE_3___default = /*#__PURE__*/__webpack_require__.n(_wordpress_components__WEBPACK_IMPORTED_MODULE_3__);
/* harmony import */ var _wordpress_data__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! @wordpress/data */ "@wordpress/data");
/* harmony import */ var _wordpress_data__WEBPACK_IMPORTED_MODULE_4___default = /*#__PURE__*/__webpack_require__.n(_wordpress_data__WEBPACK_IMPORTED_MODULE_4__);
/* harmony import */ var _wordpress_dom_ready__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! @wordpress/dom-ready */ "@wordpress/dom-ready");
/* harmony import */ var _wordpress_dom_ready__WEBPACK_IMPORTED_MODULE_5___default = /*#__PURE__*/__webpack_require__.n(_wordpress_dom_ready__WEBPACK_IMPORTED_MODULE_5__);
/* harmony import */ var _link_popover_css__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__(/*! ./link-popover.css */ "./resources/editor/modules/link-popover/link-popover.css");
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_7__ = __webpack_require__(/*! react/jsx-runtime */ "react/jsx-runtime");
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_7___default = /*#__PURE__*/__webpack_require__.n(react_jsx_runtime__WEBPACK_IMPORTED_MODULE_7__);








/**
 * Link component
 */

// List of allowed where the link can be added

const ALLOWED_BLOCKS = ['core/paragraph', 'core/heading', 'core/list-item'];

// List of link types
const LINK_TYPES = [{
  label: 'Button',
  value: 'button'
}, {
  label: 'Link',
  value: 'link'
}];

// List of button colors
const BUTTON_COLORS = [{
  label: 'None',
  value: ''
}, {
  label: 'Primary',
  value: 'btn-primary'
}];
_wordpress_dom_ready__WEBPACK_IMPORTED_MODULE_5___default()(() => {
  const formatType = wp.data.select('core/rich-text').getFormatType('core/link');
  if (formatType) {
    (0,_wordpress_rich_text__WEBPACK_IMPORTED_MODULE_0__.unregisterFormatType)('core/link');
  }
  (0,_wordpress_rich_text__WEBPACK_IMPORTED_MODULE_0__.registerFormatType)('core/link', {
    title: 'Link',
    tagName: 'a',
    className: null,
    attributes: {
      rel: 'rel',
      url: 'href',
      target: 'target',
      class: 'class'
    },
    edit({
      isActive,
      activeAttributes,
      value,
      onChange
    }) {
      const selectedBlock = (0,_wordpress_data__WEBPACK_IMPORTED_MODULE_4__.useSelect)(select => {
        return select('core/block-editor').getSelectedBlock();
      }, []);
      if (selectedBlock && !ALLOWED_BLOCKS.includes(selectedBlock.name)) {
        return null;
      }
      const [isAddingLink, setIsAddingLink] = (0,_wordpress_element__WEBPACK_IMPORTED_MODULE_2__.useState)(false);
      const [url, setUrl] = (0,_wordpress_element__WEBPACK_IMPORTED_MODULE_2__.useState)(activeAttributes.url || '');
      const parseClass = (classAttr = '') => {
        // If classAttr is undefined or null, return default values
        if (!classAttr) {
          return {
            type: 'button',
            color: '',
            linkColor: ''
          };
        }
        const classList = classAttr.split(' ').filter(Boolean);
        let type = 'button';
        if (classList.includes('baseline-link') && !classList.includes('blue-arrow-link')) type = 'link';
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
        return {
          type,
          color,
          linkColor
        };
      };
      const initial = parseClass(activeAttributes.class || '');
      const [linkType, setLinkType] = (0,_wordpress_element__WEBPACK_IMPORTED_MODULE_2__.useState)(initial.type);
      const [buttonColor, setButtonColor] = (0,_wordpress_element__WEBPACK_IMPORTED_MODULE_2__.useState)(initial.color);
      const [linkColor, setLinkColor] = (0,_wordpress_element__WEBPACK_IMPORTED_MODULE_2__.useState)(initial.linkColor);
      const [nofollow, setNofollow] = (0,_wordpress_element__WEBPACK_IMPORTED_MODULE_2__.useState)(activeAttributes.rel?.includes('nofollow') || false);
      const [openInNewTab, setOpenInNewTab] = (0,_wordpress_element__WEBPACK_IMPORTED_MODULE_2__.useState)(activeAttributes.target === '_blank' || false);
      const [relNoRefNoOp, setRelNoRefNoOp] = (0,_wordpress_element__WEBPACK_IMPORTED_MODULE_2__.useState)(activeAttributes.rel?.includes('noopener noreferrer') || false);
      const [showAdvancedOptions, setShowAdvancedOptions] = (0,_wordpress_element__WEBPACK_IMPORTED_MODULE_2__.useState)(false);
      (0,_wordpress_element__WEBPACK_IMPORTED_MODULE_2__.useEffect)(() => {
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
          target: openInNewTab ? '_blank' : '_self'
        };
        newAttributes.class = buildClassName();
        try {
          const newValue = (0,_wordpress_rich_text__WEBPACK_IMPORTED_MODULE_0__.applyFormat)(value, {
            type: 'core/link',
            attributes: newAttributes
          });
          onChange(newValue);
        } catch (e) {
          console.error('Error applying format:', e);
        }
        setIsAddingLink(false);
      };
      const removeLink = () => {
        onChange((0,_wordpress_rich_text__WEBPACK_IMPORTED_MODULE_0__.removeFormat)(value, 'core/link'));
        setIsAddingLink(false);
      };
      const toggleAdvancedOptions = () => {
        setShowAdvancedOptions(!showAdvancedOptions);
      };
      return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_7__.jsxs)(react_jsx_runtime__WEBPACK_IMPORTED_MODULE_7__.Fragment, {
        children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_7__.jsx)(_wordpress_block_editor__WEBPACK_IMPORTED_MODULE_1__.BlockControls, {
          children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_7__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_3__.ToolbarGroup, {
            children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_7__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_3__.ToolbarButton, {
              icon: "admin-links",
              title: "Link Options",
              isActive: isActive,
              onClick: togglePopover,
              className: "baseline-link-button"
            })
          })
        }), isAddingLink && /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_7__.jsx)(_wordpress_block_editor__WEBPACK_IMPORTED_MODULE_1__.URLPopover, {
          onClose: closePopover,
          className: "baseline-link-popover",
          placement: "left-start",
          children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_7__.jsxs)("div", {
            className: "baseline-link-controls",
            children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_7__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_3__.TextControl, {
              label: "URL",
              value: url,
              onChange: newUrl => setUrl(newUrl),
              __next40pxDefaultSize: true,
              __nextHasNoMarginBottom: true
            }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_7__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_3__.SelectControl, {
              label: "Link Type",
              value: linkType,
              options: LINK_TYPES,
              onChange: setLinkType,
              __next40pxDefaultSize: true,
              __nextHasNoMarginBottom: true
            }), linkType === 'button' && /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_7__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_3__.SelectControl, {
              label: "Button color",
              value: buttonColor,
              options: BUTTON_COLORS,
              onChange: setButtonColor,
              __next40pxDefaultSize: true,
              __nextHasNoMarginBottom: true
            }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_7__.jsxs)(_wordpress_components__WEBPACK_IMPORTED_MODULE_3__.Button, {
              onClick: toggleAdvancedOptions,
              "aria-expanded": showAdvancedOptions,
              "aria-controls": "advanced-options",
              className: "advanced-options-button",
              children: ["Advanced options ", showAdvancedOptions ? '▲' : '▼']
            }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_7__.jsxs)("div", {
              id: "advanced-options",
              className: `advanced-options ${showAdvancedOptions ? 'expanded' : 'collapsed'}`,
              children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_7__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_3__.ToggleControl, {
                label: "Open in new tab",
                checked: openInNewTab,
                onChange: setOpenInNewTab,
                __nextHasNoMarginBottom: true
              }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_7__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_3__.ToggleControl, {
                label: "Add \"nofollow\"",
                checked: nofollow,
                onChange: setNofollow,
                __nextHasNoMarginBottom: true
              }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_7__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_3__.ToggleControl, {
                label: "Add \"noopener noreferrer\"",
                checked: relNoRefNoOp,
                onChange: setRelNoRefNoOp,
                __nextHasNoMarginBottom: true
              })]
            }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_7__.jsxs)("div", {
              className: "baseline-link-buttons",
              children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_7__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_3__.Button, {
                isPrimary: true,
                onClick: addLink,
                children: "Update Link"
              }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_7__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_3__.Button, {
                isDestructive: true,
                onClick: removeLink,
                className: "baseline-link-remove",
                children: "Remove Link"
              })]
            })]
          })
        })]
      });
    }
  });
});

/***/ },

/***/ "./resources/editor/modules/mobile-attributes/index.js"
/*!*************************************************************!*\
  !*** ./resources/editor/modules/mobile-attributes/index.js ***!
  \*************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _wordpress_block_editor__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @wordpress/block-editor */ "@wordpress/block-editor");
/* harmony import */ var _wordpress_block_editor__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_wordpress_block_editor__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _wordpress_compose__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! @wordpress/compose */ "@wordpress/compose");
/* harmony import */ var _wordpress_compose__WEBPACK_IMPORTED_MODULE_1___default = /*#__PURE__*/__webpack_require__.n(_wordpress_compose__WEBPACK_IMPORTED_MODULE_1__);
/* harmony import */ var _wordpress_components__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! @wordpress/components */ "@wordpress/components");
/* harmony import */ var _wordpress_components__WEBPACK_IMPORTED_MODULE_2___default = /*#__PURE__*/__webpack_require__.n(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__);
/* harmony import */ var _wordpress_data__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! @wordpress/data */ "@wordpress/data");
/* harmony import */ var _wordpress_data__WEBPACK_IMPORTED_MODULE_3___default = /*#__PURE__*/__webpack_require__.n(_wordpress_data__WEBPACK_IMPORTED_MODULE_3__);
/* harmony import */ var _wordpress_element__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! @wordpress/element */ "@wordpress/element");
/* harmony import */ var _wordpress_element__WEBPACK_IMPORTED_MODULE_4___default = /*#__PURE__*/__webpack_require__.n(_wordpress_element__WEBPACK_IMPORTED_MODULE_4__);
/* harmony import */ var _wordpress_hooks__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! @wordpress/hooks */ "@wordpress/hooks");
/* harmony import */ var _wordpress_hooks__WEBPACK_IMPORTED_MODULE_5___default = /*#__PURE__*/__webpack_require__.n(_wordpress_hooks__WEBPACK_IMPORTED_MODULE_5__);
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__(/*! react/jsx-runtime */ "react/jsx-runtime");
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6___default = /*#__PURE__*/__webpack_require__.n(react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__);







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
const ATTR_CONTENT = 'bslMobileContentWidth';
const ATTR_WIDE = 'bslMobileWideWidth';
const ATTR_ALIGN = 'bslMobileAlignment';
const ATTR_FONT_SIZE = 'bslMobileFontSize';
const ATTR_HIDE = 'bslHideOnMobile';
const ATTR_PAD_TOP = 'bslMobilePaddingTop';
const ATTR_PAD_RIGHT = 'bslMobilePaddingRight';
const ATTR_PAD_BOTTOM = 'bslMobilePaddingBottom';
const ATTR_PAD_LEFT = 'bslMobilePaddingLeft';
const ATTR_MAR_TOP = 'bslMobileMarginTop';
const ATTR_MAR_RIGHT = 'bslMobileMarginRight';
const ATTR_MAR_BOTTOM = 'bslMobileMarginBottom';
const ATTR_MAR_LEFT = 'bslMobileMarginLeft';
const RESPONSIVE_CLASS = 'has-bsl-mobile-width';
const RESPONSIVE_FONT_CLASS = 'has-bsl-mobile-font-size';
const HIDE_MOBILE_CLASS = 'bsl-hide-on-mobile';
const ALIGN_CLASS_PREFIX = 'has-bsl-mobile-align-';
const PAD_TOP_CLASS = 'has-bsl-mobile-pad-top';
const PAD_RIGHT_CLASS = 'has-bsl-mobile-pad-right';
const PAD_BOTTOM_CLASS = 'has-bsl-mobile-pad-bottom';
const PAD_LEFT_CLASS = 'has-bsl-mobile-pad-left';
const MAR_TOP_CLASS = 'has-bsl-mobile-mar-top';
const MAR_RIGHT_CLASS = 'has-bsl-mobile-mar-right';
const MAR_BOTTOM_CLASS = 'has-bsl-mobile-mar-bottom';
const MAR_LEFT_CLASS = 'has-bsl-mobile-mar-left';
const NUMERIC_PATTERN = /^\d+(\.\d+)?$/;
const SIZE_WITH_UNIT_PATTERN = /^\d+(\.\d+)?\s*(px|rem|em|vw|vh|%)$/i;
const ALLOWED_ALIGNMENTS = ['left', 'center', 'right'];
const MOBILE_ALIGNMENT_OPTIONS = [{
  label: 'Default',
  value: ''
}, {
  label: 'Left',
  value: 'left'
}, {
  label: 'Center',
  value: 'center'
}, {
  label: 'Right',
  value: 'right'
}];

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
  const num = v.replace(/\s*(px|rem|em|vw|vh|%)$/i, '');
  const unit = match[2].toLowerCase();
  return `${num}${unit}`;
}
function appendClassName(className, cls) {
  const classes = String(className || '').split(/\s+/).filter(Boolean);
  if (!classes.includes(cls)) classes.push(cls);
  return classes.join(' ');
}
function stripManagedMobileClasses(className) {
  return String(className || '').split(/\s+/).filter(Boolean).filter(t => t !== RESPONSIVE_CLASS && t !== RESPONSIVE_FONT_CLASS && t !== HIDE_MOBILE_CLASS && t !== PAD_TOP_CLASS && t !== PAD_RIGHT_CLASS && t !== PAD_BOTTOM_CLASS && t !== PAD_LEFT_CLASS && t !== MAR_TOP_CLASS && t !== MAR_RIGHT_CLASS && t !== MAR_BOTTOM_CLASS && t !== MAR_LEFT_CLASS && !t.startsWith(ALIGN_CLASS_PREFIX)).join(' ');
}
function hasManagedMobileClasses(className) {
  return String(className || '').split(/\s+/).filter(Boolean).some(t => t === RESPONSIVE_CLASS || t === RESPONSIVE_FONT_CLASS || t === HIDE_MOBILE_CLASS || t === PAD_TOP_CLASS || t === PAD_RIGHT_CLASS || t === PAD_BOTTOM_CLASS || t === PAD_LEFT_CLASS || t === MAR_TOP_CLASS || t === MAR_RIGHT_CLASS || t === MAR_BOTTOM_CLASS || t === MAR_LEFT_CLASS || t.startsWith(ALIGN_CLASS_PREFIX));
}
function buildManagedMobileClassName(className, attributes, cssVars, alignmentClass) {
  let next = stripManagedMobileClasses(className);
  if (cssVars['--bsl-mobile-content-width'] || cssVars['--bsl-mobile-wide-width']) {
    next = appendClassName(next, RESPONSIVE_CLASS);
  }
  if (cssVars['--bsl-mobile-font-size']) next = appendClassName(next, RESPONSIVE_FONT_CLASS);
  if (cssVars['--bsl-mobile-padding-top']) next = appendClassName(next, PAD_TOP_CLASS);
  if (cssVars['--bsl-mobile-padding-right']) next = appendClassName(next, PAD_RIGHT_CLASS);
  if (cssVars['--bsl-mobile-padding-bottom']) next = appendClassName(next, PAD_BOTTOM_CLASS);
  if (cssVars['--bsl-mobile-padding-left']) next = appendClassName(next, PAD_LEFT_CLASS);
  if (cssVars['--bsl-mobile-margin-top']) next = appendClassName(next, MAR_TOP_CLASS);
  if (cssVars['--bsl-mobile-margin-right']) next = appendClassName(next, MAR_RIGHT_CLASS);
  if (cssVars['--bsl-mobile-margin-bottom']) next = appendClassName(next, MAR_BOTTOM_CLASS);
  if (cssVars['--bsl-mobile-margin-left']) next = appendClassName(next, MAR_LEFT_CLASS);
  if (alignmentClass) next = appendClassName(next, alignmentClass);
  if (attributes[ATTR_HIDE]) next = appendClassName(next, HIDE_MOBILE_CLASS);
  return next;
}
function stripManagedMobileCssVars(style) {
  if (!style) return {};
  const s = {
    ...style
  };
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
  const wideWidth = normalizeSizeValue(attributes[ATTR_WIDE]);
  const fontSize = normalizeSizeValue(attributes[ATTR_FONT_SIZE]);
  const padTop = normalizeSizeValue(attributes[ATTR_PAD_TOP]);
  const padRight = normalizeSizeValue(attributes[ATTR_PAD_RIGHT]);
  const padBottom = normalizeSizeValue(attributes[ATTR_PAD_BOTTOM]);
  const padLeft = normalizeSizeValue(attributes[ATTR_PAD_LEFT]);
  const marTop = normalizeSizeValue(attributes[ATTR_MAR_TOP]);
  const marRight = normalizeSizeValue(attributes[ATTR_MAR_RIGHT]);
  const marBottom = normalizeSizeValue(attributes[ATTR_MAR_BOTTOM]);
  const marLeft = normalizeSizeValue(attributes[ATTR_MAR_LEFT]);
  if (!contentWidth && !wideWidth && !fontSize && !padTop && !padRight && !padBottom && !padLeft && !marTop && !marRight && !marBottom && !marLeft) {
    return null;
  }
  const vars = {};
  if (contentWidth) vars['--bsl-mobile-content-width'] = contentWidth;
  if (wideWidth) vars['--bsl-mobile-wide-width'] = wideWidth;
  if (fontSize) vars['--bsl-mobile-font-size'] = fontSize;
  if (padTop) vars['--bsl-mobile-padding-top'] = padTop;
  if (padRight) vars['--bsl-mobile-padding-right'] = padRight;
  if (padBottom) vars['--bsl-mobile-padding-bottom'] = padBottom;
  if (padLeft) vars['--bsl-mobile-padding-left'] = padLeft;
  if (marTop) vars['--bsl-mobile-margin-top'] = marTop;
  if (marRight) vars['--bsl-mobile-margin-right'] = marRight;
  if (marBottom) vars['--bsl-mobile-margin-bottom'] = marBottom;
  if (marLeft) vars['--bsl-mobile-margin-left'] = marLeft;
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
  const fromStore = (0,_wordpress_data__WEBPACK_IMPORTED_MODULE_3__.select)('core/editor')?.getCurrentPostType?.();
  if (fromStore) return fromStore;
  const fromBody = document.body?.className?.match(/(?:^|\s)post-type-([a-z0-9_-]+)(?:\s|$)/i)?.[1];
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
      [ATTR_CONTENT]: {
        type: 'string',
        default: ''
      },
      [ATTR_WIDE]: {
        type: 'string',
        default: ''
      },
      [ATTR_ALIGN]: {
        type: 'string',
        default: ''
      },
      [ATTR_FONT_SIZE]: {
        type: 'string',
        default: ''
      },
      [ATTR_HIDE]: {
        type: 'boolean',
        default: false
      },
      [ATTR_PAD_TOP]: {
        type: 'string',
        default: ''
      },
      [ATTR_PAD_RIGHT]: {
        type: 'string',
        default: ''
      },
      [ATTR_PAD_BOTTOM]: {
        type: 'string',
        default: ''
      },
      [ATTR_PAD_LEFT]: {
        type: 'string',
        default: ''
      },
      [ATTR_MAR_TOP]: {
        type: 'string',
        default: ''
      },
      [ATTR_MAR_RIGHT]: {
        type: 'string',
        default: ''
      },
      [ATTR_MAR_BOTTOM]: {
        type: 'string',
        default: ''
      },
      [ATTR_MAR_LEFT]: {
        type: 'string',
        default: ''
      }
    }
  };
}
const SIZE_HELP = 'px, rem, %, vw, auto. Number only = px.';

// editor.BlockEdit — add "Mobile Attributes" panel to the block inspector.
const withMobileAttributesInspector = (0,_wordpress_compose__WEBPACK_IMPORTED_MODULE_1__.createHigherOrderComponent)(BlockEdit => {
  return props => {
    const {
      attributes,
      setAttributes,
      isSelected
    } = props;
    const postType = (0,_wordpress_data__WEBPACK_IMPORTED_MODULE_3__.useSelect)(reg => reg('core/editor')?.getCurrentPostType?.(), []);
    const allowed = !ALLOWED_POST_TYPES || ALLOWED_POST_TYPES.includes(postType);
    if (!isSelected || !allowed) return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsx)(BlockEdit, {
      ...props
    });
    return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsxs)(_wordpress_element__WEBPACK_IMPORTED_MODULE_4__.Fragment, {
      children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsx)(BlockEdit, {
        ...props
      }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsx)(_wordpress_block_editor__WEBPACK_IMPORTED_MODULE_0__.InspectorControls, {
        children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsxs)(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.PanelBody, {
          title: "Mobile Attributes",
          initialOpen: false,
          children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.TextControl, {
            label: "Mobile content width",
            help: SIZE_HELP,
            value: attributes[ATTR_CONTENT] || '',
            onChange: v => setAttributes({
              [ATTR_CONTENT]: v
            })
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.TextControl, {
            label: "Mobile wide width",
            help: SIZE_HELP,
            value: attributes[ATTR_WIDE] || '',
            onChange: v => setAttributes({
              [ATTR_WIDE]: v
            })
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.TextControl, {
            label: "Mobile font size",
            help: "px, rem, em. Number only = px.",
            value: attributes[ATTR_FONT_SIZE] || '',
            onChange: v => setAttributes({
              [ATTR_FONT_SIZE]: v
            })
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsx)("hr", {
            style: {
              margin: '16px 0'
            }
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsx)("p", {
            style: {
              fontWeight: 600,
              marginBottom: '12px'
            },
            children: "Mobile Padding"
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.TextControl, {
            label: "Top",
            help: SIZE_HELP,
            placeholder: "e.g. 20px",
            value: attributes[ATTR_PAD_TOP] || '',
            onChange: v => setAttributes({
              [ATTR_PAD_TOP]: v
            })
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.TextControl, {
            label: "Right",
            help: SIZE_HELP,
            placeholder: "e.g. 20px",
            value: attributes[ATTR_PAD_RIGHT] || '',
            onChange: v => setAttributes({
              [ATTR_PAD_RIGHT]: v
            })
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.TextControl, {
            label: "Bottom",
            help: SIZE_HELP,
            placeholder: "e.g. 20px",
            value: attributes[ATTR_PAD_BOTTOM] || '',
            onChange: v => setAttributes({
              [ATTR_PAD_BOTTOM]: v
            })
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.TextControl, {
            label: "Left",
            help: SIZE_HELP,
            placeholder: "e.g. 20px",
            value: attributes[ATTR_PAD_LEFT] || '',
            onChange: v => setAttributes({
              [ATTR_PAD_LEFT]: v
            })
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsx)("hr", {
            style: {
              margin: '16px 0'
            }
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsx)("p", {
            style: {
              fontWeight: 600,
              marginBottom: '12px'
            },
            children: "Mobile Margin"
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.TextControl, {
            label: "Top",
            help: SIZE_HELP,
            placeholder: "e.g. 20px or auto",
            value: attributes[ATTR_MAR_TOP] || '',
            onChange: v => setAttributes({
              [ATTR_MAR_TOP]: v
            })
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.TextControl, {
            label: "Right",
            help: SIZE_HELP,
            placeholder: "e.g. 20px or auto",
            value: attributes[ATTR_MAR_RIGHT] || '',
            onChange: v => setAttributes({
              [ATTR_MAR_RIGHT]: v
            })
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.TextControl, {
            label: "Bottom",
            help: SIZE_HELP,
            placeholder: "e.g. 20px or auto",
            value: attributes[ATTR_MAR_BOTTOM] || '',
            onChange: v => setAttributes({
              [ATTR_MAR_BOTTOM]: v
            })
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.TextControl, {
            label: "Left",
            help: SIZE_HELP,
            placeholder: "e.g. 20px or auto",
            value: attributes[ATTR_MAR_LEFT] || '',
            onChange: v => setAttributes({
              [ATTR_MAR_LEFT]: v
            })
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsx)("hr", {
            style: {
              margin: '16px 0'
            }
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.SelectControl, {
            label: "Mobile alignment",
            help: "Block alignment on tablet/mobile.",
            value: normalizeMobileAlignment(attributes[ATTR_ALIGN]),
            options: MOBILE_ALIGNMENT_OPTIONS,
            onChange: v => setAttributes({
              [ATTR_ALIGN]: v
            })
          }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_2__.ToggleControl, {
            label: "Hide on mobile",
            help: "Hide this block entirely on mobile devices.",
            checked: !!attributes[ATTR_HIDE],
            onChange: v => setAttributes({
              [ATTR_HIDE]: v
            })
          })]
        })
      })]
    });
  };
}, 'withMobileAttributesInspector');

// editor.BlockListBlock — apply CSS vars + classes in editor for live preview.
const withMobileAttributesEditorWrapper = (0,_wordpress_compose__WEBPACK_IMPORTED_MODULE_1__.createHigherOrderComponent)(BlockListBlock => {
  return props => {
    if (!isCurrentEditorPostTypeAllowed()) return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsx)(BlockListBlock, {
      ...props
    });
    const cssVars = getMobileCssVars(props.attributes);
    const alignmentClass = getMobileAlignmentClass(props.attributes);
    const hasManagedClasses = hasManagedMobileClasses(props.className);
    const isHidden = props.attributes[ATTR_HIDE];
    if (!cssVars && !alignmentClass && !isHidden && !hasManagedClasses) {
      return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsx)(BlockListBlock, {
        ...props
      });
    }
    const wrapperProps = {
      ...(props.wrapperProps || {}),
      style: {
        ...(props.wrapperProps?.style || {}),
        ...(cssVars || {})
      }
    };
    return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_6__.jsx)(BlockListBlock, {
      ...props,
      className: buildManagedMobileClassName(props.className, props.attributes, cssVars || {}, alignmentClass),
      wrapperProps: wrapperProps
    });
  };
}, 'withMobileAttributesEditorWrapper');

// blocks.getSaveContent.extraProps — persist CSS vars + classes into saved HTML.
function withMobileAttributesSaveProps(extraProps, blockType, attributes) {
  if (!isCurrentEditorPostTypeAllowed()) return extraProps;
  const cssVars = getMobileCssVars(attributes);
  const alignmentClass = getMobileAlignmentClass(attributes);
  const className = buildManagedMobileClassName(extraProps.className, attributes, cssVars || {}, alignmentClass);
  const baseStyle = stripManagedMobileCssVars(extraProps.style);
  return {
    ...extraProps,
    className,
    style: {
      ...baseStyle,
      ...(cssVars || {})
    }
  };
}
(0,_wordpress_hooks__WEBPACK_IMPORTED_MODULE_5__.addFilter)('blocks.registerBlockType', 'bsl/mobile-attributes', withMobileAttributes);
(0,_wordpress_hooks__WEBPACK_IMPORTED_MODULE_5__.addFilter)('editor.BlockEdit', 'bsl/mobile-attributes-inspector', withMobileAttributesInspector);
(0,_wordpress_hooks__WEBPACK_IMPORTED_MODULE_5__.addFilter)('editor.BlockListBlock', 'bsl/mobile-attributes-editor-wrapper', withMobileAttributesEditorWrapper);
(0,_wordpress_hooks__WEBPACK_IMPORTED_MODULE_5__.addFilter)('blocks.getSaveContent.extraProps', 'bsl/mobile-attributes-save-props', withMobileAttributesSaveProps);

/***/ },

/***/ "./resources/editor/modules/post-data-synchronizer/index.js"
/*!******************************************************************!*\
  !*** ./resources/editor/modules/post-data-synchronizer/index.js ***!
  \******************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _sync_date_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./sync-date.js */ "./resources/editor/modules/post-data-synchronizer/sync-date.js");
/* harmony import */ var _sync_title_js__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./sync-title.js */ "./resources/editor/modules/post-data-synchronizer/sync-title.js");
/* harmony import */ var _sync_featured_image_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./sync-featured-image.js */ "./resources/editor/modules/post-data-synchronizer/sync-featured-image.js");
/* harmony import */ var _sync_excerpt_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ./sync-excerpt.js */ "./resources/editor/modules/post-data-synchronizer/sync-excerpt.js");
/**
 * Utils for synchronizing post data
 */


window.syncDate = _sync_date_js__WEBPACK_IMPORTED_MODULE_0__["default"];

window.syncTitle = _sync_title_js__WEBPACK_IMPORTED_MODULE_1__["default"];

window.syncFeaturedImage = _sync_featured_image_js__WEBPACK_IMPORTED_MODULE_2__["default"];

window.syncExcerpt = _sync_excerpt_js__WEBPACK_IMPORTED_MODULE_3__["default"];

/***/ },

/***/ "./resources/editor/modules/post-data-synchronizer/sync-date.js"
/*!**********************************************************************!*\
  !*** ./resources/editor/modules/post-data-synchronizer/sync-date.js ***!
  \**********************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (/* binding */ syncDate)
/* harmony export */ });
/* harmony import */ var _wordpress_data__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @wordpress/data */ "@wordpress/data");
/* harmony import */ var _wordpress_data__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_wordpress_data__WEBPACK_IMPORTED_MODULE_0__);


/**
 * Format date string
 * @param {string} dateStr ISO date
 * @returns {string} Human date like April 11th, 2025
 */
function formatDate(dateStr) {
  if (!dateStr) return '';
  const date = new Date(dateStr);
  const day = date.getDate();
  const month = date.toLocaleString('en-US', {
    month: 'long'
  });
  const year = date.getFullYear();

  // Add ordinal suffix
  let suffix = 'th';
  if (day % 10 === 1 && day !== 11) suffix = 'st';else if (day % 10 === 2 && day !== 12) suffix = 'nd';else if (day % 10 === 3 && day !== 13) suffix = 'rd';
  return `${month} ${day}${suffix}, ${year}`;
}

/**
 * Sync date
 * @param {string} dateElem DOM element selector
 */
function syncDate(dateElem) {
  const updateDate = () => {
    const postDate = (0,_wordpress_data__WEBPACK_IMPORTED_MODULE_0__.select)('core/editor').getEditedPostAttribute('date');
    if (dateElem && postDate) {
      dateElem.textContent = formatDate(postDate);
    }
  };
  updateDate();
  (0,_wordpress_data__WEBPACK_IMPORTED_MODULE_0__.subscribe)(updateDate);
}

/***/ },

/***/ "./resources/editor/modules/post-data-synchronizer/sync-excerpt.js"
/*!*************************************************************************!*\
  !*** ./resources/editor/modules/post-data-synchronizer/sync-excerpt.js ***!
  \*************************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (/* binding */ syncExcerpt)
/* harmony export */ });
/* harmony import */ var _wordpress_data__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @wordpress/data */ "@wordpress/data");
/* harmony import */ var _wordpress_data__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_wordpress_data__WEBPACK_IMPORTED_MODULE_0__);


/**
 * Sync excerpt with h2
 * @param {string} elem DOM element selector
 */
function syncExcerpt(elem) {
  const updateExcerpt = () => {
    const postExcerpt = (0,_wordpress_data__WEBPACK_IMPORTED_MODULE_0__.select)('core/editor').getEditedPostAttribute('excerpt');
    if (elem && postExcerpt) {
      elem.textContent = postExcerpt;
    }
  };
  updateExcerpt();
  (0,_wordpress_data__WEBPACK_IMPORTED_MODULE_0__.subscribe)(updateExcerpt);
}

/***/ },

/***/ "./resources/editor/modules/post-data-synchronizer/sync-featured-image.js"
/*!********************************************************************************!*\
  !*** ./resources/editor/modules/post-data-synchronizer/sync-featured-image.js ***!
  \********************************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (/* binding */ syncFeaturedImage)
/* harmony export */ });
/* harmony import */ var _wordpress_data__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @wordpress/data */ "@wordpress/data");
/* harmony import */ var _wordpress_data__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_wordpress_data__WEBPACK_IMPORTED_MODULE_0__);


/**
 * Sync featured image
 * @param {string} containerElem DOM element selector
 */
function syncFeaturedImage(containerElem) {
  let prevMediaId = null;
  (0,_wordpress_data__WEBPACK_IMPORTED_MODULE_0__.subscribe)(() => {
    const featuredMediaId = (0,_wordpress_data__WEBPACK_IMPORTED_MODULE_0__.select)('core/editor').getEditedPostAttribute('featured_media');
    if (containerElem && featuredMediaId && featuredMediaId !== prevMediaId) {
      prevMediaId = featuredMediaId;
      const media = (0,_wordpress_data__WEBPACK_IMPORTED_MODULE_0__.select)('core').getMedia(featuredMediaId);
      if (media && media.source_url) {
        containerElem.innerHTML = `<img src="${media.source_url}" alt="${media.alt || ''}" />`;
      } else {
        wp.apiFetch({
          path: `/wp/v2/media/${featuredMediaId}`
        }).then(media => {
          if (media && media.source_url) {
            containerElem.innerHTML = `<img src="${media.source_url}" alt="${media.alt || ''}" />`;
          }
        });
      }
    }
  });
}

/***/ },

/***/ "./resources/editor/modules/post-data-synchronizer/sync-title.js"
/*!***********************************************************************!*\
  !*** ./resources/editor/modules/post-data-synchronizer/sync-title.js ***!
  \***********************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (/* binding */ syncTitle)
/* harmony export */ });
/* harmony import */ var _wordpress_data__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @wordpress/data */ "@wordpress/data");
/* harmony import */ var _wordpress_data__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_wordpress_data__WEBPACK_IMPORTED_MODULE_0__);


/**
 * Sync h1 with post title
 * @param {string} h1Elem DOM element selector
 */
function syncTitle(h1Elem) {
  const updateH1 = () => {
    const postTitle = (0,_wordpress_data__WEBPACK_IMPORTED_MODULE_0__.select)('core/editor').getEditedPostAttribute('title');
    if (h1Elem && postTitle) {
      h1Elem.textContent = postTitle;
    }
  };
  updateH1();
  (0,_wordpress_data__WEBPACK_IMPORTED_MODULE_0__.subscribe)(updateH1);
}

/***/ },

/***/ "./resources/editor/modules/table-skins/index.jsx"
/*!********************************************************!*\
  !*** ./resources/editor/modules/table-skins/index.jsx ***!
  \********************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _wordpress_hooks__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @wordpress/hooks */ "@wordpress/hooks");
/* harmony import */ var _wordpress_hooks__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_wordpress_hooks__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _wordpress_compose__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! @wordpress/compose */ "@wordpress/compose");
/* harmony import */ var _wordpress_compose__WEBPACK_IMPORTED_MODULE_1___default = /*#__PURE__*/__webpack_require__.n(_wordpress_compose__WEBPACK_IMPORTED_MODULE_1__);
/* harmony import */ var _wordpress_block_editor__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! @wordpress/block-editor */ "@wordpress/block-editor");
/* harmony import */ var _wordpress_block_editor__WEBPACK_IMPORTED_MODULE_2___default = /*#__PURE__*/__webpack_require__.n(_wordpress_block_editor__WEBPACK_IMPORTED_MODULE_2__);
/* harmony import */ var _wordpress_components__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! @wordpress/components */ "@wordpress/components");
/* harmony import */ var _wordpress_components__WEBPACK_IMPORTED_MODULE_3___default = /*#__PURE__*/__webpack_require__.n(_wordpress_components__WEBPACK_IMPORTED_MODULE_3__);
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! react/jsx-runtime */ "react/jsx-runtime");
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_4___default = /*#__PURE__*/__webpack_require__.n(react_jsx_runtime__WEBPACK_IMPORTED_MODULE_4__);





/**
 * Component to add skins control to table block
 */

const withInspectorControls = (0,_wordpress_compose__WEBPACK_IMPORTED_MODULE_1__.createHigherOrderComponent)(BlockEdit => {
  return props => {
    if (props.name === 'core/table') {
      const {
        attributes: {
          skin
        },
        setAttributes,
        isSelected
      } = props;
      return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_4__.jsxs)("div", {
        className: `skin-${skin} nice-table`,
        children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_4__.jsx)(BlockEdit, {
          ...props
        }), ' ', isSelected && /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_4__.jsxs)(_wordpress_block_editor__WEBPACK_IMPORTED_MODULE_2__.InspectorControls, {
          children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_4__.jsxs)(_wordpress_components__WEBPACK_IMPORTED_MODULE_3__.PanelBody, {
            title: "Skin",
            children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_4__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_3__.SelectControl, {
              label: "Select skin",
              value: skin,
              options: [{
                label: 'Default',
                value: 'default'
              }, {
                label: 'Colored',
                value: 'colored'
              }, {
                label: 'Blue head',
                value: 'blue-head'
              }],
              onChange: newSkin => {
                setAttributes({
                  skin: newSkin
                });
              }
            }), ' ']
          }), ' ']
        }), ' ']
      });
    }
    return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_4__.jsx)(BlockEdit, {
      ...props
    });
  };
}, 'withInspectorControls');
(0,_wordpress_hooks__WEBPACK_IMPORTED_MODULE_0__.addFilter)('editor.BlockEdit', 'baseline/with-inspector-controls', withInspectorControls);
const addSkinAttribute = (settings, name) => {
  if (name === 'core/table') {
    settings.attributes = {
      ...settings.attributes,
      skin: {
        type: 'string',
        default: 'default'
      }
    };
  }
  return settings;
};
(0,_wordpress_hooks__WEBPACK_IMPORTED_MODULE_0__.addFilter)('blocks.registerBlockType', 'baseline/add-skin-attribute', addSkinAttribute);
const addSkinClass = (extraProps, blockType, attributes) => {
  if (blockType.name === 'core/table') {
    extraProps.className = `${extraProps.className} skin-${attributes.skin}`;
  }
  return extraProps;
};
(0,_wordpress_hooks__WEBPACK_IMPORTED_MODULE_0__.addFilter)('blocks.getSaveContent.extraProps', 'baseline/add-skin-class', addSkinClass);

/***/ },

/***/ "./resources/editor/modules/template-selector/index.js"
/*!*************************************************************!*\
  !*** ./resources/editor/modules/template-selector/index.js ***!
  \*************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _resources__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./resources */ "./resources/editor/modules/template-selector/resources.jsx");
/* harmony import */ var _template_selector_css__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./template-selector.css */ "./resources/editor/modules/template-selector/template-selector.css");



/***/ },

/***/ "./resources/editor/modules/template-selector/resources.jsx"
/*!******************************************************************!*\
  !*** ./resources/editor/modules/template-selector/resources.jsx ***!
  \******************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _wordpress_plugins__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @wordpress/plugins */ "@wordpress/plugins");
/* harmony import */ var _wordpress_plugins__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_wordpress_plugins__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _wordpress_components__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! @wordpress/components */ "@wordpress/components");
/* harmony import */ var _wordpress_components__WEBPACK_IMPORTED_MODULE_1___default = /*#__PURE__*/__webpack_require__.n(_wordpress_components__WEBPACK_IMPORTED_MODULE_1__);
/* harmony import */ var _wordpress_element__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! @wordpress/element */ "@wordpress/element");
/* harmony import */ var _wordpress_element__WEBPACK_IMPORTED_MODULE_2___default = /*#__PURE__*/__webpack_require__.n(_wordpress_element__WEBPACK_IMPORTED_MODULE_2__);
/* harmony import */ var _wordpress_data__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! @wordpress/data */ "@wordpress/data");
/* harmony import */ var _wordpress_data__WEBPACK_IMPORTED_MODULE_3___default = /*#__PURE__*/__webpack_require__.n(_wordpress_data__WEBPACK_IMPORTED_MODULE_3__);
/* harmony import */ var _wordpress_blocks__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! @wordpress/blocks */ "@wordpress/blocks");
/* harmony import */ var _wordpress_blocks__WEBPACK_IMPORTED_MODULE_4___default = /*#__PURE__*/__webpack_require__.n(_wordpress_blocks__WEBPACK_IMPORTED_MODULE_4__);
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! react/jsx-runtime */ "react/jsx-runtime");
/* harmony import */ var react_jsx_runtime__WEBPACK_IMPORTED_MODULE_5___default = /*#__PURE__*/__webpack_require__.n(react_jsx_runtime__WEBPACK_IMPORTED_MODULE_5__);






/**
 * Provides a simplified interface for selecting blocks template while creating a new post
 */

const ResourceTemplateSelector = () => {
  // Get current post type and content
  const currentPostType = (0,_wordpress_data__WEBPACK_IMPORTED_MODULE_3__.useSelect)(select => select('core/editor').getCurrentPostType(), []);
  const currentContent = (0,_wordpress_data__WEBPACK_IMPORTED_MODULE_3__.useSelect)(select => select('core/editor').getEditedPostContent(), []);
  const currentTitle = (0,_wordpress_data__WEBPACK_IMPORTED_MODULE_3__.useSelect)(select => select('core/editor').getEditedPostAttribute('title'), []);

  // Block editor dispatch functions
  const {
    insertBlocks
  } = (0,_wordpress_data__WEBPACK_IMPORTED_MODULE_3__.useDispatch)('core/block-editor');

  // Component state
  const [modalVisible, setModalVisible] = (0,_wordpress_element__WEBPACK_IMPORTED_MODULE_2__.useState)(false);
  const [resourceType, setResourceType] = (0,_wordpress_element__WEBPACK_IMPORTED_MODULE_2__.useState)('with-inner-page');

  // Show modal when creating a new resource entry
  (0,_wordpress_element__WEBPACK_IMPORTED_MODULE_2__.useEffect)(() => {
    if (currentPostType === 'template_selector' && !currentContent && currentTitle === '') {
      setModalVisible(true);
    }
  }, [currentPostType, currentContent]);

  // Handle template selection and block insertion
  const applyResourceTemplate = () => {
    // Only create blocks for the "with inner page" option
    if (resourceType === 'with-inner-page') {
      // Create resource blocks structure based on PHP template array
      const resourceBlocks = [(0,_wordpress_blocks__WEBPACK_IMPORTED_MODULE_4__.createBlock)('core/paragraph', {
        placeholder: 'Start typing your resource content here.'
      })];

      // Insert the blocks into the editor
      insertBlocks(resourceBlocks);
    } else {
      // For "without inner page" - activate disable_inner_page field
      if (typeof acf !== 'undefined') {
        // Find the disable_inner_page field - need to get the actual field key
        const fields = acf.getFields();
        const disableField = fields.find(field => field.get('name') === 'disable_inner_page' || field.get('key').indexOf('disable_inner_page') !== -1);
        if (disableField && disableField.$el.find('input.acf-switch-input').length) {
          disableField.$el.find('input.acf-switch-input').trigger('click');
        }
      }
    }

    // Close the modal after selection
    setModalVisible(false);
  };
  return /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_5__.jsxs)(react_jsx_runtime__WEBPACK_IMPORTED_MODULE_5__.Fragment, {
    children: [modalVisible && /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_5__.jsxs)(_wordpress_components__WEBPACK_IMPORTED_MODULE_1__.Modal, {
      title: "Select Resource Type",
      onRequestClose: () => setModalVisible(false),
      className: "template-modal",
      children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_5__.jsxs)("div", {
        className: "selector-container",
        children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_5__.jsx)("div", {
          className: "type-selection",
          children: /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_5__.jsx)(_wordpress_components__WEBPACK_IMPORTED_MODULE_1__.SelectControl, {
            label: "Resource Type",
            value: resourceType,
            options: [{
              label: 'Resource with inner page',
              value: 'with-inner-page'
            }, {
              label: 'Resource without inner page',
              value: 'without-inner-page'
            }],
            onChange: setResourceType,
            className: "select-control",
            __nextHasNoMarginBottom: true,
            __next40pxDefaultSize: true
          })
        }), resourceType === 'without-inner-page' && /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_5__.jsxs)("div", {
          className: "info-box",
          children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_5__.jsxs)("p", {
            children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_5__.jsx)("strong", {
              children: " Note: "
            }), " When selecting \"Resource without inner page\", no blocks will be created and no single page will be generated.You only need to fill in the Title and Excerpt fields.", ' ']
          }), ' ']
        }), /*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_5__.jsxs)("div", {
          className: "action-buttons",
          children: [/*#__PURE__*/(0,react_jsx_runtime__WEBPACK_IMPORTED_MODULE_5__.jsxs)(_wordpress_components__WEBPACK_IMPORTED_MODULE_1__.Button, {
            isPrimary: true,
            onClick: applyResourceTemplate,
            className: "apply-button",
            children: ["Apply Selection", ' ']
          }), ' ']
        }), ' ']
      }), ' ']
    }), ' ']
  });
};

// Register the plugin
(0,_wordpress_plugins__WEBPACK_IMPORTED_MODULE_0__.registerPlugin)('resource-template-selector', {
  render: ResourceTemplateSelector,
  icon: 'portfolio'
});

/***/ },

/***/ "./resources/editor/modules/link-popover/link-popover.css"
/*!****************************************************************!*\
  !*** ./resources/editor/modules/link-popover/link-popover.css ***!
  \****************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./resources/editor/modules/template-selector/template-selector.css"
/*!**************************************************************************!*\
  !*** ./resources/editor/modules/template-selector/template-selector.css ***!
  \**************************************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "react/jsx-runtime"
/*!**********************************!*\
  !*** external "ReactJSXRuntime" ***!
  \**********************************/
(module) {

module.exports = window["ReactJSXRuntime"];

/***/ },

/***/ "@wordpress/block-editor"
/*!*************************************!*\
  !*** external ["wp","blockEditor"] ***!
  \*************************************/
(module) {

module.exports = window["wp"]["blockEditor"];

/***/ },

/***/ "@wordpress/blocks"
/*!********************************!*\
  !*** external ["wp","blocks"] ***!
  \********************************/
(module) {

module.exports = window["wp"]["blocks"];

/***/ },

/***/ "@wordpress/components"
/*!************************************!*\
  !*** external ["wp","components"] ***!
  \************************************/
(module) {

module.exports = window["wp"]["components"];

/***/ },

/***/ "@wordpress/compose"
/*!*********************************!*\
  !*** external ["wp","compose"] ***!
  \*********************************/
(module) {

module.exports = window["wp"]["compose"];

/***/ },

/***/ "@wordpress/data"
/*!******************************!*\
  !*** external ["wp","data"] ***!
  \******************************/
(module) {

module.exports = window["wp"]["data"];

/***/ },

/***/ "@wordpress/dom-ready"
/*!**********************************!*\
  !*** external ["wp","domReady"] ***!
  \**********************************/
(module) {

module.exports = window["wp"]["domReady"];

/***/ },

/***/ "@wordpress/element"
/*!*********************************!*\
  !*** external ["wp","element"] ***!
  \*********************************/
(module) {

module.exports = window["wp"]["element"];

/***/ },

/***/ "@wordpress/hooks"
/*!*******************************!*\
  !*** external ["wp","hooks"] ***!
  \*******************************/
(module) {

module.exports = window["wp"]["hooks"];

/***/ },

/***/ "@wordpress/notices"
/*!*********************************!*\
  !*** external ["wp","notices"] ***!
  \*********************************/
(module) {

module.exports = window["wp"]["notices"];

/***/ },

/***/ "@wordpress/plugins"
/*!*********************************!*\
  !*** external ["wp","plugins"] ***!
  \*********************************/
(module) {

module.exports = window["wp"]["plugins"];

/***/ },

/***/ "@wordpress/rich-text"
/*!**********************************!*\
  !*** external ["wp","richText"] ***!
  \**********************************/
(module) {

module.exports = window["wp"]["richText"];

/***/ }

/******/ 	});
/************************************************************************/
/******/ 	// The module cache
/******/ 	var __webpack_module_cache__ = {};
/******/ 	
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/ 		// Check if module is in cache
/******/ 		var cachedModule = __webpack_module_cache__[moduleId];
/******/ 		if (cachedModule !== undefined) {
/******/ 			return cachedModule.exports;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		var module = __webpack_module_cache__[moduleId] = {
/******/ 			// no module.id needed
/******/ 			// no module.loaded needed
/******/ 			exports: {}
/******/ 		};
/******/ 	
/******/ 		// Execute the module function
/******/ 		if (!(moduleId in __webpack_modules__)) {
/******/ 			delete __webpack_module_cache__[moduleId];
/******/ 			var e = new Error("Cannot find module '" + moduleId + "'");
/******/ 			e.code = 'MODULE_NOT_FOUND';
/******/ 			throw e;
/******/ 		}
/******/ 		__webpack_modules__[moduleId](module, module.exports, __webpack_require__);
/******/ 	
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/ 	
/************************************************************************/
/******/ 	/* webpack/runtime/compat get default export */
/******/ 	(() => {
/******/ 		// getDefaultExport function for compatibility with non-harmony modules
/******/ 		__webpack_require__.n = (module) => {
/******/ 			var getter = module && module.__esModule ?
/******/ 				() => (module['default']) :
/******/ 				() => (module);
/******/ 			__webpack_require__.d(getter, { a: getter });
/******/ 			return getter;
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/define property getters */
/******/ 	(() => {
/******/ 		// define getter functions for harmony exports
/******/ 		__webpack_require__.d = (exports, definition) => {
/******/ 			for(var key in definition) {
/******/ 				if(__webpack_require__.o(definition, key) && !__webpack_require__.o(exports, key)) {
/******/ 					Object.defineProperty(exports, key, { enumerable: true, get: definition[key] });
/******/ 				}
/******/ 			}
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/hasOwnProperty shorthand */
/******/ 	(() => {
/******/ 		__webpack_require__.o = (obj, prop) => (Object.prototype.hasOwnProperty.call(obj, prop))
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/make namespace object */
/******/ 	(() => {
/******/ 		// define __esModule on exports
/******/ 		__webpack_require__.r = (exports) => {
/******/ 			if(typeof Symbol !== 'undefined' && Symbol.toStringTag) {
/******/ 				Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 			}
/******/ 			Object.defineProperty(exports, '__esModule', { value: true });
/******/ 		};
/******/ 	})();
/******/ 	
/************************************************************************/
var __webpack_exports__ = {};
// This entry needs to be wrapped in an IIFE because it needs to be isolated against other modules in the chunk.
(() => {
/*!************************************!*\
  !*** ./resources/editor/editor.js ***!
  \************************************/
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _modules_mobile_attributes__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./modules/mobile-attributes */ "./resources/editor/modules/mobile-attributes/index.js");
/* harmony import */ var _modules_block_preview__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./modules/block-preview */ "./resources/editor/modules/block-preview/index.js");
/* harmony import */ var _modules_disable_core_block_controls__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./modules/disable-core-block-controls */ "./resources/editor/modules/disable-core-block-controls/index.js");
/* harmony import */ var _modules_disable_links_inside_editor__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ./modules/disable-links-inside-editor */ "./resources/editor/modules/disable-links-inside-editor/index.jsx");
/* harmony import */ var _modules_disable_stretchy__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! ./modules/disable-stretchy */ "./resources/editor/modules/disable-stretchy/index.js");
/* harmony import */ var _modules_format_underline__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! ./modules/format-underline */ "./resources/editor/modules/format-underline/index.js");
/* harmony import */ var _modules_link_popover__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__(/*! ./modules/link-popover */ "./resources/editor/modules/link-popover/index.jsx");
/* harmony import */ var _modules_post_data_synchronizer__WEBPACK_IMPORTED_MODULE_7__ = __webpack_require__(/*! ./modules/post-data-synchronizer */ "./resources/editor/modules/post-data-synchronizer/index.js");
/* harmony import */ var _modules_table_skins__WEBPACK_IMPORTED_MODULE_8__ = __webpack_require__(/*! ./modules/table-skins */ "./resources/editor/modules/table-skins/index.jsx");
/* harmony import */ var _modules_template_selector__WEBPACK_IMPORTED_MODULE_9__ = __webpack_require__(/*! ./modules/template-selector */ "./resources/editor/modules/template-selector/index.js");
/* harmony import */ var _modules_core_block_customization__WEBPACK_IMPORTED_MODULE_10__ = __webpack_require__(/*! ./modules/core-block-customization */ "./resources/editor/modules/core-block-customization/index.js");
/**
 * Editor entrypoint
 */

// Modules











})();

/******/ })()
;
//# sourceMappingURL=editor.js.map