import metadata from './block.json';
import './editor.css';

// Initialize title-picture blocks in editor using ACF render hook
acf.addAction('render_block_preview/type=' + metadata.name, (block) => {
	if (!block || block.length === 0) {
		return;
	}

	// Add any specific initialization logic here if needed
	// For now, just ensure the block is rendered properly
});
