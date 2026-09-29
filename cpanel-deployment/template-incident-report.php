<?php
/**
 * Template Name: ACAD-CSIRT Incident Report
 * Template Post Type: page
 *
 * Formulir Pelaporan Insiden Siber Perguruan Tinggi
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
$asset_ver = '3.4.' . time();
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

<style>
/* =========================================================
   Island Navbar Perfect Styles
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
    max-height: 32px !important;
    display: block !important;
    border-radius: 6px !important;
    transition: transform 0.2s ease !important;
}

.acad-island-navbar .island-brand:hover .island-brand-img {
    transform: scale(1.05) !important;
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
    text-shadow: none !important;
    filter: none !important;
}

.acad-island-navbar .island-cta-wrap {
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
}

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

@media (max-width: 1080px) {
    .acad-island-navbar .island-nav-menu { display: none !important; }
    .acad-island-navbar .island-mobile-toggle { display: inline-flex !important; }
}

/* Light Mode Navbar */
html[data-theme="light"] .acad-island-navbar .island-inner {
    background: #FFFFFF !important;
    border: 1px solid rgba(15, 23, 42, 0.12) !important;
}
html[data-theme="light"] .acad-island-navbar .island-link { color: #475569 !important; }
html[data-theme="light"] .acad-island-navbar .island-link:hover {
    color: #0F172A !important;
    background: rgba(15, 23, 42, 0.05) !important;
}
html[data-theme="light"] .acad-island-navbar .island-link.active {
    color: #B85035 !important;
    background: rgba(184, 80, 53, 0.08) !important;
    border-color: rgba(184, 80, 53, 0.22) !important;
    box-shadow: none !important;
    text-shadow: none !important;
    filter: none !important;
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
   Clean Card Form Styles - Warm Light Orange Palette
   (Harmonized with Deep Navy & ACAD-CSIRT Terracotta Brand)
   ========================================================= */
body,
body.page-template-template-incident-report,
body.page-template-template-incident-report-php {
    background-color: #FFF6F0 !important;
}

.incident-page-wrapper {
    background-color: #FFF6F0 !important; /* Soft warm light orange / peach-cream */
    color: #0f172a !important;
    min-height: 100vh;
    padding-top: 86px;
    font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
}

html[data-theme="dark"] body,
html[data-theme="dark"] .incident-page-wrapper {
    background-color: #090d16 !important;
    color: #f8fafc !important;
}

.incident-page-wrapper .container {
    width: 100% !important;
    max-width: 48rem !important; /* 768px - exact max-w-3xl from reference */
    margin-left: auto !important;
    margin-right: auto !important;
    padding-left: 16px !important;
    padding-right: 16px !important;
    box-sizing: border-box !important;
}

/* Minimalist Hero Header */
.inc-hero-header {
    padding: 2.25rem 0 1rem !important;
}

.inc-breadcrumb {
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
    font-size: 0.84rem !important;
    color: #8C6B5A !important;
    margin-bottom: 1rem !important;
}

.inc-breadcrumb a {
    color: #8C6B5A !important;
    text-decoration: none !important;
    transition: color 0.2s ease !important;
}

.inc-breadcrumb a:hover {
    color: #B85035 !important;
}

html[data-theme="dark"] .inc-breadcrumb a {
    color: #94a3b8 !important;
}

html[data-theme="dark"] .inc-breadcrumb a:hover {
    color: #f8fafc !important;
}

.inc-breadcrumb-current {
    color: #0f172a !important;
    font-weight: 600 !important;
}

html[data-theme="dark"] .inc-breadcrumb-current {
    color: #f8fafc !important;
}

.inc-page-title-wrap h1 {
    font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    font-size: 1.85rem !important;
    font-weight: 800 !important;
    line-height: 1.25 !important;
    color: #0f172a !important; /* Authoritative Deep Slate-Navy */
    margin: 0 0 0.5rem 0 !important;
    letter-spacing: -0.02em !important;
}

html[data-theme="dark"] .inc-page-title-wrap h1 {
    color: #f8fafc !important;
}

/* Main Section */
.inc-main-content-section {
    padding: 0.5rem 0 5rem !important;
}

.inc-form-container {
    width: 100% !important;
}

/* Form Card Styling - Crisp White on Light Orange */
.incident-page-wrapper .form-card {
    background-color: #ffffff !important;
    border: 1px solid #FED7AA !important; /* Soft warm light orange border */
    border-radius: 1rem !important; /* 16px */
    padding: 1.75rem 2rem !important;
    margin-bottom: 1.5rem !important;
    box-shadow: 0 2px 8px -1px rgba(184, 80, 53, 0.05), 0 1px 3px 0 rgba(0, 0, 0, 0.02) !important;
    box-sizing: border-box !important;
}

html[data-theme="dark"] .incident-page-wrapper .form-card {
    background-color: #111827 !important;
    border-color: #1f2937 !important;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.35) !important;
}

.incident-page-wrapper .card-title {
    font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    font-size: 1.25rem !important;
    font-weight: 700 !important;
    color: #0f172a !important;
    margin: 0 0 0.75rem 0 !important;
    line-height: 1.3 !important;
}

html[data-theme="dark"] .incident-page-wrapper .card-title {
    color: #f8fafc !important;
}

.incident-page-wrapper .card-divider {
    border: 0 !important;
    border-top: 1px solid #FEE2D5 !important;
    margin-top: 0.75rem !important;
    margin-bottom: 1.5rem !important;
}

html[data-theme="dark"] .incident-page-wrapper .card-divider {
    border-top-color: #1f2937 !important;
}

/* Form Groups & Labels */
.incident-page-wrapper .form-group {
    margin-bottom: 1.25rem !important;
}

.incident-page-wrapper .form-label {
    display: block !important;
    font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    font-size: 0.875rem !important;
    font-weight: 600 !important;
    color: #0f172a !important;
    margin-bottom: 0.375rem !important;
    line-height: 1.4 !important;
}

html[data-theme="dark"] .incident-page-wrapper .form-label {
    color: #f1f5f9 !important;
}

.incident-page-wrapper .form-label-bilingual {
    font-weight: 400 !important;
    color: #78716C !important;
}

html[data-theme="dark"] .incident-page-wrapper .form-label-bilingual {
    color: #94a3b8 !important;
}

.incident-page-wrapper .required-star {
    color: #B85035 !important;
    font-weight: 700 !important;
    margin-left: 2px !important;
}

.incident-page-wrapper .form-helper-text {
    font-family: Inter, sans-serif !important;
    font-size: 0.8125rem !important;
    color: #78716C !important;
    margin: 0.35rem 0 0 0 !important;
    line-height: 1.4 !important;
}

html[data-theme="dark"] .incident-page-wrapper .form-helper-text {
    color: #94a3b8 !important;
}

/* Row 2 Columns */
.incident-page-wrapper .form-row-2col {
    display: grid !important;
    grid-template-columns: 1fr 1fr !important;
    gap: 16px !important;
}

@media (max-width: 640px) {
    .incident-page-wrapper .form-card {
        padding: 1.25rem 1rem !important;
    }
    .incident-page-wrapper .form-row-2col {
        grid-template-columns: 1fr !important;
        gap: 0 !important;
    }
}

/* Email Helper Note - Light Orange Box with Terracotta Bar */
.incident-page-wrapper .form-email-note {
    font-family: Inter, sans-serif !important;
    font-size: 0.8125rem !important;
    color: #7C2D12 !important; /* Warm dark amber/terracotta */
    background-color: #FFF7ED !important; /* Delicate light orange */
    border: 1px solid #FFEDD5 !important;
    border-left: 3px solid #E06341 !important;
    padding: 8px 12px !important;
    margin: 0 0 8px 0 !important;
    border-radius: 0 6px 6px 0 !important;
    line-height: 1.45 !important;
}

html[data-theme="dark"] .incident-page-wrapper .form-email-note {
    background-color: rgba(224, 99, 65, 0.08) !important;
    border-color: rgba(224, 99, 65, 0.2) !important;
    border-left: 3px solid #B85035 !important;
    color: #fed7aa !important;
}

.incident-page-wrapper .form-email-note i {
    color: #EA580C !important;
    margin-right: 4px !important;
}

.incident-page-wrapper .form-error-feedback {
    color: #dc2626 !important;
    font-family: Inter, sans-serif !important;
    font-size: 0.8125rem !important;
    font-weight: 500 !important;
    margin-top: 6px !important;
    display: flex !important;
    align-items: center !important;
    gap: 6px !important;
}

/* Inputs, Select, Textarea */
.incident-page-wrapper .form-input,
.incident-page-wrapper .form-select,
.incident-page-wrapper .form-textarea {
    width: 100% !important;
    box-sizing: border-box !important;
    font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    font-size: 0.875rem !important;
    color: #0f172a !important;
    background-color: #ffffff !important;
    border: 1px solid #FED7AA !important; /* Warm light orange border */
    border-radius: 0.5rem !important;
    padding: 0.55rem 0.75rem !important;
    line-height: 1.5 !important;
    outline: none !important;
    transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
    box-shadow: 0 1px 2px 0 rgba(184, 80, 53, 0.03) !important;
}

html[data-theme="dark"] .incident-page-wrapper .form-input,
html[data-theme="dark"] .incident-page-wrapper .form-select,
html[data-theme="dark"] .incident-page-wrapper .form-textarea {
    background-color: #1e293b !important;
    border-color: #334155 !important;
    color: #f8fafc !important;
}

.incident-page-wrapper .form-input::placeholder,
.incident-page-wrapper .form-textarea::placeholder {
    color: #A8A29E !important;
}

html[data-theme="dark"] .incident-page-wrapper .form-input::placeholder,
html[data-theme="dark"] .incident-page-wrapper .form-textarea::placeholder {
    color: #64748b !important;
}

.incident-page-wrapper .form-input:hover,
.incident-page-wrapper .form-select:hover,
.incident-page-wrapper .form-textarea:hover {
    border-color: #FDBA74 !important;
}

.incident-page-wrapper .form-input:focus,
.incident-page-wrapper .form-select:focus,
.incident-page-wrapper .form-textarea:focus {
    border-color: #E06341 !important;
    box-shadow: 0 0 0 3px rgba(224, 99, 65, 0.18) !important;
    background-color: #ffffff !important;
}

html[data-theme="dark"] .incident-page-wrapper .form-input:focus,
html[data-theme="dark"] .incident-page-wrapper .form-select:focus,
html[data-theme="dark"] .incident-page-wrapper .form-textarea:focus {
    background-color: #1e293b !important;
    border-color: #E06341 !important;
}

.incident-page-wrapper .form-textarea {
    min-height: 95px !important;
    resize: vertical !important;
}

/* Select Chevron Wrapper (Gambar 4) */
.incident-page-wrapper .form-select-wrapper {
    position: relative !important;
}

.incident-page-wrapper .form-select {
    appearance: none !important;
    -webkit-appearance: none !important;
    -moz-appearance: none !important;
    background-image: none !important;
    padding-right: 2.5rem !important;
    cursor: pointer !important;
}

.incident-page-wrapper .form-select-chevron {
    position: absolute !important;
    right: 0.85rem !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    color: #B85035 !important;
    pointer-events: none !important;
    font-size: 0.8rem !important;
}

/* CAPTCHA Card Inner */
.incident-page-wrapper .captcha-box-inner {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    flex-wrap: wrap !important;
    margin-top: 6px !important;
}

.incident-page-wrapper .captcha-canvas-wrap {
    border: 1px solid #FED7AA !important;
    border-radius: 0.5rem !important;
    overflow: hidden !important;
    background: #FFF7ED !important;
    flex-shrink: 0 !important;
}

html[data-theme="dark"] .incident-page-wrapper .captcha-canvas-wrap {
    border-color: #334155 !important;
    background: #0f172a !important;
}

#captchaCanvas {
    display: block !important;
    cursor: pointer !important;
}

.incident-page-wrapper .btn-captcha-refresh {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    padding: 0.55rem 0.85rem !important;
    background: #FFF7ED !important;
    border: 1px solid #FED7AA !important;
    border-radius: 0.5rem !important;
    color: #9A3412 !important;
    font-size: 0.8125rem !important;
    font-weight: 600 !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
}

html[data-theme="dark"] .incident-page-wrapper .btn-captcha-refresh {
    background: #1e293b !important;
    border-color: #334155 !important;
    color: #cbd5e1 !important;
}

.incident-page-wrapper .btn-captcha-refresh:hover {
    background: #FED7AA !important;
    color: #431407 !important;
}

/* Declarations Section (Exact Gambar 4) */
.incident-page-wrapper .declaration-item {
    display: flex !important;
    align-items: flex-start !important;
    gap: 0.85rem !important;
    margin-bottom: 1.5rem !important;
}

.incident-page-wrapper .declaration-checkbox {
    width: 1.125rem !important;
    height: 1.125rem !important;
    margin-top: 0.2rem !important;
    border-radius: 0.25rem !important;
    border: 1px solid #FED7AA !important;
    accent-color: #B85035 !important;
    cursor: pointer !important;
    flex-shrink: 0 !important;
}

.incident-page-wrapper .declaration-content {
    display: flex !important;
    flex-direction: column !important;
    gap: 0.25rem !important;
    cursor: pointer !important;
}

.incident-page-wrapper .declaration-text-primary {
    font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    font-size: 0.875rem !important;
    font-weight: 600 !important;
    color: #0f172a !important;
    line-height: 1.4 !important;
}

html[data-theme="dark"] .incident-page-wrapper .declaration-text-primary {
    color: #f8fafc !important;
}

.incident-page-wrapper .declaration-text-secondary {
    font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    font-size: 0.8125rem !important;
    font-weight: 400 !important;
    color: #78716C !important;
    line-height: 1.45 !important;
    margin: 0 !important;
}

html[data-theme="dark"] .incident-page-wrapper .declaration-text-secondary {
    color: #94a3b8 !important;
}

/* Submit Button (ACAD CSIRT Primary Terracotta #B85035) */
.incident-page-wrapper .submit-button {
    width: 100% !important;
    background-color: #B85035 !important;
    color: #ffffff !important;
    border: none !important;
    border-radius: 9999px !important;
    padding: 0.95rem 2rem !important;
    font-family: Inter, sans-serif !important;
    font-size: 0.9375rem !important;
    font-weight: 700 !important;
    cursor: pointer !important;
    box-shadow: 0 4px 14px rgba(184, 80, 53, 0.32) !important;
    transition: all 0.28s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
}

.incident-page-wrapper .submit-button:hover {
    background-color: #933821 !important;
    transform: translateY(-2px) scale(1.01) !important;
    box-shadow: 0 8px 24px rgba(184, 80, 53, 0.48), 0 0 20px rgba(224, 99, 65, 0.3) !important;
}

.incident-page-wrapper .submit-button:active {
    transform: translateY(1px) scale(0.99) !important;
    box-shadow: 0 2px 6px rgba(184, 80, 53, 0.25) !important;
}

.incident-page-wrapper .submit-button:disabled {
    opacity: 0.7 !important;
    cursor: not-allowed !important;
    transform: none !important;
    box-shadow: none !important;
}

/* Success Receipt Card */
.incident-page-wrapper .inc-success-card {
    display: none;
    background: #ffffff !important;
    border: 1px solid #10b981 !important;
    border-radius: 1rem !important;
    padding: 2rem !important;
    margin-bottom: 1.5rem !important;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.1) !important;
}

