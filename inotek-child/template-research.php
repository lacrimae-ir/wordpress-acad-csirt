<?php
/**
 * Template Name: ACAD-CSIRT Research Portal
 * Template Post Type: page
 *
 * Portal Mandiri HANYA KHUSUS RISET Siber Strategis Perguruan Tinggi
 * Berdiri sendiri & tidak terhubung dengan pos blog publikasi/warta konsorsium.
 * Mendukung tampilan satu halaman penuh (Full-Page Single Research Article) & Scroll Alami Mouse.
 * Mendukung sistem dwibahasa (Bilingual ID/EN) & Tema Hitam untuk Seluruh Filter Pill & Badge.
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
$asset_ver = '3.7.' . time();

// Enqueue blog & research shared styling & scripts
wp_enqueue_style( 'acadcsirt-blog-css', $theme_assets_uri . '/assets/css/acadcsirt-blog.css', array(), $asset_ver );
wp_enqueue_script( 'acadcsirt-blog-js', $theme_assets_uri . '/assets/js/acadcsirt-blog.js', array( 'jquery' ), $asset_ver, true );

// Initial language detection for server-side rendering
$req_lang = isset( $_GET['lang'] ) ? sanitize_text_field( $_GET['lang'] ) : ( isset( $_COOKIE['acad_lang'] ) ? sanitize_text_field( $_COOKIE['acad_lang'] ) : 'id' );
$is_en = ( $req_lang === 'en' );

// 6 Dedicated Independent Research Articles (1 per category matching Section 6)
$research_publications = array(
    'riset-cti' => array(
        'id'            => 'riset-cti',
        'category'      => 'cti',
        'cat_name'      => 'Cyber Threat Intelligence & Threat Detection',
        'badge_pill'    => 'Intelijen Terarah • CTI',
        'badge_pill_en' => 'Actionable Intelligence • CTI',
        'title'         => 'Pertukaran CTI Kampus & Deteksi Akurasi Tinggi Berbasis Machine Learning dengan Pemetaan MITRE ATT&CK',
        'title_en'      => 'Campus CTI Exchange & High-Accuracy Machine Learning Detection with MITRE ATT&CK Mapping',
        'date'          => '20 September 2026',
        'date_en'       => 'September 20, 2026',
        'author'        => 'ACAD-CSIRT Labs',
        'read_time'     => '6 Menit Baca',
        'read_time_en'  => '6 min read',
        'image'         => 'news-defacement.jpg',
        'excerpt'       => 'Mengubah telemetri kampus dan intelijen global menjadi wawasan terarah untuk mendeteksi, memburu, dan mencegah ancaman siber melalui pertukaran CTI antar-perguruan tinggi dan korelasi taktik MITRE ATT&CK.',
        'excerpt_en'    => 'Turn campus telemetry and global intelligence into actionable insights to detect, hunt, and prevent cyber threats through inter-university CTI exchange and MITRE ATT&CK tactics correlation.',
        'abstract'      => 'Riset arsitektur pertukaran Cyber Threat Intelligence (CTI) terpadu di sektor pendidikan tinggi Indonesia. Memanfaatkan algoritma Machine Learning untuk mendeteksi anomali telemetri kampus dengan akurasi tinggi serta pemetaan taktik, teknik, dan prosedur (TTP) musuh mengacu pada matriks MITRE ATT&CK.',
        'abstract_en'   => 'Integrated Cyber Threat Intelligence (CTI) sharing architecture research in Indonesian higher education. Utilizing Machine Learning algorithms to detect campus telemetry anomalies with high accuracy and mapping adversary tactics, techniques, and procedures (TTP) to the MITRE ATT&CK matrix.',
        'sections'      => array(
            array(
                'heading'    => '1. Latar Belakang & Urgensi CTI Sektor Akademik',
                'heading_en' => '1. Background & Urgency of Academic CTI',
                'content'    => 'Infrastruktur perguruan tinggi sering kali menjadi sasaran empuk pemindaian dan serangan siber terkoordinasi. Serangan yang terjadi di satu kampus sering kali menyasar kampus lain dalam rentang 48 jam. Tanpa pertukaran intelijen ancaman terstruktur, kampus harus menghadapi ancaman yang sama secara terisolasi. Oleh karena itu, konsorsium ACAD-CSIRT merancang platform pertukaran CTI berbasis MISP untuk mengumpulkan dan mendistribusikan indikator ancaman secara real-time.',
                'content_en' => 'Higher education infrastructure is frequently targeted by scans and coordinated cyber attacks. Attacks on one campus often target peer universities within 48 hours. Without structured threat intelligence sharing, campuses face identical threats in isolation. Therefore, the ACAD-CSIRT consortium designed a MISP-based CTI exchange to collect and distribute threat indicators in real time.'
            ),
            array(
                'heading'    => '2. Deteksi Anomali Berbasis Machine Learning & Analitik Telemetri',
                'heading_en' => '2. Machine Learning Anomaly Detection & Telemetry Analytics',
                'content'    => 'Data telemetri dari firewall, proxy, dan server DNS kampus dianalisis menggunakan model machine learning klasifikasi anomali. Model ini dilatih menggunakan dataset lalu lintas akademik untuk membedakan antara lonjakan trafik wajar (misalnya saat registrasi KRS/CBT) dan aktivitas serangan berbasis botnet atau credential stuffing.',
                'content_en' => 'Campus firewall, proxy, and DNS telemetry data are analyzed using ML anomaly classification models. These models are trained on academic traffic datasets to distinguish legitimate traffic spikes (such as course registration or online exams) from botnet or credential-stuffing attacks.'
            ),
            array(
                'heading'    => '3. Pemodelan & Perburuan Ancaman Berbasis MITRE ATT&CK',
                'heading_en' => '3. MITRE ATT&CK Threat Modeling & Proactive Hunting',
                'content'    => 'Seluruh indikator kompromi (IoC) dan pola serangan yang terdeteksi secara otomatis dipetakan ke taktik dan teknik MITRE ATT&CK. Pemetaan ini memungkinkan tim CSIRT kampus memahami tahapan rantai serangan (cyber kill chain) penyerang dan segera menerapkan mitigasi defensif pada perimeter jaringan.',
                'content_en' => 'Detected indicators of compromise (IoCs) and attack patterns are automatically mapped to MITRE ATT&CK tactics and techniques, enabling university CSIRTs to comprehend cyber kill chains and enforce defenses across network perimeters.'
            ),
            array(
                'heading'    => '4. Kesimpulan & Rekomendasi Pertahanan Proaktif',
                'heading_en' => '4. Conclusion & Proactive Defense Recommendations',
                'content'    => 'Integrasi CTI real-time dan analitik telemetri Machine Learning terbukti memangkas waktu Mean Time to Detect (MTTD) hingga 70%. Konsorsium merekomendasikan setiap perguruan tinggi untuk mengintegrasikan feed MISP ACAD-CSIRT ke sistem SIEM/SOC internal masing-masing.',
                'content_en' => 'Real-time CTI integration and ML telemetry analytics cut Mean Time to Detect (MTTD) by up to 70%. The consortium strongly advises all member institutions to ingest ACAD-CSIRT MISP feeds into internal SIEM/SOC platforms.'
            ),
        ),
        'citation'      => 'ACAD-CSIRT Threat Intel Community (2026). "Campus CTI Exchange and ML-Based High-Accuracy Detection with MITRE ATT&CK Mapping". Journal of Academic Cyber Defense, Vol. 4, No. 3, pp. 45-62.'
    ),
    'riset-dfir' => array(
        'id'            => 'riset-dfir',
        'category'      => 'dfir',
        'cat_name'      => 'Incident Response & Digital Forensics',
        'badge_pill'    => 'Investigasi & Pemulihan • DFIR',
        'badge_pill_en' => 'Investigate & Recover • DFIR',
        'title'         => 'Metodologi Triage Tanggap Insiden Siber Berbantuan AI & Preservasi Bukti Digital Forensik Memori Kampus',
        'title_en'      => 'AI-Assisted Cyber Incident Response Triage Methodology & Campus Memory Digital Forensics Preservation',
        'date'          => '18 September 2026',
        'date_en'       => 'September 18, 2026',
        'author'        => 'ACAD-CSIRT Labs',
        'read_time'     => '7 Menit Baca',
        'read_time_en'  => '7 min read',
        'image'         => 'news-audiensi-bssn.jpg',
        'excerpt'       => 'Mengurangi waktu dan upaya investigasi serta respons insiden siber kampus melalui triage penanganan cepat berbantuan AI, pengumpulan barang bukti digital, dan rekonstruksi linimasa serangan komprehensif.',
        'excerpt_en'    => 'Reduce time and effort required to investigate and respond to campus cyber incidents through AI-assisted rapid triage, digital evidence collection, and comprehensive attack timeline reconstruction.',
        'abstract'      => 'Serangan siber modern menuntut respons tanggap insiden yang cepat dan preservasi rantai bukti digital (chain of custody) yang sahih secara hukum. Riset ini menetapkan metodologi triage insiden berbantuan AI, analisis malware mendalam, serta preservasi bukti memori volatil (RAM) sesuai pedoman RFC 2350 dan TTIS BSSN.',
        'abstract_en'   => 'Modern cyber attacks demand rapid incident response and legally admissible chain of custody preservation. This research establishes an AI-assisted incident triage methodology, in-depth malware analysis, and volatile memory (RAM) forensic preservation adhering to RFC 2350 and BSSN TTIS standards.',
        'sections'      => array(
            array(
                'heading'    => '1. Tantangan Triage Insiden pada Jaringan Perguruan Tinggi',
                'heading_en' => '1. Incident Triage Challenges in Academic Networks',
                'content'    => 'Kompleksitas jaringan kampus yang mencakup jaringan mahasiswa, dosen, laboratorium riset, dan pusat data menyulitkan identifikasi sumber infeksi awal. Kesalahan penanganan awal seperti langsung mematikan server dapat melenyapkan artefak bukti penting yang hanya tersimpan di memori RAM.',
                'content_en' => 'Academic network heterogeneity spanning student Wi-Fi, faculty systems, research labs, and data centers complicates source infection identification. Improper initial response such as immediate shutdowns destroys critical volatile RAM evidence.'
            ),
            array(
                'heading'    => '2. Triage Cepat Berbantuan AI & Rekonstruksi Linimasa Serangan',
                'heading_en' => '2. AI-Assisted Rapid Triage & Attack Timeline Reconstruction',
                'content'    => 'Model AI asistensi triage mengagregasi log insiden dari berbagai endpoint, mengekstrak korelasi event, dan secara otomatis menyusun linimasa kronologis serangan dari tahap initial access hingga lateral movement, mempermudah analis mengisolasi host yang terdampak.',
                'content_en' => 'AI triage models aggregate endpoint incident logs, extract event correlations, and automatically construct chronological attack timelines from initial access to lateral movement, simplifying compromised host containment.'
            ),
            array(
                'heading'    => '3. Prosedur Forensik Memori & Analisis Malware Jaringan',
                'heading_en' => '3. Volatile Memory Forensics & Network Malware Analysis',
                'content'    => 'SOP forensik yang dikembangkan memandu teknisi kampus melakukan live forensic RAM capture menggunakan tools open-source terstandarisasi guna mengekstrak kunci enkripsi ransomware, fileless malware injection, dan koneksi command-and-control (C2) tersembunyi.',
                'content_en' => 'Developed forensics SOPs guide campus engineers in performing live RAM captures with standardized open-source utilities to extract ransomware keys, fileless malware injections, and hidden C2 beacons.'
            ),
            array(
                'heading'    => '4. Kesimpulan & Panduan SOP Operasional Insiden',
                'heading_en' => '4. Conclusion & Incident SOP Guidance',
                'content'    => 'Framework investigasi DFIR ini telah disahkan sebagai SOP rujukan konsorsium dan diselaraskan dengan standar penanganan insiden siber nasional Badan Siber dan Sandi Negara (BSSN).',
                'content_en' => 'This DFIR framework has been ratified as an official consortium operating guideline aligned with national standards defined by the National Cyber and Crypto Agency (BSSN).'
            ),
        ),
        'citation'      => 'ACAD-CSIRT Forensics Taskforce (2026). "AI-Assisted Incident Triage and Memory Forensics Preservation Framework for University IT Infrastructures". RFC 2350 Compliant Operational Manual.'
    ),
    'riset-vulnerability' => array(
        'id'            => 'riset-vulnerability',
        'category'      => 'vulnerability',
        'cat_name'      => 'Vulnerability & Exposure Management',
        'badge_pill'    => 'Reduksi Risiko • Ketahanan',
        'badge_pill_en' => 'Reduce Risk • Resilience',
        'title'         => 'Manajemen Attack Surface Kampus & Prioritasi Remediasi Berbasis Risiko Serta Prediksi Eksploit CVE/CWE',
        'title_en'      => 'Campus Attack Surface Management & Risk-Based Remediation Prioritization with CVE/CWE Exploit Prediction',
        'date'          => '16 September 2026',
        'date_en'       => 'September 16, 2026',
        'author'        => 'ACAD-CSIRT Labs',
        'read_time'     => '5 Menit Baca',
        'read_time_en'  => '5 min read',
        'image'         => 'kegiatan-summit-delegates.png',
        'excerpt'       => 'Memprioritaskan dan memitigasi risiko nyata berdasarkan ancaman, nilai aset akademik, dan potensi eksploitasi melalui manajemen attack surface kampus serta pemetaan kerentanan CVE/CWE terarah.',
        'excerpt_en'    => 'Prioritize and mitigate real risks based on threat, academic asset value, and exploitability through campus attack surface management and targeted CVE/CWE mapping.',
        'abstract'      => 'Banyaknya portal akademik, repositori riset, dan subdomain yang tersebar di perguruan tinggi menciptakan attack surface yang luas. Penelitian ini merumuskan model continuous exposure management dengan skor prioritas remediasi berbasis probabilitas eksploitasi aktif dan nilai aset akademik kritis.',
        'abstract_en'   => 'Sprawling academic portals, research repositories, and subdomains across universities create an expansive attack surface. This research formulates a continuous exposure management model with risk-based remediation priority scoring driven by active exploitation probability and critical academic asset value.',
        'sections'      => array(
            array(
                'heading'    => '1. Lanskap Attack Surface Eksternal Perguruan Tinggi',
                'heading_en' => '1. External Higher Education Attack Surface Landscape',
                'content'    => 'Riset terhadap ratusan domain .ac.id mengungkapkan ribuan service terbuka dan aplikasi web legacy yang tidak lagi dipelihara namun masih terhubung ke jaringan kampus, menjadi sasaran utama eksploitasi massal.',
                'content_en' => 'Investigation into hundreds of .ac.id domains revealed thousands of exposed services and unmaintained legacy web apps remaining connected to university backbones, forming primary vectors for mass exploitation.'
            ),
            array(
                'heading'    => '2. Intelijen Eksploitasi & Pemetaan Terarah CVE/CWE',
                'heading_en' => '2. Exploit Intelligence & Targeted CVE/CWE Mapping',
                'content'    => 'Tidak semua kerentanan (CVE) memiliki tingkat ancaman yang sama. Riset ini mengintegrasikan feed Exploit Prediction Scoring System (EPSS) dan CISA Known Exploited Vulnerabilities (KEV) untuk membedakan antara celah teoritis dan celah yang aktif dieksploitasi di alam liar.',
                'content_en' => 'Not all CVEs pose equal risk. This research fuses Exploit Prediction Scoring System (EPSS) and CISA KEV feeds to distinguish purely theoretical flaws from vulnerabilities actively weaponized in the wild.'
            ),
            array(
                'heading'    => '3. Matriks Prioritasi Remediasi Berbasis Nilai Aset Akademik',
                'heading_en' => '3. Remediation Prioritization Matrix Based on Academic Asset Value',
                'content'    => 'Algoritma prioritasi memperhitungkan dampak bisnis/akademik (seperti database nilai mahasiswa, server jurnal terindeks, dan sistem keuangan) sehingga tim IT kampus dapat memfokuskan sumber daya remediasi pada 5% celah paling berisiko tinggi terlebih dahulu.',
                'content_en' => 'Prioritization algorithms weigh academic impact (such as student grade databases, indexed journals, and financial portals), allowing IT teams to direct patching resources toward the top 5% highest-risk exposures.'
            ),
            array(
                'heading'    => '4. Kesimpulan & Rekomendasi Hardening Berkelanjutan',
                'heading_en' => '4. Conclusion & Continuous Hardening Guidance',
                'content'    => 'Implementasi continuous exposure management berhasil menurunkan tingkat paparan risiko kampus hingga 65% dalam 6 bulan pemantauan aktif.',
                'content_en' => 'Implementing continuous exposure management reduced measurable university exposure levels by up to 65% within six months of deployment.'
            ),
        ),
        'citation'      => 'ACAD-CSIRT Vulnerability Taskforce (2026). "Continuous Exposure Management and Risk-Based Remediation Prioritization in Indonesian Higher Education". ACAD-CSIRT Technical Guidelines Series, Doc ID: ACAD-TG-2026-05.'
    ),
    'riset-honeypot' => array(
        'id'            => 'riset-honeypot',
        'category'      => 'honeypot',
        'cat_name'      => 'Cyber Deception & Honeypot Research',
        'badge_pill'    => 'Observasi & Deception • Lab Aktif',
        'badge_pill_en' => 'Deceive & Learn • Active Lab',
        'title'         => 'Implementasi High-Interaction Honeypot Terdistribusi & Deception Adaptif pada Jaringan Kampus Nasional',
        'title_en'      => 'Distributed High-Interaction Honeypot Implementation & Adaptive Deception on National Campus Networks',
        'date'          => '14 September 2026',
        'date_en'       => 'September 14, 2026',
        'author'        => 'ACAD-CSIRT Labs',
        'read_time'     => '6 Menit Baca',
        'read_time_en'  => '6 min read',
        'image'         => 'kegiatan-soc-lab.png',
        'excerpt'       => 'Memanfaatkan teknologi deception untuk mengamati penyerang, mengekstraksi intelijen ancaman, dan memperkuat pertahanan melalui sensor honeypot terdistribusi, pemodelan TTP, dan umpan adaptif IoT/IPv6.',
        'excerpt_en'    => 'Leverage deception technology to observe attackers, extract threat intelligence, and strengthen defenses through distributed honeypot sensors, TTP modeling, and adaptive IoT/IPv6 decoys.',
        'abstract'      => 'Penyebaran sensor deception terdistribusi di lingkungan server universitas memungkinkan konsorsium ACAD-CSIRT mendeteksi dan mengisolasi serangan siber sebelum menyentuh sistem produksi utama kampus. Dalam pengujian 90 hari di kampus anggota, sistem berhasil mengidentifikasi 18 varian payload zero-day baru dan jutaan percobaan intrusi otomatis.',
        'abstract_en'   => 'Deploying distributed deception sensors across university server environments allows the ACAD-CSIRT consortium to detect and isolate cyber attacks before they reach core campus production systems. In a 90-day multi-campus trial, the system identified 18 novel zero-day payload variants and millions of automated intrusion attempts.',
        'sections'      => array(
            array(
                'heading'    => '1. Latar Belakang & Urgensi Riset Deception',
                'heading_en' => '1. Background & Urgency of Deception Research',
                'content'    => 'Pendekatan pertahanan siber pasif berbasis signature sering kali terlambat mengantisipasi serangan baru. Konsorsium ACAD-CSIRT menginisiasi riset perancangan honeynet terdistribusi nasional untuk mengubah paradigma dari sekadar bertahan menjadi aktif menjebak dan mempelajari taktik penyerang.',
                'content_en' => 'Passive signature-based defense repeatedly lags behind newly forged exploits. ACAD-CSIRT initiated distributed national honeynet research to transition from passive defense into active adversary engagement and telemetry capture.'
            ),
            array(
                'heading'    => '2. Arsitektur Deception Terdistribusi & Umpan Adaptif',
                'heading_en' => '2. Distributed Deception Architecture & Adaptive Decoys',
                'content'    => 'Arsitektur penelitian menggabungkan node low-interaction untuk emulasi protokol massal dengan sandbox high-interaction yang dilengkapi sistem operasi virtual terisolasi. Sensor cerdas ini mengemulasi perangkat IoT kampus, server webmail, dan database akademik untuk menarik perhatian botnet penyerang.',
                'content_en' => 'The architecture combines low-interaction nodes for high-volume protocol emulation with high-interaction sandboxes in isolated virtual environments. Decoys emulate campus IoT devices, webmail portals, and database clusters to bait botnets.'
            ),
            array(
                'heading'    => '3. Pemodelan Perilaku Penyerang & Ekstraksi TTP',
                'heading_en' => '3. Adversary Behavior Modeling & TTP Extraction',
                'content'    => 'Seluruh telemetri interaksi keystroke, command injection, dan payload biner yang diunggah penyerang diisolasi dan diekstraksi hash signature-nya secara otomatis, menghasilkan feed indikator serangan baru bagi firewall kampus anggota.',
                'content_en' => 'Keystrokes, command injections, and uploaded binary payloads are safely recorded and cryptographically hashed, automatically generating actionable threat feeds for member firewalls.'
            ),
            array(
                'heading'    => '4. Kesimpulan & Rekomendasi Implementasi',
                'heading_en' => '4. Conclusion & Deployment Guidelines',
                'content'    => 'Implementasi honeypot terdistribusi terbukti memangkas waktu deteksi secara signifikan. Tim ACAD-CSIRT merekomendasikan setiap universitas anggota untuk mengalokasikan setidaknya 1 subnet virtual terisolasi sebagai sensor deception aktif.',
                'content_en' => 'Distributed honeypots significantly slash initial detection times. ACAD-CSIRT recommends each member university allocate at least one isolated virtual subnet for active deception sensing.'
            ),
        ),
        'citation'      => 'ACAD-CSIRT Labs & Indonesia Honeynet Project (2026). "Distributed High-Interaction Honeypot Implementation on Indonesian Higher Education Networks". Journal of Academic Cyber Defense, Vol. 4, No. 2, pp. 112-128.'
    ),
    'riset-soc-ai' => array(
        'id'            => 'riset-soc-ai',
        'category'      => 'soc-ai',
        'cat_name'      => 'Security Automation, SOC and AI',
        'badge_pill'    => 'Otomasi & Korelasi • SOC AI',
        'badge_pill_en' => 'Automate & Correlate • SOC AI',
        'title'         => 'Blueprint Arsitektur SOC Berbantuan AI, Orkestrasi Alur Kerja SOAR & Playbook Otomatisasi Triage Kampus',
        'title_en'      => 'AI-Assisted Modular SOC Architecture Blueprint, SOAR Playbooks & University Triage Automation',
        'date'          => '12 September 2026',
        'date_en'       => 'September 12, 2026',
        'author'        => 'ACAD-CSIRT Labs',
        'read_time'     => '7 Menit Baca',
        'read_time_en'  => '7 min read',
        'image'         => 'kegiatan-soc-dashboard.png',
        'excerpt'       => 'Mengotomasi konversi data keamanan menjadi keputusan analis menggunakan kecerdasan buatan, penyaringan alert berbasis ML, orkestrasi alur kerja SOAR, dan model LLM keamanan Explainable AI.',
        'excerpt_en'    => 'Automate security data conversion into analyst decisions using artificial intelligence, ML-based alert filtering, SOAR workflow orchestration, and Explainable AI security LLM models.',
        'abstract'      => 'Perguruan tinggi memerlukan pusat komando keamanan siber (SOC) yang adaptif, efisien biaya, dan berkinerja tinggi. Riset ini memformulasikan blueprint arsitektur SOC modular berbasis open-source yang dipadukan dengan Security Orchestration, Automation, and Response (SOAR) dan model AI keamanan untuk otomasi triage penanganan insiden.',
        'abstract_en'   => 'Higher education requires an adaptive, cost-effective, high-performance Security Operations Center (SOC). This research formulates an open-source modular SOC architecture blueprint combined with SOAR orchestration and security AI models for automated incident triage and response.',
        'sections'      => array(
            array(
                'heading'    => '1. Kebutuhan SOC & Otomasi di Sektor Pendidikan Tinggi',
                'heading_en' => '1. Urgent Need for SOC & Automation in Higher Education',
                'content'    => 'Volume alert keamanan yang mencapai puluhan ribu per hari menuntut otomatisasi. Blueprint stack modular open-source yang terstandarisasi terbukti mampu menghasilkan kapabilitas deteksi setara enterprise SOC dengan efisiensi biaya infrastruktur hingga 80%.',
                'content_en' => 'Security alert volumes exceeding tens of thousands per day require automated triage. Standardized open-source modular architectures achieve enterprise-grade SOC capabilities at up to 80% infrastructure cost savings.'
            ),
            array(
                'heading'    => '2. Penyaringan Alert Berbasis Machine Learning & Aturan Sigma',
                'heading_en' => '2. Machine Learning Alert Filtering & Sigma Rules',
                'content'    => 'Pipeline korelasi alert menggunakan model ML untuk memfilter false-positive alert dan mengelompokkan insiden terkait menjadi satu tiket investigasi tunggal, menghemat hingga 85% waktu kerja analis Tier-1 SOC.',
                'content_en' => 'Alert correlation pipelines use ML models to suppress false positives and group related events into single investigation tickets, saving Tier-1 analysts up to 85% of triage time.'
            ),
            array(
                'heading'    => '3. Playbook Otomasi SOAR untuk Perlindungan SIAKAD & CBT',
                'heading_en' => '3. SOAR Automation Playbooks for Academic Systems & CBT',
                'content'    => 'Playbook otomatis menangani serangan brute force dan credential stuffing pada server nilai dan ujian online (CBT) dengan memicu isolasi sesi anomali dan pemblokiran IP pada perimeter firewall dalam waktu kurang dari 3 detik.',
                'content_en' => 'Automated playbooks mitigate brute-force and credential stuffing against grading systems and online examination servers (CBT) by isolating anomalous sessions and enforcing firewall blocks within 3 seconds.'
            ),
            array(
                'heading'    => '4. Model LLM Keamanan & Explainable AI',
                'heading_en' => '4. Security LLM Models & Explainable AI',
                'content'    => 'Pemanfaatan model AI lokal memberikan rekomendasi langkah remediasi dalam bahasa alami kepada operator kampus, mempercepat penanganan insiden dari rata-rata 45 menit menjadi kurang dari 4 menit.',
                'content_en' => 'Localized security LLMs deliver natural language remediation guidance to campus operators, cutting incident response handling from an average of 45 minutes to under 4 minutes.'
            ),
        ),
        'citation'      => 'ACAD-CSIRT Architecture Group (2026). "AI-Driven Modular SOC Architecture and SOAR Playbooks for University IT Infrastructure". ACAD-CSIRT Technical Guidelines Series, Doc ID: ACAD-TG-2026-03.'
    ),
    'riset-education' => array(
        'id'            => 'riset-education',
        'category'      => 'education',
        'cat_name'      => 'Cybersecurity Education & Human Factors',
        'badge_pill'    => 'Kapasitas SDM • Budaya',
        'badge_pill_en' => 'Build People • Workforce',
        'title'         => 'Model Student-Operated SOC & Kerangka Uji Kerentanan Phishing Berbasis Kerangka Kerja NICE + SKKNI',
        'title_en'      => 'Student-Operated SOC Model & Phishing Susceptibility Testing Framework Aligned with NICE & SKKNI',
        'date'          => '10 September 2026',
        'date_en'       => 'September 10, 2026',
        'author'        => 'ACAD-CSIRT Labs',
        'read_time'     => '5 Menit Baca',
        'read_time_en'  => '5 min read',
        'image'         => 'gallery-1.jpg',
        'excerpt'       => 'Mengembangkan kapasitas individu sivitas, membangun budaya sadar keamanan informasi, dan mencetak talenta pertahanan siber melalui uji kerentanan phishing, simulasi cyber range, dan model student-operated SOC.',
        'excerpt_en'    => 'Develop individual campus capacity, build security awareness culture, and cultivate cyber defense talent through phishing tests, cyber range drills, and student-operated SOC models.',
        'abstract'      => 'Faktor manusia memegang peranan krusial dalam pertahanan siber kampus. Riset ini merumuskan metodologi evaluasi uji kerentanan phishing berkala bagi sivitas akademika, perancangan simulasi cyber range aplikatif, dan model operasional SOC yang dikelola mahasiswa (Student-Operated SOC) selaras dengan kerangka kompetensi NICE dan SKKNI.',
        'abstract_en'   => 'Human factors play a vital role in campus cybersecurity. This research formulates a periodic phishing susceptibility evaluation methodology, practical cyber range simulations, and student-operated SOC operational models aligned with NICE and SKKNI competency frameworks.',
        'sections'      => array(
            array(
                'heading'    => '1. Faktor Manusia sebagai Perimeter Keamanan Utama',
                'heading_en' => '1. Human Factors as the Core Security Perimeter',
                'content'    => 'Lebih dari 80% insiden kebocoran data di lingkungan universitas berakar dari rekayasa sosial (phishing) yang mengecoh dosen atau mahasiswa. Edukasi keamanan siber yang berkelanjutan dan berbasis simulasi terbukti jauh lebih efektif daripada sosialisasi teoritis satu arah.',
                'content_en' => 'Over 80% of university data breaches stem from social engineering (phishing) targeting faculty or students. Simulation-based continuous cybersecurity education proves far more effective than static theoretical briefings.'
            ),
            array(
                'heading'    => '2. Uji Kerentanan Phishing Berkala & Metrik Kesadaran',
                'heading_en' => '2. Phishing Susceptibility Drills & Awareness Metrics',
                'content'    => 'Riset ini menyajikan kerangka kerja simulasi phishing etis berkala untuk mengukur tingkat Click-Rate dan Report-Rate di kalangan sivitas akademika, disertai modul edukasi instan interaktif bagi pengguna yang terjebak simulasi.',
                'content_en' => 'This research delivers an ethical phishing exercise framework measuring Click-Rate and Report-Rate across academic staff, coupled with immediate micro-learning modules for lured users.'
            ),
            array(
                'heading'    => '3. Laboratorium Student-Operated SOC & Cyber Range',
                'heading_en' => '3. Student-Operated SOC Laboratory & Cyber Range',
                'content'    => 'Model inovatif di mana mahasiswa program studi keamanan siber dilibatkan langsung mengoperasikan sistem pemantauan SOC kampus di bawah supervisi dosen ahli. Pendekatan ini sekaligus mencetak talenta analis keamanan siber siap kerja.',
                'content_en' => 'An innovative model placing cybersecurity undergraduates directly in campus SOC operational monitoring shifts under faculty mentorship, producing job-ready cyber defense analysts.'
            ),
            array(
                'heading'    => '4. Kesimpulan & Penyelarasan Kurikulum NICE + SKKNI',
                'heading_en' => '4. Conclusion & NICE + SKKNI Curriculum Alignment',
                'content'    => 'Silabus dan modul pelatihan konsorsium telah diselaraskan dengan National Initiative for Cybersecurity Education (NICE) dan Standar Kompetensi Kerja Nasional Indonesia (SKKNI) Bidang Keamanan Informasi.',
                'content_en' => 'Consortium syllabi and training modules have been harmonized with the National Initiative for Cybersecurity Education (NICE) and Indonesian National Work Competency Standards (SKKNI).'
            ),
        ),
        'citation'      => 'ACAD-CSIRT Human Factors Research Wing (2026). "Student-Operated SOC Models and Phishing Susceptibility Framework Aligned with NICE & SKKNI". Higher Education Cybersecurity Review, Vol. 3, Issue 1, 2026.'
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

/* Single Research Article Styling */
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
html[data-theme="light"] .acad-research-abstract-card {
    background: rgba(248, 250, 252, 0.9);
    border-color: rgba(226, 232, 240, 0.9);
}
.acad-research-abstract-title {
    font-family: var(--font-heading);
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--csirt-terracotta-bright);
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
    font-size: 1.35rem;
    font-weight: 800;
    color: var(--csirt-text-light);
    margin-bottom: 12px;
    padding-bottom: 8px;
    border-bottom: 1px solid var(--csirt-card-border);
}
.acad-research-section-box div {
    font-family: var(--font-sans);
    font-size: 1.05rem;
    line-height: 1.85;
    color: var(--csirt-text-light);
}
.acad-citation-card {
    background: rgba(15, 23, 42, 0.5);
    border: 1px dashed var(--csirt-card-border);
    border-radius: 12px;
    padding: 20px 24px;
    margin-top: 40px;
    font-family: var(--font-mono);
    font-size: 0.88rem;
    color: var(--csirt-text-muted);
}
html[data-theme="light"] .acad-citation-card {
    background: #F1F5F9;
    border-color: #CBD5E1;
}
.acad-citation-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
    font-family: var(--font-heading);
    font-weight: 700;
    color: var(--csirt-text-light);
}
</style>

