import re

with open('cpanel-deployment/inotek_database_export.sql', 'r', encoding='utf-8', errors='ignore') as f:
    content = f.read()

# Find all matches of localhost/inotek
matches = [m.start() for m in re.finditer(re.escape('localhost/inotek'), content)]
print(f"Total occurrences of 'localhost/inotek': {len(matches)}")

for idx in matches:
    snippet = content[max(0, idx - 40):idx + 60]
    print("--- Snippet ---")
    print(snippet)
