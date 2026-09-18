/**
 * ACAD-CSIRT Comprehensive Language Switcher (Indonesian <-> English)
 * 100% Full-Page Content Translation Engine
 * Covers Navbar, Hero, About Us, Timeline, Network Directory, 3 Pillars,
 * 4-Tier Academy, Research Areas, Incident Workflow, Activities, Blog Feeds,
 * Fullscreen Reader, Sidebar, Join Modal, and Footer.
 */

(function($) {
  'use strict';

  // Comprehensive Bilingual Translation Dictionary
  var i18n = {
    // Exact text nodes / phrase translations (Indonesian <-> English)
    phrases: [
      // Navbar & Drawer
      { id: "Beranda", en: "Home" },
      { id: "Publikasi", en: "Publications" },
      { id: "Tentang Kami", en: "About Us" },
      { id: "Direktori Kampus", en: "Campus Directory" },
      { id: "Kurikulum CSIRT", en: "CSIRT Curriculum" },
      { id: "Protokol Insiden", en: "Incident Protocol" },
      { id: "Area Riset", en: "Research Areas" },
      { id: "Agenda & Munas", en: "Events & Summits" },
      { id: "Semua Warta Siber", en: "All Cyber Intelligence" },
      { id: "Kolaborasi Honeynet", en: "Honeynet Collaboration" },
      { id: "Blueprint SOC Kampus", en: "Campus SOC Blueprint" },
      { id: "Navigasi Portal", en: "Portal Navigation" },
      { id: "Sekretariat Nasional", en: "National Secretariat" },
      { id: "Hak Cipta Dilindungi.", en: "All Rights Reserved." },
      { id: "Mode Tampilan:", en: "Display Mode:" },
      { id: "Bahasa / Language:", en: "Language / Bahasa:" },

      // Hero Section
      { id: "INDONESIA ACADEMIC CSIRT COMMUNITY", en: "INDONESIA ACADEMIC CSIRT COMMUNITY" },
      { id: "KOMUNITAS ACAD-CSIRT INDONESIA", en: "INDONESIA ACADEMIC CSIRT COMMUNITY" },
      { id: "Strengthening Cybersecurity for Indonesian Campuses", en: "Strengthening Cybersecurity for Indonesian Campuses" },
      { id: "Memperkuat Keamanan Siber Kampus Indonesia", en: "Strengthening Cybersecurity for Indonesian Campuses" },
      { id: "Connecting university CSIRTs, researchers, government and industry to build a resilient academic cyber defense community.", en: "Connecting university CSIRTs, researchers, government and industry to build a resilient academic cyber defense community." },
      { id: "Menghubungkan CSIRT universitas, peneliti, pemerintah, dan industri untuk membangun komunitas pertahanan siber akademik yang tangguh.", en: "Connecting university CSIRTs, researchers, government and industry to build a resilient academic cyber defense community." },
      { id: "JOIN THE COMMUNITY", en: "JOIN THE COMMUNITY" },
      { id: "BERGABUNG DENGAN KOMUNITAS", en: "JOIN THE COMMUNITY" },
      { id: "EXPLORE RESOURCES", en: "EXPLORE RESOURCES" },
      { id: "JELAJAHI SUMBER DAYA", en: "EXPLORE RESOURCES" },

      // Section 2: About Us
      { id: "Membangun Ketahanan Siber Akademik Kolektif untuk Melindungi Riset & Sivitas Kampus", en: "Building Collective Academic Cyber Resilience to Protect Campus Research & Community" },
      { id: "Gotong Royong Nasional", en: "National Mutual Collaboration" },
      { id: "Mitigasi kolektif serangan siber dan perlindungan repositori karya ilmiah kampus.", en: "Collective mitigation of cyber threats and protection of university scholarly repositories." },
      { id: "Standarisasi Resmi BSSN", en: "Official BSSN Standardization" },
      { id: "Pendampingan pemenuhan standar TTIS, RFC 2350, dan kepatuhan UU PDP No. 27/2022.", en: "Guidance on TTIS standards, RFC 2350 profiles, and compliance with PDP Law No. 27/2022." },
      { id: "Kampus Terhubung & Terbina", en: "Connected & Guided Campuses" },
      { id: "Jejaring PTN & PTS aktif di seluruh provinsi Indonesia", en: "Active network of state & private universities across Indonesian provinces" },
      { id: "Sejarah Panjang Sejak 2011", en: "Long History Since 2011" },
      { id: "Dari rintisan awal akademisi perintis hingga rekonsiliasi Munas II dan Summit Nasional.", en: "From pioneer academic roots to Munas II reconciliation and National Summits." },
      { id: "Regulasi Resmi BSSN", en: "Official BSSN Regulations" },
      { id: "Merujuk Peraturan BSSN No. 10/2020 dan mandat UU No. 27/2022 (PDP).", en: "Aligned with BSSN Regulation No. 10/2020 and mandate of PDP Law No. 27/2022." },
      { id: "Kepemimpinan Terpercaya", en: "Trusted Leadership" },
      { id: "Dipimpin Prof. Richardus Eko Indrajit bersama pakar siber universitas se-Indonesia.", en: "Led by Prof. Richardus Eko Indrajit alongside cybersecurity experts nationwide." },
      { id: "Geser horizontal untuk menjelajah linimasa", en: "Scroll horizontally to explore timeline" },
      { id: "Pelajari rekam jejak, kronologi sejarah (1998–2026), & regulasi CSIRT", en: "Explore historical track records (1998–2026) & CSIRT governance" },

      // Section 3: Community & Network Directory
      { id: "INDONESIAN ACADEMIC CSIRT NETWORK", en: "INDONESIAN ACADEMIC CSIRT NETWORK" },
      { id: "Jejaring & Direktori CSIRT Perguruan Tinggi Indonesia", en: "Indonesian Higher Education CSIRT Network & Directory" },
      { id: "Ekosistem gotong royong siber yang menghubungkan universitas dan institut di seluruh Indonesia yang telah teregistrasi resmi di BSSN maupun sedang dalam proses pembentukan TTIS.", en: "A collaborative cyber ecosystem connecting universities across Indonesia officially registered with BSSN or establishing institutional CSIRTs." },
      { id: "OUR NETWORK", en: "OUR NETWORK" },
      { id: "PETA JEJARING CSIRT", en: "CSIRT NETWORK MAP" },
      { id: "Indonesia Academic CSIRT Network", en: "Indonesia Academic CSIRT Network" },
      { id: "Jejaring kolaborasi Tim Tanggap Insiden Siber (CSIRT) perguruan tinggi di seluruh Indonesia dalam penanganan insiden, penguatan SOC, riset pertahanan, dan registrasi resmi STR BSSN.", en: "A collaborative network of university CSIRTs across Indonesia in incident handling, SOC strengthening, defense research, and official BSSN registration." },
      { id: "Perguruan Tinggi Anggota", en: "Member Universities" },
      { id: "CSIRT Berstatus STR BSSN", en: "BSSN Verified CSIRTs" },
      { id: "Provinsi Terjangkau", en: "Provinces Connected" },
      { id: "Layanan: IR • SOC • Riset • Edu", en: "Services: IR • SOC • Research • Edu" },
      { id: "JELAJAHI DIREKTORI KAMPUS", en: "EXPLORE CAMPUS DIRECTORY" },
      { id: "VIEW INTERACTIVE MAP", en: "EXPLORE CAMPUS DIRECTORY" },
      { id: "CSIRT Aktif (STR BSSN)", en: "Active CSIRT (BSSN STR)" },
      { id: "Tahap Pembentukan TTIS", en: "Developing CSIRT (In-Process)" },
      { id: "Mitra Kolaborasi (BSSN & Industri)", en: "Strategic Partners (BSSN & Industry)" },
      { id: "Mitra Kolaborasi (BSSN &amp; Industri)", en: "Strategic Partners (BSSN & Industry)" },
      { id: "Semua Wilayah", en: "All Regions" },
      { id: "Sumatera", en: "Sumatra" },
      { id: "Jawa", en: "Java" },
      { id: "Kalimantan", en: "Kalimantan" },
      { id: "Sulawesi", en: "Sulawesi" },
      { id: "Bali & Nusa Tenggara", en: "Bali & Nusa Tenggara" },
      { id: "Maluku & Papua", en: "Maluku & Papua" },
      { id: "Direktori Jejaring CSIRT Perguruan Tinggi Indonesia", en: "Indonesian Higher Education CSIRT Directory" },
      { id: "Data profil resmi universitas anggota, asal provinsi, unit CSIRT, status registrasi BSSN, dan spektrum layanan keamanan informasi.", en: "Official profile data of member universities, provinces, CSIRT units, BSSN verification status, and cybersecurity service spectrum." },
      { id: "Lihat Profil CSIRT", en: "View CSIRT Profile" },
      { id: "40+ Kampus", en: "40+ Campuses" },
      { id: "Tampilan Kartu", en: "Card View" },
      { id: "Tampilan Tabel Direktori", en: "Directory Table View" },
      { id: "Tabel Direktori", en: "Directory Table" },
      { id: "Kartu", en: "Cards" },

      // Campus Card Descriptions
      { id: "PTN pertama di Indonesia yang meraih Surat Tanda Registrasi (STR) CSIRT resmi dari BSSN di bawah kepemimpinan Dit. DSSDI UGM.", en: "First state university in Indonesia to obtain official BSSN CSIRT Registration Certificate (STR) under Dit. DSSDI UGM." },
      { id: "Tuan rumah Munas II ACAD-CSIRT (2022) dan ACAD-CSIRT Summit 2025. Terdaftar resmi di BSSN melalui inisiatif Fakultas Teknologi Informasi.", en: "Host of ACAD-CSIRT Munas II (2022) and Summit 2025. Officially registered at BSSN initiated by Faculty of Information Technology." },
      { id: "Institusi Muhammadiyah/Aisyiyah ke-3 yang tersertifikasi CSIRT oleh BSSN. Dipimpin Dr. Nur Hayati dengan kesiapsiagaan mitigasi insiden terpadu.", en: "Third Muhammadiyah/Aisyiyah institution certified by BSSN CSIRT. Led by Dr. Nur Hayati with integrated incident mitigation readiness." },
      { id: "Pilar utama pertahanan siber akademik wilayah Nusa Tenggara Barat (NTB). Memperoleh sertifikasi resmi TTIS dalam agenda penguatan siber regional BSSN.", en: "Primary academic cyber defense pillar for West Nusa Tenggara (NTB). Acquired official TTIS certification under BSSN regional cyber strengthening." },
      { id: "Sentra penanganan insiden siber wilayah Sumatera Barat dengan sertifikasi resmi BSSN No. 129/2023 untuk perlindungan sistem akademik.", en: "West Sumatra cyber incident response hub holding official BSSN certificate No. 129/2023 for academic system protection." },
      { id: "Hub kolaborasi pertahanan siber akademik kawasan penyangga Ibu Kota Nusantara (IKN) di Balikpapan, Kalimantan Timur.", en: "Academic cyber defense collaboration hub in the buffer zone of Nusantara Capital City (IKN) in Balikpapan, East Kalimantan." },
      { id: "Sentra rujukan incident response dan riset keamanan siber perguruan tinggi terbesar di kawasan Indonesia Timur, Makassar.", en: "Major incident response reference center and university cybersecurity research hub in Eastern Indonesia, Makassar." },
      { id: "Universitas Katolik pertama yang terdaftar resmi dalam ekosistem CSIRT nasional BSSN, mengawal keamanan data riset dan rekam akademik kemahasiswaan.", en: "First Catholic university officially registered in BSSN national CSIRT ecosystem, protecting research data and student academic records." },
      { id: "Entitas koordinasi nirlaba nasional dipimpin Prof. Richardus Eko Indrajit yang memayungi pembinaan, pelatihan, dan advokasi keamanan siber pendidikan tinggi.", en: "National non-profit coordinating entity led by Prof. Richardus Eko Indrajit overseeing guidance, training, and cyber advocacy for higher education." },

      // Section 3: Core Ecosystem Pillars (What We Do)
      { id: "CORE ECOSYSTEM PILLARS", en: "CORE ECOSYSTEM PILLARS" },
      { id: "Apa yang Dilakukan ACAD-CSIRT?", en: "What Does ACAD-CSIRT Do?" },
      { id: "Bukan sekadar entitas komersial, melainkan konsorsium akademis yang bertumpu pada pertahanan aktif, peningkatan kapabilitas SDM, dan riset inovasi kolaboratif.", en: "Not a commercial entity, but an academic consortium dedicated to active defense, talent capability development, and collaborative research innovation." },
      { id: "Koordinasi tanggap darurat dan asistensi teknis langsung saat universitas mengalami insiden siber aktif, ransomware, maupun web defacement.", en: "Emergency response coordination and direct technical assistance when universities experience active cyber incidents, ransomware, or web defacement." },
      { id: "ACAD-CSIRT Academy menyediakan silabus pelatihan bertingkat 4 jenjang untuk mencetak analis tanggap insiden dan pengelola TTIS kampus.", en: "ACAD-CSIRT Academy provides a 4-tier structured training syllabus to develop incident response analysts and campus TTIS administrators." },
      { id: "Mendorong kemandirian teknologi pertahanan siber melalui sensor honeynet terdistribusi di kampus-kampus dan riset intelijen ancaman.", en: "Fostering technological self-reliance in cyber defense through distributed campus honeynet sensors and threat intelligence research." },
      { id: "Triage Insiden < 15 Menit", en: "Incident Triage < 15 Minutes" },
      { id: "Panduan Pemutusan C2 & Isolasi Subnet", en: "C2 Severance & Subnet Isolation Guidance" },
      { id: "Preservasi Bukti Digital & Forensik", en: "Digital Evidence & Forensic Preservation" },
      { id: "Koordinasi Pelaporan Sektoral BSSN", en: "BSSN Sectoral Reporting Coordination" },
      { id: "4-Tier Structured Learning Paths", en: "4-Tier Structured Learning Paths" },
      { id: "Simulasi Tabletop Drill Sektoral", en: "Sectoral Tabletop Drill Simulations" },
      { id: "Pendampingan STR BSSN & RFC 2350", en: "BSSN STR & RFC 2350 Guidance" },
      { id: "Kompetisi Cyber Jawara & Cyber Exercises", en: "Cyber Jawara & Cyber Exercises Competitions" },
      { id: "Jaringan Sensor Honeynet Kampus", en: "Campus Distributed Honeynet Sensor Network" },
      { id: "Desain Arsitektur SOC Pendidikan Tinggi", en: "Higher Education SOC Architecture Design" },
      { id: "Academic Threat Intelligence Feed", en: "Academic Threat Intelligence Feed" },
      { id: "Defensive AI & Malware Analytics", en: "Defensive AI & Malware Analytics" },

      // Section 4: Capability & Learning Paths
      { id: "ACAD CSIRT ACADEMY", en: "ACAD CSIRT ACADEMY" },
      { id: "Kurikulum & Learning Paths Tanggap Insiden", en: "Incident Response Curriculum & Learning Paths" },
      { id: "Roadmap peningkatan kapasitas SDM keamanan informasi pendidikan tinggi dari level dasar hingga kepemimpinan strategis.", en: "Higher-ed information security talent roadmap from fundamental foundations to strategic executive leadership." },
      { id: "Fondasi penting bagi pengelola IT kampus dan mahasiswa perintis tim tanggap insiden institusi.", en: "Essential foundations for campus IT staff and students initiating institutional incident response teams." },
      { id: "Keahlian operasional untuk teknisi jaringan dan staf NOC/SOC kampus dalam menangani ancaman aktif.", en: "Operational expertise for network engineers and campus NOC/SOC staff to mitigate active threats." },
      { id: "Investigasi mendalam pada serangan APT, rekayasa balik malware, dan pertukaran intelijen ancaman.", en: "Deep investigation into APT attacks, malware reverse engineering, and threat intelligence exchange." },
      { id: "Ditujukan bagi Rektorat, Dekan, Kepala Pusat Komputer, dan pejabat pengelola risiko siber institusi.", en: "Designed for University Rectors, Deans, IT Directors, and institutional cyber risk officers." },
      { id: "Cyber Hygiene Sivitas Kampus", en: "Campus Cyber Hygiene" },
      { id: "CSIRT Management & Mandat BSSN", en: "CSIRT Management & BSSN Mandate" },
      { id: "Kepatuhan UU PDP No. 27/2022", en: "PDP Law No. 27/2022 Compliance" },

      // Section 5: Research Areas
      { id: "RESEARCH & INNOVATION", en: "RESEARCH & INNOVATION" },
      { id: "Area Riset Siber Strategis Perguruan Tinggi", en: "Strategic Cyber Research Areas for Higher Education" },
      { id: "Memanfaatkan keunggulan riset sivitas akademika untuk membangun solusi pertahanan siber mandiri dan memperkuat ekosistem pertahanan nasional.", en: "Leveraging academic research excellence to develop sovereign cyber defense solutions and strengthen the national defense ecosystem." },
      { id: "Cyber Deception & Honeypot", en: "Cyber Deception & Honeypot" },
      { id: "Pengembangan dan penyebaran sensor honeypot terdistribusi di lingkungan server kampus untuk deteksi dini serangan siber dan perangkap peretas.", en: "Development and deployment of distributed honeypot sensors across university server environments for early threat detection and adversary traps." },
      { id: "Sensor deteksi payload eksploitasi zero-day", en: "Zero-day exploit payload detection sensors" },
      { id: "Analisis pola serangan massal otomatis", en: "Automated volumetric attack pattern analysis" },
      { id: "Lab Aktif • Multi-Kampus", en: "Active Lab • Multi-Campus" },
      { id: "Security Operations (SOC)", en: "Security Operations (SOC)" },
      { id: "Riset rekayasa arsitektur SOC modular yang efisien untuk perguruan tinggi, meliputi deteksi korelasi log SIEM, EDR kampus, dan pipeline telemetri.", en: "Modular and cost-effective higher education SOC architecture research, covering SIEM correlation, campus EDR, and telemetry pipelines." },
      { id: "Blueprint SOC Open-Source untuk Kampus", en: "Open-Source Campus SOC Blueprint" },
      { id: "Deteksi anomali pada portal SIAKAD & CBT", en: "Anomaly detection on academic portals & CBT systems" },
      { id: "Otomasi triage dengan Security Orchestration (SOAR)", en: "Automated triage with Security Orchestration (SOAR)" },
      { id: "Standardisasi • BSSN", en: "Standardization • BSSN" },
      { id: "Incident Response & DFIR", en: "Incident Response & DFIR" },
      { id: "Pengembangan metodologi investigasi forensik digital, analisis bukti memori (volatile memory), dan rantai pengamanan barang bukti hukum siber.", en: "Digital forensics investigation methodology, volatile memory analysis, and cyber legal evidence chain-of-custody preservation." },
      { id: "Analisis rantai infeksi Ransomware", en: "Ransomware infection chain analysis" },
      { id: "Live forensics pada infrastruktur Cloud & VM", en: "Live forensics on Cloud & VM infrastructure" },
      { id: "Standarisasi SOP triage darurat kampus", en: "Standardized campus emergency triage SOP" },
      { id: "Metodologi • RFC 2350", en: "Methodology • RFC 2350" },
      { id: "Cyber Threat Intelligence (CTI)", en: "Cyber Threat Intelligence (CTI)" },
      { id: "Pertukaran indikator ancaman (IoC), pelacakan motif pelaku kejahatan siber (threat actors), dan peringatan dini serangan siber yang menargetkan sektor pendidikan.", en: "Threat indicator (IoC) sharing, threat actor tracking, and early warnings for cyber attacks targeting the higher education sector." },
      { id: "Pemantauan kebocoran kredensial domain .ac.id", en: "Monitoring .ac.id domain credential leaks" },
      { id: "Analisis tren kampanye defacement judi online", en: "Trend analysis of online gambling defacement campaigns" },
      { id: "AI & Cybersecurity", en: "AI & Cybersecurity" },
      { id: "Pemanfaatan model Artificial Intelligence dan Machine Learning untuk pertahanan siber adaptif, deteksi phishing canggih, dan analisis otomatis lalu lintas data berbahaya.", en: "Harnessing AI & Machine Learning for adaptive cyber defense, advanced phishing detection, and automated malicious traffic analysis." },
      { id: "Deteksi anomali trafik jaringan berbasis LLM/ML", en: "LLM/ML network traffic anomaly detection" },
      { id: "Analisis heuristik domain phishing tiruan", en: "Heuristic analysis of typosquatting & phishing domains" },
      { id: "Defensive AI untuk otomasi isolasi host kampus", en: "Defensive AI for automated campus host isolation" },
      { id: "Inovasi Terapan • AI", en: "Applied Innovation • AI" },
      { id: "Kolaborasi Riset Antar-Kampus", en: "Inter-Campus Research Collaboration" },
      { id: "Buka peluang riset bersama dosen, laboratorium siber universitas, BRIN, dan mitra industri global untuk memajukan ketahanan siber nasional.", en: "Open research opportunities for faculty, university cyber labs, BRIN, and global industry partners to advance national cyber resilience." },
      { id: "Fasilitasi deployment sensor honeynet", en: "Honeynet sensor deployment facilitation" },
      { id: "Co-authoring paper jurnal & konferensi", en: "Co-authoring journal papers & conferences" },
      { id: "Hibah riset bersama mitra institusi", en: "Joint institutional research grants" },
      { id: "Kemitraan • Terbuka", en: "Partnership • Open" },
      { id: "Gabung Riset", en: "Join Research" },

      // Section 6: Incident Response Protocol (Workflow)
      { id: "OFFICIAL INCIDENT RESPONSE PROTOCOL", en: "OFFICIAL INCIDENT RESPONSE PROTOCOL" },
      { id: "Bagaimana ACAD-CSIRT Menangani Insiden Siber Kampus?", en: "How ACAD-CSIRT Handles Campus Cyber Incidents" },
      { id: "Alur koordinasi resmi yang transparan dan terukur bagi pengelola IT perguruan tinggi ketika menghadapi indikasi kompromi sistem atau serangan siber aktif.", en: "Transparent and measurable coordination workflow for university IT managers when facing signs of compromise or active cyber attacks." },
      { id: "Pelaporan & Verifikasi Awal", en: "Reporting & Initial Triage" },
      { id: "Pengelola IT universitas mengirimkan notifikasi insiden melalui hotline darurat, email PGP, atau formulir online. Tim triage melakukan verifikasi keparahan dalam waktu < 15 menit.", en: "University IT managers notify via emergency hotline, PGP email, or online portal. The triage team verifies severity in < 15 minutes." },
      { id: "Isolasi & Preservasi Bukti", en: "Isolation & Evidence Preservation" },
      { id: "Panduan teknis langsung untuk memutus komunikasi Command & Control (C2) peretas, isolasi subnet terdampak, serta pengambilan snapshot memori dan log server untuk kebutuhan forensik.", en: "Direct technical guidance to sever Command & Control (C2), isolate affected subnets, and capture memory and server logs for forensics." },
      { id: "Remediasi & Pemulihan", en: "Remediation & Service Recovery" },
      { id: "Pembersihan artefak malware, penutupan celah keamanan (zero-day/vulnerability patch), verifikasi integritas data akademik, dan restorasi layanan dari cadangan aman (*air-gapped backup*).", en: "Malware artifact removal, vulnerability patching, academic data integrity verification, and service restoration from secure air-gapped backups." },
      { id: "Pembersihan artefak malware, penutupan celah keamanan (zero-day/vulnerability patch), verifikasi integritas data akademik, dan restorasi layanan dari cadangan aman (air-gapped backup).", en: "Malware artifact removal, vulnerability patching, academic data integrity verification, and service restoration from secure air-gapped backups." },
      { id: "Koordinasi BSSN & Audit", en: "BSSN Coordination & Audit" },
      { id: "Penyusunan laporan insiden resmi berstandar BSSN, penyebaran IoC pencegahan ke jejaring kampus lain secara terenkripsi, serta evaluasi tata kelola untuk mencegah insiden berulang.", en: "Compilation of BSSN-standard incident reports, encrypted IoC distribution to campus peers, and governance review to prevent recurrence." },

      // Section 4B: Activities Gallery
      { id: "Aktivitas Nyata Membangun Ekosistem Siber Perguruan Tinggi", en: "Tangible Actions Building the Academic Cyber Ecosystem" },
      { id: "Dokumentasi otentik kegiatan konsolidasi, peresmian Security Operation Center (SOC), workshop tanggap insiden, dan koordinasi bersama BSSN.", en: "Authentic documentation of consortium consolidation, SOC inaugurations, incident response workshops, and BSSN coordination." },
      { id: "Simulasi & Operasionalisasi SOC Kampus", en: "Campus SOC Simulation & Operationalization" },
      { id: "Pelatihan teknis analisis lalu lintas anomali, isolasi server, dan pelaporan ancaman berstandar BSSN bersama para engineer dan mahasiswa perwakilan kampus.", en: "Technical training on anomalous traffic analysis, server isolation, and BSSN threat reporting with engineers and student representatives." },
      { id: "Pertemuan Pimpinan CSIRT & Forum Rektorat", en: "CSIRT Leadership Meeting & Rectors Forum" },
      { id: "Musyawarah kerja pimpinan universitas dalam menyatukan protokol pertahanan siber dan kepatuhan UU No. 27/2022 tentang Pelindungan Data Pribadi.", en: "University leadership deliberations unifying cyber defense protocols and compliance with PDP Law No. 27/2022." },
      { id: "Perumusan Standarisasi Lab Forensik Siber", en: "Cyber Forensics Lab Standardization Formulation" },
      { id: "Penyusunan kerangka kerja laboratorium siber bersama akademisi untuk mitigasi zero-day attack dan pelindungan repositori riset perguruan tinggi.", en: "Formulation of academic cyber laboratory framework for zero-day mitigation and protection of higher-ed research repositories." },
      { id: "Konsolidasi Kesiapsiagaan Siber Pendidikan Tinggi", en: "Consolidation of Higher Education Cyber Readiness" },
      { id: "Sosialisasi Peraturan BSSN No. 10/2020 serta pembinaan sertifikasi Surat Tanda Registrasi (STR) bagi tim CSIRT perguruan tinggi negeri dan swasta.", en: "Dissemination of BSSN Regulation No. 10/2020 and guidance on Registration Certificate (STR) for university CSIRTs." },
      { id: "Forum Nasional", en: "National Forum" },
      { id: "Riset & Forensik", en: "Research & Forensics" },
      { id: "Pembinaan BSSN", en: "BSSN Guidance" },

      // Direct Blog & Blog Portal Page
      { id: "Warta, Riset & Pengumuman Resmi Konsorsium", en: "Consortium News, Research & Official Announcements" },
      { id: "Seluruh publikasi autentik yang dihimpun dari portal resmi acad-csirt.org (News, Blog, Uncategorized). Klik pada kotak artikel untuk membaca seluruh isi berita.", en: "Authentic publications compiled from official portal acad-csirt.org (News, Blog, Uncategorized). Click any card to read the complete article." },
      { id: "Publikasi, Riset & Warta Siber Kampus", en: "Academic Cyber Publications, Research & Intelligence" },
      { id: "Himpunan riset ilmiah mutakhir, laporan insiden siber perguruan tinggi, standardisasi TTIS/BSSN, serta buletin berkala konsorsium keamanan siber nasional.", en: "A repository of cutting-edge scientific research, higher education cyber incident reports, TTIS/BSSN compliance blueprints, and national consortium bulletins." },
      { id: "ACAD-CSIRT • Portal Publikasi & Warta Siber", en: "ACAD-CSIRT • Publications & Cyber News Portal" },
      { id: "ACAD-CSIRT • PORTAL PUBLIKASI & WARTA SIBER", en: "ACAD-CSIRT • PUBLICATIONS & CYBER NEWS PORTAL" },
      { id: "Warta Siber", en: "Cyber Intelligence" },
      { id: "Semua Publikasi", en: "All Publications" },
      { id: "Semua (13)", en: "All (13)" },
      { id: "Munas & Event", en: "Events & Summit" },
      { id: "Event & Munas", en: "Events & Conference" },
      { id: "Kemitraan & BSSN", en: "Partnership & BSSN" },
      { id: "Riset & Teknologi", en: "Research & Technology" },
      { id: "Riset & Inovasi", en: "Research & Innovation" },
      { id: "Teknologi & SOC", en: "Technology & SOC" },
      { id: "Warta Konsorsium", en: "Consortium News" },
      { id: "Warta Kampus", en: "Campus News" },
      { id: "Warta Terbaru", en: "Recent Publications" },
      { id: "Kategori Publikasi", en: "Publication Categories" },
      { id: "Cari Publikasi", en: "Search Publications" },
      { id: "Pusat Bantuan & Koordinasi Insiden", en: "Incident Coordination & Support Center" },
      { id: "Kampus Anda mengalami anomali lalu lintas, ransomware, atau defacement web? Segera hubungi Tim Tanggap Insiden ACAD-CSIRT.", en: "Is your campus experiencing anomalous traffic, ransomware, or web defacement? Contact ACAD-CSIRT Incident Response Team immediately." },
      { id: "Lapor Insiden Siber", en: "Report Cyber Incident" },
      { id: "Baca Seluruh Berita", en: "Read Full Story" },
      { id: "Baca Selengkapnya", en: "Read More" },
      { id: "3 mnt baca", en: "3 min read" },
      { id: "3 Menit Baca", en: "3 Min Read" },
      { id: "Muat Lebih Banyak Berita", en: "Load More Publications" },
      { id: "Seluruh 13 warta konsorsium telah dimuat", en: "All 13 consortium publications loaded" },
      { id: "Kembali ke Daftar Publikasi", en: "Back to Publications" },
      { id: "Kembali ke Berita", en: "Back to News" },
      { id: "Belum Ada Publikasi", en: "No Publications Yet" },
      { id: "Tidak ada artikel yang cocok dengan filter atau kata kunci pencarian Anda.", en: "No articles match your filter or search keywords." },
      { id: "Lihat Kategori Lainnya", en: "Load More Categories" },
      { id: "Lihat Lebih Sedikit", en: "Show Less" },

      // Blog Post Titles
      { id: "Web Defacement: Cuma Pamer Hingga Mau Jadi ‘Pahlawan’", en: "Web Defacement: Mere Showing Off to Becoming a 'Hero'" },
      { id: "“Journey To Munas” Audiensi Dengan Pihak BSSN", en: "“Journey To Munas” Audience with BSSN Leadership" },
      { id: "MUNAS II ACAD-CSIRT 2022", en: "MUNAS II ACAD-CSIRT 2022 National Congress" },
      { id: "Munas II ACAD-CSIRT 2022 Universitas Kristen Maranatha", en: "Munas II ACAD-CSIRT 2022 at Maranatha Christian University" },
      { id: "Susunan Kepengurusan ACAD-CSIRT Periode 2022-2026", en: "ACAD-CSIRT Board of Leadership (2022-2026 Term)" },
      { id: "Kampus dalam Bahaya Siber", en: "Campuses in Cyber Danger: Threat Landscape" },

      // Join Modal
      { id: "Bergabung dengan Konsorsium ACAD-CSIRT", en: "Join the ACAD-CSIRT Consortium" },
      { id: "Pilih kategori peran Anda untuk terhubung ke ekosistem pertahanan siber akademik nasional.", en: "Choose your role category to connect with the national academic cyber defense ecosystem." },
      { id: "Pilih Peran Anda:", en: "Select Your Role:" },
      { id: "Perguruan Tinggi / CSIRT Kampus", en: "Higher Education / Campus CSIRT" },
      { id: "Peneliti / Dosen Siber", en: "Cyber Researcher / Faculty" },
      { id: "Mahasiswa / Cyber Enthusiast", en: "Student / Cyber Enthusiast" },
      { id: "Nama Lengkap", en: "Full Name" },
      { id: "Email Institusi (.ac.id disukai)", en: "Institutional Email (.ac.id preferred)" },
      { id: "Nomor WhatsApp / Kontak Darurat", en: "WhatsApp / Emergency Contact" },
      { id: "Nama Kampus / Institusi", en: "University / Institution Name" },
      { id: "Pesan / Kebutuhan Koordinasi", en: "Message / Coordination Needs" },
      { id: "Kirim Pendaftaran", en: "Submit Registration" },
      { id: "Pendaftaran Berhasil Terkirim!", en: "Registration Successfully Submitted!" },
      { id: "Terima kasih telah bergabung dalam ekosistem pertahanan siber akademik nasional. Tim sekretariat akan segera menghubungi Anda.", en: "Thank you for joining the national academic cyber defense ecosystem. Our secretariat team will contact you shortly." },

      // History Page Table & Badges
      { id: "TI kampus terpadu, pusat data & jaringan akademik", en: "University-wide campus IT, datacenter & academic networks" },
      { id: "Tidak disebutkan (Direktorat TI DSSDI)", en: "Unspecified (DSSDI IT Directorate)" },
      { id: "Tanggap insiden kampus, triase kerentanan & peringatan ancaman", en: "Campus incident response, vulnerability triage & threat alerts" },
      { id: "Tim Inti Kecil (Diketuai Dr. Nur Hayati)", en: "Small Core Team (Chaired by Dr. Nur Hayati)" },
      { id: "TTIS kampus untuk jaringan regional Nusa Tenggara Barat (NTB)", en: "Campus TTIS for Nusa Tenggara Barat (NTB) regional network" },
      { id: "Tim Berdedikasi Khusus", en: "Small Dedicated Team" },
      { id: "CSIRT kampus, mitigasi insiden akademik & tuan rumah summit", en: "Campus CSIRT, academic incident mitigation & summit host" },
      { id: "Tim Operasional Fakultas TI", en: "Faculty of IT Operational Team" },
      { id: "CSIRT kampus & pertahanan data akademik (universitas Katolik)", en: "Campus CSIRT & academic data defense (Catholic university)" },
      { id: "Unit Tanggap Institusional", en: "Institutional Response Unit" },
      { id: "Tanggap insiden kampus & pelatihan teknis", en: "Campus incident response & technical training" },
      { id: "Staf Khusus Keamanan", en: "Specialist Security Staff" },
      { id: "Jejaring CSIRT akademik nasional, pembinaan & peningkatan kapasitas", en: "National academic CSIRT network, mentoring & capacity building" },
      { id: "11–50 Personel (Prof. Richardus E. Indrajit, Ketua)", en: "11–50 Personnel (Prof. Richardus E. Indrajit, Chair)" },
      { id: "Perguruan Tinggi Negeri (PTN)", en: "State University (PTN)" },
      { id: "Perguruan Tinggi Swasta (PTS)", en: "Private University (PTS)" },
      { id: "Sekolah Tinggi / Vokasi", en: "Technical College" },
      { id: "Konsorsium Nasional", en: "National Consortium" }
    ]
  };

  // Build bidirectional lookup maps
  var idToEn = new Map();
  var enToId = new Map();

  i18n.phrases.forEach(function(item) {
    var idTrim = item.id.trim();
    var enTrim = item.en.trim();
    if (idTrim && enTrim) {
      idToEn.set(idTrim, enTrim);
      enToId.set(enTrim, idTrim);
    }
  });

  // Targeted Element Replacement Rules for Guaranteed 100% Coverage
  var targetRules = [
    // 1. Hero Section
    {
      selector: '.hero-org-title',
      id: 'Memperkuat Keamanan Siber <span class="highlight-text">Kampus Indonesia</span>',
      en: 'Strengthening Cybersecurity <span class="highlight-text">for Indonesian Campuses</span>'
    },
    {
      selector: '.hero-org-lead',
      id: 'Menghubungkan CSIRT universitas, peneliti, pemerintah, dan industri untuk membangun komunitas pertahanan siber akademik yang tangguh.',
      en: 'Connecting university CSIRTs, researchers, government and industry to build a resilient academic cyber defense community.'
    },
    {
      selector: '.hero-btn-join span',
      id: 'BERGABUNG DENGAN KOMUNITAS',
      en: 'JOIN THE COMMUNITY'
    },
    {
      selector: '.hero-btn-explore span',
      id: 'JELAJAHI SUMBER DAYA',
      en: 'EXPLORE RESOURCES'
    },

    // 2. Section 2: About Us
    {
      selector: '.acad-about-section .about-heading',
      id: 'Membangun Ketahanan Siber Akademik Kolektif untuk Melindungi Riset & Sivitas Kampus',
      en: 'Building Collective Academic Cyber Resilience to Protect Campus Research & Community'
    },
    {
      selector: '.acad-about-section .about-lead',
      id: '<strong>ACAD-CSIRT (Academic Computer Security Incident Response Team)</strong> adalah konsorsium koordinasi keamanan siber nirlaba yang mewadahi perguruan tinggi negeri dan swasta di seluruh Indonesia. Beroperasi di bawah koordinasi dan pembinaan <strong>Badan Siber dan Sandi Negara (BSSN)</strong>, ACAD-CSIRT hadir sebagai pusat sinergi tanggap insiden akademik terpadu.',
      en: '<strong>ACAD-CSIRT (Academic Computer Security Incident Response Team)</strong> is a non-profit cybersecurity coordination consortium representing state and private universities across Indonesia. Operating under the coordination and guidance of the <strong>National Cyber and Crypto Agency (BSSN)</strong>, ACAD-CSIRT serves as an integrated academic incident response synergy hub.'
    },
    {
      selector: '.acad-about-section .about-desc',
      id: 'Dimulai sejak 2011 dan diperkuat melalui Musyawarah Nasional 2022, konsorsium ini mendedikasikan perannya untuk mendampingi kampus-kampus mendirikan CSIRT institusi, standarisasi dokumen RFC 2350, sertifikasi Surat Tanda Registrasi (STR) BSSN, serta pertukaran intelijen ancaman siber antar-universitas.',
      en: 'Initiated in 2011 and revitalized through the 2022 National Congress, the consortium dedicates itself to assisting universities in establishing institutional CSIRTs, standardizing RFC 2350 profiles, achieving BSSN Registration Certificates (STR), and inter-university cyber threat intelligence exchange.'
    },
    {
      selector: '.about-pillar-card:nth-child(1) h5',
      id: 'Gotong Royong Nasional',
      en: 'National Mutual Collaboration'
    },
    {
      selector: '.about-pillar-card:nth-child(1) span',
      id: 'Mitigasi kolektif serangan siber dan perlindungan repositori karya ilmiah kampus.',
      en: 'Collective mitigation of cyber threats and protection of university scholarly repositories.'
    },
    {
      selector: '.about-pillar-card:nth-child(2) h5',
      id: 'Standarisasi Resmi BSSN',
      en: 'Official BSSN Standardization'
    },
    {
      selector: '.about-pillar-card:nth-child(2) span',
      id: 'Pendampingan pemenuhan standar TTIS, RFC 2350, dan kepatuhan UU PDP No. 27/2022.',
      en: 'Guidance on TTIS standards, RFC 2350 profiles, and compliance with PDP Law No. 27/2022.'
    },
    {
      selector: '.about-stat-box .stat-label',
      id: 'Kampus Terhubung & Terbina',
      en: 'Connected & Guided Campuses'
    },
    {
      selector: '.about-stat-box .stat-sub',
      id: 'Jejaring PTN & PTS aktif di seluruh provinsi Indonesia',
      en: 'Active network of state & private universities across Indonesian provinces'
    },
    {
      selector: '.about-meta-list .meta-item:nth-child(1) .m-title',
      id: 'Sejarah Panjang Sejak 2011',
      en: 'Long History Since 2011'
    },
    {
      selector: '.about-meta-list .meta-item:nth-child(1) .m-desc',
      id: 'Dari rintisan awal akademisi perintis hingga rekonsiliasi Munas II dan Summit Nasional.',
      en: 'From pioneer academic roots to Munas II reconciliation and National Summits.'
    },
    {
      selector: '.about-meta-list .meta-item:nth-child(2) .m-title',
      id: 'Regulasi Resmi BSSN',
      en: 'Official BSSN Regulations'
    },
    {
      selector: '.about-meta-list .meta-item:nth-child(2) .m-desc',
      id: 'Merujuk Peraturan BSSN No. 10/2020 dan mandat UU No. 27/2022 (PDP).',
      en: 'Aligned with BSSN Regulation No. 10/2020 and mandate of PDP Law No. 27/2022.'
    },
    {
      selector: '.about-meta-list .meta-item:nth-child(3) .m-title',
      id: 'Kepemimpinan Terpercaya',
      en: 'Trusted Leadership'
    },
    {
      selector: '.about-meta-list .meta-item:nth-child(3) .m-desc',
      id: 'Dipimpin Prof. Richardus Eko Indrajit bersama pakar siber universitas se-Indonesia.',
      en: 'Led by Prof. Richardus Eko Indrajit alongside cybersecurity experts nationwide.'
    },
    {
      selector: '.mini-tl-hint',
      id: '<i class="fa-solid fa-arrows-left-right"></i> Geser horizontal untuk menjelajah linimasa',
      en: '<i class="fa-solid fa-arrows-left-right"></i> Scroll horizontally to explore timeline'
    },
    {
      selector: '.discover-hint',
      id: '<i class="fa-solid fa-clock-rotate-left"></i> Pelajari rekam jejak, kronologi sejarah (1998–2026), & regulasi CSIRT',
      en: '<i class="fa-solid fa-clock-rotate-left"></i> Explore historical track records (1998–2026) & CSIRT governance'
    },

    // 3. Section 3: Community & Network Directory
    {
      selector: '.acad-network-section .section-header-block h2',
      id: 'Jejaring & Direktori CSIRT Perguruan Tinggi Indonesia',
      en: 'Indonesian Higher Education CSIRT Network & Directory'
    },
    {
      selector: '.acad-network-section .section-header-block p',
      id: 'Ekosistem gotong royong siber yang menghubungkan universitas dan institut di seluruh Indonesia yang telah teregistrasi resmi di BSSN maupun sedang dalam proses pembentukan TTIS.',
      en: 'A collaborative cyber ecosystem connecting universities across Indonesia officially registered with BSSN or establishing institutional CSIRTs.'
    },
    {
      selector: '.network-main-desc',
      id: 'Jejaring kolaborasi Tim Tanggap Insiden Siber (CSIRT) perguruan tinggi di seluruh Indonesia dalam penanganan insiden, penguatan SOC, riset pertahanan, dan registrasi resmi STR BSSN.',
      en: 'A collaborative network of university CSIRTs across Indonesia in incident handling, SOC strengthening, defense research, and official BSSN registration.'
    },
    {
      selector: '#vStatUnivLabel',
      id: 'Perguruan Tinggi Anggota',
      en: 'Member Universities'
    },
    {
      selector: '#vStatChaptersLabel',
      id: 'CSIRT Berstatus STR BSSN',
      en: 'BSSN Verified CSIRTs'
    },
    {
      selector: '#vStatRegionsLabel',
      id: 'Provinsi Terjangkau',
      en: 'Provinces Connected'
    },
    {
      selector: '#vStatMissionLabel',
      id: 'Layanan: IR • SOC • Riset • Edu',
      en: 'Services: IR • SOC • Research • Edu'
    },
    {
      selector: '#btnExploreDirectory span',
      id: 'JELAJAHI DIREKTORI KAMPUS',
      en: 'EXPLORE CAMPUS DIRECTORY'
    },
    {
      selector: '.directory-section-header h3',
      id: 'Direktori Jejaring CSIRT Perguruan Tinggi Indonesia',
      en: 'Indonesian Higher Education CSIRT Directory'
    },
    {
      selector: '.directory-section-header p',
      id: 'Data profil resmi universitas anggota, asal provinsi, unit CSIRT, status registrasi BSSN, dan spektrum layanan keamanan informasi.',
      en: 'Official profile data of member universities, provinces, CSIRT units, BSSN verification status, and cybersecurity service spectrum.'
    },
    {
      selector: '#dirCurrentRegionName',
      id: 'Semua Wilayah',
      en: 'All Regions'
    },

    // 4. Section 3 Core Pillars (What We Do)
    {
      selector: '.acad-core-pillars-section .section-header-block h2',
      id: 'Apa yang Dilakukan ACAD-CSIRT?',
      en: 'What Does ACAD-CSIRT Do?'
    },
    {
      selector: '.acad-core-pillars-section .section-header-block p',
      id: 'Bukan sekadar entitas komersial, melainkan konsorsium akademis yang bertumpu pada pertahanan aktif, peningkatan kapabilitas SDM, dan riset inovasi kolaboratif.',
      en: 'Not a commercial entity, but an academic consortium dedicated to active defense, talent capability development, and collaborative research innovation.'
    },
    {
      selector: '.core-pillar-card:nth-child(1) .pillar-card-desc',
      id: 'Koordinasi tanggap darurat dan asistensi teknis langsung saat universitas mengalami insiden siber aktif, ransomware, maupun web defacement.',
      en: 'Emergency response coordination and direct technical assistance when universities experience active cyber incidents, ransomware, or web defacement.'
    },
    {
      selector: '.core-pillar-card:nth-child(2) .pillar-card-desc',
      id: 'ACAD-CSIRT Academy menyediakan silabus pelatihan bertingkat 4 jenjang untuk mencetak analis tanggap insiden dan pengelola TTIS kampus.',
      en: 'ACAD-CSIRT Academy provides a 4-tier structured training syllabus to develop incident response analysts and campus TTIS administrators.'
    },
    {
      selector: '.core-pillar-card:nth-child(3) .pillar-card-desc',
      id: 'Mendorong kemandirian teknologi pertahanan siber melalui sensor honeynet terdistribusi di kampus-kampus dan riset intelijen ancaman.',
      en: 'Fostering technological self-reliance in cyber defense through distributed campus honeynet sensors and threat intelligence research.'
    },

    // 5. Section 4: Capability & Learning Paths
    {
      selector: '.acad-capability-section .section-header-block h2',
      id: 'Kurikulum & Learning Paths Tanggap Insiden',
      en: 'Incident Response Curriculum & Learning Paths'
    },
    {
      selector: '.acad-capability-section .section-header-block p',
      id: 'Roadmap peningkatan kapasitas SDM keamanan informasi pendidikan tinggi dari level dasar hingga kepemimpinan strategis.',
      en: 'Higher-ed information security talent roadmap from fundamental foundations to strategic executive leadership.'
    },
    {
      selector: '.learning-track-card:nth-child(1) .track-desc',
      id: 'Fondasi penting bagi pengelola IT kampus dan mahasiswa perintis tim tanggap insiden institusi.',
      en: 'Essential foundations for campus IT staff and students initiating institutional incident response teams.'
    },
    {
      selector: '.learning-track-card:nth-child(2) .track-desc',
      id: 'Keahlian operasional untuk teknisi jaringan dan staf NOC/SOC kampus dalam menangani ancaman aktif.',
      en: 'Operational expertise for network engineers and campus NOC/SOC staff to mitigate active threats.'
    },
    {
      selector: '.learning-track-card:nth-child(3) .track-desc',
      id: 'Investigasi mendalam pada serangan APT, rekayasa balik malware, dan pertukaran intelijen ancaman.',
      en: 'Deep investigation into APT attacks, malware reverse engineering, and threat intelligence exchange.'
    },
    {
      selector: '.learning-track-card:nth-child(4) .track-desc',
      id: 'Ditujukan bagi Rektorat, Dekan, Kepala Pusat Komputer, dan pejabat pengelola risiko siber institusi.',
      en: 'Designed for University Rectors, Deans, IT Directors, and institutional cyber risk officers.'
    },

    // 6. Section 5: Strategic Cyber Research Areas
    {
      selector: '.acad-research-section .section-header-block h2',
      id: 'Area Riset Siber Strategis Perguruan Tinggi',
      en: 'Strategic Cyber Research Areas for Higher Education'
    },
    {
      selector: '.acad-research-section .section-header-block p',
      id: 'Memanfaatkan keunggulan riset sivitas akademika untuk membangun solusi pertahanan siber mandiri dan memperkuat ekosistem pertahanan nasional.',
      en: 'Leveraging academic research excellence to develop sovereign cyber defense solutions and strengthen the national defense ecosystem.'
    },

    // 7. Section 6: Official Incident Response Protocol
    {
      selector: '.acad-workflow-section .section-header-block h2',
      id: 'Bagaimana ACAD-CSIRT Menangani Insiden Siber Kampus?',
      en: 'How ACAD-CSIRT Handles Campus Cyber Incidents'
    },
    {
      selector: '.acad-workflow-section .section-header-block p',
      id: 'Alur koordinasi resmi yang transparan dan terukur bagi pengelola IT perguruan tinggi ketika menghadapi indikasi kompromi sistem atau serangan siber aktif.',
      en: 'Transparent and measurable coordination workflow for university IT managers when facing signs of compromise or active cyber attacks.'
    },
    {
      selector: '.workflow-card:nth-child(1) h4',
      id: 'Pelaporan & Verifikasi Awal',
      en: 'Reporting & Initial Triage'
    },
    {
      selector: '.workflow-card:nth-child(1) p',
      id: 'Pengelola IT universitas mengirimkan notifikasi insiden melalui hotline darurat, email PGP, atau formulir online. Tim triage melakukan verifikasi keparahan dalam waktu < 15 menit.',
      en: 'University IT managers notify via emergency hotline, PGP email, or online portal. The triage team verifies severity in < 15 minutes.'
    },
    {
      selector: '.workflow-card:nth-child(2) h4',
      id: 'Isolasi & Preservasi Bukti',
      en: 'Isolation & Evidence Preservation'
    },
    {
      selector: '.workflow-card:nth-child(2) p',
      id: 'Panduan teknis langsung untuk memutus komunikasi Command & Control (C2) peretas, isolasi subnet terdampak, serta pengambilan snapshot memori dan log server untuk kebutuhan forensik.',
      en: 'Direct technical guidance to sever Command & Control (C2), isolate affected subnets, and capture memory and server logs for forensics.'
    },
    {
      selector: '.workflow-card:nth-child(3) h4',
      id: 'Remediasi & Pemulihan',
      en: 'Remediation & Service Recovery'
    },
    {
      selector: '.workflow-card:nth-child(3) p',
      id: 'Pembersihan artefak malware, penutupan celah keamanan (zero-day/vulnerability patch), verifikasi integritas data akademik, dan restorasi layanan dari cadangan aman (air-gapped backup).',
      en: 'Malware artifact removal, vulnerability patching, academic data integrity verification, and service restoration from secure air-gapped backups.'
    },
    {
      selector: '.workflow-card:nth-child(4) h4',
      id: 'Koordinasi BSSN & Audit',
      en: 'BSSN Coordination & Audit'
    },
    {
      selector: '.workflow-card:nth-child(4) p',
      id: 'Penyusunan laporan insiden resmi berstandar BSSN, penyebaran IoC pencegahan ke jejaring kampus lain secara terenkripsi, serta evaluasi tata kelola untuk mencegah insiden berulang.',
      en: 'Compilation of BSSN-standard incident reports, encrypted IoC distribution to campus peers, and governance review to prevent recurrence.'
    },

    // 8. Section 4B: Activities Gallery
    {
      selector: '.acad-activities-gallery-section .section-header-block h2',
      id: 'Aktivitas Nyata Membangun Ekosistem Siber Perguruan Tinggi',
      en: 'Tangible Actions Building the Academic Cyber Ecosystem'
    },
    {
      selector: '.acad-activities-gallery-section .section-header-block p',
      id: 'Dokumentasi otentik kegiatan konsolidasi, peresmian Security Operation Center (SOC), workshop tanggap insiden, dan koordinasi bersama BSSN.',
      en: 'Authentic documentation of consortium consolidation, SOC inaugurations, incident response workshops, and BSSN coordination.'
    },
    {
      selector: '.activity-card[data-story-id="act-1"] h4',
      id: 'Simulasi & Operasionalisasi SOC Kampus',
      en: 'Campus SOC Simulation & Operationalization'
    },
    {
      selector: '.activity-card[data-story-id="act-1"] p',
      id: 'Pelatihan teknis analisis lalu lintas anomali, isolasi server, dan pelaporan ancaman berstandar BSSN bersama para engineer dan mahasiswa perwakilan kampus.',
      en: 'Technical training on anomalous traffic analysis, server isolation, and BSSN threat reporting with engineers and student representatives.'
    },
    {
      selector: '.activity-card[data-story-id="act-2"] h4',
      id: 'Pertemuan Pimpinan CSIRT & Forum Rektorat',
      en: 'CSIRT Leadership Meeting & Rectors Forum'
    },
    {
      selector: '.activity-card[data-story-id="act-2"] p',
      id: 'Musyawarah kerja pimpinan universitas dalam menyatukan protokol pertahanan siber dan kepatuhan UU No. 27/2022 tentang Pelindungan Data Pribadi.',
      en: 'University leadership deliberations unifying cyber defense protocols and compliance with PDP Law No. 27/2022.'
    },
    {
      selector: '.activity-card[data-story-id="act-3"] h4',
      id: 'Perumusan Standarisasi Lab Forensik Siber',
      en: 'Cyber Forensics Lab Standardization Formulation'
    },
    {
      selector: '.activity-card[data-story-id="act-3"] p',
      id: 'Penyusunan kerangka kerja laboratorium siber bersama akademisi untuk mitigasi zero-day attack dan pelindungan repositori riset perguruan tinggi.',
      en: 'Formulation of academic cyber laboratory framework for zero-day mitigation and protection of higher-ed research repositories.'
    },
    {
      selector: '.activity-card[data-story-id="act-4"] h4',
      id: 'Konsolidasi Kesiapsiagaan Siber Pendidikan Tinggi',
      en: 'Consolidation of Higher Education Cyber Readiness'
    },
    {
      selector: '.activity-card[data-story-id="act-4"] p',
      id: 'Sosialisasi Peraturan BSSN No. 10/2020 serta pembinaan sertifikasi Surat Tanda Registrasi (STR) bagi tim CSIRT perguruan tinggi negeri dan swasta.',
      en: 'Dissemination of BSSN Regulation No. 10/2020 and guidance on Registration Certificate (STR) for university CSIRTs.'
    },

    // 9. Direct Blog & Blog Portal
    {
      selector: '.expand-heading',
      id: 'Warta, Riset & Pengumuman Resmi Konsorsium',
      en: 'Consortium News, Research & Official Announcements'
    },
    {
      selector: '.expand-desc',
      id: 'Seluruh publikasi autentik yang dihimpun dari portal resmi acad-csirt.org (News, Blog, Uncategorized). Klik pada kotak artikel untuk membaca seluruh isi berita.',
      en: 'Authentic publications compiled from official portal acad-csirt.org (News, Blog, Uncategorized). Click any card to read the complete article.'
    },
    {
      selector: '.acad-blog-hero-title',
      id: 'Publikasi, Riset & Warta Siber Kampus',
      en: 'Academic Cyber Publications, Research & Intelligence'
    },
    {
      selector: '.acad-blog-hero-desc',
      id: 'Himpunan riset ilmiah mutakhir, laporan insiden siber perguruan tinggi, standardisasi TTIS/BSSN, serta buletin berkala konsorsium keamanan siber nasional.',
      en: 'A repository of cutting-edge scientific research, higher education cyber incident reports, TTIS/BSSN compliance blueprints, and national consortium bulletins.'
    },
    {
      selector: '.acad-sidebar-cta h4',
      id: 'Pusat Bantuan & Koordinasi Insiden',
      en: 'Incident Coordination & Support Center'
    },
    {
      selector: '.acad-sidebar-cta p',
      id: 'Kampus Anda mengalami anomali lalu lintas, ransomware, atau defacement web? Segera hubungi Tim Tanggap Insiden ACAD-CSIRT.',
      en: 'Is your campus experiencing anomalous traffic, ransomware, or web defacement? Contact ACAD-CSIRT Incident Response Team immediately.'
    },
    {
      selector: '.btn-cta-submit',
      id: '<i class="fa-solid fa-triangle-exclamation"></i> Lapor Insiden Siber',
      en: '<i class="fa-solid fa-triangle-exclamation"></i> Report Cyber Incident'
    },
    {
      selector: '.btn-load-more-label',
      id: 'Muat Lebih Banyak Berita',
      en: 'Load More Publications'
    },
    {
      selector: '.load-more-all-loaded-note',
      id: '<i class="fa-solid fa-check"></i> Seluruh 13 warta konsorsium telah dimuat',
      en: '<i class="fa-solid fa-check"></i> All 13 consortium publications loaded'
    },

    // 10. Footer Section
    {
      selector: '.acad-home-footer .acad-footer-col:nth-child(1) p:first-of-type',
      id: 'ACAD-CSIRT (Academic Computer Security Incident Response Team) adalah konsorsium koordinasi pertahanan dan tanggap insiden siber resmi perguruan tinggi di Indonesia, bersinergi dengan BSSN dan mitra global.',
      en: 'ACAD-CSIRT (Academic Computer Security Incident Response Team) is the official higher education cyber defense and incident response consortium in Indonesia, partnering with BSSN and global organizations.'
    },
    {
      selector: '.acad-home-footer .acad-footer-col:nth-child(1) p:last-of-type',
      id: 'Konsorsium Resmi Sektor Pendidikan Tinggi Indonesia.',
      en: 'Official Higher Education Cyber Consortium of Indonesia.'
    },
    {
      selector: '.acad-home-footer .acad-footer-col:nth-child(2) h4',
      id: 'Navigasi Portal',
      en: 'Portal Navigation'
    },
    {
      selector: '.acad-home-footer .acad-footer-col:nth-child(3) h4',
      id: 'Publikasi & Riset',
      en: 'Publications & Research'
    },
    {
      selector: '.acad-home-footer .acad-footer-col:nth-child(4) h4',
      id: 'Sekretariat Nasional',
      en: 'National Secretariat'
    },
    {
      selector: '.acad-footer-compliance',
      id: 'RFC 2350 Profile Compliant • BSSN TTIS Guidelines • Kepatuhan UU No. 27/2022 (PDP)',
      en: 'RFC 2350 Profile Compliant • BSSN TTIS Guidelines • PDP Law No. 27/2022 Compliance'
    },

    // =========================================================================
    // 11. History Dossier Section (/history/ / template-history.php)
    // =========================================================================
    // Hero & Executive Summary
    {
      selector: '.acad-history-hero .acad-hero-title',
      id: 'Sejarah <span>CSIRT Akademik</span> di Indonesia',
      en: 'History of <span>Academic CSIRTs</span> in Indonesia'
    },
    {
      selector: '.acad-history-hero .acad-hero-desc',
      id: 'Menelusuri rekam jejak evolusi keamanan siber pendidikan tinggi Indonesia dari inisiatif perintis hingga institusionalisasi Tim Tanggap Insiden Siber bersertifikat resmi BSSN.',
      en: 'Tracing the evolution of Indonesian higher-education cybersecurity from pioneering volunteer efforts to institutionalized, BSSN-certified Computer Security Incident Response Teams.'
    },
    {
      selector: '.acad-exec-header h3',
      id: 'Ringkasan Eksekutif',
      en: 'Executive Summary'
    },
    {
      selector: '.acad-exec-summary p.acad-exec-text:nth-of-type(1)',
      id: 'Sejarah CSIRT Akademik di Indonesia berakar sejak tahun <strong>2009</strong>, yang secara definitif dicatat dalam dokumentasi ACAD-CSIRT sebagai awal mula komunitas CSIRT akademik di tanah air. Pada tahun 2010, pembangunan fondasi kapabilitas teknis, riset, dan literasi keamanan terus berkembang melalui inisiatif sivitas akademika di Swiss German University. Pada tahun <strong>2011</strong>, komunitas keamanan siber di <strong>Swiss German University (SGU)</strong> secara formal mendirikan <strong>ACAD-CSIRT</strong>, memulai kepemimpinan ketahanan siber pendidikan tinggi nasional selama lebih dari satu setengah dekade.',
      en: 'The history of Academic CSIRTs in Indonesia traces back to <strong>2009</strong>, identified in ACAD-CSIRT\'s own definitive documentation as the beginning of the academic CSIRT community. In 2010, foundation-building activities expanded across research, security awareness, and technical capabilities, including initiatives connected with Swiss German University. In <strong>2011</strong>, the academic cybersecurity community at <strong>Swiss German University (SGU)</strong> formally established <strong>ACAD-CSIRT</strong>, setting in motion more than a decade and a half of higher-education cyber-resilience leadership.'
    },
    {
      selector: '.acad-exec-summary p.acad-exec-text:nth-of-type(2)',
      id: 'Dari ekspansi edukasi multi-kampus (2012–2014) dan profesionalisasi berbasis ISO 27001 / metodologi tanggap insiden (2015–2018), konsorsium melangkah ke riset honeynet dan koordinasi akademik nasional (2019–2020), institusionalisasi lewat rekonsiliasi Munas II (2021–2022), pendirian SGU SOC sebagai pusat operasional (2023), integrasi terpadu SOC–CSIRT (2024), hingga akselerasi sertifikasi registrasi STR BSSN kampus se-Indonesia (2025). Memasuki tahun <strong>2026</strong>, ACAD-CSIRT telah matang sebagai ekosistem ketahanan siber akademik terpadu yang memadukan CSIRT kampus, SOC, intelijen ancaman, riset, edukasi, tata kelola BSSN, dan kolaborasi industri.',
      en: 'From early expansion into university education (2012–2014) and professionalization with ISO 27001 / IR methodology (2015–2018), the consortium progressed to honeynet research and national academic coordination (2019–2020), national institutionalization via Munas II (2021–2022), the launch of the SGU SOC as an operational nerve center (2023), SOC–CSIRT integration (2024), and nationwide BSSN STR registration scaling (2025). By <strong>2026</strong>, ACAD-CSIRT stands as a mature academic cyber-resilience ecosystem uniting campus CSIRTs, SOCs, threat intelligence, education, BSSN governance, and industry collaboration across Indonesia.'
    },

    // Stat card labels
    {
      selector: '.acad-stats-grid .acad-stat-card:nth-child(1) .acad-stat-label',
      id: 'Tahun Awal (Komunitas)',
      en: 'Inception Year (Community)'
    },
    {
      selector: '.acad-stats-grid .acad-stat-card:nth-child(2) .acad-stat-label',
      id: 'Pendirian Formal (SGU)',
      en: 'Formal Establishment (SGU)'
    },
    {
      selector: '.acad-stats-grid .acad-stat-card:nth-child(3) .acad-stat-label',
      id: 'Tahun Perjalanan Evolusi',
      en: 'Years of Evolution'
    },
    {
      selector: '.acad-stats-grid .acad-stat-card:nth-child(4) .acad-stat-label',
      id: 'Era Sertifikasi STR BSSN',
      en: 'BSSN Certification Era'
    },

    // Section 2: Timeline Milestones (2009 - 2026)
    {
      selector: '#timeline .acad-section-heading h2',
      id: 'Linimasa Sejarah & Tonggak Tanggap Insiden Akademik (2009–2026)',
      en: 'Milestones of Academic Incident Response (2009–2026)'
    },
    {
      selector: '#timeline .acad-section-heading p',
      id: 'Kronologi sejarah definitif CSIRT Perguruan Tinggi di Indonesia dari awal pembentukan komunitas di SGU hingga kematangan ekosistem siber nasional.',
      en: 'The definitive chronological history of Academic CSIRTs in Indonesia from community inception at SGU to nationwide cyber-resilience maturity.'
    },

    // 2009
    {
      selector: '.acad-timeline-item[data-year="2009"] .acad-status-badge',
      id: 'Awal Mula',
      en: 'Beginning'
    },
    {
      selector: '.acad-timeline-item[data-year="2009"] .acad-item-title',
      id: 'Awal Mula Komunitas CSIRT Akademik',
      en: 'Beginning of Academic CSIRT Community'
    },
    {
      selector: '.acad-timeline-item[data-year="2009"] .acad-item-desc',
      id: 'Dokumentasi resmi ACAD-CSIRT mencatat tahun 2009 sebagai titik awal komunitas CSIRT Akademik di Indonesia, menandai lahirnya kolaborasi keamanan siber di kalangan sivitas akademika perintis.',
      en: 'ACAD-CSIRT\'s own later documentation identifies 2009 as the beginning of the Academic CSIRT community in Indonesia, marking the nascent spark of mutual cybersecurity collaboration among academic pioneers.'
    },
    {
      selector: '.acad-timeline-item[data-year="2009"] .acad-item-meta',
      id: '<i class="fa-solid fa-users"></i> Pihak Utama: <span>Perintis Keamanan Siber & Peneliti Akademik</span>',
      en: '<i class="fa-solid fa-users"></i> Key Actors: <span>Academic Cybersecurity Pioneers & Researchers</span>'
    },

    // 2010
    {
      selector: '.acad-timeline-item[data-year="2010"] .acad-status-badge',
      id: 'Pembentukan Fondasi',
      en: 'Foundation-building'
    },
    {
      selector: '.acad-timeline-item[data-year="2010"] .acad-item-title',
      id: 'Pembentukan Fondasi & Kapabilitas Teknis',
      en: 'Foundation-Building & Technical Capabilities'
    },
    {
      selector: '.acad-timeline-item[data-year="2010"] .acad-item-desc',
      id: 'Komunitas yang sedang berkembang memperkuat riset, kesadaran keamanan informasi, dan kapabilitas teknis, termasuk berbagai inisiatif awal bersama Swiss German University (SGU).',
      en: 'The emerging community develops its research, security-awareness, and technical capabilities, including foundational activities closely associated with Swiss German University (SGU).'
    },
    {
      selector: '.acad-timeline-item[data-year="2010"] .acad-item-meta',
      id: '<i class="fa-solid fa-microchip"></i> Pihak Utama: <span>Komunitas Berkembang, Kelompok Akademik SGU</span>',
      en: '<i class="fa-solid fa-microchip"></i> Key Actors: <span>Emerging Community, SGU Academic Group</span>'
    },

    // 2011
    {
      selector: '.acad-timeline-item[data-year="2011"] .acad-status-badge',
      id: 'Pendirian Formal',
      en: 'Formal Establishment'
    },
    {
      selector: '.acad-timeline-item[data-year="2011"] .acad-item-title',
      id: 'Pendirian Formal ACAD-CSIRT di SGU',
      en: 'Formal Establishment of ACAD-CSIRT at SGU'
    },
    {
      selector: '.acad-timeline-item[data-year="2011"] .acad-item-desc',
      id: 'Komunitas keamanan siber di Swiss German University secara formal mendirikan ACAD-CSIRT. Tonggak sejarah penting ini meletakkan fondasi institusional bagi penanganan insiden keamanan komputer perguruan tinggi di Indonesia.',
      en: 'The academic cybersecurity community at Swiss German University formally established ACAD-CSIRT. This definitive milestone established the institutional roots of higher-education computer security incident response in Indonesia.'
    },
    {
      selector: '.acad-timeline-item[data-year="2011"] .acad-item-meta',
      id: '<i class="fa-solid fa-building-columns"></i> Pihak Utama: <span>Swiss German University (SGU), Para Pendiri ACAD-CSIRT</span>',
      en: '<i class="fa-solid fa-building-columns"></i> Key Actors: <span>Swiss German University (SGU), ACAD-CSIRT Founders</span>'
    },

    // 2012-2014
    {
      selector: '.acad-timeline-item[data-year="2012-2014"] .acad-status-badge',
      id: 'Perluasan Jangkauan',
      en: 'Expansion'
    },
    {
      selector: '.acad-timeline-item[data-year="2012-2014"] .acad-item-title',
      id: 'Perluasan Edukasi & Jangkauan Antar-Kampus',
      en: 'Expansion into Education & Outreach'
    },
    {
      selector: '.acad-timeline-item[data-year="2012-2014"] .acad-item-desc',
      id: 'Organisasi berkembang dari komunitas pendiri menuju edukasi keamanan siber universitas yang lebih luas, pelatihan teknis, lokakarya penanganan insiden, dan sosialisasi antar-kampus.',
      en: 'The organization moves from its founding community into broader university cybersecurity education, technical training, incident handling workshops, and multi-campus outreach.'
    },
    {
      selector: '.acad-timeline-item[data-year="2012-2014"] .acad-item-meta',
      id: '<i class="fa-solid fa-graduation-cap"></i> Pihak Utama: <span>ACAD-CSIRT, Jaringan Perguruan Tinggi Anggota yang Berkembang</span>',
      en: '<i class="fa-solid fa-graduation-cap"></i> Key Actors: <span>ACAD-CSIRT, Expanding Network of Member Universities</span>'
    },

    // 2015-2018
    {
      selector: '.acad-timeline-item[data-year="2015-2018"] .acad-status-badge',
      id: 'Profesionalisasi',
      en: 'Professionalization'
    },
    {
      selector: '.acad-timeline-item[data-year="2015-2018"] .acad-item-title',
      id: 'Profesionalisasi, Metodologi IR & ISO 27001',
      en: 'Professionalization, IR Methodology & ISO 27001'
    },
    {
      selector: '.acad-timeline-item[data-year="2015-2018"] .acad-item-desc',
      id: 'Metodologi tanggap insiden, kerangka kerja asesmen keamanan informasi, penyelarasan ISO 27001, inisiatif riset, dan kompetensi keamanan siber profesional menjadi semakin terstruktur.',
      en: 'Incident-response methodology, security assessment frameworks, ISO 27001 alignment, research initiatives, and professional cybersecurity competency become increasingly prominent and structured.'
    },
    {
      selector: '.acad-timeline-item[data-year="2015-2018"] .acad-item-meta',
      id: '<i class="fa-solid fa-certificate"></i> Pihak Utama: <span>Tim Teknis ACAD-CSIRT, Auditor Keamanan, Praktisi</span>',
      en: '<i class="fa-solid fa-certificate"></i> Key Actors: <span>ACAD-CSIRT Technical Officers, Security Auditors, Practitioners</span>'
    },

    // 2019-2020
    {
      selector: '.acad-timeline-item[data-year="2019-2020"] .acad-status-badge',
      id: 'Riset & Koordinasi',
      en: 'Research & Coordination'
    },
    {
      selector: '.acad-timeline-item[data-year="2019-2020"] .acad-item-title',
      id: 'Honeynet, Intelijen Ancaman & Koordinasi Akademik',
      en: 'Honeynet, Threat Intel & Academic Coordination'
    },
    {
      selector: '.acad-timeline-item[data-year="2019-2020"] .acad-item-desc',
      id: 'Telemetri honeynet, pertukaran intelijen ancaman, asesmen kerentanan kampus, dan riset keamanan siber pendidikan tinggi menjadi aktivitas utama ACAD-CSIRT di tingkat nasional.',
      en: 'Honeynet telemetry, threat intelligence exchange, university vulnerability assessments, and higher-education security research become major ACAD-CSIRT national activities.'
    },
    {
      selector: '.acad-timeline-item[data-year="2019-2020"] .acad-item-meta',
      id: '<i class="fa-solid fa-network-wired"></i> Pihak Utama: <span>Indonesia Honeynet Project, Analis ACAD-CSIRT</span>',
      en: '<i class="fa-solid fa-network-wired"></i> Key Actors: <span>Indonesian Honeynet Project, ACAD-CSIRT Analysts</span>'
    },

    // 2021-2022
    {
      selector: '.acad-timeline-item[data-year="2021-2022"] .acad-status-badge',
      id: 'Institusionalisasi',
      en: 'Institutionalization'
    },
    {
      selector: '.acad-timeline-item[data-year="2021-2022"] .acad-item-title',
      id: 'Institusionalisasi & Revitalisasi Munas II',
      en: 'Institutionalization & Munas II Revitalization'
    },
    {
      selector: '.acad-timeline-item[data-year="2021-2022"] .acad-item-desc',
      id: 'Komunitas CSIRT akademik memperkuat struktur organisasi dan koordinasi nasional, berpuncak pada Munas II di Bandung yang memilih Prof. Richardus Eko Indrajit bersama 74 pimpinan perguruan tinggi.',
      en: 'The academic CSIRT community develops a stronger organizational and national coordination structure, culminating in Munas II in Bandung, electing Prof. Richardus Eko Indrajit with 74 university leaders.'
    },
    {
      selector: '.acad-timeline-item[data-year="2021-2022"] .acad-item-meta',
      id: '<i class="fa-solid fa-landmark"></i> Pihak Utama: <span>Prof. Richardus Eko Indrajit, UK Maranatha, BSSN, APNIC</span>',
      en: '<i class="fa-solid fa-landmark"></i> Key Actors: <span>Prof. Richardus Eko Indrajit, UK Maranatha, BSSN, APNIC</span>'
    },

    // 2023
    {
      selector: '.acad-timeline-item[data-year="2023"] .acad-status-badge',
      id: 'Transformasi Operasional',
      en: 'Operational Transformation'
    },
    {
      selector: '.acad-timeline-item[data-year="2023"] .acad-item-title',
      id: 'Transformasi Operasional & Pusat SGU SOC',
      en: 'Operational Transformation & SGU SOC Center'
    },
    {
      selector: '.acad-timeline-item[data-year="2023"] .acad-item-desc',
      id: 'SGU SOC menjadi wujud operasional nyata ekosistem ACAD-CSIRT. SGU memfungsikan SOC ini sebagai laboratorium pembelajaran sekaligus pusat koordinasi penanganan insiden siber nasional yang dilaporkan ke ACAD-CSIRT.',
      en: 'The SGU SOC becomes a major physical/operational manifestation of the ACAD-CSIRT ecosystem. SGU describes the SOC as both a learning environment and a national incident-response coordination center for incidents reported to ACAD-CSIRT.'
    },
    {
      selector: '.acad-timeline-item[data-year="2023"] .acad-item-meta',
      id: '<i class="fa-solid fa-display"></i> Pihak Utama: <span>Swiss German University (SGU), SGU SOC, ACAD-CSIRT</span>',
      en: '<i class="fa-solid fa-display"></i> Key Actors: <span>Swiss German University (SGU), SGU SOC, ACAD-CSIRT</span>'
    },

    // 2024
    {
      selector: '.acad-timeline-item[data-year="2024"] .acad-status-badge',
      id: 'Integrasi SOC–CSIRT',
      en: 'SOC–CSIRT Integration'
    },
    {
      selector: '.acad-timeline-item[data-year="2024"] .acad-item-title',
      id: 'Integrasi Komprehensif SOC–CSIRT',
      en: 'Comprehensive SOC–CSIRT Integration'
    },
    {
      selector: '.acad-timeline-item[data-year="2024"] .acad-item-desc',
      id: 'Fokus berkembang dari sekadar pembentukan CSIRT menjadi integrasi pemantauan SOC + penanganan insiden CSIRT + koordinasi regulator (BSSN) + riset akademik dalam satu rantai kerja yang solid.',
      en: 'The focus expands from simply having a CSIRT to integrating SOC monitoring + CSIRT incident response + government coordination (BSSN) + academic research into a seamless pipeline.'
    },
    {
      selector: '.acad-timeline-item[data-year="2024"] .acad-item-meta',
      id: '<i class="fa-solid fa-arrows-split-up-and-left"></i> Pihak Utama: <span>BSSN, ACAD-CSIRT, Tim SOC Kampus, Peneliti Akademik</span>',
      en: '<i class="fa-solid fa-arrows-split-up-and-left"></i> Key Actors: <span>BSSN, ACAD-CSIRT, Campus SOC Teams, Academic Researchers</span>'
    },

    // 2025
    {
      selector: '.acad-timeline-item[data-year="2025"] .acad-status-badge',
      id: 'Peningkatan Skala Nasional',
      en: 'National Scaling'
    },
    {
      selector: '.acad-timeline-item[data-year="2025"] .acad-item-title',
      id: 'Peningkatan Skala Nasional & Percepatan STR BSSN',
      en: 'National Scaling & BSSN STR Certification Drive'
    },
    {
      selector: '.acad-timeline-item[data-year="2025"] .acad-item-desc',
      id: 'ACAD-CSIRT dan BSSN mendorong akselerasi pembentukan dan registrasi CSIRT perguruan tinggi secara nasional, memperluas kepemilikan Surat Tanda Registrasi (STR) BSSN (UGM, UK Maranatha, Atma Jaya, UMY, Unram).',
      en: 'ACAD-CSIRT and BSSN begin explicitly driving the formation and registration of university CSIRTs at national scale, accelerating STR certifications (UGM, UK Maranatha, Atma Jaya, UMY, Unram).'
    },
    {
      selector: '.acad-timeline-item[data-year="2025"] .acad-item-meta',
      id: '<i class="fa-solid fa-stamp"></i> Pihak Utama: <span>BSSN, Konsorsium ACAD-CSIRT, PTN & PTS se-Indonesia</span>',
      en: '<i class="fa-solid fa-stamp"></i> Key Actors: <span>BSSN, ACAD-CSIRT Consortium, PTN & PTS Nationwide</span>'
    },

    // 2026
    {
      selector: '.acad-timeline-item[data-year="2026"] .acad-status-badge',
      id: 'Kematangan Ekosistem',
      en: 'Ecosystem Maturity'
    },
    {
      selector: '.acad-timeline-item[data-year="2026"] .acad-item-title',
      id: 'Kematangan Ekosistem & Ketahanan Siber Akademik Nasional',
      en: 'Ecosystem Maturity & National Academic Cyber Resilience'
    },
    {
      selector: '.acad-timeline-item[data-year="2026"] .acad-item-desc',
      id: 'ACAD-CSIRT kini matang sebagai ekosistem ketahanan siber akademik terpadu yang memadukan: CSIRT Perguruan Tinggi → SOC → Tanggap Insiden → Intelijen Ancaman → Riset Honeynet → Pendidikan Siber → Pelatihan Profesional → Koordinasi BSSN → Kemitraan Industri → Ketahanan Siber Akademik Nasional.',
      en: 'ACAD-CSIRT is best characterized as an academic cyber-resilience ecosystem, combining: University CSIRTs → SOCs → Incident Response → Threat Intelligence → Honeynet/Honeypot Research → Cybersecurity Education → Professional Training → Government Coordination → Industry Collaboration → National Academic Cyber Resilience.'
    },
    {
      selector: '.acad-timeline-item[data-year="2026"] .acad-item-meta',
      id: '<i class="fa-solid fa-shield-halved"></i> Pihak Utama: <span>Ekosistem Nasional ACAD-CSIRT, BSSN, Sektor Pendidikan Tinggi</span>',
      en: '<i class="fa-solid fa-shield-halved"></i> Key Actors: <span>National ACAD-CSIRT Ecosystem, BSSN, Higher Education Sector</span>'
    },

    // Section 3: Analysis of Key Developments (8 Modules)
    {
      selector: '#analysis .acad-section-heading h2',
      id: 'Analisis Perkembangan Kunci & Tata Kelola',
      en: 'Analysis of Key Developments'
    },
    {
      selector: '#analysis .acad-section-heading p',
      id: 'Kajian mendalam mengenai kebijakan institusional, evolusi struktural, pola ancaman, dan mekanisme kolaborasi penanganan insiden pendidikan tinggi Indonesia.',
      en: 'An examination of institutional policies, structural evolutions, threat patterns, and collaborative mechanisms in Indonesian higher education cyber response.'
    },
    // Module 1
    {
      selector: '.acad-analysis-card[data-module="1"] h3',
      id: 'Awal Mula Komunitas & Pendirian Formal di SGU (2009–2011)',
      en: 'Community Inception & Formal Establishment at SGU (2009–2011)'
    },
    {
      selector: '.acad-analysis-card[data-module="1"] p',
      id: 'Dokumentasi resmi ACAD-CSIRT mengidentifikasi tahun 2009 sebagai awal mula komunitas CSIRT akademik di Indonesia. Sepanjang tahun 2010, komunitas memperkuat riset dan kapabilitas tanggap insiden. Pada tahun 2011, komunitas keamanan siber di Swiss German University (SGU) secara formal mendirikan ACAD-CSIRT, meletakkan batu pertama ketahanan siber pendidikan tinggi terstruktur di Indonesia.',
      en: 'ACAD-CSIRT\'s definitive documentation identifies 2009 as the beginning of the academic CSIRT community in Indonesia. Throughout 2010, the emerging community focused on foundation-building across research, security-awareness, and technical incident response capabilities. In 2011, the academic cybersecurity community at Swiss German University (SGU) formally established ACAD-CSIRT, creating the cornerstone for structured higher-education cyber resilience in Indonesia.'
    },
    {
      selector: '.acad-analysis-card[data-module="1"] .acad-card-tag',
      id: 'Era Pendirian',
      en: 'Founding Era'
    },
    // Module 2
    {
      selector: '.acad-analysis-card[data-module="2"] h3',
      id: 'Mandat Regulasi & Kerangka Hukum',
      en: 'Mandates & Regulatory Framework'
    },
    {
      selector: '.acad-analysis-card[data-module="2"] p',
      id: 'Peraturan pemerintah dan arahan keamanan siber nasional secara sistematis membingkai CSIRT kampus modern. Peraturan Kominfo No. 8/2012 membentuk ID-SIRTII/CC, sementara Peraturan BSSN No. 10/2020 mewajibkan registrasi formal TTIS. UU No. 27/2022 tentang Pelindungan Data Pribadi (PDP) semakin mempertegas keharusan universitas melindungi data riset dan sivitas kampus.',
      en: 'Government law and national cybersecurity directives have systematically framed modern campus CSIRTs. Kominfo Regulation No. 8/2012 established ID-SIRTII/CC, while BSSN Regulation No. 10/2020 on Tim Tanggap Insiden Siber (TTIS) mandated formal registration. The 2022 Personal Data Protection (PDP) Law further compels universities to safeguard research intellectual property and student data.'
    },
    {
      selector: '.acad-analysis-card[data-module="2"] .acad-card-tag',
      id: 'Kepatuhan & Tata Kelola',
      en: 'Compliance & Governance'
    },
    // Module 3
    {
      selector: '.acad-analysis-card[data-module="3"] h3',
      id: 'Pembentukan CSIRT Kampus Formal',
      en: 'Formation of Formal Campus CSIRTs'
    },
    {
      selector: '.acad-analysis-card[data-module="3"] p',
      id: 'Didorong mandat regulasi dan ancaman ransomware serta kebocoran data, universitas mendirikan CSIRT terdaftar resmi. UGM meraih STR PTN pertama pada Juni 2023, disusul UK Maranatha pada Juli 2023, serta UMY (Feb 2026) dan Unram (Jun 2026) yang memperkuat simpul pertahanan di Jawa dan NTB.',
      en: 'Driven by regulatory mandates and severe threats like ransomware and credential dumps, universities established formal, registered CSIRTs. UGM conducted a comprehensive audit to earn the first state university STR in June 2023. UK Maranatha followed in July 2023, while UMY (Feb 2026) and Unram (Jun 2026) added robust certified nodes across Java and NTB.'
    },
    {
      selector: '.acad-analysis-card[data-module="3"] .acad-card-tag',
      id: 'Registrasi STR BSSN',
      en: 'STR Registration'
    },
    // Module 4
    {
      selector: '.acad-analysis-card[data-module="4"] h3',
      id: 'Personel & Struktur Organisasi',
      en: 'Personnel & Organizational Structure'
    },
    {
      selector: '.acad-analysis-card[data-module="4"] p',
      id: 'Mayoritas CSIRT kampus beroperasi di bawah direktorat TI universitas (seperti DSSDI di UGM, atau Fakultas Teknik di UMY di bawah Dr. Nur Hayati). Di tingkat nasional, ACAD-CSIRT beroperasi sebagai entitas nirlaba terstruktur (11–50 personel inti) yang dipimpin Prof. Richardus Eko Indrajit.',
      en: 'Most campus CSIRTs operate as agile units under university IT directorates (e.g., DSSDI at UGM, Engineering at UMY under Dr. Nur Hayati). At the national umbrella level, ACAD-CSIRT functions as a structured non-profit entity (11–50 core personnel) chaired by Prof. Richardus Eko Indrajit, bridging campus teams with government and industry experts.'
    },
    {
      selector: '.acad-analysis-card[data-module="4"] .acad-card-tag',
      id: 'Kepemimpinan Operasional',
      en: 'Operational Leadership'
    },
    // Module 5
    {
      selector: '.acad-analysis-card[data-module="5"] h3',
      id: 'Insiden Utama & Lanskap Ancaman',
      en: 'Major Incidents & Threat Landscape'
    },
    {
      selector: '.acad-analysis-card[data-module="5"] p',
      id: 'Telemetri ancaman nasional menunjukkan kerentanan mendesak: BSSN mencatat 15 portal universitas terdampak kebocoran data dalam sepekan, di samping puluhan ribu aduan kejahatan siber di Polri. CSIRT perguruan tinggi aktif memitigasi ransomware kampus, peretasan defacement web, dan phishing.',
      en: 'National threat telemetry revealed urgent risks: BSSN reported 15 university portals compromised by data breaches in a single week, alongside over 37,000 national cybercrime complaints logged by Polri. Academic CSIRTs actively mitigate campus ransomware, web defacements, student phishing campaigns, and unauthorized data scraping.'
    },
    {
      selector: '.acad-analysis-card[data-module="5"] .acad-card-tag',
      id: 'Mitigasi Ancaman',
      en: 'Threat Mitigation'
    },
    // Module 6
    {
      selector: '.acad-analysis-card[data-module="6"] h3',
      id: 'Penyelarasan Badan & Kelembagaan Nasional',
      en: 'Organizational & Agency Realignment'
    },
    {
      selector: '.acad-analysis-card[data-module="6"] p',
      id: 'Perpres 53/2017 mendirikan BSSN untuk menyatukan koordinasi pertahanan siber nasional. BSSN meresmikan CSIRT sektoral secara teratur, termasuk 43 unit TTIS baru pada Juli 2025 yang mencakup Unika Atma Jaya. Secara paralel, ACAD-CSIRT memperkuat nota kesepahaman bersama BSSN, BRIN, dan Kemendikbud.',
      en: 'Presidential Regulation 53/2017 created BSSN, unifying national cyber defense under a single agency. BSSN systematically inaugurated sectoral CSIRTs—including 43 new TTIS units in July 2025 encompassing Atma Jaya Catholic University. Concurrently, ACAD-CSIRT formalized its collaboration agreements with BSSN, BRIN, and the Ministry of Education.'
    },
    {
      selector: '.acad-analysis-card[data-module="6"] .acad-card-tag',
      id: 'Koordinasi Nasional',
      en: 'National Coordination'
    },
    // Module 7
    {
      selector: '.acad-analysis-card[data-module="7"] h3',
      id: 'Model Pendanaan & Keberlanjutan',
      en: 'Funding Models & Sustainability'
    },
    {
      selector: '.acad-analysis-card[data-module="7"] p',
      id: 'CSIRT universitas terutama didanai anggaran operasional internal perguruan tinggi dan dana abadi kampus. Dukungan tambahan diperoleh melalui program hibah peningkatan kapabilitas BSSN, sarana prasarana, serta kemitraan riset bersama BRIN dan industri teknologi pertahanan siber.',
      en: 'Institutional CSIRTs are primarily funded via internal university operational budgets and university endowment allocations. Supplementary funding arrives through BSSN capacity-building training grants, infrastructure support, and joint consortium partnerships with national research bodies (BRIN) and certified technology sponsors.'
    },
    {
      selector: '.acad-analysis-card[data-module="7"] .acad-card-tag',
      id: 'Struktur Fiskal',
      en: 'Fiscal Structure'
    },
    // Module 8
    {
      selector: '.acad-analysis-card[data-module="8"] h3',
      id: 'Kolaborasi & Peningkatan Kapabilitas SDM',
      en: 'Collaborations & Capacity Building'
    },
    {
      selector: '.acad-analysis-card[data-module="8"] p',
      id: 'Pelatihan silang nasional dan internasional memperkuat kecakapan personel penanggap insiden. Program unggulan mencakup kemitraan JICA dengan IDCare (Universitas Indonesia), keterlibatan teknis APNIC, serta kompetisi peretasan dan pertahanan siber Cyber Jawara oleh CSIRT.ID.',
      en: 'Continuous international and national cross-training fortifies incident responder skills. Key programs include JICA’s partnership with IDCare (Universitas Indonesia) in 2024–25, APNIC technical engagements, and the annual <em>Cyber Jawara</em> national hacking and defense competition run by CSIRT.ID to cultivate academic cyber talent.'
    },
    {
      selector: '.acad-analysis-card[data-module="8"] .acad-card-tag',
      id: 'Pengembangan Talenta',
      en: 'Talent Pipeline'
    },

    // Section 4: Comparative Table
    {
      selector: '#table .acad-section-heading h2',
      id: 'Tabel Komparatif CSIRT Perguruan Tinggi Utama',
      en: 'Comparative Table of Major Academic CSIRTs'
    },
    {
      selector: '#table .acad-section-heading p',
      id: 'Perbandingan terstruktur tim tanggap insiden siber kampus resmi di Indonesia, ruang lingkup operasional, dan kanal kontak koordinasi.',
      en: 'Structured comparison of recognized Indonesian academic incident response teams, operational scope, and official points of contact.'
    },
    {
      selector: '.acad-table-toolbar .acad-filter-btn[data-filter="all"]',
      id: 'Semua Institusi (7)',
      en: 'All Institutions (7)'
    },
    {
      selector: '.acad-table-toolbar .acad-filter-btn[data-filter="public"]',
      id: 'Perguruan Tinggi Negeri (PTN)',
      en: 'State Universities (PTN)'
    },
    {
      selector: '.acad-table-toolbar .acad-filter-btn[data-filter="private"]',
      id: 'Perguruan Tinggi Swasta (PTS)',
      en: 'Private Universities (PTS)'
    },
    {
      selector: '.acad-table-toolbar .acad-filter-btn[data-filter="network"]',
      id: 'Konsorsium / Jejaring',
      en: 'Consortium / Network'
    },
    {
      selector: '.acad-custom-table th:nth-child(1)',
      id: 'Institusi',
      en: 'Institution'
    },
    {
      selector: '.acad-custom-table th:nth-child(2)',
      id: 'Didirikan / STR',
      en: 'Founded'
    },
    {
      selector: '.acad-custom-table th:nth-child(3)',
      id: 'Ruang Lingkup Operasional',
      en: 'Operational Scope'
    },
    {
      selector: '.acad-custom-table th:nth-child(4)',
      id: 'Struktur Personel',
      en: 'Personnel Structure'
    },
    {
      selector: '.acad-custom-table th:nth-child(5)',
      id: 'Kanal Resmi / Website',
      en: 'Official Channel / Website'
    },

    // Section 5: Call to Action
    {
      selector: '#consortium .acad-cta-card h2',
      id: 'Perkuat Pertahanan Siber Perguruan Tinggi Anda',
      en: 'Strengthen Your Higher Education Cyber Defense'
    },
    {
      selector: '#consortium .acad-cta-card p',
      id: 'Terhubunglah dengan konsorsium nasional ACAD-CSIRT, akses templat standar operasional tanggap insiden siber, dan selaraskan institusi Anda dengan standar registrasi TTIS BSSN.',
      en: 'Connect with the ACAD-CSIRT national consortium, access standard operating incident response templates, and align your institution with BSSN TTIS certification standards.'
    },
    {
      selector: '#consortium .acad-join-cta-trigger .effect-1',
      id: 'Gabung Jejaring ACAD-CSIRT',
      en: 'Join ACAD-CSIRT Network'
    },
    {
      selector: '#consortium .btn-style-one',
      id: '<i class="fa-solid fa-arrow-up-right-from-square"></i> Kunjungi Portal Resmi Konsorsium',
      en: '<i class="fa-solid fa-arrow-up-right-from-square"></i> Visit Official Consortium Portal'
    }
  ];

  // Deep recursive text node scanner
  function translateTextNodes(root, lang) {
    if (!root) return;
    var walker = document.createTreeWalker(
      root,
      NodeFilter.SHOW_TEXT,
      {
        acceptNode: function(node) {
          if (!node.nodeValue || !node.nodeValue.trim()) return NodeFilter.FILTER_REJECT;
          var parent = node.parentElement;
          if (!parent) return NodeFilter.FILTER_REJECT;
          var tag = parent.tagName.toLowerCase();
          if (tag === 'script' || tag === 'style' || tag === 'code' || tag === 'pre') {
            return NodeFilter.FILTER_REJECT;
          }
          return NodeFilter.FILTER_ACCEPT;
        }
      },
      false
    );

    var textNodes = [];
    while (walker.nextNode()) {
      textNodes.push(walker.currentNode);
    }

    textNodes.forEach(function(node) {
      var val = node.nodeValue.trim();
      if (!val) return;

      if (lang === 'en') {
        if (idToEn.has(val)) {
          node.nodeValue = node.nodeValue.replace(val, idToEn.get(val));
        }
      } else {
        if (enToId.has(val)) {
          node.nodeValue = node.nodeValue.replace(val, enToId.get(val));
        }
      }
    });
  }

  // Core Language Application Function
  function applyLanguage(lang) {
    if (lang !== 'en') lang = 'id';
    document.documentElement.setAttribute('data-lang', lang);

    try {
      localStorage.setItem('acad_lang', lang);
    } catch(e) {}

    // 1. Synchronize UI Language Tab Buttons
    $('.island-lang-tab .lang-tab-btn').each(function() {
      var btnLang = $(this).data('lang');
      if (btnLang === lang) {
        $(this).addClass('active').attr('aria-pressed', 'true');
      } else {
        $(this).removeClass('active').attr('aria-pressed', 'false');
      }
    });

    // 2. Apply Targeted Element Rules
    targetRules.forEach(function(rule) {
      var elems = document.querySelectorAll(rule.selector);
      elems.forEach(function(el) {
        var targetContent = (lang === 'en') ? rule.en : rule.id;
        if (targetContent) {
          if (targetContent.indexOf('<') !== -1) {
            el.innerHTML = targetContent;
          } else {
            el.textContent = targetContent;
          }
        }
      });
    });

    // 3. Navigation Links (Desktop Island & Mobile Drawer)
    $('a.island-link, a.island-drawer-link').each(function() {
      var $el = $(this);
      var text = $el.text().trim();
      if (lang === 'en') {
        if (text === 'Publikasi') $el.text('Publications');
        if (text === 'Beranda') $el.text('Home');
        if (text === 'Tentang Kami') $el.text('About');
        if (text === 'Komunitas') $el.text('Community');
        if (text === 'Kapabilitas') $el.text('Capability');
        if (text === 'Tanggap Insiden') $el.text('Incident Response');
        if (text === 'Riset') $el.text('Research');
        if (text === 'Agenda & Munas') $el.text('Events');
        if (text === 'Warta & Edukasi' || text === 'Warta Siber') $el.text('Knowledge');
      } else {
        if (text === 'Publications') $el.text('Publikasi');
        if (text === 'Home') $el.text('Beranda');
        if (text === 'About') $el.text('Tentang Kami');
        if (text === 'Community') $el.text('Komunitas');
        if (text === 'Capability') $el.text('Kapabilitas');
        if (text === 'Incident Response') $el.text('Tanggap Insiden');
        if (text === 'Research') $el.text('Riset');
        if (text === 'Events') $el.text('Agenda & Munas');
        if (text === 'Knowledge') $el.text('Warta & Edukasi');
      }
    });

    // History Table Search Input Placeholder
    if (lang === 'en') {
      $('#acadTableSearch').attr('placeholder', 'Search institution, scope...');
    } else {
      $('#acadTableSearch').attr('placeholder', 'Cari institusi, ruang lingkup...');
    }

    // 4. Filter Pills on Blog Portal & Homepage
    if (lang === 'en') {
      $('.acad-filter-pill[data-filter="all"]').html('<i class="fa-solid fa-layer-group"></i> All Publications');
      $('.acad-filter-pill[data-filter="event"]').html('<i class="fa-solid fa-calendar-check"></i> Events & Conference');
      $('.acad-filter-pill[data-filter="partnership"]').html('<i class="fa-solid fa-handshake"></i> Partnership & BSSN');
      $('.acad-filter-pill[data-filter="research"]').html('<i class="fa-solid fa-microchip"></i> Research & Innovation');
      $('.acad-filter-pill[data-filter="technology"]').html('<i class="fa-solid fa-shield-virus"></i> Technology & SOC');
      $('.acad-filter-pill[data-filter="uncategorized"]').html('<i class="fa-solid fa-newspaper"></i> Consortium News');

      $('.blog-filter-pill[data-filter="all"]').text('All (13)');
      $('.blog-filter-pill[data-filter="event"]').text('Events & Summit');
      $('.blog-filter-pill[data-filter="partnership"]').text('Partnership & BSSN');
      $('.blog-filter-pill[data-filter="tech"]').text('Research & Tech');
      $('.blog-filter-pill[data-filter="general"]').text('Campus News');

      // Placeholders & Search
      $('#acadBlogSearchInput').attr('placeholder', 'Search publications or topics...');
      $('input[name="s"]').attr('placeholder', 'Type keywords...');

      // Card action links & read times
      $('.acad-read-link span').text('Read More');
      $('.blog-read-btn span').text('Read Full Story');
      $('.activity-click-hint').html('Read More <i class="fa-solid fa-arrow-right"></i>');
      $('.acad-read-time').html('<i class="fa-regular fa-clock"></i> 3 min read');
      $('.acad-link-btn:contains("Publikasi"), .acad-link-btn:contains("Publications")').html('Publications <i class="fa-solid fa-arrow-right"></i>');
      $('.acad-link-btn:contains("Lihat Profil CSIRT"), .acad-link-btn:contains("View CSIRT Profile")').html('View CSIRT Profile <i class="fa-solid fa-arrow-right"></i>');
      
      // Sidebar widget titles
      $('.acad-sidebar-widget:has(input[name="s"]) .acad-widget-title').html('<i class="fa-solid fa-magnifying-glass"></i> Search Publications');
      $('.acad-sidebar-widget:has(.acad-recent-list) .acad-widget-title').html('<i class="fa-solid fa-clock-rotate-left"></i> Recent Publications');
      $('.acad-sidebar-widget:has(.acad-cat-list) .acad-widget-title').html('<i class="fa-solid fa-folder-open"></i> Publication Categories');
      $('.acad-cat-load-more-btn:not(.expanded) .cat-load-text').text('Load More Categories');
      $('.acad-cat-load-more-btn.expanded .cat-load-text').text('Show Less');

      // Fullscreen reader UI
      $('#readerAuthorName').text('ACAD-CSIRT Indonesia');
      $('.reader-author-role').text('Official Cybersecurity Consortium Publication');
      $('.reader-footer-info h5').text('Official ACAD-CSIRT Publication');
      $('.reader-footer-info p').text('This bulletin is authentically compiled from Indonesian higher-ed cyber defense ecosystem documentation.');
      $('#readerFooterCloseBtn').html('<i class="fa-solid fa-arrow-left"></i> Back to News');
      $('#readerReadingTime').html('<i class="fa-regular fa-clock"></i> 3 min read');

      // Join Modal UI
      $('.join-modal-header h3').text('Join the ACAD-CSIRT Consortium');
      $('.join-modal-header p').text('Choose your role category to connect with the national academic cyber defense ecosystem.');
      $('.join-role-options label[for="role-univ"] .role-name').text('Higher Education / Campus CSIRT');
      $('.join-role-options label[for="role-univ"] .role-desc').text('Institutional CSIRT, Rectorate, or Campus IT Team');
      $('.join-role-options label[for="role-researcher"] .role-name').text('Cyber Researcher / Faculty');
      $('.join-role-options label[for="role-researcher"] .role-desc').text('Honeypot Research, SOC Lab, & CTI Sharing');
      $('.join-role-options label[for="role-student"] .role-name').text('Student / Cyber Enthusiast');
      $('.join-role-options label[for="role-student"] .role-desc').text('Tier-1 SOC Training & Cyber Jawara Drills');
      $('.join-submit-btn span').text('Submit Registration');
      
    } else {
      // Indonesian (Default)
      $('.acad-filter-pill[data-filter="all"]').html('<i class="fa-solid fa-layer-group"></i> Semua Publikasi');
      $('.acad-filter-pill[data-filter="event"]').html('<i class="fa-solid fa-calendar-check"></i> Event & Munas');
      $('.acad-filter-pill[data-filter="partnership"]').html('<i class="fa-solid fa-handshake"></i> Kemitraan & BSSN');
      $('.acad-filter-pill[data-filter="research"]').html('<i class="fa-solid fa-microchip"></i> Riset & Inovasi');
      $('.acad-filter-pill[data-filter="technology"]').html('<i class="fa-solid fa-shield-virus"></i> Teknologi & SOC');
      $('.acad-filter-pill[data-filter="uncategorized"]').html('<i class="fa-solid fa-newspaper"></i> Warta Konsorsium');

      $('.blog-filter-pill[data-filter="all"]').text('Semua (13)');
      $('.blog-filter-pill[data-filter="event"]').text('Munas & Event');
      $('.blog-filter-pill[data-filter="partnership"]').text('Kemitraan & BSSN');
      $('.blog-filter-pill[data-filter="tech"]').text('Riset & Teknologi');
      $('.blog-filter-pill[data-filter="general"]').text('Warta Kampus');

      // Placeholders & Search
      $('#acadBlogSearchInput').attr('placeholder', 'Cari publikasi atau topik...');
      $('input[name="s"]').attr('placeholder', 'Ketik kata kunci...');

      // Card action links & read times
      $('.acad-read-link span').text('Baca Selengkapnya');
      $('.blog-read-btn span').text('Baca Seluruh Berita');
      $('.activity-click-hint').html('Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i>');
      $('.acad-read-time').html('<i class="fa-regular fa-clock"></i> 3 mnt baca');
      $('.acad-link-btn:contains("Publikasi"), .acad-link-btn:contains("Publications")').html('Publikasi <i class="fa-solid fa-arrow-right"></i>');
      $('.acad-link-btn:contains("Lihat Profil CSIRT"), .acad-link-btn:contains("View CSIRT Profile")').html('Lihat Profil CSIRT <i class="fa-solid fa-arrow-right"></i>');

      // Sidebar widget titles
      $('.acad-sidebar-widget:has(input[name="s"]) .acad-widget-title').html('<i class="fa-solid fa-magnifying-glass"></i> Cari Publikasi');
      $('.acad-sidebar-widget:has(.acad-recent-list) .acad-widget-title').html('<i class="fa-solid fa-clock-rotate-left"></i> Warta Terbaru');
      $('.acad-sidebar-widget:has(.acad-cat-list) .acad-widget-title').html('<i class="fa-solid fa-folder-open"></i> Kategori Publikasi');
      $('.acad-cat-load-more-btn:not(.expanded) .cat-load-text').text('Lihat Kategori Lainnya');
      $('.acad-cat-load-more-btn.expanded .cat-load-text').text('Lihat Lebih Sedikit');

      // Fullscreen reader UI
      $('#readerAuthorName').text('ACAD-CSIRT Indonesia');
      $('.reader-author-role').text('Publikasi Resmi Portal Konsorsium Keamanan Siber');
      $('.reader-footer-info h5').text('Publikasi Resmi ACAD-CSIRT');
      $('.reader-footer-info p').text('Warta ini dihimpun secara otentik dari dokumentasi koordinasi dan ekosistem pertahanan siber perguruan tinggi Indonesia.');
      $('#readerFooterCloseBtn').html('<i class="fa-solid fa-arrow-left"></i> Kembali ke Berita');
      $('#readerReadingTime').html('<i class="fa-regular fa-clock"></i> 3 mnt baca');

      // Join Modal UI
      $('.join-modal-header h3').text('Bergabung dengan Konsorsium ACAD-CSIRT');
      $('.join-modal-header p').text('Pilih kategori peran Anda untuk terhubung ke ekosistem pertahanan siber akademik nasional.');
      $('.join-role-options label[for="role-univ"] .role-name').text('Perguruan Tinggi / CSIRT Kampus');
      $('.join-role-options label[for="role-univ"] .role-desc').text('CSIRT Institusi, Rektorat, atau Tim IT Kampus');
      $('.join-role-options label[for="role-researcher"] .role-name').text('Peneliti / Dosen Siber');
      $('.join-role-options label[for="role-researcher"] .role-desc').text('Riset Honeypot, Lab SOC, & CTI Sharing');
      $('.join-role-options label[for="role-student"] .role-name').text('Mahasiswa / Cyber Enthusiast');
      $('.join-role-options label[for="role-student"] .role-desc').text('Pelatihan Tier-1 SOC & Cyber Jawara Drills');
      $('.join-submit-btn span').text('Kirim Pendaftaran');
    }

    // 5. Deep Recursive Translation of Entire Document Body
    translateTextNodes(document.body, lang);
  }

  // Expose global switcher API
  window.__setAcadLanguage = function(lang) {
    applyLanguage(lang);
  };

  // Initialize on DOM Ready
  $(document).ready(function() {
    var initialLang = 'id';
    try {
      var urlParams = new URLSearchParams(window.location.search);
      initialLang = urlParams.get('lang') || localStorage.getItem('acad_lang') || 'id';
    } catch(e) {}

    // Apply immediately
    applyLanguage(initialLang);

    // Event handler for all language toggle buttons
    $(document).on('click', '.island-lang-tab .lang-tab-btn', function(e) {
      e.preventDefault();
      e.stopPropagation();
      var targetLang = $(this).data('lang');
      applyLanguage(targetLang);
    });
  });

})(jQuery);
