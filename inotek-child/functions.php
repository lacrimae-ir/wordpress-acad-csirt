<?php
/**
 * Child theme functions for Inotek - ACAD-CSIRT Portal
 */

// Disable annoying preloader completely
if ( ! function_exists( 'inotek_preloader' ) ) {
    function inotek_preloader() {
        return;
    }
}

// Disable parent theme header on ACAD-CSIRT portal pages (front page and history)
if ( ! function_exists( 'inotek_nav_area' ) ) {
    function inotek_nav_area() {
        if ( is_front_page() || is_page_template( 'front-page.php' ) || is_page_template( 'template-history.php' ) ) {
            return;
        }
    }
}

function bentol_enqueue_style() {
    wp_enqueue_style( "parent-style" , get_parent_theme_file_uri( "/style.css" ) );

    // Enqueue home assets
    if ( is_front_page() || is_page_template( 'front-page.php' ) ) {
        $theme_assets_uri = get_stylesheet_directory_uri();
        $ver = '3.0.' . time();
        wp_enqueue_style( 'acadcsirt-home-css', $theme_assets_uri . '/assets/css/acadcsirt-home.css', array(), $ver );
        wp_enqueue_script( 'acadcsirt-home-js', $theme_assets_uri . '/assets/js/acadcsirt-home.js', array( 'jquery', 'gsap', 'gsap-scroll-trigger' ), $ver, true );
    }

    // Enqueue history assets
    if ( is_page_template( 'template-history.php' ) ) {
        $theme_assets_uri = get_stylesheet_directory_uri();
        $ver = '3.0.' . time();
        wp_enqueue_style( 'acadcsirt-history-css', $theme_assets_uri . '/assets/css/acadcsirt-history.css', array(), $ver );
        wp_enqueue_script( 'acadcsirt-history-js', $theme_assets_uri . '/assets/js/acadcsirt-history.js', array( 'jquery', 'gsap', 'gsap-scroll-trigger' ), $ver, true );
    }
}
add_action( 'wp_enqueue_scripts', 'bentol_enqueue_style', 20 );

// ACAD-CSIRT: Disable HFE templates on custom portal pages
add_filter( 'enable_hfe_render_footer', function( $enable ) {
    if ( is_front_page() || is_page_template( 'front-page.php' ) || is_page_template( 'template-history.php' ) ) {
        return false;
    }
    return $enable;
}, 999 );

add_filter( 'hfe_footer_enabled', function( $enabled ) {
    if ( is_front_page() || is_page_template( 'front-page.php' ) || is_page_template( 'template-history.php' ) ) {
        return false;
    }
    return $enabled;
}, 999 );

add_filter( 'enable_hfe_render_header', function( $enable ) {
    if ( is_front_page() || is_page_template( 'front-page.php' ) || is_page_template( 'template-history.php' ) ) {
        return false;
    }
    return $enable;
}, 999 );

add_filter( 'hfe_header_enabled', function( $enabled ) {
    if ( is_front_page() || is_page_template( 'front-page.php' ) || is_page_template( 'template-history.php' ) ) {
        return false;
    }
    return $enabled;
}, 999 );


// Load ADIGSI Join Now Floating Badge & Registration Modal
add_action( 'wp_footer', function() {
    $file = get_stylesheet_directory() . '/inc/join-now-modal.php';
    if ( file_exists( $file ) ) {
        include $file;
    }
}, 50 );

// ACAD-CSIRT: Redirect legacy Inotek /contact/ page to modern Join Us registration portal
add_action( 'template_redirect', function() {
    if ( is_page( 'contact' ) || is_page( 'contact-us' ) ) {
        wp_safe_redirect( home_url( '/#registration-form' ), 301 );
        exit;
    }
} );
