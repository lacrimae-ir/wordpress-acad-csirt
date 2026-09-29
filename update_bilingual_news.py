# -*- coding: utf-8 -*-
import json
import re
import os

repo_root = r'c:\Users\bunga\Downloads\themeforest-93W52bdh-inotek-it-solution-wordpress-theme\inotek-it-solution-wordpress-theme'
lang_js_path = os.path.join(repo_root, 'inotek-child', 'assets', 'js', 'acadcsirt-lang.js')
front_php_path = os.path.join(repo_root, 'inotek-child', 'front-page.php')

# Load dumped stories to preserve exact original markup
with open('stories_dump.json', 'r', encoding='utf-8') as f:
    raw_stories = json.load(f)

# Build comprehensive bilingual articles
articles_bilingual = {}

# 1. post-141
articles_bilingual['post-141'] = {
    'id': {
        'title': "Melampaui Perangkat Teknis: Membangun Ketahanan Nasional Melalui Layanan Keamanan Terkelola & Pertahanan Akademik",
        'category': "Event, Kemitraan",
        'date': "18 April 2026",
        'author': "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        'excerpt': "Pada 15 April 2026, Indosat Business bersama ACAD-CSIRT menyelenggarakan Cybersecurity Customer Gathering tingkat tinggi guna menjembatani fragmentasi perangkat siber melalui operasional terkelola berbasis pakar.",
        'content': """
<p class="lead-text">Pada 15 April 2026, Indosat Business menyelenggarakan Cybersecurity Customer Gathering tingkat tinggi untuk merespons realitas geopolitik dan industri: Indonesia saat ini menempati peringkat ke-8 dunia dalam kasus kebocoran data. Di tengah maraknya serangan siber berbasis AI yang mencapai 2.200 insiden per menit di seluruh nusantara, fokus strategis pertemuan ini beralih dari sekadar pengadaan perangkat baru menuju kebutuhan mendesak akan "pilot" (operator dan analis ahli) yang kompeten dalam menavigasi lanskap ancaman digital yang semakin kompleks.</p>

<p>Forum ini menghadirkan dua otoritas terkemuka di bidangnya: <strong>Luky Kurniawan (CISSP, CISM)</strong>, VP – Growth Product Factory di Indosat Business, dan <strong>Dr. Ir. Charles Lim (CSAP, Security+, CySA+, CEH)</strong>, Chief of Operation Academic Computer Security Incident Response Team (ACAD CSIRT). Pesan utama yang ditegaskan sangat lugas: ketahanan siber Indonesia bergantung pada penjembatanan jurang pemisah antara perangkat keamanan yang terfragmentasi dengan operasional terintegrasi yang dipimpin para pakar.</p>

<h3>Metafora "Pilot": Mengoperasionalkan Hutang Keamanan (Security Debt)</h3>
<p>Salah satu pokok bahasan sentral adalah kegagalan struktural dari strategi keamanan yang hanya berorientasi pada tools. Luky Kurniawan memperkenalkan metafora <em>"Instrumen Tanpa Pilot"</em>, mengibaratkan infrastruktur keamanan modern seperti kokpit pesawat yang dipenuhi jarum indikator akurat namun tanpa pilot handal untuk mengendalikannya. Kendati Next-Generation Firewall (NGFW) dan platform SIEM menghasilkan ribuan notifikasi peringatan, perangkat tersebut tidak dapat menjadi garis pertahanan mandiri tanpa analis yang responsif.</p>

<p><strong>Pertanyaan Mendasar:</strong> <em>"Apakah institusi kita benar-benar lebih tangguh dibandingkan tahun lalu? Jika sebuah insiden menembus pertahanan esok hari—seberapa cepat kita mampu memulihkannya, dan berapa kerugian yang harus ditanggung?"</em></p>

<p>Bagi banyak organisasi, jawaban atas pertanyaan tersebut mengindikasikan membengkaknya <strong>"Hutang Keamanan" (Security Debt)</strong>. Organisasi membeli perangkat berteknologi mutakhir namun kekurangan talenta manusia untuk mengoperasikannya. Dengan keterlambatan rekrutmen profesional siber mencapai 42% (IDC, 2025) serta kebutuhan 6–9 analis purnawaktu (FTE) untuk menjalankan Security Operations Center (SOC) 24/7, mengelola keamanan sendirian bukan lagi strategi yang layak, melainkan hambatan struktural yang berisiko tinggi.</p>

<h3>Kesenjangan Sektor Akademik: Titik Buta 217 Hari Deteksi Insiden</h3>
<p>Kerentanan paling kritis teridentifikasi pada sektor perguruan tinggi yang merupakan pusat pembibitan talenta masa depan bangsa. Dr. Ir. Charles Lim menggarisbawahi ketimpangan signifikan dalam infrastruktur pendidikan nasional:</p>
<ul>
    <li><strong>Skala Paparan:</strong> Indonesia memiliki lebih dari 4.416 institusi pendidikan tinggi, namun hingga tahun 2024, hanya 20+ tim CSIRT Kampus resmi yang terdaftar dan aktif.</li>
    <li><strong>Krisis Deteksi:</strong> Secara global, pendidikan menduduki peringkat ke-3 sektor paling diincar peretas. Sementara serangan siber terjadi dalam hitungan detik, rata-rata waktu yang dibutuhkan untuk mendeteksi insiden di sektor akademik mencapai <strong>217 hari</strong> (IBM).</li>
    <li><strong>Dampak Berantai:</strong> Insiden ransomware Pusat Data Nasional (PDN) 2024 yang melumpuhkan 282 instansi publik termasuk sistem registrasi mahasiswa universitas menjadi bukti nyata bahwa satu celah kerentanan dapat memicu kelumpuhan berskala nasional.</li>
</ul>

<p>Jaringan kampus yang terbuka (open network) demi mendukung fleksibilitas <em>Bring Your Own Device</em> (BYOD) sivitas akademika berkecepatan tinggi kerap dijadikan batu loncatan serangan DDoS atau sasaran eksfiltrasi 315.000+ kredensial institusi pendidikan tinggi yang terekspos.</p>

<h3>SOC-as-a-Service: Solusi Terpadu Multi-Pemangku Kepentingan</h3>
<p>Guna mengatasi krisis ancaman ini, Indosat Business bersama ACAD-CSIRT—berkolaborasi dengan <strong>APTIKOM</strong>, <strong>BSSN</strong>, dan <strong>KEMENDIKTISAINTEK</strong>—mengusung model <strong>SOC-as-a-Service</strong>. Kemitraan strategis ini memanfaatkan status ACAD-CSIRT sebagai koordinator nasional nirlaba untuk menghadirkan proteksi tingkat enterprise melalui kerangka kerja biaya bersama (shared-cost model).</p>

<p>Enam pilar utama layanan ini—Monitoring 24/7, Respons Cepat, Intelijen Ancaman (CTI), Pembinaan Talenta, Analitik Lanjutan, dan Efisiensi Anggaran—mengubah pos keamanan informasi dari beban biaya kapital menjadi hasil operasional yang berkelanjutan. Yang paling krusial, pilar "Pembinaan Talenta" menciptakan siklus berkesinambungan: mahasiswa bertindak sebagai analis lapis pertama (Tier-1 SOC Analysts), memperoleh jam terbang nyata sembari mempertahankan almamater mereka dari serangan siber.</p>

<h3>Cetak Biru Transformasi Security Command Center (SCC)</h3>
<p>Indosat Business membuktikan efektivitas pendekatan ini melalui transformasi Security Command Center (SCC) internal mereka sendiri, beralih dari sistem silo menjadi cetak biru ketahanan terpadu bagi perguruan tinggi dan mitra organisasi.</p>

<table style="width:100%; border-collapse: collapse; margin-bottom: 20px;">
    <thead>
        <tr style="background-color: rgba(224, 99, 65, 0.1);">
            <th style="padding: 10px; text-align: left; border: 1px solid rgba(255,255,255,0.1);"><strong>Fitur Operasional</strong></th>
            <th style="padding: 10px; text-align: left; border: 1px solid rgba(255,255,255,0.1);"><strong>Sebelum Transformasi</strong></th>
            <th style="padding: 10px; text-align: left; border: 1px solid rgba(255,255,255,0.1);"><strong>Setelah Transformasi (SCC Terintegrasi)</strong></th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="padding: 10px; border: 1px solid rgba(255,255,255,0.1);"><strong>Visibilitas</strong></td>
            <td style="padding: 10px; border: 1px solid rgba(255,255,255,0.1);">Telemetri terpecah di berbagai silo TI dan Cloud.</td>
            <td style="padding: 10px; border: 1px solid rgba(255,255,255,0.1);">Visibilitas tunggal menyeluruh pada Cloud, On-Premise, dan Hybrid.</td>
        </tr>
        <tr>
            <td style="padding: 10px; border: 1px solid rgba(255,255,255,0.1);"><strong>KPI Operasional</strong></td>
            <td style="padding: 10px; border: 1px solid rgba(255,255,255,0.1);">Metrik deteksi (MTTD) dan respons (MTTR) tidak konsisten.</td>
            <td style="padding: 10px; border: 1px solid rgba(255,255,255,0.1);">Cakupan deteksi terintegrasi dengan penegakan SLA ketat.</td>
        </tr>
        <tr>
            <td style="padding: 10px; border: 1px solid rgba(255,255,255,0.1);"><strong>Akuntabilitas</strong></td>
            <td style="padding: 10px; border: 1px solid rgba(255,255,255,0.1);">Banyak vendor MSSP pihak ketiga dengan birokrasi berbelit.</td>
            <td style="padding: 10px; border: 1px solid rgba(255,255,255,0.1);">Akuntabilitas tunggal dengan satu jalur eskalasi darurat.</td>
        </tr>
        <tr>
            <td style="padding: 10px; border: 1px solid rgba(255,255,255,0.1);"><strong>Nilai Strategis</strong></td>
            <td style="padding: 10px; border: 1px solid rgba(255,255,255,0.1);">Pelaporan manual berkala yang terfragmentasi.</td>
            <td style="padding: 10px; border: 1px solid rgba(255,255,255,0.1);"><strong>Pengalihan Risiko (Risk Transfer):</strong> Dashboard eksekutif siap audit.</td>
        </tr>
    </tbody>
</table>

<p>Transformasi ini menggeser paradigma dari sekadar pengadaan teknologi menjadi keputusan strategis <strong>"Pengalihan Risiko"</strong>, memungkinkan jajaran rektorat dan pimpinan universitas fokus pada tridharma perguruan tinggi tanpa cemas akan ancaman insiden digital.</p>

<h3>Kesimpulan: Membangun Garis Pertahanan Kolektif</h3>
<p>Jalan menuju ketahanan nasional menuntut lebih dari sekadar peranti lunak; dibutuhkan ekosistem kolaboratif dengan operator ahli yang siap bertindak. Melalui kemitraan strategis Indosat Business, ACAD-CSIRT, dan otoritas nasional BSSN, ekosistem pendidikan tinggi Indonesia bergerak dari postur reaktif menuju masa depan siber yang proaktif dan tangguh.</p>
<p><strong><em>"Bersama, kita wujudkan ekosistem ketahanan siber yang lebih kokoh dan berdaulat bagi Indonesia."</em></strong></p>
"""
    },
    'en': {
        'title': "Beyond the Toolset: Forging National Resilience through Expert-Led Managed Services and Academic Defense",
        'category': "Event, Partnership",
        'date': "April 18, 2026",
        'author': "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        'excerpt': "On April 15, 2026, Indosat Business convened a high-level Cybersecurity Customer Gathering with ACAD-CSIRT to address geopolitical realities and bridge fragmented security tools with expert-led operations.",
        'content': """
<p class="lead-text">On April 15, 2026, Indosat Business convened a high-level Cybersecurity Customer Gathering to address a stark geopolitical and commercial reality: Indonesia currently ranks 8th globally for data breaches. As adversaries deploy AI-augmented attacks at a rate of 2,200 per minute nationwide, the strategic focus of the event was not on the procurement of new instruments, but on the urgent necessity for qualified "pilots" to navigate an increasingly hostile digital frontier.</p>

<p>The forum featured two of the region's preeminent authorities: <strong>Luky Kurniawan (CISSP, CISM)</strong>, VP – Growth Product Factory at Indosat Business, and <strong>Dr. Ir. Charles Lim (CSAP, Security+, CySA+, CEH)</strong>, Chief of Operation at the Academic Computer Security Incident Response Team (ACAD CSIRT). Their message was clear: Indonesia’s resilience depends on bridging the chasm between fragmented security tools and integrated, expert-led operations.</p>

<h3>The "Pilot" Metaphor: Operationalizing Security Debt</h3>
<p>A central theme of the gathering was the structural failure of tool-centric security. Luky Kurniawan introduced the <em>"Instruments Without a Pilot"</em> metaphor, comparing modern security stacks to a cockpit filled with accurate but uncoordinated gauges. While Next-Generation Firewalls (NGFW) and SIEM platforms generate thousands of alerts, they do not, in isolation, constitute a defense.</p>

<p><strong>The Core Question:</strong> <em>"Are we genuinely more resilient than last year? If something gets through tomorrow—how quickly can we recover, and what will it cost?"</em></p>

<p>For many organizations, the answer reveals a growing <strong>"Security Debt."</strong> Enterprises are purchasing advanced instruments they lack the human capital to operationalize. With a 42% delay in cybersecurity hiring (IDC, 2025) and the requirement of 6–9 full-time equivalents (FTEs) to run a 24/7 Security Operations Center (SOC), "going it alone" is no longer a viable strategy; it is a structural impossibility.</p>

<h3>The Academic Gap: A 217-Day Blind Spot</h3>
<p>The vulnerability is most acute in the academic sector, which serves as the training ground for the nation's future talent. Dr. Ir. Charles Lim highlighted a dangerous imbalance in Indonesia’s educational infrastructure:</p>
<ul>
    <li><strong>The Scale of Exposure:</strong> Indonesia has over 4,416 higher education institutions, yet as of 2024, only 20+ registered Campus CSIRTs are active.</li>
    <li><strong>The Detection Crisis:</strong> Globally, education is the #3 most targeted sector. While attacks occur in seconds, the average time to detect a breach in education is <strong>217 days</strong> (IBM 2018).</li>
    <li><strong>Cascading Risks:</strong> The 2024 PDN ransomware incident, which disrupted 282 agencies including university registration systems, proved that a single failure creates national-scale paralysis.</li>
</ul>

<p>With "open" campus networks designed for high-bandwidth BYOD (Bring Your Own Device) flexibility, these institutions are often leveraged as launchpads for DDoS attacks or targets for the theft of the 315,000+ Indonesian credentials leaked in early 2024.</p>

<h3>SOC-as-a-Service: A Multi-Stakeholder Solution</h3>
<p>To counter these threats, Indosat Business and ACAD CSIRT—working alongside <strong>APTIKOM</strong>, <strong>BSSN</strong>, and <strong>KEMENDIKTISAINTEK</strong>—advocate for a <strong>SOC-as-a-Service</strong> model. This partnership leverages ACAD CSIRT’s status as a mission-driven, non-profit national coordinator to provide enterprise-grade protection through a shared-cost framework.</p>

<p>The model’s six pillars—24/7 Monitoring, Rapid Response, Threat Intelligence, Talent Development, Analytics, and Shared Costs—transform security from a capital expenditure into a sustainable operational outcome. Crucially, the "Talent Development" pillar creates a virtuous cycle: students serve as SOC analysts, gaining real-world experience while actively defending their own institutions.</p>

<h3>Leading by Example: Indosat’s SCC Blueprint</h3>
<p>Indosat Business validates this approach through its own internal Security Command Center (SCC) transformation. By moving away from fragmented silos, Indosat has turned its security posture into a repeatable blueprint for its customers.</p>

<table style="width:100%; border-collapse: collapse; margin-bottom: 20px;">
    <thead>
        <tr style="background-color: rgba(224, 99, 65, 0.1);">
            <th style="padding: 10px; text-align: left; border: 1px solid rgba(255,255,255,0.1);"><strong>Feature</strong></th>
            <th style="padding: 10px; text-align: left; border: 1px solid rgba(255,255,255,0.1);"><strong>Before Transformation</strong></th>
            <th style="padding: 10px; text-align: left; border: 1px solid rgba(255,255,255,0.1);"><strong>After Transformation (Current SCC)</strong></th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="padding: 10px; border: 1px solid rgba(255,255,255,0.1);"><strong>Visibility</strong></td>
            <td style="padding: 10px; border: 1px solid rgba(255,255,255,0.1);">Fragmented telemetry across IT and Cloud silos.</td>
            <td style="padding: 10px; border: 1px solid rgba(255,255,255,0.1);">Unified view across Cloud, On-premise, and Hybrid.</td>
        </tr>
        <tr>
            <td style="padding: 10px; border: 1px solid rgba(255,255,255,0.1);"><strong>Operational KPIs</strong></td>
            <td style="padding: 10px; border: 1px solid rgba(255,255,255,0.1);">Inconsistent MTTD and MTTR (Detection/Response).</td>
            <td style="padding: 10px; border: 1px solid rgba(255,255,255,0.1);">Integrated coverage with strict, enforced SLAs.</td>
        </tr>
        <tr>
            <td style="padding: 10px; border: 1px solid rgba(255,255,255,0.1);"><strong>Accountability</strong></td>
            <td style="padding: 10px; border: 1px solid rgba(255,255,255,0.1);">Multiple SI/MSSP partners with handoff loops.</td>
            <td style="padding: 10px; border: 1px solid rgba(255,255,255,0.1);">Single accountability; one escalation path.</td>
        </tr>
        <tr>
            <td style="padding: 10px; border: 1px solid rgba(255,255,255,0.1);"><strong>Strategic Value</strong></td>
            <td style="padding: 10px; border: 1px solid rgba(255,255,255,0.1);">Manual, fragmented reporting.</td>
            <td style="padding: 10px; border: 1px solid rgba(255,255,255,0.1);"><strong>Risk Transfer:</strong> Audit-ready, executive-level visibility.</td>
        </tr>
    </tbody>
</table>

<p>This transformation shifts the narrative from technology acquisition to a <strong>"Risk Transfer"</strong> decision, allowing leadership to focus on strategic growth rather than vendor management.</p>

<h3>Conclusion: A Unified Defense</h3>
<p>The path to national resilience requires more than better software; it requires a unified ecosystem of expert pilots. Through the collaboration of Indosat Business, ACAD CSIRT, and national authorities like BSSN, Indonesia is finally moving from a reactive posture to a proactive, resilient future.</p>
<p><strong><em>"Together, we build a stronger, more resilient cybersecurity ecosystem for Indonesia and beyond."</em></strong></p>
"""
    }
}

