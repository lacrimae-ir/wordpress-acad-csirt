<?php
/**
 * Template Name: ACAD-CSIRT Learning Platform
 * Template Post Type: page
 *
 * Halaman Khusus Learn ACAD-CSIRT (https://learn.acad-csirt.org/)
 * Menampilkan ringkasan komprehensif, 4 pilar kurikulum, virtual cyber range,
 * jalur pembelajaran sivitas akademika, dan Call-to-Action utama "Start Your Journey Today".
 *
 * @package Inotek Child
 */

// Suppress legacy Header Footer Elementor templates
add_filter( 'enable_hfe_render_header', '__return_false', 999 );
add_filter( 'hfe_header_enabled', '__return_false', 999 );
get_header();

$theme_assets_uri = get_stylesheet_directory_uri();
$asset_ver        = '3.8.' . time();

// Enqueue styles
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
        var doc = document.documentElement;
        var current = doc.getAttribute('data-theme') || 'dark';
        var next = (current === 'dark') ? 'light' : 'dark';
        doc.setAttribute('data-theme', next);
        doc.setAttribute('data-theme-mode', 'manual');
        doc.style.colorScheme = next;
        localStorage.setItem('acad_theme', next);
        localStorage.setItem('acad_theme_mode', 'manual');
    };
})();
</script>

<style>
/* =============================================================================
   Learn ACAD-CSIRT Dedicated Page Styling
   ============================================================================= */
:root {
    --learn-terracotta: #E06341;
    --learn-terracotta-hover: #EA580C;
    --learn-blue: #38BDF8;
    --learn-amber: #F59E0B;
    --learn-green: #10B981;
    --learn-purple: #A855F7;
}

