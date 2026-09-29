import urllib.request
import re

req = urllib.request.Request('https://acad-csirt.org/', headers={'User-Agent': 'Mozilla/5.0'})
html = urllib.request.urlopen(req).read().decode('utf-8')
matches = re.findall(r'wp-content/themes/([^/"\']+)', html)
print('Themes referenced:', set(matches))
