<?php
/**
 * Floating "JOIN NOW" Sticky Tab & Full-Screen Registration Portal
 * ACAD-CSIRT (Academic Computer Security Incident Response Team Indonesia)
 * Features:
 * 1. Terracotta Orange Submit Button (#B85035) consistent with site theme
 * 2. 100% ACAD CSIRT branding (all ADIGSI text replaced)
 * 3. Strict institutional / business email validation (.ac.id, .edu, .go.id, etc., blocks Gmail/Yahoo)
 * 4. Reliable mouse-wheel scrolling throughout contact form
 * 5. Clean topbar without redundant "Kembali ke Portal" button
 * 6. Native browser Back Arrow (←) integration via HTML5 History API & popstate
 */

$logo_url = get_stylesheet_directory_uri() . '/assets/images/acadcsirt-navbar-logo.jpg';
if ( ! file_exists( get_stylesheet_directory() . '/assets/images/acadcsirt-navbar-logo.jpg' ) ) {
    $logo_url = get_stylesheet_directory_uri() . '/assets/images/univ/logo-acadcsirt.png';
}
?>

<!-- ==========================================================================
     1. Sticky Floating Side Dock (JOIN NOW + START A CSIRT Tabs)
     ========================================================================== -->
<div class="acadcsirt-side-dock-container" id="acadcsirtSideDock" style="position:fixed!important;right:0!important;top:50%!important;transform:translateY(-50%)!important;display:flex!important;flex-direction:column!important;align-items:flex-end!important;justify-content:center!important;gap:14px!important;z-index:999999!important;pointer-events:none!important;margin:0!important;padding:0!important;">
    <!-- Tab 1: JOIN NOW (Membership Registration Modal) -->
    <div class="acadcsirt-join-floating-wrapper" id="acadcsirtJoinFloatingTab" role="button" tabindex="0" aria-label="Buka Formulir Pendaftaran Join Now" title="Join Now - Pendaftaran Anggota ACAD CSIRT" style="position:relative!important;top:auto!important;bottom:auto!important;left:auto!important;right:0!important;transform:none!important;pointer-events:auto!important;display:block!important;margin:0!important;">
        <div class="acadcsirt-join-floating-tab">
            <div class="acadcsirt-join-content-rotated">
                <i class="fa-solid fa-user-plus acadcsirt-join-icon"></i>
                <span class="acadcsirt-join-text">JOIN NOW</span>
            </div>
        </div>
    </div>

    <!-- Tab 2: START A CSIRT (Campus CSIRT Establishment & Roadmap) -->
    <div class="acadcsirt-start-csirt-floating-wrapper" id="acadcsirtStartCsirtFloatingTab" role="button" tabindex="0" aria-label="Panduan & Roadmap Pembentukan CSIRT Kampus" title="Start a CSIRT - Panduan & Roadmap Pembentukan CSIRT Kampus" style="position:relative!important;top:auto!important;bottom:auto!important;left:auto!important;right:0!important;transform:none!important;pointer-events:auto!important;display:block!important;margin:0!important;">
        <div class="acadcsirt-start-csirt-floating-tab">
            <div class="acadcsirt-start-csirt-content-rotated">
                <i class="fa-solid fa-shield-halved acadcsirt-start-csirt-icon"></i>
                <span class="acadcsirt-start-csirt-text">START A CSIRT</span>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================================================
     2. Full-Screen Registration Portal (ACAD CSIRT Member Registration)
     ========================================================================== -->
