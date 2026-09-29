import json
import re

with open(r'inotek-child/front-page.php', 'r', encoding='utf-8') as f:
    content = f.read()

m = re.search(r'<script type="application/json" id="acadAllStoriesData">\s*({.*?})\s*</script>', content, re.DOTALL)
if m:
    with open('stories_dump.json', 'w', encoding='utf-8') as out:
        out.write(m.group(1))
    print('Dumped successfully!')
else:
    print('Pattern not found')
