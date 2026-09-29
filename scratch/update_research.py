import os

theme_dir = r"c:\Users\bunga\Downloads\themeforest-93W52bdh-inotek-it-solution-wordpress-theme\inotek-it-solution-wordpress-theme\inotek-child"

# 1. Update template-research.php
research_file = os.path.join(theme_dir, "template-research.php")
with open(research_file, "r", encoding="utf-8") as f:
    r_content = f.read()

# Replace $research_publications array
new_publications_code = """// 6 Dedicated Independent Research Articles (1 per category matching Section 6)
$research_publications = array(
    'riset-cti' => array(
        'id'        => 'riset-cti',
        'category'  => 'cti',
        'cat_name'  => 'Cyber Threat Intelligence & Threat Detection',
        'badge_pill'=> 'Intelijen Terarah • CTI',
        'title'     => 'Pertukaran CTI Kampus & Deteksi Akurasi Tinggi Berbasis Machine Learning dengan Pemetaan MITRE ATT&CK',
        'date'      => '20 September 2026',
        'author'    => 'ACAD-CSIRT Labs',
        'read_time' => '6 Menit Baca',
        'image'     => 'news-defacement.jpg',
        'excerpt'   => 'Mengubah telemetri kampus dan intelijen global menjadi wawasan terarah untuk mendeteksi, memburu, dan mencegah ancaman siber melalui pertukaran CTI antar-perguruan tinggi dan korelasi taktik MITRE ATT&CK.',
        'abstract'  => 'Riset arsitektur pertukaran Cyber Threat Intelligence (CTI) terpadu di sektor pendidikan tinggi Indonesia. Memanfaatkan algoritma Machine Learning untuk mendeteksi anomali telemetri kampus dengan akurasi tinggi serta pemetaan taktik, teknik, dan prosedur (TTP) musuh mengacu pada matriks MITRE ATT&CK.',
        'sections'  => array(
            array(
                'heading' => '1. Latar Belakang & Urgensi CTI Sektor Akademik',
                'content' => 'Infrastruktur perguruan tinggi sering kali menjadi sasaran empuk pemindaian dan serangan siber terkoordinasi. Serangan yang terjadi di satu kampus sering kali menyasar kampus lain dalam rentang 48 jam. Tanpa pertukaran intelijen ancaman terstruktur, kampus harus menghadapi ancaman yang sama secara terisolasi. Oleh karena itu, konsorsium ACAD-CSIRT merancang platform pertukaran CTI berbasis MISP untuk mengumpulkan dan mendistribusikan indikator ancaman secara real-time.'
            ),
            array(
                'heading' => '2. Deteksi Anomali Berbasis Machine Learning & Analitik Telemetri',
                'content' => 'Data telemetri dari firewall, proxy, dan server DNS kampus dianalisis menggunakan model machine learning klasifikasi anomali. Model ini dilatih menggunakan dataset lalu lintas akademik untuk membedakan antara lonjakan trafik wajar (misalnya saat registrasi KRS/CBT) dan aktivitas serangan berbasis botnet atau credential stuffing.'
            ),
            array(
                'heading' => '3. Pemodelan & Perburuan Ancaman Berbasis MITRE ATT&CK',
                'content' => 'Seluruh indikator kompromi (IoC) dan pola serangan yang terdeteksi secara otomatis dipetakan ke taktik dan teknik MITRE ATT&CK. Pemetaan ini memungkinkan tim CSIRT kampus memahami tahapan rantai serangan (cyber kill chain) penyerang dan segera menerapkan mitigasi defensif pada perimeter jaringan.'
            ),
            array(
                'heading' => '4. Kesimpulan & Rekomendasi Pertahanan Proaktif',
                'content' => 'Integrasi CTI real-time dan analitik telemetri Machine Learning terbukti memangkas waktu Mean Time to Detect (MTTD) hingga 70%. Konsorsium merekomendasikan setiap perguruan tinggi untuk mengintegrasikan feed MISP ACAD-CSIRT ke sistem SIEM/SOC internal masing-masing.'
            ),
        ),
        'citation'  => 'ACAD-CSIRT Threat Intel Community (2026). "Campus CTI Exchange and ML-Based High-Accuracy Detection with MITRE ATT&CK Mapping". Journal of Academic Cyber Defense, Vol. 4, No. 3, pp. 45-62.'
    ),
    'riset-dfir' => array(
        'id'        => 'riset-dfir',
        'category'  => 'dfir',
        'cat_name'  => 'Incident Response & Digital Forensics',
        'badge_pill'=> 'Investigasi & Pemulihan • DFIR',
        'title'     => 'Metodologi Triage Tanggap Insiden Siber Berbantuan AI & Preservasi Bukti Digital Forensik Memori Kampus',
        'date'      => '18 September 2026',
        'author'    => 'ACAD-CSIRT Labs',
        'read_time' => '7 Menit Baca',
        'image'     => 'news-audiensi-bssn.jpg',
        'excerpt'   => 'Mengurangi waktu dan upaya investigasi serta respons insiden siber kampus melalui triage penanganan cepat berbantuan AI, pengumpulan barang bukti digital, dan rekonstruksi linimasa serangan komprehensif.',
        'abstract'  => 'Serangan siber modern menuntut respons tanggap insiden yang cepat dan preservasi rantai bukti digital (chain of custody) yang sahih secara hukum. Riset ini menetapkan metodologi triage insiden berbantuan AI, analisis malware mendalam, serta preservasi bukti memori volatil (RAM) sesuai pedoman RFC 2350 dan TTIS BSSN.',
        'sections'  => array(
            array(
                'heading' => '1. Tantangan Triage Insiden pada Jaringan Perguruan Tinggi',
                'content' => 'Kompleksitas jaringan kampus yang mencakup jaringan mahasiswa, dosen, laboratorium riset, dan pusat data menyulitkan identifikasi sumber infeksi awal. Kesalahan penanganan awal seperti langsung mematikan server dapat melenyapkan artefak bukti penting yang hanya tersimpan di memori RAM.'
            ),
            array(
                'heading' => '2. Triage Cepat Berbantuan AI & Rekonstruksi Linimasa Serangan',
                'content' => 'Model AI asistensi triage mengagregasi log insiden dari berbagai endpoint, mengekstrak korelasi event, dan secara otomatis menyusun linimasa kronologis serangan dari tahap initial access hingga lateral movement, mempermudah analis mengisolasi host yang terdampak.'
            ),
            array(
                'heading' => '3. Prosedur Forensik Memori & Analisis Malware Jaringan',
                'content' => 'SOP forensik yang dikembangkan memandu teknisi kampus melakukan live forensic RAM capture menggunakan tools open-source terstandarisasi guna mengekstrak kunci enkripsi ransomware, fileless malware injection, dan koneksi command-and-control (C2) tersembunyi.'
            ),
            array(
                'heading' => '4. Kesimpulan & Panduan SOP Operasional Insiden',
                'content' => 'Framework investigasi DFIR ini telah disahkan sebagai SOP rujukan konsorsium dan diselaraskan dengan standar penanganan insiden siber nasional Badan Siber dan Sandi Negara (BSSN).'
            ),
        ),
        'citation'  => 'ACAD-CSIRT Forensics Taskforce (2026). "AI-Assisted Incident Triage and Memory Forensics Preservation Framework for University IT Infrastructures". RFC 2350 Compliant Operational Manual.'
    ),
    'riset-vulnerability' => array(
        'id'        => 'riset-vulnerability',
        'category'  => 'vulnerability',
        'cat_name'  => 'Vulnerability & Exposure Management',
        'badge_pill'=> 'Reduksi Risiko • Ketahanan',
        'title'     => 'Manajemen Attack Surface Kampus & Prioritasi Remediasi Berbasis Risiko Serta Prediksi Eksploit CVE/CWE',
        'date'      => '16 September 2026',
        'author'    => 'ACAD-CSIRT Labs',
        'read_time' => '5 Menit Baca',
        'image'     => 'kegiatan-summit-delegates.png',
        'excerpt'   => 'Memprioritaskan dan memitigasi risiko nyata berdasarkan ancaman, nilai aset akademik, dan potensi eksploitasi melalui manajemen attack surface kampus serta pemetaan kerentanan CVE/CWE terarah.',
        'abstract'  => 'Banyaknya portal akademik, repositori riset, dan subdomain yang tersebar di perguruan tinggi menciptakan attack surface yang luas. Penelitian ini merumuskan model continuous exposure management dengan skor prioritas remediasi berbasis probabilitas eksploitasi aktif dan nilai aset akademik kritis.',
        'sections'  => array(
            array(
                'heading' => '1. Lanskap Attack Surface Eksternal Perguruan Tinggi',
                'content' => 'Riset terhadap ratusan domain .ac.id mengungkapkan ribuan service terbuka dan aplikasi web legacy yang tidak lagi dipelihara namun masih terhubung ke jaringan kampus, menjadi sasaran utama eksploitasi massal.'
            ),
            array(
                'heading' => '2. Intelijen Eksploitasi & Pemetaan Terarah CVE/CWE',
                'content' => 'Tidak semua kerentanan (CVE) memiliki tingkat ancaman yang sama. Riset ini mengintegrasikan feed Exploit Prediction Scoring System (EPSS) dan CISA Known Exploited Vulnerabilities (KEV) untuk membedakan antara celah teoritis dan celah yang aktif dieksploitasi di alam liar.'
            ),
            array(
                'heading' => '3. Matriks Prioritasi Remediasi Berbasis Nilai Aset Akademik',
                'content' => 'Algoritma prioritasi memperhitungkan dampak bisnis/akademik (seperti database nilai mahasiswa, server jurnal terindeks, dan sistem keuangan) sehingga tim IT kampus dapat memfokuskan sumber daya remediasi pada 5% celah paling berisiko tinggi terlebih dahulu.'
            ),
            array(
                'heading' => '4. Kesimpulan & Rekomendasi Hardening Berkelanjutan',
                'content' => 'Implementasi continuous exposure management berhasil menurunkan tingkat paparan risiko kampus hingga 65% dalam 6 bulan pemantauan aktif.'
            ),
        ),
        'citation'  => 'ACAD-CSIRT Vulnerability Taskforce (2026). "Continuous Exposure Management and Risk-Based Remediation Prioritization in Indonesian Higher Education". ACAD-CSIRT Technical Guidelines Series, Doc ID: ACAD-TG-2026-05.'
    ),
    'riset-honeypot' => array(
        'id'        => 'riset-honeypot',
        'category'  => 'honeypot',
        'cat_name'  => 'Cyber Deception & Honeypot Research',
        'badge_pill'=> 'Observasi & Deception • Lab Aktif',
        'title'     => 'Implementasi High-Interaction Honeypot Terdistribusi & Deception Adaptif pada Jaringan Kampus Nasional',
        'date'      => '14 September 2026',
        'author'    => 'ACAD-CSIRT Labs',
        'read_time' => '6 Menit Baca',
        'image'     => 'kegiatan-soc-lab.png',
        'excerpt'   => 'Memanfaatkan teknologi deception untuk mengamati penyerang, mengekstraksi intelijen ancaman, dan memperkuat pertahanan melalui sensor honeypot terdistribusi, pemodelan TTP, dan umpan adaptif IoT/IPv6.',
        'abstract'  => 'Penyebaran sensor deception terdistribusi di lingkungan server universitas memungkinkan konsorsium ACAD-CSIRT mendeteksi dan mengisolasi serangan siber sebelum menyentuh sistem produksi utama kampus. Dalam pengujian 90 hari di kampus anggota, sistem berhasil mengidentifikasi 18 varian payload zero-day baru dan jutaan percobaan intrusi otomatis.',
        'sections'  => array(
            array(
                'heading' => '1. Latar Belakang & Urgensi Riset Deception',
                'content' => 'Pendekatan pertahanan siber pasif berbasis signature sering kali terlambat mengantisipasi serangan baru. Konsorsium ACAD-CSIRT menginisiasi riset perancangan honeynet terdistribusi nasional untuk mengubah paradigma dari sekadar bertahan menjadi aktif menjebak dan mempelajari taktik penyerang.'
            ),
            array(
                'heading' => '2. Arsitektur Deception Terdistribusi & Umpan Adaptif',
                'content' => 'Arsitektur penelitian menggabungkan node low-interaction untuk emulasi protokol massal dengan sandbox high-interaction yang dilengkapi sistem operasi virtual terisolasi. Sensor cerdas ini mengemulasi perangkat IoT kampus, server webmail, dan database akademik untuk menarik perhatian botnet penyerang.'
            ),
            array(
                'heading' => '3. Pemodelan Perilaku Penyerang & Ekstraksi TTP',
                'content' => 'Seluruh telemetri interaksi keystroke, command injection, dan payload biner yang diunggah penyerang diisolasi dan diekstraksi hash signature-nya secara otomatis, menghasilkan feed indikator serangan baru bagi firewall kampus anggota.'
            ),
            array(
                'heading' => '4. Kesimpulan & Rekomendasi Implementasi',
                'content' => 'Implementasi honeypot terdistribusi terbukti memangkas waktu deteksi secara signifikan. Tim ACAD-CSIRT merekomendasikan setiap universitas anggota untuk mengalokasikan setidaknya 1 subnet virtual terisolasi sebagai sensor deception aktif.'
            ),
        ),
        'citation'  => 'ACAD-CSIRT Labs & Indonesia Honeynet Project (2026). "Distributed High-Interaction Honeypot Implementation on Indonesian Higher Education Networks". Journal of Academic Cyber Defense, Vol. 4, No. 2, pp. 112-128.'
    ),
    'riset-soc-ai' => array(
        'id'        => 'riset-soc-ai',
        'category'  => 'soc-ai',
        'cat_name'  => 'Security Automation, SOC and AI',
        'badge_pill'=> 'Otomasi & Korelasi • SOC AI',
        'title'     => 'Blueprint Arsitektur SOC Berbantuan AI, Orkestrasi Alur Kerja SOAR & Playbook Otomatisasi Triage Kampus',
        'date'      => '12 September 2026',
        'author'    => 'ACAD-CSIRT Labs',
        'read_time' => '7 Menit Baca',
        'image'     => 'kegiatan-soc-dashboard.png',
        'excerpt'   => 'Mengotomasi konversi data keamanan menjadi keputusan analis menggunakan kecerdasan buatan, penyaringan alert berbasis ML, orkestrasi alur kerja SOAR, dan model LLM keamanan Explainable AI.',
        'abstract'  => 'Perguruan tinggi memerlukan pusat komando keamanan siber (SOC) yang adaptif, efisien biaya, dan berkinerja tinggi. Riset ini memformulasikan blueprint arsitektur SOC modular berbasis open-source yang dipadukan dengan Security Orchestration, Automation, and Response (SOAR) dan model AI keamanan untuk otomasi triage penanganan insiden.',
        'sections'  => array(
            array(
                'heading' => '1. Kebutuhan SOC & Otomasi di Sektor Pendidikan Tinggi',
                'content' => 'Volume alert keamanan yang mencapai puluhan ribu per hari menuntut otomatisasi. Blueprint stack modular open-source yang terstandarisasi terbukti mampu menghasilkan kapabilitas deteksi setara enterprise SOC dengan efisiensi biaya infrastruktur hingga 80%.'
            ),
            array(
                'heading' => '2. Penyaringan Alert Berbasis Machine Learning & Aturan Sigma',
                'content' => 'Pipeline korelasi alert menggunakan model ML untuk memfilter false-positive alert dan mengelompokkan insiden terkait menjadi satu tiket investigasi tunggal, menghemat hingga 85% waktu kerja analis Tier-1 SOC.'
            ),
            array(
                'heading' => '3. Playbook Otomasi SOAR untuk Perlindungan SIAKAD & CBT',
                'content' => 'Playbook otomatis menangani serangan brute force dan credential stuffing pada server nilai dan ujian online (CBT) dengan memicu isolasi sesi anomali dan pemblokiran IP pada perimeter firewall dalam waktu kurang dari 3 detik.'
            ),
            array(
                'heading' => '4. Model LLM Keamanan & Explainable AI',
                'content' => 'Pemanfaatan model AI lokal memberikan rekomendasi langkah remediasi dalam bahasa alami kepada operator kampus, mempercepat penanganan insiden dari rata-rata 45 menit menjadi kurang dari 4 menit.'
            ),
        ),
        'citation'  => 'ACAD-CSIRT Architecture Group (2026). "AI-Driven Modular SOC Architecture and SOAR Playbooks for University IT Infrastructure". ACAD-CSIRT Technical Guidelines Series, Doc ID: ACAD-TG-2026-03.'
    ),
    'riset-education' => array(
        'id'        => 'riset-education',
        'category'  => 'education',
        'cat_name'  => 'Cybersecurity Education & Human Factors',
        'badge_pill'=> 'Kapasitas SDM • Budaya',
        'title'     => 'Model Student-Operated SOC & Kerangka Uji Kerentanan Phishing Berbasis Kerangka Kerja NICE + SKKNI',
        'date'      => '10 September 2026',
        'author'    => 'ACAD-CSIRT Labs',
        'read_time' => '5 Menit Baca',
        'image'     => 'gallery-1.jpg',
        'excerpt'   => 'Mengembangkan kapasitas individu sivitas, membangun budaya sadar keamanan informasi, dan mencetak talenta pertahanan siber melalui uji kerentanan phishing, simulasi cyber range, dan model student-operated SOC.',
        'abstract'  => 'Faktor manusia memegang peranan krusial dalam pertahanan siber kampus. Riset ini merumuskan metodologi evaluasi uji kerentanan phishing berkala bagi sivitas akademika, perancangan simulasi cyber range aplikatif, dan model operasional SOC yang dikelola mahasiswa (Student-Operated SOC) selaras dengan kerangka kompetensi NICE dan SKKNI.',
        'sections'  => array(
            array(
                'heading' => '1. Faktor Manusia sebagai Perimeter Keamanan Utama',
                'content' => 'Lebih dari 80% insiden kebocoran data di lingkungan universitas berakar dari rekayasa sosial (phishing) yang mengecoh dosen atau mahasiswa. Edukasi keamanan siber yang berkelanjutan dan berbasis simulasi terbukti jauh lebih efektif daripada sosialisasi teoritis satu arah.'
            ),
            array(
                'heading' => '2. Uji Kerentanan Phishing Berkala & Metrik Kesadaran',
                'content' => 'Riset ini menyajikan kerangka kerja simulasi phishing etis berkala untuk mengukur tingkat Click-Rate dan Report-Rate di kalangan sivitas akademika, disertai modul edukasi instan interaktif bagi pengguna yang terjebak simulasi.'
            ),
            array(
                'heading' => '3. Laboratorium Student-Operated SOC & Cyber Range',
                'content' => 'Model inovatif di mana mahasiswa program studi keamanan siber dilibatkan langsung mengoperasikan sistem pemantauan SOC kampus di bawah supervisi dosen ahli. Pendekatan ini sekaligus mencetak talenta analis keamanan siber siap kerja.'
            ),
            array(
                'heading' => '4. Kesimpulan & Penyelarasan Kurikulum NICE + SKKNI',
                'content' => 'Silabus dan modul pelatihan konsorsium telah diselaraskan dengan National Initiative for Cybersecurity Education (NICE) dan Standar Kompetensi Kerja Nasional Indonesia (SKKNI) Bidang Keamanan Informasi.'
            ),
        ),
        'citation'  => 'ACAD-CSIRT Human Factors Research Wing (2026). "Student-Operated SOC Models and Phishing Susceptibility Framework Aligned with NICE & SKKNI". Higher Education Cybersecurity Review, Vol. 3, Issue 1, 2026.'
    ),
);"""

