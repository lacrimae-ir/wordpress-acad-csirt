from PIL import Image

im1 = Image.open(r"C:\Users\bunga\.gemini\antigravity-ide\brain\b0edf9a1-d939-426d-9e4f-5466c208250d\.user_uploaded\media_1790308279017.png").convert("RGB")
im2 = Image.open(r"C:\Users\bunga\.gemini\antigravity-ide\brain\b0edf9a1-d939-426d-9e4f-5466c208250d\.user_uploaded\media_1790308294651.png").convert("RGB")

# Crop 1: Logo
c_logo1 = im1.crop((15, 10, 160, 50))
c_logo2 = im2.crop((20, 10, 165, 50))

# Crop 2: Active pill "Tentang Kami"
c_pill1 = im1.crop((190, 8, 320, 52))
c_pill2 = im2.crop((270, 8, 400, 52)) # let's check where it is in im2

# Let's save a wide crop of the whole navbar from both, aligned:
# In im1, capsule is from y=7 to 53 (height 46), x=15 to 1011 (width 996)
# In im2, capsule is from y=7 to 51 (height 44), x=20 to 1017 (width 997)

crop_nav1 = im1.crop((10, 5, 1015, 55))
crop_nav2 = im2.crop((15, 5, 1020, 55))

# Let's create a combined comparison image
combined = Image.new("RGB", (1010, 120), (200, 200, 200))
combined.paste(crop_nav1, (0, 5))
combined.paste(crop_nav2, (0, 65))
combined.save(r"C:\Users\bunga\.gemini\antigravity-ide\brain\b0edf9a1-d939-426d-9e4f-5466c208250d\navbars_aligned_comparison.png")
print("Saved navbars_aligned_comparison.png")
