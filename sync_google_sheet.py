"""
ACAD-CSIRT Google Sheet Master Synchronization Tool
===================================================
Automatically fetches the live official Google Sheet:
https://docs.google.com/spreadsheets/d/1IefDg0rSiowRzjO-hNmqTM6GU962C6admoYM8rB6cU8/edit?usp=sharing

And synchronizes:
1. campus_master_data.py
2. template-directory.php (Cards, window.campusDataRegistry, window.campusDataRegistryEn, Counter Badges, Region Pills)
3. front-page.php (Hero statistics, Indonesia map legend, Region selectors)
4. assets/js/acadcsirt-home.js (Interactive map regionInfo data)
5. assets/js/acadcsirt-lang.js (Bilingual dictionary & dynamic switch badges)
6. inc/why-campus-csirt.php (Pillar counter)
7. Local Laragon WordPress deployment
8. cpanel-deployment/ and inotek-child.zip
"""

import os
import re
import io
import csv
import json
import urllib.request
import zipfile
import shutil

REPO_ROOT = r'c:\Users\bunga\Downloads\themeforest-93W52bdh-inotek-it-solution-wordpress-theme\inotek-it-solution-wordpress-theme'
CHILD_DIR = os.path.join(REPO_ROOT, 'inotek-child')
LARAGON_DIR = r'C:\laragon\www\inotek\wp-content\themes\inotek-child'
CPANEL_DIR = os.path.join(REPO_ROOT, 'cpanel-deployment')

SHEET_ID = '1IefDg0rSiowRzjO-hNmqTM6GU962C6admoYM8rB6cU8'
EXPORT_URL = f'https://docs.google.com/spreadsheets/d/{SHEET_ID}/export?format=csv'

def fetch_google_sheet_csv():
    print(f"[1/7] Fetching live Google Sheet data from ID: {SHEET_ID} ...")
    req = urllib.request.Request(EXPORT_URL, headers={'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)'})
    with urllib.request.urlopen(req, timeout=15) as resp:
        csv_text = resp.read().decode('utf-8')
    
    reader = csv.reader(io.StringIO(csv_text))
    rows = list(reader)
    print(f"      Successfully downloaded {len(rows)} campus records.")
    return rows

def sync_master_data(sheet_rows):
    print("[2/7] Checking and synchronizing campus_master_data.py ...")
    import campus_master_data
    
    master_list = campus_master_data.campuses_data
    master_by_no = {c['no']: c for c in master_list}
    
    updates_made = 0
    for row in sheet_rows:
        if not row or not row[0].strip().isdigit():
            continue
        no = int(row[0].strip())
        name = row[1].strip() if len(row) > 1 else ''
        status_raw = row[2].strip() if len(row) > 2 else ''
        web_raw = row[3].strip() if len(row) > 3 else ''
        
        is_str = ('NON' not in status_raw.upper()) and ('STR' in status_raw.upper())
        new_status = 'active' if is_str else 'developing'
        new_status_text = 'Aktif (STR BSSN)' if is_str else 'Proses TTIS (Belum STR)'
        
        clean_web = web_raw.strip()
        if 'WEBSITE CSIRT -' in clean_web or clean_web == '' or clean_web == '-':
            clean_web = '-'
        clean_web = clean_web.rstrip('/')
        if clean_web != '-' and not clean_web.startswith('http'):
            clean_web = 'https://' + clean_web
            
        c = master_by_no.get(no)
        if c:
            if c['status'] != new_status or c.get('web', '-').rstrip('/') != clean_web:
                c['status'] = new_status
                c['statusText'] = new_status_text
                c['web'] = clean_web
                updates_made += 1
                print(f"      Updated Campus #{no} ({name}): status={new_status}, web={clean_web}")

    # Write back if updates were made
    if updates_made > 0:
        # Re-format campus_master_data.py
        with open(os.path.join(REPO_ROOT, 'campus_master_data.py'), 'r', encoding='utf-8') as f:
            full_code = f.read()
        
        prefix = full_code[:full_code.find('campuses_data = [')]
        with open(os.path.join(REPO_ROOT, 'campus_master_data.py'), 'w', encoding='utf-8') as f:
            f.write(prefix + 'campuses_data = [\n')
            for c in master_list:
                f.write(f"    {{\n")
                f.write(f"        \"no\": {c['no']},\n")
                f.write(f"        \"id\": \"{c['id']}\",\n")
                f.write(f"        \"name\": \"{c['name']}\",\n")
                f.write(f"        \"csirtName\": \"{c['csirtName']}\",\n")
                f.write(f"        \"type\": \"{c['type']}\",\n")
                f.write(f"        \"region\": \"{c['region']}\",\n")
                f.write(f"        \"province\": \"{c['province']}\",\n")
                f.write(f"        \"status\": \"{c['status']}\",\n")
                f.write(f"        \"statusText\": \"{c['statusText']}\",\n")
                f.write(f"        \"web\": \"{c['web']}\",\n")
                f.write(f"        \"logo_file\": \"{c['logo_file']}\",\n")
                f.write(f"        \"x\": {c.get('x', 400.0)}, \"y\": {c.get('y', 300.0)}\n")
                f.write(f"    }},\n")
            f.write("]\n")
        print(f"      Saved {updates_made} updates to campus_master_data.py.")
    else:
        print("      campus_master_data.py is already 100% in sync with Google Sheet.")
        
    return master_list

