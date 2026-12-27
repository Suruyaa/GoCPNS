# Master Task Checklist: GoCPNS

Daftar tugas menyeluruh pembangunan website **GoCPNS** (Laravel + MySQL + Docker + GSAP + SEO Rank 1 + Security Hardening).

## Fase 1: Fondasi Proyek, Docker, & Keamanan Inti
- [x] Setup struktur proyek Laravel 12 di `/mnt/D/CPNS/gocpns`
- [x] Buat konfigurasi Docker (`docker-compose.yml`, `docker/php/Dockerfile`, `docker/php/php.ini`, `docker/nginx/default.conf`, `.env.example`) siap jalan lokal & siap pindah ke Cloud MySQL
- [x] Setup Vite + Tailwind CSS + Alpine.js + GSAP + font `Plus Jakarta Sans` & `JetBrains Mono`
- [x] Implementasi Middleware `SecurityHeaders` (CSP, X-Frame-Options, nosniff, Referrer-Policy, Permissions-Policy), `EnsureGuestToken` (signed HTTP-only cookie), dan konfigurasi `RateLimiter`
- [x] Buat komponen Logo C (`Monogram G-Kompas Nusantara`) dalam SVG inline, favicon SVG, dan gambar OG share

## Fase 2: Database MySQL, Ekstraksi & Bank Soal `/mnt/D/CPNS`
- [x] Buat seluruh migrasi MySQL (`users`, `categories`, `topics`, `questions`, `study_materials`, `library_resources`, `quiz_attempts`, `attempt_answers`, `badges`, `user_badges`, `faqs`) beserta index performa
- [x] Buat Model Eloquent dengan `$fillable` & `$hidden` ketat (mencegah kebocoran kunci jawaban & mass assignment) + `QuizAttemptPolicy` (anti IDOR) + `LibraryFileService` (anti path traversal & HTTP Range streaming)
- [x] Buat skrip `scripts/extract_cpns_catalog.py` untuk mengkatalogkan dan mengaudit seluruh 3.035 berkas di `/mnt/D/CPNS` (`3.002` terindeks + `33` dikecualikan tercatat di `docs/corpus-audit.md`)
- [x] Buat seeder terkurasi `CpnsContentSeeder`: 4 kategori (TWK, TIU, TKP, SKB), 25 topik/stage, 197 soal siap Tryout CAT 110 soal (`40/45/54` pool) + latihan tiap sub-materi (termasuk bobot TKP 1-5 & pembahasan lengkap), 22 artikel rangkuman materi, 3.002 arsip perpustakaan, 8 badge, dan 40 FAQ nyata CPNS
- [x] Buat perintah Artisan `php artisan gocpns:import-questions` untuk impor bank soal JSON baru secara aman

## Fase 3: Service Layer (Mesin Kuis, CAT BKN, Gamifikasi, Auth, SEO)
- [x] Buat `QuizScoringService` (perhitungan skor server-side TWK/TIU/SKB +5/0 dan TKP 1-5)
- [x] Buat `TryoutService` (generator 110 soal proporsi resmi 30 TWK / 35 TIU / 45 TKP, validasi batas waktu 100 menit + 15 detik grace, evaluasi Passing Grade BKN 65/80/166)
- [x] Buat `GamificationService` (XP, combo multiplier, sistem level & Pangkat ASN, daily streak WIB, pencapaian badge otomatis, klaim riwayat guest saat login/register)
- [x] Buat `SeoSchemaService` (generator JSON-LD `WebSite`, `Organization`, `BreadcrumbList`, `Quiz`, `LearningResource`, `Article`, `FAQPage`)
- [x] Implementasi seluruh Controller (Home, Category, Quiz, Tryout, Material, Library, Leaderboard, Profile, Auth, Seo/Sitemap/Robots) dengan FormRequest validasi ketat

## Fase 4: Antarmuka Modular Nusantara Modern Tactile & Animasi GSAP
- [x] Bangun sistem CSS modular (`tokens.css` Palet Gading Batik & Indigo Nusantara, `tactile.css` tombol & kartu 3D membal, aksesibilitas fokus & `prefers-reduced-motion`)
- [x] Bangun Layout & Partials modular (`layouts/app`, `layouts/arena`, `partials/seo-head`, `partials/schema-jsonld`, `partials/navbar`, `partials/mobile-bottom-nav`, `partials/footer`, `partials/game-hud`)
- [x] Bangun Halaman Utama & Navigasi Game (`home`, `quest-map`, `category` TWK/TIU/TKP/SKB) dengan tata letak universal responsive (desktop, tablet, mobile)
- [x] Bangun Arena Latihan Stage (`quiz-topic`, `quiz-play`, `quiz-result`) dengan Alpine.js + GSAP (transisi kartu soal, combo pulse, XP count-up, pembahasan instan, Web Audio SFX + mute)
- [x] Bangun Arena Tryout CAT Resmi (`tryout-lobby`, `tryout-arena`, `tryout-result`) dengan split-view desktop 1-110 nomor + bottom-sheet mobile + keyboard shortcuts (`A-E`, panah, `R` ragu-ragu) + analisis per kategori
- [x] Bangun Perpustakaan Materi & Arsip CPNS (`materials-index`, `material-show`, `library-index`, `library-show`), Kalkulator & Panduan `passing-grade`, `leaderboard` Mingguan/Global, `profile` + koleksi Badge, serta `login`/`register`

## Fase 5: SEO Rank 1, Pengujian Keamanan, & Audit Antislop Mode 2
- [x] Verifikasi semua endpoint SEO (`sitemap.xml`, `robots.txt`, canonical, meta unik, JSON-LD valid di setiap halaman)
- [x] Tulis test suite PHPUnit lengkap (`tests/Unit/` & `tests/Feature/`: scoring TWK/TIU/TKP, passing grade CAT, anti-leak kunci jawaban, anti IDOR, path traversal, rate limiting, security headers, CSRF, SEO routes)
- [x] Jalankan **Audit Antislop Mode 2 (AFTER)** (`anti-slop/audit-001-2026-12-27.md`), terapkan seluruh perbaikan kode & dokumentasi (`#1-#6`, `#8-#12`), dan terbitkan laporan tindak lanjut (`anti-slop/audit-001-followup-2026-12-27.md`)
- [ ] Jalankan build Vite akhir, eksekusi `php artisan test` ulang, dan click-through visual/interaktif langsung di browser host pada desktop (1440px), tablet (768px), dan mobile (390px) (Temuan #7 / R-35)
