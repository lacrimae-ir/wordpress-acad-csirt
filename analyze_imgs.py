from PIL import Image

im1 = Image.open(r"C:\Users\bunga\.gemini\antigravity-ide\brain\b0edf9a1-d939-426d-9e4f-5466c208250d\.user_uploaded\media_1790308279017.png")
im2 = Image.open(r"C:\Users\bunga\.gemini\antigravity-ide\brain\b0edf9a1-d939-426d-9e4f-5466c208250d\.user_uploaded\media_1790308294651.png")

print("im1 size:", im1.size)
print("im2 size:", im2.size)

# Let's crop both to the navbar area
# im1 is 1024x73
# im2 is 1024x59
# Why is im1 height 73 and im2 height 59?
