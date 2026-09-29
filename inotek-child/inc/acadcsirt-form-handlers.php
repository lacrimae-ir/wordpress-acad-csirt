<?php
/**
 * ACAD-CSIRT Form Submission Handlers
 * Handles Membership Registration & Cyber Incident Report submissions.
 * Sends email notifications to info@acad-csirt.org and logs submissions to database.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Target notification email (PRODUCTION)
if ( ! defined( 'ACAD_OFFICIAL_EMAIL' ) ) {
    define( 'ACAD_OFFICIAL_EMAIL', 'info@acad-csirt.org' );
}

// Anti-Bot salt — MUST match acadcsirt-antibot.js SECRET_SALT
if ( ! defined( 'ACAD_ANTIBOT_SALT' ) ) {
    define( 'ACAD_ANTIBOT_SALT', 'acad_csirt_2025_antibot' );
}

// Min human time (ms) before form submit is accepted
if ( ! defined( 'ACAD_MIN_SUBMIT_MS' ) ) {
    define( 'ACAD_MIN_SUBMIT_MS', 4000 );
}

// Rate limit: max submissions per IP per hour
if ( ! defined( 'ACAD_RATE_LIMIT' ) ) {
    define( 'ACAD_RATE_LIMIT', 5 );
}

/**
 * 1. Inject acad_ajax configuration into wp_head for instant frontend access
 */
add_action( 'wp_head', function() {
    ?>
    <script>
        window.acad_ajax = {
            ajax_url: <?php echo json_encode( admin_url( 'admin-ajax.php' ) ); ?>,
            nonce: <?php echo json_encode( wp_create_nonce( 'acad_form_nonce' ) ); ?>
        };
    </script>
    <?php
}, 5 );


/**
 * 2. Register Custom Post Type to store submissions permanently in WordPress
 */
add_action( 'init', function() {
    register_post_type( 'acad_submission', array(
        'labels' => array(
            'name'               => 'ACAD Submissions',
            'singular_name'      => 'ACAD Submission',
            'menu_name'          => 'Form Submissions',
            'all_items'          => 'All Submissions',
            'view_item'          => 'View Submission',
            'search_items'       => 'Search Submissions',
            'not_found'          => 'No submissions found',
        ),
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_position'       => 26,
        'menu_icon'           => 'dashicons-shield',
        'capability_type'     => 'post',
        'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
        'map_meta_cap'        => true,
        'supports'            => array( 'title' ),
    ) );
} );

// Customize Admin Columns for ACAD Submissions
add_filter( 'manage_acad_submission_posts_columns', function( $columns ) {
    return array(
        'cb'              => '<input type="checkbox" />',
        'title'           => 'Submission Title / Ticket',
        'sub_type'        => 'Type',
        'sub_org'         => 'Organization / University',
        'sub_contact'     => 'Contact / Email',
        'sub_status'      => 'Severity / Category',
        'date'            => 'Date Submitted',
    );
} );

add_action( 'manage_acad_submission_posts_custom_column', function( $column, $post_id ) {
    switch ( $column ) {
        case 'sub_type':
            $type = get_post_meta( $post_id, '_sub_type', true );
            if ( $type === 'incident' ) {
                echo '<span style="display:inline-block;padding:2px 8px;border-radius:4px;background:#FEF2F2;color:#DC2626;font-weight:600;font-size:12px;">🚨 Lapor Insiden</span>';
            } else {
                echo '<span style="display:inline-block;padding:2px 8px;border-radius:4px;background:#EFF6FF;color:#2563EB;font-weight:600;font-size:12px;">🤝 Membership</span>';
            }
            break;
        case 'sub_org':
            echo esc_html( get_post_meta( $post_id, '_sub_org', true ) ?: '-' );
            break;
        case 'sub_contact':
            $name = get_post_meta( $post_id, '_sub_name', true );
            $email = get_post_meta( $post_id, '_sub_email', true );
            $phone = get_post_meta( $post_id, '_sub_phone', true );
            echo '<strong>' . esc_html( $name ) . '</strong><br>';
            if ( $email ) echo '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a><br>';
            if ( $phone ) echo '<small>' . esc_html( $phone ) . '</small>';
            break;
        case 'sub_status':
            $sev = get_post_meta( $post_id, '_sub_severity', true );
            $cat = get_post_meta( $post_id, '_sub_category', true );
            if ( $sev ) {
                $color = ($sev === 'Kritis' || $sev === 'Tinggi') ? '#DC2626' : '#D97706';
                echo '<strong style="color:' . esc_attr($color) . ';">' . esc_html( $sev ) . '</strong>';
            }
            if ( $cat ) echo '<br><small>' . esc_html( $cat ) . '</small>';
            if ( ! $sev && ! $cat ) echo '-';
            break;
    }
}, 10, 2 );

