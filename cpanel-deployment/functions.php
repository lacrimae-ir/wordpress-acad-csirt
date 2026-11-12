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

// Takedown safeguard: Completely redirect any access to Munas III 2026 upcoming event directly to home
add_action( 'template_redirect', function() {
    if ( is_singular( 'post' ) ) {
        global $post;
        if ( ( isset( $post->ID ) && (int) $post->ID === 4137 ) || ( isset( $post->post_name ) && $post->post_name === 'munas-iii-acad-csirt-2026' ) ) {
            wp_safe_redirect( home_url( '/' ), 301 );
            exit;
        }
    }
    if ( isset( $_SERVER['REQUEST_URI'] ) && strpos( $_SERVER['REQUEST_URI'], 'munas-iii-acad-csirt-2026' ) !== false ) {
        wp_safe_redirect( home_url( '/' ), 301 );
        exit;
    }
} );

// Disable parent theme header completely on ACAD-CSIRT portal (prevents legacy commercial Inotek header)
if ( ! function_exists( 'inotek_nav_area' ) ) {
    function inotek_nav_area() {
        return;
    }
}

function bentol_enqueue_style() {
    wp_enqueue_style( "parent-style" , get_parent_theme_file_uri( "/style.css" ) );

    $theme_assets_uri = get_stylesheet_directory_uri();
    $theme_dir        = get_stylesheet_directory();

    // Cache-busting version resolver: Automatically busts browser cache whenever any asset is modified
    $get_asset_ver = function( $rel_path ) use ( $theme_dir ) {
        $full_path = $theme_dir . '/' . ltrim( $rel_path, '/' );
        return file_exists( $full_path ) ? (string) filemtime( $full_path ) : '20261106_v55';
    };

    $ver = '20261106_v55';

    // ── GLOBAL: Adaptive UI Engine (device detect + dark/light mode) ─────────
    // Load di HEAD (in_footer=false) agar class & theme tersedia sebelum CSS render
    // Mencegah FOUC (Flash of Unstyled Content) di semua halaman
    wp_enqueue_script(
        'acadcsirt-adaptive-ui',
        $theme_assets_uri . '/assets/js/acadcsirt-device-detect.js',
        array(), $get_asset_ver( '/assets/js/acadcsirt-device-detect.js' ), false
    );

    // ── GLOBAL: Anti-Bot Behavioral Engine ───────────────────────────────────
    // Load di footer (in_footer=true) — passive tracking, no UI blocking
    wp_enqueue_script(
        'acadcsirt-antibot',
        $theme_assets_uri . '/assets/js/acadcsirt-antibot.js',
        array(), $get_asset_ver( '/assets/js/acadcsirt-antibot.js' ), true
    );

    // ── GLOBAL: Fingerprinting & UI Auto-Correction ───────────────────────────
    wp_enqueue_script( 'acadcsirt-ui-fingerprint-js', $theme_assets_uri . '/assets/js/acadcsirt-ui-fingerprint.js', array(), $get_asset_ver( '/assets/js/acadcsirt-ui-fingerprint.js' ), false );

    // ── GLOBAL: Language Switcher ─────────────────────────────────────────────
    wp_enqueue_script( 'acadcsirt-lang-js', $theme_assets_uri . '/assets/js/acadcsirt-lang.js', array( 'jquery' ), $get_asset_ver( '/assets/js/acadcsirt-lang.js' ), true );

    // ── Front Page (Homepage) ─────────────────────────────────────────────────
    if ( is_front_page() || is_page_template( 'front-page.php' ) ) {
        wp_enqueue_style( 'acadcsirt-home-css', $theme_assets_uri . '/assets/css/acadcsirt-home.css', array(), $get_asset_ver( '/assets/css/acadcsirt-home.css' ) );
        wp_enqueue_script( 'acadcsirt-home-js', $theme_assets_uri . '/assets/js/acadcsirt-home.js', array( 'jquery', 'gsap', 'gsap-scroll-trigger' ), $get_asset_ver( '/assets/js/acadcsirt-home.js' ), true );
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

    // ── Services & 4 Pillars Page ─────────────────────────────────────────────
    if ( is_page_template( 'template-services.php' ) || is_page( 'services' ) || is_page( 'layanan' ) ) {
        wp_enqueue_style( 'acadcsirt-home-css', $theme_assets_uri . '/assets/css/acadcsirt-home.css', array(), $ver );
    }

    // ── Learning Platform Page ──────────────────────────────────────────────
    if ( is_page_template( 'template-learning.php' ) || is_page( 'learning' ) || is_page( 'learn' ) ) {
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

/**
 * ACAD-CSIRT Performance Optimization:
 * Dequeue heavy parent theme scripts & styles that are not needed on ACAD-CSIRT portal pages.
 * Eliminates Three.js 3D WebGL context overhead (~600KB), Lenis continuous RAF scroll-hijacking,
 * mousemove-tracking cursor animations, and unused sliders (Owl, Swiper, Isotope, Fancybox).
 */
function acadcsirt_dequeue_heavy_parent_assets() {
    $heavy_scripts = array(
        'three-js',
        'hover',
        'lenis',
        'vanilla-tilt',
        'splite',
        'owl',
        'swiper',
        'isotope',
        'jquery-fancybox',
        'jquery-odometer',
        'tv-components',
        'inotek',
    );
    foreach ( $heavy_scripts as $handle ) {
        wp_dequeue_script( $handle );
        wp_deregister_script( $handle );
    }

    $heavy_styles = array(
        'fancybox',
        'swiper',
        'odometer',
        'owl-min',
        'select2',
    );
    foreach ( $heavy_styles as $handle ) {
        wp_dequeue_style( $handle );
        wp_deregister_style( $handle );
    }
}
add_action( 'wp_enqueue_scripts', 'acadcsirt_dequeue_heavy_parent_assets', 100 );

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
    if ( is_front_page() || is_home() || is_archive() || is_search() || is_singular('post') || is_page_template( 'front-page.php' ) || is_page_template( 'template-history.php' ) || is_page_template( 'template-directory.php' ) || is_page_template( 'template-research.php' ) || is_page_template( 'template-services.php' ) || is_page_template( 'template-learning.php' ) || is_page( 'direktori-kampus' ) || is_page( 'riset' ) || is_page( 'services' ) || is_page( 'layanan' ) || is_page( 'learning' ) || is_page( 'learn' ) ) {
        return false;
    }
    return $enable;
}, 999 );

add_filter( 'hfe_footer_enabled', function( $enabled ) {
    if ( is_front_page() || is_home() || is_archive() || is_search() || is_singular('post') || is_page_template( 'front-page.php' ) || is_page_template( 'template-history.php' ) || is_page_template( 'template-directory.php' ) || is_page_template( 'template-research.php' ) || is_page_template( 'template-services.php' ) || is_page_template( 'template-learning.php' ) || is_page( 'direktori-kampus' ) || is_page( 'riset' ) || is_page( 'services' ) || is_page( 'layanan' ) || is_page( 'learning' ) || is_page( 'learn' ) ) {
        return false;
    }
    return $enabled;
}, 999 );

add_filter( 'enable_hfe_render_header', function( $enable ) {
    if ( is_front_page() || is_home() || is_archive() || is_search() || is_singular('post') || is_page_template( 'front-page.php' ) || is_page_template( 'template-history.php' ) || is_page_template( 'template-directory.php' ) || is_page_template( 'template-research.php' ) || is_page_template( 'template-services.php' ) || is_page_template( 'template-learning.php' ) || is_page( 'direktori-kampus' ) || is_page( 'riset' ) || is_page( 'services' ) || is_page( 'layanan' ) || is_page( 'learning' ) || is_page( 'learn' ) ) {
        return false;
    }
    return $enable;
}, 999 );

add_filter( 'hfe_header_enabled', function( $enabled ) {
    if ( is_front_page() || is_home() || is_archive() || is_search() || is_singular('post') || is_page_template( 'front-page.php' ) || is_page_template( 'template-history.php' ) || is_page_template( 'template-directory.php' ) || is_page_template( 'template-research.php' ) || is_page_template( 'template-services.php' ) || is_page_template( 'template-learning.php' ) || is_page( 'direktori-kampus' ) || is_page( 'riset' ) || is_page( 'services' ) || is_page( 'layanan' ) || is_page( 'learning' ) || is_page( 'learn' ) ) {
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

    if ( ! get_page_by_path( 'services' ) && ! get_page_by_path( 'layanan' ) ) {
        $services_id = wp_insert_post( array(
            'post_title'     => 'Layanan & 4 Pilar ACAD-CSIRT',
            'post_name'      => 'services',
            'post_status'    => 'publish',
            'post_type'      => 'page',
            'post_content'   => '',
            'comment_status' => 'closed',
        ) );
        if ( $services_id && ! is_wp_error( $services_id ) ) {
            update_post_meta( $services_id, '_wp_page_template', 'template-services.php' );
        }
    }

    if ( ! get_page_by_path( 'learning' ) && ! get_page_by_path( 'learn' ) ) {
        $learning_id = wp_insert_post( array(
            'post_title'     => 'Learn ACAD-CSIRT - Platform Pembelajaran Siber Kampus',
            'post_name'      => 'learning',
            'post_status'    => 'publish',
            'post_type'      => 'page',
            'post_content'   => '',
            'comment_status' => 'closed',
        ) );
        if ( $learning_id && ! is_wp_error( $learning_id ) ) {
            update_post_meta( $learning_id, '_wp_page_template', 'template-learning.php' );
        }
    }
} );

// ACAD-CSIRT: Direct Request Parser for Services / Layanan Page (Prevents WP_Post_Type collision)
add_filter( 'request', function( $query_vars ) {
    if ( isset( $query_vars['post_type'] ) && $query_vars['post_type'] === 'services' && ! isset( $query_vars['name'] ) && ! isset( $query_vars['services'] ) ) {
        unset( $query_vars['post_type'] );
        $query_vars['pagename'] = 'services';
    }
    return $query_vars;
} );

// ACAD-CSIRT: Direct template router & redirect engine for Services / Layanan (Redirects to Image 2: #services)
add_action( 'template_redirect', function() {
    $req_path = parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH );
    $clean_path = $req_path ? trim( strtolower( $req_path ), '/' ) : '';
    $home_path = trim( parse_url( home_url(), PHP_URL_PATH ) ?? '', '/' );
    if ( $home_path && strpos( $clean_path, $home_path ) === 0 ) {
        $clean_path = trim( substr( $clean_path, strlen( $home_path ) ), '/' );
    }

    $is_detail_view = ( isset( $_GET['view'] ) && $_GET['view'] === 'detail' ) || isset( $_GET['detail'] );

    // 1. Core Redirect: /service, /service/, /layanan, /layanan/, page 974, or legacy service CPT archive
    // Redirects directly to the 4 Pillars Services section on homepage (Reference Image 2)
    if ( $clean_path === 'service' || $clean_path === 'layanan' || ( function_exists( 'is_page' ) && ( is_page( 'service' ) || is_page( 974 ) || is_page( 'layanan' ) ) ) || is_post_type_archive( 'services' ) || is_post_type_archive( 'service' ) ) {
        wp_safe_redirect( home_url( '/#services' ), 301 );
        exit;
    }

    // 2. /services or /services/: If detail view is NOT requested, redirect to #services on homepage (Image 2)
    if ( ( $clean_path === 'services' || ( function_exists( 'is_page' ) && is_page( 'services' ) ) ) && ! $is_detail_view ) {
        wp_safe_redirect( home_url( '/#services' ), 301 );
        exit;
    }

    // 3. /services/?view=detail: Render template-services.php (full expandable accordion stack)
    if ( ( $clean_path === 'services' || ( function_exists( 'is_page' ) && ( is_page_template( 'template-services.php' ) || is_page( 'services' ) ) ) ) && $is_detail_view ) {
        global $wp_query, $post;
        $page = get_page_by_path( 'services' );
        if ( ! $page ) {
            $page = get_page_by_path( 'layanan' );
        }
        if ( $page ) {
            $post = $page;
            $wp_query->post = $page;
            $wp_query->posts = array( $page );
            $wp_query->post_count = 1;
            $wp_query->queried_object = $page;
            $wp_query->queried_object_id = $page->ID;
            setup_postdata( $post );
        }
        $wp_query->is_404 = false;
        $wp_query->is_page = true;
        $wp_query->is_singular = true;
        $wp_query->is_archive = false;
        $wp_query->is_post_type_archive = false;
        $wp_query->is_home = false;
        status_header( 200 );
        
        $template = get_stylesheet_directory() . '/template-services.php';
        if ( file_exists( $template ) ) {
            include $template;
            exit;
        }
    }

    if ( $clean_path === 'learning' || $clean_path === 'learn' || ( function_exists( 'is_page' ) && ( is_page_template( 'template-learning.php' ) || is_page( array( 'learning', 'learn' ) ) ) ) ) {
        global $wp_query, $post;
        $page = get_page_by_path( 'learning' );
        if ( ! $page ) {
            $page = get_page_by_path( 'learn' );
        }
        if ( $page ) {
            $post = $page;
            $wp_query->post = $page;
            $wp_query->posts = array( $page );
            $wp_query->post_count = 1;
            $wp_query->queried_object = $page;
            $wp_query->queried_object_id = $page->ID;
            setup_postdata( $post );
        }
        $wp_query->is_404 = false;
        $wp_query->is_page = true;
        $wp_query->is_singular = true;
        $wp_query->is_archive = false;
        $wp_query->is_post_type_archive = false;
        $wp_query->is_home = false;
        status_header( 200 );
        
        $template = get_stylesheet_directory() . '/template-learning.php';
        if ( file_exists( $template ) ) {
            include $template;
            exit;
        }
    }
}, 1 );

add_filter( 'template_include', function( $template ) {
    $request_uri = isset( $_SERVER['REQUEST_URI'] ) ? strtolower( $_SERVER['REQUEST_URI'] ) : '';
    $is_detail_view = ( isset( $_GET['view'] ) && $_GET['view'] === 'detail' ) || isset( $_GET['detail'] );
    if ( preg_match( '#/services(/|\?|\#|$)#i', $request_uri ) && $is_detail_view ) {
        $services_tpl = get_stylesheet_directory() . '/template-services.php';
        if ( file_exists( $services_tpl ) ) {
            return $services_tpl;
        }
    }
    if ( preg_match( '#/(learning|learn)(/|\?|\#|$)#i', $request_uri ) ) {
        $learning_tpl = get_stylesheet_directory() . '/template-learning.php';
        if ( file_exists( $learning_tpl ) ) {
            return $learning_tpl;
        }
    }
    return $template;
}, 99 );

// ACAD-CSIRT: Dynamically rewrite legacy /service/ or /services/ navigation menu URLs to /#services (Image 2)
add_filter( 'wp_nav_menu_objects', function( $items ) {
    if ( empty( $items ) || ! is_array( $items ) ) {
        return $items;
    }
    foreach ( $items as $item ) {
        if ( isset( $item->object_id ) && (int) $item->object_id === 974 ) {
            $item->url = home_url( '/#services' );
        } elseif ( isset( $item->url ) && preg_match( '#/(service|layanan)/?$#i', parse_url( $item->url, PHP_URL_PATH ) ?? '' ) ) {
            $item->url = home_url( '/#services' );
        }
    }
    return $items;
}, 20 );

add_filter( 'nav_menu_link_attributes', function( $atts, $item ) {
    if ( isset( $atts['href'] ) && preg_match( '#/(service|layanan)/?$#i', parse_url( $atts['href'], PHP_URL_PATH ) ?? '' ) ) {
        $atts['href'] = home_url( '/#services' );
    }
    return $atts;
}, 20, 2 );




// ACAD-CSIRT: Redirect legacy Inotek Demo Pages & Taxonomies to Official Portal (301 Permanent SEO Redirects)
add_action( 'template_redirect', function() {
    // 1. Contact legacy redirects to registration form
    if ( is_page( array( 'contact', 'contact-us' ) ) ) {
        wp_safe_redirect( home_url( '/#registration-form' ), 301 );
        exit;
    }

    // 2. About legacy redirects to About section on homepage
    if ( is_page( array( 'about', 'about-us' ) ) ) {
        wp_safe_redirect( home_url( '/#about' ), 301 );
        exit;
    }

    // 3. Gallery legacy redirects to Events/Activities section on homepage
    if ( is_page( 'gallery' ) ) {
        wp_safe_redirect( home_url( '/#activities' ), 301 );
        exit;
    }

    // 3b. Service / Layanan legacy redirects directly to Services section on homepage (Reference Image 2)
    if ( is_page( array( 'service', 'layanan' ) ) || is_page( 974 ) || is_post_type_archive( array( 'services', 'service' ) ) ) {
        if ( ! ( isset( $_GET['view'] ) && $_GET['view'] === 'detail' ) && ! isset( $_GET['detail'] ) ) {
            wp_safe_redirect( home_url( '/#services' ), 301 );
            exit;
        }
    }

    // 4. Force 404 Page Not Found for demo taxonomies & custom post types (project-category, service-category, projects, etc.)
    if ( is_tax( array( 'project-category', 'project_category', 'project-tag', 'project_tag', 'service-category', 'service_category', 'service-tag', 'service_tag', 'team-category', 'gallery-category' ) ) 
        || is_singular( array( 'projects', 'teams', 'galleries', 'inotek_project', 'inotek_service', 'product' ) ) 
        || is_post_type_archive( array( 'projects', 'teams', 'galleries', 'inotek_project', 'inotek_service', 'product' ) ) ) {
        global $wp_query;
        $wp_query->set_404();
        status_header( 404 );
        nocache_headers();
        include( get_query_template( '404' ) );
        exit;
    }

    // 5. URL path matching for clean, foolproof redirection & 404 enforcement
    $req_path = parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH );
    if ( $req_path ) {
        $clean_path = trim( strtolower( $req_path ), '/' );
        $home_path = trim( parse_url( home_url(), PHP_URL_PATH ) ?? '', '/' );
        if ( $home_path && strpos( $clean_path, $home_path ) === 0 ) {
            $clean_path = trim( substr( $clean_path, strlen( $home_path ) ), '/' );
        }
        
        // Force 404 for demo categories, tags, projects, and e-commerce paths (excluding our /services and /layanan page)
        if ( preg_match( '#^(project-category|project_category|project-categories|project-tag|project_tag|projects|project|service-category|service_category|service-categories|service-tag|service_tag|team-category|gallery-category|teams|team|galleries|shop|shop-2|product|products|product-category|product-tag|cart|checkout|wishlist)($|/)#i', $clean_path ) 
             || preg_match( '#^(service|services)/.+#i', $clean_path ) ) {
            global $wp_query;
            $wp_query->set_404();
            status_header( 404 );
            nocache_headers();
            include( get_query_template( '404' ) );
            exit;
        }

        // Match service / services / layanan -> Redirect to #services on homepage (Image 2)
        if ( preg_match( '#^(service|layanan)($|/)#i', $clean_path ) || ( preg_match( '#^services($|/)#i', $clean_path ) && ! ( isset( $_GET['view'] ) && $_GET['view'] === 'detail' ) && ! isset( $_GET['detail'] ) ) ) {
            wp_safe_redirect( home_url( '/#services' ), 301 );
            exit;
        }

        // Match about / about-us
        if ( preg_match( '#^(about|about-us)($|/)#i', $clean_path ) ) {
            wp_safe_redirect( home_url( '/#about' ), 301 );
            exit;
        }

        // Match gallery
        if ( preg_match( '#^gallery($|/)#i', $clean_path ) ) {
            wp_safe_redirect( home_url( '/#activities' ), 301 );
            exit;
        }

        // Match Publikasi, Warta, Berita, and Date/Author Archives -> 301 Permanent Redirect to /blog/
        if ( preg_match( '#^(publikasi|warta|berita|warta-siber|warta-siber-kampus|publikasi-warta-siber-kampus|publikasi-dan-siber-warta-kampus|blog-list|blog-grid)($|/)#i', $clean_path ) 
             || preg_match( '#^20[0-9]{2}(/|$)#', $clean_path ) 
             || preg_match( '#^author(/|$)#', $clean_path ) ) {
            wp_safe_redirect( home_url( '/blog/' ), 301 );
            exit;
        }

        // Match demo home pages & onepages & extra demo slugs
        if ( preg_match( '#^(home-[a-z0-9-]+|onepage-[a-z0-9-]+|pricing-plans|our-team|faq|sample-page|web-dev-agency-theme-case-study)($|/)#i', $clean_path ) ) {
            global $wp_query;
            $wp_query->set_404();
            status_header( 404 );
            nocache_headers();
            include( get_query_template( '404' ) );
            exit;
        }
    }

    // Redirect WordPress Date Archives & Author Archives directly to /blog/
    if ( is_date() || is_author() ) {
        wp_safe_redirect( home_url( '/blog/' ), 301 );
        exit;
    }
}, 1 );

