#!/usr/bin/env python3
"""
GoCPNS Corpus Catalog Extractor & Auditor.

Scans every single file in /mnt/D/CPNS (excluding gocpns/), detects true file
types via magic bytes, identifies exact SHA-256 duplicates, corrupt files,
dangerous executables, and non-content promo flyers, extracts text excerpts in
parallel, classifies every kept resource into GoCPNS categories and formats,
and outputs:
  - database/data/library_resources.json
  - docs/corpus-audit.md
"""

from __future__ import annotations

import collections
import concurrent.futures
import hashlib
import json
import os
import re
import subprocess
import sys
import time
import unicodedata
import xml.etree.ElementTree as ET
import zipfile
from pathlib import Path
from typing import Any

SOURCE_ROOT = Path("/mnt/D/CPNS")
PROJECT_ROOT = SOURCE_ROOT / "gocpns"
OUTPUT_JSON = PROJECT_ROOT / "database" / "data" / "library_resources.json"
OUTPUT_AUDIT = PROJECT_ROOT / "docs" / "corpus-audit.md"

EXTRACT_TIMEOUT_SECONDS = 2.0
MAX_EXCERPT_CHARS = 700
MAX_WORKERS = min(16, (os.cpu_count() or 4))

# Known non-educational promotional flyers / QR spam images verified by inspection
PROMO_EXCLUDED_FILENAMES = {
    "PROMO TRYOUT ALFAIZ (KODE = MHFPHY).jpg": "Gambar promosi kode voucher bimbel tanpa materi belajar CPNS",
    "Salinan Ikuti Saluran WhatsApp [SCAN QR].png": "Gambar ajakan scan QR saluran WhatsApp tanpa materi belajar CPNS",
    "Saluran Update Info Cpns.jpg": "Gambar promosi tautan saluran informasi tanpa materi belajar CPNS",
}

# Custom clean titles for cryptic filenames verified by direct inspection
CUSTOM_TITLES = {
    "-.png": "Nilai Ambang Batas Kebutuhan Khusus SKD CPNS (Kepmenpan RB)",
    "Perekaman standar 1.mp3": "Rekaman Audio Belajar Materi CPNS (Bagian 1)",
    "A8986B8E-5001-4D9C-A7B3-ED0C458D199F.jpeg": "Catatan Ringkas Persiapan CPNS (Gambar)",
}


def sanitize_text(text: str) -> str:
    """Clean control chars, collapse whitespace, and eliminate em/en dashes."""
    if not text:
        return ""
    text = text.replace("\u2014", " - ").replace("\u2013", " - ").replace("\u2212", "-")
    text = text.replace("\x00", " ").replace("\r", " ").replace("\n", " ").replace("\t", " ")
    text = re.sub(r"[\x01-\x1f\x7f-\x9f]", " ", text)
    text = re.sub(r"\s+", " ", text).strip()
    return text


def slugify(text: str, max_len: int = 120) -> str:
    text = unicodedata.normalize("NFKD", text).encode("ascii", "ignore").decode("ascii")
    text = text.lower()
    text = re.sub(r"[^a-z0-9]+", "-", text).strip("-")
    if not text:
        text = "arsip-cpns"
    return text[:max_len].rstrip("-") or "arsip-cpns"


def make_clean_title(filename: str) -> str:
    if filename in CUSTOM_TITLES:
        return CUSTOM_TITLES[filename]

    stem = filename
    # Remove known extensions (including double extensions like .PDF.pdf or .pdf_)
    stem = re.sub(
        r"(\.(pdf_|docx_|pdf|docx|doc|pptx|ppt|xlsx|xls|mp4|mkv|mp3|jpg|jpeg|png|txt|rtf|rar|zip|enc))+$",
        "",
        stem,
        flags=re.IGNORECASE,
    )
    # Replace URL-encoded spaces and underscores
    stem = stem.replace("_20", " ").replace("%20", " ")
    stem = re.sub(r"[_]+", " ", stem)
    # Normalize leading punctuation or numbering clutter
    stem = re.sub(r"^[\-\s]+", "", stem)
    stem = sanitize_text(stem)
    if not stem:
        stem = filename
    # Trim excessively long titles cleanly
    if len(stem) > 160:
        stem = stem[:157].rstrip() + "..."
    return stem