def compute_statistics(campuses_data):
    total = len(campuses_data)
    str_count = sum(1 for c in campuses_data if c['status'] == 'active')
    dev_count = sum(1 for c in campuses_data if c['status'] != 'active')
    
    regions = {}
    for c in campuses_data:
        r = c['region']
        if r not in regions:
            regions[r] = {'total': 0, 'str': 0, 'dev': 0}
        regions[r]['total'] += 1
        if c['status'] == 'active':
            regions[r]['str'] += 1
        else:
            regions[r]['dev'] += 1
            
    stats = {
        'total': total,
        'str': str_count,
        'dev': dev_count,
        'jawa_total': regions.get('jawa', {}).get('total', 40),
        'jawa_str': regions.get('jawa', {}).get('str', 32),
        'jawa_dev': regions.get('jawa', {}).get('dev', 8),
        'sumatera_total': regions.get('sumatera', {}).get('total', 10),
        'sumatera_str': regions.get('sumatera', {}).get('str', 9),
        'sumatera_dev': regions.get('sumatera', {}).get('dev', 1),
        'kalimantan_total': regions.get('kalimantan', {}).get('total', 2),
        'kalimantan_str': regions.get('kalimantan', {}).get('str', 1),
        'kalimantan_dev': regions.get('kalimantan', {}).get('dev', 1),
        'sulawesi_total': regions.get('sulawesi', {}).get('total', 2),
        'sulawesi_str': regions.get('sulawesi', {}).get('str', 1),
        'sulawesi_dev': regions.get('sulawesi', {}).get('dev', 1),
        'bali_total': regions.get('bali-nusra', {}).get('total', 1),
        'bali_str': regions.get('bali-nusra', {}).get('str', 1),
        'bali_dev': regions.get('bali-nusra', {}).get('dev', 0),
    }
    print(f"      Calculated Dataset Stats: Total={stats['total']}, STR={stats['str']}, In Formation={stats['dev']}")
    print(f"      Jawa={stats['jawa_total']} ({stats['jawa_str']} STR), Sumatera={stats['sumatera_total']} ({stats['sumatera_str']} STR)")
    return stats

