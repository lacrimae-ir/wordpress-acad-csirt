<?php
/**
 * Template Name: ACAD-CSIRT Services & 4 Pillars
 * Template Post Type: page
 *
 * Halaman Detail 4 Pilar Layanan Unggulan ACAD-CSIRT Indonesia
 * (ASOC, COORDINATING, ADVISORIES, SECURITY ASSESMENT)
 * Dilengkapi Sistem Expandable Interactive Accordion Stack Sesuai Wireframe Desain.
 *
 * @package Inotek
 */

// Suppress legacy Header Footer Elementor templates
add_filter( 'enable_hfe_render_header', '__return_false', 999 );
add_filter( 'hfe_header_enabled', '__return_false', 999 );
get_header();

$theme_assets_uri = get_stylesheet_directory_uri();
$asset_ver = '3.5.' . time();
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
   Dedicated Services & 4 Pillars Expandable Stack Styling
   ============================================================================= */

:root {
    --asoc-color: #38BDF8;
    --coord-color: #EF4444;
    --adv-color: #F59E0B;
    --sec-color: #10B981;
}

.services-page-wrap {
    min-height: 100vh;
    background-color: var(--csirt-bg-obsidian, #07090E);
    color: var(--csirt-text-light, #E2E8F0);
    padding-top: 130px;
    padding-bottom: 100px;
    position: relative;
    overflow: hidden;
}

html[data-theme="light"] .services-page-wrap {
    background-color: #F8FAFC;
    color: #1E293B;
}

/* Background Atmosphere Gradients */
.services-page-wrap::before {
    content: '';
    position: absolute;
    top: 0;
    left: 20%;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(56, 189, 248, 0.08) 0%, rgba(224, 99, 65, 0.05) 50%, transparent 70%);
    pointer-events: none;
    z-index: 0;
}

.services-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
    position: relative;
    z-index: 1;
}

/* Breadcrumb & Navigation Back */
.services-breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    font-family: var(--font-mono, monospace);
    font-size: 0.82rem;
    color: var(--csirt-text-muted, #94A3B8);
    margin-bottom: 24px;
}

.services-breadcrumb a {
    color: var(--csirt-text-muted, #94A3B8);
    text-decoration: none;
    transition: color 0.2s ease;
}

.services-breadcrumb a:hover {
    color: var(--csirt-terracotta-bright, #E06341);
}

.services-breadcrumb .separator {
    opacity: 0.5;
}

.services-breadcrumb .current {
    color: var(--csirt-terracotta-bright, #E06341);
    font-weight: 600;
}

/* Page Hero Header */
.services-hero-header {
    margin-bottom: 48px;
    max-width: 900px;
}

.services-main-title {
    font-size: clamp(2rem, 4vw, 3.1rem);
    font-weight: 800;
    line-height: 1.2;
    color: #FFFFFF;
    margin-bottom: 16px;
    letter-spacing: -0.02em;
}

html[data-theme="light"] .services-main-title {
    color: #0F172A;
}

.services-main-desc {
    font-size: 1.1rem;
    line-height: 1.7;
    color: #94A3B8;
    margin-bottom: 28px;
}

html[data-theme="light"] .services-main-desc {
    color: #475569;
}

/* Quick Jump Pill Navigation */
.pillar-quick-nav {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 40px;
}

.pillar-tab-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    background: rgba(15, 23, 42, 0.75);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    color: #CBD5E1;
    font-family: var(--font-mono, monospace);
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    backdrop-filter: blur(10px);
}

html[data-theme="light"] .pillar-tab-btn {
    background: #FFFFFF;
    border-color: #E2E8F0;
    color: #475569;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
}

.pillar-tab-btn:hover {
    border-color: var(--tab-accent, #38BDF8);
    color: #FFFFFF;
    transform: translateY(-2px);
}

html[data-theme="light"] .pillar-tab-btn:hover {
    color: #0F172A;
}

.pillar-tab-btn.active {
    background: rgba(15, 23, 42, 0.95);
    border-color: var(--tab-accent, #38BDF8);
    color: #FFFFFF;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4), 0 0 15px rgba(56, 189, 248, 0.2);
}

html[data-theme="light"] .pillar-tab-btn.active {
    background: #F1F5F9;
    border-color: var(--tab-accent, #38BDF8);
    color: #0F172A;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
}

.pillar-tab-btn .tab-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--tab-accent, #38BDF8);
}

/* =============================================================================
   Expandable Stack Component (Wireframe Layout)
   ============================================================================= */

.pillar-expandable-stack {
    display: flex;
    flex-direction: column;
    gap: 20px;
    margin-bottom: 60px;
}

.pillar-stack-item {
    background: rgba(15, 23, 42, 0.7);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 16px;
    overflow: hidden;
    transition: border-color 0.35s ease, box-shadow 0.35s ease, background 0.35s ease;
    backdrop-filter: blur(12px);
}

html[data-theme="light"] .pillar-stack-item {
    background: #FFFFFF;
    border-color: #E2E8F0;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
}

/* Specific Accent Variables */
.pillar-stack-item[data-pillar="pilar-1"] { --item-accent: var(--asoc-color); }
.pillar-stack-item[data-pillar="pilar-2"] { --item-accent: var(--coord-color); }
.pillar-stack-item[data-pillar="pilar-3"] { --item-accent: var(--adv-color); }
.pillar-stack-item[data-pillar="pilar-4"] { --item-accent: var(--sec-color); }

/* Collapsed Header Bar (Clickable) */
.pillar-stack-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 22px 28px;
    cursor: pointer;
    user-select: none;
    transition: background 0.25s ease, padding 0.25s ease;
    position: relative;
}

.pillar-stack-header:hover {
    background: rgba(255, 255, 255, 0.02);
}

html[data-theme="light"] .pillar-stack-header:hover {
    background: #F8FAFC;
}

.pillar-stack-header::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;
    background: var(--item-accent);
    opacity: 0.35;
    transition: opacity 0.3s ease, width 0.3s ease;
}

.pillar-stack-item.active .pillar-stack-header::before {
    opacity: 1;
    width: 6px;
}

.pillar-header-left {
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.pillar-badge-box {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    border-radius: 8px;
    font-family: var(--font-mono, monospace);
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: var(--item-accent);
}

html[data-theme="light"] .pillar-badge-box {
    background: rgba(0, 0, 0, 0.04);
    border-color: rgba(0, 0, 0, 0.08);
}

.pillar-stack-title {
    font-size: 1.35rem;
    font-weight: 800;
    color: #FFFFFF;
    letter-spacing: 0.02em;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 12px;
}

html[data-theme="light"] .pillar-stack-title {
    color: #0F172A;
}

.pillar-subtitle-tag {
    font-size: 0.9rem;
    color: #94A3B8;
    font-weight: 400;
    display: inline-block;
}

html[data-theme="light"] .pillar-subtitle-tag {
    color: #64748B;
}

.pillar-header-right {
    display: flex;
    align-items: center;
    gap: 16px;
}

.pillar-toggle-indicator {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #CBD5E1;
    font-size: 0.9rem;
    transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
}

html[data-theme="light"] .pillar-toggle-indicator {
    background: #F1F5F9;
    border-color: #E2E8F0;
    color: #475569;
}

.pillar-stack-item:hover .pillar-toggle-indicator {
    border-color: var(--item-accent);
    color: var(--item-accent);
}

.pillar-stack-item.active .pillar-toggle-indicator {
    transform: rotate(180deg);
    background: var(--item-accent);
    border-color: var(--item-accent);
    color: #0B0F19;
    box-shadow: 0 0 16px rgba(56, 189, 248, 0.3);
}

/* Active Highlight Border & Glow */
.pillar-stack-item.active {
    border-color: rgba(255, 255, 255, 0.2);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4), 0 0 25px rgba(56, 189, 248, 0.06);
}

html[data-theme="light"] .pillar-stack-item.active {
    border-color: #CBD5E1;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.06);
}

/* Expandable Content Area */
.pillar-stack-body {
    max-height: 0;
    opacity: 0;
    visibility: hidden;
    overflow: hidden;
    transition: max-height 0.45s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.35s ease, visibility 0.35s ease;
}

.pillar-stack-item.active .pillar-stack-body {
    max-height: 2500px;
    opacity: 1;
    visibility: visible;
}

.pillar-body-inner {
    padding: 0 28px 32px;
    border-top: 1px solid rgba(255, 255, 255, 0.06);
}

html[data-theme="light"] .pillar-body-inner {
    border-top-color: #F1F5F9;
}

/* Pillar Image Placeholder Banner */
.pillar-card-image-wrap {
    width: 100%;
    aspect-ratio: 21 / 9;
    min-height: 180px;
    max-height: 280px;
    border-radius: 14px;
    overflow: hidden;
    margin-bottom: 24px;
    position: relative;
    background: rgba(255, 255, 255, 0.03);
    border: 1.5px dashed rgba(255, 255, 255, 0.16);
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    box-sizing: border-box;
}

.pillar-stack-item:hover .pillar-card-image-wrap {
    border-color: var(--item-accent, #E06341);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.28);
}

.pillar-image-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.045) 0%, rgba(255, 255, 255, 0.015) 100%);
    padding: 24px;
    box-sizing: border-box;
    text-align: center;
    user-select: none;
    transition: all 0.3s ease;
}

