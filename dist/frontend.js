/******/ (() => { // webpackBootstrap
/******/ 	var __webpack_modules__ = ({

/***/ "./resources/frontend/navigation.js"
/*!******************************************!*\
  !*** ./resources/frontend/navigation.js ***!
  \******************************************/
() {

(function () {
  // ── SCROLL: shrink nav + util bar ──
  const nav = document.getElementById('mainNav');
  const utilBar = document.getElementById('utilBar');
  function syncNavToScroll() {
    if (window.scrollY > 60) {
      if (nav) nav.classList.add('scrolled');
      if (utilBar) utilBar.classList.add('hidden');
      document.body.classList.add('util-hidden');
    } else {
      if (nav) nav.classList.remove('scrolled');
      if (utilBar) utilBar.classList.remove('hidden');
      document.body.classList.remove('util-hidden');
    }
  }
  window.addEventListener('scroll', syncNavToScroll, {
    passive: true
  });
  syncNavToScroll();

  // ── DESKTOP MEGA MENUS ──
  var openMega = null;
  var closeTimer = null;
  var backdrop = document.getElementById('navBackdrop');
  var pairs = [];
  document.querySelectorAll('.nav-item').forEach(function (item) {
    var btn = item.querySelector('button.nav-trigger');
    if (!btn) return;
    var target = document.getElementById(btn.getAttribute('aria-controls'));
    if (!target) return;
    pairs.push({
      item: item,
      btn: btn,
      panel: target
    });
  });
  function cancelClose() {
    clearTimeout(closeTimer);
    closeTimer = null;
  }
  function scheduleClose() {
    cancelClose();
    closeTimer = setTimeout(function () {
      closeMega();
    }, 400);
  }
  function closeMega() {
    cancelClose();
    if (!openMega) return;
    openMega.classList.remove('open');
    if (backdrop) backdrop.classList.remove('open');
    pairs.forEach(function (p) {
      p.item.classList.remove('open');
    });
    openMega = null;
  }
  function openPanel(pair) {
    cancelClose();
    if (openMega === pair.panel) return;
    if (openMega) {
      openMega.classList.remove('open');
      pairs.forEach(function (p) {
        p.item.classList.remove('open');
      });
    }
    pair.panel.classList.add('open');
    pair.item.classList.add('open');
    if (backdrop) backdrop.classList.add('open');
    openMega = pair.panel;
  }
  pairs.forEach(function (pair) {
    pair.item.addEventListener('mouseenter', function () {
      openPanel(pair);
    });
    pair.item.addEventListener('mouseleave', scheduleClose);
    pair.panel.addEventListener('mouseenter', cancelClose);
    pair.panel.addEventListener('mouseleave', scheduleClose);
    pair.btn.addEventListener('click', function () {
      openMega === pair.panel ? closeMega() : openPanel(pair);
    });
  });
  if (backdrop) backdrop.addEventListener('click', closeMega);
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      closeMega();
      if (typeof closeDrawer === 'function') closeDrawer();
    }
  });

  // ── MOBILE DRAWER ──
  const hamburger = document.getElementById('mobHamburger');
  const drawer = document.getElementById('mobDrawer');
  const closeBtn = document.getElementById('mobDrawerClose');
  function openDrawer() {
    if (!drawer) return;
    drawer.classList.add('open');
    hamburger.classList.add('open');
    hamburger.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  }
  function closeDrawer() {
    if (!drawer) return;
    drawer.classList.remove('open');
    hamburger.classList.remove('open');
    hamburger.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }
  if (hamburger) {
    hamburger.addEventListener('click', function () {
      drawer.classList.contains('open') ? closeDrawer() : openDrawer();
    });
  }
  if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
  if (drawer) {
    drawer.addEventListener('click', function (e) {
      if (e.target === drawer) closeDrawer();
    });
    drawer.querySelectorAll('.mob-section-trigger').forEach(function (trigger) {
      if (trigger.tagName === 'BUTTON') {
        trigger.addEventListener('click', function () {
          const section = this.closest('.mob-section');
          const isOpen = section.classList.contains('open');
          drawer.querySelectorAll('.mob-section.open').forEach(function (s) {
            s.classList.remove('open');
            s.querySelector('.mob-section-trigger').setAttribute('aria-expanded', 'false');
          });
          if (!isOpen) {
            section.classList.add('open');
            this.setAttribute('aria-expanded', 'true');
          }
        });
      }
    });
  }
})();

/***/ },

/***/ "./resources/frontend/styles/index.css"
/*!*********************************************!*\
  !*** ./resources/frontend/styles/index.css ***!
  \*********************************************/
(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ },

/***/ "@wordpress/dom-ready"
/*!**********************************!*\
  !*** external ["wp","domReady"] ***!
  \**********************************/
(module) {

"use strict";
module.exports = window["wp"]["domReady"];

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
// This entry needs to be wrapped in an IIFE because it needs to be in strict mode.
(() => {
"use strict";
/*!****************************************!*\
  !*** ./resources/frontend/frontend.js ***!
  \****************************************/
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _wordpress_dom_ready__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @wordpress/dom-ready */ "@wordpress/dom-ready");
/* harmony import */ var _wordpress_dom_ready__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_wordpress_dom_ready__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var _styles_index_css__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./styles/index.css */ "./resources/frontend/styles/index.css");
/* harmony import */ var _navigation_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./navigation.js */ "./resources/frontend/navigation.js");
/* harmony import */ var _navigation_js__WEBPACK_IMPORTED_MODULE_2___default = /*#__PURE__*/__webpack_require__.n(_navigation_js__WEBPACK_IMPORTED_MODULE_2__);
/**
 * Frontend entrypoint
 */


// Styles


// Scripts

_wordpress_dom_ready__WEBPACK_IMPORTED_MODULE_0___default()(() => {
  const links = document.querySelectorAll('head link[rel="stylesheet"][media="print"][id^="baseline-"]');
  links.forEach(link => {
    link.media = 'all';
  });
});
})();

/******/ })()
;
//# sourceMappingURL=frontend.js.map