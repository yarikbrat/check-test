<?php
/**
 * @var array $data
 */

$wrapper_classes = [ 'hero', 'universal-hero-v2' ]; 
$wrapper_classes[] = 'is-align-' . $data['alignment'];
$wrapper_classes[] = 'is-theme-' . $data['theme_color'];
$wrapper_classes[] = 'title-size-' . $data['title_size'];
$wrapper_classes[] = 'padding-' . $data['padding_size'];

$has_right_content = $data['right_content_type'] !== 'none' || ($data['stats_position'] === 'right' && !empty($data['stats']));

if ( $has_right_content ) {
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

	<div class="uh-container">
		<div class="uh-content-col">
			<?php if ( ! empty( $data['eyebrow'] ) ) : ?>
				<div class="hero-eyebrow" role="banner">
					<span class="eyebrow-dot dot-color-<?php echo esc_attr($data['eyebrow_dot_color']); ?>" aria-hidden="true"></span>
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

			<?php if ( ! empty( $data['buttons'] ) ) : ?>
				<div class="hero-actions">
					<?php foreach ( $data['buttons'] as $button ) : ?>
						<?php 
						$link = $button['link'] ?? '#';
						$text = $button['text'] ?? '';
						$style = $button['style'] ?? 'primary';
						$size = $button['size'] ?? 'default';
						$show_arrow = $button['show_arrow'] ?? false;
						
						$btn_classes = [];
						if ($style === 'primary') {
							$btn_classes[] = 'btn-hero';
						} elseif ($style === 'primary_bg') {
							$btn_classes[] = 'btn-hero-primary-bg';
						} else {
							$btn_classes[] = 'btn-hero-outline';
						}
						
						if ($size === 'small') {
							$btn_classes[] = 'btn-small';
						}
						?>
						<a href="<?php echo esc_url( $link ); ?>" class="<?php echo esc_attr(implode(' ', $btn_classes)); ?>">
							<?php echo esc_html( $text ); ?>
							<?php if ( $show_arrow ) echo $arrow_svg; ?>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $data['trust_items'] ) ) : ?>
				<div class="hero-trust-bar">
					<?php foreach ( $data['trust_items'] as $item ) : ?>
						<div class="hero-trust-item">
							<?php if ( ! empty( $item['icon'] ) ) : ?>
								<span class="trust-icon"><?php echo esc_html( $item['icon'] ); ?></span>
							<?php endif; ?>
							<?php echo esc_html( $item['text'] ); ?>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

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
		</div>

		<?php if ( $has_right_content ) : ?>
			<div class="uh-side-col">
				<?php if ( $data['right_content_type'] === 'compliance' && ! empty( $data['compliance_cards'] ) ) : ?>
					<div class="compliance-cards">
						<?php foreach ( $data['compliance_cards'] as $card ) : ?>
							<div class="comp-card">
								<div class="comp-icon theme-<?php echo esc_attr( $card['color'] ?? 'violet' ); ?>">
									<?php echo esc_html( $card['icon'] ?? '' ); ?>
								</div>
								<div class="comp-body">
									<div class="comp-title"><?php echo esc_html( $card['title'] ?? '' ); ?></div>
									<div class="comp-desc"><?php echo esc_html( $card['desc'] ?? '' ); ?></div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( $data['stats_position'] === 'right' && ! empty( $data['stats'] ) ) : ?>
					<div class="hero-stats side-stats">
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

				<?php if ( $data['right_content_type'] === 'image' && ! empty( $data['image'] ) ) : ?>
					<div class="hero-side-image">
						<img src="<?php echo esc_url( $data['image']['url'] ); ?>" alt="<?php echo esc_attr( $data['image']['alt'] ); ?>">
					</div>
				<?php endif; ?>

				<?php if ( $data['right_content_type'] === 'form' && ! empty( $data['form_shortcode'] ) ) : ?>
					<div class="hero-side-form">
						<?php echo do_shortcode( $data['form_shortcode'] ); ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