# 2. post-108
articles_bilingual['post-108'] = {
    'id': {
        'title': "Web Defacement: Cuma Pamer Hingga Mau Jadi ‘Pahlawan’",
        'category': "Warta Konsorsium",
        'date': "12 Maret 2026",
        'author': "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        'excerpt': "Web Defacement atau biasa disebut Web Gravity adalah sebuah kegiatan hacking yang sangat digemari oleh anak-anak muda saat ini di belahan dunia manapun untuk mencari popularitas di dunia underground.",
        'content': raw_stories['post-108']['content']
    },
    'en': {
        'title': "Web Defacement: Mere Showing Off to Becoming a 'Hero'",
        'category': "Consortium News",
        'date': "March 12, 2026",
        'author': "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        'excerpt': "Web Defacement, also known as Web Gravity, is a hacking activity popular among youth worldwide to seek recognition and underground notoriety by defacing institutional websites.",
        'content': """
<div style="max-width: 850px; margin: auto; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; line-height: 1.8; color: #333; padding: 10px;">
    <div style="text-align: justify; margin-bottom: 30px;">
        <p><strong>Web Defacement</strong>, commonly termed <em>Web Gravity</em>, is a cyber intrusion activity remarkably favored by novice hackers across the globe.</p>
        <p>By executing website defacement, their notoriety and peer status rapidly escalate in the underground community. The quicker they infiltrate external servers, the higher their rank ascends.</p>
        <p>What exactly is web defacement? Here is an authentic breakdown of this pervasive attack methodology for readers seeking deeper technical context.</p>
        <p>Web Defacement represents the act of altering the visual appearance of a website or web application. This vandalization ranges from vibrant cosmetic modifications to injecting inflammatory text, proclamations like <em>'Hacked by Dr. Kruzz'</em>, or replacing original homepage templates entirely.</p>
    </div>

    <h3 style="border-bottom: 1px solid #ddd; padding-bottom: 10px; color: #444;">5 Core Motives Behind Web Defacement:</h3>

    <div style="margin-top: 25px;">
        <h4>1. Chasing Notoriety & Peer Reputation</h4>
        <p>Hackers compete to penetrate web servers and imprint their pseudonyms on high-visibility domains, ensuring visitors worldwide witness their intrusion footprint. <strong>Examples:</strong> Defacements targeting high-profile federal and corporate domains.</p>
    </div>

    <div style="margin-top: 25px;">
        <h4>2. Hacktivism & Peace Missions</h4>
        <p>Ideological groups execute defacements to broadcast socio-political messages or environmental manifestos to public audiences. <strong>Example:</strong> Digital demonstrations demanding ocean ecosystem preservation.</p>
    </div>

    <div style="margin-top: 25px;">
        <h4>3. Extortion & Coercion</h4>
        <p>Threat actors deploy defacements alongside distributed denial-of-service disruptions to pressure institutional administrations into political concessions.</p>
    </div>

    <div style="margin-top: 25px;">
        <h4>4. Commercial & Financial Motives</h4>
        <p>Monetized intrusions where actors are contracted by third-party adversaries to damage commercial reputation or extort recovery fees from victims.</p>
    </div>

    <div style="margin-top: 25px;">
        <h4>5. Cyber Rivalry & 'Hero' Complex</h4>
        <p>Retaliatory defacement waves spurred by regional geopolitical disputes, where patriotic hacktivists launch reciprocal assaults against counterpart websites.</p>
    </div>

    <hr style="margin: 50px 0 30px 0; border: 0; border-top: 1px solid #eee;">

    <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; display: flex; align-items: center; gap: 20px;">
        <div>
            <h4 style="margin: 0 0 5px 0;">About the Author</h4>
            <p style="margin: 0; font-size: 14px; color: #555;">
                <strong>IGN Mantra</strong>, Cybersecurity & Defense Researcher. Head of Indonesia Academic CERT/CSIRT Incident Handling Lab. <br>
                Email: <a href="mailto:mantra@acad-csirt.or.id" style="color: #b22222;">mantra@acad-csirt.or.id</a>
            </p>
        </div>
    </div>
</div>
"""
    }
}

