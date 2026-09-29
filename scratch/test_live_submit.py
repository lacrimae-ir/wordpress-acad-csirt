import urllib.request
import urllib.parse
import json

url = 'https://acad-csirt.org/wp-admin/admin-ajax.php'

# First get nonce from page
page_html = urllib.request.urlopen(urllib.request.Request('https://acad-csirt.org/lapor-insiden/', headers={'User-Agent': 'Mozilla/5.0'})).read().decode('utf-8')
import re
nonce_match = re.search(r'"nonce":\s*"([a-f0-9]+)"', page_html)
nonce = nonce_match.group(1) if nonce_match else ''
print('Extracted Nonce:', nonce)

data = {
    'action': 'acad_submit_incident',
    'nonce': nonce,
    'ticket_number': 'ACAD-IR-2026-TESTLIVE',
    'reporter_name': 'Bunga Citra Test',
    'business_email': 'bungacitra914@gmail.com',
    'reporter_phone': '+6281234567890',
    'institution_name': 'UPN Veteran Jakarta',
    'reporter_role': 'Mahasiswa',
    'incident_title': 'Testing Live SMTP Delivery',
    'incident_category': 'Web Defacement',
    'incident_severity': 'Sedang',
    'incident_datetime': '2026-09-29 11:40',
    'incident_assets': 'https://upnvj.ac.id',
    'incident_description': 'Ini adalah pengujian pengiriman email bukti salinan laporan via Google SMTP.',
    'incident_actions': 'None',
    'incident_ioc': 'None',
    'incident_assistance': 'None',
    '_acad_hp': '', # honeypot must be empty
    '_acad_timing': '9999', # passed human timing
}

encoded_data = urllib.parse.urlencode(data).encode('utf-8')
req = urllib.request.Request(url, data=encoded_data, headers={
    'User-Agent': 'Mozilla/5.0',
    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
})

try:
    res = urllib.request.urlopen(req, timeout=20)
    resp_text = res.read().decode('utf-8')
    print('HTTP Code:', res.getcode())
    print('Response:', resp_text)
except urllib.error.HTTPError as e:
    print('HTTP Error:', e.code)
    print('Error Body:', e.read().decode('utf-8'))
except Exception as e:
    print('Exception:', e)