// ACAD-CSIRT: Form Submission Engine (Membership & Incident Report Email & DB Handlers)
$form_handlers = get_stylesheet_directory() . '/inc/acadcsirt-form-handlers.php';
if ( file_exists( $form_handlers ) ) {
    require_once $form_handlers;
}

// ACAD-CSIRT: Live Google Sheet Synchronization Suite & Dataset Manager
$sheet_sync_file = get_stylesheet_directory() . '/inc/acadcsirt-sheet-sync.php';
if ( file_exists( $sheet_sync_file ) ) {
    require_once $sheet_sync_file;
}

/**
 * ACAD-CSIRT: SMTP Configuration Engine via phpmailer_init
 * Mendukung Gmail SMTP maupun cPanel Webmail SMTP / Custom SMTP tanpa plugin.
 * Cukup definisikan di wp-config.php (SEBELUM require_once ABSPATH . 'wp-settings.php';):
 *
 * Contoh 1 - cPanel Webmail (info@acad-csirt.org):
 *   define('ACAD_SMTP_HOST', 'mail.acad-csirt.org');
 *   define('ACAD_SMTP_PORT', 465);
 *   define('ACAD_SMTP_SECURE', 'ssl');
 *   define('ACAD_SMTP_USER', 'info@acad-csirt.org');
 *   define('ACAD_SMTP_PASS', 'password_cpanel_email_anda');
 *   define('ACAD_SMTP_FROM', 'info@acad-csirt.org');
 *
 * Contoh 2 - Gmail SMTP (Bebas blokir 100% masuk Inbox):
 *   define('ACAD_SMTP_HOST', 'smtp.gmail.com');
 *   define('ACAD_SMTP_PORT', 587);
 *   define('ACAD_SMTP_SECURE', 'tls');
 *   define('ACAD_SMTP_USER', 'emailanda@gmail.com');
 *   define('ACAD_SMTP_PASS', 'xxxx xxxx xxxx xxxx'); // 16 digit Gmail App Password
 */
