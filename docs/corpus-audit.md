# Audit Korpus Materi CPNS (`/mnt/D/CPNS`)

Laporan ini merangkum hasil pemindaian penuh seluruh berkas sumber di `/mnt/D/CPNS` (di luar direktori proyek `gocpns/`) oleh skrip `scripts/extract_cpns_catalog.py`. Setiap berkas telah diverifikasi melalui *magic bytes*, hash SHA-256, dan klasifikasi kategori/format agar seluruh koleksi dapat dipertanggungjawabkan secara transparan.

## Ringkasan Eksekutif

| Metrik | Jumlah |
| --- | ---: |
| Total berkas dipindai | 3,035 |
| Berkas valid diindeks ke `library_resources.json` | 3,002 |
| Berkas dikecualikan (berbahaya, korup, duplikat, atau promo) | 33 |
| Verifikasi keseimbangan (`diindeks + dikecualikan`) | 3,035 |
| Total ukuran korpus terindeks | 8.69 GB |
| Berkas dengan cuplikan teks terekstrak langsung | 2,332 |
| Waktu eksekusi pemindaian | 9.1 detik |

## Distribusi per Kategori (`category_slug`)

| Kategori | Slug | Jumlah Berkas |
| --- | --- | ---: |
| TWK (Tes Wawasan Kebangsaan) | `twk` | 442 |
| TIU (Tes Intelegensi Umum) | `tiu` | 725 |
| TKP (Tes Karakteristik Pribadi) | `tkp` | 148 |
| SKB (Seleksi Kompetensi Bidang) | `skb` | 754 |
| Tryout, SKD, & Paket Lengkap | `tryout` | 804 |
| Formasi & Panduan CPNS 2026 | `formasi_2026` | 16 |
| Regulasi, UU, & Ambang Batas BKN | `regulasi` | 62 |
| Psikotes, Wawancara, & TPA | `psikotes` | 51 |

## Distribusi per Format (`format_type`)

| Format | Jumlah Berkas |
| --- | ---: |
| `pdf` | 2,466 |
| `video` | 289 |
| `document` | 111 |
| `image` | 88 |
| `slide` | 27 |
| `archive` | 13 |
| `spreadsheet` | 8 |

## Distribusi MIME Type Terdeteksi via Magic Bytes

| MIME Type | Jumlah Berkas |
| --- | ---: |
| `application/pdf` | 2,466 |
| `video/mp4` | 270 |
| `application/vnd.openxmlformats-officedocument.wordprocessingml.document` | 92 |
| `image/jpeg` | 57 |
| `application/vnd.openxmlformats-officedocument.presentationml.presentation` | 25 |
| `image/png` | 24 |
| `application/msword` | 17 |
| `video/x-matroska` | 17 |
| `application/vnd.rar` | 11 |
| `application/vnd.openxmlformats-officedocument.spreadsheetml.sheet` | 7 |
| `image/webp` | 7 |
| `application/zip` | 2 |
| `audio/mpeg` | 2 |
| `application/vnd.ms-powerpoint` | 2 |
| `application/rtf` | 1 |
| `application/vnd.ms-excel` | 1 |
| `text/plain` | 1 |

## Ringkasan Alasan Pengecualian

| Alasan Pengecualian | Jumlah |
| --- | ---: |
| Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) | 27 |
| Berkas eksekusi berbahaya (.exe / Windows PE binary) diblokir demi keamanan | 2 |
| Gambar promosi kode voucher bimbel tanpa materi belajar CPNS | 1 |
| Gambar ajakan scan QR saluran WhatsApp tanpa materi belajar CPNS | 1 |
| Gambar promosi tautan saluran informasi tanpa materi belajar CPNS | 1 |
| Berkas paket aplikasi Android (.apk) pihak ketiga tidak terverifikasi diblokir demi keamanan | 1 |

## Daftar Lengkap Berkas yang Dikecualikan (33 Berkas, Sudah Dihapus Permanen)

> **Status Pembersihan (2026-12-27):** Seluruh 33 berkas di bawah ini telah diverifikasi lewat nama berkas dan SHA-256 lalu dihapus permanen dari `/mnt/D/CPNS` (membebaskan ruang **257,95 MB**). Kini 100% dari **3.002 berkas** yang tersisa di `/mnt/D/CPNS` terindeks aktif di GoCPNS.

