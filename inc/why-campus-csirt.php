<?php
/**
 * ACAD-CSIRT Component: Why Establish a Campus CSIRT? / Mengapa Membangun CSIRT Kampus?
 * High-impact executive & operational rationale for higher-education CSIRTs.
 * Fully responsive, bilingual (ID/EN), dark/light adaptive, aligned with BSSN No. 10/2020, UU PDP No. 27/2022 & UU ITE (2008, 2016, 2024).
 *
 * @package Inotek
 */
?>
<style id="acad-why-campus-csirt-css">
.why-establish-csirt-wrap {
  margin-top: 60px;
  position: relative;
  z-index: 2;
  border-radius: 24px;
  background: linear-gradient(135deg, rgba(13, 20, 36, 0.92) 0%, rgba(7, 10, 18, 0.96) 100%);
  border: 1px solid rgba(224, 99, 65, 0.28);
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.45), 0 0 40px rgba(224, 99, 65, 0.05);
  padding: 48px 44px;
  overflow: hidden;
  transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

html[data-theme="light"] .why-establish-csirt-wrap {
  background: #FFFFFF;
  border-color: rgba(224, 99, 65, 0.2);
  box-shadow: 0 12px 40px rgba(0, 0, 0, 0.06), 0 2px 10px rgba(224, 99, 65, 0.04);
}

.why-establish-csirt-wrap::before {
  content: '';
  position: absolute;
  top: -120px;
  right: -100px;
  width: 450px;
  height: 450px;
  background: radial-gradient(circle, rgba(224, 99, 65, 0.12) 0%, rgba(56, 189, 248, 0.06) 50%, transparent 70%);
  pointer-events: none;
  z-index: 0;
}

.why-csirt-inner {
  position: relative;
  z-index: 1;
}

/* Header */
.why-csirt-header {
  margin-bottom: 36px;
  text-align: center;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.why-csirt-kicker {
  display: none !important;
}

.why-csirt-title {
  font-family: 'Outfit', sans-serif;
  font-size: clamp(1.9rem, 3.2vw, 2.7rem);
  font-weight: 800;
  color: #FFFFFF;
  line-height: 1.25;
  letter-spacing: -0.02em;
  margin: 0 auto 16px;
  text-align: center;
}

html[data-theme="light"] .why-csirt-title {
  color: #0F172A;
}

.why-csirt-title-bar {
  width: 70px;
  height: 4px;
  border-radius: 2px;
  background: linear-gradient(90deg, #E06341 0%, #F59E0B 100%);
  margin: 0 auto;
}

/* 2-Column Editorial Narrative */
.why-csirt-narrative-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 28px;
  margin-bottom: 40px;
}

.why-narrative-card {
  position: relative;
  background: rgba(18, 26, 44, 0.65);
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 18px;
  padding: 30px 32px;
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  display: flex;
  flex-direction: column;
  justify-content: flex-start;
  overflow: hidden;
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

html[data-theme="light"] .why-narrative-card {
  background: #F8FAFC;
  border-color: #E2E8F0;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
}

.why-narrative-card:hover {
  transform: translateY(-3px);
  border-color: rgba(224, 99, 65, 0.4);
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.3);
}

html[data-theme="light"] .why-narrative-card:hover {
  box-shadow: 0 8px 24px rgba(224, 99, 65, 0.1);
}

.narrative-card-badge {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-family: var(--font-heading, sans-serif);
  font-size: 0.82rem;
  font-weight: 700;
  color: #E06341;
  text-transform: uppercase;
  letter-spacing: 0.04em;
  margin-bottom: 16px;
}

.narrative-card-badge i {
  font-size: 0.95rem;
}

.narrative-card-defense .narrative-card-badge {
  color: #38BDF8;
}

.narrative-card-ecosystem .narrative-card-badge {
  color: #E06341;
}

.why-narrative-text {
  font-size: 1.02rem;
  line-height: 1.82;
  color: #CBD5E1;
  margin: 0;
  text-align: justify;
}

html[data-theme="light"] .why-narrative-text {
  color: #334155;
}

/* 4 Core Pillars Benefit Grid */
.why-csirt-pillars-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
  margin-bottom: 40px;
}

