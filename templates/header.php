<?php
/**
 * Header template
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}
?>
<!doctype html>
<html <?php language_attributes(); ?>class="no-js no-svg" prefix="og: http://ogp.me/ns#">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<header class="text-center">header</header>
<main>
<?php wp_body_open(); ?>
