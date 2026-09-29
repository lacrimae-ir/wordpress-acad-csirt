import re

fp_path = 'inotek-child/front-page.php'
with open(fp_path, 'r', encoding='utf-8') as f:
    content = f.read()

# 1. Remove duplicate image blocks for post-103 and post-100
content = re.sub(
    r'<div style=\\\"text-align: center; margin-bottom: 30px;\\\">\\n\s*<img[^>]+11\.jpg[^>]+>\\n\s*<\/div>\\n\\n\s*',
    '',
    content
)
content = re.sub(
    r'<div style=\\\"text-align: center; margin-bottom: 30px;\\\">\\n\s*<img[^>]+12\.jpg[^>]+>\\n\s*<\/div>\\n\\n\s*',
    '',
    content
)

# 2. In post-85, simplify figure image
content = re.sub(
    r'<img loading=\\\"lazy\\\" decoding=\\\"async\\\" width=\\\"1024\\\" height=\\\"657\\\" src=\\\"https:\/\/acad-csirt\.org\/wp-content\/uploads\/2026\/02\/15-1-1024x657\.jpg\\\" alt=\\\"\\\" class=\\\"wp-image-86\\\" srcset=\\\"[^\"]+\\\" sizes=\\\"[^\"]+\\\" \/>',
    r'<img loading=\"lazy\" decoding=\"async\" width=\"1024\" height=\"657\" src=\"/wp-content/uploads/acadcsirt/cached/15-1-1024x657.jpg\" alt=\"SK Kepengurusan ACAD-CSIRT\" class=\"wp-image-86\" />',
    content
)

# 3. Replace remaining remote URLs
content = content.replace('https://acad-csirt.org/wp-content/uploads/2026/02/IMG_1027.jpg', '/wp-content/uploads/acadcsirt/cached/IMG_1027.jpg')
content = content.replace('https://acad-csirt.org/wp-content/uploads/2026/02/IMG_7493-scaled.jpg', '/wp-content/uploads/acadcsirt/cached/IMG_7493-scaled.jpg')
content = content.replace('https://acad-csirt.org/wp-content/uploads/2026/02/IMG_0994-scaled.jpeg', '/wp-content/uploads/acadcsirt/news-munas-maranatha.jpg')
content = content.replace('https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-19-at-00.22.32-1.jpeg', '/wp-content/uploads/acadcsirt/cached/WhatsApp-Image-2024-06-19-at-00.22.32-1.jpeg')
content = content.replace('https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-20-at-21.57.22-1-1.jpeg', '/wp-content/uploads/acadcsirt/news-kampus-bahaya-siber.jpg')
content = content.replace('https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-20-at-21.57.22-2-1.jpeg', '/wp-content/uploads/acadcsirt/cached/WhatsApp-Image-2024-06-20-at-21.57.22-2-1.jpeg')
content = content.replace('https://acad-csirt.org/wp-content/uploads/2026/02/WhatsApp-Image-2024-06-20-at-21.57.23-1-1.jpeg', '/wp-content/uploads/acadcsirt/cached/WhatsApp-Image-2024-06-20-at-21.57.23-1-1.jpeg')

with open(fp_path, 'w', encoding='utf-8') as f:
    f.write(content)

print("Updated front-page.php successfully.")
