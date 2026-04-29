/**
 * Frontend entrypoint
 */
import domReady from '@wordpress/dom-ready';

// Styles
import './styles/index.css';

// Scripts
import './navigation.js';

domReady(() => {
	const links = document.querySelectorAll(
		'head link[rel="stylesheet"][media="print"][id^="baseline-"]',
	);
	links.forEach((link) => {
		link.media = 'all';
	});
});