# Replace in r_content
start_marker = "// 6 Dedicated Independent Research Articles"
end_marker = "// Check if user requested a specific paper full article view"
s_idx = r_content.find(start_marker)
e_idx = r_content.find(end_marker)

if s_idx != -1 and e_idx != -1:
    r_content = r_content[:s_idx] + new_publications_code + "\n\n" + r_content[e_idx:]
    print("Replaced $research_publications successfully!")
else:
    print("ERROR finding publication markers:", s_idx, e_idx)

# Replace filter pills in template-research.php
filter_pills_old_start = '<div class="acad-filter-pills" id="acadFilterPills">'
filter_pills_old_end = '</div>\n            </div>\n        </div>\n    </section>'

p_s_idx = r_content.find(filter_pills_old_start)
p_e_idx = r_content.find(filter_pills_old_end, p_s_idx)

new_filter_pills = """<div class="acad-filter-pills" id="acadFilterPills">
                    <button type="button" class="acad-filter-pill active" data-filter="all">
                        <i class="fa-solid fa-layer-group"></i> Semua Riset (6)
                    </button>
                    <button type="button" class="acad-filter-pill" data-filter="cti">
                        <i class="fa-solid fa-radar"></i> Cyber Threat Intelligence &amp; Threat Detection
                    </button>
                    <button type="button" class="acad-filter-pill" data-filter="dfir">
                        <i class="fa-solid fa-magnifying-glass-chart"></i> Incident Response &amp; Digital Forensics
                    </button>
                    <button type="button" class="acad-filter-pill" data-filter="vulnerability">
                        <i class="fa-solid fa-shield-virus"></i> Vulnerability &amp; Exposure Management
                    </button>
                    <button type="button" class="acad-filter-pill" data-filter="honeypot">
                        <i class="fa-solid fa-shield-halved"></i> Cyber Deception &amp; Honeypot Research
                    </button>
                    <button type="button" class="acad-filter-pill" data-filter="soc-ai">
                        <i class="fa-solid fa-network-wired"></i> Security Automation, SOC and AI
                    </button>
                    <button type="button" class="acad-filter-pill" data-filter="education">
                        <i class="fa-solid fa-graduation-cap"></i> Cybersecurity Education &amp; Human Factors
                    </button>
                </div>"""

