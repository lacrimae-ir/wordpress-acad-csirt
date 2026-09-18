import xml.etree.ElementTree as ET

tree = ET.parse('scratch_map.svg')
root = tree.getroot()

region_map = {
    'sumatera': ['1227', '445', '608', '556', '2098', '1322', '1317', '1321', '1323', '1958'],
    'jawa': ['1318', '1319', '1315', '1316', '609', '1325'],
    'kalimantan': ['1320', '2099', '1277'],
    'sulawesi': ['1326', '1329', '1328', '2003', '626'],
    'bali-nusra': ['1324', '624', '1327'],
    'nasional': ['582', '625', '607', '2101', '623', '627']
}

base_to_region = {}
for reg, bases in region_map.items():
    for b in bases:
        base_to_region[b] = reg

paths_by_reg = {r: [] for r in region_map}
for g in root.findall('{http://www.w3.org/2000/svg}g'):
    if g.attrib.get('id') == 'layercountry':
        for p in g.findall('.//{http://www.w3.org/2000/svg}path'):
            pid = p.attrib.get('id', '')
            base = pid.split('.')[1].split('_')[0] if '.' in pid else pid
            reg = base_to_region.get(base, 'nasional')
            d = p.attrib.get('d', '').strip()
            if d:
                paths_by_reg[reg].append(d)

svg_parts = []
svg_parts.append('<svg viewBox="0 0 1200 460" preserveAspectRatio="xMidYMid meet" class="network-indonesia-svg" id="networkIndonesiaSvg" role="img" aria-label="Peta Jejaring CSIRT Perguruan Tinggi Indonesia">')
svg_parts.append('''  <defs>
    <linearGradient id="arcGradOrange" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#EB5E28" stop-opacity="0.3" />
      <stop offset="50%" stop-color="#EB5E28" stop-opacity="0.9" />
      <stop offset="100%" stop-color="#0D9488" stop-opacity="0.4" />
    </linearGradient>
    <linearGradient id="arcGradTeal" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#0D9488" stop-opacity="0.3" />
      <stop offset="50%" stop-color="#06B6D4" stop-opacity="0.9" />
      <stop offset="100%" stop-color="#EB5E28" stop-opacity="0.4" />
    </linearGradient>
    <filter id="glowIsland" x="-2%" y="-2%" width="104%" height="104%">
      <feDropShadow dx="0" dy="2" stdDeviation="2.5" flood-color="#38BDF8" flood-opacity="0.18" />
    </filter>
  </defs>
  <line x1="20" y1="200" x2="1180" y2="200" class="map-grid-line" stroke-dasharray="4, 6" />
  <text x="30" y="194" class="map-ref-text">Khatulistiwa 0°00\'</text>''')

labels = {
    'sumatera': 'Sumatra',
    'jawa': 'Java &amp; DIY',
    'kalimantan': 'Kalimantan',
    'sulawesi': 'Sulawesi',
    'bali-nusra': 'Bali &amp; Nusa Tenggara',
    'nasional': 'Maluku &amp; Papua'
}

for reg in ['sumatera', 'jawa', 'kalimantan', 'sulawesi', 'bali-nusra', 'nasional']:
    combined_d = ' '.join(paths_by_reg[reg])
    svg_parts.append(f'  <g class="net-island-group" id="netIsland{reg.capitalize()}" data-region="{reg}" tabindex="0" role="button" aria-label="{labels[reg]}">')
    svg_parts.append(f'    <path class="net-island-path" d="{combined_d}" filter="url(#glowIsland)" />')
    svg_parts.append('  </g>')

