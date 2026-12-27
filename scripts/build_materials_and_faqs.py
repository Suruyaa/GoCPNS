#!/usr/bin/env python3
"""
Builds and validates:
  - database/data/questions_curated.json (197 curated verified questions)
  - database/data/study_materials.json (22 rich SEO study articles)
  - database/data/faqs.json (40 real CPNS FAQs across 8 page_keys)
"""

from __future__ import annotations

import collections
import json
import sys
from pathlib import Path
from typing import Any

from build_questions_twk_tiu import get_tiu_questions, get_twk_questions
from build_questions_tkp_skb import get_skb_questions, get_tkp_questions

DATA_DIR = Path("/mnt/D/CPNS/gocpns/database/data")


def build_study_materials() -> list[dict[str, Any]]:
    """22 SEO-grade study material articles grounded in real files from /mnt/D/CPNS."""
    return [
        # === TWK (6 artikel) ===
        {
            "category_slug": "twk",
            "topic_slug": "pancasila",
            "slug": "pancasila-ideologi-terbuka-dan-pengamalan-butir-sila",
            "title": "Panduan Lengkap Pancasila: Ideologi Terbuka, Kedudukan, dan Pengamalan 5 Sila",
            "excerpt": "Pahami perbedaan nilai dasar, instrumental, dan praksis Pancasila serta cara cepat membedakan pengamalan tiap sila dalam soal penalaran TWK CPNS.",
            "content_sections": [
                {
                    "heading": "Kedudukan Pancasila dalam Sistem Ketatanegaraan",
                    "body": "Pancasila berkedudukan sebagai dasar negara, pandangan hidup bangsa, serta sumber dari segala sumber hukum negara sebagaimana ditegaskan dalam Pasal 2 UU Nomor 12 Tahun 2011. Dalam soal TWK terbaru, peserta tidak lagi sekadar diminta menghafal bunyi sila, melainkan menganalisis penerapan nyata dalam kasus pelayanan publik dan kehidupan bermasyarakat.",
                    "bullets": [
                        "Dimensi Idealis: cita-cita luhur yang terkandung dalam kelima sila dan bersifat tetap.",
                        "Dimensi Normatif: penjabaran nilai Pancasila ke dalam UUD 1945 dan peraturan perundang-undangan.",
                        "Dimensi Realistis: berakar dari realitas budaya bangsa dan mampu menjawab tantangan zaman.",
                    ],
                },
                {
                    "heading": "Trik Cepat Membedakan Pengamalan Sila 2 dan Sila 5",
                    "body": "Peserta CPNS paling sering tertukar antara sila kedua (Kemanusiaan yang Adil dan Beradab) dengan sila kelima (Keadilan Sosial bagi Seluruh Rakyat Indonesia). Gunakan kata kunci objek dan ruang lingkup tindakannya.",
                    "bullets": [
                        "Sila 2 berfokus pada hak asasi manusia, martabat individu, empati kemanusiaan, dan kesetaraan derajat antarmanusia.",
                        "Sila 5 berfokus pada keseimbangan hak dan kewajiban sosial, keadilan distribusi kesejahteraan, gaya hidup sederhana, serta tidak menyalahgunakan fasilitas umum.",
                        "Sila 4 selalu menekankan proses musyawarah mufakat, menghargai perbedaan pendapat, dan melaksanakan hasil keputusan bersama dengan tanggung jawab.",
                    ],
                },
                {
                    "heading": "Sejarah Perumusan dan Perubahan Piagam Jakarta",
                    "body": "Rumusan Pancasila lahir melalui sidang BPUPKI (29 Mei sampai 1 Juni 1945), dirumuskan Panitia Sembilan dalam Piagam Jakarta (22 Juni 1945), dan disahkan secara konstitusional oleh PPKI pada 18 Agustus 1945 dengan perubahan frasa sila pertama menjadi Ketuhanan Yang Maha Esa demi persatuan bangsa.",
                    "bullets": [
                        "1 Juni 1945: pidato Ir. Soekarno memperkenalkan istilah Pancasila, Trisila, dan Ekasila (gotong royong).",
                        "22 Juni 1945: Piagam Jakarta disepakati oleh Panitia Sembilan.",
                        "18 Agustus 1945: PPKI mengesahkan UUD 1945 beserta rumusan resmi Pancasila dalam Pembukaan alinea keempat.",
                    ],
                },
            ],
            "reading_minutes": 7,
            "source_reference": "Viracun - TWK Pilar Negara Pancasila.pdf & (BARU) Ringaksan (Butir dan Kedudukan Pancasila).pdf",
            "seo_title": "Materi TWK Pancasila CPNS: Ideologi Terbuka & Pengamalan Sila",
            "seo_description": "Rangkuman lengkap TWK Pancasila CPNS membahas kedudukan hukum, tiga dimensi ideologi terbuka, sejarah perumusan, serta trik cepat membedakan pengamalan 5 sila.",
        },
        {
            "category_slug": "twk",
            "topic_slug": "uud-1945",
            "slug": "amandemen-uud-1945-dan-kewenangan-lembaga-negara",
            "title": "Rangkuman Amandemen UUD 1945, Pasal Favorit CPNS, dan Kewenangan Lembaga Negara",
            "excerpt": "Pelajari poin kunci empat kali amandemen UUD 1945, mekanisme checks and balances antara Presiden, DPR, MA, dan MK, serta daftar pasal yang paling sering diujikan.",
            "content_sections": [
                {
                    "heading": "Ringkasan Empat Kali Perubahan UUD 1945 (1999-2002)",
                    "body": "Amandemen UUD 1945 dilakukan sebanyak empat kali oleh MPR tanpa mengubah Pembukaan UUD 1945 dan tetap mempertahankan bentuk Negara Kesatuan Republik Indonesia (Pasal 37 ayat 5).",
                    "bullets": [
                        "Amandemen I (1999): pembatasan kekuasaan Presiden (maksimal dua periode, Pasal 7) dan penguatan peran legislasi DPR.",
                        "Amandemen II (2000): otonomi daerah (Pasal 18), perluasan jaminan HAM (Pasal 28A-28J), serta pertahanan keamanan (Pasal 30).",
                        "Amandemen III (2001): kedaulatan rakyat menurut UUD (Pasal 1 ayat 2), pembentukan DPD, Mahkamah Konstitusi (MK), dan Komisi Yudisial (KY).",
                        "Amandemen IV (2002): penyempurnaan MPR, anggaran pendidikan minimal 20% (Pasal 31 ayat 4), serta penghapusan DPA.",
                    ],
                },
                {
                    "heading": "Perbedaan Kewenangan Mahkamah Agung dan Mahkamah Konstitusi",
                    "body": "Soal TWK kerap menguji ketelitian peserta membedakan ruang lingkup pengujian peraturan (judicial review) dan pertimbangan hak prerogatif Presiden.",
                    "bullets": [
                        "Mahkamah Agung (Pasal 24A): mengadili kasasi, menguji peraturan di bawah undang-undang terhadap undang-undang, dan memberi pertimbangan grasi serta rehabilitasi.",
                        "Mahkamah Konstitusi (Pasal 24C): menguji undang-undang terhadap UUD 1945, memutus sengketa lembaga negara, pembubaran parpol, sengketa hasil pemilu, serta wajib memutus pendapat DPR soal pemakzulan.",
                        "DPR (Pasal 14 ayat 2): memberi pertimbangan kepada Presiden dalam pemberian amnesti dan abolisi.",
                    ],
                },
            ],
            "reading_minutes": 8,
            "source_reference": "Viracun - TWK Pilar Negara UUD 1945.pdf & -Modul 4- Amandemen UUD 1945 - Tujuan dan Perubahannya -bimbelskd2021-.pdf",
            "seo_title": "Materi TWK UUD 1945 CPNS: Amandemen & Kewenangan Lembaga Negara",
            "seo_description": "Rangkuman materi TWK UUD 1945 lengkap: poin 4 kali amandemen, pasal favorit CPNS, perbedaan kewenangan MA dan MK, serta hak prerogatif Presiden.",
        },
        {
            "category_slug": "twk",
            "topic_slug": "nkri",
            "slug": "wawasan-nusantara-deklarasi-djuanda-dan-otonomi-daerah",
            "title": "NKRI, Wawasan Nusantara, Deklarasi Djuanda, dan Pembagian Urusan Pemerintahan",
            "excerpt": "Kuasai materi pilar NKRI mencakup batas terluar Indonesia, Deklarasi Djuanda 1957, sistem presidensial, dan 6 urusan pemerintahan absolut menurut UU 23/2014.",
            "content_sections": [
                {
                    "heading": "Deklarasi Djuanda dan Konsep Negara Kepulauan",
                    "body": "Sebelum 1957, wilayah laut Indonesia dibatasi aturan kolonial selebar 3 mil dari garis pantai sehingga laut antar-pulau berstatus perairan internasional. Deklarasi Djuanda 13 Desember 1957 menyatukan seluruh perairan antar-pulau sebagai bagian sah wilayah kedaulatan NKRI.",
                    "bullets": [
                        "Diakui dunia internasional melalui Konvensi Hukum Laut PBB (UNCLOS) 1982 dan diratifikasi Indonesia lewat UU No. 17 Tahun 1985.",
                        "Batas terluar Indonesia: Pulau Rondo/Weh (barat), Merauke (timur), Pulau Miangas (utara), dan Pulau Rote/Ndana (selatan).",
                        "Pasal 25A UUD 1945 mengukuhkan NKRI sebagai negara kepulauan yang berciri Nusantara.",
                    ],
                },
                {
                    "heading": "Enam Urusan Pemerintahan Absolut Pusat (UU No. 23 Tahun 2014)",
                    "body": "Dalam sistem negara kesatuan dengan otonomi luas, tidak semua urusan diserahkan ke pemerintah daerah. Enam urusan strategis tetap dipegang penuh oleh Pemerintah Pusat.",
                    "bullets": [
                        "Politik luar negeri, pertahanan, dan keamanan.",
                        "Yustisi (peradilan), moneter dan fiskal nasional, serta urusan agama.",
                        "Di luar enam bidang tersebut, terdapat urusan konkuren (wajib pelayanan dasar, wajib non-pelayanan dasar, dan pilihan) yang dibagi antara pusat, provinsi, dan kabupaten/kota.",
                    ],
                },
            ],
            "reading_minutes": 6,
            "source_reference": "Viracun - TWK Pilar Negara NKRI & BTI.pdf & UU Nomor 23 Tahun 2014.pdf",
            "seo_title": "Materi TWK NKRI CPNS: Wawasan Nusantara & Otonomi Daerah",
            "seo_description": "Pelajari materi TWK NKRI CPNS: Deklarasi Djuanda 1957, pulau terluar Indonesia, sistem presidensial, dan enam urusan pemerintahan absolut UU 23/2014.",
        },
        {
            "category_slug": "twk",
            "topic_slug": "bhinneka-tunggal-ika",
            "slug": "bhinneka-tunggal-ika-lambang-garuda-dan-toleransi-aktif",
            "title": "Bhinneka Tunggal Ika: Makna Lambang Negara, Asas Konvergen, dan Ancaman Keberagaman",
            "excerpt": "Pelajari sejarah semboyan Bhinneka Tunggal Ika dari Kitab Sutasoma, makna setiap helai bulu Garuda Pancasila, serta sikap yang mengancam persatuan bangsa.",
            "content_sections": [
                {
                    "heading": "Asal Usul dan Prinsip Bhinneka Tunggal Ika",
                    "body": "Semboyan Bhinneka Tunggal Ika diambil dari Kakawin Sutasoma karya Mpu Tantular pada masa Kerajaan Majapahit. Prinsip ini bersifat konvergen (mengarah pada titik temu persatuan), inklusif, tidak sektarian, dan menghormati keberagaman tanpa menyeragamkan identitas daerah.",
                    "bullets": [
                        "Garuda Pancasila dirancang Sultan Hamid II dan resmi digunakan pada Sidang Kabinet RIS 11 Februari 1950.",
                        "Jumlah bulu: 17 pada sayap, 8 pada ekor, 19 pada pangkal ekor, dan 45 pada leher (17-8-1945).",
                        "Pasal 18B ayat (2) UUD 1945 mengakui dan menghormati masyarakat hukum adat beserta hak tradisionalnya.",
                    ],
                },
                {
                    "heading": "Sikap yang Mengancam Keberagaman",
                    "body": "Soal penalaran TWK sering menyajikan studi kasus konflik horizontal untuk menguji kepekaan peserta terhadap sikap yang bertentangan dengan Bhinneka Tunggal Ika.",
                    "bullets": [
                        "Etnosentrisme: menilai budaya lain dengan standar budaya sendiri dan merasa paling unggul.",
                        "Primordialisme sempit: fanatisme berlebihan pada ikatan suku, daerah, atau golongan sejak lahir.",
                        "Stereotip dan prasangka sosial: pelabelan negatif terhadap kelompok tertentu tanpa bukti objektif.",
                    ],
                },
            ],
            "reading_minutes": 5,
            "source_reference": "011 - Latihan Soal Bhineka Tunggal Ika 3 by @sahabatcpns.pdf & [gambar] Sikap mengancam keberagaman.png",
            "seo_title": "Materi TWK Bhinneka Tunggal Ika: Makna Garuda & Toleransi CPNS",
            "seo_description": "Rangkuman lengkap TWK Bhinneka Tunggal Ika CPNS: Kitab Sutasoma, makna jumlah bulu Garuda Pancasila, asas konvergen, dan ancaman keberagaman.",
        },
        {
            "category_slug": "twk",
            "topic_slug": "nasionalisme",
            "slug": "nasionalisme-bela-negara-dan-integritas-asn",
            "title": "Nasionalisme, 5 Nilai Bela Negara, dan 9 Nilai Integritas ASN (Jumat Bersepeda KK)",
            "excerpt": "Bedah perbedaan nasionalisme, patriotisme, dan bela negara lengkap dengan 9 nilai integritas KPK serta aturan netralitas ASN dalam pemilu dan pilkada.",
            "content_sections": [
                {
                    "heading": "Membedakan Nasionalisme, Patriotisme, dan Bela Negara",
                    "body": "Ketiga konsep ini saling berkaitan erat namun memiliki fokus berbeda saat muncul dalam soal studi kasus HOTS TWK.",
                    "bullets": [
                        "Nasionalisme: paham dan kesadaran cinta tanah air yang melampaui sekat suku/golongan serta tetap menghormati bangsa lain (bukan chauvinisme).",
                        "Patriotisme: sikap gagah berani, pantang menyerah, dan rela berkorban demi kejayaan serta keselamatan bangsa.",
                        "Bela Negara (Pasal 27 ayat 3 UUD 1945 & UU 23/2019): sikap dan perilaku warga negara yang dijiwai 5 nilai dasar, termasuk pengabdian sesuai profesi menghadapi ancaman nonmiliter.",
                    ],
                },
                {
                    "heading": "9 Nilai Integritas KPK dan Netralitas ASN",
                    "body": "Integritas berarti keselarasan antara pikiran, ucapan, dan perbuatan meskipun tidak ada yang mengawasi. ASN wajib memahami 9 nilai integritas KPK serta batas waktu pelaporan gratifikasi.",
                    "bullets": [
                        "Inti: Jujur, Disiplin, Tanggung Jawab.",
                        "Sikap: Adil, Berani, Peduli.",
                        "Etos Kerja: Kerja Keras, Mandiri, Sederhana.",
                        "Gratifikasi wajib dilaporkan ke KPK maksimal 30 hari kerja (Pasal 12C UU 20/2001), dan ASN dilarang menunjukkan simbol keberpihakan politik di media sosial maupun ruang publik.",
                    ],
                },
            ],
            "reading_minutes": 7,
            "source_reference": "012 - Trik Nasionalisme.pdf, 06 - 9 Aspek Integritas dan Tips Menjawab.pdf & (BARU) Netralitas ASN dlm Pilkada dan 16 Larangan.pdf",
            "seo_title": "Materi TWK Nasionalisme, Bela Negara & 9 Nilai Integritas ASN",
            "seo_description": "Panduan cepat membedakan nasionalisme, patriotisme, 5 nilai bela negara, 9 nilai integritas KPK, aturan gratifikasi 30 hari, dan netralitas ASN.",
        },
        {
            "category_slug": "twk",
            "topic_slug": "bahasa-indonesia",
            "slug": "bahasa-indonesia-eyd-v-kalimat-efektif-dan-kata-baku",
            "title": "Cheat Sheet Bahasa Indonesia TWK: EYD Edisi V, Kalimat Efektif, dan Daftar Kata Baku",
            "excerpt": "Ringkasan praktis aturan EYD Edisi V, ciri kalimat efektif bebas pleonasme, penulisan gabungan kata berimbuhan, dan teknik cepat menentukan gagasan utama paragraf.",
            "content_sections": [
                {
                    "heading": "Kata Baku yang Paling Sering Keluar di SKD CPNS",
                    "body": "Soal Bahasa Indonesia pada TWK sering menguji ketelitian ejaan kata serapan dan gabungan kata berimbuhan. Membiasakan mata dengan pasangan baku dan tidak baku membantu menjawab dalam hitungan detik.",
                    "bullets": [
                        "Baku: apotek, analisis, risiko, praktik, sistem, autentik, izin, jadwal, karier, kuitansi, nasihat, objektif, kualitas, teknologi, trotoar.",
                        "Gabungan kata tanpa konfiks ditulis terpisah: kerja sama, tanggung jawab, tanda tangan, terima kasih, bertanggung jawab.",
                        "Gabungan kata berkonfiks (awalan + akhiran sekaligus) ditulis serangkai: menggarisbawahi, menindaklanjuti, mempertanggungjawabkan.",
                    ],
                },
                {
                    "heading": "Syarat Kalimat Efektif dan Cara Membaca Paragraf Cepat",
                    "body": "Kalimat efektif harus memiliki kejelasan struktur minimal Subjek dan Predikat, bebas pemborosan kata (pleonasme), serta menggunakan konjungsi intrakalimat secara tepat.",
                    "bullets": [
                        "Hindari preposisi (di, ke, dari, bagi, untuk, dalam) tepat sebelum subjek karena menghilangkan fungsi subjek kalimat.",
                        "Jangan menggabungkan dua konjungsi bermakna sama atau bertentangan dalam satu kalimat (misalnya 'meskipun... tetapi...' atau 'agar supaya').",
                        "Untuk mencari gagasan utama paragraf panjang, baca pertanyaan terlebih dahulu lalu cek kalimat pertama (deduktif) dan kalimat terakhir (induktif).",
                    ],
                },
            ],
            "reading_minutes": 6,
            "source_reference": "Kata Baku dan Tidak Baku - Bahasa Indonesia.png & WACANA DAN PARAGRAF.pdf",
            "seo_title": "Cheat Sheet TWK Bahasa Indonesia: EYD V, Kata Baku & Kalimat Efektif",
            "seo_description": "Panduan cepat TWK Bahasa Indonesia CPNS: daftar kata baku KBBI, aturan gabungan kata EYD Edisi V, syarat kalimat efektif, dan trik cari ide pokok.",
        },

        # === TIU (6 artikel) ===
        {
            "category_slug": "tiu",
            "topic_slug": "analogi-verbal",
            "slug": "strategi-menjawab-analogi-verbal-tiu-cpns",
            "title": "Strategi 15 Detik Menjawab Analogi Verbal TIU dengan Metode Kalimat Jembatan",
            "excerpt": "Pelajari 7 pola hubungan analogi verbal yang paling sering muncul di CAT BKN beserta metode kalimat jembatan agar tidak terkecoh opsi pengecoh.",
            "content_sections": [
                {
                    "heading": "Metode Kalimat Jembatan (Bridge Sentence)",
                    "body": "Kunci akurasi soal analogi verbal adalah membuat satu kalimat penghubung yang singkat, spesifik, dan mempertahankan urutan kata persis seperti pada soal (kiri ke kanan).",
                    "bullets": [
                        "Uji arah hubungan: jika soalnya ALAT : BESARAN (Kompas : Arah), maka jawaban wajib berurutan ALAT : BESARAN (Termometer : Suhu), tidak boleh terbalik.",
                        "Jika dua opsi tampak benar, buat kalimat jembatan yang lebih spesifik hingga hanya satu opsi yang cocok.",
                        "Perhatikan jenis kelas kata (kata benda, kata kerja, kata sifat) agar padanan tetap sejajar.",
                    ],
                },
                {
                    "heading": "Tujuh Pola Hubungan Analogi Terpopuler",
                    "body": "Hampir seluruh soal analogi di bank soal CPNS termasuk ke dalam tujuh kelompok relasi logis berikut.",
                    "bullets": [
                        "Definisi/Ciri khas (Gigi Taring : Karnivora = Cakar : Binatang Buas).",
                        "Kategori dan Jenis (Transportasi : Bemo = Tanah : Andosol).",
                        "Satuan Ukur (Telur : Butir = Usia : Tahun).",
                        "Profesi dan Objek/Karya (Auditor : Laporan Keuangan = Kurator : Koleksi Museum).",
                        "Ketiadaan/Sebab-Akibat (Dehidrasi : Air = Anemia : Hemoglobin).",
                    ],
                },
            ],
            "reading_minutes": 5,
            "source_reference": "08 - Latihan Soal Verbal 2 by @sahabatcpns.pdf & (Bansos)TIU-ANALOGI.pdf",
            "seo_title": "Trik Analogi Verbal TIU CPNS: Metode Kalimat Jembatan 15 Detik",
            "seo_description": "Kuasai soal analogi verbal TIU CPNS dengan metode kalimat jembatan dan 7 pola hubungan kata yang paling sering muncul pada tes CAT BKN.",
        },
        {
            "category_slug": "tiu",
            "topic_slug": "silogisme",
            "slug": "rumus-cepat-silogisme-dan-penalaran-analitis-tiu",
            "title": "Rumus Cepat Silogisme, Ekuivalensi Logika, dan Penalaran Analitis TIU",
            "excerpt": "Kuasai aturan Modus Ponens, Modus Tollens, Silogisme Hipotetis, kuantor semua/sebagian, serta teknik tabel urutan untuk menaklukkan soal penalaran analitis.",
            "content_sections": [
                {
                    "heading": "Empat Hukum Penarikan Simpulan Wajib Hafal",
                    "body": "Soal silogisme TIU bukan menguji pendapat pribadi, melainkan ketaatan mutlak pada kaidah logika formal. Jangan pernah menambah asumsi di luar premis yang diberikan.",
                    "bullets": [
                        "Modus Ponens: jika P -> Q dan P benar, maka pasti Q benar.",
                        "Modus Tollens: jika P -> Q dan ~Q (Q salah), maka pasti ~P (P salah).",
                        "Silogisme Hipotetis: jika P -> Q dan Q -> R, maka P -> R.",
                        "Ekuivalensi Kontraposisi: P -> Q selalu setara dengan ~Q -> ~P.",
                    ],
                },
                {
                    "heading": "Aturan Kuantor dan Teknik Sketsa Penalaran Analitis",
                    "body": "Untuk premis berkuantor 'semua' dan 'sebagian', ingat prinsip irisan: jika salah satu premis menggunakan 'sebagian/ada', maka simpulan yang sah wajib menggunakan 'sebagian/ada'.",
                    "bullets": [
                        "Negasi 'Semua A adalah B' adalah 'Ada/Sebagian A bukan B' (bukan 'Semua A bukan B').",
                        "Untuk soal urutan tempat duduk atau peringkat skor, gambar slot garis (1 _ 2 _ 3 _ 4 _ 5) dan masukkan syarat yang paling pasti terlebih dahulu (seperti posisi tengah atau ujung).",
                        "Cek syarat larangan ('tidak bersebelahan') sebagai filter terakhir untuk mengunci jawaban tunggal.",
                    ],
                },
            ],
            "reading_minutes": 6,
            "source_reference": "Viracun - Rangkuman TIU CPNS.pdf & Verbal Logical Reasoning (1).pdf",
            "seo_title": "Rumus Cepat Silogisme & Penalaran Analitis TIU CPNS",
            "seo_description": "Pelajari aturan Modus Ponens, Tollens, kontraposisi, kuantor semua-sebagian, dan teknik sketsa urutan untuk soal silogisme serta analitis TIU CPNS.",
        },
        {
            "category_slug": "tiu",
            "topic_slug": "deret-angka",
            "slug": "pola-deret-angka-dan-huruf-tiu-cpns",
            "title": "7 Pola Deret Angka dan Huruf TIU yang Paling Sering Muncul di CAT BKN",
            "excerpt": "Kenali pola deret bertingkat, bilangan prima, kuadrat, Fibonacci, dua larik berselang, dan konversi huruf ke angka agar soal deret selesai di bawah 30 detik.",
            "content_sections": [
                {
                    "heading": "Langkah Sistematis Membaca Pola Deret",
                    "body": "Saat melihat deret angka, jangan langsung menebak acak. Periksa perubahan antar-suku secara bertahap dari pola paling sederhana hingga pola berlapis.",
                    "bullets": [
                        "Deret bertingkat (tingkat 2): hitung selisih pertama (+8, +10, +12, +14), lalu cek pola selisihnya.",
                        "Deret prima dan kuadrat: kenali selisih bilangan prima (2, 3, 5, 7, 11, 13) dan kuadrat (1, 4, 9, 16, 25).",
                        "Deret Fibonacci: tiap suku merupakan penjumlahan dua suku sebelumnya (2, 3, 5, 8, 13, 21, 34).",
                        "Deret dua atau tiga larik: curigai deret berselang jika angka terlihat naik-turun secara tiba-tiba (misalnya 4, 100, 12, 90, 36, 80).",
                    ],
                },
                {
                    "heading": "Trik Konversi Cepat Deret Huruf",
                    "body": "Hafalkan lima titik jangkar alfabet (E = 5, J = 10, O = 15, T = 20, Y = 25) agar Anda bisa mengubah huruf menjadi angka dalam 2 detik tanpa mengurutkan dari huruf A.",
                    "bullets": [
                        "Contoh: E(5), H(8), K(11), N(14) langsung terlihat memiliki pola +3 sehingga berikutnya Q(17), T(20), W(23).",
                        "Perhatikan kemungkinan adanya huruf pembatas berulang (seperti A, B yang disisipkan setiap tiga huruf berurutan).",
                    ],
                },
            ],
            "reading_minutes": 5,
            "source_reference": "02 - Latihan Soal Barisan & Deret by @sahabatcpns.pdf & HAFALAN TIU LENGKAP.png",
            "seo_title": "7 Pola Deret Angka & Huruf TIU CPNS + Trik Cepat CAT BKN",
            "seo_description": "Kumpulan 7 pola deret angka dan huruf TIU CPNS paling sering keluar: bertingkat, prima, kuadrat, Fibonacci, dua larik, dan jangkar alfabet EJOTY.",
        },
        {
            "category_slug": "tiu",
            "topic_slug": "aritmatika-himpunan",
            "slug": "cheat-sheet-pecahan-istimewa-aritmatika-sosial-dan-himpunan",
            "title": "Cheat Sheet Pecahan Istimewa, Aritmatika Sosial, dan Rumus Himpunan TIU",
            "excerpt": "Hemat waktu hitung hingga 70 persen di ruang ujian CAT dengan tabel pecahan istimewa, rumus diskon balik, bunga tunggal, dan diagram Venn dua himpunan.",
            "content_sections": [
                {
                    "heading": "Tabel Hafalan Pecahan Istimewa Persentase",
                    "body": "Mengubah persen atau desimal berulang menjadi pecahan sederhana menghindari perkalian panjang yang rawan salah hitung di bawah tekanan waktu CAT.",
                    "bullets": [
                        "12,5% = 1/8 | 25% = 1/4 | 37,5% = 3/8 | 62,5% = 5/8 | 87,5% = 7/8.",
                        "16,67% = 1/6 | 33,33% = 1/3 | 66,67% = 2/3 | 83,33% = 5/6.",
                        "Identitas aljabar wajib: a^2 - b^2 = (a + b)(a - b), sangat efektif menyederhanakan kuadrat bilangan besar.",
                    ],
                },
                {
                    "heading": "Rumus Inti Aritmatika Sosial dan Himpunan",
                    "body": "Gunakan proporsi persentase harga awal = 100% dan rumus total himpunan semesta agar setiap soal cerita langsung berubah menjadi satu baris persamaan.",
                    "bullets": [
                        "Harga awal dari harga setelah diskon d%: Harga Awal = (100 / (100 - d)) x Harga Bayar.",
                        "Bunga tunggal: Bunga = Modal x Persen Bunga/tahun x (Bulan / 12).",
                        "Himpunan (S-I-L): Semesta + Irisan = Kelompok A + Kelompok B + Lainnya (tidak keduanya).",
                    ],
                },
            ],
            "reading_minutes": 6,
            "source_reference": "CHEATSHEET TIU - PECAHAN ISTIMEWA DAN AKAR PANGKAT.png & 01 - Latihan Soal Aritmatika & Himpunan by @sahabatcpns.pdf",
            "seo_title": "Cheat Sheet Pecahan Istimewa, Aritmatika & Himpunan TIU CPNS",
            "seo_description": "Hafalan pecahan istimewa, rumus diskon dan bunga tunggal, identitas aljabar cepat, serta rumus S-I-L himpunan untuk menaklukkan numerik TIU CPNS.",
        },
        {
            "category_slug": "tiu",
            "topic_slug": "perbandingan-kecepatan",
            "slug": "perbandingan-senilai-berbalik-nilai-dan-kecepatan-susul-berpapasan",
            "title": "Panduan Lengkap Perbandingan Senilai, Berbalik Nilai, dan Jarak-Kecepatan-Waktu",
            "excerpt": "Bedakan perbandingan senilai dan berbalik nilai dalam 5 detik serta kuasai rumus praktis waktu berpapasan, waktu menyusul, dan pekerjaan bersama.",
            "content_sections": [
                {
                    "heading": "Perbandingan Senilai vs Berbalik Nilai",
                    "body": "Kesalahan paling umum peserta TIU adalah menyamakan rumus perbandingan jumlah pekerja-hari dengan rumus bensin-jarak. Selalu cek arah perubahan dua variabel.",
                    "bullets": [
                        "Senilai (jika A naik, B ikut naik, contoh: jarak dan bensin): kali silang (A1 / A2 = B1 / B2).",
                        "Berbalik Nilai (jika A naik, B turun, contoh: pekerja dan hari, atau kecepatan dan waktu): kali lurus (A1 x B1 = A2 x B2).",
                        "Pekerjaan bersama dua mesin/pekerja: 1/t_gabungan = 1/t1 + 1/t2 atau t_gabungan = (t1 x t2) / (t1 + t2).",
                    ],
                },
                {
                    "heading": "Rumus Jarak, Kecepatan, Berpapasan, dan Menyusul",
                    "body": "Pastikan seluruh satuan konsisten (km dengan jam, atau meter dengan detik) sebelum memasukkan angka ke rumus.",
                    "bullets": [
                        "Segitiga JKW: Jarak = Kecepatan x Waktu (s = v x t).",
                        "Berpapasan berangkat bersamaan: t_papas = Jarak Total / (v1 + v2).",
                        "Menyusul dengan selisih waktu berangkat: hitung dulu jarak tempuh orang pertama saat orang kedua mulai jalan, lalu t_susul = Selisih Jarak / (v_cepat - v_lambat).",
                    ],
                },
            ],
            "reading_minutes": 6,
            "source_reference": "CHEATSHEET TIU - KECEPATAN, JARAK, WAKTU.png & 07 - Latihan Soal Perbandingan by @sahabatcpns.pdf",
            "seo_title": "Rumus Perbandingan & Kecepatan TIU CPNS: Berpapasan & Menyusul",
            "seo_description": "Panduan lengkap TIU CPNS: cara membedakan perbandingan senilai vs berbalik nilai, rumus waktu berpapasan, menyusul, dan kerja bersama.",
        },
        {
            "category_slug": "tiu",
            "topic_slug": "peluang-figural",
            "slug": "peluang-permutasi-kombinasi-dan-penalaran-figural-spasial",
            "title": "Peluang, Permutasi vs Kombinasi, dan Strategi Penalaran Figural Spasial TIU",
            "excerpt": "Pahami kapan memakai permutasi atau kombinasi, rumus cepat peluang dadu dan bola, serta teknik memvisualisasikan rotasi dan jaring-jaring kubus.",
            "content_sections": [
                {
                    "heading": "Membedakan Permutasi dan Kombinasi Secara Instan",
                    "body": "Satu pertanyaan sederhana menentukan rumus yang benar: apakah perubahan urutan menghasilkan susunan yang berbeda?",
                    "bullets": [
                        "Permutasi (urutan PENTING): pemilihan Ketua-Sekretaris-Bendahara, penyusunan angka PIN, urutan duduk berjajar. Rumus: P(n, r) = n! / (n - r)!.",
                        "Kombinasi (urutan TIDAK penting): jabat tangan, pemilihan tim delegasi tanpa jabatan khusus, pengambilan bola sekaligus. Rumus: C(n, r) = n! / (r!(n - r)!).",
                        "Peluang kejadian: P(A) = n(A) / n(S), dengan nilai selalu di antara 0 dan 1.",
                    ],
                },
                {
                    "heading": "Trik Akurat Penalaran Figural dan Kubus",
                    "body": "Soal figural modern menguji ketelitian perubahan rotasi sudut, pencerminan, penambahan elemen, serta proyeksi jaring-jaring kubus.",
                    "bullets": [
                        "Lacak satu elemen penanda saja per iterasi (misalnya arah ujung panah atau posisi titik hitam) alih-alih mengamati seluruh gambar sekaligus.",
                        "Pada jaring-jaring kubus, dua sisi yang berselang tepat satu persegi pada satu garis lurus PASTI saling berhadapan saat dilipat.",
                        "Pada kubus besar n x n x n yang dicat luar: tepat 3 sisi bercat selalu 8 (sudut), tepat 2 sisi bercat = 12(n - 2), tepat 1 sisi bercat = 6(n - 2)^2.",
                    ],
                },
            ],
            "reading_minutes": 6,
            "source_reference": "06 - Latihan Soal Peluang by @sahabatcpns.pdf & Viracun - Rangkuman TIU CPNS.pdf",
            "seo_title": "Materi Peluang, Kombinasi & Penalaran Figural TIU CPNS",
            "seo_description": "Pelajari cara membedakan permutasi dan kombinasi, rumus cepat peluang, serta trik menjawab soal rotasi dan jaring-jaring kubus figural TIU CPNS.",
        },

        # === TKP (4 artikel) ===
        {
            "category_slug": "tkp",
            "topic_slug": "pelayanan-publik",
            "slug": "strategi-skor-5-tkp-pelayanan-publik-dan-jejaring-kerja",
            "title": "Strategi Skor 5 TKP: Pelayanan Publik Prima dan Jejaring Kerja Kolaboratif",
            "excerpt": "Pelajari kata kunci bobot nilai 5 pada aspek Pelayanan Publik dan Jejaring Kerja TKP agar skor TKP konsisten menembus 190+ jauh di atas ambang batas 166.",
            "content_sections": [
                {
                    "heading": "Ciri Opsi Bernilai 5 pada Pelayanan Publik",
                    "body": "TKP tidak memiliki jawaban bernilai 0 jika dijawab; setiap opsi A sampai E bernilai 1 sampai 5. Pada aspek Pelayanan Publik, penguji menilai orientasi Anda terhadap kepuasan masyarakat tanpa melanggar SOP.",
                    "bullets": [
                        "Pilih jawaban yang menampilkan empati (mendengarkan keluhan dengan tenang), ramah, proaktif, dan langsung memberikan solusi konkret.",
                        "Selalu dahulukan kepentingan masyarakat di atas kepentingan pribadi/golongan, namun tetap berada dalam koridor SOP (jangan meloloskan berkas tidak lengkap demi rasa kasihan).",
                        "Berikan prioritas pendampingan bagi kelompok rentan seperti lansia, ibu hamil, dan penyandang disabilitas.",
                    ],
                },
                {
                    "heading": "Ciri Opsi Bernilai 5 pada Jejaring Kerja",
                    "body": "Aspek Jejaring Kerja menilai kemampuan membangun dan membina hubungan kerja sama, berbagi informasi, serta berkolaborasi lintas bidang maupun instansi.",
                    "bullets": [
                        "Cari opsi yang aktif berkoordinasi, terbuka menerima kritik konstruktif, dan meredam ego sektoral.",
                        "Hindari jawaban yang bersikap individualistis ('mengerjakan sendiri agar cepat') maupun terlalu pasif ('menunggu perintah').",
                        "Saat terjadi konflik antar-rekan, pilih peran fasilitator komunikasi yang objektif dan berorientasi target bersama.",
                    ],
                },
            ],
            "reading_minutes": 6,
            "source_reference": "05. Rangkuman TKP-Viracun.pdf & 10. Mini TO TKP 3 - Viracun Batch 9.pdf",
            "seo_title": "Trik Skor 5 TKP CPNS: Pelayanan Publik & Jejaring Kerja",
            "seo_description": "Panduan mengenali kata kunci bobot 5 pada soal TKP Pelayanan Publik dan Jejaring Kerja CPNS agar aman melampaui ambang batas BKN 166.",
        },
        {
            "category_slug": "tkp",
            "topic_slug": "sosial-budaya",
            "slug": "panduan-tkp-sosial-budaya-dan-toleransi-multikultural",
            "title": "Panduan TKP Sosial Budaya: Adaptasi Daerah Tugas dan Sikap Inklusif ASN",
            "excerpt": "Cara memilih opsi skor 5 untuk studi kasus penempatan daerah baru, perbedaan adat istiadat, keberagaman agama, dan pencegahan konflik sosial di lingkungan kerja.",
            "content_sections": [
                {
                    "heading": "Prinsip Utama Aspek Sosial Budaya TKP",
                    "body": "ASN siap ditempatkan di seluruh wilayah NKRI yang kaya keragaman bahasa, adat, dan keyakinan. Aspek Sosial Budaya menilai kepekaan, keterbukaan, dan kemampuan Anda membaur secara sehat.",
                    "bullets": [
                        "Hargai adat istiadat dan budaya setempat sepanjang tidak melanggar hukum nasional maupun prinsip keyakinan dasar.",
                        "Tunjukkan inisiatif beradaptasi (belajar bahasa atau tata krama lokal) serta libatkan tokoh masyarakat dalam menyukseskan program pemerintah.",
                        "Bersikap inklusif dan menjadi perekat sosial saat muncul kesalahpahaman antarkultur di kantor.",
                    ],
                },
                {
                    "heading": "Menghindari Jebakan Opsi Skor 3 dan 4",
                    "body": "Opsi bernilai 3 atau 4 biasanya tampak sopan tetapi masih pasif ('diam saja' atau 'sekadar memaklumi'). Opsi bernilai 5 selalu menambahkan tindakan aktif yang merawat kerukunan.",
                    "bullets": [
                        "Jika ada candaan bernuansa SARA, tegur secara santun dan elegan, bukan diam atau membalas dengan ejekan.",
                        "Jika menghadapi pantangan keyakinan saat jamuan adat, tolak secara sangat santun sambil tetap menghargai tuan rumah.",
                    ],
                },
            ],
            "reading_minutes": 5,
            "source_reference": "05. Rangkuman TKP-Viracun.pdf & [gambar] RINGAKSAN TENTANG TOLERANSI.png",
            "seo_title": "Panduan TKP Sosial Budaya CPNS: Kata Kunci Bobot Nilai 5",
            "seo_description": "Pelajari pola jawaban skor 5 soal TKP Sosial Budaya CPNS: adaptasi budaya lokal, toleransi aktif, komunikasi lintas suku, dan peran ASN pemersatu.",
        },
        {
            "category_slug": "tkp",
            "topic_slug": "tik-cpns",
            "slug": "panduan-tkp-tik-transformasi-digital-dan-keamanan-siber",
            "title": "Panduan TKP TIK: Literasi Digital, Efisiensi Kerja, dan Keamanan Siber ASN",
            "excerpt": "Kuasai pola jawaban terbaik untuk aspek Teknologi Informasi dan Komunikasi TKP termasuk penanganan phishing, perlindungan data pribadi, dan adaptasi aplikasi baru.",
            "content_sections": [
                {
                    "heading": "Dua Poros Penilaian Aspek TIK",
                    "body": "Soal TKP TIK bukan menguji pemrograman tingkat lanjut, melainkan sikap dan perilaku ASN dalam memanfaatkan teknologi secara produktif sekaligus aman.",
                    "bullets": [
                        "Poros Produktivitas: cepat belajar aplikasi baru (e-Office, analisis data), membuat otomatisasi kerja legal, dan membantu rekan yang kurang melek digital.",
                        "Poros Keamanan Informasi: menolak phishing, tidak mengunggah data rahasia ke layanan publik sembarangan, memakai VPN/tethering aman, dan melakukan pencadangan berkala.",
                    ],
                },
                {
                    "heading": "Pola Jawaban Skor 5 Saat Menghadapi Kendala Sistem",
                    "body": "Apabila sistem kantor mengalami gangguan atau beredar hoaks mengatasnamakan instansi, pilih opsi yang terstruktur dan memanfaatkan jalur resmi.",
                    "bullets": [
                        "Dokumentasikan kendala teknis secara rinci untuk tim IT, bukan menyalahkan tim IT di depan masyarakat.",
                        "Laporkan temuan hoaks atau phishing ke unit humas/IT resmi agar ditangani secara kelembagaan.",
                    ],
                },
            ],
            "reading_minutes": 5,
            "source_reference": "05. Rangkuman TKP-Viracun.pdf & Analisis Risiko dan Keamanan Informasi.pdf",
            "seo_title": "Panduan TKP TIK CPNS: Transformasi Digital & Keamanan Siber",
            "seo_description": "Trik meraih skor 5 pada aspek TIK TKP CPNS: adaptasi sistem digital kantor, pencegahan phishing, perlindungan data pribadi, dan etika rapat daring.",
        },
        {
            "category_slug": "tkp",
            "topic_slug": "anti-radikalisme",
            "slug": "panduan-tkp-profesionalisme-dan-anti-radikalisme-asn",
            "title": "Panduan TKP Profesionalisme & Anti Radikalisme: Menjaga Integritas dan Ideologi NKRI",
            "excerpt": "Pelajari cara memetakan prioritas kerja, menjaga akuntabilitas saat terjadi kesalahan, serta sikap tegas dan terukur ASN dalam mencegah paham radikalisme.",
            "content_sections": [
                {
                    "heading": "Kata Kunci Bobot 5 Profesionalisme ASN",
                    "body": "Aspek Profesionalisme mengukur kemampuan melaksanakan tugas dan fungsi sesuai tuntutan jabatan dengan fokus, disiplin, objektif, dan berorientasi mutu.",
                    "bullets": [
                        "Utamakan penyelesaian tugas mendesak negara dengan manajemen prioritas yang jelas tanpa mengabaikan kualitas.",
                        "Akui kesalahan kerja secara jujur disertai solusi perbaikan konkret, bukan mencari kambing hitam.",
                        "Jaga objektivitas audit/evaluasi meskipun menyangkut rekan akrab atau atasan.",
                    ],
                },
                {
                    "heading": "Pola Jawaban Skor 5 Aspek Anti Radikalisme",
                    "body": "Mulai seleksi CPNS 2021 hingga 2026, Anti Radikalisme menjadi subaspek krusial dalam TKP dengan porsi soal cukup besar.",
                    "bullets": [
                        "Tegas menolak paham atau kajian yang menentang Pancasila, UUD 1945, dan NKRI dengan sikap tenang, tidak main hakim sendiri.",
                        "Utamakan pencegahan edukatif, dialog moderat, literasi digital, serta pelaporan melalui kanal resmi (atasan, pejabat pembina kepegawaian, atau aparat berwenang).",
                        "Tolak segala bentuk ujaran kebencian, provokasi kekerasan, dan sikap eksklusif yang merusak persatuan.",
                    ],
                },
            ],
            "reading_minutes": 6,
            "source_reference": "05. Rangkuman TKP-Viracun.pdf & TKP5 - Soal Profesionalisme 1.ppt",
            "seo_title": "Panduan TKP Profesionalisme & Anti Radikalisme CPNS Skor 5",
            "seo_description": "Pelajari strategi menjawab soal TKP Profesionalisme dan Anti Radikalisme CPNS: objektivitas kerja, akuntabilitas, moderasi, dan prosedur pelaporan resmi.",
        },

        # === SKB (4 artikel) ===
        {
            "category_slug": "skb",
            "topic_slug": "skb-pranata-komputer",
            "slug": "kisi-kisi-skb-pranata-komputer-jaringan-sql-dan-spbe",
            "title": "Kisi-Kisi SKB Pranata Komputer: Jaringan, Basis Data SQL, Keamanan Siber, dan SPBE",
            "excerpt": "Rangkuman materi inti SKB Jabatan Fungsional Pranata Komputer mencakup model OSI, subnetting, normalisasi 3NF, kueri SQL, CIA Triad, dan Perpres 95/2018 SPBE.",
            "content_sections": [
                {
                    "heading": "Fokus Teknis Jaringan dan Basis Data",
                    "body": "Soal SKB Pranata Komputer Ahli Pertama maupun Terampil konsisten menguji pemahaman fondasi infrastruktur jaringan serta perancangan basis data relasional.",
                    "bullets": [
                        "Model OSI 7 Layer: pahami peran Switch (Layer 2), Router (Layer 3), dan Firewall dalam segmentasi jaringan.",
                        "Subnetting IPv4: hafalkan perhitungan jumlah host usable = 2^(32 - prefix) - 2 (contoh /27 = 30 host, /28 = 14 host).",
                        "Basis Data: bedakan 1NF (nilai atomik), 2NF (tanpa ketergantungan parsial), dan 3NF (tanpa ketergantungan transitif), serta klausa GROUP BY + HAVING di SQL.",
                    ],
                },
                {
                    "heading": "Regulasi TI Pemerintahan dan Keamanan Informasi",
                    "body": "Selain teknis komputer, peserta wajib menguasai kerangka regulasi tata kelola TI pemerintahan.",
                    "bullets": [
                        "Perpres Nomor 95 Tahun 2018 tentang Sistem Pemerintahan Berbasis Elektronik (SPBE).",
                        "Perpres Nomor 39 Tahun 2019 tentang Satu Data Indonesia dan UU Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi.",
                        "Prinsip keamanan informasi CIA Triad (Confidentiality, Integrity, Availability) dan evaluasi tata kelola TI (COBIT / ISO 27001).",
                    ],
                },
            ],
            "reading_minutes": 7,
            "source_reference": "IT-Pranata-Komputer.pdf, PEMBAHASAN LENGKAP SKB PRAKOM PART 1.pdf & Analisis Risiko dan Keamanan Informasi.pdf",
            "seo_title": "Kisi-Kisi SKB Pranata Komputer CPNS: Jaringan, SQL & SPBE",
            "seo_description": "Rangkuman materi SKB Pranata Komputer CPNS: model OSI, subnetting IPv4, normalisasi basis data 3NF, SQL, keamanan informasi CIA Triad, dan SPBE.",
        },
        {
            "category_slug": "skb",
            "topic_slug": "skb-pendidik-guru",
            "slug": "kisi-kisi-skb-guru-pedagogik-hots-dan-kurikulum-merdeka",
            "title": "Kisi-Kisi SKB Pendidik & Guru: 4 Kompetensi, Teori Belajar, HOTS, dan Diferensiasi",
            "excerpt": "Pelajari rangkuman kompetensi pedagogik guru mencakup Taksonomi Bloom C4-C6, teori Vygotsky ZPD, model PBL/PjBL, asesmen formatif, dan pembelajaran berdiferensiasi.",
            "content_sections": [
                {
                    "heading": "Fondasi Regulasi dan Teori Belajar",
                    "body": "SKB formasi Guru maupun Tenaga Pendidik menitikberatkan kemampuan merancang pembelajaran bermakna sesuai perkembangan peserta didik dan regulasi pendidikan nasional.",
                    "bullets": [
                        "UU No. 20 Tahun 2003 (Sisdiknas) dan UU No. 14 Tahun 2005 (4 kompetensi guru: pedagogik, kepribadian, sosial, profesional).",
                        "Teori belajar populer: Piaget (tahap kognitif), Vygotsky (ZPD dan scaffolding), Ausubel (belajar bermakna), dan Bandura (belajar sosial/modeling).",
                        "Model pembelajaran aktif: Problem Based Learning (PBL), Project Based Learning (PjBL), dan Discovery Learning.",
                    ],
                },
                {
                    "heading": "Asesmen dan Pembelajaran Berdiferensiasi",
                    "body": "Kurikulum Merdeka menekankan asesmen yang berpihak pada proses belajar siswa, bukan sekadar nilai angka di akhir semester.",
                    "bullets": [
                        "Asesmen diagnostik (awal), asesmen formatif (proses dan umpan balik), dan asesmen sumatif (capaian akhir lingkup materi).",
                        "Pembelajaran berdiferensiasi mencakup tiga strategi: diferensiasi konten, proses, dan produk.",
                        "Soal HOTS berada pada level kognitif C4 (menganalisis), C5 (mengevaluasi), dan C6 (mencipta).",
                    ],
                },
            ],
            "reading_minutes": 7,
            "source_reference": "100+_Soal_Guru_Kemenag_dan_Kisi_Kisi_SKB_CPNS_PPPK_Kementerian_Agama.pdf & 0. ASPEK PEDAGOGI GURU IPA SMP.docx",
            "seo_title": "Kisi-Kisi SKB Guru & Pendidik CPNS: Pedagogik, HOTS & Asesmen",
            "seo_description": "Panduan materi SKB Guru CPNS: 4 kompetensi guru UU 14/2005, Taksonomi Bloom HOTS, ZPD Vygotsky, model PBL, asesmen formatif, dan diferensiasi.",
        },
        {
            "category_slug": "skb",
            "topic_slug": "skb-kesehatan",
            "slug": "kisi-kisi-skb-kesehatan-epidemiologi-triase-dan-uu-17-2023",
            "title": "Kisi-Kisi SKB Tenaga Kesehatan: Epidemiologi, Triase IGD, Keselamatan Pasien, dan UU Kesehatan",
            "excerpt": "Ringkasan materi esensial SKB Kesehatan untuk dokter, perawat, bidan, kesmas, dan radiografer meliputi insidensi vs prevalensi, Five Moments WHO, triase START, dan ALARA.",
            "content_sections": [
                {
                    "heading": "Kesehatan Masyarakat dan Keselamatan Pasien",
                    "body": "Baik formasi tenaga medis maupun kesehatan masyarakat selalu memuat soal terkait pencegahan penyakit, pengendalian infeksi, dan standar keselamatan pasien.",
                    "bullets": [
                        "Epidemiologi: bedakan Insidensi (kasus baru dalam periode tertentu) dengan Prevalensi (seluruh kasus lama dan baru).",
                        "Lima tingkat pencegahan Leavell & Clark: primer (promosi kesehatan & imunisasi), sekunder (deteksi dini & pengobatan tepat), tersier (pembatasan cacat & rehabilitasi).",
                        "Five Moments Hand Hygiene WHO dan 6 Sasaran Keselamatan Pasien di fasilitas layanan kesehatan.",
                    ],
                },
                {
                    "heading": "Kegawatdaruratan, Radiasi, dan Regulasi Kesehatan",
                    "body": "Kuasai protokol prioritas klinis dan pembaruan undang-undang kesehatan nasional.",
                    "bullets": [
                        "Triase START bencana: Merah (gawat darurat segera, contoh RR > 30x/menit), Kuning (mendesak stabil), Hijau (ringan/walking wounded), Hitam (meninggal).",
                        "Proteksi radiasi ALARA (As Low As Reasonably Achievable) melalui kendali waktu, jarak, dan perisai.",
                        "UU Nomor 17 Tahun 2023 tentang Kesehatan sebagai payung hukum transformasi 6 pilar kesehatan Indonesia.",
                    ],
                },
            ],
            "reading_minutes": 7,
            "source_reference": "10.01 TKB CPNS KESEHATAN - DOKTER - CPNSONLINE.COM.pdf, e book SKB kesmas EPIDEMIOLOGI EDISI 1.pdf & Bagi _PROTEKSI DAN KESELAMATAN RADIASI.docx_",
            "seo_title": "Kisi-Kisi SKB Kesehatan CPNS: Epidemiologi, Triase & UU 17/2023",
            "seo_description": "Rangkuman SKB Tenaga Kesehatan CPNS: epidemiologi insidensi-prevalensi, 5 momen cuci tangan WHO, triase START, prinsip ALARA, dan UU Kesehatan 17/2023.",
        },
        {
            "category_slug": "skb",
            "topic_slug": "skb-hukum-kejaksaan",
            "slug": "kisi-kisi-skb-hukum-kejaksaan-dan-kebijakan-publik",
            "title": "Kisi-Kisi SKB Hukum, Kejaksaan, dan Kebijakan Publik: Asas Hukum, KUHAP, dan SPPN",
            "excerpt": "Pelajari asas hukum prioritas (lex specialis, legalitas, ne bis in idem), peran dominus litis Kejaksaan, hierarki peraturan UU 12/2011, serta siklus kebijakan publik.",
            "content_sections": [
                {
                    "heading": "Asas Hukum dan Sistem Peradilan Pidana",
                    "body": "Formasi Analis Hukum, Jaksa, dan Kemenkumham banyak menguji penerapan asas-asas hukum pidana, tata negara, serta hukum acara pidana (KUHAP).",
                    "bullets": [
                        "Asas preferensi norma: lex superior derogat legi inferiori, lex specialis derogat legi generali, dan lex posterior derogat legi priori.",
                        "Hukum pidana: asas legalitas (Pasal 1 ayat 1 KUHP), ne bis in idem, pembuktian negatif (minimal 2 alat bukti sah + keyakinan hakim).",
                        "Kejaksaan: asas dominus litis (pengendali perkara penuntutan) dan kewenangan deponering Jaksa Agung demi kepentingan umum.",
                    ],
                },
                {
                    "heading": "Siklus Kebijakan Publik dan Perencanaan Pembangunan",
                    "body": "Bagi pelamar Analis Kebijakan dan Perencana Ahli Pertama, pahami dokumen perencanaan nasional dan kerangka evaluasi kinerja.",
                    "bullets": [
                        "UU No. 25 Tahun 2004 (SPPN): RPJPN (20 tahun), RPJMN (5 tahun), RKP (1 tahun), serta forum Musrenbang.",
                        "Siklus kebijakan William Dunn: agenda setting, formulasi, adopsi, implementasi (model Edwards III: komunikasi, sumber daya, disposisi, struktur birokrasi), dan evaluasi.",
                        "Instrumen analis kebijakan: Policy Brief berbasis bukti, Regulatory Impact Assessment (RIA), serta perbedaan Output vs Outcome.",
                    ],
                },
            ],
            "reading_minutes": 7,
            "source_reference": "SKB CPNS Analis Hukum.pdf, 3403. PERINGKAT 1 SKB CPNS KEJAKSAAN 2023.pdf & Mekanisme dan Dokumen Perencana.pdf",
            "seo_title": "Kisi-Kisi SKB Hukum, Kejaksaan & Kebijakan Publik CPNS",
            "seo_description": "Rangkuman materi SKB Hukum, Kejaksaan, dan Analis Kebijakan CPNS: asas hukum, KUHAP dominus litis, UU 12/2011, SPPN UU 25/2004, RIA, dan Policy Brief.",
        },

        # === FORMASI CPNS 2026 & STRATEGI SELEKSI (2 artikel, category_slug mapped to valid categories 'twk'/'skb' with topic_slug null) ===
        {
            "category_slug": "skb",
            "topic_slug": None,
            "slug": "panduan-formasi-cpns-2026-instansi-pusat-dan-tautan-resmi",
            "title": "Panduan Formasi CPNS 2026: Ringkasan Instansi Pusat, Syarat Umum, dan Tautan Resmi BKN",
            "excerpt": "Rangkuman dokumen pengumuman Formasi CPNS 2026 dari Mahkamah Agung, Kejaksaan RI, Kemendikdasmen, Kemenhut, Kemenag, BIN, dan BKKBN beserta daftar laman resmi SSCASN.",
            "content_sections": [
                {
                    "heading": "Tautan Resmi Seleksi CPNS 2026 yang Wajib Disimpan",
                    "body": "Seluruh tahapan pendaftaran, pengunggahan berkas, verifikasi, hingga pengumuman hasil seleksi CPNS 2026 terpusat pada portal resmi Badan Kepegawaian Negara (BKN). Hindari mendaftar melalui situs tidak resmi.",
                    "bullets": [
                        "Portal Pendaftaran SSCASN: sscasn.bkn.go.id untuk pembuatan akun, pemilihan formasi, dan cetak kartu ujian.",
                        "Helpdesk SSCASN: helpdesk-sscasn.bkn.go.id untuk pengaduan kendala NIK, KK, atau unggah dokumen.",
                        "Simulasi CAT BKN: cat.bkn.go.id/simulasi dan situs resmi kebijakan di www.bkn.go.id.",
                    ],
                },
                {
                    "heading": "Sorotan Pengumuman Formasi Instansi Pusat Tahun Anggaran 2026",
                    "body": "Berdasarkan arsip dokumen pengumuman formasi CPNS 2026 di perpustakaan GoCPNS, berbagai kementerian dan lembaga membuka kebutuhan untuk jalur Umum, Cum Laude, Disabilitas, dan Putra/Putri Papua.",
                    "bullets": [
                        "Mahkamah Agung RI (Pengumuman No. 34/SEK/PENG.KP1.1.2/XI/2026 berdasarkan Kepmenpan RB No. 643 Tahun 2026).",
                        "Kejaksaan RI (Pengumuman No. PENG-1/C/Cp.2/11/2026 mengacu Permenpan RB No. 18 Tahun 2026 dan Kepmenpan RB No. 638 Tahun 2026).",
                        "Kemendikdasmen (Pengumuman No. 26289/B/MDM.A/KP.01.01/2026) dan Kementerian Kehutanan (PG.2/MENHUT-SETJEN/ROSDM/PEG.02/11/2026).",
                        "Kementerian Agama, Badan Intelijen Negara (BIN), Kemdiktisaintek, Kementerian Keuangan, dan Kemendukbangga/BKKBN.",
                    ],
                },
                {
                    "heading": "Tips Memilih Formasi Agar Peluang Lulus Lebih Besar",
                    "body": "Strategi pemilihan formasi sama pentingnya dengan persiapan skor SKD. Gunakan arsip lampiran formasi PDF di halaman Arsip GoCPNS untuk membandingkan kualifikasi pendidikan dan unit penempatan.",
                    "bullets": [
                        "Pastikan kesesuaian persis program studi ijazah dan akreditasi dengan syarat yang tertulis di lampiran pengumuman instansi.",
                        "Perhatikan persyaratan khusus seperti sertifikat TOEFL/IELTS, tinggi badan, atau surat keterangan sehat bagi formasi tertentu.",
                        "Cek rasio jumlah kuota formasi dibanding tren jumlah pelamar pada unit penempatan daerah maupun pusat.",
                    ],
                },
            ],
            "reading_minutes": 7,
            "source_reference": "00_Tautan Resmi CPNS 2026 - FOYUPLAN.pdf, FORMASI CPNS MAHKAMAH AGUNG 2026.pdf, Formasi Kejaksaan 2026.pdf & FORMASI KEMENHUT 2026.pdf",
            "seo_title": "Panduan Formasi CPNS 2026: Instansi Pusat & Tautan Resmi BKN",
            "seo_description": "Rangkuman pengumuman Formasi CPNS 2026 (MA, Kejaksaan, Kemendikdasmen, Kemenhut, Kemenag, BIN) lengkap dengan tautan resmi SSCASN BKN dan tips pilih formasi.",
        },
        {
            "category_slug": "twk",
            "topic_slug": None,
            "slug": "passing-grade-skd-cpns-bkn-dan-strategi-manajemen-waktu-100-menit",
            "title": "Passing Grade SKD CPNS Resmi BKN (Umum & Khusus) serta Strategi Manajemen Waktu 100 Menit",
            "excerpt": "Ketahui ambang batas resmi SKD CPNS jalur Umum, Cum Laude, Diaspora, Disabilitas, dan Putra/Putri Papua serta pembagian waktu ideal mengerjakan 110 soal CAT.",
            "content_sections": [
                {
                    "heading": "Tabel Ambang Batas Resmi SKD CPNS",
                    "body": "Untuk melaju ke tahap Seleksi Kompetensi Bidang (SKB), peserta wajib memenuhi seluruh nilai ambang batas SKD sekaligus masuk peringkat tiga kali jumlah kebutuhan formasi yang dilamar.",
                    "bullets": [
                        "Jalur Umum: TWK minimal 65 (30 soal, maks 150), TIU minimal 80 (35 soal, maks 175), TKP minimal 166 (45 soal, maks 225). Total maksimal 550.",
                        "Kebutuhan Khusus Cum Laude & Diaspora: nilai kumulatif SKD minimal 311 dan nilai TIU minimal 85.",
                        "Kebutuhan Khusus Penyandang Disabilitas & Putra/Putri Papua: nilai kumulatif SKD minimal 286 dan nilai TIU minimal 60.",
                    ],
                },
                {
                    "heading": "Strategi Pembagian Waktu 100 Menit CAT (110 Soal)",
                    "body": "Rata-rata waktu per soal hanya 54 detik. Banyak peserta gagal bukan karena tidak bisa menjawab, melainkan kehabisan waktu di satu soal hitung TIU yang rumit.",
                    "bullets": [
                        "Mulai dari TKP (35 menit untuk 45 soal) saat pikiran masih segar membaca kasus panjang, karena setiap soal bernilai 1-5.",
                        "Lanjutkan ke TWK (25 menit untuk 30 soal), tandai ragu-ragu bila perlu verifikasi ulang.",
                        "Alokasikan 35 menit untuk TIU (35 soal): kerjakan analogi, deret mudah, dan perbandingan cepat terlebih dahulu sebelum soal cerita panjang.",
                        "Sisakan 5 menit terakhir untuk meninjau soal bertanda ragu-ragu dan memastikan tidak ada satu pun nomor yang kosong (karena tidak ada sistem pengurangan nilai salah).",
                    ],
                },
            ],
            "reading_minutes": 6,
            "source_reference": "2024permenpanrb006.pdf & Nilai Ambang Batas Kebutuhan Khusus SKD CPNS (Kepmenpan RB) [-.png]",
            "seo_title": "Passing Grade SKD CPNS Resmi BKN & Strategi 100 Menit CAT",
            "seo_description": "Panduan resmi Passing Grade SKD CPNS BKN jalur Umum (TWK 65, TIU 80, TKP 166) dan Jalur Khusus plus pembagian waktu efektif 100 menit untuk 110 soal CAT.",
        },
    ]