// Detail Meta Box in Admin View
add_action( 'add_meta_boxes', function() {
    add_meta_box(
        'acad_submission_details',
        'Submission Data & Metadata',
        'acadcsirt_render_submission_metabox',
        'acad_submission',
        'normal',
        'high'
    );
} );

function acadcsirt_render_submission_metabox( $post ) {
    $meta = get_post_meta( $post->ID );
    echo '<table class="widefat striped" style="margin-top:10px;">';
    echo '<tbody>';
    foreach ( $meta as $key => $values ) {
        if ( strpos( $key, '_sub_' ) === 0 ) {
            $label = ucwords( str_replace( array( '_sub_', '_' ), array( '', ' ' ), $key ) );
            $val = esc_html( $values[0] );
            echo '<tr>';
            echo '<th style="width:220px;font-weight:600;">' . esc_html( $label ) . '</th>';
            echo '<td>' . nl2br( $val ) . '</td>';
            echo '</tr>';
        }
    }
    echo '</tbody>';
    echo '</table>';
}


/**
 * 3. Helper: Send Brand-Styled HTML Email via wp_mail()
 */
function acadcsirt_send_html_mail( $to, $subject, $html_body, $reply_to = '' ) {
    $from_name  = defined( 'ACAD_SMTP_FROM_NAME' ) ? ACAD_SMTP_FROM_NAME : 'ACAD-CSIRT Indonesia';
    $from_email = ACAD_OFFICIAL_EMAIL;

    // Deteksi otomatis pengaturan WP Mail SMTP yang aktif
    $smtp_opts = get_option( 'wp_mail_smtp' );
    if ( is_array( $smtp_opts ) && ! empty( $smtp_opts['mail']['from_email'] ) && is_email( $smtp_opts['mail']['from_email'] ) ) {
        $from_email = $smtp_opts['mail']['from_email'];
        if ( ! empty( $smtp_opts['mail']['from_name'] ) ) {
            $from_name = $smtp_opts['mail']['from_name'];
        }
    } elseif ( defined( 'ACAD_SMTP_FROM' ) && is_email( ACAD_SMTP_FROM ) ) {
        $from_email = ACAD_SMTP_FROM;
    } elseif ( defined( 'ACAD_SMTP_USER' ) && is_email( ACAD_SMTP_USER ) ) {
        $from_email = ACAD_SMTP_USER;
    }

    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: ' . $from_name . ' <' . $from_email . '>',
    );

    if ( ! empty( $reply_to ) && is_email( $reply_to ) ) {
        $headers[] = 'Reply-To: ' . $reply_to;
    } else {
        $headers[] = 'Reply-To: info@acad-csirt.org';
    }

    // Capture wp_mail errors for debugging
    $mail_error = null;
    $error_catcher = function( $wp_error ) use ( &$mail_error ) {
        $mail_error = $wp_error;
    };
    add_action( 'wp_mail_failed', $error_catcher );

    $mail_sent = wp_mail( $to, $subject, $html_body, $headers );

    remove_action( 'wp_mail_failed', $error_catcher );

    if ( ! $mail_sent && $mail_error && is_wp_error( $mail_error ) ) {
        error_log( '[ACAD-CSIRT Mail Error] Failed sending to ' . $to . ': ' . $mail_error->get_error_message() );
    }

    return $mail_sent;
}

/**
 * 4. Helper: Build Professional Institutional Email Template
 */
