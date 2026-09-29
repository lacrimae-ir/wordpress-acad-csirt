from PIL import Image, ImageChops

p1 = r"C:\Users\bunga\.gemini\antigravity-ide\brain\b0edf9a1-d939-426d-9e4f-5466c208250d\.user_uploaded\media_1790308279017.png"
p2 = r"C:\Users\bunga\.gemini\antigravity-ide\brain\b0edf9a1-d939-426d-9e4f-5466c208250d\.user_uploaded\media_1790308294651.png"

im1 = Image.open(p1)
im2 = Image.open(p2)

print("im1:", im1.size, im1.mode)
print("im2:", im2.size, im2.mode)

# Let's crop or compare
if im1.size == im2.size:
    diff = ImageChops.difference(im1.convert("RGB"), im2.convert("RGB"))
    bbox = diff.getbbox()
    print("Diff bbox:", bbox)
else:
    print("Different sizes!")