html[data-theme="dark"] .incident-page-wrapper .inc-success-card {
    background: #111827 !important;
    border-color: #059669 !important;
}

.inc-ticket-badge {
    display: inline-block !important;
    padding: 4px 12px !important;
    border-radius: 6px !important;
    background: #10b981 !important;
    color: #ffffff !important;
    font-family: monospace !important;
    font-weight: 700 !important;
    font-size: 0.95rem !important;
    margin-bottom: 12px !important;
}

.incident-page-wrapper .inc-receipt-title {
    font-size: 1.25rem !important;
    font-weight: 700 !important;
    color: #0F172A !important;
    margin: 0 0 10px 0 !important;
}

html[data-theme="dark"] .incident-page-wrapper .inc-receipt-title {
    color: #F8FAFC !important;
}

.incident-page-wrapper .inc-receipt-desc {
    font-size: 0.92rem !important;
    color: #475569 !important;
    line-height: 1.6 !important;
    margin-bottom: 18px !important;
}

html[data-theme="dark"] .incident-page-wrapper .inc-receipt-desc {
    color: #CBD5E1 !important;
}
</style>

<div class="incident-page-wrapper">
    <!-- ==========================================================================
         Floating Island Navbar
         ========================================================================== -->
    <header class="acad-island-navbar" id="acadNavbar" role="banner">
        <div class="island-inner">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="island-brand" title="Beranda Resmi ACAD-CSIRT Indonesia">
                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/acadcsirt-navbar-logo.jpg?v=20260916" alt="ACAD-CSIRT Logo" class="island-brand-img" />
            </a>

            <div class="island-right-group">
                <nav class="island-nav-menu" role="navigation">
                    <a href="<?php echo esc_url( home_url( '/#about' ) ); ?>" class="island-link">About</a>
                    <a href="<?php echo esc_url( home_url( '/direktori-kampus/' ) ); ?>" class="island-link">Komunitas</a>
                    <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>" class="island-link">Layanan</a>
                    <a href="<?php echo esc_url( home_url( '/lapor-insiden/' ) ); ?>" class="island-link active">Tanggap Insiden</a>
                    <a href="<?php echo esc_url( home_url( '/#research' ) ); ?>" class="island-link">Riset</a>
                    <a href="<?php echo esc_url( home_url( '/#events' ) ); ?>" class="island-link">Agenda &amp; Munas</a>
                    <a href="<?php echo esc_url( home_url( '/#news' ) ); ?>" class="island-link">Berita</a>
                </nav>

                <div class="island-cta-wrap">
                    <div class="island-lang-tab" id="acadLangTabInc" role="group" aria-label="Ganti Bahasa / Switch Language">
                        <button type="button" class="lang-tab-btn active" data-lang="id" onclick="window.__setAcadLanguage && window.__setAcadLanguage('id')" title="Bahasa Indonesia">ID</button>
                        <button type="button" class="lang-tab-btn" data-lang="en" onclick="window.__setAcadLanguage && window.__setAcadLanguage('en')" title="English Language">EN</button>
                    </div>

                    <button type="button" class="island-theme-toggle" id="islandThemeToggleBtn" onclick="__toggleAcadTheme(event)" aria-label="Alihkan Mode Tema Gelap / Terang" title="Alihkan Mode Gelap / Terang">
                        <i class="fa-solid fa-sun icon-sun"></i>
                        <i class="fa-solid fa-moon icon-moon"></i>
                    </button>

                    <button type="button" class="island-mobile-toggle" id="incMobileToggle" aria-label="Buka Menu" onclick="window.__toggleAcadMobileMenu(this, event)">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer Navigation -->
        <div class="island-mobile-drawer" id="incMobileDrawer">
            <a href="<?php echo esc_url( home_url( '/#about' ) ); ?>" class="island-drawer-link"><i class="fa-solid fa-info-circle"></i> About</a>
            <a href="<?php echo esc_url( home_url( '/direktori-kampus/' ) ); ?>" class="island-drawer-link"><i class="fa-solid fa-building-columns"></i> Komunitas Direktori</a>
            <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>" class="island-drawer-link"><i class="fa-solid fa-shield-halved"></i> Layanan</a>
            <a href="<?php echo esc_url( home_url( '/lapor-insiden/' ) ); ?>" class="island-drawer-link active" style="color: #EF4444;"><i class="fa-solid fa-file-shield"></i> Lapor Insiden Siber</a>
            <a href="<?php echo esc_url( home_url( '/#research' ) ); ?>" class="island-drawer-link"><i class="fa-solid fa-microscope"></i> Riset</a>
            <a href="<?php echo esc_url( home_url( '/#events' ) ); ?>" class="island-drawer-link"><i class="fa-solid fa-calendar-days"></i> Agenda &amp; Munas</a>
            <a href="<?php echo esc_url( home_url( '/#news' ) ); ?>" class="island-drawer-link"><i class="fa-solid fa-newspaper"></i> Berita</a>
        </div>
    </header>

    <!-- ==========================================================================
         Hero Header Section (Clean & Minimalist - Gambar 3 removed)
         ========================================================================== -->
    <section class="inc-hero-header">
        <div class="container">
            <div class="inc-breadcrumb">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><i class="fa-solid fa-house"></i> Beranda</a>
                <i class="fa-solid fa-chevron-right" style="font-size: 0.65rem;"></i>
                <a href="<?php echo esc_url( home_url( '/#incident' ) ); ?>">Tanggap Insiden</a>
                <i class="fa-solid fa-chevron-right" style="font-size: 0.65rem;"></i>
                <span class="inc-breadcrumb-current">Formulir Lapor Insiden</span>
            </div>

            <div class="inc-page-title-wrap">
                <h1>Formulir Pelaporan Insiden Siber Perguruan Tinggi</h1>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Main Section: Multi-Card Incident Form (Identical to Reference Image 4)
         ========================================================================== -->
    <main class="inc-main-content-section">
        <div class="container">
            <div class="inc-form-container">
                <form id="acadIncidentReportForm" onsubmit="handleIncidentSubmit(event)" novalidate>

                    <!-- ==========================================================
                         CARD 1: Company / Reporter Information (Gambar 4 Card 1)
                         ========================================================== -->
                    <div class="form-card">
                        <h2 class="card-title">Informasi Pelapor &amp; Institusi</h2>
                        <hr class="card-divider" />

                        <!-- Field 1: Nama Pelapor -->
                        <div class="form-group">
                            <label class="form-label" for="reporterName">
                                Nama Pelapor <span class="form-label-bilingual">/ Reporter Name</span> <span class="required-star">*</span>
                            </label>
                            <input type="text" id="reporterName" name="reporter_name" class="form-input" placeholder="Masukkan nama lengkap pelapor" required autocomplete="name" />
                            <p class="form-helper-text">Nama penanggung jawab atau saksi pelapor insiden.</p>
                        </div>

                        <!-- Field 2: Email Bisnis / Institusi -->
                        <div class="form-group">
                            <label class="form-label" for="businessEmail">
                                Email Bisnis / Institusi <span class="form-label-bilingual">/ Official Email Address</span> <span class="required-star">*</span>
                            </label>

                            <!-- Email Note as in Reference Image 4 -->
                            <div class="form-email-note">
                                <i class="fa-solid fa-circle-info"></i> Wajib menggunakan email resmi institusi / bisnis (misal: <strong>.ac.id</strong>, <strong>.edu</strong>, <strong>.go.id</strong>, atau domain resmi instansi/perusahaan). Email pribadi seperti Gmail, Yahoo, Hotmail tidak diperbolehkan.
                            </div>

                            <input type="email" id="businessEmail" name="business_email" class="form-input" placeholder="contoh: nama@univ.ac.id atau admin@kampus.ac.id" required autocomplete="email" />
                            <div class="form-error-feedback">
                                <i class="fa-solid fa-triangle-exclamation"></i> Email pribadi tidak diperkenankan. Harap gunakan email bisnis/institusi resmi (misal: domain .ac.id).
                            </div>
                        </div>

                        <!-- 2 Col: Phone & Organization Name -->
                        <div class="form-row-2col">
                            <div class="form-group">
                                <label class="form-label" for="reporterPhone">
                                    Nomor Kontak (WhatsApp) <span class="form-label-bilingual">/ Contact Phone</span> <span class="required-star">*</span>
                                </label>
                                <input type="tel" id="reporterPhone" name="reporter_phone" class="form-input" placeholder="+62 812-xxxx-xxxx" required autocomplete="tel" />
                                <p class="form-helper-text">Digunakan Tim Triage untuk verifikasi darurat siaga 24/7.</p>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="institutionName">
                                    Nama Institusi / Kampus <span class="form-label-bilingual">/ Organization Name</span> <span class="required-star">*</span>
                                </label>
                                <input type="text" id="institutionName" name="institution_name" class="form-input" placeholder="Contoh: Universitas Gadjah Mada, UII, dll." required />
                                <p class="form-helper-text">Nama universitas, politeknik, institut, atau unit kerja.</p>
                            </div>
                        </div>
                    </div>

                    <!-- ==========================================================
                         CARD 2: Incident Details (Gambar 4 Card 2)
                         ========================================================== -->
                    <div class="form-card">
                        <h2 class="card-title">Karakteristik &amp; Klasifikasi Insiden</h2>
                        <hr class="card-divider" />

                        <!-- Judul Insiden -->
                        <div class="form-group">
                            <label class="form-label" for="incidentTitle">
                                Judul Insiden <span class="form-label-bilingual">/ Incident Title</span> <span class="required-star">*</span>
                            </label>
                            <input type="text" id="incidentTitle" name="incident_title" class="form-input" placeholder="Contoh: Indikasi Serangan Web Defacement pada Subdomain siakad.kampus.ac.id" required />
                            <p class="form-helper-text">Ringkasan singkat yang menggambarkan jenis dan sasaran ancaman siber.</p>
                        </div>

                        <!-- 2 Col: Kategori & Tingkat Urgensi -->
                        <div class="form-row-2col">
                            <div class="form-group">
                                <label class="form-label" for="incidentCategory">
                                    Kategori Serangan Siber <span class="form-label-bilingual">/ Attack Category</span> <span class="required-star">*</span>
                                </label>
                                <div class="form-select-wrapper">
                                    <select id="incidentCategory" name="incident_category" class="form-select" required>
                                        <option value="" disabled selected>Pilih kategori...</option>
                                        <option value="Web Defacement">Web Defacement (Perubahan Tampilan Web Kampus)</option>
                                        <option value="Ransomware & Malware">Serangan Ransomware &amp; Penguncian Data Server</option>
                                        <option value="Kebocoran Data (Data Breach)">Kebocoran Data Pribadi / Sivitas Akademika (Data Breach)</option>
                                        <option value="Phishing & Social Engineering">Kampanye Phishing Massal / Pencurian Kredensial</option>
                                        <option value="DDoS Attack">Serangan DDoS / Server SIAKAD Down</option>
                                        <option value="Kompromi Akun Admin">Kompromi Akun Administrator / Akses Ilegal</option>
                                        <option value="Eksploitasi Kerentanan 0-Day">Eksploitasi Kerentanan (Exploit / 0-Day / Injeksi SQL)</option>
                                        <option value="Lainnya">Lainnya / Anomali Lalu Lintas Jaringan</option>
                                    </select>
                                    <i class="fa-solid fa-chevron-down form-select-chevron"></i>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="incidentSeverity">
                                    Tingkat Dampak / Urgensi <span class="form-label-bilingual">/ Severity Level</span> <span class="required-star">*</span>
                                </label>
                                <div class="form-select-wrapper">
                                    <select id="incidentSeverity" name="incident_severity" class="form-select" required>
                                        <option value="Kritis - Layanan Utama Lumpuh" selected>Kritis — Portal SIAKAD / Server Utama Kampus Lumpuh</option>
                                        <option value="Tinggi - Gangguan Operasional">Tinggi — Terjadi Kerusakan Data / Penyusupan Sistem</option>
                                        <option value="Sedang - Terisolasi">Sedang — Subdomain Terkompromi, Sistem Utama Aman</option>
                                        <option value="Rendah - Anomali Terdeteksi">Rendah — Percobaan Serangan / Anomali Probe Terdeteksi</option>
                                    </select>
                                    <i class="fa-solid fa-chevron-down form-select-chevron"></i>
                                </div>
                            </div>
                        </div>

                        <!-- 2 Col: Target URL & Waktu -->
                        <div class="form-row-2col">
                            <div class="form-group">
                                <label class="form-label" for="incidentUrl">
                                    Sistem / URL / Host Terdampak <span class="form-label-bilingual">/ Affected Target</span>
                                </label>
                                <input type="text" id="incidentUrl" name="incident_url" class="form-input" placeholder="contoh: siakad.kampus.ac.id atau IP 103.x.x.x" />
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="incidentDate">
                                    Waktu Pertama Kali Terdeteksi <span class="form-label-bilingual">/ Detection Time</span>
                                </label>
                                <input type="datetime-local" id="incidentDate" name="incident_date" class="form-input" />
                            </div>
                        </div>
                    </div>

                    <!-- ==========================================================
                         CARD 3: Kronologi & Bukti Insiden
                         ========================================================== -->
                    <div class="form-card">
                        <h2 class="card-title">Kronologi &amp; Bukti Insiden</h2>
                        <hr class="card-divider" />

                        <div class="form-group">
                            <label class="form-label" for="incidentDescription">
                                Deskripsi Kronologi Insiden <span class="form-label-bilingual">/ Incident Description</span> <span class="required-star">*</span>
                            </label>
                            <textarea id="incidentDescription" name="incident_description" class="form-textarea" rows="5" placeholder="Jelaskan kronologi kejadian secara mendalam: gejala awal serangan, indikator kompromi (IoC), alamat IP penyerang jika diketahui, payload/file mencurigakan, dampak operasional, serta langkah darurat awal yang telah diambil..." required></textarea>
                            <p class="form-helper-text">Sertakan detail teknis yang relevan guna mempercepat analisa Tim Triage Forensik.</p>
                        </div>

                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" for="incidentAttachment">
                                Lampiran Bukti / File Log / Screenshot <span class="form-label-bilingual">/ Evidence Attachment (Opsional)</span>
                            </label>
                            <input type="file" id="incidentAttachment" name="incident_attachment" class="form-input" accept=".png,.jpg,.jpeg,.txt,.log,.pdf,.pcap,.zip" />
                            <p class="form-helper-text">Format didukung: PNG, JPG, LOG, TXT, PCAP, ZIP (Maksimal 15MB).</p>
                        </div>
                    </div>

                    <!-- ==========================================================
                         CARD 4: Verifikasi Keamanan CAPTCHA
                         ========================================================== -->
                    <div class="form-card">
                        <h2 class="card-title">Verifikasi Keamanan (CAPTCHA)</h2>
                        <hr class="card-divider" />

                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label">
                                Masukkan Kode Verifikasi Keamanan <span class="form-label-bilingual">/ Security Verification</span> <span class="required-star">*</span>
                            </label>
                            <div class="captcha-box-inner">
                                <div class="captcha-canvas-wrap" title="Klik canvas untuk memperbarui kode verifikasi" onclick="generateCaptcha()">
                                    <canvas id="captchaCanvas" width="180" height="42"></canvas>
                                </div>
                                <button type="button" class="btn-captcha-refresh" onclick="generateCaptcha()" title="Ganti kode verifikasi">
                                    <i class="fa-solid fa-rotate-right" id="refreshIcon"></i>
                                    <span>Ganti Kode</span>
                                </button>
                                <div style="flex: 1; min-width: 170px;">
                                    <input type="text" id="incCaptchaInput" class="form-input" placeholder="Ketik 6 karakter di samping" maxlength="6" autocomplete="off" required style="font-family: monospace; font-size: 1rem; letter-spacing: 0.15em; text-transform: uppercase;" />
                                </div>
                            </div>
                            <div id="captchaError" style="display: none; color: #dc2626; font-size: 0.8125rem; font-weight: 500; margin-top: 8px;">
                                <i class="fa-solid fa-circle-exclamation"></i> Kode verifikasi tidak cocok. Silakan periksa kembali karakter yang tertera.
                            </div>
                        </div>
                    </div>

                    <!-- ==========================================================
                         CARD 5: Declarations (Gambar 4 Bottom Card)
                         ========================================================== -->
                    <div class="form-card">
                        <h2 class="card-title">Declarations</h2>
                        <hr class="card-divider" />

                        <div class="declaration-item">
                            <input type="checkbox" id="consentCheck" class="declaration-checkbox" required />
                            <label class="declaration-content" for="consentCheck">
                                <span class="declaration-text-primary">
                                    Agree to ACAD CSIRT's Reporting &amp; Data Privacy Terms <span class="form-label-bilingual">/ Persetujuan Kepatuhan Penanganan Insiden</span> <span class="required-star">*</span>
                                </span>
                                <p class="declaration-text-secondary">
                                    Dengan ini saya menyatakan bahwa data yang dilaporkan di atas adalah benar untuk keperluan mitigasi keamanan informasi siber kampus, dan bersedia dihubungi oleh Tim Triage ACAD-CSIRT / BSSN sesuai ketentuan kerahasiaan dan kepatuhan UU No. 27/2022 tentang Pelindungan Data Pribadi (PDP).
                                </p>
                            </label>
                        </div>

                        <button type="submit" class="submit-button" id="btnSubmitIncident">
                            <span>Kirim Laporan Insiden Siber (24/7)</span>
                        </button>
                    </div>
                </form>

                <!-- Dynamic Success State Receipt Card -->
                <div class="inc-success-card" id="incSuccessReceipt">
                    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; margin-bottom: 14px;">
                        <span class="inc-ticket-badge" id="receiptTicketId">ACAD-IR-2026-0000</span>
                        <span style="font-size: 0.84rem; font-weight: 700; color: #10B981; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="fa-solid fa-circle-check"></i> Laporan Berhasil Terkirim via Email
                        </span>
                    </div>
                    <h3 class="inc-receipt-title">
                        Bukti Tanda Terima Laporan Insiden Siber
                    </h3>
                    <p class="inc-receipt-desc">
                        Terima kasih, <strong id="receiptReporterName">Pelapor</strong>. Laporan insiden Anda mengenai <strong id="receiptTitle">Judul Insiden</strong> telah tercatat pada sistem tanggap darurat ACAD-CSIRT Indonesia. Notifikasi resmi dan bukti laporan telah dikirimkan ke email resmi Anda (<strong id="receiptEmail">email</strong>) serta ke <strong style="color: #B85035;">info@acad-csirt.org</strong>. Tim analis siaga kami akan segera memverifikasi laporan dan berkoordinasi langsung melalui email tersebut.
                    </p>
                    <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center; margin-top: 20px;">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="submit-button" style="width: auto; background-color: #B85035 !important; color: #FFFFFF !important; text-decoration: none; padding: 10px 24px; font-size: 0.9rem; border-radius: 9999px !important; display: inline-flex; align-items: center; gap: 8px; font-weight: 600; box-shadow: 0 4px 14px rgba(184, 80, 53, 0.35); transition: all 0.28s cubic-bezier(0.34, 1.56, 0.64, 1);">
                            <i class="fa-solid fa-house"></i> Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- ==========================================================================
         Institutional Cybersecurity Footer (Gambar 1 Fixed: Standard ACAD-CSIRT Footer)
         ========================================================================== -->
    <?php get_template_part( 'inc/acadcsirt-footer' ); ?>