.placeholder-inner {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.placeholder-icon {
    font-size: 2.2rem;
    color: var(--item-accent, #94A3B8);
    opacity: 0.85;
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

.pillar-stack-item:hover .placeholder-icon {
    transform: scale(1.1);
}

.placeholder-text {
    font-family: inherit;
    font-size: 0.9rem;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #94A3B8;
    transition: color 0.3s ease;
}

.pillar-stack-item:hover .placeholder-text {
    color: #FFFFFF;
}

/* Light Mode Support */
html[data-theme="light"] .pillar-card-image-wrap {
    background: #F8EDED;
    border: 1.5px dashed #DDC5C5;
}

html[data-theme="light"] .pillar-stack-item:hover .pillar-card-image-wrap {
    border-color: var(--item-accent, #E06341);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
}

html[data-theme="light"] .pillar-image-placeholder {
    background: linear-gradient(135deg, #FAF0F0 0%, #F4E8E8 100%);
}

html[data-theme="light"] .placeholder-text {
    color: #4A4A4A;
}

html[data-theme="light"] .pillar-stack-item:hover .placeholder-text {
    color: #111827;
}

/* Real image support */
.pillar-card-image-wrap:has(img) {
    border-style: solid;
    border-color: rgba(255, 255, 255, 0.12);
}
html[data-theme="light"] .pillar-card-image-wrap:has(img) {
    border-color: rgba(0, 0, 0, 0.08);
}
.pillar-card-image-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    border-radius: 12px;
}

/* Detail Section Grid inside expanded card */
.pillar-overview-box {
    padding-top: 24px;
    margin-bottom: 32px;
}

.pillar-long-desc {
    font-size: 1.05rem;
    line-height: 1.8;
    color: #CBD5E1;
    margin-bottom: 24px;
}

html[data-theme="light"] .pillar-long-desc {
    color: #334155;
}

/* 4 Capabilities Grid */
.pillar-features-subgrid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 32px;
}

@media (max-width: 768px) {
    .pillar-features-subgrid {
        grid-template-columns: 1fr;
    }
}

.subfeature-card {
    background: rgba(0, 0, 0, 0.35);
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 12px;
    padding: 20px;
    display: flex;
    gap: 16px;
    transition: transform 0.2s ease, border-color 0.2s ease;
}

html[data-theme="light"] .subfeature-card {
    background: #F8FAFC;
    border-color: #E2E8F0;
}

.subfeature-card:hover {
    border-color: var(--item-accent);
    transform: translateY(-2px);
}

.subfeature-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: var(--item-accent);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.15rem;
    flex-shrink: 0;
}

html[data-theme="light"] .subfeature-icon {
    background: #FFFFFF;
    border-color: #E2E8F0;
}

.subfeature-content h4 {
    font-size: 1.05rem;
    font-weight: 700;
    color: #FFFFFF;
    margin-bottom: 6px;
}

html[data-theme="light"] .subfeature-content h4 {
    color: #0F172A;
}

.subfeature-content p {
    font-size: 0.88rem;
    line-height: 1.6;
    color: #94A3B8;
    margin: 0;
}

html[data-theme="light"] .subfeature-content p {
    color: #64748B;
}

/* Specs & Metadata Bar */
.pillar-meta-row {
    background: rgba(0, 0, 0, 0.25);
    border: 1px dashed rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    padding: 16px 20px;
    display: flex;
    flex-wrap: wrap;
    gap: 24px;
    margin-bottom: 28px;
    align-items: center;
}

html[data-theme="light"] .pillar-meta-row {
    background: #F1F5F9;
    border-color: #CBD5E1;
}

.meta-spec-item {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.86rem;
}

.meta-spec-item .meta-label {
    color: #94A3B8;
    font-family: var(--font-mono, monospace);
    font-size: 0.78rem;
}

html[data-theme="light"] .meta-spec-item .meta-label {
    color: #64748B;
}

.meta-spec-item .meta-val {
    color: #F1F5F9;
    font-weight: 600;
}

html[data-theme="light"] .meta-spec-item .meta-val {
    color: #0F172A;
}

/* Action CTA Footer inside pillar */
.pillar-footer-action {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    padding-top: 16px;
    border-top: 1px solid rgba(255, 255, 255, 0.06);
}

html[data-theme="light"] .pillar-footer-action {
    border-top-color: #E2E8F0;
}

.pillar-action-left {
    font-size: 0.88rem;
    color: #94A3B8;
    display: flex;
    align-items: center;
    gap: 8px;
}

.pillar-action-btns {
    display: flex;
    align-items: center;
    gap: 12px;
}

.btn-pillar-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 22px;
    background: var(--item-accent);
    color: #07090E;
    font-family: var(--font-heading, sans-serif);
    font-weight: 700;
    font-size: 0.9rem;
    border-radius: 10px;
    text-decoration: none;
    transition: all 0.2s ease;
}

.btn-pillar-primary:hover {
    filter: brightness(1.15);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
    color: #07090E;
}

.btn-pillar-secondary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    background: transparent;
    border: 1px solid rgba(255, 255, 255, 0.15);
    color: #CBD5E1;
    font-family: var(--font-heading, sans-serif);
    font-weight: 600;
    font-size: 0.9rem;
    border-radius: 10px;
    text-decoration: none;
    transition: all 0.2s ease;
}