def build_faqs() -> list[dict[str, Any]]:
    """40 authentic CPNS FAQs across all 8 page_keys (5 per page)."""
    faq_map: dict[str, list[tuple[str, str]]] = {
        "home": [
            (
                "Apakah semua latihan soal dan Tryout CAT di GoCPNS gratis untuk dicoba tanpa login?",
                "Ya, Anda dapat langsung memainkan latihan stage TWK, TIU, TKP, SKB maupun simulasi Tryout CAT 110 soal sebagai tamu tanpa harus mendaftar terlebih dahulu. Jika nanti Anda membuat akun, seluruh XP, pangkat ASN, dan riwayat tryout sesi tamu akan otomatis tersimpan ke profil Anda.",
            ),
            (
                "Bagaimana aturan penilaian skor SKD CPNS di GoCPNS?",
                "GoCPNS menerapkan sistem penilaian resmi BKN yang dihitung 100 persen di sisi server: soal TWK, TIU, dan SKB bernilai +5 jika benar dan 0 jika salah atau kosong; sedangkan soal TKP memiliki bobot bertingkat 1 sampai 5 untuk setiap pilihan A hingga E.",
            ),
            (
                "Dari mana sumber soal dan perpustakaan arsip GoCPNS berasal?",
                "Seluruh bank soal terkurasi, artikel rangkuman materi, dan 3.002 berkas di halaman Arsip GoCPNS dihimpun, diaudit, serta diindeks langsung dari koleksi korpus belajar CPNS yang mencakup modul TWK, TIU, TKP, SKB berbagai formasi, regulasi BKN, hingga pengumuman Formasi CPNS 2026.",
            ),
            (
                "Apakah GoCPNS nyaman digunakan di HP maupun laptop?",
                "Ya, GoCPNS dirancang responsif untuk desktop, tablet, dan ponsel. Di desktop tersedia tampilan split-view CAT lengkap dengan pintasan papan ketik (A-E, Panah Kiri/Kanan, dan tombol R untuk ragu-ragu), sedangkan di ponsel tersedia navigasi bawah dan laci nomor soal yang praktis.",
            ),
            (
                "Apa fungsi sistem XP, Combo Streak, dan Pangkat ASN di GoCPNS?",
                "Sistem gamifikasi membantu Anda menjaga konsistensi belajar harian menjelang tes SKD dan SKB. Setiap jawaban tepat dan penyelesaian stage memberikan XP, pengganda combo, lencana pencapaian, serta kenaikan Pangkat ASN dari Calon Pejuang hingga Pejabat Utama Nusantara.",
            ),
        ],
        "twk": [
            (
                "Berapa jumlah soal dan nilai ambang batas TWK pada SKD CPNS?",
                "Pada ujian SKD CPNS resmi BKN, subtes TWK terdiri atas 30 soal dengan nilai maksimal 150 (benar +5, salah 0). Nilai ambang batas (passing grade) TWK untuk jalur Umum adalah 65, yang berarti Anda perlu menjawab benar minimal 13 soal.",
            ),
            (
                "Materi apa saja yang diujikan dalam TWK CPNS terbaru?",
                "Sesuai kisi-kisi Permenpan RB terbaru, materi TWK meliputi 5 pilar utama: Nasionalisme, Integritas, Bela Negara, Pilar Negara (Pancasila, UUD 1945, NKRI, Bhinneka Tunggal Ika), serta Bahasa Negara (Bahasa Indonesia sesuai EYD V dan penalaran wacana).",
            ),
            (
                "Mengapa soal TWK CPNS sekarang terasa lebih panjang dan analitis?",
                "Soal TWK sejak beberapa periode terakhir beralih dari hafalan pasal semata menuju soal penalaran kasus (HOTS) untuk mengukur implementasi nyata nilai Pancasila, integritas, dan bela negara dalam situasi kerja ASN sehari-hari.",
            ),
            (
                "Berapa lama waktu ideal untuk mengerjakan 30 soal TWK saat Tryout CAT?",
                "Waktu ideal pengerjaan 30 soal TWK adalah sekitar 20 sampai 25 menit. Jika menemukan soal wacana Bahasa Indonesia yang panjang, baca pertanyaan terlebih dahulu lalu pindai kalimat utama paragraf agar lebih hemat waktu.",
            ),
            (
                "Apakah amandemen UUD 1945 masih sering keluar di soal TWK?",
                "Ya, terutama pemahaman fungsi dan kewenangan lembaga negara pasca-amandemen seperti perbedaan pengujian peraturan oleh MA dan MK, hak prerogatif Presiden Pasal 14, hak pendidikan Pasal 31, serta Pasal 37 ayat (5) tentang bentuk NKRI.",
            ),
        ],
        "tiu": [
            (
                "Berapa nilai ambang batas TIU CPNS untuk jalur Umum dan Cum Laude?",
                "Jumlah soal TIU pada SKD adalah 35 soal dengan skor maksimal 175. Passing grade TIU jalur Umum adalah 80 (minimal 16 benar), jalur Cum Laude dan Diaspora minimal 85, serta jalur Disabilitas dan Putra/Putri Papua minimal 60.",
            ),
            (
                "Tiga kemampuan apa saja yang diuji pada subtes TIU?",
                "TIU mengukur tiga kemampuan utama: Kemampuan Verbal (analogi, silogisme, penalaran analitis), Kemampuan Numerik (berhitung cepat, deret angka, perbandingan kuantitatif, soal cerita), dan Kemampuan Figural (analogi gambar, ketidaksamaan, dan serial spasial).",
            ),
            (
                "Bagaimana trik agar tidak kehabisan waktu saat mengerjakan soal hitung TIU?",
                "Hafalkan tabel pecahan istimewa (12,5% = 1/8, 37,5% = 3/8, 66,67% = 2/3), kerjakan soal analogi dan deret singkat terlebih dahulu, serta tandai 'Ragu-ragu' pada soal cerita panjang agar tidak menyita waktu soal lain yang lebih cepat dijawab.",
            ),
            (
                "Apakah peserta boleh menggunakan kalkulator saat ujian CAT TIU BKN?",
                "Tidak. Pada ujian CAT BKN resmi, peserta tidak diperbolehkan membawa kalkulator atau alat hitung elektronik, tetapi panitia menyediakan kertas buram dan pensil di ruang ujian untuk coretan perhitungan.",
            ),
            (
                "Topik TIU mana yang paling cepat menyumbang poin untuk menembus ambang batas 80?",
                "Analogi verbal, deret angka/huruf dasar, silogisme formal, dan perbandingan senilai/berbalik nilai biasanya menjadi penyumbang poin tercepat karena polanya sangat terstruktur bila rutin dilatih melalui stage GoCPNS.",
            ),
        ],
        "tkp": [
            (
                "Berapa jumlah soal dan ambang batas TKP pada SKD CPNS?",
                "Subtes TKP terdiri atas 45 soal dengan skor maksimal 225. Setiap pilihan jawaban A hingga E memiliki rentang skor 1 sampai 5 (tidak ada skor 0 jika dijawab). Ambang batas TKP jalur Umum adalah 166.",
            ),
            (
                "Apa saja enam aspek yang dinilai dalam TKP CPNS?",
                "Enam aspek resmi TKP meliputi Pelayanan Publik, Jejaring Kerja, Sosial Budaya, Teknologi Informasi dan Komunikasi (TIK), Profesionalisme, serta Anti Radikalisme.",
            ),
            (
                "Bagaimana cara konsisten memilih opsi bernilai 5 pada soal TKP?",
                "Kenali fokus aspek yang diuji dari kalimat soal, lalu cari pilihan yang paling proaktif, solutif, berempati, kolaboratif, taat SOP, serta berlandaskan nilai BerAKHLAK dan kesetiaan pada Pancasila serta NKRI.",
            ),
            (
                "Apakah soal TKP boleh dikosongkan jika ragu?",
                "Jangan pernah mengosongkan soal TKP! Jika kosong nilainya 0, sedangkan jika dijawab Anda pasti memperoleh minimal 1 hingga 5 poin. Pastikan semua 45 nomor TKP terisi sebelum waktu 100 menit habis.",
            ),
            (
                "Mengapa banyak peserta menyarankan mengerjakan TKP lebih dulu saat Tryout CAT?",
                "Soal TKP memiliki narasi kasus yang panjang dan membutuhkan konsentrasi baca tinggi untuk membedakan opsi bernilai 4 dan 5. Mengerjakannya di awal saat pikiran masih segar sering membantu mendongkrak skor TKP di atas 190.",
            ),
        ],
        "skb": [
            (
                "Apa itu SKB CPNS dan berapa bobot nilainya terhadap kelulusan akhir?",
                "SKB (Seleksi Kompetensi Bidang) adalah tahapan seleksi setelah lulus SKD yang menguji kompetensi teknis sesuai jabatan formasi yang dilamar. Sesuai ketentuan Permenpan RB, integrasi nilai akhir CPNS umumnya menggunakan bobot 40 persen SKD dan 60 persen SKB.",
            ),
            (
                "Siapa saja peserta yang berhak melaju ke tahap SKB?",
                "Peserta yang memenuhi seluruh nilai ambang batas SKD sekaligus masuk dalam peringkat terbaik paling banyak 3 (tiga) kali jumlah kebutuhan masing-masing jabatan pada formasi yang dilamar.",
            ),
            (
                "Apakah seluruh formasi SKB menggunakan sistem CAT BKN?",
                "Pada instansi daerah, SKB seluruhnya dilaksanakan dengan sistem CAT BKN. Pada instansi pusat (kementerian/lembaga), selain SKB CAT BKN juga dapat ditambahkan SKB tambahan seperti wawancara, tes praktik kerja, psikotes, atau kesamaptaan sesuai pengumuman instansi.",
            ),
            (
                "Bidang SKB apa saja yang tersedia untuk latihan dan arsip di GoCPNS?",
                "GoCPNS menyediakan latihan kuis terkurasi untuk lima klaster SKB populer (Pranata Komputer/IT, Pendidik/Guru, Kesehatan, Hukum/Kejaksaan, dan Kebijakan Publik/Perencana) serta lebih dari 750 berkas arsip SKB berbagai jabatan di halaman Arsip.",
            ),
            (
                "Apakah ada nilai ambang batas (passing grade) untuk SKB CAT BKN?",
                "Secara umum SKB CAT BKN tidak memberlakukan nilai ambang batas khusus kecuali diatur tersendiri oleh instansi tertentu (misalnya untuk tes kesamaptaan atau keterampilan tertentu), melainkan langsung diintegrasikan dengan skor SKD untuk pemeringkatan akhir.",
            ),
        ],
        "tryout": [
            (
                "Berapa jumlah soal dan durasi resmi Tryout CAT SKD di GoCPNS?",
                "Tryout CAT GoCPNS mengikuti format resmi BKN: 110 soal yang terdiri dari 30 soal TWK, 35 soal TIU, dan 45 soal TKP dengan batas waktu tepat 100 menit yang divalidasi langsung oleh server.",
            ),
            (
                "Apakah waktu ujian tetap berjalan jika halaman ditutup atau dimuat ulang?",
                "Ya, demi menjaga objektivitas simulasi anti-cheat layaknya CAT BKN asli, waktu selesai (expires_at) dikunci di server saat Anda menekan tombol Mulai Tryout. Jika halaman dimuat ulang, jawaban yang sudah dipilih tetap tersimpan dan penghitung waktu menyinkronkan sisa detik resmi dari server.",
            ),
            (
                "Apa guna fitur tombol Ragu-ragu pada arena Tryout CAT?",
                "Tombol Ragu-ragu (atau pintasan huruf R di keyboard desktop) menandai nomor soal dengan warna kuning emas di peta navigasi 1-110 agar Anda mudah kembali meninjau soal tersebut sebelum mengakhiri ujian.",
            ),
            (
                "Kapan pembahasan lengkap dan kunci jawaban Tryout CAT ditampilkan?",
                "Untuk mencegah kebocoran kunci jawaban selama simulasi berlangsung, kunci jawaban dan pembahasan lengkap setiap soal baru dibuka secara otomatis di halaman Hasil setelah sesi Tryout selesai atau waktu habis.",
            ),
            (
                "Apakah saya langsung mendapat status Lulus atau Tidak Lulus Passing Grade setelah selesai?",
                "Ya. Sistem server GoCPNS langsung menghitung skor TWK, TIU, TKP, dan total skor Anda serta menampilkan status kelulusan ambang batas BKN (TWK >= 65, TIU >= 80, TKP >= 166) lengkap dengan rekomendasi topik yang perlu diperkuat.",
            ),
        ],
        "passing-grade": [
            (
                "Berapa nilai ambang batas (Passing Grade) SKD CPNS untuk jalur Umum?",
                "Untuk pelamar kebutuhan Umum, nilai ambang batas resmi SKD BKN adalah TWK minimal 65, TIU minimal 80, dan TKP minimal 166. Ketiga kategori wajib terpenuhi bersamaan agar dinyatakan memenuhi passing grade.",
            ),
            (
                "Jika total skor SKD saya 420 tetapi TWK hanya 60, apakah saya dinyatakan lulus passing grade?",
                "Tidak. Pada jalur Umum, syarat kelulusan ambang batas bersifat kumulatif per subtes (harus memenuhi TWK >= 65, TIU >= 80, dan TKP >= 166 secara bersamaan). Satu subtes saja yang kurang membuat peserta tidak memenuhi ambang batas.",
            ),
            (
                "Bagaimana aturan Passing Grade untuk kebutuhan khusus Cum Laude dan Diaspora?",
                "Berdasarkan Kepmenpan RB tentang Nilai Ambang Batas Kebutuhan Khusus, pelamar lulusan terbaik (Cum Laude) dan Diaspora mensyaratkan nilai kumulatif SKD paling rendah 311 dan nilai TIU paling rendah 85.",
            ),
            (
                "Bagaimana aturan Passing Grade untuk Penyandang Disabilitas dan Putra/Putri Papua?",
                "Pelamar kebutuhan khusus Penyandang Disabilitas serta Putra/Putri Papua dan Papua Barat mensyaratkan nilai kumulatif SKD paling rendah 286 dan nilai TIU paling rendah 60.",
            ),
            (
                "Apakah memenuhi Passing Grade otomatis menjamin lolos ke tahap SKB?",
                "Belum tentu. Memenuhi passing grade adalah syarat wajib pertama, namun peserta tetap akan diperingkat berdasarkan nilai total SKD tertinggi untuk diambil maksimal 3 kali jumlah kuota formasi guna mengikuti SKB.",
            ),
        ],
        "library": [
            (
                "Berapa jumlah berkas yang tersedia di Arsip Perpustakaan GoCPNS?",
                "Perpustakaan GoCPNS mengindeks 3.002 berkas belajar CPNS yang telah lulus audit keamanan dan keutuhan data, terdiri dari PDF modul dan soal, video pembahasan MP4/MKV, dokumen Word, slide presentasi, infografis cheat sheet, spreadsheet, dan arsip simulasi.",
            ),
            (
                "Apakah seluruh berkas di halaman Arsip aman dibuka dan diunduh?",
                "Ya. Seluruh berkas telah dipindai melalui verifikasi magic bytes dan hash SHA-256. Berkas berbahaya (.exe dan .apk), berkas korup byte nol, serta pamflet promosi telah dikeluarkan dan dicatat transparan di laporan audit korpus.",
            ),
            (
                "Bisakah saya membaca PDF dan menonton video pembelajaran langsung di browser?",
                "Ya. Berkas PDF, video MP4/MKV, dan gambar infografis disajikan langsung secara streaming (termasuk dukungan HTTP Range untuk pemutaran video yang mulus) sehingga Anda bisa belajar tanpa wajib mengunduh terlebih dahulu.",
            ),
            (
                "Bagaimana cara cepat menemukan materi SKB atau Formasi CPNS 2026 di halaman Arsip?",
                "Gunakan kotak pencarian kata kunci (misalnya ketik 'Kejaksaan', 'Pranata Komputer', 'Mahkamah Agung', atau 'Viracun') dikombinasikan dengan filter kategori (TWK, TIU, TKP, SKB, Tryout, Formasi 2026, Regulasi, Psikotes) dan filter format berkas.",
            ),
            (
                "Mengapa beberapa dokumen memiliki nama ekstensi lama namun tetap bisa dibuka sebagai PDF atau DOCX?",
                "Skrip katalogisasi GoCPNS mendeteksi tipe berkas asli berdasarkan magic bytes header (bukan sekadar nama ekstensi) sehingga cheat sheet berakhiran .id maupun modul .pdf_ dan .docx_ tetap disajikan dengan MIME type asli yang benar di peramban.",
            ),
        ],
    }

    rows: list[dict[str, Any]] = []
    for page_key, qa_list in faq_map.items():
        for idx, (question, answer) in enumerate(qa_list, start=1):
            rows.append({
                "page_key": page_key,
                "question": question,
                "answer": answer,
                "sort_order": idx,
            })
    return rows


