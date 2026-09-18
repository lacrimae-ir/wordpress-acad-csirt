<?php
/**
 * Blog / Publikasi Index Template - ACAD-CSIRT Indonesia
 * Academic Computer Security Incident Response Team (Konsorsium Keamanan Siber Perguruan Tinggi)
 *
 * @package Inotek
 */

get_header();

$theme_assets_uri = get_stylesheet_directory_uri();
$asset_ver = '3.0.' . time();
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
})();
</script>

<!-- Google Fonts Preconnect & High-Impact Typography Loading -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

<!-- ==========================================================================
     Dynamic Island Floating Header Navigation (Identical to Home)
     ========================================================================== -->
<header class="acad-island-navbar" id="dynamicIslandHome">
    <div class="island-inner">
        <!-- Brand / Identity with Official Logo -->
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="island-brand" title="Beranda Resmi ACAD-CSIRT Indonesia">
            <img src="<?php echo esc_url( $theme_assets_uri ); ?>/assets/images/acadcsirt-navbar-logo.jpg?v=20260916" alt="ACAD-CSIRT Logo" class="island-brand-img" />
        </a>

        <!-- Right Group: 7 Pillars Nav Links + Action Buttons + Theme Toggle -->
        <div class="island-right-group">
            <nav class="island-nav-menu">
                <a href="<?php echo esc_url( home_url( '/#about' ) ); ?>" class="island-link">About</a>
                <a href="<?php echo esc_url( home_url( '/#community' ) ); ?>" class="island-link">Community</a>
                <a href="<?php echo esc_url( home_url( '/#capability' ) ); ?>" class="island-link">Capability</a>
                <a href="<?php echo esc_url( home_url( '/#incident' ) ); ?>" class="island-link">Incident Response</a>
                <a href="<?php echo esc_url( home_url( '/#research' ) ); ?>" class="island-link">Research</a>
                <a href="<?php echo esc_url( home_url( '/#activities' ) ); ?>" class="island-link">Events</a>
                <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="island-link active">Publikasi</a>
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
        <a href="<?php echo esc_url( home_url( '/#about' ) ); ?>" class="island-drawer-link">About</a>
        <a href="<?php echo esc_url( home_url( '/#community' ) ); ?>" class="island-drawer-link">Community</a>
        <a href="<?php echo esc_url( home_url( '/#capability' ) ); ?>" class="island-drawer-link">Capability</a>
        <a href="<?php echo esc_url( home_url( '/#incident' ) ); ?>" class="island-drawer-link">Incident Response</a>
        <a href="<?php echo esc_url( home_url( '/#research' ) ); ?>" class="island-drawer-link">Research</a>
        <a href="<?php echo esc_url( home_url( '/#activities' ) ); ?>" class="island-drawer-link">Events</a>
        <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="island-drawer-link active">Publikasi</a>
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

