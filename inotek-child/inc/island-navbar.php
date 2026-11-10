<?php
/**
 * Shared Dynamic Island Floating Header Navigation
 * Pixel-Perfect Single-Row Capsule Bar matching Reference Design (Image 2)
 *
 * @package Inotek
 */

$theme_assets_uri  = get_stylesheet_directory_uri();
$is_services_page  = is_page_template( 'template-services.php' ) || is_page( 'services' ) || is_page( 'layanan' ) || ( isset( $_SERVER['REQUEST_URI'] ) && ( strpos( $_SERVER['REQUEST_URI'], '/services' ) !== false || strpos( $_SERVER['REQUEST_URI'], '/layanan' ) !== false ) );
$is_research_page  = is_page_template( 'template-research.php' ) || is_page( 'riset' ) || ( isset( $_SERVER['REQUEST_URI'] ) && strpos( $_SERVER['REQUEST_URI'], '/riset/' ) !== false );
$is_learning_page  = is_page_template( 'template-learning.php' ) || is_page( 'learning' ) || is_page( 'learn' ) || ( isset( $_SERVER['REQUEST_URI'] ) && ( strpos( $_SERVER['REQUEST_URI'], '/learning' ) !== false || strpos( $_SERVER['REQUEST_URI'], '/learn' ) !== false ) );
$is_knowledge_page = $is_research_page || $is_learning_page;
$is_directory_page = is_page_template( 'template-directory.php' ) || is_page( 'direktori-kampus' ) || is_page( 'directory' ) || ( isset( $_SERVER['REQUEST_URI'] ) && ( strpos( $_SERVER['REQUEST_URI'], '/direktori-kampus' ) !== false || strpos( $_SERVER['REQUEST_URI'], '/directory' ) !== false ) );
$is_blog_page      = is_home() || is_archive() || is_singular( 'post' ) || is_search();
?>

<!-- Dynamic Island Navbar Scoped Styles -->
<style id="acadIslandNavbarStyle">
html {
    scroll-padding-top: 85px !important;
}
#hero, #about, #community, #network, #services, #pillars, #capability, #incident, #workflow, #knowledge, #research, #activities, #news, #blog, #acadBlogDirectSection, #documents {
    scroll-margin-top: 85px !important;
}

/* =============================================================================
   ACAD-CSIRT Top Announcement Promo Banner - Reference Matching
   ============================================================================= */
.acad-top-promo-banner { display: none !important;
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    width: 100% !important;
    height: 42px !important;
    background: linear-gradient(90deg, #c84a25 0%, #e06341 50%, #c94e2a 100%) !important;
    z-index: 100000008 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 0 16px !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12) !important;
    box-sizing: border-box !important;
}

.acad-top-promo-banner .promo-banner-inner {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 16px !important;
    max-width: 1200px !important;
    width: 100% !important;
}

.acad-top-promo-banner .promo-banner-text-group {
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    color: #ffffff !important;
    font-size: 13.5px !important;
    font-weight: 600 !important;
    letter-spacing: -0.01em !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
}

.acad-top-promo-banner .promo-banner-icon {
    font-size: 16px !important;
    line-height: 1 !important;
    display: inline-flex !important;
    align-items: center !important;
}

.acad-top-promo-banner .promo-banner-text {
    color: #ffffff !important;
    line-height: 1.2 !important;
}

.acad-top-promo-banner .promo-banner-btn {
    background: #ffffff !important;
    color: #7a2010 !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    padding: 5px 16px !important;
    border-radius: 9999px !important;
    text-decoration: none !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    white-space: nowrap !important;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12) !important;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
    cursor: pointer !important;
    flex-shrink: 0 !important;
}

.acad-top-promo-banner .promo-banner-btn:hover {
    background: #f8fafc !important;
    color: #c84a25 !important;
    transform: translateY(-1px) scale(1.02) !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2) !important;
}

.acad-top-promo-banner .promo-banner-btn:active {
    transform: translateY(0) scale(0.98) !important;
}

