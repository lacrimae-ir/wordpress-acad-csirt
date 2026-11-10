<?php
/**
 * ACAD-CSIRT Google Sheet Live Synchronizer & Master Dataset
 * File: inc/acadcsirt-sheet-sync.php
 * 
 * Provides:
 * 1. Default fallback master dataset (55 Campuses)
 * 2. Live synchronization with official Google Spreadsheet:
 *    https://docs.google.com/spreadsheets/d/1IefDg0rSiowRzjO-hNmqTM6GU962C6admoYM8rB6cU8/edit?usp=sharing
 * 3. 1-Click "Sync Google Sheet" button in WP Admin Bar & Tools Menu
 * 4. Automatic stats calculation (Total, STR, Proses TTIS, Regional breakdown)
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Baseline 55 campuses dataset
 */
function acadcsirt_get_baseline_campuses() {
    return array(
    'akperhuskaya' => array(
        'no'          => 1,
        'id'          => 'akperhuskaya',
        'name'        => 'Akademi Keperawatan Husada Karya Jaya',
        'csirtName'   => 'AKPER HKJ-CSIRT',
        'type'        => 'pts',
        'region'      => 'jawa',
        'province'    => 'Jakarta Utara, DKI Jakarta',
        'status'      => 'developing',
        'statusText'  => 'Proses TTIS (Belum STR)',
        'web'         => '-',
        'logo_file'   => 'logo-akperhuskaya.png',
        'x'           => 305.0,
        'y'           => 319.0,
        'fullDesc'    => 'Jakarta Utara, DKI Jakarta. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.',
        'fullDescEn'  => 'Jakarta Utara, DKI Jakarta. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.',
    ),
    'iainbone' => array(
        'no'          => 2,
        'id'          => 'iainbone',
        'name'        => 'Institut Agama Islam Negeri Bone',
        'csirtName'   => 'IAIN Bone CSIRT',
        'type'        => 'ptkin',
        'region'      => 'sulawesi',
        'province'    => 'Watampone, Bone, Sulawesi Selatan',
        'status'      => 'developing',
        'statusText'  => 'Proses TTIS (Belum STR)',
        'web'         => 'https://utipd.iain-bone.ac.id/',
        'logo_file'   => 'logo-iainbone.png',
        'x'           => 585.0,
        'y'           => 288.0,
        'fullDesc'    => 'Watampone, Bone, Sulawesi Selatan. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.',
        'fullDescEn'  => 'Watampone, Bone, Sulawesi Selatan. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.',
    ),
    'iaincurup' => array(
        'no'          => 3,
        'id'          => 'iaincurup',
        'name'        => 'Institut Agama Islam Negeri Curup',
        'csirtName'   => 'IAIN Curup CSIRT',
        'type'        => 'ptkin',
        'region'      => 'sumatera',
        'province'    => 'Curup, Rejang Lebong, Bengkulu',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => 'https://tipd.iaincurup.ac.id/csirt/',
        'logo_file'   => 'logo-iaincurup.png',
        'x'           => 195.0,
        'y'           => 235.0,
        'fullDesc'    => 'Curup, Rejang Lebong, Bengkulu. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Curup, Rejang Lebong, Bengkulu. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'darmajaya' => array(
        'no'          => 4,
        'id'          => 'darmajaya',
        'name'        => 'Institut Informatika dan Bisnis Darmaja',
        'csirtName'   => 'Darmajaya-CSIRT',
        'type'        => 'pts',
        'region'      => 'sumatera',
        'province'    => 'Bandar Lampung, Lampung',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => 'https://csirt.darmajaya.ac.id/',
        'logo_file'   => 'logo-darmajaya.png',
        'x'           => 248.0,
        'y'           => 285.0,
        'fullDesc'    => 'Bandar Lampung, Lampung. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Bandar Lampung, Lampung. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'itb' => array(
        'no'          => 5,
        'id'          => 'itb',
        'name'        => 'Institut Teknologi Bandung',
        'csirtName'   => 'ITB-CSIRT',
        'type'        => 'ptn',
        'region'      => 'jawa',
        'province'    => 'Bandung, Jawa Barat',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => 'https://csirt.itb.ac.id/',
        'logo_file'   => 'logo-itb.png',
        'x'           => 341.0,
        'y'           => 343.0,
        'fullDesc'    => 'Bandung, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Bandung, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'its' => array(
        'no'          => 6,
        'id'          => 'its',
        'name'        => 'Institut Teknologi Sepuluh Nopember',
        'csirtName'   => 'ITS-CSIRT',
        'type'        => 'ptn',
        'region'      => 'jawa',
        'province'    => 'Surabaya, Jawa Timur',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => '-',
        'logo_file'   => 'logo-its.svg',
        'x'           => 486.0,
        'y'           => 358.0,
        'fullDesc'    => 'Surabaya, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Surabaya, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'pnj' => array(
        'no'          => 7,
        'id'          => 'pnj',
        'name'        => 'Politeknik Negeri Jakarta',
        'csirtName'   => 'PNJ-CSIRT',
        'type'        => 'ptn',
        'region'      => 'jawa',
        'province'    => 'Depok, Jawa Barat',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => 'https://csirt.pnj.ac.id/',
        'logo_file'   => 'logo-pnj.png',
        'x'           => 314.0,
        'y'           => 326.0,
        'fullDesc'    => 'Depok, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Depok, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'polteksahid' => array(
        'no'          => 8,
        'id'          => 'polteksahid',
        'name'        => 'Politeknik Sahid',
        'csirtName'   => 'Poltek Sahid CSIRT',
        'type'        => 'pts',
        'region'      => 'jawa',
        'province'    => 'Tangerang Selatan, Banten',
        'status'      => 'developing',
        'statusText'  => 'Proses TTIS (Belum STR)',
        'web'         => 'https://ttis.polteksahid.ac.id/',
        'logo_file'   => 'logo-polteksahid.png',
        'x'           => 302.0,
        'y'           => 328.0,
        'fullDesc'    => 'Tangerang Selatan, Banten. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.',
        'fullDescEn'  => 'Tangerang Selatan, Banten. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.',
    ),
    'poltekssn' => array(
        'no'          => 9,
        'id'          => 'poltekssn',
        'name'        => 'Politeknik Siber dan Sandi Negara',
        'csirtName'   => 'Poltek SSN CSIRT',
        'type'        => 'ptn',
        'region'      => 'jawa',
        'province'    => 'Bogor, Jawa Barat',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => '-',
        'logo_file'   => 'logo-poltekssn.png',
        'x'           => 316.0,
        'y'           => 338.0,
        'fullDesc'    => 'Bogor, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Bogor, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'ikmi' => array(
        'no'          => 10,
        'id'          => 'ikmi',
        'name'        => 'Sekolah Tinggi Manajemen Informatika dan Komputer IKMI Cirebon',
        'csirtName'   => 'ACAD IKMI CSIRT',
        'type'        => 'pts',
        'region'      => 'jawa',
        'province'    => 'Cirebon, Jawa Barat',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => 'https://acad-csirt.ikmi.ac.id/',
        'logo_file'   => 'logo-ikmi.png',
        'x'           => 378.0,
        'y'           => 342.0,
        'fullDesc'    => 'Cirebon, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Cirebon, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'stpn' => array(
        'no'          => 11,
        'id'          => 'stpn',
        'name'        => 'Sekolah Tinggi Pertanahan Nasional',
        'csirtName'   => 'STPN-CSIRT',
        'type'        => 'ptn',
        'region'      => 'jawa',
        'province'    => 'Sleman, D.I. Yogyakarta',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => 'https://stpn.ac.id/teknologi-informasi-dan-komunikasi/csirt',
        'logo_file'   => 'logo-stpn.svg',
        'x'           => 412.0,
        'y'           => 369.0,
        'fullDesc'    => 'Sleman, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Sleman, D.I. Yogyakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'sttbandung' => array(
        'no'          => 12,
        'id'          => 'sttbandung',
        'name'        => 'Sekolah Tinggi Teknologi Bandung STT Bandung',
        'csirtName'   => 'STTB-CSIRT',
        'type'        => 'pts',
        'region'      => 'jawa',
        'province'    => 'Bandung, Jawa Barat',
        'status'      => 'developing',
        'statusText'  => 'Proses TTIS (Belum STR)',
        'web'         => '-',
        'logo_file'   => 'logo-sttbandung.png',
        'x'           => 346.0,
        'y'           => 347.0,
        'fullDesc'    => 'Bandung, Jawa Barat. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.',
        'fullDescEn'  => 'Bandung, Jawa Barat. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.',
    ),
    'sttiniit' => array(
        'no'          => 13,
        'id'          => 'sttiniit',
        'name'        => 'Sekolah Tinggi Teknologi Informasi NIIT',
        'csirtName'   => 'STTI NIIT CSIRT',
        'type'        => 'pts',
        'region'      => 'jawa',
        'province'    => 'Jakarta Selatan, DKI Jakarta',
        'status'      => 'developing',
        'statusText'  => 'Proses TTIS (Belum STR)',
        'web'         => '-',
        'logo_file'   => 'logo-sttiniit.jpg',
        'x'           => 311.0,
        'y'           => 324.0,
        'fullDesc'    => 'Jakarta Selatan, DKI Jakarta. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.',
        'fullDescEn'  => 'Jakarta Selatan, DKI Jakarta. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.',
    ),
    'uta45' => array(
        'no'          => 14,
        'id'          => 'uta45',
        'name'        => 'Universitas 17 Agustus 1945 Jakarta',
        'csirtName'   => 'UTA45-CSIRT',
        'type'        => 'pts',
        'region'      => 'jawa',
        'province'    => 'Jakarta Utara, DKI Jakarta',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => 'https://www.uta45jakarta.ac.id/csirt-uta45-jakarta/',
        'logo_file'   => 'logo-uta45.jpg',
        'x'           => 310.0,
        'y'           => 318.0,
        'fullDesc'    => 'Jakarta Utara, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Jakarta Utara, DKI Jakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'uad' => array(
        'no'          => 15,
        'id'          => 'uad',
        'name'        => 'Universitas Ahmad Dahlan',
        'csirtName'   => 'UAD-CSIRT',
        'type'        => 'pts',
        'region'      => 'jawa',
        'province'    => 'Yogyakarta, D.I. Yogyakarta',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => 'https://csirt.uad.ac.id/',
        'logo_file'   => 'logo-uad.png',
        'x'           => 416.0,
        'y'           => 373.0,
        'fullDesc'    => 'Yogyakarta, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Yogyakarta, D.I. Yogyakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'unair' => array(
        'no'          => 16,
        'id'          => 'unair',
        'name'        => 'Universitas Airlangga',
        'csirtName'   => 'UNAIR-CSIRT',
        'type'        => 'ptn',
        'region'      => 'jawa',
        'province'    => 'Surabaya, Jawa Timur',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => 'https://csirt.unair.ac.id/',
        'logo_file'   => 'logo-unair.png',
        'x'           => 484.0,
        'y'           => 361.0,
        'fullDesc'    => 'Surabaya, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Surabaya, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'uap' => array(
        'no'          => 17,
        'id'          => 'uap',
        'name'        => 'Universitas Aisyah Pringsewu',
        'csirtName'   => 'UAP-CSIRT',
        'type'        => 'pts',
        'region'      => 'sumatera',
        'province'    => 'Pringsewu, Lampung',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => '-',
        'logo_file'   => 'logo-uap.png',
        'x'           => 238.0,
        'y'           => 280.0,
        'fullDesc'    => 'Pringsewu, Lampung. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Pringsewu, Lampung. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'ubharajaya' => array(
        'no'          => 18,
        'id'          => 'ubharajaya',
        'name'        => 'Universitas Bhayangkara Jakarta Raya',
        'csirtName'   => 'CSIRT UBHARA JAYA',
        'type'        => 'pts',
        'region'      => 'jawa',
        'province'    => 'Bekasi, Jawa Barat',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => 'https://csirt.ubharajaya.ac.id/',
        'logo_file'   => 'logo-ubharajaya.png',
        'x'           => 325.0,
        'y'           => 326.0,
        'fullDesc'    => 'Bekasi, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Bekasi, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'ubbg' => array(
        'no'          => 19,
        'id'          => 'ubbg',
        'name'        => 'Universitas Bina Bangsa Getsempena',
        'csirtName'   => 'CSIRT UBBG',
        'type'        => 'pts',
        'region'      => 'sumatera',
        'province'    => 'Banda Aceh, Aceh',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => 'https://csirt.bbg.ac.id/',
        'logo_file'   => 'logo-ubbg.png',
        'x'           => 62.0,
        'y'           => 73.6,
        'fullDesc'    => 'Banda Aceh, Aceh. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Banda Aceh, Aceh. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'binadarma' => array(
        'no'          => 20,
        'id'          => 'binadarma',
        'name'        => 'Universitas Bina Darma',
        'csirtName'   => 'UBD-CSIRT',
        'type'        => 'pts',
        'region'      => 'sumatera',
        'province'    => 'Palembang, Sumatera Selatan',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => '-',
        'logo_file'   => 'logo-binadarma.png',
        'x'           => 218.0,
        'y'           => 238.0,
        'fullDesc'    => 'Palembang, Sumatera Selatan. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Palembang, Sumatera Selatan. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'bsi' => array(
        'no'          => 21,
        'id'          => 'bsi',
        'name'        => 'Universitas Bina Sarana Informatika',
        'csirtName'   => 'ACAD UBSI CSIRT',
        'type'        => 'pts',
        'region'      => 'jawa',
        'province'    => 'Jakarta Timur, DKI Jakarta',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => 'https://csirt.bsi.ac.id/',
        'logo_file'   => 'logo-bsi.png',
        'x'           => 318.0,
        'y'           => 324.0,
        'fullDesc'    => 'Jakarta Timur, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Jakarta Timur, DKI Jakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'ub' => array(
        'no'          => 22,
        'id'          => 'ub',
        'name'        => 'Universitas Brawijaya',
        'csirtName'   => 'UB-CSIRT',
        'type'        => 'ptn',
        'region'      => 'jawa',
        'province'    => 'Malang, Jawa Timur',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => 'https://csirt.ub.ac.id/',
        'logo_file'   => 'logo-ub.svg',
        'x'           => 472.0,
        'y'           => 373.0,
        'fullDesc'    => 'Malang, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Malang, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'ubpkarawang' => array(
        'no'          => 23,
        'id'          => 'ubpkarawang',
        'name'        => 'Universitas Buana Perjuangan Karawang',
        'csirtName'   => 'ACAD UBP Karawang CSIRT',
        'type'        => 'pts',
        'region'      => 'jawa',
        'province'    => 'Karawang, Jawa Barat',
        'status'      => 'developing',
        'statusText'  => 'Proses TTIS (Belum STR)',
        'web'         => '-',
        'logo_file'   => 'logo-ubpkarawang.png',
        'x'           => 332.0,
        'y'           => 332.0,
        'fullDesc'    => 'Karawang, Jawa Barat. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.',
        'fullDescEn'  => 'Karawang, Jawa Barat. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.',
    ),
    'budiluhur' => array(
        'no'          => 24,
        'id'          => 'budiluhur',
        'name'        => 'Universitas Budi Luhur',
        'csirtName'   => 'ACAD UBL CSIRT',
        'type'        => 'pts',
        'region'      => 'jawa',
        'province'    => 'Jakarta Selatan, DKI Jakarta',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => 'https://csirt.budiluhur.ac.id/',
        'logo_file'   => 'logo-budiluhur.png',
        'x'           => 309.0,
        'y'           => 327.0,
        'fullDesc'    => 'Jakarta Selatan, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Jakarta Selatan, DKI Jakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'udinus' => array(
        'no'          => 25,
        'id'          => 'udinus',
        'name'        => 'Universitas Dian Nuswantoro',
        'csirtName'   => 'UDINUS-CSIRT',
        'type'        => 'pts',
        'region'      => 'jawa',
        'province'    => 'Semarang, Jawa Tengah',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => '-',
        'logo_file'   => 'logo-udinus.jpg',
        'x'           => 425.0,
        'y'           => 352.0,
        'fullDesc'    => 'Semarang, Jawa Tengah. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Semarang, Jawa Tengah. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'undip' => array(
        'no'          => 26,
        'id'          => 'undip',
        'name'        => 'Universitas Diponegoro',
        'csirtName'   => 'UNDIP-CSIRT',
        'type'        => 'ptn',
        'region'      => 'jawa',
        'province'    => 'Semarang, Jawa Tengah',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => '-',
        'logo_file'   => 'logo-undip.png',
        'x'           => 427.0,
        'y'           => 355.0,
        'fullDesc'    => 'Semarang, Jawa Tengah. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Semarang, Jawa Tengah. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'ugm' => array(
        'no'          => 27,
        'id'          => 'ugm',
        'name'        => 'Universitas Gadjah Mada',
        'csirtName'   => 'UGM-CSIRT',
        'type'        => 'ptn',
        'region'      => 'jawa',
        'province'    => 'Sleman, D.I. Yogyakarta',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => 'https://csirt.ugm.ac.id/',
        'logo_file'   => 'logo-ugm.svg',
        'x'           => 414.0,
        'y'           => 371.0,
        'fullDesc'    => 'Sleman, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Sleman, D.I. Yogyakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'unhas' => array(
        'no'          => 28,
        'id'          => 'unhas',
        'name'        => 'Universitas Hasanuddin',
        'csirtName'   => 'UNHAS-CSIRT',
        'type'        => 'ptn',
        'region'      => 'sulawesi',
        'province'    => 'Makassar, Sulawesi Selatan',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => '-',
        'logo_file'   => 'logo-unhas.png',
        'x'           => 578.0,
        'y'           => 308.0,
        'fullDesc'    => 'Makassar, Sulawesi Selatan. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Makassar, Sulawesi Selatan. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'ui' => array(
        'no'          => 29,
        'id'          => 'ui',
        'name'        => 'Universitas Indonesia',
        'csirtName'   => 'UI-CSIRT',
        'type'        => 'ptn',
        'region'      => 'jawa',
        'province'    => 'Depok, Jawa Barat',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => '-',
        'logo_file'   => 'logo-ui.svg',
        'x'           => 313.0,
        'y'           => 327.0,
        'fullDesc'    => 'Depok, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Depok, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'uii' => array(
        'no'          => 30,
        'id'          => 'uii',
        'name'        => 'Universitas Islam Indonesia',
        'csirtName'   => 'UII-CSIRT',
        'type'        => 'pts',
        'region'      => 'jawa',
        'province'    => 'Sleman, D.I. Yogyakarta',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => 'https://soc.uii.id/csirt/',
        'logo_file'   => 'logo-uii.svg',
        'x'           => 409.7,
        'y'           => 372.0,
        'fullDesc'    => 'Sleman, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Sleman, D.I. Yogyakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'uinsaizu' => array(
        'no'          => 31,
        'id'          => 'uinsaizu',
        'name'        => 'Universitas Islam Negeri Prof. K.H. Saifuddin Zuhri Purwokerto',
        'csirtName'   => 'UIN SAIZU CSIRT',
        'type'        => 'ptkin',
        'region'      => 'jawa',
        'province'    => 'Purwokerto, Jawa Tengah',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => 'https://tipd.uinsaizu.ac.id/',
        'logo_file'   => 'logo-uinsaizu.svg',
        'x'           => 395.0,
        'y'           => 366.0,
        'fullDesc'    => 'Purwokerto, Jawa Tengah. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Purwokerto, Jawa Tengah. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'uinsi' => array(
        'no'          => 32,
        'id'          => 'uinsi',
        'name'        => 'Universitas Islam Negeri Sultan Aji Muhammad Idris Samarinda',
        'csirtName'   => 'UINSI-CSIRT',
        'type'        => 'ptkin',
        'region'      => 'kalimantan',
        'province'    => 'Samarinda, Kalimantan Timur',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => 'https://tipd.uinsi.ac.id/computer-security-incident-response-team-csirt/',
        'logo_file'   => 'logo-uinsi.png',
        'x'           => 515.0,
        'y'           => 218.0,
        'fullDesc'    => 'Samarinda, Kalimantan Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Samarinda, Kalimantan Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'uinjuraisiwo' => array(
        'no'          => 33,
        'id'          => 'uinjuraisiwo',
        'name'        => 'Universitas Islam Negeri Jurai Siwo Lampung',
        'csirtName'   => 'UIN Jurai Siwo CSIRT',
        'type'        => 'ptkin',
        'region'      => 'sumatera',
        'province'    => 'Lampung',
        'status'      => 'developing',
        'statusText'  => 'Proses TTIS (Belum STR)',
        'web'         => '-',
        'logo_file'   => 'logo-uinjuraisiwo.png',
        'x'           => 252.0,
        'y'           => 278.0,
        'fullDesc'    => 'Lampung. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.',
        'fullDescEn'  => 'Lampung. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.',
    ),
    'uinponorogo' => array(
        'no'          => 34,
        'id'          => 'uinponorogo',
        'name'        => 'Universitas Islam Negeri Kiai Ageng Muhammad Besari Ponorogo',
        'csirtName'   => 'UIN Ponorogo CSIRT',
        'type'        => 'ptkin',
        'region'      => 'jawa',
        'province'    => 'Ponorogo, Jawa Timur',
        'status'      => 'developing',
        'statusText'  => 'Proses TTIS (Belum STR)',
        'web'         => '-',
        'logo_file'   => 'logo-uinponorogo.png',
        'x'           => 448.0,
        'y'           => 373.0,
        'fullDesc'    => 'Ponorogo, Jawa Timur. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.',
        'fullDescEn'  => 'Ponorogo, Jawa Timur. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.',
    ),
    'uinpalangka' => array(
        'no'          => 35,
        'id'          => 'uinpalangka',
        'name'        => 'Universitas Islam Negeri Palangka Raya',
        'csirtName'   => 'UIN Palangka Raya CSIRT',
        'type'        => 'ptkin',
        'region'      => 'kalimantan',
        'province'    => 'Palangka Raya, Kalimantan Tengah',
        'status'      => 'developing',
        'statusText'  => 'Proses TTIS (Belum STR)',
        'web'         => '-',
        'logo_file'   => 'logo-uinpalangka.jpg',
        'x'           => 445.0,
        'y'           => 242.0,
        'fullDesc'    => 'Palangka Raya, Kalimantan Tengah. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.',
        'fullDescEn'  => 'Palangka Raya, Kalimantan Tengah. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.',
    ),
    'uinsuska' => array(
        'no'          => 36,
        'id'          => 'uinsuska',
        'name'        => 'Universitas Islam Negeri Sultan Syarif Kasim Riau',
        'csirtName'   => 'UIN Suska CSIRT',
        'type'        => 'ptkin',
        'region'      => 'sumatera',
        'province'    => 'Pekanbaru, Riau',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => '-',
        'logo_file'   => 'logo-uinsuska.png',
        'x'           => 145.0,
        'y'           => 160.0,
        'fullDesc'    => 'Pekanbaru, Riau. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Pekanbaru, Riau. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'uinsgd' => array(
        'no'          => 37,
        'id'          => 'uinsgd',
        'name'        => 'Universitas Islam Negeri Sunan Gunung Djati Bandung',
        'csirtName'   => 'UIN SGD CSIRT',
        'type'        => 'ptkin',
        'region'      => 'jawa',
        'province'    => 'Bandung, Jawa Barat',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => '-',
        'logo_file'   => 'logo-uinsgd.jpg',
        'x'           => 345.0,
        'y'           => 346.0,
        'fullDesc'    => 'Bandung, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Bandung, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'uinmaliki' => array(
        'no'          => 38,
        'id'          => 'uinmaliki',
        'name'        => 'Universitas Islam Negeri Maulana Malik Ibrahim Malang',
        'csirtName'   => 'UIN Maliki TTIS/CSIRT',
        'type'        => 'ptkin',
        'region'      => 'jawa',
        'province'    => 'Malang, Jawa Timur',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => 'https://ttis.uin-malang.ac.id/en/',
        'logo_file'   => 'logo-uinmaliki.png',
        'x'           => 476.0,
        'y'           => 376.0,
        'fullDesc'    => 'Malang, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Malang, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'uniji' => array(
        'no'          => 39,
        'id'          => 'uniji',
        'name'        => 'Universitas Jakarta Internasional',
        'csirtName'   => 'UNIJI-CSIRT',
        'type'        => 'pts',
        'region'      => 'jawa',
        'province'    => 'Jakarta Barat, DKI Jakarta',
        'status'      => 'developing',
        'statusText'  => 'Proses TTIS (Belum STR)',
        'web'         => '-',
        'logo_file'   => 'logo-uniji.png',
        'x'           => 308.0,
        'y'           => 322.0,
        'fullDesc'    => 'Jakarta Barat, DKI Jakarta. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.',
        'fullDescEn'  => 'Jakarta Barat, DKI Jakarta. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.',
    ),
    'atmajaya' => array(
        'no'          => 40,
        'id'          => 'atmajaya',
        'name'        => 'Universitas Katolik Atma Jaya',
        'csirtName'   => 'Atma Jaya CSIRT',
        'type'        => 'pts',
        'region'      => 'jawa',
        'province'    => 'Jakarta Selatan, DKI Jakarta',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => '-',
        'logo_file'   => 'logo-atmajaya.svg',
        'x'           => 312.0,
        'y'           => 323.0,
        'fullDesc'    => 'Jakarta Selatan, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Jakarta Selatan, DKI Jakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'maranatha' => array(
        'no'          => 41,
        'id'          => 'maranatha',
        'name'        => 'Universitas Kristen Maranatha Bandung',
        'csirtName'   => 'ACAD UK Maranatha CSIRT',
        'type'        => 'pts',
        'region'      => 'jawa',
        'province'    => 'Bandung, Jawa Barat',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => '-',
        'logo_file'   => 'logo-maranatha.svg',
        'x'           => 344.4,
        'y'           => 345.4,
        'fullDesc'    => 'Bandung, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Bandung, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'ukpetra' => array(
        'no'          => 42,
        'id'          => 'ukpetra',
        'name'        => 'Universitas Kristen Petra',
        'csirtName'   => 'Petra-CSIRT',
        'type'        => 'pts',
        'region'      => 'jawa',
        'province'    => 'Surabaya, Jawa Timur',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => '-',
        'logo_file'   => 'logo-ukpetra.svg',
        'x'           => 485.0,
        'y'           => 360.0,
        'fullDesc'    => 'Surabaya, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Surabaya, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'uksw' => array(
        'no'          => 43,
        'id'          => 'uksw',
        'name'        => 'Universitas Kristen Satya Wacana',
        'csirtName'   => 'UKSW-CSIRT',
        'type'        => 'pts',
        'region'      => 'jawa',
        'province'    => 'Salatiga, Jawa Tengah',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => '-',
        'logo_file'   => 'logo-uksw.svg',
        'x'           => 423.0,
        'y'           => 363.0,
        'fullDesc'    => 'Salatiga, Jawa Tengah. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Salatiga, Jawa Tengah. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'uniku' => array(
        'no'          => 44,
        'id'          => 'uniku',
        'name'        => 'Universitas Kuningan',
        'csirtName'   => 'UNIKU-CSIRT',
        'type'        => 'pts',
        'region'      => 'jawa',
        'province'    => 'Kuningan, Jawa Barat',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => 'https://csirt.uniku.ac.id/',
        'logo_file'   => 'logo-uniku.png',
        'x'           => 383.0,
        'y'           => 349.0,
        'fullDesc'    => 'Kuningan, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Kuningan, Jawa Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'unma' => array(
        'no'          => 45,
        'id'          => 'unma',
        'name'        => 'Universitas Majalengka',
        'csirtName'   => 'UNMA-CSIRT',
        'type'        => 'pts',
        'region'      => 'jawa',
        'province'    => 'Majalengka, Jawa Barat',
        'status'      => 'developing',
        'statusText'  => 'Proses TTIS (Belum STR)',
        'web'         => '-',
        'logo_file'   => 'logo-unma.png',
        'x'           => 368.0,
        'y'           => 348.0,
        'fullDesc'    => 'Majalengka, Jawa Barat. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.',
        'fullDescEn'  => 'Majalengka, Jawa Barat. In the process of establishing the Campus CSIRT/TTIS and preparing for official BSSN STR registration.',
    ),
    'unram' => array(
        'no'          => 46,
        'id'          => 'unram',
        'name'        => 'Universitas Mataram',
        'csirtName'   => 'UNRAM-CSIRT',
        'type'        => 'ptn',
        'region'      => 'bali-nusra',
        'province'    => 'Mataram, Nusa Tenggara Barat',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => 'https://csirt.unram.ac.id/',
        'logo_file'   => 'logo-unram.png',
        'x'           => 560.0,
        'y'           => 378.0,
        'fullDesc'    => 'Mataram, Nusa Tenggara Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Mataram, Nusa Tenggara Barat. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'umm' => array(
        'no'          => 47,
        'id'          => 'umm',
        'name'        => 'Universitas Muhammadiyah Malang',
        'csirtName'   => 'UMM-CSIRT',
        'type'        => 'pts',
        'region'      => 'jawa',
        'province'    => 'Malang, Jawa Timur',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => '-',
        'logo_file'   => 'logo-umm.svg',
        'x'           => 475.0,
        'y'           => 375.0,
        'fullDesc'    => 'Malang, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Malang, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'ummetro' => array(
        'no'          => 48,
        'id'          => 'ummetro',
        'name'        => 'Universitas Muhammadiyah Metro',
        'csirtName'   => 'UM Metro CSIRT',
        'type'        => 'pts',
        'region'      => 'sumatera',
        'province'    => 'Metro, Lampung',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => '-',
        'logo_file'   => 'logo-ummetro.png',
        'x'           => 249.0,
        'y'           => 272.0,
        'fullDesc'    => 'Metro, Lampung. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Metro, Lampung. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'umy' => array(
        'no'          => 49,
        'id'          => 'umy',
        'name'        => 'Universitas Muhammadiyah Yogyakarta',
        'csirtName'   => 'UMY-CSIRT',
        'type'        => 'pts',
        'region'      => 'jawa',
        'province'    => 'Bantul, D.I. Yogyakarta',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => 'https://csirt.umy.ac.id/',
        'logo_file'   => 'logo-umy.png',
        'x'           => 411.0,
        'y'           => 374.0,
        'fullDesc'    => 'Bantul, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Bantul, D.I. Yogyakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'mdp' => array(
        'no'          => 50,
        'id'          => 'mdp',
        'name'        => 'Universitas Multi Data Palembang',
        'csirtName'   => 'MDP-CSIRT',
        'type'        => 'pts',
        'region'      => 'sumatera',
        'province'    => 'Palembang, Sumatera Selatan',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => '-',
        'logo_file'   => 'logo-mdp.png',
        'x'           => 222.0,
        'y'           => 235.0,
        'fullDesc'    => 'Palembang, Sumatera Selatan. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Palembang, Sumatera Selatan. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'uny' => array(
        'no'          => 51,
        'id'          => 'uny',
        'name'        => 'Universitas Negeri Yogyakarta',
        'csirtName'   => 'UNY-CSIRT',
        'type'        => 'ptn',
        'region'      => 'jawa',
        'province'    => 'Sleman, D.I. Yogyakarta',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => 'https://csirt.uny.ac.id/',
        'logo_file'   => 'logo-uny.svg',
        'x'           => 415.0,
        'y'           => 370.0,
        'fullDesc'    => 'Sleman, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Sleman, D.I. Yogyakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'unm' => array(
        'no'          => 52,
        'id'          => 'unm',
        'name'        => 'Universitas Nusa Mandiri',
        'csirtName'   => 'ACAD UNM CSIRT',
        'type'        => 'pts',
        'region'      => 'jawa',
        'province'    => 'Jakarta Timur, DKI Jakarta',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => 'https://csirt.nusamandiri.ac.id/',
        'logo_file'   => 'logo-unm.png',
        'x'           => 312.0,
        'y'           => 321.0,
        'fullDesc'    => 'Jakarta Timur, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Jakarta Timur, DKI Jakarta. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'uti' => array(
        'no'          => 53,
        'id'          => 'uti',
        'name'        => 'Universitas Teknokrat Indonesia',
        'csirtName'   => 'UTI-CSIRT',
        'type'        => 'pts',
        'region'      => 'sumatera',
        'province'    => 'Bandar Lampung, Lampung',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => '-',
        'logo_file'   => 'logo-uti.png',
        'x'           => 246.0,
        'y'           => 286.0,
        'fullDesc'    => 'Bandar Lampung, Lampung. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Bandar Lampung, Lampung. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'ut' => array(
        'no'          => 54,
        'id'          => 'ut',
        'name'        => 'Universitas Terbuka',
        'csirtName'   => 'UT-CSIRT',
        'type'        => 'ptn',
        'region'      => 'jawa',
        'province'    => 'Tangerang Selatan, Banten',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => '-',
        'logo_file'   => 'logo-ut.svg',
        'x'           => 305.0,
        'y'           => 326.0,
        'fullDesc'    => 'Tangerang Selatan, Banten. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Tangerang Selatan, Banten. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    'iainmadura' => array(
        'no'          => 55,
        'id'          => 'iainmadura',
        'name'        => 'IAIN Madura (Institut Agama Islam Negeri Madura)',
        'csirtName'   => 'IAINMadura-CSIRT',
        'type'        => 'ptkin',
        'region'      => 'jawa',
        'province'    => 'Pamekasan, Madura, Jawa Timur',
        'status'      => 'active',
        'statusText'  => 'Aktif (STR BSSN)',
        'web'         => '-',
        'logo_file'   => 'logo-iainmadura.png',
        'x'           => 380.0,
        'y'           => 350.0,
        'fullDesc'    => 'Pamekasan, Madura, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.',
        'fullDescEn'  => 'Pamekasan, Madura, Jawa Timur. Official cyber incident response team with BSSN STR registration within the national academic cyber network.',
    ),
    );
}