def detect_magic_type(filepath: Path, header: bytes) -> dict[str, Any]:
    """
    Detect true file type from magic bytes (and extension disambiguation for ZIP/OLE).
    Returns dict with keys: format_type, mime_type, excluded_reason (or None), kind.
    """
    ext = filepath.suffix.lower()
    name_lower = filepath.name.lower()

    # Check exact empty or all-null header (verify full file if header is all zeros)
    if len(header) == 0:
        return {
            "format_type": None,
            "mime_type": "application/octet-stream",
            "excluded_reason": "Berkas kosong (0 byte)",
            "kind": "empty",
        }

    if header.strip(b"\x00") == b"":
        # Inspect full file to confirm completely zero-filled / corrupt
        with open(filepath, "rb") as fp:
            is_all_zero = True
            while True:
                chunk = fp.read(262144)
                if not chunk:
                    break
                if chunk.strip(b"\x00"):
                    is_all_zero = False
                    break
        if is_all_zero:
            return {
                "format_type": None,
                "mime_type": "application/octet-stream",
                "excluded_reason": "Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka)",
                "kind": "corrupt_null",
            }

    # Dangerous Windows PE executable (.exe)
    if header.startswith(b"MZ") or ext == ".exe":
        return {
            "format_type": None,
            "mime_type": "application/vnd.microsoft.portable-executable",
            "excluded_reason": "Berkas eksekusi berbahaya (.exe / Windows PE binary) diblokir demi keamanan",
            "kind": "executable_exe",
        }

    # Untrusted Android APK binary
    if ext == ".apk":
        return {
            "format_type": None,
            "mime_type": "application/vnd.android.package-archive",
            "excluded_reason": "Berkas paket aplikasi Android (.apk) pihak ketiga tidak terverifikasi diblokir demi keamanan",
            "kind": "executable_apk",
        }

    # Known promotional flyers without study material
    if filepath.name in PROMO_EXCLUDED_FILENAMES:
        return {
            "format_type": None,
            "mime_type": "image/jpeg",
            "excluded_reason": PROMO_EXCLUDED_FILENAMES[filepath.name],
            "kind": "promo_junk",
        }

    # PDF (handles .pdf, .pdf_, and .id files like Analitica.id cheat sheets)
    if b"%PDF" in header[:32]:
        return {
            "format_type": "pdf",
            "mime_type": "application/pdf",
            "excluded_reason": None,
            "kind": "pdf",
        }

    # MP4 / ISO Base Media
    if b"ftyp" in header[:32]:
        return {
            "format_type": "video",
            "mime_type": "video/mp4",
            "excluded_reason": None,
            "kind": "mp4",
        }

    # MKV / WebM (EBML)
    if header.startswith(b"\x1a\x45\xdf\xa3"):
        return {
            "format_type": "video",
            "mime_type": "video/x-matroska",
            "excluded_reason": None,
            "kind": "mkv",
        }

    # Images
    if header.startswith(b"\xff\xd8\xff"):
        return {
            "format_type": "image",
            "mime_type": "image/jpeg",
            "excluded_reason": None,
            "kind": "jpeg",
        }
    if header.startswith(b"\x89PNG\r\n\x1a\n"):
        return {
            "format_type": "image",
            "mime_type": "image/png",
            "excluded_reason": None,
            "kind": "png",
        }
    if header.startswith(b"RIFF") and header[8:12] == b"WEBP":
        return {
            "format_type": "image",
            "mime_type": "image/webp",
            "excluded_reason": None,
            "kind": "webp",
        }

    # Audio MP3 (including .enc file that actually has ID3 MP3 header)
    if header.startswith(b"ID3") or header[:2] in (b"\xff\xfb", b"\xff\xf3", b"\xff\xf2"):
        return {
            "format_type": "video",  # Grouped under media/video streamable format for GoCPNS library filter compatibility
            "mime_type": "audio/mpeg",
            "excluded_reason": None,
            "kind": "mp3",
        }

    # RAR archive
    if header.startswith(b"Rar!\x1a\x07"):
        return {
            "format_type": "archive",
            "mime_type": "application/vnd.rar",
            "excluded_reason": None,
            "kind": "rar",
        }

    # RTF document
    if header.startswith(b"{\\rtf"):
        return {
            "format_type": "document",
            "mime_type": "application/rtf",
            "excluded_reason": None,
            "kind": "rtf",
        }

    # ZIP-based containers (DOCX, DOCX_, PPTX, XLSX, ZIP)
    if header.startswith(b"PK\x03\x04"):
        if ext in (".docx", ".docx_"):
            return {
                "format_type": "document",
                "mime_type": "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
                "excluded_reason": None,
                "kind": "docx",
            }
        if ext == ".pptx":
            return {
                "format_type": "slide",
                "mime_type": "application/vnd.openxmlformats-officedocument.presentationml.presentation",
                "excluded_reason": None,
                "kind": "pptx",
            }
        if ext == ".xlsx":
            return {
                "format_type": "spreadsheet",
                "mime_type": "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
                "excluded_reason": None,
                "kind": "xlsx",
            }
        # Inspect ZIP members if extension is generic
        try:
            with zipfile.ZipFile(filepath, "r") as zf:
                names = set(zf.namelist())
                if "word/document.xml" in names:
                    return {
                        "format_type": "document",
                        "mime_type": "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
                        "excluded_reason": None,
                        "kind": "docx",
                    }
                if any(n.startswith("ppt/slides/") for n in names):
                    return {
                        "format_type": "slide",
                        "mime_type": "application/vnd.openxmlformats-officedocument.presentationml.presentation",
                        "excluded_reason": None,
                        "kind": "pptx",
                    }
                if any(n.startswith("xl/") for n in names):
                    return {
                        "format_type": "spreadsheet",
                        "mime_type": "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
                        "excluded_reason": None,
                        "kind": "xlsx",
                    }
        except zipfile.BadZipFile:
            pass
        return {
            "format_type": "archive",
            "mime_type": "application/zip",
            "excluded_reason": None,
            "kind": "zip",
        }

    # Legacy Microsoft OLE Compound Document (.doc, .ppt, .xls)
    if header.startswith(b"\xd0\xcf\x11\xe0\xa1\xb1\x1a\xe1"):
        if ext == ".ppt":
            return {
                "format_type": "slide",
                "mime_type": "application/vnd.ms-powerpoint",
                "excluded_reason": None,
                "kind": "ppt",
            }
        if ext == ".xls":
            return {
                "format_type": "spreadsheet",
                "mime_type": "application/vnd.ms-excel",
                "excluded_reason": None,
                "kind": "xls",
            }
        return {
            "format_type": "document",
            "mime_type": "application/msword",
            "excluded_reason": None,
            "kind": "doc",
        }

    # Plain text (.txt)
    if ext == ".txt":
        return {
            "format_type": "document",
            "mime_type": "text/plain",
            "excluded_reason": None,
            "kind": "txt",
        }

    return {
        "format_type": None,
        "mime_type": "application/octet-stream",
        "excluded_reason": f"Format berkas tidak dikenali atau rusak (ekstensi {ext or 'tanpa ekstensi'})",
        "kind": "unknown",
    }