@media (max-width: 768px) {
    .acad-top-promo-banner { display: none !important;
        height: 38px !important;
        min-height: 38px !important;
        max-height: 38px !important;
        padding: 0 12px !important;
    }
    .acad-top-promo-banner .promo-banner-inner {
        gap: 8px !important;
        justify-content: space-between !important;
        height: 100% !important;
    }
    .acad-top-promo-banner .promo-banner-text-group {
        font-size: 11px !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        min-width: 0 !important;
        flex: 1 1 auto !important;
    }
    .acad-top-promo-banner .promo-banner-text {
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        display: block !important;
    }
    .acad-top-promo-banner .promo-banner-btn {
        padding: 4px 10px !important;
        font-size: 10.5px !important;
        flex-shrink: 0 !important;
    }
    .acad-island-navbar {
        top: 16px !important;
    }
}

/* =============================================================================
   ACAD-CSIRT Floating Dynamic Island Navbar - Reference Image 2 Design
   ============================================================================= */
.acad-island-navbar {
    position: fixed !important;
    top: 16px !important;
    left: 50% !important;
    transform: translateX(-50%) !important;
    z-index: 9999999 !important;
    width: calc(100% - 48px) !important;
    max-width: 1200px !important;
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto !important;
    display: block !important;
    margin: 0 auto !important;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
    box-sizing: border-box !important;
}

@media (min-width: 1400px) {
    .acad-island-navbar {
        max-width: 1200px !important;
    }
}

@media (min-width: 1200px) and (max-width: 1399px) {
    .acad-island-navbar {
        max-width: 1140px !important;
    }
}

@media (min-width: 992px) and (max-width: 1199px) {
    .acad-island-navbar {
        max-width: 960px !important;
        width: calc(100% - 48px) !important;
    }
}

@media (max-width: 991px) {
    .acad-island-navbar {
        max-width: 720px !important;
        width: calc(100% - 32px) !important;
    }
}

@media (max-width: 768px) {
    .acad-island-navbar {
        top: 14px !important;
        width: calc(100% - 24px) !important;
        max-width: 100% !important;
    }
}

@media (max-width: 480px) {
    .acad-island-navbar {
        top: 12px !important;
        width: calc(100% - 20px) !important;
        max-width: 100% !important;
    }
}

.acad-island-navbar.island-compact {
    top: 16px !important;
}

@media (max-width: 768px) {
    .acad-island-navbar.island-compact {
        top: 14px !important;
    }
}

@media (max-width: 480px) {
    .acad-island-navbar.island-compact {
        top: 12px !important;
    }
}

.acad-island-navbar .island-inner {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    flex-wrap: nowrap !important;
    width: 100% !important;
    background: #000000 !important;
    border: 1px solid rgba(255, 255, 255, 0.16) !important;
    border-radius: 9999px !important;
    padding: 6px 20px !important;
    box-shadow: none !important;
    backdrop-filter: blur(16px) !important;
    -webkit-backdrop-filter: blur(16px) !important;
    box-sizing: border-box !important;
}

.acad-island-navbar.island-compact .island-inner {
    background: #000000 !important;
    border-color: rgba(255, 255, 255, 0.24) !important;
    padding: 5px 18px !important;
    box-shadow: none !important;
}

html[data-theme="light"] .acad-island-navbar.island-compact .island-inner {
    background: #FFFFFF !important;
    border-color: rgba(0, 0, 0, 0.16) !important;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08) !important;
}

html[data-theme="light"] .acad-island-navbar .island-inner {
    background: #FFFFFF !important;
    border-color: rgba(0, 0, 0, 0.12) !important;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06) !important;
}

.acad-island-navbar .island-brand {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    text-decoration: none !important;
    flex-shrink: 0 !important;
}

.acad-island-navbar .island-brand-img {
    height: 32px !important;
    width: auto !important;
    max-width: 155px !important;
    border-radius: 4px !important;
    background: #FFFFFF !important;
    display: block !important;
    object-fit: contain !important;
    transition: transform 0.2s ease !important;
}

