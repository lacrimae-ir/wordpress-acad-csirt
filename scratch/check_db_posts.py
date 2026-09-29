import pymysql
import re

try:
    conn = pymysql.connect(host='localhost', user='root', password='', db='inotek')
    cur = conn.cursor()
    cur.execute("SELECT ID, post_title, post_name, post_content FROM wp_posts WHERE post_type = 'post' AND post_status = 'publish'")
    rows = cur.fetchall()
    for row in rows:
        pid, title, slug, content = row
        imgs = re.findall(r'<img[^>]+src=["\']([^"\']+)["\']', content)
        if imgs:
            print(f"=== POST {pid}: {title} ({slug}) ===")
            for img in imgs:
                print('   IMG:', img)
    conn.close()
except Exception as e:
    print('DB query failed:', e)
