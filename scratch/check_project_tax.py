import re

with open('cpanel-deployment/inotek_database_acad_csirt_org.sql', 'r', encoding='utf-8', errors='ignore') as f:
    text = f.read()

tax_pattern = re.compile(r"\((\d+),\s*(\d+),\s*'([^']*)',\s*'(?:[^'\\]|\\.)*',\s*\d+,\s*(\d+)\)")
terms_pattern = re.compile(r"\((\d+),\s*'((?:[^'\\]|\\.)*)',\s*'([^']*)',\s*\d+\)")

terms_dict = {}
for m in terms_pattern.finditer(text):
    terms_dict[m.group(1)] = (m.group(2), m.group(3))

for m in tax_pattern.finditer(text):
    term_id = m.group(2)
    taxonomy = m.group(3)
    count = m.group(4)
    if 'project' in taxonomy or 'service' in taxonomy:
        t_name, t_slug = terms_dict.get(term_id, ('Unknown', 'Unknown'))
        print(f"Tax: {taxonomy:20} | ID: {term_id:4} | Slug: {t_slug:25} | Name: {t_name} (Count: {count})")
