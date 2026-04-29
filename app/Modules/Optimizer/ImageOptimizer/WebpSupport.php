<?php

declare( strict_types=1 );

namespace Baseline\Modules\Optimizer\ImageOptimizer;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class WebpSupport.
 *
 * Implements a sophisticated multi-level WebP browser support detection system
 * with dynamic session and cookie management based on HTTP_ACCEPT header hashing.
 *
 * Detection Flow (Priority Order):
 * 1. Session Check - Returns cached result from current request session
 * 2. Cookie Check - Reads persistent cookie, validates and stores in session
 * 3. HTTP_ACCEPT Detection - Server-side header analysis, sets both session+cookie
 * 4. JavaScript Fallback - Client-side canvas test, injects script for future requests
 * 5. Default Fallback - Sets session+cookie to false to prevent repeated detection
 *
 * Key Features:
 * - Dynamic Naming: Session keys and cookie names include HTTP_ACCEPT hash
 *   Format: webp_supported_{hash} and webp_support_{hash}
 * - Session Priority: Session overrides cookie for current request performance
 * - Hash Algorithm: 32-character MD5 hash of HTTP_ACCEPT header
 * - Cookie Management: 30-day expiration with proper WordPress constants
 * - JavaScript Detection: Canvas-based test with automatic cookie setting
 */
class WebpSupport {

	/**
	 * Get HTTP_ACCEPT hash for dynamic cookie/session naming.
	 *
	 * @return string 32-character MD5 hash or empty string.
	 */
	private static function get_accept_hash(): string {
		if ( empty( $_SERVER['HTTP_ACCEPT'] ) ) {
			return '';
		}

        // phpcs:ignore
		return md5(  $_SERVER['HTTP_ACCEPT'] );
	}

	/**
	 * Get dynamic session key based on HTTP_ACCEPT hash.
	 *
	 * @return string Session key name.
	 */
	private static function get_session_key(): string {
		$hash = self::get_accept_hash();

		return $hash ? "webp_supported_{$hash}" : 'webp_supported';
	}

	/**
	 * Get dynamic cookie name based on HTTP_ACCEPT hash.
	 *
	 * @return string Cookie name.
	 */
	private static function get_cookie_name(): string {
		$hash = self::get_accept_hash();

		return $hash ? "webp_support_{$hash}" : 'webp_support';
	}

	/**
	 * Check if browser supports WebP and remember the result in session.
	 * Multi-level detection: session -> cookie -> HTTP_ACCEPT -> JavaScript fallback
	 *
	 * @return bool True if WebP is supported, false otherwise.
	 */
	public static function browser_supports_webp(): bool {

		// Check session first (highest priority)
		$session_key = self::get_session_key();
		if ( isset( $_SESSION[ $session_key ] ) && $_SESSION[ $session_key ] === true ) {
			return true;
		}

		// Check cookie if session not set
		$cookie_name = self::get_cookie_name();
		if ( ! empty( $_COOKIE[ $cookie_name ] ) && $_COOKIE[ $cookie_name ] === '1' ) {
			$_SESSION[ $session_key ] = true;

			return true;
		}

		// HTTP_ACCEPT detection
        // phpcs:ignore
		if ( ! empty( $_SERVER['HTTP_ACCEPT'] ) && str_contains( $_SERVER['HTTP_ACCEPT'], 'image/webp' ) ) {

			// WebP supported via HTTP_ACCEPT
			self::set_webp_support_true();

			return true;
		}

		// JavaScript fallback - inject detection script
		if ( ! is_admin() && ! ( defined( 'DOING_AJAX' ) && DOING_AJAX ) && ! isset( $_COOKIE[ $cookie_name ] ) ) {
			self::inject_webp_detection_script();
		}

		// Default fallback for this request
		self::set_webp_support_false();

		return false;
	}

	/**
	 * Set WebP support as true in both session and cookie.
	 */
	private static function set_webp_support_true(): void {
		$session_key = self::get_session_key();
		$cookie_name = self::get_cookie_name();

		$_SESSION[ $session_key ] = true;

		// Set cookie for 30 days, accessible to JavaScript
		if ( ! headers_sent() ) {
			setcookie( $cookie_name, '1', time() + MONTH_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), false );
		}
	}

	/**
	 * Set WebP support as false in session and cookie.
	 */
	private static function set_webp_support_false(): void {
		$session_key = self::get_session_key();
		$cookie_name = self::get_cookie_name();

		$_SESSION[ $session_key ] = false;

		// Set cookie for 30 days to avoid repeated JS injection
		if ( ! headers_sent() ) {
			setcookie( $cookie_name, '0', time() + MONTH_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), false );
		}
	}

	/**
	 * Inject JavaScript WebP detection script.
	 */
	private static function inject_webp_detection_script(): void {
		static $script_injected = false;
		if ( $script_injected ) {
			return;
		}
		$script_injected = true;

		add_action( 'wp_footer', [ self::class, 'detection_script' ] );
	}

	/**
	 * JavaScript WebP detection script
	 *
	 * @return void
	 */
	public static function detection_script(): void {
		$cookie_name = self::get_cookie_name();
		?>
		<script>
			let webpCookieName = '<?= esc_js( $cookie_name ); ?>';
			(function () {
				let canvas = document.createElement('canvas');
				let webpSupported = canvas.toDataURL('image/webp').indexOf('data:image/webp') === 0;
				let expires = new Date();
				expires.setTime(expires.getTime() + (30 * 24 * 60 * 60 * 1000));
				document.cookie = webpCookieName + '=' + (webpSupported ? '1' : '0') + '; expires=' + expires.toUTCString() + '; path=<?= esc_js( COOKIEPATH ); ?>; samesite=Lax<?php echo is_ssl() ? '; secure' : ''; ?>';
			})();
		</script>
		<?php
	}
}
