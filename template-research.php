<?php
/**
 * Template Name: ACAD-CSIRT Research Portal
 * Template Post Type: page
 *
 * Portal Mandiri HANYA KHUSUS RISET Siber Strategis Perguruan Tinggi
 * Berdiri sendiri & tidak terhubung dengan pos blog publikasi/warta konsorsium.
 * Mendukung tampilan satu halaman penuh (Full-Page Single Research Article) & Scroll Alami Mouse.
 *
 * @package Inotek
 */

// Suppress legacy Header Footer Elementor templates
add_filter( 'enable_hfe_render_header', '__return_false', 999 );
add_filter( 'hfe_header_enabled', '__return_false', 999 );
add_filter( 'enable_hfe_render_footer', '__return_false', 999 );
add_filter( 'hfe_footer_enabled', '__return_false', 999 );

get_header();

$theme_assets_uri = get_stylesheet_directory_uri();
$asset_ver = '3.6.' . time();

// Enqueue blog & research shared styling & scripts
wp_enqueue_style( 'acadcsirt-blog-css', $theme_assets_uri . '/assets/css/acadcsirt-blog.css', array(), $asset_ver );
wp_enqueue_script( 'acadcsirt-blog-js', $theme_assets_uri . '/assets/js/acadcsirt-blog.js', array( 'jquery' ), $asset_ver, true );

