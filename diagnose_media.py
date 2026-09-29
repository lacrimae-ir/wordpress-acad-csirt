import json, re

with open('bilingual_articles.json', 'r', encoding='utf-8') as f:
    a = json.load(f)

en = a['post-93']['en']['content']

# The outer wrapper div at pos 644 wraps the inner div at pos 767
# Both have identical styling. Remove OUTER, keep INNER content.
# Strategy: find the outer div and its matching close, then unwrap it.

OUTER_TAG = '<div style="margin-bottom: 30px; text-align: center; background: #f4f4f4; padding: 10px; border: 1px solid #ddd;">\n        <div style="margin-bottom: 30px; text-align: center; background: #f4f4f4; padding: 10px; border: 1px solid #ddd;">'

INNER_ONLY = '<div style="margin-bottom: 30px; text-align: center; background: #f4f4f4; padding: 10px; border: 1px solid #ddd;">'

if OUTER_TAG in en:
    # Also need to remove the extra closing </div> at the end
    # Current: </div>\n    </div>  (inner close + outer close)
    # Target:  </div>              (just inner close)
    en_fixed = en.replace(OUTER_TAG, INNER_ONLY, 1)
    # Remove the extra closing </div> that was part of the outer wrapper
    # It appears right after the inner block's </div>
    # The pattern: </div>\n    </div> where the second </div> is the outer close
    en_fixed = en_fixed.replace(
        '    </div>\n    </div>\n\n    <div style="margin-bottom: 30px; text-align: center;">',
        '    </div>\n\n    <div style="margin-bottom: 30px; text-align: center;">',
        1
    )
    print("Fixed! Containers now:", len(re.findall(r'background.*?f4f4f4', en_fixed)))
    # Verify structure
    yt_idx = en_fixed.find('youtube.com')
    print("\nYouTube section after fix:")
    print(en_fixed[max(0,yt_idx-200):yt_idx+400])
    a['post-93']['en']['content'] = en_fixed
else:
    print("Exact pattern not found, trying alternative...")
    # Try finding by position - get the first f4f4f4 div and check if it immediately contains another
    containers = list(re.finditer(r'<div style="margin-bottom: 30px; text-align: center; background: #f4f4f4; padding: 10px; border: 1px solid #ddd;">', en))
    print(f"f4f4f4 divs at positions: {[c.start() for c in containers]}")
    if len(containers) >= 2:
        # Check if second immediately follows first (with only whitespace between)
        gap = en[containers[0].end():containers[1].start()]
        print(f"Gap between them: {repr(gap)}")

with open('bilingual_articles.json', 'w', encoding='utf-8') as f:
    json.dump(a, f, ensure_ascii=False, indent=2)
print("Saved.")
