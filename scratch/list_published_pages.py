with open('cpanel-deployment/inotek_database_acad_csirt_org.sql', 'r', encoding='utf-8', errors='ignore') as f:
    sql = f.read()

import re
# Look for posts in wp_posts
# Columns: ID, post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_password, post_name, to_ping, pinged, post_modified, post_modified_gmt, post_content_filtered, post_parent, guid, menu_order, post_type, post_mime_type, comment_count

# Let's extract with regex
pattern = re.compile(r"\((\d+),\s*\d+,\s*'[^']*',\s*'[^']*',\s*'(?:[^'\\]|\\.)*',\s*'((?:[^'\\]|\\.)*)',\s*'(?:[^'\\]|\\.)*',\s*'([^']*)',\s*'[^']*',\s*'[^']*',\s*'[^']*',\s*'([^']*)',\s*'[^']*',\s*'[^']*',\s*'[^']*',\s*'[^']*',\s*'(?:[^'\\]|\\.)*',\s*\d+,\s*'[^']*',\s*\d+,\s*'([^']*)'", re.DOTALL)

for m in pattern.finditer(sql):
    post_id = m.group(1)
    title = m.group(2)
    status = m.group(3)
    slug = m.group(4)
    post_type = m.group(5)
    
    if post_type in ['page', 'post']:
        print(f"ID: {post_id:5} | Type: {post_type:6} | Status: {status:7} | Slug: {slug:30} | Title: {title[:40]}")
