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

      // Research Portal Translations
      { id: "Riset Siber Kampus", en: "Campus Cyber Research" },
      { id: "Riset & Inovasi Siber Kampus", en: "Campus Cyber Research & Innovation" },
      { id: "Laman Khusus Riset Siber Kampus", en: "Dedicated Campus Cyber Research Portal" },
      { id: "Publikasi & Riset Siber Strategis", en: "Strategic Cyber Research & Publications" },
      { id: "Himpunan riset ilmiah mutakhir, inovasi teknologi pertahanan siber kampus, dataset ancaman, dan blueprint teknis laboratorium ACAD-CSIRT Indonesia.", en: "Compendium of cutting-edge scientific research, campus cyber defense innovations, threat datasets, and ACAD-CSIRT laboratory technical blueprints." },
      { id: "Cari publikasi riset, topik ilmiah, atau kata kunci...", en: "Search research publications, scientific topics, or keywords..." },
      { id: "Semua Riset", en: "All Research" },
      { id: "Semua Riset (6)", en: "All Research (6)" },
      { id: "Semua (13)", en: "All (13)" },
      { id: "Munas & Event", en: "Summits & Events" },
      { id: "Kemitraan & BSSN", en: "Partnerships & BSSN" },
      { id: "Riset & Teknologi", en: "Research & Technology" },
      { id: "Warta Kampus", en: "Campus News" },
      { id: "Kolaborasi Riset", en: "Research Collaboration" },
      { id: "Kolaborasi Riset Antar-Kampus", en: "Inter-Campus Research Collaboration" },
      { id: "Baca Riset Lengkap", en: "Read Full Research" },
      { id: "Belum Ada Publikasi Riset", en: "No Research Publications Yet" },
      { id: "Portal Riset Siber", en: "Cyber Research Portal" },
      { id: "Riset Deception & Honeypot", en: "Deception & Honeypot Research" },
      { id: "Blueprint SOC & SIEM", en: "SOC & SIEM Blueprint" },
      { id: "Metodologi DFIR & RFC 2350", en: "DFIR & RFC 2350 Methodology" },
      { id: "Intelijen Ancaman MISP", en: "MISP Threat Intelligence" },

      // Upcoming Event Announcement
      { id: "Acara Mendatang", en: "Upcoming Event" },
      { id: "Munas ACAD-CSIRT Ke-3: Penguatan Kolaborasi Riset Siber Nasional", en: "3rd ACAD-CSIRT National Summit: Strengthening National Cyber Research Collaboration" },
      { id: "24–25 Oktober 2026", en: "October 24–25, 2026" },
      { id: "Lihat Detail", en: "View Details" },
      { id: "OKT", en: "OCT" },

      // Hero Section
      { id: "INDONESIA ACADEMIC CSIRT COMMUNITY", en: "INDONESIA ACADEMIC CSIRT COMMUNITY" },
      { id: "KOMUNITAS ACAD-CSIRT INDONESIA", en: "INDONESIA ACADEMIC CSIRT COMMUNITY" },
      { id: "Strengthening Cybersecurity for Indonesian Campuses", en: "Strengthening Cybersecurity for Indonesian Campuses" },
      { id: "Memperkuat Keamanan Siber Kampus Indonesia", en: "Strengthening Cybersecurity for Indonesian Campuses" },
      { id: "Connecting university CSIRTs, researchers, government and industry to build a resilient academic cyber defense community.", en: "Connecting university CSIRTs, researchers, government and industry to build a resilient academic cyber defense community." },
      { id: "Menghubungkan CSIRT universitas, peneliti, pemerintah, dan industri untuk membangun komunitas pertahanan siber akademik yang tangguh.", en: "Connecting university CSIRTs, researchers, government and industry to build a resilient academic cyber defense community." },
      { id: "JOIN THE COMMUNITY", en: "JOIN THE COMMUNITY" },
      { id: "BERGABUNG DENGAN KOMUNITAS", en: "JOIN THE COMMUNITY" },
      { id: "LAPOR INSIDEN", en: "REPORT INCIDENT" },
      { id: "REPORT INCIDENT", en: "REPORT INCIDENT" },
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
      { id: "Geser horizontal untuk menjelajah linimasa (2009–2026)", en: "Scroll horizontally to explore timeline (2009–2026)" },
      { id: "Pelajari rekam jejak, kronologi sejarah (2009–2026), & regulasi CSIRT", en: "Explore historical track records (2009–2026) & CSIRT governance" },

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
      { id: "Data profil resmi universitas anggota, asal provinsi, unit CSIRT, status registrasi Surat Tanda Registrasi (STR) BSSN, dan spektrum layanan keamanan informasi sivitas akademika se-Indonesia.", en: "Official directory of member universities, provinces, CSIRT units, BSSN Registration Certificate (STR) status, and information security services across Indonesian higher education." },
      { id: "Data profil resmi universitas anggota, asal provinsi, unit CSIRT, status registrasi BSSN, dan spektrum layanan keamanan informasi.", en: "Official profile data of member universities, provinces, CSIRT units, BSSN verification status, and cybersecurity service spectrum." },
      { id: "Total Anggota:", en: "Total Members:" },
      { id: "13 Kampus Terverifikasi", en: "13 Verified Campuses" },
      { id: "Sertifikasi BSSN:", en: "BSSN Certification:" },
      { id: "13 CSIRT STR", en: "13 STR CSIRTs" },
      { id: "Cakupan:", en: "Coverage:" },
      { id: "Jawa & Sumatera", en: "Java & Sumatra" },
      { id: "Jawa &amp; Sumatera", en: "Java &amp; Sumatra" },
      { id: "Status Operasional:", en: "Operational Status:" },
      { id: "100% Aktif", en: "100% Active" },
      { id: "Semua Status", en: "All Statuses" },
      { id: "Semua Tipe", en: "All Types" },
      { id: "PTN (Negeri)", en: "State University (PTN)" },
      { id: "PTS (Swasta)", en: "Private University (PTS)" },
      { id: "Wilayah:", en: "Region:" },
      { id: "Semua Wilayah (13)", en: "All Regions (13)" },
      { id: "Jawa (12)", en: "Java (12)" },
      { id: "Sumatera (1)", en: "Sumatra (1)" },
      { id: "Identitas & Legalitas CSIRT", en: "CSIRT Identity & Legal Accreditation" },
      { id: "Unit Pengelola:", en: "Managing Unit:" },
      { id: "Registrasi BSSN:", en: "BSSN Registration:" },
      { id: "Tanggal Registrasi:", en: "Registration Date:" },
      { id: "Profil RFC 2350:", en: "RFC 2350 Profile:" },
      { id: "Wilayah Operasi:", en: "Operational Region:" },
      { id: "Kontak & Pelaporan Insiden", en: "Contact & Incident Reporting" },
      { id: "Email Incident Response:", en: "Incident Response Email:" },
      { id: "Portal Resmi Institusi:", en: "Official Institutional Portal:" },
      { id: "Deskripsi & Peran Strategis", en: "Description & Strategic Mandate" },
      { id: "Cakupan Konstituensi", en: "Constituency Scope" },
      { id: "Layanan Keamanan Informasi", en: "Information Security Services" },
      { id: "Database Resmi TTIS Pendidikan Tinggi Terverifikasi", en: "Official Verified Higher Education CSIRT Database" },
      { id: "Buka Portal Resmi", en: "Visit Official Portal" },
      { id: "Tutup", en: "Close" },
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
      { id: "Warta & Pengumuman Resmi Konsorsium", en: "Consortium News & Official Announcements" },
      { id: "Warta, Riset & Pengumuman Resmi Konsorsium", en: "Consortium News & Official Announcements" },
      { id: "Seluruh publikasi autentik yang dihimpun dari portal resmi acad-csirt.org (News, Blog, Uncategorized). Klik pada kotak artikel untuk membaca seluruh isi berita.", en: "Authentic publications compiled from official portal acad-csirt.org (News, Blog, Uncategorized). Click any card to read the complete article." },
      { id: "Publikasi & Warta Siber Kampus", en: "Academic Cyber Publications & News" },
      { id: "Publikasi, Riset & Warta Siber Kampus", en: "Academic Cyber Publications & News" },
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
      { id: "Mitra Terpercaya", en: "Trusted Partners" },
      { id: "Organisasi mitra strategis yang bersinergi memperkuat pertahanan siber akademik", en: "Organizations we're proud to work with" },
      { id: "Jejaring Kolaborasi", en: "Our Network" },
      { id: "Tidak ada artikel yang cocok dengan filter atau kata kunci pencarian Anda.", en: "No articles match your filter or search keywords." },
      { id: "Lihat Kategori Lainnya", en: "Load More Categories" },
      // Expert Team Section
      { id: "Temui Tim Pakar yang Mendorong Visi dan Misi Kami", en: "Meet the Expert Team Powering Our Goals and Ambitions" },
      { id: "Meet the Expert Team Powering Our Goals and Ambitions", en: "Meet the Expert Team Powering Our Goals and Ambitions" },
      { id: "Muat Lebih Banyak", en: "Load More" },
      { id: "Tampilkan Lebih Sedikit", en: "Show Less" },
      { id: "Load More", en: "Load More" },
      { id: "Show Less", en: "Show Less" },
      { id: "Ketua Umum", en: "Chairman" },
      { id: "Chairman", en: "Chairman" },
      { id: "Chief of Operation", en: "Chief of Operation" },
      { id: "Chief of Organisation", en: "Chief of Organisation" },
      { id: "Wakil 1 (Sekretaris Jenderal)", en: "Deputy 1 (Secretary Generale)" },
      { id: "Deputy 1 (Secretary Generale)", en: "Deputy 1 (Secretary Generale)" },
      { id: "Wakil 2 (Keuangan)", en: "Deputy 2 (Financial)" },
      { id: "Deputy 2 (Financial)", en: "Deputy 2 (Financial)" },
      { id: "Wakil 3 (Wakil Umum)", en: "Deputy 3 (General Deputy)" },
      { id: "Deputy 3 (General Deputy)", en: "Deputy 3 (General Deputy)" },
      { id: "Wakil 1 (Kolaborasi, Operasi Tim IR, Kurikulum)", en: "Deputy 1 (Collaboration, IR Team Operation, Curriculum Lead)" },
      { id: "Deputy 1 (Collaboration, IR Team Operation, Curriculum Lead)", en: "Deputy 1 (Collaboration, IR Team Operation, Curriculum Lead)" },
      { id: "Wakil 3 (Kerjasama & Hubungan Masyarakat)", en: "Deputy 3 (Cooperation & Public Relation)" },
      { id: "Deputy 3 (Cooperation & Public Relation)", en: "Deputy 3 (Cooperation & Public Relation)" },

      // Leadership & Guidance Documents (Section 5)
      { id: '"Kedaulatan Riset Bangsa Berakar pada Integritas Keamanan Siber Kampus"', en: '"National Research Sovereignty is Rooted in Campus Cyber Security Integrity"' },
      { id: 'Kedaulatan Riset Bangsa Berakar pada Integritas Keamanan Siber Kampus', en: 'National Research Sovereignty is Rooted in Campus Cyber Security Integrity' },
      { id: 'Perguruan tinggi menyimpan karya intelektual, basis data sivitas akademika, dan riset-riset strategis masa depan bangsa. ACAD-CSIRT hadir bukan hanya sebagai pemadam kebakaran saat terjadi peretasan, melainkan sebagai wadah gotong royong nasional agar setiap kampus memiliki kapasitas pertahanan siber yang mandiri, tanggap, dan terstandarisasi.', en: 'Higher education institutions harbor intellectual property, academic community databases, and strategic research for the nation\'s future. ACAD-CSIRT exists not merely as a firefighter during breaches, but as a national mutual-cooperation consortium ensuring every campus possesses an autonomous, responsive, and standardized cyber defense capability.' },
      { id: 'Ketua Umum ACAD-CSIRT Indonesia • Guru Besar Ilmu Komputer', en: 'Chairman of ACAD-CSIRT Indonesia • Professor of Computer Science' },
      { id: 'Dokumen Acuan & Standar Resmi', en: 'Official Guidance Documents & Standards' },
      { id: 'Pedoman teknis pembentukan CSIRT, format pelaporan insiden, dan regulasi pemerintah yang dapat diunduh gratis oleh pengelola IT kampus.', en: 'Technical guidelines for CSIRT establishment, incident reporting formats, and government regulations available for campus IT administrators.' },
      { id: 'Template Dokumen RFC 2350 Kampus', en: 'Campus RFC 2350 Document Template' },
      { id: 'Standar Deskripsi CSIRT Institusi', en: 'Institutional CSIRT Description Standard' },
      { id: 'Peraturan BSSN No. 10/2020 (TTIS)', en: 'BSSN Regulation No. 10/2020 (TTIS)' },
      { id: 'Regulasi Registrasi & Standar CSIRT', en: 'Registration Regulation & CSIRT Standard' },
      { id: 'Format Formulir Laporan Insiden', en: 'Incident Report Form Template' },
      { id: 'Standard Incident Intake Template', en: 'Standard Incident Intake Template' },

      // Blog Post Titles (Bilingual 100% Coverage)
      { id: "Melampaui Perangkat Teknis: Membangun Ketahanan Nasional Melalui Layanan Keamanan Terkelola & Pertahanan Akademik", en: "Beyond the Toolset: Forging National Resilience through Expert-Led Managed Services and Academic Defense" },
      { id: "Beyond the Toolset: Forging National Resilience through Expert-Led Managed Services and Academic Defense", en: "Beyond the Toolset: Forging National Resilience through Expert-Led Managed Services and Academic Defense" },
      { id: "Web Defacement: Cuma Pamer Hingga Mau Jadi ‘Pahlawan’", en: "Web Defacement: Mere Showing Off to Becoming a 'Hero'" },
      { id: "“Journey To Munas” Audiensi Dengan Pihak BSSN", en: "“Journey To Munas” Audience with BSSN Leadership" },
      { id: "MUNAS II ACAD-CSIRT 2022", en: "MUNAS II ACAD-CSIRT 2022 National Congress" },
      { id: "Munas II ACAD-CSIRT 2022 Universitas Kristen Maranatha", en: "Munas II ACAD-CSIRT 2022 at Maranatha Christian University" },
      { id: "Susunan Kepengurusan ACAD-CSIRT Periode 2022-2026", en: "ACAD-CSIRT Board of Leadership (2022-2026 Term)" },
      { id: "Kampus dalam Bahaya Siber", en: "Campuses in Cyber Danger: Threat Landscape" },
      { id: "Tim Riset Raih Terobosan Kunci dalam Koreksi Kesalahan Kuantum", en: "Research Team Achieves Breakthrough in Quantum Error Correction" },
      { id: "Research Team Achieves Breakthrough in Quantum Error Correction", en: "Research Team Achieves Breakthrough in Quantum Error Correction" },
      { id: "Framework AI Baru Memungkinkan Pemrosesan Real-Time pada Perangkat Edge", en: "New AI Framework Enables Real-Time Processing on Edge Devices" },
      { id: "New AI Framework Enables Real-Time Processing on Edge Devices", en: "New AI Framework Enables Real-Time Processing on Edge Devices" },
      { id: "Laporan Keamanan IPv6 Diterbitkan Melalui Kolaborasi Bersama APJII", en: "IPv6 Security Report Published in Collaboration with APJII" },
      { id: "IPv6 Security Report Published in Collaboration with APJII", en: "IPv6 Security Report Published in Collaboration with APJII" },
      { id: "ACAD-CSIRT Paparkan Riset Sensor pada Konferensi Honeypot Internasional", en: "ACADCSIRT Presents at International Honeypot Conference" },
      { id: "ACADCSIRT Presents at International Honeypot Conference", en: "ACADCSIRT Presents at International Honeypot Conference" },
      { id: "Kemitraan Strategis Baru dengan BSSN Perkuat Keamanan Siber Nasional", en: "New Partnership with BSSN Strengthens National Cybersecurity" },
      { id: "New Partnership with BSSN Strengthens National Cybersecurity", en: "New Partnership with BSSN Strengthens National Cybersecurity" },
      { id: "Workshop Praktik Terbaik SOC Tarik Minat Para Pakar & Pimpinan Industri", en: "SOC Best Practices Workshop Attracts Industry Leaders" },
      { id: "SOC Best Practices Workshop Attracts Industry Leaders", en: "SOC Best Practices Workshop Attracts Industry Leaders" },
      { id: "Munas ACAD-CSIRT Ke-3: Penguatan Kolaborasi Riset Siber Nasional", en: "3rd ACAD-CSIRT National Summit: Strengthening National Cyber Research Collaboration" },
      // Categories & Metadata
      { id: "Event, Kemitraan", en: "Event, Partnership" },
      { id: "Event, Partnership", en: "Event, Partnership" },
      { id: "Uncategorized", en: "Consortium News" },
      { id: "Warta Konsorsium", en: "Consortium News" },
      { id: "Warta Umum", en: "Campus News" },
      { id: "Riset & Inovasi", en: "Research & Innovation" },
      { id: "Teknologi & SOC", en: "Technology & SOC" },
      { id: "Publikasi Ilmiah", en: "Scientific Publication" },
      { id: "Event & Konferensi", en: "Events & Conference" },
      { id: "Tag Artikel:", en: "Article Tags:" },
      { id: "Bagikan Artikel:", en: "Share Article:" },
      { id: "Lihat Publikasi Lainnya", en: "View Other Publications" },
      { id: "Kembali ke Daftar Publikasi", en: "Back to Publications" },
      { id: "Acara Mendatang", en: "Upcoming Event" },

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
      id: '<span class="hero-title-main">Memperkuat Keamanan Siber</span> <span class="highlight-text">Kampus Indonesia</span>',
      en: '<span class="hero-title-main">Strengthening Cybersecurity</span> <span class="highlight-text">for Indonesian Campuses</span>'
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
      id: 'LAPOR INSIDEN',
      en: 'REPORT INCIDENT'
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
      id: 'Sejarah Panjang Sejak 2009 & Formal 2011',
      en: 'Long History Since 2009 & Formally 2011'
    },
    {
      selector: '.about-meta-list .meta-item:nth-child(1) .m-desc',
      id: 'Berawal dari inisiatif komunitas 2009 dan didirikan secara formal di Swiss German University (SGU) pada tahun 2011.',
      en: 'Originating from 2009 community initiatives and formally established at Swiss German University (SGU) in 2011.'
    },
    {
      selector: '.about-meta-list .meta-item:nth-child(2) .m-title',
      id: 'Regulasi Resmi BSSN',
      en: 'Official BSSN Regulations'
    },
    {
      selector: '.about-meta-list .meta-item:nth-child(2) .m-desc',
      id: 'Merujuk Peraturan BSSN No. 10/2020, RFC 2350, dan mandat UU No. 27/2022 (PDP).',
      en: 'Aligned with BSSN Regulation No. 10/2020, RFC 2350, and mandate of PDP Law No. 27/2022.'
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
      id: '<i class="fa-solid fa-arrows-left-right"></i> Geser horizontal untuk menjelajah linimasa (2009–2026)',
      en: '<i class="fa-solid fa-arrows-left-right"></i> Scroll horizontally to explore timeline (2009–2026)'
    },
    {
      selector: '.discover-hint',
      id: '<i class="fa-solid fa-clock-rotate-left"></i> Pelajari rekam jejak, kronologi sejarah (2009–2026), & regulasi CSIRT',
      en: '<i class="fa-solid fa-clock-rotate-left"></i> Explore historical track records (2009–2026) & CSIRT governance'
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
      id: 'Warta & Pengumuman Resmi Konsorsium',
      en: 'Consortium News & Official Announcements'
    },
    {
      selector: '.expand-desc',
      id: 'Seluruh publikasi autentik yang dihimpun dari portal resmi acad-csirt.org (News, Blog, Uncategorized). Klik pada kotak artikel untuk membaca seluruh isi berita.',
      en: 'Authentic publications compiled from official portal acad-csirt.org (News, Blog, Uncategorized). Click any card to read the complete article.'
    },
    {
      selector: '.acad-blog-hero-title:not(.acad-research-hero-title)',
      id: 'Publikasi & Warta Siber Kampus',
      en: 'Academic Cyber Publications & News'
    },
    {
      selector: '.acad-blog-hero-desc:not(.acad-research-hero-desc)',
      id: 'Himpunan riset ilmiah mutakhir, laporan insiden siber perguruan tinggi, standardisasi TTIS/BSSN, serta buletin berkala konsorsium keamanan siber nasional.',
      en: 'A repository of cutting-edge scientific research, higher education cyber incident reports, TTIS/BSSN compliance blueprints, and national consortium bulletins.'
    },
    {
      selector: '.acad-research-hero-title',
      id: 'Riset Siber Kampus',
      en: 'Campus Cyber Research'
    },
    {
      selector: '.acad-research-hero-desc',
      id: 'Pusat repositori riset ilmiah keamanan siber mandiri perguruan tinggi Indonesia. Menyajikan 6 area fokus riset strategis dari deteksi deception hingga kolaborasi pertahanan siber nasional.',
      en: 'Independent scientific cybersecurity research repository of Indonesian higher education. Presenting 6 strategic research focus areas from deception detection to national cyber defense collaboration.'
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

    // 9B. Expert Team Section
    {
      selector: '.acad-team-title',
      id: 'Temui Tim Pakar yang Mendorong Visi dan Misi Kami',
      en: 'Meet the Expert Team Powering Our Goals and Ambitions'
    },
    {
      selector: '#acadTeamLoadMoreBtn .acad-team-btn-text',
      id: 'Muat Lebih Banyak',
      en: 'Load More'
    },
    {
      selector: '.acad-team-card[data-member="charles-lim"] .acad-team-role',
      id: 'Chief of Operation',
      en: 'Chief of Operation'
    },
    {
      selector: '.acad-team-card[data-member="eko-indrajit"] .acad-team-role',
      id: 'Ketua Umum',
      en: 'Chairman'
    },
    {
      selector: '.acad-team-card[data-member="solikin"] .acad-team-role',
      id: 'Chief of Organisation',
      en: 'Chief of Organisation'
    },
    {
      selector: '.acad-team-card[data-member="ainur-rony"] .acad-team-role',
      id: 'Wakil 1 (Sekretaris Jenderal)',
      en: 'Deputy 1 (Secretary Generale)'
    },
    {
      selector: '.acad-team-card[data-member="dwiza-riana"] .acad-team-role',
      id: 'Wakil 2 (Keuangan)',
      en: 'Deputy 2 (Financial)'
    },
    {
      selector: '.acad-team-card[data-member="djoni-setiawan"] .acad-team-role',
      id: 'Wakil 3 (Wakil Umum)',
      en: 'Deputy 3 (General Deputy)'
    },
    {
      selector: '.acad-team-card[data-member="izman-herdiansyah"] .acad-team-role',
      id: 'Wakil 1 (Kolaborasi, Operasi Tim IR, Kurikulum)',
      en: 'Deputy 1 (Collaboration, IR Team Operation, Curriculum Lead)'
    },
    {
      selector: '.acad-team-card[data-member="nina-kurnia"] .acad-team-role',
      id: 'Wakil 3 (Kerjasama & Hubungan Masyarakat)',
      en: 'Deputy 3 (Cooperation & Public Relation)'
    },

    // 9C. Section 5: Leadership Quote & Guidance Documents (#leadership)
    {
      selector: '.leadership-heading',
      id: '"Kedaulatan Riset Bangsa Berakar pada Integritas Keamanan Siber Kampus"',
      en: '"National Research Sovereignty is Rooted in Campus Cyber Security Integrity"'
    },
    {
      selector: '.leadership-quote p',
      id: 'Perguruan tinggi menyimpan karya intelektual, basis data sivitas akademika, dan riset-riset strategis masa depan bangsa. ACAD-CSIRT hadir bukan hanya sebagai pemadam kebakaran saat terjadi peretasan, melainkan sebagai wadah gotong royong nasional agar setiap kampus memiliki kapasitas pertahanan siber yang mandiri, tanggap, dan terstandarisasi.',
      en: 'Higher education institutions harbor intellectual property, academic community databases, and strategic research for the nation\'s future. ACAD-CSIRT exists not merely as a firefighter during breaches, but as a national mutual-cooperation consortium ensuring every campus possesses an autonomous, responsive, and standardized cyber defense capability.'
    },
    {
      selector: '.leadership-quote footer span',
      id: 'Ketua Umum ACAD-CSIRT Indonesia • Guru Besar Ilmu Komputer',
      en: 'Chairman of ACAD-CSIRT Indonesia • Professor of Computer Science'
    },
    {
      selector: '.guidance-box .guidance-header h4',
      id: 'Dokumen Acuan & Standar Resmi',
      en: 'Official Guidance Documents & Standards'
    },
    {
      selector: '.guidance-desc',
      id: 'Pedoman teknis pembentukan CSIRT, format pelaporan insiden, dan regulasi pemerintah yang dapat diunduh gratis oleh pengelola IT kampus.',
      en: 'Technical guidelines for CSIRT establishment, incident reporting formats, and government regulations available for campus IT administrators.'
    },
    {
      selector: '.guidance-list .guidance-item:nth-child(1) .g-title',
      id: 'Template Dokumen RFC 2350 Kampus',
      en: 'Campus RFC 2350 Document Template'
    },
    {
      selector: '.guidance-list .guidance-item:nth-child(1) .g-sub',
      id: 'Standar Deskripsi CSIRT Institusi',
      en: 'Institutional CSIRT Description Standard'
    },
    {
      selector: '.guidance-list .guidance-item:nth-child(2) .g-title',
      id: 'Peraturan BSSN No. 10/2020 (TTIS)',
      en: 'BSSN Regulation No. 10/2020 (TTIS)'
    },
    {
      selector: '.guidance-list .guidance-item:nth-child(2) .g-sub',
      id: 'Regulasi Registrasi & Standar CSIRT',
      en: 'Registration Regulation & CSIRT Standard'
    },
    {
      selector: '.guidance-list .guidance-item:nth-child(3) .g-title',
      id: 'Format Formulir Laporan Insiden',
      en: 'Incident Report Form Template'
    },
    {
      selector: '.guidance-list .guidance-item:nth-child(3) .g-sub',
      id: 'Standard Incident Intake Template',
      en: 'Standard Incident Intake Template'
    },

    // 10. Footer Section (2-Column ADIGSI Style)
    {
      selector: '.acad-footer-contact-title',
      id: 'Contact Us',
      en: 'Contact Us'
    },
    {
      selector: '.acad-footer-brand-desc',
      id: 'ACAD-CSIRT (Academic Computer Security Incident Response Team) didirikan dengan visi menjadi pilar utama dalam membangun ekosistem keamanan siber perguruan tinggi yang tangguh dan berkelanjutan di Indonesia. ACAD-CSIRT mendorong kolaborasi aktif antara akademisi, pengelola IT kampus, Badan Siber dan Sandi Negara (BSSN), serta mitra industri dan organisasi internasional untuk menghadapi ancaman siber yang terus berkembang.',
      en: 'ACAD-CSIRT (Academic Computer Security Incident Response Team) was founded with the vision of becoming a key pillar in building a strong and sustainable higher-education cybersecurity ecosystem in Indonesia. ACAD-CSIRT promotes active collaboration between academia, campus IT teams, the National Cyber and Crypto Agency (BSSN), and international organizations to address ever-evolving cyber threats.'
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

    // Section 2: Timeline Milestones (Condensed into 4 Core Historical Eras)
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

    // Era 1: 2009–2011 (Inception & Founding)
    {
      selector: '.acad-timeline-item[data-year="era-1"] .acad-status-badge',
      id: 'Inisiasi & Pendirian',
      en: 'Inception & Founding'
    },
    {
      selector: '.acad-timeline-item[data-year="era-1"] .acad-item-title',
      id: 'Awal Mula Komunitas & Pendirian Formal di SGU',
      en: 'Beginning & Formal Establishment at SGU'
    },
    {
      selector: '.acad-timeline-item[data-year="era-1"] .acad-item-desc',
      id: 'Berakar dari inisiatif komunitas tahun 2009 dan penguatan kapabilitas teknis 2010, sivitas akademika di Swiss German University (SGU) secara formal mendirikan ACAD-CSIRT pada 2011, meletakkan fondasi institusional pertama bagi penanganan insiden siber pendidikan tinggi di Indonesia.',
      en: 'From initial community inception in 2009 and capability-building in 2010, the cybersecurity academic group at Swiss German University (SGU) formally established ACAD-CSIRT in 2011, laying the foundational cornerstone for higher education incident response in Indonesia.'
    },
    {
      selector: '.acad-timeline-item[data-year="era-1"] .acad-item-meta',
      id: '<i class="fa-solid fa-building-columns"></i> Pihak Utama: <span>Swiss German University (SGU) & Perintis Siber Akademik</span>',
      en: '<i class="fa-solid fa-building-columns"></i> Key Actors: <span>Swiss German University (SGU) & Academic Pioneers</span>'
    },

    // Era 2: 2012–2020 (Expansion & Research)
    {
      selector: '.acad-timeline-item[data-year="era-2"] .acad-status-badge',
      id: 'Ekspansi & Riset',
      en: 'Expansion & Research'
    },
    {
      selector: '.acad-timeline-item[data-year="era-2"] .acad-item-title',
      id: 'Perluasan Multi-Kampus, Standar ISO 27001 & Riset Honeynet',
      en: 'Cross-Campus Expansion, ISO 27001 & Honeynet Telemetry'
    },
    {
      selector: '.acad-timeline-item[data-year="era-2"] .acad-item-desc',
      id: 'Konsorsium meluas ke berbagai perguruan tinggi melalui pelatihan penanganan insiden, standarisasi metodologi IR dan ISO 27001 (2015–2018), serta pertukaran telemetri intelijen ancaman nasional bersama Indonesia Honeynet Project (2019–2020).',
      en: 'The consortium expanded across Indonesian universities through cybersecurity education, incident handling workshops, ISO 27001/IR methodology standardization (2015–2018), and threat telemetry exchange with the Indonesia Honeynet Project (2019–2020).'
    },
    {
      selector: '.acad-timeline-item[data-year="era-2"] .acad-item-meta',
      id: '<i class="fa-solid fa-network-wired"></i> Pihak Utama: <span>Jejaring ACAD-CSIRT, Kampus Anggota & Indonesia Honeynet Project</span>',
      en: '<i class="fa-solid fa-network-wired"></i> Key Actors: <span>ACAD-CSIRT Network, University Members & Indonesia Honeynet Project</span>'
    },

    // Era 3: 2021–2023 (Operational Transformation)
    {
      selector: '.acad-timeline-item[data-year="era-3"] .acad-status-badge',
      id: 'Transformasi Operasional',
      en: 'Operational Transformation'
    },
    {
      selector: '.acad-timeline-item[data-year="era-3"] .acad-item-title',
      id: 'Revitalisasi Munas II, Kepatuhan BSSN & Peluncuran SGU SOC',
      en: 'Munas II Revitalization, BSSN Alignment & SGU SOC Launch'
    },
    {
      selector: '.acad-timeline-item[data-year="era-3"] .acad-item-desc',
      id: 'Konsolidasi nasional berpuncak pada Munas II di UK Maranatha Bandung yang memilih Prof. Richardus Eko Indrajit bersama 74 pimpinan kampus, implementasi Peraturan BSSN No. 10/2020, serta peresmian SGU SOC sebagai pusat operasional dan koordinasi insiden nasional.',
      en: 'National consolidation culminated in Munas II at UK Maranatha Bandung electing Prof. Richardus Eko Indrajit with 74 university leaders, alignment with BSSN Reg 10/2020, and the launch of the SGU SOC as a learning environment and national operational response hub.'
    },
    {
      selector: '.acad-timeline-item[data-year="era-3"] .acad-item-meta',
      id: '<i class="fa-solid fa-landmark"></i> Pihak Utama: <span>Prof. Richardus Eko Indrajit, UK Maranatha, SGU SOC & BSSN</span>',
      en: '<i class="fa-solid fa-landmark"></i> Key Actors: <span>Prof. Richardus Eko Indrajit, UK Maranatha, SGU SOC & BSSN</span>'
    },

    // Era 4: 2024–2026+ (Ecosystem Maturity)
    {
      selector: '.acad-timeline-item[data-year="era-4"] .acad-status-badge',
      id: 'Kematangan Ekosistem',
      en: 'Ecosystem Maturity'
    },
    {
      selector: '.acad-timeline-item[data-year="era-4"] .acad-item-title',
      id: 'Integrasi SOC–CSIRT, Akselerasi STR BSSN & Ketahanan Siber Nasional',
      en: 'SOC–CSIRT Integration, Nationwide BSSN STR & Cyber Resilience'
    },
    {
      selector: '.acad-timeline-item[data-year="era-4"] .acad-item-desc',
      id: 'ACAD-CSIRT mencapai kematangan ekosistem penuh: memadukan pemantauan SOC kampus, tanggap insiden cepat, riset pertahanan, kepatuhan UU PDP No. 27/2022, serta percepatan sertifikasi Surat Tanda Registrasi (STR) BSSN bagi PTN dan PTS di seluruh Indonesia (UGM, Maranatha, Atma Jaya, UMY, Unram).',
      en: 'ACAD-CSIRT achieved full ecosystem maturity: integrating campus SOCs, incident response, honeynet research, PDP Law compliance, and nationwide BSSN STR certification scaling for universities (UGM, UK Maranatha, Atma Jaya, UMY, Unram) to safeguard Indonesia\'s higher education.'
    },
    {
      selector: '.acad-timeline-item[data-year="era-4"] .acad-item-meta',
      id: '<i class="fa-solid fa-shield-halved"></i> Pihak Utama: <span>BSSN, Konsorsium ACAD-CSIRT & Kampus Tersertifikasi se-Indonesia</span>',
      en: '<i class="fa-solid fa-shield-halved"></i> Key Actors: <span>BSSN, ACAD-CSIRT Consortium & Certified Campuses Nationwide</span>'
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

    // Section 4: Trusted Partners
    {
      selector: '#partners .acad-section-heading h2',
      id: 'Mitra Terpercaya',
      en: 'Trusted Partners'
    },
    {
      selector: '#partners .acad-section-heading p',
      id: 'Organisasi mitra strategis yang bersinergi memperkuat pertahanan siber akademik',
      en: "Organizations we're proud to work with"
    },
    {
      selector: '#partners .acad-section-badge span[data-lang-key]',
      id: 'Jejaring Kolaborasi',
      en: 'Our Network'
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

  // =========================================================================
  // Comprehensive News & Publications Bilingual Registry
  // Guaranteed translation for all news cards, excerpts, badges, and fullscreen reader
  // =========================================================================
  var newsBilingualRegistry = {
    "post-141": {
      matches: ["post-141", "4093", "indosat-business-acad-csirt-national-resilience", "beyond the toolset", "melampaui perangkat teknis"],
      id: {
        title: "Melampaui Perangkat Teknis: Membangun Ketahanan Nasional Melalui Layanan Keamanan Terkelola & Pertahanan Akademik",
        excerpt: "Pada 15 April 2026, Indosat Business bersama ACAD-CSIRT menyelenggarakan Cybersecurity Customer Gathering tingkat tinggi guna menjembatani fragmentasi perangkat siber melalui operasional terkelola berbasis pakar.",
        category: "Event, Kemitraan",
        date: "18 April 2026",
        author: "ACAD-CSIRT Indonesia • Publikasi Resmi"
      },
      en: {
        title: "Beyond the Toolset: Forging National Resilience through Expert-Led Managed Services and Academic Defense",
        excerpt: "On April 15, 2026, Indosat Business convened a high-level Cybersecurity Customer Gathering with ACAD-CSIRT to address geopolitical realities and bridge fragmented security tools with expert-led operations.",
        category: "Event, Partnership",
        date: "April 18, 2026",
        author: "ACAD-CSIRT Indonesia • Official Publication"
      }
    },
    "post-108": {
      matches: ["post-108", "4094", "web-defacement-cuma-pamer-hingga-mau-jadi-pahlawan", "web defacement"],
      id: {
        title: "Web Defacement: Cuma Pamer Hingga Mau Jadi ‘Pahlawan’",
        excerpt: "Web Defacement atau biasa disebut Web Gravity adalah sebuah kegiatan hacking yang sangat digemari oleh anak-anak muda saat ini di belahan dunia manapun untuk mencari popularitas di dunia underground.",
        category: "Warta Konsorsium",
        date: "12 Maret 2026",
        author: "ACAD-CSIRT Indonesia • Publikasi Resmi"
      },
      en: {
        title: "Web Defacement: Mere Showing Off to Becoming a 'Hero'",
        excerpt: "Web Defacement, also known as Web Gravity, is a hacking activity popular among youth worldwide to seek recognition and underground notoriety by defacing institutional websites.",
        category: "Consortium News",
        date: "March 12, 2026",
        author: "ACAD-CSIRT Indonesia • Official Publication"
      }
    },
    "post-103": {
      matches: ["post-103", "4095", "journey-to-munas-audiensi-dengan-pihak-bssn", "journey to munas", "audiensi dengan pihak bssn"],
      id: {
        title: "“Journey To Munas” Audiensi Dengan Pihak BSSN",
        excerpt: "Panitia Munas ACAD-CSIRT ke-2 yang diwakili oleh Bpk. Solikin, Bpk. Rony, Bpk. Hadi, dan Bpk. Ahsani dalam kesempatan ini melakukan audiensi dengan pihak BSSN untuk persiapan musyawarah nasional.",
        category: "Warta Konsorsium",
        date: "15 Februari 2026",
        author: "ACAD-CSIRT Indonesia • Publikasi Resmi"
      },
      en: {
        title: "“Journey To Munas” Audience with BSSN Leadership",
        excerpt: "The 2nd ACAD-CSIRT Munas committee, represented by Solikin, Rony, Hadi, and Ahsani, held an official audience with BSSN leadership in preparation for the upcoming national congress.",
        category: "Consortium News",
        date: "February 15, 2026",
        author: "ACAD-CSIRT Indonesia • Official Publication"
      }
    },
    "post-100": {
      matches: ["post-100", "4096", "munas-ii-acad-csirt-2022-2", "munas ii acad-csirt 2022"],
      id: {
        title: "MUNAS II ACAD-CSIRT 2022",
        excerpt: "Undangan resmi kepada seluruh Rektor, Dekan, Direktur, dan Kepala Pusat IT Perguruan Tinggi se-Indonesia untuk menghadiri Musyawarah Nasional (MUNAS) II ACAD-CSIRT di Universitas Kristen Maranatha Bandung.",
        category: "Warta Konsorsium",
        date: "15 Februari 2026",
        author: "ACAD-CSIRT Indonesia • Publikasi Resmi"
      },
      en: {
        title: "MUNAS II ACAD-CSIRT 2022 National Congress",
        excerpt: "Official invitation to University Rectors, Deans, and IT Directors across Indonesia to attend the 2nd ACAD-CSIRT National Congress (MUNAS II) at Maranatha Christian University Bandung.",
        category: "Consortium News",
        date: "February 15, 2026",
        author: "ACAD-CSIRT Indonesia • Official Publication"
      }
    },
    "post-93": {
      matches: ["post-93", "4097", "munas-ii-acad-csirt-2022", "universitas kristen maranatha"],
      id: {
        title: "Munas II ACAD-CSIRT 2022 Universitas Kristen Maranatha",
        excerpt: "29 Oktober 2022 merupakan hari bersejarah bagi ACAD-CSIRT dengan terselenggaranya Munas ke-2 di UK Maranatha Bandung, dihadiri 300 delegasi dari 74 perguruan tinggi dan memilih Prof. Richardus Eko Indrajit sebagai Ketua Umum.",
        category: "Warta Konsorsium",
        date: "15 Februari 2026",
        author: "ACAD-CSIRT Indonesia • Publikasi Resmi"
      },
      en: {
        title: "Munas II ACAD-CSIRT 2022 at Maranatha Christian University",
        excerpt: "October 29, 2022 marked a historic day as ACAD-CSIRT held its 2nd National Congress at UK Maranatha Bandung with 300 delegates from 74 universities, electing Prof. Richardus Eko Indrajit as Chairman.",
        category: "Consortium News",
        date: "February 15, 2026",
        author: "ACAD-CSIRT Indonesia • Official Publication"
      }
    },
    "post-85": {
      matches: ["post-85", "4098", "susunan-kepengurusan-acad-csirt-periode-2022-2026", "susunan kepengurusan"],
      id: {
        title: "Susunan Kepengurusan ACAD-CSIRT Periode 2022-2026",
        excerpt: "Surat Keputusan resmi susunan Dewan Pengurus ACAD-CSIRT Indonesia periode 2022-2026 di bawah kepemimpinan Ketua Umum Prof. Dr. Ir. Richardus Eko Indrajit dan Chief of Operation Dr. Ir. Charles Lim.",
        category: "Warta Konsorsium",
        date: "15 Februari 2026",
        author: "ACAD-CSIRT Indonesia • Publikasi Resmi"
      },
      en: {
        title: "ACAD-CSIRT Board of Leadership (2022-2026 Term)",
        excerpt: "Official organizational decree and leadership board of ACAD-CSIRT Indonesia for 2022-2026, led by Chairman Prof. Dr. Ir. Richardus Eko Indrajit and Chief of Operation Dr. Ir. Charles Lim.",
        category: "Consortium News",
        date: "February 15, 2026",
        author: "ACAD-CSIRT Indonesia • Official Publication"
      }
    },
    "post-71": {
      matches: ["post-71", "4099", "kampus-dalam-bahaya-siber", "kampus dalam bahaya"],
      id: {
        title: "Kampus dalam Bahaya Siber",
        excerpt: "Kegiatan ACAD-CSIRT pada 20 Juni 2024 di Ebenezer Building mengangkat tema Kampus dalam Bahaya Siber, menjadi momentum pembentukan komunitas kolaboratif CSIRT perguruan tinggi wilayah Jabodetabek.",
        category: "Warta Konsorsium",
        date: "14 Februari 2026",
        author: "ACAD-CSIRT Indonesia • Publikasi Resmi"
      },
      en: {
        title: "Campuses in Cyber Danger: Threat Landscape",
        excerpt: "ACAD-CSIRT seminar on June 20, 2024 at Ebenezer Building addressing campus cyber risks, driving collaborative CSIRT community formation among universities in Greater Jakarta.",
        category: "Consortium News",
        date: "February 14, 2026",
        author: "ACAD-CSIRT Indonesia • Official Publication"
      }
    },
    "post-12": {
      matches: ["post-12", "4100", "breakthrough-quantum-computing", "quantum error correction", "koreksi kesalahan kuantum"],
      id: {
        title: "Tim Riset Raih Terobosan Kunci dalam Koreksi Kesalahan Kuantum",
        excerpt: "Tim riset komputasi kuantum mendemonstrasikan teknik koreksi kesalahan mutakhir yang membuka jalan bagi komputer kuantum praktis dan kriptografi pasca-kuantum.",
        category: "Riset & Inovasi",
        date: "15 Desember 2025",
        author: "ACAD-CSIRT Indonesia • Publikasi Resmi"
      },
      en: {
        title: "Research Team Achieves Breakthrough in Quantum Error Correction",
        excerpt: "Our quantum computing team has demonstrated a novel error correction technique that could pave the way for practical quantum computers.",
        category: "Research & Innovation",
        date: "December 15, 2025",
        author: "ACAD-CSIRT Indonesia • Official Publication"
      }
    },
    "post-13": {
      matches: ["post-13", "4101", "ai-edge-devices", "edge devices", "perangkat edge"],
      id: {
        title: "Framework AI Baru Memungkinkan Pemrosesan Real-Time pada Perangkat Edge",
        excerpt: "Peneliti mengembangkan arsitektur jaringan saraf tiruan ringan yang menghadirkan kapabilitas kecerdasan buatan adaptif pada ponsel pintar dan perangkat IoT kampus.",
        category: "Teknologi & SOC",
        date: "28 November 2025",
        author: "ACAD-CSIRT Indonesia • Publikasi Resmi"
      },
      en: {
        title: "New AI Framework Enables Real-Time Processing on Edge Devices",
        excerpt: "Researchers develop lightweight neural architectures that bring powerful AI capabilities to smartphones and IoT devices.",
        category: "Technology & SOC",
        date: "November 28, 2025",
        author: "ACAD-CSIRT Indonesia • Official Publication"
      }
    },
    "post-14": {
      matches: ["post-14", "4102", "ipv6-security-report", "ipv6 security", "laporan keamanan ipv6"],
      id: {
        title: "Laporan Keamanan IPv6 Diterbitkan Melalui Kolaborasi Bersama APJII",
        excerpt: "Analisis komprehensif mengenai keamanan jaringan IPv6 pada ISP dan infrastruktur akademik Indonesia menyajikan wawasan serta rekomendasi mitigasi krusial.",
        category: "Publikasi Ilmiah",
        date: "15 Oktober 2024",
        author: "ACAD-CSIRT Indonesia • Publikasi Resmi"
      },
      en: {
        title: "IPv6 Security Report Published in Collaboration with APJII",
        excerpt: "Comprehensive analysis of IPv6 network security across Indonesian ISPs reveals key insights and recommendations.",
        category: "Publication",
        date: "October 15, 2024",
        author: "ACAD-CSIRT Indonesia • Official Publication"
      }
    },
    "post-15": {
      matches: ["post-15", "4103", "honeypot-conference", "international honeypot conference", "konferensi honeypot internasional"],
      id: {
        title: "ACAD-CSIRT Paparkan Riset Sensor pada Konferensi Honeypot Internasional",
        excerpt: "Tim peneliti memaparkan temuan terbaru mengenai penyebaran sensor honeypot canggih pada Konferensi Riset Honeypot Internasional tahunan.",
        category: "Event & Konferensi",
        date: "20 September 2024",
        author: "ACAD-CSIRT Indonesia • Publikasi Resmi"
      },
      en: {
        title: "ACADCSIRT Presents at International Honeypot Conference",
        excerpt: "Our team shared latest findings on advanced honeypot techniques at the annual International Honeypot Research Conference.",
        category: "Events & Conference",
        date: "September 20, 2024",
        author: "ACAD-CSIRT Indonesia • Official Publication"
      }
    },
    "post-16": {
      matches: ["post-16", "4104", "partnership-bssn", "partnership with bssn", "kemitraan strategis baru dengan bssn"],
      id: {
        title: "Kemitraan Strategis Baru dengan BSSN Perkuat Keamanan Siber Nasional",
        excerpt: "Kolaborasi strategis dengan Badan Siber dan Sandi Negara (BSSN) dalam memperkuat infrastruktur dan registrasi TTIS perguruan tinggi se-Indonesia.",
        category: "Kemitraan & BSSN",
        date: "10 Agustus 2024",
        author: "ACAD-CSIRT Indonesia • Publikasi Resmi"
      },
      en: {
        title: "New Partnership with BSSN Strengthens National Cybersecurity",
        excerpt: "Strategic collaboration with the National Cyber and Crypto Agency to enhance Indonesia’s cybersecurity infrastructure.",
        category: "Partnership & BSSN",
        date: "August 10, 2024",
        author: "ACAD-CSIRT Indonesia • Official Publication"
      }
    },
    "post-17": {
      matches: ["post-17", "4105", "soc-workshop", "soc best practices workshop", "workshop praktik terbaik soc"],
      id: {
        title: "Workshop Praktik Terbaik SOC Tarik Minat Para Pakar & Pimpinan Industri",
        excerpt: "Lebih dari 100 profesional keamanan siber menghadiri workshop komprehensif kami mengenai metodologi modern Security Operations Center (SOC) bagi perguruan tinggi.",
        category: "Event & Konferensi",
        date: "5 Juli 2024",
        author: "ACAD-CSIRT Indonesia • Publikasi Resmi"
      },
      en: {
        title: "SOC Best Practices Workshop Attracts Industry Leaders",
        excerpt: "Over 100 security professionals attended our workshop on modern Security Operations Center methodologies.",
        category: "Events & Conference",
        date: "July 5, 2024",
        author: "ACAD-CSIRT Indonesia • Official Publication"
      }
    },
    "post-4109": {
      matches: ["post-4109", "4109", "munas-acad-csirt-ke-3", "munas acad-csirt ke-3"],
      id: {
        title: "Munas ACAD-CSIRT Ke-3: Penguatan Kolaborasi Riset Siber Nasional",
        excerpt: "Munas ACAD-CSIRT Ke-3 berfokus pada penguatan kolaborasi riset keamanan siber nasional, akselerasi pendaftaran STR BSSN bagi perguruan tinggi, dan peresmian sensor honeynet terpadu.",
        category: "Acara Mendatang",
        date: "24–25 Oktober 2026",
        author: "Sekretariat ACAD-CSIRT Indonesia"
      },
      en: {
        title: "3rd ACAD-CSIRT National Summit: Strengthening National Cyber Research Collaboration",
        excerpt: "The 3rd ACAD-CSIRT National Summit focuses on strengthening national cybersecurity research collaboration, accelerating university BSSN STR registrations, and deploying unified honeynet sensors.",
        category: "Upcoming Event",
        date: "October 24–25, 2026",
        author: "ACAD-CSIRT National Secretariat"
      }
    },
    "act-1": {
      matches: ["act-1", "simulasi & operasionalisasi soc kampus", "campus soc simulation"],
      id: {
        title: "Simulasi & Operasionalisasi SOC Kampus",
        excerpt: "Pelatihan teknis analisis lalu lintas anomali, isolasi server terinfeksi, dan pelaporan ancaman berstandar BSSN bersama para engineer dan mahasiswa perwakilan kampus.",
        category: "Triage & Monitoring",
        date: "15 September 2026",
        author: "Divisi Operasional SOC & Lab Keamanan Siber ACAD-CSIRT"
      },
      en: {
        title: "Campus SOC Simulation & Operationalization",
        excerpt: "Technical training on anomalous traffic analysis, infected server isolation, and BSSN threat reporting with university engineers and student analysts.",
        category: "Triage & Monitoring",
        date: "September 15, 2026",
        author: "ACAD-CSIRT SOC Operations & Cyber Lab Division"
      }
    },
    "act-2": {
      matches: ["act-2", "pertemuan pimpinan csirt & forum rektorat", "csirt leadership meeting"],
      id: {
        title: "Pertemuan Pimpinan CSIRT & Forum Rektorat",
        excerpt: "Musyawarah kerja pimpinan universitas dalam menyatukan protokol pertahanan siber dan kepatuhan UU No. 27/2022 tentang Pelindungan Data Pribadi.",
        category: "Forum Nasional",
        date: "Musyawarah Kerja Nasional",
        author: "Sekretariat Konsorsium & Presidium Rektorat"
      },
      en: {
        title: "CSIRT Leadership Meeting & Rectors Forum",
        excerpt: "Executive deliberations among university rectors and CSIRT leaders unifying cyber defense protocols and compliance with PDP Law No. 27/2022.",
        category: "National Forum",
        date: "National Working Conference",
        author: "Consortium Secretariat & Rectors Presidium"
      }
    },
    "act-3": {
      matches: ["act-3", "perumusan standarisasi lab forensik siber", "cyber forensics lab standardization"],
      id: {
        title: "Perumusan Standarisasi Lab Forensik Siber",
        excerpt: "Penyusunan kerangka kerja laboratorium siber bersama akademisi untuk mitigasi zero-day attack dan pelindungan repositori riset perguruan tinggi.",
        category: "Riset & Forensik",
        date: "Program Riset Forensik Akademik",
        author: "Tim Forensik Digital & Lab Siber Bersama"
      },
      en: {
        title: "Cyber Forensics Lab Standardization Formulation",
        excerpt: "Academic cyber laboratory framework formulation for zero-day mitigation and protection of higher-ed research repositories.",
        category: "Research & Forensics",
        date: "Academic Forensics Research Program",
        author: "Digital Forensics Team & Joint Cyber Lab"
      }
    },
    "act-4": {
      matches: ["act-4", "konsolidasi kesiapsiagaan siber pendidikan tinggi", "consolidation of higher education cyber readiness"],
      id: {
        title: "Konsolidasi Kesiapsiagaan Siber Pendidikan Tinggi",
        excerpt: "Sosialisasi Peraturan BSSN No. 10/2020 serta pembinaan sertifikasi Surat Tanda Registrasi (STR) bagi tim CSIRT perguruan tinggi negeri dan swasta.",
        category: "Pembinaan BSSN",
        date: "Koordinasi Badan Siber dan Sandi Negara",
        author: "Direktorat Keamanan Siber Pembangunan Manusia BSSN"
      },
      en: {
        title: "Consolidation of Higher Education Cyber Readiness",
        excerpt: "Dissemination of BSSN Regulation No. 10/2020 and guidance on Registration Certificate (STR) compliance for university CSIRTs across Indonesia.",
        category: "BSSN Guidance",
        date: "National Cyber and Crypto Agency Coordination",
        author: "Directorate of Human Development Cybersecurity, BSSN"
      }
    }
  };

  function findNewsData(storyId, postSlug, postId, rawTitle) {
    if (storyId && newsBilingualRegistry[storyId]) return newsBilingualRegistry[storyId];
    for (var key in newsBilingualRegistry) {
      if (!newsBilingualRegistry.hasOwnProperty(key)) continue;
      var item = newsBilingualRegistry[key];
      if (item.matches) {
        for (var i = 0; i < item.matches.length; i++) {
          var m = item.matches[i].toLowerCase();
          if (storyId && storyId.toLowerCase() === m) return item;
          if (postId && postId.toString() === m) return item;
          if (postSlug && postSlug.toLowerCase() === m) return item;
          if (rawTitle && rawTitle.indexOf(m) !== -1) return item;
        }
      }
    }
    return null;
  }

  // Global helper for stories reader
  window.__getStoryForLanguage = function(storyId, lang) {
    if (!lang) lang = document.documentElement.getAttribute('data-lang') || localStorage.getItem('acad_lang') || 'id';
    var isEn = (lang === 'en');
    var item = findNewsData(storyId, '', '', (storyId || '').toLowerCase());
    if (item) {
      var target = isEn ? item.en : item.id;
      if (target) {
        return {
          title: target.title,
          category: target.category,
          date: target.date,
          author: target.author,
          excerpt: target.excerpt
        };
      }
    }
    return null;
  };

  // Dedicated News Translation Engine
  function translateAllNews(lang) {
    var isEn = (lang === 'en');

    // 1. Process all news & blog cards across Front Page & Blog Portal
    $('.acad-blog-card').each(function() {
      var $card = $(this);
      var storyId = $card.attr('data-story-id') || '';
      var postSlug = $card.attr('data-post-slug') || '';
      var postId = $card.attr('data-post-id') || '';
      var rawTitle = ($card.find('.blog-card-title, .acad-card-title').text() || '').trim().toLowerCase();

      var data = findNewsData(storyId, postSlug, postId, rawTitle);
      if (!data) return;

      var target = isEn ? data.en : data.id;
      if (!target) return;

      // Update Card Title
      var $title = $card.find('.blog-card-title, .acad-card-title');
      if ($title.find('a').length) {
        $title.find('a').text(target.title);
      } else if ($title.length) {
        $title.text(target.title);
      }

      // Update Card Excerpt
      var $excerpt = $card.find('.blog-card-excerpt, .acad-card-excerpt');
      if ($excerpt.length) {
        $excerpt.text(target.excerpt);
      }

      // Update Category Badge
      var $cat = $card.find('.blog-card-cat-pill, .acad-card-badge');
      if ($cat.length && target.category) {
        $cat.text(target.category);
      }

      // Update Date
      var $date = $card.find('.blog-meta-date, .acad-card-meta span:first-child');
      if ($date.length && target.date) {
        $date.html('<i class="fa-regular fa-calendar"></i> ' + target.date);
      }

      // Update Action Button
      var $btn = $card.find('.blog-read-btn span, .acad-read-link span');
      if ($btn.length) {
        $btn.text(isEn ? 'Read Full Story' : 'Baca Seluruh Berita');
      }

      // Update Read Time
      var $time = $card.find('.acad-read-time');
      if ($time.length) {
        $time.html('<i class="fa-regular fa-clock"></i> ' + (isEn ? '3 min read' : '3 mnt baca'));
      }
    });

    // 2. Process Activity Cards on Homepage
    $('.activity-card').each(function() {
      var $act = $(this);
      var storyId = $act.attr('data-story-id') || '';
      var rawTitle = ($act.find('h4').text() || '').trim().toLowerCase();
      var data = findNewsData(storyId, '', '', rawTitle);
      if (!data) return;

      var target = isEn ? data.en : data.id;
      if (!target) return;

      if (target.title) $act.find('h4').text(target.title);
      if (target.excerpt) $act.find('p').text(target.excerpt);
      if (target.category) {
        var $badge = $act.find('.activity-badge');
        var iconHtml = $badge.find('i').prop('outerHTML') || '<i class="fa-solid fa-shield-halved"></i>';
        $badge.html(iconHtml + ' ' + target.category);
      }
      $act.find('.activity-click-hint').html(isEn ? 'Read More <i class="fa-solid fa-arrow-right"></i>' : 'Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i>');
    });

    // 3. Process Single Article Page if present
    var $single = $('.acad-single-article');
    if ($single.length) {
      var sStoryId = $single.attr('data-story-id') || '';
      var sPostSlug = $single.attr('data-post-slug') || '';
      var sPostId = $single.attr('data-post-id') || '';
      var sRawTitle = ($single.find('.acad-single-title').text() || '').trim().toLowerCase();

      var sData = findNewsData(sStoryId, sPostSlug, sPostId, sRawTitle);
      if (sData) {
        var sTarget = isEn ? sData.en : sData.id;
        if (sTarget) {
          $single.find('.acad-single-title').text(sTarget.title);
          if (sTarget.category) {
            $single.find('.acad-cat-pill-link').html('<i class="fa-solid fa-folder-open"></i> ' + sTarget.category);
          }
          if (sTarget.date) {
            $single.find('.acad-card-meta span:first-child').html('<i class="fa-regular fa-calendar"></i> ' + sTarget.date);
          }
          $single.find('.acad-card-meta span:last-child').html('<i class="fa-regular fa-clock"></i> ' + (isEn ? '3 Min Read' : '3 Menit Baca'));
          $single.find('.acad-read-link').html('<i class="fa-solid fa-arrow-left"></i> ' + (isEn ? 'Back to Publications' : 'Kembali ke Daftar Publikasi'));
          $single.find('.acad-filter-pill').html('<i class="fa-solid fa-list"></i> ' + (isEn ? 'View Other Publications' : 'Lihat Publikasi Lainnya'));
        }
      }
    }

    // 4. Update Fullscreen Reader Modal if active
    if (window.__currentStoryId && ($('#fullscreenReaderModal').hasClass('open') || $('#readerModal').hasClass('open'))) {
      var rData = findNewsData(window.__currentStoryId, '', '', (window.__currentStoryId || '').toLowerCase());
      if (rData) {
        var rTarget = isEn ? rData.en : rData.id;
        if (rTarget) {
          $('#readerArticleTitle').text(rTarget.title);
          $('#readerCategoryBadge').text(rTarget.category);
          $('#readerDateBadge').html('<i class="fa-regular fa-calendar"></i> ' + rTarget.date);
          $('#readerAuthorName').text(rTarget.author || (isEn ? 'ACAD-CSIRT Indonesia • Official Publication' : 'ACAD-CSIRT Indonesia • Publikasi Resmi'));
        }
      }
    }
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
      var $icon = $el.find('i').clone();
      var rawText = $el.clone().children().remove().end().text().trim();
      var text = rawText || $el.text().trim();
      var newText = null;

      if (lang === 'en') {
        if (text === 'Publikasi') newText = 'Publications';
        else if (text === 'Beranda') newText = 'Home';
        else if (text === 'Tentang Kami') newText = 'About';
        else if (text === 'Komunitas' || text === 'Komunitas Direktori') newText = (text === 'Komunitas Direktori' ? 'Directory Community' : 'Community');
        else if (text === 'Kapabilitas') newText = 'Capability';
        else if (text === 'Tanggap Insiden' || text === 'Lapor Insiden Siber') newText = (text === 'Lapor Insiden Siber' ? 'Cyber Incident Report' : 'Incident Response');
        else if (text === 'Riset') newText = 'Research';
        else if (text === 'Agenda & Munas') newText = 'Events';
        else if (text === 'Warta & Edukasi' || text === 'Warta Siber' || text === 'Warta' || text === 'Knowledge') newText = 'News';
      } else {
        if (text === 'Publications') newText = 'Publikasi';
        else if (text === 'Home') newText = 'Beranda';
        else if (text === 'About') newText = 'Tentang Kami';
        else if (text === 'Community') newText = 'Komunitas';
        else if (text === 'Directory Community') newText = 'Komunitas Direktori';
        else if (text === 'Capability') newText = 'Kapabilitas';
        else if (text === 'Incident Response') newText = 'Tanggap Insiden';
        else if (text === 'Cyber Incident Report') newText = 'Lapor Insiden Siber';
        else if (text === 'Research') newText = 'Riset';
        else if (text === 'Events') newText = 'Agenda & Munas';
        else if (text === 'Knowledge' || text === 'News') newText = 'Warta';
      }

      if (newText !== null) {
        if ($icon.length) {
          $el.empty().append($icon).append(' ' + newText);
        } else {
          $el.text(newText);
        }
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
      if ($('body').hasClass('page-template-template-research') || $('.acad-research-hero-title').length) {
        $('.acad-filter-pill[data-filter="all"]').html('<i class="fa-solid fa-layer-group"></i> All Research (6)');
        $('#acadBlogSearchInput').attr('placeholder', 'Search cyber research, scientific topics, or keywords...');
      } else {
        $('.acad-filter-pill[data-filter="all"]').html('<i class="fa-solid fa-layer-group"></i> All Publications');
        $('#acadBlogSearchInput').attr('placeholder', 'Search publications or topics...');
      }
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
      if ($('body').hasClass('page-template-template-research') || $('.acad-research-hero-title').length) {
        $('.acad-filter-pill[data-filter="all"]').html('<i class="fa-solid fa-layer-group"></i> Semua Riset (6)');
        $('#acadBlogSearchInput').attr('placeholder', 'Cari riset siber, topik ilmiah, atau kata kunci...');
      } else {
        $('.acad-filter-pill[data-filter="all"]').html('<i class="fa-solid fa-layer-group"></i> Semua Publikasi');
        $('#acadBlogSearchInput').attr('placeholder', 'Cari publikasi atau topik...');
      }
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

    // 6. Comprehensive News & Publications Bilingual Translation (Cards, Modal, Single Article)
    translateAllNews(lang);

    // 7. Dedicated Campus Directory Page Bilingual Translation
    translateDirectoryPage(lang);

    // 8. Dedicated Historical Timeline Bilingual Translation (2009-2026)
    translateTimeline(lang);
  }

  // Dedicated Campus Directory Page Bilingual Translation
  function translateDirectoryPage(lang) {
    var isEn = (lang === 'en');

    // 1. Breadcrumb
    $('.dir-breadcrumb a:first-child').html('<i class="fa-solid fa-house"></i> ' + (isEn ? 'Home' : 'Beranda'));
    $('.dir-breadcrumb a:nth-of-type(2)').text(isEn ? 'Community' : 'Komunitas');
    $('.dir-breadcrumb span:last-child').text(isEn ? 'Campus Directory' : 'Direktori Kampus');

    // 2. Title & Subtitle
    var $mainTitle = $('#dirMainTitle, .dir-page-title-wrap h1');
    if ($mainTitle.length) {
      $mainTitle.text(isEn ? 'Indonesian Higher Education CSIRT Directory' : 'Direktori Jejaring CSIRT Perguruan Tinggi Indonesia');
    }
    var $mainDesc = $('#dirMainDesc, .dir-page-title-wrap p');
    if ($mainDesc.length) {
      $mainDesc.text(isEn
        ? 'Official directory of member universities, provinces, CSIRT units, BSSN Registration Certificate (STR) status, and information security services across Indonesian higher education.'
        : 'Data profil resmi universitas anggota, asal provinsi, unit CSIRT, status registrasi Surat Tanda Registrasi (STR) BSSN, dan spektrum layanan keamanan informasi sivitas akademika se-Indonesia.'
      );
    }

    // 3. Stats Summary Badges
    var $statBadges = $('.dir-stat-badge');
    if ($statBadges.length >= 4) {
      $($statBadges[0]).find('span').html(isEn ? 'Total Members: <strong>13 Verified Campuses</strong>' : 'Total Anggota: <strong>13 Kampus Terverifikasi</strong>');
      $($statBadges[1]).find('span').html(isEn ? 'BSSN Certification: <strong>13 STR CSIRTs</strong>' : 'Sertifikasi BSSN: <strong>13 CSIRT STR</strong>');
      $($statBadges[2]).find('span').html(isEn ? 'Coverage: <strong>Java &amp; Sumatra</strong>' : 'Cakupan: <strong>Jawa &amp; Sumatera</strong>');
      $($statBadges[3]).find('span').html(isEn ? 'Operational Status: <strong>100% Active</strong>' : 'Status Operasional: <strong>100% Aktif</strong>');
    }

    // 4. Search Input Placeholder & Clear Tooltip
    $('#dirLiveSearchInput').attr('placeholder', isEn ? 'Search university, CSIRT unit, province...' : 'Cari universitas, unit CSIRT, provinsi...');
    $('#dirSearchClearBtn').attr('title', isEn ? 'Clear search' : 'Hapus pencarian');

    // 5. Filter Selects: Status & Type
    $('#dirStatusLabel').html('<i class="fa-solid fa-certificate"></i> ' + (isEn ? 'Status:' : 'Status:'));
    $('#optStatusAll').text(isEn ? 'All Statuses' : 'Semua Status');
    $('#optStatusActive').text(isEn ? 'Active (BSSN STR)' : 'Aktif (STR BSSN)');

    $('#dirTypeLabel').html('<i class="fa-solid fa-building-columns"></i> ' + (isEn ? 'Type:' : 'Tipe:'));
    $('#optTypeAll').text(isEn ? 'All Types' : 'Semua Tipe');
    $('#optTypePtn').text(isEn ? 'Public (PTN)' : 'PTN (Negeri)');
    $('#optTypePts').text(isEn ? 'Private (PTS)' : 'PTS (Swasta)');

    // 6. Region Filter Labels & Pills
    $('#dirRegionLabel, #dirMobileRegionLabel').html('<i class="fa-solid fa-map-location-dot"></i> ' + (isEn ? 'Region:' : 'Wilayah:'));
    $('.dir-pill-btn[data-region="all"] .pill-text').text(isEn ? 'All' : 'Semua');
    $('.dir-pill-btn[data-region="jawa"] .pill-text').text(isEn ? 'Java' : 'Jawa');
    $('.dir-pill-btn[data-region="sumatera"] .pill-text').text(isEn ? 'Sumatra' : 'Sumatera');

    // Mobile Region Select Options
    $('#optMobRegionAll').text(isEn ? 'All Regions (13)' : 'Semua Wilayah (13)');
    $('#optMobRegionJawa').text(isEn ? 'Java (12)' : 'Jawa (12)');
    $('#optMobRegionSumatera').text(isEn ? 'Sumatra (1)' : 'Sumatera (1)');

    // 7. Results Counter & Reset Button
    $('#dirResultUnit').text(isEn ? 'CSIRT' : 'CSIRT');
    $('#dirResetText').text(isEn ? 'Reset' : 'Reset');

    // 8. Campus Cards Point Labels & Status Badges
    $('.campus-card .campus-status-pill').each(function() {
      var $el = $(this);
      var langText = isEn ? ($el.attr('data-lang-en') || 'Active (BSSN STR)') : ($el.attr('data-lang-id') || 'Aktif (STR BSSN)');
      $el.html('<i class="fa-solid fa-circle-check"></i> ' + langText);
    });
    $('.campus-card .cp-val.cp-status-active').each(function() {
      var $el = $(this);
      var langText = isEn ? ($el.attr('data-lang-en') || 'Active') : ($el.attr('data-lang-id') || 'Aktif');
      $el.html('<i class="fa-solid fa-circle-check"></i> ' + langText);
    });

    // 8b. Universal data-lang attribute translator (campus-desc and any bilingual element)
    $('[data-lang-id][data-lang-en]').each(function() {
      var $el = $(this);
      // Skip status elements already handled above
      if ($el.hasClass('campus-status-pill') || $el.hasClass('cp-status-active')) return;
      var langText = isEn ? $el.attr('data-lang-en') : $el.attr('data-lang-id');
      if (langText) {
        if (langText.indexOf('<') !== -1) {
          $el.html(langText);
        } else {
          $el.text(langText);
        }
      }
    });


    // 9. Campus Modal Elements
    $('.campus-modal-kicker').text(isEn ? 'OFFICIAL CYBER INCIDENT RESPONSE TEAM (CSIRT) PROFILE' : 'PROFIL RESMI TIM TANGGAP INSIDEN SIBER (TTIS)');
    $('.campus-modal-specs-col h5.cm-section-title:first-child').html('<i class="fa-solid fa-id-card"></i> ' + (isEn ? 'CSIRT Identity & Legal Accreditation' : 'Identitas & Legalitas CSIRT'));
    $('.cm-spec-row:nth-child(1) .cm-spec-label').html('<i class="fa-solid fa-sitemap"></i> ' + (isEn ? 'Managing Unit:' : 'Unit Pengelola:'));
    $('.cm-spec-row:nth-child(2) .cm-spec-label').html('<i class="fa-solid fa-certificate"></i> ' + (isEn ? 'BSSN Registration:' : 'Registrasi BSSN:'));
    $('.cm-spec-row:nth-child(3) .cm-spec-label').html('<i class="fa-solid fa-calendar-check"></i> ' + (isEn ? 'Registration Date:' : 'Tanggal Registrasi:'));
    $('.cm-spec-row:nth-child(4) .cm-spec-label').html('<i class="fa-solid fa-file-shield"></i> ' + (isEn ? 'RFC 2350 Profile:' : 'Profil RFC 2350:'));
    $('.cm-spec-row:nth-child(5) .cm-spec-label').html('<i class="fa-solid fa-map"></i> ' + (isEn ? 'Operational Region:' : 'Wilayah Operasi:'));

    $('.campus-modal-specs-col h5.cm-section-title.mt-4').html('<i class="fa-solid fa-headset"></i> ' + (isEn ? 'Contact & Incident Reporting' : 'Kontak & Pelaporan Insiden'));
    $('.cm-contact-item:first-child .cm-contact-label').text(isEn ? 'Incident Response Email:' : 'Email Incident Response:');
    $('.cm-contact-item:nth-child(2) .cm-contact-label').text(isEn ? 'Official Institutional Portal:' : 'Portal Resmi Institusi:');

    $('.campus-modal-desc-col h5.cm-section-title:first-of-type').html('<i class="fa-solid fa-circle-info"></i> ' + (isEn ? 'Description & Strategic Mandate' : 'Deskripsi & Peran Strategis'));
    $('.campus-modal-desc-col h5.cm-section-title:nth-of-type(2)').html('<i class="fa-solid fa-crosshairs"></i> ' + (isEn ? 'Constituency Scope' : 'Cakupan Konstituensi'));
    $('.campus-modal-desc-col h5.cm-section-title:nth-of-type(3)').html('<i class="fa-solid fa-layer-group"></i> ' + (isEn ? 'Information Security Services' : 'Layanan Keamanan Informasi'));

    $('#cmAlertBoxText').html(isEn
      ? 'This unit actively coordinates with the National Cyber Security Operations Center (Pusopskamsinas) BSSN and the Sectoral Hub of <strong>ACAD-CSIRT Indonesia</strong>.'
      : 'Unit ini berkoordinasi aktif dengan Pusat Operasi Keamanan Siber Nasional (Pusopskamsinas) BSSN dan Hub Sektoral <strong>ACAD-CSIRT Indonesia</strong>.'
    );

    $('.cm-footer-note').html('<i class="fa-solid fa-database"></i> ' + (isEn ? 'Official Verified Higher Education CSIRT Database' : 'Database Resmi TTIS Pendidikan Tinggi Terverifikasi'));
    $('.cm-footer-btns .btn-org-secondary').text(isEn ? 'Close' : 'Tutup');
    $('.cm-footer-btns .btn-org-primary span').text(isEn ? 'Visit Official Portal' : 'Buka Portal Resmi');

    // 10. Dynamically re-render open campus modal if currently active
    if (window.activeCampusModalId && typeof window.openCampusModal === 'function') {
      var $modal = $('#acadCampusModal');
      if ($modal.hasClass('open') || $modal.is(':visible')) {
        window.openCampusModal(window.activeCampusModalId);
      }
    }
  }

  // ── Dedicated Historical Timeline Bilingual Translation (2009-2026) ────────
  var timelineNodes = [
    {
      badge: { id: 'Beginning', en: 'Beginning' },
      title: { id: 'Awal Komunitas Academic CSIRT', en: 'Inception of Academic CSIRT Community' },
      desc: {
        id: 'Dokumentasi historis ACAD-CSIRT mengidentifikasi tahun 2009 sebagai titik mula lahirnya inisiatif komunitas Academic CSIRT di lingkungan pendidikan tinggi Indonesia.',
        en: 'ACAD-CSIRT historical documentation identifies 2009 as the inception point of the Academic CSIRT community initiative across Indonesian higher education.'
      },
      actorLabel: { id: 'Key Actors:', en: 'Key Actors:' },
      actor: { id: 'Perintis Komunitas Akademik', en: 'Academic Community Pioneers' }
    },
    {
      badge: { id: 'Foundation-building', en: 'Foundation-building' },
      title: { id: 'Pengembangan Fondasi & Kapabilitas', en: 'Foundation & Capability Development' },
      desc: {
        id: 'Komunitas yang tumbuh mulai memperkuat riset, kesadaran keamanan siber (security awareness), serta kapabilitas teknis penanganan insiden, termasuk aktivitas rintisan yang terhubung dengan SGU.',
        en: 'The growing community began strengthening research, security awareness, and technical incident response capabilities, including pioneer initiatives connected with SGU.'
      },
      actorLabel: { id: 'Key Actors:', en: 'Key Actors:' },
      actor: { id: 'Komunitas Siber Akademik, Peneliti SGU', en: 'Academic Cyber Community, SGU Researchers' }
    },
    {
      badge: { id: 'Formal Establishment', en: 'Formal Establishment' },
      title: { id: 'Pendirian Resmi di Swiss German University', en: 'Formal Establishment at Swiss German University' },
      desc: {
        id: 'Komunitas keamanan siber akademik di Swiss German University (SGU) secara formal mendirikan ACAD-CSIRT sebagai tonggak sejarah utama entitas tanggap insiden akademik di Indonesia.',
        en: 'The academic cybersecurity community at Swiss German University (SGU) formally established ACAD-CSIRT as the primary historical milestone for Indonesian academic incident response.'
      },
      actorLabel: { id: 'Key Actors:', en: 'Key Actors:' },
      actor: { id: 'Swiss German University (SGU), Pendiri ACAD-CSIRT', en: 'Swiss German University (SGU), ACAD-CSIRT Founders' }
    },
    {
      badge: { id: 'Expansion', en: 'Expansion' },
      title: { id: 'Ekspansi Edukasi & Pelatihan Antar-Kampus', en: 'Inter-Campus Education & Training Expansion' },
      desc: {
        id: 'Organisasi beralih dari komunitas pendiri menuju program edukasi keamanan siber universitas yang lebih luas, pelatihan teknis (hands-on training), dan lokakarya penanganan insiden lintas perguruan tinggi.',
        en: 'The organization broadened toward comprehensive university cybersecurity education, hands-on technical training, and cross-campus incident handling workshops.'
      },
      actorLabel: { id: 'Key Actors:', en: 'Key Actors:' },
      actor: { id: 'ACAD-CSIRT, Sivitas Akademika, Jaringan Kampus Mitra', en: 'ACAD-CSIRT, Academic Community, Partner Universities' }
    },
    {
      badge: { id: 'Professionalization', en: 'Professionalization' },
      title: { id: 'Profesionalisasi, IR & ISO 27001', en: 'Professionalization, Incident Response & ISO 27001' },
      desc: {
        id: 'Metodologi tanggap insiden (incident response), asesmen keamanan (security assessment), adopsi standar tata kelola ISO 27001, serta sertifikasi kompetensi keamanan siber profesional kian matang.',
        en: 'Incident response methodologies, security assessments, ISO 27001 governance adoption, and professional cybersecurity certifications matured significantly.'
      },
      actorLabel: { id: 'Key Actors:', en: 'Key Actors:' },
      actor: { id: 'Tim Peneliti ACAD-CSIRT, Asesor Keamanan, Praktisi', en: 'ACAD-CSIRT Researchers, Security Assessors, Practitioners' }
    },
    {
      badge: { id: 'Research & Coordination', en: 'Research & Coordination' },
      title: { id: 'Honeynet, Threat Intel & Riset Nasional', en: 'Honeynet, Threat Intelligence & National Research' },
      desc: {
        id: 'Riset honeynet, pertukaran intelijen ancaman (threat intelligence), asesmen kerentanan sistem akademik kampus, dan riset ketahanan siber pendidikan tinggi menjadi agenda strategis utama.',
        en: 'Honeynet research, threat intelligence exchange, campus academic vulnerability assessments, and higher-education cyber resilience studies became primary strategic agendas.'
      },
      actorLabel: { id: 'Key Actors:', en: 'Key Actors:' },
      actor: { id: 'Indonesian Honeynet Project, Tim Analis ACAD-CSIRT', en: 'Indonesian Honeynet Project, ACAD-CSIRT Analysis Team' }
    },
    {
      badge: { id: 'Institutionalization', en: 'Institutionalization' },
      title: { id: 'Institusionalisasi & Rekonsiliasi Munas II', en: 'Institutionalization & Munas II Reconciliation' },
      desc: {
        id: 'Komunitas CSIRT akademik mematangkan tata kelola organisasi nasional, dikukuhkan melalui Munas II di Bandung yang menetapkan Prof. Richardus Eko Indrajit bersama puluhan pimpinan universitas.',
        en: 'The academic CSIRT community matured national governance, ratified at Munas II in Bandung appointing Prof. Richardus Eko Indrajit alongside dozens of university leaders.'
      },
      actorLabel: { id: 'Key Actors:', en: 'Key Actors:' },
      actor: { id: 'Prof. Richardus Eko Indrajit, UK Maranatha, BSSN, APNIC', en: 'Prof. Richardus Eko Indrajit, UK Maranatha, BSSN, APNIC' }
    },
    {
      badge: { id: 'Operational Transformation', en: 'Operational Transformation' },
      title: { id: 'Transformasi Operasional & SGU SOC', en: 'Operational Transformation & SGU SOC' },
      desc: {
        id: 'SGU SOC menjadi manifestasi fisik dan operasional utama ekosistem ACAD-CSIRT, berfungsi sebagai laboratorium pembelajaran sekaligus pusat koordinasi tanggap insiden nasional bagi aduan ke ACAD-CSIRT.',
        en: 'SGU SOC serves as the primary operational and physical center of ACAD-CSIRT, acting as a learning laboratory and national academic incident response coordination hub.'
      },
      actorLabel: { id: 'Key Actors:', en: 'Key Actors:' },
      actor: { id: 'Swiss German University (SGU), ACAD-CSIRT SOC Center', en: 'Swiss German University (SGU), ACAD-CSIRT SOC Center' }
    },
    {
      badge: { id: 'SOC–CSIRT Integration', en: 'SOC–CSIRT Integration' },
      title: { id: 'Integrasi SOC Monitoring + CSIRT IR + Riset', en: 'Integrated SOC Monitoring + CSIRT IR + Research' },
      desc: {
        id: 'Fokus berkembang melampaui keberadaan CSIRT semata menuju integrasi holistik: monitoring SOC + penanganan insiden CSIRT + koordinasi pemerintah (BSSN) + riset akademis terintegrasi.',
        en: 'Focus evolved beyond standalone CSIRTs toward holistic integration: SOC monitoring + CSIRT incident response + BSSN coordination + integrated academic research.'
      },
      actorLabel: { id: 'Key Actors:', en: 'Key Actors:' },
      actor: { id: 'BSSN, ACAD-CSIRT, Tim SOC & Peneliti Kampus', en: 'BSSN, ACAD-CSIRT, SOC Teams & Campus Researchers' }
    },
    {
      badge: { id: 'National Scaling', en: 'National Scaling' },
      title: { id: 'Akselerasi Registrasi STR BSSN Skala Nasional', en: 'National BSSN Registration Acceleration' },
      desc: {
        id: 'ACAD-CSIRT dan BSSN secara eksplisit dan terstruktur menggerakkan pembentukan, standarisasi dokumen RFC 2350, dan registrasi resmi STR CSIRT perguruan tinggi dalam skala nasional.',
        en: 'ACAD-CSIRT and BSSN structured the formation, RFC 2350 profiling, and official BSSN certificate registration of university CSIRTs nationwide.'
      },
      actorLabel: { id: 'Key Actors:', en: 'Key Actors:' },
      actor: { id: 'BSSN (Direktorat Keamanan Siber), ACAD-CSIRT, PTN & PTS', en: 'BSSN (Cybersecurity Directorate), ACAD-CSIRT, Universities' }
    },
    {
      badge: { id: 'Ecosystem Maturity', en: 'Ecosystem Maturity' },
      title: { id: 'Ekosistem Ketahanan Siber Akademik Terpadu', en: 'Integrated Academic Cyber Resilience Ecosystem' },
      desc: {
        id: 'ACAD-CSIRT matang sebagai ekosistem ketahanan siber terpadu: University CSIRTs → SOCs → Incident Response → Threat Intel → Honeynet Research → Cyber Education → Professional Training → Gov Coordination → Industry Collaboration.',
        en: 'ACAD-CSIRT matured as an integrated resilience ecosystem: University CSIRTs → SOCs → Incident Response → Threat Intel → Honeynet Research → Cyber Education → Professional Training → Gov Coordination → Industry Collaboration.'
      },
      actorLabel: { id: 'Key Actors:', en: 'Key Actors:' },
      actor: { id: 'Konsorsium Nasional ACAD-CSIRT, BSSN, Ekosistem Kampus', en: 'ACAD-CSIRT National Consortium, BSSN, Campus Ecosystem' }
    }
  ];

  function translateTimeline(lang) {
    var isEn = (lang === 'en');
    
    // Timeline Hint & Discover Hint
    $('.mini-tl-hint').html('<i class="fa-solid fa-arrows-left-right"></i> ' + 
      (isEn ? 'Scroll horizontally to explore timeline (2009–2026)' : 'Geser horizontal untuk menjelajah linimasa (2009–2026)'));
    
    $('.discover-hint').html('<i class="fa-solid fa-clock-rotate-left"></i> ' + 
      (isEn ? 'Explore historical track records (2009–2026) & CSIRT governance' : 'Pelajari rekam jejak, kronologi sejarah (2009–2026), & regulasi CSIRT'));

    $('#btnMiniTlPrev').attr('aria-label', isEn ? 'Scroll left' : 'Geser ke kiri');
    $('#btnMiniTlNext').attr('aria-label', isEn ? 'Scroll right' : 'Geser ke kanan');

    // Translate all 11 cards
    $('.mini-tl-card-item').each(function(idx) {
      if (idx < timelineNodes.length) {
        var node = timelineNodes[idx];
        var $card = $(this);
        $card.find('.acad-citation-badge').text(isEn ? node.badge.en : node.badge.id);
        $card.find('.mini-tl-item-title').text(isEn ? node.title.en : node.title.id);
        $card.find('.mini-tl-item-desc').text(isEn ? node.desc.en : node.desc.id);
        $card.find('.mini-tl-action-text').text(isEn ? 'Milestone Details' : 'Detail Linimasa');
        
        var dateText = $card.find('.acad-date-tag').text().replace(/\s+/g, ' ').trim();
        $card.attr('aria-label', isEn ? ('Explore details for era ' + dateText) : ('Buka rincian linimasa ' + dateText));
        
        var $meta = $card.find('.mini-tl-item-meta');
        if ($meta.length) {
          var $icon = $meta.find('i');
          var iconClass = $icon.length ? $icon.attr('class') : 'fa-solid fa-users';
          var actorLabel = isEn ? node.actorLabel.en : node.actorLabel.id;
          var actorText = isEn ? node.actor.en : node.actor.id;
          $meta.html('<i class="' + iconClass + '"></i> ' + actorLabel + ' <span>' + actorText + '</span>');
        }
      }
    });

    // Re-render open timeline modal in selected language
    if (typeof window.__renderTimelineModal === 'function' && typeof window.__currentTimelineIndex === 'number') {
      var tlModal = document.getElementById('acadTimelineModal');
      if (tlModal && (tlModal.classList.contains('open') || tlModal.style.display === 'flex')) {
        window.__renderTimelineModal(window.__currentTimelineIndex, lang);
      }
    }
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
