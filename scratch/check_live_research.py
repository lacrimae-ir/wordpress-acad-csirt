import urllib.request
import re

url = 'https://acad-csirt.org/category/research/'
req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0'})
try:
    with urllib.request.urlopen(req, timeout=10) as resp:
        html = resp.read().decode('utf-8', errors='ignore')

    cards = re.findall(r'<article class=[\'"]acad-blog-card[\'"]>(.*?)</article>', html, re.DOTALL)
    print(f"Total articles on /category/research/: {len(cards)}")
    for i, c in enumerate(cards):
        title = re.search(r'<h3 class=[\'"]acad-card-title[\'"]>.*?<a[^>]*>(.*?)</a>', c, re.DOTALL)
        t_text = title.group(1).strip() if title else 'Unknown'
        has_img = '<img ' in c
        img_src = re.search(r'<img[^>]+src=[\'"]([^\'"]+)[\'"]', c)
        src_text = img_src.group(1) if img_src else 'FALLBACK (NO IMAGE)'
        print(f"Post {i+1}: {t_text}")
        print(f"  -> Image: {src_text}")

except Exception as e:
    print("Error:", e)
