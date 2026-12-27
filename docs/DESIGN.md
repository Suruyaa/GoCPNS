# GoCPNS Design System (Nusantara Modern Tactile)

Dial: ENERGY 2 / RHYTHM 3 / MOTION 3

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
| `--accent-gold` | `#D99B16` | XP bar, combo streak, bintang stage, lencana peringkat (non-teks & di atas latar gelap) |
| `--accent-gold-dark` | `#A67308` | Bayangan 3D & border elemen pencapaian |
| `--accent-gold-text` | `#7C5300` | Teks emas berukuran kecil/normal di atas `#FFFFFF` (6.79:1) & `#FDF5DF` (6.24:1, WCAG AA PASS) |
| `--state-emerald` | `#15803D` | Jawaban benar, status Lulus Passing Grade BKN |
| `--state-emerald-dark` | `#0F5E2C` | Bayangan 3D tombol/opsi benar |
| `--focus-ring` | `#1E3A5F` | Cincin fokus keyboard di permukaan terang (10.53:1 di `#F6F5EF`, 11.50:1 di `#FFFFFF`) |
| `--focus-ring-on-dark` | `#FDF5DF` | Cincin fokus keyboard di dalam panel Indigo gelap (`.card-indigo-panel`) |

### 2.5 Keputusan Tema Terang Tetap (R-21)
GoCPNS secara sadar menggunakan **tema terang tetap Gading Batik (`#F6F5EF`)** tanpa dark mode toggle karena:
1. Seluruh ujian resmi CAT BKN menggunakan layar terang berkontras tinggi; berlatih pada latar gading rendah silau melatih ketahanan baca peserta mendekati kondisi ujian asli selama 100 menit.
2. Kontras tinta `#162231` di atas `#F6F5EF` mencapai > 13:1 (WCAG AAA) tanpa efek halasi teks putih di latar hitam saat membaca stem soal TKP/TWK yang panjang.

## 3. Typography & Iconography
- **Display & UI & Body:** `Plus Jakarta Sans` (400, 500, 600, 700, 800). Dipilih karena lahir dari tipografer Indonesia, sangat tajam untuk teks bahasa Indonesia di layar HP maupun desktop.
- **Numeric / Timer / Score:** `JetBrains Mono` (600, 700) dengan `font-variant-numeric: tabular-nums` khusus untuk timer CAT (`99:45`), skor SKD, dan nomor soal agar angka tidak bergeser saat berubah.
- **Readability:** Panjang baris teks soal dan pembahasan dibatasi maksimal 68-75 karakter; line-height body `1.65` untuk mencegah lelah baca saat mengerjakan 110 soal.
- **Iconography Rule (R-04):** Seluruh ikon antarmuka inline (navbar, bottom nav mobile, lencana, kontrol audio) memakai satu gaya konsisten: **SVG outline `stroke-width="2"` dengan `stroke-linecap="round"` dan `stroke-linejoin="round"`** agar selaras dengan ketebalan garis tepi taktil `2px`. Ikon bintang skor memakai bentuk geometris terisi khusus sebagai penanda pencapaian progres.

## 4. Tactile Surface, Selective Elevation & Radius System
- **Elevasi Selektif (R-12):**
  - **Elemen interaktif / dapat ditekan** (`btn-tactile`, `option-card`, `card-tactile-interactive`, `stage-card`) menggunakan border `2px` + bottom-shadow solid (`0 4px 0 <dark-token>`) yang turun `3px` saat ditekan (`translateY(3px)`).
  - **Kontainer bacaan & data statis** (`.panel-static`: kotak statistik, tabel, pembungkus FAQ, empty state, panel artikel) menggunakan `border: 2px solid var(--border-base)` rata **tanpa** bayangan turun agar perbedaan antara elemen yang dapat diklik dan informasi pasif langsung terbaca.
- **Radius Hierarchy:**
  - Badge & keycap (`A`-`E`): `8px`
  - Tombol aksi & input: `12px`
  - Kartu opsi & HUD: `14px`
  - Kartu stage & modal utama: `18px` - `22px`
- **Tap Target:** Minimal `44px x 44px` untuk semua kontrol interaktif (termasuk tombol filter, preset kalkulator, dan sel nomor CAT `.cat-cell`) di semua perangkat.

## 5. Universal Responsive Layout Rules
- **Desktop (>= 1024px):** Navbar atas utuh + shortcut keyboard (`A`-`E`, panah kiri/kanan, `R` ragu-ragu). Arena Tryout CAT memakai split-layout 2 kolom (kiri: kartu soal 68%, kanan: peta nomor 1-110 + timer sticky 32%).
- **Tablet (640px - 1023px):** Grid 2 kolom seimbang, drawer navigasi soal yang mudah dijangkau.
- **Mobile (< 640px):** Bottom navigation bar 5 menu utama (`Beranda`, `Misi`, `Tryout`, `Arsip`, `Peringkat`) + peta nomor CAT model bottom-sheet agar nyaman dioperasikan satu tangan.