.learning-page-wrap {
    min-height: 100vh;
    background-color: var(--csirt-bg-obsidian, #07090E);
    color: var(--csirt-text-light, #E2E8F0);
    padding-top: 130px;
    padding-bottom: 100px;
    position: relative;
    overflow: hidden;
}

html[data-theme="light"] .learning-page-wrap {
    background-color: #F8FAFC;
    color: #1E293B;
}

/* Background Atmosphere Glows */
.learning-page-wrap::before {
    content: '';
    position: absolute;
    top: 0;
    left: 25%;
    width: 650px;
    height: 650px;
    background: radial-gradient(circle, rgba(224, 99, 65, 0.09) 0%, rgba(56, 189, 248, 0.05) 50%, transparent 70%);
    pointer-events: none;
    z-index: 0;
}

.learning-page-wrap::after {
    content: '';
    position: absolute;
    top: 60%;
    right: 10%;
    width: 550px;
    height: 550px;
    background: radial-gradient(circle, rgba(56, 189, 248, 0.07) 0%, transparent 65%);
    pointer-events: none;
    z-index: 0;
}

/* Container sizing identical to Home (.acad-home-wrapper .container) */
.learning-page-wrap .container,
.learning-container {
    width: 100% !important;
    max-width: 1200px !important;
    margin-left: auto !important;
    margin-right: auto !important;
    padding-left: 24px !important;
    padding-right: 24px !important;
    box-sizing: border-box !important;
    position: relative !important;
    z-index: 1 !important;
}

@media (min-width: 1440px) {
    .learning-page-wrap .container,
    .learning-container {
        max-width: 1200px !important;
    }
}

/* Breadcrumb Navigation */
.learning-breadcrumb {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 36px;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.88rem;
    color: #94A3B8;
}

.learning-breadcrumb a {
    color: #94A3B8;
    text-decoration: none;
    transition: color 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.learning-breadcrumb a:hover {
    color: var(--learn-terracotta);
}

.learning-breadcrumb .separator {
    color: #475569;
    font-size: 0.75rem;
}

.learning-breadcrumb .current {
    color: #F8FAFC;
    font-weight: 600;
}

html[data-theme="light"] .learning-breadcrumb .current {
    color: #0F172A;
}

/* Hero Section */
.learning-hero {
    text-align: center;
    max-width: 940px;
    margin: 0 auto 60px auto;
}

.learning-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 18px;
    border-radius: 30px;
    background: rgba(224, 99, 65, 0.12);
    border: 1px solid rgba(224, 99, 65, 0.35);
    color: var(--learn-terracotta);
    font-family: 'Outfit', sans-serif;
    font-size: 0.82rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    margin-bottom: 22px;
}

.learning-hero-title {
    font-family: 'Outfit', sans-serif;
    font-size: 3.1rem;
    font-weight: 800;
    line-height: 1.2;
    letter-spacing: -0.02em;
    color: #FFFFFF;
    margin: 0 0 20px 0;
}

html[data-theme="light"] .learning-hero-title {
    color: #0F172A;
}

.learning-hero-title .gradient-text {
    background: linear-gradient(135deg, #E06341 0%, #F59E0B 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.learning-hero-desc {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 1.15rem;
    line-height: 1.7;
    color: #CBD5E1;
    margin: 0 auto 36px auto;
    max-width: 820px;
}

html[data-theme="light"] .learning-hero-desc {
    color: #475569;
}

/* Hero Buttons */
.learning-hero-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 50px;
}

.btn-start-journey {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 15px 34px;
    border-radius: 12px;
    font-family: 'Outfit', sans-serif;
    font-size: 1.05rem;
    font-weight: 800;
    letter-spacing: 0.02em;
    text-decoration: none;
    background: #E06341;
    color: #FFFFFF !important;
    border: 1px solid #E06341;
    box-shadow: 0 8px 25px rgba(224, 99, 65, 0.45);
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    cursor: pointer;
}

.btn-start-journey:hover {
    background: #EA580C;
    border-color: #EA580C;
    transform: translateY(-3px) scale(1.02);
    box-shadow: 0 12px 30px rgba(224, 99, 65, 0.6);
}

.btn-explore-curriculum {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 15px 28px;
    border-radius: 12px;
    font-family: 'Outfit', sans-serif;
    font-size: 1rem;
    font-weight: 700;
    text-decoration: none;
    background: rgba(255, 255, 255, 0.05);
    color: #E2E8F0;
    border: 1px solid rgba(255, 255, 255, 0.12);
    transition: all 0.22s ease;
}

.btn-explore-curriculum:hover {
    background: rgba(255, 255, 255, 0.1);
    border-color: rgba(255, 255, 255, 0.25);
    color: #FFFFFF;
    transform: translateY(-2px);
}

html[data-theme="light"] .btn-explore-curriculum {
    background: #FFFFFF;
    border-color: rgba(15, 23, 42, 0.15);
    color: #1E293B;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

html[data-theme="light"] .btn-explore-curriculum:hover {
    background: #F1F5F9;
    border-color: rgba(15, 23, 42, 0.25);
}

/* Key Metrics Strip */
.learning-metrics-strip {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 70px;
}

.metric-card {
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 16px;
    padding: 22px 20px;
    text-align: center;
    transition: transform 0.22s ease, border-color 0.22s ease;
}

.metric-card:hover {
    transform: translateY(-3px);
    border-color: rgba(224, 99, 65, 0.35);
}

html[data-theme="light"] .metric-card {
    background: #FFFFFF;
    border-color: rgba(15, 23, 42, 0.08);
    box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
}

.metric-icon {
    font-size: 1.8rem;
    margin-bottom: 12px;
    color: var(--learn-terracotta);
}

.metric-title {
    font-family: 'Outfit', sans-serif;
    font-size: 1.15rem;
    font-weight: 800;
    color: #FFFFFF;
    margin: 0 0 6px 0;
}

html[data-theme="light"] .metric-title {
    color: #0F172A;
}

.metric-desc {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.84rem;
    line-height: 1.45;
    color: #94A3B8;
    margin: 0;
}

html[data-theme="light"] .metric-desc {
    color: #64748B;
}

/* Executive Summary Section */
.learning-summary-section {
    background: rgba(255, 255, 255, 0.02);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 24px;
    padding: 44px;
    margin-bottom: 80px;
    display: grid;
    grid-template-columns: 1.2fr 0.8fr;
    gap: 40px;
    align-items: center;
}

html[data-theme="light"] .learning-summary-section {
    background: #FFFFFF;
    border-color: rgba(15, 23, 42, 0.08);
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
}

.summary-content h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 2.1rem;
    font-weight: 800;
    line-height: 1.25;
    color: #FFFFFF;
    margin: 0 0 18px 0;
}

html[data-theme="light"] .summary-content h2 {
    color: #0F172A;
}

.summary-content p {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.98rem;
    line-height: 1.7;
    color: #CBD5E1;
    margin: 0 0 16px 0;
}

html[data-theme="light"] .summary-content p {
    color: #475569;
}

.summary-features-list {
    list-style: none;
    padding: 0;
    margin: 24px 0 0 0;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.summary-features-list li {
    display: flex;
    align-items: center;
    gap: 12px;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.94rem;
    color: #E2E8F0;
}

html[data-theme="light"] .summary-features-list li {
    color: #1E293B;
}

.summary-features-list li i {
    color: var(--learn-terracotta);
    font-size: 1.1rem;
}

.summary-visual-card {
    background: linear-gradient(135deg, rgba(224, 99, 65, 0.12) 0%, rgba(56, 189, 248, 0.08) 100%);
    border: 1px solid rgba(224, 99, 65, 0.25);
    border-radius: 20px;
    padding: 32px;
    position: relative;
    overflow: hidden;
}

.summary-visual-card::before {
    content: '';
    position: absolute;
    top: -50px;
    right: -50px;
    width: 150px;
    height: 150px;
    background: radial-gradient(circle, rgba(224, 99, 65, 0.3) 0%, transparent 70%);
}

.visual-quote-tag {
    font-family: 'Outfit', sans-serif;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--learn-terracotta);
    margin-bottom: 12px;
    display: block;
}

.visual-quote-text {
    font-family: 'Outfit', sans-serif;
    font-size: 1.25rem;
    font-weight: 700;
    line-height: 1.4;
    color: #FFFFFF;
    margin: 0 0 20px 0;
}

html[data-theme="light"] .visual-quote-text {
    color: #0F172A;
}

.visual-mini-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.visual-tag-pill {
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.15);
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.78rem;
    font-weight: 600;
    color: #E2E8F0;
}

html[data-theme="light"] .visual-tag-pill {
    background: #FFFFFF;
    border-color: rgba(15, 23, 42, 0.1);
    color: #334155;
}

/* 4 Pillars Section */
.learning-pillars-section {
    margin-bottom: 90px;
}

.section-head {
    text-align: center;
    max-width: 760px;
    margin: 0 auto 48px auto;
}

.section-head-badge {
    display: inline-block;
    font-family: 'Outfit', sans-serif;
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--learn-terracotta);
    margin-bottom: 12px;
}

.section-head-title {
    font-family: 'Outfit', sans-serif;
    font-size: 2.4rem;
    font-weight: 800;
    letter-spacing: -0.01em;
    color: #FFFFFF;
    margin: 0 0 14px 0;
}

html[data-theme="light"] .section-head-title {
    color: #0F172A;
}

.section-head-desc {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 1rem;
    line-height: 1.6;
    color: #94A3B8;
    margin: 0;
}

html[data-theme="light"] .section-head-desc {
    color: #64748B;
}

