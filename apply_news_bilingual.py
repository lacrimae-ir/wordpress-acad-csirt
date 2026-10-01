# -*- coding: utf-8 -*-
import json
import re
import os

repo_root = r'c:\Users\bunga\Downloads\themeforest-93W52bdh-inotek-it-solution-wordpress-theme\inotek-it-solution-wordpress-theme'
lang_js_path = os.path.join(repo_root, 'inotek-child', 'assets', 'js', 'acadcsirt-lang.js')
home_js_path = os.path.join(repo_root, 'inotek-child', 'assets', 'js', 'acadcsirt-home.js')
front_php_path = os.path.join(repo_root, 'inotek-child', 'front-page.php')

# 1. Load bilingual articles
with open(os.path.join(repo_root, 'bilingual_articles.json'), 'r', encoding='utf-8') as f:
    bilingual_articles = json.load(f)

# 2. Extract research items and existing matches from acadcsirt-lang.js
with open(lang_js_path, 'r', encoding='utf-8') as f:
    lang_js = f.read()

start_marker = 'var newsBilingualRegistry = {'
end_marker = '  function findNewsData'

start_idx = lang_js.find(start_marker)
end_idx = lang_js.find(end_marker, start_idx)
if start_idx == -1 or end_idx == -1:
    raise ValueError("Could not locate newsBilingualRegistry in acadcsirt-lang.js")

registry_chunk = lang_js[start_idx:end_idx]

# Extract matches
key_matches = {}
for m in re.finditer(r'\"([a-zA-Z0-9_-]+)\":\s*\{\s*matches:\s*(\[[^\]]+\])', registry_chunk):
    key = m.group(1)
    matches_raw = m.group(2)
    key_matches[key] = eval(matches_raw)

key_matches['post-4133'] = ['post-4133', 'signing mou', 'mou bssn', 'infoguard', 'signing-mou-acad-csirt-infoguard-bssn']

# Research items definition
research_keys = ['riset-cti', 'riset-dfir', 'riset-vulnerability', 'riset-honeypot', 'riset-soc-ai', 'riset-education']
research_defs = {}
for rk in research_keys:
    # Extract exact chunk for this research item
    pattern = rf'(\"{rk}\":\s*\{{[^}}]*id:\s*\{{[^}}]*\}}[^}}]*en:\s*\{{[^}}]*\}}[^}}]*\}})'
    m = re.search(pattern, registry_chunk, re.DOTALL)
    if m:
        research_defs[rk] = m.group(1).strip()
    else:
        print(f"Warning: could not find regex match for {rk}")

print(f"Found {len(key_matches)} keys and {len(research_defs)} research defs.")

# 3. Build new newsBilingualRegistry JavaScript string
lines = ["var newsBilingualRegistry = {"]

# Order of keys
ordered_keys = [
    'post-141', 'post-108', 'post-4133', 'post-103', 'post-100', 'post-93', 'post-85', 'post-71',
    'post-12', 'post-13', 'post-14', 'post-15', 'post-16', 'post-17', 'post-4109',
    'act-1', 'act-2', 'act-3', 'act-4'
]

for k in ordered_keys:
    if k not in bilingual_articles:
        print(f"Warning: {k} missing in bilingual_articles")
        continue
    data = bilingual_articles[k]
    matches = key_matches.get(k, [k])
    
    matches_json = json.dumps(matches, ensure_ascii=False)
    id_title = json.dumps(data['id']['title'], ensure_ascii=False)
    id_excerpt = json.dumps(data['id']['excerpt'], ensure_ascii=False)
    id_cat = json.dumps(data['id']['category'], ensure_ascii=False)
    id_date = json.dumps(data['id']['date'], ensure_ascii=False)
    id_author = json.dumps(data['id']['author'], ensure_ascii=False)
    id_content = json.dumps(data['id']['content'], ensure_ascii=False)

    en_title = json.dumps(data['en']['title'], ensure_ascii=False)
    en_excerpt = json.dumps(data['en']['excerpt'], ensure_ascii=False)
    en_cat = json.dumps(data['en']['category'], ensure_ascii=False)
    en_date = json.dumps(data['en']['date'], ensure_ascii=False)
    en_author = json.dumps(data['en']['author'], ensure_ascii=False)
    en_content = json.dumps(data['en']['content'], ensure_ascii=False)

    entry = f"""    "{k}": {{
      matches: {matches_json},
      id: {{
        title: {id_title},
        excerpt: {id_excerpt},
        category: {id_cat},
        date: {id_date},
        author: {id_author},
        content: {id_content}
      }},
      en: {{
        title: {en_title},
        excerpt: {en_excerpt},
        category: {en_cat},
        date: {en_date},
        author: {en_author},
        content: {en_content}
      }}
    }},"""
    lines.append(entry)

