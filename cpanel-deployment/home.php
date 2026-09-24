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
            <div style="margin-bottom: 12px;">
                <span style="display: inline-flex; align-items: center; gap: 6px; background: rgba(224, 99, 65, 0.12); border: 1px solid rgba(224, 99, 65, 0.25); color: #E06341; font-family: var(--font-heading); font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; padding: 4px 14px; border-radius: 9999px;">
                    <i class="fa-solid fa-newspaper"></i> Warta & Riset Resmi Konsorsium
                </span>
            </div>
            <h1 class="acad-blog-hero-title">Publikasi & Warta Siber Kampus</h1>
            <p class="acad-blog-hero-desc">
                Himpunan riset ilmiah mutakhir, laporan insiden siber perguruan tinggi, standardisasi TTIS/BSSN, serta buletin berkala konsorsium keamanan siber nasional.
            </p>

            <!-- Hero Live Search Input -->
            <div class="acad-hero-search-wrap">
                <i class="fa-solid fa-magnifying-glass acad-search-icon"></i>
                <input type="search" id="acadBlogSearchInput" class="acad-blog-search-input" placeholder="Cari judul warta, riset, atau kata kunci..." autocomplete="off">
            </div>

            <!-- Category Filter Bar (Restored Original Mappings) -->
            <div class="acad-blog-filter-bar">
                <div class="acad-filter-pills" id="acadFilterPills">
                    <button type="button" class="acad-filter-pill active" data-filter="all">Semua (13)</button>
                    <button type="button" class="acad-filter-pill" data-filter="event">Munas &amp; Event</button>
                    <button type="button" class="acad-filter-pill" data-filter="partnership">Kemitraan &amp; BSSN</button>
                    <button type="button" class="acad-filter-pill" data-filter="tech">Riset &amp; Teknologi</button>
                    <button type="button" class="acad-filter-pill" data-filter="general">Warta Kampus</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Main Layout: Full-Width 3-Column Posts Grid
         ========================================================================== -->
    <main class="acad-blog-container">
        <div class="acad-blog-layout">
            <?php
            $blog_query = new WP_Query( array(
                'post_type'      => 'post',
                'posts_per_page' => -1,
                'post_status'    => 'publish',
                'orderby'        => 'date',
                'order'          => 'DESC',
            ) );

            if ( $blog_query->have_posts() ) : ?>
                <div class="acad-posts-grid" id="acadPostsGrid">
                    <?php while ( $blog_query->have_posts() ) : $blog_query->the_post(); 
                        $post_id = get_the_ID();
                        $post_title = get_the_title();
                        $post_lower = strtolower( $post_title );
                        $post_excerpt = get_the_excerpt();
                        $post_date = get_the_date( 'd F Y' );
                        $post_cats = wp_get_post_categories( $post_id, array( 'fields' => 'all' ) );
                        
                        $cat_names = array();
                        $cat_slugs = array();
                        $filter_groups = array();
                        foreach ( $post_cats as $c ) {
                            $cat_names[] = $c->name;
                            $cat_slugs[] = strtolower( $c->slug );
                            if ( $c->slug === 'event' || strpos( $c->slug, 'munas' ) !== false ) {
                                $filter_groups[] = 'event';
                            } elseif ( $c->slug === 'partnership' || strpos( $c->slug, 'bssn' ) !== false ) {
                                $filter_groups[] = 'partnership';
                            } elseif ( $c->slug === 'research' || $c->slug === 'technology' || $c->slug === 'publication' || strpos( $c->slug, 'riset' ) !== false || strpos( $c->slug, 'tech' ) !== false ) {
                                $filter_groups[] = 'tech';
                            } else {
                                $filter_groups[] = 'general';
                            }
                        }
                        if ( empty( $filter_groups ) ) $filter_groups[] = 'general';
                        
                        $data_category = implode( ' ', array_unique( array_merge( $cat_slugs, $filter_groups ) ) );
                        $badge_text = !empty( $cat_names ) ? strtoupper( implode( ', ', $cat_names ) ) : 'UNCATEGORIZED';

                        // Retrieve tags
                        $post_tags = get_the_tags( $post_id );
                        $tag_slugs = array();
                        if ( !empty( $post_tags ) && !is_wp_error( $post_tags ) ) {
                            foreach ( $post_tags as $t ) {
                                $tag_slugs[] = strtolower( $t->slug );
                            }
                        }
                        $data_tags = implode( ' ', $tag_slugs );

                        $is_upcoming = ( strpos( $post_lower, 'ke-3' ) !== false || strpos( $post_lower, 'mendatang' ) !== false );

                        // Smart Image Mapping for authentic consortium articles
                        $thumb_url = '';
                        if ( has_post_thumbnail() ) {
                            $thumb_url = get_the_post_thumbnail_url( $post_id, 'large' );
                        } else {
                            $upload_dir = home_url( '/wp-content/uploads/acadcsirt/' );
                            if ( $is_upcoming ) {
                                $thumb_url = $upload_dir . 'kegiatan-sambutan-pimpinan.png';
                            } elseif ( strpos( $post_lower, 'indosat' ) !== false || strpos( $post_lower, 'toolset' ) !== false ) {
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

                        $post_slug = get_post_field( 'post_name', $post_id );
                        $story_id_map = array(
                            4093 => 'post-141',
                            4094 => 'post-108',
                            4095 => 'post-103',
                            4096 => 'post-100',
                            4097 => 'post-93',
                            4098 => 'post-85',
                            4099 => 'post-71',
                            4100 => 'post-12',
                            4101 => 'post-13',
                            4102 => 'post-14',
                            4103 => 'post-15',
                            4104 => 'post-16',
                            4105 => 'post-17',
                            4109 => 'post-4109',
                        );
                        $assigned_story_id = isset( $story_id_map[$post_id] ) ? $story_id_map[$post_id] : 'post-' . $post_id;
                    ?>
                        <article class="acad-blog-card" data-story-id="<?php echo esc_attr( $assigned_story_id ); ?>" data-post-id="<?php echo esc_attr( $post_id ); ?>" data-post-slug="<?php echo esc_attr( $post_slug ); ?>" data-category="<?php echo esc_attr( $data_category ); ?>" data-tags="<?php echo esc_attr( $data_tags ); ?>">
                            <div class="acad-card-thumb-wrap">
                                <?php if ( !empty( $thumb_url ) ) : ?>
                                    <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $post_title ); ?>" class="acad-card-thumb-img" loading="lazy" />
                                <?php else : ?>
                                    <div class="acad-card-thumb-fallback">
                                        <i class="fa-solid fa-shield-halved acad-fallback-icon"></i>
                                        <span class="acad-fallback-watermark">ACAD-CSIRT</span>
                                    </div>
                                <?php endif; ?>
                                <span class="acad-card-badge blog-card-cat-pill"><?php echo esc_html( $badge_text ); ?></span>
                            </div>

                            <div class="acad-card-body">
                                <div class="acad-card-meta">
                                    <?php if ( $is_upcoming ) : ?>
                                        <span style="color: #E06341; font-weight: 700;"><i class="fa-regular fa-calendar-days"></i> 24 Oktober 2026</span>
                                    <?php else : ?>
                                        <span><i class="fa-regular fa-calendar"></i> <?php echo esc_html( $post_date ); ?></span>
                                    <?php endif; ?>
                                    <span><i class="fa-solid fa-shield-halved"></i> ACAD-CSIRT</span>
                                </div>
                                <h3 class="acad-card-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                <p class="acad-card-excerpt">
                                    <?php echo esc_html( wp_trim_words( get_the_excerpt(), 16, '...' ) ); ?>
                                </p>

                                <div class="acad-card-footer">
                                    <a href="<?php the_permalink(); ?>" class="acad-read-link">
                                        <span>Baca Seluruh Berita</span>
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                    <span class="acad-read-time">
                                        <i class="fa-regular fa-clock"></i> 3 mnt baca
                                    </span>
                                </div>
                            </div>
                        </article>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>

            <?php else : ?>
                <div style="text-align: center; padding: 60px 20px; background: var(--csirt-card-bg); border-radius: 20px; border: 1px solid var(--csirt-card-border);">
                    <i class="fa-solid fa-newspaper" style="font-size: 3rem; color: var(--csirt-terracotta-bright); margin-bottom: 16px;"></i>
                    <h3 style="color: var(--csirt-text-light); margin-bottom: 10px;">Belum Ada Publikasi</h3>
                    <p style="color: var(--csirt-text-muted);">Tidak ada artikel yang cocok dengan filter atau kata kunci pencarian Anda.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- ==========================================================================
         Official ACAD-CSIRT 4-Column Footer (Identical to Home)
         ========================================================================== -->
    <?php get_template_part( 'inc/acadcsirt-footer' ); ?>
</div>

<?php
// Suppress legacy Header Footer Elementor templates from rendering
add_filter( 'enable_hfe_render_footer', '__return_false', 999 );
add_filter( 'hfe_footer_enabled', '__return_false', 999 );
get_footer();
?>