/**
 * Retrieve active campus dataset (Dynamic live cache if synced, otherwise baseline)
 */
function acadcsirt_get_campuses_data() {
    $synced = get_option( 'acadcsirt_live_campuses_data', false );
    if ( ! empty( $synced ) && is_array( $synced ) ) {
        return $synced;
    }
    return acadcsirt_get_baseline_campuses();
}

/**
 * Calculate accurate dynamic dataset statistics
 */
function acadcsirt_get_sync_stats() {
    $campuses = acadcsirt_get_campuses_data();
    $total = count( $campuses );
    $str_count = 0;
    $dev_count = 0;
    
    $regions = array();
    $provinces_set = array();

    foreach ( $campuses as $c ) {
        $reg = ! empty( $c['region'] ) ? $c['region'] : 'jawa';
        if ( ! isset( $regions[$reg] ) ) {
            $regions[$reg] = array( 'total' => 0, 'str' => 0, 'dev' => 0 );
        }
        $regions[$reg]['total']++;
        if ( isset( $c['status'] ) && $c['status'] === 'active' ) {
            $str_count++;
            $regions[$reg]['str']++;
        } else {
            $dev_count++;
            $regions[$reg]['dev']++;
        }

        if ( ! empty( $c['province'] ) ) {
            $parts = explode( ',', $c['province'] );
            $prov = trim( end( $parts ) );
            if ( ! empty( $prov ) ) {
                $provinces_set[$prov] = true;
            }
        }
    }

    $provinces_count = count( $provinces_set );
    if ( $provinces_count === 0 ) {
        $provinces_count = 15;
    }
    
    $last_synced = get_option( 'acadcsirt_last_sheet_sync', '' );
    if ( ! empty( $last_synced ) ) {
        $time_display = date_i18n( 'd M Y, H:i:s', strtotime( $last_synced ) );
    } else {
        $time_display = 'Belum pernah disinkronkan langsung (Menggunakan Dataset Bawaan)';
    }

    return array(
        'total'           => $total,
        'str'             => $str_count,
        'dev'             => $dev_count,
        'provinces'       => $provinces_count,
        'jawa_total'      => $regions['jawa']['total'] ?? 40,
        'jawa_str'        => $regions['jawa']['str'] ?? 32,
        'jawa_dev'        => $regions['jawa']['dev'] ?? 8,
        'sumatera_total'  => $regions['sumatera']['total'] ?? 10,
        'sumatera_str'    => $regions['sumatera']['str'] ?? 9,
        'sumatera_dev'    => $regions['sumatera']['dev'] ?? 1,
        'kalimantan_total'=> $regions['kalimantan']['total'] ?? 2,
        'kalimantan_str'  => $regions['kalimantan']['str'] ?? 1,
        'kalimantan_dev'  => $regions['kalimantan']['dev'] ?? 1,
        'sulawesi_total'  => $regions['sulawesi']['total'] ?? 2,
        'sulawesi_str'    => $regions['sulawesi']['str'] ?? 1,
        'sulawesi_dev'    => $regions['sulawesi']['dev'] ?? 1,
        'bali_total'      => $regions['bali-nusra']['total'] ?? 1,
        'bali_str'        => $regions['bali-nusra']['str'] ?? 1,
        'bali_dev'        => $regions['bali-nusra']['dev'] ?? 0,
        'last_synced'     => $time_display,
    );
}

