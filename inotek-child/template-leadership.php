<?php
/**
 * Template Name: ACAD-CSIRT Leadership & Governance
 * Template Post Type: page
 *
 * Portal Mandiri Kepemimpinan, Suara Pimpinan & Dokumen Acuan Resmi
 * Berisi Sambutan & Arahan Kebijakan Prof. Richardus Eko Indrajit serta Dokumen Acuan Standar CSIRT Perguruan Tinggi
 *
 * @package Inotek
 */

// Suppress legacy Header Footer Elementor templates
add_filter( 'enable_hfe_render_header', '__return_false', 999 );
add_filter( 'hfe_header_enabled', '__return_false', 999 );
add_filter( 'enable_hfe_render_footer', '__return_false', 999 );
add_filter( 'hfe_footer_enabled', '__return_false', 999 );

get_header();

$theme_assets_uri = get_stylesheet_directory_uri();
$asset_ver = '3.9.' . time();

wp_enqueue_style( 'acadcsirt-home-css', $theme_assets_uri . '/assets/css/acadcsirt-home.css', array(), $asset_ver );
wp_enqueue_script( 'acadcsirt-lang-js', $theme_assets_uri . '/assets/js/acadcsirt-lang.js', array( 'jquery' ), $asset_ver, true );
?>

<!-- Early Theme Detection Script (Zero-Flicker) -->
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
        if (window.__lastThemeToggle && (now - window.__lastThemeToggle < 250)) return;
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
            setTimeout(function() { btn.style.transform = ''; }, 150);
        });
        try {
            window.dispatchEvent(new CustomEvent('acadThemeChange', { detail: { theme: next } }));
        } catch(eEvt) {}
    };

    window.__toggleAcadMobileMenu = function(btn, e) {
        if (e && e.preventDefault) e.preventDefault();
        var drawer = document.getElementById('leadershipMobileDrawer');
        if (drawer) {
            drawer.classList.toggle('open');
        }
    };

    document.addEventListener("DOMContentLoaded", function() {
        var current = document.documentElement.getAttribute('data-theme') || 'light';
        var sunIcons = document.querySelectorAll('.island-theme-toggle .icon-sun');
        var moonIcons = document.querySelectorAll('.island-theme-toggle .icon-moon');
        sunIcons.forEach(function(el) { el.style.display = (current === 'dark') ? 'inline-block' : 'none'; });
        moonIcons.forEach(function(el) { el.style.display = (current === 'light') ? 'inline-block' : 'none'; });
    });
})();
</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