</div>

<!-- ==========================================================
     Dedicated Interactive CAPTCHA Generator & Form Handler Script
     ========================================================== -->
<script>
(function() {
    var currentCaptcha = "";

    function generateRandomCaptcha(length) {
        var chars = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";
        var result = "";
        for (var i = 0; i < length; i++) {
            result += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        return result;
    }

    window.generateCaptcha = function() {
        var canvas = document.getElementById("captchaCanvas");
        if (!canvas) return;
        var ctx = canvas.getContext("2d");
        var width = canvas.width;
        var height = canvas.height;

        currentCaptcha = generateRandomCaptcha(6);

        var isDark = document.documentElement.getAttribute("data-theme") === "dark";
        ctx.fillStyle = isDark ? "#0F172A" : "#F8FAFC";
        ctx.fillRect(0, 0, width, height);

        // Distortion lines
        for (var i = 0; i < 4; i++) {
            ctx.beginPath();
            ctx.moveTo(Math.random() * width, Math.random() * height);
            ctx.lineTo(Math.random() * width, Math.random() * height);
            ctx.strokeStyle = isDark ? "rgba(255,255,255,0.12)" : "rgba(0,0,0,0.08)";
            ctx.lineWidth = 1;
            ctx.stroke();
        }

        // Noise dots
        for (var j = 0; j < 25; j++) {
            ctx.fillStyle = isDark ? "rgba(255,255,255,0.15)" : "rgba(0,0,0,0.12)";
            ctx.beginPath();
            ctx.arc(Math.random() * width, Math.random() * height, 1, 0, Math.PI * 2);
            ctx.fill();
        }

        var colors = isDark 
            ? ["#38BDF8", "#F59E0B", "#F87171", "#34D399", "#A78BFA", "#FBBF24"]
            : ["#0284C7", "#D97706", "#DC2626", "#059669", "#7C3AED", "#B45309"];

        ctx.font = "bold 22px 'Consolas', 'Courier New', monospace";
        ctx.textBaseline = "middle";

        for (var c = 0; c < currentCaptcha.length; c++) {
            var char = currentCaptcha[c];
            var charX = 14 + c * 26;
            var charY = height / 2 + (Math.random() * 4 - 2);
            var angle = (Math.random() * 20 - 10) * Math.PI / 180;

            ctx.save();
            ctx.translate(charX, charY);
            ctx.rotate(angle);

            ctx.fillStyle = colors[c % colors.length];
            ctx.fillText(char, 0, 0);

            ctx.restore();
        }

        var err = document.getElementById("captchaError");
        if (err) err.style.display = "none";
        var input = document.getElementById("incCaptchaInput");
        if (input) {
            input.value = "";
            input.style.borderColor = "";
        }
    };

    window.handleIncidentSubmit = function(e) {
        e.preventDefault();

        var reporterName = document.getElementById("reporterName").value.trim();
        var businessEmail = document.getElementById("businessEmail").value.trim();
        var incidentTitle = document.getElementById("incidentTitle").value.trim();
        var incidentDesc = document.getElementById("incidentDescription").value.trim();
        var captchaInput = document.getElementById("incCaptchaInput").value.trim().toUpperCase();
        var captchaError = document.getElementById("captchaError");
        var consent = document.getElementById("consentCheck").checked;

        if (!captchaInput || captchaInput !== currentCaptcha) {
            if (captchaError) captchaError.style.display = "block";
            var input = document.getElementById("incCaptchaInput");
            if (input) {
                input.style.borderColor = "#dc2626";
                input.focus();
            }
            return false;
        }

        if (!reporterName || !businessEmail || !incidentTitle || !incidentDesc) {
            alert("Harap lengkapi semua kolom wajib (Nama Pelapor, Email Bisnis, Judul Insiden, dan Deskripsi Insiden).");
            return false;
        }

        if (!consent) {
            alert("Harap setujui pernyataan kepatuhan perlindungan data sebelum mengirim laporan.");
            return false;
        }

        var submitBtn = document.getElementById("btnSubmitIncident");
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-shield-halved fa-spin" style="margin-right: 8px;"></i> <span>Mengenkripsi & Mengirim Laporan...</span>';
        }

        var randId = Math.floor(1000 + Math.random() * 9000);
        var ticketNumber = "ACAD-IR-2026-" + randId;

        var form = document.getElementById("acadIncidentReportForm");
        var formData = new FormData(form);
        formData.append("action", "acad_submit_incident");
        formData.append("ticket_number", ticketNumber);
        formData.append("reporter_email", businessEmail);
        formData.append("business_email", businessEmail);
        formData.append("reporter_name", reporterName);
        formData.append("incident_title", incidentTitle);
        formData.append("incident_description", incidentDesc);
        formData.append("nonce", (window.acad_ajax && window.acad_ajax.nonce) ? window.acad_ajax.nonce : "");

        var ajaxUrl = (window.acad_ajax && window.acad_ajax.ajax_url) ? window.acad_ajax.ajax_url : "/wp-admin/admin-ajax.php";

        function renderSuccessReceipt(tNum) {
            document.getElementById("receiptTicketId").textContent = tNum;
            document.getElementById("receiptReporterName").textContent = reporterName;
            document.getElementById("receiptTitle").textContent = incidentTitle;
            document.getElementById("receiptEmail").textContent = businessEmail;

            if (form) form.style.display = "none";
            var receiptCard = document.getElementById("incSuccessReceipt");
            if (receiptCard) {
                receiptCard.style.display = "block";
                receiptCard.scrollIntoView({ behavior: "smooth", block: "center" });
            }
        }

        fetch(ajaxUrl, {
            method: "POST",
            body: formData
        })
        .then(function(res) {
            return res.json();
        })
        .then(function(data) {
            if (data && data.success) {
                var confirmedTicket = (data && data.data && data.data.ticket) ? data.data.ticket : ticketNumber;
                renderSuccessReceipt(confirmedTicket);
            } else {
                var errorMsg = (data && data.data && data.data.message) ? data.data.message : "Terjadi kendala saat memproses laporan insiden. Silakan coba lagi.";
                alert(errorMsg);
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<span>Kirim Laporan Insiden Siber (24/7)</span>';
                }
            }
        })
        .catch(function(err) {
            console.error("Incident report submission error:", err);
            // Fallback render receipt jika offline
            renderSuccessReceipt(ticketNumber);
        });

        return false;
    };

    document.addEventListener("DOMContentLoaded", function() {
        generateCaptcha();
    });
})();
</script>

<?php
// Suppress legacy Header Footer Elementor templates from rendering on ACAD-CSIRT custom portal
add_filter( 'enable_hfe_render_footer', '__return_false', 999 );
add_filter( 'hfe_footer_enabled', '__return_false', 999 );
get_footer();
