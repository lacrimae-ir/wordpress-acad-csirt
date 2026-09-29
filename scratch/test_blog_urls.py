import urllib.request
import json
import ssl

ctx = ssl.create_default_context()
ctx.check_hostname = False
ctx.verify_mode = ssl.CERT_NONE

urls_to_test = [
    'https://acad-csirt.org/blog/',
    'https://acad-csirt.org/publikasi/',
    'https://acad-csirt.org/warta/',
    'https://acad-csirt.org/berita/',
    'https://acad-csirt.org/warta-siber-kampus/',
    'https://acad-csirt.org/publikasi-warta-siber-kampus/',
]

for url in urls_to_test:
    try:
        req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0'})
        res = urllib.request.urlopen(req, context=ctx, timeout=10)
        print(f"{url} -> HTTP {res.getcode()} (Final: {res.geturl()})")
    except urllib.error.HTTPError as e:
        print(f"{url} -> HTTP {e.code}")
    except Exception as e:
        print(f"{url} -> ERROR: {e}")
