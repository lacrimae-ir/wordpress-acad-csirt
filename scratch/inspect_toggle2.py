import urllib.request
import re

url = "http://localhost/inotek/direktori-kampus/"
req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0'})
with urllib.request.urlopen(req) as resp:
    html = resp.read().decode('utf-8', errors='ignore')

# Check inline styles in template-directory.php
for st in re.findall(r'<style[^>]*>(.*?)</style>', html, re.DOTALL):
    if 'island-mobile' in st or 'dirMobile' in st:
        print("FOUND IN INLINE STYLE:")
        for line in st.split('\n'):
            if 'island-mobile' in line or 'dirMobile' in line or 'drawer' in line:
                print("  ", line)

# Check all loaded CSS URLs
css_urls = re.findall(r'<link[^>]+rel=[\'"]stylesheet[\'"][^>]+href=[\'"]([^\'"]+)[\'"]', html)
print("\nLoaded CSS URLs:")
for u in css_urls:
    if 'acadcsirt' in u:
        print("  ", u)
