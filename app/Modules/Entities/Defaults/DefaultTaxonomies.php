<?php
declare( strict_types=1 );

namespace Baseline\Modules\Entities\Defaults;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class DefaultTaxonomies.
 *
 * Modifies default taxonomies.
 */
class DefaultTaxonomies {

	/**
	 * Modify the taxonomy arguments.
	 *
	 * @param array  $args     The taxonomy settings.
	 * @param string $taxonomy The taxonomy name.
	 *
	 * @return array
	 */
	public static function modify_taxonomy_args( array $args, string $taxonomy ): array {
		if ( in_array( $taxonomy, [ 'post_tag', 'category' ], true ) ) {
			$args['public']            = false;
			$args['show_ui']           = false;
			$args['show_in_rest']      = false;
			$args['show_admin_column'] = false;
			$args['show_in_graphql']   = false;
		}

		return $args;
	}

	/**
	 * Modify default taxonomies.
	 *
	 * @return void
	 */
	public static function modify(): void {
		add_filter(
			'register_taxonomy_args',
			[ self::class, 'modify_taxonomy_args' ],
			10,
			2
		);
	}
}
