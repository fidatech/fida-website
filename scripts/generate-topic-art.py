#!/usr/bin/env python3
"""Draws the topic artwork in public/images/art from the site's own line icons (app/Support/ModernIcons.php).

For every topic: header-{topic}.svg (page headers, with small moving signals), strip-{topic}-1/2.svg (section
margins) and tile-{topic}.svg (behind product screens). Run from the project root after changing TOPICS:
    python3 scripts/generate-topic-art.py
"""
import os
import re

NAVY, ORANGE = '#173244', '#ff7312'
OUT = 'public/images/art/'
source = open('app/Support/ModernIcons.php', encoding='utf-8').read()
ICONS = dict(re.findall(r"'([\w-]+)' => '(<[^']+)'", source))
ICONS.update({
    'database': '<ellipse cx="12" cy="5.5" rx="7.5" ry="2.8"/><path d="M4.5 5.5v13c0 1.5 3.4 2.8 7.5 2.8s7.5-1.3 7.5-2.8v-13M4.5 12c0 1.5 3.4 2.8 7.5 2.8s7.5-1.3 7.5-2.8"/>',
    'branch': '<circle cx="6" cy="5" r="2.2"/><circle cx="6" cy="19" r="2.2"/><circle cx="18" cy="8" r="2.2"/><path d="M6 7.2v9.6M18 10.2c0 4.3-12 2.3-12 6.6"/>',
    'wifi': '<path d="M3 9.5a13 13 0 0 1 18 0M6.2 13a8.3 8.3 0 0 1 11.6 0M9.3 16.4a3.9 3.9 0 0 1 5.4 0"/><circle cx="12" cy="19.6" r=".8"/>',
    'lock': '<rect x="5" y="10.5" width="14" height="10" rx="2.2"/><path d="M8 10.5V7.8a4 4 0 0 1 8 0v2.7M12 14.5v2.2"/>',
    'key': '<circle cx="8" cy="15.5" r="4.5"/><path d="M11.3 12.2 20 3.5M16.5 7l3 3M14 9.5l2 2"/>',
    'calendar': '<rect x="3.5" y="5" width="17" height="15.5" rx="2.2"/><path d="M3.5 10h17M8 3v4M16 3v4M8 14h2M14 14h2"/>',
    'sun': '<circle cx="12" cy="12" r="4"/><path d="M12 2.5v2.5M12 19v2.5M2.5 12H5M19 12h2.5M5.3 5.3l1.8 1.8M16.9 16.9l1.8 1.8M5.3 18.7l1.8-1.8M16.9 7.1l1.8-1.8"/>',
    'panel': '<path d="M6 4h12l3 12H3L6 4ZM12 4v12M4.6 10h14.8M12 16v4M8.5 20.5h7"/>',
    'home': '<path d="m3.5 11.5 8.5-7.5 8.5 7.5M6 9.5V20h12V9.5M10 20v-5.5h4V20"/>',
})
# Eight marks a topic; "=" is a short label. The first is the topic's main mark.
TOPICS = {
    'software': ['code', '=PHP', 'database', '=JS', 'terminal', 'branch', '=SQL', 'layers'],
    'infrastructure': ['server', 'network', 'cloud', 'wifi', 'cpu', 'plug', '=LAN', 'antenna'],
    'security': ['shield', 'lock', 'key', 'users', 'radio', 'server', 'file', '=MFA'],
    'ai': ['sparkles', 'chat', 'cpu', '=AI', 'mail', 'file', 'users', 'chart'],
    'finance': ['coins', 'exchange', '=AFN', 'receipt', 'calculator', '=USD', 'chart', 'users'],
    'building': ['building', 'key', 'home', 'file', 'helmet', '=m²', 'users', 'coins'],
    'factory': ['factory', 'flask', 'box', 'wrench', 'clipboard', 'truck', 'chart', '=KG'],
    'transport': ['truck', 'ship', 'box', 'globe', 'clipboard', 'exchange', 'file', '=GRN'],
    'shop': ['cart', 'tag', 'box', 'receipt', '=POS', 'coins', 'calculator', 'chart'],
    'tenders': ['clipboard', 'landmark', '=RFQ', 'briefcase', 'mail', 'file', 'building', 'heart'],
    'learning': ['cap', '=A+', 'sparkles', 'file', 'chat', 'code', 'users', 'phone'],
    'energy': ['sun', 'panel', 'bolt', 'plug', 'wrench', 'helmet', '=kW', 'users'],
    'health': ['medical', 'heart', 'pill', 'flask', 'users', 'clipboard', 'calendar', 'receipt'],
    'renewals': ['calendar', 'receipt', 'mail', '=30d', 'users', 'chat', 'globe', 'coins'],
    'mobile': ['phone', 'users', 'coins', 'cloud', 'chart', 'chat', '=APP', 'receipt'],
    'contact': ['chat', 'mail', 'phone', 'headset', 'globe', 'building', 'users', 'calendar'],
}


def esc(text):
    return text.replace('&', '&amp;').replace('<', '&lt;').replace('>', '&gt;')


def mark(kind, x, y, size, color, width=1.6):
    """An icon or a short label, centred on x, y."""
    if kind.startswith('='):
        font = size * (.56 if len(kind) <= 4 else .5)
        return f'<text x="{x:.1f}" y="{y + font * .36:.1f}" text-anchor="middle" font-family="ui-monospace,Consolas,Menlo,monospace" font-size="{font:.1f}" font-weight="700" fill="{color}">{esc(kind[1:])}</text>'
    return f'<g transform="translate({x - size / 2:.1f} {y - size / 2:.1f}) scale({size / 24:.3f})" fill="none" stroke="{color}" stroke-width="{width}" stroke-linecap="round" stroke-linejoin="round">{ICONS[kind]}</g>'


