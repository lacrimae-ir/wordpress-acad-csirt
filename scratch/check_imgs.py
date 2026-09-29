import json, re

# Check front-page.php
with open('inotek-child/front-page.php', 'r', encoding='utf-8') as f:
    fp_content = f.read()

m = re.search(r'<script type="application/json" id="acadAllStoriesData">(.*?)</script>', fp_content, re.DOTALL)
if m:
    data = json.loads(m.group(1))
    print(f'=== Stories in front-page.php ({len(data)} items) ===')
    for k, v in data.items():
        imgs = re.findall(r'<img[^>]+src=["\']([^"\']+)["\']', v.get('content', ''))
        if imgs or 'acad-csirt.org' in v.get('image', ''):
            print(f'Story {k}: hero={v.get("image")}')
            for img in imgs:
                print(f'   body img: {img}')

# Check acadcsirt-lang.js
with open('inotek-child/assets/js/acadcsirt-lang.js', 'r', encoding='utf-8') as f:
    js_content = f.read()

print('\n=== acad-csirt.org image occurrences in acadcsirt-lang.js ===')
for m in re.finditer(r'src=["\'](https?://acad-csirt\.org/[^"\']+)["\']', js_content):
    print(m.group(1))

# Check home.php
with open('inotek-child/home.php', 'r', encoding='utf-8') as f:
    home_content = f.read()

m = re.search(r'<script type="application/json" id="acadAllStoriesData">(.*?)</script>', home_content, re.DOTALL)
if m:
    data = json.loads(m.group(1))
    print(f'\n=== Stories in home.php ({len(data)} items) ===')
    for k, v in data.items():
        imgs = re.findall(r'<img[^>]+src=["\']([^"\']+)["\']', v.get('content', ''))
        if imgs:
            print(f'Story {k}: hero={v.get("image")}')
            for img in imgs:
                print(f'   body img: {img}')
