import xml.etree.ElementTree as ET
import re

tree = ET.parse('scratch_map.svg')
root = tree.getroot()

# Accurate 33 Indonesian province base IDs mapped to 6 regions
region_map = {
    'sumatera': ['1227', '445', '608', '556', '1958', '2098', '1317', '1322', '1323', '1321'],
    'jawa': ['1318', '1319', '1315', '1316', '609', '1325'],
    'kalimantan': ['1320', '2099', '1277'],
    'sulawesi': ['1326', '1329', '1328', '626', '2003'],
    'bali-nusra': ['1324', '624', '1327'],
    'nasional': ['582', '607', '625', '2101', '623', '627']
}

base_to_region = {}
for reg, bases in region_map.items():
    for b in bases:
        base_to_region[b] = reg

# Collect paths by region
paths_by_region = {r: [] for r in region_map}

for g in root.findall('{http://www.w3.org/2000/svg}g'):
    if g.attrib.get('id') == 'layercountry':
        for p in g.findall('.//{http://www.w3.org/2000/svg}path'):
            pid = p.attrib.get('id', '')
            base = pid.split('.')[1].split('_')[0] if '.' in pid else pid
            reg = base_to_region.get(base, 'nasional')
            d = p.attrib.get('d', '').strip()
            if d:
                paths_by_region[reg].append((pid, d))

# Also collect coastlines for crisp detail
coastline_paths = []
for g in root.findall('{http://www.w3.org/2000/svg}g'):
    if g.attrib.get('id') == 'layercoastline':
        for p in g.findall('.//{http://www.w3.org/2000/svg}path'):
            d = p.attrib.get('d', '').strip()
            if d:
                coastline_paths.append(d)

