/******/ (() => { // webpackBootstrap
/******/ 	"use strict";
/******/ 	var __webpack_modules__ = ({

/***/ "./resources/blocks/development/code/code.js"
/*!***************************************************!*\
  !*** ./resources/blocks/development/code/code.js ***!
  \***************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   animateSpans: () => (/* binding */ animateSpans),
/* harmony export */   initializeCodeBlock: () => (/* binding */ initializeCodeBlock),
/* harmony export */   wrapPlainTextNodes: () => (/* binding */ wrapPlainTextNodes)
/* harmony export */ });
function wrapPlainTextNodes(element) {
  if (!element) return;
  const doc = element.ownerDocument;
  const children = Array.from(element.childNodes);
  children.forEach(node => {
    if (node.nodeType === Node.TEXT_NODE) {
      const text = node.nodeValue;
      if (!text || text.trim() === '' || element.tagName === 'SPAN') return;
      const span = doc.createElement('span');
      span.className = 'token plain';
      span.textContent = node.nodeValue;
      element.replaceChild(span, node);
    } else if (node.nodeType === Node.ELEMENT_NODE) {
      wrapPlainTextNodes(node);
    }
  });
}
function animateSpans(rootEl) {
  if (rootEl.dataset.animated === '1') return;

  // Find ALL spans - both Prism tokens and plain text spans
  const spans = rootEl.querySelectorAll('span');
  spans.forEach((span, i) => {
    // Set initial state
    span.style.opacity = '0';
    span.style.transition = 'opacity 0.3s ease-out';

    // Calculate delay and start animation
    // Use smaller delay for longer code to prevent timeouts
    const delay = i * 0.02 * 1000; // Reduced from 0.03 to 0.02

    // Use requestAnimationFrame for more reliable animation
    requestAnimationFrame(() => {
      setTimeout(() => {
        span.style.opacity = '1';
      }, delay);
    });
  });
  rootEl.dataset.animated = '1';
}
function initializeCodeBlock(container, Prism) {
  console.log('container:', container);
  const codes = container.querySelectorAll('pre code');
  console.log('codes', codes);
  Prism.manual = true;
  console.log('PRISM', Prism);
  const isAsync = document.body.classList.contains('wp-admin');
  console.log(isAsync);
  codes.forEach(code => {
    const pre = code.closest('pre');
    if (pre && !pre.classList.contains('line-numbers')) {
      pre.classList.add('line-numbers');
    }
    Prism.highlightElement(code, isAsync, function () {
      wrapPlainTextNodes(container);
      animateSpans(container);
      container.classList.add('is-visible');
    });
  });
  container.dataset.prismInitialized = '1';

  // requestAnimationFrame(() => {
  // 	container.classList.add('is-visible');
  // });
}

/***/ },

/***/ "./resources/blocks/development/code/block.json"
/*!******************************************************!*\
  !*** ./resources/blocks/development/code/block.json ***!
  \******************************************************/
(module) {

module.exports = /*#__PURE__*/JSON.parse('{"$schema":"https://advancedcustomfields.com/schemas/json/main/block.json","acf":{"renderTemplate":"render.php","blockVersion":3},"apiVersion":3,"category":"sections","viewScript":"file:./frontend.js","editorScript":"file:./editor.js","parent":["baseline/development"],"icon":"editor-code","name":"baseline/development-code","supports":{"align":false},"title":"Code","version":"0.1.0"}');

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
/*!*****************************************************!*\
  !*** ./resources/blocks/development/code/editor.js ***!
  \*****************************************************/
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _code__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./code */ "./resources/blocks/development/code/code.js");
/* harmony import */ var _block_json__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./block.json */ "./resources/blocks/development/code/block.json");


acf.addAction('render_block_preview/type=' + _block_json__WEBPACK_IMPORTED_MODULE_1__.name, block => {
  if (!block || block.length === 0) {
    return;
  }
  console.log('development changed');

  // Find containers within the block preview
  const containers = block[0].querySelectorAll('.code-block .container');
  if (!containers.length) return;

  // Use global Prism from third-party bundle
  if (!window.Prism) {
    console.error('Prism not available in window!');
    return;
  }

  // Set up hooks if not already attached
  // Don't use hooks in editor - they may not work in iframe
  // attachCompleteHook(window.Prism);

  // Initialize each code block
  containers.forEach(container => {
    (0,_code__WEBPACK_IMPORTED_MODULE_0__.initializeCodeBlock)(container, window.Prism);
    requestAnimationFrame(() => {
      container.classList.add('is-visible');
    });
  });
});
})();

/******/ })()
;
//# sourceMappingURL=editor.js.map