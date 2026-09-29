# -*- coding: utf-8 -*-
import json
import re

with open('inotek-child/assets/js/acadcsirt-lang.js', 'r', encoding='utf-8') as f:
    text = f.read()

start_marker = 'var newsBilingualRegistry = {'
end_marker = '  function findNewsData'

start_idx = text.find(start_marker)
end_idx = text.find(end_marker, start_idx)

registry_chunk = text[start_idx:end_idx]

# Extract matches for each key
key_matches = {}
for m in re.finditer(r'\"([a-zA-Z0-9_-]+)\":\s*\{\s*matches:\s*(\[[^\]]+\])', registry_chunk):
    key = m.group(1)
    matches_raw = m.group(2)
    key_matches[key] = eval(matches_raw)

print(f"Extracted matches for {len(key_matches)} keys:")
for k, v in key_matches.items():
    print(f"  {k}: {v}")
