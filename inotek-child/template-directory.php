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
    if (window.__acadEarlyFingerprint) return;
    try {
        var urlParams = new URLSearchParams(window.location.search);
        var paramTheme = urlParams.get('theme');
        var savedMode = localStorage.getItem('acad_theme_mode');
        var savedTheme = localStorage.getItem('acad_theme');
        var doc = document.documentElement;

        if (paramTheme === 'light' || paramTheme === 'dark') {
            doc.setAttribute('data-theme', paramTheme);
            doc.setAttribute('data-theme-mode', 'manual');
            doc.style.colorScheme = paramTheme;
            localStorage.setItem('acad_theme', paramTheme);
            localStorage.setItem('acad_theme_mode', 'manual');
        } else if (savedMode === 'manual' && (savedTheme === 'light' || savedTheme === 'dark')) {
            doc.setAttribute('data-theme', savedTheme);
            doc.setAttribute('data-theme-mode', 'manual');
            doc.style.colorScheme = savedTheme;
        } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            doc.setAttribute('data-theme', 'dark');
            doc.setAttribute('data-theme-mode', 'auto');
            doc.style.colorScheme = 'dark';
        } else {
            doc.setAttribute('data-theme', 'light');
            doc.setAttribute('data-theme-mode', 'auto');
            doc.style.colorScheme = 'light';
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
        document.documentElement.setAttribute('data-theme-mode', 'manual');
        document.documentElement.style.colorScheme = next;
        try {
            localStorage.setItem('acad_theme', next);
            localStorage.setItem('acad_theme_mode', 'manual');
        } catch(err) {}
        var toggles = document.querySelectorAll('.island-theme-toggle');
        toggles.forEach(function(btn) {
            var sunIcon  = btn.querySelector('.icon-sun');
            var moonIcon = btn.querySelector('.icon-moon');
            if (sunIcon)  sunIcon.style.display  = (next === 'dark')  ? 'inline-block' : 'none';
            if (moonIcon) moonIcon.style.display = (next === 'light') ? 'inline-block' : 'none';
            btn.setAttribute('aria-label', next === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode');
            btn.setAttribute('title', next === 'dark' ? 'Ganti ke Mode Terang' : 'Ganti ke Mode Gelap');
            btn.style.transform = 'scale(0.85)';
            setTimeout(function() {
                btn.style.transform = '';
            }, 150);
        });
        try {
            window.dispatchEvent(new CustomEvent('acadThemeChange', { detail: { theme: next } }));
        } catch(eEvt) {}
    };
})();
</script>

<style id="acad-directory-styles">
/* =========================================================
   Root & Viewport Scroll Architecture (Zero-Lock Mouse Wheel)
   ========================================================= */
html {
    width: 100% !important;
    overflow-x: visible !important;
    overflow-y: scroll !important;
    height: auto !important;
    scroll-behavior: smooth;
}

body {
    width: 100% !important;
    overflow-x: visible !important;
    overflow-y: visible !important;
    min-height: 100vh !important;
    height: auto !important;
}

.directory-page-wrapper {
    overflow-x: clip !important;
    width: 100% !important;
    max-width: 100vw !important;
    box-sizing: border-box !important;
}

.acad-modal-backdrop:not(.open):not(.active) {
    display: none !important;
    visibility: hidden !important;
    pointer-events: none !important;
}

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
    max-width: 1200px !important;
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto !important;
    display: block !important;
    margin: 0 auto !important;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
}

@media (min-width: 1440px) {
    .acad-island-navbar { max-width: 1200px !important; }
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
.lang-tab-btn.active,
.lang-tab-btn.active:hover {
    background: #B85035 !important;
    color: #FFFFFF !important;
}

.acad-island-navbar .island-theme-toggle {
    width: 36px !important;
    height: 36px !important;
    min-width: 36px !important;
    max-width: 36px !important;
    min-height: 36px !important;
    max-height: 36px !important;
    aspect-ratio: 1 / 1 !important;
    border-radius: 50% !important;
    border: 1px solid rgba(255, 255, 255, 0.18) !important;
    background: rgba(255, 255, 255, 0.08) !important;
    color: #FDE047 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    font-size: 0.90rem !important;
    padding: 0 !important;
    margin: 0 !important;
    box-sizing: border-box !important;
    flex: 0 0 36px !important;
    flex-shrink: 0 !important;
    box-shadow: none !important;
    transition: background 0.2s ease, border-color 0.2s ease !important;
    line-height: 1 !important;
    transform: none !important;
    overflow: hidden !important;
}

.acad-island-navbar .island-theme-toggle:hover {
    background: rgba(255, 255, 255, 0.16) !important;
    transform: none !important;
}

.acad-island-navbar .island-theme-toggle i {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    line-height: 1 !important;
    margin: 0 !important;
    padding: 0 !important;
    transition: transform 0.25s ease !important;
}

@media (hover: hover) {
    .acad-island-navbar .island-theme-toggle:hover i {
        transform: rotate(15deg);
    }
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

.acad-island-navbar .island-mobile-drawer.active,
.acad-island-navbar .island-mobile-drawer.open,
.island-mobile-drawer.active,
.island-mobile-drawer.open { 
    display: flex !important; 
    z-index: 99999999 !important;
}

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
html[data-theme="light"] .lang-tab-btn.active,
html[data-theme="light"] .lang-tab-btn.active:hover {
    background: #B85035 !important;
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

.campus-point-row .cp-val { min-width: 0; }
.cp-csirt-link {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 100%;
    font-family: var(--font-mono, monospace);
    font-size: 0.82rem;
    font-weight: 600;
    color: #38BDF8 !important;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
}
.cp-csirt-link:hover {
    color: #7DD3FC !important;
    text-decoration: underline;
}
html[data-theme="light"] .cp-csirt-link {
    color: #0284C7 !important;
}
html[data-theme="light"] .cp-csirt-link:hover {
    color: #0369A1 !important;
}
.campus-card .campus-desc {
    margin-bottom: 0 !important;
}


/* =========================================================
   ROBUST UNIFORM GRID & CARD ARCHITECTURE (Zero Distortions)
   ========================================================= */
.network-campus-grid,
#campusCardsContainer {
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    gap: 22px !important;
    align-items: stretch !important;
    width: 100% !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
}

.campus-card {
    display: flex !important;
    flex-direction: column !important;
    justify-content: space-between !important;
    width: 100% !important;
    min-width: 0 !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
    overflow: hidden !important;
    padding: 22px !important;
    border-radius: 16px !important;
    background: rgba(18, 26, 43, 0.9) !important;
    border: 1px solid rgba(255, 255, 255, 0.12) !important;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25) !important;
    transition: all 0.25s ease !important;
}

html[data-theme="light"] .campus-card {
    background: #FFFFFF !important;
    border-color: rgba(15, 23, 42, 0.12) !important;
    box-shadow: 0 4px 18px rgba(15, 23, 42, 0.06) !important;
}

.campus-card-inner {
    display: flex !important;
    flex-direction: column !important;
    height: 100% !important;
    width: 100% !important;
    min-width: 0 !important;
    box-sizing: border-box !important;
}

.campus-top {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 8px !important;
    margin-bottom: 12px !important;
    width: 100% !important;
    min-width: 0 !important;
}

.campus-univ-logo-wrap {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    height: 52px !important;
    width: 52px !important;
    min-width: 52px !important;
    max-width: 52px !important;
    padding: 4px !important;
    background: #FFFFFF !important;
    border-radius: 12px !important;
    border: 1px solid rgba(15, 23, 42, 0.1) !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1) !important;
    flex-shrink: 0 !important;
    box-sizing: border-box !important;
}

.campus-univ-logo {
    max-height: 44px !important;
    max-width: 44px !important;
    width: auto !important;
    height: auto !important;
    object-fit: contain !important;
    display: block !important;
    margin: 0 auto !important;
}

.campus-status-pill {
    font-size: 0.72rem !important;
    font-weight: 700 !important;
    padding: 4px 8px !important;
    border-radius: 6px !important;
    white-space: nowrap !important;
    flex-shrink: 0 !important;
    line-height: 1.2 !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
}

.campus-name {
    font-family: var(--font-heading) !important;
    font-size: 1.08rem !important;
    font-weight: 700 !important;
    line-height: 1.35 !important;
    margin: 0 0 10px 0 !important;
    min-height: 48px !important;
    color: #FFFFFF !important;
    display: -webkit-box !important;
    -webkit-line-clamp: 2 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
    word-break: break-word !important;
}

html[data-theme="light"] .campus-name {
    color: #0F172A !important;
}

.campus-points-box {
    background: rgba(15, 23, 42, 0.6) !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    border-radius: 12px !important;
    padding: 10px 12px !important;
    margin: 8px 0 10px 0 !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 7px !important;
    width: 100% !important;
    min-width: 0 !important;
    box-sizing: border-box !important;
}

html[data-theme="light"] .campus-points-box {
    background: rgba(241, 245, 249, 0.75) !important;
    border-color: rgba(15, 23, 42, 0.08) !important;
}

.campus-point-row {
    display: flex !important;
    align-items: flex-start !important;
    justify-content: space-between !important;
    gap: 8px !important;
    font-size: 0.80rem !important;
    line-height: 1.35 !important;
    padding-bottom: 5px !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
    width: 100% !important;
    min-width: 0 !important;
    box-sizing: border-box !important;
}

html[data-theme="light"] .campus-point-row {
    border-bottom-color: rgba(15, 23, 42, 0.06) !important;
}

.campus-point-row:last-child {
    border-bottom: none !important;
    padding-bottom: 0 !important;
}

.campus-point-row .cp-label {
    white-space: nowrap !important;
    flex-shrink: 0 !important;
    font-weight: 600 !important;
    color: #94A3B8 !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 4px !important;
}

html[data-theme="light"] .campus-point-row .cp-label {
    color: #64748B !important;
}

.campus-point-row .cp-val {
    text-align: right !important;
    min-width: 0 !important;
    word-break: break-word !important;
    overflow-wrap: break-word !important;
    font-weight: 600 !important;
}

.campus-point-row.cp-services-row {
    flex-direction: column !important;
    align-items: flex-start !important;
    gap: 6px !important;
}

.cp-services-list {
    display: flex !important;
    flex-wrap: wrap !important;
    gap: 4px !important;
    width: 100% !important;
}

.cp-svc-tag {
    font-size: 0.70rem !important;
    font-weight: 500 !important;
    padding: 2px 6px !important;
    border-radius: 4px !important;
    background: rgba(255, 255, 255, 0.08) !important;
    border: 1px solid rgba(255, 255, 255, 0.12) !important;
    color: #E2E8F0 !important;
    white-space: nowrap !important;
}

html[data-theme="light"] .cp-svc-tag {
    background: #FFFFFF !important;
    border-color: rgba(15, 23, 42, 0.14) !important;
    color: #334155 !important;
}

.campus-desc {
    font-size: 0.80rem !important;
    line-height: 1.4 !important;
    color: #94A3B8 !important;
    margin: 8px 0 0 0 !important;
    min-height: 38px !important;
    display: -webkit-box !important;
    -webkit-line-clamp: 2 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
    word-break: break-word !important;
}

html[data-theme="light"] .campus-desc {
    color: #64748B !important;
}

@media (max-width: 1100px) {
    .network-campus-grid,
    #campusCardsContainer {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 18px !important;
    }
}

@media (max-width: 720px) {
    .network-campus-grid,
    #campusCardsContainer {
        grid-template-columns: 1fr !important;
        gap: 16px !important;
    }
}

/* =========================================================
   Directory Filter Quick Select Pills (Status & Tipe)
   Fix for Light/Dark Mode Contrast, Single Chevron & Spacing
   ========================================================= */
.dir-quick-filters {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.dir-select-wrap {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    height: 38px !important;
    padding: 0 10px 0 10px !important;
    border-radius: 8px !important;
    box-sizing: border-box !important;
    transition: all 0.2s ease !important;
    position: relative !important;
}

.dir-select-label {
    font-size: 0.76rem !important;
    font-weight: 600 !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
    margin: 0 !important;
    padding: 0 !important;
    white-space: nowrap !important;
    flex-shrink: 0 !important;
    cursor: default !important;
    line-height: 1 !important;
}

.dir-select-pill {
    background-color: transparent !important;
    border: none !important;
    outline: none !important;
    box-shadow: none !important;
    font-family: inherit !important;
    font-size: 0.78rem !important;
    font-weight: 600 !important;
    cursor: pointer !important;
    margin: 0 !important;
    padding: 0 24px 0 4px !important;
    height: 100% !important;
    line-height: 38px !important;
    white-space: nowrap !important;
    -webkit-appearance: none !important;
    -moz-appearance: none !important;
    appearance: none !important;
    background-repeat: no-repeat !important;
    background-position: right 6px center !important;
    background-size: 11px 11px !important;
}

.dir-select-pill:focus,
.dir-select-pill:active,
.dir-select-pill:focus-visible {
    background-color: transparent !important;
    outline: none !important;
    box-shadow: none !important;
    border: none !important;
}

/* Dark Mode Styles */
html[data-theme="dark"] .dir-select-wrap,
[data-theme="dark"] .dir-select-wrap,
.dir-select-wrap {
    background-color: rgba(15, 23, 42, 0.7) !important;
    border: 1px solid rgba(255, 255, 255, 0.14) !important;
    color-scheme: dark !important;
}
html[data-theme="dark"] .dir-select-wrap:hover,
[data-theme="dark"] .dir-select-wrap:hover {
    border-color: rgba(255, 255, 255, 0.25) !important;
    background-color: rgba(15, 23, 42, 0.85) !important;
}
html[data-theme="dark"] .dir-select-wrap:focus-within,
[data-theme="dark"] .dir-select-wrap:focus-within {
    border-color: #E06341 !important;
    box-shadow: 0 0 0 2px rgba(224, 99, 65, 0.25) !important;
}
html[data-theme="dark"] .dir-select-label,
[data-theme="dark"] .dir-select-label,
.dir-select-label {
    color: #94A3B8 !important;
}
html[data-theme="dark"] .dir-select-label i,
[data-theme="dark"] .dir-select-label i,
.dir-select-label i {
    color: #E06341 !important;
}
html[data-theme="dark"] .dir-select-pill,
[data-theme="dark"] .dir-select-pill,
.dir-select-pill {
    color: #F8FAFC !important;
    color-scheme: dark !important;
    background-color: transparent !important;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke-width='2.5' stroke='%2394A3B8'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19.5 8.25l-7.5 7.5-7.5-7.5'/%3E%3C/svg%3E") !important;
    background-repeat: no-repeat !important;
    background-position: right 6px center !important;
    background-size: 11px 11px !important;
}
html[data-theme="dark"] .dir-select-pill option,
[data-theme="dark"] .dir-select-pill option,
.dir-select-pill option {
    background-color: #0D1321 !important;
    color: #F8FAFC !important;
}

/* Light Mode Styles (Crisp, High Contrast, Clean Single Arrow, Zero Repeating Bugs) */
html[data-theme="light"] .dir-select-wrap,
[data-theme="light"] .dir-select-wrap {
    background-color: #FFFFFF !important;
    border: 1px solid #CBD5E1 !important;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
    color-scheme: light !important;
}
html[data-theme="light"] .dir-select-wrap:hover,
[data-theme="light"] .dir-select-wrap:hover {
    border-color: #94A3B8 !important;
    background-color: #F8FAFC !important;
}
html[data-theme="light"] .dir-select-wrap:focus-within,
[data-theme="light"] .dir-select-wrap:focus-within {
    border-color: #B85035 !important;
    box-shadow: 0 0 0 3px rgba(184, 80, 53, 0.15) !important;
}
html[data-theme="light"] .dir-select-label,
[data-theme="light"] .dir-select-label {
    color: #64748B !important;
}
html[data-theme="light"] .dir-select-label i,
[data-theme="light"] .dir-select-label i {
    color: #B85035 !important;
}
html[data-theme="light"] .dir-select-pill,
[data-theme="light"] .dir-select-pill {
    color: #0F172A !important;
    color-scheme: light !important;
    background-color: transparent !important;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke-width='2.5' stroke='%23475569'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19.5 8.25l-7.5 7.5-7.5-7.5'/%3E%3C/svg%3E") !important;
    background-repeat: no-repeat !important;
    background-position: right 6px center !important;
    background-size: 11px 11px !important;
}
html[data-theme="light"] .dir-select-pill:focus,
html[data-theme="light"] .dir-select-pill:active,
html[data-theme="light"] .dir-select-pill:focus-visible,
[data-theme="light"] .dir-select-pill:focus,
[data-theme="light"] .dir-select-pill:active,
[data-theme="light"] .dir-select-pill:focus-visible {
    background-color: transparent !important;
    color: #0F172A !important;
}
html[data-theme="light"] .dir-select-pill option,
[data-theme="light"] .dir-select-pill option {
    background-color: #FFFFFF !important;
    color: #0F172A !important;
}
html[data-theme="light"] .dir-select-pill option:checked,
[data-theme="light"] .dir-select-pill option:checked {
    background-color: #F1F5F9 !important;
    color: #B85035 !important;
    font-weight: 700 !important;
}

/* Strict Hide for Filtered Cards */
.campus-card.is-hidden,
.campus-card[data-hidden="true"],
.campus-card[style*="display: none"] {
    display: none !important;
}

@media (max-width: 1024px) {
    .network-campus-grid,
    #campusCardsContainer {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 18px !important;
    }
}

