# Design Spec: GoCPNS (Platform Kuis, Tryout CAT, & Perpustakaan CPNS Bergaya Game)

**Tanggal:** 2026-12-27  
**Folder Proyek:** `/mnt/D/CPNS/gocpns`  
**Stack Utama:** Laravel 12 (PHP 8.3) + Blade SSR Modular + Alpine.js + GSAP + Tailwind CSS (Vite) + MySQL 8.0 + Nginx (Docker Compose)

---

## 1. Tujuan & Cakupan Produk

**GoCPNS** adalah platform persiapan ujian CPNS yang menggabungkan pengalaman bermain game taktil (XP, pangkat ASN, combo streak, peta misi bertahap, badge, leaderboard) dengan bank soal dan rangkuman materi terkurasi dari koleksi `/mnt/D/CPNS` (3.035 file sumber mencakup TWK, TIU, TKP, Tryout SKD, dan SKB).

Target utama:
1. **Universal Responsive:** Sama-sama nyaman dan cepat digunakan di desktop/laptop (dengan shortcut keyboard dan split-view CAT), tablet, maupun ponsel (navigasi bawah dan bottom-sheet).
2. **Interaktif & Smooth:** Mesin kuis instan di sisi klien dengan Alpine.js + GSAP dan efek suara Web Audio opsional (dapat dimatikan).
3. **Siap SEO Rank 1 Google:** Render HTML penuh dari server (Laravel Blade SSR), struktur URL silo per kategori/topik/materi, JSON-LD Schema dinamis, dynamic sitemap XML, dan Core Web Vitals bersih.
4. **Keamanan Tinggi & Anti-Cheat:** Penilaian, skor, XP, dan batas waktu Tryout 100% tervalidasi di server Laravel; perlindungan penuh terhadap SQLi, XSS, CSRF, IDOR, brute force, dan manipulasi klien.

---

## 2. Arsitektur Infrastruktur & Docker

Seluruh lingkungan lokal dijalankan terisolasi lewat `docker-compose.yml` di `/mnt/D/CPNS/gocpns`, dan dirancang agar pindah ke Cloud MySQL produksi cukup dengan mengganti variabel `.env`.

### Layanan Docker
- **`web` (Nginx Alpine):** Reverse proxy ke PHP-FPM, kompresi gzip, header keamanan HTTP, cache panjang untuk aset Vite (`/build/`), `server_tokens off`, dan blokir akses ke file sensitif (`.env`, `.git`, `composer.*`).
- **`app` (PHP 8.3 FPM Alpine):** Berjalan sebagai non-root user (`gocpns`), dilengkapi ekstensi `pdo_mysql`, `mbstring`, `intl`, `bcmath`, `opcache`, dan Composer.
- **`db` (MySQL 8.0):** Character set `utf8mb4_unicode_ci`, volume persisten `gocpns_mysql_data`, hanya terikat ke `127.0.0.1:3307` pada host lokal (tidak terbuka ke publik) dan jaringan internal Docker.
- **`node` (Node 22 Alpine, profile build/dev):** Menjalankan Vite untuk build aset Tailwind CSS + Alpine.js + GSAP.

---

## 3. Arsitektur Aplikasi & Struktur Modular

Mematuhi prinsip pemisahan tanggung jawab dan modularitas sejak awal:

