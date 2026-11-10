<?php
/**
 * ACAD-CSIRT Learning Platform (https://learn.acad-csirt.org/)
 * Interactive Overview Modal & Journey CTA Component
 *
 * @package Inotek Child
 */
?>

<!-- ==========================================================================
     Learn ACAD-CSIRT Interactive Details Modal
     ========================================================================== -->
<div class="learning-modal-overlay" id="learningDetailsModal" role="dialog" aria-modal="true" aria-labelledby="learningModalTitle" aria-hidden="true">
    <div class="learning-modal-backdrop" onclick="window.closeLearningModal()"></div>
    
    <div class="learning-modal-container">
        <!-- Close Button -->
        <button type="button" class="learning-modal-close" onclick="window.closeLearningModal()" aria-label="Tutup Dialog Modal" title="Tutup Modal (Esc)">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <!-- Modal Header / Hero Banner -->
        <div class="learning-modal-header">
            <div class="learning-modal-badge">
                <i class="fa-solid fa-graduation-cap"></i>
                <span data-lang-id="ACAD-CSIRT LEARNING PLATFORM" data-lang-en="ACAD-CSIRT LEARNING PLATFORM">ACAD-CSIRT LEARNING PLATFORM</span>
            </div>
            <h2 class="learning-modal-title" id="learningModalTitle" data-lang-id="Akselerasi Kesiapsiagaan Pertahanan Siber Perguruan Tinggi Bersama Learn ACAD-CSIRT" data-lang-en="Accelerate Higher Education Cyber Defense Readiness with Learn ACAD-CSIRT">
                Akselerasi Kesiapsiagaan Pertahanan Siber Perguruan Tinggi Bersama Learn ACAD-CSIRT
            </h2>
            <p class="learning-modal-tagline" data-lang-id="Pusat Pembelajaran, Simulasi Cyber Range, dan Sertifikasi Keamanan Siber Terapan Indonesia" data-lang-en="Indonesian Academic Cybersecurity Learning Hub, Cyber Range Simulations &amp; Applied Certifications">
                Pusat Pembelajaran, Simulasi Cyber Range, dan Sertifikasi Keamanan Siber Terapan Indonesia
            </p>
        </div>

        <!-- Modal Body Content -->
        <div class="learning-modal-body">
            <!-- Engaging Executive Summary -->
            <div class="learning-modal-intro">
                <p data-lang-id="&lt;strong&gt;Learn ACAD-CSIRT&lt;/strong&gt; (https://learn.acad-csirt.org/) adalah ekosistem pembelajaran dan pelatihan keamanan siber mutakhir yang didedikasikan untuk civitas akademika perguruan tinggi seluruh Indonesia. Platform ini menjembatani teori kurikulum dengan praktik operasional pertahanan siber nyata guna mencetak talenta tangguh, siap kerja, dan berdaya saing tinggi dalam menghadapi lanskap ancaman modern." data-lang-en="&lt;strong&gt;Learn ACAD-CSIRT&lt;/strong&gt; (https://learn.acad-csirt.org/) is an advanced cybersecurity education and training ecosystem dedicated to academic communities across Indonesia. It bridges theoretical curriculum with practical frontline cyber defense operations to develop resilient, job-ready talents prepared for modern cyber threat landscapes.">
                    <strong>Learn ACAD-CSIRT</strong> (https://learn.acad-csirt.org/) adalah ekosistem pembelajaran dan pelatihan keamanan siber mutakhir yang didedikasikan untuk civitas akademika perguruan tinggi seluruh Indonesia. Platform ini menjembatani teori kurikulum dengan praktik operasional pertahanan siber nyata guna mencetak talenta tangguh, siap kerja, dan berdaya saing tinggi dalam menghadapi lanskap ancaman modern.
                </p>
            </div>

            <!-- 4 Key Highlights Grid -->
            <div class="learning-pillars-grid">
                <!-- Pillar 1 -->
                <div class="learning-pillar-box">
                    <div class="pillar-box-icon" style="--pillar-color: #38BDF8;">
                        <i class="fa-solid fa-book-open-reader"></i>
                    </div>
                    <div class="pillar-box-content">
                        <h4 data-lang-id="Kurikulum Modular Berjenjang" data-lang-en="Graded Modular Curriculum">Kurikulum Modular Berjenjang</h4>
                        <p data-lang-id="Materi terstruktur dari fondasi Cyber Hygiene, Network Defense, Threat Intelligence (CTI), hingga Digital Forensics &amp; Reverse Engineering." data-lang-en="Structured modules spanning Cyber Hygiene fundamentals, Network Defense, Threat Intelligence (CTI), to Digital Forensics &amp; Reverse Engineering.">
                            Materi terstruktur dari fondasi Cyber Hygiene, Network Defense, Threat Intelligence (CTI), hingga Digital Forensics &amp; Reverse Engineering.
                        </p>
                    </div>
                </div>

                <!-- Pillar 2 -->
                <div class="learning-pillar-box">
                    <div class="pillar-box-icon" style="--pillar-color: #E06341;">
                        <i class="fa-solid fa-terminal"></i>
                    </div>
                    <div class="pillar-box-content">
                        <h4 data-lang-id="Hands-on Virtual Cyber Range" data-lang-en="Hands-on Virtual Cyber Range">Hands-on Virtual Cyber Range</h4>
                        <p data-lang-id="Lab praktikum interaktif langsung di peramban (browser-based labs) untuk menguji skenario mitigasi serangan nyata tanpa instalasi rumit." data-lang-en="Interactive browser-based virtual labs to test live attack mitigation and threat hunting scenarios without complex software installation.">
                            Lab praktikum interaktif langsung di peramban (browser-based labs) untuk menguji skenario mitigasi serangan nyata tanpa instalasi rumit.
                        </p>
                    </div>
                </div>

                <!-- Pillar 3 -->
                <div class="learning-pillar-box">
                    <div class="pillar-box-icon" style="--pillar-color: #F59E0B;">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div class="pillar-box-content">
                        <h4 data-lang-id="Simulasi Cyber Drill Kampus" data-lang-en="Campus Cyber Drill Simulations">Simulasi Cyber Drill Kampus</h4>
                        <p data-lang-id="Gladi tanggap darurat insiden siber kolaboratif antar kampus berstandar regulasi BSSN serta kepatuhan UU PDP No. 27/2022 & UU ITE." data-lang-en="Collaborative multi-campus crisis response drills aligned with BSSN regulatory frameworks, PDP Law No. 27/2022, and ITE Law (2008-2024).">
                            Gladi tanggap darurat insiden siber kolaboratif antar kampus berstandar regulasi BSSN serta kepatuhan UU PDP No. 27/2022 & UU ITE.
                        </p>
                    </div>
                </div>

                <!-- Pillar 4 -->
                <div class="learning-pillar-box">
                    <div class="pillar-box-icon" style="--pillar-color: #10B981;">
                        <i class="fa-solid fa-certificate"></i>
                    </div>
                    <div class="pillar-box-content">
                        <h4 data-lang-id="Kredensial &amp; Sertifikasi Digital" data-lang-en="Verified Digital Credentials">Kredensial &amp; Sertifikasi Digital</h4>
                        <p data-lang-id="Dapatkan lencana dan sertifikat kompetensi resmi terverifikasi untuk portofolio akademik, mahasiswa, dan tenaga ahli pengelola CSIRT." data-lang-en="Earn official verified badges and competency certificates to enhance academic portfolios and professional CSIRT operations.">
                            Dapatkan lencana dan sertifikat kompetensi resmi terverifikasi untuk portofolio akademik, mahasiswa, dan tenaga ahli pengelola CSIRT.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Target Audience Badges -->
            <div class="learning-audience-wrap">
                <span class="audience-label" data-lang-id="Ditujukan Untuk:" data-lang-en="Designed For:">Ditujukan Untuk:</span>
                <div class="audience-chips">
                    <span class="audience-chip"><i class="fa-solid fa-user-graduate"></i> <span data-lang-id="Mahasiswa IT &amp; Siber" data-lang-en="Students">Mahasiswa IT &amp; Siber</span></span>
                    <span class="audience-chip"><i class="fa-solid fa-chalkboard-user"></i> <span data-lang-id="Dosen &amp; Peneliti" data-lang-en="Faculty &amp; Researchers">Dosen &amp; Peneliti</span></span>
                    <span class="audience-chip"><i class="fa-solid fa-server"></i> <span data-lang-id="Staf NOC / SOC Kampus" data-lang-en="Campus SOC/NOC Staff">Staf NOC / SOC Kampus</span></span>
                    <span class="audience-chip"><i class="fa-solid fa-shield-virus"></i> <span data-lang-id="Tim CSIRT Perguruan Tinggi" data-lang-en="University CSIRT Teams">Tim CSIRT Perguruan Tinggi</span></span>
                </div>
            </div>

            <!-- Action CTA Box (With Exact User Requested Text: Start Your Journey Today) -->
            <div class="learning-modal-cta-box">
                <div class="cta-box-text">
                    <h3 data-lang-id="Siap Memulai Perjalanan Kesiapsiagaan Siber Anda?" data-lang-en="Ready to Start Your Cybersecurity Journey?">Siap Memulai Perjalanan Kesiapsiagaan Siber Anda?</h3>
                    <p data-lang-id="Akses kurikulum pembelajaran interaktif dan bergabung bersama ribuan talenta siber perguruan tinggi se-Indonesia." data-lang-en="Access interactive learning modules and join thousands of academic cybersecurity talents across Indonesia.">
                        Akses kurikulum pembelajaran interaktif dan bergabung bersama ribuan talenta siber perguruan tinggi se-Indonesia.
                    </p>
                </div>
                <div class="cta-box-action">
                    <a href="https://learn.acad-csirt.org/" target="_blank" rel="noopener noreferrer" class="learning-start-journey-btn" id="btnStartJourneyToday">
                        <span data-lang-id="Start Your Journey Today" data-lang-en="Start Your Journey Today">Start Your Journey Today</span>
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>
                </div>
            </div>
            
            <div class="learning-modal-footnote">
                <i class="fa-solid fa-link"></i> <span data-lang-id="Portal Resmi: " data-lang-en="Official Portal: ">Portal Resmi: </span>
                <a href="https://learn.acad-csirt.org/" target="_blank" rel="noopener noreferrer">https://learn.acad-csirt.org/</a>
            </div>
        </div>
    </div>
</div>

<style>
/* =============================================================================
   Learn ACAD-CSIRT Modal Styling (Responsive, Glassmorphic & Accessible)
   ============================================================================= */
.learning-modal-overlay {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    z-index: 999999999 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 20px !important;
    opacity: 0 !important;
    visibility: hidden !important;
    pointer-events: none !important;
    transition: opacity 0.3s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.3s !important;
    box-sizing: border-box !important;
}

.learning-modal-overlay.open {
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto !important;
}

.learning-modal-backdrop {
    position: absolute !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    background: rgba(5, 10, 20, 0.82) !important;
    backdrop-filter: blur(14px) !important;
    -webkit-backdrop-filter: blur(14px) !important;
    cursor: pointer !important;
}

html[data-theme="light"] .learning-modal-backdrop {
    background: rgba(15, 23, 42, 0.55) !important;
}

.learning-modal-container {
    position: relative !important;
    z-index: 2 !important;
    width: 100% !important;
    max-width: 820px !important;
    max-height: 90vh !important;
    overflow-y: auto !important;
    background: #0B1120 !important;
    border: 1px solid rgba(255, 255, 255, 0.12) !important;
    border-radius: 24px !important;
    box-shadow: 0 30px 80px rgba(0, 0, 0, 0.8), 0 0 50px rgba(224, 99, 65, 0.15) !important;
    transform: scale(0.94) translateY(12px) !important;
    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1) !important;
    box-sizing: border-box !important;
}