# Network nodes with exact coordinates
# Types: 'csirt' (Navy/Terracotta), 'hub' (Teal), 'partner' (Light blue)
nodes = [
    # Sumatra
    {'id': 'node-aceh', 'name': 'USK CSIRT (Banda Aceh)', 'reg': 'sumatera', 'x': 62.0, 'y': 73.6, 'type': 'csirt'},
    {'id': 'node-medan', 'name': 'USU CSIRT (Medan)', 'reg': 'sumatera', 'x': 116.2, 'y': 139.3, 'type': 'hub'},
    {'id': 'node-padang', 'name': 'UNAND CSIRT (Padang)', 'reg': 'sumatera', 'x': 149.3, 'y': 209.2, 'type': 'csirt'},
    {'id': 'node-pekanbaru', 'name': 'UNRI CSIRT (Pekanbaru)', 'reg': 'sumatera', 'x': 207.7, 'y': 152.7, 'type': 'partner'},
    {'id': 'node-palembang', 'name': 'UNSRI CSIRT (Palembang)', 'reg': 'sumatera', 'x': 248.6, 'y': 242.9, 'type': 'csirt'},
    {'id': 'node-lampung', 'name': 'UNILA CSIRT (Bandar Lampung)', 'reg': 'sumatera', 'x': 269.1, 'y': 297.3, 'type': 'partner'},

    # Java & DIY
    {'id': 'node-jakarta', 'name': 'UI CSIRT &amp; ACAD Central (Jakarta)', 'reg': 'jawa', 'x': 315.0, 'y': 323.5, 'type': 'hub'},
    {'id': 'node-bandung', 'name': 'ITB &amp; Maranatha CSIRT (Bandung)', 'reg': 'jawa', 'x': 344.4, 'y': 345.4, 'type': 'csirt'},
    {'id': 'node-semarang', 'name': 'UNDIP CSIRT (Semarang)', 'reg': 'jawa', 'x': 408.0, 'y': 351.1, 'type': 'partner'},
    {'id': 'node-yogyakarta', 'name': 'UGM &amp; UMY CSIRT (Yogyakarta)', 'reg': 'jawa', 'x': 409.7, 'y': 372.0, 'type': 'hub'},
    {'id': 'node-surabaya', 'name': 'ITS &amp; UNAIR CSIRT (Surabaya)', 'reg': 'jawa', 'x': 489.5, 'y': 361.9, 'type': 'csirt'},
    {'id': 'node-malang', 'name': 'UB CSIRT (Malang)', 'reg': 'jawa', 'x': 475.0, 'y': 375.0, 'type': 'partner'},

    # Kalimantan
    {'id': 'node-pontianak', 'name': 'UNTAN CSIRT (Pontianak)', 'reg': 'kalimantan', 'x': 426.4, 'y': 191.9, 'type': 'partner'},
    {'id': 'node-banjarmasin', 'name': 'ULM CSIRT (Banjarmasin)', 'reg': 'kalimantan', 'x': 511.5, 'y': 226.3, 'type': 'csirt'},
    {'id': 'node-balikpapan', 'name': 'ITK CSIRT (Balikpapan &amp; IKN)', 'reg': 'kalimantan', 'x': 572.8, 'y': 128.7, 'type': 'hub'},

    # Sulawesi
    {'id': 'node-makassar', 'name': 'UNHAS CSIRT (Makassar)', 'reg': 'sulawesi', 'x': 550.4, 'y': 249.2, 'type': 'hub'},
    {'id': 'node-palu', 'name': 'UNTAD CSIRT (Palu)', 'reg': 'sulawesi', 'x': 637.0, 'y': 230.3, 'type': 'partner'},
    {'id': 'node-kendari', 'name': 'UHO CSIRT (Kendari)', 'reg': 'sulawesi', 'x': 662.0, 'y': 275.8, 'type': 'csirt'},
    {'id': 'node-manado', 'name': 'UNSRAT CSIRT (Manado)', 'reg': 'sulawesi', 'x': 697.3, 'y': 197.9, 'type': 'csirt'},

    # Bali & Nusa Tenggara
    {'id': 'node-denpasar', 'name': 'UNUD CSIRT (Denpasar, Bali)', 'reg': 'bali-nusra', 'x': 533.4, 'y': 383.2, 'type': 'csirt'},
    {'id': 'node-mataram', 'name': 'UNRAM CSIRT (Mataram, Lombok)', 'reg': 'bali-nusra', 'x': 595.5, 'y': 386.6, 'type': 'partner'},
    {'id': 'node-kupang', 'name': 'UNDANA CSIRT (Kupang, NTT)', 'reg': 'bali-nusra', 'x': 717.6, 'y': 397.7, 'type': 'csirt'},

    # Maluku & Papua
    {'id': 'node-ambon', 'name': 'UNPATTI CSIRT (Ambon)', 'reg': 'nasional', 'x': 842.3, 'y': 168.8, 'type': 'csirt'},
    {'id': 'node-ternate', 'name': 'UNKHAIR CSIRT (Ternate)', 'reg': 'nasional', 'x': 781.2, 'y': 116.1, 'type': 'partner'},
    {'id': 'node-manokwari', 'name': 'UNIPA CSIRT (Manokwari)', 'reg': 'nasional', 'x': 995.3, 'y': 223.9, 'type': 'partner'},
    {'id': 'node-jayapura', 'name': 'UNCEN CSIRT (Jayapura)', 'reg': 'nasional', 'x': 1132.0, 'y': 288.4, 'type': 'hub'}
]

