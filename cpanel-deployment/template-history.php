<?php
/**
 * Template Name: History of Academic CSIRTs
 * Template Post Type: page
 *
 * Comprehensive Historical Dossier & Interactive GSAP Timeline
 * ACAD CSIRT - Academic Computer Security Incident Response Team Indonesia
 *
 * @package Inotek
 */

// Suppress legacy Header Footer Elementor templates from infinite recursion
add_filter( 'enable_hfe_render_header', '__return_false', 999 );
add_filter( 'hfe_header_enabled', '__return_false', 999 );
get_header();

// Enqueue page specific assets with timestamp to prevent browser caching
$theme_assets_uri = get_stylesheet_directory_uri();
$asset_ver = '2.0.' . time();
wp_enqueue_style( 'acadcsirt-history-css', $theme_assets_uri . '/assets/css/acadcsirt-history.css', array(), $asset_ver );
wp_enqueue_script( 'acadcsirt-history-js', $theme_assets_uri . '/assets/js/acadcsirt-history.js', array( 'jquery', 'gsap', 'gsap-scroll-trigger' ), $asset_ver, true );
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

<!-- Critical Theme Toggle & Dynamic Island Navbar Styles -->
<style id="acad-history-theme-styles">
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
    width: 100% !important;
    background: #000000 !important; /* Pure Sleek Solid Dark - Reference Image 2 */
    border: 1px solid rgba(255, 255, 255, 0.16) !important;
    border-radius: 9999px !important;
    padding: 6px 20px 6px 20px !important;
    box-shadow: none !important; /* Zero shadow */
    backdrop-filter: blur(16px) !important;
    -webkit-backdrop-filter: blur(16px) !important;
}