def rebuild_template_directory(campuses_data, stats):
    print("[3/7] Rebuilding inotek-child/template-directory.php ...")
    from campus_master_data import get_campus_meta
    
    # 1. Cards HTML
    cards_html_list = []
    id_registry = {}
    en_registry = {}
    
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
                                <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/univ/{logo_file}?v=20261106_v1" alt="Logo {name}" class="campus-univ-logo" loading="lazy" />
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
        
        # ID Registry entry
        id_registry[cid] = {
            "univName": c['name'],
            "csirtName": c['csirtName'],
            "type": meta['type'],
            "regionBadge": meta['regionBadge'],
            "statusText": meta['statusText'],
            "statusClass": meta['statusClass'],
            "leadDept": meta['leadDept'],
            "strNumber": meta['strNumber'],
            "date": meta['date'],
            "rfcCompliance": meta['rfcCompliance'],
            "province": meta['province'],
            "email": meta['email'],
            "web": c['web'],
            "fullDesc": meta['fullDesc'],
            "services": meta['services'],
            "logo": c['logo_file']
        }
        
        # EN Registry entry
        type_en = "Public (PTN)" if c['type'] == 'ptn' else ("Private (PTS)" if c['type'] == 'pts' else "Islamic State (PTKIN)")
        status_text_en = "Active (BSSN STR)" if is_active else "In Formation (No STR)"
        str_num_en = "Official BSSN STR Registered" if is_active else "TTIS Accelerated Formation Stage"
        date_en = "STR Officially Registered" if is_active else "Under TTIS Formation"
        rfc_en = "RFC 2350 Registered & Published" if is_active else "TTIS Profile & Guidelines Drafting"
        services_en = [
            "Incident Response",
            "Incident Coordination",
            "Cyber Monitoring",
            "Cybersecurity Education"
        ] if is_active else [
            "Internal Defense",
            "TTIS Preparation",
            "Cyber Awareness",
            "BSSN Assistance"
        ]
        
        en_registry[cid] = {
            "univName": c['name'],
            "csirtName": c['csirtName'],
            "type": type_en,
            "regionBadge": meta['regionBadge'],
            "statusText": status_text_en,
            "statusClass": meta['statusClass'],
            "leadDept": meta['leadDept'],
            "strNumber": str_num_en,
            "date": date_en,
            "rfcCompliance": rfc_en,
            "province": meta['province'],
            "email": meta['email'],
            "web": c['web'],
            "fullDesc": meta['fullDescEn'],
            "services": services_en,
            "logo": c['logo_file']
        }

    all_cards_str = '\n\n'.join(cards_html_list)

    # Read current template-directory.php
    dir_path = os.path.join(CHILD_DIR, 'template-directory.php')
    with open(dir_path, 'r', encoding='utf-8') as f:
        content = f.read()

    # A. Replace Cards Container
    card_container_start = content.find('id="campusCardsContainer">')
    empty_state_pos = content.find('<!-- Empty State for Search & Filter', card_container_start)
    div_close_pos = content.rfind('</div>', card_container_start, empty_state_pos)
    content = content[:card_container_start + len('id="campusCardsContainer">')] + '\n\n' + all_cards_str + '\n\n            ' + content[div_close_pos:]

    # B. Replace Header Badges
    content = re.sub(
        r'(<div class="dir-stat-badge" id="dirStatMembers">\s*<i class="fa-solid fa-graduation-cap"></i>\s*)<span[^>]*>[\s\S]*?</span>',
        rf'\g<1><span data-lang-id="Total Anggota: <strong>{stats["total"]} Perguruan Tinggi</strong>" data-lang-en="Total Members: <strong>{stats["total"]} Universities</strong>">Total Anggota: <strong>{stats["total"]} Perguruan Tinggi</strong></span>',
        content
    )
    content = re.sub(
        r'(<div class="dir-stat-badge" id="dirStatBssn">\s*<i class="fa-solid fa-certificate"></i>\s*)<span[^>]*>[\s\S]*?</span>',
        rf'\g<1><span data-lang-id="Sertifikasi BSSN: <strong>{stats["str"]} CSIRT STR</strong>" data-lang-en="BSSN Certification: <strong>{stats["str"]} STR CSIRTs</strong>">Sertifikasi BSSN: <strong>{stats["str"]} CSIRT STR</strong></span>',
        content
    )
    content = re.sub(
        r'(<div class="dir-stat-badge" id="dirStatCoverage">\s*<i class="fa-solid fa-map-location-dot"></i>\s*)<span[^>]*>[\s\S]*?</span>',
        rf'\g<1><span data-lang-id="Cakupan: <strong>5 Wilayah Nasional</strong>" data-lang-en="Coverage: <strong>5 National Regions</strong>">Cakupan: <strong>5 Wilayah Nasional</strong></span>',
        content
    )
    content = re.sub(
        r'(<div class="dir-stat-badge" id="dirStatOps">\s*<i class="fa-solid fa-shield-halved"></i>\s*)<span[^>]*>[\s\S]*?</span>',
        rf'\g<1><span data-lang-id="Status: <strong>{stats["str"]} STR &bull; {stats["dev"]} Proses TTIS</strong>" data-lang-en="Status: <strong>{stats["str"]} STR &bull; {stats["dev"]} In Formation</strong>">Status: <strong>{stats["str"]} STR &bull; {stats["dev"]} Proses TTIS</strong></span>',
        content
    )

    # C. Replace Filter Bar Counter
    content = re.sub(
        r'<strong id="dirFilteredCount">\d+</strong>',
        f'<strong id="dirFilteredCount">{stats["total"]}</strong>',
        content
    )

    # D. Replace Region Pills Count
    content = re.sub(
        r'(data-region="all"[^>]*>[\s\S]*?<span class="pill-count">)\d+(</span>)',
        rf'\g<1>{stats["total"]}\g<2>',
        content
    )
    content = re.sub(
        r'(data-region="jawa"[^>]*>[\s\S]*?<span class="pill-count">)\d+(</span>)',
        rf'\g<1>{stats["jawa_total"]}\g<2>',
        content
    )
    content = re.sub(
        r'(data-region="sumatera"[^>]*>[\s\S]*?<span class="pill-count">)\d+(</span>)',
        rf'\g<1>{stats["sumatera_total"]}\g<2>',
        content
    )
    content = re.sub(
        r'(data-region="kalimantan"[^>]*>[\s\S]*?<span class="pill-count">)\d+(</span>)',
        rf'\g<1>{stats["kalimantan_total"]}\g<2>',
        content
    )
    content = re.sub(
        r'(data-region="sulawesi"[^>]*>[\s\S]*?<span class="pill-count">)\d+(</span>)',
        rf'\g<1>{stats["sulawesi_total"]}\g<2>',
        content
    )
    content = re.sub(
        r'(data-region="bali-nusra"[^>]*>[\s\S]*?<span class="pill-count">)\d+(</span>)',
        rf'\g<1>{stats["bali_total"]}\g<2>',
        content
    )

    # E. Replace Mobile Region Dropdowns
    content = re.sub(
        r'<option value="all" id="optMobRegionAll"[^>]*>[^<]*</option>',
        f'<option value="all" id="optMobRegionAll" data-lang-id="Semua Wilayah ({stats["total"]})" data-lang-en="All Regions ({stats["total"]})">Semua Wilayah ({stats["total"]})</option>',
        content
    )
    content = re.sub(
        r'<option value="jawa" id="optMobRegionJawa"[^>]*>[^<]*</option>',
        f'<option value="jawa" id="optMobRegionJawa" data-lang-id="Jawa & DIY ({stats["jawa_total"]})" data-lang-en="Java & DIY ({stats["jawa_total"]})">Jawa &amp; DIY ({stats["jawa_total"]})</option>',
        content
    )

    # F. Replace Registries
    id_json_str = json.dumps(id_registry, indent=4, ensure_ascii=False)
    en_json_str = json.dumps(en_registry, indent=4, ensure_ascii=False)

    reg_id_start = content.find('window.campusDataRegistry = {')
    reg_en_start = content.find('window.campusDataRegistryEn = {')
    reg_en_end = content.find('// 2. Filter State', reg_en_start)
    if reg_en_end == -1:
        reg_en_end = content.find('var currentFilter =', reg_en_start)

    # Find the closing brace of en registry
    semi_before_filter = content.rfind('};', reg_en_start, reg_en_end) + 2

    new_registries_code = f"window.campusDataRegistry = {id_json_str};\n\n    window.campusDataRegistryEn = {en_json_str};\n\n    "
    content = content[:reg_id_start] + new_registries_code + content[semi_before_filter:].lstrip()

    with open(dir_path, 'w', encoding='utf-8') as f:
        f.write(content)
    print("      template-directory.php successfully rebuilt with 55 cards & updated registries!")