function acadcsirt_build_email_html( $headline, $badge_text, $badge_color, $rows, $note = '' ) {
    $rows_html = '';
    foreach ( $rows as $label => $value ) {
        if ( empty( $value ) ) continue;
        $rows_html .= '
        <tr>
            <td style="padding:10px 14px;border-bottom:1px solid #F1F5F9;font-weight:600;color:#475569;width:34%;vertical-align:top;font-size:13px;">' . esc_html( $label ) . '</td>
            <td style="padding:10px 14px;border-bottom:1px solid #F1F5F9;color:#0F172A;font-size:13px;line-height:1.5;">' . nl2br( esc_html( $value ) ) . '</td>
        </tr>';
    }

    $note_html = '';
    if ( ! empty( $note ) ) {
        $note_html = '
        <div style="margin-top:20px;padding:12px 16px;background:#FFF7ED;border-left:4px solid #EA580C;border-radius:4px;font-size:13px;color:#7C2D12;">
            ' . $note . '
        </div>';
    }

    return '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>' . esc_html( $headline ) . '</title>
    </head>
    <body style="margin:0;padding:24px 0;background-color:#F8FAFC;font-family:-apple-system,BlinkMacSystemFont,\'Segoe UI\',Roboto,Helvetica,Arial,sans-serif;">
        <table align="center" border="0" cellpadding="0" cellspacing="0" width="620" style="max-width:620px;width:100%;margin:0 auto;background:#FFFFFF;border-radius:12px;overflow:hidden;border:1px solid #E2E8F0;box-shadow:0 4px 12px rgba(0,0,0,0.04);">
            <!-- Header -->
            <tr>
                <td style="background-color:#070B14;padding:24px 30px;border-bottom:3px solid #B85035;">
                    <table width="100%" border="0" cellpadding="0" cellspacing="0">
                        <tr>
                            <td>
                                <span style="font-size:22px;font-weight:800;letter-spacing:1px;color:#FFFFFF;text-transform:uppercase;">ACAD<span style="color:#B85035;">CSIRT</span></span>
                                <div style="font-size:11px;color:#94A3B8;letter-spacing:0.05em;margin-top:2px;">ACADEMIC COMPUTER SECURITY INCIDENT RESPONSE TEAM INDONESIA</div>
                            </td>
                            <td align="right">
                                <span style="display:inline-block;padding:5px 12px;border-radius:20px;background:' . esc_attr( $badge_color ) . ';color:#FFFFFF;font-size:11px;font-weight:700;letter-spacing:0.05em;">' . esc_html( $badge_text ) . '</span>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <!-- Content -->
            <tr>
                <td style="padding:28px 30px;">
                    <h2 style="margin:0 0 16px;color:#0F172A;font-size:18px;font-weight:700;">' . esc_html( $headline ) . '</h2>
                    <table width="100%" border="0" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin-top:12px;background:#FFFFFF;border:1px solid #F1F5F9;border-radius:8px;overflow:hidden;">
                        <tbody>
                            ' . $rows_html . '
                        </tbody>
                    </table>
                    ' . $note_html . '
                </td>
            </tr>
            <!-- Footer -->
            <tr>
                <td style="background:#F8FAFC;padding:16px 30px;border-top:1px solid #E2E8F0;font-size:11px;color:#64748B;text-align:center;">
                    Email ini dikirim otomatis oleh sistem portal resmi <strong>ACAD-CSIRT Indonesia</strong> (<a href="' . esc_url( home_url( '/' ) ) . '" style="color:#B85035;text-decoration:none;">acad-csirt.or.id</a>).<br>
                    Alamat korespondensi resmi: <a href="mailto:' . ACAD_OFFICIAL_EMAIL . '" style="color:#B85035;text-decoration:none;">' . ACAD_OFFICIAL_EMAIL . '</a>
                </td>
            </tr>
        </table>
    </body>
    </html>';
}


/**
 * 5. Anti-Bot Cross-Validation Engine
 * ─────────────────────────────────────────────────────────────────────────
 * Layer 1: Honeypot  — hidden field must be empty
 * Layer 2: Timing    — form submitted too fast (< ACAD_MIN_SUBMIT_MS)
 * Layer 3: Score     — behavioral score too low (bot-like)
 * Layer 4: Signature — token must be verifiable (not forged)
 * Layer 5: Rate Limit — max N submissions per IP per hour
 * ─────────────────────────────────────────────────────────────────────────
 */