// 6 Dedicated Independent Research Articles (1 per category matching Section 6)
$research_publications = array(
    'riset-honeypot' => array(
        'id'        => 'riset-honeypot',
        'category'  => 'honeypot',
        'cat_name'  => 'Cyber Deception & Honeypot',
        'badge_pill'=> 'Lab Aktif • Multi-Kampus',
        'title'     => 'Implementasi High-Interaction Honeypot Terdistribusi pada Jaringan Kampus Nasional',
        'date'      => '18 September 2026',
        'author'    => 'ACAD-CSIRT Labs',
        'read_time' => '6 Menit Baca',
        'image'     => 'kegiatan-soc-lab.png',
        'excerpt'   => 'Riset perancangan dan penyebaran sensor honeypot terdistribusi lintas perguruan tinggi untuk mendeteksi payload eksploitasi zero-day, menjebak scanning otomatis, dan memetakan pola serangan siber pada domain universitas.',
        'abstract'  => 'Penyebaran sensor deception terdistribusi di lingkungan server universitas memungkinkan konsorsium ACAD-CSIRT mendeteksi dan mengisolasi serangan siber sebelum menyentuh sistem produksi utama kampus. Dalam pengujian 90 hari di 15 kampus anggota, sistem berhasil mengidentifikasi 18 varian payload zero-day baru dan 4.2 juta percobaan intrusi otomatis.',
        'sections'  => array(
            array(
                'heading' => '1. Latar Belakang & Urgensi Riset',
                'content' => 'Infrastruktur perguruan tinggi di Indonesia memiliki karakteristik lalu lintas data yang sangat dinamis dan terbuka. Sayangnya, keterbukaan ini sering kali dimanfaatkan oleh aktor ancaman untuk melakukan pemindaian port massal, eksploitasi celah Remote Code Execution (RCE), serta penyusupan botnet. Pendekatan pertahanan siber konvensional berbasis signature sering kali terlambat mengantisipasi serangan baru. Oleh karena itu, konsorsium ACAD-CSIRT menginisiasi riset perancangan honeynet terdistribusi nasional untuk mengubah paradigma dari sekadar bertahan menjadi aktif menjebak dan mempelajari taktik penyerang.'
            ),
            array(
                'heading' => '2. Metodologi & Arsitektur Deception',
                'content' => 'Arsitektur penelitian ini menggabungkan node low-interaction (untuk emulasi massal protokol SSH, HTTP, Telnet) dengan sandbox high-interaction yang dilengkapi sistem operasi virtual terisolasi. Seluruh telemetri, log interaksi keystroke, serta file biner yang diunggah penyerang dialirkan secara aman melalui enkripsi WireGuard menuju data ingestion broker ACAD-CSIRT Labs.<br><br>Setiap node honeypot ditempatkan di perimeter jaringan 15 perguruan tinggi anggota konsorsium di Sumatera, Jawa, Bali, Sulawesi, dan Kalimantan untuk menangkap variasi vektor serangan berbasis geolokasi IP.'
            ),
            array(
                'heading' => '3. Temuan Kunci & Analisis Serangan',
                'content' => '<ul>
                    <li><strong>4.2+ Juta Percobaan Koneksi:</strong> Mayoritas aktivitas serangan berasal dari botnet terotomasi yang menargetkan kerentanan pada framework web usang.</li>
                    <li><strong>18 Varian Payload Zero-Day:</strong> Berhasil diisolasi dan diekstraksi hash signature-nya sebelum menyentuh database nilai atau sistem akademik.</li>
                    <li><strong>Integrasi Threat Feed Otomatis:</strong> Indikator kompromi (IoC) langsung disinkronkan ke firewall kampus anggota setiap 15 menit.</li>
                </ul>'
            ),
            array(
                'heading' => '4. Kesimpulan & Rekomendasi Implementasi',
                'content' => 'Implementasi honeypot terdistribusi terbukti memangkas waktu Mean Time to Detect (MTTD) secara signifikan di sektor pendidikan tinggi. Tim ACAD-CSIRT merekomendasikan setiap universitas anggota untuk mengalokasikan setidaknya 1 subnet virtual terisolasi sebagai sensor deception aktif.'
            ),
        ),
        'citation'  => 'ACAD-CSIRT Labs (2026). "Distributed High-Interaction Honeypot Implementation on Indonesian Higher Education Networks". Journal of Academic Cyber Defense, Vol. 4, No. 2, pp. 112-128.'
    ),
    'riset-soc' => array(
        'id'        => 'riset-soc',
        'category'  => 'soc',
        'cat_name'  => 'Security Operations (SOC)',
        'badge_pill'=> 'Standardisasi • BSSN',
        'title'     => 'Blueprint Arsitektur SOC Modular & Otomasi SOAR untuk Perguruan Tinggi Indonesia',
        'date'      => '16 September 2026',
        'author'    => 'ACAD-CSIRT Labs',
        'read_time' => '7 Menit Baca',
        'image'     => 'kegiatan-soc-dashboard.png',
        'excerpt'   => 'Panduan rekayasa arsitektur Security Operations Center berbasis open-source, korelasi telemetri log SIEM kampus, dan integrasi deteksi anomali pada portal akademik SIAKAD & CBT.',
        'abstract'  => 'Perguruan tinggi memerlukan pusat komando keamanan siber (SOC) yang adaptif, efisien biaya, dan berkinerja tinggi. Riset ini memformulasikan blueprint arsitektur SOC modular berbasis open-source yang dipadukan dengan Security Orchestration, Automation, and Response (SOAR) untuk otomasi triage penanganan insiden.',
        'sections'  => array(
            array(
                'heading' => '1. Kebutuhan SOC di Sektor Pendidikan Tinggi',
                'content' => 'Banyak perguruan tinggi mengalami keterbatasan anggaran untuk mengadakan solusi komersial SIEM proprietary berskala enterprise. Riset ini membuktikan bahwa perpaduan arsitektur stack modular open-source yang terstandarisasi mampu menghasilkan kapabilitas deteksi setara enterprise SOC dengan efisiensi biaya infrastruktur hingga 80%.'
            ),
            array(
                'heading' => '2. Desain Pipeline Telemetri & Aturan Deteksi Sigma',
                'content' => 'Pipeline telemetri dirancang menggunakan log collector terdistribusi, message broker berkinerja tinggi, dan engine korelasi yang mengadopsi taksonomi MITRE ATT&CK. Aturan deteksi ditulis menggunakan format Sigma yang agnostik terhadap vendor, memudahkan pertukaran rule antar-kampus.'
            ),
            array(
                'heading' => '3. Playbook Otomasi SOAR untuk Portal Akademik',
                'content' => '<ul>
                    <li><strong>Perlindungan SIAKAD & CBT:</strong> Playbook otomatis mengenali pola brute force login dan credential stuffing, memicu isolasi sesi dan pemblokiran IP pada firewall perimeter dalam < 3 detik.</li>
                    <li><strong>Mitigasi Serangan DDoS Aplikasi:</strong> Otomasi rate limiting dan challenge captcha dinamis ketika terjadi lonjakan request anomali pada server registrasi mata kuliah.</li>
                    <li><strong>Penurunan Waktu Respon (MTTR):</strong> Rata-rata waktu mitigasi insiden darurat terpangkas dari 45 menit menjadi kurang dari 4 menit.</li>
                </ul>'
            ),
            array(
                'heading' => '4. Kesimpulan & Roadmap Konsorsium',
                'content' => 'Blueprint arsitektur SOC ini telah diadopsi sebagai panduan resmi konsorsium dan diselaraskan dengan pedoman pembentukan CSIRT instansi pendidikan dari Badan Siber dan Sandi Negara (BSSN).'
            ),
        ),
        'citation'  => 'ACAD-CSIRT Architecture Group (2026). "Modular SOC Architecture and SOAR Playbooks for University IT Infrastructure". ACAD-CSIRT Technical Guidelines Series, Doc ID: ACAD-TG-2026-03.'
    ),
    'riset-dfir' => array(
        'id'        => 'riset-dfir',
        'category'  => 'dfir',
        'cat_name'  => 'Incident Response & DFIR',
        'badge_pill'=> 'Metodologi • RFC 2350',
        'title'     => 'Metodologi Investigasi Forensik Memori & Mitigasi Cepat Ransomware Sektor Pendidikan',
        'date'      => '14 September 2026',
        'author'    => 'ACAD-CSIRT Labs',
        'read_time' => '6 Menit Baca',
        'image'     => 'news-audiensi-bssn.jpg',
        'excerpt'   => 'Analisis rantai infeksi malware pemeras, live forensics infrastruktur cloud/hypervisor kampus, dan standarisasi SOP penanganan insiden siber sesuai pedoman RFC 2350 dan TTIS BSSN.',
        'abstract'  => 'Serangan ransomware modern menerapkan taktik peretasan multi-tahap (double-extortion) yang menyasar repositori skripsi, tesis, dan database sensitif kampus. Riset ini menetapkan panduan praktis live forensic memory capture dan isolasi lateral movement berbasis RFC 2350.',
        'sections'  => array(
            array(
                'heading' => '1. Anatomi Serangan Ransomware pada Cluster Server Kampus',
                'content' => 'Berdasarkan telaah insiden siber tahun 2024–2026, aktor ransomware umumnya masuk melalui kredensial VPN dosen yang bocor atau celah webmail, kemudian melakukan pengintaian internal (internal reconnaissance) selama rata-rata 14 hari sebelum mengenkripsi hypervisor VM kampus.'
            ),
            array(
                'heading' => '2. Prosedur Live Forensics & Preservasi Memori (Volatile Memory)',
                'content' => 'Kesalahan fatal yang sering dilakukan tim IT kampus adalah mematikan daya server saat insiden terjadi, yang mengakibatkan hilangnya bukti penting di memori RAM. Metodologi DFIR ACAD-CSIRT memprioritaskan akuisisi RAM secara volatile untuk mengekstrak kunci enkripsi ransomware yang belum terhapus serta proses injeksi DLL jahat.'
            ),
            array(
                'heading' => '3. SOP Triage Darurat RFC 2350',
                'content' => 'Dokumen SOP ini menyediakan checklist terstruktur: isolasi subnet VLAN tanpa mematikan host fisik, preservasi log server sebelum penyerang menghapusnya, validasi backup offline, dan pelaporan terkoordinasi ke pusat komando ACAD-CSIRT Nasional.'
            ),
        ),
        'citation'  => 'ACAD-CSIRT Forensics Taskforce (2026). "Academic Volatile Memory Forensics & Ransomware Triage Manual". RFC 2350 Compliant Incident Operational Framework.'
    ),
    'riset-cti' => array(
        'id'        => 'riset-cti',
        'category'  => 'cti',
        'cat_name'  => 'Cyber Threat Intelligence (CTI)',
        'badge_pill'=> 'Threat Feed • MISP',
        'title'     => 'Analisis Indikator Ancaman (IoC) & Integrasi MISP Threat Feed Antar-Kampus',
        'date'      => '12 September 2026',
        'author'    => 'ACAD-CSIRT Labs',
        'read_time' => '5 Menit Baca',
        'image'     => 'news-defacement.jpg',
        'excerpt'   => 'Pertukaran intelijen ancaman siber, deteksi dini kebocoran kredensial domain .ac.id, dan studi forensik terhadap tren kampanye defacement judi daring pada subdomain perguruan tinggi.',
        'abstract'  => 'Pertukaran indikator ancaman (IoC) real-time antar-perguruan tinggi berbasis Malware Information Sharing Platform (MISP). Melindungi subdomain .ac.id dari fenomena defacement judi online dan memantau kebocoran data akademik.',
        'sections'  => array(
            array(
                'heading' => '1. Urgensi Kolaborasi Intelijen Ancaman Kampus',
                'content' => 'Serangan terhadap satu universitas hampir selalu diikuti percobaan serangan serupa terhadap universitas lain dalam kurun waktu kurang dari 48 jam. Tanpa adanya wadah pertukaran indikator ancaman terotomasi, setiap kampus harus menghadapi ancaman yang sama secara terisolasi.'
            ),
            array(
                'heading' => '2. Integrasi Kluster MISP ACAD-CSIRT',
                'content' => 'Konsorsium menghubungkan simpul sensor CTI di setiap universitas ke kluster sentral MISP. Signature malware, reputasi IP berbahaya, serta domain phishing tiruan disebarluaskan secara instan ke seluruh sistem pertahanan kampus anggota.'
            ),
            array(
                'heading' => '3. Pengawasan Defacement & Penjualan Akun .ac.id',
                'content' => 'Sistem pemantau intelijen ACAD-CSIRT secara berkala memindai web gelap (dark web) dan paste-site untuk mendeteksi data kredensial mahasiswa/dosen yang bocor serta crawling otomatis terhadap subdomain terbengkalai yang berisiko disalahgunakan.'
            ),
        ),
        'citation'  => 'ACAD-CSIRT Threat Intel Community (2026). "Collaborative MISP Threat Intelligence Feeds for Academic Networks in Indonesia". Proceedings of National CSIRT Summit 2026.'
    ),
    'riset-ai' => array(
        'id'        => 'riset-ai',
        'category'  => 'ai-cybersecurity',
        'cat_name'  => 'AI & Cybersecurity',
        'badge_pill'=> 'Inovasi Terapan • AI',
        'title'     => 'Penerapan Model Deep Learning & LLM untuk Deteksi Anomali Trafik Jaringan Kampus',
        'date'      => '10 September 2026',
        'author'    => 'ACAD-CSIRT Labs',
        'read_time' => '7 Menit Baca',
        'image'     => 'gallery-1.jpg',
        'excerpt'   => 'Riset pemanfaatan model Artificial Intelligence adaptif dalam menganalisis lalu lintas data berkecepatan tinggi, klasifikasi serangan DDoS, dan heuristik deteksi domain phishing tiruan.',
        'abstract'  => 'Model hybrid deep learning (Transformer + Autoencoder) berkecepatan tinggi untuk inspeksi paket telemetri kampus. Mampu mendeteksi serangan siber mutakhir dan kampanye phishing cerdas dengan akurasi 98.4%.',
        'sections'  => array(
            array(
                'heading' => '1. Mengapa Kecerdasan Buatan (AI) Dibutuhkan?',
                'content' => 'Dengan bandwidth jaringan kampus yang mencapai puluhan gigabit per detik, analisis log manual oleh analis keamanan tidak lagi memadai. Model AI mampu menganalisis jutaan paket per detik dan mengenali pola deviasi anomali yang luput dari aturan firewall statis.'
            ),
            array(
                'heading' => '2. Arsitektur Model Deep Learning Hybrid',
                'content' => 'Riset ini memadukan arsitektur Transformer untuk memahami konteks urutan paket protokol jaringan dengan Autoencoder untuk mendeteksi deviasi rekaman baseline trafik normal sivitas akademika.'
            ),
            array(
                'heading' => '3. Deteksi Heuristik Phishing Berbasis LLM',
                'content' => 'Large Language Model (LLM) berukuran ringkas yang di-fine-tune khusus ditugaskan menganalisis isi email yang mencurigakan, mengenali teknik rekayasa sosial mutakhir yang meniru gaya surat dinas rektorat atau pengumuman beasiswa fiktif.'
            ),
        ),
        'citation'  => 'ACAD-CSIRT AI Research Group (2026). "High-Throughput Deep Learning Anomaly Detection on Academic High-Speed Networks". AI & Cyber Resilience Journal, 2026.'
    ),
    'riset-kolaborasi' => array(
        'id'        => 'riset-kolaborasi',
        'category'  => 'kolaborasi-riset',
        'cat_name'  => 'Kolaborasi Riset Antar-Kampus',
        'badge_pill'=> 'Kemitraan • Terbuka',
        'title'     => 'Framework Kolaborasi Riset Honeynet & Pertukaran Data Ancaman Siber Antar-Perguruan Tinggi',
        'date'      => '08 September 2026',
        'author'    => 'ACAD-CSIRT Labs',
        'read_time' => '5 Menit Baca',
        'image'     => 'kegiatan-summit-delegates.png',
        'excerpt'   => 'Standardisasi protokol kolaborasi penelitian siber antar-laboratorium universitas, BRIN, dan BSSN guna mempercepat kemandirian inovasi teknologi pertahanan siber nasional.',
        'abstract'  => 'Kerangka kerja tata kelola riset siber kolaboratif perguruan tinggi di Indonesia. Memfasilitasi pembentukan joint research lab, publikasi bersama di konferensi internasional bereputasi, dan hilirisasi teknologi keamanan nasional.',
        'sections'  => array(
            array(
                'heading' => '1. Visi Kedaulatan Riset Siber Nasional',
                'content' => 'Kemandirian pertahanan siber Indonesia hanya dapat terwujud jika riset sivitas akademika terhubung erat dengan kebutuhan operasional di lapangan serta didukung oleh sinergi antar-pusat studi keamanan siber perguruan tinggi di tanah air.'
            ),
            array(
                'heading' => '2. Tata Kelola Data Penelitian Bersama (Data Governance)',
                'content' => 'Framework ini menetapkan perlindungan hak cipta (IP), standar anonymization dataset serangan agar tidak membocorkan data pribadi mahasiswa, serta platform repositori bersama untuk dataset telemetri riset.'
            ),
            array(
                'heading' => '3. Program Kemitraan Strategis',
                'content' => 'Konsorsium secara aktif menyelenggarakan program pertukaran peneliti tamu, co-authoring paper jurnal terindeks Scopus/IEEE, serta pengajuan proposal hibah riset pertahanan siber bersama BRIN dan BSSN.'
            ),
        ),
        'citation'  => 'ACAD-CSIRT Collaborative Research Consortium (2026). "National Inter-University Cyber Research Collaboration Framework". Official Whitepaper ACAD-CSIRT 2026.'
    ),
);