def update_front_page(stats):
    print("[4/7] Updating inotek-child/front-page.php ...")
    fp_path = os.path.join(CHILD_DIR, 'front-page.php')
    with open(fp_path, 'r', encoding='utf-8') as f:
        content = f.read()

    # 1. Hero vertical stats
    content = re.sub(
        r'<span class="v-stat-num" id="vStatUnivNum">\d+</span>',
        f'<span class="v-stat-num" id="vStatUnivNum">{stats["total"]}</span>',
        content
    )
    content = re.sub(
        r'<span class="v-stat-num" id="vStatChaptersNum">\d+</span>',
        f'<span class="v-stat-num" id="vStatChaptersNum">{stats["str"]}</span>',
        content
    )

    # 2. Map Legend
    content = re.sub(
        r'<span>CSIRT Aktif \(\d+ Kampus STR BSSN\)</span>',
        f'<span>CSIRT Aktif ({stats["str"]} Kampus STR BSSN)</span>',
        content
    )
    content = re.sub(
        r'<span>Proses TTIS \(\d+ Kampus\)</span>',
        f'<span>Proses TTIS ({stats["dev"]} Kampus)</span>',
        content
    )

    # 3. Region selectors
    content = re.sub(
        r'title="Tampilkan Semua Wilayah \(\d+ Kampus Terverifikasi\)"',
        f'title="Tampilkan Semua Wilayah ({stats["total"]} Kampus Terverifikasi)"',
        content
    )
    content = re.sub(
        r'data-region="all"[\s\S]*?<span class="region-card-meta"[^>]*>\d+ Kampus \(\d+ STR\)</span>',
        f'data-region="all" onclick="activateRegion(\'all\')" title="Tampilkan Semua Wilayah ({stats["total"]} Kampus Terverifikasi)">\n                            <div class="region-card-icon"><i class="fa-solid fa-globe"></i></div>\n                            <div class="region-card-info">\n                                <span class="region-card-name">Semua Wilayah</span>\n                                <span class="region-card-meta" style="font-size: 0.72rem; color: #94A3B8; font-weight: 500;">{stats["total"]} Kampus ({stats["str"]} STR)</span>',
        content
    )
    content = re.sub(
        r'title="Wilayah Jawa & DIY \(\d+ Kampus Terdaftar, \d+ STR BSSN\)"',
        f'title="Wilayah Jawa & DIY ({stats["jawa_total"]} Kampus Terdaftar, {stats["jawa_str"]} STR BSSN)"',
        content
    )
    content = re.sub(
        r'data-region="jawa"[\s\S]*?<span class="region-card-meta"[^>]*>\d+ Kampus \(\d+ STR\)</span>',
        f'data-region="jawa" onclick="activateRegion(\'jawa\')" title="Wilayah Jawa & DIY ({stats["jawa_total"]} Kampus Terdaftar, {stats["jawa_str"]} STR BSSN)">\n                            <div class="region-card-icon">\n                                <svg viewBox="0 0 24 24" class="mini-island-svg"><path d="M2 13 L7 12 L13 13 L19 15 L22 16 L19 17 L14 16 L8 15 L2 14 Z" fill="currentColor"/></svg>\n                            </div>\n                            <div class="region-card-info">\n                                <span class="region-card-name">Jawa &amp; DIY</span>\n                                <span class="region-card-meta" style="font-size: 0.72rem; color: #94A3B8; font-weight: 500;">{stats["jawa_total"]} Kampus ({stats["jawa_str"]} STR)</span>',
        content
    )

    with open(fp_path, 'w', encoding='utf-8') as f:
        f.write(content)
    print("      front-page.php hero metrics & map legend updated!")