.acad-island-navbar .island-brand:hover .island-brand-img {
    transform: scale(1.03) !important;
}

.acad-island-navbar .island-right-group {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    flex-wrap: nowrap !important;
    flex-shrink: 0 !important;
}

.acad-island-navbar .island-nav-menu {
    display: flex !important;
    align-items: center !important;
    gap: 2px !important;
    flex-wrap: nowrap !important;
}

.acad-island-navbar .island-link {
    font-family: 'Outfit', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    font-size: 0.85rem !important;
    font-weight: 600 !important;
    color: #94A3B8 !important;
    text-decoration: none !important;
    padding: 6px 12px !important;
    border-radius: 9999px !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
    white-space: nowrap !important;
    border: 1px solid transparent !important;
    background: transparent !important;
    text-shadow: none !important;
    box-shadow: none !important;
    transition: all 0.2s ease !important;
}

html[data-theme="light"] .acad-island-navbar .island-link {
    color: #475569 !important;
}

.acad-island-navbar .island-link:hover {
    color: #FFFFFF !important;
    background: rgba(255, 255, 255, 0.08) !important;
}

html[data-theme="light"] .acad-island-navbar .island-link:hover {
    color: #0F172A !important;
    background: rgba(0, 0, 0, 0.05) !important;
}

/* Active Menu Item Pill - Subtle Capsule Matching Image 2 */
.acad-island-navbar .island-link.active,
.acad-island-navbar .island-services-trigger.active {
    color: #FFFFFF !important;
    background: rgba(255, 255, 255, 0.14) !important;
    border-color: rgba(255, 255, 255, 0.16) !important;
    font-weight: 700 !important;
    box-shadow: none !important;
}

html[data-theme="light"] .acad-island-navbar .island-link.active,
html[data-theme="light"] .acad-island-navbar .island-services-trigger.active {
    color: #0F172A !important;
    background: rgba(0, 0, 0, 0.08) !important;
    border-color: rgba(0, 0, 0, 0.12) !important;
}

.acad-island-navbar .island-services-trigger .island-trigger-arrow {
    font-size: 0.65rem !important;
    margin-left: 3px !important;
    transition: transform 0.25s ease !important;
}

.acad-island-navbar .island-services-dropdown:hover .island-trigger-arrow,
.acad-island-navbar .island-services-dropdown.open .island-trigger-arrow {
    transform: rotate(180deg) !important;
}

/* Action CTAs Wrap: Language + Theme Switcher */
.acad-island-navbar .island-cta-wrap {
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
    flex-wrap: nowrap !important;
    flex-shrink: 0 !important;
}

/* Language Switcher Capsule [ ID | EN ] - Matching Image 2 */
.acad-island-navbar .island-lang-tab {
    display: inline-flex !important;
    align-items: center !important;
    background: rgba(255, 255, 255, 0.08) !important;
    border: 1px solid rgba(255, 255, 255, 0.18) !important;
    border-radius: 9999px !important;
    padding: 2px !important;
    gap: 2px !important;
    box-shadow: none !important;
    transition: all 0.2s ease !important;
}

html[data-theme="light"] .acad-island-navbar .island-lang-tab {
    background: rgba(0, 0, 0, 0.05) !important;
    border-color: rgba(0, 0, 0, 0.12) !important;
}

.acad-island-navbar .island-lang-tab .lang-tab-btn {
    font-family: 'Outfit', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    font-size: 0.76rem !important;
    font-weight: 700 !important;
    color: #94A3B8 !important;
    background: transparent !important;
    border: none !important;
    padding: 3px 9px !important;
    border-radius: 9999px !important;
    cursor: pointer !important;
    line-height: 1.2 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
    outline: none !important;
}

html[data-theme="light"] .acad-island-navbar .island-lang-tab .lang-tab-btn {
    color: #64748B !important;
}