.learning-modal-overlay.open .learning-modal-container {
    transform: scale(1) translateY(0) !important;
}

html[data-theme="light"] .learning-modal-container {
    background: #FFFFFF !important;
    border-color: rgba(15, 23, 42, 0.1) !important;
    box-shadow: 0 25px 70px rgba(15, 23, 42, 0.2), 0 0 30px rgba(224, 99, 65, 0.1) !important;
}

/* Close Button */
.learning-modal-close {
    position: absolute !important;
    top: 20px !important;
    right: 20px !important;
    width: 38px !important;
    height: 38px !important;
    border-radius: 50% !important;
    background: rgba(255, 255, 255, 0.06) !important;
    border: 1px solid rgba(255, 255, 255, 0.12) !important;
    color: #94A3B8 !important;
    font-size: 1.1rem !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
    z-index: 10 !important;
}

.learning-modal-close:hover {
    background: #E06341 !important;
    border-color: #E06341 !important;
    color: #FFFFFF !important;
    transform: rotate(90deg) !important;
}

html[data-theme="light"] .learning-modal-close {
    background: #F1F5F9 !important;
    border-color: rgba(15, 23, 42, 0.1) !important;
    color: #475569 !important;
}

html[data-theme="light"] .learning-modal-close:hover {
    background: #E06341 !important;
    color: #FFFFFF !important;
}

