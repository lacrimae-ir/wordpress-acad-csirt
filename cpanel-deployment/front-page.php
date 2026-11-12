<?php
/**
 * Front Page Template - ACAD-CSIRT Indonesia
 * Academic Computer Security Incident Response Team (Konsorsium Keamanan Siber Pendidikan Tinggi)
 *
 * @package Inotek
 */

get_header();

// Enqueue page specific assets with timestamp to prevent browser caching
$theme_assets_uri = get_stylesheet_directory_uri();
$asset_ver = '3.0.' . time();
wp_enqueue_style( 'acadcsirt-home-css', $theme_assets_uri . '/assets/css/acadcsirt-home.css', array(), $asset_ver );
wp_enqueue_script( 'acadcsirt-home-js', $theme_assets_uri . '/assets/js/acadcsirt-home.js', array( 'jquery', 'gsap', 'gsap-scroll-trigger' ), $asset_ver, true );

// Dynamic ACAD-CSIRT Dataset Statistics (Total, STR BSSN, and Provinces Covered)
$acad_stats = function_exists( 'acadcsirt_get_sync_stats' ) 
    ? acadcsirt_get_sync_stats() 
    : array( 'total' => 55, 'str' => 44, 'dev' => 11, 'provinces' => 15 );
$provinces_count = isset( $acad_stats['provinces'] ) ? $acad_stats['provinces'] : 15;
?>

<!-- Early Theme Detection & Telemetry Sync -->
<script>
(function() {
    if (window.__acadEarlyFingerprint) {
        return;
    }
    try {
        var mode = localStorage.getItem('acad_theme_mode') || 'auto';
        var theme = localStorage.getItem('acad_theme');
        if (mode === 'auto' || !theme) {
            theme = (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
        }
        document.documentElement.setAttribute('data-theme', theme);
        document.documentElement.style.colorScheme = theme;
        document.documentElement.style.setProperty('color-scheme', 'only ' + theme);

        var lang = localStorage.getItem('acad_lang') || 'id';
        document.documentElement.setAttribute('data-lang', lang);
    } catch(e) {}
})();
</script>

<!-- Early ACAD-CSIRT Directory & Interactive Modal Controller -->
<script>
window.campusDataRegistry = {
    "akperhuskaya": {
        "univName": "Akademi Keperawatan Husada Karya Jaya",
        "csirtName": "AKPER HKJ-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Akademi Keperawatan Husada Karya Jaya",
        "strNumber": "Proses Pembentukan TTIS",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Jakarta Utara, DKI Jakarta",
        "email": "csirt@akperhuskaya.ac.id",
        "web": "-",
        "fullDesc": "Jakarta Utara, DKI Jakarta. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Internal",
            "Persiapan TTIS",
            "Sosialisasi Siber",
            "Asistensi BSSN"
        ],
        "logo": "logo-akperhuskaya.png"
    },
    "iainbone": {
        "univName": "Institut Agama Islam Negeri Bone",
        "csirtName": "IAIN Bone CSIRT",
        "type": "PTKIN",
        "regionBadge": "Sulawesi",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Institut Agama Islam Negeri Bone",
        "strNumber": "Proses Pembentukan TTIS",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Watampone, Bone, Sulawesi Selatan",
        "email": "csirt@iainbone.ac.id",
        "web": "https://utipd.iain-bone.ac.id/",
        "fullDesc": "Watampone, Bone, Sulawesi Selatan. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Internal",
            "Persiapan TTIS",
            "Sosialisasi Siber",
            "Asistensi BSSN"
        ],
        "logo": "logo-iainbone.png"
    },
    "iaincurup": {
        "univName": "Institut Agama Islam Negeri Curup",
        "csirtName": "IAIN Curup CSIRT",
        "type": "PTKIN",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Institut Agama Islam Negeri Curup",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Curup, Rejang Lebong, Bengkulu",
        "email": "csirt@iaincurup.ac.id",
        "web": "https://tipd.iaincurup.ac.id/csirt/",
        "fullDesc": "Curup, Rejang Lebong, Bengkulu. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-iaincurup.png"
    },
    "darmajaya": {
        "univName": "Institut Informatika dan Bisnis Darmaja",
        "csirtName": "Darmajaya-CSIRT",
        "type": "PTS",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Institut Informatika dan Bisnis Darmaja",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Bandar Lampung, Lampung",
        "email": "csirt@darmajaya.ac.id",
        "web": "https://csirt.darmajaya.ac.id/",
        "fullDesc": "Bandar Lampung, Lampung. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-darmajaya.png"
    },
    "itb": {
        "univName": "Institut Teknologi Bandung",
        "csirtName": "ITB-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Institut Teknologi Bandung",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Bandung, Jawa Barat",
        "email": "csirt@itb.ac.id",
        "web": "https://csirt.itb.ac.id/",
        "fullDesc": "Bandung, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-itb.png"
    },
    "its": {
        "univName": "Institut Teknologi Sepuluh Nopember",
        "csirtName": "ITS-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Institut Teknologi Sepuluh Nopember",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Surabaya, Jawa Timur",
        "email": "csirt@its.ac.id",
        "web": "-",
        "fullDesc": "Surabaya, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-its.svg"
    },
    "pnj": {
        "univName": "Politeknik Negeri Jakarta",
        "csirtName": "PNJ-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Politeknik Negeri Jakarta",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Depok, Jawa Barat",
        "email": "csirt@pnj.ac.id",
        "web": "https://csirt.pnj.ac.id/",
        "fullDesc": "Depok, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-pnj.png"
    },
    "polteksahid": {
        "univName": "Politeknik Sahid",
        "csirtName": "Poltek Sahid CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Politeknik Sahid",
        "strNumber": "Proses Pembentukan TTIS",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Tangerang Selatan, Banten",
        "email": "csirt@polteksahid.ac.id",
        "web": "https://ttis.polteksahid.ac.id/",
        "fullDesc": "Tangerang Selatan, Banten. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Internal",
            "Persiapan TTIS",
            "Sosialisasi Siber",
            "Asistensi BSSN"
        ],
        "logo": "logo-polteksahid.png"
    },
    "poltekssn": {
        "univName": "Politeknik Siber dan Sandi Negara",
        "csirtName": "Poltek SSN CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Politeknik Siber dan Sandi Negara",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Bogor, Jawa Barat",
        "email": "csirt@poltekssn.ac.id",
        "web": "-",
        "fullDesc": "Bogor, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-poltekssn.png"
    },
    "ikmi": {
        "univName": "Sekolah Tinggi Manajemen Informatika dan Komputer IKMI Cirebon",
        "csirtName": "ACAD IKMI CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Sekolah Tinggi Manajemen Informatika dan Komputer IKMI Cirebon",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Cirebon, Jawa Barat",
        "email": "csirt@ikmi.ac.id",
        "web": "https://acad-csirt.ikmi.ac.id/",
        "fullDesc": "Cirebon, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-ikmi.png"
    },
    "stpn": {
        "univName": "Sekolah Tinggi Pertanahan Nasional",
        "csirtName": "STPN-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Sekolah Tinggi Pertanahan Nasional",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Sleman, D.I. Yogyakarta",
        "email": "csirt@stpn.ac.id",
        "web": "https://stpn.ac.id/teknologi-informasi-dan-komunikasi/csirt",
        "fullDesc": "Sleman, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-stpn.svg"
    },
    "sttbandung": {
        "univName": "Sekolah Tinggi Teknologi Bandung STT Bandung",
        "csirtName": "STTB-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Sekolah Tinggi Teknologi Bandung STT Bandung",
        "strNumber": "Proses Pembentukan TTIS",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Bandung, Jawa Barat",
        "email": "csirt@sttbandung.ac.id",
        "web": "-",
        "fullDesc": "Bandung, Jawa Barat. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Internal",
            "Persiapan TTIS",
            "Sosialisasi Siber",
            "Asistensi BSSN"
        ],
        "logo": "logo-sttbandung.png"
    },
    "sttiniit": {
        "univName": "Sekolah Tinggi Teknologi Informasi NIIT",
        "csirtName": "STTI NIIT CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Sekolah Tinggi Teknologi Informasi NIIT",
        "strNumber": "Proses Pembentukan TTIS",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Jakarta Selatan, DKI Jakarta",
        "email": "csirt@sttiniit.ac.id",
        "web": "-",
        "fullDesc": "Jakarta Selatan, DKI Jakarta. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Internal",
            "Persiapan TTIS",
            "Sosialisasi Siber",
            "Asistensi BSSN"
        ],
        "logo": "logo-sttiniit.jpg"
    },
    "uta45": {
        "univName": "Universitas 17 Agustus 1945 Jakarta",
        "csirtName": "UTA45-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas 17 Agustus 1945 Jakarta",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Jakarta Utara, DKI Jakarta",
        "email": "csirt@uta45.ac.id",
        "web": "https://www.uta45jakarta.ac.id/csirt-uta45-jakarta/",
        "fullDesc": "Jakarta Utara, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uta45.jpg"
    },
    "uad": {
        "univName": "Universitas Ahmad Dahlan",
        "csirtName": "UAD-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Ahmad Dahlan",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Yogyakarta, D.I. Yogyakarta",
        "email": "csirt@uad.ac.id",
        "web": "https://csirt.uad.ac.id/",
        "fullDesc": "Yogyakarta, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uad.png"
    },
    "unair": {
        "univName": "Universitas Airlangga",
        "csirtName": "UNAIR-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Airlangga",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Surabaya, Jawa Timur",
        "email": "csirt@unair.ac.id",
        "web": "https://csirt.unair.ac.id/",
        "fullDesc": "Surabaya, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-unair.png"
    },
    "uap": {
        "univName": "Universitas Aisyah Pringsewu",
        "csirtName": "UAP-CSIRT",
        "type": "PTS",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Aisyah Pringsewu",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Pringsewu, Lampung",
        "email": "csirt@uap.ac.id",
        "web": "-",
        "fullDesc": "Pringsewu, Lampung. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uap.png"
    },
    "ubharajaya": {
        "univName": "Universitas Bhayangkara Jakarta Raya",
        "csirtName": "CSIRT UBHARA JAYA",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Bhayangkara Jakarta Raya",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Bekasi, Jawa Barat",
        "email": "csirt@ubharajaya.ac.id",
        "web": "https://csirt.ubharajaya.ac.id/",
        "fullDesc": "Bekasi, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-ubharajaya.png"
    },
    "ubbg": {
        "univName": "Universitas Bina Bangsa Getsempena",
        "csirtName": "CSIRT UBBG",
        "type": "PTS",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Bina Bangsa Getsempena",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Banda Aceh, Aceh",
        "email": "csirt@ubbg.ac.id",
        "web": "https://csirt.bbg.ac.id/",
        "fullDesc": "Banda Aceh, Aceh. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-ubbg.png"
    },
    "binadarma": {
        "univName": "Universitas Bina Darma",
        "csirtName": "UBD-CSIRT",
        "type": "PTS",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Bina Darma",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Palembang, Sumatera Selatan",
        "email": "csirt@binadarma.ac.id",
        "web": "-",
        "fullDesc": "Palembang, Sumatera Selatan. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-binadarma.png"
    },
    "bsi": {
        "univName": "Universitas Bina Sarana Informatika",
        "csirtName": "ACAD UBSI CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Bina Sarana Informatika",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Jakarta Timur, DKI Jakarta",
        "email": "csirt@bsi.ac.id",
        "web": "https://csirt.bsi.ac.id/",
        "fullDesc": "Jakarta Timur, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-bsi.png"
    },
    "ub": {
        "univName": "Universitas Brawijaya",
        "csirtName": "UB-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Brawijaya",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Malang, Jawa Timur",
        "email": "csirt@ub.ac.id",
        "web": "https://csirt.ub.ac.id/",
        "fullDesc": "Malang, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-ub.svg"
    },
    "ubpkarawang": {
        "univName": "Universitas Buana Perjuangan Karawang",
        "csirtName": "ACAD UBP Karawang CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Buana Perjuangan Karawang",
        "strNumber": "Proses Pembentukan TTIS",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Karawang, Jawa Barat",
        "email": "csirt@ubpkarawang.ac.id",
        "web": "-",
        "fullDesc": "Karawang, Jawa Barat. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Internal",
            "Persiapan TTIS",
            "Sosialisasi Siber",
            "Asistensi BSSN"
        ],
        "logo": "logo-ubpkarawang.png"
    },
    "budiluhur": {
        "univName": "Universitas Budi Luhur",
        "csirtName": "ACAD UBL CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Budi Luhur",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Jakarta Selatan, DKI Jakarta",
        "email": "csirt@budiluhur.ac.id",
        "web": "https://csirt.budiluhur.ac.id/",
        "fullDesc": "Jakarta Selatan, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-budiluhur.png"
    },
    "udinus": {
        "univName": "Universitas Dian Nuswantoro",
        "csirtName": "UDINUS-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Dian Nuswantoro",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Semarang, Jawa Tengah",
        "email": "csirt@udinus.ac.id",
        "web": "-",
        "fullDesc": "Semarang, Jawa Tengah. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-udinus.jpg"
    },
    "undip": {
        "univName": "Universitas Diponegoro",
        "csirtName": "UNDIP-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Diponegoro",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Semarang, Jawa Tengah",
        "email": "csirt@undip.ac.id",
        "web": "-",
        "fullDesc": "Semarang, Jawa Tengah. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-undip.png"
    },
    "ugm": {
        "univName": "Universitas Gadjah Mada",
        "csirtName": "UGM-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Gadjah Mada",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Sleman, D.I. Yogyakarta",
        "email": "csirt@ugm.ac.id",
        "web": "https://csirt.ugm.ac.id/",
        "fullDesc": "Sleman, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-ugm.svg"
    },
    "unhas": {
        "univName": "Universitas Hasanuddin",
        "csirtName": "UNHAS-CSIRT",
        "type": "PTN",
        "regionBadge": "Sulawesi",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Hasanuddin",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Makassar, Sulawesi Selatan",
        "email": "csirt@unhas.ac.id",
        "web": "-",
        "fullDesc": "Makassar, Sulawesi Selatan. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-unhas.png"
    },
    "ui": {
        "univName": "Universitas Indonesia",
        "csirtName": "UI-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Indonesia",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Depok, Jawa Barat",
        "email": "csirt@ui.ac.id",
        "web": "-",
        "fullDesc": "Depok, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-ui.svg"
    },
    "uii": {
        "univName": "Universitas Islam Indonesia",
        "csirtName": "UII-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Indonesia",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Sleman, D.I. Yogyakarta",
        "email": "csirt@uii.ac.id",
        "web": "https://soc.uii.id/csirt/",
        "fullDesc": "Sleman, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uii.svg"
    },
    "uinsaizu": {
        "univName": "Universitas Islam Negeri Prof. K.H. Saifuddin Zuhri Purwokerto",
        "csirtName": "UIN SAIZU CSIRT",
        "type": "PTKIN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Prof. K.H. Saifuddin Zuhri Purwokerto",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Purwokerto, Jawa Tengah",
        "email": "csirt@uinsaizu.ac.id",
        "web": "https://tipd.uinsaizu.ac.id/",
        "fullDesc": "Purwokerto, Jawa Tengah. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uinsaizu.svg"
    },
    "uinsi": {
        "univName": "Universitas Islam Negeri Sultan Aji Muhammad Idris Samarinda",
        "csirtName": "UINSI-CSIRT",
        "type": "PTKIN",
        "regionBadge": "Kalimantan",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Sultan Aji Muhammad Idris Samarinda",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Samarinda, Kalimantan Timur",
        "email": "csirt@uinsi.ac.id",
        "web": "https://tipd.uinsi.ac.id/computer-security-incident-response-team-csirt/",
        "fullDesc": "Samarinda, Kalimantan Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uinsi.png"
    },
    "uinjuraisiwo": {
        "univName": "Universitas Islam Negeri Jurai Siwo Lampung",
        "csirtName": "UIN Jurai Siwo CSIRT",
        "type": "PTKIN",
        "regionBadge": "Sumatera",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Jurai Siwo Lampung",
        "strNumber": "Proses Pembentukan TTIS",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Lampung",
        "email": "csirt@uinjuraisiwo.ac.id",
        "web": "-",
        "fullDesc": "Lampung. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Internal",
            "Persiapan TTIS",
            "Sosialisasi Siber",
            "Asistensi BSSN"
        ],
        "logo": "logo-uinjuraisiwo.png"
    },
    "uinponorogo": {
        "univName": "Universitas Islam Negeri Kiai Ageng Muhammad Besari Ponorogo",
        "csirtName": "UIN Ponorogo CSIRT",
        "type": "PTKIN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Kiai Ageng Muhammad Besari Ponorogo",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Ponorogo, Jawa Timur",
        "email": "csirt@uinponorogo.ac.id",
        "web": "-",
        "fullDesc": "Ponorogo, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uinponorogo.png"
    },
    "uinpalangka": {
        "univName": "Universitas Islam Negeri Palangka Raya",
        "csirtName": "UIN Palangka Raya CSIRT",
        "type": "PTKIN",
        "regionBadge": "Kalimantan",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Palangka Raya",
        "strNumber": "Proses Pembentukan TTIS",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Palangka Raya, Kalimantan Tengah",
        "email": "csirt@uinpalangka.ac.id",
        "web": "-",
        "fullDesc": "Palangka Raya, Kalimantan Tengah. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Internal",
            "Persiapan TTIS",
            "Sosialisasi Siber",
            "Asistensi BSSN"
        ],
        "logo": "logo-uinpalangka.jpg"
    },
    "uinsuska": {
        "univName": "Universitas Islam Negeri Sultan Syarif Kasim Riau",
        "csirtName": "UIN Suska CSIRT",
        "type": "PTKIN",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Sultan Syarif Kasim Riau",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Pekanbaru, Riau",
        "email": "csirt@uinsuska.ac.id",
        "web": "-",
        "fullDesc": "Pekanbaru, Riau. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uinsuska.png"
    },
    "uinsgd": {
        "univName": "Universitas Islam Negeri Sunan Gunung Djati Bandung",
        "csirtName": "UIN SGD CSIRT",
        "type": "PTKIN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Sunan Gunung Djati Bandung",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Bandung, Jawa Barat",
        "email": "csirt@uinsgd.ac.id",
        "web": "-",
        "fullDesc": "Bandung, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uinsgd.jpg"
    },
    "uinmaliki": {
        "univName": "Universitas Islam Negeri Maulana Malik Ibrahim Malang",
        "csirtName": "UIN Maliki TTIS/CSIRT",
        "type": "PTKIN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Maulana Malik Ibrahim Malang",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Malang, Jawa Timur",
        "email": "csirt@uinmaliki.ac.id",
        "web": "https://ttis.uin-malang.ac.id/en/",
        "fullDesc": "Malang, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uinmaliki.png"
    },
    "uniji": {
        "univName": "Universitas Jakarta Internasional",
        "csirtName": "UNIJI-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Jakarta Internasional",
        "strNumber": "Proses Pembentukan TTIS",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Jakarta Barat, DKI Jakarta",
        "email": "csirt@uniji.ac.id",
        "web": "-",
        "fullDesc": "Jakarta Barat, DKI Jakarta. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Internal",
            "Persiapan TTIS",
            "Sosialisasi Siber",
            "Asistensi BSSN"
        ],
        "logo": "logo-uniji.png"
    },
    "atmajaya": {
        "univName": "Universitas Katolik Atma Jaya",
        "csirtName": "Atma Jaya CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Katolik Atma Jaya",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Jakarta Selatan, DKI Jakarta",
        "email": "csirt@atmajaya.ac.id",
        "web": "-",
        "fullDesc": "Jakarta Selatan, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-atmajaya.svg"
    },
    "maranatha": {
        "univName": "Universitas Kristen Maranatha Bandung",
        "csirtName": "ACAD UK Maranatha CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Kristen Maranatha Bandung",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Bandung, Jawa Barat",
        "email": "csirt@maranatha.ac.id",
        "web": "-",
        "fullDesc": "Bandung, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-maranatha.svg"
    },
    "ukpetra": {
        "univName": "Universitas Kristen Petra",
        "csirtName": "Petra-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Kristen Petra",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Surabaya, Jawa Timur",
        "email": "csirt@ukpetra.ac.id",
        "web": "-",
        "fullDesc": "Surabaya, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-ukpetra.svg"
    },
    "uksw": {
        "univName": "Universitas Kristen Satya Wacana",
        "csirtName": "UKSW-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Kristen Satya Wacana",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Salatiga, Jawa Tengah",
        "email": "csirt@uksw.ac.id",
        "web": "-",
        "fullDesc": "Salatiga, Jawa Tengah. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uksw.svg"
    },
    "uniku": {
        "univName": "Universitas Kuningan",
        "csirtName": "UNIKU-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Kuningan",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Kuningan, Jawa Barat",
        "email": "csirt@uniku.ac.id",
        "web": "https://csirt.uniku.ac.id/",
        "fullDesc": "Kuningan, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uniku.png"
    },
    "unma": {
        "univName": "Universitas Majalengka",
        "csirtName": "UNMA-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Majalengka",
        "strNumber": "Proses Pembentukan TTIS",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Majalengka, Jawa Barat",
        "email": "csirt@unma.ac.id",
        "web": "-",
        "fullDesc": "Majalengka, Jawa Barat. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Internal",
            "Persiapan TTIS",
            "Sosialisasi Siber",
            "Asistensi BSSN"
        ],
        "logo": "logo-unma.png"
    },
    "unram": {
        "univName": "Universitas Mataram",
        "csirtName": "UNRAM-CSIRT",
        "type": "PTN",
        "regionBadge": "Bali & Nusa Tenggara",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Mataram",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Mataram, Nusa Tenggara Barat",
        "email": "csirt@unram.ac.id",
        "web": "https://csirt.unram.ac.id/",
        "fullDesc": "Mataram, Nusa Tenggara Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-unram.png"
    },
    "umm": {
        "univName": "Universitas Muhammadiyah Malang",
        "csirtName": "UMM-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Muhammadiyah Malang",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Malang, Jawa Timur",
        "email": "csirt@umm.ac.id",
        "web": "-",
        "fullDesc": "Malang, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-umm.svg"
    },
    "ummetro": {
        "univName": "Universitas Muhammadiyah Metro",
        "csirtName": "UM Metro CSIRT",
        "type": "PTS",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Muhammadiyah Metro",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Metro, Lampung",
        "email": "csirt@ummetro.ac.id",
        "web": "-",
        "fullDesc": "Metro, Lampung. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-ummetro.png"
    },
    "umy": {
        "univName": "Universitas Muhammadiyah Yogyakarta",
        "csirtName": "UMY-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Muhammadiyah Yogyakarta",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Bantul, D.I. Yogyakarta",
        "email": "csirt@umy.ac.id",
        "web": "https://csirt.umy.ac.id/",
        "fullDesc": "Bantul, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-umy.png"
    },
    "mdp": {
        "univName": "Universitas Multi Data Palembang",
        "csirtName": "MDP-CSIRT",
        "type": "PTS",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Multi Data Palembang",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Palembang, Sumatera Selatan",
        "email": "csirt@mdp.ac.id",
        "web": "-",
        "fullDesc": "Palembang, Sumatera Selatan. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-mdp.png"
    },
    "uny": {
        "univName": "Universitas Negeri Yogyakarta",
        "csirtName": "UNY-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Negeri Yogyakarta",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Sleman, D.I. Yogyakarta",
        "email": "csirt@uny.ac.id",
        "web": "https://csirt.uny.ac.id/",
        "fullDesc": "Sleman, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uny.svg"
    },
    "unm": {
        "univName": "Universitas Nusa Mandiri",
        "csirtName": "ACAD UNM CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Nusa Mandiri",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Jakarta Timur, DKI Jakarta",
        "email": "csirt@unm.ac.id",
        "web": "https://csirt.nusamandiri.ac.id/",
        "fullDesc": "Jakarta Timur, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-unm.png"
    },
    "uti": {
        "univName": "Universitas Teknokrat Indonesia",
        "csirtName": "UTI-CSIRT",
        "type": "PTS",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Teknokrat Indonesia",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Bandar Lampung, Lampung",
        "email": "csirt@uti.ac.id",
        "web": "-",
        "fullDesc": "Bandar Lampung, Lampung. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-uti.png"
    },
    "ut": {
        "univName": "Universitas Terbuka",
        "csirtName": "UT-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Terbuka",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Tangerang Selatan, Banten",
        "email": "csirt@ut.ac.id",
        "web": "-",
        "fullDesc": "Tangerang Selatan, Banten. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-ut.svg"
    },
    "iainmadura": {
        "univName": "IAIN Madura (Institut Agama Islam Negeri Madura)",
        "csirtName": "IAINMadura-CSIRT",
        "type": "PTKIN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "UPT TIPD IAIN Madura",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Pamekasan, Madura, Jawa Timur",
        "email": "csirt@iainmadura.ac.id",
        "web": "-",
        "fullDesc": "Pamekasan, Madura, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-iainmadura.png"
    }
};

window.campusDataRegistryEn = {
    "akperhuskaya": {
        "univName": "Akademi Keperawatan Husada Karya Jaya",
        "csirtName": "AKPER HKJ-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "In Formation (No STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Akademi Keperawatan Husada Karya Jaya",
        "strNumber": "TTIS Accelerated Formation Stage",
        "date": "Under TTIS Formation",
        "rfcCompliance": "TTIS Profile & Guidelines Drafting",
        "province": "Jakarta Utara, DKI Jakarta",
        "email": "csirt@akperhuskaya.ac.id",
        "web": "-",
        "fullDesc": "Jakarta Utara, DKI Jakarta. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.",
        "services": [
            "Internal Defense",
            "TTIS Preparation",
            "Cyber Awareness",
            "BSSN Assistance"
        ],
        "logo": "logo-akperhuskaya.png"
    },
    "iainbone": {
        "univName": "Institut Agama Islam Negeri Bone",
        "csirtName": "IAIN Bone CSIRT",
        "type": "Islamic State (PTKIN)",
        "regionBadge": "Sulawesi",
        "statusText": "In Formation (No STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Institut Agama Islam Negeri Bone",
        "strNumber": "TTIS Accelerated Formation Stage",
        "date": "Under TTIS Formation",
        "rfcCompliance": "TTIS Profile & Guidelines Drafting",
        "province": "Watampone, Bone, Sulawesi Selatan",
        "email": "csirt@iainbone.ac.id",
        "web": "https://utipd.iain-bone.ac.id/",
        "fullDesc": "Watampone, Bone, Sulawesi Selatan. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.",
        "services": [
            "Internal Defense",
            "TTIS Preparation",
            "Cyber Awareness",
            "BSSN Assistance"
        ],
        "logo": "logo-iainbone.png"
    },
    "iaincurup": {
        "univName": "Institut Agama Islam Negeri Curup",
        "csirtName": "IAIN Curup CSIRT",
        "type": "Islamic State (PTKIN)",
        "regionBadge": "Sumatera",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Institut Agama Islam Negeri Curup",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Curup, Rejang Lebong, Bengkulu",
        "email": "csirt@iaincurup.ac.id",
        "web": "https://tipd.iaincurup.ac.id/csirt/",
        "fullDesc": "Curup, Rejang Lebong, Bengkulu. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-iaincurup.png"
    },
    "darmajaya": {
        "univName": "Institut Informatika dan Bisnis Darmaja",
        "csirtName": "Darmajaya-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Sumatera",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Institut Informatika dan Bisnis Darmaja",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Bandar Lampung, Lampung",
        "email": "csirt@darmajaya.ac.id",
        "web": "https://csirt.darmajaya.ac.id/",
        "fullDesc": "Bandar Lampung, Lampung. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-darmajaya.png"
    },
    "itb": {
        "univName": "Institut Teknologi Bandung",
        "csirtName": "ITB-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Institut Teknologi Bandung",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Bandung, Jawa Barat",
        "email": "csirt@itb.ac.id",
        "web": "https://csirt.itb.ac.id/",
        "fullDesc": "Bandung, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-itb.png"
    },
    "its": {
        "univName": "Institut Teknologi Sepuluh Nopember",
        "csirtName": "ITS-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Institut Teknologi Sepuluh Nopember",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Surabaya, Jawa Timur",
        "email": "csirt@its.ac.id",
        "web": "-",
        "fullDesc": "Surabaya, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-its.svg"
    },
    "pnj": {
        "univName": "Politeknik Negeri Jakarta",
        "csirtName": "PNJ-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Politeknik Negeri Jakarta",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Depok, Jawa Barat",
        "email": "csirt@pnj.ac.id",
        "web": "https://csirt.pnj.ac.id/",
        "fullDesc": "Depok, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-pnj.png"
    },
    "polteksahid": {
        "univName": "Politeknik Sahid",
        "csirtName": "Poltek Sahid CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "In Formation (No STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Politeknik Sahid",
        "strNumber": "TTIS Accelerated Formation Stage",
        "date": "Under TTIS Formation",
        "rfcCompliance": "TTIS Profile & Guidelines Drafting",
        "province": "Tangerang Selatan, Banten",
        "email": "csirt@polteksahid.ac.id",
        "web": "https://ttis.polteksahid.ac.id/",
        "fullDesc": "Tangerang Selatan, Banten. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.",
        "services": [
            "Internal Defense",
            "TTIS Preparation",
            "Cyber Awareness",
            "BSSN Assistance"
        ],
        "logo": "logo-polteksahid.png"
    },
    "poltekssn": {
        "univName": "Politeknik Siber dan Sandi Negara",
        "csirtName": "Poltek SSN CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Politeknik Siber dan Sandi Negara",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Bogor, Jawa Barat",
        "email": "csirt@poltekssn.ac.id",
        "web": "-",
        "fullDesc": "Bogor, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-poltekssn.png"
    },
    "ikmi": {
        "univName": "Sekolah Tinggi Manajemen Informatika dan Komputer IKMI Cirebon",
        "csirtName": "ACAD IKMI CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Sekolah Tinggi Manajemen Informatika dan Komputer IKMI Cirebon",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Cirebon, Jawa Barat",
        "email": "csirt@ikmi.ac.id",
        "web": "https://acad-csirt.ikmi.ac.id/",
        "fullDesc": "Cirebon, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-ikmi.png"
    },
    "stpn": {
        "univName": "Sekolah Tinggi Pertanahan Nasional",
        "csirtName": "STPN-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Sekolah Tinggi Pertanahan Nasional",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Sleman, D.I. Yogyakarta",
        "email": "csirt@stpn.ac.id",
        "web": "https://stpn.ac.id/teknologi-informasi-dan-komunikasi/csirt",
        "fullDesc": "Sleman, D.I. Yogyakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-stpn.svg"
    },
    "sttbandung": {
        "univName": "Sekolah Tinggi Teknologi Bandung STT Bandung",
        "csirtName": "STTB-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "In Formation (No STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Sekolah Tinggi Teknologi Bandung STT Bandung",
        "strNumber": "TTIS Accelerated Formation Stage",
        "date": "Under TTIS Formation",
        "rfcCompliance": "TTIS Profile & Guidelines Drafting",
        "province": "Bandung, Jawa Barat",
        "email": "csirt@sttbandung.ac.id",
        "web": "-",
        "fullDesc": "Bandung, Jawa Barat. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.",
        "services": [
            "Internal Defense",
            "TTIS Preparation",
            "Cyber Awareness",
            "BSSN Assistance"
        ],
        "logo": "logo-sttbandung.png"
    },
    "sttiniit": {
        "univName": "Sekolah Tinggi Teknologi Informasi NIIT",
        "csirtName": "STTI NIIT CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "In Formation (No STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Sekolah Tinggi Teknologi Informasi NIIT",
        "strNumber": "TTIS Accelerated Formation Stage",
        "date": "Under TTIS Formation",
        "rfcCompliance": "TTIS Profile & Guidelines Drafting",
        "province": "Jakarta Selatan, DKI Jakarta",
        "email": "csirt@sttiniit.ac.id",
        "web": "-",
        "fullDesc": "Jakarta Selatan, DKI Jakarta. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.",
        "services": [
            "Internal Defense",
            "TTIS Preparation",
            "Cyber Awareness",
            "BSSN Assistance"
        ],
        "logo": "logo-sttiniit.jpg"
    },
    "uta45": {
        "univName": "Universitas 17 Agustus 1945 Jakarta",
        "csirtName": "UTA45-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas 17 Agustus 1945 Jakarta",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Jakarta Utara, DKI Jakarta",
        "email": "csirt@uta45.ac.id",
        "web": "https://www.uta45jakarta.ac.id/csirt-uta45-jakarta/",
        "fullDesc": "Jakarta Utara, DKI Jakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uta45.jpg"
    },
    "uad": {
        "univName": "Universitas Ahmad Dahlan",
        "csirtName": "UAD-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Ahmad Dahlan",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Yogyakarta, D.I. Yogyakarta",
        "email": "csirt@uad.ac.id",
        "web": "https://csirt.uad.ac.id/",
        "fullDesc": "Yogyakarta, D.I. Yogyakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uad.png"
    },
    "unair": {
        "univName": "Universitas Airlangga",
        "csirtName": "UNAIR-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Airlangga",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Surabaya, Jawa Timur",
        "email": "csirt@unair.ac.id",
        "web": "https://csirt.unair.ac.id/",
        "fullDesc": "Surabaya, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-unair.png"
    },
    "uap": {
        "univName": "Universitas Aisyah Pringsewu",
        "csirtName": "UAP-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Sumatera",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Aisyah Pringsewu",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Pringsewu, Lampung",
        "email": "csirt@uap.ac.id",
        "web": "-",
        "fullDesc": "Pringsewu, Lampung. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uap.png"
    },
    "ubharajaya": {
        "univName": "Universitas Bhayangkara Jakarta Raya",
        "csirtName": "CSIRT UBHARA JAYA",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Bhayangkara Jakarta Raya",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Bekasi, Jawa Barat",
        "email": "csirt@ubharajaya.ac.id",
        "web": "https://csirt.ubharajaya.ac.id/",
        "fullDesc": "Bekasi, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-ubharajaya.png"
    },
    "ubbg": {
        "univName": "Universitas Bina Bangsa Getsempena",
        "csirtName": "CSIRT UBBG",
        "type": "Private (PTS)",
        "regionBadge": "Sumatera",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Bina Bangsa Getsempena",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Banda Aceh, Aceh",
        "email": "csirt@ubbg.ac.id",
        "web": "https://csirt.bbg.ac.id/",
        "fullDesc": "Banda Aceh, Aceh. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-ubbg.png"
    },
    "binadarma": {
        "univName": "Universitas Bina Darma",
        "csirtName": "UBD-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Sumatera",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Bina Darma",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Palembang, Sumatera Selatan",
        "email": "csirt@binadarma.ac.id",
        "web": "-",
        "fullDesc": "Palembang, Sumatera Selatan. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-binadarma.png"
    },
    "bsi": {
        "univName": "Universitas Bina Sarana Informatika",
        "csirtName": "ACAD UBSI CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Bina Sarana Informatika",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Jakarta Timur, DKI Jakarta",
        "email": "csirt@bsi.ac.id",
        "web": "https://csirt.bsi.ac.id/",
        "fullDesc": "Jakarta Timur, DKI Jakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-bsi.png"
    },
    "ub": {
        "univName": "Universitas Brawijaya",
        "csirtName": "UB-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Brawijaya",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Malang, Jawa Timur",
        "email": "csirt@ub.ac.id",
        "web": "https://csirt.ub.ac.id/",
        "fullDesc": "Malang, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-ub.svg"
    },
    "ubpkarawang": {
        "univName": "Universitas Buana Perjuangan Karawang",
        "csirtName": "ACAD UBP Karawang CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "In Formation (No STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Buana Perjuangan Karawang",
        "strNumber": "TTIS Accelerated Formation Stage",
        "date": "Under TTIS Formation",
        "rfcCompliance": "TTIS Profile & Guidelines Drafting",
        "province": "Karawang, Jawa Barat",
        "email": "csirt@ubpkarawang.ac.id",
        "web": "-",
        "fullDesc": "Karawang, Jawa Barat. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.",
        "services": [
            "Internal Defense",
            "TTIS Preparation",
            "Cyber Awareness",
            "BSSN Assistance"
        ],
        "logo": "logo-ubpkarawang.png"
    },
    "budiluhur": {
        "univName": "Universitas Budi Luhur",
        "csirtName": "ACAD UBL CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Budi Luhur",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Jakarta Selatan, DKI Jakarta",
        "email": "csirt@budiluhur.ac.id",
        "web": "https://csirt.budiluhur.ac.id/",
        "fullDesc": "Jakarta Selatan, DKI Jakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-budiluhur.png"
    },
    "udinus": {
        "univName": "Universitas Dian Nuswantoro",
        "csirtName": "UDINUS-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Dian Nuswantoro",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Semarang, Jawa Tengah",
        "email": "csirt@udinus.ac.id",
        "web": "-",
        "fullDesc": "Semarang, Jawa Tengah. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-udinus.jpg"
    },
    "undip": {
        "univName": "Universitas Diponegoro",
        "csirtName": "UNDIP-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Diponegoro",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Semarang, Jawa Tengah",
        "email": "csirt@undip.ac.id",
        "web": "-",
        "fullDesc": "Semarang, Jawa Tengah. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-undip.png"
    },
    "ugm": {
        "univName": "Universitas Gadjah Mada",
        "csirtName": "UGM-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Gadjah Mada",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Sleman, D.I. Yogyakarta",
        "email": "csirt@ugm.ac.id",
        "web": "https://csirt.ugm.ac.id/",
        "fullDesc": "Sleman, D.I. Yogyakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-ugm.svg"
    },
    "unhas": {
        "univName": "Universitas Hasanuddin",
        "csirtName": "UNHAS-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Sulawesi",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Hasanuddin",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Makassar, Sulawesi Selatan",
        "email": "csirt@unhas.ac.id",
        "web": "-",
        "fullDesc": "Makassar, Sulawesi Selatan. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-unhas.png"
    },
    "ui": {
        "univName": "Universitas Indonesia",
        "csirtName": "UI-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Indonesia",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Depok, Jawa Barat",
        "email": "csirt@ui.ac.id",
        "web": "-",
        "fullDesc": "Depok, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-ui.svg"
    },
    "uii": {
        "univName": "Universitas Islam Indonesia",
        "csirtName": "UII-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Indonesia",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Sleman, D.I. Yogyakarta",
        "email": "csirt@uii.ac.id",
        "web": "https://soc.uii.id/csirt/",
        "fullDesc": "Sleman, D.I. Yogyakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uii.svg"
    },
    "uinsaizu": {
        "univName": "Universitas Islam Negeri Prof. K.H. Saifuddin Zuhri Purwokerto",
        "csirtName": "UIN SAIZU CSIRT",
        "type": "Islamic State (PTKIN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Prof. K.H. Saifuddin Zuhri Purwokerto",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Purwokerto, Jawa Tengah",
        "email": "csirt@uinsaizu.ac.id",
        "web": "https://tipd.uinsaizu.ac.id/",
        "fullDesc": "Purwokerto, Jawa Tengah. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uinsaizu.svg"
    },
    "uinsi": {
        "univName": "Universitas Islam Negeri Sultan Aji Muhammad Idris Samarinda",
        "csirtName": "UINSI-CSIRT",
        "type": "Islamic State (PTKIN)",
        "regionBadge": "Kalimantan",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Sultan Aji Muhammad Idris Samarinda",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Samarinda, Kalimantan Timur",
        "email": "csirt@uinsi.ac.id",
        "web": "https://tipd.uinsi.ac.id/computer-security-incident-response-team-csirt/",
        "fullDesc": "Samarinda, Kalimantan Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uinsi.png"
    },
    "uinjuraisiwo": {
        "univName": "Universitas Islam Negeri Jurai Siwo Lampung",
        "csirtName": "UIN Jurai Siwo CSIRT",
        "type": "Islamic State (PTKIN)",
        "regionBadge": "Sumatera",
        "statusText": "In Formation (No STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Jurai Siwo Lampung",
        "strNumber": "TTIS Accelerated Formation Stage",
        "date": "Under TTIS Formation",
        "rfcCompliance": "TTIS Profile & Guidelines Drafting",
        "province": "Lampung",
        "email": "csirt@uinjuraisiwo.ac.id",
        "web": "-",
        "fullDesc": "Lampung. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.",
        "services": [
            "Internal Defense",
            "TTIS Preparation",
            "Cyber Awareness",
            "BSSN Assistance"
        ],
        "logo": "logo-uinjuraisiwo.png"
    },
    "uinponorogo": {
        "univName": "Universitas Islam Negeri Kiai Ageng Muhammad Besari Ponorogo",
        "csirtName": "UIN Ponorogo CSIRT",
        "type": "Islamic State (PTKIN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Kiai Ageng Muhammad Besari Ponorogo",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Ponorogo, Jawa Timur",
        "email": "csirt@uinponorogo.ac.id",
        "web": "-",
        "fullDesc": "Ponorogo, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uinponorogo.png"
    },
    "uinpalangka": {
        "univName": "Universitas Islam Negeri Palangka Raya",
        "csirtName": "UIN Palangka Raya CSIRT",
        "type": "Islamic State (PTKIN)",
        "regionBadge": "Kalimantan",
        "statusText": "In Formation (No STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Palangka Raya",
        "strNumber": "TTIS Accelerated Formation Stage",
        "date": "Under TTIS Formation",
        "rfcCompliance": "TTIS Profile & Guidelines Drafting",
        "province": "Palangka Raya, Kalimantan Tengah",
        "email": "csirt@uinpalangka.ac.id",
        "web": "-",
        "fullDesc": "Palangka Raya, Kalimantan Tengah. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.",
        "services": [
            "Internal Defense",
            "TTIS Preparation",
            "Cyber Awareness",
            "BSSN Assistance"
        ],
        "logo": "logo-uinpalangka.jpg"
    },
    "uinsuska": {
        "univName": "Universitas Islam Negeri Sultan Syarif Kasim Riau",
        "csirtName": "UIN Suska CSIRT",
        "type": "Islamic State (PTKIN)",
        "regionBadge": "Sumatera",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Sultan Syarif Kasim Riau",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Pekanbaru, Riau",
        "email": "csirt@uinsuska.ac.id",
        "web": "-",
        "fullDesc": "Pekanbaru, Riau. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uinsuska.png"
    },
    "uinsgd": {
        "univName": "Universitas Islam Negeri Sunan Gunung Djati Bandung",
        "csirtName": "UIN SGD CSIRT",
        "type": "Islamic State (PTKIN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Sunan Gunung Djati Bandung",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Bandung, Jawa Barat",
        "email": "csirt@uinsgd.ac.id",
        "web": "-",
        "fullDesc": "Bandung, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uinsgd.jpg"
    },
    "uinmaliki": {
        "univName": "Universitas Islam Negeri Maulana Malik Ibrahim Malang",
        "csirtName": "UIN Maliki TTIS/CSIRT",
        "type": "Islamic State (PTKIN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Maulana Malik Ibrahim Malang",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Malang, Jawa Timur",
        "email": "csirt@uinmaliki.ac.id",
        "web": "https://ttis.uin-malang.ac.id/en/",
        "fullDesc": "Malang, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uinmaliki.png"
    },
    "uniji": {
        "univName": "Universitas Jakarta Internasional",
        "csirtName": "UNIJI-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "In Formation (No STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Jakarta Internasional",
        "strNumber": "TTIS Accelerated Formation Stage",
        "date": "Under TTIS Formation",
        "rfcCompliance": "TTIS Profile & Guidelines Drafting",
        "province": "Jakarta Barat, DKI Jakarta",
        "email": "csirt@uniji.ac.id",
        "web": "-",
        "fullDesc": "Jakarta Barat, DKI Jakarta. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.",
        "services": [
            "Internal Defense",
            "TTIS Preparation",
            "Cyber Awareness",
            "BSSN Assistance"
        ],
        "logo": "logo-uniji.png"
    },
    "atmajaya": {
        "univName": "Universitas Katolik Atma Jaya",
        "csirtName": "Atma Jaya CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Katolik Atma Jaya",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Jakarta Selatan, DKI Jakarta",
        "email": "csirt@atmajaya.ac.id",
        "web": "-",
        "fullDesc": "Jakarta Selatan, DKI Jakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-atmajaya.svg"
    },
    "maranatha": {
        "univName": "Universitas Kristen Maranatha Bandung",
        "csirtName": "ACAD UK Maranatha CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Kristen Maranatha Bandung",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Bandung, Jawa Barat",
        "email": "csirt@maranatha.ac.id",
        "web": "-",
        "fullDesc": "Bandung, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-maranatha.svg"
    },
    "ukpetra": {
        "univName": "Universitas Kristen Petra",
        "csirtName": "Petra-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Kristen Petra",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Surabaya, Jawa Timur",
        "email": "csirt@ukpetra.ac.id",
        "web": "-",
        "fullDesc": "Surabaya, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-ukpetra.svg"
    },
    "uksw": {
        "univName": "Universitas Kristen Satya Wacana",
        "csirtName": "UKSW-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Kristen Satya Wacana",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Salatiga, Jawa Tengah",
        "email": "csirt@uksw.ac.id",
        "web": "-",
        "fullDesc": "Salatiga, Jawa Tengah. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uksw.svg"
    },
    "uniku": {
        "univName": "Universitas Kuningan",
        "csirtName": "UNIKU-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Kuningan",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Kuningan, Jawa Barat",
        "email": "csirt@uniku.ac.id",
        "web": "https://csirt.uniku.ac.id/",
        "fullDesc": "Kuningan, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uniku.png"
    },
    "unma": {
        "univName": "Universitas Majalengka",
        "csirtName": "UNMA-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "In Formation (No STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Majalengka",
        "strNumber": "TTIS Accelerated Formation Stage",
        "date": "Under TTIS Formation",
        "rfcCompliance": "TTIS Profile & Guidelines Drafting",
        "province": "Majalengka, Jawa Barat",
        "email": "csirt@unma.ac.id",
        "web": "-",
        "fullDesc": "Majalengka, Jawa Barat. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.",
        "services": [
            "Internal Defense",
            "TTIS Preparation",
            "Cyber Awareness",
            "BSSN Assistance"
        ],
        "logo": "logo-unma.png"
    },
    "unram": {
        "univName": "Universitas Mataram",
        "csirtName": "UNRAM-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Bali & Nusa Tenggara",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Mataram",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Mataram, Nusa Tenggara Barat",
        "email": "csirt@unram.ac.id",
        "web": "https://csirt.unram.ac.id/",
        "fullDesc": "Mataram, Nusa Tenggara Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-unram.png"
    },
    "umm": {
        "univName": "Universitas Muhammadiyah Malang",
        "csirtName": "UMM-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Muhammadiyah Malang",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Malang, Jawa Timur",
        "email": "csirt@umm.ac.id",
        "web": "-",
        "fullDesc": "Malang, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-umm.svg"
    },
    "ummetro": {
        "univName": "Universitas Muhammadiyah Metro",
        "csirtName": "UM Metro CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Sumatera",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Muhammadiyah Metro",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Metro, Lampung",
        "email": "csirt@ummetro.ac.id",
        "web": "-",
        "fullDesc": "Metro, Lampung. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-ummetro.png"
    },
    "umy": {
        "univName": "Universitas Muhammadiyah Yogyakarta",
        "csirtName": "UMY-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Muhammadiyah Yogyakarta",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Bantul, D.I. Yogyakarta",
        "email": "csirt@umy.ac.id",
        "web": "https://csirt.umy.ac.id/",
        "fullDesc": "Bantul, D.I. Yogyakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-umy.png"
    },
    "mdp": {
        "univName": "Universitas Multi Data Palembang",
        "csirtName": "MDP-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Sumatera",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Multi Data Palembang",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Palembang, Sumatera Selatan",
        "email": "csirt@mdp.ac.id",
        "web": "-",
        "fullDesc": "Palembang, Sumatera Selatan. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-mdp.png"
    },
    "uny": {
        "univName": "Universitas Negeri Yogyakarta",
        "csirtName": "UNY-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Negeri Yogyakarta",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Sleman, D.I. Yogyakarta",
        "email": "csirt@uny.ac.id",
        "web": "https://csirt.uny.ac.id/",
        "fullDesc": "Sleman, D.I. Yogyakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uny.svg"
    },
    "unm": {
        "univName": "Universitas Nusa Mandiri",
        "csirtName": "ACAD UNM CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Nusa Mandiri",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Jakarta Timur, DKI Jakarta",
        "email": "csirt@unm.ac.id",
        "web": "https://csirt.nusamandiri.ac.id/",
        "fullDesc": "Jakarta Timur, DKI Jakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-unm.png"
    },
    "uti": {
        "univName": "Universitas Teknokrat Indonesia",
        "csirtName": "UTI-CSIRT",
        "type": "Private (PTS)",
        "regionBadge": "Sumatera",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Teknokrat Indonesia",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Bandar Lampung, Lampung",
        "email": "csirt@uti.ac.id",
        "web": "-",
        "fullDesc": "Bandar Lampung, Lampung. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-uti.png"
    },
    "ut": {
        "univName": "Universitas Terbuka",
        "csirtName": "UT-CSIRT",
        "type": "Public (PTN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Terbuka",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Tangerang Selatan, Banten",
        "email": "csirt@ut.ac.id",
        "web": "-",
        "fullDesc": "Tangerang Selatan, Banten. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-ut.svg"
    },
    "iainmadura": {
        "univName": "IAIN Madura (Institut Agama Islam Negeri Madura)",
        "csirtName": "IAINMadura-CSIRT",
        "type": "Islamic State (PTKIN)",
        "regionBadge": "Jawa & DIY",
        "statusText": "Active (BSSN STR)",
        "statusClass": "status-active",
        "leadDept": "UPT TIPD IAIN Madura",
        "strNumber": "Official BSSN STR Registered",
        "date": "STR Officially Registered",
        "rfcCompliance": "Registered & Published",
        "province": "Pamekasan, Madura, Jawa Timur",
        "email": "csirt@iainmadura.ac.id",
        "web": "-",
        "fullDesc": "Pamekasan, Madura, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.",
        "services": [
            "Incident Response",
            "Incident Coordination",
            "Cyber Threat Monitoring",
            "Cybersecurity Education"
        ],
        "logo": "logo-iainmadura.png"
    }
};

window.openCampusModal = function(campusId) {
  if (!campusId) return;
  var data = window.campusDataRegistry[campusId];
  if (!data) return;

  var modal = document.getElementById("acadCampusModal");
  if (!modal) return;

  var elUnivName = document.getElementById("cmUnivName");
  var elCsirtName = document.getElementById("cmCsirtName");
  if (elUnivName) elUnivName.textContent = data.univName;
  if (elCsirtName) elCsirtName.innerHTML = '<i class="fa-solid fa-shield-halved"></i> ' + data.csirtName;

  var elTypeBadge = document.getElementById("cmTypeBadge");
  var elStatusBadge = document.getElementById("cmStatusBadge");
  var elRegionBadge = document.getElementById("cmRegionBadge");

  if (elTypeBadge) {
    elTypeBadge.innerHTML = '<i class="fa-solid fa-building-columns"></i> ' + data.type;
  }
  if (elStatusBadge) {
    var isAct = data.statusClass === "status-active";
    elStatusBadge.className = "cm-badge-status " + (isAct ? "status-active" : "status-forming");
    elStatusBadge.innerHTML = (isAct ? '<i class="fa-solid fa-circle-check"></i> ' : '<i class="fa-solid fa-hourglass-half"></i> ') + data.statusText;
  }
  if (elRegionBadge) {
    elRegionBadge.innerHTML = '<i class="fa-solid fa-location-dot"></i> ' + data.regionBadge;
  }

  var elLogoImg = document.getElementById("cmLogoImg");
  var elLogoBadge = document.getElementById("cmLogoBadge");
  var cardImg = document.querySelector('.campus-card[data-campus-id="' + campusId + '"] img.campus-univ-logo');

  if (cardImg && elLogoImg) {
    elLogoImg.src = cardImg.src;
    elLogoImg.alt = "Logo " + data.univName;
    elLogoImg.style.display = "block";
    if (elLogoBadge) elLogoBadge.style.display = "none";
  } else if (elLogoBadge) {
    if (elLogoImg) elLogoImg.style.display = "none";
    elLogoBadge.textContent = data.monogram || "CSIRT";
    elLogoBadge.style.display = "flex";
  }

  var elLeadDept = document.getElementById("cmLeadDept");
  var elStrNumber = document.getElementById("cmStrNumber");
  var elDate = document.getElementById("cmDate");
  var elRfcCompliance = document.getElementById("cmRfcCompliance");
  var elProvince = document.getElementById("cmProvince");

  if (elLeadDept) elLeadDept.textContent = data.leadDept;
  if (elStrNumber) elStrNumber.textContent = data.strNumber;
  if (elDate) elDate.textContent = data.date;
  if (elRfcCompliance) elRfcCompliance.textContent = data.rfcCompliance;
  if (elProvince) elProvince.textContent = data.province;

  var elEmailLink = document.getElementById("cmEmailLink");
  var elWebLink = document.getElementById("cmWebLink");
  var elVisitBtn = document.getElementById("cmVisitBtn");

  if (elEmailLink) {
    elEmailLink.href = "mailto:" + data.email;
    elEmailLink.textContent = data.email;
  }
  if (elWebLink) {
    if (data.web && data.web !== "-") {
      elWebLink.href = data.web;
      elWebLink.innerHTML = data.web.replace(/^https?:\/\//, "").replace(/\/$/, "") + ' <i class="fa-solid fa-arrow-up-right-from-square"></i>';
      elWebLink.style.pointerEvents = "auto";
      elWebLink.style.opacity = "1";
    } else {
      elWebLink.removeAttribute("href");
      elWebLink.innerHTML = '<span style="color: #94A3B8; font-size: 0.85rem;">- (Belum Memiliki Portal CSIRT)</span>';
      elWebLink.style.pointerEvents = "none";
      elWebLink.style.opacity = "0.75";
    }
  }
  if (elVisitBtn) {
    if (data.web && data.web !== "-") {
      elVisitBtn.href = data.web;
      elVisitBtn.style.display = "inline-flex";
    } else {
      elVisitBtn.removeAttribute("href");
      elVisitBtn.style.display = "none";
    }
  }

  var elFullDesc = document.getElementById("cmFullDesc");
  var elScope = document.getElementById("cmScope");

  if (elFullDesc) elFullDesc.textContent = data.fullDesc;
  if (elScope) elScope.textContent = data.scope;

  var elServicesGrid = document.getElementById("cmServicesGrid");
  if (elServicesGrid) {
    elServicesGrid.innerHTML = "";
    (data.services || []).forEach(function (svc) {
      var tag = document.createElement("span");
      tag.className = "cm-service-tag";
      tag.innerHTML = '<i class="fa-solid fa-shield-check"></i> ' + svc;
      elServicesGrid.appendChild(tag);
    });
  }

  modal.classList.add("open");
  modal.classList.add("active");
  modal.style.display = "flex";
  document.documentElement.classList.add("modal-open");
  document.body.classList.add("modal-open");
  document.body.style.overflow = "hidden";
};

window.__closeCampusModal = function() {
  var modal = document.getElementById("acadCampusModal");
  if (!modal) return;
  modal.classList.remove("open");
  modal.classList.remove("active");
  modal.style.display = "none";
  document.documentElement.classList.remove("modal-open");
  document.body.classList.remove("modal-open");
  document.body.style.overflow = "";
};

window.switchDirectoryView = function(view) {
  var btnCards = document.getElementById("btnViewCards");
  var btnTable = document.getElementById("btnViewTable");
  var cardsWrap = document.getElementById("campusCardsContainer");
  var tableWrap = document.getElementById("campusDirectoryTableWrap");

  if (view === "table") {
    if (btnTable) btnTable.classList.add("active");
    if (btnCards) btnCards.classList.remove("active");
    if (cardsWrap) cardsWrap.style.display = "none";
    if (tableWrap) {
      tableWrap.style.display = "block";
      tableWrap.style.visibility = "visible";
      tableWrap.style.opacity = "1";
    }
  } else {
    if (btnCards) btnCards.classList.add("active");
    if (btnTable) btnTable.classList.remove("active");
    if (cardsWrap) {
      cardsWrap.style.display = "grid";
      cardsWrap.style.visibility = "visible";
      cardsWrap.style.opacity = "1";
    }
    if (tableWrap) tableWrap.style.display = "none";
  }
  if (typeof window.filterDirectory === "function") {
    window.filterDirectory();
  }
};

window.currentDirectoryFilter = { region: "all" };

window.filterDirectory = function() {
  var searchInput = document.getElementById("dirLiveSearchInput");
  var statusSelect = document.getElementById("dirStatusSelect");
  var typeSelect = document.getElementById("dirTypeSelect");
  var clearBtn = document.getElementById("dirSearchClearBtn");
  var resetBtn = document.getElementById("dirResetFiltersBtn");
  var counterEl = document.getElementById("dirFilteredCount");
  var emptyState = document.getElementById("dirEmptyState");
  var cardsWrap = document.getElementById("campusCardsContainer");
  var tableWrap = document.getElementById("campusDirectoryTableWrap");
  var btnTable = document.getElementById("btnViewTable");
  var isTableView = btnTable && btnTable.classList.contains("active");

  var query = searchInput ? searchInput.value.toLowerCase().trim() : "";
  var status = statusSelect ? statusSelect.value : "all";
  var type = typeSelect ? typeSelect.value : "all";
  var region = window.currentDirectoryFilter.region || "all";

  if (clearBtn) {
    clearBtn.style.display = query ? "flex" : "none";
  }

  var isFiltered = (query !== "") || (status !== "all") || (type !== "all") || (region !== "all");
  if (resetBtn) {
    resetBtn.style.display = isFiltered ? "inline-flex" : "none";
  }

  var matchCards = 0;
  var cards = document.querySelectorAll("#campusCardsContainer .campus-card");
  cards.forEach(function (card) {
    var cardRegion = card.getAttribute("data-region") || "";
    var cardType = card.getAttribute("data-type") || "";
    var cardStatus = card.getAttribute("data-status") || "";
    var cardText = card.textContent.toLowerCase();

    var matchRegion = (region === "all") || (cardRegion === region) || (region === "nasional" && cardRegion === "nasional");
    var matchType = (type === "all") || (cardType === type);
    var matchStatus = (status === "all") || (cardStatus === status);
    var matchSearch = !query || cardText.includes(query);

    if (matchRegion && matchType && matchStatus && matchSearch) {
      card.classList.remove("is-hidden");
      card.setAttribute("data-hidden", "false");
      card.style.removeProperty("display");
      card.style.display = "";
      card.style.opacity = "1";
      matchCards++;
    } else {
      card.classList.add("is-hidden");
      card.setAttribute("data-hidden", "true");
      card.style.setProperty("display", "none", "important");
    }
  });

  var matchRows = 0;
  var rows = document.querySelectorAll("#csirtDirectoryTable tbody tr");
  rows.forEach(function (row) {
    var rowRegion = row.getAttribute("data-region") || "";
    var rowType = row.getAttribute("data-type") || "";
    var rowStatus = row.getAttribute("data-status") || "";
    var rowText = row.textContent.toLowerCase();

    var matchRegion = (region === "all") || (rowRegion === region) || (region === "nasional" && rowRegion === "nasional");
    var matchType = (type === "all") || (rowType === type);
    var matchStatus = (status === "all") || (rowStatus === status);
    var matchSearch = !query || rowText.includes(query);

    if (matchRegion && matchType && matchStatus && matchSearch) {
      row.classList.remove("is-hidden");
      row.setAttribute("data-hidden", "false");
      row.style.removeProperty("display");
      row.style.display = "";
      matchRows++;
    } else {
      row.classList.add("is-hidden");
      row.setAttribute("data-hidden", "true");
      row.style.setProperty("display", "none", "important");
    }
  });

  var totalMatches = Math.max(matchCards, matchRows);
  if (counterEl) {
    counterEl.textContent = totalMatches;
  }

  if (totalMatches === 0) {
    if (emptyState) emptyState.style.display = "block";
    if (cardsWrap) cardsWrap.style.setProperty("display", "none", "important");
    if (tableWrap) tableWrap.style.setProperty("display", "none", "important");
  } else {
    if (emptyState) emptyState.style.display = "none";
    if (isTableView) {
      if (cardsWrap) cardsWrap.style.setProperty("display", "none", "important");
      if (tableWrap) {
        tableWrap.style.removeProperty("display");
        tableWrap.style.display = "block";
        tableWrap.style.visibility = "visible";
        tableWrap.style.opacity = "1";
      }
    } else {
      if (cardsWrap) {
        cardsWrap.style.removeProperty("display");
        cardsWrap.style.display = "";
        cardsWrap.style.visibility = "visible";
        cardsWrap.style.opacity = "1";
      }
      if (tableWrap) tableWrap.style.display = "none";
    }
  }
};

window.activateRegion = function(regionKey) {
  if (!regionKey) regionKey = "all";
  window.currentDirectoryFilter.region = regionKey;

  var regionCards = document.querySelectorAll(".region-select-card");
  regionCards.forEach(function (card) {
    var cardReg = card.getAttribute("data-region") || "all";
    if (cardReg === regionKey) {
      card.classList.add("active");
    } else {
      card.classList.remove("active");
    }
  });

  var netIslands = document.querySelectorAll(".net-island-path");
  netIslands.forEach(function (isl) {
    var islReg = isl.getAttribute("data-region");
    if (regionKey === "all" || islReg === regionKey) {
      isl.classList.add("active-region");
    } else {
      isl.classList.remove("active-region");
    }
  });

  var netNodes = document.querySelectorAll(".network-node");
  netNodes.forEach(function (node) {
    var nodeReg = node.getAttribute("data-region");
    if (regionKey === "all" || nodeReg === regionKey) {
      node.classList.add("active");
    } else {
      node.classList.remove("active");
    }
  });

  var pills = document.querySelectorAll(".dir-pill-btn");
  pills.forEach(function (pill) {
    var pReg = pill.getAttribute("data-region") || "all";
    if (pReg === regionKey) {
      pill.classList.add("active");
    } else {
      pill.classList.remove("active");
    }
  });

  window.filterDirectory();
};

window.resetDirectoryFilters = function() {
  var liveSearchInput = document.getElementById("dirLiveSearchInput");
  var statusSelect = document.getElementById("dirStatusSelect");
  var typeSelect = document.getElementById("dirTypeSelect");
  if (liveSearchInput) liveSearchInput.value = "";
  if (statusSelect) statusSelect.value = "all";
  if (typeSelect) typeSelect.value = "all";
  window.activateRegion("all");
};

window.clearDirectorySearch = function() {
  var liveSearchInput = document.getElementById("dirLiveSearchInput");
  if (liveSearchInput) {
    liveSearchInput.value = "";
    liveSearchInput.focus();
  }
  window.filterDirectory();
};
</script>


<!-- Google Fonts Preconnect & High-Impact Typography Loading -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

<!-- Critical Inline Styles for Guaranteed 100% Navbar Visibility & Zero-Clipping -->
<style id="acad-critical-island-navbar">
.acad-island-navbar {
    position: fixed !important;
    top: 16px !important;
    left: 50% !important;
    transform: translateX(-50%) !important;
    z-index: 9999999 !important;
    width: calc(100% - 48px) !important;
    max-width: 1200px !important;
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto !important;
    display: block !important;
    margin: 0 auto !important;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
    box-sizing: border-box !important;
}

@media (min-width: 1400px) {
    .acad-island-navbar {
        max-width: 1200px !important;
    }
}

@media (min-width: 1200px) and (max-width: 1399px) {
    .acad-island-navbar {
        max-width: 1140px !important;
    }
}

@media (min-width: 992px) and (max-width: 1199px) {
    .acad-island-navbar {
        max-width: 960px !important;
        width: calc(100% - 48px) !important;
    }
}

@media (max-width: 991px) {
    .acad-island-navbar {
        max-width: 720px !important;
        width: calc(100% - 32px) !important;
    }
}

@media (max-width: 768px) {
    .acad-island-navbar {
        top: 14px !important;
        width: calc(100% - 24px) !important;
        max-width: 100% !important;
    }
}

@media (max-width: 480px) {
    .acad-island-navbar {
        top: 12px !important;
        width: calc(100% - 20px) !important;
        max-width: 100% !important;
    }
}

.acad-island-navbar.island-compact {
    top: 16px !important;
}

@media (max-width: 768px) {
    .acad-island-navbar.island-compact {
        top: 14px !important;
    }
}

@media (max-width: 480px) {
    .acad-island-navbar.island-compact {
        top: 12px !important;
    }
}

.acad-island-navbar .island-inner {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    width: 100% !important;
    background: #000000 !important; /* Pure Sleek Solid Dark - Reference Image 2 */
    border: 1px solid rgba(255, 255, 255, 0.16) !important;
    border-radius: 9999px !important;
    padding: 6px 20px 6px 20px !important;
    box-shadow: none !important; /* Hilangkan shadow completely as requested */
}

.acad-island-navbar.island-compact .island-inner {
    background: #000000 !important;
    border-color: rgba(255, 255, 255, 0.24) !important;
    padding: 5px 18px 5px 18px !important;
    box-shadow: none !important;
}

.acad-island-navbar .island-right-group {
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
}

.acad-island-navbar .island-brand {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    text-decoration: none !important;
    flex-shrink: 0 !important;
}

.acad-island-navbar .island-brand-img,
.reader-island-navbar .island-brand-img {
    height: 32px !important;
    width: auto !important;
    max-width: 160px !important;
    border-radius: 4px !important;
    background: #FFFFFF !important;
    display: block !important;
    object-fit: contain !important;
    transition: transform 0.2s ease !important;
}

.acad-island-navbar .island-brand:hover .island-brand-img {
    transform: scale(1.04) !important;
}

.acad-island-navbar .island-logo-circle {
    width: 36px !important;
    height: 36px !important;
    border-radius: 50% !important;
    background: #FFFFFF !important; /* White circular badge like Reference Image 2 */
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    color: #B85035 !important;
    font-size: 1.05rem !important;
    flex-shrink: 0 !important;
    box-shadow: none !important;
    transition: transform 0.2s ease !important;
}

.acad-island-navbar .island-brand:hover .island-logo-circle {
    transform: scale(1.06) !important;
}

.acad-island-navbar .island-logo-text {
    font-family: 'Outfit', sans-serif !important;
    font-size: 1.15rem !important;
    font-weight: 800 !important;
    letter-spacing: -0.01em !important;
    display: flex !important;
    align-items: center !important;
    line-height: 1 !important;
}

.acad-island-navbar .logo-acad {
    color: #FFFFFF !important;
    text-shadow: none !important;
    transition: color 0.2s ease !important;
}

.acad-island-navbar .logo-csirt {
    color: #E06341 !important;
    text-shadow: none !important;
    margin-left: 5px !important;
    transition: color 0.2s ease !important;
}

.acad-island-navbar .island-nav-menu {
    display: flex !important;
    align-items: center !important;
    gap: 2px !important;
}

.acad-island-navbar .island-link {
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.86rem !important;
    font-weight: 600 !important;
    color: #94A3B8 !important; /* Clean readable muted gray - Reference Image 2 */
    text-decoration: none !important;
    padding: 7px 13px !important;
    border-radius: 9999px !important;
    display: inline-flex !important;
    align-items: center !important;
    white-space: nowrap !important;
    border: 1px solid transparent !important;
    text-shadow: none !important;
    box-shadow: none !important;
    transition: all 0.2s ease !important;
}

.acad-island-navbar .island-link:hover {
    color: #FFFFFF !important;
    background: rgba(255, 255, 255, 0.08) !important;
}

.acad-island-navbar .island-link.active {
    color: #FFFFFF !important;
    background: rgba(255, 255, 255, 0.14) !important;
    border-color: rgba(255, 255, 255, 0.16) !important;
    box-shadow: none !important;
}

.acad-island-navbar .island-dropdown {
    position: relative !important;
}

.acad-island-navbar .island-dropdown-toggle {
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.86rem !important;
    font-weight: 600 !important;
    color: #94A3B8 !important;
    background: transparent !important;
    border: 1px solid transparent !important;
    padding: 7px 12px !important;
    border-radius: 9999px !important;
    cursor: pointer !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
    box-shadow: none !important;
    transition: all 0.2s ease !important;
}

.acad-island-navbar .island-dropdown-toggle:hover {
    color: #FFFFFF !important;
    background: rgba(255, 255, 255, 0.08) !important;
}

.acad-island-navbar .island-dropdown-content {
    position: absolute !important;
    top: calc(100% + 12px) !important;
    right: 0 !important;
    background: #000000 !important;
    border: 1px solid rgba(255, 255, 255, 0.16) !important;
    border-radius: 16px !important;
    min-width: 250px !important;
    padding: 8px !important;
    display: none !important;
    box-shadow: none !important;
}

.acad-island-navbar .island-dropdown.open .island-dropdown-content {
    display: flex !important;
    flex-direction: column !important;
    gap: 3px !important;
}

.acad-island-navbar .island-dropdown-content a {
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.84rem !important;
    font-weight: 600 !important;
    color: #CBD5E1 !important;
    padding: 8px 12px !important;
    border-radius: 10px !important;
    text-decoration: none !important;
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
    transition: background 0.18s ease !important;
}

.acad-island-navbar .island-dropdown-content a:hover {
    background: rgba(184, 80, 53, 0.2) !important;
    color: #FFFFFF !important;
}

.acad-island-navbar .island-cta-wrap {
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
}

.acad-island-navbar .island-pill-btn {
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.82rem !important;
    font-weight: 700 !important;
    000 !important;
    background: #FFFFFF !important; /* White pill button like Reference Image 2 */
    padding: 7px 18px !important;
    border-radius: 9999px !important;
    text-decoration: none !important;
    display: inline-flex !important;
    align-items: center !important;
    border: none !important;
    box-shadow: none !important;
    white-space: nowrap !important;
    transition: all 0.2s ease !important;
}

.acad-island-navbar .island-pill-btn:hover {
    transform: translateY(-1px) !important;
    background: #F1F5F9 !important;
    000 !important;
}

.acad-island-navbar .island-lang-tab,
.island-lang-tab {
    display: inline-flex !important;
    align-items: center !important;
    background: rgba(255, 255, 255, 0.08) !important;
    border: 1px solid rgba(255, 255, 255, 0.18) !important;
    border-radius: 9999px !important;
    padding: 2px !important;
    gap: 2px !important;
    box-shadow: none !important;
    transition: all 0.2s ease !important;
}

.island-lang-tab .lang-tab-btn {
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.76rem !important;
    font-weight: 700 !important;
    color: #94A3B8 !important;
    background: transparent !important;
    border: none !important;
    padding: 4px 10px !important;
    border-radius: 9999px !important;
    cursor: pointer !important;
    line-height: 1 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
    outline: none !important;
}

.island-lang-tab .lang-tab-btn:hover {
    color: #FFFFFF !important;
    background: rgba(255, 255, 255, 0.10) !important;
}

.island-lang-tab .lang-tab-btn.active,
.island-lang-tab .lang-tab-btn.active:hover,
.acad-island-navbar .island-lang-tab .lang-tab-btn.active,
.acad-island-navbar .island-lang-tab .lang-tab-btn.active:hover {
    background: #B85035 !important;
    color: #FFFFFF !important;
    box-shadow: 0 2px 8px rgba(184, 80, 53, 0.45) !important;
}

.acad-island-navbar .island-theme-toggle {
    width: 36px !important;
    height: 36px !important;
    min-width: 36px !important;
    max-width: 36px !important;
    min-height: 36px !important;
    max-height: 36px !important;
    aspect-ratio: 1 / 1 !important;
    border-radius: 50% !important;
    border: 1px solid rgba(255, 255, 255, 0.18) !important;
    background: rgba(255, 255, 255, 0.08) !important;
    color: #FDE047 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    font-size: 0.90rem !important;
    padding: 0 !important;
    margin: 0 !important;
    box-sizing: border-box !important;
    flex: 0 0 36px !important;
    flex-shrink: 0 !important;
    box-shadow: none !important;
    transition: background 0.2s ease, border-color 0.2s ease !important;
    line-height: 1 !important;
    transform: none !important;
    overflow: hidden !important;
}

.acad-island-navbar .island-theme-toggle:hover {
    background: rgba(255, 255, 255, 0.16) !important;
    transform: none !important;
}

.acad-island-navbar .island-theme-toggle i {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    line-height: 1 !important;
    margin: 0 !important;
    padding: 0 !important;
    transition: transform 0.25s ease !important;
}

@media (hover: hover) {
    .acad-island-navbar .island-theme-toggle:hover i {
        transform: rotate(15deg);
    }
}

.acad-island-navbar .island-theme-toggle .icon-moon {
    display: none !important;
}
.acad-island-navbar .island-theme-toggle .icon-sun {
    display: inline-block !important;
}

.acad-island-navbar .island-mobile-toggle {
    display: none !important;
    background: transparent !important;
    border: none !important;
    color: #FFFFFF !important;
    font-size: 1.1rem !important;
    cursor: pointer !important;
    padding: 6px 10px !important;
}

.acad-island-navbar .island-mobile-drawer {
    display: none !important;
    position: absolute !important;
    top: calc(100% + 12px) !important;
    left: 0 !important;
    right: 0 !important;
    background: #000000 !important;
    border: 1px solid rgba(255, 255, 255, 0.16) !important;
    border-radius: 20px !important;
    padding: 12px !important;
    flex-direction: column !important;
    gap: 4px !important;
    box-shadow: none !important;
}
.acad-island-navbar .island-mobile-drawer.open {
    display: flex !important;
}
.acad-island-navbar .island-mobile-drawer .island-drawer-link {
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.88rem !important;
    font-weight: 600 !important;
    color: #CBD5E1 !important;
    padding: 10px 14px !important;
    border-radius: 12px !important;
    text-decoration: none !important;
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
}
.acad-island-navbar .island-mobile-drawer .island-drawer-divider {
    border: none !important;
    border-top: 1px solid rgba(255, 255, 255, 0.12) !important;
    margin: 6px 0 !important;
}

@media (max-width: 1080px) {
    .acad-island-navbar .island-nav-menu,
    .acad-island-navbar .island-pill-btn {
        display: none !important;
    }
    .acad-island-navbar .island-mobile-toggle {
        display: inline-flex !important;
    }
}

/* ==========================================================================
   Light Mode Dynamic Island Navbar Overrides
   ========================================================================== */
html[data-theme="light"] .acad-island-navbar .island-inner {
    background: #FFFFFF !important;
    border: 1px solid rgba(15, 23, 42, 0.12) !important;
    box-shadow: none !important; /* Zero shadow */
}

html[data-theme="light"] .acad-island-navbar.island-compact .island-inner {
    background: #FFFFFF !important;
    border-color: rgba(15, 23, 42, 0.18) !important;
    box-shadow: none !important;
}

html[data-theme="light"] .acad-island-navbar .island-logo-circle {
    background: #0F172A !important;
    color: #FFFFFF !important;
}

html[data-theme="light"] .acad-island-navbar .logo-acad {
    color: #0F172A !important;
}
html[data-theme="light"] .acad-island-navbar .logo-csirt {
    color: #B85035 !important;
}

html[data-theme="light"] .acad-island-navbar .island-link {
    color: #475569 !important;
    text-shadow: none !important;
}

html[data-theme="light"] .acad-island-navbar .island-link:hover {
    color: #0F172A !important;
    background: rgba(15, 23, 42, 0.05) !important;
}

html[data-theme="light"] .acad-island-navbar .island-link.active {
    color: #0F172A !important;
    background: rgba(15, 23, 42, 0.08) !important;
    border-color: rgba(15, 23, 42, 0.12) !important;
    box-shadow: none !important;
}

html[data-theme="light"] .acad-island-navbar .island-dropdown-toggle {
    color: #475569 !important;
}

html[data-theme="light"] .acad-island-navbar .island-dropdown-toggle:hover {
    color: #0F172A !important;
    background: rgba(15, 23, 42, 0.05) !important;
}

html[data-theme="light"] .acad-island-navbar .island-dropdown-content {
    background: #FFFFFF !important;
    border: 1px solid rgba(15, 23, 42, 0.12) !important;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08) !important;
}

html[data-theme="light"] .acad-island-navbar .island-dropdown-content a {
    color: #1E293B !important;
}

html[data-theme="light"] .acad-island-navbar .island-dropdown-content a:hover {
    background: rgba(184, 80, 53, 0.08) !important;
    color: #B85035 !important;
}

html[data-theme="light"] .acad-island-navbar .island-pill-btn {
    background: #0F172A !important;
    color: #FFFFFF !important;
}

html[data-theme="light"] .acad-island-navbar .island-pill-btn:hover {
    background: #1E293B !important;
    color: #FFFFFF !important;
}

html[data-theme="light"] .acad-island-navbar .island-lang-tab,
html[data-theme="light"] .island-lang-tab {
    background: rgba(15, 23, 42, 0.05) !important;
    border-color: rgba(15, 23, 42, 0.14) !important;
}

html[data-theme="light"] .island-lang-tab .lang-tab-btn {
    color: #64748B !important;
}

html[data-theme="light"] .island-lang-tab .lang-tab-btn:hover {
    color: #0F172A !important;
    background: rgba(15, 23, 42, 0.05) !important;
}

html[data-theme="light"] .island-lang-tab .lang-tab-btn.active,
html[data-theme="light"] .island-lang-tab .lang-tab-btn.active:hover,
html[data-theme="light"] .acad-island-navbar .island-lang-tab .lang-tab-btn.active,
html[data-theme="light"] .acad-island-navbar .island-lang-tab .lang-tab-btn.active:hover {
    background: #B85035 !important;
    color: #FFFFFF !important;
    box-shadow: 0 2px 8px rgba(184, 80, 53, 0.25) !important;
}

html[data-theme="light"] .acad-island-navbar .island-theme-toggle {
    border-color: rgba(15, 23, 42, 0.14) !important;
    background: rgba(15, 23, 42, 0.05) !important;
    color: #0F172A !important;
    box-shadow: none !important;
}

html[data-theme="light"] .acad-island-navbar .island-theme-toggle .icon-sun {
    display: none !important;
}
html[data-theme="light"] .acad-island-navbar .island-theme-toggle .icon-moon {
    display: inline-block !important;
}

html[data-theme="light"] .acad-island-navbar .island-mobile-toggle {
    color: #0F172A !important;
}

html[data-theme="light"] .acad-island-navbar .island-mobile-drawer {
    background: #FFFFFF !important;
    border-color: rgba(15, 23, 42, 0.12) !important;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.10) !important;
}
html[data-theme="light"] .acad-island-navbar .island-mobile-drawer .island-drawer-link {
    color: #1E293B !important;
}
html[data-theme="light"] .acad-island-navbar .island-mobile-drawer .island-drawer-link:hover {
    background: rgba(184, 80, 53, 0.08) !important;
    color: #B85035 !important;
}
html[data-theme="light"] .acad-island-navbar .island-mobile-drawer .island-drawer-divider {
    border-color: rgba(15, 23, 42, 0.10) !important;
}
html[data-theme="light"] .acad-island-navbar .island-mobile-drawer span {
    color: #1E293B !important;
}

/* Light Mode Hero Background - Pure White #FFFFFF */
body.home,
body.front-page,
html[data-theme="light"] body,
html:not([data-theme="dark"]) body {
    background-color: #FFFFFF !important;
}

html[data-theme="light"] .acad-home-hero,
html:not([data-theme="dark"]) .acad-home-hero {
    background: #FFFFFF !important;
    background-color: #FFFFFF !important;
}

/* =============================================================================
   Uniform Section Height & Gap Standardization (Identical Vertical Spacing: 85px)
   ============================================================================= */
.acad-home-hero {
    position: relative;
    z-index: 2;
    padding-top: 115px !important;
    padding-bottom: 85px !important;
}

.acad-about-section,
.acad-network-section,
.acad-core-pillars-section,
.acad-workflow-section,
.acad-knowledge-section,
.acad-activities-gallery-section,
.acad-leadership-section {
    position: relative;
    padding-top: 85px !important;
    padding-bottom: 85px !important;
    margin-top: 0 !important;
    margin-bottom: 0 !important;
}

.acad-leadership-section {
    border-top: none !important;
}

.acad-blog-direct-section {
    margin-top: 85px !important;
    padding-top: 85px !important;
}

@media (max-width: 768px) {
    .acad-home-hero {
        padding-top: 100px !important;
        padding-bottom: 55px !important;
    }

    .acad-about-section,
    .acad-network-section,
    .acad-core-pillars-section,
    .acad-workflow-section,
    .acad-knowledge-section,
    .acad-activities-gallery-section,
    .acad-leadership-section {
        padding-top: 55px !important;
        padding-bottom: 55px !important;
    }

    .acad-blog-direct-section {
        margin-top: 55px !important;
        padding-top: 55px !important;
    }
}

/* About Us Section Styles */
.acad-about-section {
    position: relative;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}
.acad-about-section .about-heading {
    font-family: 'Outfit', sans-serif !important;
    font-size: 2.2rem !important;
    font-weight: 800 !important;
    color: #FFFFFF !important;
    line-height: 1.25 !important;
    margin: 0 0 20px !important;
    letter-spacing: -0.02em !important;
}
.acad-about-section .about-lead {
    font-size: 1.05rem !important;
    color: #E2E8F0 !important;
    line-height: 1.75 !important;
    margin-bottom: 14px !important;
}
.acad-about-section .about-desc {
    font-size: 0.95rem !important;
    color: #94A3B8 !important;
    line-height: 1.75 !important;
    margin-bottom: 14px !important;
}
.acad-about-section .about-desc:last-of-type {
    margin-bottom: 26px !important;
}
.about-pillars-grid {
    display: grid !important;
    grid-template-columns: 1fr !important;
    gap: 16px !important;
    margin-bottom: 32px !important;
}
@media (max-width: 768px) {
    .about-pillars-grid {
        grid-template-columns: 1fr !important;
    }
}
.about-pillar-card {
    display: flex !important;
    gap: 12px !important;
    align-items: flex-start !important;
    padding: 14px 16px !important;
    background: rgba(255, 255, 255, 0.03) !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    border-radius: 12px !important;
}
.about-pillar-card .pillar-icon {
    width: 38px !important;
    height: 38px !important;
    border-radius: 8px !important;
    background: rgba(224, 99, 65, 0.15) !important;
    color: #E06341 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 1.1rem !important;
    flex-shrink: 0 !important;
}
.about-pillar-card h5 {
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.95rem !important;
    font-weight: 700 !important;
    color: #FFFFFF !important;
    margin: 0 0 4px !important;
}
.about-pillar-card span {
    font-size: 0.82rem !important;
    color: #94A3B8 !important;
    line-height: 1.4 !important;
    display: block !important;
}
.about-action-row {
    display: flex !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    gap: 16px !important;
}
.btn-discover-more {
    display: inline-flex !important;
    align-items: center !important;
    gap: 10px !important;
    background: #E06341 !important;
    color: #FFFFFF !important;
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.95rem !important;
    font-weight: 700 !important;
    padding: 12px 28px !important;
    border-radius: 9999px !important;
    text-decoration: none !important;
    border: 1px solid rgba(255, 255, 255, 0.15) !important;
    box-shadow: none !important;
    transition: all 0.25s ease !important;
}
.btn-discover-more:hover {
    background: #B85035 !important;
    color: #FFFFFF !important;
    transform: translateY(-2px) !important;
}
.discover-hint {
    font-size: 0.84rem !important;
    color: #94A3B8 !important;
    line-height: 1.4 !important;
}
.about-stats-showcase {
    background: rgba(15, 23, 42, 0.92) !important;
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
    border-radius: 20px !important;
    padding: 28px !important;
    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.35s cubic-bezier(0.16, 1, 0.3, 1) !important;
    will-change: transform;
}
.about-stats-showcase:hover {
    transform: translateY(-6px) scale(1.015) !important;
    border-color: rgba(224, 99, 65, 0.4) !important;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.45), 0 0 25px rgba(224, 99, 65, 0.15) !important;
}
.about-stat-box.stat-primary {
    background: linear-gradient(135deg, rgba(224, 99, 65, 0.2) 0%, rgba(184, 80, 53, 0.05) 100%) !important;
    border: 1px solid rgba(224, 99, 65, 0.3) !important;
    border-radius: 16px !important;
    padding: 24px !important;
    text-align: center !important;
    margin-bottom: 20px !important;
    transition: border-color 0.35s ease, box-shadow 0.35s ease, transform 0.35s ease !important;
}
.about-stats-showcase:hover .about-stat-box.stat-primary {
    border-color: rgba(224, 99, 65, 0.55) !important;
    box-shadow: 0 10px 25px rgba(224, 99, 65, 0.22) !important;
    transform: translateY(-2px) !important;
}
.about-stat-box .stat-number {
    font-family: 'Outfit', sans-serif !important;
    font-size: 3rem !important;
    font-weight: 800 !important;
    color: #FFFFFF !important;
    line-height: 1 !important;
    transition: transform 0.35s ease !important;
}
.about-stats-showcase:hover .about-stat-box .stat-number {
    transform: scale(1.04) !important;
}
.about-stat-box .stat-label {
    font-family: 'Outfit', sans-serif !important;
    font-size: 1rem !important;
    font-weight: 700 !important;
    color: #E06341 !important;
    margin-top: 6px !important;
}
.about-stat-box .stat-sub {
    font-size: 0.82rem !important;
    color: #94A3B8 !important;
    margin-top: 4px !important;
}
.about-meta-list .meta-item {
    display: flex !important;
    gap: 14px !important;
    align-items: flex-start !important;
    padding: 12px 0 !important;
    border-top: 1px solid rgba(255, 255, 255, 0.06) !important;
}
.about-meta-list .m-icon,
.m-icon,
.step-icon,
.step-tag,
.cap-icon-box,
.cap-feature-list,
.cap-card-link,
.str-cert-badge,
.campus-badge,
.network-filter-bar,
.guidance-header i,
.g-icon,
.guidance-item .g-arrow {
    display: none !important;
}
.campus-univ-logo-wrap {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 58px !important;
    height: 58px !important;
    min-width: 58px !important;
    padding: 6px !important;
    background: #FFFFFF !important;
    border-radius: 14px !important;
    border: 1px solid rgba(255, 255, 255, 0.28) !important;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.18) !important;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
    overflow: hidden !important;
}
.campus-card:hover .campus-univ-logo-wrap {
    transform: scale(1.08) !important;
    box-shadow: 0 8px 20px rgba(224, 99, 65, 0.35) !important;
}
.campus-univ-logo {
    max-height: 46px !important;
    max-width: 46px !important;
    width: auto !important;
    height: auto !important;
    object-fit: contain !important;
    display: block !important;
    margin: 0 auto !important;
}
.campus-footer {
    display: flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
    padding-top: 14px !important;
}
.guidance-item {
    padding: 14px 18px !important;
}
html[data-theme="light"] .campus-univ-logo-wrap {
    background: #FFFFFF !important;
    border-color: rgba(15, 23, 42, 0.1) !important;
    box-shadow: 0 3px 10px rgba(15, 23, 42, 0.08) !important;
}
html[data-theme="light"] .campus-footer {
    border-top-color: rgba(15, 23, 42, 0.08) !important;
}
.capability-card {
    min-height: auto !important;
    padding: 28px !important;
}
.capability-card p {
    margin-bottom: 0 !important;
}
.about-meta-list .m-title {
    display: block !important;
    font-family: 'Outfit', sans-serif !important;
    font-weight: 700 !important;
    font-size: 0.92rem !important;
    color: #FFFFFF !important;
}
.about-meta-list .m-desc {
    font-size: 0.82rem !important;
    color: #94A3B8 !important;
    line-height: 1.5 !important;
}

/* Light Mode Overrides for About Us */
html[data-theme="light"] .acad-about-section {
    border-bottom-color: rgba(15, 23, 42, 0.08) !important;
}
html[data-theme="light"] .acad-about-section .about-heading {
    color: #0F172A !important;
}
html[data-theme="light"] .acad-about-section .about-lead {
    color: #334155 !important;
}
html[data-theme="light"] .acad-about-section .about-desc {
    color: #64748B !important;
}
html[data-theme="light"] .about-pillar-card {
    background: #FFFFFF !important;
    border: 1px solid rgba(15, 23, 42, 0.08) !important;
}
html[data-theme="light"] .about-pillar-card h5 {
    color: #0F172A !important;
}
html[data-theme="light"] .about-pillar-card span {
    color: #64748B !important;
}
html[data-theme="light"] .about-stats-showcase {
    background: #FFFFFF !important;
    border: 1px solid rgba(15, 23, 42, 0.1) !important;
}
html[data-theme="light"] .about-stats-showcase:hover {
    border-color: rgba(184, 80, 53, 0.35) !important;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08), 0 0 25px rgba(184, 80, 53, 0.10) !important;
}
html[data-theme="light"] .about-stat-box.stat-primary {
    background: linear-gradient(135deg, rgba(224, 99, 65, 0.10) 0%, rgba(241, 245, 249, 0.8) 100%) !important;
    border-color: rgba(224, 99, 65, 0.22) !important;
}
html[data-theme="light"] .about-stats-showcase:hover .about-stat-box.stat-primary {
    border-color: rgba(184, 80, 53, 0.45) !important;
    box-shadow: 0 10px 24px rgba(184, 80, 53, 0.14) !important;
}
html[data-theme="light"] .about-stat-box .stat-number {
    color: #0F172A !important;
}
html[data-theme="light"] .about-meta-list .meta-item {
    border-top-color: rgba(15, 23, 42, 0.06) !important;
}
html[data-theme="light"] .about-meta-list .m-title {
    color: #0F172A !important;
}
html[data-theme="light"] .about-meta-list .m-desc {
    color: #64748B !important;
}
html[data-theme="light"] .btn-discover-more {
    background: #0F172A !important;
    color: #FFFFFF !important;
    border-color: rgba(15, 23, 42, 0.2) !important;
}
html[data-theme="light"] .btn-discover-more:hover {
    background: #B85035 !important;
    color: #FFFFFF !important;
}
html[data-theme="light"] .discover-hint {
    color: #64748B !important;
}

/* Executive Centered Layout - Balanced Margins */
.acad-home-wrapper .container,
.acad-history-wrapper .container,
.hero-container-wide {
    width: 100% !important;
    max-width: 1200px !important;
    margin-left: auto !important;
    margin-right: auto !important;
    padding-left: 24px !important;
    padding-right: 24px !important;
    box-sizing: border-box !important;
}

@media (min-width: 1400px) {
    .acad-home-wrapper .container,
    .acad-history-wrapper .container,
    .hero-container-wide {
        max-width: 1200px !important;
    }
}

@media (min-width: 1200px) and (max-width: 1399px) {
    .acad-home-wrapper .container,
    .acad-history-wrapper .container,
    .hero-container-wide {
        max-width: 1140px !important;
        padding-left: 24px !important;
        padding-right: 24px !important;
    }
}

@media (min-width: 992px) and (max-width: 1199px) {
    .acad-home-wrapper .container,
    .acad-history-wrapper .container,
    .hero-container-wide {
        max-width: 960px !important;
        padding-left: 20px !important;
        padding-right: 20px !important;
    }
}

/* =============================================================================
   Card Sizing Harmony & Familiar UI/UX Grid Alignment
   ============================================================================= */
/* 4 Pillars (What We Do / Our Services): Clean Balanced 2x2 Grid matching Wireframe */
.core-pillars-grid,
.core-pillars-grid.four-pillars,
.core-pillars-grid.five-pillars {
    display: grid !important;
    grid-template-columns: repeat(2, 1fr) !important;
    gap: 28px !important;
    align-items: stretch !important;
}
.core-pillars-grid .core-pillar-card,
.core-pillars-grid.four-pillars .core-pillar-card,
.core-pillars-grid.five-pillars .core-pillar-card {
    grid-column: span 1 !important;
    display: flex !important;
    flex-direction: column !important;
    height: 100% !important;
    padding: 24px 22px !important;
    box-sizing: border-box !important;
    border-radius: 20px !important;
}
.core-pillar-card .pillar-card-title {
    font-size: 1.25rem !important;
    font-weight: 700 !important;
    letter-spacing: 0.02em !important;
    display: flex !important;
    align-items: center !important;
    margin-bottom: 12px !important;
}
.core-pillar-card .pillar-card-desc {
    font-size: 0.92rem !important;
    line-height: 1.65 !important;
    margin-bottom: 20px !important;
}
.core-pillar-card .pillar-feature-list {
    margin-top: auto !important;
    padding-top: 16px !important;
    border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
}
html[data-theme="light"] .core-pillar-card .pillar-feature-list {
    border-top-color: rgba(15, 23, 42, 0.08) !important;
}
@media (max-width: 768px) {
    .core-pillars-grid,
    .core-pillars-grid.four-pillars,
    .core-pillars-grid.five-pillars {
        grid-template-columns: 1fr !important;
        gap: 20px !important;
    }
    .core-pillars-grid .core-pillar-card,
    .core-pillars-grid.four-pillars .core-pillar-card,
    .core-pillars-grid.five-pillars .core-pillar-card {
        max-width: 100% !important;
    }
}

/* Pillar Card Image Placeholder */
.pillar-card-image-wrap {
    width: 100%;
    aspect-ratio: 16 / 9;
    min-height: 175px;
    max-height: 230px;
    border-radius: 14px;
    overflow: hidden;
    margin-bottom: 20px;
    position: relative;
    background: rgba(255, 255, 255, 0.03);
    border: 1.5px dashed rgba(255, 255, 255, 0.16);
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    box-sizing: border-box;
}

.core-pillar-card:hover .pillar-card-image-wrap {
    border-color: var(--pillar-accent, var(--csirt-terracotta-bright));
    border-style: solid;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.28);
}

.pillar-image-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.045) 0%, rgba(255, 255, 255, 0.015) 100%);
    padding: 20px;
    box-sizing: border-box;
    text-align: center;
    user-select: none;
    transition: all 0.3s ease;
}

.core-pillar-card:hover .pillar-image-placeholder {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.075) 0%, rgba(255, 255, 255, 0.025) 100%);
}

.placeholder-inner {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.placeholder-icon {
    font-size: 2rem;
    color: var(--pillar-accent, #94A3B8);
    opacity: 0.85;
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

.core-pillar-card:hover .placeholder-icon {
    transform: scale(1.1);
}

.placeholder-text {
    font-family: var(--font-heading, inherit);
    font-size: 0.88rem;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--csirt-text-muted, #94A3B8);
    transition: color 0.3s ease;
}

.core-pillar-card:hover .placeholder-text {
    color: var(--csirt-text-light, #FFFFFF);
}

/* Light Mode matching Wireframe Pinkish/Warm tint */
html[data-theme="light"] .pillar-card-image-wrap {
    background: #F8EDED;
    border: 1.5px dashed #DDC5C5;
}

html[data-theme="light"] .core-pillar-card:hover .pillar-card-image-wrap {
    border-color: var(--pillar-accent, #E06341);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
}

html[data-theme="light"] .pillar-image-placeholder {
    background: linear-gradient(135deg, #FAF0F0 0%, #F4E8E8 100%);
}

html[data-theme="light"] .core-pillar-card:hover .pillar-image-placeholder {
    background: linear-gradient(135deg, #FFF5F5 0%, #F8EDED 100%);
}

html[data-theme="light"] .placeholder-text {
    color: #4A4A4A;
}

html[data-theme="light"] .core-pillar-card:hover .placeholder-text {
    color: #111827;
}

/* Real image support */
.pillar-card-image-wrap:has(img) {
    border-style: solid;
    border-color: rgba(255, 255, 255, 0.12);
}
html[data-theme="light"] .pillar-card-image-wrap:has(img) {
    border-color: rgba(0, 0, 0, 0.08);
}
.pillar-card-image-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    border-radius: 12px;
}

/* Services Header Centered Layout with Discover More CTA Below Pillars */
.services-header-split,
.services-header-center {
    margin-bottom: 38px;
    text-align: center;
    display: flex;
    justify-content: center;
}
.services-header-info {
    max-width: 820px;
    margin: 0 auto;
    text-align: center;
}
.services-section-title {
    font-size: clamp(2rem, 3.5vw, 2.7rem);
    font-weight: 800;
    line-height: 1.25;
    color: #FFFFFF;
    margin-bottom: 14px;
    text-align: center;
}
html[data-theme="light"] .services-section-title {
    color: #0F172A;
}
.services-section-desc {
    font-size: 1.05rem;
    line-height: 1.7;
    color: #94A3B8;
    margin: 0 auto;
    max-width: 780px;
    text-align: center;
}
html[data-theme="light"] .services-section-desc {
    color: #475569;
}
.services-discover-wrap {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    gap: 14px;
    margin-top: 36px;
    text-align: left;
}
.services-discover-more-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 24px;
    background: linear-gradient(135deg, rgba(224, 99, 65, 0.95), rgba(200, 75, 45, 0.95));
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 12px;
    color: #FFFFFF !important;
    font-family: var(--font-heading, sans-serif);
    font-size: 0.92rem;
    font-weight: 700;
    letter-spacing: 0.02em;
    text-decoration: none;
    box-shadow: 0 4px 18px rgba(224, 99, 65, 0.32);
    transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1);
}
.services-discover-more-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(224, 99, 65, 0.45);
    filter: brightness(1.1);
    color: #FFFFFF !important;
}
.services-discover-more-btn .discover-btn-arrow {
    display: inline-flex;
    transition: transform 0.25s ease;
}
.services-discover-more-btn:hover .discover-btn-arrow {
    transform: translateX(4px);
}
.pillar-card-action-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 16px;
    font-family: var(--font-mono, monospace);
    font-size: 0.8rem;
    font-weight: 700;
    color: var(--pillar-accent, #38BDF8) !important;
    text-decoration: none;
    transition: transform 0.2s ease, opacity 0.2s ease;
}
.pillar-card-action-link:hover {
    opacity: 0.85;
    transform: translateX(4px);
}



/* Campus Directory Cards Equal Height & Pinned Baseline */
.network-campus-grid,
#campusCardsContainer {
    display: grid !important;
    grid-template-columns: repeat(3, 1fr) !important;
    gap: 24px !important;
    align-items: stretch !important;
    width: 100% !important;
    box-sizing: border-box !important;
}
.campus-card {
    display: flex !important;
    flex-direction: column !important;
    height: 100% !important;
    justify-content: space-between !important;
    padding: 24px !important;
    box-sizing: border-box !important;
}
/* Strict Filter Hiding */
.campus-card.is-hidden,
.campus-card[data-hidden="true"],
.campus-card[style*="display: none"] {
    display: none !important;
}

@media (max-width: 1024px) {
    .network-campus-grid,
    #campusCardsContainer {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 18px !important;
    }
}

@media (max-width: 768px) {
    .network-campus-grid,
    #campusCardsContainer {
        display: flex !important;
        flex-direction: column !important;
        grid-template-columns: 1fr !important;
        gap: 16px !important;
        width: 100% !important;
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 auto !important;
    }
    .campus-card {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 100% !important;
        flex: 0 0 100% !important;
        box-sizing: border-box !important;
        margin: 0 0 16px 0 !important;
        padding: 20px 18px !important;
        border-radius: 16px !important;
    }
    .campus-card-inner {
        width: 100% !important;
        min-width: 0 !important;
        box-sizing: border-box !important;
    }
    .campus-name {
        font-size: 1.08rem !important;
        min-height: auto !important;
    }
    .campus-desc {
        min-height: auto !important;
    }
}

html[data-client-device="mobile"] .network-campus-grid,
html[data-client-device="mobile"] #campusCardsContainer {
    display: flex !important;
    flex-direction: column !important;
    grid-template-columns: 1fr !important;
    gap: 16px !important;
    width: 100% !important;
    max-width: 100% !important;
}

html[data-client-device="mobile"] .campus-card {
    width: 100% !important;
    max-width: 100% !important;
    min-width: 100% !important;
    flex: 0 0 100% !important;
    box-sizing: border-box !important;
    margin: 0 0 16px 0 !important;
    padding: 20px 18px !important;
    border-radius: 16px !important;
}
.campus-card-inner {
    display: flex !important;
    flex-direction: column !important;
    flex: 1 1 auto !important;
}
.campus-name {
    font-size: 1.12rem !important;
    font-weight: 700 !important;
    min-height: 2.8rem !important;
    display: -webkit-box !important;
    -webkit-line-clamp: 2 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
    margin-bottom: 14px !important;
}
.campus-points-box {
    flex-grow: 1 !important;
    margin-bottom: 14px !important;
}
.campus-desc {
    margin-top: auto !important;
    font-size: 0.86rem !important;
    line-height: 1.55 !important;
    min-height: 2.8rem !important;
    display: -webkit-box !important;
    -webkit-line-clamp: 2 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
}
.campus-footer {
    margin-top: 14px !important;
    padding-top: 12px !important;
    border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
}
html[data-theme="light"] .campus-footer {
    border-top-color: rgba(15, 23, 42, 0.08) !important;
}

/* Learning Track Cards Equal Height */
.learning-paths-grid {
    display: grid !important;
    grid-template-columns: repeat(4, 1fr) !important;
    gap: 20px !important;
    align-items: stretch !important;
}
.learning-track-card {
    display: flex !important;
    flex-direction: column !important;
    height: 100% !important;
    justify-content: space-between !important;
    padding: 26px 20px !important;
    box-sizing: border-box !important;
}
.learning-track-card .track-name {
    font-size: 1.18rem !important;
    min-height: 2.6rem !important;
    display: flex !important;
    align-items: center !important;
    margin-bottom: 10px !important;
}
.learning-track-card .track-desc {
    font-size: 0.86rem !important;
    line-height: 1.55 !important;
    min-height: 3.8rem !important;
    margin-bottom: 16px !important;
}
.learning-track-card .track-modules-list {
    margin-top: auto !important;
}
@media (max-width: 1080px) {
    .learning-paths-grid {
        grid-template-columns: repeat(2, 1fr) !important;
    }
}
@media (max-width: 640px) {
    .learning-paths-grid {
        grid-template-columns: 1fr !important;
    }
}


/* =============================================================================
   Knowledge Hub 2-Card Layout (Matching User Reference Wireframe)
   ============================================================================= */
.acad-knowledge-section {
    position: relative !important;
    border-top: 1px solid rgba(255, 255, 255, 0.06) !important;
}
html[data-theme="light"] .acad-knowledge-section {
    border-top-color: rgba(15, 23, 42, 0.08) !important;
}
.knowledge-hub-grid {
    display: grid !important;
    grid-template-columns: repeat(2, 1fr) !important;
    gap: 32px !important;
    align-items: stretch !important;
    margin-top: 10px !important;
}
.knowledge-hub-card {
    background: rgba(15, 23, 42, 0.65) !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    border-radius: 20px !important;
    overflow: hidden !important;
    display: flex !important;
    flex-direction: column !important;
    transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1) !important;
    cursor: pointer !important;
    box-shadow: 0 16px 40px -12px rgba(0, 0, 0, 0.45) !important;
}
.knowledge-hub-card:hover {
    transform: translateY(-8px) !important;
    border-color: rgba(224, 99, 65, 0.45) !important;
    box-shadow: 0 24px 50px -12px rgba(0, 0, 0, 0.6), 0 0 35px -8px rgba(224, 99, 65, 0.22) !important;
}
html[data-theme="light"] .knowledge-hub-card {
    background: #FFFFFF !important;
    border-color: rgba(15, 23, 42, 0.08) !important;
    box-shadow: 0 14px 34px -10px rgba(15, 23, 42, 0.08) !important;
}
html[data-theme="light"] .knowledge-hub-card:hover {
    border-color: rgba(224, 99, 65, 0.4) !important;
    box-shadow: 0 22px 45px -10px rgba(15, 23, 42, 0.12), 0 0 25px -5px rgba(224, 99, 65, 0.18) !important;
}
.knowledge-hub-thumb {
    width: 100% !important;
    height: 250px !important;
    position: relative !important;
    overflow: hidden !important;
    background: #0B0F19 !important;
}
.knowledge-hub-img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1) !important;
    display: block !important;
}
.knowledge-hub-card:hover .knowledge-hub-img {
    transform: scale(1.05) !important;
}
.knowledge-hub-badge {
    position: absolute !important;
    top: 16px !important;
    left: 16px !important;
    background: rgba(15, 23, 42, 0.95) !important;
    border: 1px solid rgba(255, 255, 255, 0.15) !important;
    color: #F8FAFC !important;
    font-size: 0.72rem !important;
    font-weight: 700 !important;
    letter-spacing: 0.06em !important;
    text-transform: uppercase !important;
    padding: 6px 14px !important;
    border-radius: 8px !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
}
.knowledge-hub-body {
    padding: 30px 28px 26px 28px !important;
    display: flex !important;
    flex-direction: column !important;
    flex: 1 !important;
    justify-content: space-between !important;
}
.knowledge-hub-title {
    font-family: 'Outfit', sans-serif !important;
    font-size: 1.55rem !important;
    font-weight: 800 !important;
    letter-spacing: 0.04em !important;
    text-transform: uppercase !important;
    color: #FFFFFF !important;
    margin: 0 0 12px 0 !important;
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
}
html[data-theme="light"] .knowledge-hub-title {
    color: #0F172A !important;
}
.knowledge-hub-desc {
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    font-size: 0.92rem !important;
    line-height: 1.65 !important;
    color: #94A3B8 !important;
    margin: 0 0 18px 0 !important;
}
html[data-theme="light"] .knowledge-hub-desc {
    color: #475569 !important;
}
.knowledge-hub-features {
    list-style: none !important;
    padding: 0 !important;
    margin: 0 0 24px 0 !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 10px !important;
}
.knowledge-hub-features li {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    font-size: 0.88rem !important;
    color: #CBD5E1 !important;
}
.knowledge-hub-features li i {
    color: var(--csirt-terracotta-bright, #E06341) !important;
    font-size: 0.88rem !important;
    flex-shrink: 0 !important;
}
html[data-theme="light"] .knowledge-hub-features li {
    color: #334155 !important;
}
.knowledge-hub-footer {
    margin-top: auto !important;
    padding-top: 18px !important;
    border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
    display: flex !important;
    justify-content: flex-end !important;
    align-items: center !important;
}
html[data-theme="light"] .knowledge-hub-footer {
    border-top-color: rgba(15, 23, 42, 0.08) !important;
}
.knowledge-btn-cta {
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    padding: 10px 22px !important;
    border-radius: 10px !important;
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.92rem !important;
    font-weight: 700 !important;
    text-decoration: none !important;
    background: #E06341 !important;
    color: #FFFFFF !important;
    border: 1px solid #E06341 !important;
    box-shadow: 0 4px 14px rgba(224, 99, 65, 0.35) !important;
    transition: all 0.22s ease !important;
    cursor: pointer !important;
}
.knowledge-btn-cta:hover {
    background: #EA580C !important;
    border-color: #EA580C !important;
    color: #FFFFFF !important;
    transform: translateX(3px) !important;
    box-shadow: 0 6px 20px rgba(224, 99, 65, 0.5) !important;
}
@media (max-width: 860px) {
    .knowledge-hub-grid {
        grid-template-columns: 1fr !important;
        gap: 24px !important;
    }
    .knowledge-hub-thumb {
        height: 200px !important;
    }
    .knowledge-hub-body {
        padding: 24px 20px 20px 20px !important;
    }
}

/* Research Cards Equal Height & Responsive Mobile 1-Column */
.research-areas-grid {
    display: grid !important;
    grid-template-columns: repeat(3, 1fr) !important;
    gap: 24px !important;
    align-items: stretch !important;
}
.research-card {
    display: flex !important;
    flex-direction: column !important;
    justify-content: space-between !important;
    height: 100% !important;
    padding: 26px 22px !important;
    box-sizing: border-box !important;
}
.research-card .research-card-title {
    font-size: 1.18rem !important;
    min-height: 2.6rem !important;
    display: flex !important;
    align-items: center !important;
    margin-bottom: 10px !important;
}
.research-card .research-card-desc {
    font-size: 0.86rem !important;
    line-height: 1.55 !important;
    min-height: 4.2rem !important;
    margin-bottom: 16px !important;
}
.research-card-footer {
    margin-top: auto !important;
    padding-top: 14px !important;
    border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
}
html[data-theme="light"] .research-card-footer {
    border-top-color: rgba(15, 23, 42, 0.08) !important;
}
@media (max-width: 991px) {
    .research-areas-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 20px !important;
    }
}
@media (max-width: 768px) {
    .research-areas-grid {
        grid-template-columns: 1fr !important;
        gap: 20px !important;
    }
    .research-card {
        padding: 24px 20px !important;
        height: auto !important;
    }
    .research-card .research-card-title {
        min-height: auto !important;
        font-size: 1.25rem !important;
        line-height: 1.35 !important;
    }
    .research-card .research-card-desc {
        min-height: auto !important;
        font-size: 0.92rem !important;
        line-height: 1.6 !important;
    }
    .research-card-footer {
        display: flex !important;
        flex-direction: row !important;
        justify-content: space-between !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        gap: 12px !important;
    }
    .research-status-pill {
        white-space: nowrap !important;
    }
}

/* Workflow Cards Equal Height & Responsive Mobile 1-Column */
.workflow-steps-grid {
    display: grid !important;
    grid-template-columns: repeat(4, 1fr) !important;
    gap: 20px !important;
    align-items: stretch !important;
}
.workflow-card {
    display: flex !important;
    flex-direction: column !important;
    height: 100% !important;
    justify-content: space-between !important;
    padding: 24px 20px !important;
    box-sizing: border-box !important;
}
.workflow-card h4 {
    font-size: 1.08rem !important;
    min-height: 2.6rem !important;
    display: flex !important;
    align-items: center !important;
    margin-bottom: 8px !important;
}
.workflow-card p {
    flex-grow: 1 !important;
    font-size: 0.86rem !important;
    line-height: 1.6 !important;
    margin-bottom: 0 !important;
}
@media (max-width: 1080px) {
    .workflow-steps-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 20px !important;
    }
}
@media (max-width: 768px) {
    .workflow-steps-grid {
        grid-template-columns: 1fr !important;
        gap: 18px !important;
    }
    .workflow-card {
        padding: 24px 20px !important;
        height: auto !important;
    }
    .workflow-card h4 {
        min-height: auto !important;
        font-size: 1.2rem !important;
        line-height: 1.35 !important;
    }
    .workflow-card p {
        font-size: 0.94rem !important;
        line-height: 1.65 !important;
    }
}

/* Mini Timeline Card Equal Height */
.mini-tl-card {
    display: flex !important;
    flex-direction: column !important;
    height: 100% !important;
    min-height: 210px !important;
    box-sizing: border-box !important;
}
.mini-tl-item-desc {
    flex-grow: 1 !important;
}

/* Featured Activities Cards Equal Height & Pinned Actions */
.activities-grid {
    display: grid !important;
    grid-template-columns: repeat(4, 1fr) !important;
    gap: 20px !important;
    align-items: stretch !important;
}
.activities-grid .activity-card {
    display: flex !important;
    flex-direction: column !important;
    height: 100% !important;
    box-sizing: border-box !important;
}
.activity-content {
    display: flex !important;
    flex-direction: column !important;
    flex-grow: 1 !important;
    padding: 20px !important;
}
.activity-content h4 {
    font-size: 1.05rem !important;
    line-height: 1.38 !important;
    min-height: 2.9rem !important;
    display: -webkit-box !important;
    -webkit-line-clamp: 2 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
    margin-bottom: 8px !important;
}
.activity-content p {
    font-size: 0.84rem !important;
    line-height: 1.55 !important;
    min-height: 4.2rem !important;
    display: -webkit-box !important;
    -webkit-line-clamp: 3 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
    margin-bottom: 14px !important;
}
.activity-click-hint {
    margin-top: auto !important;
}
@media (max-width: 991px) {
    .activities-grid {
        grid-template-columns: repeat(2, 1fr) !important;
    }
}
@media (max-width: 640px) {
    .activities-grid {
        grid-template-columns: 1fr !important;
    }
}

/* Consortium Blog & News Cards Equal Height & Responsive Mobile 1-Column */
.expanded-posts-grid {
    display: grid !important;
    grid-template-columns: repeat(3, 1fr) !important;
    gap: 24px !important;
    align-items: stretch !important;
}
.acad-blog-card {
    display: flex !important;
    flex-direction: column !important;
    height: 100% !important;
    box-sizing: border-box !important;
}
.blog-card-body {
    display: flex !important;
    flex-direction: column !important;
    flex-grow: 1 !important;
    padding: 20px !important;
}
.blog-card-title {
    font-size: 1.05rem !important;
    line-height: 1.4 !important;
    min-height: 2.9rem !important;
    display: -webkit-box !important;
    -webkit-line-clamp: 2 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
    margin-bottom: 10px !important;
}
.blog-card-excerpt {
    font-size: 0.86rem !important;
    line-height: 1.6 !important;
    min-height: 4.2rem !important;
    display: -webkit-box !important;
    -webkit-line-clamp: 3 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
    margin-bottom: 16px !important;
}
.blog-card-action {
    margin-top: auto !important;
    padding-top: 12px !important;
}
@media (max-width: 991px) {
    .expanded-posts-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 20px !important;
    }
}
@media (max-width: 768px) {
    .expanded-posts-grid {
        grid-template-columns: 1fr !important;
        gap: 24px !important;
    }
    .expanded-posts-grid .acad-blog-card {
        width: 100% !important;
        height: auto !important;
    }
    .expanded-posts-grid .blog-card-thumb {
        height: 220px !important;
    }
    .expanded-posts-grid .blog-card-thumb img {
        height: 100% !important;
        width: 100% !important;
        object-fit: cover !important;
    }
    .expanded-posts-grid .blog-card-title {
        min-height: auto !important;
        font-size: 1.2rem !important;
        line-height: 1.45 !important;
        -webkit-line-clamp: 3 !important;
    }
    .expanded-posts-grid .blog-card-excerpt {
        min-height: auto !important;
        font-size: 0.92rem !important;
        line-height: 1.6 !important;
        -webkit-line-clamp: 3 !important;
    }
    .expanded-posts-grid .blog-card-meta {
        display: flex !important;
        flex-wrap: wrap !important;
        gap: 14px !important;
        font-size: 0.84rem !important;
    }
    .expanded-posts-grid .blog-read-btn {
        width: 100% !important;
        justify-content: space-between !important;
        font-size: 0.92rem !important;
    }
}

/* ==========================================================================
   Expert Team Powering Goals & Ambitions (Interactive 8-Member Grid)
   ========================================================================== */
.acad-expert-team-container {
    margin-top: 0 !important;
    padding-top: 0 !important;
    width: 100% !important;
}
.acad-team-header {
    margin-bottom: 36px !important;
    text-align: center !important;
}
.acad-team-title {
    font-family: var(--font-heading, 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif) !important;
    font-size: 2.1rem !important;
    font-weight: 800 !important;
    color: #0f172a !important;
    letter-spacing: -0.02em !important;
    margin: 0 !important;
    line-height: 1.25 !important;
}
[data-theme="dark"] .acad-team-title,
body.dark-mode .acad-team-title {
    color: #f8fafc !important;
}

/* 4-Column Centered Flex Grid */
.acad-team-grid {
    display: flex !important;
    flex-wrap: wrap !important;
    justify-content: center !important;
    gap: 20px !important;
    width: 100% !important;
    margin: 0 auto !important;
}

/* Card Styling: 4 per row, Pure White, Rounded, Soft Shadow */
.acad-team-card {
    background: #ffffff !important;
    border-radius: 20px !important;
    border: 1px solid rgba(0, 0, 0, 0.07) !important;
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04) !important;
    padding: 14px 14px 18px !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    text-align: center !important;
    flex: 0 1 calc(25% - 16px) !important;
    max-width: 285px !important;
    min-width: 220px !important;
    box-sizing: border-box !important;
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.3s ease !important;
    position: relative !important;
}
.acad-team-card:hover {
    transform: translateY(-6px) !important;
    box-shadow: 0 12px 28px rgba(0, 0, 0, 0.08) !important;
    border-color: rgba(184, 80, 53, 0.35) !important;
}

/* Photo Wrapper */
.acad-team-photo-wrap {
    width: 100% !important;
    height: 235px !important;
    border-radius: 14px !important;
    overflow: hidden !important;
    background: #f1f5f9 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    position: relative !important;
}
.acad-team-photo-wrap img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    object-position: top center !important;
    display: block !important;
    transition: transform 0.4s ease !important;
}
.acad-team-card:hover .acad-team-photo-wrap img {
    transform: scale(1.03) !important;
}

/* Info: Name & Role */
.acad-team-info {
    width: 100% !important;
    padding-top: 12px !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: flex-start !important;
    flex: 1 !important;
}
.acad-team-name {
    font-family: var(--font-heading, 'Plus Jakarta Sans', sans-serif) !important;
    font-size: 1.02rem !important;
    font-weight: 700 !important;
    color: #0f172a !important;
    margin: 0 0 5px 0 !important;
    line-height: 1.3 !important;
    min-height: 2.6rem !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    text-align: center !important;
}
.acad-team-role {
    font-size: 0.84rem !important;
    font-weight: 600 !important;
    color: #b85035 !important;
    margin: 0 !important;
    line-height: 1.3 !important;
    min-height: 2.2rem !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    text-align: center !important;
}

/* Extra cards (4-8) initially hidden */
.acad-team-card.acad-team-extra {
    display: none !important;
}

/* When expanded: show extra cards with smooth fade */
.acad-team-grid.is-expanded .acad-team-card.acad-team-extra {
    display: flex !important;
    animation: acadTeamFadeIn 0.4s ease forwards !important;
}

@keyframes acadTeamFadeIn {
    from {
        opacity: 0;
        transform: translateY(16px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Load More Button */
.acad-team-action {
    margin-top: 36px !important;
    text-align: center !important;
    width: 100% !important;
}
.acad-team-btn {
    background: #b85035 !important;
    color: #ffffff !important;
    border: none !important;
    border-radius: 9999px !important;
    padding: 12px 38px !important;
    font-size: 0.95rem !important;
    font-weight: 600 !important;
    cursor: pointer !important;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
    box-shadow: 0 4px 14px rgba(184, 80, 53, 0.3) !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    outline: none !important;
    text-decoration: none !important;
}
.acad-team-btn:hover {
    background: #a04028 !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 20px rgba(184, 80, 53, 0.4) !important;
    color: #ffffff !important;
}
.acad-team-btn:active {
    transform: translateY(0) !important;
}

/* Dark Mode Overrides */
[data-theme="dark"] .acad-team-card,
body.dark-mode .acad-team-card {
    background: #1e293b !important;
    border-color: rgba(255, 255, 255, 0.08) !important;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25) !important;
}
[data-theme="dark"] .acad-team-name,
body.dark-mode .acad-team-name {
    color: #f8fafc !important;
}
[data-theme="dark"] .acad-team-role,
body.dark-mode .acad-team-role {
    color: #f97316 !important;
}
[data-theme="dark"] .acad-team-photo-wrap,
body.dark-mode .acad-team-photo-wrap {
    background: #0f172a !important;
}

/* Responsive Breakpoints */
@media (max-width: 1100px) {
    .acad-team-card {
        flex: 0 1 calc(50% - 16px) !important;
        max-width: 320px !important;
    }
}
@media (max-width: 576px) {
    .acad-team-card {
        flex: 0 1 100% !important;
        max-width: 340px !important;
    }
    .acad-team-title {
        font-size: 1.6rem !important;
    }
}

/* Join & Onboarding Profile Cards Equal Height */
.join-profiles-grid {
    display: grid !important;
    grid-template-columns: repeat(3, 1fr) !important;
    gap: 16px !important;
    align-items: stretch !important;
}
.join-profile-card {
    display: flex !important;
    flex-direction: column !important;
    justify-content: space-between !important;
    height: 100% !important;
    box-sizing: border-box !important;
}
.join-profile-title {
    min-height: 2.6rem !important;
    display: flex !important;
    align-items: center !important;
}
.join-profile-desc {
    min-height: 4.2rem !important;
    margin-bottom: 16px !important;
}
.join-profile-action {
    margin-top: auto !important;
}



/* ==========================================================================
   ACAD-CSIRT Blog, Activities Gallery & Interactive Story Modal Styles
   ========================================================================== */
.acad-activities-gallery-section {
    position: relative;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}

.activities-grid .activity-card {
    cursor: pointer;
    transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.28s ease, border-color 0.28s ease !important;
    position: relative;
}

.activities-grid .activity-card:hover {
    transform: translateY(-5px) !important;
    border-color: rgba(224, 99, 65, 0.45) !important;
}

.activity-click-hint {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 0.84rem;
    font-weight: 700;
    color: #E06341;
    margin-top: 12px;
    letter-spacing: 0.01em;
}

.activity-click-hint i {
    transition: transform 0.2s ease;
}

.activities-grid .activity-card:hover .activity-click-hint i {
    transform: translateX(3px);
}

/* Discover More Button Row */
.blog-discover-action-row {
    margin-top: 42px;
    text-align: center;
}

.btn-discover-more-blog {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    background: #000000;
    color: #FFFFFF;
    border: 1px solid rgba(255, 255, 255, 0.24);
    border-radius: 9999px;
    padding: 13px 32px;
    font-family: 'Outfit', sans-serif;
    font-size: 0.98rem;
    font-weight: 700;
    cursor: pointer;
    box-shadow: none;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

.btn-discover-more-blog:hover {
    background: #111827;
    border-color: #E06341;
    color: #FFFFFF;
    transform: translateY(-2px);
}

.btn-discover-more-blog .btn-chevron-icon {
    font-size: 0.85rem;
    transition: transform 0.3s ease;
}

.btn-discover-more-blog.expanded .btn-chevron-icon {
    transform: rotate(180deg);
}

.discover-blog-subhint {
    display: block;
    margin-top: 10px;
    font-size: 0.84rem;
    color: #94A3B8;
}

/* Expandable Blog Feed Container */
.acad-blog-expand-section {
    margin-top: 50px;
    padding-top: 45px;
    border-top: 1px dashed rgba(255, 255, 255, 0.12);
    animation: acadFadeSlideDown 0.35s ease-out;
}

@keyframes acadFadeSlideDown {
    from { opacity: 0; transform: translateY(-12px); }
    to { opacity: 1; transform: translateY(0); }
}

.expand-header-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 32px;
}

.expand-header-left {
    max-width: 620px;
}

.expand-heading {
    font-family: 'Outfit', sans-serif;
    font-size: 1.8rem;
    font-weight: 800;
    color: #FFFFFF;
    margin: 10px 0 6px;
    letter-spacing: -0.01em;
}

.expand-desc {
    font-size: 0.92rem;
    color: #94A3B8;
    line-height: 1.6;
    margin: 0;
}

/* ==========================================================================
   Upcoming Event Announcement Card (Referenced, Above Category Filters)
   ========================================================================== */
.event-announcement-wrapper {
    margin: 0 0 24px 0;
    width: 100%;
}

.event-announcement-card {
    display: flex;
    align-items: center;
    gap: 20px;
    background: linear-gradient(135deg, rgba(17, 24, 39, 0.95) 0%, rgba(15, 23, 42, 0.98) 100%);
    border: 1px solid rgba(224, 99, 65, 0.35);
    border-radius: 16px;
    padding: 16px 22px;
    text-decoration: none !important;
    position: relative;
    overflow: hidden;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4),
                0 0 0 1px rgba(255, 255, 255, 0.04);
}

.event-announcement-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, #E06341 0%, #B85035 50%, transparent 100%);
    opacity: 0.8;
}

.event-announcement-card:hover {
    transform: translateY(-2px);
    border-color: rgba(224, 99, 65, 0.7);
    box-shadow: 0 12px 32px rgba(224, 99, 65, 0.20),
                0 0 20px rgba(224, 99, 65, 0.15);
}

/* Date Badge Block (Left) */
.announcement-date-badge {
    flex-shrink: 0;
    width: 58px;
    height: 58px;
    background: linear-gradient(135deg, #E06341 0%, #B85035 100%);
    border-radius: 12px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #FFFFFF;
    box-shadow: 0 4px 14px rgba(224, 99, 65, 0.35);
    transition: transform 0.25s ease;
}

.event-announcement-card:hover .announcement-date-badge {
    transform: scale(1.05);
}

.date-badge-day {
    font-family: 'Outfit', sans-serif;
    font-size: 1.45rem;
    font-weight: 800;
    line-height: 1;
    letter-spacing: -0.02em;
}

.date-badge-month {
    font-family: 'Outfit', sans-serif;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    opacity: 0.92;
    margin-top: 2px;
}

/* Content (Title & Date Only) */
.announcement-content {
    flex: 1 1 auto;
    min-width: 0;
}

.announcement-kicker {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-family: 'Outfit', sans-serif;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: #FFA385;
    margin-bottom: 4px;
}

.announcement-kicker i {
    font-size: 0.75rem;
}

.announcement-title {
    font-family: 'Outfit', sans-serif;
    font-size: 1.15rem;
    font-weight: 700;
    color: #F8FAFC;
    margin: 0 0 6px 0;
    line-height: 1.35;
    letter-spacing: -0.01em;
    transition: color 0.2s ease;
}

.event-announcement-card:hover .announcement-title {
    color: #FFA385;
}

.announcement-meta-date {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-family: 'JetBrains Mono', 'Segoe UI', monospace;
    font-size: 0.82rem;
    color: #94A3B8;
    font-weight: 500;
}

.announcement-meta-date i {
    color: #E06341;
    font-size: 0.85rem;
}

/* Announcement Poster Preview Thumbnail */
.announcement-poster-preview {
    position: relative;
    width: 60px;
    height: 60px;
    border-radius: 12px;
    overflow: hidden;
    flex-shrink: 0;
    cursor: pointer;
    border: 1px solid rgba(224, 99, 65, 0.4);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    background: #060911;
    transition: transform 0.25s ease, border-color 0.25s ease;
}

.announcement-poster-preview:hover {
    transform: scale(1.08);
    border-color: #E06341;
}

.announcement-poster-thumb-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.announcement-poster-zoom-pill {
    position: absolute;
    bottom: 2px;
    left: 2px;
    right: 2px;
    background: rgba(15, 23, 42, 0.88);
    color: #FFA385;
    font-size: 0.62rem;
    font-weight: 700;
    text-align: center;
    padding: 2px 0;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 3px;
    line-height: 1;
}

/* Action CTA (Right) */
.announcement-action {
    flex-shrink: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.announcement-flyer-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(224, 99, 65, 0.15);
    border: 1px solid rgba(224, 99, 65, 0.4);
    color: #FFA385;
    font-family: 'Outfit', sans-serif;
    font-size: 0.82rem;
    font-weight: 700;
    padding: 8px 14px;
    border-radius: 9999px;
    cursor: pointer;
    transition: all 0.25s ease;
    text-decoration: none;
}

.announcement-flyer-btn:hover {
    background: #E06341;
    color: #FFFFFF !important;
    border-color: #E06341;
}

html[data-theme="light"] .announcement-flyer-btn {
    background: rgba(184, 80, 53, 0.08);
    border-color: rgba(184, 80, 53, 0.35);
    color: #B85035;
}

html[data-theme="light"] .announcement-flyer-btn:hover {
    background: #B85035;
    color: #FFFFFF !important;
}

.announcement-cta-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #FFFFFF;
    color: #0F172A;
    font-family: 'Outfit', sans-serif;
    font-size: 0.85rem;
    font-weight: 700;
    padding: 9px 18px;
    border-radius: 9999px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    transition: all 0.25s ease;
}

.announcement-cta-btn i {
    font-size: 0.75rem;
    transition: transform 0.25s ease;
}

.event-announcement-card:hover .announcement-cta-btn {
    background: #E06341 !important;
    color: #FFFFFF !important;
    box-shadow: 0 6px 18px rgba(224, 99, 65, 0.4) !important;
}

.event-announcement-card:hover .announcement-cta-btn *,
.announcement-cta-btn:hover,
.announcement-cta-btn:hover * {
    color: #FFFFFF !important;
}

.event-announcement-card:hover .announcement-cta-btn i {
    transform: translate(2px, -2px);
    color: #FFFFFF !important;
}

@media (max-width: 768px) {
    .event-announcement-card {
        flex-wrap: wrap;
        padding: 14px 16px;
        gap: 14px;
    }
    
    .announcement-title {
        font-size: 1rem;
    }
    
    .announcement-action {
        width: 100%;
    }
    
    .announcement-cta-btn {
        width: 100%;
        justify-content: center;
        padding: 8px 14px;
    }
}

/* Filter Pills */
.blog-filter-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 28px;
}

.blog-filter-pill {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.12);
    color: #CBD5E1;
    font-family: 'Outfit', sans-serif;
    font-size: 0.82rem;
    font-weight: 600;
    padding: 6px 14px;
    border-radius: 9999px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.blog-filter-pill:hover {
    color: #FFFFFF !important;
    background: rgba(255, 255, 255, 0.10) !important;
}

.blog-filter-pill.active {
    background: #E06341 !important;
    border-color: #E06341 !important;
    color: #FFFFFF !important;
}

.blog-filter-pill.active:hover {
    color: #FFFFFF !important;
}

/* Posts Grid */
.expanded-posts-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}

@media (max-width: 1024px) {
    .expanded-posts-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .expanded-posts-grid {
        grid-template-columns: 1fr;
    }
}

/* Card item */
.acad-blog-card {
    background: #0D131F;
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 16px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    cursor: pointer;
    box-shadow: none;
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.25s ease;
}

.acad-blog-card:hover {
    transform: translateY(-4px);
    border-color: rgba(224, 99, 65, 0.45);
}

.acad-blog-card.is-hidden {
    display: none !important;
}

.blog-card-thumb {
    position: relative;
    width: 100%;
    height: 195px;
    overflow: hidden;
    background: #121A2B;
}

.blog-card-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.35s ease;
}

.acad-blog-card:hover .blog-card-thumb img {
    transform: scale(1.04);
}

.blog-card-cat-pill {
    position: absolute;
    top: 12px;
    left: 12px;
    background: rgba(8, 12, 20, 0.95);
    border: 1px solid rgba(255, 255, 255, 0.16);
    color: #F8FAFC;
    font-family: 'Outfit', sans-serif;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 4px 10px;
    border-radius: 9999px;
}

.blog-card-body {
    padding: 20px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

.blog-card-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.78rem;
    color: #94A3B8;
    margin-bottom: 10px;
}

.blog-card-title {
    font-family: 'Outfit', sans-serif;
    font-size: 1.05rem;
    font-weight: 700;
    color: #FFFFFF;
    line-height: 1.4;
    margin: 0 0 10px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.blog-card-excerpt {
    font-size: 0.86rem;
    color: #94A3B8;
    line-height: 1.6;
    margin: 0 0 16px;
    flex-grow: 1;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.blog-card-action {
    border-top: 1px solid rgba(255, 255, 255, 0.06);
    padding-top: 12px;
}

.blog-read-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-family: 'Outfit', sans-serif;
    font-size: 0.82rem;
    font-weight: 700;
    color: #E06341;
    transition: gap 0.2s ease;
}

.acad-blog-card:hover .blog-read-btn {
    gap: 10px;
}

/* ==========================================================================
   Full Article Story Reading Modal Overlay
   ========================================================================== */
.acad-story-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 999999999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 24px;
}

.acad-story-modal-overlay.open {
    display: flex;
}

.story-modal-backdrop {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.82);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
}

.story-modal-container {
    position: relative;
    width: 100%;
    max-width: 820px;
    max-height: 88vh;
    background: #080C14;
    border: 1px solid rgba(255, 255, 255, 0.16);
    border-radius: 20px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    animation: acadModalPopIn 0.26s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes acadModalPopIn {
    from { opacity: 0; transform: scale(0.96) translateY(8px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
}

.story-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 24px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    background: rgba(13, 19, 31, 0.95);
    flex-shrink: 0;
}

.story-meta-row {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.story-cat-badge {
    background: rgba(224, 99, 65, 0.18);
    color: #E06341;
    border: 1px solid rgba(224, 99, 65, 0.35);
    font-family: 'Outfit', sans-serif;
    font-size: 0.76rem;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 9999px;
    text-transform: uppercase;
}

.story-date-badge {
    font-size: 0.82rem;
    color: #94A3B8;
}

.story-modal-close {
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.14);
    color: #CBD5E1;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
}

.story-modal-close:hover {
    background: rgba(224, 99, 65, 0.2);
    color: #FFFFFF;
    transform: rotate(90deg);
}

.story-modal-content {
    padding: 24px 30px 30px;
    overflow-y: auto;
    flex-grow: 1;
    color: #CBD5E1;
    line-height: 1.8;
}

.story-modal-content::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}
.story-modal-content::-webkit-scrollbar-track {
    background: rgba(0, 0, 0, 0.05);
}
.story-modal-content::-webkit-scrollbar-thumb {
    background-color: var(--dark-color, #0D1117);
    background-image: -webkit-linear-gradient(45deg, var(--theme-color, #B85035) 25%, transparent 20%, transparent 50%, var(--theme-color, #B85035) 50%, var(--theme-color, #B85035) 75%, transparent 75%, transparent);
    background-image: linear-gradient(45deg, var(--theme-color, #B85035) 25%, transparent 20%, transparent 50%, var(--theme-color, #B85035) 50%, var(--theme-color, #B85035) 75%, transparent 75%, transparent);
    border-radius: 3px;
}
.story-modal-content::-webkit-scrollbar-thumb:hover {
    background-000;
}

.story-modal-title {
    font-family: 'Outfit', sans-serif;
    font-size: 1.85rem;
    font-weight: 800;
    color: #FFFFFF;
    line-height: 1.25;
    margin: 0 0 12px;
    letter-spacing: -0.01em;
}

.story-source-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 0.84rem;
    color: #94A3B8;
    margin-bottom: 20px;
    padding-bottom: 14px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    width: 100%;
}

.story-modal-featured-wrap {
    margin-bottom: 24px;
    border-radius: 12px;
    overflow: hidden;
    max-height: 360px;
    background: #121A2B;
}

.story-modal-featured-img {
    width: 100%;
    height: 100%;
    max-height: 360px;
    object-fit: cover;
    display: block;
}

.story-modal-body {
    font-size: 0.98rem;
    color: #E2E8F0;
    line-height: 1.85;
}

.story-modal-body p {
    margin-bottom: 18px;
}

.story-modal-body h2,
.story-modal-body h3,
.story-modal-body h4 {
    font-family: 'Outfit', sans-serif;
    color: #FFFFFF;
    font-weight: 700;
    margin: 28px 0 14px;
}

.story-modal-body ul,
.story-modal-body ol {
    margin: 0 0 20px 24px;
    padding: 0;
}

.story-modal-body li {
    margin-bottom: 8px;
}

.story-modal-body table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
    font-size: 0.88rem;
}

.story-modal-body th,
.story-modal-body td {
    padding: 10px 12px;
    border: 1px solid rgba(255, 255, 255, 0.14);
}

.story-modal-body th {
    background: rgba(255, 255, 255, 0.08);
    color: #FFFFFF;
    font-weight: 700;
}

.story-modal-body img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 16px 0;
}

.story-modal-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 24px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    background: rgba(13, 19, 31, 0.95);
    flex-shrink: 0;
}

.story-external-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-family: 'Outfit', sans-serif;
    font-size: 0.86rem;
    font-weight: 600;
    color: #E06341;
    text-decoration: none;
    transition: color 0.2s ease;
}

.story-external-link:hover {
    color: #FFFFFF;
    text-decoration: underline;
}

.btn-story-close-action {
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.16);
    color: #FFFFFF;
    font-family: 'Outfit', sans-serif;
    font-size: 0.86rem;
    font-weight: 700;
    padding: 8px 18px;
    border-radius: 9999px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-story-close-action:hover {
    background: #E06341;
    border-color: #E06341;
}

/* ==========================================================================
   Light Mode Overrides for Activities, Expandable Blog & Story Modal
   ========================================================================== */
html[data-theme="light"] .acad-activities-gallery-section {
    border-bottom-color: rgba(15, 23, 42, 0.08) !important;
}

html[data-theme="light"] .acad-blog-expand-section {
    border-top-color: rgba(15, 23, 42, 0.12) !important;
}

html[data-theme="light"] .btn-discover-more-blog {
    background: #0F172A !important;
    color: #FFFFFF !important;
    border-color: rgba(15, 23, 42, 0.2) !important;
}

html[data-theme="light"] .btn-discover-more-blog:hover {
    background: #E06341 !important;
    border-color: #E06341 !important;
    color: #FFFFFF !important;
}

html[data-theme="light"] .discover-blog-subhint {
    color: #64748B !important;
}

html[data-theme="light"] .expand-heading {
    color: #0F172A !important;
}

html[data-theme="light"] .expand-desc {
    color: #64748B !important;
}

/* Light Mode Event Announcement Card */
html[data-theme="light"] .event-announcement-card {
    background: linear-gradient(135deg, #FFF7ED 0%, #FFFFFF 100%) !important;
    border-color: #FED7AA !important;
    box-shadow: 0 6px 20px rgba(224, 99, 65, 0.08), 0 0 0 1px rgba(224, 99, 65, 0.05) !important;
}

html[data-theme="light"] .event-announcement-card:hover {
    border-color: #E06341 !important;
    box-shadow: 0 10px 28px rgba(224, 99, 65, 0.16) !important;
}

html[data-theme="light"] .announcement-kicker {
    color: #C2410C !important;
}

html[data-theme="light"] .announcement-title {
    color: #0F172A !important;
}

html[data-theme="light"] .event-announcement-card:hover .announcement-title {
    color: #C2410C !important;
}

html[data-theme="light"] .announcement-meta-date {
    color: #64748B !important;
}

html[data-theme="light"] .announcement-cta-btn {
    background: #0F172A !important;
    color: #FFFFFF !important;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15) !important;
}

html[data-theme="light"] .event-announcement-card:hover .announcement-cta-btn {
    background: #B85035 !important;
    color: #FFFFFF !important;
    box-shadow: 0 6px 18px rgba(184, 80, 53, 0.35) !important;
}

html[data-theme="light"] .event-announcement-card:hover .announcement-cta-btn *,
html[data-theme="light"] .announcement-cta-btn:hover,
html[data-theme="light"] .announcement-cta-btn:hover * {
    color: #FFFFFF !important;
}

html[data-theme="light"] .blog-filter-pill {
    background: #FFFFFF !important;
    border-color: rgba(15, 23, 42, 0.14) !important;
    color: #475569 !important;
}

html[data-theme="light"] .blog-filter-pill:hover {
    color: #0F172A !important;
    background: #F1F5F9 !important;
}

html[data-theme="light"] .blog-filter-pill.active {
    background: #0F172A !important;
    border-color: #0F172A !important;
    color: #FFFFFF !important;
}

html[data-theme="light"] .blog-filter-pill.active:hover {
    color: #FFFFFF !important;
}

html[data-theme="light"] .acad-blog-card {
    background: #FFFFFF !important;
    border-color: rgba(15, 23, 42, 0.1) !important;
}

html[data-theme="light"] .acad-blog-card:hover {
    border-color: #E06341 !important;
}

html[data-theme="light"] .blog-card-thumb {
    background: #F1F5F9 !important;
}

html[data-theme="light"] .blog-card-meta {
    color: #64748B !important;
}

html[data-theme="light"] .blog-card-title {
    color: #0F172A !important;
}

html[data-theme="light"] .blog-card-excerpt {
    color: #64748B !important;
}

html[data-theme="light"] .blog-card-action {
    border-top-color: rgba(15, 23, 42, 0.08) !important;
}

/* Modal Light Mode */
html[data-theme="light"] .story-modal-container {
    background: #FFFFFF !important;
    border-color: rgba(15, 23, 42, 0.15) !important;
}

html[data-theme="light"] .story-modal-header {
    background: #F8FAFC !important;
    border-bottom-color: rgba(15, 23, 42, 0.1) !important;
}

html[data-theme="light"] .story-modal-close {
    background: rgba(15, 23, 42, 0.06) !important;
    border-color: rgba(15, 23, 42, 0.12) !important;
    color: #0F172A !important;
}

html[data-theme="light"] .story-modal-title {
    color: #0F172A !important;
}

html[data-theme="light"] .story-source-badge {
    color: #64748B !important;
    border-bottom-color: rgba(15, 23, 42, 0.08) !important;
}

html[data-theme="light"] .story-modal-content {
    color: #334155 !important;
}

html[data-theme="light"] .story-modal-body {
    color: #1E293B !important;
}

html[data-theme="light"] .story-modal-body h2,
html[data-theme="light"] .story-modal-body h3,
html[data-theme="light"] .story-modal-body h4 {
    color: #0F172A !important;
}

html[data-theme="light"] .story-modal-body th,
html[data-theme="light"] .story-modal-body td {
    border-color: rgba(15, 23, 42, 0.12) !important;
}

html[data-theme="light"] .story-modal-body th {
    background: #F1F5F9 !important;
    color: #0F172A !important;
}

html[data-theme="light"] .story-modal-footer {
    background: #F8FAFC !important;
    border-top-color: rgba(15, 23, 42, 0.1) !important;
}

html[data-theme="light"] .btn-story-close-action {
    background: #0F172A !important;
    border-color: #0F172A !important;
    color: #FFFFFF !important;
}

html[data-theme="light"] .btn-story-close-action:hover {
    background: #E06341 !important;
    border-color: #E06341 !important;
}



/* ==========================================================================
   Mini Timeline Horizontal Path Styles (About Us Teaser)
   ========================================================================== */
.acad-mini-timeline-container {
    margin: 28px 0 0 0 !important;
    position: relative;
    width: 100%;
}

.mini-tl-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 14px;
    gap: 12px;
}

.mini-tl-title-group {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.mini-tl-badge {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    padding: 5px 12px;
    border-radius: 999px;
    background: rgba(224, 99, 65, 0.12);
    color: #FFA385;
    border: 1px solid rgba(224, 99, 65, 0.3);
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.mini-tl-hint {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.78rem;
    color: #94A3B8;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: opacity 0.3s ease;
}

.mini-tl-nav-controls {
    display: flex;
    align-items: center;
    gap: 8px;
}

.mini-tl-nav-btn {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.14);
    color: #FFFFFF;
    cursor: pointer;
    font-size: 0.8rem;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

.mini-tl-nav-btn:hover:not(:disabled) {
    background: #E06341;
    border-color: #E06341;
    color: #FFFFFF;
    transform: scale(1.08);
}

.mini-tl-nav-btn:disabled {
    opacity: 0.3;
    cursor: not-allowed;
}

/* Scroll Wrapper with Drag capability */
.mini-tl-scroll-wrapper {
    position: relative;
    overflow-x: auto;
    overflow-y: hidden;
    scroll-behavior: smooth;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
    cursor: grab;
    padding: 24px 6px 14px 6px;
}

.mini-tl-scroll-wrapper::-webkit-scrollbar {
    display: none;
}

.mini-tl-scroll-wrapper.is-dragging {
    cursor: grabbing;
    user-select: none;
    scroll-behavior: auto;
}

/* Animated Flowing Laser Beam Line */
.mini-tl-beam-line {
    position: absolute;
    top: 34px;
    left: 0;
    width: 3500px;
    height: 2px;
    z-index: 1;
    pointer-events: none;
    background: linear-gradient(90deg, rgba(224, 99, 65, 0.15) 0%, rgba(224, 99, 65, 0.9) 25%, #FFA385 50%, rgba(224, 99, 65, 0.9) 75%, rgba(224, 99, 65, 0.15) 100%);
    background-size: 200% 100%;
    animation: miniTlBeamFlow 6s linear infinite;
}

@keyframes miniTlBeamFlow {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}

/* Cards Horizontal Flex Track */
.mini-tl-cards-track {
    display: flex;
    gap: 18px;
    width: max-content;
    position: relative;
    z-index: 2;
}

/* Single Item & Node */
.mini-tl-card-item {
    width: 330px;
    flex-shrink: 0;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    position: relative;
}

.mini-tl-node-wrap {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-left: 22px;
    margin-bottom: 8px;
    z-index: 3;
    position: relative;
}

.mini-tl-node {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #080C14;
    border: 3px solid #E06341;
    box-shadow: 0 0 12px rgba(224, 99, 65, 0.7);
    position: relative;
    transition: all 0.3s ease;
}

.mini-tl-node::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #FFA385;
    animation: miniTlPulse 2s infinite ease-in-out;
}

@keyframes miniTlPulse {
    0%, 100% {
        transform: translate(-50%, -50%) scale(1);
        opacity: 0.85;
    }
    50% {
        transform: translate(-50%, -50%) scale(1.5);
        opacity: 1;
        box-shadow: 0 0 8px rgba(255, 163, 133, 0.9);
    }
}

.mini-tl-stalk {
    width: 2px;
    height: 10px;
    background: rgba(224, 99, 65, 0.4);
}

/* Card Body (Matching Gambar 2, box-shadow: none !important) */
.mini-tl-card {
    background: rgba(17, 23, 38, 0.92);
    border: 1px solid rgba(255, 255, 255, 0.09);
    border-radius: 16px;
    padding: 18px 20px;
    width: 100%;
    box-shadow: none !important;
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.25s ease;
    box-sizing: border-box;
}

.mini-tl-card:hover {
    transform: translateY(-4px);
    border-color: rgba(224, 99, 65, 0.45);
}

.mini-tl-card .acad-item-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 10px;
    gap: 8px;
}

.mini-tl-card .acad-date-tag {
    font-family: 'JetBrains Mono', monospace !important;
    font-size: 0.78rem !important;
    font-weight: 700 !important;
    color: #FFA385 !important;
    background: rgba(255, 255, 255, 0.05) !important;
    padding: 3px 8px !important;
    border-radius: 6px !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
}

.mini-tl-card .acad-citation-badge {
    font-family: 'JetBrains Mono', monospace !important;
    font-size: 0.72rem !important;
    font-weight: 600 !important;
    color: #E06341 !important;
    background: rgba(224, 99, 65, 0.1) !important;
    border: 1px solid rgba(224, 99, 65, 0.25) !important;
    padding: 2px 7px !important;
    border-radius: 4px !important;
}

.mini-tl-item-title {
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    font-size: 1.02rem !important;
    font-weight: 700 !important;
    color: #FFFFFF !important;
    line-height: 1.35 !important;
    margin: 0 0 8px 0 !important;
    letter-spacing: -0.015em !important;
}

.mini-tl-item-desc {
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    font-size: 0.82rem !important;
    line-height: 1.6 !important;
    color: #94A3B8 !important;
    margin: 0 0 6px 0 !important;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    transition: all 0.25s ease;
}

.mini-tl-card.is-expanded .mini-tl-item-desc {
    display: block !important;
    -webkit-line-clamp: unset !important;
    overflow: visible !important;
}

.mini-tl-more-toggle {
    background: transparent !important;
    border: none !important;
    padding: 0 0 10px 0 !important;
    margin: 0 !important;
    color: #E06341 !important;
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    font-size: 0.76rem !important;
    font-weight: 700 !important;
    cursor: pointer !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
    transition: color 0.2s ease;
    align-self: flex-start;
    outline: none !important;
    box-shadow: none !important;
    text-decoration: none !important;
}

.mini-tl-more-toggle:hover {
    color: #FFA385 !important;
    text-decoration: underline !important;
}

.mini-tl-more-toggle i {
    font-size: 0.68rem !important;
    transition: transform 0.2s ease;
}

html[data-theme="light"] .mini-tl-more-toggle {
    color: #E06341 !important;
}

html[data-theme="light"] .mini-tl-more-toggle:hover {
    color: #B85035 !important;
}

.mini-tl-card.is-expanded .mini-tl-item-meta span {
    white-space: normal !important;
    overflow: visible !important;
    text-overflow: unset !important;
    max-width: none !important;
}

.mini-tl-item-meta {
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    font-size: 0.76rem !important;
    color: #64748B !important;
    border-top: 1px solid rgba(255, 255, 255, 0.06) !important;
    padding-top: 10px !important;
    display: flex !important;
    align-items: center !important;
    gap: 6px !important;
}

.mini-tl-item-meta span {
    color: #CBD5E1 !important;
    font-weight: 600 !important;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 175px;
}

/* ==========================================================================
   Light Mode Overrides for Mini Timeline
   ========================================================================== */
html[data-theme="light"] .mini-tl-hint {
    color: #64748B;
}

html[data-theme="light"] .mini-tl-nav-btn {
    background: #F1F5F9;
    border-color: #E2E8F0;
    color: #0F172A;
}

html[data-theme="light"] .mini-tl-nav-btn:hover:not(:disabled) {
    background: #B85035;
    border-color: #B85035;
    color: #FFFFFF;
}

html[data-theme="light"] .mini-tl-node {
    background: #FFFFFF;
    border-color: #B85035;
    box-shadow: 0 0 10px rgba(184, 80, 53, 0.4);
}

html[data-theme="light"] .mini-tl-node::after {
    background: #B85035;
}

html[data-theme="light"] .mini-tl-stalk {
    background: rgba(184, 80, 53, 0.3);
}

html[data-theme="light"] .mini-tl-card {
    background: #FFFFFF;
    border-color: #E2E8F0;
    box-shadow: none !important;
}

html[data-theme="light"] .mini-tl-card:hover {
    border-color: rgba(184, 80, 53, 0.45);
}

html[data-theme="light"] .mini-tl-card .acad-date-tag {
    color: #B85035 !important;
    background: #F1F5F9 !important;
}

html[data-theme="light"] .mini-tl-card .acad-citation-badge {
    color: #B85035 !important;
    background: rgba(184, 80, 53, 0.08) !important;
    border-color: rgba(184, 80, 53, 0.2) !important;
}

html[data-theme="light"] .mini-tl-item-title {
    color: #0F172A !important;
}

html[data-theme="light"] .mini-tl-item-desc {
    color: #475569 !important;
}

html[data-theme="light"] .mini-tl-item-meta {
    color: #64748B !important;
    border-top-color: #E2E8F0 !important;
}

html[data-theme="light"] .mini-tl-item-meta span {
    color: #0F172A !important;
}



/* ==========================================================================
   Direct Blog Section & Load More Styles
   ========================================================================== */
.acad-blog-direct-section {
    margin-top: 85px !important;
    padding-top: 85px !important;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
}

.acad-card-hidden {
    display: none !important;
}

.acad-load-more-row {
    text-align: center;
    margin-top: 40px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
}

.btn-acad-load-more,
.btn-acad-discover-more {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    background: #111726;
    border: 1px solid rgba(255, 255, 255, 0.16);
    color: #FFFFFF;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.96rem;
    font-weight: 700;
    padding: 14px 34px;
    border-radius: 999px;
    cursor: pointer;
    text-decoration: none;
    box-shadow: none !important;
    transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1);
}

.btn-acad-load-more:hover,
.btn-acad-discover-more:hover {
    background: #E06341 !important;
    border-color: #E06341 !important;
    color: #FFFFFF !important;
    transform: translateY(-2px);
    text-decoration: none !important;
    box-shadow: 0 8px 24px rgba(224, 99, 65, 0.35) !important;
}

.btn-acad-load-more:hover *,
.btn-acad-discover-more:hover *,
.btn-acad-discover-more:hover i,
.btn-acad-discover-more:hover span {
    color: #FFFFFF !important;
}

.btn-acad-discover-more .fa-arrow-right {
    transition: transform 0.25s ease;
}

.btn-acad-discover-more:hover .fa-arrow-right {
    transform: translateX(4px);
}

.btn-acad-discover-more .fa-compass {
    transition: transform 0.35s ease;
}

.btn-acad-discover-more:hover .fa-compass {
    transform: rotate(45deg);
}

.btn-acad-load-more:disabled {
    opacity: 0.6;
    cursor: default;
    transform: none;
}

.btn-load-more-count {
    background: rgba(255, 255, 255, 0.12);
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 0.82rem;
    font-weight: 600;
}

.load-more-all-loaded-note {
    font-size: 0.88rem;
    color: #94A3B8;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

/* Light Mode Overrides for Load More */
html[data-theme="light"] .acad-blog-direct-section {
    border-top-color: #E2E8F0;
}

html[data-theme="light"] .btn-acad-load-more,
html[data-theme="light"] .btn-acad-discover-more {
    background: #FFFFFF;
    border-color: #CBD5E1;
    color: #0F172A;
}

html[data-theme="light"] .btn-acad-load-more:hover,
html[data-theme="light"] .btn-acad-discover-more:hover {
    background: #B85035 !important;
    border-color: #B85035 !important;
    color: #FFFFFF !important;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(184, 80, 53, 0.32) !important;
}

html[data-theme="light"] .btn-acad-load-more:hover *,
html[data-theme="light"] .btn-acad-discover-more:hover *,
html[data-theme="light"] .btn-acad-discover-more:hover i,
html[data-theme="light"] .btn-acad-discover-more:hover span {
    color: #FFFFFF !important;
}

html[data-theme="light"] .btn-load-more-count {
    background: #F1F5F9;
    color: #0F172A;
}

html[data-theme="light"] .load-more-all-loaded-note {
    color: #64748B;
}

/* ==========================================================================
   Fullscreen Immersive Reader Styles (Satu Layar Penuh)
   ========================================================================== */
.acad-fullscreen-reader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    max-height: 100vh;
    z-index: 99999999;
    background: #080C14;
    color: #F8FAFC;
    display: none;
    opacity: 0;
    overflow: hidden !important;
    transition: opacity 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: none !important;
}

.acad-fullscreen-reader.open {
    display: flex;
    flex-direction: column;
    opacity: 1;
}

/* Progress Track at very top of screen */
.reader-progress-track {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    width: 100vw !important;
    height: 3px !important;
    z-index: 100000004 !important;
    background: rgba(255, 255, 255, 0.05);
}

.reader-progress-fill {
    height: 100%;
    width: 0%;
    background: linear-gradient(90deg, #B85035, #E06341, #FFA385);
    transition: width 0.1s linear;
}

/* Floating Island Navbar inside Reader (Exact Same as Home) */
.reader-island-navbar {
    position: fixed !important;
    top: 16px !important;
    left: 50% !important;
    transform: translateX(-50%) !important;
    z-index: 100000000 !important;
    width: calc(100% - 40px) !important;
    max-width: 1200px !important;
    display: block !important;
    pointer-events: auto !important;
}

.reader-island-navbar .island-inner {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    flex-wrap: nowrap !important;
    width: 100% !important;
    background: #000000 !important;
    border: 1px solid rgba(255, 255, 255, 0.16) !important;
    border-radius: 9999px !important;
    padding: 6px 20px !important;
    box-sizing: border-box !important;
    pointer-events: auto !important;
}

.reader-island-navbar .island-mobile-drawer {
    display: none !important;
    position: absolute !important;
    top: calc(100% + 10px) !important;
    left: 0 !important;
    right: 0 !important;
    background: #000000 !important;
    border: 1px solid rgba(255, 255, 255, 0.16) !important;
    border-radius: 20px !important;
    padding: 12px !important;
    flex-direction: column !important;
    gap: 4px !important;
    box-shadow: 0 16px 48px rgba(0, 0, 0, 0.6) !important;
    z-index: 100000005 !important;
    pointer-events: auto !important;
}

.reader-island-navbar .island-mobile-drawer.open,
.reader-island-navbar .island-mobile-drawer.active {
    display: flex !important;
}

.reader-island-navbar .island-mobile-drawer .island-drawer-link {
    font-family: 'Outfit', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    font-size: 0.92rem !important;
    font-weight: 600 !important;
    color: #CBD5E1 !important;
    padding: 10px 14px !important;
    border-radius: 12px !important;
    text-decoration: none !important;
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    transition: all 0.2s ease !important;
}

.reader-island-navbar .island-mobile-drawer .island-drawer-link:hover,
.reader-island-navbar .island-mobile-drawer .island-drawer-link.active {
    color: #FFFFFF !important;
    background: rgba(255, 255, 255, 0.10) !important;
}

.island-cta-wrap .reader-close-circle-btn {
    width: 34px !important;
    height: 34px !important;
    min-width: 34px !important;
    max-width: 34px !important;
    min-height: 34px !important;
    max-height: 34px !important;
    border-radius: 50% !important;
    background: rgba(255, 255, 255, 0.08) !important;
    border: 1px solid rgba(255, 255, 255, 0.16) !important;
    color: #FFFFFF !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 0.95rem !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
    box-shadow: none !important;
    padding: 0 !important;
    margin: 0 !important;
    pointer-events: auto !important;
}

.island-cta-wrap .reader-close-circle-btn:hover {
    background: #E06341 !important;
    border-color: #E06341 !important;
    transform: scale(1.08) !important;
}

@media (max-width: 1080px) {
    .reader-island-navbar .island-nav-menu,
    .reader-island-navbar .island-pill-btn {
        display: none !important;
    }
    .reader-island-navbar .island-mobile-toggle {
        display: inline-flex !important;
    }
}

@media (max-width: 768px) {
    .reader-progress-track {
        top: 0 !important;
    }
    .reader-island-navbar {
        top: 16px !important;
    }
    .reader-scroll-container {
        padding: 115px 16px 80px 16px !important;
    }
}

@media (max-width: 480px) {
    .reader-island-navbar {
        width: calc(100% - 20px) !important;
        top: 16px !important;
    }
    .reader-island-navbar .island-inner {
        padding: 5px 10px !important;
    }
    .reader-island-navbar .island-brand-img {
        height: 26px !important;
        max-width: 100px !important;
    }
    .reader-island-navbar .island-cta-wrap {
        gap: 5px !important;
    }
    .reader-island-navbar .island-lang-tab .lang-tab-btn {
        padding: 2px 6px !important;
        font-size: 0.70rem !important;
    }
    .reader-island-navbar .island-theme-toggle {
        width: 28px !important;
        height: 28px !important;
        min-width: 28px !important;
        max-width: 28px !important;
        min-height: 28px !important;
        max-height: 28px !important;
        font-size: 0.78rem !important;
    }
    .reader-island-navbar .reader-close-circle-btn {
        width: 28px !important;
        height: 28px !important;
        min-width: 28px !important;
        max-width: 28px !important;
        min-height: 28px !important;
        max-height: 28px !important;
        font-size: 0.85rem !important;
    }
    .reader-island-navbar .island-mobile-toggle {
        width: 28px !important;
        height: 28px !important;
        min-width: 28px !important;
        max-width: 28px !important;
        min-height: 28px !important;
        max-height: 28px !important;
        font-size: 0.85rem !important;
    }
}

.reader-reading-time-pill {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.8rem;
    color: #94A3B8;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    padding: 4px 12px;
    border-radius: 9999px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

/* Scroll Container for Reader with Island Navbar */
.reader-scroll-container {
    flex: 1 1 auto;
    min-height: 0 !important;
    height: 100vh !important;
    max-height: 100vh !important;
    overflow-y: scroll !important;
    overscroll-behavior: contain !important;
    -webkit-overflow-scrolling: touch !important;
    touch-action: pan-y !important;
    padding: 135px 20px 80px 20px !important;
}

/* Reader Modal Striped Scrollbar & Viewport Scroll Lock */
html.reader-open,
body.reader-open,
html.modal-open,
body.modal-open {
    overflow: hidden !important;
    overflow-y: hidden !important;
    height: 100% !important;
}

.reader-scroll-container::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.reader-scroll-container::-webkit-scrollbar-track {
    background: rgba(0, 0, 0, 0.05);
}

.reader-scroll-container::-webkit-scrollbar-thumb {
    background-color: var(--dark-color, #0D1117);
    background-image: -webkit-linear-gradient(45deg, var(--theme-color, #B85035) 25%, transparent 20%, transparent 50%, var(--theme-color, #B85035) 50%, var(--theme-color, #B85035) 75%, transparent 75%, transparent);
    background-image: linear-gradient(45deg, var(--theme-color, #B85035) 25%, transparent 20%, transparent 50%, var(--theme-color, #B85035) 50%, var(--theme-color, #B85035) 75%, transparent 75%, transparent);
    border-radius: 3px;
}

.reader-scroll-container::-webkit-scrollbar-thumb:hover {
    background-000;
    background-image: -webkit-linear-gradient(45deg, #FF8F70 25%, transparent 20%, transparent 50%, #FF8F70 50%, #FF8F70 75%, transparent 75%, transparent);
    background-image: linear-gradient(45deg, #FF8F70 25%, transparent 20%, transparent 50%, #FF8F70 50%, #FF8F70 75%, transparent 75%, transparent);
}

/* Explicit Removal of Pill Badges & Chips Across Home Page */
.hero-institution-badge,
.photo-tag-pill,
.mini-tl-badge,
.section-badge-chip,
.hero-kicker-badge,
.acad-badge-pill,
.leadership-media-tag {
    display: none !important;
}

.reader-article-wrapper {
    max-width: 860px;
    margin: 0 auto;
}

/* Header */
.reader-article-header {
    margin-bottom: 28px;
}

.reader-meta-pills {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 18px;
    flex-wrap: wrap;
}

.reader-cat-badge {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.82rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    padding: 5px 14px;
    border-radius: 999px;
    background: rgba(224, 99, 65, 0.15);
    color: #FFA385;
    border: 1px solid rgba(224, 99, 65, 0.35);
}

.reader-date-badge {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.86rem;
    color: #94A3B8;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.reader-article-title {
    font-family: 'Outfit', sans-serif;
    font-size: clamp(2rem, 3.5vw, 2.8rem);
    font-weight: 800;
    color: #FFFFFF;
    line-height: 1.22;
    letter-spacing: -0.02em;
    margin: 0 0 22px 0;
}

.reader-author-row {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px 18px;
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.07);
    border-radius: 12px;
    box-shadow: none !important;
}

.reader-author-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: rgba(224, 99, 65, 0.15);
    color: #FFA385;
    border: 1px solid rgba(224, 99, 65, 0.3);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    flex-shrink: 0;
}

.reader-author-info {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.reader-author-name {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.95rem;
    font-weight: 700;
    color: #FFFFFF;
}

.reader-author-role {
    font-size: 0.8rem;
    color: #94A3B8;
}

/* Featured Hero Image */
.reader-hero-media {
    margin-bottom: 36px;
    border-radius: 18px;
    overflow: hidden;
    background: #0E1628;
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: none !important;
}

.reader-hero-img {
    width: 100%;
    max-height: 480px;
    object-fit: cover;
    display: block;
}

/* Article Body Typography */
.reader-article-body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 1.12rem;
    line-height: 1.9;
    color: #CBD5E1;
}

.reader-article-body p {
    margin-bottom: 24px;
}

.reader-article-body h1,
.reader-article-body h2,
.reader-article-body h3,
.reader-article-body h4 {
    font-family: 'Outfit', sans-serif;
    font-weight: 700;
    color: #FFFFFF;
    margin-top: 36px;
    margin-bottom: 16px;
    line-height: 1.3;
}

.reader-article-body h2 { font-size: 1.6rem; }
.reader-article-body h3 { font-size: 1.35rem; }

.reader-article-body ul,
.reader-article-body ol {
    margin: 16px 0 24px 24px;
    padding: 0;
}

.reader-article-body li {
    margin-bottom: 10px;
    line-height: 1.75;
}

.reader-article-body strong {
    color: #FFFFFF;
}

.reader-article-body blockquote {
    margin: 28px 0;
    padding: 18px 24px;
    border-left: 4px solid #E06341;
    background: rgba(224, 99, 65, 0.06);
    border-radius: 0 12px 12px 0;
    color: #F8FAFC;
    font-style: italic;
}

/* Reader Article Body Full Dark-Mode White Typography */
html:not([data-theme="light"]) .reader-article-body,
html:not([data-theme="light"]) .reader-article-body p,
html:not([data-theme="light"]) .reader-article-body div,
html:not([data-theme="light"]) .reader-article-body span,
html:not([data-theme="light"]) .reader-article-body ol,
html:not([data-theme="light"]) .reader-article-body ul,
html:not([data-theme="light"]) .reader-article-body li,
html:not([data-theme="light"]) .reader-article-body table,
html:not([data-theme="light"]) .reader-article-body tr,
html:not([data-theme="light"]) .reader-article-body td,
html:not([data-theme="light"]) .reader-article-body th,
html:not([data-theme="light"]) .reader-article-body strong,
html:not([data-theme="light"]) .reader-article-body b,
html:not([data-theme="light"]) .reader-article-body em,
html:not([data-theme="light"]) .reader-article-body i {
    color: #FFFFFF !important;
}

html:not([data-theme="light"]) .reader-article-body a {
    color: #38BDF8 !important;
    text-decoration: underline;
}

html:not([data-theme="light"]) .reader-article-body a:hover {
    color: #E06341 !important;
}

html:not([data-theme="light"]) .reader-article-body div[style*="background"],
html:not([data-theme="light"]) .reader-article-body div[style*="background-color"],
html:not([data-theme="light"]) .reader-article-body blockquote {
    background: rgba(255, 255, 255, 0.05) !important;
    border-color: rgba(255, 255, 255, 0.15) !important;
    color: #FFFFFF !important;
    border-radius: 8px;
}

html:not([data-theme="light"]) .reader-article-body div[style*="border-left"],
html:not([data-theme="light"]) .reader-article-body blockquote {
    border-left: 4px solid #E06341 !important;
}

.reader-article-body table {
    width: 100%;
    margin: 28px 0;
    border-collapse: collapse;
    font-size: 0.95rem;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.reader-article-body th,
.reader-article-body td {
    padding: 12px 16px;
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.reader-article-body th {
    background: rgba(255, 255, 255, 0.05);
    color: #FFFFFF;
    font-weight: 700;
}

.reader-article-body img {
    max-width: 100%;
    height: auto;
    border-radius: 12px;
    margin: 20px 0;
    display: block;
}

/* Article Footer */
.reader-article-footer {
    margin-top: 48px;
    padding-top: 32px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.reader-footer-box {
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 16px;
    padding: 24px 28px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
    box-shadow: none !important;
}

.reader-footer-info h5 {
    font-family: 'Outfit', sans-serif;
    font-size: 1.05rem;
    font-weight: 700;
    color: #FFFFFF;
    margin: 0 0 6px 0;
}

.reader-footer-info p {
    margin: 0;
    font-size: 0.88rem;
    color: #94A3B8;
    max-width: 480px;
    line-height: 1.55;
}

.reader-footer-actions {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.reader-ext-link-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #E06341;
    color: #FFFFFF;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.88rem;
    font-weight: 700;
    padding: 10px 20px;
    border-radius: 999px;
    text-decoration: none;
    transition: all 0.25s ease;
    box-shadow: none !important;
}

.reader-ext-link-btn:hover {
    background: #FFA385;
    color: #080C14;
    transform: translateY(-2px);
}

.reader-footer-close-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.14);
    color: #FFFFFF;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.88rem;
    font-weight: 600;
    padding: 10px 20px;
    border-radius: 999px;
    cursor: pointer;
    transition: all 0.25s ease;
    box-shadow: none !important;
}

.reader-footer-close-btn:hover {
    background: rgba(255, 255, 255, 0.12);
    color: #FFFFFF;
}

/* ==========================================================================
   Light Mode Overrides for Fullscreen Reader
   ========================================================================== */
html[data-theme="light"] .acad-fullscreen-reader {
    background: #F8FAFC;
    color: #0F172A;
}

html[data-theme="light"] .reader-top-bar {
    background: rgba(255, 255, 255, 0.95);
    border-bottom-color: #E2E8F0;
}

html[data-theme="light"] .reader-progress-track {
    background: #E2E8F0;
}

html[data-theme="light"] .reader-back-btn {
    background: #F1F5F9;
    border-color: #CBD5E1;
    color: #0F172A;
}

html[data-theme="light"] .reader-back-btn:hover {
    background: #B85035;
    border-color: #B85035;
    color: #FFFFFF;
}

html[data-theme="light"] .reader-brand-center {
    color: #0F172A;
}

html[data-theme="light"] .reader-brand-name strong {
    color: #B85035;
}

html[data-theme="light"] .reader-reading-time,
html[data-theme="light"] .reader-reading-time-pill {
    background: #F1F5F9 !important;
    color: #475569 !important;
    border-color: #CBD5E1 !important;
}

html[data-theme="light"] .reader-close-circle-btn {
    background: #F1F5F9;
    border-color: #CBD5E1;
    color: #0F172A;
}

html[data-theme="light"] .reader-close-circle-btn:hover {
    background: #B85035;
    border-color: #B85035;
    color: #FFFFFF;
}

html[data-theme="light"] .reader-cat-badge {
    background: rgba(184, 80, 53, 0.08);
    color: #B85035;
    border-color: rgba(184, 80, 53, 0.2);
}

html[data-theme="light"] .reader-date-badge {
    color: #64748B;
}

html[data-theme="light"] .reader-article-title {
    color: #0F172A;
}

html[data-theme="light"] .reader-author-row {
    background: #FFFFFF;
    border-color: #E2E8F0;
}

html[data-theme="light"] .reader-author-avatar {
    background: rgba(184, 80, 53, 0.1);
    color: #B85035;
    border-color: rgba(184, 80, 53, 0.2);
}

html[data-theme="light"] .reader-author-name {
    color: #0F172A;
}

html[data-theme="light"] .reader-author-role {
    color: #64748B;
}

html[data-theme="light"] .reader-hero-media {
    background: #F1F5F9;
    border-color: #E2E8F0;
}

html[data-theme="light"] .reader-article-body {
    color: #334155;
}

html[data-theme="light"] .reader-article-body h1,
html[data-theme="light"] .reader-article-body h2,
html[data-theme="light"] .reader-article-body h3,
html[data-theme="light"] .reader-article-body h4 {
    color: #0F172A;
}

html[data-theme="light"] .reader-article-body strong {
    color: #0F172A;
}

html[data-theme="light"] .reader-article-body blockquote {
    background: #F1F5F9;
    border-left-color: #B85035;
    color: #1E293B;
}

html[data-theme="light"] .reader-article-body table {
    border-color: #E2E8F0;
}

html[data-theme="light"] .reader-article-body th,
html[data-theme="light"] .reader-article-body td {
    border-color: #E2E8F0;
}

html[data-theme="light"] .reader-article-body th {
    background: #F1F5F9;
    color: #0F172A;
}

html[data-theme="light"] .reader-article-footer {
    border-top-color: #E2E8F0;
}

html[data-theme="light"] .reader-footer-box {
    background: #FFFFFF;
    border-color: #E2E8F0;
}

html[data-theme="light"] .reader-footer-info h5 {
    color: #0F172A;
}

html[data-theme="light"] .reader-footer-info p {
    color: #64748B;
}

html[data-theme="light"] .reader-ext-link-btn {
    background: #B85035;
    color: #FFFFFF;
}

html[data-theme="light"] .reader-ext-link-btn:hover {
    background: #0F172A;
    color: #FFFFFF;
}

html[data-theme="light"] .reader-footer-close-btn {
    background: #F1F5F9;
    border-color: #CBD5E1;
    color: #0F172A;
}

/* Footer Logo Size Refinement & Protection */
.acad-footer-brand-logo {
    height: 30px !important;
    max-height: 30px !important;
    width: auto !important;
    max-width: 130px !important;
    object-fit: contain !important;
    display: inline-block !important;
    background: #FFFFFF;
    padding: 3px 8px;
    border-radius: 6px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    transition: transform 0.25s ease;
}

html[data-theme="light"] .acad-footer-brand-logo {
    background: transparent !important;
    padding: 0 !important;
    border-radius: 0 !important;
    box-shadow: none !important;
}

/* Knowledge Header Center Desktop Base */
.knowledge-header-center {
    text-align: center;
    max-width: 820px;
    margin: 0 auto 48px auto;
}
.knowledge-header-center h2 {
    font-size: 2.6rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    margin-bottom: 14px;
}

/* =============================================================================
   MASTER MOBILE SECTION GAP HARMONIZATION & ALIGNMENT (Consistent Spacing)
   Ensures identical, balanced vertical gaps between every section on mobile viewports.
   ============================================================================= */
@media (max-width: 768px) {
    /* 1. Harmonize ALL Section Paddings to Exactly 48px Top & Bottom */
    section.acad-home-hero,
    .acad-home-hero {
        padding-top: 92px !important;
        padding-bottom: 48px !important;
        margin-top: 0 !important;
        margin-bottom: 0 !important;
    }

    section.acad-about-section,
    .acad-about-section,
    section.acad-network-section,
    .acad-network-section,
    section.acad-core-pillars-section,
    .acad-core-pillars-section,
    section.acad-workflow-section,
    .acad-workflow-section,
    section.acad-knowledge-section,
    .acad-knowledge-section,
    section.acad-activities-gallery-section,
    .acad-activities-gallery-section,
    section.acad-leadership-section,
    .acad-leadership-section,
    section.acad-expert-team-section,
    .acad-expert-team-section,
    .acad-adigsi-footer,
    footer.acad-adigsi-footer {
        padding-top: 48px !important;
        padding-bottom: 48px !important;
        margin-top: 0 !important;
        margin-bottom: 0 !important;
    }

    /* 2. Harmonize ACAD-CSIRT Official News & Announcements Sub-Section */
    .acad-blog-direct-section {
        margin-top: 48px !important;
        padding-top: 48px !important;
        padding-bottom: 0 !important;
        margin-bottom: 0 !important;
        border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
    }
    html[data-theme="light"] .acad-blog-direct-section {
        border-top-color: #E2E8F0 !important;
    }

    /* 3. Harmonize Section Headers across all sections */
    .section-header-block,
    .services-header-center,
    .acad-team-header,
    .knowledge-header-center,
    .expand-header-row,
    .acad-knowledge-section .section-header-block {
        margin-top: 0 !important;
        margin-bottom: 24px !important;
        padding-top: 0 !important;
        padding-bottom: 0 !important;
    }

    .section-header-block h2,
    .services-section-title,
    .acad-team-title,
    .knowledge-header-center h2,
    .expand-heading,
    .acad-about-section .about-heading {
        margin-top: 0 !important;
        margin-bottom: 8px !important;
        font-size: 1.65rem !important;
        line-height: 1.25 !important;
    }

    .section-header-block p,
    .services-section-desc,
    .knowledge-header-center p,
    .expand-desc,
    .acad-about-section .about-lead,
    .acad-about-section .about-desc {
        margin-bottom: 0 !important;
        font-size: 0.92rem !important;
        line-height: 1.6 !important;
    }

    .event-announcement-wrapper {
        margin: 0 0 20px 0 !important;
    }

    /* 4. Harmonize Card Gaps on Mobile */
    .core-pillars-grid,
    .core-pillars-grid.four-pillars,
    .knowledge-hub-grid,
    .activities-grid,
    .expanded-posts-grid,
    .acad-team-grid {
        gap: 16px !important;
        margin-top: 0 !important;
        margin-bottom: 0 !important;
    }

    /* 5. Harmonize Bottom CTA / Actions in each section */
    .about-action-row,
    .services-discover-wrap,
    .acad-team-action,
    .gallery-view-more,
    .acad-knowledge-bottom-action,
    .acad-load-more-row {
        margin-top: 24px !important;
        margin-bottom: 0 !important;
        padding-bottom: 0 !important;
    }

    /* 6. Zero-out rogue margins and paddings on inner containers */
    .acad-expert-team-container {
        margin-top: 0 !important;
        padding-top: 0 !important;
    }
    section > .container > *:last-child,
    .acad-home-hero > .container > *:last-child,
    .acad-about-section > .container > *:last-child,
    .acad-network-section > .container > *:last-child,
    .acad-core-pillars-section > .container > *:last-child,
    .acad-workflow-section > .container > *:last-child,
    .acad-knowledge-section > .container > *:last-child,
    .acad-activities-gallery-section > .container > *:last-child,
    .acad-leadership-section > .container > *:last-child {
        margin-bottom: 0 !important;
    }
}

@media (max-width: 480px) {
    /* Refined compact spacing for smaller phone screens (360px - 480px) */
    section.acad-home-hero,
    .acad-home-hero {
        padding-top: 100px !important;
        padding-bottom: 40px !important;
    }

    section.acad-about-section,
    .acad-about-section,
    section.acad-network-section,
    .acad-network-section,
    section.acad-core-pillars-section,
    .acad-core-pillars-section,
    section.acad-workflow-section,
    .acad-workflow-section,
    section.acad-knowledge-section,
    .acad-knowledge-section,
    section.acad-activities-gallery-section,
    .acad-activities-gallery-section,
    section.acad-leadership-section,
    .acad-leadership-section,
    section.acad-expert-team-section,
    .acad-expert-team-section,
    .acad-adigsi-footer,
    footer.acad-adigsi-footer {
        padding-top: 40px !important;
        padding-bottom: 40px !important;
    }

    .acad-blog-direct-section {
        margin-top: 40px !important;
        padding-top: 40px !important;
        padding-bottom: 0 !important;
        margin-bottom: 0 !important;
    }

    .section-header-block,
    .services-header-center,
    .acad-team-header,
    .knowledge-header-center,
    .expand-header-row,
    .acad-knowledge-section .section-header-block {
        margin-bottom: 20px !important;
    }

    .section-header-block h2,
    .services-section-title,
    .acad-team-title,
    .knowledge-header-center h2,
    .expand-heading,
    .acad-about-section .about-heading {
        font-size: 1.48rem !important;
    }

    .acad-load-more-row {
        margin-top: 20px !important;
    }
}




/* =============================================================================
   HERO POSTER CARD & KICKER (Adigsi.id Layout Inspiration - Munas III 2026)
   ============================================================================= */
.hero-kicker-badge {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  background: rgba(184, 80, 53, 0.12);
  border: 1px solid rgba(224, 99, 65, 0.4);
  color: #FFA385;
  font-family: var(--font-mono, monospace);
  font-size: 0.78rem;
  font-weight: 700;
  padding: 6px 16px;
  border-radius: 9999px;
  margin-bottom: 22px;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  box-shadow: 0 0 20px rgba(184, 80, 53, 0.2);
}

.hero-kicker-badge .kicker-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: #E06341;
  box-shadow: 0 0 10px #E06341;
  animation: kickerPulseGlow 2s infinite ease-in-out;
}

@keyframes kickerPulseGlow {
  0%, 100% { transform: scale(1); opacity: 1; }
  50% { transform: scale(1.35); opacity: 0.6; }
}

html[data-theme="light"] .hero-kicker-badge {
  background: rgba(184, 80, 53, 0.08) !important;
  border-color: rgba(184, 80, 53, 0.35) !important;
  color: #B85035 !important;
  box-shadow: 0 2px 10px rgba(184, 80, 53, 0.12) !important;
}

html[data-theme="light"] .hero-kicker-badge .kicker-dot {
  background: #B85035 !important;
  box-shadow: 0 0 8px rgba(184, 80, 53, 0.5) !important;
}

/* Poster Column & Card Container */
.hero-poster-col {
  display: flex;
  justify-content: center;
  align-items: center;
}

.hero-poster-card {
  position: relative;
  width: 100%;
  max-width: 480px;
  background: linear-gradient(145deg, rgba(17, 24, 39, 0.94) 0%, rgba(11, 16, 27, 0.98) 100%);
  border: 1px solid rgba(224, 99, 65, 0.28);
  border-radius: 20px;
  padding: 14px;
  box-shadow: 0 24px 60px -12px rgba(0, 0, 0, 0.65), 0 0 45px rgba(224, 99, 65, 0.15);
  transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.35s ease, border-color 0.35s ease;
}

.hero-poster-card:hover {
  transform: translateY(-4px);
  border-color: rgba(224, 99, 65, 0.5);
  box-shadow: 0 30px 70px -10px rgba(0, 0, 0, 0.75), 0 0 55px rgba(224, 99, 65, 0.28);
}

html[data-theme="light"] .hero-poster-card {
  background: #FFFFFF !important;
  border: 1px solid rgba(15, 23, 42, 0.1) !important;
  box-shadow: 0 20px 50px -10px rgba(15, 23, 42, 0.12), 0 4px 18px rgba(0, 0, 0, 0.05) !important;
}

html[data-theme="light"] .hero-poster-card:hover {
  border-color: rgba(184, 80, 53, 0.35) !important;
  box-shadow: 0 25px 60px -8px rgba(184, 80, 53, 0.15), 0 6px 22px rgba(0, 0, 0, 0.08) !important;
}

/* Topbar above the poster */
.hero-poster-topbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  padding: 4px 6px 12px 6px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  margin-bottom: 12px;
}

html[data-theme="light"] .hero-poster-topbar {
  border-bottom-color: rgba(15, 23, 42, 0.08) !important;
}

.poster-badge-pill {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-family: var(--font-heading, sans-serif);
  font-size: 0.75rem;
  font-weight: 700;
  letter-spacing: 0.04em;
  color: #FFA385;
}

.poster-badge-pill .badge-radar-dot {
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: #FF5722;
  box-shadow: 0 0 8px #FF5722;
  animation: kickerPulseGlow 1.8s infinite ease-in-out;
}

html[data-theme="light"] .poster-badge-pill {
  color: #B85035 !important;
}

.poster-date-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-family: var(--font-mono, monospace);
  font-size: 0.74rem;
  font-weight: 600;
  color: #94A3B8;
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.08);
  padding: 3px 10px;
  border-radius: 9999px;
}

html[data-theme="light"] .poster-date-pill {
  color: #475569 !important;
  background: #F1F5F9 !important;
  border-color: rgba(15, 23, 42, 0.08) !important;
}

/* Poster Frame */
.hero-poster-image-frame {
  position: relative;
  width: 100%;
  border-radius: 14px;
  overflow: hidden;
  cursor: pointer;
  background: #060911;
  box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.08);
}

.hero-poster-img {
  width: 100%;
  height: auto;
  max-height: 540px;
  object-fit: contain;
  display: block;
  margin: 0 auto;
  border-radius: 14px;
  transition: transform 0.4s ease, filter 0.4s ease;
}

.hero-poster-image-frame:hover .hero-poster-img {
  transform: scale(1.02);
}

/* Poster Hover Overlay */
.hero-poster-overlay {
  position: absolute;
  inset: 0;
  background: rgba(10, 16, 28, 0.55);
  backdrop-filter: blur(2px);
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: opacity 0.3s ease;
  pointer-events: none;
}

.hero-poster-image-frame:hover .hero-poster-overlay {
  opacity: 1;
}

.poster-zoom-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(184, 80, 53, 0.95);
  color: #FFFFFF;
  border: 1px solid rgba(255, 255, 255, 0.25);
  border-radius: 9999px;
  padding: 9px 18px;
  font-family: var(--font-heading, sans-serif);
  font-size: 0.8rem;
  font-weight: 700;
  letter-spacing: 0.03em;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4), 0 0 20px rgba(184, 80, 53, 0.5);
  transform: translateY(6px);
  transition: transform 0.3s ease;
}

.hero-poster-image-frame:hover .poster-zoom-btn {
  transform: translateY(0);
}

/* Poster Bottom Meta */
.hero-poster-bottom-meta {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  padding: 12px 6px 4px 6px;
  margin-top: 10px;
  border-top: 1px solid rgba(255, 255, 255, 0.08);
}

html[data-theme="light"] .hero-poster-bottom-meta {
  border-top-color: rgba(15, 23, 42, 0.08) !important;
}

.poster-venue-info {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-size: 0.78rem;
  color: #94A3B8;
  font-weight: 500;
}

.poster-venue-info i {
  color: #E06341;
}

html[data-theme="light"] .poster-venue-info {
  color: #475569 !important;
}

.poster-detail-link {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-family: var(--font-heading, sans-serif);
  font-size: 0.78rem;
  font-weight: 700;
  color: #FFA385;
  text-decoration: none;
  transition: color 0.2s ease, transform 0.2s ease;
}

.poster-detail-link:hover {
  color: #FFFFFF;
  transform: translateX(3px);
}

html[data-theme="light"] .poster-detail-link {
  color: #B85035 !important;
}

html[data-theme="light"] .poster-detail-link:hover {
  color: #8C3322 !important;
}

/* Munas Poster Modal Fullview */
.munas-poster-modal-dialog {
  max-width: 680px !important;
  width: 92% !important;
  border-radius: 20px !important;
}

.munas-poster-fullview-wrap {
  width: 100%;
  max-height: 65vh;
  overflow-y: auto;
  border-radius: 12px;
  background: #000000;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 10px;
}

.munas-poster-fullview-img {
  max-width: 100%;
  height: auto;
  max-height: 62vh;
  object-fit: contain;
  border-radius: 8px;
}

.munas-poster-modal-details {
  margin-top: 18px;
  padding: 16px;
  border-radius: 12px;
  background: rgba(255, 255, 255, 0.03);
  border: 1px solid rgba(255, 255, 255, 0.08);
}

html[data-theme="light"] .munas-poster-modal-details {
  background: #F8FAFC !important;
  border-color: rgba(15, 23, 42, 0.08) !important;
}

.munas-meta-row {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 14px;
}

.munas-meta-item {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  font-size: 0.8rem;
}

.munas-meta-item i {
  color: #E06341;
  font-size: 1rem;
  margin-top: 2px;
}

.munas-meta-item strong {
  display: block;
  color: #E2E8F0;
  font-size: 0.75rem;
  text-transform: uppercase;
  letter-spacing: 0.03em;
}

html[data-theme="light"] .munas-meta-item strong {
  color: #1E293B !important;
}

.munas-meta-item span {
  color: #94A3B8;
}

html[data-theme="light"] .munas-meta-item span {
  color: #64748B !important;
}

@media (max-width: 991px) {
  .hero-poster-col {
    margin-top: 35px;
  }
  .hero-poster-card {
    max-width: 440px;
  }
  .hero-poster-img {
    max-height: 480px;
  }
}

@media (max-width: 576px) {
  .hero-poster-card {
    max-width: 100%;
    padding: 10px;
  }
  .hero-poster-img {
    max-height: 420px;
  }
}




/* =============================================================================
   HERO LEFT COLUMN: ADIGSI TYPOGRAPHY & TRUST MATRIX IN ACAD-CSIRT STYLE
   ============================================================================= */
.hero-adigsi-kicker {
  display: inline-flex !important;
  align-items: center !important;
  gap: 10px !important;
  margin-bottom: 20px !important;
  visibility: visible !important;
  opacity: 1 !important;
}

.hero-adigsi-kicker .kicker-accent-bar {
  width: 22px !important;
  height: 3px !important;
  background: #E06341 !important;
  border-radius: 2px !important;
  display: inline-block !important;
}

html[data-theme="light"] .hero-adigsi-kicker .kicker-accent-bar {
  background: #B85035 !important;
}

.hero-adigsi-kicker .kicker-text {
  font-family: var(--font-heading, 'Outfit', sans-serif) !important;
  font-size: 0.88rem !important;
  font-weight: 800 !important;
  letter-spacing: 0.14em !important;
  text-transform: uppercase !important;
  color: #FFA385 !important;
  line-height: 1 !important;
  display: inline-block !important;
}

html[data-theme="light"] .hero-adigsi-kicker .kicker-text {
  color: #B85035 !important;
}

/* Big, Bold, Authoritative Headline - Unclipped & Fluid Wrapping */
.hero-org-title {
  font-family: var(--font-heading, 'Outfit', sans-serif) !important;
  font-size: clamp(2.05rem, 3.1vw, 2.85rem) !important;
  font-weight: 800 !important;
  line-height: 1.2 !important;
  letter-spacing: -0.025em !important;
  color: #FFFFFF !important;
  margin-bottom: 22px !important;
  word-break: normal !important;
  overflow-wrap: break-word !important;
  white-space: normal !important;
}

.hero-org-title,
.hero-org-title * {
  white-space: normal !important;
  word-break: normal !important;
  overflow-wrap: break-word !important;
}

html[data-theme="light"] .hero-org-title {
  color: #0F172A !important;
}

.hero-org-title .hero-title-main {
  display: block !important;
  white-space: normal !important;
  word-break: normal !important;
  overflow-wrap: break-word !important;
  color: #FFFFFF !important;
  font-weight: 800 !important;
}

html[data-theme="light"] .hero-org-title .hero-title-main {
  color: #0F172A !important;
}

.hero-org-title .highlight-text {
  display: block !important;
  white-space: normal !important;
  word-break: normal !important;
  overflow-wrap: break-word !important;
  color: #FF7B54 !important;
  background: linear-gradient(135deg, #FFFFFF 15%, #FFA385 50%, var(--csirt-terracotta-bright, #E06341) 100%) !important;
  -webkit-background-clip: text !important;
  -webkit-text-fill-color: transparent !important;
  filter: drop-shadow(0 4px 20px rgba(224, 99, 65, 0.4)) !important;
  font-weight: 800 !important;
}

html[data-theme="light"] .hero-org-title .highlight-text {
  color: #B85035 !important;
  background: linear-gradient(135deg, #B85035 0%, #E06341 100%) !important;
  -webkit-background-clip: text !important;
  -webkit-text-fill-color: transparent !important;
  filter: none !important;
}

/* Rich, Substantial Lead Paragraph like Image 2 */
.hero-org-lead {
  font-family: var(--font-body, 'Plus Jakarta Sans', sans-serif) !important;
  font-size: clamp(1.05rem, 1.35vw, 1.14rem) !important;
  line-height: 1.74 !important;
  color: #CBD5E1 !important;
  margin-bottom: 30px !important;
  font-weight: 400 !important;
  max-width: 550px !important;
}

html[data-theme="light"] .hero-org-lead {
  color: #475569 !important;
}

/* Hero Actions Group */
.hero-actions-group {
  display: flex !important;
  align-items: center !important;
  gap: 14px !important;
  flex-wrap: wrap !important;
  margin-bottom: 0 !important;
}

/* Hero Trust Matrix Strip */
.hero-trust-matrix {
  display: grid !important;
  grid-template-columns: repeat(3, 1fr) !important;
  gap: 12px !important;
  margin-top: 36px !important;
  max-width: 550px !important;
  width: 100% !important;
}

.trust-matrix-card {
  display: flex !important;
  align-items: center !important;
  gap: 11px !important;
  padding: 12px 14px !important;
  background: rgba(255, 255, 255, 0.035) !important;
  border: 1px solid rgba(255, 255, 255, 0.08) !important;
  border-radius: 14px !important;
  transition: all 0.28s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
}

.trust-matrix-card:hover {
  transform: translateY(-2px) !important;
  border-color: rgba(224, 99, 65, 0.4) !important;
  background: rgba(224, 99, 65, 0.07) !important;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3) !important;
}

html[data-theme="light"] .trust-matrix-card {
  background: #F8FAFC !important;
  border: 1px solid rgba(15, 23, 42, 0.09) !important;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03) !important;
}

html[data-theme="light"] .trust-matrix-card:hover {
  background: #FFFFFF !important;
  border-color: rgba(184, 80, 53, 0.35) !important;
  box-shadow: 0 6px 18px rgba(184, 80, 53, 0.12) !important;
}

.trust-matrix-icon {
  width: 38px !important;
  height: 38px !important;
  border-radius: 10px !important;
  background: rgba(224, 99, 65, 0.14) !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  color: #FFA385 !important;
  font-size: 1rem !important;
  flex-shrink: 0 !important;
}

html[data-theme="light"] .trust-matrix-icon {
  background: rgba(184, 80, 53, 0.09) !important;
  color: #B85035 !important;
}

.trust-matrix-info {
  display: flex !important;
  flex-direction: column !important;
}

.matrix-num {
  font-family: var(--font-heading, 'Outfit', sans-serif) !important;
  font-size: 1.18rem !important;
  font-weight: 800 !important;
  color: #FFFFFF !important;
  line-height: 1.15 !important;
  letter-spacing: -0.02em !important;
}

html[data-theme="light"] .matrix-num {
  color: #0F172A !important;
}

.matrix-label {
  font-size: 0.72rem !important;
  color: #94A3B8 !important;
  font-weight: 600 !important;
  line-height: 1.25 !important;
  margin-top: 2px !important;
}

html[data-theme="light"] .matrix-label {
  color: #64748B !important;
}

@media (max-width: 576px) {
  .hero-trust-matrix {
    grid-template-columns: 1fr !important;
    gap: 8px !important;
  }
}



/* Number Counter Animated Pop Effect */
.matrix-num,
.stat-number.counter-target {
  display: inline-block !important;
  font-variant-numeric: tabular-nums !important;
  transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
}

.matrix-num.counter-done,
.stat-number.counter-done {
  animation: counterPop 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
}

@keyframes counterPop {
  0% { transform: scale(1); }
  50% { transform: scale(1.18); color: #FF7B54; }
  100% { transform: scale(1); }
}

html[data-theme="light"] .matrix-num.counter-done,
html[data-theme="light"] .stat-number.counter-done {
  animation: counterPopLight 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
}

@keyframes counterPopLight {
  0% { transform: scale(1); }
  50% { transform: scale(1.18); color: #B85035; }
  100% { transform: scale(1); }
}

</style>

<!-- Top Shared Island Floating Header Navigation -->
<?php get_template_part( 'inc/island-navbar' ); ?>

<div class="acad-home-wrapper">
    <!-- Ambient Lighting & Authentic Subtle Motifs -->
    <div class="acad-ambient-glow home-glow-1"></div>
    <div class="acad-ambient-glow home-glow-2"></div>
    <div class="acad-ambient-glow home-glow-3"></div>

    <!-- ==========================================================================
         Section 1: Hero - Indonesia Cyber Constellation Command Center
         ========================================================================== -->
        <section class="acad-home-hero" id="hero">
        <div class="container hero-container-wide">
            <div class="row align-items-center g-4 g-xl-5">
                <!-- Left Column: Official Institutional Identity & Mission -->
                <div class="col-lg-5 col-xl-5 hero-text-col">
                    <div class="hero-adigsi-kicker">
                        <span class="kicker-accent-bar"></span>
                        <span class="kicker-text" data-lang-id="SELAMAT DATANG DI ACAD-CSIRT" data-lang-en="WELCOME TO ACAD-CSIRT">WELCOME TO ACAD-CSIRT</span>
                    </div>

                    <h1 class="hero-org-title">
                        <span class="hero-title-main" data-lang-id="Memperkuat Keamanan Siber" data-lang-en="Strengthening Cybersecurity">Strengthening Cybersecurity</span>
                        <span class="highlight-text" data-lang-id="Kampus Indonesia" data-lang-en="for Indonesian Campuses">for Indonesian Campuses</span>
                    </h1>

                    <p class="hero-org-lead" data-lang-id="Menjadi pilar utama dalam membangun dan memperkuat ekosistem pertahanan siber pendidikan tinggi yang tangguh, kolaboratif, dan adaptif di era kecerdasan artifisial." data-lang-en="Becoming a key pillar in building and strengthening a resilient, collaborative, and adaptive higher-education cyber defense ecosystem in the era of artificial intelligence.">
                        Becoming a key pillar in building and strengthening a resilient, collaborative, and adaptive higher-education cyber defense ecosystem in the era of artificial intelligence.
                    </p>

                    <!-- Action Buttons Group (Matching Adigsi.id layout) -->
                    <div class="hero-actions-group">
                        <button type="button" class="btn-org-primary hero-btn-join" onclick="__openJoinModal()" aria-label="Join The ACAD CSIRT Community">
                            <span data-lang-id="BERGABUNG DENGAN KOMUNITAS" data-lang-en="JOIN THE COMMUNITY">JOIN THE COMMUNITY</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>
                        <a href="<?php echo esc_url( home_url( '/lapor-insiden/' ) ); ?>" class="btn-org-secondary hero-btn-explore" aria-label="Lapor Insiden">
                            <span data-lang-id="LAPOR INSIDEN" data-lang-en="REPORT INCIDENT">REPORT INCIDENT</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>

                    <!-- ACAD-CSIRT National Ecosystem & Trust Matrix (Fills vertical space harmoniously with the map) -->
                    <div class="hero-trust-matrix" id="heroTrustMatrix">
                        <div class="trust-matrix-card" title="Total Perguruan Tinggi Terdaftar di Konsorsium ACAD-CSIRT">
                            <div class="trust-matrix-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                            <div class="trust-matrix-info">
                                <span class="matrix-num counter-target" data-counter="<?php echo esc_attr( $acad_stats['total'] ); ?>" data-target="<?php echo esc_attr( $acad_stats['total'] ); ?>"><?php echo esc_html( $acad_stats['total'] ); ?></span>
                                <span class="matrix-label" data-lang-id="Kampus Anggota" data-lang-en="Member Campuses">Kampus Anggota</span>
                            </div>
                        </div>
                        <div class="trust-matrix-card" title="CSIRT Kampus yang Telah Terakreditasi dan Terdaftar Resmi STR BSSN">
                            <div class="trust-matrix-icon"><i class="fa-solid fa-certificate"></i></div>
                            <div class="trust-matrix-info">
                                <span class="matrix-num counter-target" data-counter="<?php echo esc_attr( $acad_stats['str'] ); ?>" data-target="<?php echo esc_attr( $acad_stats['str'] ); ?>"><?php echo esc_html( $acad_stats['str'] ); ?></span>
                                <span class="matrix-label" data-lang-id="STR Resmi BSSN" data-lang-en="BSSN STR CSIRTs">STR Resmi BSSN</span>
                            </div>
                        </div>
                        <div class="trust-matrix-card" title="Provinsi di Seluruh Indonesia yang Telah Diliputi CSIRT Kampus (STR & Proses TTIS)">
                            <div class="trust-matrix-icon"><i class="fa-solid fa-map-location-dot"></i></div>
                            <div class="trust-matrix-info">
                                <span class="matrix-num counter-target" data-counter="<?php echo esc_attr( $provinces_count ); ?>" data-target="<?php echo esc_attr( $provinces_count ); ?>"><?php echo esc_html( $provinces_count ); ?></span>
                                <span class="matrix-label" data-lang-id="Sebaran Provinsi" data-lang-en="Provinces Covered">Sebaran Provinsi</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Interactive Indonesia Constellation Map (Original Map Restored) -->
                <div class="col-lg-7 col-xl-7 hero-map-col">
                    <div class="hero-cyber-map-wrapper" id="heroMapWrapper">
                        <div class="hero-map-viewport">
                            <?php 
                            $hero_svg_path = get_stylesheet_directory() . '/assets/images/hero_indonesia_constellation_map.svg';
                            if ( file_exists( $hero_svg_path ) ) {
                                include( $hero_svg_path );
                            } else {
                                echo '<img src="' . esc_url( get_stylesheet_directory_uri() . '/assets/images/hero_indonesia_constellation_map.svg' ) . '" alt="Peta Konstelasi Siber ACAD CSIRT Indonesia" class="hero-cyber-indonesia-svg" />';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ==========================================================================
         Section 2: Ringkasan Profil Organisasi (About Us)
         ========================================================================== -->
        <section class="acad-about-section" id="about">
        <div class="container">
            <!-- Top Row: Story & Pillars on Left, Stats Showcase (Gambar Pertama) on Right - Top Aligned -->
            <div class="row align-items-start g-5 mb-4">
                <!-- Left Column: Heading, Story & Pillars -->
                <div class="col-lg-7">
                    <h2 class="about-heading" data-lang-id="Membangun Ketahanan Siber Akademik Kolektif untuk Melindungi Riset &amp; Sivitas Kampus" data-lang-en="Building Collective Academic Cyber Resilience to Protect Campus Research &amp; Community">
                        Membangun Ketahanan Siber Akademik Kolektif untuk Melindungi Riset & Sivitas Kampus
                    </h2>
                    <p class="about-lead" data-lang-id="&lt;strong&gt;ACAD CSIRT (Academy Computer Security Incident Response Team)&lt;/strong&gt; adalah organisasi keamanan siber independen, nirlaba, dan non-pemerintah sekaligus komunitas nasional bagi institusi perguruan tinggi di Indonesia. ACAD CSIRT menyatukan CSIRT perguruan tinggi, praktisi keamanan siber, peneliti, pendidik, dan para pemangku kepentingan untuk memperkuat keamanan serta ketahanan ekosistem digital pendidikan tinggi Indonesia." data-lang-en="&lt;strong&gt;ACAD CSIRT (Academy Computer Security Incident Response Team)&lt;/strong&gt; is an independent, non-profit, non-governmental cybersecurity organization and national community for higher education institutions in Indonesia. It brings together university CSIRTs, cybersecurity practitioners, researchers, educators, and stakeholders to strengthen the security and resilience of Indonesia’s higher-education digital ecosystem.">
                        <strong>ACAD CSIRT (Academy Computer Security Incident Response Team)</strong> adalah organisasi keamanan siber independen, nirlaba, dan non-pemerintah sekaligus komunitas nasional bagi institusi perguruan tinggi di Indonesia. ACAD CSIRT menyatukan CSIRT perguruan tinggi, praktisi keamanan siber, peneliti, pendidik, dan para pemangku kepentingan untuk memperkuat keamanan serta ketahanan ekosistem digital pendidikan tinggi Indonesia.
                    </p>
                    <p class="about-desc about-desc-1" data-lang-id="ACAD CSIRT memajukan kesiapan keamanan siber melalui koordinasi penanganan insiden, pertukaran pengetahuan, riset keamanan, pendidikan, pelatihan, pengembangan kompetensi, serta inisiatif kolaboratif. Konsorsium ini membina kerja sama antara kalangan akademisi, pemerintah, industri, dan komunitas keamanan siber yang lebih luas guna mengembangkan kapabilitas praktis dalam mencegah, mendeteksi, merespons, dan memulihkan diri dari ancaman siber yang terus berkembang." data-lang-en="ACAD CSIRT advances cybersecurity readiness through incident response coordination, knowledge sharing, security research, education, training, competency development, and collaborative initiatives. It fosters cooperation among academia, government, industry, and the wider cybersecurity community to develop practical capabilities for preventing, detecting, responding to, and recovering from evolving cyber threats.">
                        ACAD CSIRT memajukan kesiapan keamanan siber melalui koordinasi penanganan insiden, pertukaran pengetahuan, riset keamanan, pendidikan, pelatihan, pengembangan kompetensi, serta inisiatif kolaboratif. Konsorsium ini membina kerja sama antara kalangan akademisi, pemerintah, industri, dan komunitas keamanan siber yang lebih luas guna mengembangkan kapabilitas praktis dalam mencegah, mendeteksi, merespons, dan memulihkan diri dari ancaman siber yang terus berkembang.
                    </p>
                    <p class="about-desc about-desc-2" data-lang-id="Melalui kolaborasi regional dan global, ACAD CSIRT mendedikasikan kepakaran Indonesia bagi komunitas keamanan siber yang lebih luas serta bekerja menuju terciptanya ekosistem keamanan siber pendidikan tinggi yang saling terhubung, andal, inovatif, dan tangguh." data-lang-en="Through regional and global collaboration, ACAD CSIRT contributes Indonesian expertise to the broader cybersecurity community and works toward a connected, capable, innovative, and resilient higher-education cybersecurity ecosystem.">
                        Melalui kolaborasi regional dan global, ACAD CSIRT mendedikasikan kepakaran Indonesia bagi komunitas keamanan siber yang lebih luas serta bekerja menuju terciptanya ekosistem keamanan siber pendidikan tinggi yang saling terhubung, andal, inovatif, dan tangguh.
                    </p>

                </div>

                <!-- Right Column: Credibility Highlights & Key Info (Gambar Pertama: Aligned from Top of Heading) -->
                <div class="col-lg-5">
                    <div class="about-stats-showcase">
                        <div class="about-stat-box stat-primary">
                            <div class="stat-number counter-target" data-counter="40" data-suffix="+">40+</div>
                            <div class="stat-label" data-lang-id="Kampus Terhubung &amp; Terbina" data-lang-en="Connected &amp; Guided Campuses">Kampus Terhubung &amp; Terbina</div>
                            <div class="stat-sub" data-lang-id="Jejaring PTN &amp; PTS aktif di seluruh provinsi Indonesia" data-lang-en="Active network of state &amp; private universities across Indonesian provinces">Jejaring PTN &amp; PTS aktif di seluruh provinsi Indonesia</div>
                        </div>

                        <div class="about-meta-list">
                            <div class="meta-item">
                                <div>
                                    <span class="m-title" data-lang-id="Dibangun Melalui Inisiatif Komunitas Panjang" data-lang-en="Established Through a Longstanding Community Effort">Dibangun Melalui Inisiatif Komunitas Panjang</span>
                                    <span class="m-desc" data-lang-id="Berawal dari inisiatif komunitas pada 2009 dan didirikan secara formal di Swiss German University (SGU) pada tahun 2011." data-lang-en="Originating from community initiatives in 2009 and formally established at Swiss German University (SGU) in 2011.">Berawal dari inisiatif komunitas pada 2009 dan didirikan secara formal di Swiss German University (SGU) pada tahun 2011.</span>
                                </div>
                            </div>
                            <div class="meta-item">
                                <div>
                                    <span class="m-title" data-lang-id="Selaras dengan Regulasi Keamanan Siber Nasional" data-lang-en="Aligned with National Cybersecurity Regulations">Selaras dengan Regulasi Keamanan Siber Nasional</span>
                                    <span class="m-desc" data-lang-id="Selaras dengan Peraturan BSSN No. 10/2020, mandat UU PDP No. 27/2022, serta kerangka regulasi UU ITE (UU No. 11/2008, UU No. 19/2016, dan UU No. 1/2024)." data-lang-en="Aligned with BSSN Regulation No. 10/2020, PDP Law No. 27/2022 mandate, and ITE Law frameworks (Law No. 11/2008, 1st Amendment Law No. 19/2016, and 2nd Amendment Law No. 1/2024).">Selaras dengan Peraturan BSSN No. 10/2020, mandat UU PDP No. 27/2022, serta kerangka regulasi UU ITE (UU No. 11/2008, UU No. 19/2016, dan UU No. 1/2024).</span>
                                </div>
                            </div>
                            <div class="meta-item">
                                <div>
                                    <span class="m-title" data-lang-id="Kepemimpinan Keamanan Siber Berpengalaman" data-lang-en="Experienced Cybersecurity Leadership">Kepemimpinan Keamanan Siber Berpengalaman</span>
                                    <span class="m-desc" data-lang-id="Dipimpin oleh Prof. Richardus Eko Indrajit, bersama para pakar dan praktisi keamanan siber dari berbagai penjuru Indonesia." data-lang-en="Led by Prof. Richardus Eko Indrajit, together with cybersecurity experts and practitioners from across Indonesia.">Dipimpin oleh Prof. Richardus Eko Indrajit, bersama para pakar dan praktisi keamanan siber dari berbagai penjuru Indonesia.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Full-Width Row: Linimasa Sejarah ACAD-CSIRT (Gambar Ketiga) spanning full width -->
            <div class="row">
                <div class="col-12">
                    <!-- Mini Timeline Horizontal Path (Linimasa Sejarah ACAD-CSIRT 2009-2026) -->
                    <div class="acad-mini-timeline-container" id="acadMiniTimeline">
                        <div class="mini-tl-header">
                            <div class="mini-tl-title-group">
                                <span class="mini-tl-hint"><i class="fa-solid fa-arrows-left-right"></i> Geser horizontal untuk menjelajah linimasa (2009–2026)</span>
                            </div>
                            <div class="mini-tl-nav-controls">
                                <button type="button" class="mini-tl-nav-btn" id="btnMiniTlPrev" aria-label="Geser ke kiri" disabled>
                                    <i class="fa-solid fa-chevron-left"></i>
                                </button>
                                <button type="button" class="mini-tl-nav-btn" id="btnMiniTlNext" aria-label="Geser ke kanan">
                                    <i class="fa-solid fa-chevron-right"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mini-tl-scroll-wrapper" id="miniTlScrollWrapper">
                            <!-- Glowing animated track line across the cards -->
                            <div class="mini-tl-beam-line"></div>
                            
                            <div class="mini-tl-cards-track" id="miniTlCardsTrack">
                                <!-- Node 1: 2009 -->
                                <div class="mini-tl-card-item" data-index="0">
                                    <div class="mini-tl-node-wrap">
                                        <div class="mini-tl-node"></div>
                                        <div class="mini-tl-stalk"></div>
                                    </div>
                                    <div class="mini-tl-card">
                                        <div class="acad-item-top">
                                            <span class="acad-date-tag"><i class="fa-regular fa-calendar"></i> 2009</span>
                                            <span class="acad-citation-badge">Beginning</span>
                                        </div>
                                        <h4 class="mini-tl-item-title">Awal Komunitas Academic CSIRT</h4>
                                        <p class="mini-tl-item-desc">
                                            Dokumentasi historis ACAD-CSIRT mengidentifikasi tahun 2009 sebagai titik mula lahirnya inisiatif komunitas Academic CSIRT di lingkungan pendidikan tinggi Indonesia.
                                        </p>
                                        <button type="button" class="mini-tl-more-toggle" aria-expanded="false">

                                            <span class="tl-more-text">Selengkapnya</span>

                                            <i class="fa-solid fa-chevron-down"></i>

                                        </button>
                                        <div class="mini-tl-item-meta">
                                            <i class="fa-solid fa-users"></i> Key Actors: <span>Perintis Komunitas Akademik</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Node 2: 2010 -->
                                <div class="mini-tl-card-item" data-index="1">
                                    <div class="mini-tl-node-wrap">
                                        <div class="mini-tl-node"></div>
                                        <div class="mini-tl-stalk"></div>
                                    </div>
                                    <div class="mini-tl-card">
                                        <div class="acad-item-top">
                                            <span class="acad-date-tag"><i class="fa-regular fa-calendar"></i> 2010</span>
                                            <span class="acad-citation-badge">Foundation-building</span>
                                        </div>
                                        <h4 class="mini-tl-item-title">Pengembangan Fondasi & Kapabilitas</h4>
                                        <p class="mini-tl-item-desc">
                                            Komunitas yang tumbuh mulai memperkuat riset, kesadaran keamanan siber (security awareness), serta kapabilitas teknis penanganan insiden, termasuk aktivitas rintisan yang terhubung dengan SGU.
                                        </p>
                                        <button type="button" class="mini-tl-more-toggle" aria-expanded="false">

                                            <span class="tl-more-text">Selengkapnya</span>

                                            <i class="fa-solid fa-chevron-down"></i>

                                        </button>
                                        <div class="mini-tl-item-meta">
                                            <i class="fa-solid fa-microchip"></i> Key Actors: <span>Komunitas Siber Akademik, Peneliti SGU</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Node 3: 2011 -->
                                <div class="mini-tl-card-item" data-index="2">
                                    <div class="mini-tl-node-wrap">
                                        <div class="mini-tl-node"></div>
                                        <div class="mini-tl-stalk"></div>
                                    </div>
                                    <div class="mini-tl-card">
                                        <div class="acad-item-top">
                                            <span class="acad-date-tag"><i class="fa-regular fa-calendar"></i> 2011</span>
                                            <span class="acad-citation-badge">Formal Establishment</span>
                                        </div>
                                        <h4 class="mini-tl-item-title">Pendirian Resmi di Swiss German University</h4>
                                        <p class="mini-tl-item-desc">
                                            Komunitas keamanan siber akademik di Swiss German University (SGU) secara formal mendirikan ACAD-CSIRT sebagai tonggak sejarah utama entitas tanggap insiden akademik di Indonesia.
                                        </p>
                                        <button type="button" class="mini-tl-more-toggle" aria-expanded="false">

                                            <span class="tl-more-text">Selengkapnya</span>

                                            <i class="fa-solid fa-chevron-down"></i>

                                        </button>
                                        <div class="mini-tl-item-meta">
                                            <i class="fa-solid fa-building-columns"></i> Key Actors: <span>Swiss German University (SGU), Pendiri ACAD-CSIRT</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Node 4: 2012–2014 -->
                                <div class="mini-tl-card-item" data-index="3">
                                    <div class="mini-tl-node-wrap">
                                        <div class="mini-tl-node"></div>
                                        <div class="mini-tl-stalk"></div>
                                    </div>
                                    <div class="mini-tl-card">
                                        <div class="acad-item-top">
                                            <span class="acad-date-tag"><i class="fa-regular fa-calendar"></i> 2012–2014</span>
                                            <span class="acad-citation-badge">Expansion</span>
                                        </div>
                                        <h4 class="mini-tl-item-title">Ekspansi Edukasi & Pelatihan Antar-Kampus</h4>
                                        <p class="mini-tl-item-desc">
                                            Organisasi beralih dari komunitas pendiri menuju program edukasi keamanan siber universitas yang lebih luas, pelatihan teknis (hands-on training), dan lokakarya penanganan insiden lintas perguruan tinggi.
                                        </p>
                                        <button type="button" class="mini-tl-more-toggle" aria-expanded="false">

                                            <span class="tl-more-text">Selengkapnya</span>

                                            <i class="fa-solid fa-chevron-down"></i>

                                        </button>
                                        <div class="mini-tl-item-meta">
                                            <i class="fa-solid fa-graduation-cap"></i> Key Actors: <span>ACAD-CSIRT, Sivitas Akademika, Jaringan Kampus Mitra</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Node 5: 2015–2018 -->
                                <div class="mini-tl-card-item" data-index="4">
                                    <div class="mini-tl-node-wrap">
                                        <div class="mini-tl-node"></div>
                                        <div class="mini-tl-stalk"></div>
                                    </div>
                                    <div class="mini-tl-card">
                                        <div class="acad-item-top">
                                            <span class="acad-date-tag"><i class="fa-regular fa-calendar"></i> 2015–2018</span>
                                            <span class="acad-citation-badge">Professionalization</span>
                                        </div>
                                        <h4 class="mini-tl-item-title">Profesionalisasi, IR & ISO 27001</h4>
                                        <p class="mini-tl-item-desc">
                                            Metodologi tanggap insiden (incident response), asesmen keamanan (security assessment), adopsi standar tata kelola ISO 27001, serta sertifikasi kompetensi keamanan siber profesional kian matang.
                                        </p>
                                        <button type="button" class="mini-tl-more-toggle" aria-expanded="false">

                                            <span class="tl-more-text">Selengkapnya</span>

                                            <i class="fa-solid fa-chevron-down"></i>

                                        </button>
                                        <div class="mini-tl-item-meta">
                                            <i class="fa-solid fa-certificate"></i> Key Actors: <span>Tim Peneliti ACAD-CSIRT, Asesor Keamanan, Praktisi</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Node 6: 2019–2020 -->
                                <div class="mini-tl-card-item" data-index="5">
                                    <div class="mini-tl-node-wrap">
                                        <div class="mini-tl-node"></div>
                                        <div class="mini-tl-stalk"></div>
                                    </div>
                                    <div class="mini-tl-card">
                                        <div class="acad-item-top">
                                            <span class="acad-date-tag"><i class="fa-regular fa-calendar"></i> 2019–2020</span>
                                            <span class="acad-citation-badge">Research & Coordination</span>
                                        </div>
                                        <h4 class="mini-tl-item-title">Honeynet, Threat Intel & Riset Nasional</h4>
                                        <p class="mini-tl-item-desc">
                                            Riset honeynet, pertukaran intelijen ancaman (threat intelligence), asesmen kerentanan sistem akademik kampus, dan riset ketahanan siber pendidikan tinggi menjadi agenda strategis utama.
                                        </p>
                                        <button type="button" class="mini-tl-more-toggle" aria-expanded="false">

                                            <span class="tl-more-text">Selengkapnya</span>

                                            <i class="fa-solid fa-chevron-down"></i>

                                        </button>
                                        <div class="mini-tl-item-meta">
                                            <i class="fa-solid fa-network-wired"></i> Key Actors: <span>Indonesian Honeynet Project, Tim Analis ACAD-CSIRT</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Node 7: 2021–2022 -->
                                <div class="mini-tl-card-item" data-index="6">
                                    <div class="mini-tl-node-wrap">
                                        <div class="mini-tl-node"></div>
                                        <div class="mini-tl-stalk"></div>
                                    </div>
                                    <div class="mini-tl-card">
                                        <div class="acad-item-top">
                                            <span class="acad-date-tag"><i class="fa-regular fa-calendar"></i> 2021–2022</span>
                                            <span class="acad-citation-badge">Institutionalization</span>
                                        </div>
                                        <h4 class="mini-tl-item-title">Institusionalisasi & Rekonsiliasi Munas II</h4>
                                        <p class="mini-tl-item-desc">
                                            Komunitas CSIRT akademik mematangkan struktur organisasi dan koordinasi nasional yang lebih kuat.
                                        </p>
                                        <button type="button" class="mini-tl-more-toggle" aria-expanded="false">

                                            <span class="tl-more-text">Selengkapnya</span>

                                            <i class="fa-solid fa-chevron-down"></i>

                                        </button>
                                        <div class="mini-tl-item-meta">
                                            <i class="fa-solid fa-landmark"></i> Key Actors: <span>Prof. Richardus Eko Indrajit, UK Maranatha, BSSN, APNIC</span>
                                        </div>
                                        <div class="mini-tl-action-wrap mt-2">
                                            <a href="<?php echo esc_url( home_url( '/leadership/' ) ); ?>" class="mini-tl-link-doc" style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.75rem; font-weight: 700; color: #E06341; text-decoration: none;">
                                                <i class="fa-solid fa-arrow-up-right-from-square"></i> <span data-lang-key="history_milestone3_cta">Buka Sambutan & Dokumen Acuan</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Node 8: 2023 -->
                                <div class="mini-tl-card-item" data-index="7">
                                    <div class="mini-tl-node-wrap">
                                        <div class="mini-tl-node"></div>
                                        <div class="mini-tl-stalk"></div>
                                    </div>
                                    <div class="mini-tl-card">
                                        <div class="acad-item-top">
                                            <span class="acad-date-tag"><i class="fa-regular fa-calendar"></i> 2023</span>
                                            <span class="acad-citation-badge">Operational Transformation</span>
                                        </div>
                                        <h4 class="mini-tl-item-title">Transformasi Operasional & SGU SOC</h4>
                                        <p class="mini-tl-item-desc">
                                            SGU SOC menjadi pusat koordinasi tanggap insiden nasional untuk insiden yang dilaporkan ke ACAD-CSIRT dan menyediakan layanan SOC as a Service bagi universitas serta anggota ACAD-CSIRT. SOC ini juga berfungsi sebagai lingkungan pembelajaran bagi mahasiswa ACAD-CSIRT untuk belajar menangani insiden dalam konteks dunia nyata.
                                        </p>
                                        <button type="button" class="mini-tl-more-toggle" aria-expanded="false">

                                            <span class="tl-more-text">Selengkapnya</span>

                                            <i class="fa-solid fa-chevron-down"></i>

                                        </button>
                                        <div class="mini-tl-item-meta">
                                            <i class="fa-solid fa-display"></i> Key Actors: <span>Swiss German University (SGU), ACAD-CSIRT SOC Center</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Node 9: 2024 -->
                                <div class="mini-tl-card-item" data-index="8">
                                    <div class="mini-tl-node-wrap">
                                        <div class="mini-tl-node"></div>
                                        <div class="mini-tl-stalk"></div>
                                    </div>
                                    <div class="mini-tl-card">
                                        <div class="acad-item-top">
                                            <span class="acad-date-tag"><i class="fa-regular fa-calendar"></i> 2024</span>
                                            <span class="acad-citation-badge">SOC–CSIRT Integration</span>
                                        </div>
                                        <h4 class="mini-tl-item-title">Integrasi SOC Monitoring + CSIRT IR + Riset</h4>
                                        <p class="mini-tl-item-desc">
                                            Fokus berkembang melampaui keberadaan CSIRT semata menuju integrasi holistik: monitoring SOC + penanganan insiden CSIRT + koordinasi pemerintah (BSSN) + riset akademis terintegrasi.
                                        </p>
                                        <button type="button" class="mini-tl-more-toggle" aria-expanded="false">

                                            <span class="tl-more-text">Selengkapnya</span>

                                            <i class="fa-solid fa-chevron-down"></i>

                                        </button>
                                        <div class="mini-tl-item-meta">
                                            <i class="fa-solid fa-arrows-split-up-and-left"></i> Key Actors: <span>BSSN, ACAD-CSIRT, Tim SOC & Peneliti Kampus</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Node 10: 2025 -->
                                <div class="mini-tl-card-item" data-index="9">
                                    <div class="mini-tl-node-wrap">
                                        <div class="mini-tl-node"></div>
                                        <div class="mini-tl-stalk"></div>
                                    </div>
                                    <div class="mini-tl-card">
                                        <div class="acad-item-top">
                                            <span class="acad-date-tag"><i class="fa-regular fa-calendar"></i> 2025</span>
                                            <span class="acad-citation-badge">National Scaling</span>
                                        </div>
                                        <h4 class="mini-tl-item-title">Akselerasi Registrasi STR BSSN Skala Nasional</h4>
                                        <p class="mini-tl-item-desc">
                                            ACAD-CSIRT dan BSSN secara eksplisit dan terstruktur menggerakkan pembentukan, standarisasi operasional TTIS, kepatuhan UU PDP &amp; UU ITE, dan registrasi resmi STR CSIRT perguruan tinggi dalam skala nasional.
                                        </p>
                                        <button type="button" class="mini-tl-more-toggle" aria-expanded="false">

                                            <span class="tl-more-text">Selengkapnya</span>

                                            <i class="fa-solid fa-chevron-down"></i>

                                        </button>
                                        <div class="mini-tl-item-meta">
                                            <i class="fa-solid fa-stamp"></i> Key Actors: <span>BSSN (Direktorat Keamanan Siber), ACAD-CSIRT, PTN & PTS</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Node 11: 2026 -->
                                <div class="mini-tl-card-item" data-index="10">
                                    <div class="mini-tl-node-wrap">
                                        <div class="mini-tl-node"></div>
                                        <div class="mini-tl-stalk"></div>
                                    </div>
                                    <div class="mini-tl-card">
                                        <div class="acad-item-top">
                                            <span class="acad-date-tag"><i class="fa-regular fa-calendar"></i> 2026</span>
                                            <span class="acad-citation-badge">Ecosystem Maturity</span>
                                        </div>
                                        <h4 class="mini-tl-item-title">Ekosistem Ketahanan Siber Akademik Terpadu</h4>
                                        <p class="mini-tl-item-desc">
                                            ACAD-CSIRT matang sebagai ekosistem ketahanan siber terpadu: University CSIRTs → SOCs → Incident Response → Threat Intel → Honeynet Research → Cyber Education → Professional Training → Gov Coordination → Industry Collaboration.
                                        </p>
                                        <button type="button" class="mini-tl-more-toggle" aria-expanded="false">

                                            <span class="tl-more-text">Selengkapnya</span>

                                            <i class="fa-solid fa-chevron-down"></i>

                                        </button>
                                        <div class="mini-tl-item-meta">
                                            <i class="fa-solid fa-shield-halved"></i> Key Actors: <span>Konsorsium Nasional ACAD-CSIRT, BSSN, Ekosistem Kampus</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Discover More Button (Redirects to /history/) -->
                    <div class="about-action-row">
                        <a href="<?php echo esc_url( home_url( '/history/' ) ); ?>" class="btn-discover-more">
                            <span>Discover More</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <span class="discover-hint"><i class="fa-solid fa-clock-rotate-left"></i> Pelajari rekam jejak, kronologi sejarah (2009–2026), & regulasi CSIRT</span>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ==========================================================================
         Section 3: Peta Jejaring CSIRT Perguruan Tinggi Indonesia (#community & #network)
         (Diposisikan langsung di bawah Hero section sesuai preferensi visual)
         ========================================================================== -->
    <section class="acad-network-section" id="community">
        <span id="network" style="position: absolute; top: -85px; width: 0; height: 0; pointer-events: none; overflow: hidden; display: block;"></span>
        <div class="container">
            <div class="section-header-block">
                <h2>Peta Jejaring CSIRT Perguruan Tinggi Indonesia</h2>
                <p>Ekosistem gotong royong siber yang menghubungkan universitas dan institut di seluruh Indonesia yang telah teregistrasi resmi di BSSN maupun sedang dalam proses pembentukan TTIS.</p>
            </div>

            <!-- =================================================================
                 Indonesia Academic CSIRT Network Showcase (3-Column Layout matching Reference)
                 ================================================================= -->
            <div class="acad-network-showcase-container" id="acadIndonesiaMap">
                <!-- Left Column: Kicker, Title, Subtitle, Vertical Stats, CTA -->
                <div class="network-col-info">
                    <div class="network-kicker-line">
                        <span class="kicker-dash"></span>
                        <span class="kicker-text">PETA JEJARING CSIRT</span>
                    </div>
                    <h3 class="network-main-title">Indonesia Academic CSIRT Network</h3>
                    <p class="network-main-desc">
                        Jejaring kolaborasi Tim Tanggap Insiden Siber (CSIRT) perguruan tinggi di seluruh Indonesia dalam penanganan insiden, penguatan SOC, riset pertahanan, dan registrasi resmi STR BSSN.
                    </p>

                    <!-- Vertical Metrics List: Authentic ACAD-CSIRT Indicators -->
                    <?php $acad_stats = function_exists( 'acadcsirt_get_sync_stats' ) ? acadcsirt_get_sync_stats() : array( 'total' => 55, 'str' => 44, 'dev' => 11 ); ?>
                    <div class="network-vertical-stats" id="networkVerticalStats">
                        <div class="v-stat-item" id="vStatItemUniv">
                            <div class="v-stat-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                            <div class="v-stat-content">
                                <span class="v-stat-num" id="vStatUnivNum"><?php echo esc_html( $acad_stats['total'] ); ?></span>
                                <span class="v-stat-label" id="vStatUnivLabel">Perguruan Tinggi Terdaftar</span>
                            </div>
                        </div>
                        <div class="v-stat-item" id="vStatItemChapters">
                            <div class="v-stat-icon"><i class="fa-solid fa-certificate"></i></div>
                            <div class="v-stat-content">
                                <span class="v-stat-num" id="vStatChaptersNum"><?php echo esc_html( $acad_stats['str'] ); ?></span>
                                <span class="v-stat-label" id="vStatChaptersLabel">CSIRT Berstatus STR BSSN</span>
                            </div>
                        </div>
                        <div class="v-stat-item" id="vStatItemRegions">
                            <div class="v-stat-icon"><i class="fa-solid fa-map-location-dot"></i></div>
                            <div class="v-stat-content">
                                <span class="v-stat-num" id="vStatRegionsNum">5</span>
                                <span class="v-stat-label" id="vStatRegionsLabel">Wilayah Terkoneksi Nasional</span>
                            </div>
                        </div>
                    </div>

                    <div class="network-cta-wrap">
                        <a href="<?php echo esc_url( home_url( '/direktori-kampus/' ) ); ?>" data-base-url="<?php echo esc_url( home_url( '/direktori-kampus/' ) ); ?>" class="network-view-map-btn" id="btnExploreDirectory">
                            <span>JELAJAHI DIREKTORI KAMPUS</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Center Column: Realistic Indonesia Map with Network Arcs -->
                <div class="network-col-map">
                        <?php 
                        $map_svg_file = get_stylesheet_directory() . '/assets/images/realistic_indonesia_map.svg';
                        if ( file_exists( $map_svg_file ) ) {
                            include $map_svg_file;
                        }
                        ?>

                        <!-- Bottom Legend matching Active / Developing CSIRT status -->
                        <div class="network-map-legend">
                            <div class="n-legend-item">
                                <span class="n-dot dot-univ" style="background:#10B981;border-color:#059669;"></span>
                                <span>CSIRT Aktif (<?php echo esc_html( $acad_stats['str'] ); ?> Kampus STR BSSN)</span>
                            </div>
                            <div class="n-legend-item">
                                <span class="n-dot" style="background:#F59E0B;border: 1.5px solid #D97706;border-radius:50%;width:10px;height:10px;display:inline-block;"></span>
                                <span>Proses TTIS (<?php echo esc_html( $acad_stats['dev'] ); ?> Kampus)</span>
                            </div>
                            <div class="n-legend-item">
                                <span class="n-dot dot-hub"></span>
                                <span>Simpul Koordinasi Wilayah</span>
                            </div>
                            <div class="n-legend-item">
                                <span class="n-dot dot-partner" style="background:#38BDF8;"></span>
                                <span>Jejaring Resmi BSSN</span>
                            </div>
                        </div>

                        <!-- Floating Tooltip on Map -->
                        <div class="network-map-tooltip" id="networkMapTooltip" style="display: none;">
                            <div class="n-tt-title" id="nTooltipTitle">Wilayah Jawa &amp; DIY</div>
                            <div class="n-tt-desc" id="nTooltipDesc">24+ Kampus Terhubung • UGM, UK Maranatha, UMY, UI, ITS</div>
                        </div>
                    </div>

                                        <!-- Right Column: Vertical Region Selector Cards (Matching Campus Directory: Semua, Jawa, Sumatera) -->
                    <div class="network-col-selectors">
                        <button type="button" class="region-select-card active" data-region="all" onclick="activateRegion('all')" title="Tampilkan Semua Wilayah (55 Kampus Terverifikasi)">
                            <div class="region-card-icon"><i class="fa-solid fa-globe"></i></div>
                            <div class="region-card-info">
                                <span class="region-card-name">Semua Wilayah</span>
                                <span class="region-card-meta" style="font-size: 0.72rem; color: #94A3B8; font-weight: 500;">55 Kampus (44 STR)</span>
                            </div>
                        </button>

                        <button type="button" class="region-select-card" data-region="jawa" onclick="activateRegion('jawa')" title="Wilayah Jawa & DIY (40 Kampus Terdaftar, 32 STR BSSN)">
                            <div class="region-card-icon">
                                <svg viewBox="0 0 24 24" class="mini-island-svg"><path d="M2 13 L7 12 L13 13 L19 15 L22 16 L19 17 L14 16 L8 15 L2 14 Z" fill="currentColor"/></svg>
                            </div>
                            <div class="region-card-info">
                                <span class="region-card-name">Jawa &amp; DIY</span>
                                <span class="region-card-meta" style="font-size: 0.72rem; color: #94A3B8; font-weight: 500;">40 Kampus (32 STR)</span>
                            </div>
                        </button>

                        <button type="button" class="region-select-card" data-region="sumatera" onclick="activateRegion('sumatera')" title="Wilayah Sumatera (10 Kampus Terdaftar, 9 STR BSSN)">
                            <div class="region-card-icon">
                                <svg viewBox="0 0 24 24" class="mini-island-svg"><path d="M5 2 L9 5 L11 10 L15 16 L18 21 L16 22 L13 18 L9 13 L6 8 L4 4 Z" fill="currentColor"/></svg>
                            </div>
                            <div class="region-card-info">
                                <span class="region-card-name">Sumatera</span>
                                <span class="region-card-meta" style="font-size: 0.72rem; color: #94A3B8; font-weight: 500;">10 Kampus (9 STR)</span>
                            </div>
                        </button>

                        <button type="button" class="region-select-card" data-region="kalimantan" onclick="activateRegion('kalimantan')" title="Wilayah Kalimantan (2 Kampus Terdaftar, 1 STR BSSN)">
                            <div class="region-card-icon"><i class="fa-solid fa-mountain" style="font-size:0.95rem;color:#0D9488;"></i></div>
                            <div class="region-card-info">
                                <span class="region-card-name">Kalimantan</span>
                                <span class="region-card-meta" style="font-size: 0.72rem; color: #94A3B8; font-weight: 500;">2 Kampus (1 STR)</span>
                            </div>
                        </button>

                        <button type="button" class="region-select-card" data-region="sulawesi" onclick="activateRegion('sulawesi')" title="Wilayah Sulawesi (2 Kampus Terdaftar, 1 STR BSSN)">
                            <div class="region-card-icon"><i class="fa-solid fa-water" style="font-size:0.95rem;color:#0D9488;"></i></div>
                            <div class="region-card-info">
                                <span class="region-card-name">Sulawesi</span>
                                <span class="region-card-meta" style="font-size: 0.72rem; color: #94A3B8; font-weight: 500;">2 Kampus (1 STR)</span>
                            </div>
                        </button>

                        <button type="button" class="region-select-card" data-region="bali-nusra" onclick="activateRegion('bali-nusra')" title="Wilayah Bali & Nusa Tenggara (1 Kampus STR BSSN)">
                            <div class="region-card-icon"><i class="fa-solid fa-umbrella-beach" style="font-size:0.95rem;color:#0D9488;"></i></div>
                            <div class="region-card-info">
                                <span class="region-card-name">Bali &amp; Nusra</span>
                                <span class="region-card-meta" style="font-size: 0.72rem; color: #94A3B8; font-weight: 500;">1 Kampus (1 STR)</span>
                            </div>
                        </button></div>
                </div>

            <!-- =================================================================
                 Why Establish a Campus CSIRT? / Mengapa Membangun CSIRT Kampus?
                 ================================================================= -->
            <?php get_template_part( 'inc/why-campus-csirt' ); ?>
            </div>
    </section>

    <!-- ==========================================================================
         Section 3: What We Do - 5 Pilar Ekosistem Komunitas Sesuai Brief (Services)
         ========================================================================== -->
    <section class="acad-core-pillars-section" id="services">
        <span id="pillars" style="position: absolute; top: -85px; width: 0; height: 0; pointer-events: none; overflow: hidden; display: block;"></span>
        <span id="capability" style="position: absolute; top: -85px; width: 0; height: 0; pointer-events: none; overflow: hidden; display: block;"></span>
        <div class="container">
            <div class="services-header-center">
                <div class="services-header-info">
                    <h2 class="services-section-title" data-lang-id="Layanan ACAD-CSIRT" data-lang-en="ACAD CSIRT Services">Layanan ACAD-CSIRT</h2>
                    <p class="services-section-desc" data-lang-id="Konsorsium keamanan siber akademis yang memajukan pertahanan aktif, mengembangkan talenta keamanan siber, dan mendorong riset serta inovasi kolaboratif." data-lang-en="An academic cybersecurity consortium advancing active defense, developing cybersecurity talent, and driving collaborative research and innovation.">
                        Konsorsium keamanan siber akademis yang memajukan pertahanan aktif, mengembangkan talenta keamanan siber, dan mendorong riset serta inovasi kolaboratif.
                    </p>
                </div>
            </div>

            <div class="core-pillars-grid four-pillars">
                <!-- 1. ASOC -->
                <div class="core-pillar-card" style="--pillar-accent: #38BDF8;">
                    <div class="pillar-card-image-wrap">
                        <img src="<?php echo esc_url( acadcsirt_asset_url( 'service-asoc-operations-center.png' ) ); ?>" alt="ASOC - Integrated Academic Security Operations Center" class="pillar-card-img" loading="lazy" />
                    </div>
                    <div class="pillar-card-badge"><i class="fa-solid fa-network-wired"></i> PILAR 1</div>
                    <h3 class="pillar-card-title">ASOC</h3>
                    <p class="pillar-card-desc" data-lang-id="Layanan Academic Security Operations Center terintegrasi untuk pemantauan lalu lintas siber 24/7, deteksi dini anomali jaringan, dan respons aktif pertahanan kampus yang telah melayani operasional SOC di 6 perguruan tinggi." data-lang-en="Integrated Academic Security Operations Center providing 24/7 continuous network monitoring, early anomaly detection, and proactive campus cyber defense, with experience serving SOC operations across 6 universities.">
                        Layanan Academic Security Operations Center terintegrasi untuk pemantauan lalu lintas siber 24/7, deteksi dini anomali jaringan, dan respons aktif pertahanan kampus yang telah melayani operasional SOC di 6 perguruan tinggi.
                    </p>
                    <ul class="pillar-feature-list">
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Telah Melayani Operasional SOC di 6 Kampus" data-lang-en="Served SOC Operations for 6 Universities">Telah Melayani Operasional SOC di 6 Kampus</span></li>
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="24/7 Continuous Threat Monitoring" data-lang-en="24/7 Continuous Threat Monitoring">24/7 Continuous Threat Monitoring</span></li>
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Jaringan Sensor Honeynet Kampus" data-lang-en="Campus Distributed Honeynet Sensors">Jaringan Sensor Honeynet Kampus</span></li>
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Blueprint SOC Modular Pendidikan Tinggi" data-lang-en="Higher-Ed Modular SOC Blueprint">Blueprint SOC Modular Pendidikan Tinggi</span></li>
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Threat Hunting &amp; Log Analytics" data-lang-en="Threat Hunting &amp; Log Analytics">Threat Hunting &amp; Log Analytics</span></li>
                    </ul>
                    <a href="https://asoc.acad-csirt.org/" target="_blank" rel="noopener noreferrer" class="pillar-card-action-link" data-lang-id="View site &lt;i class=&quot;fa-solid fa-arrow-up-right-from-square&quot;&gt;&lt;/i&gt;" data-lang-en="View site &lt;i class=&quot;fa-solid fa-arrow-up-right-from-square&quot;&gt;&lt;/i&gt;">
                        <span>View site</span> <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>
                </div>

                <!-- 2. COORDINATING CENTER -->
                <div class="core-pillar-card" style="--pillar-accent: #EF4444;">
                    <div class="pillar-card-image-wrap">
                        <img src="<?php echo esc_url( acadcsirt_asset_url( 'service-coordinating-center.png' ) ); ?>" alt="Coordinating Center - Incident Response Coordination" class="pillar-card-img" loading="lazy" />
                    </div>
                    <div class="pillar-card-badge"><i class="fa-solid fa-shield-virus"></i> PILAR 2</div>
                    <h3 class="pillar-card-title">COORDINATING CENTER</h3>
                    <p class="pillar-card-desc" data-lang-id="Pusat komando dan koordinasi tanggap darurat saat universitas mengalami insiden siber aktif, serangan ransomware, defacement, serta eskalasi penanganan nasional." data-lang-en="Emergency response coordination and direct technical assistance when universities experience active cyber incidents, ransomware, or web defacement.">
                        Pusat komando dan koordinasi tanggap darurat saat universitas mengalami insiden siber aktif, serangan ransomware, defacement, serta eskalasi penanganan nasional.
                    </p>
                    <ul class="pillar-feature-list">
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Triage Insiden Siber Cepat" data-lang-en="Rapid Cyber Incident Triage">Triage Insiden Siber Cepat</span></li>
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Isolasi Subnet &amp; Pemutusan C2" data-lang-en="Subnet Isolation &amp; C2 Severance">Isolasi Subnet &amp; Pemutusan C2</span></li>
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Preservasi Bukti Digital Forensik" data-lang-en="Digital Forensics Evidence Preservation">Preservasi Bukti Digital Forensik</span></li>
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Koordinasi Eskalasi Sektoral BSSN" data-lang-en="BSSN Sectoral Escalation Handling">Koordinasi Eskalasi Sektoral BSSN</span></li>
                    </ul>
                </div>

                <!-- 3. ADVISORIES -->
                <div class="core-pillar-card" style="--pillar-accent: #F59E0B;">
                    <div class="pillar-card-image-wrap">
                        <img src="<?php echo esc_url( acadcsirt_asset_url( 'service-advisories.png' ) ); ?>" alt="Advisories - Threat Intelligence &amp; Bulletins" class="pillar-card-img" loading="lazy" />
                    </div>
                    <div class="pillar-card-badge"><i class="fa-solid fa-bullhorn"></i> PILAR 3</div>
                    <h3 class="pillar-card-title">ADVISORIES</h3>
                    <p class="pillar-card-desc" data-lang-id="Penerbitan buletin kerentanan berkala, peringatan dini ancaman zero-day, pertukaran intelijen ancaman siber (MISP), serta panduan mitigasi kepatuhan keamanan." data-lang-en="Publication of timely vulnerability bulletins, early threat advisories, cyber threat intelligence sharing via MISP, and regulatory compliance guidelines.">
                        Penerbitan buletin kerentanan berkala, peringatan dini ancaman zero-day, pertukaran intelijen ancaman siber (MISP), serta panduan mitigasi kepatuhan keamanan.
                    </p>
                    <ul class="pillar-feature-list">
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Buletin Kerentanan &amp; Threat Advisories" data-lang-en="Threat Bulletins &amp; Vulnerability Advisories">Buletin Kerentanan &amp; Threat Advisories</span></li>
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Threat Intelligence Feed &amp; MISP Sharing" data-lang-en="Threat Intelligence Feed &amp; MISP Sharing">Threat Intelligence Feed &amp; MISP Sharing</span></li>
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Panduan Standardisasi SOP Keamanan" data-lang-en="Standard Operating Procedure Guidelines">Panduan Standardisasi SOP Keamanan</span></li>
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Edukasi &amp; Sosialisasi Sivitas Kampus" data-lang-en="Academic Community Security Awareness">Edukasi &amp; Sosialisasi Sivitas Kampus</span></li>
                    </ul>
                </div>

                <!-- 4. SECURITY ASSESMENT -->
                <div class="core-pillar-card" style="--pillar-accent: #10B981;">
                    <div class="pillar-card-image-wrap">
                        <img src="<?php echo esc_url( acadcsirt_asset_url( 'service-security-assessment.jpg' ) . '?v=' . $asset_ver ); ?>" alt="Security Assessment - Vulnerability Assessment &amp; Pentest" class="pillar-card-img" loading="lazy" />
                    </div>
                    <div class="pillar-card-badge"><i class="fa-solid fa-clipboard-check"></i> PILAR 4</div>
                    <h3 class="pillar-card-title">SECURITY ASSESMENT</h3>
                    <p class="pillar-card-desc" data-lang-id="Layanan evaluasi komprehensif uji penetrasi (pentest), asesmen kerentanan sistem akademik dan website kampus, audit konfigurasi, serta rekomendasi hardening pertahanan siber." data-lang-en="Comprehensive security evaluation including penetration testing, vulnerability assessment of academic systems, configuration audits, and technical posture hardening.">
                        Layanan evaluasi komprehensif uji penetrasi (pentest), asesmen kerentanan sistem akademik dan website kampus, audit konfigurasi, serta rekomendasi hardening pertahanan siber.
                    </p>
                    <ul class="pillar-feature-list">
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Vulnerability Assessment &amp; Pentest (VAPT)" data-lang-en="Vulnerability Assessment &amp; Pentest (VAPT)">Vulnerability Assessment &amp; Pentest (VAPT)</span></li>
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Audit Keamanan Aplikasi &amp; Web Kampus" data-lang-en="Campus Web &amp; Application Security Audits">Audit Keamanan Aplikasi &amp; Web Kampus</span></li>
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Review Konfigurasi &amp; Hardening Server" data-lang-en="Server Hardening &amp; Configuration Review">Review Konfigurasi &amp; Hardening Server</span></li>
                        <li><i class="fa-solid fa-check"></i> <span data-lang-id="Laporan Remediasi &amp; Rekomendasi Mitigasi" data-lang-en="Remediation Reports &amp; Actionable Guidance">Laporan Remediasi &amp; Rekomendasi Mitigasi</span></li>
                    </ul>
                </div>
            </div>

            <!-- Action CTA: Discover More (Placed Below the Pillars) -->
            <div class="services-discover-wrap">
                <a href="<?php echo esc_url( home_url( '/services/?view=detail' ) ); ?>" class="services-discover-more-btn" data-lang-id="&lt;i class=&quot;fa-solid fa-compass&quot;&gt;&lt;/i&gt; Discover More Pilar Layanan &lt;span class=&quot;discover-btn-arrow&quot;&gt;&lt;i class=&quot;fa-solid fa-arrow-right&quot;&gt;&lt;/i&gt;&lt;/span&gt;" data-lang-en="&lt;i class=&quot;fa-solid fa-compass&quot;&gt;&lt;/i&gt; Discover More &lt;span class=&quot;discover-btn-arrow&quot;&gt;&lt;i class=&quot;fa-solid fa-arrow-right&quot;&gt;&lt;/i&gt;&lt;/span&gt;">
                    <i class="fa-solid fa-compass"></i>
                    <span>Discover More</span>
                    <span class="discover-btn-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                </a>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Section 5: Alur Tanggap Insiden Resmi (#incident & #workflow)
         ========================================================================== -->
    <section class="acad-workflow-section" id="incident">
        <span id="workflow" style="position: absolute; top: -85px; width: 0; height: 0; pointer-events: none; overflow: hidden; display: block;"></span>
        <div class="container">
            <div class="section-header-block">
                <h2 data-lang-id="Di Balik Tanggap Insiden Siber ACAD-CSIRT" data-lang-en="Inside ACAD-CSIRT’s Cyber Incident Response">Inside ACAD-CSIRT’s Cyber Incident Response</h2>
                <p data-lang-id="Alur kerja respons yang transparan dan terukur bagi tim IT perguruan tinggi—mulai dari peringatan awal kompromi hingga isolasi, pemulihan, dan evaluasi pembelajaran." data-lang-en="A transparent, measurable response workflow for university IT teams—from the first warning of compromise through containment, recovery, and lessons learned.">A transparent, measurable response workflow for university IT teams—from the first warning of compromise through containment, recovery, and lessons learned.</p>
            </div>

            <div class="workflow-steps-grid">
                <!-- Step 1 -->
                <div class="workflow-card">
                    <div class="step-indicator">
                        <span class="step-num">01</span>
                    </div>
                    <h4>Pelaporan &amp; Verifikasi Awal</h4>
                    <p>Pengelola IT universitas mengirimkan notifikasi insiden melalui hotline darurat, email PGP, atau formulir online. Tim triage melakukan verifikasi keparahan dalam waktu &lt; 15 menit.</p>
                </div>

                <!-- Step 2 -->
                <div class="workflow-card">
                    <div class="step-indicator">
                        <span class="step-num">02</span>
                    </div>
                    <h4>Isolasi &amp; Preservasi Bukti</h4>
                    <p>Panduan teknis langsung untuk memutus komunikasi Command &amp; Control (C2) peretas, isolasi subnet terdampak, serta pengambilan snapshot memori dan log server untuk kebutuhan forensik.</p>
                </div>

                <!-- Step 3 -->
                <div class="workflow-card">
                    <div class="step-indicator">
                        <span class="step-num">03</span>
                    </div>
                    <h4>Remediasi &amp; Pemulihan</h4>
                    <p>Pembersihan artefak malware, penutupan celah keamanan (zero-day/vulnerability patch), verifikasi integritas data akademik, dan restorasi layanan dari cadangan aman (*air-gapped backup*).</p>
                </div>

                <!-- Step 4 -->
                <div class="workflow-card">
                    <div class="step-indicator">
                        <span class="step-num">04</span>
                    </div>
                    <h4>Koordinasi BSSN &amp; Audit</h4>
                    <p>Penyusunan laporan insiden resmi berstandar BSSN, penyebaran IoC pencegahan ke jejaring kampus lain secara terenkripsi, serta evaluasi tata kelola untuk mencegah insiden berulang.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Section 6: Knowledge Hub (#knowledge, #research)
         ========================================================================== -->
    <section class="acad-knowledge-section" id="knowledge">
        <span id="research" style="position: absolute; margin-top: -120px; display: block; visibility: hidden;"></span>
        <div class="container">
            <div class="section-header-block knowledge-header-center">
                <h2 data-lang-id="Pengetahuan" data-lang-en="Knowledge">Pengetahuan</h2>
                <p data-lang-id="Pusat pengembangan kapasitas dan kapabilitas siber perguruan tinggi Indonesia melalui platform edukasi interaktif dan komunitas riset ilmiah kolaboratif." data-lang-en="Advancing higher education cybersecurity capabilities through an interactive learning platform and a collaborative research community.">Advancing higher education cybersecurity capabilities through an interactive learning platform and a collaborative research community.</p>
            </div>

            <div class="knowledge-hub-grid">
                <!-- Card 1: LEARNING -->
                <div class="knowledge-hub-card" role="button" tabindex="0" onclick="window.location.href='<?php echo esc_url( home_url( '/learning/' ) ); ?>';" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();window.location.href='<?php echo esc_url( home_url( '/learning/' ) ); ?>';}">
                    <div class="knowledge-hub-thumb">
                        <img src="<?php echo esc_url( acadcsirt_asset_url( 'knowledge-learning-soc.png' ) . '?v=' . $asset_ver ); ?>" alt="ACAD-CSIRT Learning Platform" class="knowledge-hub-img" loading="lazy" />
                        <span class="knowledge-hub-badge"><i class="fa-solid fa-graduation-cap"></i> <span data-lang-id="LMS Platform" data-lang-en="LMS Platform">LMS Platform</span></span>
                    </div>
                    <div class="knowledge-hub-body">
                        <div>
                            <h3 class="knowledge-hub-title">
                                <span>LEARNING</span>
                            </h3>
                            <p class="knowledge-hub-desc" data-lang-id="Platform Learning Management System (LMS) resmi ACAD-CSIRT Indonesia (https://learn.acad-csirt.org/) yang menyediakan kurikulum modular, modul pelatihan hands-on, simulasi cyber drill, serta sertifikasi pertahanan siber terapan untuk kesiapsiagaan seluruh sivitas akademika perguruan tinggi se-Indonesia." data-lang-en="Official ACAD-CSIRT Indonesia cybersecurity education and learning platform (https://learn.acad-csirt.org/). Providing modular curriculums, hands-on lab training, cyber drill simulations, and applied defense certifications to prepare academic talents across Indonesia.">
                                Platform Learning Management System (LMS) resmi ACAD-CSIRT Indonesia (https://learn.acad-csirt.org/) yang menyediakan kurikulum modular, modul pelatihan hands-on, simulasi cyber drill, serta sertifikasi pertahanan siber terapan untuk kesiapsiagaan seluruh sivitas akademika perguruan tinggi se-Indonesia.
                            </p>
                            <ul class="knowledge-hub-features">
                                <li><i class="fa-solid fa-circle-check"></i> <span data-lang-id="Kurikulum Modular &amp; Hands-on Cyber Range" data-lang-en="Modular Curriculum &amp; Hands-on Cyber Range">Kurikulum Modular &amp; Hands-on Cyber Range</span></li>
                                <li><i class="fa-solid fa-circle-check"></i> <span data-lang-id="Simulasi Cyber Drill &amp; Kesiapsiagaan Insiden Kampus" data-lang-en="Cyber Drill Simulations &amp; Campus Incident Readiness">Simulasi Cyber Drill &amp; Kesiapsiagaan Insiden Kampus</span></li>
                                <li><i class="fa-solid fa-circle-check"></i> <span data-lang-id="Sertifikasi Kompetensi Siber SDM Perguruan Tinggi" data-lang-en="Cyber Competency Certification for Higher Ed Staff">Sertifikasi Kompetensi Siber SDM Perguruan Tinggi</span></li>
                            </ul>
                        </div>
                        <div class="knowledge-hub-footer">
                            <a href="<?php echo esc_url( home_url( '/learning/' ) ); ?>" class="knowledge-btn-cta" onclick="event.stopPropagation();">
                                <span data-lang-id="Details" data-lang-en="Details">Details</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card 2: RESEARCH -->
                <div class="knowledge-hub-card" role="button" tabindex="0" onclick="window.location.href='<?php echo esc_url( home_url( '/riset/' ) ); ?>';" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();window.location.href='<?php echo esc_url( home_url( '/riset/' ) ); ?>';}">
                    <div class="knowledge-hub-thumb">
                        <img src="<?php echo esc_url( acadcsirt_asset_url( 'knowledge-research-collab.jpg' ) ); ?>" alt="ACAD-CSIRT Research Community" class="knowledge-hub-img" loading="lazy" />
                        <span class="knowledge-hub-badge"><i class="fa-solid fa-flask-vial"></i> <span data-lang-id="Research Community" data-lang-en="Research Community">Research Community</span></span>
                    </div>
                    <div class="knowledge-hub-body">
                        <div>
                            <h3 class="knowledge-hub-title">
                                <span>RESEARCH</span>
                            </h3>
                            <p class="knowledge-hub-desc" data-lang-id="Komunitas riset siber kolaboratif perguruan tinggi yang mendedikasikan inovasi untuk penguatan pertahanan digital. Mengintegrasikan telemetri ancaman kampus, pertukaran intelijen CTI, investigasi forensik digital, serta arsitektur honeynet terdistribusi dalam publikasi ilmiah terkini." data-lang-en="Collaborative academic cybersecurity research community dedicated to digital defense innovation. Integrating campus threat telemetry, CTI intelligence exchange, digital forensics investigations, and distributed honeynet architecture into cutting-edge scientific publications.">
                                Komunitas riset siber kolaboratif perguruan tinggi yang mendedikasikan inovasi untuk penguatan pertahanan digital. Mengintegrasikan telemetri ancaman kampus, pertukaran intelijen CTI, investigasi forensik digital, serta arsitektur honeynet terdistribusi dalam publikasi ilmiah terkini.
                            </p>
                            <ul class="knowledge-hub-features">
                                <li><i class="fa-solid fa-circle-check"></i> <span data-lang-id="Kolaborasi Riset Ilmiah Siber Antar Perguruan Tinggi" data-lang-en="Inter-University Collaborative Cyber Research">Kolaborasi Riset Ilmiah Siber Antar Perguruan Tinggi</span></li>
                                <li><i class="fa-solid fa-circle-check"></i> <span data-lang-id="Analisis Ancaman Siber, CTI &amp; Forensik Digital" data-lang-en="Cyber Threat Analysis, CTI &amp; Digital Forensics">Analisis Ancaman Siber, CTI &amp; Forensik Digital</span></li>
                                <li><i class="fa-solid fa-circle-check"></i> <span data-lang-id="Observasi Honeynet Terdistribusi &amp; Publikasi Terbuka" data-lang-en="Distributed Honeynet Telemetry &amp; Open Publications">Observasi Honeynet Terdistribusi &amp; Publikasi Terbuka</span></li>
                            </ul>
                        </div>
                        <div class="knowledge-hub-footer">
                            <a href="<?php echo esc_url( home_url( '/riset/' ) ); ?>" class="knowledge-btn-cta" onclick="event.stopPropagation();">
                                <span data-lang-id="Publications" data-lang-en="Publications">Publications</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

        <!-- ==========================================================================
         Section 4B: Galeri Dokumentasi Kegiatan & Blog Berita Resmi ACAD-CSIRT (Target Nav Blog)
         ========================================================================== -->
    <section class="acad-activities-gallery-section" id="activities" data-section="activities">
        <div class="container">
            <div class="section-header-block">
                <h2>Meningkatkan Ketahanan Siber Akademik</h2>
                <p>Mulai dari implementasi SOC dan respons insiden hingga kolaborasi keamanan siber nasional.</p>
            </div>

            <!-- 4 Featured Activity Cards (Clickable for Full Story) -->
            <div class="activities-grid">
                <div class="activity-card" data-story-id="act-1" role="button" tabindex="0" aria-label="Buka dokumentasi ACAD CSIRT Summit 2025">
                    <div class="activity-img-wrap">
                        <img src="<?php echo esc_url( acadcsirt_asset_url( 'news-munas-maranatha.jpg' ) ); ?>" alt="ACAD CSIRT Summit 2025" loading="lazy" decoding="async">
                        <span class="activity-badge"><i class="fa-solid fa-calendar-check"></i> Konferensi Nasional</span>
                    </div>
                    <div class="activity-content">
                        <h4>ACAD CSIRT Summit 2025</h4>
                        <p>Konferensi nasional dan pelatihan respons insiden siber pada 10–12 Juli 2025 di Universitas Kristen Maranatha Bandung yang menghadirkan 1.500 praktisi, BSSN, dan perguruan tinggi.</p>
                        <span class="activity-click-hint">Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i></span>
                    </div>
                </div>

                <div class="activity-card" data-story-id="act-2" role="button" tabindex="0" aria-label="Buka dokumentasi Pertemuan Pimpinan CSIRT & Forum Rektorat">
                    <div class="activity-img-wrap">
                        <img src="<?php echo esc_url( acadcsirt_asset_url( 'kegiatan-summit-delegates.png' ) ); ?>" alt="Forum Rektorat & CSIRT" loading="lazy" decoding="async">
                        <span class="activity-badge"><i class="fa-solid fa-handshake"></i> Forum Nasional</span>
                    </div>
                    <div class="activity-content">
                        <h4>Pertemuan Pimpinan CSIRT & Forum Rektorat</h4>
                        <p>Musyawarah kerja pimpinan universitas dalam menyatukan protokol pertahanan siber dan kepatuhan UU No. 27/2022 tentang Pelindungan Data Pribadi.</p>
                        <span class="activity-click-hint">Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i></span>
                    </div>
                </div>

                <div class="activity-card" data-story-id="act-3" role="button" tabindex="0" aria-label="Buka dokumentasi Perumusan Standarisasi Lab Forensik Siber">
                    <div class="activity-img-wrap">
                        <img src="<?php echo esc_url( acadcsirt_asset_url( 'kegiatan-soc-lab.png' ) ); ?>" alt="Lab Siber Kampus" loading="lazy" decoding="async">
                        <span class="activity-badge"><i class="fa-solid fa-flask-vial"></i> Riset & Forensik</span>
                    </div>
                    <div class="activity-content">
                        <h4>Perumusan Standarisasi Lab Forensik Siber</h4>
                        <p>Penyusunan kerangka kerja laboratorium siber bersama akademisi untuk mitigasi zero-day attack dan pelindungan repositori riset perguruan tinggi.</p>
                        <span class="activity-click-hint">Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i></span>
                    </div>
                </div>

                <div class="activity-card" data-story-id="act-4" role="button" tabindex="0" aria-label="Buka dokumentasi Konsolidasi Kesiapsiagaan Siber Pendidikan Tinggi">
                    <div class="activity-img-wrap">
                        <img src="<?php echo esc_url( acadcsirt_asset_url( 'kegiatan-sambutan-pimpinan.png' ) ); ?>" alt="Arahan Pimpinan Konsorsium" loading="lazy" decoding="async">
                        <span class="activity-badge"><i class="fa-solid fa-award"></i> Pembinaan BSSN</span>
                    </div>
                    <div class="activity-content">
                        <h4>Konsolidasi Kesiapsiagaan Siber Pendidikan Tinggi</h4>
                        <p>Sosialisasi Peraturan BSSN No. 10/2020 serta pembinaan sertifikasi Surat Tanda Registrasi (STR) bagi tim CSIRT perguruan tinggi negeri dan swasta.</p>
                        <span class="activity-click-hint">Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i></span>
                    </div>
                </div>
            </div>

            <!-- Direct Blog Feed Container (Displays 3 Initial Posts + Load More) -->
            <div class="acad-blog-direct-section" id="acadBlogDirectSection" data-section="news">
                <span id="blog" style="position: absolute; width: 0; height: 0; pointer-events: none; overflow: hidden; display: block;"></span>
                <div class="expand-header-row" id="news" style="scroll-margin-top: 95px;">
                    <div class="expand-header-left">
                        <h3 class="expand-heading">Berita &amp; Pengumuman Resmi ACAD-CSIRT</h3>
                        <p class="expand-desc">Informasi terbaru, wawasan keamanan siber, kegiatan, dan pengumuman resmi dari ACAD-CSIRT.</p>
                    </div>
                </div>

                <!-- Upcoming Event Announcement Banner: Munas III ACAD CSIRT 2026 Jakarta (Image 2) -->
                <div class="event-announcement-wrapper">
                    <a href="<?php echo esc_url( home_url( '/munas-iii-acad-csirt-2026/' ) ); ?>" class="event-announcement-card" data-story-id="post-4137" aria-label="Pengumuman Acara Mendatang: Munas III ACAD CSIRT 2026 Jakarta">
                        <div class="announcement-date-badge">
                            <span class="date-badge-day">30</span>
                            <span class="date-badge-month">NOV</span>
                        </div>
                        <div class="announcement-poster-preview" onclick="event.preventDefault(); event.stopPropagation(); __openMunasPosterModal();" title="Perbesar Flyer / Poster Resmi Munas III">
                            <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/poster-munas-acadcsirt-2026.jpg' ); ?>" alt="Flyer Poster Resmi Munas III ACAD CSIRT 2026" class="announcement-poster-thumb-img" loading="lazy" />
                            <span class="announcement-poster-zoom-pill"><i class="fa-solid fa-magnifying-glass-plus"></i> <span data-lang-id="Flyer" data-lang-en="Flyer">Flyer</span></span>
                        </div>
                        <div class="announcement-content">
                            <span class="announcement-kicker">
                                <i class="fa-solid fa-calendar-check"></i> <span data-lang-id="Acara Mendatang" data-lang-en="Upcoming Event">Acara Mendatang</span>
                            </span>
                            <h4 class="announcement-title" data-lang-id="Munas III ACAD CSIRT 2026 Jakarta: Sinergi Pentahelix untuk Ketahanan Siber Berbasis AI" data-lang-en="MUNAS III ACAD CSIRT 2026 Jakarta: Pentahelix Synergy for AI-Driven Cyber Resilience">Munas III ACAD CSIRT 2026 Jakarta: Sinergi Pentahelix untuk Ketahanan Siber Berbasis AI</h4>
                            <div class="announcement-meta-date">
                                <i class="fa-regular fa-calendar"></i> <span data-lang-id="Senin, 30 November 2026" data-lang-en="Monday, November 30, 2026">Senin, 30 November 2026</span> &bull; <i class="fa-solid fa-location-dot"></i> <span data-lang-id="Mabes TNI Cilangkap, Jakarta" data-lang-en="TNI Headquarters Cilangkap, Jakarta">Mabes TNI Cilangkap, Jakarta</span>
                            </div>
                        </div>
                        <div class="announcement-action">
                            <button type="button" class="announcement-flyer-btn" onclick="event.preventDefault(); event.stopPropagation(); __openMunasPosterModal();" title="Lihat Flyer / Poster Resmi Munas III">
                                <i class="fa-solid fa-file-image"></i>
                                <span data-lang-id="Lihat Poster" data-lang-en="View Poster">Lihat Poster</span>
                            </button>
                            <span class="announcement-cta-btn">
                                <span data-lang-id="Lihat Detail" data-lang-en="View Details">Lihat Detail</span> <i class="fa-solid fa-arrow-right"></i>
                            </span>
                        </div>
                    </a>
                </div>

                <!-- Category Filter Pills (Full filtering available on /blog/ archive) -->
                <div class="blog-filter-pills" id="blogFilterPills" style="display: none;">
                    <button type="button" class="blog-filter-pill active" data-filter="all">Semua (14)</button>
                    <button type="button" class="blog-filter-pill" data-filter="event">Munas & Event</button>
                    <button type="button" class="blog-filter-pill" data-filter="partnership">Kemitraan & BSSN</button>
                    <button type="button" class="blog-filter-pill" data-filter="tech">Riset & Teknologi</button>
                    <button type="button" class="blog-filter-pill" data-filter="general">Warta Kampus</button>
                </div>

                <!-- 3 Featured News Posts Grid (Additional posts accessible via Discover More) -->
                <div class="expanded-posts-grid" id="expandedPostsGrid">

    <article class="acad-blog-card" data-filter-group="event" data-story-id="post-4109" role="button" tabindex="0" aria-label="Buka warta Partisipasi ACAD-CSIRT dalam Munas APTIKOM 2026">
        <div class="blog-card-thumb">
            <img src="<?php echo esc_url( acadcsirt_asset_url( 'news-munas-aptikom-2026.jpg' ) ); ?>" alt="Partisipasi ACAD-CSIRT dalam Munas APTIKOM 2026" loading="lazy">
            <span class="blog-card-cat-pill">Munas &amp; Event</span>
        </div>
        <div class="blog-card-body">
            <div class="blog-card-meta">
                <span class="blog-meta-date"><i class="fa-regular fa-calendar"></i> 08 Oktober 2026</span>
                <span class="blog-meta-source"><i class="fa-solid fa-shield-halved"></i> ACAD-CSIRT</span>
            </div>
            <h4 class="blog-card-title">Partisipasi ACAD-CSIRT dalam Munas APTIKOM 2026</h4>
            <p class="blog-card-excerpt">Sebagai bagian dari partisipasi aktifnya dalam Musyawarah Nasional (MUNAS) VII APTIKOM 2026 di Universitas Atma Jaya Yogyakarta, ACAD-CSIRT Indonesia memperkuat kapabilitas pertahanan siber nasional melalui ACAD CSIRT Learning Platform dan Academy SOC (ASOC)...</p>
            <div class="blog-card-action">
                <span class="blog-read-btn">
                    <span>Baca Seluruh Berita</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </span>
            </div>
        </div>
    </article>
    <article class="acad-blog-card" data-filter-group="event" data-story-id="post-141" role="button" tabindex="0" aria-label="Buka warta Melampaui Perangkat Teknis: Membangun Ketahanan Nasional Melalui Layanan Keamanan Terkelola &amp; Pertahanan Akademik">
        <div class="blog-card-thumb">
            <img src="<?php echo esc_url( acadcsirt_asset_url( 'news-indosat-gathering.jpg' ) ); ?>" alt="Melampaui Perangkat Teknis: Membangun Ketahanan Nasional Melalui Layanan Keamanan Terkelola &amp; Pertahanan Akademik" loading="lazy">
            <span class="blog-card-cat-pill">Event, Kemitraan</span>
        </div>
        <div class="blog-card-body">
            <div class="blog-card-meta">
                <span class="blog-meta-date"><i class="fa-regular fa-calendar"></i> 18 April 2026</span>
                <span class="blog-meta-source"><i class="fa-solid fa-shield-halved"></i> ACAD-CSIRT</span>
            </div>
            <h4 class="blog-card-title">Melampaui Perangkat Teknis: Membangun Ketahanan Nasional Melalui Layanan Keamanan Terkelola &amp; Pertahanan Akademik</h4>
            <p class="blog-card-excerpt">Pada 15 April 2026, Indosat Business bersama ACAD-CSIRT menyelenggarakan Cybersecurity Customer Gathering tingkat tinggi guna menjembatani fragmentasi perangkat siber...</p>
            <div class="blog-card-action">
                <span class="blog-read-btn">
                    <span>Baca Seluruh Berita</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </span>
            </div>
        </div>
    </article>
    <article class="acad-blog-card" data-filter-group="partnership" data-story-id="post-4133" role="button" tabindex="0" aria-label="Buka warta Signing MoU ACAD-CSIRT dan Infoguard di BSSN: Penguatan Layanan SOC &amp; Penanganan Insiden Siber Perguruan Tinggi">
        <div class="blog-card-thumb">
            <img src="<?php echo esc_url( acadcsirt_asset_url( 'news-mou-bssn-infoguard.jpg' ) ); ?>" alt="Signing MoU ACAD-CSIRT dan Infoguard di BSSN: Penguatan Layanan SOC &amp; Penanganan Insiden Siber Perguruan Tinggi" loading="lazy">
            <span class="blog-card-cat-pill">Kemitraan &amp; BSSN</span>
        </div>
        <div class="blog-card-body">
            <div class="blog-card-meta">
                <span class="blog-meta-date"><i class="fa-regular fa-calendar"></i> 06 Maret 2026</span>
                <span class="blog-meta-source"><i class="fa-solid fa-shield-halved"></i> ACAD-CSIRT</span>
            </div>
            <h4 class="blog-card-title">Signing MoU ACAD-CSIRT dan Infoguard di BSSN: Penguatan Layanan SOC &amp; Penanganan Insiden Siber Perguruan Tinggi</h4>
            <p class="blog-card-excerpt">ACAD-CSIRT dan Infoguard memperkuat komitmen perlindungan sektor pendidikan tinggi di Indonesia melalui penandatanganan Nota Kesepahaman (MoU) di BSSN pada 6 Maret 2026 untuk monitoring SOC...</p>
            <div class="blog-card-action">
                <span class="blog-read-btn">
                    <span>Baca Seluruh Berita</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </span>
            </div>
        </div>
    </article>
    <article class="acad-blog-card" data-filter-group="general" data-story-id="post-108" role="button" tabindex="0" aria-label="Buka warta Web Defacement: Cuma Pamer Hingga Mau Jadi ‘Pahlawan’">
        <div class="blog-card-thumb">
            <img src="<?php echo esc_url( acadcsirt_asset_url( 'news-defacement.jpg' ) ); ?>" alt="Web Defacement: Cuma Pamer Hingga Mau Jadi ‘Pahlawan’" loading="lazy">
            <span class="blog-card-cat-pill">Uncategorized</span>
        </div>
        <div class="blog-card-body">
            <div class="blog-card-meta">
                <span class="blog-meta-date"><i class="fa-regular fa-calendar"></i> 12 Maret 2026</span>
                <span class="blog-meta-source"><i class="fa-solid fa-shield-halved"></i> ACAD-CSIRT</span>
            </div>
            <h4 class="blog-card-title">Web Defacement: Cuma Pamer Hingga Mau Jadi ‘Pahlawan’</h4>
            <p class="blog-card-excerpt">Web Defacement atau biasa disebut Web Gravity adalah sebuah kegiatan hacking yang sangat digemari oleh anak-anak muda saat ini di belahan dunia manapu...</p>
            <div class="blog-card-action">
                <span class="blog-read-btn">
                    <span>Baca Seluruh Berita</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </span>
            </div>
        </div>
    </article>
                </div>

                <!-- Discover More Action Row -->
                <div class="acad-load-more-row" id="acadLoadMoreRow">
                    <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="btn-acad-discover-more" id="btnDiscoverMoreBlog">
                        <i class="fa-solid fa-compass"></i>
                        <span class="btn-discover-more-label" data-lang-id="Temukan Lebih Banyak" data-lang-en="Discover More">Temukan Lebih Banyak</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Fullscreen Immersive Reader View (Satu Layar Penuh)
         ========================================================================== -->
    <div class="acad-fullscreen-reader" id="acadFullscreenReader" aria-hidden="true" role="dialog" aria-modal="true" data-lenis-prevent="true" data-lenis-prevent-wheel="true" data-lenis-prevent-touch="true">
        <!-- Reading Progress Bar at Very Top -->
        <div class="reader-progress-track">
            <div class="reader-progress-fill" id="readerProgressFill"></div>
        </div>

        <!-- Dynamic Island Floating Header Navigation (Exact Same as Home) -->
        <header class="acad-island-navbar reader-island-navbar" id="readerIslandNavbar" role="banner">
            <div class="island-inner">
                <!-- Brand / Identity with Logo Image (Reference Image 1) -->
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="island-brand" title="Beranda Resmi ACAD-CSIRT Indonesia" onclick="if(window.closeFullscreenReader){ window.closeFullscreenReader(); }">
                    <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/acadcsirt-navbar-logo.jpg?v=20260916" alt="ACAD-CSIRT Logo" class="island-brand-img" />
                </a>

                <!-- Right Group: 7 Pillars Nav Links + Action Buttons + Theme Toggle + Close Button -->
                <div class="island-right-group">
                    <nav class="island-nav-menu">
                        <a href="#about" class="island-link" data-target="about" onclick="if(window.closeFullscreenReader){ window.closeFullscreenReader(); }">About</a>
                        <a href="#community" class="island-link" data-target="community" onclick="if(window.closeFullscreenReader){ window.closeFullscreenReader(); }">Community</a>
                        <a href="#services" class="island-link" data-target="services" onclick="if(window.closeFullscreenReader){ window.closeFullscreenReader(); }">Services</a>
                        <a href="#incident" class="island-link" data-target="incident" onclick="if(window.closeFullscreenReader){ window.closeFullscreenReader(); }">Incident Response</a>
                        <a href="#knowledge" class="island-link" data-target="knowledge" onclick="if(window.closeFullscreenReader){ window.closeFullscreenReader(); }">Knowledge</a>
                        <a href="#activities" class="island-link" data-target="activities" onclick="if(window.closeFullscreenReader){ window.closeFullscreenReader(); }">Events</a>
                        <a href="#news" class="island-link active" data-target="news" onclick="if(window.closeFullscreenReader){ window.closeFullscreenReader(); }">News</a>
                    </nav>

                    <div class="island-cta-wrap">
                        <!-- Language Switcher Tab [ ID | EN ] -->
                        <div class="island-lang-tab" id="acadLangTabReader" role="group" aria-label="Ganti Bahasa / Switch Language">
                            <button type="button" class="lang-tab-btn active" data-lang="id" onclick="window.__setAcadLanguage('id')" aria-label="Bahasa Indonesia">ID</button>
                            <button type="button" class="lang-tab-btn" data-lang="en" onclick="window.__setAcadLanguage('en')" aria-label="English">EN</button>
                        </div>

                        <button type="button" class="island-theme-toggle" id="acadReaderThemeToggle" onclick="__toggleAcadTheme()" aria-label="Ganti Tema (Dark/Light)" title="Ganti Mode Tampilan (Dark/Light)">
                            <i class="fa-solid fa-sun icon-sun"></i>
                            <i class="fa-solid fa-moon icon-moon"></i>
                        </button>
                        <button type="button" class="reader-close-circle-btn" id="readerCloseBtn" aria-label="Tutup Berita" title="Kembali ke Beranda" onclick="if(window.closeFullscreenReader){ window.closeFullscreenReader(); }else{ window.location.href='<?php echo esc_url( home_url( '/' ) ); ?>'; }">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                        <button type="button" class="island-mobile-toggle" id="readerMobileToggle" aria-label="Buka Menu">
                            <i class="fa-solid fa-bars"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Drawer Navigation (Synchronized 7 Pillars & CTAs) -->
            <div class="island-mobile-drawer" id="readerMobileDrawer">
                <a href="#about" class="island-drawer-link" data-target="about" onclick="var d=document.getElementById('readerMobileDrawer');if(d)d.classList.remove('open','active');if(window.closeFullscreenReader){ window.closeFullscreenReader(); }">About</a>
                <a href="#community" class="island-drawer-link" data-target="community" onclick="var d=document.getElementById('readerMobileDrawer');if(d)d.classList.remove('open','active');if(window.closeFullscreenReader){ window.closeFullscreenReader(); }">Community</a>
                <a href="#services" class="island-drawer-link" data-target="services" onclick="var d=document.getElementById('readerMobileDrawer');if(d)d.classList.remove('open','active');if(window.closeFullscreenReader){ window.closeFullscreenReader(); }">Services</a>
                <a href="#incident" class="island-drawer-link" data-target="incident" onclick="var d=document.getElementById('readerMobileDrawer');if(d)d.classList.remove('open','active');if(window.closeFullscreenReader){ window.closeFullscreenReader(); }">Incident Response</a>
                <a href="#knowledge" class="island-drawer-link" data-target="knowledge" onclick="var d=document.getElementById('readerMobileDrawer');if(d)d.classList.remove('open','active');if(window.closeFullscreenReader){ window.closeFullscreenReader(); }">Knowledge</a>
                <a href="#activities" class="island-drawer-link" data-target="activities" onclick="var d=document.getElementById('readerMobileDrawer');if(d)d.classList.remove('open','active');if(window.closeFullscreenReader){ window.closeFullscreenReader(); }">Events</a>
                <a href="#news" class="island-drawer-link" data-target="news" onclick="var d=document.getElementById('readerMobileDrawer');if(d)d.classList.remove('open','active');if(window.closeFullscreenReader){ window.closeFullscreenReader(); }">News</a>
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
                    <button type="button" class="island-theme-toggle" id="acadMobileThemeToggleReader" onclick="__toggleAcadTheme()" aria-label="Ganti Tema">
                        <i class="fa-solid fa-sun icon-sun"></i>
                        <i class="fa-solid fa-moon icon-moon"></i>
                    </button>
                </div>
            </div>
        </header>

        <!-- Main Scrollable Article Reading Area -->
        <main class="reader-scroll-container" id="readerScrollContainer" data-lenis-prevent="true" data-lenis-prevent-wheel="true" data-lenis-prevent-touch="true">
            <article class="reader-article-wrapper">
                <!-- Article Header -->
                <header class="reader-article-header">
                    <div class="reader-meta-pills">
                        <span class="reader-cat-badge" id="readerCategoryBadge">Kategori</span>
                        <span class="reader-date-badge" id="readerDateBadge"><i class="fa-regular fa-calendar"></i> 15 September 2026</span>
                        <span class="reader-reading-time-pill" id="readerReadingTime"><i class="fa-regular fa-clock"></i> 3 mnt baca</span>
                    </div>
                    <h1 class="reader-article-title" id="readerArticleTitle">Judul Berita Lengkap</h1>
                    <div class="reader-author-row">
                        <div class="reader-author-avatar"><i class="fa-solid fa-shield-halved"></i></div>
                        <div class="reader-author-info">
                            <span class="reader-author-name" id="readerAuthorName">ACAD-CSIRT Indonesia</span>
                            <span class="reader-author-role">Publikasi Resmi Portal Konsorsium Keamanan Siber</span>
                        </div>
                    </div>
                </header>

                <!-- Featured Hero Image Banner -->
                <div class="reader-hero-media" id="readerHeroMediaWrap">
                    <img src="" alt="" id="readerHeroImg" class="reader-hero-img">
                </div>

                <!-- Article Content Body -->
                <div class="reader-article-body" id="readerArticleBody">
                    <!-- Full formatted article body injected dynamically -->
                </div>

                <!-- Article Actions / Share Bar -->
                <div class="reader-action-toolbar" style="margin-top: 40px; padding: 24px 0; border-top: 1px solid rgba(255,255,255,0.12); display: flex; flex-wrap: wrap; gap: 14px; align-items: center; justify-content: center;">
                    <button type="button" class="btn-reader-close-bottom" onclick="if(window.closeFullscreenReader){ window.closeFullscreenReader(); }" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1); color: #CBD5E1; padding: 10px 22px; border-radius: 9999px; font-weight: 600; font-size: 0.9rem; cursor: pointer;">
                        <i class="fa-solid fa-chevron-left"></i> Kembali ke Beranda
                    </button>
                </div>


            </article>
        </main>
    </div>

    <!-- Complete Stories JSON Data -->
    <script type="application/json" id="acadAllStoriesData">
{"act-1": {"id": "act-1", "title": "ACAD CSIRT Summit 2025", "category": "Konferensi Nasional", "category_slug": "event", "date": "10–12 Juli 2025", "author": "Panitia Penyelenggara ACAD CSIRT & Universitas Kristen Maranatha", "image": "/wp-content/uploads/acadcsirt/news-munas-maranatha.jpg", "excerpt": "Konferensi puncak dan pelatihan kesiapsiagaan siber nasional di Universitas Kristen Maranatha Bandung yang menyinergikan industri, pemerintah (BSSN & Kemendiktisaintek), dan perguruan tinggi.", "content": "
      <p class=\"lead-text\">ACAD CSIRT Summit 2025 merupakan konferensi akbar dan gerakan kolaborasi strategis berskala nasional yang diselenggarakan pada <strong>10–12 Juli 2025</strong> di <strong>Universitas Kristen Maranatha, Bandung, Jawa Barat</strong>. Mengusung tema utama <em>\"Building a Strong National Cyber Resilience Ecosystem through Strategic Collaboration between Industry, Government, and Academia\"</em>, acara ini menyatukan lebih dari 1.500 pemangku kepentingan untuk memperkokoh ekosistem ketahanan siber Indonesia.</p>

      <h3>Tujuan Pokok & Misi Strategis Summit:</h3>
      <ul>
        <li><strong>Sinergi Pentahelix Ketahanan Siber:</strong> Membangun kolaborasi nyata antara industri teknologi terkemuka, kementerian/lembaga negara (BSSN, Kemendiktisaintek, Komdigi), dan perguruan tinggi se-Indonesia dalam menghadapi ancaman siber yang terus berevolusi.</li>
        <li><strong>Akselerasi CSIRT Perguruan Tinggi:</strong> Mendukung penguatan dan pendirian Tim Tanggap Insiden Siber (TTIS/CSIRT) di kampus-kampus sesuai regulasi BSSN No. 10/2020, kepatuhan UU PDP No. 27/2022, serta kerangka regulasi UU ITE (2008–2024).</li>
        <li><strong>Peningkatan Kapabilitas Teknis & Talenta:</strong> Menyelenggarakan pelatihan langsung (hands-on) incident response terstandarisasi, simulasi respons krisis siber, dan babak grand final kompetisi peretasan etis nasional.</li>
        <li><strong>Penandatanganan Nota Kesepahaman (MoU):</strong> Mengukuhkan kemitraan strategis formal antar-institusi dan mitra industri guna pertukaran intelijen ancaman (threat intelligence) dan riset keamanan digital bersama.</li>
      </ul>

      <h3>Rangkaian Agenda 3 Hari:</h3>
      <ul>
        <li><strong>Hari 1 (Kamis, 10 Juli 2025):</strong> <em>Cyber Security Incident Response Training (CSIRT)</em> intensif mencakup framework NIST/SANS/ISO 27035, investigasi telemetri log & malware, serta tabletop simulation, bersamaan dengan Grand Final <em>Cyber Competition</em>.</li>
        <li><strong>Hari 2 (Jumat, 11 Juli 2025):</strong> Konferensi Utama (Keynote Speech BSSN & Kemendiktisaintek, 3 Sesi Panel Pakar Industri, Pengumuman Juara Kompetisi) dilanjutkan 4 Workshop Paralel (Strategi CSIRT Kampus, Hibah Riset Siber, Operasional SOC, dan Sensor Honeypot).</li>
        <li><strong>Hari 3 (Sabtu, 12 Juli 2025):</strong> Penandatanganan MoU Strategis Lintas Sektor serta kunjungan delegasi (Command Center Pemprov Jabar/Kota Bandung, fasilitas Data Center & Internet Exchange, dan laboratorium riset).</li>
      </ul>

      <p>Melalui perhelatan ACAD CSIRT Summit 2025, sektor pendidikan tinggi ditegaskan sebagai benteng krusial pertahanan digital dan pusat inkubasi talenta siber masa depan bangsa.</p>
    ", "link": "https://summit.acad-csirt.org/"}, "act-2": {"id": "act-2", "title": "Pertemuan Pimpinan CSIRT & Forum Rektorat", "category": "Forum Nasional", "category_slug": "event", "date": "Musyawarah Kerja Nasional", "author": "Sekretariat Konsorsium & Presidium Rektorat", "image": "/wp-content/uploads/acadcsirt/kegiatan-summit-delegates.png", "excerpt": "Musyawarah kerja pimpinan universitas dalam menyatukan protokol pertahanan siber dan kepatuhan UU No. 27/2022 tentang Pelindungan Data Pribadi.", "content": "
      <p class=\"lead-text\">Forum Pimpinan CSIRT dan Pertemuan Rektorat Perguruan Tinggi se-Indonesia menjadi pilar strategis dalam menyamakan visi kepemimpinan akademik terhadap ancaman kejahatan siber lintas-wilayah.</p>

      <h3>Hasil Kesepakatan & Agenda Utama:</h3>
      <ul>
        <li><strong>Harmonisasi Regulasi UU PDP:</strong> Penerapan tata kelola perlindungan data pribadi mahasiswa, dosen, dan peneliti sesuai amanat Undang-Undang No. 27/2022.</li>
        <li><strong>Pakta Solidaritas Siber Antar-Kampus:</strong> Komitmen gotong royong di mana kampus dengan kapasitas siber mapan mendampingi institusi yang baru merintis pembentukan CSIRT institusi.</li>
        <li><strong>Alokasi Anggaran Ketahanan TI:</strong> Rekomendasi kepada rektorat untuk menyisihkan minimal 8-10% dari anggaran TI kampus khusus bagi pos ketahanan dan keamanan data sivitas akademika.</li>
      </ul>

      <p>Pertemuan ini dipimpin oleh Ketua Umum ACAD-CSIRT <strong>Prof. Richardus Eko Indrajit</strong> dan dihadiri perwakilan pimpinan dari 74 perguruan tinggi negeri maupun swasta di seluruh nusantara.</p>
    ", "link": "https://acad-csirt.org/"}, "act-3": {"id": "act-3", "title": "Perumusan Standarisasi Lab Forensik Siber", "category": "Riset & Forensik", "category_slug": "tech", "date": "Program Riset Forensik Akademik", "author": "Tim Forensik Digital & Lab Siber Bersama", "image": "/wp-content/uploads/acadcsirt/kegiatan-soc-lab.png", "excerpt": "Penyusunan kerangka kerja laboratorium siber bersama akademisi untuk mitigasi zero-day attack dan pelindungan repositori riset perguruan tinggi.", "content": "
      <p class=\"lead-text\">Laboratorium Forensik Digital merupakan garis pertahanan krusial untuk mengungkap jejak eksfiltrasi data, menganalisis payload malware, serta menjaga keabsahan alat bukti digital secara legal.</p>

      <h3>Komponen Standarisasi Laboratorium:</h3>
      <ul>
        <li><strong>Chain of Custody Standar ISO/IEC 27037:</strong> Penanganan barang bukti elektronik agar sah secara yuridis saat eskalasi ke ranah penegakan hukum.</li>
        <li><strong>Reverse Engineering Malware Lingkungan Kampus:</strong> Analisis mendalam terhadap ransomware, trojan perbankan, dan skrip phishing yang menargetkan portal jurnal ilmiah kampus.</li>
        <li><strong>Perlindungan Hak Cipta & Repositori Paten:</strong> Penguatan perimeter proteksi terhadap server repositori riset universitas dari spionase data akademik internasional.</li>
      </ul>

      <p>Laboratorium ini dioperasikan dengan dukungan infrastruktur riset bersama dan kerja sama internasional bersama CERT regional Asia Pasifik.</p>
    ", "link": "https://acad-csirt.org/"}, "act-4": {"id": "act-4", "title": "Konsolidasi Kesiapsiagaan Siber Pendidikan Tinggi", "category": "Pembinaan BSSN", "category_slug": "partnership", "date": "Koordinasi Badan Siber dan Sandi Negara", "author": "Direktorat Keamanan Siber Pembangunan Manusia BSSN", "image": "/wp-content/uploads/acadcsirt/kegiatan-sambutan-pimpinan.png", "excerpt": "Sosialisasi Peraturan BSSN No. 10/2020 serta pembinaan sertifikasi Surat Tanda Registrasi (STR) bagi tim CSIRT perguruan tinggi negeri dan swasta.", "content": "
      <p class=\"lead-text\">Konsolidasi terpadu bersama Badan Siber dan Sandi Negara (BSSN) untuk mempercepat akselerasi registrasi Tim Tanggap Insiden Siber (TTIS/CSIRT) di sektor pendidikan tinggi Indonesia.</p>

      <h3>Poin Pokok Pembinaan:</h3>
      <ul>
        <li><strong>Sosialisasi Peraturan BSSN No. 10/2020:</strong> Panduan teknis tata laksana pembentukan CSIRT sektoral dan institusi secara sah.</li>
        <li><strong>Penyusunan Tata Kelola &amp; Profil CSIRT:</strong> Pendampingan teknis dalam merumuskan mandat institusi, konstituensi, keselarasan UU PDP &amp; UU ITE, kebijakan respon insiden, dan tata kelola keamanan informasi.</li>
        <li><strong>Sertifikasi Surat Tanda Registrasi (STR):</strong> Peninjauan langsung kesiapan teknis kampus penerima STR seperti UGM, UK Maranatha, UMY, dan universitas anggota konsorsium lainnya.</li>
      </ul>

      <p>Dukungan penuh dari pimpinan BSSN memastikan bahwa ACAD-CSIRT diakui sebagai wadah koordinasi resmi dalam ekosistem pertahanan siber nasional Republik Indonesia.</p>
    ", "link": "https://acad-csirt.org/"}, "post-141": {"id": "post-141", "title": "Melampaui Perangkat Teknis: Membangun Ketahanan Nasional Melalui Layanan Keamanan Terkelola & Pertahanan Akademik", "category": "Event, Kemitraan", "category_slug": "event", "date": "18 April 2026", "author": "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)", "image": "/wp-content/uploads/acadcsirt/news-indosat-gathering.jpg", "excerpt": "Pada 15 April 2026, Indosat Business bersama ACAD-CSIRT menyelenggarakan Cybersecurity Customer Gathering tingkat tinggi guna menjembatani fragmentasi perangkat siber melalui operasional terkelola berbasis pakar.", "content": "
<p class=\"lead-text\">Pada 15 April 2026, Indosat Business menyelenggarakan Cybersecurity Customer Gathering tingkat tinggi untuk merespons realitas geopolitik dan industri: Indonesia saat ini menempati peringkat ke-8 dunia dalam kasus kebocoran data. Di tengah maraknya serangan siber berbasis AI yang mencapai 2.200 insiden per menit di seluruh nusantara, fokus strategis pertemuan ini beralih dari sekadar pengadaan perangkat baru menuju kebutuhan mendesak akan \"pilot\" (operator dan analis ahli) yang kompeten dalam menavigasi lanskap ancaman digital yang semakin kompleks.</p>

<p>Forum ini menghadirkan dua otoritas terkemuka di bidangnya: <strong>Luky Kurniawan (CISSP, CISM)</strong>, VP – Growth Product Factory di Indosat Business, dan <strong>Dr. Ir. Charles Lim (CSAP, Security+, CySA+, CEH)</strong>, Chief of Operation Academic Computer Security Incident Response Team (ACAD CSIRT). Pesan utama yang ditegaskan sangat lugas: ketahanan siber Indonesia bergantung pada penjembatanan jurang pemisah antara perangkat keamanan yang terfragmentasi dengan operasional terintegrasi yang dipimpin para pakar.</p>

<h3>Metafora \"Pilot\": Mengoperasionalkan Hutang Keamanan (Security Debt)</h3>
<p>Salah satu pokok bahasan sentral adalah kegagalan struktural dari strategi keamanan yang hanya berorientasi pada tools. Luky Kurniawan memperkenalkan metafora <em>\"Instrumen Tanpa Pilot\"</em>, mengibaratkan infrastruktur keamanan modern seperti kokpit pesawat yang dipenuhi jarum indikator akurat namun tanpa pilot handal untuk mengendalikannya. Kendati Next-Generation Firewall (NGFW) dan platform SIEM menghasilkan ribuan notifikasi peringatan, perangkat tersebut tidak dapat menjadi garis pertahanan mandiri tanpa analis yang responsif.</p>

<p><strong>Pertanyaan Mendasar:</strong> <em>\"Apakah institusi kita benar-benar lebih tangguh dibandingkan tahun lalu? Jika sebuah insiden menembus pertahanan esok hari—seberapa cepat kita mampu memulihkannya, dan berapa kerugian yang harus ditanggung?\"</em></p>

<p>Bagi banyak organisasi, jawaban atas pertanyaan tersebut mengindikasikan membengkaknya <strong>\"Hutang Keamanan\" (Security Debt)</strong>. Organisasi membeli perangkat berteknologi mutakhir namun kekurangan talenta manusia untuk mengoperasikannya. Dengan keterlambatan rekrutmen profesional siber mencapai 42% (IDC, 2025) serta kebutuhan 6–9 analis purnawaktu (FTE) untuk menjalankan Security Operations Center (SOC) 24/7, mengelola keamanan sendirian bukan lagi strategi yang layak, melainkan hambatan struktural yang berisiko tinggi.</p>

<h3>Kesenjangan Sektor Akademik: Titik Buta 217 Hari Deteksi Insiden</h3>
<p>Kerentanan paling kritis teridentifikasi pada sektor perguruan tinggi yang merupakan pusat pembibitan talenta masa depan bangsa. Dr. Ir. Charles Lim menggarisbawahi ketimpangan signifikan dalam infrastruktur pendidikan nasional:</p>
<ul>
    <li><strong>Skala Paparan:</strong> Indonesia memiliki lebih dari 4.416 institusi pendidikan tinggi, namun hingga tahun 2024, hanya 20+ tim CSIRT Kampus resmi yang terdaftar dan aktif.</li>
    <li><strong>Krisis Deteksi:</strong> Secara global, pendidikan menduduki peringkat ke-3 sektor paling diincar peretas. Sementara serangan siber terjadi dalam hitungan detik, rata-rata waktu yang dibutuhkan untuk mendeteksi insiden di sektor akademik mencapai <strong>217 hari</strong> (IBM).</li>
    <li><strong>Dampak Berantai:</strong> Insiden ransomware Pusat Data Nasional (PDN) 2024 yang melumpuhkan 282 instansi publik termasuk sistem registrasi mahasiswa universitas menjadi bukti nyata bahwa satu celah kerentanan dapat memicu kelumpuhan berskala nasional.</li>
</ul>

<p>Jaringan kampus yang terbuka (open network) demi mendukung fleksibilitas <em>Bring Your Own Device</em> (BYOD) sivitas akademika berkecepatan tinggi kerap dijadikan batu loncatan serangan DDoS atau sasaran eksfiltrasi 315.000+ kredensial institusi pendidikan tinggi yang terekspos.</p>

<h3>SOC-as-a-Service: Solusi Terpadu Multi-Pemangku Kepentingan</h3>
<p>Guna mengatasi krisis ancaman ini, Indosat Business bersama ACAD-CSIRT—berkolaborasi dengan <strong>APTIKOM</strong>, <strong>BSSN</strong>, dan <strong>KEMENDIKTISAINTEK</strong>—mengusung model <strong>SOC-as-a-Service</strong>. Kemitraan strategis ini memanfaatkan status ACAD-CSIRT sebagai koordinator nasional nirlaba untuk menghadirkan proteksi tingkat enterprise melalui kerangka kerja biaya bersama (shared-cost model).</p>

<p>Enam pilar utama layanan ini—Monitoring 24/7, Respons Cepat, Intelijen Ancaman (CTI), Pembinaan Talenta, Analitik Lanjutan, dan Efisiensi Anggaran—mengubah pos keamanan informasi dari beban biaya kapital menjadi hasil operasional yang berkelanjutan. Yang paling krusial, pilar \"Pembinaan Talenta\" menciptakan siklus berkesinambungan: mahasiswa bertindak sebagai analis lapis pertama (Tier-1 SOC Analysts), memperoleh jam terbang nyata sembari mempertahankan almamater mereka dari serangan siber.</p>

<h3>Cetak Biru Transformasi Security Command Center (SCC)</h3>
<p>Indosat Business membuktikan efektivitas pendekatan ini melalui transformasi Security Command Center (SCC) internal mereka sendiri, beralih dari sistem silo menjadi cetak biru ketahanan terpadu bagi perguruan tinggi dan mitra organisasi.</p>

<table style=\"width:100%; border-collapse: collapse; margin-bottom: 20px;\">
    <thead>
        <tr style=\"background-color: rgba(224, 99, 65, 0.1);\">
            <th style=\"padding: 10px; text-align: left; border: 1px solid rgba(255,255,255,0.1);\"><strong>Fitur Operasional</strong></th>
            <th style=\"padding: 10px; text-align: left; border: 1px solid rgba(255,255,255,0.1);\"><strong>Sebelum Transformasi</strong></th>
            <th style=\"padding: 10px; text-align: left; border: 1px solid rgba(255,255,255,0.1);\"><strong>Setelah Transformasi (SCC Terintegrasi)</strong></th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\"><strong>Visibilitas</strong></td>
            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\">Telemetri terpecah di berbagai silo TI dan Cloud.</td>
            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\">Visibilitas tunggal menyeluruh pada Cloud, On-Premise, dan Hybrid.</td>
        </tr>
        <tr>
            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\"><strong>KPI Operasional</strong></td>
            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\">Metrik deteksi (MTTD) dan respons (MTTR) tidak konsisten.</td>
            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\">Cakupan deteksi terintegrasi dengan penegakan SLA ketat.</td>
        </tr>
        <tr>
            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\"><strong>Akuntabilitas</strong></td>
            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\">Banyak vendor MSSP pihak ketiga dengan birokrasi berbelit.</td>
            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\">Akuntabilitas tunggal dengan satu jalur eskalasi darurat.</td>
        </tr>
        <tr>
            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\"><strong>Nilai Strategis</strong></td>
            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\">Pelaporan manual berkala yang terfragmentasi.</td>
            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\"><strong>Pengalihan Risiko (Risk Transfer):</strong> Dashboard eksekutif siap audit.</td>
        </tr>
    </tbody>
</table>

<p>Transformasi ini menggeser paradigma dari sekadar pengadaan teknologi menjadi keputusan strategis <strong>\"Pengalihan Risiko\"</strong>, memungkinkan jajaran rektorat dan pimpinan universitas fokus pada tridharma perguruan tinggi tanpa cemas akan ancaman insiden digital.</p>

<h3>Kesimpulan: Membangun Garis Pertahanan Kolektif</h3>
<p>Jalan menuju ketahanan nasional menuntut lebih dari sekadar peranti lunak; dibutuhkan ekosistem kolaboratif dengan operator ahli yang siap bertindak. Melalui kemitraan strategis Indosat Business, ACAD-CSIRT, dan otoritas nasional BSSN, ekosistem pendidikan tinggi Indonesia bergerak dari postur reaktif menuju masa depan siber yang proaktif dan tangguh.</p>
<p><strong><em>\"Bersama, kita wujudkan ekosistem ketahanan siber yang lebih kokoh dan berdaulat bagi Indonesia.\"</em></strong></p>
", "link": "https://acad-csirt.org/141-2/"}, "post-108": {"id": "post-108", "title": "Web Defacement: Cuma Pamer Hingga Mau Jadi ‘Pahlawan’", "category": "Warta Konsorsium", "category_slug": "general", "date": "12 Maret 2026", "author": "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)", "image": "/wp-content/uploads/acadcsirt/news-defacement.jpg", "excerpt": "Web Defacement atau biasa disebut Web Gravity adalah sebuah kegiatan hacking yang sangat digemari oleh anak-anak muda saat ini di belahan dunia manapun untuk mencari popularitas di dunia underground.", "content": "
<div style=\"max-width: 850px; margin: auto; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; line-height: 1.8; padding: 10px;\">

    

    <div style=\"text-align: justify; margin-bottom: 30px;\">
        <p><strong>Web Defacement</strong> atau biasa disebut <em>Web Gravity</em> adalah sebuah kegiatan hacking yang sangat digemari oleh anak-anak muda saat ini di belahan dunia manapun.</p>
        <p>Sebab dengan melakukan aksi web defacement, eksistensi dan popularitas mereka langsung menanjak dan mendapat ajungan jempol di kalangan hacker (bad hacker) dan underground. Semakin cepat mereka berhasil menjebol dan meng-hack sistem komputer orang lain, semakin naik &#8216;kasta&#8217; mereka.</p>
        <p>Nah, apa sih sebenarnya kegiatan web defacement ini? Penulis akan mengulas sedikit demi sedikit bagi para pembaca yang belum begitu paham dengan kegiatan ini.</p>
        <p>Web Defacement atau Web Gravity merupakan sebuah kegiatan &#8216;mencorat-coret&#8217; web orang/institusi. &#8216;Corat-coret&#8217; ini bisa dalam bentuk warna-warni, inject kata-kata umpatan yang tidak semestinya (menghujat), kata-kata proklamasi si hacker misalkan <em>&#8216;hacked by Dr. Kruzz&#8217;</em> atau sekadar mengganti web asli dengan web bajakan si hacker.</p>
    </div>

    <h3 style=\"border-bottom: 1px solid rgba(255, 255, 255, 0.1); padding-bottom: 10px; \">5 Tujuan Web Defacement:</h3>

    <div style=\"margin-top: 25px;\">
        <h4>1. Mengejar Popularitas</h4>
        <p>Biasanya hacker dan kelompoknya berlomba-lomba untuk menjebol sistem web server dan meletakkan identitas mereka di halaman web (home page) atau sub page, dengan harapan siapapun yang membuka web tersebut maka identitas mereka dapat terbaca dengan jelas. <strong>Contoh:</strong> web defacement site FBI, CIA, CNN dan lainnya.</p>
    </div>

    <div style=\"margin-top: 25px;\">
        <h4>2. Misi Perdamaian</h4>
        <p>Seorang hacker memiliki misi tertentu dari organisasi yang bernaung di bawahnya. Kelompok ini memiliki tujuan perdamaian dengan harapan situs-situs yang diusili membaca pesan mereka. <strong>Contoh:</strong> Aksi mengatasnamakan Green Peace untuk menghentikan pembunuhan ikan paus di Laut Pasifik.</p>
        
    </div>

    <div style=\"margin-top: 25px;\">
        <h4>3. Hacker dengan Pengancaman</h4>
        <p>Hacker Anonymous memiliki cara unik menyampaikan misi kepada pemerintah yang tidak disukainya dengan melumpuhkan layanan berhari-hari. Hal ini pernah terjadi pada lebih dari 40 situs layanan pemerintah Malaysia yang dibuat <em>down</em>.</p>
        
    </div>

    <div style=\"margin-top: 25px;\">
        <h4>4. Hacker Bertujuan Bisnis</h4>
        <p>Hacker ini memiliki tujuan <em>money oriented</em> untuk mendapatkan keuntungan dari aksi melumpuhkan website target. Mereka cenderung bekerja sendirian dan terkadang dibayar untuk tugas tersebut.</p>
        
    </div>

    <div style=\"margin-top: 25px;\">
        <h4>5. Hacker Hero</h4>
        <p>Aksi karena ikut-ikutan atau tersinggung. Contohnya permusuhan antar hacker Indonesia dan Malaysia. Begitu ada provokasi, para hacker di dua negara saling serang semata-mata karena solidaritas atau ingin menyerang situs negara target.</p>
        
    </div>

    <hr style=\"margin: 50px 0 30px 0; border: 0; border-top: 1px solid rgba(255, 255, 255, 0.1);\">

    <div style=\"background: rgba(255, 255, 255, 0.04); padding: 20px; border-radius: 8px; display: flex; align-items: center; gap: 20px;\">
        <div style=\"flex-shrink: 0;\">
            
        </div>
        <div>
            <h4 style=\"margin: 0 0 5px 0;\">Tentang Penulis</h4>
            <p style=\"margin: 0; font-size: 14px; \">
                <strong>IGN Mantra</strong>, Dosen &#038; Peneliti Cyber Security, Cyber Defence dan Cyber War. Saat ini bekerja sebagai Ketua Indonesia Academic CERT/CSIRT, Monitoring Control dan Incident Handling @Lab. Cyber Security ABFII Perbanas, Jakarta, DCC Lampung. <br>
                Email: <a href=\"mailto:mantra@acad-csirt.or.id\" style=\"color: #b22222;\">mantra@acad-csirt.or.id</a>
            </p>
        </div>
    </div>

</div>
", "link": "https://acad-csirt.org/web-defacement-cuma-pamer-hingga-mau-jadi-pahlawan/"}, "post-103": {"id": "post-103", "title": "“Journey To Munas” Audiensi Dengan Pihak BSSN", "category": "Warta Konsorsium", "category_slug": "general", "date": "15 Februari 2026", "author": "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)", "image": "/wp-content/uploads/acadcsirt/news-audiensi-bssn.jpg", "excerpt": "Panitia Munas ACAD-CSIRT ke-2 yang diwakili oleh Bpk. Solikin, Bpk. Rony, Bpk. Hadi, dan Bpk. Ahsani dalam kesempatan ini melakukan audiensi dengan pihak BSSN untuk persiapan musyawarah nasional.", "content": "
<div style=\"max-width: 800px; margin: auto; line-height: 1.6; font-family: sans-serif;\">
    <div style=\"text-align: center; margin-bottom: 30px;\">
        <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/11.jpg\" alt=\"Audiensi ACAD-CSIRT dengan BSSN\" style=\"max-width: 100%; height: auto; border-radius: 4px; border: 1px solid rgba(255, 255, 255, 0.12); padding: 5px;\">
    </div>

    <div style=\"padding: 10px 25px; border-left: 4px solid #E06341; text-align: justify; background: rgba(255, 255, 255, 0.04); border-left: 4px solid #E06341;\">
        <p style=\"margin: 0;\">
            Panitia Munas ACAD-CSIRT ke-2 yang diwakili oleh <strong>Bpk. Solikin, Bpk. Rony, Bpk. Hadi, dan Bpk. Ahsani</strong> dalam kesempatan ini melakukan audiensi dengan pihak <strong>BSSN</strong> yang diterima oleh <strong>Bpk. Awan Giyanto Awan</strong> selaku Direktur Keamanan Siber dan Sandi Pembangunan Manusia.
        </p>
        
        <p style=\"margin-top: 15px;\">
            Tujuan audiensi ini adalah menyambung tali silaturahmi pihak ACAD-CSIRT dengan BSSN yang sempat terputus dan sekaligus memberi informasi bahwa tanggal <strong>29 Oktober 2022</strong> akan dilaksanakan Munas ke-2 ACAD-CSIRT.
        </p>
    </div>

</div>



<p class=\"wp-block-paragraph\"></p>
", "link": "https://acad-csirt.org/journey-to-munas-audiensi-dengan-pihak-bssn/"}, "post-100": {"id": "post-100", "title": "MUNAS II ACAD-CSIRT 2022", "category": "Warta Konsorsium", "category_slug": "general", "date": "15 Februari 2026", "author": "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)", "image": "/wp-content/uploads/acadcsirt/news-munas-poster.jpg", "excerpt": "Undangan resmi kepada seluruh Rektor, Dekan, Direktur, dan Kepala Pusat IT Perguruan Tinggi se-Indonesia untuk menghadiri Musyawarah Nasional (MUNAS) II ACAD-CSIRT di Universitas Kristen Maranatha Bandung.", "content": "
<div style=\"max-width: 800px; margin: auto; line-height: 1.6;\">
    <div style=\"text-align: center; margin-bottom: 30px;\">
        <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/12.jpg\" alt=\"Poster MUNAS II ACAD-CSIRT\" style=\"max-width: 100%; height: auto; border: 1px solid rgba(255, 255, 255, 0.12);\">
    </div>

    <p>Yang Terhormat Bpk/Ibu/Sdr. :</p>
    <ol style=\"margin-bottom: 20px;\">
        <li><strong>Rektor/Ketua/Direktur Pimpinan Perguruan Tinggi</strong></li>
        <li><strong>Direktur/Kepala Divisi/Kepala Bagian/Kepala Pusat IT</strong> di seluruh tanah air.</li>
    </ol>

    <p>Dengan ini kami mengundang dengan hormat Bpk/Ibu/Sdr. untuk menghadiri Kegiatan <strong>Musyawarah Nasional (MUNAS) II ACAD-CSIRT 2022</strong> yang akan diselenggarakan pada :</p>

    <div style=\"margin: 20px 0; padding-left: 20px; border-left: 3px solid #E06341;\">
        <p style=\"margin: 5px 0;\">📆 <strong>SABTU, 29 OKTOBER 2022</strong></p>
        <p style=\"margin: 5px 0;\">🏢 <strong>Gedung B lantai 2, Universitas Kristen Maranatha</strong><br>
        Jl. Prof. drg.Suria Sumantri no. 65 Bandung, Jawa Barat.</p>
    </div>

    <p style=\"margin-top: 25px;\">
        <strong>Link Pendaftaran :</strong><br>
        <a href=\"https://ngamp.us/munasacadcsirt\" style=\"text-decoration: underline;\">https://ngamp.us/munasacadcsirt</a>
    </p>

    <p><strong>Informasi dapat menghubungi Sekretariat Panitia :</strong></p>
    <ul style=\"list-style-type: none; padding-left: 0;\">
        <li>1. Agatha Diana Roswanti (085388889862)</li>
        <li>2. Julaiha Probo Anggraini (082121708023)</li>
    </ul>

    <p><strong>Registrasi :</strong> 01 Oktober s.d 22 Oktober 2022.</p>

    <div style=\"margin-top: 40px;\">
        <p>Salam Hangat,<br>
        <strong>Panitia MUNAS II ACAD-CSIRT.</strong></p>
    </div>

</div>



<p class=\"wp-block-paragraph\"></p>
", "link": "https://acad-csirt.org/munas-ii-acad-csirt-2022-2/"}, "post-93": {"id": "post-93", "title": "Munas II ACAD-CSIRT 2022 Universitas Kristen Maranatha", "category": "Warta Konsorsium", "category_slug": "general", "date": "15 Februari 2026", "author": "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)", "image": "/wp-content/uploads/acadcsirt/news-munas-maranatha.jpg", "excerpt": "29 Oktober 2022 merupakan hari bersejarah bagi ACAD-CSIRT dengan terselenggaranya Munas ke-2 di UK Maranatha Bandung, dihadiri 300 delegasi dari 74 perguruan tinggi dan memilih Prof. Richardus Eko Indrajit sebagai Ketua Umum.", "content": "
<div style=\"max-width: 850px; margin: auto; font-family: sans-serif; line-height: 1.6; padding: 10px;\">
    <div style=\"margin-bottom: 30px; text-align: justify;\">
        <p>29 Oktober 2022 merupakan hari berserajarah bagi ACAD-CSIRT. Sudah 11 tahun organisasi ACAD-CSIRT akhirnya melaksanakan Munas yang ke-2. Munas ke-2 diadakan di Universitas Kristen Maranatha Bandung dengan jumlah peserta 300 orang yang terdiri dari 74 perguruan tinggi di seluruh Indonesia. Tema Munas ke-2 kali ini adalah <strong>&#8220;Building National Academy- CSIRT in the Challenging Times&#8221;</strong>.</p>
    </div>

    <div style=\"margin-bottom: 30px; text-align: center; background: rgba(255, 255, 255, 0.04); padding: 10px; border: 1px solid rgba(255, 255, 255, 0.12);\">
        <div style=\"position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden;\">
            <iframe src=\"https://www.youtube.com/embed/UHy13Xt6mFY\" style=\"position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0;\" allowfullscreen></iframe>
        </div>
        <p style=\"font-size: 12px; margin-top: 5px; font-style: italic;\">Liputan Kompas TV: Persiapan Akademisi Indonesia Lawan Serangan Siber</p>
    </div>

    <div style=\"margin-bottom: 30px; text-align: center;\">
        <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/IMG_1027.jpg\" style=\"max-width: 100%; height: auto; border: 1px solid rgba(255, 255, 255, 0.12);\">
    </div>

    <div style=\"margin-bottom: 30px;\">
        <p>Munas ke-2 ACAD-CSIRT berkesempatan menampilkan pembicara-pembicara dari Indonesia dan juga dari luar Indonesia, seperti :</p>
        <ol style=\"padding-left: 20px;\">
            <li><strong>Mochamad Ridwan Kamil, S.T. ,M.U.D.</strong> (Gubernur Provinsi Jawa Barat) – <em>“Toward stronger National CSIRT”</em></li>
            <li><strong>Letnan Jenderal TNI (Purn) Hinsa Siburian</strong> (Kepala Badan Siber dan Sandi Negara) – <em>“Building Academic-CSIRT Prepare Together Response Stronger”</em></li>
            <li><strong>Muhamad Hasan Chabibie, S.T., M.Si.</strong> (Kepala Pusdatin Kemendikbudristek) – <em>“CSIRT Good Governance in Higher Educational Sector”</em></li>
            <li><strong>Prof. Dr. Ir. Richardus Eko Indrajit, M.Sc., MBA., MA., M.Phil., M.Si.</strong> (Rektor Universitas Pradita) – <em>“National Acad-CSIRT Road Map”</em></li>
            <li><strong>Adli Wahid, B.Comm., M.Sc. Comp</strong> (APNIC) – <em>“Building CSIRT Community in Asia Pacific”</em></li>
            <li><strong>Mr. Kamata</strong> (Organisasi FS-ISAC) – <em>“CSIRT Community : Japan’s Experience”</em></li>
            <li><strong>Dr. Ika Mardiah, M.Si.</strong> (Kepala Diskominfo Jawa Barat) – <em>“Equipping people to improve CSIRT capability”</em></li>
            <li><strong>M. Samsuri, S.Pd., MT</strong> (Kepala LLDikti Wilayah IV) – <em>“Building bridges in National Academy CSIRT collaboration to support MBKM Program”</em></li>
            <li><strong>Amien Harisen Rosyandino, M.Kom</strong> (Praktisi) – <em>“Building People’s Competency in Acad-CSIRT”</em></li>
        </ol>
    </div>

    <div style=\"margin-bottom: 30px; text-align: center;\">
        <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/IMG_7493-scaled.jpg\" style=\"max-width: 100%; height: auto; border: 1px solid rgba(255, 255, 255, 0.12);\">
    </div>

    <div style=\"margin-bottom: 30px; text-align: justify;\">
        <p>Agenda utama dalam Munas ke-2 ACAD-CSIRT adalah pemilihan ketua umum yang akan bertugas selama 4 tahun (2022-2026). Seluruh peserta Munas ACAD-CSIRT sepakat untuk menunjuk <strong>Prof. Dr. Ir. Richardus Eko Indrajit, M.Sc., MBA., MA., M.Phil., M.Si.</strong> sebagai Ketua Umum ACAD-CSIRT periode 2022-2026. Selanjutnya Ketua Umum diamanatkan untuk membentuk kepengurusan dalam waktu 30 hari ke depan.</p>
    </div>

    <div style=\"margin-bottom: 30px; text-align: center;\">
        <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/IMG_0994-scaled.jpeg\" style=\"max-width: 100%; height: auto; border: 1px solid rgba(255, 255, 255, 0.12);\">
    </div>

    <div style=\"margin-bottom: 40px; text-align: center; border-top: 1px solid rgba(255, 255, 255, 0.1); padding-top: 20px;\">
        <p>Kami panitia mengucapkan terima kasih kepada pihak-pihak yang mendukung terselenggaranya acara ini. Sampai bertemu pada acara ACAD-CSIRT berikutnya.</p>
    </div>

    <div style=\"background: rgba(255, 255, 255, 0.04); padding: 15px; border-left: 4px solid #E06341;\">
        <p style=\"margin: 0; font-weight: bold;\">Liputan berita kegiatan :</p>
        <a href=\"https://jabar.tribunnews.com/2022/10/29/acad-csirt-gelar-seminar-nasional-dan-munas-di-kampus-universitas-kristen-maranatha\" target=\"_blank\" style=\"color: #004085; text-decoration: underline;\">
            Baca selengkapnya di TribunNews Jabar
        </a>
    </div>

</div>



<p class=\"wp-block-paragraph\"></p>
", "link": "https://acad-csirt.org/munas-ii-acad-csirt-2022/"}, "post-85": {"id": "post-85", "title": "Susunan Kepengurusan ACAD-CSIRT Periode 2022-2026", "category": "Warta Konsorsium", "category_slug": "general", "date": "15 Februari 2026", "author": "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)", "image": "/wp-content/uploads/acadcsirt/news-pengurus-sk.jpg", "excerpt": "Surat Keputusan resmi susunan Dewan Pengurus ACAD-CSIRT Indonesia periode 2022-2026 di bawah kepemimpinan Ketua Umum Prof. Dr. Ir. Richardus Eko Indrajit dan Chief of Operation Dr. Ir. Charles Lim.", "content": "<div class=\"wp-block-image\">
<figure class=\"aligncenter size-large\"><img loading=\"lazy\" decoding=\"async\" width=\"1024\" height=\"657\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/15-1-1024x657.jpg\" alt=\"\" class=\"wp-image-86\" srcset=\"https://acad-csirt.org/wp-content/uploads/2026/02/15-1-1024x657.jpg 1024w, https://acad-csirt.org/wp-content/uploads/2026/02/15-1-300x192.jpg 300w, https://acad-csirt.org/wp-content/uploads/2026/02/15-1-768x493.jpg 768w, https://acad-csirt.org/wp-content/uploads/2026/02/15-1-1536x985.jpg 1536w, https://acad-csirt.org/wp-content/uploads/2026/02/15-1-2048x1314.jpg 2048w\" sizes=\"auto, (max-width: 1024px) 100vw, 1024px\" /></figure>
</div>


<div style=\"max-width: 800px; margin: auto; font-family: sans-serif; line-height: 1.5; \">
    <div style=\"margin-bottom: 20px;\">
        <p><strong>Chairman :</strong><br>
        Prof. Dr. Ir. Richardus Eko Indrajit, M.Sc., MBA., MA., M.Phil., M.Si.</p>

        <p><strong>Chief of Operation :</strong><br>
        Dr. Ir. Charles Lim, BSc., MSc., CCSE, CTIA, CHFI, EDRP, ECSA, ECSP, ECIH, CEH, CE.</p>

        <p><strong>Chief of Organisation :</strong><br>
        Solikin, S.Si., M.T.</p>
    </div>

    <table style=\"width: 100%; border-collapse: collapse; margin-bottom: 30px;\">
        <tbody>
            <tr>
                <td colspan=\"2\" style=\"padding: 10px 0; border-bottom: 1px solid rgba(255, 255, 255, 0.15);\"><strong>1. Deputy Chief of Organisation :</strong></td>
            </tr>
            <tr>
                <td style=\"padding: 8px 0 8px 20px; width: 40%; vertical-align: top;\">a) Deputy 1 (Secretary Generale)</td>
                <td style=\"padding: 8px 0;\">: Muhammad Ainur Rony, S.Kom, M.T.I.</td>
            </tr>
            <tr>
                <td style=\"padding: 8px 0 8px 20px; vertical-align: top;\">b) Deputy 2 (Financial)</td>
                <td style=\"padding: 8px 0;\">: Prof. Dwiza Riana, S.Si., M.M., M.Kom</td>
            </tr>
            <tr>
                <td style=\"padding: 8px 0 8px 20px; vertical-align: top;\">c) Deputy 3 (General Deputy)</td>
                <td style=\"padding: 8px 0;\">: Djoni Setiawan K., S.T., M.T.</td>
            </tr>
            <tr>
                <td colspan=\"2\" style=\"padding: 20px 0 10px 0; border-bottom: 1px solid rgba(255, 255, 255, 0.15);\"><strong>2. Deputy Chief of Operation :</strong></td>
            </tr>
            <tr>
                <td style=\"padding: 8px 0 8px 20px; vertical-align: top;\">a) Deputy 1 (Collaboration, IR Team Operation, Curriculum Lead)</td>
                <td style=\"padding: 8px 0;\">: M. Izman Herdiansyah, S.T., M.M., Ph.D.</td>
            </tr>
            <tr>
                <td style=\"padding: 8px 0 8px 20px; vertical-align: top;\">b) Deputy 2 (Competency Development, Curriculum co-lead)</td>
                <td style=\"padding: 8px 0;\">: Dr. Baskoro Adi P., S.Kom., M.Kom.</td>
            </tr>
            <tr>
                <td style=\"padding: 8px 0 8px 20px; vertical-align: top;\">c) Deputy 3 (Cooperation &#038; Public Relation)</td>
                <td style=\"padding: 8px 0;\">: Dr. Nina Kurnia Hikmawati, S.E., M.M.</td>
            </tr>
        </tbody>
    </table>

    <div style=\"border-top: 1px solid rgba(255, 255, 255, 0.15); padding-top: 20px; text-align: center;\">
        <a href=\"https://drive.google.com/file/d/1Jh8aofr7Hv7NTC-b27qaUrOBfi2Y_R40/view?usp=sharing\" target=\"_blank\" style=\"font-weight: bold; text-decoration: underline;\">
            Download File SK Kepengurusan
        </a>
    </div>

</div>
", "link": "https://acad-csirt.org/susunan-kepengurusan-acad-csirt-periode-2022-2026/"}, "post-71": {"id": "post-71", "title": "Kampus dalam Bahaya Siber", "category": "Warta Konsorsium", "category_slug": "general", "date": "14 Februari 2026", "author": "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)", "image": "/wp-content/uploads/acadcsirt/news-kampus-bahaya-siber.jpg", "excerpt": "Kegiatan ACAD-CSIRT pada tanggal 20 Juni 2024 bertempat di Ebenezer Building mengusung tema “Kampus dalam Bahaya Siber”. Acara ini juga menjadi momentum penting bagi pembentukan komunitas kolaboratif CSIRT Jabodetabek.", "content": "
<div style=\"max-width: 800px; margin: auto; font-family: sans-serif; line-height: 1.6; \">

    <div style=\"text-align: center; margin-bottom: 30px;\">
        <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-19-at-00.22.32-1.jpeg\" alt=\"Poster Kampus dalam Bahaya Siber\" style=\"max-width: 400px; width: 100%; height: auto; border: 1px solid rgba(255, 255, 255, 0.12); padding: 5px;\">
    </div>

    <div style=\"margin-bottom: 40px; text-align: justify;\">
        <p>Kegiatan ACAD-CSIRT pada tanggal <strong>20 Juni 2024</strong> bertempat di <strong>Ebenezer Building</strong> mengusung tema &#8220;Kampus dalam Bahaya Siber&#8221;.</p>
        <p>Acara ini juga menjadi momentum penting bagi pembentukan <strong>komunitas kolaboratif Tim Tanggap Insiden Siber</strong> khusus untuk perguruan tinggi di wilayah JABODETABEK. Inisiatif ini diharapkan dapat memperkuat pertahanan siber kolektif di lingkungan akademisi.</p>
    </div>

    <div style=\"display: grid; grid-template-columns: 1fr 1fr; gap: 15px;\">
        
        <div style=\"border: 1px solid rgba(255, 255, 255, 0.12); padding: 5px; height: 250px;\">
            <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-20-at-21.57.23-1-1.jpeg\" alt=\"Kegiatan 1\" style=\"width: 100%; height: 100%; object-fit: cover; display: block;\">
        </div>

        <div style=\"border: 1px solid rgba(255, 255, 255, 0.12); padding: 5px; height: 250px;\">
            <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-20-at-21.57.22-1-1.jpeg\" alt=\"Kegiatan 2\" style=\"width: 100%; height: 100%; object-fit: cover; display: block;\">
        </div>

        <div style=\"border: 1px solid rgba(255, 255, 255, 0.12); padding: 5px; height: 250px;\">
            <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-20-at-21.57.22-2-1.jpeg\" alt=\"Kegiatan 3\" style=\"width: 100%; height: 100%; object-fit: cover; display: block;\">
        </div>

        <div style=\"border: 1px solid rgba(255, 255, 255, 0.12); padding: 5px; height: 250px;\">
            <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-20-at-21.57.23-1-1.jpeg\" alt=\"Kegiatan 4\" style=\"width: 100%; height: 100%; object-fit: cover; display: block;\">
        </div>

    </div>

    <p style=\"font-size: 12px; font-style: italic; margin-top: 15px; text-align: center;\">
        Dokumentasi kegiatan pembentukan komunitas kolaboratif CSIRT wilayah JABODETABEK.
    </p>

</div>



<p class=\"wp-block-paragraph\"></p>
", "link": "https://acad-csirt.org/kampus-dalam-bahaya-siber/"}, "post-12": {"id": "post-12", "title": "Tim Riset Raih Terobosan Kunci dalam Koreksi Kesalahan Kuantum", "category": "Riset & Inovasi", "category_slug": "tech", "date": "15 Desember 2025", "author": "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)", "image": "/wp-content/uploads/acadcsirt/kegiatan-sambutan-pimpinan.png", "excerpt": "Tim riset komputasi kuantum mendemonstrasikan teknik koreksi kesalahan mutakhir yang membuka jalan bagi komputer kuantum praktis dan kriptografi pasca-kuantum.", "content": "<p class=\"lead-text\">Tim riset komputasi kuantum ACAD-CSIRT dan mitra akademisi berhasil mendemonstrasikan teknik koreksi kesalahan (quantum error correction) mutakhir yang membuka jalan bagi komputer kuantum praktis dan penguatan kriptografi pasca-kuantum (PQC) nasional.</p><p>Terobosan ini menguji stabilitas qubit logis terhadap derau kuantum (quantum decoherence) pada lingkungan simulasi komputasi tinggi, memastikan data enkripsi masa depan tetap terlindungi dari ancaman dekripsi komputasi kuantum.</p>", "link": "https://acad-csirt.org/breakthrough-quantum-computing/"}, "post-13": {"id": "post-13", "title": "Framework AI Baru Memungkinkan Pemrosesan Real-Time pada Perangkat Edge", "category": "Teknologi & SOC", "category_slug": "tech", "date": "28 November 2025", "author": "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)", "image": "/wp-content/uploads/acadcsirt/kegiatan-soc-dashboard.png", "excerpt": "Peneliti mengembangkan arsitektur jaringan saraf tiruan ringan yang menghadirkan kapabilitas kecerdasan buatan adaptif pada ponsel pintar dan perangkat IoT kampus.", "content": "<p class=\"lead-text\">Para peneliti di konsorsium ACAD-CSIRT mengembangkan arsitektur jaringan saraf tiruan ringan yang menghadirkan kapabilitas kecerdasan buatan pemrosesan real-time pada ponsel cerdas, sensor IoT kampus, dan perangkat edge pertahanan perimeter.</p><p>Arsitektur kompresi model deep learning ini memangkas konsumsi daya hingga 65% tanpa mengorbankan akurasi deteksi ancaman malware dan anomali jaringan lokal.</p>", "link": "https://acad-csirt.org/ai-edge-devices/"}, "post-14": {"id": "post-14", "title": "Laporan Keamanan IPv6 Diterbitkan Melalui Kolaborasi Bersama APJII", "category": "Publikasi Ilmiah", "category_slug": "tech", "date": "15 Oktober 2024", "author": "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)", "image": "/wp-content/uploads/acadcsirt/kegiatan-summit-delegates.png", "excerpt": "Analisis komprehensif mengenai keamanan jaringan IPv6 pada ISP dan infrastruktur akademik Indonesia menyajikan wawasan serta rekomendasi mitigasi krusial.", "content": "<p class=\"lead-text\">Laporan komprehensif keamanan jaringan IPv6 resmi diterbitkan melalui kolaborasi strategis antara ACAD-CSIRT dan Asosiasi Penyelenggara Jasa Internet Indonesia (APJII).</p><p>Laporan ini mengungkap profil adopsi dual-stack di lingkungan universitas dan penyedia jasa internet, menyoroti tantangan konfigurasi firewall IPv6, kebocoran rute BGP, dan rekomendasi standardisasi mitigasi ancaman generasi baru.</p>", "link": "https://acad-csirt.org/ipv6-security-report/"}, "post-15": {"id": "post-15", "title": "ACAD-CSIRT Paparkan Riset Sensor pada Konferensi Honeypot Internasional", "category": "Event & Konferensi", "category_slug": "event", "date": "20 September 2024", "author": "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)", "image": "/wp-content/uploads/acadcsirt/kegiatan-soc-lab.png", "excerpt": "Tim peneliti memaparkan temuan terbaru mengenai penyebaran sensor honeypot canggih pada Konferensi Riset Honeypot Internasional tahunan.", "content": "<p class=\"lead-text\">Delegasi peneliti ACAD-CSIRT memaparkan temuan empiris terbaru mengenai penyebaran sensor honeypot interaksi tinggi pada Konferensi Riset Honeypot Internasional tahunan.</p><p>Riset ini memaparkan analisis telemetri dari 120 sensor deception yang terpasang di subnet akademik perguruan tinggi se-Indonesia, memetakan taktik pemindaian otomatis botnet global dan serangan eksfiltrasi data jurnal.</p>", "link": "https://acad-csirt.org/honeypot-conference/"}, "post-16": {"id": "post-16", "title": "Kemitraan Strategis Baru dengan BSSN Perkuat Keamanan Siber Nasional", "category": "Kemitraan & BSSN", "category_slug": "partnership", "date": "10 Agustus 2024", "author": "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)", "image": "/wp-content/uploads/acadcsirt/kegiatan-sambutan-pimpinan.png", "excerpt": "Kolaborasi strategis dengan Badan Siber dan Sandi Negara (BSSN) dalam memperkuat infrastruktur dan registrasi TTIS perguruan tinggi se-Indonesia.", "content": "<p class=\"lead-text\">ACAD-CSIRT menandatangani perjanjian kemitraan strategis baru bersama Badan Siber dan Sandi Negara (BSSN) guna mengakselerasi pembentukan dan pembinaan teknis Tim Tanggap Insiden Siber (TTIS/CSIRT) di sektor pendidikan tinggi Indonesia.</p><p>Melalui kerja sama ini, BSSN memberikan pendampingan sertifikasi Surat Tanda Registrasi (STR) resmi serta integrasi notifikasi peringatan dini ancaman nasional langsung ke seluruh kampus anggota konsorsium.</p>", "link": "https://acad-csirt.org/partnership-bssn/"}, "post-17": {"id": "post-17", "title": "Workshop Praktik Terbaik SOC Tarik Minat Para Pakar & Pimpinan Industri", "category": "Event & Konferensi", "category_slug": "event", "date": "5 Juli 2024", "author": "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)", "image": "/wp-content/uploads/acadcsirt/kegiatan-soc-dashboard.png", "excerpt": "Lebih dari 100 profesional keamanan siber menghadiri workshop komprehensif kami mengenai metodologi modern Security Operations Center (SOC) bagi perguruan tinggi.", "content": "<p class=\"lead-text\">Workshop pembinaan kapabilitas Security Operations Center (SOC) kampus yang diselenggarakan oleh ACAD-CSIRT berhasil menarik partisipasi lebih dari 100 pakar, dosen keamanan siber, dan kepala biro TI perguruan tinggi se-Indonesia.</p><p>Sesi lokakarya ini mencakup praktik langsung integrasi SIEM berbasis open-source, playbook respon otomatis terhadap ransomware, serta tata kelola pemenuhan kepatuhan UU Pelindungan Data Pribadi (PDP).</p>", "link": "https://acad-csirt.org/soc-workshop/"}, "post-4133": {"id": "post-4133", "title": "Signing MoU ACAD-CSIRT dan Infoguard di BSSN: Penguatan Layanan SOC & Penanganan Insiden Siber Perguruan Tinggi", "category": "Kemitraan & BSSN", "category_slug": "partnership", "date": "06 Maret 2026", "author": "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)", "image": "/wp-content/uploads/acadcsirt/news-mou-bssn-infoguard.jpg", "excerpt": "ACAD-CSIRT dan Infoguard memperkuat komitmen perlindungan sektor pendidikan tinggi di Indonesia melalui penandatanganan Nota Kesepahaman (MoU) di BSSN pada 6 Maret 2026 untuk monitoring SOC, koordinasi, dan respon insiden siber.", "content": "<p class=\"lead-text\">ACAD-CSIRT dan Infoguard memperkuat komitmen mereka dalam melindungi sektor pendidikan tinggi di Indonesia melalui penandatanganan Nota Kesepahaman (Memorandum of Understanding / MoU). Perjanjian kerja sama strategis ini resmi ditandatangani di kantor Badan Siber dan Sandi Negara (BSSN) pada 6 Maret 2026.</p>

<p>Perjanjian kerja sama tersebut ditandatangani langsung oleh <strong>Prof. Richardus Eko Indrajit</strong>, Ketua Umum ACAD-CSIRT, dan <strong>Indra Toha</strong>, Direktur Infoguard, disaksikan oleh perwakilan pimpinan kedua belah pihak serta pemangku kepentingan keamanan siber nasional. Kolaborasi ini menetapkan kerangka kerja komprehensif untuk pemantauan keamanan siber (cybersecurity monitoring), koordinasi lintas institusi, serta penanganan insiden siber (incident response).</p>

<h3>Ruang Lingkup dan Sinergi Operasional</h3>
<p>Melalui kolaborasi ini, layanan monitoring <strong>Security Operations Center (SOC)</strong> Infoguard bagi universitas-universitas peserta akan didukung oleh tim tanggap insiden khusus (dedicated incident response team). Sinergi ini memungkinkan pelaksanaan operasional yang terukur:</p>
<ul>
    <li><strong>Investigasi Ancaman Lebih Cepat:</strong> Deteksi dini dan analisis telemetri anomali lalu lintas data pada infrastruktur jaringan perguruan tinggi.</li>
    <li><strong>Eskalasi Terkoordinasi:</strong> Jalur pelaporan dan penanganan insiden yang terhubung langsung dengan standar kesiapsiagaan nasional.</li>
    <li><strong>Penahanan Dampak (Containment) yang Presisi:</strong> Isolasi cepat untuk mencegah perambatan lateral ancaman seperti ransomware maupun upaya eksfiltrasi data akademik.</li>
    <li><strong>Pemulihan (Recovery) Cepat &amp; Tangguh:</strong> Mitigasi pasca-insiden yang terstruktur guna memastikan kelangsungan layanan tridharma perguruan tinggi.</li>
</ul>

<div style=\"margin: 30px 0; text-align: center;\">
    <img src=\"/wp-content/uploads/acadcsirt/news-mou-bssn-group.jpg\" alt=\"Foto Bersama ACAD-CSIRT dan Infoguard di BSSN\" style=\"max-width: 100%; height: auto; border-radius: 8px; border: 1px solid rgba(255, 255, 255, 0.12); box-shadow: 0 10px 30px rgba(0,0,0,0.3);\">
    <p style=\"font-size: 13px; color: #94A3B8; margin-top: 8px; font-style: italic;\">Delegasi ACAD-CSIRT, Infoguard, dan perwakilan BSSN di depan logo Badan Siber dan Sandi Negara.</p>
</div>

<h3>Mewujudkan Ekosistem Keamanan Siber Akademik yang Resilien</h3>
<p>Kemitraan strategis ini diharapkan dapat mempererat kolaborasi antar-perguruan tinggi di seluruh nusantara, meningkatkan kesiapsiagaan tanggap insiden, dan berkontribusi nyata pada terciptanya ekosistem pertahanan siber akademik yang tangguh dan berdaulat di Indonesia.</p>", "link": "https://acad-csirt.org/signing-mou-acad-csirt-infoguard-bssn/"}}
    </script>


    <!-- ==========================================================================
         Section 5: Meet the Expert Team Powering Our Goals and Ambitions
         ========================================================================== -->
    <section class="acad-leadership-section acad-expert-team-section" id="expert-team">
        <div class="container">
            <div class="acad-expert-team-container">
                <div class="acad-team-header text-center">
                    <h2 class="acad-team-title" data-lang-key="team_section_title">Meet the Expert Team Powering Our Goals and Ambitions</h2>
                </div>

                <div class="acad-team-grid" id="acadTeamGrid">
                    <!-- 1. Dr. Ir. Charles Lim BSc., MSc. -->
                    <div class="acad-team-card" data-member="charles-lim">
                        <div class="acad-team-photo-wrap">
                            <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/team/charles-lim.jpg' ); ?>" alt="Dr. Ir. Charles Lim BSc., MSc." loading="lazy">
                        </div>
                        <div class="acad-team-info">
                            <h4 class="acad-team-name">Dr. Ir. Charles Lim BSc., MSc.</h4>
                            <p class="acad-team-role" data-lang-key="role_charles">Chief of Operation</p>
                        </div>
                    </div>

                    <!-- 2. Prof. Dr. Ir. Richardus Eko Indrajit, M.Sc. -->
                    <div class="acad-team-card" data-member="eko-indrajit">
                        <div class="acad-team-photo-wrap">
                            <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/team/eko-indrajit.jpg' ); ?>" alt="Prof. Dr. Ir. Richardus Eko Indrajit, M.Sc." loading="lazy">
                        </div>
                        <div class="acad-team-info">
                            <h4 class="acad-team-name">Prof. Dr. Ir. Richardus Eko Indrajit, M.Sc.</h4>
                            <p class="acad-team-role" data-lang-key="role_eko">Chairman</p>
                        </div>
                    </div>

                    <!-- 3. Dr. Solikin, S.Si., M.T. -->
                    <div class="acad-team-card" data-member="solikin">
                        <div class="acad-team-photo-wrap">
                            <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/team/solikin.jpg' ); ?>" alt="Dr. Solikin, S.Si., M.T." loading="lazy">
                        </div>
                        <div class="acad-team-info">
                            <h4 class="acad-team-name">Dr. Solikin, S.Si., M.T.</h4>
                            <p class="acad-team-role" data-lang-key="role_solikin">Chief of Organisation</p>
                        </div>
                    </div>

                    <!-- 4. Muhammad Ainur Rony, M.T.I. -->
                    <div class="acad-team-card" data-member="ainur-rony">
                        <div class="acad-team-photo-wrap">
                            <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/team/ainur-rony.jpg' ); ?>" alt="Muhammad Ainur Rony, M.T.I." loading="lazy">
                        </div>
                        <div class="acad-team-info">
                            <h4 class="acad-team-name">Muhammad Ainur Rony, M.T.I.</h4>
                            <p class="acad-team-role" data-lang-key="role_rony">Deputy 1 (Secretary Generale)</p>
                        </div>
                    </div>

                    <!-- 5. Prof. Ir. Dr. Dwiza Riana, S.Si, MM, M.Kom. -->
                    <div class="acad-team-card acad-team-extra" data-member="dwiza-riana">
                        <div class="acad-team-photo-wrap">
                            <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/team/dwiza-riana.jpg' ); ?>" alt="Prof. Ir. Dr. Dwiza Riana, S.Si, MM, M.Kom." loading="lazy">
                        </div>
                        <div class="acad-team-info">
                            <h4 class="acad-team-name">Prof. Ir. Dr. Dwiza Riana, S.Si, MM, M.Kom.</h4>
                            <p class="acad-team-role" data-lang-key="role_dwiza">Deputy 2 (Financial)</p>
                        </div>
                    </div>

                    <!-- 6. Djoni Setiawan K., S.T., M.T. -->
                    <div class="acad-team-card acad-team-extra" data-member="djoni-setiawan">
                        <div class="acad-team-photo-wrap">
                            <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/team/djoni-setiawan.jpg' ); ?>" alt="Djoni Setiawan K., S.T., M.T." loading="lazy">
                        </div>
                        <div class="acad-team-info">
                            <h4 class="acad-team-name">Djoni Setiawan K., S.T., M.T.</h4>
                            <p class="acad-team-role" data-lang-key="role_djoni">Deputy 3 (General Deputy)</p>
                        </div>
                    </div>

                    <!-- 7. Ir. Muhammad Izman Herdiansyah, ST, MM, PhD. -->
                    <div class="acad-team-card acad-team-extra" data-member="izman-herdiansyah">
                        <div class="acad-team-photo-wrap">
                            <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/team/izman-herdiansyah.jpg' ); ?>" alt="Ir. Muhammad Izman Herdiansyah, ST, MM, PhD." loading="lazy">
                        </div>
                        <div class="acad-team-info">
                            <h4 class="acad-team-name">Ir. Muhammad Izman Herdiansyah, ST, MM, PhD.</h4>
                            <p class="acad-team-role" data-lang-key="role_izman">Deputy 1 (Collaboration, IR Team Operation, Curriculum Lead)</p>
                        </div>
                    </div>

                    <!-- 8. Dr. Nina Kurnia Hikmawati, S.E., M.M. -->
                    <div class="acad-team-card acad-team-extra" data-member="nina-kurnia">
                        <div class="acad-team-photo-wrap">
                            <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/team/nina-kurnia.jpg' ); ?>" alt="Dr. Nina Kurnia Hikmawati, S.E., M.M." loading="lazy">
                        </div>
                        <div class="acad-team-info">
                            <h4 class="acad-team-name">Dr. Nina Kurnia Hikmawati, S.E., M.M.</h4>
                            <p class="acad-team-role" data-lang-key="role_nina">Deputy 3 (Cooperation & Public Relation)</p>
                        </div>
                    </div>
                </div>

                <!-- Load More Button -->
                <div class="acad-team-action text-center">
                    <button type="button" class="acad-team-btn" id="acadTeamLoadMoreBtn" data-state="collapsed">
                        <span class="acad-team-btn-text" data-lang-key="team_load_more">Load More</span>
                    </button>
                </div>
            </div>

            <script>
            (function() {
                function initTeamToggle() {
                    var btn = document.getElementById('acadTeamLoadMoreBtn');
                    var grid = document.getElementById('acadTeamGrid');
                    if (!btn || !grid) return;
                    if (btn.__initialized) return;
                    btn.__initialized = true;

                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        var isExpanded = grid.classList.contains('is-expanded');
                        var btnText = btn.querySelector('.acad-team-btn-text');
                        var currentLang = localStorage.getItem('acad_site_lang') || 'en';

                        if (isExpanded) {
                            grid.classList.remove('is-expanded');
                            btn.setAttribute('data-state', 'collapsed');
                            if (btnText) {
                                btnText.textContent = (currentLang === 'id') ? 'Muat Lebih Banyak' : 'Load More';
                            }
                            var container = document.getElementById('expert-team');
                            if (container) {
                                container.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            }
                        } else {
                            grid.classList.add('is-expanded');
                            btn.setAttribute('data-state', 'expanded');
                            if (btnText) {
                                btnText.textContent = (currentLang === 'id') ? 'Tampilkan Lebih Sedikit' : 'Show Less';
                            }
                        }
                    });
                }
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initTeamToggle);
                } else {
                    initTeamToggle();
                }
            })();
            </script>
        </div>
    </section>

    <!-- ==========================================================================
         INTERACTIVE MODAL 1: FORMULIR PELAPORAN INSIDEN SIBER KAMPUS (#acadIncidentModal)
         ========================================================================== -->
    <div class="acad-modal-backdrop" id="acadIncidentModal" role="dialog" aria-modal="true" aria-labelledby="incidentModalTitle">
        <div class="acad-modal-dialog">
            <div class="acad-modal-header">
                <h3 class="acad-modal-title" id="incidentModalTitle">
                    <i class="fa-solid fa-triangle-exclamation" style="color: #EF4444;"></i>
                    <span>Formulir Pelaporan Insiden Siber Kampus</span>
                </h3>
                <button type="button" class="acad-modal-close-btn" onclick="__closeIncidentModal()" aria-label="Tutup Formulir">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="acad-modal-body">
                <div class="emergency-alert-callout">
                    <h6><i class="fa-solid fa-bullhorn"></i> Penanganan Darurat 24/7 Sektor Pendidikan</h6>
                    <p>Jika server kampus Anda mengalami enkripsi Ransomware atau defacement aktif, segera putuskan koneksi internet server terdampak dan <strong>JANGAN mematikan daya (reboot)</strong> server agar bukti volatile memori tidak hilang.</p>
                </div>

                <div class="modal-form-group">
                    <label class="modal-form-label">Jenis Insiden yang Terindikasi: <span style="color:#EF4444;">*</span></label>
                    <div class="attack-checklist-grid">
                        <label class="attack-checkbox-label">
                            <input type="checkbox" class="attack-checkbox" value="Ransomware / File Encryption">
                            <span>Ransomware / Enkripsi File</span>
                        </label>
                        <label class="attack-checkbox-label">
                            <input type="checkbox" class="attack-checkbox" value="Web Defacement (Judi/Hacked)">
                            <span>Web Defacement (Judi/Hacked)</span>
                        </label>
                        <label class="attack-checkbox-label">
                            <input type="checkbox" class="attack-checkbox" value="Kebocoran Data (Data Breach)">
                            <span>Kebocoran Data (Data Breach)</span>
                        </label>
                        <label class="attack-checkbox-label">
                            <input type="checkbox" class="attack-checkbox" value="Pembobolan Akun Admin / SIAKAD">
                            <span>Pembobolan Akun Admin / SIAKAD</span>
                        </label>
                        <label class="attack-checkbox-label">
                            <input type="checkbox" class="attack-checkbox" value="Serangan DDoS / Server Down">
                            <span>Serangan DDoS / Server Down</span>
                        </label>
                        <label class="attack-checkbox-label">
                            <input type="checkbox" class="attack-checkbox" value="Phishing Massal Kampus">
                            <span>Phishing Massal Kampus</span>
                        </label>
                    </div>
                </div>

                <div class="modal-form-group">
                    <label class="modal-form-label" for="incUnivName">Nama Perguruan Tinggi / Institusi: <span style="color:#EF4444;">*</span></label>
                    <input type="text" id="incUnivName" class="modal-form-input" placeholder="Contoh: Universitas Gadjah Mada / Institut Teknologi ...">
                </div>

                <div class="row g-3">
                    <div class="col-md-6 modal-form-group">
                        <label class="modal-form-label" for="incReporterName">Nama Petugas / Pelapor: <span style="color:#EF4444;">*</span></label>
                        <input type="text" id="incReporterName" class="modal-form-input" placeholder="Nama lengkap Anda">
                    </div>
                    <div class="col-md-6 modal-form-group">
                        <label class="modal-form-label" for="incReporterContact">Kontak Telepon / WhatsApp / Signal: <span style="color:#EF4444;">*</span></label>
                        <input type="text" id="incReporterContact" class="modal-form-input" placeholder="+62 812-xxxx-xxxx">
                    </div>
                </div>

                <div class="modal-form-group">
                    <label class="modal-form-label" for="incSeverity">Perkiraan Tingkat Dampak (Severity):</label>
                    <select id="incSeverity" class="modal-form-select">
                        <option value="Tinggi - Layanan Utama Kampus Lumpuh">Tinggi (Kritis) — Portal SIAKAD / Server Utama Terganggu</option>
                        <option value="Sedang - Serangan Terisolasi">Sedang — Website Fakultas / Subdomain Terkompromi</option>
                        <option value="Rendah - Indikasi Anomali">Rendah — Terdeteksi Probe / Upaya Serangan Belum Berhasil</option>
                    </select>
                </div>

                <div class="modal-form-group">
                    <label class="modal-form-label" for="incDescription">Ringkasan Kronologi & Dampak Singkat:</label>
                    <textarea id="incDescription" class="modal-form-textarea" rows="3" placeholder="Sebutkan URL terdampak, waktu perkiraan serangan, dan langkah awal yang sudah diambil..."></textarea>
                </div>

                <div id="incidentSubmitNotice" style="display:none; padding:12px; border-radius:8px; background:rgba(16, 185, 129, 0.15); border:1px solid #10B981; color:#34D399; font-size:0.85rem; margin-top:12px;"></div>
            </div>
            <div class="acad-modal-footer">
                <button type="button" class="btn-org-secondary" onclick="__closeIncidentModal()" style="padding: 10px 18px; font-size: 0.86rem;">Batal</button>
                <button type="button" class="btn-emergency-incident" onclick="__copyIncidentReportDetails()" style="padding: 10px 22px; font-size: 0.88rem;">
                    <i class="fa-solid fa-copy"></i>
                    <span>Salin Draf &amp; Hubungi Triage</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ==========================================================================
         INTERACTIVE MODAL 2: JALUR KEANGGOTAAN KOMUNITAS (#acadJoinModal)
         ========================================================================== -->
    <div class="acad-modal-backdrop" id="acadJoinModal" role="dialog" aria-modal="true" aria-labelledby="joinModalTitle">
        <div class="acad-modal-dialog modal-dialog-large">
            <div class="acad-modal-header">
                <h3 class="acad-modal-title" id="joinModalTitle">
                    <i class="fa-solid fa-user-plus" style="color: var(--csirt-terracotta-bright);"></i>
                    <span>Pilih Jalur Keanggotaan &amp; Kolaborasi ACAD-CSIRT</span>
                </h3>
                <button type="button" class="acad-modal-close-btn" onclick="__closeJoinModal()" aria-label="Tutup Pendaftaran">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="acad-modal-body">
                <p style="font-size: 0.9rem; color: #94A3B8; margin-bottom: 20px;">
                    ACAD-CSIRT membuka partisipasi terbuka bagi seluruh pemangku kepentingan ekosistem pertahanan siber pendidikan tinggi. Silakan pilih jalur keterlibatan yang sesuai:
                </p>

                <div class="join-profiles-grid">
                    <!-- Profile 1 -->
                    <div class="join-profile-card" onclick="window.open('https://acad-csirt.org', '_blank')">
                        <div>
                            <div class="join-profile-icon"><i class="fa-solid fa-building-columns"></i></div>
                            <h4 class="join-profile-title">Perguruan Tinggi (CSIRT Kampus)</h4>
                            <p class="join-profile-desc">Pendaftaran unit TTIS universitas, kepatuhan UU PDP &amp; UU ITE, sertifikasi STR BSSN, dan integrasi jejaring tanggap insiden.</p>
                        </div>
                        <div class="join-profile-action">Daftarkan CSIRT Kampus &rarr;</div>
                    </div>

                    <!-- Profile 2 -->
                    <div class="join-profile-card" onclick="window.open('https://acad-csirt.org', '_blank')">
                        <div>
                            <div class="join-profile-icon"><i class="fa-solid fa-user-shield"></i></div>
                            <h4 class="join-profile-title">Praktisi &amp; Profesional Siber</h4>
                            <p class="join-profile-desc">Bergabung sebagai instruktur pelatihan, kontributor intelijen ancaman, mentor cyber exercises, atau tim asistensi tanggap insiden.</p>
                        </div>
                        <div class="join-profile-action">Gabung Sebagai Relawan &rarr;</div>
                    </div>

                    <!-- Profile 3 -->
                    <div class="join-profile-card" onclick="window.open('https://acad-csirt.org', '_blank')">
                        <div>
                            <div class="join-profile-icon"><i class="fa-solid fa-flask"></i></div>
                            <h4 class="join-profile-title">Peneliti &amp; Dosen</h4>
                            <p class="join-profile-desc">Kolaborasi riset sensor honeynet nasional, publikasi ilmiah bersama, pengujian malware, dan pengembangan arsitektur SOC terbuka.</p>
                        </div>
                        <div class="join-profile-action">Ajukan Kolaborasi Riset &rarr;</div>
                    </div>

                    <!-- Profile 4 -->
                    <div class="join-profile-card" onclick="window.open('https://acad-csirt.org', '_blank')">
                        <div>
                            <div class="join-profile-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                            <h4 class="join-profile-title">Mahasiswa &amp; Komunitas IT</h4>
                            <p class="join-profile-desc">Ikuti kompetisi Cyber Jawara, workshop ethical hacking, student chapter ACAD-CSIRT, dan program magang analis SOC lapis pertama.</p>
                        </div>
                        <div class="join-profile-action">Ikuti Komunitas Mahasiswa &rarr;</div>
                    </div>

                    <!-- Profile 5 -->
                    <div class="join-profile-card" onclick="window.open('https://acad-csirt.org', '_blank')">
                        <div>
                            <div class="join-profile-icon"><i class="fa-solid fa-handshake"></i></div>
                            <h4 class="join-profile-title">Mitra Industri Keamanan</h4>
                            <p class="join-profile-desc">Kemitraan teknologi defensif, penyediaan platform lab cyber range, threat intelligence feed sharing, dan dukungan kegiatan summit.</p>
                        </div>
                        <div class="join-profile-action">Hubungi Kemitraan Industri &rarr;</div>
                    </div>

                    <!-- Profile 6 -->
                    <div class="join-profile-card" onclick="window.open('https://acad-csirt.org', '_blank')">
                        <div>
                            <div class="join-profile-icon"><i class="fa-solid fa-landmark"></i></div>
                            <h4 class="join-profile-title">Instansi Pemerintah &amp; BSSN</h4>
                            <p class="join-profile-desc">Koordinasi regulasi pertahanan siber sektoral, kepatuhan UU PDP No. 27/2022, dan pelaporan berkala tren ancaman perguruan tinggi.</p>
                        </div>
                        <div class="join-profile-action">Koordinasi Sektoral &rarr;</div>
                    </div>
                </div>
            </div>
            <div class="acad-modal-footer">
                <span style="font-size: 0.82rem; color: #94A3B8; margin-right: auto;">
                    <i class="fa-solid fa-envelope"></i> Hubungi Sekretariat: <strong>sekretariat@acad-csirt.id</strong>
                </span>
                <button type="button" class="btn-org-secondary" onclick="__closeJoinModal()" style="padding: 9px 18px; font-size: 0.86rem;">Tutup</button>
            </div>
        </div>
    </div>

    <!-- ==========================================================================
         INTERACTIVE MODAL 3: DETAIL PROFIL CSIRT KAMPUS (#acadCampusModal)
         ========================================================================== -->
    <div class="acad-modal-backdrop" id="acadCampusModal" role="dialog" aria-modal="true" aria-labelledby="cmUnivName" data-lenis-prevent="true" data-lenis-prevent-wheel="true" data-lenis-prevent-touch="true">
        <div class="acad-modal-dialog modal-dialog-large campus-profile-modal-dialog" data-lenis-prevent="true" data-lenis-prevent-wheel="true" data-lenis-prevent-touch="true">
            <div class="acad-modal-header">
                <div class="campus-modal-header-left">
                    <div class="campus-modal-logo-wrap" id="cmLogoWrap">
                        <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-ugm.png?v=20260916" id="cmLogoImg" alt="Logo Kampus" class="campus-modal-logo" />
                        <div id="cmLogoBadge" class="campus-modal-placeholder-badge" style="display: none;"></div>
                    </div>
                    <div>
                        <div class="campus-modal-kicker">PROFIL RESMI TIM TANGGAP INSIDEN SIBER (TTIS)</div>
                        <h3 class="acad-modal-title" id="cmUnivName">Universitas Gadjah Mada</h3>
                        <div class="campus-modal-subline">
                            <span class="cm-badge-csirt" id="cmCsirtName"><i class="fa-solid fa-shield-halved"></i> UGM-CSIRT</span>
                            <span class="cm-badge-status" id="cmStatusBadge"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                            <span class="cm-badge-type" id="cmTypeBadge"><i class="fa-solid fa-building-columns"></i> PTN</span>
                            <span class="cm-badge-region" id="cmRegionBadge"><i class="fa-solid fa-location-dot"></i> D.I. Yogyakarta</span>
                        </div>
                    </div>
                </div>
                <button type="button" class="acad-modal-close-btn" onclick="__closeCampusModal()" aria-label="Tutup Profil">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="acad-modal-body">
                <div class="campus-modal-grid">
                    <!-- Left Column: Specs & Identitas Legal -->
                    <div class="campus-modal-specs-col">
                        <h5 class="cm-section-title"><i class="fa-solid fa-id-card"></i> Identitas &amp; Legalitas CSIRT</h5>
                        <div class="cm-spec-table">
                            <div class="cm-spec-row">
                                <span class="cm-spec-label"><i class="fa-solid fa-sitemap"></i> Unit Pengelola:</span>
                                <span class="cm-spec-val" id="cmLeadDept">Dit. Sistem &amp; Sumber Daya Informasi</span>
                            </div>
                            <div class="cm-spec-row">
                                <span class="cm-spec-label"><i class="fa-solid fa-certificate"></i> Registrasi BSSN:</span>
                                <span class="cm-spec-val highlight-gold" id="cmStrNumber">STR BSSN No. 040/2023</span>
                            </div>
                            <div class="cm-spec-row">
                                <span class="cm-spec-label"><i class="fa-solid fa-calendar-check"></i> Tanggal Registrasi:</span>
                                <span class="cm-spec-val" id="cmDate">16 Juni 2023</span>
                            </div>
                            <div class="cm-spec-row">
                                <span class="cm-spec-label"><i class="fa-solid fa-file-shield"></i> Profil Layanan CSIRT:</span>
                                <span class="cm-spec-val" id="cmRfcCompliance">Terpublikasi &amp; Terdaftar</span>
                            </div>
                            <div class="cm-spec-row">
                                <span class="cm-spec-label"><i class="fa-solid fa-map"></i> Wilayah Operasi:</span>
                                <span class="cm-spec-val" id="cmProvince">D.I. Yogyakarta</span>
                            </div>
                        </div>

                        <h5 class="cm-section-title mt-4"><i class="fa-solid fa-headset"></i> Kontak &amp; Pelaporan Insiden</h5>
                        <div class="cm-contact-card">
                            <div class="cm-contact-item">
                                <i class="fa-solid fa-envelope"></i>
                                <div>
                                    <span class="cm-contact-label">Email Incident Response:</span>
                                    <a href="#" id="cmEmailLink" class="cm-contact-val">csirt@ugm.ac.id</a>
                                </div>
                            </div>
                            <div class="cm-contact-item">
                                <i class="fa-solid fa-globe"></i>
                                <div>
                                    <span class="cm-contact-label">Portal Resmi Institusi:</span>
                                    <a href="#" id="cmWebLink" target="_blank" rel="noopener" class="cm-contact-val">ugm.ac.id <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Deskripsi & Layanan -->
                    <div class="campus-modal-desc-col">
                        <h5 class="cm-section-title"><i class="fa-solid fa-circle-info"></i> Deskripsi &amp; Peran Strategis</h5>
                        <p class="cm-full-desc" id="cmFullDesc">
                            Deskripsi profil institusi kampus...
                        </p>

                        <h5 class="cm-section-title mt-3"><i class="fa-solid fa-crosshairs"></i> Cakupan Konstituensi</h5>
                        <p class="cm-scope-text" id="cmScope">
                            Seluruh civitas akademika, datacenter, SIAKAD, dan jaringan riset kampus.
                        </p>

                        <h5 class="cm-section-title mt-3"><i class="fa-solid fa-layer-group"></i> Layanan Keamanan Informasi</h5>
                        <div class="cm-services-grid" id="cmServicesGrid">
                            <!-- Chips inserted via JS -->
                        </div>

                        <div class="cm-alert-box">
                            <i class="fa-solid fa-shield-halved"></i>
                            <span id="cmAlertBoxText">Unit ini berkoordinasi aktif dengan Pusat Operasi Keamanan Siber Nasional (Pusopskamsinas) BSSN dan Hub Sektoral <strong>ACAD-CSIRT Indonesia</strong>.</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="acad-modal-footer">
                <span class="cm-footer-note"><i class="fa-solid fa-database"></i> Database Resmi TTIS Pendidikan Tinggi Terverifikasi</span>
                <div class="cm-footer-btns">
                    <button type="button" class="btn-org-secondary" onclick="__closeCampusModal()">Tutup</button>
                </div>
            </div>
        </div>
    </div>


    <!-- ==========================================================================
         INTERACTIVE MODAL 4: POSTER RESMI MUNAS III ACAD CSIRT 2026 (#acadMunasPosterModal)
         ========================================================================== -->
    <div class="acad-modal-backdrop" id="acadMunasPosterModal" role="dialog" aria-modal="true" aria-labelledby="munasModalTitle" style="display: none;">
        <div class="acad-modal-dialog munas-poster-modal-dialog">
            <div class="acad-modal-header">
                <div class="modal-header-info">
                    <span class="modal-badge-tag"><i class="fa-solid fa-calendar-star"></i> <span data-lang-id="AGENDA NASIONAL" data-lang-en="NATIONAL AGENDA">AGENDA NASIONAL</span></span>
                    <h3 id="munasModalTitle" class="modal-header-title" data-lang-id="Munas III ACAD CSIRT 2026 Jakarta" data-lang-en="ACAD CSIRT 3rd National Summit 2026 Jakarta">Munas III ACAD CSIRT 2026 Jakarta</h3>
                </div>
                <button type="button" class="acad-modal-close" onclick="__closeMunasPosterModal()" aria-label="Tutup"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="acad-modal-body munas-poster-modal-body">
                <div class="munas-poster-fullview-wrap">
                    <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/poster-munas-acadcsirt-2026.jpg' ); ?>" 
                         alt="Poster Resmi Munas III ACAD CSIRT 2026 Jakarta" 
                         class="munas-poster-fullview-img" />
                </div>
                <div class="munas-poster-modal-details">
                    <div class="munas-meta-row">
                        <div class="munas-meta-item">
                            <i class="fa-solid fa-calendar-day"></i>
                            <div>
                                <strong data-lang-id="WAKTU PELAKSANAAN" data-lang-en="EVENT DATE">Waktu Pelaksanaan</strong>
                                <span>Senin, 30 November 2026</span>
                            </div>
                        </div>
                        <div class="munas-meta-item">
                            <i class="fa-solid fa-location-dot"></i>
                            <div>
                                <strong data-lang-id="LOKASI KEGIATAN" data-lang-en="EVENT VENUE">Lokasi Kegiatan</strong>
                                <span>Mabes TNI Cilangkap, Jakarta</span>
                            </div>
                        </div>
                        <div class="munas-meta-item">
                            <i class="fa-solid fa-network-wired"></i>
                            <div>
                                <strong data-lang-id="TEMA UTAMA" data-lang-en="MAIN THEME">Tema Utama</strong>
                                <span data-lang-id="Sinergi Pentahelix untuk Ketahanan Siber Berbasis AI" data-lang-en="Pentahelix Synergy for AI-Driven Cyber Resilience">Sinergi Pentahelix untuk Ketahanan Siber Berbasis AI</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="acad-modal-footer">
                <a href="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/poster-munas-acadcsirt-2026.jpg' ); ?>" download="Poster-Munas-III-ACAD-CSIRT-2026.jpg" class="btn-org-secondary" style="font-size:0.85rem; padding: 10px 20px;">
                    <i class="fa-solid fa-download"></i> <span data-lang-id="Unduh Poster HD" data-lang-en="Download HD Poster">Unduh Poster HD</span>
                </a>
                <a href="#activities" onclick="__closeMunasPosterModal()" class="btn-org-primary" style="font-size:0.85rem; padding: 10px 22px;">
                    <span data-lang-id="Lihat Detail Berita &amp; Agenda" data-lang-en="View News &amp; Agenda Details">Lihat Detail Berita &amp; Agenda</span> <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- ==========================================================================
         Section 8: High-Tech Cybersecurity Institutional Footer (2-Column ADIGSI Style)
         ========================================================================== -->
    <?php get_template_part( 'inc/acadcsirt-footer' ); ?>
</div>

<?php 
// Suppress legacy Header Footer Elementor templates from rendering on ACAD-CSIRT custom portal
add_filter( 'enable_hfe_render_footer', '__return_false', 999 );
add_filter( 'hfe_footer_enabled', '__return_false', 999 );
get_footer(); 
?>

<script>
window.__openMunasPosterModal = function() {
    var modal = document.getElementById('acadMunasPosterModal');
    if (modal) {
        modal.style.display = 'flex';
        modal.classList.add('open', 'active');
        document.body.style.overflow = 'hidden';
    }
};
window.__closeMunasPosterModal = function() {
    var modal = document.getElementById('acadMunasPosterModal');
    if (modal) {
        modal.style.display = 'none';
        modal.classList.remove('open', 'active');
        document.body.style.overflow = '';
    }
};
document.addEventListener('click', function(e) {
    var modal = document.getElementById('acadMunasPosterModal');
    if (modal && e.target === modal) {
        __closeMunasPosterModal();
    }
});
</script>

<script>
// Live Smooth Counting Animation for Hero Trust Matrix & About Stat Numbers (0 -> Target)
(function() {
    function animateCounter(el) {
        if (el.dataset.counterStarted === 'true') return;
        el.dataset.counterStarted = 'true';

        var target = parseInt(el.getAttribute('data-counter'), 10);
        if (isNaN(target)) return;
        var suffix = el.getAttribute('data-suffix') || '';
        var duration = 1600; // 1.6 seconds smooth counting
        var startTime = null;

        function step(timestamp) {
            if (!startTime) startTime = timestamp;
            var progress = Math.min((timestamp - startTime) / duration, 1);
            // easeOutQuart: 1 - Math.pow(1 - progress, 4)
            var ease = 1 - Math.pow(1 - progress, 4);
            var current = Math.floor(ease * target);

            if (progress < 1) {
                el.textContent = current + (current > 0 ? suffix : '');
                window.requestAnimationFrame(step);
            } else {
                el.textContent = target + suffix;
                el.classList.add('counter-done');
            }
        }

        el.textContent = '0';
        window.requestAnimationFrame(step);
    }

    function initCounters() {
        // 1. Hero Matrix Counters (animate on initial page load)
        var heroCounters = document.querySelectorAll('.hero-trust-matrix .matrix-num[data-counter]');
        heroCounters.forEach(function(el) {
            animateCounter(el);
        });

        // 2. About Stat Counter (animate when scrolled into viewport)
        var aboutCounters = document.querySelectorAll('.about-stat-box .stat-number[data-counter]');
        if (aboutCounters.length > 0) {
            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function(entries, obs) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            animateCounter(entry.target);
                            obs.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.25 });

                aboutCounters.forEach(function(el) {
                    observer.observe(el);
                });
            } else {
                aboutCounters.forEach(function(el) {
                    animateCounter(el);
                });
            }
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initCounters);
    } else {
        initCounters();
    }
})();
</script>