# 3. post-103
articles_bilingual['post-103'] = {
    'id': {
        'title': "“Journey To Munas” Audiensi Dengan Pihak BSSN",
        'category': "Warta Konsorsium",
        'date': "15 Februari 2026",
        'author': "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        'excerpt': "Panitia Munas ACAD-CSIRT ke-2 yang diwakili oleh Bpk. Solikin, Bpk. Rony, Bpk. Hadi, dan Bpk. Ahsani dalam kesempatan ini melakukan audiensi dengan pihak BSSN untuk persiapan musyawarah nasional.",
        'content': raw_stories['post-103']['content']
    },
    'en': {
        'title': "“Journey To Munas” Audience with BSSN Leadership",
        'category': "Consortium News",
        'date': "February 15, 2026",
        'author': "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        'excerpt': "The 2nd ACAD-CSIRT Munas committee, represented by Solikin, Rony, Hadi, and Ahsani, held an official audience with BSSN leadership in preparation for the upcoming national congress.",
        'content': """
<div style="max-width: 800px; margin: auto; color: #333; line-height: 1.6; font-family: sans-serif;">
    <div style="text-align: center; margin-bottom: 30px;">
        <img decoding="async" src="/wp-content/uploads/acadcsirt/news-audiensi-bssn.jpg" alt="ACAD-CSIRT Audience with BSSN" style="max-width: 100%; height: auto; border-radius: 4px; border: 1px solid #ddd; padding: 5px;">
    </div>

    <div style="padding: 10px 25px; border-left: 4px solid #444; text-align: justify; background-color: #fcfcfc;">
        <p style="margin: 0;">
            The 2nd National Congress Committee of ACAD-CSIRT, represented by <strong>Mr. Solikin, Mr. Rony, Mr. Hadi, and Mr. Ahsani</strong>, conducted an official consultative audience with the <strong>National Cyber and Crypto Agency (BSSN)</strong>, warmly received by <strong>Mr. Awan Giyanto</strong> as Director of Human Development Cyber and Crypto Security.
        </p>
        
        <p style="margin-top: 15px;">
            The purpose of this audience was to strengthen institutional ties between ACAD-CSIRT and BSSN, and to coordinate official support for the <strong>2nd National Congress (MUNAS II)</strong> of ACAD-CSIRT scheduled for October 29 at Maranatha Christian University.
        </p>
    </div>
</div>
"""
    }
}