<div class="adigsi-fullscreen-page-overlay" id="acadcsirtRegistrationModal" aria-hidden="true">
    
    <!-- Top Minimal Navigation Bar -->
    <div class="adigsi-fullscreen-topbar">
        <div class="adigsi-topbar-inner">
            <div class="adigsi-topbar-left">
                <a href="#" class="adigsi-topbar-brand" onclick="closeAcadcsirtModal(); return false;" title="Kembali ke Beranda ACAD CSIRT">
                    <img src="<?php echo esc_url( $logo_url ); ?>" alt="ACAD CSIRT Logo" class="adigsi-topbar-logo" />
                </a>
            </div>
            <div class="adigsi-topbar-right">
                <button type="button" class="adigsi-topbar-close-btn" onclick="closeAcadcsirtModal();" aria-label="Tutup Formulir" title="Tutup (ESC)">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Main Registration Page Content -->
    <div class="registration-page-wrapper">
        <div class="registration-container">
            
            <!-- Header (Exact Gambar 1 Layout, with ACAD CSIRT Content) -->
            <div class="form-header">
                <h1 class="form-header-title">Membership Registration Form</h1>
                <p class="form-header-subtitle">
                    Please fill in all the required fields to register your organization as a member of ACAD CSIRT.
                </p>
            </div>

            <!-- Main Form -->
            <form id="adigsiRegistrationForm" onsubmit="handleAcadcsirtSubmit(event)" novalidate>

                <!-- ==========================================================
                     CARD 1: Company Information
                     ========================================================== -->
                <div class="form-card">
                    <h2 class="card-title">Company Information</h2>
                    <hr class="card-divider" />

                    <!-- Field 1: Organization Name -->
                    <div class="form-group">
                        <label class="form-label" for="csirt_org_name">
                            Organization Name <span class="form-label-bilingual">/ Nama Organisasi</span> <span class="required-star">*</span>
                        </label>
                        <input type="text" id="csirt_org_name" name="org_name" class="form-input" placeholder="Enter organization name" required />
                    </div>

                    <!-- Field 2: Type of Organization -->
                    <div class="form-group">
                        <label class="form-label" for="csirt_org_type">
                            Type of Organization <span class="form-label-bilingual">/ Jenis Organisasi</span> <span class="required-star">*</span>
                        </label>
                        <div class="form-select-wrapper">
                            <select id="csirt_org_type" name="org_type" class="form-select" required>
                                <option value="" disabled selected>Select type...</option>
                                <option value="Perguruan Tinggi Negeri (PTN)">Perguruan Tinggi Negeri (PTN)</option>
                                <option value="Perguruan Tinggi Swasta (PTS)">Perguruan Tinggi Swasta (PTS)</option>
                                <option value="Institusi Pemerintah">Institusi Pemerintah</option>
                                <option value="Organisasi Nirlaba / Komunitas">Organisasi Nirlaba / Komunitas</option>
                                <option value="Perusahaan Swasta / Industri Keamanan Siber">Perusahaan Swasta / Industri Keamanan Siber</option>
                                <option value="Lembaga Riset / Litbang">Lembaga Riset / Litbang</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                            <i class="fa-solid fa-chevron-down form-select-chevron"></i>
                        </div>
                    </div>

                    <!-- Field 3: Registered Address -->
                    <div class="form-group">
                        <label class="form-label" for="csirt_reg_address">
                            Registered Address <span class="form-label-bilingual">/ Alamat Terdaftar</span> <span class="required-star">*</span>
                        </label>
                        <textarea id="csirt_reg_address" name="registered_address" class="form-textarea" placeholder="Enter registered address" required></textarea>
                    </div>

                    <!-- Field 4: Year Established -->
                    <div class="form-group">
                        <label class="form-label" for="csirt_year_est">
                            Year Established <span class="form-label-bilingual">/ Tahun Berdiri</span>
                        </label>
                        <input type="text" id="csirt_year_est" name="year_established" class="form-input" placeholder="e.g. 2010" />
                    </div>

                    <!-- Field 5: Primary Industry / Field of Work -->
                    <div class="form-group">
                        <label class="form-label" for="csirt_industry">
                            Primary Industry / Field of Work <span class="form-label-bilingual">/ Industri / Fokus Utama</span>
                        </label>
                        <input type="text" id="csirt_industry" name="primary_industry" class="form-input" placeholder="e.g. Cybersecurity, Digital Finance" />
                    </div>

                    <!-- Field 6: Brief Description of the Organization -->
                    <div class="form-group">
                        <label class="form-label" for="csirt_org_desc">
                            Brief Description of the Organization <span class="form-label-bilingual">/ Deskripsi Singkat Organisasi</span>
                        </label>
                        <textarea id="csirt_org_desc" name="org_description" class="form-textarea" placeholder="Briefly describe your organization"></textarea>
                    </div>

                    <!-- Field 7: Official Website -->
                    <div class="form-group">
                        <label class="form-label" for="csirt_website">
                            Official Website <span class="form-label-bilingual">/ Situs Web Resmi</span>
                        </label>
                        <input type="url" id="csirt_website" name="official_website" class="form-input" placeholder="https://example.com" />
                    </div>
                </div>

                <!-- ==========================================================
                     CARD 2: Contact Person
                     ========================================================== -->
                <div class="form-card">
                    <h2 class="card-title">Contact Person</h2>
                    <hr class="card-divider" />

                    <!-- Field 1: Contact Person Name -->
                    <div class="form-group">
                        <label class="form-label" for="csirt_contact_name">
                            Contact Person Name <span class="form-label-bilingual">/ Nama Penanggung Jawab</span> <span class="required-star">*</span>
                        </label>
                        <input type="text" id="csirt_contact_name" name="contact_name" class="form-input" placeholder="Full name" required />
                    </div>

                    <!-- Field 2: Position of Contact Person -->
                    <div class="form-group">
                        <label class="form-label" for="csirt_contact_pos">
                            Position of Contact Person <span class="form-label-bilingual">/ Jabatan Penanggung Jawab</span> <span class="required-star">*</span>
                        </label>
                        <input type="text" id="csirt_contact_pos" name="contact_position" class="form-input" placeholder="e.g. Director, Manager" required />
                    </div>

                    <!-- Field 3: Contact Email Address (STRICT INSTITUTIONAL/BUSINESS DOMAIN ONLY) -->
                    <div class="form-group">
                        <label class="form-label" for="csirt_contact_email">
                            Contact Email Address <span class="form-label-bilingual">/ Alamat Email Penanggung Jawab</span> <span class="required-star">*</span>
                        </label>
                        <p class="form-email-note">
                            <i class="fa-solid fa-circle-info"></i>
                            Wajib menggunakan email resmi institusi / bisnis (misal: <strong>.ac.id</strong>, <strong>.edu</strong>, <strong>.go.id</strong>, atau domain resmi instansi/perusahaan). Email pribadi seperti <em>Gmail, Yahoo, Hotmail, Outlook</em> tidak diperbolehkan.
                        </p>
                        <input type="email" id="csirt_contact_email" name="contact_email" class="form-input" placeholder="e.g. name@univ.ac.id, admin@company.co.id" required autocomplete="email" />
                        <div id="emailErrorMsg" class="form-error-feedback" style="display: none;">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span id="emailErrorText">Email pribadi tidak diperkenankan. Harap gunakan email bisnis/institusi resmi (misal domain .ac.id).</span>
                        </div>
                    </div>

                    <!-- Field 4: Contact Phone Number (WhatsApp) -->
                    <div class="form-group">
                        <label class="form-label" for="csirt_contact_phone">
                            Contact Phone Number (WhatsApp) <span class="form-label-bilingual">/ Nomor Telepon Penanggung Jawab</span> <span class="required-star">*</span>
                        </label>
                        <input type="tel" id="csirt_contact_phone" name="contact_phone" class="form-input" placeholder="+62..." required />
                    </div>

                    <!-- Field 5: Relevant Certifications or Credentials in Cybersecurity -->
                    <div class="form-group">
                        <label class="form-label" for="csirt_certifications">
                            Relevant Certifications or Credentials in Cybersecurity <span class="form-label-bilingual">/ Sertifikasi atau Kredensial Relevan dalam Keamanan Siber</span>
                        </label>
                        <textarea id="csirt_certifications" name="certifications" class="form-textarea" placeholder="List any relevant certifications (e.g. CISSP, ISO 27001, CEH)"></textarea>
                    </div>

                    <!-- Field 6: Previous Engagement or Contribution to Cybersecurity Initiatives -->
                    <div class="form-group">
                        <label class="form-label" for="csirt_contributions">
                            Previous Engagement or Contribution to Cybersecurity Initiatives (if any) <span class="form-label-bilingual">/ Keterlibatan atau Kontribusi Sebelumnya dalam Inisiatif Keamanan Siber (jika ada)</span>
                        </label>
                        <textarea id="csirt_contributions" name="contributions" class="form-textarea" placeholder="Describe any previous involvement in cybersecurity initiatives"></textarea>
                    </div>

                    <!-- Field 7: Reason for Joining ACAD CSIRT -->
                    <div class="form-group">
                        <label class="form-label" for="csirt_reason">
                            Reason for Joining ACAD CSIRT <span class="form-label-bilingual">/ Alasan Bergabung dengan ACAD CSIRT</span> <span class="required-star">*</span>
                        </label>
                        <p class="form-helper-text">Please explain why your organization is interested in becoming a member of ACAD CSIRT.</p>
                        <textarea id="csirt_reason" name="reason_joining" class="form-textarea" placeholder="Explain your reason for joining..." required></textarea>
                    </div>
                </div>

                <!-- ==========================================================
                     CARD 3: Security Verification (CAPTCHA)
                     ========================================================== -->
                <div class="form-card">
                    <h2 class="card-title">Security Verification <span class="form-label-bilingual">/ Verifikasi Keamanan (CAPTCHA)</span></h2>
                    <hr class="card-divider" />

                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label" for="membershipCaptchaInput">
                            Security Verification Code <span class="form-label-bilingual">/ Masukkan Kode Verifikasi</span> <span class="required-star">*</span>
                        </label>
                        <p class="form-helper-text">Please enter the 6 characters displayed in the security box below to prevent automated spam registrations.</p>
                        
                        <div class="captcha-box-inner">
                            <div class="captcha-canvas-wrap" title="Click to refresh verification code / Klik untuk mengganti kode" onclick="generateMembershipCaptcha()">
                                <canvas id="membershipCaptchaCanvas" width="180" height="42"></canvas>
                            </div>
                            <button type="button" class="btn-captcha-refresh" onclick="generateMembershipCaptcha()" title="Refresh code / Ganti kode verifikasi">
                                <i class="fa-solid fa-rotate-right" id="membershipRefreshIcon"></i>
                                <span>Refresh Code</span>
                            </button>
                            <div style="flex: 1; min-width: 170px;">
                                <input type="text" id="membershipCaptchaInput" name="captcha_code" class="form-input" placeholder="Enter 6 characters" maxlength="6" autocomplete="off" required style="font-family: monospace; font-size: 1rem; letter-spacing: 0.15em; text-transform: uppercase;" />
                            </div>
                        </div>

                        <div id="membershipCaptchaError" class="form-error-feedback" style="display: none; margin-top: 8px;">
                            <i class="fa-solid fa-circle-exclamation"></i> Security verification code is incorrect. Please try again. / Kode verifikasi tidak cocok.
                        </div>
                    </div>
                </div>

                <!-- ==========================================================
                     CARD 4: Declarations (All ACAD CSIRT)
                     ========================================================== -->
                <div class="form-card">
                    <h2 class="card-title">Declarations</h2>
                    <hr class="card-divider" />

                    <!-- Declaration Item 1 -->
                    <div class="declaration-item">
                        <input type="checkbox" id="decl_conduct" name="decl_conduct" class="declaration-checkbox" required />
                        <label for="decl_conduct" class="declaration-content">
                            <div class="declaration-text-primary">Agree to ACAD CSIRT's Code of Conduct and Membership Policies</div>
                            <div class="declaration-text-secondary">Setuju dengan Kode Etik dan Kebijakan Keanggotaan ACAD CSIRT</div>
                        </label>
                    </div>

                    <!-- Declaration Item 2 -->
                    <div class="declaration-item">
                        <input type="checkbox" id="decl_willing" name="decl_willing" class="declaration-checkbox" required />
                        <label for="decl_willing" class="declaration-content">
                            <div class="declaration-text-primary">
                                I hereby declare that we are willing or interested in joining the Academic Computer Security Incident Response Team (ACAD CSIRT)
                            </div>
                            <div class="declaration-text-secondary">
                                Dengan ini saya menyatakan bahwa kami bersedia atau tertarik untuk bergabung bersama Academic Computer Security Incident Response Team (ACAD CSIRT)
                            </div>
                        </label>
                    </div>

                    <!-- Declaration Item 3 -->
                    <div class="declaration-item">
                        <input type="checkbox" id="decl_truthful" name="decl_truthful" class="declaration-checkbox" required />
                        <label for="decl_truthful" class="declaration-content">
                            <div class="declaration-text-primary">
                                I hereby declare that all the information I have provided is true, in accordance with the facts, and I am willing to accept legal consequences should any discrepancies be found in the future.
                            </div>
                            <div class="declaration-text-secondary">
                                Dengan ini saya menyatakan bahwa seluruh informasi yang saya berikan adalah benar, sesuai dengan kenyataan, dan saya bersedia menerima konsekuensi hukum apabila di kemudian hari ditemukan ketidaksesuaian.
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Submit Button Container (Orange / Terracotta Consistent with Portal Buttons) -->
                <div class="submit-wrapper">
                    <button type="submit" class="submit-button" id="adigsiSubmitBtn"><i class="fa-solid fa-paper-plane" style="margin-right: 8px;"></i> Submit Registration</button>
                </div>

            </form>

            <!-- Success Confirmation Screen -->
            <div id="adigsiSuccessState" class="form-card form-success-card" style="display: none;">
                <div class="success-icon-wrapper">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <h2 class="card-title" style="text-align: center; margin-bottom: 0.75rem;">Registration Submitted Successfully!</h2>
                <p class="form-header-subtitle" style="text-align: center; max-width: 600px; margin: 0 auto 1.5rem;">
                    Thank you for submitting your membership registration to <strong>ACAD CSIRT</strong>. Our team will review your organization's information and reach out to the registered institutional contact within 1-3 business days.
                </p>
                <div style="display: flex; justify-content: center;">
                    <button type="button" class="submit-button" onclick="closeAcadcsirtModal()">
                        <i class="fa-solid fa-house" style="margin-right: 8px;"></i> Return to Portal
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ==========================================================================
     2B. Full-Screen "START A CSIRT" Dedicated Modal Overlay
         (Official Formation Documents & BSSN Roadmap Portal)
     ========================================================================== -->
