import { addFilter } from '@wordpress/hooks';
import { useLayoutEffect } from '@wordpress/element';
import { useDispatch } from '@wordpress/data';
import { store as noticeStore } from '@wordpress/notices';

/**
 * Component to disable link clicks inside the block editor.
 * Works even if the editor is rendered inside an iframe.
 *
 * @param {Function} BlockEdit - Original BlockEdit component.
 * @returns {Function} Enhanced BlockEdit component.
 */
const index = (BlockEdit) => {
	return (props) => {
		const { createWarningNotice } = useDispatch(noticeStore);

		useLayoutEffect(() => {
			const frame = requestAnimationFrame(() => {
				// Find the iframe where the block editor lives
				const editorIframe = document.querySelector('iframe[name="editor-canvas"]');
				if (!editorIframe || !editorIframe.contentDocument) return;

				// Query the block's DOM element inside the iframe using its clientId
				const iframeDoc = editorIframe.contentDocument;
				const container = iframeDoc.querySelector(`[data-block="${props.clientId}"]`);
				if (!container) return;

				/**
				 * Handles click events inside the block.
				 * Prevents link navigation and shows a warning.
				 *
				 * @param {MouseEvent} e
				 */
				const clickHandler = (e) => {
					const link = e.target.closest('a');

					if (link && container.contains(link)) {
						const hasRichTextBoundary =
							link.dataset.richTextFormatBoundary ||
							Array.from(link.querySelectorAll('*')).some(
								(child) => child.dataset.richTextFormatBoundary,
							);

						if (!hasRichTextBoundary) {
							e.preventDefault();
							createWarningNotice('Links are disabled in the editor.', {
								type: 'snackbar',
							}).then();
						}
					}
				};

				container.addEventListener('click', clickHandler);

				// Cleanup on unmount
				return () => {
					container.removeEventListener('click', clickHandler);
					cancelAnimationFrame(frame);
				};
			});

			return () => cancelAnimationFrame(frame);
		}, [props.clientId]);

		return <BlockEdit {...props} />;
	};
};

addFilter('editor.BlockEdit', 'baseline/aria-disabled-links', index);
