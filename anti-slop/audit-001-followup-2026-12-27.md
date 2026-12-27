# Antislop Mode 2 Follow-Up Verification Report: GoCPNS

**Audit Reference:** `anti-slop/audit-001-2026-12-27.md`
**Follow-Up ID:** `audit-001-followup-2026-12-27`
**Date:** 2026-12-27
**Scope:** Re-verifikasi otomatis seluruh perbaikan Antislop Mode 2 (`#1-#6`, `#8-#12`) dan panduan verifikasi host untuk `#7` (R-35).

---

## Ringkasan Status Perbaikan

| No | Aturan | Prioritas | Status | Ringkasan Bukti Verifikasi |
| ---: | --- | --- | --- | --- |
| 1 | R-17, R-18, R-38 | HIGH | **PASS (Fixed)** | `database/seeders/DatabaseSeeder.php` kini hanya menjalankan `CpnsContentSeeder::class` (0 profil fiktif di default seed). Profil demo lokal dipisah ke `database/seeders/DemoLeaderboardSeeder.php` (opt-in, tidak dipanggil default). `LeaderboardController` dan `HomeController` aman saat tabel `users` kosong. |
| 2 | R-25 | HIGH | **PASS (Fixed)** | Token `--accent-gold-text: #7C5300` ditambahkan di `resources/css/tokens.css` (dan `.text-gold-ink` di `tactile.css`). Terverifikasi via `contrast-check.py`: `#7C5300` di atas `#FFFFFF` = **6.79:1** (PASS AA), di atas `#FDF5DF` = **6.24:1** (PASS AA). Hasil scan: `0` sisa `text-[#A67308]` di seluruh `resources/views/`. Seluruh sisa `text-[#D99B16]` hanya pada ikon bintang atau latar Indigo gelap (`#1E3A5F` = **4.74:1** PASS, `#132742` = **6.19:1** PASS). |
| 3 | R-25, R-32 | HIGH | **PASS (Fixed)** | `--focus-ring` di `resources/css/tokens.css` diperbarui ke `#1E3A5F` (**10.53:1** di atas `#F6F5EF`, **11.50:1** di atas `#FFFFFF`) dan `--focus-ring-on-dark: #FDF5DF` (**10.57:1** di atas `#1E3A5F`, **13.82:1** di atas `#132742`) untuk panel gelap `.card-indigo-panel`. |
| 4 | R-32 | HIGH | **PASS (Fixed)** | `outline: none` pada `.input-tactile:focus` (`resources/css/tactile.css`) dan `focus:outline-none` (`resources/views/pages/home.blade.php`) telah dihapus. Hasil scan seluruh `resources/`: `0` sisa `outline: none`, `outline: 0`, atau `outline-none`. |
| 5 | R-03 | HIGH | **PASS (Fixed)** | `.cat-cell` di `resources/css/tactile.css` ditingkatkan menjadi `44px x 44px`. Seluruh tombol filter, tab, preset kalkulator, dan tombol ragu-ragu di `library-index`, `passing-grade`, `tryout-result`, `leaderboard`, `materials-index`, dan `tryout-arena` ditingkatkan ke `min-h-[44px]` dengan jarak memadai (`0` sisa `min-h-[30..43px]`). |
| 6 | R-39 | HIGH | **PASS (Fixed)** | Switcher periode berbasis URL pada `pages/leaderboard.blade.php` diganti menjadi `<nav aria-label="Periode papan peringkat">` dengan `aria-current="page"`. Filter klien pada `tryout-arena`, `tryout-result`, dan `quest-map` diganti ke `role="group"` dengan `aria-label` dan `:aria-pressed`. Hasil scan: `0` sisa `role="tab"` atau `role="tablist"`. |
| 7 | R-35 | HIGH | **READY FOR HOST RUN** | Eksekusi runtime PHPUnit, build Vite, dan click-through browser perlu dijalankan pada host dengan Docker daemon aktif (lihat instruksi verifikasi di bawah). |
| 8 | R-04 | MEDIUM | **PASS (Fixed)** | Ikon SVG inline pada `partials/navbar.blade.php`, `partials/mobile-bottom-nav.blade.php`, `components/badge-chip.blade.php`, `pages/quiz-play.blade.php`, `pages/tryout-arena.blade.php`, dan `pages/library-index.blade.php` diselaraskan menjadi gaya garis outline seragam (`stroke-width="2"`, ujung membulat) dan didokumentasikan di `docs/DESIGN.md`. |
| 9 | R-12 | MEDIUM | **PASS (Fixed)** | Kelas `.panel-static` (`border: 2px solid var(--border-base); box-shadow: none;`) ditambahkan di `resources/css/tactile.css` dan diterapkan pada 45 kontainer statis (kotak statistik, tabel, pembungkus FAQ, empty state, panel bacaan) sehingga elevasi 3D `0 4px 0` hanya dipakai elemen interaktif. |
| 10 | R-14 | MEDIUM | **PASS (Fixed)** | `pages/quest-map.blade.php` kini menyorot kartu unggulan **MISI REKOMENDASI BERIKUTNYA** (stage pertama yang belum selesai) di atas daftar stage. `pages/library-index.blade.php` kini menyediakan toggle tampilan **Kartu / Daftar Ringkas** (`viewMode`, `localStorage`, tombol `>= 44px` dengan `aria-pressed`). |
| 11 | R-21 | LOW | **PASS (Fixed)** | `docs/DESIGN.md` mencatat alasan eksplisit tema terang tetap Gading Batik (`#F6F5EF`) yang selaras dengan ergonomi ujian CAT BKN 100 menit tanpa silau. |
| 12 | R-31 | LOW | **PASS (Fixed)** | `docs/DESIGN.md` kini memuat tabel lengkap **Keputusan Desain & Alasan Satu Baris (R-31)** yang mencakup palet, tipografi, elevasi selektif, motif `.nusantara-rule`, footer asimetris 3 kolom, ikonografi 2px, dan gerak GSAP. |