if ( defined( 'ACAD_SMTP_PASS' ) && defined( 'ACAD_SMTP_USER' ) ) {
    add_action( 'phpmailer_init', function( $phpmailer ) {
        $host   = defined( 'ACAD_SMTP_HOST' ) ? ACAD_SMTP_HOST : 'smtp.gmail.com';
        $port   = defined( 'ACAD_SMTP_PORT' ) ? (int) ACAD_SMTP_PORT : 587;
        $secure = defined( 'ACAD_SMTP_SECURE' ) ? ACAD_SMTP_SECURE : ( $port === 465 ? 'ssl' : 'tls' );
        $from   = defined( 'ACAD_SMTP_FROM' ) ? ACAD_SMTP_FROM : ACAD_SMTP_USER;
        $name   = defined( 'ACAD_SMTP_FROM_NAME' ) ? ACAD_SMTP_FROM_NAME : ( get_bloginfo( 'name' ) . ' - ACAD-CSIRT' );

        $phpmailer->isSMTP();
        $phpmailer->Host       = $host;
        $phpmailer->SMTPAuth   = true;
        $phpmailer->Port       = $port;
        $phpmailer->SMTPSecure = $secure;
        $phpmailer->Username   = ACAD_SMTP_USER;
        $phpmailer->Password   = ACAD_SMTP_PASS;
        $phpmailer->From       = $from;
        $phpmailer->FromName   = $name;
    } );
}

