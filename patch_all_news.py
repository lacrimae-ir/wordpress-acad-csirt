# -*- coding: utf-8 -*-
import json
import re
import os

repo_root = r'c:\Users\bunga\Downloads\themeforest-93W52bdh-inotek-it-solution-wordpress-theme\inotek-it-solution-wordpress-theme'
lang_js_path = os.path.join(repo_root, 'inotek-child', 'assets', 'js', 'acadcsirt-lang.js')
home_js_path = os.path.join(repo_root, 'inotek-child', 'assets', 'js', 'acadcsirt-home.js')
front_php_path = os.path.join(repo_root, 'inotek-child', 'front-page.php')

# Load bilingual articles
with open('bilingual_articles.json', 'r', encoding='utf-8') as f:
    bilingual_articles = json.load(f)

# Add post-4109
bilingual_articles['post-4109'] = {
    'id': {
        'title': "Munas ACAD-CSIRT Ke-3: Penguatan Kolaborasi Riset Siber Nasional",
        'excerpt': "Munas ACAD-CSIRT Ke-3 berfokus pada penguatan kolaborasi riset keamanan siber nasional, akselerasi pendaftaran STR BSSN bagi perguruan tinggi, dan peresmian sensor honeynet terpadu.",
        'category': "Acara Mendatang",
        'date': "24–25 Oktober 2026",
        'author': "Sekretariat ACAD-CSIRT Indonesia",
        'content': """
<p class="lead-text">Musyawarah Nasional (MUNAS) ACAD-CSIRT Ke-3 diselenggarakan sebagai forum konsolidasi akbar seluruh pemangku kepentingan keamanan siber perguruan tinggi di Indonesia.</p>
<h3>Agenda Utama Munas Ke-3:</h3>
<ul>
    <li><strong>Akselerasi STR BSSN:</strong> Pembinaan sertifikasi Surat Tanda Registrasi untuk tim CSIRT perguruan tinggi negeri dan swasta.</li>
    <li><strong>Peresmian Sensor Honeynet Nasional:</strong> Peluncuran jaringan honeynet terpadu antar-kampus di seluruh nusantara.</li>
    <li><strong>Sinergi Kurikulum & Talenta Siber:</strong> Penyelarasan kerangka kerja kompetensi pertahanan siber SKKNI & NICE Framework.</li>
</ul>
<p>Informasi pendaftaran delegasi kampus dan susunan acara resmi dapat diakses melalui sekretariat ACAD-CSIRT Indonesia.</p>
"""
    },
    'en': {
        'title': "3rd ACAD-CSIRT National Summit: Strengthening National Cyber Research Collaboration",
        'excerpt': "The 3rd ACAD-CSIRT National Summit focuses on strengthening national cybersecurity research collaboration, accelerating university BSSN STR registrations, and deploying unified honeynet sensors.",
        'category': "Upcoming Event",
        'date': "October 24–25, 2026",
        'author': "ACAD-CSIRT National Secretariat",
        'content': """
<p class="lead-text">The 3rd ACAD-CSIRT National Summit convenes higher-education cybersecurity leaders, researchers, and government stakeholders from across Indonesia.</p>
<h3>Key Summit Agenda:</h3>
<ul>
    <li><strong>BSSN STR Acceleration:</strong> Direct guidance on official registration certificates for public and private university CSIRTs.</li>
    <li><strong>National Honeynet Sensor Deployment:</strong> Unveiling the inter-university unified honeynet sensor network.</li>
    <li><strong>Curriculum & Cyber Talent Synergy:</strong> Harmonizing cyber defense competencies with SKKNI & NICE Frameworks.</li>
</ul>
<p>Registration details for university delegations and official schedule are coordinated via the ACAD-CSIRT Secretariat.</p>
"""
    }
}

print(f"Loaded {len(bilingual_articles)} bilingual articles.")

# Save updated bilingual_articles.json
with open('bilingual_articles.json', 'w', encoding='utf-8') as f:
    json.dump(bilingual_articles, f, ensure_ascii=False, indent=2)

print("Updated bilingual_articles.json")