# Cyber network arcs between strategic nodes
arcs = [
    # Sumatra Backbone
    (62.0, 73.6, 116.2, 139.3, 'orange'),
    (116.2, 139.3, 149.3, 209.2, 'teal'),
    (149.3, 209.2, 207.7, 152.7, 'orange'),
    (207.7, 152.7, 248.6, 242.9, 'teal'),
    (248.6, 242.9, 269.1, 297.3, 'orange'),

    # Sumatra to Java Central Gateway
    (269.1, 297.3, 315.0, 323.5, 'orange'),
    (149.3, 209.2, 315.0, 323.5, 'teal'),

    # Java Trans Backbone
    (315.0, 323.5, 344.4, 345.4, 'teal'),
    (344.4, 345.4, 408.0, 351.1, 'orange'),
    (408.0, 351.1, 409.7, 372.0, 'teal'),
    (409.7, 372.0, 489.5, 361.9, 'orange'),
    (489.5, 361.9, 475.0, 375.0, 'teal'),

    # Java to Kalimantan
    (315.0, 323.5, 426.4, 191.9, 'teal'),
    (489.5, 361.9, 511.5, 226.3, 'orange'),
    (489.5, 361.9, 572.8, 128.7, 'teal'),
    (426.4, 191.9, 572.8, 128.7, 'orange'),

    # Kalimantan to Sulawesi
    (572.8, 128.7, 637.0, 230.3, 'teal'),
    (572.8, 128.7, 697.3, 197.9, 'orange'),
    (511.5, 226.3, 550.4, 249.2, 'teal'),

    # Java to Bali & Nusa Tenggara
    (489.5, 361.9, 533.4, 383.2, 'orange'),
    (533.4, 383.2, 595.5, 386.6, 'teal'),
    (595.5, 386.6, 717.6, 397.7, 'orange'),
    (533.4, 383.2, 550.4, 249.2, 'teal'),

    # Sulawesi Backbone
    (550.4, 249.2, 662.0, 275.8, 'orange'),
    (550.4, 249.2, 637.0, 230.3, 'teal'),
    (637.0, 230.3, 697.3, 197.9, 'teal'),

    # Sulawesi to Maluku & Papua
    (697.3, 197.9, 781.2, 116.1, 'orange'),
    (662.0, 275.8, 842.3, 168.8, 'teal'),
    (842.3, 168.8, 995.3, 223.9, 'orange'),
    (995.3, 223.9, 1132.0, 288.4, 'teal'),

    # Super Highway Arcs
    (315.0, 323.5, 550.4, 249.2, 'orange'),
    (315.0, 323.5, 572.8, 128.7, 'orange'),
    (489.5, 361.9, 1132.0, 288.4, 'teal'),
    (550.4, 249.2, 1132.0, 288.4, 'orange')
]

lines = []
lines.append('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 460" preserveAspectRatio="xMidYMid meet" class="network-indonesia-svg" id="networkIndonesiaSvg" role="img" aria-label="Peta Interaktif Jejaring ACAD CSIRT Indonesia">')
lines.append('''  <defs>
    <!-- Cyber Atmospheric Glow behind Indonesia -->
    <radialGradient id="mapAtmosphere" cx="50%" cy="50%" r="55%">
      <stop offset="0%" stop-color="#38BDF8" stop-opacity="0.14" />
      <stop offset="45%" stop-color="#0284C7" stop-opacity="0.06" />
      <stop offset="80%" stop-color="#0284C7" stop-opacity="0" />
    </radialGradient>

    <!-- Arc Gradients -->
    <linearGradient id="arcOrangeGrad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#EB5E28" stop-opacity="0.2" />
      <stop offset="50%" stop-color="#EB5E28" stop-opacity="0.85" />
      <stop offset="100%" stop-color="#F59E0B" stop-opacity="0.3" />
    </linearGradient>
    <linearGradient id="arcTealGrad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#0D9488" stop-opacity="0.2" />
      <stop offset="50%" stop-color="#06B6D4" stop-opacity="0.85" />
      <stop offset="100%" stop-color="#38BDF8" stop-opacity="0.3" />
    </linearGradient>

    <filter id="softDropShadow" x="-10%" y="-10%" width="120%" height="120%">
      <feDropShadow dx="0" dy="2" stdDeviation="3" flood-color="#0284C7" flood-opacity="0.22" />
    </filter>
  </defs>''')

# Atmosphere backdrop
lines.append('  <!-- Soft atmospheric glow matching reference image -->')
lines.append('  <ellipse cx="600" cy="240" rx="550" ry="200" fill="url(#mapAtmosphere)" />')

# Subtle latitude line
lines.append('  <line x1="40" y1="200" x2="1160" y2="200" class="map-grid-line" stroke="#94A3B8" stroke-opacity="0.25" stroke-dasharray="3, 5" stroke-width="0.7" />')
lines.append('  <text x="45" y="194" class="map-ref-text" fill="#94A3B8" font-size="10" font-family="monospace" letter-spacing="1">KHATULISTIWA 0°00\'</text>')

