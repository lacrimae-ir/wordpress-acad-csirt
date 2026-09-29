with open('cpanel-deployment/inotek_database_export.sql', 'r', encoding='utf-8', errors='ignore') as f:
    for i, line in enumerate(f, 1):
        if 'siteurl' in line or 'home' in line:
            if 'INSERT INTO `wp_options`' in line:
                print(f"Line {i} in wp_options has siteurl or home")
                # find where siteurl is
                idx = line.find('siteurl')
                if idx != -1:
                    print("siteurl context:", line[max(0, idx-20):idx+50])
                idx2 = line.find("'home'")
                if idx2 != -1:
                    print("home context:", line[max(0, idx2-20):idx2+50])
