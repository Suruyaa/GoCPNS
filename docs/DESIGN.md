# GoCPNS Design System (Nusantara Modern Tactile)

Dial: ENERGY 2 / RHYTHM 3 / MOTION 2

## 1. Brand Identity
- **Name:** GoCPNS
- **Positioning:** Platform kuis, simulasi Tryout CAT BKN, dan perpustakaan materi CPNS (SKD TWK, TIU, TKP, serta SKB) bergaya game taktil untuk belajar cepat di desktop, tablet, maupun ponsel.
- **Logo:** Logo C (Monogram G-Kompas Nusantara). Stempel persegi membulat berwarna Indigo Nusantara (`#1E3A5F`) dengan bayangan taktil (`#132742`), garis bingkai tipis emas (`#D99B16`), monogram `G` gading (`#F6F5EF`), dan jarum kompas emas mengarah ke timur laut (simbol arah lulus ASN).
- **Voice:** Ringkas, suportif, jelas, berbahasa Indonesia baku-santai tanpa jargon pemasaran kosong dan tanpa em dash.

## 2. Color Palette (Palet 2: Gading Batik & Indigo Nusantara)
Maksimal 3 warna inti + 1 aksen utama, ditambah netral kontras tinggi:

| Token | Hex | Peran |
|---|---|---|
| `--bg-canvas` | `#F6F5EF` | Latar halaman utama (Gading Batik hangat, ramah mata untuk bacaan panjang) |
| `--bg-surface` | `#FFFFFF` | Kartu soal, panel materi, modal |
| `--bg-soft` | `#EAECE4` | Permukaan sekunder, HUD pill, progress track |
| `--border-base` | `#D4DCE6` | Garis tepi kartu, tombol sekunder, pembatas |
| `--ink-primary` | `#162231` | Teks utama (kontras > 13:1 di atas `#F6F5EF`, WCAG AAA) |
| `--ink-muted` | `#4C5B6E` | Teks deskripsi, metadata, label sekunder (kontras > 6.5:1) |
| `--brand-indigo` | `#1E3A5F` | Warna inti utama: navbar aksen, tombol primer, logo, identitas TWK/SKD |
| `--brand-indigo-dark` | `#132742` | Bayangan 3D tactile tombol primer & state aktif |
| `--accent-crimson` | `#C22A2A` | Aksen CTA penting (Mulai Tryout CAT), indikator salah/bahaya |
| `--accent-crimson-dark` | `#921D1D` | Bayangan 3D tombol CTA merah |
| `--accent-gold` | `#D99B16` | XP bar, combo streak, bintang stage, lencana peringkat |
| `--accent-gold-dark` | `#A67308` | Bayangan 3D & border elemen pencapaian |
| `--state-emerald` | `#15803D` | Jawaban benar, status Lulus Passing Grade BKN |
| `--state-emerald-dark` | `#0F5E2C` | Bayangan 3D tombol/opsi benar |

## 3. Typography
- **Display & UI & Body:** `Plus Jakarta Sans` (400, 500, 600, 700, 800). Dipilih karena lahir dari tipografer Indonesia, sangat tajam untuk teks bahasa Indonesia di layar HP maupun desktop.
- **Numeric / Timer / Score:** `JetBrains Mono` (600, 700) dengan `font-variant-numeric: tabular-nums` khusus untuk timer CAT (`99:45`), skor SKD, dan nomor soal agar angka tidak bergeser saat berubah.
- **Readability:** Panjang baris teks soal dan pembahasan dibatasi maksimal 68-75 karakter; line-height body `1.65` untuk mencegah lelah baca saat mengerjakan 110 soal.

## 4. Tactile Surface & Radius System
- **Tactile Depth:** Tombol utama dan kartu opsi jawaban menggunakan border `2px` dan bottom-shadow solid (`0 4px 0 <dark-token>`) yang turun `3px` saat ditekan (`translateY(3px)`). Memberi umpan balik fisik seperti game tanpa memakai bayangan kabur berlebihan.
- **Radius Hierarchy:**
  - Badge & keycap (`A`-`E`): `8px`
  - Tombol aksi & input: `12px`
  - Kartu opsi & HUD: `14px`
  - Kartu stage & modal utama: `18px` - `22px`
- **Tap Target:** Minimal `44px x 44px` untuk semua kontrol interaktif di semua perangkat.

## 5. Universal Responsive Layout Rules
- **Desktop (>= 1024px):** Navbar atas utuh + shortcut keyboard (`A`-`E`, panah kiri/kanan, `R` ragu-ragu). Arena Tryout CAT memakai split-layout 2 kolom (kiri: kartu soal 68%, kanan: peta nomor 1-110 + timer sticky 32%).
- **Tablet (640px - 1023px):** Grid 2 kolom seimbang, drawer navigasi soal yang mudah dijangkau.
- **Mobile (< 640px):** Bottom navigation bar 5 menu utama (`Beranda`, `Misi`, `Tryout`, `Materi`, `Peringkat`) + peta nomor CAT model bottom-sheet agar nyaman dioperasikan satu tangan.

## 6. Motion & Animation Rules (GSAP, Dial MOTION 2)
- Setiap animasi melayani feedback UX:
  1. Transisi masuk kartu soal (`x: 24 -> 0, opacity: 0 -> 1`, 240ms `power2.out`)
  2. Umpan balik benar (scale pop halus + XP counter naik + combo badge pulse) dan salah (micro-shake horizontal 6px pada kartu opsi)
  3. Progress bar XP & stage unlock reveal dengan GSAP timeline
  4. Semua animasi non-esensial otomatis dinonaktifkan saat `prefers-reduced-motion: reduce`.