// Check if user requested a specific paper full article view
$paper_param = isset( $_GET['paper'] ) ? sanitize_text_field( $_GET['paper'] ) : '';
$current_paper = null;
if ( ! empty( $paper_param ) ) {
    foreach ( $research_publications as $key => $rp ) {
        if ( $rp['id'] === $paper_param || $rp['category'] === $paper_param || $key === $paper_param ) {
            $current_paper = $rp;
            break;
        }
    }
}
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

<style>
/* Global Native Scroll Guarantee: 100% Smooth Mouse Scrollable */
html, body {
    overflow-x: hidden !important;
    overflow-y: auto !important;
    scroll-behavior: smooth;
    height: auto !important;
    min-height: 100% !important;
}

/* Single Research Article Styling matching single.php */
.acad-research-single-wrap {
    max-width: 920px;
    margin: 40px auto 80px;
    padding: 0 20px;
}
.acad-research-abstract-card {
    background: rgba(15, 23, 42, 0.6);
    border: 1px solid var(--csirt-card-border);
    border-left: 4px solid var(--csirt-terracotta-bright);
    border-radius: 16px;
    padding: 24px 28px;
    margin: 28px 0 36px;
    backdrop-filter: blur(8px);
}
.acad-research-abstract-title {
    font-family: var(--font-heading);
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--csirt-terracotta-bright);
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.acad-research-section-box {
    margin-bottom: 32px;
}
.acad-research-section-box h3 {
    font-family: var(--font-heading);
    font-size: 1.32rem;
    font-weight: 800;
    color: var(--csirt-text-light);
    margin-bottom: 14px;
    line-height: 1.4;
}
.acad-research-section-box p,
.acad-research-section-box ul,
.acad-research-section-box ol {
    font-family: var(--font-sans);
    font-size: 1rem;
    line-height: 1.85;
    color: var(--csirt-text-muted);
    margin-bottom: 16px;
}
.acad-research-section-box ul {
    padding-left: 20px;
}
.acad-research-section-box li {
    margin-bottom: 8px;
}
.acad-citation-card {
    background: rgba(0, 0, 0, 0.35);
    border: 1px dashed var(--csirt-card-border);
    border-radius: 14px;
    padding: 20px 24px;
    margin: 36px 0 24px;
}
.acad-citation-header {
    font-family: var(--font-heading);
    font-size: 0.88rem;
    font-weight: 700;
    color: var(--csirt-text-light);
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 10px;
}
.acad-citation-code {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.84rem;
    color: #94A3B8;
    line-height: 1.6;
    word-break: break-word;
}
</style>