def extract_pdf_info_and_text(filepath: Path) -> tuple[str, int | None]:
    page_count: int | None = None
    excerpt = ""

    try:
        res_info = subprocess.run(
            ["pdfinfo", str(filepath)],
            capture_output=True,
            text=True,
            timeout=EXTRACT_TIMEOUT_SECONDS,
            errors="ignore",
        )
        if res_info.returncode == 0:
            m = re.search(r"^Pages:\s*(\d+)", res_info.stdout, flags=re.MULTILINE)
            if m:
                page_count = int(m.group(1))
    except Exception:
        pass

    try:
        res_txt = subprocess.run(
            ["pdftotext", "-f", "1", "-l", "3", "-nopgbrk", str(filepath), "-"],
            capture_output=True,
            text=True,
            timeout=EXTRACT_TIMEOUT_SECONDS,
            errors="ignore",
        )
        if res_txt.returncode == 0 and res_txt.stdout:
            excerpt = sanitize_text(res_txt.stdout)[:MAX_EXCERPT_CHARS]
    except Exception:
        pass

    return excerpt, page_count


def extract_ooxml_text(filepath: Path, kind: str) -> tuple[str, int | None]:
    texts: list[str] = []
    page_count: int | None = None
    try:
        with zipfile.ZipFile(filepath, "r") as zf:
            names = zf.namelist()
            if kind == "docx" and "word/document.xml" in names:
                xml_bytes = zf.read("word/document.xml")
                root = ET.fromstring(xml_bytes)
                for elem in root.iter():
                    if elem.tag.endswith("}t") and elem.text:
                        texts.append(elem.text)
                        if sum(len(t) for t in texts) > MAX_EXCERPT_CHARS * 2:
                            break
            elif kind == "pptx":
                slides = sorted(
                    [n for n in names if re.match(r"^ppt/slides/slide\d+\.xml$", n)],
                    key=lambda x: int(re.search(r"(\d+)", x).group(1)),
                )
                page_count = len(slides) if slides else None
                for sl in slides[:5]:
                    root = ET.fromstring(zf.read(sl))
                    for elem in root.iter():
                        if elem.tag.endswith("}t") and elem.text:
                            texts.append(elem.text)
                            if sum(len(t) for t in texts) > MAX_EXCERPT_CHARS * 2:
                                break
            elif kind == "xlsx":
                sheets = [n for n in names if re.match(r"^xl/worksheets/sheet\d+\.xml$", n)]
                page_count = len(sheets) if sheets else None
                if "xl/sharedStrings.xml" in names:
                    root = ET.fromstring(zf.read("xl/sharedStrings.xml"))
                    for elem in root.iter():
                        if elem.tag.endswith("}t") and elem.text:
                            texts.append(elem.text)
                            if sum(len(t) for t in texts) > MAX_EXCERPT_CHARS * 2:
                                break
    except Exception:
        pass

    return sanitize_text(" ".join(texts))[:MAX_EXCERPT_CHARS], page_count


def extract_rtf_text(filepath: Path) -> str:
    try:
        raw = filepath.read_bytes()[:65536].decode("latin-1", errors="ignore")
        # Strip RTF control groups and control words
        text = re.sub(r"\\'[0-9a-fA-F]{2}", " ", raw)
        text = re.sub(r"\\[a-zA-Z]+-?\d* ?", " ", text)
        text = re.sub(r"[{}]", " ", text)
        return sanitize_text(text)[:MAX_EXCERPT_CHARS]
    except Exception:
        return ""


