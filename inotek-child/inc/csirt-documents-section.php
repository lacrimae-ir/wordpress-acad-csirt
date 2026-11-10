<?php
/**
 * ACAD-CSIRT Component: Dokumen & Panduan Pembentukan CSIRT Kampus (Documents & Kit Download)
 * Layout matching wireframe: Left PICTURE (Official Dossier Book), Right Downloadable Rows (PDF, ZIP, RAR, DOCX).
 * Fully responsive, bilingual (ID/EN), dark/light adaptive, direct HTML5 file download attributes.
 * Enhanced with 11-Page Interactive BSSN 2025 Reader Modal & High-Res Infographic.
 *
 * @package Inotek
 */

$docs_base_url = get_stylesheet_directory_uri() . '/assets/documents/';
$img_cover_url = get_stylesheet_directory_uri() . '/assets/images/acadcsirt/cover-buku-panduan-ttis-2025.jpg';
$img_info_url  = get_stylesheet_directory_uri() . '/assets/images/acadcsirt/infografis-alur-pendaftaran-ttis.jpg';
$img_qr_url    = get_stylesheet_directory_uri() . '/assets/images/acadcsirt/dokumen-pendukung-ttis-qr.png';
$pages_base_url = get_stylesheet_directory_uri() . '/assets/images/acadcsirt/buku-ttis-2025/';

// Document dataset matching wireframe badges
$csirt_documents = array(
    array(
        'format'    => 'PDF',
        'type_cls'  => 'badge-pdf',
        'filename'  => '2025_Buku_Panduan_Pembentukan_TTIS.pdf',
        'size'      => '633 KB',
        'issuer_id' => 'BSSN RI • Dit. Kamsiber & Sandi PM (2025)',
        'issuer_en' => 'BSSN RI • Cyber & Crypto Dir. (2025)',
        'has_reader'=> true,
        'title_id'  => 'Buku Panduan Pembentukan TTIS 2025',
        'title_en'  => '2025 TTIS Formation Guidebook',
        'desc_id'   => 'Pedoman resmi BSSN (Peraturan BSSN No. 1 Tahun 2024): 6 dokumen persyaratan, prosedur asistensi, infografis alur registrasi, dan standar maturitas insiden (TMPI).',
        'desc_en'   => 'Official BSSN handbook (Regulation No. 1/2024): 6 required documents, assistance procedures, registration flow infographic, and TMPI incident maturity.',
    ),
    array(
        'format'    => 'ZIP',
        'type_cls'  => 'badge-zip',
        'filename'  => 'Dokumen_Registrasi_CSIRT.zip',
        'size'      => '2.65 MB',
        'issuer_id' => 'Paket Berkas Registrasi Lengkap',
        'issuer_en' => 'Complete Registration Document Kit',
        'has_reader'=> false,
        'title_id'  => 'Dokumen Registrasi CSIRT (Paket Lengkap)',
        'title_en'  => 'CSIRT Registration Document Package (Full Bundle)',
        'desc_id'   => 'Kumpulan template resmi: Formulir Registrasi TTIS-v2, Template Profil Layanan CSIRT, Surat Pernyataan Narahubung, Form Sumber Daya, Tools Asesmen Kematangan (Excel), dan Contoh SK.',
        'desc_en'   => 'Complete template bundle: TTIS Registration Form v2, CSIRT Service Profile Template, Liaison Statement Letter, Resource Form, Incident Maturity Assessment Tool (Excel), and Sample Decree.',
    ),
    array(
        'format'    => 'RAR',
        'type_cls'  => 'badge-rar',
        'filename'  => 'Regristasi_CSIRT.rar',
        'size'      => '64 KB',
        'issuer_id' => 'Format Ringkas (Arsip RAR)',
        'issuer_en' => 'Compact Archive Format (RAR)',
        'has_reader'=> false,
        'title_id'  => 'Registrasi CSIRT (Format Ringkas)',
        'title_en'  => 'CSIRT Registration (Compact Archive)',
        'desc_id'   => 'Paket ringkas berisi 3 dokumen inti: Formulir Registrasi TTIS, Template Profil Layanan CSIRT, dan Surat Pernyataan Narahubung untuk kemudahan pengisian cepat.',
        'desc_en'   => 'Compact archive containing 3 core documents: TTIS Registration Form, CSIRT Profile Template, and Liaison Statement Letter for streamlined drafting.',
    ),
    array(
        'format'    => 'ZIP',
        'type_cls'  => 'badge-zip-guide',
        'filename'  => 'Panduan_Pengisian_Dokumen_Registrasi_TTIS.zip',
        'size'      => '11.0 MB',
        'issuer_id' => 'SOP & Panduan Teknis',
        'issuer_en' => 'SOP & Technical Guidelines',
        'has_reader'=> false,
        'title_id'  => 'Panduan Pengisian Registrasi, OpenPGP & SOP',
        'title_en'  => 'Registration Guide, OpenPGP & SOP Package',
        'desc_id'   => 'Dokumentasi komprehensif: SOP Registrasi TTIS BSSN, Panduan Pengisian Formulir Registrasi, Panduan Kepatuhan UU PDP & UU ITE, Panduan Simulasi Komunikasi Insiden, dan Petunjuk OpenPGP.',
        'desc_en'   => 'Comprehensive documentation: BSSN TTIS Registration SOP, Form Guidance, PDP & ITE Law Compliance Guide, Incident Communication Simulation, and OpenPGP Setup Guide.',
    ),
    array(
        'format'    => 'DOCX',
        'type_cls'  => 'badge-docx',
        'filename'  => 'Tahapan_Pengurusan_TIM_CSIRT.docx',
        'size'      => '15 KB',
        'issuer_id' => 'Alur Registrasi Resmi',
        'issuer_en' => 'Official Registration Roadmap',
        'has_reader'=> false,
        'title_id'  => 'Tahapan Pengurusan TIM CSIRT & Alur BSSN',
        'title_en'  => 'CSIRT Setup Workflow & Official BSSN Channels',
        'desc_id'   => 'Rangkuman langkah pembentukan tim: website, SK Tim Siber (min. 3 personil), alur audiensi ke Deputi III BSSN (d33.pm@bssn.go.id), kanal resmi BSSN, dan verifikasi PGP.',
        'desc_en'   => 'Step-by-step guidance on team establishment: website setup, Decree requirements (min. 3 personnel), BSSN Deputi III audience workflow, and PGP crypto verification.',
    ),
);
?>

<!-- =========================================================================
     ACAD-CSIRT Documents & Formation Guidelines Section
     Wireframe: Left PICTURE | Right Stacked Download Cards
     ========================================================================= -->
