import subprocess
import json

# Setup proper categories and tags in inotek_db

mysql_exe = r'C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe'

def run_sql(sql):
    cmd = [mysql_exe, '-u', 'root', '-D', 'inotek_db', '-e', sql]
    p = subprocess.Popen(cmd, stdout=subprocess.PIPE, stderr=subprocess.PIPE, text=True, encoding='utf-8')
    out, err = p.communicate()
    if p.returncode != 0:
        print("SQL Error:", err)
    return out

# Define target taxonomy data
categories = [
    {"name": "Event & Munas", "slug": "event-munas", "description": "Agenda pertemuan, musyawarah nasional, dan workshop keamanan siber."},
    {"name": "Kemitraan & BSSN", "slug": "kemitraan-bssn", "description": "Kolaborasi strategis dengan BSSN, kementerian, dan industri."},
    {"name": "Riset & Inovasi", "slug": "riset-inovasi", "description": "Riset ilmiah mutakhir, protokol keamanan, dan inovasi kampus."},
    {"name": "Teknologi & SOC", "slug": "teknologi-soc", "description": "Teknologi deteksi dini, insiden siber, dan operasional SOC."},
    {"name": "Warta Konsorsium", "slug": "warta-konsorsium", "description": "Buletin berkala, susunan pengurus, dan warta anggota konsorsium."}
]

# Map post ID -> (category slug, list of tag names)
post_taxonomies = {
    4109: ("event-munas", ["Munas", "Kolaborasi Riset", "Siber Nasional", "Kesiapsiagaan"]),
    4105: ("event-munas", ["SOC", "Workshop", "Best Practices", "Industri"]),
    4104: ("kemitraan-bssn", ["BSSN", "Kemitraan", "Cybersecurity", "Regulasi"]),
    4103: ("event-munas", ["Honeypot", "Conference", "Threat Intelligence"]),
    4102: ("riset-inovasi", ["IPv6", "APJII", "Security Report", "Riset Kampus"]),
    4101: ("teknologi-soc", ["AI Framework", "Edge Computing", "Teknologi", "Deteksi Dini"]),
    4100: ("riset-inovasi", ["Quantum Computing", "Error Correction", "Kriptografi", "Riset Kampus"]),
    4099: ("warta-konsorsium", ["Ancaman Siber", "Edukasi", "Keamanan Kampus"]),
    4098: ("warta-konsorsium", ["Kepengurusan", "Struktur Organisasi", "SK Mandat"]),
    4097: ("event-munas", ["Munas", "Maranatha", "Konsorsium", "Kolaborasi"]),
    4096: ("event-munas", ["Munas", "Musyawarah Nasional", "Jejaring Kampus"]),
    4095: ("kemitraan-bssn", ["BSSN", "Audiensi", "Munas", "Sinergi Nasional"]),
    4094: ("teknologi-soc", ["Web Defacement", "Incident Response", "Hacking", "Edukasi"]),
    4093: ("kemitraan-bssn", ["Indosat", "Academic Defense", "Managed Services", "Resilience"])
}

print("Executing taxonomy updates...")

# 1. Insert or update categories
for cat in categories:
    sql = f"""
    INSERT INTO inotek_db.wp_terms (name, slug, term_group)
    VALUES ('{cat["name"]}', '{cat["slug"]}', 0)
    ON DUPLICATE KEY UPDATE name = '{cat["name"]}';
    """
    run_sql(sql)
    
    # Get term_id
    out = run_sql(f"SELECT term_id FROM inotek_db.wp_terms WHERE slug = '{cat['slug']}';")
    lines = out.strip().splitlines()
    if len(lines) > 1:
        term_id = int(lines[1].strip())
        run_sql(f"""
        INSERT INTO inotek_db.wp_term_taxonomy (term_id, taxonomy, description, parent, count)
        VALUES ({term_id}, 'category', '{cat["description"]}', 0, 0)
        ON DUPLICATE KEY UPDATE taxonomy = 'category', description = '{cat["description"]}';
        """)

# 2. Collect all unique tags and insert
all_tags = set()
for pid, (c_slug, tags) in post_taxonomies.items():
    for t in tags:
        all_tags.add(t)

import re
def slugify(text):
    text = text.lower()
    text = re.sub(r'[^a-z0-9]+', '-', text).strip('-')
    return text

for tag_name in all_tags:
    tag_slug = slugify(tag_name)
    run_sql(f"""
    INSERT INTO inotek_db.wp_terms (name, slug, term_group)
    VALUES ('{tag_name}', '{tag_slug}', 0)
    ON DUPLICATE KEY UPDATE name = '{tag_name}';
    """)
    
    out = run_sql(f"SELECT term_id FROM inotek_db.wp_terms WHERE slug = '{tag_slug}';")
    lines = out.strip().splitlines()
    if len(lines) > 1:
        term_id = int(lines[1].strip())
        run_sql(f"""
        INSERT INTO inotek_db.wp_term_taxonomy (term_id, taxonomy, description, parent, count)
        VALUES ({term_id}, 'post_tag', '', 0, 0)
        ON DUPLICATE KEY UPDATE taxonomy = 'post_tag';
        """)

# 3. Associate posts with categories and tags
for pid, (c_slug, tags) in post_taxonomies.items():
    # Remove old category and tag relationships for this post
    run_sql(f"""
    DELETE tr FROM inotek_db.wp_term_relationships tr
    JOIN inotek_db.wp_term_taxonomy tt ON tr.term_taxonomy_id = tt.term_taxonomy_id
    WHERE tr.object_id = {pid} AND tt.taxonomy IN ('category', 'post_tag');
    """)
    
    # Get category term_taxonomy_id
    out = run_sql(f"""
    SELECT tt.term_taxonomy_id FROM inotek_db.wp_term_taxonomy tt
    JOIN inotek_db.wp_terms t ON tt.term_id = t.term_id
    WHERE t.slug = '{c_slug}' AND tt.taxonomy = 'category';
    """)
    lines = out.strip().splitlines()
    if len(lines) > 1:
        cat_tt_id = int(lines[1].strip())
        run_sql(f"INSERT IGNORE INTO inotek_db.wp_term_relationships (object_id, term_taxonomy_id, term_order) VALUES ({pid}, {cat_tt_id}, 0);")
        
    # Link tags
    for tag_name in tags:
        tag_slug = slugify(tag_name)
        out = run_sql(f"""
        SELECT tt.term_taxonomy_id FROM inotek_db.wp_term_taxonomy tt
        JOIN inotek_db.wp_terms t ON tt.term_id = t.term_id
        WHERE t.slug = '{tag_slug}' AND tt.taxonomy = 'post_tag';
        """)
        lines = out.strip().splitlines()
        if len(lines) > 1:
            tag_tt_id = int(lines[1].strip())
            run_sql(f"INSERT IGNORE INTO inotek_db.wp_term_relationships (object_id, term_taxonomy_id, term_order) VALUES ({pid}, {tag_tt_id}, 0);")

# 4. Update counts in wp_term_taxonomy
run_sql("""
UPDATE inotek_db.wp_term_taxonomy tt
SET count = (
    SELECT COUNT(*) FROM inotek_db.wp_term_relationships tr
    WHERE tr.term_taxonomy_id = tt.term_taxonomy_id
);
""")

print("Taxonomy updates completed successfully!")
