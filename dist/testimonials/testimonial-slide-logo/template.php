<?php
/**
 * @var string $content     InnerBlocks rendered HTML.
 * @var bool   $is_preview  True during backend preview render.
 */

use Baseline\Utils\ImageUtils;

if ( ! defined( 'WPINC' ) ) {
	exit(); // Prevent direct access
}

$fields      = get_fields() ?: [];
$image_raw   = $fields['slide_logo'] ?? null;
$image_props = ImageUtils::prepare_image_props(
	is_array( $image_raw ) ? $image_raw : [],
	[ 'testimonial-slide-logo__img' ],
	'227x59',
);

if ( ! is_admin() && ! empty( $image_props['is_placeholder'] ) ) {
	return;
}
?>
<figure class="testimonial-slide-logo">
	<?php echo wp_kses_post( ImageUtils::render_image( $image_props ) ); ?>
</figure>
