<?php

declare( strict_types=1 );

namespace Baseline\Modules\Assets;

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Class MobileAttributes
 *
 * Applies custom mobile CSS variables and classes to rendered block markup on the
 * frontend. This is the PHP counterpart to the editor-side mobile-attributes JS module.
 *
 * Handles all nine mobile attributes:
 *   bslMobileContentWidth, bslMobileWideWidth, bslMobileAlignment,
 *   bslMobileFontSize, bslHideOnMobile,
 *   bslMobilePaddingTop/Right/Bottom/Left
 *
 * Required for dynamic (server-rendered) blocks and for blocks saved before the
 * mobile attributes feature was introduced.
 */
class MobileAttributes {

	public function __construct() {
		add_filter( 'render_block', [ $this, 'apply_mobile_attributes' ], 20, 2 );
	}

	/**
	 * Inject mobile CSS vars and classes into the rendered block root element.
	 *
	 * @param string $block_content Rendered HTML.
	 * @param array  $block         Parsed block data.
	 *
	 * @return string
	 */
	public function apply_mobile_attributes( string $block_content, array $block ): string {
		if ( is_admin() ) {
			return $block_content;
		}

		$attrs = $block['attrs'] ?? null;
		if ( ! is_array( $attrs ) || $block_content === '' ) {
			return $block_content;
		}

		$content_width = $this->normalize_size( $attrs['bslMobileContentWidth'] ?? '' );
		$wide_width    = $this->normalize_size( $attrs['bslMobileWideWidth'] ?? '' );
		$alignment     = $this->normalize_alignment( $attrs['bslMobileAlignment'] ?? '' );
		$font_size     = $this->normalize_size( $attrs['bslMobileFontSize'] ?? '' );
		$hide          = ! empty( $attrs['bslHideOnMobile'] );
		$pad_top       = $this->normalize_size( $attrs['bslMobilePaddingTop'] ?? '' );
		$pad_right     = $this->normalize_size( $attrs['bslMobilePaddingRight'] ?? '' );
		$pad_bottom    = $this->normalize_size( $attrs['bslMobilePaddingBottom'] ?? '' );
		$pad_left      = $this->normalize_size( $attrs['bslMobilePaddingLeft'] ?? '' );
		$mar_top       = $this->normalize_size( $attrs['bslMobileMarginTop'] ?? '' );
		$mar_right     = $this->normalize_size( $attrs['bslMobileMarginRight'] ?? '' );
		$mar_bottom    = $this->normalize_size( $attrs['bslMobileMarginBottom'] ?? '' );
		$mar_left      = $this->normalize_size( $attrs['bslMobileMarginLeft'] ?? '' );

		$has_changes = $content_width || $wide_width || $alignment || $font_size || $hide ||
		               $pad_top || $pad_right || $pad_bottom || $pad_left ||
		               $mar_top || $mar_right || $mar_bottom || $mar_left;

		if ( ! $has_changes ) {
			return $block_content;
		}

		// PHP templates often start with a newline after the closing PHP tag,
		// so strip leading whitespace but preserve it in the returned output.
		$prefix  = strlen( $block_content ) - strlen( ltrim( $block_content ) );
		$trimmed = $prefix > 0 ? substr( $block_content, $prefix ) : $block_content;

		if ( ! preg_match( '/^<([a-zA-Z0-9:-]+)([^>]*)>/s', $trimmed, $matches ) ) {
			return $block_content;
		}

		$tag_name  = $matches[1];
		$attr_str  = $matches[2];
		$opening   = $matches[0];

		// Remove stale managed classes before rebuilding.
		$attr_str = $this->remove_classes_by_exact( $attr_str, 'has-bsl-mobile-width' );
		$attr_str = $this->remove_classes_by_exact( $attr_str, 'has-bsl-mobile-font-size' );
		$attr_str = $this->remove_classes_by_exact( $attr_str, 'bsl-hide-on-mobile' );
		$attr_str = $this->remove_classes_by_exact( $attr_str, 'has-bsl-mobile-pad-top' );
		$attr_str = $this->remove_classes_by_exact( $attr_str, 'has-bsl-mobile-pad-right' );
		$attr_str = $this->remove_classes_by_exact( $attr_str, 'has-bsl-mobile-pad-bottom' );
		$attr_str = $this->remove_classes_by_exact( $attr_str, 'has-bsl-mobile-pad-left' );
		$attr_str = $this->remove_classes_by_exact( $attr_str, 'has-bsl-mobile-mar-top' );
		$attr_str = $this->remove_classes_by_exact( $attr_str, 'has-bsl-mobile-mar-right' );
		$attr_str = $this->remove_classes_by_exact( $attr_str, 'has-bsl-mobile-mar-bottom' );
		$attr_str = $this->remove_classes_by_exact( $attr_str, 'has-bsl-mobile-mar-left' );
		$attr_str = $this->remove_classes_by_prefix( $attr_str, 'has-bsl-mobile-align-' );

		// Add marker classes.
		if ( $content_width || $wide_width ) {
			$attr_str = $this->append_class( $attr_str, 'has-bsl-mobile-width' );
		}
		if ( $font_size )  $attr_str = $this->append_class( $attr_str, 'has-bsl-mobile-font-size' );
		if ( $hide )       $attr_str = $this->append_class( $attr_str, 'bsl-hide-on-mobile' );
		if ( $pad_top )    $attr_str = $this->append_class( $attr_str, 'has-bsl-mobile-pad-top' );
		if ( $pad_right )  $attr_str = $this->append_class( $attr_str, 'has-bsl-mobile-pad-right' );
		if ( $pad_bottom ) $attr_str = $this->append_class( $attr_str, 'has-bsl-mobile-pad-bottom' );
		if ( $pad_left )   $attr_str = $this->append_class( $attr_str, 'has-bsl-mobile-pad-left' );
		if ( $mar_top )    $attr_str = $this->append_class( $attr_str, 'has-bsl-mobile-mar-top' );
		if ( $mar_right )  $attr_str = $this->append_class( $attr_str, 'has-bsl-mobile-mar-right' );
		if ( $mar_bottom ) $attr_str = $this->append_class( $attr_str, 'has-bsl-mobile-mar-bottom' );
		if ( $mar_left )   $attr_str = $this->append_class( $attr_str, 'has-bsl-mobile-mar-left' );
		if ( $alignment )  $attr_str = $this->append_class( $attr_str, 'has-bsl-mobile-align-' . $alignment );

		// Build CSS variable declarations.
		$css_rules = [];
		if ( $content_width ) $css_rules[] = '--bsl-mobile-content-width:' . $content_width;
		if ( $wide_width )    $css_rules[] = '--bsl-mobile-wide-width:' . $wide_width;
		if ( $font_size )     $css_rules[] = '--bsl-mobile-font-size:' . $font_size;
		if ( $pad_top )       $css_rules[] = '--bsl-mobile-padding-top:' . $pad_top;
		if ( $pad_right )     $css_rules[] = '--bsl-mobile-padding-right:' . $pad_right;
		if ( $pad_bottom )    $css_rules[] = '--bsl-mobile-padding-bottom:' . $pad_bottom;
		if ( $pad_left )      $css_rules[] = '--bsl-mobile-padding-left:' . $pad_left;
		if ( $mar_top )       $css_rules[] = '--bsl-mobile-margin-top:' . $mar_top;
		if ( $mar_right )     $css_rules[] = '--bsl-mobile-margin-right:' . $mar_right;
		if ( $mar_bottom )    $css_rules[] = '--bsl-mobile-margin-bottom:' . $mar_bottom;
		if ( $mar_left )      $css_rules[] = '--bsl-mobile-margin-left:' . $mar_left;

		if ( $css_rules ) {
			$attr_str = $this->append_style( $attr_str, implode( ';', $css_rules ) );
		}

		$new_opening = '<' . $tag_name . $attr_str . '>';
		return substr( $block_content, 0, $prefix ) . $new_opening . substr( $trimmed, strlen( $opening ) );
	}

