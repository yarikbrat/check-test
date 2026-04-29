<?php
/**
 * @var array $template The template for the inner blocks.
 * @var array $fields The ACF fields for the block.
 */

if ( ! defined( 'WPINC' ) ) {
	exit(); // Prevent direct access
}

use Baseline\Helpers\Media\ImageHelper;

$image     = ImageHelper::prepare_image_props( $fields['background_image'] );
$has_video = ! empty( $fields['background_video'] );
?>

<section class="homepage-hero">
	<?php if ( $has_video || ! empty( $image ) ) { ?>
	<div class="video-background">
		<?php if ( $has_video ) { ?>
		<video autoplay muted playsinline>
			<source src="<?php echo esc_url( $fields['background_video'] ); ?>" type="video/mp4">
		</video>
		<?php } ?>
		<?php
		if ( ! empty( $image ) ) {
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- ImageHelper::render_image() returns pre-escaped HTML
			echo ImageHelper::render_image( $image );
		}
		?>
	</div>
	<?php } ?>
	<div class="inner-wrapper">
		<InnerBlocks allowedBlocks="<?= esc_attr( wp_json_encode( [ 'core/heading', 'core/paragraph', 'core/spacer' ] ) ); ?>"
			template="<?= esc_attr( wp_json_encode( $template ) ); ?>" class="inner-content" />
	</div>
</section>
