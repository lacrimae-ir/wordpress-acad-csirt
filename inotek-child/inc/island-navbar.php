<?php
/**
 * Shared Dynamic Island Floating Header Navigation
 *
 * @package Inotek
 */

$theme_assets_uri = get_stylesheet_directory_uri();
$is_research_page = is_page_template( 'template-research.php' ) || is_page( 'riset' ) || ( isset( $_SERVER['REQUEST_URI'] ) && strpos( $_SERVER['REQUEST_URI'], '/riset/' ) !== false );
$is_blog_page     = is_home() || is_archive() || is_singular( 'post' ) || is_search();
?>
<!-- Dynamic Island Floating Header Navigation (Identical to Reference Image 1) -->
<header class="acad-island-navbar" id="dynamicIslandHome">
    <div class="island-inner">
        <!-- Brand / Identity with Official Logo -->
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="island-brand" title="Beranda Resmi ACAD-CSIRT Indonesia">
            <img src="<?php echo esc_url( $theme_assets_uri ); ?>/assets/images/acadcsirt-navbar-logo.jpg?v=20260916" alt="ACAD-CSIRT Logo" class="island-brand-img" />
        </a>

        <!-- Right Group: 7 Pillars Nav Links + Action Buttons + Theme Toggle -->
        <div class="island-right-group">
            <nav class="island-nav-menu" role="navigation">
                <a href="<?php echo esc_url( home_url( '/#about' ) ); ?>" class="island-link">Tentang Kami</a>
                <a href="<?php echo esc_url( home_url( '/#community' ) ); ?>" class="island-link">Komunitas</a>
                <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>" class="island-link">Layanan</a>
                <a href="<?php echo esc_url( home_url( '/#incident' ) ); ?>" class="island-link">Tanggap Insiden</a>
                <a href="<?php echo esc_url( home_url( '/riset/' ) ); ?>" class="island-link <?php echo $is_research_page ? 'active' : ''; ?>">Riset</a>
                <a href="<?php echo esc_url( home_url( '/#activities' ) ); ?>" class="island-link">Agenda &amp; Munas</a>
                <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="island-link <?php echo ( $is_blog_page && ! $is_research_page ) ? 'active' : ''; ?>">Publikasi &amp; Warta</a>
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
        <a href="<?php echo esc_url( home_url( '/#about' ) ); ?>" class="island-drawer-link">Tentang Kami</a>
        <a href="<?php echo esc_url( home_url( '/#community' ) ); ?>" class="island-drawer-link">Komunitas</a>
        <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>" class="island-drawer-link">Layanan</a>
        <a href="<?php echo esc_url( home_url( '/#incident' ) ); ?>" class="island-drawer-link">Tanggap Insiden</a>
        <a href="<?php echo esc_url( home_url( '/riset/' ) ); ?>" class="island-drawer-link <?php echo $is_research_page ? 'active' : ''; ?>">Riset</a>
        <a href="<?php echo esc_url( home_url( '/#activities' ) ); ?>" class="island-drawer-link">Agenda &amp; Munas</a>
        <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="island-drawer-link <?php echo ( $is_blog_page && ! $is_research_page ) ? 'active' : ''; ?>">Publikasi &amp; Warta</a>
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
