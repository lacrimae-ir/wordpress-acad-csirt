import urllib.request
import re
import ssl

ctx = ssl.create_default_context()
ctx.check_hostname = False
ctx.verify_mode = ssl.CERT_NONE

req = urllib.request.Request('https://acad-csirt.org/blog/', headers={'User-Agent': 'Mozilla/5.0'})
try:
    with urllib.request.urlopen(req, context=ctx, timeout=10) as res:
        html = res.read().decode('utf-8', errors='ignore')
        title = re.search(r'<title>(.*?)</title>', html, re.IGNORECASE)
        canonical = re.search(r'<link[^>]+rel=[\'"]canonical[\'"][^>]+href=[\'"]([^\'"]+)[\'"]', html, re.IGNORECASE)
        print("Title:", title.group(1) if title else "NO TITLE")
        print("Canonical:", canonical.group(1) if canonical else "NO CANONICAL")
except Exception as e:
    print("Error:", e)
