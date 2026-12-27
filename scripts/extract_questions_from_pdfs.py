#!/usr/bin/env python3
"""
High-precision CPNS question extractor from text-rich PDFs in /mnt/D/CPNS.
Outputs strictly validated, deduplicated, zero-em-dash questions to
database/data/questions_extracted.json for idempotent MySQL seeding.
"""

from __future__ import annotations

import concurrent.futures
import json
import os
import re
import subprocess
from collections import Counter
from pathlib import Path

SOURCE_ROOT = Path("/mnt/D/CPNS")
CURATED_PATH = SOURCE_ROOT / "gocpns/database/data/questions_curated.json"
OUTPUT_PATH = SOURCE_ROOT / "gocpns/database/data/questions_extracted.json"

# Phrases indicating the question depends on a missing image/table/diagram
VISUAL_SKIP_RE = re.compile(
    r"(?i)(perhatikan\s+(gambar|tabel|grafik|diagram|bagan|peta|ilustrasi)|"
    r"(gambar|tabel|grafik|diagram|bagan)\s+(di\s+atas|di\s+bawah|berikut|ini|tersebut)|"
    r"berdasarkan\s+(gambar|tabel|grafik|diagram)|"
    r"yang\s+bergaris\s+bawah|kata\s+yang\s+dicetak\s+(tebal|miring)|"
    r"huruf\s+yang\s+dicetak\s+(tebal|miring)|gambar\s+yang\s+tepat|kelanjutan\s+gambar|"
    r"pencerminan\s+gambar|rotasi\s+gambar|jaring-jaring\s+kubus|bidang\s+datar\s+pada\s+gambar)"
)

NOISE_LINE_RE = re.compile(
    r"(?i)(sahabat\s+cpns|www\.\S+|https?://\S+|@\w+cpns|bimbel\s+\w+|"
    r"tryout\s+ke[-\s]*\d+|halaman\s+\d+|page\s+\d+|cpnsonline|jadiasn|viracun|alfaiz|al\s*faiz)"
)

# Max per topic so bank stays rich, balanced, and fast to seed
MAX_PER_TOPIC = 60


def clean_text(text: str) -> str:
    text = text.replace("\f", "\n").replace("\r", "\n")
    text = text.replace("\ufb01", "fi").replace("\ufb02", "fl").replace("\ufb00", "ff")
    text = text.replace("\u2014", ", ").replace("\u2013", "-")
    text = text.replace("\u2018", "'").replace("\u2019", "'")
    text = text.replace("\u201c", '"').replace("\u201d", '"')
    text = text.replace("\u00a0", " ")
    text = re.sub(r"[ \t]+", " ", text)
    text = re.sub(r"\n[ \t]+", "\n", text)
    text = re.sub(r"\n{3,}", "\n\n", text)
    return text.strip()


def collapse_spaces(text: str) -> str:
    text = clean_text(text)
    text = re.sub(r"\s*\n\s*", " ", text)
    text = re.sub(r"\s{2,}", " ", text)
    text = re.sub(r"\.{4,}", "...", text)
    text = re.sub(r"^(?:jawaban\s*[:\-]?\s*)+", "", text, flags=re.I)
    return text.strip(" \t\n:-!")


def has_garbled_chars(text: str) -> bool:
    if not text:
        return True
    # Reject replacement char, control chars, or excessive weird symbols
    if "\ufffd" in text or re.search(r"[\x00-\x08\x0b\x0c\x0e-\x1f]", text):
        return True
    weird = len(re.findall(r"[^\w\s.,?!:;()/%+\-='\"Rp0-9°²³½¼¾×÷]", text))
    if weird > max(6, len(text) * 0.08):
        return True
    return False


