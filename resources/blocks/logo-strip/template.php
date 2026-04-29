<?php
/**
 * @var array $fields The ACF fields for the block.
 * @var array $data The array with HTML for the logos.
 */

use Baseline\Helpers\Core\BlockHelper;

if ( ! defined( 'WPINC' ) ) {
	exit(); // Prevent direct access
}
?>
<section class="logo-strip">
	<?php if ( ! empty( $data ) ) { ?>
		<div>
			<div class="inner-wrapper logos-slider">
				<div class="logo-wrapper swiper-wrapper">
		<?php foreach ( $data as $item ) { ?>
						<div class="logo swiper-slide">
							<?php //phpcs:ignore
							echo $item;
			?>
						</div>
					<?php } ?>
				</div>
			</div>
		</div>
	<?php } else { ?>
		<?php BlockHelper::admin_placeholder( 'Logo Strip', 'Click here to open the form for adding logos.' ); ?>
	<?php } ?>
</section>
