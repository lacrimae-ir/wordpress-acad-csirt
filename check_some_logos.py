import os

for f in ["logo-uta45.png", "logo-uad.png", "logo-pnj.png", "logo-sttbandung.png", "logo-uniji.png", "logo-unma.png"]:
    p = os.path.join("inotek-child/assets/images/univ", f)
    if os.path.exists(p):
        print(f"{f}: {os.path.getsize(p)} bytes")