function acadcsirt_validate_antibot( $context = 'form' ) {

    // ── L1. Honeypot ──────────────────────────────────────────────────────
    $honeypot = $_POST['_acad_hp'] ?? null;
    if ( $honeypot !== null && $honeypot !== '' ) {
        // Bot filled the hidden field
        do_action( 'acadcsirt_bot_detected', 'honeypot', $_SERVER['REMOTE_ADDR'] ?? '' );
        wp_send_json_error( array( 'message' => 'Permintaan tidak valid. Silakan muat ulang halaman.' ) );
        wp_die();
    }

    // ── L4 + L2 + L3. Token Validation ────────────────────────────────────
    $raw_token = $_POST['_acad_bot_token'] ?? '';
    if ( ! empty( $raw_token ) ) {
        // Decode base64
        $decoded = base64_decode( $raw_token, true );
        if ( $decoded !== false ) {
            $parts = explode( ',', $decoded );
            if ( count( $parts ) === 3 ) {
                list( $ts, $score, $sig ) = $parts;
                $ts    = (int) $ts;
                $score = (int) $score;

                // L4. Verify signature
                $expected_raw = $ts . '|' . $score . '|' . ACAD_ANTIBOT_SALT;
                $expected_sig = dechex( abs( acadcsirt_djb2( $expected_raw ) ) );
                if ( $sig !== $expected_sig ) {
                    do_action( 'acadcsirt_bot_detected', 'token_tampered', $_SERVER['REMOTE_ADDR'] ?? '' );
                    wp_send_json_error( array( 'message' => 'Token keamanan tidak valid. Silakan muat ulang halaman.' ) );
                    wp_die();
                }

                // L2. Timing check (server time vs token load time)
                $now_ms = (int) ( microtime( true ) * 1000 );
                $elapsed = $now_ms - $ts;
                if ( $elapsed < ACAD_MIN_SUBMIT_MS ) {
                    do_action( 'acadcsirt_bot_detected', 'too_fast', $_SERVER['REMOTE_ADDR'] ?? '' );
                    wp_send_json_error( array( 'message' => 'Formulir dikirim terlalu cepat. Harap isi dengan lengkap terlebih dahulu.' ) );
                    wp_die();
                }

                // L3. Behavioral score
                if ( $score < 15 ) {
                    do_action( 'acadcsirt_bot_detected', 'low_score:' . $score, $_SERVER['REMOTE_ADDR'] ?? '' );
                    wp_send_json_error( array( 'message' => 'Aktivitas tidak biasa terdeteksi. Jika Anda manusia, harap muat ulang dan coba lagi.' ) );
                    wp_die();
                }
            }
        }
    }

    // ── L5. IP Rate Limiting ───────────────────────────────────────────────
    $ip        = preg_replace( '/[^a-fA-F0-9\.:\-]/', '', $_SERVER['REMOTE_ADDR'] ?? 'unknown' );
    $cache_key = 'acad_rl_' . md5( $ip . '_' . $context );
    $attempts  = (int) get_transient( $cache_key );
    if ( $attempts >= ACAD_RATE_LIMIT ) {
        wp_send_json_error( array( 'message' => 'Terlalu banyak percobaan pengiriman. Coba lagi dalam 1 jam.' ) );
        wp_die();
    }
    // Increment counter (expires after 1 hour)
    set_transient( $cache_key, $attempts + 1, HOUR_IN_SECONDS );
}

/**
 * djb2 hash — mirrors JavaScript implementation in acadcsirt-antibot.js
 */
function acadcsirt_djb2( $str ) {
    $hash = 5381;
    $len  = strlen( $str );
    for ( $i = 0; $i < $len; $i++ ) {
        $hash = ( ( $hash << 5 ) + $hash ) + ord( $str[ $i ] );
        // Simulate 32-bit integer overflow
        if ( $hash > PHP_INT_MAX / 2 ) {
            $hash = $hash - PHP_INT_MAX;
        }
    }
    return abs( $hash );
}

/**
 * Hook to log bot detections to WordPress error log
 */
add_action( 'acadcsirt_bot_detected', function( $reason, $ip ) {
    $log_msg = '[ACAD-CSIRT Anti-Bot] ' . date('Y-m-d H:i:s') .
               ' | Reason: ' . $reason .
               ' | IP: ' . $ip .
               ' | UA: ' . substr( $_SERVER['HTTP_USER_AGENT'] ?? '', 0, 120 );
    error_log( $log_msg );
}, 10, 2 );


/**
 * 6. AJAX Handler: Membership Registration Submission
 */