def classify_category_and_topic(filename: str, stem: str, explanation: str, is_tkp: bool) -> tuple[str, str]:
    blob = f"{filename} {stem} {explanation}".lower()
    stem_exp = f"{stem} {explanation}".lower()
    fn = filename.lower()

    if is_tkp or any(k in fn for k in ["tkp", "karakteristik pribadi"]):
        if any(k in stem_exp for k in ["radikal", "teror", "ekstrem", "intoleran", "ideologi terlarang", "ujaran kebencian", "paham terlarang", "anti radikalisme"]):
            return "tkp", "anti-radikalisme"
        if any(k in stem_exp for k in ["pelayanan publik", "pelanggan", "masyarakat", "warga", "antrean", "pasien", "loket", "keluhan", "lansia", "konsumen", "tamu"]):
            return "tkp", "pelayanan-publik"
        if any(k in stem_exp for k in ["aplikasi", "komputer", "digital", "software", "internet", "email", "zoom", "website", "teknologi informasi", "perangkat lunak", "daring", "sistem informasi"]):
            return "tkp", "tik-cpns"
        if any(k in stem_exp for k in ["budaya", "adat", "suku", "agama", "tradisi", "daerah", "bahasa daerah", "toleransi", "keberagaman", "sosial budaya"]):
            return "tkp", "sosial-budaya"
        if any(k in stem_exp for k in ["rekan", "tim", "jejaring", "kolaborasi", "mitra", "kerja sama", "kerjasama", "koordinasi", "komunitas", "divisi lain"]):
            return "tkp", "jejaring-kerja"
        return "tkp", "profesionalisme"

    if any(k in fn for k in ["skb", "tkb", "ukom", "arsiparis", "perawat", "bidan", "dokter", "kesehatan", "guru", "pendidik", "agama", "komputer", "pranata", "kejaksaan", "hukum", "peradilan", "humas", "statistisi"]):
        if any(k in fn for k in ["komputer", "pranata komputer", "informatika"]) or any(k in stem_exp for k in ["komputer", "jaringan", "tcp", "sql", "algoritma", "database", "server", "cpu", "ram", "ipconfig", "pemrograman", "linux", "firewall", "http", "lan "]):
            return "skb", "skb-pranata-komputer"
        if any(k in fn for k in ["kesehatan", "perawat", "bidan", "dokter", "farmasi", "gizi", "radiograf"]) or any(k in stem_exp for k in ["kesehatan", "pasien", "medis", "perawat", "bidan", "dokter", "puskesmas", "imunisasi", "penyakit", "klinis", "farmasi", "gizi", "bpjs"]):
            return "skb", "skb-kesehatan"
        if any(k in fn for k in ["guru", "pendidik", "agama", "pjok", "ukg", "ppg"]) or any(k in stem_exp for k in ["guru", "siswa", "peserta didik", "kurikulum", "pembelajaran", "pedagogik", "rpp", "mengajar", "pendidikan"]):
            return "skb", "skb-pendidik-guru"
        if any(k in fn for k in ["hukum", "kejaksaan", "peradilan"]) or any(k in stem_exp for k in ["hukum pidana", "hukum perdata", "kejaksaan", "pengadilan", "hakim", "jaksa", "kuhp", "kuhap", "gugatan", "tersangka", "peradilan"]):
            return "skb", "skb-hukum-kejaksaan"
        return "skb", "skb-kebijakan-publik"

    if any(k in fn for k in ["tiu", "verbal", "numerik", "aritmatika", "deret", "kecepatan", "peluang", "perbandingan", "silogisme", "analogi", "operasi bilangan", "penalaran", "tpa"]):
        if any(k in fn for k in ["peluang"]) or any(k in stem_exp for k in ["peluang", "kombinasi", "permutasi", "dadu", "probabilitas", "koin", "siklis"]):
            return "tiu", "peluang-figural"
        if any(k in fn for k in ["deret", "barisan"]) or re.search(r"\d+\s*,\s*\d+\s*,\s*\d+\s*,", stem):
            return "tiu", "deret-angka"
        if any(k in fn for k in ["kecepatan", "perbandingan"]) or any(k in stem_exp for k in ["km/jam", "kecepatan", "jarak tempuh", "waktu tempuh", "berbanding", "pekerja", "berpapasan", "menyusul"]):
            return "tiu", "perbandingan-kecepatan"
        if any(k in fn for k in ["silogisme", "penalaran logis", "penalaran analitis"]) or any(k in stem_exp for k in ["silogisme", "premis", "kesimpulan yang tepat", "kesimpulan yang sah", "semua ", "sebagian "]):
            return "tiu", "silogisme"
        if any(k in fn for k in ["verbal", "analogi", "sinonim", "antonim"]) or (":" in stem and "=" in stem):
            return "tiu", "analogi-verbal"
        return "tiu", "aritmatika-himpunan"

    # Default TWK classification
    if any(k in fn for k in ["b.indonesia", "bahasa indonesia", "eyd", "puebi"]) or any(k in blob for k in ["kalimat efektif", "kata baku", "ejaan", "paragraf", "gagasan utama", "ide pokok", "imbuhan", "konjungsi", "puebi", "eyd"]):
        return "twk", "bahasa-indonesia"
    if any(k in fn for k in ["integritas"]) or any(k in blob for k in ["integritas", "korupsi", "gratifikasi", "kpk", "suap", "jujur", "akuntabilitas", "kode etik"]):
        return "twk", "integritas"
    if any(k in fn for k in ["bela negara"]) or any(k in blob for k in ["bela negara", "pertahanan", "tni", "komponen cadangan", "ancaman", "wajib militer"]):
        return "twk", "bela-negara"
    if any(k in fn for k in ["nasionalisme", "sejarah"]) or any(k in blob for k in ["nasionalisme", "budi utomo", "sumpah pemuda", "proklamasi", "kemerdekaan", "penjajahan", "soekarno", "hatta", "pergerakan nasional"]):
        return "twk", "nasionalisme"
    if any(k in fn for k in ["bhineka", "bhinneka"]) or any(k in blob for k in ["bhinneka", "keberagaman", "toleransi", "suku", "multikultural", "minoritas", "pluralisme", "sutasoma"]):
        return "twk", "bhinneka-tunggal-ika"
    if any(k in fn for k in ["uud", "konstitusi", "amandemen"]) or any(k in blob for k in ["pasal ", "uud 1945", "amandemen", "mpr", "dpr", "dpd", "mahkamah konstitusi", "mahkamah agung", "presiden", "undang-undang dasar"]):
        return "twk", "uud-1945"
    if any(k in fn for k in ["pancasila"]) or any(k in blob for k in ["pancasila", "sila ke", "sila pertama", "sila kedua", "sila ketiga", "sila keempat", "sila kelima", "bpupki", "ppki", "piagam jakarta", "lambang negara"]):
        return "twk", "pancasila"
    return "twk", "nkri"