.acad-island-navbar .island-lang-tab .lang-tab-btn:hover {
    color: #FFFFFF !important;
    background: rgba(255, 255, 255, 0.10) !important;
}

html[data-theme="light"] .acad-island-navbar .island-lang-tab .lang-tab-btn:hover {
    color: #0F172A !important;
    background: rgba(0, 0, 0, 0.05) !important;
}

.acad-island-navbar .island-lang-tab .lang-tab-btn.active,
.acad-island-navbar .island-lang-tab .lang-tab-btn.active:hover,
html[data-theme="light"] .acad-island-navbar .island-lang-tab .lang-tab-btn.active,
html[data-theme="light"] .acad-island-navbar .island-lang-tab .lang-tab-btn.active:hover,
html[data-theme="dark"] .acad-island-navbar .island-lang-tab .lang-tab-btn.active,
html[data-theme="dark"] .acad-island-navbar .island-lang-tab .lang-tab-btn.active:hover,
html .acad-island-navbar .island-lang-tab .lang-tab-btn.active,
html .acad-island-navbar .island-lang-tab .lang-tab-btn.active:hover {
    background: #B85035 !important;
    color: #FFFFFF !important;
    box-shadow: 0 2px 8px rgba(184, 80, 53, 0.45) !important;
}

/* Theme Toggle Button [ ☼ ] Circular - Matching Image 2 */
.acad-island-navbar .island-theme-toggle {
    width: 32px !important;
    height: 32px !important;
    min-width: 32px !important;
    max-width: 32px !important;
    min-height: 32px !important;
    max-height: 32px !important;
    aspect-ratio: 1 / 1 !important;
    border-radius: 50% !important;
    border: 1px solid rgba(255, 255, 255, 0.18) !important;
    background: rgba(255, 255, 255, 0.08) !important;
    color: #FBBF24 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    font-size: 0.85rem !important;
    padding: 0 !important;
    margin: 0 !important;
    box-sizing: border-box !important;
    flex: 0 0 32px !important;
    flex-shrink: 0 !important;
    box-shadow: none !important;
    transition: background 0.2s ease, border-color 0.2s ease !important;
    line-height: 1 !important;
    outline: none !important;
}

html[data-theme="light"] .acad-island-navbar .island-theme-toggle {
    background: rgba(0, 0, 0, 0.05) !important;
    border-color: rgba(0, 0, 0, 0.12) !important;
    color: #1E293B !important;
}

.acad-island-navbar .island-theme-toggle:hover {
    background: rgba(255, 255, 255, 0.16) !important;
}

html[data-theme="light"] .acad-island-navbar .island-theme-toggle:hover {
    background: rgba(0, 0, 0, 0.09) !important;
}

.acad-island-navbar .island-theme-toggle .icon-moon {
    display: none !important;
}
.acad-island-navbar .island-theme-toggle .icon-sun {
    display: inline-block !important;
}

html[data-theme="light"] .acad-island-navbar .island-theme-toggle .icon-sun {
    display: none !important;
}
html[data-theme="light"] .acad-island-navbar .island-theme-toggle .icon-moon {
    display: inline-block !important;
}

/* Mobile Toggle Base Button */
.acad-island-navbar .island-mobile-toggle {
    display: none !important;
    background: rgba(255, 255, 255, 0.08) !important;
    border: 1px solid rgba(255, 255, 255, 0.18) !important;
    border-radius: 50% !important;
    width: 34px !important;
    height: 34px !important;
    min-width: 34px !important;
    max-width: 34px !important;
    min-height: 34px !important;
    max-height: 34px !important;
    color: #FFFFFF !important;
    font-size: 0.95rem !important;
    cursor: pointer !important;
    padding: 0 !important;
    margin: 0 !important;
    align-items: center !important;
    justify-content: center !important;
    line-height: 1 !important;
    transition: all 0.2s ease !important;
    box-shadow: none !important;
    outline: none !important;
}