# Append research items
for rk in research_keys:
    if rk in research_defs:
        lines.append("    " + research_defs[rk] + ("," if rk != research_keys[-1] else ""))

lines.append("  };\n\n")
new_registry_str = "\n".join(lines)

# Replace registry in lang_js
lang_js_updated = lang_js[:start_idx] + new_registry_str + lang_js[end_idx:]

# Update window.__getStoryForLanguage
old_helper = """      if (target) {
        return {
          title: target.title,
          category: target.category,
          date: target.date,
          author: target.author,
          excerpt: target.excerpt
        };
      }"""

new_helper = """      if (target) {
        return {
          title: target.title,
          category: target.category,
          date: target.date,
          author: target.author,
          excerpt: target.excerpt,
          content: target.content
        };
      }"""

if old_helper in lang_js_updated:
    lang_js_updated = lang_js_updated.replace(old_helper, new_helper, 1)
    print("Updated window.__getStoryForLanguage to return content.")
else:
    print("Warning: old_helper not found in lang_js")

# Update translateAllNews reader modal updating
old_modal_update = """        if (rTarget) {
          $('#readerArticleTitle').text(rTarget.title);
          $('#readerCategoryBadge').text(rTarget.category);
          $('#readerDateBadge').html('<i class="fa-regular fa-calendar"></i> ' + rTarget.date);
          $('#readerAuthorName').text(rTarget.author || (isEn ? 'ACAD-CSIRT Indonesia • Official Publication' : 'ACAD-CSIRT Indonesia • Publikasi Resmi'));
        }"""

new_modal_update = """        if (rTarget) {
          $('#readerArticleTitle').text(rTarget.title);
          $('#readerCategoryBadge').text(rTarget.category);
          $('#readerDateBadge').html('<i class="fa-regular fa-calendar"></i> ' + rTarget.date);
          $('#readerAuthorName').text(rTarget.author || (isEn ? 'ACAD-CSIRT Indonesia • Official Publication' : 'ACAD-CSIRT Indonesia • Publikasi Resmi'));
          if (rTarget.content) {
            $('#readerArticleBody').html(rTarget.content);
          }
        }"""

if old_modal_update in lang_js_updated:
    lang_js_updated = lang_js_updated.replace(old_modal_update, new_modal_update, 1)
    print("Updated translateAllNews reader modal block with rTarget.content.")
else:
    print("Warning: old_modal_update not found in lang_js")

# Update translateAllNews single article block
old_single_update = """          if (sTarget.date) {
            $single.find('.acad-card-meta span:first-child').html('<i class="fa-regular fa-calendar"></i> ' + sTarget.date);
          }
          $single.find('.acad-card-meta span:last-child').html('<i class="fa-regular fa-clock"></i> ' + (isEn ? '3 Min Read' : '3 Menit Baca'));"""

new_single_update = """          if (sTarget.date) {
            $single.find('.acad-card-meta span:first-child').html('<i class="fa-regular fa-calendar"></i> ' + sTarget.date);
          }
          if (sTarget.content) {
            $single.find('.acad-single-content').html(sTarget.content);
          }
          $single.find('.acad-card-meta span:last-child').html('<i class="fa-regular fa-clock"></i> ' + (isEn ? '3 Min Read' : '3 Menit Baca'));"""

if old_single_update in lang_js_updated:
    lang_js_updated = lang_js_updated.replace(old_single_update, new_single_update, 1)
    print("Updated translateAllNews single article block with sTarget.content.")
else:
    print("Warning: old_single_update not found in lang_js")

with open(lang_js_path, 'w', encoding='utf-8') as f:
    f.write(lang_js_updated)
print(f"Saved updated {lang_js_path}")

# 4. Update acadcsirt-home.js for duplicate h1 removal & reading time localization
with open(home_js_path, 'r', encoding='utf-8') as f:
    home_js = f.read()

old_body_set = """    if (bodyEl) {
      bodyEl.innerHTML = story.content;"""

new_body_set = """    if (bodyEl) {
      bodyEl.innerHTML = story.content;
      // Remove redundant duplicate h1 from body if it matches or exists
      const leadingH1 = bodyEl.querySelector('h1');
      if (leadingH1) {
        leadingH1.remove();
      }"""

if old_body_set in home_js:
    home_js = home_js.replace(old_body_set, new_body_set, 1)
    print("Updated acadcsirt-home.js to eliminate redundant h1 from body.")
