# Master Task Checklist: GoCPNS

Daftar tugas menyeluruh pembangunan website **GoCPNS** (Laravel + MySQL + Docker + GSAP + SEO Rank 1 + Security Hardening).

## Fase 1: Fondasi Proyek, Docker, & Keamanan Inti
- [ ] Setup struktur proyek Laravel 12 di `/mnt/D/CPNS/gocpns`
- [ ] Buat konfigurasi Docker (`docker-compose.yml`, `docker/php/Dockerfile`, `docker/php/php.ini`, `docker/nginx/default.conf`, `.env.example`) siap jalan lokal & siap pindah ke Cloud MySQL
- [ ] Setup Vite + Tailwind CSS + Alpine.js + GSAP + font `Plus Jakarta Sans` & `JetBrains Mono`
- [ ] Implementasi Middleware `SecurityHeaders` (CSP, X-Frame-Options, nosniff, Referrer-Policy, Permissions-Policy), `EnsureGuestToken` (signed HTTP-only cookie), dan konfigurasi `RateLimiter`
- [ ] Buat komponen Logo C (`Monogram G-Kompas Nusantara`) dalam SVG inline, favicon SVG, dan gambar OG share

## Fase 2: Database MySQL, Ekstraksi & Bank Soal `/mnt/D/CPNS`
- [ ] Buat seluruh migrasi MySQL (`users`, `categories`, `topics`, `questions`, `study_materials`, `quiz_attempts`, `attempt_answers`, `badges`, `user_badges`, `faqs`) beserta index performa
- [ ] Buat Model Eloquent dengan `$fillable` & `$hidden` ketat (mencegah kebocoran kunci jawaban & mass assignment) + `QuizAttemptPolicy` (anti IDOR)
- [ ] Buat skrip `scripts/extract_cpns_catalog.py` untuk mengkatalogkan koleksi `/mnt/D/CPNS`
- [ ] Buat seeder terkurasi `CpnsContentSeeder`: 4 kategori (TWK, TIU, TKP, SKB), 20+ topik/stage, 160+ soal siap Tryout CAT 110 soal + latihan tiap sub-materi (termasuk bobot TKP 1-5 & pembahasan lengkap), 16+ artikel rangkuman materi, badge, dan FAQ nyata CPNS
- [ ] Buat perintah Artisan `php artisan gocpns:import-questions` untuk impor bank soal JSON/CSV baru secara aman

## Fase 3: Service Layer (Mesin Kuis, CAT BKN, Gamifikasi, Auth, SEO)
- [ ] Buat `QuizScoringService` (perhitungan skor server-side TWK/TIU/SKB +5/0 dan TKP 1-5)
- [ ] Buat `TryoutService` (generator 110 soal proporsi resmi 30 TWK / 35 TIU / 45 TKP, validasi batas waktu 100 menit, evaluasi Passing Grade BKN 65/80/166)
- [ ] Buat `GamificationService` (XP, combo multiplier, sistem level & Pangkat ASN, daily streak WIB, pencapaian badge otomatis, klaim riwayat guest saat login/register)
- [ ] Buat `SeoSchemaService` (generator JSON-LD `WebSite`, `Organization`, `BreadcrumbList`, `Quiz`, `LearningResource`, `Article`, `FAQPage`)
- [ ] Implementasi seluruh Controller (Home, Category, Quiz, Tryout, Material, PassingGrade, Leaderboard, Profile, Auth, Seo/Sitemap/Robots) dengan FormRequest validasi ketat

## Fase 4: Antarmuka Modular Nusantara Modern Tactile & Animasi GSAP
- [ ] Bangun sistem CSS modular (`tokens.css` Palet Gading Batik & Indigo Nusantara, `tactile.css` tombol & kartu 3D membal, aksesibilitas fokus & `prefers-reduced-motion`)
- [ ] Bangun Layout & Partials modular (`layouts/app`, `layouts/arena`, `partials/seo-head`, `partials/schema-jsonld`, `partials/navbar`, `partials/mobile-bottom-nav`, `partials/footer`, `partials/game-hud`)
- [ ] Bangun Halaman Utama & Navigasi Game (`home`, `quest-map`, `category` TWK/TIU/TKP/SKB) dengan tata letak universal responsive (desktop, tablet, mobile)
- [ ] Bangun Arena Latihan Stage (`quiz-play`, `quiz-result`) dengan Alpine.js + GSAP (transisi kartu soal, combo pulse, XP count-up, pembahasan instan, Web Audio SFX + mute)
- [ ] Bangun Arena Tryout CAT Resmi (`tryout-lobby`, `tryout-arena`, `tryout-result`) dengan split-view desktop 1-110 nomor + bottom-sheet mobile + keyboard shortcuts (`A-E`, panah, `R` ragu-ragu) + analisis grafik per kategori
- [ ] Bangun Perpustakaan Materi & SKB (`materials-index`, `material-show`), Kalkulator & Panduan `passing-grade`, `leaderboard` Mingguan/Global, `profile` + koleksi Badge, serta `login`/`register`

## Fase 5: SEO Rank 1, Pengujian Keamanan, & Audit Antislop Mode 2
- [ ] Verifikasi semua endpoint SEO (`sitemap.xml`, `robots.txt`, canonical, meta unik, JSON-LD valid di setiap halaman)
- [ ] Tulis dan jalankan test suite PHPUnit (scoring TWK/TIU/TKP, passing grade CAT, anti-leak kunci jawaban, anti IDOR, rate limiting, security headers, SEO routes)
- [ ] Jalankan verifikasi build & visual/interaktif di desktop, tablet, dan mobile (serta cek Docker compose build & startup)
- [ ] Jalankan **Audit Antislop Mode 2 (AFTER)**: buat `anti-slop/audit-001-2026-12-27.md` berisi daftar temuan bernomor + prioritas, tunggu pilihan perbaikan dari user, lalu perbaiki item yang dipilih