/* Header */
.learning-modal-header {
    padding: 36px 36px 20px 36px !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
    background: linear-gradient(180deg, rgba(224, 99, 65, 0.08) 0%, transparent 100%) !important;
}

html[data-theme="light"] .learning-modal-header {
    border-bottom-color: rgba(15, 23, 42, 0.08) !important;
    background: linear-gradient(180deg, rgba(224, 99, 65, 0.05) 0%, transparent 100%) !important;
}

.learning-modal-badge {
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    padding: 6px 14px !important;
    border-radius: 20px !important;
    background: rgba(224, 99, 65, 0.15) !important;
    border: 1px solid rgba(224, 99, 65, 0.35) !important;
    color: var(--csirt-terracotta-bright, #E06341) !important;
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.76rem !important;
    font-weight: 700 !important;
    letter-spacing: 0.06em !important;
    text-transform: uppercase !important;
    margin-bottom: 14px !important;
}

.learning-modal-title {
    font-family: 'Outfit', sans-serif !important;
    font-size: 1.65rem !important;
    font-weight: 800 !important;
    line-height: 1.3 !important;
    color: #FFFFFF !important;
    margin: 0 0 10px 0 !important;
    letter-spacing: -0.01em !important;
}

html[data-theme="light"] .learning-modal-title {
    color: #0F172A !important;
}

.learning-modal-tagline {
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    font-size: 0.95rem !important;
    line-height: 1.5 !important;
    color: var(--csirt-terracotta-bright, #E06341) !important;
    font-weight: 600 !important;
    margin: 0 !important;
}

/* Body */
.learning-modal-body {
    padding: 28px 36px 36px 36px !important;
}

.learning-modal-intro {
    background: rgba(255, 255, 255, 0.03) !important;
    border: 1px solid rgba(255, 255, 255, 0.06) !important;
    border-radius: 14px !important;
    padding: 18px 22px !important;
    margin-bottom: 26px !important;
}

html[data-theme="light"] .learning-modal-intro {
    background: #F8FAFC !important;
    border-color: rgba(15, 23, 42, 0.06) !important;
}

.learning-modal-intro p {
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    font-size: 0.92rem !important;
    line-height: 1.65 !important;
    color: #CBD5E1 !important;
    margin: 0 !important;
}

html[data-theme="light"] .learning-modal-intro p {
    color: #334155 !important;
}

/* 4 Pillars Grid */
.learning-pillars-grid {
    display: grid !important;
    grid-template-columns: repeat(2, 1fr) !important;
    gap: 16px !important;
    margin-bottom: 26px !important;
}

.learning-pillar-box {
    display: flex !important;
    align-items: flex-start !important;
    gap: 14px !important;
    padding: 18px !important;
    background: rgba(255, 255, 255, 0.02) !important;
    border: 1px solid rgba(255, 255, 255, 0.06) !important;
    border-radius: 14px !important;
    transition: all 0.25s ease !important;
}

.learning-pillar-box:hover {
    background: rgba(255, 255, 255, 0.05) !important;
    border-color: rgba(224, 99, 65, 0.35) !important;
    transform: translateY(-2px) !important;
}

html[data-theme="light"] .learning-pillar-box {
    background: #F8FAFC !important;
    border-color: rgba(15, 23, 42, 0.06) !important;
}

html[data-theme="light"] .learning-pillar-box:hover {
    background: #F1F5F9 !important;
    border-color: rgba(224, 99, 65, 0.3) !important;
}

.pillar-box-icon {
    width: 42px !important;
    height: 42px !important;
    border-radius: 10px !important;
    background: rgba(255, 255, 255, 0.05) !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    color: var(--pillar-color, #E06341) !important;
    font-size: 1.15rem !important;
    flex-shrink: 0 !important;
}

.pillar-box-content h4 {
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.98rem !important;
    font-weight: 700 !important;
    color: #F8FAFC !important;
    margin: 0 0 6px 0 !important;
}

html[data-theme="light"] .pillar-box-content h4 {
    color: #0F172A !important;
}

.pillar-box-content p {
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    font-size: 0.82rem !important;
    line-height: 1.5 !important;
    color: #94A3B8 !important;
    margin: 0 !important;
}

html[data-theme="light"] .pillar-box-content p {
    color: #64748B !important;
}

/* Audience Wrap */
.learning-audience-wrap {
    display: flex !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    gap: 10px !important;
    margin-bottom: 28px !important;
    padding-bottom: 24px !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
}

html[data-theme="light"] .learning-audience-wrap {
    border-bottom-color: rgba(15, 23, 42, 0.08) !important;
}

.audience-label {
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.82rem !important;
    font-weight: 700 !important;
    color: #94A3B8 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.04em !important;
}

.audience-chips {
    display: flex !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    gap: 8px !important;
}

.audience-chip {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    padding: 5px 12px !important;
    border-radius: 8px !important;
    background: rgba(255, 255, 255, 0.04) !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    color: #CBD5E1 !important;
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    font-size: 0.78rem !important;
    font-weight: 600 !important;
}

html[data-theme="light"] .audience-chip {
    background: #F1F5F9 !important;
    border-color: rgba(15, 23, 42, 0.08) !important;
    color: #334155 !important;
}

.audience-chip i {
    color: var(--csirt-terracotta-bright, #E06341) !important;
    font-size: 0.8rem !important;
}

/* Call to Action Box */
.learning-modal-cta-box {
    background: linear-gradient(135deg, rgba(224, 99, 65, 0.16) 0%, rgba(224, 99, 65, 0.06) 100%) !important;
    border: 1px solid rgba(224, 99, 65, 0.35) !important;
    border-radius: 18px !important;
    padding: 24px 28px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 20px !important;
    box-shadow: 0 12px 30px rgba(224, 99, 65, 0.12) !important;
}

html[data-theme="light"] .learning-modal-cta-box {
    background: linear-gradient(135deg, rgba(224, 99, 65, 0.12) 0%, rgba(224, 99, 65, 0.04) 100%) !important;
    border-color: rgba(224, 99, 65, 0.3) !important;
}

.cta-box-text h3 {
    font-family: 'Outfit', sans-serif !important;
    font-size: 1.18rem !important;
    font-weight: 800 !important;
    color: #FFFFFF !important;
    margin: 0 0 6px 0 !important;
}

html[data-theme="light"] .cta-box-text h3 {
    color: #0F172A !important;
}

.cta-box-text p {
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    font-size: 0.84rem !important;
    line-height: 1.45 !important;
    color: #CBD5E1 !important;
    margin: 0 !important;
}

html[data-theme="light"] .cta-box-text p {
    color: #475569 !important;
}

.learning-start-journey-btn {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 10px !important;
    padding: 13px 26px !important;
    border-radius: 12px !important;
    font-family: 'Outfit', sans-serif !important;
    font-size: 0.95rem !important;
    font-weight: 800 !important;
    letter-spacing: 0.02em !important;
    text-decoration: none !important;
    background: #E06341 !important;
    color: #FFFFFF !important;
    border: 1px solid #E06341 !important;
    box-shadow: 0 6px 20px rgba(224, 99, 65, 0.45) !important;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
    white-space: nowrap !important;
    cursor: pointer !important;
}

.learning-start-journey-btn:hover {
    background: #EA580C !important;
    border-color: #EA580C !important;
    color: #FFFFFF !important;
    transform: translateY(-2px) scale(1.02) !important;
    box-shadow: 0 8px 25px rgba(224, 99, 65, 0.6) !important;
}

.learning-modal-footnote {
    margin-top: 18px !important;
    text-align: center !important;
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    font-size: 0.8rem !important;
    color: #64748B !important;
}

.learning-modal-footnote a {
    color: var(--csirt-terracotta-bright, #E06341) !important;
    text-decoration: underline !important;
    font-weight: 600 !important;
}

@media (max-width: 768px) {
    .learning-modal-header {
        padding: 26px 20px 18px 20px !important;
    }
    .learning-modal-title {
        font-size: 1.35rem !important;
    }
    .learning-modal-body {
        padding: 20px 20px 28px 20px !important;
    }
    .learning-pillars-grid {
        grid-template-columns: 1fr !important;
        gap: 12px !important;
    }
    .learning-modal-cta-box {
        flex-direction: column !important;
        align-items: stretch !important;
        text-align: center !important;
        padding: 20px 16px !important;
    }
    .learning-start-journey-btn {
        width: 100% !important;
    }
}
</style>

<script id="learningModalScript">
(function() {
    window.openLearningModal = function(e) {
        if (e && e.preventDefault) e.preventDefault();
        var modal = document.getElementById('learningDetailsModal');
        if (modal) {
            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            
            // Focus on start journey button or close button
            var ctaBtn = document.getElementById('btnStartJourneyToday');
            if (ctaBtn) {
                setTimeout(function() { ctaBtn.focus(); }, 100);
            }
        }
    };

    window.closeLearningModal = function() {
        var modal = document.getElementById('learningDetailsModal');
        if (modal) {
            modal.classList.remove('open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }
    };

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            var modal = document.getElementById('learningDetailsModal');
            if (modal && modal.classList.contains('open')) {
                window.closeLearningModal();
            }
        }
    });
})();
</script>
