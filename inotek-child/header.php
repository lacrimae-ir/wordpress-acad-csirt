<?php
/**
 * The header for Inotek Child - ACAD-CSIRT Indonesia.
 *
 * Displays all of the <head> section and everything up until <div id="content">.
 * Declares native color-scheme meta and seamless Android / Samsung Internet system detection.
 *
 * @package Inotek
 */
?><!doctype html>
<html <?php language_attributes(); ?><?php inotek_schema_markup(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<meta name="color-scheme" content="light dark">
	<meta name="supported-color-schemes" content="light dark">
	<meta name="theme-color" media="(prefers-color-scheme: light)" content="#F8FAFC">
	<meta name="theme-color" media="(prefers-color-scheme: dark)" content="#080C14">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<script>
	window.ACADCSIRT_THEME_URI = "<?php echo esc_url( get_stylesheet_directory_uri() ); ?>";
	window.ACADCSIRT_SITE_URL  = "<?php echo esc_url( home_url( '/' ) ); ?>";
	</script>
	<?php
	// WordPress hook for plugins, scripts, styles, Open Graph engine, and SEO plugins
	wp_head();
	?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<?php
	// Optional preloader
	if ( function_exists( 'inotek_preloader' ) ) {
		inotek_preloader();
	}

	// Navbar area
	if ( function_exists( 'inotek_nav_area' ) ) {
		inotek_nav_area();
	}
	?>
