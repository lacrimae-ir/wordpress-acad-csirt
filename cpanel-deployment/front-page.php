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
?>

<!-- Early Theme Detection Script (Zero-Flicker & Instant Switcher) -->
<script>
(function() {
    try {
        var urlParams = new URLSearchParams(window.location.search);
        var paramTheme = urlParams.get('theme');
        var savedTheme = paramTheme || localStorage.getItem('acad_theme');
        if (savedTheme === 'light' || savedTheme === 'dark') {
            document.documentElement.setAttribute('data-theme', savedTheme);
            if (paramTheme) localStorage.setItem('acad_theme', paramTheme);
        } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) {
            document.documentElement.setAttribute('data-theme', 'light');
        } else {
            document.documentElement.setAttribute('data-theme', 'dark');
        }
    } catch(e) {}

    window.__toggleAcadTheme = function(e) {
        if (e && e.preventDefault) e.preventDefault();
        var now = Date.now();
        if (window.__lastThemeToggle && (now - window.__lastThemeToggle < 250)) {
            return;
        }
        window.__lastThemeToggle = now;

        var current = document.documentElement.getAttribute('data-theme') || 'dark';
        var next = current === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', next);
        try {
            localStorage.setItem('acad_theme', next);
        } catch(e) {}

        var toggles = document.querySelectorAll('.island-theme-toggle');
        toggles.forEach(function(btn) {
            btn.style.transform = 'scale(0.85)';
            setTimeout(function() {
                btn.style.transform = '';
            }, 150);
        });
    };
})();
</script>

