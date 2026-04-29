<?php

declare( strict_types=1 );

namespace Baseline\Modules\Yoast;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

use Baseline\Services\Language\LanguageService;

/**
 * Class BreadcrumbsHandler
 *
 * Handles breadcrumb generation and rendering for Yoast SEO integration.
 */
class Breadcrumbs {

	/**
	 * Initialize breadcrumbs functionality.
	 */
	public static function init(): void {

		// Filter to modify Yoast SEO schema breadcrumbs
		add_filter( 'wpseo_schema_breadcrumb', [ self::class, 'filter_yoast_schema_breadcrumbs' ], 10, 2 );

		// Filter to modify Yoast SEO schema graph pieces
		add_filter( 'wpseo_schema_graph_pieces', [ self::class, 'filter_schema_graph_pieces' ], 10, 2 );
	}

	/**
	 * Cached instance of LanguageService.
	 *
	 * @var LanguageService|null
	 */
	private static ?LanguageService $language_service = null;

	/**
	 * Get language service instance for handling language-related functionality.
	 *
	 * @return LanguageService Instance of LanguageService for language operations.
	 */
	private static function get_language_service(): LanguageService {
		if ( self::$language_service === null ) {
			self::$language_service = new LanguageService();
		}

		return self::$language_service;
	}

	/**
	 * Filter the Yoast SEO schema breadcrumbs to match our custom breadcrumbs.
	 *
	 * @param array $breadcrumb_data The breadcrumb data.
	 * @param mixed $context The context object.
	 *
	 * @return array Modified breadcrumb data.
	 */
	public static function filter_yoast_schema_breadcrumbs( array $breadcrumb_data, mixed $context ): array {
		// Get the current post-ID
		$post_id = get_the_ID();
		if ( ! $post_id ) {
			return $breadcrumb_data;
		}

		// Get our custom breadcrumbs
		$custom_breadcrumbs = self::get_breadcrumbs_array( $post_id );

		// If we don't have valid breadcrumbs, return the original data
		if ( empty( $custom_breadcrumbs['links'] ) || ! is_array( $custom_breadcrumbs['links'] ) ) {
			return $breadcrumb_data;
		}

		// Create a new itemListElement array based on our custom breadcrumbs
		$item_list_element = [];
		$position          = 1;

		foreach ( $custom_breadcrumbs['links'] as $link ) {

			// For the last item (current page), we don't include the URL in some cases
			if ( empty( $link['is_last'] ) ) {
				$item = [
					'@type'    => 'ListItem',
					'position' => $position,
					'item'     => [
						'@type' => 'WebPage',
						'@id'   => $link['url'],
						'url'   => $link['url'],
						'name'  => $link['text'],
					],
				];
			} else {
				$item['item'] = [
					'@type' => 'WebPage',
					'@id'   => get_permalink( $post_id ),
					'name'  => $link['text'],
				];
			}

			$item_list_element[] = $item;
			++$position;
		}

		// Replace the original itemListElement with our custom one
		$breadcrumb_data['itemListElement'] = $item_list_element;

		return $breadcrumb_data;
	}

	/**
	 * Filter the schema graph pieces to ensure our breadcrumb modifications are applied.
	 *
	 * @param array $pieces The schema pieces.
	 * @param mixed $context The context object.
	 *
	 * @return array Modified schema pieces.
	 */
	public static function filter_schema_graph_pieces( array $pieces, mixed $context ): array {
		// This ensures our breadcrumb filter is applied to all schema pieces
		// that might contain breadcrumb data
		return $pieces;
	}

	/**
	 * Generate breadcrumb array using Yoast SEO for a Baseline theme WordPress setup.
	 *
	 * @param int $post_id WordPress post/page ID for which to generate breadcrumbs.
	 *
	 * @return array Breadcrumbs array with 'is_published', 'links', and 'separator'.
	 */
	public static function get_breadcrumbs_array( int $post_id ): array {
		// Check if Yoast SEO is active; return empty breadcrumbs if not
		if ( ! self::is_yoast_active() ) {
			return self::get_empty_breadcrumbs();
		}

		// Handle language switching for accurate breadcrumbs
		$language_data = self::handle_language_switching( $post_id );

		// Get breadcrumb links from Yoast
		$links = self::get_yoast_breadcrumbs( $post_id );

		// Process breadcrumb links
		$breadcrumbs_data = self::process_breadcrumb_links( $links, $post_id );

		// Revert to original language after breadcrumb generation
		self::get_language_service()->switch_language( $language_data['previous_language'] );

		return [
			'is_published' => $breadcrumbs_data['is_published'],
			'links'        => $breadcrumbs_data['breadcrumbs'],
			'separator'    => self::get_yoast_separator(),
		];
	}

