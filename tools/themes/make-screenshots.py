#!/usr/bin/env python3
"""Buat screenshot.png (800x450) untuk tema yang belum punya — gaya wireframe
kartu homepage seperti screenshot cendekia, dengan palet warna asli tiap tema.

Pemakaian: python3 tools/themes/make-screenshots.py
Aman di-rerun: tema yang sudah punya screenshot.png dilewati.
"""
from __future__ import annotations

import json
import re
from pathlib import Path
from PIL import Image, ImageDraw, ImageFont

ROOT = Path(__file__).resolve().parents[2]
VIEWS = ROOT / "app" / "Views" / "themes"
PUBLIC = ROOT / "public" / "themes"

# Palet tema rakitan tangan (dari CSS :root masing-masing).
HANDMADE = {
    "cakrawala": ("#1550b8", "#ffc60b"),
    "lentera": ("#15803d", "#facc15"),
    "nusantara": ("#17356b", "#d22630"),
}

FONT_BOLD = "/System/Library/Fonts/Supplemental/Arial Bold.ttf"
FONT_REG = "/System/Library/Fonts/Supplemental/Arial.ttf"


def hex2rgb(h: str) -> tuple[int, int, int]:
    h = h.lstrip("#")
    return tuple(int(h[i : i + 2], 16) for i in (0, 2, 4))


def darken(rgb: tuple[int, int, int], f: float = 0.35) -> tuple[int, int, int]:
    return tuple(int(c * (1 - f)) for c in rgb)


def mix(rgb: tuple[int, int, int], other: tuple[int, int, int], t: float):
    return tuple(int(a + (b - a) * t) for a, b in zip(rgb, other))


def specs_from_generator() -> dict[str, dict]:
    """Ambil SPECS (title/inspire/primary/accent) dari generate-themes.py."""
    gen = ROOT / "tools" / "themes" / "generate-themes.py"
    ns: dict = {"__file__": str(gen), "__name__": "generate_themes"}
    exec(compile(gen.read_text(), "generate-themes.py", "exec"), ns)  # main() ter-guard
    out = {}
    for d in ns["SPECS"]:
        out[d["slug"]] = {
            "title": d["title"],
            "inspire": d["inspire"],
            "primary": d["primary"],
            "accent": d["accent"],
        }
    return out


def caption_for(slug: str, spec: dict | None) -> str:
    tj = json.loads((VIEWS / slug / "theme.json").read_text())
    title = tj.get("title", slug.title())
    if spec:
        # "Divi (WordPress — visual builder)" -> "Divi"
        short = re.split(r" \(| — |, ", spec["inspire"])[0].strip()
        return f"{title.upper()} — tema {short}-style untuk CMS Sekolahku."
    return f"{title.upper()} — tema asli CMS Sekolahku."


def draw_card(slug: str, primary_hex: str, accent_hex: str, caption: str) -> Image.Image:
    W, H = 800, 450
    img = Image.new("RGB", (W, H), "#ffffff")
    d = ImageDraw.Draw(img)
    p = hex2rgb(primary_hex)
    a = hex2rgb(accent_hex)

    # ---- header ----
    d.rounded_rectangle([24, 15, 58, 49], radius=8, fill=p)
    d.ellipse([45, 12, 59, 26], fill=a)
    d.rectangle([70, 20, 190, 30], fill="#1c2740")
    d.rectangle([70, 36, 150, 42], fill="#9ca3af")
    for x in (560, 610, 660, 710):
        d.rounded_rectangle([x, 24, x + 42, 38], radius=6, fill="#e5e7eb")

    # ---- hero ----
    d.rectangle([0, 64, W, 250], fill=p)
    d.rectangle([32, 96, 312, 112], fill="#ffffff")
    d.rectangle([32, 122, 232, 132], fill=mix(p, (255, 255, 255), 0.55))
    d.rounded_rectangle([32, 150, 142, 176], radius=13, fill=a)
    d.rounded_rectangle([520, 90, 760, 220], radius=10, fill=darken(p))
    d.ellipse([732, 100, 752, 120], fill=a)

    # ---- tiga kartu ----
    d.rectangle([0, 250, W, 410], fill="#f3f4f6")
    for i, cx in enumerate((32, 288, 544)):
        d.rounded_rectangle([cx, 272, cx + 224, 398], radius=8, fill="#ffffff")
        d.rounded_rectangle([cx, 272, cx + 224, 316], radius=8, fill=p)
        d.rectangle([cx, 300, cx + 224, 316], fill=p)
        d.rectangle([cx + 14, 330, cx + 150, 339], fill="#1c2740")
        d.rectangle([cx + 14, 349, cx + 190, 355], fill="#d1d5db")
        d.rectangle([cx + 14, 361, cx + 170, 367], fill="#d1d5db")
        d.rounded_rectangle(
            [cx + 14, 376, cx + 84, 392], radius=8,
            fill=a if i == 0 else "#e5e7eb",
        )

    # ---- caption + palet ----
    d.ellipse([24, 425, 34, 435], fill=p)
    d.ellipse([40, 425, 50, 435], fill=a)
    font = ImageFont.truetype(FONT_BOLD, 13)
    d.text((58, 423), caption, font=font, fill="#1c2740")
    return img


def main() -> None:
    specs = specs_from_generator()
    made = []
    for vd in sorted(VIEWS.iterdir()):
        if not vd.is_dir():
            continue
        slug = vd.name
        shot = PUBLIC / slug / "screenshot.png"
        if shot.exists():
            continue
        if slug in HANDMADE:
            primary, accent = HANDMADE[slug]
        elif slug in specs:
            primary, accent = specs[slug]["primary"], specs[slug]["accent"]
        else:
            print(f"  SKIP {slug}: palet tidak dikenal")
            continue
        draw_card(slug, primary, accent, caption_for(slug, specs.get(slug))).save(shot)
        made.append(slug)
    for s in made:
        print(" -", s)
    print(f"total dibuat: {len(made)}")


if __name__ == "__main__":
    main()