# 4. post-100
articles_bilingual['post-100'] = {
    'id': {
        'title': "MUNAS II ACAD-CSIRT 2022",
        'category': "Warta Konsorsium",
        'date': "15 Februari 2026",
        'author': "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        'excerpt': "Undangan resmi kepada seluruh Rektor, Dekan, Direktur, dan Kepala Pusat IT Perguruan Tinggi se-Indonesia untuk menghadiri Musyawarah Nasional (MUNAS) II ACAD-CSIRT di Universitas Kristen Maranatha Bandung.",
        'content': raw_stories['post-100']['content']
    },
    'en': {
        'title': "MUNAS II ACAD-CSIRT 2022 National Congress",
        'category': "Consortium News",
        'date': "February 15, 2026",
        'author': "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        'excerpt': "Official invitation to University Rectors, Deans, and IT Directors across Indonesia to attend the 2nd ACAD-CSIRT National Congress (MUNAS II) at Maranatha Christian University Bandung.",
        'content': """
<div style="max-width: 800px; margin: auto; color: #333; line-height: 1.6;">
    <div style="text-align: center; margin-bottom: 30px;">
        <img decoding="async" src="/wp-content/uploads/acadcsirt/news-munas-poster.jpg" alt="Poster MUNAS II ACAD-CSIRT" style="max-width: 100%; height: auto; border: 1px solid #ddd;">
    </div>

    <p>Dear Respected Leaders:</p>
    <ol style="margin-bottom: 20px;">
        <li><strong>University Rectors / Institute Chairpersons / Polytechnic Directors</strong></li>
        <li><strong>IT Center Directors, Division Heads, and Cybersecurity Leads across Indonesia</strong></li>
    </ol>

    <p>We cordially invite you to attend the <strong>2nd National Congress (MUNAS II) of ACAD-CSIRT</strong> convened on:</p>

    <div style="margin: 20px 0; padding-left: 20px; border-left: 3px solid #333;">
        <p style="margin: 5px 0;">📆 <strong>Saturday, October 29</strong></p>
        <p style="margin: 5px 0;">🏢 <strong>Building B, 2nd Floor, Maranatha Christian University</strong><br>
        Jl. Prof. drg. Suria Sumantri No. 65, Bandung, West Java.</p>
    </div>

    <p style="margin-top: 25px;">
        <strong>Official Registration Portal:</strong><br>
        <a href="https://ngamp.us/munasacadcsirt" target="_blank" rel="noopener" style="text-decoration: underline;">https://ngamp.us/munasacadcsirt</a>
    </p>

    <div style="margin-top: 40px;">
        <p>Warm Regards,<br>
        <strong>MUNAS II ACAD-CSIRT Organizing Committee</strong></p>
    </div>
</div>
"""
    }
}

