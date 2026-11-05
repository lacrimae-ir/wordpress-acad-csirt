import json
import re

from campus_master_data import campuses_data
from campus_master_data import get_campus_meta

print(f"Loaded {len(campuses_data)} campuses for directory rebuild.")

# 1. Generate clean, balanced cards
cards_html_list = []
for c in campuses_data:
    cid = c['id']
    name = c['name']
    csirt = c['csirtName']
    type_attr = c['type']
    region_attr = c['region']
    status_attr = c['status']
    logo_file = c['logo_file']
    web = c['web']
    meta = get_campus_meta(c)
    
    is_active = (status_attr == 'active')
    status_class = "status-active" if is_active else "status-dev"
    status_icon = "fa-circle-check" if is_active else "fa-hourglass-half"
    status_text_id = "Aktif (STR BSSN)" if is_active else "Proses TTIS (Belum STR)"
    status_text_en = "Active (BSSN STR)" if is_active else "TTIS In-Progress (No STR)"
    
    # Concise 3-4 service tags
    if is_active:
        tags_list = ["Incident Response", "Koordinasi Insiden", "Pemantauan Siber", "Edukasi Siber"]
        status_val_display = "STR Terdaftar Resmi BSSN"
        active_class = "cp-status-active"
        active_icon = "fa-circle-check"
        active_label = "Aktif"
    else:
        tags_list = ["Pengamanan Internal", "Persiapan TTIS", "Sosialisasi Siber", "Asistensi BSSN"]
        status_val_display = "Proses Pembentukan TTIS"
        active_class = "cp-status-dev"
        active_icon = "fa-hourglass-half"
        active_label = "Tahap Registrasi"
        
    tags_html = ''.join([f'<span class="cp-svc-tag">{svc}</span>' for svc in tags_list])
    
    if web and web != '-':
        clean_url = web.replace('https://', '').replace('http://', '').rstrip('/')
        link_html = f'<a href="{web}" target="_blank" rel="noopener noreferrer" class="cp-csirt-link" onclick="event.stopPropagation();">{clean_url} <i class="fa-solid fa-arrow-up-right-from-square"></i></a>'
    else:
        link_html = '<span class="cp-csirt-pending" style="color: #94A3B8; font-size: 0.82rem;">- (Belum Memiliki Portal CSIRT)</span>'
        
    card = f'''                <!-- {name} -->
                <div class="campus-card clickable-campus-card" onclick="openCampusModal('{cid}')" data-campus-id="{cid}" data-type="{type_attr}" data-region="{region_attr}" data-status="{status_attr}" role="button" tabindex="0" title="Klik untuk melihat profil resmi {csirt}">
                    <div class="campus-card-inner">
                        <div class="campus-top">
                            <div class="campus-univ-logo-wrap">
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/{logo_file}?v=20261105_v3" alt="Logo {name}" class="campus-univ-logo" loading="lazy" />
                            </div>
                            <span class="campus-status-pill {status_class}" data-lang-id="{status_text_id}" data-lang-en="{status_text_en}"><i class="fa-solid {status_icon}"></i> {status_text_id}</span>
                        </div>
                        <h4 class="campus-name" title="{name}">{name}</h4>
                        
                        <!-- 4 Structured Points: Capabilities | Status | Active | Link CSIRT -->
                        <div class="campus-points-box">
                            <div class="campus-point-row cp-services-row">
                                <span class="cp-label"><i class="fa-solid fa-layer-group"></i> Capabilities:</span>
                                <div class="cp-services-list">
                                    {tags_html}
                                </div>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-certificate"></i> Status:</span>
                                <span class="cp-val">{status_val_display}</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-signal"></i> Active:</span>
                                <span class="cp-val {active_class}"><i class="fa-solid {active_icon}"></i> {active_label}</span>
                            </div>
                            <div class="campus-point-row">
                                <span class="cp-label"><i class="fa-solid fa-link"></i> Link CSIRT:</span>
                                <span class="cp-val">{link_html}</span>
                            </div>
                        </div>

                        <p class="campus-desc" data-lang-id="{meta['fullDesc']}" data-lang-en="{meta['fullDescEn']}">{meta['fullDesc']}</p>
                    </div>
                </div>'''
    cards_html_list.append(card)

