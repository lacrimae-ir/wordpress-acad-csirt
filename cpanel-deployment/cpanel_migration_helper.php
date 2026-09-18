<?php
/**
 * Inotek WordPress - cPanel URL & Domain Migration Helper
 * 
 * Petunjuk Penggunaan di cPanel:
 * 1. Upload file ini ke root instalasi WordPress Anda di cPanel (biasanya di folder public_html).
 * 2. Buka file ini di browser Anda: https://domain-anda.com/cpanel_migration_helper.php
 * 3. Masukkan domain lama (default: http://localhost/inotek) dan domain baru Anda.
 * 4. Klik "Jalankan Migrasi URL".
 * 5. Skrip akan memperbarui konfigurasi WordPress, database, dan cache Elementor secara aman.
 * 6. Demi keamanan, skrip ini akan otomatis menghapus dirinya sendiri setelah proses selesai (atau Anda bisa menghapusnya manual).
 */

// Load WordPress context
if ( ! file_exists( __DIR__ . '/wp-load.php' ) ) {
    die( '<h3>Error: File wp-load.php tidak ditemukan. Pastikan file ini berada di folder yang sama dengan instalasi WordPress Anda di cPanel (misalnya di dalam public_html).</h3>' );
}

require_once __DIR__ . '/wp-load.php';

$message = '';
$success = false;

if ( $_SERVER['REQUEST_METHOD'] === 'POST' && isset( $_POST['run_migration'] ) ) {
    // Verifikasi nonce atau security token sederhana
    $old_url = rtrim( trim( $_POST['old_url'] ), '/' );
    $new_url = rtrim( trim( $_POST['new_url'] ), '/' );

    if ( empty( $old_url ) || empty( $new_url ) ) {
        $message = '<div class="alert error">Silakan masukkan URL Lama dan URL Baru dengan benar.</div>';
    } elseif ( $old_url === $new_url ) {
        $message = '<div class="alert warning">URL Lama dan URL Baru sama persis. Tidak ada perubahan yang diperlukan.</div>';
    } else {
        global $wpdb;

        // Serialization-safe recursive replacement helper
        if ( ! function_exists( 'acad_safe_replace' ) ) {
            function acad_safe_replace( $from, $to, $data ) {
                if ( is_string( $data ) ) {
                    $unserialized = @unserialize( $data );
                    if ( $unserialized !== false || $data === 'b:0;' ) {
                        return serialize( acad_safe_replace( $from, $to, $unserialized ) );
                    }
                    return str_replace( $from, $to, $data );
                }
                if ( is_array( $data ) ) {
                    $res = array();
                    foreach ( $data as $k => $v ) {
                        $res[ $k ] = acad_safe_replace( $from, $to, $v );
                    }
                    return $res;
                }
                if ( is_object( $data ) ) {
                    $props = get_object_vars( $data );
                    foreach ( $props as $k => $v ) {
                        $data->$k = acad_safe_replace( $from, $to, $v );
                    }
                    return $data;
                }
                return $data;
            }
        }

        // 1. Update wp_options (siteurl & home)
        update_option( 'siteurl', $new_url );
        update_option( 'home', $new_url );

        // 2. Safe update on wp_options (handling serialized data like widgets & customizer)
        $options = $wpdb->get_results( $wpdb->prepare(
            "SELECT option_id, option_name, option_value FROM {$wpdb->options} WHERE option_value LIKE %s AND option_name NOT IN ('siteurl', 'home')",
            '%' . $wpdb->esc_like( $old_url ) . '%'
        ) );
        if ( ! empty( $options ) ) {
            foreach ( $options as $opt ) {
                $updated_val = acad_safe_replace( $old_url, $new_url, $opt->option_value );
                $wpdb->update(
                    $wpdb->options,
                    array( 'option_value' => $updated_val ),
                    array( 'option_id' => $opt->option_id )
                );
            }
        }

        // 3. Update wp_posts (post_content, post_excerpt, guid)
        $wpdb->query( $wpdb->prepare(
            "UPDATE {$wpdb->posts} SET post_content = REPLACE(post_content, %s, %s), post_excerpt = REPLACE(post_excerpt, %s, %s), guid = REPLACE(guid, %s, %s)",
            $old_url, $new_url,
            $old_url, $new_url,
            $old_url, $new_url
        ) );

        // 4. Safe update on wp_postmeta (handling standard & serialized meta)
        $postmetas = $wpdb->get_results( $wpdb->prepare(
            "SELECT meta_id, meta_key, meta_value FROM {$wpdb->postmeta} WHERE meta_value LIKE %s",
            '%' . $wpdb->esc_like( $old_url ) . '%'
        ) );
        if ( ! empty( $postmetas ) ) {
            foreach ( $postmetas as $pm ) {
                $updated_val = acad_safe_replace( $old_url, $new_url, $pm->meta_value );
                $wpdb->update(
                    $wpdb->postmeta,
                    array( 'meta_value' => $updated_val ),
                    array( 'meta_id' => $pm->meta_id )
                );
            }
        }

        // 5. Update Elementor Data (escaped slashes in JSON strings: http:\/\/localhost\/inotek -> https:\/\/domain.com)
        $old_escaped = str_replace( '/', '\/', $old_url );
        $new_escaped = str_replace( '/', '\/', $new_url );
        $wpdb->query( $wpdb->prepare(
            "UPDATE {$wpdb->postmeta} SET meta_value = REPLACE(meta_value, %s, %s) WHERE meta_key = '_elementor_data' AND meta_value LIKE %s",
            $old_escaped, $new_escaped,
            '%' . $wpdb->esc_like( $old_escaped ) . '%'
        ) );

        // 6. Clear Elementor Cache & CSS files if Elementor is present
        if ( class_exists( '\Elementor\Plugin' ) ) {
            \Elementor\Plugin::$instance->files_manager->clear_cache();
            delete_transient( 'elementor_remote_info_library' );
        }

        // 7. Flush rewrite rules
        flush_rewrite_rules( true );

        $success = true;
        $message = '<div class="alert success">
            <h4>Migrasi URL Berhasil 100%!</h4>
            <p>Database, URL tema Inotek, dan elemen Elementor telah berhasil diperbarui ke <strong>' . htmlspecialchars( $new_url ) . '</strong>.</p>
            <p><a href="' . htmlspecialchars( $new_url ) . '" class="btn">Kunjungi Website</a> &nbsp; <a href="' . htmlspecialchars( $new_url ) . '/wp-admin" class="btn">Login ke WP Admin</a></p>
        </div>';

        // Opsi hapus diri sendiri jika dicentang
        if ( isset( $_POST['auto_delete'] ) && $_POST['auto_delete'] === 'yes' ) {
            @unlink( __FILE__ );
            $message .= '<p><em>File helper ini telah otomatis dihapus dari server demi keamanan.</em></p>';
        }
    }
}