def extract_txt_text(filepath: Path) -> str:
    try:
        raw = filepath.read_text(encoding="utf-8", errors="ignore")
        return sanitize_text(raw)[:MAX_EXCERPT_CHARS]
    except Exception:
        return ""


def extract_legacy_ole_text(filepath: Path) -> str:
    try:
        raw = filepath.read_bytes()[:262144]
        # Extract readable ASCII/Latin-1 sentences of length >= 12
        chunks = re.findall(rb"[A-Za-z0-9][A-Za-z0-9 ,.;:()/%?!-]{14,}", raw)
        filtered = [
            c.decode("latin-1", errors="ignore")
            for c in chunks
            if not any(
                noise in c.lower()
                for noise in (
                    b"microsoft",
                    b"root entry",
                    b"worddocument",
                    b"times new roman",
                    b"calibri",
                    b"normal.dot",
                    b"arial",
                    b"cambria",
                    b"powerpoint",
                    b"workbook",
                )
            )
        ]
        return sanitize_text(" ".join(filtered[:25]))[:MAX_EXCERPT_CHARS]
    except Exception:
        return ""


def extract_archive_listing(filepath: Path, kind: str) -> str:
    try:
        if kind == "zip":
            with zipfile.ZipFile(filepath, "r") as zf:
                names = [os.path.basename(n) for n in zf.namelist() if not n.endswith("/")][:15]
                if names:
                    return sanitize_text("Isi arsip ZIP: " + ", ".join(names))[:MAX_EXCERPT_CHARS]
        elif kind == "rar":
            res = subprocess.run(
                ["unrar", "lb", str(filepath)],
                capture_output=True,
                text=True,
                timeout=EXTRACT_TIMEOUT_SECONDS,
                errors="ignore",
            )
            if res.returncode == 0 and res.stdout:
                names = [os.path.basename(line.strip()) for line in res.stdout.splitlines() if line.strip()][:15]
                if names:
                    return sanitize_text("Isi arsip RAR: " + ", ".join(names))[:MAX_EXCERPT_CHARS]
    except Exception:
        pass
    return ""


