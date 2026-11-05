import urllib.request
import os
import shutil
import json
import time
from PIL import Image
import io

HEADERS = {
    'User-Agent': 'AcadCSIRTAcademicResearch/1.0 (https://acad-csirt.or.id; sekretariat@acad-csirt.or.id) Python-urllib/3.12'
}

TARGET_DIRS = [
    "assets/images/univ",
    "inotek-child/assets/images/univ",
    "cpanel-deployment/inotek-child/assets/images/univ",
    r"C:\laragon\www\inotek\wp-content\themes\inotek-child\assets\images\univ"
]

for d in TARGET_DIRS:
    os.makedirs(d, exist_ok=True)

# Master authoritative list of logos for all 54 campuses
CAMPUS_LOGOS = [
    {
        "no": 1, "id": "akperhuskaya", "name": "Akademi Keperawatan Husada Karya Jaya",
        "url": "http://husadakaryajaya.ac.id/wp-content/uploads/2026/10/logo-rw.png",
        "ext": "png", "crop": None
    },
    {
        "no": 2, "id": "iainbone", "name": "Institut Agama Islam Negeri Bone",
        "url": "https://upload.wikimedia.org/wikipedia/commons/e/ec/Logo_IAIN_Bone.png",
        "ext": "png", "crop": None
    },
    {
        "no": 3, "id": "iaincurup", "name": "Institut Agama Islam Negeri Curup",
        "url": "https://upload.wikimedia.org/wikipedia/commons/4/4e/Logo_IAIN_Curup.png",
        "ext": "png", "crop": None
    },
    {
        "no": 4, "id": "darmajaya", "name": "Institut Informatika dan Bisnis Darmaja",
        "url": "https://upload.wikimedia.org/wikipedia/id/5/5f/Logo-Darmajaya-new.png",
        "ext": "png", "crop": None
    },
    {
        "no": 5, "id": "itb", "name": "Institut Teknologi Bandung",
        "url": "https://upload.wikimedia.org/wikipedia/id/9/95/Logo_Institut_Teknologi_Bandung.png",
        "ext": "png", "crop": None
    },
    {
        "no": 6, "id": "its", "name": "Institut Teknologi Sepuluh Nopember",
        "url": "https://upload.wikimedia.org/wikipedia/id/0/01/Institut_Teknologi_Sepuluh_Nopember_seal.svg",
        "ext": "svg", "crop": None
    },
    {
        "no": 7, "id": "pnj", "name": "Politeknik Negeri Jakarta",
        "url": "https://upload.wikimedia.org/wikipedia/id/8/87/Logo_Politeknik_Negeri_Jakarta.jpg",
        "ext": "png", "crop": None
    },
    {
        "no": 8, "id": "polteksahid", "name": "Politeknik Sahid",
        "url": "https://polteksahid.ac.id/wp-content/uploads/2024/04/logo-poltek-6.png",
        "ext": "png", "crop": (0, 0, 427, 427)
    },
    {
        "no": 9, "id": "poltekssn", "name": "Politeknik Siber dan Sandi Negara",
        "url": "https://upload.wikimedia.org/wikipedia/commons/1/15/Logo_Poltek_SSN.png",
        "ext": "png", "crop": None
    },
    {
        "no": 10, "id": "ikmi", "name": "Sekolah Tinggi Manajemen Informatika dan Komputer IKMI Cirebon",
        "url": "https://ikmi.ac.id/wp-content/uploads/2026/04/logo-ikmi.png",
        "ext": "png", "crop": (0, 0, 177, 177)
    },
    {
        "no": 11, "id": "stpn", "name": "Sekolah Tinggi Pertanahan Nasional",
        "url": "https://stpn.ac.id/assets/images/svg/logo-icon.svg",
        "ext": "svg", "crop": None
    },
    {
        "no": 12, "id": "sttbandung", "name": "Sekolah Tinggi Teknologi Bandung STT Bandung",
        "url": "https://sttbandung.ac.id/_nuxt/img/logo.8a970fd.png",
        "ext": "png", "crop": (0, 0, 138, 138)
    },
    {
        "no": 13, "id": "sttiniit", "name": "Sekolah Tinggi Teknologi Informasi NIIT",
        "url": "https://upload.wikimedia.org/wikipedia/commons/8/83/STTI_I-Tech.jpg",
        "ext": "jpg", "crop": None
    },
    {
        "no": 14, "id": "uta45", "name": "Universitas 17 Agustus 1945 Jakarta",
        "url": "https://upload.wikimedia.org/wikipedia/id/3/3b/Logo_Untag_Jakarta.jpg",
        "ext": "jpg", "crop": None
    },
    {
        "no": 15, "id": "uad", "name": "Universitas Ahmad Dahlan",
        "url": "https://upload.wikimedia.org/wikipedia/id/0/08/Logo_UAD.png",
        "ext": "png", "crop": None
    },
    {
        "no": 16, "id": "unair", "name": "Universitas Airlangga",
        "url": "https://upload.wikimedia.org/wikipedia/commons/6/65/Logo-Branding-UNAIR-biru.png",
        "ext": "png", "crop": None
    },
    {
        "no": 17, "id": "uap", "name": "Universitas Aisyah Pringsewu",
        "url": "https://upload.wikimedia.org/wikipedia/id/e/ed/Logo_Universitas_Aisyah_Pringsewu.png",
        "ext": "png", "crop": None
    },
    {
        "no": 18, "id": "ubharajaya", "name": "Universitas Bhayangkara Jakarta Raya",
        "url": "https://upload.wikimedia.org/wikipedia/id/b/b4/Logo_ubhara.png",
        "ext": "png", "crop": None
    },
    {
        "no": 19, "id": "ubbg", "name": "Universitas Bina Bangsa Getsempena",
        "url": "https://upload.wikimedia.org/wikipedia/commons/5/58/Logo_Resmi_Universitas_Bina_Bangsa_Getsempena_%28UBBG%29.png",
        "ext": "png", "crop": None
    },
    {
        "no": 20, "id": "binadarma", "name": "Universitas Bina Darma",
        "url": "https://upload.wikimedia.org/wikipedia/id/6/66/Bina_Darma_Universitas_logo.png",
        "ext": "png", "crop": None
    },
    {
        "no": 21, "id": "bsi", "name": "Universitas Bina Sarana Informatika",
        "url": "https://upload.wikimedia.org/wikipedia/commons/5/5e/Logo_Universitas_Bina_Sarana_Informatika.png",
        "ext": "png", "crop": None
    },
    {
        "no": 22, "id": "ub", "name": "Universitas Brawijaya",
        "url": "https://upload.wikimedia.org/wikipedia/commons/b/bb/Logo_Universitas_Brawijaya.svg",
        "ext": "svg", "crop": None
    },
    {
        "no": 23, "id": "ubpkarawang", "name": "Universitas Buana Perjuangan Karawang",
        "url": "https://upload.wikimedia.org/wikipedia/commons/6/6b/Universitas_Buana_Perjuangan_Karawang_%28UBP_Karawang%29.jpg",
        "ext": "jpg", "crop": None
    },
    {
        "no": 24, "id": "budiluhur", "name": "Universitas Budi Luhur",
        "url": "https://upload.wikimedia.org/wikipedia/id/d/dc/LogoUBLJkt.gif",
        "ext": "gif", "crop": None
    },
    {
        "no": 25, "id": "udinus", "name": "Universitas Dian Nuswantoro",
        "url": "https://upload.wikimedia.org/wikipedia/commons/9/98/Logo_udinus1.jpg",
        "ext": "jpg", "crop": None
    },
    {
        "no": 26, "id": "undip", "name": "Universitas Diponegoro",
        "url": "https://upload.wikimedia.org/wikipedia/id/9/9b/UNDIPOfficial.png",
        "ext": "png", "crop": None
    },
    {
        "no": 27, "id": "ugm", "name": "Universitas Gadjah Mada",
        "url": "https://upload.wikimedia.org/wikipedia/id/9/9f/Emblem_of_Universitas_Gadjah_Mada.svg",
        "ext": "svg", "crop": None
    },
    {
        "no": 28, "id": "unhas", "name": "Universitas Hasanuddin",
        "url": "https://upload.wikimedia.org/wikipedia/commons/b/bd/Logo-Resmi-Unhas-1.png",
        "ext": "png", "crop": None
    },
    {
        "no": 29, "id": "ui", "name": "Universitas Indonesia",
        "url": "https://upload.wikimedia.org/wikipedia/id/0/0f/Makara_of_Universitas_Indonesia.svg",
        "ext": "svg", "crop": None
    },
    {
        "no": 30, "id": "uii", "name": "Universitas Islam Indonesia",
        "url": "https://upload.wikimedia.org/wikipedia/id/7/7a/UII_LOGO.svg",
        "ext": "svg", "crop": None
    },
    {
        "no": 31, "id": "uinsaizu", "name": "Universitas Islam Negeri Prof. K.H. Saifuddin Zuhri Purwokerto",
        "url": "https://upload.wikimedia.org/wikipedia/commons/0/0e/Universitas_Islam_Negeri_Saifuddin_Zuhri_Purwokerto_Logo.svg",
        "ext": "svg", "crop": None
    },
    {
        "no": 32, "id": "uinsi", "name": "Universitas Islam Negeri Sultan Aji Muhammad Idris Samarinda",
        "url": "https://upload.wikimedia.org/wikipedia/id/c/ce/Logo_UIN_Samarinda.png",
        "ext": "png", "crop": None
    },
    {
        "no": 33, "id": "uinjuraisiwo", "name": "Universitas Islam Negeri Jurai Siwo Lampung",
        "url": "https://upload.wikimedia.org/wikipedia/commons/a/a6/Logo-UIN-Jurai-Siwo-Lampung.png",
        "ext": "png", "crop": None
    },
    {
        "no": 34, "id": "uinponorogo", "name": "Universitas Islam Negeri Kiai Ageng Muhammad Besari Ponorogo",
        "url": "https://upload.wikimedia.org/wikipedia/id/2/27/Logo_UIN_Ponorogo.png",
        "ext": "png", "crop": None
    },
    {
        "no": 35, "id": "uinpalangka", "name": "Universitas Islam Negeri Palangka Raya",
        "url": "https://upload.wikimedia.org/wikipedia/commons/0/08/Logo_IAIN_Palangka_Raya.jpeg",
        "ext": "jpg", "crop": None
    },
    {
        "no": 36, "id": "uinsuska", "name": "Universitas Islam Negeri Sultan Syarif Kasim Riau",
        "url": "https://upload.wikimedia.org/wikipedia/id/f/f5/Logo_UIN_Suska_Riau.png",
        "ext": "png", "crop": None
    },
    {
        "no": 37, "id": "uinsgd", "name": "Universitas Islam Negeri Sunan Gunung Djati Bandung",
        "url": "https://upload.wikimedia.org/wikipedia/commons/3/32/Logo_UIN_SGD.jpg",
        "ext": "jpg", "crop": None
    },
    {
        "no": 38, "id": "uinmaliki", "name": "Universitas Islam Negeri Maulana Malik Ibrahim Malang",
        "url": "https://upload.wikimedia.org/wikipedia/id/d/d0/UIN_MAULANA_MALIK_IBRAHIM.jpg",
        "ext": "jpg", "crop": None
    },
    {
        "no": 39, "id": "uniji", "name": "Universitas Jakarta Internasional",
        "url": "https://upload.wikimedia.org/wikipedia/id/3/3c/Logo_Jakarta_International_University.png",
        "ext": "png", "crop": None
    },
    {
        "no": 40, "id": "atmajaya", "name": "Universitas Katolik Atma Jaya",
        "url": "https://upload.wikimedia.org/wikipedia/commons/6/6c/Atma_jaya.jpg",
        "ext": "jpg", "crop": None
    },
    {
        "no": 41, "id": "maranatha", "name": "Universitas Kristen Maranatha Bandung",
        "url": "https://upload.wikimedia.org/wikipedia/id/7/73/Maranatha_Logo.svg",
        "ext": "svg", "crop": None
    },
    {
        "no": 42, "id": "ukpetra", "name": "Universitas Kristen Petra",
        "url": "https://upload.wikimedia.org/wikipedia/id/4/4d/UK_PETRA_LOGO.svg",
        "ext": "svg", "crop": None
    },
    {
        "no": 43, "id": "uksw", "name": "Universitas Kristen Satya Wacana",
        "url": "https://upload.wikimedia.org/wikipedia/id/0/05/UKSW.svg",
        "ext": "svg", "crop": None
    },
    {
        "no": 44, "id": "uniku", "name": "Universitas Kuningan",
        "url": "https://upload.wikimedia.org/wikipedia/id/e/ec/Logo_Universitas_Kuningan.png",
        "ext": "png", "crop": None
    },
    {
        "no": 45, "id": "unma", "name": "Universitas Majalengka",
        "url": "https://upload.wikimedia.org/wikipedia/commons/7/72/Lambang_Universitas_Majalengka.png",
        "ext": "png", "crop": None
    },
    {
        "no": 46, "id": "unram", "name": "Universitas Mataram",
        "url": "https://upload.wikimedia.org/wikipedia/id/5/52/LogoUnram.png",
        "ext": "png", "crop": None
    },
    {
        "no": 47, "id": "umm", "name": "Universitas Muhammadiyah Malang",
        "url": None, # Use existing official CorelDraw logo-umm.svg
        "ext": "svg", "crop": None
    },
    {
        "no": 48, "id": "ummetro", "name": "Universitas Muhammadiyah Metro",
        "url": "https://upload.wikimedia.org/wikipedia/commons/a/ad/Logo_UM_Metro.png",
        "ext": "png", "crop": None
    },
    {
        "no": 49, "id": "umy", "name": "Universitas Muhammadiyah Yogyakarta",
        "url": None, # Use existing official logo-umy.png
        "ext": "png", "crop": None
    },
    {
        "no": 50, "id": "mdp", "name": "Universitas Multi Data Palembang",
        "url": "https://upload.wikimedia.org/wikipedia/id/9/96/Logo_Universitas_Multi_Data_Palembang.png",
        "ext": "png", "crop": None
    },
    {
        "no": 51, "id": "uny", "name": "Universitas Negeri Yogyakarta",
        "url": "https://upload.wikimedia.org/wikipedia/commons/1/1e/Logo_motto_UNY.png",
        "ext": "png", "crop": None
    },
    {
        "no": 52, "id": "unm", "name": "Universitas Nusa Mandiri",
        "url": "https://upload.wikimedia.org/wikipedia/commons/5/55/UNM.png",
        "ext": "png", "crop": None
    },
    {
        "no": 53, "id": "uti", "name": "Universitas Teknokrat Indonesia",
        "url": "https://upload.wikimedia.org/wikipedia/commons/a/a0/UNIVERSITASTEKNOKRAT.png",
        "ext": "png", "crop": None
    },
    {
        "no": 54, "id": "ut", "name": "Universitas Terbuka",
        "url": "https://upload.wikimedia.org/wikipedia/id/c/c3/Logo_Universitas_Terbuka.svg",
        "ext": "svg", "crop": None
    }
]

