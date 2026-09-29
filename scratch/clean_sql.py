import re

def clean_database_sql(input_file, output_file):
    with open(input_file, 'r', encoding='utf-8', errors='ignore') as f:
        content = f.read()

    # 1. Update Page 509 Title: 'IT Solutions' -> 'Beranda | ACAD-CSIRT Indonesia'
    # Pattern: (509,0,'2025-11-09 17:11:33','2025-11-09 17:11:33','...','IT Solutions',
    content = content.replace("', 'IT Solutions', '", "', 'Beranda | ACAD-CSIRT Indonesia', '")
    content = content.replace("','IT Solutions','", "','Beranda | ACAD-CSIRT Indonesia','")

    # 2. Update Yoast meta for post 509 if present
    content = content.replace("Expert Web and Mobile UI/UX Designing Services | Inotek", "ACAD-CSIRT Indonesia | Academic Computer Security Incident Response Team")
    content = content.replace("Web and Mobile UI UX Designing", "ACAD-CSIRT Indonesia")
    
    with open(output_file, 'w', encoding='utf-8') as f:
        f.write(content)
    print(f"Cleaned {input_file} -> {output_file}")

clean_database_sql('cpanel-deployment/inotek_database_export.sql', 'cpanel-deployment/inotek_database_export.sql')
clean_database_sql('inotek_database_export.sql', 'inotek_database_export.sql')
