/******/ (() => { // webpackBootstrap
/******/ 	"use strict";
/******/ 	var __webpack_modules__ = ({

/***/ "./resources/blocks/logo-strip/slider-config.js"
/*!******************************************************!*\
  !*** ./resources/blocks/logo-strip/slider-config.js ***!
  \******************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
// Default configuration
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = ({
  slidesPerView: 3,
  spaceBetween: 60,
  breakpoints: {
    500: {
      slidesPerView: 4
    },
    600: {
      slidesPerView: 5
    }
  }
});

/***/ },

/***/ "./resources/blocks/logo-strip/editor.css"
/*!************************************************!*\
  !*** ./resources/blocks/logo-strip/editor.css ***!
  \************************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "./resources/blocks/logo-strip/block.json"
/*!************************************************!*\
  !*** ./resources/blocks/logo-strip/block.json ***!
  \************************************************/
(module) {

module.exports = /*#__PURE__*/JSON.parse('{"$schema":"https://advancedcustomfields.com/schemas/json/main/block.json","acf":{"renderTemplate":"render.php","blockVersion":3},"apiVersion":3,"category":"sections","editorScript":"file:./editor.js","editorStyle":"file:./editor.css","viewScript":"file:./frontend.js","viewStyle":"file:./frontend.css","icon":"images-alt","name":"baseline/logo-strip","supports":{"align":false},"title":"Logo Strip","version":"0.1.0"}');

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
/*!***********************************************!*\
  !*** ./resources/blocks/logo-strip/editor.js ***!
  \***********************************************/
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _slider_config__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./slider-config */ "./resources/blocks/logo-strip/slider-config.js");
/* harmony import */ var _block_json__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./block.json */ "./resources/blocks/logo-strip/block.json");
/* harmony import */ var _editor_css__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./editor.css */ "./resources/blocks/logo-strip/editor.css");



acf.addAction('render_block_preview/type=' + _block_json__WEBPACK_IMPORTED_MODULE_1__.name, block => {
  if (!block || block.length === 0) {
    return;
  }
  const container = block[0].querySelector('.logos-slider');
  if (!container || !window.Swiper) {
    return;
  }
  new window.Swiper(container, _slider_config__WEBPACK_IMPORTED_MODULE_0__["default"]);
});
})();

/******/ })()
;
//# sourceMappingURL=editor.js.map