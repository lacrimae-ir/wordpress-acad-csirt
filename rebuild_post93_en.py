# -*- coding: utf-8 -*-
"""
Full clean rebuild of post-93 EN content.
Replaces the corrupted mixed ID/EN content with a clean, pure English version
that mirrors the ID content structure with all media in correct positions.
"""
import json

with open('bilingual_articles.json', 'r', encoding='utf-8') as f:
    articles = json.load(f)

# The complete, clean EN content for post-93 (Munas II ACAD-CSIRT 2022 at Maranatha)
# Mirrors the ID structure: intro | youtube | img1 | speakers | img2 | election | img3 | closing | link
EN_CONTENT = """\

<div style="max-width: 850px; margin: auto; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; line-height: 1.8; color: #333; padding: 10px;">

    <div style="text-align: justify; margin-bottom: 30px;">
        <p>October 29, 2022 marked a historic milestone for ACAD-CSIRT. After 11 years, the organization finally held its 2nd National Congress (Munas). The 2nd Munas took place at Maranatha Christian University Bandung, attended by 300 delegates representing 74 universities across Indonesia. The theme of this 2nd Munas was <strong>"Building National Academy&ndash;CSIRT in the Challenging Times"</strong>.</p>
    </div>

    <div style="margin-bottom: 30px; text-align: center; background: #f4f4f4; padding: 10px; border: 1px solid #ddd;">
        <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden;">
            <iframe src="https://www.youtube.com/embed/UHy13Xt6mFY" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0;" allowfullscreen></iframe>
        </div>
        <p style="font-size: 12px; margin-top: 5px; font-style: italic;">Kompas TV Coverage: Indonesian Academics Prepare Against Cyber Attacks</p>
    </div>

    <div style="margin-bottom: 30px; text-align: center;">
        <img decoding="async" src="https://acad-csirt.org/wp-content/uploads/2026/02/IMG_1027.jpg" style="max-width: 100%; height: auto; border: 1px solid #ddd;">
    </div>

    <div style="margin-bottom: 30px;">
        <p>MUNAS II featured distinguished keynote speakers from national and international institutions:</p>
        <ol style="padding-left: 20px;">
            <li><strong>Mochamad Ridwan Kamil, S.T., M.U.D.</strong> (Governor of West Java) &ndash; <em>&ldquo;Toward Stronger National CSIRT&rdquo;</em></li>
            <li><strong>Lt. Gen. TNI (Ret.) Hinsa Siburian</strong> (Head of BSSN) &ndash; <em>&ldquo;Building Academic-CSIRT: Prepare Together, Respond Stronger&rdquo;</em></li>
            <li><strong>Muhamad Hasan Chabibie, S.T., M.Si.</strong> (Head of Pusdatin Kemendikbudristek) &ndash; <em>&ldquo;CSIRT Good Governance in Higher Education&rdquo;</em></li>
            <li><strong>Prof. Dr. Ir. Richardus Eko Indrajit</strong> (Rector of Pradita University) &ndash; <em>&ldquo;National Acad-CSIRT Roadmap&rdquo;</em></li>
            <li><strong>Adli Wahid, B.Comm., M.Sc. Comp</strong> (APNIC) &ndash; <em>&ldquo;Building CSIRT Community in Asia Pacific&rdquo;</em></li>
            <li><strong>Mr. Kamata</strong> (FS-ISAC) &ndash; <em>&ldquo;CSIRT Community: Japan&rsquo;s Experience&rdquo;</em></li>
        </ol>
    </div>

    <div style="margin-bottom: 30px; text-align: center;">
        <img decoding="async" src="https://acad-csirt.org/wp-content/uploads/2026/02/IMG_7493-scaled.jpg" style="max-width: 100%; height: auto; border: 1px solid #ddd;">
    </div>

    <div style="margin-bottom: 30px; text-align: justify;">
        <p>The core resolution of the 2nd ACAD-CSIRT National Congress was the election of the General Chairman, who will serve for a 4-year term (2022&ndash;2026). All congress delegates unanimously agreed to appoint <strong>Prof. Dr. Ir. Richardus Eko Indrajit, M.Sc., MBA., MA., M.Phil., M.Si.</strong> as ACAD-CSIRT General Chairman for the 2022&ndash;2026 period. The newly elected Chairman was subsequently mandated to form the management board within 30 days.</p>
    </div>

    <div style="margin-bottom: 30px; text-align: center;">
        <img decoding="async" src="https://acad-csirt.org/wp-content/uploads/2026/02/IMG_0994-scaled.jpeg" style="max-width: 100%; height: auto; border: 1px solid #ddd;">
    </div>

    <div style="margin-bottom: 40px; text-align: center; border-top: 1px solid #eee; padding-top: 20px;">
        <p>The organizing committee extends its sincere gratitude to all parties who supported the successful organization of this event. We look forward to seeing you at the next ACAD-CSIRT event.</p>
    </div>

    <div style="background-color: #f9f9f9; padding: 15px; border-left: 5px solid #004085;">
        <p style="margin: 0; font-weight: bold;">Media Coverage:</p>
        <a href="https://jabar.tribunnews.com/2022/10/29/acad-csirt-gelar-seminar-nasional-dan-munas-di-kampus-universitas-kristen-maranatha" target="_blank" style="color: #004085; text-decoration: underline;">
            Read full coverage on TribunNews Jabar
        </a>
    </div>

</div>
"""

articles['post-93']['en']['content'] = EN_CONTENT

# Verify
import re
id_checks = ['Agenda utama', 'Kami panitia', 'bersejarah', 'Seluruh peserta', 'terima kasih kepada']
found_id = [c for c in id_checks if c in EN_CONTENT]
en_checks = ['October 29, 2022', 'Maranatha Christian University', 'General Chairman', 'gratitude', 'Challenging Times']
found_en = [c for c in en_checks if c in EN_CONTENT]

print(f"ID text remaining: {found_id}")
print(f"EN text found: {found_en}")
print(f"YouTube: {'youtube.com' in EN_CONTENT}")
print(f"Images: {len(re.findall(r'<img ', EN_CONTENT))}")
print(f"Responsive wrapper: {'padding-bottom: 56.25%' in EN_CONTENT}")

with open('bilingual_articles.json', 'w', encoding='utf-8') as f:
    json.dump(articles, f, ensure_ascii=False, indent=2)
print("Saved.")
