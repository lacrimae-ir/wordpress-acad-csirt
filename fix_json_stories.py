# -*- coding: utf-8 -*-
"""
Fix #acadAllStoriesData JSON in front-page.php
The re.sub call in apply_news_bilingual.py converted \n sequences to literal
newlines inside JSON string values, which caused JSON.parse to fail in the browser.
This script uses a direct string replacement (no re.sub) to safely inject JSON.
"""
import json
import os

repo_root = r'c:\Users\bunga\Downloads\themeforest-93W52bdh-inotek-it-solution-wordpress-theme\inotek-it-solution-wordpress-theme'
front_php_path = os.path.join(repo_root, 'inotek-child', 'front-page.php')

# Load bilingual articles (18 items)
with open(os.path.join(repo_root, 'bilingual_articles.json'), 'r', encoding='utf-8') as f:
    bilingual_articles = json.load(f)

# Load stories_dump for base metadata (image, link, category_slug)
with open(os.path.join(repo_root, 'stories_dump.json'), 'r', encoding='utf-8') as f:
    base_stories = json.load(f)

# Rebuild storiesData with Indonesian as default
updated_stories_data = {}
for sid, base in base_stories.items():
    entry = dict(base)
    if sid in bilingual_articles:
        id_data = bilingual_articles[sid]['id']
        entry['title'] = id_data['title']
        entry['category'] = id_data['category']
        entry['date'] = id_data['date']
        entry['author'] = id_data['author']
        entry['excerpt'] = id_data['excerpt']
        entry['content'] = id_data['content']
    updated_stories_data[sid] = entry

# Serialize to JSON — python json.dumps properly escapes \n, \t, etc. as \\n, \\t
stories_data_json = json.dumps(updated_stories_data, ensure_ascii=False, separators=(',', ':'))

# Read front-page.php
with open(front_php_path, 'r', encoding='utf-8') as f:
    front_php = f.read()

# Find the script block boundaries using direct string search (NOT re.sub to avoid backslash issues)
OPEN_TAG = '<script type="application/json" id="acadAllStoriesData">'
CLOSE_TAG = '</script>'

start_idx = front_php.find(OPEN_TAG)
if start_idx == -1:
    print("ERROR: Could not find #acadAllStoriesData script tag in front-page.php")
    exit(1)

content_start = start_idx + len(OPEN_TAG)
end_idx = front_php.find(CLOSE_TAG, content_start)
if end_idx == -1:
    print("ERROR: Could not find closing </script> after #acadAllStoriesData")
    exit(1)

# Replace the JSON content directly (safe string slicing, no re.sub)
front_php_updated = (
    front_php[:content_start]
    + '\n' + stories_data_json + '\n    '
    + front_php[end_idx:]
)

with open(front_php_path, 'w', encoding='utf-8') as f:
    f.write(front_php_updated)

print("Successfully updated #acadAllStoriesData in front-page.php")
print(f"  JSON length: {len(stories_data_json)} chars")
print(f"  Stories count: {len(updated_stories_data)}")

# Verify the JSON is valid
try:
    test = json.loads(stories_data_json)
    print(f"  JSON validation: PASSED ({len(test)} stories)")
except Exception as e:
    print(f"  JSON validation: FAILED - {e}")

# Verify no literal newlines inside string values
import re
# Check for unescaped newlines in JSON string (literal 0x0A inside "..." with odd number of preceding backslashes)
sample = stories_data_json[:1000]
if '\n' in sample:
    print("  WARNING: Literal newline found in first 1000 chars of JSON (likely in multi-line string)")
else:
    print("  No literal newlines in first 1000 chars. Good.")

print("Done.")
