import re
import os

fp = r'c:\Users\bunga\Downloads\themeforest-93W52bdh-inotek-it-solution-wordpress-theme\inotek-it-solution-wordpress-theme\inotek-child\front-page.php'

with open(fp, 'r', encoding='utf-8') as f:
    content = f.read()

pattern = r'(<p class="mini-tl-item-desc">[\s\S]*?</p>)(\s*)(<div class="mini-tl-item-meta">)'
matches = list(re.finditer(pattern, content))
print(f"Found {len(matches)} card descriptions")

replacement = r'''\1\2<button type="button" class="mini-tl-more-toggle" aria-expanded="false">
\2    <span class="tl-more-text">Selengkapnya</span>
\2    <i class="fa-solid fa-chevron-down"></i>
\2</button>\2\3'''

new_content = re.sub(pattern, replacement, content)

with open(fp, 'w', encoding='utf-8') as f:
    f.write(new_content)

print("Updated front-page.php successfully!")
