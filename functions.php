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

// Disable parent theme header on ACAD-CSIRT portal pages (front page, history, blog, archive, search, single, directory)
if ( ! function_exists( 'inotek_nav_area' ) ) {
    function inotek_nav_area() {
        if ( is_front_page() || is_home() || is_archive() || is_search() || is_singular('post') || is_page_template( 'front-page.php' ) || is_page_template( 'template-history.php' ) || is_page_template( 'template-directory.php' ) || is_page( 'direktori-kampus' ) ) {
            return;
        }
    }
}

function bentol_enqueue_style() {
    wp_enqueue_style( "parent-style" , get_parent_theme_file_uri( "/style.css" ) );

    $theme_assets_uri = get_stylesheet_directory_uri();
    $ver = '3.0.' . time();

    // ── GLOBAL: Adaptive UI Engine (device detect + dark/light mode) ─────────
    // Load di HEAD (in_footer=false) agar class & theme tersedia sebelum CSS render
    // Mencegah FOUC (Flash of Unstyled Content) di semua halaman
    wp_enqueue_script(
        'acadcsirt-adaptive-ui',
        $theme_assets_uri . '/assets/js/acadcsirt-device-detect.js',
        array(), $ver, false
    );

    // ── GLOBAL: Anti-Bot Behavioral Engine ───────────────────────────────────
    // Load di footer (in_footer=true) — passive tracking, no UI blocking
    wp_enqueue_script(
        'acadcsirt-antibot',
        $theme_assets_uri . '/assets/js/acadcsirt-antibot.js',
        array(), $ver, true
    );

    // ── GLOBAL: Fingerprinting & UI Auto-Correction ───────────────────────────
    wp_enqueue_script( 'acadcsirt-ui-fingerprint-js', $theme_assets_uri . '/assets/js/acadcsirt-ui-fingerprint.js', array(), $ver, false );

    // ── GLOBAL: Language Switcher ─────────────────────────────────────────────
    wp_enqueue_script( 'acadcsirt-lang-js', $theme_assets_uri . '/assets/js/acadcsirt-lang.js', array( 'jquery' ), $ver, true );

    // ── Front Page (Homepage) ─────────────────────────────────────────────────
    if ( is_front_page() || is_page_template( 'front-page.php' ) ) {
        wp_enqueue_style( 'acadcsirt-home-css', $theme_assets_uri . '/assets/css/acadcsirt-home.css', array(), $ver );
        wp_enqueue_script( 'acadcsirt-home-js', $theme_assets_uri . '/assets/js/acadcsirt-home.js', array( 'jquery', 'gsap', 'gsap-scroll-trigger' ), $ver, true );
    }

    // ── History Page ──────────────────────────────────────────────────────────
    if ( is_page_template( 'template-history.php' ) ) {
        wp_enqueue_style( 'acadcsirt-history-css', $theme_assets_uri . '/assets/css/acadcsirt-history.css', array(), $ver );
        wp_enqueue_script( 'acadcsirt-history-js', $theme_assets_uri . '/assets/js/acadcsirt-history.js', array( 'jquery', 'gsap', 'gsap-scroll-trigger' ), $ver, true );
    }

    // ── Directory Page ────────────────────────────────────────────────────────
    if ( is_page_template( 'template-directory.php' ) || is_page( 'direktori-kampus' ) ) {
        wp_enqueue_style( 'acadcsirt-home-css', $theme_assets_uri . '/assets/css/acadcsirt-home.css', array(), $ver );
    }

    // ── Blog, Archive, Search, Single Post, Research Portal ──────────────────
    if ( is_home() || is_archive() || is_search() || is_singular('post') ||
         is_page_template( 'template-research.php' ) || is_page( 'riset' ) ) {
        wp_enqueue_style( 'acadcsirt-blog-css', $theme_assets_uri . '/assets/css/acadcsirt-blog.css', array(), $ver );
        wp_enqueue_script( 'acadcsirt-blog-js', $theme_assets_uri . '/assets/js/acadcsirt-blog.js', array( 'jquery' ), $ver, true );
    }
}
add_action( 'wp_enqueue_scripts', 'bentol_enqueue_style', 20 );

// ACAD-CSIRT: Early Client Fingerprinting & UI Auto-Correction Engine (Priority 1 in <head>)
add_action( 'wp_head', function() {
    $head_engine = get_stylesheet_directory() . '/inc/acadcsirt-head-engine.php';
    if ( file_exists( $head_engine ) ) {
        include $head_engine;
    }
}, 1 );

// ACAD-CSIRT: Intelligent Anti-Stuck Skeleton Loading System (Priority 1 in <body>)
add_action( 'wp_body_open', function() {
    $skeleton_loader = get_stylesheet_directory() . '/inc/acadcsirt-skeleton-loader.php';
    if ( file_exists( $skeleton_loader ) ) {
        include $skeleton_loader;
    }
}, 1 );

// ACAD-CSIRT: Elementor frontend config stub to eliminate console reference errors on custom templates
add_action( 'wp_head', function() {
    ?>
    <script>
    if ( typeof window.elementorFrontendConfig === 'undefined' ) {
        window.elementorFrontendConfig = {
            environmentMode: { edit: false, wpPreview: false, isScriptDebug: false },
            i18n: {},
            is_rtl: false,
            breakpoints: { xs: 0, sm: 480, md: 768, lg: 1025, xl: 1440, xxl: 1600 },
            responsive: { breakpoints: { mobile: { value: 767 }, tablet: { value: 1024 } } }
        };
    }
    </script>
    <?php
}, 2 );

