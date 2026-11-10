import shutil
import os
import zipfile

repo_root = r'c:\Users\bunga\Downloads\themeforest-93W52bdh-inotek-it-solution-wordpress-theme\inotek-it-solution-wordpress-theme'
child_dir = os.path.join(repo_root, 'inotek-child')
laragon_child = r'C:\laragon\www\inotek\wp-content\themes\inotek-child'
cpanel_dir = os.path.join(repo_root, 'cpanel-deployment')

files_to_sync = [
    ('header.php', 'header.php'),
    ('home.php', 'home.php'),
    ('front-page.php', 'front-page.php'),
    ('single.php', 'single.php'),
    ('archive.php', 'archive.php'),
    ('search.php', 'search.php'),
    ('style.css', 'style.css'),
    ('functions.php', 'functions.php'),
    ('template-research.php', 'template-research.php'),
    ('template-directory.php', 'template-directory.php'),
    ('template-history.php', 'template-history.php'),
    ('template-incident-report.php', 'template-incident-report.php'),
    ('template-leadership.php', 'template-leadership.php'),
    ('template-services.php', 'template-services.php'),
    ('template-learning.php', 'template-learning.php'),
    (os.path.join('inc', 'acadcsirt-footer.php'), os.path.join('inc', 'acadcsirt-footer.php')),
    (os.path.join('inc', 'acadcsirt-head-engine.php'), os.path.join('inc', 'acadcsirt-head-engine.php')),
    (os.path.join('inc', 'acadcsirt-skeleton-loader.php'), os.path.join('inc', 'acadcsirt-skeleton-loader.php')),
    (os.path.join('inc', 'island-navbar.php'), os.path.join('inc', 'island-navbar.php')),
    (os.path.join('inc', 'services-megamenu.php'), os.path.join('inc', 'services-megamenu.php')),
    (os.path.join('inc', 'why-campus-csirt.php'), os.path.join('inc', 'why-campus-csirt.php')),
    (os.path.join('inc', 'csirt-documents-section.php'), os.path.join('inc', 'csirt-documents-section.php')),
    (os.path.join('inc', 'join-now-modal.php'), os.path.join('inc', 'join-now-modal.php')),
    (os.path.join('inc', 'learning-modal.php'), os.path.join('inc', 'learning-modal.php')),
    (os.path.join('inc', 'acadcsirt-form-handlers.php'), os.path.join('inc', 'acadcsirt-form-handlers.php')),
    (os.path.join('inc', 'acadcsirt-sheet-sync.php'), os.path.join('inc', 'acadcsirt-sheet-sync.php')),
    (os.path.join('assets', 'css', 'acadcsirt-blog.css'), os.path.join('assets', 'css', 'acadcsirt-blog.css')),
    (os.path.join('assets', 'css', 'acadcsirt-home.css'), os.path.join('assets', 'css', 'acadcsirt-home.css')),
    (os.path.join('assets', 'css', 'acadcsirt-history.css'), os.path.join('assets', 'css', 'acadcsirt-history.css')),
    (os.path.join('assets', 'js', 'acadcsirt-blog.js'), os.path.join('assets', 'js', 'acadcsirt-blog.js')),
    (os.path.join('assets', 'js', 'acadcsirt-home.js'), os.path.join('assets', 'js', 'acadcsirt-home.js')),
    (os.path.join('assets', 'js', 'acadcsirt-lang.js'), os.path.join('assets', 'js', 'acadcsirt-lang.js')),
    (os.path.join('assets', 'js', 'acadcsirt-ui-fingerprint.js'), os.path.join('assets', 'js', 'acadcsirt-ui-fingerprint.js')),
    (os.path.join('assets', 'js', 'acadcsirt-device-detect.js'), os.path.join('assets', 'js', 'acadcsirt-device-detect.js')),
    (os.path.join('assets', 'js', 'acadcsirt-antibot.js'), os.path.join('assets', 'js', 'acadcsirt-antibot.js')),
    (os.path.join('assets', 'images', 'realistic_indonesia_map.svg'), os.path.join('assets', 'images', 'realistic_indonesia_map.svg')),
    (os.path.join('assets', 'images', 'hero_indonesia_constellation_map.svg'), os.path.join('assets', 'images', 'hero_indonesia_constellation_map.svg')),
    (os.path.join('assets', 'images', 'poster-munas-acadcsirt-2026.jpg'), os.path.join('assets', 'images', 'poster-munas-acadcsirt-2026.jpg')),
    (os.path.join('assets', 'images', 'acadcsirt', 'poster-munas-iii-acad-csirt-2026.jpg'), os.path.join('assets', 'images', 'acadcsirt', 'poster-munas-iii-acad-csirt-2026.jpg')),
    (os.path.join('assets', 'images', 'og-default.jpg'), os.path.join('assets', 'images', 'og-default.jpg')),
    (os.path.join('assets', 'images', 'og-acadcsirt-logo.jpg'), os.path.join('assets', 'images', 'og-acadcsirt-logo.jpg')),
    ('screenshot.png', 'screenshot.png')
]

