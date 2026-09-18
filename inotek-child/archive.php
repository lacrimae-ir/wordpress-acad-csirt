<?php
/**
 * Archive Template - ACAD-CSIRT Indonesia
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

<!-- Dynamic Island Floating Header Navigation -->
<header class="acad-island-navbar" id="dynamicIslandHome">
    <div class="island-inner">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="island-brand" title="Beranda Resmi ACAD-CSIRT Indonesia">
            <img src="<?php echo esc_url( $theme_assets_uri ); ?>/assets/images/acadcsirt-navbar-logo.jpg?v=20260916" alt="ACAD-CSIRT Logo" class="island-brand-img" />
        </a>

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

                <button type="button" class="island-theme-toggle" id="acadThemeToggle" onclick="__toggleAcadTheme(event)" aria-label="Ganti Tema (Dark/Light)">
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
    <!-- Hero Banner for Archive -->
    <section class="acad-blog-hero">
        <div class="acad-blog-hero-inner">
            <h1 class="acad-blog-hero-title"><?php the_archive_title(); ?></h1>
            <?php if ( get_the_archive_description() ) : ?>
                <div class="acad-blog-hero-desc"><?php the_archive_description(); ?></div>
            <?php else : ?>
                <p class="acad-blog-hero-desc">Daftar publikasi dan riset terkurasi di bawah arsip kategori ini.</p>
            <?php endif; ?>

            <div class="acad-blog-filter-bar" style="justify-content: center;">
                <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="acad-filter-pill">
                    <i class="fa-solid fa-arrow-left"></i> Lihat Semua Publikasi
                </a>
            </div>
        </div>
    </section>

    <!-- Main Layout -->
    <main class="acad-blog-container">
        <div class="acad-blog-layout">
            <div class="acad-blog-main">
                <?php if ( have_posts() ) : ?>
                    <div class="acad-posts-grid">
                        <?php while ( have_posts() ) : the_post(); 
                            $post_id = get_the_ID();
                            $post_title = get_the_title();
                            $post_lower = strtolower( $post_title );
                            $post_excerpt = get_the_excerpt();
                            $post_date = get_the_date( 'd F Y' );
                            $post_cats = wp_get_post_categories( $post_id, array( 'fields' => 'all' ) );
                            $cat_label = !empty( $post_cats ) ? $post_cats[0]->name : 'Warta';

                            $thumb_url = '';
                            if ( has_post_thumbnail() ) {
                                $thumb_url = get_the_post_thumbnail_url( $post_id, 'large' );
                            } else {
                                $upload_dir = home_url( '/wp-content/uploads/acadcsirt/' );
                                if ( strpos( $post_lower, 'indosat' ) !== false ) $thumb_url = $upload_dir . 'news-indosat-gathering.jpg';
                                elseif ( strpos( $post_lower, 'defacement' ) !== false ) $thumb_url = $upload_dir . 'news-defacement.jpg';
                                elseif ( strpos( $post_lower, 'audiensi' ) !== false || strpos( $post_lower, 'bssn' ) !== false ) $thumb_url = $upload_dir . 'news-audiensi-bssn.jpg';
                                elseif ( strpos( $post_lower, 'maranatha' ) !== false ) $thumb_url = $upload_dir . 'news-munas-maranatha.jpg';
                                elseif ( strpos( $post_lower, 'munas' ) !== false ) $thumb_url = $upload_dir . 'news-munas-poster.jpg';
                            }
                        ?>
                            <article class="acad-blog-card">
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
                        <h3 style="color: var(--csirt-text-light); margin-bottom: 10px;">Belum Ada Publikasi</h3>
                        <p style="color: var(--csirt-text-muted);">Tidak ada artikel dalam arsip kategori ini.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <aside class="acad-blog-sidebar">
                <div class="acad-sidebar-widget">
                    <h4 class="acad-widget-title"><i class="fa-solid fa-magnifying-glass"></i> Cari Publikasi</h4>
                    <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="position: relative;">
                        <input type="search" name="s" class="acad-blog-search-input" placeholder="Ketik kata kunci..." style="padding-right: 44px;" required>
                        <button type="submit" class="acad-blog-search-btn" aria-label="Cari">
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </form>
                </div>

                <div class="acad-sidebar-widget">
                    <h4 class="acad-widget-title"><i class="fa-solid fa-folder-open"></i> Kategori Publikasi</h4>
                    <ul class="acad-cat-list" id="acadCatListArchive">
                        <?php
                        $categories = get_categories( array( 'orderby' => 'count', 'order' => 'DESC', 'hide_empty' => 0 ) );
                        $cat_counter = 0;
                        foreach ( $categories as $category ) :
                            $cat_counter++;
                            $is_extra = ($cat_counter > 4);
                        ?>
                            <li class="acad-cat-item<?php echo $is_extra ? ' acad-cat-item-extra' : ''; ?>"<?php echo $is_extra ? ' style="display: none;"' : ''; ?>>
                                <a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>">
                                    <span><?php echo esc_html( $category->name ); ?></span>
                                    <span class="acad-cat-count"><?php echo esc_html( $category->count ); ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php if ( count( $categories ) > 4 ) : ?>
                        <div class="acad-cat-load-more-wrap">
                            <button type="button" class="acad-cat-load-more-btn" aria-label="Lihat Kategori Lainnya">
                                <span class="cat-load-text">Lihat Kategori Lainnya</span>
                                <i class="fa-solid fa-chevron-down"></i>
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </aside>
        </div>
    </main>

    <!-- Footer -->
    <footer class="acad-home-footer">
        <div class="acad-footer-container">
            <div class="acad-footer-grid">
                <div class="acad-footer-col">
                    <div class="acad-footer-logo-wrap">
                        <img src="<?php echo esc_url( $theme_assets_uri ); ?>/assets/images/acadcsirt-navbar-logo.jpg?v=20260916" alt="ACAD-CSIRT Logo" class="acad-footer-logo-img">
                    </div>
                    <p>ACAD-CSIRT adalah konsorsium koordinasi pertahanan dan tanggap insiden siber perguruan tinggi di Indonesia.</p>
                </div>
                <div class="acad-footer-col">
                    <h4>Navigasi</h4>
                    <ul class="acad-footer-links">
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Semua Publikasi</a></li>
                    </ul>
                </div>
                <div class="acad-footer-col">
                    <h4>Sekretariat</h4>
                    <p>Gedung Rektorat & Pusat Riset Siber, Indonesia.<br>sekretariat@acad-csirt.id</p>
                </div>
                <div class="acad-footer-col">
                    <h4>Kepatuhan</h4>
                    <p>RFC 2350 Profile Compliant • BSSN TTIS Guidelines • UU No. 27/2022 (PDP)</p>
                </div>
            </div>
            <div class="acad-footer-bottom-row">
                <div class="acad-footer-copy">&copy; <?php echo date('Y'); ?> ACAD-CSIRT Indonesia.</div>
                <div class="acad-footer-compliance">RFC 2350 Profile Compliant</div>
            </div>
        </div>
    </footer>
</div>

<?php
add_filter( 'enable_hfe_render_footer', '__return_false', 999 );
add_filter( 'hfe_footer_enabled', '__return_false', 999 );
get_footer();
?>