html[data-theme="light"] .acad-island-navbar .island-mobile-toggle {
    background: rgba(0, 0, 0, 0.05) !important;
    border-color: rgba(0, 0, 0, 0.12) !important;
    color: #0F172A !important;
}

.acad-island-navbar .island-mobile-toggle:hover {
    background: rgba(255, 255, 255, 0.16) !important;
}

html[data-theme="light"] .acad-island-navbar .island-mobile-toggle:hover {
    background: rgba(0, 0, 0, 0.09) !important;
}

/* Mobile & Tablet Responsive: Hide desktop menu, show Burger button */
@media (max-width: 1080px) {
    .acad-island-navbar .island-nav-menu,
    .acad-island-navbar .island-pill-btn {
        display: none !important;
    }
    .acad-island-navbar .island-mobile-toggle {
        display: inline-flex !important;
    }
}

@media (max-width: 480px) {
    .acad-top-promo-banner { display: none !important;
        height: 38px !important;
        min-height: 38px !important;
        max-height: 38px !important;
        padding: 0 10px !important;
    }
    .acad-top-promo-banner .promo-banner-inner {
        gap: 6px !important;
    }
    .acad-top-promo-banner .promo-banner-text-group {
        font-size: 10.5px !important;
    }
    .acad-top-promo-banner .promo-banner-btn {
        padding: 3px 9px !important;
        font-size: 10px !important;
    }
    .acad-island-navbar {
        width: calc(100% - 20px) !important;
        top: 12px !important;
    }
    .acad-island-navbar .island-inner {
        padding: 5px 12px !important;
    }
    .acad-island-navbar .island-brand-img {
        height: 28px !important;
        max-width: 110px !important;
    }
    .acad-island-navbar .island-cta-wrap {
        gap: 6px !important;
    }
    .acad-island-navbar .island-lang-tab .lang-tab-btn {
        padding: 2px 7px !important;
        font-size: 0.72rem !important;
    }
    .acad-island-navbar .island-theme-toggle {
        width: 28px !important;
        height: 28px !important;
        min-width: 28px !important;
        max-width: 28px !important;
        min-height: 28px !important;
        max-height: 28px !important;
        font-size: 0.78rem !important;
    }
    .acad-island-navbar .island-mobile-toggle {
        width: 28px !important;
        height: 28px !important;
        min-width: 28px !important;
        max-width: 28px !important;
        min-height: 28px !important;
        max-height: 28px !important;
        font-size: 0.85rem !important;
    }
}

/* Mobile Drawer Styles */
.acad-island-navbar .island-mobile-drawer {
    display: none !important;
    position: absolute !important;
    top: calc(100% + 10px) !important;
    left: 0 !important;
    right: 0 !important;
    background: #000000 !important;
    border: 1px solid rgba(255, 255, 255, 0.16) !important;
    border-radius: 20px !important;
    padding: 12px !important;
    flex-direction: column !important;
    gap: 4px !important;
    box-shadow: 0 16px 48px rgba(0, 0, 0, 0.6) !important;
    backdrop-filter: blur(20px) !important;
    -webkit-backdrop-filter: blur(20px) !important;
    z-index: 9999999 !important;
}

.acad-island-navbar .island-mobile-drawer.open,
.acad-island-navbar .island-mobile-drawer.active {
    display: flex !important;
}

.acad-island-navbar .island-mobile-drawer .island-drawer-link {
    font-family: 'Outfit', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    font-size: 0.92rem !important;
    font-weight: 600 !important;
    color: #CBD5E1 !important;
    padding: 10px 14px !important;
    border-radius: 12px !important;
    text-decoration: none !important;
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    transition: all 0.2s ease !important;
}

.acad-island-navbar .island-mobile-drawer .island-drawer-link:hover,
.acad-island-navbar .island-mobile-drawer .island-drawer-link.active {
    color: #FFFFFF !important;
    background: rgba(255, 255, 255, 0.10) !important;
}

.acad-island-navbar .island-mobile-drawer .island-drawer-divider {
    border: none !important;
    border-top: 1px solid rgba(255, 255, 255, 0.12) !important;
    margin: 6px 0 !important;
}