<!-- ==========================================================================
     Dynamic Island Floating Header Navigation
     ========================================================================== -->
<header class="acad-island-navbar" id="dynamicIslandHome">
    <div class="island-inner">
        <!-- Brand / Identity with Official Logo -->
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="island-brand" title="Beranda Resmi ACAD-CSIRT Indonesia">
            <img src="<?php echo esc_url( $theme_assets_uri ); ?>/assets/images/acadcsirt-navbar-logo.jpg?v=20260916" alt="ACAD-CSIRT Logo" class="island-brand-img" />
        </a>

        <!-- Right Group: Nav Links + Action Buttons + Theme Toggle -->
        <div class="island-right-group">
            <nav class="island-nav-menu">
                <a href="<?php echo esc_url( home_url( '/#about' ) ); ?>" class="island-link">About</a>
                <a href="<?php echo esc_url( home_url( '/#community' ) ); ?>" class="island-link">Community</a>
                <a href="<?php echo esc_url( home_url( '/#capability' ) ); ?>" class="island-link">Capability</a>
                <a href="<?php echo esc_url( home_url( '/#incident' ) ); ?>" class="island-link">Incident Response</a>
                <a href="<?php echo esc_url( home_url( '/riset/' ) ); ?>" class="island-link active">Research</a>
                <a href="<?php echo esc_url( home_url( '/#activities' ) ); ?>" class="island-link">Events</a>
                <a href="<?php echo esc_url( home_url( '/#news' ) ); ?>" class="island-link">News</a>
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
        <a href="<?php echo esc_url( home_url( '/riset/' ) ); ?>" class="island-drawer-link active">Research</a>
        <a href="<?php echo esc_url( home_url( '/#activities' ) ); ?>" class="island-drawer-link">Events</a>
        <a href="<?php echo esc_url( home_url( '/#news' ) ); ?>" class="island-drawer-link">News</a>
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