	/**
	 * Normalize a CSS size value: "400" becomes "400px", "90%" stays "90%", invalid returns "".
	 */
	private function normalize_size( $value ): string {
		if ( ! is_string( $value ) && ! is_numeric( $value ) ) {
			return '';
		}

		$v = trim( (string) $value );
		if ( $v === '' ) {
			return '';
		}

		if ( strtolower( $v ) === 'auto' ) {
			return 'auto';
		}

		if ( preg_match( '/^\d+(\.\d+)?$/', $v ) ) {
			return $v . 'px';
		}

		if ( ! preg_match( '/^(\d+(?:\.\d+)?)\s*(px|rem|em|vw|vh|%)$/i', $v, $m ) ) {
			return '';
		}

		return $m[1] . strtolower( $m[2] );
	}

	/**
	 * Normalize a mobile alignment value.
	 */
	private function normalize_alignment( $value ): string {
		$v = strtolower( trim( (string) $value ) );
		return in_array( $v, array( 'left', 'center', 'right' ), true ) ? $v : '';
	}

	/**
	 * Append a class to the HTML attributes string.
	 */
	private function append_class( string $attr_str, string $class ): string {
		if ( preg_match( '/\sclass=(["\'])([^"\']*)(\1)/i', $attr_str ) ) {
			return preg_replace_callback(
				'/\sclass=(["\'])([^"\']*)(\1)/i',
				function ( array $m ) use ( $class ) {
					$existing = preg_split( '/\s+/', trim( $m[2] ) );
					if ( ! $existing ) {
						$existing = array();
					}
					if ( ! in_array( $class, $existing, true ) ) {
						$existing[] = $class;
					}
					return ' class=' . $m[1] . implode( ' ', array_filter( $existing ) ) . $m[1];
				},
				$attr_str,
				1
			);
		}

		return $attr_str . ' class="' . esc_attr( $class ) . '"';
	}