	/**
	 * Check if Yoast SEO is active and breadcrumbs functionality is available.
	 *
	 * @return bool True if Yoast SEO is active, false otherwise.
	 */
	private static function is_yoast_active(): bool {
		return function_exists( 'YoastSEO' ) && class_exists( 'WPSEO_Breadcrumbs' );
	}

	/**
	 * Handle language switching for breadcrumb generation.
	 *
	 * @param int $post_id The post-ID to get language for.
	 *
	 * @return array Language data with previous and post language.
	 */
	private static function handle_language_switching( int $post_id ): array {
		$language_service  = self::get_language_service();
		$previous_language = $language_service->get_current_language();
		$post_language     = $language_service->get_post_language_code( $post_id );

		$language_service->switch_language( $post_language );

		return [
			'previous_language' => $previous_language,
			'post_language'     => $post_language,
		];
	}

	/**
	 * Process breadcrumb links from Yoast SEO.
	 *
	 * @param array $links Raw breadcrumb links from Yoast.
	 * @param int   $post_id The post-ID.
	 *
	 * @return array Processed breadcrumbs' data.
	 */
	private static function process_breadcrumb_links( array $links, int $post_id ): array {
		$breadcrumbs  = [];
		$is_published = true;

		if ( empty( $links ) ) {
			return [
				'breadcrumbs'  => [],
				'is_published' => false,
			];
		}

		$i = 0;

		// Format breadcrumb links
		foreach ( $links as $link ) {
			$url           = $link['url'] ?? '';
			$breadcrumbs[] = [
				'url'     => esc_url( $url, '/' ),
				'text'    => $i === 0 ? __( 'Home', 'baseline' ) : $link['text'],
				'is_last' => false,
			];
			++$i;
		}

		// Add a custom post-type archive link if needed
		$breadcrumbs = self::maybe_add_cpt_archive_link( $breadcrumbs, $post_id );

		// Set 'is_last' flag and check for publication status
		foreach ( $breadcrumbs as $i => &$b ) {
			$b['is_last'] = ( $i === count( $breadcrumbs ) - 1 );
			if ( empty( $b['url'] ) || empty( $b['text'] ) ) {
				$is_published = false;
			}
		}
		unset( $b );

		return [
			'breadcrumbs'  => $breadcrumbs,
			'is_published' => $is_published,
		];
	}

	/**
	 * Add a custom post-type archive link if missing and applicable.
	 *
	 * @param array $breadcrumbs Current breadcrumbs array.
	 * @param int   $post_id The post-ID.
	 *
	 * @return array Updated breadcrumbs array.
	 */
	private static function maybe_add_cpt_archive_link( array $breadcrumbs, int $post_id ): array {
		$post = get_post( $post_id );

		// Only process for custom post types
		if ( ! $post || in_array( $post->post_type, [ 'page', 'post' ], true ) ) {
			return $breadcrumbs;
		}

		$permalink = get_permalink( $post_id );

		if ( ! $permalink ) {
			return $breadcrumbs;
		}

		// Remove home URL and trailing slash
		$permalink = str_replace( home_url(), '', $permalink );
		$permalink = trim( $permalink, '/' );

		$segments       = explode( '/', $permalink );
		$total_segments = count( $segments );

		if ( $total_segments <= 1 ) {
			return $breadcrumbs;
		}

		$clean_slug = str_starts_with( $segments[0], '/' ) ? $segments[0] : '/' . $segments[0];

		$parent_page_id = url_to_postid( $clean_slug );
		if ( ! $parent_page_id ) {
			return $breadcrumbs;
		}

		$parent_page = get_post( $parent_page_id );
		if ( ! $parent_page ) {
			return $breadcrumbs;
		}

		$archive_url = get_permalink( $parent_page_id );

		// Check if the archive URL is already present.
		foreach ( $breadcrumbs as $crumb ) {
			if ( rtrim( $crumb['url'], '/' ) === rtrim( $archive_url, '/' ) ) {
				return $breadcrumbs;
			}
		}

		// Insert archive link before the last item.
		$last          = array_pop( $breadcrumbs );
		$breadcrumbs[] = [
			'url'     => esc_url( $archive_url ),
			'text'    => $parent_page->post_title,
			'is_last' => false,
		];

		if ( $last ) {
			$breadcrumbs[] = $last;
		}

		return $breadcrumbs;
	}

