with open('cpanel-deployment/inotek_database_export.sql', 'r', encoding='utf-8', errors='ignore') as f:
    in_posts = False
    for line in f:
        if 'INSERT INTO `wp_posts`' in line:
            in_posts = True
            # Let's search for "Designing" or "warta" in this line
            import re
            parts = line.split("),(")
            print(f"Total post entries in INSERT: {len(parts)}")
            for p in parts:
                p_lower = p.lower()
                if 'designing' in p_lower:
                    print("Found designing entry:", p[:250])
                if 'warta' in p_lower:
                    print("Found warta entry:", p[:250])
            break