<style>
/* =========================================================
   Island Navbar Perfect Styles (Matching Gambar 2 Reference)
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
    background: #FFFFFF !important;
    border: 1px solid rgba(15, 23, 42, 0.12) !important;
    border-radius: 9999px !important;
    padding: 6px 20px 6px 20px !important;
    box-shadow: none !important;
    backdrop-filter: blur(16px) !important;
    -webkit-backdrop-filter: blur(16px) !important;
}

html[data-theme="dark"] .acad-island-navbar .island-inner {
    background: #000000 !important;
    border: 1px solid rgba(255, 255, 255, 0.16) !important;
    box-shadow: none !important;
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

.acad-island-navbar .island-right-group {
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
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
    color: #475569 !important;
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
    color: #0F172A !important;
    background: rgba(15, 23, 42, 0.05) !important;
}

.acad-island-navbar .island-link.active {
    color: #0F172A !important;
    background: rgba(15, 23, 42, 0.08) !important;
    border-color: rgba(15, 23, 42, 0.12) !important;
    box-shadow: none !important;
}

html[data-theme="dark"] .acad-island-navbar .island-link {
    color: #94A3B8 !important;
}

html[data-theme="dark"] .acad-island-navbar .island-link:hover {
    color: #FFFFFF !important;
    background: rgba(255, 255, 255, 0.08) !important;
}

html[data-theme="dark"] .acad-island-navbar .island-link.active {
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
    background: rgba(15, 23, 42, 0.06) !important;
    border: 1px solid rgba(15, 23, 42, 0.12) !important;
    border-radius: 9999px !important;
    padding: 3px !important;
}

html[data-theme="dark"] .island-lang-tab {
    background: rgba(255, 255, 255, 0.06) !important;
    border-color: rgba(255, 255, 255, 0.12) !important;
}

.lang-tab-btn {
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.72rem !important;
    font-weight: 700 !important;
    padding: 3px 9px !important;
    border-radius: 9999px !important;
    border: none !important;
    background: transparent !important;
    color: #64748B !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
}

.lang-tab-btn:hover {
    color: #0F172A !important;
    background: rgba(15, 23, 42, 0.05) !important;
}

.lang-tab-btn.active {
    background: #E06341 !important;
    color: #FFFFFF !important;
}

html[data-theme="dark"] .lang-tab-btn {
    color: #94A3B8 !important;
}

html[data-theme="dark"] .lang-tab-btn:hover {
    color: #FFFFFF !important;
    background: rgba(255, 255, 255, 0.10) !important;
}

html[data-theme="dark"] .lang-tab-btn.active {
    background: #E06341 !important;
    color: #FFFFFF !important;
}

.acad-island-navbar .island-theme-toggle {
    width: 34px !important;
    height: 34px !important;
    border-radius: 50% !important;
    background: rgba(15, 23, 42, 0.05) !important;
    border: 1px solid rgba(15, 23, 42, 0.14) !important;
    color: #0F172A !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
    font-size: 0.95rem !important;
    box-shadow: none !important;
}

html[data-theme="dark"] .acad-island-navbar .island-theme-toggle {
    background: rgba(255, 255, 255, 0.06) !important;
    border-color: rgba(255, 255, 255, 0.12) !important;
    color: #CBD5E1 !important;
}

.acad-island-navbar .island-theme-toggle .icon-sun {
    display: none !important;
}
.acad-island-navbar .island-theme-toggle .icon-moon {
    display: inline-block !important;
}
html[data-theme="dark"] .acad-island-navbar .island-theme-toggle .icon-sun {
    display: inline-block !important;
}
html[data-theme="dark"] .acad-island-navbar .island-theme-toggle .icon-moon {
    display: none !important;
}

.acad-island-navbar .island-mobile-toggle {
    display: none !important;
    width: 34px !important;
    height: 34px !important;
    border-radius: 50% !important;
    background: transparent !important;
    border: none !important;
    color: #0F172A !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    font-size: 1.1rem !important;
}

html[data-theme="dark"] .acad-island-navbar .island-mobile-toggle {
    color: #FFFFFF !important;
}

.acad-island-navbar .island-mobile-drawer {
    display: none !important;
    position: absolute !important;
    top: calc(100% + 12px) !important;
    left: 0 !important;
    right: 0 !important;
    background: #FFFFFF !important;
    border: 1px solid rgba(15, 23, 42, 0.12) !important;
    border-radius: 20px !important;
    padding: 12px !important;
    flex-direction: column !important;
    gap: 4px !important;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1) !important;
}

html[data-theme="dark"] .acad-island-navbar .island-mobile-drawer {
    background: #000000 !important;
    border-color: rgba(255, 255, 255, 0.16) !important;
}

.acad-island-navbar .island-mobile-drawer.open {
    display: flex !important;
}

.acad-island-navbar .island-mobile-drawer .island-drawer-link {
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.88rem !important;
    font-weight: 600 !important;
    color: #1E293B !important;
    padding: 10px 14px !important;
    border-radius: 12px !important;
    text-decoration: none !important;
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
}

html[data-theme="dark"] .acad-island-navbar .island-mobile-drawer .island-drawer-link {
    color: #CBD5E1 !important;
}

@media (max-width: 991px) {
    .acad-island-navbar .island-nav-menu { display: none !important; }
    .acad-island-navbar .island-mobile-toggle { display: flex !important; }
}

/* Page Layout Styles - Aligned with Navbar Edges */
.leadership-page-wrapper {
    background-color: #07090E;
    color: #E2E8F0;
    font-family: 'Plus Jakarta Sans', sans-serif;
    min-height: 100vh;
    padding-top: 110px;
    padding-bottom: 90px;
}