.why-pillar-card {
  background: rgba(15, 23, 42, 0.6);
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 16px;
  padding: 24px 22px;
  display: flex;
  flex-direction: column;
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  position: relative;
  overflow: hidden;
}

html[data-theme="light"] .why-pillar-card {
  background: #FFFFFF;
  border-color: #E2E8F0;
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
}

.why-pillar-card:hover {
  transform: translateY(-4px);
  border-color: var(--pillar-accent, #E06341);
  box-shadow: 0 10px 28px rgba(0, 0, 0, 0.35);
}

html[data-theme="light"] .why-pillar-card:hover {
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
}

.why-pillar-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 3px;
  background: var(--pillar-accent, #E06341);
  opacity: 0.8;
}

.pillar-card-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 14px;
}

.pillar-icon-box {
  width: 44px;
  height: 44px;
  border-radius: 12px;
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.1);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.15rem;
  color: var(--pillar-accent, #E06341);
  transition: all 0.25s ease;
}

html[data-theme="light"] .pillar-icon-box {
  background: #F8FAFC;
  border-color: #E2E8F0;
}

.why-pillar-card:hover .pillar-icon-box {
  background: var(--pillar-accent);
  color: #07090E;
  transform: scale(1.05);
}

.pillar-number-tag {
  font-family: var(--font-mono, monospace);
  font-size: 0.85rem;
  font-weight: 700;
  color: #64748B;
  opacity: 0.7;
}