# 5. post-93
articles_bilingual['post-93'] = {
    'id': {
        'title': "Munas II ACAD-CSIRT 2022 Universitas Kristen Maranatha",
        'category': "Warta Konsorsium",
        'date': "15 Februari 2026",
        'author': "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        'excerpt': "29 Oktober 2022 merupakan hari bersejarah bagi ACAD-CSIRT dengan terselenggaranya Munas ke-2 di UK Maranatha Bandung, dihadiri 300 delegasi dari 74 perguruan tinggi dan memilih Prof. Richardus Eko Indrajit sebagai Ketua Umum.",
        'content': raw_stories['post-93']['content']
    },
    'en': {
        'title': "Munas II ACAD-CSIRT 2022 at Maranatha Christian University",
        'category': "Consortium News",
        'date': "February 15, 2026",
        'author': "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        'excerpt': "October 29, 2022 marked a historic day as ACAD-CSIRT held its 2nd National Congress at UK Maranatha Bandung with 300 delegates from 74 universities, electing Prof. Richardus Eko Indrajit as Chairman.",
        'content': """
<div style="max-width: 850px; margin: auto; font-family: sans-serif; line-height: 1.6; color: #000; padding: 10px;">
    <div style="margin-bottom: 30px; text-align: justify;">
        <p>October 29, 2022 represented a historic milestone for ACAD-CSIRT. After 11 years, the 2nd National Congress was successfully held at Maranatha Christian University Bandung, attended by 300 delegates representing 74 universities across Indonesia under the theme <strong>"Building National Academy-CSIRT in Challenging Times"</strong>.</p>
    </div>

    <div style="margin-bottom: 30px; text-align: center;">
        <img decoding="async" src="/wp-content/uploads/acadcsirt/news-munas-maranatha.jpg" style="max-width: 100%; height: auto; border: 1px solid #ddd;">
    </div>

    <div style="margin-bottom: 30px;">
        <p>MUNAS II featured distinguished keynote speakers from national and international institutions:</p>
        <ol style="padding-left: 20px;">
            <li><strong>Mochamad Ridwan Kamil, S.T., M.U.D.</strong> (Governor of West Java) – <em>“Toward Stronger National CSIRT”</em></li>
            <li><strong>Lt. Gen. TNI (Ret.) Hinsa Siburian</strong> (Head of BSSN) – <em>“Building Academic-CSIRT: Prepare Together, Respond Stronger”</em></li>
            <li><strong>Muhamad Hasan Chabibie, S.T., M.Si.</strong> (Head of Pusdatin Kemendikbudristek) – <em>“CSIRT Good Governance in Higher Education”</em></li>
            <li><strong>Prof. Dr. Ir. Richardus Eko Indrajit</strong> (Rector of Pradita University) – <em>“National Acad-CSIRT Roadmap”</em></li>
            <li><strong>Adli Wahid, B.Comm., M.Sc. Comp</strong> (APNIC) – <em>“Building CSIRT Community in Asia Pacific”</em></li>
            <li><strong>Mr. Kamata</strong> (FS-ISAC) – <em>“CSIRT Community: Japan’s Experience”</em></li>
        </ol>
    </div>

    <div style="margin-bottom: 30px; text-align: justify;">
        <p>The core resolution of the congress was the election of the leadership board for the 2022–2026 term. Delegates unanimously elected <strong>Prof. Dr. Ir. Richardus Eko Indrajit, M.Sc., MBA., MA., M.Phil., M.Si.</strong> as General Chairman of ACAD-CSIRT.</p>
    </div>
</div>
"""
    }
}

# 6. post-85
articles_bilingual['post-85'] = {
    'id': {
        'title': "Susunan Kepengurusan ACAD-CSIRT Periode 2022-2026",
        'category': "Warta Konsorsium",
        'date': "15 Februari 2026",
        'author': "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        'excerpt': "Surat Keputusan resmi susunan Dewan Pengurus ACAD-CSIRT Indonesia periode 2022-2026 di bawah kepemimpinan Ketua Umum Prof. Dr. Ir. Richardus Eko Indrajit dan Chief of Operation Dr. Ir. Charles Lim.",
        'content': raw_stories['post-85']['content']
    },
    'en': {
        'title': "ACAD-CSIRT Board of Leadership (2022-2026 Term)",
        'category': "Consortium News",
        'date': "February 15, 2026",
        'author': "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        'excerpt': "Official organizational decree and leadership board of ACAD-CSIRT Indonesia for 2022-2026, led by Chairman Prof. Dr. Ir. Richardus Eko Indrajit and Chief of Operation Dr. Ir. Charles Lim.",
        'content': """
<div style="max-width: 800px; margin: auto; font-family: sans-serif; line-height: 1.5; color: #000;">
    <div style="margin-bottom: 20px;">
        <p><strong>Chairman:</strong><br>
        Prof. Dr. Ir. Richardus Eko Indrajit, M.Sc., MBA., MA., M.Phil., M.Si.</p>

        <p><strong>Chief of Operation:</strong><br>
        Dr. Ir. Charles Lim, BSc., MSc., CCSE, CTIA, CHFI, EDRP, ECSA, ECSP, ECIH, CEH.</p>

        <p><strong>Chief of Organisation:</strong><br>
        Solikin, S.Si., M.T.</p>
    </div>

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 30px;">
        <tbody>
            <tr>
                <td colspan="2" style="padding: 10px 0; border-bottom: 1px solid #000;"><strong>1. Deputy Chief of Organisation:</strong></td>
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
                <td colspan="2" style="padding: 20px 0 10px 0; border-bottom: 1px solid #000;"><strong>2. Deputy Chief of Operation:</strong></td>
            </tr>
            <tr>
                <td style="padding: 8px 0 8px 20px; vertical-align: top;">a) Deputy 1 (Collaboration & IR Operations)</td>
                <td style="padding: 8px 0;">: M. Izman Herdiansyah, S.T., M.M., Ph.D.</td>
            </tr>
            <tr>
                <td style="padding: 8px 0 8px 20px; vertical-align: top;">b) Deputy 2 (Competency Development)</td>
                <td style="padding: 8px 0;">: Dr. Baskoro Adi P., S.Kom., M.Kom.</td>
            </tr>
            <tr>
                <td style="padding: 8px 0 8px 20px; vertical-align: top;">c) Deputy 3 (Cooperation & Public Relations)</td>
                <td style="padding: 8px 0;">: Dr. Nina Kurnia Hikmawati, S.E., M.M.</td>
            </tr>
        </tbody>
    </table>
</div>
"""
    }
}

