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

    // 2. Daftar Slug Halaman Demo Tema yang Wajib Dibuang ke Trash
    $demo_page_slugs = array(
        'service', 'blog-grid', 'project', 'our-team', 'gallery', 'pricing-plans', 'faq',
        'home-three', 'home-four', 'home-five', 'home-six', 'home-seven', 'home-eight',
        'home-nine', 'home-ten', 'home-two', 'home-two-dark', 'home-ten-dark',
        'home-one-dark', 'home-one-rtl', 'home-two-rtl',
        'onepage-one', 'onepage-two', 'onepage-three', 'onepage-four', 'onepage-five',
        'onepage-six', 'onepage-seven', 'onepage-eight', 'onepage-nine', 'onepage-ten',
        'sample-page', 'shop', 'shop-2', 'cart', 'cart-2', 'checkout', 'checkout-2',
        'my-account', 'my-account-2', 'wishlist', 'about-us', 'about'
    );

    $trashed_pages = 0;
    foreach ( $demo_page_slugs as $slug ) {
        $p = get_page_by_path( $slug, OBJECT, 'page' );
        if ( $p && $p->ID != $front_id ) {
            wp_trash_post( $p->ID );
            $trashed_pages++;
        }
    }
    $results[] = "Berhasil memindahkan $trashed_pages halaman demo bawaan tema ke Trash.";

    // 3. Buang Produk Dummy WooCommerce ke Trash
    $trashed_products = 0;
    $products = get_posts( array(
        'post_type'      => 'product',
        'post_status'    => 'any',
        'posts_per_page' => -1,
    ) );
    foreach ( $products as $prod ) {
        wp_trash_post( $prod->ID );
        $trashed_products++;
    }
    $results[] = "Berhasil memindahkan $trashed_products produk dummy WooCommerce ke Trash.";

    // 4. Buang Inotek Dummy Services, Projects, Teams, & Galleries ke Trash
    $trashed_cpt = 0;
    $cpts = get_posts( array(
        'post_type'      => array( 'services', 'projects', 'teams', 'galleries', 'inotek_service', 'inotek_project' ),
        'post_status'    => 'any',
        'posts_per_page' => -1,
    ) );
    foreach ( $cpts as $item ) {
        wp_trash_post( $item->ID );
        $trashed_cpt++;
    }
    $results[] = "Berhasil memindahkan $trashed_cpt layanan, proyek, tim, & galeri dummy (services, projects, teams, galleries) ke Trash.";

    // 5. Bersihkan Seluruh Term di Taksonomi Demo bawaan Tema (project-category, project-tag, dsb.)
    $demo_taxonomies = array( 'project-category', 'project-tag', 'service-category', 'team-category', 'gallery-category' );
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
    // Hapus juga slug demo spesifik jika ada di taksonomi standar
    $extra_demo_slugs = array( 'designing', 'development', 'design-branding', 'website' );
    foreach ( $extra_demo_slugs as $eslug ) {
        $extra_terms = get_terms( array( 'slug' => $eslug, 'hide_empty' => false ) );
        if ( ! empty( $extra_terms ) && ! is_wp_error( $extra_terms ) ) {
            foreach ( $extra_terms as $et ) {
                wp_delete_term( $et->term_id, $et->taxonomy );
                $deleted_terms++;
            }
        }
    }
    $results[] = "Berhasil menghapus $deleted_terms taksonomi demo bawaan tema (termasuk 'project-category/website' dan 'designing').";

    // 6. Konfigurasi Yoast SEO Options (Exclusion & Noindex)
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