<!-- Early ACAD-CSIRT Directory & Interactive Modal Controller -->
<script>
window.campusDataRegistry = {
  ugm: {
    univName: "Universitas Gadjah Mada (UGM)",
    csirtName: "UGM-CSIRT",
    type: "PTN",
    regionBadge: "D.I. Yogyakarta",
    statusText: "Aktif (STR BSSN)",
    statusClass: "status-active",
    leadDept: "Direktorat Teknologi Informasi (DTI) UGM",
    strNumber: "044/CSIRT.01.01/BSSN/09/2021",
    date: "23 September 2021",
    rfcCompliance: "RFC 2350 Terdaftar & Terverifikasi BSSN",
    province: "D.I. Yogyakarta (Jawa & DIY)",
    email: "csirt@ugm.ac.id",
    web: "https://csirt.ugm.ac.id",
    fullDesc: "UGM-CSIRT merupakan Computer Security Incident Response Team resmi di lingkungan Universitas Gadjah Mada yang bertugas melakukan pencegahan, mitigasi, deteksi, tanggap insiden darurat, serta investigasi forensik digital terhadap ancaman keamanan siber pada seluruh aset informasi dan sistem layanan akademik UGM.",
    scope: "Seluruh sivitas akademika UGM, infrastruktur jaringan terpadu backbone, sistem Simaster, cloud datacenter, dan portal riset.",
    services: [
      "Penanganan & Respons Insiden Siber (24/7)",
      "Peringatan Keamanan & Security Advisory",
      "Vulnerability Assessment & Pen-Testing",
      "Forensik Digital & Analisis Log",
      "Simulasi Phishing & Edukasi Kesadaran Keamanan"
    ]
  },
  maranatha: {
    univName: "Universitas Kristen Maranatha",
    csirtName: "Maranatha-CSIRT",
    type: "PTS",
    regionBadge: "Jawa Barat",
    statusText: "Aktif (STR BSSN)",
    statusClass: "status-active",
    leadDept: "Direktorat Sistem & Sumber Daya Informasi (DSSDI)",
    strNumber: "078/CSIRT.01.01/BSSN/11/2022",
    date: "10 November 2022",
    rfcCompliance: "RFC 2350 Terdaftar & Terpublikasi",
    province: "Jawa Barat (Jawa & DIY)",
    email: "csirt@maranatha.edu",
    web: "https://csirt.maranatha.edu",
    fullDesc: "Maranatha-CSIRT merupakan salah satu pelopor CSIRT Perguruan Tinggi Swasta di Jawa Barat yang meraih Surat Tanda Registrasi resmi BSSN. Bertindak sebagai garda pertahanan digital sivitas akademika UK Maranatha serta mitra aktif pertukaran ancaman siber ACAD-CSIRT.",
    scope: "Seluruh domain maranatha.edu, sistem informasi akademik Morning, datacenter kampus Bandung, dan jaringan nirkabel sivitas.",
    services: [
      "Incident Triage & Containment Serangan Siber",
      "Web Application Vulnerability Assessment",
      "Security Advisory & Patch Management Alert",
      "Audit Tata Kelola Keamanan Informasi",
      "Cybersecurity Awareness Civitas Akademika"
    ]
  },
  unand: {
    univName: "Universitas Andalas (UNAND)",
    csirtName: "UNAND-CSIRT",
    type: "PTN",
    regionBadge: "Sumatera Barat",
    statusText: "Aktif (STR BSSN)",
    statusClass: "status-active",
    monogram: "UA",
    leadDept: "Lembaga Pengembangan TIK (LPTIK) UNAND",
    strNumber: "062/CSIRT.01.01/BSSN/05/2022",
    date: "18 Mei 2022",
    rfcCompliance: "RFC 2350 Terdaftar BSSN",
    province: "Sumatera Barat (Sumatera)",
    email: "csirt@unand.ac.id",
    web: "https://csirt.unand.ac.id",
    fullDesc: "UNAND-CSIRT mengoordinasikan penanganan kerentanan dan insiden siber pada seluruh fakultas, lembaga riset, dan unit kerja Universitas Andalas. Menjadi simpul koordinasi pertahanan siber strategis untuk perguruan tinggi di wilayah Sumatera Barat.",
    scope: "Jaringan Intranet & Backbone Kampus Limau Manis, portal akademik, repositori riset, dan kluster server institusi.",
    services: [
      "Mitigasi Serangan DDoS & Web Defacement",
      "Incident Handling & Rekomendasi Pemulihan",
      "Monitoring Lalu Lintas Jaringan & IDS/IPS",
      "Security Bulletin & Peringatan Dini Kerentanan",
      "Workshop Kesiapsiagaan Insiden Siber"
    ]
  },
  umy: {
    univName: "Universitas Muhammadiyah Yogyakarta (UMY)",
    csirtName: "UMY-CSIRT",
    type: "PTS",
    regionBadge: "D.I. Yogyakarta",
    statusText: "Aktif (STR BSSN)",
    statusClass: "status-active",
    leadDept: "Lembaga Sistem Informasi (LSI) UMY",
    strNumber: "091/CSIRT.01.01/BSSN/03/2023",
    date: "21 Maret 2023",
    rfcCompliance: "RFC 2350 Terdaftar & Terverifikasi",
    province: "D.I. Yogyakarta (Jawa & DIY)",
    email: "csirt@umy.ac.id",
    web: "https://csirt.umy.ac.id",
    fullDesc: "UMY-CSIRT dibentuk guna menjamin kedaulatan data dan ketahanan siber ekosistem kampus UMY. Menyediakan layanan monitoring terpadu, penanganan insiden darurat, dan edukasi pencegahan kebocoran data terakreditasi BSSN.",
    scope: "Platform pembelajaran MyKlass, sistem informasi akademik, datacenter terpusat LSI, dan jaringan wireless kampus terpadu.",
    services: [
      "Response & Recovery Insiden Serangan Siber",
      "Monitoring Keamanan Server & Datacenter",
      "Scanning Kerentanan Sistem Informasi Berkala",
      "Sosialisasi Perlindungan Data Pribadi (PDP)",
      "Security Awareness Program Mahasiswa & Dosen"
    ]
  },
  unram: {
    univName: "Universitas Mataram (UNRAM)",
    csirtName: "UNRAM-CSIRT",
    type: "PTN",
    regionBadge: "Nusa Tenggara Barat",
    statusText: "Aktif (STR BSSN)",
    statusClass: "status-active",
    leadDept: "UPT Teknologi Informasi dan Komunikasi (TIK)",
    strNumber: "095/CSIRT.01.01/BSSN/08/2023",
    date: "15 Agustus 2023",
    rfcCompliance: "RFC 2350 Terdaftar BSSN",
    province: "Nusa Tenggara Barat (Bali-Nusra)",
    email: "csirt@unram.ac.id",
    web: "https://csirt.unram.ac.id",
    fullDesc: "UNRAM-CSIRT mengampu pengamanan digital di zona kepulauan Nusa Tenggara Barat, aktif berkolaborasi dengan BSSN dan ACAD-CSIRT guna memperkuat postur keamanan siber perguruan tinggi negeri maupun swasta se-NTB.",
    scope: "Sistem Informasi Akademik SIAKAD, Jaringan Kampus Majapahit, portal PMB, dan gerbang riset digital NTB.",
    services: [
      "Koordinasi Tanggap Insiden Wilayah NTB",
      "Penanggulangan Web Phishing & Malware",
      "Audit & Asesmen Kerentanan Aplikasi Kampus",
      "Bimbingan Teknis Keamanan TIK Perguruan Tinggi",
      "Sharing Intelijen Ancaman Siber (Threat Intel)"
    ]
  },
  itk: {
    univName: "Institut Teknologi Kalimantan (ITK)",
    csirtName: "ITK-CSIRT",
    type: "PTN",
    regionBadge: "Kalimantan Timur",
    statusText: "Tahap Pembentukan",
    statusClass: "status-forming",
    monogram: "ITK",
    leadDept: "Pusat Teknologi Informasi dan Komunikasi (PUSTIK) ITK",
    strNumber: "Dalam Proses Asesmen STR BSSN",
    date: "Target Penyelesaian 2025",
    rfcCompliance: "Draf Dokumen RFC 2350 dalam Asesmen",
    province: "Kalimantan Timur (Kalimantan)",
    email: "csirt@itk.ac.id",
    web: "https://itk.ac.id",
    fullDesc: "ITK-CSIRT beroperasi di kawasan strategis penyangga Ibu Kota Nusantara (IKN). Berada dalam pendampingan intensif ACAD-CSIRT dan BSSN untuk standarisasi SOP tanggap insiden, pembentukan SOC kampus, dan sertifikasi personel analis.",
    scope: "Infrastruktur digital kampus ITK Balikpapan, kluster komputasi riset, laboratorium rekayasa, dan sistem penjaminan mutu.",
    services: [
      "Rintisan Penanganan Insiden Keamanan Informasi",
      "Penyuluhan Keamanan Data & Etika Siber",
      "Scanning Kerentanan Server Kampus",
      "Penyusunan Kebijakan Keamanan Siber Institusi",
      "Kolaborasi Riset Keamanan Siber Kawasan IKN"
    ]
  },
  atmajaya: {
    univName: "Universitas Atma Jaya Yogyakarta (UAJY)",
    csirtName: "UAJY-CSIRT",
    type: "PTS",
    regionBadge: "D.I. Yogyakarta",
    statusText: "Aktif (STR BSSN)",
    statusClass: "status-active",
    leadDept: "Kantor Sistem Informasi (KSI) UAJY",
    strNumber: "102/CSIRT.01.01/BSSN/12/2023",
    date: "20 Desember 2023",
    rfcCompliance: "RFC 2350 Terdaftar & Terverifikasi BSSN",
    province: "D.I. Yogyakarta (Jawa & DIY)",
    email: "csirt@uajy.ac.id",
    web: "https://csirt.uajy.ac.id",
    fullDesc: "UAJY-CSIRT berkomitmen mewujudkan ruang siber kampus yang tangguh, aman, dan berintegritas. Terdaftar resmi di BSSN dan menyediakan kapabilitas deteksi serta penanggulangan insiden siber secara berkesinambungan bagi sivitas akademika.",
    scope: "Jaringan multi-kampus Babarsari & Mrican, sistem perkuliahan Situs, datacenter KSI, dan email civitas akademika.",
    services: [
      "Security Incident Coordination & Mitigation",
      "Network Hardening & Vulnerability Scanning",
      "Analisis Forensik Serangan Digital Kampus",
      "Pelatihan Cyber Hygiene Dosen & Karyawan",
      "Advisory Penanganan Kebocoran Kredensial"
    ]
  },
  unhas: {
    univName: "Universitas Hasanuddin (UNHAS)",
    csirtName: "UNHAS-CSIRT",
    type: "PTN",
    regionBadge: "Sulawesi Selatan",
    statusText: "Tahap Pembentukan",
    statusClass: "status-forming",
    monogram: "UH",
    leadDept: "Direktorat Transformasi Digital & SI (DTI)",
    strNumber: "Dalam Proses Asesmen STR BSSN",
    date: "Target Penyelesaian 2025",
    rfcCompliance: "Draf Dokumen RFC 2350 dalam Asesmen",
    province: "Sulawesi Selatan (Sulawesi)",
    email: "csirt@unhas.ac.id",
    web: "https://unhas.ac.id",
    fullDesc: "UNHAS-CSIRT bertindak sebagai pusat rujukan ketahanan siber perguruan tinggi untuk kawasan Indonesia Timur. Aktif mengembangkan kapabilitas SOC internal, protokol tanggap darurat, dan pembinaan talent keamanan informasi bersama ACAD-CSIRT.",
    scope: "Jaringan terintegrasi Kampus Tamalanrea & Gowa, portal Neosia, repositori riset Wallacea, dan server institusi.",
    services: [
      "Monitoring Anomali Lalu Lintas Jaringan",
      "Penanganan Insiden Gangguan Siber Kampus",
      "Sosialisasi Kesadaran Keamanan Informasi Sivitas",
      "Kemitraan ACAD-CSIRT Zona Indonesia Timur",
      "Simulasi Tabletop Exercise Penanggulangan Insiden"
    ]
  },
  acadcsirt: {
    univName: "Academic CSIRT Indonesia",
    csirtName: "ACAD-CSIRT Sektoral",
    type: "Nasional",
    regionBadge: "Nasional",
    statusText: "CSIRT Sektoral Nasional (BSSN)",
    statusClass: "status-active",
    leadDept: "Sekretariat ACAD-CSIRT Indonesia & Konsorsium PT",
    strNumber: "SK-BSSN/SEK-PEND/2021",
    date: "05 Oktober 2021",
    rfcCompliance: "RFC 2350 Sektoral Nasional BSSN",
    province: "Seluruh Indonesia (Nasional)",
    email: "info@acad-csirt.or.id",
    web: "https://acad-csirt.or.id",
    fullDesc: "ACAD-CSIRT (Academic Computer Security Incident Response Team) adalah CSIRT sektoral pendidikan tinggi di Indonesia yang diakui resmi oleh Badan Siber dan Sandi Negara (BSSN). Mengoordinasikan pertukaran intelijen ancaman siber, eskalasi insiden lintas kampus, dan pendampingan registrasi STR bagi ribuan perguruan tinggi di tanah air.",
    scope: "38 Provinsi, 4.000+ perguruan tinggi negeri & swasta se-Indonesia, serta protokol komunikasi darurat TTIS nasional.",
    services: [
      "National Threat Intelligence & IoC Exchange",
      "Cross-Campus Incident Escalation 24/7",
      "Pendampingan Registrasi STR BSSN Kampus",
      "Cyber Drill & National Tabletop Exercise",
      "Akademi & Pelatihan Analis CSIRT Bersertifikat"
    ]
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
    elWebLink.href = data.web;
    elWebLink.innerHTML = data.web.replace(/^https?:\/\//, "") + ' <i class="fa-solid fa-arrow-up-right-from-square"></i>';
  }
  if (elVisitBtn) {
    elVisitBtn.href = data.web;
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
  document.body.classList.add("modal-open");
  document.body.style.overflow = "hidden";
};

window.__closeCampusModal = function() {
  var modal = document.getElementById("acadCampusModal");
  if (!modal) return;
  modal.classList.remove("open");
  modal.classList.remove("active");
  modal.style.display = "none";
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
      card.style.display = "";
      card.style.opacity = "1";
      matchCards++;
    } else {
      card.style.display = "none";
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
      row.style.display = "";
      matchRows++;
    } else {
      row.style.display = "none";
    }
  });

  var totalMatches = Math.max(matchCards, matchRows);
  if (counterEl) {
    counterEl.textContent = totalMatches;
  }

  if (totalMatches === 0) {
    if (emptyState) emptyState.style.display = "block";
    if (cardsWrap) cardsWrap.style.display = "none";
    if (tableWrap) tableWrap.style.display = "none";
  } else {
    if (emptyState) emptyState.style.display = "none";
    if (isTableView) {
      if (cardsWrap) cardsWrap.style.display = "none";
      if (tableWrap) {
        tableWrap.style.display = "block";
        tableWrap.style.visibility = "visible";
        tableWrap.style.opacity = "1";
      }
    } else {
      if (cardsWrap) {
        cardsWrap.style.display = "grid";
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
    width: calc(100% - 40px) !important;
    max-width: 1140px !important;
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto !important;
    display: block !important;
    margin: 0 auto !important;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
}

@media (min-width: 1440px) {
    .acad-island-navbar {
        max-width: 1140px !important;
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
    backdrop-filter: blur(16px) !important;
    -webkit-backdrop-filter: blur(16px) !important;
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

.acad-island-navbar .island-brand-img {
    height: 34px !important;
    width: auto !important;
    max-width: 160px !important;
    border-radius: 4px !important;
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
    color: #000000 !important;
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
    color: #000000 !important;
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

.island-lang-tab .lang-tab-btn.active {
    background: #B85035 !important;
    color: #FFFFFF !important;
    box-shadow: 0 2px 8px rgba(184, 80, 53, 0.45) !important;
}

.acad-island-navbar .island-theme-toggle {
    width: 36px !important;
    height: 36px !important;
    border-radius: 50% !important;
    border: 1px solid rgba(255, 255, 255, 0.18) !important;
    background: rgba(255, 255, 255, 0.08) !important;
    color: #FDE047 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    font-size: 0.90rem !important;
    flex-shrink: 0 !important;
    box-shadow: none !important;
    transition: all 0.2s ease !important;
}

.acad-island-navbar .island-theme-toggle:hover {
    background: rgba(255, 255, 255, 0.16) !important;
    transform: rotate(15deg) !important;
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

html[data-theme="light"] .island-lang-tab .lang-tab-btn.active {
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

/* Light Mode Hero Background */
html[data-theme="light"] .acad-home-hero {
    background: linear-gradient(180deg, #FFFFFF 0%, #F1F5F9 100%) !important;
}

/* About Us Section Styles */
.acad-about-section {
    position: relative;
    padding: 85px 0;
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
    margin-bottom: 26px !important;
}
.about-pillars-grid {
    display: grid !important;
    grid-template-columns: 1fr 1fr !important;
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
    background: rgba(15, 23, 42, 0.6) !important;
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
    border-radius: 20px !important;
    padding: 28px !important;
    backdrop-filter: blur(12px) !important;
}
.about-stat-box.stat-primary {
    background: linear-gradient(135deg, rgba(224, 99, 65, 0.2) 0%, rgba(184, 80, 53, 0.05) 100%) !important;
    border: 1px solid rgba(224, 99, 65, 0.3) !important;
    border-radius: 16px !important;
    padding: 24px !important;
    text-align: center !important;
    margin-bottom: 20px !important;
}
.about-stat-box .stat-number {
    font-family: 'Outfit', sans-serif !important;
    font-size: 3rem !important;
    font-weight: 800 !important;
    color: #FFFFFF !important;
    line-height: 1 !important;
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
html[data-theme="light"] .about-stat-box.stat-primary {
    background: linear-gradient(135deg, rgba(224, 99, 65, 0.10) 0%, rgba(241, 245, 249, 0.8) 100%) !important;
    border-color: rgba(224, 99, 65, 0.22) !important;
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

/* Executive Centered Layout - Balanced Margins on 1280px Viewport */
.acad-home-wrapper .container,
.acad-history-wrapper .container,
.hero-container-wide {
    width: 100% !important;
    max-width: 1140px !important;
    margin-left: auto !important;
    margin-right: auto !important;
    padding-left: 20px !important;
    padding-right: 20px !important;
}
@media (min-width: 1440px) {
    .acad-home-wrapper .container,
    .acad-history-wrapper .container,
    .hero-container-wide {
        max-width: 1140px !important;
    }
}

/* =============================================================================
   Card Sizing Harmony & Familiar UI/UX Grid Alignment
   ============================================================================= */
/* 5 Pillars (What We Do): Balanced 3+2 Centered Grid */
.core-pillars-grid.five-pillars {
    display: grid !important;
    grid-template-columns: repeat(6, 1fr) !important;
    gap: 24px !important;
    align-items: stretch !important;
}
.core-pillars-grid.five-pillars .core-pillar-card {
    grid-column: span 2 !important;
    display: flex !important;
    flex-direction: column !important;
    height: 100% !important;
    padding: 28px 22px !important;
    box-sizing: border-box !important;
}
.core-pillars-grid.five-pillars .core-pillar-card:nth-child(4) {
    grid-column: 2 / span 2 !important;
}
.core-pillars-grid.five-pillars .core-pillar-card:nth-child(5) {
    grid-column: 4 / span 2 !important;
}
.core-pillar-card .pillar-card-title {
    font-size: 1.22rem !important;
    min-height: 3.1rem !important;
    display: flex !important;
    align-items: center !important;
    margin-bottom: 12px !important;
}
.core-pillar-card .pillar-card-desc {
    font-size: 0.88rem !important;
    line-height: 1.6 !important;
    min-height: 4.2rem !important;
    margin-bottom: 18px !important;
}
.core-pillar-card .pillar-feature-list {
    margin-top: auto !important;
    padding-top: 14px !important;
    border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
}
html[data-theme="light"] .core-pillar-card .pillar-feature-list {
    border-top-color: rgba(15, 23, 42, 0.08) !important;
}
@media (max-width: 991px) {
    .core-pillars-grid.five-pillars {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 20px !important;
    }
    .core-pillars-grid.five-pillars .core-pillar-card {
        grid-column: span 1 !important;
    }
    .core-pillars-grid.five-pillars .core-pillar-card:nth-child(4) {
        grid-column: span 1 !important;
    }
    .core-pillars-grid.five-pillars .core-pillar-card:nth-child(5) {
        grid-column: 1 / -1 !important;
        max-width: 480px !important;
        margin: 0 auto !important;
        width: 100% !important;
    }
}
@media (max-width: 640px) {
    .core-pillars-grid.five-pillars {
        grid-template-columns: 1fr !important;
    }
    .core-pillars-grid.five-pillars .core-pillar-card,
    .core-pillars-grid.five-pillars .core-pillar-card:nth-child(5) {
        grid-column: span 1 !important;
        max-width: 100% !important;
    }
}

/* Campus Directory Cards Equal Height & Pinned Baseline */
.network-campus-grid {
    display: grid !important;
    grid-template-columns: repeat(3, 1fr) !important;
    gap: 24px !important;
    align-items: stretch !important;
}
.campus-card {
    display: flex !important;
    flex-direction: column !important;
    height: 100% !important;
    justify-content: space-between !important;
    padding: 24px !important;
    box-sizing: border-box !important;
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

/* Research Cards Equal Height */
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

/* Workflow Cards Equal Height */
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

/* Consortium Blog & News Cards Equal Height & Baseline */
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

/* Functional Leadership Grouping Cards Equal Height */
.functional-leadership-grid {
    display: grid !important;
    grid-template-columns: repeat(3, 1fr) !important;
    gap: 22px !important;
    align-items: stretch !important;
}
.func-group-card {
    display: flex !important;
    flex-direction: column !important;
    height: 100% !important;
    box-sizing: border-box !important;
}
.func-group-title {
    min-height: 2.6rem !important;
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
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
    padding: 85px 0 70px;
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

/* Filter Pills */
.blog-filter-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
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
    color: #FFFFFF;
    background: rgba(255, 255, 255, 0.10);
}

.blog-filter-pill.active {
    background: #E06341;
    border-color: #E06341;
    color: #FFFFFF;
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

@media (max-width: 640px) {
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
    background: rgba(8, 12, 20, 0.82);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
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
    width: 6px;
}
.story-modal-content::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.2);
    border-radius: 4px;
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
    margin: 28px 0 24px 0;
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
    margin: 0 0 12px 0 !important;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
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
    margin-top: 50px;
    padding-top: 40px;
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

.btn-acad-load-more {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    background: #111726;
    border: 1px solid rgba(255, 255, 255, 0.16);
    color: #FFFFFF;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.96rem;
    font-weight: 700;
    padding: 14px 32px;
    border-radius: 999px;
    cursor: pointer;
    box-shadow: none !important;
    transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1);
}

.btn-acad-load-more:hover {
    background: #E06341;
    border-color: #E06341;
    color: #FFFFFF;
    transform: translateY(-2px);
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

html[data-theme="light"] .btn-acad-load-more {
    background: #FFFFFF;
    border-color: #CBD5E1;
    color: #0F172A;
}

html[data-theme="light"] .btn-acad-load-more:hover {
    background: #B85035;
    border-color: #B85035;
    color: #FFFFFF;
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

/* Sticky Top Navigation Bar */
.reader-top-bar {
    position: sticky;
    top: 0;
    left: 0;
    right: 0;
    z-index: 10;
    background: rgba(8, 12, 20, 0.94);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: none !important;
}

.reader-progress-track {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 3px;
    background: rgba(255, 255, 255, 0.05);
}

.reader-progress-fill {
    height: 100%;
    width: 0%;
    background: linear-gradient(90deg, #B85035, #E06341, #FFA385);
    transition: width 0.1s linear;
}

.reader-top-inner {
    max-width: 1200px;
    margin: 0 auto;
    padding: 12px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
}

.reader-back-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.12);
    color: #FFFFFF;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.88rem;
    font-weight: 600;
    padding: 8px 18px;
    border-radius: 999px;
    cursor: pointer;
    transition: all 0.25s ease;
    box-shadow: none !important;
}

.reader-back-btn:hover {
    background: #E06341;
    border-color: #E06341;
    color: #FFFFFF;
    transform: translateX(-3px);
}

.reader-brand-center {
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: 'Outfit', sans-serif;
    font-size: 0.95rem;
    color: #FFFFFF;
    letter-spacing: 0.04em;
}

.reader-brand-emblem {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    background: linear-gradient(135deg, #B85035, #E06341);
    color: #FFFFFF;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
}

.reader-brand-name strong {
    color: #FFA385;
    font-weight: 800;
}

.reader-top-actions {
    display: flex;
    align-items: center;
    gap: 14px;
}

.reader-reading-time {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.8rem;
    color: #94A3B8;
    background: rgba(255, 255, 255, 0.04);
    padding: 4px 10px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.reader-close-circle-btn {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.12);
    color: #FFFFFF;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.25s ease;
    box-shadow: none !important;
}

.reader-close-circle-btn:hover {
    background: #E06341;
    border-color: #E06341;
    transform: rotate(90deg);
}

/* Scroll Container */
.reader-scroll-container {
    flex: 1 1 auto;
    min-height: 0 !important;
    height: calc(100vh - 65px) !important;
    max-height: calc(100vh - 65px) !important;
    overflow-y: scroll !important;
    overscroll-behavior: contain !important;
    -webkit-overflow-scrolling: touch !important;
    touch-action: pan-y !important;
    padding: 30px 20px 80px 20px;
}

.reader-scroll-container::-webkit-scrollbar {
    width: 8px;
}

.reader-scroll-container::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.04);
}

.reader-scroll-container::-webkit-scrollbar-thumb {
    background: #E06341;
    border-radius: 4px;
}

.reader-scroll-container::-webkit-scrollbar-thumb:hover {
    background: #FF8F70;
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

html[data-theme="light"] .reader-reading-time {
    background: #F1F5F9;
    color: #475569;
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

html[data-theme="light"] .reader-footer-close-btn:hover {
    background: #E2E8F0;
}

</style>

<!-- ==========================================================================
     Dynamic Island Floating Header Navigation (Reference Image 2 Inspired)
     ========================================================================== -->
<header class="acad-island-navbar" id="dynamicIslandHome">
    <div class="island-inner">
        <!-- Brand / Identity with Logo Image (Reference Image 1) -->
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="island-brand" title="Beranda Resmi ACAD-CSIRT Indonesia">
            <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/acadcsirt-navbar-logo.jpg?v=20260916" alt="ACAD-CSIRT Logo" class="island-brand-img" />
        </a>

        <!-- Right Group: 7 Pillars Nav Links + Action Buttons + Theme Toggle -->
        <div class="island-right-group">
            <nav class="island-nav-menu">
                <a href="#about" class="island-link" data-target="about">About</a>
                <a href="#community" class="island-link" data-target="community">Community</a>
                <a href="#capability" class="island-link" data-target="capability">Capability</a>
                <a href="#incident" class="island-link" data-target="incident">Incident Response</a>
                <a href="#research" class="island-link" data-target="research">Research</a>
                <a href="#activities" class="island-link" data-target="activities">Events</a>
                <a href="#knowledge" class="island-link" data-target="knowledge">Knowledge</a>
            </nav>

            <div class="island-cta-wrap">
                <!-- Language Switcher Tab [ ID | EN ] -->
                <div class="island-lang-tab" id="acadLangTabHome" role="group" aria-label="Ganti Bahasa / Switch Language">
                    <button type="button" class="lang-tab-btn active" data-lang="id" onclick="window.__setAcadLanguage('id')" aria-label="Bahasa Indonesia">ID</button>
                    <button type="button" class="lang-tab-btn" data-lang="en" onclick="window.__setAcadLanguage('en')" aria-label="English">EN</button>
                </div>

                <button type="button" class="island-theme-toggle" id="acadThemeToggle" onclick="__toggleAcadTheme()" aria-label="Ganti Tema (Dark/Light)" title="Ganti Mode Tampilan (Dark/Light)">
                    <i class="fa-solid fa-sun icon-sun"></i>
                    <i class="fa-solid fa-moon icon-moon"></i>
                </button>
                <button type="button" class="island-mobile-toggle" id="homeMobileToggle" aria-label="Buka Menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Drawer Navigation (Synchronized 7 Pillars & CTAs) -->
    <div class="island-mobile-drawer" id="homeMobileDrawer">
        <a href="#about" class="island-drawer-link" data-target="about">About</a>
        <a href="#community" class="island-drawer-link" data-target="community">Community</a>
        <a href="#capability" class="island-drawer-link" data-target="capability">Capability</a>
        <a href="#incident" class="island-drawer-link" data-target="incident">Incident Response</a>
        <a href="#research" class="island-drawer-link" data-target="research">Research</a>
        <a href="#activities" class="island-drawer-link" data-target="activities">Events</a>
        <a href="#knowledge" class="island-drawer-link" data-target="knowledge">Knowledge</a>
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
            <button type="button" class="island-theme-toggle" id="acadMobileThemeToggle" onclick="__toggleAcadTheme()" aria-label="Ganti Tema">
                <i class="fa-solid fa-sun icon-sun"></i>
                <i class="fa-solid fa-moon icon-moon"></i>
            </button>
        </div>
    </div>
</header>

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
                <!-- Left Column: Official Institutional Identity & Mission (Image 2 style) -->
                <div class="col-lg-5 col-xl-5 hero-text-col">
                    <h1 class="hero-org-title">
                        Strengthening Cybersecurity <span class="highlight-text">for Indonesian Campuses</span>
                    </h1>

                    <p class="hero-org-lead">
                        Connecting university CSIRTs, researchers, government and industry to build a resilient academic cyber defense community.
                    </p>

                    <!-- Action Buttons Group (Matching Image 2) -->
                    <div class="hero-actions-group">
                        <button type="button" class="btn-org-primary hero-btn-join" onclick="__openJoinModal()" aria-label="Join The ACAD CSIRT Community">
                            <span>JOIN THE COMMUNITY</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>
                        <a href="#community" class="btn-org-secondary hero-btn-explore" aria-label="Explore Resources">
                            <span>EXPLORE RESOURCES</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>

                </div>

                <!-- Right Column: Interactive Indonesia Constellation Map matching Image 2 -->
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
                    <h2 class="about-heading">
                        Membangun Ketahanan Siber Akademik Kolektif untuk Melindungi Riset & Sivitas Kampus
                    </h2>
                    <p class="about-lead">
                        <strong>ACAD-CSIRT (Academic Computer Security Incident Response Team)</strong> adalah konsorsium koordinasi keamanan siber nirlaba yang mewadahi perguruan tinggi negeri dan swasta di seluruh Indonesia. Beroperasi di bawah koordinasi dan pembinaan <strong>Badan Siber dan Sandi Negara (BSSN)</strong>, ACAD-CSIRT hadir sebagai pusat sinergi tanggap insiden akademik terpadu.
                    </p>
                    <p class="about-desc">
                        Dimulai sejak 2011 dan diperkuat melalui Musyawarah Nasional 2022, konsorsium ini mendedikasikan perannya untuk mendampingi kampus-kampus mendirikan CSIRT institusi, standarisasi dokumen RFC 2350, sertifikasi Surat Tanda Registrasi (STR) BSSN, serta pertukaran intelijen ancaman siber antar-universitas.
                    </p>

                    <!-- Core Value Cards -->
                    <div class="about-pillars-grid">
                        <div class="about-pillar-card">
                            <div class="pillar-icon"><i class="fa-solid fa-people-roof"></i></div>
                            <div class="pillar-text">
                                <h5>Gotong Royong Nasional</h5>
                                <span>Mitigasi kolektif serangan siber dan perlindungan repositori karya ilmiah kampus.</span>
                            </div>
                        </div>
                        <div class="about-pillar-card">
                            <div class="pillar-icon"><i class="fa-solid fa-certificate"></i></div>
                            <div class="pillar-text">
                                <h5>Standarisasi Resmi BSSN</h5>
                                <span>Pendampingan pemenuhan standar TTIS, RFC 2350, dan kepatuhan UU PDP No. 27/2022.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Credibility Highlights & Key Info (Gambar Pertama: Aligned from Top of Heading) -->
                <div class="col-lg-5">
                    <div class="about-stats-showcase">
                        <div class="about-stat-box stat-primary">
                            <div class="stat-number">40+</div>
                            <div class="stat-label">Kampus Terhubung & Terbina</div>
                            <div class="stat-sub">Jejaring PTN & PTS aktif di seluruh provinsi Indonesia</div>
                        </div>

                        <div class="about-meta-list">
                            <div class="meta-item">
                                <div>
                                    <span class="m-title">Sejarah Panjang Sejak 2011</span>
                                    <span class="m-desc">Dari rintisan awal akademisi perintis hingga rekonsiliasi Munas II dan Summit Nasional.</span>
                                </div>
                            </div>
                            <div class="meta-item">
                                <div>
                                    <span class="m-title">Regulasi Resmi BSSN</span>
                                    <span class="m-desc">Merujuk Peraturan BSSN No. 10/2020 dan mandat UU No. 27/2022 (PDP).</span>
                                </div>
                            </div>
                            <div class="meta-item">
                                <div>
                                    <span class="m-title">Kepemimpinan Terpercaya</span>
                                    <span class="m-desc">Dipimpin Prof. Richardus Eko Indrajit bersama pakar siber universitas se-Indonesia.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Full-Width Row: Linimasa Sejarah ACAD-CSIRT (Gambar Ketiga) spanning full width -->
            <div class="row">
                <div class="col-12">
                    <!-- Mini Timeline Horizontal Path (Linimasa Sejarah ACAD-CSIRT 1998-2026) -->
                    <div class="acad-mini-timeline-container" id="acadMiniTimeline">
                        <div class="mini-tl-header">
                            <div class="mini-tl-title-group">
                                <span class="mini-tl-hint"><i class="fa-solid fa-arrows-left-right"></i> Geser horizontal untuk menjelajah linimasa</span>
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
                                <!-- Node 1: 1998 -->
                                <div class="mini-tl-card-item" data-index="0">
                                    <div class="mini-tl-node-wrap">
                                        <div class="mini-tl-node"></div>
                                        <div class="mini-tl-stalk"></div>
                                    </div>
                                    <div class="mini-tl-card">
                                        <div class="acad-item-top">
                                            <span class="acad-date-tag"><i class="fa-regular fa-calendar"></i> 1998</span>
                                            <span class="acad-citation-badge">Pionir Sektoral</span>
                                        </div>
                                        <h4 class="mini-tl-item-title">ID-CERT Founded by Academia</h4>
                                        <p class="mini-tl-item-desc">
                                            Prof. Budi Rahardjo (Universitas Indonesia) establishes Indonesia’s first Computer Emergency Response Team (ID-CERT), providing voluntary community incident response for national cybersecurity incidents.
                                        </p>
                                        <div class="mini-tl-item-meta">
                                            <i class="fa-solid fa-users"></i> Key Actors: <span>Prof. Budi Rahardjo, ID-CERT, UI</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Node 2: Apr 2010 -->
                                <div class="mini-tl-card-item" data-index="1">
                                    <div class="mini-tl-node-wrap">
                                        <div class="mini-tl-node"></div>
                                        <div class="mini-tl-stalk"></div>
                                    </div>
                                    <div class="mini-tl-card">
                                        <div class="acad-item-top">
                                            <span class="acad-date-tag"><i class="fa-regular fa-calendar"></i> Apr 2010</span>
                                            <span class="acad-citation-badge">Inisiatif Nasional</span>
                                        </div>
                                        <h4 class="mini-tl-item-title">National Information Security Coordination</h4>
                                        <p class="mini-tl-item-desc">
                                            The Indonesian Government through Kominfo forms the National InfoSec Coordination Team to orchestrate cyber defense across critical infrastructure, laying groundwork for institutional CSIRT collaboration.
                                        </p>
                                        <div class="mini-tl-item-meta">
                                            <i class="fa-solid fa-landmark"></i> Key Actors: <span>Govt (Ministry of Kominfo)</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Node 3: 2012 (ID-SIRTII) -->
                                <div class="mini-tl-card-item" data-index="2">
                                    <div class="mini-tl-node-wrap">
                                        <div class="mini-tl-node"></div>
                                        <div class="mini-tl-stalk"></div>
                                    </div>
                                    <div class="mini-tl-card">
                                        <div class="acad-item-top">
                                            <span class="acad-date-tag"><i class="fa-regular fa-calendar"></i> 2012</span>
                                            <span class="acad-citation-badge">Regulasi Kominfo</span>
                                        </div>
                                        <h4 class="mini-tl-item-title">ID-SIRTII/CC Formalized by Regulation</h4>
                                        <p class="mini-tl-item-desc">
                                            Ministerial Regulation No. 8/2012 officially establishes ID-SIRTII/CC as statutory national coordinator, building collaborative channels with academic computer security practitioners.
                                        </p>
                                        <div class="mini-tl-item-meta">
                                            <i class="fa-solid fa-scale-balanced"></i> Key Actors: <span>Kominfo, ID-SIRTII/CC</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Node 4: 2012 (ID-ACAD-CSIRT) -->
                                <div class="mini-tl-card-item" data-index="3">
                                    <div class="mini-tl-node-wrap">
                                        <div class="mini-tl-node"></div>
                                        <div class="mini-tl-stalk"></div>
                                    </div>
                                    <div class="mini-tl-card">
                                        <div class="acad-item-top">
                                            <span class="acad-date-tag"><i class="fa-regular fa-calendar"></i> 2012</span>
                                            <span class="acad-citation-badge">Jejaring Kampus</span>
                                        </div>
                                        <h4 class="mini-tl-item-title">Formation of ID-ACAD-CSIRT Network</h4>
                                        <p class="mini-tl-item-desc">
                                            The Indonesia Academic CSIRT (ID-ACAD-CSIRT) network becomes active, uniting campus IT personnel across ~40 member universities to share threat telemetry and incident handling guidance.
                                        </p>
                                        <div class="mini-tl-item-meta">
                                            <i class="fa-solid fa-graduation-cap"></i> Key Actors: <span>Academia (~40 Universities)</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Node 5: Feb 2019 -->
                                <div class="mini-tl-card-item" data-index="4">
                                    <div class="mini-tl-node-wrap">
                                        <div class="mini-tl-node"></div>
                                        <div class="mini-tl-stalk"></div>
                                    </div>
                                    <div class="mini-tl-card">
                                        <div class="acad-item-top">
                                            <span class="acad-date-tag"><i class="fa-regular fa-calendar"></i> Feb 2019</span>
                                            <span class="acad-citation-badge">CSIRT Perintis</span>
                                        </div>
                                        <h4 class="mini-tl-item-title">NF-CERT Launch at STT-Nurul Fikri</h4>
                                        <p class="mini-tl-item-desc">
                                            STT Terpadu Nurul Fikri in Jakarta formally inaugurates NF-CERT as an institutional campus CSIRT, supported by ID-SIRTII/CC and with technical collaboration from JPCERT/CC.
                                        </p>
                                        <div class="mini-tl-item-meta">
                                            <i class="fa-solid fa-building-shield"></i> Key Actors: <span>STT-NF, ID-SIRTII/CC, JPCERT</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Node 6: 26 Aug 2022 -->
                                <div class="mini-tl-card-item" data-index="5">
                                    <div class="mini-tl-node-wrap">
                                        <div class="mini-tl-node"></div>
                                        <div class="mini-tl-stalk"></div>
                                    </div>
                                    <div class="mini-tl-card">
                                        <div class="acad-item-top">
                                            <span class="acad-date-tag"><i class="fa-regular fa-calendar"></i> 26 Aug 2022</span>
                                            <span class="acad-citation-badge">Registrasi TTIS</span>
                                        </div>
                                        <h4 class="mini-tl-item-title">UK Maranatha CSIRT Formed</h4>
                                        <p class="mini-tl-item-desc">
                                            Universitas Kristen Maranatha establishes its institutional CSIRT through its Faculty of Information Technology, holding official audience and technical alignment with BSSN.
                                        </p>
                                        <div class="mini-tl-item-meta">
                                            <i class="fa-solid fa-handshake"></i> Key Actors: <span>UK Maranatha, BSSN</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Node 7: 29 Oct 2022 -->
                                <div class="mini-tl-card-item" data-index="6">
                                    <div class="mini-tl-node-wrap">
                                        <div class="mini-tl-node"></div>
                                        <div class="mini-tl-stalk"></div>
                                    </div>
                                    <div class="mini-tl-card">
                                        <div class="acad-item-top">
                                            <span class="acad-date-tag"><i class="fa-regular fa-calendar"></i> 29 Oct 2022</span>
                                            <span class="acad-citation-badge">Munas II Bandung</span>
                                        </div>
                                        <h4 class="mini-tl-item-title">Acad-CSIRT Munas II (National Meeting)</h4>
                                        <p class="mini-tl-item-desc">
                                            National conference “Build National Acad-CSIRT” convened at Maranatha University with APNIC participation, electing Prof. Richardus Eko Indrajit and revitalizing national consortia.
                                        </p>
                                        <div class="mini-tl-item-meta">
                                            <i class="fa-solid fa-landmark-flag"></i> Key Actors: <span>74 Universities, APNIC, BSSN</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Node 8: 15 Sep 2026 -->
                                <div class="mini-tl-card-item" data-index="7">
                                    <div class="mini-tl-node-wrap">
                                        <div class="mini-tl-node"></div>
                                        <div class="mini-tl-stalk"></div>
                                    </div>
                                    <div class="mini-tl-card">
                                        <div class="acad-item-top">
                                            <span class="acad-date-tag"><i class="fa-regular fa-calendar"></i> 15 Sep 2026</span>
                                            <span class="acad-citation-badge">SOC Hub Nasional</span>
                                        </div>
                                        <h4 class="mini-tl-item-title">Modern Cyber Shield & SOC Hub</h4>
                                        <p class="mini-tl-item-desc">
                                            Modern Higher Ed Security Operations Center operationalized, linking campus telemetry, automated incident triage, and verified RFC 2350 standards under national coordination.
                                        </p>
                                        <div class="mini-tl-item-meta">
                                            <i class="fa-solid fa-shield-halved"></i> Key Actors: <span>ACAD-CSIRT Consortium, SGU, BSSN</span>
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
                        <span class="discover-hint"><i class="fa-solid fa-clock-rotate-left"></i> Pelajari rekam jejak, kronologi sejarah (1998–2026), & regulasi CSIRT</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Section 2: Direktori & Ekosistem Komunitas CSIRT Kampus (#community & #network)
         ========================================================================== -->
    <section class="acad-network-section" id="community">
        <span id="network" style="position: relative; top: -100px; display: block; visibility: hidden;"></span>
        <div class="container">
            <div class="section-header-block">
                <h2>Jejaring & Direktori CSIRT Perguruan Tinggi Indonesia</h2>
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
                    <div class="network-vertical-stats" id="networkVerticalStats">
                        <div class="v-stat-item" id="vStatItemUniv">
                            <div class="v-stat-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                            <div class="v-stat-content">
                                <span class="v-stat-num" id="vStatUnivNum">40+</span>
                                <span class="v-stat-label" id="vStatUnivLabel">Perguruan Tinggi Anggota</span>
                            </div>
                        </div>
                        <div class="v-stat-item" id="vStatItemChapters">
                            <div class="v-stat-icon"><i class="fa-solid fa-certificate"></i></div>
                            <div class="v-stat-content">
                                <span class="v-stat-num" id="vStatChaptersNum">20+</span>
                                <span class="v-stat-label" id="vStatChaptersLabel">CSIRT Berstatus STR BSSN</span>
                            </div>
                        </div>
                        <div class="v-stat-item" id="vStatItemRegions">
                            <div class="v-stat-icon"><i class="fa-solid fa-map-location-dot"></i></div>
                            <div class="v-stat-content">
                                <span class="v-stat-num" id="vStatRegionsNum">38</span>
                                <span class="v-stat-label" id="vStatRegionsLabel">Provinsi Terjangkau</span>
                            </div>
                        </div>
                        <div class="v-stat-item" id="vStatItemMission">
                            <div class="v-stat-icon"><i class="fa-solid fa-shield-halved"></i></div>
                            <div class="v-stat-content">
                                <span class="v-stat-num" id="vStatMissionNum">4</span>
                                <span class="v-stat-label" id="vStatMissionLabel">Layanan: IR • SOC • Riset • Edu</span>
                            </div>
                        </div>
                    </div>

                    <div class="network-cta-wrap">
                        <a href="#campusDirectoryGrid" class="network-view-map-btn" id="btnExploreDirectory">
                            <span>JELAJAHI DIREKTORI KAMPUS</span>
                            <i class="fa-solid fa-arrow-down"></i>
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
                                <span class="n-dot dot-univ"></span>
                                <span>CSIRT Aktif (STR BSSN)</span>
                            </div>
                            <div class="n-legend-item">
                                <span class="n-dot dot-hub"></span>
                                <span>Tahap Pembentukan TTIS</span>
                            </div>
                            <div class="n-legend-item">
                                <span class="n-dot dot-partner"></span>
                                <span>Mitra Kolaborasi (BSSN &amp; Industri)</span>
                            </div>
                        </div>

                        <!-- Floating Tooltip on Map -->
                        <div class="network-map-tooltip" id="networkMapTooltip" style="display: none;">
                            <div class="n-tt-title" id="nTooltipTitle">Wilayah Jawa &amp; DIY</div>
                            <div class="n-tt-desc" id="nTooltipDesc">24+ Kampus Terhubung • UGM, UK Maranatha, UMY, UI, ITS</div>
                        </div>
                    </div>

                    <!-- Right Column: Vertical Region Selector Cards -->
                    <div class="network-col-selectors">
                        <button type="button" class="region-select-card active" data-region="all" title="Tampilkan Semua Wilayah">
                            <div class="region-card-icon"><i class="fa-solid fa-globe"></i></div>
                            <div class="region-card-info">
                                <span class="region-card-name">Semua Wilayah</span>
                            </div>
                        </button>

                        <button type="button" class="region-select-card" data-region="sumatera">
                            <div class="region-card-icon">
                                <svg viewBox="0 0 24 24" class="mini-island-svg"><path d="M5 2 L9 5 L11 10 L15 16 L18 21 L16 22 L13 18 L9 13 L6 8 L4 4 Z" fill="currentColor"/></svg>
                            </div>
                            <div class="region-card-info">
                                <span class="region-card-name">Sumatera</span>
                            </div>
                        </button>

                        <button type="button" class="region-select-card" data-region="jawa">
                            <div class="region-card-icon">
                                <svg viewBox="0 0 24 24" class="mini-island-svg"><path d="M2 13 L7 12 L13 13 L19 15 L22 16 L19 17 L14 16 L8 15 L2 14 Z" fill="currentColor"/></svg>
                            </div>
                            <div class="region-card-info">
                                <span class="region-card-name">Jawa</span>
                            </div>
                        </button>

                        <button type="button" class="region-select-card" data-region="kalimantan">
                            <div class="region-card-icon">
                                <svg viewBox="0 0 24 24" class="mini-island-svg"><path d="M6 6 L12 4 L17 6 L20 11 L18 19 L12 21 L7 18 L4 12 Z" fill="currentColor"/></svg>
                            </div>
                            <div class="region-card-info">
                                <span class="region-card-name">Kalimantan</span>
                            </div>
                        </button>

                        <button type="button" class="region-select-card" data-region="sulawesi">
                            <div class="region-card-icon">
                                <svg viewBox="0 0 24 24" class="mini-island-svg"><path d="M14 2 L19 4 L14 8 L13 12 L17 14 L18 19 L13 17 L11 22 L9 18 L11 11 L9 7 Z" fill="currentColor"/></svg>
                            </div>
                            <div class="region-card-info">
                                <span class="region-card-name">Sulawesi</span>
                            </div>
                        </button>

                        <button type="button" class="region-select-card" data-region="bali-nusra">
                            <div class="region-card-icon">
                                <svg viewBox="0 0 24 24" class="mini-island-svg"><circle cx="4" cy="14" r="2.5" fill="currentColor"/><circle cx="10" cy="14" r="2.2" fill="currentColor"/><circle cx="17" cy="14" r="2.5" fill="currentColor"/><circle cx="21" cy="15" r="1.8" fill="currentColor"/></svg>
                            </div>
                            <div class="region-card-info">
                                <span class="region-card-name">Bali &amp; Nusa Tenggara</span>
                            </div>
                        </button>

                        <button type="button" class="region-select-card" data-region="nasional">
                            <div class="region-card-icon">
                                <svg viewBox="0 0 24 24" class="mini-island-svg"><path d="M3 8 C5 6 9 8 11 9 L15 8 L19 10 L22 13 L19 18 L14 17 L8 14 Z" fill="currentColor"/></svg>
                            </div>
                            <div class="region-card-info">
                                <span class="region-card-name">Maluku &amp; Papua</span>
                            </div>
                        </button>
                    </div>
                </div>

            <!-- Directory Section Header & Ultra-Compact Executive Filter Suite -->
            <div class="directory-section-header" id="campusDirectoryGrid">
                <div class="dir-header-top-row">
                    <div class="dir-header-title-wrap">
                        <div class="dir-kicker-badge"><i class="fa-solid fa-shield-halved"></i> DIREKTORI RESMI TTIS PERGURUAN TINGGI</div>
                        <h3>Direktori Jejaring CSIRT Perguruan Tinggi Indonesia</h3>
                        <p>Eksplorasi profil resmi CSIRT kampus, status Surat Tanda Registrasi (STR) BSSN, asal provinsi, dan spektrum kapabilitas pertahanan siber.</p>
                    </div>
                </div>

                <!-- Ultra-Compact 2-Row Executive Filter Suite -->
                <div class="dir-filter-suite" id="dirFilterSuite">
                    <!-- Row 1: Search + Status + Type + View Switcher -->
                    <div class="dir-search-row">
                        <div class="dir-search-box-wrap">
                            <i class="fa-solid fa-magnifying-glass dir-search-icon"></i>
                            <input type="text" id="dirLiveSearchInput" class="dir-search-input" oninput="filterDirectory()" placeholder="Cari universitas, unit CSIRT, provinsi..." autocomplete="off">
                            <button type="button" id="dirSearchClearBtn" class="dir-search-clear" onclick="clearDirectorySearch()" title="Hapus pencarian" style="display: none;">
                                <i class="fa-solid fa-circle-xmark"></i>
                            </button>
                        </div>

                        <div class="dir-quick-filters">
                            <div class="dir-select-wrap">
                                <label for="dirStatusSelect" class="dir-select-label"><i class="fa-solid fa-certificate"></i> Status:</label>
                                <select id="dirStatusSelect" class="dir-select-pill" onchange="filterDirectory()">
                                    <option value="all">Semua Status</option>
                                    <option value="active">Aktif (STR BSSN)</option>
                                    <option value="dev">Tahap Pembentukan</option>
                                </select>
                            </div>
                            <div class="dir-select-wrap">
                                <label for="dirTypeSelect" class="dir-select-label"><i class="fa-solid fa-building-columns"></i> Tipe:</label>
                                <select id="dirTypeSelect" class="dir-select-pill" onchange="filterDirectory()">
                                    <option value="all">Semua Tipe</option>
                                    <option value="ptn">PTN (Negeri)</option>
                                    <option value="pts">PTS (Swasta)</option>
                                    <option value="nasional">Nasional</option>
                                </select>
                            </div>
                        </div>

                        <div class="dir-view-toggle">
                            <button type="button" class="dir-toggle-btn active" id="btnViewCards" onclick="switchDirectoryView('cards')" title="Tampilan Kartu">
                                <i class="fa-solid fa-grip"></i> <span>Kartu</span>
                            </button>
                            <button type="button" class="dir-toggle-btn" id="btnViewTable" onclick="switchDirectoryView('table')" title="Tampilan Tabel Direktori">
                                <i class="fa-solid fa-table-list"></i> <span>Tabel</span>
                            </button>
                        </div>
                    </div>

                    <!-- Row 2: Region Pills + Result Summary Info & Reset Button in ONE Line -->
                    <div class="dir-region-pills-row">
                        <div class="dir-region-left-group">
                            <span class="dir-region-label"><i class="fa-solid fa-map-location-dot"></i> Wilayah:</span>
                            <div class="dir-region-pills-scroll" id="dirRegionPills">
                                <button type="button" class="dir-pill-btn active" data-region="all" onclick="activateRegion('all')">
                                    <i class="fa-solid fa-globe"></i> Semua <span class="pill-count">9</span>
                                </button>
                                <button type="button" class="dir-pill-btn" data-region="jawa" onclick="activateRegion('jawa')">
                                    <i class="fa-solid fa-mountain-city"></i> Jawa <span class="pill-count">4</span>
                                </button>
                                <button type="button" class="dir-pill-btn" data-region="sumatera" onclick="activateRegion('sumatera')">
                                    <i class="fa-solid fa-tree"></i> Sumatera <span class="pill-count">1</span>
                                </button>
                                <button type="button" class="dir-pill-btn" data-region="kalimantan" onclick="activateRegion('kalimantan')">
                                    <i class="fa-solid fa-compass"></i> Kalimantan <span class="pill-count">1</span>
                                </button>
                                <button type="button" class="dir-pill-btn" data-region="sulawesi" onclick="activateRegion('sulawesi')">
                                    <i class="fa-solid fa-water"></i> Sulawesi <span class="pill-count">1</span>
                                </button>
                                <button type="button" class="dir-pill-btn" data-region="bali-nusra" onclick="activateRegion('bali-nusra')">
                                    <i class="fa-solid fa-sun"></i> Bali-Nusra <span class="pill-count">1</span>
                                </button>
                                <button type="button" class="dir-pill-btn" data-region="nasional" onclick="activateRegion('nasional')">
                                    <i class="fa-solid fa-shield-halved"></i> Nasional <span class="pill-count">1</span>
                                </button>
                            </div>
                        </div>

                        <div class="dir-results-summary-row">
                            <div class="dir-result-counter">
                                <i class="fa-solid fa-circle-check" style="color: #10B981;"></i> <strong id="dirFilteredCount">9</strong> CSIRT
                            </div>
                            <button type="button" id="dirResetFiltersBtn" class="dir-reset-btn" onclick="resetDirectoryFilters()" style="display: none;">
                                <i class="fa-solid fa-rotate-left"></i> Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Card View: 5 Structured Points (University | Province | CSIRT | Status | Services) -->
            <div class="network-campus-grid" id="campusCardsContainer">
                <!-- UGM (Jawa) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('ugm')" data-campus-id="ugm" data-type="ptn" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UGM-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-ugm.png?v=20260916" alt="Logo Universitas Gadjah Mada" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">Universitas Gadjah Mada (UGM)</h4>
                        
                        <!-- 5 Structured Points matching Supervisor Example -->
                        <div class="campus-points-box">
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-building-columns"></i> University:</span>
                                <span class="cp-val">Universitas Gadjah Mada</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-location-dot"></i> Province:</span>
                                <span class="cp-val">D.I. Yogyakarta</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-shield-halved"></i> CSIRT:</span>
                                <span class="cp-val cp-highlight">UGM-CSIRT</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val cp-status-active">Aktif • STR BSSN No. 040/2023</span>
                            </div>
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Services:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span>
                                    <span class="cp-svc-tag">SOC Ops</span>
                                    <span class="cp-svc-tag">Riset Siber</span>
                                    <span class="cp-svc-tag">Edukasi</span>
                                </div>
                            </div>
                        </div>

                        <p class="campus-desc">PTN pertama di Indonesia yang meraih Surat Tanda Registrasi (STR) CSIRT resmi dari BSSN di bawah kepemimpinan Dit. DSSDI UGM.</p>
                    </div>
                    <div class="campus-footer">
                        <button type="button" class="acad-link-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('ugm')" data-campus-id="ugm">Lihat Profil CSIRT <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>

                <!-- UK Maranatha (Jawa) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('maranatha')" data-campus-id="maranatha" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi Maranatha-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-maranatha.png?v=20260916" alt="Logo Universitas Kristen Maranatha" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">Universitas Kristen Maranatha</h4>
                        
                        <!-- 5 Structured Points matching Supervisor Example -->
                        <div class="campus-points-box">
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-building-columns"></i> University:</span>
                                <span class="cp-val">Universitas Kristen Maranatha</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-location-dot"></i> Province:</span>
                                <span class="cp-val">Jawa Barat</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-shield-halved"></i> CSIRT:</span>
                                <span class="cp-val cp-highlight">Maranatha-CSIRT</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val cp-status-active">Aktif • STR BSSN No. 054/2023</span>
                            </div>
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Services:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span>
                                    <span class="cp-svc-tag">SOC Ops</span>
                                    <span class="cp-svc-tag">Edukasi</span>
                                </div>
                            </div>
                        </div>

                        <p class="campus-desc">Tuan rumah Munas II ACAD-CSIRT (2022) dan ACAD-CSIRT Summit 2025. Terdaftar resmi di BSSN melalui Fakultas Teknologi Informasi.</p>
                    </div>
                    <div class="campus-footer">
                        <button type="button" class="acad-link-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('maranatha')" data-campus-id="maranatha">Lihat Profil CSIRT <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>

                <!-- UMY (Jawa) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('umy')" data-campus-id="umy" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UMY-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-umy.png?v=20260916" alt="Logo Univ. Muhammadiyah Yogyakarta" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">Univ. Muhammadiyah Yogyakarta</h4>
                        
                        <!-- 5 Structured Points matching Supervisor Example -->
                        <div class="campus-points-box">
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-building-columns"></i> University:</span>
                                <span class="cp-val">Univ. Muhammadiyah Yogyakarta</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-location-dot"></i> Province:</span>
                                <span class="cp-val">D.I. Yogyakarta</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-shield-halved"></i> CSIRT:</span>
                                <span class="cp-val cp-highlight">UMY-CSIRT</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val cp-status-active">Aktif • STR BSSN No. 004/2026</span>
                            </div>
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Services:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span>
                                    <span class="cp-svc-tag">SOC Ops</span>
                                    <span class="cp-svc-tag">Edukasi</span>
                                </div>
                            </div>
                        </div>

                        <p class="campus-desc">Institusi Muhammadiyah/Aisyiyah ke-3 yang tersertifikasi CSIRT oleh BSSN. Dipimpin Dr. Nur Hayati dengan kesiapsiagaan mitigasi insiden terpadu.</p>
                    </div>
                    <div class="campus-footer">
                        <button type="button" class="acad-link-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('umy')" data-campus-id="umy">Lihat Profil CSIRT <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>

                <!-- Unram (Bali-Nusra) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('unram')" data-campus-id="unram" data-type="ptn" data-region="bali-nusra" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UNRAM-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-unram.png?v=20260916" alt="Logo Universitas Mataram" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">Universitas Mataram (Unram)</h4>
                        
                        <!-- 5 Structured Points matching Supervisor Example -->
                        <div class="campus-points-box">
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-building-columns"></i> University:</span>
                                <span class="cp-val">Universitas Mataram</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-location-dot"></i> Province:</span>
                                <span class="cp-val">Nusa Tenggara Barat</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-shield-halved"></i> CSIRT:</span>
                                <span class="cp-val cp-highlight">UNRAM-CSIRT</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val cp-status-active">Aktif • STR BSSN No. 021/2026</span>
                            </div>
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Services:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span>
                                    <span class="cp-svc-tag">SOC Ops</span>
                                    <span class="cp-svc-tag">Edukasi</span>
                                </div>
                            </div>
                        </div>

                        <p class="campus-desc">Node strategis wilayah Nusa Tenggara Barat yang telah berstatus STR BSSN untuk memperkuat pertahanan siber kawasan Indonesia Tengah.</p>
                    </div>
                    <div class="campus-footer">
                        <button type="button" class="acad-link-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('unram')" data-campus-id="unram">Lihat Profil CSIRT <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>

                <!-- UNAND (Sumatera) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('unand')" data-campus-id="unand" data-type="ptn" data-region="sumatera" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UNAND-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <div class="univ-placeholder-badge" style="background:#0F172A; color:#EB5E28; font-weight:800; width:44px; height:44px; border-radius:10px; display:flex; align-items:center; justify-content:center; border:1px solid rgba(235,94,40,0.35);">UA</div>
                            </div>
                            <span class="campus-status-pill status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">Universitas Andalas (UNAND)</h4>
                        
                        <!-- 5 Structured Points matching Supervisor Example -->
                        <div class="campus-points-box">
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-building-columns"></i> University:</span>
                                <span class="cp-val">Universitas Andalas</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-location-dot"></i> Province:</span>
                                <span class="cp-val">Sumatera Barat</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-shield-halved"></i> CSIRT:</span>
                                <span class="cp-val cp-highlight">UNAND-CSIRT</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val cp-status-active">Aktif • STR BSSN No. 035/2024</span>
                            </div>
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Services:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span>
                                    <span class="cp-svc-tag">SOC Ops</span>
                                    <span class="cp-svc-tag">Riset</span>
                                </div>
                            </div>
                        </div>

                        <p class="campus-desc">Tim tanggap insiden siber perguruan tinggi perintis di pulau Sumatera dengan pembinaan berkelanjutan dari BSSN dan ACAD-CSIRT.</p>
                    </div>
                    <div class="campus-footer">
                        <button type="button" class="acad-link-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('unand')" data-campus-id="unand">Lihat Profil CSIRT <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>

                <!-- ITK (Kalimantan) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('itk')" data-campus-id="itk" data-type="ptn" data-region="kalimantan" data-status="dev" role="button" tabindex="0" title="Klik untuk melihat profil persiapan ITK-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <div class="univ-placeholder-badge" style="background:#0F172A; color:#0D9488; font-weight:800; width:44px; height:44px; border-radius:10px; display:flex; align-items:center; justify-content:center; border:1px solid rgba(13,148,136,0.35);">ITK</div>
                            </div>
                            <span class="campus-status-pill status-dev"><i class="fa-solid fa-clock"></i> Tahap Pembentukan</span>
                        </div>
                        <h4 class="campus-name">Institut Teknologi Kalimantan (ITK)</h4>
                        
                        <!-- 5 Structured Points matching Supervisor Example -->
                        <div class="campus-points-box">
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-building-columns"></i> University:</span>
                                <span class="cp-val">Institut Teknologi Kalimantan</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-location-dot"></i> Province:</span>
                                <span class="cp-val">Kalimantan Timur</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-shield-halved"></i> CSIRT:</span>
                                <span class="cp-val cp-highlight">ITK-CSIRT</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val cp-status-dev">Proses Registrasi TTIS BSSN</span>
                            </div>
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Services:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span>
                                    <span class="cp-svc-tag">Riset Siber</span>
                                </div>
                            </div>
                        </div>

                        <p class="campus-desc">Node strategis di Kalimantan Timur dalam pendampingan pembentukan TTIS oleh ACAD-CSIRT dan BSSN menyongsong kesiapan siber IKN.</p>
                    </div>
                    <div class="campus-footer">
                        <button type="button" class="acad-link-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('itk')" data-campus-id="itk">Lihat Profil CSIRT <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>

                <!-- UNHAS (Sulawesi) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('unhas')" data-campus-id="unhas" data-type="ptn" data-region="sulawesi" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi UNHAS-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <div class="univ-placeholder-badge" style="background:#0F172A; color:#EB5E28; font-weight:800; width:44px; height:44px; border-radius:10px; display:flex; align-items:center; justify-content:center; border:1px solid rgba(235,94,40,0.35);">UH</div>
                            </div>
                            <span class="campus-status-pill status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">Universitas Hasanuddin (UNHAS)</h4>
                        
                        <!-- 5 Structured Points matching Supervisor Example -->
                        <div class="campus-points-box">
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-building-columns"></i> University:</span>
                                <span class="cp-val">Universitas Hasanuddin</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-location-dot"></i> Province:</span>
                                <span class="cp-val">Sulawesi Selatan</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-shield-halved"></i> CSIRT:</span>
                                <span class="cp-val cp-highlight">UNHAS-CSIRT</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val cp-status-active">Aktif • STR BSSN No. 018/2024</span>
                            </div>
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Services:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span>
                                    <span class="cp-svc-tag">SOC Ops</span>
                                    <span class="cp-svc-tag">Riset</span>
                                </div>
                            </div>
                        </div>

                        <p class="campus-desc">Node pertahanan siber utama di Sulawesi dan Kawasan Timur Indonesia (KTI) yang telah teregistrasi resmi di BSSN.</p>
                    </div>
                    <div class="campus-footer">
                        <button type="button" class="acad-link-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('unhas')" data-campus-id="unhas">Lihat Profil CSIRT <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>

                <!-- Unika Atma Jaya Jakarta (Jawa) -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('atmajaya')" data-campus-id="atmajaya" data-type="pts" data-region="jawa" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi AtmaJaya-CSIRT">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-atmajaya.png?v=20260916" alt="Logo Unika Atma Jaya Jakarta" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span>
                        </div>
                        <h4 class="campus-name">Unika Atma Jaya Jakarta</h4>
                        
                        <!-- 5 Structured Points matching Supervisor Example -->
                        <div class="campus-points-box">
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-building-columns"></i> University:</span>
                                <span class="cp-val">Unika Atma Jaya Jakarta</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-location-dot"></i> Province:</span>
                                <span class="cp-val">DKI Jakarta</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-shield-halved"></i> CSIRT:</span>
                                <span class="cp-val cp-highlight">AtmaJaya-CSIRT</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val cp-status-active">Aktif • STR BSSN No. 043/2025</span>
                            </div>
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Services:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span>
                                    <span class="cp-svc-tag">SOC Ops</span>
                                    <span class="cp-svc-tag">Edukasi</span>
                                </div>
                            </div>
                        </div>

                        <p class="campus-desc">Diresmikan oleh Kepala BSSN pada Juli 2025 sebagai bagian dari 43 unit CSIRT terpadu untuk penguatan ketahanan siber kampus ibu kota.</p>
                    </div>
                    <div class="campus-footer">
                        <button type="button" class="acad-link-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('atmajaya')" data-campus-id="atmajaya">Lihat Profil CSIRT <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>

                <!-- ACAD-CSIRT Konsorsium Nasional -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('acadcsirt')" data-campus-id="acadcsirt" data-type="nasional" data-region="nasional" data-status="active" role="button" tabindex="0" title="Klik untuk melihat profil resmi ACAD-CSIRT Indonesia">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-acadcsirt.png?v=20260916" alt="Logo ACAD-CSIRT Indonesia" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill status-active"><i class="fa-solid fa-shield"></i> Terdaftar Nasional</span>
                        </div>
                        <h4 class="campus-name">ACAD-CSIRT Indonesia</h4>
                        
                        <!-- 5 Structured Points matching Supervisor Example -->
                        <div class="campus-points-box">
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-building-columns"></i> University:</span>
                                <span class="cp-val">ACAD-CSIRT Indonesia (Konsorsium)</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-location-dot"></i> Province:</span>
                                <span class="cp-val">Nasional (Pusat Koordinasi)</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-shield-halved"></i> CSIRT:</span>
                                <span class="cp-val cp-highlight">ACAD-CSIRT Pusat</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val cp-status-active">Koordinator Nasional • Sektor Pendidikan</span>
                            </div>
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Services:</span>
                                <div class="cp-services-list">
                                    <span class="cp-svc-tag">Incident Response</span>
                                    <span class="cp-svc-tag">SOC Ops</span>
                                    <span class="cp-svc-tag">Riset</span>
                                    <span class="cp-svc-tag">Advokasi</span>
                                </div>
                            </div>
                        </div>

                        <p class="campus-desc">Entitas koordinasi nirlaba nasional dipimpin Prof. Richardus Eko Indrajit yang memayungi pembinaan, pelatihan, dan advokasi keamanan siber pendidikan tinggi.</p>
                    </div>
                    <div class="campus-footer">
                        <button type="button" class="acad-link-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('acadcsirt')" data-campus-id="acadcsirt">Lihat Profil CSIRT <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>

            <!-- Empty State for Search & Filter (Cards & Table) -->
            <div class="dir-empty-state" id="dirEmptyState" style="display: none;">
                <div class="dir-empty-icon"><i class="fa-solid fa-magnifying-glass-minus"></i></div>
                <h4>Tidak Ada Institusi CSIRT yang Cocok</h4>
                <p>Tidak ditemukan data kampus yang sesuai dengan kata kunci atau filter saat ini. Silakan coba kata kunci lain atau setel ulang filter.</p>
                <button type="button" class="btn-org-secondary" id="btnEmptyReset" onclick="resetDirectoryFilters()">
                    <i class="fa-solid fa-rotate-left"></i> Setel Ulang Filter
                </button>
            </div>

            <!-- Table View: Exact 5 Columns matching Supervisor Example (University | Province | CSIRT | Status | Services) -->
            <div class="network-directory-table-wrap" id="campusDirectoryTableWrap" style="display: none;">
                <div class="table-responsive">
                    <table class="csirt-directory-table" id="csirtDirectoryTable">
                        <thead>
                            <tr>
                                <th><i class="fa-solid fa-building-columns"></i> University</th>
                                <th><i class="fa-solid fa-location-dot"></i> Province</th>
                                <th><i class="fa-solid fa-shield-halved"></i> CSIRT</th>
                                <th><i class="fa-solid fa-circle-check"></i> Status</th>
                                <th><i class="fa-solid fa-layer-group"></i> Services</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- UGM -->
                            <tr class="clickable-csirt-row" onclick="openCampusModal('ugm')" data-campus-id="ugm" data-region="jawa" data-type="ptn" data-status="active" role="button" tabindex="0" title="Klik baris untuk melihat profil resmi UGM-CSIRT">
                                <td>
                                    <div class="tbl-univ-cell">
                                        <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-ugm.png?v=20260916" alt="UGM" class="tbl-univ-logo" />
                                        <div>
                                            <strong>Universitas Gadjah Mada (UGM)</strong>
                                            <span class="tbl-sub-type">PTN • D.I. Yogyakarta</span>
                                        </div>
                                    </div>
                                </td>
                                <td>D.I. Yogyakarta</td>
                                <td><span class="tbl-csirt-tag">UGM-CSIRT</span></td>
                                <td><span class="tbl-status-badge status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span></td>
                                <td>
                                    <div class="tbl-services-chips">
                                        <span class="chip-mini">IR</span>
                                        <span class="chip-mini">SOC</span>
                                        <span class="chip-mini">Riset</span>
                                        <span class="chip-mini">Edukasi</span>
                                    </div>
                                </td>
                                <td><button type="button" class="tbl-action-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('ugm')" data-campus-id="ugm"><i class="fa-solid fa-id-badge"></i> Profil CSIRT</button></td>
                            </tr>

                            <!-- UK Maranatha -->
                            <tr class="clickable-csirt-row" onclick="openCampusModal('maranatha')" data-campus-id="maranatha" data-region="jawa" data-type="pts" data-status="active" role="button" tabindex="0" title="Klik baris untuk melihat profil resmi Maranatha-CSIRT">
                                <td>
                                    <div class="tbl-univ-cell">
                                        <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-maranatha.png?v=20260916" alt="Maranatha" class="tbl-univ-logo" />
                                        <div>
                                            <strong>Universitas Kristen Maranatha</strong>
                                            <span class="tbl-sub-type">PTS • Jawa Barat</span>
                                        </div>
                                    </div>
                                </td>
                                <td>Jawa Barat</td>
                                <td><span class="tbl-csirt-tag">Maranatha-CSIRT</span></td>
                                <td><span class="tbl-status-badge status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span></td>
                                <td>
                                    <div class="tbl-services-chips">
                                        <span class="chip-mini">IR</span>
                                        <span class="chip-mini">SOC</span>
                                        <span class="chip-mini">Edukasi</span>
                                    </div>
                                </td>
                                <td><button type="button" class="tbl-action-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('maranatha')" data-campus-id="maranatha"><i class="fa-solid fa-id-badge"></i> Profil CSIRT</button></td>
                            </tr>

                            <!-- UMY -->
                            <tr class="clickable-csirt-row" onclick="openCampusModal('umy')" data-campus-id="umy" data-region="jawa" data-type="pts" data-status="active" role="button" tabindex="0" title="Klik baris untuk melihat profil resmi UMY-CSIRT">
                                <td>
                                    <div class="tbl-univ-cell">
                                        <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-umy.png?v=20260916" alt="UMY" class="tbl-univ-logo" />
                                        <div>
                                            <strong>Univ. Muhammadiyah Yogyakarta</strong>
                                            <span class="tbl-sub-type">PTS • D.I. Yogyakarta</span>
                                        </div>
                                    </div>
                                </td>
                                <td>D.I. Yogyakarta</td>
                                <td><span class="tbl-csirt-tag">UMY-CSIRT</span></td>
                                <td><span class="tbl-status-badge status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span></td>
                                <td>
                                    <div class="tbl-services-chips">
                                        <span class="chip-mini">IR</span>
                                        <span class="chip-mini">SOC</span>
                                        <span class="chip-mini">Edukasi</span>
                                    </div>
                                </td>
                                <td><button type="button" class="tbl-action-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('umy')" data-campus-id="umy"><i class="fa-solid fa-id-badge"></i> Profil CSIRT</button></td>
                            </tr>

                            <!-- Unram -->
                            <tr class="clickable-csirt-row" onclick="openCampusModal('unram')" data-campus-id="unram" data-region="bali-nusra" data-type="ptn" data-status="active" role="button" tabindex="0" title="Klik baris untuk melihat profil resmi UNRAM-CSIRT">
                                <td>
                                    <div class="tbl-univ-cell">
                                        <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-unram.png?v=20260916" alt="Unram" class="tbl-univ-logo" />
                                        <div>
                                            <strong>Universitas Mataram (Unram)</strong>
                                            <span class="tbl-sub-type">PTN • NTB</span>
                                        </div>
                                    </div>
                                </td>
                                <td>Nusa Tenggara Barat</td>
                                <td><span class="tbl-csirt-tag">UNRAM-CSIRT</span></td>
                                <td><span class="tbl-status-badge status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span></td>
                                <td>
                                    <div class="tbl-services-chips">
                                        <span class="chip-mini">IR</span>
                                        <span class="chip-mini">SOC</span>
                                        <span class="chip-mini">Edukasi</span>
                                    </div>
                                </td>
                                <td><button type="button" class="tbl-action-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('unram')" data-campus-id="unram"><i class="fa-solid fa-id-badge"></i> Profil CSIRT</button></td>
                            </tr>

                            <!-- UNAND -->
                            <tr class="clickable-csirt-row" onclick="openCampusModal('unand')" data-campus-id="unand" data-region="sumatera" data-type="ptn" data-status="active" role="button" tabindex="0" title="Klik baris untuk melihat profil resmi UNAND-CSIRT">
                                <td>
                                    <div class="tbl-univ-cell">
                                        <div class="tbl-univ-initials" style="background:#0F172A; color:#EB5E28;">UA</div>
                                        <div>
                                            <strong>Universitas Andalas (UNAND)</strong>
                                            <span class="tbl-sub-type">PTN • Sumatera Barat</span>
                                        </div>
                                    </div>
                                </td>
                                <td>Sumatera Barat</td>
                                <td><span class="tbl-csirt-tag">UNAND-CSIRT</span></td>
                                <td><span class="tbl-status-badge status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span></td>
                                <td>
                                    <div class="tbl-services-chips">
                                        <span class="chip-mini">IR</span>
                                        <span class="chip-mini">SOC</span>
                                        <span class="chip-mini">Riset</span>
                                    </div>
                                </td>
                                <td><button type="button" class="tbl-action-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('unand')" data-campus-id="unand"><i class="fa-solid fa-id-badge"></i> Profil CSIRT</button></td>
                            </tr>

                            <!-- ITK -->
                            <tr class="clickable-csirt-row" onclick="openCampusModal('itk')" data-campus-id="itk" data-region="kalimantan" data-type="ptn" data-status="dev" role="button" tabindex="0" title="Klik baris untuk melihat profil persiapan ITK-CSIRT">
                                <td>
                                    <div class="tbl-univ-cell">
                                        <div class="tbl-univ-initials" style="background:#0F172A; color:#0D9488;">ITK</div>
                                        <div>
                                            <strong>Institut Teknologi Kalimantan</strong>
                                            <span class="tbl-sub-type">PTN • Kalimantan Timur</span>
                                        </div>
                                    </div>
                                </td>
                                <td>Kalimantan Timur</td>
                                <td><span class="tbl-csirt-tag">ITK-CSIRT</span></td>
                                <td><span class="tbl-status-badge status-dev"><i class="fa-solid fa-clock"></i> Tahap Pembentukan</span></td>
                                <td>
                                    <div class="tbl-services-chips">
                                        <span class="chip-mini">IR</span>
                                        <span class="chip-mini">Riset</span>
                                    </div>
                                </td>
                                <td><button type="button" class="tbl-action-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('itk')" data-campus-id="itk"><i class="fa-solid fa-id-badge"></i> Profil CSIRT</button></td>
                            </tr>

                            <!-- UNHAS -->
                            <tr class="clickable-csirt-row" onclick="openCampusModal('unhas')" data-campus-id="unhas" data-region="sulawesi" data-type="ptn" data-status="active" role="button" tabindex="0" title="Klik baris untuk melihat profil resmi UNHAS-CSIRT">
                                <td>
                                    <div class="tbl-univ-cell">
                                        <div class="tbl-univ-initials" style="background:#0F172A; color:#EB5E28;">UH</div>
                                        <div>
                                            <strong>Universitas Hasanuddin (UNHAS)</strong>
                                            <span class="tbl-sub-type">PTN • Sulawesi Selatan</span>
                                        </div>
                                    </div>
                                </td>
                                <td>Sulawesi Selatan</td>
                                <td><span class="tbl-csirt-tag">UNHAS-CSIRT</span></td>
                                <td><span class="tbl-status-badge status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span></td>
                                <td>
                                    <div class="tbl-services-chips">
                                        <span class="chip-mini">IR</span>
                                        <span class="chip-mini">SOC</span>
                                        <span class="chip-mini">Riset</span>
                                    </div>
                                </td>
                                <td><button type="button" class="tbl-action-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('unhas')" data-campus-id="unhas"><i class="fa-solid fa-id-badge"></i> Profil CSIRT</button></td>
                            </tr>

                            <!-- Atma Jaya -->
                            <tr class="clickable-csirt-row" onclick="openCampusModal('atmajaya')" data-campus-id="atmajaya" data-region="jawa" data-type="pts" data-status="active" role="button" tabindex="0" title="Klik baris untuk melihat profil resmi AtmaJaya-CSIRT">
                                <td>
                                    <div class="tbl-univ-cell">
                                        <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-atmajaya.png?v=20260916" alt="Atma Jaya" class="tbl-univ-logo" />
                                        <div>
                                            <strong>Unika Atma Jaya Jakarta</strong>
                                            <span class="tbl-sub-type">PTS • DKI Jakarta</span>
                                        </div>
                                    </div>
                                </td>
                                <td>DKI Jakarta</td>
                                <td><span class="tbl-csirt-tag">AtmaJaya-CSIRT</span></td>
                                <td><span class="tbl-status-badge status-active"><i class="fa-solid fa-circle-check"></i> Aktif (STR BSSN)</span></td>
                                <td>
                                    <div class="tbl-services-chips">
                                        <span class="chip-mini">IR</span>
                                        <span class="chip-mini">SOC</span>
                                        <span class="chip-mini">Edukasi</span>
                                    </div>
                                </td>
                                <td><button type="button" class="tbl-action-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('atmajaya')" data-campus-id="atmajaya"><i class="fa-solid fa-id-badge"></i> Profil CSIRT</button></td>
                            </tr>

                            <!-- ACAD-CSIRT -->
                            <tr class="clickable-csirt-row" onclick="openCampusModal('acadcsirt')" data-campus-id="acadcsirt" data-region="nasional" data-type="nasional" data-status="active" role="button" tabindex="0" title="Klik baris untuk melihat profil resmi ACAD-CSIRT Indonesia">
                                <td>
                                    <div class="tbl-univ-cell">
                                        <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/logo-acadcsirt.png?v=20260916" alt="ACAD-CSIRT" class="tbl-univ-logo" />
                                        <div>
                                            <strong>ACAD-CSIRT Indonesia</strong>
                                            <span class="tbl-sub-type">Konsorsium Nasional Sektoral</span>
                                        </div>
                                    </div>
                                </td>
                                <td>Nasional (Pusat Koordinasi)</td>
                                <td><span class="tbl-csirt-tag">ACAD-CSIRT Pusat</span></td>
                                <td><span class="tbl-status-badge status-active"><i class="fa-solid fa-shield"></i> Terdaftar Nasional</span></td>
                                <td>
                                    <div class="tbl-services-chips">
                                        <span class="chip-mini">IR</span>
                                        <span class="chip-mini">SOC</span>
                                        <span class="chip-mini">Riset</span>
                                        <span class="chip-mini">Advokasi</span>
                                    </div>
                                </td>
                                <td><button type="button" class="tbl-action-btn btn-open-campus-modal" onclick="event.stopPropagation(); openCampusModal('acadcsirt')" data-campus-id="acadcsirt"><i class="fa-solid fa-id-badge"></i> Profil CSIRT</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Section 3: What We Do - 5 Pilar Ekosistem Komunitas Sesuai Brief
         ========================================================================== -->
    <section class="acad-core-pillars-section" id="pillars">
        <div class="container">
            <div class="section-header-block">
                <h2>Apa yang Dilakukan ACAD-CSIRT?</h2>
                <p>Konsorsium nirlaba perguruan tinggi yang berfokus pada pertahanan aktif, penguatan SDM, riset mandiri, kompetisi siber, dan pertukaran pengetahuan keamanan.</p>
            </div>

            <div class="core-pillars-grid five-pillars">
                <!-- 1. CSIRT & Incident Response -->
                <div class="core-pillar-card" style="--pillar-accent: #EF4444;">
                    <div class="pillar-card-badge"><i class="fa-solid fa-shield-virus"></i> PILAR 1</div>
                    <h3 class="pillar-card-title">CSIRT &amp; Incident Response</h3>
                    <p class="pillar-card-desc">
                        Bantuan teknis tanggap darurat dan asistensi langsung saat kampus mengalami insiden siber aktif, ransomware, maupun web defacement.
                    </p>
                    <ul class="pillar-feature-list">
                        <li><i class="fa-solid fa-check"></i> Triage Insiden Siber Cepat</li>
                        <li><i class="fa-solid fa-check"></i> Isolasi Subnet &amp; Pemutusan C2</li>
                        <li><i class="fa-solid fa-check"></i> Preservasi Bukti Digital Forensik</li>
                        <li><i class="fa-solid fa-check"></i> Koordinasi Eskalasi Sektoral BSSN</li>
                    </ul>
                </div>

                <!-- 2. Training & Academy -->
                <div class="core-pillar-card" style="--pillar-accent: #38BDF8;">
                    <div class="pillar-card-badge"><i class="fa-solid fa-graduation-cap"></i> PILAR 2</div>
                    <h3 class="pillar-card-title">Training &amp; Academy</h3>
                    <p class="pillar-card-desc">
                        Silabus berjenjang 4-level untuk melatih analis SOC kampus, teknisi insiden, dan pendampingan registrasi STR BSSN serta RFC 2350.
                    </p>
                    <ul class="pillar-feature-list">
                        <li><i class="fa-solid fa-check"></i> 4-Tier Structured Learning Paths</li>
                        <li><i class="fa-solid fa-check"></i> Tabletop Drill &amp; Simulasi Serangan</li>
                        <li><i class="fa-solid fa-check"></i> Pendampingan STR BSSN Resmi</li>
                        <li><i class="fa-solid fa-check"></i> Sertifikasi Kapabilitas Pengelola TTIS</li>
                    </ul>
                </div>

                <!-- 3. Research & Innovation -->
                <div class="core-pillar-card" style="--pillar-accent: #E06341;">
                    <div class="pillar-card-badge"><i class="fa-solid fa-flask-vial"></i> PILAR 3</div>
                    <h3 class="pillar-card-title">Research &amp; Innovation</h3>
                    <p class="pillar-card-desc">
                        Kemandirian teknologi pertahanan siber melalui sensor honeynet terdistribusi di kampus-kampus dan riset intelijen ancaman.
                    </p>
                    <ul class="pillar-feature-list">
                        <li><i class="fa-solid fa-check"></i> Jaringan Sensor Honeynet Kampus</li>
                        <li><i class="fa-solid fa-check"></i> Blueprint SOC Modular Pendidikan Tinggi</li>
                        <li><i class="fa-solid fa-check"></i> Defensive AI &amp; Malware Analytics</li>
                        <li><i class="fa-solid fa-check"></i> Publikasi Ilmiah &amp; Rekomendasi Teknis</li>
                    </ul>
                </div>

                <!-- 4. Cyber Challenge -->
                <div class="core-pillar-card" style="--pillar-accent: #10B981;">
                    <div class="pillar-card-badge"><i class="fa-solid fa-trophy"></i> PILAR 4</div>
                    <h3 class="pillar-card-title">Cyber Challenge (CTF)</h3>
                    <p class="pillar-card-desc">
                        Ajang kompetisi Capture The Flag (CTF) dan cyber exercises tahunan untuk mengasah talenta keamanan siber sivitas akademika muda.
                    </p>
                    <ul class="pillar-feature-list">
                        <li><i class="fa-solid fa-check"></i> Kompetisi Nasional Cyber Jawara</li>
                        <li><i class="fa-solid fa-check"></i> Skenario Red vs Blue Team Exercise</li>
                        <li><i class="fa-solid fa-check"></i> Uji Tangkas Reverse Engineering &amp; Web Exploits</li>
                        <li><i class="fa-solid fa-check"></i> Pembibitan Talenta Juara Tingkat Nasional</li>
                    </ul>
                </div>

                <!-- 5. Knowledge & Advisories -->
                <div class="core-pillar-card" style="--pillar-accent: #F59E0B;">
                    <div class="pillar-card-badge"><i class="fa-solid fa-book-open-reader"></i> PILAR 5</div>
                    <h3 class="pillar-card-title">Knowledge &amp; Advisories</h3>
                    <p class="pillar-card-desc">
                        Penerbitan buletin kerentanan siber terkini, repositori mitigasi, panduan kepatuhan regulasi (UU PDP), dan threat intelligence feed.
                    </p>
                    <ul class="pillar-feature-list">
                        <li><i class="fa-solid fa-check"></i> Buletin Kerentanan &amp; Threat Advisories</li>
                        <li><i class="fa-solid fa-check"></i> Threat Intelligence Feed &amp; MISP Sharing</li>
                        <li><i class="fa-solid fa-check"></i> Panduan Standardisasi SOP Keamanan</li>
                        <li><i class="fa-solid fa-check"></i> Edukasi &amp; Sosialisasi Sivitas Kampus</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Section 4: CSIRT Capability & 4-Tier Learning Paths (#capability)
         ========================================================================== -->
    <section class="acad-capability-section" id="capability">
        <span id="services" style="position: relative; top: -100px; display: block; visibility: hidden;"></span>
        <div class="container">
            <div class="section-header-block">
                <h2>Kurikulum &amp; Learning Paths Tanggap Insiden</h2>
                <p>Roadmap peningkatan kapasitas SDM keamanan informasi pendidikan tinggi dari level dasar hingga kepemimpinan strategis.</p>
            </div>

            <div class="learning-paths-grid">
                <!-- Track 1: Fundamental -->
                <div class="learning-track-card">
                    <span class="track-tier-badge tier-1"><i class="fa-solid fa-seedling"></i> LEVEL 1 • FUNDAMENTAL</span>
                    <h4 class="track-name">Cyber &amp; CSIRT Basics</h4>
                    <p class="track-desc">Fondasi penting bagi pengelola IT kampus dan mahasiswa perintis tim tanggap insiden institusi.</p>
                    <ul class="track-modules-list">
                        <li><i class="fa-solid fa-circle-check"></i> Cybersecurity Fundamentals</li>
                        <li><i class="fa-solid fa-circle-check"></i> CSIRT &amp; RFC 2350 Compliance</li>
                        <li><i class="fa-solid fa-circle-check"></i> SOC &amp; Log Monitoring Intro</li>
                        <li><i class="fa-solid fa-circle-check"></i> Cyber Hygiene Sivitas Kampus</li>
                    </ul>
                </div>

                <!-- Track 2: Intermediate -->
                <div class="learning-track-card">
                    <span class="track-tier-badge tier-2"><i class="fa-solid fa-gears"></i> LEVEL 2 • INTERMEDIATE</span>
                    <h4 class="track-name">Operations &amp; Triage</h4>
                    <p class="track-desc">Keahlian operasional untuk teknisi jaringan dan staf NOC/SOC kampus dalam menangani ancaman aktif.</p>
                    <ul class="track-modules-list">
                        <li><i class="fa-solid fa-circle-check"></i> Incident Response Procedures</li>
                        <li><i class="fa-solid fa-circle-check"></i> Threat Hunting Fundamentals</li>
                        <li><i class="fa-solid fa-circle-check"></i> Digital Forensics Essentials</li>
                        <li><i class="fa-solid fa-circle-check"></i> SIEM &amp; Log Correlation</li>
                    </ul>
                </div>

                <!-- Track 3: Advanced -->
                <div class="learning-track-card">
                    <span class="track-tier-badge tier-3"><i class="fa-solid fa-bolt"></i> LEVEL 3 • ADVANCED</span>
                    <h4 class="track-name">Advanced DFIR &amp; CTI</h4>
                    <p class="track-desc">Investigasi mendalam pada serangan APT, rekayasa balik malware, dan pertukaran intelijen ancaman.</p>
                    <ul class="track-modules-list">
                        <li><i class="fa-solid fa-circle-check"></i> Advanced Memory Forensics</li>
                        <li><i class="fa-solid fa-circle-check"></i> Cyber Threat Intelligence (CTI)</li>
                        <li><i class="fa-solid fa-circle-check"></i> Malware Reverse Engineering</li>
                        <li><i class="fa-solid fa-circle-check"></i> Cyber Threat Research</li>
                    </ul>
                </div>

                <!-- Track 4: Leadership -->
                <div class="learning-track-card">
                    <span class="track-tier-badge tier-4"><i class="fa-solid fa-crown"></i> LEVEL 4 • LEADERSHIP</span>
                    <h4 class="track-name">CSIRT Governance</h4>
                    <p class="track-desc">Ditujukan bagi Rektorat, Dekan, Kepala Pusat Komputer, dan pejabat pengelola risiko siber institusi.</p>
                    <ul class="track-modules-list">
                        <li><i class="fa-solid fa-circle-check"></i> CSIRT Management &amp; Mandat BSSN</li>
                        <li><i class="fa-solid fa-circle-check"></i> Kepatuhan UU PDP No. 27/2022</li>
                        <li><i class="fa-solid fa-circle-check"></i> Incident Coordination &amp; Crisis PR</li>
                        <li><i class="fa-solid fa-circle-check"></i> Higher-Ed Security Strategy</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Section 5: Research & Innovation Repository (#research)
         ========================================================================== -->
    <section class="acad-research-section" id="research">
        <div class="container">
            <div class="section-header-block">
                <h2>Area Riset Siber Strategis Perguruan Tinggi</h2>
                <p>Memanfaatkan keunggulan riset sivitas akademika untuk membangun solusi pertahanan siber mandiri dan memperkuat ekosistem pertahanan nasional.</p>
            </div>

            <div class="research-areas-grid">
                <!-- Research 1: Honeynet -->
                <div class="research-card">
                    <div>
                        <h4 class="research-card-title">Cyber Deception &amp; Honeypot</h4>
                        <p class="research-card-desc">Pengembangan dan penyebaran sensor honeypot terdistribusi di lingkungan server kampus untuk deteksi dini serangan siber dan perangkap peretas.</p>
                        <ul class="research-focus-list">
                            <li><i class="fa-solid fa-angle-right"></i> Low-interaction &amp; High-interaction honeypots</li>
                            <li><i class="fa-solid fa-angle-right"></i> Sensor deteksi payload eksploitasi zero-day</li>
                            <li><i class="fa-solid fa-angle-right"></i> Analisis pola serangan massal otomatis</li>
                        </ul>
                    </div>
                    <div class="research-card-footer">
                        <span class="research-status-pill">Lab Aktif • Multi-Kampus</span>
                        <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="acad-link-btn">Publikasi <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>

                <!-- Research 2: SOC Architecture -->
                <div class="research-card">
                    <div>
                        <h4 class="research-card-title">Security Operations (SOC)</h4>
                        <p class="research-card-desc">Riset rekayasa arsitektur SOC modular yang efisien untuk perguruan tinggi, meliputi deteksi korelasi log SIEM, EDR kampus, dan pipeline telemetri.</p>
                        <ul class="research-focus-list">
                            <li><i class="fa-solid fa-angle-right"></i> Blueprint SOC Open-Source untuk Kampus</li>
                            <li><i class="fa-solid fa-angle-right"></i> Deteksi anomali pada portal SIAKAD &amp; CBT</li>
                            <li><i class="fa-solid fa-angle-right"></i> Otomasi triage dengan Security Orchestration (SOAR)</li>
                        </ul>
                    </div>
                    <div class="research-card-footer">
                        <span class="research-status-pill">Standardisasi • BSSN</span>
                        <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="acad-link-btn">Publikasi <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>

                <!-- Research 3: Incident Response & DFIR -->
                <div class="research-card">
                    <div>
                        <h4 class="research-card-title">Incident Response &amp; DFIR</h4>
                        <p class="research-card-desc">Pengembangan metodologi investigasi forensik digital, analisis bukti memori (volatile memory), dan rantai pengamanan barang bukti hukum siber.</p>
                        <ul class="research-focus-list">
                            <li><i class="fa-solid fa-angle-right"></i> Analisis rantai infeksi Ransomware</li>
                            <li><i class="fa-solid fa-angle-right"></i> Live forensics pada infrastruktur Cloud &amp; VM</li>
                            <li><i class="fa-solid fa-angle-right"></i> Standarisasi SOP triage darurat kampus</li>
                        </ul>
                    </div>
                    <div class="research-card-footer">
                        <span class="research-status-pill">Metodologi • RFC 2350</span>
                        <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="acad-link-btn">Publikasi <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>

                <!-- Research 4: Threat Intelligence -->
                <div class="research-card">
                    <div>
                        <h4 class="research-card-title">Cyber Threat Intelligence (CTI)</h4>
                        <p class="research-card-desc">Pertukaran indikator ancaman (IoC), pelacakan motif pelaku kejahatan siber (threat actors), dan peringatan dini serangan siber yang menargetkan sektor pendidikan.</p>
                        <ul class="research-focus-list">
                            <li><i class="fa-solid fa-angle-right"></i> Academic Threat Feed &amp; MISP Sharing</li>
                            <li><i class="fa-solid fa-angle-right"></i> Pemantauan kebocoran kredensial domain .ac.id</li>
                            <li><i class="fa-solid fa-angle-right"></i> Analisis tren kampanye defacement judi online</li>
                        </ul>
                    </div>
                    <div class="research-card-footer">
                        <span class="research-status-pill">Threat Feed • MISP</span>
                        <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="acad-link-btn">Publikasi <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>

                <!-- Research 5: AI & Cybersecurity -->
                <div class="research-card">
                    <div>
                        <h4 class="research-card-title">AI &amp; Cybersecurity</h4>
                        <p class="research-card-desc">Pemanfaatan model Artificial Intelligence dan Machine Learning untuk pertahanan siber adaptif, deteksi phishing canggih, dan analisis otomatis lalu lintas data berbahaya.</p>
                        <ul class="research-focus-list">
                            <li><i class="fa-solid fa-angle-right"></i> Deteksi anomali trafik jaringan berbasis LLM/ML</li>
                            <li><i class="fa-solid fa-angle-right"></i> Analisis heuristik domain phishing tiruan</li>
                            <li><i class="fa-solid fa-angle-right"></i> Defensive AI untuk otomasi isolasi host kampus</li>
                        </ul>
                    </div>
                    <div class="research-card-footer">
                        <span class="research-status-pill">Inovasi Terapan • AI</span>
                        <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="acad-link-btn">Publikasi <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>

                <!-- Research Collaboration Callout Card (Harmonized with cards 1-5) -->
                <div class="research-card">
                    <div>
                        <h4 class="research-card-title">Kolaborasi Riset Antar-Kampus</h4>
                        <p class="research-card-desc">Buka peluang riset bersama dosen, laboratorium siber universitas, BRIN, dan mitra industri global untuk memajukan ketahanan siber nasional.</p>
                        <ul class="research-focus-list">
                            <li><i class="fa-solid fa-angle-right"></i> Fasilitasi deployment sensor honeynet</li>
                            <li><i class="fa-solid fa-angle-right"></i> Co-authoring paper jurnal &amp; konferensi</li>
                            <li><i class="fa-solid fa-angle-right"></i> Hibah riset bersama mitra institusi</li>
                        </ul>
                    </div>
                    <div class="research-card-footer">
                        <span class="research-status-pill" style="color: #F97316; background: rgba(249, 115, 22, 0.1);">Kemitraan • Terbuka</span>
                        <button type="button" class="btn-org-primary" style="padding: 6px 14px; font-size: 0.82rem;" onclick="__openJoinModal('researcher')">
                            <i class="fa-solid fa-plus"></i> Gabung Riset
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Section 6: Alur Tanggap Insiden Resmi (#incident & #workflow)
         ========================================================================== -->
    <section class="acad-workflow-section" id="incident">
        <span id="workflow" style="position: relative; top: -100px; display: block; visibility: hidden;"></span>
        <div class="container">
            <div class="section-header-block">
                <h2>Bagaimana ACAD-CSIRT Menangani Insiden Siber Kampus?</h2>
                <p>Alur koordinasi resmi yang transparan dan terukur bagi pengelola IT perguruan tinggi ketika menghadapi indikasi kompromi sistem atau serangan siber aktif.</p>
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
         Section 4B: Galeri Dokumentasi Kegiatan & Blog Berita Resmi ACAD-CSIRT (Target Nav Blog)
         ========================================================================== -->
    <section class="acad-activities-gallery-section" id="activities" data-section="activities">
        <div class="container">
            <div class="section-header-block">
                <h2>Aktivitas Nyata Membangun Ekosistem Siber Perguruan Tinggi</h2>
                <p>Dokumentasi otentik kegiatan konsolidasi, peresmian Security Operation Center (SOC), workshop tanggap insiden, dan koordinasi bersama BSSN.</p>
            </div>

            <!-- 4 Featured Activity Cards (Clickable for Full Story) -->
            <div class="activities-grid">
                <div class="activity-card" data-story-id="act-1" role="button" tabindex="0" aria-label="Buka dokumentasi Simulasi & Operasionalisasi SOC Kampus">
                    <div class="activity-img-wrap">
                        <img src="<?php echo esc_url( home_url( '/wp-content/uploads/acadcsirt/kegiatan-soc-dashboard.png' ) ); ?>" alt="Operasi SOC Kampus">
                        <span class="activity-badge"><i class="fa-solid fa-laptop-code"></i> Triage & Monitoring</span>
                    </div>
                    <div class="activity-content">
                        <h4>Simulasi & Operasionalisasi SOC Kampus</h4>
                        <p>Pelatihan teknis analisis lalu lintas anomali, isolasi server, dan pelaporan ancaman berstandar BSSN bersama para engineer dan mahasiswa perwakilan kampus.</p>
                        <span class="activity-click-hint">Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i></span>
                    </div>
                </div>

                <div class="activity-card" data-story-id="act-2" role="button" tabindex="0" aria-label="Buka dokumentasi Pertemuan Pimpinan CSIRT & Forum Rektorat">
                    <div class="activity-img-wrap">
                        <img src="<?php echo esc_url( home_url( '/wp-content/uploads/acadcsirt/kegiatan-summit-delegates.png' ) ); ?>" alt="Forum Rektorat & CSIRT">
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
                        <img src="<?php echo esc_url( home_url( '/wp-content/uploads/acadcsirt/kegiatan-soc-lab.png' ) ); ?>" alt="Lab Siber Kampus">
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
                        <img src="<?php echo esc_url( home_url( '/wp-content/uploads/acadcsirt/kegiatan-sambutan-pimpinan.png' ) ); ?>" alt="Arahan Pimpinan Konsorsium">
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
            <div class="acad-blog-direct-section" id="acadBlogDirectSection" data-section="blog">
                <span id="blog" style="position: relative; top: -100px; display: block; visibility: hidden;"></span>
                <span id="news" style="position: relative; top: -100px; display: block; visibility: hidden;"></span>
                <div class="expand-header-row">
                    <div class="expand-header-left">
                        <h3 class="expand-heading">Warta, Riset & Pengumuman Resmi Konsorsium</h3>
                        <p class="expand-desc">Seluruh publikasi autentik yang dihimpun dari portal resmi acad-csirt.org (News, Blog, Uncategorized). Klik pada kotak artikel untuk membaca seluruh isi berita.</p>
                    </div>

                    <!-- Category Filter Pills -->
                    <div class="blog-filter-pills" id="blogFilterPills">
                        <button type="button" class="blog-filter-pill active" data-filter="all">Semua (13)</button>
                        <button type="button" class="blog-filter-pill" data-filter="event">Munas & Event</button>
                        <button type="button" class="blog-filter-pill" data-filter="partnership">Kemitraan & BSSN</button>
                        <button type="button" class="blog-filter-pill" data-filter="tech">Riset & Teknologi</button>
                        <button type="button" class="blog-filter-pill" data-filter="general">Warta Kampus</button>
                    </div>
                </div>

                <!-- 13 Real Posts Grid from acad-csirt.org -->
                <div class="expanded-posts-grid" id="expandedPostsGrid">

    <article class="acad-blog-card" data-filter-group="event" data-story-id="post-141" role="button" tabindex="0" aria-label="Buka warta Beyond the Toolset: Forging National Resilience through Expert-Led Managed Services and Academic Defense">
        <div class="blog-card-thumb">
            <img src="<?php echo esc_url( home_url( '/wp-content/uploads/acadcsirt/news-indosat-gathering.jpg' ) ); ?>" alt="Beyond the Toolset: Forging National Resilience through Expert-Led Managed Services and Academic Defense" loading="lazy">
            <span class="blog-card-cat-pill">Event, Partnership</span>
        </div>
        <div class="blog-card-body">
            <div class="blog-card-meta">
                <span class="blog-meta-date"><i class="fa-regular fa-calendar"></i> 18 April 2026</span>
                <span class="blog-meta-source"><i class="fa-solid fa-shield-halved"></i> ACAD-CSIRT</span>
            </div>
            <h4 class="blog-card-title">Beyond the Toolset: Forging National Resilience through Expert-Led Managed Services and Academic Defense</h4>
            <p class="blog-card-excerpt">Beyond the Toolset: Forging National Resilience through Expert-Led Managed Services and Academic Defense On April 15, 2026, Indosat Business convened ...</p>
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
            <img src="<?php echo esc_url( home_url( '/wp-content/uploads/acadcsirt/news-defacement.jpg' ) ); ?>" alt="Web Defacement: Cuma Pamer Hingga Mau Jadi ‘Pahlawan’" loading="lazy">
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
    <article class="acad-blog-card" data-filter-group="general" data-story-id="post-103" role="button" tabindex="0" aria-label="Buka warta “Journey To Munas” Audiensi Dengan Pihak BSSN">
        <div class="blog-card-thumb">
            <img src="<?php echo esc_url( home_url( '/wp-content/uploads/acadcsirt/news-audiensi-bssn.jpg' ) ); ?>" alt="“Journey To Munas” Audiensi Dengan Pihak BSSN" loading="lazy">
            <span class="blog-card-cat-pill">Uncategorized</span>
        </div>
        <div class="blog-card-body">
            <div class="blog-card-meta">
                <span class="blog-meta-date"><i class="fa-regular fa-calendar"></i> 15 Februari 2026</span>
                <span class="blog-meta-source"><i class="fa-solid fa-shield-halved"></i> ACAD-CSIRT</span>
            </div>
            <h4 class="blog-card-title">“Journey To Munas” Audiensi Dengan Pihak BSSN</h4>
            <p class="blog-card-excerpt">Panitia Munas ACAD-CSIRT ke-2 yang diwakili oleh Bpk. Solikin, Bpk. Rony, Bpk. Hadi, dan Bpk. Ahsani dalam kesempatan ini melakukan audiensi dengan pi...</p>
            <div class="blog-card-action">
                <span class="blog-read-btn">
                    <span>Baca Seluruh Berita</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </span>
            </div>
        </div>
    </article>
    <article class="acad-blog-card" data-filter-group="general" data-story-id="post-100" role="button" tabindex="0" aria-label="Buka warta MUNAS II ACAD-CSIRT 2022">
        <div class="blog-card-thumb">
            <img src="<?php echo esc_url( home_url( '/wp-content/uploads/acadcsirt/news-munas-poster.jpg' ) ); ?>" alt="MUNAS II ACAD-CSIRT 2022" loading="lazy">
            <span class="blog-card-cat-pill">Uncategorized</span>
        </div>
        <div class="blog-card-body">
            <div class="blog-card-meta">
                <span class="blog-meta-date"><i class="fa-regular fa-calendar"></i> 15 Februari 2026</span>
                <span class="blog-meta-source"><i class="fa-solid fa-shield-halved"></i> ACAD-CSIRT</span>
            </div>
            <h4 class="blog-card-title">MUNAS II ACAD-CSIRT 2022</h4>
            <p class="blog-card-excerpt">Yang Terhormat Bpk/Ibu/Sdr. : Rektor/Ketua/Direktur Pimpinan Perguruan Tinggi Direktur/Kepala Divisi/Kepala Bagian/Kepala Pusat IT di seluruh tanah ai...</p>
            <div class="blog-card-action">
                <span class="blog-read-btn">
                    <span>Baca Seluruh Berita</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </span>
            </div>
        </div>
    </article>
    <article class="acad-blog-card" data-filter-group="general" data-story-id="post-93" role="button" tabindex="0" aria-label="Buka warta Munas II ACAD-CSIRT 2022 Universitas Kristen Maranatha">
        <div class="blog-card-thumb">
            <img src="<?php echo esc_url( home_url( '/wp-content/uploads/acadcsirt/news-munas-maranatha.jpg' ) ); ?>" alt="Munas II ACAD-CSIRT 2022 Universitas Kristen Maranatha" loading="lazy">
            <span class="blog-card-cat-pill">Uncategorized</span>
        </div>
        <div class="blog-card-body">
            <div class="blog-card-meta">
                <span class="blog-meta-date"><i class="fa-regular fa-calendar"></i> 15 Februari 2026</span>
                <span class="blog-meta-source"><i class="fa-solid fa-shield-halved"></i> ACAD-CSIRT</span>
            </div>
            <h4 class="blog-card-title">Munas II ACAD-CSIRT 2022 Universitas Kristen Maranatha</h4>
            <p class="blog-card-excerpt">29 Oktober 2022 merupakan hari berserajarah bagi ACAD-CSIRT. Sudah 11 tahun organisasi ACAD-CSIRT akhirnya melaksanakan Munas yang ke-2. Munas ke-2 di...</p>
            <div class="blog-card-action">
                <span class="blog-read-btn">
                    <span>Baca Seluruh Berita</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </span>
            </div>
        </div>
    </article>
    <article class="acad-blog-card" data-filter-group="general" data-story-id="post-85" role="button" tabindex="0" aria-label="Buka warta Susunan Kepengurusan ACAD-CSIRT Periode 2022-2026">
        <div class="blog-card-thumb">
            <img src="<?php echo esc_url( home_url( '/wp-content/uploads/acadcsirt/news-pengurus-sk.jpg' ) ); ?>" alt="Susunan Kepengurusan ACAD-CSIRT Periode 2022-2026" loading="lazy">
            <span class="blog-card-cat-pill">Uncategorized</span>
        </div>
        <div class="blog-card-body">
            <div class="blog-card-meta">
                <span class="blog-meta-date"><i class="fa-regular fa-calendar"></i> 15 Februari 2026</span>
                <span class="blog-meta-source"><i class="fa-solid fa-shield-halved"></i> ACAD-CSIRT</span>
            </div>
            <h4 class="blog-card-title">Susunan Kepengurusan ACAD-CSIRT Periode 2022-2026</h4>
            <p class="blog-card-excerpt">Chairman : Prof. Dr. Ir. Richardus Eko Indrajit, M.Sc., MBA., MA., M.Phil., M.Si. Chief of Operation : Dr. Ir. Charles Lim, BSc., MSc., CCSE, CTIA,&#8...</p>
            <div class="blog-card-action">
                <span class="blog-read-btn">
                    <span>Baca Seluruh Berita</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </span>
            </div>
        </div>
    </article>
    <article class="acad-blog-card" data-filter-group="general" data-story-id="post-71" role="button" tabindex="0" aria-label="Buka warta Kampus dalam Bahaya Siber">
        <div class="blog-card-thumb">
            <img src="<?php echo esc_url( home_url( '/wp-content/uploads/acadcsirt/news-kampus-bahaya-siber.jpg' ) ); ?>" alt="Kampus dalam Bahaya Siber" loading="lazy">
            <span class="blog-card-cat-pill">Uncategorized</span>
        </div>
        <div class="blog-card-body">
            <div class="blog-card-meta">
                <span class="blog-meta-date"><i class="fa-regular fa-calendar"></i> 14 Februari 2026</span>
                <span class="blog-meta-source"><i class="fa-solid fa-shield-halved"></i> ACAD-CSIRT</span>
            </div>
            <h4 class="blog-card-title">Kampus dalam Bahaya Siber</h4>
            <p class="blog-card-excerpt">Kegiatan ACAD-CSIRT pada tanggal 20 Juni 2024 bertempat di Ebenezer Building mengusung tema &#8220;Kampus dalam Bahaya Siber&#8221;. Acara ini juga me...</p>
            <div class="blog-card-action">
                <span class="blog-read-btn">
                    <span>Baca Seluruh Berita</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </span>
            </div>
        </div>
    </article>
    <article class="acad-blog-card" data-filter-group="tech" data-story-id="post-12" role="button" tabindex="0" aria-label="Buka warta Research Team Achieves Breakthrough in Quantum Error Correction">
        <div class="blog-card-thumb">
            <img src="<?php echo esc_url( home_url( '/wp-content/uploads/acadcsirt/kegiatan-sambutan-pimpinan.png' ) ); ?>" alt="Research Team Achieves Breakthrough in Quantum Error Correction" loading="lazy">
            <span class="blog-card-cat-pill">Research</span>
        </div>
        <div class="blog-card-body">
            <div class="blog-card-meta">
                <span class="blog-meta-date"><i class="fa-regular fa-calendar"></i> 15 Desember 2025</span>
                <span class="blog-meta-source"><i class="fa-solid fa-shield-halved"></i> ACAD-CSIRT</span>
            </div>
            <h4 class="blog-card-title">Research Team Achieves Breakthrough in Quantum Error Correction</h4>
            <p class="blog-card-excerpt">Our quantum computing team has demonstrated a novel error correction technique that could pave the way for practical quantum computers....</p>
            <div class="blog-card-action">
                <span class="blog-read-btn">
                    <span>Baca Seluruh Berita</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </span>
            </div>
        </div>
    </article>
    <article class="acad-blog-card" data-filter-group="tech" data-story-id="post-13" role="button" tabindex="0" aria-label="Buka warta New AI Framework Enables Real-Time Processing on Edge Devices">
        <div class="blog-card-thumb">
            <img src="<?php echo esc_url( home_url( '/wp-content/uploads/acadcsirt/kegiatan-soc-dashboard.png' ) ); ?>" alt="New AI Framework Enables Real-Time Processing on Edge Devices" loading="lazy">
            <span class="blog-card-cat-pill">Technology</span>
        </div>
        <div class="blog-card-body">
            <div class="blog-card-meta">
                <span class="blog-meta-date"><i class="fa-regular fa-calendar"></i> 28 November 2025</span>
                <span class="blog-meta-source"><i class="fa-solid fa-shield-halved"></i> ACAD-CSIRT</span>
            </div>
            <h4 class="blog-card-title">New AI Framework Enables Real-Time Processing on Edge Devices</h4>
            <p class="blog-card-excerpt">Researchers develop lightweight neural architectures that bring powerful AI capabilities to smartphones and IoT devices....</p>
            <div class="blog-card-action">
                <span class="blog-read-btn">
                    <span>Baca Seluruh Berita</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </span>
            </div>
        </div>
    </article>
    <article class="acad-blog-card" data-filter-group="tech" data-story-id="post-14" role="button" tabindex="0" aria-label="Buka warta IPv6 Security Report Published in Collaboration with APJII">
        <div class="blog-card-thumb">
            <img src="<?php echo esc_url( home_url( '/wp-content/uploads/acadcsirt/kegiatan-summit-delegates.png' ) ); ?>" alt="IPv6 Security Report Published in Collaboration with APJII" loading="lazy">
            <span class="blog-card-cat-pill">Publication</span>
        </div>
        <div class="blog-card-body">
            <div class="blog-card-meta">
                <span class="blog-meta-date"><i class="fa-regular fa-calendar"></i> 15 Oktober 2024</span>
                <span class="blog-meta-source"><i class="fa-solid fa-shield-halved"></i> ACAD-CSIRT</span>
            </div>
            <h4 class="blog-card-title">IPv6 Security Report Published in Collaboration with APJII</h4>
            <p class="blog-card-excerpt">Comprehensive analysis of IPv6 network security across Indonesian ISPs reveals key insights and recommendations....</p>
            <div class="blog-card-action">
                <span class="blog-read-btn">
                    <span>Baca Seluruh Berita</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </span>
            </div>
        </div>
    </article>
    <article class="acad-blog-card" data-filter-group="event" data-story-id="post-15" role="button" tabindex="0" aria-label="Buka warta ACADCSIRT Presents at International Honeypot Conference">
        <div class="blog-card-thumb">
            <img src="<?php echo esc_url( home_url( '/wp-content/uploads/acadcsirt/kegiatan-soc-lab.png' ) ); ?>" alt="ACADCSIRT Presents at International Honeypot Conference" loading="lazy">
            <span class="blog-card-cat-pill">Event</span>
        </div>
        <div class="blog-card-body">
            <div class="blog-card-meta">
                <span class="blog-meta-date"><i class="fa-regular fa-calendar"></i> 20 September 2024</span>
                <span class="blog-meta-source"><i class="fa-solid fa-shield-halved"></i> ACAD-CSIRT</span>
            </div>
            <h4 class="blog-card-title">ACADCSIRT Presents at International Honeypot Conference</h4>
            <p class="blog-card-excerpt">Our team shared latest findings on advanced honeypot techniques at the annual International Honeypot Research Conference....</p>
            <div class="blog-card-action">
                <span class="blog-read-btn">
                    <span>Baca Seluruh Berita</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </span>
            </div>
        </div>
    </article>
    <article class="acad-blog-card" data-filter-group="partnership" data-story-id="post-16" role="button" tabindex="0" aria-label="Buka warta New Partnership with BSSN Strengthens National Cybersecurity">
        <div class="blog-card-thumb">
            <img src="<?php echo esc_url( home_url( '/wp-content/uploads/acadcsirt/kegiatan-sambutan-pimpinan.png' ) ); ?>" alt="New Partnership with BSSN Strengthens National Cybersecurity" loading="lazy">
            <span class="blog-card-cat-pill">Partnership</span>
        </div>
        <div class="blog-card-body">
            <div class="blog-card-meta">
                <span class="blog-meta-date"><i class="fa-regular fa-calendar"></i> 10 Agustus 2024</span>
                <span class="blog-meta-source"><i class="fa-solid fa-shield-halved"></i> ACAD-CSIRT</span>
            </div>
            <h4 class="blog-card-title">New Partnership with BSSN Strengthens National Cybersecurity</h4>
            <p class="blog-card-excerpt">Strategic collaboration with the National Cyber and Crypto Agency to enhance Indonesia&#8217;s cybersecurity infrastructure....</p>
            <div class="blog-card-action">
                <span class="blog-read-btn">
                    <span>Baca Seluruh Berita</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </span>
            </div>
        </div>
    </article>
    <article class="acad-blog-card" data-filter-group="event" data-story-id="post-17" role="button" tabindex="0" aria-label="Buka warta SOC Best Practices Workshop Attracts Industry Leaders">
        <div class="blog-card-thumb">
            <img src="<?php echo esc_url( home_url( '/wp-content/uploads/acadcsirt/kegiatan-soc-dashboard.png' ) ); ?>" alt="SOC Best Practices Workshop Attracts Industry Leaders" loading="lazy">
            <span class="blog-card-cat-pill">Event</span>
        </div>
        <div class="blog-card-body">
            <div class="blog-card-meta">
                <span class="blog-meta-date"><i class="fa-regular fa-calendar"></i> 5 Juli 2024</span>
                <span class="blog-meta-source"><i class="fa-solid fa-shield-halved"></i> ACAD-CSIRT</span>
            </div>
            <h4 class="blog-card-title">SOC Best Practices Workshop Attracts Industry Leaders</h4>
            <p class="blog-card-excerpt">Over 100 security professionals attended our workshop on modern Security Operations Center methodologies....</p>
            <div class="blog-card-action">
                <span class="blog-read-btn">
                    <span>Baca Seluruh Berita</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </span>
            </div>
        </div>
    </article>
                </div>

                <!-- Load More Action Row -->
                <div class="acad-load-more-row" id="acadLoadMoreRow">
                    <button type="button" class="btn-acad-load-more" id="btnLoadMoreBlog">
                        <i class="fa-solid fa-arrows-rotate"></i>
                        <span class="btn-load-more-label">Muat Lebih Banyak Berita</span>
                        <span class="btn-load-more-count" id="loadMoreCountBadge">3 dari 13</span>
                    </button>
                    <span class="load-more-all-loaded-note" id="loadMoreAllLoadedNote" style="display: none;">
                        <i class="fa-solid fa-check"></i> Seluruh 13 warta konsorsium telah dimuat
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================================================
         Fullscreen Immersive Reader View (Satu Layar Penuh)
         ========================================================================== -->
    <div class="acad-fullscreen-reader" id="acadFullscreenReader" aria-hidden="true" role="dialog" aria-modal="true" data-lenis-prevent="true" data-lenis-prevent-wheel="true" data-lenis-prevent-touch="true">
        <!-- Sticky Top Navigation Bar -->
        <header class="reader-top-bar" id="readerTopBar">
            <!-- Reading Progress Bar -->
            <div class="reader-progress-track">
                <div class="reader-progress-fill" id="readerProgressFill"></div>
            </div>
            
            <div class="reader-top-inner">
                

                <div class="reader-brand-center">
                    <div class="reader-brand-emblem"><i class="fa-solid fa-shield-halved"></i></div>
                    <span class="reader-brand-name">ACAD-CSIRT <strong>NEWSROOM</strong></span>
                </div>

                <div class="reader-top-actions">
                    <span class="reader-reading-time" id="readerReadingTime"><i class="fa-regular fa-clock"></i> 3 mnt baca</span>
                    <button type="button" class="reader-close-circle-btn" id="readerCloseBtn" aria-label="Tutup Layar Penuh">
                        <i class="fa-solid fa-xmark"></i>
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

                <!-- Article Footer / Source Links -->
                <footer class="reader-article-footer">
                    <div class="reader-footer-box">
                        <div class="reader-footer-info">
                            <h5>Publikasi Resmi ACAD-CSIRT</h5>
                            <p>Warta ini dihimpun secara otentik dari dokumentasi koordinasi dan ekosistem pertahanan siber perguruan tinggi Indonesia.</p>
                        </div>
                        <div class="reader-footer-actions">
                            <a href="https://acad-csirt.org/" target="_blank" rel="noopener noreferrer" class="reader-ext-link-btn" id="readerExternalLink">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i> Sumber Asli: acad-csirt.org
                            </a>
                            <button type="button" class="reader-footer-close-btn" id="readerFooterCloseBtn">
                                <i class="fa-solid fa-arrow-left"></i> Kembali ke Berita
                            </button>
                        </div>
                    </div>
                </footer>
            </article>
        </main>
    </div>

    <!-- Complete Stories JSON Data -->
    <script type="application/json" id="acadAllStoriesData">
{"act-1":{"id":"act-1","title":"Simulasi & Operasionalisasi SOC Kampus","category":"Triage & Monitoring","category_slug":"tech","date":"15 September 2026","author":"Divisi Operasional SOC & Lab Keamanan Siber ACAD-CSIRT","image":"/wp-content/uploads/acadcsirt/kegiatan-soc-dashboard.png","excerpt":"Pelatihan teknis analisis lalu lintas anomali, isolasi server terinfeksi, dan pelaporan ancaman berstandar BSSN bersama para engineer dan mahasiswa perwakilan kampus.","content":"\n      <p class=\"lead-text\">Pelatihan teknis dan simulasi operasional Security Operation Center (SOC) kampus merupakan program pembinaan intensif ACAD-CSIRT Indonesia guna melatih kesiapsiagaan sumber daya manusia perguruan tinggi dalam menghadapi serangan siber secara langsung.</p>\n      \n      <h3>Fokus Pelatihan & Metodologi Triage:</h3>\n      <ul>\n        <li><strong>Analisis Telemetri & Log Siber:</strong> Pengumpulan dan korelasi log lalu lintas data SIEM dari server SIAKAD, firewall kampus, dan domain repository riset.</li>\n        <li><strong>Isolasi Cepat & Segmentasi:</strong> Prosedur isolasi darurat host terinfeksi ransomware untuk mencegah perambatan lateral ke subnet akademik lainnya.</li>\n        <li><strong>Standarisasi Eskalasi Insiden:</strong> Pembuatan tiket insiden terstandarisasi yang terhubung dengan notifikasi BSSN sesuai regulasi keamanan nasional.</li>\n        <li><strong>Keterlibatan Talenta Mahasiswa:</strong> Melibatkan mahasiswa tingkat akhir program studi Teknik Informatika dan Keamanan Siber sebagai analis SOC lapis pertama (Tier-1 Analysts).</li>\n      </ul>\n\n      <p>Melalui operasionalisasi lab SOC ini, kampus-kampus anggota konsorsium kini memiliki kemampuan deteksi ancaman 24/7 mandiri tanpa harus bergantung pada penyedia layanan eksternal komersial yang berbiaya tinggi.</p>\n    ","link":"https://acad-csirt.org/"},"act-2":{"id":"act-2","title":"Pertemuan Pimpinan CSIRT & Forum Rektorat","category":"Forum Nasional","category_slug":"event","date":"Musyawarah Kerja Nasional","author":"Sekretariat Konsorsium & Presidium Rektorat","image":"/wp-content/uploads/acadcsirt/kegiatan-summit-delegates.png","excerpt":"Musyawarah kerja pimpinan universitas dalam menyatukan protokol pertahanan siber dan kepatuhan UU No. 27/2022 tentang Pelindungan Data Pribadi.","content":"\n      <p class=\"lead-text\">Forum Pimpinan CSIRT dan Pertemuan Rektorat Perguruan Tinggi se-Indonesia menjadi pilar strategis dalam menyamakan visi kepemimpinan akademik terhadap ancaman kejahatan siber lintas-wilayah.</p>\n\n      <h3>Hasil Kesepakatan & Agenda Utama:</h3>\n      <ul>\n        <li><strong>Harmonisasi Regulasi UU PDP:</strong> Penerapan tata kelola perlindungan data pribadi mahasiswa, dosen, dan peneliti sesuai amanat Undang-Undang No. 27/2022.</li>\n        <li><strong>Pakta Solidaritas Siber Antar-Kampus:</strong> Komitmen gotong royong di mana kampus dengan kapasitas siber mapan mendampingi institusi yang baru merintis pembentukan CSIRT institusi.</li>\n        <li><strong>Alokasi Anggaran Ketahanan TI:</strong> Rekomendasi kepada rektorat untuk menyisihkan minimal 8-10% dari anggaran TI kampus khusus bagi pos ketahanan dan keamanan data sivitas akademika.</li>\n      </ul>\n\n      <p>Pertemuan ini dipimpin oleh Ketua Umum ACAD-CSIRT <strong>Prof. Richardus Eko Indrajit</strong> dan dihadiri perwakilan pimpinan dari 74 perguruan tinggi negeri maupun swasta di seluruh nusantara.</p>\n    ","link":"https://acad-csirt.org/"},"act-3":{"id":"act-3","title":"Perumusan Standarisasi Lab Forensik Siber","category":"Riset & Forensik","category_slug":"tech","date":"Program Riset Forensik Akademik","author":"Tim Forensik Digital & Lab Siber Bersama","image":"/wp-content/uploads/acadcsirt/kegiatan-soc-lab.png","excerpt":"Penyusunan kerangka kerja laboratorium siber bersama akademisi untuk mitigasi zero-day attack dan pelindungan repositori riset perguruan tinggi.","content":"\n      <p class=\"lead-text\">Laboratorium Forensik Digital merupakan garis pertahanan krusial untuk mengungkap jejak eksfiltrasi data, menganalisis payload malware, serta menjaga keabsahan alat bukti digital secara legal.</p>\n\n      <h3>Komponen Standarisasi Laboratorium:</h3>\n      <ul>\n        <li><strong>Chain of Custody Standar ISO/IEC 27037:</strong> Penanganan barang bukti elektronik agar sah secara yuridis saat eskalasi ke ranah penegakan hukum.</li>\n        <li><strong>Reverse Engineering Malware Lingkungan Kampus:</strong> Analisis mendalam terhadap ransomware, trojan perbankan, dan skrip phishing yang menargetkan portal jurnal ilmiah kampus.</li>\n        <li><strong>Perlindungan Hak Cipta & Repositori Paten:</strong> Penguatan perimeter proteksi terhadap server repositori riset universitas dari spionase data akademik internasional.</li>\n      </ul>\n\n      <p>Laboratorium ini dioperasikan dengan dukungan infrastruktur riset bersama dan kerja sama internasional bersama CERT regional Asia Pasifik.</p>\n    ","link":"https://acad-csirt.org/"},"act-4":{"id":"act-4","title":"Konsolidasi Kesiapsiagaan Siber Pendidikan Tinggi","category":"Pembinaan BSSN","category_slug":"partnership","date":"Koordinasi Badan Siber dan Sandi Negara","author":"Direktorat Keamanan Siber Pembangunan Manusia BSSN","image":"/wp-content/uploads/acadcsirt/kegiatan-sambutan-pimpinan.png","excerpt":"Sosialisasi Peraturan BSSN No. 10/2020 serta pembinaan sertifikasi Surat Tanda Registrasi (STR) bagi tim CSIRT perguruan tinggi negeri dan swasta.","content":"\n      <p class=\"lead-text\">Konsolidasi terpadu bersama Badan Siber dan Sandi Negara (BSSN) untuk mempercepat akselerasi registrasi Tim Tanggap Insiden Siber (TTIS/CSIRT) di sektor pendidikan tinggi Indonesia.</p>\n\n      <h3>Poin Pokok Pembinaan:</h3>\n      <ul>\n        <li><strong>Sosialisasi Peraturan BSSN No. 10/2020:</strong> Panduan teknis tata laksana pembentukan CSIRT sektoral dan institusi secara sah.</li>\n        <li><strong>Penyusunan Dokumen Profil RFC 2350:</strong> Pendampingan teknis dalam merumuskan mandat, konstituensi, jam operasional, kebijakan respon insiden, dan PGP key organisasi.</li>\n        <li><strong>Sertifikasi Surat Tanda Registrasi (STR):</strong> Peninjauan langsung kesiapan teknis kampus penerima STR seperti UGM, UK Maranatha, UMY, dan universitas anggota konsorsium lainnya.</li>\n      </ul>\n\n      <p>Dukungan penuh dari pimpinan BSSN memastikan bahwa ACAD-CSIRT diakui sebagai wadah koordinasi resmi dalam ekosistem pertahanan siber nasional Republik Indonesia.</p>\n    ","link":"https://acad-csirt.org/"},"post-141":{"id":"post-141","title":"Beyond the Toolset: Forging National Resilience through Expert-Led Managed Services and Academic Defense","category":"Event, Partnership","category_slug":"event","date":"18 April 2026","author":"ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)","image":"/wp-content/uploads/acadcsirt/news-indosat-gathering.jpg","excerpt":"Beyond the Toolset: Forging National Resilience through Expert-Led Managed Services and Academic Defense On April 15, 2026, Indosat Business convened a high-level Cybersecurity Customer Gathering&#8230;","content":"\n<pre class=\"wp-block-code\"><code></code></pre>\n\n\n\n<!-- Suggested SEO Title: Indonesia Cybersecurity Resilience: Indosat Business and ACAD CSIRT Partnership -->\n<!-- Suggested Meta Description: Indosat Business and ACAD CSIRT address Indonesia's 42% security hiring gap and 217-day breach detection delay through expert-led SOC-as-a-Service models. -->\n\n<article>\n    <h1>Beyond the Toolset: Forging National Resilience through Expert-Led Managed Services and Academic Defense</h1>\n\n    <p>On April 15, 2026, Indosat Business convened a high-level Cybersecurity Customer Gathering to address a stark geopolitical and commercial reality: Indonesia currently ranks 8th globally for data breaches. As adversaries deploy AI-augmented attacks at a rate of 2,200 per minute nationwide, the strategic focus of the event was not on the procurement of new instruments, but on the urgent necessity for qualified &#8220;pilots&#8221; to navigate an increasingly hostile digital frontier.</p>\n\n    <p>The forum featured two of the region&#8217;s preeminent authorities: <strong>Luky Kurniawan (CISSP, CISM)</strong>, VP – Growth Product Factory at Indosat Business, and <strong>Dr. Ir. Charles Lim (CSAP, Security+, CySA+, CEH)</strong>, Chief of Operation at the Academic Computer Security Incident Response Team (ACAD CSIRT). Their message was clear: Indonesia’s resilience depends on bridging the chasm between fragmented security tools and integrated, expert-led operations.</p>\n\n    <h2>The &#8220;Pilot&#8221; Metaphor: Operationalizing Security Debt</h2>\n\n    <p>A central theme of the gathering was the structural failure of tool-centric security. Luky Kurniawan introduced the &#8220;Instruments Without a Pilot&#8221; metaphor, comparing modern security stacks to a cockpit filled with accurate but uncoordinated gauges. While Next-Generation Firewalls (NGFW) and SIEM platforms generate thousands of alerts, they do not, in isolation, constitute a defense.</p>\n\n    <p><strong>The Core Question:</strong> &#8220;Are we genuinely more resilient than last year? If something gets through tomorrow—how quickly can we recover, and what will it cost?&#8221;</p>\n\n    <p>For many organizations, the answer reveals a growing <strong>&#8220;Security Debt.&#8221;</strong> Enterprises are purchasing advanced instruments they lack the human capital to operationalize. With a 42% delay in cybersecurity hiring (IDC, 2025) and the requirement of 6–9 full-time equivalents (FTEs) to run a 24/7 Security Operations Center (SOC), &#8220;going it alone&#8221; is no longer a viable strategy; it is a structural impossibility.</p>\n\n    <h2>The Academic Gap: A 217-Day Blind Spot</h2>\n\n    <p>The vulnerability is most acute in the academic sector, which serves as the training ground for the nation&#8217;s future talent. Dr. Ir. Charles Lim highlighted a dangerous imbalance in Indonesia’s educational infrastructure:</p>\n\n    <ul>\n        <li><strong>The Scale of Exposure:</strong> Indonesia has over 4,416 higher education institutions, yet as of 2024, only 20+ registered Campus CSIRTs are active.</li>\n        <li><strong>The Detection Crisis:</strong> Globally, education is the #3 most targeted sector. While attacks occur in seconds, the average time to detect a breach in education is <strong>217 days</strong> (IBM 2018).</li>\n        <li><strong>Cascading Risks:</strong> The 2024 PDN ransomware incident, which disrupted 282 agencies including university registration systems, proved that a single failure creates national-scale paralysis.</li>\n    </ul>\n\n    <p>With &#8220;open&#8221; campus networks designed for high-bandwidth BYOD (Bring Your Own Device) flexibility, these institutions are often leveraged as launchpads for DDoS attacks or targets for the theft of the 315,000+ Indonesian credentials leaked in early 2024.</p>\n\n    <h2>SOC-as-a-Service: A Multi-Stakeholder Solution</h2>\n\n    <p>To counter these threats, Indosat Business and ACAD CSIRT—working alongside <strong>APTIKOM</strong>, <strong>BSSN</strong>, and <strong>KEMENDIKTISAINTEK</strong>—advocate for a <strong>SOC-as-a-Service</strong> model. This partnership leverages ACAD CSIRT’s status as a mission-driven, non-profit national coordinator to provide enterprise-grade protection through a shared-cost framework.</p>\n\n    <p>The model’s six pillars—24/7 Monitoring, Rapid Response, Threat Intelligence, Talent Development, Analytics, and Shared Costs—transform security from a capital expenditure into a sustainable operational outcome. Crucially, the &#8220;Talent Development&#8221; pillar creates a virtuous cycle: students serve as SOC analysts, gaining real-world experience while actively defending their own institutions.</p>\n\n    <h2>Leading by Example: Indosat’s SCC Blueprint</h2>\n\n    <p>Indosat Business validates this approach through its own internal Security Command Center (SCC) transformation. By moving away from fragmented silos, Indosat has turned its security posture into a repeatable blueprint for its customers.</p>\n\n    <table style=\"width:100%; border-collapse: collapse; margin-bottom: 20px;\">\n        <thead>\n            <tr style=\"background-color: #f2f2f2;\">\n                <th style=\"padding: 10px; text-align: center; border: 1px solid #ddd;\"><strong>Feature</strong></th>\n                <th style=\"padding: 10px; text-align: center; border: 1px solid #ddd;\"><strong>Before Transformation</strong></th>\n                <th style=\"padding: 10px; text-align: center; border: 1px solid #ddd;\"><strong>After Transformation (Current SCC)</strong></th>\n            </tr>\n        </thead>\n        <tbody>\n            <tr>\n                <td style=\"padding: 10px; border: 1px solid #ddd; text-align: center;\"><strong>Visibility</strong></td>\n                <td style=\"padding: 10px; border: 1px solid #ddd; text-align: center;\">Fragmented telemetry across IT and Cloud silos.</td>\n                <td style=\"padding: 10px; border: 1px solid #ddd; text-align: center;\">Unified view across Cloud, On-premise, and Hybrid.</td>\n            </tr>\n            <tr>\n                <td style=\"padding: 10px; border: 1px solid #ddd; text-align: center;\"><strong>Operational KPIs</strong></td>\n                <td style=\"padding: 10px; border: 1px solid #ddd; text-align: center;\">Inconsistent MTTD and MTTR (Detection/Response).</td>\n                <td style=\"padding: 10px; border: 1px solid #ddd; text-align: center;\">Integrated coverage with strict, enforced SLAs.</td>\n            </tr>\n            <tr>\n                <td style=\"padding: 10px; border: 1px solid #ddd; text-align: center;\"><strong>Accountability</strong></td>\n                <td style=\"padding: 10px; border: 1px solid #ddd; text-align: center;\">Multiple SI/MSSP partners with handoff loops.</td>\n                <td style=\"padding: 10px; border: 1px solid #ddd; text-align: center;\">Single accountability; one escalation path.</td>\n            </tr>\n            <tr>\n                <td style=\"padding: 10px; border: 1px solid #ddd; text-align: center;\"><strong>Strategic Value</strong></td>\n                <td style=\"padding: 10px; border: 1px solid #ddd; text-align: center;\">Manual, fragmented reporting.</td>\n                <td style=\"padding: 10px; border: 1px solid #ddd; text-align: center;\"><strong>Risk Transfer:</strong> Audit-ready, executive-level visibility.</td>\n            </tr>\n        </tbody>\n    </table>\n\n    <p>This transformation shifts the narrative from technology acquisition to a <strong>&#8220;Risk Transfer&#8221;</strong> decision, allowing leadership to focus on strategic growth rather than vendor management.</p>\n\n    <h2>Conclusion: A Unified Defense</h2>\n\n    <p>The path to national resilience requires more than better software; it requires a unified ecosystem of expert pilots. Through the collaboration of Indosat Business, ACAD CSIRT, and national authorities like BSSN, Indonesia is finally moving from a reactive posture to a proactive, resilient future.</p>\n\n    <p><strong>&#8220;Together, we build a stronger, more resilient cybersecurity ecosystem for Indonesia and beyond.&#8221;</strong></p>\n\n    <hr>\n\n    <h2>Metadata and Social Amplification</h2>\n\n    <p><strong>Suggested SEO Title:</strong> Indonesia Cybersecurity Resilience: Indosat Business and ACAD CSIRT Partnership</p>\n    <p><strong>Suggested Meta Description:</strong> Indosat Business and ACAD CSIRT address Indonesia&#8217;s 42% security hiring gap and 217-day breach detection delay through expert-led SOC-as-a-Service models.</p>\n\n    <h3>Social Captions (LinkedIn):</h3>\n\n    <ol>\n        <li><strong>On the Strategic Talent Failure:</strong> With a 42% delay in cybersecurity hiring, &#8220;Security Debt&#8221; is the new corporate crisis. At our 2026 Customer Gathering, Luky Kurniawan (CISSP) explained why organizations must move from buying &#8220;instruments&#8221; to securing &#8220;pilots.&#8221; It’s time for a Risk Transfer approach. #CyberResilience #IndosatBusiness #SecurityDebt</li>\n        <li><strong>On the Academic Defense Gap:</strong> 2,200 attacks per minute vs. a 217-day detection window. The gap in Indonesia’s academic sector is a national security risk. Through our partnership with ACAD CSIRT and APTIKOM, we are empowering 4,416+ institutions with SOC-as-a-Service. #NationalSecurity #ACADCSIRT #IndosatBusiness</li>\n        <li><strong>On Operational Outcomes:</strong> Don&#8217;t just buy a SIEM; achieve an outcome. Indosat Business transformed its own SCC to provide a unified, audit-ready view of the threat landscape. Learn how we are using our internal blueprint to secure Indonesia&#8217;s digital future. #SOC #ManagedSecurity #DigitalTransformation</li>\n    </ol>\n</article>\n\n\n","link":"https://acad-csirt.org/141-2/"},"post-108":{"id":"post-108","title":"Web Defacement: Cuma Pamer Hingga Mau Jadi ‘Pahlawan’","category":"Uncategorized","category_slug":"general","date":"12 Maret 2026","author":"ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)","image":"/wp-content/uploads/acadcsirt/news-defacement.jpg","excerpt":"Web Defacement atau biasa disebut Web Gravity adalah sebuah kegiatan hacking yang sangat digemari oleh anak-anak muda saat ini di belahan dunia manapun. Sebab dengan&#8230;","content":"\n<div style=\"max-width: 850px; margin: auto; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; line-height: 1.8; color: #333; padding: 10px;\">\n\n    \n\n    <div style=\"text-align: justify; margin-bottom: 30px;\">\n        <p><strong>Web Defacement</strong> atau biasa disebut <em>Web Gravity</em> adalah sebuah kegiatan hacking yang sangat digemari oleh anak-anak muda saat ini di belahan dunia manapun.</p>\n        <p>Sebab dengan melakukan aksi web defacement, eksistensi dan popularitas mereka langsung menanjak dan mendapat ajungan jempol di kalangan hacker (bad hacker) dan underground. Semakin cepat mereka berhasil menjebol dan meng-hack sistem komputer orang lain, semakin naik &#8216;kasta&#8217; mereka.</p>\n        <p>Nah, apa sih sebenarnya kegiatan web defacement ini? Penulis akan mengulas sedikit demi sedikit bagi para pembaca yang belum begitu paham dengan kegiatan ini.</p>\n        <p>Web Defacement atau Web Gravity merupakan sebuah kegiatan &#8216;mencorat-coret&#8217; web orang/institusi. &#8216;Corat-coret&#8217; ini bisa dalam bentuk warna-warni, inject kata-kata umpatan yang tidak semestinya (menghujat), kata-kata proklamasi si hacker misalkan <em>&#8216;hacked by Dr. Kruzz&#8217;</em> atau sekadar mengganti web asli dengan web bajakan si hacker.</p>\n    </div>\n\n    <h3 style=\"border-bottom: 1px solid #ddd; padding-bottom: 10px; color: #444;\">5 Tujuan Web Defacement:</h3>\n\n    <div style=\"margin-top: 25px;\">\n        <h4>1. Mengejar Popularitas</h4>\n        <p>Biasanya hacker dan kelompoknya berlomba-lomba untuk menjebol sistem web server dan meletakkan identitas mereka di halaman web (home page) atau sub page, dengan harapan siapapun yang membuka web tersebut maka identitas mereka dapat terbaca dengan jelas. <strong>Contoh:</strong> web defacement site FBI, CIA, CNN dan lainnya.</p>\n    </div>\n\n    <div style=\"margin-top: 25px;\">\n        <h4>2. Misi Perdamaian</h4>\n        <p>Seorang hacker memiliki misi tertentu dari organisasi yang bernaung di bawahnya. Kelompok ini memiliki tujuan perdamaian dengan harapan situs-situs yang diusili membaca pesan mereka. <strong>Contoh:</strong> Aksi mengatasnamakan Green Peace untuk menghentikan pembunuhan ikan paus di Laut Pasifik.</p>\n        \n    </div>\n\n    <div style=\"margin-top: 25px;\">\n        <h4>3. Hacker dengan Pengancaman</h4>\n        <p>Hacker Anonymous memiliki cara unik menyampaikan misi kepada pemerintah yang tidak disukainya dengan melumpuhkan layanan berhari-hari. Hal ini pernah terjadi pada lebih dari 40 situs layanan pemerintah Malaysia yang dibuat <em>down</em>.</p>\n        \n    </div>\n\n    <div style=\"margin-top: 25px;\">\n        <h4>4. Hacker Bertujuan Bisnis</h4>\n        <p>Hacker ini memiliki tujuan <em>money oriented</em> untuk mendapatkan keuntungan dari aksi melumpuhkan website target. Mereka cenderung bekerja sendirian dan terkadang dibayar untuk tugas tersebut.</p>\n        \n    </div>\n\n    <div style=\"margin-top: 25px;\">\n        <h4>5. Hacker Hero</h4>\n        <p>Aksi karena ikut-ikutan atau tersinggung. Contohnya permusuhan antar hacker Indonesia dan Malaysia. Begitu ada provokasi, para hacker di dua negara saling serang semata-mata karena solidaritas atau ingin menyerang situs negara target.</p>\n        \n    </div>\n\n    <hr style=\"margin: 50px 0 30px 0; border: 0; border-top: 1px solid #eee;\">\n\n    <div style=\"background: #f9f9f9; padding: 20px; border-radius: 8px; display: flex; align-items: center; gap: 20px;\">\n        <div style=\"flex-shrink: 0;\">\n            \n        </div>\n        <div>\n            <h4 style=\"margin: 0 0 5px 0;\">Tentang Penulis</h4>\n            <p style=\"margin: 0; font-size: 14px; color: #555;\">\n                <strong>IGN Mantra</strong>, Dosen &#038; Peneliti Cyber Security, Cyber Defence dan Cyber War. Saat ini bekerja sebagai Ketua Indonesia Academic CERT/CSIRT, Monitoring Control dan Incident Handling @Lab. Cyber Security ABFII Perbanas, Jakarta, DCC Lampung. <br>\n                Email: <a href=\"mailto:mantra@acad-csirt.or.id\" style=\"color: #b22222;\">mantra@acad-csirt.or.id</a>\n            </p>\n        </div>\n    </div>\n\n</div>\n","link":"https://acad-csirt.org/web-defacement-cuma-pamer-hingga-mau-jadi-pahlawan/"},"post-103":{"id":"post-103","title":"“Journey To Munas” Audiensi Dengan Pihak BSSN","category":"Uncategorized","category_slug":"general","date":"15 Februari 2026","author":"ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)","image":"/wp-content/uploads/acadcsirt/news-audiensi-bssn.jpg","excerpt":"Panitia Munas ACAD-CSIRT ke-2 yang diwakili oleh Bpk. Solikin, Bpk. Rony, Bpk. Hadi, dan Bpk. Ahsani dalam kesempatan ini melakukan audiensi dengan pihak BSSN yang&#8230;","content":"\n<div style=\"max-width: 800px; margin: auto; color: #333; line-height: 1.6; font-family: sans-serif;\">\n    <div style=\"text-align: center; margin-bottom: 30px;\">\n        <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/11.jpg\" alt=\"Audiensi ACAD-CSIRT dengan BSSN\" style=\"max-width: 100%; height: auto; border-radius: 4px; border: 1px solid #ddd; padding: 5px;\">\n    </div>\n\n    <div style=\"padding: 10px 25px; border-left: 4px solid #444; text-align: justify; background-color: #fcfcfc;\">\n        <p style=\"margin: 0;\">\n            Panitia Munas ACAD-CSIRT ke-2 yang diwakili oleh <strong>Bpk. Solikin, Bpk. Rony, Bpk. Hadi, dan Bpk. Ahsani</strong> dalam kesempatan ini melakukan audiensi dengan pihak <strong>BSSN</strong> yang diterima oleh <strong>Bpk. Awan Giyanto Awan</strong> selaku Direktur Keamanan Siber dan Sandi Pembangunan Manusia.\n        </p>\n        \n        <p style=\"margin-top: 15px;\">\n            Tujuan audiensi ini adalah menyambung tali silaturahmi pihak ACAD-CSIRT dengan BSSN yang sempat terputus dan sekaligus memberi informasi bahwa tanggal <strong>29 Oktober 2022</strong> akan dilaksanakan Munas ke-2 ACAD-CSIRT.\n        </p>\n    </div>\n\n</div>\n\n\n\n<p class=\"wp-block-paragraph\"></p>\n","link":"https://acad-csirt.org/journey-to-munas-audiensi-dengan-pihak-bssn/"},"post-100":{"id":"post-100","title":"MUNAS II ACAD-CSIRT 2022","category":"Uncategorized","category_slug":"general","date":"15 Februari 2026","author":"ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)","image":"/wp-content/uploads/acadcsirt/news-munas-poster.jpg","excerpt":"Yang Terhormat Bpk/Ibu/Sdr. : Rektor/Ketua/Direktur Pimpinan Perguruan Tinggi Direktur/Kepala Divisi/Kepala Bagian/Kepala Pusat IT di seluruh tanah air. Dengan ini kami mengundang dengan hormat Bpk/Ibu/Sdr. untuk&#8230;","content":"\n<div style=\"max-width: 800px; margin: auto; color: #333; line-height: 1.6;\">\n    <div style=\"text-align: center; margin-bottom: 30px;\">\n        <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/12.jpg\" alt=\"Poster MUNAS II ACAD-CSIRT\" style=\"max-width: 100%; height: auto; border: 1px solid #ddd;\">\n    </div>\n\n    <p>Yang Terhormat Bpk/Ibu/Sdr. :</p>\n    <ol style=\"margin-bottom: 20px;\">\n        <li><strong>Rektor/Ketua/Direktur Pimpinan Perguruan Tinggi</strong></li>\n        <li><strong>Direktur/Kepala Divisi/Kepala Bagian/Kepala Pusat IT</strong> di seluruh tanah air.</li>\n    </ol>\n\n    <p>Dengan ini kami mengundang dengan hormat Bpk/Ibu/Sdr. untuk menghadiri Kegiatan <strong>Musyawarah Nasional (MUNAS) II ACAD-CSIRT 2022</strong> yang akan diselenggarakan pada :</p>\n\n    <div style=\"margin: 20px 0; padding-left: 20px; border-left: 3px solid #333;\">\n        <p style=\"margin: 5px 0;\">📆 <strong>SABTU, 29 OKTOBER 2022</strong></p>\n        <p style=\"margin: 5px 0;\">🏢 <strong>Gedung B lantai 2, Universitas Kristen Maranatha</strong><br>\n        Jl. Prof. drg.Suria Sumantri no. 65 Bandung, Jawa Barat.</p>\n    </div>\n\n    <p style=\"margin-top: 25px;\">\n        <strong>Link Pendaftaran :</strong><br>\n        <a href=\"https://ngamp.us/munasacadcsirt\" style=\"text-decoration: underline;\">https://ngamp.us/munasacadcsirt</a>\n    </p>\n\n    <p><strong>Informasi dapat menghubungi Sekretariat Panitia :</strong></p>\n    <ul style=\"list-style-type: none; padding-left: 0;\">\n        <li>1. Agatha Diana Roswanti (085388889862)</li>\n        <li>2. Julaiha Probo Anggraini (082121708023)</li>\n    </ul>\n\n    <p><strong>Registrasi :</strong> 01 Oktober s.d 22 Oktober 2022.</p>\n\n    <div style=\"margin-top: 40px;\">\n        <p>Salam Hangat,<br>\n        <strong>Panitia MUNAS II ACAD-CSIRT.</strong></p>\n    </div>\n\n</div>\n\n\n\n<p class=\"wp-block-paragraph\"></p>\n","link":"https://acad-csirt.org/munas-ii-acad-csirt-2022-2/"},"post-93":{"id":"post-93","title":"Munas II ACAD-CSIRT 2022 Universitas Kristen Maranatha","category":"Uncategorized","category_slug":"general","date":"15 Februari 2026","author":"ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)","image":"/wp-content/uploads/acadcsirt/news-munas-maranatha.jpg","excerpt":"29 Oktober 2022 merupakan hari berserajarah bagi ACAD-CSIRT. Sudah 11 tahun organisasi ACAD-CSIRT akhirnya melaksanakan Munas yang ke-2. Munas ke-2 diadakan di Universitas Kristen Maranatha&#8230;","content":"\n<div style=\"max-width: 850px; margin: auto; font-family: sans-serif; line-height: 1.6; color: #000; padding: 10px;\">\n    <div style=\"margin-bottom: 30px; text-align: justify;\">\n        <p>29 Oktober 2022 merupakan hari berserajarah bagi ACAD-CSIRT. Sudah 11 tahun organisasi ACAD-CSIRT akhirnya melaksanakan Munas yang ke-2. Munas ke-2 diadakan di Universitas Kristen Maranatha Bandung dengan jumlah peserta 300 orang yang terdiri dari 74 perguruan tinggi di seluruh Indonesia. Tema Munas ke-2 kali ini adalah <strong>&#8220;Building National Academy- CSIRT in the Challenging Times&#8221;</strong>.</p>\n    </div>\n\n    <div style=\"margin-bottom: 30px; text-align: center; background: #f4f4f4; padding: 10px; border: 1px solid #ddd;\">\n        <div style=\"position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden;\">\n            <iframe src=\"https://www.youtube.com/embed/UHy13Xt6mFY\" style=\"position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0;\" allowfullscreen></iframe>\n        </div>\n        <p style=\"font-size: 12px; margin-top: 5px; font-style: italic;\">Liputan Kompas TV: Persiapan Akademisi Indonesia Lawan Serangan Siber</p>\n    </div>\n\n    <div style=\"margin-bottom: 30px; text-align: center;\">\n        <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/IMG_1027.jpg\" style=\"max-width: 100%; height: auto; border: 1px solid #ddd;\">\n    </div>\n\n    <div style=\"margin-bottom: 30px;\">\n        <p>Munas ke-2 ACAD-CSIRT berkesempatan menampilkan pembicara-pembicara dari Indonesia dan juga dari luar Indonesia, seperti :</p>\n        <ol style=\"padding-left: 20px;\">\n            <li><strong>Mochamad Ridwan Kamil, S.T. ,M.U.D.</strong> (Gubernur Provinsi Jawa Barat) – <em>“Toward stronger National CSIRT”</em></li>\n            <li><strong>Letnan Jenderal TNI (Purn) Hinsa Siburian</strong> (Kepala Badan Siber dan Sandi Negara) – <em>“Building Academic-CSIRT Prepare Together Response Stronger”</em></li>\n            <li><strong>Muhamad Hasan Chabibie, S.T., M.Si.</strong> (Kepala Pusdatin Kemendikbudristek) – <em>“CSIRT Good Governance in Higher Educational Sector”</em></li>\n            <li><strong>Prof. Dr. Ir. Richardus Eko Indrajit, M.Sc., MBA., MA., M.Phil., M.Si.</strong> (Rektor Universitas Pradita) – <em>“National Acad-CSIRT Road Map”</em></li>\n            <li><strong>Adli Wahid, B.Comm., M.Sc. Comp</strong> (APNIC) – <em>“Building CSIRT Community in Asia Pacific”</em></li>\n            <li><strong>Mr. Kamata</strong> (Organisasi FS-ISAC) – <em>“CSIRT Community : Japan’s Experience”</em></li>\n            <li><strong>Dr. Ika Mardiah, M.Si.</strong> (Kepala Diskominfo Jawa Barat) – <em>“Equipping people to improve CSIRT capability”</em></li>\n            <li><strong>M. Samsuri, S.Pd., MT</strong> (Kepala LLDikti Wilayah IV) – <em>“Building bridges in National Academy CSIRT collaboration to support MBKM Program”</em></li>\n            <li><strong>Amien Harisen Rosyandino, M.Kom</strong> (Praktisi) – <em>“Building People’s Competency in Acad-CSIRT”</em></li>\n        </ol>\n    </div>\n\n    <div style=\"margin-bottom: 30px; text-align: center;\">\n        <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/IMG_7493-scaled.jpg\" style=\"max-width: 100%; height: auto; border: 1px solid #ddd;\">\n    </div>\n\n    <div style=\"margin-bottom: 30px; text-align: justify;\">\n        <p>Agenda utama dalam Munas ke-2 ACAD-CSIRT adalah pemilihan ketua umum yang akan bertugas selama 4 tahun (2022-2026). Seluruh peserta Munas ACAD-CSIRT sepakat untuk menunjuk <strong>Prof. Dr. Ir. Richardus Eko Indrajit, M.Sc., MBA., MA., M.Phil., M.Si.</strong> sebagai Ketua Umum ACAD-CSIRT periode 2022-2026. Selanjutnya Ketua Umum diamanatkan untuk membentuk kepengurusan dalam waktu 30 hari ke depan.</p>\n    </div>\n\n    <div style=\"margin-bottom: 30px; text-align: center;\">\n        <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/IMG_0994-scaled.jpeg\" style=\"max-width: 100%; height: auto; border: 1px solid #ddd;\">\n    </div>\n\n    <div style=\"margin-bottom: 40px; text-align: center; border-top: 1px solid #eee; padding-top: 20px;\">\n        <p>Kami panitia mengucapkan terima kasih kepada pihak-pihak yang mendukung terselenggaranya acara ini. Sampai bertemu pada acara ACAD-CSIRT berikutnya.</p>\n    </div>\n\n    <div style=\"background-color: #f9f9f9; padding: 15px; border-left: 5px solid #004085;\">\n        <p style=\"margin: 0; font-weight: bold;\">Liputan berita kegiatan :</p>\n        <a href=\"https://jabar.tribunnews.com/2022/10/29/acad-csirt-gelar-seminar-nasional-dan-munas-di-kampus-universitas-kristen-maranatha\" target=\"_blank\" style=\"color: #004085; text-decoration: underline;\">\n            Baca selengkapnya di TribunNews Jabar\n        </a>\n    </div>\n\n</div>\n\n\n\n<p class=\"wp-block-paragraph\"></p>\n","link":"https://acad-csirt.org/munas-ii-acad-csirt-2022/"},"post-85":{"id":"post-85","title":"Susunan Kepengurusan ACAD-CSIRT Periode 2022-2026","category":"Uncategorized","category_slug":"general","date":"15 Februari 2026","author":"ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)","image":"/wp-content/uploads/acadcsirt/news-pengurus-sk.jpg","excerpt":"Chairman : Prof. Dr. Ir. Richardus Eko Indrajit, M.Sc., MBA., MA., M.Phil., M.Si. Chief of Operation : Dr. Ir. Charles Lim, BSc., MSc., CCSE, CTIA,&#8230;","content":"<div class=\"wp-block-image\">\n<figure class=\"aligncenter size-large\"><img loading=\"lazy\" decoding=\"async\" width=\"1024\" height=\"657\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/15-1-1024x657.jpg\" alt=\"\" class=\"wp-image-86\" srcset=\"https://acad-csirt.org/wp-content/uploads/2026/02/15-1-1024x657.jpg 1024w, https://acad-csirt.org/wp-content/uploads/2026/02/15-1-300x192.jpg 300w, https://acad-csirt.org/wp-content/uploads/2026/02/15-1-768x493.jpg 768w, https://acad-csirt.org/wp-content/uploads/2026/02/15-1-1536x985.jpg 1536w, https://acad-csirt.org/wp-content/uploads/2026/02/15-1-2048x1314.jpg 2048w\" sizes=\"auto, (max-width: 1024px) 100vw, 1024px\" /></figure>\n</div>\n\n\n<div style=\"max-width: 800px; margin: auto; font-family: sans-serif; line-height: 1.5; color: #000;\">\n    <div style=\"margin-bottom: 20px;\">\n        <p><strong>Chairman :</strong><br>\n        Prof. Dr. Ir. Richardus Eko Indrajit, M.Sc., MBA., MA., M.Phil., M.Si.</p>\n\n        <p><strong>Chief of Operation :</strong><br>\n        Dr. Ir. Charles Lim, BSc., MSc., CCSE, CTIA, CHFI, EDRP, ECSA, ECSP, ECIH, CEH, CE.</p>\n\n        <p><strong>Chief of Organisation :</strong><br>\n        Solikin, S.Si., M.T.</p>\n    </div>\n\n    <table style=\"width: 100%; border-collapse: collapse; margin-bottom: 30px;\">\n        <tbody>\n            <tr>\n                <td colspan=\"2\" style=\"padding: 10px 0; border-bottom: 1px solid #000;\"><strong>1. Deputy Chief of Organisation :</strong></td>\n            </tr>\n            <tr>\n                <td style=\"padding: 8px 0 8px 20px; width: 40%; vertical-align: top;\">a) Deputy 1 (Secretary Generale)</td>\n                <td style=\"padding: 8px 0;\">: Muhammad Ainur Rony, S.Kom, M.T.I.</td>\n            </tr>\n            <tr>\n                <td style=\"padding: 8px 0 8px 20px; vertical-align: top;\">b) Deputy 2 (Financial)</td>\n                <td style=\"padding: 8px 0;\">: Prof. Dwiza Riana, S.Si., M.M., M.Kom</td>\n            </tr>\n            <tr>\n                <td style=\"padding: 8px 0 8px 20px; vertical-align: top;\">c) Deputy 3 (General Deputy)</td>\n                <td style=\"padding: 8px 0;\">: Djoni Setiawan K., S.T., M.T.</td>\n            </tr>\n            <tr>\n                <td colspan=\"2\" style=\"padding: 20px 0 10px 0; border-bottom: 1px solid #000;\"><strong>2. Deputy Chief of Operation :</strong></td>\n            </tr>\n            <tr>\n                <td style=\"padding: 8px 0 8px 20px; vertical-align: top;\">a) Deputy 1 (Collaboration, IR Team Operation, Curriculum Lead)</td>\n                <td style=\"padding: 8px 0;\">: M. Izman Herdiansyah, S.T., M.M., Ph.D.</td>\n            </tr>\n            <tr>\n                <td style=\"padding: 8px 0 8px 20px; vertical-align: top;\">b) Deputy 2 (Competency Development, Curriculum co-lead)</td>\n                <td style=\"padding: 8px 0;\">: Dr. Baskoro Adi P., S.Kom., M.Kom.</td>\n            </tr>\n            <tr>\n                <td style=\"padding: 8px 0 8px 20px; vertical-align: top;\">c) Deputy 3 (Cooperation &#038; Public Relation)</td>\n                <td style=\"padding: 8px 0;\">: Dr. Nina Kurnia Hikmawati, S.E., M.M.</td>\n            </tr>\n        </tbody>\n    </table>\n\n    <div style=\"border-top: 1px solid #000; padding-top: 20px; text-align: center;\">\n        <a href=\"https://drive.google.com/file/d/1Jh8aofr7Hv7NTC-b27qaUrOBfi2Y_R40/view?usp=sharing\" target=\"_blank\" style=\"color: #000; font-weight: bold; text-decoration: underline;\">\n            Download File SK Kepengurusan\n        </a>\n    </div>\n\n</div>\n","link":"https://acad-csirt.org/susunan-kepengurusan-acad-csirt-periode-2022-2026/"},"post-71":{"id":"post-71","title":"Kampus dalam Bahaya Siber","category":"Uncategorized","category_slug":"general","date":"14 Februari 2026","author":"ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)","image":"/wp-content/uploads/acadcsirt/news-kampus-bahaya-siber.jpg","excerpt":"Kegiatan ACAD-CSIRT pada tanggal 20 Juni 2024 bertempat di Ebenezer Building mengusung tema &#8220;Kampus dalam Bahaya Siber&#8221;. Acara ini juga menjadi momentum penting bagi pembentukan&#8230;","content":"\n<div style=\"max-width: 800px; margin: auto; font-family: sans-serif; line-height: 1.6; color: #000;\">\n\n    <div style=\"text-align: center; margin-bottom: 30px;\">\n        <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-19-at-00.22.32-1.jpeg\" alt=\"Poster Kampus dalam Bahaya Siber\" style=\"max-width: 400px; width: 100%; height: auto; border: 1px solid #ddd; padding: 5px;\">\n    </div>\n\n    <div style=\"margin-bottom: 40px; text-align: justify;\">\n        <p>Kegiatan ACAD-CSIRT pada tanggal <strong>20 Juni 2024</strong> bertempat di <strong>Ebenezer Building</strong> mengusung tema &#8220;Kampus dalam Bahaya Siber&#8221;.</p>\n        <p>Acara ini juga menjadi momentum penting bagi pembentukan <strong>komunitas kolaboratif Tim Tanggap Insiden Siber</strong> khusus untuk perguruan tinggi di wilayah JABODETABEK. Inisiatif ini diharapkan dapat memperkuat pertahanan siber kolektif di lingkungan akademisi.</p>\n    </div>\n\n    <div style=\"display: grid; grid-template-columns: 1fr 1fr; gap: 15px;\">\n        \n        <div style=\"border: 1px solid #ddd; padding: 5px; height: 250px;\">\n            <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-20-at-21.57.23-1-1.jpeg\" alt=\"Kegiatan 1\" style=\"width: 100%; height: 100%; object-fit: cover; display: block;\">\n        </div>\n\n        <div style=\"border: 1px solid #ddd; padding: 5px; height: 250px;\">\n            <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-20-at-21.57.22-1-1.jpeg\" alt=\"Kegiatan 2\" style=\"width: 100%; height: 100%; object-fit: cover; display: block;\">\n        </div>\n\n        <div style=\"border: 1px solid #ddd; padding: 5px; height: 250px;\">\n            <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-20-at-21.57.22-2-1.jpeg\" alt=\"Kegiatan 3\" style=\"width: 100%; height: 100%; object-fit: cover; display: block;\">\n        </div>\n\n        <div style=\"border: 1px solid #ddd; padding: 5px; height: 250px;\">\n            <img decoding=\"async\" src=\"https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-20-at-21.57.23-1-1.jpeg\" alt=\"Kegiatan 4\" style=\"width: 100%; height: 100%; object-fit: cover; display: block;\">\n        </div>\n\n    </div>\n\n    <p style=\"font-size: 12px; color: #666; font-style: italic; margin-top: 15px; text-align: center;\">\n        Dokumentasi kegiatan pembentukan komunitas kolaboratif CSIRT wilayah JABODETABEK.\n    </p>\n\n</div>\n\n\n\n<p class=\"wp-block-paragraph\"></p>\n","link":"https://acad-csirt.org/kampus-dalam-bahaya-siber/"},"post-12":{"id":"post-12","title":"Research Team Achieves Breakthrough in Quantum Error Correction","category":"Research","category_slug":"tech","date":"15 Desember 2025","author":"ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)","image":"/wp-content/uploads/acadcsirt/kegiatan-sambutan-pimpinan.png","excerpt":"Our quantum computing team has demonstrated a novel error correction technique that could pave the way for practical quantum computers.","content":"<p>Our quantum computing team has demonstrated a novel error correction technique that could pave the way for practical quantum computers.</p>\n","link":"https://acad-csirt.org/breakthrough-quantum-computing/"},"post-13":{"id":"post-13","title":"New AI Framework Enables Real-Time Processing on Edge Devices","category":"Technology","category_slug":"tech","date":"28 November 2025","author":"ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)","image":"/wp-content/uploads/acadcsirt/kegiatan-soc-dashboard.png","excerpt":"Researchers develop lightweight neural architectures that bring powerful AI capabilities to smartphones and IoT devices.","content":"<p>Researchers develop lightweight neural architectures that bring powerful AI capabilities to smartphones and IoT devices.</p>\n","link":"https://acad-csirt.org/ai-edge-devices/"},"post-14":{"id":"post-14","title":"IPv6 Security Report Published in Collaboration with APJII","category":"Publication","category_slug":"tech","date":"15 Oktober 2024","author":"ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)","image":"/wp-content/uploads/acadcsirt/kegiatan-summit-delegates.png","excerpt":"Comprehensive analysis of IPv6 network security across Indonesian ISPs reveals key insights and recommendations.","content":"<p>Comprehensive analysis of IPv6 network security across Indonesian ISPs reveals key insights and recommendations.</p>\n","link":"https://acad-csirt.org/ipv6-security-report/"},"post-15":{"id":"post-15","title":"ACADCSIRT Presents at International Honeypot Conference","category":"Event","category_slug":"event","date":"20 September 2024","author":"ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)","image":"/wp-content/uploads/acadcsirt/kegiatan-soc-lab.png","excerpt":"Our team shared latest findings on advanced honeypot techniques at the annual International Honeypot Research Conference.","content":"<p>Our team shared latest findings on advanced honeypot techniques at the annual International Honeypot Research Conference.</p>\n","link":"https://acad-csirt.org/honeypot-conference/"},"post-16":{"id":"post-16","title":"New Partnership with BSSN Strengthens National Cybersecurity","category":"Partnership","category_slug":"partnership","date":"10 Agustus 2024","author":"ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)","image":"/wp-content/uploads/acadcsirt/kegiatan-sambutan-pimpinan.png","excerpt":"Strategic collaboration with the National Cyber and Crypto Agency to enhance Indonesia&#8217;s cybersecurity infrastructure.","content":"<p>Strategic collaboration with the National Cyber and Crypto Agency to enhance Indonesia&#8217;s cybersecurity infrastructure.</p>\n","link":"https://acad-csirt.org/partnership-bssn/"},"post-17":{"id":"post-17","title":"SOC Best Practices Workshop Attracts Industry Leaders","category":"Event","category_slug":"event","date":"5 Juli 2024","author":"ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)","image":"/wp-content/uploads/acadcsirt/kegiatan-soc-dashboard.png","excerpt":"Over 100 security professionals attended our workshop on modern Security Operations Center methodologies.","content":"<p>Over 100 security professionals attended our workshop on modern Security Operations Center methodologies.</p>\n","link":"https://acad-csirt.org/soc-workshop/"}}
    </script>


    <!-- ==========================================================================
         Section 5: Suara Pimpinan & Dokumen Acuan (Leadership & Governance)
         ========================================================================== -->
    <section class="acad-leadership-section" id="leadership">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <h2 class="leadership-heading">
                        "Kedaulatan Riset Bangsa Berakar pada Integritas Keamanan Siber Kampus"
                    </h2>
                    <!-- Leadership Photo Banner: Clean Placement Above Quote Without Shadow -->
                    <div class="leadership-media-banner">
                        <img src="<?php echo esc_url( home_url( '/wp-content/uploads/acadcsirt/kegiatan-sambutan-pimpinan.png' ) ); ?>" alt="Sambutan dan Pengarahan Kepemimpinan ACAD-CSIRT" class="leadership-media-img">
                    </div>

                    <blockquote class="leadership-quote">
                        <p>
                            Perguruan tinggi menyimpan karya intelektual, basis data sivitas akademika, dan riset-riset strategis masa depan bangsa. ACAD-CSIRT hadir bukan hanya sebagai pemadam kebakaran saat terjadi peretasan, melainkan sebagai wadah gotong royong nasional agar setiap kampus memiliki kapasitas pertahanan siber yang mandiri, tanggap, dan terstandarisasi.
                        </p>
                        <footer>
                            <strong>Prof. Richardus Eko Indrajit</strong>
                            <span>Ketua Umum ACAD-CSIRT Indonesia • Guru Besar Ilmu Komputer</span>
                        </footer>
                    </blockquote>
                </div>

                <!-- Downloadable Guidance Documents -->
                <div class="col-lg-5">
                    <div class="guidance-box">
                        <div class="guidance-header">
                            <h4>Dokumen Acuan & Standar Resmi</h4>
                        </div>
                        <p class="guidance-desc">Pedoman teknis pembentukan CSIRT, format pelaporan insiden, dan regulasi pemerintah yang dapat diunduh gratis oleh pengelola IT kampus.</p>

                        <div class="guidance-list">
                            <a href="<?php echo esc_url( home_url( '/history/' ) ); ?>" class="guidance-item">
                                <div class="g-info">
                                    <span class="g-title">Template Dokumen RFC 2350 Kampus</span>
                                    <span class="g-sub">Standar Deskripsi CSIRT Institusi</span>
                                </div>
                            </a>

                            <a href="<?php echo esc_url( home_url( '/history/' ) ); ?>" class="guidance-item">
                                <div class="g-info">
                                    <span class="g-title">Peraturan BSSN No. 10/2020 (TTIS)</span>
                                    <span class="g-sub">Regulasi Registrasi & Standar CSIRT</span>
                                </div>
                            </a>

                            <a href="<?php echo esc_url( home_url( '/history/' ) ); ?>" class="guidance-item">
                                <div class="g-info">
                                    <span class="g-title">Format Formulir Laporan Insiden</span>
                                    <span class="g-sub">Standard Incident Intake Template</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Functional Leadership Grouping (Categorized by Function) -->
            <div class="functional-leadership-grid">
                <!-- Group 1: Leadership & Advisory -->
                <div class="func-group-card">
                    <div class="func-group-header">
                        <h4 class="func-group-title"><i class="fa-solid fa-crown"></i> Dewan Pimpinan &amp; Pengarah</h4>
                    </div>
                    <div class="func-member-item">
                        <div class="func-member-avatar"><i class="fa-solid fa-user-tie"></i></div>
                        <div class="func-member-info">
                            <h5>Prof. Dr. Ir. Richardus Eko Indrajit</h5>
                            <span>Ketua Umum ACAD-CSIRT • Guru Besar Ilmu Komputer</span>
                        </div>
                    </div>
                    <div class="func-member-item">
                        <div class="func-member-avatar"><i class="fa-solid fa-user-shield"></i></div>
                        <div class="func-member-info">
                            <h5>Dr. Ir. Charles Lim, BSc., MSc.</h5>
                            <span>Chief of Operation • Dewan Pembina &amp; Pakar Keamanan Siber</span>
                        </div>
                    </div>
                </div>

                <!-- Group 2: Operational & Organization -->
                <div class="func-group-card">
                    <div class="func-group-header">
                        <h4 class="func-group-title"><i class="fa-solid fa-sitemap"></i> Manajemen Operasional &amp; Organisasi</h4>
                    </div>
                    <div class="func-member-item">
                        <div class="func-member-avatar"><i class="fa-solid fa-user-gear"></i></div>
                        <div class="func-member-info">
                            <h5>Solikin, S.Si., M.T.</h5>
                            <span>Chief of Organisation • Koordinasi Sektoral &amp; Kemitraan BSSN</span>
                        </div>
                    </div>
                    <div class="func-member-item">
                        <div class="func-member-avatar"><i class="fa-solid fa-user-check"></i></div>
                        <div class="func-member-info">
                            <h5>Muhammad Ainur Rony, S.Kom, M.T.I.</h5>
                            <span>Sekretaris Jenderal • Pelayanan Registrasi &amp; Tata Kelola</span>
                        </div>
                    </div>
                </div>

                <!-- Group 3: Technical & Community Coordinators -->
                <div class="func-group-card">
                    <div class="func-group-header">
                        <h4 class="func-group-title"><i class="fa-solid fa-microchip"></i> Kepemimpinan Teknis &amp; Riset</h4>
                    </div>
                    <div class="func-member-item">
                        <div class="func-member-avatar"><i class="fa-solid fa-terminal"></i></div>
                        <div class="func-member-info">
                            <h5>Tim Triage &amp; Analis SOC Kampus</h5>
                            <span>Operasional 24/7 • Monitoring Telemetri &amp; Mitigasi Insiden</span>
                        </div>
                    </div>
                    <div class="func-member-item">
                        <div class="func-member-avatar"><i class="fa-solid fa-network-wired"></i></div>
                        <div class="func-member-info">
                            <h5>Koordinator Wilayah Perguruan Tinggi</h5>
                            <span>Perwakilan Regional • Pendampingan CSIRT Kampus Se-Indonesia</span>
                        </div>
                    </div>
                </div>
            </div>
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
                            <p class="join-profile-desc">Pendaftaran unit TTIS universitas, pendampingan sertifikasi STR BSSN, dokumen profil RFC 2350, dan integrasi jejaring tanggap insiden.</p>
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
    <div class="acad-modal-backdrop" id="acadCampusModal" role="dialog" aria-modal="true" aria-labelledby="cmUnivName">
        <div class="acad-modal-dialog modal-dialog-large campus-profile-modal-dialog">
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
                                <span class="cm-spec-label"><i class="fa-solid fa-file-shield"></i> Profil RFC 2350:</span>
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
                            <span>Unit ini berkoordinasi aktif dengan Pusat Operasi Keamanan Siber Nasional (Pusopskamsinas) BSSN dan Hub Sektoral <strong>ACAD-CSIRT Indonesia</strong>.</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="acad-modal-footer">
                <span class="cm-footer-note"><i class="fa-solid fa-database"></i> Database Resmi TTIS Pendidikan Tinggi Terverifikasi</span>
                <div class="cm-footer-btns">
                    <button type="button" class="btn-org-secondary" onclick="__closeCampusModal()">Tutup</button>
                    <a href="#" id="cmVisitBtn" target="_blank" rel="noopener" class="btn-org-primary">
                        <span>Buka Portal Resmi</span>
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ==========================================================================
         Section 8: High-Tech Cybersecurity Institutional Footer
         ========================================================================== -->
    <footer class="acad-cyber-footer">
        <div class="container">
            <div class="footer-top-row">
                <!-- Col 1 -->
                <div class="footer-col">
                    <div class="island-logo" style="margin-bottom: 16px;">
                        <span class="logo-acad">ACAD</span><span class="logo-csirt">CSIRT</span>
                    </div>
                    <p>
                        Academic Computer Security Incident Response Team (ACAD-CSIRT) Indonesia adalah konsorsium koordinasi nirlaba pertahanan dan tanggap insiden siber perguruan tinggi negeri dan swasta se-Indonesia dalam koordinasi bersama Badan Siber dan Sandi Negara (BSSN).
                    </p>
                    <div class="pgp-box">
                        <strong>PGP FINGERPRINT (RFC 2350):</strong><br>
                        8A4C 910E 33FD B850 35E0 6341 721A 902F 4A8C 9E21
                    </div>
                </div>

                <!-- Col 2 -->
                <div class="footer-col">
                    <h4>Pilar Ekosistem</h4>
                    <ul class="footer-links">
                        <li><a href="#incident"><i class="fa-solid fa-chevron-right"></i> Triage Insiden Darurat 24/7</a></li>
                        <li><a href="#capability"><i class="fa-solid fa-chevron-right"></i> 4-Tier Learning Paths</a></li>
                        <li><a href="#community"><i class="fa-solid fa-chevron-right"></i> Direktori CSIRT BSSN</a></li>
                        <li><a href="#research"><i class="fa-solid fa-chevron-right"></i> Riset Honeynet &amp; SOC</a></li>
                        <li><a href="#activities"><i class="fa-solid fa-chevron-right"></i> Agenda &amp; Dokumentasi Kegiatan</a></li>
                    </ul>
                </div>

                <!-- Col 3 -->
                <div class="footer-col">
                    <h4>7 Pilar Navigasi</h4>
                    <ul class="footer-links">
                        <li><a href="#about"><i class="fa-solid fa-chevron-right"></i> About ACAD-CSIRT</a></li>
                        <li><a href="#community"><i class="fa-solid fa-chevron-right"></i> Community &amp; Direktori</a></li>
                        <li><a href="#capability"><i class="fa-solid fa-chevron-right"></i> Capability &amp; Training</a></li>
                        <li><a href="#incident"><i class="fa-solid fa-chevron-right"></i> Incident Response Protocol</a></li>
                        <li><a href="#research"><i class="fa-solid fa-chevron-right"></i> Research &amp; Innovation</a></li>
                        <li><a href="#activities"><i class="fa-solid fa-chevron-right"></i> Events &amp; Kegiatan</a></li>
                        <li><a href="#knowledge"><i class="fa-solid fa-chevron-right"></i> Knowledge &amp; Berita</a></li>
                    </ul>
                </div>

                <!-- Col 4 -->
                <div class="footer-col">
                    <h4>Sekretariat Nasional</h4>
                    <p style="margin-bottom: 10px;">
                        <i class="fa-solid fa-location-dot" style="color: var(--csirt-terracotta-bright); margin-right: 6px;"></i>
                        Gedung Rektorat &amp; Pusat Riset Siber, Banten / DKI Jakarta, Indonesia.
                    </p>
                    <p style="margin-bottom: 10px;">
                        <i class="fa-solid fa-envelope" style="color: var(--csirt-terracotta-bright); margin-right: 6px;"></i>
                        sekretariat@acad-csirt.id
                    </p>
                    <p>
                        <i class="fa-solid fa-globe" style="color: var(--csirt-terracotta-bright); margin-right: 6px;"></i>
                        www.acad-csirt.org
                    </p>
                </div>
            </div>

            <div class="footer-bottom-row">
                <div class="footer-copy">
                    &copy; <?php echo date('Y'); ?> <strong>ACAD-CSIRT Indonesia</strong> • Academic Computer Security Incident Response Team. Hak Cipta Dilindungi.
                </div>
                <div class="footer-compliance">
                    RFC 2350 Profile Compliant • BSSN TTIS Guidelines • Kepatuhan UU No. 27/2022 (PDP)
                </div>
            </div>
        </div>
    </footer>
</div>

<?php 
// Suppress legacy Header Footer Elementor templates from rendering on ACAD-CSIRT custom portal
add_filter( 'enable_hfe_render_footer', '__return_false', 999 );
add_filter( 'hfe_footer_enabled', '__return_false', 999 );
get_footer(); 
?>