## 6. Motion & Animation Rules (GSAP + ScrollTrigger, Dial MOTION 3)
- Setiap animasi berjalan murni di compositor GPU (`transform` dan `opacity`, tanpa layout thrashing `width`/`top`/`left`) dan melayani kejelasan UX:
  1. **Hero Opening Choreography (`[data-hero-stagger]`):** `gsap.timeline()` bertahap (`y: 22 -> 0`, `opacity: 0 -> 1`, `power3.out`, `stagger: 0.08`) dengan progressive enhancement sehingga HTML SSR selalu tampak utuh tanpa JS.
  2. **Animated Number & XP Count-Up + Bar Fill (`[data-count-up]`, `[data-xp-bar]`):** Statistik bank soal/arsip, XP, level, streak, dan skor hasil menghitung naik halus saat halaman dibuka (atau `ScrollTrigger` `once: true` untuk elemen di bawah lipatan), disertai pengisian bar XP berbasis `scaleX`.
  3. **Purposeful Ambient Float (`[data-float]`):** Gerak melayang vertikal tipis (`-6px` hingga `+6px`, `sine.inOut`) khusus pada emblem fokus game (kartu Pangkat ASN beranda, emblem Tryout CAT, lencana Misi Rekomendasi, dan mahkota Podium #1) yang otomatis berhenti (*pause*) saat keluar viewport demi efisiensi baterai 60fps.
  4. **Smooth Scroll-Reveals & Reading Progress (`[data-reveal]`, `[data-reveal-group]`, `[data-reading-progress]`):** Kartu kategori, stage, materi, podium, dan FAQ masuk lembut sekali saat di-scroll, ditambah indikator progres baca `scaleX` di bagian atas halaman.
  5. **Interactive Arena Feedback:** Transisi masuk kartu soal (`x: 24 -> 0`), pop jawaban benar, combo pulse, dan micro-shake horizontal 6px pada jawaban salah.
  6. **Reduced Motion:** Semua animasi non-esensial, floating, scroll-reveal, dan smooth scrolling otomatis nonaktif saat `prefers-reduced-motion: reduce`.

## 7. Keputusan Desain & Alasan Satu Baris (R-31)

| Keputusan Visual | Alasan Satu Baris |
|---|---|
| Palet Gading Batik (`#F6F5EF`) & Indigo Nusantara (`#1E3A5F`) | Menghadirkan identitas kultural Indonesia yang hangat, otoritatif seperti institusi ASN, sekaligus rendah silau untuk sesi ujian panjang. |
| Tema terang tetap tanpa dark mode (R-21) | Menyerupai layar resmi CAT BKN berkontras WCAG AAA (> 13:1) agar mata peserta terbiasa membaca 110 soal dalam 100 menit. |
| Tipografi `Plus Jakarta Sans` + `JetBrains Mono` (`tabular-nums`) | `Plus Jakarta Sans` dirancang untuk keterbacaan teks Indonesia, sementara `JetBrains Mono` menjaga angka timer dan skor tidak bergeser saat berubah. |
| Elevasi 3D selektif (`.btn-tactile` / `.option-card` vs `.panel-static`) | Bayangan solid `0 4px 0` memisahkan elemen yang bisa ditekan dari kontainer informasi statis sehingga affordance interaksi langsung jelas. |
| Motif garis tenun `.nusantara-rule` | Aksen repetitif 4px berpola Indigo-Emas-Merah menjadi penanda identitas Nusantara yang ringan tanpa pola latar yang mengganggu bacaan. |
| Footer asimetris 3 bagian (`5/4/3` kolom) | Memprioritaskan konteks misi dan CTA cepat di kolom terlebar lalu memisahkan silo latihan (TWK/TIU/TKP/SKB) dari perpustakaan alat belajar. |
| Ikon SVG outline `stroke-width="2"` rounded | Menyamakan bobot garis ikon dengan border taktil `2px` agar semua tombol navigasi, kontrol audio, dan lencana terasa satu keluarga visual. |
| Kartu Misi Rekomendasi di `quest-map` & toggle Grid/Daftar di `library-index` | Menciptakan titik fokus hierarki yang jelas untuk langkah belajar berikutnya sekaligus mempercepat pemindaian 3.002 arsip CPNS. |
| Animasi GSAP + ScrollTrigger (`MOTION 3`), XP count-up, & ambient float selektif | Memberi rasa hidup bergaya game saat membuka halaman (XP bar terisi, angka naik, emblem fokus melayang lembut yang auto-pause di luar layar) dengan 60fps GPU-only dan hormat `prefers-reduced-motion`. |