/**
 * ACAD-CSIRT: Production SEO & Metadata Enforcement
 * Menjamin Title, Meta Description, dan OpenGraph halaman depan selalu
 * menampilkan identitas resmi ACAD-CSIRT Indonesia (menggantikan teks demo tema).
 */
add_filter( 'pre_get_document_title', function( $title ) {
    if ( is_front_page() ) {
        return 'ACAD-CSIRT Indonesia | Academic Computer Security Incident Response Team';
    }
    if ( is_home() ) {
        return 'Publikasi & Warta Siber Kampus | ACAD-CSIRT Indonesia';
    }
    return $title;
}, 999 );

add_filter( 'wpseo_title', function( $title ) {
    if ( is_front_page() ) {
        return 'ACAD-CSIRT Indonesia | Academic Computer Security Incident Response Team';
    }
    if ( is_home() ) {
        return 'Publikasi & Warta Siber Kampus | ACAD-CSIRT Indonesia';
    }
    return $title;
}, 999 );

add_filter( 'wpseo_metadesc', function( $desc ) {
    if ( is_front_page() ) {
        return 'Portal resmi ACAD-CSIRT Indonesia (Academic Computer Security Incident Response Team). Wadah kolaborasi keamanan siber pendidikan tinggi, penanganan insiden, dan ketahanan digital nasional bersama BSSN.';
    }
    if ( is_home() ) {
        return 'Publikasi riset ilmiah mutakhir, warta siber kampus, laporan insiden, standardisasi TTIS/BSSN, dan buletin berkala konsorsium keamanan siber nasional ACAD-CSIRT Indonesia.';
    }
    return $desc;
}, 999 );

