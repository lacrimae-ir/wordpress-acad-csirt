# -*- coding: utf-8 -*-
"""
Properly fix YouTube embed in post-93 EN content.
Extract ONLY the YouTube block (not the entire article wrapper) from ID content.
"""
import json, re

with open('bilingual_articles.json', 'r', encoding='utf-8') as f:
    articles = json.load(f)

pid = 'post-93'
id_content = articles[pid]['id']['content']
en_content = articles[pid]['en']['content']

print(f"EN content length: {len(en_content)}")
print(f"EN content first 300 chars:")
print(repr(en_content[:300]))
print()

# Extract ONLY the YouTube block from ID content using a targeted pattern:
# Match the outer div (with background/border styles) containing the iframe
yt_block_m = re.search(
    r'<div[^>]*(?:background|border)[^>]*>\s*'
    r'<div[^>]*padding-bottom[^>]*>\s*'
    r'<iframe[^>]*youtube[^>]*>.*?</iframe>\s*'
    r'</div>\s*'
    r'<p[^>]*>.*?</p>\s*'
    r'</div>',
    id_content,
    re.DOTALL
)

if yt_block_m:
    yt_block = yt_block_m.group(0)
    print(f"Extracted YouTube block ({len(yt_block)} chars):")
    print(repr(yt_block[:500]))
else:
    # Fallback: extract the inner responsive div with iframe + its outer wrapper
    yt_block_m = re.search(
        r'<div[^>]*padding-bottom:\s*56\.25%[^>]*>.*?</div>\s*(?:<p[^>]*>.*?</p>)?',
        id_content, re.DOTALL
    )
    if yt_block_m:
        inner = yt_block_m.group(0)
        # Get the outer wrapper div (one level up)
        start = id_content.rfind('<div', 0, yt_block_m.start())
        outer_end = id_content.find('</div>', yt_block_m.end())
        if outer_end != -1:
            yt_block = id_content[start:outer_end + 6]
        else:
            yt_block = inner
        print(f"Fallback YouTube block ({len(yt_block)} chars):")
        print(repr(yt_block[:400]))
    else:
        yt_block = None
        print("ERROR: Could not extract YouTube block from ID content")

if yt_block:
    # Check if the current EN content has a corrupted version (from previous bad fix)
    # The bad fix might have inserted the full ID body
    # Find and fix the EN content
    
    # Look for the bare iframe or any youtube embed in EN content  
    iframe_m = re.search(r'<iframe[^>]*youtube[^>]*>.*?</iframe>', en_content, re.DOTALL)
    if iframe_m:
        # Find the container wrapping this iframe in EN content
        # It might be wrapped in <div class="article-media-block"> or badly inside ID content block
        # Find the nearest div that opens before this iframe
        before = en_content[:iframe_m.start()]
        # Find the last <div ... (opening tag) before iframe
        last_open_div = list(re.finditer(r'<div[^>]*>', before))
        
        if last_open_div:
            div_start = last_open_div[-1].start()
            # Find matching close tag for this div
            chunk = en_content[div_start:]
            stack = 0
            div_end = None
            for tag_m in re.finditer(r'<(/?div)[^>]*>', chunk):
                if tag_m.group(1) == 'div':
                    stack += 1
                else:
                    stack -= 1
                if stack == 0:
                    div_end = div_start + tag_m.end()
                    break
            
            if div_end:
                old_block = en_content[div_start:div_end]
                print(f"\nOld block to replace ({len(old_block)} chars):")
                print(repr(old_block[:200]))
                
                # Replace old block with proper YouTube block  
                en_fixed = en_content[:div_start] + yt_block + en_content[div_end:]
                articles[pid]['en']['content'] = en_fixed
                print(f"\nFixed! New EN content length: {len(en_fixed)}")
                print("YouTube responsive wrapper present:", 'padding-bottom: 56.25%' in en_fixed)
            else:
                print("Could not find end of iframe container div")
        else:
            print("No div found before iframe in EN content")
    else:
        print("No YouTube iframe found in EN content")

with open('bilingual_articles.json', 'w', encoding='utf-8') as f:
    json.dump(articles, f, ensure_ascii=False, indent=2)
print("Saved.")