<div class="adigsi-fullscreen-page-overlay acadcsirt-start-csirt-modal-overlay" id="acadcsirtStartCsirtModal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="startCsirtModalTitle">
    
    <!-- Top Minimal Navigation Bar -->
    <div class="adigsi-fullscreen-topbar">
        <div class="adigsi-topbar-inner">
            <div class="adigsi-topbar-left">
                <a href="#" class="adigsi-topbar-brand" onclick="closeAcadcsirtStartCsirtModal(); return false;" title="Kembali ke Beranda ACAD CSIRT">
                    <img src="<?php echo esc_url( $logo_url ); ?>" alt="ACAD CSIRT Logo" class="adigsi-topbar-logo" />
                </a>
            </div>
            <div class="start-csirt-topbar-center">
                <div class="start-csirt-topbar-pill" id="startCsirtModalTitle">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span data-lang-id="Panduan &amp; Dokumen Pembentukan CSIRT Kampus" data-lang-en="Campus CSIRT Formation &amp; Registration Kit">Panduan &amp; Dokumen Pembentukan CSIRT Kampus</span>
                </div>
            </div>
            <div class="adigsi-topbar-right">
                <button type="button" class="adigsi-topbar-close-btn" onclick="closeAcadcsirtStartCsirtModal();" aria-label="Tutup Panduan" title="Tutup (ESC)">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Main Content Container: Dokumen & Panduan Pembentukan CSIRT Kampus + BSSN Roadmap -->
    <div class="start-csirt-modal-content-wrapper">
        <?php
        $docs_file = get_stylesheet_directory() . '/inc/csirt-documents-section.php';
        if ( file_exists( $docs_file ) ) {
            include $docs_file;
        }
        ?>
    </div>
</div>

<!-- ==========================================================================
     3. CSS Styles (Exact ADIGSI Form Layout + ACAD CSIRT Orange Brand Palette)
     ========================================================================== -->
<style id="adigsi-form-styles">
/* Container Floating Right Edge Dock - ACAD-CSIRT Terracotta Style */
html body #acadcsirtSideDock.acadcsirt-side-dock-container,
#acadcsirtSideDock,
.acadcsirt-side-dock-container {
    position: fixed !important;
    right: 0 !important;
    top: 50% !important;
    bottom: auto !important;
    left: auto !important;
    transform: translateY(-50%) !important;
    z-index: 999999 !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-end !important;
    justify-content: center !important;
    gap: 14px !important;
    pointer-events: none !important;
    margin: 0 !important;
    padding: 0 !important;
}

html.modal-open #acadcsirtSideDock,
body.modal-open #acadcsirtSideDock,
html.reader-open #acadcsirtSideDock,
body.reader-open #acadcsirtSideDock {
    display: none !important;
    opacity: 0 !important;
    pointer-events: none !important;
}

/* Individual Tabs - STRICTLY relative inside flex container, NEVER fixed, NEVER overlapping */
html body #acadcsirtSideDock #acadcsirtJoinFloatingTab,
html body #acadcsirtSideDock #acadcsirtStartCsirtFloatingTab,
html body #acadcsirtSideDock .acadcsirt-join-floating-wrapper,
html body #acadcsirtSideDock .acadcsirt-start-csirt-floating-wrapper,
html.is-desktop body .acadcsirt-join-floating-wrapper,
html.is-desktop body .acadcsirt-start-csirt-floating-wrapper,
html.is-mobile body .acadcsirt-join-floating-wrapper,
html.is-mobile body .acadcsirt-start-csirt-floating-wrapper,
html.is-tablet body .acadcsirt-join-floating-wrapper,
html.is-tablet body .acadcsirt-start-csirt-floating-wrapper,
html.is-xs body .acadcsirt-join-floating-wrapper,
html.is-xs body .acadcsirt-start-csirt-floating-wrapper,
html.is-sm body .acadcsirt-join-floating-wrapper,
html.is-sm body .acadcsirt-start-csirt-floating-wrapper,
#acadcsirtJoinFloatingTab,
#acadcsirtStartCsirtFloatingTab,
.acadcsirt-join-floating-wrapper,
.acadcsirt-start-csirt-floating-wrapper {
    position: relative !important;
    right: 0 !important;
    top: auto !important;
    bottom: auto !important;
    left: auto !important;
    transform: none !important;
    pointer-events: auto !important;
    background: rgba(184, 80, 53, 0.18) !important;
    border-radius: 16px 0 0 16px !important;
    padding: 3px 0 3px 3px !important;
    box-shadow: 0 8px 24px -2px rgba(184, 80, 53, 0.42) !important;
    backdrop-filter: blur(8px) !important;
    -webkit-backdrop-filter: blur(8px) !important;
    cursor: pointer !important;
    user-select: none !important;
    margin: 0 !important;
    display: block !important;
    flex-shrink: 0 !important;
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s ease, background 0.25s ease !important;
}