```text
/mnt/D/CPNS/gocpns/
├── docker/
│   ├── nginx/default.conf
│   ├── php/Dockerfile
│   └── php/php.ini
├── docker-compose.yml
├── scripts/
│   └── extract_cpns_catalog.py      # Ekstraktor katalog & contoh soal dari /mnt/D/CPNS
├── docs/
│   ├── DESIGN.md
│   ├── task.md
│   └── specs/2026-12-27-gocpns-design.md
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── QuizController.php
│   │   │   ├── TryoutController.php
│   │   │   ├── MaterialController.php
│   │   │   ├── LeaderboardController.php
│   │   │   ├── ProfileController.php
│   │   │   ├── AuthController.php
│   │   │   └── SeoController.php         # sitemap.xml & robots.txt
│   │   ├── Middleware/
│   │   │   ├── SecurityHeaders.php
│   │   │   └── EnsureGuestToken.php
│   │   └── Requests/                     # FormRequest validasi ketat
│   ├── Models/
│   ├── Policies/                         # Proteksi IDOR attempt & profil
│   ├── Services/
│   │   ├── QuizScoringService.php        # Server-side scoring (TWK/TIU/SKB +5/0, TKP 1-5)
│   │   ├── GamificationService.php       # XP, Level, Pangkat ASN, Streak, Badge
│   │   ├── TryoutService.php             # Generator 110 soal CAT & cek Passing Grade BKN
│   │   └── SeoSchemaService.php          # JSON-LD WebSite, Quiz, Article, FAQPage, Breadcrumb
│   └── Console/Commands/
│       └── ImportQuestionsCommand.php    # CLI import soal JSON/CSV tervalidasi
└── resources/
    ├── css/
    │   ├── app.css
    │   ├── tokens.css                    # Palet Gading Batik & Indigo Nusantara
    │   └── tactile.css                   # Komponen 3D tactile, fokus aksesibel, reduced-motion
    ├── js/
    │   ├── app.js
    │   ├── modules/quiz-engine.js        # Mesin stage latihan (Alpine + fetch API)
    │   ├── modules/tryout-engine.js      # Mesin CAT 110 soal + timer + keyboard shortcut
    │   ├── modules/animations.js         # GSAP timeline & micro-interactions
    │   └── modules/sfx.js                # Web Audio API SFX sintetis + mute toggle
    └── views/
        ├── layouts/
        │   ├── app.blade.php
        │   └── arena.blade.php
        ├── partials/
        │   ├── seo-head.blade.php
        │   ├── schema-jsonld.blade.php
        │   ├── navbar.blade.php
        │   ├── mobile-bottom-nav.blade.php
        │   ├── footer.blade.php
        │   └── game-hud.blade.php
        ├── components/
        │   ├── logo.blade.php            # Logo C: Monogram G-Kompas Nusantara
        │   ├── tactile-button.blade.php
        │   ├── stage-card.blade.php
        │   ├── breadcrumb.blade.php
        │   └── badge-chip.blade.php
        └── pages/
            ├── home.blade.php
            ├── quest-map.blade.php
            ├── category.blade.php
            ├── quiz-play.blade.php
            ├── quiz-result.blade.php
            ├── tryout-lobby.blade.php
            ├── tryout-arena.blade.php
            ├── tryout-result.blade.php
            ├── materials-index.blade.php
            ├── material-show.blade.php
            ├── passing-grade.blade.php
            ├── leaderboard.blade.php
            ├── profile.blade.php
            └── auth/ (login.blade.php, register.blade.php)
```

---

## 4. Skema Database MySQL 8

1. **`users`**: `id`, `name`, `username` (unique), `email` (unique), `password`, `xp` (unsignedBigInt, default 0), `level` (unsignedInt, default 1), `rank_title`, `current_streak`, `longest_streak`, `last_played_date`, `remember_token`, timestamps.
2. **`categories`**: `id`, `slug` (`twk`, `tiu`, `tkp`, `skb`), `name`, `short_name`, `description`, `passing_grade` (TWK 65, TIU 80, TKP 166, SKB null), `question_count_tryout` (TWK 30, TIU 35, TKP 45, SKB 0), `accent_hex`, `seo_title`, `seo_description`, `sort_order`.
3. **`topics`**: `id`, `category_id` (FK), `slug` (unique per category), `name`, `stage_number`, `summary`, `seo_title`, `seo_description`, `estimated_minutes`, `is_published`.
4. **`questions`**: `id`, `category_id` (FK), `topic_id` (FK), `difficulty` (`mudah`, `sedang`, `hots`), `stem` (text), `options` (JSON array `[{key: "A", text: "..."}, ...]`), `correct_option` (char 1, nullable untuk TKP), `tkp_scores` (JSON object `{"A":5,"B":4,"C":3,"D":2,"E":1}`, nullable selain TKP), `explanation` (text), `source_label` (string), `is_tryout_pool` (bool), `is_published` (bool).
5. **`study_materials`**: `id`, `category_id` (FK), `topic_id` (FK nullable), `slug` (unique), `title`, `excerpt`, `content_sections` (JSON terstruktur: ringkasan, poin penting, contoh penerapan, trik cepat), `reading_minutes`, `source_reference`, `seo_title`, `seo_description`, `is_published`, timestamps.
6. **`quiz_attempts`**: `id`, `uuid` (char 36 unique, dipakai di URL agar tidak mudah ditebak), `user_id` (FK nullable), `guest_token_hash` (char 64 nullable, SHA-256 dari cookie signed guest), `mode` (`stage`, `tryout_cat`), `topic_id` (FK nullable), `question_ids` (JSON urutan soal resmi sesi), `status` (`in_progress`, `completed`, `expired`), `started_at`, `expires_at`, `completed_at`, `total_questions`, `correct_count`, `score_twk`, `score_tiu`, `score_tkp`, `score_total`, `passed_passing_grade` (bool), `max_combo`, `xp_earned`, `stars` (0-3), timestamps.
7. **`attempt_answers`**: `id`, `attempt_id` (FK cascade), `question_id` (FK), `selected_option` (char 1 nullable), `is_flagged` (bool, untuk fitur ragu-ragu CAT), `is_correct` (bool), `points_awarded` (unsignedSmallInt), `answered_at`. Unique index `(attempt_id, question_id)`.
8. **`badges` & `user_badges`**: Katalog lencana pencapaian (`slug`, `name`, `description`, `icon_key`, `xp_bonus`) dan relasi kepemilikan user.
9. **`faqs`**: Pertanyaan nyata peserta CPNS per halaman/kategori untuk konten FAQ & JSON-LD `FAQPage`.

