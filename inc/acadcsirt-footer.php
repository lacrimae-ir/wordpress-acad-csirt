<?php
/**
 * ACAD-CSIRT Official Modern Institutional Footer
 * 2-Column ADIGSI-Style Layout with Verified Contact Info & Logo
 *
 * @package Inotek
 */
$theme_assets_uri = get_stylesheet_directory_uri();
?>
<style id="acadcsirt-footer-core-css">
/* ACAD-CSIRT Official Institutional 2-Column ADIGSI Footer Core Styles */
.acad-adigsi-footer {
  background-color: #04060A;
  color: #CBD5E1;
  padding: 70px 0 35px;
  border-top: 1px solid rgba(255, 255, 255, 0.08);
  font-family: var(--font-body, 'Plus Jakarta Sans', sans-serif);
  position: relative;
  width: 100%;
  box-sizing: border-box;
}

html[data-theme="light"] .acad-adigsi-footer {
  background-color: #FFFFFF !important;
  color: #334155 !important;
  border-top: 1px solid #E2E8F0 !important;
}

.acad-adigsi-footer .container,
.acad-adigsi-footer .acad-footer-container {
  max-width: 1240px;
  margin: 0 auto;
  padding: 0 24px;
  box-sizing: border-box;
}

.acad-adigsi-footer-row {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 50px;
  margin-bottom: 50px;
}

.acad-footer-brand-col {
  flex: 1 1 52%;
  max-width: 580px;
}

.acad-footer-logo-wrap {
  margin-bottom: 22px;
  display: flex;
  align-items: center;
}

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

.acad-footer-brand-logo:hover {
  transform: scale(1.02);
}

.acad-footer-brand-desc {
  font-family: var(--font-body, 'Plus Jakarta Sans', sans-serif);
  font-size: 0.94rem;
  line-height: 1.75;
  color: #94A3B8;
  margin: 0;
}

html[data-theme="light"] .acad-footer-brand-desc {
  color: #475569 !important;
}

.acad-footer-divider {
  width: 1px;
  background-color: rgba(255, 255, 255, 0.1);
  align-self: stretch;
  flex-shrink: 0;
}

html[data-theme="light"] .acad-footer-divider {
  background-color: #E2E8F0 !important;
}

.acad-footer-contact-col {
  flex: 1 1 48%;
  max-width: 520px;
}

.acad-footer-contact-title {
  font-family: var(--font-heading, 'Outfit', sans-serif);
  font-size: 1.35rem;
  font-weight: 700;
  color: #FFFFFF;
  margin: 0 0 24px 0;
  letter-spacing: -0.015em;
}

html[data-theme="light"] .acad-footer-contact-title {
  color: #0F172A !important;
}

.acad-footer-contact-list {
  display: flex;
  flex-direction: column;
  gap: 22px;
}

.acad-contact-item {
  display: flex;
  align-items: flex-start;
  gap: 16px;
}

.acad-contact-icon-box {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  border: 1px solid rgba(255, 255, 255, 0.15);
  background: rgba(255, 255, 255, 0.04);
  color: #CBD5E1;
  font-size: 1.05rem;
  transition: all 0.25s ease;
  margin-top: 2px;
}

html[data-theme="light"] .acad-contact-icon-box {
  border-color: #E2E8F0 !important;
  background: #FFFFFF !important;
  color: #0F172A !important;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04) !important;
}

.acad-contact-item:hover .acad-contact-icon-box {
  border-color: #E06341;
  background: rgba(224, 99, 65, 0.12);
  color: #E06341;
  transform: translateY(-2px);
}

.acad-contact-info {
  display: flex;
  flex-direction: column;
  gap: 3px;
}

.acad-contact-label {
  font-family: var(--font-heading, 'Outfit', sans-serif);
  font-size: 0.84rem;
  font-weight: 700;
  color: #FFFFFF;
  letter-spacing: -0.01em;
}

html[data-theme="light"] .acad-contact-label {
  color: #0F172A !important;
}

.acad-contact-val {
  font-family: var(--font-body, 'Plus Jakarta Sans', sans-serif);
  font-size: 0.92rem;
  line-height: 1.6;
  color: #94A3B8;
  text-decoration: none;
  transition: color 0.2s ease;
}

.acad-contact-val:hover {
  color: #E06341 !important;
  text-decoration: none;
}