<section class="acad-documents-section" id="documents" aria-labelledby="csirtDocsHeading">
    <span id="panduan-csirt" style="position: absolute; top: -85px; width: 0; height: 0; pointer-events: none; overflow: hidden; display: block;"></span>
    <span id="csirt-kit" style="position: absolute; top: -85px; width: 0; height: 0; pointer-events: none; overflow: hidden; display: block;"></span>

    <div class="container">
        <!-- Section Header -->
        <div class="csirt-docs-header">
            <h2 class="csirt-docs-title" id="csirtDocsHeading" 
                data-lang-id="Dokumen &amp; Panduan Resmi Pembentukan CSIRT Kampus" 
                data-lang-en="Official Campus CSIRT Formation Documents &amp; Guidelines">
                Dokumen &amp; Panduan Resmi Pembentukan CSIRT Kampus
            </h2>
            <p class="csirt-docs-desc" 
               data-lang-id="Unduh paket lengkap formulir registrasi BSSN (Peraturan BSSN No. 1 Tahun 2024), pedoman profil layanan CSIRT & kepatuhan UU PDP/ITE, contoh SK Tim Siber, instrumen asesmen tingkat kematangan (TMPI), dan panduan kriptografi OpenPGP untuk percepatan registrasi CSIRT perguruan tinggi Anda." 
               data-lang-en="Download the official BSSN registration packet (BSSN Regulation No. 1/2024), CSIRT service profile & PDP/ITE compliance guide, decree drafts, maturity assessment instruments (TMPI), and OpenPGP cryptography setup guides to fast-track your university CSIRT registration.">
                Unduh paket lengkap formulir registrasi BSSN (Peraturan BSSN No. 1 Tahun 2024), pedoman profil layanan CSIRT & kepatuhan UU PDP/ITE, contoh SK Tim Siber, instrumen asesmen tingkat kematangan (TMPI), dan panduan kriptografi OpenPGP untuk percepatan registrasi CSIRT perguruan tinggi Anda.
            </p>
        </div>

        <!-- Wireframe Main Container: 2-Column Split (PICTURE vs DOWNLOAD LIST) -->
        <div class="csirt-docs-wireframe-grid">
            
            <!-- LEFT COLUMN: PICTURE (Official Handbook Cover + Interactive Actions) -->
            <div class="csirt-docs-picture-col">
                <div class="csirt-docs-picture-card" id="csirtPictureCard">
                    <div class="csirt-docs-image-wrapper">
                        <img src="<?php echo esc_url( $img_cover_url ); ?>" 
                             alt="Buku Panduan Pembentukan Tim Tanggap Insiden Siber (TTIS) 2025 - BSSN RI" 
                             class="csirt-docs-cover-img" 
                             id="csirtMainCoverImg"
                             loading="lazy" />
                        <div class="csirt-picture-glass-overlay"></div>
                    </div>
                    
                    <!-- Floating Compliance Badge Top-Left -->
                    <div class="csirt-picture-badge">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>BSSN RI • EDISI 2025</span>
                    </div>

                    <!-- Direct Action Overlay Buttons -->
                    <div class="csirt-picture-actions-overlay">
                        <button type="button" class="btn-csirt-action-primary" onclick="__openBukuModal(1);" title="Buka dan baca 11 halaman buku panduan resmi">
                            <i class="fa-solid fa-book-open-reader"></i>
                            <span data-lang-id="Baca Buku Panduan (11 Hal)" data-lang-en="Read Handbook (11 Pgs)">Baca Buku Panduan (11 Hal)</span>
                        </button>
                        <a href="https://linktr.ee/CSIRT_PM" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           class="btn-csirt-action-portal" 
                           title="Kunjungi Website Resmi: linktr.ee/CSIRT_PM">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            <span data-lang-id="Website linktr.ee/CSIRT_PM" data-lang-en="Website linktr.ee/CSIRT_PM">Website linktr.ee/CSIRT_PM</span>
                        </a>
                    </div>

                    <!-- Visual Caption Card Bottom -->
                    <div class="csirt-picture-caption">
                        <div class="csirt-caption-icon">
                            <i class="fa-solid fa-book"></i>
                        </div>
                        <div class="csirt-caption-text">
                            <span class="csirt-caption-kicker" data-lang-id="DOKUMEN RESMI BSSN 2025" data-lang-en="OFFICIAL BSSN 2025 DOCUMENT">DOKUMEN RESMI BSSN 2025</span>
                            <h4 class="csirt-caption-title" data-lang-id="Panduan Pembentukan TTIS Perguruan Tinggi" data-lang-en="Campus TTIS Formation Guidebook">Panduan Pembentukan TTIS Perguruan Tinggi</h4>
                            <p class="csirt-caption-sub" data-lang-id="Direktorat Keamanan Siber dan Sandi Pembangunan Manusia" data-lang-en="Directorate of Cyber and Crypto Security for Human Development">Direktorat Keamanan Siber dan Sandi Pembangunan Manusia</p>
                        </div>
                    </div>
                </div>

                <!-- Page Switcher Tabs (Cover, Infografis Hal 8, Dokumen Pendukung Hal 9) -->
                <div class="csirt-picture-quick-tabs">
                    <button type="button" class="quick-tab-btn active" onclick="__switchPicturePreview('cover', this);" title="Lihat Sampul Buku">
                        <i class="fa-solid fa-image"></i>
                        <span data-lang-id="Cover Buku" data-lang-en="Book Cover">Cover Buku</span>
                    </button>
                    <button type="button" class="quick-tab-btn" onclick="__switchPicturePreview('infografis', this);" title="Lihat Infografis Alur Registrasi BSSN">
                        <i class="fa-solid fa-diagram-project"></i>
                        <span data-lang-id="Infografis Alur (Hal. 8)" data-lang-en="Flow Infographic (Pg. 8)">Infografis Alur (Hal. 8)</span>
                    </button>
                    <button type="button" class="quick-tab-btn" onclick="__switchPicturePreview('qr', this);" title="Lihat Dokumen Pendukung & QR Code">
                        <i class="fa-solid fa-qrcode"></i>
                        <span data-lang-id="QR Dokumen (Hal. 9)" data-lang-en="QR Kit (Pg. 9)">QR Dokumen (Hal. 9)</span>
                    </button>
                </div>

                <!-- Quick Help / Assistance Note -->
                <div class="csirt-picture-support-note">
                    <i class="fa-solid fa-circle-info"></i>
                    <div>
                        <strong data-lang-id="Pendampingan Resmi Asistensi BSSN" data-lang-en="Official BSSN Assistance Guidance">Pendampingan Resmi Asistensi BSSN</strong>
                        <p data-lang-id="Perguruan tinggi dapat mengajukan permohonan asistensi pembentukan TTIS ke registrasi.ttis@bssn.go.id (cc: d33.pm@bssn.go.id) untuk pendampingan berkas profil TTIS, kepatuhan UU PDP/ITE, dan asesmen TMPI." data-lang-en="Universities can request TTIS establishment assistance to registrasi.ttis@bssn.go.id (cc: d33.pm@bssn.go.id) for TTIS profiling, PDP/ITE legal compliance mentoring, and TMPI assessment.">
                            Perguruan tinggi dapat mengajukan permohonan asistensi pembentukan TTIS ke <code>registrasi.ttis@bssn.go.id</code> (cc: <code>d33.pm@bssn.go.id</code>) untuk pendampingan berkas profil TTIS, kepatuhan UU PDP/ITE, dan asesmen TMPI.
                        </p>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: DOWNLOADABLE ROWS (PDF, ZIP, RAR, ZIP, DOCX) -->
            <div class="csirt-docs-download-col" role="region" aria-label="Daftar Dokumen Unduhan CSIRT">
                <?php foreach ( $csirt_documents as $doc ) : 
                    $file_url = $docs_base_url . $doc['filename'];
                ?>
                    <div class="csirt-doc-download-row csirt-row-disabled"
                         tabindex="0"
                         title="<?php echo esc_attr( $doc['title_id'] . ' (Pengunduhan sementara dinonaktifkan)' ); ?>"
                         data-doc-name="<?php echo esc_attr( $doc['filename'] ); ?>"
                         data-doc-url="<?php echo esc_url( $file_url ); ?>"
                         onclick="__triggerDownload(this);">
                        
                        <!-- Format Badge (Matches Wireframe Labels: PDF, ZIP, RAR, etc.) -->
                        <div class="csirt-doc-badge-pill <?php echo esc_attr( $doc['type_cls'] ); ?>">
                            <span class="csirt-badge-format-text"><?php echo esc_html( $doc['format'] ); ?></span>
                            <span class="csirt-badge-format-sub"><?php echo esc_html( $doc['size'] ); ?></span>
                        </div>

                        <!-- Content Details -->
                        <div class="csirt-doc-content-body">
                            <div class="csirt-doc-issuer-meta">
                                <span class="csirt-doc-issuer-tag">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span data-lang-id="<?php echo esc_attr( $doc['issuer_id'] ); ?>" data-lang-en="<?php echo esc_attr( $doc['issuer_en'] ); ?>"><?php echo esc_html( $doc['issuer_id'] ); ?></span>
                                </span>
                            </div>
                            <h3 class="csirt-doc-row-title" data-lang-id="<?php echo esc_attr( $doc['title_id'] ); ?>" data-lang-en="<?php echo esc_attr( $doc['title_en'] ); ?>">
                                <?php echo esc_html( $doc['title_id'] ); ?>
                            </h3>
                            <p class="csirt-doc-row-desc" data-lang-id="<?php echo esc_attr( $doc['desc_id'] ); ?>" data-lang-en="<?php echo esc_attr( $doc['desc_en'] ); ?>">
                                <?php echo esc_html( $doc['desc_id'] ); ?>
                            </p>
                        </div>

                        <!-- Action Buttons Group (Preview / Read + Download) -->
                        <div class="csirt-doc-btn-group">
                            <?php if ( ! empty( $doc['has_reader'] ) ) : ?>
                                <button type="button" 
                                        class="csirt-btn-preview-tag" 
                                        onclick="event.stopPropagation(); __openBukuModal(1);" 
                                        title="Buka dan baca 11 halaman buku panduan di layar">
                                    <i class="fa-solid fa-eye"></i>
                                    <span data-lang-id="Baca" data-lang-en="Read">Baca</span>
                                </button>
                            <?php endif; ?>
                            
                            <button type="button" 
                               class="csirt-doc-action-btn csirt-btn-disabled"
                               onclick="event.stopPropagation(); __triggerDownload(this);"
                               data-doc-name="<?php echo esc_attr( $doc['filename'] ); ?>"
                               title="Pengunduhan dokumen sementara dinonaktifkan (tahap pembaruan)"
                               aria-disabled="true">
                                <span class="csirt-btn-text" data-lang-id="Unduh (Segera)" data-lang-en="Download (Soon)">Unduh (Segera)</span>
                                <div class="csirt-btn-icon-wrap">
                                    <i class="fa-solid fa-lock" style="font-size: 0.75rem; opacity: 0.85;"></i>
                                </div>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>

                <!-- Prominent Redirect to Official CSIRT-PM Portal (https://linktr.ee/CSIRT_PM) -->
                <div class="csirt-portal-redirect-card">
                    <a href="https://linktr.ee/CSIRT_PM" target="_blank" rel="noopener noreferrer" class="csirt-portal-redirect-btn" title="Kunjungi Portal Resmi Linktree CSIRT-PM BSSN RI">
                        <div class="portal-btn-icon-col">
                            <div class="portal-link-icon">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </div>
                        </div>
                        <div class="portal-btn-content-col">
                            <div class="portal-btn-tag">
                                <i class="fa-solid fa-shield-halved"></i>
                                <span data-lang-id="PORTAL RESMI DIREKTORAT BSSN RI" data-lang-en="OFFICIAL BSSN RI DIRECTORY PORTAL">PORTAL RESMI DIREKTORAT BSSN RI</span>
                            </div>
                            <h4 class="portal-btn-title" data-lang-id="Akses Seluruh Berkas &amp; Panduan di linktr.ee/CSIRT_PM" data-lang-en="Access All Files &amp; Guides at linktr.ee/CSIRT_PM">
                                Akses Seluruh Berkas &amp; Panduan di linktr.ee/CSIRT_PM
                            </h4>
                            <p class="portal-btn-desc" data-lang-id="Kunjungi website resmi untuk mengunduh Peraturan BSSN 1/2024, formulir registrasi TTIS, instrumen TMPI, dan paket kelengkapan CSIRT." data-lang-en="Visit the official site to download BSSN Regulation 1/2024, TTIS registration forms, TMPI instruments, and CSIRT kits.">
                                Kunjungi website resmi untuk mengunduh Peraturan BSSN 1/2024, formulir registrasi TTIS, instrumen TMPI, dan paket kelengkapan CSIRT.
                            </p>
                        </div>
                        <div class="portal-btn-action-col">
                            <span class="portal-action-pill">
                                <span data-lang-id="Buka Website" data-lang-en="Open Website">Buka Website</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </span>
                        </div>
                    </a>
                </div>
            </div>

        </div>

        <!-- =====================================================================
             Tahapan dalam Pengurusan TIM CSIRT (Workflow Guide from BSSN 2025 & DOCX)
             ===================================================================== -->
        <div class="csirt-workflow-guide-box">
            <div class="csirt-workflow-header-toggle" id="csirtWorkflowToggle" role="button" tabindex="0" aria-expanded="true">
                <div class="csirt-wf-title-group">
                    <div class="csirt-wf-icon-badge">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                    <div>
                        <span class="csirt-wf-kicker" data-lang-id="PROSEDUR RESMI BSSN 2025" data-lang-en="OFFICIAL BSSN 2025 PROCEDURE">PROSEDUR RESMI BSSN 2025</span>
                        <h3 class="csirt-wf-title" data-lang-id="Tahapan Lengkap Pengurusan &amp; Registrasi TIM CSIRT Kampus ke BSSN" data-lang-en="Comprehensive Roadmap: Campus CSIRT Establishment &amp; BSSN Registration">
                            Tahapan Lengkap Pengurusan &amp; Registrasi TIM CSIRT Kampus ke BSSN
                        </h3>
                    </div>
                </div>
                <div class="csirt-wf-toggle-indicator">
                    <span class="csirt-wf-toggle-label" data-lang-id="Tutup Panduan" data-lang-en="Collapse Guide">Tutup Panduan</span>
                    <i class="fa-solid fa-chevron-up"></i>
                </div>
            </div>

            <!-- Workflow Steps Body -->
            <div class="csirt-workflow-body" id="csirtWorkflowBody">
                
                <!-- BSSN 4-Step Infographic Showcase Banner -->
                <div class="csirt-infographic-showcase-card">
                    <div class="csirt-info-showcase-text">
                        <span class="csirt-badge-official"><i class="fa-solid fa-award"></i> BSSN RI Standard</span>
                        <h4 data-lang-id="Infografis Alur Registrasi TTIS (Edisi 2025)" data-lang-en="TTIS Registration Flow Infographic (2025 Edition)">Infografis Alur Registrasi TTIS (Edisi 2025)</h4>
                        <p data-lang-id="Bagan alur resmi proses permohonan asistensi, pengajuan berkas, verifikasi bersama, hingga penetapan dan penyerahan Surat Tanda Registrasi (STR) BSSN." data-lang-en="Official flowchart covering assistance request, document submission, joint verification, and STR issuance.">
                            Bagan alur resmi proses permohonan asistensi, pengajuan berkas, verifikasi bersama, hingga penetapan dan penyerahan Surat Tanda Registrasi (STR) BSSN.
                        </p>
                        <button type="button" class="btn-view-infographic" onclick="__openBukuModal(10);">
                            <i class="fa-solid fa-up-right-and-down-left-from-center"></i>
                            <span data-lang-id="Lihat Bagan Infografis Penuh (Hal. 8)" data-lang-en="View Full Infographic (Pg. 8)">Lihat Bagan Infografis Penuh (Hal. 8)</span>
                        </button>
                    </div>
                    <div class="csirt-info-showcase-thumb" onclick="__openBukuModal(10);" role="button" tabindex="0" title="Klik untuk memperbesar infografis">
                        <img src="<?php echo esc_url( $img_info_url ); ?>" alt="Infografis Alur Pendaftaran TTIS BSSN" loading="lazy" />
                        <div class="info-thumb-zoom-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                    </div>
                </div>

                <div class="csirt-steps-timeline">
                    
                    <!-- Step 1 -->
                    <div class="csirt-step-item">
                        <div class="csirt-step-marker">
                            <span class="csirt-step-num">01</span>
                            <div class="csirt-step-line"></div>
                        </div>
                        <div class="csirt-step-content">
                            <h4 class="csirt-step-heading" data-lang-id="Menyiapkan Dokumen Persyaratan Pembentukan (Peraturan BSSN No. 1/2024)" data-lang-en="Prepare Required Formation Documents (BSSN Reg No. 1/2024)">
                                Menyiapkan Dokumen Persyaratan Pembentukan (Peraturan BSSN No. 1/2024)
                            </h4>
                            <p class="csirt-step-desc" data-lang-id="Unduh dan lengkapi paket berkas persyaratan resmi melalui tautan unduhan di atas (atau tautan resmi BSSN: s.id/infoCSIRT). Sesuai halaman 5 Buku Panduan, terdapat 6 berkas persyaratan pendaftaran:" data-lang-en="Download and complete the official application kit above (or BSSN link: s.id/infoCSIRT). According to page 5 of the Guidebook, there are 6 required documents:">
                                Unduh dan lengkapi paket berkas persyaratan resmi melalui tautan unduhan di atas (atau tautan resmi BSSN: <a href="https://s.id/infoCSIRT" target="_blank" rel="noopener" class="csirt-highlight-link"><strong>s.id/infoCSIRT</strong></a>). Sesuai halaman 5 Buku Panduan, terdapat <strong>6 berkas persyaratan pendaftaran</strong>:
                            </p>
                            
                            <!-- 6 Official Document Checkboxes from Page 5 of PDF -->
                            <div class="csirt-step-attachment-list">
                                <span class="csirt-att-label" data-lang-id="6 Dokumen Persyaratan Pendaftaran TTIS ke National-CSIRT (Hal. 5):" data-lang-en="6 Required Documents for TTIS Registration to National-CSIRT (Pg. 5):">6 Dokumen Persyaratan Pendaftaran TTIS ke National-CSIRT (Hal. 5):</span>
                                <ul>
                                    <li><i class="fa-solid fa-file-signature"></i> <span data-lang-id="1. Surat Keputusan (SK) Pembentukan TTIS" data-lang-en="1. TTIS Establishment Decree (SK)">1. Surat Keputusan (SK) Pembentukan TTIS</span></li>
                                    <li><i class="fa-solid fa-file-lines"></i> <span data-lang-id="2. Formulir Registrasi TTIS" data-lang-en="2. TTIS Registration Form">2. Formulir Registrasi TTIS</span></li>
                                    <li><i class="fa-solid fa-file-shield"></i> <span data-lang-id="3. Dokumen Profil & Layanan CSIRT" data-lang-en="3. CSIRT Service Profile Document">3. Dokumen Profil & Layanan CSIRT</span></li>
                                    <li><i class="fa-solid fa-file-pdf"></i> <span data-lang-id="4. Surat Permohonan Registrasi TTIS" data-lang-en="4. TTIS Registration Application Letter">4. Surat Permohonan Registrasi TTIS</span></li>
                                    <li><i class="fa-solid fa-file-contract"></i> <span data-lang-id="5. Surat Pernyataan Narahubung TTIS" data-lang-en="5. Liaison Statement Letter">5. Surat Pernyataan Narahubung TTIS</span></li>
                                    <li><i class="fa-solid fa-file-invoice"></i> <span data-lang-id="6. Formulir Sumber Daya Penyelenggara TTIS" data-lang-en="6. TTIS Resource Form">6. Formulir Sumber Daya Penyelenggara TTIS</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="csirt-step-item">
                        <div class="csirt-step-marker">
                            <span class="csirt-step-num">02</span>
                            <div class="csirt-step-line"></div>
                        </div>
                        <div class="csirt-step-content">
                            <h4 class="csirt-step-heading" data-lang-id="Menyiapkan Website Mandiri CSIRT Kampus" data-lang-en="Deploy Official Campus CSIRT Website">
                                Menyiapkan Website Mandiri CSIRT Kampus
                            </h4>
                            <p class="csirt-step-desc" data-lang-id="Menyiapkan portal website resmi untuk unit CSIRT kampus (misal: csirt.univ.ac.id) sebagai sarana publikasi informasi profil layanan CSIRT, peringatan kerentanan (security advisories), kontak darurat, dan kanal pelaporan insiden terenkripsi." data-lang-en="Establish an official web portal for the campus CSIRT (e.g. csirt.univ.ac.id) to publish CSIRT service profiles, security advisories, emergency contacts, and encrypted incident reporting channels.">
                                Menyiapkan portal website resmi untuk unit CSIRT kampus (misal: <code>csirt.univ.ac.id</code>) sebagai sarana publikasi informasi profil layanan CSIRT, peringatan kerentanan (security advisories), kontak darurat, dan kanal pelaporan insiden terenkripsi.
                            </p>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="csirt-step-item">
                        <div class="csirt-step-marker">
                            <span class="csirt-step-num">03</span>
                            <div class="csirt-step-line"></div>
                        </div>
                        <div class="csirt-step-content">
                            <h4 class="csirt-step-heading" data-lang-id="Menerbitkan SK TIM Siber Kampus" data-lang-en="Issue Campus Cyber Team Decree (SK)">
                                Menerbitkan SK TIM Siber Kampus
                            </h4>
                            <p class="csirt-step-desc" data-lang-id="Menyiapkan Surat Keputusan (SK) Tim Siber resmi yang ditandatangani oleh Rektor atau Pimpinan Perguruan Tinggi. Jumlah personil minimal sesuai regulasi Peraturan BSSN adalah 3 (tiga) orang (Ketua Tim, Analis Teknis, dan Narahubung Operasional)." data-lang-en="Prepare an official Cyber Team Decree (SK) signed by the University Rector or Leadership. In accordance with BSSN Regulations, the team must have a minimum of 3 (three) personnel (Team Lead, Technical Analyst, Operational Liaison).">
                                Menyiapkan Surat Keputusan (SK) Tim Siber resmi yang ditandatangani oleh Rektor atau Pimpinan Perguruan Tinggi. Jumlah personil minimal sesuai regulasi Peraturan BSSN adalah <strong>3 (tiga) orang</strong> (Ketua Tim, Analis Teknis, dan Narahubung Operasional).
                            </p>
                        </div>
                    </div>

                    <!-- Step 4 -->
                    <div class="csirt-step-item highlight-step">
                        <div class="csirt-step-marker">
                            <span class="csirt-step-num">04</span>
                            <div class="csirt-step-line"></div>
                        </div>
                        <div class="csirt-step-content">
                            <h4 class="csirt-step-heading" data-lang-id="Permohonan Asistensi &amp; Pengajuan Pendaftaran ke BSSN" data-lang-en="Assistance Request &amp; Registration Submission to BSSN">
                                Permohonan Asistensi &amp; Pengajuan Pendaftaran ke BSSN
                            </h4>
                            <p class="csirt-step-desc" data-lang-id="Sesuai SOP BSSN 2025 (Halaman 3 &amp; 6): Instansi Pendaftar melampirkan berkas pendaftaran TTIS melalui email resmi registrasi.ttis@bssn.go.id dengan tembusan (cc) ke d33.pm@bssn.go.id." data-lang-en="According to BSSN 2025 SOP (Pages 3 &amp; 6): Applicants submit TTIS registration files via official email registrasi.ttis@bssn.go.id with copy (cc) to d33.pm@bssn.go.id.">
                                Sesuai SOP BSSN 2025 (Halaman 3 &amp; 6): Instansi Pendaftar melampirkan berkas pendaftaran TTIS melalui email resmi: <a href="mailto:registrasi.ttis@bssn.go.id" class="csirt-highlight-link"><strong><code>registrasi.ttis@bssn.go.id</code></strong></a> dengan tembusan (cc) ke <a href="mailto:d33.pm@bssn.go.id" class="csirt-highlight-link"><strong><code>d33.pm@bssn.go.id</code></strong></a>.
                            </p>
                            
                            <!-- BSSN Official Correspondence Desk -->
                            <div class="csirt-step-contact-card">
                                <div class="csirt-contact-card-icon">
                                    <i class="fa-solid fa-building-shield"></i>
                                </div>
                                <div class="csirt-contact-card-info">
                                    <strong data-lang-id="Kanal Resmi Pengajuan Asistensi BSSN RI:" data-lang-en="Official BSSN RI Assistance Channels:">Kanal Resmi Pengajuan Asistensi BSSN RI:</strong>
                                    <a href="mailto:registrasi.ttis@bssn.go.id" class="csirt-email-official-pill">
                                        <i class="fa-solid fa-envelope"></i> registrasi.ttis@bssn.go.id
                                    </a>
                                    <span class="csirt-email-cc-pill">
                                        <i class="fa-solid fa-paper-plane"></i> cc: d33.pm@bssn.go.id
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 5 -->
                    <div class="csirt-step-item">
                        <div class="csirt-step-marker">
                            <span class="csirt-step-num">05</span>
                            <div class="csirt-step-line"></div>
                        </div>
                        <div class="csirt-step-content">
                            <h4 class="csirt-step-heading" data-lang-id="Pelaksanaan Asistensi, Uji Kunci Publik &amp; TMPI" data-lang-en="Assistance Execution, Public Key Test &amp; TMPI">
                                Pelaksanaan Asistensi, Uji Kunci Publik &amp; TMPI
                            </h4>
                            <p class="csirt-step-desc" data-lang-id="Sesuai prosedur asistensi BSSN (Halaman 6-7), tim asistensi BSSN akan mendampingi pembahasan landasan hukum, mekanisme penyelenggaraan, pengisian instrumen Tingkat Maturitas Penanganan Insiden Siber (TMPI), serta simulasi pembangkitan kunci publik dan Communication Check OpenPGP." data-lang-en="In accordance with BSSN assistance procedures (Pages 6-7), BSSN guides legal basis, operations, TMPI Incident Management Maturity Tool, and OpenPGP public key simulation and communication check.">
                                Sesuai prosedur asistensi BSSN (Halaman 6-7), tim asistensi BSSN akan mendampingi pembahasan landasan hukum, mekanisme penyelenggaraan, pengisian instrumen <strong>Tingkat Maturitas Penanganan Insiden Siber (TMPI)</strong>, serta simulasi pembangkitan kunci publik dan <strong>Communication Check OpenPGP</strong>.
                            </p>
                        </div>
                    </div>

                    <!-- Step 6 -->
                    <div class="csirt-step-item">
                        <div class="csirt-step-marker">
                            <span class="csirt-step-num">06</span>
                            <div class="csirt-step-line"></div>
                        </div>
                        <div class="csirt-step-content">
                            <h4 class="csirt-step-heading" data-lang-id="Verifikasi dan Validasi Berkas oleh BSSN" data-lang-en="Document Verification and Validation by BSSN">
                                Verifikasi dan Validasi Berkas oleh BSSN
                            </h4>
                            <p class="csirt-step-desc" data-lang-id="Verifikasi dan validasi berkas dilakukan bersama antara BSSN dan Instansi Pendaftar. Hasil verifikasi menentukan proses penetapan Surat Tanda Registrasi (STR) atau penyesuaian berkas kembali bila terdapat catatan penyempurnaan." data-lang-en="Joint verification and validation conducted between BSSN and the applicant institution. Outcomes determine STR approval or document refinement if needed.">
                                Verifikasi dan validasi berkas dilakukan bersama antara BSSN dan Instansi Pendaftar. Hasil verifikasi menentukan proses penetapan Surat Tanda Registrasi (STR) atau penyesuaian berkas kembali bila terdapat catatan penyempurnaan.
                            </p>
                        </div>
                    </div>

                    <!-- Step 7 -->
                    <div class="csirt-step-item success-step">
                        <div class="csirt-step-marker">
                            <span class="csirt-step-num"><i class="fa-solid fa-award"></i></span>
                        </div>
                        <div class="csirt-step-content">
                            <h4 class="csirt-step-heading" data-lang-id="Penetapan dan Penyerahan STR / Sertifikat CSIRT" data-lang-en="STR Determination &amp; Official CSIRT Certificate Delivery">
                                Penetapan dan Penyerahan STR / Sertifikat CSIRT
                            </h4>
                            <p class="csirt-step-desc" data-lang-id="STR yang sudah ditetapkan dan ditandatangani resmi oleh BSSN disampaikan kepada Instansi Pendaftar. Unit CSIRT perguruan tinggi resmi tercatat dalam katalog National-CSIRT dan terkoneksi aktif dengan ekosistem pertahanan siber Indonesia." data-lang-en="Official STR signed by BSSN is granted to the applicant institution. The campus CSIRT is formally enrolled in National-CSIRT catalog and connected to active defense.">
                                STR yang sudah ditetapkan dan ditandatangani resmi oleh BSSN disampaikan kepada Instansi Pendaftar. Unit CSIRT perguruan tinggi resmi tercatat dalam katalog <strong>National-CSIRT</strong> dan terkoneksi aktif dengan ekosistem pertahanan siber Indonesia.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</section>

<!-- =========================================================================
     Interactive 11-Page Reader Modal (Buku Panduan Pembentukan TTIS 2025)
     ========================================================================= -->
<div id="bukuPanduanModal" class="buku-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="bukuModalTitle">
    <div class="buku-modal-container">
        
        <!-- Modal Top Bar -->
        <div class="buku-modal-header">
            <div class="buku-modal-title-group">
                <i class="fa-solid fa-book-open"></i>
                <div>
                    <h3 id="bukuModalTitle" class="buku-modal-heading" data-lang-id="Buku Panduan Pembentukan TTIS 2025" data-lang-en="2025 TTIS Formation Guidebook">Buku Panduan Pembentukan TTIS 2025</h3>
                    <span class="buku-modal-sub" data-lang-id="Direktorat Keamanan Siber dan Sandi Pembangunan Manusia - BSSN RI" data-lang-en="Directorate of Cyber and Crypto Security for Human Development - BSSN RI">Direktorat Keamanan Siber dan Sandi Pembangunan Manusia - BSSN RI</span>
                </div>
            </div>
            
            <div class="buku-modal-header-actions">
                <span class="buku-page-counter">
                    <span data-lang-id="Halaman" data-lang-en="Page">Halaman</span> <strong id="bukuCurrentPageNum">1</strong> / <strong>11</strong>
                </span>
                <button type="button" 
                   class="btn-buku-modal-dl btn-buku-modal-disabled"
                   onclick="__triggerDownload(this);"
                   data-doc-name="2025_Buku_Panduan_Pembentukan_TTIS.pdf"
                   title="Pengunduhan berkas PDF sementara dinonaktifkan (tahap pembaruan)"
                   aria-disabled="true">
                    <i class="fa-solid fa-lock" style="font-size: 0.85rem; opacity: 0.85;"></i>
                    <span data-lang-id="Unduh PDF (Segera)" data-lang-en="Download PDF (Soon)">Unduh PDF (Segera)</span>
                </button>
                <button type="button" class="btn-buku-modal-close" onclick="__closeBukuModal();" aria-label="Tutup Reader">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>

        <!-- Quick Jump Bar for Core Chapters -->
        <div class="buku-quick-jump-bar">
            <span class="jump-label" data-lang-id="Bab Cepat:" data-lang-en="Jump To:">Bab Cepat:</span>
            <button type="button" class="jump-btn" data-lang-id="Cover" data-lang-en="Cover" onclick="__setBukuPage(1);">Cover</button>
            <button type="button" class="jump-btn" data-lang-id="Daftar Isi" data-lang-en="Contents" onclick="__setBukuPage(2);">Daftar Isi</button>
            <button type="button" class="jump-btn" data-lang-id="Penjelasan (Hal. 1)" data-lang-en="Overview (Pg. 1)" onclick="__setBukuPage(3);">Penjelasan (Hal. 1)</button>
            <button type="button" class="jump-btn" data-lang-id="Pendaftaran (Hal. 3)" data-lang-en="Registration (Pg. 3)" onclick="__setBukuPage(5);">Pendaftaran (Hal. 3)</button>
            <button type="button" class="jump-btn" data-lang-id="6 Dokumen (Hal. 5)" data-lang-en="6 Documents (Pg. 5)" onclick="__setBukuPage(7);">6 Dokumen (Hal. 5)</button>
            <button type="button" class="jump-btn" data-lang-id="Prosedur Asistensi (Hal. 6)" data-lang-en="Assistance SOP (Pg. 6)" onclick="__setBukuPage(8);">Prosedur Asistensi (Hal. 6)</button>
            <button type="button" class="jump-btn highlight-jump" data-lang-id="Infografis Alur (Hal. 8)" data-lang-en="Flowchart (Pg. 8)" onclick="__setBukuPage(10);">Infografis Alur (Hal. 8)</button>
            <button type="button" class="jump-btn" data-lang-id="QR Dokumen (Hal. 9)" data-lang-en="QR Kit (Pg. 9)" onclick="__setBukuPage(11);">QR Dokumen (Hal. 9)</button>
        </div>

        <!-- Modal Viewer Body (Image + Prev/Next Controls) -->
        <div class="buku-modal-body">
            <button type="button" class="buku-nav-btn prev" id="btnBukuPrev" onclick="__changeBukuPage(-1);" aria-label="Halaman Sebelumnya">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
            
            <div class="buku-page-viewport" id="bukuViewport">
                <img id="bukuPageDisplayImg" 
                     src="<?php echo esc_url( $pages_base_url . 'page-1.jpg' ); ?>" 
                     alt="Halaman Buku Panduan Pembentukan TTIS 2025" 
                     class="buku-active-page-img" />
            </div>

            <button type="button" class="buku-nav-btn next" id="btnBukuNext" onclick="__changeBukuPage(1);" aria-label="Halaman Selanjutnya">
                <i class="fa-solid fa-chevron-right"></i>
            </button>
        </div>

        <!-- Bottom Thumbnail Strip -->
        <div class="buku-thumbnail-strip" id="bukuThumbStrip">
            <?php for ( $pg = 1; $pg <= 11; $pg++ ) : ?>
                <div class="buku-thumb-item <?php echo ( $pg === 1 ) ? 'active' : ''; ?>" 
                     data-page="<?php echo esc_attr( $pg ); ?>" 
                     onclick="__setBukuPage(<?php echo esc_attr( $pg ); ?>);"
                     role="button"
                     tabindex="0"
                     title="<?php echo esc_attr( 'Halaman ' . $pg ); ?>">
                    <img src="<?php echo esc_url( $pages_base_url . 'page-' . $pg . '.jpg' ); ?>" alt="<?php echo esc_attr( 'Hal ' . $pg ); ?>" loading="lazy" />
                    <span class="thumb-page-badge"><?php echo esc_html( $pg ); ?></span>
                </div>
            <?php endfor; ?>
        </div>

    </div>
</div>

<!-- Scoped Document Download Toast Feedback -->
<div id="csirtDownloadToast" class="csirt-download-toast" role="status" aria-live="polite">
    <div class="csirt-toast-icon"><i class="fa-solid fa-cloud-arrow-down"></i></div>
    <div class="csirt-toast-message">
        <strong id="csirtToastFileName" data-lang-id="Unduh di Portal Resmi BSSN" data-lang-en="Download on Official BSSN Portal">Unduh di Portal Resmi BSSN</strong>
        <span id="csirtToastSubText" data-lang-id="Paket berkas panduan &amp; registrasi dapat diunduh langsung di https://linktr.ee/CSIRT_PM" data-lang-en="Official guides &amp; registration kits can be downloaded at https://linktr.ee/CSIRT_PM">Paket berkas panduan &amp; registrasi dapat diunduh langsung di https://linktr.ee/CSIRT_PM</span>
    </div>
    <a href="https://linktr.ee/CSIRT_PM" target="_blank" rel="noopener noreferrer" class="csirt-toast-action-btn" title="Kunjungi linktr.ee/CSIRT_PM">
        <span data-lang-id="Buka Website" data-lang-en="Open Website">Buka Website</span>
        <i class="fa-solid fa-arrow-up-right-from-square"></i>
    </a>
</div>

<style id="acad-csirt-documents-css">
/* ==========================================================================
   ACAD-CSIRT Documents & Kit Section Styles
   Wireframe Implementation: Left PICTURE (Dossier) | Right Stacked Cards
   Adaptive Dark (#060b13 / #0b1320) & Light (#f8fafc / #ffffff)
   ========================================================================== */

.acad-documents-section {
    position: relative;
    padding: 85px 0;
    background: transparent;
    color: #f1f5f9;
}

html[data-theme="light"] .acad-documents-section {
    color: #0f172a;
}

/* Header Block */
.csirt-docs-header {
    text-align: center;
    max-width: 840px;
    margin: 0 auto 48px auto;
}

.csirt-docs-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 16px;
    background: rgba(249, 115, 22, 0.12);
    border: 1px solid rgba(249, 115, 22, 0.35);
    border-radius: 999px;
    color: #f97316;
    font-size: 0.76rem;
    font-weight: 700;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    margin-bottom: 16px;
}

