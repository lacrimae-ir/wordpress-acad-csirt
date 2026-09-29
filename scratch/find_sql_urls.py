with open('cpanel-deployment/inotek_database_export.sql', 'r', encoding='utf-8', errors='ignore') as f:
    for i, line in enumerate(f, 1):
        if 'localhost/inotek' in line:
            print(f"Line {i}: {line[:140]}...")
