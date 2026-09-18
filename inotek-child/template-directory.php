<?php
/**
 * Template Name: ACAD-CSIRT Campus Directory
 * Template Post Type: page
 *
 * Direktori Jejaring CSIRT Perguruan Tinggi Indonesia
 * ACAD CSIRT - Academic Computer Security Incident Response Team Indonesia
 *
 * @package Inotek
 */

// Suppress legacy Header Footer Elementor templates
add_filter( 'enable_hfe_render_header', '__return_false', 999 );
add_filter( 'hfe_header_enabled', '__return_false', 999 );
get_header();

// Enqueue styles and scripts
$theme_assets_uri = get_stylesheet_directory_uri();
$asset_ver = '3.1.' . time();
wp_enqueue_style( 'acadcsirt-home-css', $theme_assets_uri . '/assets/css/acadcsirt-home.css', array(), $asset_ver );
?>

<!-- Early Theme Detection Script (Zero-Flicker & Instant Switcher) -->
<script>
(function() {
    try {
        var urlParams = new URLSearchParams(window.location.search);
        var paramTheme = urlParams.get('theme');
        var savedTheme = paramTheme || localStorage.getItem('acad_theme');
        if (savedTheme === 'light' || savedTheme === 'dark') {
            document.documentElement.setAttribute('data-theme', savedTheme);
            if (paramTheme) localStorage.setItem('acad_theme', paramTheme);
        } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) {
            document.documentElement.setAttribute('data-theme', 'light');
        } else {
            document.documentElement.setAttribute('data-theme', 'dark');
        }
    } catch(e) {}

    window.__toggleAcadTheme = function(e) {
        if (e && e.preventDefault) e.preventDefault();
        var now = Date.now();
        if (window.__lastThemeToggle && (now - window.__lastThemeToggle < 250)) {
            return;
        }
        window.__lastThemeToggle = now;
        var current = document.documentElement.getAttribute('data-theme') || 'dark';
        var next = current === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', next);
        try {
            localStorage.setItem('acad_theme', next);
        } catch(err) {}
        var toggles = document.querySelectorAll('.island-theme-toggle');
        toggles.forEach(function(btn) {
            btn.style.transform = 'scale(0.85)';
            setTimeout(function() {
                btn.style.transform = '';
            }, 150);
        });
    };
})();
</script>

<style id="acad-directory-styles">
/* =========================================================
   ACAD Island Floating Navbar – Identical to template-history
   ========================================================= */
.acad-island-navbar {
    position: fixed !important;
    top: 16px !important;
    left: 50% !important;
    transform: translateX(-50%) !important;
    z-index: 9999999 !important;
    width: calc(100% - 40px) !important;
    max-width: 1140px !important;
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto !important;
    display: block !important;
    margin: 0 auto !important;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
}

@media (min-width: 1440px) {
    .acad-island-navbar { max-width: 1140px !important; }
}

.acad-island-navbar .island-inner {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    width: 100% !important;
    background: #000000 !important;
    border: 1px solid rgba(255, 255, 255, 0.16) !important;
    border-radius: 9999px !important;
    padding: 6px 20px 6px 20px !important;
    box-shadow: none !important;
    backdrop-filter: blur(16px) !important;
    -webkit-backdrop-filter: blur(16px) !important;
}

.acad-island-navbar.island-compact .island-inner {
    background: #000000 !important;
    border-color: rgba(255, 255, 255, 0.24) !important;
    padding: 5px 18px 5px 18px !important;
}

.acad-island-navbar .island-right-group {
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
}

.acad-island-navbar .island-brand {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    text-decoration: none !important;
    flex-shrink: 0 !important;
}

.acad-island-navbar .island-logo-circle {
    width: 36px !important;
    height: 36px !important;
    border-radius: 50% !important;
    background: #FFFFFF !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    color: #B85035 !important;
    font-size: 1.05rem !important;
    flex-shrink: 0 !important;
    box-shadow: none !important;
    transition: transform 0.2s ease !important;
}

.acad-island-navbar .island-brand:hover .island-logo-circle {
    transform: scale(1.06) !important;
}

.acad-island-navbar .island-logo-text {
    font-family: 'Outfit', sans-serif !important;
    font-size: 1.15rem !important;
    font-weight: 800 !important;
    letter-spacing: -0.01em !important;
    display: flex !important;
    align-items: center !important;
    line-height: 1 !important;
}

.acad-island-navbar .logo-acad {
    color: #FFFFFF !important;
    text-shadow: none !important;
    transition: color 0.2s ease !important;
}

.acad-island-navbar .logo-csirt {
    color: #E06341 !important;
    text-shadow: none !important;
    margin-left: 5px !important;
    transition: color 0.2s ease !important;
}

.acad-island-navbar .island-nav-menu {
    display: flex !important;
    align-items: center !important;
    gap: 2px !important;
}

.acad-island-navbar .island-link {
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.86rem !important;
    font-weight: 600 !important;
    color: #94A3B8 !important;
    text-decoration: none !important;
    padding: 7px 13px !important;
    border-radius: 9999px !important;
    display: inline-flex !important;
    align-items: center !important;
    white-space: nowrap !important;
    border: 1px solid transparent !important;
    text-shadow: none !important;
    box-shadow: none !important;
    transition: all 0.2s ease !important;
}

.acad-island-navbar .island-link:hover {
    color: #FFFFFF !important;
    background: rgba(255, 255, 255, 0.08) !important;
}

.acad-island-navbar .island-link.active {
    color: #FFFFFF !important;
    background: rgba(255, 255, 255, 0.14) !important;
    border-color: rgba(255, 255, 255, 0.16) !important;
    box-shadow: none !important;
}

.acad-island-navbar .island-cta-wrap {
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
}

/* Language Tab */
.island-lang-tab {
    display: flex !important;
    align-items: center !important;
    gap: 2px !important;
    background: rgba(255,255,255,0.06) !important;
    border: 1px solid rgba(255,255,255,0.12) !important;
    border-radius: 9999px !important;
    padding: 3px !important;
}
.lang-tab-btn {
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.72rem !important;
    font-weight: 700 !important;
    padding: 3px 9px !important;
    border-radius: 9999px !important;
    border: none !important;
    background: transparent !important;
    color: #94A3B8 !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
}
.lang-tab-btn.active {
    background: #E06341 !important;
    color: #FFFFFF !important;
}

.acad-island-navbar .island-theme-toggle {
    width: 36px !important;
    height: 36px !important;
    border-radius: 50% !important;
    border: 1px solid rgba(255, 255, 255, 0.18) !important;
    background: rgba(255, 255, 255, 0.08) !important;
    color: #FDE047 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    font-size: 0.90rem !important;
    flex-shrink: 0 !important;
    box-shadow: none !important;
    transition: all 0.2s ease !important;
}

.acad-island-navbar .island-theme-toggle:hover {
    background: rgba(255, 255, 255, 0.16) !important;
    transform: rotate(15deg) !important;
}

.acad-island-navbar .island-theme-toggle .icon-moon { display: none !important; }
.acad-island-navbar .island-theme-toggle .icon-sun  { display: inline-block !important; }

.acad-island-navbar .island-mobile-toggle {
    display: none !important;
    background: transparent !important;
    border: none !important;
    color: #FFFFFF !important;
    font-size: 1.1rem !important;
    cursor: pointer !important;
    padding: 6px 10px !important;
}

.acad-island-navbar .island-mobile-drawer {
    display: none !important;
    position: absolute !important;
    top: calc(100% + 12px) !important;
    left: 0 !important;
    right: 0 !important;
    background: #000000 !important;
    border: 1px solid rgba(255, 255, 255, 0.16) !important;
    border-radius: 20px !important;
    padding: 12px !important;
    flex-direction: column !important;
    gap: 4px !important;
}

.acad-island-navbar .island-mobile-drawer.active { display: flex !important; }

.acad-island-navbar .island-mobile-drawer .island-drawer-link {
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.88rem !important;
    font-weight: 600 !important;
    color: #CBD5E1 !important;
    padding: 10px 14px !important;
    border-radius: 12px !important;
    text-decoration: none !important;
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
}

.island-drawer-divider {
    border: none !important;
    border-top: 1px solid rgba(255,255,255,0.1) !important;
    margin: 4px 0 !important;
}

@media (max-width: 1080px) {
    .acad-island-navbar .island-nav-menu { display: none !important; }
    .acad-island-navbar .island-mobile-toggle { display: inline-flex !important; }
}

