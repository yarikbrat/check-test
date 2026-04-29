import domReady from '@wordpress/dom-ready';
import sliderConfig from './slider-config';
import './frontend.css';

domReady(async () => {
	const sliders = document.querySelectorAll('.logos-slider');
	if (!sliders.length) {
		return;
	}

	// Dynamically import Swiper library once
	const { default: Swiper } = await import('swiper');
	await import('swiper/css');

	// Initialize all sliders
	sliders.forEach((container) => {
		if (!container || container.dataset.inited) return;
		container.dataset.inited = '1';

		// Create new Swiper instance with configuration
		new Swiper(container, sliderConfig);
	});
});
