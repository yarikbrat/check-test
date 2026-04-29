import domReady from '@wordpress/dom-ready';
import './frontend.css';

// Initialize title-picture blocks when DOM is ready
domReady(() => {
	const titlePictures = document.querySelectorAll('.title-picture');

	if (!titlePictures.length) {
		return;
	}

	// Add any specific frontend logic here if needed
	// For now, just ensure the blocks are properly loaded
	titlePictures.forEach((element) => {
		// Add any initialization logic per element
		element.classList.add('is-loaded');
	});
});