def classify_category(filename: str, excerpt: str) -> str:
    """
    Classify every resource into one of:
    twk, tiu, tkp, skb, tryout, formasi_2026, regulasi, psikotes
    """
    fn = filename.lower()
    ex = (excerpt or "").lower()

    # 1. Exact special case verified by image inspection
    if filename == "-.png":
        return "regulasi"

    # 2. Formasi CPNS 2026 & Panduan Pendaftaran (avoid matching "informasi")
    has_formasi_word = bool(re.search(r"\bformasi\b", fn))
    is_skd_practice = bool(re.search(r"\b(twk|tiu|tkp|skb|tryout|try out|latihan soal|bank soal|prediksi|drilling)\b", fn))
    if has_formasi_word and not is_skd_practice:
        return "formasi_2026"
    if any(
        kw in fn
        for kw in (
            "tautan resmi cpns 2026",
            "cpns step by step",
            "info cpns 2026",
            "jadwal cpns 2026",
            "syarat cpns 2026",
            "sscasn 2026",
            "alokasi kebutuhan",
            "rincian kebutuhan",
            "formasi cpns",
            "formasi kemen",
            "pengadaan cpns 2026",
            "daftar instansi",
            "lowongan cpns",
        )
    ):
        return "formasi_2026"

    # 3. Psikotes & Wawancara / Kesamaptaan
    if any(
        kw in fn
        for kw in (
            "psikotes",
            "psikotest",
            "wartegg",
            "kraepelin",
            "pauli",
            "epps",
            "wawancara",
            "interview",
            "microteaching",
            "kesamaptaan",
            "tes potensi akademik",
            "tpa bappenas",
            "tpa oto",
            "tpa ",
            " tes iq",
            "tes koran",
        )
    ):
        return "psikotes"

    # 4. Pure Statutory / Regulatory documents (before TWK/SKB so raw UU/PP/Permenpan land in regulasi)
    is_practice_or_notes = any(
        kw in fn
        for kw in (
            "soal",
            "latihan",
            "tryout",
            "try out",
            "pembahasan",
            "rangkuman",
            "modul",
            "materi",
            "skb",
            "tkb",
            "twk",
            "tiu",
            "tkp",
            "ukom",
            "cheat sheet",
            "trik",
        )
    )
    if not is_practice_or_notes and (
        re.search(r"\b(uu|uuds|permenpan|permenpanrb|permenkes|permen|kepmen|perpres|perka|kmk|kbm)\b", fn)
        or re.search(r"^(uu\d|pp\s+no|pp\s+nomor|uud1945|uud_1945|uud\.pdf|20\d{2}permenpan)", fn)
        or any(
            kw in fn
            for kw in (
                "undang-undang",
                "undang undang",
                "peraturan pemerintah",
                "peraturan menteri",
                "keputusan menteri",
                "pengumuman-skd",
                "pengumuman ",
                "nawa cita",
                "ambang batas",
                "passing grade",
            )
        )
    ):
        return "regulasi"

    # 5. SKB (Seleksi Kompetensi Bidang & Profesi)
    if re.search(r"\b(skb|tkb|pppk|ukom|jabfung|prakom|pgsd|polsuspas|damkar)\b", fn) or any(
        kw in fn
        for kw in (
            "pranata komputer",
            "radiografer",
            "radiografi",
            "radiasi",
            "nuklir",
            "keperawatan",
            "perawat",
            "kebidanan",
            "bidan",
            "kedokteran",
            "dokter",
            "farmasi",
            "apoteker",
            "kesehatan masyarakat",
            "kesmas",
            "rekam medis",
            "sanitarian",
            "ahli gizi",
            "nutrisionis",
            "analis kesehatan",
            "medis",
            "klinis",
            "pedagogik",
            "guru ",
            "tenaga pendidik",
            "keguruan",
            "kejaksaan",
            "jaksa",
            "hukum pidana",
            "hukum perdata",
            "hukum tata",
            "hukum dan uu",
            "kemenkumham",
            "penjaga tahanan",
            "satpol",
            "statistisi",
            "auditor",
            "akuntansi",
            "perpajakan",
            "kearsipan",
            "arsiparis",
            "pustakawan",
            "penyuluh",
            "pertanian",
            "kehutanan",
            "perikanan",
            "kelautan",
            "peternakan",
            "teknik sipil",
            "arsitektur",
            "pupr",
            "perencana",
            "kebijakan publik",
            "administrasi publik",
            "administrasi negara",
            "hubungan internasional",
            "diplomat",
            "imigrasi",
            "bea cukai",
            "kemenkeu",
            "kemenag",
            "bpom",
            "bmkg",
            "bssn",
            "kemenhub",
            "kemenkes",
            "kemendikbud",
            "pemerintahan daerah",
            "keamanan informasi",
            "layanan teknologi informasi",
            "basis data",
            "jaringan komputer",
            "rekayasa perangkat",
            "pemrograman",
            "pai fr",
            "olahraga.jpg",
        )
    ):
        return "skb"

    # 6. TWK (Tes Wawasan Kebangsaan)
    if re.search(r"\btwk\b", fn) or any(
        kw in fn
        for kw in (
            "wawasan kebangsaan",
            "pancasila",
            "uud 1945",
            "uud ",
            "nkri",
            "bhinneka",
            "bhineka",
            "nasionalisme",
            "bela negara",
            "integritas",
            "pilar negara",
            "bahasa indonesia",
            "b.indonesia",
            "b indo",
            "bindo",
            "kata baku",
            "puebi",
            "eyd",
            "kalimat efektif",
            "wacana dan paragraf",
            "sejarah",
            "konstitusi",
            "amandemen",
            "sistem pemerintahan",
            "presidensial",
            "toleransi",
            "keberagaman",
            "organisasi pemuda",
            "sumpah pemuda",
            "proklamasi",
            "bpupki",
            "ppki",
            "tata negara",
            "kewarganegaraan",
            "otonomi daerah",
        )
    ):
        return "twk"

    # 7. TIU (Tes Intelegensi Umum)
    if re.search(r"\b(tiu|tiuq)\b", fn) or re.search(r"^tiu\d", fn) or any(
        kw in fn
        for kw in (
            "intelegensi",
            "inteligensi",
            "verbal",
            "analogi",
            "silogisme",
            "penalaran",
            "logika",
            "analitis",
            "numerik",
            "barisan",
            "deret",
            "aritmatika",
            "himpunan",
            "aljabar",
            "pecahan",
            "operasi bilangan",
            "rata-rata",
            "kecepatan",
            "jarak, waktu",
            "perbandingan",
            "peluang",
            "kombinasi",
            "permutasi",
            "figural",
            "spasial",
            "sinonim",
            "antonim",
            "berhitung",
            "matematika",
            "kuantitatif",
            "word clasification",
            "logical reasoning",
            "usmstan",
            "stan",
            "sbmptn",
        )
    ):
        return "tiu"

    # 8. TKP (Tes Karakteristik Pribadi)
    if re.search(r"\btkp\d*\b", fn) or any(
        kw in fn
        for kw in (
            "karakteristik pribadi",
            "pelayanan publik",
            "jejaring kerja",
            "sosial budaya",
            "teknologi informasi dan komunikasi",
            "teknologi komunikasi informasi",
            "soal tik",
            "profesionalisme",
            "anti radikalisme",
            "radikalisme",
            "antiradikalisme",
        )
    ):
        return "tkp"

    # 9. Tryout / SKD / Full Packs
    if any(
        kw in fn
        for kw in (
            "tryout",
            "try out",
            "simulasi",
            "skd",
            "tkd",
            "cat ",
            "paket soal",
            "prediksi",
            "kumpulan soal",
            "bank soal",
            "cheat sheet",
            "mind mapping",
            "sang tutor",
            "al faiz",
            "alfaiz",
            "panduan lolos",
            "panduan tes cpns",
            "latihan soal",
            "soal latihan",
            "field report",
            "drilling",
            "cpns",
        )
    ):
        return "tryout"

    # 10. Fallback classification from extracted text excerpt
    if ex:
        scores = {
            "twk": sum(len(re.findall(rf"\b{k}\b", ex)) for k in ("pancasila", "uud 1945", "bhinneka", "nkri", "bela negara", "nasionalisme", "integritas", "orde baru", "reformasi", "proklamasi")),
            "tiu": sum(len(re.findall(rf"\b{k}\b", ex)) for k in ("silogisme", "analogi", "deret", "pecahan", "perbandingan", "kecepatan", "peluang", "figural")),
            "tkp": sum(len(re.findall(rf"\b{k}\b", ex)) for k in ("pelayanan publik", "jejaring kerja", "sosial budaya", "profesionalisme", "radikalisme")),
            "skb": sum(len(re.findall(rf"\b{k}\b", ex)) for k in ("skb", "kompetensi bidang", "jabatan fungsional", "keperawatan", "pedagogik", "radiografer", "hukum pidana", "statistisi", "pranata humas", "promosi kesehatan", "cobit")),
            "regulasi": sum(len(re.findall(rf"\b{k}\b", ex)) for k in ("undang-undang", "peraturan pemerintah", "peraturan menteri", "pasal", "ayat")),
            "psikotes": sum(len(re.findall(rf"\b{k}\b", ex)) for k in ("psikotes", "wartegg", "wawancara", "kepribadian")),
            "formasi_2026": sum(len(re.findall(rf"\b{k}\b", ex)) for k in ("formasi", "sscasn", "alokasi kebutuhan", "cpns 2026")),
        }
        best_cat, best_val = max(scores.items(), key=lambda kv: kv[1])
        if best_val >= 2:
            return best_cat

    return "tryout"


