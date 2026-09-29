import re

with open('cpanel-deployment/inotek_database_export.sql', 'r', encoding='utf-8', errors='ignore') as f:
    text = f.read()

# Let's find what tables have 'designing'
tables = re.findall(r'INSERT INTO `([^`]+)`.*?(?=INSERT INTO `|$)', text, re.DOTALL)
print(f"Total tables: {len(tables)}")

for t in text.split("INSERT INTO `"):
    if not t.strip(): continue
    table_name = t[:t.find('`')]
    if 'designing' in t.lower():
        print(f"Table `{table_name}` has 'designing'")
        # print specific matching lines/snippets
        for m in re.finditer(r'.{0,60}designing.{0,60}', t, re.IGNORECASE):
            print("   ->", m.group(0).replace('\n', ' '))