<div class="acad-blog-page-wrapper">
    <!-- ==========================================================================
         Hero Banner: Warta & Publikasi Riset Siber
         ========================================================================== -->
    <section class="acad-blog-hero">
        <div class="acad-blog-hero-inner">
            <div class="acad-badge-pill">
                <span class="acad-badge-pulse-dot"></span>
                ACAD-CSIRT • Portal Publikasi & Warta Siber
            </div>
            <h1 class="acad-blog-hero-title">Publikasi, Riset & Warta Siber Kampus</h1>
            <p class="acad-blog-hero-desc">
                Himpunan riset ilmiah mutakhir, laporan insiden siber perguruan tinggi, standardisasi TTIS/BSSN, serta buletin berkala konsorsium keamanan siber nasional.
            </p>

            <!-- Category Filter Bar & Live Search -->
            <div class="acad-blog-filter-bar">
                <div class="acad-filter-pills" id="acadFilterPills">
                    <button type="button" class="acad-filter-pill active" data-filter="all">
                        <i class="fa-solid fa-layer-group"></i> Semua Publikasi
                    </button>
                    <button type="button" class="acad-filter-pill" data-filter="event">
                        <i class="fa-solid fa-calendar-check"></i> Event & Munas
                    </button>
                    <button type="button" class="acad-filter-pill" data-filter="partnership">
                        <i class="fa-solid fa-handshake"></i> Kemitraan & BSSN
                    </button>
                    <button type="button" class="acad-filter-pill" data-filter="research">
                        <i class="fa-solid fa-microchip"></i> Riset & Inovasi
                    </button>
                    <button type="button" class="acad-filter-pill" data-filter="technology">
                        <i class="fa-solid fa-shield-virus"></i> Teknologi & SOC
                    </button>
                    <button type="button" class="acad-filter-pill" data-filter="uncategorized">
                        <i class="fa-solid fa-newspaper"></i> Warta Konsorsium
                    </button>
                </div>

                <div class="acad-blog-search-form">
                    <input type="text" id="acadBlogSearchInput" class="acad-blog-search-input" placeholder="Cari publikasi atau topik..." aria-label="Cari artikel">
                    <button type="button" class="acad-blog-search-btn" aria-label="Tombol Cari">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Main Layout: Posts Grid + Modern Sidebar
         ========================================================================== -->
    <main class="acad-blog-container">
        <div class="acad-blog-layout">
            <!-- Left Column: Posts Grid -->
            <div class="acad-blog-main">
                <?php if ( have_posts() ) : ?>
                    <div class="acad-posts-grid" id="acadPostsGrid">
                        <?php while ( have_posts() ) : the_post(); 
                            $post_id = get_the_ID();
                            $post_title = get_the_title();
                            $post_lower = strtolower( $post_title );
                            $post_excerpt = get_the_excerpt();
                            $post_date = get_the_date( 'd F Y' );
                            $post_cats = wp_get_post_categories( $post_id, array( 'fields' => 'all' ) );
                            
                            $cat_names = array();
                            $cat_slugs = array();
                            foreach ( $post_cats as $c ) {
                                $cat_names[] = $c->name;
                                $cat_slugs[] = strtolower( $c->slug );
                            }
                            $cat_label = !empty( $cat_names ) ? $cat_names[0] : 'Warta Siber';
                            $data_category = implode( ' ', $cat_slugs );

                            // Smart Image Mapping for authentic consortium articles
                            $thumb_url = '';
                            if ( has_post_thumbnail() ) {
                                $thumb_url = get_the_post_thumbnail_url( $post_id, 'large' );
                            } else {
                                $upload_dir = home_url( '/wp-content/uploads/acadcsirt/' );
                                if ( strpos( $post_lower, 'indosat' ) !== false || strpos( $post_lower, 'toolset' ) !== false ) {
                                    $thumb_url = $upload_dir . 'news-indosat-gathering.jpg';
                                } elseif ( strpos( $post_lower, 'defacement' ) !== false ) {
                                    $thumb_url = $upload_dir . 'news-defacement.jpg';
                                } elseif ( strpos( $post_lower, 'audiensi' ) !== false || strpos( $post_lower, 'bssn' ) !== false ) {
                                    $thumb_url = $upload_dir . 'news-audiensi-bssn.jpg';
                                } elseif ( strpos( $post_lower, 'maranatha' ) !== false ) {
                                    $thumb_url = $upload_dir . 'news-munas-maranatha.jpg';
                                } elseif ( strpos( $post_lower, 'munas' ) !== false ) {
                                    $thumb_url = $upload_dir . 'news-munas-poster.jpg';
                                } elseif ( strpos( $post_lower, 'pengurus' ) !== false || strpos( $post_lower, 'kepengurusan' ) !== false ) {
                                    $thumb_url = $upload_dir . 'news-pengurus-sk.jpg';
                                } elseif ( strpos( $post_lower, 'bahaya' ) !== false ) {
                                    $thumb_url = $upload_dir . 'news-kampus-bahaya-siber.jpg';
                                } elseif ( strpos( $post_lower, 'quantum' ) !== false || strpos( $post_lower, 'error' ) !== false ) {
                                    $thumb_url = $upload_dir . 'kegiatan-soc-dashboard.png';
                                } elseif ( strpos( $post_lower, 'ai framework' ) !== false || strpos( $post_lower, 'edge' ) !== false ) {
                                    $thumb_url = $upload_dir . 'kegiatan-soc-lab.png';
                                } elseif ( strpos( $post_lower, 'ipv6' ) !== false || strpos( $post_lower, 'apjii' ) !== false ) {
                                    $thumb_url = $upload_dir . 'gallery-1.jpg';
                                } elseif ( strpos( $post_lower, 'honeypot' ) !== false ) {
                                    $thumb_url = $upload_dir . 'gallery-2.jpg';
                                } elseif ( strpos( $post_lower, 'workshop' ) !== false || strpos( $post_lower, 'soc best' ) !== false ) {
                                    $thumb_url = $upload_dir . 'kegiatan-sambutan-pimpinan.png';
                                }
                            }
                        ?>
                            <article class="acad-blog-card" data-category="<?php echo esc_attr( $data_category ); ?>">
                                <div class="acad-card-thumb-wrap">
                                    <?php if ( !empty( $thumb_url ) ) : ?>
                                        <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $post_title ); ?>" class="acad-card-thumb-img" loading="lazy" />
                                    <?php else : ?>
                                        <div class="acad-card-thumb-fallback">
                                            <i class="fa-solid fa-shield-halved acad-fallback-icon"></i>
                                            <span class="acad-fallback-watermark">ACAD-CSIRT</span>
                                        </div>
                                    <?php endif; ?>
                                    <span class="acad-card-badge"><?php echo esc_html( $cat_label ); ?></span>
                                </div>

                                <div class="acad-card-body">
                                    <div class="acad-card-meta">
                                        <span><i class="fa-regular fa-calendar"></i> <?php echo esc_html( $post_date ); ?></span>
                                        <span><i class="fa-solid fa-shield"></i> ACAD-CSIRT</span>
                                    </div>
                                    <h3 class="acad-card-title">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h3>
                                    <p class="acad-card-excerpt">
                                        <?php echo esc_html( wp_trim_words( get_the_excerpt(), 18, '...' ) ); ?>
                                    </p>
                                    <div class="acad-card-footer">
                                        <a href="<?php the_permalink(); ?>" class="acad-read-link">
                                            <span>Baca Selengkapnya</span>
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </a>
                                        <span class="acad-read-time">
                                            <i class="fa-regular fa-clock"></i> 3 mnt baca
                                        </span>
                                    </div>
                                </div>
                            </article>
                        <?php endwhile; ?>
                    </div>

                    <!-- Modern Pagination -->
                    <?php if ( paginate_links() ) : ?>
                        <div class="acad-pagination-wrap">
                            <?php
                            echo paginate_links( array(
                                'type'      => 'list',
                                'prev_text' => '<i class="fa-solid fa-arrow-left"></i>',
                                'next_text' => '<i class="fa-solid fa-arrow-right"></i>',
                            ) );
                            ?>
                        </div>
                    <?php endif; ?>

                <?php else : ?>
                    <div style="text-align: center; padding: 60px 20px; background: var(--csirt-card-bg); border-radius: 20px; border: 1px solid var(--csirt-card-border);">
                        <i class="fa-solid fa-newspaper" style="font-size: 3rem; color: var(--csirt-terracotta-bright); margin-bottom: 16px;"></i>
                        <h3 style="color: var(--csirt-text-light); margin-bottom: 10px;">Belum Ada Publikasi</h3>
                        <p style="color: var(--csirt-text-muted);">Tidak ada artikel yang cocok dengan filter atau kata kunci pencarian Anda.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right Column: Modern Sidebar -->
            <aside class="acad-blog-sidebar">
                <!-- Sidebar Widget: Search -->
                <div class="acad-sidebar-widget">
                    <h4 class="acad-widget-title"><i class="fa-solid fa-magnifying-glass"></i> Cari Publikasi</h4>
                    <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="position: relative;">
                        <input type="search" name="s" class="acad-blog-search-input" placeholder="Ketik kata kunci..." style="padding-right: 44px;" required>
                        <button type="submit" class="acad-blog-search-btn" aria-label="Cari">
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </form>
                </div>

                <!-- Sidebar Widget: Recent Articles -->
                <div class="acad-sidebar-widget">
                    <h4 class="acad-widget-title"><i class="fa-solid fa-clock-rotate-left"></i> Warta Terbaru</h4>
                    <ul class="acad-recent-list">
                        <?php
                        $recent_posts = get_posts( array(
                            'numberposts' => 5,
                            'post_status' => 'publish',
                        ) );
                        foreach ( $recent_posts as $rp ) :
                            $rp_title = $rp->post_title;
                            $rp_lower = strtolower( $rp_title );
                            $rp_date  = get_the_date( 'd M Y', $rp->ID );
                            $rp_link  = get_permalink( $rp->ID );
                            $rp_thumb = '';

                            if ( has_post_thumbnail( $rp->ID ) ) {
                                $rp_thumb = get_the_post_thumbnail_url( $rp->ID, 'thumbnail' );
                            } else {
                                $upload_dir = home_url( '/wp-content/uploads/acadcsirt/' );
                                if ( strpos( $rp_lower, 'indosat' ) !== false ) $rp_thumb = $upload_dir . 'news-indosat-gathering.jpg';
                                elseif ( strpos( $rp_lower, 'defacement' ) !== false ) $rp_thumb = $upload_dir . 'news-defacement.jpg';
                                elseif ( strpos( $rp_lower, 'audiensi' ) !== false || strpos( $rp_lower, 'bssn' ) !== false ) $rp_thumb = $upload_dir . 'news-audiensi-bssn.jpg';
                                elseif ( strpos( $rp_lower, 'maranatha' ) !== false ) $rp_thumb = $upload_dir . 'news-munas-maranatha.jpg';
                                elseif ( strpos( $rp_lower, 'munas' ) !== false ) $rp_thumb = $upload_dir . 'news-munas-poster.jpg';
                            }
                        ?>
                            <li>
                                <a href="<?php echo esc_url( $rp_link ); ?>" class="acad-recent-item">
                                    <div class="acad-recent-thumb">
                                        <?php if ( !empty( $rp_thumb ) ) : ?>
                                            <img src="<?php echo esc_url( $rp_thumb ); ?>" alt="<?php echo esc_attr( $rp_title ); ?>" loading="lazy">
                                        <?php else : ?>
                                            <i class="fa-solid fa-shield-halved" style="color: var(--csirt-terracotta-bright); font-size: 1.2rem;"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="acad-recent-info">
                                        <span class="acad-recent-title"><?php echo esc_html( $rp_title ); ?></span>
                                        <span class="acad-recent-date"><i class="fa-regular fa-calendar"></i> <?php echo esc_html( $rp_date ); ?></span>
                                    </div>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Sidebar Widget: Categories -->
                <div class="acad-sidebar-widget">
                    <h4 class="acad-widget-title"><i class="fa-solid fa-folder-open"></i> Kategori Publikasi</h4>
                    <ul class="acad-cat-list">
                        <?php
                        $categories = get_categories( array(
                            'orderby'    => 'count',
                            'order'      => 'DESC',
                            'hide_empty' => 0,
                        ) );
                        foreach ( $categories as $category ) :
                        ?>
                            <li class="acad-cat-item">
                                <a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>">
                                    <span><?php echo esc_html( $category->name ); ?></span>
                                    <span class="acad-cat-count"><?php echo esc_html( $category->count ); ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Sidebar Widget: Consortium Response CTA -->
                <div class="acad-sidebar-cta">
                    <div style="width: 48px; height: 48px; border-radius: 50%; background: var(--csirt-terracotta-subtle); display: flex; align-items: center; justify-content: center; margin: 0 auto 14px; color: var(--csirt-terracotta-bright); font-size: 1.4rem;">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                    <h4>Pusat Bantuan & Koordinasi Insiden</h4>
                    <p>Kampus Anda mengalami anomali lalu lintas, ransomware, atau defacement web? Segera hubungi Tim Tanggap Insiden ACAD-CSIRT.</p>
                    <a href="<?php echo esc_url( home_url( '/#incident' ) ); ?>" class="btn-cta-submit">
                        <i class="fa-solid fa-triangle-exclamation"></i> Lapor Insiden Siber
                    </a>
                </div>
            </aside>
        </div>
    </main>

    <!-- ==========================================================================
         Official ACAD-CSIRT 4-Column Footer (Identical to Home)
         ========================================================================== -->
    <footer class="acad-home-footer">
        <div class="acad-footer-container">
            <div class="acad-footer-grid">
                <!-- Col 1: About & Identity -->
                <div class="acad-footer-col">
                    <div class="acad-footer-logo-wrap">
                        <img src="<?php echo esc_url( $theme_assets_uri ); ?>/assets/images/acadcsirt-navbar-logo.jpg?v=20260916" alt="ACAD-CSIRT Logo" class="acad-footer-logo-img">
                    </div>
                    <p>
                        ACAD-CSIRT (Academic Computer Security Incident Response Team) adalah konsorsium koordinasi pertahanan dan tanggap insiden siber resmi perguruan tinggi di Indonesia, bersinergi dengan BSSN dan mitra global.
                    </p>
                    <p style="font-size: 0.82rem; color: var(--csirt-text-muted);">
                        Konsorsium Resmi Sektor Pendidikan Tinggi Indonesia.
                    </p>
                </div>

                <!-- Col 2: Quick Links -->
                <div class="acad-footer-col">
                    <h4>Navigasi Portal</h4>
                    <ul class="acad-footer-links">
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><i class="fa-solid fa-chevron-right"></i> Beranda</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/#about' ) ); ?>"><i class="fa-solid fa-chevron-right"></i> Tentang Kami</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/#community' ) ); ?>"><i class="fa-solid fa-chevron-right"></i> Direktori Kampus</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/#capability' ) ); ?>"><i class="fa-solid fa-chevron-right"></i> Kurikulum CSIRT</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/#incident' ) ); ?>"><i class="fa-solid fa-chevron-right"></i> Protokol Insiden</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/#research' ) ); ?>"><i class="fa-solid fa-chevron-right"></i> Area Riset</a></li>
                    </ul>
                </div>

                <!-- Col 3: Publication & Resources -->
                <div class="acad-footer-col">
                    <h4>Publikasi & Riset</h4>
                    <ul class="acad-footer-links">
                        <li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><i class="fa-solid fa-chevron-right"></i> Semua Warta Siber</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/#research' ) ); ?>"><i class="fa-solid fa-chevron-right"></i> Kolaborasi Honeynet</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/#research' ) ); ?>"><i class="fa-solid fa-chevron-right"></i> Blueprint SOC Kampus</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/#incident' ) ); ?>"><i class="fa-solid fa-chevron-right"></i> RFC 2350 Guidelines</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/#activities' ) ); ?>"><i class="fa-solid fa-chevron-right"></i> Agenda & Munas</a></li>
                    </ul>
                </div>

                <!-- Col 4: Secretariat & Contact -->
                <div class="acad-footer-col">
                    <h4>Sekretariat Nasional</h4>
                    <p style="margin-bottom: 10px;">
                        <i class="fa-solid fa-location-dot" style="color: var(--csirt-terracotta-bright); margin-right: 6px;"></i>
                        Gedung Rektorat &amp; Pusat Riset Siber, Banten / DKI Jakarta, Indonesia.
                    </p>
                    <p style="margin-bottom: 10px;">
                        <i class="fa-solid fa-envelope" style="color: var(--csirt-terracotta-bright); margin-right: 6px;"></i>
                        sekretariat@acad-csirt.id
                    </p>
                    <p>
                        <i class="fa-solid fa-globe" style="color: var(--csirt-terracotta-bright); margin-right: 6px;"></i>
                        www.acad-csirt.org
                    </p>
                </div>
            </div>

            <div class="acad-footer-bottom-row">
                <div class="acad-footer-copy">
                    &copy; <?php echo date('Y'); ?> <strong>ACAD-CSIRT Indonesia</strong> • Academic Computer Security Incident Response Team. Hak Cipta Dilindungi.
                </div>
                <div class="acad-footer-compliance">
                    RFC 2350 Profile Compliant • BSSN TTIS Guidelines • Kepatuhan UU No. 27/2022 (PDP)
                </div>
            </div>
        </div>
    </footer>
</div>

<?php
// Suppress legacy Header Footer Elementor templates from rendering
add_filter( 'enable_hfe_render_footer', '__return_false', 999 );
add_filter( 'hfe_footer_enabled', '__return_false', 999 );
get_footer();
?>