<!-- Top Island Navbar (Identical to Home & Blog) -->
<?php get_template_part( 'inc/island-navbar' ); ?>

<div class="acad-blog-page-wrapper">

<?php if ( $current_paper ) : 
    // =========================================================================
    // DEDICATED FULL SINGLE RESEARCH ARTICLE VIEW
    // =========================================================================
    $upload_dir = home_url( '/wp-content/uploads/acadcsirt/' );
    $thumb_url  = $upload_dir . $current_paper['image'];
    $paper_title = $is_en ? $current_paper['title_en'] : $current_paper['title'];
    $paper_abstract = $is_en ? $current_paper['abstract_en'] : $current_paper['abstract'];
    $paper_pill = $is_en ? $current_paper['badge_pill_en'] : $current_paper['badge_pill'];
    $paper_date = $is_en ? $current_paper['date_en'] : $current_paper['date'];
    $paper_read_time = $is_en ? $current_paper['read_time_en'] : $current_paper['read_time'];
?>
    <main class="acad-blog-container">
        <article class="acad-single-article acad-research-single-wrap" data-research-id="<?php echo esc_attr( $current_paper['id'] ); ?>" data-story-id="<?php echo esc_attr( $current_paper['id'] ); ?>">
            <!-- Back to Research Portal Navigation -->
            <div style="margin-bottom: 24px;">
                <a href="<?php echo esc_url( home_url( '/riset/' ) ); ?>" class="acad-read-link" data-lang-id="&lt;i class=&quot;fa-solid fa-arrow-left&quot;&gt;&lt;/i&gt; Kembali ke Portal Riset" data-lang-en="&lt;i class=&quot;fa-solid fa-arrow-left&quot;&gt;&lt;/i&gt; Back to Research Portal">
                    <i class="fa-solid fa-arrow-left"></i> <?php echo $is_en ? 'Back to Research Portal' : 'Kembali ke Portal Riset'; ?>
                </a>
            </div>

            <header class="acad-single-header">
                <!-- Badges & Status Pill (All Black) -->
                <div style="margin-bottom: 14px; display: flex; justify-content: center; gap: 10px; flex-wrap: wrap;">
                    <span class="acad-card-badge acad-badge-<?php echo esc_attr( $current_paper['category'] ); ?>" style="position: static; font-size: 0.84rem; padding: 6px 16px;">
                        <i class="fa-solid fa-microchip"></i> <?php echo esc_html( $current_paper['cat_name'] ); ?>
                    </span>
                    <span class="acad-status-badge-bilingual" data-lang-id="&lt;i class=&quot;fa-solid fa-circle-check&quot; style=&quot;color: var(--csirt-terracotta-bright);&quot;&gt;&lt;/i&gt; <?php echo esc_attr( $current_paper['badge_pill'] ); ?>" data-lang-en="&lt;i class=&quot;fa-solid fa-circle-check&quot; style=&quot;color: var(--csirt-terracotta-bright);&quot;&gt;&lt;/i&gt; <?php echo esc_attr( $current_paper['badge_pill_en'] ); ?>" style="display: inline-flex; align-items: center; gap: 6px; background: rgba(0, 0, 0, 0.85); border: 1px solid rgba(255, 255, 255, 0.2); color: #FFFFFF; font-family: var(--font-heading); font-size: 0.80rem; font-weight: 600; padding: 6px 14px; border-radius: 9999px;">
                        <i class="fa-solid fa-circle-check" style="color: var(--csirt-terracotta-bright);"></i> <?php echo esc_html( $paper_pill ); ?>
                    </span>
                </div>

                <h1 class="acad-single-title" data-lang-id="<?php echo esc_attr( $current_paper['title'] ); ?>" data-lang-en="<?php echo esc_attr( $current_paper['title_en'] ); ?>" style="max-width: 860px; margin: 0 auto 16px;">
                    <?php echo esc_html( $paper_title ); ?>
                </h1>

                <div class="acad-card-meta" style="justify-content: center; gap: 20px;">
                    <span class="acad-card-date" data-lang-id="&lt;i class=&quot;fa-regular fa-calendar&quot;&gt;&lt;/i&gt; <?php echo esc_attr( $current_paper['date'] ); ?>" data-lang-en="&lt;i class=&quot;fa-regular fa-calendar&quot;&gt;&lt;/i&gt; <?php echo esc_attr( $current_paper['date_en'] ); ?>">
                        <i class="fa-regular fa-calendar"></i> <?php echo esc_html( $paper_date ); ?>
                    </span>
                    <span><i class="fa-solid fa-shield-halved"></i> <?php echo esc_html( $current_paper['author'] ); ?></span>
                    <span class="acad-read-time" data-lang-id="&lt;i class=&quot;fa-regular fa-clock&quot;&gt;&lt;/i&gt; <?php echo esc_attr( $current_paper['read_time'] ); ?>" data-lang-en="&lt;i class=&quot;fa-regular fa-clock&quot;&gt;&lt;/i&gt; <?php echo esc_attr( $current_paper['read_time_en'] ); ?>">
                        <i class="fa-regular fa-clock"></i> <?php echo esc_html( $paper_read_time ); ?>
                    </span>
                    <span style="color: var(--csirt-terracotta-bright);"><i class="fa-solid fa-stamp"></i> Peer-Reviewed Consortium Paper</span>
                </div>
            </header>

            <!-- Featured High-Resolution Image -->
            <div style="text-align: center; margin-bottom: 36px;">
                <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $paper_title ); ?>" class="acad-single-featured-img" style="border-radius: 18px; box-shadow: none !important; max-height: 440px; width: 100%; object-fit: cover;">
            </div>

            <!-- Executive Summary / Abstract Box -->
            <div class="acad-research-abstract-card">
                <div class="acad-research-abstract-title" data-lang-id="&lt;i class=&quot;fa-solid fa-book-open-reader&quot;&gt;&lt;/i&gt; Abstrak Riset &amp; Ringkasan Eksekutif" data-lang-en="&lt;i class=&quot;fa-solid fa-book-open-reader&quot;&gt;&lt;/i&gt; Research Abstract &amp; Executive Summary">
                    <i class="fa-solid fa-book-open-reader"></i> <?php echo $is_en ? 'Research Abstract & Executive Summary' : 'Abstrak Riset & Ringkasan Eksekutif'; ?>
                </div>
                <p class="acad-research-abstract-text" data-lang-id="<?php echo esc_attr( $current_paper['abstract'] ); ?>" data-lang-en="<?php echo esc_attr( $current_paper['abstract_en'] ); ?>" style="font-family: var(--font-sans); font-size: 1.02rem; line-height: 1.8; color: var(--csirt-text-light); margin: 0;">
                    <?php echo esc_html( $paper_abstract ); ?>
                </p>
            </div>

            <!-- Full Academic Paper Body -->
            <div class="acad-single-content">
                <?php foreach ( $current_paper['sections'] as $sec ) : 
                    $h_text = $is_en && ! empty( $sec['heading_en'] ) ? $sec['heading_en'] : $sec['heading'];
                    $c_text = $is_en && ! empty( $sec['content_en'] ) ? $sec['content_en'] : $sec['content'];
                    $h_en   = ! empty( $sec['heading_en'] ) ? $sec['heading_en'] : $sec['heading'];
                    $c_en   = ! empty( $sec['content_en'] ) ? $sec['content_en'] : $sec['content'];
                ?>
                    <div class="acad-research-section-box">
                        <h3 data-lang-id="<?php echo esc_attr( $sec['heading'] ); ?>" data-lang-en="<?php echo esc_attr( $h_en ); ?>"><?php echo esc_html( $h_text ); ?></h3>
                        <div data-lang-id="<?php echo esc_attr( $sec['content'] ); ?>" data-lang-en="<?php echo esc_attr( $c_en ); ?>"><?php echo $c_text; ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Citation Box -->
            <div class="acad-citation-card">
                <div class="acad-citation-header">
                    <span data-lang-id="&lt;i class=&quot;fa-solid fa-quote-left&quot; style=&quot;color: var(--csirt-terracotta-bright);&quot;&gt;&lt;/i&gt; Format Sitasi Akademik:" data-lang-en="&lt;i class=&quot;fa-solid fa-quote-left&quot; style=&quot;color: var(--csirt-terracotta-bright);&quot;&gt;&lt;/i&gt; Academic Citation Format:">
                        <i class="fa-solid fa-quote-left" style="color: var(--csirt-terracotta-bright);"></i> <?php echo $is_en ? 'Academic Citation Format:' : 'Format Sitasi Akademik:'; ?>
                    </span>
                    <button type="button" class="btn-org-primary" style="padding: 4px 12px; font-size: 0.78rem;" data-lang-id="&lt;i class=&quot;fa-solid fa-copy&quot;&gt;&lt;/i&gt; Salin Sitasi" data-lang-en="&lt;i class=&quot;fa-solid fa-copy&quot;&gt;&lt;/i&gt; Copy Citation" onclick="navigator.clipboard.writeText('<?php echo esc_js( $current_paper['citation'] ); ?>'); alert('Sitasi berhasil disalin ke clipboard!');">
                        <i class="fa-solid fa-copy"></i> <?php echo $is_en ? 'Copy Citation' : 'Salin Sitasi'; ?>
                    </button>
                </div>
                <div class="acad-citation-code">
                    <?php echo esc_html( $current_paper['citation'] ); ?>
                </div>
            </div>

            <!-- Bottom Actions -->
            <div style="margin-top: 36px; padding-top: 24px; border-top: 1px solid var(--csirt-card-border); display: flex; justify-content: flex-end; align-items: center;">
                <a href="<?php echo esc_url( home_url( '/riset/' ) ); ?>" class="acad-filter-pill" data-lang-id="&lt;i class=&quot;fa-solid fa-layer-group&quot;&gt;&lt;/i&gt; Lihat Riset Lainnya" data-lang-en="&lt;i class=&quot;fa-solid fa-layer-group&quot;&gt;&lt;/i&gt; View Other Research">
                    <i class="fa-solid fa-layer-group"></i> <?php echo $is_en ? 'View Other Research' : 'Lihat Riset Lainnya'; ?>
                </a>
            </div>
        </article>
    </main>