svg_parts.append('''  <g class="network-arcs-layer">
    <!-- Sumatra to Java -->
    <path class="net-arc-line arc-orange" d="M 315 323 Q 200 210 110 115" />
    <path class="net-arc-line arc-teal" d="M 315 323 Q 225 250 145 200" />
    <path class="net-arc-line arc-orange" d="M 315 323 Q 285 295 255 270" />
    <path class="net-arc-line arc-teal" d="M 145 200 Q 128 155 110 115" />
    <!-- Java Backbone -->
    <path class="net-arc-line arc-teal" d="M 315 323 Q 328 332 340 345" />
    <path class="net-arc-line arc-orange" d="M 340 345 Q 374 350 408 365" />
    <path class="net-arc-line arc-teal" d="M 408 365 Q 450 355 490 350" />
    <path class="net-arc-line arc-orange" d="M 315 323 Q 400 325 490 350" />
    <!-- Java to Kalimantan -->
    <path class="net-arc-line arc-orange" d="M 315 323 Q 365 245 430 185" />
    <path class="net-arc-line arc-teal" d="M 490 350 Q 485 295 480 245" />
    <path class="net-arc-line arc-orange" d="M 490 350 Q 520 260 555 185" />
    <path class="net-arc-line arc-teal" d="M 430 185 Q 490 170 555 185" />
    <!-- Kalimantan to Sulawesi -->
    <path class="net-arc-line arc-teal" d="M 555 185 Q 545 225 535 265" />
    <path class="net-arc-line arc-orange" d="M 555 185 Q 625 145 695 115" />
    <!-- Java to Bali & Nusa Tenggara -->
    <path class="net-arc-line arc-orange" d="M 490 350 Q 508 365 528 382" />
    <path class="net-arc-line arc-teal" d="M 528 382 Q 546 383 565 385" />
    <path class="net-arc-line arc-orange" d="M 565 385 Q 635 395 705 410" />
    <path class="net-arc-line arc-teal" d="M 528 382 Q 532 320 535 265" />
    <!-- Sulawesi to Maluku & Papua -->
    <path class="net-arc-line arc-orange" d="M 535 265 Q 625 270 715 280" />
    <path class="net-arc-line arc-teal" d="M 695 115 Q 735 105 780 95" />
    <path class="net-arc-line arc-orange" d="M 780 95 Q 800 130 825 165" />
    <path class="net-arc-line arc-teal" d="M 715 280 Q 840 235 970 205" />
    <!-- Trans-Indonesia Super Arc -->
    <path class="net-arc-line arc-orange" d="M 490 350 Q 730 180 970 205" />
  </g>''')