def assert_no_em_dash(obj: Any, label: str) -> None:
    dumped = json.dumps(obj, ensure_ascii=False)
    assert "\u2014" not in dumped, f"Em dash found in {label}!"
    assert "\u2013" not in dumped, f"En dash found in {label}!"


def validate_questions(questions: list[dict[str, Any]]) -> None:
    expected_topics = {
        "twk": {
            "pancasila", "uud-1945", "nkri", "bhinneka-tunggal-ika",
            "nasionalisme", "bela-negara", "integritas", "bahasa-indonesia",
        },
        "tiu": {
            "analogi-verbal", "silogisme", "deret-angka",
            "aritmatika-himpunan", "perbandingan-kecepatan", "peluang-figural",
        },
        "tkp": {
            "pelayanan-publik", "jejaring-kerja", "sosial-budaya",
            "tik-cpns", "profesionalisme", "anti-radikalisme",
        },
        "skb": {
            "skb-pranata-komputer", "skb-pendidik-guru", "skb-kesehatan",
            "skb-hukum-kejaksaan", "skb-kebijakan-publik",
        },
    }

    cat_counts = collections.Counter()
    topic_counts = collections.Counter()
    pool_counts = collections.Counter()
    stems_seen: set[str] = set()

    for i, item in enumerate(questions):
        cat = item["category_slug"]
        topic = item["topic_slug"]
        assert cat in expected_topics, f"Unknown category at #{i}: {cat}"
        assert topic in expected_topics[cat], f"Unknown topic {topic} for {cat} at #{i}"
        assert item["difficulty"] in ("mudah", "sedang", "hots"), f"Bad difficulty at #{i}"
        assert len(item["stem"].strip()) >= 15, f"Short stem at #{i}"
        assert item["stem"] not in stems_seen, f"Duplicate stem at #{i}: {item['stem'][:50]}"
        stems_seen.add(item["stem"])
        assert len(item["options"]) == 5, f"Not 5 options at #{i}"
        opt_keys = [o["key"] for o in item["options"]]
        assert opt_keys == ["A", "B", "C", "D", "E"], f"Bad option keys at #{i}"
        opt_texts = [o["text"].strip() for o in item["options"]]
        assert len(set(opt_texts)) == 5, f"Duplicate option text at #{i}"
        assert all(len(t) >= 1 for t in opt_texts), f"Empty option at #{i}"
        assert len(item["explanation"].strip()) >= 20, f"Short explanation at #{i}"
        assert len(item["source_label"].strip()) >= 5, f"Short source_label at #{i}"

        if cat == "tkp":
            assert item["correct_option"] is None, f"TKP must have null correct_option at #{i}"
            sc = item["tkp_scores"]
            assert isinstance(sc, dict) and set(sc.keys()) == {"A", "B", "C", "D", "E"}
            assert sorted(sc.values()) == [1, 2, 3, 4, 5], f"Bad tkp_scores at #{i}"
        else:
            assert item["correct_option"] in ("A", "B", "C", "D", "E"), f"Bad correct_option at #{i}"
            assert item["tkp_scores"] is None, f"Non-TKP must have null tkp_scores at #{i}"

        cat_counts[cat] += 1
        topic_counts[(cat, topic)] += 1
        if item["is_tryout_pool"]:
            pool_counts[cat] += 1

    assert len(questions) >= 180, f"Total questions {len(questions)} < 180"
    assert cat_counts["twk"] >= 45, f"TWK {cat_counts['twk']} < 45"
    assert cat_counts["tiu"] >= 50, f"TIU {cat_counts['tiu']} < 50"
    assert cat_counts["tkp"] >= 55, f"TKP {cat_counts['tkp']} < 55"
    assert cat_counts["skb"] >= 30, f"SKB {cat_counts['skb']} < 30"
    assert pool_counts["twk"] >= 35, f"TWK tryout pool {pool_counts['twk']} < 35"
    assert pool_counts["tiu"] >= 40, f"TIU tryout pool {pool_counts['tiu']} < 40"
    assert pool_counts["tkp"] >= 50, f"TKP tryout pool {pool_counts['tkp']} < 50"

    # Verify every expected topic has at least 5 questions
    for cat, topics in expected_topics.items():
        for topic in topics:
            assert topic_counts[(cat, topic)] >= 5, f"Topic {cat}/{topic} has only {topic_counts[(cat, topic)]}"

    assert_no_em_dash(questions, "questions_curated.json")
    print("Questions validated OK:", dict(cat_counts), "tryout_pool:", dict(pool_counts), "total:", len(questions))


