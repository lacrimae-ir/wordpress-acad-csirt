import urllib.request
import re

url = 'https://acad-csirt.org/lapor-insiden/'
req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0'})
html = urllib.request.urlopen(req, timeout=10).read().decode('utf-8')
print('Has business_email:', 'business_email' in html)
print('Has reporter_email:', 'reporter_email' in html)
print('Has acadIncidentReportForm:', 'acadIncidentReportForm' in html)
print('Nonce in page:', re.findall(r'acad_form_nonce', html))
print('Ajax config:', re.findall(r'window\.acad_ajax\s*=\s*({[^}]+})', html))