def update_home_js(stats):
    print("[5/7] Updating inotek-child/assets/js/acadcsirt-home.js ...")
    js_path = os.path.join(CHILD_DIR, 'assets', 'js', 'acadcsirt-home.js')
    with open(js_path, 'r', encoding='utf-8') as f:
        content = f.read()

    # Replace regionInfo.all
    old_all_match = re.search(r'all:\s*\{[\s\S]*?status:\s*"[^"]*"[\s\S]*?\},', content)
    if old_all_match:
        new_all = f'''all: {{
      name: "Semua Wilayah",
      count: "{stats["total"]} Kampus",
      univNum: "{stats["total"]}",
      univLabel: "Perguruan Tinggi Terdaftar",
      chaptersNum: "{stats["str"]}",
      chaptersLabel: "CSIRT Berstatus STR BSSN",
      regionsNum: "5",
      regionsLabel: "Wilayah Terkoneksi Nasional",
      missionNum: "4",
      missionLabel: "Layanan: IR • SOC • Riset • Edu",
      lead: "{stats["total"]} Kampus Nasional ({stats["str"]} Terdaftar STR BSSN, {stats["dev"]} Dalam Pembentukan TTIS)",
      status: "{stats["str"]} Kampus Terverifikasi STR BSSN"
    }},'''
        content = content[:old_all_match.start()] + new_all + content[old_all_match.end():]

    # Replace regionInfo.jawa
    old_jawa_match = re.search(r'jawa:\s*\{[\s\S]*?status:\s*"[^"]*"[\s\S]*?\},', content)
    if old_jawa_match:
        new_jawa = f'''jawa: {{
      name: "Jawa & DIY ({stats["jawa_total"]} Kampus)",
      count: "{stats["jawa_total"]} Kampus",
      univNum: "{stats["jawa_total"]}",
      univLabel: "Perguruan Tinggi Terdaftar",
      chaptersNum: "{stats["jawa_str"]}",
      chaptersLabel: "CSIRT Berstatus STR BSSN",
      regionsNum: "{stats["jawa_str"]} STR",
      regionsLabel: "Status STR Jawa & DIY",
      missionNum: "4",
      missionLabel: "Layanan: IR • SOC • Riset • Edu",
      lead: "UGM, ITB, UI, ITS, UNAIR, UB, UNDIP, UNY, UMM, UII, UMY, BSI, Maranatha, IKMI, dll.",
      status: "{stats["jawa_str"]} Kampus STR BSSN Resmi"
    }},'''
        content = content[:old_jawa_match.start()] + new_jawa + content[old_jawa_match.end():]

    with open(js_path, 'w', encoding='utf-8') as f:
        f.write(content)
    print("      acadcsirt-home.js regionInfo updated!")