add_filter( 'wpseo_opengraph_title', function( $title ) {
    if ( is_front_page() ) {
        return 'ACAD-CSIRT Indonesia | Academic Computer Security Incident Response Team';
    }
    if ( is_home() ) {
        return 'Publikasi & Warta Siber Kampus | ACAD-CSIRT Indonesia';
    }
    return $title;
}, 999 );

add_filter( 'wpseo_opengraph_desc', function( $desc ) {
    if ( is_front_page() ) {
        return 'Portal resmi ACAD-CSIRT Indonesia (Academic Computer Security Incident Response Team). Wadah kolaborasi keamanan siber pendidikan tinggi, penanganan insiden, dan ketahanan digital nasional bersama BSSN.';
    }
    if ( is_home() ) {
        return 'Publikasi riset ilmiah mutakhir, warta siber kampus, laporan insiden, standardisasi TTIS/BSSN, dan buletin berkala konsorsium keamanan siber nasional ACAD-CSIRT Indonesia.';
    }
    return $desc;
}, 999 );

add_filter( 'wpseo_canonical', function( $canonical ) {
    if ( is_home() ) {
        return home_url( '/blog/' );
    }
    return $canonical;
}, 999 );

// Exclude Inotek demo post types from Yoast SEO XML sitemap
add_filter( 'wpseo_sitemap_exclude_post_type', function( $exclude, $post_type ) {
    if ( in_array( $post_type, array( 'projects', 'services', 'teams', 'galleries', 'inotek_service', 'inotek_project', 'product', 'elementor-hf' ), true ) ) {
        return true;
    }
    return $exclude;
}, 10, 2 );

