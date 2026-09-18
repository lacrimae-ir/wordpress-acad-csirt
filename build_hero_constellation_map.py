import xml.etree.ElementTree as ET
import random

tree = ET.parse('scratch_map.svg')
root = tree.getroot()

# Collect all paths in layercountry
country_paths = []
for g in root.findall('{http://www.w3.org/2000/svg}g'):
    if g.attrib.get('id') == 'layercountry':
        for p in g.findall('.//{http://www.w3.org/2000/svg}path'):
            d = p.attrib.get('d', '').strip()
            pid = p.attrib.get('id', '')
            if d:
                country_paths.append((pid, d))

# Coastlines
coastlines = []
for g in root.findall('{http://www.w3.org/2000/svg}g'):
    if g.attrib.get('id') == 'layercoastline':
        for p in g.findall('.//{http://www.w3.org/2000/svg}path'):
            d = p.attrib.get('d', '').strip()
            if d:
                coastlines.append(d)

random.seed(42)

# Strategic nodes representing key university CSIRT cities across Indonesia
key_cities = [
    # Sumatra
    (62, 74), (116, 139), (149, 209), (208, 153), (249, 243), (269, 297), (90, 110), (180, 230),
    # Java
    (292, 336), (315, 324), (344, 345), (408, 351), (410, 372), (489, 362), (450, 360),
    # Kalimantan
    (426, 192), (512, 226), (573, 129), (460, 160), (520, 170), (550, 190), (480, 240),
    # Sulawesi
    (550, 249), (637, 230), (662, 276), (697, 198), (715, 150), (580, 220), (620, 260),
    # Bali & Nusa Tenggara
    (533, 383), (595, 387), (718, 398), (650, 390),
    # Maluku & Papua
    (781, 116), (842, 169), (781, 283), (924, 314), (995, 224), (1132, 288), (950, 260), (1060, 250), (1080, 330)
]

mesh_points = list(key_cities)
for cx, cy in key_cities:
    for _ in range(4):
        dx = random.uniform(-26, 26)
        dy = random.uniform(-18, 18)
        mesh_points.append((cx + dx, cy + dy))

mesh_lines = []
for i in range(len(mesh_points)):
    p1 = mesh_points[i]
    neighbors = sorted(
        [mesh_points[j] for j in range(len(mesh_points)) if i != j],
        key=lambda p2: (p1[0]-p2[0])**2 + (p1[1]-p2[1])**2
    )[:4]
    for p2 in neighbors:
        dist = ((p1[0]-p2[0])**2 + (p1[1]-p2[1])**2)**0.5
        if dist < 42:
            line_tuple = tuple(sorted([p1, p2]))
            if line_tuple not in mesh_lines:
                mesh_lines.append(line_tuple)

svg = []
svg.append('''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 480" preserveAspectRatio="xMidYMid meet" class="hero-cyber-indonesia-svg" id="heroCyberMapSvg" role="img" aria-label="Peta Konstelasi Siber ACAD-CSIRT Indonesia">
  <defs>
    <!-- Island Cyber Gradient Fill (Ref: Image 2 / Static Reference) -->
    <linearGradient id="cyberIslandGrad" x1="0%" y1="0%" x2="100%" y2="80%">
      <stop offset="0%" stop-color="#0284C7" stop-opacity="0.88" />
      <stop offset="45%" stop-color="#0EA5E9" stop-opacity="0.92" />
      <stop offset="85%" stop-color="#38BDF8" stop-opacity="0.95" />
      <stop offset="100%" stop-color="#7DD3FC" stop-opacity="0.90" />
    </linearGradient>

    <!-- Drop Shadow for Badges & Clean Depth -->
    <filter id="heroShadow" x="-10%" y="-10%" width="120%" height="120%">
      <feDropShadow dx="0" dy="5" stdDeviation="6" flood-color="#0284C7" flood-opacity="0.2" />
    </filter>

    <!-- Clip Path of Indonesian Islands -->
    <clipPath id="indonesiaCountryClip">''')

for pid, d in country_paths:
    svg.append(f'      <path d="{d}" />')
svg.append('''    </clipPath>
  </defs>''')