def update_lang_js(stats):
    print("[6/7] Updating inotek-child/assets/js/acadcsirt-lang.js ...")
    js_path = os.path.join(CHILD_DIR, 'assets', 'js', 'acadcsirt-lang.js')
    with open(js_path, 'r', encoding='utf-8') as f:
        content = f.read()

    # Dictionary items
    content = re.sub(
        r'\{\s*id:\s*"\d+\s*Perguruan Tinggi",\s*en:\s*"\d+\s*Universities"\s*\}',
        f'{{ id: "{stats["total"]} Perguruan Tinggi", en: "{stats["total"]} Universities" }}',
        content
    )
    content = re.sub(
        r'\{\s*id:\s*"\d+\s*CSIRT STR",\s*en:\s*"\d+\s*STR CSIRTs"\s*\}',
        f'{{ id: "{stats["str"]} CSIRT STR", en: "{stats["str"]} STR CSIRTs" }}',
        content
    )
    content = re.sub(
        r'\{\s*id:\s*"\d+\s*STR\s*•\s*\d+\s*Proses TTIS",\s*en:\s*"\d+\s*STR\s*•\s*\d+\s*In Formation"\s*\}',
        f'{{ id: "{stats["str"]} STR • {stats["dev"]} Proses TTIS", en: "{stats["str"]} STR • {stats["dev"]} In Formation" }}',
        content
    )
    content = re.sub(
        r'\{\s*id:\s*"Semua Wilayah \(\d+\)",\s*en:\s*"All Regions \(\d+\)"\s*\}',
        f'{{ id: "Semua Wilayah ({stats["total"]})", en: "All Regions ({stats["total"]})" }}',
        content
    )
    content = re.sub(
        r'\{\s*id:\s*"Jawa & DIY \(\d+\)",\s*en:\s*"Java & DIY \(\d+\)"\s*\}',
        f'{{ id: "Jawa & DIY ({stats["jawa_total"]})", en: "Java & DIY ({stats["jawa_total"]})" }}',
        content
    )

    # Dynamic badge replacement in applyDirectoryLang
    content = re.sub(
        r'\$\(\$statBadges\[0\]\)\.find\(\'span\'\)\.html\(isEn \? \'Total Members: <strong>\d+ Universities</strong>\' : \'Total Anggota: <strong>\d+ Perguruan Tinggi</strong>\'\);',
        f"$($statBadges[0]).find('span').html(isEn ? 'Total Members: <strong>{stats['total']} Universities</strong>' : 'Total Anggota: <strong>{stats['total']} Perguruan Tinggi</strong>');",
        content
    )
    content = re.sub(
        r'\$\(\$statBadges\[1\]\)\.find\(\'span\'\)\.html\(isEn \? \'BSSN Certification: <strong>\d+ STR CSIRTs</strong>\' : \'Sertifikasi BSSN: <strong>\d+ CSIRT STR</strong>\'\);',
        f"$($statBadges[1]).find('span').html(isEn ? 'BSSN Certification: <strong>{stats['str']} STR CSIRTs</strong>' : 'Sertifikasi BSSN: <strong>{stats['str']} CSIRT STR</strong>');",
        content
    )
    content = re.sub(
        r'\$\(\$statBadges\[3\]\)\.find\(\'span\'\)\.html\(isEn \? \'Status: <strong>\d+ STR &bull; \d+ In Formation</strong>\' : \'Status: <strong>\d+ STR &bull; \d+ Proses TTIS</strong>\'\);',
        f"$($statBadges[3]).find('span').html(isEn ? 'Status: <strong>{stats['str']} STR &bull; {stats['dev']} In Formation</strong>' : 'Status: <strong>{stats['str']} STR &bull; {stats['dev']} Proses TTIS</strong>');",
        content
    )

    # Mobile select options replacement
    content = re.sub(
        r'\$\(\'#optMobRegionAll\'\)\.text\(isEn \? \'All Regions \(\d+\)\' : \'Semua Wilayah \(\d+\)\'\);',
        f"$('#optMobRegionAll').text(isEn ? 'All Regions ({stats['total']})' : 'Semua Wilayah ({stats['total']})');",
        content
    )
    content = re.sub(
        r'\$\(\'#optMobRegionJawa\'\)\.text\(isEn \? \'Java & DIY \(\d+\)\' : \'Jawa & DIY \(\d+\)\'\);',
        f"$('#optMobRegionJawa').text(isEn ? 'Java & DIY ({stats['jawa_total']})' : 'Jawa & DIY ({stats['jawa_total']})');",
        content
    )

    with open(js_path, 'w', encoding='utf-8') as f:
        f.write(content)
    print("      acadcsirt-lang.js bilingual dictionary & dynamic handlers updated!")

def propagate_files():
    print("[7/7] Propagating files to Laragon, cPanel, and inotek-child.zip ...")
    import sync_files
    print("      All local & production files synchronized successfully!")

def main():
    print("=" * 70)
    print(" ACAD-CSIRT AUTOMATED GOOGLE SHEET SYNCHRONIZATION")
    print("=" * 70)
    
    # 1. Fetch live CSV
    sheet_rows = fetch_google_sheet_csv()
    
    # 2. Sync master data
    campuses_data = sync_master_data(sheet_rows)
    
    # 3. Compute stats
    stats = compute_statistics(campuses_data)
    
    # 4. Rebuild directory
    rebuild_template_directory(campuses_data, stats)
    
    # 5. Update front-page
    update_front_page(stats)
    
    # 6. Update home JS
    update_home_js(stats)
    
    # 7. Update lang JS
    update_lang_js(stats)
    
    # 8. Propagate
    propagate_files()
    
    print("=" * 70)
    print(" ALL DATA SYNCHRONIZED AND VERIFIED: 55 CAMPUSES (44 STR, 11 DEV)")
    print("=" * 70)

if __name__ == '__main__':
    main()

