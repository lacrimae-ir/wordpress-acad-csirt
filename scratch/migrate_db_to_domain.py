import re

OLD_URL = 'http://localhost/inotek'
NEW_URL = 'https://acad-csirt.org'
OLD_ESCAPED = 'http:\\/\\/localhost\\/inotek'
NEW_ESCAPED = 'https:\\/\\/acad-csirt.org'

def migrate_sql(input_file, output_file):
    with open(input_file, 'r', encoding='utf-8', errors='ignore') as f:
        content = f.read()

    # 1. Update escaped serialized strings: s:LEN:\"...OLD_URL...\"
    def fix_escaped_serialized(match):
        slashes = match.group(2)
        old_str = match.group(3)
        count = old_str.count(OLD_URL)
        diff = (len(NEW_URL) - len(OLD_URL)) * count
        new_len = int(match.group(1)) + diff
        new_str = old_str.replace(OLD_URL, NEW_URL)
        return f's:{new_len}:{slashes}"{new_str}{slashes}"'

    # Pattern for s:123:\"...\" or s:123:\\\"...\\\"
    pattern_escaped = re.compile(r's:(\d+):(\\+)"([^"\\]*?' + re.escape(OLD_URL) + r'[^"\\]*?)\2"')
    
    # Run replacement until no more matches
    content = pattern_escaped.sub(fix_escaped_serialized, content)

    # 2. Update standard serialized strings: s:LEN:"...OLD_URL..."
    pattern_standard = re.compile(r's:(\d+):"([^"]*?' + re.escape(OLD_URL) + r'[^"]*?)"')
    def fix_standard_serialized(match):
        old_str = match.group(2)
        count = old_str.count(OLD_URL)
        diff = (len(NEW_URL) - len(OLD_URL)) * count
        new_len = int(match.group(1)) + diff
        new_str = old_str.replace(OLD_URL, NEW_URL)
        return f's:{new_len}:"{new_str}"'

    content = pattern_standard.sub(fix_standard_serialized, content)

    # 3. Update JSON escaped slashes: http:\/\/localhost\/inotek -> https:\/\/acad-csirt.org
    content = content.replace(OLD_ESCAPED, NEW_ESCAPED)

    # 4. Update all remaining occurrences of OLD_URL
    content = content.replace(OLD_URL, NEW_URL)

    with open(output_file, 'w', encoding='utf-8') as f:
        f.write(content)

    print(f"Migrated {input_file} -> {output_file} successfully!")

if __name__ == '__main__':
    migrate_sql('cpanel-deployment/inotek_database_export.sql', 'cpanel-deployment/inotek_database_acad_csirt_org.sql')