else:
    print("Warning: old_body_set not found in home_js")

old_calc_time = """  function calculateReadingTime(htmlContent) {
    const text = (htmlContent || "").replace(/<[^>]+>/g, " ").trim();
    const words = text.split(/\\s+/).filter(Boolean).length;
    const mins = Math.max(1, Math.ceil(words / 180));
    return mins + " mnt baca";
  }"""

new_calc_time = """  function calculateReadingTime(htmlContent) {
    const text = (htmlContent || "").replace(/<[^>]+>/g, " ").trim();
    const words = text.split(/\\s+/).filter(Boolean).length;
    const mins = Math.max(1, Math.ceil(words / 180));
    const currentLang = document.documentElement.getAttribute("data-lang") || localStorage.getItem("acad_lang") || "id";
    return mins + (currentLang === "en" ? " min read" : " mnt baca");
  }"""

if old_calc_time in home_js:
    home_js = home_js.replace(old_calc_time, new_calc_time, 1)
    print("Updated calculateReadingTime to be bilingual.")
else:
    print("Warning: old_calc_time not found in home_js")

with open(home_js_path, 'w', encoding='utf-8') as f:
    f.write(home_js)
print(f"Saved updated {home_js_path}")

# 5. Update front-page.php: #acadAllStoriesData JSON and static cards
with open(front_php_path, 'r', encoding='utf-8') as f:
    front_php = f.read()

# Load stories_dump to get base metadata (image, link, category_slug)
with open(os.path.join(repo_root, 'stories_dump.json'), 'r', encoding='utf-8') as f:
    base_stories = json.load(f)

# Rebuild storiesData with Indonesian as default
updated_stories_data = {}
for sid, base in base_stories.items():
    entry = dict(base)
    if sid in bilingual_articles:
        id_data = bilingual_articles[sid]['id']
        entry['title'] = id_data['title']
        entry['category'] = id_data['category']
        entry['date'] = id_data['date']
        entry['author'] = id_data['author']
        entry['excerpt'] = id_data['excerpt']
        entry['content'] = id_data['content']
    updated_stories_data[sid] = entry

stories_data_json = json.dumps(updated_stories_data, ensure_ascii=False)

# Replace #acadAllStoriesData in front_php
old_script_pattern = re.compile(r'(<script type=\"application/json\" id=\"acadAllStoriesData\">)(.*?)(</script>)', re.DOTALL)
if old_script_pattern.search(front_php):
    front_php = old_script_pattern.sub(r'\1\n' + stories_data_json + r'\n    \3', front_php, count=1)
    print("Updated #acadAllStoriesData in front-page.php")
else:
    print("Warning: could not find #acadAllStoriesData in front-page.php")

# Update static post-141 card in front-page.php
old_card_141 = """    <article class="acad-blog-card" data-filter-group="event" data-story-id="post-141" role="button" tabindex="0" aria-label="Buka warta Beyond the Toolset: Forging National Resilience through Expert-Led Managed Services and Academic Defense">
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
    </article>"""

new_card_141 = """    <article class="acad-blog-card" data-filter-group="event" data-story-id="post-141" role="button" tabindex="0" aria-label="Buka warta Melampaui Perangkat Teknis: Membangun Ketahanan Nasional Melalui Layanan Keamanan Terkelola &amp; Pertahanan Akademik">
        <div class="blog-card-thumb">
            <img src="<?php echo esc_url( home_url( '/wp-content/uploads/acadcsirt/news-indosat-gathering.jpg' ) ); ?>" alt="Melampaui Perangkat Teknis: Membangun Ketahanan Nasional Melalui Layanan Keamanan Terkelola &amp; Pertahanan Akademik" loading="lazy">
            <span class="blog-card-cat-pill">Event, Kemitraan</span>
        </div>
        <div class="blog-card-body">
            <div class="blog-card-meta">
                <span class="blog-meta-date"><i class="fa-regular fa-calendar"></i> 18 April 2026</span>
                <span class="blog-meta-source"><i class="fa-solid fa-shield-halved"></i> ACAD-CSIRT</span>
            </div>
            <h4 class="blog-card-title">Melampaui Perangkat Teknis: Membangun Ketahanan Nasional Melalui Layanan Keamanan Terkelola &amp; Pertahanan Akademik</h4>
            <p class="blog-card-excerpt">Pada 15 April 2026, Indosat Business bersama ACAD-CSIRT menyelenggarakan Cybersecurity Customer Gathering tingkat tinggi guna menjembatani fragmentasi perangkat siber...</p>
            <div class="blog-card-action">
                <span class="blog-read-btn">
                    <span>Baca Seluruh Berita</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </span>
            </div>
        </div>
    </article>"""

