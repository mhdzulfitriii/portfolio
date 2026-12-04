#!/usr/bin/env python3
"""
Portfolio Image Compiler Service

Scans an asset directory (default: asset/) and compiles any raster image that
exceeds the configured maximum file size (default: 10 MB) in-place while:
  - Preserving exact filenames and extensions (safe for JSON datasets & Linux/GitHub Pages)
  - Preserving EXIF orientation (exif_transpose) and embedded ICC color profiles
  - Maximizing visual fidelity (progressive JPEG / optimized PNG / WebP) within the size budget
  - Writing atomically via temporary files and verifying every output before replacing
"""

from __future__ import annotations

import argparse
import io
import json
import os
import shutil
import sys
import tempfile
from dataclasses import dataclass, asdict
from pathlib import Path
from typing import Iterable

from PIL import Image, ImageOps

SUPPORTED_EXTENSIONS = {".jpg", ".jpeg", ".png", ".webp", ".bmp", ".tif", ".tiff"}
DEFAULT_MAX_MB = 10.0


@dataclass
class CompileResult:
    path: str
    status: str  # "compiled" | "skipped" | "dry_run" | "error"
    original_bytes: int
    compiled_bytes: int
    original_dimensions: tuple[int, int] | None = None
    compiled_dimensions: tuple[int, int] | None = None
    quality: int | None = None
    note: str = ""


def format_mb(num_bytes: int) -> str:
    return f"{num_bytes / (1024 * 1024):.2f} MB"


def encode_jpeg_bytes(im: Image.Image, quality: int, icc_profile: bytes | None) -> bytes:
    buf = io.BytesIO()
    rgb = im.convert("RGB") if im.mode != "RGB" else im
    save_kwargs: dict = {
        "format": "JPEG",
        "quality": quality,
        "optimize": True,
        "progressive": True,
        "subsampling": 0 if quality >= 90 else 1,
    }
    if icc_profile:
        save_kwargs["icc_profile"] = icc_profile
    rgb.save(buf, **save_kwargs)
    return buf.getvalue()


def encode_webp_bytes(im: Image.Image, quality: int, icc_profile: bytes | None) -> bytes:
    buf = io.BytesIO()
    save_kwargs: dict = {
        "format": "WEBP",
        "quality": quality,
        "method": 6,
    }
    if icc_profile:
        save_kwargs["icc_profile"] = icc_profile
    im.save(buf, **save_kwargs)
    return buf.getvalue()


def encode_png_bytes(im: Image.Image, icc_profile: bytes | None) -> bytes:
    buf = io.BytesIO()
    save_kwargs: dict = {
        "format": "PNG",
        "optimize": True,
        "compress_level": 9,
    }
    if icc_profile:
        save_kwargs["icc_profile"] = icc_profile
    im.save(buf, **save_kwargs)
    return buf.getvalue()


def compile_jpeg_to_budget(
    im: Image.Image, max_bytes: int, icc_profile: bytes | None
) -> tuple[bytes, tuple[int, int], int]:
    """Find the highest-quality JPEG representation that fits strictly under max_bytes."""
    scale_factors = [1.0, 0.9, 0.8, 0.72, 0.64, 0.55, 0.46, 0.38, 0.3]
    qualities = [92, 88, 85, 82, 78, 74, 70]

    orig_w, orig_h = im.size

    for scale in scale_factors:
        if scale < 1.0:
            new_w = max(1, int(round(orig_w * scale)))
            new_h = max(1, int(round(orig_h * scale)))
            candidate = im.resize((new_w, new_h), Image.Resampling.LANCZOS)
        else:
            candidate = im

        # Quick check at the lowest acceptable quality for this scale
        lowest_data = encode_jpeg_bytes(candidate, qualities[-1], icc_profile)
        if len(lowest_data) > max_bytes:
            continue

        # Try from highest quality downward to maximize photographic fidelity
        for q in qualities:
            data = encode_jpeg_bytes(candidate, q, icc_profile)
            if len(data) <= max_bytes:
                return data, candidate.size, q

        return lowest_data, candidate.size, qualities[-1]

    # Final fallback for extreme images
    candidate = im.copy()
    candidate.thumbnail((2400, 2400), Image.Resampling.LANCZOS)
    data = encode_jpeg_bytes(candidate, 68, icc_profile)
    return data, candidate.size, 68


def compile_webp_to_budget(
    im: Image.Image, max_bytes: int, icc_profile: bytes | None
) -> tuple[bytes, tuple[int, int], int]:
    scale_factors = [1.0, 0.9, 0.8, 0.7, 0.6, 0.5]
    qualities = [92, 88, 84, 80, 75, 70]
    orig_w, orig_h = im.size

    for scale in scale_factors:
        candidate = (
            im
            if scale == 1.0
            else im.resize(
                (max(1, int(round(orig_w * scale))), max(1, int(round(orig_h * scale)))),
                Image.Resampling.LANCZOS,
            )
        )
        for q in qualities:
            data = encode_webp_bytes(candidate, q, icc_profile)
            if len(data) <= max_bytes:
                return data, candidate.size, q

    candidate = im.copy()
    candidate.thumbnail((2400, 2400), Image.Resampling.LANCZOS)
    data = encode_webp_bytes(candidate, 68, icc_profile)
    return data, candidate.size, 68