.csirt-docs-title {
    font-size: 2.15rem;
    font-weight: 800;
    letter-spacing: -0.025em;
    line-height: 1.25;
    margin-bottom: 14px;
    color: #ffffff;
}

html[data-theme="light"] .csirt-docs-title {
    color: #0f172a;
}

.csirt-docs-desc {
    font-size: 1.02rem;
    line-height: 1.65;
    color: #94a3b8;
    margin: 0 auto;
}

html[data-theme="light"] .csirt-docs-desc {
    color: #475569;
}

/* 2-Column Wireframe Grid */
.csirt-docs-wireframe-grid {
    display: grid;
    grid-template-columns: 0.95fr 1.25fr;
    gap: 36px;
    align-items: stretch;
    margin-bottom: 50px;
}

@media (max-width: 991px) {
    .csirt-docs-wireframe-grid {
        grid-template-columns: 1fr;
        gap: 28px;
    }
}

/* Left Column: PICTURE Card */
.csirt-docs-picture-col {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.csirt-docs-picture-card {
    position: relative;
    background: linear-gradient(145deg, #0f172a 0%, #1e293b 100%);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.5);
    display: flex;
    flex-direction: column;
    height: 100%;
    min-height: 520px;
}

html[data-theme="light"] .csirt-docs-picture-card {
    background: linear-gradient(145deg, #ffffff 0%, #f1f5f9 100%);
    border-color: rgba(0, 0, 0, 0.1);
    box-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.1);
}

.csirt-docs-image-wrapper {
    position: relative;
    width: 100%;
    height: 100%;
    min-height: 420px;
    overflow: hidden;
    background: #090e17;
    display: flex;
    align-items: center;
    justify-content: center;
}

.csirt-docs-cover-img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    object-position: center;
    transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.3s ease;
    display: block;
}

.csirt-docs-picture-card:hover .csirt-docs-cover-img {
    transform: scale(1.02);
}

.csirt-picture-glass-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(15, 23, 42, 0.95) 0%, rgba(15, 23, 42, 0.25) 45%, transparent 75%);
    pointer-events: none;
}

