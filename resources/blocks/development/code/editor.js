import { initializeCodeBlock } from './code';
import metadata from './block.json';

acf.addAction('render_block_preview/type=' + metadata.name, (block) => {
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
	containers.forEach((container) => {
		initializeCodeBlock(container, window.Prism);

		requestAnimationFrame(() => {
			container.classList.add('is-visible');
		});
	});
});