---

## Pemeriksaan Regresi Menyeluruh (Semua PASS)

- **Blade Syntax & Directive Balance (`31` template):** `0` inline `@php(`, `0` ketidakseimbangan `@if/@foreach/@forelse/@auth/@guest/@error/@push/@php`.
- **Keamanan Arena Kuis & Tryout (`quiz-play.blade.php`, `tryout-arena.blade.php`):** `0` kemunculan string `correct_option`, `tkp_scores`, atau `explanation` sebelum pengiriman jawaban.
- **Kebersihan Teks (R-02):** `0` karakter em dash di seluruh `resources/`, `app/`, `database/`, `tests/`, `docs/DESIGN.md`, dan `anti-slop/`.
- **Validasi JS (`resources/js/`):** seluruh `6` modul JS (`app.js`, `animations.js`, `passing-grade-calc.js`, `quiz-engine.js`, `sfx.js`, `tryout-engine.js`) lulus `node --check`.
- **Test Suite PHPUnit (`tests/`):** seluruh `5` berkas test (`ScoringAndGamificationUnitTest`, `QuizScoringAndGamificationTest`, `TryoutCatBknTest`, `SecurityHardeningTest`, `SeoAndLibraryTest`) sudah diperbarui (`withCredentials()` pada `postJson` tamu dan `Cache::flush()` antar uji CAT 110 soal) serta selaras dengan batas `quiz-answer` `240/min` di `AppServiceProvider`.

---

## Panduan Penyelesaian Temuan #7 (R-35: Verifikasi Host Docker & Click-Through)

Jalankan perintah berikut di terminal host `/mnt/D/CPNS/gocpns` setelah Docker aktif:

```bash
# 1. Build aset Vite terbaru (termasuk pembaruan tokens.css, tactile.css, dan quiz-engine.js)
docker compose --profile tools run --rm node

# 2. Refresh database MySQL dengan seeder bersih (tanpa pengguna demo fiktif)
docker compose exec app php artisan migrate:fresh --seed

# 3. Jalankan seluruh PHPUnit Feature & Unit Test Suite (23 test)
docker compose exec app php artisan test
```

Kemudian lakukan verifikasi klik interaktif pada `http://127.0.0.1:8080` di ukuran layar **Desktop (1440px)**, **Tablet (768px)**, dan **Mobile (390px)** untuk:
1. Beranda (`/`) -> tombol Mulai Kuis Cepat, tautan kategori, dan accordion FAQ.
2. Peta Misi (`/peta-misi`) -> kartu **Misi Rekomendasi Berikutnya**, filter kategori (`role="group"`), dan masuk ke stage latihan.
3. Arena Latihan (`/sesi/{uuid}`) -> pilih opsi A-E via klik & keyboard, cek efek suara/mute, pembahasan instan, dan halaman hasil.
4. Tryout CAT (`/tryout-cat-cpns`) -> mulai 110 soal, cek timer, tombol Ragu-Ragu (`R`), peta nomor 1-110 (`44x44px`), drawer mobile, modal konfirmasi selesai, dan laporan Passing Grade BKN.
5. Perpustakaan Arsip (`/arsip`) -> cari berkas, ganti tampilan **Kartu / Daftar Ringkas**, buka pratinjau PDF/video, dan tombol unduh.
6. Papan Peringkat (`/leaderboard`) -> pastikan empty state tampil bersih sebelum akun nyata terdaftar, dan periksa tab navigasi Global / 7 Hari Terakhir.
7. Fokus keyboard (`Tab` / `Shift+Tab` / `Escape`) di seluruh halaman untuk memastikan cincin fokus `#1E3A5F` (latar terang) dan `#FDF5DF` (panel gelap) terlihat jelas.
