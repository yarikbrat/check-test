export function wrapPlainTextNodes(element) {
	if (!element) return;

	const doc = element.ownerDocument;
	const children = Array.from(element.childNodes);

	children.forEach((node) => {
		if (node.nodeType === Node.TEXT_NODE) {
			const text = node.nodeValue;
			if (!text || text.trim() === '' || element.tagName === 'SPAN') return;

			const span = doc.createElement('span');
			span.className = 'token plain';
			span.textContent = node.nodeValue;
			element.replaceChild(span, node);
		} else if (node.nodeType === Node.ELEMENT_NODE) {
			wrapPlainTextNodes(node);
		}
	});
}

export function animateSpans(rootEl) {
	if (rootEl.dataset.animated === '1') return;

	// Find ALL spans - both Prism tokens and plain text spans
	const spans = rootEl.querySelectorAll('span');

	spans.forEach((span, i) => {
		// Set initial state
		span.style.opacity = '0';
		span.style.transition = 'opacity 0.3s ease-out';

		// Calculate delay and start animation
		// Use smaller delay for longer code to prevent timeouts
		const delay = i * 0.02 * 1000; // Reduced from 0.03 to 0.02

		// Use requestAnimationFrame for more reliable animation
		requestAnimationFrame(() => {
			setTimeout(() => {
				span.style.opacity = '1';
			}, delay);
		});
	});
	rootEl.dataset.animated = '1';
}

export function initializeCodeBlock(container, Prism) {
	console.log('container:', container);
	const codes = container.querySelectorAll('pre code');
	console.log('codes', codes);
	Prism.manual = true;
	console.log('PRISM', Prism);

	const isAsync = document.body.classList.contains('wp-admin');

	console.log(isAsync);

	codes.forEach((code) => {
		const pre = code.closest('pre');
		if (pre && !pre.classList.contains('line-numbers')) {
			pre.classList.add('line-numbers');
		}
		Prism.highlightElement(code, isAsync, function () {
			wrapPlainTextNodes(container);
			animateSpans(container);
			container.classList.add('is-visible');
		});
	});

	container.dataset.prismInitialized = '1';

	// requestAnimationFrame(() => {
	// 	container.classList.add('is-visible');
	// });
}