/**
 * Core synchronization worker from Google Spreadsheet
 */
function acadcsirt_sync_from_google_sheet() {
    $sheet_id   = '1IefDg0rSiowRzjO-hNmqTM6GU962C6admoYM8rB6cU8';
    $export_url = 'https://docs.google.com/spreadsheets/d/' . $sheet_id . '/export?format=csv';

    $response = wp_remote_get( $export_url, array(
        'timeout'    => 20,
        'sslverify'  => true,
        'user-agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) ACAD-CSIRT-Sync/1.0',
    ) );

    if ( is_wp_error( $response ) ) {
        return array(
            'success' => false,
            'message' => 'Gagal menghubungi Google Sheet: ' . $response->get_error_message(),
        );
    }

    $code = wp_remote_retrieve_response_code( $response );
    if ( $code !== 200 ) {
        return array(
            'success' => false,
            'message' => 'Google Sheet mengembalikan kode respon HTTP: ' . $code,
        );
    }

    $csv_body = wp_remote_retrieve_body( $response );
    if ( empty( $csv_body ) ) {
        return array(
            'success' => false,
            'message' => 'Data CSV dari Google Sheet kosong.',
        );
    }

    // Parse CSV rows safely
    $lines = preg_split( '/\r\n|\r|\n/', trim( $csv_body ) );
    $rows  = array();
    foreach ( $lines as $line ) {
        if ( trim( $line ) === '' ) continue;
        $row = str_getcsv( $line );
        if ( ! empty( $row ) && isset( $row[0] ) && is_numeric( trim( $row[0] ) ) ) {
            $rows[] = $row;
        }
    }

    if ( empty( $rows ) ) {
        return array(
            'success' => false,
            'message' => 'Tidak ditemukan baris data kampus yang valid dalam Google Sheet.',
        );
    }

    $campuses = acadcsirt_get_campuses_data();
    
    // Map current campuses by number and name
    $by_no = array();
    foreach ( $campuses as $k => $c ) {
        $by_no[ intval( $c['no'] ) ] = $k;
    }

    $updated_count = 0;
    foreach ( $rows as $row ) {
        $no         = intval( trim( $row[0] ) );
        $name       = trim( $row[1] ?? '' );
        $status_raw = trim( $row[2] ?? '' );
        $web_raw    = trim( $row[3] ?? '' );
        
        $is_str = ( stripos( $status_raw, 'NON' ) === false ) && ( stripos( $status_raw, 'STR' ) !== false );
        $new_status      = $is_str ? 'active' : 'developing';
        $new_status_text = $is_str ? 'Aktif (STR BSSN)' : 'Proses TTIS (Belum STR)';
        
        $clean_web = $web_raw;
        if ( stripos( $clean_web, 'WEBSITE CSIRT -' ) !== false || $clean_web === '' || $clean_web === '-' ) {
            $clean_web = '-';
        }
        $clean_web = rtrim( $clean_web, '/' );
        if ( $clean_web !== '-' && stripos( $clean_web, 'http' ) !== 0 ) {
            $clean_web = 'https://' . $clean_web;
        }

        if ( isset( $by_no[ $no ] ) ) {
            $cid = $by_no[ $no ];
            $campuses[$cid]['status']     = $new_status;
            $campuses[$cid]['statusText'] = $new_status_text;
            $campuses[$cid]['web']        = $clean_web;
            $updated_count++;
        }
    }

    // Save into WordPress Options
    update_option( 'acadcsirt_live_campuses_data', $campuses );
    update_option( 'acadcsirt_last_sheet_sync', current_time( 'mysql' ) );

    $stats = acadcsirt_get_sync_stats();

    return array(
        'success' => true,
        'message' => 'Sinkronisasi berhasil! Sebanyak ' . count( $rows ) . ' kampus tersinkronisasi (STR: ' . $stats['str'] . ', Proses TTIS: ' . $stats['dev'] . ').',
        'stats'   => $stats,
    );
}

