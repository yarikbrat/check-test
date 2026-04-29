<?php
/**
 * @var array $fields The ACF fields for the block.
 */

use Baseline\Helpers\Core\BlockHelper;

if ( ! defined( 'WPINC' ) ) {
	exit(); // Prevent direct access
}
?>


<?php if ( ! empty( $fields['code'] ) ) { ?>
<div class="img-wrapper">
	<div class="code-block">
		<div class="container container-wide">
			<pre class="line-numbers language-clike"><code class="language-clike"><?= esc_html( $fields['code'] ); ?></code>
				<div class="circles">
					<div class="circle"></div>
					<div class="circle"></div>
					<div class="circle"></div>
				</div>
			</pre>
		</div>
	</div>
</div>
<?php } else { ?>
	<?php BlockHelper::admin_placeholder( 'Code', 'Click here to open the form for adding code.' ); ?>
<?php } ?>