---

## 5. Mekanik Game & Penilaian Resmi BKN

### Aturan Skor Resmi
- **TWK, TIU, SKB:** Benar `+5`, Salah `0`, Tidak dijawab `0`.
- **TKP:** Setiap opsi A-E memiliki bobot `1` sampai `5` (tidak ada skor 0 jika dijawab).
- **Tryout CAT SKD Resmi:** 110 soal (30 TWK, 35 TIU, 45 TKP), durasi **100 menit**.
- **Ambang Batas (Passing Grade BKN Jalur Umum):**
  - TWK minimal **65** (maksimal 150)
  - TIU minimal **80** (maksimal 175)
  - TKP minimal **166** (maksimal 225)
  - Lulus hanya jika **ketiga** kategori memenuhi ambang batas secara bersamaan.

### Sistem Gamifikasi
- **XP & Combo:** Mode Stage memberikan `+15 XP` per jawaban benar (atau bobot 5 pada TKP) dikali bonus combo (`x1.5` di combo 3+, `x2` di combo 5+), ditambah bonus bintang penyelesaian stage (`+30`/`+60`/`+100 XP`). Mode Tryout CAT memberikan `+150 XP` penyelesaian + `+200 XP` bonus Lulus Passing Grade.
- **Pangkat ASN (Level Progression):**
  1. Level 1-2: *Calon Pejuang*
  2. Level 3-4: *Pelamar Siaga*
  3. Level 5-7: *Analis Muda*
  4. Level 8-10: *Pranata Ahli*
  5. Level 11-14: *Kepala Bidang*
  6. Level 15+: *Pejabat Utama Nusantara*
- **Daily Streak:** Otomatis bertambah saat menyelesaikan minimal 1 sesi kuis/tryout per hari (WIB `Asia/Jakarta`).
- **Guest-First Flow:** Pengunjung langsung bisa mengerjakan stage maupun tryout tanpa login. Saat membuat akun/login, riwayat `guest_token_hash` otomatis diklaim ke akun user agar XP dan skor masuk ke Leaderboard Global.

---

## 6. Pipeline Data dari `/mnt/D/CPNS`

Koleksi sumber memiliki 319 PDF TWK, 371 PDF TIU, 119 PDF TKP, 172 PDF Tryout/SKD, dan 601 PDF SKB.
- Skrip `scripts/extract_cpns_catalog.py` memindai metadata & mengekstrak teks terstruktur dari PDF pilihan menggunakan `pdftotext` untuk menyusun katalog topik dan bahan kurasi.
- Seeder Laravel (`database/seeders/CpnsContentSeeder.php`) mengisi database MySQL dengan:
  - **4 Kategori utama** (TWK, TIU, TKP, SKB)
  - **20+ Topik/Stage terstruktur** (mencakup Pancasila, UUD 1945, NKRI, Bhinneka Tunggal Ika, Nasionalisme, Bela Negara, Integritas, Bahasa Indonesia; Analogi, Silogisme, Deret Angka, Aritmatika & Perbandingan, Peluang & Kecepatan, Figural Logika; Pelayanan Publik, Jejaring Kerja, Sosial Budaya, TIK, Profesionalisme, Anti Radikalisme; plus SKB Unggulan: Pranata Komputer/IT, Tenaga Pendidik/Guru, Kesehatan, Hukum/Kejaksaan, Kebijakan Publik)
  - **160+ soal terkurasi berkualitas tinggi** (cukup untuk 1 paket Tryout CAT penuh 110 soal + latihan tiap stage TWK/TIU/TKP/SKB) lengkap dengan pembahasan mendalam, bobot TKP 1-5 yang akurat, dan tanpa typo OCR.
  - **16+ Artikel Rangkuman Materi & Cheat Sheet SEO** siap tayang.
  - Perintah `php artisan gocpns:import-questions path/to/file.json` agar bank soal mudah diperluas ke ribuan soal kapan pun dibutuhkan.

---

## 7. Arsitektur SEO Rank 1

1. **URL Silo & Semantic Routing:**
   - `/` (Beranda + Mulai Kuis Cepat)
   - `/peta-misi` (Peta Stage Interaktif)
   - `/twk`, `/tiu`, `/tkp`, `/skb` (Pillar Pages dengan kisi-kisi, daftar stage, materi terkait, FAQ)
   - `/latihan/{category}/{topic}` (Halaman landing topik + arena latihan interaktif)
   - `/tryout-cat-cpns` (Lobi & Simulasi Tryout CAT 110 Soal)
   - `/passing-grade-cpns` (Panduan & Kalkulator Interaktif Passing Grade BKN)
   - `/materi` & `/materi/{category}/{slug}` (Perpustakaan Rangkuman & Cheat Sheet)
   - `/leaderboard` (Peringkat Mingguan & Global)
