import urllib.request
import re

url = 'http://localhost/inotek/'
html = urllib.request.urlopen(url).read().decode('utf-8')

# Find all links and style tags in order
items = re.findall(r'(<link[^>]+stylesheet[^>]*>|<style[^>]*>.*?</style>)', html, re.DOTALL | re.IGNORECASE)

print(f"Total CSS items: {len(items)}")
for i, item in enumerate(items):
    if 'acadcsirt' in item or 'island' in item:
        # print first 100 chars
        clean = item.strip().split('\n')[0][:120]
        print(f"[{i}] {clean}")