html[data-theme="light"] .csirt-picture-glass-overlay {
    background: linear-gradient(to top, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.35) 45%, transparent 75%);
}

.csirt-picture-badge {
    position: absolute;
    top: 20px;
    left: 20px;
    z-index: 2;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 16px;
    background: rgba(15, 23, 42, 0.85);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border: 1px solid rgba(249, 115, 22, 0.45);
    border-radius: 999px;
    color: #fb923c;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
}

/* Picture Action Overlay Buttons */
.csirt-picture-actions-overlay {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 3;
    display: flex;
    flex-direction: column;
    gap: 12px;
    width: 82%;
    max-width: 320px;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.3s ease, transform 0.3s ease;
}

.csirt-docs-picture-card:hover .csirt-picture-actions-overlay {
    opacity: 1;
    pointer-events: auto;
    transform: translate(-50%, -50%) scale(1.02);
}

.btn-csirt-action-primary,
.btn-csirt-action-download {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 13px 20px;
    border-radius: 12px;
    font-size: 0.9rem;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.btn-csirt-action-primary {
    background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
    color: #ffffff;
    border: none;
}

.btn-csirt-action-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(249, 115, 22, 0.45);
}

.btn-csirt-action-download {
    background: rgba(15, 23, 42, 0.9);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #f8fafc;
}

