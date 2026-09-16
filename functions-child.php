<?php

// Disable annoying preloader completely
if ( ! function_exists( 'inotek_preloader' ) ) {
    function inotek_preloader() {
        return;
    }
}

// Disable parent theme header on front page to avoid duplicate/overlapping elements
if ( ! function_exists( 'inotek_nav_area' ) ) {
    function inotek_nav_area() {
        if ( is_front_page() || is_page_template( 'front-page.php' ) ) {
            return;
        }
        if ( file_exists( get_template_directory() . '/template-parts/header/style-1.php' ) ) {
            require_once get_template_directory() . '/template-parts/header/style-1.php';
            if ( function_exists( 'inotek_nav_area' ) ) {
                inotek_nav_area();
            }
        }
    }
}

function bentol_enqueue_style() {
    wp_enqueue_style( "parent-style" , get_parent_theme_file_uri( "/style.css" ) );

    // Proper <head> enqueue for ACAD-CSIRT home assets with dynamic cache-busting
    if ( is_front_page() || is_page_template( 'front-page.php' ) ) {
        $theme_assets_uri = get_stylesheet_directory_uri();
        $ver = '2.5.' . time();
        wp_enqueue_style( 'acadcsirt-home-css', $theme_assets_uri . '/assets/css/acadcsirt-home.css', array(), $ver );
        wp_enqueue_script( 'acadcsirt-home-js', $theme_assets_uri . '/assets/js/acadcsirt-home.js', array( 'jquery', 'gsap', 'gsap-scroll-trigger' ), $ver, true );
    }
}
add_action( 'wp_enqueue_scripts', 'bentol_enqueue_style', 20 );

// ACAD-CSIRT: Disable HFE template footer on front-page
add_filter( 'enable_hfe_render_footer', function( $enable ) {
    if ( is_front_page() || is_page_template( 'front-page.php' ) ) {
        return false;
    }
    return $enable;
}, 999 );
add_filter( 'hfe_footer_enabled', function( $enabled ) {
    if ( is_front_page() || is_page_template( 'front-page.php' ) ) {
        return false;
    }
    return $enabled;
}, 999 );