/**
 * Handle AJAX synchronization request
 */
function acadcsirt_ajax_sync_google_sheet_handler() {
    check_ajax_referer( 'acadcsirt_sync_sheet_nonce', 'nonce' );

    if ( ! current_user_can( 'manage_options' ) ) {
        wp_send_json_error( array( 'message' => 'Akses ditolak. Anda memerlukan hak Administrator.' ) );
    }

    $result = acadcsirt_sync_from_google_sheet();

    if ( $result['success'] ) {
        wp_send_json_success( $result );
    } else {
        wp_send_json_error( $result );
    }
}
add_action( 'wp_ajax_acadcsirt_sync_google_sheet', 'acadcsirt_ajax_sync_google_sheet_handler' );

/**
 * Add 1-Click Sync Button to the top WP Admin Bar
 */
function acadcsirt_add_admin_bar_sync_btn( $wp_admin_bar ) {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $wp_admin_bar->add_node( array(
        'id'    => 'acadcsirt_sync_sheet',
        'title' => '<span class="ab-icon dashicons dashicons-update" style="top:2px;"></span> <span class="ab-label" id="acadSyncBtnLabel">Sync Google Sheet</span>',
        'href'  => admin_url( 'tools.php?page=acadcsirt-sheet-sync' ),
        'meta'  => array(
            'title' => 'Sinkronkan data 55 kampus secara instan dari Google Spreadsheet resmi',
        ),
    ) );
}
add_action( 'admin_bar_menu', 'acadcsirt_add_admin_bar_sync_btn', 99 );