.btn-csirt-action-download:hover {
    background: #0f172a;
    border-color: #38bdf8;
    color: #38bdf8;
    transform: translateY(-2px);
}

.csirt-picture-caption {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    z-index: 2;
    padding: 24px;
    display: flex;
    align-items: center;
    gap: 16px;
}

.csirt-caption-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: rgba(249, 115, 22, 0.18);
    border: 1px solid rgba(249, 115, 22, 0.35);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #f97316;
    font-size: 1.3rem;
    flex-shrink: 0;
}

.csirt-caption-kicker {
    display: block;
    font-size: 0.7rem;
    font-weight: 800;
    letter-spacing: 0.8px;
    color: #fb923c;
    text-transform: uppercase;
    margin-bottom: 2px;
}

.csirt-caption-title {
    font-size: 1.12rem;
    font-weight: 700;
    color: #ffffff;
    line-height: 1.3;
    margin-bottom: 2px;
}

html[data-theme="light"] .csirt-caption-title {
    color: #0f172a;
}

.csirt-caption-sub {
    font-size: 0.82rem;
    color: #cbd5e1;
    margin: 0;
}

html[data-theme="light"] .csirt-caption-sub {
    color: #475569;
}

/* Picture Quick Tabs */
.csirt-picture-quick-tabs {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.quick-tab-btn {
    flex: 1;
    min-width: 110px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 9px 12px;
    background: rgba(15, 23, 42, 0.7);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 10px;
    color: #94a3b8;
    font-size: 0.78rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}

html[data-theme="light"] .quick-tab-btn {
    background: #ffffff;
    border-color: rgba(0, 0, 0, 0.1);
    color: #64748b;
}

.quick-tab-btn:hover {
    color: #f97316;
    border-color: rgba(249, 115, 22, 0.4);
}

.quick-tab-btn.active {
    background: rgba(249, 115, 22, 0.15);
    border-color: #f97316;
    color: #f97316;
}

.csirt-picture-support-note {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 16px 20px;
    background: rgba(15, 23, 42, 0.6);
    border: 1px dashed rgba(255, 255, 255, 0.15);
    border-radius: 14px;
    font-size: 0.84rem;
    line-height: 1.5;
    color: #94a3b8;
}

html[data-theme="light"] .csirt-picture-support-note {
    background: rgba(241, 245, 249, 0.8);
    border-color: rgba(0, 0, 0, 0.15);
    color: #475569;
}

.csirt-picture-support-note i {
    color: #38bdf8;
    font-size: 1.15rem;
    margin-top: 2px;
    flex-shrink: 0;
}

.csirt-picture-support-note strong {
    display: block;
    color: #e2e8f0;
    margin-bottom: 3px;
}

html[data-theme="light"] .csirt-picture-support-note strong {
    color: #0f172a;
}

/* RIGHT COLUMN: DOWNLOADABLE ROWS */
.csirt-docs-download-col {
    display: flex;
    flex-direction: column;
    gap: 14px;
    justify-content: space-between;
}

.csirt-doc-download-row {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 18px 24px;
    background: rgba(15, 23, 42, 0.75);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 16px;
    color: inherit;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
    cursor: pointer;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
}

html[data-theme="light"] .csirt-doc-download-row {
    background: #ffffff;
    border-color: rgba(0, 0, 0, 0.08);
    box-shadow: 0 4px 15px rgba(15, 23, 42, 0.04);
}

.csirt-doc-download-row:hover {
    background: rgba(30, 41, 59, 0.95);
    border-color: rgba(249, 115, 22, 0.5);
    transform: translateY(-2px);
    box-shadow: 0 12px 28px -6px rgba(0, 0, 0, 0.35);
}

html[data-theme="light"] .csirt-doc-download-row:hover {
    background: #ffffff;
    border-color: #f97316;
    box-shadow: 0 12px 28px -6px rgba(249, 115, 22, 0.15);
}

/* Badges (PDF, ZIP, RAR, DOCX) */
.csirt-doc-badge-pill {
    min-width: 68px;
    height: 56px;
    border-radius: 12px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    flex-shrink: 0;
    transition: transform 0.25s ease;
}

.csirt-doc-download-row:hover .csirt-doc-badge-pill {
    transform: scale(1.05);
}

.csirt-badge-format-text {
    font-size: 0.92rem;
    font-weight: 800;
    letter-spacing: 0.5px;
    line-height: 1;
}

.csirt-badge-format-sub {
    font-size: 0.65rem;
    font-weight: 600;
    opacity: 0.85;
    margin-top: 3px;
    line-height: 1;
}

/* Badge Color Themes */
.badge-pdf {
    background: rgba(239, 68, 68, 0.15);
    border: 1.5px solid rgba(239, 68, 68, 0.45);
    color: #ef4444;
}

.badge-zip {
    background: rgba(59, 130, 246, 0.15);
    border: 1.5px solid rgba(59, 130, 246, 0.45);
    color: #3b82f6;
}

.badge-rar {
    background: rgba(168, 85, 247, 0.15);
    border: 1.5px solid rgba(168, 85, 247, 0.45);
    color: #a855f7;
}

.badge-zip-guide {
    background: rgba(16, 185, 129, 0.15);
    border: 1.5px solid rgba(16, 185, 129, 0.45);
    color: #10b981;
}

.badge-docx {
    background: rgba(2, 132, 199, 0.15);
    border: 1.5px solid rgba(2, 132, 199, 0.45);
    color: #38bdf8;
}

/* Content Body */
.csirt-doc-content-body {
    flex: 1;
    min-width: 0;
}

.csirt-doc-issuer-meta {
    margin-bottom: 4px;
}

.csirt-doc-issuer-tag {
    font-size: 0.72rem;
    font-weight: 600;
    color: #94a3b8;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.csirt-doc-issuer-tag i {
    color: #f97316;
    font-size: 0.7rem;
}

html[data-theme="light"] .csirt-doc-issuer-tag {
    color: #64748b;
}

.csirt-doc-row-title {
    font-size: 1.05rem;
    font-weight: 700;
    color: #f8fafc;
    line-height: 1.35;
    margin-bottom: 4px;
    transition: color 0.2s ease;
}

html[data-theme="light"] .csirt-doc-row-title {
    color: #0f172a;
}

.csirt-doc-download-row:hover .csirt-doc-row-title {
    color: #f97316;
}

.csirt-doc-row-desc {
    font-size: 0.82rem;
    color: #64748b;
    line-height: 1.45;
    margin: 0;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

html[data-theme="light"] .csirt-doc-row-desc {
    color: #64748b;
}

/* Buttons Group */
.csirt-doc-btn-group {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}

.csirt-btn-preview-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 14px;
    background: rgba(56, 189, 248, 0.12);
    border: 1px solid rgba(56, 189, 248, 0.35);
    border-radius: 10px;
    color: #38bdf8;
    font-size: 0.82rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
}

.csirt-btn-preview-tag:hover {
    background: #38bdf8;
    color: #0f172a;
    box-shadow: 0 4px 12px rgba(56, 189, 248, 0.3);
}

.csirt-doc-action-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    background: rgba(249, 115, 22, 0.12);
    border: 1px solid rgba(249, 115, 22, 0.35);
    border-radius: 10px;
    color: #f97316;
    font-size: 0.85rem;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.25s ease;
}

.csirt-doc-download-row:hover .csirt-doc-action-btn {
    background: #f97316;
    border-color: #f97316;
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(249, 115, 22, 0.35);
}

.csirt-btn-icon-wrap {
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.2s ease;
}

.csirt-doc-download-row:hover .csirt-btn-icon-wrap {
    transform: translateY(2px);
}

@media (max-width: 640px) {
    .csirt-doc-download-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 14px;
        padding: 16px;
    }
    .csirt-doc-btn-group {
        width: 100%;
        justify-content: space-between;
    }
    .csirt-doc-action-btn {
        flex: 1;
        justify-content: center;
    }
}

/* =========================================================================
   Workflow Guide Accordion Box
   ========================================================================= */
.csirt-workflow-guide-box {
    margin-top: 36px;
    background: rgba(15, 23, 42, 0.7);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 15px 35px -10px rgba(0, 0, 0, 0.4);
}

html[data-theme="light"] .csirt-workflow-guide-box {
    background: #ffffff;
    border-color: rgba(0, 0, 0, 0.1);
    box-shadow: 0 15px 35px -10px rgba(15, 23, 42, 0.06);
}

.csirt-workflow-header-toggle {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 22px 28px;
    cursor: pointer;
    background: rgba(255, 255, 255, 0.02);
    border-bottom: 1px solid rgba(255, 255, 255, 0.06);
    transition: background 0.2s ease;
    user-select: none;
}