def process_single_file(filepath_str: str) -> dict[str, Any]:
    filepath = Path(filepath_str)
    filename = filepath.name
    size = filepath.stat().st_size

    # Compute SHA-256 and read first 64 bytes
    h = hashlib.sha256()
    header = b""
    with open(filepath, "rb") as fp:
        first = fp.read(65536)
        header = first[:64]
        h.update(first)
        while True:
            chunk = fp.read(262144)
            if not chunk:
                break
            h.update(chunk)
    sha256_hash = h.hexdigest()

    magic = detect_magic_type(filepath, header)
    if magic["excluded_reason"]:
        return {
            "excluded": True,
            "original_filename": filename,
            "file_size_bytes": size,
            "sha256_hash": sha256_hash,
            "reason": magic["excluded_reason"],
            "kind": magic["kind"],
        }

    kind = magic["kind"]
    excerpt = ""
    page_count: int | None = None

    if kind == "pdf":
        excerpt, page_count = extract_pdf_info_and_text(filepath)
    elif kind in ("docx", "pptx", "xlsx"):
        excerpt, page_count = extract_ooxml_text(filepath, kind)
    elif kind == "rtf":
        excerpt = extract_rtf_text(filepath)
    elif kind == "txt":
        excerpt = extract_txt_text(filepath)
    elif kind in ("doc", "ppt", "xls"):
        excerpt = extract_legacy_ole_text(filepath)
    elif kind in ("zip", "rar"):
        excerpt = extract_archive_listing(filepath, kind)

    title = make_clean_title(filename)
    category_slug = classify_category(filename, excerpt)

    if not excerpt:
        # Provide informative, clean fallback excerpt for media/scanned PDFs/images
        format_labels = {
            "pdf": "Dokumen PDF materi dan latihan CPNS (format visual/scan)",
            "video": "Rekaman pembelajaran video atau audio pembahasan soal CPNS",
            "image": "Infografis ringkasan cepat atau lembar catatan visual CPNS",
            "document": "Dokumen teks materi dan kumpulan soal CPNS",
            "slide": "Slide presentasi materi persiapan CPNS",
            "spreadsheet": "Lembar kerja data dan perhitungan persiapan CPNS",
            "archive": "Arsip paket kumpulan materi dan simulasi CPNS",
        }
        base_desc = format_labels.get(magic["format_type"], "Sumber belajar CPNS")
        excerpt = sanitize_text(f"{base_desc}: {title}.")

    return {
        "excluded": False,
        "title": title,
        "original_filename": filename,
        "relative_path": filename,
        "category_slug": category_slug,
        "format_type": magic["format_type"],
        "mime_type": magic["mime_type"],
        "file_size_bytes": size,
        "sha256_hash": sha256_hash,
        "text_excerpt": excerpt,
        "page_count": page_count,
        "is_published": True,
    }


