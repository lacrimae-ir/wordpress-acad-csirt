import re

with open('inotek-child/assets/js/acadcsirt-lang.js', 'r', encoding='utf-8') as f:
    js_content = f.read()

matches = re.findall(r'style=\\"[^\\"]*\\"', js_content, re.IGNORECASE)
for m in matches:
    if any(k in m.lower() for k in ['background', 'color', '#f', '#e', '#3', '#0']):
        print('LANG JS:', m)
