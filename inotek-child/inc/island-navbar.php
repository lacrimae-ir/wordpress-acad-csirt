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
$is_blog_page      = is_home() || is_archive() || is_singular( 'post' ) || is_search();
?>

<!-- Dynamic Island Navbar Scoped Styles -->
<style id="acadIslandNavbarStyle">
/* =============================================================================
   ACAD-CSIRT Floating Dynamic Island Navbar - Reference Image 2 Design
   ============================================================================= */
.acad-island-navbar {
    position: fixed !important;
    top: 16px !important;
    left: 50% !important;
    transform: translateX(-50%) !important;
    z-index: 9999999 !important;
    width: calc(100% - 40px) !important;
    max-width: 1200px !important;
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto !important;
    display: block !important;
    margin: 0 auto !important;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
}

@media (min-width: 1440px) {
    .acad-island-navbar {
        max-width: 1200px !important;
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
    padding: 6px 18px !important;
    box-shadow: none !important;
    backdrop-filter: blur(16px) !important;
    -webkit-backdrop-filter: blur(16px) !important;
    box-sizing: border-box !important;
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
    height: 34px !important;
    width: auto !important;
    max-width: 155px !important;
    border-radius: 4px !important;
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

.acad-island-navbar .island-lang-tab .lang-tab-btn.active {
    background: #E06341 !important;
    color: #FFFFFF !important;
    box-shadow: 0 2px 8px rgba(224, 99, 65, 0.45) !important;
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

/* Mobile Toggle */
.acad-island-navbar .island-mobile-toggle {
    display: none !important;
    background: transparent !important;
    border: none !important;
    color: #FFFFFF !important;
    font-size: 1.1rem !important;
    cursor: pointer !important;
    padding: 6px 10px !important;
}

html[data-theme="light"] .acad-island-navbar .island-mobile-toggle {
    color: #0F172A !important;
}

/* =============================================================================
   Knowledge Dropdown Component (Matching Reference Wireframe)
   ============================================================================= */
.acad-island-navbar,
.acad-island-navbar .island-inner,
.acad-island-navbar .island-right-group,
.acad-island-navbar .island-nav-menu {
    overflow: visible !important;
}

.acad-island-navbar .island-knowledge-dropdown {
    position: relative !important;
    display: inline-flex !important;
    align-items: center !important;
}

.acad-island-navbar .island-knowledge-trigger {
    cursor: pointer !important;
    border: 1px solid transparent !important;
    outline: none !important;
    background: transparent !important;
}

.acad-island-navbar .island-knowledge-trigger .island-trigger-arrow {
    font-size: 0.62rem !important;
    margin-left: 4px !important;
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
    opacity: 0.7 !important;
}

.acad-island-navbar .island-knowledge-dropdown:hover .island-trigger-arrow,
.acad-island-navbar .island-knowledge-dropdown.open .island-trigger-arrow {
    transform: rotate(180deg) !important;
    opacity: 1 !important;
}

/* Floating Dropdown Panel */
.acad-island-navbar .island-knowledge-menu {
    position: absolute !important;
    top: calc(100% + 14px) !important;
    left: 50% !important;
    transform: translateX(-50%) translateY(8px) !important;
    width: 600px !important;
    max-width: min(600px, calc(100vw - 32px)) !important;
    background: #0B0F19 !important;
    border: 1px solid rgba(255, 255, 255, 0.14) !important;
    border-radius: 18px !important;
    padding: 18px !important;
    box-shadow: 0 24px 60px rgba(0, 0, 0, 0.8), 0 0 0 1px rgba(255, 255, 255, 0.04) !important;
    backdrop-filter: blur(24px) !important;
    -webkit-backdrop-filter: blur(24px) !important;
    opacity: 0 !important;
    visibility: hidden !important;
    pointer-events: none !important;
    transition: opacity 0.25s cubic-bezier(0.16, 1, 0.3, 1), transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.25s !important;
    z-index: 99999999 !important;
    box-sizing: border-box !important;
}

/* Hover Safety Bridge (Prevents gap flicker) */
.acad-island-navbar .island-knowledge-menu::before {
    content: '' !important;
    position: absolute !important;
    top: -16px !important;
    left: 0 !important;
    right: 0 !important;
    height: 16px !important;
}

html[data-theme="light"] .acad-island-navbar .island-knowledge-menu {
    background: #FFFFFF !important;
    border-color: rgba(0, 0, 0, 0.12) !important;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.14), 0 0 0 1px rgba(0, 0, 0, 0.05) !important;
}

.acad-island-navbar .island-knowledge-dropdown:hover .island-knowledge-menu,
.acad-island-navbar .island-knowledge-dropdown.open .island-knowledge-menu {
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto !important;
    transform: translateX(-50%) translateY(0) !important;
}

/* Dropdown Header */
.acad-island-navbar .knowledge-menu-header {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding-bottom: 12px !important;
    margin-bottom: 14px !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
}

html[data-theme="light"] .acad-island-navbar .knowledge-menu-header {
    border-bottom-color: rgba(0, 0, 0, 0.08) !important;
}

.acad-island-navbar .knowledge-menu-title {
    font-family: 'Outfit', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    font-size: 0.82rem !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.08em !important;
    color: var(--csirt-terracotta-bright, #E06341) !important;
    display: flex !important;
    align-items: center !important;
    gap: 6px !important;
}

.acad-island-navbar .knowledge-menu-tagline {
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    font-size: 0.72rem !important;
    color: #64748B !important;
}

/* 2 Cards Grid Matching Wireframe */
.acad-island-navbar .knowledge-cards-grid {
    display: grid !important;
    grid-template-columns: 1fr 1fr !important;
    gap: 14px !important;
}

/* Individual Knowledge Card */
.acad-island-navbar .knowledge-card {
    background: rgba(255, 255, 255, 0.03) !important;
    border: 1px solid rgba(255, 255, 255, 0.09) !important;
    border-radius: 14px !important;
    overflow: hidden !important;
    display: flex !important;
    flex-direction: column !important;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
    text-decoration: none !important;
    cursor: pointer !important;
    position: relative !important;
    box-sizing: border-box !important;
}

html[data-theme="light"] .acad-island-navbar .knowledge-card {
    background: #F8FAFC !important;
    border-color: rgba(0, 0, 0, 0.08) !important;
}

.acad-island-navbar .knowledge-card:hover {
    background: rgba(255, 255, 255, 0.06) !important;
    border-color: rgba(224, 99, 65, 0.5) !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 12px 28px rgba(0, 0, 0, 0.45) !important;
}

html[data-theme="light"] .acad-island-navbar .knowledge-card:hover {
    background: #F1F5F9 !important;
    border-color: rgba(224, 99, 65, 0.5) !important;
    box-shadow: 0 10px 24px rgba(0, 0, 0, 0.08) !important;
}

/* Image Banner Container (Pinkish/Light accent as in wireframe with authentic photo) */
.acad-island-navbar .knowledge-card-img-wrap {
    position: relative !important;
    width: 100% !important;
    height: 124px !important;
    background: rgba(224, 99, 65, 0.08) !important;
    overflow: hidden !important;
    display: block !important;
}

.acad-island-navbar .knowledge-card-img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    display: block !important;
    transition: transform 0.35s ease !important;
}

.acad-island-navbar .knowledge-card:hover .knowledge-card-img {
    transform: scale(1.05) !important;
}

.acad-island-navbar .knowledge-card-badge {
    position: absolute !important;
    top: 8px !important;
    left: 8px !important;
    background: rgba(11, 15, 25, 0.88) !important;
    border: 1px solid rgba(255, 255, 255, 0.16) !important;
    border-radius: 9999px !important;
    padding: 3px 9px !important;
    font-size: 0.68rem !important;
    font-weight: 700 !important;
    color: #F8FAFC !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
    backdrop-filter: blur(8px) !important;
    -webkit-backdrop-filter: blur(8px) !important;
}

.acad-island-navbar .knowledge-card-badge i {
    color: var(--csirt-terracotta-bright, #E06341) !important;
    font-size: 0.72rem !important;
}

/* Card Body */
.acad-island-navbar .knowledge-card-body {
    padding: 14px 14px 14px !important;
    display: flex !important;
    flex-direction: column !important;
    flex: 1 !important;
    justify-content: space-between !important;
}

.acad-island-navbar .knowledge-card-title {
    font-family: 'Outfit', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    font-size: 1.02rem !important;
    font-weight: 800 !important;
    color: #FFFFFF !important;
    margin: 0 0 6px 0 !important;
    letter-spacing: 0.05em !important;
    text-transform: uppercase !important;
    display: flex !important;
    align-items: center !important;
    gap: 6px !important;
}

html[data-theme="light"] .acad-island-navbar .knowledge-card-title {
    color: #0F172A !important;
}

.acad-island-navbar .knowledge-card-desc {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    font-size: 0.75rem !important;
    line-height: 1.45 !important;
    color: #94A3B8 !important;
    margin: 0 0 14px 0 !important;
}

html[data-theme="light"] .acad-island-navbar .knowledge-card-desc {
    color: #64748B !important;
}

/* Bottom Action Links (Details & Publications - Right Aligned matching Image) */
.acad-island-navbar .knowledge-card-action {
    display: flex !important;
    justify-content: flex-end !important;
    margin-top: auto !important;
}

.acad-island-navbar .knowledge-card-btn {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    padding: 6px 14px !important;
    border-radius: 8px !important;
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.78rem !important;
    font-weight: 700 !important;
    text-decoration: none !important;
    background: rgba(224, 99, 65, 0.12) !important;
    border: 1px solid rgba(224, 99, 65, 0.32) !important;
    color: var(--csirt-terracotta-bright, #E06341) !important;
    transition: all 0.2s ease !important;
    cursor: pointer !important;
}

.acad-island-navbar .knowledge-card:hover .knowledge-card-btn,
.acad-island-navbar .knowledge-card-btn:hover {
    background: #E06341 !important;
    color: #FFFFFF !important;
    border-color: #E06341 !important;
    box-shadow: 0 4px 14px rgba(224, 99, 65, 0.4) !important;
    transform: translateX(2px) !important;
}

/* Mobile Drawer Accordion Styles */
.acad-island-navbar .island-drawer-accordion {
    width: 100% !important;
}

.acad-island-navbar .island-drawer-accordion-btn {
    width: 100% !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    background: transparent !important;
    border: none !important;
    cursor: pointer !important;
    text-align: left !important;
    padding: 10px 18px !important;
    color: #94A3B8 !important;
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.88rem !important;
    font-weight: 600 !important;
    transition: color 0.2s ease !important;
}

html[data-theme="light"] .acad-island-navbar .island-drawer-accordion-btn {
    color: #475569 !important;
}

.acad-island-navbar .island-drawer-accordion-btn:hover,
.acad-island-navbar .island-drawer-accordion.open .island-drawer-accordion-btn {
    color: #FFFFFF !important;
}

html[data-theme="light"] .acad-island-navbar .island-drawer-accordion-btn:hover,
html[data-theme="light"] .acad-island-navbar .island-drawer-accordion.open .island-drawer-accordion-btn {
    color: #0F172A !important;
}

.acad-island-navbar .island-drawer-accordion-btn .drawer-arrow {
    font-size: 0.72rem !important;
    transition: transform 0.25s ease !important;
    opacity: 0.7 !important;
}

.acad-island-navbar .island-drawer-accordion.open .drawer-arrow {
    transform: rotate(180deg) !important;
    opacity: 1 !important;
}

.acad-island-navbar .island-drawer-sub-menu {
    display: none !important;
    padding: 4px 18px 12px !important;
    flex-direction: column !important;
    gap: 8px !important;
}

.acad-island-navbar .island-drawer-accordion.open .island-drawer-sub-menu {
    display: flex !important;
}

.acad-island-navbar .island-drawer-sub-link {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding: 10px 14px !important;
    border-radius: 10px !important;
    color: #CBD5E1 !important;
    text-decoration: none !important;
    background: rgba(255, 255, 255, 0.04) !important;
    border: 1px solid rgba(255, 255, 255, 0.06) !important;
    font-size: 0.82rem !important;
    transition: all 0.2s ease !important;
}

html[data-theme="light"] .acad-island-navbar .island-drawer-sub-link {
    background: #F8FAFC !important;
    border-color: rgba(0, 0, 0, 0.06) !important;
    color: #334155 !important;
}

.acad-island-navbar .island-drawer-sub-link:hover {
    background: rgba(224, 99, 65, 0.15) !important;
    border-color: rgba(224, 99, 65, 0.35) !important;
    color: #FFFFFF !important;
}

.acad-island-navbar .island-drawer-sub-link .sub-badge {
    font-size: 0.72rem !important;
    font-weight: 700 !important;
    color: var(--csirt-terracotta-bright, #E06341) !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 4px !important;
}
</style>

<?php
$home_hash_prefix = is_front_page() ? '' : home_url( '/' );
?>

<!-- Dynamic Island Floating Header Navigation (Matching Reference Image 2 & Knowledge Redesign) -->
<header class="acad-island-navbar" id="dynamicIslandHome">
    <div class="island-inner">
        <!-- Brand / Identity with Official Logo -->
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="island-brand" title="Beranda Resmi ACAD-CSIRT Indonesia">
            <img src="<?php echo esc_url( $theme_assets_uri ); ?>/assets/images/acadcsirt-navbar-logo.jpg?v=20260916" alt="ACAD-CSIRT Logo" class="island-brand-img" />
        </a>

        <!-- Right Group: Nav Links + Knowledge Dropdown + Language & Theme Toggles -->
        <div class="island-right-group">
            <nav class="island-nav-menu" role="navigation">
                <a href="<?php echo esc_url( $home_hash_prefix . '#about' ); ?>" class="island-link" data-target="about"><span data-lang-id="Tentang Kami" data-lang-en="About">About</span></a>
                <a href="<?php echo esc_url( $home_hash_prefix . '#community' ); ?>" class="island-link" data-target="community"><span data-lang-id="Komunitas" data-lang-en="Community">Community</span></a>
                <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="island-link <?php echo $is_services_page ? 'active' : ''; ?>"><span data-lang-id="Layanan" data-lang-en="Services">Services</span></a>
                <a href="<?php echo esc_url( $home_hash_prefix . '#incident' ); ?>" class="island-link" data-target="incident"><span data-lang-id="Tanggap Insiden" data-lang-en="Incident Response">Incident Response</span></a>
                
                <!-- Redesigned KNOWLEDGE Dropdown (Matching Reference Wireframe: Learning & Research) -->
                <div class="island-dropdown island-knowledge-dropdown" id="islandKnowledgeDropdown">
                    <button type="button" class="island-link island-dropdown-trigger island-knowledge-trigger <?php echo $is_research_page ? 'active' : ''; ?>" id="knowledgeDropdownTrigger" aria-expanded="false" aria-haspopup="true">
                        <span data-lang-id="Knowledge" data-lang-en="Knowledge">Knowledge</span>
                        <i class="fa-solid fa-chevron-down island-trigger-arrow"></i>
                    </button>
                    
                    <div class="island-knowledge-menu" id="knowledgeMenu" role="region" aria-label="Knowledge Submenu">
                        <div class="knowledge-menu-header">
                            <span class="knowledge-menu-title"><i class="fa-solid fa-book-bookmark"></i> <span data-lang-id="Pusat Pengetahuan ACAD-CSIRT" data-lang-en="ACAD-CSIRT Knowledge Center">Knowledge Center</span></span>
                            <span class="knowledge-menu-tagline" data-lang-id="Edukasi Siber &amp; Komunitas Riset" data-lang-en="Cyber Education &amp; Research Community">Education &amp; Research</span>
                        </div>
                        <div class="knowledge-cards-grid">
                            <!-- Card 1: LEARNING -->
                            <div class="knowledge-card knowledge-card-learning" role="button" tabindex="0" onclick="window.open('https://learn.acad-csirt.org/', '_blank');" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();window.open('https://learn.acad-csirt.org/', '_blank');}">
                                <div class="knowledge-card-img-wrap">
                                    <img src="<?php echo esc_url( acadcsirt_asset_url( 'kegiatan-soc-lab.png' ) ); ?>" alt="ACAD-CSIRT Cyber Academy &amp; Learning" class="knowledge-card-img" loading="lazy" />
                                    <span class="knowledge-card-badge"><i class="fa-solid fa-graduation-cap"></i> <span data-lang-id="Akademi Siber" data-lang-en="Cyber Academy">Cyber Academy</span></span>
                                </div>
                                <div class="knowledge-card-body">
                                    <h4 class="knowledge-card-title">LEARNING</h4>
                                    <p class="knowledge-card-desc" data-lang-id="Platform edukasi, modul kurikulum, dan sertifikasi siber terapan untuk kesiapsiagaan talenta perguruan tinggi se-Indonesia." data-lang-en="Cybersecurity education, modular curriculum, and certification portal for higher education institutions.">
                                        Platform edukasi, modul kurikulum, dan sertifikasi siber terapan untuk kesiapsiagaan talenta perguruan tinggi se-Indonesia.
                                    </p>
                                    <div class="knowledge-card-action">
                                        <a href="https://learn.acad-csirt.org/" target="_blank" rel="noopener noreferrer" class="knowledge-card-btn knowledge-btn-details" onclick="event.stopPropagation();">
                                            <span data-lang-id="Details" data-lang-en="Details">Details</span>
                                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Card 2: RESEARCH -->
                            <div class="knowledge-card knowledge-card-research" role="button" tabindex="0" onclick="window.location.href='<?php echo esc_url( home_url( '/riset/' ) ); ?>';" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();window.location.href='<?php echo esc_url( home_url( '/riset/' ) ); ?>';}">
                                <div class="knowledge-card-img-wrap">
                                    <img src="<?php echo esc_url( acadcsirt_asset_url( 'kegiatan-soc-dashboard.png' ) ); ?>" alt="ACAD-CSIRT Research Community &amp; Publications" class="knowledge-card-img" loading="lazy" />
                                    <span class="knowledge-card-badge"><i class="fa-solid fa-flask-vial"></i> <span data-lang-id="Komunitas Riset" data-lang-en="Research Community">Research Community</span></span>
                                </div>
                                <div class="knowledge-card-body">
                                    <h4 class="knowledge-card-title">RESEARCH</h4>
                                    <p class="knowledge-card-desc" data-lang-id="Komunitas riset siber kolaboratif perguruan tinggi untuk analisis ancaman, telemetri CTI, forensik, dan studi pertahanan." data-lang-en="Collaborative academic cybersecurity research community for threat analysis, CTI telemetry, forensics, and defense papers.">
                                        Komunitas riset siber kolaboratif perguruan tinggi untuk analisis ancaman, telemetri CTI, forensik, dan studi pertahanan.
                                    </p>
                                    <div class="knowledge-card-action">
                                        <a href="<?php echo esc_url( home_url( '/riset/' ) ); ?>" class="knowledge-card-btn knowledge-btn-publications" onclick="event.stopPropagation();">
                                            <span data-lang-id="Publications" data-lang-en="Publications">Publications</span>
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="<?php echo esc_url( $home_hash_prefix . '#activities' ); ?>" class="island-link" data-target="activities"><span data-lang-id="Agenda &amp; Munas" data-lang-en="Events">Events</span></a>
                <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="island-link <?php echo ( $is_blog_page && ! $is_research_page ) ? 'active' : ''; ?>"><span data-lang-id="Warta" data-lang-en="News">News</span></a>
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
                <button type="button" class="island-mobile-toggle" id="homeMobileToggle" aria-label="Buka Menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Drawer Navigation -->
    <div class="island-mobile-drawer" id="homeMobileDrawer">
        <a href="<?php echo esc_url( $home_hash_prefix . '#about' ); ?>" class="island-drawer-link" data-target="about"><span data-lang-id="Tentang Kami" data-lang-en="About">About</span></a>
        <a href="<?php echo esc_url( $home_hash_prefix . '#community' ); ?>" class="island-drawer-link" data-target="community"><span data-lang-id="Komunitas" data-lang-en="Community">Community</span></a>
        <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="island-drawer-link"><span data-lang-id="Layanan" data-lang-en="Services">Services</span></a>
        <a href="<?php echo esc_url( $home_hash_prefix . '#incident' ); ?>" class="island-drawer-link" data-target="incident"><span data-lang-id="Tanggap Insiden" data-lang-en="Incident Response">Incident Response</span></a>
        
        <!-- Mobile Drawer Knowledge Accordion -->
        <div class="island-drawer-accordion" id="drawerKnowledgeAccordion">
            <button type="button" class="island-drawer-accordion-btn" id="drawerKnowledgeAccordionBtn">
                <span style="display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-book-bookmark" style="color: var(--csirt-terracotta-bright, #E06341);"></i>
                    <span data-lang-id="Knowledge" data-lang-en="Knowledge">Knowledge</span>
                </span>
                <i class="fa-solid fa-chevron-down drawer-arrow"></i>
            </button>
            <div class="island-drawer-sub-menu">
                <a href="https://learn.acad-csirt.org/" target="_blank" rel="noopener noreferrer" class="island-drawer-sub-link">
                    <span style="display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-graduation-cap" style="color: var(--csirt-terracotta-bright, #E06341);"></i>
                        <span>LEARNING (Portal Belajar)</span>
                    </span>
                    <span class="sub-badge">Details <i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                </a>
                <a href="<?php echo esc_url( home_url( '/riset/' ) ); ?>" class="island-drawer-sub-link">
                    <span style="display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-flask-vial" style="color: var(--csirt-terracotta-bright, #E06341);"></i>
                        <span>RESEARCH (Publikasi Riset)</span>
                    </span>
                    <span class="sub-badge">Publications <i class="fa-solid fa-arrow-right"></i></span>
                </a>
            </div>
        </div>

        <a href="<?php echo esc_url( $home_hash_prefix . '#activities' ); ?>" class="island-drawer-link" data-target="activities"><span data-lang-id="Agenda &amp; Munas" data-lang-en="Events">Events</span></a>
        <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="island-drawer-link <?php echo ( $is_blog_page && ! $is_research_page ) ? 'active' : ''; ?>"><span data-lang-id="Warta" data-lang-en="News">News</span></a>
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

<script id="islandKnowledgeDropdownScript">
(function() {
    function initKnowledgeDropdown() {
        var dropdown = document.getElementById('islandKnowledgeDropdown');
        var trigger = document.getElementById('knowledgeDropdownTrigger');
        var drawerAccordion = document.getElementById('drawerKnowledgeAccordion');
        var drawerBtn = document.getElementById('drawerKnowledgeAccordionBtn');

        if (trigger && dropdown) {
            trigger.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                var isOpen = dropdown.classList.toggle('open');
                trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            document.addEventListener('click', function(e) {
                if (!dropdown.contains(e.target)) {
                    dropdown.classList.remove('open');
                    trigger.setAttribute('aria-expanded', 'false');
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && dropdown.classList.contains('open')) {
                    dropdown.classList.remove('open');
                    trigger.setAttribute('aria-expanded', 'false');
                    trigger.focus();
                }
            });
        }

        if (drawerBtn && drawerAccordion) {
            drawerBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                drawerAccordion.classList.toggle('open');
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initKnowledgeDropdown);
    } else {
        initKnowledgeDropdown();
    }
})();
</script>
