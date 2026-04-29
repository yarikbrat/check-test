<?php

namespace Baseline\Modules\Entities\Traits;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Trait Labels.
 *
 * Provides full set of labels for custom post types.
 */
trait Labels {

	/**
	 * Generate full set of labels for custom post types.
	 *
	 * @param string      $singular Singular label.
	 * @param string|null $plural Plural label.
	 *
	 * @return array Array of labels.
	 */
	final public static function post_type_labels( string $singular, ?string $plural = null ): array {
		$plural = $plural ?: $singular . 's';

		return [
			'name'                  => $plural,
			'singular_name'         => $singular,
			'add_new'               => 'Add New',
			'add_new_item'          => sprintf( 'Add New %s', $singular ),
			'edit_item'             => sprintf( 'Edit %s', $singular ),
			'new_item'              => sprintf( 'New %s', $singular ),
			'view_item'             => sprintf( 'View %s', $singular ),
			'view_items'            => sprintf( 'View %s', $plural ),
			'search_items'          => sprintf( 'Search %s', $plural ),
			'not_found'             => sprintf( 'No %s found', strtolower( $plural ) ),
			'not_found_in_trash'    => sprintf( 'No %s found in Trash', strtolower( $plural ) ),
			'parent_item_colon'     => sprintf( 'Parent %s:', $singular ),
			'all_items'             => sprintf( 'All %s', $plural ),
			'archives'              => sprintf( '%s Archives', $singular ),
			'attributes'            => sprintf( '%s Attributes', $singular ),
			'insert_into_item'      => sprintf( 'Insert into %s', strtolower( $singular ) ),
			'uploaded_to_this_item' => sprintf( 'Uploaded to this %s', strtolower( $singular ) ),
			'featured_image'        => 'Featured image',
			'set_featured_image'    => 'Set featured image',
			'remove_featured_image' => 'Remove featured image',
			'use_featured_image'    => 'Use as featured image',
			'menu_name'             => $plural,
			'filter_items_list'     => sprintf( 'Filter %s list', strtolower( $plural ) ),
			'items_list_navigation' => sprintf( '%s list navigation', $plural ),
			'items_list'            => sprintf( '%s list', $plural ),
		];
	}

	/**
	 * Generate a full set of labels for a taxonomy.
	 *
	 * @param string      $singular Singular label for the taxonomy.
	 * @param string|null $plural Optional plural label for the taxonomy. Defaults to singular + 's'.
	 *
	 * @return array Array of labels for the taxonomy.
	 */
	final public static function taxonomy_labels( string $singular, ?string $plural = null ): array {

		// Defaults to singular + 's'.
		$plural = $plural ?: $singular . 's';

		return [
			'name'                       => $plural,
			'singular_name'              => $singular,
			'search_items'               => sprintf( 'Search %s', $plural ),
			'popular_items'              => sprintf( 'Popular %s', $plural ),
			'all_items'                  => sprintf( 'All %s', $plural ),
			'parent_item'                => sprintf( 'Parent %s', $singular ),
			'parent_item_colon'          => sprintf( 'Parent %s:', $singular ),
			'edit_item'                  => sprintf( 'Edit %s', $singular ),
			'view_item'                  => sprintf( 'View %s', $singular ),
			'update_item'                => sprintf( 'Update %s', $singular ),
			'add_new_item'               => sprintf( 'Add New %s', $singular ),
			'new_item_name'              => sprintf( 'New %s Name', $singular ),
			'separate_items_with_commas' => sprintf( 'Separate %s with commas', strtolower( $plural ) ),
			'add_or_remove_items'        => sprintf( 'Add or remove %s', strtolower( $plural ) ),
			'choose_from_most_used'      => sprintf( 'Choose from the most used %s', strtolower( $plural ) ),
			'not_found'                  => sprintf( 'No %s found', strtolower( $plural ) ),
			'no_terms'                   => sprintf( 'No %s', strtolower( $plural ) ),
			'items_list_navigation'      => sprintf( '%s list navigation', $plural ),
			'items_list'                 => sprintf( '%s list', $plural ),
			'menu_name'                  => $plural,
		];
	}
}