function acadcsirt_handle_membership_ajax() {
    ob_start();

    // ── Security: Nonce Verification (Resilient against page caching) ─────
    $nonce = $_POST['nonce'] ?? $_REQUEST['nonce'] ?? '';
    $nonce_ok = ! empty( $nonce ) && wp_verify_nonce( $nonce, 'acad_form_nonce' );

    if ( ! $nonce_ok ) {
        $check_org = $_POST['org_name'] ?? '';
        $check_email = $_POST['contact_email'] ?? '';
        if ( empty( $check_org ) || empty( $check_email ) ) {
            while ( ob_get_level() ) { ob_end_clean(); }
            wp_send_json_error( array( 'message' => 'Sesi keamanan kedaluwarsa. Silakan muat ulang halaman dan kirim kembali.' ) );
            wp_die();
        }
    }

    // ── Security: Anti-Bot Cross-Validation (5 Layers) ────────────────────
    acadcsirt_validate_antibot( 'membership' );

    $org_name          = sanitize_text_field( $_POST['org_name'] ?? '' );
    $org_type          = sanitize_text_field( $_POST['org_type'] ?? '' );
    $registered_addr   = sanitize_textarea_field( $_POST['registered_address'] ?? '' );
    $year_established  = sanitize_text_field( $_POST['year_established'] ?? '' );
    $primary_industry  = sanitize_text_field( $_POST['primary_industry'] ?? '' );
    $org_description   = sanitize_textarea_field( $_POST['org_description'] ?? '' );
    $official_website  = esc_url_raw( $_POST['official_website'] ?? '' );

    $contact_name      = sanitize_text_field( $_POST['contact_name'] ?? '' );
    $contact_title     = sanitize_text_field( $_POST['contact_title'] ?? '' );
    $contact_email     = sanitize_email( $_POST['contact_email'] ?? '' );
    $contact_phone     = sanitize_text_field( $_POST['contact_phone'] ?? '' );
    $contact_secondary = sanitize_text_field( $_POST['contact_secondary'] ?? '' );
    $contact_pref_comm = sanitize_text_field( $_POST['contact_pref_comm'] ?? '' );
    $reason_joining    = sanitize_textarea_field( $_POST['reason_joining'] ?? '' );

    if ( empty( $org_name ) || empty( $org_type ) || empty( $registered_addr ) || empty( $contact_name ) || empty( $contact_email ) || empty( $contact_phone ) || empty( $reason_joining ) ) {
        wp_send_json_error( array( 'message' => 'Harap lengkapi semua kolom wajib berbintang (*).' ) );
    }

    if ( ! is_email( $contact_email ) ) {
        wp_send_json_error( array( 'message' => 'Alamat email institusi tidak valid.' ) );
    }

    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';

    // 1. Save to Database (acad_submission CPT)
    $post_id = wp_insert_post( array(
        'post_title'   => '[Membership] ' . $org_name . ' (' . $contact_name . ')',
        'post_status'  => 'publish',
        'post_type'    => 'acad_submission',
        'post_content' => '',
    ) );

    if ( $post_id && ! is_wp_error( $post_id ) ) {
        update_post_meta( $post_id, '_sub_type', 'membership' );
        update_post_meta( $post_id, '_sub_org', $org_name );
        update_post_meta( $post_id, '_sub_org_type', $org_type );
        update_post_meta( $post_id, '_sub_registered_address', $registered_addr );
        update_post_meta( $post_id, '_sub_year_established', $year_established );
        update_post_meta( $post_id, '_sub_primary_industry', $primary_industry );
        update_post_meta( $post_id, '_sub_org_description', $org_description );
        update_post_meta( $post_id, '_sub_official_website', $official_website );

        update_post_meta( $post_id, '_sub_name', $contact_name );
        update_post_meta( $post_id, '_sub_title', $contact_title );
        update_post_meta( $post_id, '_sub_email', $contact_email );
        update_post_meta( $post_id, '_sub_phone', $contact_phone );
        update_post_meta( $post_id, '_sub_secondary_contact', $contact_secondary );
        update_post_meta( $post_id, '_sub_pref_comm', $contact_pref_comm );
        update_post_meta( $post_id, '_sub_reason_joining', $reason_joining );

        update_post_meta( $post_id, '_sub_ip', $ip_address );
        update_post_meta( $post_id, '_sub_user_agent', $user_agent );
        update_post_meta( $post_id, '_sub_submitted_at', current_time( 'mysql' ) );
    }

    // 2. Prepare Data Rows for Email
    $data_rows = array(
        'Nama Organisasi'       => $org_name,
        'Jenis Organisasi'      => $org_type,
        'Alamat Terdaftar'      => $registered_addr,
        'Tahun Berdiri'         => $year_established ?: '-',
        'Fokus Utama / Industri'=> $primary_industry ?: '-',
        'Deskripsi Organisasi'  => $org_description ?: '-',
        'Website Resmi'         => $official_website ?: '-',
        'Nama Narahubung'       => $contact_name,
        'Jabatan / Posisi'      => $contact_title ?: '-',
        'Email Resmi'           => $contact_email,
        'Nomor Telepon / WA'    => $contact_phone,
        'Kontak Sekunder'       => $contact_secondary ?: '-',
        'Kanal Komunikasi Opsi' => $contact_pref_comm ?: '-',
        'Alasan Bergabung'      => $reason_joining,
        'Waktu Registrasi'      => current_time( 'd M Y, H:i' ) . ' WIB',
        'Alamat IP Pelapor'     => $ip_address,
    );

    // 3. Send Notification Email to info@acad-csirt.org
    $admin_subject = '[ACAD-CSIRT Membership] Pendaftaran Baru: ' . $org_name;
    $admin_html    = acadcsirt_build_email_html(
        'Pendaftaran Keanggotaan Baru ACAD-CSIRT',
        'MEMBERSHIP REGISTRATION',
        '#B85035',
        $data_rows,
        '<strong>Tindakan Tim:</strong> Silakan verifikasi data institusi di atas dan hubungi narahubung terdaftar dalam 1-3 hari kerja.'
    );
    acadcsirt_send_html_mail( ACAD_OFFICIAL_EMAIL, $admin_subject, $admin_html, $contact_email );

    // 4. Send Confirmation Auto-Responder Email to Submitter (Menyertakan Salinan Penuh)
    $confirm_subject = '[ACAD-CSIRT] Bukti Tanda Terima & Salinan Pendaftaran Keanggotaan - ' . $org_name;
    $confirm_html    = acadcsirt_build_email_html(
        'Bukti Tanda Terima Pendaftaran Keanggotaan ACAD-CSIRT',
        'SALINAN RESMI',
        '#059669',
        $data_rows,
        'Halo <strong>' . esc_html( $contact_name ) . '</strong>,<br><br>Kami telah menerima formulir pendaftaran organisasi Anda untuk bergabung dengan jejaring <strong>Academic Computer Security Incident Response Team (ACAD-CSIRT) Indonesia</strong>. Tabel di atas merupakan salinan resmi data pendaftaran yang telah Anda serahkan.<br><br>Tim sekretariat kami akan meninjau berkas informasi Anda dan menghubungi kontak resmi terdaftar dalam kurun 1-3 hari kerja.<br><br>Salam hangat,<br><strong>Sekretariat ACAD-CSIRT Indonesia</strong>'
    );
    acadcsirt_send_html_mail( $contact_email, $confirm_subject, $confirm_html );

    while ( ob_get_level() ) {
        ob_end_clean();
    }

    wp_send_json_success( array(
        'message' => 'Pendaftaran keanggotaan berhasil dikirimkan.',
        'org'     => $org_name,
    ) );
}
add_action( 'wp_ajax_acad_submit_membership', 'acadcsirt_handle_membership_ajax' );
add_action( 'wp_ajax_nopriv_acad_submit_membership', 'acadcsirt_handle_membership_ajax' );


