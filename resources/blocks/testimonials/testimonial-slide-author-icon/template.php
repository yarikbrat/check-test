<?php
use Baseline\Utils\ImageUtils;

if ( ! defined( 'WPINC' ) ) {
	exit(); // Prevent direct access
}

$fields      = get_fields() ?: [];
$image_raw   = $fields['author_icon'] ?? null;
$image_props = ImageUtils::prepare_image_props(
	is_array( $image_raw ) ? $image_raw : [],
	[ 'testimonial-slide-author__img' ],
	'55x55',
);

if ( ! is_admin() && ! empty( $image_props['is_placeholder'] ) ) {
	return;
}
?>
<figure class="testimonial-slide-author__figure">
	<?php echo wp_kses_post( ImageUtils::render_image( $image_props ) ); ?>
</figure>