<?php if ( $current_paper ) : 
    // =========================================================================
    // FULL-PAGE SINGLE RESEARCH ARTICLE VIEW (Identical to single.php, Full Native Mouse Scroll)
    // =========================================================================
    $upload_dir = home_url( '/wp-content/uploads/acadcsirt/' );
    $thumb_url = $upload_dir . $current_paper['image'];
?>
    <main class="acad-blog-container">
        <article class="acad-single-article acad-research-single-wrap">
            <!-- Back to Research Portal Navigation -->
            <div style="margin-bottom: 24px;">
                <a href="<?php echo esc_url( home_url( '/riset/' ) ); ?>" class="acad-read-link">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Portal Riset
                </a>
            </div>

            <header class="acad-single-header">
                <!-- Badges & Status Pill -->
                <div style="margin-bottom: 14px; display: flex; justify-content: center; gap: 10px; flex-wrap: wrap;">
                    <span class="acad-card-badge acad-badge-<?php echo esc_attr( $current_paper['category'] ); ?>" style="position: static; font-size: 0.84rem; padding: 6px 16px;">
                        <i class="fa-solid fa-microchip"></i> <?php echo esc_html( $current_paper['cat_name'] ); ?>
                    </span>
                    <span style="display: inline-flex; align-items: center; gap: 6px; background: rgba(255, 255, 255, 0.08); border: 1px solid var(--csirt-card-border); color: #CBD5E1; font-family: var(--font-heading); font-size: 0.80rem; font-weight: 600; padding: 6px 14px; border-radius: 9999px;">
                        <i class="fa-solid fa-circle-check" style="color: var(--csirt-terracotta-bright);"></i> <?php echo esc_html( $current_paper['badge_pill'] ); ?>
                    </span>
                </div>

                <h1 class="acad-single-title" style="max-width: 860px; margin: 0 auto 16px;">
                    <?php echo esc_html( $current_paper['title'] ); ?>
                </h1>

                <div class="acad-card-meta" style="justify-content: center; gap: 20px;">
                    <span><i class="fa-regular fa-calendar"></i> <?php echo esc_html( $current_paper['date'] ); ?></span>
                    <span><i class="fa-solid fa-shield-halved"></i> <?php echo esc_html( $current_paper['author'] ); ?></span>
                    <span><i class="fa-regular fa-clock"></i> <?php echo esc_html( $current_paper['read_time'] ); ?></span>
                    <span style="color: var(--csirt-terracotta-bright);"><i class="fa-solid fa-stamp"></i> Peer-Reviewed Consortium Paper</span>
                </div>
            </header>

            <!-- Featured High-Resolution Image -->
            <div style="text-align: center; margin-bottom: 36px;">
                <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $current_paper['title'] ); ?>" class="acad-single-featured-img" style="border-radius: 18px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4); max-height: 440px; width: 100%; object-fit: cover;">
            </div>

            <!-- Executive Summary / Abstract Box -->
            <div class="acad-research-abstract-card">
                <div class="acad-research-abstract-title">
                    <i class="fa-solid fa-book-open-reader"></i> Abstrak Riset &amp; Ringkasan Eksekutif
                </div>
                <p style="font-family: var(--font-sans); font-size: 1.02rem; line-height: 1.8; color: var(--csirt-text-light); margin: 0;">
                    <?php echo esc_html( $current_paper['abstract'] ); ?>
                </p>
            </div>

            <!-- Full Academic Paper Body -->
            <div class="acad-single-content">
                <?php foreach ( $current_paper['sections'] as $sec ) : ?>
                    <div class="acad-research-section-box">
                        <h3><?php echo esc_html( $sec['heading'] ); ?></h3>
                        <div><?php echo $sec['content']; ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Citation Box -->
            <div class="acad-citation-card">
                <div class="acad-citation-header">
                    <span><i class="fa-solid fa-quote-left" style="color: var(--csirt-terracotta-bright);"></i> Format Sitasi Akademik:</span>
                    <button type="button" class="btn-org-primary" style="padding: 4px 12px; font-size: 0.78rem;" onclick="navigator.clipboard.writeText('<?php echo esc_js( $current_paper['citation'] ); ?>'); alert('Sitasi berhasil disalin ke clipboard!');">
                        <i class="fa-solid fa-copy"></i> Salin Sitasi
                    </button>
                </div>
                <div class="acad-citation-code">
                    <?php echo esc_html( $current_paper['citation'] ); ?>
                </div>
            </div>

            <!-- Bottom Actions & Share -->
            <div style="margin-top: 36px; padding-top: 24px; border-top: 1px solid var(--csirt-card-border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                <div>
                    <span style="font-family: var(--font-heading); font-size: 0.90rem; font-weight: 700; color: var(--csirt-text-muted);">Bagikan Riset:</span>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode( add_query_arg( 'paper', $current_paper['id'], home_url( '/riset/' ) ) ); ?>" target="_blank" rel="noopener" style="margin-left: 10px; color: var(--csirt-terracotta-bright); font-size: 1.2rem;"><i class="fa-brands fa-linkedin"></i></a>
                    <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode( add_query_arg( 'paper', $current_paper['id'], home_url( '/riset/' ) ) ); ?>&text=<?php echo urlencode( $current_paper['title'] ); ?>" target="_blank" rel="noopener" style="margin-left: 10px; color: var(--csirt-terracotta-bright); font-size: 1.2rem;"><i class="fa-brands fa-x-twitter"></i></a>
                </div>
                <a href="<?php echo esc_url( home_url( '/riset/' ) ); ?>" class="acad-filter-pill">
                    <i class="fa-solid fa-layer-group"></i> Lihat Riset Lainnya
                </a>
            </div>

            <!-- Related Research Papers Row -->
            <div style="margin-top: 50px; padding-top: 36px; border-top: 1px solid var(--csirt-card-border);">
                <h3 style="font-family: var(--font-heading); font-size: 1.25rem; font-weight: 800; color: var(--csirt-text-light); margin-bottom: 20px;">
                    <i class="fa-solid fa-flask" style="color: var(--csirt-terracotta-bright);"></i> Area Riset Strategis Terkait
                </h3>
                <div class="acad-posts-grid" style="grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));">
                    <?php 
                    $count = 0;
                    foreach ( $research_publications as $rel_id => $rel ) : 
                        if ( $rel_id === $current_paper['id'] ) continue;
                        if ( $count >= 3 ) break;
                        $count++;
                        $rel_thumb = $upload_dir . $rel['image'];
                    ?>
                        <article class="acad-blog-card" style="margin: 0;">
                            <div class="acad-card-thumb-wrap" style="height: 160px;">
                                <img src="<?php echo esc_url( $rel_thumb ); ?>" alt="<?php echo esc_attr( $rel['title'] ); ?>" class="acad-card-thumb-img" loading="lazy">
                                <span class="acad-card-badge acad-badge-<?php echo esc_attr( $rel['category'] ); ?>"><?php echo esc_html( $rel['cat_name'] ); ?></span>
                            </div>
                            <div class="acad-card-body" style="padding: 16px;">
                                <div class="acad-card-meta">
                                    <span><i class="fa-regular fa-calendar"></i> <?php echo esc_html( $rel['date'] ); ?></span>
                                </div>
                                <h4 class="acad-card-title" style="font-size: 1rem;">
                                    <a href="<?php echo esc_url( add_query_arg( 'paper', $rel['id'], home_url( '/riset/' ) ) ); ?>"><?php echo esc_html( $rel['title'] ); ?></a>
                                </h4>
                                <div class="acad-card-footer" style="margin-top: 12px; padding-top: 10px;">
                                    <a href="<?php echo esc_url( add_query_arg( 'paper', $rel['id'], home_url( '/riset/' ) ) ); ?>" class="acad-read-link" style="font-size: 0.85rem;">
                                        <span>Buka Riset</span> <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </article>
    </main>

