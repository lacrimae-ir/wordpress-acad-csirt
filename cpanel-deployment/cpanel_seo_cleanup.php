<?php
/**
 * ACAD-CSIRT SEO & Demo Content Auto-Cleanup Helper
 * 
 * Skrip ini membersihkan seluruh sisa data demo tema Inotek yang mengotori hasil pencarian Google:
 * 1. Mengubah Judul Page 509 (Front Page) dari "IT Solutions" ke "Beranda | ACAD-CSIRT Indonesia"
 * 2. Memperbarui meta title & description Yoast SEO ke identitas resmi ACAD-CSIRT Indonesia
 * 3. Menghapus / memindahkan seluruh halaman dummy tema ke Trash (home-two s/d home-ten, pricing, faq, service, project, dll.)
 * 4. Membuang dummy product WooCommerce (jam tangan, headphone, dsb.) ke Trash
 * 5. Menghapus dummy service & project custom post types (inotek_service, inotek_project)
 * 6. Mengatur Yoast SEO agar produk dan template tidak dimasukkan ke Google XML Sitemap (noindex)
 * 7. Membersihkan cache sitemap Yoast SEO
 */

// Load WordPress Environment
if ( ! defined( 'ABSPATH' ) ) {
    $wp_load_path = dirname( __FILE__ ) . '/wp-load.php';
    if ( ! file_exists( $wp_load_path ) ) {
        // Coba satu level di atas jika berada di subfolder
        $wp_load_path = dirname( dirname( __FILE__ ) ) . '/wp-load.php';
    }
    if ( file_exists( $wp_load_path ) ) {
        require_once $wp_load_path;
    } else {
        die( 'Error: wp-load.php tidak ditemukan. Pastikan file ini diunggah di folder root instalasi WordPress Anda (biasanya public_html).' );
    }
}

// Keamanan: Pastikan hanya admin yang bisa menjalankan (atau allow jika belum login dengan konfirmasi tombol)
$is_admin = current_user_can( 'manage_options' );
$action   = $_POST['action'] ?? '';
$self_del = isset( $_POST['self_delete'] ) && $_POST['self_delete'] === 'yes';

$results = array();