def run():
    print("Beginning authoritative logo acquisition for all 54 campuses...", flush=True)
    mapping = {}
    
    for item in CAMPUS_LOGOS:
        cid = item["id"]
        ext = item["ext"]
        target_name = f"logo-{cid}.{ext}"
        primary_file = os.path.join(TARGET_DIRS[0], target_name)
        
        url = item.get("url")
        if not url:
            if os.path.exists(primary_file):
                print(f"[{item['no']:02d}/54] KEEP EXISTING: {item['name']} -> {target_name}", flush=True)
                mapping[cid] = target_name
                continue
            else:
                print(f"[{item['no']:02d}/54] WARN: {target_name} not found", flush=True)
                continue
                
        try:
            req = urllib.request.Request(url, headers=HEADERS)
            with urllib.request.urlopen(req, timeout=15) as resp:
                content = resp.read()
                
            if item.get("crop"):
                im = Image.open(io.BytesIO(content))
                im_cropped = im.crop(item["crop"])
                out_io = io.BytesIO()
                im_cropped.save(out_io, format="PNG")
                content = out_io.getvalue()
                target_name = f"logo-{cid}.png"
                
            # If gif, convert to png
            if target_name.endswith('.gif'):
                im = Image.open(io.BytesIO(content))
                out_io = io.BytesIO()
                im.convert('RGBA').save(out_io, format="PNG")
                content = out_io.getvalue()
                target_name = f"logo-{cid}.png"
                
            # Write to all 4 target directories
            for d in TARGET_DIRS:
                tpath = os.path.join(d, target_name)
                with open(tpath, "wb") as f:
                    f.write(content)
                    
            print(f"[{item['no']:02d}/54] SUCCESS: {item['name']} -> {target_name} ({len(content):,} bytes)", flush=True)
            mapping[cid] = target_name
            
        except Exception as e:
            print(f"[{item['no']:02d}/54] FAILED: {item['name']} ({url}): {e}", flush=True)
            if os.path.exists(primary_file):
                mapping[cid] = target_name
                
        time.sleep(0.3)
        
    print(f"\nCompleted! Total mapped logos: {len(mapping)}/54", flush=True)
    
    # Save mapping to json
    with open("authoritative_logo_map.json", "w", encoding="utf-8") as f:
        json.dump(mapping, f, indent=2)
        
    return mapping

if __name__ == "__main__":
    run()