html[data-theme="light"] .csirt-workflow-header-toggle {
    background: #f8fafc;
    border-bottom-color: rgba(0, 0, 0, 0.06);
}

.csirt-workflow-header-toggle:hover {
    background: rgba(255, 255, 255, 0.04);
}

html[data-theme="light"] .csirt-workflow-header-toggle:hover {
    background: #f1f5f9;
}

.csirt-wf-title-group {
    display: flex;
    align-items: center;
    gap: 16px;
}

.csirt-wf-icon-badge {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: rgba(56, 189, 248, 0.12);
    border: 1px solid rgba(56, 189, 248, 0.35);
    color: #38bdf8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.csirt-wf-kicker {
    display: block;
    font-size: 0.7rem;
    font-weight: 800;
    letter-spacing: 0.8px;
    color: #38bdf8;
    margin-bottom: 2px;
}

.csirt-wf-title {
    font-size: 1.15rem;
    font-weight: 700;
    color: #ffffff;
    margin: 0;
    line-height: 1.35;
}

html[data-theme="light"] .csirt-wf-title {
    color: #0f172a;
}

.csirt-wf-toggle-indicator {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.85rem;
    font-weight: 600;
    color: #94a3b8;
}

.csirt-wf-toggle-indicator i {
    transition: transform 0.3s ease;
}

.csirt-workflow-guide-box.collapsed .csirt-wf-toggle-indicator i {
    transform: rotate(180deg);
}

.csirt-workflow-body {
    padding: 30px;
}

.csirt-workflow-guide-box.collapsed .csirt-workflow-body {
    display: none;
}

/* Infographic Showcase Card */
.csirt-infographic-showcase-card {
    display: grid;
    grid-template-columns: 1.2fr 0.8fr;
    gap: 24px;
    padding: 24px;
    background: linear-gradient(135deg, rgba(30, 41, 59, 0.6) 0%, rgba(15, 23, 42, 0.8) 100%);
    border: 1px solid rgba(249, 115, 22, 0.3);
    border-radius: 16px;
    margin-bottom: 30px;
    align-items: center;
}

html[data-theme="light"] .csirt-infographic-showcase-card {
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    border-color: rgba(249, 115, 22, 0.25);
}

@media (max-width: 768px) {
    .csirt-infographic-showcase-card {
        grid-template-columns: 1fr;
    }
}

.csirt-badge-official {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    background: rgba(249, 115, 22, 0.15);
    border-radius: 6px;
    color: #f97316;
    font-size: 0.72rem;
    font-weight: 700;
    margin-bottom: 8px;
}

.csirt-info-showcase-text h4 {
    font-size: 1.25rem;
    font-weight: 800;
    color: #f8fafc;
    margin-bottom: 8px;
}

html[data-theme="light"] .csirt-info-showcase-text h4 {
    color: #0f172a;
}

.csirt-info-showcase-text p {
    font-size: 0.88rem;
    color: #94a3b8;
    line-height: 1.55;
    margin-bottom: 16px;
}

html[data-theme="light"] .csirt-info-showcase-text p {
    color: #64748b;
}

.btn-view-infographic {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    background: #f97316;
    color: #ffffff;
    border: none;
    border-radius: 10px;
    font-size: 0.85rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-view-infographic:hover {
    background: #ea580c;
    transform: translateY(-2px);
    box-shadow: 0 4px 14px rgba(249, 115, 22, 0.4);
}

.csirt-info-showcase-thumb {
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    cursor: pointer;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    max-height: 240px;
}

.csirt-info-showcase-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.3s ease;
}

.csirt-info-showcase-thumb:hover img {
    transform: scale(1.04);
}

.info-thumb-zoom-overlay {
    position: absolute;
    inset: 0;
    background: rgba(15, 23, 42, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-size: 1.5rem;
    opacity: 0;
    transition: opacity 0.2s ease;
}

.csirt-info-showcase-thumb:hover .info-thumb-zoom-overlay {
    opacity: 1;
}

/* Timeline Layout */
.csirt-steps-timeline {
    display: flex;
    flex-direction: column;
    gap: 22px;
}

.csirt-step-item {
    display: flex;
    gap: 20px;
    position: relative;
}

.csirt-step-marker {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex-shrink: 0;
    width: 38px;
}

.csirt-step-num {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: rgba(30, 41, 59, 0.9);
    border: 2px solid rgba(255, 255, 255, 0.15);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
    font-weight: 800;
    color: #f8fafc;
    z-index: 2;
}

html[data-theme="light"] .csirt-step-num {
    background: #f1f5f9;
    border-color: rgba(0, 0, 0, 0.15);
    color: #0f172a;
}

.csirt-step-item.highlight-step .csirt-step-num {
    background: rgba(249, 115, 22, 0.2);
    border-color: #f97316;
    color: #f97316;
}

.csirt-step-item.success-step .csirt-step-num {
    background: rgba(16, 185, 129, 0.2);
    border-color: #10b981;
    color: #10b981;
    font-size: 1rem;
}

.csirt-step-line {
    width: 2px;
    flex: 1;
    background: rgba(255, 255, 255, 0.1);
    margin-top: 6px;
    margin-bottom: -16px;
}

html[data-theme="light"] .csirt-step-line {
    background: rgba(0, 0, 0, 0.1);
}

.csirt-step-item:last-child .csirt-step-line {
    display: none;
}

.csirt-step-content {
    flex: 1;
    padding-bottom: 8px;
}

.csirt-step-heading {
    font-size: 1.05rem;
    font-weight: 700;
    color: #f8fafc;
    margin-bottom: 6px;
}

html[data-theme="light"] .csirt-step-heading {
    color: #0f172a;
}

.csirt-step-desc {
    font-size: 0.9rem;
    color: #94a3b8;
    line-height: 1.6;
    margin-bottom: 12px;
}

html[data-theme="light"] .csirt-step-desc {
    color: #475569;
}

.csirt-highlight-link {
    color: #38bdf8;
    text-decoration: underline;
    font-weight: 600;
}

/* Step 4 BSSN Contact Card */
.csirt-step-contact-card {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 14px 18px;
    background: rgba(249, 115, 22, 0.08);
    border: 1px solid rgba(249, 115, 22, 0.25);
    border-radius: 12px;
    margin: 12px 0;
}

html[data-theme="light"] .csirt-step-contact-card {
    background: rgba(249, 115, 22, 0.05);
}

.csirt-contact-card-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: #f97316;
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    flex-shrink: 0;
}

.csirt-contact-card-info {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
    font-size: 0.9rem;
    color: #f1f5f9;
}

html[data-theme="light"] .csirt-contact-card-info {
    color: #0f172a;
}

.csirt-email-official-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 14px;
    background: rgba(249, 115, 22, 0.18);
    border: 1px solid rgba(249, 115, 22, 0.45);
    color: #fb923c !important;
    border-radius: 999px;
    font-size: 0.85rem;
    font-weight: 700;
    font-family: monospace;
    text-decoration: none;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    transition: all 0.2s ease;
}

.csirt-email-official-pill:hover {
    background: #f97316;
    color: #ffffff !important;
    border-color: #f97316;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(249, 115, 22, 0.35);
}

.csirt-email-cc-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.12);
    color: #cbd5e1;
    border-radius: 999px;
    font-size: 0.82rem;
    font-weight: 600;
    font-family: monospace;
}

html[data-theme="light"] .csirt-email-cc-pill {
    background: rgba(0, 0, 0, 0.05);
    border-color: rgba(0, 0, 0, 0.1);
    color: #475569;
}

.csirt-step-attachment-list {
    margin-top: 10px;
    padding: 14px 18px;
    background: rgba(0, 0, 0, 0.25);
    border-radius: 12px;
    font-size: 0.86rem;
}

html[data-theme="light"] .csirt-step-attachment-list {
    background: rgba(0, 0, 0, 0.04);
}

.csirt-att-label {
    display: block;
    font-weight: 700;
    color: #e2e8f0;
    margin-bottom: 8px;
}

html[data-theme="light"] .csirt-att-label {
    color: #1e293b;
}

.csirt-step-attachment-list ul {
    list-style: none;
    padding: 0;
    margin: 0;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 8px;
}

.csirt-step-attachment-list li {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #cbd5e1;
    font-size: 0.83rem;
}

html[data-theme="light"] .csirt-step-attachment-list li {
    color: #475569;
}

.csirt-step-attachment-list li i {
    color: #f97316;
}

/* =========================================================================
   Interactive 11-Page Reader Modal Styles
   ========================================================================= */
.buku-modal-backdrop {
    position: fixed;
    inset: 0;
    z-index: 2147483640 !important;
    background: rgba(6, 11, 19, 0.92);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.3s ease;
}

.buku-modal-backdrop.open {
    opacity: 1;
    pointer-events: auto;
}

.buku-modal-container {
    position: relative !important;
    z-index: 2147483645 !important;
    width: 100%;
    max-width: 960px;
    height: 92vh;
    max-height: 950px;
    background: #0b1320;
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 20px;
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.6);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

html[data-theme="light"] .buku-modal-container {
    background: #ffffff;
    border-color: rgba(0, 0, 0, 0.12);
    box-shadow: 0 25px 60px rgba(15, 23, 42, 0.2);
}

/* Modal Header */
.buku-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 24px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    background: rgba(15, 23, 42, 0.95);
    flex-shrink: 0;
}

html[data-theme="light"] .buku-modal-header {
    background: #f8fafc;
    border-bottom-color: rgba(0, 0, 0, 0.08);
}

.buku-modal-title-group {
    display: flex;
    align-items: center;
    gap: 14px;
}

.buku-modal-title-group i {
    font-size: 1.5rem;
    color: #f97316;
}

.buku-modal-heading {
    font-size: 1.1rem;
    font-weight: 800;
    color: #f8fafc;
    margin: 0;
}

html[data-theme="light"] .buku-modal-heading {
    color: #0f172a;
}

.buku-modal-sub {
    font-size: 0.76rem;
    color: #94a3b8;
}

html[data-theme="light"] .buku-modal-sub {
    color: #64748b;
}

.buku-modal-header-actions {
    display: flex;
    align-items: center;
    gap: 14px;
}

.buku-page-counter {
    font-size: 0.85rem;
    color: #94a3b8;
    background: rgba(255, 255, 255, 0.06);
    padding: 5px 12px;
    border-radius: 8px;
}

html[data-theme="light"] .buku-page-counter {
    background: rgba(0, 0, 0, 0.05);
    color: #475569;
}

.btn-buku-modal-dl {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 14px;
    background: #f97316;
    color: #ffffff !important;
    border-radius: 8px;
    font-size: 0.82rem;
    font-weight: 700;
    text-decoration: none;
    transition: background 0.2s ease;
}

.btn-buku-modal-dl:hover {
    background: #ea580c;
}

.btn-buku-modal-close {
    background: transparent;
    border: none;
    color: #94a3b8;
    font-size: 1.3rem;
    cursor: pointer;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    transition: all 0.2s ease;
}

.btn-buku-modal-close:hover {
    background: rgba(239, 68, 68, 0.15);
    color: #ef4444;
}

/* Quick Jump Bar */
.buku-quick-jump-bar {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 8px 24px;
    background: rgba(0, 0, 0, 0.35);
    border-bottom: 1px solid rgba(255, 255, 255, 0.06);
    overflow-x: auto;
    flex-shrink: 0;
}

