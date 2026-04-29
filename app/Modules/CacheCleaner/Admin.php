<?php

declare( strict_types=1 );

namespace Baseline\Modules\CacheCleaner;

use WP_Admin_Bar;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class Adminю
 *
 * Handles cache operations for the admin area of the Baseline WordPress theme.
 */
class Admin {

	/**
	 * Add a flush cache button to the admin bar.
	 *
	 * @param WP_Admin_Bar $admin_bar The admin bar instance.
	 *
	 * @return void
	 */
	public static function add_flush_cache_button( WP_Admin_Bar $admin_bar ): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		// Add parent menu 'Flush Cache'.
		$admin_bar->add_node(
			[
				'id'    => 'flush-cache',
				'title' => 'Flush Cache',
				'href'  => '#',
			]
		);

		// Add submenu 'Backend Cache'.
		$admin_bar->add_node(
			[
				'id'     => 'flush-backend-cache',
				'parent' => 'flush-cache',
				'title'  => 'Flush All Cache',
				'href'   => '#',
				'meta'   => [
					'onclick' => 'event.preventDefault(); if (confirm("Are you sure you want to flush the cache?")) { flushCache("backend"); }',
				],
			]
		);

		// Add JavaScript for AJAX request.
		add_action( 'admin_footer', [ self::class, 'add_flush_cache_script' ] );
		add_action( 'wp_footer', [ self::class, 'add_flush_cache_script' ] );
	}

	/**
	 * Add JavaScript for handling cache flush via AJAX.
	 *
	 * @return void
	 */
	public static function add_flush_cache_script(): void {
		?>
		<script type="text/javascript">
			function flushCache(type) {
				const nonce = '<?= esc_html( wp_create_nonce( 'flush_cache_nonce' ) ); ?>';
				const ajaxUrl = '<?= esc_html( admin_url( 'admin-ajax.php' ) ); ?>';
				const data = {
					action: type === 'backend' ? 'flush_backend_cache' : 'flush_frontend_cache',
					_wpnonce: nonce,
				};

				fetch(ajaxUrl, {
					method: 'POST',
					headers: {
						'Content-Type': 'application/x-www-form-urlencoded',
					},
					body: new URLSearchParams(data),
				}).then(response => response.json()).then(result => {
					if (result.success) {
						alert(result.data.message);
					} else {
						alert('Error flushing cache: ' + result.data.message);
					}
				}).catch(error => {
					console.error('Error:', error);
					alert('An error occurred while flushing the cache.');
				});
			}
		</script>
		<?php
	}
}
