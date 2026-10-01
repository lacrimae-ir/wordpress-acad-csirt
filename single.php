<?php
/**
 * Single Article Template - ACAD-CSIRT Indonesia
 * Academic Computer Security Incident Response Team
 *
 * @package Inotek
 */

get_header();

$theme_assets_uri = get_stylesheet_directory_uri();
$asset_ver = '3.0.' . time();
?>

<!-- Early Theme Detection Script -->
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

<!-- Google Fonts Preconnect -->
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
                <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>" class="island-link">Services</a>
                <a href="<?php echo esc_url( home_url( '/#incident' ) ); ?>" class="island-link">Incident Response</a>
                <a href="<?php echo esc_url( home_url( '/#research' ) ); ?>" class="island-link">Research</a>
                <a href="<?php echo esc_url( home_url( '/#activities' ) ); ?>" class="island-link">Events</a>
                <a href="<?php echo esc_url( home_url( '/#news' ) ); ?>" class="island-link active">News</a>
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
        <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>" class="island-drawer-link">Services</a>
        <a href="<?php echo esc_url( home_url( '/#incident' ) ); ?>" class="island-drawer-link">Incident Response</a>
        <a href="<?php echo esc_url( home_url( '/#research' ) ); ?>" class="island-drawer-link">Research</a>
        <a href="<?php echo esc_url( home_url( '/#activities' ) ); ?>" class="island-drawer-link">Events</a>
        <a href="<?php echo esc_url( home_url( '/#news' ) ); ?>" class="island-drawer-link active">News</a>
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
    <?php while ( have_posts() ) : the_post(); 
        $post_id = get_the_ID();
        $post_title = get_the_title();
        $post_lower = strtolower( $post_title );
        $post_date = get_the_date( 'd F Y' );
        $post_cats = wp_get_post_categories( $post_id, array( 'fields' => 'all' ) );
        $cat_label = !empty( $post_cats ) ? $post_cats[0]->name : 'Warta Siber';

        $is_upcoming = ( $post_id === 4109 || strpos( $post_lower, 'aptikom' ) !== false || strpos( $post_lower, 'ke-3' ) !== false || strpos( $post_lower, 'mendatang' ) !== false );

        $thumb_url = $is_upcoming ? acadcsirt_asset_url( 'kegiatan-sambutan-pimpinan.png' ) : acadcsirt_get_post_thumbnail_url( $post_id, 'full' );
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
            4133 => 'post-4133',
        );
        $assigned_story_id = isset( $story_id_map[$post_id] ) ? $story_id_map[$post_id] : 'post-' . $post_id;
    ?>
        <article class="acad-single-article" data-story-id="<?php echo esc_attr( $assigned_story_id ); ?>" data-post-id="<?php echo esc_attr( $post_id ); ?>" data-post-slug="<?php echo esc_attr( $post_slug ); ?>">
            <div style="margin-bottom: 24px;">
                <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="acad-read-link">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Publikasi
                </a>
            </div>

            <header class="acad-single-header">
                <div style="margin-bottom: 12px; display: flex; justify-content: center; gap: 10px; flex-wrap: wrap;">
                    <?php if ( $is_upcoming ) : ?>
                        <span style="display: inline-flex; align-items: center; gap: 6px; background: #E06341; color: #FFFFFF; font-family: var(--font-heading); font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; padding: 5px 14px; border-radius: 9999px;">
                            <i class="fa-solid fa-calendar-check"></i> Acara Mendatang
                        </span>
                    <?php endif; ?>
                    <?php if ( !empty( $post_cats ) ) : ?>
                        <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="acad-cat-pill-link acad-pill-<?php echo esc_attr( strtolower( $post_cats[0]->slug ) ); ?>" style="font-size: 0.82rem; padding: 5px 14px; text-decoration: none;">
                            <i class="fa-solid fa-folder-open"></i> <?php echo esc_html( $post_cats[0]->name ); ?>
                        </a>
                    <?php endif; ?>
                </div>
                <h1 class="acad-single-title"><?php the_title(); ?></h1>
                <div class="acad-card-meta" style="justify-content: center; gap: 20px;">
                    <?php if ( $is_upcoming ) : ?>
                        <span style="font-size: 1.05rem; font-weight: 700; color: #E06341;"><i class="fa-regular fa-calendar-days"></i> 8–10 Oktober 2026</span>
                        <span><i class="fa-solid fa-shield"></i> ACAD-CSIRT Indonesia</span>
                        <span><i class="fa-regular fa-clock"></i> 3 Menit Baca</span>
                    <?php else : ?>
                        <span><i class="fa-regular fa-calendar"></i> <?php echo esc_html( $post_date ); ?></span>
                        <span><i class="fa-solid fa-shield"></i> ACAD-CSIRT Indonesia</span>
                        <span><i class="fa-regular fa-clock"></i> 3 Menit Baca</span>
                    <?php endif; ?>
                </div>
            </header>

            <?php if ( !empty( $thumb_url ) ) : ?>
                <div style="text-align: center; margin-bottom: 36px;">
                    <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $post_title ); ?>" class="acad-single-featured-img" onerror="if(!this.dataset.fallback){this.dataset.fallback='1';this.src='<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/acadcsirt/' ); ?>' + this.src.split('/').pop().split('?')[0];}">
                </div>
            <?php endif; ?>

            <div class="acad-single-content">
                <?php 
                $content = get_the_content();
                $content = apply_filters( 'the_content', $content );
                
                // 1. If post has a featured image, remove any duplicate image matching the featured image or alt text
                if ( !empty( $thumb_url ) ) {
                    // Remove top poster image if this is MUNAS II (post-100) or Audiensi (post-103)
                    $content = preg_replace( '/<div[^>]*text-align:\s*center[^>]*>\s*<img[^>]+(?:12\.jpg|news-munas-poster|Poster MUNAS)[^>]*>\s*<\/div>/is', '', $content );
                    $content = preg_replace( '/<div[^>]*text-align:\s*center[^>]*>\s*<img[^>]+(?:11\.jpg|news-audiensi-bssn|Audiensi ACAD-CSIRT)[^>]*>\s*<\/div>/is', '', $content );
                }
                
                // 2. Map dead remote domain images to local assets
                $content = str_replace( 'https://acad-csirt.org/wp-content/uploads/2026/02/11.jpg', acadcsirt_asset_url( 'news-audiensi-bssn.jpg' ), $content );
                $content = str_replace( 'https://acad-csirt.org/wp-content/uploads/2026/02/12.jpg', acadcsirt_asset_url( 'news-munas-poster.jpg' ), $content );
                $content = str_replace( 'https://acad-csirt.org/wp-content/uploads/2026/02/15-1-1024x657.jpg', acadcsirt_asset_url( 'cached/15-1-1024x657.jpg' ), $content );
                $content = str_replace( 'https://acad-csirt.org/wp-content/uploads/2026/02/IMG_1027.jpg', acadcsirt_asset_url( 'cached/IMG_1027.jpg' ), $content );
                $content = str_replace( 'https://acad-csirt.org/wp-content/uploads/2026/02/IMG_7493-scaled.jpg', acadcsirt_asset_url( 'cached/IMG_7493-scaled.jpg' ), $content );
                $content = str_replace( 'https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-19-at-00.22.32-1.jpeg', acadcsirt_asset_url( 'cached/WhatsApp-Image-2024-06-19-at-00.22.32-1.jpeg' ), $content );
                $content = str_replace( 'https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-20-at-21.57.22-1-1.jpeg', acadcsirt_asset_url( 'news-kampus-bahaya-siber.jpg' ), $content );
                $content = str_replace( 'https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-20-at-21.57.22-2-1.jpeg', acadcsirt_asset_url( 'cached/WhatsApp-Image-2024-06-20-at-21.57.22-2-1.jpeg' ), $content );
                $content = str_replace( 'https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-20-at-21.57.23-1-1.jpeg', acadcsirt_asset_url( 'cached/WhatsApp-Image-2024-06-20-at-21.57.23-1-1.jpeg' ), $content );
                $content = str_replace( '/wp-content/uploads/acadcsirt/news-mou-bssn-infoguard.jpg', acadcsirt_asset_url( 'news-mou-bssn-infoguard.jpg' ), $content );
                $content = str_replace( '/wp-content/uploads/acadcsirt/news-mou-bssn-group.jpg', acadcsirt_asset_url( 'news-mou-bssn-group.jpg' ), $content );
                $content = str_replace( '/wp-content/uploads/acadcsirt/news-mou-bssn-signing.jpg', acadcsirt_asset_url( 'news-mou-bssn-signing.jpg' ), $content );
                // 3. Remove inline white backgrounds and dark text colors from legacy scraped articles
                $content = preg_replace( '/background-color:\s*#fcfcfc;?/i', 'background: rgba(255, 255, 255, 0.04); border-left: 4px solid #E06341;', $content );
                $content = preg_replace( '/background:\s*#f9f9f9;?/i', 'background: rgba(255, 255, 255, 0.04);', $content );
                $content = preg_replace( '/background-color:\s*#f9f9f9;?/i', 'background: rgba(255, 255, 255, 0.04);', $content );
                $content = preg_replace( '/background:\s*#f4f4f4;?/i', 'background: rgba(255, 255, 255, 0.04);', $content );
                $content = preg_replace( '/background-color:\s*#f2f2f2;?/i', 'background: rgba(224, 99, 65, 0.1);', $content );
                $content = preg_replace( '/color:\s*#(?:000|333|444|555|666);?/i', '', $content );
                $content = preg_replace( '/border-left:\s*4px solid #444;?/i', 'border-left: 4px solid #E06341;', $content );
                $content = preg_replace( '/border-left:\s*3px solid #333;?/i', 'border-left: 3px solid #E06341;', $content );
                $content = preg_replace( '/border-left:\s*5px solid #004085;?/i', 'border-left: 4px solid #E06341;', $content );
                $content = preg_replace( '/border-bottom:\s*1px solid #000;?/i', 'border-bottom: 1px solid rgba(255, 255, 255, 0.15);', $content );
                $content = preg_replace( '/border-top:\s*1px solid #000;?/i', 'border-top: 1px solid rgba(255, 255, 255, 0.15);', $content );
                $content = preg_replace( '/border-top:\s*1px solid #eee;?/i', 'border-top: 1px solid rgba(255, 255, 255, 0.1);', $content );
                $content = preg_replace( '/border-bottom:\s*1px solid #ddd;?/i', 'border-bottom: 1px solid rgba(255, 255, 255, 0.1);', $content );
                $content = preg_replace( '/border:\s*1px solid #(?:ddd|eee);?/i', 'border: 1px solid rgba(255, 255, 255, 0.12);', $content );
                
                echo $content;
                ?>
            </div>
            <script>
            (function() {
                var container = document.querySelector('.acad-single-content');
                if (!container) return;

                // 1. Clean inline colors so CSS handles Dark Mode (#FFFFFF) and Light Mode (#334155) dynamically
                function syncArticleColors() {
                    var textNodes = container.querySelectorAll('p, div, span, li, ol, ul, table, tr, td, th, strong, em, i, b, h1, h2, h3, h4, h5, h6, a');
                    textNodes.forEach(function(el) {
                        el.style.removeProperty('color');
                    });
                }
                syncArticleColors();
                window.addEventListener('acadThemeChange', syncArticleColors);
                window.addEventListener('acad-theme-change', syncArticleColors);
                window.addEventListener('acad:themeChanged', syncArticleColors);
                if (window.MutationObserver) {
                    var themeObs = new MutationObserver(function(mutations) {
                        for (var i = 0; i < mutations.length; i++) {
                            if (mutations[i].attributeName === 'data-theme') {
                                syncArticleColors();
                                break;
                            }
                        }
                    });
                    themeObs.observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });
                }

                // 2. Resolve image URLs & graceful error fallbacks
                var imgs = container.querySelectorAll('img');
                imgs.forEach(function(img) {
                    var src = img.getAttribute('src') || '';
                    if (!src || src.indexOf('URL_GAMBAR') !== -1 || src.trim() === '') {
                        var p = img.parentElement;
                        if (p && p.tagName === 'DIV' && p.children.length === 1) p.remove();
                        else img.remove();
                    } else {
                        if (window.resolveAssetUrl) img.src = window.resolveAssetUrl(src);
                        img.addEventListener('error', function() {
                            var p = this.parentElement;
                            if (p && p.tagName === 'DIV' && p.children.length === 1) p.remove();
                            else this.remove();
                        });
                    }
                });
            })();
            </script>

            <?php
            $post_tags = get_the_tags( $post_id );
            if ( !empty( $post_tags ) && !is_wp_error( $post_tags ) ) :
            ?>
            <div style="margin: 36px 0 20px; padding: 14px 18px; background: rgba(0, 0, 0, 0.15); border-radius: 12px; border: 1px solid var(--csirt-card-border); display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <span style="font-family: var(--font-heading); font-size: 0.85rem; font-weight: 700; color: var(--csirt-text-muted);"><i class="fa-solid fa-tags" style="color: var(--csirt-terracotta-bright);"></i> <span class="acad-single-tag-label" data-lang-id="Tag Artikel:" data-lang-en="Article Tags:">Tag Artikel:</span></span>
                <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                    <?php foreach ( $post_tags as $t ) : ?>
                        <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="acad-card-tag-pill" style="text-decoration: none;">
                            #<span class="acad-tag-name"><?php echo esc_html( $t->name ); ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid var(--csirt-card-border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                <div>
                    <span class="acad-single-share-label" style="font-family: var(--font-heading); font-size: 0.90rem; font-weight: 700; color: var(--csirt-text-muted);" data-lang-id="Bagikan Artikel:" data-lang-en="Share Article:">Bagikan Artikel:</span>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode( get_permalink() ); ?>" target="_blank" rel="noopener" style="margin-left: 10px; color: var(--csirt-terracotta-bright); font-size: 1.2rem;"><i class="fa-brands fa-linkedin"></i></a>
                    <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode( get_permalink() ); ?>&text=<?php echo urlencode( get_the_title() ); ?>" target="_blank" rel="noopener" style="margin-left: 10px; color: var(--csirt-terracotta-bright); font-size: 1.2rem;"><i class="fa-brands fa-x-twitter"></i></a>
                </div>
                <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="acad-filter-pill">
                    <i class="fa-solid fa-list"></i> Lihat Publikasi Lainnya
                </a>
            </div>
        </article>
    <?php endwhile; ?>

    <!-- Official ACAD-CSIRT 2-Column ADIGSI-Style Footer -->
    <?php get_template_part( 'inc/acadcsirt-footer' ); ?>
</div>

<?php
add_filter( 'enable_hfe_render_footer', '__return_false', 999 );
add_filter( 'hfe_footer_enabled', '__return_false', 999 );
get_footer();
?>
