import domReady from '@wordpress/dom-ready';
import { initializeCodeBlock } from './code';

domReady(async () => {
	await codeBlockInit();
});

let prismReady = false;
let loadingPrism = null;

async function ensurePrism() {
	if (prismReady) return globalThis.Prism;
	if (loadingPrism) return loadingPrism;

	loadingPrism = (async () => {
		const core = await import('prismjs');
		const Prism = core.default || core;
		if (!globalThis.Prism) globalThis.Prism = Prism;

		await Promise.all([
			import('prismjs/components/prism-python'),
			import('prismjs/plugins/line-numbers/prism-line-numbers'),
		]);

		await Promise.all([
			import('prismjs/themes/prism-tomorrow.css'),
			import('prismjs/plugins/line-numbers/prism-line-numbers.css'),
		]);

		//attachCompleteHook(Prism);
		prismReady = true;
		return Prism;
	})();

	return loadingPrism;
}

async function codeBlockInit() {
	const containers = document.querySelectorAll('.code-block .container');
	if (!containers.length) return;

	const observer = new IntersectionObserver(
		async (entries, obs) => {
			for (const entry of entries) {
				if (!entry.isIntersecting) continue;
				const container = entry.target;

				await ensurePrism();

				initializeCodeBlock(container, globalThis.Prism);

				obs.unobserve(container);
			}
		},
		{ threshold: 0.25 },
	);

	containers.forEach((c) => observer.observe(c));
}