2. **Metadata & Canonical:** Setiap halaman mewarisi `partials/seo-head.blade.php` dengan `<title>` unik (50-60 karakter), `<meta name="description">` spesifik (140-160 karakter), `<link rel="canonical">`, OpenGraph (`og:title`, `og:description`, `og:type`, `og:url`, `og:image`), dan Twitter Card.
3. **Structured Data (JSON-LD):**
   - `WebSite` + `Organization` di beranda
   - `BreadcrumbList` di semua halaman turunan
   - `Quiz` / `LearningResource` di halaman kategori & latihan
   - `Article` di halaman materi
   - `FAQPage` di halaman kategori, tryout, dan passing grade
4. **Crawlability & Indexing:**
   - `GET /sitemap.xml` dinamis dari MySQL (`categories`, `topics`, `study_materials`, static pillar pages) dengan `<lastmod>` akurat.
   - `GET /robots.txt` mengizinkan seluruh halaman konten publik dan memblokir `/api/`, `/sesi/`, `/tryout/arena/`, `/profil`, `/masuk`, `/daftar`.
5. **Core Web Vitals:** HTML SSR tanpa layout shift, SVG inline ringan, font `display=swap`, bundle Vite ter-minify dengan `defer`, dan gzip aktif di Nginx.

---

## 8. Arsitektur Keamanan & Anti-Cheat

1. **Zero Client Trust pada Kuis:** API start quiz hanya mengirim `id`, `stem`, `options`, `category`, `topic`. Field `correct_option`, `tkp_scores`, dan `explanation` disembunyikan sepenuhnya (`$hidden` di Model + API Resource khusus) dan baru dikembalikan per soal setelah user mengirim jawaban ke endpoint `POST /api/attempts/{uuid}/answer` (mode Stage) atau setelah selesai (mode Tryout CAT).
2. **Server-Side Scoring & Timer Verification:** Semua perhitungan skor, combo, XP, dan passing grade dilakukan di `QuizScoringService` & `GamificationService`. Pada Tryout CAT, server memverifikasi `now()->lte($attempt->expires_at->addSeconds(15))` sebelum menerima jawaban.
3. **Anti IDOR (Authorization):** Semua rute sesi kuis menggunakan `uuid` acak (bukan integer berurutan) dan diverifikasi lewat `QuizAttemptPolicy` (cocok dengan `auth()->id()` atau hash SHA-256 dari encrypted HTTP-only cookie `gocpns_guest`).
4. **Input Validation & Injection Defense:** 100% Eloquent / query binding, FormRequest validasi tipe & nilai `in:A,B,C,D,E`, `$fillable` eksplisit di semua Model, Blade auto-escaping `{{ }}`.
5. **Security Headers & Rate Limiting:** Middleware `SecurityHeaders` mengirim `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`, dan `Content-Security-Policy` ketat. `RateLimiter` diterapkan pada login (`5/menit`), register (`3/menit`), start attempt (`20/menit`), dan submit answer (`90/menit`).
6. **Auth & Session Security:** Password di-hash `Bcrypt` cost 12, `session()->regenerate()` saat login, `invalidate()` + `regenerateToken()` saat logout, CSRF token wajib di form dan header `X-CSRF-TOKEN` untuk semua fetch AJAX.

---

## 9. Verifikasi & Audit Akhir

1. **Automated Feature & Security Tests (PHPUnit):**
   - Test alur latihan stage + perhitungan skor TWK/TIU/TKP (bobot 1-5) + XP/combo
   - Test Tryout CAT 110 soal + passing grade (lulus & tidak lulus) + penolakan jawaban setelah expired
   - Test keamanan: anti-leak kunci jawaban di respons soal, proteksi IDOR antar user/guest, rate limit login, security headers, CSRF check
   - Test SEO: status 200 di semua pillar/cluster URL, keberadaan `<title>`, `canonical`, JSON-LD valid, `sitemap.xml`, `robots.txt`
2. **Visual & Interactive Click-Through:** Verifikasi langsung seluruh tampilan desktop (1440px), tablet (768px), dan mobile (390px) serta interaksi tombol/kuis/timer/modal.
3. **Antislop Mode 2 Audit (Setelah Proyek Selesai):** Menghasilkan laporan audit bernomor di `anti-slop/audit-001-2026-12-27.md` lengkap dengan prioritas (HIGH/MEDIUM/LOW) agar user bisa memilih nomor mana yang ingin dipoles.
