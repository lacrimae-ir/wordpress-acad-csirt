# -*- coding: utf-8 -*-
import json
import re
import os

repo_root = r'c:\Users\bunga\Downloads\themeforest-93W52bdh-inotek-it-solution-wordpress-theme\inotek-it-solution-wordpress-theme'

# Clean EN content for post-71
post71_en_content = """
<div style="max-width: 800px; margin: auto; font-family: sans-serif; line-height: 1.6;">

    <div style="text-align: center; margin-bottom: 30px;">
        <img decoding="async" src="/wp-content/uploads/acadcsirt/cached/WhatsApp-Image-2024-06-19-at-00.22.32-1.jpeg" alt="Poster Campuses in Cyber Danger" style="max-width: 400px; width: 100%; height: auto; border: 1px solid rgba(255, 255, 255, 0.12); padding: 5px;">
    </div>

    <div style="margin-bottom: 40px; text-align: justify;">
        <p>The ACAD-CSIRT event on <strong>June 20, 2024</strong> held at the <strong>Ebenezer Building</strong> carried the theme <strong>“Campuses in Cyber Danger”</strong>.</p>
        <p>This event also served as an important milestone for the formation of a <strong>Collaborative Computer Security Incident Response Team (CSIRT) community</strong> specifically for higher education institutions in the Greater Jakarta (JABODETABEK) region. This initiative is expected to strengthen collective cyber defense across the academic sector.</p>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
        
        <div style="border: 1px solid rgba(255, 255, 255, 0.12); padding: 5px; height: 250px;">
            <img decoding="async" src="/wp-content/uploads/acadcsirt/cached/WhatsApp-Image-2024-06-20-at-21.57.23-1-1.jpeg" alt="Activity 1" style="width: 100%; height: 100%; object-fit: cover; display: block;">
        </div>

        <div style="border: 1px solid rgba(255, 255, 255, 0.12); padding: 5px; height: 250px;">
            <img decoding="async" src="/wp-content/uploads/acadcsirt/news-kampus-bahaya-siber.jpg" alt="Activity 2" style="width: 100%; height: 100%; object-fit: cover; display: block;">
        </div>

        <div style="border: 1px solid rgba(255, 255, 255, 0.12); padding: 5px; height: 250px;">
            <img decoding="async" src="/wp-content/uploads/acadcsirt/cached/WhatsApp-Image-2024-06-20-at-21.57.22-2-1.jpeg" alt="Activity 3" style="width: 100%; height: 100%; object-fit: cover; display: block;">
        </div>

        <div style="border: 1px solid rgba(255, 255, 255, 0.12); padding: 5px; height: 250px;">
            <img decoding="async" src="/wp-content/uploads/acadcsirt/cached/WhatsApp-Image-2024-06-20-at-21.57.23-1-1.jpeg" alt="Activity 4" style="width: 100%; height: 100%; object-fit: cover; display: block;">
        </div>

    </div>

    <p style="font-size: 12px; font-style: italic; margin-top: 15px; text-align: center;">
        Documentation of the collaborative CSIRT community formation event in the Greater Jakarta (JABODETABEK) region.
    </p>

</div>
"""

