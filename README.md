<div align="center">

<img src="public/favicon.svg" alt="Logo GoCPNS" width="84" height="84" />

# GoCPNS

**Platform Kuis Interaktif, Simulasi Tryout CAT BKN 110 Soal, dan Perpustakaan Arsip CPNS Bergaya Game Taktil**

![Laravel 12](https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP 8.3](https://img.shields.io/badge/PHP-8.3-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL 8](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![GSAP](https://img.shields.io/badge/GSAP-ScrollTrigger-88CE02?style=flat-square&logo=greensock&logoColor=white)
![PHPUnit](https://img.shields.io/badge/PHPUnit-23%2F23_Passed-15803D?style=flat-square&logo=phpunit&logoColor=white)

[Tampilan Aplikasi](#tampilan-aplikasi) &bull;
[Bank Soal & Korpus](#ringkasan-bank-soal--perpustakaan) &bull;
[Fitur Utama](#fitur-utama) &bull;
[Keamanan & Anti-Cheat](#arsitektur-keamanan--anti-cheat) &bull;
[Arsitektur SEO](#arsitektur-seo) &bull;
[Tech Stack](#tech-stack--struktur-proyek)

<br />

<img src="docs/screenshots/01-home-desktop.png" alt="Beranda GoCPNS Desktop" width="100%" />

</div>

---

## Tentang GoCPNS

**GoCPNS** mengubah persiapan seleksi CPNS dari tumpukan file PDF yang melelahkan menjadi pengalaman belajar bergaya game yang terstruktur, cepat, dan memuaskan. Mengusung arah desain **Nusantara Modern Tactile** (palet *Gading Batik & Indigo Nusantara*, ikon *Monogram G-Kompas Nusantara*, dan tipografi *Plus Jakarta Sans* + *JetBrains Mono*), GoCPNS dirancang agar nyaman dipakai belajar dalam durasi panjang di **desktop, tablet, maupun ponsel**.

---

## Tampilan Aplikasi

<table>
  <tr>
    <td width="50%" valign="top">
      <img src="docs/screenshots/02-quest-map.png" alt="Peta Misi Latihan CPNS" width="100%" />
      <p align="center"><strong>Peta Misi Bertahap (25 Stage)</strong><br />Jalur misi TWK, TIU, TKP, dan SKB dengan kartu <em>Misi Rekomendasi Berikutnya</em>, target bintang 1-3, dan filter jalur.</p>
    </td>
    <td width="50%" valign="top">
      <img src="docs/screenshots/03-tryout-cat.png" alt="Simulasi Tryout CAT SKD BKN Resmi" width="100%" />
      <p align="center"><strong>Simulasi Tryout CAT Resmi BKN</strong><br />110 soal (30 TWK, 35 TIU, 45 TKP), timer 100 menit tervalidasi server, fitur ragu-ragu, dan pintasan keyboard desktop.</p>
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top">
      <img src="docs/screenshots/04-library-archive.png" alt="Perpustakaan 1.863 Arsip Belajar CPNS" width="100%" />
      <p align="center"><strong>Perpustakaan 1.863 Arsip CPNS (~820 MB)</strong><br />Pencarian judul &amp; isi, filter kategori dan format (PDF, Dokumen, Infografis, Slide, Spreadsheet), pagination taktil, serta mode Kartu &amp; Daftar Ringkas.</p>
    </td>
    <td width="50%" valign="top">
      <img src="docs/screenshots/05-passing-grade.png" alt="Kalkulator Passing Grade SKD BKN" width="100%" />
      <p align="center"><strong>Kalkulator Passing Grade BKN</strong><br />Simulasi kelulusan interaktif lintas jalur Umum, Cumlaude, Diaspora, Disabilitas, dan Putra/Putri Papua.</p>
    </td>
  </tr>
</table>

### Universal Responsive (Desktop, Tablet, & Ponsel)

<table>
  <tr>
    <td width="34%" align="center" valign="top">
      <img src="docs/screenshots/06-mobile-home.png" alt="Tampilan Mobile GoCPNS" width="260" />
    </td>
    <td width="66%" valign="top">
      <h4>Satu Pengalaman Utuh di Semua Perangkat</h4>
      <ul>
        <li><strong>Desktop &amp; Laptop:</strong> Tata letak lapang 2-kolom saat Tryout CAT (panel soal di kiri, peta nomor 1-110 dan timer sticky di kanan) ditambah pintasan keyboard (<code>A</code>-<code>E</code> pilih opsi, panah pindah soal, <code>R</code> tandai ragu-ragu).</li>
        <li><strong>Tablet:</strong> Grid adaptif 2-kolom dengan proporsi baca yang seimbang.</li>
        <li><strong>Ponsel:</strong> Navigasi bawah 5 menu utama (<em>Beranda, Misi, Tryout, Arsip, Peringkat</em>), peta nomor CAT berbentuk bottom-sheet, target sentuh minimal <code>44x44px</code>, dan bebas horizontal overflow.</li>
        <li><strong>Animasi GSAP 60fps:</strong> Staggered hero opening, animasi count-up angka &amp; XP saat halaman dibuka, pengisian progress bar XP berbasis GPU <code>scaleX</code>, efek float halus pada lencana fokal, scroll-reveal, serta dukungan penuh <code>prefers-reduced-motion</code>.</li>
      </ul>
    </td>
  </tr>
</table>

---

## Ringkasan Bank Soal & Perpustakaan

| Komponen Konten | Jumlah | Cakupan |
| --- | ---: | --- |
| **TWK** (Tes Wawasan Kebangsaan) | **519 soal** | 8 stage: Pancasila, UUD 1945, NKRI, Bhinneka Tunggal Ika, Nasionalisme, Bela Negara, Integritas, Bahasa Indonesia |
| **TIU** (Tes Intelegensia Umum) | **272 soal** | 6 stage: Analogi Verbal, Silogisme, Deret Angka, Aritmatika & Himpunan, Perbandingan & Kecepatan, Peluang & Figural |
| **TKP** (Tes Karakteristik Pribadi) | **185 soal** | 6 stage: Pelayanan Publik, Jejaring Kerja, Sosial Budaya, TIK, Profesionalisme, Anti Radikalisme *(skala bobot 1-5)* |
| **SKB** (Seleksi Kompetensi Bidang) | **250 soal** | 5 rumpun: Pranata Komputer/TI, Pendidik/Guru, Kesehatan, Hukum & Kejaksaan, Administrasi & Kebijakan Publik |
| **Total Bank Soal Interaktif** | **1.226 soal** | Dilengkapi kunci jawaban, pembahasan, dan dukungan impor CLI JSON |
| **Perpustakaan Arsip (`/arsip`)** | **1.863 berkas (~820 MB)** | 1.681 PDF, 90 dokumen, 70 infografis/cheat sheet, 14 slide, 8 spreadsheet *(ringkas di bawah 1 GB, pembaca inline)* |
| **Rangkuman Materi & FAQ** | **22 artikel & 40 FAQ** | Terstruktur per kategori untuk belajar cepat dan penguatan SEO |

---

## Fitur Utama

### Mekanik Game & Standar Penilaian Resmi BKN
- **Penilaian Asli BKN:** TWK, TIU, dan SKB bernilai `+5` untuk jawaban benar dan `0` untuk salah/kosong; TKP memakai bobot asli `1` sampai `5` di setiap pilihan A-E.
- **Evaluasi Passing Grade Otomatis:** Memeriksa ambang batas resmi secara bersamaan (**TWK 65**, **TIU 80**, **TKP 166**).
- **XP, Combo, & 6 Tingkat Pangkat ASN:** Jawaban benar beruntun memicu pengganda XP (`x1.5` di combo 3+, `x2` di combo 5+), menaikkan level dari *Calon Pejuang* -> *Pelamar Siaga* -> *Analis Muda* -> *Pranata Ahli* -> *Kepala Bidang* -> *Pejabat Utama Nusantara*.
- **Daily Streak, 8 Badge, & Papan Peringkat:** Melacak streak harian (WIB), membuka 8 lencana pencapaian otomatis, serta menampilkan papan peringkat mingguan dan global berbasis skor peserta asli.
- **Mode Tamu Tanpa Login (Guest-First):** Pengunjung langsung bisa mengerjakan stage maupun Tryout tanpa wajib daftar; progres tamu otomatis diklaim ke akun saat mendaftar atau masuk.
- **Efek Suara Web Audio (Opsional):** Umpan balik audio sintetis ringan saat menjawab benar, salah, atau naik combo dengan tombol mute instan.

---

## Arsitektur Keamanan & Anti-Cheat

| Lapisan Proteksi | Implementasi di GoCPNS |
| --- | --- |
| **Anti-Bocoran Kunci Soal** | Field `correct_option`, `tkp_scores`, dan `explanation` dikunci di `$hidden` Model `Question` dan tidak pernah dikirim ke browser sebelum jawaban disubmit. |
| **Server-Side Scoring & Timer** | Skor, combo, XP, kelulusan passing grade, dan batas waktu 100 menit Tryout CAT 100% dihitung dan diverifikasi oleh server Laravel. |
| **Proteksi IDOR** | Sesi kuis menggunakan `uuid` acak dan dilindungi `QuizAttemptPolicy` (cocok dengan akun login atau hash SHA-256 dari cookie tamu terenkripsi HTTP-only). |
| **Proteksi Streaming Berkas** | `LibraryFileService` hanya melayani berkas terdaftar di database dengan validasi `realpath()`, allowlist MIME ketat, dan blokir file eksekusi. |
| **Hardening Web & Autentikasi** | Eloquent parameterized queries (anti SQLi), Blade auto-escaping (anti XSS), CSRF token wajib, HTTP Security Headers (`CSP`, `X-Frame-Options: DENY`, `nosniff`, `Referrer-Policy`, `Permissions-Policy`), serta Rate Limiting pada login, registrasi, kuis, dan streaming. |

---

## Arsitektur SEO

- **Full Server-Side Rendering (Blade SSR):** Seluruh halaman pilar (`/`, `/peta-misi`, `/twk`, `/tiu`, `/tkp`, `/skb`, `/tryout-cat-cpns`, `/passing-grade-cpns`, `/materi`, `/arsip`) dan halaman klaster topik/materi di-render utuh di HTML pertama.
- **Structured Data (JSON-LD Dinamis):** Menyisipkan skema valid `WebSite`, `Organization`, `BreadcrumbList`, `Quiz`, `LearningResource`, `Article`, dan `FAQPage`.
- **Indexing Otomatis:** Dynamic `/sitemap.xml` langsung dari database MySQL dan `/robots.txt` yang menjaga halaman sesi privat & API di luar indeks mesin pencari.

---

## Tech Stack & Struktur Proyek

| Lapisan | Teknologi |
| --- | --- |
| **Backend** | Laravel 12, PHP 8.3 |
| **Database** | MySQL 8.0 |
| **Frontend & Animasi** | Blade SSR Modular, Tailwind CSS 3.4, Alpine.js, GSAP + ScrollTrigger, Vite 6 |
| **Kontainerisasi** | Docker Compose (Nginx, PHP-FPM non-root, MySQL 8, Node) |
| **Pengujian** | PHPUnit 11 (`23 passed`, `536 assertions` mencakup unit, CAT, keamanan, dan SEO) |

<details>
<summary><strong>Lihat Struktur Folder Proyek</strong></summary>

```text
gocpns/
├── app/
│   ├── Console/Commands/    # Perintah CLI impor soal JSON tervalidasi
│   ├── Http/
│   │   ├── Controllers/     # Controller SSR, API kuis/tryout, arsip, & SEO
│   │   ├── Middleware/      # SecurityHeaders & EnsureGuestToken
│   │   └── Requests/        # Validasi FormRequest ketat
│   ├── Models/              # Model Eloquent dengan $fillable & $hidden
│   ├── Policies/            # QuizAttemptPolicy (anti IDOR)
│   └── Services/            # QuizScoring, Tryout, Gamification, LibraryFile, SeoSchema
├── database/
│   ├── data/                # Dataset JSON soal, materi, arsip, & FAQ
│   ├── migrations/          # Skema tabel MySQL 8 berindeks
│   └── seeders/             # CpnsContentSeeder idempoten
├── docs/
│   ├── screenshots/         # Galeri tampilan desktop & mobile GoCPNS
│   ├── specs/               # Spesifikasi desain sistem
│   ├── DESIGN.md            # Token warna, tipografi, & aturan desain
│   ├── corpus-audit.md      # Laporan audit penuh 3.035 berkas sumber
│   └── task.md              # Daftar progres pembangunan proyek
├── resources/
│   ├── css/                 # Token Nusantara Tactile, tombol 3D, aksesibilitas
│   ├── js/                  # Mesin kuis, CAT 110 soal, animasi GSAP, Web Audio SFX
│   └── views/               # Layout, partials, komponen, dan 18 halaman Blade modular
├── routes/                  # Rute web SEO silo & API JSON terproteksi CSRF
├── scripts/                 # Skrip Python audit korpus & ekstraktor soal PDF
└── tests/                   # Suite PHPUnit (scoring, CAT, keamanan, & SEO)
```

</details>