html[data-theme="light"] .btn-pillar-secondary {
    border-color: #CBD5E1;
    color: #334155;
}

.btn-pillar-secondary:hover {
    border-color: var(--item-accent);
    color: #FFFFFF;
}

html[data-theme="light"] .btn-pillar-secondary:hover {
    color: #0F172A;
    background: #F1F5F9;
}

/* Bottom Consortium Support Banner */
.services-footer-banner {
    background: linear-gradient(135deg, rgba(15, 23, 42, 0.95), rgba(7, 9, 14, 0.95));
    border: 1px solid rgba(224, 99, 65, 0.25);
    border-radius: 16px;
    padding: 36px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 24px;
    position: relative;
    overflow: hidden;
}

html[data-theme="light"] .services-footer-banner {
    background: #FFFFFF;
    border-color: rgba(224, 99, 65, 0.3);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
}

.banner-text h3 {
    font-size: 1.4rem;
    font-weight: 800;
    color: #FFFFFF;
    margin-bottom: 8px;
}

html[data-theme="light"] .banner-text h3 {
    color: #0F172A;
}

.banner-text p {
    font-size: 0.95rem;
    color: #94A3B8;
    margin: 0;
    max-width: 650px;
}

html[data-theme="light"] .banner-text p {
    color: #475569;
}

.banner-cta .btn-org-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 26px;
    background: var(--csirt-terracotta-bright, #E06341);
    color: #FFFFFF;
    font-weight: 700;
    border-radius: 10px;
    text-decoration: none;
    transition: all 0.25s ease;
}

.banner-cta .btn-org-primary:hover {
    background: #D45330;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(224, 99, 65, 0.35);
}
</style>

<!-- Island Header Navbar -->
<?php get_template_part( 'inc/island-navbar' ); ?>

