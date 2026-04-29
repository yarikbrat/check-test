<?php
/**
 * @var array $data
 */

$wrapper_classes = [ 'hero', 'universal-hero-v2' ]; 
$wrapper_classes[] = 'is-align-' . $data['alignment'];
$wrapper_classes[] = 'is-theme-' . $data['theme_color'];

if ( $data['right_content_type'] !== 'none' || ($data['stats_position'] === 'right' && !empty($data['stats'])) ) {
	$wrapper_classes[] = 'has-side-content';
}

$anchor = ! empty( $data['anchor'] ) ? 'id="' . esc_attr( $data['anchor'] ) . '"' : '';
$arrow_svg = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>';
?>

<section class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>" <?php echo $anchor; ?> aria-label="Hero">
	<div class="hero-bg" aria-hidden="true"></div>
	
	<?php if ( $data['show_orbs'] ) : ?>
		<div class="uh-orb uh-orb-1"></div>
		<div class="uh-orb uh-orb-2"></div>
	<?php endif; ?>

	<?php if ( ! empty( $data['eyebrow'] ) ) : ?>
		<div class="hero-eyebrow" role="banner">
			<span class="eyebrow-dot" aria-hidden="true"></span>
			<?php echo esc_html( $data['eyebrow'] ); ?>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $data['title'] ) ) : ?>
		<h1 class="hero-headline">
			<?php 
			echo wp_kses( $data['title'], [
				'em' => [],
				'span' => [ 'class' => [] ],
				'br' => [],
			] ); 
			?>
		</h1>
	<?php endif; ?>

	<?php if ( ! empty( $data['subtitle'] ) ) : ?>
		<p class="hero-sub"><?php echo esc_html( $data['subtitle'] ); ?></p>
	<?php endif; ?>

	<div class="hero-actions">
		<?php foreach ( $data['buttons'] as $button ) : ?>
			<?php 
			$link = $button['link'] ?? '#';
			$text = $button['text'] ?? '';
			$style = $button['style'] ?? 'primary';
			$show_arrow = $button['show_arrow'] ?? false;
			$btn_class = ($style === 'primary') ? 'btn-hero' : 'btn-hero-outline';
			?>
			<a href="<?php echo esc_url( $link ); ?>" class="<?php echo esc_attr($btn_class); ?>">
				<?php echo esc_html( $text ); ?>
				<?php if ( $show_arrow ) echo $arrow_svg; ?>
			</a>
		<?php endforeach; ?>
	</div>

	<?php if ( ! empty( $data['stats'] ) && $data['stats_position'] === 'below' ) : ?>
		<div class="hero-stats" role="region" aria-label="Key statistics">
			<?php foreach ( $data['stats'] as $stat ) : ?>
				<div class="hero-stat">
					<span class="hero-stat-num">
						<?php echo esc_html( $stat['prefix'] ?? '' ); ?><span><?php echo esc_html( $stat['number'] ?? '0' ); ?></span><?php echo esc_html( $stat['suffix'] ?? '' ); ?>
					</span>
					<span class="hero-stat-label"><?php echo esc_html( $stat['label'] ?? '' ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