// Exclude Inotek demo taxonomies from Yoast SEO XML sitemap
add_filter( 'wpseo_sitemap_exclude_taxonomy', function( $exclude, $taxonomy ) {
    if ( in_array( $taxonomy, array( 'project-category', 'project-tag', 'service-category', 'product_cat', 'product_tag' ), true ) ) {
        return true;
    }
    return $exclude;
}, 10, 2 );

// Noindex demo custom post types if directly visited
add_action( 'wp_head', function() {
    if ( is_singular( array( 'projects', 'services', 'teams', 'galleries', 'inotek_service', 'inotek_project', 'product' ) ) || is_post_type_archive( array( 'projects', 'services', 'teams', 'galleries', 'inotek_service', 'inotek_project', 'product' ) ) ) {
        echo '<meta name="robots" content="noindex, nofollow" />' . "\n";
    }
}, 1 );

/**
 * ACAD-CSIRT: Resolve Asset URL with Theme Directory Fallback
 * Mengutamakan gambar resmi yang dibundel di dalam child theme assets/images/acadcsirt/,
 * lalu jatuh ke uploads/acadcsirt/ jika belum ada.
 */
function acadcsirt_asset_url( $filename ) {
    $parts = explode( '?', $filename, 2 );
    $clean_file = ltrim( $parts[0], '/' );
    $custom_query = isset( $parts[1] ) ? $parts[1] : '';

    $theme_path = get_stylesheet_directory() . '/assets/images/acadcsirt/' . $clean_file;
    if ( file_exists( $theme_path ) ) {
        $base_url = get_stylesheet_directory_uri() . '/assets/images/acadcsirt/' . $clean_file;
        $ver = filemtime( $theme_path );
    } else {
        $base_url = home_url( '/wp-content/uploads/acadcsirt/' . $clean_file );
        $upload_path = defined( 'WP_CONTENT_DIR' ) ? WP_CONTENT_DIR . '/uploads/acadcsirt/' . $clean_file : '';
        $ver = ( $upload_path && file_exists( $upload_path ) ) ? filemtime( $upload_path ) : time();
    }

    if ( ! empty( $custom_query ) ) {
        return $base_url . '?' . $custom_query;
    }
    return $base_url . ( $ver ? '?v=' . $ver : '' );
}

/**
 * ACAD-CSIRT: Universal Post Thumbnail & Fallback Image Engine
 * Menjamin setiap artikel/berita/warta selalu menampilkan foto resmi beresolusi tinggi,
 * baik pada homepage, arsip kategori (misal Category: Research), pencarian, maupun single post.
 */
