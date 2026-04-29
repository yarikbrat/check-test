const customRules = (root) => {
	// Block rules
	if (root.source?.input?.file?.includes('/resources/blocks/')) {
		// Custom PostCSS plugin to remove `@layer` rules but keep the CSS inside
		root.walkAtRules('layer', (rule) => {
			rule.replaceWith(rule.nodes);
		});

		// Custom PostCSS plugin to remove `@property` rules
		root.walkAtRules('property', (rule) => {
			rule.remove();
		});

		// Custom PostCSS plugin to remove `@supports` rules (handle nested)
		let hasSupports = true;

		while (hasSupports) {
			hasSupports = false;

			root.walkAtRules('supports', (rule) => {
				hasSupports = true;
				rule.replaceWith(rule.nodes);
			});
		}
	}

	// Delete comments
	root.walkComments((comment) => comment.remove());
};

module.exports = {
	plugins: [require('@tailwindcss/postcss'), customRules],
};