def validate_materials(materials: list[dict[str, Any]]) -> None:
    assert len(materials) >= 20, f"Materials {len(materials)} < 20"
    slugs: set[str] = set()
    valid_cats = {"twk", "tiu", "tkp", "skb"}
    for i, m in enumerate(materials):
        assert m["category_slug"] in valid_cats, f"Invalid material category at #{i}: {m['category_slug']}"
        assert m["slug"] not in slugs, f"Duplicate material slug: {m['slug']}"
        slugs.add(m["slug"])
        assert len(m["slug"]) <= 160
        assert len(m["title"]) <= 200
        assert len(m["seo_title"]) <= 160
        assert len(m["seo_description"]) <= 320
        assert len(m["source_reference"]) <= 255
        assert isinstance(m["content_sections"], list) and len(m["content_sections"]) >= 2
        for sec in m["content_sections"]:
            assert "heading" in sec and "body" in sec and "bullets" in sec
            assert isinstance(sec["bullets"], list) and len(sec["bullets"]) >= 2
    assert_no_em_dash(materials, "study_materials.json")
    print("Materials validated OK:", len(materials))


def validate_faqs(faqs: list[dict[str, Any]]) -> None:
    expected_keys = {"home", "twk", "tiu", "tkp", "skb", "tryout", "passing-grade", "library"}
    seen_keys = {f["page_key"] for f in faqs}
    assert seen_keys == expected_keys, f"FAQ page_keys mismatch: {seen_keys} vs {expected_keys}"
    for f in faqs:
        assert len(f["question"]) <= 255
        assert len(f["answer"]) >= 30
    assert_no_em_dash(faqs, "faqs.json")
    print("FAQs validated OK:", len(faqs), "across", len(seen_keys), "page_keys")


def main() -> int:
    DATA_DIR.mkdir(parents=True, exist_ok=True)

    questions = (
        get_twk_questions()
        + get_tiu_questions()
        + get_tkp_questions()
        + get_skb_questions()
    )
    validate_questions(questions)

    materials = build_study_materials()
    validate_materials(materials)

    faqs = build_faqs()
    validate_faqs(faqs)

    (DATA_DIR / "questions_curated.json").write_text(
        json.dumps(questions, ensure_ascii=False, indent=2), encoding="utf-8"
    )
    (DATA_DIR / "study_materials.json").write_text(
        json.dumps(materials, ensure_ascii=False, indent=2), encoding="utf-8"
    )
    (DATA_DIR / "faqs.json").write_text(
        json.dumps(faqs, ensure_ascii=False, indent=2), encoding="utf-8"
    )
    print("Wrote questions_curated.json, study_materials.json, and faqs.json successfully.")
    return 0


if __name__ == "__main__":
    sys.exit(main())
