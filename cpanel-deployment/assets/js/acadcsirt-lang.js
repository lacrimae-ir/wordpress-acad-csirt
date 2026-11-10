/**
 * ACAD-CSIRT Comprehensive Language Switcher (Indonesian <-> English)
 * 100% Full-Page Content Translation Engine
 * Covers Navbar, Hero, About Us, Timeline, Network Directory, 3 Pillars,
 * 4-Tier Academy, Research Areas, Incident Workflow, Activities, Blog Feeds,
 * Fullscreen Reader, Sidebar, Join Modal, and Footer.
 */

(function($) {
  'use strict';

  // Universal asset URL resolver for local & production environments
  window.resolveAssetUrl = function(url) {
    if (!url) return "";
    var isSubdir = window.location.pathname.toLowerCase().startsWith("/inotek");
    var basePath = isSubdir ? "/inotek" : "";

    // 1. Map dead remote domain URLs to local assets
    if (url.indexOf("acad-csirt.org/wp-content/uploads/") !== -1) {
      if (url.indexOf("11.jpg") !== -1) {
        return basePath + "/wp-content/uploads/acadcsirt/news-audiensi-bssn.jpg";
      }
      if (url.indexOf("12.jpg") !== -1) {
        return basePath + "/wp-content/uploads/acadcsirt/news-munas-poster.jpg";
      }
      if (url.indexOf("15-1") !== -1) {
        return basePath + "/wp-content/uploads/acadcsirt/cached/15-1-1024x657.jpg";
      }
      if (url.indexOf("IMG_1027") !== -1) {
        return basePath + "/wp-content/uploads/acadcsirt/cached/IMG_1027.jpg";
      }
      if (url.indexOf("IMG_7493") !== -1) {
        return basePath + "/wp-content/uploads/acadcsirt/cached/IMG_7493-scaled.jpg";
      }
      if (url.indexOf("IMG_0994") !== -1) {
        return basePath + "/wp-content/uploads/acadcsirt/news-munas-maranatha.jpg";
      }
      if (url.indexOf("WhatsApp-Image-2024-06-19-at-00.22.32") !== -1) {
        return basePath + "/wp-content/uploads/acadcsirt/cached/WhatsApp-Image-2024-06-19-at-00.22.32-1.jpeg";
      }
      if (url.indexOf("WhatsApp-Image-2024-06-20-at-21.57.22-1") !== -1) {
        return basePath + "/wp-content/uploads/acadcsirt/news-kampus-bahaya-siber.jpg";
      }
      if (url.indexOf("WhatsApp-Image-2024-06-20-at-21.57.22-2") !== -1) {
        return basePath + "/wp-content/uploads/acadcsirt/cached/WhatsApp-Image-2024-06-20-at-21.57.22-2-1.jpeg";
      }
      if (url.indexOf("WhatsApp-Image-2024-06-20-at-21.57.23-1") !== -1) {
        return basePath + "/wp-content/uploads/acadcsirt/cached/WhatsApp-Image-2024-06-20-at-21.57.23-1-1.jpeg";
      }
      var filename = url.split("/").pop();
      return basePath + "/wp-content/uploads/acadcsirt/cached/" + filename;
    }

    if (url.startsWith("/wp-content")) {
      return basePath + url;
    }

    if (url.startsWith("http://") || url.startsWith("https://") || url.startsWith("//")) {
      return url;
    }

    if (url.startsWith("/")) {
      return basePath + url;
    }
    return url;
  };

  // Resilient Asset Fallback: When an image pointing to uploads/acadcsirt fails to load (404),
  // automatically redirect it to the bundled child theme asset directory
  window.addEventListener('error', function(e) {
    if (e.target && e.target.tagName === 'IMG') {
      var img = e.target;
      var src = img.src || '';
      if (src.indexOf('/wp-content/uploads/acadcsirt/') !== -1 && !img.dataset.themeTried) {
        img.dataset.themeTried = '1';
        var filename = src.split('/').pop().split('?')[0];
        var isSubdir = window.location.pathname.toLowerCase().startsWith('/inotek');
        var themeBase = (isSubdir ? '/inotek' : '') + '/wp-content/themes/inotek-child/assets/images/acadcsirt/';
        img.src = themeBase + filename;
      }
    }
  }, true);

  // Comprehensive Bilingual Translation Dictionary
  var i18n = {
    // Exact text nodes / phrase translations (Indonesian <-> English)
    phrases: [
      // Navbar & Drawer
      { id: "Beranda", en: "Home" },
      { id: "Layanan", en: "Services" },
      { id: "Services", en: "Layanan" },
      { id: "Berita", en: "News" },
      { id: "Publikasi", en: "Publications" },
      { id: "Pengetahuan", en: "Knowledge" },
      { id: "Knowledge", en: "Pengetahuan" },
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
      { id: "Selengkapnya", en: "Show more" },
      { id: "Sembunyikan", en: "Show less" },
      { id: "Show more", en: "Selengkapnya" },
      { id: "Show less", en: "Sembunyikan" },
      {
        id: "ACAD CSIRT (Academy Computer Security Incident Response Team) adalah komunitas keamanan siber independen, nirlaba, dan non-pemerintah bagi institusi perguruan tinggi di Indonesia. Kami memperkuat ketahanan siber melalui tanggap insiden, pertukaran pengetahuan, riset, pendidikan, pelatihan, dan peningkatan kapasitas. ACAD CSIRT menghubungkan akademisi, pemerintah, industri, dan komunitas keamanan siber guna mendorong kolaborasi serta kapabilitas keamanan siber praktis, sekaligus menjalin kemitraan dengan komunitas CSIRT regional dan global demi memajukan ekosistem digital yang lebih aman, tangguh, dan tepercaya.",
        en: "ACAD CSIRT (Academy Computer Security Incident Response Team) is an independent, non-profit, non-governmental cybersecurity community for higher education institutions in Indonesia. We strengthen cyber resilience through incident response, knowledge sharing, research, education, training, and capacity building. ACAD CSIRT connects academia, government, industry, and cybersecurity communities to foster collaboration and practical cybersecurity capabilities, while engaging with regional and global CSIRT communities to advance a more secure, resilient, and trusted digital ecosystem."
      },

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
      { id: "Metodologi DFIR & Kepatuhan Hukum", en: "DFIR Methodology & Legal Compliance" },
      { id: "Intelijen Ancaman MISP", en: "MISP Threat Intelligence" },

      // Leadership & Governance Page
      { id: "Buka Sambutan & Dokumen Acuan", en: "View Leadership Statement & Reference Documents" },
      { id: "Kepemimpinan & Dokumen Acuan Pertahanan Siber", en: "Leadership & Reference Documents for Cyber Defense" },
      { id: "Kepemimpinan & Dokumen Acuan", en: "Leadership & Reference Documents" },
      { id: "Kepemimpinan", en: "Leadership" },
      { id: "Amanat Munas II • Tata Kelola Nasional", en: "Munas II Mandate • National Governance" },
      { id: "Arah kebijakan strategis kepemimpinan ACAD-CSIRT Indonesia hasil konsolidasi Musyawarah Nasional II di UK Maranatha Bandung bersama pimpinan perguruan tinggi se-nusantara, didukung pedoman teknis dan kepatuhan standar BSSN.", en: "Strategic policy directions of ACAD-CSIRT Indonesia leadership consolidated from the 2nd National Summit at UK Maranatha Bandung alongside university leaders nationwide, supported by technical guidelines and BSSN regulatory compliance." },
      { id: "Prinsip Tata Kelola & Transformasi Operasional ACAD-CSIRT", en: "Governance Principles & Operational Transformation of ACAD-CSIRT" },
      { id: "Merujuk pada ketetapan Munas II di Universitas Kristen Maranatha Bandung dan amanat regulasi siber nasional Republik Indonesia.", en: "Referencing the resolutions of National Summit II at Universitas Kristen Maranatha Bandung and Republic of Indonesia national cybersecurity mandates." },
      { id: "Solidaritas Antar-Perguruan Tinggi", en: "Inter-University Cyber Solidarity" },
      { id: "Kampus dengan kematangan siber membimbing dan mendampingi universitas yang baru merintis pembentukan CSIRT, menciptakan ekosistem gotong royong tanpa hambatan birokrasi.", en: "Universities with established cyber maturity mentor emerging institutions building CSIRTs, fostering a nationwide mutual aid ecosystem without bureaucratic barriers." },
      { id: "Kepatuhan Regulasi & Standarisasi BSSN", en: "Regulatory Compliance & BSSN Standardization" },
      { id: "Akselerasi kepemilikan Surat Tanda Registrasi (STR) BSSN sesuai Peraturan BSSN No. 10/2020 serta kepatuhan UU No. 27/2022 tentang Pelindungan Data Pribadi (UU PDP).", en: "Accelerating BSSN Registration Certificate (STR) acquisition under BSSN Regulation 10/2020 and compliance with Law No. 27/2022 on Personal Data Protection (PDP Law)." },
      { id: "Perlindungan Kedaulatan Riset Kampus", en: "Safeguarding Campus Research Sovereignty" },
      { id: "Menjaga integritas server repositori ilmiah, paten akademik, dan basis data sivitas dari bahaya ransomware, kebocoran data, dan serangan siber terdistribusi.", en: "Safeguarding scientific repositories, academic patents, and student-faculty databases against ransomware, data breaches, and distributed cyber attacks." },
      { id: "Kembali ke Linimasa Sejarah", en: "Back to History Timeline" },
      { id: "Halaman Utama", en: "Home Page" },
      { id: "Lapor Insiden Kampus", en: "Report Campus Incident" },

      // Upcoming Event Announcement
      { id: "Acara Mendatang", en: "Upcoming Event" },
      { id: "Partisipasi ACAD-CSIRT dalam Munas APTIKOM 2026", en: "ACAD-CSIRT Participating in Munas APTIKOM 2026" },
      { id: "Participating in Munas APTIKOM 2026", en: "Participating in Munas APTIKOM 2026" },
      { id: "8–9 Oktober 2026", en: "October 8–9, 2026" },
      { id: "Lihat Detail", en: "View Details" },
      { id: "OKT", en: "OCT" },

      // Timeline & Milestones 2021-2022 & 2023
      { id: "The academic CSIRT community develops a stronger organizational and national coordination structure.", en: "The academic CSIRT community develops a stronger organizational and national coordination structure." },
      { id: "Komunitas CSIRT akademik mematangkan struktur organisasi dan koordinasi nasional yang lebih kuat.", en: "The academic CSIRT community develops a stronger organizational and national coordination structure." },
      { id: "The SGU SOC became the national incident-response coordination center for incidents reported to ACAD-CSIRT and provided SOC as A Service to universities and members of ACAD CSIRT. The SOC also serves as a learning environment for ACAD CSIRT students to learn how to handle incidents in the real world context.", en: "The SGU SOC became the national incident-response coordination center for incidents reported to ACAD-CSIRT and provided SOC as A Service to universities and members of ACAD CSIRT. The SOC also serves as a learning environment for ACAD CSIRT students to learn how to handle incidents in the real world context." },
      { id: "SGU SOC menjadi pusat koordinasi tanggap insiden nasional untuk insiden yang dilaporkan ke ACAD-CSIRT dan menyediakan layanan SOC as a Service bagi universitas serta anggota ACAD-CSIRT. SOC ini juga berfungsi sebagai lingkungan pembelajaran bagi mahasiswa ACAD-CSIRT untuk belajar menangani insiden dalam konteks dunia nyata.", en: "The SGU SOC became the national incident-response coordination center for incidents reported to ACAD-CSIRT and provided SOC as A Service to universities and members of ACAD CSIRT. The SOC also serves as a learning environment for ACAD CSIRT students to learn how to handle incidents in the real world context." },
      { id: "Institusionalisasi & Struktur Tata Kelola Nasional", en: "Institutionalization & National Coordination Structure" },
      { id: "Transformasi Operasional & Pusat SGU SOC Nasional", en: "Operational Transformation & National SGU SOC Nerve Center" },
      { id: "Institusionalisasi", en: "Institutionalization" },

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
      {
        id: "ACAD CSIRT (Academy Computer Security Incident Response Team) adalah organisasi keamanan siber independen, nirlaba, dan non-pemerintah sekaligus komunitas nasional bagi institusi perguruan tinggi di Indonesia. ACAD CSIRT menyatukan CSIRT perguruan tinggi, praktisi keamanan siber, peneliti, pendidik, dan para pemangku kepentingan untuk memperkuat keamanan serta ketahanan ekosistem digital pendidikan tinggi Indonesia.",
        en: "ACAD CSIRT (Academy Computer Security Incident Response Team) is an independent, non-profit, non-governmental cybersecurity organization and national community for higher education institutions in Indonesia. It brings together university CSIRTs, cybersecurity practitioners, researchers, educators, and stakeholders to strengthen the security and resilience of Indonesia’s higher-education digital ecosystem."
      },
      {
        id: "ACAD CSIRT memajukan kesiapan keamanan siber melalui koordinasi penanganan insiden, pertukaran pengetahuan, riset keamanan, pendidikan, pelatihan, pengembangan kompetensi, serta inisiatif kolaboratif. Konsorsium ini membina kerja sama antara kalangan akademisi, pemerintah, industri, dan komunitas keamanan siber yang lebih luas guna mengembangkan kapabilitas praktis dalam mencegah, mendeteksi, merespons, dan memulihkan diri dari ancaman siber yang terus berkembang.",
        en: "ACAD CSIRT advances cybersecurity readiness through incident response coordination, knowledge sharing, security research, education, training, competency development, and collaborative initiatives. It fosters cooperation among academia, government, industry, and the wider cybersecurity community to develop practical capabilities for preventing, detecting, responding to, and recovering from evolving cyber threats."
      },
      {
        id: "Melalui kolaborasi regional dan global, ACAD CSIRT mendedikasikan kepakaran Indonesia bagi komunitas keamanan siber yang lebih luas serta bekerja menuju terciptanya ekosistem keamanan siber pendidikan tinggi yang saling terhubung, andal, inovatif, dan tangguh.",
        en: "Through regional and global collaboration, ACAD CSIRT contributes Indonesian expertise to the broader cybersecurity community and works toward a connected, capable, innovative, and resilient higher-education cybersecurity ecosystem."
      },
      { id: "Gotong Royong Nasional", en: "National Mutual Collaboration" },
      { id: "Mitigasi kolektif serangan siber dan perlindungan repositori karya ilmiah kampus.", en: "Collective mitigation of cyber threats and protection of university scholarly repositories." },
      { id: "Standarisasi Resmi BSSN", en: "Official BSSN Standardization" },
      { id: "Pendampingan standar TTIS, kepatuhan UU PDP No. 27/2022, serta kerangka regulasi UU ITE.", en: "Guidance on TTIS standards, PDP Law No. 27/2022 compliance, and ITE Law frameworks." },
      { id: "Kampus Terhubung & Terbina", en: "Connected & Guided Campuses" },
      { id: "Jejaring PTN & PTS aktif di seluruh provinsi Indonesia", en: "Active network of state & private universities across Indonesian provinces" },
      { id: "Dibangun Melalui Inisiatif Komunitas Panjang", en: "Established Through a Longstanding Community Effort" },
      { id: "Berawal dari inisiatif komunitas pada 2009 dan didirikan secara formal di Swiss German University (SGU) pada tahun 2011.", en: "Originating from community initiatives in 2009 and formally established at Swiss German University (SGU) in 2011." },
      { id: "Selaras dengan Regulasi Keamanan Siber Nasional", en: "Aligned with National Cybersecurity Regulations" },
      { id: "Selaras dengan Peraturan BSSN No. 10/2020, mandat UU PDP No. 27/2022, serta kerangka regulasi UU ITE (2008–2024).", en: "Aligned with BSSN Regulation No. 10/2020, PDP Law No. 27/2022 mandate, and ITE Law frameworks (2008–2024)." },
      { id: "Kepemimpinan Keamanan Siber Berpengalaman", en: "Experienced Cybersecurity Leadership" },
      { id: "Dipimpin oleh Prof. Richardus Eko Indrajit, bersama para pakar dan praktisi keamanan siber dari berbagai penjuru Indonesia.", en: "Led by Prof. Richardus Eko Indrajit, together with cybersecurity experts and practitioners from across Indonesia." },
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
      { id: "55 Perguruan Tinggi", en: "55 Universities" },
      { id: "Sertifikasi BSSN:", en: "BSSN Certification:" },
      { id: "44 CSIRT STR", en: "44 STR CSIRTs" },
      { id: "Cakupan:", en: "Coverage:" },
      { id: "5 Wilayah Nasional", en: "5 National Regions" },
      { id: "Status:", en: "Status:" },
      { id: "44 STR • 11 Proses TTIS", en: "44 STR • 11 In Formation" },
      { id: "Semua Status", en: "All Statuses" },
      { id: "Aktif (STR BSSN)", en: "Active (BSSN STR)" },
      { id: "Proses TTIS (Belum STR)", en: "TTIS In-Progress (Pending STR)" },
      { id: "Semua Tipe", en: "All Types" },
      { id: "PTN (Negeri)", en: "Public (PTN)" },
      { id: "PTS (Swasta)", en: "Private (PTS)" },
      { id: "PTKIN (Keagamaan)", en: "State Islamic (PTKIN)" },
      { id: "Wilayah:", en: "Region:" },
      { id: "Semua Wilayah (55)", en: "All Regions (55)" },
      { id: "Jawa & DIY (40)", en: "Java & DIY (40)" },
      { id: "Sumatera (10)", en: "Sumatra (10)" },
      { id: "Kalimantan (2)", en: "Kalimantan (2)" },
      { id: "Sulawesi (2)", en: "Sulawesi (2)" },
      { id: "Bali & Nusa Tenggara (1)", en: "Bali & Nusa Tenggara (1)" },
      { id: "Telah Melayani Operasional SOC di 6 Kampus", en: "Served SOC Operations for 6 Universities" },
      { id: "Telah Melayani Operasional SOC di 6 Perguruan Tinggi", en: "Served SOC Operations for 6 Universities" },
      { id: "Identitas & Legalitas CSIRT", en: "CSIRT Identity & Legal Accreditation" },
      { id: "Unit Pengelola:", en: "Managing Unit:" },
      { id: "Registrasi BSSN:", en: "BSSN Registration:" },
      { id: "Tanggal Registrasi:", en: "Registration Date:" },
      { id: "Profil Layanan CSIRT:", en: "CSIRT Service Profile:" },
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

      // Section 3: Core Ecosystem Pillars (What We Do / Services)
      { id: "CORE ECOSYSTEM PILLARS", en: "CORE ECOSYSTEM PILLARS" },
      { id: "Layanan ACAD-CSIRT", en: "ACAD CSIRT Services" },
      { id: "Apa yang Dilakukan ACAD-CSIRT?", en: "ACAD CSIRT Services" },
      { id: "Konsorsium keamanan siber akademis yang memajukan pertahanan aktif, mengembangkan talenta keamanan siber, dan mendorong riset serta inovasi kolaboratif.", en: "An academic cybersecurity consortium advancing active defense, developing cybersecurity talent, and driving collaborative research and innovation." },
      { id: "Bukan sekadar entitas komersial, melainkan konsorsium akademis yang bertumpu pada pertahanan aktif, peningkatan kapabilitas SDM, dan riset inovasi kolaboratif.", en: "An academic cybersecurity consortium advancing active defense, developing cybersecurity talent, and driving collaborative research and innovation." },
      { id: "Koordinasi tanggap darurat dan asistensi teknis langsung saat universitas mengalami insiden siber aktif, ransomware, maupun web defacement.", en: "Emergency response coordination and direct technical assistance when universities experience active cyber incidents, ransomware, or web defacement." },
      { id: "ACAD-CSIRT Academy menyediakan silabus pelatihan bertingkat 4 jenjang untuk mencetak analis tanggap insiden dan pengelola TTIS kampus.", en: "ACAD-CSIRT Academy provides a 4-tier structured training syllabus to develop incident response analysts and campus TTIS administrators." },
      { id: "Mendorong kemandirian teknologi pertahanan siber melalui sensor honeynet terdistribusi di kampus-kampus dan riset intelijen ancaman.", en: "Fostering technological self-reliance in cyber defense through distributed campus honeynet sensors and threat intelligence research." },
      { id: "Triage Insiden < 15 Menit", en: "Incident Triage < 15 Minutes" },
      { id: "Panduan Pemutusan C2 & Isolasi Subnet", en: "C2 Severance & Subnet Isolation Guidance" },
      { id: "Preservasi Bukti Digital & Forensik", en: "Digital Evidence & Forensic Preservation" },
      { id: "Koordinasi Pelaporan Sektoral BSSN", en: "BSSN Sectoral Reporting Coordination" },
      { id: "4-Tier Structured Learning Paths", en: "4-Tier Structured Learning Paths" },
      { id: "Simulasi Tabletop Drill Sektoral", en: "Sectoral Tabletop Drill Simulations" },
      { id: "Pendampingan STR BSSN & Kepatuhan UU PDP/ITE", en: "BSSN STR & PDP/ITE Law Compliance" },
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

      // Section 5: Research Areas (6 Areas from Infographic)
      { id: "Memajukan Keamanan Siber Melalui Riset, Inovasi, dan Kolaborasi", en: "Advancing Cybersecurity Through Research, Innovation, and Collaboration" },
      { id: "Area Riset ACAD-CSIRT", en: "Advancing Cybersecurity Through Research, Innovation, and Collaboration" },
      { id: "ACAD-CSIRT berfokus pada enam area riset strategis guna menjawab tantangan keamanan siber mutakhir di seluruh komunitas akademik. Kami mengubah tantangan nyata menjadi solusi praktis, perangkat inovatif, dan wawasan terarah yang memperkuat pertahanan serta ketahanan siber.", en: "ACAD-CSIRT focuses on six strategic research areas that address emerging cybersecurity challenges across the academic community. We turn real-world challenges into practical solutions, innovative tools, and actionable knowledge that strengthen cybersecurity and resilience." },
      { id: "Membangun kampus yang lebih aman melalui riset, inovasi, dan kolaborasi. ACAD-CSIRT berfokus pada enam area riset utama untuk memajukan keamanan siber komunitas akademik, mengubah tantangan nyata menjadi solusi praktis, perangkat, dan pengetahuan.", en: "ACAD-CSIRT focuses on six strategic research areas that address emerging cybersecurity challenges across the academic community. We turn real-world challenges into practical solutions, innovative tools, and actionable knowledge that strengthen cybersecurity and resilience." },
      { id: "Mengubah telemetri kampus dan intelijen global menjadi wawasan terarah untuk mendeteksi, memburu, dan mencegah ancaman siber.", en: "Turn campus telemetry and global intelligence into actionable insights to detect, hunt and prevent threats." },
      { id: "Intelijen ancaman kampus & pertukaran CTI", en: "Campus threat intelligence & CTI sharing" },
      { id: "Deteksi akurasi tinggi berbasis ML & analitik telemetri", en: "High-accuracy ML-based detection & telemetry analytics" },
      { id: "Perburuan ancaman proaktif & pemetaan MITRE ATT&CK", en: "Proactive threat hunting & MITRE ATT&CK mapping" },
      { id: "Intelijen Terarah • CTI", en: "Actionable Intelligence • CTI" },

      { id: "Mengurangi waktu dan upaya yang dibutuhkan untuk menginvestigasi serta merespons insiden siber di lingkungan kampus.", en: "Reduce the time and effort required to investigate and respond to campus cyber incidents." },
      { id: "Triage penanganan insiden cepat berbantuan AI", en: "AI-assisted incident triage & rapid response" },
      { id: "Pengumpulan barang bukti & rekonstruksi linimasa serangan", en: "Evidence collection & attack timeline reconstruction" },
      { id: "Analisis malware mendalam & forensik jaringan serta endpoint", en: "Deep malware analysis, network & endpoint forensics" },
      { id: "Investigasi & Pemulihan • DFIR", en: "Investigate & Recover • DFIR" },

      { id: "Memprioritaskan dan memitigasi risiko nyata berdasarkan ancaman, nilai aset akademik, serta potensi eksploitasi.", en: "Prioritize and mitigate real risks based on threat, asset value and exploitability." },
      { id: "Analisis kerentanan & intelijen ancaman eksploitasi", en: "Vulnerability intelligence & exploit potential analysis" },
      { id: "Prioritasi remediasi berbasis risiko & prediksi eksploit", en: "Risk-based remediation prioritization & exploit prediction" },
      { id: "Manajemen attack surface kampus & pemetaan CVE/CWE", en: "Campus attack surface management & CVE/CWE mapping" },
      { id: "Reduksi Risiko • Ketahanan", en: "Reduce Risk • Resilience" },

      { id: "Memanfaatkan teknologi deception untuk mengamati penyerang, mengekstraksi intelijen ancaman, dan memperkuat pertahanan.", en: "Use deception technologies to observe attackers, extract intelligence and strengthen defense." },
      { id: "Penyebaran sensor honeypot & arsitektur honeynet terdistribusi", en: "Honeypot sensor deployment & distributed honeynets" },
      { id: "Pemodelan perilaku penyerang & ekstraksi taktik (TTP)", en: "Attacker behavior modeling & TTP extraction" },
      { id: "Deception adaptif, umpan IoT/IPv6 & pengukuran efektivitas", en: "Adaptive deception, IoT/IPv6 decoys & effectiveness metrics" },
      { id: "Observasi & Deception • Lab Aktif", en: "Deceive & Learn • Active Lab" },

      { id: "Mengotomasi konversi data keamanan menjadi keputusan analis menggunakan kecerdasan buatan dan orkestrasi.", en: "Automate the conversion of security data into analyst decisions using AI and orchestration." },
      { id: "Penyaringan alert berbasis ML & korelasi multi-sumber data", en: "ML-based alert filtering & multi-source data correlation" },
      { id: "Orkestrasi alur kerja SOAR & playbook otomatisasi triage", en: "SOAR workflow orchestration & automated triage playbooks" },
      { id: "SOC berbantuan AI, model LLM keamanan & Explainable AI", en: "AI-assisted SOC, security LLM models & Explainable AI" },
      { id: "Otomasi & Korelasi • SOC AI", en: "Automate & Correlate • SOC AI" },

      { id: "Mengembangkan kapasitas individu, membangun budaya sadar keamanan, dan mencetak tenaga kerja keamanan siber yang terampil.", en: "Develop people, build security culture and create a skilled cybersecurity workforce." },
      { id: "Uji kerentanan phishing & peningkatan kesadaran siber sivitas", en: "Phishing susceptibility testing & campus security awareness" },
      { id: "Simulasi cyber range efektif & model student-operated SOC", en: "Effective cyber range drills & student-operated SOC model" },
      { id: "Pengembangan kurikulum & pemetaan kompetensi NICE + SKKNI", en: "Curriculum development & NICE + SKKNI competency mapping" },
      { id: "Kapasitas SDM • Budaya", en: "Build People • Workforce" },
      { id: "Kapasitas SDM • Budaya Siber", en: "Build People • Workforce" },
      { id: "Build People • Workforce & Culture", en: "Build People • Workforce" },

      // Section 6: Incident Response Protocol (Workflow)
      { id: "OFFICIAL INCIDENT RESPONSE PROTOCOL", en: "OFFICIAL INCIDENT RESPONSE PROTOCOL" },
      { id: "Di Balik Tanggap Insiden Siber ACAD-CSIRT", en: "Inside ACAD-CSIRT’s Cyber Incident Response" },
      { id: "Bagaimana ACAD-CSIRT Menangani Insiden Siber Kampus?", en: "Inside ACAD-CSIRT’s Cyber Incident Response" },
      { id: "Alur kerja respons yang transparan dan terukur bagi tim IT perguruan tinggi—mulai dari peringatan awal kompromi hingga isolasi, pemulihan, dan evaluasi pembelajaran.", en: "A transparent, measurable response workflow for university IT teams—from the first warning of compromise through containment, recovery, and lessons learned." },
      { id: "Alur koordinasi resmi yang transparan dan terukur bagi pengelola IT perguruan tinggi ketika menghadapi indikasi kompromi sistem atau serangan siber aktif.", en: "A transparent, measurable response workflow for university IT teams—from the first warning of compromise through containment, recovery, and lessons learned." },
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
      { id: "Meningkatkan Ketahanan Siber Akademik", en: "Advancing Academic Cyber Resilience" },
      { id: "Mulai dari implementasi SOC dan respons insiden hingga kolaborasi keamanan siber nasional.", en: "From SOC implementation and incident response to national cybersecurity collaboration." },
      { id: "Aktivitas Nyata Membangun Ekosistem Siber Perguruan Tinggi", en: "Advancing Academic Cyber Resilience" },
      { id: "Dokumentasi otentik kegiatan konsolidasi, peresmian Security Operation Center (SOC), workshop tanggap insiden, dan koordinasi bersama BSSN.", en: "From SOC implementation and incident response to national cybersecurity collaboration." },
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
      { id: "Berita & Pengumuman Resmi ACAD-CSIRT", en: "ACAD-CSIRT Official News & Announcements" },
      { id: "Informasi terbaru, wawasan keamanan siber, kegiatan, dan pengumuman resmi dari ACAD-CSIRT.", en: "The latest official updates, cybersecurity insights, activities, and announcements from ACAD-CSIRT." },
      { id: "Warta & Pengumuman Resmi Konsorsium", en: "ACAD-CSIRT Official News & Announcements" },
      { id: "Seluruh publikasi autentik yang dihimpun dari portal resmi acad-csirt.org (News, Blog, Uncategorized). Klik pada kotak artikel untuk membaca seluruh isi berita.", en: "The latest official updates, cybersecurity insights, activities, and announcements from ACAD-CSIRT." },
      { id: "Publikasi & Warta", en: "Publications & News" },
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
      { id: 'Template Profil & Tata Kelola CSIRT Kampus', en: 'Campus CSIRT Profile & Governance Template' },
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
      selector: '.hero-adigsi-kicker .kicker-text, .hero-kicker-badge .kicker-text',
      id: 'SELAMAT DATANG DI ACAD-CSIRT',
      en: 'WELCOME TO ACAD-CSIRT'
    },
    {
      selector: '.hero-org-title',
      id: '<span class="hero-title-main">Memperkuat Keamanan Siber</span> <span class="highlight-text">Kampus Indonesia</span>',
      en: '<span class="hero-title-main">Strengthening Cybersecurity</span> <span class="highlight-text">for Indonesian Campuses</span>'
    },
    {
      selector: '.hero-org-lead',
      id: 'Menjadi pilar utama dalam membangun dan memperkuat ekosistem pertahanan siber pendidikan tinggi yang tangguh, kolaboratif, dan adaptif di era kecerdasan artifisial.',
      en: 'Becoming a key pillar in building and strengthening a resilient, collaborative, and adaptive higher-education cyber defense ecosystem in the era of artificial intelligence.'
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
    {
      selector: '.trust-matrix-card:nth-child(1) .matrix-label',
      id: 'Kampus Anggota',
      en: 'Member Campuses'
    },
    {
      selector: '.trust-matrix-card:nth-child(2) .matrix-label',
      id: 'STR Resmi BSSN',
      en: 'BSSN STR CSIRTs'
    },
    {
      selector: '.trust-matrix-card:nth-child(3) .matrix-label',
      id: 'Sebaran Provinsi',
      en: 'Provinces Covered'
    },
    {
      selector: '.poster-badge-pill .badge-text',
      id: 'AGENDA NASIONAL • MUNAS III 2026',
      en: 'NATIONAL SUMMIT • MUNAS III 2026'
    },
    {
      selector: '.poster-zoom-btn span',
      id: 'Perbesar Poster',
      en: 'Zoom Poster'
    },
    {
      selector: '.poster-venue-info span',
      id: 'Mabes TNI Cilangkap, Jakarta',
      en: 'TNI HQ Cilangkap, Jakarta'
    },
    {
      selector: '.poster-detail-link span',
      id: 'Lihat Agenda',
      en: 'View Agenda'
    },

    // 2. Section 2: About Us
    {
      selector: '.acad-about-section .about-heading',
      id: 'Membangun Ketahanan Siber Akademik Kolektif untuk Melindungi Riset & Sivitas Kampus',
      en: 'Building Collective Academic Cyber Resilience to Protect Campus Research & Community'
    },
    {
      selector: '.acad-about-section .about-lead',
      id: '<strong>ACAD CSIRT (Academy Computer Security Incident Response Team)</strong> adalah organisasi keamanan siber independen, nirlaba, dan non-pemerintah sekaligus komunitas nasional bagi institusi perguruan tinggi di Indonesia. ACAD CSIRT menyatukan CSIRT perguruan tinggi, praktisi keamanan siber, peneliti, pendidik, dan para pemangku kepentingan untuk memperkuat keamanan serta ketahanan ekosistem digital pendidikan tinggi Indonesia.',
      en: '<strong>ACAD CSIRT (Academy Computer Security Incident Response Team)</strong> is an independent, non-profit, non-governmental cybersecurity organization and national community for higher education institutions in Indonesia. It brings together university CSIRTs, cybersecurity practitioners, researchers, educators, and stakeholders to strengthen the security and resilience of Indonesia’s higher-education digital ecosystem.'
    },
    {
      selector: '.acad-about-section .about-desc-1',
      id: 'ACAD CSIRT memajukan kesiapan keamanan siber melalui koordinasi penanganan insiden, pertukaran pengetahuan, riset keamanan, pendidikan, pelatihan, pengembangan kompetensi, serta inisiatif kolaboratif. Konsorsium ini membina kerja sama antara kalangan akademisi, pemerintah, industri, dan komunitas keamanan siber yang lebih luas guna mengembangkan kapabilitas praktis dalam mencegah, mendeteksi, merespons, dan memulihkan diri dari ancaman siber yang terus berkembang.',
      en: 'ACAD CSIRT advances cybersecurity readiness through incident response coordination, knowledge sharing, security research, education, training, competency development, and collaborative initiatives. It fosters cooperation among academia, government, industry, and the wider cybersecurity community to develop practical capabilities for preventing, detecting, responding to, and recovering from evolving cyber threats.'
    },
    {
      selector: '.acad-about-section .about-desc-2',
      id: 'Melalui kolaborasi regional dan global, ACAD CSIRT mendedikasikan kepakaran Indonesia bagi komunitas keamanan siber yang lebih luas serta bekerja menuju terciptanya ekosistem keamanan siber pendidikan tinggi yang saling terhubung, andal, inovatif, dan tangguh.',
      en: 'Through regional and global collaboration, ACAD CSIRT contributes Indonesian expertise to the broader cybersecurity community and works toward a connected, capable, innovative, and resilient higher-education cybersecurity ecosystem.'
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
      id: 'Dibangun Melalui Inisiatif Komunitas Panjang',
      en: 'Established Through a Longstanding Community Effort'
    },
    {
      selector: '.about-meta-list .meta-item:nth-child(1) .m-desc',
      id: 'Berawal dari inisiatif komunitas pada 2009 dan didirikan secara formal di Swiss German University (SGU) pada tahun 2011.',
      en: 'Originating from community initiatives in 2009 and formally established at Swiss German University (SGU) in 2011.'
    },
    {
      selector: '.about-meta-list .meta-item:nth-child(2) .m-title',
      id: 'Selaras dengan Regulasi Keamanan Siber Nasional',
      en: 'Aligned with National Cybersecurity Regulations'
    },
    {
      selector: '.about-meta-list .meta-item:nth-child(2) .m-desc',
      id: 'Selaras dengan Peraturan BSSN No. 10/2020, mandat UU PDP No. 27/2022, serta kerangka regulasi UU ITE (UU No. 11/2008, UU No. 19/2016, dan UU No. 1/2024).',
      en: 'Aligned with BSSN Regulation No. 10/2020, PDP Law No. 27/2022 mandate, and ITE Law frameworks (Law No. 11/2008, 1st Amendment Law No. 19/2016, and 2nd Amendment Law No. 1/2024).'
    },
    {
      selector: '.about-meta-list .meta-item:nth-child(3) .m-title',
      id: 'Kepemimpinan Keamanan Siber Berpengalaman',
      en: 'Experienced Cybersecurity Leadership'
    },
    {
      selector: '.about-meta-list .meta-item:nth-child(3) .m-desc',
      id: 'Dipimpin oleh Prof. Richardus Eko Indrajit, bersama para pakar dan praktisi keamanan siber dari berbagai penjuru Indonesia.',
      en: 'Led by Prof. Richardus Eko Indrajit, together with cybersecurity experts and practitioners from across Indonesia.'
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

    // 4. Section 3 Core Pillars (What We Do / Services)
    {
      selector: '.acad-core-pillars-section .section-header-block h2',
      id: 'Layanan ACAD-CSIRT',
      en: 'ACAD CSIRT Services'
    },
    {
      selector: '.acad-core-pillars-section .section-header-block p',
      id: 'Konsorsium keamanan siber akademis yang memajukan pertahanan aktif, mengembangkan talenta keamanan siber, dan mendorong riset serta inovasi kolaboratif.',
      en: 'An academic cybersecurity consortium advancing active defense, developing cybersecurity talent, and driving collaborative research and innovation.'
    },
    {
      selector: '.core-pillar-card:nth-child(1) .pillar-card-desc',
      id: 'Layanan Academic Security Operations Center terintegrasi untuk pemantauan lalu lintas siber 24/7, deteksi dini anomali jaringan, dan respons aktif pertahanan kampus.',
      en: 'Integrated Academic Security Operations Center providing 24/7 continuous network monitoring, early anomaly detection, and proactive campus cyber defense.'
    },
    {
      selector: '.core-pillar-card:nth-child(2) .pillar-card-desc',
      id: 'Pusat komando dan koordinasi tanggap darurat saat universitas mengalami insiden siber aktif, serangan ransomware, defacement, serta eskalasi penanganan nasional.',
      en: 'Emergency response coordination and direct technical assistance when universities experience active cyber incidents, ransomware, or web defacement.'
    },
    {
      selector: '.core-pillar-card:nth-child(3) .pillar-card-desc',
      id: 'Penerbitan buletin kerentanan berkala, peringatan dini ancaman zero-day, pertukaran intelijen ancaman siber (MISP), serta panduan mitigasi kepatuhan keamanan.',
      en: 'Publication of timely vulnerability bulletins, early threat advisories, cyber threat intelligence sharing via MISP, and regulatory compliance guidelines.'
    },
    {
      selector: '.core-pillar-card:nth-child(4) .pillar-card-desc',
      id: 'Layanan evaluasi komprehensif uji penetrasi (pentest), asesmen kerentanan sistem akademik dan website kampus, audit konfigurasi, serta rekomendasi hardening pertahanan siber.',
      en: 'Comprehensive security evaluation including penetration testing, vulnerability assessment of academic systems, configuration audits, and technical posture hardening.'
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

    // 6. Section 5: Strategic Cyber Research Areas (6 Areas from Infographic)
    {
      selector: '.acad-research-section .section-header-block h2',
      id: 'Memajukan Keamanan Siber Melalui Riset, Inovasi, dan Kolaborasi',
      en: 'Advancing Cybersecurity Through Research, Innovation, and Collaboration'
    },
    {
      selector: '.acad-research-section .section-header-block p',
      id: 'ACAD-CSIRT berfokus pada enam area riset strategis guna menjawab tantangan keamanan siber mutakhir di seluruh komunitas akademik. Kami mengubah tantangan nyata menjadi solusi praktis, perangkat inovatif, dan wawasan terarah yang memperkuat pertahanan serta ketahanan siber.',
      en: 'ACAD-CSIRT focuses on six strategic research areas that address emerging cybersecurity challenges across the academic community. We turn real-world challenges into practical solutions, innovative tools, and actionable knowledge that strengthen cybersecurity and resilience.'
    },

    // 7. Section 6: Official Incident Response Protocol
    {
      selector: '.acad-workflow-section .section-header-block h2',
      id: 'Di Balik Tanggap Insiden Siber ACAD-CSIRT',
      en: 'Inside ACAD-CSIRT’s Cyber Incident Response'
    },
    {
      selector: '.acad-workflow-section .section-header-block p',
      id: 'Alur kerja respons yang transparan dan terukur bagi tim IT perguruan tinggi—mulai dari peringatan awal kompromi hingga isolasi, pemulihan, dan evaluasi pembelajaran.',
      en: 'A transparent, measurable response workflow for university IT teams—from the first warning of compromise through containment, recovery, and lessons learned.'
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
      id: 'Meningkatkan Ketahanan Siber Akademik',
      en: 'Advancing Academic Cyber Resilience'
    },
    {
      selector: '.acad-activities-gallery-section .section-header-block p',
      id: 'Mulai dari implementasi SOC dan respons insiden hingga kolaborasi keamanan siber nasional.',
      en: 'From SOC implementation and incident response to national cybersecurity collaboration.'
    },
    {
      selector: '.activity-card[data-story-id="act-1"] h4',
      id: 'ACAD CSIRT Summit 2025',
      en: 'ACAD CSIRT Summit 2025'
    },
    {
      selector: '.activity-card[data-story-id="act-1"] p',
      id: 'Konferensi nasional dan pelatihan respons insiden siber pada 10–12 Juli 2025 di Universitas Kristen Maranatha Bandung yang menghadirkan 1.500 praktisi, BSSN, dan perguruan tinggi.',
      en: 'National conference and hands-on cyber incident response training on July 10–12, 2025 at Maranatha Christian University Bandung, uniting 1,500 experts from BSSN, industry, and academia.'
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
      id: 'Berita & Pengumuman Resmi ACAD-CSIRT',
      en: 'ACAD-CSIRT Official News & Announcements'
    },
    {
      selector: '.expand-desc',
      id: 'Informasi terbaru, wawasan keamanan siber, kegiatan, dan pengumuman resmi dari ACAD-CSIRT.',
      en: 'The latest official updates, cybersecurity insights, activities, and announcements from ACAD-CSIRT.'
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
      id: 'Template Profil & Tata Kelola CSIRT Kampus',
      en: 'Campus CSIRT Profile & Governance Template'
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
      id: 'ACAD CSIRT (Academy Computer Security Incident Response Team) adalah komunitas keamanan siber independen, nirlaba, dan non-pemerintah bagi institusi perguruan tinggi di Indonesia. Kami memperkuat ketahanan siber melalui tanggap insiden, pertukaran pengetahuan, riset, pendidikan, pelatihan, dan peningkatan kapasitas. ACAD CSIRT menghubungkan akademisi, pemerintah, industri, dan komunitas keamanan siber guna mendorong kolaborasi serta kapabilitas keamanan siber praktis, sekaligus menjalin kemitraan dengan komunitas CSIRT regional dan global demi memajukan ekosistem digital yang lebih aman, tangguh, dan tepercaya.',
      en: 'ACAD CSIRT (Academy Computer Security Incident Response Team) is an independent, non-profit, non-governmental cybersecurity community for higher education institutions in Indonesia. We strengthen cyber resilience through incident response, knowledge sharing, research, education, training, and capacity building. ACAD CSIRT connects academia, government, industry, and cybersecurity communities to foster collaboration and practical cybersecurity capabilities, while engaging with regional and global CSIRT communities to advance a more secure, resilient, and trusted digital ecosystem.'
    },
    {
      selector: '.acad-contact-item-location .acad-contact-label',
      id: 'Lokasi (Operation Site)',
      en: 'Location (Operation Site)'
    },
    {
      selector: '.acad-footer-map-badge-text',
      id: 'Buka Google Maps',
      en: 'Open Google Maps'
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

    // Era 3: 2021–2023 (Institutionalization & Operational Transformation)
    {
      selector: '.acad-timeline-item[data-year="era-3"] .acad-status-badge',
      id: 'Transformasi Operasional',
      en: 'Operational Transformation'
    },
    {
      selector: '.acad-timeline-item[data-year="era-3"] .acad-item-title',
      id: 'Institusionalisasi & Transformasi Operasional SGU SOC',
      en: 'Institutionalization & Operational Transformation'
    },
    {
      selector: '.acad-timeline-item[data-year="era-3"] .acad-item-desc',
      id: '<div style="margin-bottom: 12px;"><strong style="color: #fff;">2021–2022 — Institusionalisasi</strong><br>Komunitas CSIRT akademik mematangkan struktur organisasi dan koordinasi nasional yang lebih kuat.</div><div><strong style="color: #fff;">2023 — Transformasi Operasional</strong><br>SGU SOC menjadi pusat koordinasi tanggap insiden nasional untuk insiden yang dilaporkan ke ACAD-CSIRT dan menyediakan layanan SOC as a Service bagi universitas serta anggota ACAD-CSIRT. SOC ini juga berfungsi sebagai lingkungan pembelajaran bagi mahasiswa ACAD-CSIRT untuk belajar menangani insiden dalam konteks dunia nyata.</div>',
      en: '<div style="margin-bottom: 12px;"><strong style="color: #fff;">2021–2022 — Institutionalization</strong><br>The academic CSIRT community develops a stronger organizational and national coordination structure.</div><div><strong style="color: #fff;">2023 — Operational transformation</strong><br>The SGU SOC became the national incident-response coordination center for incidents reported to ACAD-CSIRT and provided SOC as A Service to universities and members of ACAD CSIRT. The SOC also serves as a learning environment for ACAD CSIRT students to learn how to handle incidents in the real world context.</div>'
    },
    {
      selector: '.acad-timeline-item[data-year="era-3"] .acad-item-meta',
      id: '<i class="fa-solid fa-landmark"></i> Pihak Utama: <span>Prof. Richardus Eko Indrajit, UK Maranatha Bandung, SGU SOC & BSSN</span>',
      en: '<i class="fa-solid fa-landmark"></i> Key Actors: <span>Prof. Richardus Eko Indrajit, UK Maranatha Bandung, SGU SOC & BSSN</span>'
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

    // Homepage Mini Timeline Nodes
    {
      selector: '.mini-tl-card-item[data-index="6"] .mini-tl-item-title',
      id: 'Institusionalisasi & Rekonsiliasi Munas II',
      en: 'Institutionalization & Munas II Reconciliation'
    },
    {
      selector: '.mini-tl-card-item[data-index="6"] .mini-tl-item-desc',
      id: 'Komunitas CSIRT akademik mematangkan struktur organisasi dan koordinasi nasional yang lebih kuat.',
      en: 'The academic CSIRT community develops a stronger organizational and national coordination structure.'
    },
    {
      selector: '.mini-tl-card-item[data-index="7"] .mini-tl-item-title',
      id: 'Transformasi Operasional & SGU SOC',
      en: 'Operational Transformation & SGU SOC'
    },
    {
      selector: '.mini-tl-card-item[data-index="7"] .mini-tl-item-desc',
      id: 'SGU SOC menjadi pusat koordinasi tanggap insiden nasional untuk insiden yang dilaporkan ke ACAD-CSIRT dan menyediakan layanan SOC as a Service bagi universitas serta anggota ACAD-CSIRT. SOC ini juga berfungsi sebagai lingkungan pembelajaran bagi mahasiswa ACAD-CSIRT untuk belajar menangani insiden dalam konteks dunia nyata.',
      en: 'The SGU SOC became the national incident-response coordination center for incidents reported to ACAD-CSIRT and provided SOC as A Service to universities and members of ACAD CSIRT. The SOC also serves as a learning environment for ACAD CSIRT students to learn how to handle incidents in the real world context.'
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
      id: 'Penandatanganan MoU ACAD-CSIRT dan Infoguard',
      en: 'MOU Signing ACAD CSIRT and Infoguard'
    },
    {
      selector: '.acad-analysis-card[data-module="8"] p',
      id: 'Pada Maret 2026, ACAD-CSIRT dan Infoguard meresmikan kemitraan strategis melalui penandatanganan MoU di kantor pusat BSSN. Kolaborasi ini membentuk kerangka kerja terintegrasi untuk pemantauan keamanan siber, koordinasi insiden, penanganan ancaman, penahanan (containment), analisis forensik, dan pemulihan, memperkuat ketahanan serta keamanan sektor pendidikan tinggi Indonesia.',
      en: 'In March 2026, ACAD-CSIRT and Infoguard formalized a strategic partnership through an MoU signed at BSSN headquarters. The collaboration establishes an integrated framework for cybersecurity monitoring, incident coordination, threat response, containment, forensic analysis, and recovery, strengthening the resilience and security of Indonesia’s higher education sector.'
    },
    {
      selector: '.acad-analysis-card[data-module="8"] .acad-card-tag',
      id: 'Kemitraan Strategis',
      en: 'Strategic Partnership'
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
          if (tag === 'script' || tag === 'style' || tag === 'code' || tag === 'pre' || (parent && parent.closest && parent.closest('.acad-single-article'))) {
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
      image: "news-indosat-gathering.jpg",
      matches: ["post-141", "4093", "indosat-business-acad-csirt-national-resilience", "beyond the toolset", "melampaui perangkat teknis"],
      id: {
        title: "Melampaui Perangkat Teknis: Membangun Ketahanan Nasional Melalui Layanan Keamanan Terkelola & Pertahanan Akademik",
        excerpt: "Pada 15 April 2026, Indosat Business bersama ACAD-CSIRT menyelenggarakan Cybersecurity Customer Gathering tingkat tinggi guna menjembatani fragmentasi perangkat siber melalui operasional terkelola berbasis pakar.",
        category: "Event, Kemitraan",
        date: "18 April 2026",
        author: "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        content: "\n<p class=\"lead-text\">Pada 15 April 2026, Indosat Business menyelenggarakan Cybersecurity Customer Gathering tingkat tinggi untuk merespons realitas geopolitik dan industri: Indonesia saat ini menempati peringkat ke-8 dunia dalam kasus kebocoran data. Di tengah maraknya serangan siber berbasis AI yang mencapai 2.200 insiden per menit di seluruh nusantara, fokus strategis pertemuan ini beralih dari sekadar pengadaan perangkat baru menuju kebutuhan mendesak akan \"pilot\" (operator dan analis ahli) yang kompeten dalam menavigasi lanskap ancaman digital yang semakin kompleks.</p>\n\n<p>Forum ini menghadirkan dua otoritas terkemuka di bidangnya: <strong>Luky Kurniawan (CISSP, CISM)</strong>, VP – Growth Product Factory di Indosat Business, dan <strong>Dr. Ir. Charles Lim (CSAP, Security+, CySA+, CEH)</strong>, Chief of Operation Academic Computer Security Incident Response Team (ACAD CSIRT). Pesan utama yang ditegaskan sangat lugas: ketahanan siber Indonesia bergantung pada penjembatanan jurang pemisah antara perangkat keamanan yang terfragmentasi dengan operasional terintegrasi yang dipimpin para pakar.</p>\n\n<h3>Metafora \"Pilot\": Mengoperasionalkan Hutang Keamanan (Security Debt)</h3>\n<p>Salah satu pokok bahasan sentral adalah kegagalan struktural dari strategi keamanan yang hanya berorientasi pada tools. Luky Kurniawan memperkenalkan metafora <em>\"Instrumen Tanpa Pilot\"</em>, mengibaratkan infrastruktur keamanan modern seperti kokpit pesawat yang dipenuhi jarum indikator akurat namun tanpa pilot handal untuk mengendalikannya. Kendati Next-Generation Firewall (NGFW) dan platform SIEM menghasilkan ribuan notifikasi peringatan, perangkat tersebut tidak dapat menjadi garis pertahanan mandiri tanpa analis yang responsif.</p>\n\n<p><strong>Pertanyaan Mendasar:</strong> <em>\"Apakah institusi kita benar-benar lebih tangguh dibandingkan tahun lalu? Jika sebuah insiden menembus pertahanan esok hari—seberapa cepat kita mampu memulihkannya, dan berapa kerugian yang harus ditanggung?\"</em></p>\n\n<p>Bagi banyak organisasi, jawaban atas pertanyaan tersebut mengindikasikan membengkaknya <strong>\"Hutang Keamanan\" (Security Debt)</strong>. Organisasi membeli perangkat berteknologi mutakhir namun kekurangan talenta manusia untuk mengoperasikannya. Dengan keterlambatan rekrutmen profesional siber mencapai 42% (IDC, 2025) serta kebutuhan 6–9 analis purnawaktu (FTE) untuk menjalankan Security Operations Center (SOC) 24/7, mengelola keamanan sendirian bukan lagi strategi yang layak, melainkan hambatan struktural yang berisiko tinggi.</p>\n\n<h3>Kesenjangan Sektor Akademik: Titik Buta 217 Hari Deteksi Insiden</h3>\n<p>Kerentanan paling kritis teridentifikasi pada sektor perguruan tinggi yang merupakan pusat pembibitan talenta masa depan bangsa. Dr. Ir. Charles Lim menggarisbawahi ketimpangan signifikan dalam infrastruktur pendidikan nasional:</p>\n<ul>\n    <li><strong>Skala Paparan:</strong> Indonesia memiliki lebih dari 4.416 institusi pendidikan tinggi, namun hingga tahun 2024, hanya 20+ tim CSIRT Kampus resmi yang terdaftar dan aktif.</li>\n    <li><strong>Krisis Deteksi:</strong> Secara global, pendidikan menduduki peringkat ke-3 sektor paling diincar peretas. Sementara serangan siber terjadi dalam hitungan detik, rata-rata waktu yang dibutuhkan untuk mendeteksi insiden di sektor akademik mencapai <strong>217 hari</strong> (IBM).</li>\n    <li><strong>Dampak Berantai:</strong> Insiden ransomware Pusat Data Nasional (PDN) 2024 yang melumpuhkan 282 instansi publik termasuk sistem registrasi mahasiswa universitas menjadi bukti nyata bahwa satu celah kerentanan dapat memicu kelumpuhan berskala nasional.</li>\n</ul>\n\n<p>Jaringan kampus yang terbuka (open network) demi mendukung fleksibilitas <em>Bring Your Own Device</em> (BYOD) sivitas akademika berkecepatan tinggi kerap dijadikan batu loncatan serangan DDoS atau sasaran eksfiltrasi 315.000+ kredensial institusi pendidikan tinggi yang terekspos.</p>\n\n<h3>SOC-as-a-Service: Solusi Terpadu Multi-Pemangku Kepentingan</h3>\n<p>Guna mengatasi krisis ancaman ini, Indosat Business bersama ACAD-CSIRT—berkolaborasi dengan <strong>APTIKOM</strong>, <strong>BSSN</strong>, dan <strong>KEMENDIKTISAINTEK</strong>—mengusung model <strong>SOC-as-a-Service</strong>. Kemitraan strategis ini memanfaatkan status ACAD-CSIRT sebagai koordinator nasional nirlaba untuk menghadirkan proteksi tingkat enterprise melalui kerangka kerja biaya bersama (shared-cost model).</p>\n\n<p>Enam pilar utama layanan ini—Monitoring 24/7, Respons Cepat, Intelijen Ancaman (CTI), Pembinaan Talenta, Analitik Lanjutan, dan Efisiensi Anggaran—mengubah pos keamanan informasi dari beban biaya kapital menjadi hasil operasional yang berkelanjutan. Yang paling krusial, pilar \"Pembinaan Talenta\" menciptakan siklus berkesinambungan: mahasiswa bertindak sebagai analis lapis pertama (Tier-1 SOC Analysts), memperoleh jam terbang nyata sembari mempertahankan almamater mereka dari serangan siber.</p>\n\n<h3>Cetak Biru Transformasi Security Command Center (SCC)</h3>\n<p>Indosat Business membuktikan efektivitas pendekatan ini melalui transformasi Security Command Center (SCC) internal mereka sendiri, beralih dari sistem silo menjadi cetak biru ketahanan terpadu bagi perguruan tinggi dan mitra organisasi.</p>\n\n<table style=\"width:100%; border-collapse: collapse; margin-bottom: 20px;\">\n    <thead>\n        <tr style=\"background-color: rgba(224, 99, 65, 0.1);\">\n            <th style=\"padding: 10px; text-align: left; border: 1px solid rgba(255,255,255,0.1);\"><strong>Fitur Operasional</strong></th>\n            <th style=\"padding: 10px; text-align: left; border: 1px solid rgba(255,255,255,0.1);\"><strong>Sebelum Transformasi</strong></th>\n            <th style=\"padding: 10px; text-align: left; border: 1px solid rgba(255,255,255,0.1);\"><strong>Setelah Transformasi (SCC Terintegrasi)</strong></th>\n        </tr>\n    </thead>\n    <tbody>\n        <tr>\n            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\"><strong>Visibilitas</strong></td>\n            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\">Telemetri terpecah di berbagai silo TI dan Cloud.</td>\n            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\">Visibilitas tunggal menyeluruh pada Cloud, On-Premise, dan Hybrid.</td>\n        </tr>\n        <tr>\n            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\"><strong>KPI Operasional</strong></td>\n            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\">Metrik deteksi (MTTD) dan respons (MTTR) tidak konsisten.</td>\n            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\">Cakupan deteksi terintegrasi dengan penegakan SLA ketat.</td>\n        </tr>\n        <tr>\n            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\"><strong>Akuntabilitas</strong></td>\n            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\">Banyak vendor MSSP pihak ketiga dengan birokrasi berbelit.</td>\n            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\">Akuntabilitas tunggal dengan satu jalur eskalasi darurat.</td>\n        </tr>\n        <tr>\n            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\"><strong>Nilai Strategis</strong></td>\n            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\">Pelaporan manual berkala yang terfragmentasi.</td>\n            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\"><strong>Pengalihan Risiko (Risk Transfer):</strong> Dashboard eksekutif siap audit.</td>\n        </tr>\n    </tbody>\n</table>\n\n<p>Transformasi ini menggeser paradigma dari sekadar pengadaan teknologi menjadi keputusan strategis <strong>\"Pengalihan Risiko\"</strong>, memungkinkan jajaran rektorat dan pimpinan universitas fokus pada tridharma perguruan tinggi tanpa cemas akan ancaman insiden digital.</p>\n\n<h3>Kesimpulan: Membangun Garis Pertahanan Kolektif</h3>\n<p>Jalan menuju ketahanan nasional menuntut lebih dari sekadar peranti lunak; dibutuhkan ekosistem kolaboratif dengan operator ahli yang siap bertindak. Melalui kemitraan strategis Indosat Business, ACAD-CSIRT, dan otoritas nasional BSSN, ekosistem pendidikan tinggi Indonesia bergerak dari postur reaktif menuju masa depan siber yang proaktif dan tangguh.</p>\n<p><strong><em>\"Bersama, kita wujudkan ekosistem ketahanan siber yang lebih kokoh dan berdaulat bagi Indonesia.\"</em></strong></p>\n"
      },
      en: {
        title: "Beyond the Toolset: Forging National Resilience through Expert-Led Managed Services and Academic Defense",
        excerpt: "On April 15, 2026, Indosat Business convened a high-level Cybersecurity Customer Gathering with ACAD-CSIRT to address geopolitical realities and bridge fragmented security tools with expert-led operations.",
        category: "Event, Partnership",
        date: "April 18, 2026",
        author: "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        content: "\n<p class=\"lead-text\">On April 15, 2026, Indosat Business convened a high-level Cybersecurity Customer Gathering to address a stark geopolitical and commercial reality: Indonesia currently ranks 8th globally for data breaches. As adversaries deploy AI-augmented attacks at a rate of 2,200 per minute nationwide, the strategic focus of the event was not on the procurement of new instruments, but on the urgent necessity for qualified \"pilots\" to navigate an increasingly hostile digital frontier.</p>\n\n<p>The forum featured two of the region's preeminent authorities: <strong>Luky Kurniawan (CISSP, CISM)</strong>, VP – Growth Product Factory at Indosat Business, and <strong>Dr. Ir. Charles Lim (CSAP, Security+, CySA+, CEH)</strong>, Chief of Operation at the Academic Computer Security Incident Response Team (ACAD CSIRT). Their message was clear: Indonesia’s resilience depends on bridging the chasm between fragmented security tools and integrated, expert-led operations.</p>\n\n<h3>The \"Pilot\" Metaphor: Operationalizing Security Debt</h3>\n<p>A central theme of the gathering was the structural failure of tool-centric security. Luky Kurniawan introduced the <em>\"Instruments Without a Pilot\"</em> metaphor, comparing modern security stacks to a cockpit filled with accurate but uncoordinated gauges. While Next-Generation Firewalls (NGFW) and SIEM platforms generate thousands of alerts, they do not, in isolation, constitute a defense.</p>\n\n<p><strong>The Core Question:</strong> <em>\"Are we genuinely more resilient than last year? If something gets through tomorrow—how quickly can we recover, and what will it cost?\"</em></p>\n\n<p>For many organizations, the answer reveals a growing <strong>\"Security Debt.\"</strong> Enterprises are purchasing advanced instruments they lack the human capital to operationalize. With a 42% delay in cybersecurity hiring (IDC, 2025) and the requirement of 6–9 full-time equivalents (FTEs) to run a 24/7 Security Operations Center (SOC), \"going it alone\" is no longer a viable strategy; it is a structural impossibility.</p>\n\n<h3>The Academic Gap: A 217-Day Blind Spot</h3>\n<p>The vulnerability is most acute in the academic sector, which serves as the training ground for the nation's future talent. Dr. Ir. Charles Lim highlighted a dangerous imbalance in Indonesia’s educational infrastructure:</p>\n<ul>\n    <li><strong>The Scale of Exposure:</strong> Indonesia has over 4,416 higher education institutions, yet as of 2024, only 20+ registered Campus CSIRTs are active.</li>\n    <li><strong>The Detection Crisis:</strong> Globally, education is the #3 most targeted sector. While attacks occur in seconds, the average time to detect a breach in education is <strong>217 days</strong> (IBM 2018).</li>\n    <li><strong>Cascading Risks:</strong> The 2024 PDN ransomware incident, which disrupted 282 agencies including university registration systems, proved that a single failure creates national-scale paralysis.</li>\n</ul>\n\n<p>With \"open\" campus networks designed for high-bandwidth BYOD (Bring Your Own Device) flexibility, these institutions are often leveraged as launchpads for DDoS attacks or targets for the theft of the 315,000+ Indonesian credentials leaked in early 2024.</p>\n\n<h3>SOC-as-a-Service: A Multi-Stakeholder Solution</h3>\n<p>To counter these threats, Indosat Business and ACAD CSIRT—working alongside <strong>APTIKOM</strong>, <strong>BSSN</strong>, and <strong>KEMENDIKTISAINTEK</strong>—advocate for a <strong>SOC-as-a-Service</strong> model. This partnership leverages ACAD CSIRT’s status as a mission-driven, non-profit national coordinator to provide enterprise-grade protection through a shared-cost framework.</p>\n\n<p>The model’s six pillars—24/7 Monitoring, Rapid Response, Threat Intelligence, Talent Development, Analytics, and Shared Costs—transform security from a capital expenditure into a sustainable operational outcome. Crucially, the \"Talent Development\" pillar creates a virtuous cycle: students serve as SOC analysts, gaining real-world experience while actively defending their own institutions.</p>\n\n<h3>Leading by Example: Indosat’s SCC Blueprint</h3>\n<p>Indosat Business validates this approach through its own internal Security Command Center (SCC) transformation. By moving away from fragmented silos, Indosat has turned its security posture into a repeatable blueprint for its customers.</p>\n\n<table style=\"width:100%; border-collapse: collapse; margin-bottom: 20px;\">\n    <thead>\n        <tr style=\"background-color: rgba(224, 99, 65, 0.1);\">\n            <th style=\"padding: 10px; text-align: left; border: 1px solid rgba(255,255,255,0.1);\"><strong>Feature</strong></th>\n            <th style=\"padding: 10px; text-align: left; border: 1px solid rgba(255,255,255,0.1);\"><strong>Before Transformation</strong></th>\n            <th style=\"padding: 10px; text-align: left; border: 1px solid rgba(255,255,255,0.1);\"><strong>After Transformation (Current SCC)</strong></th>\n        </tr>\n    </thead>\n    <tbody>\n        <tr>\n            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\"><strong>Visibility</strong></td>\n            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\">Fragmented telemetry across IT and Cloud silos.</td>\n            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\">Unified view across Cloud, On-premise, and Hybrid.</td>\n        </tr>\n        <tr>\n            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\"><strong>Operational KPIs</strong></td>\n            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\">Inconsistent MTTD and MTTR (Detection/Response).</td>\n            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\">Integrated coverage with strict, enforced SLAs.</td>\n        </tr>\n        <tr>\n            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\"><strong>Accountability</strong></td>\n            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\">Multiple SI/MSSP partners with handoff loops.</td>\n            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\">Single accountability; one escalation path.</td>\n        </tr>\n        <tr>\n            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\"><strong>Strategic Value</strong></td>\n            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\">Manual, fragmented reporting.</td>\n            <td style=\"padding: 10px; border: 1px solid rgba(255,255,255,0.1);\"><strong>Risk Transfer:</strong> Audit-ready, executive-level visibility.</td>\n        </tr>\n    </tbody>\n</table>\n\n<p>This transformation shifts the narrative from technology acquisition to a <strong>\"Risk Transfer\"</strong> decision, allowing leadership to focus on strategic growth rather than vendor management.</p>\n\n<h3>Conclusion: A Unified Defense</h3>\n<p>The path to national resilience requires more than better software; it requires a unified ecosystem of expert pilots. Through the collaboration of Indosat Business, ACAD CSIRT, and national authorities like BSSN, Indonesia is finally moving from a reactive posture to a proactive, resilient future.</p>\n<p><strong><em>\"Together, we build a stronger, more resilient cybersecurity ecosystem for Indonesia and beyond.\"</em></strong></p>\n"
      }
    },
    "post-108": {
      image: "news-defacement.jpg",
      matches: ["post-108", "4094", "web-defacement-cuma-pamer-hingga-mau-jadi-pahlawan", "web defacement"],
      id: {
        title: "Web Defacement: Cuma Pamer Hingga Mau Jadi ‘Pahlawan’",
        excerpt: "Web Defacement atau biasa disebut Web Gravity adalah sebuah kegiatan hacking yang sangat digemari oleh anak-anak muda saat ini di belahan dunia manapun untuk mencari popularitas di dunia underground.",
        category: "Warta Konsorsium",
        date: "12 Maret 2026",
        author: "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        content: "\n<div style=\"max-width: 850px; margin: auto; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; line-height: 1.8; padding: 10px;\">\n\n    \n\n    <div style=\"text-align: justify; margin-bottom: 30px;\">\n        <p><strong>Web Defacement</strong> atau biasa disebut <em>Web Gravity</em> adalah sebuah kegiatan hacking yang sangat digemari oleh anak-anak muda saat ini di belahan dunia manapun.</p>\n        <p>Sebab dengan melakukan aksi web defacement, eksistensi dan popularitas mereka langsung menanjak dan mendapat ajungan jempol di kalangan hacker (bad hacker) dan underground. Semakin cepat mereka berhasil menjebol dan meng-hack sistem komputer orang lain, semakin naik &#8216;kasta&#8217; mereka.</p>\n        <p>Nah, apa sih sebenarnya kegiatan web defacement ini? Penulis akan mengulas sedikit demi sedikit bagi para pembaca yang belum begitu paham dengan kegiatan ini.</p>\n        <p>Web Defacement atau Web Gravity merupakan sebuah kegiatan &#8216;mencorat-coret&#8217; web orang/institusi. &#8216;Corat-coret&#8217; ini bisa dalam bentuk warna-warni, inject kata-kata umpatan yang tidak semestinya (menghujat), kata-kata proklamasi si hacker misalkan <em>&#8216;hacked by Dr. Kruzz&#8217;</em> atau sekadar mengganti web asli dengan web bajakan si hacker.</p>\n    </div>\n\n    <h3 style=\"border-bottom: 1px solid rgba(255, 255, 255, 0.1); padding-bottom: 10px; \">5 Tujuan Web Defacement:</h3>\n\n    <div style=\"margin-top: 25px;\">\n        <h4>1. Mengejar Popularitas</h4>\n        <p>Biasanya hacker dan kelompoknya berlomba-lomba untuk menjebol sistem web server dan meletakkan identitas mereka di halaman web (home page) atau sub page, dengan harapan siapapun yang membuka web tersebut maka identitas mereka dapat terbaca dengan jelas. <strong>Contoh:</strong> web defacement site FBI, CIA, CNN dan lainnya.</p>\n    </div>\n\n    <div style=\"margin-top: 25px;\">\n        <h4>2. Misi Perdamaian</h4>\n        <p>Seorang hacker memiliki misi tertentu dari organisasi yang bernaung di bawahnya. Kelompok ini memiliki tujuan perdamaian dengan harapan situs-situs yang diusili membaca pesan mereka. <strong>Contoh:</strong> Aksi mengatasnamakan Green Peace untuk menghentikan pembunuhan ikan paus di Laut Pasifik.</p>\n        \n    </div>\n\n    <div style=\"margin-top: 25px;\">\n        <h4>3. Hacker dengan Pengancaman</h4>\n        <p>Hacker Anonymous memiliki cara unik menyampaikan misi kepada pemerintah yang tidak disukainya dengan melumpuhkan layanan berhari-hari. Hal ini pernah terjadi pada lebih dari 40 situs layanan pemerintah Malaysia yang dibuat <em>down</em>.</p>\n        \n    </div>\n\n    <div style=\"margin-top: 25px;\">\n        <h4>4. Hacker Bertujuan Bisnis</h4>\n        <p>Hacker ini memiliki tujuan <em>money oriented</em> untuk mendapatkan keuntungan dari aksi melumpuhkan website target. Mereka cenderung bekerja sendirian dan terkadang dibayar untuk tugas tersebut.</p>\n        \n    </div>\n\n    <div style=\"margin-top: 25px;\">\n        <h4>5. Hacker Hero</h4>\n        <p>Aksi karena ikut-ikutan atau tersinggung. Contohnya permusuhan antar hacker Indonesia dan Malaysia. Begitu ada provokasi, para hacker di dua negara saling serang semata-mata karena solidaritas atau ingin menyerang situs negara target.</p>\n        \n    </div>\n\n    <hr style=\"margin: 50px 0 30px 0; border: 0; border-top: 1px solid rgba(255, 255, 255, 0.1);\">\n\n    <div style=\"background: rgba(255, 255, 255, 0.04); padding: 20px; border-radius: 8px; display: flex; align-items: center; gap: 20px;\">\n        <div style=\"flex-shrink: 0;\">\n            \n        </div>\n        <div>\n            <h4 style=\"margin: 0 0 5px 0;\">Tentang Penulis</h4>\n            <p style=\"margin: 0; font-size: 14px; \">\n                <strong>IGN Mantra</strong>, Dosen &#038; Peneliti Cyber Security, Cyber Defence dan Cyber War. Saat ini bekerja sebagai Ketua Indonesia Academic CERT/CSIRT, Monitoring Control dan Incident Handling @Lab. Cyber Security ABFII Perbanas, Jakarta, DCC Lampung. <br>\n                Email: <a href=\"mailto:mantra@acad-csirt.or.id\" style=\"color: #b22222;\">mantra@acad-csirt.or.id</a>\n            </p>\n        </div>\n    </div>\n\n</div>\n"
      },
      en: {
        title: "Web Defacement: Mere Showing Off to Becoming a 'Hero'",
        excerpt: "Web Defacement, also known as Web Gravity, is a hacking activity popular among youth worldwide to seek recognition and underground notoriety by defacing institutional websites.",
        category: "Consortium News",
        date: "March 12, 2026",
        author: "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        content: "\n<div style=\"max-width: 850px; margin: auto; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; line-height: 1.8; padding: 10px;\">\n    <div style=\"text-align: justify; margin-bottom: 30px;\">\n        <p><strong>Web Defacement</strong>, commonly termed <em>Web Gravity</em>, is a cyber intrusion activity remarkably favored by novice hackers across the globe.</p>\n        <p>By executing website defacement, their notoriety and peer status rapidly escalate in the underground community. The quicker they infiltrate external servers, the higher their rank ascends.</p>\n        <p>What exactly is web defacement? Here is an authentic breakdown of this pervasive attack methodology for readers seeking deeper technical context.</p>\n        <p>Web Defacement represents the act of altering the visual appearance of a website or web application. This vandalization ranges from vibrant cosmetic modifications to injecting inflammatory text, proclamations like <em>'Hacked by Dr. Kruzz'</em>, or replacing original homepage templates entirely.</p>\n    </div>\n\n    <h3 style=\"border-bottom: 1px solid rgba(255, 255, 255, 0.1); padding-bottom: 10px; \">5 Core Motives Behind Web Defacement:</h3>\n\n    <div style=\"margin-top: 25px;\">\n        <h4>1. Chasing Notoriety & Peer Reputation</h4>\n        <p>Hackers compete to penetrate web servers and imprint their pseudonyms on high-visibility domains, ensuring visitors worldwide witness their intrusion footprint. <strong>Examples:</strong> Defacements targeting high-profile federal and corporate domains.</p>\n    </div>\n\n    <div style=\"margin-top: 25px;\">\n        <h4>2. Hacktivism & Peace Missions</h4>\n        <p>Ideological groups execute defacements to broadcast socio-political messages or environmental manifestos to public audiences. <strong>Example:</strong> Digital demonstrations demanding ocean ecosystem preservation.</p>\n    </div>\n\n    <div style=\"margin-top: 25px;\">\n        <h4>3. Extortion & Coercion</h4>\n        <p>Threat actors deploy defacements alongside distributed denial-of-service disruptions to pressure institutional administrations into political concessions.</p>\n    </div>\n\n    <div style=\"margin-top: 25px;\">\n        <h4>4. Commercial & Financial Motives</h4>\n        <p>Monetized intrusions where actors are contracted by third-party adversaries to damage commercial reputation or extort recovery fees from victims.</p>\n    </div>\n\n    <div style=\"margin-top: 25px;\">\n        <h4>5. Cyber Rivalry & 'Hero' Complex</h4>\n        <p>Retaliatory defacement waves spurred by regional geopolitical disputes, where patriotic hacktivists launch reciprocal assaults against counterpart websites.</p>\n    </div>\n\n    <hr style=\"margin: 50px 0 30px 0; border: 0; border-top: 1px solid rgba(255, 255, 255, 0.1);\">\n\n    <div style=\"background: rgba(255, 255, 255, 0.04); padding: 20px; border-radius: 8px; display: flex; align-items: center; gap: 20px;\">\n        <div>\n            <h4 style=\"margin: 0 0 5px 0;\">About the Author</h4>\n            <p style=\"margin: 0; font-size: 14px; \">\n                <strong>IGN Mantra</strong>, Cybersecurity & Defense Researcher. Head of Indonesia Academic CERT/CSIRT Incident Handling Lab. <br>\n                Email: <a href=\"mailto:mantra@acad-csirt.or.id\" style=\"color: #b22222;\">mantra@acad-csirt.or.id</a>\n            </p>\n        </div>\n    </div>\n</div>\n"
      }
    },
    "post-4133": {
      image: "news-mou-bssn-infoguard.jpg",
      matches: ["post-4133", "signing mou", "mou bssn", "infoguard", "signing-mou-acad-csirt-infoguard-bssn"],
      id: {
        title: "Signing MoU ACAD-CSIRT dan Infoguard di BSSN: Penguatan Layanan SOC & Penanganan Insiden Siber Perguruan Tinggi",
        excerpt: "ACAD-CSIRT dan Infoguard memperkuat komitmen perlindungan sektor pendidikan tinggi di Indonesia melalui penandatanganan Nota Kesepahaman (MoU) di BSSN pada 6 Maret 2026 untuk monitoring SOC, koordinasi, dan respon insiden siber.",
        category: "Kemitraan & BSSN",
        date: "06 Maret 2026",
        author: "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        content: "<p class=\"lead-text\">ACAD-CSIRT dan Infoguard memperkuat komitmen mereka dalam melindungi sektor pendidikan tinggi di Indonesia melalui penandatanganan Nota Kesepahaman (Memorandum of Understanding / MoU). Perjanjian kerja sama strategis ini resmi ditandatangani di kantor Badan Siber dan Sandi Negara (BSSN) pada 6 Maret 2026.</p>\n\n<p>Perjanjian kerja sama tersebut ditandatangani langsung oleh <strong>Prof. Richardus Eko Indrajit</strong>, Ketua Umum ACAD-CSIRT, dan <strong>Indra Toha</strong>, Direktur Infoguard, disaksikan oleh perwakilan pimpinan kedua belah pihak serta pemangku kepentingan keamanan siber nasional. Kolaborasi ini menetapkan kerangka kerja komprehensif untuk pemantauan keamanan siber (cybersecurity monitoring), koordinasi lintas institusi, serta penanganan insiden siber (incident response).</p>\n\n<h3>Ruang Lingkup dan Sinergi Operasional</h3>\n<p>Melalui kolaborasi ini, layanan monitoring <strong>Security Operations Center (SOC)</strong> Infoguard bagi universitas-universitas peserta akan didukung oleh tim tanggap insiden khusus (dedicated incident response team). Sinergi ini memungkinkan pelaksanaan operasional yang terukur:</p>\n<ul>\n    <li><strong>Investigasi Ancaman Lebih Cepat:</strong> Deteksi dini dan analisis telemetri anomali lalu lintas data pada infrastruktur jaringan perguruan tinggi.</li>\n    <li><strong>Eskalasi Terkoordinasi:</strong> Jalur pelaporan dan penanganan insiden yang terhubung langsung dengan standar kesiapsiagaan nasional.</li>\n    <li><strong>Penahanan Dampak (Containment) yang Presisi:</strong> Isolasi cepat untuk mencegah perambatan lateral ancaman seperti ransomware maupun upaya eksfiltrasi data akademik.</li>\n    <li><strong>Pemulihan (Recovery) Cepat &amp; Tangguh:</strong> Mitigasi pasca-insiden yang terstruktur guna memastikan kelangsungan layanan tridharma perguruan tinggi.</li>\n</ul>\n\n<div style=\"margin: 30px 0; text-align: center;\">\n    <img src=\"/wp-content/uploads/acadcsirt/news-mou-bssn-group.jpg\" alt=\"Foto Bersama ACAD-CSIRT dan Infoguard di BSSN\" style=\"max-width: 100%; height: auto; border-radius: 8px; border: 1px solid rgba(255, 255, 255, 0.12); box-shadow: 0 10px 30px rgba(0,0,0,0.3);\">\n    <p style=\"font-size: 13px; color: #94A3B8; margin-top: 8px; font-style: italic;\">Delegasi ACAD-CSIRT, Infoguard, dan perwakilan BSSN di depan logo Badan Siber dan Sandi Negara.</p>\n</div>\n\n<h3>Mewujudkan Ekosistem Keamanan Siber Akademik yang Resilien</h3>\n<p>Kemitraan strategis ini diharapkan dapat mempererat kolaborasi antar-perguruan tinggi di seluruh nusantara, meningkatkan kesiapsiagaan tanggap insiden, dan berkontribusi nyata pada terciptanya ekosistem pertahanan siber akademik yang tangguh dan berdaulat di Indonesia.</p>"
      },
      en: {
        title: "Signing of MoU Between ACAD-CSIRT and Infoguard at BSSN: Strengthening Higher Education Cybersecurity",
        excerpt: "ACAD-CSIRT and Infoguard have strengthened their commitment to protecting Indonesia’s higher education sector through the signing of a Memorandum of Understanding (MoU) at BSSN on March 6, 2026, establishing a framework for cybersecurity monitoring, coordination, and incident response.",
        category: "Partnership & BSSN",
        date: "06 March 2026",
        author: "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        content: "<p class=\"lead-text\">ACAD-CSIRT and Infoguard have strengthened their commitment to protecting Indonesia’s higher education sector through the signing of a Memorandum of Understanding (MoU). The agreement was officially signed at the National Cyber and Crypto Agency (BSSN) headquarters on March 6, 2026.</p>\n\n<p>The strategic agreement was signed by <strong>Prof. Richardus Eko Indrajit</strong>, Head of ACAD-CSIRT, and <strong>Indra Toha</strong>, Director of Infoguard, witnessed by key stakeholders from both institutions and cybersecurity representatives. The partnership establishes a robust operational framework for cybersecurity monitoring, inter-institutional coordination, and proactive incident response across Indonesian universities.</p>\n\n<h3>Collaborative Framework & Strategic Scope</h3>\n<p>Under this collaborative initiative, Infoguard’s <strong>Security Operations Center (SOC)</strong> monitoring services tailored for participating universities will be closely supported by a dedicated incident response team. This synchronized mechanism enables:</p>\n<ul>\n    <li><strong>Faster Threat Investigation & Telemetry Correlation:</strong> Near real-time visibility into malicious anomalies and threat indicators across academic networks.</li>\n    <li><strong>Rapid Escalation & Triage:</strong> Seamless coordination between campus IT administrators and frontline defense specialists.</li>\n    <li><strong>Targeted Containment & Threat Isolation:</strong> Immediate containment protocols to prevent lateral propagation of attacks such as ransomware and unauthorized data exfiltration.</li>\n    <li><strong>Swift System Recovery:</strong> Structured post-incident recovery, root-cause forensic analysis, and resilience hardening.</li>\n</ul>\n\n<div style=\"margin: 30px 0; text-align: center;\">\n    <img src=\"/wp-content/uploads/acadcsirt/news-mou-bssn-group.jpg\" alt=\"Joint delegation of ACAD-CSIRT and Infoguard at BSSN\" style=\"max-width: 100%; height: auto; border-radius: 8px; border: 1px solid rgba(255, 255, 255, 0.12); box-shadow: 0 10px 30px rgba(0,0,0,0.3);\">\n    <p style=\"font-size: 13px; color: #94A3B8; margin-top: 8px; font-style: italic;\">Joint delegation of ACAD-CSIRT, Infoguard, and cyber defense officials at the National Cyber and Crypto Agency (BSSN).</p>\n</div>\n\n<h3>Fostering a Resilient Academic Cyber Ecosystem</h3>\n<p>The partnership is expected to significantly enhance collaboration among higher education institutions across Indonesia, elevate response readiness against sophisticated cyber adversaries, and build a unified, resilient academic cybersecurity ecosystem aligned with national cybersecurity standards.</p>"
      }
    },
    "post-103": {
      image: "news-audiensi-bssn.jpg",
      matches: ["post-103", "4095", "journey-to-munas-audiensi-dengan-pihak-bssn", "journey to munas", "audiensi dengan pihak bssn"],
      id: {
        title: "“Journey To Munas” Audiensi Dengan Pihak BSSN",
        excerpt: "Panitia Munas ACAD-CSIRT ke-2 yang diwakili oleh Bpk. Solikin, Bpk. Rony, Bpk. Hadi, dan Bpk. Ahsani dalam kesempatan ini melakukan audiensi dengan pihak BSSN untuk persiapan musyawarah nasional.",
        category: "Warta Konsorsium",
        date: "15 Februari 2026",
        author: "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        content: "\n<div style=\"max-width: 800px; margin: auto; line-height: 1.6; font-family: sans-serif;\">\n    <div style=\"text-align: center; margin-bottom: 30px;\">\n        <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/11.jpg\" alt=\"Audiensi ACAD-CSIRT dengan BSSN\" style=\"max-width: 100%; height: auto; border-radius: 4px; border: 1px solid rgba(255, 255, 255, 0.12); padding: 5px;\">\n    </div>\n\n    <div style=\"padding: 10px 25px; border-left: 4px solid #E06341; text-align: justify; background: rgba(255, 255, 255, 0.04); border-left: 4px solid #E06341;\">\n        <p style=\"margin: 0;\">\n            Panitia Munas ACAD-CSIRT ke-2 yang diwakili oleh <strong>Bpk. Solikin, Bpk. Rony, Bpk. Hadi, dan Bpk. Ahsani</strong> dalam kesempatan ini melakukan audiensi dengan pihak <strong>BSSN</strong> yang diterima oleh <strong>Bpk. Awan Giyanto Awan</strong> selaku Direktur Keamanan Siber dan Sandi Pembangunan Manusia.\n        </p>\n        \n        <p style=\"margin-top: 15px;\">\n            Tujuan audiensi ini adalah menyambung tali silaturahmi pihak ACAD-CSIRT dengan BSSN yang sempat terputus dan sekaligus memberi informasi bahwa tanggal <strong>29 Oktober 2022</strong> akan dilaksanakan Munas ke-2 ACAD-CSIRT.\n        </p>\n    </div>\n\n</div>\n\n\n\n<p class=\"wp-block-paragraph\"></p>\n"
      },
      en: {
        title: "“Journey To Munas” Audience with BSSN Leadership",
        excerpt: "The 2nd ACAD-CSIRT Munas committee, represented by Solikin, Rony, Hadi, and Ahsani, held an official audience with BSSN leadership in preparation for the upcoming national congress.",
        category: "Consortium News",
        date: "February 15, 2026",
        author: "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        content: "\n<div style=\"max-width: 800px; margin: auto; line-height: 1.6; font-family: sans-serif;\">\n    <div style=\"text-align: center; margin-bottom: 30px;\">\n        <img decoding=\"async\" src=\"/wp-content/uploads/acadcsirt/news-audiensi-bssn.jpg\" alt=\"ACAD-CSIRT Audience with BSSN\" style=\"max-width: 100%; height: auto; border-radius: 4px; border: 1px solid rgba(255, 255, 255, 0.12); padding: 5px;\">\n    </div>\n\n    <div style=\"padding: 10px 25px; border-left: 4px solid #E06341; text-align: justify; background: rgba(255, 255, 255, 0.04); border-left: 4px solid #E06341;\">\n        <p style=\"margin: 0;\">\n            The 2nd National Congress Committee of ACAD-CSIRT, represented by <strong>Mr. Solikin, Mr. Rony, Mr. Hadi, and Mr. Ahsani</strong>, conducted an official consultative audience with the <strong>National Cyber and Crypto Agency (BSSN)</strong>, warmly received by <strong>Mr. Awan Giyanto</strong> as Director of Human Development Cyber and Crypto Security.\n        </p>\n        \n        <p style=\"margin-top: 15px;\">\n            The purpose of this audience was to strengthen institutional ties between ACAD-CSIRT and BSSN, and to coordinate official support for the <strong>2nd National Congress (MUNAS II)</strong> of ACAD-CSIRT scheduled for October 29 at Maranatha Christian University.\n        </p>\n    </div>\n</div>\n"
      }
    },
    "post-100": {
      image: "news-munas-poster.jpg",
      matches: ["post-100", "4096", "munas-ii-acad-csirt-2022-2", "munas ii acad-csirt 2022"],
      id: {
        title: "MUNAS II ACAD-CSIRT 2022",
        excerpt: "Undangan resmi kepada seluruh Rektor, Dekan, Direktur, dan Kepala Pusat IT Perguruan Tinggi se-Indonesia untuk menghadiri Musyawarah Nasional (MUNAS) II ACAD-CSIRT di Universitas Kristen Maranatha Bandung.",
        category: "Warta Konsorsium",
        date: "15 Februari 2026",
        author: "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        content: "\n<div style=\"max-width: 800px; margin: auto; line-height: 1.6;\">\n    <div style=\"text-align: center; margin-bottom: 30px;\">\n        <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/12.jpg\" alt=\"Poster MUNAS II ACAD-CSIRT\" style=\"max-width: 100%; height: auto; border: 1px solid rgba(255, 255, 255, 0.12);\">\n    </div>\n\n    <p>Yang Terhormat Bpk/Ibu/Sdr. :</p>\n    <ol style=\"margin-bottom: 20px;\">\n        <li><strong>Rektor/Ketua/Direktur Pimpinan Perguruan Tinggi</strong></li>\n        <li><strong>Direktur/Kepala Divisi/Kepala Bagian/Kepala Pusat IT</strong> di seluruh tanah air.</li>\n    </ol>\n\n    <p>Dengan ini kami mengundang dengan hormat Bpk/Ibu/Sdr. untuk menghadiri Kegiatan <strong>Musyawarah Nasional (MUNAS) II ACAD-CSIRT 2022</strong> yang akan diselenggarakan pada :</p>\n\n    <div style=\"margin: 20px 0; padding-left: 20px; border-left: 3px solid #E06341;\">\n        <p style=\"margin: 5px 0;\">📆 <strong>SABTU, 29 OKTOBER 2022</strong></p>\n        <p style=\"margin: 5px 0;\">🏢 <strong>Gedung B lantai 2, Universitas Kristen Maranatha</strong><br>\n        Jl. Prof. drg.Suria Sumantri no. 65 Bandung, Jawa Barat.</p>\n    </div>\n\n    <p style=\"margin-top: 25px;\">\n        <strong>Link Pendaftaran :</strong><br>\n        <a href=\"https://ngamp.us/munasacadcsirt\" style=\"text-decoration: underline;\">https://ngamp.us/munasacadcsirt</a>\n    </p>\n\n    <p><strong>Informasi dapat menghubungi Sekretariat Panitia :</strong></p>\n    <ul style=\"list-style-type: none; padding-left: 0;\">\n        <li>1. Agatha Diana Roswanti (085388889862)</li>\n        <li>2. Julaiha Probo Anggraini (082121708023)</li>\n    </ul>\n\n    <p><strong>Registrasi :</strong> 01 Oktober s.d 22 Oktober 2022.</p>\n\n    <div style=\"margin-top: 40px;\">\n        <p>Salam Hangat,<br>\n        <strong>Panitia MUNAS II ACAD-CSIRT.</strong></p>\n    </div>\n\n</div>\n\n\n\n<p class=\"wp-block-paragraph\"></p>\n"
      },
      en: {
        title: "MUNAS II ACAD-CSIRT 2022 National Congress",
        excerpt: "Official invitation to University Rectors, Deans, and IT Directors across Indonesia to attend the 2nd ACAD-CSIRT National Congress (MUNAS II) at Maranatha Christian University Bandung.",
        category: "Consortium News",
        date: "February 15, 2026",
        author: "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        content: "\n<div style=\"max-width: 800px; margin: auto; line-height: 1.6;\">\n    <div style=\"text-align: center; margin-bottom: 30px;\">\n        <img decoding=\"async\" src=\"/wp-content/uploads/acadcsirt/news-munas-poster.jpg\" alt=\"Poster MUNAS II ACAD-CSIRT\" style=\"max-width: 100%; height: auto; border: 1px solid rgba(255, 255, 255, 0.12);\">\n    </div>\n\n    <p>Dear Respected Leaders:</p>\n    <ol style=\"margin-bottom: 20px;\">\n        <li><strong>University Rectors / Institute Chairpersons / Polytechnic Directors</strong></li>\n        <li><strong>IT Center Directors, Division Heads, and Cybersecurity Leads across Indonesia</strong></li>\n    </ol>\n\n    <p>We cordially invite you to attend the <strong>2nd National Congress (MUNAS II) of ACAD-CSIRT</strong> convened on:</p>\n\n    <div style=\"margin: 20px 0; padding-left: 20px; border-left: 3px solid #E06341;\">\n        <p style=\"margin: 5px 0;\">📆 <strong>Saturday, October 29</strong></p>\n        <p style=\"margin: 5px 0;\">🏢 <strong>Building B, 2nd Floor, Maranatha Christian University</strong><br>\n        Jl. Prof. drg. Suria Sumantri No. 65, Bandung, West Java.</p>\n    </div>\n\n    <p style=\"margin-top: 25px;\">\n        <strong>Official Registration Portal:</strong><br>\n        <a href=\"https://ngamp.us/munasacadcsirt\" target=\"_blank\" rel=\"noopener\" style=\"text-decoration: underline;\">https://ngamp.us/munasacadcsirt</a>\n    </p>\n\n    <div style=\"margin-top: 40px;\">\n        <p>Warm Regards,<br>\n        <strong>MUNAS II ACAD-CSIRT Organizing Committee</strong></p>\n    </div>\n</div>\n"
      }
    },
    "post-93": {
      image: "news-munas-maranatha.jpg",
      matches: ["post-93", "4097", "munas-ii-acad-csirt-2022", "universitas kristen maranatha"],
      id: {
        title: "Munas II ACAD-CSIRT 2022 Universitas Kristen Maranatha",
        excerpt: "29 Oktober 2022 merupakan hari bersejarah bagi ACAD-CSIRT dengan terselenggaranya Munas ke-2 di UK Maranatha Bandung, dihadiri 300 delegasi dari 74 perguruan tinggi dan memilih Prof. Richardus Eko Indrajit sebagai Ketua Umum.",
        category: "Warta Konsorsium",
        date: "15 Februari 2026",
        author: "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        content: "\n<div style=\"max-width: 850px; margin: auto; font-family: sans-serif; line-height: 1.6; padding: 10px;\">\n    <div style=\"margin-bottom: 30px; text-align: justify;\">\n        <p>29 Oktober 2022 merupakan hari berserajarah bagi ACAD-CSIRT. Sudah 11 tahun organisasi ACAD-CSIRT akhirnya melaksanakan Munas yang ke-2. Munas ke-2 diadakan di Universitas Kristen Maranatha Bandung dengan jumlah peserta 300 orang yang terdiri dari 74 perguruan tinggi di seluruh Indonesia. Tema Munas ke-2 kali ini adalah <strong>&#8220;Building National Academy- CSIRT in the Challenging Times&#8221;</strong>.</p>\n    </div>\n\n    <div style=\"margin-bottom: 30px; text-align: center; background: rgba(255, 255, 255, 0.04); padding: 10px; border: 1px solid rgba(255, 255, 255, 0.12);\">\n        <div style=\"position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden;\">\n            <iframe src=\"https://www.youtube.com/embed/UHy13Xt6mFY\" style=\"position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0;\" allowfullscreen></iframe>\n        </div>\n        <p style=\"font-size: 12px; margin-top: 5px; font-style: italic;\">Liputan Kompas TV: Persiapan Akademisi Indonesia Lawan Serangan Siber</p>\n    </div>\n\n    <div style=\"margin-bottom: 30px; text-align: center;\">\n        <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/IMG_1027.jpg\" style=\"max-width: 100%; height: auto; border: 1px solid rgba(255, 255, 255, 0.12);\">\n    </div>\n\n    <div style=\"margin-bottom: 30px;\">\n        <p>Munas ke-2 ACAD-CSIRT berkesempatan menampilkan pembicara-pembicara dari Indonesia dan juga dari luar Indonesia, seperti :</p>\n        <ol style=\"padding-left: 20px;\">\n            <li><strong>Mochamad Ridwan Kamil, S.T. ,M.U.D.</strong> (Gubernur Provinsi Jawa Barat) – <em>“Toward stronger National CSIRT”</em></li>\n            <li><strong>Letnan Jenderal TNI (Purn) Hinsa Siburian</strong> (Kepala Badan Siber dan Sandi Negara) – <em>“Building Academic-CSIRT Prepare Together Response Stronger”</em></li>\n            <li><strong>Muhamad Hasan Chabibie, S.T., M.Si.</strong> (Kepala Pusdatin Kemendikbudristek) – <em>“CSIRT Good Governance in Higher Educational Sector”</em></li>\n            <li><strong>Prof. Dr. Ir. Richardus Eko Indrajit, M.Sc., MBA., MA., M.Phil., M.Si.</strong> (Rektor Universitas Pradita) – <em>“National Acad-CSIRT Road Map”</em></li>\n            <li><strong>Adli Wahid, B.Comm., M.Sc. Comp</strong> (APNIC) – <em>“Building CSIRT Community in Asia Pacific”</em></li>\n            <li><strong>Mr. Kamata</strong> (Organisasi FS-ISAC) – <em>“CSIRT Community : Japan’s Experience”</em></li>\n            <li><strong>Dr. Ika Mardiah, M.Si.</strong> (Kepala Diskominfo Jawa Barat) – <em>“Equipping people to improve CSIRT capability”</em></li>\n            <li><strong>M. Samsuri, S.Pd., MT</strong> (Kepala LLDikti Wilayah IV) – <em>“Building bridges in National Academy CSIRT collaboration to support MBKM Program”</em></li>\n            <li><strong>Amien Harisen Rosyandino, M.Kom</strong> (Praktisi) – <em>“Building People’s Competency in Acad-CSIRT”</em></li>\n        </ol>\n    </div>\n\n    <div style=\"margin-bottom: 30px; text-align: center;\">\n        <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/IMG_7493-scaled.jpg\" style=\"max-width: 100%; height: auto; border: 1px solid rgba(255, 255, 255, 0.12);\">\n    </div>\n\n    <div style=\"margin-bottom: 30px; text-align: justify;\">\n        <p>Agenda utama dalam Munas ke-2 ACAD-CSIRT adalah pemilihan ketua umum yang akan bertugas selama 4 tahun (2022-2026). Seluruh peserta Munas ACAD-CSIRT sepakat untuk menunjuk <strong>Prof. Dr. Ir. Richardus Eko Indrajit, M.Sc., MBA., MA., M.Phil., M.Si.</strong> sebagai Ketua Umum ACAD-CSIRT periode 2022-2026. Selanjutnya Ketua Umum diamanatkan untuk membentuk kepengurusan dalam waktu 30 hari ke depan.</p>\n    </div>\n\n    <div style=\"margin-bottom: 30px; text-align: center;\">\n        <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/IMG_0994-scaled.jpeg\" style=\"max-width: 100%; height: auto; border: 1px solid rgba(255, 255, 255, 0.12);\">\n    </div>\n\n    <div style=\"margin-bottom: 40px; text-align: center; border-top: 1px solid rgba(255, 255, 255, 0.1); padding-top: 20px;\">\n        <p>Kami panitia mengucapkan terima kasih kepada pihak-pihak yang mendukung terselenggaranya acara ini. Sampai bertemu pada acara ACAD-CSIRT berikutnya.</p>\n    </div>\n\n    <div style=\"background: rgba(255, 255, 255, 0.04); padding: 15px; border-left: 4px solid #E06341;\">\n        <p style=\"margin: 0; font-weight: bold;\">Liputan berita kegiatan :</p>\n        <a href=\"https://jabar.tribunnews.com/2022/10/29/acad-csirt-gelar-seminar-nasional-dan-munas-di-kampus-universitas-kristen-maranatha\" target=\"_blank\" style=\"color: #004085; text-decoration: underline;\">\n            Baca selengkapnya di TribunNews Jabar\n        </a>\n    </div>\n\n</div>\n\n\n\n<p class=\"wp-block-paragraph\"></p>\n"
      },
      en: {
        title: "Munas II ACAD-CSIRT 2022 at Maranatha Christian University",
        excerpt: "October 29, 2022 marked a historic day as ACAD-CSIRT held its 2nd National Congress at UK Maranatha Bandung with 300 delegates from 74 universities, electing Prof. Richardus Eko Indrajit as Chairman.",
        category: "Consortium News",
        date: "February 15, 2026",
        author: "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        content: "\n<div style=\"max-width: 850px; margin: auto; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; line-height: 1.8; padding: 10px;\">\n\n    <div style=\"text-align: justify; margin-bottom: 30px;\">\n        <p>October 29, 2022 marked a historic milestone for ACAD-CSIRT. After 11 years, the organization finally held its 2nd National Congress (Munas). The 2nd Munas took place at Maranatha Christian University Bandung, attended by 300 delegates representing 74 universities across Indonesia. The theme of this 2nd Munas was <strong>\"Building National Academy–CSIRT in the Challenging Times\"</strong>.</p>\n    </div>\n\n    <div style=\"margin-bottom: 30px; text-align: center; background: rgba(255, 255, 255, 0.04); padding: 10px; border: 1px solid rgba(255, 255, 255, 0.12);\">\n        <div style=\"position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden;\">\n            <iframe src=\"https://www.youtube.com/embed/UHy13Xt6mFY\" style=\"position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0;\" allowfullscreen></iframe>\n        </div>\n        <p style=\"font-size: 12px; margin-top: 5px; font-style: italic;\">Kompas TV Coverage: Indonesian Academics Prepare Against Cyber Attacks</p>\n    </div>\n\n    <div style=\"margin-bottom: 30px; text-align: center;\">\n        <img decoding=\"async\" src=\"/wp-content/uploads/acadcsirt/cached/IMG_1027.jpg\" style=\"max-width: 100%; height: auto; border: 1px solid rgba(255, 255, 255, 0.12);\">\n    </div>\n\n    <div style=\"margin-bottom: 30px;\">\n        <p>MUNAS II featured distinguished keynote speakers from national and international institutions:</p>\n        <ol style=\"padding-left: 20px;\">\n            <li><strong>Mochamad Ridwan Kamil, S.T., M.U.D.</strong> (Governor of West Java) – <em>“Toward Stronger National CSIRT”</em></li>\n            <li><strong>Lt. Gen. TNI (Ret.) Hinsa Siburian</strong> (Head of BSSN) – <em>“Building Academic-CSIRT: Prepare Together, Respond Stronger”</em></li>\n            <li><strong>Muhamad Hasan Chabibie, S.T., M.Si.</strong> (Head of Pusdatin Kemendikbudristek) – <em>“CSIRT Good Governance in Higher Education”</em></li>\n            <li><strong>Prof. Dr. Ir. Richardus Eko Indrajit, M.Sc., MBA., MA., M.Phil., M.Si.</strong> (Rector of Pradita University) – <em>“National Acad-CSIRT Roadmap”</em></li>\n            <li><strong>Adli Wahid, B.Comm., M.Sc. Comp</strong> (APNIC) – <em>“Building CSIRT Community in Asia Pacific”</em></li>\n            <li><strong>Mr. Kamata</strong> (FS-ISAC Organization) – <em>“CSIRT Community: Japan’s Experience”</em></li>\n            <li><strong>Dr. Ika Mardiah, M.Si.</strong> (Head of West Java Diskominfo) – <em>“Equipping people to improve CSIRT capability”</em></li>\n            <li><strong>M. Samsuri, S.Pd., MT</strong> (Head of LLDikti Region IV) – <em>“Building bridges in National Academy CSIRT collaboration to support MBKM Program”</em></li>\n            <li><strong>Amien Harisen Rosyandino, M.Kom</strong> (Practitioner) – <em>“Building People’s Competency in Acad-CSIRT”</em></li>\n        </ol>\n    </div>\n\n    <div style=\"margin-bottom: 30px; text-align: center;\">\n        <img decoding=\"async\" src=\"/wp-content/uploads/acadcsirt/cached/IMG_7493-scaled.jpg\" style=\"max-width: 100%; height: auto; border: 1px solid rgba(255, 255, 255, 0.12);\">\n    </div>\n\n    <div style=\"margin-bottom: 30px; text-align: justify;\">\n        <p>The core resolution of the 2nd ACAD-CSIRT National Congress was the election of the General Chairman, who will serve for a 4-year term (2022–2026). All congress delegates unanimously agreed to appoint <strong>Prof. Dr. Ir. Richardus Eko Indrajit, M.Sc., MBA., MA., M.Phil., M.Si.</strong> as ACAD-CSIRT General Chairman for the 2022–2026 period. The newly elected Chairman was subsequently mandated to form the management board within 30 days.</p>\n    </div>\n\n    <div style=\"margin-bottom: 30px; text-align: center;\">\n        <img decoding=\"async\" src=\"/wp-content/uploads/acadcsirt/cached/IMG_0994-scaled.jpeg\" style=\"max-width: 100%; height: auto; border: 1px solid rgba(255, 255, 255, 0.12);\">\n    </div>\n\n    <div style=\"margin-bottom: 40px; text-align: center; border-top: 1px solid rgba(255, 255, 255, 0.1); padding-top: 20px;\">\n        <p>The organizing committee extends its sincere gratitude to all parties who supported the successful organization of this event. We look forward to seeing you at the next ACAD-CSIRT event.</p>\n    </div>\n\n    <div style=\"background: rgba(255, 255, 255, 0.04); padding: 15px; border-left: 4px solid #E06341;\">\n        <p style=\"margin: 0; font-weight: bold;\">Media Coverage:</p>\n        <a href=\"https://jabar.tribunnews.com/2022/10/29/acad-csirt-gelar-seminar-nasional-dan-munas-di-kampus-universitas-kristen-maranatha\" target=\"_blank\" style=\"color: #38BDF8; text-decoration: underline;\">\n            Read full coverage on TribunNews Jabar\n        </a>\n    </div>\n\n</div>\n"
      }
    },
    "post-85": {
      image: "news-pengurus-sk.jpg",
      matches: ["post-85", "4098", "susunan-kepengurusan-acad-csirt-periode-2022-2026", "susunan kepengurusan"],
      id: {
        title: "Susunan Kepengurusan ACAD-CSIRT Periode 2022-2026",
        excerpt: "Surat Keputusan resmi susunan Dewan Pengurus ACAD-CSIRT Indonesia periode 2022-2026 di bawah kepemimpinan Ketua Umum Prof. Dr. Ir. Richardus Eko Indrajit dan Chief of Operation Dr. Ir. Charles Lim.",
        category: "Warta Konsorsium",
        date: "15 Februari 2026",
        author: "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        content: "<div class=\"wp-block-image\">\n<figure class=\"aligncenter size-large\"><img loading=\"lazy\" decoding=\"async\" width=\"1024\" height=\"657\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/15-1-1024x657.jpg\" alt=\"\" class=\"wp-image-86\" srcset=\"https://acad-csirt.org/wp-content/uploads/2026/02/15-1-1024x657.jpg 1024w, https://acad-csirt.org/wp-content/uploads/2026/02/15-1-300x192.jpg 300w, https://acad-csirt.org/wp-content/uploads/2026/02/15-1-768x493.jpg 768w, https://acad-csirt.org/wp-content/uploads/2026/02/15-1-1536x985.jpg 1536w, https://acad-csirt.org/wp-content/uploads/2026/02/15-1-2048x1314.jpg 2048w\" sizes=\"auto, (max-width: 1024px) 100vw, 1024px\" /></figure>\n</div>\n\n\n<div style=\"max-width: 800px; margin: auto; font-family: sans-serif; line-height: 1.5; \">\n    <div style=\"margin-bottom: 20px;\">\n        <p><strong>Chairman :</strong><br>\n        Prof. Dr. Ir. Richardus Eko Indrajit, M.Sc., MBA., MA., M.Phil., M.Si.</p>\n\n        <p><strong>Chief of Operation :</strong><br>\n        Dr. Ir. Charles Lim, BSc., MSc., CCSE, CTIA, CHFI, EDRP, ECSA, ECSP, ECIH, CEH, CE.</p>\n\n        <p><strong>Chief of Organisation :</strong><br>\n        Solikin, S.Si., M.T.</p>\n    </div>\n\n    <table style=\"width: 100%; border-collapse: collapse; margin-bottom: 30px;\">\n        <tbody>\n            <tr>\n                <td colspan=\"2\" style=\"padding: 10px 0; border-bottom: 1px solid rgba(255, 255, 255, 0.15);\"><strong>1. Deputy Chief of Organisation :</strong></td>\n            </tr>\n            <tr>\n                <td style=\"padding: 8px 0 8px 20px; width: 40%; vertical-align: top;\">a) Deputy 1 (Secretary Generale)</td>\n                <td style=\"padding: 8px 0;\">: Muhammad Ainur Rony, S.Kom, M.T.I.</td>\n            </tr>\n            <tr>\n                <td style=\"padding: 8px 0 8px 20px; vertical-align: top;\">b) Deputy 2 (Financial)</td>\n                <td style=\"padding: 8px 0;\">: Prof. Dwiza Riana, S.Si., M.M., M.Kom</td>\n            </tr>\n            <tr>\n                <td style=\"padding: 8px 0 8px 20px; vertical-align: top;\">c) Deputy 3 (General Deputy)</td>\n                <td style=\"padding: 8px 0;\">: Djoni Setiawan K., S.T., M.T.</td>\n            </tr>\n            <tr>\n                <td colspan=\"2\" style=\"padding: 20px 0 10px 0; border-bottom: 1px solid rgba(255, 255, 255, 0.15);\"><strong>2. Deputy Chief of Operation :</strong></td>\n            </tr>\n            <tr>\n                <td style=\"padding: 8px 0 8px 20px; vertical-align: top;\">a) Deputy 1 (Collaboration, IR Team Operation, Curriculum Lead)</td>\n                <td style=\"padding: 8px 0;\">: M. Izman Herdiansyah, S.T., M.M., Ph.D.</td>\n            </tr>\n            <tr>\n                <td style=\"padding: 8px 0 8px 20px; vertical-align: top;\">b) Deputy 2 (Competency Development, Curriculum co-lead)</td>\n                <td style=\"padding: 8px 0;\">: Dr. Baskoro Adi P., S.Kom., M.Kom.</td>\n            </tr>\n            <tr>\n                <td style=\"padding: 8px 0 8px 20px; vertical-align: top;\">c) Deputy 3 (Cooperation &#038; Public Relation)</td>\n                <td style=\"padding: 8px 0;\">: Dr. Nina Kurnia Hikmawati, S.E., M.M.</td>\n            </tr>\n        </tbody>\n    </table>\n\n    <div style=\"border-top: 1px solid rgba(255, 255, 255, 0.15); padding-top: 20px; text-align: center;\">\n        <a href=\"https://drive.google.com/file/d/1Jh8aofr7Hv7NTC-b27qaUrOBfi2Y_R40/view?usp=sharing\" target=\"_blank\" style=\"font-weight: bold; text-decoration: underline;\">\n            Download File SK Kepengurusan\n        </a>\n    </div>\n\n</div>\n"
      },
      en: {
        title: "ACAD-CSIRT Board of Leadership (2022-2026 Term)",
        excerpt: "Official organizational decree and leadership board of ACAD-CSIRT Indonesia for 2022-2026, led by Chairman Prof. Dr. Ir. Richardus Eko Indrajit and Chief of Operation Dr. Ir. Charles Lim.",
        category: "Consortium News",
        date: "February 15, 2026",
        author: "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        content: "\n<div class=\"wp-block-image\">\n<figure class=\"aligncenter size-large\"><img loading=\"lazy\" decoding=\"async\" width=\"1024\" height=\"657\" src=\"/wp-content/uploads/acadcsirt/cached/15-1-1024x657.jpg\" alt=\"ACAD-CSIRT Leadership Decree\" class=\"wp-image-86\" sizes=\"auto, (max-width: 1024px) 100vw, 1024px\" /></figure>\n</div>\n\n<div style=\"max-width: 800px; margin: auto; font-family: sans-serif; line-height: 1.5;\">\n    <div style=\"margin-bottom: 20px;\">\n        <p><strong>Chairman:</strong><br>\n        Prof. Dr. Ir. Richardus Eko Indrajit, M.Sc., MBA., MA., M.Phil., M.Si.</p>\n\n        <p><strong>Chief of Operation:</strong><br>\n        Dr. Ir. Charles Lim, BSc., MSc., CCSE, CTIA, CHFI, EDRP, ECSA, ECSP, ECIH, CEH, CE.</p>\n\n        <p><strong>Chief of Organisation:</strong><br>\n        Solikin, S.Si., M.T.</p>\n    </div>\n\n    <table style=\"width: 100%; border-collapse: collapse; margin-bottom: 30px;\">\n        <tbody>\n            <tr>\n                <td colspan=\"2\" style=\"padding: 10px 0; border-bottom: 1px solid rgba(255, 255, 255, 0.15);\"><strong>1. Deputy Chief of Organisation:</strong></td>\n            </tr>\n            <tr>\n                <td style=\"padding: 8px 0 8px 20px; width: 40%; vertical-align: top;\">a) Deputy 1 (Secretary General)</td>\n                <td style=\"padding: 8px 0;\">: Muhammad Ainur Rony, S.Kom, M.T.I.</td>\n            </tr>\n            <tr>\n                <td style=\"padding: 8px 0 8px 20px; vertical-align: top;\">b) Deputy 2 (Finance)</td>\n                <td style=\"padding: 8px 0;\">: Prof. Dwiza Riana, S.Si., M.M., M.Kom</td>\n            </tr>\n            <tr>\n                <td style=\"padding: 8px 0 8px 20px; vertical-align: top;\">c) Deputy 3 (General Affairs)</td>\n                <td style=\"padding: 8px 0;\">: Djoni Setiawan K., S.T., M.T.</td>\n            </tr>\n            <tr>\n                <td colspan=\"2\" style=\"padding: 20px 0 10px 0; border-bottom: 1px solid rgba(255, 255, 255, 0.15);\"><strong>2. Deputy Chief of Operation:</strong></td>\n            </tr>\n            <tr>\n                <td style=\"padding: 8px 0 8px 20px; vertical-align: top;\">a) Deputy 1 (Collaboration, IR Operations & Curriculum Lead)</td>\n                <td style=\"padding: 8px 0;\">: M. Izman Herdiansyah, S.T., M.M., Ph.D.</td>\n            </tr>\n            <tr>\n                <td style=\"padding: 8px 0 8px 20px; vertical-align: top;\">b) Deputy 2 (Competency Development & Curriculum co-lead)</td>\n                <td style=\"padding: 8px 0;\">: Dr. Baskoro Adi P., S.Kom., M.Kom.</td>\n            </tr>\n            <tr>\n                <td style=\"padding: 8px 0 8px 20px; vertical-align: top;\">c) Deputy 3 (Cooperation & Public Relations)</td>\n                <td style=\"padding: 8px 0;\">: Dr. Nina Kurnia Hikmawati, S.E., M.M.</td>\n            </tr>\n        </tbody>\n    </table>\n\n    <div style=\"border-top: 1px solid rgba(255, 255, 255, 0.15); padding-top: 20px; text-align: center;\">\n        <a href=\"https://drive.google.com/file/d/1Jh8aofr7Hv7NTC-b27qaUrOBfi2Y_R40/view?usp=sharing\" target=\"_blank\" style=\"font-weight: bold; text-decoration: underline; color: #38BDF8;\">\n            Download File SK Kepengurusan\n        </a>\n    </div>\n\n</div>\n"
      }
    },
    "post-71": {
      image: "news-kampus-bahaya-siber.jpg",
      matches: ["post-71", "4099", "kampus-dalam-bahaya-siber", "kampus dalam bahaya"],
      id: {
        title: "Kampus dalam Bahaya Siber",
        excerpt: "Kegiatan ACAD-CSIRT pada tanggal 20 Juni 2024 bertempat di Ebenezer Building mengusung tema “Kampus dalam Bahaya Siber”. Acara ini juga menjadi momentum penting bagi pembentukan komunitas kolaboratif CSIRT Jabodetabek.",
        category: "Warta Konsorsium",
        date: "14 Februari 2026",
        author: "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        content: "\n<div style=\"max-width: 800px; margin: auto; font-family: sans-serif; line-height: 1.6; \">\n\n    <div style=\"text-align: center; margin-bottom: 30px;\">\n        <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-19-at-00.22.32-1.jpeg\" alt=\"Poster Kampus dalam Bahaya Siber\" style=\"max-width: 400px; width: 100%; height: auto; border: 1px solid rgba(255, 255, 255, 0.12); padding: 5px;\">\n    </div>\n\n    <div style=\"margin-bottom: 40px; text-align: justify;\">\n        <p>Kegiatan ACAD-CSIRT pada tanggal <strong>20 Juni 2024</strong> bertempat di <strong>Ebenezer Building</strong> mengusung tema &#8220;Kampus dalam Bahaya Siber&#8221;.</p>\n        <p>Acara ini juga menjadi momentum penting bagi pembentukan <strong>komunitas kolaboratif Tim Tanggap Insiden Siber</strong> khusus untuk perguruan tinggi di wilayah JABODETABEK. Inisiatif ini diharapkan dapat memperkuat pertahanan siber kolektif di lingkungan akademisi.</p>\n    </div>\n\n    <div style=\"display: grid; grid-template-columns: 1fr 1fr; gap: 15px;\">\n        \n        <div style=\"border: 1px solid rgba(255, 255, 255, 0.12); padding: 5px; height: 250px;\">\n            <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-20-at-21.57.23-1-1.jpeg\" alt=\"Kegiatan 1\" style=\"width: 100%; height: 100%; object-fit: cover; display: block;\">\n        </div>\n\n        <div style=\"border: 1px solid rgba(255, 255, 255, 0.12); padding: 5px; height: 250px;\">\n            <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-20-at-21.57.22-1-1.jpeg\" alt=\"Kegiatan 2\" style=\"width: 100%; height: 100%; object-fit: cover; display: block;\">\n        </div>\n\n        <div style=\"border: 1px solid rgba(255, 255, 255, 0.12); padding: 5px; height: 250px;\">\n            <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-20-at-21.57.22-2-1.jpeg\" alt=\"Kegiatan 3\" style=\"width: 100%; height: 100%; object-fit: cover; display: block;\">\n        </div>\n\n        <div style=\"border: 1px solid rgba(255, 255, 255, 0.12); padding: 5px; height: 250px;\">\n            <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-20-at-21.57.23-1-1.jpeg\" alt=\"Kegiatan 4\" style=\"width: 100%; height: 100%; object-fit: cover; display: block;\">\n        </div>\n\n    </div>\n\n    <p style=\"font-size: 12px; font-style: italic; margin-top: 15px; text-align: center;\">\n        Dokumentasi kegiatan pembentukan komunitas kolaboratif CSIRT wilayah JABODETABEK.\n    </p>\n\n</div>\n\n\n\n<p class=\"wp-block-paragraph\"></p>\n"
      },
      en: {
        title: "Campuses in Cyber Danger: Threat Landscape",
        excerpt: "ACAD-CSIRT seminar on June 20, 2024 at Ebenezer Building addressing campus cyber risks, driving collaborative CSIRT community formation among universities in Greater Jakarta.",
        category: "Consortium News",
        date: "February 14, 2026",
        author: "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        content: "\n<div style=\"max-width: 800px; margin: auto; font-family: sans-serif; line-height: 1.6;\">\n\n    <div style=\"text-align: center; margin-bottom: 30px;\">\n        <img decoding=\"async\" src=\"/wp-content/uploads/acadcsirt/cached/WhatsApp-Image-2024-06-19-at-00.22.32-1.jpeg\" alt=\"Poster Campuses in Cyber Danger\" style=\"max-width: 400px; width: 100%; height: auto; border: 1px solid rgba(255, 255, 255, 0.12); padding: 5px;\">\n    </div>\n\n    <div style=\"margin-bottom: 40px; text-align: justify;\">\n        <p>The ACAD-CSIRT event on <strong>June 20, 2024</strong> held at the <strong>Ebenezer Building</strong> carried the theme <strong>“Campuses in Cyber Danger”</strong>.</p>\n        <p>This event also served as an important milestone for the formation of a <strong>Collaborative Computer Security Incident Response Team (CSIRT) community</strong> specifically for higher education institutions in the Greater Jakarta (JABODETABEK) region. This initiative is expected to strengthen collective cyber defense across the academic sector.</p>\n    </div>\n\n    <div style=\"display: grid; grid-template-columns: 1fr 1fr; gap: 15px;\">\n        \n        <div style=\"border: 1px solid rgba(255, 255, 255, 0.12); padding: 5px; height: 250px;\">\n            <img decoding=\"async\" src=\"/wp-content/uploads/acadcsirt/cached/WhatsApp-Image-2024-06-20-at-21.57.23-1-1.jpeg\" alt=\"Activity 1\" style=\"width: 100%; height: 100%; object-fit: cover; display: block;\">\n        </div>\n\n        <div style=\"border: 1px solid rgba(255, 255, 255, 0.12); padding: 5px; height: 250px;\">\n            <img decoding=\"async\" src=\"/wp-content/uploads/acadcsirt/news-kampus-bahaya-siber.jpg\" alt=\"Activity 2\" style=\"width: 100%; height: 100%; object-fit: cover; display: block;\">\n        </div>\n\n        <div style=\"border: 1px solid rgba(255, 255, 255, 0.12); padding: 5px; height: 250px;\">\n            <img decoding=\"async\" src=\"/wp-content/uploads/acadcsirt/cached/WhatsApp-Image-2024-06-20-at-21.57.22-2-1.jpeg\" alt=\"Activity 3\" style=\"width: 100%; height: 100%; object-fit: cover; display: block;\">\n        </div>\n\n        <div style=\"border: 1px solid rgba(255, 255, 255, 0.12); padding: 5px; height: 250px;\">\n            <img decoding=\"async\" src=\"/wp-content/uploads/acadcsirt/cached/WhatsApp-Image-2024-06-20-at-21.57.23-1-1.jpeg\" alt=\"Activity 4\" style=\"width: 100%; height: 100%; object-fit: cover; display: block;\">\n        </div>\n\n    </div>\n\n    <p style=\"font-size: 12px; font-style: italic; margin-top: 15px; text-align: center;\">\n        Documentation of the collaborative CSIRT community formation event in the Greater Jakarta (JABODETABEK) region.\n    </p>\n\n</div>\n"
      }
    },
    "post-12": {
      image: "kegiatan-sambutan-pimpinan.png",
      matches: ["post-12", "4100", "breakthrough-quantum-computing", "quantum error correction", "koreksi kesalahan kuantum"],
      id: {
        title: "Tim Riset Raih Terobosan Kunci dalam Koreksi Kesalahan Kuantum",
        excerpt: "Tim riset komputasi kuantum mendemonstrasikan teknik koreksi kesalahan mutakhir yang membuka jalan bagi komputer kuantum praktis dan kriptografi pasca-kuantum.",
        category: "Riset & Inovasi",
        date: "15 Desember 2025",
        author: "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        content: "<p class=\"lead-text\">Tim riset komputasi kuantum ACAD-CSIRT dan mitra akademisi berhasil mendemonstrasikan teknik koreksi kesalahan (quantum error correction) mutakhir yang membuka jalan bagi komputer kuantum praktis dan penguatan kriptografi pasca-kuantum (PQC) nasional.</p><p>Terobosan ini menguji stabilitas qubit logis terhadap derau kuantum (quantum decoherence) pada lingkungan simulasi komputasi tinggi, memastikan data enkripsi masa depan tetap terlindungi dari ancaman dekripsi komputasi kuantum.</p>"
      },
      en: {
        title: "Research Team Achieves Breakthrough in Quantum Error Correction",
        excerpt: "Our quantum computing team has demonstrated a novel error correction technique that could pave the way for practical quantum computers.",
        category: "Research & Innovation",
        date: "December 15, 2025",
        author: "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        content: "<p class=\"lead-text\">Our quantum computing research team has demonstrated a novel quantum error correction technique that paves the way for practical quantum computers and national post-quantum cryptography (PQC) readiness.</p><p>This breakthrough tests logical qubit stability against quantum noise (decoherence) in high-performance computing environments, ensuring that academic cryptographic archives remain secure against future quantum decryption threats.</p>"
      }
    },
    "post-13": {
      image: "kegiatan-soc-dashboard.png",
      matches: ["post-13", "4101", "ai-edge-devices", "edge devices", "perangkat edge"],
      id: {
        title: "Framework AI Baru Memungkinkan Pemrosesan Real-Time pada Perangkat Edge",
        excerpt: "Peneliti mengembangkan arsitektur jaringan saraf tiruan ringan yang menghadirkan kapabilitas kecerdasan buatan adaptif pada ponsel pintar dan perangkat IoT kampus.",
        category: "Teknologi & SOC",
        date: "28 November 2025",
        author: "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        content: "<p class=\"lead-text\">Para peneliti di konsorsium ACAD-CSIRT mengembangkan arsitektur jaringan saraf tiruan ringan yang menghadirkan kapabilitas kecerdasan buatan pemrosesan real-time pada ponsel cerdas, sensor IoT kampus, dan perangkat edge pertahanan perimeter.</p><p>Arsitektur kompresi model deep learning ini memangkas konsumsi daya hingga 65% tanpa mengorbankan akurasi deteksi ancaman malware dan anomali jaringan lokal.</p>"
      },
      en: {
        title: "New AI Framework Enables Real-Time Processing on Edge Devices",
        excerpt: "Researchers develop lightweight neural architectures that bring powerful AI capabilities to smartphones and IoT devices.",
        category: "Technology & SOC",
        date: "November 28, 2025",
        author: "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        content: "<p class=\"lead-text\">Consortium researchers have developed lightweight neural network architectures that bring real-time artificial intelligence processing to smartphones, campus IoT sensors, and network perimeter edge defenses.</p><p>This deep learning compression framework reduces power consumption by 65% while maintaining exceptional detection accuracy for local malware and network anomalies.</p>"
      }
    },
    "post-14": {
      image: "kegiatan-summit-delegates.png",
      matches: ["post-14", "4102", "ipv6-security-report", "ipv6 security", "laporan keamanan ipv6"],
      id: {
        title: "Laporan Keamanan IPv6 Diterbitkan Melalui Kolaborasi Bersama APJII",
        excerpt: "Analisis komprehensif mengenai keamanan jaringan IPv6 pada ISP dan infrastruktur akademik Indonesia menyajikan wawasan serta rekomendasi mitigasi krusial.",
        category: "Publikasi Ilmiah",
        date: "15 Oktober 2024",
        author: "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        content: "<p class=\"lead-text\">Laporan komprehensif keamanan jaringan IPv6 resmi diterbitkan melalui kolaborasi strategis antara ACAD-CSIRT dan Asosiasi Penyelenggara Jasa Internet Indonesia (APJII).</p><p>Laporan ini mengungkap profil adopsi dual-stack di lingkungan universitas dan penyedia jasa internet, menyoroti tantangan konfigurasi firewall IPv6, kebocoran rute BGP, dan rekomendasi standardisasi mitigasi ancaman generasi baru.</p>"
      },
      en: {
        title: "IPv6 Security Report Published in Collaboration with APJII",
        excerpt: "Comprehensive analysis of IPv6 network security across Indonesian ISPs reveals key insights and recommendations.",
        category: "Publication",
        date: "October 15, 2024",
        author: "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        content: "<p class=\"lead-text\">A comprehensive IPv6 network security report has been published through a strategic collaboration between ACAD-CSIRT and the Association of Indonesian Internet Service Providers (APJII).</p><p>The publication examines dual-stack adoption across university campuses and ISPs, analyzing IPv6 firewall configuration challenges, BGP route leaks, and providing actionable defense recommendations.</p>"
      }
    },
    "post-15": {
      image: "kegiatan-soc-lab.png",
      matches: ["post-15", "4103", "honeypot-conference", "international honeypot conference", "konferensi honeypot internasional"],
      id: {
        title: "ACAD-CSIRT Paparkan Riset Sensor pada Konferensi Honeypot Internasional",
        excerpt: "Tim peneliti memaparkan temuan terbaru mengenai penyebaran sensor honeypot canggih pada Konferensi Riset Honeypot Internasional tahunan.",
        category: "Event & Konferensi",
        date: "20 September 2024",
        author: "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        content: "<p class=\"lead-text\">Delegasi peneliti ACAD-CSIRT memaparkan temuan empiris terbaru mengenai penyebaran sensor honeypot interaksi tinggi pada Konferensi Riset Honeypot Internasional tahunan.</p><p>Riset ini memaparkan analisis telemetri dari 120 sensor deception yang terpasang di subnet akademik perguruan tinggi se-Indonesia, memetakan taktik pemindaian otomatis botnet global dan serangan eksfiltrasi data jurnal.</p>"
      },
      en: {
        title: "ACADCSIRT Presents at International Honeypot Conference",
        excerpt: "Our team shared latest findings on advanced honeypot techniques at the annual International Honeypot Research Conference.",
        category: "Events & Conference",
        date: "September 20, 2024",
        author: "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        content: "<p class=\"lead-text\">ACAD-CSIRT research delegates presented latest empirical findings on high-interaction honeypot sensor deployment at the annual International Honeypot Research Conference.</p><p>The study shares telemetry gathered from over 120 deception sensors across Indonesian university subnets, mapping automated botnet scanning campaigns and scholarly journal exfiltration attempts.</p>"
      }
    },
    "post-16": {
      image: "kegiatan-sambutan-pimpinan.png",
      matches: ["post-16", "4104", "partnership-bssn", "partnership with bssn", "kemitraan strategis baru dengan bssn"],
      id: {
        title: "Kemitraan Strategis Baru dengan BSSN Perkuat Keamanan Siber Nasional",
        excerpt: "Kolaborasi strategis dengan Badan Siber dan Sandi Negara (BSSN) dalam memperkuat infrastruktur dan registrasi TTIS perguruan tinggi se-Indonesia.",
        category: "Kemitraan & BSSN",
        date: "10 Agustus 2024",
        author: "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        content: "<p class=\"lead-text\">ACAD-CSIRT menandatangani perjanjian kemitraan strategis baru bersama Badan Siber dan Sandi Negara (BSSN) guna mengakselerasi pembentukan dan pembinaan teknis Tim Tanggap Insiden Siber (TTIS/CSIRT) di sektor pendidikan tinggi Indonesia.</p><p>Melalui kerja sama ini, BSSN memberikan pendampingan sertifikasi Surat Tanda Registrasi (STR) resmi serta integrasi notifikasi peringatan dini ancaman nasional langsung ke seluruh kampus anggota konsorsium.</p>"
      },
      en: {
        title: "New Partnership with BSSN Strengthens National Cybersecurity",
        excerpt: "Strategic collaboration with the National Cyber and Crypto Agency to enhance Indonesia’s cybersecurity infrastructure.",
        category: "Partnership & BSSN",
        date: "August 10, 2024",
        author: "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        content: "<p class=\"lead-text\">ACAD-CSIRT has signed a strategic partnership agreement with the National Cyber and Crypto Agency (BSSN) to accelerate the formation and technical training of Computer Security Incident Response Teams across Indonesian higher education.</p><p>Under this partnership, BSSN provides guidance for official CSIRT registration certification (STR) and connects universities directly to national early warning cyber threat feeds.</p>"
      }
    },
    "post-17": {
      image: "kegiatan-soc-dashboard.png",
      matches: ["post-17", "4105", "soc-workshop", "soc best practices workshop", "workshop praktik terbaik soc"],
      id: {
        title: "Workshop Praktik Terbaik SOC Tarik Minat Para Pakar & Pimpinan Industri",
        excerpt: "Lebih dari 100 profesional keamanan siber menghadiri workshop komprehensif kami mengenai metodologi modern Security Operations Center (SOC) bagi perguruan tinggi.",
        category: "Event & Konferensi",
        date: "5 Juli 2024",
        author: "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        content: "<p class=\"lead-text\">Workshop pembinaan kapabilitas Security Operations Center (SOC) kampus yang diselenggarakan oleh ACAD-CSIRT berhasil menarik partisipasi lebih dari 100 pakar, dosen keamanan siber, dan kepala biro TI perguruan tinggi se-Indonesia.</p><p>Sesi lokakarya ini mencakup praktik langsung integrasi SIEM berbasis open-source, playbook respon otomatis terhadap ransomware, serta tata kelola pemenuhan kepatuhan UU Pelindungan Data Pribadi (PDP).</p>"
      },
      en: {
        title: "SOC Best Practices Workshop Attracts Industry Leaders",
        excerpt: "Over 100 security professionals attended our workshop on modern Security Operations Center methodologies.",
        category: "Events & Conference",
        date: "July 5, 2024",
        author: "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        content: "<p class=\"lead-text\">A hands-on Security Operations Center (SOC) best practices workshop convened by ACAD-CSIRT attracted over 100 security professionals, academic lecturers, and university IT directors from across Indonesia.</p><p>The workshop featured live-fire labs in open-source SIEM engineering, automated ransomware response playbooks, and regulatory compliance under Indonesia's Personal Data Protection Act.</p>"
      }
    },
        "post-4137": {
      "image": "news-munas-acad-csirt-2026.jpg",
      "matches": [
        "post-4137",
        "4137",
        "munas-iii-acad-csirt-2026",
        "munas-acad-csirt-2026",
        "munas-acad-csirt-ke-3",
        "munas iii acad csirt 2026 jakarta",
        "munas iii acad csirt"
      ],
      "id": {
        "title": "Munas III ACAD CSIRT 2026 Jakarta: Sinergi Pentahelix untuk Ketahanan Siber Berbasis AI",
        "excerpt": "Musyawarah Nasional (MUNAS) III ACAD CSIRT 2026 diselenggarakan pada Senin, 30 November 2026 di Mabes TNI Cilangkap Jakarta, mengangkat tema Sinergi Pentahelix untuk Ketahanan Siber Berbasis AI bersama SATSIBER TNI, BSSN, APTIKOM, dan APTISI.",
        "category": "Acara Mendatang",
        "date": "Senin, 30 November 2026",
        "author": "Sekretariat Panitia Munas III ACAD CSIRT 2026",
        "content": "<p class=\"lead-text\">Musyawarah Nasional (MUNAS) III ACAD CSIRT 2026 diselenggarakan secara resmi pada <strong>Senin, 30 November 2026</strong> bertempat di <strong>Markas Besar Tentara Nasional Indonesia (Mabes TNI) Cilangkap, Jakarta</strong>. Mengusung tema strategis <em>\"Sinergi Pentahelix untuk Ketahanan Siber Berbasis Artificial Intelligence\"</em>, perhelatan akbar ini menjadi tonggak sejarah konsolidasi kedaulatan dan kesiapsiagaan siber nasional di sektor pertahanan dan pendidikan tinggi Indonesia.</p><div style=\"text-align: center; margin: 28px 0;\"><img src=\"/wp-content/uploads/acadcsirt/news-munas-acad-csirt-2026.jpg\" alt=\"Poster Resmi MUNAS III ACAD CSIRT 2026 Jakarta\" style=\"max-width: 580px; width: 100%; height: auto; border-radius: 16px; box-shadow: 0 12px 36px rgba(0,0,0,0.4); border: 1px solid rgba(255,255,255,0.15);\" loading=\"lazy\"></div><h3>Kolaborasi Sinergi Pentahelix</h3><p>MUNAS III ACAD CSIRT 2026 menyatukan lima pilar ekosistem pertahanan dan keamanan siber Indonesia: <strong>Pemerintah (BSSN)</strong>, <strong>Pertahanan &amp; Keamanan (SATSIBER TNI)</strong>, <strong>Akademia (ACAD-CSIRT, APTIKOM, APTISI)</strong>, <strong>Industri Keamanan Siber</strong>, dan <strong>Komunitas serta Media</strong>.</p><h3>Pimpinan &amp; Tokoh Kunci Pembicara</h3><ul><li><strong>Brigadir Jenderal (Brigjen) TNI Juinta Omboh Sembiring, S.H., S.E., M.M.</strong> &mdash; Komandan SATSIBER TNI</li><li><strong>Letnan Jenderal TNI Nugroho Sulistyo Budi</strong> &mdash; Kepala BSSN</li><li><strong>Prof. Dr. Ir. Richardus Eko Indrajit, M.Sc., M.B.A., M.Phil., M.A.</strong> &mdash; Chairman ACAD CSIRT</li><li><strong>Prof. Husni Teja Sukmana, S.T., M.Sc., Ph.D.</strong> &mdash; Ketua Umum APTIKOM</li><li><strong>Prof. Dr. Ir. H. M. Budi Djatmiko, M.Si., M.E.I.</strong> &mdash; Ketua Umum APTISI</li></ul><h3>Agenda Strategis &amp; Pokok Bahasan</h3><ul><li><strong>Integrasi AI dalam Deteksi &amp; Respon Insiden Siber:</strong> Pemanfaatan AI dan automated behavioral analytics untuk deteksi ancaman real-time.</li><li><strong>Penguatan Security Operations Center (ASOC):</strong> Standardisasi telemetri sensor siber kampus terhubung pusat komando nasional.</li><li><strong>Penyelarasan Regulasi BSSN No. 10/2020, UU PDP &amp; UU ITE (2008–2024):</strong> Akselerasi sertifikasi Surat Tanda Registrasi (STR) untuk CSIRT perguruan tinggi se-Indonesia.</li><li><strong>Pengembangan Talenta &amp; Live Cyber Drill:</strong> Simulasi penanganan krisis siber gabungan antara taruna militer dan analis siber kampus.</li></ul><div style=\"margin: 28px 0; padding: 22px; background: rgba(224, 99, 65, 0.1); border-left: 4px solid #E06341; border-radius: 8px;\"><h4 style=\"margin: 0 0 8px; color: #E06341; font-family: var(--font-heading, inherit); font-size: 1.1rem;\">Informasi Pendaftaran &amp; Delegasi</h4><p style=\"margin: 0; font-size: 0.94rem; line-height: 1.6;\">Pendaftaran delegasi perguruan tinggi dan undangan resmi dapat menghubungi Sekretariat Panitia Pelaksana MUNAS III ACAD CSIRT 2026 di <strong>info@acad-csirt.org</strong>.</p></div>"
      },
      "en": {
        "title": "MUNAS III ACAD CSIRT 2026 Jakarta: Pentahelix Synergy for AI-Driven Cyber Resilience",
        "excerpt": "The 3rd National Congress (MUNAS III) of ACAD CSIRT 2026 will be held on Monday, November 30, 2026 at TNI Headquarters Cilangkap, Jakarta, focusing on Pentahelix Synergy for AI-Driven Cyber Resilience with SATSIBER TNI, BSSN, APTIKOM, and APTISI.",
        "category": "Upcoming Event",
        "date": "Monday, November 30, 2026",
        "author": "MUNAS III ACAD CSIRT 2026 Organizing Secretariat",
        "content": "<p class=\"lead-text\">The 3rd National Congress (MUNAS III) of ACAD CSIRT 2026 will officially convene on <strong>Monday, November 30, 2026</strong> at the <strong>Indonesian National Armed Forces Headquarters (Mabes TNI) in Cilangkap, Jakarta</strong>. Under the strategic banner <em>\"Pentahelix Synergy for AI-Driven Cyber Resilience\"</em>, this landmark summit unites the defense and higher education sectors to forge sovereign, intelligence-driven cyber defense capabilities across Indonesia.</p><div style=\"text-align: center; margin: 28px 0;\"><img src=\"/wp-content/uploads/acadcsirt/news-munas-acad-csirt-2026.jpg\" alt=\"Official Poster of MUNAS III ACAD CSIRT 2026 Jakarta\" style=\"max-width: 580px; width: 100%; height: auto; border-radius: 16px; box-shadow: 0 12px 36px rgba(0,0,0,0.4); border: 1px solid rgba(255,255,255,0.15);\" loading=\"lazy\"></div><h3>Pentahelix Collaboration Model</h3><p>MUNAS III ACAD CSIRT 2026 brings together five foundational pillars of Indonesia's national cybersecurity ecosystem: <strong>Government (BSSN)</strong>, <strong>Defense &amp; Security (SATSIBER TNI)</strong>, <strong>Academia (ACAD-CSIRT, APTIKOM, APTISI)</strong>, <strong>Industry</strong>, and <strong>Community &amp; Media</strong>.</p><h3>Keynote Dignitaries &amp; Leadership</h3><ul><li><strong>Brigadier General (Brigjen) TNI Juinta Omboh Sembiring, S.H., S.E., M.M.</strong> &mdash; Commander of SATSIBER TNI</li><li><strong>Lieutenant General TNI Nugroho Sulistyo Budi</strong> &mdash; Head of BSSN</li><li><strong>Prof. Dr. Ir. Richardus Eko Indrajit, M.Sc., M.B.A., M.Phil., M.A.</strong> &mdash; Chairman of ACAD CSIRT</li><li><strong>Prof. Husni Teja Sukmana, S.T., M.Sc., Ph.D.</strong> &mdash; President of APTIKOM</li><li><strong>Prof. Dr. Ir. H. M. Budi Djatmiko, M.Si., M.E.I.</strong> &mdash; President of APTISI</li></ul><h3>Summit Highlights &amp; Strategic Objectives</h3><ul><li><strong>AI Integration in Cyber Threat Detection:</strong> Applying machine learning and behavioral telemetry to counter advanced threats.</li><li><strong>Campus Security Operations Center (ASOC) Expansion:</strong> Standardizing university telemetry feeds to integrate with national monitoring.</li><li><strong>UU PDP, UU ITE (2008–2024) &amp; BSSN Regulatory Compliance:</strong> Accelerating formal STR certification for campus CSIRTs nationwide.</li><li><strong>Joint Cyber Defense Drills &amp; Talent Pipeline:</strong> Live response exercises bridging military analysts and academic researchers.</li></ul><div style=\"margin: 28px 0; padding: 22px; background: rgba(224, 99, 65, 0.1); border-left: 4px solid #E06341; border-radius: 8px;\"><h4 style=\"margin: 0 0 8px; color: #E06341; font-family: var(--font-heading, inherit); font-size: 1.1rem;\">Delegation &amp; Registration Details</h4><p style=\"margin: 0; font-size: 0.94rem; line-height: 1.6;\">University delegations and official attendees can secure attendance through the MUNAS III ACAD CSIRT 2026 Secretariat at <strong>info@acad-csirt.org</strong>.</p></div>"
      }
    },
    "post-4109": {
      "image": "news-munas-aptikom-2026.jpg",
      "matches": [
            "post-4109",
            "4109",
            "partisipasi-acad-csirt-dalam-munas-aptikom-2026",
            "munas-acad-csirt-ke-3",
            "partisipasi acad-csirt dalam munas aptikom 2026",
            "acad-csirt participating in munas aptikom 2026"
      ],
      "id": {
            "title": "Partisipasi ACAD-CSIRT dalam Munas APTIKOM 2026",
            "excerpt": "Sebagai bagian dari partisipasi aktifnya dalam Musyawarah Nasional (MUNAS) VII APTIKOM 2026 yang diselenggarakan pada 8–9 Oktober 2026 di Universitas Atma Jaya Yogyakarta, ACAD-CSIRT Indonesia memperkuat kapabilitas pertahanan siber nasional di lingkungan pendidikan tinggi melalui ACAD CSIRT Learning Platform dan Academy SOC (ASOC).",
            "category": "Munas & Event",
            "date": "8–9 Oktober 2026",
            "author": "Sekretariat ACAD-CSIRT Indonesia",
            "content": "<p class=\"lead-text\">Sebagai bagian dari partisipasi aktifnya dalam Musyawarah Nasional (MUNAS) VII APTIKOM 2026 yang diselenggarakan pada 8–9 Oktober 2026 di Universitas Atma Jaya Yogyakarta, ACAD-CSIRT Indonesia memperkuat kapabilitas pertahanan siber nasional di lingkungan pendidikan tinggi melalui dua platform unggulan: <strong>ACAD CSIRT Learning Platform</strong> dan <strong>Academy SOC (ASOC)</strong>. Bersama-sama, kedua platform ini menghubungkan pembelajaran akademik dengan operasional keamanan siber tingkat industri, memajukan visi ACAD-CSIRT Indonesia dalam mengembangkan praktisi keamanan siber kelas dunia di seluruh Indonesia.</p>\n\n<p><strong>Call to Action:</strong> Mulailah membangun kapabilitas keamanan siber Anda hari ini. Kunjungi <strong>ACAD CSIRT Learning Platform</strong> di <a href=\"https://learn.acad-csirt.org\" target=\"_blank\" rel=\"noopener noreferrer\">learn.acad-csirt.org</a> untuk memilih jalur belajar dan mengembangkan keahlian yang diakui industri, kemudian lanjutkan ke <strong>Academy SOC (ASOC)</strong> di <a href=\"https://asoc.acad-csirt.org/\" target=\"_blank\" rel=\"noopener noreferrer\">asoc.acad-csirt.org</a> untuk pelatihan SOC langsung dengan perangkat dan skenario riil. Bekali dosen, mahasiswa, serta tim TI Anda dengan kapabilitas praktis, siapkan mereka untuk pertahanan siber di dunia nyata, dan bergabunglah bersama ACAD-CSIRT Indonesia dalam memperkuat ekosistem keamanan siber pendidikan tinggi Indonesia.</p>\n\n<div class=\"acad-promo-cta-grid\">\n    <div class=\"acad-promo-card acad-promo-card-learn\">\n        <div>\n            <div class=\"acad-promo-icon acad-promo-icon-learn\"><i class=\"fa-solid fa-graduation-cap\"></i></div>\n            <h4 class=\"acad-promo-title-learn\" style=\"margin: 0 0 8px; font-size: 1.25rem; font-weight: 700; font-family: var(--font-heading, inherit);\">ACAD CSIRT Learning Platform</h4>\n            <div style=\"font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #0284c7; margin-bottom: 12px;\">Build Your Cybersecurity Competence</div>\n            <p style=\"margin: 0 0 20px; font-size: 0.94rem; line-height: 1.6; color: inherit; opacity: 0.9;\">Pilih jalur belajar terstruktur, raih sertifikasi yang diakui industri, dapatkan bimbingan mentor ahli, dan nikmati fleksibilitas akses daring penuh di learn.acad-csirt.org.</p>\n        </div>\n        <div>\n            <a href=\"https://learn.acad-csirt.org\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"acad-promo-cta-btn acad-promo-btn-learn\" style=\"display: inline-flex; align-items: center; justify-content: center; gap: 10px; width: 100%; box-sizing: border-box; padding: 13px 22px; border-radius: 9px; font-size: 0.98rem;\"><span style=\"color: #ffffff !important;\">Kunjungi Learn ACAD-CSIRT</span> <i class=\"fa-solid fa-arrow-up-right-from-square\" style=\"font-size: 0.9rem; color: #ffffff !important;\"></i></a>\n        </div>\n    </div>\n\n    <div class=\"acad-promo-card acad-promo-card-asoc\">\n        <div>\n            <div class=\"acad-promo-icon acad-promo-icon-asoc\"><i class=\"fa-solid fa-shield-halved\"></i></div>\n            <h4 class=\"acad-promo-title-asoc\" style=\"margin: 0 0 8px; font-size: 1.25rem; font-weight: 700; font-family: var(--font-heading, inherit);\">Academy SOC (ASOC)</h4>\n            <div style=\"font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #E06341; margin-bottom: 12px;\">From Learning to Real-World SOC</div>\n            <p style=\"margin: 0 0 20px; font-size: 0.94rem; line-height: 1.6; color: inherit; opacity: 0.9;\">Lanjutkan ke pelatihan Security Operations Center praktis berbasis skenario ancaman riil industri, telemetri live, dan pendampingan analis karier di asoc.acad-csirt.org.</p>\n        </div>\n        <div>\n            <a href=\"https://asoc.acad-csirt.org/\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"acad-promo-cta-btn acad-promo-btn-asoc\" style=\"display: inline-flex; align-items: center; justify-content: center; gap: 10px; width: 100%; box-sizing: border-box; padding: 13px 22px; border-radius: 9px; font-size: 0.98rem;\"><span style=\"color: #ffffff !important;\">Kunjungi Academy SOC</span> <i class=\"fa-solid fa-arrow-up-right-from-square\" style=\"font-size: 0.9rem; color: #ffffff !important;\"></i></a>\n        </div>\n    </div>\n</div>\n\n<div style=\"margin: 28px 0; padding: 20px; background: rgba(224, 99, 65, 0.08); border-left: 4px solid #E06341; border-radius: 8px;\">\n    <h4 style=\"margin: 0 0 8px; color: #E06341; font-family: var(--font-heading, inherit); font-size: 1.05rem;\">Informasi Kegiatan Munas VII APTIKOM 2026</h4>\n    <p style=\"margin: 0 0 14px; font-size: 0.92rem; line-height: 1.6;\"><strong>Jadwal &amp; Lokasi:</strong> 8–9 Oktober 2026 di Universitas Atma Jaya Yogyakarta, D.I. Yogyakarta, Indonesia. Kunjungi portal resmi konferensi untuk informasi susunan agenda, pendaftaran delegasi, serta sesi persidangan:</p>\n    <a href=\"https://munasaptikom2026.uajy.ac.id/\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"acad-promo-event-btn\" style=\"display: inline-flex; align-items: center; gap: 8px; background: #E06341; color: #FFFFFF !important; padding: 10px 18px; border-radius: 6px; text-decoration: none !important; font-weight: 700; font-size: 0.92rem; box-shadow: 0 3px 10px rgba(224, 99, 65, 0.25);\"><span style=\"color: #ffffff !important;\">Kunjungi Portal Resmi Munas APTIKOM 2026</span> <i class=\"fa-solid fa-arrow-up-right-from-square\" style=\"color: #ffffff !important;\"></i></a>\n</div>"
      },
      "en": {
            "title": "ACAD-CSIRT Participating in Munas APTIKOM 2026",
            "excerpt": "As part of its active participation in the 7th APTIKOM National Summit (MUNAS VII APTIKOM 2026), held October 8-9, 2026 at Universitas Atma Jaya Yogyakarta, ACAD-CSIRT Indonesia strengthens national cyber defense capabilities in higher education through the ACAD CSIRT Learning Platform and Academy SOC (ASOC).",
            "category": "Munas & Event",
            "date": "October 8–9, 2026",
            "author": "ACAD-CSIRT National Secretariat",
            "content": "<p class=\"lead-text\">As part of its active participation in the 7th APTIKOM National Summit (MUNAS VII APTIKOM 2026), held October 8-9, 2026 at Universitas Atma Jaya Yogyakarta, ACAD-CSIRT Indonesia is strengthening national cyber defense capabilities in higher education through two premier platforms: <strong>ACAD CSIRT Learning Platform</strong> and <strong>Academy SOC (ASOC)</strong>. Together, these platforms connect academic learning with enterprise-grade cybersecurity operations, advancing ACAD-CSIRT Indonesia’s vision of developing world-class cybersecurity practitioners across Indonesia.</p>\n\n<p><strong>Call to Action:</strong> Start building your cybersecurity capabilities today. Explore the <strong>ACAD CSIRT Learning Platform</strong> at <a href=\"https://learn.acad-csirt.org\" target=\"_blank\" rel=\"noopener noreferrer\">learn.acad-csirt.org</a> to select a learning path and develop industry-recognized skills, then advance to <strong>Academy SOC (ASOC)</strong> at <a href=\"https://asoc.acad-csirt.org/\" target=\"_blank\" rel=\"noopener noreferrer\">asoc.acad-csirt.org</a> for hands-on SOC training with real tools and scenarios. Equip your faculty, students, and IT teams with practical capabilities, prepare them for real-world cyber defense, and join ACAD-CSIRT Indonesia in strengthening Indonesia’s higher-education cybersecurity ecosystem.</p>\n\n<div class=\"acad-promo-cta-grid\">\n    <div class=\"acad-promo-card acad-promo-card-learn\">\n        <div>\n            <div class=\"acad-promo-icon acad-promo-icon-learn\"><i class=\"fa-solid fa-graduation-cap\"></i></div>\n            <h4 class=\"acad-promo-title-learn\" style=\"margin: 0 0 8px; font-size: 1.25rem; font-weight: 700; font-family: var(--font-heading, inherit);\">ACAD CSIRT Learning Platform</h4>\n            <div style=\"font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #0284c7; margin-bottom: 12px;\">Build Your Cybersecurity Competence</div>\n            <p style=\"margin: 0 0 20px; font-size: 0.94rem; line-height: 1.6; color: inherit; opacity: 0.9;\">Explore structured learning paths, trusted certifications, expert mentorship, and flexible online access at learn.acad-csirt.org.</p>\n        </div>\n        <div>\n            <a href=\"https://learn.acad-csirt.org\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"acad-promo-cta-btn acad-promo-btn-learn\" style=\"display: inline-flex; align-items: center; justify-content: center; gap: 10px; width: 100%; box-sizing: border-box; padding: 13px 22px; border-radius: 9px; font-size: 0.98rem;\"><span style=\"color: #ffffff !important;\">Visit Learn ACAD-CSIRT</span> <i class=\"fa-solid fa-arrow-up-right-from-square\" style=\"font-size: 0.9rem; color: #ffffff !important;\"></i></a>\n        </div>\n    </div>\n\n    <div class=\"acad-promo-card acad-promo-card-asoc\">\n        <div>\n            <div class=\"acad-promo-icon acad-promo-icon-asoc\"><i class=\"fa-solid fa-shield-halved\"></i></div>\n            <h4 class=\"acad-promo-title-asoc\" style=\"margin: 0 0 8px; font-size: 1.25rem; font-weight: 700; font-family: var(--font-heading, inherit);\">Academy SOC (ASOC)</h4>\n            <div style=\"font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #E06341; margin-bottom: 12px;\">From Learning to Real-World SOC</div>\n            <p style=\"margin: 0 0 20px; font-size: 0.94rem; line-height: 1.6; color: inherit; opacity: 0.9;\">Advance to hands-on SOC training with real tools, authentic attack scenarios, and dedicated cybersecurity analyst mentoring.</p>\n        </div>\n        <div>\n            <a href=\"https://asoc.acad-csirt.org/\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"acad-promo-cta-btn acad-promo-btn-asoc\" style=\"display: inline-flex; align-items: center; justify-content: center; gap: 10px; width: 100%; box-sizing: border-box; padding: 13px 22px; border-radius: 9px; font-size: 0.98rem;\"><span style=\"color: #ffffff !important;\">Visit Academy SOC</span> <i class=\"fa-solid fa-arrow-up-right-from-square\" style=\"font-size: 0.9rem; color: #ffffff !important;\"></i></a>\n        </div>\n    </div>\n</div>\n\n<div style=\"margin: 28px 0; padding: 20px; background: rgba(224, 99, 65, 0.08); border-left: 4px solid #E06341; border-radius: 8px;\">\n    <h4 style=\"margin: 0 0 8px; color: #E06341; font-family: var(--font-heading, inherit); font-size: 1.05rem;\">MUNAS VII APTIKOM 2026 Information</h4>\n    <p style=\"margin: 0 0 14px; font-size: 0.92rem; line-height: 1.6;\"><strong>Dates &amp; Venue:</strong> October 8–9, 2026 at Universitas Atma Jaya Yogyakarta, D.I. Yogyakarta, Indonesia. Visit the official summit portal for agenda details, delegation registration, and session schedules:</p>\n    <a href=\"https://munasaptikom2026.uajy.ac.id/\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"acad-promo-event-btn\" style=\"display: inline-flex; align-items: center; gap: 8px; background: #E06341; color: #FFFFFF !important; padding: 10px 18px; border-radius: 6px; text-decoration: none !important; font-weight: 700; font-size: 0.92rem; box-shadow: 0 3px 10px rgba(224, 99, 65, 0.25);\"><span style=\"color: #ffffff !important;\">Visit Official Munas APTIKOM 2026 Portal</span> <i class=\"fa-solid fa-arrow-up-right-from-square\" style=\"color: #ffffff !important;\"></i></a>\n</div>"
      }
},
    "act-1": {
      image: "news-munas-maranatha.jpg",
      matches: ["act-1", "acad csirt summit 2025", "summit 2025", "simulasi & operasionalisasi soc kampus", "campus soc operations"],
      id: {
        title: "ACAD CSIRT Summit 2025",
        excerpt: "Konferensi nasional dan pelatihan respons insiden siber pada 10–12 Juli 2025 di Universitas Kristen Maranatha Bandung yang menghadirkan 1.500 praktisi, BSSN, dan perguruan tinggi.",
        category: "Konferensi Nasional",
        date: "10–12 Juli 2025",
        author: "Panitia Penyelenggara ACAD CSIRT & Universitas Kristen Maranatha",
        content: `
      <p class="lead-text">ACAD CSIRT Summit 2025 merupakan konferensi akbar dan gerakan kolaborasi strategis berskala nasional yang diselenggarakan pada <strong>10–12 Juli 2025</strong> di <strong>Universitas Kristen Maranatha, Bandung, Jawa Barat</strong>. Mengusung tema utama <em>"Building a Strong National Cyber Resilience Ecosystem through Strategic Collaboration between Industry, Government, and Academia"</em>, acara ini menyatukan lebih dari 1.500 pemangku kepentingan untuk memperkokoh ekosistem ketahanan siber Indonesia.</p>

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
    `
      },
      en: {
        title: "ACAD CSIRT Summit 2025",
        excerpt: "National conference and hands-on cyber incident response training on July 10–12, 2025 at Maranatha Christian University Bandung, uniting 1,500 experts from BSSN, industry, and academia.",
        category: "National Summit",
        date: "July 10–12, 2025",
        author: "ACAD-CSIRT Organizing Committee & Maranatha Christian University",
        content: `
<p class="lead-text">The ACAD CSIRT Summit 2025 is a landmark national collaborative initiative held on <strong>July 10–12, 2025</strong> at <strong>Maranatha Christian University, Bandung, West Java</strong>. Under the overarching theme <em>"Building a Strong National Cyber Resilience Ecosystem through Strategic Collaboration between Industry, Government, and Academia"</em>, the summit brings together over 1,500 stakeholders to solidify Indonesia's national cybersecurity posture.</p>

<h3>Core Objectives & Strategic Mandates:</h3>
<ul>
    <li><strong>Pentahelix Cyber Synergy:</strong> Uniting industry technology leaders, government bodies (BSSN, Kemendiktisaintek, Komdigi), and academia to tackle escalating cyber threat vectors.</li>
    <li><strong>Higher Education CSIRT Empowerment:</strong> Accelerating the formal establishment of institutional CSIRTs compliant with BSSN standards, PDP Law No. 27/2022, and ITE Law (2008–2024) across universities nationwide.</li>
    <li><strong>Hands-on Technical Capacity Building:</strong> Delivering intensive incident response training, national grand-final cyber competitions, and institutional SOC implementation masterclasses.</li>
    <li><strong>Actionable Collaborative MoUs:</strong> Executing strategic memorandums of understanding across universities, corporate sponsors, and government agencies for shared threat intelligence and joint forensic research.</li>
</ul>

<h3>3-Day Summit Agenda Breakdown:</h3>
<ul>
    <li><strong>Day 1 (Thursday, July 10, 2025):</strong> Intensive <em>Cyber Security Incident Response Training</em> (NIST/SANS/ISO 27035 frameworks, telemetry log forensics, memory/malware investigations, and tabletop simulations) alongside the National Cyber Competition Grand Final.</li>
    <li><strong>Day 2 (Friday, July 11, 2025):</strong> The Executive Summit (BSSN & Ministry keynote addresses, 3 high-level expert panel tracks, award ceremony) followed by 4 specialized afternoon workshops (University CSIRT Strategies, Cyber Research Grants, SOC Management, and Honeypot Telemetry).</li>
    <li><strong>Day 3 (Saturday, July 12, 2025):</strong> Strategic multi-sectoral MoU signings and site delegations (West Java Provincial & Bandung City Command Centers, Internet Exchange & Data Centers, and partner universities).</li>
</ul>

<p>ACAD CSIRT Summit 2025 anchors higher education as the primary catalyst for developing next-generation cyber defense talent and defending national sovereignty.</p>
`
      }
    },
    "act-2": {
      image: "kegiatan-summit-delegates.png",
      matches: ["act-2", "pertemuan pimpinan csirt & forum rektorat", "csirt leadership meeting"],
      id: {
        title: "Pertemuan Pimpinan CSIRT & Forum Rektorat",
        excerpt: "Musyawarah kerja pimpinan universitas dalam menyatukan protokol pertahanan siber dan kepatuhan UU No. 27/2022 tentang Pelindungan Data Pribadi.",
        category: "Forum Nasional",
        date: "Musyawarah Kerja Nasional",
        author: "Sekretariat Konsorsium & Presidium Rektorat",
        content: "\n      <p class=\"lead-text\">Forum Pimpinan CSIRT dan Pertemuan Rektorat Perguruan Tinggi se-Indonesia menjadi pilar strategis dalam menyamakan visi kepemimpinan akademik terhadap ancaman kejahatan siber lintas-wilayah.</p>\n\n      <h3>Hasil Kesepakatan & Agenda Utama:</h3>\n      <ul>\n        <li><strong>Harmonisasi Regulasi UU PDP:</strong> Penerapan tata kelola perlindungan data pribadi mahasiswa, dosen, dan peneliti sesuai amanat Undang-Undang No. 27/2022.</li>\n        <li><strong>Pakta Solidaritas Siber Antar-Kampus:</strong> Komitmen gotong royong di mana kampus dengan kapasitas siber mapan mendampingi institusi yang baru merintis pembentukan CSIRT institusi.</li>\n        <li><strong>Alokasi Anggaran Ketahanan TI:</strong> Rekomendasi kepada rektorat untuk menyisihkan minimal 8-10% dari anggaran TI kampus khusus bagi pos ketahanan dan keamanan data sivitas akademika.</li>\n      </ul>\n\n      <p>Pertemuan ini dipimpin oleh Ketua Umum ACAD-CSIRT <strong>Prof. Richardus Eko Indrajit</strong> dan dihadiri perwakilan pimpinan dari 74 perguruan tinggi negeri maupun swasta di seluruh nusantara.</p>\n    "
      },
      en: {
        title: "CSIRT Leadership Summit & Rectorate Forum",
        excerpt: "University leadership conference harmonizing cyber defense protocols and compliance with Law No. 27/2022 on Personal Data Protection.",
        category: "National Forum",
        date: "National Working Conference",
        author: "Consortium Secretariat & Rectorate Presidium",
        content: "\n<p class=\"lead-text\">The CSIRT Leadership Summit and National Rectorate Forum serve as a strategic cornerstone aligning academic executive leadership with inter-campus cyber defense protocols.</p>\n<h3>Key Outcomes & Main Agendas:</h3>\n<ul>\n    <li><strong>PDP Law Regulatory Harmonization:</strong> Implementing student and faculty personal data governance in accordance with Law No. 27/2022.</li>\n    <li><strong>Inter-Campus Cyber Solidarity Pact:</strong> Mutual aid agreements where mature institutions assist developing universities in launching institutional CSIRTs.</li>\n    <li><strong>IT Resilience Budget Allocation:</strong> Recommending university leadership allocate at least 8-10% of IT budgets to data protection and cyber resilience.</li>\n</ul>\n<p>The summit was presided over by ACAD-CSIRT Chairman <strong>Prof. Richardus Eko Indrajit</strong> and attended by executive leaders from 74 public and private universities.</p>\n"
      }
    },
    "act-3": {
      image: "kegiatan-soc-lab.png",
      matches: ["act-3", "perumusan standarisasi lab forensik siber", "cyber forensics lab standardization"],
      id: {
        title: "Perumusan Standarisasi Lab Forensik Siber",
        excerpt: "Penyusunan kerangka kerja laboratorium siber bersama akademisi untuk mitigasi zero-day attack dan pelindungan repositori riset perguruan tinggi.",
        category: "Riset & Forensik",
        date: "Program Riset Forensik Akademik",
        author: "Tim Forensik Digital & Lab Siber Bersama",
        content: "\n      <p class=\"lead-text\">Laboratorium Forensik Digital merupakan garis pertahanan krusial untuk mengungkap jejak eksfiltrasi data, menganalisis payload malware, serta menjaga keabsahan alat bukti digital secara legal.</p>\n\n      <h3>Komponen Standarisasi Laboratorium:</h3>\n      <ul>\n        <li><strong>Chain of Custody Standar ISO/IEC 27037:</strong> Penanganan barang bukti elektronik agar sah secara yuridis saat eskalasi ke ranah penegakan hukum.</li>\n        <li><strong>Reverse Engineering Malware Lingkungan Kampus:</strong> Analisis mendalam terhadap ransomware, trojan perbankan, dan skrip phishing yang menargetkan portal jurnal ilmiah kampus.</li>\n        <li><strong>Perlindungan Hak Cipta & Repositori Paten:</strong> Penguatan perimeter proteksi terhadap server repositori riset universitas dari spionase data akademik internasional.</li>\n      </ul>\n\n      <p>Laboratorium ini dioperasikan dengan dukungan infrastruktur riset bersama dan kerja sama internasional bersama CERT regional Asia Pasifik.</p>\n    "
      },
      en: {
        title: "Formulation of Academic Cyber Forensics Lab Standards",
        excerpt: "Developing collaborative cyber forensics frameworks for zero-day attack mitigation and safeguarding academic research repositories.",
        category: "Research & Forensics",
        date: "Academic Forensic Research Program",
        author: "Digital Forensics & Joint Cyber Lab Team",
        content: "\n<p class=\"lead-text\">The Academic Digital Forensics Laboratory provides a vital line of defense to uncover data exfiltration traces, analyze malware payloads, and preserve digital evidence validity under legal standards.</p>\n<h3>Laboratory Standardization Components:</h3>\n<ul>\n    <li><strong>ISO/IEC 27037 Chain of Custody:</strong> Electronic evidence handling ensuring admissibility during legal law enforcement escalation.</li>\n    <li><strong>Campus Malware Reverse Engineering:</strong> Deep binary inspection of ransomware, trojans, and credential phishing scripts targeting university portals.</li>\n    <li><strong>IP & Research Repository Protection:</strong> Fortifying university research server perimeters against international cyber espionage.</li>\n</ul>\n<p>The lab operates with shared infrastructure and international cooperation alongside Asia-Pacific regional CERTs.</p>\n"
      }
    },
    "act-4": {
      image: "kegiatan-sambutan-pimpinan.png",
      matches: ["act-4", "konsolidasi kesiapsiagaan siber pendidikan tinggi", "consolidation of higher education cyber readiness"],
      id: {
        title: "Konsolidasi Kesiapsiagaan Siber Pendidikan Tinggi",
        excerpt: "Sosialisasi Peraturan BSSN No. 10/2020 serta pembinaan sertifikasi Surat Tanda Registrasi (STR) bagi tim CSIRT perguruan tinggi negeri dan swasta.",
        category: "Pembinaan BSSN",
        date: "Koordinasi Badan Siber dan Sandi Negara",
        author: "Direktorat Keamanan Siber Pembangunan Manusia BSSN",
        content: "\n      <p class=\"lead-text\">Konsolidasi terpadu bersama Badan Siber dan Sandi Negara (BSSN) untuk mempercepat akselerasi registrasi Tim Tanggap Insiden Siber (TTIS/CSIRT) di sektor pendidikan tinggi Indonesia.</p>\n\n      <h3>Poin Pokok Pembinaan:</h3>\n      <ul>\n        <li><strong>Sosialisasi Peraturan BSSN No. 10/2020:</strong> Panduan teknis tata laksana pembentukan CSIRT sektoral dan institusi secara sah.</li>\n        <li><strong>Penyusunan Tata Kelola & Profil CSIRT:</strong> Pendampingan teknis dalam merumuskan mandat institusi, konstituensi, keselarasan UU PDP & UU ITE, kebijakan respon insiden, dan tata kelola keamanan informasi.</li>\n        <li><strong>Sertifikasi Surat Tanda Registrasi (STR):</strong> Peninjauan langsung kesiapan teknis kampus penerima STR seperti UGM, UK Maranatha, UMY, dan universitas anggota konsorsium lainnya.</li>\n      </ul>\n\n      <p>Dukungan penuh dari pimpinan BSSN memastikan bahwa ACAD-CSIRT diakui sebagai wadah koordinasi resmi dalam ekosistem pertahanan siber nasional Republik Indonesia.</p>\n    "
      },
      en: {
        title: "Higher Education Cyber Readiness Consolidation",
        excerpt: "Socialization of BSSN Regulation No. 10/2020 and Registration Certificate (STR) certification for public and private university CSIRTs.",
        category: "BSSN Mentorship",
        date: "National Cyber and Crypto Agency Coordination",
        author: "Human Development Cyber Security Directorate, BSSN",
        content: "\n<p class=\"lead-text\">Integrated national consolidation alongside the National Cyber and Crypto Agency (BSSN) to accelerate formal CSIRT registration across Indonesian higher education.</p>\n<h3>Key Coaching Focus Areas:</h3>\n<ul>\n    <li><strong>BSSN Regulation No. 10/2020:</strong> Technical guidance on formal legal procedures for establishing institutional CSIRTs.</li>\n    <li><strong>CSIRT Governance & Profile Structuring:</strong> Technical mentoring to define team mandates, constituency scopes, alignment with PDP & ITE laws, incident policies, and official PGP keys.</li>\n    <li><strong>Registration Certificate (STR) Conformance:</strong> Direct audits of technical readiness for member universities receiving official STR credentials.</li>\n</ul>\n<p>Full support from BSSN leadership ensures ACAD-CSIRT's official standing as the national coordinator for the higher-ed cyber ecosystem.</p>\n"
      }
    },
    "riset-cti": {
      image: "knowledge-learning-soc.png",
      matches: ["riset-cti", "pertukaran cti kampus", "campus cti exchange", "pertukaran cti"],
      id: {
        title: "Pertukaran CTI Kampus & Deteksi Akurasi Tinggi Berbasis Machine Learning dengan Pemetaan MITRE ATT&CK",
        excerpt: "Mengubah telemetri kampus dan intelijen global menjadi wawasan terarah untuk mendeteksi, memburu, dan mencegah ancaman siber melalui pertukaran CTI antar-perguruan tinggi dan korelasi taktik MITRE ATT&CK.",
        category: "Cyber Threat Intelligence & Threat Detection",
        date: "20 September 2026",
        author: "ACAD-CSIRT Labs",
        readTime: "6 Menit Baca",
        button: "Baca Riset Lengkap"
      },
      en: {
        title: "Campus CTI Exchange & High-Accuracy Machine Learning Detection with MITRE ATT&CK Mapping",
        excerpt: "Turn campus telemetry and global intelligence into actionable insights to detect, hunt, and prevent cyber threats through inter-university CTI exchange and MITRE ATT&CK tactics correlation.",
        category: "Cyber Threat Intelligence & Threat Detection",
        date: "September 20, 2026",
        author: "ACAD-CSIRT Labs",
        readTime: "6 min read",
        button: "Read Full Research"
      }
    },
    "riset-dfir": {
      image: "kegiatan-soc-lab.png",
      matches: ["riset-dfir", "metodologi triage tanggap insiden", "ai-assisted incident triage", "preservasi bukti digital"],
      id: {
        title: "Metodologi Triage Tanggap Insiden Siber Berbantuan AI & Preservasi Bukti Digital Forensik Memori Kampus",
        excerpt: "Mengurangi waktu dan upaya investigasi serta respons insiden siber kampus melalui triage penanganan cepat berbantuan AI, pengumpulan barang bukti digital, dan rekonstruksi linimasa serangan komprehensif.",
        category: "Incident Response & Digital Forensics",
        date: "18 September 2026",
        author: "ACAD-CSIRT Labs",
        readTime: "7 Menit Baca",
        button: "Baca Riset Lengkap"
      },
      en: {
        title: "AI-Assisted Incident Triage Methodology & Campus Memory Digital Forensics Preservation",
        excerpt: "Reduce time and effort required to investigate and respond to campus cyber incidents through AI-assisted rapid triage, digital evidence collection, and comprehensive attack timeline reconstruction.",
        category: "Incident Response & Digital Forensics",
        date: "September 18, 2026",
        author: "ACAD-CSIRT Labs",
        readTime: "7 min read",
        button: "Read Full Research"
      }
    },
    "riset-vulnerability": {
      image: "service-security-assessment.jpg",
      matches: ["riset-vulnerability", "manajemen attack surface kampus", "campus attack surface management", "prediksi eksploit"],
      id: {
        title: "Manajemen Attack Surface Kampus & Prioritasi Remediasi Berbasis Risiko Serta Prediksi Eksploit CVE/CWE",
        excerpt: "Memprioritaskan dan memitigasi risiko nyata berdasarkan ancaman, nilai aset akademik, dan potensi eksploitasi melalui manajemen attack surface kampus serta pemetaan kerentanan CVE/CWE terarah.",
        category: "Vulnerability & Exposure Management",
        date: "16 September 2026",
        author: "ACAD-CSIRT Labs",
        readTime: "5 Menit Baca",
        button: "Baca Riset Lengkap"
      },
      en: {
        title: "Campus Attack Surface Management & Risk-Based Remediation Prioritization with CVE/CWE Exploit Prediction",
        excerpt: "Prioritize and mitigate real risks based on threat, academic asset value, and exploitability through campus attack surface management and targeted CVE/CWE mapping.",
        category: "Vulnerability & Exposure Management",
        date: "September 16, 2026",
        author: "ACAD-CSIRT Labs",
        readTime: "5 min read",
        button: "Read Full Research"
      }
    },
    "riset-honeypot": {
      image: "kegiatan-soc-dashboard.png",
      matches: ["riset-honeypot", "implementasi high-interaction honeypot", "distributed high-interaction honeypot", "deception adaptif"],
      id: {
        title: "Implementasi High-Interaction Honeypot Terdistribusi & Deception Adaptif pada Jaringan Kampus Nasional",
        excerpt: "Memanfaatkan teknologi deception untuk mengamati penyerang, mengekstraksi intelijen ancaman, dan memperkuat pertahanan melalui sensor honeypot terdistribusi, pemodelan TTP, dan umpan adaptif IoT/IPv6.",
        category: "Cyber Deception & Honeypot Research",
        date: "14 September 2026",
        author: "ACAD-CSIRT Labs",
        readTime: "6 Menit Baca",
        button: "Baca Riset Lengkap"
      },
      en: {
        title: "Distributed High-Interaction Honeypot Implementation & Adaptive Deception on National Campus Networks",
        excerpt: "Leverage deception technology to observe attackers, extract threat intelligence, and strengthen defenses through distributed honeypot sensors, TTP modeling, and adaptive IoT/IPv6 decoys.",
        category: "Cyber Deception & Honeypot Research",
        date: "September 14, 2026",
        author: "ACAD-CSIRT Labs",
        readTime: "6 min read",
        button: "Read Full Research"
      }
    },
    "riset-soc-ai": {
      image: "service-asoc-operations-center.png",
      matches: ["riset-soc-ai", "blueprint arsitektur soc", "ai-assisted modular soc", "orkestrasi alur kerja soar"],
      id: {
        title: "Blueprint Arsitektur SOC Berbantuan AI, Orkestrasi Alur Kerja SOAR & Playbook Otomatisasi Triage Kampus",
        excerpt: "Mengotomasi konversi data keamanan menjadi keputusan analis menggunakan kecerdasan buatan, penyaringan alert berbasis ML, orkestrasi alur kerja SOAR, dan model LLM keamanan Explainable AI.",
        category: "Security Automation, SOC and AI",
        date: "12 September 2026",
        author: "ACAD-CSIRT Labs",
        readTime: "7 Menit Baca",
        button: "Baca Riset Lengkap"
      },
      en: {
        title: "AI-Assisted Modular SOC Architecture Blueprint, SOAR Playbooks & University Triage Automation",
        excerpt: "Automate security data conversion into analyst decisions using artificial intelligence, ML-based alert filtering, SOAR workflow orchestration, and Explainable AI security LLM models.",
        category: "Security Automation, SOC and AI",
        date: "September 12, 2026",
        author: "ACAD-CSIRT Labs",
        readTime: "7 min read",
        button: "Read Full Research"
      }
    },
    "riset-education": {
      image: "knowledge-research-collab.jpg",
      matches: ["riset-education", "model student-operated soc", "student-operated soc model", "uji kerentanan phishing"],
      id: {
        title: "Model Student-Operated SOC & Kerangka Uji Kerentanan Phishing Berbasis Kerangka Kerja NICE + SKKNI",
        excerpt: "Mengembangkan kapasitas individu sivitas, membangun budaya sadar keamanan informasi, dan mencetak talenta pertahanan siber melalui uji kerentanan phishing, simulasi cyber range, dan model student-operated SOC.",
        category: "Cybersecurity Education & Human Factors",
        date: "10 September 2026",
        author: "ACAD-CSIRT Labs",
        readTime: "5 Menit Baca",
        button: "Baca Riset Lengkap"
      },
      en: {
        title: "Student-Operated SOC Model & Phishing Susceptibility Testing Framework Aligned with NICE & SKKNI",
        excerpt: "Develop individual campus capacity, build security awareness culture, and cultivate cyber defense talent through phishing tests, cyber range drills, and student-operated SOC models.",
        category: "Cybersecurity Education & Human Factors",
        date: "September 10, 2026",
        author: "ACAD-CSIRT Labs",
        readTime: "5 min read",
        button: "Read Full Research"
      }
    }
  };

  function findNewsData(storyId, postSlug, postId, rawTitle, researchId) {
    if (researchId && newsBilingualRegistry[researchId]) return newsBilingualRegistry[researchId];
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
        var img = target.image || item.image || (item.id && item.id.image) || (item.en && item.en.image) || "";
        return {
          title: target.title,
          category: target.category,
          date: target.date,
          author: target.author,
          excerpt: target.excerpt,
          content: target.content,
          image: img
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
      var researchId = $card.attr('data-research-id') || '';
      var postSlug = $card.attr('data-post-slug') || '';
      var postId = $card.attr('data-post-id') || '';
      var rawTitle = ($card.find('.blog-card-title, .acad-card-title').text() || '').trim().toLowerCase();

      var data = findNewsData(storyId, postSlug, postId, rawTitle, researchId);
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
        if (target.button) {
          $btn.text(target.button);
        } else {
          $btn.text(isEn ? 'Read Full Story' : 'Baca Seluruh Berita');
        }
      }

      // Update Read Time
      var $time = $card.find('.acad-read-time');
      if ($time.length) {
        if (target.readTime) {
          $time.html('<i class="fa-regular fa-clock"></i> ' + target.readTime);
        } else {
          $time.html('<i class="fa-regular fa-clock"></i> ' + (isEn ? '3 min read' : '3 mnt baca'));
        }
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
            $single.find('.acad-upcoming-badge-text').text(isEn ? 'Upcoming Event' : 'Acara Mendatang');
          }
          if (sTarget.date) {
            var isUpcoming = ($single.find('.acad-upcoming-badge-text').length > 0 || (sTarget.category && sTarget.category.toLowerCase().indexOf('mendatang') !== -1) || (sTarget.category && sTarget.category.toLowerCase().indexOf('upcoming') !== -1));
            $single.find('.acad-card-meta span:first-child').html('<i class="fa-regular ' + (isUpcoming ? 'fa-calendar-days' : 'fa-calendar') + '"></i> ' + sTarget.date);
          }
          if (sTarget.content) {
            $single.find('.acad-single-content').html(sTarget.content);
            // Sanitize and resolve all images in single article view
            $single.find('.acad-single-content img').each(function() {
              var rawSrc = this.getAttribute('src') || '';
              if (!rawSrc || rawSrc.indexOf('URL_GAMBAR') !== -1 || rawSrc.trim() === '') {
                var $wrap = $(this).parent();
                if ($wrap.children().length === 1) { $wrap.remove(); } else { $(this).remove(); }
              } else {
                if (window.resolveAssetUrl) { this.src = window.resolveAssetUrl(rawSrc); }
                var self = this;
                this.onerror = function() {
                  var fname = (rawSrc || '').split('/').pop().split('?')[0];
                  var themeUri = window.ACADCSIRT_THEME_URI || '/wp-content/themes/inotek-child';
                  var fallback = themeUri + '/assets/images/acadcsirt/' + fname;
                  if (self.src !== fallback) {
                    self.src = fallback;
                  } else {
                    var $w = $(self).parent();
                    if ($w.length && $w[0].tagName.toLowerCase() === 'div' && $w.children().length <= 2) {
                      $w.hide();
                    } else {
                      $(self).hide();
                    }
                  }
                };
              }
            });
            // Clean legacy inline colors so CSS handles Dark/Light mode dynamically (preserve promo cards & action buttons)
            $single.find('.acad-single-content').find('p, div, span, li, ol, ul, table, tr, td, th, strong, em, i, b, h1, h2, h3, h4, h5, h6, a').each(function() {
              if (this.closest('.acad-promo-cta-grid') || this.closest('a[style*="background"]') || this.closest('[style*="background: #E06341"]') || this.closest('[style*="background: rgba"]')) {
                return;
              }
              this.style.removeProperty('color');
            });
          }
          $single.find('.acad-card-meta span:last-child').html('<i class="fa-regular fa-clock"></i> ' + (isEn ? '3 Min Read' : '3 Menit Baca'));
          $single.find('.acad-read-link').html('<i class="fa-solid fa-arrow-left"></i> ' + (isEn ? 'Back to Publications' : 'Kembali ke Daftar Publikasi'));
          $single.find('.acad-filter-pill').html('<i class="fa-solid fa-list"></i> ' + (isEn ? 'View Other Publications' : 'Lihat Publikasi Lainnya'));
          $single.find('.acad-single-tag-label').text(isEn ? 'Article Tags:' : 'Tag Artikel:');
          $single.find('.acad-single-share-label').text(isEn ? 'Share Article:' : 'Bagikan Artikel:');
          $single.find('.acad-tag-name').each(function() {
            var tagMap = {
              'Ancaman Siber': 'Cyber Threats',
              'Edukasi': 'Education',
              'Keamanan Kampus': 'Campus Security'
            };
            var reverseMap = {
              'Cyber Threats': 'Ancaman Siber',
              'Education': 'Edukasi',
              'Campus Security': 'Keamanan Kampus'
            };
            var cur = $(this).text().trim();
            if (isEn && tagMap[cur]) {
              $(this).text(tagMap[cur]);
            } else if (!isEn && reverseMap[cur]) {
              $(this).text(reverseMap[cur]);
            }
          });
        }
      }
    }

    // 4. Update Fullscreen Reader Modal if active
    var $fsReader = $('#acadFullscreenReader');
    if (window.__currentStoryId && ($fsReader.hasClass('open') || $fsReader.length && $fsReader[0].classList && $fsReader[0].classList.contains('open'))) {
      var rData = findNewsData(window.__currentStoryId, '', '', (window.__currentStoryId || '').toLowerCase());
      if (rData) {
        var rTarget = isEn ? rData.en : rData.id;
        if (rTarget) {
          $('#readerArticleTitle').text(rTarget.title);
          $('#readerCategoryBadge').text(rTarget.category);
          $('#readerDateBadge').html('<i class="fa-regular fa-calendar"></i> ' + rTarget.date);
          $('#readerAuthorName').text(rTarget.author || (isEn ? 'ACAD-CSIRT Indonesia • Official Publication' : 'ACAD-CSIRT Indonesia • Publikasi Resmi'));
          var rImg = rTarget.image || rData.image || (rData.id && rData.id.image) || (rData.en && rData.en.image) || '';
          if (rImg && window.resolveAssetUrl) {
            $('#readerHeroImg').attr('src', window.resolveAssetUrl(rImg));
            $('#readerHeroMediaWrap').show();
          }
          if (rTarget.content) {
            var $body = $('#readerArticleBody');
            $body.html(rTarget.content);
            // Run same image cleanup as openFullscreenReader:
            // Remove placeholder images, resolve relative paths, auto-remove broken images
            $body.find('img').each(function() {
              var rawSrc = this.getAttribute('src') || '';
              if (!rawSrc || rawSrc.indexOf('URL_GAMBAR') !== -1 || rawSrc.trim() === '') {
                var $wrap = $(this).parent();
                if ($wrap.children().length === 1) { $wrap.remove(); } else { $(this).remove(); }
              } else {
                if (window.resolveAssetUrl) { this.src = window.resolveAssetUrl(rawSrc); }
                var self = this;
                this.onerror = function() {
                  var $w = $(self).parent();
                  if ($w.children().length === 1) { $w.remove(); } else { $(self).remove(); }
                };
              }
            });

            // Clean inline colors in modal reader so CSS handles Dark/Light mode dynamically
            $body.find('p, div, span, li, ol, ul, table, tr, td, th, strong, em, i, b, h1, h2, h3, h4, h5, h6, a').each(function() {
              this.style.removeProperty('color');
            });
          }
        }
      }
    }
  }

  // Core Language Application Function
  function applyLanguage(lang) {
    if (lang !== 'en') lang = 'id';
    document.documentElement.setAttribute('data-lang', lang);
    document.documentElement.lang = lang;

    try {
      localStorage.setItem('acad_lang', lang);
    } catch(e) {}

    var isCurrentEn = (lang === 'en');

    // 0. Universal Bilingual Element Processor (All [data-lang-id][data-lang-en] across entire site)
    $('[data-lang-id][data-lang-en]').each(function() {
      var $el = $(this);
      if ($el.hasClass('campus-status-pill') || $el.hasClass('cp-status-active')) return;
      var langText = isCurrentEn ? $el.attr('data-lang-en') : $el.attr('data-lang-id');
      if (langText !== undefined && langText !== null && langText !== '') {
        if (langText.indexOf('<') !== -1) {
          $el.html(langText);
        } else {
          $el.text(langText);
        }
      }
    });

    // 0b. Universal Attributes Processor (placeholders & titles)
    $('[data-lang-placeholder-id][data-lang-placeholder-en]').each(function() {
      var $el = $(this);
      var pText = isCurrentEn ? $el.attr('data-lang-placeholder-en') : $el.attr('data-lang-placeholder-id');
      if (pText) $el.attr('placeholder', pText);
    });

    $('[data-lang-title-id][data-lang-title-en]').each(function() {
      var $el = $(this);
      var tText = isCurrentEn ? $el.attr('data-lang-title-en') : $el.attr('data-lang-title-id');
      if (tText) $el.attr('title', tText);
    });

    // Notify custom components
    try {
      window.dispatchEvent(new CustomEvent('acadLanguageChanged', { detail: { lang: lang, isEn: isCurrentEn } }));
    } catch(e) {}

    // 1. Synchronize UI Language Tab Buttons
    $('.island-lang-tab .lang-tab-btn, .island-lang-tab .island-lang-btn').each(function() {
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
        else if (text === 'Kapabilitas' || text === 'Layanan' || text === 'Layanan Siber') newText = 'Services';
        else if (text === 'Tanggap Insiden' || text === 'Lapor Insiden Siber') newText = (text === 'Lapor Insiden Siber' ? 'Cyber Incident Report' : 'Incident Response');
        else if (text === 'Knowledge' || text === 'Pengetahuan' || text === 'Riset') newText = 'Knowledge';
        else if (text === 'Agenda & Munas') newText = 'Events';
        else if (text === 'Warta & Edukasi' || text === 'Warta Siber' || text === 'Warta' || text === 'Berita') newText = 'News';
      } else {
        if (text === 'Publications') newText = 'Publikasi';
        else if (text === 'Home') newText = 'Beranda';
        else if (text === 'About') newText = 'Tentang Kami';
        else if (text === 'Community') newText = 'Komunitas';
        else if (text === 'Directory Community') newText = 'Komunitas Direktori';
        else if (text === 'Capability' || text === 'Services' || text === 'Kapabilitas') newText = 'Layanan';
        else if (text === 'Incident Response') newText = 'Tanggap Insiden';
        else if (text === 'Cyber Incident Report') newText = 'Lapor Insiden Siber';
        else if (text === 'Knowledge' || text === 'Pengetahuan' || text === 'Research') newText = 'Pengetahuan';
        else if (text === 'Events') newText = 'Agenda & Munas';
        else if (text === 'News' || text === 'Warta') newText = 'Warta';
      }

      if (newText !== null) {
        if ($el.find('[data-lang-id]').length) {
          $el.find('[data-lang-id]').text(newText);
        } else if ($el.find('.services-nav-label').length) {
          $el.find('.services-nav-label').text(newText);
        } else if ($icon.length) {
          if ($icon.hasClass('island-trigger-arrow') || $icon.hasClass('drawer-sub-toggle') || $icon.hasClass('fa-chevron-down') || $el.hasClass('island-services-trigger')) {
            $el.empty().append($('<span class="services-nav-label"></span>').text(newText)).append(' ').append($icon);
          } else {
            $el.empty().append($icon).append(' ' + newText);
          }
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
        $('.acad-research-hero-title').text('Campus Cyber Research');
        $('.acad-research-hero-desc').text('Autonomous academic cybersecurity scientific research repository of Indonesian higher education. Presenting 6 strategic research focus areas from deception detection to national cyber defense collaboration.');
        $('.acad-filter-pill[data-filter="all"]').html('<i class="fa-solid fa-layer-group"></i> All Research (6)');
        $('#acadBlogSearchInput').attr('placeholder', 'Search cyber research, scientific topics, or keywords...');
        $('.acad-research-single-wrap .acad-read-link').html('<i class="fa-solid fa-arrow-left"></i> Back to Research Portal');
        $('.acad-research-abstract-title').html('<i class="fa-solid fa-book-open-reader"></i> Research Abstract & Executive Summary');
        $('.acad-citation-header span').html('<i class="fa-solid fa-quote-left" style="color: var(--csirt-terracotta-bright);"></i> Academic Citation Format:');
        $('.acad-citation-header button').html('<i class="fa-solid fa-copy"></i> Copy Citation');
        $('.acad-single-article div:has(a[href*="linkedin"]) > span:first-child').text('Share Research:');
        $('.acad-single-article .acad-filter-pill').html('<i class="fa-solid fa-layer-group"></i> View Other Research');
        $('.acad-single-article h3:has(.fa-flask)').html('<i class="fa-solid fa-flask" style="color: var(--csirt-terracotta-bright);"></i> Related Strategic Research Areas');
        $('.acad-single-article .acad-posts-grid .acad-read-link span').text('Open Research');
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
      $('.btn-discover-more-label').text('Discover More');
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

      // Upcoming Event Announcement Card: Munas III ACAD CSIRT 2026 Jakarta
      $('.event-announcement-card .date-badge-day').text('30');
      $('.event-announcement-card .date-badge-month').text('NOV');
      $('.event-announcement-card .announcement-kicker').html('<i class="fa-solid fa-calendar-check"></i> Upcoming Event');
      $('.event-announcement-card .announcement-title').text('MUNAS III ACAD CSIRT 2026 Jakarta: Pentahelix Synergy for AI-Driven Cyber Resilience');
      $('.event-announcement-card .announcement-meta-date').html('<i class="fa-regular fa-calendar"></i> Monday, November 30, 2026 &bull; <i class="fa-solid fa-location-dot"></i> TNI Headquarters Cilangkap, Jakarta');
      $('.event-announcement-card .announcement-cta-btn').html('View Details <i class="fa-solid fa-arrow-right"></i>');
      
    } else {
      // Indonesian (Default)
      if ($('body').hasClass('page-template-template-research') || $('.acad-research-hero-title').length) {
        $('.acad-research-hero-title').text('Riset Siber Kampus');
        $('.acad-research-hero-desc').text('Pusat repositori riset ilmiah keamanan siber mandiri perguruan tinggi Indonesia. Menyajikan 6 area fokus riset strategis dari deteksi deception hingga kolaborasi pertahanan siber nasional.');
        $('.acad-filter-pill[data-filter="all"]').html('<i class="fa-solid fa-layer-group"></i> Semua Riset (6)');
        $('#acadBlogSearchInput').attr('placeholder', 'Cari riset siber, topik ilmiah, atau kata kunci...');
        $('.acad-research-single-wrap .acad-read-link').html('<i class="fa-solid fa-arrow-left"></i> Kembali ke Portal Riset');
        $('.acad-research-abstract-title').html('<i class="fa-solid fa-book-open-reader"></i> Abstrak Riset & Ringkasan Eksekutif');
        $('.acad-citation-header span').html('<i class="fa-solid fa-quote-left" style="color: var(--csirt-terracotta-bright);"></i> Format Sitasi Akademik:');
        $('.acad-citation-header button').html('<i class="fa-solid fa-copy"></i> Salin Sitasi');
        $('.acad-single-article div:has(a[href*="linkedin"]) > span:first-child').text('Bagikan Riset:');
        $('.acad-single-article .acad-filter-pill').html('<i class="fa-solid fa-layer-group"></i> Lihat Riset Lainnya');
        $('.acad-single-article h3:has(.fa-flask)').html('<i class="fa-solid fa-flask" style="color: var(--csirt-terracotta-bright);"></i> Area Riset Strategis Terkait');
        $('.acad-single-article .acad-posts-grid .acad-read-link span').text('Buka Riset');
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
      $('.btn-discover-more-label').text('Temukan Lebih Banyak');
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

      // Upcoming Event Announcement Card: Munas III ACAD CSIRT 2026 Jakarta
      $('.event-announcement-card .date-badge-day').text('30');
      $('.event-announcement-card .date-badge-month').text('NOV');
      $('.event-announcement-card .announcement-kicker').html('<i class="fa-solid fa-calendar-check"></i> Acara Mendatang');
      $('.event-announcement-card .announcement-title').text('Munas III ACAD CSIRT 2026 Jakarta: Sinergi Pentahelix untuk Ketahanan Siber Berbasis AI');
      $('.event-announcement-card .announcement-meta-date').html('<i class="fa-regular fa-calendar"></i> Senin, 30 November 2026 &bull; <i class="fa-solid fa-location-dot"></i> Mabes TNI Cilangkap, Jakarta');
      $('.event-announcement-card .announcement-cta-btn').html('Lihat Detail <i class="fa-solid fa-arrow-right"></i>');
    }

    // 5. Deep Recursive Translation of Entire Document Body
    translateTextNodes(document.body, lang);

    // 6. Comprehensive News & Publications Bilingual Translation (Cards, Modal, Single Article)
    translateAllNews(lang);

    // 7. Dedicated Campus Directory Page Bilingual Translation
    translateDirectoryPage(lang);

    // 8. Dedicated Historical Timeline Bilingual Translation (2009-2026)
    translateTimeline(lang);

    // 9. Dedicated Research Areas Bilingual Translation (6 Areas from Infographic)
    translateResearchSection(lang);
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
      $($statBadges[0]).find('span').html(isEn ? 'Total Members: <strong>55 Universities</strong>' : 'Total Anggota: <strong>55 Perguruan Tinggi</strong>');
      $($statBadges[1]).find('span').html(isEn ? 'BSSN Certification: <strong>44 STR CSIRTs</strong>' : 'Sertifikasi BSSN: <strong>44 CSIRT STR</strong>');
      $($statBadges[2]).find('span').html(isEn ? 'Coverage: <strong>5 National Regions</strong>' : 'Cakupan: <strong>5 Wilayah Nasional</strong>');
      $($statBadges[3]).find('span').html(isEn ? 'Status: <strong>44 STR &bull; 11 In Formation</strong>' : 'Status: <strong>44 STR &bull; 11 Proses TTIS</strong>');
    }

    // 4. Search Input Placeholder & Clear Tooltip
    $('#dirLiveSearchInput').attr('placeholder', isEn ? 'Search university, CSIRT unit, province...' : 'Cari universitas, unit CSIRT, provinsi...');
    $('#dirSearchClearBtn').attr('title', isEn ? 'Clear search' : 'Hapus pencarian');

    // 5. Filter Selects: Status & Type
    $('#dirStatusLabel').html('<i class="fa-solid fa-certificate"></i> ' + (isEn ? 'Status:' : 'Status:'));
    $('#optStatusAll').text(isEn ? 'All Statuses' : 'Semua Status');
    $('#optStatusActive').text(isEn ? 'Active (BSSN STR)' : 'Aktif (STR BSSN)');
    $('#optStatusDev').text(isEn ? 'TTIS In-Progress (Pending STR)' : 'Proses TTIS (Belum STR)');

    $('#dirTypeLabel').html('<i class="fa-solid fa-building-columns"></i> ' + (isEn ? 'Type:' : 'Tipe:'));
    $('#optTypeAll').text(isEn ? 'All Types' : 'Semua Tipe');
    $('#optTypePtn').text(isEn ? 'Public (PTN)' : 'PTN (Negeri)');
    $('#optTypePts').text(isEn ? 'Private (PTS)' : 'PTS (Swasta)');
    $('#optTypePtkin').text(isEn ? 'State Islamic (PTKIN)' : 'PTKIN (Keagamaan)');

    // 6. Region Filter Labels & Pills
    $('#dirRegionLabel, #dirMobileRegionLabel').html('<i class="fa-solid fa-map-location-dot"></i> ' + (isEn ? 'Region:' : 'Wilayah:'));
    $('.dir-pill-btn[data-region="all"] .pill-text').text(isEn ? 'All' : 'Semua');
    $('.dir-pill-btn[data-region="jawa"] .pill-text').text(isEn ? 'Java & DIY' : 'Jawa & DIY');
    $('.dir-pill-btn[data-region="sumatera"] .pill-text').text(isEn ? 'Sumatra' : 'Sumatera');
    $('.dir-pill-btn[data-region="kalimantan"] .pill-text').text(isEn ? 'Kalimantan' : 'Kalimantan');
    $('.dir-pill-btn[data-region="sulawesi"] .pill-text').text(isEn ? 'Sulawesi' : 'Sulawesi');
    $('.dir-pill-btn[data-region="bali-nusra"] .pill-text').text(isEn ? 'Bali & Nusa Tenggara' : 'Bali & Nusa Tenggara');

    // Mobile Region Select Options
    $('#optMobRegionAll').text(isEn ? 'All Regions (55)' : 'Semua Wilayah (55)');
    $('#optMobRegionJawa').text(isEn ? 'Java & DIY (40)' : 'Jawa & DIY (40)');
    $('#optMobRegionSumatera').text(isEn ? 'Sumatra (10)' : 'Sumatera (10)');
    $('#optMobRegionKalimantan').text(isEn ? 'Kalimantan (2)' : 'Kalimantan (2)');
    $('#optMobRegionSulawesi').text(isEn ? 'Sulawesi (2)' : 'Sulawesi (2)');
    $('#optMobRegionBali').text(isEn ? 'Bali & Nusa Tenggara (1)' : 'Bali & Nusa Tenggara (1)');

    // 7. Results Counter, Empty State & Reset Button
    $('#dirResultUnit').text(isEn ? 'Campuses' : 'Kampus');
    $('#dirResetText').text(isEn ? 'Reset' : 'Reset');
    $('#emptyStateTitle').text(isEn ? 'No Matching CSIRT Institutions Found' : 'Tidak Ada Institusi CSIRT yang Cocok');
    $('#emptyStateDesc').text(isEn ? 'No campus data matched your current keyword or active filter. Please try another keyword or reset filters.' : 'Tidak ditemukan data kampus yang sesuai dengan kata kunci atau filter saat ini. Silakan coba kata kunci lain atau setel ulang filter.');
    $('#btnEmptyResetText').text(isEn ? 'Reset Filters' : 'Setel Ulang Filter');

    // 8. Campus Cards Point Labels & Status Badges
    $('.campus-card .campus-status-pill').each(function() {
      var $el = $(this);
      var isDev = $el.hasClass('status-dev');
      var defaultEn = isDev ? 'TTIS In-Progress (Pending STR)' : 'Active (BSSN STR)';
      var defaultId = isDev ? 'Proses TTIS (Belum STR)' : 'Aktif (STR BSSN)';
      var langText = isEn ? ($el.attr('data-lang-en') || defaultEn) : ($el.attr('data-lang-id') || defaultId);
      var iconClass = isDev ? 'fa-hourglass-half' : 'fa-circle-check';
      $el.html('<i class="fa-solid ' + iconClass + '"></i> ' + langText);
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
    $('.cm-spec-row:nth-child(4) .cm-spec-label').html('<i class="fa-solid fa-file-shield"></i> ' + (isEn ? 'CSIRT Service Profile:' : 'Profil Layanan CSIRT:'));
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
        id: 'ACAD-CSIRT dan BSSN secara eksplisit dan terstruktur menggerakkan pembentukan, kepatuhan UU PDP & UU ITE, standarisasi operasional TTIS, dan registrasi resmi STR CSIRT perguruan tinggi skala nasional.',
        en: 'ACAD-CSIRT and BSSN structured the formation, TTIS operational standardization, PDP & ITE Law compliance, and official BSSN certificate registration across universities.'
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
        
        var $moreBtn = $card.find('.mini-tl-more-toggle');
        if ($moreBtn.length) {
          var isExpanded = $card.find('.mini-tl-card').hasClass('is-expanded');
          if (isExpanded) {
            $moreBtn.find('.tl-more-text').text(isEn ? 'Show less' : 'Sembunyikan');
            $moreBtn.find('i').attr('class', 'fa-solid fa-chevron-up');
          } else {
            $moreBtn.find('.tl-more-text').text(isEn ? 'Show more' : 'Selengkapnya');
            $moreBtn.find('i').attr('class', 'fa-solid fa-chevron-down');
          }
        }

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

  // ── Dedicated Research Section Bilingual Translation (6 Areas from Infographic) ──
  var researchAreasData = [
    {
      idKey: 'cti-detection',
      title: { id: 'Cyber Threat Intelligence & Threat Detection', en: 'Cyber Threat Intelligence & Threat Detection' },
      desc: {
        id: 'Mengubah telemetri kampus dan intelijen global menjadi wawasan terarah untuk mendeteksi, memburu, dan mencegah ancaman siber.',
        en: 'Turn campus telemetry and global intelligence into actionable insights to detect, hunt and prevent threats.'
      },
      bullets: {
        id: [
          'Intelijen ancaman kampus & pertukaran CTI',
          'Deteksi akurasi tinggi berbasis ML & analitik telemetri',
          'Perburuan ancaman proaktif & pemetaan MITRE ATT&CK'
        ],
        en: [
          'Campus threat intelligence & CTI sharing',
          'High-accuracy ML-based detection & telemetry analytics',
          'Proactive threat hunting & MITRE ATT&CK mapping'
        ]
      },
      pill: { id: 'Intelijen Terarah • CTI', en: 'Actionable Intelligence • CTI' }
    },
    {
      idKey: 'dfir',
      title: { id: 'Incident Response & Digital Forensics', en: 'Incident Response & Digital Forensics' },
      desc: {
        id: 'Mengurangi waktu dan upaya yang dibutuhkan untuk menginvestigasi serta merespons insiden siber di lingkungan kampus.',
        en: 'Reduce the time and effort required to investigate and respond to campus cyber incidents.'
      },
      bullets: {
        id: [
          'Triage penanganan insiden cepat berbantuan AI',
          'Pengumpulan barang bukti & rekonstruksi linimasa serangan',
          'Analisis malware mendalam & forensik jaringan serta endpoint'
        ],
        en: [
          'AI-assisted incident triage & rapid response',
          'Evidence collection & attack timeline reconstruction',
          'Deep malware analysis, network & endpoint forensics'
        ]
      },
      pill: { id: 'Investigasi & Pemulihan • DFIR', en: 'Investigate & Recover • DFIR' }
    },
    {
      idKey: 'vulnerability',
      title: { id: 'Vulnerability & Exposure Management', en: 'Vulnerability & Exposure Management' },
      desc: {
        id: 'Memprioritaskan dan memitigasi risiko nyata berdasarkan ancaman, nilai aset akademik, serta potensi eksploitasi.',
        en: 'Prioritize and mitigate real risks based on threat, asset value and exploitability.'
      },
      bullets: {
        id: [
          'Analisis kerentanan & intelijen ancaman eksploitasi',
          'Prioritasi remediasi berbasis risiko & prediksi eksploit',
          'Manajemen attack surface kampus & pemetaan CVE/CWE'
        ],
        en: [
          'Vulnerability intelligence & exploit potential analysis',
          'Risk-based remediation prioritization & exploit prediction',
          'Campus attack surface management & CVE/CWE mapping'
        ]
      },
      pill: { id: 'Reduksi Risiko • Ketahanan', en: 'Reduce Risk • Resilience' }
    },
    {
      idKey: 'honeypot',
      title: { id: 'Cyber Deception & Honeypot Research', en: 'Cyber Deception & Honeypot Research' },
      desc: {
        id: 'Memanfaatkan teknologi deception untuk mengamati penyerang, mengekstraksi intelijen ancaman, dan memperkuat pertahanan.',
        en: 'Use deception technologies to observe attackers, extract intelligence and strengthen defense.'
      },
      bullets: {
        id: [
          'Penyebaran sensor honeypot & arsitektur honeynet terdistribusi',
          'Pemodelan perilaku penyerang & ekstraksi taktik (TTP)',
          'Deception adaptif, umpan IoT/IPv6 & pengukuran efektivitas'
        ],
        en: [
          'Honeypot sensor deployment & distributed honeynets',
          'Attacker behavior modeling & TTP extraction',
          'Adaptive deception, IoT/IPv6 decoys & effectiveness metrics'
        ]
      },
      pill: { id: 'Observasi & Deception • Lab Aktif', en: 'Deceive & Learn • Active Lab' }
    },
    {
      idKey: 'soc-ai',
      title: { id: 'Security Automation, SOC and AI', en: 'Security Automation, SOC and AI' },
      desc: {
        id: 'Mengotomasi konversi data keamanan menjadi keputusan analis menggunakan kecerdasan buatan dan orkestrasi.',
        en: 'Automate the conversion of security data into analyst decisions using AI and orchestration.'
      },
      bullets: {
        id: [
          'Penyaringan alert berbasis ML & korelasi multi-sumber data',
          'Orkestrasi alur kerja SOAR & playbook otomatisasi triage',
          'SOC berbantuan AI, model LLM keamanan & Explainable AI'
        ],
        en: [
          'ML-based alert filtering & multi-source data correlation',
          'SOAR workflow orchestration & automated triage playbooks',
          'AI-assisted SOC, security LLM models & Explainable AI'
        ]
      },
      pill: { id: 'Otomasi & Korelasi • SOC AI', en: 'Automate & Correlate • SOC AI' }
    },
    {
      idKey: 'education',
      title: { id: 'Cybersecurity Education & Human Factors', en: 'Cybersecurity Education & Human Factors' },
      desc: {
        id: 'Mengembangkan kapasitas individu, membangun budaya sadar keamanan, dan mencetak tenaga kerja keamanan siber yang terampil.',
        en: 'Develop people, build security culture and create a skilled cybersecurity workforce.'
      },
      bullets: {
        id: [
          'Uji kerentanan phishing & peningkatan kesadaran siber sivitas',
          'Simulasi cyber range efektif & model student-operated SOC',
          'Pengembangan kurikulum & pemetaan kompetensi NICE + SKKNI'
        ],
        en: [
          'Phishing susceptibility testing & campus security awareness',
          'Effective cyber range drills & student-operated SOC model',
          'Curriculum development & NICE + SKKNI competency mapping'
        ]
      },
      pill: { id: 'Kapasitas SDM • Budaya', en: 'Build People • Workforce' }
    }
  ];

  function translateResearchSection(lang) {
    var isEn = (lang === 'en');
    
    // Header
    var $headerH2 = $('.acad-research-section .section-header-block h2');
    if ($headerH2.length) {
      $headerH2.text(isEn ? 'Advancing Cybersecurity Through Research, Innovation, and Collaboration' : 'Memajukan Keamanan Siber Melalui Riset, Inovasi, dan Kolaborasi');
    }
    var $headerP = $('.acad-research-section .section-header-block p');
    if ($headerP.length) {
      $headerP.text(isEn
        ? 'ACAD-CSIRT focuses on six strategic research areas that address emerging cybersecurity challenges across the academic community. We turn real-world challenges into practical solutions, innovative tools, and actionable knowledge that strengthen cybersecurity and resilience.'
        : 'ACAD-CSIRT berfokus pada enam area riset strategis guna menjawab tantangan keamanan siber mutakhir di seluruh komunitas akademik. Kami mengubah tantangan nyata menjadi solusi praktis, perangkat inovatif, dan wawasan terarah yang memperkuat pertahanan serta ketahanan siber.'
      );
    }

    // 6 Cards
    $('.acad-research-section .research-card').each(function(idx) {
      if (idx < researchAreasData.length) {
        var data = researchAreasData[idx];
        var $c = $(this);
        $c.find('.research-card-title').text(isEn ? data.title.en : data.title.id);
        $c.find('.research-card-desc').text(isEn ? data.desc.en : data.desc.id);
        
        var bulletList = isEn ? data.bullets.en : data.bullets.id;
        $c.find('.research-focus-list li').each(function(bIdx) {
          if (bIdx < bulletList.length) {
            $(this).html('<i class="fa-solid fa-angle-right"></i> ' + bulletList[bIdx]);
          }
        });
        
        $c.find('.research-status-pill').text(isEn ? data.pill.en : data.pill.id);
        $c.find('.acad-link-btn').html((isEn ? 'Publications' : 'Publikasi') + ' <i class="fa-solid fa-arrow-right"></i>');
      }
    });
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
    $(document).on('click', '.island-lang-tab .lang-tab-btn, .island-lang-tab .island-lang-btn', function(e) {
      e.preventDefault();
      e.stopPropagation();
      var targetLang = $(this).data('lang');
      applyLanguage(targetLang);
    });
  });

})(jQuery);
