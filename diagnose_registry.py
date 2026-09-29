import os
root = r'c:\Users\bunga\Downloads\themeforest-93W52bdh-inotek-it-solution-wordpress-theme\inotek-it-solution-wordpress-theme\inotek-child'
for dirpath, dirs, files in os.walk(root):
    for fname in files:
        if fname.endswith('.php'):
            fpath = os.path.join(dirpath, fname)
            try:
                with open(fpath, 'r', encoding='utf-8') as f:
                    for idx, line in enumerate(f, 1):
                        if 'acadcsirt-lang' in line:
                            print(f'{fpath}:{idx}: {line.strip()[:120]}')
            except:
                pass