def compile_png_to_budget(
    im: Image.Image, max_bytes: int, icc_profile: bytes | None
) -> tuple[bytes, tuple[int, int], int | None]:
    scale_factors = [1.0, 0.9, 0.8, 0.7, 0.6, 0.5, 0.4, 0.3]
    orig_w, orig_h = im.size

    for scale in scale_factors:
        candidate = (
            im
            if scale == 1.0
            else im.resize(
                (max(1, int(round(orig_w * scale))), max(1, int(round(orig_h * scale)))),
                Image.Resampling.LANCZOS,
            )
        )
        data = encode_png_bytes(candidate, icc_profile)
        if len(data) <= max_bytes:
            return data, candidate.size, None

    # Quantized PNG fallback while preserving transparency
    candidate = im.copy()
    candidate.thumbnail((2400, 2400), Image.Resampling.LANCZOS)
    quantized = candidate.convert("P", palette=Image.Palette.ADAPTIVE, colors=256)
    data = encode_png_bytes(quantized, icc_profile)
    return data, candidate.size, None


def atomic_replace(target_path: Path, payload: bytes) -> None:
    """Write payload to a sibling temp file, verify readability, then atomically replace target."""
    fd, tmp_name = tempfile.mkstemp(prefix=".compile_", suffix=target_path.suffix, dir=str(target_path.parent))
    tmp_path = Path(tmp_name)
    try:
        with os.fdopen(fd, "wb") as f:
            f.write(payload)
        # Verify the compiled image is valid and decodable
        with Image.open(tmp_path) as verify_im:
            verify_im.verify()
        os.replace(tmp_path, target_path)
    except Exception:
        if tmp_path.exists():
            tmp_path.unlink(missing_ok=True)
        raise


def compile_single_image(
    file_path: Path,
    repo_root: Path,
    max_bytes: int,
    *,
    dry_run: bool = False,
    force: bool = False,
    backup_dir: Path | None = None,
) -> CompileResult:
    rel_path = file_path.relative_to(repo_root).as_posix()
    orig_size = file_path.stat().st_size

    if orig_size <= max_bytes and not force:
        return CompileResult(
            path=rel_path,
            status="skipped",
            original_bytes=orig_size,
            compiled_bytes=orig_size,
            note="Already within size limit",
        )

    if dry_run:
        return CompileResult(
            path=rel_path,
            status="dry_run",
            original_bytes=orig_size,
            compiled_bytes=orig_size,
            note=f"Exceeds {format_mb(max_bytes)} limit (would compile)",
        )

    try:
        with Image.open(file_path) as raw_im:
            icc_profile = raw_im.info.get("icc_profile")
            actual_format = (raw_im.format or "").upper()
            transposed = ImageOps.exif_transpose(raw_im)
            orig_dims = transposed.size

            ext = file_path.suffix.lower()
            # Respect real file format if a .png file actually contains JPEG data, or match extension
            if ext in {".jpg", ".jpeg"} or actual_format == "JPEG":
                payload, new_dims, quality = compile_jpeg_to_budget(transposed, max_bytes, icc_profile)
            elif ext == ".webp" or actual_format == "WEBP":
                payload, new_dims, quality = compile_webp_to_budget(transposed, max_bytes, icc_profile)
            elif ext == ".png":
                payload, new_dims, quality = compile_png_to_budget(transposed, max_bytes, icc_profile)
            else:
                # BMP/TIFF fallback: optimize in native format or PNG-compressed TIFF/JPEG
                payload, new_dims, quality = compile_jpeg_to_budget(transposed, max_bytes, icc_profile)

        if len(payload) > max_bytes:
            return CompileResult(
                path=rel_path,
                status="error",
                original_bytes=orig_size,
                compiled_bytes=len(payload),
                original_dimensions=orig_dims,
                compiled_dimensions=new_dims,
                quality=quality,
                note=f"Compiled output ({format_mb(len(payload))}) still exceeded limit",
            )

        if backup_dir is not None:
            dest_backup = backup_dir / rel_path
            dest_backup.parent.mkdir(parents=True, exist_ok=True)
            if not dest_backup.exists():
                shutil.copy2(file_path, dest_backup)

        atomic_replace(file_path, payload)

        return CompileResult(
            path=rel_path,
            status="compiled",
            original_bytes=orig_size,
            compiled_bytes=len(payload),
            original_dimensions=orig_dims,
            compiled_dimensions=new_dims,
            quality=quality,
            note=f"Reduced from {format_mb(orig_size)} to {format_mb(len(payload))}",
        )
    except Exception as exc:
        return CompileResult(
            path=rel_path,
            status="error",
            original_bytes=orig_size,
            compiled_bytes=orig_size,
            note=str(exc),
        )