<?php else : 
    // =========================================================================
    // DEDICATED RESEARCH PORTAL GRID VIEW (Full Native Mouse Scroll)
    // =========================================================================
    $hero_title = $is_en ? 'Campus Cyber Research' : 'Riset Siber Kampus';
    $hero_desc  = $is_en ? 'Autonomous academic cybersecurity scientific research repository of Indonesian higher education. Presenting 6 strategic research focus areas from deception detection to national cyber defense collaboration.' : 'Pusat repositori riset ilmiah keamanan siber mandiri perguruan tinggi Indonesia. Menyajikan 6 area fokus riset strategis dari deteksi deception hingga kolaborasi pertahanan siber nasional.';
    $hero_ph    = $is_en ? 'Search cyber research, scientific topics, or keywords...' : 'Cari riset siber, topik ilmiah, atau kata kunci...';
?>
    <!-- ==========================================================================
         Hero Banner: Khusus Riset Siber Kampus
         ========================================================================== -->
    <section class="acad-blog-hero">
        <div class="acad-blog-hero-inner">
            <h1 class="acad-blog-hero-title acad-research-hero-title" data-lang-id="Riset Siber Kampus" data-lang-en="Campus Cyber Research"><?php echo esc_html( $hero_title ); ?></h1>
            <p class="acad-blog-hero-desc acad-research-hero-desc" data-lang-id="Pusat repositori riset ilmiah keamanan siber mandiri perguruan tinggi Indonesia. Menyajikan 6 area fokus riset strategis dari deteksi deception hingga kolaborasi pertahanan siber nasional." data-lang-en="Autonomous academic cybersecurity scientific research repository of Indonesian higher education. Presenting 6 strategic research focus areas from deception detection to national cyber defense collaboration.">
                <?php echo esc_html( $hero_desc ); ?>
            </p>

            <!-- Hero Live Search Input -->
            <div class="acad-hero-search-wrap">
                <i class="fa-solid fa-magnifying-glass acad-search-icon"></i>
                <input type="search" id="acadBlogSearchInput" class="acad-blog-search-input" placeholder="<?php echo esc_attr( $hero_ph ); ?>" autocomplete="off">
            </div>

            <!-- Category Filter Bar (6 Focus Areas from Section 6 - All Black Pills) -->
            <div class="acad-blog-filter-bar">
                <div class="acad-filter-pills" id="acadFilterPills">
                    <button type="button" class="acad-filter-pill active" data-filter="all" data-lang-id="&lt;i class=&quot;fa-solid fa-layer-group&quot;&gt;&lt;/i&gt; Semua Riset (6)" data-lang-en="&lt;i class=&quot;fa-solid fa-layer-group&quot;&gt;&lt;/i&gt; All Research (6)">
                        <i class="fa-solid fa-layer-group"></i> <?php echo $is_en ? 'All Research (6)' : 'Semua Riset (6)'; ?>
                    </button>
                    <button type="button" class="acad-filter-pill" data-filter="cti">
                        <i class="fa-solid fa-radar"></i> Cyber Threat Intelligence &amp; Threat Detection
                    </button>
                    <button type="button" class="acad-filter-pill" data-filter="dfir">
                        <i class="fa-solid fa-magnifying-glass-chart"></i> Incident Response &amp; Digital Forensics
                    </button>
                    <button type="button" class="acad-filter-pill" data-filter="vulnerability">
                        <i class="fa-solid fa-shield-virus"></i> Vulnerability &amp; Exposure Management
                    </button>
                    <button type="button" class="acad-filter-pill" data-filter="honeypot">
                        <i class="fa-solid fa-shield-halved"></i> Cyber Deception &amp; Honeypot Research
                    </button>
                    <button type="button" class="acad-filter-pill" data-filter="soc-ai">
                        <i class="fa-solid fa-network-wired"></i> Security Automation, SOC and AI
                    </button>
                    <button type="button" class="acad-filter-pill" data-filter="education">
                        <i class="fa-solid fa-graduation-cap"></i> Cybersecurity Education &amp; Human Factors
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
                    $data_category = strtolower( $rp['category'] . ' ' . $rp['id'] . ' ' . $rp['cat_name'] );
                    $paper_url = add_query_arg( 'paper', $rp['id'], home_url( '/riset/' ) );
                    $card_title = $is_en ? $rp['title_en'] : $rp['title'];
                    $card_excerpt = $is_en ? $rp['excerpt_en'] : $rp['excerpt'];
                    $card_date = $is_en ? $rp['date_en'] : $rp['date'];
                    $card_read_time = $is_en ? $rp['read_time_en'] : $rp['read_time'];
                ?>
                    <article class="acad-blog-card" data-category="<?php echo esc_attr( $data_category ); ?>" data-research-id="<?php echo esc_attr( $rp['id'] ); ?>" data-story-id="<?php echo esc_attr( $rp['id'] ); ?>">
                        <div class="acad-card-thumb-wrap">
                            <a href="<?php echo esc_url( $paper_url ); ?>" style="display: block; width: 100%; height: 100%;">
                                <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $card_title ); ?>" class="acad-card-thumb-img" loading="lazy" />
                            </a>
                            <span class="acad-card-badge acad-badge-<?php echo esc_attr( $rp['category'] ); ?>"><?php echo esc_html( $rp['cat_name'] ); ?></span>
                        </div>

                        <div class="acad-card-body">
                            <div class="acad-card-meta">
                                <span class="acad-card-date" data-lang-id="&lt;i class=&quot;fa-regular fa-calendar&quot;&gt;&lt;/i&gt; <?php echo esc_attr( $rp['date'] ); ?>" data-lang-en="&lt;i class=&quot;fa-regular fa-calendar&quot;&gt;&lt;/i&gt; <?php echo esc_attr( $rp['date_en'] ); ?>">
                                    <i class="fa-regular fa-calendar"></i> <?php echo esc_html( $card_date ); ?>
                                </span>
                                <span><i class="fa-solid fa-shield-halved"></i> <?php echo esc_html( $rp['author'] ); ?></span>
                            </div>
                            <h3 class="acad-card-title">
                                <a href="<?php echo esc_url( $paper_url ); ?>" data-lang-id="<?php echo esc_attr( $rp['title'] ); ?>" data-lang-en="<?php echo esc_attr( $rp['title_en'] ); ?>"><?php echo esc_html( $card_title ); ?></a>
                            </h3>
                            <p class="acad-card-excerpt" data-lang-id="<?php echo esc_attr( $rp['excerpt'] ); ?>" data-lang-en="<?php echo esc_attr( $rp['excerpt_en'] ); ?>">
                                <?php echo esc_html( $card_excerpt ); ?>
                            </p>

                            <div class="acad-card-footer">
                                <a href="<?php echo esc_url( $paper_url ); ?>" class="acad-read-link">
                                    <span data-lang-id="Baca Riset Lengkap" data-lang-en="Read Full Research"><?php echo $is_en ? 'Read Full Research' : 'Baca Riset Lengkap'; ?></span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                                <span class="acad-read-time" data-lang-id="&lt;i class=&quot;fa-regular fa-clock&quot;&gt;&lt;/i&gt; <?php echo esc_attr( $rp['read_time'] ); ?>" data-lang-en="&lt;i class=&quot;fa-regular fa-clock&quot;&gt;&lt;/i&gt; <?php echo esc_attr( $rp['read_time_en'] ); ?>">
                                    <i class="fa-regular fa-clock"></i> <?php echo esc_html( $card_read_time ); ?>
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