# 1. Subtle, Clean Static Radar Coordinate Rings (Matching Reference Image)
svg.append('''  <!-- Clean Static Radar Coordinate Rings -->
  <g class="hero-radar-grid" opacity="0.32">
    <circle cx="520" cy="270" r="110" fill="none" stroke="#0284C7" stroke-width="0.8" stroke-dasharray="4 6" />
    <circle cx="520" cy="270" r="240" fill="none" stroke="#0284C7" stroke-width="0.8" stroke-dasharray="6 8" />
    <circle cx="520" cy="270" r="390" fill="none" stroke="#0284C7" stroke-width="0.7" stroke-dasharray="8 10" />
    <!-- Fine Crosshairs -->
    <line x1="130" y1="270" x2="910" y2="270" stroke="#0284C7" stroke-width="0.6" stroke-dasharray="4 8" opacity="0.35" />
    <line x1="520" y1="30" x2="520" y2="460" stroke="#0284C7" stroke-width="0.6" stroke-dasharray="4 8" opacity="0.35" />
  </g>''')

# 2. Base Islands
svg.append('  <!-- Geographic Base Islands -->')
svg.append('  <g class="hero-base-islands" filter="url(#heroShadow)">')
for pid, d in country_paths:
    svg.append(f'    <path d="{d}" fill="url(#cyberIslandGrad)" stroke="#38BDF8" stroke-width="0.8" />')
svg.append('  </g>')

# 3. Constellation Triangulation Mesh (Inside Islands matching Image 2)
svg.append('  <!-- Constellation Triangulation Mesh -->')
svg.append('  <g clip-path="url(#indonesiaCountryClip)" class="hero-constellation-mesh">')
for p1, p2 in mesh_lines:
    svg.append(f'    <line x1="{p1[0]:.1f}" y1="{p1[1]:.1f}" x2="{p2[0]:.1f}" y2="{p2[1]:.1f}" stroke="#FFFFFF" stroke-opacity="0.45" stroke-width="0.75" />')

# Static mesh points (clean white dots)
for idx, pt in enumerate(mesh_points):
    r_val = 1.6 if (idx % 3 == 0) else 1.3
    op_val = 0.85 if (idx % 3 == 0) else 0.6
    svg.append(f'    <circle cx="{pt[0]:.1f}" cy="{pt[1]:.1f}" r="{r_val}" fill="#FFFFFF" opacity="{op_val}" />')
svg.append('  </g>')

# 4. Coastlines
svg.append('  <!-- Coastlines & Boundaries -->')
svg.append('  <g class="hero-coastlines" fill="none" stroke="#BAE6FD" stroke-width="0.5" stroke-opacity="0.65">')
for cd in coastlines:
    svg.append(f'    <path d="{cd}" />')
svg.append('  </g>')

# 5. Clean Static Cyber Highway Arcs & Static Junction Beads (Matching Reference Image)
hero_arcs = [
    (149, 209, 315, 324, (230, 225)),    # Padang -> Jakarta
    (315, 324, 489, 362, (402, 315)),    # Jakarta -> Surabaya
    (315, 324, 573, 129, (430, 200)),    # Jakarta -> IKN / Balikpapan
    (573, 129, 550, 249, (585, 195)),    # IKN -> Makassar
    (489, 362, 550, 249, (515, 290)),    # Surabaya -> Makassar
    (489, 362, 718, 398, (600, 370)),    # Surabaya -> Bali/Nusra
    (550, 249, 1132, 288, (820, 235))    # Makassar -> Jayapura
]

svg.append('  <!-- Cyber Network Super Highway Arcs (Static) -->')
svg.append('  <g class="hero-cyber-arcs" fill="none">')
for idx, (x1, y1, x2, y2, (mx, my)) in enumerate(hero_arcs):
    mid_x = (x1 + x2) / 2
    ctrl_y = min(y1, y2) - 40
    path_d = f"M {x1} {y1} Q {mid_x:.1f} {ctrl_y:.1f} {x2} {y2}"
    svg.append(f'    <path d="{path_d}" stroke="#0284C7" stroke-width="1.5" stroke-dasharray="4 4" stroke-opacity="0.55" />')
svg.append('  </g>')

# Static Junction Beads along Arcs
svg.append('  <!-- Static Network Junction Beads -->')
svg.append('  <g class="hero-arc-junctions">')
arc_beads = [
    (230, 225), (402, 315), (430, 200), (515, 290), (600, 370), (780, 245), (940, 260)
]
for bx, by in arc_beads:
    svg.append(f'''    <circle cx="{bx}" cy="{by}" r="5.5" fill="none" stroke="#38BDF8" stroke-width="1" opacity="0.65" />
    <circle cx="{bx}" cy="{by}" r="3" fill="#FFFFFF" stroke="#0284C7" stroke-width="1.4" />''')
