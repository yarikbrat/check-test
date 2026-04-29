import domReady from '@wordpress/dom-ready';
import { unregisterBlockVariation } from '@wordpress/blocks';

/**
 * Component to remove stretchy variations from core blocks released in WordPress 6.9
 */
domReady(() => {
	unregisterBlockVariation('core/paragraph', 'stretchy-paragraph');
	unregisterBlockVariation('core/heading', 'stretchy-heading');
});
