import re

with open('cpanel-deployment/inotek_database_export.sql', 'r', encoding='utf-8', errors='ignore') as f:
    content = f.read()

pattern = re.compile(r's:(\d+):\\*"([^"\\]*localhost/inotek[^"\\]*)\\*"')
matches = pattern.findall(content)
print(f"Escaped serialized string matches: {len(matches)}")
for m in matches[:10]:
    print(m)
