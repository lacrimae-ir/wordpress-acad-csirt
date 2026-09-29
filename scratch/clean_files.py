import re

def clean_text(text):
    # 1. Backgrounds
    text = re.sub(r'background-color:\s*#fcfcfc;?', 'background: rgba(255, 255, 255, 0.04); border-left: 4px solid #E06341;', text, flags=re.IGNORECASE)
    text = re.sub(r'background:\s*#f9f9f9;?', 'background: rgba(255, 255, 255, 0.04);', text, flags=re.IGNORECASE)
    text = re.sub(r'background-color:\s*#f9f9f9;?', 'background: rgba(255, 255, 255, 0.04);', text, flags=re.IGNORECASE)
    text = re.sub(r'background:\s*#f4f4f4;?', 'background: rgba(255, 255, 255, 0.04);', text, flags=re.IGNORECASE)
    text = re.sub(r'background-color:\s*#f2f2f2;?', 'background: rgba(224, 99, 65, 0.1);', text, flags=re.IGNORECASE)

    # 2. Colors
    text = re.sub(r'color:\s*#000;?\s*', '', text, flags=re.IGNORECASE)
    text = re.sub(r'color:\s*#333;?\s*', '', text, flags=re.IGNORECASE)
    text = re.sub(r'color:\s*#444;?\s*', '', text, flags=re.IGNORECASE)
    text = re.sub(r'color:\s*#555;?\s*', '', text, flags=re.IGNORECASE)
    text = re.sub(r'color:\s*#666;?\s*', '', text, flags=re.IGNORECASE)

    # 3. Borders
    text = re.sub(r'border-left:\s*4px solid #444;?', 'border-left: 4px solid #E06341;', text, flags=re.IGNORECASE)
    text = re.sub(r'border-left:\s*3px solid #333;?', 'border-left: 3px solid #E06341;', text, flags=re.IGNORECASE)
    text = re.sub(r'border-left:\s*5px solid #004085;?', 'border-left: 4px solid #E06341;', text, flags=re.IGNORECASE)
    text = re.sub(r'border-bottom:\s*1px solid #000;?', 'border-bottom: 1px solid rgba(255, 255, 255, 0.15);', text, flags=re.IGNORECASE)
    text = re.sub(r'border-top:\s*1px solid #000;?', 'border-top: 1px solid rgba(255, 255, 255, 0.15);', text, flags=re.IGNORECASE)
    text = re.sub(r'border-top:\s*1px solid #eee;?', 'border-top: 1px solid rgba(255, 255, 255, 0.1);', text, flags=re.IGNORECASE)
    text = re.sub(r'border-bottom:\s*1px solid #ddd;?', 'border-bottom: 1px solid rgba(255, 255, 255, 0.1);', text, flags=re.IGNORECASE)
    text = re.sub(r'border:\s*1px solid #ddd;?', 'border: 1px solid rgba(255, 255, 255, 0.12);', text, flags=re.IGNORECASE)
    text = re.sub(r'border:\s*1px solid #eee;?', 'border: 1px solid rgba(255, 255, 255, 0.1);', text, flags=re.IGNORECASE)

    return text

files = [
    'inotek-child/assets/js/acadcsirt-lang.js',
    'inotek-child/front-page.php',
    'stories_dump.json'
]

for fpath in files:
    with open(fpath, 'r', encoding='utf-8') as f:
        content = f.read()
    new_content = clean_text(content)
    if content != new_content:
        with open(fpath, 'w', encoding='utf-8') as f:
            f.write(new_content)
        print(f"Updated {fpath}")
    else:
        print(f"No changes for {fpath}")