def write_audit_markdown(
    total_scanned: int,
    kept: list[dict[str, Any]],
    excluded: list[dict[str, Any]],
    elapsed: float,
) -> None:
    cat_counts = collections.Counter(item["category_slug"] for item in kept)
    fmt_counts = collections.Counter(item["format_type"] for item in kept)
    mime_counts = collections.Counter(item["mime_type"] for item in kept)
    excl_reason_counts = collections.Counter(item["reason"] for item in excluded)

    cat_labels = {
        "twk": "TWK (Tes Wawasan Kebangsaan)",
        "tiu": "TIU (Tes Intelegensi Umum)",
        "tkp": "TKP (Tes Karakteristik Pribadi)",
        "skb": "SKB (Seleksi Kompetensi Bidang)",
        "tryout": "Tryout, SKD, & Paket Lengkap",
        "formasi_2026": "Formasi & Panduan CPNS 2026",
        "regulasi": "Regulasi, UU, & Ambang Batas BKN",
        "psikotes": "Psikotes, Wawancara, & TPA",
    }

    total_bytes_kept = sum(item["file_size_bytes"] for item in kept)
    total_gb_kept = total_bytes_kept / (1024 ** 3)
    with_text = sum(1 for item in kept if not item["text_excerpt"].startswith(("Dokumen PDF materi", "Rekaman pembelajaran", "Infografis ringkasan", "Dokumen teks materi", "Slide presentasi", "Lembar kerja data", "Arsip paket")))

    lines: list[str] = [
        "# Audit Korpus Materi CPNS (`/mnt/D/CPNS`)",
        "",
        "Laporan ini merangkum hasil pemindaian penuh seluruh berkas sumber di `/mnt/D/CPNS` (di luar direktori proyek `gocpns/`) oleh skrip `scripts/extract_cpns_catalog.py`. Setiap berkas telah diverifikasi melalui *magic bytes*, hash SHA-256, dan klasifikasi kategori/format agar seluruh koleksi dapat dipertanggungjawabkan secara transparan.",
        "",
        "## Ringkasan Eksekutif",
        "",
        "| Metrik | Jumlah |",
        "| --- | ---: |",
        f"| Total berkas dipindai | {total_scanned:,} |",
        f"| Berkas valid diindeks ke `library_resources.json` | {len(kept):,} |",
        f"| Berkas dikecualikan (berbahaya, korup, duplikat, atau promo) | {len(excluded):,} |",
        f"| Verifikasi keseimbangan (`diindeks + dikecualikan`) | {len(kept) + len(excluded):,} |",
        f"| Total ukuran korpus terindeks | {total_gb_kept:.2f} GB |",
        f"| Berkas dengan cuplikan teks terekstrak langsung | {with_text:,} |",
        f"| Waktu eksekusi pemindaian | {elapsed:.1f} detik |",
        "",
        "## Distribusi per Kategori (`category_slug`)",
        "",
        "| Kategori | Slug | Jumlah Berkas |",
        "| --- | --- | ---: |",
    ]
    for slug in ("twk", "tiu", "tkp", "skb", "tryout", "formasi_2026", "regulasi", "psikotes"):
        lines.append(f"| {cat_labels[slug]} | `{slug}` | {cat_counts.get(slug, 0):,} |")

    lines.extend([
        "",
        "## Distribusi per Format (`format_type`)",
        "",
        "| Format | Jumlah Berkas |",
        "| --- | ---: |",
    ])
    for fmt, cnt in fmt_counts.most_common():
        lines.append(f"| `{fmt}` | {cnt:,} |")

    lines.extend([
        "",
        "## Distribusi MIME Type Terdeteksi via Magic Bytes",
        "",
        "| MIME Type | Jumlah Berkas |",
        "| --- | ---: |",
    ])
    for mime, cnt in mime_counts.most_common():
        lines.append(f"| `{mime}` | {cnt:,} |")

    lines.extend([
        "",
        "## Ringkasan Alasan Pengecualian",
        "",
        "| Alasan Pengecualian | Jumlah |",
        "| --- | ---: |",
    ])
    for reason, cnt in excl_reason_counts.most_common():
        lines.append(f"| {reason} | {cnt:,} |")

    lines.extend([
        "",
        f"## Daftar Lengkap Berkas yang Dikecualikan ({len(excluded)} Berkas)",
        "",
        "| No | Nama Berkas | Ukuran (Byte) | SHA-256 (12 Karakter) | Alasan Pengecualian |",
        "| ---: | --- | ---: | --- | --- |",
    ])
    for idx, item in enumerate(sorted(excluded, key=lambda x: x["original_filename"].lower()), start=1):
        safe_name = item["original_filename"].replace("|", "\\|")
        lines.append(
            f"| {idx} | `{safe_name}` | {item['file_size_bytes']:,} | `{item['sha256_hash'][:12]}` | {item['reason']} |"
        )

    lines.extend([
        "",
        "## Catatan Penanganan Ekstensi Khusus (Magic Bytes)",
        "",
        "- Berkas berekstensi `.id` (`04 - Cheat Sheet by Analitica.id`, `08 - Cheat Sheet by Analitica.id`) terdeteksi memiliki header `%PDF-1.3` sehingga diindeks sebagai `pdf` (`application/pdf`).",
        "- Berkas berekstensi `.pdf_` dan `.docx_` terdeteksi valid sebagai PDF dan DOCX sehingga tetap diindeks penuh dengan MIME type sebenarnya.",
        "- Beberapa berkas berekstensi `.png` (misalnya seri `CHEATSHEET TIU/TWK`) terdeteksi berformat `image/webp` atau `image/jpeg`, dan dicatat sesuai MIME type aktual agar peramban dapat merendernya dengan benar.",
        "- Berkas `Sembilan_Program_Prioritas_Nawa_Cita_...enc` terdeteksi berheader `ID3` (`audio/mpeg`) dan berkas `-.png` terverifikasi berisi halaman resmi Nilai Ambang Batas Kebutuhan Khusus Kepmenpan RB sehingga tetap dipertahankan dengan judul bersih.",
        "",
    ])

    OUTPUT_AUDIT.parent.mkdir(parents=True, exist_ok=True)
    OUTPUT_AUDIT.write_text("\n".join(lines), encoding="utf-8")


