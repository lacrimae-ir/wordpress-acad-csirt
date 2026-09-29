import re

with open('cpanel-deployment/inotek_database_acad_csirt_org.sql', 'r', encoding='utf-8', errors='ignore') as f:
    sql = f.read()

# Let's search for "blog" or "publikasi" in wp_posts
for line in sql.split('\n'):
    if 'INSERT INTO `wp_posts`' in line:
        # find tuples
        # each row has ID, post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt, post_status, comment_status, ping_status, post_password, post_name, ...
        # Let's find any post with post_name 'blog' or post_title containing 'Blog' or 'Publikasi'
        items = line.split("),(")
        for item in items:
            if 'blog' in item.lower() or 'publikasi' in item.lower() or 'warta' in item.lower():
                print(item[:300])