svg_parts.append('''  <g class="network-nodes-layer">
    <!-- Jakarta -->
    <g class="net-node node-hub" data-city="Jakarta" data-name="Universitas Indonesia &amp; Siber Dikti" data-region="jawa" transform="translate(315, 323)">
      <circle class="net-node-ping" r="12" />
      <circle class="net-node-dot" r="5" />
    </g>
    <!-- Bandung -->
    <g class="net-node node-univ" data-city="Bandung" data-name="UK Maranatha &amp; ITB" data-region="jawa" transform="translate(340, 345)">
      <circle class="net-node-ping" r="10" />
      <circle class="net-node-dot" r="4.5" />
    </g>
    <!-- Yogyakarta -->
    <g class="net-node node-univ active" data-city="Yogyakarta" data-name="UGM &amp; UMY (BSSN STR)" data-region="jawa" transform="translate(408, 365)">
      <circle class="net-node-ping" r="14" />
      <circle class="net-node-dot" r="5.5" />
    </g>
    <!-- Surabaya -->
    <g class="net-node node-univ" data-city="Surabaya" data-name="ITS &amp; UNAIR" data-region="jawa" transform="translate(490, 350)">
      <circle class="net-node-ping" r="10" />
      <circle class="net-node-dot" r="4.5" />
    </g>
    <!-- Medan -->
    <g class="net-node node-univ" data-city="Medan" data-name="Universitas Sumatera Utara (USU)" data-region="sumatera" transform="translate(110, 115)">
      <circle class="net-node-ping" r="11" />
      <circle class="net-node-dot" r="4.5" />
    </g>
    <!-- Padang -->
    <g class="net-node node-univ" data-city="Padang" data-name="Universitas Andalas (UNAND)" data-region="sumatera" transform="translate(145, 200)">
      <circle class="net-node-ping" r="11" />
      <circle class="net-node-dot" r="4.8" />
    </g>
    <!-- Palembang / Lampung -->
    <g class="net-node node-partner" data-city="Lampung &amp; Palembang" data-name="UNILA &amp; UNSRI" data-region="sumatera" transform="translate(255, 270)">
      <circle class="net-node-ping" r="9" />
      <circle class="net-node-dot" r="4" />
    </g>
    <!-- Pontianak -->
    <g class="net-node node-partner" data-city="Pontianak" data-name="Universitas Tanjungpura (UNTAN)" data-region="kalimantan" transform="translate(430, 185)">
      <circle class="net-node-ping" r="9" />
      <circle class="net-node-dot" r="4" />
    </g>
    <!-- Balikpapan -->
    <g class="net-node node-univ" data-city="Balikpapan" data-name="Institut Teknologi Kalimantan (ITK)" data-region="kalimantan" transform="translate(555, 185)">
      <circle class="net-node-ping" r="11" />
      <circle class="net-node-dot" r="4.8" />
    </g>
    <!-- Banjarmasin -->
    <g class="net-node node-partner" data-city="Banjarmasin" data-name="Universitas Lambung Mangkurat (ULM)" data-region="kalimantan" transform="translate(480, 245)">
      <circle class="net-node-ping" r="9" />
      <circle class="net-node-dot" r="4" />
    </g>
    <!-- Makassar -->
    <g class="net-node node-hub" data-city="Makassar" data-name="Universitas Hasanuddin (UNHAS)" data-region="sulawesi" transform="translate(535, 265)">
      <circle class="net-node-ping" r="13" />
      <circle class="net-node-dot" r="5.2" />
    </g>
    <!-- Manado -->
    <g class="net-node node-partner" data-city="Manado" data-name="Universitas Sam Ratulangi (UNSRAT)" data-region="sulawesi" transform="translate(695, 115)">
      <circle class="net-node-ping" r="9" />
      <circle class="net-node-dot" r="4" />
    </g>
    <!-- Denpasar Bali -->
    <g class="net-node node-univ" data-city="Denpasar" data-name="Universitas Udayana (UNUD)" data-region="bali-nusra" transform="translate(528, 382)">
      <circle class="net-node-ping" r="10" />
      <circle class="net-node-dot" r="4.5" />
    </g>
    <!-- Mataram Lombok -->
    <g class="net-node node-partner" data-city="Lombok" data-name="Universitas Mataram (Unram)" data-region="bali-nusra" transform="translate(565, 385)">
      <circle class="net-node-ping" r="9" />
      <circle class="net-node-dot" r="4" />
    </g>
    <!-- Ambon -->
    <g class="net-node node-univ" data-city="Ambon" data-name="Universitas Pattimura (UNPATTI)" data-region="nasional" transform="translate(715, 280)">
      <circle class="net-node-ping" r="10" />
      <circle class="net-node-dot" r="4.5" />
    </g>
    <!-- Ternate -->
    <g class="net-node node-partner" data-city="Ternate" data-name="Universitas Khairun (UNKHAIR)" data-region="nasional" transform="translate(780, 95)">
      <circle class="net-node-ping" r="8" />
      <circle class="net-node-dot" r="3.5" />
    </g>
    <!-- Jayapura -->
    <g class="net-node node-hub" data-city="Jayapura" data-name="Universitas Cenderawasih (UNCEN)" data-region="nasional" transform="translate(970, 205)">
      <circle class="net-node-ping" r="12" />
      <circle class="net-node-dot" r="5" />
    </g>
  </g>''')

svg_parts.append('</svg>')
result_svg = '\n'.join(svg_parts)

with open('realistic_indonesia_map.svg', 'w', encoding='utf-8') as f:
    f.write(result_svg)

print('Generated realistic_indonesia_map.svg successfully!')