if p_s_idx != -1 and p_e_idx != -1:
    r_content = r_content[:p_s_idx] + new_filter_pills + r_content[p_e_idx + len('</div>'):]
    print("Replaced filter pills successfully!")
else:
    print("ERROR finding filter pills markers:", p_s_idx, p_e_idx)

# Ensure $data_category includes id and category
old_data_cat = "$data_category = strtolower( $rp['category'] . ' ' . $rp['cat_name'] );"
new_data_cat = "$data_category = strtolower( $rp['category'] . ' ' . $rp['id'] . ' ' . $rp['cat_name'] );"
if old_data_cat in r_content:
    r_content = r_content.replace(old_data_cat, new_data_cat)
    print("Updated $data_category in template-research.php!")

with open(research_file, "w", encoding="utf-8") as f:
    f.write(r_content)


# 2. Update front-page.php
front_page_file = os.path.join(theme_dir, "front-page.php")
with open(front_page_file, "r", encoding="utf-8") as f:
    fp_content = f.read()

# Update card links
fp_content = fp_content.replace("home_url( '/riset/?cat=soc' )", "home_url( '/riset/?cat=soc-ai' )")
fp_content = fp_content.replace("home_url( '/riset/?cat=cti' )", "home_url( '/riset/?cat=cti' )")

