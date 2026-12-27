# GoCPNS

**GoCPNS** adalah platform persiapan seleksi CPNS bergaya game taktil yang memadukan latihan soal SKD (**TWK**, **TIU**, **TKP**), latihan **SKB**, simulasi **Tryout CAT BKN 110 soal**, rangkuman materi, serta perpustakaan arsip belajar dalam satu aplikasi web yang cepat, responsif, dan ramah mesin pencari.

Mengusung identitas visual **Nusantara Modern Tactile** (palet *Gading Batik & Indigo Nusantara*, logo *Monogram G-Kompas Nusantara*, serta tipografi *Plus Jakarta Sans* & *JetBrains Mono*), GoCPNS dirancang agar nyaman dipakai belajar lama di desktop, tablet, maupun ponsel.

---

## Fitur Utama

### 1. Peta Misi Bertahap (Quest Map)
- **25 stage terstruktur** lintas seluruh sub-materi CPNS:
  - **TWK (8 stage):** Pancasila, UUD 1945 & Lembaga Negara, NKRI & Otonomi Daerah, Bhinneka Tunggal Ika, Nasionalisme, Bela Negara, Integritas & Anti Korupsi, serta Bahasa Indonesia Baku.
  - **TIU (6 stage):** Analogi Verbal, Silogisme & Penalaran Analitis, Deret Angka, Aritmatika & Himpunan, Perbandingan & Kecepatan, serta Peluang & Logika Figural.
  - **TKP (6 stage):** Pelayanan Publik, Jejaring Kerja, Sosial Budaya, TIK & Transformasi Digital, Profesionalisme, serta Anti Radikalisme.
  - **SKB (5 stage):** Pranata Komputer & TI, Tenaga Pendidik & Guru, Kesehatan & Keperawatan, Hukum & Kejaksaan, serta Administrasi & Kebijakan Publik.
- Dilengkapi kartu **Misi Rekomendasi Berikutnya**, penilaian bintang 1-3 per stage, dan pembahasan instan setiap kali menjawab.

### 2. Bank Soal Terverifikasi (1.226 Soal)
- **519 soal TWK**, **272 soal TIU**, **185 soal TKP** (dengan bobot nilai unik 1 sampai 5 di setiap opsi A-E), dan **250 soal SKB** lengkap dengan kunci jawaban dan pembahasan.
- Mendukung penambahan paket soal baru secara aman melalui perintah CLI `php artisan gocpns:import-questions`.

### 3. Simulasi Tryout CAT Resmi BKN
- Komposisi resmi **110 soal** (30 TWK, 35 TIU, 45 TKP) dengan batas waktu **100 menit** yang divalidasi penuh oleh server.
- Evaluasi otomatis terhadap **Ambang Batas (Passing Grade) BKN**: TWK minimal **65**, TIU minimal **80**, dan TKP minimal **166**.
- Dilengkapi navigasi nomor soal 1-110 (split-view di desktop, bottom-sheet di ponsel), penanda **Ragu-ragu**, serta **shortcut keyboard** (`A`-`E` pilih jawaban, panah kiri/kanan pindah soal, `R` ragu-ragu).

### 4. Sistem Gamifikasi & Guest-First Flow
- **XP & Combo Multiplier:** Jawaban benar beruntun memicu pengganda XP (`x1.5` di combo 3+, `x2` di combo 5+), ditambah bonus penyelesaian stage dan bonus lulus Passing Grade CAT.
- **6 Tingkat Pangkat ASN:** Progres level mulai dari *Calon Pejuang*, *Pelamar Siaga*, *Analis Muda*, *Pranata Ahli*, *Kepala Bidang*, hingga *Pejabat Utama Nusantara*.
- **Daily Streak (WIB), 8 Badge Pencapaian, & Papan Peringkat:** Peringkat mingguan dan global berbasis skor peserta asli.
- **Langsung Main Tanpa Login:** Pengunjung dapat langsung mencoba latihan dan Tryout; saat membuat akun atau masuk, seluruh riwayat, XP, dan skor sesi tamu otomatis dipindahkan ke akun pengguna.

### 5. Perpustakaan Arsip, Materi, & Kalkulator Passing Grade
- **Perpustakaan Arsip (`/arsip`):** Indeks **3.002 berkas belajar CPNS** (PDF modul, video pembahasan, slide presentasi, dokumen latihan, gambar cheat sheet, dan formasi 2026) dengan pencarian kata kunci, filter kategori/format, pagination taktil, pilihan 24/48/96 berkas per halaman, mode tampilan **Kartu / Daftar Ringkas**, serta pembaca PDF & pemutar video langsung di browser.
- **Rangkuman Materi (`/materi`):** 22 artikel materi & trik cepat terstruktur per sub-topik.
- **Kalkulator Passing Grade (`/passing-grade-cpns`):** Simulasi kelulusan interaktif lintas jalur Umum, Cumlaude, Diaspora, Disabilitas, dan Putra/Putri Papua.

