import re

with open('cpanel-deployment/inotek_database_acad_csirt_org.sql', 'r', encoding='utf-8', errors='ignore') as f:
    text = f.read()

# Let's search wp_terms and wp_term_taxonomy
# INSERT INTO `wp_terms` VALUES (term_id, name, slug, term_group)
# INSERT INTO `wp_term_taxonomy` VALUES (term_taxonomy_id, term_id, taxonomy, description, parent, count)

tax_pattern = re.compile(r"\((\d+),\s*(\d+),\s*'([^']*)',\s*'(?:[^'\\]|\\.)*',\s*\d+,\s*(\d+)\)")
terms_pattern = re.compile(r"\((\d+),\s*'((?:[^'\\]|\\.)*)',\s*'([^']*)',\s*\d+\)")

terms_dict = {}
for m in terms_pattern.finditer(text):
    terms_dict[m.group(1)] = (m.group(2), m.group(3))

print("=== TAXONOMIES IN DATABASE ===")
for m in tax_pattern.finditer(text):
    term_id = m.group(2)
    taxonomy = m.group(3)
    count = m.group(4)
    if taxonomy in ['project-category', 'service-category', 'project-tag', 'category', 'post_tag']:
        t_name, t_slug = terms_dict.get(term_id, ('Unknown', 'Unknown'))
        print(f"Tax: {taxonomy:20} | ID: {term_id:4} | Slug: {t_slug:20} | Name: {t_name} (Count: {count})")
