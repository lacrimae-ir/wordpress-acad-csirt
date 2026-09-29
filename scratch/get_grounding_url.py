import urllib.request
import ssl

ctx = ssl.create_default_context()
ctx.check_hostname = False
ctx.verify_mode = ssl.CERT_NONE

urls = [
    'https://vertexaisearch.cloud.google.com/grounding-api-redirect/AUZIYQGhSiAL-ejV0Iqtp6VtQIp-e35_Chb2FhCtBPmfZZro136Jn0ZjAdtDdj-dTRgbCwGQqeWFS9xhQuxEVNciR-zg_9uo0J2ppYs1JO99d8IvJAK8',
    'https://vertexaisearch.cloud.google.com/grounding-api-redirect/AUZIYQFDi9WZmJ-tiPrv5RzGVOBs8SAxlSmVIQj03J-oq7GffCWirzzcDU4pqism266Z812pbXJcUIISWmleIMh_VLYZGQbtYCJAMeDQp8GIeoXudr2nRfHa0vabyfjkSA=='
]

for u in urls:
    try:
        req = urllib.request.Request(u, headers={'User-Agent': 'Mozilla/5.0'})
        res = urllib.request.urlopen(req, context=ctx, timeout=10)
        print(f"Grounding URL -> {res.geturl()}")
    except Exception as e:
        print(f"Error: {e}")