# 7. post-71
articles_bilingual['post-71'] = {
    'id': {
        'title': "Kampus dalam Bahaya Siber",
        'category': "Warta Konsorsium",
        'date': "14 Februari 2026",
        'author': "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        'excerpt': "Kegiatan ACAD-CSIRT pada tanggal 20 Juni 2024 bertempat di Ebenezer Building mengusung tema “Kampus dalam Bahaya Siber”. Acara ini juga menjadi momentum penting bagi pembentukan komunitas kolaboratif CSIRT Jabodetabek.",
        'content': raw_stories['post-71']['content']
    },
    'en': {
        'title': "Campuses in Cyber Danger: Threat Landscape",
        'category': "Consortium News",
        'date': "February 14, 2026",
        'author': "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        'excerpt': "ACAD-CSIRT seminar on June 20, 2024 at Ebenezer Building addressing campus cyber risks, driving collaborative CSIRT community formation among universities in Greater Jakarta.",
        'content': """
<div style="max-width: 800px; margin: auto; font-family: sans-serif; line-height: 1.6; color: #000;">
    <div style="margin-bottom: 40px; text-align: justify;">
        <p>The ACAD-CSIRT symposium convened on <strong>June 20, 2024</strong> at the <strong>Ebenezer Building</strong> addressed the critical theme <strong>"Campuses in Cyber Danger"</strong>.</p>
        <p>This event marked a vital milestone for establishing a <strong>Collaborative Computer Security Incident Response Team Community</strong> specifically tailored for universities across Greater Jakarta (Jabodetabek). This initiative strengthens collective cyber defense across Indonesian higher education.</p>
    </div>
</div>
"""
    }
}

# 8. post-12
articles_bilingual['post-12'] = {
    'id': {
        'title': "Tim Riset Raih Terobosan Kunci dalam Koreksi Kesalahan Kuantum",
        'category': "Riset & Inovasi",
        'date': "15 Desember 2025",
        'author': "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        'excerpt': "Tim riset komputasi kuantum mendemonstrasikan teknik koreksi kesalahan mutakhir yang membuka jalan bagi komputer kuantum praktis dan kriptografi pasca-kuantum.",
        'content': '<p class="lead-text">Tim riset komputasi kuantum ACAD-CSIRT dan mitra akademisi berhasil mendemonstrasikan teknik koreksi kesalahan (quantum error correction) mutakhir yang membuka jalan bagi komputer kuantum praktis dan penguatan kriptografi pasca-kuantum (PQC) nasional.</p><p>Terobosan ini menguji stabilitas qubit logis terhadap derau kuantum (quantum decoherence) pada lingkungan simulasi komputasi tinggi, memastikan data enkripsi masa depan tetap terlindungi dari ancaman dekripsi komputasi kuantum.</p>'
    },
    'en': {
        'title': "Research Team Achieves Breakthrough in Quantum Error Correction",
        'category': "Research & Innovation",
        'date': "December 15, 2025",
        'author': "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        'excerpt': "Our quantum computing team has demonstrated a novel error correction technique that could pave the way for practical quantum computers.",
        'content': '<p class="lead-text">Our quantum computing research team has demonstrated a novel quantum error correction technique that paves the way for practical quantum computers and national post-quantum cryptography (PQC) readiness.</p><p>This breakthrough tests logical qubit stability against quantum noise (decoherence) in high-performance computing environments, ensuring that academic cryptographic archives remain secure against future quantum decryption threats.</p>'
    }
}

# 9. post-13
articles_bilingual['post-13'] = {
    'id': {
        'title': "Framework AI Baru Memungkinkan Pemrosesan Real-Time pada Perangkat Edge",
        'category': "Teknologi & SOC",
        'date': "28 November 2025",
        'author': "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        'excerpt': "Peneliti mengembangkan arsitektur jaringan saraf tiruan ringan yang menghadirkan kapabilitas kecerdasan buatan adaptif pada ponsel pintar dan perangkat IoT kampus.",
        'content': '<p class="lead-text">Para peneliti di konsorsium ACAD-CSIRT mengembangkan arsitektur jaringan saraf tiruan ringan yang menghadirkan kapabilitas kecerdasan buatan pemrosesan real-time pada ponsel cerdas, sensor IoT kampus, dan perangkat edge pertahanan perimeter.</p><p>Arsitektur kompresi model deep learning ini memangkas konsumsi daya hingga 65% tanpa mengorbankan akurasi deteksi ancaman malware dan anomali jaringan lokal.</p>'
    },
    'en': {
        'title': "New AI Framework Enables Real-Time Processing on Edge Devices",
        'category': "Technology & SOC",
        'date': "November 28, 2025",
        'author': "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        'excerpt': "Researchers develop lightweight neural architectures that bring powerful AI capabilities to smartphones and IoT devices.",
        'content': '<p class="lead-text">Consortium researchers have developed lightweight neural network architectures that bring real-time artificial intelligence processing to smartphones, campus IoT sensors, and network perimeter edge defenses.</p><p>This deep learning compression framework reduces power consumption by 65% while maintaining exceptional detection accuracy for local malware and network anomalies.</p>'
    }
}

# 10. post-14
articles_bilingual['post-14'] = {
    'id': {
        'title': "Laporan Keamanan IPv6 Diterbitkan Melalui Kolaborasi Bersama APJII",
        'category': "Publikasi Ilmiah",
        'date': "15 Oktober 2024",
        'author': "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        'excerpt': "Analisis komprehensif mengenai keamanan jaringan IPv6 pada ISP dan infrastruktur akademik Indonesia menyajikan wawasan serta rekomendasi mitigasi krusial.",
        'content': '<p class="lead-text">Laporan komprehensif keamanan jaringan IPv6 resmi diterbitkan melalui kolaborasi strategis antara ACAD-CSIRT dan Asosiasi Penyelenggara Jasa Internet Indonesia (APJII).</p><p>Laporan ini mengungkap profil adopsi dual-stack di lingkungan universitas dan penyedia jasa internet, menyoroti tantangan konfigurasi firewall IPv6, kebocoran rute BGP, dan rekomendasi standardisasi mitigasi ancaman generasi baru.</p>'
    },
    'en': {
        'title': "IPv6 Security Report Published in Collaboration with APJII",
        'category': "Publication",
        'date': "October 15, 2024",
        'author': "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        'excerpt': "Comprehensive analysis of IPv6 network security across Indonesian ISPs reveals key insights and recommendations.",
        'content': '<p class="lead-text">A comprehensive IPv6 network security report has been published through a strategic collaboration between ACAD-CSIRT and the Association of Indonesian Internet Service Providers (APJII).</p><p>The publication examines dual-stack adoption across university campuses and ISPs, analyzing IPv6 firewall configuration challenges, BGP route leaks, and providing actionable defense recommendations.</p>'
    }
}

