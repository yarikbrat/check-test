<?php
/**
 * @var array $classes
 * @var string $eyebrow
 * @var string $title
 * @var string $subtitle
 * @var array $buttons
 * @var bool $show_grid
 * @var bool $show_orbs
 * @var string $right_content_type
 * @var array|null $image
 * @var string $form_shortcode
 * @var array $stats
 */

if ( ! defined( 'WPINC' ) ) {
	exit();
}
?>

<section class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
	<?php if ( $show_grid ) : ?>
		<div class="uh-grid" aria-hidden="true"></div>
	<?php endif; ?>
	
	<?php if ( $show_orbs ) : ?>
		<div class="uh-orbs" aria-hidden="true">
			<div class="uh-orb uh-orb-1"></div>
			<div class="uh-orb uh-orb-2"></div>
			<div class="uh-orb uh-orb-3"></div>
		</div>
	<?php endif; ?>

	<div class="uh-inner">
		<div class="uh-content">
			<?php if ( ! empty( $eyebrow ) ) : ?>
				<div class="uh-eyebrow">
					<span class="uh-eyebrow-dot" aria-hidden="true"></span>
					<?php echo esc_html( $eyebrow ); ?>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $title ) ) : ?>
				<h1 class="uh-title">
					<?php 
					// Allowing some HTML for the gradient/accent part (e.g. <em> or <span>)
					echo wp_kses( $title, [
						'em' => [],
						'span' => [ 'class' => [] ],
						'br' => [],
					] ); 
					?>
				</h1>
			<?php endif; ?>

			<?php if ( ! empty( $subtitle ) ) : ?>
				<p class="uh-subtitle"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $buttons ) ) : ?>
				<div class="uh-actions">
					<?php foreach ( $buttons as $button ) : ?>
						<?php 
						$link = $button['link'] ?? '#';
						$text = $button['text'] ?? '';
						$style = $button['style'] ?? 'primary';
						?>
						<a href="<?php echo esc_url( $link ); ?>" class="uh-btn uh-btn--<?php echo esc_attr( $style ); ?>">
							<?php echo esc_html( $text ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( $right_content_type !== 'none' ) : ?>
			<div class="uh-right">
				<?php if ( $right_content_type === 'image' && ! empty( $image ) ) : ?>
					<div class="uh-image-wrap">
						<img src="<?php echo esc_url( $image['src'] ); ?>" 
							 alt="<?php echo esc_attr( $image['alt'] ); ?>" 
							 width="<?php echo esc_attr( $image['width'] ); ?>" 
							 height="<?php echo esc_attr( $image['height'] ); ?>">
					</div>
				<?php elseif ( $right_content_type === 'form' && ! empty( $form_shortcode ) ) : ?>
					<div class="uh-form-wrap">
						<?php echo do_shortcode( $form_shortcode ); ?>
					</div>
				<?php elseif ( $right_content_type === 'stat_card' && ! empty( $stats ) ) : ?>
					<div class="uh-stats">
						<?php foreach ( $stats as $stat ) : ?>
							<div class="uh-stat">
								<span class="uh-stat-num">
									<?php echo esc_html( $stat['prefix'] ?? '' ); ?>
									<span class="uh-stat-val"><?php echo esc_html( $stat['number'] ?? '0' ); ?></span>
									<?php echo esc_html( $stat['suffix'] ?? '' ); ?>
								</span>
								<span class="uh-stat-label"><?php echo esc_html( $stat['label'] ?? '' ); ?></span>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