for src_rel, dst_rel in files_to_sync:
    src_file = os.path.join(child_dir, src_rel)
    if not os.path.exists(src_file):
        print(f"File not found: {src_file}")
        continue
    
    # 1. Sync to Laragon child theme
    laragon_target = os.path.join(laragon_child, dst_rel)
    os.makedirs(os.path.dirname(laragon_target), exist_ok=True)
    shutil.copy2(src_file, laragon_target)

    # 2. Sync to repo root
    root_target = os.path.join(repo_root, dst_rel)
    os.makedirs(os.path.dirname(root_target), exist_ok=True)
    shutil.copy2(src_file, root_target)

    # 3. Sync to cpanel-deployment root
    cpanel_target = os.path.join(cpanel_dir, dst_rel)
    os.makedirs(os.path.dirname(cpanel_target), exist_ok=True)
    shutil.copy2(src_file, cpanel_target)

print("Synchronized all primary template and asset files.")

# 3A. Sync univ logos directory across environments
univ_img_src = os.path.join(child_dir, 'assets', 'images', 'univ')
if os.path.exists(univ_img_src):
    for target_base in [
        os.path.join(laragon_child, 'assets', 'images', 'univ'),
        os.path.join(repo_root, 'assets', 'images', 'univ'),
        os.path.join(cpanel_dir, 'assets', 'images', 'univ')
    ]:
        os.makedirs(target_base, exist_ok=True)
        for root_f, _, files_f in os.walk(univ_img_src):
            for file_f in files_f:
                s_file = os.path.join(root_f, file_f)
                r_path = os.path.relpath(s_file, univ_img_src)
                d_file = os.path.join(target_base, r_path)
                os.makedirs(os.path.dirname(d_file), exist_ok=True)
                shutil.copy2(s_file, d_file)
    print(f"Synced {len(os.listdir(univ_img_src))} university logo assets to Laragon, repo root, and cpanel-deployment.")

# 3B. Sync acadcsirt image assets across environments
acadcsirt_img_src = os.path.join(child_dir, 'assets', 'images', 'acadcsirt')
if os.path.exists(acadcsirt_img_src):
    for target_base in [
        os.path.join(laragon_child, 'assets', 'images', 'acadcsirt'),
        os.path.join(repo_root, 'assets', 'images', 'acadcsirt'),
        os.path.join(cpanel_dir, 'assets', 'images', 'acadcsirt'),
        r'C:\laragon\www\inotek\wp-content\uploads\acadcsirt',
        os.path.join(cpanel_dir, 'wp-content', 'uploads', 'acadcsirt')
    ]:
        os.makedirs(target_base, exist_ok=True)
        for root_f, _, files_f in os.walk(acadcsirt_img_src):
            for file_f in files_f:
                s_file = os.path.join(root_f, file_f)
                r_path = os.path.relpath(s_file, acadcsirt_img_src)
                d_file = os.path.join(target_base, r_path)
                os.makedirs(os.path.dirname(d_file), exist_ok=True)
                shutil.copy2(s_file, d_file)
    print("Synced acadcsirt image assets to Laragon, repo root, and cpanel-deployment.")

# 3C. Sync documents directory across environments
docs_src = os.path.join(child_dir, 'assets', 'documents')
if os.path.exists(docs_src):
    for target_base in [
        os.path.join(laragon_child, 'assets', 'documents'),
        os.path.join(repo_root, 'assets', 'documents'),
        os.path.join(cpanel_dir, 'assets', 'documents')
    ]:
        os.makedirs(target_base, exist_ok=True)
        for root_f, _, files_f in os.walk(docs_src):
            for file_f in files_f:
                s_file = os.path.join(root_f, file_f)
                r_path = os.path.relpath(s_file, docs_src)
                d_file = os.path.join(target_base, r_path)
                os.makedirs(os.path.dirname(d_file), exist_ok=True)
                shutil.copy2(s_file, d_file)
    print("Synced document assets to Laragon, repo root, and cpanel-deployment.")

# 4. Re-generate inotek-child.zip and cpanel-deployment/inotek-child.zip
def make_child_zip(zip_path):
    os.makedirs(os.path.dirname(zip_path), exist_ok=True)
    with zipfile.ZipFile(zip_path, 'w', zipfile.ZIP_DEFLATED) as zipf:
        for root, dirs, files in os.walk(child_dir):
            for file in files:
                file_path = os.path.join(root, file)
                rel_path = os.path.relpath(file_path, os.path.dirname(child_dir))
                zipf.write(file_path, rel_path)
    print(f"Generated zip: {zip_path} ({os.path.getsize(zip_path)} bytes)")

make_child_zip(os.path.join(repo_root, 'inotek-child.zip'))
make_child_zip(os.path.join(cpanel_dir, 'inotek-child.zip'))

print("All sync operations and package zips completed successfully!")
