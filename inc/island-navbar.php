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
                <a href="<?php echo esc_url( $home_hash_prefix . '#services' ); ?>" class="island-link <?php echo $is_services_page ? 'active' : ''; ?>" data-target="services"><span data-lang-id="Layanan" data-lang-en="Services">Services</span></a>
                <a href="<?php echo esc_url( $home_hash_prefix . '#incident' ); ?>" class="island-link" data-target="incident"><span data-lang-id="Tanggap Insiden" data-lang-en="Incident Response">Incident Response</span></a>
                
                <a href="<?php echo esc_url( $home_hash_prefix . '#knowledge' ); ?>" class="island-link <?php echo $is_knowledge_page ? 'active' : ''; ?>" data-target="knowledge"><span data-lang-id="Knowledge" data-lang-en="Knowledge">Knowledge</span></a>

                <a href="<?php echo esc_url( $home_hash_prefix . '#activities' ); ?>" class="island-link" data-target="activities"><span data-lang-id="Agenda &amp; Munas" data-lang-en="Events">Events</span></a>
                <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="island-link <?php echo ( $is_blog_page && ! $is_knowledge_page ) ? 'active' : ''; ?>"><span data-lang-id="Warta" data-lang-en="News">News</span></a>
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
        <a href="<?php echo esc_url( $home_hash_prefix . '#services' ); ?>" class="island-drawer-link" data-target="services"><span data-lang-id="Layanan" data-lang-en="Services">Services</span></a>
        <a href="<?php echo esc_url( $home_hash_prefix . '#incident' ); ?>" class="island-drawer-link" data-target="incident"><span data-lang-id="Tanggap Insiden" data-lang-en="Incident Response">Incident Response</span></a>
        
        <a href="<?php echo esc_url( $home_hash_prefix . '#knowledge' ); ?>" class="island-drawer-link <?php echo $is_knowledge_page ? 'active' : ''; ?>" data-target="knowledge"><span data-lang-id="Knowledge" data-lang-en="Knowledge">Knowledge</span></a>

        <a href="<?php echo esc_url( $home_hash_prefix . '#activities' ); ?>" class="island-drawer-link" data-target="activities"><span data-lang-id="Agenda &amp; Munas" data-lang-en="Events">Events</span></a>
        <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="island-drawer-link <?php echo ( $is_blog_page && ! $is_knowledge_page ) ? 'active' : ''; ?>"><span data-lang-id="Warta" data-lang-en="News">News</span></a>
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
