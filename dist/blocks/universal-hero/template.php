<?php
/**
 * @var string $eyebrow
 * @var string $title
 * @var string $subtitle
 * @var array $buttons
 * @var array $fields
 */

if ( ! defined( 'WPINC' ) ) {
	exit();
}

$stats = $fields['stats'] ?? [];

// Helper: Parse *asterisks* to original .accent spans
$formatted_title = preg_replace('/\*(.*?)\*/', '<span class="accent">$1</span>', $title);
?>

<section class="hero" aria-label="Hero">
    <div class="hero-bg" aria-hidden="true"></div>
    
    <?php if ( $eyebrow ) : ?>
        <div class="hero-eyebrow" role="banner">
            <span class="eyebrow-dot" aria-hidden="true"></span>
            <?php echo esc_html( $eyebrow ); ?>
        </div>
    <?php endif; ?>
    
    <h1 class="hero-headline">
        <?php echo $formatted_title; ?>
    </h1>

    <?php if ( $subtitle ) : ?>
        <p class="hero-sub">
            <?php echo esc_html( $subtitle ); ?>
        </p>
    <?php endif; ?>

    <?php if ( ! empty( $buttons ) ) : ?>
        <div class="hero-actions">
            <?php foreach ( $buttons as $button ) :
                $link = $button['link'];
                $style = $button['style'];
                if ( ! empty( $link ) ) : 
                    $btn_class = ($style === 'primary') ? 'btn-hero' : 'btn-hero-outline';
                    ?>
                    <a href="<?php echo esc_url( $link['url'] ); ?>" 
                       target="<?php echo esc_attr( $link['target'] ?: '_self' ); ?>"
                       class="<?php echo esc_attr($btn_class); ?>">
                        <?php echo esc_html( $link['title'] ); ?>
                        <?php if ($style === 'outline') : ?>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        <?php endif; ?>
                    </a>
                <?php endif;
            endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ( ! empty( $stats ) ) : ?>
        <div class="hero-stats" role="region" aria-label="Key statistics">
            <?php foreach ( $stats as $stat ) : ?>
                <div class="hero-stat">
                    <span class="hero-stat-num">
                        <?php echo esc_html( $stat['number'] ); ?><span><?php echo esc_html( $stat['suffix'] ); ?></span>
                    </span>
                    <span class="hero-stat-label"><?php echo esc_html( $stat['label'] ); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
