import urllib.request
import re

try:
    req = urllib.request.Request("https://umm.ac.id/", headers={'User-Agent': 'Mozilla/5.0'})
    html = urllib.request.urlopen(req, timeout=10).read().decode('utf-8', errors='ignore')
    imgs = re.findall(r'<img[^>]+src=["\']([^"\']+)["\']', html)
    print("UMM images:", [i for i in imgs if 'logo' in i.lower()])
except Exception as e:
    print("ERR:", e)

