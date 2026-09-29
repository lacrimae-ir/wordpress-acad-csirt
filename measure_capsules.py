from PIL import Image
import numpy as np

im1 = Image.open(r"C:\Users\bunga\.gemini\antigravity-ide\brain\b0edf9a1-d939-426d-9e4f-5466c208250d\.user_uploaded\media_1790308279017.png").convert("RGB")
im2 = Image.open(r"C:\Users\bunga\.gemini\antigravity-ide\brain\b0edf9a1-d939-426d-9e4f-5466c208250d\.user_uploaded\media_1790308294651.png").convert("RGB")

arr1 = np.array(im1)
arr2 = np.array(im2)

# Find capsule borders
# In im1, where is the capsule outer border?
# Let's inspect column 500 in both to find top and bottom of capsule:
def get_capsule_bounds(arr):
    # Capsule has dark border or shadow, inside is white (255,255,255)
    # Background outside capsule is slightly non-pure-white (e.g. 248, 250, 252)
    # Let's look at col 500:
    col = arr[:, 500]
    # find where values are strictly (255, 255, 255)
    whites = np.where((col[:, 0] > 250) & (col[:, 1] > 250) & (col[:, 2] > 250))[0]
    # Also find left and right ends: row inside capsule (e.g. y=whites[len(whites)//2])
    mid_y = whites[len(whites)//2]
    row = arr[mid_y, :]
    capsule_x = np.where((row[:, 0] > 250) & (row[:, 1] > 250) & (row[:, 2] > 250))[0]
    return (whites[0], whites[-1], capsule_x[0], capsule_x[-1])

print("Capsule 1 bounds (top, bottom, left, right):", get_capsule_bounds(arr1))
print("Capsule 2 bounds (top, bottom, left, right):", get_capsule_bounds(arr2))