.leadership-page-wrapper .container {
    width: calc(100% - 40px) !important;
    max-width: 1140px !important;
    margin-left: auto !important;
    margin-right: auto !important;
    padding-left: 0 !important;
    padding-right: 0 !important;
}

@media (min-width: 1440px) {
    .leadership-page-wrapper .container {
        max-width: 1140px !important;
    }
}

html[data-theme="light"] .leadership-page-wrapper {
    background-color: #F8FAFC;
    color: #1E293B;
}

/* Hero Header */
.leadership-hero-banner {
    padding: 30px 0 40px;
    position: relative;
}

.leadership-breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.85rem;
    color: #94A3B8;
    margin-bottom: 18px;
}

.leadership-breadcrumb a {
    color: #94A3B8;
    text-decoration: none;
    transition: color 0.2s ease;
}

.leadership-breadcrumb a:hover {
    color: #E06341;
}

.leadership-badge-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 5px 14px;
    background: rgba(184, 80, 53, 0.12);
    border: 1px solid rgba(224, 99, 65, 0.3);
    border-radius: 9999px;
    color: #E06341;
    font-size: 0.82rem;
    font-weight: 700;
    margin-bottom: 16px;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.leadership-page-title {
    font-family: 'Outfit', sans-serif;
    font-size: clamp(2.2rem, 4vw, 3.2rem);
    font-weight: 800;
    color: #FFFFFF;
    line-height: 1.2;
    margin-bottom: 16px;
    letter-spacing: -0.02em;
}

html[data-theme="light"] .leadership-page-title {
    color: #0F172A;
}

.leadership-page-subtitle {
    font-size: 1.12rem;
    line-height: 1.7;
    color: #94A3B8;
    max-width: 820px;
}

html[data-theme="light"] .leadership-page-subtitle {
    color: #475569;
}

/* Core Content Container */
.leadership-content-card {
    background: rgba(13, 19, 33, 0.7);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 24px;
    padding: 40px;
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    box-shadow: 0 20px 45px rgba(0, 0, 0, 0.5);
    margin-bottom: 40px;
}

html[data-theme="light"] .leadership-content-card {
    background: #FFFFFF;
    border-color: rgba(15, 23, 42, 0.08);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
}

.leadership-media-banner {
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 24px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    background: #000;
}

.leadership-media-img {
    width: 100%;
    height: auto;
    display: block;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.leadership-media-banner:hover .leadership-media-img {
    transform: scale(1.02);
}

/* Guidance Box enhancement */
.guidance-box {
    background: rgba(18, 26, 43, 0.9);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 20px;
    padding: 30px;
}

html[data-theme="light"] .guidance-box {
    background: #FFFFFF;
    border-color: rgba(15, 23, 42, 0.1);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
}

.guidance-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.07);
    border-radius: 14px;
    padding: 16px 20px;
    text-decoration: none;
    transition: all 0.25s ease;
    cursor: pointer;
}

html[data-theme="light"] .guidance-item {
    background: #F8FAFC;
    border-color: #E2E8F0;
}

.guidance-item:hover {
    background: rgba(184, 80, 53, 0.15);
    border-color: rgba(224, 99, 65, 0.45);
    transform: translateX(5px);
}

html[data-theme="light"] .guidance-item:hover {
    background: #FFF5F2;
    border-color: #E06341;
}

.g-info .g-title {
    font-family: 'Outfit', sans-serif;
    font-size: 0.95rem;
    font-weight: 700;
    color: #FFFFFF;
    margin-bottom: 2px;
}

html[data-theme="light"] .g-info .g-title {
    color: #0F172A;
}

.g-info .g-sub {
    font-size: 0.78rem;
    color: #94A3B8;
}

.g-action-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.76rem;
    font-weight: 700;
    color: #E06341;
    background: rgba(224, 99, 65, 0.12);
    padding: 6px 12px;
    border-radius: 8px;
    flex-shrink: 0;
    margin-left: 12px;
}

/* Secondary Context Section */
.leadership-meta-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-top: 40px;
}

@media (max-width: 991px) {
    .leadership-meta-grid { grid-template-columns: 1fr; }
}

