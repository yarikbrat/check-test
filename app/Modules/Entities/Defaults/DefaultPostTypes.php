<?php
declare( strict_types=1 );

namespace Baseline\Modules\Entities\Defaults;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class DefaultPostTypes.
 *
 * Modifies default post types.
 */
class DefaultPostTypes {

	/**
	 * Modify the default post type.
	 *
	 * @param array  $args The post type settings.
	 * @param string $post_type The post type name.
	 *
	 * @return array The modified post type settings.
	 */
	public static function modify_post_type_args( array $args, string $post_type ): array {
		if ( $post_type === 'post' ) {
			$args['public']       = false;
			$args['show_ui']      = false;
			$args['show_in_menu'] = false;
			$args['show_in_rest'] = false;
		}

		return $args;
	}

	/**
	 * Modify default post types.
	 *
	 * This method is used to modify default post types.
	 *
	 * @return void
	 */
	public static function modify(): void {
		add_filter(
			'register_post_type_args',
			[ self::class, 'modify_post_type_args' ],
			10,
			2
		);
	}
}