function acadcsirt_get_post_thumbnail_url( $post_id = null, $size = 'large' ) {
    if ( ! $post_id ) {
        $post_id = get_the_ID();
    }
    if ( ! $post_id ) {
        return '';
    }

    if ( has_post_thumbnail( $post_id ) ) {
        $thumb = get_the_post_thumbnail_url( $post_id, $size );
        if ( ! empty( $thumb ) ) {
            return $thumb;
        }
    }

    // 1. Precise ID Map (Database Production Posts)
    $id_image_map = array(
        4093 => 'news-indosat-gathering.jpg',
        4094 => 'news-defacement.jpg',
        4095 => 'news-audiensi-bssn.jpg',
        4096 => 'news-munas-poster.jpg',
        4097 => 'news-munas-maranatha.jpg',
        4098 => 'news-pengurus-sk.jpg',
        4099 => 'news-kampus-bahaya-siber.jpg',
        4100 => 'kegiatan-soc-dashboard.png',      // Kuantum / Quantum Error Correction
        4101 => 'kegiatan-soc-lab.png',            // AI / Edge Processing
        4102 => 'gallery-1.jpg',                   // IPv6 / APJII
        4103 => 'gallery-2.jpg',                   // Honeypot Sensor
        4104 => 'kegiatan-sambutan-pimpinan.png',   // SOC Best Practices
        4105 => 'kegiatan-summit-delegates.png',    // Cyber Ranking / Summit
        4109 => 'news-munas-aptikom-2026.jpg',   // Munas APTIKOM / Acara Mendatang
        4133 => 'news-mou-bssn-infoguard.jpg',     // Signing MoU Infoguard di BSSN
    );

    if ( isset( $id_image_map[$post_id] ) ) {
        return acadcsirt_asset_url( $id_image_map[$post_id] );
    }

    // 2. Intelligent Bilingual Title Matching (Indonesian & English)
    $title = strtolower( get_the_title( $post_id ) );

    if ( strpos( $title, 'aptikom' ) !== false || strpos( $title, 'keikutsertaan' ) !== false ) {
        return acadcsirt_asset_url( 'news-munas-aptikom-2026.jpg' );
    }

    if ( strpos( $title, 'mou' ) !== false || strpos( $title, 'infoguard' ) !== false ) {
        return acadcsirt_asset_url( 'news-mou-bssn-infoguard.jpg' );
    }

    if ( strpos( $title, 'kuantum' ) !== false || strpos( $title, 'quantum' ) !== false || strpos( $title, 'kesalahan' ) !== false || strpos( $title, 'error' ) !== false ) {
        return acadcsirt_asset_url( 'kegiatan-soc-dashboard.png' );
    }
    if ( strpos( $title, 'edge' ) !== false || strpos( $title, 'ai' ) !== false || strpos( $title, 'kecerdasan' ) !== false || strpos( $title, 'framework' ) !== false ) {
        return acadcsirt_asset_url( 'kegiatan-soc-lab.png' );
    }
    if ( strpos( $title, 'indosat' ) !== false || strpos( $title, 'gathering' ) !== false || strpos( $title, 'perangkat teknis' ) !== false || strpos( $title, 'pilot' ) !== false ) {
        return acadcsirt_asset_url( 'news-indosat-gathering.jpg' );
    }
    if ( strpos( $title, 'defacement' ) !== false || strpos( $title, 'gravity' ) !== false || strpos( $title, 'hacker' ) !== false ) {
        return acadcsirt_asset_url( 'news-defacement.jpg' );
    }
    if ( strpos( $title, 'audiensi' ) !== false || strpos( $title, 'bssn' ) !== false ) {
        return acadcsirt_asset_url( 'news-audiensi-bssn.jpg' );
    }
    if ( strpos( $title, 'maranatha' ) !== false ) {
        return acadcsirt_asset_url( 'news-munas-maranatha.jpg' );
    }
    if ( strpos( $title, 'munas' ) !== false || strpos( $title, 'musyawarah' ) !== false ) {
        return acadcsirt_asset_url( 'news-munas-poster.jpg' );
    }
    if ( strpos( $title, 'pengurus' ) !== false || strpos( $title, 'kepengurusan' ) !== false || strpos( $title, 'sk' ) !== false ) {
        return acadcsirt_asset_url( 'news-pengurus-sk.jpg' );
    }
    if ( strpos( $title, 'bahaya' ) !== false || strpos( $title, 'ebenezer' ) !== false || strpos( $title, 'jabodetabek' ) !== false ) {
        return acadcsirt_asset_url( 'news-kampus-bahaya-siber.jpg' );
    }
    if ( strpos( $title, 'ipv6' ) !== false || strpos( $title, 'apjii' ) !== false ) {
        return acadcsirt_asset_url( 'gallery-1.jpg' );
    }
    if ( strpos( $title, 'honeypot' ) !== false || strpos( $title, 'sensor' ) !== false ) {
        return acadcsirt_asset_url( 'gallery-2.jpg' );
    }
    if ( strpos( $title, 'workshop' ) !== false || strpos( $title, 'soc' ) !== false || strpos( $title, 'triage' ) !== false ) {
        return acadcsirt_asset_url( 'kegiatan-soc-dashboard.png' );
    }
    if ( strpos( $title, 'summit' ) !== false || strpos( $title, 'forum' ) !== false || strpos( $title, 'konferensi' ) !== false || strpos( $title, 'conference' ) !== false ) {
        return acadcsirt_asset_url( 'kegiatan-summit-delegates.png' );
    }

    // Default Fallback Photo (Selalu foto kegiatan resmi, BUKAN placeholder grid kosong)
    return acadcsirt_asset_url( 'kegiatan-sambutan-pimpinan.png' );
}

/**
 * =========================================================================
 * ACAD-CSIRT: Disable Inotek Parent Theme Open Graph / Fallback Meta Tags
 * & Output Official High-Resolution Open Graph and Twitter Cards
 * =========================================================================
 */
function acadcsirt_kill_inotek_parent_seo() {
    remove_action( 'wp_head', 'inotek_open_graph_meta', 5 );
    remove_action( 'wp_head', 'inotek_fallback_meta_description', 1 );
}
add_action( 'after_setup_theme', 'acadcsirt_kill_inotek_parent_seo', 999 );
add_action( 'init', 'acadcsirt_kill_inotek_parent_seo', 999 );
add_action( 'wp_head', 'acadcsirt_kill_inotek_parent_seo', 0 );

// Override default Inotek OG image theme mod if accessed anywhere
add_filter( 'theme_mod_inotek_og_image', function( $url ) {
    return get_stylesheet_directory_uri() . '/assets/images/og-acadcsirt-logo.jpg?v=20261002';
} );