if old_card_141 in front_php:
    front_php = front_php.replace(old_card_141, new_card_141, 1)
    print("Updated static card post-141 in front-page.php")
else:
    print("Warning: old_card_141 not found in front-page.php")

# Update static cards for post-12 through post-17
static_replacements = {
    'post-12': {
        'old_title': 'Research Team Achieves Breakthrough in Quantum Error Correction',
        'new_title': 'Tim Riset ACAD-CSIRT Capai Terobosan Baru dalam Koreksi Kesalahan Kuantum',
        'old_cat': 'Research',
        'new_cat': 'Riset &amp; Teknologi',
        'old_excerpt': 'Our quantum computing team has demonstrated a novel error correction technique that could pave the way for practical quantum computers.',
        'new_excerpt': 'Tim komputasi kuantum ACAD-CSIRT berhasil mendemonstrasikan teknik koreksi kesalahan kuantum mutakhir untuk mengamankan enkripsi masa depan.'
    },
    'post-13': {
        'old_title': 'New AI Framework Enables Real-Time Processing on Edge Devices',
        'new_title': 'Framework AI Mutakhir Memungkinkan Pemrosesan Telemetri Real-Time pada Perangkat Edge',
        'old_cat': 'Technology',
        'new_cat': 'Teknologi &amp; AI',
        'old_excerpt': 'Researchers develop lightweight neural architectures that bring powerful AI capabilities to smartphones and IoT devices.',
        'new_excerpt': 'Peneliti mengembangkan arsitektur neural berbobot ringan untuk deteksi ancaman real-time pada perangkat IoT kampus.'
    },
    'post-14': {
        'old_title': 'IPv6 Security Report Published in Collaboration with APJII',
        'new_title': 'Laporan Keamanan Infrastruktur IPv6 Nasional Dipublikasikan Bersama APJII',
        'old_cat': 'Publication',
        'new_cat': 'Publikasi Riset',
        'old_excerpt': 'Comprehensive analysis of IPv6 network security across Indonesian ISPs reveals key insights and recommendations.',
        'new_excerpt': 'Analisis komprehensif keamanan jaringan IPv6 pada ISP dan penyedia jaringan nasional menyajikan rekomendasi mitigasi.'
    },
    'post-15': {
        'old_title': 'ACADCSIRT Presents at International Honeypot Conference',
        'new_title': 'ACAD-CSIRT Presentasikan Inovasi Honeynet Terdistribusi pada Konferensi Internasional',
        'old_cat': 'Event',
        'new_cat': 'Konferensi Internasional',
        'old_excerpt': 'Our team shared latest findings on advanced honeypot techniques at the annual International Honeypot Research Conference.',
        'new_excerpt': 'Delegasi ACAD-CSIRT memaparkan temuan terbaru teknik high-interaction honeypot pada konferensi riset keamanan siber dunia.'
    },
    'post-16': {
        'old_title': 'New Partnership with BSSN Strengthens National Cybersecurity',
        'new_title': 'Kemitraan Strategis Baru dengan BSSN Perkokoh Keamanan Siber Nasional',
        'old_cat': 'Partnership',
        'new_cat': 'Kemitraan &amp; BSSN',
        'old_excerpt': 'Strategic collaboration with the National Cyber and Crypto Agency to enhance Indonesia&#8217;s cybersecurity infrastructure.',
        'new_excerpt': 'Kolaborasi strategis dengan Badan Siber dan Sandi Negara memperkuat perlindungan infrastruktur informasi vital pendidikan tinggi.'
    },
    'post-17': {
        'old_title': 'SOC Best Practices Workshop Attracts Industry Leaders',
        'new_title': 'Workshop Praktik Terbaik Operasional SOC Dihadiri Pemimpin Industri & Kampus',
        'old_cat': 'Event',
        'new_cat': 'Event &amp; Workshop',
        'old_excerpt': 'Over 100 security professionals attended our workshop on modern Security Operations Center methodologies.',
        'new_excerpt': 'Lebih dari 100 profesional keamanan siber menghadiri workshop intensif mengenai metodologi modern Security Operations Center.'
    }
}

for pid, r in static_replacements.items():
    if r['old_title'] in front_php:
        front_php = front_php.replace(r['old_title'], r['new_title'])
        front_php = front_php.replace(r['old_excerpt'], r['new_excerpt'])
        print(f"Updated static card {pid} in front-page.php")

with open(front_php_path, 'w', encoding='utf-8') as f:
    f.write(front_php)
print(f"Saved updated {front_php_path}")

print("All modifications completed successfully!")