/* Light Mode Navbar */
html[data-theme="light"] .acad-island-navbar .island-inner {
    background: #FFFFFF !important;
    border: 1px solid rgba(15, 23, 42, 0.12) !important;
}
html[data-theme="light"] .acad-island-navbar .island-logo-circle {
    background: #0F172A !important;
    color: #FFFFFF !important;
}
html[data-theme="light"] .acad-island-navbar .logo-acad  { color: #0F172A !important; }
html[data-theme="light"] .acad-island-navbar .logo-csirt { color: #B85035 !important; }
html[data-theme="light"] .acad-island-navbar .island-link { color: #475569 !important; }
html[data-theme="light"] .acad-island-navbar .island-link:hover {
    color: #0F172A !important;
    background: rgba(15, 23, 42, 0.05) !important;
}
html[data-theme="light"] .acad-island-navbar .island-link.active {
    color: #0F172A !important;
    background: rgba(15, 23, 42, 0.08) !important;
    border-color: rgba(15, 23, 42, 0.12) !important;
}
html[data-theme="light"] .island-lang-tab {
    background: rgba(15,23,42,0.06) !important;
    border-color: rgba(15,23,42,0.12) !important;
}
html[data-theme="light"] .lang-tab-btn { color: #64748B !important; }
html[data-theme="light"] .lang-tab-btn.active {
    background: #E06341 !important;
    color: #FFFFFF !important;
}
html[data-theme="light"] .acad-island-navbar .island-theme-toggle {
    border-color: rgba(15, 23, 42, 0.14) !important;
    background: rgba(15, 23, 42, 0.05) !important;
    color: #0F172A !important;
}
html[data-theme="light"] .acad-island-navbar .island-theme-toggle .icon-sun { display: none !important; }
html[data-theme="light"] .acad-island-navbar .island-theme-toggle .icon-moon { display: inline-block !important; }
html[data-theme="light"] .acad-island-navbar .island-mobile-toggle { color: #0F172A !important; }
html[data-theme="light"] .acad-island-navbar .island-mobile-drawer {
    background: #FFFFFF !important;
    border-color: rgba(15, 23, 42, 0.12) !important;
}
html[data-theme="light"] .acad-island-navbar .island-mobile-drawer .island-drawer-link { color: #1E293B !important; }

/* =========================================================
   Page-Specific Styling for Campus Directory Page
   ========================================================= */
.directory-page-wrapper {
    background: var(--bg-dark, #070B14);
    color: var(--text-main, #E2E8F0);
    min-height: 100vh;
    padding-top: 90px; /* same navbar clearance as homepage */
}

html[data-theme="light"] .directory-page-wrapper {
    background: #F8FAFC;
    color: #1E293B;
}

/* Match homepage container exactly (same as .acad-home-wrapper .container) */
.directory-page-wrapper .container {
    width: 100% !important;
    max-width: 1140px !important;
    margin-left: auto !important;
    margin-right: auto !important;
    padding-left: 20px !important;
    padding-right: 20px !important;
    box-sizing: border-box;
}
@media (min-width: 1440px) {
    .directory-page-wrapper .container {
        max-width: 1140px !important;
    }
}

.dir-hero-header {
    padding: 36px 0 24px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    background: radial-gradient(circle at 50% 0%, rgba(224, 99, 65, 0.12) 0%, transparent 70%);
}

html[data-theme="light"] .dir-hero-header {
    border-bottom-color: rgba(0, 0, 0, 0.06);
    background: radial-gradient(circle at 50% 0%, rgba(224, 99, 65, 0.08) 0%, transparent 70%);
}

.dir-breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.85rem;
    color: #94A3B8;
    margin-bottom: 14px;
}

.dir-breadcrumb a {
    color: #94A3B8;
    text-decoration: none;
    transition: color 0.2s ease;
}

.dir-breadcrumb a:hover {
    color: var(--csirt-orange, #E06341);
}

.dir-page-title-wrap h1 {
    font-family: 'Outfit', sans-serif;
    font-size: 2.2rem;
    font-weight: 800;
    line-height: 1.25;
    color: #FFFFFF;
    margin-bottom: 10px;
}

html[data-theme="light"] .dir-page-title-wrap h1 {
    color: #0F172A;
}

.dir-page-title-wrap p {
    font-size: 1.05rem;
    color: #94A3B8;
    max-width: 820px;
    line-height: 1.6;
    margin-bottom: 20px;
}

html[data-theme="light"] .dir-page-title-wrap p {
    color: #64748B;
}

.dir-stats-summary-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 10px;
}

.dir-stat-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    border-radius: 9999px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    font-size: 0.82rem;
    font-weight: 600;
    color: #CBD5E1;
}

html[data-theme="light"] .dir-stat-badge {
    background: #FFFFFF;
    border-color: #E2E8F0;
    color: #334155;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

.dir-stat-badge i { color: var(--csirt-orange, #E06341); }
.dir-stat-badge strong { color: #FFFFFF; }
html[data-theme="light"] .dir-stat-badge strong { color: #0F172A; }

.dir-main-content-section {
    padding: 30px 0 60px;
}

/* Ensure directory section header has clean spacing on standalone page */
.directory-page-wrapper .directory-section-header {
    margin-top: 0;
    margin-bottom: 24px;
    border-top: none;
    padding-top: 0;
}
</style>

<div class="directory-page-wrapper">
    <!-- ==========================================================================
         Floating Island Navbar
         ========================================================================== -->
    <header class="acad-island-navbar" id="acadNavbar" role="banner">
        <div class="island-inner">
            <!-- Brand / Identity with Logo Image (same as homepage) -->
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="island-brand" title="Beranda Resmi ACAD-CSIRT Indonesia">
                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/acadcsirt-navbar-logo.jpg?v=20260916" alt="ACAD-CSIRT Logo" class="island-brand-img" />
            </a>

            <!-- Right Group: Nav Links + Language + Theme Toggle -->
            <div class="island-right-group">
                <nav class="island-nav-menu" role="navigation">
                    <a href="<?php echo esc_url( home_url( '/#about' ) ); ?>" class="island-link">About</a>
                    <a href="<?php echo esc_url( home_url( '/direktori-kampus/' ) ); ?>" class="island-link active">Community</a>
                    <a href="<?php echo esc_url( home_url( '/#capability' ) ); ?>" class="island-link">Capability</a>
                    <a href="<?php echo esc_url( home_url( '/#incident' ) ); ?>" class="island-link">Incident Response</a>
                    <a href="<?php echo esc_url( home_url( '/#research' ) ); ?>" class="island-link">Research</a>
                    <a href="<?php echo esc_url( home_url( '/#activities' ) ); ?>" class="island-link">Events</a>
                    <a href="<?php echo esc_url( home_url( '/#knowledge' ) ); ?>" class="island-link">Knowledge</a>
                </nav>

                <div class="island-cta-wrap">
                    <!-- Language Switcher Tab [ ID | EN ] -->
                    <div class="island-lang-tab" id="acadLangTabDir" role="group" aria-label="Ganti Bahasa / Switch Language">
                        <button type="button" class="lang-tab-btn active" data-lang="id" onclick="window.__setAcadLanguage('id')" aria-label="Bahasa Indonesia">ID</button>
                        <button type="button" class="lang-tab-btn" data-lang="en" onclick="window.__setAcadLanguage('en')" aria-label="English">EN</button>
                    </div>

                    <button type="button" class="island-theme-toggle" id="acadThemeToggleDir" onclick="__toggleAcadTheme()" aria-label="Ganti Tema (Dark/Light)" title="Ganti Mode Tampilan (Dark/Light)">
                        <i class="fa-solid fa-sun icon-sun"></i>
                        <i class="fa-solid fa-moon icon-moon"></i>
                    </button>

                    <button type="button" class="island-mobile-toggle" id="dirMobileToggle" aria-label="Buka Menu" onclick="document.getElementById('dirMobileDrawer').classList.toggle('open')">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer Navigation -->
        <div class="island-mobile-drawer" id="dirMobileDrawer">
            <a href="<?php echo esc_url( home_url( '/#about' ) ); ?>" class="island-drawer-link">About</a>
            <a href="<?php echo esc_url( home_url( '/direktori-kampus/' ) ); ?>" class="island-drawer-link">Community</a>
            <a href="<?php echo esc_url( home_url( '/#capability' ) ); ?>" class="island-drawer-link">Capability</a>
            <a href="<?php echo esc_url( home_url( '/#incident' ) ); ?>" class="island-drawer-link">Incident Response</a>
            <a href="<?php echo esc_url( home_url( '/#research' ) ); ?>" class="island-drawer-link">Research</a>
            <a href="<?php echo esc_url( home_url( '/#activities' ) ); ?>" class="island-drawer-link">Events</a>
            <a href="<?php echo esc_url( home_url( '/#knowledge' ) ); ?>" class="island-drawer-link">Knowledge</a>
            <hr class="island-drawer-divider">
            <div style="padding: 10px 18px; display: flex; align-items: center; justify-content: space-between;">
                <span style="font-family: 'Outfit', sans-serif; font-size: 0.88rem; font-weight: 700; color: #CBD5E1;">Bahasa / Language:</span>
                <div class="island-lang-tab" role="group" aria-label="Ganti Bahasa / Switch Language">
                    <button type="button" class="lang-tab-btn active" data-lang="id" onclick="window.__setAcadLanguage('id')">ID</button>
                    <button type="button" class="lang-tab-btn" data-lang="en" onclick="window.__setAcadLanguage('en')">EN</button>
                </div>
            </div>
            <div style="padding: 10px 18px; display: flex; align-items: center; justify-content: space-between;">
                <span style="font-family: 'Outfit', sans-serif; font-size: 0.88rem; font-weight: 700; color: #CBD5E1;">Mode Tampilan:</span>
                <button type="button" class="island-theme-toggle" onclick="__toggleAcadTheme()" aria-label="Ganti Tema">
                    <i class="fa-solid fa-sun icon-sun"></i>
                    <i class="fa-solid fa-moon icon-moon"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- ==========================================================================
         Hero Header Section of Directory
         ========================================================================== -->
    <section class="dir-hero-header">
        <div class="container">
            <div class="dir-breadcrumb">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><i class="fa-solid fa-house"></i> Beranda</a>
                <i class="fa-solid fa-chevron-right" style="font-size: 0.7rem;"></i>
                <a href="<?php echo esc_url( home_url( '/#community' ) ); ?>">Community</a>
                <i class="fa-solid fa-chevron-right" style="font-size: 0.7rem;"></i>
                <span style="color: var(--csirt-orange, #E06341); font-weight: 600;">Direktori Kampus</span>
            </div>

            <div class="dir-page-title-wrap">
                <div class="dir-kicker-badge" style="display: inline-flex; align-items: center; gap: 8px; font-size: 0.78rem; font-weight: 800; letter-spacing: 0.06em; text-transform: uppercase; color: #FF7A50; background: rgba(224, 99, 65, 0.15); border: 1px solid rgba(224, 99, 65, 0.3); padding: 4px 12px; border-radius: 9999px; margin-bottom: 12px;">
                    <i class="fa-solid fa-shield-halved"></i> DIREKTORI RESMI TTIS PERGURUAN TINGGI
                </div>
                <h1>Direktori Jejaring CSIRT Perguruan Tinggi Indonesia</h1>
                <p>
                    Data profil resmi universitas anggota, asal provinsi, unit CSIRT, status registrasi Surat Tanda Registrasi (STR) BSSN, dan spektrum layanan keamanan informasi sivitas akademika se-Indonesia.
                </p>

                <div class="dir-stats-summary-bar">
                    <div class="dir-stat-badge">
                        <i class="fa-solid fa-graduation-cap"></i>
                        <span>Total Anggota: <strong>40+ Kampus</strong></span>
                    </div>
                    <div class="dir-stat-badge">
                        <i class="fa-solid fa-certificate"></i>
                        <span>Sertifikasi BSSN: <strong>20+ CSIRT STR</strong></span>
                    </div>
                    <div class="dir-stat-badge">
                        <i class="fa-solid fa-map-location-dot"></i>
                        <span>Cakupan: <strong>38 Provinsi</strong></span>
                    </div>
                    <div class="dir-stat-badge">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>Koordinasi: <strong>Pusopskamsinas BSSN</strong></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Main Content: Filter Suite, Cards Grid & Table View
         ========================================================================== -->
    <main class="dir-main-content-section">
        <div class="container">
            <!-- Directory Section Header & Ultra-Compact Executive Filter Suite -->
            <div class="directory-section-header" id="campusDirectoryGrid">
                <!-- Ultra-Compact 2-Row Executive Filter Suite -->
                <div class="dir-filter-suite" id="dirFilterSuite">
                    <!-- Row 1: Search + Status + Type + View Switcher -->
                    <div class="dir-search-row">
                        <div class="dir-search-box-wrap">
                            <i class="fa-solid fa-magnifying-glass dir-search-icon"></i>
                            <input type="text" id="dirLiveSearchInput" class="dir-search-input" oninput="filterDirectory()" placeholder="Cari universitas, unit CSIRT, provinsi..." autocomplete="off">
                            <button type="button" id="dirSearchClearBtn" class="dir-search-clear" onclick="clearDirectorySearch()" title="Hapus pencarian" style="display: none;">
                                <i class="fa-solid fa-circle-xmark"></i>
                            </button>
                        </div>

                        <div class="dir-quick-filters">
                            <div class="dir-select-wrap">
                                <label for="dirStatusSelect" class="dir-select-label"><i class="fa-solid fa-certificate"></i> Status:</label>
                                <select id="dirStatusSelect" class="dir-select-pill" onchange="filterDirectory()">
                                    <option value="all">Semua Status</option>
                                    <option value="active">Aktif (STR BSSN)</option>
                                    <option value="dev">Tahap Pembentukan</option>
                                </select>
                            </div>
                            <div class="dir-select-wrap">
                                <label for="dirTypeSelect" class="dir-select-label"><i class="fa-solid fa-building-columns"></i> Tipe:</label>
                                <select id="dirTypeSelect" class="dir-select-pill" onchange="filterDirectory()">
                                    <option value="all">Semua Tipe</option>
                                    <option value="ptn">PTN (Negeri)</option>
                                    <option value="pts">PTS (Swasta)</option>
                                    <option value="nasional">Nasional</option>
                                </select>
                            </div>
                        </div>

                        <div class="dir-view-toggle">
                            <button type="button" class="dir-toggle-btn active" id="btnViewCards" onclick="switchDirectoryView('cards')" title="Tampilan Kartu">
                                <i class="fa-solid fa-grip"></i> <span>Kartu</span>
                            </button>
                            <button type="button" class="dir-toggle-btn" id="btnViewTable" onclick="switchDirectoryView('table')" title="Tampilan Tabel Direktori">
                                <i class="fa-solid fa-table-list"></i> <span>Tabel</span>
                            </button>
                        </div>
                    </div>

                    <!-- Row 2: Region Pills + Result Summary Info & Reset Button in ONE Line -->
                    <div class="dir-region-pills-row">
                        <div class="dir-region-left-group">
                            <span class="dir-region-label"><i class="fa-solid fa-map-location-dot"></i> Wilayah:</span>
                            <div class="dir-region-pills-scroll" id="dirRegionPills">
                                <button type="button" class="dir-pill-btn active" data-region="all" onclick="activateRegion('all')">
                                    <i class="fa-solid fa-globe"></i> Semua <span class="pill-count">9</span>
                                </button>
                                <button type="button" class="dir-pill-btn" data-region="jawa" onclick="activateRegion('jawa')">
                                    <i class="fa-solid fa-mountain-city"></i> Jawa <span class="pill-count">4</span>
                                </button>
                                <button type="button" class="dir-pill-btn" data-region="sumatera" onclick="activateRegion('sumatera')">
                                    <i class="fa-solid fa-tree"></i> Sumatera <span class="pill-count">1</span>
                                </button>
                                <button type="button" class="dir-pill-btn" data-region="kalimantan" onclick="activateRegion('kalimantan')">
                                    <i class="fa-solid fa-compass"></i> Kalimantan <span class="pill-count">1</span>
                                </button>
                                <button type="button" class="dir-pill-btn" data-region="sulawesi" onclick="activateRegion('sulawesi')">
                                    <i class="fa-solid fa-water"></i> Sulawesi <span class="pill-count">1</span>
                                </button>
                                <button type="button" class="dir-pill-btn" data-region="bali-nusra" onclick="activateRegion('bali-nusra')">
                                    <i class="fa-solid fa-sun"></i> Bali-Nusra <span class="pill-count">1</span>
                                </button>
                                <button type="button" class="dir-pill-btn" data-region="nasional" onclick="activateRegion('nasional')">
                                    <i class="fa-solid fa-shield-halved"></i> Nasional <span class="pill-count">1</span>
                                </button>
                            </div>
                        </div>

                        <div class="dir-results-summary-row">
                            <div class="dir-result-counter">
                                <i class="fa-solid fa-circle-check" style="color: #10B981;"></i> <strong id="dirFilteredCount">9</strong> CSIRT
                            </div>
                            <button type="button" id="dirResetFiltersBtn" class="dir-reset-btn" onclick="resetDirectoryFilters()" style="display: none;">
                                <i class="fa-solid fa-rotate-left"></i> Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card View: 5 Structured Points (University | Province | CSIRT | Status | Services) -->
            <div class="network-campus-grid" id="campusCardsContainer">
                <!-- UGM (Jawa) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('ugm')" data-campus-id="ugm" data-type="ptn" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UGM-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-ugm.png?v=20260916" alt="Logo Universitas Gadjah Mada" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">Universitas Gadjah Mada (UGM)</h4>
                        
                        <!-- 5 Structured Points -->
                        <div class="campus-points-box">
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-building-columns"></i> University:</span>
                                <span class="cp-val">Universitas Gadjah Mada</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-location-dot"></i> Province:</span>
                                <span class="cp-val">D.I. Yogyakarta</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-shield-halved"></i> CSIRT:</span>
                                <span class="cp-val cp-highlight">UGM-CSIRT</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val cp-status-active">Aktif • STR BSSN No. 040/2023</span>
                            </div>
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Services:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span>
                                    <span class="cp-svc-tag">SOC Ops</span>
                                    <span class="cp-svc-tag">Riset Siber</span>
                                    <span class="cp-svc-tag">Edukasi</span>
                                </div>
                            </div>
                        </div>

                        <p class="campus-desc">PTN pertama di Indonesia yang meraih Surat Tanda Registrasi (STR) CSIRT resmi dari BSSN di bawah kepemimpinan Dit. DSSDI UGM.</p>
                    </div>
                    <div class="campus-footer">
                        <button type="button" class="acad-link-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('ugm')" data-campus-id="ugm">Lihat Profil CSIRT <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>

                <!-- UK Maranatha (Jawa) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('maranatha')" data-campus-id="maranatha" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi Maranatha-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-maranatha.png?v=20260916" alt="Logo Universitas Kristen Maranatha" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">Universitas Kristen Maranatha</h4>
                        
                        <div class="campus-points-box">
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-building-columns"></i> University:</span>
                                <span class="cp-val">Universitas Kristen Maranatha</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-location-dot"></i> Province:</span>
                                <span class="cp-val">Jawa Barat</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-shield-halved"></i> CSIRT:</span>
                                <span class="cp-val cp-highlight">Maranatha-CSIRT</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val cp-status-active">Aktif • STR BSSN No. 054/2023</span>
                            </div>
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Services:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span>
                                    <span class="cp-svc-tag">SOC Ops</span>
                                    <span class="cp-svc-tag">Edukasi</span>
                                </div>
                            </div>
                        </div>

                        <p class="campus-desc">Tuan rumah Munas II ACAD-CSIRT (2022) dan ACAD-CSIRT Summit 2025. Terdaftar resmi di BSSN melalui Fakultas Teknologi Informasi.</p>
                    </div>
                    <div class="campus-footer">
                        <button type="button" class="acad-link-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('maranatha')" data-campus-id="maranatha">Lihat Profil CSIRT <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>

                <!-- UMY (Jawa) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('umy')" data-campus-id="umy" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UMY-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-umy.png?v=20260916" alt="Logo Univ. Muhammadiyah Yogyakarta" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">Univ. Muhammadiyah Yogyakarta</h4>
                        
                        <div class="campus-points-box">
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-building-columns"></i> University:</span>
                                <span class="cp-val">Univ. Muhammadiyah Yogyakarta</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-location-dot"></i> Province:</span>
                                <span class="cp-val">D.I. Yogyakarta</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-shield-halved"></i> CSIRT:</span>
                                <span class="cp-val cp-highlight">UMY-CSIRT</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val cp-status-active">Aktif • STR BSSN No. 004/2026</span>
                            </div>
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Services:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span>
                                    <span class="cp-svc-tag">SOC Ops</span>
                                    <span class="cp-svc-tag">Edukasi</span>
                                </div>
                            </div>
                        </div>

                        <p class="campus-desc">Institusi Muhammadiyah/Aisyiyah ke-3 yang tersertifikasi CSIRT oleh BSSN. Dipimpin Dr. Nur Hayati dengan kesiapsiagaan mitigasi insiden terpadu.</p>
                    </div>
                    <div class="campus-footer">
                        <button type="button" class="acad-link-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('umy')" data-campus-id="umy">Lihat Profil CSIRT <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>

                <!-- Unram (Bali-Nusra) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('unram')" data-campus-id="unram" data-type="ptn" data-region="bali-nusra" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UNRAM-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-unram.png?v=20260916" alt="Logo Universitas Mataram" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">Universitas Mataram (Unram)</h4>
                        
                        <div class="campus-points-box">
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-building-columns"></i> University:</span>
                                <span class="cp-val">Universitas Mataram</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-location-dot"></i> Province:</span>
                                <span class="cp-val">Nusa Tenggara Barat</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-shield-halved"></i> CSIRT:</span>
                                <span class="cp-val cp-highlight">UNRAM-CSIRT</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val cp-status-active">Aktif • STR BSSN No. 021/2026</span>
                            </div>
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Services:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span>
                                    <span class="cp-svc-tag">SOC Ops</span>
                                    <span class="cp-svc-tag">Edukasi</span>
                                </div>
                            </div>
                        </div>

                        <p class="campus-desc">Node strategis wilayah Nusa Tenggara Barat yang telah berstatus STR BSSN untuk memperkuat pertahanan siber kawasan Indonesia Tengah.</p>
                    </div>
                    <div class="campus-footer">
                        <button type="button" class="acad-link-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('unram')" data-campus-id="unram">Lihat Profil CSIRT <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>

                <!-- UNAND (Sumatera) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('unand')" data-campus-id="unand" data-type="ptn" data-region="sumatera" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UNAND-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <div class="univ-placeholder-badge" style="background:#0F172A; color:#EB5E28; font-weight:800; width:44px; height:44px; border-radius:10px; display:flex; align-items:center; justify-content:center; border:1px solid rgba(235,94,40,0.35);">UA</div>
                            </div>
                            <span class="campus-status-pill status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">Universitas Andalas (UNAND)</h4>
                        
                        <div class="campus-points-box">
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-building-columns"></i> University:</span>
                                <span class="cp-val">Universitas Andalas</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-location-dot"></i> Province:</span>
                                <span class="cp-val">Sumatera Barat</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-shield-halved"></i> CSIRT:</span>
                                <span class="cp-val cp-highlight">UNAND-CSIRT</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val cp-status-active">Aktif • STR BSSN No. 035/2024</span>
                            </div>
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Services:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span>
                                    <span class="cp-svc-tag">SOC Ops</span>
                                    <span class="cp-svc-tag">Riset</span>
                                </div>
                            </div>
                        </div>

                        <p class="campus-desc">Tim tanggap insiden siber perguruan tinggi perintis di pulau Sumatera dengan pembinaan berkelanjutan dari BSSN dan ACAD-CSIRT.</p>
                    </div>
                    <div class="campus-footer">
                        <button type="button" class="acad-link-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('unand')" data-campus-id="unand">Lihat Profil CSIRT <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>

                <!-- ITK (Kalimantan) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('itk')" data-campus-id="itk" data-type="ptn" data-region="kalimantan" data-status="dev" role="button" tabindex="0" title="Klik untuk melihat profil persiapan ITK-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <div class="univ-placeholder-badge" style="background:#0F172A; color:#0D9488; font-weight:800; width:44px; height:44px; border-radius:10px; display:flex; align-items:center; justify-content:center; border:1px solid rgba(13,148,136,0.35);">ITK</div>
                            </div>
                            <span class="campus-status-pill status-dev"><i class="fa-solid fa-clock"></i> Tahap Pembentukan</span>
                        </div>
                        <h4 class="campus-name">Institut Teknologi Kalimantan (ITK)</h4>
                        
                        <div class="campus-points-box">
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-building-columns"></i> University:</span>
                                <span class="cp-val">Institut Teknologi Kalimantan</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-location-dot"></i> Province:</span>
                                <span class="cp-val">Kalimantan Timur</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-shield-halved"></i> CSIRT:</span>
                                <span class="cp-val cp-highlight">ITK-CSIRT</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val cp-status-dev">Proses Registrasi TTIS BSSN</span>
                            </div>
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Services:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span>
                                    <span class="cp-svc-tag">Riset Siber</span>
                                </div>
                            </div>
                        </div>

                        <p class="campus-desc">Node strategis di Kalimantan Timur dalam pendampingan pembentukan TTIS oleh ACAD-CSIRT dan BSSN menyongsong kesiapan siber IKN.</p>
                    </div>
                    <div class="campus-footer">
                        <button type="button" class="acad-link-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('itk')" data-campus-id="itk">Lihat Profil CSIRT <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>

                <!-- UNHAS (Sulawesi) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('unhas')" data-campus-id="unhas" data-type="ptn" data-region="sulawesi" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UNHAS-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <div class="univ-placeholder-badge" style="background:#0F172A; color:#EB5E28; font-weight:800; width:44px; height:44px; border-radius:10px; display:flex; align-items:center; justify-content:center; border:1px solid rgba(235,94,40,0.35);">UH</div>
                            </div>
                            <span class="campus-status-pill status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">Universitas Hasanuddin (UNHAS)</h4>
                        
                        <div class="campus-points-box">
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-building-columns"></i> University:</span>
                                <span class="cp-val">Universitas Hasanuddin</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-location-dot"></i> Province:</span>
                                <span class="cp-val">Sulawesi Selatan</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-shield-halved"></i> CSIRT:</span>
                                <span class="cp-val cp-highlight">UNHAS-CSIRT</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val cp-status-active">Aktif • STR BSSN No. 018/2024</span>
                            </div>
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Services:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span>
                                    <span class="cp-svc-tag">SOC Ops</span>
                                    <span class="cp-svc-tag">Riset</span>
                                </div>
                            </div>
                        </div>

                        <p class="campus-desc">Node pertahanan siber utama di Sulawesi dan Kawasan Timur Indonesia (KTI) yang telah teregistrasi resmi di BSSN.</p>
                    </div>
                    <div class="campus-footer">
                        <button type="button" class="acad-link-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('unhas')" data-campus-id="unhas">Lihat Profil CSIRT <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>

                <!-- Unika Atma Jaya Jakarta (Jawa) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('atmajaya')" data-campus-id="atmajaya" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi AtmaJaya-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-atmajaya.png?v=20260916" alt="Logo Unika Atma Jaya Jakarta" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">Unika Atma Jaya Jakarta</h4>
                        
                        <div class="campus-points-box">
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-building-columns"></i> University:</span>
                                <span class="cp-val">Unika Atma Jaya Jakarta</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-location-dot"></i> Province:</span>
                                <span class="cp-val">DKI Jakarta</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-shield-halved"></i> CSIRT:</span>
                                <span class="cp-val cp-highlight">AtmaJaya-CSIRT</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val cp-status-active">Aktif • STR BSSN No. 043/2025</span>
                            </div>
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Services:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span>
                                    <span class="cp-svc-tag">SOC Ops</span>
                                    <span class="cp-svc-tag">Edukasi</span>
                                </div>
                            </div>
                        </div>

                        <p class="campus-desc">Diresmikan oleh Kepala BSSN pada Juli 2025 sebagai bagian dari 43 unit CSIRT terpadu untuk penguatan ketahanan siber kampus ibu kota.</p>
                    </div>
                    <div class="campus-footer">
                        <button type="button" class="acad-link-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('atmajaya')" data-campus-id="atmajaya">Lihat Profil CSIRT <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>

                <!-- ACAD-CSIRT Konsorsium Nasional -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('acadcsirt')" data-campus-id="acadcsirt" data-type="nasional" data-region="nasional" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi ACAD-CSIRT Indonesia">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-acadcsirt.png?v=20260916" alt="Logo ACAD-CSIRT Indonesia" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active"><i class="fa-solid fa-shield"></i> Terdaftar Nasional</span>
                        </div>
                        <h4 class="campus-name">ACAD-CSIRT Indonesia</h4>
                        
                        <div class="campus-points-box">
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-building-columns"></i> University:</span>
                                <span class="cp-val">ACAD-CSIRT Indonesia (Konsorsium)</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-location-dot"></i> Province:</span>
                                <span class="cp-val">Nasional (Pusat Koordinasi)</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-shield-halved"></i> CSIRT:</span>
                                <span class="cp-val cp-highlight">ACAD-CSIRT Pusat</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val cp-status-active">Koordinator Nasional • Sektor Pendidikan</span>
                            </div>
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Services:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span>
                                    <span class="cp-svc-tag">SOC Ops</span>
                                    <span class="cp-svc-tag">Riset</span>
                                    <span class="cp-svc-tag">Advokasi</span>
                                </div>
                            </div>
                        </div>

                        <p class="campus-desc">Entitas koordinasi nirlaba nasional dipimpin Prof. Richardus Eko Indrajit yang memayungi pembinaan, pelatihan, dan advokasi keamanan siber pendidikan tinggi.</p>
                    </div>
                    <div class="campus-footer">
                        <button type="button" class="acad-link-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('acadcsirt')" data-campus-id="acadcsirt">Lihat Profil CSIRT <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>

            <!-- Empty State for Search & Filter (Cards & Table) -->
            <div class="dir-empty-state" id="dirEmptyState" style="display: none;">
                <div class="dir-empty-icon"><i class="fa-solid fa-magnifying-glass-minus"></i></div>
                <h4>Tidak Ada Institusi CSIRT yang Cocok</h4>
                <p>Tidak ditemukan data kampus yang sesuai dengan kata kunci atau filter saat ini. Silakan coba kata kunci lain atau setel ulang filter.</p>
                <button type="button" class="btn-org-secondary" id="btnEmptyReset" onclick="resetDirectoryFilters()">
                    <i class="fa-solid fa-rotate-left"></i> Setel Ulang Filter
                </button>
            </div>

            <!-- Table View: Exact 5 Columns matching Supervisor Example (University | Province | CSIRT | Status | Services) -->
            <div class="network-directory-table-wrap" id="campusDirectoryTableWrap" style="display: none;">
                <div class="table-responsive">
                    <table class="csirt-directory-table" id="csirtDirectoryTable">
                        <thead>
                            <tr>
                                <th><i class="fa-solid fa-building-columns"></i> University</th>
                                <th><i class="fa-solid fa-location-dot"></i> Province</th>
                                <th><i class="fa-solid fa-shield-halved"></i> CSIRT</th>
                                <th><i class="fa-solid fa-circle-check"></i> Status</th>
                                <th><i class="fa-solid fa-layer-group"></i> Services</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- UGM -->
                            <tr class="clickable-csirt-row" onclick="openCampusModal('ugm')" data-campus-id="ugm" data-region="jawa" data-type="ptn" data-status="active" role="button" tabindex="0" title="Klik baris untuk melihat profil resmi UGM-CSIRT">
                                <td>
                                    <div class="tbl-univ-cell">
                                        <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-ugm.png?v=20260916" alt="UGM" class="tbl-univ-logo" />
                                        <div>
                                            <strong>Universitas Gadjah Mada (UGM)</strong>
                                            <span class="tbl-sub-type">PTN • D.I. Yogyakarta</span>
                                        </div>
                                    </div>
                                </td>
                                <td>D.I. Yogyakarta</td>
                                <td><span class="tbl-csirt-tag">UGM-CSIRT</span></td>
                                <td><span class="tbl-status-badge status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span></td>
                                <td>
                                    <div class="tbl-services-chips">
                                        <span class="chip-mini">IR</span>
                                        <span class="chip-mini">SOC</span>
                                        <span class="chip-mini">Riset</span>
                                        <span class="chip-mini">Edukasi</span>
                                    </div>
                                </td>
                                <td><button type="button" class="tbl-action-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('ugm')" data-campus-id="ugm"><i class="fa-solid fa-id-badge"></i> Profil CSIRT</button></td>
                            </tr>

                            <!-- UK Maranatha -->
                            <tr class="clickable-csirt-row" onclick="openCampusModal('maranatha')" data-campus-id="maranatha" data-region="jawa" data-type="pts" data-status="active" role="button" tabindex="0" title="Klik baris untuk melihat profil resmi Maranatha-CSIRT">
                                <td>
                                    <div class="tbl-univ-cell">
                                        <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-maranatha.png?v=20260916" alt="Maranatha" class="tbl-univ-logo" />
                                        <div>
                                            <strong>Universitas Kristen Maranatha</strong>
                                            <span class="tbl-sub-type">PTS • Jawa Barat</span>
                                        </div>
                                    </div>
                                </td>
                                <td>Jawa Barat</td>
                                <td><span class="tbl-csirt-tag">Maranatha-CSIRT</span></td>
                                <td><span class="tbl-status-badge status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span></td>
                                <td>
                                    <div class="tbl-services-chips">
                                        <span class="chip-mini">IR</span>
                                        <span class="chip-mini">SOC</span>
                                        <span class="chip-mini">Edukasi</span>
                                    </div>
                                </td>
                                <td><button type="button" class="tbl-action-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('maranatha')" data-campus-id="maranatha"><i class="fa-solid fa-id-badge"></i> Profil CSIRT</button></td>
                            </tr>

                            <!-- UMY -->
                            <tr class="clickable-csirt-row" onclick="openCampusModal('umy')" data-campus-id="umy" data-region="jawa" data-type="pts" data-status="active" role="button" tabindex="0" title="Klik baris untuk melihat profil resmi UMY-CSIRT">
                                <td>
                                    <div class="tbl-univ-cell">
                                        <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-umy.png?v=20260916" alt="UMY" class="tbl-univ-logo" />
                                        <div>
                                            <strong>Univ. Muhammadiyah Yogyakarta</strong>
                                            <span class="tbl-sub-type">PTS • D.I. Yogyakarta</span>
                                        </div>
                                    </div>
                                </td>
                                <td>D.I. Yogyakarta</td>
                                <td><span class="tbl-csirt-tag">UMY-CSIRT</span></td>
                                <td><span class="tbl-status-badge status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span></td>
                                <td>
                                    <div class="tbl-services-chips">
                                        <span class="chip-mini">IR</span>
                                        <span class="chip-mini">SOC</span>
                                        <span class="chip-mini">Edukasi</span>
                                    </div>
                                </td>
                                <td><button type="button" class="tbl-action-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('umy')" data-campus-id="umy"><i class="fa-solid fa-id-badge"></i> Profil CSIRT</button></td>
                            </tr>

                            <!-- Unram -->
                            <tr class="clickable-csirt-row" onclick="openCampusModal('unram')" data-campus-id="unram" data-region="bali-nusra" data-type="ptn" data-status="active" role="button" tabindex="0" title="Klik baris untuk melihat profil resmi UNRAM-CSIRT">
                                <td>
                                    <div class="tbl-univ-cell">
                                        <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-unram.png?v=20260916" alt="Unram" class="tbl-univ-logo" />
                                        <div>
                                            <strong>Universitas Mataram (Unram)</strong>
                                            <span class="tbl-sub-type">PTN • NTB</span>
                                        </div>
                                    </div>
                                </td>
                                <td>Nusa Tenggara Barat</td>
                                <td><span class="tbl-csirt-tag">UNRAM-CSIRT</span></td>
                                <td><span class="tbl-status-badge status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span></td>
                                <td>
                                    <div class="tbl-services-chips">
                                        <span class="chip-mini">IR</span>
                                        <span class="chip-mini">SOC</span>
                                        <span class="chip-mini">Edukasi</span>
                                    </div>
                                </td>
                                <td><button type="button" class="tbl-action-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('unram')" data-campus-id="unram"><i class="fa-solid fa-id-badge"></i> Profil CSIRT</button></td>
                            </tr>

                            <!-- UNAND -->
                            <tr class="clickable-csirt-row" onclick="openCampusModal('unand')" data-campus-id="unand" data-region="sumatera" data-type="ptn" data-status="active" role="button" tabindex="0" title="Klik baris untuk melihat profil resmi UNAND-CSIRT">
                                <td>
                                    <div class="tbl-univ-cell">
                                        <div class="tbl-univ-initials" style="background:#0F172A; color:#EB5E28;">UA</div>
                                        <div>
                                            <strong>Universitas Andalas (UNAND)</strong>
                                            <span class="tbl-sub-type">PTN • Sumatera Barat</span>
                                        </div>
                                    </div>
                                </td>
                                <td>Sumatera Barat</td>
                                <td><span class="tbl-csirt-tag">UNAND-CSIRT</span></td>
                                <td><span class="tbl-status-badge status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span></td>
                                <td>
                                    <div class="tbl-services-chips">
                                        <span class="chip-mini">IR</span>
                                        <span class="chip-mini">SOC</span>
                                        <span class="chip-mini">Riset</span>
                                    </div>
                                </td>
                                <td><button type="button" class="tbl-action-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('unand')" data-campus-id="unand"><i class="fa-solid fa-id-badge"></i> Profil CSIRT</button></td>
                            </tr>

                            <!-- ITK -->
                            <tr class="clickable-csirt-row" onclick="openCampusModal('itk')" data-campus-id="itk" data-region="kalimantan" data-type="ptn" data-status="dev" role="button" tabindex="0" title="Klik baris untuk melihat profil persiapan ITK-CSIRT">
                                <td>
                                    <div class="tbl-univ-cell">
                                        <div class="tbl-univ-initials" style="background:#0F172A; color:#0D9488;">ITK</div>
                                        <div>
                                            <strong>Institut Teknologi Kalimantan</strong>
                                            <span class="tbl-sub-type">PTN • Kalimantan Timur</span>
                                        </div>
                                    </div>
                                </td>
                                <td>Kalimantan Timur</td>
                                <td><span class="tbl-csirt-tag">ITK-CSIRT</span></td>
                                <td><span class="tbl-status-badge status-dev"><i class="fa-solid fa-clock"></i> Tahap Pembentukan</span></td>
                                <td>
                                    <div class="tbl-services-chips">
                                        <span class="chip-mini">IR</span>
                                        <span class="chip-mini">Riset</span>
                                    </div>
                                </td>
                                <td><button type="button" class="tbl-action-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('itk')" data-campus-id="itk"><i class="fa-solid fa-id-badge"></i> Profil CSIRT</button></td>
                            </tr>

                            <!-- UNHAS -->
                            <tr class="clickable-csirt-row" onclick="openCampusModal('unhas')" data-campus-id="unhas" data-region="sulawesi" data-type="ptn" data-status="active" role="button" tabindex="0" title="Klik baris untuk melihat profil resmi UNHAS-CSIRT">
                                <td>
                                    <div class="tbl-univ-cell">
                                        <div class="tbl-univ-initials" style="background:#0F172A; color:#EB5E28;">UH</div>
                                        <div>
                                            <strong>Universitas Hasanuddin (UNHAS)</strong>
                                            <span class="tbl-sub-type">PTN • Sulawesi Selatan</span>
                                        </div>
                                    </div>
                                </td>
                                <td>Sulawesi Selatan</td>
                                <td><span class="tbl-csirt-tag">UNHAS-CSIRT</span></td>
                                <td><span class="tbl-status-badge status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span></td>
                                <td>
                                    <div class="tbl-services-chips">
                                        <span class="chip-mini">IR</span>
                                        <span class="chip-mini">SOC</span>
                                        <span class="chip-mini">Riset</span>
                                    </div>
                                </td>
                                <td><button type="button" class="tbl-action-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('unhas')" data-campus-id="unhas"><i class="fa-solid fa-id-badge"></i> Profil CSIRT</button></td>
                            </tr>

                            <!-- Atma Jaya -->
                            <tr class="clickable-csirt-row" onclick="openCampusModal('atmajaya')" data-campus-id="atmajaya" data-region="jawa" data-type="pts" data-status="active" role="button" tabindex="0" title="Klik baris untuk melihat profil resmi AtmaJaya-CSIRT">
                                <td>
                                    <div class="tbl-univ-cell">
                                        <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-atmajaya.png?v=20260916" alt="Atma Jaya" class="tbl-univ-logo" />
                                        <div>
                                            <strong>Unika Atma Jaya Jakarta</strong>
                                            <span class="tbl-sub-type">PTS • DKI Jakarta</span>
                                        </div>
                                    </div>
                                </td>
                                <td>DKI Jakarta</td>
                                <td><span class="tbl-csirt-tag">AtmaJaya-CSIRT</span></td>
                                <td><span class="tbl-status-badge status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span></td>
                                <td>
                                    <div class="tbl-services-chips">
                                        <span class="chip-mini">IR</span>
                                        <span class="chip-mini">SOC</span>
                                        <span class="chip-mini">Edukasi</span>
                                    </div>
                                </td>
                                <td><button type="button" class="tbl-action-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('atmajaya')" data-campus-id="atmajaya"><i class="fa-solid fa-id-badge"></i> Profil CSIRT</button></td>
                            </tr>

                            <!-- ACAD-CSIRT -->
                            <tr class="clickable-csirt-row" onclick="openCampusModal('acadcsirt')" data-campus-id="acadcsirt" data-region="nasional" data-type="nasional" data-status="active" role="button" tabindex="0" title="Klik baris untuk melihat profil resmi ACAD-CSIRT Indonesia">
                                <td>
                                    <div class="tbl-univ-cell">
                                        <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-acadcsirt.png?v=20260916" alt="ACAD-CSIRT" class="tbl-univ-logo" />
                                        <div>
                                            <strong>ACAD-CSIRT Indonesia</strong>
                                            <span class="tbl-sub-type">Konsorsium Nasional Sektoral</span>
                                        </div>
                                    </div>
                                </td>
                                <td>Nasional (Pusat Koordinasi)</td>
                                <td><span class="tbl-csirt-tag">ACAD-CSIRT Pusat</span></td>
                                <td><span class="tbl-status-badge status-active"><i class="fa-solid fa-shield"></i> Terdaftar Nasional</span></td>
                                <td>
                                    <div class="tbl-services-chips">
                                        <span class="chip-mini">IR</span>
                                        <span class="chip-mini">SOC</span>
                                        <span class="chip-mini">Riset</span>
                                        <span class="chip-mini">Advokasi</span>
                                    </div>
                                </td>
                                <td><button type="button" class="tbl-action-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('acadcsirt')" data-campus-id="acadcsirt"><i class="fa-solid fa-id-badge"></i> Profil CSIRT</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- ==========================================================================
         Campus Detail Modal (#acadCampusModal)
         ========================================================================== -->
    <div class="acad-modal-backdrop" id="acadCampusModal" role="dialog" aria-modal="true" aria-labelledby="cmUnivName" style="display: none;">
        <div class="acad-modal-dialog modal-dialog-large campus-profile-modal-dialog">
            <div class="acad-modal-header">
                <div class="campus-modal-header-left">
                    <div class="campus-modal-logo-wrap" id="cmLogoWrap">
                        <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-ugm.png?v=20260916" id="cmLogoImg" alt="Logo Kampus" class="campus-modal-logo" />
                        <div id="cmLogoBadge" class="campus-modal-placeholder-badge" style="display: none;"></div>
                    </div>
                    <div>
                        <div class="campus-modal-kicker">PROFIL RESMI TIM TANGGAP INSIDEN SIBER (TTIS)</div>
                        <h3 class="acad-modal-title" id="cmUnivName">Universitas Gadjah Mada</h3>
                        <div class="campus-modal-subline">
                            <span class="cm-badge-csirt" id="cmCsirtName"><i class="fa-solid fa-shield-halved"></i> UGM-CSIRT</span>
                            <span class="cm-badge-status" id="cmStatusBadge"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                            <span class="cm-badge-type" id="cmTypeBadge"><i class="fa-solid fa-building-columns"></i> PTN</span>
                            <span class="cm-badge-region" id="cmRegionBadge"><i class="fa-solid fa-location-dot"></i> D.I. Yogyakarta</span>
                        </div>
                    </div>
                </div>
                <button type="button" class="acad-modal-close-btn" onclick="__closeCampusModal()" aria-label="Tutup Profil">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="acad-modal-body">
                <div class="campus-modal-grid">
                    <!-- Left Column: Specs & Identitas Legal -->
                    <div class="campus-modal-specs-col">
                        <h5 class="cm-section-title"><i class="fa-solid fa-id-card"></i> Identitas &amp; Legalitas CSIRT</h5>
                        <div class="cm-spec-table">
                            <div class="cm-spec-row">
                                <span class="cm-spec-label"><i class="fa-solid fa-sitemap"></i> Unit Pengelola:</span>
                                <span class="cm-spec-val" id="cmLeadDept">Dit. Sistem &amp; Sumber Daya Informasi</span>
                            </div>
                            <div class="cm-spec-row">
                                <span class="cm-spec-label"><i class="fa-solid fa-certificate"></i> Registrasi BSSN:</span>
                                <span class="cm-spec-val highlight-gold" id="cmStrNumber">STR BSSN No. 040/2023</span>
                            </div>
                            <div class="cm-spec-row">
                                <span class="cm-spec-label"><i class="fa-solid fa-calendar-check"></i> Tanggal Registrasi:</span>
                                <span class="cm-spec-val" id="cmDate">16 Juni 2023</span>
                            </div>
                            <div class="cm-spec-row">
                                <span class="cm-spec-label"><i class="fa-solid fa-file-shield"></i> Profil RFC 2350:</span>
                                <span class="cm-spec-val" id="cmRfcCompliance">Terpublikasi &amp; Terdaftar</span>
                            </div>
                            <div class="cm-spec-row">
                                <span class="cm-spec-label"><i class="fa-solid fa-map"></i> Wilayah Operasi:</span>
                                <span class="cm-spec-val" id="cmProvince">D.I. Yogyakarta</span>
                            </div>
                        </div>

                        <h5 class="cm-section-title mt-4"><i class="fa-solid fa-headset"></i> Kontak &amp; Pelaporan Insiden</h5>
                        <div class="cm-contact-card">
                            <div class="cm-contact-item">
                                <i class="fa-solid fa-envelope"></i>
                                <div>
                                    <span class="cm-contact-label">Email Incident Response:</span>
                                    <a href="#" id="cmEmailLink" class="cm-contact-val">csirt@ugm.ac.id</a>
                                </div>
                            </div>
                            <div class="cm-contact-item">
                                <i class="fa-solid fa-globe"></i>
                                <div>
                                    <span class="cm-contact-label">Portal Resmi Institusi:</span>
                                    <a href="#" id="cmWebLink" target="_blank" rel="noopener" class="cm-contact-val">ugm.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Deskripsi & Layanan -->
                    <div class="campus-modal-desc-col">
                        <h5 class="cm-section-title"><i class="fa-solid fa-circle-info"></i> Deskripsi &amp; Peran Strategis</h5>
                        <p class="cm-full-desc" id="cmFullDesc">
                            Deskripsi profil institusi kampus...
                        </p>

                        <h5 class="cm-section-title mt-3"><i class="fa-solid fa-crosshairs"></i> Cakupan Konstituensi</h5>
                        <p class="cm-scope-text" id="cmScope">
                            Seluruh civitas akademika, datacenter, SIAKAD, dan jaringan riset kampus.
                        </p>

                        <h5 class="cm-section-title mt-3"><i class="fa-solid fa-layer-group"></i> Layanan Keamanan Informasi</h5>
                        <div class="cm-services-grid" id="cmServicesGrid">
                            <!-- Chips inserted via JS -->
                        </div>

                        <div class="cm-alert-box">
                            <i class="fa-solid fa-shield-halved"></i>
                            <span>Unit ini berkoordinasi aktif dengan Pusat Operasi Keamanan Siber Nasional (Pusopskamsinas) BSSN dan Hub Sektoral <strong>ACAD-CSIRT Indonesia</strong>.</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="acad-modal-footer">
                <span class="cm-footer-note"><i class="fa-solid fa-database"></i> Database Resmi TTIS Pendidikan Tinggi Terverifikasi</span>
                <div class="cm-footer-btns">
                    <button type="button" class="btn-org-secondary" onclick="__closeCampusModal()">Tutup</button>
                    <a href="#" id="cmVisitBtn" target="_blank" rel="noopener" class="btn-org-primary">
                        <span>Buka Portal Resmi</span>
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ==========================================================================
         Institutional Cybersecurity Footer
         ========================================================================== -->
    <footer class="acad-cyber-footer">
        <div class="container">
            <div class="footer-top-row">
                <div class="footer-col">
                    <div class="island-logo" style="margin-bottom: 16px;">
                        <span class="logo-acad">ACAD</span><span class="logo-csirt">CSIRT</span>
                    </div>
                    <p>
                        Academic Computer Security Incident Response Team (ACAD-CSIRT) Indonesia adalah konsorsium koordinasi nirlaba pertahanan dan tanggap insiden siber perguruan tinggi negeri dan swasta se-Indonesia dalam koordinasi bersama Badan Siber dan Sandi Negara (BSSN).
                    </p>
                    <div class="pgp-box">
                        <strong>PGP FINGERPRINT (RFC 2350):</strong><br>
                        8A4C 910E 33FD B850 35E0 6341 721A 902F 4A8C 9E21
                    </div>
                </div>

                <div class="footer-col">
                    <h4>Pilar Ekosistem</h4>
                    <ul class="footer-links">
                        <li><a href="<?php echo esc_url( home_url( '/#incident' ) ); ?>"><i class="fa-solid fa-chevron-right"></i> Triage Insiden Darurat 24/7</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/#capability' ) ); ?>"><i class="fa-solid fa-chevron-right"></i> 4-Tier Learning Paths</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/direktori-kampus/' ) ); ?>"><i class="fa-solid fa-chevron-right"></i> Direktori CSIRT BSSN</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/#research' ) ); ?>"><i class="fa-solid fa-chevron-right"></i> Riset Honeynet &amp; SOC</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/#activities' ) ); ?>"><i class="fa-solid fa-chevron-right"></i> Agenda &amp; Dokumentasi Kegiatan</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Navigasi Portal</h4>
                    <ul class="footer-links">
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><i class="fa-solid fa-chevron-right"></i> About ACAD-CSIRT</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/direktori-kampus/' ) ); ?>"><i class="fa-solid fa-chevron-right"></i> Direktori CSIRT Kampus</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/history/' ) ); ?>"><i class="fa-solid fa-chevron-right"></i> Sejarah CSIRT (1998–2026)</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><i class="fa-solid fa-chevron-right"></i> Blog &amp; Buletin Kerentanan</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/#incident' ) ); ?>"><i class="fa-solid fa-chevron-right"></i> Protokol Tanggap Insiden</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Sekretariat Nasional</h4>
                    <p style="margin-bottom: 10px;">
                        <i class="fa-solid fa-location-dot" style="color: var(--csirt-terracotta-bright, #E06341); margin-right: 6px;"></i>
                        Gedung Rektorat &amp; Pusat Riset Siber, Banten / DKI Jakarta, Indonesia.
                    </p>
                    <p style="margin-bottom: 10px;">
                        <i class="fa-solid fa-envelope" style="color: var(--csirt-terracotta-bright, #E06341); margin-right: 6px;"></i>
                        sekretariat@acad-csirt.id
                    </p>
                    <p>
                        <i class="fa-solid fa-globe" style="color: var(--csirt-terracotta-bright, #E06341); margin-right: 6px;"></i>
                        www.acad-csirt.org
                    </p>
                </div>
            </div>

            <div class="footer-bottom-row">
                <div class="footer-copy">
                    &copy; <?php echo date('Y'); ?> <strong>ACAD-CSIRT Indonesia</strong> • Academic Computer Security Incident Response Team. Hak Cipta Dilindungi.
                </div>
                <div class="footer-compliance">
                    RFC 2350 Profile Compliant • BSSN TTIS Guidelines • Kepatuhan UU No. 27/2022 (PDP)
                </div>
            </div>
        </div>
    </footer>
</div>

<!-- ==========================================================================
     Dedicated JavaScript for Directory Filtering, Search, Modal & URL Parameters
     ========================================================================== -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    // 1. Campus Data Registry for Modal
    window.campusDataRegistry = {
        ugm: {
            univName: "Universitas Gadjah Mada (UGM)",
            csirtName: "UGM-CSIRT",
            type: "PTN",
            regionBadge: "D.I. Yogyakarta",
            statusText: "Aktif (STR BSSN)",
            statusClass: "status-active",
            leadDept: "Direktorat Teknologi Informasi (DTI) UGM",
            strNumber: "044/CSIRT.01.01/BSSN/09/2021",
            date: "23 September 2021",
            rfcCompliance: "RFC 2350 Terdaftar & Terverifikasi BSSN",
            province: "D.I. Yogyakarta (Jawa & DIY)",
            email: "csirt@ugm.ac.id",
            web: "https://csirt.ugm.ac.id",
            fullDesc: "UGM-CSIRT merupakan Computer Security Incident Response Team resmi di lingkungan Universitas Gadjah Mada yang bertugas melakukan pencegahan, mitigasi, deteksi, tanggap insiden darurat, serta investigasi forensik digital terhadap ancaman keamanan siber pada seluruh aset informasi dan sistem layanan akademik UGM.",
            scope: "Seluruh sivitas akademika UGM, infrastruktur jaringan terpadu backbone, sistem Simaster, cloud datacenter, dan portal riset.",
            services: ["Incident Response 24/7", "Security Advisory", "Vulnerability Assessment", "Digital Forensics", "Simulasi Phishing"]
        },
        maranatha: {
            univName: "Universitas Kristen Maranatha",
            csirtName: "Maranatha-CSIRT",
            type: "PTS",
            regionBadge: "Jawa Barat",
            statusText: "Aktif (STR BSSN)",
            statusClass: "status-active",
            leadDept: "Direktorat Sistem & Sumber Daya Informasi (DSSDI)",
            strNumber: "078/CSIRT.01.01/BSSN/11/2022",
            date: "10 November 2022",
            rfcCompliance: "RFC 2350 Terdaftar & Terpublikasi",
            province: "Jawa Barat (Jawa & DIY)",
            email: "csirt@maranatha.edu",
            web: "https://csirt.maranatha.edu",
            fullDesc: "Maranatha-CSIRT merupakan salah satu pelopor CSIRT Perguruan Tinggi Swasta di Jawa Barat yang meraih Surat Tanda Registrasi resmi BSSN. Bertindak sebagai garda pertahanan digital sivitas akademika UK Maranatha serta mitra aktif pertukaran ancaman siber ACAD-CSIRT.",
            scope: "Seluruh domain maranatha.edu, sistem informasi akademik Morning, datacenter kampus Bandung, dan jaringan nirkabel sivitas.",
            services: ["Incident Triage & Containment", "Web Vulnerability Assessment", "Security Advisory", "Audit Tata Kelola", "Cybersecurity Awareness"]
        },
        umy: {
            univName: "Univ. Muhammadiyah Yogyakarta",
            csirtName: "UMY-CSIRT",
            type: "PTS",
            regionBadge: "D.I. Yogyakarta",
            statusText: "Aktif (STR BSSN)",
            statusClass: "status-active",
            leadDept: "Lembaga Sistem Informasi (LSI) UMY",
            strNumber: "004/CSIRT.01.01/BSSN/01/2026",
            date: "14 Januari 2026",
            rfcCompliance: "RFC 2350 Terpublikasi Resmi",
            province: "D.I. Yogyakarta (Jawa & DIY)",
            email: "csirt@umy.ac.id",
            web: "https://csirt.umy.ac.id",
            fullDesc: "UMY-CSIRT diresmikan sebagai entitas tanggap insiden terpadu Perguruan Tinggi Muhammadiyah dan 'Aisyiyah (PTMA) dengan standar nasional BSSN. Mengawal ketahanan infrastruktur akademik, ujian online, dan portal riset sivitas.",
            scope: "SIAKAD UMY, repositori perpustakaan, pusat data kampus terpadu Tamantirto, serta jaringan riset mahasiswa.",
            services: ["Mitigasi Serangan Web", "Malware Containment", "Cyber Drill Mahasiswa", "Edukasi Keamanan Informasi"]
        },
        unram: {
            univName: "Universitas Mataram (Unram)",
            csirtName: "UNRAM-CSIRT",
            type: "PTN",
            regionBadge: "Nusa Tenggara Barat",
            statusText: "Aktif (STR BSSN)",
            statusClass: "status-active",
            leadDept: "UPT Pusat Komunikasi & Informasi (PUSKOM) Unram",
            strNumber: "021/CSIRT.01.01/BSSN/03/2026",
            date: "5 Maret 2026",
            rfcCompliance: "RFC 2350 Terdaftar BSSN",
            province: "Nusa Tenggara Barat (Bali & Nusra)",
            email: "csirt@unram.ac.id",
            web: "https://csirt.unram.ac.id",
            fullDesc: "UNRAM-CSIRT bertindak sebagai sentra koordinasi insiden siber wilayah Nusa Tenggara Barat dan Indonesia Tengah, memberikan layanan tangkal dini terhadap peretasan dan asistensi forensik kampus.",
            scope: "Jaringan intranet kampus Gomong & Majapahit, portal akademik, dan sistem pembayaran SPP terpadu.",
            services: ["Incident Response", "Vulnerability Scanning", "Network Traffic Monitoring", "Pelatihan Cyber Hygiene"]
        },
        unand: {
            univName: "Universitas Andalas (UNAND)",
            csirtName: "UNAND-CSIRT",
            type: "PTN",
            regionBadge: "Sumatera Barat",
            statusText: "Aktif (STR BSSN)",
            statusClass: "status-active",
            monogram: "UA",
            leadDept: "Lembaga Pengembangan TIK (LPTIK) UNAND",
            strNumber: "062/CSIRT.01.01/BSSN/05/2022",
            date: "18 Mei 2022",
            rfcCompliance: "RFC 2350 Terdaftar BSSN",
            province: "Sumatera Barat (Sumatera)",
            email: "csirt@unand.ac.id",
            web: "https://csirt.unand.ac.id",
            fullDesc: "UNAND-CSIRT mengoordinasikan penanganan kerentanan dan insiden siber pada seluruh fakultas, lembaga riset, dan unit kerja Universitas Andalas. Menjadi simpul koordinasi pertahanan siber strategis untuk perguruan tinggi di wilayah Sumatera Barat.",
            scope: "Jaringan Intranet & Backbone Kampus Limau Manis, portal akademik, repositori riset, dan kluster server institusi.",
            services: ["Mitigasi DDoS & Web Defacement", "Incident Handling & Rekomendasi", "Asesmen Keamanan Sistem", "Edukasi Sivitas Kampus"]
        },
        itk: {
            univName: "Institut Teknologi Kalimantan (ITK)",
            csirtName: "ITK-CSIRT",
            type: "PTN",
            regionBadge: "Kalimantan Timur",
            statusText: "Tahap Pembentukan",
            statusClass: "status-forming",
            monogram: "ITK",
            leadDept: "Pusat Teknologi Informasi dan Komunikasi (PTIK) ITK",
            strNumber: "Proses Asistensi Registrasi BSSN",
            date: "Persiapan Peluncuran 2026",
            rfcCompliance: "Penyusunan Profil RFC 2350",
            province: "Kalimantan Timur (Kalimantan)",
            email: "csirt@itk.ac.id",
            web: "https://itk.ac.id",
            fullDesc: "ITK-CSIRT dibentuk untuk memperkuat kesiapan pertahanan siber kampus teknologi Kalimantan Timur dalam rangka menyambut transformasi digital ekosistem Ibu Kota Nusantara (IKN).",
            scope: "Laboratorium komputasi awan, infrastruktur IoT kampus Karang Joang, dan portal akademik terpadu.",
            services: ["Early Warning System Serangan", "Pendampingan Tata Kelola Keamanan", "Audit Server & Jaringan", "Bootcamp Mahasiswa Cyber"]
        },
        unhas: {
            univName: "Universitas Hasanuddin (UNHAS)",
            csirtName: "UNHAS-CSIRT",
            type: "PTN",
            regionBadge: "Sulawesi Selatan",
            statusText: "Aktif (STR BSSN)",
            statusClass: "status-active",
            monogram: "UH",
            leadDept: "Direktorat Transformasi Digital (DTD) UNHAS",
            strNumber: "018/CSIRT.01.01/BSSN/02/2024",
            date: "28 Februari 2024",
            rfcCompliance: "RFC 2350 Terdaftar BSSN",
            province: "Sulawesi Selatan (Sulawesi)",
            email: "csirt@unhas.ac.id",
            web: "https://csirt.unhas.ac.id",
            fullDesc: "UNHAS-CSIRT merupakan hub koordinasi tanggap insiden pertahanan siber utama untuk kawasan Indonesia Timur. Aktif dalam penanganan insiden web defacement, ransomware, serta riset pertahanan siber maritim.",
            scope: "Infrastruktur jaringan Kampus Tamalanrea dan Gowa, portal Neosia, kluster server riset, dan sistem smart campus.",
            services: ["Penanganan Insiden Serangan", "Forensik Digital Server", "Threat Intelligence Sharing", "Pelatihan Cyber Security"]
        },
        atmajaya: {
            univName: "Unika Atma Jaya Jakarta",
            csirtName: "AtmaJaya-CSIRT",
            type: "PTS",
            regionBadge: "DKI Jakarta",
            statusText: "Aktif (STR BSSN)",
            statusClass: "status-active",
            leadDept: "Biro Pengembangan dan Pengelolaan TIK (BP2TIK)",
            strNumber: "043/CSIRT.01.01/BSSN/07/2025",
            date: "22 Juli 2025",
            rfcCompliance: "RFC 2350 Terpublikasi",
            province: "DKI Jakarta (Jawa & DIY)",
            email: "csirt@atmajaya.ac.id",
            web: "https://csirt.atmajaya.ac.id",
            fullDesc: "AtmaJaya-CSIRT diresmikan oleh Kepala BSSN sebagai bagian dari kluster CSIRT terpadu perguruan tinggi ibu kota, menjaga integritas layanan perbankan pendidikan, smart classroom, dan privasi data sivitas.",
            scope: "Kampus Semanggi, Pluit, dan BSD, sistem e-learning Moodle, serta basis data administrasi mahasiswa.",
            services: ["Penanganan Kebocoran Data (PDP)", "Penetration Testing Web", "Monitoring Trafik Siber", "Seminar Kesadaran Keamanan"]
        },
        acadcsirt: {
            univName: "ACAD-CSIRT Indonesia",
            csirtName: "ACAD-CSIRT Pusat",
            type: "Nasional",
            regionBadge: "Pusat Koordinasi",
            statusText: "Terdaftar Nasional",
            statusClass: "status-active",
            leadDept: "Presidium & Tim Triage Operasional ACAD-CSIRT",
            strNumber: "Koordinator Sektor Pendidikan Nasional",
            date: "Berdiri Sejak 2017",
            rfcCompliance: "Profil RFC 2350 Konsorsium Lengkap",
            province: "Nasional (Pusat Koordinasi)",
            email: "sekretariat@acad-csirt.id",
            web: "https://acad-csirt.org",
            fullDesc: "ACAD-CSIRT Indonesia merupakan payung koordinasi nirlaba seluruh tim tanggap insiden keamanan siber perguruan tinggi se-Indonesia. Bekerja sama erat dengan Badan Siber dan Sandi Negara (BSSN) untuk kesiapsiagaan nasional.",
            scope: "Seluruh perguruan tinggi negeri dan swasta anggota jaringan di 38 provinsi Republik Indonesia.",
            services: ["Triage & Koordinasi Insiden Nasional", "Pendampingan STR BSSN & RFC 2350", "Penyelenggaraan Cyber Challenge (CTF)", "Publikasi Buletin Kerentanan Rutin"]
        }
    };

    // 2. Filter State
    var currentFilter = {
        search: "",
        status: "all",
        type: "all",
        region: "all"
    };

    var campusCards = document.querySelectorAll("#campusCardsContainer .campus-card");
    var tableRows = document.querySelectorAll("#csirtDirectoryTable tbody tr");
    var filteredCounter = document.getElementById("dirFilteredCount");
    var emptyState = document.getElementById("dirEmptyState");
    var cardsWrap = document.getElementById("campusCardsContainer");
    var tableWrap = document.getElementById("campusDirectoryTableWrap");
    var resetBtn = document.getElementById("dirResetFiltersBtn");
    var clearSearchBtn = document.getElementById("dirSearchClearBtn");

    // 3. Core Filter Function
    window.filterDirectory = function () {
        var searchInput = document.getElementById("dirLiveSearchInput");
        var statusSelect = document.getElementById("dirStatusSelect");
        var typeSelect = document.getElementById("dirTypeSelect");

        currentFilter.search = searchInput ? searchInput.value.toLowerCase().trim() : "";
        currentFilter.status = statusSelect ? statusSelect.value : "all";
        currentFilter.type = typeSelect ? typeSelect.value : "all";

        if (clearSearchBtn) {
            clearSearchBtn.style.display = currentFilter.search ? "block" : "none";
        }

        var visibleCount = 0;

        // Filter cards
        campusCards.forEach(function (card) {
            var cardType = card.getAttribute("data-type") || "";
            var cardRegion = card.getAttribute("data-region") || "";
            var cardStatus = card.getAttribute("data-status") || "";
            var cardText = card.textContent.toLowerCase();

            var matchSearch = !currentFilter.search || cardText.indexOf(currentFilter.search) !== -1;
            var matchStatus = currentFilter.status === "all" || cardStatus === currentFilter.status;
            var matchType = currentFilter.type === "all" || cardType === currentFilter.type;
            var matchRegion = currentFilter.region === "all" || cardRegion === currentFilter.region;

            if (matchSearch && matchStatus && matchType && matchRegion) {
                card.style.display = "";
                visibleCount++;
            } else {
                card.style.display = "none";
            }
        });

        // Filter table rows
        tableRows.forEach(function (row) {
            var rowType = row.getAttribute("data-type") || "";
            var rowRegion = row.getAttribute("data-region") || "";
            var rowStatus = row.getAttribute("data-status") || "";
            var rowText = row.textContent.toLowerCase();

            var matchSearch = !currentFilter.search || rowText.indexOf(currentFilter.search) !== -1;
            var matchStatus = currentFilter.status === "all" || rowStatus === currentFilter.status;
            var matchType = currentFilter.type === "all" || rowType === currentFilter.type;
            var matchRegion = currentFilter.region === "all" || rowRegion === currentFilter.region;

            if (matchSearch && matchStatus && matchType && matchRegion) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });

        if (filteredCounter) {
            filteredCounter.textContent = visibleCount;
        }

        // Check if any filter is active to display reset button
        var isFiltered = (currentFilter.search !== "") || (currentFilter.status !== "all") || (currentFilter.type !== "all") || (currentFilter.region !== "all");
        if (resetBtn) {
            resetBtn.style.display = isFiltered ? "inline-flex" : "none";
        }

        // Empty state visibility
        if (visibleCount === 0) {
            if (emptyState) emptyState.style.display = "block";
            if (cardsWrap) cardsWrap.style.display = "none";
            if (tableWrap) tableWrap.style.display = "none";
        } else {
            if (emptyState) emptyState.style.display = "none";
            var isTableView = document.getElementById("btnViewTable") && document.getElementById("btnViewTable").classList.contains("active");
            if (isTableView) {
                if (cardsWrap) cardsWrap.style.display = "none";
                if (tableWrap) tableWrap.style.display = "block";
            } else {
                if (cardsWrap) cardsWrap.style.display = "grid";
                if (tableWrap) tableWrap.style.display = "none";
            }
        }
    };

    // 4. Region Switcher
    window.activateRegion = function (regKey) {
        if (!regKey) regKey = "all";
        currentFilter.region = regKey;

        var pills = document.querySelectorAll(".dir-pill-btn");
        pills.forEach(function (pill) {
            var pReg = pill.getAttribute("data-region") || "all";
            if (pReg === regKey) {
                pill.classList.add("active");
            } else {
                pill.classList.remove("active");
            }
        });

        filterDirectory();
    };

    // 5. View Switcher (Cards vs Table)
    window.switchDirectoryView = function (view) {
        var btnCards = document.getElementById("btnViewCards");
        var btnTable = document.getElementById("btnViewTable");

        if (view === "table") {
            if (btnTable) btnTable.classList.add("active");
            if (btnCards) btnCards.classList.remove("active");
        } else {
            if (btnCards) btnCards.classList.add("active");
            if (btnTable) btnTable.classList.remove("active");
        }
        filterDirectory();
    };

    // 6. Reset Filters
    window.resetDirectoryFilters = function () {
        var searchInput = document.getElementById("dirLiveSearchInput");
        var statusSelect = document.getElementById("dirStatusSelect");
        var typeSelect = document.getElementById("dirTypeSelect");

        if (searchInput) searchInput.value = "";
        if (statusSelect) statusSelect.value = "all";
        if (typeSelect) typeSelect.value = "all";
        activateRegion("all");
    };

    // 7. Clear Search
    window.clearDirectorySearch = function () {
        var searchInput = document.getElementById("dirLiveSearchInput");
        if (searchInput) {
            searchInput.value = "";
            searchInput.focus();
        }
        filterDirectory();
    };

    // 8. Open Campus Profile Modal
    window.openCampusModal = function (campusId) {
        if (!campusId) return;
        var data = window.campusDataRegistry[campusId];
        if (!data) return;

        var modal = document.getElementById("acadCampusModal");
        if (!modal) return;

        var elUnivName = document.getElementById("cmUnivName");
        var elCsirtName = document.getElementById("cmCsirtName");
        if (elUnivName) elUnivName.textContent = data.univName;
        if (elCsirtName) elCsirtName.innerHTML = '<i class="fa-solid fa-shield-halved"></i> ' + data.csirtName;

        var elTypeBadge = document.getElementById("cmTypeBadge");
        var elStatusBadge = document.getElementById("cmStatusBadge");
        var elRegionBadge = document.getElementById("cmRegionBadge");

        if (elTypeBadge) {
            elTypeBadge.innerHTML = '<i class="fa-solid fa-building-columns"></i> ' + data.type;
        }
        if (elStatusBadge) {
            var isAct = data.statusClass === "status-active";
            elStatusBadge.className = "cm-badge-status " + (isAct ? "status-active" : "status-forming");
            elStatusBadge.innerHTML = (isAct ? '<i class="fa-solid fa-circle-check"></i> ' : '<i class="fa-solid fa-hourglass-half"></i> ') + data.statusText;
        }
        if (elRegionBadge) {
            elRegionBadge.innerHTML = '<i class="fa-solid fa-location-dot"></i> ' + data.regionBadge;
        }

        var elLogoImg = document.getElementById("cmLogoImg");
        var elLogoBadge = document.getElementById("cmLogoBadge");
        var cardImg = document.querySelector('.campus-card[data-campus-id="' + campusId + '"] img.campus-univ-logo');

        if (cardImg && elLogoImg) {
            elLogoImg.src = cardImg.src;
            elLogoImg.alt = "Logo " + data.univName;
            elLogoImg.style.display = "block";
            if (elLogoBadge) elLogoBadge.style.display = "none";
        } else if (elLogoBadge) {
            if (elLogoImg) elLogoImg.style.display = "none";
            elLogoBadge.textContent = data.monogram || "CSIRT";
            elLogoBadge.style.display = "flex";
        }

        var elLeadDept = document.getElementById("cmLeadDept");
        var elStrNumber = document.getElementById("cmStrNumber");
        var elDate = document.getElementById("cmDate");
        var elRfcCompliance = document.getElementById("cmRfcCompliance");
        var elProvince = document.getElementById("cmProvince");

        if (elLeadDept) elLeadDept.textContent = data.leadDept;
        if (elStrNumber) elStrNumber.textContent = data.strNumber;
        if (elDate) elDate.textContent = data.date;
        if (elRfcCompliance) elRfcCompliance.textContent = data.rfcCompliance;
        if (elProvince) elProvince.textContent = data.province;

        var elEmailLink = document.getElementById("cmEmailLink");
        var elWebLink = document.getElementById("cmWebLink");
        var elVisitBtn = document.getElementById("cmVisitBtn");

        if (elEmailLink) {
            elEmailLink.href = "mailto:" + data.email;
            elEmailLink.textContent = data.email;
        }
        if (elWebLink) {
            elWebLink.href = data.web;
            elWebLink.innerHTML = data.web.replace(/^https?:\/\//, "") + ' <i class="fa-solid fa-arrow-up-right-from-square"></i>';
        }
        if (elVisitBtn) {
            elVisitBtn.href = data.web;
        }

        var elFullDesc = document.getElementById("cmFullDesc");
        var elScope = document.getElementById("cmScope");
        if (elFullDesc) elFullDesc.textContent = data.fullDesc;
        if (elScope) elScope.textContent = data.scope;

        var servicesGrid = document.getElementById("cmServicesGrid");
        if (servicesGrid && data.services) {
            servicesGrid.innerHTML = "";
            data.services.forEach(function (svc) {
                var span = document.createElement("span");
                span.className = "cm-service-tag";
                span.innerHTML = '<i class="fa-solid fa-check"></i> ' + svc;
                servicesGrid.appendChild(span);
            });
        }

        modal.style.display = "flex";
        document.body.style.overflow = "hidden";
    };

    // 9. Close Modal Function
    window.__closeCampusModal = function () {
        var modal = document.getElementById("acadCampusModal");
        if (modal) {
            modal.style.display = "none";
            document.body.style.overflow = "";
        }
    };

    // Backdrop click listener
    var modalBackdrop = document.getElementById("acadCampusModal");
    if (modalBackdrop) {
        modalBackdrop.addEventListener("click", function (e) {
            if (e.target === modalBackdrop) {
                __closeCampusModal();
            }
        });
    }

    // Escape key listener
    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") {
            __closeCampusModal();
        }
    });

    // 10. Check URL Parameters for Initial Filter (e.g. ?region=jawa)
    try {
        var urlParams = new URLSearchParams(window.location.search);
        var regParam = urlParams.get("region");
        var campusParam = urlParams.get("campus");

        if (regParam) {
            activateRegion(regParam);
        }

        if (campusParam && window.campusDataRegistry[campusParam]) {
            setTimeout(function () {
                openCampusModal(campusParam);
            }, 300);
        }
    } catch (e) {}
});
</script>

<?php 
// Suppress legacy Header Footer Elementor templates from rendering on ACAD-CSIRT custom portal
add_filter( 'enable_hfe_render_footer', '__return_false', 999 );
add_filter( 'hfe_footer_enabled', '__return_false', 999 );
get_footer(); 
?>