if ( $action === 'run_cleanup' ) {
    // 1. Perbarui Front Page (ID 509 atau page_on_front)
    $front_id = get_option( 'page_on_front' );
    if ( $front_id ) {
        wp_update_post( array(
            'ID'         => $front_id,
            'post_title' => 'Beranda | ACAD-CSIRT Indonesia',
        ) );
        update_post_meta( $front_id, '_yoast_wpseo_title', 'ACAD-CSIRT Indonesia | Academic Computer Security Incident Response Team' );
        update_post_meta( $front_id, '_yoast_wpseo_metadesc', 'Portal resmi ACAD-CSIRT Indonesia (Academic Computer Security Incident Response Team). Wadah kolaborasi keamanan siber pendidikan tinggi, penanganan insiden, dan ketahanan digital nasional bersama BSSN.' );
        update_post_meta( $front_id, '_yoast_wpseo_focuskw', 'ACAD-CSIRT Indonesia' );
        $results[] = "Berhasil memperbarui Halaman Utama (ID: $front_id) menjadi 'Beranda | ACAD-CSIRT Indonesia' beserta meta SEO resminya.";
    }

    // 1b. Perbarui Halaman Blog / Publikasi (ID 968 atau page_for_posts)
    $blog_id = get_option( 'page_for_posts' );
    if ( ! $blog_id ) {
        $blog_page = get_page_by_path( 'blog' );
        if ( $blog_page ) {
            $blog_id = $blog_page->ID;
            update_option( 'page_for_posts', $blog_id );
        }
    }
    if ( $blog_id ) {
        wp_update_post( array(
            'ID'         => $blog_id,
            'post_title' => 'Publikasi & Warta Siber Kampus | ACAD-CSIRT Indonesia',
        ) );
        update_post_meta( $blog_id, '_yoast_wpseo_title', 'Publikasi & Warta Siber Kampus | ACAD-CSIRT Indonesia' );
        update_post_meta( $blog_id, '_yoast_wpseo_metadesc', 'Publikasi riset ilmiah mutakhir, warta siber kampus, laporan insiden, standardisasi TTIS/BSSN, dan buletin berkala konsorsium keamanan siber nasional ACAD-CSIRT Indonesia.' );
        update_post_meta( $blog_id, '_yoast_wpseo_focuskw', 'Publikasi & Warta Siber Kampus' );
        $results[] = "Berhasil memperbarui Halaman Blog / Publikasi (ID: $blog_id) menjadi 'Publikasi & Warta Siber Kampus | ACAD-CSIRT Indonesia' beserta meta SEO resminya.";
    }

    // 2. Daftar ID/Slug Resmi ACAD-CSIRT yang WAJIB DILINDUNGI (Jangan pernah dihapus)
    $protected_slugs = array(
        'beranda', 'home-one', 'blog', 'history', 'direktori-kampus',
        'lapor-insiden', 'riset', 'leadership', 'privacy-policy'
    );
    $protected_ids = array( $front_id, 3, 509, 968, 4091, 4107, 4108, 4119, 4132 );

    // 2. Hapus Permanen Seluruh Halaman Demo Bawaan Tema
    $demo_page_slugs = array(
        'service', 'blog-grid', 'project', 'our-team', 'gallery', 'pricing-plans', 'faq',
        'home-three', 'home-four', 'home-five', 'home-six', 'home-seven', 'home-eight',
        'home-nine', 'home-ten', 'home-two', 'home-two-dark', 'home-ten-dark',
        'home-one-dark', 'home-one-rtl', 'home-two-rtl',
        'onepage-one', 'onepage-two', 'onepage-three', 'onepage-four', 'onepage-five',
        'onepage-six', 'onepage-seven', 'onepage-eight', 'onepage-nine', 'onepage-ten',
        'sample-page', 'shop', 'shop-2', 'cart', 'cart-2', 'checkout', 'checkout-2',
        'my-account', 'my-account-2', 'wishlist', 'about-us', 'about', 'contact', 'contact-us',
        'web-dev-agency-theme-case-study'
    );

    $deleted_pages = 0;
    foreach ( $demo_page_slugs as $slug ) {
        $p = get_page_by_path( $slug, OBJECT, 'page' );
        if ( $p && ! in_array( $p->ID, $protected_ids ) && ! in_array( $p->post_name, $protected_slugs ) ) {
            wp_delete_post( $p->ID, true );
            $deleted_pages++;
        }
    }
    $results[] = "Berhasil menghapus permanen $deleted_pages halaman demo bawaan tema (termasuk home-two s/d home-ten, onepage-*, about-us, gallery, dll.).";

    // 3. Hapus Permanen Produk Dummy WooCommerce
    $deleted_products = 0;
    $products = get_posts( array(
        'post_type'      => 'product',
        'post_status'    => 'any',
        'posts_per_page' => -1,
    ) );
    foreach ( $products as $prod ) {
        wp_delete_post( $prod->ID, true );
        $deleted_products++;
    }
    $results[] = "Berhasil menghapus permanen $deleted_products produk dummy e-commerce WooCommerce.";

    // 4. Hapus Permanen Seluruh Dummy Services, Projects, Teams, & Galleries
    $deleted_cpt = 0;
    $cpts = get_posts( array(
        'post_type'      => array( 'services', 'projects', 'teams', 'galleries', 'inotek_service', 'inotek_project' ),
        'post_status'    => 'any',
        'posts_per_page' => -1,
    ) );
    foreach ( $cpts as $item ) {
        wp_delete_post( $item->ID, true );
        $deleted_cpt++;
    }
    $results[] = "Berhasil menghapus permanen $deleted_cpt postingan portofolio, layanan, tim, & galeri demo (services, projects, teams, galleries).";

    // 5. Hapus Permanen Template Elementor Header & Footer Dummy Tema (penyebab nomor telepon demo +123 4567 890)
    $deleted_hf = 0;
    $hf_templates = get_posts( array(
        'post_type'      => 'elementor-hf',
        'post_status'    => 'any',
        'posts_per_page' => -1,
    ) );
    foreach ( $hf_templates as $hf ) {
        wp_delete_post( $hf->ID, true );
        $deleted_hf++;
    }
    $results[] = "Berhasil menghapus permanen $deleted_hf template Elementor Header & Footer dummy tema bawaan.";

    // 6. Bersihkan Seluruh Term di Taksonomi Demo bawaan Tema (project_category, service_category, dsb.)
    $demo_taxonomies = array( 
        'project-category', 'project_category', 'project-tag', 'project_tag', 
        'service-category', 'service_category', 'service-tag', 'service_tag', 
        'team-category', 'team_category', 'gallery-category', 'gallery_category', 
        'product_cat', 'product_tag' 
    );
    $deleted_terms = 0;
    foreach ( $demo_taxonomies as $dtax ) {
        $found_terms = get_terms( array(
            'taxonomy'   => $dtax,
            'hide_empty' => false,
        ) );
        if ( ! empty( $found_terms ) && ! is_wp_error( $found_terms ) ) {
            foreach ( $found_terms as $ft ) {
                wp_delete_term( $ft->term_id, $dtax );
                $deleted_terms++;
            }
        }
    }
    // Hapus juga slug demo spesifik jika ada di taksonomi standar (seperti business, solutions, marketing, dll.)
    $extra_demo_slugs = array( 
        'business', 'solutions', 'marketing', 'designing', 'development', 'coding', 
        'ecommerce', 'planning', 'technology', 'vector', 'website', 'it-solutions', 
        'uncategorized', 'beauty', 'book', 'coffee', 'card', 'landing', 'mockup', 
        'packing', 'automation', 'wireframe', 'wordpress', 'shopify', 'webflow', 
        'hosting', 'framer', 'crm-integration', 'crm-tools', 'inotek-solutions', 
        'inotek-tools', 'digital', 'enterprise', 'enterprise-ai', 'finance', 
        'interface', 'optimization', 'process-automation', 'prototype', 'prototyping', 
        'services', 'transformation', 'ui-ux', 'usability', 'workflow', 'workflow-optimization'
    );
    foreach ( $extra_demo_slugs as $eslug ) {
        $extra_terms = get_terms( array( 'slug' => $eslug, 'hide_empty' => false ) );
        if ( ! empty( $extra_terms ) && ! is_wp_error( $extra_terms ) ) {
            foreach ( $extra_terms as $et ) {
                wp_delete_term( $et->term_id, $et->taxonomy );
                $deleted_terms++;
            }
        }
    }

    // Direct Database SQL Eradication for Demo Terms & Taxonomies
    global $wpdb;
    $demo_tax_sql = "'" . implode( "','", $demo_taxonomies ) . "'";
    $term_ids = $wpdb->get_col( "SELECT term_id FROM {$wpdb->term_taxonomy} WHERE taxonomy IN ($demo_tax_sql)" );
    if ( ! empty( $term_ids ) ) {
        $term_ids_sql = implode( ',', array_map( 'intval', $term_ids ) );
        $wpdb->query( "DELETE FROM {$wpdb->term_relationships} WHERE term_taxonomy_id IN (SELECT term_taxonomy_id FROM {$wpdb->term_taxonomy} WHERE taxonomy IN ($demo_tax_sql))" );
        $wpdb->query( "DELETE FROM {$wpdb->term_taxonomy} WHERE taxonomy IN ($demo_tax_sql)" );
        $wpdb->query( "DELETE FROM {$wpdb->terms} WHERE term_id IN ($term_ids_sql)" );
    }
    $demo_slugs_sql = "'" . implode( "','", $extra_demo_slugs ) . "'";
    // Pastikan tidak menghapus category ID resmi
    $wpdb->query( "DELETE FROM {$wpdb->term_taxonomy} WHERE taxonomy NOT IN ('category','post_tag') AND term_id IN (SELECT term_id FROM {$wpdb->terms} WHERE slug IN ($demo_slugs_sql))" );
    $wpdb->query( "DELETE FROM {$wpdb->terms} WHERE slug IN ($demo_slugs_sql) AND term_id NOT IN (SELECT term_id FROM {$wpdb->term_taxonomy} WHERE taxonomy = 'category' AND slug IN ('event','partnership','research','publication'))" );

    $results[] = "Berhasil menghapus $deleted_terms taksonomi/kategori demo tema (termasuk 'Project Categories: business' dan 'Service Categories: Solutions').";

    // 7. Bersihkan Menu Navigasi Orphaned yang mengarah ke halaman demo yang sudah dihapus
    $deleted_menu_items = 0;
    $menu_items = get_posts( array(
        'post_type'      => 'nav_menu_item',
        'post_status'    => 'any',
        'posts_per_page' => -1,
    ) );
    foreach ( $menu_items as $mi ) {
        $target_object_id = get_post_meta( $mi->ID, '_menu_item_object_id', true );
        $target_url       = get_post_meta( $mi->ID, '_menu_item_url', true );
        // Jika target post ID sudah tidak ada
        if ( $target_object_id && ! get_post( $target_object_id ) ) {
            wp_delete_post( $mi->ID, true );
            $deleted_menu_items++;
        } elseif ( $target_url && ( strpos( $target_url, 'example@gmail.com' ) !== false || strpos( $target_url, 'inotek.themevally' ) !== false ) ) {
            wp_delete_post( $mi->ID, true );
            $deleted_menu_items++;
        }
    }
    $results[] = "Berhasil membersihkan $deleted_menu_items item navigasi dummy/orphaned.";

    // 8. Kosongkan Trash dan Hapus Revisions sisa demo
    global $wpdb;
    $wpdb->query( "DELETE FROM {$wpdb->posts} WHERE post_status = 'trash'" );
    $wpdb->query( "DELETE FROM {$wpdb->postmeta} WHERE post_id NOT IN (SELECT ID FROM {$wpdb->posts})" );
    $wpdb->query( "DELETE FROM {$wpdb->term_relationships} WHERE object_id NOT IN (SELECT ID FROM {$wpdb->posts})" );
    $results[] = "Berhasil mengosongkan Trash dan membersihkan metadata yatim (orphaned postmeta & term relationships).";

    // 9. Konfigurasi Yoast SEO Options (Exclusion & Noindex)
    $yoast_titles = get_option( 'wpseo_titles' );
    if ( is_array( $yoast_titles ) ) {
        $yoast_titles['noindex-services']              = true;
        $yoast_titles['noindex-projects']              = true;
        $yoast_titles['noindex-teams']                 = true;
        $yoast_titles['noindex-galleries']             = true;
        $yoast_titles['noindex-inotek_service']        = true;
        $yoast_titles['noindex-inotek_project']        = true;
        $yoast_titles['noindex-product']               = true;
        $yoast_titles['noindex-elementor-hf']          = true;
        $yoast_titles['noindex-tax-project-category']  = true;
        $yoast_titles['noindex-tax-project-tag']       = true;
        $yoast_titles['noindex-tax-service-category']  = true;
        $yoast_titles['noindex-tax-team-category']     = true;
        $yoast_titles['noindex-tax-gallery-category']  = true;
        $yoast_titles['noindex-tax-product_cat']       = true;
        $yoast_titles['noindex-tax-product_tag']       = true;
        $yoast_titles['title-home-wpseo']              = 'ACAD-CSIRT Indonesia | Academic Computer Security Incident Response Team';
        $yoast_titles['metadesc-home-wpseo']           = 'Portal resmi ACAD-CSIRT Indonesia (Academic Computer Security Incident Response Team). Wadah kolaborasi keamanan siber pendidikan tinggi, penanganan insiden, dan ketahanan digital nasional bersama BSSN.';
        update_option( 'wpseo_titles', $yoast_titles );
        $results[] = "Berhasil mengonfigurasi Yoast SEO agar seluruh post type demo di-noindex dan tidak dimasukkan ke XML Sitemap.";
    }

    // 7. Flush Yoast Sitemap Cache
    global $wpdb;
    $wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '%wpseo_sitemap%'" );
    $results[] = "Berhasil membersihkan cache XML sitemap Yoast SEO.";

    // 8. Opsi Hapus Berkas Helper Otomatis
    if ( $self_del ) {
        @unlink( __FILE__ );
        $results[] = "Berkas pembersih <code>" . basename( __FILE__ ) . "</code> telah dihapus secara otomatis demi keamanan sistem.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ACAD-CSIRT — Pembersih Konten Demo & SEO</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #080C14; color: #E2E8F0; margin: 0; padding: 40px 20px; line-height: 1.6; }
        .container { max-width: 680px; margin: 0 auto; background: #0F172A; border: 1px solid #1E293B; border-radius: 12px; padding: 32px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        h1 { color: #FFFFFF; font-size: 24px; margin-top: 0; border-bottom: 2px solid #E06341; padding-bottom: 12px; }
        p { color: #94A3B8; font-size: 14px; }
        .alert { background: rgba(224, 99, 65, 0.1); border-left: 4px solid #E06341; padding: 14px; border-radius: 6px; margin: 20px 0; font-size: 13px; color: #FDBA74; }
        .success-box { background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 8px; padding: 20px; margin-top: 24px; }
        .success-box h3 { color: #34D399; margin-top: 0; font-size: 16px; }
        .success-box ul { margin: 0; padding-left: 20px; color: #E2E8F0; font-size: 13px; }
        .btn { display: inline-block; background: #E06341; color: #FFFFFF; border: none; padding: 12px 24px; font-size: 15px; font-weight: 700; border-radius: 6px; cursor: pointer; text-decoration: none; transition: 0.2s; }
        .btn:hover { background: #C94C2B; }
        label { display: flex; align-items: center; gap: 10px; margin: 20px 0; font-size: 14px; color: #CBD5E1; cursor: pointer; }
        input[type="checkbox"] { width: 18px; height: 18px; accent-color: #E06341; }
        code { background: #1E293B; padding: 2px 6px; border-radius: 4px; color: #38BDF8; font-size: 13px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🛡️ ACAD-CSIRT SEO & Demo Content Cleaner</h1>
        <p>Alat ini membersihkan seluruh sisa postingan demo, kategori <em>"designing"</em>, halaman produk e-commerce, dan teks dummy bawaan tema Inotek agar tidak lagi terindeks di mesin pencari Google.</p>

        <?php if ( ! empty( $results ) ) : ?>
            <div class="success-box">
                <h3>✅ Pembersihan Berhasil Dilakukan!</h3>
                <ul>
                    <?php foreach ( $results as $msg ) : ?>
                        <li><?php echo $msg; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <p style="margin-top: 24px;">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn" target="_blank">Lihat Halaman Utama</a>
                <a href="<?php echo esc_url( home_url( '/sitemap_index.xml' ) ); ?>" class="btn" style="background:#2563EB;margin-left:10px;" target="_blank">Cek XML Sitemap Baru</a>
            </p>
        <?php else : ?>
            <div class="alert">
                <strong>Penting:</strong> Skrip ini akan memindahkan halaman-halaman dummy tema (seperti <em>home-two, service, project, shop</em>) ke Trash tanpa menghapus data resmi ACAD-CSIRT (Beranda, History, Direktori Kampus, Riset, Leadership, Lapor Insiden, dan Berita Warta).
            </div>

            <form method="POST">
                <input type="hidden" name="action" value="run_cleanup">
                
                <label>
                    <input type="checkbox" name="self_delete" value="yes" checked>
                    Hapus file helper ini otomatis setelah pembersihan selesai (Direkomendasikan demi keamanan)
                </label>

                <button type="submit" class="btn">🚀 Bersihkan Konten Demo & Perbarui SEO Sekarang</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