def iter_raster_images(root: Path) -> Iterable[Path]:
    for path in sorted(root.rglob("*")):
        if path.is_file() and path.suffix.lower() in SUPPORTED_EXTENSIONS:
            yield path


def parse_args(argv: list[str] | None = None) -> argparse.Namespace:
    default_repo = Path(__file__).resolve().parent.parent
    parser = argparse.ArgumentParser(
        description="Compile portfolio images so every image is strictly at or below max-mb (default: 10 MB)."
    )
    parser.add_argument(
        "--target",
        type=Path,
        default=default_repo / "asset",
        help="Directory (or single image file) to compile. Default: <repo>/asset",
    )
    parser.add_argument(
        "--max-mb",
        type=float,
        default=DEFAULT_MAX_MB,
        help="Maximum allowed size per image in megabytes (default: 10.0).",
    )
    parser.add_argument(
        "--dry-run",
        action="store_true",
        help="Report images exceeding the limit without modifying any files.",
    )
    parser.add_argument(
        "--force",
        action="store_true",
        help="Re-compile images even if they are already within the size limit.",
    )
    parser.add_argument(
        "--backup-dir",
        type=Path,
        default=None,
        help="Optional directory to store original copies before compiling.",
    )
    parser.add_argument(
        "--json",
        action="store_true",
        dest="json_output",
        help="Emit machine-readable JSON report.",
    )
    return parser.parse_args(argv)


def main(argv: list[str] | None = None) -> int:
    args = parse_args(argv)
    if args.max_mb <= 0:
        print("Error: --max-mb must be greater than 0.", file=sys.stderr)
        return 2

    repo_root = Path(__file__).resolve().parent.parent
    target = args.target.resolve()
    if not target.exists():
        print(f"Error: target path does not exist: {target}", file=sys.stderr)
        return 2

    # Leave a tiny 16 KB safety buffer below exact MiB cap so OS / Git / HTTP limits never trip
    max_bytes = max(1024, int(args.max_mb * 1024 * 1024) - 16384)
    backup_dir = args.backup_dir.resolve() if args.backup_dir else None

    files = [target] if target.is_file() else list(iter_raster_images(target))
    results: list[CompileResult] = []

    for f in files:
        res = compile_single_image(
            f,
            repo_root if target.is_relative_to(repo_root) else target.parent,
            max_bytes,
            dry_run=args.dry_run,
            force=args.force,
            backup_dir=backup_dir,
        )
        results.append(res)

    compiled = [r for r in results if r.status == "compiled"]
    dry_hits = [r for r in results if r.status == "dry_run"]
    skipped = [r for r in results if r.status == "skipped"]
    errors = [r for r in results if r.status == "error"]

    total_before = sum(r.original_bytes for r in compiled)
    total_after = sum(r.compiled_bytes for r in compiled)
    saved_bytes = max(0, total_before - total_after)

    if args.json_output:
        payload = {
            "max_mb": args.max_mb,
            "scanned": len(results),
            "compiled": len(compiled),
            "skipped": len(skipped),
            "dry_run_matches": len(dry_hits),
            "errors": len(errors),
            "saved_bytes": saved_bytes,
            "results": [asdict(r) for r in results if r.status != "skipped"],
        }
        print(json.dumps(payload, indent=2))
    else:
        print(f"Image Compiler Service (max {args.max_mb:.2f} MB per image)")
        print(f"Scanned {len(results)} raster image(s) in {target}")
        for r in compiled:
            dims = (
                f"{r.original_dimensions[0]}x{r.original_dimensions[1]} -> {r.compiled_dimensions[0]}x{r.compiled_dimensions[1]}"
                if r.original_dimensions and r.compiled_dimensions
                else ""
            )
            q_label = f" q={r.quality}" if r.quality is not None else ""
            print(f"  [COMPILED] {r.path}: {format_mb(r.original_bytes)} -> {format_mb(r.compiled_bytes)} ({dims}{q_label})")
        for r in dry_hits:
            print(f"  [OVER]     {r.path}: {format_mb(r.original_bytes)}")
        for r in errors:
            print(f"  [ERROR]    {r.path}: {r.note}", file=sys.stderr)

        if compiled:
            print(
                f"Done: compiled {len(compiled)} image(s), skipped {len(skipped)}, "
                f"saved {format_mb(saved_bytes)} total."
            )
        elif dry_hits:
            print(f"Dry run: {len(dry_hits)} image(s) exceed {args.max_mb:.2f} MB (skipped {len(skipped)}).")
        else:
            print(f"All {len(skipped)} image(s) are already <= {args.max_mb:.2f} MB.")

    return 1 if errors else 0


if __name__ == "__main__":
    raise SystemExit(main())