def parse_tkp_scores(block: str) -> dict[str, int] | None:
    # Pattern 1: ACBDE | 54321 or ACBDE = 54321
    m = re.search(r"\b([A-E]{5})\s*[\|\-:=]\s*([1-5]{5})\b", block)
    if m:
        letters, digits = m.group(1), m.group(2)
        if len(set(letters)) == 5 and len(set(digits)) == 5:
            return {letters[i]: int(digits[i]) for i in range(5)}

    # Pattern 2: A=5, B=4, C=3, D=2, E=1 (or A:5 / A (5) / A -> 5)
    pairs = re.findall(r"\b([A-E])\s*(?:=|:|->|\(|poin\s+|skor\s+|nilai\s+)\s*([1-5])\b", block, re.I)
    if len(pairs) >= 5:
        mapping: dict[str, int] = {}
        for k, v in pairs:
            ku = k.upper()
            if ku not in mapping:
                mapping[ku] = int(v)
        if set(mapping.keys()) == {"A", "B", "C", "D", "E"} and set(mapping.values()) == {1, 2, 3, 4, 5}:
            return mapping
    return None


def parse_single_choice_answer(block: str) -> tuple[str | None, str]:
    # Extract answer letter and clean explanation from post-E text
    m = re.search(
        r"(?is)(?:kunci\s+jawaban|jawaban\s+benar|jawaban|kunci)\s*[:=\-]?\s*\(?([A-E])\)?(?:\s*[\.\)]|\b)",
        block,
    )
    if not m:
        return None, ""
    letter = m.group(1).upper()

    # Prefer explicit "Pembahasan:" segment if present
    pm = re.search(r"(?is)pembahasan\s*[:\-]?\s*(.+)", block)
    if pm:
        expl = pm.group(1)
    else:
        expl = block[m.end():]

    # Trim trailing metadata like "Materi\nTWK..." or "Nomor 2."
    expl = re.split(r"(?i)\n\s*(?:materi|nomor\s+\d+|bab\s+\d+|halaman\s+\d+)\b", expl)[0]
    lines = [ln for ln in expl.splitlines() if not NOISE_LINE_RE.search(ln)]
    expl_clean = collapse_spaces("\n".join(lines))
    if len(expl_clean) > 650:
        expl_clean = expl_clean[:647].rsplit(" ", 1)[0] + "."
    return letter, expl_clean