.meta-principle-card {
    background: rgba(18, 26, 43, 0.6);
    border: 1px solid rgba(255, 255, 255, 0.07);
    border-radius: 16px;
    padding: 24px;
    transition: all 0.3s ease;
}

html[data-theme="light"] .meta-principle-card {
    background: #FFFFFF;
    border-color: #E2E8F0;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
}

.meta-principle-card:hover {
    border-color: rgba(224, 99, 65, 0.4);
    transform: translateY(-3px);
}

.meta-principle-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    background: rgba(224, 99, 65, 0.15);
    color: #E06341;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    margin-bottom: 16px;
}

.meta-principle-card h5 {
    font-family: 'Outfit', sans-serif;
    font-size: 1.05rem;
    font-weight: 700;
    color: #FFFFFF;
    margin-bottom: 8px;
}

html[data-theme="light"] .meta-principle-card h5 {
    color: #0F172A;
}

.meta-principle-card p {
    font-size: 0.88rem;
    line-height: 1.6;
    color: #94A3B8;
    margin: 0;
}

html[data-theme="light"] .meta-principle-card p {
    color: #64748B;
}

/* Back Link Action */
.leadership-return-wrap {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 50px;
    padding-top: 30px;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
}

html[data-theme="light"] .leadership-return-wrap {
    border-top-color: #E2E8F0;
}

.btn-leadership-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 22px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 9999px;
    color: #CBD5E1;
    font-family: 'Outfit', sans-serif;
    font-size: 0.9rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
}

.btn-leadership-back:hover {
    background: rgba(255, 255, 255, 0.12);
    color: #FFFFFF;
    transform: translateX(-3px);
}

html[data-theme="light"] .btn-leadership-back {
    background: #F1F5F9;
    border-color: #CBD5E1;
    color: #334155;
}

html[data-theme="light"] .btn-leadership-back:hover {
    background: #E2E8F0;
    color: #0F172A;
}

.btn-leadership-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 24px;
    background: linear-gradient(135deg, #B85035 0%, #D86343 100%);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 9999px;
    color: #FFFFFF;
    font-family: 'Outfit', sans-serif;
    font-size: 0.9rem;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.25s ease;
}

.btn-leadership-primary:hover {
    box-shadow: 0 4px 18px rgba(184, 80, 53, 0.45);
    color: #FFFFFF;
    transform: translateY(-2px);
}

/* Modal for Document Details */
.doc-modal-backdrop {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(0, 0, 0, 0.8);
    backdrop-filter: blur(8px);
    z-index: 99999999;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.doc-modal-box {
    background: #0E1626;
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 20px;
    max-width: 650px;
    width: 100%;
    padding: 32px;
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.8);
    position: relative;
    color: #E2E8F0;
}

html[data-theme="light"] .doc-modal-box {
    background: #FFFFFF;
    color: #1E293B;
    border-color: #E2E8F0;
}

.doc-modal-close {
    position: absolute;
    top: 20px;
    right: 20px;
    background: rgba(255, 255, 255, 0.1);
    border: none;
    color: #94A3B8;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
}

.doc-modal-close:hover {
    background: rgba(255, 255, 255, 0.2);
    color: #FFFFFF;
}
</style>

<!-- ==========================================================================
     Dynamic Island Floating Navbar (Matching Gambar 1)
     ========================================================================== -->