@media (max-width: 768px) {
    .network-campus-grid,
    #campusCardsContainer {
        display: flex !important;
        flex-direction: column !important;
        grid-template-columns: 1fr !important;
        gap: 16px !important;
        width: 100% !important;
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 auto !important;
    }
    .campus-card {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        box-sizing: border-box !important;
        margin: 0 0 16px 0 !important;
        padding: 20px 18px !important;
        border-radius: 16px !important;
    }
    .campus-card-inner {
        width: 100% !important;
        min-width: 0 !important;
        box-sizing: border-box !important;
    }
    .campus-name {
        font-size: 1.08rem !important;
        min-height: auto !important;
    }
    .campus-desc {
        min-height: auto !important;
    }

    /* Mobile Filter Suite Layout */
    .directory-page-wrapper .directory-section-header,
    .directory-section-header {
        display: block !important;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        padding: 0 !important;
    }
    .dir-filter-suite {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        box-sizing: border-box !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        margin-bottom: 20px !important;
        padding: 14px 12px !important;
        gap: 12px !important;
        border-radius: 16px !important;
        overflow: hidden !important;
    }
    .dir-search-row {
        display: flex !important;
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 10px !important;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
    }
    .dir-search-box-wrap {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        flex: 1 1 100% !important;
        box-sizing: border-box !important;
    }
    .dir-search-input {
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        height: 40px !important;
        font-size: 0.88rem !important;
        padding-left: 36px !important;
        padding-right: 32px !important;
    }
    .dir-search-icon {
        left: 12px !important;
        font-size: 0.9rem !important;
    }
    .dir-quick-filters {
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 8px !important;
    }
    .dir-select-wrap {
        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        display: flex !important;
        align-items: center !important;
        height: 38px !important;
        padding: 0 8px !important;
        gap: 4px !important;
        overflow: hidden !important;
    }
    .dir-select-label {
        font-size: 0.72rem !important;
        flex-shrink: 0 !important;
        white-space: nowrap !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 3px !important;
    }
    .dir-select-pill {
        font-size: 0.76rem !important;
        flex: 1 1 auto !important;
        min-width: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        white-space: nowrap !important;
        padding: 0 24px 0 4px !important;
        cursor: pointer !important;
        background-color: transparent !important;
        border: none !important;
        outline: none !important;
        background-repeat: no-repeat !important;
        background-position: right 6px center !important;
        background-size: 11px 11px !important;
    }
    .dir-region-pills-row {
        display: flex !important;
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 10px !important;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
        padding-top: 8px !important;
    }
    html[data-theme="light"] .dir-region-pills-row {
        border-top-color: rgba(15, 23, 42, 0.08) !important;
    }
    .dir-region-pills-desktop {
        display: none !important;
    }
    .dir-region-left-group {
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        display: block !important;
        overflow: visible !important;
        padding-bottom: 0 !important;
    }
    .dir-region-select-mobile {
        display: flex !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        box-sizing: border-box !important;
        height: 38px !important;
        padding: 0 8px !important;
        gap: 4px !important;
        align-items: center !important;
        overflow: hidden !important;
    }
    .dir-region-select-mobile .dir-select-label {
        font-size: 0.72rem !important;
        flex-shrink: 0 !important;
        white-space: nowrap !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 3px !important;
    }
    .dir-region-select-mobile .dir-select-pill {
        font-size: 0.76rem !important;
        flex: 1 1 auto !important;
        min-width: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        white-space: nowrap !important;
        padding: 0 24px 0 4px !important;
        cursor: pointer !important;
        background-color: transparent !important;
        border: none !important;
        outline: none !important;
        background-repeat: no-repeat !important;
        background-position: right 6px center !important;
        background-size: 11px 11px !important;
    }
    .dir-results-summary-row {
        display: flex !important;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        justify-content: space-between !important;
        align-items: center !important;
        margin-left: 0 !important;
        padding-top: 6px !important;
        border-top: 1px dashed rgba(255, 255, 255, 0.08) !important;
    }
    html[data-theme="light"] .dir-results-summary-row {
        border-top-color: rgba(15, 23, 42, 0.08) !important;
    }
    .dir-result-counter {
        font-size: 0.74rem !important;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
    }
    .dir-reset-btn {
        font-size: 0.72rem !important;
        padding: 4px 10px !important;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
        border-radius: 6px !important;
    }
}

@media (max-width: 380px) {
    .dir-quick-filters {
        grid-template-columns: 1fr !important;
        gap: 8px !important;
    }
    .dir-select-wrap {
        justify-content: space-between !important;
    }
}

html[data-client-device="mobile"] .network-campus-grid,
html[data-client-device="mobile"] #campusCardsContainer {
    display: flex !important;
    flex-direction: column !important;
    grid-template-columns: 1fr !important;
    gap: 16px !important;
    width: 100% !important;
    max-width: 100% !important;
}

html[data-client-device="mobile"] .campus-card {
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    box-sizing: border-box !important;
    margin: 0 0 16px 0 !important;
    padding: 20px 18px !important;
    border-radius: 16px !important;
}

html[data-client-device="mobile"] .directory-page-wrapper .directory-section-header,
html[data-client-device="mobile"] .directory-section-header {
    display: block !important;
    width: 100% !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
    padding: 0 !important;
}
html[data-client-device="mobile"] .dir-filter-suite {
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    box-sizing: border-box !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
    margin-bottom: 20px !important;
    padding: 14px 12px !important;
    gap: 12px !important;
    border-radius: 16px !important;
    overflow: hidden !important;
}
html[data-client-device="mobile"] .dir-search-row {
    display: flex !important;
    flex-direction: column !important;
    align-items: stretch !important;
    gap: 10px !important;
    width: 100% !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
}
html[data-client-device="mobile"] .dir-search-box-wrap {
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    flex: 1 1 100% !important;
    box-sizing: border-box !important;
}
html[data-client-device="mobile"] .dir-search-input {
    width: 100% !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
    height: 40px !important;
    font-size: 0.88rem !important;
    padding-left: 36px !important;
    padding-right: 32px !important;
}
html[data-client-device="mobile"] .dir-quick-filters {
    width: 100% !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
    display: grid !important;
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 8px !important;
}
html[data-client-device="mobile"] .dir-select-wrap {
    width: 100% !important;
    min-width: 0 !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
    display: flex !important;
    align-items: center !important;
    height: 38px !important;
    padding: 0 8px !important;
    gap: 4px !important;
    overflow: hidden !important;
}
html[data-client-device="mobile"] .dir-select-label {
    font-size: 0.72rem !important;
    flex-shrink: 0 !important;
    white-space: nowrap !important;
}
html[data-client-device="mobile"] .dir-select-pill {
    font-size: 0.76rem !important;
    flex: 1 1 auto !important;
    min-width: 0 !important;
    width: 100% !important;
    max-width: 100% !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    white-space: nowrap !important;
    padding: 0 24px 0 4px !important;
    background-color: transparent !important;
    border: none !important;
    outline: none !important;
    background-repeat: no-repeat !important;
    background-position: right 6px center !important;
    background-size: 11px 11px !important;
}
/* Mobile & small viewports: show dropdown, hide desktop pills */
@media (max-width: 768px) {
    .dir-region-pills-row,
    html[data-client-device="mobile"] .dir-region-pills-row {
        display: flex !important;
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 10px !important;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
        padding-top: 8px !important;
    }
    .dir-region-pills-desktop,
    html[data-client-device="mobile"] .dir-region-pills-desktop {
        display: none !important;
    }
    .dir-region-left-group,
    html[data-client-device="mobile"] .dir-region-left-group {
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        display: block !important;
        overflow: visible !important;
        padding-bottom: 0 !important;
    }
    .dir-region-select-mobile,
    html[data-client-device="mobile"] .dir-region-select-mobile {
        display: flex !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        box-sizing: border-box !important;
        height: 38px !important;
        padding: 0 8px !important;
        gap: 4px !important;
        align-items: center !important;
        overflow: hidden !important;
    }
    .dir-region-select-mobile .dir-select-label,
    html[data-client-device="mobile"] .dir-region-select-mobile .dir-select-label {
        font-size: 0.72rem !important;
        flex-shrink: 0 !important;
        white-space: nowrap !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 3px !important;
    }
    .dir-region-select-mobile .dir-select-pill,
    html[data-client-device="mobile"] .dir-region-select-mobile .dir-select-pill {
        font-size: 0.76rem !important;
        flex: 1 1 auto !important;
        min-width: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        white-space: nowrap !important;
        padding: 0 24px 0 4px !important;
        cursor: pointer !important;
        background-color: transparent !important;
        border: none !important;
        outline: none !important;
        background-repeat: no-repeat !important;
        background-position: right 6px center !important;
        background-size: 11px 11px !important;
    }
    .dir-results-summary-row,
    html[data-client-device="mobile"] .dir-results-summary-row {
        display: flex !important;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        justify-content: space-between !important;
        align-items: center !important;
        margin-left: 0 !important;
        padding-top: 6px !important;
        border-top: 1px dashed rgba(255, 255, 255, 0.08) !important;
    }
    .dir-result-counter,
    html[data-client-device="mobile"] .dir-result-counter {
        font-size: 0.74rem !important;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
    }
    .dir-reset-btn,
    html[data-client-device="mobile"] .dir-reset-btn {
        font-size: 0.72rem !important;
        padding: 4px 10px !important;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
        border-radius: 6px !important;
    }
}

/* Desktop & tablet viewports: show desktop pills, hide mobile dropdown */
@media (min-width: 769px) {
    .dir-region-pills-row,
    html[data-client-device="mobile"] .dir-region-pills-row {
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        justify-content: space-between !important;
        border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
        padding-top: 12px !important;
    }
    .dir-region-left-group,
    html[data-client-device="mobile"] .dir-region-left-group {
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        width: auto !important;
    }
    .dir-region-pills-desktop,
    html[data-client-device="mobile"] .dir-region-pills-desktop,
    html[data-client-device="desktop"] .dir-region-pills-desktop {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
    }
    .dir-region-select-mobile,
    html[data-client-device="mobile"] .dir-region-select-mobile,
    html[data-client-device="desktop"] .dir-region-select-mobile {
        display: none !important;
    }
    .dir-results-summary-row,
    html[data-client-device="mobile"] .dir-results-summary-row {
        display: flex !important;
        align-items: center !important;
        gap: 12px !important;
        width: auto !important;
        border-top: none !important;
        padding-top: 0 !important;
        margin-left: auto !important;
    }
}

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
    max-width: 1200px !important;
    margin-left: auto !important;
    margin-right: auto !important;
    padding-left: 24px !important;
    padding-right: 24px !important;
    box-sizing: border-box;
}
@media (min-width: 1440px) {
    .directory-page-wrapper .container {
        max-width: 1200px !important;
    }
}

.dir-hero-header {
    padding: 36px 0 24px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    background: transparent !important;
}

