with open('cpanel-deployment/inotek_database_acad_csirt_org.sql', 'r', encoding='utf-8', errors='ignore') as f:
    sql = f.read()

import re
for opt in ['page_for_posts', 'page_on_front', 'show_on_front', 'blogdescription', 'blogname']:
    m = re.search(r"\('" + opt + r"',\s*'([^']*)'", sql)
    if not m:
        m = re.search(r",'" + opt + r"','([^']*)'", sql)
    if m:
        print(f"{opt}: {m.group(1)}")
    else:
        print(f"{opt}: NOT FOUND")
