# -*- coding: utf-8 -*-
with open('inotek-child/assets/js/acadcsirt-home.js', 'r', encoding='utf-8') as f:
    h_text = f.read()

print("home.js has leadingH1 remove:", "leadingH1.remove()" in h_text)
print("home.js has bilingual reading time:", 'currentLang === "en" ? " min read" : " mnt baca"' in h_text)

with open('inotek-child/front-page.php', 'r', encoding='utf-8') as f:
    f_text = f.read()

print("front-page.php has indonesian post-141 title:", "Melampaui Perangkat Teknis" in f_text)
print("front-page.php has indonesian post-12 title:", "Tim Riset ACAD-CSIRT Capai Terobosan Baru dalam Koreksi Kesalahan Kuantum" in f_text)
print("front-page.php #acadAllStoriesData has indonesian post-141:", '"post-141": {"id": "post-141", "title": "Melampaui Perangkat Teknis' in f_text)