### 6. Animasi Halus & Aksesibilitas
- Digerakkan oleh **GSAP + ScrollTrigger** (`transform` & `opacity` GPU-only): staggered hero entrance, animasi count-up angka & XP saat halaman dibuka, pengisian progress bar XP (`scaleX`), animasi float ringan pada lencana fokal, scroll-reveal, dan garis progress baca.
- Efek suara umpan balik ringan berbasis **Web Audio API** (dapat dimatikan kapan saja).
- Menghormati `prefers-reduced-motion: reduce`, kontras teks WCAG AA/AAA, fokus keyboard kontras tinggi, dan ukuran target sentuh minimal `44x44px`.

---

## Arsitektur Keamanan & Anti-Cheat

- **Zero Client Trust pada Kuis:** Kunci jawaban (`correct_option`), bobot TKP (`tkp_scores`), dan pembahasan disembunyikan di level Model (`$hidden`) dan tidak pernah dikirim ke browser sebelum jawaban disubmit.
- **Validasi Skor & Waktu di Server:** Perhitungan skor, combo, XP, ambang batas BKN, dan batas waktu 100 menit Tryout CAT sepenuhnya dikalkulasi oleh layanan server Laravel.
- **Proteksi IDOR:** Setiap sesi kuis memakai `uuid` acak dan diverifikasi melalui `QuizAttemptPolicy` (cocok dengan akun aktif atau hash SHA-256 dari cookie tamu terenkripsi HTTP-only).
- **Proteksi Streaming Berkas:** Layanan streaming `/arsip` hanya melayani berkas terdaftar di database dengan pengecekan `realpath()`, allowlist MIME type ketat, dan blokir ekstensi eksekusi.
- **Pertahanan Web Standar:** Eloquent ORM (anti SQL Injection), Blade auto-escaping (anti XSS), CSRF wajib di seluruh form & endpoint JSON, HTTP Security Headers (`Content-Security-Policy`, `X-Frame-Options`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, `Permissions-Policy`), serta Rate Limiting pada autentikasi, kuis, dan streaming.

---

## Arsitektur SEO

- **Server-Side Rendering (Laravel Blade SSR):** Seluruh halaman pilar (`/twk`, `/tiu`, `/tkp`, `/skb`, `/tryout-cat-cpns`, `/passing-grade-cpns`, `/materi`, `/arsip`) dan halaman klaster topik keluar sebagai HTML utuh.
- **Structured Data (JSON-LD):** Menghasilkan skema valid `WebSite`, `Organization`, `BreadcrumbList`, `Quiz`, `LearningResource`, `Article`, dan `FAQPage`.
- **Crawlability Otomatis:** Endpoint `/sitemap.xml` dinamis langsung dari database MySQL dan `/robots.txt` yang memblokir halaman sesi internal serta API.

---

## Tech Stack

| Lapisan | Teknologi |
| --- | --- |
| Backend | Laravel 12, PHP 8.3 |
| Database | MySQL 8.0 |
| Frontend & Animasi | Blade SSR Modular, Tailwind CSS, Alpine.js, GSAP + ScrollTrigger, Vite |
| Kontainerisasi | Docker Compose (Nginx, PHP-FPM, MySQL, Node) |
| Pengujian | PHPUnit 11 (23 tests, 536 assertions) |

---

## Struktur Proyek

```text
gocpns/
├── app/
│   ├── Console/Commands/    # Perintah CLI impor soal JSON
│   ├── Http/
│   │   ├── Controllers/     # Controller halaman SSR, API kuis, arsip, & SEO
│   │   ├── Middleware/      # SecurityHeaders & EnsureGuestToken
│   │   └── Requests/        # Validasi FormRequest ketat
│   ├── Models/              # Model Eloquent dengan $fillable & $hidden
│   ├── Policies/            # QuizAttemptPolicy (anti IDOR)
│   └── Services/            # QuizScoring, Tryout, Gamification, LibraryFile, SeoSchema
├── database/
│   ├── data/                # Dataset JSON terkurasi & terekstrak (soal, materi, arsip, FAQ)
│   ├── migrations/          # Skema tabel MySQL 8
│   └── seeders/             # CpnsContentSeeder idempoten
├── docs/                    # Spesifikasi desain, DESIGN.md, audit korpus, & daftar tugas
├── resources/
│   ├── css/                 # Token warna, komponen 3D tactile, aksesibilitas
│   ├── js/                  # Mesin kuis, mesin CAT, animasi GSAP, Web Audio SFX
│   └── views/               # Layout, partials, komponen, dan 18 halaman Blade modular
├── routes/                  # Rute web SEO silo & API JSON terproteksi CSRF
├── scripts/                 # Skrip Python audit korpus & ekstraktor soal PDF
└── tests/                   # Unit & Feature tests (scoring, CAT, keamanan, SEO)
```
