# -*- coding: utf-8 -*-
"""
Fix media mismatch between ID and EN content in bilingual_articles.json.
For posts where ID has more media than EN, extract media from ID content
and inject into EN content at matching structural positions.
"""
import json
import re
from html.parser import HTMLParser

# ─── Load data ─────────────────────────────────────────────────────────────────
with open('bilingual_articles.json', 'r', encoding='utf-8') as f:
    articles = json.load(f)

# ─── Helper: extract all block-level media elements from HTML ─────────────────
def extract_media_blocks(html):
    """
    Returns list of (before_text, media_html) tuples.
    'before_text' = how many text chars before this media element.
    """
    media = []
    # Find all standalone img tags (with surrounding wrapper context)
    for m in re.finditer(r'(<(?:figure|div)[^>]*>)?(<img [^>]+/?>)(</(?:figure|div)>)?', html):
        full = (m.group(1) or '') + m.group(2) + (m.group(3) or '')
        media.append({'html': full, 'pos': m.start(), 'type': 'img'})
    
    # Find all iframe/youtube embeds (possibly wrapped)
    for m in re.finditer(r'<(?:div|figure)[^>]*class=["\'][^"\']*(?:video|embed|youtube|iframe)[^"\']*["\'][^>]*>.*?</(?:div|figure)>',
                          html, re.DOTALL):
        media.append({'html': m.group(0), 'pos': m.start(), 'type': 'video'})
    # Also direct iframes
    for m in re.finditer(r'<iframe [^>]+>.*?</iframe>', html, re.DOTALL):
        already = any(abs(m.start() - x['pos']) < 200 for x in media)
        if not already:
            media.append({'html': m.group(0), 'pos': m.start(), 'type': 'iframe'})
    
    return sorted(media, key=lambda x: x['pos'])

def count_imgs_in(html):
    return len(re.findall(r'<img ', html or ''))

def count_yt_in(html):
    return len(re.findall(r'youtube\.com|youtu\.be', html or ''))

def inject_media_into_en(en_html, id_html):
    """
    Inject missing media from id_html into en_html.
    Strategy: extract media from ID, inject at proportional positions in EN paragraphs.
    """
    id_media = extract_media_blocks(id_html)
    
    # How many media are already in EN?
    en_imgs = count_imgs_in(en_html)
    en_yt = count_yt_in(en_html)
    
    # Determine what's missing
    missing_media = []
    for m in id_media:
        if m['type'] == 'img' and en_imgs <= 0:
            missing_media.append(m)
        elif m['type'] in ('video', 'iframe') and en_yt <= 0:
            missing_media.append(m)
        else:
            # Check if this exact img src is already in EN
            img_src_match = re.search(r'src=["\']([^"\']+)["\']', m['html'])
            if img_src_match:
                src = img_src_match.group(1)
                if src not in en_html:
                    missing_media.append(m)
            else:
                missing_media.append(m)
    
    if not missing_media:
        return en_html
    
    # Split EN content into paragraphs/sections to find insertion points
    # Find all block-level element boundaries in EN
    blocks = list(re.finditer(r'</p>|</h[1-6]>|</div>|</figure>', en_html))
    
    if not blocks:
        # Just append at end
        result = en_html
        for m in missing_media:
            result += '\n<div class="article-media-block">\n' + m['html'] + '\n</div>\n'
        return result
    
    # Proportional insertion: distribute missing media across the content
    result = en_html
    id_total_len = len(id_html)
    
    # Build list of (insertion_offset_in_result, media_html) sorted by offset desc
    insertions = []
    for med in missing_media:
        # Find proportional position in EN content
        ratio = med['pos'] / max(1, id_total_len)
        en_target_pos = int(ratio * len(en_html))
        
        # Find the nearest block end after en_target_pos
        best_match = None
        for b in blocks:
            if b.end() >= en_target_pos:
                best_match = b.end()
                break
        if best_match is None:
            best_match = len(en_html) - 10  # Near end
        
        insertions.append((best_match, med['html']))
    
    # Apply insertions from end to start (to preserve positions)
    insertions.sort(key=lambda x: x[0], reverse=True)
    for pos, mhtml in insertions:
        result = result[:pos] + '\n<div class="article-media-block">\n' + mhtml + '\n</div>\n' + result[pos:]
    
    return result

# ─── Posts with known media mismatch ─────────────────────────────────────────
MISMATCHED = ['post-93', 'post-71', 'post-85']

for pid in MISMATCHED:
    if pid not in articles:
        print(f"SKIP {pid}: not in bilingual_articles")
        continue
    
    id_content = articles[pid]['id']['content'] or ''
    en_content = articles[pid]['en']['content'] or ''
    
    id_imgs = count_imgs_in(id_content)
    en_imgs_before = count_imgs_in(en_content)
    id_yt = count_yt_in(id_content)
    en_yt_before = count_yt_in(en_content)
    
    print(f"\n=== {pid} ===")
    print(f"  Before: ID imgs={id_imgs}, yt={id_yt} | EN imgs={en_imgs_before}, yt={en_yt_before}")
    
    updated_en = inject_media_into_en(en_content, id_content)
    
    en_imgs_after = count_imgs_in(updated_en)
    en_yt_after = count_yt_in(updated_en)
    print(f"  After:  EN imgs={en_imgs_after}, yt={en_yt_after}")
    
    articles[pid]['en']['content'] = updated_en

# ─── Save updated bilingual_articles.json ────────────────────────────────────
with open('bilingual_articles.json', 'w', encoding='utf-8') as f:
    json.dump(articles, f, ensure_ascii=False, indent=2)

print("\n✅ bilingual_articles.json updated.")
print("Next: re-run apply_news_bilingual.py (registry rebuild) and fix_json_stories.py, then sync_files.py")
