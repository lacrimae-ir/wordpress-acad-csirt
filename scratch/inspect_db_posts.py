import mysql.connector

conn = mysql.connector.connect(host='127.0.0.1', user='root', password='', database='wordpress_inotek')
cursor = conn.cursor(dictionary=True)
cursor.execute("SELECT ID, post_title, post_name FROM wp_posts WHERE post_type='post' AND post_status='publish'")
rows = cursor.fetchall()
for r in rows:
    print(r['ID'], r['post_name'], r['post_title'][:40])