html[data-theme="light"] .acad-island-navbar .island-mobile-drawer {
    background: #FFFFFF !important;
    border-color: rgba(0, 0, 0, 0.12) !important;
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.12) !important;
}

html[data-theme="light"] .acad-island-navbar .island-mobile-drawer .island-drawer-link {
    color: #334155 !important;
}

html[data-theme="light"] .acad-island-navbar .island-mobile-drawer .island-drawer-link:hover,
html[data-theme="light"] .acad-island-navbar .island-mobile-drawer .island-drawer-link.active {
    color: #0F172A !important;
    background: rgba(0, 0, 0, 0.05) !important;
}

html[data-theme="light"] .acad-island-navbar .island-mobile-drawer .island-drawer-divider {
    border-top-color: rgba(0, 0, 0, 0.08) !important;
}

html[data-theme="light"] .acad-island-navbar .island-mobile-drawer span {
    color: #334155 !important;
}

</style>

<?php
$home_hash_prefix = is_front_page() ? '' : home_url( '/' );
?>

<!-- Dynamic Island Floating Header Navigation (Matching Reference Image 2 & Knowledge Redesign) -->
<header class="acad-island-navbar" id="dynamicIslandHome">
    <div class="island-inner">
        <!-- Brand / Identity with Official Logo (Crisp White Badge - Reference Image 2) -->
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="island-brand" title="Beranda Resmi ACAD-CSIRT Indonesia">
            <img src="<?php echo esc_url( $theme_assets_uri ); ?>/assets/images/acadcsirt-navbar-logo.jpg?v=20260916" alt="ACAD-CSIRT Logo" class="island-brand-img" />
        </a>

        <!-- Right Group: Nav Links + Knowledge Dropdown + Language & Theme Toggles -->
        <div class="island-right-group">
            <nav class="island-nav-menu" role="navigation">
                <a href="<?php echo esc_url( $home_hash_prefix . '#about' ); ?>" class="island-link" data-target="about"><span data-lang-id="Tentang Kami" data-lang-en="About">Tentang Kami</span></a>
                <a href="<?php echo esc_url( $is_directory_page ? home_url( '/direktori-kampus/' ) : ( $home_hash_prefix . '#community' ) ); ?>" class="island-link <?php echo $is_directory_page ? 'active' : ''; ?>" data-target="community"><span data-lang-id="Komunitas" data-lang-en="Community">Komunitas</span></a>
                <a href="<?php echo esc_url( $home_hash_prefix . '#services' ); ?>" class="island-link <?php echo $is_services_page ? 'active' : ''; ?>" data-target="services"><span data-lang-id="Layanan" data-lang-en="Services">Layanan</span></a>
                <a href="<?php echo esc_url( $home_hash_prefix . '#incident' ); ?>" class="island-link" data-target="incident"><span data-lang-id="Tanggap Insiden" data-lang-en="Incident Response">Tanggap Insiden</span></a>
                
                <a href="<?php echo esc_url( $home_hash_prefix . '#knowledge' ); ?>" class="island-link <?php echo $is_knowledge_page ? 'active' : ''; ?>" data-target="knowledge"><span data-lang-id="Pengetahuan" data-lang-en="Knowledge">Pengetahuan</span></a>

                <a href="<?php echo esc_url( $home_hash_prefix . '#activities' ); ?>" class="island-link" data-target="activities"><span data-lang-id="Agenda &amp; Munas" data-lang-en="Events">Agenda &amp; Munas</span></a>
                <a href="<?php echo esc_url( $home_hash_prefix . '#news' ); ?>" class="island-link <?php echo ( $is_blog_page && ! $is_knowledge_page && ! is_front_page() ) ? 'active' : ''; ?>" data-target="news"><span data-lang-id="Warta" data-lang-en="News">Warta</span></a>
            </nav>

            <div class="island-cta-wrap">
                <!-- Language Switcher Tab [ ID | EN ] -->
                <div class="island-lang-tab" id="acadLangTab" role="group" aria-label="Ganti Bahasa / Switch Language">
                    <button type="button" class="lang-tab-btn active" data-lang="id" onclick="window.__setAcadLanguage('id')" aria-label="Bahasa Indonesia">ID</button>
                    <button type="button" class="lang-tab-btn" data-lang="en" onclick="window.__setAcadLanguage('en')" aria-label="English">EN</button>
                </div>

                <button type="button" class="island-theme-toggle" id="acadThemeToggle" onclick="__toggleAcadTheme(event)" aria-label="Ganti Tema (Dark/Light)" title="Ganti Mode Tampilan (Dark/Light)">
                    <i class="fa-solid fa-sun icon-sun"></i>
                    <i class="fa-solid fa-moon icon-moon"></i>
                </button>
                <button type="button" class="island-mobile-toggle" id="homeMobileToggle" aria-label="Buka Menu" onclick="if(window.__toggleAcadMobileMenu){window.__toggleAcadMobileMenu(this,event);}else{var d=document.getElementById('homeMobileDrawer');if(d)d.classList.toggle('open');}">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Drawer Navigation -->
    <div class="island-mobile-drawer" id="homeMobileDrawer">
        <a href="<?php echo esc_url( $home_hash_prefix . '#about' ); ?>" class="island-drawer-link" data-target="about"><span data-lang-id="Tentang Kami" data-lang-en="About">Tentang Kami</span></a>
        <a href="<?php echo esc_url( $is_directory_page ? home_url( '/direktori-kampus/' ) : ( $home_hash_prefix . '#community' ) ); ?>" class="island-drawer-link <?php echo $is_directory_page ? 'active' : ''; ?>" data-target="community"><span data-lang-id="Komunitas" data-lang-en="Community">Komunitas</span></a>
        <a href="<?php echo esc_url( $home_hash_prefix . '#services' ); ?>" class="island-drawer-link" data-target="services"><span data-lang-id="Layanan" data-lang-en="Services">Layanan</span></a>
        <a href="<?php echo esc_url( $home_hash_prefix . '#incident' ); ?>" class="island-drawer-link" data-target="incident"><span data-lang-id="Tanggap Insiden" data-lang-en="Incident Response">Tanggap Insiden</span></a>
        
        <a href="<?php echo esc_url( $home_hash_prefix . '#knowledge' ); ?>" class="island-drawer-link <?php echo $is_knowledge_page ? 'active' : ''; ?>" data-target="knowledge"><span data-lang-id="Pengetahuan" data-lang-en="Knowledge">Pengetahuan</span></a>

        <a href="<?php echo esc_url( $home_hash_prefix . '#activities' ); ?>" class="island-drawer-link" data-target="activities"><span data-lang-id="Agenda &amp; Munas" data-lang-en="Events">Agenda &amp; Munas</span></a>
        <a href="<?php echo esc_url( $home_hash_prefix . '#news' ); ?>" class="island-drawer-link <?php echo ( $is_blog_page && ! $is_knowledge_page && ! is_front_page() ) ? 'active' : ''; ?>" data-target="news"><span data-lang-id="Warta" data-lang-en="News">Warta</span></a>
        <hr class="island-drawer-divider">
        <div style="padding: 10px 18px; display: flex; align-items: center; justify-content: space-between;">
            <span style="font-family: var(--font-heading); font-size: 0.88rem; font-weight: 700; color: #CBD5E1;">Bahasa / Language:</span>
            <div class="island-lang-tab" role="group" aria-label="Ganti Bahasa / Switch Language">
                <button type="button" class="lang-tab-btn active" data-lang="id" onclick="window.__setAcadLanguage('id')">ID</button>
                <button type="button" class="lang-tab-btn" data-lang="en" onclick="window.__setAcadLanguage('en')">EN</button>
            </div>
        </div>
        <div style="padding: 10px 18px; display: flex; align-items: center; justify-content: space-between;">
            <span style="font-family: var(--font-heading); font-size: 0.88rem; font-weight: 700; color: #CBD5E1;">Mode Tampilan:</span>
            <button type="button" class="island-theme-toggle" id="acadMobileThemeToggle" onclick="__toggleAcadTheme(event)" aria-label="Ganti Tema">
                <i class="fa-solid fa-sun icon-sun"></i>
                <i class="fa-solid fa-moon icon-moon"></i>
            </button>
        </div>
    </div>
