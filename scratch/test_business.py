import urllib.request

req = urllib.request.Request('https://acad-csirt.org/project-category/business/', headers={'User-Agent': 'Mozilla/5.0'})
try:
    res = urllib.request.urlopen(req)
    html = res.read().decode('utf-8', errors='ignore')
    import re
    title = re.findall(r'<title>(.*?)</title>', html)
    print('Status:', res.getcode())
    print('Title:', title)
    h1 = re.findall(r'<h1[^>]*>(.*?)</h1>', html)
    print('H1:', h1)
except Exception as e:
    print('Error:', e)