<div class="services-page-wrap">
    <div class="services-container">
        
        <!-- Breadcrumb Navigation -->
        <nav class="services-breadcrumb" aria-label="Breadcrumb">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><i class="fa-solid fa-house"></i> <span data-lang-id="Beranda" data-lang-en="Home">Beranda</span></a>
            <span class="separator">/</span>
            <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>"><span data-lang-id="Layanan" data-lang-en="Services">Layanan</span></a>
            <span class="separator">/</span>
            <span class="current" data-lang-id="Detail 4 Pilar" data-lang-en="4 Pillars Detail">Detail 4 Pilar</span>
        </nav>

        <!-- Hero Header -->
        <header class="services-hero-header">
            <h1 class="services-main-title" data-lang-id="4 Pilar Layanan Unggulan ACAD-CSIRT" data-lang-en="ACAD-CSIRT 4 Core Service Pillars">
                4 Pilar Layanan Unggulan ACAD-CSIRT
            </h1>
            <p class="services-main-desc" data-lang-id="Arsitektur pertahanan siber akademik terpadu yang dirancang khusus bagi pendidikan tinggi Indonesia: Mulai dari monitoring 24/7 Security Operations Center (ASOC), koordinasi penanggulangan insiden darurat, buletin intelijen ancaman mutakhir, hingga asesmen pengujian penetrasi berkala." data-lang-en="An integrated academic cyber defense architecture engineered specifically for Indonesian higher education: Spanning 24/7 Security Operations Center (ASOC) monitoring, emergency incident response coordination, actionable threat intelligence bulletins, and rigorous vulnerability assessments.">
                Arsitektur pertahanan siber akademik terpadu yang dirancang khusus bagi pendidikan tinggi Indonesia: Mulai dari monitoring 24/7 Security Operations Center (ASOC), koordinasi penanggulangan insiden darurat, buletin intelijen ancaman mutakhir, hingga asesmen pengujian penetrasi berkala.
            </p>

            <!-- Quick Jump Tab Bar -->
            <div class="pillar-quick-nav">
                <button type="button" class="pillar-tab-btn active" data-target-pillar="pilar-1" style="--tab-accent: var(--asoc-color);">
                    <span class="tab-dot"></span>
                    <span>01. ASOC</span>
                </button>
                <button type="button" class="pillar-tab-btn" data-target-pillar="pilar-2" style="--tab-accent: var(--coord-color);">
                    <span class="tab-dot"></span>
                    <span>02. COORDINATING CENTER</span>
                </button>
                <button type="button" class="pillar-tab-btn" data-target-pillar="pilar-3" style="--tab-accent: var(--adv-color);">
                    <span class="tab-dot"></span>
                    <span>03. ADVISORIES</span>
                </button>
                <button type="button" class="pillar-tab-btn" data-target-pillar="pilar-4" style="--tab-accent: var(--sec-color);">
                    <span class="tab-dot"></span>
                    <span>04. SECURITY ASSESMENT</span>
                </button>
            </div>
        </header>

        <!-- =====================================================================
             Interactive Expandable Stack (Accordion Wireframe)
             ===================================================================== -->
        <main class="pillar-expandable-stack" id="pillarAccordionContainer">

            <!-- =================================================================
                 PILAR 1: ASOC (DEFAULT EXPANDED ON PAGE LOAD)
                 ================================================================= -->
            <article class="pillar-stack-item active" id="pilar-1" data-pillar="pilar-1" role="region" aria-expanded="true">
                <div class="pillar-stack-header" onclick="togglePillar('pilar-1')" role="button" tabindex="0">
                    <div class="pillar-header-left">
                        <div class="pillar-badge-box">
                            <i class="fa-solid fa-network-wired"></i>
                            <span>PILAR 1</span>
                        </div>
                        <h2 class="pillar-stack-title">
                            ASOC
                            <span class="pillar-subtitle-tag" data-lang-id="• Academic Security Operations Center" data-lang-en="• Academic Security Operations Center">• Academic Security Operations Center</span>
                        </h2>
                    </div>
                    <div class="pillar-header-right">
                        <div class="pillar-toggle-indicator">
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                    </div>
                </div>

                <div class="pillar-stack-body">
                    <div class="pillar-body-inner">
                        <div class="pillar-overview-box">
                            <div class="pillar-card-image-wrap pillar-detail-image-wrap">
                                <img src="<?php echo esc_url( acadcsirt_asset_url( 'service-asoc-operations-center.png' ) ); ?>" alt="ASOC - Integrated Academic Security Operations Center" class="pillar-card-img" loading="lazy" />
                            </div>
                            <p class="pillar-long-desc" data-lang-id="Layanan Academic Security Operations Center (ASOC) merupakan pusat operasi keamanan siber terdistribusi yang dibangun untuk memantau lalu lintas data jaringan kampus secara kontinu 24/7. Dengan integrasi sensor honeynet terdistribusi, telemetri log SIEM, serta algoritma deteksi kecerdasan buatan, ASOC mampu mengenali upaya intrusi, anomali lalu lintas, dan serangan eksfiltrasi data sebelum melumpuhkan sistem operasional akademik." data-lang-en="The Academic Security Operations Center (ASOC) is a distributed cyber operations hub engineered to continuously monitor campus network traffic 24/7. Through distributed campus honeynet sensors, SIEM log telemetry, and AI-driven anomaly detection algorithms, ASOC identifies intrusions, volumetric anomalies, and data exfiltration attempts before academic operational systems are disrupted.">
                                Layanan Academic Security Operations Center (ASOC) merupakan pusat operasi keamanan siber terdistribusi yang dibangun untuk memantau lalu lintas data jaringan kampus secara kontinu 24/7. Dengan integrasi sensor honeynet terdistribusi, telemetri log SIEM, serta algoritma deteksi kecerdasan buatan, ASOC mampu mengenali upaya intrusi, anomali lalu lintas, dan serangan eksfiltrasi data sebelum melumpuhkan sistem operasional akademik.
                            </p>

                            <!-- Sub-features 4 Cards -->
                            <div class="pillar-features-subgrid">
                                <div class="subfeature-card">
                                    <div class="subfeature-icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
                                    <div class="subfeature-content">
                                        <h4 data-lang-id="24/7 Continuous Threat Monitoring" data-lang-en="24/7 Continuous Threat Monitoring">24/7 Continuous Threat Monitoring</h4>
                                        <p data-lang-id="Pemantauan telemetri jaringan, firewall, DNS, dan akses server kampus secara waktu nyata tanpa henti guna mendeteksi ancaman sedini mungkin." data-lang-en="Real-time monitoring of campus network telemetry, firewalls, DNS queries, and server access to catch emerging threats instantaneously.">
                                            Pemantauan telemetri jaringan, firewall, DNS, dan akses server kampus secara waktu nyata tanpa henti guna mendeteksi ancaman sedini mungkin.
                                        </p>
                                    </div>
                                </div>

                                <div class="subfeature-card">
                                    <div class="subfeature-icon"><i class="fa-solid fa-spider"></i></div>
                                    <div class="subfeature-content">
                                        <h4 data-lang-id="Jaringan Sensor Honeynet Terdistribusi" data-lang-en="Distributed Campus Honeynet Sensors">Jaringan Sensor Honeynet Terdistribusi</h4>
                                        <p data-lang-id="Pemasangan node jebakan (honeypot) di berbagai titik jaringan perguruan tinggi untuk mempelajari taktik penyerang dan mengumpulkan data signature malware lokal." data-lang-en="Deployment of decoy honeypot nodes across university networks to study adversary techniques and harvest indigenous malware signatures.">
                                            Pemasangan node jebakan (honeypot) di berbagai titik jaringan perguruan tinggi untuk mempelajari taktik penyerang dan mengumpulkan data signature malware lokal.
                                        </p>
                                    </div>
                                </div>

                                <div class="subfeature-card">
                                    <div class="subfeature-icon"><i class="fa-solid fa-cubes-stacked"></i></div>
                                    <div class="subfeature-content">
                                        <h4 data-lang-id="Blueprint Modular SOC Pendidikan Tinggi" data-lang-en="Higher-Ed Modular SOC Blueprint">Blueprint Modular SOC Pendidikan Tinggi</h4>
                                        <p data-lang-id="Standarisasi arsitektur open-source SIEM/SOAR yang dapat diimplementasikan secara bertahap sesuai kapasitas sumber daya dan anggaran masing-masing universitas." data-lang-en="Standardized open-source SIEM/SOAR architecture designed to be phased in according to institutional resource and budget availability.">
                                            Standarisasi arsitektur open-source SIEM/SOAR yang dapat diimplementasikan secara bertahap sesuai kapasitas sumber daya dan anggaran masing-masing universitas.
                                        </p>
                                    </div>
                                </div>

                                <div class="subfeature-card">
                                    <div class="subfeature-icon"><i class="fa-solid fa-crosshairs"></i></div>
                                    <div class="subfeature-content">
                                        <h4 data-lang-id="Threat Hunting &amp; Log Analytics" data-lang-en="Threat Hunting &amp; Log Analytics">Threat Hunting &amp; Log Analytics</h4>
                                        <p data-lang-id="Pencarian proaktif terhadap ancaman tersembunyi (APT) melalui korelasi log multivariat dan analitik tingkah laku pengguna (UEBA)." data-lang-en="Proactive detection of evasive advanced persistent threats (APTs) via multivariate log correlation and user behavior analytics.">
                                            Pencarian proaktif terhadap ancaman tersembunyi (APT) melalui korelasi log multivariat dan analitik tingkah laku pengguna (UEBA).
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Meta Specifications -->
                            <div class="pillar-meta-row">
                                <div class="meta-spec-item">
                                    <span class="meta-label">TARGET MTTD:</span>
                                    <span class="meta-val">&lt; 15 Menit</span>
                                </div>
                                <div class="meta-spec-item">
                                    <span class="meta-label">PROTOKOL LOG:</span>
                                    <span class="meta-val">Syslog, NetFlow, Suricata, Wazuh</span>
                                </div>
                                <div class="meta-spec-item">
                                    <span class="meta-label">STANDARISASI:</span>
                                    <span class="meta-val">RFC 2350 • BSSN SOC Guideline</span>
                                </div>
                                <div class="meta-spec-item">
                                    <span class="meta-label">MODEL KERJA:</span>
                                    <span class="meta-val">Federated Academic SOC</span>
                                </div>
                            </div>

                            <!-- Action CTA -->
                            <div class="pillar-footer-action">
                                <div class="pillar-action-left">
                                    <i class="fa-solid fa-circle-check" style="color: var(--asoc-color);"></i>
                                    <span data-lang-id="Terbuka untuk seluruh Perguruan Tinggi Negeri &amp; Swasta di Indonesia." data-lang-en="Open to all Indonesian state and private higher education institutions.">Terbuka untuk seluruh Perguruan Tinggi Negeri &amp; Swasta di Indonesia.</span>
                                </div>
                                <div class="pillar-action-btns">
                                    <a href="https://asoc.acad-csirt.org/" class="btn-pillar-primary" target="_blank" rel="noopener noreferrer">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                        <span data-lang-id="View our ASOC services" data-lang-en="View our ASOC services">View our ASOC services</span>
                                    </a>
                                    <a href="<?php echo esc_url( home_url( '/riset/' ) ); ?>" class="btn-pillar-secondary">
                                        <i class="fa-solid fa-file-lines"></i>
                                        <span data-lang-id="Riset Blueprint SOC" data-lang-en="SOC Blueprint Research">Riset Blueprint SOC</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </article>


            <!-- =================================================================
                 PILAR 2: COORDINATING CENTER (COLLAPSED BY DEFAULT)
                 ================================================================= -->
            <article class="pillar-stack-item" id="pilar-2" data-pillar="pilar-2" role="region" aria-expanded="false">
                <div class="pillar-stack-header" onclick="togglePillar('pilar-2')" role="button" tabindex="0">
                    <div class="pillar-header-left">
                        <div class="pillar-badge-box">
                            <i class="fa-solid fa-shield-virus"></i>
                            <span>PILAR 2</span>
                        </div>
                        <h2 class="pillar-stack-title">
                            COORDINATING CENTER
                            <span class="pillar-subtitle-tag" data-lang-id="• Koordinasi Tanggap Insiden &amp; Eskalasi Sektoral" data-lang-en="• Incident Response Coordination &amp; Sectoral Escalation">• Koordinasi Tanggap Insiden &amp; Eskalasi Sektoral</span>
                        </h2>
                    </div>
                    <div class="pillar-header-right">
                        <div class="pillar-toggle-indicator">
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                    </div>
                </div>

                <div class="pillar-stack-body">
                    <div class="pillar-body-inner">
                        <div class="pillar-overview-box">
                            <div class="pillar-card-image-wrap pillar-detail-image-wrap">
                                <div class="pillar-image-placeholder">
                                    <div class="placeholder-inner">
                                        <i class="fa-regular fa-image placeholder-icon"></i>
                                        <span class="placeholder-text">IMAGE PLACEHOLDER</span>
                                    </div>
                                </div>
                            </div>
                            <p class="pillar-long-desc" data-lang-id="Layanan COORDINATING CENTER berfungsi sebagai pusat kendali dan asistensi darurat saat kampus mengalami insiden siber kritis seperti serangan ransomware, web defacement pada portal akademik, kebocoran data mahasiswa, hingga kompromi kredensial admin. ACAD-CSIRT memfasilitasi penahanan cepat (containment), isolasi jaringan, preservasi forensik digital, serta pelaporan resmi berjenjang ke CSIRT Sektoral Pendidikan dan BSSN." data-lang-en="The COORDINATING CENTER service operates as the command and emergency triage hub when universities face critical incidents like ransomware deployments, student portal web defacements, academic data breaches, and administrator account compromises. ACAD-CSIRT facilitates rapid containment, network isolation, forensic preservation, and structured escalation to the Sectoral CSIRT and BSSN.">
                                Layanan COORDINATING CENTER berfungsi sebagai pusat kendali dan asistensi darurat saat kampus mengalami insiden siber kritis seperti serangan ransomware, web defacement pada portal akademik, kebocoran data mahasiswa, hingga kompromi kredensial admin. ACAD-CSIRT memfasilitasi penahanan cepat (containment), isolasi jaringan, preservasi forensik digital, serta pelaporan resmi berjenjang ke CSIRT Sektoral Pendidikan dan BSSN.
                            </p>

                            <!-- Sub-features 4 Cards -->
                            <div class="pillar-features-subgrid">
                                <div class="subfeature-card">
                                    <div class="subfeature-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                                    <div class="subfeature-content">
                                        <h4 data-lang-id="Triage Insiden Siber Cepat" data-lang-en="Rapid Cyber Incident Triage">Triage Insiden Siber Cepat</h4>
                                        <p data-lang-id="Klasifikasi tingkat keparahan insiden (&lt; 15 menit) dan aktivasi protokol tanggap darurat sesuai taksonomi insiden siber nasional." data-lang-en="Rapid severity classification (< 15 mins) and emergency playbook activation following national incident taxonomy.">
                                            Klasifikasi tingkat keparahan insiden (&lt; 15 menit) dan aktivasi protokol tanggap darurat sesuai taksonomi insiden siber nasional.
                                        </p>
                                    </div>
                                </div>

                                <div class="subfeature-card">
                                    <div class="subfeature-icon"><i class="fa-solid fa-network-wired"></i></div>
                                    <div class="subfeature-content">
                                        <h4 data-lang-id="Isolasi Subnet &amp; Pemutusan C2" data-lang-en="Subnet Isolation &amp; C2 Severance">Isolasi Subnet &amp; Pemutusan C2</h4>
                                        <p data-lang-id="Panduan taktis pemutusan kanal Command and Control (C2) botnet/malware dan karantina segmen jaringan yang terinfeksi." data-lang-en="Tactical guidance to sever malware Command and Control (C2) channels and quarantine infected academic subnets.">
                                            Panduan taktis pemutusan kanal Command and Control (C2) botnet/malware dan karantina segmen jaringan yang terinfeksi.
                                        </p>
                                    </div>
                                </div>

                                <div class="subfeature-card">
                                    <div class="subfeature-icon"><i class="fa-solid fa-fingerprint"></i></div>
                                    <div class="subfeature-content">
                                        <h4 data-lang-id="Preservasi Bukti Digital Forensik" data-lang-en="Digital Forensics Evidence Preservation">Preservasi Bukti Digital Forensik</h4>
                                        <p data-lang-id="Prosedur penanganan artefak memori dump, disk image, dan log server sesuai standar chain of custody untuk kepentingan audit dan investigasi hukum." data-lang-en="Structured disk/memory artifact acquisition adhering to chain-of-custody standards for legal and post-incident investigation.">
                                            Prosedur penanganan artefak memori dump, disk image, dan log server sesuai standar chain of custody untuk kepentingan audit dan investigasi hukum.
                                        </p>
                                    </div>
                                </div>

                                <div class="subfeature-card">
                                    <div class="subfeature-icon"><i class="fa-solid fa-building-shield"></i></div>
                                    <div class="subfeature-content">
                                        <h4 data-lang-id="Koordinasi Eskalasi Sektoral BSSN" data-lang-en="BSSN Sectoral Escalation Coordination">Koordinasi Eskalasi Sektoral BSSN</h4>
                                        <p data-lang-id="Jalur penghubung resmi ke Badan Siber dan Sandi Negara (BSSN) untuk eskalasi insiden berstatus ancaman infrastruktur kritis." data-lang-en="Official escalation conduit to the National Cyber and Crypto Agency (BSSN) for critical infrastructure-level emergencies.">
                                            Jalur penghubung resmi ke Badan Siber dan Sandi Negara (BSSN) untuk eskalasi insiden berstatus ancaman infrastruktur kritis.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Meta Specifications -->
                            <div class="pillar-meta-row">
                                <div class="meta-spec-item">
                                    <span class="meta-label">HOTLINE DARURAT:</span>
                                    <span class="meta-val">24/7 Siaga Tanggap</span>
                                </div>
                                <div class="meta-spec-item">
                                    <span class="meta-label">ENKRIPSI KOMUNIKASI:</span>
                                    <span class="meta-val">PGP Encrypted Mail • Secure Bridge</span>
                                </div>
                                <div class="meta-spec-item">
                                    <span class="meta-label">ALUR PENANGANAN:</span>
                                    <span class="meta-val">NIST SP 800-61 Rev. 2 Framework</span>
                                </div>
                            </div>

                            <!-- Action CTA -->
                            <div class="pillar-footer-action">
                                <div class="pillar-action-left">
                                    <i class="fa-solid fa-triangle-exclamation" style="color: var(--coord-color);"></i>
                                    <span data-lang-id="Mengalami insiden aktif? Laporkan segera ke tim respon tanggap." data-lang-en="Experiencing an active incident? Submit an emergency report immediately.">Mengalami insiden aktif? Laporkan segera ke tim respon tanggap.</span>
                                </div>
                                <div class="pillar-action-btns">
                                    <a href="<?php echo esc_url( home_url( '/lapor-insiden/' ) ); ?>" class="btn-pillar-primary">
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                        <span data-lang-id="Lapor Insiden Siber" data-lang-en="Report Cyber Incident">Lapor Insiden Siber</span>
                                    </a>
                                    <a href="<?php echo esc_url( home_url( '/#workflow' ) ); ?>" class="btn-pillar-secondary">
                                        <i class="fa-solid fa-diagram-project"></i>
                                        <span data-lang-id="Lihat Alur Kerja Insiden" data-lang-en="View Incident Workflow">Lihat Alur Kerja Insiden</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </article>


            <!-- =================================================================
                 PILAR 3: ADVISORIES (COLLAPSED BY DEFAULT)
                 ================================================================= -->
            <article class="pillar-stack-item" id="pilar-3" data-pillar="pilar-3" role="region" aria-expanded="false">
                <div class="pillar-stack-header" onclick="togglePillar('pilar-3')" role="button" tabindex="0">
                    <div class="pillar-header-left">
                        <div class="pillar-badge-box">
                            <i class="fa-solid fa-bullhorn"></i>
                            <span>PILAR 3</span>
                        </div>
                        <h2 class="pillar-stack-title">
                            ADVISORIES
                            <span class="pillar-subtitle-tag" data-lang-id="• Buletin Kerentanan, Threat Intel &amp; Kepatuhan" data-lang-en="• Vulnerability Bulletins, Threat Intel &amp; Compliance">• Buletin Kerentanan, Threat Intel &amp; Kepatuhan</span>
                        </h2>
                    </div>
                    <div class="pillar-header-right">
                        <div class="pillar-toggle-indicator">
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                    </div>
                </div>

                <div class="pillar-stack-body">
                    <div class="pillar-body-inner">
                        <div class="pillar-overview-box">
                            <div class="pillar-card-image-wrap pillar-detail-image-wrap">
                                <div class="pillar-image-placeholder">
                                    <div class="placeholder-inner">
                                        <i class="fa-regular fa-image placeholder-icon"></i>
                                        <span class="placeholder-text">IMAGE PLACEHOLDER</span>
                                    </div>
                                </div>
                            </div>
                            <p class="pillar-long-desc" data-lang-id="Layanan ADVISORIES menghadirkan peringatan dini intelijen ancaman siber dan publikasi buletin kerentanan spesifik yang menargetkan ekosistem perangkat lunak akademik. ACAD-CSIRT membagikan indikator kompromi (IoC) melalui platform MISP, pedoman mitigasi celah zero-day pada LMS/SIAKAD, standarisasi dokumen SOP keamanan, serta panduan kepatuhan terhadap regulasi pelindungan data pribadi (UU PDP No. 27/2022)." data-lang-en="The ADVISORIES service delivers early warning threat intelligence and actionable vulnerability bulletins curated specifically for higher-ed software ecosystems. ACAD-CSIRT disseminates indicators of compromise (IoC) via MISP platforms, zero-day mitigation guides for LMS/SIAKAD systems, standardized security policy SOPs, and compliance guidance for personal data protection regulations.">
                                Layanan ADVISORIES menghadirkan peringatan dini intelijen ancaman siber dan publikasi buletin kerentanan spesifik yang menargetkan ekosistem perangkat lunak akademik. ACAD-CSIRT membagikan indikator kompromi (IoC) melalui platform MISP, pedoman mitigasi celah zero-day pada LMS/SIAKAD, standarisasi dokumen SOP keamanan, serta panduan kepatuhan terhadap regulasi pelindungan data pribadi (UU PDP No. 27/2022).
                            </p>

                            <!-- Sub-features 4 Cards -->
                            <div class="pillar-features-subgrid">
                                <div class="subfeature-card">
                                    <div class="subfeature-icon"><i class="fa-solid fa-newspaper"></i></div>
                                    <div class="subfeature-content">
                                        <h4 data-lang-id="Buletin Kerentanan &amp; Threat Advisories" data-lang-en="Vulnerability Bulletins &amp; Threat Advisories">Buletin Kerentanan &amp; Threat Advisories</h4>
                                        <p data-lang-id="Penerbitan buletin berkala mengenai exploit mutakhir beserta instruksi patching teknis yang siap diaplikasikan sysadmin." data-lang-en="Regular technical advisories outlining critical exploits and step-by-step remediation procedures ready for sysadmin execution.">
                                            Penerbitan buletin berkala mengenai exploit mutakhir beserta instruksi patching teknis yang siap diaplikasikan sysadmin.
                                        </p>
                                    </div>
                                </div>

                                <div class="subfeature-card">
                                    <div class="subfeature-icon"><i class="fa-solid fa-share-nodes"></i></div>
                                    <div class="subfeature-content">
                                        <h4 data-lang-id="Threat Intel Feed &amp; MISP Sharing" data-lang-en="Threat Intel Feed &amp; MISP Sharing">Threat Intel Feed &amp; MISP Sharing</h4>
                                        <p data-lang-id="Integrasi otomatis feed IP berbahaya, domain botnet, dan hash malware langsung ke perangkat keamanan gateway kampus mitra." data-lang-en="Automated feed integration of malicious IPs, botnet domains, and malware hashes directly into member campus firewall gateways.">
                                            Integrasi otomatis feed IP berbahaya, domain botnet, dan hash malware langsung ke perangkat keamanan gateway kampus mitra.
                                        </p>
                                    </div>
                                </div>

                                <div class="subfeature-card">
                                    <div class="subfeature-icon"><i class="fa-solid fa-file-contract"></i></div>
                                    <div class="subfeature-content">
                                        <h4 data-lang-id="Panduan Standardisasi SOP Keamanan" data-lang-en="Security SOP Standardization Guides">Panduan Standardisasi SOP Keamanan</h4>
                                        <p data-lang-id="Template siap pakai kebijakan keamanan informasi berbasis ISO 27001 dan instrumen kepatuhan regulasi UU PDP." data-lang-en="Ready-to-deploy information security policy templates aligned with ISO 27001 and Personal Data Protection legal compliance.">
                                            Template siap pakai kebijakan keamanan informasi berbasis ISO 27001 dan instrumen kepatuhan regulasi UU PDP.
                                        </p>
                                    </div>
                                </div>

                                <div class="subfeature-card">
                                    <div class="subfeature-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                                    <div class="subfeature-content">
                                        <h4 data-lang-id="Edukasi &amp; Sosialisasi Sivitas Kampus" data-lang-en="Academic Community Security Awareness">Edukasi &amp; Sosialisasi Sivitas Kampus</h4>
                                        <p data-lang-id="Materi kampanye anti-phishing, perlindungan akun SSO kampus, dan budaya sadar keamanan siber bagi sivitas akademika." data-lang-en="Campaign assets for anti-phishing drills, campus SSO account hygiene, and building a security-first culture for staff and students.">
                                            Materi kampanye anti-phishing, perlindungan akun SSO kampus, dan budaya sadar keamanan siber bagi sivitas akademika.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Meta Specifications -->
                            <div class="pillar-meta-row">
                                <div class="meta-spec-item">
                                    <span class="meta-label">FORMAT FEED:</span>
                                    <span class="meta-val">MISP JSON, STIX/TAXII, CSV</span>
                                </div>
                                <div class="meta-spec-item">
                                    <span class="meta-label">SKORING:</span>
                                    <span class="meta-val">CVSS v3.1 Severity Rating</span>
                                </div>
                                <div class="meta-spec-item">
                                    <span class="meta-label">DISTRIBUSI:</span>
                                    <span class="meta-val">Portal Warta • Direct API Hub</span>
                                </div>
                            </div>

                            <!-- Action CTA -->
                            <div class="pillar-footer-action">
                                <div class="pillar-action-left">
                                    <i class="fa-solid fa-bullhorn" style="color: var(--adv-color);"></i>
                                    <span data-lang-id="Dapatkan update ancaman siber terkini langsung di portal publikasi." data-lang-en="Get current threat updates directly on our publication portal.">Dapatkan update ancaman siber terkini langsung di portal publikasi.</span>
                                </div>
                                <div class="pillar-action-btns">
                                    <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="btn-pillar-primary">
                                        <i class="fa-solid fa-book-open"></i>
                                        <span data-lang-id="Buka Warta &amp; Publikasi" data-lang-en="Open News &amp; Bulletins">Buka Warta &amp; Publikasi</span>
                                    </a>
                                    <a href="<?php echo esc_url( home_url( '/sejarah/' ) ); ?>" class="btn-pillar-secondary">
                                        <i class="fa-solid fa-timeline"></i>
                                        <span data-lang-id="Dokumentasi &amp; Sejarah" data-lang-en="History &amp; Documentation">Dokumentasi &amp; Sejarah</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </article>


            <!-- =================================================================
                 PILAR 4: SECURITY ASSESMENT (COLLAPSED BY DEFAULT)
                 ================================================================= -->
            <article class="pillar-stack-item" id="pilar-4" data-pillar="pilar-4" role="region" aria-expanded="false">
                <div class="pillar-stack-header" onclick="togglePillar('pilar-4')" role="button" tabindex="0">
                    <div class="pillar-header-left">
                        <div class="pillar-badge-box">
                            <i class="fa-solid fa-clipboard-check"></i>
                            <span>PILAR 4</span>
                        </div>
                        <h2 class="pillar-stack-title">
                            SECURITY ASSESMENT
                            <span class="pillar-subtitle-tag" data-lang-id="• Vulnerability Assessment, Pentest &amp; Posture Hardening" data-lang-en="• Vulnerability Assessment, Pentest &amp; Posture Hardening">• Vulnerability Assessment, Pentest &amp; Posture Hardening</span>
                        </h2>
                    </div>
                    <div class="pillar-header-right">
                        <div class="pillar-toggle-indicator">
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                    </div>
                </div>

                <div class="pillar-stack-body">
                    <div class="pillar-body-inner">
                        <div class="pillar-overview-box">
                            <div class="pillar-card-image-wrap pillar-detail-image-wrap">
                                <div class="pillar-image-placeholder">
                                    <div class="placeholder-inner">
                                        <i class="fa-regular fa-image placeholder-icon"></i>
                                        <span class="placeholder-text">IMAGE PLACEHOLDER</span>
                                    </div>
                                </div>
                            </div>
                            <p class="pillar-long-desc" data-lang-id="Layanan SECURITY ASSESMENT menyediakan pengujian keamanan menyeluruh yang mencakup Vulnerability Assessment &amp; Penetration Testing (VAPT), audit keamanan kode aplikasi web akademik, evaluasi konfigurasi server/infrastruktur, serta verifikasi hardening perimeter. Tim asesor tersertifikasi mengidentifikasi celah kerentanan kritis sebelum dieksploitasi oleh aktor jahat dan menyajikan rekomendasi remediasi teknis yang teruji." data-lang-en="The SECURITY ASSESMENT service delivers comprehensive security evaluations including Vulnerability Assessment &amp; Penetration Testing (VAPT), academic web application source and blackbox auditing, server configuration benchmarking, and perimeter hardening verification. Certified assessors identify exploitable vulnerabilities before adversaries can compromise critical assets, delivering verified remediation steps.">
                                Layanan SECURITY ASSESMENT menyediakan pengujian keamanan menyeluruh yang mencakup Vulnerability Assessment &amp; Penetration Testing (VAPT), audit keamanan kode aplikasi web akademik, evaluasi konfigurasi server/infrastruktur, serta verifikasi hardening perimeter. Tim asesor tersertifikasi mengidentifikasi celah kerentanan kritis sebelum dieksploitasi oleh aktor jahat dan menyajikan rekomendasi remediasi teknis yang teruji.
                            </p>

                            <!-- Sub-features 4 Cards -->
                            <div class="pillar-features-subgrid">
                                <div class="subfeature-card">
                                    <div class="subfeature-icon"><i class="fa-solid fa-bug-slash"></i></div>
                                    <div class="subfeature-content">
                                        <h4 data-lang-id="Vulnerability Assessment &amp; Pentest (VAPT)" data-lang-en="Vulnerability Assessment &amp; Pentest (VAPT)">Vulnerability Assessment &amp; Pentest (VAPT)</h4>
                                        <p data-lang-id="Simulasi penyerangan etis metodis untuk membuktikan dampak celah eksploitasi pada server dan segmen jaringan kampus." data-lang-en="Methodical ethical attack simulations verifying the real-world impact of vulnerabilities across campus servers and subnets.">
                                            Simulasi penyerangan etis metodis untuk membuktikan dampak celah eksploitasi pada server dan segmen jaringan kampus.
                                        </p>
                                    </div>
                                </div>

                                <div class="subfeature-card">
                                    <div class="subfeature-icon"><i class="fa-solid fa-laptop-code"></i></div>
                                    <div class="subfeature-content">
                                        <h4 data-lang-id="Audit Keamanan Aplikasi &amp; Web Kampus" data-lang-en="Campus Web &amp; Application Security Audits">Audit Keamanan Aplikasi &amp; Web Kampus</h4>
                                        <p data-lang-id="Pengujian mendalam terhadap celah OWASP Top 10 pada portal pendaftaran, SIAKAD, repository karya ilmiah, dan API kampus." data-lang-en="In-depth testing against OWASP Top 10 vulnerabilities on student portals, LMS platforms, repositories, and APIs.">
                                            Pengujian mendalam terhadap celah OWASP Top 10 pada portal pendaftaran, SIAKAD, repository karya ilmiah, dan API kampus.
                                        </p>
                                    </div>
                                </div>

                                <div class="subfeature-card">
                                    <div class="subfeature-icon"><i class="fa-solid fa-sliders"></i></div>
                                    <div class="subfeature-content">
                                        <h4 data-lang-id="Review Konfigurasi &amp; Hardening Server" data-lang-en="Server Hardening &amp; Configuration Review">Review Konfigurasi &amp; Hardening Server</h4>
                                        <p data-lang-id="Evaluasi setelan keamanan Linux/Windows server, database DBMS, cipher suite SSL/TLS, dan konfigurasi Cloud/On-Premise." data-lang-en="Baseline hardening reviews for Linux/Windows servers, databases, SSL/TLS cipher suites, and cloud environments.">
                                            Evaluasi setelan keamanan Linux/Windows server, database DBMS, cipher suite SSL/TLS, dan konfigurasi Cloud/On-Premise.
                                        </p>
                                    </div>
                                </div>

                                <div class="subfeature-card">
                                    <div class="subfeature-icon"><i class="fa-solid fa-file-shield"></i></div>
                                    <div class="subfeature-content">
                                        <h4 data-lang-id="Laporan Remediasi &amp; Rekomendasi Mitigasi" data-lang-en="Remediation Reports &amp; Actionable Guidance">Laporan Remediasi &amp; Rekomendasi Mitigasi</h4>
                                        <p data-lang-id="Penyusunan laporan eksekutif dan panduan teknis perbaikan langkah-demi-langkah serta verifikasi re-testing celah tertutup." data-lang-en="Executive summary and step-by-step technical patch guides accompanied by re-testing verification.">
                                            Penyusunan laporan eksekutif dan panduan teknis perbaikan langkah-demi-langkah serta verifikasi re-testing celah tertutup.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Meta Specifications -->
                            <div class="pillar-meta-row">
                                <div class="meta-spec-item">
                                    <span class="meta-label">METODOLOGI:</span>
                                    <span class="meta-val">OWASP Top 10 • PTES • NIST SP 800-115</span>
                                </div>
                                <div class="meta-spec-item">
                                    <span class="meta-label">SERTIFIKASI ASESOR:</span>
                                    <span class="meta-val">CEH, OSCP, CISSP Certified</span>
                                </div>
                                <div class="meta-spec-item">
                                    <span class="meta-label">DELIVERABLES:</span>
                                    <span class="meta-val">Executive Summary + Full Technical Report</span>
                                </div>
                            </div>

                            <!-- Action CTA -->
                            <div class="pillar-footer-action">
                                <div class="pillar-action-left">
                                    <i class="fa-solid fa-clipboard-check" style="color: var(--sec-color);"></i>
                                    <span data-lang-id="Ingin menguji ketahanan aplikasi dan sistem informasi institusi Anda?" data-lang-en="Ready to assess the resilience of your institution's systems?">Ingin menguji ketahanan aplikasi dan sistem informasi institusi Anda?</span>
                                </div>
                                <div class="pillar-action-btns">
                                    <a href="<?php echo esc_url( home_url( '/#registration-form' ) ); ?>" class="btn-pillar-primary" onclick="if(window.openAcadcsirtModal){event.preventDefault();openAcadcsirtModal();} return false;">
                                        <i class="fa-solid fa-calendar-check"></i>
                                        <span data-lang-id="Jadwalkan Security Assessment" data-lang-en="Schedule Security Assessment">Jadwalkan Security Assessment</span>
                                    </a>
                                    <a href="<?php echo esc_url( home_url( '/direktori-kampus/' ) ); ?>" class="btn-pillar-secondary">
                                        <i class="fa-solid fa-building-columns"></i>
                                        <span data-lang-id="Direktori Jejaring Kampus" data-lang-en="Campus Directory">Direktori Jejaring Kampus</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </article>

        </main>

        <!-- Bottom Consortium Call to Action Banner -->
        <section class="services-footer-banner">
            <div class="banner-text">
                <h3 data-lang-id="Tingkatkan Kapabilitas Pertahanan Siber Kampus Anda" data-lang-en="Strengthen Your Campus Cyber Defense Capability">
                    Tingkatkan Kapabilitas Pertahanan Siber Kampus Anda
                </h3>
                <p data-lang-id="Bergabunglah dengan konsorsium nasional ACAD-CSIRT Indonesia untuk mendapatkan akses penuh ke ekosistem layanan 4 pilar, asistensi registrasi CSIRT BSSN, dan intelijen ancaman aktif." data-lang-en="Join the ACAD-CSIRT Indonesia national consortium to gain complete access to our 4-pillar service ecosystem, BSSN CSIRT registration assistance, and active threat telemetry.">
                    Bergabunglah dengan konsorsium nasional ACAD-CSIRT Indonesia untuk mendapatkan akses penuh ke ekosistem layanan 4 pilar, asistensi registrasi CSIRT BSSN, dan intelijen ancaman aktif.
                </p>
            </div>
            <div class="banner-cta">
                <a href="<?php echo esc_url( home_url( '/#registration-form' ) ); ?>" class="btn-org-primary" onclick="if(window.openAcadcsirtModal){event.preventDefault();openAcadcsirtModal();} return false;">
                    <i class="fa-solid fa-user-plus"></i>
                    <span data-lang-id="Bergabung dengan ACAD-CSIRT" data-lang-en="Join ACAD-CSIRT Network">Bergabung dengan ACAD-CSIRT</span>
                </a>
            </div>
        </section>

    </div>
