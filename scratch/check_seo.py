import re

with open(r'C:\Users\bunga\.gemini\antigravity-ide\brain\72bb678e-032e-4de2-a1e0-0030e9330af5\.system_generated\steps\61\content.md', 'r', encoding='utf-8', errors='ignore') as f:
    text = f.read()

head = text[:text.find('</head>')] if '</head>' in text else text[:80000]

print('=== Title tag ===')
for m in re.finditer(r'<title>(.*?)</title>', head, re.I | re.DOTALL):
    print(m.group(0))

print('\n=== Meta description ===')
for m in re.finditer(r'<meta[^>]*name=[\'"]description[\'"][^>]*>', head, re.I):
    print(m.group(0))

print('\n=== OG tags ===')
for m in re.finditer(r'<meta[^>]*property=[\'"]og:[^\'"]*[\'"][^>]*>', head, re.I):
    print(m.group(0))