.pillar-kicker {
  font-family: var(--font-mono, monospace);
  font-size: 0.7rem;
  font-weight: 700;
  color: var(--pillar-accent, #E06341);
  letter-spacing: 0.08em;
  text-transform: uppercase;
  margin-bottom: 6px;
  display: block;
}

.pillar-title {
  font-family: 'Outfit', sans-serif;
  font-size: 1.08rem;
  font-weight: 700;
  color: #FFFFFF;
  line-height: 1.35;
  margin: 0 0 10px;
}

html[data-theme="light"] .pillar-title {
  color: #0F172A;
}

.pillar-desc {
  font-size: 0.88rem;
  line-height: 1.65;
  color: #94A3B8;
  margin: 0;
}

html[data-theme="light"] .pillar-desc {
  color: #64748B;
}

/* Call to Action Banner */
.why-csirt-cta-banner {
  background: linear-gradient(135deg, rgba(224, 99, 65, 0.12) 0%, rgba(15, 23, 42, 0.8) 100%);
  border: 1px solid rgba(224, 99, 65, 0.35);
  border-radius: 18px;
  padding: 30px 36px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 24px;
}

html[data-theme="light"] .why-csirt-cta-banner {
  background: #FFF7F5;
  border-color: rgba(224, 99, 65, 0.3);
  box-shadow: 0 6px 20px rgba(224, 99, 65, 0.06);
}

.why-cta-text-group {
  max-width: 600px;
}

.why-cta-heading {
  font-family: 'Outfit', sans-serif;
  font-size: 1.25rem;
  font-weight: 800;
  color: #FFFFFF;
  margin: 0 0 6px;
  line-height: 1.3;
}

html[data-theme="light"] .why-cta-heading {
  color: #0F172A;
}

.why-cta-sub {
  font-size: 0.92rem;
  line-height: 1.6;
  color: #CBD5E1;
  margin: 0;
}

html[data-theme="light"] .why-cta-sub {
  color: #475569;
}

.why-cta-action-btns {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
}

.btn-why-csirt-primary {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 11px 22px;
  background: linear-gradient(135deg, #E06341 0%, #C84A25 100%);
  border: 1px solid rgba(255, 255, 255, 0.25);
  border-radius: 12px;
  color: #FFFFFF !important;
  font-family: var(--font-heading, sans-serif);
  font-size: 0.88rem;
  font-weight: 700;
  cursor: pointer;
  text-decoration: none;
  box-shadow: 0 4px 16px rgba(224, 99, 65, 0.35);
  transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

.btn-why-csirt-primary:hover {
  transform: translateY(-2px);
  background: linear-gradient(135deg, #EB7252 0%, #D45330 100%);
  box-shadow: 0 8px 24px rgba(224, 99, 65, 0.45);
}

.btn-why-csirt-secondary {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 11px 20px;
  background: rgba(255, 255, 255, 0.06);
  border: 1px solid rgba(255, 255, 255, 0.15);
  border-radius: 12px;
  color: #CBD5E1 !important;
  font-family: var(--font-heading, sans-serif);
  font-size: 0.88rem;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.2s ease;
}

html[data-theme="light"] .btn-why-csirt-secondary {
  background: #FFFFFF;
  border-color: #CBD5E1;
  color: #334155 !important;
}

.btn-why-csirt-secondary:hover {
  background: rgba(255, 255, 255, 0.12);
  border-color: #E06341;
  color: #FFFFFF !important;
  transform: translateY(-2px);
}

html[data-theme="light"] .btn-why-csirt-secondary:hover {
  background: #F1F5F9;
  border-color: #E06341;
  color: #0F172A !important;
}

.btn-why-csirt-ghost {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 11px 18px;
  background: transparent;
  border: 1px dashed rgba(255, 255, 255, 0.16);
  border-radius: 12px;
  color: #94A3B8 !important;
  font-size: 0.85rem;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.2s ease;
}

html[data-theme="light"] .btn-why-csirt-ghost {
  border-color: #CBD5E1;
  color: #64748B !important;
}

.btn-why-csirt-ghost:hover {
  border-color: #E06341;
  color: #E06341 !important;
}

/* Responsive Breakpoints */
@media (max-width: 1024px) {
  .why-csirt-pillars-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 768px) {
  .why-establish-csirt-wrap {
    padding: 32px 20px;
    margin-top: 40px;
    border-radius: 18px;
  }
  .why-csirt-narrative-grid {
    grid-template-columns: 1fr;
    gap: 18px;
  }
  .why-narrative-card {
    padding: 22px 20px;
  }
  .why-narrative-text {
    font-size: 0.95rem;
    line-height: 1.75;
    text-align: left;
  }
  .why-csirt-pillars-grid {
    grid-template-columns: 1fr;
    gap: 14px;
  }
  .why-csirt-cta-banner {
    padding: 24px 20px;
    flex-direction: column;
    align-items: flex-start;
  }
  .why-cta-action-btns {
    width: 100%;
    flex-direction: column;
    align-items: stretch;
  }
  .btn-why-csirt-primary,
  .btn-why-csirt-secondary,
  .btn-why-csirt-ghost {
    justify-content: center;
    width: 100%;
  }
}
</style>

<section class="why-establish-csirt-wrap" id="whyCampusCsirt" aria-labelledby="whyCsirtMainTitle">
    <div class="why-csirt-inner">
        <!-- Section Header -->
        <div class="why-csirt-header">
            <h2 class="why-csirt-title" id="whyCsirtMainTitle" data-lang-id="Mengapa Membangun CSIRT Kampus?" data-lang-en="Why Establish a Campus CSIRT?">
                Mengapa Membangun CSIRT Kampus?
            </h2>
            <div class="why-csirt-title-bar"></div>
        </div>

        <!-- 2-Column Editorial Narrative Layout -->
        <div class="why-csirt-narrative-grid">
            <!-- Narrative Column 1: Internal Protection & Proactive Defense -->
            <div class="why-narrative-card narrative-card-defense">
                <div class="narrative-card-badge">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span data-lang-id="Pertahanan Proaktif Kampus" data-lang-en="Proactive Campus Cyber Defense">Pertahanan Proaktif Kampus</span>
                </div>
                <p class="why-narrative-text" 
                   data-lang-id="Membentuk Tim Tanggap Insiden Siber (CSIRT) di lingkungan perguruan tinggi adalah langkah paling efektif untuk mengubah postur IT kampus dari reaktif menjadi proaktif dalam menghadapi ancaman siber. Dengan jaringan yang terbuka dan repositori data yang masif—mulai dari data pribadi sivitas akademika hingga kekayaan intelektual hasil riset—kampus menjadi target utama serangan ransomware, kebocoran data, dan web defacement. Kehadiran CSIRT internal memastikan kampus memiliki tim mandiri yang memahami topologi jaringan lokal, sehingga mampu mendeteksi kerentanan lebih awal serta menangani insiden secara cepat dan tepat sebelum melumpuhkan sistem akademik utama." 
                   data-lang-en="Building a campus Computer Security Incident Response Team (CSIRT) is the most effective way for higher education institutions to transition from a reactive IT posture to a proactive cyber defense strategy. Universities are prime targets for ransomware, data breaches, and web defacement due to their decentralized networks and massive repositories of intellectual property and student data. By establishing an internal CSIRT, your campus gains a dedicated, context-aware team capable of identifying vulnerabilities, preserving critical digital evidence, and rapidly containing active threats before they disrupt academic operations, research databases, or administrative portals.">
                    Membentuk Tim Tanggap Insiden Siber (CSIRT) di lingkungan perguruan tinggi adalah langkah paling efektif untuk mengubah postur IT kampus dari reaktif menjadi proaktif dalam menghadapi ancaman siber. Dengan jaringan yang terbuka dan repositori data yang masif—mulai dari data pribadi sivitas akademika hingga kekayaan intelektual hasil riset—kampus menjadi target utama serangan ransomware, kebocoran data, dan web defacement. Kehadiran CSIRT internal memastikan kampus memiliki tim mandiri yang memahami topologi jaringan lokal, sehingga mampu mendeteksi kerentanan lebih awal serta menangani insiden secara cepat dan tepat sebelum melumpuhkan sistem akademik utama.
                </p>
                <div class="narrative-card-glow"></div>
            </div>

            <!-- Narrative Column 2: Ecosystem Collaboration & Live Learning Lab -->
            <div class="why-narrative-card narrative-card-ecosystem">
                <div class="narrative-card-badge">
                    <i class="fa-solid fa-network-wired"></i>
                    <span data-lang-id="Kolaborasi Nasional &amp; Laboratorium Hidup" data-lang-en="National Collaboration &amp; Live Lab">Kolaborasi Nasional &amp; Laboratorium Hidup</span>
                </div>
                <p class="why-narrative-text" 
                   data-lang-id="Lebih dari sekadar perlindungan internal, membangun CSIRT kampus membuka jalur kolaborasi strategis dalam ekosistem ketahanan siber nasional berlandaskan hukum yang kokoh. Bersama jaringan ACAD-CSIRT Indonesia, kampus Anda terintegrasi langsung dengan regulasi BSSN (Peraturan BSSN No. 10/2020), mandat perlindungan data pribadi UU PDP No. 27 Tahun 2022, serta kerangka regulasi transaksi dan keamanan siber UU ITE (UU No. 11 Tahun 2008, Perubahan Pertama UU No. 19 Tahun 2016, dan Perubahan Kedua UU No. 1 Tahun 2024). Melalui integrasi ini, kampus memperoleh akses pertukaran intelijen ancaman (threat intelligence) dan Security Operations Center (SOC), sekaligus memfungsikan CSIRT sebagai laboratorium hidup yang membina talenta mahasiswa dalam menangani ancaman siber nyata." 
                   data-lang-en="Moreover, registering your university CSIRT opens the door to a powerful ecosystem of national and global collaboration grounded in a robust legal framework. Through the ACAD-CSIRT Indonesia network, your campus integrates directly with BSSN guidelines (Peraturan BSSN No. 10/2020), strict Personal Data Protection compliance under UU PDP No. 27/2022, and comprehensive cyber regulations under the ITE Law (Law No. 11/2008, 1st Amendment Law No. 19/2016, and 2nd Amendment Law No. 1/2024). In addition to gaining access to real-time threat intelligence feeds and continuous SOC monitoring, a campus CSIRT serves as a live learning laboratory where students and researchers build hands-on defensive skills to meet the soaring demands of the global cyber market.">
                    Lebih dari sekadar perlindungan internal, membangun CSIRT kampus membuka jalur kolaborasi strategis dalam ekosistem ketahanan siber nasional berlandaskan hukum yang kokoh. Bersama jaringan ACAD-CSIRT Indonesia, kampus Anda terintegrasi langsung dengan regulasi BSSN (Peraturan BSSN No. 10/2020), mandat perlindungan data pribadi UU PDP No. 27 Tahun 2022, serta kerangka regulasi transaksi dan keamanan siber UU ITE (UU No. 11 Tahun 2008, Perubahan Pertama UU No. 19 Tahun 2016, dan Perubahan Kedua UU No. 1 Tahun 2024). Melalui integrasi ini, kampus memperoleh akses pertukaran intelijen ancaman (threat intelligence) dan Security Operations Center (SOC), sekaligus memfungsikan CSIRT sebagai laboratorium hidup yang membina talenta mahasiswa dalam menangani ancaman siber nyata.
                </p>
                <div class="narrative-card-glow"></div>
            </div>
        </div>

        <!-- 4 Core Pillars Benefit Grid -->
        <div class="why-csirt-pillars-grid">
            <!-- Pillar 1: Proactive Defense -->
            <div class="why-pillar-card" style="--pillar-accent: #38BDF8;">
                <div class="pillar-card-top">
                    <div class="pillar-icon-box">
                        <i class="fa-solid fa-shield-virus"></i>
                    </div>
                    <span class="pillar-number-tag">01</span>
                </div>
                <span class="pillar-kicker" data-lang-id="POSTUR SIBER" data-lang-en="CYBER POSTURE">POSTUR SIBER</span>
                <h3 class="pillar-title" data-lang-id="Dari Reaktif Menjadi Proaktif" data-lang-en="From Reactive to Proactive">
                    Dari Reaktif Menjadi Proaktif
                </h3>
                <p class="pillar-desc" data-lang-id="Deteksi dini celah kerentanan, isolasi malware, serta preservasi bukti digital sebelum melumpuhkan portal akademik dan sistem riset." data-lang-en="Early vulnerability discovery, swift malware containment, and digital evidence preservation before impacting academic portals.">
                    Deteksi dini celah kerentanan, isolasi malware, serta preservasi bukti digital sebelum melumpuhkan portal akademik dan sistem riset.
                </p>
            </div>

            <!-- Pillar 2: BSSN, UU PDP & UU ITE -->
            <div class="why-pillar-card" style="--pillar-accent: #E06341;">
                <div class="pillar-card-top">
                    <div class="pillar-icon-box">
                        <i class="fa-solid fa-stamp"></i>
                    </div>
                    <span class="pillar-number-tag">02</span>
                </div>
                <span class="pillar-kicker" data-lang-id="REGULASI &amp; STR" data-lang-en="REGULATION &amp; STR">REGULASI &amp; STR</span>
                <h3 class="pillar-title" data-lang-id="Kepatuhan UU PDP, UU ITE &amp; STR BSSN" data-lang-en="BSSN, PDP Law &amp; ITE Law Compliance">
                    Kepatuhan UU PDP, UU ITE &amp; STR BSSN
                </h3>
                <p class="pillar-desc" data-lang-id="Kepatuhan hukum kuat berlandaskan mandat UU PDP No. 27 Tahun 2022, kerangka regulasi transaksi &amp; keamanan siber UU ITE (UU No. 11/2008, Perubahan Pertama UU No. 19/2016, dan Perubahan Kedua UU No. 1/2024), serta integrasi resmi Peraturan BSSN No. 10/2020 untuk sertifikasi Surat Tanda Registrasi (STR)." data-lang-en="Robust legal compliance grounded in the Personal Data Protection Law (UU PDP No. 27/2022), the complete ITE Law framework (Law No. 11/2008, 1st Amendment Law No. 19/2016, and 2nd Amendment Law No. 1/2024), and official BSSN Regulation No. 10/2020 for STR certification.">
                    Kepatuhan hukum kuat berlandaskan mandat UU PDP No. 27 Tahun 2022, kerangka regulasi transaksi &amp; keamanan siber UU ITE (UU No. 11/2008, Perubahan Pertama UU No. 19/2016, dan Perubahan Kedua UU No. 1/2024), serta integrasi resmi Peraturan BSSN No. 10/2020 untuk sertifikasi Surat Tanda Registrasi (STR).
                </p>
            </div>

            <!-- Pillar 3: Threat Intelligence & SOC -->
            <div class="why-pillar-card" style="--pillar-accent: #F59E0B;">
                <div class="pillar-card-top">
                    <div class="pillar-icon-box">
                        <i class="fa-solid fa-satellite-dish"></i>
                    </div>
                    <span class="pillar-number-tag">03</span>
                </div>
                <span class="pillar-kicker" data-lang-id="INTELIJEN SIBER" data-lang-en="THREAT INTEL">INTELIJEN SIBER</span>
                <h3 class="pillar-title" data-lang-id="Threat Intelligence &amp; Sensor SOC" data-lang-en="Threat Intelligence &amp; SOC Sensors">
                    Threat Intelligence &amp; Sensor SOC
                </h3>
                <p class="pillar-desc" data-lang-id="Akses langsung ke feed intelijen ancaman real-time (MISP), honeynet kampus terdistribusi, serta asistensi teknis darurat saat insiden." data-lang-en="Direct access to real-time threat intelligence feeds (MISP), distributed campus honeynets, and coordinated emergency assistance.">
                    Akses langsung ke feed intelijen ancaman real-time (MISP), honeynet kampus terdistribusi, serta asistensi teknis darurat saat insiden.
                </p>
            </div>

            <!-- Pillar 4: Live Learning Lab -->
            <div class="why-pillar-card" style="--pillar-accent: #10B981;">
                <div class="pillar-card-top">
                    <div class="pillar-icon-box">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <span class="pillar-number-tag">04</span>
                </div>
                <span class="pillar-kicker" data-lang-id="TALENTA &amp; RISET" data-lang-en="TALENT &amp; RESEARCH">TALENTA &amp; RISET</span>
                <h3 class="pillar-title" data-lang-id="Laboratorium Hidup Talenta Kampus" data-lang-en="Live Academic Learning Laboratory">
                    Laboratorium Hidup Talenta Kampus
                </h3>
                <p class="pillar-desc" data-lang-id="Kawah candradimuka riset pertahanan siber di mana mahasiswa dan dosen mengasah keterampilan teknis menangani ancaman riil." data-lang-en="A live training ground where students and researchers build hands-on defensive capabilities to meet soaring market demands.">
                    Kawah candradimuka riset pertahanan siber di mana mahasiswa dan dosen mengasah keterampilan teknis menangani ancaman riil.
                </p>
            </div>
        </div>

        <!-- Call-to-Action Bar -->
        <div class="why-csirt-cta-banner">
            <div class="why-cta-text-group">
                <h4 class="why-cta-heading" data-lang-id="Siapkan Pembentukan CSIRT Perguruan Tinggi Anda" data-lang-en="Ready to Establish Your Campus CSIRT?">
                    Siapkan Pembentukan CSIRT Perguruan Tinggi Anda
                </h4>
                <p class="why-cta-sub" data-lang-id="ACAD-CSIRT mendampingi kampus Anda memenuhi kepatuhan UU PDP &amp; UU ITE, percepatan sertifikasi STR BSSN, hingga integrasi monitoring SOC aktif." data-lang-en="ACAD-CSIRT guides your institution through PDP &amp; ITE regulatory compliance, official BSSN STR certification, and continuous SOC integration.">
                    ACAD-CSIRT mendampingi kampus Anda memenuhi kepatuhan UU PDP &amp; UU ITE, percepatan sertifikasi STR BSSN, hingga integrasi monitoring SOC aktif.
                </p>
            </div>
            <div class="why-cta-action-btns">
                <button type="button" class="btn-why-csirt-primary" data-acad-start-csirt-trigger="true" onclick="if(typeof openAcadcsirtStartCsirtModal === 'function'){openAcadcsirtStartCsirtModal();}else{window.location.href='<?php echo esc_url( home_url( '/#start-a-csirt' ) ); ?>';}">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span data-lang-id="Bentuk CSIRT Kampus" data-lang-en="Establish a CSIRT">Bentuk CSIRT Kampus</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
                <a href="<?php echo esc_url( home_url( '/direktori-kampus/' ) ); ?>" class="btn-why-csirt-secondary">
                    <i class="fa-solid fa-building-columns"></i>
                    <span data-lang-id="Lihat 55 Kampus Jejaring" data-lang-en="Explore 55 Member Campuses">Lihat 55 Kampus Jejaring</span>
                </a>
                <a href="#documents" class="btn-why-csirt-ghost">
                    <i class="fa-solid fa-file-arrow-down"></i>
                    <span data-lang-id="Unduh Dokumen &amp; Kit" data-lang-en="Download CSIRT Kit">Unduh Dokumen &amp; Kit</span>
                </a>
            </div>
        </div>
    </div>
</section>