<header class="acad-island-navbar" id="dynamicIsland">
    <div class="island-inner">
        <!-- Brand / Logo Image (Reference Image 1) -->
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="island-brand" title="Beranda Resmi ACAD-CSIRT Indonesia">
            <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/acadcsirt-navbar-logo.jpg?v=20260916" alt="ACAD-CSIRT Logo" class="island-brand-img" />
        </a>

        <!-- Right Group: 7 Navigation Links + Language Switcher + Theme Toggle -->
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
                <div class="island-lang-tab" id="acadLangTabLeadership" role="group" aria-label="Ganti Bahasa / Switch Language">
                    <button type="button" class="lang-tab-btn active" data-lang="id" onclick="window.__setAcadLanguage('id')" aria-label="Bahasa Indonesia">ID</button>
                    <button type="button" class="lang-tab-btn" data-lang="en" onclick="window.__setAcadLanguage('en')" aria-label="English">EN</button>
                </div>

                <!-- Theme Toggle Button -->
                <button type="button" class="island-theme-toggle" id="islandThemeToggleBtn" onclick="__toggleAcadTheme(event)" aria-label="Alihkan Mode Tema Gelap / Terang" title="Alihkan Mode Gelap / Terang">
                    <i class="fa-solid fa-sun icon-sun"></i>
                    <i class="fa-solid fa-moon icon-moon"></i>
                </button>

                <!-- Mobile Toggle -->
                <button type="button" class="island-mobile-toggle" id="leadershipMobileToggle" aria-label="Buka Menu" onclick="window.__toggleAcadMobileMenu && window.__toggleAcadMobileMenu(this, event)">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Drawer Navigation -->
    <div class="island-mobile-drawer" id="leadershipMobileDrawer">
        <a href="<?php echo esc_url( home_url( '/#about' ) ); ?>" class="island-drawer-link active">About</a>
        <a href="<?php echo esc_url( home_url( '/direktori-kampus/' ) ); ?>" class="island-drawer-link">Community</a>
        <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>" class="island-drawer-link">Services</a>
        <a href="<?php echo esc_url( home_url( '/#incident' ) ); ?>" class="island-drawer-link">Incident Response</a>
        <a href="<?php echo esc_url( home_url( '/#research' ) ); ?>" class="island-drawer-link">Research</a>
        <a href="<?php echo esc_url( home_url( '/#activities' ) ); ?>" class="island-drawer-link">Events</a>
        <a href="<?php echo esc_url( home_url( '/#news' ) ); ?>" class="island-drawer-link">News</a>
    </div>
</header>

<!-- ==========================================================================
     Main Leadership Page Content (Gambar 1)
     ========================================================================== -->