html[data-theme="light"] .buku-quick-jump-bar {
    background: #f1f5f9;
    border-bottom-color: rgba(0, 0, 0, 0.06);
}

.jump-label {
    font-size: 0.74rem;
    font-weight: 700;
    color: #94a3b8;
    white-space: nowrap;
    margin-right: 4px;
}

.jump-btn {
    padding: 4px 10px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 6px;
    color: #cbd5e1;
    font-size: 0.75rem;
    font-weight: 600;
    white-space: nowrap;
    cursor: pointer;
    transition: all 0.15s ease;
}

html[data-theme="light"] .jump-btn {
    background: #ffffff;
    border-color: rgba(0, 0, 0, 0.1);
    color: #475569;
}

.jump-btn:hover {
    background: rgba(249, 115, 22, 0.15);
    border-color: #f97316;
    color: #f97316;
}

.jump-btn.highlight-jump {
    background: rgba(249, 115, 22, 0.2);
    border-color: #f97316;
    color: #fb923c;
    font-weight: 700;
}

/* Viewer Body */
.buku-modal-body {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 18px;
    position: relative;
    overflow: hidden;
    background: #070c14;
}

html[data-theme="light"] .buku-modal-body {
    background: #e2e8f0;
}

.buku-page-viewport {
    flex: 1;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: auto;
    padding: 8px;
}

.buku-active-page-img {
    max-height: 100%;
    max-width: 100%;
    object-fit: contain;
    border-radius: 6px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    transition: opacity 0.2s ease, transform 0.2s ease;
}

.buku-nav-btn {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: rgba(15, 23, 42, 0.85);
    border: 1px solid rgba(255, 255, 255, 0.15);
    color: #f8fafc;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    cursor: pointer;
    z-index: 5;
    flex-shrink: 0;
    transition: all 0.2s ease;
}

html[data-theme="light"] .buku-nav-btn {
    background: #ffffff;
    border-color: rgba(0, 0, 0, 0.15);
    color: #0f172a;
}

.buku-nav-btn:hover {
    background: #f97316;
    border-color: #f97316;
    color: #ffffff;
    transform: scale(1.08);
}

/* Thumbnail Strip */
.buku-thumbnail-strip {
    display: flex;
    gap: 8px;
    padding: 12px 20px;
    background: rgba(15, 23, 42, 0.95);
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    overflow-x: auto;
    flex-shrink: 0;
}

html[data-theme="light"] .buku-thumbnail-strip {
    background: #f8fafc;
    border-top-color: rgba(0, 0, 0, 0.08);
}

.buku-thumb-item {
    position: relative;
    width: 60px;
    height: 80px;
    border-radius: 6px;
    overflow: hidden;
    cursor: pointer;
    flex-shrink: 0;
    border: 2px solid transparent;
    opacity: 0.65;
    transition: all 0.2s ease;
}

.buku-thumb-item:hover {
    opacity: 0.95;
    transform: translateY(-2px);
}

.buku-thumb-item.active {
    opacity: 1;
    border-color: #f97316;
    box-shadow: 0 0 12px rgba(249, 115, 22, 0.5);
}

.buku-thumb-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.thumb-page-badge {
    position: absolute;
    bottom: 2px;
    right: 2px;
    background: rgba(0, 0, 0, 0.75);
    color: #ffffff;
    font-size: 0.65rem;
    font-weight: 800;
    padding: 1px 4px;
    border-radius: 3px;
}

/* Toast Download Notification */
.csirt-download-toast {
    position: fixed;
    bottom: 30px;
    right: 30px;
    z-index: 9999999;
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px 20px;
    background: #0f172a;
    border: 1px solid rgba(16, 185, 129, 0.5);
    border-radius: 12px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.45);
    color: #f8fafc;
    transform: translateY(100px);
    opacity: 0;
    pointer-events: none;
    transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
}

.csirt-download-toast.show {
    transform: translateY(0);
    opacity: 1;
    pointer-events: auto;
}

.csirt-toast-icon {
    font-size: 1.4rem;
    color: #10b981;
}

.csirt-toast-message strong {
    display: block;
    font-size: 0.88rem;
    color: #ffffff;
}

.csirt-toast-message span {
    font-size: 0.78rem;
    color: #94a3b8;
}

/* =========================================================================
   Temporarily Disabled Download States (Polite Muted Styling)
   ========================================================================= */
.csirt-doc-download-row.csirt-row-disabled {
    cursor: default !important;
}
.csirt-doc-download-row.csirt-row-disabled:hover {
    border-color: rgba(255, 255, 255, 0.12) !important;
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25) !important;
    transform: none !important;
}
html[data-theme="light"] .csirt-doc-download-row.csirt-row-disabled:hover {
    border-color: rgba(15, 23, 42, 0.12) !important;
    box-shadow: 0 4px 18px rgba(15, 23, 42, 0.06) !important;
    transform: none !important;
}

.csirt-doc-action-btn.csirt-btn-disabled {
    background: rgba(148, 163, 184, 0.10) !important;
    border-color: rgba(148, 163, 184, 0.25) !important;
    color: #94A3B8 !important;
    cursor: not-allowed !important;
    box-shadow: none !important;
    transform: none !important;
}
.csirt-doc-download-row:hover .csirt-doc-action-btn.csirt-btn-disabled {
    background: rgba(148, 163, 184, 0.16) !important;
    border-color: rgba(148, 163, 184, 0.32) !important;
    color: #94A3B8 !important;
    box-shadow: none !important;
    transform: none !important;
}
html[data-theme="light"] .csirt-doc-action-btn.csirt-btn-disabled {
    background: rgba(100, 116, 139, 0.08) !important;
    border-color: rgba(100, 116, 139, 0.20) !important;
    color: #64748B !important;
}
html[data-theme="light"] .csirt-doc-download-row:hover .csirt-doc-action-btn.csirt-btn-disabled {
    background: rgba(100, 116, 139, 0.12) !important;
    border-color: rgba(100, 116, 139, 0.28) !important;
    color: #475569 !important;
}

.btn-csirt-action-download.btn-csirt-disabled {
    background: rgba(15, 23, 42, 0.65) !important;
    border-color: rgba(255, 255, 255, 0.12) !important;
    color: #94A3B8 !important;
    cursor: not-allowed !important;
    box-shadow: none !important;
    transform: none !important;
}
html[data-theme="light"] .btn-csirt-action-download.btn-csirt-disabled {
    background: rgba(241, 245, 249, 0.85) !important;
    border-color: rgba(15, 23, 42, 0.12) !important;
    color: #64748B !important;
}

.btn-buku-modal-dl.btn-buku-modal-disabled {
    background: rgba(148, 163, 184, 0.12) !important;
    border-color: rgba(148, 163, 184, 0.25) !important;
    color: #94A3B8 !important;
    cursor: not-allowed !important;
    box-shadow: none !important;
    transform: none !important;
}


/* Ensure floating navbar is completely hidden and non-interactive when modal reader is open */
body.buku-modal-open .acad-island-navbar,
body.buku-modal-open #acadFloatingNavbar,
body.buku-modal-open .acad-top-promo-banner,
body.buku-modal-open .reader-island-navbar,
html.buku-modal-open .acad-island-navbar,
html.buku-modal-open #acadFloatingNavbar,
html.buku-modal-open .acad-top-promo-banner,
html.buku-modal-open .reader-island-navbar,
body.modal-open .acad-island-navbar,
body.modal-open #acadFloatingNavbar,
body.modal-open .acad-top-promo-banner,
body.modal-open .reader-island-navbar,
html.modal-open .acad-island-navbar,
html.modal-open #acadFloatingNavbar,
html.modal-open .acad-top-promo-banner,
html.modal-open .reader-island-navbar {
    opacity: 0 !important;
    visibility: hidden !important;
    pointer-events: none !important;
    z-index: -1 !important;
    transition: opacity 0.2s ease, visibility 0.2s ease;
}


/* ==========================================================================
   Prominent Redirect to Official CSIRT-PM Portal (linktr.ee/CSIRT_PM)
   ========================================================================== */
.csirt-portal-redirect-card {
    margin-top: 10px;
    border-radius: 18px;
    background: linear-gradient(135deg, rgba(224, 99, 65, 0.14) 0%, rgba(15, 23, 42, 0.92) 100%);
    border: 1.5px solid rgba(224, 99, 65, 0.45);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35), 0 0 25px rgba(224, 99, 65, 0.1);
    transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
    overflow: hidden;
}

html[data-theme="light"] .csirt-portal-redirect-card {
    background: linear-gradient(135deg, #FFF7ED 0%, #FFFFFF 100%);
    border-color: rgba(224, 99, 65, 0.35);
    box-shadow: 0 8px 24px rgba(224, 99, 65, 0.08), 0 2px 8px rgba(0, 0, 0, 0.04);
}

.csirt-portal-redirect-card:hover {
    transform: translateY(-3px);
    border-color: #E06341;
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.45), 0 0 35px rgba(224, 99, 65, 0.25);
}

html[data-theme="light"] .csirt-portal-redirect-card:hover {
    box-shadow: 0 14px 32px rgba(224, 99, 65, 0.18);
}

.csirt-portal-redirect-btn {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 22px 26px;
    text-decoration: none !important;
    color: inherit;
    width: 100%;
}

.portal-btn-icon-col {
    flex-shrink: 0;
}

.portal-link-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    background: linear-gradient(135deg, #E06341 0%, #F59E0B 100%);
    color: #FFFFFF;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    box-shadow: 0 6px 18px rgba(224, 99, 65, 0.35);
    transition: transform 0.3s ease;
}

.csirt-portal-redirect-card:hover .portal-link-icon {
    transform: scale(1.08) rotate(5deg);
}

.portal-btn-content-col {
    flex-grow: 1;
    min-width: 0;
}

.portal-btn-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-family: var(--font-mono, monospace);
    font-size: 0.72rem;
    font-weight: 700;
    color: #E06341;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    margin-bottom: 4px;
}

.portal-btn-title {
    font-family: var(--font-heading, 'Outfit', sans-serif);
    font-size: 1.15rem;
    font-weight: 700;
    color: #FFFFFF;
    margin: 0 0 5px;
    line-height: 1.3;
}

html[data-theme="light"] .portal-btn-title {
    color: #0F172A;
}

.portal-btn-desc {
    font-size: 0.86rem;
    color: #94A3B8;
    line-height: 1.5;
    margin: 0;
}

html[data-theme="light"] .portal-btn-desc {
    color: #64748B;
}

.portal-btn-action-col {
    flex-shrink: 0;
}