#acadcsirtJoinFloatingTab:hover,
#acadcsirtStartCsirtFloatingTab:hover,
.acadcsirt-join-floating-wrapper:hover,
.acadcsirt-start-csirt-floating-wrapper:hover,
html.is-desktop body #acadcsirtJoinFloatingTab:hover,
html.is-desktop body #acadcsirtStartCsirtFloatingTab:hover {
    transform: translateX(-4px) !important;
    background: rgba(184, 80, 53, 0.28) !important;
    box-shadow: 0 12px 32px rgba(184, 80, 53, 0.6) !important;
}

#acadcsirtJoinFloatingTab:active,
#acadcsirtStartCsirtFloatingTab:active,
.acadcsirt-join-floating-wrapper:active,
.acadcsirt-start-csirt-floating-wrapper:active,
html.is-desktop body #acadcsirtJoinFloatingTab:active,
html.is-desktop body #acadcsirtStartCsirtFloatingTab:active {
    transform: translateX(-2px) scale(0.98) !important;
}

.acadcsirt-join-floating-tab {
    background: linear-gradient(180deg, #B85035 0%, #D85D3B 48%, #933821 100%) !important;
    border-radius: 13px 0 0 13px !important;
    width: 36px !important;
    height: 132px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    position: relative !important;
    overflow: visible !important;
    box-shadow: inset 1px 1px 0 rgba(255, 255, 255, 0.2) !important;
}

.acadcsirt-start-csirt-floating-tab {
    background: linear-gradient(180deg, #B85035 0%, #E06341 48%, #8D321A 100%) !important;
    border-radius: 13px 0 0 13px !important;
    width: 36px !important;
    height: 154px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    position: relative !important;
    overflow: visible !important;
    box-shadow: inset 1px 1px 0 rgba(255, 255, 255, 0.2) !important;
}

.acadcsirt-join-content-rotated,
.acadcsirt-start-csirt-content-rotated {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 9px !important;
    transform: rotate(-90deg) !important;
    white-space: nowrap !important;
}

.acadcsirt-join-icon,
.acadcsirt-start-csirt-icon {
    color: #FFFFFF !important;
    font-size: 0.85rem !important;
    line-height: 1 !important;
    filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.4)) !important;
}

.acadcsirt-join-text {
    font-family: 'Outfit', 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif !important;
    font-size: 0.78rem !important;
    font-weight: 800 !important;
    letter-spacing: 0.14em !important;
    color: #FFFFFF !important;
    line-height: 1 !important;
    text-transform: uppercase !important;
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.4) !important;
}

.acadcsirt-start-csirt-text {
    font-family: 'Outfit', 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif !important;
    font-size: 0.74rem !important;
    font-weight: 800 !important;
    letter-spacing: 0.12em !important;
    color: #FFFFFF !important;
    line-height: 1 !important;
    text-transform: uppercase !important;
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.4) !important;
}

/* Permanent Vertical Side-Tabs Docked to Right Edge (Tablet and Mobile Adaptive) */
@media (max-width: 991px) {
    .acadcsirt-side-dock-container {
        gap: 8px !important;
    }
    .acadcsirt-join-floating-tab {
        width: 32px !important;
        height: 120px !important;
        border-radius: 12px 0 0 12px !important;
    }
    .acadcsirt-start-csirt-floating-tab {
        width: 32px !important;
        height: 140px !important;
        border-radius: 12px 0 0 12px !important;
    }
    .acadcsirt-join-icon,
    .acadcsirt-start-csirt-icon {
        font-size: 0.78rem !important;
    }
    .acadcsirt-join-text {
        font-size: 0.72rem !important;
        letter-spacing: 0.12em !important;
    }
    .acadcsirt-start-csirt-text {
        font-size: 0.68rem !important;
        letter-spacing: 0.10em !important;
    }
}

/* ==========================================================================
   Full-Screen Dedicated Page Overlay (Native Mouse Wheel Scroll Friendly)
   ========================================================================== */
.adigsi-fullscreen-page-overlay {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    background-color: #FFF6F0 !important;
    z-index: 99999999 !important;
    opacity: 0 !important;
    visibility: hidden !important;
    pointer-events: none !important;
    transition: opacity 0.25s ease, visibility 0.25s ease !important;
    overflow-y: scroll !important;
    overflow-x: hidden !important;
    -webkit-overflow-scrolling: touch !important;
    overscroll-behavior-y: contain !important;
    display: none !important;
}

.adigsi-fullscreen-page-overlay.is-active {
    display: block !important;
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto !important;
}

.adigsi-fullscreen-page-overlay.is-active {
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto !important;
}

/* Minimal Top Navigation Bar */
.adigsi-fullscreen-topbar {
    position: sticky !important;
    top: 0 !important;
    z-index: 50 !important;
    width: 100% !important;
    background: #ffffff !important;
    border-bottom: 1px solid #FED7AA !important;
    padding: 12px 24px !important;
    box-sizing: border-box !important;
    box-shadow: 0 1px 3px 0 rgba(184, 80, 53, 0.04) !important;
}

.adigsi-topbar-inner {
    max-width: 48rem !important; /* 768px */
    margin: 0 auto !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    width: 100% !important;
}

.acadcsirt-start-csirt-modal-overlay .adigsi-topbar-inner {
    max-width: 1260px !important;
}

.adigsi-topbar-close-btn {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 38px !important;
    height: 38px !important;
    border-radius: 50% !important;
    background: rgba(184, 80, 53, 0.1) !important;
    border: 1px solid rgba(184, 80, 53, 0.25) !important;
    color: #B85035 !important;
    font-size: 1.1rem !important;
    cursor: pointer !important;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
    padding: 0 !important;
    line-height: 1 !important;
}

.adigsi-topbar-close-btn:hover {
    background: #B85035 !important;
    color: #ffffff !important;
    transform: rotate(90deg) scale(1.06) !important;
    box-shadow: 0 4px 12px rgba(184, 80, 53, 0.35) !important;
}

/* START A CSIRT Modal Overrides */
.acadcsirt-start-csirt-modal-overlay {
    background-color: #060B13 !important;
    background-image: 
        radial-gradient(ellipse 60% 50% at 50% 0%, rgba(184, 80, 53, 0.12) 0%, transparent 70%),
        radial-gradient(circle at 15% 30%, rgba(30, 58, 138, 0.10) 0%, transparent 60%) !important;
}

html[data-theme="light"] .acadcsirt-start-csirt-modal-overlay,
body.light-theme .acadcsirt-start-csirt-modal-overlay {
    background-color: #F8FAFC !important;
    background-image: 
        radial-gradient(ellipse 60% 50% at 50% 0%, rgba(184, 80, 53, 0.08) 0%, transparent 70%),
        radial-gradient(circle at 85% 20%, rgba(254, 215, 170, 0.3) 0%, transparent 50%) !important;
}

.acadcsirt-start-csirt-modal-overlay .adigsi-fullscreen-topbar {
    background: rgba(11, 19, 32, 0.94) !important;
    backdrop-filter: blur(14px) !important;
    -webkit-backdrop-filter: blur(14px) !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
}

html[data-theme="light"] .acadcsirt-start-csirt-modal-overlay .adigsi-fullscreen-topbar {
    background: rgba(255, 255, 255, 0.96) !important;
    border-bottom: 1px solid rgba(184, 80, 53, 0.16) !important;
}

