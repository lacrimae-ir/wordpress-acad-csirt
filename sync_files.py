import shutil
import os

repo_root = r'c:\Users\bunga\Downloads\themeforest-93W52bdh-inotek-it-solution-wordpress-theme\inotek-it-solution-wordpress-theme'
child_dir = os.path.join(repo_root, 'inotek-child')
laragon_child = r'C:\laragon\www\inotek\wp-content\themes\inotek-child'
cpanel_dir = os.path.join(repo_root, 'cpanel-deployment')

files_to_sync = [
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
    (os.path.join('inc', 'acadcsirt-footer.php'), os.path.join('inc', 'acadcsirt-footer.php')),
    (os.path.join('inc', 'acadcsirt-head-engine.php'), os.path.join('inc', 'acadcsirt-head-engine.php')),
    (os.path.join('inc', 'join-now-modal.php'), os.path.join('inc', 'join-now-modal.php')),
    (os.path.join('inc', 'acadcsirt-form-handlers.php'), os.path.join('inc', 'acadcsirt-form-handlers.php')),
    (os.path.join('assets', 'css', 'acadcsirt-blog.css'), os.path.join('assets', 'css', 'acadcsirt-blog.css')),
    (os.path.join('assets', 'css', 'acadcsirt-home.css'), os.path.join('assets', 'css', 'acadcsirt-home.css')),
    (os.path.join('assets', 'css', 'acadcsirt-history.css'), os.path.join('assets', 'css', 'acadcsirt-history.css')),
    (os.path.join('assets', 'js', 'acadcsirt-blog.js'), os.path.join('assets', 'js', 'acadcsirt-blog.js')),
    (os.path.join('assets', 'js', 'acadcsirt-home.js'), os.path.join('assets', 'js', 'acadcsirt-home.js')),
    (os.path.join('assets', 'js', 'acadcsirt-lang.js'), os.path.join('assets', 'js', 'acadcsirt-lang.js')),
    (os.path.join('assets', 'js', 'acadcsirt-ui-fingerprint.js'), os.path.join('assets', 'js', 'acadcsirt-ui-fingerprint.js')),
    (os.path.join('assets', 'images', 'hero_indonesia_constellation_map.svg'), os.path.join('assets', 'images', 'hero_indonesia_constellation_map.svg'))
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
    print(f"Copied to Laragon: {laragon_target}")

    # 2. Sync to repo root
    root_target = os.path.join(repo_root, dst_rel)
    os.makedirs(os.path.dirname(root_target), exist_ok=True)
    shutil.copy2(src_file, root_target)
    print(f"Copied to repo root: {root_target}")

    # 3. Sync to cpanel-deployment if exists
    cpanel_target = os.path.join(cpanel_dir, dst_rel)
    if os.path.exists(os.path.dirname(cpanel_target)):
        shutil.copy2(src_file, cpanel_target)
        print(f"Copied to cpanel-deployment: {cpanel_target}")

print("Sync completed successfully!")