	/**
	 * Get breadcrumb array using Yoast SEO.
	 *
	 * @param int $post_id The post-ID to fetch breadcrumbs for.
	 *
	 * @return array Array of breadcrumb links from Yoast.
	 */
	private static function get_yoast_breadcrumbs( int $post_id ): array {
		if ( ! $post_id ) {
			return [];
		}

		$indexable = self::get_or_create_indexable( $post_id );

		if ( ! $indexable ) {
			return [];
		}

		$class_names = [
			\Yoast\WP\SEO\Presenters\Breadcrumbs_Presenter::class,
			\Yoast\WP\SEO\Memoizers\Meta_Tags_Context_Memoizer::class,
			\Yoast\WP\SEO\Repositories\Indexable_Repository::class,
		];

		foreach ( $class_names as $class_name ) {
			if ( ! class_exists( $class_name ) ) {
				error_log( 'Class ' . $class_name . ' missing inside Yoast module.' );

				return [];
			}
		}

		$presenter = new \Yoast\WP\SEO\Presenters\Breadcrumbs_Presenter();
		$indexable = self::get_or_create_indexable( $post_id );

		if ( ! $indexable ) {
			return [];
		}

		$context                 = \YoastSEO()->classes->get( \Yoast\WP\SEO\Memoizers\Meta_Tags_Context_Memoizer::class )->get( $indexable, 'Post_Type' );
		$presentation            = apply_filters( 'wpseo_frontend_presentation', $context->presentation, $context );
		$presenter->presentation = $presentation;

		$crumbs = $presenter->get();

		return is_array( $crumbs ) && ! empty( $crumbs ) ? $crumbs : [];
	}

	/**
	 * Get or create an indexable for a post.
	 *
	 * @param int $post_id The post-ID.
	 *
	 * @return object|null The indexable object or null.
	 */
	private static function get_or_create_indexable( int $post_id ): ?object {
		$indexable_repository = \YoastSEO()->classes->get( \Yoast\WP\SEO\Repositories\Indexable_Repository::class );
		$indexable            = $indexable_repository->find_by_id_and_type( $post_id, 'post' );

		if ( ! $indexable ) {
			$post = get_post( $post_id );
			if ( ! $post ) {
				return null;
			}

			$indexable = $indexable_repository->query()->create(
				[
					'object_id'       => $post_id,
					'object_type'     => 'post',
					'object_sub_type' => $post->post_type,
				]
			);
		}

		return $indexable;
	}

	/**
	 * Get empty breadcrumbs structure when Yoast SEO is not active or no breadcrumbs are available.
	 *
	 * @return array Empty breadcrumbs array with no links and empty separator.
	 */
	private static function get_empty_breadcrumbs(): array {
		return [
			'links'     => [],
			'separator' => '',
		];
	}

	/**
	 * Get separator from Yoast SEO settings for breadcrumb display.
	 *
	 * @return string Separator character or empty string if not set.
	 */
	private static function get_yoast_separator(): string {
		if ( class_exists( 'WPSEO_Options' ) ) {
			$sep = \WPSEO_Options::get( 'breadcrumbs-sep' );
			if ( ! empty( $sep ) ) {
				return $sep;
			}
		}

		return '';
	}

	/**
	 * Render breadcrumbs for a given post-ID.
	 *
	 * @param int $post_id The ID of the post to generate breadcrumbs for.
	 *
	 * @return string HTML markup for the breadcrumbs.
	 */
	public static function render_breadcrumbs( int $post_id ): string {

		$breadcrumbs = self::get_breadcrumbs_array( $post_id );

		// Return early if no breadcrumbs.
		if ( empty( $breadcrumbs['links'] ) || ! is_array( $breadcrumbs['links'] ) ) {
			return '';
		}

		$separator = $breadcrumbs['separator'];
		$html      = '<div class="breadcrumbs-wrap"><div class="breadcrumbs">';

		// Check if breadcrumbs are published.
		if ( empty( $breadcrumbs['is_published'] ) && is_admin() ) {
			$html .= 'Breadcrumbs will be shown here after publishing';
		} else {
			// Loop through breadcrumbs and generate HTML.
			foreach ( $breadcrumbs['links'] as $link ) {
				if ( ! empty( $link['is_last'] ) ) {
					$html .= '<span>' . $link['text'] . '</span>';
				} else {
					$html .= '<a href="' . $link['url'] . '">' . $link['text'] . '</a><span>' . $separator . '</span>';
				}
			}
		}

		$html .= '</div></div>';

		return $html;
	}
}