svg.append('  </g>')

# 6. 4 Strategic Target Nodes on Map (Static Reticles & Cores)
targets = {
    'univ': (315.0, 324.0),
    'soc': (344.0, 345.0),
    'research': (637.0, 230.0),
    'ir': (489.0, 362.0)
}

svg.append('  <!-- 4 Strategic Target Hub Nodes (Static Clean Reticles) -->')
for key, (tx, ty) in targets.items():
    svg.append(f'''  <g class="hero-target-node" id="targetNode-{key}" transform="translate({tx:.1f}, {ty:.1f})">
    <circle cx="0" cy="0" r="14" fill="none" stroke="#38BDF8" stroke-width="1.4" stroke-dasharray="3 3" opacity="0.75" />
    <circle cx="0" cy="0" r="7.5" fill="none" stroke="#0284C7" stroke-width="1.5" />
    <circle cx="0" cy="0" r="5" fill="#0F172A" stroke="#FFFFFF" stroke-width="1.6" />
    <circle cx="0" cy="0" r="2.5" fill="#38BDF8" />
  </g>''')

# 7. Stepped Leader Lines (Clean Static Connecting Polylines)
svg.append('''  <!-- 4 Stepped Callout Pointer Lines (Static) -->
  <g class="hero-callout-lines" fill="none" stroke-linecap="round" stroke-linejoin="round">
    <polyline id="lineBase-univ" points="300,92 325,92 315,324" stroke="#0284C7" stroke-width="1.6" stroke-opacity="0.85" />
    <polyline id="lineBase-soc" points="245,402 285,402 344,345" stroke="#0284C7" stroke-width="1.6" stroke-opacity="0.85" />
    <polyline id="lineBase-research" points="850,112 760,112 637,230" stroke="#0284C7" stroke-width="1.6" stroke-opacity="0.85" />
    <polyline id="lineBase-ir" points="820,412 630,412 489,362" stroke="#0284C7" stroke-width="1.6" stroke-opacity="0.85" />
  </g>

  <!-- Static Leader Line Bend Beads -->
  <g class="hero-leader-beads">
    <circle cx="325" cy="92" r="4.5" fill="none" stroke="#38BDF8" stroke-width="1" opacity="0.7" />
    <circle cx="325" cy="92" r="2.5" fill="#FFFFFF" stroke="#0284C7" stroke-width="1.2" />

    <circle cx="285" cy="402" r="4.5" fill="none" stroke="#38BDF8" stroke-width="1" opacity="0.7" />
    <circle cx="285" cy="402" r="2.5" fill="#FFFFFF" stroke="#0284C7" stroke-width="1.2" />

    <circle cx="760" cy="112" r="4.5" fill="none" stroke="#38BDF8" stroke-width="1" opacity="0.7" />
    <circle cx="760" cy="112" r="2.5" fill="#FFFFFF" stroke="#0284C7" stroke-width="1.2" />

    <circle cx="630" cy="412" r="4.5" fill="none" stroke="#38BDF8" stroke-width="1" opacity="0.7" />
    <circle cx="630" cy="412" r="2.5" fill="#FFFFFF" stroke="#0284C7" stroke-width="1.2" />
  </g>''')

