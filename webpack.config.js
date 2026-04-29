const defaultConfig = require('@wordpress/scripts/config/webpack.config');
const path = require('path');
const sharp = require('sharp');
const CopyWebpackPlugin = require('copy-webpack-plugin');

const wpSourcePath = process.env.WP_SOURCE_PATH || '';
const isBlocksBuild = wpSourcePath.includes('resources/blocks');

module.exports = {
	...defaultConfig,
	output: {
		publicPath: '/wp-content/themes/baseline/dist/',
		filename: '[name].js',
		chunkFilename: '[name].[contenthash].js',
	},
	resolve: {
		...defaultConfig.resolve,
		alias: {
			...defaultConfig.resolve.alias,
			'@': path.resolve(__dirname),
			'@editor-modules': path.resolve(__dirname, './resources/editor/modules'),
			'@images': path.resolve(__dirname, './resources/shared/images'),
		},
	},
	plugins: [
		...defaultConfig.plugins.filter((plugin) => plugin.constructor?.name !== 'RtlCssPlugin'),
		...(isBlocksBuild
			? [
					new CopyWebpackPlugin({
						patterns: [
							{
								from: 'resources/blocks/**/preview.png',
								to: ({ absoluteFilename }) => {
									const relativeBlockPath = path.relative(
										path.resolve(__dirname, 'resources/blocks'),
										path.dirname(absoluteFilename),
									);
									return `${relativeBlockPath}/preview.webp`;
								},
								noErrorOnMissing: true,
								transform: async (content) => {
									return await sharp(content)
										.resize({
											width: 300,
											withoutEnlargement: true,
										})
										.webp({
											quality: 80,
										})
										.toBuffer();
								},
							},
							{
								from: 'resources/images/**/*.{png,jpg,jpeg}',
								to: ({ absoluteFilename }) => {
									const relative = path.relative(
										path.resolve(__dirname, 'resources/images'),
										absoluteFilename,
									);
									const dir = path.dirname(relative);
									const name = path.basename(relative, path.extname(relative));
									return `dist/images/${dir}/${name}.webp`;
								},
								noErrorOnMissing: true,
								transform: async (content) => {
									return await sharp(content)
										.webp({
											quality: 80,
											effort: 6,
										})
										.toBuffer();
								},
							},
						],
					}),
				]
			: []),
	],
};