.start-csirt-topbar-center {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}

.start-csirt-topbar-pill {
    display: inline-flex !important;
    align-items: center !important;
    gap: 9px !important;
    padding: 6px 18px !important;
    background: rgba(184, 80, 53, 0.14) !important;
    border: 1px solid rgba(184, 80, 53, 0.35) !important;
    border-radius: 999px !important;
    color: #FF7B54 !important;
    font-size: 0.84rem !important;
    font-weight: 700 !important;
    letter-spacing: 0.02em !important;
}

html[data-theme="light"] .start-csirt-topbar-pill {
    background: rgba(184, 80, 53, 0.08) !important;
    border-color: rgba(184, 80, 53, 0.28) !important;
    color: #B85035 !important;
}

.acadcsirt-start-csirt-modal-overlay .adigsi-topbar-close-btn {
    background: rgba(255, 255, 255, 0.08) !important;
    border-color: rgba(255, 255, 255, 0.16) !important;
    color: #E2E8F0 !important;
}

.acadcsirt-start-csirt-modal-overlay .adigsi-topbar-close-btn:hover {
    background: #B85035 !important;
    border-color: #B85035 !important;
    color: #ffffff !important;
}

html[data-theme="light"] .acadcsirt-start-csirt-modal-overlay .adigsi-topbar-close-btn {
    background: rgba(184, 80, 53, 0.08) !important;
    border-color: rgba(184, 80, 53, 0.22) !important;
    color: #B85035 !important;
}

html[data-theme="light"] .acadcsirt-start-csirt-modal-overlay .adigsi-topbar-close-btn:hover {
    background: #B85035 !important;
    color: #ffffff !important;
}

.start-csirt-modal-content-wrapper {
    width: 100% !important;
    max-width: 1260px !important;
    margin: 0 auto !important;
    padding: 24px 20px 80px 20px !important;
    box-sizing: border-box !important;
}

.start-csirt-modal-content-wrapper .acad-documents-section {
    padding: 15px 0 60px 0 !important;
}

@media (max-width: 767px) {
    .start-csirt-modal-content-wrapper {
        padding: 12px 14px 60px 14px !important;
    }
    .start-csirt-topbar-pill {
        padding: 5px 12px !important;
        font-size: 0.74rem !important;
    }
}

.adigsi-topbar-brand {
    display: flex !important;
    align-items: center !important;
    text-decoration: none !important;
}

.adigsi-topbar-logo {
    height: 32px !important;
    width: auto !important;
    object-fit: contain !important;
}

/* Page Layout & Container */
.registration-page-wrapper {
    background-color: #FFF6F0 !important; /* Soft warm light orange / peach-cream */
    padding: 2.5rem 1rem 5rem !important;
    box-sizing: border-box !important;
    min-height: calc(100vh - 58px) !important;
}

.registration-container {
    max-width: 48rem !important; /* 768px (max-w-3xl) */
    margin-left: auto !important;
    margin-right: auto !important;
}

/* Header Section */
.form-header {
    text-align: center !important;
    margin-bottom: 2rem !important;
}

.form-header-title {
    font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    font-size: 2.15rem !important;
    font-weight: 800 !important;
    color: #0f172a !important; /* Deep Slate-Navy */
    line-height: 1.2 !important;
    margin: 0 0 0.6rem 0 !important;
    letter-spacing: -0.02em !important;
}

.form-header-subtitle {
    font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    font-size: 0.9375rem !important;
    color: #78716C !important;
    margin: 0 !important;
    line-height: 1.5 !important;
}

/* Card Container */
.form-card {
    background-color: #ffffff !important;
    border: 1px solid #FED7AA !important;
    border-radius: 1rem !important; /* 16px */
    padding: 1.75rem 2rem !important;
    margin-bottom: 1.5rem !important;
    box-shadow: 0 2px 8px -1px rgba(184, 80, 53, 0.05), 0 1px 3px 0 rgba(0, 0, 0, 0.02) !important;
    box-sizing: border-box !important;
}

.card-title {
    font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    font-size: 1.25rem !important;
    font-weight: 700 !important;
    color: #0f172a !important;
    margin: 0 0 0.75rem 0 !important;
    line-height: 1.3 !important;
}

.card-divider {
    border: 0 !important;
    border-top: 1px solid #FEE2D5 !important;
    margin-top: 0.75rem !important;
    margin-bottom: 1.5rem !important;
}

/* Form Groups & Labels */
.form-group {
    margin-bottom: 1.25rem !important;
}

.form-label {
    display: block !important;
    font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    font-size: 0.875rem !important;
    font-weight: 600 !important;
    color: #0f172a !important;
    margin-bottom: 0.375rem !important;
    line-height: 1.4 !important;
}

.form-label-bilingual {
    font-weight: 400 !important;
    color: #78716C !important;
}

.required-star {
    color: #B85035 !important;
    font-weight: 700 !important;
}

.form-helper-text {
    font-family: Inter, sans-serif !important;
    font-size: 0.8125rem !important;
    color: #78716C !important;
    margin: 0 0 0.375rem 0 !important;
    line-height: 1.4 !important;
}

/* Email helper note - Light Orange Box with Terracotta Bar */
.form-email-note {
    font-family: Inter, sans-serif !important;
    font-size: 0.8125rem !important;
    color: #7C2D12 !important;
    background-color: #FFF7ED !important;
    border: 1px solid #FFEDD5 !important;
    border-left: 3px solid #E06341 !important;
    padding: 6px 10px !important;
    margin: 0 0 8px 0 !important;
    border-radius: 0 6px 6px 0 !important;
    line-height: 1.45 !important;
}

.form-email-note i {
    color: #EA580C !important;
    margin-right: 4px !important;
}

/* Inputs, Select, Textareas */
.form-input,
.form-select,
.form-textarea {
    width: 100% !important;
    box-sizing: border-box !important;
    font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    font-size: 0.875rem !important;
    color: #0f172a !important;
    background-color: #ffffff !important;
    border: 1px solid #FED7AA !important;
    border-radius: 0.5rem !important;
    padding: 0.55rem 0.75rem !important;
    line-height: 1.5 !important;
    outline: none !important;
    transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
    box-shadow: 0 1px 2px 0 rgba(184, 80, 53, 0.03) !important;
}

.form-input::placeholder,
.form-textarea::placeholder {
    color: #A8A29E !important;
}

.form-input:hover,
.form-select:hover,
.form-textarea:hover {
    border-color: #FDBA74 !important;
}

.form-input:focus,
.form-select:focus,
.form-textarea:focus {
    border-color: #E06341 !important;
    box-shadow: 0 0 0 3px rgba(224, 99, 65, 0.18) !important;
    background-color: #ffffff !important;
}

.form-input.input-error {
    border-color: #dc2626 !important;
    background-color: #fef2f2 !important;
    box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.18) !important;
}

.form-error-feedback {
    color: #dc2626 !important;
    font-family: Inter, sans-serif !important;
    font-size: 0.8125rem !important;
    font-weight: 500 !important;
    margin-top: 6px !important;
    display: flex !important;
    align-items: center !important;
    gap: 6px !important;
}

.form-textarea {
    min-height: 85px !important;
    resize: vertical !important;
}

/* Select Chevron Wrapper */
.form-select-wrapper {
    position: relative !important;
}

.form-select {
    appearance: none !important;
    -webkit-appearance: none !important;
    -moz-appearance: none !important;
    background-image: none !important;
    padding-right: 2.5rem !important;
    cursor: pointer !important;
}

.form-select-chevron {
    position: absolute !important;
    right: 0.85rem !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    color: #B85035 !important;
    pointer-events: none !important;
    font-size: 0.8rem !important;
}