// ACAD-CSIRT: Disable HFE templates on custom portal pages
add_filter( 'enable_hfe_render_footer', function( $enable ) {
    if ( is_front_page() || is_home() || is_archive() || is_search() || is_singular('post') || is_page_template( 'front-page.php' ) || is_page_template( 'template-history.php' ) || is_page_template( 'template-directory.php' ) || is_page_template( 'template-research.php' ) || is_page( 'direktori-kampus' ) || is_page( 'riset' ) ) {
        return false;
    }
    return $enable;
}, 999 );

add_filter( 'hfe_footer_enabled', function( $enabled ) {
    if ( is_front_page() || is_home() || is_archive() || is_search() || is_singular('post') || is_page_template( 'front-page.php' ) || is_page_template( 'template-history.php' ) || is_page_template( 'template-directory.php' ) || is_page_template( 'template-research.php' ) || is_page( 'direktori-kampus' ) || is_page( 'riset' ) ) {
        return false;
    }
    return $enabled;
}, 999 );

add_filter( 'enable_hfe_render_header', function( $enable ) {
    if ( is_front_page() || is_home() || is_archive() || is_search() || is_singular('post') || is_page_template( 'front-page.php' ) || is_page_template( 'template-history.php' ) || is_page_template( 'template-directory.php' ) || is_page_template( 'template-research.php' ) || is_page( 'direktori-kampus' ) || is_page( 'riset' ) ) {
        return false;
    }
    return $enable;
}, 999 );

add_filter( 'hfe_header_enabled', function( $enabled ) {
    if ( is_front_page() || is_home() || is_archive() || is_search() || is_singular('post') || is_page_template( 'front-page.php' ) || is_page_template( 'template-history.php' ) || is_page_template( 'template-directory.php' ) || is_page_template( 'template-research.php' ) || is_page( 'direktori-kampus' ) || is_page( 'riset' ) ) {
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


// ACAD-CSIRT: Auto-create Direktori Kampus & Riset pages if they do not exist
add_action( 'init', function() {
    if ( ! get_page_by_path( 'direktori-kampus' ) ) {
        $page_id = wp_insert_post( array(
            'post_title'     => 'Direktori Jejaring CSIRT Perguruan Tinggi Indonesia',
            'post_name'      => 'direktori-kampus',
            'post_status'    => 'publish',
            'post_type'      => 'page',
            'post_content'   => '',
            'comment_status' => 'closed',
        ) );
        if ( $page_id && ! is_wp_error( $page_id ) ) {
            update_post_meta( $page_id, '_wp_page_template', 'template-directory.php' );
        }
    }

    if ( ! get_page_by_path( 'riset' ) ) {
        $riset_id = wp_insert_post( array(
            'post_title'     => 'Riset Siber Kampus',
            'post_name'      => 'riset',
            'post_status'    => 'publish',
            'post_type'      => 'page',
            'post_content'   => '',
            'comment_status' => 'closed',
        ) );
        if ( $riset_id && ! is_wp_error( $riset_id ) ) {
            update_post_meta( $riset_id, '_wp_page_template', 'template-research.php' );
        }
    }
} );


// ACAD-CSIRT: Redirect legacy Inotek /contact/ page to modern Join Us registration portal
add_action( 'template_redirect', function() {
    if ( is_page( 'contact' ) || is_page( 'contact-us' ) ) {
        wp_safe_redirect( home_url( '/#registration-form' ), 301 );
        exit;
    }
} );

// ACAD-CSIRT: Form Submission Engine (Membership & Incident Report Email & DB Handlers)
$form_handlers = get_stylesheet_directory() . '/inc/acadcsirt-form-handlers.php';
if ( file_exists( $form_handlers ) ) {
    require_once $form_handlers;
}

/**
 * ACAD-CSIRT: Gmail SMTP Override via phpmailer_init
 * Aktif saat ACAD_SMTP_PASS didefinisikan di wp-config.php.
 * Untuk testing lokal maupun produksi tanpa plugin tambahan.
 *
 * Tambahkan di wp-config.php (SEBELUM require wp-settings.php):
 *   define('ACAD_SMTP_USER', 'bungacitra914@gmail.com');
 *   define('ACAD_SMTP_PASS', 'xxxx xxxx xxxx xxxx');  // Gmail App Password
 */
if ( defined( 'ACAD_SMTP_PASS' ) && defined( 'ACAD_SMTP_USER' ) ) {
    add_action( 'phpmailer_init', function( $phpmailer ) {
        $phpmailer->isSMTP();
        $phpmailer->Host       = 'smtp.gmail.com';
        $phpmailer->SMTPAuth   = true;
        $phpmailer->Port       = 587;
        $phpmailer->SMTPSecure = 'tls';
        $phpmailer->Username   = ACAD_SMTP_USER;
        $phpmailer->Password   = ACAD_SMTP_PASS;
        $phpmailer->From       = ACAD_SMTP_USER;
        $phpmailer->FromName   = get_bloginfo( 'name' ) . ' - ACAD-CSIRT';
    } );
}
