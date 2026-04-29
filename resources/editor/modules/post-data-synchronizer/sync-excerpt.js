import { select, subscribe } from '@wordpress/data';

/**
 * Sync excerpt with h2
 * @param {string} elem DOM element selector
 */
export default function syncExcerpt(elem) {
	const updateExcerpt = () => {
		const postExcerpt = select('core/editor').getEditedPostAttribute('excerpt');
		if (elem && postExcerpt) {
			elem.textContent = postExcerpt;
		}
	};

	updateExcerpt();
	subscribe(updateExcerpt);
}
