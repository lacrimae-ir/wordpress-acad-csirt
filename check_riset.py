# -*- coding: utf-8 -*-
with open('inotek-child/front-page.php', 'r', encoding='utf-8') as f:
    front_text = f.read()

import re
matches = re.findall(r'riset-[a-z-]+', front_text)
print("Riset matches in front-page.php:", set(matches))
