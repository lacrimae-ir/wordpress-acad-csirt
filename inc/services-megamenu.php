<?php
/**
 * ACAD-CSIRT Services Mega Menu Dropdown Component
 * Styled in dark obsidian and terracotta orange, harmonized with the home page palette.
 *
 * @package Inotek
 */
$theme_uri = get_stylesheet_directory_uri();
?>
<div class="island-services-megamenu" id="servicesMegamenu" role="region" aria-label="Services Submenu">
    <div class="megamenu-inner">
        <!-- Top 3 Columns Grid -->
        <div class="megamenu-grid">
            <!-- Column 1: Intro / Branding -->
            <div class="megamenu-intro-col">
                <span class="megamenu-kicker">
                    <span class="megamenu-kicker-text" data-lang-id="LAYANAN KAMI" data-lang-en="OUR SERVICES">OUR SERVICES</span>
                    <span class="kicker-line"></span>
                </span>
                <h3 class="megamenu-heading" data-lang-id="Membangun Masa Depan Digital yang Lebih Aman" data-lang-en="Building a Safer Digital Future">Building a Safer Digital Future</h3>
                <p class="megamenu-desc" data-lang-id="ACAD-CSIRT menyediakan layanan keamanan siber berbasis riset untuk akademisi, institusi pendidikan, dan mitra nasional." data-lang-en="ACAD CSIRT provides research-driven cybersecurity services for academia, government and industry.">ACAD CSIRT provides research-driven cybersecurity services for academia, government and industry.</p>
                <div style="margin-top: 18px;">
                    <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="megamenu-explore-btn" style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; background: rgba(224, 99, 65, 0.15); border: 1px solid rgba(224, 99, 65, 0.35); border-radius: 8px; color: var(--csirt-terracotta-bright, #E06341); font-size: 0.82rem; font-weight: 700; text-decoration: none;" data-action="close-menu" data-lang-id="Detail 4 Pilar Layanan &lt;i class=&quot;fa-solid fa-arrow-right&quot;&gt;&lt;/i&gt;" data-lang-en="Explore 4 Service Pillars &lt;i class=&quot;fa-solid fa-arrow-right&quot;&gt;&lt;/i&gt;">
                        <span>Detail 4 Pilar Layanan</span> <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Column 2: SECURITY SERVICES -->
            <div class="megamenu-service-col">
                <h4 class="megamenu-col-title" data-lang-id="LAYANAN KEAMANAN" data-lang-en="SECURITY SERVICES">SECURITY SERVICES</h4>
                <div class="megamenu-item-list">
                    <a href="<?php echo esc_url( home_url( '/services/#pilar-1' ) ); ?>" class="megamenu-item" data-action="close-menu">
                        <div class="megamenu-item-icon"><i class="fa-solid fa-network-wired"></i></div>
                        <div class="megamenu-item-content">
                            <span class="megamenu-item-title">ASOC</span>
                            <span class="megamenu-item-desc" data-lang-id="Monitoring 24/7, sensor honeynet &amp; SOC." data-lang-en="24/7 security monitoring &amp; honeynet sensors.">24/7 security monitoring &amp; honeynet sensors.</span>
                        </div>
                        <i class="fa-solid fa-chevron-right megamenu-item-arrow"></i>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/services/#pilar-2' ) ); ?>" class="megamenu-item" data-action="close-menu">
                        <div class="megamenu-item-icon"><i class="fa-solid fa-shield-virus"></i></div>
                        <div class="megamenu-item-content">
                            <span class="megamenu-item-title" data-lang-id="COORDINATING CENTER" data-lang-en="COORDINATING CENTER">COORDINATING CENTER</span>
                            <span class="megamenu-item-desc" data-lang-id="Tanggap darurat &amp; eskalasi BSSN." data-lang-en="Emergency triage &amp; BSSN escalation.">Emergency triage &amp; BSSN escalation.</span>
                        </div>
                        <i class="fa-solid fa-chevron-right megamenu-item-arrow"></i>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/services/#pilar-3' ) ); ?>" class="megamenu-item" data-action="close-menu">
                        <div class="megamenu-item-icon"><i class="fa-solid fa-bullhorn"></i></div>
                        <div class="megamenu-item-content">
                            <span class="megamenu-item-title" data-lang-id="ADVISORIES" data-lang-en="ADVISORIES">ADVISORIES</span>
                            <span class="megamenu-item-desc" data-lang-id="Buletin kerentanan &amp; feed MISP." data-lang-en="Vulnerability bulletins &amp; MISP feeds.">Vulnerability bulletins &amp; MISP feeds.</span>
                        </div>
                        <i class="fa-solid fa-chevron-right megamenu-item-arrow"></i>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/services/#pilar-4' ) ); ?>" class="megamenu-item" data-action="close-menu">
                        <div class="megamenu-item-icon"><i class="fa-solid fa-clipboard-check"></i></div>
                        <div class="megamenu-item-content">
                            <span class="megamenu-item-title" data-lang-id="SECURITY ASSESMENT" data-lang-en="SECURITY ASSESSMENT">SECURITY ASSESMENT</span>
                            <span class="megamenu-item-desc" data-lang-id="Pentest, audit web &amp; hardening server." data-lang-en="Pentesting, web audits &amp; posture hardening.">Pentesting, web audits &amp; posture hardening.</span>
                        </div>
                        <i class="fa-solid fa-chevron-right megamenu-item-arrow"></i>
                    </a>
                </div>
            </div>

            <!-- Column 3: CAPACITY & COMMUNITY -->
            <div class="megamenu-service-col">
                <h4 class="megamenu-col-title" data-lang-id="KAPASITAS &amp; KOMUNITAS" data-lang-en="CAPACITY &amp; COMMUNITY">CAPACITY &amp; COMMUNITY</h4>
                <div class="megamenu-item-list">
                    <a href="<?php echo esc_url( home_url( '/#activities' ) ); ?>" class="megamenu-item" data-action="close-menu">
                        <div class="megamenu-item-icon"><i class="fa-solid fa-trophy"></i></div>
                        <div class="megamenu-item-content">
                            <span class="megamenu-item-title" data-lang-id="Cyber Challenge" data-lang-en="Cyber Challenge">Cyber Challenge</span>
                            <span class="megamenu-item-desc" data-lang-id="CTF, kompetisi &amp; event kejuaraan siber." data-lang-en="CTF, competitions and cybersecurity events.">CTF, competitions and cybersecurity events.</span>
                        </div>
                        <i class="fa-solid fa-chevron-right megamenu-item-arrow"></i>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/#activities' ) ); ?>" class="megamenu-item" data-action="close-menu">
                        <div class="megamenu-item-icon"><i class="fa-solid fa-users-gear"></i></div>
                        <div class="megamenu-item-content">
                            <span class="megamenu-item-title" data-lang-id="Pelatihan &amp; Peningkatan Kapasitas" data-lang-en="Training &amp; Capacity Building">Training &amp; Capacity Building</span>
                            <span class="megamenu-item-desc" data-lang-id="Pelatihan profesional &amp; workshop teknis." data-lang-en="Professional training &amp; workshops.">Professional training &amp; workshops.</span>
                        </div>
                        <i class="fa-solid fa-chevron-right megamenu-item-arrow"></i>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="megamenu-item" data-action="close-menu">
                        <div class="megamenu-item-icon"><i class="fa-solid fa-book-open"></i></div>
                        <div class="megamenu-item-content">
                            <span class="megamenu-item-title" data-lang-id="Portal Manajemen Pembelajaran" data-lang-en="Learning Management Portal">Learning Management Portal</span>
                            <span class="megamenu-item-desc" data-lang-id="Kursus, modul siber &amp; repositori edukasi." data-lang-en="Courses, resources and knowledge risks.">Courses, resources and knowledge risks.</span>
                        </div>
                        <i class="fa-solid fa-chevron-right megamenu-item-arrow"></i>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/partisipasi-acad-csirt-dalam-munas-aptikom-2026/' ) ); ?>" class="megamenu-item" data-action="close-menu">
                        <div class="megamenu-item-icon"><i class="fa-solid fa-globe"></i></div>
                        <div class="megamenu-item-content">
                            <span class="megamenu-item-title" data-lang-id="Global Summit" data-lang-en="Global Summit">Global Summit</span>
                            <span class="megamenu-item-desc" data-lang-id="Forum internasional untuk kolaborasi siber." data-lang-en="International forum for cybersecurity collaboration.">International forum for cybersecurity collaboration.</span>
                        </div>
                        <i class="fa-solid fa-chevron-right megamenu-item-arrow"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Middle: Featured Service Card -->
        <div class="megamenu-featured-card">
            <div class="featured-card-left">
                <div class="featured-card-icon">
                    <i class="fa-solid fa-shield-cat"></i>
                </div>
                <div class="featured-card-info">
                    <span class="featured-card-kicker" data-lang-id="LAYANAN UNGGULAN" data-lang-en="FEATURED SERVICE">FEATURED SERVICE</span>
                    <h5 class="featured-card-title">ACAD CSIRT SOCaaS</h5>
                    <p class="featured-card-desc" data-lang-id="Monitoring berkelanjutan dan respon cepat untuk institusi Anda." data-lang-en="Continuous monitoring and response for your organization.">Continuous monitoring and response for your organization.</p>
                </div>
            </div>
            <div class="featured-card-actions">
                <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>" class="btn-megamenu-primary" data-action="close-menu">
                    <span data-lang-id="Pelajari SOCaaS" data-lang-en="Explore SOCaaS">Explore SOCaaS</span>
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
                <a href="<?php echo esc_url( home_url( '/#community' ) ); ?>" class="btn-megamenu-secondary" onclick="if(window.__openJoinModal){ event.preventDefault(); window.__openJoinModal(); }">
                    <span data-lang-id="Daftarkan Institusi Anda" data-lang-en="Register Your Organization">Register Your Organization</span>
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
            </div>
        </div>

        <!-- Bottom: Help / Contact Row -->
        <div class="megamenu-footer-row">
            <div class="megamenu-footer-left">
                <i class="fa-solid fa-users megamenu-help-icon"></i>
                <div class="megamenu-help-text">
                    <span class="megamenu-help-title" data-lang-id="Butuh Bantuan Memilih Layanan?" data-lang-en="Need Help Choosing a Service?">Need Help Choosing a Service?</span>
                    <span class="megamenu-help-desc" data-lang-id="Tim kami siap membantu Anda menemukan solusi yang tepat untuk kebutuhan Anda." data-lang-en="Our team is ready to help you find the right solution for your needs.">Our team is ready to help you find the right solution for your needs.</span>
                </div>
            </div>
            <a href="<?php echo esc_url( home_url( '/#about' ) ); ?>" class="megamenu-contact-link" data-action="close-menu">
                <span data-lang-id="Hubungi ACAD-CSIRT" data-lang-en="Contact ACAD CSIRT">Contact ACAD CSIRT</span>
                <i class="fa-solid fa-chevron-right"></i>
            </a>
        </div>
    </div>
</div>
