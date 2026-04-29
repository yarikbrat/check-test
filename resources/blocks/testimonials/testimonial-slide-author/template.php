<?php
/**
 * @var string $content     InnerBlocks rendered HTML.
 * @var bool   $is_preview  True during backend preview render.
 */

if ( ! defined( 'WPINC' ) ) {
	exit(); // Prevent direct access
} ?>
<div class="author">
	<?php if ( $is_preview ) { ?>
		<?php
		$allowed_blocks_json = wp_json_encode( [ 'baseline/testimonial-slide-author-icon', 'core/group', 'core/paragraph' ] );
		$template_array      = [
			[ 'baseline/testimonial-slide-author-icon' ],
			[
				'core/group',
				[ 'className' => 'info' ],
				[
					[
						'core/paragraph',
						[
							'className'   => 'name',
							'placeholder' => 'Name',
						],
					],
					[
						'core/paragraph',
						[
							'className'   => 'position',
							'placeholder' => 'Position',
						],
					],
				],
			],
		];
		$template_json       = wp_json_encode( $template_array );
		?>
	<InnerBlocks allowedBlocks="<?= esc_attr( $allowed_blocks_json ); ?>" template="<?= esc_attr( $template_json ); ?>"
		templateLock="all" />
	<?php } else { ?>
		<?php echo wp_kses_post( $content ); ?>
	<?php } ?>
</div>