<main class="leadership-page-wrapper">
    <div class="container">
        <!-- Hero Banner & Breadcrumbs -->
        <section class="leadership-hero-banner">
            <nav class="leadership-breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" data-lang-key="breadcrumb_home">Beranda</a>
                <i class="fa-solid fa-chevron-right" style="font-size: 0.65rem;"></i>
                <a href="<?php echo esc_url( home_url( '/history/' ) ); ?>" data-lang-key="breadcrumb_history">Linimasa Sejarah</a>
                <i class="fa-solid fa-chevron-right" style="font-size: 0.65rem;"></i>
                <span style="color: #E06341;" data-lang-key="breadcrumb_leadership">Kepemimpinan & Dokumen Acuan</span>
            </nav>

            <span class="leadership-badge-pill">
                <i class="fa-solid fa-landmark"></i>
                <span data-lang-key="badge_munas">Amanat Munas II • Tata Kelola Nasional</span>
            </span>

            <h1 class="leadership-page-title" data-lang-key="leadership_page_title">
                Kepemimpinan & Dokumen Acuan Pertahanan Siber
            </h1>

            <p class="leadership-page-subtitle" data-lang-key="leadership_page_subtitle">
                Arah kebijakan strategis kepemimpinan ACAD-CSIRT Indonesia hasil konsolidasi Musyawarah Nasional II di UK Maranatha Bandung bersama pimpinan perguruan tinggi se-nusantara, didukung pedoman teknis dan kepatuhan standar BSSN.
            </p>
        </section>

        <!-- ==========================================================================
             Section 5: Suara Pimpinan & Dokumen Acuan (Leadership & Governance - Gambar 1)
             ========================================================================== -->
        <div class="leadership-content-card">
            <div class="row align-items-center g-5">
                <!-- Col 7: Gambar & Sambutan Pimpinan -->
                <div class="col-lg-7">
                    <h2 class="leadership-heading" data-lang-key="leadership_heading">
                        "Kedaulatan Riset Bangsa Berakar pada Integritas Keamanan Siber Kampus"
                    </h2>

                    <!-- Leadership Photo Banner -->
                    <div class="leadership-media-banner">
                        <img src="<?php echo esc_url( home_url( '/wp-content/uploads/acadcsirt/kegiatan-sambutan-pimpinan.png' ) ); ?>" alt="Sambutan dan Pengarahan Kepemimpinan ACAD-CSIRT" class="leadership-media-img">
                    </div>

                    <blockquote class="leadership-quote">
                        <p data-lang-key="leadership_quote">
                            Perguruan tinggi menyimpan karya intelektual, basis data sivitas akademika, dan riset-riset strategis masa depan bangsa. ACAD-CSIRT hadir bukan hanya sebagai pemadam kebakaran saat terjadi peretasan, melainkan sebagai wadah gotong royong nasional agar setiap kampus memiliki kapasitas pertahanan siber yang mandiri, tanggap, dan terstandarisasi.
                        </p>
                        <footer>
                            <strong>Prof. Richardus Eko Indrajit</strong>
                            <span data-lang-key="leadership_role">Ketua Umum ACAD-CSIRT Indonesia • Guru Besar Ilmu Komputer</span>
                        </footer>
                    </blockquote>
                </div>

                <!-- Col 5: Downloadable Guidance Documents (Dokumen Acuan & Standar Resmi) -->
                <div class="col-lg-5">
                    <div class="guidance-box">
                        <div class="guidance-header">
                            <i class="fa-solid fa-file-shield"></i>
                            <h4 data-lang-key="guidance_header">Dokumen Acuan & Standar Resmi</h4>
                        </div>
                        <p class="guidance-desc" data-lang-key="guidance_desc">
                            Pedoman teknis pembentukan CSIRT, format pelaporan insiden, dan regulasi pemerintah yang dapat diunduh gratis oleh pengelola IT kampus.
                        </p>

                        <div class="guidance-list">
                            <!-- Document 1: RFC 2350 -->
                            <div class="guidance-item" onclick="openDocModal('rfc2350')">
                                <div class="g-info">
                                    <span class="g-title" data-lang-key="guidance_item_1_title">Template Dokumen RFC 2350 Kampus</span>
                                    <span class="g-sub" data-lang-key="guidance_item_1_sub">Standar Deskripsi CSIRT Institusi</span>
                                </div>
                                <span class="g-action-badge"><i class="fa-solid fa-eye"></i> <span data-lang-key="btn_view">Buka</span></span>
                            </div>

                            <!-- Document 2: BSSN Reg 10/2020 -->
                            <div class="guidance-item" onclick="openDocModal('bssn10')">
                                <div class="g-info">
                                    <span class="g-title" data-lang-key="guidance_item_2_title">Peraturan BSSN No. 10/2020 (TTIS)</span>
                                    <span class="g-sub" data-lang-key="guidance_item_2_sub">Regulasi Registrasi & Standar CSIRT</span>
                                </div>
                                <span class="g-action-badge"><i class="fa-solid fa-eye"></i> <span data-lang-key="btn_view">Buka</span></span>
                            </div>

                            <!-- Document 3: Incident Report Intake Form -->
                            <a href="<?php echo esc_url( home_url( '/lapor-insiden/' ) ); ?>" class="guidance-item">
                                <div class="g-info">
                                    <span class="g-title" data-lang-key="guidance_item_3_title">Format Formulir Laporan Insiden</span>
                                    <span class="g-sub" data-lang-key="guidance_item_3_sub">Standard Incident Intake Template</span>
                                </div>
                                <span class="g-action-badge"><i class="fa-solid fa-arrow-right"></i> <span data-lang-key="btn_report">Lapor</span></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3 Core Principles of Academic Cyber Governance -->
        <section class="leadership-principles-section mt-5">
            <div class="row mb-4">
                <div class="col-12">
                    <h3 style="font-family: 'Outfit', sans-serif; font-weight: 700; font-size: 1.5rem;" data-lang-key="principles_title">
                        Prinsip Tata Kelola & Transformasi Operasional ACAD-CSIRT
                    </h3>
                    <p style="color: #94A3B8; font-size: 0.95rem;" data-lang-key="principles_subtitle">
                        Merujuk pada ketetapan Munas II di Universitas Kristen Maranatha Bandung dan amanat regulasi siber nasional Republik Indonesia.
                    </p>
                </div>
            </div>

            <div class="leadership-meta-grid">
                <div class="meta-principle-card">
                    <div class="meta-principle-icon">
                        <i class="fa-solid fa-people-group"></i>
                    </div>
                    <h5 data-lang-key="principle_1_title">Solidaritas Antar-Perguruan Tinggi</h5>
                    <p data-lang-key="principle_1_desc">
                        Kampus dengan kematangan siber membimbing dan mendampingi universitas yang baru merintis pembentukan CSIRT, menciptakan ekosistem gotong royong tanpa hambatan birokrasi.
                    </p>
                </div>

                <div class="meta-principle-card">
                    <div class="meta-principle-icon">
                        <i class="fa-solid fa-scale-balanced"></i>
                    </div>
                    <h5 data-lang-key="principle_2_title">Kepatuhan Regulasi & Standarisasi BSSN</h5>
                    <p data-lang-key="principle_2_desc">
                        Akselerasi kepemilikan Surat Tanda Registrasi (STR) BSSN sesuai Peraturan BSSN No. 10/2020 serta kepatuhan UU No. 27/2022 tentang Pelindungan Data Pribadi (UU PDP).
                    </p>
                </div>

                <div class="meta-principle-card">
                    <div class="meta-principle-icon">
                        <i class="fa-solid fa-shield-cat"></i>
                    </div>
                    <h5 data-lang-key="principle_3_title">Perlindungan Kedaulatan Riset Kampus</h5>
                    <p data-lang-key="principle_3_desc">
                        Menjaga integritas server repositori ilmiah, paten akademik, dan basis data sivitas dari bahaya ransomware, kebocoran data, dan serangan siber terdistribusi.
                    </p>
                </div>
            </div>
        </section>

        <!-- Navigation Return Footer -->
        <div class="leadership-return-wrap">
            <a href="<?php echo esc_url( home_url( '/history/' ) ); ?>" class="btn-leadership-back">
                <i class="fa-solid fa-arrow-left"></i>
                <span data-lang-key="btn_back_history">Kembali ke Linimasa Sejarah</span>
            </a>
            <div class="d-flex align-items-center gap-3">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-leadership-back">
                    <i class="fa-solid fa-house"></i>
                    <span data-lang-key="btn_back_home">Halaman Utama</span>
                </a>
                <a href="<?php echo esc_url( home_url( '/lapor-insiden/' ) ); ?>" class="btn-leadership-primary">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span data-lang-key="btn_report_incident_cta">Lapor Insiden Kampus</span>
                </a>
            </div>
        </div>
    </div>