def extract_from_pdf(pdf_path: Path) -> list[dict]:
    fname = pdf_path.name
    try:
        proc = subprocess.run(
            ["pdftotext", "-f", "1", "-l", "60", str(pdf_path), "-"],
            capture_output=True,
            text=True,
            timeout=6,
        )
        raw = proc.stdout
    except Exception:
        return []

    if not raw or len(raw) < 600:
        return []

    text = clean_text(raw)
    # Split into question chunks by numbered headings ("1. ...", "Nomor 1.\nSoal\n...")
    splitter = re.compile(r"(?m)(?=^(?:Nomor\s+\d+\.?|\d{1,3}[\.\)])\s+)")
    chunks = splitter.split(text)

    results: list[dict] = []
    source_label = re.sub(r"\.pdf_?$", "", fname, flags=re.I)
    source_label = re.sub(r"\s+", " ", source_label).strip()[:90]

    for chunk in chunks:
        if len(chunk) < 120 or len(chunk) > 4500:
            continue

        # Strip leading number / "Nomor X. Soal"
        body = re.sub(r"(?is)^(?:Nomor\s+\d+\.?\s*(?:Soal\s*)?|\d{1,3}[\.\)]\s*)", "", chunk).strip()

        # Locate options A..E in strict order
        opt_re = re.compile(r"(?m)^\s*([A-E])[\.\)]\s+")
        matches = list(opt_re.finditer(body))
        # Find first contiguous sequence A, B, C, D, E
        seq_matches = None
        for i in range(len(matches) - 4):
            keys = [matches[i + j].group(1) for j in range(5)]
            if keys == ["A", "B", "C", "D", "E"]:
                seq_matches = matches[i : i + 5]
                break
        if not seq_matches:
            continue

        stem_raw = body[: seq_matches[0].start()]
        stem_lines = [ln for ln in stem_raw.splitlines() if not NOISE_LINE_RE.search(ln)]
        stem = collapse_spaces("\n".join(stem_lines))

        if len(stem) < 28 or len(stem) > 780:
            continue
        if VISUAL_SKIP_RE.search(stem) or has_garbled_chars(stem):
            continue

        # Parse option texts
        options = []
        valid_opts = True
        e_start = seq_matches[4].end()
        tail_after_e = body[e_start:]

        # Separate option E from Jawaban / Pembahasan / TKP score line
        e_split = re.split(
            r"(?im)^\s*(?:kunci\s+jawaban|jawaban|kunci|pembahasan|[A-E]{5}\s*[\|\-:=]\s*[1-5]{5})\b",
            tail_after_e,
            maxsplit=1,
        )
        if len(e_split) < 2:
            continue
        opt_e_raw = e_split[0]
        post_block = tail_after_e[len(opt_e_raw) :]

        for idx in range(5):
            if idx < 4:
                raw_opt = body[seq_matches[idx].end() : seq_matches[idx + 1].start()]
            else:
                raw_opt = opt_e_raw
            opt_lines = [ln for ln in raw_opt.splitlines() if not NOISE_LINE_RE.search(ln)]
            opt_text = collapse_spaces("\n".join(opt_lines))
            if len(opt_text) < 1 or len(opt_text) > 320 or has_garbled_chars(opt_text):
                valid_opts = False
                break
            options.append({"key": seq_matches[idx].group(1), "text": opt_text})

        if not valid_opts or len({o["text"].lower() for o in options}) < 4:
            continue

        # Check TKP 1..5 weights first
        tkp_scores = parse_tkp_scores(post_block)
        if tkp_scores is not None:
            pm = re.search(r"(?is)pembahasan\s*[:\-]?\s*(.+)", post_block)
            expl_raw = pm.group(1) if pm else post_block
            expl_raw = re.sub(r"\b[A-E]{5}\s*[\|\-:=]\s*[1-5]{5}\b", "", expl_raw)
            expl_lines = [ln for ln in expl_raw.splitlines() if not NOISE_LINE_RE.search(ln)]
            explanation = collapse_spaces("\n".join(expl_lines))
            if len(explanation) < 20:
                best_opt = max(tkp_scores, key=lambda k: tkp_scores[k])
                explanation = f"Opsi {best_opt} memperoleh bobot tertinggi (5) karena menunjukkan sikap pelayanan, kolaborasi, dan profesionalisme ASN yang paling optimal."
            if len(explanation) > 650:
                explanation = explanation[:647].rsplit(" ", 1)[0] + "."
            if has_garbled_chars(explanation):
                continue

            cat_slug, topic_slug = classify_category_and_topic(fname, stem, explanation, is_tkp=True)
            results.append(
                {
                    "category_slug": "tkp",
                    "topic_slug": topic_slug,
                    "difficulty": "hots" if len(stem) > 260 else "sedang",
                    "stem": stem,
                    "options": options,
                    "correct_option": None,
                    "tkp_scores": tkp_scores,
                    "explanation": explanation,
                    "source_label": source_label,
                    "is_tryout_pool": True,
                }
            )
            continue

        # Single-choice TWK / TIU / SKB
        if "tkp" in fname.lower():
            # Never ingest TKP without full 1..5 score weights
            continue

        answer_letter, explanation = parse_single_choice_answer(post_block)
        if not answer_letter or len(explanation) < 20 or has_garbled_chars(explanation):
            continue

        cat_slug, topic_slug = classify_category_and_topic(fname, stem, explanation, is_tkp=False)
        if cat_slug == "tkp":
            continue

        difficulty = "hots" if len(stem) > 280 else ("sedang" if len(stem) > 120 else "mudah")
        results.append(
            {
                "category_slug": cat_slug,
                "topic_slug": topic_slug,
                "difficulty": difficulty,
                "stem": stem,
                "options": options,
                "correct_option": answer_letter,
                "tkp_scores": None,
                "explanation": explanation,
                "source_label": source_label,
                "is_tryout_pool": cat_slug in {"twk", "tiu"},
            }
        )

    return results


