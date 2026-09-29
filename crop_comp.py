from PIL import Image

im1 = Image.open(r"C:\Users\bunga\.gemini\antigravity-ide\brain\b0edf9a1-d939-426d-9e4f-5466c208250d\.user_uploaded\media_1790308279017.png").convert("RGB")
im2 = Image.open(r"C:\Users\bunga\.gemini\antigravity-ide\brain\b0edf9a1-d939-426d-9e4f-5466c208250d\.user_uploaded\media_1790308294651.png").convert("RGB")

# Let's save a 2x zoom side-by-side comparison of:
# 1. Left side (Logo + Tentang Kami + Komunitas)
# 2. Right side (Berita + ID/EN + Moon)

w1 = 500
crop_left1 = im1.crop((0, 0, w1, im1.height))
crop_left2 = im2.crop((0, 0, w1, im2.height))

left_comp = Image.new("RGB", (w1, im1.height + im2.height + 10), (230, 230, 230))
left_comp.paste(crop_left1, (0, 0))
left_comp.paste(crop_left2, (0, im1.height + 10))
left_comp.save(r"C:\Users\bunga\.gemini\antigravity-ide\brain\b0edf9a1-d939-426d-9e4f-5466c208250d\left_comp.png")

# Right side
crop_right1 = im1.crop((im1.width - 500, 0, im1.width, im1.height))
crop_right2 = im2.crop((im2.width - 500, 0, im2.width, im2.height))

right_comp = Image.new("RGB", (500, im1.height + im2.height + 10), (230, 230, 230))
right_comp.paste(crop_right1, (0, 0))
right_comp.paste(crop_right2, (0, im1.height + 10))
right_comp.save(r"C:\Users\bunga\.gemini\antigravity-ide\brain\b0edf9a1-d939-426d-9e4f-5466c208250d\right_comp.png")

print("Saved left_comp.png and right_comp.png")