</main>

<!-- Document Details Modal 1: RFC 2350 -->
<div class="doc-modal-backdrop" id="modalRfc2350">
    <div class="doc-modal-box">
        <button type="button" class="doc-modal-close" onclick="closeDocModal('rfc2350')"><i class="fa-solid fa-xmark"></i></button>
        <div class="d-flex align-items-center gap-3 mb-3">
            <div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(184,80,53,0.15); color: #E06341; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                <i class="fa-solid fa-file-contract"></i>
            </div>
            <div>
                <h4 style="margin: 0; font-family: 'Outfit', sans-serif; font-weight: 700;">Template Dokumen RFC 2350</h4>
                <span style="font-size: 0.8rem; color: #94A3B8;">Standar Deskripsi Profil & Konstituensi CSIRT Perguruan Tinggi</span>
            </div>
        </div>
        <p style="font-size: 0.9rem; line-height: 1.6; color: #CBD5E1;">
            Dokumen RFC 2350 merupakan acuan standar internasional IETF yang wajib dimiliki oleh setiap Tim Tanggap Insiden Siber (CSIRT) kampus untuk menjelaskan identitas organisasi, ruang lingkup kewenangan (konstituensi), kebijakan penanganan insiden, serta kunci publik kriptografi (PGP Key) untuk komunikasi aman.
        </p>
        <ul style="font-size: 0.86rem; color: #94A3B8; padding-left: 20px; margin-bottom: 24px; line-height: 1.6;">
            <li><strong>Bagian 1:</strong> Informasi Dokumen & Verifikasi Kriptografi PGP</li>
            <li><strong>Bagian 2:</strong> Informasi Kontak, Jam Operasional & Eskalasi Insiden</li>
            <li><strong>Bagian 3:</strong> Mandat, Konstituensi & Kebijakan Afiliasi Universitas</li>
            <li><strong>Bagian 4:</strong> Kebijakan Kerahasiaan Data (TLP - Traffic Light Protocol)</li>
        </ul>
        <div class="d-flex justify-content-end gap-2">
            <button type="button" class="btn-leadership-back" onclick="closeDocModal('rfc2350')">Tutup</button>
            <a href="https://datatracker.ietf.org/doc/rfc2350/" target="_blank" rel="noopener noreferrer" class="btn-leadership-primary">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka Spesifikasi IETF
            </a>
        </div>
    </div>