.portal-action-pill {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 10px 20px;
    border-radius: 999px;
    background: linear-gradient(135deg, #E06341 0%, #F59E0B 100%);
    color: #FFFFFF;
    font-family: var(--font-heading, 'Outfit', sans-serif);
    font-size: 0.88rem;
    font-weight: 700;
    letter-spacing: 0.02em;
    box-shadow: 0 4px 14px rgba(224, 99, 65, 0.35);
    transition: all 0.25s ease;
}

.csirt-portal-redirect-card:hover .portal-action-pill {
    transform: translateX(4px);
    box-shadow: 0 6px 20px rgba(224, 99, 65, 0.5);
}

.portal-action-pill i {
    font-size: 0.85rem;
    transition: transform 0.25s ease;
}

.csirt-portal-redirect-card:hover .portal-action-pill i {
    transform: translateX(3px);
}

/* Picture Card Action Portal Button */
.btn-csirt-action-portal {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 999px;
    background: rgba(224, 99, 65, 0.95);
    color: #FFFFFF !important;
    font-family: var(--font-heading, sans-serif);
    font-size: 0.85rem;
    font-weight: 700;
    text-decoration: none !important;
    backdrop-filter: blur(8px);
    transition: all 0.25s ease;
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 4px 15px rgba(224, 99, 65, 0.4);
}
.btn-csirt-action-portal:hover {
    background: #E06341;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(224, 99, 65, 0.6);
}

/* Toast Action Button */
.csirt-toast-action-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    background: #E06341;
    color: #FFFFFF !important;
    border-radius: 8px;
    font-size: 0.82rem;
    font-weight: 700;
    text-decoration: none !important;
    margin-left: 12px;
    flex-shrink: 0;
    transition: background 0.2s ease;
}
.csirt-toast-action-btn:hover {
    background: #F59E0B;
}

/* QR Code Preview Styling inside Picture Card */
.csirt-docs-picture-card.viewing-qr .csirt-docs-image-wrapper {
    cursor: pointer;
    background: #090e17;
}
.csirt-docs-picture-card.viewing-qr .csirt-docs-cover-img {
    background: #FFFFFF;
    padding: 20px;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.45);
    max-height: 380px;
    max-width: 380px;
    margin: auto;
}
html[data-theme="light"] .csirt-docs-picture-card.viewing-qr .csirt-docs-cover-img {
    background: #FFFFFF;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    border: 1px solid #E2E8F0;
}

@media (max-width: 768px) {
    .csirt-portal-redirect-btn {
        flex-direction: column;
        align-items: flex-start;
        gap: 14px;
        padding: 18px 18px;
    }
    .portal-btn-action-col {
        width: 100%;
    }
    .portal-action-pill {
        width: 100%;
        justify-content: center;
    }
}

</style>

<script>
// Global variables for Interactive 11-page Reader Modal
var __bukuTotalPages = 11;
var __bukuCurrentPage = 1;
var __bukuPagesBase = "<?php echo esc_js( $pages_base_url ); ?>";
var __bukuToastTimeout = null;

var __bukuImageSources = {
    'cover': "<?php echo esc_js( $img_cover_url ); ?>",
    'infografis': "<?php echo esc_js( $img_info_url ); ?>",
    'qr': "<?php echo esc_js( $img_qr_url ); ?>"
};

function __switchPicturePreview(key, btnElem) {
    var img = document.getElementById("csirtMainCoverImg");
    var card = document.getElementById("csirtPictureCard");
    var captionKicker = card ? card.querySelector(".csirt-caption-kicker") : null;
    var captionTitle = card ? card.querySelector(".csirt-caption-title") : null;
    var captionSub = card ? card.querySelector(".csirt-caption-sub") : null;
    var isEn = (document.documentElement.getAttribute("data-lang") || localStorage.getItem("acad_lang") || "id") === "en";

    if (img && __bukuImageSources[key]) {
        img.style.opacity = "0.2";
        setTimeout(function() {
            img.src = __bukuImageSources[key];
            if (key === 'qr') {
                if (card) card.classList.add("viewing-qr");
                if (captionKicker) captionKicker.textContent = isEn ? "OFFICIAL QR CODE KIT" : "QR CODE RESMI BSSN RI";
                if (captionTitle) captionTitle.textContent = isEn ? "Document Download Hub (s.id/infoCSIRT)" : "Akses Berkas Resmi (s.id/infoCSIRT)";
                if (captionSub) captionSub.textContent = isEn ? "Direct redirect: https://linktr.ee/CSIRT_PM" : "Tautan Langsung: https://linktr.ee/CSIRT_PM";
            } else if (key === 'infografis') {
                if (card) card.classList.remove("viewing-qr");
                if (captionKicker) captionKicker.textContent = isEn ? "REGISTRATION INFOGRAPHIC" : "INFOGRAFIS ALUR PENDAFTARAN";
                if (captionTitle) captionTitle.textContent = isEn ? "TTIS BSSN Registration Flow (Page 8)" : "Alur Registrasi TTIS BSSN (Hal. 8)";
                if (captionSub) captionSub.textContent = isEn ? "Official workflow stages for university CSIRT" : "Tahapan pendaftaran resmi CSIRT perguruan tinggi";
            } else {
                if (card) card.classList.remove("viewing-qr");
                if (captionKicker) captionKicker.textContent = isEn ? "OFFICIAL BSSN 2025 DOCUMENT" : "DOKUMEN RESMI BSSN 2025";
                if (captionTitle) captionTitle.textContent = isEn ? "Campus TTIS Formation Guidebook" : "Panduan Pembentukan TTIS Perguruan Tinggi";
                if (captionSub) captionSub.textContent = isEn ? "Directorate of Cyber and Crypto Security for Human Development" : "Direktorat Keamanan Siber dan Sandi Pembangunan Manusia";
            }
            img.style.opacity = "1";
        }, 150);
    }
    var tabs = document.querySelectorAll(".quick-tab-btn");
    tabs.forEach(function(t) { t.classList.remove("active"); });
    if (btnElem) {
        btnElem.classList.add("active");
    }
}

function __openBukuModal(pageIndex) {
    var modal = document.getElementById("bukuPanduanModal");
    if (!modal) return;
    modal.classList.add("open");
    document.body.style.overflow = "hidden";
    document.body.classList.add("modal-open", "buku-modal-open");
    document.documentElement.classList.add("modal-open", "buku-modal-open");
    __setBukuPage(pageIndex || 1);
}

function __closeBukuModal() {
    var modal = document.getElementById("bukuPanduanModal");
    if (!modal) return;
    modal.classList.remove("open");
    document.body.style.overflow = "";
    document.body.classList.remove("modal-open", "buku-modal-open");
    document.documentElement.classList.remove("modal-open", "buku-modal-open");
}

function __setBukuPage(pg) {
    if (pg < 1) pg = 1;
    if (pg > __bukuTotalPages) pg = __bukuTotalPages;
    __bukuCurrentPage = pg;

    var numEl = document.getElementById("bukuCurrentPageNum");
    if (numEl) numEl.textContent = pg;

    var img = document.getElementById("bukuPageDisplayImg");
    if (img) {
        img.style.opacity = "0.3";
        setTimeout(function() {
            img.src = __bukuPagesBase + "page-" + pg + ".jpg";
            img.style.opacity = "1";
        }, 120);
    }

    // Update active thumb
    var thumbs = document.querySelectorAll(".buku-thumb-item");
    thumbs.forEach(function(th) {
        var p = parseInt(th.getAttribute("data-page"), 10);
        if (p === pg) {
            th.classList.add("active");
            th.scrollIntoView({ behavior: "smooth", block: "nearest", inline: "center" });
        } else {
            th.classList.remove("active");
        }
    });
}

function __changeBukuPage(delta) {
    __setBukuPage(__bukuCurrentPage + delta);
}

function __triggerDownload(rowElem) {
    var toast = document.getElementById("csirtDownloadToast");
    var toastName = document.getElementById("csirtToastFileName");
    var toastSub = document.getElementById("csirtToastSubText");
    var isEn = (document.documentElement.getAttribute("data-lang") || localStorage.getItem("acad_lang") || "id") === "en";

    if (toast && toastName) {
        toastName.textContent = isEn ? "Download on Official BSSN Portal" : "Unduh di Portal Resmi BSSN";
        if (toastSub) {
            toastSub.textContent = isEn ? "All official guidebooks & registration kits can be downloaded at https://linktr.ee/CSIRT_PM" : "Paket berkas panduan & registrasi dapat diunduh langsung di https://linktr.ee/CSIRT_PM";
        }
        var toastIcon = toast.querySelector(".csirt-toast-icon i");
        if (toastIcon) {
            toastIcon.className = "fa-solid fa-cloud-arrow-down";
        }
        toast.classList.add("show");
        clearTimeout(__bukuToastTimeout);
        __bukuToastTimeout = setTimeout(function() {
            toast.classList.remove("show");
        }, 6000);
    }
}

document.addEventListener("DOMContentLoaded", function() {
    // Accordion toggle with reactive language support
    var toggleBtn = document.getElementById("csirtWorkflowToggle");
    var guideBox = toggleBtn ? toggleBtn.closest(".csirt-workflow-guide-box") : null;
    var toggleLabel = toggleBtn ? toggleBtn.querySelector(".csirt-wf-toggle-label") : null;

    var getActiveLang = function() {
        return document.documentElement.getAttribute("data-lang") || 
               (typeof localStorage !== "undefined" && localStorage.getItem("acad_lang")) || 
               document.documentElement.lang || 
               "id";
    };

    function updateToggleLabel() {
        if (!toggleLabel || !guideBox) return;
        var isCollapsed = guideBox.classList.contains("collapsed");
        var activeLang = getActiveLang();
        var isEn = (activeLang === "en");
        
        if (isCollapsed) {
            toggleLabel.textContent = isEn ? "View Guide" : "Buka Panduan";
            toggleLabel.setAttribute("data-lang-id", "Buka Panduan");
            toggleLabel.setAttribute("data-lang-en", "View Guide");
        } else {
            toggleLabel.textContent = isEn ? "Collapse Guide" : "Tutup Panduan";
            toggleLabel.setAttribute("data-lang-id", "Tutup Panduan");
            toggleLabel.setAttribute("data-lang-en", "Collapse Guide");
        }
    }

    if (toggleBtn && guideBox) {
        toggleBtn.addEventListener("click", function() {
            guideBox.classList.toggle("collapsed");
            var isCollapsed = guideBox.classList.contains("collapsed");
            toggleBtn.setAttribute("aria-expanded", isCollapsed ? "false" : "true");
            updateToggleLabel();
        });
    }

    // Initialize toggle label according to active language immediately
    updateToggleLabel();

    // Listen to global language change event
    window.addEventListener("acadLanguageChanged", function(e) {
        updateToggleLabel();
    });

    // Keyboard navigation for reader modal
    document.addEventListener("keydown", function(e) {
        var modal = document.getElementById("bukuPanduanModal");
        if (modal && modal.classList.contains("open")) {
            if (e.key === "Escape") {
                __closeBukuModal();
            } else if (e.key === "ArrowLeft") {
                __changeBukuPage(-1);
            } else if (e.key === "ArrowRight") {
                __changeBukuPage(1);
            }
        }
    });

    // Close modal on backdrop click outside container
    var modalBackdrop = document.getElementById("bukuPanduanModal");
    if (modalBackdrop) {
        modalBackdrop.addEventListener("click", function(e) {
            if (e.target === modalBackdrop) {
                __closeBukuModal();
            }
        });
    }

    // Direct redirect on picture card click when viewing QR
    var imgWrapper = document.querySelector(".csirt-docs-image-wrapper");
    if (imgWrapper) {
        imgWrapper.addEventListener("click", function() {
            var card = document.getElementById("csirtPictureCard");
            if (card && card.classList.contains("viewing-qr")) {
                window.open("https://linktr.ee/CSIRT_PM", "_blank");
            }
        });
    }
});
</script>