</header>

<script id="acadIslandNavbarScrollScript">
(function() {
    window.__toggleAcadMobileMenu = function(btn, e) {
        if (e) { e.preventDefault(); e.stopPropagation(); }
        var drawer = document.getElementById('homeMobileDrawer') || document.querySelector('.island-mobile-drawer');
        if (!drawer) return;
        var isOpen = drawer.classList.contains('open') || drawer.classList.contains('active');
        if (isOpen) {
            drawer.classList.remove('open', 'active');
            if (btn) { var icon = btn.querySelector('i'); if (icon) icon.className = 'fa-solid fa-bars'; }
        } else {
            drawer.classList.add('open', 'active');
            if (btn) { var icon = btn.querySelector('i'); if (icon) icon.className = 'fa-solid fa-xmark'; }
        }
    };

    function checkSharedIslandScroll() {
        var island = document.getElementById('dynamicIslandHome') || document.querySelector('.acad-island-navbar');
        if (!island) return;
        if (window.scrollY > 40) {
            island.classList.add('island-compact');
        } else {
            island.classList.remove('island-compact');
        }
    }
    window.addEventListener('scroll', checkSharedIslandScroll, { passive: true });
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', checkSharedIslandScroll);
    } else {
        checkSharedIslandScroll();
    }

    // Global fallback for Island Navbar click scrolling & URL hashtag synchronization
    document.addEventListener('click', function(e) {
        if (e.defaultPrevented) return;
        var link = e.target.closest('a.island-link, a.island-drawer-link');
        if (!link) return;
        var href = link.getAttribute('href') || '';
        var hashIdx = href.indexOf('#');
        if (hashIdx === -1) return;
        var rawId = link.getAttribute('data-target') || href.substring(hashIdx + 1).split('?')[0];
        var targetId = (rawId || '').trim();
        if (!targetId) return;

        var targetEl = document.getElementById(targetId);
        if (!targetEl && (targetId === 'blog' || targetId === 'news' || targetId === 'acadBlogDirectSection')) {
            targetEl = document.getElementById('news') || document.getElementById('acadBlogDirectSection') || document.querySelector('.expand-header-row');
        } else if (!targetEl && (targetId === 'knowledge' || targetId === 'research')) {
            targetEl = document.getElementById('knowledge') || document.getElementById('research');
        } else if (!targetEl && (targetId === 'community' || targetId === 'network')) {
            targetEl = document.getElementById('community');
        } else if (!targetEl && (targetId === 'services' || targetId === 'capability' || targetId === 'pillars')) {
            targetEl = document.getElementById('services');
        }

        if (targetEl) {
            e.preventDefault();
            var drawer = document.getElementById('homeMobileDrawer') || document.querySelector('.island-mobile-drawer');
            if (drawer) drawer.classList.remove('open', 'active');
            try { targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' }); } catch(err) {}
            var scrollY = window.scrollY || window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0;
            var topPos = Math.max(0, targetEl.getBoundingClientRect().top + scrollY - 85);
            try { window.scrollTo({ top: topPos, behavior: 'smooth' }); } catch(err) {}
            try { document.documentElement.scrollTo({ top: topPos, behavior: 'smooth' }); } catch(err) {}
            try { document.body.scrollTo({ top: topPos, behavior: 'smooth' }); } catch(err) {}
            if (window.history && window.history.pushState) {
                window.history.pushState(null, '', '#' + targetId);
            } else {
                window.location.hash = targetId;
            }
        }
    });
})();
</script>
