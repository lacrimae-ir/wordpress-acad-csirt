import re

with open('cpanel-deployment/inotek_database_acad_csirt_org.sql', 'r', encoding='utf-8', errors='ignore') as f:
    text = f.read()

pattern = re.compile(r"\((\d+),\s*\d+,\s*'[^']*',\s*'[^']*',\s*'(?:[^'\\]|\\.)*',\s*'((?:[^'\\]|\\.)*)',\s*'(?:[^'\\]|\\.)*',\s*'([^']*)',\s*'[^']*',\s*'[^']*',\s*'[^']*',\s*'([^']*)',\s*'[^']*',\s*'[^']*',\s*'[^']*',\s*'[^']*',\s*'(?:[^'\\]|\\.)*',\s*\d+,\s*'[^']*',\s*\d+,\s*'elementor-hf'", re.DOTALL)

for m in pattern.finditer(text):
    print(f"ID: {m.group(1):5} | Slug: {m.group(4):25} | Title: {m.group(2)}")
