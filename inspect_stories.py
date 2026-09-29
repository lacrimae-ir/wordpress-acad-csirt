import json
import re

with open(r'inotek-child/front-page.php', 'r', encoding='utf-8') as f:
    content = f.read()

m = re.search(r'<script type="application/json" id="acadAllStoriesData">\s*({.*?})\s*</script>', content, re.DOTALL)
if m:
    data = json.loads(m.group(1))
    for k, v in data.items():
        title = v.get('title', '')
        c = v.get('content', '')[:100].replace('\n', ' ')
        print(f"[{k}] {title[:40]} | Body: {c[:60]}")