	/**
	 * Remove an exact class name from the HTML attributes string.
	 */
	private function remove_classes_by_exact( string $attr_str, string $class ): string {
		if ( ! preg_match( '/\sclass=(["\'])([^"\']*)(\1)/i', $attr_str ) ) {
			return $attr_str;
		}

		return preg_replace_callback(
			'/\sclass=(["\'])([^"\']*)(\1)/i',
			function ( array $m ) use ( $class ) {
				$existing = preg_split( '/\s+/', trim( $m[2] ) );
				if ( ! $existing ) {
					$existing = array();
				}
				$classes = array_values( array_filter(
					$existing,
					function ( $c ) use ( $class ) {
						return $c !== $class;
					}
				) );
				if ( empty( $classes ) ) {
					return '';
				}
				return ' class=' . $m[1] . implode( ' ', $classes ) . $m[1];
			},
			$attr_str,
			1
		);
	}

	/**
	 * Remove all classes that start with the given prefix.
	 */
	private function remove_classes_by_prefix( string $attr_str, string $prefix ): string {
		if ( ! preg_match( '/\sclass=(["\'])([^"\']*)(\1)/i', $attr_str ) ) {
			return $attr_str;
		}

		return preg_replace_callback(
			'/\sclass=(["\'])([^"\']*)(\1)/i',
			function ( array $m ) use ( $prefix ) {
				$existing = preg_split( '/\s+/', trim( $m[2] ) );
				if ( ! $existing ) {
					$existing = array();
				}
				$classes = array_values( array_filter(
					$existing,
					function ( $c ) use ( $prefix ) {
						return strpos( $c, $prefix ) !== 0;
					}
				) );
				if ( empty( $classes ) ) {
					return '';
				}
				return ' class=' . $m[1] . implode( ' ', $classes ) . $m[1];
			},
			$attr_str,
			1
		);
	}

	/**
	 * Append inline CSS declarations to the HTML attributes string.
	 */
	private function append_style( string $attr_str, string $declarations ): string {
		$declarations = trim( trim( $declarations ), ';' );
		if ( $declarations === '' ) {
			return $attr_str;
		}

		if ( preg_match( '/\sstyle=(["\'])([^"\']*)(\1)/i', $attr_str ) ) {
			return preg_replace_callback(
				'/\sstyle=(["\'])([^"\']*)(\1)/i',
				function ( array $m ) use ( $declarations ) {
					$current = rtrim( trim( $m[2] ), ';' );
					$next    = $current === '' ? $declarations : $current . ';' . $declarations;
					return ' style=' . $m[1] . $next . ';' . $m[1];
				},
				$attr_str,
				1
			);
		}

		return $attr_str . ' style="' . esc_attr( $declarations ) . ';"';
	}
}