# 6 Regions with accurate paths
labels = {
    'sumatera': 'Sumatra',
    'jawa': 'Java &amp; DIY',
    'kalimantan': 'Kalimantan',
    'sulawesi': 'Sulawesi',
    'bali-nusra': 'Bali &amp; Nusa Tenggara',
    'nasional': 'Maluku &amp; Papua'
}

lines.append('  <!-- Indonesia Realistic Vector Islands Layer -->')
lines.append('  <g class="net-islands-master-layer" filter="url(#softDropShadow)">')
for reg in ['sumatera', 'jawa', 'kalimantan', 'sulawesi', 'bali-nusra', 'nasional']:
    lines.append(f'    <g class="net-island-group" id="netIsland{reg.capitalize().replace("-", "")}" data-region="{reg}" tabindex="0" role="button" aria-label="{labels[reg]}">')
    for pid, d in paths_by_region[reg]:
        lines.append(f'      <path class="net-island-path" id="{pid}" d="{d}" />')
    lines.append('    </g>')
lines.append('  </g>')

# Subtle Coastline overlay for realism
lines.append('  <!-- Realistic Coastline Accent Layer -->')
lines.append('  <g class="net-coastlines-layer" stroke="#60A5FA" stroke-opacity="0.35" stroke-width="0.5" fill="none" pointer-events="none">')
for cd in coastline_paths:
    lines.append(f'    <path d="{cd}" />')
lines.append('  </g>')

# Cyber Network Arcs Layer
lines.append('  <!-- Cyber Network Arcs -->')
lines.append('  <g class="network-arcs-layer" fill="none" pointer-events="none">')
for x1, y1, x2, y2, color in arcs:
    # quadratic curve with apex curved upwards
    mid_x = (x1 + x2) / 2
    # pull curve upwards (lower y)
    dist = ((x2 - x1)**2 + (y2 - y1)**2)**0.5
    curve_offset = min(70, max(20, dist * 0.18))
    ctrl_y = min(y1, y2) - curve_offset
    grad_id = 'arcOrangeGrad' if color == 'orange' else 'arcTealGrad'
    dash = 'stroke-dasharray="4, 3"' if color == 'teal' else ''
    lines.append(f'    <path class="net-arc-line arc-{color}" d="M {x1:.1f} {y1:.1f} Q {mid_x:.1f} {ctrl_y:.1f} {x2:.1f} {y2:.1f}" stroke="url(#{grad_id})" stroke-width="1.2" {dash} />')
lines.append('  </g>')

# Network Nodes Layer
lines.append('  <!-- Academic CSIRT Radar Nodes -->')
lines.append('  <g class="network-nodes-layer">')
for n in nodes:
    nid = n['id']
    name = n['name']
    reg = n['reg']
    x = n['x']
    y = n['y']
    ntype = n['type']
    
    # Node color styles
    if ntype == 'hub':
        # Regional Hub - Teal / Cyan Beacon
        core_color = '#0D9488'
        glow_color = 'rgba(13, 148, 136, 0.4)'
        r_inner = 4.0
        r_outer = 11.0
    elif ntype == 'partner':
        # Partnership - Sky Blue
        core_color = '#38BDF8'
        glow_color = 'rgba(56, 189, 248, 0.35)'
        r_inner = 3.2
        r_outer = 8.5
    else:
        # University CSIRT - Dark Navy / Terracotta Accent
        core_color = '#1E293B'
        glow_color = 'rgba(235, 94, 40, 0.35)'
        r_inner = 4.2
        r_outer = 12.0

    lines.append(f'''    <g class="net-node-item node-type-{ntype}" id="{nid}" data-region="{reg}" data-name="{name}" transform="translate({x:.1f}, {y:.1f})" tabindex="0" role="button" aria-label="{name}">
      <circle class="node-outer-ring" r="5" fill="#FFFFFF" stroke="{core_color}" stroke-width="1.4" />
      <circle class="node-core" r="{r_inner:.1f}" fill="{core_color}" />
      <title>{name}</title>
    </g>''')

lines.append('  </g>')
lines.append('</svg>')

output_svg = '\n'.join(lines)
with open('realistic_indonesia_map.svg', 'w', encoding='utf-8') as f:
    f.write(output_svg)
print('Successfully generated realistic_indonesia_map.svg! File size:', len(output_svg))