# 11. post-15
articles_bilingual['post-15'] = {
    'id': {
        'title': "ACAD-CSIRT Paparkan Riset Sensor pada Konferensi Honeypot Internasional",
        'category': "Event & Konferensi",
        'date': "20 September 2024",
        'author': "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        'excerpt': "Tim peneliti memaparkan temuan terbaru mengenai penyebaran sensor honeypot canggih pada Konferensi Riset Honeypot Internasional tahunan.",
        'content': '<p class="lead-text">Delegasi peneliti ACAD-CSIRT memaparkan temuan empiris terbaru mengenai penyebaran sensor honeypot interaksi tinggi pada Konferensi Riset Honeypot Internasional tahunan.</p><p>Riset ini memaparkan analisis telemetri dari 120 sensor deception yang terpasang di subnet akademik perguruan tinggi se-Indonesia, memetakan taktik pemindaian otomatis botnet global dan serangan eksfiltrasi data jurnal.</p>'
    },
    'en': {
        'title': "ACADCSIRT Presents at International Honeypot Conference",
        'category': "Events & Conference",
        'date': "September 20, 2024",
        'author': "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        'excerpt': "Our team shared latest findings on advanced honeypot techniques at the annual International Honeypot Research Conference.",
        'content': '<p class="lead-text">ACAD-CSIRT research delegates presented latest empirical findings on high-interaction honeypot sensor deployment at the annual International Honeypot Research Conference.</p><p>The study shares telemetry gathered from over 120 deception sensors across Indonesian university subnets, mapping automated botnet scanning campaigns and scholarly journal exfiltration attempts.</p>'
    }
}

# 12. post-16
articles_bilingual['post-16'] = {
    'id': {
        'title': "Kemitraan Strategis Baru dengan BSSN Perkuat Keamanan Siber Nasional",
        'category': "Kemitraan & BSSN",
        'date': "10 Agustus 2024",
        'author': "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        'excerpt': "Kolaborasi strategis dengan Badan Siber dan Sandi Negara (BSSN) dalam memperkuat infrastruktur dan registrasi TTIS perguruan tinggi se-Indonesia.",
        'content': '<p class="lead-text">ACAD-CSIRT menandatangani perjanjian kemitraan strategis baru bersama Badan Siber dan Sandi Negara (BSSN) guna mengakselerasi pembentukan dan pembinaan teknis Tim Tanggap Insiden Siber (TTIS/CSIRT) di sektor pendidikan tinggi Indonesia.</p><p>Melalui kerja sama ini, BSSN memberikan pendampingan sertifikasi Surat Tanda Registrasi (STR) resmi serta integrasi notifikasi peringatan dini ancaman nasional langsung ke seluruh kampus anggota konsorsium.</p>'
    },
    'en': {
        'title': "New Partnership with BSSN Strengthens National Cybersecurity",
        'category': "Partnership & BSSN",
        'date': "August 10, 2024",
        'author': "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        'excerpt': "Strategic collaboration with the National Cyber and Crypto Agency to enhance Indonesia’s cybersecurity infrastructure.",
        'content': '<p class="lead-text">ACAD-CSIRT has signed a strategic partnership agreement with the National Cyber and Crypto Agency (BSSN) to accelerate the formation and technical training of Computer Security Incident Response Teams across Indonesian higher education.</p><p>Under this partnership, BSSN provides guidance for official CSIRT registration certification (STR) and connects universities directly to national early warning cyber threat feeds.</p>'
    }
}

# 13. post-17
articles_bilingual['post-17'] = {
    'id': {
        'title': "Workshop Praktik Terbaik SOC Tarik Minat Para Pakar & Pimpinan Industri",
        'category': "Event & Konferensi",
        'date': "5 Juli 2024",
        'author': "ACAD-CSIRT Indonesia (Portal Resmi: acad-csirt.org)",
        'excerpt': "Lebih dari 100 profesional keamanan siber menghadiri workshop komprehensif kami mengenai metodologi modern Security Operations Center (SOC) bagi perguruan tinggi.",
        'content': '<p class="lead-text">Workshop pembinaan kapabilitas Security Operations Center (SOC) kampus yang diselenggarakan oleh ACAD-CSIRT berhasil menarik partisipasi lebih dari 100 pakar, dosen keamanan siber, dan kepala biro TI perguruan tinggi se-Indonesia.</p><p>Sesi lokakarya ini mencakup praktik langsung integrasi SIEM berbasis open-source, playbook respon otomatis terhadap ransomware, serta tata kelola pemenuhan kepatuhan UU Pelindungan Data Pribadi (PDP).</p>'
    },
    'en': {
        'title': "SOC Best Practices Workshop Attracts Industry Leaders",
        'category': "Events & Conference",
        'date': "July 5, 2024",
        'author': "ACAD-CSIRT Indonesia (Official Portal: acad-csirt.org)",
        'excerpt': "Over 100 security professionals attended our workshop on modern Security Operations Center methodologies.",
        'content': '<p class="lead-text">A hands-on Security Operations Center (SOC) best practices workshop convened by ACAD-CSIRT attracted over 100 security professionals, academic lecturers, and university IT directors from across Indonesia.</p><p>The workshop featured live-fire labs in open-source SIEM engineering, automated ransomware response playbooks, and regulatory compliance under Indonesia\'s Personal Data Protection Act.</p>'
    }
}