all_cards_str = '\n\n'.join(cards_html_list)

# 2. Update template-directory.php
with open('inotek-child/template-directory.php', 'r', encoding='utf-8') as f:
    dir_content = f.read()

# Replace cards container
card_container_start = dir_content.find('id="campusCardsContainer">')
empty_state_pos = dir_content.find('<!-- Empty State for Search & Filter', card_container_start)
div_close_pos = dir_content.rfind('</div>', card_container_start, empty_state_pos)

dir_content = dir_content[:card_container_start + len('id="campusCardsContainer">')] + '\n\n' + all_cards_str + '\n\n            ' + dir_content[div_close_pos:]
print("Cards container replaced with clean cards!")

# Fix the counter in the filter bar
old_counter = '<strong id="dirFilteredCount">13</strong> <span id="dirResultUnit">CSIRT</span>'
new_counter = '<strong id="dirFilteredCount">54</strong> <span id="dirResultUnit">Kampus</span>'
if old_counter in dir_content:
    dir_content = dir_content.replace(old_counter, new_counter)
    print("Fixed dirFilteredCount in filter bar!")

# Inject robust uniform grid & card CSS inside style tag of template-directory.php
robust_css = '''
/* =========================================================
   ROBUST UNIFORM GRID & CARD ARCHITECTURE (Zero Distortions)
   ========================================================= */
.network-campus-grid,
#campusCardsContainer {
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    gap: 22px !important;
    align-items: stretch !important;
    width: 100% !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
}

.campus-card {
    display: flex !important;
    flex-direction: column !important;
    justify-content: space-between !important;
    width: 100% !important;
    min-width: 0 !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
    overflow: hidden !important;
    padding: 22px !important;
    border-radius: 16px !important;
    background: rgba(18, 26, 43, 0.9) !important;
    border: 1px solid rgba(255, 255, 255, 0.12) !important;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25) !important;
    transition: all 0.25s ease !important;
}

html[data-theme="light"] .campus-card {
    background: #FFFFFF !important;
    border-color: rgba(15, 23, 42, 0.12) !important;
    box-shadow: 0 4px 18px rgba(15, 23, 42, 0.06) !important;
}

.campus-card-inner {
    display: flex !important;
    flex-direction: column !important;
    height: 100% !important;
    width: 100% !important;
    min-width: 0 !important;
    box-sizing: border-box !important;
}

.campus-top {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 8px !important;
    margin-bottom: 12px !important;
    width: 100% !important;
    min-width: 0 !important;
}

.campus-univ-logo-wrap {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    height: 52px !important;
    width: 52px !important;
    min-width: 52px !important;
    max-width: 52px !important;
    padding: 4px !important;
    background: #FFFFFF !important;
    border-radius: 12px !important;
    border: 1px solid rgba(15, 23, 42, 0.1) !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1) !important;
    flex-shrink: 0 !important;
    box-sizing: border-box !important;
}

.campus-univ-logo {
    max-height: 44px !important;
    max-width: 44px !important;
    width: auto !important;
    height: auto !important;
    object-fit: contain !important;
    display: block !important;
    margin: 0 auto !important;
}

.campus-status-pill {
    font-size: 0.72rem !important;
    font-weight: 700 !important;
    padding: 4px 8px !important;
    border-radius: 6px !important;
    white-space: nowrap !important;
    flex-shrink: 0 !important;
    line-height: 1.2 !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
}

.campus-name {
    font-family: var(--font-heading) !important;
    font-size: 1.08rem !important;
    font-weight: 700 !important;
    line-height: 1.35 !important;
    margin: 0 0 10px 0 !important;
    min-height: 48px !important;
    color: #FFFFFF !important;
    display: -webkit-box !important;
    -webkit-line-clamp: 2 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
    word-break: break-word !important;
}

html[data-theme="light"] .campus-name {
    color: #0F172A !important;
}

.campus-points-box {
    background: rgba(15, 23, 42, 0.6) !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    border-radius: 12px !important;
    padding: 10px 12px !important;
    margin: 8px 0 10px 0 !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 7px !important;
    width: 100% !important;
    min-width: 0 !important;
    box-sizing: border-box !important;
}

html[data-theme="light"] .campus-points-box {
    background: rgba(241, 245, 249, 0.75) !important;
    border-color: rgba(15, 23, 42, 0.08) !important;
}

.campus-point-row {
    display: flex !important;
    align-items: flex-start !important;
    justify-content: space-between !important;
    gap: 8px !important;
    font-size: 0.80rem !important;
    line-height: 1.35 !important;
    padding-bottom: 5px !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
    width: 100% !important;
    min-width: 0 !important;
    box-sizing: border-box !important;
}

html[data-theme="light"] .campus-point-row {
    border-bottom-color: rgba(15, 23, 42, 0.06) !important;
}

.campus-point-row:last-child {
    border-bottom: none !important;
    padding-bottom: 0 !important;
}

.campus-point-row .cp-label {
    white-space: nowrap !important;
    flex-shrink: 0 !important;
    font-weight: 600 !important;
    color: #94A3B8 !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 4px !important;
}

html[data-theme="light"] .campus-point-row .cp-label {
    color: #64748B !important;
}

.campus-point-row .cp-val {
    text-align: right !important;
    min-width: 0 !important;
    word-break: break-word !important;
    overflow-wrap: break-word !important;
    font-weight: 600 !important;
}

.campus-point-row.cp-services-row {
    flex-direction: column !important;
    align-items: flex-start !important;
    gap: 6px !important;
}

.cp-services-list {
    display: flex !important;
    flex-wrap: wrap !important;
    gap: 4px !important;
    width: 100% !important;
}

.cp-svc-tag {
    font-size: 0.70rem !important;
    font-weight: 500 !important;
    padding: 2px 6px !important;
    border-radius: 4px !important;
    background: rgba(255, 255, 255, 0.08) !important;
    border: 1px solid rgba(255, 255, 255, 0.12) !important;
    color: #E2E8F0 !important;
    white-space: nowrap !important;
}

html[data-theme="light"] .cp-svc-tag {
    background: #FFFFFF !important;
    border-color: rgba(15, 23, 42, 0.14) !important;
    color: #334155 !important;
}

.campus-desc {
    font-size: 0.80rem !important;
    line-height: 1.4 !important;
    color: #94A3B8 !important;
    margin: 8px 0 0 0 !important;
    min-height: 38px !important;
    display: -webkit-box !important;
    -webkit-line-clamp: 2 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
    word-break: break-word !important;
}

html[data-theme="light"] .campus-desc {
    color: #64748B !important;
}

@media (max-width: 1100px) {
    .network-campus-grid,
    #campusCardsContainer {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 18px !important;
    }
}

@media (max-width: 720px) {
    .network-campus-grid,
    #campusCardsContainer {
        grid-template-columns: 1fr !important;
        gap: 16px !important;
    }
}
'''

# Replace old css in template-directory.php
css_marker = '/* =========================================================\n   Campus Directory Grid: 3-Col Desktop'
if css_marker in dir_content:
    css_end = dir_content.find('/* =========================================================\n   Directory Filter Quick Select Pills', dir_content.find(css_marker))
    dir_content = dir_content[:dir_content.find(css_marker)] + robust_css + '\n' + dir_content[css_end:]
    print("Injected robust CSS into template-directory.php!")

with open('inotek-child/template-directory.php', 'w', encoding='utf-8') as f:
    f.write(dir_content)
print("Saved inotek-child/template-directory.php successfully!")
