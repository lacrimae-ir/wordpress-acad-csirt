/**
 * ACAD-CSIRT Comprehensive Language Switcher (Indonesian <-> English)
 * 1. Immediate DOM content replacement for all core sections, cards, and navigation
 * 2. Automated Google Neural Machine Translation bridge for 100% full-page coverage
 */

(function($) {
  'use strict';

  // Primary terminology & content dictionary
  var contentDictionary = {
    en: {
      // Navbar & Drawer
      nav: {
        "Publikasi": "Publications",
        "Beranda": "Home",
        "About": "About",
        "Community": "Community",
        "Capability": "Capability",
        "Incident Response": "Incident Response",
        "Research": "Research",
        "Events": "Events",
        "Knowledge": "Knowledge"
      },
      // Exact text replacements (key: Indonesian text, value: English text)
      texts: {
        // Hero Section
        "Konsorsium Keamanan Siber Perguruan Tinggi Terintegrasi": "Integrated Higher Education Cybersecurity Consortium",
        "Membangun ekosistem kolaborasi pertahanan siber akademik nasional bersama BSSN, perguruan tinggi terkemuka, dan praktisi industri untuk ketahanan informasi Indonesia.": "Building a national academic cyber defense collaborative ecosystem with BSSN, leading universities, and industry practitioners for Indonesia's information resilience.",
        "Pelajari Lebih Lanjut": "Learn More",
        "Bergabung Sekarang": "Join Now",
        "Konsultasi Insiden": "Incident Consultation",
        "Kampus Terkoneksi": "Connected Campuses",
        "Sensor Honeypot": "Honeypot Sensors",
        "Insiden Tertangani": "Resolved Incidents",
        "Tim Ahli & Peneliti": "Experts & Researchers",

        // Section 2: About
        "Membangun Kedaulatan & Ketahanan Siber Perguruan Tinggi Nasional": "Building National Higher Education Cyber Sovereignty & Resilience",
        "Pilar Kolaborasi ACAD-CSIRT": "ACAD-CSIRT Collaboration Pillars",

        // Section 3: Community
        "Direktori Anggota Konsorsium CSIRT Perguruan Tinggi": "Higher Education CSIRT Consortium Member Directory",
        "Jaringan simpul pertahanan dan koordinasi penanganan insiden siber perguruan tinggi di seluruh Indonesia.": "Defense node network and cyber incident handling coordination across Indonesian higher education institutions.",
        "Lihat Profil CSIRT": "View CSIRT Profile",
        "Sentra Rujukan": "Reference Center",
        "Mitra BSSN": "BSSN Partner",

        // Section 4: Capability & Learning Paths
        "Kurikulum & Learning Paths Tanggap Insiden": "Incident Response Curriculum & Learning Paths",
        "Kerangka kerja peningkatan kapabilitas SDM keamanan informasi terstruktur untuk perguruan tinggi.": "Structured information security workforce capability enhancement framework for universities.",
        "Cyber & CSIRT Basics": "Cyber & CSIRT Basics",
        "Operations & Triage": "Operations & Triage",
        "Advanced DFIR & CTI": "Advanced DFIR & CTI",
        "CSIRT Governance": "CSIRT Governance",

        // Section 5: Research Areas
        "Area Riset Siber Strategis Perguruan Tinggi": "Strategic Cyber Research Areas for Higher Education",
        "Memanfaatkan keunggulan riset civitas akademika untuk membangun solusi pertahanan siber mandiri dan memperkuat ekosistem pertahanan nasional.": "Leveraging academic research excellence to develop sovereign cyber defense solutions and strengthen the national defense ecosystem.",
        "Cyber Deception & Honeypot": "Cyber Deception & Honeypot",
        "Security Operations (SOC)": "Security Operations (SOC)",
        "Incident Response & DFIR": "Incident Response & DFIR",
        "Cyber Threat Intelligence (CTI)": "Cyber Threat Intelligence (CTI)",
        "AI & Cybersecurity": "AI & Cybersecurity",
        "Kolaborasi Riset Antar-Kampus": "Inter-Campus Research Collaboration",
        "Publikasi": "Publications",
        "Gabung Riset": "Join Research",

        // Section 6: Events
        "Agenda & Kegiatan Mendatang Konsorsium": "Consortium Upcoming Events & Activities",
        "Pertemuan strategis, lokakarya teknis, dan simulasi penanganan insiden siber nasional.": "Strategic summits, technical workshops, and national cyber incident handling simulations.",
        "Lihat Semua Agenda": "View All Events",

        // Section 7: Knowledge & Blog
        "Publikasi Resmi & Berita Konsorsium ACAD-CSIRT": "Official ACAD-CSIRT Consortium News & Publications",
        "Warta, Riset & Pengumuman Resmi Konsorsium": "Consortium Research, News & Official Announcements",
        "Seluruh publikasi autentik yang dihimpun dari portal resmi acad-csirt.org (News, Blog, Uncategorized). Klik pada kotak artikel untuk membaca seluruh isi berita.": "Authentic publications curated from acad-csirt.org (News, Blog, Uncategorized). Click any card to read the complete article.",
        "Baca Seluruh Berita": "Read Full Story",
        "Baca Selengkapnya": "Read More",
        "Semua": "All",
        "Munas & Event": "Events & Summit",
        "Kemitraan & BSSN": "Partnerships & BSSN",
        "Riset & Teknologi": "Research & Technology",
        "Warta Kampus": "Campus News",

        // Blog Portal Page
        "Publikasi, Riset & Warta Siber Kampus": "Academic Cyber Publications, Research & Intelligence",
        "Himpunan riset ilmiah mutakhir, laporan insiden siber perguruan tinggi, standardisasi TTIS/BSSN, serta buletin berkala konsorsium keamanan siber nasional.": "A repository of cutting-edge scientific research, higher education cyber incident reports, TTIS/BSSN compliance blueprints, and national consortium bulletins.",
        "Semua Publikasi": "All Publications",
        "Event & Munas": "Events & Conference",
        "Kemitraan & BSSN": "Partnership & BSSN",
        "Riset & Inovasi": "Research & Innovation",
        "Teknologi & SOC": "Technology & SOC",
        "Warta Konsorsium": "Consortium News",
        "Warta Terbaru": "Recent Publications",
        "Kategori Publikasi": "Categories",
        "Cari Publikasi": "Search Publications",
        "Pusat Bantuan & Koordinasi Insiden": "Incident Coordination & Support Center",
        "Kampus Anda mengalami anomali lalu lintas, ransomware, atau defacement web? Segera hubungi Tim Tanggap Insiden ACAD-CSIRT.": "Is your campus experiencing anomalous traffic, ransomware, or web defacement? Contact the ACAD-CSIRT National Incident Response Team immediately.",
        "Lapor Insiden Siber": "Report Cyber Incident",
        "3 mnt baca": "3 min read",

        // Footer
        "Navigasi Portal": "Portal Navigation",
        "Publikasi & Riset": "Publications & Research",
        "Sekretariat Nasional": "National Secretariat",
        "Semua Warta Siber": "All Cyber Intelligence",
        "Tentang Kami": "About Us",
        "Direktori Kampus": "Campus Directory",
        "Kurikulum CSIRT": "CSIRT Curriculum",
        "Protokol Insiden": "Incident Protocol",
        "Area Riset": "Research Areas",
        "Kolaborasi Honeynet": "Honeynet Collaboration",
        "Blueprint SOC Kampus": "Campus SOC Blueprint",
        "Agenda & Munas": "Events & Summits",
        "Kembali ke Daftar Publikasi": "Back to Publications",
        "Bagikan Artikel:": "Share Article:",
        "Lihat Publikasi Lainnya": "View More Publications"
      }
    }
  };

  // Cache original Indonesian text on first run
  var originalTexts = new Map();

  function cacheOriginals() {
    if (originalTexts.size > 0) return;
    $('*').each(function() {
      if (this.childNodes.length === 1 && this.childNodes[0].nodeType === 3) {
        var txt = this.textContent.trim();
        if (txt && contentDictionary.en.texts[txt]) {
          originalTexts.set(this, txt);
        }
      }
    });
  }

  // Trigger Google Translate engine for 100% full-page translation
  function triggerGoogleTranslate(lang) {
    var targetTrans = (lang === 'en') ? '/id/en' : '/id/id';
    document.cookie = "googtrans=" + targetTrans + "; path=/;";
    document.cookie = "googtrans=" + targetTrans + "; path=/; domain=" + window.location.hostname;

    var combo = document.querySelector('.goog-te-combo');
    if (combo) {
      combo.value = lang;
      combo.dispatchEvent(new Event('change'));
    } else {
      var tries = 0;
      var timer = setInterval(function() {
        tries++;
        var c = document.querySelector('.goog-te-combo');
        if (c) {
          clearInterval(timer);
          c.value = lang;
          c.dispatchEvent(new Event('change'));
        } else if (tries > 20) {
          clearInterval(timer);
        }
      }, 150);
    }
  }

  function applyLanguage(lang) {
    if (lang !== 'en') lang = 'id';
    document.documentElement.setAttribute('data-lang', lang);

    try {
      localStorage.setItem('acad_lang', lang);
    } catch(e) {}

    // Update UI active tabs
    $('.island-lang-tab .lang-tab-btn').each(function() {
      if ($(this).data('lang') === lang) {
        $(this).addClass('active').attr('aria-pressed', 'true');
      } else {
        $(this).removeClass('active').attr('aria-pressed', 'false');
      }
    });

    // 1. Direct Content Dictionary Transformation
    cacheOriginals();

    if (lang === 'en') {
      // Replace cached text nodes with English
      originalTexts.forEach(function(origText, elem) {
        if (contentDictionary.en.texts[origText]) {
          elem.textContent = contentDictionary.en.texts[origText];
        }
      });

      // Navigation links
      $('a.island-link, a.island-drawer-link').each(function() {
        var t = $(this).text().trim();
        if (contentDictionary.en.nav[t]) {
          $(this).text(contentDictionary.en.nav[t]);
        }
      });

      // Filter pills on blog portal
      $('.acad-filter-pill[data-filter="all"]').html('<i class="fa-solid fa-layer-group"></i> All Publications');
      $('.acad-filter-pill[data-filter="event"]').html('<i class="fa-solid fa-calendar-check"></i> Events & Conference');
      $('.acad-filter-pill[data-filter="partnership"]').html('<i class="fa-solid fa-handshake"></i> Partnership & BSSN');
      $('.acad-filter-pill[data-filter="research"]').html('<i class="fa-solid fa-microchip"></i> Research & Innovation');
      $('.acad-filter-pill[data-filter="technology"]').html('<i class="fa-solid fa-shield-virus"></i> Technology & SOC');
      $('.acad-filter-pill[data-filter="uncategorized"]').html('<i class="fa-solid fa-newspaper"></i> Consortium News');

      // Placeholders
      $('#acadBlogSearchInput').attr('placeholder', 'Search publications or topics...');
      $('input[name="s"]').attr('placeholder', 'Type keywords...');

      // Card read more buttons
      $('.acad-read-link span').text('Read More');
      $('.acad-link-btn:contains("Publikasi"), .acad-link-btn:contains("Publications")').html('Publications <i class="fa-solid fa-arrow-right"></i>');
    } else {
      // Restore cached text nodes to original Indonesian
      originalTexts.forEach(function(origText, elem) {
        elem.textContent = origText;
      });

      // Restore nav links
      $('a.island-link, a.island-drawer-link').each(function() {
        var t = $(this).text().trim();
        if (t === 'Publications') $(this).text('Publikasi');
        if (t === 'Home') $(this).text('Beranda');
      });

      // Restore filter pills
      $('.acad-filter-pill[data-filter="all"]').html('<i class="fa-solid fa-layer-group"></i> Semua Publikasi');
      $('.acad-filter-pill[data-filter="event"]').html('<i class="fa-solid fa-calendar-check"></i> Event & Munas');
      $('.acad-filter-pill[data-filter="partnership"]').html('<i class="fa-solid fa-handshake"></i> Kemitraan & BSSN');
      $('.acad-filter-pill[data-filter="research"]').html('<i class="fa-solid fa-microchip"></i> Riset & Inovasi');
      $('.acad-filter-pill[data-filter="technology"]').html('<i class="fa-solid fa-shield-virus"></i> Teknologi & SOC');
      $('.acad-filter-pill[data-filter="uncategorized"]').html('<i class="fa-solid fa-newspaper"></i> Warta Konsorsium');

      // Placeholders
      $('#acadBlogSearchInput').attr('placeholder', 'Cari publikasi atau topik...');
      $('input[name="s"]').attr('placeholder', 'Ketik kata kunci...');

      // Card read more buttons
      $('.acad-read-link span').text('Baca Selengkapnya');
      $('.acad-link-btn:contains("Publikasi"), .acad-link-btn:contains("Publications")').html('Publikasi <i class="fa-solid fa-arrow-right"></i>');
    }

    // 2. Trigger Google Neural Machine Translation for 100% full-page body translation
    triggerGoogleTranslate(lang);
  }

  window.__setAcadLanguage = function(lang) {
    applyLanguage(lang);
  };

  $(document).ready(function() {
    var savedLang = 'id';
    try {
      var urlParams = new URLSearchParams(window.location.search);
      savedLang = urlParams.get('lang') || localStorage.getItem('acad_lang') || 'id';
    } catch(e) {}

    // Pre-set Google Translate cookie if english
    if (savedLang === 'en') {
      document.cookie = "googtrans=/id/en; path=/;";
    }

    applyLanguage(savedLang);

    // Event handler for language buttons
    $(document).on('click', '.island-lang-tab .lang-tab-btn', function(e) {
      e.preventDefault();
      var targetLang = $(this).data('lang');
      applyLanguage(targetLang);
    });
  });

})(jQuery);