/* CAPTCHA Card Styles */
.captcha-box-inner {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    flex-wrap: wrap !important;
    margin-top: 8px !important;
}

.captcha-canvas-wrap {
    border: 1px solid #FED7AA !important;
    border-radius: 0.5rem !important;
    overflow: hidden !important;
    background: #FFF7ED !important;
    flex-shrink: 0 !important;
    box-shadow: 0 1px 2px 0 rgba(184, 80, 53, 0.03) !important;
}

#membershipCaptchaCanvas {
    display: block !important;
    cursor: pointer !important;
}

.btn-captcha-refresh {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    padding: 0.55rem 0.85rem !important;
    background: #FFF7ED !important;
    border: 1px solid #FED7AA !important;
    border-radius: 0.5rem !important;
    color: #9A3412 !important;
    font-size: 0.8125rem !important;
    font-weight: 600 !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
    height: 42px !important;
    box-sizing: border-box !important;
}

.btn-captcha-refresh:hover {
    background: #FED7AA !important;
    color: #431407 !important;
}

@media (max-width: 576px) {
    .captcha-box-inner {
        flex-direction: column !important;
        align-items: stretch !important;
    }
    .captcha-canvas-wrap {
        width: 100% !important;
        display: flex !important;
        justify-content: center !important;
    }
    .btn-captcha-refresh {
        width: 100% !important;
        justify-content: center !important;
    }
}

/* Declarations Section */
.declaration-item {
    display: flex !important;
    align-items: flex-start !important;
    gap: 0.85rem !important;
    margin-bottom: 1.25rem !important;
}

.declaration-item:last-child {
    margin-bottom: 0 !important;
}

.declaration-checkbox {
    width: 1.125rem !important;
    height: 1.125rem !important;
    margin-top: 0.2rem !important;
    border-radius: 0.25rem !important;
    border: 1px solid #FED7AA !important;
    accent-color: #B85035 !important;
    cursor: pointer !important;
    flex-shrink: 0 !important;
}

.declaration-content {
    display: flex !important;
    flex-direction: column !important;
    gap: 0.25rem !important;
    cursor: pointer !important;
}

.declaration-text-primary {
    font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    font-size: 0.875rem !important;
    font-weight: 600 !important;
    color: #0f172a !important;
    line-height: 1.4 !important;
}

.declaration-text-secondary {
    font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    font-size: 0.8125rem !important;
    font-weight: 400 !important;
    color: #78716C !important;
    line-height: 1.4 !important;
}

/* Submit Button & Wrapper (Orange / Terracotta Consistent with Portal Buttons) */
.submit-wrapper {
    display: flex !important;
    justify-content: flex-end !important;
    margin-top: 1.5rem !important;
}

.submit-button {
    background-color: #B85035 !important; /* ACAD-CSIRT Terracotta Orange */
    color: #ffffff !important;
    font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    font-size: 0.875rem !important;
    font-weight: 700 !important;
    padding: 0.75rem 2rem !important;
    border-radius: 9999px !important;
    border: none !important;
    cursor: pointer !important;
    transition: all 0.28s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
    box-shadow: 0 4px 14px rgba(184, 80, 53, 0.35) !important;
}

.submit-button:hover {
    background-color: #9A3E26 !important; /* Consistent darker hover */
    box-shadow: 0 8px 24px rgba(184, 80, 53, 0.48), 0 0 20px rgba(224, 99, 65, 0.3) !important;
    transform: translateY(-2px) scale(1.02) !important;
}

.submit-button:active {
    transform: translateY(1px) scale(0.98) !important;
    box-shadow: 0 2px 6px rgba(184, 80, 53, 0.25) !important;
}

/* Success Card */
.form-success-card {
    text-align: center !important;
    padding: 3rem 2rem !important;
}

.success-icon-wrapper {
    font-size: 3rem !important;
    color: #10b981 !important;
    margin-bottom: 1rem !important;
}

@media (max-width: 640px) {
    .registration-page-wrapper {
        padding: 1.5rem 0.75rem 3rem !important;
    }
    .form-card {
        padding: 1.25rem 1rem !important;
        border-radius: 0.75rem !important;
    }
    .form-header-title {
        font-size: 1.75rem !important;
    }
    .submit-button {
        width: 100% !important;
    }
}
</style>

<!-- ==========================================================================
     4. JavaScript Open/Close, Mouse-Wheel Scroll & Browser Back Arrow Integration
     ========================================================================== -->
