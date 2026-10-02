import urllib.request
import re

urls = [
    'https://acad-csirt.org',
    'https://acad-csirt.org/',
    'https://acad-csirt.org/?v=new'
]

headers = {
    'User-Agent': 'WhatsApp/2.21.12.21 A'
}

for u in urls:
    req = urllib.request.Request(u, headers=headers)
    try:
        with urllib.request.urlopen(req) as resp:
            html = resp.read().decode('utf-8', errors='ignore')
            print("URL:", u, "Final:", resp.geturl())
            for m in re.finditer(r'<meta[^>]+(?:property=[\"\']og:[^\"\']+[\"\']|name=[\"\']description[\"\'])[^>]*>', html, re.I):
                print(" ", m.group(0))
    except Exception as e:
        print("URL:", u, "Error:", e)