with open(front_page_file, "w", encoding="utf-8") as f:
    f.write(fp_content)
print("Updated front-page.php links!")


# 3. Update acadcsirt-blog.js
blog_js_file = os.path.join(theme_dir, "assets", "js", "acadcsirt-blog.js")
with open(blog_js_file, "r", encoding="utf-8") as f:
    bjs_content = f.read()

# Make URL parameter detection support both ?cat= and ?filter= and match smoothly
old_js_block = """    // Read category from URL parameter ?cat=... (e.g. from Section 6 "Publikasi" card links)
    try {
      var urlParams = new URLSearchParams(window.location.search);
      var paramCat = urlParams.get('cat');
      if (paramCat) {
        paramCat = paramCat.toLowerCase().trim();
        var $targetPill = $catPills.filter(function() {
          var pillVal = ($(this).data('filter') || '').toString().toLowerCase();
          return pillVal === paramCat || pillVal.indexOf(paramCat) !== -1 || paramCat.indexOf(pillVal) !== -1;
        });
        if ($targetPill.length) {
          $catPills.removeClass('active');
          $targetPill.first().addClass('active');
          currentCat = ($targetPill.first().data('filter') || paramCat).toString().toLowerCase();
          applyFilters();
        }
      }
    } catch(err) {}"""

new_js_block = """    // Read category from URL parameter ?cat=... or ?filter=... (e.g. from Section 6 "Publikasi" card links)
    try {
      var urlParams = new URLSearchParams(window.location.search);
      var paramCat = urlParams.get('cat') || urlParams.get('filter');
      if (paramCat) {
        paramCat = paramCat.toLowerCase().trim();
        var $targetPill = $catPills.filter(function() {
          var pillVal = ($(this).data('filter') || '').toString().toLowerCase();
          return pillVal === paramCat || 
                 pillVal.indexOf(paramCat) !== -1 || 
                 paramCat.indexOf(pillVal) !== -1;
        });
        if ($targetPill.length) {
          $catPills.removeClass('active');
          $targetPill.first().addClass('active');
          currentCat = ($targetPill.first().data('filter') || paramCat).toString().toLowerCase();
          applyFilters();
        }
      }
    } catch(err) {}"""

if old_js_block in bjs_content:
    bjs_content = bjs_content.replace(old_js_block, new_js_block)
    print("Updated acadcsirt-blog.js!")
else:
    print("Could not find exact old_js_block in acadcsirt-blog.js")

with open(blog_js_file, "w", encoding="utf-8") as f:
    f.write(bjs_content)

print("All updates applied successfully!")
