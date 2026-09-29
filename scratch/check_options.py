import pymysql

conn = pymysql.connect(host='127.0.0.1', user='root', password='', db='inotek_db')
cur = conn.cursor()
cur.execute("SELECT option_name, option_value FROM wp_options WHERE option_name IN ('blogname', 'blogdescription', 'siteurl', 'home')")
for r in cur.fetchall():
    print(f"{r[0]} = {r[1]}")
conn.close()