def chip(kind, x, y, size, tone, shape):
    fill, ink, edge = {'light': ('#fff', NAVY, '#cfd9e1'), 'navy': (NAVY, '#ffb35c', NAVY), 'orange': (ORANGE, '#fff', ORANGE)}[tone]
    radius = size / 2 if shape == 'round' else size * .28
    return f'<rect x="{x - size / 2:.1f}" y="{y - size / 2:.1f}" width="{size}" height="{size}" rx="{radius:.1f}" fill="{fill}" stroke="{edge}" stroke-width="1.4"/>' + mark(kind, x, y, size * .5, ink)


def line(path, opacity=.32):
    return f'<path d="{path}" fill="none" stroke="{NAVY}" stroke-opacity="{opacity}" stroke-width="1.5" stroke-linejoin="round" stroke-linecap="round"/>'


def svg(width, height, inner):
    return f'<svg xmlns="http://www.w3.org/2000/svg" width="{width}" height="{height}" viewBox="0 0 {width} {height}">{inner}</svg>\n'


# Three compositions, so neighbouring pages do not look alike: positions, connecting lines, chip shape.
LAYOUTS = [
    ([(280, 210, 92), (80, 90, 58), (450, 80, 60), (500, 230, 56), (90, 280, 56), (250, 370, 58), (430, 350, 54), (250, 60, 50)],
     ['M280 210V120L250 90V60', 'M280 210H170L110 150V90H80', 'M280 210H370L420 160V80H450', 'M280 210H500', 'M280 210H200L150 260V280H90', 'M280 210V310L250 340V370', 'M280 210H340L400 270V350H430'], 'square'),
    ([(280, 210, 96), (280, 50, 54), (425, 105, 58), (485, 240, 54), (390, 355, 58), (190, 365, 54), (80, 250, 58), (130, 100, 54)],
     ['M280 210V50', 'M280 210L425 105', 'M280 210L485 240', 'M280 210L390 355', 'M280 210L190 365', 'M280 210L80 250', 'M280 210L130 100', 'M130 100Q190 40 280 50Q370 50 425 105Q490 160 485 240Q470 320 390 355Q290 400 190 365Q90 330 80 250Q70 160 130 100'], 'round'),
    ([(120, 215, 88), (270, 95, 58), (270, 215, 58), (270, 335, 58), (410, 60, 52), (410, 160, 52), (410, 270, 52), (410, 370, 52)],
     ['M120 215H190V95H270', 'M120 215H270', 'M120 215H190V335H270', 'M270 95H345V60H410', 'M270 95H345V160H410', 'M270 335H345V270H410', 'M270 335H345V370H410', 'M410 160H520', 'M410 270H520'], 'square'),
]


def header(topic, index):
    places, paths, shape = LAYOUTS[index % 3]
    style = '<style>.s{offset-rotate:0deg;animation:r 5s linear infinite}@keyframes r{0%{offset-distance:0%;opacity:0}12%,88%{opacity:1}100%{offset-distance:100%;opacity:0}}@media (prefers-reduced-motion:reduce){.s{display:none}}</style>'
    body = style + ''.join(line(p) for p in paths)
    for i, p in enumerate(paths[:6]):
        body += f'<circle class="s" r="4" fill="{ORANGE}" style="offset-path:path(\'{p}\');animation-delay:-{i * 1.1:.1f}s;animation-duration:{4 + i % 3}s"/>'
    tones = ['navy', 'light', 'light', 'orange', 'light', 'light', 'navy', 'light']
    body += ''.join(chip(k, x, y, s, tones[i], shape) for i, (k, (x, y, s)) in enumerate(zip(TOPICS[topic], places)))
    return svg(560, 420, body)


def strip(topic, side):
    """A tall column for the margin beside a section: all eight marks, and the other side starts half-way through."""
    marks = TOPICS[topic][4 * side:] + TOPICS[topic][:4 * side]
    xs = ([82, 44, 88, 50, 76, 42, 86, 54] if side else [48, 86, 42, 80, 52, 88, 44, 78])
    step = 195
    path = f'M{xs[0]} 0V90'
    for i in range(7):
        middle = 90 + step * i + step / 2
        path += f'V{middle - 20}L{xs[i + 1]} {middle + 20}V{90 + step * (i + 1)}'
    path += f'V{90 + step * 7 + 65}L{xs[0]} {step * 8}'
    tones = ['light', 'navy', 'light', 'orange', 'light', 'light', 'navy', 'light']
    tones = tones[3:] + tones[:3] if side else tones
    return svg(130, step * 8, line(path, .35) + ''.join(chip(k, x, 90 + step * i, 46, tones[i], 'round' if side else 'square') for i, (k, x) in enumerate(zip(marks, xs))))


def tile(topic):
    """A quiet scatter of line icons, one colour, for behind a product's screen."""
    places = [(40, 40, 34), (150, 26, 24), (245, 60, 30), (95, 115, 24), (195, 140, 34), (35, 190, 28), (130, 220, 30), (250, 225, 24)]
    return svg(290, 265, ''.join(mark(k, x, y, s, NAVY, 1.5) for k, (x, y, s) in zip(TOPICS[topic], places)))


os.makedirs(OUT, exist_ok=True)
for number, name in enumerate(TOPICS):
    for file, content in {f'header-{name}': header(name, number), f'strip-{name}-1': strip(name, 0), f'strip-{name}-2': strip(name, 1), f'tile-{name}': tile(name)}.items():
        with open(f'{OUT}{file}.svg', 'w', encoding='utf-8') as handle:
            handle.write(content)
