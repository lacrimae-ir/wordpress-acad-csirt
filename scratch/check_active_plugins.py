with open('cpanel-deployment/inotek_database_export.sql', 'r', encoding='utf-8', errors='ignore') as f:
    for line in f:
        if 'active_plugins' in line:
            idx = line.find('active_plugins')
            print(line[max(0, idx - 20):idx + 700])
            break