# Clean EN content for post-93 (with all 9 speakers)
post93_en_content = """
<div style="max-width: 850px; margin: auto; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; line-height: 1.8; padding: 10px;">

    <div style="text-align: justify; margin-bottom: 30px;">
        <p>October 29, 2022 marked a historic milestone for ACAD-CSIRT. After 11 years, the organization finally held its 2nd National Congress (Munas). The 2nd Munas took place at Maranatha Christian University Bandung, attended by 300 delegates representing 74 universities across Indonesia. The theme of this 2nd Munas was <strong>"Building National Academy–CSIRT in the Challenging Times"</strong>.</p>
    </div>

    <div style="margin-bottom: 30px; text-align: center; background: rgba(255, 255, 255, 0.04); padding: 10px; border: 1px solid rgba(255, 255, 255, 0.12);">
        <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden;">
            <iframe src="https://www.youtube.com/embed/UHy13Xt6mFY" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0;" allowfullscreen></iframe>
        </div>
        <p style="font-size: 12px; margin-top: 5px; font-style: italic;">Kompas TV Coverage: Indonesian Academics Prepare Against Cyber Attacks</p>
    </div>

    <div style="margin-bottom: 30px; text-align: center;">
        <img decoding="async" src="/wp-content/uploads/acadcsirt/cached/IMG_1027.jpg" style="max-width: 100%; height: auto; border: 1px solid rgba(255, 255, 255, 0.12);">
    </div>

    <div style="margin-bottom: 30px;">
        <p>MUNAS II featured distinguished keynote speakers from national and international institutions:</p>
        <ol style="padding-left: 20px;">
            <li><strong>Mochamad Ridwan Kamil, S.T., M.U.D.</strong> (Governor of West Java) – <em>“Toward Stronger National CSIRT”</em></li>
            <li><strong>Lt. Gen. TNI (Ret.) Hinsa Siburian</strong> (Head of BSSN) – <em>“Building Academic-CSIRT: Prepare Together, Respond Stronger”</em></li>
            <li><strong>Muhamad Hasan Chabibie, S.T., M.Si.</strong> (Head of Pusdatin Kemendikbudristek) – <em>“CSIRT Good Governance in Higher Education”</em></li>
            <li><strong>Prof. Dr. Ir. Richardus Eko Indrajit, M.Sc., MBA., MA., M.Phil., M.Si.</strong> (Rector of Pradita University) – <em>“National Acad-CSIRT Roadmap”</em></li>
            <li><strong>Adli Wahid, B.Comm., M.Sc. Comp</strong> (APNIC) – <em>“Building CSIRT Community in Asia Pacific”</em></li>
            <li><strong>Mr. Kamata</strong> (FS-ISAC Organization) – <em>“CSIRT Community: Japan’s Experience”</em></li>
            <li><strong>Dr. Ika Mardiah, M.Si.</strong> (Head of West Java Diskominfo) – <em>“Equipping people to improve CSIRT capability”</em></li>
            <li><strong>M. Samsuri, S.Pd., MT</strong> (Head of LLDikti Region IV) – <em>“Building bridges in National Academy CSIRT collaboration to support MBKM Program”</em></li>
            <li><strong>Amien Harisen Rosyandino, M.Kom</strong> (Practitioner) – <em>“Building People’s Competency in Acad-CSIRT”</em></li>
        </ol>
    </div>

    <div style="margin-bottom: 30px; text-align: center;">
        <img decoding="async" src="/wp-content/uploads/acadcsirt/cached/IMG_7493-scaled.jpg" style="max-width: 100%; height: auto; border: 1px solid rgba(255, 255, 255, 0.12);">
    </div>

    <div style="margin-bottom: 30px; text-align: justify;">
        <p>The core resolution of the 2nd ACAD-CSIRT National Congress was the election of the General Chairman, who will serve for a 4-year term (2022–2026). All congress delegates unanimously agreed to appoint <strong>Prof. Dr. Ir. Richardus Eko Indrajit, M.Sc., MBA., MA., M.Phil., M.Si.</strong> as ACAD-CSIRT General Chairman for the 2022–2026 period. The newly elected Chairman was subsequently mandated to form the management board within 30 days.</p>
    </div>

    <div style="margin-bottom: 30px; text-align: center;">
        <img decoding="async" src="/wp-content/uploads/acadcsirt/cached/IMG_0994-scaled.jpeg" style="max-width: 100%; height: auto; border: 1px solid rgba(255, 255, 255, 0.12);">
    </div>

    <div style="margin-bottom: 40px; text-align: center; border-top: 1px solid rgba(255, 255, 255, 0.1); padding-top: 20px;">
        <p>The organizing committee extends its sincere gratitude to all parties who supported the successful organization of this event. We look forward to seeing you at the next ACAD-CSIRT event.</p>
    </div>

    <div style="background: rgba(255, 255, 255, 0.04); padding: 15px; border-left: 4px solid #E06341;">
        <p style="margin: 0; font-weight: bold;">Media Coverage:</p>
        <a href="https://jabar.tribunnews.com/2022/10/29/acad-csirt-gelar-seminar-nasional-dan-munas-di-kampus-universitas-kristen-maranatha" target="_blank" style="color: #38BDF8; text-decoration: underline;">
            Read full coverage on TribunNews Jabar
        </a>
    </div>

</div>
"""