<?php else : 
    // =========================================================================
    // DEDICATED RESEARCH PORTAL GRID VIEW (Full Native Mouse Scroll)
    // =========================================================================
?>
    <!-- ==========================================================================
         Hero Banner: Khusus Riset Siber Kampus
         ========================================================================== -->
    <section class="acad-blog-hero">
        <div class="acad-blog-hero-inner">
            <h1 class="acad-blog-hero-title acad-research-hero-title">Riset Siber Kampus</h1>
            <p class="acad-blog-hero-desc acad-research-hero-desc">
                Pusat repositori riset ilmiah keamanan siber mandiri perguruan tinggi Indonesia. Menyajikan 6 area fokus riset strategis dari deteksi deception hingga kolaborasi pertahanan siber nasional.
            </p>

            <!-- Hero Live Search Input -->
            <div class="acad-hero-search-wrap">
                <i class="fa-solid fa-magnifying-glass acad-search-icon"></i>
                <input type="search" id="acadBlogSearchInput" class="acad-blog-search-input" placeholder="Cari riset siber, topik ilmiah, atau kata kunci..." autocomplete="off">
            </div>

            <!-- Category Filter Bar (6 Focus Areas from Section 6) -->
            <div class="acad-blog-filter-bar">
                <div class="acad-filter-pills" id="acadFilterPills">
                    <button type="button" class="acad-filter-pill active" data-filter="all">
                        <i class="fa-solid fa-layer-group"></i> Semua Riset (6)
                    </button>
                    <button type="button" class="acad-filter-pill" data-filter="honeypot">
                        <i class="fa-solid fa-shield-halved"></i> Cyber Deception &amp; Honeypot
                    </button>
                    <button type="button" class="acad-filter-pill" data-filter="soc">
                        <i class="fa-solid fa-network-wired"></i> Security Operations (SOC)
                    </button>
                    <button type="button" class="acad-filter-pill" data-filter="dfir">
                        <i class="fa-solid fa-magnifying-glass-chart"></i> Incident Response &amp; DFIR
                    </button>
                    <button type="button" class="acad-filter-pill" data-filter="cti">
                        <i class="fa-solid fa-radar"></i> Cyber Threat Intelligence (CTI)
                    </button>
                    <button type="button" class="acad-filter-pill" data-filter="ai-cybersecurity">
                        <i class="fa-solid fa-brain"></i> AI &amp; Cybersecurity
                    </button>
                    <button type="button" class="acad-filter-pill" data-filter="kolaborasi-riset">
                        <i class="fa-solid fa-handshake-angle"></i> Kolaborasi Riset
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Main Layout: Full-Width 3-Column Posts Grid (Exclusively for Research)
         ========================================================================== -->
    <main class="acad-blog-container">
        <div class="acad-blog-layout">
            <div class="acad-posts-grid" id="acadPostsGrid">
                <?php 
                $upload_dir = home_url( '/wp-content/uploads/acadcsirt/' );
                foreach ( $research_publications as $rp ) : 
                    $thumb_url = $upload_dir . $rp['image'];
                    $data_category = strtolower( $rp['category'] . ' ' . $rp['cat_name'] );
                    $paper_url = add_query_arg( 'paper', $rp['id'], home_url( '/riset/' ) );
                ?>
                    <article class="acad-blog-card" data-category="<?php echo esc_attr( $data_category ); ?>" data-research-id="<?php echo esc_attr( $rp['id'] ); ?>">
                        <div class="acad-card-thumb-wrap">
                            <a href="<?php echo esc_url( $paper_url ); ?>" style="display: block; width: 100%; height: 100%;">
                                <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $rp['title'] ); ?>" class="acad-card-thumb-img" loading="lazy" />
                            </a>
                            <span class="acad-card-badge acad-badge-<?php echo esc_attr( $rp['category'] ); ?>"><?php echo esc_html( $rp['cat_name'] ); ?></span>
                        </div>

                        <div class="acad-card-body">
                            <div class="acad-card-meta">
                                <span><i class="fa-regular fa-calendar"></i> <?php echo esc_html( $rp['date'] ); ?></span>
                                <span><i class="fa-solid fa-shield-halved"></i> <?php echo esc_html( $rp['author'] ); ?></span>
                            </div>
                            <h3 class="acad-card-title">
                                <a href="<?php echo esc_url( $paper_url ); ?>"><?php echo esc_html( $rp['title'] ); ?></a>
                            </h3>
                            <p class="acad-card-excerpt">
                                <?php echo esc_html( $rp['excerpt'] ); ?>
                            </p>

                            <div class="acad-card-footer">
                                <a href="<?php echo esc_url( $paper_url ); ?>" class="acad-read-link">
                                    <span>Baca Riset Lengkap</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                                <span class="acad-read-time">
                                    <i class="fa-regular fa-clock"></i> <?php echo esc_html( $rp['read_time'] ); ?>
                                </span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </main>
<?php endif; ?>

    <!-- ==========================================================================
         Official ACAD-CSIRT 4-Column Footer (Identical to Blog & Home)
         ========================================================================== -->
    <?php get_template_part( 'inc/acadcsirt-footer' ); ?>
</div>

<?php
get_footer();
?>