| No | Nama Berkas | Ukuran (Byte) | SHA-256 (12 Karakter) | Alasan Pengecualian |
| ---: | --- | ---: | --- | --- |
| 1 | `ANALISA SOAL TIU.pdf` | 1,235,830 | `c01dfbdedfa7` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 2 | `BARIS DERET TIU.pdf` | 1,264,732 | `df940c67c925` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 3 | `CAT CPNS SKD _ SKB.exe` | 204,022,815 | `5da80bf2375e` | Berkas eksekusi berbahaya (.exe / Windows PE binary) diblokir demi keamanan |
| 4 | `FIGURAL.pdf` | 1,460,929 | `c36429682a07` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 5 | `PENALARAN LOGIS 2 [KHUSUS SOAL TIU].pdf` | 469,219 | `2063a4e5f87b` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 6 | `PENALARAN LOGIS 3 [KHUSUS SOAL TIU].pdf` | 1,133,335 | `ad1802bc42ff` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 7 | `PENALARAN LOGIS [KHUSUS SOAL TIU].pdf` | 1,936,599 | `a7d8435c6511` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 8 | `PERBANDINGAN.pdf` | 3,396,107 | `0780e59d8a4f` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 9 | `PROMO TRYOUT ALFAIZ (KODE = MHFPHY).jpg` | 984,392 | `2d6a5f088672` | Gambar promosi kode voucher bimbel tanpa materi belajar CPNS |
| 10 | `Salinan Ikuti Saluran WhatsApp [SCAN QR].png` | 69,014 | `1d3ca5860ab7` | Gambar ajakan scan QR saluran WhatsApp tanpa materi belajar CPNS |
| 11 | `Saluran Update Info Cpns.jpg` | 70,418 | `be698fe6faf1` | Gambar promosi tautan saluran informasi tanpa materi belajar CPNS |
| 12 | `SEMUA MATERI TIU.pdf` | 9,810,797 | `c14932df6a0a` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 13 | `SEMUA TTG TIU.pdf` | 944,376 | `fe4d7d882ccd` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 14 | `SKB CAT CPNS 2020.exe` | 10,594,485 | `e4f7bf0e6e0d` | Berkas eksekusi berbahaya (.exe / Windows PE binary) diblokir demi keamanan |
| 15 | `SOAL DAN PEMBAHASAN TIU.pdf` | 2,601,937 | `36657a7b6d93` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 16 | `SOAL TIU 10.pdf` | 6,462,054 | `ac7b677e8879` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 17 | `SOAL TIU 2 [KHUSUS SOAL TIU].pdf` | 309,842 | `1e4641ac2471` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 18 | `SOAL TIU 3.pdf` | 828,648 | `b59f9baa6cdf` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 19 | `SOAL TIU 4.pdf` | 653,833 | `91577f7217d0` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 20 | `SOAL TIU 5.pdf` | 505,299 | `2fd94418ee2b` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 21 | `SOAL TIU 6.pdf` | 558,673 | `f286c099a159` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 22 | `SOAL TIU 7.pdf` | 545,292 | `ee753a816e88` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 23 | `SOAL TIU 8.pdf` | 2,675,698 | `e60d5999a791` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 24 | `SOAL TIU 9.pdf` | 1,106,235 | `503d77e4e5c1` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 25 | `SOAL TIU ANALITIS.pdf` | 373,620 | `93d5e87fa4cd` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 26 | `SOAL TIU LENGKAP 2.pdf` | 1,173,964 | `0856fcc80231` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 27 | `SOAL TIU LENGKAP.pdf` | 619,073 | `38c8439a4a52` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 28 | `SOALTIU [KHUSUS SOAL TIU].pdf` | 569,074 | `41b23cbf1f09` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 29 | `SSCN CAT TERBARU 2018 (SFILE.MOBI).apk` | 12,953,504 | `775585df5891` | Berkas paket aplikasi Android (.apk) pihak ketiga tidak terverifikasi diblokir demi keamanan |
| 30 | `TIU SUB ALJABAR.pdf` | 120,079 | `8f61f8afe81b` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 31 | `TIU SUB ANALITIS.pdf` | 17,475 | `5fdadd180bd6` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 32 | `TIU SUB PELUANG.pdf` | 31,221 | `702737f15155` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |
| 33 | `TIU.pdf` | 983,765 | `019750f6526a` | Berkas korup (seluruh isi berupa byte nol 0x00, tidak dapat dibuka) |

## Catatan Penanganan Ekstensi Khusus (Magic Bytes)

- Berkas berekstensi `.id` (`04 - Cheat Sheet by Analitica.id`, `08 - Cheat Sheet by Analitica.id`) terdeteksi memiliki header `%PDF-1.3` sehingga diindeks sebagai `pdf` (`application/pdf`).
- Berkas berekstensi `.pdf_` dan `.docx_` terdeteksi valid sebagai PDF dan DOCX sehingga tetap diindeks penuh dengan MIME type sebenarnya.
- Beberapa berkas berekstensi `.png` (misalnya seri `CHEATSHEET TIU/TWK`) terdeteksi berformat `image/webp` atau `image/jpeg`, dan dicatat sesuai MIME type aktual agar peramban dapat merendernya dengan benar.
- Berkas `Sembilan_Program_Prioritas_Nawa_Cita_...enc` terdeteksi berheader `ID3` (`audio/mpeg`) dan berkas `-.png` terverifikasi berisi halaman resmi Nilai Ambang Batas Kebutuhan Khusus Kepmenpan RB sehingga tetap dipertahankan dengan judul bersih.
