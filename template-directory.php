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
   Campus Directory Grid: 3-Col Desktop -> 2-Col Tablet -> 1-Col Mobile
   ========================================================= */
.network-campus-grid,
#campusCardsContainer {
    display: grid !important;
    grid-template-columns: repeat(3, 1fr) !important;
    gap: 24px !important;
    align-items: stretch !important;
    width: 100% !important;
    box-sizing: border-box !important;
}

.campus-card {
    display: flex !important;
    flex-direction: column !important;
    height: 100% !important;
    justify-content: space-between !important;
    padding: 24px !important;
    box-sizing: border-box !important;
    border-radius: 18px !important;
    background: rgba(18, 26, 43, 0.85);
    border: 1px solid var(--csirt-card-border, rgba(255, 255, 255, 0.12));
    transition: all 0.3s ease;
}

html[data-theme="light"] .campus-card {
    background: #FFFFFF !important;
    border-color: rgba(15, 23, 42, 0.12) !important;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06) !important;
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
                        <span>Total Anggota: <strong>13 Kampus Terverifikasi</strong></span>
                    </div>
                    <div class="dir-stat-badge" id="dirStatBssn">
                        <i class="fa-solid fa-certificate"></i>
                        <span>Sertifikasi BSSN: <strong>13 CSIRT STR</strong></span>
                    </div>
                    <div class="dir-stat-badge" id="dirStatCoverage">
                        <i class="fa-solid fa-map-location-dot"></i>
                        <span>Cakupan: <strong>Jawa &amp; Sumatera</strong></span>
                    </div>
                    <div class="dir-stat-badge" id="dirStatOps">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>Status Operasional: <strong>100% Aktif</strong></span>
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
                                    <option value="all" id="optStatusAll">Semua Status</option>
                                    <option value="active" id="optStatusActive">Aktif (STR BSSN)</option>
                                </select>
                            </div>
                            <div class="dir-select-wrap">
                                <label for="dirTypeSelect" class="dir-select-label" id="dirTypeLabel"><i class="fa-solid fa-building-columns"></i> Tipe:</label>
                                <select id="dirTypeSelect" class="dir-select-pill" onchange="filterDirectory()">
                                    <option value="all" id="optTypeAll">Semua Tipe</option>
                                    <option value="ptn" id="optTypePtn">PTN (Negeri)</option>
                                    <option value="pts" id="optTypePts">PTS (Swasta)</option>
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
                                        <i class="fa-solid fa-globe"></i> <span class="pill-text">Semua</span> <span class="pill-count">13</span>
                                    </button>
                                    <button type="button" class="dir-pill-btn" data-region="jawa" onclick="activateRegion('jawa')">
                                        <i class="fa-solid fa-mountain-city"></i> <span class="pill-text">Jawa</span> <span class="pill-count">12</span>
                                    </button>
                                    <button type="button" class="dir-pill-btn" data-region="sumatera" onclick="activateRegion('sumatera')">
                                        <i class="fa-solid fa-tree"></i> <span class="pill-text">Sumatera</span> <span class="pill-count">1</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Mobile Region Dropdown (Visible on Mobile) -->
                            <div class="dir-select-wrap dir-region-select-mobile">
                                <label for="dirRegionSelect" class="dir-select-label" id="dirMobileRegionLabel"><i class="fa-solid fa-map-location-dot"></i> Wilayah:</label>
                                <select id="dirRegionSelect" class="dir-select-pill" onchange="activateRegion(this.value)">
                                    <option value="all" id="optMobRegionAll">Semua Wilayah (13)</option>
                                    <option value="jawa" id="optMobRegionJawa">Jawa (12)</option>
                                    <option value="sumatera" id="optMobRegionSumatera">Sumatera (1)</option>
                                </select>
                            </div>
                        </div>

                        <div class="dir-results-summary-row">
                            <div class="dir-result-counter">
                                <i class="fa-solid fa-circle-check" style="color: #10B981;"></i> <strong id="dirFilteredCount">13</strong> <span id="dirResultUnit">CSIRT</span>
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

                <!-- Universitas Muhammadiyah Malang (UMM) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('umm')" data-campus-id="umm" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UMM-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-umm.svg?v=20260919" alt="Logo Universitas Muhammadiyah Malang (UMM)" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">Universitas Muhammadiyah Malang (UMM)</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span>
                                    <span class="cp-svc-tag">Koordinasi Penanganan Insiden</span>
                                    <span class="cp-svc-tag">Pemantauan Jaringan</span>
                                    <span class="cp-svc-tag">Edukasi & Imbauan</span>
                                    <span class="cp-svc-tag">Pemulihan Sistem Elektronik</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR01 ACAD / Terdaftar Resmi BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://csirt.umm.ac.id" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">csirt.umm.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Malang, Jawa Timur. Unit tanggap insiden siber resmi perguruan tinggi pertama di ACAD-CSIRT yang telah meraih registrasi STR BSSN." data-lang-en="Malang, East Java. The first university's official cyber incident response unit in ACAD-CSIRT to obtain BSSN STR registration.">Malang, Jawa Timur. Unit tanggap insiden siber resmi perguruan tinggi pertama di ACAD-CSIRT yang telah meraih registrasi STR BSSN.</p>
                    </div>
                </div>

                <!-- Universitas Nusa Mandiri (UNM) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('nusamandiri')" data-campus-id="nusamandiri" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UNM-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-unm.png?v=20260919_user" alt="Logo Universitas Nusa Mandiri (UNM)" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">Universitas Nusa Mandiri (UNM)</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response 24/7</span>
                                    <span class="cp-svc-tag">Forensik Digital</span>
                                    <span class="cp-svc-tag">Monitoring & Analisis Ancaman</span>
                                    <span class="cp-svc-tag">Pelatihan Keamanan Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR ACAD / Terdaftar BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active" data-lang-id="Aktif" data-lang-en="Active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://csirt.nusamandiri.ac.id" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">csirt.nusamandiri.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Jakarta. Siaga 24/7 dalam respons insiden siber, investigasi forensik digital, monitoring ancaman, dan pelatihan sivitas akademika." data-lang-en="Jakarta. On standby 24/7 for cyber incident response, digital forensic investigations, threat monitoring, and academic community training.">Jakarta. Siaga 24/7 dalam respons insiden siber, investigasi forensik digital, monitoring ancaman, dan pelatihan sivitas akademika.</p>
                    </div>
                </div>

                <!-- Univ. Buana Perjuangan Karawang (UBP) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('ubpkarawang')" data-campus-id="ubpkarawang" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UBP-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-ubpkarawang.png?v=20260919" alt="Logo Univ. Buana Perjuangan Karawang (UBP)" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">Univ. Buana Perjuangan Karawang (UBP)</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Pengelolaan SIAKAD Internal</span>
                                    <span class="cp-svc-tag">Penanganan Insiden Siber</span>
                                    <span class="cp-svc-tag">Pemeliharaan Keandalan IT</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR ACAD / Terdaftar BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active" data-lang-id="Aktif" data-lang-en="Active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span style="color: #94A3B8; font-style: italic; font-size: 0.82rem;">Unavailable</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Karawang, Jawa Barat. Fokus pada keandalan sistem informasi akademik internal serta koordinasi penanganan insiden siber kampus." data-lang-en="Karawang, West Java. Focused on internal academic information system reliability and coordinating campus cyber incident response.">Karawang, Jawa Barat. Fokus pada keandalan sistem informasi akademik internal serta koordinasi penanganan insiden siber kampus.</p>
                    </div>
                </div>

                <!-- STMIK IKMI Cirebon -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('ikmi')" data-campus-id="ikmi" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi IKMI-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-ikmi.png?v=20260919" alt="Logo STMIK IKMI Cirebon" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">STMIK IKMI Cirebon</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Triage Laporan Insiden</span>
                                    <span class="cp-svc-tag">Anti-Malware</span>
                                    <span class="cp-svc-tag">Ransomware Mitigation</span>
                                    <span class="cp-svc-tag">Anti-Phishing</span>
                                    <span class="cp-svc-tag">Social Engineering Defense</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR ACAD / Terdaftar BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active" data-lang-id="Aktif" data-lang-en="Active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://acad-csirt.ikmi.ac.id" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">acad-csirt.ikmi.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Cirebon, Jawa Barat. Menangani dan meninjau laporan insiden siber, proteksi malware, ransomware, serta serangan rekayasa sosial." data-lang-en="Cirebon, West Java. Handles and reviews cyber incident reports, malware protection, ransomware mitigation, and social engineering defense.">Cirebon, Jawa Barat. Menangani dan meninjau laporan insiden siber, proteksi malware, ransomware, serta serangan rekayasa sosial.</p>
                    </div>
                </div>

                <!-- Politeknik Siber dan Sandi Negara (Poltek SSN) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('poltekssn')" data-campus-id="poltekssn" data-type="ptn" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi PoltekSSN-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-poltekssn.png?v=20260919" alt="Logo Politeknik Siber dan Sandi Negara (Poltek SSN)" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">Politeknik Siber dan Sandi Negara (Poltek SSN)</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Digital Forensics</span>
                                    <span class="cp-svc-tag">Investigasi Insiden Siber</span>
                                    <span class="cp-svc-tag">Audit Keamanan Siber</span>
                                    <span class="cp-svc-tag">Mitigasi Ancaman</span>
                                    <span class="cp-svc-tag">Riset Pertahanan Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR ACAD / Terdaftar BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active" data-lang-id="Aktif" data-lang-en="Active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://csirt.poltekssn.ac.id" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">csirt.poltekssn.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Bogor, Jawa Barat. Lembaga pendidikan kedinasan BSSN dengan kapabilitas digital forensics, audit keamanan, dan riset pertahanan siber." data-lang-en="Bogor, West Java. BSSN official education institution with digital forensics, security auditing, and cyber defense research capabilities.">Bogor, Jawa Barat. Lembaga pendidikan kedinasan BSSN dengan kapabilitas digital forensics, audit keamanan, dan riset pertahanan siber.</p>
                    </div>
                </div>

                <!-- Universitas Kristen Maranatha -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('maranatha')" data-campus-id="maranatha" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi Maranatha-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-maranatha.png?v=20260919" alt="Logo Universitas Kristen Maranatha" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">Universitas Kristen Maranatha</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Penanganan Insiden Internal</span>
                                    <span class="cp-svc-tag">Infrastruktur IT</span>
                                    <span class="cp-svc-tag">Pemantauan Jaringan</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR ACAD / Terdaftar BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active" data-lang-id="Aktif" data-lang-en="Active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><span style="color: #94A3B8; font-style: italic; font-size: 0.82rem;">Unavailable</span></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Bandung, Jawa Barat. Tuan rumah Munas II ACAD-CSIRT dengan fokus mitigasi insiden siber internal dan pemantauan operasional jaringan." data-lang-en="Bandung, West Java. Host of ACAD-CSIRT Munas II, focused on internal cyber incident mitigation and operational network monitoring.">Bandung, Jawa Barat. Tuan rumah Munas II ACAD-CSIRT dengan fokus mitigasi insiden siber internal dan pemantauan operasional jaringan.</p>
                    </div>
                </div>

                <!-- Universitas Budi Luhur (UBL) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('budiluhur')" data-campus-id="budiluhur" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UBL-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-budiluhur.png?v=20260919" alt="Logo Universitas Budi Luhur (UBL)" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">Universitas Budi Luhur (UBL)</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Respon Insiden Siber</span>
                                    <span class="cp-svc-tag">Pengelolaan Jaringan</span>
                                    <span class="cp-svc-tag">Pemantauan Keamanan Data</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR ACAD / Terdaftar BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active" data-lang-id="Aktif" data-lang-en="Active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://csirt.budiluhur.ac.id" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">csirt.budiluhur.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Jakarta Selatan, DKI Jakarta. Pengelolaan jaringan aman, monitoring data internal kampus, dan kesiapsiagaan respon insiden siber." data-lang-en="South Jakarta, DKI Jakarta. Secure network management, internal campus data monitoring, and cyber incident response readiness.">Jakarta Selatan, DKI Jakarta. Pengelolaan jaringan aman, monitoring data internal kampus, dan kesiapsiagaan respon insiden siber.</p>
                    </div>
                </div>

                <!-- Universitas Bina Sarana Informatika (UBSI) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('bsi')" data-campus-id="bsi" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UBSI-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-bsi.png?v=20260919" alt="Logo Universitas Bina Sarana Informatika (UBSI)" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">Universitas Bina Sarana Informatika (UBSI)</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Defense (AI & ML)</span>
                                    <span class="cp-svc-tag">SOC 24/7 Monitoring</span>
                                    <span class="cp-svc-tag">Incident Response & Forensik</span>
                                    <span class="cp-svc-tag">Threat Intelligence</span>
                                    <span class="cp-svc-tag">Vulnerability Assessment</span>
                                    <span class="cp-svc-tag">Audit Compliance</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">STR ACAD / Terdaftar BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active" data-lang-id="Aktif" data-lang-en="Active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://csirt.bsi.ac.id" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">csirt.bsi.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Jakarta Timur, DKI Jakarta. Pertahanan siber mutakhir berbasis AI &amp; ML, pengawasan 24/7 SOC, forensik digital, dan audit kepatuhan." data-lang-en="East Jakarta, DKI Jakarta. Advanced AI &amp; ML-powered cyber defense, 24/7 SOC surveillance, digital forensics, and compliance auditing.">Jakarta Timur, DKI Jakarta. Pertahanan siber mutakhir berbasis AI &amp; ML, pengawasan 24/7 SOC, forensik digital, dan audit kepatuhan.</p>
                    </div>
                </div>

                <!-- Universitas Bina Bangsa Getsempena (UBBG) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('ubbg')" data-campus-id="ubbg" data-type="pts" data-region="sumatera" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UBBG-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-ubbg.png?v=20260919" alt="Logo Universitas Bina Bangsa Getsempena (UBBG)" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">Universitas Bina Bangsa Getsempena (UBBG)</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Penanganan Insiden Siber</span>
                                    <span class="cp-svc-tag">Pencegahan Ancaman</span>
                                    <span class="cp-svc-tag">Pemantauan Sistem Informasi</span>
                                    <span class="cp-svc-tag">Imbauan Keamanan Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">Terdaftar Resmi di BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active" data-lang-id="Aktif" data-lang-en="Active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://csirt.bbg.ac.id" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">csirt.bbg.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Banda Aceh, Aceh. Simpul pertahanan siber akademik ujung barat Indonesia terdaftar di BSSN untuk penanganan dan pencegahan insiden." data-lang-en="Banda Aceh, Aceh. Indonesia's westernmost academic cyber defense node, BSSN-registered for incident handling and prevention.">Banda Aceh, Aceh. Simpul pertahanan siber akademik ujung barat Indonesia terdaftar di BSSN untuk penanganan dan pencegahan insiden.</p>
                    </div>
                </div>

                <!-- IAIN Madura (UIN Madura) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('iainmadura')" data-campus-id="iainmadura" data-type="ptn" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi IAINMadura-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-iainmadura.png?v=20260919" alt="Logo IAIN Madura (UIN Madura)" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">IAIN Madura (UIN Madura)</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Tanggap Insiden Siber Internal</span>
                                    <span class="cp-svc-tag">Pengelolaan Infrastruktur TI</span>
                                    <span class="cp-svc-tag">Mitigasi Risiko Ancaman Data</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">Terdaftar Direktori CSIRT BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://csirt.or.id/member/2b54234a-b669-4860-9aef-18e0ddd75d4a" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">csirt.or.id/iainmadura <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Pamekasan, Madura, Jawa Timur. Terdaftar resmi direktori CSIRT BSSN untuk perlindungan aset digital dan mitigasi risiko ancaman data." data-lang-en="Pamekasan, Madura, East Java. Officially listed in the BSSN CSIRT directory for digital asset protection and data threat risk mitigation.">Pamekasan, Madura, Jawa Timur. Terdaftar resmi direktori CSIRT BSSN untuk perlindungan aset digital dan mitigasi risiko ancaman data.</p>
                    </div>
                </div>

                <!-- Universitas Islam Indonesia (UII) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('uii')" data-campus-id="uii" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UII-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-uii.png?v=20260919_user" alt="Logo Universitas Islam Indonesia (UII)" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">Universitas Islam Indonesia (UII)</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Security Operation Center (SOC) 24/7</span>
                                    <span class="cp-svc-tag">Respons Insiden Siber</span>
                                    <span class="cp-svc-tag">Analisis Kerentanan</span>
                                    <span class="cp-svc-tag">Investigasi Insiden</span>
                                    <span class="cp-svc-tag">Edukasi Siber</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">Terdaftar Resmi di BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active" data-lang-id="Aktif" data-lang-en="Active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://soc.uii.id" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">soc.uii.id / bsi.uii.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Sleman, D.I. Yogyakarta. Operasional SOC 24/7 di bawah BSI UII untuk deteksi anomali, respons insiden siber, dan analisis kerentanan." data-lang-en="Sleman, D.I. Yogyakarta. 24/7 SOC operations under UII's BSI for anomaly detection, cyber incident response, and vulnerability analysis.">Sleman, D.I. Yogyakarta. Operasional SOC 24/7 di bawah BSI UII untuk deteksi anomali, respons insiden siber, dan analisis kerentanan.</p>
                    </div>
                </div>

                <!-- Universitas Kuningan (UNIKU) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('uniku')" data-campus-id="uniku" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UNIKU-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-uniku.png?v=20260919" alt="Logo Universitas Kuningan (UNIKU)" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">Universitas Kuningan (UNIKU)</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Penanganan & Penanggulangan Insiden</span>
                                    <span class="cp-svc-tag">Analisis Potensi Ancaman</span>
                                    <span class="cp-svc-tag">Bantuan Teknis Mitigasi Sistem</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">Terdaftar Resmi di BSSN</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active" data-lang-id="Aktif" data-lang-en="Active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://csirt.uniku.ac.id" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">csirt.uniku.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Kuningan, Jawa Barat. Unit tanggap insiden resmi terdaftar di BSSN untuk analisis potensi ancaman dan mitigasi teknis sistem kampus." data-lang-en="Kuningan, West Java. Official BSSN-registered incident response unit for threat analysis and campus system technical mitigation.">Kuningan, Jawa Barat. Unit tanggap insiden resmi terdaftar di BSSN untuk analisis potensi ancaman dan mitigasi teknis sistem kampus.</p>
                    </div>
                </div>

                <!-- Univ. Bhayangkara Jakarta Raya (UBHARA) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('ubharajaya')" data-campus-id="ubharajaya" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UBHARA-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-ubharajaya.png?v=20260919" alt="Logo Univ. Bhayangkara Jakarta Raya (UBHARA)" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active" data-lang-id="Aktif (STR BSSN)" data-lang-en="Active (BSSN STR)"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">Univ. Bhayangkara Jakarta Raya (UBHARA)</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Penanganan Insiden Siber</span>
                                    <span class="cp-svc-tag">Koordinasi Penanggulangan BSSN</span>
                                    <span class="cp-svc-tag">Audit & Mitigasi Infrastruktur TI</span>
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">393/CSIRT.01.05/BSSN/08/2024</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val cp-status-active" data-lang-id="Aktif" data-lang-en="Active"><i class="fa-solid fa-circle-check"></i> Aktif</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val"><a href="https://csirt.ubharajaya.ac.id" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">csirt.ubharajaya.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a></span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="Bekasi &amp; Jakarta Selatan. Terverifikasi resmi BSSN No: 393/CSIRT.01.05/BSSN/08/2024 dengan koordinasi penanggulangan dan audit TI." data-lang-en="Bekasi &amp; South Jakarta. Officially BSSN verified No: 393/CSIRT.01.05/BSSN/08/2024 with incident coordination and IT audit capabilities.">Bekasi &amp; Jakarta Selatan. Terverifikasi resmi BSSN No: 393/CSIRT.01.05/BSSN/08/2024 dengan koordinasi penanggulangan dan audit TI.</p>
                    </div>
                </div>

            </div>

            <!-- Empty State for Search & Filter (Cards) -->
            <div class="dir-empty-state" id="dirEmptyState" style="display: none;">
                <div class="dir-empty-icon"><i class="fa-solid fa-magnifying-glass-minus"></i></div>
                <h4>Tidak Ada Institusi CSIRT yang Cocok</h4>
                <p>Tidak ditemukan data kampus yang sesuai dengan kata kunci atau filter saat ini. Silakan coba kata kunci lain atau setel ulang filter.</p>
                <button type="button" class="btn-org-secondary" id="btnEmptyReset" onclick="resetDirectoryFilters()">
                    <i class="fa-solid fa-rotate-left"></i> Setel Ulang Filter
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
        "umm": {
                "univName": "Universitas Muhammadiyah Malang (UMM)",
                "csirtName": "UMM-CSIRT",
                "type": "PTS",
                "regionBadge": "Jawa Timur",
                "statusText": "Aktif (STR BSSN)",
                "statusClass": "status-active",
                "leadDept": "Biro Informasi & Komunikasi (INFOKOM) UMM",
                "strNumber": "STR01 ACAD / Terdaftar Resmi BSSN",
                "date": "STR Terdaftar Resmi",
                "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
                "province": "Malang, Jawa Timur",
                "email": "csirt@umm.ac.id",
                "web": "https://csirt.umm.ac.id",
                "fullDesc": "Unit tanggap insiden siber resmi Universitas Muhammadiyah Malang yang telah meraih Surat Tanda Registrasi (STR01 ACAD) dari BSSN, berdedikasi menjaga ketahanan sistem informasi dan privasi data sivitas akademika.",
                "scope": "Seluruh civitas akademika UMM, portal SIAKAD, datacenter kampus Malang, dan repositori riset.",
                "services": [
                        "Incident Response",
                        "Koordinasi Penanganan Insiden",
                        "Pemantauan Jaringan",
                        "Edukasi & Imbauan",
                        "Pemulihan Sistem Elektronik"
                ]
        },
        "nusamandiri": {
                "univName": "Universitas Nusa Mandiri (UNM)",
                "csirtName": "UNM-CSIRT",
                "type": "PTS",
                "regionBadge": "DKI Jakarta",
                "statusText": "Aktif (STR BSSN)",
                "statusClass": "status-active",
                "leadDept": "Pusat Teknologi Informasi UNM",
                "strNumber": "STR ACAD / Terdaftar BSSN",
                "date": "STR Terdaftar Resmi",
                "rfcCompliance": "RFC 2350 Terverifikasi",
                "province": "Jakarta, DKI Jakarta",
                "email": "csirt@nusamandiri.ac.id",
                "web": "https://csirt.nusamandiri.ac.id",
                "fullDesc": "UNM-CSIRT beroperasi dengan kesiagaan 24/7 dalam respons insiden siber, analisis kerentanan sistem, investigasi forensik digital, serta pelatihan keamanan siber berkelanjutan.",
                "scope": "Infrastruktur akademik digital UNM, sistem e-learning, portal mahasiswa, dan server riset.",
                "services": [
                        "Incident Response 24/7",
                        "Forensik Digital",
                        "Monitoring & Analisis Ancaman",
                        "Pelatihan Keamanan Siber"
                ]
        },
        "ubpkarawang": {
                "univName": "Univ. Buana Perjuangan Karawang (UBP)",
                "csirtName": "UBP-CSIRT",
                "type": "PTS",
                "regionBadge": "Jawa Barat",
                "statusText": "Aktif (STR BSSN)",
                "statusClass": "status-active",
                "leadDept": "Direktorat Sistem Informasi & Komunikasi UBP",
                "strNumber": "STR ACAD / Terdaftar BSSN",
                "date": "STR Terdaftar Resmi",
                "rfcCompliance": "Protokol RFC 2350 Internal",
                "province": "Karawang, Jawa Barat",
                "email": "csirt@ubpkarawang.ac.id",
                "web": "https://ubpkarawang.ac.id",
                "fullDesc": "UBP-CSIRT mengelola keandalan sistem informasi akademik internal serta menangani mitigasi dan penanganan insiden siber lingkungan kampus Buana Perjuangan Karawang.",
                "scope": "Sistem informasi akademik, portal pendaftaran mahasiswa, dan jaringan intranet kampus Karawang.",
                "services": [
                        "Pengelolaan SIAKAD Internal",
                        "Penanganan Insiden Siber",
                        "Pemeliharaan Keandalan IT"
                ]
        },
        "ikmi": {
                "univName": "STMIK IKMI Cirebon",
                "csirtName": "IKMI-CSIRT",
                "type": "PTS",
                "regionBadge": "Jawa Barat",
                "statusText": "Aktif (STR BSSN)",
                "statusClass": "status-active",
                "leadDept": "Pusat Data & Siber STMIK IKMI",
                "strNumber": "STR ACAD / Terdaftar BSSN",
                "date": "STR Terdaftar Resmi",
                "rfcCompliance": "RFC 2350 Terdaftar & Terpublikasi",
                "province": "Cirebon, Jawa Barat",
                "email": "csirt@ikmi.ac.id",
                "web": "https://acad-csirt.ikmi.ac.id",
                "fullDesc": "IKMI-CSIRT menerima, meninjau, dan menanggapi laporan insiden siber secara proaktif dengan fokus penanganan malware, ransomware, pencegahan phishing, dan social engineering.",
                "scope": "Jaringan akademik STMIK IKMI Cirebon, server praktikum siber, dan sistem layanan kampus digital.",
                "services": [
                        "Triage Laporan Insiden",
                        "Anti-Malware",
                        "Ransomware Mitigation",
                        "Anti-Phishing",
                        "Social Engineering Defense"
                ]
        },
        "poltekssn": {
                "univName": "Politeknik Siber dan Sandi Negara (Poltek SSN)",
                "csirtName": "PoltekSSN-CSIRT",
                "type": "PTN",
                "regionBadge": "Jawa Barat",
                "statusText": "Aktif (STR BSSN)",
                "statusClass": "status-active",
                "leadDept": "Unit Siber Kedinasan Poltek SSN - BSSN",
                "strNumber": "STR ACAD / Terdaftar BSSN",
                "date": "STR Terdaftar Resmi",
                "rfcCompliance": "RFC 2350 Standar Nasional BSSN",
                "province": "Bogor, Jawa Barat",
                "email": "csirt@poltekssn.ac.id",
                "web": "https://csirt.poltekssn.ac.id",
                "fullDesc": "Institusi pendidikan tinggi kedinasan di bawah Badan Siber dan Sandi Negara (BSSN) dengan kapabilitas mutakhir di bidang digital forensics, audit keamanan siber, mitigasi ancaman, dan riset pertahanan siber nasional.",
                "scope": "Infrastruktur sandi negara, laboratorium cyber warfare, jaringan riset pertahanan, dan fasilitas pendidikan siber.",
                "services": [
                        "Digital Forensics",
                        "Investigasi Insiden Siber",
                        "Audit Keamanan Siber",
                        "Mitigasi Ancaman",
                        "Riset Pertahanan Siber"
                ]
        },
        "maranatha": {
                "univName": "Universitas Kristen Maranatha",
                "csirtName": "Maranatha-CSIRT",
                "type": "PTS",
                "regionBadge": "Jawa Barat",
                "statusText": "Aktif (STR BSSN)",
                "statusClass": "status-active",
                "leadDept": "Direktorat Sistem Informasi & Teknologi Maranatha",
                "strNumber": "STR ACAD / Terdaftar BSSN",
                "date": "STR Terdaftar Resmi",
                "rfcCompliance": "RFC 2350 Terpublikasi",
                "province": "Bandung, Jawa Barat",
                "email": "csirt@maranatha.edu",
                "web": "https://maranatha.edu",
                "fullDesc": "Tuan rumah Munas II ACAD-CSIRT dengan fokus dukungan penanganan insiden siber internal, pengawasan infrastruktur IT, dan pemantauan operasional jaringan kampus.",
                "scope": "Seluruh domain maranatha.edu, sistem informasi akademik Morning, datacenter kampus Bandung, dan jaringan kampus.",
                "services": [
                        "Penanganan Insiden Internal",
                        "Infrastruktur IT",
                        "Pemantauan Jaringan"
                ]
        },
        "budiluhur": {
                "univName": "Universitas Budi Luhur (UBL)",
                "csirtName": "UBL-CSIRT",
                "type": "PTS",
                "regionBadge": "DKI Jakarta",
                "statusText": "Aktif (STR BSSN)",
                "statusClass": "status-active",
                "leadDept": "Direktorat Teknologi Informasi Universitas Budi Luhur",
                "strNumber": "STR ACAD / Terdaftar BSSN",
                "date": "STR Terdaftar Resmi",
                "rfcCompliance": "RFC 2350 Terdaftar",
                "province": "Jakarta Selatan, DKI Jakarta",
                "email": "csirt@budiluhur.ac.id",
                "web": "https://budiluhur.ac.id",
                "fullDesc": "UBL-CSIRT mengawal ketahanan digital civitas akademika melalui respon insiden siber, tata kelola jaringan yang tangguh, dan pemantauan keamanan data internal kampus.",
                "scope": "Infrastruktur jaringan kampus Petukangan, portal SIAKAD Budi Luhur, dan sistem riset mahasiswa.",
                "services": [
                        "Respon Insiden Siber",
                        "Pengelolaan Jaringan",
                        "Pemantauan Keamanan Data"
                ]
        },
        "bsi": {
                "univName": "Universitas Bina Sarana Informatika (UBSI)",
                "csirtName": "UBSI-CSIRT",
                "type": "PTS",
                "regionBadge": "DKI Jakarta",
                "statusText": "Aktif (STR BSSN)",
                "statusClass": "status-active",
                "leadDept": "Biro Teknologi Informasi UBSI",
                "strNumber": "STR ACAD / Terdaftar BSSN",
                "date": "STR Terdaftar Resmi",
                "rfcCompliance": "RFC 2350 Terdaftar & Terverifikasi",
                "province": "Jakarta Timur, DKI Jakarta",
                "email": "csirt@bsi.ac.id",
                "web": "https://csirt.bsi.ac.id",
                "fullDesc": "UBSI-CSIRT menghadirkan Advanced Cyber Defense bertenaga AI & ML, pengawasan 24/7 Security Operations Center (SOC), respons insiden & forensik, threat intelligence, dan audit kepatuhan regulasi.",
                "scope": "Jejaring multi-kampus UBSI, datacenter terdistribusi, sistem akademik digital, dan repositori riset.",
                "services": [
                        "Defense (AI & ML)",
                        "SOC 24/7 Monitoring",
                        "Incident Response & Forensik",
                        "Threat Intelligence",
                        "Vulnerability Assessment",
                        "Audit Compliance"
                ]
        },
        "ubbg": {
                "univName": "Universitas Bina Bangsa Getsempena (UBBG)",
                "csirtName": "UBBG-CSIRT",
                "type": "PTS",
                "regionBadge": "Aceh",
                "statusText": "Aktif (STR BSSN)",
                "statusClass": "status-active",
                "leadDept": "Unit TI & Cyber Security UBBG",
                "strNumber": "Terdaftar Resmi di BSSN",
                "date": "STR Terdaftar Resmi",
                "rfcCompliance": "RFC 2350 Terdaftar BSSN",
                "province": "Banda Aceh, Aceh",
                "email": "csirt@bbg.ac.id",
                "web": "https://csirt.bbg.ac.id",
                "fullDesc": "Node pertahanan siber perguruan tinggi terdepan di provinsi Aceh yang terdaftar resmi di BSSN, berfokus pada penanganan dan pencegahan insiden siber, monitoring sistem kampus, dan diseminasi imbauan keamanan.",
                "scope": "Seluruh domain bbg.ac.id, sistem informasi akademik, dan jaringan kampus Banda Aceh.",
                "services": [
                        "Penanganan Insiden Siber",
                        "Pencegahan Ancaman",
                        "Pemantauan Sistem Informasi",
                        "Imbauan Keamanan Siber"
                ]
        },
        "iainmadura": {
                "univName": "IAIN Madura (UIN Madura)",
                "csirtName": "IAINMadura-CSIRT",
                "type": "PTN",
                "regionBadge": "Jawa Timur",
                "statusText": "Aktif (STR BSSN)",
                "statusClass": "status-active",
                "leadDept": "UPT TIPD IAIN Madura",
                "strNumber": "Terdaftar Direktori CSIRT BSSN",
                "date": "STR Terdaftar Resmi",
                "rfcCompliance": "RFC 2350 Terdaftar Direktori BSSN",
                "province": "Pamekasan, Madura, Jawa Timur",
                "email": "csirt@iainmadura.ac.id",
                "web": "https://csirt.or.id/member/2b54234a-b669-4860-9aef-18e0ddd75d4a",
                "fullDesc": "Terdaftar resmi pada direktori CSIRT BSSN dengan spesialisasi tanggap insiden siber internal, tata kelola infrastruktur TI kampus, dan mitigasi risiko ancaman data akademik.",
                "scope": "Infrastruktur teknologi informasi kampus Pamekasan Madura, sistem SIAKAD, dan repositori karya ilmiah.",
                "services": [
                        "Tanggap Insiden Siber Internal",
                        "Pengelolaan Infrastruktur TI",
                        "Mitigasi Risiko Ancaman Data"
                ]
        },
        "uii": {
                "univName": "Universitas Islam Indonesia (UII)",
                "csirtName": "UII-CSIRT",
                "type": "PTS",
                "regionBadge": "D.I. Yogyakarta",
                "statusText": "Aktif (STR BSSN)",
                "statusClass": "status-active",
                "leadDept": "Badan Sistem Informasi (BSI) UII",
                "strNumber": "Terdaftar Resmi di BSSN",
                "date": "STR Terdaftar Resmi",
                "rfcCompliance": "RFC 2350 Terverifikasi BSSN",
                "province": "Sleman, D.I. Yogyakarta",
                "email": "csirt@uii.ac.id",
                "web": "https://soc.uii.id",
                "fullDesc": "Dioperasikan oleh Badan Sistem Informasi (BSI) UII dengan kapabilitas Security Operation Center (SOC) 24/7, respon insiden siber, analisis kerentanan, investigasi insiden, serta edukasi siber terpadu.",
                "scope": "Datacenter UII terpadu, portal gateway UII, sistem perkuliahan online, dan jaringan riset internasional.",
                "services": [
                        "Security Operation Center (SOC) 24/7",
                        "Respons Insiden Siber",
                        "Analisis Kerentanan",
                        "Investigasi Insiden",
                        "Edukasi Siber"
                ]
        },
        "uniku": {
                "univName": "Universitas Kuningan (UNIKU)",
                "csirtName": "UNIKU-CSIRT",
                "type": "PTS",
                "regionBadge": "Jawa Barat",
                "statusText": "Aktif (STR BSSN)",
                "statusClass": "status-active",
                "leadDept": "Pusat Teknologi Informasi & Komunikasi UNIKU",
                "strNumber": "Terdaftar Resmi di BSSN",
                "date": "STR Terdaftar Resmi",
                "rfcCompliance": "RFC 2350 Terdaftar BSSN",
                "province": "Kuningan, Jawa Barat",
                "email": "csirt@uniku.ac.id",
                "web": "https://csirt.uniku.ac.id",
                "fullDesc": "Terdaftar resmi di BSSN untuk penanganan dan penanggulangan insiden siber, analisis potensi ancaman, serta pemberian bantuan teknis mitigasi sistem informasi sivitas akademika Universitas Kuningan.",
                "scope": "Jaringan intranet kampus UNIKU, portal akademik mahasiswa, dan layanan sistem informasi digital.",
                "services": [
                        "Penanganan & Penanggulangan Insiden",
                        "Analisis Potensi Ancaman",
                        "Bantuan Teknis Mitigasi Sistem"
                ]
        },
        "ubharajaya": {
                "univName": "Univ. Bhayangkara Jakarta Raya (UBHARA)",
                "csirtName": "UBHARA-CSIRT",
                "type": "PTS",
                "regionBadge": "Jawa Barat & DKI Jakarta",
                "statusText": "Aktif (STR BSSN)",
                "statusClass": "status-active",
                "leadDept": "Lembaga Pengembangan TI & Siber UBHARA Jaya",
                "strNumber": "393/CSIRT.01.05/BSSN/08/2024",
                "date": "Agustus 2024",
                "rfcCompliance": "RFC 2350 Terdaftar & Terverifikasi Resmi BSSN",
                "province": "Bekasi, Jawa Barat & Jakarta Selatan",
                "email": "csirt@ubharajaya.ac.id",
                "web": "https://csirt.ubharajaya.ac.id",
                "fullDesc": "Terdaftar dan terverifikasi resmi BSSN No: 393/CSIRT.01.05/BSSN/08/2024. Melaksanakan penanganan insiden siber, koordinasi penanggulangan bersama BSSN, serta audit dan mitigasi infrastruktur teknologi informasi kampus.",
                "scope": "Kampus I Bekasi, Kampus II Jakarta Selatan, portal akademik, dan infrastruktur sistem informasi Ubhara Jaya.",
                "services": [
                        "Penanganan Insiden Siber",
                        "Koordinasi Penanggulangan BSSN",
                        "Audit & Mitigasi Infrastruktur TI"
                ]
        }
    };

    // English Campus Data Registry for Multilingual Support
    window.campusDataRegistryEn = {
        "umm": {
            "leadDept": "Bureau of Information & Communication (INFOKOM) UMM",
            "strNumber": "STR01 ACAD / Officially Registered at BSSN",
            "date": "Officially Registered STR",
            "rfcCompliance": "RFC 2350 Registered & Published",
            "province": "Malang, East Java",
            "fullDesc": "Official cyber incident response team of Universitas Muhammadiyah Malang, holding an official BSSN Registration Certificate (STR01 ACAD), dedicated to safeguarding information system resilience and academic community privacy.",
            "scope": "Entire UMM academic community, SIAKAD portal, Malang campus datacenter, and research repository.",
            "services": [
                "Incident Response",
                "Incident Handling Coordination",
                "Network Monitoring",
                "Education & Security Bulletins",
                "Electronic System Recovery"
            ]
        },
        "nusamandiri": {
            "leadDept": "UNM Information Technology Center",
            "strNumber": "ACAD STR / Registered at BSSN",
            "date": "Officially Registered STR",
            "rfcCompliance": "RFC 2350 Verified",
            "province": "Jakarta, DKI Jakarta",
            "fullDesc": "UNM-CSIRT operates with 24/7 readiness in cyber incident response, system vulnerability analysis, digital forensics investigation, and continuous cybersecurity training.",
            "scope": "UNM digital academic infrastructure, e-learning systems, student portals, and research servers.",
            "services": [
                "Incident Response 24/7",
                "Digital Forensics",
                "Threat Monitoring & Analysis",
                "Cybersecurity Training"
            ]
        },
        "ubpkarawang": {
            "leadDept": "Directorate of Information & Communication Systems UBP",
            "strNumber": "ACAD STR / Registered at BSSN",
            "date": "Officially Registered STR",
            "rfcCompliance": "Internal RFC 2350 Protocol",
            "province": "Karawang, West Java",
            "fullDesc": "UBP-CSIRT manages internal academic information system reliability and handles cyber incident mitigation and response across Universitas Buana Perjuangan Karawang.",
            "scope": "Academic information systems, student admission portal, and Karawang campus intranet network.",
            "services": [
                "Internal SIAKAD Management",
                "Cyber Incident Handling",
                "IT Reliability Maintenance"
            ]
        },
        "ikmi": {
            "leadDept": "Data & Cyber Center STMIK IKMI",
            "strNumber": "ACAD STR / Registered at BSSN",
            "date": "Officially Registered STR",
            "rfcCompliance": "RFC 2350 Registered & Published",
            "province": "Cirebon, West Java",
            "fullDesc": "IKMI-CSIRT proactively receives, reviews, and responds to cyber incident reports with a specialized focus on malware handling, ransomware mitigation, anti-phishing, and social engineering defense.",
            "scope": "STMIK IKMI Cirebon academic network, cyber practicum servers, and digital campus service systems.",
            "services": [
                "Incident Report Triage",
                "Anti-Malware",
                "Ransomware Mitigation",
                "Anti-Phishing",
                "Social Engineering Defense"
            ]
        },
        "poltekssn": {
            "leadDept": "Poltek SSN Official Cyber Unit - BSSN",
            "strNumber": "ACAD STR / Registered at BSSN",
            "date": "Officially Registered STR",
            "rfcCompliance": "RFC 2350 BSSN National Standard",
            "province": "Bogor, West Java",
            "fullDesc": "National official higher education institution under the National Cyber and Crypto Agency (BSSN) with state-of-the-art capabilities in digital forensics, cybersecurity audit, threat mitigation, and sovereign cyber defense research.",
            "scope": "National cryptographic infrastructure, cyber warfare laboratory, defense research network, and cyber education facilities.",
            "services": [
                "Digital Forensics",
                "Cyber Incident Investigation",
                "Cyber Security Audit",
                "Threat Mitigation",
                "Cyber Defense Research"
            ]
        },
        "maranatha": {
            "leadDept": "Directorate of Information Systems & Technology Maranatha",
            "strNumber": "ACAD STR / Registered at BSSN",
            "date": "Officially Registered STR",
            "rfcCompliance": "RFC 2350 Published",
            "province": "Bandung, West Java",
            "fullDesc": "Host of ACAD-CSIRT Munas II, focusing on internal cyber incident response support, IT infrastructure oversight, and campus network operational monitoring.",
            "scope": "All maranatha.edu domains, Morning academic system, Bandung campus datacenter, and university networks.",
            "services": [
                "Internal Incident Handling",
                "IT Infrastructure",
                "Network Monitoring"
            ]
        },
        "budiluhur": {
            "leadDept": "Directorate of Information Technology Universitas Budi Luhur",
            "strNumber": "ACAD STR / Registered at BSSN",
            "date": "Officially Registered STR",
            "rfcCompliance": "RFC 2350 Registered",
            "province": "South Jakarta, DKI Jakarta",
            "fullDesc": "UBL-CSIRT safeguards the digital resilience of the academic community through cyber incident response, resilient network governance, and internal data security monitoring.",
            "scope": "Petukangan campus network infrastructure, Budi Luhur SIAKAD portal, and student research systems.",
            "services": [
                "Cyber Incident Response",
                "Network Management",
                "Data Security Monitoring"
            ]
        },
        "bsi": {
            "leadDept": "UBSI Information Technology Bureau",
            "strNumber": "ACAD STR / Registered at BSSN",
            "date": "Officially Registered STR",
            "rfcCompliance": "RFC 2350 Registered & Verified",
            "province": "East Jakarta, DKI Jakarta",
            "fullDesc": "UBSI-CSIRT delivers AI & ML-powered Advanced Cyber Defense, 24/7 Security Operations Center (SOC) monitoring, incident response & forensics, threat intelligence, and regulatory compliance audits.",
            "scope": "UBSI multi-campus network, distributed datacenters, digital academic systems, and research repositories.",
            "services": [
                "Defense (AI & ML)",
                "24/7 SOC Monitoring",
                "Incident Response & Forensics",
                "Threat Intelligence",
                "Vulnerability Assessment",
                "Audit Compliance"
            ]
        },
        "ubbg": {
            "leadDept": "UBBG IT & Cyber Security Unit",
            "strNumber": "Officially Registered at BSSN",
            "date": "Officially Registered STR",
            "rfcCompliance": "RFC 2350 Registered at BSSN",
            "province": "Banda Aceh, Aceh",
            "fullDesc": "Leading higher education cyber defense node in Aceh province officially registered with BSSN, focused on cyber incident response and prevention, campus system monitoring, and cyber advisory dissemination.",
            "scope": "All bbg.ac.id domains, academic information systems, and Banda Aceh campus network.",
            "services": [
                "Cyber Incident Handling",
                "Threat Prevention",
                "Information System Monitoring",
                "Cybersecurity Advisory"
            ]
        },
        "iainmadura": {
            "leadDept": "UPT TIPD IAIN Madura",
            "strNumber": "Registered in BSSN CSIRT Directory",
            "date": "Officially Registered STR",
            "rfcCompliance": "RFC 2350 Registered in BSSN Directory",
            "province": "Pamekasan, Madura, East Java",
            "fullDesc": "Officially registered in the BSSN CSIRT directory with specialization in internal cyber incident response, campus IT infrastructure governance, and academic data threat risk mitigation.",
            "scope": "Pamekasan Madura campus IT infrastructure, SIAKAD system, and scientific repository.",
            "services": [
                "Internal Cyber Incident Response",
                "IT Infrastructure Management",
                "Data Threat Risk Mitigation"
            ]
        },
        "uii": {
            "leadDept": "Information Systems Agency (BSI) UII",
            "strNumber": "Officially Registered at BSSN",
            "date": "Officially Registered STR",
            "rfcCompliance": "RFC 2350 BSSN Verified",
            "province": "Sleman, D.I. Yogyakarta",
            "fullDesc": "Operated by the Information Systems Agency (BSI) UII with 24/7 Security Operation Center (SOC) capabilities, cyber incident response, vulnerability analysis, incident investigation, and integrated cyber education.",
            "scope": "Integrated UII datacenter, UII gateway portal, online learning systems, and international research network.",
            "services": [
                "24/7 Security Operation Center (SOC)",
                "Cyber Incident Response",
                "Vulnerability Analysis",
                "Incident Investigation",
                "Cyber Education"
            ]
        },
        "uniku": {
            "leadDept": "UNIKU Center for Information & Communication Technology",
            "strNumber": "Officially Registered at BSSN",
            "date": "Officially Registered STR",
            "rfcCompliance": "RFC 2350 Registered at BSSN",
            "province": "Kuningan, West Java",
            "fullDesc": "Officially registered at BSSN for cyber incident handling and mitigation, potential threat analysis, and technical mitigation assistance for the Universitas Kuningan academic community.",
            "scope": "UNIKU campus intranet network, student academic portal, and digital information systems.",
            "services": [
                "Incident Handling & Mitigation",
                "Potential Threat Analysis",
                "System Mitigation Technical Assistance"
            ]
        },
        "ubharajaya": {
            "leadDept": "Institute for IT & Cyber Development UBHARA Jaya",
            "strNumber": "393/CSIRT.01.05/BSSN/08/2024",
            "date": "August 2024",
            "rfcCompliance": "RFC 2350 Registered & Officially Verified by BSSN",
            "province": "Bekasi, West Java & South Jakarta",
            "fullDesc": "Officially registered and verified by BSSN No: 393/CSIRT.01.05/BSSN/08/2024. Conducting cyber incident handling, joint mitigation coordination with BSSN, and university IT infrastructure audits and mitigation.",
            "scope": "Campus I Bekasi, Campus II South Jakarta, academic portal, and Ubhara Jaya information system infrastructure.",
            "services": [
                "Cyber Incident Handling",
                "BSSN Mitigation Coordination",
                "IT Infrastructure Audit & Mitigation"
            ]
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

    // Active Desktop Mouse Wheel Scroll Engine - Guaranteed Window Scrolling
    window.addEventListener("wheel", function (e) {
        if (campusModalEl && (campusModalEl.classList.contains("open") || campusModalEl.classList.contains("active") || campusModalEl.style.display === "flex")) {
            return;
        }
        var joinModal = document.getElementById("acadcsirtRegistrationModal");
        if (joinModal && (joinModal.classList.contains("is-active") || joinModal.style.visibility === "visible")) {
            return;
        }
        var t = e.target;
        while (t && t !== document.body && t !== document.documentElement) {
            if (t.classList && (t.classList.contains("dir-region-pills-scroll") || t.classList.contains("dir-region-left-group"))) {
                return;
            }
            t = t.parentElement;
        }
        var delta = e.deltaY;
        if (delta) {
            var factor = e.deltaMode === 1 ? 33 : (e.deltaMode === 2 ? window.innerHeight : 1);
            window.scrollBy({ top: delta * factor, behavior: 'auto' });
        }
    }, { passive: true });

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