# 14. act-1 to act-4
articles_bilingual['act-1'] = {
    'id': {
        'title': "Simulasi & Operasionalisasi SOC Kampus",
        'category': "Triage & Monitoring",
        'date': "15 September 2026",
        'author': "Divisi Operasional SOC & Lab Keamanan Siber ACAD-CSIRT",
        'excerpt': "Pelatihan teknis analisis lalu lintas anomali, isolasi server terinfeksi, dan pelaporan ancaman berstandar BSSN bersama para engineer dan mahasiswa perwakilan kampus.",
        'content': raw_stories['act-1']['content']
    },
    'en': {
        'title': "Campus SOC Operations & Incident Simulation",
        'category': "Triage & Monitoring",
        'date': "September 15, 2026",
        'author': "ACAD-CSIRT SOC Operations & Cyber Lab Division",
        'excerpt': "Technical training on anomaly traffic analysis, infected server isolation, and BSSN-standardized threat escalation with university engineers and student analysts.",
        'content': """
<p class="lead-text">Campus Security Operation Center (SOC) technical training and live simulations are intensive ACAD-CSIRT coaching programs designed to prepare higher education cybersecurity personnel for real-world cyber incidents.</p>
<h3>Training Focus & Triage Methodology:</h3>
<ul>
    <li><strong>Telemetry & Cyber Log Analysis:</strong> Correlating SIEM log feeds from student portal servers, campus firewalls, and scientific repository systems.</li>
    <li><strong>Rapid Isolation & Segmentation:</strong> Emergency containment procedures for ransomware-infected hosts to prevent lateral traversal.</li>
    <li><strong>Standardized Incident Escalation:</strong> Crafting standardized incident tickets integrated with BSSN national alerts.</li>
    <li><strong>Student Talent Engagement:</strong> Mentoring senior Computer Science students as Tier-1 SOC analysts in live operational environments.</li>
</ul>
<p>Through this campus SOC operational framework, consortium member institutions maintain 24/7 monitoring capabilities without prohibitive commercial costs.</p>
"""
    }
}

articles_bilingual['act-2'] = {
    'id': {
        'title': "Pertemuan Pimpinan CSIRT & Forum Rektorat",
        'category': "Forum Nasional",
        'date': "Musyawarah Kerja Nasional",
        'author': "Sekretariat Konsorsium & Presidium Rektorat",
        'excerpt': "Musyawarah kerja pimpinan universitas dalam menyatukan protokol pertahanan siber dan kepatuhan UU No. 27/2022 tentang Pelindungan Data Pribadi.",
        'content': raw_stories['act-2']['content']
    },
    'en': {
        'title': "CSIRT Leadership Summit & Rectorate Forum",
        'category': "National Forum",
        'date': "National Working Conference",
        'author': "Consortium Secretariat & Rectorate Presidium",
        'excerpt': "University leadership conference harmonizing cyber defense protocols and compliance with Law No. 27/2022 on Personal Data Protection.",
        'content': """
<p class="lead-text">The CSIRT Leadership Summit and National Rectorate Forum serve as a strategic cornerstone aligning academic executive leadership with inter-campus cyber defense protocols.</p>
<h3>Key Outcomes & Main Agendas:</h3>
<ul>
    <li><strong>PDP Law Regulatory Harmonization:</strong> Implementing student and faculty personal data governance in accordance with Law No. 27/2022.</li>
    <li><strong>Inter-Campus Cyber Solidarity Pact:</strong> Mutual aid agreements where mature institutions assist developing universities in launching institutional CSIRTs.</li>
    <li><strong>IT Resilience Budget Allocation:</strong> Recommending university leadership allocate at least 8-10% of IT budgets to data protection and cyber resilience.</li>
</ul>
<p>The summit was presided over by ACAD-CSIRT Chairman <strong>Prof. Richardus Eko Indrajit</strong> and attended by executive leaders from 74 public and private universities.</p>
"""
    }
}

articles_bilingual['act-3'] = {
    'id': {
        'title': "Perumusan Standarisasi Lab Forensik Siber",
        'category': "Riset & Forensik",
        'date': "Program Riset Forensik Akademik",
        'author': "Tim Forensik Digital & Lab Siber Bersama",
        'excerpt': "Penyusunan kerangka kerja laboratorium siber bersama akademisi untuk mitigasi zero-day attack dan pelindungan repositori riset perguruan tinggi.",
        'content': raw_stories['act-3']['content']
    },
    'en': {
        'title': "Formulation of Academic Cyber Forensics Lab Standards",
        'category': "Research & Forensics",
        'date': "Academic Forensic Research Program",
        'author': "Digital Forensics & Joint Cyber Lab Team",
        'excerpt': "Developing collaborative cyber forensics frameworks for zero-day attack mitigation and safeguarding academic research repositories.",
        'content': """
<p class="lead-text">The Academic Digital Forensics Laboratory provides a vital line of defense to uncover data exfiltration traces, analyze malware payloads, and preserve digital evidence validity under legal standards.</p>
<h3>Laboratory Standardization Components:</h3>
<ul>
    <li><strong>ISO/IEC 27037 Chain of Custody:</strong> Electronic evidence handling ensuring admissibility during legal law enforcement escalation.</li>
    <li><strong>Campus Malware Reverse Engineering:</strong> Deep binary inspection of ransomware, trojans, and credential phishing scripts targeting university portals.</li>
    <li><strong>IP & Research Repository Protection:</strong> Fortifying university research server perimeters against international cyber espionage.</li>
</ul>
<p>The lab operates with shared infrastructure and international cooperation alongside Asia-Pacific regional CERTs.</p>
"""
    }
}

articles_bilingual['act-4'] = {
    'id': {
        'title': "Konsolidasi Kesiapsiagaan Siber Pendidikan Tinggi",
        'category': "Pembinaan BSSN",
        'date': "Koordinasi Badan Siber dan Sandi Negara",
        'author': "Direktorat Keamanan Siber Pembangunan Manusia BSSN",
        'excerpt': "Sosialisasi Peraturan BSSN No. 10/2020 serta pembinaan sertifikasi Surat Tanda Registrasi (STR) bagi tim CSIRT perguruan tinggi negeri dan swasta.",
        'content': raw_stories['act-4']['content']
    },
    'en': {
        'title': "Higher Education Cyber Readiness Consolidation",
        'category': "BSSN Mentorship",
        'date': "National Cyber and Crypto Agency Coordination",
        'author': "Human Development Cyber Security Directorate, BSSN",
        'excerpt': "Socialization of BSSN Regulation No. 10/2020 and Registration Certificate (STR) certification for public and private university CSIRTs.",
        'content': """
<p class="lead-text">Integrated national consolidation alongside the National Cyber and Crypto Agency (BSSN) to accelerate formal CSIRT registration across Indonesian higher education.</p>
<h3>Key Coaching Focus Areas:</h3>
<ul>
    <li><strong>BSSN Regulation No. 10/2020:</strong> Technical guidance on formal legal procedures for establishing institutional CSIRTs.</li>
    <li><strong>RFC 2350 Profile Documentation:</strong> Technical mentoring to define team mandates, constituency scopes, operational schedules, incident policies, and official PGP keys.</li>
    <li><strong>Registration Certificate (STR) Conformance:</strong> Direct audits of technical readiness for member universities receiving official STR credentials.</li>
</ul>
<p>Full support from BSSN leadership ensures ACAD-CSIRT's official standing as the national coordinator for the higher-ed cyber ecosystem.</p>
"""
    }
}

print(f"Generated bilingual data for {len(articles_bilingual)} stories.")

with open('bilingual_articles.json', 'w', encoding='utf-8') as out:
    json.dump(articles_bilingual, out, ensure_ascii=False, indent=2)
print("Saved to bilingual_articles.json")