html[data-theme="light"] .dir-hero-header {
    border-bottom-color: rgba(0, 0, 0, 0.06);
    background: transparent !important;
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

/* Ensure directory section header has clean spacing and 100% containment on standalone page */
.directory-page-wrapper .directory-section-header {
    display: block !important;
    width: 100% !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
    margin-top: 0 !important;
    margin-bottom: 24px !important;
    border: none !important;
    padding: 0 !important;
}
.directory-page-wrapper .dir-filter-suite,
.dir-filter-suite {
    width: 100% !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
}
.dir-region-pills-desktop {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    flex-wrap: nowrap;
}
.dir-region-select-mobile {
    display: none !important;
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
                    <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>" class="island-link">Services</a>
                    <a href="<?php echo esc_url( home_url( '/#incident' ) ); ?>" class="island-link">Incident Response</a>
                    <a href="<?php echo esc_url( home_url( '/#research' ) ); ?>" class="island-link">Research</a>
                    <a href="<?php echo esc_url( home_url( '/#activities' ) ); ?>" class="island-link">Events</a>
                    <a href="<?php echo esc_url( home_url( '/#news' ) ); ?>" class="island-link">News</a>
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

                    <button type="button" class="island-mobile-toggle" id="dirMobileToggle" aria-label="Buka Menu" onclick="window.__toggleAcadMobileMenu(this, event)">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer Navigation -->
        <div class="island-mobile-drawer" id="dirMobileDrawer">
            <a href="<?php echo esc_url( home_url( '/#about' ) ); ?>" class="island-drawer-link">About</a>
            <a href="<?php echo esc_url( home_url( '/direktori-kampus/' ) ); ?>" class="island-drawer-link">Community</a>
            <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>" class="island-drawer-link">Services</a>
            <a href="<?php echo esc_url( home_url( '/#incident' ) ); ?>" class="island-drawer-link">Incident Response</a>
            <a href="<?php echo esc_url( home_url( '/#research' ) ); ?>" class="island-drawer-link">Research</a>
            <a href="<?php echo esc_url( home_url( '/#activities' ) ); ?>" class="island-drawer-link">Events</a>
            <a href="<?php echo esc_url( home_url( '/#news' ) ); ?>" class="island-drawer-link">News</a>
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
                <h1 id="dirMainTitle">Direktori Jejaring CSIRT Perguruan Tinggi Indonesia</h1>
                <p id="dirMainDesc">
                    Data profil resmi universitas anggota, asal provinsi, unit CSIRT, status registrasi Surat Tanda Registrasi (STR) BSSN, dan spektrum layanan keamanan informasi sivitas akademika se-Indonesia.
                </p>

                <div class="dir-stats-summary-bar">
                    <div class="dir-stat-badge" id="dirStatMembers">
                        <i class="fa-solid fa-graduation-cap"></i>
                        <span>Total Anggota: <strong>54 Perguruan Tinggi</strong></span>
                    </div>
                    <div class="dir-stat-badge" id="dirStatBssn">
                        <i class="fa-solid fa-certificate"></i>
                        <span>Sertifikasi BSSN: <strong>44 CSIRT STR</strong></span>
                    </div>
                    <div class="dir-stat-badge" id="dirStatCoverage">
                        <i class="fa-solid fa-map-location-dot"></i>
                        <span>Cakupan: <strong>5 Wilayah Nasional</strong></span>
                    </div>
                    <div class="dir-stat-badge" id="dirStatOps">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>Status: <strong>44 STR &bull; 10 Proses TTIS</strong></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Main Content: Filter Suite & Cards Grid
         ========================================================================== -->
    <main class="dir-main-content-section">
        <div class="container">
            <!-- Directory Section Header & Ultra-Compact Executive Filter Suite -->
            <div class="directory-section-header" id="campusDirectoryGrid">
                <!-- Ultra-Compact 2-Row Executive Filter Suite -->
                <div class="dir-filter-suite" id="dirFilterSuite">
                    <!-- Row 1: Search + Status + Type -->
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
                                <label for="dirStatusSelect" class="dir-select-label" id="dirStatusLabel"><i class="fa-solid fa-certificate"></i> Status:</label>
                                <select id="dirStatusSelect" class="dir-select-pill" onchange="filterDirectory()">
                                    <option value="all" id="optStatusAll" data-lang-id="Semua Status" data-lang-en="All Statuses">Semua Status</option>
                                    <option value="active" id="optStatusActive" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)">Aktif (STR BSSN)</option>
                                    <option value="developing" id="optStatusDev" data-lang-id="Proses TTIS (Belum STR)" data-lang-en="TTIS In-Progress (Pending STR)">Proses TTIS (Belum STR)</option>
                                </select>
                            </div>
                            <div class="dir-select-wrap">
                                <label for="dirTypeSelect" class="dir-select-label" id="dirTypeLabel"><i class="fa-solid fa-building-columns"></i> Tipe:</label>
                                <select id="dirTypeSelect" class="dir-select-pill" onchange="filterDirectory()">
                                    <option value="all" id="optTypeAll" data-lang-id="Semua Tipe" data-lang-en="All Types">Semua Tipe</option>
                                    <option value="ptn" id="optTypePtn" data-lang-id="PTN (Negeri)" data-lang-en="Public (PTN)">PTN (Negeri)</option>
                                    <option value="pts" id="optTypePts" data-lang-id="PTS (Swasta)" data-lang-en="Private (PTS)">PTS (Swasta)</option>
                                    <option value="ptkin" id="optTypePtkin" data-lang-id="PTKIN (Keagamaan)" data-lang-en="State Islamic (PTKIN)">PTKIN (Keagamaan)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Row 2: Region Filter + Result Summary Info & Reset Button in ONE Line -->
                    <div class="dir-region-pills-row">
                        <div class="dir-region-left-group">
                            <!-- Desktop Region Pills (Visible on Desktop / Tablet) -->
                            <div class="dir-region-pills-desktop">
                                <span class="dir-region-label" id="dirRegionLabel"><i class="fa-solid fa-map-location-dot"></i> Wilayah:</span>
                                <div class="dir-region-pills-scroll" id="dirRegionPills">
                                    <button type="button" class="dir-pill-btn active" data-region="all" onclick="activateRegion('all')">
                                        <i class="fa-solid fa-globe"></i> <span class="pill-text">Semua</span> <span class="pill-count">54</span>
                                    </button>
                                    <button type="button" class="dir-pill-btn" data-region="jawa" onclick="activateRegion('jawa')">
                                        <i class="fa-solid fa-mountain-city"></i> <span class="pill-text">Jawa &amp; DIY</span> <span class="pill-count">39</span>
                                    </button>
                                    <button type="button" class="dir-pill-btn" data-region="sumatera" onclick="activateRegion('sumatera')">
                                        <i class="fa-solid fa-tree"></i> <span class="pill-text">Sumatera</span> <span class="pill-count">10</span>
                                    </button>
                                    <button type="button" class="dir-pill-btn" data-region="kalimantan" onclick="activateRegion('kalimantan')">
                                        <i class="fa-solid fa-mountain"></i> <span class="pill-text">Kalimantan</span> <span class="pill-count">2</span>
                                    </button>
                                    <button type="button" class="dir-pill-btn" data-region="sulawesi" onclick="activateRegion('sulawesi')">
                                        <i class="fa-solid fa-water"></i> <span class="pill-text">Sulawesi</span> <span class="pill-count">2</span>
                                    </button>
                                    <button type="button" class="dir-pill-btn" data-region="bali-nusra" onclick="activateRegion('bali-nusra')">
                                        <i class="fa-solid fa-umbrella-beach"></i> <span class="pill-text">Bali &amp; Nusa Tenggara</span> <span class="pill-count">1</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Mobile Region Dropdown (Visible on Mobile) -->
                            <div class="dir-select-wrap dir-region-select-mobile">
                                <label for="dirRegionSelect" class="dir-select-label" id="dirMobileRegionLabel"><i class="fa-solid fa-map-location-dot"></i> Wilayah:</label>
                                <select id="dirRegionSelect" class="dir-select-pill" onchange="activateRegion(this.value)">
                                    <option value="all" id="optMobRegionAll" data-lang-id="Semua Wilayah (54)" data-lang-en="All Regions (54)">Semua Wilayah (54)</option>
                                    <option value="jawa" id="optMobRegionJawa" data-lang-id="Jawa & DIY (39)" data-lang-en="Java & DIY (39)">Jawa &amp; DIY (39)</option>
                                    <option value="sumatera" id="optMobRegionSumatera" data-lang-id="Sumatera (10)" data-lang-en="Sumatra (10)">Sumatera (10)</option>
                                    <option value="kalimantan" id="optMobRegionKalimantan" data-lang-id="Kalimantan (2)" data-lang-en="Kalimantan (2)">Kalimantan (2)</option>
                                    <option value="sulawesi" id="optMobRegionSulawesi" data-lang-id="Sulawesi (2)" data-lang-en="Sulawesi (2)">Sulawesi (2)</option>
                                    <option value="bali-nusra" id="optMobRegionBali" data-lang-id="Bali & Nusa Tenggara (1)" data-lang-en="Bali & Nusa Tenggara (1)">Bali &amp; Nusa Tenggara (1)</option>
                                </select>
                            </div>
                        </div>

                        <div class="dir-results-summary-row">
                            <div class="dir-result-counter">
                                <i class="fa-solid fa-circle-check" style="color: #10B981;"></i> <strong id="dirFilteredCount">54</strong> <span id="dirResultUnit">Kampus</span>
                            </div>
                            <button type="button" id="dirResetFiltersBtn" class="dir-reset-btn" onclick="resetDirectoryFilters()" style="display: none;">
                                <i class="fa-solid fa-rotate-left"></i> <span id="dirResetText">Reset</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

                        <!-- Card View: 4 Structured Points (Capabilities | Status | Active | Link CSIRT) -->

            <div class="network-campus-grid" id="campusCardsContainer">

                <!-- Akademi Keperawatan Husada Karya Jaya -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('akperhuskaya')" data-campus-id="akperhuskaya" data-type="pts" data-region="jawa" data-status="developing" role="button" tabindex="0" title="Klik untuk melihat profil resmi AKPER HKJ-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-akperhuskaya.png?v=20261105_v3" alt="Logo Akademi Keperawatan Husada Karya Jaya" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-dev" data-lang-id="Proses TTIS (Belum STR)" data-lang-en="TTIS In-Progress (No STR)"><i class="fa-solid fa-hourglass-half"></i> Proses TTIS (Belum STR)</span>
                        </div>
                        <h4 class="campus-name" title="Akademi Keperawatan Husada Karya Jaya">Akademi Keperawatan Husada Karya Jaya</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Pengamanan Internal</span><span class="cp-svc-tag">Persiapan TTIS</span><span class="cp-svc-tag">Sosialisasi Siber</span><span class="cp-svc-tag">Asistensi BSSN</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">Proses Pembentukan TTIS</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-dev"><i class="fa-solid fa-hourglass-half"></i> Tahap Registrasi</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Jakarta Utara, DKI Jakarta. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN." data-lang-en="Jakarta Utara, DKI Jakarta. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.">Jakarta Utara, DKI Jakarta. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.</p>
                    </div>
                </div>

                <!-- Institut Agama Islam Negeri Bone -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('iainbone')" data-campus-id="iainbone" data-type="ptkin" data-region="sulawesi" data-status="developing" role="button" tabindex="0" title="Klik untuk melihat profil resmi IAIN Bone CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-iainbone.png?v=20261105_v3" alt="Logo Institut Agama Islam Negeri Bone" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-dev" data-lang-id="Proses TTIS (Belum STR)" data-lang-en="TTIS In-Progress (No STR)"><i class="fa-solid fa-hourglass-half"></i> Proses TTIS (Belum STR)</span>
                        </div>
                        <h4 class="campus-name" title="Institut Agama Islam Negeri Bone">Institut Agama Islam Negeri Bone</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Pengamanan Internal</span><span class="cp-svc-tag">Persiapan TTIS</span><span class="cp-svc-tag">Sosialisasi Siber</span><span class="cp-svc-tag">Asistensi BSSN</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">Proses Pembentukan TTIS</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-dev"><i class="fa-solid fa-hourglass-half"></i> Tahap Registrasi</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Watampone, Bone, Sulawesi Selatan. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN." data-lang-en="Watampone, Bone, Sulawesi Selatan. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.">Watampone, Bone, Sulawesi Selatan. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.</p>
                    </div>
                </div>

                <!-- Institut Agama Islam Negeri Curup -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('iaincurup')" data-campus-id="iaincurup" data-type="ptkin" data-region="sumatera" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi IAIN Curup CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-iaincurup.png?v=20261105_v3" alt="Logo Institut Agama Islam Negeri Curup" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Institut Agama Islam Negeri Curup">Institut Agama Islam Negeri Curup</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://tipd.iaincurup.ac.id/csirt/" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">tipd.iaincurup.ac.id/csirt <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Curup, Rejang Lebong, Bengkulu. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Curup, Rejang Lebong, Bengkulu. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Curup, Rejang Lebong, Bengkulu. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Institut Informatika dan Bisnis Darmaja -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('darmajaya')" data-campus-id="darmajaya" data-type="pts" data-region="sumatera" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi Darmajaya-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-darmajaya.png?v=20261105_v3" alt="Logo Institut Informatika dan Bisnis Darmaja" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Institut Informatika dan Bisnis Darmaja">Institut Informatika dan Bisnis Darmaja</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://csirt.darmajaya.ac.id/" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">csirt.darmajaya.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Bandar Lampung, Lampung. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Bandar Lampung, Lampung. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Bandar Lampung, Lampung. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Institut Teknologi Bandung -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('itb')" data-campus-id="itb" data-type="ptn" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi ITB-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-itb.png?v=20261105_v3" alt="Logo Institut Teknologi Bandung" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Institut Teknologi Bandung">Institut Teknologi Bandung</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://csirt.itb.ac.id/" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">csirt.itb.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Bandung, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Bandung, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Bandung, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Institut Teknologi Sepuluh Nopember -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('its')" data-campus-id="its" data-type="ptn" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi ITS-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-its.svg?v=20261105_v3" alt="Logo Institut Teknologi Sepuluh Nopember" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Institut Teknologi Sepuluh Nopember">Institut Teknologi Sepuluh Nopember</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Surabaya, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Surabaya, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Surabaya, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Politeknik Negeri Jakarta -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('pnj')" data-campus-id="pnj" data-type="ptn" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi PNJ-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-pnj.png?v=20261105_v3" alt="Logo Politeknik Negeri Jakarta" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Politeknik Negeri Jakarta">Politeknik Negeri Jakarta</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://csirt.pnj.ac.id/" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">csirt.pnj.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Depok, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Depok, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Depok, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Politeknik Sahid -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('polteksahid')" data-campus-id="polteksahid" data-type="pts" data-region="jawa" data-status="developing" role="button" tabindex="0" title="Klik untuk melihat profil resmi Poltek Sahid CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-polteksahid.png?v=20261105_v3" alt="Logo Politeknik Sahid" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-dev" data-lang-id="Proses TTIS (Belum STR)" data-lang-en="TTIS In-Progress (No STR)"><i class="fa-solid fa-hourglass-half"></i> Proses TTIS (Belum STR)</span>
                        </div>
                        <h4 class="campus-name" title="Politeknik Sahid">Politeknik Sahid</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Pengamanan Internal</span><span class="cp-svc-tag">Persiapan TTIS</span><span class="cp-svc-tag">Sosialisasi Siber</span><span class="cp-svc-tag">Asistensi BSSN</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">Proses Pembentukan TTIS</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-dev"><i class="fa-solid fa-hourglass-half"></i> Tahap Registrasi</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Tangerang Selatan, Banten. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN." data-lang-en="Tangerang Selatan, Banten. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.">Tangerang Selatan, Banten. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.</p>
                    </div>
                </div>

                <!-- Politeknik Siber dan Sandi Negara -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('poltekssn')" data-campus-id="poltekssn" data-type="ptn" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi Poltek SSN CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-poltekssn.png?v=20261105_v3" alt="Logo Politeknik Siber dan Sandi Negara" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Politeknik Siber dan Sandi Negara">Politeknik Siber dan Sandi Negara</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Bogor, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Bogor, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Bogor, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Sekolah Tinggi Manajemen Informatika dan Komputer IKMI Cirebon -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('ikmi')" data-campus-id="ikmi" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi ACAD IKMI CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-ikmi.png?v=20261105_v3" alt="Logo Sekolah Tinggi Manajemen Informatika dan Komputer IKMI Cirebon" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Sekolah Tinggi Manajemen Informatika dan Komputer IKMI Cirebon">Sekolah Tinggi Manajemen Informatika dan Komputer IKMI Cirebon</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://acad-csirt.ikmi.ac.id/" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">acad-csirt.ikmi.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Cirebon, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Cirebon, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Cirebon, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Sekolah Tinggi Pertanahan Nasional -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('stpn')" data-campus-id="stpn" data-type="ptn" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi STPN-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-stpn.svg?v=20261105_v3" alt="Logo Sekolah Tinggi Pertanahan Nasional" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Sekolah Tinggi Pertanahan Nasional">Sekolah Tinggi Pertanahan Nasional</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://stpn.ac.id/teknologi-informasi-dan-komunikasi/csirt" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">stpn.ac.id/teknologi-informasi-dan-komunikasi/csirt <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Sleman, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Sleman, D.I. Yogyakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Sleman, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Sekolah Tinggi Teknologi Bandung STT Bandung -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('sttbandung')" data-campus-id="sttbandung" data-type="pts" data-region="jawa" data-status="developing" role="button" tabindex="0" title="Klik untuk melihat profil resmi STTB-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-sttbandung.png?v=20261105_v3" alt="Logo Sekolah Tinggi Teknologi Bandung STT Bandung" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-dev" data-lang-id="Proses TTIS (Belum STR)" data-lang-en="TTIS In-Progress (No STR)"><i class="fa-solid fa-hourglass-half"></i> Proses TTIS (Belum STR)</span>
                        </div>
                        <h4 class="campus-name" title="Sekolah Tinggi Teknologi Bandung STT Bandung">Sekolah Tinggi Teknologi Bandung STT Bandung</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Pengamanan Internal</span><span class="cp-svc-tag">Persiapan TTIS</span><span class="cp-svc-tag">Sosialisasi Siber</span><span class="cp-svc-tag">Asistensi BSSN</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">Proses Pembentukan TTIS</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-dev"><i class="fa-solid fa-hourglass-half"></i> Tahap Registrasi</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Bandung, Jawa Barat. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN." data-lang-en="Bandung, Jawa Barat. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.">Bandung, Jawa Barat. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.</p>
                    </div>
                </div>

                <!-- Sekolah Tinggi Teknologi Informasi NIIT -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('sttiniit')" data-campus-id="sttiniit" data-type="pts" data-region="jawa" data-status="developing" role="button" tabindex="0" title="Klik untuk melihat profil resmi STTI NIIT CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-sttiniit.jpg?v=20261105_v3" alt="Logo Sekolah Tinggi Teknologi Informasi NIIT" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-dev" data-lang-id="Proses TTIS (Belum STR)" data-lang-en="TTIS In-Progress (No STR)"><i class="fa-solid fa-hourglass-half"></i> Proses TTIS (Belum STR)</span>
                        </div>
                        <h4 class="campus-name" title="Sekolah Tinggi Teknologi Informasi NIIT">Sekolah Tinggi Teknologi Informasi NIIT</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Pengamanan Internal</span><span class="cp-svc-tag">Persiapan TTIS</span><span class="cp-svc-tag">Sosialisasi Siber</span><span class="cp-svc-tag">Asistensi BSSN</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">Proses Pembentukan TTIS</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-dev"><i class="fa-solid fa-hourglass-half"></i> Tahap Registrasi</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Jakarta Selatan, DKI Jakarta. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN." data-lang-en="Jakarta Selatan, DKI Jakarta. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.">Jakarta Selatan, DKI Jakarta. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.</p>
                    </div>
                </div>

                <!-- Universitas 17 Agustus 1945 Jakarta -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('uta45')" data-campus-id="uta45" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UTA45-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-uta45.jpg?v=20261105_v3" alt="Logo Universitas 17 Agustus 1945 Jakarta" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas 17 Agustus 1945 Jakarta">Universitas 17 Agustus 1945 Jakarta</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://www.uta45jakarta.ac.id/csirt-uta45-jakarta/" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">www.uta45jakarta.ac.id/csirt-uta45-jakarta <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Jakarta Utara, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Jakarta Utara, DKI Jakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Jakarta Utara, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Ahmad Dahlan -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('uad')" data-campus-id="uad" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UAD-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-uad.png?v=20261105_v3" alt="Logo Universitas Ahmad Dahlan" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Ahmad Dahlan">Universitas Ahmad Dahlan</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://csirt.uad.ac.id/" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">csirt.uad.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Yogyakarta, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Yogyakarta, D.I. Yogyakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Yogyakarta, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Airlangga -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('unair')" data-campus-id="unair" data-type="ptn" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UNAIR-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-unair.png?v=20261105_v3" alt="Logo Universitas Airlangga" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Airlangga">Universitas Airlangga</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://csirt.unair.ac.id/" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">csirt.unair.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Surabaya, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Surabaya, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Surabaya, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Aisyah Pringsewu -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('uap')" data-campus-id="uap" data-type="pts" data-region="sumatera" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UAP-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-uap.png?v=20261105_v3" alt="Logo Universitas Aisyah Pringsewu" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Aisyah Pringsewu">Universitas Aisyah Pringsewu</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Pringsewu, Lampung. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Pringsewu, Lampung. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Pringsewu, Lampung. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Bhayangkara Jakarta Raya -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('ubharajaya')" data-campus-id="ubharajaya" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi CSIRT UBHARA JAYA">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-ubharajaya.png?v=20261105_v3" alt="Logo Universitas Bhayangkara Jakarta Raya" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Bhayangkara Jakarta Raya">Universitas Bhayangkara Jakarta Raya</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://csirt.ubharajaya.ac.id/" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">csirt.ubharajaya.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Bekasi, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Bekasi, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Bekasi, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Bina Bangsa Getsempena -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('ubbg')" data-campus-id="ubbg" data-type="pts" data-region="sumatera" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi CSIRT UBBG">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-ubbg.png?v=20261105_v3" alt="Logo Universitas Bina Bangsa Getsempena" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Bina Bangsa Getsempena">Universitas Bina Bangsa Getsempena</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://csirt.bbg.ac.id/" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">csirt.bbg.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Banda Aceh, Aceh. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Banda Aceh, Aceh. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Banda Aceh, Aceh. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Bina Darma -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('binadarma')" data-campus-id="binadarma" data-type="pts" data-region="sumatera" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UBD-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-binadarma.png?v=20261105_v3" alt="Logo Universitas Bina Darma" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Bina Darma">Universitas Bina Darma</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Palembang, Sumatera Selatan. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Palembang, Sumatera Selatan. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Palembang, Sumatera Selatan. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Bina Sarana Informatika -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('bsi')" data-campus-id="bsi" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi ACAD UBSI CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-bsi.png?v=20261105_v3" alt="Logo Universitas Bina Sarana Informatika" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Bina Sarana Informatika">Universitas Bina Sarana Informatika</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://csirt.bsi.ac.id/" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">csirt.bsi.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Jakarta Timur, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Jakarta Timur, DKI Jakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Jakarta Timur, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Brawijaya -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('ub')" data-campus-id="ub" data-type="ptn" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UB-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-ub.svg?v=20261105_v3" alt="Logo Universitas Brawijaya" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Brawijaya">Universitas Brawijaya</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://csirt.ub.ac.id/" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">csirt.ub.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Malang, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Malang, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Malang, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Buana Perjuangan Karawang -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('ubpkarawang')" data-campus-id="ubpkarawang" data-type="pts" data-region="jawa" data-status="developing" role="button" tabindex="0" title="Klik untuk melihat profil resmi ACAD UBP Karawang CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-ubpkarawang.png?v=20261105_v3" alt="Logo Universitas Buana Perjuangan Karawang" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-dev" data-lang-id="Proses TTIS (Belum STR)" data-lang-en="TTIS In-Progress (No STR)"><i class="fa-solid fa-hourglass-half"></i> Proses TTIS (Belum STR)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Buana Perjuangan Karawang">Universitas Buana Perjuangan Karawang</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Pengamanan Internal</span><span class="cp-svc-tag">Persiapan TTIS</span><span class="cp-svc-tag">Sosialisasi Siber</span><span class="cp-svc-tag">Asistensi BSSN</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">Proses Pembentukan TTIS</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-dev"><i class="fa-solid fa-hourglass-half"></i> Tahap Registrasi</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Karawang, Jawa Barat. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN." data-lang-en="Karawang, Jawa Barat. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.">Karawang, Jawa Barat. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.</p>
                    </div>
                </div>

                <!-- Universitas Budi Luhur -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('budiluhur')" data-campus-id="budiluhur" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi ACAD UBL CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-budiluhur.png?v=20261105_v3" alt="Logo Universitas Budi Luhur" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Budi Luhur">Universitas Budi Luhur</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://csirt.budiluhur.ac.id/" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">csirt.budiluhur.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Jakarta Selatan, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Jakarta Selatan, DKI Jakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Jakarta Selatan, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Dian Nuswantoro -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('udinus')" data-campus-id="udinus" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UDINUS-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-udinus.jpg?v=20261105_v3" alt="Logo Universitas Dian Nuswantoro" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Dian Nuswantoro">Universitas Dian Nuswantoro</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Semarang, Jawa Tengah. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Semarang, Jawa Tengah. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Semarang, Jawa Tengah. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Diponegoro -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('undip')" data-campus-id="undip" data-type="ptn" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UNDIP-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-undip.png?v=20261105_v3" alt="Logo Universitas Diponegoro" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Diponegoro">Universitas Diponegoro</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Semarang, Jawa Tengah. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Semarang, Jawa Tengah. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Semarang, Jawa Tengah. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Gadjah Mada -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('ugm')" data-campus-id="ugm" data-type="ptn" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UGM-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-ugm.svg?v=20261105_v3" alt="Logo Universitas Gadjah Mada" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Gadjah Mada">Universitas Gadjah Mada</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://csirt.ugm.ac.id/" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">csirt.ugm.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Sleman, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Sleman, D.I. Yogyakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Sleman, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Hasanuddin -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('unhas')" data-campus-id="unhas" data-type="ptn" data-region="sulawesi" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UNHAS-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-unhas.png?v=20261105_v3" alt="Logo Universitas Hasanuddin" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Hasanuddin">Universitas Hasanuddin</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Makassar, Sulawesi Selatan. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Makassar, Sulawesi Selatan. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Makassar, Sulawesi Selatan. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Indonesia -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('ui')" data-campus-id="ui" data-type="ptn" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UI-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-ui.svg?v=20261105_v3" alt="Logo Universitas Indonesia" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Indonesia">Universitas Indonesia</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Depok, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Depok, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Depok, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Islam Indonesia -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('uii')" data-campus-id="uii" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UII-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-uii.svg?v=20261105_v3" alt="Logo Universitas Islam Indonesia" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Islam Indonesia">Universitas Islam Indonesia</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://soc.uii.id/csirt/" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">soc.uii.id/csirt <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Sleman, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Sleman, D.I. Yogyakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Sleman, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Islam Negeri Prof. K.H. Saifuddin Zuhri Purwokerto -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('uinsaizu')" data-campus-id="uinsaizu" data-type="ptkin" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UIN SAIZU CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-uinsaizu.svg?v=20261105_v3" alt="Logo Universitas Islam Negeri Prof. K.H. Saifuddin Zuhri Purwokerto" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Islam Negeri Prof. K.H. Saifuddin Zuhri Purwokerto">Universitas Islam Negeri Prof. K.H. Saifuddin Zuhri Purwokerto</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://tipd.uinsaizu.ac.id/" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">tipd.uinsaizu.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Purwokerto, Jawa Tengah. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Purwokerto, Jawa Tengah. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Purwokerto, Jawa Tengah. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Islam Negeri Sultan Aji Muhammad Idris Samarinda -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('uinsi')" data-campus-id="uinsi" data-type="ptkin" data-region="kalimantan" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UINSI-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-uinsi.png?v=20261105_v3" alt="Logo Universitas Islam Negeri Sultan Aji Muhammad Idris Samarinda" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Islam Negeri Sultan Aji Muhammad Idris Samarinda">Universitas Islam Negeri Sultan Aji Muhammad Idris Samarinda</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://tipd.uinsi.ac.id/computer-security-incident-response-team-csirt/" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">tipd.uinsi.ac.id/computer-security-incident-response-team-csirt <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Samarinda, Kalimantan Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Samarinda, Kalimantan Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Samarinda, Kalimantan Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Islam Negeri Jurai Siwo Lampung -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('uinjuraisiwo')" data-campus-id="uinjuraisiwo" data-type="ptkin" data-region="sumatera" data-status="developing" role="button" tabindex="0" title="Klik untuk melihat profil resmi UIN Jurai Siwo CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-uinjuraisiwo.png?v=20261105_v3" alt="Logo Universitas Islam Negeri Jurai Siwo Lampung" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-dev" data-lang-id="Proses TTIS (Belum STR)" data-lang-en="TTIS In-Progress (No STR)"><i class="fa-solid fa-hourglass-half"></i> Proses TTIS (Belum STR)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Islam Negeri Jurai Siwo Lampung">Universitas Islam Negeri Jurai Siwo Lampung</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Pengamanan Internal</span><span class="cp-svc-tag">Persiapan TTIS</span><span class="cp-svc-tag">Sosialisasi Siber</span><span class="cp-svc-tag">Asistensi BSSN</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">Proses Pembentukan TTIS</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-dev"><i class="fa-solid fa-hourglass-half"></i> Tahap Registrasi</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Lampung. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN." data-lang-en="Lampung. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.">Lampung. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.</p>
                    </div>
                </div>

                <!-- Universitas Islam Negeri Kiai Ageng Muhammad Besari Ponorogo -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('uinponorogo')" data-campus-id="uinponorogo" data-type="ptkin" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UIN Ponorogo CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-uinponorogo.png?v=20261105_v3" alt="Logo Universitas Islam Negeri Kiai Ageng Muhammad Besari Ponorogo" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Islam Negeri Kiai Ageng Muhammad Besari Ponorogo">Universitas Islam Negeri Kiai Ageng Muhammad Besari Ponorogo</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Ponorogo, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Ponorogo, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Ponorogo, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Islam Negeri Palangka Raya -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('uinpalangka')" data-campus-id="uinpalangka" data-type="ptkin" data-region="kalimantan" data-status="developing" role="button" tabindex="0" title="Klik untuk melihat profil resmi UIN Palangka Raya CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-uinpalangka.jpg?v=20261105_v3" alt="Logo Universitas Islam Negeri Palangka Raya" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-dev" data-lang-id="Proses TTIS (Belum STR)" data-lang-en="TTIS In-Progress (No STR)"><i class="fa-solid fa-hourglass-half"></i> Proses TTIS (Belum STR)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Islam Negeri Palangka Raya">Universitas Islam Negeri Palangka Raya</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Pengamanan Internal</span><span class="cp-svc-tag">Persiapan TTIS</span><span class="cp-svc-tag">Sosialisasi Siber</span><span class="cp-svc-tag">Asistensi BSSN</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">Proses Pembentukan TTIS</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-dev"><i class="fa-solid fa-hourglass-half"></i> Tahap Registrasi</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Palangka Raya, Kalimantan Tengah. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN." data-lang-en="Palangka Raya, Kalimantan Tengah. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.">Palangka Raya, Kalimantan Tengah. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.</p>
                    </div>
                </div>

                <!-- Universitas Islam Negeri Sultan Syarif Kasim Riau -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('uinsuska')" data-campus-id="uinsuska" data-type="ptkin" data-region="sumatera" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UIN Suska CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-uinsuska.png?v=20261105_v3" alt="Logo Universitas Islam Negeri Sultan Syarif Kasim Riau" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Islam Negeri Sultan Syarif Kasim Riau">Universitas Islam Negeri Sultan Syarif Kasim Riau</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Pekanbaru, Riau. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Pekanbaru, Riau. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Pekanbaru, Riau. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Islam Negeri Sunan Gunung Djati Bandung -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('uinsgd')" data-campus-id="uinsgd" data-type="ptkin" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UIN SGD CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-uinsgd.jpg?v=20261105_v3" alt="Logo Universitas Islam Negeri Sunan Gunung Djati Bandung" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Islam Negeri Sunan Gunung Djati Bandung">Universitas Islam Negeri Sunan Gunung Djati Bandung</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Bandung, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Bandung, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Bandung, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Islam Negeri Maulana Malik Ibrahim Malang -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('uinmaliki')" data-campus-id="uinmaliki" data-type="ptkin" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UIN Maliki TTIS/CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-uinmaliki.png?v=20261105_v3" alt="Logo Universitas Islam Negeri Maulana Malik Ibrahim Malang" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Islam Negeri Maulana Malik Ibrahim Malang">Universitas Islam Negeri Maulana Malik Ibrahim Malang</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://ttis.uin-malang.ac.id/en/" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">ttis.uin-malang.ac.id/en <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Malang, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Malang, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Malang, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Jakarta Internasional -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('uniji')" data-campus-id="uniji" data-type="pts" data-region="jawa" data-status="developing" role="button" tabindex="0" title="Klik untuk melihat profil resmi UNIJI-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-uniji.png?v=20261105_v3" alt="Logo Universitas Jakarta Internasional" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-dev" data-lang-id="Proses TTIS (Belum STR)" data-lang-en="TTIS In-Progress (No STR)"><i class="fa-solid fa-hourglass-half"></i> Proses TTIS (Belum STR)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Jakarta Internasional">Universitas Jakarta Internasional</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Pengamanan Internal</span><span class="cp-svc-tag">Persiapan TTIS</span><span class="cp-svc-tag">Sosialisasi Siber</span><span class="cp-svc-tag">Asistensi BSSN</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">Proses Pembentukan TTIS</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-dev"><i class="fa-solid fa-hourglass-half"></i> Tahap Registrasi</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Jakarta Barat, DKI Jakarta. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN." data-lang-en="Jakarta Barat, DKI Jakarta. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.">Jakarta Barat, DKI Jakarta. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.</p>
                    </div>
                </div>

                <!-- Universitas Katolik Atma Jaya -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('atmajaya')" data-campus-id="atmajaya" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi Atma Jaya CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-atmajaya.svg?v=20261105_v3" alt="Logo Universitas Katolik Atma Jaya" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Katolik Atma Jaya">Universitas Katolik Atma Jaya</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Jakarta Selatan, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Jakarta Selatan, DKI Jakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Jakarta Selatan, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Kristen Maranatha Bandung -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('maranatha')" data-campus-id="maranatha" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi ACAD UK Maranatha CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-maranatha.svg?v=20261105_v3" alt="Logo Universitas Kristen Maranatha Bandung" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Kristen Maranatha Bandung">Universitas Kristen Maranatha Bandung</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Bandung, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Bandung, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Bandung, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Kristen Petra -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('ukpetra')" data-campus-id="ukpetra" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi Petra-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-ukpetra.svg?v=20261105_v3" alt="Logo Universitas Kristen Petra" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Kristen Petra">Universitas Kristen Petra</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Surabaya, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Surabaya, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Surabaya, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Kristen Satya Wacana -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('uksw')" data-campus-id="uksw" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UKSW-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-uksw.svg?v=20261105_v3" alt="Logo Universitas Kristen Satya Wacana" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Kristen Satya Wacana">Universitas Kristen Satya Wacana</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Salatiga, Jawa Tengah. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Salatiga, Jawa Tengah. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Salatiga, Jawa Tengah. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Kuningan -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('uniku')" data-campus-id="uniku" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UNIKU-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-uniku.png?v=20261105_v3" alt="Logo Universitas Kuningan" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Kuningan">Universitas Kuningan</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://csirt.uniku.ac.id/" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">csirt.uniku.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Kuningan, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Kuningan, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Kuningan, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Majalengka -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('unma')" data-campus-id="unma" data-type="pts" data-region="jawa" data-status="developing" role="button" tabindex="0" title="Klik untuk melihat profil resmi UNMA-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-unma.png?v=20261105_v3" alt="Logo Universitas Majalengka" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-dev" data-lang-id="Proses TTIS (Belum STR)" data-lang-en="TTIS In-Progress (No STR)"><i class="fa-solid fa-hourglass-half"></i> Proses TTIS (Belum STR)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Majalengka">Universitas Majalengka</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Pengamanan Internal</span><span class="cp-svc-tag">Persiapan TTIS</span><span class="cp-svc-tag">Sosialisasi Siber</span><span class="cp-svc-tag">Asistensi BSSN</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">Proses Pembentukan TTIS</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-dev"><i class="fa-solid fa-hourglass-half"></i> Tahap Registrasi</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Majalengka, Jawa Barat. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN." data-lang-en="Majalengka, Jawa Barat. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.">Majalengka, Jawa Barat. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.</p>
                    </div>
                </div>

                <!-- Universitas Mataram -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('unram')" data-campus-id="unram" data-type="ptn" data-region="bali-nusra" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UNRAM-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-unram.png?v=20261105_v3" alt="Logo Universitas Mataram" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Mataram">Universitas Mataram</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://csirt.unram.ac.id/" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">csirt.unram.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Mataram, Nusa Tenggara Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Mataram, Nusa Tenggara Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Mataram, Nusa Tenggara Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Muhammadiyah Malang -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('umm')" data-campus-id="umm" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UMM-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-umm.svg?v=20261105_v3" alt="Logo Universitas Muhammadiyah Malang" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Muhammadiyah Malang">Universitas Muhammadiyah Malang</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Malang, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Malang, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Malang, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Muhammadiyah Metro -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('ummetro')" data-campus-id="ummetro" data-type="pts" data-region="sumatera" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UM Metro CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-ummetro.png?v=20261105_v3" alt="Logo Universitas Muhammadiyah Metro" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Muhammadiyah Metro">Universitas Muhammadiyah Metro</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Metro, Lampung. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Metro, Lampung. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Metro, Lampung. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Muhammadiyah Yogyakarta -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('umy')" data-campus-id="umy" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UMY-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-umy.png?v=20261105_v3" alt="Logo Universitas Muhammadiyah Yogyakarta" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Muhammadiyah Yogyakarta">Universitas Muhammadiyah Yogyakarta</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://csirt.umy.ac.id/" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">csirt.umy.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Bantul, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Bantul, D.I. Yogyakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Bantul, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Multi Data Palembang -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('mdp')" data-campus-id="mdp" data-type="pts" data-region="sumatera" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi MDP-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-mdp.png?v=20261105_v3" alt="Logo Universitas Multi Data Palembang" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Multi Data Palembang">Universitas Multi Data Palembang</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Palembang, Sumatera Selatan. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Palembang, Sumatera Selatan. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Palembang, Sumatera Selatan. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Negeri Yogyakarta -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('uny')" data-campus-id="uny" data-type="ptn" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UNY-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-uny.svg?v=20261105_v3" alt="Logo Universitas Negeri Yogyakarta" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Negeri Yogyakarta">Universitas Negeri Yogyakarta</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://csirt.uny.ac.id/" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">csirt.uny.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Sleman, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Sleman, D.I. Yogyakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Sleman, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Nusa Mandiri -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('unm')" data-campus-id="unm" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi ACAD UNM CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-unm.png?v=20261105_v3" alt="Logo Universitas Nusa Mandiri" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Nusa Mandiri">Universitas Nusa Mandiri</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://csirt.nusamandiri.ac.id/" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">csirt.nusamandiri.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Jakarta Timur, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Jakarta Timur, DKI Jakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Jakarta Timur, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Teknokrat Indonesia -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('uti')" data-campus-id="uti" data-type="pts" data-region="sumatera" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UTI-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-uti.png?v=20261105_v3" alt="Logo Universitas Teknokrat Indonesia" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Teknokrat Indonesia">Universitas Teknokrat Indonesia</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Bandar Lampung, Lampung. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Bandar Lampung, Lampung. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Bandar Lampung, Lampung. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

                <!-- Universitas Terbuka -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('ut')" data-campus-id="ut" data-type="ptn" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UT-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-ut.svg?v=20261105_v3" alt="Logo Universitas Terbuka" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name" title="Universitas Terbuka">Universitas Terbuka</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span><span class="cp-svc-tag">Koordinasi Insiden</span><span class="cp-svc-tag">Pemantauan Siber</span><span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Tangerang Selatan, Banten. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional." data-lang-en="Tangerang Selatan, Banten. Official cyber incident response team with BSSN STR registration within the national academic cyber network.">Tangerang Selatan, Banten. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.</p>
                    </div>
                </div>

            </div>

            <!-- Empty State for Search & Filter (Cards) -->
            <div class="dir-empty-state" id="dirEmptyState" style="display: none;">
                <div class="dir-empty-icon"><i class="fa-solid fa-magnifying-glass-minus"></i></div>
                <h4 id="emptyStateTitle" data-lang-id="Tidak Ada Institusi CSIRT yang Cocok" data-lang-en="No Matching CSIRT Institutions Found">Tidak Ada Institusi CSIRT yang Cocok</h4>
                <p id="emptyStateDesc" data-lang-id="Tidak ditemukan data kampus yang sesuai dengan kata kunci atau filter saat ini. Silakan coba kata kunci lain atau setel ulang filter." data-lang-en="No campus data matched your current keyword or active filter. Please try another keyword or reset filters.">Tidak ditemukan data kampus yang sesuai dengan kata kunci atau filter saat ini. Silakan coba kata kunci lain atau setel ulang filter.</p>
                <button type="button" class="btn-org-secondary" id="btnEmptyReset" onclick="resetDirectoryFilters()">
                    <i class="fa-solid fa-rotate-left"></i> <span id="btnEmptyResetText" data-lang-id="Setel Ulang Filter" data-lang-en="Reset Filters">Setel Ulang Filter</span>
                </button>
            </div>
        </div>
    </main>

    <!-- ==========================================================================
         Campus Detail Modal (#acadCampusModal)
         ========================================================================== -->
    <div class="acad-modal-backdrop" id="acadCampusModal" role="dialog" aria-modal="true" aria-labelledby="cmUnivName" data-lenis-prevent="true" data-lenis-prevent-wheel="true" data-lenis-prevent-touch="true" style="display: none;">
        <div class="acad-modal-dialog modal-dialog-large campus-profile-modal-dialog" data-lenis-prevent="true" data-lenis-prevent-wheel="true" data-lenis-prevent-touch="true">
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
                            <span id="cmAlertBoxText">Unit ini berkoordinasi aktif dengan Pusat Operasi Keamanan Siber Nasional (Pusopskamsinas) BSSN dan Hub Sektoral <strong>ACAD-CSIRT Indonesia</strong>.</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="acad-modal-footer">
                <span class="cm-footer-note"><i class="fa-solid fa-database"></i> Database Resmi TTIS Pendidikan Tinggi Terverifikasi</span>
                <div class="cm-footer-btns">
                    <button type="button" class="btn-org-secondary" onclick="__closeCampusModal()">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ==========================================================================
         Institutional Cybersecurity Footer (2-Column ADIGSI Style)
         ========================================================================== -->
    <?php get_template_part( 'inc/acadcsirt-footer' ); ?>
</div>

<!-- ==========================================================================
     Dedicated JavaScript for Directory Filtering, Search, Modal & URL Parameters
     ========================================================================== -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    // 1. Campus Data Registry for Modal
        window.campusDataRegistry = {
    "akperhuskaya": {
        "univName": "Akademi Keperawatan Husada Karya Jaya",
        "csirtName": "AKPER HKJ-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Akademi Keperawatan Husada Karya Jaya",
        "strNumber": "Proses Pembentukan TTIS",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Jakarta Utara, DKI Jakarta",
        "email": "csirt@akperhuskaya.ac.id",
        "web": "-",
        "fullDesc": "Jakarta Utara, DKI Jakarta. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Internal",
            "Persiapan TTIS",
            "Sosialisasi Siber",
            "Asistensi BSSN"
        ],
        "logo": "logo-akperhuskaya.png"
    },
    "iainbone": {
        "univName": "Institut Agama Islam Negeri Bone",
        "csirtName": "IAIN Bone CSIRT",
        "type": "PTKIN",
        "regionBadge": "Sulawesi",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Institut Agama Islam Negeri Bone",
        "strNumber": "Proses Pembentukan TTIS",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Watampone, Bone, Sulawesi Selatan",
        "email": "csirt@iainbone.ac.id",
        "web": "-",
        "fullDesc": "Watampone, Bone, Sulawesi Selatan. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Internal",
            "Persiapan TTIS",
            "Sosialisasi Siber",
            "Asistensi BSSN"
        ],
        "logo": "logo-iainbone.png"
    },
    "iaincurup": {
        "univName": "Institut Agama Islam Negeri Curup",
        "csirtName": "IAIN Curup CSIRT",
        "type": "PTKIN",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Institut Agama Islam Negeri Curup",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Curup, Rejang Lebong, Bengkulu",
        "email": "csirt@iaincurup.ac.id",
        "web": "https://tipd.iaincurup.ac.id/csirt/",
        "fullDesc": "Curup, Rejang Lebong, Bengkulu. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-iaincurup.png"
    },
    "darmajaya": {
        "univName": "Institut Informatika dan Bisnis Darmaja",
        "csirtName": "Darmajaya-CSIRT",
        "type": "PTS",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Institut Informatika dan Bisnis Darmaja",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Bandar Lampung, Lampung",
        "email": "csirt@darmajaya.ac.id",
        "web": "https://csirt.darmajaya.ac.id/",
        "fullDesc": "Bandar Lampung, Lampung. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-darmajaya.png"
    },
    "itb": {
        "univName": "Institut Teknologi Bandung",
        "csirtName": "ITB-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Institut Teknologi Bandung",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Bandung, Jawa Barat",
        "email": "csirt@itb.ac.id",
        "web": "https://csirt.itb.ac.id/",
        "fullDesc": "Bandung, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-itb.png"
    },
    "its": {
        "univName": "Institut Teknologi Sepuluh Nopember",
        "csirtName": "ITS-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Institut Teknologi Sepuluh Nopember",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Surabaya, Jawa Timur",
        "email": "csirt@its.ac.id",
        "web": "-",
        "fullDesc": "Surabaya, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-its.svg"
    },
    "pnj": {
        "univName": "Politeknik Negeri Jakarta",
        "csirtName": "PNJ-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Politeknik Negeri Jakarta",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Depok, Jawa Barat",
        "email": "csirt@pnj.ac.id",
        "web": "https://csirt.pnj.ac.id/",
        "fullDesc": "Depok, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-pnj.png"
    },
    "polteksahid": {
        "univName": "Politeknik Sahid",
        "csirtName": "Poltek Sahid CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Politeknik Sahid",
        "strNumber": "Proses Pembentukan TTIS",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Tangerang Selatan, Banten",
        "email": "csirt@polteksahid.ac.id",
        "web": "-",
        "fullDesc": "Tangerang Selatan, Banten. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Internal",
            "Persiapan TTIS",
            "Sosialisasi Siber",
            "Asistensi BSSN"
        ],
        "logo": "logo-polteksahid.png"
    },
    "poltekssn": {
        "univName": "Politeknik Siber dan Sandi Negara",
        "csirtName": "Poltek SSN CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Politeknik Siber dan Sandi Negara",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Bogor, Jawa Barat",
        "email": "csirt@poltekssn.ac.id",
        "web": "-",
        "fullDesc": "Bogor, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-poltekssn.png"
    },
    "ikmi": {
        "univName": "Sekolah Tinggi Manajemen Informatika dan Komputer IKMI Cirebon",
        "csirtName": "ACAD IKMI CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Sekolah Tinggi Manajemen Informatika dan Komputer IKMI Cirebon",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Cirebon, Jawa Barat",
        "email": "csirt@ikmi.ac.id",
        "web": "https://acad-csirt.ikmi.ac.id/",
        "fullDesc": "Cirebon, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-ikmi.png"
    },
    "stpn": {
        "univName": "Sekolah Tinggi Pertanahan Nasional",
        "csirtName": "STPN-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Sekolah Tinggi Pertanahan Nasional",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Sleman, D.I. Yogyakarta",
        "email": "csirt@stpn.ac.id",
        "web": "https://stpn.ac.id/teknologi-informasi-dan-komunikasi/csirt",
        "fullDesc": "Sleman, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-stpn.svg"
    },
    "sttbandung": {
        "univName": "Sekolah Tinggi Teknologi Bandung STT Bandung",
        "csirtName": "STTB-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Sekolah Tinggi Teknologi Bandung STT Bandung",
        "strNumber": "Proses Pembentukan TTIS",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Bandung, Jawa Barat",
        "email": "csirt@sttbandung.ac.id",
        "web": "-",
        "fullDesc": "Bandung, Jawa Barat. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Internal",
            "Persiapan TTIS",
            "Sosialisasi Siber",
            "Asistensi BSSN"
        ],
        "logo": "logo-sttbandung.png"
    },
    "sttiniit": {
        "univName": "Sekolah Tinggi Teknologi Informasi NIIT",
        "csirtName": "STTI NIIT CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Sekolah Tinggi Teknologi Informasi NIIT",
        "strNumber": "Proses Pembentukan TTIS",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Jakarta Selatan, DKI Jakarta",
        "email": "csirt@sttiniit.ac.id",
        "web": "-",
        "fullDesc": "Jakarta Selatan, DKI Jakarta. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Internal",
            "Persiapan TTIS",
            "Sosialisasi Siber",
            "Asistensi BSSN"
        ],
        "logo": "logo-sttiniit.jpg"
    },
    "uta45": {
        "univName": "Universitas 17 Agustus 1945 Jakarta",
        "csirtName": "UTA45-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas 17 Agustus 1945 Jakarta",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Jakarta Utara, DKI Jakarta",
        "email": "csirt@uta45.ac.id",
        "web": "https://www.uta45jakarta.ac.id/csirt-uta45-jakarta/",
        "fullDesc": "Jakarta Utara, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uta45.jpg"
    },
    "uad": {
        "univName": "Universitas Ahmad Dahlan",
        "csirtName": "UAD-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Ahmad Dahlan",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Yogyakarta, D.I. Yogyakarta",
        "email": "csirt@uad.ac.id",
        "web": "https://csirt.uad.ac.id/",
        "fullDesc": "Yogyakarta, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uad.png"
    },
    "unair": {
        "univName": "Universitas Airlangga",
        "csirtName": "UNAIR-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Airlangga",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Surabaya, Jawa Timur",
        "email": "csirt@unair.ac.id",
        "web": "https://csirt.unair.ac.id/",
        "fullDesc": "Surabaya, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-unair.png"
    },
    "uap": {
        "univName": "Universitas Aisyah Pringsewu",
        "csirtName": "UAP-CSIRT",
        "type": "PTS",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Aisyah Pringsewu",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Pringsewu, Lampung",
        "email": "csirt@uap.ac.id",
        "web": "-",
        "fullDesc": "Pringsewu, Lampung. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uap.png"
    },
    "ubharajaya": {
        "univName": "Universitas Bhayangkara Jakarta Raya",
        "csirtName": "CSIRT UBHARA JAYA",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Bhayangkara Jakarta Raya",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Bekasi, Jawa Barat",
        "email": "csirt@ubharajaya.ac.id",
        "web": "https://csirt.ubharajaya.ac.id/",
        "fullDesc": "Bekasi, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-ubharajaya.png"
    },
    "ubbg": {
        "univName": "Universitas Bina Bangsa Getsempena",
        "csirtName": "CSIRT UBBG",
        "type": "PTS",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Bina Bangsa Getsempena",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Banda Aceh, Aceh",
        "email": "csirt@ubbg.ac.id",
        "web": "https://csirt.bbg.ac.id/",
        "fullDesc": "Banda Aceh, Aceh. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-ubbg.png"
    },
    "binadarma": {
        "univName": "Universitas Bina Darma",
        "csirtName": "UBD-CSIRT",
        "type": "PTS",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Bina Darma",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Palembang, Sumatera Selatan",
        "email": "csirt@binadarma.ac.id",
        "web": "-",
        "fullDesc": "Palembang, Sumatera Selatan. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-binadarma.png"
    },
    "bsi": {
        "univName": "Universitas Bina Sarana Informatika",
        "csirtName": "ACAD UBSI CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Bina Sarana Informatika",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Jakarta Timur, DKI Jakarta",
        "email": "csirt@bsi.ac.id",
        "web": "https://csirt.bsi.ac.id/",
        "fullDesc": "Jakarta Timur, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-bsi.png"
    },
    "ub": {
        "univName": "Universitas Brawijaya",
        "csirtName": "UB-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Brawijaya",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Malang, Jawa Timur",
        "email": "csirt@ub.ac.id",
        "web": "https://csirt.ub.ac.id/",
        "fullDesc": "Malang, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-ub.svg"
    },
    "ubpkarawang": {
        "univName": "Universitas Buana Perjuangan Karawang",
        "csirtName": "ACAD UBP Karawang CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Buana Perjuangan Karawang",
        "strNumber": "Proses Pembentukan TTIS",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Karawang, Jawa Barat",
        "email": "csirt@ubpkarawang.ac.id",
        "web": "-",
        "fullDesc": "Karawang, Jawa Barat. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Internal",
            "Persiapan TTIS",
            "Sosialisasi Siber",
            "Asistensi BSSN"
        ],
        "logo": "logo-ubpkarawang.png"
    },
    "budiluhur": {
        "univName": "Universitas Budi Luhur",
        "csirtName": "ACAD UBL CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Budi Luhur",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Jakarta Selatan, DKI Jakarta",
        "email": "csirt@budiluhur.ac.id",
        "web": "https://csirt.budiluhur.ac.id/",
        "fullDesc": "Jakarta Selatan, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-budiluhur.png"
    },
    "udinus": {
        "univName": "Universitas Dian Nuswantoro",
        "csirtName": "UDINUS-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Dian Nuswantoro",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Semarang, Jawa Tengah",
        "email": "csirt@udinus.ac.id",
        "web": "-",
        "fullDesc": "Semarang, Jawa Tengah. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-udinus.jpg"
    },
    "undip": {
        "univName": "Universitas Diponegoro",
        "csirtName": "UNDIP-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Diponegoro",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Semarang, Jawa Tengah",
        "email": "csirt@undip.ac.id",
        "web": "-",
        "fullDesc": "Semarang, Jawa Tengah. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-undip.png"
    },
    "ugm": {
        "univName": "Universitas Gadjah Mada",
        "csirtName": "UGM-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Gadjah Mada",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Sleman, D.I. Yogyakarta",
        "email": "csirt@ugm.ac.id",
        "web": "https://csirt.ugm.ac.id/",
        "fullDesc": "Sleman, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-ugm.svg"
    },
    "unhas": {
        "univName": "Universitas Hasanuddin",
        "csirtName": "UNHAS-CSIRT",
        "type": "PTN",
        "regionBadge": "Sulawesi",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Hasanuddin",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Makassar, Sulawesi Selatan",
        "email": "csirt@unhas.ac.id",
        "web": "-",
        "fullDesc": "Makassar, Sulawesi Selatan. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-unhas.png"
    },
    "ui": {
        "univName": "Universitas Indonesia",
        "csirtName": "UI-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Indonesia",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Depok, Jawa Barat",
        "email": "csirt@ui.ac.id",
        "web": "-",
        "fullDesc": "Depok, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-ui.svg"
    },
    "uii": {
        "univName": "Universitas Islam Indonesia",
        "csirtName": "UII-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Indonesia",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Sleman, D.I. Yogyakarta",
        "email": "csirt@uii.ac.id",
        "web": "https://soc.uii.id/csirt/",
        "fullDesc": "Sleman, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uii.svg"
    },
    "uinsaizu": {
        "univName": "Universitas Islam Negeri Prof. K.H. Saifuddin Zuhri Purwokerto",
        "csirtName": "UIN SAIZU CSIRT",
        "type": "PTKIN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Prof. K.H. Saifuddin Zuhri Purwokerto",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Purwokerto, Jawa Tengah",
        "email": "csirt@uinsaizu.ac.id",
        "web": "https://tipd.uinsaizu.ac.id/",
        "fullDesc": "Purwokerto, Jawa Tengah. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uinsaizu.svg"
    },
    "uinsi": {
        "univName": "Universitas Islam Negeri Sultan Aji Muhammad Idris Samarinda",
        "csirtName": "UINSI-CSIRT",
        "type": "PTKIN",
        "regionBadge": "Kalimantan",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Sultan Aji Muhammad Idris Samarinda",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Samarinda, Kalimantan Timur",
        "email": "csirt@uinsi.ac.id",
        "web": "https://tipd.uinsi.ac.id/computer-security-incident-response-team-csirt/",
        "fullDesc": "Samarinda, Kalimantan Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uinsi.png"
    },
    "uinjuraisiwo": {
        "univName": "Universitas Islam Negeri Jurai Siwo Lampung",
        "csirtName": "UIN Jurai Siwo CSIRT",
        "type": "PTKIN",
        "regionBadge": "Sumatera",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Jurai Siwo Lampung",
        "strNumber": "Proses Pembentukan TTIS",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Lampung",
        "email": "csirt@uinjuraisiwo.ac.id",
        "web": "-",
        "fullDesc": "Lampung. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Internal",
            "Persiapan TTIS",
            "Sosialisasi Siber",
            "Asistensi BSSN"
        ],
        "logo": "logo-uinjuraisiwo.png"
    },
    "uinponorogo": {
        "univName": "Universitas Islam Negeri Kiai Ageng Muhammad Besari Ponorogo",
        "csirtName": "UIN Ponorogo CSIRT",
        "type": "PTKIN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Kiai Ageng Muhammad Besari Ponorogo",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Ponorogo, Jawa Timur",
        "email": "csirt@uinponorogo.ac.id",
        "web": "-",
        "fullDesc": "Ponorogo, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uinponorogo.png"
    },
    "uinpalangka": {
        "univName": "Universitas Islam Negeri Palangka Raya",
        "csirtName": "UIN Palangka Raya CSIRT",
        "type": "PTKIN",
        "regionBadge": "Kalimantan",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Palangka Raya",
        "strNumber": "Proses Pembentukan TTIS",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Palangka Raya, Kalimantan Tengah",
        "email": "csirt@uinpalangka.ac.id",
        "web": "-",
        "fullDesc": "Palangka Raya, Kalimantan Tengah. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Internal",
            "Persiapan TTIS",
            "Sosialisasi Siber",
            "Asistensi BSSN"
        ],
        "logo": "logo-uinpalangka.jpg"
    },
    "uinsuska": {
        "univName": "Universitas Islam Negeri Sultan Syarif Kasim Riau",
        "csirtName": "UIN Suska CSIRT",
        "type": "PTKIN",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Sultan Syarif Kasim Riau",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Pekanbaru, Riau",
        "email": "csirt@uinsuska.ac.id",
        "web": "-",
        "fullDesc": "Pekanbaru, Riau. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uinsuska.png"
    },
    "uinsgd": {
        "univName": "Universitas Islam Negeri Sunan Gunung Djati Bandung",
        "csirtName": "UIN SGD CSIRT",
        "type": "PTKIN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Sunan Gunung Djati Bandung",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Bandung, Jawa Barat",
        "email": "csirt@uinsgd.ac.id",
        "web": "-",
        "fullDesc": "Bandung, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uinsgd.jpg"
    },
    "uinmaliki": {
        "univName": "Universitas Islam Negeri Maulana Malik Ibrahim Malang",
        "csirtName": "UIN Maliki TTIS/CSIRT",
        "type": "PTKIN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Maulana Malik Ibrahim Malang",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Malang, Jawa Timur",
        "email": "csirt@uinmaliki.ac.id",
        "web": "https://ttis.uin-malang.ac.id/en/",
        "fullDesc": "Malang, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uinmaliki.png"
    },
    "uniji": {
        "univName": "Universitas Jakarta Internasional",
        "csirtName": "UNIJI-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Jakarta Internasional",
        "strNumber": "Proses Pembentukan TTIS",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Jakarta Barat, DKI Jakarta",
        "email": "csirt@uniji.ac.id",
        "web": "-",
        "fullDesc": "Jakarta Barat, DKI Jakarta. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Internal",
            "Persiapan TTIS",
            "Sosialisasi Siber",
            "Asistensi BSSN"
        ],
        "logo": "logo-uniji.png"
    },
    "atmajaya": {
        "univName": "Universitas Katolik Atma Jaya",
        "csirtName": "Atma Jaya CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Katolik Atma Jaya",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Jakarta Selatan, DKI Jakarta",
        "email": "csirt@atmajaya.ac.id",
        "web": "-",
        "fullDesc": "Jakarta Selatan, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-atmajaya.svg"
    },
    "maranatha": {
        "univName": "Universitas Kristen Maranatha Bandung",
        "csirtName": "ACAD UK Maranatha CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Kristen Maranatha Bandung",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Bandung, Jawa Barat",
        "email": "csirt@maranatha.ac.id",
        "web": "-",
        "fullDesc": "Bandung, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-maranatha.svg"
    },
    "ukpetra": {
        "univName": "Universitas Kristen Petra",
        "csirtName": "Petra-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Kristen Petra",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Surabaya, Jawa Timur",
        "email": "csirt@ukpetra.ac.id",
        "web": "-",
        "fullDesc": "Surabaya, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-ukpetra.svg"
    },
    "uksw": {
        "univName": "Universitas Kristen Satya Wacana",
        "csirtName": "UKSW-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Kristen Satya Wacana",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Salatiga, Jawa Tengah",
        "email": "csirt@uksw.ac.id",
        "web": "-",
        "fullDesc": "Salatiga, Jawa Tengah. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uksw.svg"
    },
    "uniku": {
        "univName": "Universitas Kuningan",
        "csirtName": "UNIKU-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Kuningan",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Kuningan, Jawa Barat",
        "email": "csirt@uniku.ac.id",
        "web": "https://csirt.uniku.ac.id/",
        "fullDesc": "Kuningan, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uniku.png"
    },
    "unma": {
        "univName": "Universitas Majalengka",
        "csirtName": "UNMA-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Majalengka",
        "strNumber": "Proses Pembentukan TTIS",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Majalengka, Jawa Barat",
        "email": "csirt@unma.ac.id",
        "web": "-",
        "fullDesc": "Majalengka, Jawa Barat. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Internal",
            "Persiapan TTIS",
            "Sosialisasi Siber",
            "Asistensi BSSN"
        ],
        "logo": "logo-unma.png"
    },
    "unram": {
        "univName": "Universitas Mataram",
        "csirtName": "UNRAM-CSIRT",
        "type": "PTN",
        "regionBadge": "Bali & Nusa Tenggara",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Mataram",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Mataram, Nusa Tenggara Barat",
        "email": "csirt@unram.ac.id",
        "web": "https://csirt.unram.ac.id/",
        "fullDesc": "Mataram, Nusa Tenggara Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-unram.png"
    },
    "umm": {
        "univName": "Universitas Muhammadiyah Malang",
        "csirtName": "UMM-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Muhammadiyah Malang",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Malang, Jawa Timur",
        "email": "csirt@umm.ac.id",
        "web": "-",
        "fullDesc": "Malang, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-umm.svg"
    },
    "ummetro": {
        "univName": "Universitas Muhammadiyah Metro",
        "csirtName": "UM Metro CSIRT",
        "type": "PTS",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Muhammadiyah Metro",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Metro, Lampung",
        "email": "csirt@ummetro.ac.id",
        "web": "-",
        "fullDesc": "Metro, Lampung. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-ummetro.png"
    },
    "umy": {
        "univName": "Universitas Muhammadiyah Yogyakarta",
        "csirtName": "UMY-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Muhammadiyah Yogyakarta",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Bantul, D.I. Yogyakarta",
        "email": "csirt@umy.ac.id",
        "web": "https://csirt.umy.ac.id/",
        "fullDesc": "Bantul, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-umy.png"
    },
    "mdp": {
        "univName": "Universitas Multi Data Palembang",
        "csirtName": "MDP-CSIRT",
        "type": "PTS",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Multi Data Palembang",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Palembang, Sumatera Selatan",
        "email": "csirt@mdp.ac.id",
        "web": "-",
        "fullDesc": "Palembang, Sumatera Selatan. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-mdp.png"
    },
    "uny": {
        "univName": "Universitas Negeri Yogyakarta",
        "csirtName": "UNY-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Negeri Yogyakarta",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Sleman, D.I. Yogyakarta",
        "email": "csirt@uny.ac.id",
        "web": "https://csirt.uny.ac.id/",
        "fullDesc": "Sleman, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uny.svg"
    },
    "unm": {
        "univName": "Universitas Nusa Mandiri",
        "csirtName": "ACAD UNM CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Nusa Mandiri",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Jakarta Timur, DKI Jakarta",
        "email": "csirt@unm.ac.id",
        "web": "https://csirt.nusamandiri.ac.id/",
        "fullDesc": "Jakarta Timur, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-unm.png"
    },
    "uti": {
        "univName": "Universitas Teknokrat Indonesia",
        "csirtName": "UTI-CSIRT",
        "type": "PTS",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Teknokrat Indonesia",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Bandar Lampung, Lampung",
        "email": "csirt@uti.ac.id",
        "web": "-",
        "fullDesc": "Bandar Lampung, Lampung. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uti.png"
    },
    "ut": {
        "univName": "Universitas Terbuka",
        "csirtName": "UT-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Terbuka",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
        "province": "Tangerang Selatan, Banten",
        "email": "csirt@ut.ac.id",
        "web": "-",
        "fullDesc": "Tangerang Selatan, Banten. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-ut.svg"
    }
};

    window.campusDataRegistryEn = {
    "akperhuskaya": {
        "univName": "Akademi Keperawatan Husada Karya Jaya",
        "csirtName": "AKPER HKJ-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "In Formation (No STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Akademi Keperawatan Husada Karya Jaya",
        "strNumber": "TTIS Accelerated Formation Stage",
        "date": "Under TTIS Formation",
        "rfcCompliance": "TTIS Profile & Guidelines Drafting",
        "province": "Jakarta Utara, DKI Jakarta",
        "email": "csirt@akperhuskaya.ac.id",
        "web": "-",
        "fullDesc": "Jakarta Utara, DKI Jakarta. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.",
        "services": [
            "Internal Defense",
            "TTIS Preparation",
            "Cyber Awareness",
            "BSSN Assistance"
        ],
        "logo": "logo-akperhuskaya.png"
    },
    "iainbone": {
        "univName": "Institut Agama Islam Negeri Bone",
        "csirtName": "IAIN Bone CSIRT",
        "type": "Islamic State (PTKIN)",
        "regionBadge": "Sulawesi",
        "statusText": "In Formation (No STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Institut Agama Islam Negeri Bone",
        "strNumber": "TTIS Accelerated Formation Stage",
        "date": "Under TTIS Formation",
        "rfcCompliance": "TTIS Profile & Guidelines Drafting",
        "province": "Watampone, Bone, Sulawesi Selatan",
        "email": "csirt@iainbone.ac.id",
        "web": "-",
        "fullDesc": "Watampone, Bone, Sulawesi Selatan. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.",
        "services": [
            "Internal Defense",
            "TTIS Preparation",
            "Cyber Awareness",
            "BSSN Assistance"
        ],
        "logo": "logo-iainbone.png"
    },
    "iaincurup": {
        "univName": "Institut Agama Islam Negeri Curup",
        "csirtName": "IAIN Curup CSIRT",
        "type": "Islamic State (PTKIN)",
        "regionBadge": "Sumatera",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Institut Agama Islam Negeri Curup",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Curup, Rejang Lebong, Bengkulu",
        "email": "csirt@iaincurup.ac.id",
        "web": "https://tipd.iaincurup.ac.id/csirt/",
        "fullDesc": "Curup, Rejang Lebong, Bengkulu. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-iaincurup.png"
    },
    "darmajaya": {
        "univName": "Institut Informatika dan Bisnis Darmaja",
        "csirtName": "Darmajaya-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Sumatera",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Institut Informatika dan Bisnis Darmaja",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Bandar Lampung, Lampung",
        "email": "csirt@darmajaya.ac.id",
        "web": "https://csirt.darmajaya.ac.id/",
        "fullDesc": "Bandar Lampung, Lampung. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-darmajaya.png"
    },
    "itb": {
        "univName": "Institut Teknologi Bandung",
        "csirtName": "ITB-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Institut Teknologi Bandung",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Bandung, Jawa Barat",
        "email": "csirt@itb.ac.id",
        "web": "https://csirt.itb.ac.id/",
        "fullDesc": "Bandung, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-itb.png"
    },
    "its": {
        "univName": "Institut Teknologi Sepuluh Nopember",
        "csirtName": "ITS-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Institut Teknologi Sepuluh Nopember",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Surabaya, Jawa Timur",
        "email": "csirt@its.ac.id",
        "web": "-",
        "fullDesc": "Surabaya, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-its.svg"
    },
    "pnj": {
        "univName": "Politeknik Negeri Jakarta",
        "csirtName": "PNJ-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Politeknik Negeri Jakarta",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Depok, Jawa Barat",
        "email": "csirt@pnj.ac.id",
        "web": "https://csirt.pnj.ac.id/",
        "fullDesc": "Depok, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-pnj.png"
    },
    "polteksahid": {
        "univName": "Politeknik Sahid",
        "csirtName": "Poltek Sahid CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "In Formation (No STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Politeknik Sahid",
        "strNumber": "TTIS Accelerated Formation Stage",
        "date": "Under TTIS Formation",
        "rfcCompliance": "TTIS Profile & Guidelines Drafting",
        "province": "Tangerang Selatan, Banten",
        "email": "csirt@polteksahid.ac.id",
        "web": "-",
        "fullDesc": "Tangerang Selatan, Banten. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.",
        "services": [
            "Internal Defense",
            "TTIS Preparation",
            "Cyber Awareness",
            "BSSN Assistance"
        ],
        "logo": "logo-polteksahid.png"
    },
    "poltekssn": {
        "univName": "Politeknik Siber dan Sandi Negara",
        "csirtName": "Poltek SSN CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Politeknik Siber dan Sandi Negara",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Bogor, Jawa Barat",
        "email": "csirt@poltekssn.ac.id",
        "web": "-",
        "fullDesc": "Bogor, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-poltekssn.png"
    },
    "ikmi": {
        "univName": "Sekolah Tinggi Manajemen Informatika dan Komputer IKMI Cirebon",
        "csirtName": "ACAD IKMI CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Sekolah Tinggi Manajemen Informatika dan Komputer IKMI Cirebon",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Cirebon, Jawa Barat",
        "email": "csirt@ikmi.ac.id",
        "web": "https://acad-csirt.ikmi.ac.id/",
        "fullDesc": "Cirebon, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-ikmi.png"
    },
    "stpn": {
        "univName": "Sekolah Tinggi Pertanahan Nasional",
        "csirtName": "STPN-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Sekolah Tinggi Pertanahan Nasional",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Sleman, D.I. Yogyakarta",
        "email": "csirt@stpn.ac.id",
        "web": "https://stpn.ac.id/teknologi-informasi-dan-komunikasi/csirt",
        "fullDesc": "Sleman, D.I. Yogyakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-stpn.svg"
    },
    "sttbandung": {
        "univName": "Sekolah Tinggi Teknologi Bandung STT Bandung",
        "csirtName": "STTB-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "In Formation (No STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Sekolah Tinggi Teknologi Bandung STT Bandung",
        "strNumber": "TTIS Accelerated Formation Stage",
        "date": "Under TTIS Formation",
        "rfcCompliance": "TTIS Profile & Guidelines Drafting",
        "province": "Bandung, Jawa Barat",
        "email": "csirt@sttbandung.ac.id",
        "web": "-",
        "fullDesc": "Bandung, Jawa Barat. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.",
        "services": [
            "Internal Defense",
            "TTIS Preparation",
            "Cyber Awareness",
            "BSSN Assistance"
        ],
        "logo": "logo-sttbandung.png"
    },
    "sttiniit": {
        "univName": "Sekolah Tinggi Teknologi Informasi NIIT",
        "csirtName": "STTI NIIT CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "In Formation (No STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Sekolah Tinggi Teknologi Informasi NIIT",
        "strNumber": "TTIS Accelerated Formation Stage",
        "date": "Under TTIS Formation",
        "rfcCompliance": "TTIS Profile & Guidelines Drafting",
        "province": "Jakarta Selatan, DKI Jakarta",
        "email": "csirt@sttiniit.ac.id",
        "web": "-",
        "fullDesc": "Jakarta Selatan, DKI Jakarta. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.",
        "services": [
            "Internal Defense",
            "TTIS Preparation",
            "Cyber Awareness",
            "BSSN Assistance"
        ],
        "logo": "logo-sttiniit.jpg"
    },
    "uta45": {
        "univName": "Universitas 17 Agustus 1945 Jakarta",
        "csirtName": "UTA45-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas 17 Agustus 1945 Jakarta",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Jakarta Utara, DKI Jakarta",
        "email": "csirt@uta45.ac.id",
        "web": "https://www.uta45jakarta.ac.id/csirt-uta45-jakarta/",
        "fullDesc": "Jakarta Utara, DKI Jakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uta45.jpg"
    },
    "uad": {
        "univName": "Universitas Ahmad Dahlan",
        "csirtName": "UAD-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Ahmad Dahlan",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Yogyakarta, D.I. Yogyakarta",
        "email": "csirt@uad.ac.id",
        "web": "https://csirt.uad.ac.id/",
        "fullDesc": "Yogyakarta, D.I. Yogyakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uad.png"
    },
    "unair": {
        "univName": "Universitas Airlangga",
        "csirtName": "UNAIR-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Airlangga",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Surabaya, Jawa Timur",
        "email": "csirt@unair.ac.id",
        "web": "https://csirt.unair.ac.id/",
        "fullDesc": "Surabaya, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-unair.png"
    },
    "uap": {
        "univName": "Universitas Aisyah Pringsewu",
        "csirtName": "UAP-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Sumatera",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Aisyah Pringsewu",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Pringsewu, Lampung",
        "email": "csirt@uap.ac.id",
        "web": "-",
        "fullDesc": "Pringsewu, Lampung. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uap.png"
    },
    "ubharajaya": {
        "univName": "Universitas Bhayangkara Jakarta Raya",
        "csirtName": "CSIRT UBHARA JAYA",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Bhayangkara Jakarta Raya",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Bekasi, Jawa Barat",
        "email": "csirt@ubharajaya.ac.id",
        "web": "https://csirt.ubharajaya.ac.id/",
        "fullDesc": "Bekasi, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-ubharajaya.png"
    },
    "ubbg": {
        "univName": "Universitas Bina Bangsa Getsempena",
        "csirtName": "CSIRT UBBG",
        "type": "Private (PTS)",
        "regionBadge": "Sumatera",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Bina Bangsa Getsempena",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Banda Aceh, Aceh",
        "email": "csirt@ubbg.ac.id",
        "web": "https://csirt.bbg.ac.id/",
        "fullDesc": "Banda Aceh, Aceh. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-ubbg.png"
    },
    "binadarma": {
        "univName": "Universitas Bina Darma",
        "csirtName": "UBD-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Sumatera",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Bina Darma",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Palembang, Sumatera Selatan",
        "email": "csirt@binadarma.ac.id",
        "web": "-",
        "fullDesc": "Palembang, Sumatera Selatan. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-binadarma.png"
    },
    "bsi": {
        "univName": "Universitas Bina Sarana Informatika",
        "csirtName": "ACAD UBSI CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Bina Sarana Informatika",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Jakarta Timur, DKI Jakarta",
        "email": "csirt@bsi.ac.id",
        "web": "https://csirt.bsi.ac.id/",
        "fullDesc": "Jakarta Timur, DKI Jakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-bsi.png"
    },
    "ub": {
        "univName": "Universitas Brawijaya",
        "csirtName": "UB-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Brawijaya",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Malang, Jawa Timur",
        "email": "csirt@ub.ac.id",
        "web": "https://csirt.ub.ac.id/",
        "fullDesc": "Malang, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-ub.svg"
    },
    "ubpkarawang": {
        "univName": "Universitas Buana Perjuangan Karawang",
        "csirtName": "ACAD UBP Karawang CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "In Formation (No STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Buana Perjuangan Karawang",
        "strNumber": "TTIS Accelerated Formation Stage",
        "date": "Under TTIS Formation",
        "rfcCompliance": "TTIS Profile & Guidelines Drafting",
        "province": "Karawang, Jawa Barat",
        "email": "csirt@ubpkarawang.ac.id",
        "web": "-",
        "fullDesc": "Karawang, Jawa Barat. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.",
        "services": [
            "Internal Defense",
            "TTIS Preparation",
            "Cyber Awareness",
            "BSSN Assistance"
        ],
        "logo": "logo-ubpkarawang.png"
    },
    "budiluhur": {
        "univName": "Universitas Budi Luhur",
        "csirtName": "ACAD UBL CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Budi Luhur",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Jakarta Selatan, DKI Jakarta",
        "email": "csirt@budiluhur.ac.id",
        "web": "https://csirt.budiluhur.ac.id/",
        "fullDesc": "Jakarta Selatan, DKI Jakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-budiluhur.png"
    },
    "udinus": {
        "univName": "Universitas Dian Nuswantoro",
        "csirtName": "UDINUS-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Dian Nuswantoro",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Semarang, Jawa Tengah",
        "email": "csirt@udinus.ac.id",
        "web": "-",
        "fullDesc": "Semarang, Jawa Tengah. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-udinus.jpg"
    },
    "undip": {
        "univName": "Universitas Diponegoro",
        "csirtName": "UNDIP-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Diponegoro",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Semarang, Jawa Tengah",
        "email": "csirt@undip.ac.id",
        "web": "-",
        "fullDesc": "Semarang, Jawa Tengah. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-undip.png"
    },
    "ugm": {
        "univName": "Universitas Gadjah Mada",
        "csirtName": "UGM-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Gadjah Mada",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Sleman, D.I. Yogyakarta",
        "email": "csirt@ugm.ac.id",
        "web": "https://csirt.ugm.ac.id/",
        "fullDesc": "Sleman, D.I. Yogyakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-ugm.svg"
    },
    "unhas": {
        "univName": "Universitas Hasanuddin",
        "csirtName": "UNHAS-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Sulawesi",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Hasanuddin",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Makassar, Sulawesi Selatan",
        "email": "csirt@unhas.ac.id",
        "web": "-",
        "fullDesc": "Makassar, Sulawesi Selatan. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-unhas.png"
    },
    "ui": {
        "univName": "Universitas Indonesia",
        "csirtName": "UI-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Indonesia",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Depok, Jawa Barat",
        "email": "csirt@ui.ac.id",
        "web": "-",
        "fullDesc": "Depok, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-ui.svg"
    },
    "uii": {
        "univName": "Universitas Islam Indonesia",
        "csirtName": "UII-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Indonesia",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Sleman, D.I. Yogyakarta",
        "email": "csirt@uii.ac.id",
        "web": "https://soc.uii.id/csirt/",
        "fullDesc": "Sleman, D.I. Yogyakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uii.svg"
    },
    "uinsaizu": {
        "univName": "Universitas Islam Negeri Prof. K.H. Saifuddin Zuhri Purwokerto",
        "csirtName": "UIN SAIZU CSIRT",
        "type": "Islamic State (PTKIN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Prof. K.H. Saifuddin Zuhri Purwokerto",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Purwokerto, Jawa Tengah",
        "email": "csirt@uinsaizu.ac.id",
        "web": "https://tipd.uinsaizu.ac.id/",
        "fullDesc": "Purwokerto, Jawa Tengah. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uinsaizu.svg"
    },
    "uinsi": {
        "univName": "Universitas Islam Negeri Sultan Aji Muhammad Idris Samarinda",
        "csirtName": "UINSI-CSIRT",
        "type": "Islamic State (PTKIN)",
        "regionBadge": "Kalimantan",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Sultan Aji Muhammad Idris Samarinda",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Samarinda, Kalimantan Timur",
        "email": "csirt@uinsi.ac.id",
        "web": "https://tipd.uinsi.ac.id/computer-security-incident-response-team-csirt/",
        "fullDesc": "Samarinda, Kalimantan Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uinsi.png"
    },
    "uinjuraisiwo": {
        "univName": "Universitas Islam Negeri Jurai Siwo Lampung",
        "csirtName": "UIN Jurai Siwo CSIRT",
        "type": "Islamic State (PTKIN)",
        "regionBadge": "Sumatera",
        "statusText": "In Formation (No STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Jurai Siwo Lampung",
        "strNumber": "TTIS Accelerated Formation Stage",
        "date": "Under TTIS Formation",
        "rfcCompliance": "TTIS Profile & Guidelines Drafting",
        "province": "Lampung",
        "email": "csirt@uinjuraisiwo.ac.id",
        "web": "-",
        "fullDesc": "Lampung. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.",
        "services": [
            "Internal Defense",
            "TTIS Preparation",
            "Cyber Awareness",
            "BSSN Assistance"
        ],
        "logo": "logo-uinjuraisiwo.png"
    },
    "uinponorogo": {
        "univName": "Universitas Islam Negeri Kiai Ageng Muhammad Besari Ponorogo",
        "csirtName": "UIN Ponorogo CSIRT",
        "type": "Islamic State (PTKIN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Kiai Ageng Muhammad Besari Ponorogo",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Ponorogo, Jawa Timur",
        "email": "csirt@uinponorogo.ac.id",
        "web": "-",
        "fullDesc": "Ponorogo, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uinponorogo.png"
    },
    "uinpalangka": {
        "univName": "Universitas Islam Negeri Palangka Raya",
        "csirtName": "UIN Palangka Raya CSIRT",
        "type": "Islamic State (PTKIN)",
        "regionBadge": "Kalimantan",
        "statusText": "In Formation (No STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Palangka Raya",
        "strNumber": "TTIS Accelerated Formation Stage",
        "date": "Under TTIS Formation",
        "rfcCompliance": "TTIS Profile & Guidelines Drafting",
        "province": "Palangka Raya, Kalimantan Tengah",
        "email": "csirt@uinpalangka.ac.id",
        "web": "-",
        "fullDesc": "Palangka Raya, Kalimantan Tengah. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.",
        "services": [
            "Internal Defense",
            "TTIS Preparation",
            "Cyber Awareness",
            "BSSN Assistance"
        ],
        "logo": "logo-uinpalangka.jpg"
    },
    "uinsuska": {
        "univName": "Universitas Islam Negeri Sultan Syarif Kasim Riau",
        "csirtName": "UIN Suska CSIRT",
        "type": "Islamic State (PTKIN)",
        "regionBadge": "Sumatera",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Sultan Syarif Kasim Riau",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Pekanbaru, Riau",
        "email": "csirt@uinsuska.ac.id",
        "web": "-",
        "fullDesc": "Pekanbaru, Riau. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uinsuska.png"
    },
    "uinsgd": {
        "univName": "Universitas Islam Negeri Sunan Gunung Djati Bandung",
        "csirtName": "UIN SGD CSIRT",
        "type": "Islamic State (PTKIN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Sunan Gunung Djati Bandung",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Bandung, Jawa Barat",
        "email": "csirt@uinsgd.ac.id",
        "web": "-",
        "fullDesc": "Bandung, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uinsgd.jpg"
    },
    "uinmaliki": {
        "univName": "Universitas Islam Negeri Maulana Malik Ibrahim Malang",
        "csirtName": "UIN Maliki TTIS/CSIRT",
        "type": "Islamic State (PTKIN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Maulana Malik Ibrahim Malang",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Malang, Jawa Timur",
        "email": "csirt@uinmaliki.ac.id",
        "web": "https://ttis.uin-malang.ac.id/en/",
        "fullDesc": "Malang, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uinmaliki.png"
    },
    "uniji": {
        "univName": "Universitas Jakarta Internasional",
        "csirtName": "UNIJI-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "In Formation (No STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Jakarta Internasional",
        "strNumber": "TTIS Accelerated Formation Stage",
        "date": "Under TTIS Formation",
        "rfcCompliance": "TTIS Profile & Guidelines Drafting",
        "province": "Jakarta Barat, DKI Jakarta",
        "email": "csirt@uniji.ac.id",
        "web": "-",
        "fullDesc": "Jakarta Barat, DKI Jakarta. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.",
        "services": [
            "Internal Defense",
            "TTIS Preparation",
            "Cyber Awareness",
            "BSSN Assistance"
        ],
        "logo": "logo-uniji.png"
    },
    "atmajaya": {
        "univName": "Universitas Katolik Atma Jaya",
        "csirtName": "Atma Jaya CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Katolik Atma Jaya",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Jakarta Selatan, DKI Jakarta",
        "email": "csirt@atmajaya.ac.id",
        "web": "-",
        "fullDesc": "Jakarta Selatan, DKI Jakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-atmajaya.svg"
    },
    "maranatha": {
        "univName": "Universitas Kristen Maranatha Bandung",
        "csirtName": "ACAD UK Maranatha CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Kristen Maranatha Bandung",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Bandung, Jawa Barat",
        "email": "csirt@maranatha.ac.id",
        "web": "-",
        "fullDesc": "Bandung, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-maranatha.svg"
    },
    "ukpetra": {
        "univName": "Universitas Kristen Petra",
        "csirtName": "Petra-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Kristen Petra",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Surabaya, Jawa Timur",
        "email": "csirt@ukpetra.ac.id",
        "web": "-",
        "fullDesc": "Surabaya, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-ukpetra.svg"
    },
    "uksw": {
        "univName": "Universitas Kristen Satya Wacana",
        "csirtName": "UKSW-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Kristen Satya Wacana",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Salatiga, Jawa Tengah",
        "email": "csirt@uksw.ac.id",
        "web": "-",
        "fullDesc": "Salatiga, Jawa Tengah. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uksw.svg"
    },
    "uniku": {
        "univName": "Universitas Kuningan",
        "csirtName": "UNIKU-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Kuningan",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Kuningan, Jawa Barat",
        "email": "csirt@uniku.ac.id",
        "web": "https://csirt.uniku.ac.id/",
        "fullDesc": "Kuningan, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uniku.png"
    },
    "unma": {
        "univName": "Universitas Majalengka",
        "csirtName": "UNMA-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "In Formation (No STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Majalengka",
        "strNumber": "TTIS Accelerated Formation Stage",
        "date": "Under TTIS Formation",
        "rfcCompliance": "TTIS Profile & Guidelines Drafting",
        "province": "Majalengka, Jawa Barat",
        "email": "csirt@unma.ac.id",
        "web": "-",
        "fullDesc": "Majalengka, Jawa Barat. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.",
        "services": [
            "Internal Defense",
            "TTIS Preparation",
            "Cyber Awareness",
            "BSSN Assistance"
        ],
        "logo": "logo-unma.png"
    },
    "unram": {
        "univName": "Universitas Mataram",
        "csirtName": "UNRAM-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Bali & Nusa Tenggara",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Mataram",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Mataram, Nusa Tenggara Barat",
        "email": "csirt@unram.ac.id",
        "web": "https://csirt.unram.ac.id/",
        "fullDesc": "Mataram, Nusa Tenggara Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-unram.png"
    },
    "umm": {
        "univName": "Universitas Muhammadiyah Malang",
        "csirtName": "UMM-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Muhammadiyah Malang",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Malang, Jawa Timur",
        "email": "csirt@umm.ac.id",
        "web": "-",
        "fullDesc": "Malang, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-umm.svg"
    },
    "ummetro": {
        "univName": "Universitas Muhammadiyah Metro",
        "csirtName": "UM Metro CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Sumatera",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Muhammadiyah Metro",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Metro, Lampung",
        "email": "csirt@ummetro.ac.id",
        "web": "-",
        "fullDesc": "Metro, Lampung. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-ummetro.png"
    },
    "umy": {
        "univName": "Universitas Muhammadiyah Yogyakarta",
        "csirtName": "UMY-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Muhammadiyah Yogyakarta",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Bantul, D.I. Yogyakarta",
        "email": "csirt@umy.ac.id",
        "web": "https://csirt.umy.ac.id/",
        "fullDesc": "Bantul, D.I. Yogyakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-umy.png"
    },
    "mdp": {
        "univName": "Universitas Multi Data Palembang",
        "csirtName": "MDP-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Sumatera",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Multi Data Palembang",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Palembang, Sumatera Selatan",
        "email": "csirt@mdp.ac.id",
        "web": "-",
        "fullDesc": "Palembang, Sumatera Selatan. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-mdp.png"
    },
    "uny": {
        "univName": "Universitas Negeri Yogyakarta",
        "csirtName": "UNY-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Negeri Yogyakarta",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Sleman, D.I. Yogyakarta",
        "email": "csirt@uny.ac.id",
        "web": "https://csirt.uny.ac.id/",
        "fullDesc": "Sleman, D.I. Yogyakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uny.svg"
    },
    "unm": {
        "univName": "Universitas Nusa Mandiri",
        "csirtName": "ACAD UNM CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Nusa Mandiri",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Jakarta Timur, DKI Jakarta",
        "email": "csirt@unm.ac.id",
        "web": "https://csirt.nusamandiri.ac.id/",
        "fullDesc": "Jakarta Timur, DKI Jakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-unm.png"
    },
    "uti": {
        "univName": "Universitas Teknokrat Indonesia",
        "csirtName": "UTI-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Sumatera",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Teknokrat Indonesia",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Bandar Lampung, Lampung",
        "email": "csirt@uti.ac.id",
        "web": "-",
        "fullDesc": "Bandar Lampung, Lampung. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uti.png"
    },
    "ut": {
        "univName": "Universitas Terbuka",
        "csirtName": "UT-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Terbuka",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "RFC 2350 Registered & Published",
        "province": "Tangerang Selatan, Banten",
        "email": "csirt@ut.ac.id",
        "web": "-",
        "fullDesc": "Tangerang Selatan, Banten. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-ut.svg"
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
    var filteredCounter = document.getElementById("dirFilteredCount");
    var emptyState = document.getElementById("dirEmptyState");
    var cardsWrap = document.getElementById("campusCardsContainer");
    var resetBtn = document.getElementById("dirResetFiltersBtn");
    var clearSearchBtn = document.getElementById("dirSearchClearBtn");

    // 3. Core Filter Function (Card Grid)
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
        var cards = document.querySelectorAll("#campusCardsContainer .campus-card");

        // Filter cards
        cards.forEach(function (card) {
            var cardType = card.getAttribute("data-type") || "";
            var cardRegion = card.getAttribute("data-region") || "";
            var cardStatus = card.getAttribute("data-status") || "";
            var cardText = card.textContent.toLowerCase();

            var matchSearch = !currentFilter.search || cardText.indexOf(currentFilter.search) !== -1;
            var matchStatus = currentFilter.status === "all" || cardStatus === currentFilter.status;
            var matchType = currentFilter.type === "all" || cardType === currentFilter.type;
            var matchRegion = currentFilter.region === "all" || cardRegion === currentFilter.region;

            if (matchSearch && matchStatus && matchType && matchRegion) {
                card.classList.remove("is-hidden");
                card.setAttribute("data-hidden", "false");
                card.style.removeProperty("display");
                card.style.display = "";
                visibleCount++;
            } else {
                card.classList.add("is-hidden");
                card.setAttribute("data-hidden", "true");
                card.style.setProperty("display", "none", "important");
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
            if (cardsWrap) cardsWrap.style.setProperty("display", "none", "important");
        } else {
            if (emptyState) emptyState.style.display = "none";
            if (cardsWrap) {
                cardsWrap.style.removeProperty("display");
                cardsWrap.style.display = "";
            }
        }
    };

    // 4. Region Switcher
    window.activateRegion = function (regKey) {
        if (!regKey) regKey = "all";
        currentFilter.region = regKey;

        // Sync Desktop Pills
        var pills = document.querySelectorAll(".dir-pill-btn");
        pills.forEach(function (pill) {
            var pReg = pill.getAttribute("data-region") || "all";
            if (pReg === regKey) {
                pill.classList.add("active");
            } else {
                pill.classList.remove("active");
            }
        });

        // Sync Mobile Select Dropdown
        var regSelect = document.getElementById("dirRegionSelect");
        if (regSelect && regSelect.value !== regKey) {
            regSelect.value = regKey;
        }

        filterDirectory();
    };

    // 6. Reset Filters
    window.resetDirectoryFilters = function () {
        var searchInput = document.getElementById("dirLiveSearchInput");
        var statusSelect = document.getElementById("dirStatusSelect");
        var typeSelect = document.getElementById("dirTypeSelect");
        var regionSelect = document.getElementById("dirRegionSelect");

        if (searchInput) searchInput.value = "";
        if (statusSelect) statusSelect.value = "all";
        if (typeSelect) typeSelect.value = "all";
        if (regionSelect) regionSelect.value = "all";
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

    // 7b. Attach Explicit Event Listeners for Filters
    var dirSearchEl = document.getElementById("dirLiveSearchInput");
    if (dirSearchEl) {
        dirSearchEl.addEventListener("input", filterDirectory);
        dirSearchEl.addEventListener("keyup", function(e) {
            if (e.key === "Escape") {
                clearDirectorySearch();
            } else {
                filterDirectory();
            }
        });
    }
    var dirStatusEl = document.getElementById("dirStatusSelect");
    if (dirStatusEl) {
        dirStatusEl.addEventListener("change", filterDirectory);
    }
    var dirTypeEl = document.getElementById("dirTypeSelect");
    if (dirTypeEl) {
        dirTypeEl.addEventListener("change", filterDirectory);
    }
    var dirRegionEl = document.getElementById("dirRegionSelect");
    if (dirRegionEl) {
        dirRegionEl.addEventListener("change", function () {
            activateRegion(this.value);
        });
    }
    var dirResetEl = document.getElementById("dirResetFiltersBtn");
    if (dirResetEl) {
        dirResetEl.addEventListener("click", resetDirectoryFilters);
    }
    var dirEmptyResetEl = document.getElementById("dirEmptyResetBtn");
    if (dirEmptyResetEl) {
        dirEmptyResetEl.addEventListener("click", resetDirectoryFilters);
    }

    // 8. Open Campus Profile Modal (Bilingual & Wheel-Scroll Enabled)
    window.openCampusModal = function (campusId) {
        if (!campusId) return;
        var data = window.campusDataRegistry[campusId];
        if (!data) return;

        var modal = document.getElementById("acadCampusModal");
        if (!modal) return;

        window.activeCampusModalId = campusId;

        // Pause Lenis smooth scroll if active so it doesn't intercept mouse wheel
        if (window.lenis && typeof window.lenis.stop === 'function') {
            try { window.lenis.stop(); } catch(err) {}
        }

        var activeLang = (document.documentElement.getAttribute("data-lang") || localStorage.getItem("acad_lang") || "id").toLowerCase();
        var isEn = (activeLang === "en");
        var enData = (window.campusDataRegistryEn && window.campusDataRegistryEn[campusId]) ? window.campusDataRegistryEn[campusId] : {};

        // Header Kicker
        var elKicker = modal.querySelector(".campus-modal-kicker");
        if (elKicker) {
            elKicker.textContent = isEn ? "OFFICIAL CYBER INCIDENT RESPONSE TEAM (CSIRT) PROFILE" : "PROFIL RESMI TIM TANGGAP INSIDEN SIBER (TTIS)";
        }

        // Campus & CSIRT Names
        var elUnivName = document.getElementById("cmUnivName");
        var elCsirtName = document.getElementById("cmCsirtName");
        if (elUnivName) elUnivName.textContent = data.univName;
        if (elCsirtName) elCsirtName.innerHTML = '<i class="fa-solid fa-shield-halved"></i> ' + data.csirtName;

        // Subline Badges
        var elTypeBadge = document.getElementById("cmTypeBadge");
        var elStatusBadge = document.getElementById("cmStatusBadge");
        var elRegionBadge = document.getElementById("cmRegionBadge");

        if (elTypeBadge) {
            var typeText = data.type;
            if (isEn) {
                typeText = (data.type === "PTN") ? "Public (PTN)" : "Private (PTS)";
            }
            elTypeBadge.innerHTML = '<i class="fa-solid fa-building-columns"></i> ' + typeText;
        }

        if (elStatusBadge) {
            var isAct = data.statusClass === "status-active";
            elStatusBadge.className = "cm-badge-status " + (isAct ? "status-active" : "status-forming");
            var statusText = isAct ? (isEn ? "Active (BSSN STR)" : "Aktif (STR BSSN)") : (isEn ? "In Formation" : "Dalam Pembentukan");
            elStatusBadge.innerHTML = (isAct ? '<i class="fa-solid fa-circle-check"></i> ' : '<i class="fa-solid fa-hourglass-half"></i> ') + statusText;
        }

        if (elRegionBadge) {
            var regBadgeText = data.regionBadge;
            if (isEn) {
                if (regBadgeText.includes("Jawa Timur")) regBadgeText = regBadgeText.replace("Jawa Timur", "East Java");
                if (regBadgeText.includes("Jawa Barat")) regBadgeText = regBadgeText.replace("Jawa Barat", "West Java");
                if (regBadgeText.includes("Jawa Tengah")) regBadgeText = regBadgeText.replace("Jawa Tengah", "Central Java");
                if (regBadgeText.includes("Sumatera")) regBadgeText = regBadgeText.replace("Sumatera", "Sumatra");
            }
            elRegionBadge.innerHTML = '<i class="fa-solid fa-location-dot"></i> ' + regBadgeText;
        }

        // Campus Logo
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

        // Specs Table
        var elLeadDept = document.getElementById("cmLeadDept");
        var elStrNumber = document.getElementById("cmStrNumber");
        var elDate = document.getElementById("cmDate");
        var elRfcCompliance = document.getElementById("cmRfcCompliance");
        var elProvince = document.getElementById("cmProvince");

        if (elLeadDept) elLeadDept.textContent = (isEn && enData.leadDept) ? enData.leadDept : data.leadDept;
        if (elStrNumber) elStrNumber.textContent = (isEn && enData.strNumber) ? enData.strNumber : data.strNumber;
        if (elDate) elDate.textContent = (isEn && enData.date) ? enData.date : data.date;
        if (elRfcCompliance) elRfcCompliance.textContent = (isEn && enData.rfcCompliance) ? enData.rfcCompliance : data.rfcCompliance;
        if (elProvince) elProvince.textContent = (isEn && enData.province) ? enData.province : data.province;

        // Links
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

        // Full Description & Scope
        var elFullDesc = document.getElementById("cmFullDesc");
        var elScope = document.getElementById("cmScope");
        if (elFullDesc) elFullDesc.textContent = (isEn && enData.fullDesc) ? enData.fullDesc : data.fullDesc;
        if (elScope) elScope.textContent = (isEn && enData.scope) ? enData.scope : data.scope;

        // Services
        var servicesGrid = document.getElementById("cmServicesGrid");
        var svcList = (isEn && enData.services) ? enData.services : data.services;
        if (servicesGrid && svcList) {
            servicesGrid.innerHTML = "";
            svcList.forEach(function (svc) {
                var span = document.createElement("span");
                span.className = "cm-service-tag";
                span.innerHTML = '<i class="fa-solid fa-check"></i> ' + svc;
                servicesGrid.appendChild(span);
            });
        }

        // Alert Box Text
        var elAlertBox = document.getElementById("cmAlertBoxText");
        if (elAlertBox) {
            elAlertBox.innerHTML = isEn
                ? "This unit actively coordinates with the National Cyber Security Operations Center (Pusopskamsinas) BSSN and the Sectoral Hub of <strong>ACAD-CSIRT Indonesia</strong>."
                : "Unit ini berkoordinasi aktif dengan Pusat Operasi Keamanan Siber Nasional (Pusopskamsinas) BSSN dan Hub Sektoral <strong>ACAD-CSIRT Indonesia</strong>.";
        }

        // Footer Note & Action Buttons
        var footerNote = modal.querySelector(".cm-footer-note");
        if (footerNote) {
            footerNote.innerHTML = '<i class="fa-solid fa-database"></i> ' + (isEn ? "Official Verified Higher Education CSIRT Database" : "Database Resmi TTIS Pendidikan Tinggi Terverifikasi");
        }
        var closeBtn = modal.querySelector(".cm-footer-btns .btn-org-secondary");
        if (closeBtn) closeBtn.textContent = isEn ? "Close" : "Tutup";
        var visitBtn = modal.querySelector("#cmVisitBtn span");
        if (visitBtn) visitBtn.textContent = isEn ? "Visit Official Portal" : "Buka Portal Resmi";

        modal.classList.add("open");
        modal.classList.add("active");
        modal.style.display = "flex";
        document.body.classList.add("modal-open");
        document.body.style.overflow = "hidden";

        // Scroll dialog to top on open
        var dialog = modal.querySelector(".acad-modal-dialog");
        if (dialog) dialog.scrollTop = 0;
    };

    // 9. Close Modal Function
    window.__closeCampusModal = function () {
        var modal = document.getElementById("acadCampusModal");
        if (modal) {
            modal.classList.remove("open");
            modal.classList.remove("active");
            modal.style.display = "none";
            document.body.classList.remove("modal-open");
            document.body.style.overflow = "";
        }
        window.activeCampusModalId = null;

        // Resume Lenis smooth scroll
        if (window.lenis && typeof window.lenis.start === 'function') {
            try { window.lenis.start(); } catch(err) {}
        }
    };

    // Close modal on backdrop click or ESC key
    var campusModalBackdrop = document.getElementById("acadCampusModal");
    if (campusModalBackdrop) {
        campusModalBackdrop.addEventListener("click", function (e) {
            if (e.target === campusModalBackdrop) {
                window.__closeCampusModal();
            }
        });
    }
    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape" || e.key === "Esc") {
            window.__closeCampusModal();
        }
    });

    // Direct Mouse-Wheel Event Listeners - strictly guarded so modal NEVER intercepts scroll when closed
    var campusModalEl = document.getElementById("acadCampusModal");
    var campusDialogEl = campusModalEl ? campusModalEl.querySelector(".campus-profile-modal-dialog") : null;
    if (campusModalEl && campusDialogEl) {
        campusModalEl.addEventListener("wheel", function (e) {
            if (!campusModalEl.classList.contains("open") && !campusModalEl.classList.contains("active")) {
                return;
            }
            e.stopPropagation();
            var delta = e.deltaY;
            if (delta) {
                campusDialogEl.scrollTop += delta;
            }
        }, { passive: false });
        campusDialogEl.addEventListener("wheel", function (e) {
            if (!campusModalEl.classList.contains("open") && !campusModalEl.classList.contains("active")) {
                return;
            }
            e.stopPropagation();
            var delta = e.deltaY;
            if (delta) {
                campusDialogEl.scrollTop += delta;
            }
        }, { passive: false });
    }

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
