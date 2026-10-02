import urllib.request
import re

url = 'http://localhost/inotek/'
try:
    html = urllib.request.urlopen(url).read().decode('utf-8')
    m = re.search(r'(<header[^>]+id=[\'\"]dynamicIslandHome[\'\"].*?</header>)', html, re.DOTALL)
    if m:
        print('Header found! Length:', len(m.group(1)))
    else:
        print('Header dynamicIslandHome NOT found!')

    styles = re.findall(r'<style[^>]*>(.*?)</style>', html, re.DOTALL)
    print(f'Total style tags: {len(styles)}')
    for i, s in enumerate(styles):
        if 'island-nav-menu' in s:
            print(f'\n--- Style tag {i} contains island-nav-menu: ---')
            for line in s.split('\n'):
                if any(k in line for k in ['island-nav-menu', 'max-width', 'island-mobile-toggle', 'display']):
                    print('  ', line.strip())
except Exception as e:
    print('Error:', e)