def normalize_stem(stem: str) -> str:
    return re.sub(r"[^a-z0-9]+", "", stem.lower())[:140]


def main() -> None:
    curated = json.loads(CURATED_PATH.read_text(encoding="utf-8"))
    seen_stems = {normalize_stem(q["stem"]) for q in curated}
    print(f"Existing curated questions: {len(curated)}")

    # Select text-rich candidate PDFs across TWK, TIU, TKP, SKB, Tryout
    candidates: list[Path] = []
    for entry in sorted(SOURCE_ROOT.iterdir(), key=lambda p: p.name):
        if not entry.is_file():
            continue
        low = entry.name.lower()
        if not (low.endswith(".pdf") or low.endswith(".pdf_")):
            continue
        sz = entry.stat().st_size
        if not (20_000 <= sz <= 8_000_000):
            continue
        if any(
            k in low
            for k in [
                "latihan",
                "soal",
                "tryout",
                "try out",
                "pembahasan",
                "twk",
                "tiu",
                "tkp",
                "skb",
                "tkb",
                "paket",
                "prediksi",
                "mini to",
            ]
        ):
            candidates.append(entry)

    print(f"Scanning {len(candidates)} candidate PDFs in parallel...")
    raw_extracted: list[dict] = []
    with concurrent.futures.ProcessPoolExecutor(max_workers=os.cpu_count() or 4) as ex:
        for batch in ex.map(extract_from_pdf, candidates):
            raw_extracted.extend(batch)

    print(f"Raw strictly-validated candidates: {len(raw_extracted)}")

    # Deduplicate and cap per topic for balanced, high-quality bank
    topic_counts: Counter[str] = Counter()
    final_questions: list[dict] = []
    for q in raw_extracted:
        key = normalize_stem(q["stem"])
        if len(key) < 20 or key in seen_stems:
            continue
        if topic_counts[q["topic_slug"]] >= MAX_PER_TOPIC:
            continue
        seen_stems.add(key)
        topic_counts[q["topic_slug"]] += 1
        final_questions.append(q)

    cat_counts = Counter(q["category_slug"] for q in final_questions)
    print(f"Final deduplicated extracted questions: {len(final_questions)}")
    print("By category:", dict(cat_counts))
    print("By topic:", dict(sorted(topic_counts.items())))

    OUTPUT_PATH.write_text(
        json.dumps(final_questions, ensure_ascii=False, indent=2) + "\n",
        encoding="utf-8",
    )
    print(f"Saved to {OUTPUT_PATH}")


if __name__ == "__main__":
    main()