# 8. Callout Badges (Clean capsules matching Image 2, with static green status indicator)
svg.append('''  <!-- Callout Badge 1: University CSIRTs -->
  <g class="hero-callout-badge" id="badgeUniv" data-hub="univ" transform="translate(100, 70)" role="button" tabindex="0">
    <rect x="0" y="0" width="200" height="44" rx="22" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="1.2" filter="url(#heroShadow)" />
    <circle cx="22" cy="22" r="16" fill="#034B82" />
    <!-- Cap Icon -->
    <path d="M 22 14.5 L 30 18 L 22 21.5 L 14 18 Z" fill="#FFFFFF" />
    <path d="M 17 20.5 L 17 23.5 C 17 25.5 27 25.5 27 23.5 L 27 20.5" fill="none" stroke="#FFFFFF" stroke-width="1.3" stroke-linecap="round" />
    <path d="M 28 19 L 28 23.5" stroke="#FFFFFF" stroke-width="1.1" stroke-linecap="round" />
    <text x="46" y="27" font-family="'Plus Jakarta Sans', sans-serif" font-size="13.5" font-weight="700" fill="#0F172A">University CSIRTs</text>
    <!-- Static Status LED -->
    <circle cx="182" cy="22" r="3.5" fill="#10B981" />
  </g>

  <!-- Callout Badge 2: SOC -->
  <g class="hero-callout-badge" id="badgeSoc" data-hub="soc" transform="translate(110, 380)" role="button" tabindex="0">
    <rect x="0" y="0" width="135" height="44" rx="22" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="1.2" filter="url(#heroShadow)" />
    <circle cx="22" cy="22" r="16" fill="#034B82" />
    <!-- Shield Security Icon -->
    <path d="M 22 13.5 L 28 16 L 28 20.5 C 28 24 22 27 22 27 C 22 27 16 24 16 20.5 L 16 16 Z" fill="none" stroke="#FFFFFF" stroke-width="1.3" />
    <path d="M 22.5 17 L 20 21.5 L 23.5 21.5 L 21.5 25" stroke="#FFFFFF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" fill="none" />
    <text x="46" y="27" font-family="'Plus Jakarta Sans', sans-serif" font-size="13.5" font-weight="700" fill="#0F172A">SOC</text>
    <!-- Static Status LED -->
    <circle cx="118" cy="22" r="3.5" fill="#10B981" />
  </g>

  <!-- Callout Badge 3: Research -->
  <g class="hero-callout-badge" id="badgeResearch" data-hub="research" transform="translate(850, 90)" role="button" tabindex="0">
    <rect x="0" y="0" width="155" height="44" rx="22" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="1.2" filter="url(#heroShadow)" />
    <circle cx="22" cy="22" r="16" fill="#034B82" />
    <!-- Microscope Icon -->
    <line x1="25" y1="13.5" x2="21" y2="19" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" />
    <line x1="24" y1="12.5" x2="27" y2="14.5" stroke="#FFFFFF" stroke-width="1.3" stroke-linecap="round" />
    <circle cx="20" cy="20" r="1.3" fill="#FFFFFF" />
    <line x1="16" y1="23.5" x2="24" y2="23.5" stroke="#FFFFFF" stroke-width="1.3" stroke-linecap="round" />
    <path d="M 23 17.5 C 26.5 19 26.5 25 23 26" fill="none" stroke="#FFFFFF" stroke-width="1.3" stroke-linecap="round" />
    <path d="M 17 27 L 26 27" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" />
    <text x="46" y="27" font-family="'Plus Jakarta Sans', sans-serif" font-size="13.5" font-weight="700" fill="#0F172A">Research</text>
    <!-- Static Status LED -->
    <circle cx="138" cy="22" r="3.5" fill="#10B981" />
  </g>

  <!-- Callout Badge 4: Incident Response -->
  <g class="hero-callout-badge" id="badgeIR" data-hub="ir" transform="translate(820, 390)" role="button" tabindex="0">
    <rect x="0" y="0" width="205" height="44" rx="22" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="1.2" filter="url(#heroShadow)" />
    <circle cx="22" cy="22" r="16" fill="#034B82" />
    <!-- Shield Alert Icon -->
    <path d="M 22 13.5 L 28 16 L 28 20.5 C 28 24 22 27 22 27 C 22 27 16 24 16 20.5 L 16 16 Z" fill="none" stroke="#FFFFFF" stroke-width="1.3" />
    <line x1="22" y1="17" x2="22" y2="21.5" stroke="#FFFFFF" stroke-width="1.4" stroke-linecap="round" />
    <circle cx="22" cy="24" r="0.9" fill="#FFFFFF" />
    <text x="46" y="27" font-family="'Plus Jakarta Sans', sans-serif" font-size="13.5" font-weight="700" fill="#0F172A">Incident Response</text>
    <!-- Static Status LED -->
    <circle cx="188" cy="22" r="3.5" fill="#10B981" />
  </g>
</svg>''')

output = '\n'.join(svg)
with open('hero_indonesia_constellation_map.svg', 'w', encoding='utf-8') as f:
    f.write(output)
print('Successfully generated pristine static constellation map matching Image 1! File size:', len(output))
