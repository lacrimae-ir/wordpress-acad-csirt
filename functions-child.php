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

// Disable parent theme header on ACAD-CSIRT portal pages (front page, history, blog, archive, search, single)
if ( ! function_exists( 'inotek_nav_area' ) ) {
    function inotek_nav_area() {
        if ( is_front_page() || is_home() || is_archive() || is_search() || is_singular('post') || is_page_template( 'front-page.php' ) || is_page_template( 'template-history.php' ) ) {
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

    // Enqueue blog assets (home/posts index, archive, search, single post)
    if ( is_home() || is_archive() || is_search() || is_singular('post') ) {
        $theme_assets_uri = get_stylesheet_directory_uri();
        $ver = '3.0.' . time();
        wp_enqueue_style( 'acadcsirt-blog-css', $theme_assets_uri . '/assets/css/acadcsirt-blog.css', array(), $ver );
        wp_enqueue_script( 'acadcsirt-blog-js', $theme_assets_uri . '/assets/js/acadcsirt-blog.js', array( 'jquery' ), $ver, true );
    }

    // Enqueue shared ACAD-CSIRT Language Switcher on all pages
    $theme_assets_uri = get_stylesheet_directory_uri();
    $ver = '3.0.' . time();
    wp_enqueue_script( 'acadcsirt-lang-js', $theme_assets_uri . '/assets/js/acadcsirt-lang.js', array( 'jquery' ), $ver, true );
}
add_action( 'wp_enqueue_scripts', 'bentol_enqueue_style', 20 );

// ACAD-CSIRT: Disable HFE templates on custom portal pages
add_filter( 'enable_hfe_render_footer', function( $enable ) {
    if ( is_front_page() || is_home() || is_archive() || is_search() || is_singular('post') || is_page_template( 'front-page.php' ) || is_page_template( 'template-history.php' ) ) {
        return false;
    }
    return $enable;
}, 999 );

add_filter( 'hfe_footer_enabled', function( $enabled ) {
    if ( is_front_page() || is_home() || is_archive() || is_search() || is_singular('post') || is_page_template( 'front-page.php' ) || is_page_template( 'template-history.php' ) ) {
        return false;
    }
    return $enabled;
}, 999 );

add_filter( 'enable_hfe_render_header', function( $enable ) {
    if ( is_front_page() || is_home() || is_archive() || is_search() || is_singular('post') || is_page_template( 'front-page.php' ) || is_page_template( 'template-history.php' ) ) {
        return false;
    }
    return $enable;
}, 999 );

add_filter( 'hfe_header_enabled', function( $enabled ) {
    if ( is_front_page() || is_home() || is_archive() || is_search() || is_singular('post') || is_page_template( 'front-page.php' ) || is_page_template( 'template-history.php' ) ) {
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

// Load Google Website Translator for full-page bilingual translation
add_action( 'wp_footer', function() {
    ?>
    <div id="google_translate_element" style="display:none !important;"></div>
    <script type="text/javascript">
    function googleTranslateElementInit() {
        if (window.google && window.google.translate) {
            new window.google.translate.TranslateElement({
                pageLanguage: 'id',
                includedLanguages: 'id,en',
                layout: window.google.translate.TranslateElement.InlineLayout.SIMPLE,
                autoDisplay: false
            }, 'google_translate_element');
        }
    }
    </script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
    <style>
    .goog-te-banner-frame.skiptranslate,
    .goog-te-banner-frame,
    iframe.goog-te-banner-frame,
    .goog-te-gadget,
    #goog-gt-tt,
    .goog-tooltip,
    .goog-tooltip:hover,
    .goog-te-spinner-pos {
        display: none !important;
        visibility: hidden !important;
    }
    body {
        top: 0px !important;
        position: static !important;
    }
    .goog-text-highlight {
        background: transparent !important;
        box-shadow: none !important;
    }
    font[style] {
        background: transparent !important;
        color: inherit !important;
        font-family: inherit !important;
    }
    </style>
    <?php
}, 99 );

// ACAD-CSIRT: Redirect legacy Inotek /contact/ page to modern Join Us registration portal
add_action( 'template_redirect', function() {
    if ( is_page( 'contact' ) || is_page( 'contact-us' ) ) {
        wp_safe_redirect( home_url( '/#registration-form' ), 301 );
        exit;
    }
} );