</div>

<!-- ===========================================================================
     Interactive Accordion Script (Wireframe Expandable Logic)
     =========================================================================== -->
<script>
function togglePillar(pillarId) {
    var $items = document.querySelectorAll('.pillar-stack-item');
    var $tabBtns = document.querySelectorAll('.pillar-tab-btn');
    var targetItem = document.getElementById(pillarId);
    if (!targetItem) return;

    var isCurrentlyActive = targetItem.classList.contains('active');

    // Accordion mode: collapse all items first
    $items.forEach(function(item) {
        item.classList.remove('active');
        item.setAttribute('aria-expanded', 'false');
    });

    $tabBtns.forEach(function(btn) {
        btn.classList.remove('active');
        if (btn.getAttribute('data-target-pillar') === pillarId) {
            btn.classList.add('active');
        }
    });

    // If it was inactive, expand it!
    // If it was already active, keep it active (as requested: one pillar is always expanded!)
    targetItem.classList.add('active');
    targetItem.setAttribute('aria-expanded', 'true');

    // Update URL hash without causing a page jump
    if (history.replaceState) {
        history.replaceState(null, null, '#' + pillarId);
    }
}

// Quick jump tab buttons listener
document.addEventListener('DOMContentLoaded', function() {
    var tabBtns = document.querySelectorAll('.pillar-tab-btn');
    tabBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            var target = this.getAttribute('data-target-pillar');
            togglePillar(target);
            
            // Smoothly scroll into view if on mobile
            var el = document.getElementById(target);
            if (el && window.innerWidth < 768) {
                el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // Check if URL has hash (e.g. #pilar-2, #pilar-3, #pilar-4)
    var hash = window.location.hash;
    if (hash && document.querySelector(hash)) {
        var cleanId = hash.replace('#', '');
        togglePillar(cleanId);
    } else {
        // Default: PILAR 1 is expanded!
        togglePillar('pilar-1');
    }
});
</script>

<?php 
get_template_part( 'inc/acadcsirt-footer' );

add_filter( 'enable_hfe_render_footer', '__return_false', 999 );
add_filter( 'hfe_footer_enabled', '__return_false', 999 );
get_footer(); 
?>
