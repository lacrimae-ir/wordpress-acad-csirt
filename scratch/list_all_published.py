import re

with open('cpanel-deployment/inotek_database_export.sql', 'r', encoding='utf-8', errors='ignore') as f:
    text = f.read()

# Let's find all published posts
# In wp_posts: ID, post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_password, post_name, to_ping, pinged, post_modified, post_modified_gmt, post_content_filtered, post_parent, guid, menu_order, post_type, post_mime_type, comment_count

# Let's split wp_posts insert
posts_sql = text[text.find("INSERT INTO `wp_posts`") : text.find("INSERT INTO `wp_termmeta`")]
entries = re.findall(r"\((\d+),\d+,[^,]+,[^,]+,.*?'([^']+)',.*?'(publish)',.*?'([^']*)',.*?'(post|page|inotek_service|inotek_project|product|elementor_library)'", posts_sql)

print(f"Total found: {len(entries)}")
pages = []
for pid, title, status, slug, ptype in entries:
    print(f"[{ptype}] ID: {pid} | Title: {title} | Slug: {slug}")
