<?php
/**
 * @var string $title
 * @var string $subtitle
 * @var array|null $image_desktop
 * @var array|null $image_mobile
 * @var bool $has_desktop
 * @var bool $has_mobile
 */

if ( ! defined( 'WPINC' ) ) {
	exit();
}
?>

<section class="hero-banner <?php echo $has_desktop ? 'has-image' : 'no-image'; ?>">
	<?php if ( $has_desktop || $has_mobile ) { ?>
	<div class="hero-banner__bg">
		<?php if ( $has_desktop && $image_desktop ) { ?>
		<img
			class="hero-banner__bg-desktop <?php echo $has_mobile ? 'hidden-on-mobile' : ''; ?>"
			src="<?php echo esc_url( $image_desktop['src'] ); ?>"
			alt="<?php echo esc_attr( $image_desktop['alt'] ); ?>"
			width="<?php echo esc_attr( $image_desktop['width'] ); ?>"
			height="<?php echo esc_attr( $image_desktop['height'] ); ?>"
		/>
		<?php } ?>
		<?php if ( $has_mobile && $image_mobile ) { ?>
		<img
			class="hero-banner__bg-mobile"
			src="<?php echo esc_url( $image_mobile['src'] ); ?>"
			alt="<?php echo esc_attr( $image_mobile['alt'] ); ?>"
			width="<?php echo esc_attr( $image_mobile['width'] ); ?>"
			height="<?php echo esc_attr( $image_mobile['height'] ); ?>"
		/>
		<?php } ?>
	</div>
	<?php } ?>

	<div class="hero-banner__inner">
		<h1 class="hero-banner__title"><?php echo esc_html( $title ); ?></h1>
		<p class="hero-banner__subtitle"><?php echo esc_html( $subtitle ); ?></p>
	</div>
</section>