.acad-island-navbar.island-compact .island-inner {
    background: #000000 !important;
    border-color: rgba(255, 255, 255, 0.24) !important;
    padding: 5px 18px 5px 18px !important;
    box-shadow: none !important;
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

.acad-island-navbar .island-brand-img {
    height: 34px !important;
    width: auto !important;
    max-width: 160px !important;
    border-radius: 4px !important;
    display: block !important;
    object-fit: contain !important;
    transition: transform 0.2s ease !important;
}

.acad-island-navbar .island-brand:hover .island-brand-img {
    transform: scale(1.04) !important;
}

.acad-status-badge {
    display: inline-flex !important;
    align-items: center !important;
    white-space: nowrap !important;
    padding: 3px 10px !important;
    border-radius: 9999px !important;
    font-size: 0.72rem !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.04em !important;
    background: rgba(224, 99, 65, 0.15) !important;
    color: #FF7A50 !important;
    border: 1px solid rgba(224, 99, 65, 0.3) !important;
}

.acad-date-tag {
    display: inline-flex !important;
    align-items: center !important;
    white-space: nowrap !important;
    flex-shrink: 0 !important;
    padding: 4px 10px !important;
    border-radius: 6px !important;
    font-size: 0.84rem !important;
    font-weight: 700 !important;
    line-height: 1.4 !important;
}

.acad-island-navbar .island-logo-circle {
    width: 36px !important;
    height: 36px !important;
    border-radius: 50% !important;
    background: #FFFFFF !important; /* White circular badge like Reference Image 2 */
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

.acad-island-navbar .island-dropdown {
    position: relative !important;
}

.acad-island-navbar .island-dropdown-toggle {
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.86rem !important;
    font-weight: 600 !important;
    color: #94A3B8 !important;
    background: transparent !important;
    border: 1px solid transparent !important;
    padding: 7px 12px !important;
    border-radius: 9999px !important;
    cursor: pointer !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
    box-shadow: none !important;
    transition: all 0.2s ease !important;
}

.acad-island-navbar .island-dropdown-toggle:hover {
    color: #FFFFFF !important;
    background: rgba(255, 255, 255, 0.08) !important;
}

.acad-island-navbar .island-dropdown-content {
    position: absolute !important;
    top: calc(100% + 12px) !important;
    right: 0 !important;
    min-width: 210px !important;
    background: #000000 !important;
    border: 1px solid rgba(255, 255, 255, 0.16) !important;
    border-radius: 16px !important;
    padding: 8px !important;
    box-shadow: none !important;
    display: none !important;
    flex-direction: column !important;
    gap: 3px !important;
}

.acad-island-navbar .island-dropdown.open .island-dropdown-content {
    display: flex !important;
}

.acad-island-navbar .island-dropdown-content a {
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.84rem !important;
    font-weight: 600 !important;
    color: #CBD5E1 !important;
    padding: 8px 12px !important;
    border-radius: 10px !important;
    text-decoration: none !important;
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
    transition: background 0.18s ease !important;
}

.acad-island-navbar .island-dropdown-content a:hover {
    background: rgba(184, 80, 53, 0.2) !important;
    color: #FFFFFF !important;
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
    background: rgba(255, 255, 255, 0.06) !important;
    border: 1px solid rgba(255, 255, 255, 0.12) !important;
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
.lang-tab-btn:hover {
    color: #FFFFFF !important;
    background: rgba(255, 255, 255, 0.10) !important;
}
.lang-tab-btn.active {
    background: #E06341 !important;
    color: #FFFFFF !important;
}

.acad-island-navbar .island-pill-btn {
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.82rem !important;
    font-weight: 700 !important;
    color: #000000 !important;
    background: #FFFFFF !important; /* White pill button like Reference Image 2 */
    padding: 7px 18px !important;
    border-radius: 9999px !important;
    text-decoration: none !important;
    display: inline-flex !important;
    align-items: center !important;
    border: none !important;
    box-shadow: none !important;
    white-space: nowrap !important;
    transition: all 0.2s ease !important;
}

.acad-island-navbar .island-pill-btn:hover {
    transform: translateY(-1px) !important;
    background: #F1F5F9 !important;
    color: #000000 !important;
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

.acad-island-navbar .island-theme-toggle .icon-moon {
    display: none !important;
}
.acad-island-navbar .island-theme-toggle .icon-sun {
    display: inline-block !important;
}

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
    box-shadow: none !important;
}

.acad-island-navbar .island-mobile-drawer.open {
    display: flex !important;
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

@media (max-width: 1080px) {
    .acad-island-navbar .island-nav-menu,
    .acad-island-navbar .island-pill-btn {
        display: none !important;
    }
    .acad-island-navbar .island-mobile-toggle {
        display: inline-flex !important;
    }
}

/* Light Mode Overrides */
html[data-theme="light"] .acad-island-navbar .island-inner {
    background: #FFFFFF !important;
    border: 1px solid rgba(15, 23, 42, 0.12) !important;
    box-shadow: none !important;
}
html[data-theme="light"] .acad-island-navbar.island-compact .island-inner {
    background: #FFFFFF !important;
    border-color: rgba(15, 23, 42, 0.18) !important;
    box-shadow: none !important;
}
html[data-theme="light"] .acad-island-navbar .island-logo-circle {
    background: #0F172A !important;
    color: #FFFFFF !important;
}
html[data-theme="light"] .acad-island-navbar .logo-acad {
    color: #0F172A !important;
}
html[data-theme="light"] .acad-island-navbar .logo-csirt {
    color: #B85035 !important;
}
html[data-theme="light"] .acad-island-navbar .island-link {
    color: #475569 !important;
}
html[data-theme="light"] .acad-island-navbar .island-link:hover {
    color: #0F172A !important;
    background: rgba(15, 23, 42, 0.05) !important;
}
html[data-theme="light"] .acad-island-navbar .island-link.active {
    color: #0F172A !important;
    background: rgba(15, 23, 42, 0.08) !important;
    border-color: rgba(15, 23, 42, 0.12) !important;
    box-shadow: none !important;
}
html[data-theme="light"] .acad-island-navbar .island-dropdown-toggle {
    color: #475569 !important;
}
html[data-theme="light"] .acad-island-navbar .island-dropdown-toggle:hover {
    color: #0F172A !important;
    background: rgba(15, 23, 42, 0.05) !important;
}
html[data-theme="light"] .island-lang-tab {
    background: rgba(15, 23, 42, 0.06) !important;
    border-color: rgba(15, 23, 42, 0.12) !important;
}
html[data-theme="light"] .lang-tab-btn { color: #64748B !important; }
html[data-theme="light"] .lang-tab-btn:hover {
    color: #0F172A !important;
    background: rgba(15, 23, 42, 0.05) !important;
}
html[data-theme="light"] .lang-tab-btn.active {
    background: #E06341 !important;
    color: #FFFFFF !important;
}
html[data-theme="light"] .acad-island-navbar .island-dropdown-content {
    background: #FFFFFF !important;
    border: 1px solid rgba(15, 23, 42, 0.12) !important;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08) !important;
}
html[data-theme="light"] .acad-island-navbar .island-dropdown-content a {
    color: #1E293B !important;
}
html[data-theme="light"] .acad-island-navbar .island-dropdown-content a:hover {
    background: rgba(184, 80, 53, 0.08) !important;
    color: #B85035 !important;
}
html[data-theme="light"] .acad-island-navbar .island-pill-btn {
    background: #0F172A !important;
    color: #FFFFFF !important;
}
html[data-theme="light"] .acad-island-navbar .island-pill-btn:hover {
    background: #1E293B !important;
    color: #FFFFFF !important;
}
html[data-theme="light"] .acad-island-navbar .island-theme-toggle {
    border-color: rgba(15, 23, 42, 0.14) !important;
    background: rgba(15, 23, 42, 0.05) !important;
    color: #0F172A !important;
    box-shadow: none !important;
}
html[data-theme="light"] .acad-island-navbar .island-theme-toggle .icon-sun {
    display: none !important;
}
html[data-theme="light"] .acad-island-navbar .island-theme-toggle .icon-moon {
    display: inline-block !important;
}
html[data-theme="light"] .acad-island-navbar .island-mobile-toggle {
    color: #0F172A !important;
}
html[data-theme="light"] .acad-island-navbar .island-mobile-drawer {
    background: #FFFFFF !important;
    border-color: rgba(15, 23, 42, 0.12) !important;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.10) !important;
}
html[data-theme="light"] .acad-island-navbar .island-mobile-drawer .island-drawer-link {
    color: #1E293B !important;
}
html[data-theme="light"] .acad-island-navbar .island-mobile-drawer .island-drawer-link:hover {
    background: rgba(184, 80, 53, 0.08) !important;
    color: #B85035 !important;
}
html[data-theme="light"] .acad-island-navbar .island-mobile-drawer span {
    color: #1E293B !important;
}

/* Light Mode Body & Hero Overrides */
html[data-theme="light"] body,
html[data-theme="light"] .acad-history-wrapper {
    background-color: #F8FAFC !important;
    color: #1E293B !important;
}
html[data-theme="light"] .acad-history-hero {
    background: linear-gradient(180deg, #FFFFFF 0%, #F1F5F9 100%) !important;
}
html[data-theme="light"] .acad-ambient-glow {
    opacity: 0.05 !important;
}
html[data-theme="light"] .acad-badge-pill {
    background: rgba(184, 80, 53, 0.08) !important;
    border: 1px solid rgba(184, 80, 53, 0.25) !important;
    color: #B85035 !important;
    box-shadow: 0 2px 8px rgba(184, 80, 53, 0.08) !important;
}
html[data-theme="light"] .acad-hero-title {
    color: #0F172A !important;
    text-shadow: none !important;
}
html[data-theme="light"] .acad-hero-title span {
    background: linear-gradient(135deg, #B85035 0%, #E06341 100%) !important;
    -webkit-background-clip: text !important;
    -webkit-text-fill-color: transparent !important;
}
html[data-theme="light"] .acad-hero-desc {
    color: #475569 !important;
}
/* Executive Summary in Light Mode */
html[data-theme="light"] .acad-exec-summary {
    background: #FFFFFF !important;
    border: 1px solid rgba(15, 23, 42, 0.08) !important;
    box-shadow: 0 10px 35px rgba(15, 23, 42, 0.05) !important;
}
html[data-theme="light"] .acad-summary-badge {
    background: rgba(184, 80, 53, 0.08) !important;
    border: 1px solid rgba(184, 80, 53, 0.2) !important;
    color: #B85035 !important;
}
html[data-theme="light"] .acad-exec-summary h3 {
    color: #0F172A !important;
}
html[data-theme="light"] .acad-exec-summary p {
    color: #334155 !important;
}
html[data-theme="light"] .acad-exec-summary p strong {
    color: #0F172A !important;
}
html[data-theme="light"] .acad-stat-card {
    background: #F8FAFC !important;
    border: 1px solid rgba(15, 23, 42, 0.08) !important;
}
html[data-theme="light"] .acad-stat-card:hover {
    background: #FFFFFF !important;
    border-color: rgba(184, 80, 53, 0.4) !important;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06) !important;
}
html[data-theme="light"] .acad-stat-number,
html[data-theme="light"] .acad-stat-number span,
html[data-theme="light"] .acad-stat-number .counter-target,
html[data-theme="light"] .acad-stat-number .accent {
    color: #B85035 !important;
}
html[data-theme="light"] .acad-stat-label {
    color: #64748B !important;
}
/* Section Headings (Global) in Light Mode */
html[data-theme="light"] .acad-section-heading h2,
html[data-theme="light"] .acad-section-title {
    color: #0F172A !important;
    text-shadow: none !important;
}
html[data-theme="light"] .acad-section-heading p,
html[data-theme="light"] .acad-section-subtitle {
    color: #475569 !important;
}
/* Timeline in Light Mode */
html[data-theme="light"] .acad-timeline-track {
    background: #E2E8F0 !important;
}
html[data-theme="light"] .acad-timeline-fill {
    background: linear-gradient(180deg, #B85035, #E06341) !important;
}
html[data-theme="light"] .acad-timeline-node {
    background: #FFFFFF !important;
    border: 3px solid #B85035 !important;
    box-shadow: 0 0 10px rgba(184, 80, 53, 0.3) !important;
}
html[data-theme="light"] .acad-timeline-node.active {
    background: #B85035 !important;
    box-shadow: 0 0 16px rgba(184, 80, 53, 0.5) !important;
}
html[data-theme="light"] .acad-timeline-content,
html[data-theme="light"] .acad-timeline-card {
    background: #FFFFFF !important;
    border: 1px solid rgba(15, 23, 42, 0.08) !important;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.05) !important;
}
html[data-theme="light"] .acad-timeline-content:hover,
html[data-theme="light"] .acad-timeline-card:hover {
    border-color: rgba(184, 80, 53, 0.45) !important;
    transform: translateY(-4px) !important;
    box-shadow: 0 16px 36px rgba(15, 23, 42, 0.08), 0 0 20px rgba(184, 80, 53, 0.12) !important;
}
html[data-theme="light"] .acad-date-tag {
    background: #F1F5F9 !important;
    border: 1px solid #E2E8F0 !important;
    color: #B85035 !important;
}
html[data-theme="light"] .acad-status-badge,
html[data-theme="light"] .acad-item-tag {
    background: rgba(184, 80, 53, 0.08) !important;
    border: 1px solid rgba(184, 80, 53, 0.25) !important;
    color: #B85035 !important;
}
html[data-theme="light"] .acad-item-title {
    color: #0F172A !important;
}
html[data-theme="light"] .acad-item-desc,
html[data-theme="light"] .acad-timeline-content p,
html[data-theme="light"] .acad-timeline-card p {
    color: #475569 !important;
}
html[data-theme="light"] .acad-item-meta {
    color: #64748B !important;
    border-top: 1px solid rgba(15, 23, 42, 0.06) !important;
}
html[data-theme="light"] .acad-item-meta span {
    color: #0F172A !important;
    font-weight: 600 !important;
}
/* Analysis Cards in Light Mode */
html[data-theme="light"] .acad-analysis-card {
    background: #FFFFFF !important;
    border: 1px solid rgba(15, 23, 42, 0.08) !important;
    box-shadow: 0 8px 30px rgba(15, 23, 42, 0.05) !important;
}
html[data-theme="light"] .acad-analysis-card:hover {
    border-color: rgba(184, 80, 53, 0.4) !important;
    transform: translateY(-4px) !important;
    box-shadow: 0 16px 36px rgba(15, 23, 42, 0.08) !important;
}
html[data-theme="light"] .acad-card-icon {
    background: rgba(184, 80, 53, 0.08) !important;
    border: 1px solid rgba(184, 80, 53, 0.2) !important;
    color: #B85035 !important;
}
html[data-theme="light"] .acad-analysis-card h3,
html[data-theme="light"] .acad-analysis-card-header h3,
html[data-theme="light"] .acad-analysis-card h4 {
    color: #0F172A !important;
}
html[data-theme="light"] .acad-analysis-card p {
    color: #475569 !important;
}
html[data-theme="light"] .acad-card-footer {
    border-top: 1px solid rgba(15, 23, 42, 0.06) !important;
}
html[data-theme="light"] .acad-card-tag {
    background: #F1F5F9 !important;
    color: #475569 !important;
    border: 1px solid #E2E8F0 !important;
}
html[data-theme="light"] .acad-citation-badge {
    background: rgba(184, 80, 53, 0.08) !important;
    color: #B85035 !important;
    border: 1px solid rgba(184, 80, 53, 0.2) !important;
}
html[data-theme="light"] .acad-analysis-list li {
    color: #334155 !important;
}
/* Comparison Table in Light Mode */
html[data-theme="light"] .acad-table-card {
    background: #FFFFFF !important;
    border: 1px solid rgba(15, 23, 42, 0.08) !important;
    box-shadow: 0 10px 35px rgba(15, 23, 42, 0.05) !important;
}
html[data-theme="light"] .acad-search-box input {
    background: #F8FAFC !important;
    border: 1px solid #E2E8F0 !important;
    color: #0F172A !important;
}
html[data-theme="light"] .acad-search-box input::placeholder {
    color: #94A3B8 !important;
}
html[data-theme="light"] .acad-search-box i {
    color: #94A3B8 !important;
}
html[data-theme="light"] .acad-filter-btn {
    background: #F8FAFC !important;
    border: 1px solid #E2E8F0 !important;
    color: #475569 !important;
}
html[data-theme="light"] .acad-filter-btn:hover {
    background: #F1F5F9 !important;
    color: #0F172A !important;
}
html[data-theme="light"] .acad-filter-btn.active {
    background: #B85035 !important;
    border-color: #B85035 !important;
    color: #FFFFFF !important;
}
html[data-theme="light"] .acad-custom-table thead th,
html[data-theme="light"] .acad-comparison-table th {
    background: #F8FAFC !important;
    color: #475569 !important;
    border-bottom: 1px solid #E2E8F0 !important;
}
html[data-theme="light"] .acad-custom-table tbody tr,
html[data-theme="light"] .acad-comparison-table tr {
    border-bottom: 1px solid rgba(15, 23, 42, 0.06) !important;
}
html[data-theme="light"] .acad-custom-table tbody tr:hover,
html[data-theme="light"] .acad-custom-table tbody tr:hover td,
html[data-theme="light"] .acad-comparison-table tr:hover td {
    background: rgba(184, 80, 53, 0.03) !important;
}
html[data-theme="light"] .acad-custom-table tbody td,
html[data-theme="light"] .acad-comparison-table td {
    color: #334155 !important;
    border-bottom: 1px solid rgba(15, 23, 42, 0.06) !important;
}
html[data-theme="light"] .acad-inst-name {
    color: #0F172A !important;
}
html[data-theme="light"] .badge-public {
    background: rgba(59, 130, 246, 0.1) !important;
    color: #1D4ED8 !important;
    border: 1px solid rgba(59, 130, 246, 0.25) !important;
}
html[data-theme="light"] .badge-private {
    background: rgba(168, 85, 247, 0.1) !important;
    color: #7E22CE !important;
    border: 1px solid rgba(168, 85, 247, 0.25) !important;
}
html[data-theme="light"] .badge-network {
    background: rgba(234, 88, 12, 0.1) !important;
    color: #C2410C !important;
    border: 1px solid rgba(234, 88, 12, 0.25) !important;
}
html[data-theme="light"] .acad-year-pill {
    background: #F1F5F9 !important;
    border: 1px solid #E2E8F0 !important;
    color: #475569 !important;
}
html[data-theme="light"] .acad-link-btn {
    background: rgba(184, 80, 53, 0.08) !important;
    border: 1px solid rgba(184, 80, 53, 0.2) !important;
    color: #B85035 !important;
}
html[data-theme="light"] .acad-link-btn:hover {
    background: #B85035 !important;
    border-color: #B85035 !important;
    color: #FFFFFF !important;
}
/* Section 5: CTA in Light Mode */
html[data-theme="light"] .acad-cta-card {
    background: linear-gradient(135deg, #FFFFFF 0%, #FFF5F2 100%) !important;
    border: 1px solid rgba(184, 80, 53, 0.2) !important;
    box-shadow: 0 15px 45px rgba(184, 80, 53, 0.08) !important;
}
html[data-theme="light"] .acad-cta-card h2 {
    color: #0F172A !important;
}
html[data-theme="light"] .acad-cta-card p {
    color: #475569 !important;
}
html[data-theme="light"] .acad-cta-btn-group .btn-style-one {
    background: #FFFFFF !important;
    border: 1px solid #CBD5E1 !important;
    color: #0F172A !important;
}
html[data-theme="light"] .acad-cta-btn-group .btn-style-one:hover {
    background: #0F172A !important;
    border-color: #0F172A !important;
    color: #FFFFFF !important;
}

/* Executive Centered Layout - Balanced Margins on 1280px Viewport */
.acad-home-wrapper .container,
.acad-history-wrapper .container {
    width: 100% !important;
    max-width: 1200px !important;
    margin-left: auto !important;
    margin-right: auto !important;
    padding-left: 24px !important;
    padding-right: 24px !important;
}
@media (min-width: 1440px) {
    .acad-home-wrapper .container,
    .acad-history-wrapper .container {
        max-width: 1200px !important;
    }
}

/* Transparent Section Backgrounds in Light Mode to eliminate dark muddy overlay */
html[data-theme="light"] .acad-analysis-section,
html[data-theme="light"] .acad-timeline-section,
html[data-theme="light"] .acad-table-section,
html[data-theme="light"] .acad-cta-section {
    background: transparent !important;
}
html[data-theme="light"] .acad-analysis-card {
    background: #FFFFFF !important;
    border: 1px solid rgba(15, 23, 42, 0.08) !important;
    box-shadow: 0 6px 25px rgba(15, 23, 42, 0.04) !important;
}
html[data-theme="light"] .acad-analysis-card:hover {
    border-color: rgba(184, 80, 53, 0.45) !important;
    box-shadow: 0 14px 35px rgba(15, 23, 42, 0.08) !important;
    transform: translateY(-4px) !important;
}
html[data-theme="light"] .acad-analysis-card h3,
html[data-theme="light"] .acad-analysis-card-header h3 {
    color: #0F172A !important;
}
html[data-theme="light"] .acad-analysis-card p {
    color: #475569 !important;
}
html[data-theme="light"] .acad-card-footer {
    border-top: 1px solid rgba(15, 23, 42, 0.06) !important;
}
html[data-theme="light"] .acad-card-tag {
    color: #64748B !important;
}
html[data-theme="light"] .acad-citation-badge {
    background: rgba(184, 80, 53, 0.08) !important;
    color: #B85035 !important;
    border: 1px solid rgba(184, 80, 53, 0.22) !important;
}
html[data-theme="light"] .acad-card-icon {
    background: rgba(184, 80, 53, 0.08) !important;
    border: 1px solid rgba(184, 80, 53, 0.2) !important;
    color: #B85035 !important;
}

.acad-analysis-card-header {
    display: block !important;
    margin-bottom: 14px !important;
}
.acad-card-icon {
    display: none !important;
}
.acad-analysis-grid {
    display: grid !important;
    grid-template-columns: repeat(2, 1fr) !important;
    gap: 24px !important;
    align-items: stretch !important;
}
.acad-analysis-card {
    display: flex !important;
    flex-direction: column !important;
    height: 100% !important;
    justify-content: space-between !important;
    padding: 30px 26px !important;
    box-sizing: border-box !important;
}
.acad-analysis-card h3,
.acad-analysis-card-header h3 {
    min-height: 2.6rem !important;
    display: flex !important;
    align-items: center !important;
    margin-top: 0 !important;
    margin-bottom: 12px !important;
}
.acad-analysis-card p {
    flex-grow: 1 !important;
    margin-bottom: 20px !important;
}
.acad-card-footer {
    margin-top: auto !important;
    padding-top: 14px !important;
}
@media (max-width: 900px) {
    .acad-analysis-grid {
        grid-template-columns: 1fr !important;
    }
}

/* ==========================================================================
   Section 4: Trusted Partners Grid & Logo Cards (Harmonized with Collaborate)
   ========================================================================== */
.acad-partners-section {
    padding: 70px 0 90px 0 !important;
    position: relative;
    overflow: hidden;
}
.acad-partners-grid {
    display: grid !important;
    grid-template-columns: repeat(5, 1fr) !important;
    gap: 22px !important;
    align-items: stretch !important;
    margin-top: 36px !important;
}
.acad-partner-card {
    background: #FFFFFF !important;
    border: 1px solid rgba(15, 23, 42, 0.08) !important;
    border-radius: 18px !important;
    padding: 24px 20px !important;
    min-height: 120px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05) !important;
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.3s ease !important;
    cursor: default;
    box-sizing: border-box !important;
}
.acad-partner-card:hover {
    transform: translateY(-5px) !important;
    box-shadow: 0 12px 30px rgba(224, 99, 65, 0.16) !important;
    border-color: rgba(224, 99, 65, 0.45) !important;
}
.acad-partner-logo-wrap {
    width: 100% !important;
    height: 100% !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}
.acad-partner-logo-wrap img {
    max-width: 85% !important;
    max-height: 48px !important;
    width: auto !important;
    height: auto !important;
    object-fit: contain !important;
    display: block !important;
    filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.04));
    transition: transform 0.3s ease !important;
}
.acad-partner-card[data-partner="bssn"] .acad-partner-logo-wrap img {
    max-height: 58px !important;
    max-width: 58px !important;
}
.acad-partner-card:hover .acad-partner-logo-wrap img {
    transform: scale(1.06) !important;
}

/* Dark Mode Harmonization */
html[data-theme="dark"] .acad-partner-card {
    background: #FFFFFF !important;
    border: 1px solid rgba(255, 255, 255, 0.2) !important;
    box-shadow: 0 6px 25px rgba(0, 0, 0, 0.4) !important;
}
html[data-theme="dark"] .acad-partner-card:hover {
    box-shadow: 0 14px 35px rgba(0, 0, 0, 0.5), 0 0 20px rgba(224, 99, 65, 0.25) !important;
    border-color: #E06341 !important;
}

/* Responsive */
@media (max-width: 1024px) {
    .acad-partners-grid {
        grid-template-columns: repeat(3, 1fr) !important;
        gap: 18px !important;
    }
}
@media (max-width: 680px) {
    .acad-partners-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 14px !important;
    }
    .acad-partner-card {
        min-height: 105px !important;
        padding: 18px 14px !important;
    }
    .acad-partner-logo-wrap img {
        max-height: 40px !important;
    }
    .acad-partner-card[data-partner="bssn"] .acad-partner-logo-wrap img {
        max-height: 50px !important;
        max-width: 50px !important;
    }
}
@media (max-width: 420px) {
    .acad-partners-grid {
        grid-template-columns: 1fr !important;
    }
}
</style>


<!-- Google Fonts Preconnect & High-Impact Typography Loading -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

<!-- ==========================================================================
     Dynamic Island Floating Header Navigation (Reference Image 2 Inspired)
     ========================================================================== -->
<header class="acad-island-navbar" id="dynamicIsland">
    <div class="island-inner">
        <!-- Brand / Identity with Logo Image (Reference Image 1) -->
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="island-brand" title="Beranda Resmi ACAD-CSIRT Indonesia">
            <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/acadcsirt-navbar-logo.jpg?v=20260916" alt="ACAD-CSIRT Logo" class="island-brand-img" />
        </a>

        <!-- Right Group: Nav Links + Language + Theme Toggle -->
        <div class="island-right-group">
            <nav class="island-nav-menu" role="navigation">
                <a href="<?php echo esc_url( home_url( '/#about' ) ); ?>" class="island-link active">About</a>
                <a href="<?php echo esc_url( home_url( '/direktori-kampus/' ) ); ?>" class="island-link">Community</a>
                <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>" class="island-link">Services</a>
                <a href="<?php echo esc_url( home_url( '/#incident' ) ); ?>" class="island-link">Incident Response</a>
                <a href="<?php echo esc_url( home_url( '/#research' ) ); ?>" class="island-link">Research</a>
                <a href="<?php echo esc_url( home_url( '/#activities' ) ); ?>" class="island-link">Events</a>
                <a href="<?php echo esc_url( home_url( '/#news' ) ); ?>" class="island-link">News</a>
            </nav>

            <div class="island-cta-wrap">
                <!-- Language Switcher Tab [ ID | EN ] -->
                <div class="island-lang-tab" id="acadLangTabHist" role="group" aria-label="Ganti Bahasa / Switch Language">
                    <button type="button" class="lang-tab-btn active" data-lang="id" onclick="window.__setAcadLanguage('id')" aria-label="Bahasa Indonesia">ID</button>
                    <button type="button" class="lang-tab-btn" data-lang="en" onclick="window.__setAcadLanguage('en')" aria-label="English">EN</button>
                </div>

                <button type="button" class="island-theme-toggle" id="acadThemeToggle" onclick="__toggleAcadTheme(event)" aria-label="Ganti Tema (Dark/Light)" title="Ganti Mode Tampilan (Dark/Light)">
                    <i class="fa-solid fa-sun icon-sun"></i>
                    <i class="fa-solid fa-moon icon-moon"></i>
                </button>
                <button type="button" class="island-mobile-toggle" id="islandMobileToggle" aria-label="Buka Menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Drawer Navigation -->
    <div class="island-mobile-drawer" id="islandMobileDrawer">
        <a href="<?php echo esc_url( home_url( '/#about' ) ); ?>" class="island-drawer-link active">About</a>
        <a href="<?php echo esc_url( home_url( '/direktori-kampus/' ) ); ?>" class="island-drawer-link">Community</a>
        <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>" class="island-drawer-link">Services</a>
        <a href="<?php echo esc_url( home_url( '/#incident' ) ); ?>" class="island-drawer-link">Incident Response</a>
        <a href="<?php echo esc_url( home_url( '/#research' ) ); ?>" class="island-drawer-link">Research</a>
        <a href="<?php echo esc_url( home_url( '/#activities' ) ); ?>" class="island-drawer-link">Events</a>
        <a href="<?php echo esc_url( home_url( '/#news' ) ); ?>" class="island-drawer-link">News</a>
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

<div class="acad-history-wrapper">
    <!-- Ambient Lighting FX -->
    <div class="acad-ambient-glow glow-1"></div>
    <div class="acad-ambient-glow glow-2"></div>
    <div class="acad-ambient-glow glow-3"></div>

    <!-- ==========================================================================
         Section 1: Hero & Executive Summary
         ========================================================================== -->
    <section class="acad-history-hero" id="summary">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <h1 class="acad-hero-title">
                        History of <span>Academic CSIRTs</span> in Indonesia
                    </h1>

                    <p class="acad-hero-desc">
                        Tracing the evolution of Indonesian higher-education cybersecurity from pioneering volunteer efforts to institutionalized, BSSN-certified Computer Security Incident Response Teams.
                    </p>

                    <!-- Executive Summary Card -->
                    <div class="acad-exec-summary">
                        <div class="acad-exec-header">
                            <i class="fa-solid fa-file-shield"></i>
                            <h3>Executive Summary</h3>
                        </div>
                        <p class="acad-exec-text">
                            The history of Academic CSIRTs in Indonesia traces back to <strong>2009</strong>, identified in ACAD-CSIRT's own definitive documentation as the beginning of the academic CSIRT community. In 2010, foundation-building activities expanded across research, security awareness, and technical capabilities, including initiatives connected with Swiss German University. In <strong>2011</strong>, the academic cybersecurity community at <strong>Swiss German University (SGU)</strong> formally established <strong>ACAD-CSIRT</strong>, setting in motion more than a decade and a half of higher-education cyber-resilience leadership.
                        </p>
                        <p class="acad-exec-text">
                            From early expansion into university education (2012–2014) and professionalization with ISO 27001 / IR methodology (2015–2018), the consortium progressed to honeynet research and national academic coordination (2019–2020), national institutionalization via Munas II (2021–2022), the launch of the SGU SOC as an operational nerve center (2023), SOC–CSIRT integration (2024), and nationwide BSSN STR registration scaling (2025). By <strong>2026</strong>, ACAD-CSIRT stands as a mature academic cyber-resilience ecosystem uniting campus CSIRTs, SOCs, threat intelligence, education, BSSN governance, and industry collaboration across Indonesia.
                        </p>

                        <!-- Key Milestone Stats -->
                        <div class="acad-stats-grid">
                            <div class="acad-stat-card">
                                <div class="acad-stat-number"><span class="counter-target accent" data-target="2009">0</span></div>
                                <div class="acad-stat-label">Inception Year (Community)</div>
                            </div>
                            <div class="acad-stat-card">
                                <div class="acad-stat-number"><span class="counter-target accent" data-target="2011">0</span></div>
                                <div class="acad-stat-label">Formal Establishment (SGU)</div>
                            </div>
                            <div class="acad-stat-card">
                                <div class="acad-stat-number"><span class="counter-target accent" data-target="17">0</span><span class="accent">+</span></div>
                                <div class="acad-stat-label">Years of Evolution</div>
                            </div>
                            <div class="acad-stat-card">
                                <div class="acad-stat-number"><span class="accent">STR</span></div>
                                <div class="acad-stat-label">BSSN Certification Era</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Section 2: Chronological Timeline (2009 - 2026)
         ========================================================================== -->
    <section class="acad-timeline-section" id="timeline">
        <div class="container">
            <div class="acad-section-heading">
                <h2>Milestones of Academic Incident Response (2009–2026)</h2>
                <p>The definitive chronological history of Academic CSIRTs in Indonesia from community inception at SGU to nationwide cyber-resilience maturity.</p>
            </div>

            <div class="acad-timeline-container">
                <div class="acad-timeline-track"></div>
                <div class="acad-timeline-fill"></div>

                <!-- Milestone 1: 2009–2011 (Left) -->
                <div class="acad-timeline-item left" data-year="era-1">
                    <div class="acad-timeline-node"></div>
                    <div class="acad-timeline-content">
                        <div class="acad-item-top">
                            <span class="acad-date-tag">2009 – 2011</span>
                            <span class="acad-status-badge">Inception & Founding</span>
                        </div>
                        <h4 class="acad-item-title">Beginning & Formal Establishment at SGU</h4>
                        <p class="acad-item-desc">
                            From initial community inception in 2009 and capability-building in 2010, the cybersecurity academic group at Swiss German University (SGU) formally established ACAD-CSIRT in 2011, laying the foundational cornerstone for higher education incident response in Indonesia.
                        </p>
                        <div class="acad-item-meta">
                            <i class="fa-solid fa-building-columns"></i> Key Actors: <span>Swiss German University (SGU) & Academic Pioneers</span>
                        </div>
                    </div>
                </div>

                <!-- Milestone 2: 2012–2020 (Right) -->
                <div class="acad-timeline-item right" data-year="era-2">
                    <div class="acad-timeline-node"></div>
                    <div class="acad-timeline-content">
                        <div class="acad-item-top">
                            <span class="acad-date-tag">2012 – 2020</span>
                            <span class="acad-status-badge">Expansion & Research</span>
                        </div>
                        <h4 class="acad-item-title">Cross-Campus Expansion, ISO 27001 & Honeynet Telemetry</h4>
                        <p class="acad-item-desc">
                            The consortium expanded across Indonesian universities through cybersecurity education, incident handling workshops, ISO 27001/IR methodology standardization (2015–2018), and threat telemetry exchange with the Indonesia Honeynet Project (2019–2020).
                        </p>
                        <div class="acad-item-meta">
                            <i class="fa-solid fa-network-wired"></i> Key Actors: <span>ACAD-CSIRT Network, University Members & Indonesia Honeynet Project</span>
                        </div>
                    </div>
                </div>

                <!-- Milestone 3: 2021–2023 (Left) - Clickable navigation to dedicated Leadership & Governance page -->
                <div class="acad-timeline-item left acad-clickable-milestone" data-year="era-3" onclick="window.location.href='<?php echo esc_url( home_url( '/leadership/' ) ); ?>'" style="cursor: pointer;" title="Klik untuk membuka Halaman Kepemimpinan & Dokumen Acuan">
                    <div class="acad-timeline-node"></div>
                    <div class="acad-timeline-content">
                        <div class="acad-item-top">
                            <span class="acad-date-tag">2021 – 2023</span>
                            <span class="acad-status-badge">Operational Transformation</span>
                        </div>
                        <h4 class="acad-item-title">Institusionalisasi & Transformasi Operasional SGU SOC</h4>
                        <div class="acad-item-desc">
                            <div style="margin-bottom: 12px;">
                                <strong style="color: #fff;">2021–2022 — Institutionalization</strong><br>
                                The academic CSIRT community develops a stronger organizational and national coordination structure.
                            </div>
                            <div>
                                <strong style="color: #fff;">2023 — Operational transformation</strong><br>
                                The SGU SOC became the national incident-response coordination center for incidents reported to ACAD-CSIRT and provided SOC as A Service to universities and members of ACAD CSIRT. The SOC also serves as a learning environment for ACAD CSIRT students to learn how to handle incidents in the real world context.
                            </div>
                        </div>
                        <div class="acad-item-meta">
                            <i class="fa-solid fa-landmark"></i> Key Actors: <span>Prof. Richardus Eko Indrajit, UK Maranatha Bandung, SGU SOC & BSSN</span>
                        </div>
                        <div class="acad-milestone-cta-wrap mt-3 pt-2" style="border-top: 1px dashed rgba(255,255,255,0.12); display: flex; justify-content: flex-end;">
                            <a href="<?php echo esc_url( home_url( '/leadership/' ) ); ?>" class="acad-milestone-btn" style="display: inline-flex; align-items: center; gap: 8px; font-size: 0.84rem; font-weight: 700; color: #E06341; text-decoration: none; padding: 6px 14px; border-radius: 8px; background: rgba(224,99,65,0.1); border: 1px solid rgba(224,99,65,0.25); transition: all 0.2s ease;">
                                <span data-lang-key="history_milestone3_cta">Buka Sambutan & Dokumen Acuan</span>
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Milestone 4: 2024–2026+ (Right) -->
                <div class="acad-timeline-item right" data-year="era-4">
                    <div class="acad-timeline-node"></div>
                    <div class="acad-timeline-content">
                        <div class="acad-item-top">
                            <span class="acad-date-tag">2024 – 2026+</span>
                            <span class="acad-status-badge">Ecosystem Maturity</span>
                        </div>
                        <h4 class="acad-item-title">SOC–CSIRT Integration, Nationwide BSSN STR & Cyber Resilience</h4>
                        <p class="acad-item-desc">
                            ACAD-CSIRT achieved full ecosystem maturity: integrating campus SOCs, incident response, honeynet research, PDP Law compliance, and nationwide BSSN STR certification scaling for universities (UGM, UK Maranatha, Atma Jaya, UMY, Unram) to safeguard Indonesia's higher education.
                        </p>
                        <div class="acad-item-meta">
                            <i class="fa-solid fa-shield-halved"></i> Key Actors: <span>BSSN, ACAD-CSIRT Consortium & Certified Campuses Nationwide</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Section 3: Analysis of Key Developments (8 Modules)
         ========================================================================== -->
    <section class="acad-analysis-section" id="analysis">
        <div class="container">
            <div class="acad-section-heading">
                <h2>Analysis of Key Developments</h2>
                <p>An examination of institutional policies, structural evolutions, threat patterns, and collaborative mechanisms in Indonesian higher education cyber response.</p>
            </div>

            <div class="acad-analysis-grid">
                <!-- Module 1 -->
                <div class="acad-analysis-card" data-module="1">
                    <div class="acad-analysis-card-header">
                        <h3>Community Inception & Formal Establishment at SGU (2009–2011)</h3>
                    </div>
                    <p>
                        ACAD-CSIRT's definitive documentation identifies 2009 as the beginning of the academic CSIRT community in Indonesia. Throughout 2010, the emerging community focused on foundation-building across research, security-awareness, and technical incident response capabilities. In 2011, the academic cybersecurity community at Swiss German University (SGU) formally established ACAD-CSIRT, creating the cornerstone for structured higher-education cyber resilience in Indonesia.
                    </p>
                    <div class="acad-card-footer">
                        <span class="acad-card-tag">Founding Era</span>
                        <span class="acad-citation-badge">Swiss German University (SGU)</span>
                    </div>
                </div>

                <!-- Module 2 -->
                <div class="acad-analysis-card" data-module="2">
                    <div class="acad-analysis-card-header">
                        <h3>Mandates & Regulatory Framework</h3>
                    </div>
                    <p>
                        Government law and national cybersecurity directives have systematically framed modern campus CSIRTs. Kominfo Regulation No. 8/2012 established ID-SIRTII/CC, while BSSN Regulation No. 10/2020 on Tim Tanggap Insiden Siber (TTIS) mandated formal registration. The 2022 Personal Data Protection (PDP) Law further compels universities to safeguard research intellectual property and student data.
                    </p>
                    <div class="acad-card-footer">
                        <span class="acad-card-tag">Compliance & Governance</span>
                        <span class="acad-citation-badge">BSSN Reg 10/2020 & UU PDP</span>
                    </div>
                </div>

                <!-- Module 3 -->
                <div class="acad-analysis-card" data-module="3">
                    <div class="acad-analysis-card-header">
                        <h3>Formation of Formal Campus CSIRTs</h3>
                    </div>
                    <p>
                        Driven by regulatory mandates and severe threats like ransomware and credential dumps, universities established formal, registered CSIRTs. UGM conducted a comprehensive audit to earn the first state university STR in June 2023. UK Maranatha followed in July 2023, while UMY (Feb 2026) and Unram (Jun 2026) added robust certified nodes across Java and NTB.
                    </p>
                    <div class="acad-card-footer">
                        <span class="acad-card-tag">STR Registration</span>
                        <span class="acad-citation-badge">115+ Nationwide CSIRTs</span>
                    </div>
                </div>

                <!-- Module 4 -->
                <div class="acad-analysis-card" data-module="4">
                    <div class="acad-analysis-card-header">
                        <h3>Personnel & Organizational Structure</h3>
                    </div>
                    <p>
                        Most campus CSIRTs operate as agile units under university IT directorates (e.g., DSSDI at UGM, Engineering at UMY under Dr. Nur Hayati). At the national umbrella level, ACAD-CSIRT functions as a structured non-profit entity (11–50 core personnel) chaired by Prof. Richardus Eko Indrajit, bridging campus teams with government and industry experts.
                    </p>
                    <div class="acad-card-footer">
                        <span class="acad-card-tag">Operational Leadership</span>
                        <span class="acad-citation-badge">Consortium Governance</span>
                    </div>
                </div>

                <!-- Module 5 -->
                <div class="acad-analysis-card" data-module="5">
                    <div class="acad-analysis-card-header">
                        <h3>Major Incidents & Threat Landscape</h3>
                    </div>
                    <p>
                        National threat telemetry revealed urgent risks: BSSN reported 15 university portals compromised by data breaches in a single week, alongside over 37,000 national cybercrime complaints logged by Polri. Academic CSIRTs actively mitigate campus ransomware, web defacements, student phishing campaigns, and unauthorized data scraping.
                    </p>
                    <div class="acad-card-footer">
                        <span class="acad-card-tag">Threat Mitigation</span>
                        <span class="acad-citation-badge">Breach Containment</span>
                    </div>
                </div>

                <!-- Module 6 -->
                <div class="acad-analysis-card" data-module="6">
                    <div class="acad-analysis-card-header">
                        <h3>Organizational & Agency Realignment</h3>
                    </div>
                    <p>
                        Presidential Regulation 53/2017 created BSSN, unifying national cyber defense under a single agency. BSSN systematically inaugurated sectoral CSIRTs—including 43 new TTIS units in July 2025 encompassing Atma Jaya Catholic University. Concurrently, ACAD-CSIRT formalized its collaboration agreements with BSSN, BRIN, and the Ministry of Education.
                    </p>
                    <div class="acad-card-footer">
                        <span class="acad-card-tag">National Coordination</span>
                        <span class="acad-citation-badge">BSSN Leadership</span>
                    </div>
                </div>

                <!-- Module 7 -->
                <div class="acad-analysis-card" data-module="7">
                    <div class="acad-analysis-card-header">
                        <h3>Funding Models & Sustainability</h3>
                    </div>
                    <p>
                        Institutional CSIRTs are primarily funded via internal university operational budgets and university endowment allocations. Supplementary funding arrives through BSSN capacity-building training grants, infrastructure support, and joint consortium partnerships with national research bodies (BRIN) and certified technology sponsors.
                    </p>
                    <div class="acad-card-footer">
                        <span class="acad-card-tag">Fiscal Structure</span>
                        <span class="acad-citation-badge">University & State Grants</span>
                    </div>
                </div>

                <!-- Module 8 -->
                <div class="acad-analysis-card" data-module="8">
                    <div class="acad-analysis-card-header">
                        <h3>Collaborations & Capacity Building</h3>
                    </div>
                    <p>
                        Continuous international and national cross-training fortifies incident responder skills. Key programs include JICA’s partnership with IDCare (Universitas Indonesia) in 2024–25, APNIC technical engagements, and the annual <em>Cyber Jawara</em> national hacking and defense competition run by CSIRT.ID to cultivate academic cyber talent.
                    </p>
                    <div class="acad-card-footer">
                        <span class="acad-card-tag">Talent Pipeline</span>
                        <span class="acad-citation-badge">JICA, IDCare & Cyber Jawara</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Section 4: Trusted Partners (Our Network)
         ========================================================================== -->
    <section class="acad-partners-section" id="partners">
        <div class="container">
            <div class="acad-section-heading">
                <span class="acad-section-badge">
                    <i class="fa-solid fa-handshake"></i>
                    <span data-lang-key="partners_badge">Our Network</span>
                </span>
                <h2 data-lang-key="partners_title">Trusted Partners</h2>
                <p data-lang-key="partners_subtitle">Organizations we're proud to work with</p>
            </div>

            <div class="acad-partners-grid">
                <!-- APJII -->
                <div class="acad-partner-card" data-partner="apjii" title="APJII - Asosiasi Penyelenggara Jasa Internet Indonesia">
                    <div class="acad-partner-logo-wrap">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/partners/logo-apjii.png" alt="APJII" loading="lazy">
                    </div>
                </div>

                <!-- APNIC -->
                <div class="acad-partner-card" data-partner="apnic" title="APNIC - Asia-Pacific Network Information Centre">
                    <div class="acad-partner-logo-wrap">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/partners/logo-apnic.svg" alt="APNIC" loading="lazy">
                    </div>
                </div>

                <!-- BRIN -->
                <div class="acad-partner-card" data-partner="brin" title="BRIN - Badan Riset dan Inovasi Nasional">
                    <div class="acad-partner-logo-wrap">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/partners/logo-brin.png" alt="BRIN" loading="lazy">
                    </div>
                </div>

                <!-- BSSN -->
                <div class="acad-partner-card" data-partner="bssn" title="BSSN - Badan Siber dan Sandi Negara">
                    <div class="acad-partner-logo-wrap">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/partners/logo-bssn.png" alt="BSSN" loading="lazy">
                    </div>
                </div>

                <!-- IHP -->
                <div class="acad-partner-card" data-partner="ihp" title="IHP - Indonesia Honeynet Project">
                    <div class="acad-partner-logo-wrap">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/partners/logo-ihp.png" alt="Indonesia Honeynet Project" loading="lazy">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Section 5: Ecosystem & Call to Action
         ========================================================================== -->
    <section class="acad-cta-section" id="consortium">
        <div class="container">
            <div class="acad-cta-card">
                <h2>Strengthen Your Higher Education Cyber Defense</h2>
                <p>
                    Connect with the ACAD-CSIRT national consortium, access standard operating incident response templates, and align your institution with BSSN TTIS certification standards.
                </p>
                <div class="acad-cta-btn-group">
                    <a href="#registration-form" class="theme-btn acad-join-cta-trigger" role="button" aria-haspopup="dialog" aria-label="Join ACAD-CSIRT Network - Open Registration Form" onclick="if(window.openAcadcsirtModal){event.preventDefault();openAcadcsirtModal();} return false;">
                        <span class="link-effect">
                            <span class="effect-1">Join ACAD-CSIRT Network</span>
                            <span class="effect-1">Join ACAD-CSIRT Network</span>
                        </span>
                        <span class="arrow-all">
                            <i>
                                <svg width="16" height="19" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2 6H10M10 6L6 2M10 6L6 10" stroke="#061153" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </i>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <?php get_template_part( 'inc/acadcsirt-footer' ); ?>
</div>

<?php 
// Suppress legacy Header Footer Elementor templates from rendering
add_filter( 'enable_hfe_render_footer', '__return_false', 999 );
add_filter( 'hfe_footer_enabled', '__return_false', 999 );
get_footer(); 
?>