def main() -> int:
    t0 = time.time()
    all_files: list[Path] = []
    for entry in sorted(SOURCE_ROOT.iterdir(), key=lambda p: p.name.lower()):
        if entry.name == "gocpns" or entry.name.startswith("_"):
            continue
        if entry.is_file():
            all_files.append(entry)
        elif entry.is_dir():
            for sub in sorted(entry.rglob("*")):
                if sub.is_file():
                    all_files.append(sub)

    total_scanned = len(all_files)
    print(f"Scanning {total_scanned} files in {SOURCE_ROOT} using {MAX_WORKERS} workers...")

    results: list[dict[str, Any]] = []
    with concurrent.futures.ProcessPoolExecutor(max_workers=MAX_WORKERS) as executor:
        for res in executor.map(process_single_file, [str(p) for p in all_files], chunksize=16):
            results.append(res)

    kept_raw: list[dict[str, Any]] = []
    excluded: list[dict[str, Any]] = []

    # Separate immediately excluded vs candidate kept
    for res in results:
        if res["excluded"]:
            excluded.append(res)
        else:
            kept_raw.append(res)

    # Deduplicate by exact SHA-256 hash (keep shortest/cleanest canonical filename)
    seen_hashes: dict[str, str] = {}
    kept: list[dict[str, Any]] = []
    for item in sorted(kept_raw, key=lambda x: (len(x["original_filename"]), x["original_filename"].lower())):
        h = item["sha256_hash"]
        if h in seen_hashes:
            excluded.append({
                "excluded": True,
                "original_filename": item["original_filename"],
                "file_size_bytes": item["file_size_bytes"],
                "sha256_hash": h,
                "reason": f"Duplikat persis SHA-256 dari `{seen_hashes[h]}`",
                "kind": "duplicate_sha256",
            })
        else:
            seen_hashes[h] = item["original_filename"]
            kept.append(item)

    # Sort kept deterministically by category_slug then title and assign unique SEO slugs
    kept.sort(key=lambda x: (x["category_slug"], x["title"].lower(), x["original_filename"].lower()))
    used_slugs: set[str] = set()
    final_resources: list[dict[str, Any]] = []
    for item in kept:
        base_slug = slugify(item["title"])
        slug = base_slug
        suffix = 2
        while slug in used_slugs:
            slug = f"{base_slug[:112]}-{suffix}"
            suffix += 1
        used_slugs.add(slug)

        final_resources.append({
            "slug": slug,
            "title": item["title"],
            "original_filename": item["original_filename"],
            "relative_path": item["relative_path"],
            "category_slug": item["category_slug"],
            "format_type": item["format_type"],
            "mime_type": item["mime_type"],
            "file_size_bytes": item["file_size_bytes"],
            "sha256_hash": item["sha256_hash"],
            "text_excerpt": item["text_excerpt"],
            "page_count": item["page_count"],
            "is_published": True,
        })

    assert len(final_resources) + len(excluded) == total_scanned, (
        f"Mismatch: {len(final_resources)} + {len(excluded)} != {total_scanned}"
    )

    OUTPUT_JSON.parent.mkdir(parents=True, exist_ok=True)
    with open(OUTPUT_JSON, "w", encoding="utf-8") as fp:
        json.dump(final_resources, fp, ensure_ascii=False, indent=2)

    elapsed = time.time() - t0
    write_audit_markdown(total_scanned, final_resources, excluded, elapsed)

    print(f"Done in {elapsed:.1f}s: scanned={total_scanned}, kept={len(final_resources)}, excluded={len(excluded)}")
    cat_summary = collections.Counter(x["category_slug"] for x in final_resources)
    fmt_summary = collections.Counter(x["format_type"] for x in final_resources)
    print("Categories:", dict(cat_summary))
    print("Formats:", dict(fmt_summary))
    return 0


if __name__ == "__main__":
    sys.exit(main())