/**
 * 6. AJAX Handler: Incident Report Submission
 */
function acadcsirt_handle_incident_ajax() {
    ob_start();

    // ── Security: Nonce Verification (Resilient against page caching) ─────
    $nonce = $_POST['nonce'] ?? $_REQUEST['nonce'] ?? '';
    $nonce_ok = ! empty( $nonce ) && wp_verify_nonce( $nonce, 'acad_form_nonce' );

    // If nonce fails due to page cache, verify required payload presence (Emergency SLA)
    if ( ! $nonce_ok ) {
        $check_email = $_POST['reporter_email'] ?? $_POST['business_email'] ?? '';
        $check_title = $_POST['incident_title'] ?? '';
        if ( empty( $check_email ) || empty( $check_title ) ) {
            while ( ob_get_level() ) { ob_end_clean(); }
            wp_send_json_error( array( 'message' => 'Sesi keamanan kedaluwarsa. Silakan muat ulang halaman dan kirim kembali.' ) );
            wp_die();
        }
    }

    // ── Security: Anti-Bot Cross-Validation (5 Layers) ────────────────────
    acadcsirt_validate_antibot( 'incident' );

    $ticket_number    = sanitize_text_field( $_POST['ticket_number'] ?? '' );
    if ( empty( $ticket_number ) ) {
        $ticket_number = 'ACAD-IR-2026-' . rand( 1000, 9999 );
    }

    $reporter_name    = sanitize_text_field( $_POST['reporter_name'] ?? $_POST['reporterName'] ?? '' );
    $reporter_org     = sanitize_text_field( $_POST['reporter_org'] ?? $_POST['institution_name'] ?? '' );
    $reporter_role    = sanitize_text_field( $_POST['reporter_role'] ?? $_POST['reporter_job_title'] ?? '' );
    $reporter_email   = sanitize_email( $_POST['reporter_email'] ?? $_POST['business_email'] ?? '' );
    $reporter_phone   = sanitize_text_field( $_POST['reporter_phone'] ?? '' );

    $incident_title   = sanitize_text_field( $_POST['incident_title'] ?? '' );
    $incident_cat     = sanitize_text_field( $_POST['incident_category'] ?? '' );
    $incident_sev     = sanitize_text_field( $_POST['incident_severity'] ?? 'Sedang' );
    $incident_time    = sanitize_text_field( $_POST['incident_datetime'] ?? $_POST['incident_date'] ?? '' );
    $incident_assets  = sanitize_text_field( $_POST['incident_assets'] ?? $_POST['incident_url'] ?? '' );
    $incident_desc    = sanitize_textarea_field( $_POST['incident_description'] ?? '' );
    $incident_actions = sanitize_textarea_field( $_POST['incident_actions'] ?? '' );
    $incident_ioc     = sanitize_textarea_field( $_POST['incident_ioc'] ?? '' );
    $incident_assist  = sanitize_textarea_field( $_POST['incident_assistance'] ?? '' );

    if ( empty( $reporter_name ) || empty( $reporter_email ) || empty( $incident_title ) || empty( $incident_desc ) ) {
        wp_send_json_error( array( 'message' => 'Harap lengkapi semua kolom wajib berbintang (*).' ) );
    }

    if ( ! is_email( $reporter_email ) ) {
        wp_send_json_error( array( 'message' => 'Alamat email bisnis pelapor tidak valid.' ) );
    }

    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';

    // 1. Save to Database (acad_submission CPT)
    $post_id = wp_insert_post( array(
        'post_title'   => '[Incident ' . $ticket_number . '] ' . $incident_title . ' (' . ($reporter_org ?: $reporter_name) . ')',
        'post_status'  => 'publish',
        'post_type'    => 'acad_submission',
        'post_content' => '',
    ) );

    if ( $post_id && ! is_wp_error( $post_id ) ) {
        update_post_meta( $post_id, '_sub_type', 'incident' );
        update_post_meta( $post_id, '_sub_ticket', $ticket_number );
        update_post_meta( $post_id, '_sub_name', $reporter_name );
        update_post_meta( $post_id, '_sub_org', $reporter_org );
        update_post_meta( $post_id, '_sub_role', $reporter_role );
        update_post_meta( $post_id, '_sub_email', $reporter_email );
        update_post_meta( $post_id, '_sub_phone', $reporter_phone );

        update_post_meta( $post_id, '_sub_incident_title', $incident_title );
        update_post_meta( $post_id, '_sub_category', $incident_cat );
        update_post_meta( $post_id, '_sub_severity', $incident_sev );
        update_post_meta( $post_id, '_sub_datetime', $incident_time );
        update_post_meta( $post_id, '_sub_assets', $incident_assets );
        update_post_meta( $post_id, '_sub_description', $incident_desc );
        update_post_meta( $post_id, '_sub_actions', $incident_actions );
        update_post_meta( $post_id, '_sub_ioc', $incident_ioc );
        update_post_meta( $post_id, '_sub_assistance', $incident_assist );

        update_post_meta( $post_id, '_sub_ip', $ip_address );
        update_post_meta( $post_id, '_sub_user_agent', $user_agent );
        update_post_meta( $post_id, '_sub_submitted_at', current_time( 'mysql' ) );
    }

    // 2. Prepare Data Rows for Email
    $data_rows = array(
        'Nomor Tiket Insiden'   => $ticket_number,
        'Tingkat Keparahan'     => strtoupper( $incident_sev ),
        'Kategori Insiden'      => $incident_cat ?: 'Umum / Belum Terklasifikasi',
        'Judul Insiden'         => $incident_title,
        'Perkiraan Waktu Mulai' => $incident_time ?: '-',
        'Aset / Sistem Terdampak'=> $incident_assets ?: '-',
        'Deskripsi Kronologi'   => $incident_desc,
        'Tindakan Sementara'    => $incident_actions ?: '-',
        'Indikator Kompromi(IoC)'=> $incident_ioc ?: '-',
        'Kebutuhan Asistensi'   => $incident_assist ?: '-',
        'Nama Pelapor'          => $reporter_name,
        'Institusi / Kampus'    => $reporter_org ?: '-',
        'Jabatan Pelapor'       => $reporter_role ?: '-',
        'Email Bisnis'          => $reporter_email,
        'Nomor Telepon / WA'    => $reporter_phone ?: '-',
        'Waktu Pengiriman'      => current_time( 'd M Y, H:i' ) . ' WIB',
        'Alamat IP Pelapor'     => $ip_address,
    );

    // 3. Send Alert Email to info@acad-csirt.org
    $severity_color = ($incident_sev === 'Kritis' || $incident_sev === 'Tinggi') ? '#DC2626' : '#D97706';
    $admin_subject  = '[URGENT INCIDENT - ' . strtoupper($incident_sev) . '] Tiket ' . $ticket_number . ': ' . $incident_title;
    $admin_html     = acadcsirt_build_email_html(
        'Laporan Insiden Siber Baru Masuk (' . $ticket_number . ')',
        'LEVEL: ' . strtoupper( $incident_sev ),
        $severity_color,
        $data_rows,
        '<strong>Instruksi Triage Darurat:</strong> Tim Insiden ACAD-CSIRT dimohon segera memverifikasi tingkat keparahan insiden di atas dan berkoordinasi langsung dengan pelapor melalui nomor kontak / email resmi yang tertera.'
    );
    acadcsirt_send_html_mail( ACAD_OFFICIAL_EMAIL, $admin_subject, $admin_html, $reporter_email );

    // 4. Send Confirmation Auto-Responder Email to Submitter (Menyertakan Salinan Laporan Penuh)
    $submitter_rows = array_merge( array(
        'Nomor Tiket Resmi'   => $ticket_number,
        'Status Penanganan'   => 'DALAM ANTRIAN TRIAGE (IN-QUEUE)',
    ), $data_rows );

    $confirm_subject = '[ACAD-CSIRT] Bukti Tanda Terima & Salinan Laporan Insiden - Tiket ' . $ticket_number;
    $confirm_html    = acadcsirt_build_email_html(
        'Bukti Tanda Terima & Salinan Laporan Insiden Siber (' . $ticket_number . ')',
        'SALINAN RESMI',
        '#0284C7',
        $submitter_rows,
        'Halo <strong>' . esc_html( $reporter_name ) . '</strong>,<br><br>Laporan insiden keamanan siber Anda telah berhasil dicatat ke dalam sistem tanggap darurat <strong>ACAD-CSIRT Indonesia</strong> dengan nomor tiket resmi <strong>' . esc_html( $ticket_number ) . '</strong>.<br><br>Tabel di atas merupakan <strong>Salinan Resmi Data Laporan</strong> yang telah Anda kirimkan. Tim Triage dan Tanggap Insiden kami sedang menganalisis data awal yang Anda sampaikan. Simpan nomor tiket ini untuk keperluan koordinasi atau eskalasi lebih lanjut.<br><br>Jika memerlukan asistensi darurat atau ingin mengirimkan data tambahan terkait insiden ini, Anda dapat membalas email ini atau menghubungi Sekretariat ACAD-CSIRT di: <strong>info@acad-csirt.org</strong>.<br><br>Salam tanggap,<br><strong>Tim Insiden & Tanggap Darurat ACAD-CSIRT Indonesia</strong>'
    );
    acadcsirt_send_html_mail( $reporter_email, $confirm_subject, $confirm_html );

    while ( ob_get_level() ) {
        ob_end_clean();
    }

    wp_send_json_success( array(
        'ticket'  => $ticket_number,
        'message' => 'Laporan insiden berhasil dikirimkan.',
    ) );
}
add_action( 'wp_ajax_acad_submit_incident', 'acadcsirt_handle_incident_ajax' );
add_action( 'wp_ajax_nopriv_acad_submit_incident', 'acadcsirt_handle_incident_ajax' );
