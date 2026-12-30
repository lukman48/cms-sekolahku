#!/usr/bin/env python3
"""Buat paket rilis tema yang belum dipaketkan, mengikuti pola cendekia/pelita:

- <root>/<slug>.zip : wrapper "views/" (app/Views/themes/<slug>) + "public/"
  (public/themes/<slug>) — dipasar ke ThemeInstaller.
- themes/install_<slug>.php : installer dari template install_cendekia.php.

Pemakaian: python3 tools/themes/package-themes.py
Aman di-rerun: zip/installer yang sudah ada dilewati.
"""
from __future__ import annotations

import json
import zipfile
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
VIEWS = ROOT / "app" / "Views" / "themes"
PUBLIC = ROOT / "public" / "themes"
INSTALLERS = ROOT / "themes"
TEMPLATE = INSTALLERS / "install_cendekia.php"


def title_of(slug: str) -> str:
    tj = json.loads((VIEWS / slug / "theme.json").read_text())
    return tj.get("title", slug.title())


def build_zip(slug: str) -> tuple[Path, int]:
    zp = ROOT / f"{slug}.zip"
    count = 0
    with zipfile.ZipFile(zp, "w", zipfile.ZIP_DEFLATED) as zf:
        for base, prefix in ((VIEWS / slug, "views"), (PUBLIC / slug, "public")):
            for f in sorted(base.rglob("*")):
                if f.is_dir() or f.name == ".DS_Store":
                    continue
                zf.write(f, f"{slug}/{prefix}/{f.relative_to(base)}")
                count += 1
    return zp, count


def build_installer(slug: str) -> Path:
    ip = INSTALLERS / f"install_{slug}.php"
    tpl = TEMPLATE.read_text()
    # 'Cendekia' (komentar) dulu, baru 'cendekia' (slug/path).
    out = tpl.replace("Cendekia", title_of(slug)).replace("cendekia", slug)
    ip.write_text(out)
    return ip


def main() -> None:
    slugs = [d.name for d in sorted(VIEWS.iterdir()) if d.is_dir()]
    made_z: list[str] = []
    made_i: list[str] = []
    for slug in slugs:
        if not (ROOT / f"{slug}.zip").exists():
            _, n = build_zip(slug)
            made_z.append(f"{slug}.zip ({n} file)")
        if not (INSTALLERS / f"install_{slug}.php").exists():
            build_installer(slug)
            made_i.append(slug)
    print("zip dibuat:")
    for m in made_z:
        print(" -", m)
    print("installer dibuat:")
    for m in made_i:
        print(" -", m)
    print(f"total: {len(made_z)} zip, {len(made_i)} installer")


if __name__ == "__main__":
    main()