// Prevent document title from showing "IT Solutions"
add_filter( 'pre_get_document_title', function( $title ) {
    if ( is_front_page() || is_home() ) {
        return 'ACAD-CSIRT Indonesia | Academic Computer Security Incident Response Team';
    }
    return $title;
}, 999 );

add_filter( 'document_title_parts', function( $parts ) {
    if ( is_front_page() || is_home() ) {
        $parts['title'] = 'ACAD-CSIRT Indonesia | Academic Computer Security Incident Response Team';
        unset( $parts['tagline'] );
        unset( $parts['site'] );
    } elseif ( isset( $parts['title'] ) && strpos( $parts['title'], 'IT Solutions' ) !== false ) {
        $parts['title'] = 'ACAD-CSIRT Indonesia';
    }
    return $parts;
}, 999 );

/**
 * Universal ACAD-CSIRT Open Graph & Twitter Cards Engine
 * Outputs pristine rich preview metadata for WhatsApp, Telegram, LinkedIn, Facebook, and Twitter.
 */
function acadcsirt_open_graph_meta() {
    // If a dedicated SEO plugin like Yoast or RankMath is active, let it handle meta
    if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) {
        return;
    }

    $site_name  = 'ACAD-CSIRT Indonesia';
    $site_title = 'ACAD-CSIRT Indonesia | Academic Computer Security Incident Response Team';
    $site_desc  = 'Portal resmi ACAD-CSIRT Indonesia (Academic Computer Security Incident Response Team). Wadah kolaborasi keamanan siber pendidikan tinggi, penanganan insiden, dan ketahanan digital nasional bersama BSSN.';
    
    // Official high-resolution ACAD-CSIRT Logo for site preview and general sharing
    $default_og_image = get_stylesheet_directory_uri() . '/assets/images/og-acadcsirt-logo.jpg?v=20261002';

    if ( is_front_page() || is_home() ) {
        $title = $site_title;
        $desc  = $site_desc;
        $image = $default_og_image;
        $url   = home_url( '/' );
        $type  = 'website';
    } elseif ( is_singular() ) {
        $post_id = get_queried_object_id();
        
        // Safeguard: Check if this singular page is actually the homepage (page 509)
        $front_page_id = (int) get_option( 'page_on_front' );
        if ( $front_page_id && $post_id === $front_page_id ) {
            $title = $site_title;
            $desc  = $site_desc;
            $image = $default_og_image;
            $url   = home_url( '/' );
            $type  = 'website';
        } else {
            $raw_title = get_the_title( $post_id );
            // Guard against any leftover demo page titles
            if ( strpos( $raw_title, 'IT Solutions' ) !== false ) {
                $title = $site_title;
            } else {
                $title = $raw_title . ' - ' . $site_name;
            }

            $excerpt = get_the_excerpt( $post_id );
            if ( empty( $excerpt ) ) {
                $raw_content = get_post_field( 'post_content', $post_id );
                $excerpt = wp_trim_words( $raw_content, 35 );
            }
            $desc = ! empty( $excerpt ) ? wp_strip_all_tags( $excerpt ) : $site_desc;
            
            // Guard against demo text
            if ( strpos( $desc, 'Inotek' ) !== false || strpos( $desc, 'TECHNOLOGY BUSINESS SOLUTION' ) !== false ) {
                $desc = $site_desc;
            }

            // Intelligent post image engine: matches exact post ID or title keywords
            $image = function_exists( 'acadcsirt_get_post_image' ) ? acadcsirt_get_post_image( $post_id ) : $default_og_image;
            $url   = get_permalink( $post_id );
            $type  = is_single() ? 'article' : 'website';
        }
    } else {
        $title = wp_get_document_title();
        if ( strpos( $title, 'IT Solutions' ) !== false ) {
            $title = $site_title;
        }
        $desc  = $site_desc;
        $image = $default_og_image;
        $url   = home_url( add_query_arg( array(), $GLOBALS['wp']->request ?? '' ) );
        $type  = 'website';
    }

    // Absolute fallback check: never allow empty image or default Inotek banner
    if ( empty( $image ) || strpos( $image, 'og-default.jpg' ) !== false ) {
        $image = $default_og_image;
    }

    echo '<meta name="description" content="' . esc_attr( $desc ) . '" />' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . '" />' . "\n";
    echo '<meta property="og:title" content="' . esc_attr( $title ) . '" />' . "\n";
    echo '<meta property="og:description" content="' . esc_attr( $desc ) . '" />' . "\n";
    echo '<meta property="og:url" content="' . esc_url( $url ) . '" />' . "\n";
    echo '<meta property="og:type" content="' . esc_attr( $type ) . '" />' . "\n";
    echo '<meta property="og:image" content="' . esc_url( $image ) . '" />' . "\n";
    echo '<meta property="og:image:secure_url" content="' . esc_url( $image ) . '" />' . "\n";
    echo '<meta property="og:image:width" content="1200" />' . "\n";
    echo '<meta property="og:image:height" content="630" />' . "\n";
    echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '" />' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr( $desc ) . '" />' . "\n";
    echo '<meta name="twitter:image" content="' . esc_url( $image ) . '" />' . "\n";
}
add_action( 'wp_head', 'acadcsirt_open_graph_meta', 1 );


