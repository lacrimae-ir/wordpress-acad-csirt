import re

with open('cpanel-deployment/inotek_database_export.sql', 'r', encoding='utf-8', errors='ignore') as f:
    text = f.read()

# Let's find all pages with post_type = 'page'
for line in text.splitlines():
    if 'INSERT INTO `wp_posts`' in line:
        for p in line.split('),('):
            if "'page'" in p and "'publish'" in p:
                # Extract post_name (slug) and post_title
                # In wp_posts: 0:id, 1:author, 2:date, 3:date_gmt, 4:content, 5:title, 6:excerpt, 7:status, 8:comment_status, 9:ping_status, 10:password, 11:name (slug)
                parts = p.split("','")
                if len(parts) >= 12:
                    pid = parts[0].split(",")[0].replace("(", "").strip()
                    title = parts[5] if len(parts) > 5 else ''
                    slug = parts[11] if len(parts) > 11 else ''
                    print(f"ID: {pid} | Slug: {slug} | Title: {title[:40]}")
