import re

with open('inotek-child/front-page.php', 'r', encoding='utf-8') as f:
    fp = f.read()

matches = re.findall(r'https://acad-csirt\.org/wp-content/uploads/[^\"\'\s]+', fp)
print('Remote acad-csirt.org uploads in front-page.php:', len(matches))
for m in sorted(set(matches)):
    print('  ', m)