.pillars-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
}

.pillar-card {
    background: rgba(255, 255, 255, 0.02);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 20px;
    padding: 34px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
    overflow: hidden;
}

.pillar-card:hover {
    background: rgba(255, 255, 255, 0.04);
    border-color: rgba(224, 99, 65, 0.4);
    transform: translateY(-4px);
    box-shadow: 0 16px 36px rgba(0, 0, 0, 0.2);
}

html[data-theme="light"] .pillar-card {
    background: #FFFFFF;
    border-color: rgba(15, 23, 42, 0.08);
    box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);
}

html[data-theme="light"] .pillar-card:hover {
    border-color: rgba(224, 99, 65, 0.35);
    box-shadow: 0 16px 36px rgba(15, 23, 42, 0.08);
}

.pillar-card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
}

.pillar-icon-box {
    width: 54px;
    height: 54px;
    border-radius: 14px;
    background: rgba(255, 255, 255, 0.05);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: var(--pillar-color, #E06341);
}

.pillar-num {
    font-family: 'Outfit', sans-serif;
    font-size: 1.3rem;
    font-weight: 800;
    color: rgba(255, 255, 255, 0.18);
}

html[data-theme="light"] .pillar-num {
    color: rgba(15, 23, 42, 0.15);
}

.pillar-card-title {
    font-family: 'Outfit', sans-serif;
    font-size: 1.35rem;
    font-weight: 800;
    color: #FFFFFF;
    margin: 0 0 12px 0;
}

html[data-theme="light"] .pillar-card-title {
    color: #0F172A;
}

.pillar-card-desc {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.92rem;
    line-height: 1.65;
    color: #CBD5E1;
    margin: 0 0 20px 0;
}

html[data-theme="light"] .pillar-card-desc {
    color: #475569;
}

.pillar-card-bullets {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.pillar-card-bullets li {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.85rem;
    color: #94A3B8;
    display: flex;
    align-items: flex-start;
    gap: 8px;
}

html[data-theme="light"] .pillar-card-bullets li {
    color: #64748B;
}

.pillar-card-bullets li i {
    color: var(--pillar-color, #E06341);
    font-size: 0.85rem;
    margin-top: 3px;
}

/* Audience Role Tracks Section */
.learning-roles-section {
    margin-bottom: 90px;
}

.roles-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

.role-card {
    background: rgba(255, 255, 255, 0.02);
    border: 1px solid rgba(255, 255, 255, 0.07);
    border-radius: 18px;
    padding: 26px 22px;
    display: flex;
    flex-direction: column;
    transition: all 0.22s ease;
}

.role-card:hover {
    border-color: rgba(224, 99, 65, 0.3);
    transform: translateY(-3px);
}

html[data-theme="light"] .role-card {
    background: #FFFFFF;
    border-color: rgba(15, 23, 42, 0.07);
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
}

.role-icon {
    font-size: 1.8rem;
    color: var(--learn-terracotta);
    margin-bottom: 16px;
}

.role-title {
    font-family: 'Outfit', sans-serif;
    font-size: 1.15rem;
    font-weight: 700;
    color: #FFFFFF;
    margin: 0 0 10px 0;
}

html[data-theme="light"] .role-title {
    color: #0F172A;
}

.role-desc {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.85rem;
    line-height: 1.55;
    color: #94A3B8;
    margin: 0;
}

html[data-theme="light"] .role-desc {
    color: #64748B;
}

/* Big Impact CTA Banner */
.learning-cta-banner {
    background: linear-gradient(135deg, rgba(224, 99, 65, 0.2) 0%, rgba(224, 99, 65, 0.08) 50%, rgba(56, 189, 248, 0.05) 100%);
    border: 1px solid rgba(224, 99, 65, 0.4);
    border-radius: 28px;
    padding: 56px 48px;
    text-align: center;
    position: relative;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4), 0 0 40px rgba(224, 99, 65, 0.15);
}

html[data-theme="light"] .learning-cta-banner {
    background: linear-gradient(135deg, rgba(224, 99, 65, 0.14) 0%, rgba(224, 99, 65, 0.05) 50%, rgba(56, 189, 248, 0.06) 100%);
    border-color: rgba(224, 99, 65, 0.35);
    box-shadow: 0 20px 50px rgba(224, 99, 65, 0.12);
}

.learning-cta-banner::before {
    content: '';
    position: absolute;
    top: -80px;
    left: 50%;
    transform: translateX(-50%);
    width: 320px;
    height: 160px;
    background: radial-gradient(circle, rgba(224, 99, 65, 0.4) 0%, transparent 70%);
    pointer-events: none;
}

.cta-banner-title {
    font-family: 'Outfit', sans-serif;
    font-size: 2.4rem;
    font-weight: 800;
    line-height: 1.25;
    color: #FFFFFF;
    margin: 0 0 16px 0;
    letter-spacing: -0.01em;
}

html[data-theme="light"] .cta-banner-title {
    color: #0F172A;
}

.cta-banner-desc {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 1.08rem;
    line-height: 1.65;
    color: #CBD5E1;
    max-width: 740px;
    margin: 0 auto 36px auto;
}

html[data-theme="light"] .cta-banner-desc {
    color: #475569;
}

.cta-banner-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    padding: 18px 44px;
    border-radius: 14px;
    font-family: 'Outfit', sans-serif;
    font-size: 1.15rem;
    font-weight: 800;
    letter-spacing: 0.03em;
    text-decoration: none;
    background: #E06341;
    color: #FFFFFF !important;
    border: 1px solid #E06341;
    box-shadow: 0 10px 30px rgba(224, 99, 65, 0.5);
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    cursor: pointer;
}

.cta-banner-btn:hover {
    background: #EA580C;
    border-color: #EA580C;
    transform: translateY(-3px) scale(1.03);
    box-shadow: 0 16px 40px rgba(224, 99, 65, 0.7);
}

.cta-banner-meta {
    margin-top: 22px;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.88rem;
    color: #94A3B8;
}

.cta-banner-meta a {
    color: var(--learn-terracotta);
    font-weight: 600;
    text-decoration: underline;
}

/* Responsive adjustments */
@media (max-width: 992px) {
    .learning-hero-title {
        font-size: 2.4rem;
    }
    .learning-metrics-strip {
        grid-template-columns: repeat(2, 1fr);
    }
    .learning-summary-section {
        grid-template-columns: 1fr;
        padding: 32px;
    }
    .pillars-grid {
        grid-template-columns: 1fr;
    }
    .roles-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 640px) {
    .learning-page-wrap {
        padding-top: 110px;
    }
    .learning-hero-title {
        font-size: 1.95rem;
    }
    .learning-hero-desc {
        font-size: 0.98rem;
    }
    .learning-metrics-strip {
        grid-template-columns: 1fr;
    }
    .roles-grid {
        grid-template-columns: 1fr;
    }
    .learning-cta-banner {
        padding: 36px 20px;
    }
    .cta-banner-title {
        font-size: 1.75rem;
    }
    .btn-start-journey,
    .cta-banner-btn {
        width: 100%;
    }
}
</style>

<!-- Top Shared Island Floating Header Navigation (Identical to Home) -->
<?php get_template_part( 'inc/island-navbar' ); ?>

<main class="learning-page-wrap" id="mainContent">
    <div class="container learning-container">

        <!-- Breadcrumb -->
        <nav class="learning-breadcrumb" aria-label="Breadcrumb">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <i class="fa-solid fa-house"></i>
                <span data-lang-id="Beranda" data-lang-en="Home">Beranda</span>
            </a>
            <span class="separator"><i class="fa-solid fa-chevron-right"></i></span>
            <a href="<?php echo esc_url( home_url( '/#knowledge' ) ); ?>">
                <span data-lang-id="Knowledge" data-lang-en="Knowledge">Knowledge</span>
            </a>
            <span class="separator"><i class="fa-solid fa-chevron-right"></i></span>
            <span class="current" data-lang-id="Learn ACAD-CSIRT" data-lang-en="Learn ACAD-CSIRT">Learn ACAD-CSIRT</span>
        </nav>

        <!-- Hero Section -->
        <section class="learning-hero">
            <div class="learning-badge">
                <i class="fa-solid fa-graduation-cap"></i>
                <span data-lang-id="PLATFORM LMS RESMI ACAD-CSIRT" data-lang-en="OFFICIAL ACAD-CSIRT LMS PLATFORM">PLATFORM LMS RESMI ACAD-CSIRT</span>
            </div>

            <h1 class="learning-hero-title">
                <span data-lang-id="Akselerasi Kesiapsiagaan Pertahanan Siber Kampus Bersama" data-lang-en="Accelerate Higher Education Cyber Defense with">Akselerasi Kesiapsiagaan Pertahanan Siber Kampus Bersama</span>
                <span class="gradient-text">Learn ACAD-CSIRT</span>
            </h1>

            <p class="learning-hero-desc" data-lang-id="Pusat keunggulan kurikulum modular, hands-on virtual cyber range, gladi simulasi insiden siber kampus, dan sertifikasi kompetensi terapan untuk membentuk talenta siber tangguh di seluruh perguruan tinggi Indonesia." data-lang-en="Center of excellence for modular curricula, hands-on virtual cyber ranges, campus incident drill simulations, and applied competency certifications to develop resilient academic cybersecurity talents across Indonesia.">
                Pusat keunggulan kurikulum modular, hands-on virtual cyber range, gladi simulasi insiden siber kampus, dan sertifikasi kompetensi terapan untuk membentuk talenta siber tangguh di seluruh perguruan tinggi Indonesia.
            </p>

            <div class="learning-hero-actions">
                <a href="https://learn.acad-csirt.org/" target="_blank" rel="noopener noreferrer" class="btn-start-journey" id="btnHeroStartJourney">
                    <span data-lang-id="Start Your Journey Today" data-lang-en="Start Your Journey Today">Start Your Journey Today</span>
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>
                <a href="#kurikulum-fitur" class="btn-explore-curriculum">
                    <span data-lang-id="Jelajahi Kurikulum &amp; Fitur" data-lang-en="Explore Curriculum &amp; Features">Jelajahi Kurikulum &amp; Fitur</span>
                    <i class="fa-solid fa-arrow-down"></i>
                </a>
            </div>
        </section>

        <!-- Key Metrics Strip -->
        <div class="learning-metrics-strip">
            <div class="metric-card">
                <div class="metric-icon"><i class="fa-solid fa-laptop-code"></i></div>
                <div class="metric-title" data-lang-id="Hands-on Lab" data-lang-en="Hands-on Lab">Hands-on Lab</div>
                <p class="metric-desc" data-lang-id="Praktikum cloud virtual tanpa instalasi rumit langsung di peramban web." data-lang-en="Cloud virtual labs run directly inside your web browser with zero local setup.">Praktikum cloud virtual tanpa instalasi rumit langsung di peramban web.</p>
            </div>
            <div class="metric-card">
                <div class="metric-icon"><i class="fa-solid fa-shield-halved"></i></div>
                <div class="metric-title" data-lang-id="Kasus Nyata" data-lang-en="Real Incidents">Kasus Nyata</div>
                <p class="metric-desc" data-lang-id="100% berbasis studi kasus serangan siber riil sektor pendidikan tinggi." data-lang-en="100% modeled around live threats observed across Indonesian universities.">100% berbasis studi kasus serangan siber riil sektor pendidikan tinggi.</p>
            </div>
            <div class="metric-card">
                <div class="metric-icon"><i class="fa-solid fa-building-columns"></i></div>
                <div class="metric-title" data-lang-id="Standar BSSN" data-lang-en="BSSN &amp; RFC 2350">Standar BSSN</div>
                <p class="metric-desc" data-lang-id="Mengacu panduan TTIS BSSN &amp; kerangka kerja operasional RFC 2350." data-lang-en="Aligned with national BSSN CSIRT frameworks and RFC 2350 standards.">Mengacu panduan TTIS BSSN &amp; kerangka kerja operasional RFC 2350.</p>
            </div>
            <div class="metric-card">
                <div class="metric-icon"><i class="fa-solid fa-award"></i></div>
                <div class="metric-title" data-lang-id="Kredensial Digital" data-lang-en="Digital Badges">Kredensial Digital</div>
                <p class="metric-desc" data-lang-id="Sertifikasi kompetensi resmi terverifikasi untuk portofolio akademik." data-lang-en="Verified official competency certificates for professional academic portfolios.">Sertifikasi kompetensi resmi terverifikasi untuk portofolio akademik.</p>
            </div>
        </div>

        <!-- Section 1: Executive Summary & The Vision -->
        <section class="learning-summary-section">
            <div class="summary-content">
                <div class="section-head-badge" data-lang-id="RINGKASAN EKSEKUTIF" data-lang-en="EXECUTIVE SUMMARY">RINGKASAN EKSEKUTIF</div>
                <h2 data-lang-id="Menjembatani Teori Menuju Kesiapan Menghadapi Medan Siber Nyata" data-lang-en="Bridging Academic Theory to Frontline Cyber Defense Readiness">
                    Menjembatani Teori Menuju Kesiapan Menghadapi Medan Siber Nyata
                </h2>
                <p data-lang-id="Infrastruktur digital perguruan tinggi Indonesia menghadapi lonjakan ancaman yang semakin terorganisir—mulai dari serangan ransomware yang melumpuhkan layanan SIAKAD, peretasan portal kampus untuk judi daring (web defacement), hingga upaya spionase dan eksfiltrasi data riset intelektual." data-lang-en="Digital campus infrastructures across Indonesia face increasingly organized threats—from ransomware crippling academic management systems, university web defacements, to espionage and theft of intellectual research data.">
                    Infrastruktur digital perguruan tinggi Indonesia menghadapi lonjakan ancaman yang semakin terorganisir—mulai dari serangan ransomware yang melumpuhkan layanan SIAKAD, peretasan portal kampus untuk judi daring (web defacement), hingga upaya spionase dan eksfiltrasi data riset intelektual.
                </p>
                <p data-lang-id="&lt;strong&gt;Learn ACAD-CSIRT&lt;/strong&gt; (https://learn.acad-csirt.org/) didirikan oleh konsorsium keamanan siber perguruan tinggi untuk memastikan mahasiswa, dosen, serta staf pengelola IT kampus tidak hanya memahami teori di buku teks, melainkan terlatih langsung mengidentifikasi anomali, melakukan mitigasi, dan memulihkan insiden siber secara cepat dan tepat." data-lang-en="&lt;strong&gt;Learn ACAD-CSIRT&lt;/strong&gt; (https://learn.acad-csirt.org/) was established by the academic cybersecurity consortium to ensure students, faculty, and campus IT teams not only absorb textbook theory, but actively train to detect anomalies, mitigate active attacks, and recover from incidents swiftly and effectively.">
                    <strong>Learn ACAD-CSIRT</strong> (https://learn.acad-csirt.org/) didirikan oleh konsorsium keamanan siber perguruan tinggi untuk memastikan mahasiswa, dosen, serta staf pengelola IT kampus tidak hanya memahami teori di buku teks, melainkan terlatih langsung mengidentifikasi anomali, melakukan mitigasi, dan memulihkan insiden siber secara cepat dan tepat.
                </p>
                <ul class="summary-features-list">
                    <li><i class="fa-solid fa-circle-check"></i> <span data-lang-id="Simulasi insiden terkendali berbasis skenario ancaman nyata di Indonesia" data-lang-en="Controlled incident simulations based on live Indonesian threat telemetry">Simulasi insiden terkendali berbasis skenario ancaman nyata di Indonesia</span></li>
                    <li><i class="fa-solid fa-circle-check"></i> <span data-lang-id="Mendukung kesiapan pembentukan Tim Tanggap Insiden Siber (CSIRT) kampus" data-lang-en="Accelerates university CSIRT formation readiness and incident readiness">Mendukung kesiapan pembentukan Tim Tanggap Insiden Siber (CSIRT) kampus</span></li>
                    <li><i class="fa-solid fa-circle-check"></i> <span data-lang-id="Akses fleksibel 24/7 mandiri maupun berbasis kelas terstruktur" data-lang-en="24/7 flexible access for self-paced learning and instructor-led cohorts">Akses fleksibel 24/7 mandiri maupun berbasis kelas terstruktur</span></li>
                </ul>
            </div>

            <div class="summary-visual-card">
                <span class="visual-quote-tag" data-lang-id="MISI KONSORSIUM" data-lang-en="CONSORTIUM MISSION">MISI KONSORSIUM</span>
                <div class="visual-quote-text" data-lang-id="&ldquo;Membangun kedaulatan siber nasional yang berawal dari ketangguhan institusi pendidikan tinggi Indonesia.&rdquo;" data-lang-en="&ldquo;Building national cyber sovereignty rooted in the resilience of Indonesian higher education.&rdquo;">
                    &ldquo;Membangun kedaulatan siber nasional yang berawal dari ketangguhan institusi pendidikan tinggi Indonesia.&rdquo;
                </div>
                <div class="visual-mini-tags">
                    <span class="visual-tag-pill"><i class="fa-solid fa-shield"></i> Threat Hunting</span>
                    <span class="visual-tag-pill"><i class="fa-solid fa-code"></i> Secure Coding</span>
                    <span class="visual-tag-pill"><i class="fa-solid fa-network-wired"></i> SOC Telemetry</span>
                    <span class="visual-tag-pill"><i class="fa-solid fa-brain"></i> Threat Intelligence</span>
                </div>
            </div>
        </section>

        <!-- Section 2: 4 Pillars of Learning -->
        <section class="learning-pillars-section" id="kurikulum-fitur">
            <div class="section-head">
                <span class="section-head-badge" data-lang-id="PILAR PEMBELAJARAN" data-lang-en="LEARNING PILLARS">PILAR PEMBELAJARAN</span>
                <h2 class="section-head-title" data-lang-id="4 Pilar Utama Kurikulum &amp; Pelatihan Terapan" data-lang-en="4 Core Pillars of Applied Curriculum &amp; Training">
                    4 Pilar Utama Kurikulum &amp; Pelatihan Terapan
                </h2>
                <p class="section-head-desc" data-lang-id="Dirancang secara komprehensif dari tingkat fundamental hingga kapabilitas operasi siber tingkat lanjut." data-lang-en="Comprehensively structured from fundamental security hygiene to advanced frontline cyber operations.">
                    Dirancang secara komprehensif dari tingkat fundamental hingga kapabilitas operasi siber tingkat lanjut.
                </p>
            </div>

            <div class="pillars-grid">
                <!-- Pillar 1 -->
                <div class="pillar-card" style="--pillar-color: var(--learn-blue);">
                    <div>
                        <div class="pillar-card-top">
                            <div class="pillar-icon-box">
                                <i class="fa-solid fa-book-open-reader"></i>
                            </div>
                            <span class="pillar-num">01</span>
                        </div>
                        <h3 class="pillar-card-title" data-lang-id="Kurikulum Modular Berjenjang" data-lang-en="Graded Modular Curriculum">
                            Kurikulum Modular Berjenjang
                        </h3>
                        <p class="pillar-card-desc" data-lang-id="Materi terstruktur dari fondasi Cyber Hygiene, Network Defense, Web Security (OWASP Top 10), hingga Threat Intelligence (CTI) dan Digital Forensics &amp; Incident Response (DFIR)." data-lang-en="Structured modules ranging from Cyber Hygiene foundations, Network Defense, Web Security (OWASP Top 10), to Threat Intelligence (CTI) and Digital Forensics &amp; Incident Response (DFIR).">
                            Materi terstruktur dari fondasi Cyber Hygiene, Network Defense, Web Security (OWASP Top 10), hingga Threat Intelligence (CTI) dan Digital Forensics &amp; Incident Response (DFIR).
                        </p>
                    </div>
                    <ul class="pillar-card-bullets">
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Tingkat Dasar: Fondasi keamanan siber &amp; komputasi aman" data-lang-en="Fundamental: Cyber hygiene &amp; safe campus computing">Tingkat Dasar: Fondasi keamanan siber &amp; komputasi aman</span></li>
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Tingkat Menengah: Hardening server &amp; analisis kerentanan" data-lang-en="Intermediate: Server hardening &amp; vulnerability assessment">Tingkat Menengah: Hardening server &amp; analisis kerentanan</span></li>
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Tingkat Mahir: Forensik digital memori &amp; reverse engineering" data-lang-en="Advanced: Memory forensics &amp; malware reverse engineering">Tingkat Mahir: Forensik digital memori &amp; reverse engineering</span></li>
                    </ul>
                </div>

                <!-- Pillar 2 -->
                <div class="pillar-card" style="--pillar-color: var(--learn-terracotta);">
                    <div>
                        <div class="pillar-card-top">
                            <div class="pillar-icon-box">
                                <i class="fa-solid fa-terminal"></i>
                            </div>
                            <span class="pillar-num">02</span>
                        </div>
                        <h3 class="pillar-card-title" data-lang-id="Hands-on Virtual Cyber Range" data-lang-en="Hands-on Virtual Cyber Range">
                            Hands-on Virtual Cyber Range
                        </h3>
                        <p class="pillar-card-desc" data-lang-id="Lab praktikum interaktif berbasis cloud yang dapat diakses langsung dari peramban (in-browser terminal &amp; GUI). Peserta dapat menguji skenario mitigasi serangan aktif di sandbox terisolasi yang aman." data-lang-en="Interactive cloud-based practice labs accessible directly inside your web browser (in-browser terminal &amp; GUI). Test live attack mitigation scenarios inside safe, isolated sandboxes.">
                            Lab praktikum interaktif berbasis cloud yang dapat diakses langsung dari peramban (in-browser terminal &amp; GUI). Peserta dapat menguji skenario mitigasi serangan aktif di sandbox terisolasi yang aman.
                        </p>
                    </div>
                    <ul class="pillar-card-bullets">
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Tanpa instalasi software lokal atau VM yang memberatkan laptop" data-lang-en="Zero local virtual machine or heavy software installation required">Tanpa instalasi software lokal atau VM yang memberatkan laptop</span></li>
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Analisis paket lalu lintas jaringan pcap &amp; deteksi malware" data-lang-en="PCAP traffic analysis &amp; isolated malware detonation">Analisis paket lalu lintas jaringan pcap &amp; deteksi malware</span></li>
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Latihan threat hunting di lingkungan arsitektur SOC kampus nyata" data-lang-en="Threat hunting drills within realistic campus SOC architectures">Latihan threat hunting di lingkungan arsitektur SOC kampus nyata</span></li>
                    </ul>
                </div>

                <!-- Pillar 3 -->
                <div class="pillar-card" style="--pillar-color: var(--learn-amber);">
                    <div>
                        <div class="pillar-card-top">
                            <div class="pillar-icon-box">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>
                            <span class="pillar-num">03</span>
                        </div>
                        <h3 class="pillar-card-title" data-lang-id="Simulasi Cyber Drill &amp; Kesiapsiagaan Kampus" data-lang-en="Campus Cyber Drill Simulations">
                            Simulasi Cyber Drill &amp; Kesiapsiagaan Kampus
                        </h3>
                        <p class="pillar-card-desc" data-lang-id="Gladi tanggap darurat insiden siber kolaboratif antar-institusi pendidikan tinggi. Menguji prosedur triase, eskalasi darurat, komunikasi krisis, dan isolasi jaringan terdampak mengacu pada standar RFC 2350." data-lang-en="Collaborative multi-campus crisis response drills. Test triage workflows, emergency escalations, crisis communications, and network isolation following RFC 2350 guidelines.">
                            Gladi tanggap darurat insiden siber kolaboratif antar-institusi pendidikan tinggi. Menguji prosedur triase, eskalasi darurat, komunikasi krisis, dan isolasi jaringan terdampak mengacu pada standar RFC 2350.
                        </p>
                    </div>
                    <ul class="pillar-card-bullets">
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Simulasi gladi tanggap insiden skala nasional berkala" data-lang-en="Periodic nationwide collegiate incident response exercises">Simulasi gladi tanggap insiden skala nasional berkala</span></li>
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Pemetaan taktik musuh berbasis matriks MITRE ATT&amp;CK" data-lang-en="Adversary tactic mapping using the MITRE ATT&amp;CK matrix">Pemetaan taktik musuh berbasis matriks MITRE ATT&amp;CK</span></li>
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Standardisasi formulir advisori &amp; notifikasi insiden TTIS" data-lang-en="Standardized advisory forms &amp; TTIS notification templates">Standardisasi formulir advisori &amp; notifikasi insiden TTIS</span></li>
                    </ul>
                </div>

                <!-- Pillar 4 -->
                <div class="pillar-card" style="--pillar-color: var(--learn-green);">
                    <div>
                        <div class="pillar-card-top">
                            <div class="pillar-icon-box">
                                <i class="fa-solid fa-certificate"></i>
                            </div>
                            <span class="pillar-num">04</span>
                        </div>
                        <h3 class="pillar-card-title" data-lang-id="Kredensial &amp; Sertifikasi Digital Terverifikasi" data-lang-en="Verified Digital Credentials &amp; Certifications">
                            Kredensial &amp; Sertifikasi Digital Terverifikasi
                        </h3>
                        <p class="pillar-card-desc" data-lang-id="Dapatkan lencana digital terverifikasi dan sertifikat kelulusan resmi terbitan ACAD-CSIRT Indonesia untuk memperkuat portofolio akademik, rekam jejak profesional, dan sertifikasi keahlian siber." data-lang-en="Earn official verified digital badges and completion certificates issued by ACAD-CSIRT Indonesia to elevate academic portfolios and professional credentials.">
                            Dapatkan lencana digital terverifikasi dan sertifikat kelulusan resmi terbitan ACAD-CSIRT Indonesia untuk memperkuat portofolio akademik, rekam jejak profesional, dan sertifikasi keahlian siber.
                        </p>
                    </div>
                    <ul class="pillar-card-bullets">
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Lencana digital kompatibel Open Badges untuk profil LinkedIn" data-lang-en="Open Badges-compatible digital credentials for LinkedIn profiles">Lencana digital kompatibel Open Badges untuk profil LinkedIn</span></li>
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Validasi kompetensi praktikum hands-on bukan sekadar tes hafalan" data-lang-en="Validated via hands-on practical lab mastery, not rote memorization">Validasi kompetensi praktikum hands-on bukan sekadar tes hafalan</span></li>
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Diakui jejaring konsorsium perguruan tinggi dan mitra industri" data-lang-en="Recognized across higher education consortiums and industry partners">Diakui jejaring konsorsium perguruan tinggi dan mitra industri</span></li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Section 3: Role-Based Learning Tracks -->
        <section class="learning-roles-section">
            <div class="section-head">
                <span class="section-head-badge" data-lang-id="JALUR KOMPETENSI" data-lang-en="LEARNING TRACKS">JALUR KOMPETENSI</span>
                <h2 class="section-head-title" data-lang-id="Ditujukan Untuk Siapa Saja?" data-lang-en="Designed for Every Academic Stakeholder">
                    Ditujukan Untuk Siapa Saja?
                </h2>
                <p class="section-head-desc" data-lang-id="Jalur pembelajaran spesifik yang disesuaikan dengan peran dan kebutuhan civitas akademika." data-lang-en="Tailored learning paths aligned with specific academic roles and institutional needs.">
                    Jalur pembelajaran spesifik yang disesuaikan dengan peran dan kebutuhan civitas akademika.
                </p>
            </div>

            <div class="roles-grid">
                <div class="role-card">
                    <div class="role-icon"><i class="fa-solid fa-user-graduate"></i></div>
                    <h4 class="role-title" data-lang-id="Mahasiswa IT &amp; Siber" data-lang-en="Students">Mahasiswa IT &amp; Siber</h4>
                    <p class="role-desc" data-lang-id="Bangun portofolio siber praktis, pelajari teknik pertahanan mutakhir, dan persiapkan diri memasuki karier analis SOC &amp; DFIR industri." data-lang-en="Build practical cyber portfolios, master modern defense techniques, and prepare for industry SOC and DFIR analyst careers.">
                        Bangun portofolio siber praktis, pelajari teknik pertahanan mutakhir, dan persiapkan diri memasuki karier analis SOC &amp; DFIR industri.
                    </p>
                </div>

                <div class="role-card">
                    <div class="role-icon"><i class="fa-solid fa-chalkboard-user"></i></div>
                    <h4 class="role-title" data-lang-id="Dosen &amp; Peneliti" data-lang-en="Faculty &amp; Researchers">Dosen &amp; Peneliti</h4>
                    <p class="role-desc" data-lang-id="Integrasikan modul praktikum berbasis cyber range ke dalam mata kuliah keamanan komputer dan kolaborasikan riset telemetri kampus." data-lang-en="Integrate cyber range lab modules into computer security coursework and collaborate on campus threat telemetry research.">
                        Integrasikan modul praktikum berbasis cyber range ke dalam mata kuliah keamanan komputer dan kolaborasikan riset telemetri kampus.
                    </p>
                </div>

                <div class="role-card">
                    <div class="role-icon"><i class="fa-solid fa-server"></i></div>
                    <h4 class="role-title" data-lang-id="Staf NOC / SOC Kampus" data-lang-en="NOC / SOC Staff">Staf NOC / SOC Kampus</h4>
                    <p class="role-desc" data-lang-id="Tingkatkan kapabilitas deteksi lalu lintas anomali, manajemen kerentanan server SIAKAD, dan triase alert keamanan secara proaktif." data-lang-en="Enhance anomaly traffic detection, academic server vulnerability management, and proactive security alert triage.">
                        Tingkatkan kapabilitas deteksi lalu lintas anomali, manajemen kerentanan server SIAKAD, dan triase alert keamanan secara proaktif.
                    </p>
                </div>

                <div class="role-card">
                    <div class="role-icon"><i class="fa-solid fa-shield-virus"></i></div>
                    <h4 class="role-title" data-lang-id="Tim CSIRT Kampus (TTIS)" data-lang-en="University CSIRTs">Tim CSIRT Kampus (TTIS)</h4>
                    <p class="role-desc" data-lang-id="Mantapkan alur penanganan insiden sesuai regulasi BSSN, pelajari perumusan advisori keamanan, dan koordinasikan krisis nasional." data-lang-en="Solidify incident handling workflows compliant with BSSN regulations, formulate security advisories, and coordinate crisis drills.">
                        Mantapkan alur penanganan insiden sesuai regulasi BSSN, pelajari perumusan advisori keamanan, dan koordinasikan krisis nasional.
                    </p>
                </div>
            </div>
        </section>

        <!-- Big Impact CTA Section (Exact User Requested Button: "Start Your Journey Today") -->
        <section class="learning-cta-banner">
            <h2 class="cta-banner-title" data-lang-id="Siap Memulai Perjalanan Kesiapsiagaan Siber Anda?" data-lang-en="Ready to Start Your Cybersecurity Journey?">
                Siap Memulai Perjalanan Kesiapsiagaan Siber Anda?
            </h2>
            <p class="cta-banner-desc" data-lang-id="Jangan tunggu hingga institusi Anda menjadi korban insiden siber berikutnya. Akses seluruh materi kurikulum modular, hands-on cloud labs, dan gladi cyber range resmi sekarang juga di platform Learn ACAD-CSIRT." data-lang-en="Do not wait until your institution becomes the next cyber incident victim. Access all modular curricula, hands-on cloud labs, and official cyber range drills right now on Learn ACAD-CSIRT.">
                Jangan tunggu hingga institusi Anda menjadi korban insiden siber berikutnya. Akses seluruh materi kurikulum modular, hands-on cloud labs, dan gladi cyber range resmi sekarang juga di platform Learn ACAD-CSIRT.
            </p>
            <div>
                <a href="https://learn.acad-csirt.org/" target="_blank" rel="noopener noreferrer" class="cta-banner-btn" id="btnBannerStartJourney">
                    <span data-lang-id="Start Your Journey Today" data-lang-en="Start Your Journey Today">Start Your Journey Today</span>
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>
            </div>
            <div class="cta-banner-meta">
                <i class="fa-solid fa-link"></i>
                <span data-lang-id="Portal Resmi LMS ACAD-CSIRT: " data-lang-en="Official ACAD-CSIRT LMS Portal: ">Portal Resmi LMS ACAD-CSIRT: </span>
                <a href="https://learn.acad-csirt.org/" target="_blank" rel="noopener noreferrer">https://learn.acad-csirt.org/</a>
            </div>
        </section>

    </div>
</main>

<script id="learningNavScript">
document.addEventListener('DOMContentLoaded', function() {
    var mobileToggle = document.getElementById('homeMobileToggle');
    var mobileDrawer = document.getElementById('homeMobileDrawer');
    if (mobileToggle && mobileDrawer) {
        mobileToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            mobileDrawer.classList.toggle('open');
        });
        document.addEventListener('click', function(e) {
            if (!mobileDrawer.contains(e.target) && !mobileToggle.contains(e.target)) {
                mobileDrawer.classList.remove('open');
            }
        });
    }
});
</script>

<?php
get_template_part( 'inc/acadcsirt-footer' );

add_filter( 'enable_hfe_render_footer', '__return_false', 999 );
add_filter( 'hfe_footer_enabled', '__return_false', 999 );
get_footer();
?>