/**
 * Add Admin Management Page under Tools
 */
function acadcsirt_register_sync_admin_page() {
    add_management_page(
        'Sinkronisasi Google Sheet ACAD-CSIRT',
        'Sync Google Sheet',
        'manage_options',
        'acadcsirt-sheet-sync',
        'acadcsirt_render_sync_admin_page'
    );
}
add_action( 'admin_menu', 'acadcsirt_register_sync_admin_page' );

/**
 * Render the Sync Dashboard Page
 */
function acadcsirt_render_sync_admin_page() {
    $stats = acadcsirt_get_sync_stats();
    $nonce = wp_create_nonce( 'acadcsirt_sync_sheet_nonce' );
    $sheet_url = 'https://docs.google.com/spreadsheets/d/1IefDg0rSiowRzjO-hNmqTM6GU962C6admoYM8rB6cU8/edit?usp=sharing';
    ?>
    <div class="wrap" style="max-width: 950px; margin-top: 25px;">
        <h1 style="display:flex; align-items:center; gap:10px;">
            <span class="dashicons dashicons-shield-alt" style="font-size:32px; width:32px; height:32px; color:#EB5E28;"></span>
            ACAD-CSIRT &mdash; Sinkronisasi Google Spreadsheet
        </h1>
        <p style="font-size: 14px; color: #64748B;">
            Modul resmi untuk memperbarui data keanggotaan CSIRT Perguruan Tinggi secara instan dari Google Spreadsheet langsung ke server website live.
        </p>

        <div id="acadSyncAlert" style="display:none; padding: 14px 18px; border-radius: 8px; margin: 18px 0; font-size: 14px; font-weight: 500;"></div>

        <!-- Status Cards -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin: 24px 0;">
            <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:12px; padding:18px; box-shadow:0 2px 6px rgba(0,0,0,0.04);">
                <span style="font-size:12px; color:#64748B; font-weight:600; text-transform:uppercase;">Total Kampus</span>
                <div style="font-size:28px; font-weight:700; color:#0F172A; margin-top:6px;" id="statBoxTotal"><?php echo esc_html( $stats['total'] ); ?></div>
                <span style="font-size:12px; color:#10B981; font-weight:500;">Terdaftar Nasional</span>
            </div>
            <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:12px; padding:18px; box-shadow:0 2px 6px rgba(0,0,0,0.04);">
                <span style="font-size:12px; color:#64748B; font-weight:600; text-transform:uppercase;">Status STR BSSN</span>
                <div style="font-size:28px; font-weight:700; color:#10B981; margin-top:6px;" id="statBoxStr"><?php echo esc_html( $stats['str'] ); ?></div>
                <span style="font-size:12px; color:#64748B; font-weight:500;">Tersertifikasi Resmi</span>
            </div>
            <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:12px; padding:18px; box-shadow:0 2px 6px rgba(0,0,0,0.04);">
                <span style="font-size:12px; color:#64748B; font-weight:600; text-transform:uppercase;">Proses TTIS</span>
                <div style="font-size:28px; font-weight:700; color:#F59E0B; margin-top:6px;" id="statBoxDev"><?php echo esc_html( $stats['dev'] ); ?></div>
                <span style="font-size:12px; color:#64748B; font-weight:500;">Tahap Pembentukan</span>
            </div>
        </div>

        <!-- Action Box -->
        <div style="background:#FFFFFF; border:1px solid #CBD5E1; border-radius:12px; padding:24px; box-shadow:0 3px 10px rgba(0,0,0,0.05);">
            <h2 style="font-size:18px; font-weight:700; margin-top:0;">Tindakan Sinkronisasi</h2>
            <p style="color:#475569; font-size:13.5px; line-height:1.6;">
                Google Sheet Terhubung: <a href="<?php echo esc_url( $sheet_url ); ?>" target="_blank" style="color:#0284C7; font-weight:600; text-decoration:none;">Buka Google Spreadsheet <span class="dashicons dashicons-external" style="font-size:14px; vertical-align:middle;"></span></a><br>
                Terakhir Disinkronkan: <strong id="statLastSynced"><?php echo esc_html( $stats['last_synced'] ); ?></strong>
            </p>

            <div style="margin-top:20px; display:flex; gap:12px; align-items:center;">
                <button type="button" id="btnRunSheetSync" class="button button-primary button-hero" style="background:#EB5E28; border-color:#D84E1A; display:inline-flex; align-items:center; gap:8px;">
                    <span class="dashicons dashicons-update" id="syncIconSpin" style="margin-top:2px;"></span>
                    <span>Sinkronkan Data Sekarang</span>
                </button>
            </div>
        </div>
    </div>

    <script>
    jQuery(document).ready(function($) {
        $('#btnRunSheetSync').on('click', function(e) {
            e.preventDefault();
            var $btn = $(this);
            var $icon = $('#syncIconSpin');
            var $alert = $('#acadSyncAlert');

            $btn.prop('disabled', true).addClass('updating-message');
            $icon.addClass('spin');
            $alert.hide().removeClass('notice-success notice-error')
                  .css({'background': '#EFF6FF', 'border': '1px solid #BFDBFE', 'color': '#1E40AF'})
                  .html('Sedang mengunduh dan menyinkronkan dataset dari Google Spreadsheet...').fadeIn();

            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'acadcsirt_sync_google_sheet',
                    nonce: '<?php echo esc_js( $nonce ); ?>'
                },
                success: function(resp) {
                    $btn.prop('disabled', false).removeClass('updating-message');
                    $icon.removeClass('spin');
                    if (resp.success) {
                        $alert.css({'background': '#F0FDF4', 'border': '1px solid #BBF7D0', 'color': '#166534'})
                              .html('<strong>Sukses!</strong> ' + resp.data.message);
                        if (resp.data.stats) {
                            $('#statBoxTotal').text(resp.data.stats.total);
                            $('#statBoxStr').text(resp.data.stats.str);
                            $('#statBoxDev').text(resp.data.stats.dev);
                            $('#statLastSynced').text(resp.data.stats.last_synced);
                        }
                    } else {
                        $alert.css({'background': '#FEF2F2', 'border': '1px solid #FECACA', 'color': '#991B1B'})
                              .html('<strong>Gagal:</strong> ' + (resp.data.message || 'Terjadi kesalahan tidak terduga.'));
                    }
                },
                error: function(xhr, status, err) {
                    $btn.prop('disabled', false).removeClass('updating-message');
                    $icon.removeClass('spin');
                    $alert.css({'background': '#FEF2F2', 'border': '1px solid #FECACA', 'color': '#991B1B'})
                          .html('<strong>Koneksi Gagal:</strong> ' + err);
                }
            });
        });
    });
    </script>
    <style>
    .dashicons.spin {
        animation: acad-spin 1s infinite linear;
    }
    @keyframes acad-spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    </style>
    <?php
}
