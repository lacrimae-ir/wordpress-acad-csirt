import json, re

with open('stories_dump.json', 'r', encoding='utf-8') as f:
    data = json.load(f)

for sid, item in data.items():
    content = item.get('content', '')
    if 'background' in content.lower() or 'color:' in content.lower():
        print(f"=== {sid}: {item.get('title')} ===")
        matches = re.findall(r'style="[^"]*"', content, re.IGNORECASE)
        for m in matches:
            if any(k in m.lower() for k in ['background', 'color', '#f', '#e', '#3', '#0']):
                print('  ', m)