html[data-theme="light"] .acad-contact-val {
  color: #475569 !important;
}

html[data-theme="light"] .acad-contact-val:hover {
  color: #B85035 !important;
}

.acad-footer-bottom {
  border-top: 1px solid rgba(255, 255, 255, 0.08);
  padding-top: 28px;
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  gap: 10px;
}

html[data-theme="light"] .acad-footer-bottom {
  border-top-color: #E2E8F0 !important;
}

.acad-footer-copyright {
  font-size: 0.88rem;
  color: #64748B;
  margin: 0;
}

html[data-theme="light"] .acad-footer-copyright {
  color: #64748B !important;
}

.acad-footer-compliance {
  font-size: 0.76rem;
  color: #475569;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  font-family: var(--font-mono, monospace);
  margin: 0;
}

html[data-theme="light"] .acad-footer-compliance {
  color: #94A3B8 !important;
}

@media (max-width: 991px) {
  .acad-adigsi-footer-row {
    flex-direction: column;
    gap: 36px;
  }
  .acad-footer-brand-col,
  .acad-footer-contact-col {
    max-width: 100%;
    flex: 1 1 100%;
  }
  .acad-footer-divider {
    width: 100%;
    height: 1px;
    align-self: auto;
  }
}
</style>
<footer class="acad-cyber-footer acad-adigsi-footer">
    <div class="container acad-footer-container">
        <div class="acad-adigsi-footer-row">
            <!-- Left Column: Identity & Mission -->
            <div class="acad-footer-brand-col">
                <div class="acad-footer-logo-wrap">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="acad-footer-logo-link" title="Beranda Resmi ACAD-CSIRT Indonesia">
                        <img src="<?php echo esc_url( $theme_assets_uri ); ?>/assets/images/acadcsirt-navbar-logo.jpg?v=20260921" alt="ACAD-CSIRT Logo" class="acad-footer-brand-logo" style="height: 30px !important; max-height: 30px !important; width: auto !important; max-width: 130px !important; object-fit: contain !important;">
                    </a>
                </div>
                <p class="acad-footer-brand-desc">
                    ACAD-CSIRT (Academic Computer Security Incident Response Team) didirikan dengan visi menjadi pilar utama dalam membangun ekosistem keamanan siber perguruan tinggi yang tangguh dan berkelanjutan di Indonesia. ACAD-CSIRT mendorong kolaborasi aktif antara akademisi, pengelola IT kampus, Badan Siber dan Sandi Negara (BSSN), serta mitra industri dan organisasi internasional untuk menghadapi ancaman siber yang terus berkembang.
                </p>
            </div>

            <!-- Vertical Divider Line -->
            <div class="acad-footer-divider" aria-hidden="true"></div>

            <!-- Right Column: Contact Us -->
            <div class="acad-footer-contact-col">
                <h3 class="acad-footer-contact-title">Contact Us</h3>
                <div class="acad-footer-contact-list">
                    <!-- Email Item -->
                    <div class="acad-contact-item">
                        <div class="acad-contact-icon-box">
                            <i class="fa-regular fa-envelope"></i>
                        </div>
                        <div class="acad-contact-info">
                            <span class="acad-contact-label">Email</span>
                            <a href="mailto:info@acad-csirt.org" class="acad-contact-val">info@acad-csirt.org</a>
                        </div>
                    </div>


                    <!-- Location / Address Item -->
                    <div class="acad-contact-item">
                        <div class="acad-contact-icon-box">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div class="acad-contact-info">
                            <span class="acad-contact-label">Location</span>
                            <span class="acad-contact-val">The Prominence Tower, Jalan Jalur Sutera Barat No. 15, Alam Sutera, Panunggangan Timur, Kecamatan Pinang, Kota Tangerang, Banten</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Copyright & Compliance Row -->
        <div class="acad-footer-bottom-row">
            <div class="acad-footer-copy">
                &copy; <?php echo date('Y'); ?> <strong>ACAD-CSIRT Indonesia</strong> • Academic Computer Security Incident Response Team. Hak Cipta Dilindungi.
            </div>
            <div class="acad-footer-compliance">
                RFC 2350 Profile Compliant • BSSN TTIS Guidelines • Kepatuhan UU No. 27/2022 (PDP)
            </div>
        </div>
    </div>
</footer>