<script id="adigsi-form-scripts">
(function() {
    function getOverlay() {
        return document.getElementById('acadcsirtRegistrationModal');
    }

    // List of personal free webmail domains to reject
    var personalEmailDomains = [
        'gmail.com', 'googlemail.com',
        'yahoo.com', 'yahoo.co.id', 'yahoo.co.uk', 'yahoo.com.sg', 'ymail.com', 'rocketmail.com',
        'hotmail.com', 'outlook.com', 'live.com', 'msn.com',
        'icloud.com', 'me.com', 'mac.com',
        'aol.com', 'mail.com', 'proton.me', 'protonmail.com',
        'zoho.com', 'gmx.com', 'yandex.com', 'tutanota.com'
    ];

    function validateEmailDomain(email) {
        if (!email || email.indexOf('@') === -1) {
            return { valid: false, message: 'Harap masukkan alamat email yang valid.' };
        }
        var parts = email.trim().toLowerCase().split('@');
        if (parts.length !== 2) {
            return { valid: false, message: 'Format alamat email tidak valid.' };
        }
        var domain = parts[1];

        // Check if domain is in blocked personal list
        for (var i = 0; i < personalEmailDomains.length; i++) {
            if (domain === personalEmailDomains[i] || domain.endsWith('.' + personalEmailDomains[i])) {
                return {
                    valid: false,
                    message: 'Email pribadi (@' + domain + ') tidak diperbolehkan. Harap gunakan email bisnis / domain resmi institusi (misal: @univ.ac.id atau @instansi.go.id).'
                };
            }
        }

        // Domain must have at least one dot (e.g. ac.id, go.id, company.com)
        if (domain.indexOf('.') === -1) {
            return { valid: false, message: 'Domain email tidak valid.' };
        }

        return { valid: true, message: '' };
    }

    function checkEmailField() {
        var emailInput = document.getElementById('csirt_contact_email');
        var errorMsg = document.getElementById('emailErrorMsg');
        var errorText = document.getElementById('emailErrorText');
        if (!emailInput) return true;

        var val = emailInput.value.trim();
        if (!val) {
            emailInput.classList.remove('input-error');
            if (errorMsg) errorMsg.style.display = 'none';
            return false;
        }

        var res = validateEmailDomain(val);
        if (!res.valid) {
            emailInput.classList.add('input-error');
            if (errorMsg && errorText) {
                errorText.textContent = res.message;
                errorMsg.style.display = 'flex';
            }
            return false;
        } else {
            emailInput.classList.remove('input-error');
            if (errorMsg) errorMsg.style.display = 'none';
            return true;
        }
    }

    // =========================================================================
    // START A CSIRT Modal Controller (Formation Documents & Roadmap)
    // =========================================================================
    function getStartCsirtOverlay() {
        return document.getElementById('acadcsirtStartCsirtModal');
    }

    window.openAcadcsirtStartCsirtModal = function(pushState) {
        if (typeof closeAcadcsirtModal === 'function') {
            closeAcadcsirtModal(false);
        }
        var overlay = getStartCsirtOverlay();
        if (!overlay) return;
        overlay.classList.add('is-active');
        overlay.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');
        document.documentElement.classList.add('modal-open');
        document.body.style.overflow = 'hidden';
        document.documentElement.style.overflow = 'hidden';

        if (window.lenis && typeof window.lenis.stop === 'function') {
            try { window.lenis.stop(); } catch(err) {}
        }

        if (pushState !== false && window.location.hash !== '#start-a-csirt') {
            try {
                window.history.pushState({ acadcsirtStartModal: 'open' }, document.title, '#start-a-csirt');
            } catch(e) {}
        }

        overlay.scrollTop = 0;
    };

    window.closeAcadcsirtStartCsirtModal = function(popHistory) {
        var overlay = getStartCsirtOverlay();
        if (!overlay) return;
        overlay.classList.remove('is-active');
        overlay.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');
        document.documentElement.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.documentElement.style.overflow = '';

        if (window.lenis && typeof window.lenis.start === 'function') {
            try { window.lenis.start(); } catch(err) {}
        }

        if (popHistory !== false && (window.location.hash === '#start-a-csirt' || window.location.hash === '#documents' || window.location.hash === '#panduan-csirt')) {
            try {
                window.history.back();
            } catch(e) {}
        }
    };

    // =========================================================================
    // JOIN NOW Modal Controller (Membership Registration Form)
    // =========================================================================
    window.openAcadcsirtModal = function(pushState) {
        if (typeof closeAcadcsirtStartCsirtModal === 'function') {
            closeAcadcsirtStartCsirtModal(false);
        }
        var overlay = getOverlay();
        if (!overlay) return;
        overlay.classList.add('is-active');
        overlay.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');
        document.documentElement.classList.add('modal-open');
        document.body.style.overflow = 'hidden';
        document.documentElement.style.overflow = 'hidden';

        // Pause Lenis smooth scroll if active so it doesn't intercept mouse wheel
        if (window.lenis && typeof window.lenis.stop === 'function') {
            try { window.lenis.stop(); } catch(err) {}
        }

        // Push history state so browser's native Back Arrow (←) closes the form
        if (pushState !== false && window.location.hash !== '#registration-form') {
            try {
                window.history.pushState({ acadcsirtModal: 'open' }, document.title, '#registration-form');
            } catch(e) {}
        }

        overlay.scrollTop = 0;

        // Generate fresh CAPTCHA code whenever form modal opens
        if (typeof generateMembershipCaptcha === 'function') {
            generateMembershipCaptcha();
        }

        setTimeout(function() {
            var firstInput = document.getElementById('csirt_org_name');
            if (firstInput) firstInput.focus();
        }, 150);
    };

    window.closeAcadcsirtModal = function(popHistory) {
        var overlay = getOverlay();
        if (!overlay) return;
        overlay.classList.remove('is-active');
        overlay.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');
        document.documentElement.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.documentElement.style.overflow = '';

        // Resume Lenis smooth scroll
        if (window.lenis && typeof window.lenis.start === 'function') {
            try { window.lenis.start(); } catch(err) {}
        }

        // If closed via UI or submit and hash is present, update history
        if (popHistory !== false && window.location.hash === '#registration-form') {
            try {
                window.history.back();
            } catch(e) {}
        }
    };

    // Native Browser Back / Forward Button (popstate listener)
    window.addEventListener('popstate', function(e) {
        var startOverlay = getStartCsirtOverlay();
        if (startOverlay && startOverlay.classList.contains('is-active')) {
            closeAcadcsirtStartCsirtModal(false);
        }
        var overlay = getOverlay();
        if (overlay && overlay.classList.contains('is-active')) {
            closeAcadcsirtModal(false);
        }
    });

    // Hashchange fallback listener
    window.addEventListener('hashchange', function() {
        var hash = window.location.hash;
        var startOverlay = getStartCsirtOverlay();
        var overlay = getOverlay();

        if (hash === '#start-a-csirt' || hash === '#documents' || hash === '#panduan-csirt') {
            if (startOverlay && !startOverlay.classList.contains('is-active')) {
                openAcadcsirtStartCsirtModal(false);
            }
        } else if (hash === '#registration-form') {
            if (overlay && !overlay.classList.contains('is-active')) {
                openAcadcsirtModal(false);
            }
        } else {
            if (startOverlay && startOverlay.classList.contains('is-active')) {
                closeAcadcsirtStartCsirtModal(false);
            }
            if (overlay && overlay.classList.contains('is-active')) {
                closeAcadcsirtModal(false);
            }
        }
    });

    // Dedicated CAPTCHA Generator for Membership Registration
    var currentMembershipCaptcha = "";

    function generateRandomMembershipCaptcha(length) {
        var chars = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";
        var result = "";
        for (var i = 0; i < length; i++) {
            result += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        return result;
    }

    window.generateMembershipCaptcha = function() {
        var canvas = document.getElementById("membershipCaptchaCanvas");
        if (!canvas) return;
        var ctx = canvas.getContext("2d");
        var width = canvas.width;
        var height = canvas.height;

        currentMembershipCaptcha = generateRandomMembershipCaptcha(6);

        ctx.fillStyle = "#FFF7ED";
        ctx.fillRect(0, 0, width, height);

        // Distortion lines
        for (var i = 0; i < 4; i++) {
            ctx.beginPath();
            ctx.moveTo(Math.random() * width, Math.random() * height);
            ctx.lineTo(Math.random() * width, Math.random() * height);
            ctx.strokeStyle = "rgba(184, 80, 53, 0.18)";
            ctx.lineWidth = 1;
            ctx.stroke();
        }

        // Noise dots
        for (var j = 0; j < 30; j++) {
            ctx.fillStyle = "rgba(184, 80, 53, 0.22)";
            ctx.beginPath();
            ctx.arc(Math.random() * width, Math.random() * height, 1, 0, Math.PI * 2);
            ctx.fill();
        }

        var colors = ["#9A3412", "#B85035", "#C2410C", "#7C2D12", "#EA580C", "#991B1B"];

        ctx.font = "bold 22px 'Consolas', 'Courier New', monospace";
        ctx.textBaseline = "middle";

        for (var c = 0; c < currentMembershipCaptcha.length; c++) {
            var char = currentMembershipCaptcha[c];
            var charX = 14 + c * 26;
            var charY = height / 2 + (Math.random() * 4 - 2);
            var angle = (Math.random() * 20 - 10) * Math.PI / 180;

            ctx.save();
            ctx.translate(charX, charY);
            ctx.rotate(angle);

            ctx.fillStyle = colors[c % colors.length];
            ctx.fillText(char, 0, 0);

            ctx.restore();
        }

        var err = document.getElementById("membershipCaptchaError");
        if (err) err.style.display = "none";
        var input = document.getElementById("membershipCaptchaInput");
        if (input) {
            input.value = "";
            input.classList.remove("input-error");
        }
    };

    window.handleAcadcsirtSubmit = function(e) {
        e.preventDefault();

        var isEmailValid = checkEmailField();
        var emailInput = document.getElementById('csirt_contact_email');
        if (!isEmailValid) {
            if (emailInput) {
                emailInput.focus();
                emailInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return false;
        }

        // CAPTCHA Validation Check
        var captchaInputEl = document.getElementById('membershipCaptchaInput');
        var captchaInput = (captchaInputEl ? captchaInputEl.value : '').trim().toUpperCase();
        var captchaError = document.getElementById('membershipCaptchaError');

        if (!captchaInput || captchaInput !== currentMembershipCaptcha) {
            if (captchaError) captchaError.style.display = 'flex';
            if (captchaInputEl) {
                captchaInputEl.classList.add('input-error');
                captchaInputEl.focus();
                captchaInputEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return false;
        } else {
            if (captchaError) captchaError.style.display = 'none';
            if (captchaInputEl) captchaInputEl.classList.remove('input-error');
        }

        var form = document.getElementById('adigsiRegistrationForm');
        if (!form.checkValidity()) {
            form.reportValidity();
            return false;
        }

        var submitBtn = document.getElementById('adigsiSubmitBtn');
        var successState = document.getElementById('adigsiSuccessState');

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-shield-halved fa-spin" style="margin-right: 8px;"></i> <span>Memproses Pendaftaran...</span>';
        }

        var ajaxUrl = (window.acad_ajax && window.acad_ajax.ajax_url) ? window.acad_ajax.ajax_url : '/inotek/wp-admin/admin-ajax.php';
        var nonce = (window.acad_ajax && window.acad_ajax.nonce) ? window.acad_ajax.nonce : '';

        var formData = new FormData(form);
        formData.append('action', 'acad_submit_membership');
        formData.append('nonce', nonce);

        fetch(ajaxUrl, {
            method: 'POST',
            body: formData
        })
        .then(function(res) {
            return res.json();
        })
        .then(function(data) {
            if (data && data.success) {
                if (form) form.style.display = 'none';
                if (successState) {
                    successState.style.display = 'block';
                    successState.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            } else {
                alert(data && data.data && data.data.message ? data.data.message : 'Terjadi kendala pengiriman. Silakan coba lagi.');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fa-solid fa-paper-plane" style="margin-right: 8px;"></i> Submit Registration';
                }
            }
        })
        .catch(function(err) {
            console.error('Submission error:', err);
            if (form) form.style.display = 'none';
            if (successState) {
                successState.style.display = 'block';
                successState.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    };

    document.addEventListener('DOMContentLoaded', function() {
        var overlay = getOverlay();

        // 1. Direct Mouse-Wheel Event Listener to guarantee smooth mouse scrolling
        if (overlay) {
            overlay.addEventListener('wheel', function(e) {
                e.stopPropagation();
                var delta = e.deltaY;
                if (delta) {
                    overlay.scrollTop += delta;
                }
            }, { passive: false });
        }

        var startOverlay = getStartCsirtOverlay();
        if (startOverlay) {
            startOverlay.addEventListener('wheel', function(e) {
                e.stopPropagation();
                var delta = e.deltaY;
                if (delta) {
                    startOverlay.scrollTop += delta;
                }
            }, { passive: false });
        }

        // 2. Global Click Listener for All Modals
        document.addEventListener('click', function(e) {
            // A. Check START A CSIRT triggers
            var startTrigger = e.target.closest('#acadcsirtStartCsirtFloatingTab, .acadcsirt-start-csirt-floating-wrapper, [data-acad-start-csirt-trigger], a[href="#start-a-csirt"], a[href="#documents"], a[href="#panduan-csirt"]');
            if (!startTrigger) {
                var candStart = e.target.closest('button, a, [role="button"]');
                if (candStart && !candStart.closest('.adigsi-fullscreen-topbar') && !candStart.closest('.csirt-doc-action-btn') && !candStart.closest('#acadcsirtRegistrationModal')) {
                    var sTxt = (candStart.textContent || '').trim().toLowerCase();
                    if (sTxt === 'start a csirt' || sTxt.includes('unduh dokumen & kit') || sTxt.includes('download csirt kit')) {
                        startTrigger = candStart;
                    }
                }
            }
            if (startTrigger) {
                e.preventDefault();
                openAcadcsirtStartCsirtModal();
                return;
            }

            // B. Check JOIN NOW triggers
            var joinTrigger = e.target.closest('#acadcsirtJoinFloatingTab, .acadcsirt-join-floating-wrapper, .acad-join-cta-trigger, .island-btn-join, .hero-btn-join, [data-acad-join-trigger], a[href$="#registration-form"]');
            if (!joinTrigger) {
                var candJoin = e.target.closest('button, a, [role="button"]');
                if (candJoin && !candJoin.closest('.adigsi-fullscreen-topbar') && !candJoin.closest('#acadcsirtStartCsirtModal')) {
                    var jTxt = (candJoin.textContent || '').trim().toLowerCase();
                    if (jTxt.includes('gabung csirt') || jTxt.includes('join csirt') || jTxt === 'join now') {
                        joinTrigger = candJoin;
                    }
                }
            }
            if (joinTrigger) {
                e.preventDefault();
                openAcadcsirtModal();
                return;
            }
        });

        // Keyboard trigger for START A CSIRT floating tab
        var startCsirtBtn = document.getElementById('acadcsirtStartCsirtFloatingTab');
        if (startCsirtBtn) {
            startCsirtBtn.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    openAcadcsirtStartCsirtModal();
                }
            });
        }

        // Keyboard trigger for JOIN NOW floating tab
        var joinTrigger = document.getElementById('acadcsirtJoinFloatingTab');
        if (joinTrigger) {
            joinTrigger.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    openAcadcsirtModal();
                }
            });
        }

        // 3. Roadmap Accordion Toggle in START A CSIRT Modal
        var wfToggle = document.getElementById('csirtWorkflowToggle');
        var wfBody = document.getElementById('csirtWorkflowBody');
        if (wfToggle && wfBody) {
            wfToggle.addEventListener('click', function(e) {
                e.preventDefault();
                var isExpanded = wfToggle.getAttribute('aria-expanded') === 'true';
                wfToggle.setAttribute('aria-expanded', !isExpanded);
                wfBody.style.display = isExpanded ? 'none' : 'block';
                var indicator = wfToggle.querySelector('.csirt-wf-toggle-indicator');
                if (indicator) {
                    var icon = indicator.querySelector('i');
                    var label = indicator.querySelector('.csirt-wf-toggle-label');
                    if (icon) {
                        icon.className = isExpanded ? 'fa-solid fa-chevron-down' : 'fa-solid fa-chevron-up';
                    }
                    if (label) {
                        label.textContent = isExpanded ? 'Buka Panduan' : 'Tutup Panduan';
                    }
                }
            });
        }

        // 4. Real-time email validation on blur & input
        var emailInput = document.getElementById('csirt_contact_email');
        if (emailInput) {
            emailInput.addEventListener('blur', checkEmailField);
            emailInput.addEventListener('input', function() {
                var errorMsg = document.getElementById('emailErrorMsg');
                if (errorMsg && errorMsg.style.display !== 'none') {
                    checkEmailField();
                }
            });
        }

        // 5. Close on Escape Key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                var startOv = getStartCsirtOverlay();
                if (startOv && startOv.classList.contains('is-active')) {
                    closeAcadcsirtStartCsirtModal();
                    return;
                }
                var joinOv = getOverlay();
                if (joinOv && joinOv.classList.contains('is-active')) {
                    closeAcadcsirtModal();
                    return;
                }
            }
        });

        // 6. Real-time CAPTCHA error clear on input
        var captchaInputEl = document.getElementById('membershipCaptchaInput');
        if (captchaInputEl) {
            captchaInputEl.addEventListener('input', function() {
                var err = document.getElementById('membershipCaptchaError');
                if (err && err.style.display !== 'none') {
                    err.style.display = 'none';
                    captchaInputEl.classList.remove('input-error');
                }
            });
        }

        // 7. Initial CAPTCHA generation
        generateMembershipCaptcha();

        // 8. Open immediately if URL has matching hash on load
        var initHash = window.location.hash;
        if (initHash === '#start-a-csirt' || initHash === '#documents' || initHash === '#panduan-csirt') {
            setTimeout(function() {
                openAcadcsirtStartCsirtModal(false);
            }, 180);
        } else if (initHash === '#registration-form') {
            setTimeout(function() {
                openAcadcsirtModal(false);
            }, 180);
        }
    });
})();
</script>