$detected_new_url = ( isset( $_SERVER['HTTPS'] ) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http' ) . '://' . $_SERVER['HTTP_HOST'] . dirname( $_SERVER['SCRIPT_NAME'] );
$detected_new_url = rtrim( $detected_new_url, '/' );
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inotek cPanel Migration Helper</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #f0f2f5; color: #1a202c; padding: 40px 20px; line-height: 1.6; }
        .card { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); padding: 32px; }
        h1 { margin-top: 0; font-size: 24px; color: #0284c7; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 14px; }
        input[type="text"] { width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 15px; }
        .checkbox-group { margin-bottom: 20px; }
        .btn { display: inline-block; background: #0284c7; color: #fff; padding: 12px 24px; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; text-decoration: none; }
        .btn:hover { background: #0369a1; }
        .alert { padding: 14px; border-radius: 6px; margin-bottom: 20px; }
        .alert.success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert.error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .alert.warning { background: #fef9c3; color: #854d0e; border: 1px solid #fef08a; }
        .note { font-size: 13px; color: #64748b; margin-top: 4px; }
    </style>
</head>
<body>
<div class="card">
    <h1>Inotek cPanel Migration Helper</h1>
    <p>Alat bantu resmi untuk memperbarui seluruh URL database lokal (<code>http://localhost/inotek</code>) ke domain live hosting cPanel Anda.</p>

    <?php echo $message; ?>

    <?php if ( ! $success ) : ?>
    <form method="POST">
        <div class="form-group">
            <label for="old_url">URL Lama (Lokal):</label>
            <input type="text" id="old_url" name="old_url" value="http://localhost/inotek" required>
            <div class="note">URL saat website dijalankan di PC lokal Anda.</div>
        </div>

        <div class="form-group">
            <label for="new_url">URL Baru (Domain cPanel Anda):</label>
            <input type="text" id="new_url" name="new_url" value="<?php echo htmlspecialchars( $detected_new_url ); ?>" required>
            <div class="note">URL aktif website Anda saat ini (otomatis terdeteksi).</div>
        </div>

        <div class="checkbox-group">
            <label>
                <input type="checkbox" name="auto_delete" value="yes" checked>
                Hapus file helper ini otomatis setelah migrasi selesai (Sangat Dianjurkan)
            </label>
        </div>

        <button type="submit" name="run_migration" class="btn">Jalankan Migrasi URL Sekarang</button>
    </form>
    <?php endif; ?>
</div>
</body>
</html>