</div>

<!-- Document Details Modal 2: Peraturan BSSN No. 10/2020 -->
<div class="doc-modal-backdrop" id="modalBssn10">
    <div class="doc-modal-box">
        <button type="button" class="doc-modal-close" onclick="closeDocModal('bssn10')"><i class="fa-solid fa-xmark"></i></button>
        <div class="d-flex align-items-center gap-3 mb-3">
            <div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(184,80,53,0.15); color: #E06341; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                <i class="fa-solid fa-gavel"></i>
            </div>
            <div>
                <h4 style="margin: 0; font-family: 'Outfit', sans-serif; font-weight: 700;">Peraturan BSSN No. 10 Tahun 2020</h4>
                <span style="font-size: 0.8rem; color: #94A3B8;">Regulasi Registrasi & Pembinaan Tim Tanggap Insiden Siber (TTIS)</span>
            </div>
        </div>
        <p style="font-size: 0.9rem; line-height: 1.6; color: #CBD5E1;">
            Peraturan Badan Siber dan Sandi Negara (BSSN) Nomor 10 Tahun 2020 mengatur tata cara pembentukan, pendaftaran, dan pembinaan Tim Tanggap Insiden Siber di sektor pemerintah, infrastruktur informasi vital, dan sektor pendidikan tinggi.
        </p>
        <ul style="font-size: 0.86rem; color: #94A3B8; padding-left: 20px; margin-bottom: 24px; line-height: 1.6;">
            <li><strong>Syarat Registrasi:</strong> Memiliki SK Rektor/Pimpinan, SDM Analis bersertifikasi, dan dokumen RFC 2350.</li>
            <li><strong>Surat Tanda Registrasi (STR):</strong> Pengakuan resmi kesiapsiagaan operasional dari Direktur BSSN.</li>
            <li><strong>Koordinasi Sektoral:</strong> Kolaborasi berkala dengan National CSIRT (Gov-CSIRT/BSSN) dan ACAD-CSIRT.</li>
        </ul>
        <div class="d-flex justify-content-end gap-2">
            <button type="button" class="btn-leadership-back" onclick="closeDocModal('bssn10')">Tutup</button>
            <a href="https://jdih.bssn.go.id/dokumen/peraturan-badan-siber-dan-sandi-negara-nomor-10-tahun-2020" target="_blank" rel="noopener noreferrer" class="btn-leadership-primary">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> Unduh di JDIH BSSN
            </a>
        </div>
    </div>
</div>

<script>
function openDocModal(type) {
    if (type === 'rfc2350') {
        var m = document.getElementById('modalRfc2350');
        if (m) m.style.display = 'flex';
    } else if (type === 'bssn10') {
        var m = document.getElementById('modalBssn10');
        if (m) m.style.display = 'flex';
    }
}

function closeDocModal(type) {
    if (type === 'rfc2350') {
        var m = document.getElementById('modalRfc2350');
        if (m) m.style.display = 'none';
    } else if (type === 'bssn10') {
        var m = document.getElementById('modalBssn10');
        if (m) m.style.display = 'none';
    }
}

// Close on backdrop click
document.addEventListener('click', function(e) {
    if (e.target && e.target.classList.contains('doc-modal-backdrop')) {
        e.target.style.display = 'none';
    }
});
</script>

<?php
// Suppress legacy Elementor footers and render ACAD-CSIRT custom footer
add_filter( 'enable_hfe_render_footer', '__return_false', 999 );
add_filter( 'hfe_footer_enabled', '__return_false', 999 );
get_footer();
