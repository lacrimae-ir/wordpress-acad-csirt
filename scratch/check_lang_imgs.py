import re

with open('inotek-child/assets/js/acadcsirt-lang.js', 'r', encoding='utf-8') as f:
    lang_js = f.read()

matches = re.findall(r'src=\\*"([^\\"]+)', lang_js)
print('Total matches:', len(matches))
for m in sorted(set(matches)):
    if any(ext in m.lower() for ext in ['.jpg', '.jpeg', '.png', '.webp', '.gif', 'uploads', 'acad-csirt.org']):
        print('  ', m)
