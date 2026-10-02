import urllib.request
import re

req = urllib.request.Request('https://acad-csirt.org', headers={'User-Agent': 'Mozilla/5.0'})
html = urllib.request.urlopen(req, timeout=10).read().decode('utf-8')

m = re.search(r'<style id="acadIslandNavbarStyle">(.*?)</style>', html, re.DOTALL)
if m:
    s = m.group(1)
    print("Length of acadIslandNavbarStyle on live:", len(s))
    for line in s.split('\n'):
        if 'display' in line or 'mobile-toggle' in line or '1080' in line:
            print(line.strip())
else:
    print("acadIslandNavbarStyle NOT found on live!")