# Clean EN content for post-85
post85_en_content = """
<div class="wp-block-image">
<figure class="aligncenter size-large"><img loading="lazy" decoding="async" width="1024" height="657" src="/wp-content/uploads/acadcsirt/cached/15-1-1024x657.jpg" alt="ACAD-CSIRT Leadership Decree" class="wp-image-86" sizes="auto, (max-width: 1024px) 100vw, 1024px" /></figure>
</div>

<div style="max-width: 800px; margin: auto; font-family: sans-serif; line-height: 1.5;">
    <div style="margin-bottom: 20px;">
        <p><strong>Chairman:</strong><br>
        Prof. Dr. Ir. Richardus Eko Indrajit, M.Sc., MBA., MA., M.Phil., M.Si.</p>

        <p><strong>Chief of Operation:</strong><br>
        Dr. Ir. Charles Lim, BSc., MSc., CCSE, CTIA, CHFI, EDRP, ECSA, ECSP, ECIH, CEH, CE.</p>

        <p><strong>Chief of Organisation:</strong><br>
        Solikin, S.Si., M.T.</p>
    </div>

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 30px;">
        <tbody>
            <tr>
                <td colspan="2" style="padding: 10px 0; border-bottom: 1px solid rgba(255, 255, 255, 0.15);"><strong>1. Deputy Chief of Organisation:</strong></td>
            </tr>
            <tr>
                <td style="padding: 8px 0 8px 20px; width: 40%; vertical-align: top;">a) Deputy 1 (Secretary General)</td>
                <td style="padding: 8px 0;">: Muhammad Ainur Rony, S.Kom, M.T.I.</td>
            </tr>
            <tr>
                <td style="padding: 8px 0 8px 20px; vertical-align: top;">b) Deputy 2 (Finance)</td>
                <td style="padding: 8px 0;">: Prof. Dwiza Riana, S.Si., M.M., M.Kom</td>
            </tr>
            <tr>
                <td style="padding: 8px 0 8px 20px; vertical-align: top;">c) Deputy 3 (General Affairs)</td>
                <td style="padding: 8px 0;">: Djoni Setiawan K., S.T., M.T.</td>
            </tr>
            <tr>
                <td colspan="2" style="padding: 20px 0 10px 0; border-bottom: 1px solid rgba(255, 255, 255, 0.15);"><strong>2. Deputy Chief of Operation:</strong></td>
            </tr>
            <tr>
                <td style="padding: 8px 0 8px 20px; vertical-align: top;">a) Deputy 1 (Collaboration, IR Operations & Curriculum Lead)</td>
                <td style="padding: 8px 0;">: M. Izman Herdiansyah, S.T., M.M., Ph.D.</td>
            </tr>
            <tr>
                <td style="padding: 8px 0 8px 20px; vertical-align: top;">b) Deputy 2 (Competency Development & Curriculum co-lead)</td>
                <td style="padding: 8px 0;">: Dr. Baskoro Adi P., S.Kom., M.Kom.</td>
            </tr>
            <tr>
                <td style="padding: 8px 0 8px 20px; vertical-align: top;">c) Deputy 3 (Cooperation & Public Relations)</td>
                <td style="padding: 8px 0;">: Dr. Nina Kurnia Hikmawati, S.E., M.M.</td>
            </tr>
        </tbody>
    </table>

    <div style="border-top: 1px solid rgba(255, 255, 255, 0.15); padding-top: 20px; text-align: center;">
        <a href="https://drive.google.com/file/d/1Jh8aofr7Hv7NTC-b27qaUrOBfi2Y_R40/view?usp=sharing" target="_blank" style="font-weight: bold; text-decoration: underline; color: #38BDF8;">
            Download File SK Kepengurusan
        </a>
    </div>

</div>
"""

# 1. Update bilingual_articles.json
json_path = os.path.join(repo_root, 'bilingual_articles.json')
if os.path.exists(json_path):
    with open(json_path, 'r', encoding='utf-8') as f:
        data = json.load(f)
    if 'post-71' in data:
        data['post-71']['en']['content'] = post71_en_content
    if 'post-93' in data:
        data['post-93']['en']['content'] = post93_en_content
    if 'post-85' in data:
        data['post-85']['en']['content'] = post85_en_content
    with open(json_path, 'w', encoding='utf-8') as f:
        json.dump(data, f, indent=2, ensure_ascii=False)
    print("Updated bilingual_articles.json")

# 2. Update JS files
js_files = [
    os.path.join(repo_root, 'inotek-child', 'assets', 'js', 'acadcsirt-lang.js'),
    os.path.join(repo_root, 'assets', 'js', 'acadcsirt-lang.js'),
    os.path.join(repo_root, 'cpanel-deployment', 'assets', 'js', 'acadcsirt-lang.js'),
    os.path.join(repo_root, 'acadcsirt-lang.js')
]

for jf in js_files:
    if not os.path.exists(jf):
        continue
    with open(jf, 'r', encoding='utf-8') as f:
        content = f.read()

    # Replace post-71 en content
    # Matches: "post-71": { ... en: { ... content: "..." }
    # Let's do a reliable replacement using regex or marker
    pattern_71 = r'("post-71"\s*:\s*\{[\s\S]*?en\s*:\s*\{[\s\S]*?content\s*:\s*)("[^"]*"|`[^`]*`)'
    pattern_93 = r'("post-93"\s*:\s*\{[\s\S]*?en\s*:\s*\{[\s\S]*?content\s*:\s*)("[^"]*"|`[^`]*`)'
    pattern_85 = r'("post-85"\s*:\s*\{[\s\S]*?en\s*:\s*\{[\s\S]*?content\s*:\s*)("[^"]*"|`[^`]*`)'

    # Use lambda to avoid regex replacement escape issues
    def repl_71(m):
        return m.group(1) + json.dumps(post71_en_content)

    def repl_93(m):
        return m.group(1) + json.dumps(post93_en_content)

    def repl_85(m):
        return m.group(1) + json.dumps(post85_en_content)

    content = re.sub(pattern_71, repl_71, content)
    content = re.sub(pattern_93, repl_93, content)
    content = re.sub(pattern_85, repl_85, content)

    with open(jf, 'w', encoding='utf-8') as f:
        f.write(content)
    print(f"Updated {jf}")

print("All files patched successfully.")
