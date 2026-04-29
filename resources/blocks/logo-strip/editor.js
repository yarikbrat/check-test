import sliderConfig from './slider-config';
import metadata from './block.json';
import './editor.css';

acf.addAction('render_block_preview/type=' + metadata.name, (block) => {
	if (!block || block.length === 0) {
		return;
	}

	const container = block[0].querySelector('.logos-slider');
	if (!container || !window.Swiper) {
		return;
	}

	new window.Swiper(container, sliderConfig);
});
