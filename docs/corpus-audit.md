# Audit Korpus Materi CPNS (`/mnt/D/CPNS`)

Laporan ini merangkum hasil pemindaian penuh seluruh berkas sumber di `/mnt/D/CPNS` (di luar direktori proyek `gocpns/`) oleh skrip `scripts/extract_cpns_catalog.py`. Setiap berkas telah diverifikasi melalui *magic bytes*, hash SHA-256, dan klasifikasi kategori/format agar seluruh koleksi dapat dipertanggungjawabkan secara transparan.

## Ringkasan Eksekutif

| Metrik | Jumlah |
| --- | ---: |
| Total berkas dipindai | 1,863 |
| Berkas valid diindeks ke `library_resources.json` | 1,863 |
| Berkas dikecualikan (berbahaya, korup, duplikat, atau promo) | 0 |
| Verifikasi keseimbangan (`diindeks + dikecualikan`) | 1,863 |
| Total ukuran korpus terindeks | 0.80 GB |
| Berkas dengan cuplikan teks terekstrak langsung | 1,683 |
| Waktu eksekusi pemindaian | 6.2 detik |

## Distribusi per Kategori (`category_slug`)

| Kategori | Slug | Jumlah Berkas |
| --- | --- | ---: |
| TWK (Tes Wawasan Kebangsaan) | `twk` | 332 |
| TIU (Tes Intelegensi Umum) | `tiu` | 338 |
| TKP (Tes Karakteristik Pribadi) | `tkp` | 118 |
| SKB (Seleksi Kompetensi Bidang) | `skb` | 600 |
| Tryout, SKD, & Paket Lengkap | `tryout` | 403 |
| Formasi & Panduan CPNS 2026 | `formasi_2026` | 13 |
| Regulasi, UU, & Ambang Batas BKN | `regulasi` | 36 |
| Psikotes, Wawancara, & TPA | `psikotes` | 23 |

## Distribusi per Format (`format_type`)

| Format | Jumlah Berkas |
| --- | ---: |
| `pdf` | 1,681 |
| `document` | 90 |
| `image` | 70 |
| `slide` | 14 |
| `spreadsheet` | 8 |

## Distribusi MIME Type Terdeteksi via Magic Bytes

| MIME Type | Jumlah Berkas |
| --- | ---: |
| `application/pdf` | 1,681 |
| `application/vnd.openxmlformats-officedocument.wordprocessingml.document` | 75 |
| `image/jpeg` | 56 |
| `application/msword` | 14 |
| `application/vnd.openxmlformats-officedocument.presentationml.presentation` | 12 |
| `application/vnd.openxmlformats-officedocument.spreadsheetml.sheet` | 7 |
| `image/png` | 7 |
| `image/webp` | 7 |
| `application/vnd.ms-powerpoint` | 2 |
| `application/vnd.ms-excel` | 1 |
| `text/plain` | 1 |

## Ringkasan Alasan Pengecualian

| Alasan Pengecualian | Jumlah |
| --- | ---: |

## Daftar Lengkap Berkas yang Dikecualikan (0 Berkas)

| No | Nama Berkas | Ukuran (Byte) | SHA-256 (12 Karakter) | Alasan Pengecualian |
| ---: | --- | ---: | --- | --- |

## Catatan Penanganan Ekstensi Khusus (Magic Bytes)

- Berkas berekstensi `.id` (`04 - Cheat Sheet by Analitica.id`, `08 - Cheat Sheet by Analitica.id`) terdeteksi memiliki header `%PDF-1.3` sehingga diindeks sebagai `pdf` (`application/pdf`).
- Berkas berekstensi `.pdf_` dan `.docx_` terdeteksi valid sebagai PDF dan DOCX sehingga tetap diindeks penuh dengan MIME type sebenarnya.
- Beberapa berkas berekstensi `.png` (misalnya seri `CHEATSHEET TIU/TWK`) terdeteksi berformat `image/webp` atau `image/jpeg`, dan dicatat sesuai MIME type aktual agar peramban dapat merendernya dengan benar.
- Berkas `Sembilan_Program_Prioritas_Nawa_Cita_...enc` terdeteksi berheader `ID3` (`audio/mpeg`) dan berkas `-.png` terverifikasi berisi halaman resmi Nilai Ambang Batas Kebutuhan Khusus Kepmenpan RB sehingga tetap dipertahankan dengan judul bersih.
