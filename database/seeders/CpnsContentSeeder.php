<?php

namespace Database\Seeders;

use App\Models\Badge;
use App\Models\Category;
use App\Models\Faq;
use App\Models\LibraryResource;
use App\Models\Question;
use App\Models\StudyMaterial;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CpnsContentSeeder extends Seeder
{
    public function run(): void
    {
        $categories = $this->seedCategories();
        $topics = $this->seedTopics($categories);
        $this->seedBadges();
        $this->seedQuestions($categories, $topics);
        $this->seedStudyMaterials($categories, $topics);
        $this->seedLibraryResources();
        $this->seedFaqs();
    }

    /**
     * @return array<string, Category>
     */
    private function seedCategories(): array
    {
        $definitions = [
            [
                'slug' => 'twk',
                'name' => 'Tes Wawasan Kebangsaan',
                'short_name' => 'TWK',
                'description' => 'Mengukur penguasaan pengetahuan dan kemampuan mengimplementasikan nilai Pancasila, UUD 1945, NKRI, Bhinneka Tunggal Ika, nasionalisme, bela negara, integritas, dan Bahasa Indonesia baku.',
                'passing_grade' => 65,
                'question_count_tryout' => 30,
                'accent_hex' => '#1E3A5F',
                'seo_title' => 'Latihan Soal TWK CPNS Terbaru & Pembahasan | GoCPNS',
                'seo_description' => 'Latihan soal TWK CPNS lengkap kisi-kisi BKN: Pancasila, UUD 1945, NKRI, Bela Negara, Integritas, dan Bahasa Indonesia beserta pembahasan tuntas.',
                'sort_order' => 1,
            ],
            [
                'slug' => 'tiu',
                'name' => 'Tes Intelegensia Umum',
                'short_name' => 'TIU',
                'description' => 'Mengukur kemampuan verbal (analogi dan silogisme), kemampuan numerik (deret angka, berhitung cepat, perbandingan, peluang), serta penalaran figural logis.',
                'passing_grade' => 80,
                'question_count_tryout' => 35,
                'accent_hex' => '#D99B16',
                'seo_title' => 'Latihan Soal TIU CPNS Verbal, Numerik & Figural | GoCPNS',
                'seo_description' => 'Asah kecepatan dan ketepatan menjawab soal TIU CPNS meliputi analogi, silogisme, deret angka, aritmatika, perbandingan, dan figural dengan trik cepat.',
                'sort_order' => 2,
            ],
            [
                'slug' => 'tkp',
                'name' => 'Tes Karakteristik Pribadi',
                'short_name' => 'TKP',
                'description' => 'Menilai perilaku profesional ASN pada aspek pelayanan publik, jejaring kerja, sosial budaya, teknologi informasi dan komunikasi, profesionalisme, dan anti radikalisme dengan skala poin 1 sampai 5.',
                'passing_grade' => 166,
                'question_count_tryout' => 45,
                'accent_hex' => '#15803D',
                'seo_title' => 'Latihan Soal TKP CPNS Bobot Skor 1-5 Terbaru | GoCPNS',
                'seo_description' => 'Latihan soal TKP CPNS resmi dengan sistem bobot poin 1 sampai 5 lengkap pembahasan opsi terbaik untuk tembus Passing Grade 166.',
                'sort_order' => 3,
            ],
            [
                'slug' => 'skb',
                'name' => 'Seleksi Kompetensi Bidang',
                'short_name' => 'SKB',
                'description' => 'Latihan kompetensi teknis sesuai rumpun jabatan ASN termasuk Pranata Komputer/IT, Tenaga Pendidik/Guru, Kesehatan, Hukum/Kejaksaan, dan Kebijakan Publik.',
                'passing_grade' => null,
                'question_count_tryout' => 0,
                'accent_hex' => '#C22A2A',
                'seo_title' => 'Latihan Soal SKB CPNS Berbagai Formasi Jabatan | GoCPNS',
                'seo_description' => 'Bank soal SKB CPNS pilihan untuk formasi Pranata Komputer, Guru, Kesehatan, Hukum Kejaksaan, dan Kebijakan Publik lengkap pembahasan.',
                'sort_order' => 4,
            ],
        ];

        $map = [];
        foreach ($definitions as $def) {
            $map[$def['slug']] = Category::updateOrCreate(
                ['slug' => $def['slug']],
                $def
            );
        }

        return $map;
    }

    /**
     * @param  array<string, Category>  $categories
     * @return array<string, Topic>
     */
    private function seedTopics(array $categories): array
    {
        $definitions = [
            // TWK (8 stages)
            ['twk', 'pancasila', 'Pancasila & Pengamalan Sila', 1, 'Penerapan butir-butir Pancasila, kedudukan sebagai dasar negara dan ideologi terbuka dalam kehidupan bermasyarakat serta pelayanan ASN.', 10],
            ['twk', 'uud-1945', 'UUD 1945 & Lembaga Negara', 2, 'Pembukaan UUD 1945, pasal-pasal strategis hasil amandemen, serta kewenangan MPR, DPR, DPD, Presiden, MA, MK, KY, dan BPK.', 12],
            ['twk', 'nkri', 'NKRI & Otonomi Daerah', 3, 'Sistem pemerintahan Negara Kesatuan Republik Indonesia, wawasan nusantara, pembagian urusan pusat dan daerah, serta kebijakan strategis nasional.', 10],
            ['twk', 'bhinneka-tunggal-ika', 'Bhinneka Tunggal Ika', 4, 'Pengelolaan keberagaman suku, agama, budaya, toleransi aktif, dan harmonisasi sosial dalam bingkai persatuan Indonesia.', 10],
            ['twk', 'nasionalisme', 'Nasionalisme & Sejarah Bangsa', 5, 'Semangat kebangsaan, peran organisasi pergerakan nasional, Sumpah Pemuda, proklamasi, dan implementasi cinta tanah air di era modern.', 10],
            ['twk', 'bela-negara', 'Bela Negara & Ketahanan Nasional', 6, 'Lima nilai dasar bela negara, sistem pertahanan semesta (Sishankamrata), serta kesiapsiagaan ASN menghadapi ancaman nonmiliter.', 10],
            ['twk', 'integritas', 'Integritas & Anti Korupsi', 7, 'Nilai kejujuran, transparansi, pencegahan gratifikasi, kode etik ASN, dan komitmen anti korupsi dalam birokrasi.', 10],
            ['twk', 'bahasa-indonesia', 'Bahasa Indonesia Baku & Penalaran Teks', 8, 'Kalimat efektif, EYD V, ide pokok paragraf, konjungsi, dan kaidah penulisan surat dinas resmi pemerintahan.', 12],

            // TIU (6 stages)
            ['tiu', 'analogi-verbal', 'Analogi & Hubungan Kata', 1, 'Mengidentifikasi pola hubungan makna antar pasangan kata secara cepat dan tepat untuk menaklukkan soal verbal TIU.', 10],
            ['tiu', 'silogisme', 'Silogisme & Penalaran Analitis', 2, 'Penarikan kesimpulan logis menggunakan modus ponens, modus tollens, ekuivalensi implikasi, serta urutan posisi duduk dan jadwal.', 12],
            ['tiu', 'deret-angka', 'Deret Angka & Pola Bilangan', 3, 'Mengenali pola aritmatika, geometri, deret bertingkat, Fibonacci, dan lompat dua atau tiga larik secara sistematis.', 10],
            ['tiu', 'aritmatika-himpunan', 'Aritmatika Sosial & Himpunan', 4, 'Hitung cepat pecahan, persentase, diskon, bunga tunggal, rata-rata gabungan, dan diagram Venn dua atau tiga himpunan.', 12],
            ['tiu', 'perbandingan-kecepatan', 'Perbandingan, Jarak & Kecepatan', 5, 'Perbandingan senilai, berbalik nilai, perbandingan kuantitatif X dan Y, serta soal waktu berpapasan dan menyusul.', 12],
            ['tiu', 'peluang-figural', 'Peluang, Kombinatorika & Logika Figural', 6, 'Kaidah pencacahan, permutasi, kombinasi, peluang kejadian, serta penalaran pola rotasi, pencerminan, dan serial gambar.', 12],

            // TKP (6 stages)
            ['tkp', 'pelayanan-publik', 'Pelayanan Publik Prima', 1, 'Menempatkan kepuasan, kecepatan, keadilan, dan keramahan kepada masyarakat sebagai prioritas utama seorang ASN.', 10],
            ['tkp', 'jejaring-kerja', 'Jejaring Kerja & Kolaborasi', 2, 'Membangun sinergi lintas unit, komunikasi efektif, saling menghargai kontribusi rekan kerja, dan memperluas kolaborasi produktif.', 10],
            ['tkp', 'sosial-budaya', 'Sosial Budaya & Adaptasi', 3, 'Sikap inklusif, empati tinggi, menghormati kearifan lokal, dan mampu bekerja sama di lingkungan majemuk.', 10],
            ['tkp', 'tik-cpns', 'Teknologi Informasi & Transformasi Digital', 4, 'Pemanfaatan perangkat digital secara aman, etis, efisien, dan adaptif untuk meningkatkan kualitas kinerja instansi.', 10],
            ['tkp', 'profesionalisme', 'Profesionalisme & Tanggung Jawab', 5, 'Menjaga fokus pada target kerja, disiplin, objektif, dan tetap tuntas menjalankan tugas meski menghadapi tekanan atau konflik kepentingan.', 10],
            ['tkp', 'anti-radikalisme', 'Anti Radikalisme & Wawasan Kebangsaan', 6, 'Menolak paham intoleran, menjaga ruang publik dari narasi pemecah belah, serta meneguhkan kesetiaan pada Pancasila dan NKRI.', 10],

            // SKB (5 stages)
            ['skb', 'skb-pranata-komputer', 'SKB Pranata Komputer & TI', 1, 'Basis data relasional, jaringan komputer, keamanan siber, rekayasa perangkat lunak, dan tata kelola SPBE pemerintahan.', 15],
            ['skb', 'skb-pendidik-guru', 'SKB Tenaga Pendidik & Guru', 2, 'Pedagogik modern, asesmen pembelajaran, Kurikulum Merdeka, psikologi perkembangan peserta didik, dan evaluasi hasil belajar.', 15],
            ['skb', 'skb-kesehatan', 'SKB Kesehatan & Keperawatan', 3, 'Kesehatan masyarakat, pencegahan penyakit menular, keselamatan pasien, etika profesi kesehatan, dan sistem jaminan kesehatan nasional.', 15],
            ['skb', 'skb-hukum-kejaksaan', 'SKB Hukum, Peradilan & Kejaksaan', 4, 'Asas hukum pidana dan perdata, hukum acara, tata usaha negara, peraturan perundang-undangan, serta integritas aparat penegak hukum.', 15],
            ['skb', 'skb-kebijakan-publik', 'SKB Administrasi & Kebijakan Publik', 5, 'Manajemen ASN, siklus perumusan dan evaluasi kebijakan publik, perencanaan anggaran berbasis kinerja, dan reformasi birokrasi.', 15],
        ];

        $map = [];
        foreach ($definitions as [$catSlug, $slug, $name, $stageNumber, $summary, $minutes]) {
            $category = $categories[$catSlug];
            $topic = Topic::updateOrCreate(
                [
                    'category_id' => $category->id,
                    'slug' => $slug,
                ],
                [
                    'name' => $name,
                    'stage_number' => $stageNumber,
                    'summary' => $summary,
                    'seo_title' => "Latihan Soal {$name} ({$category->short_name} CPNS) | GoCPNS",
                    'seo_description' => "Kerjakan latihan soal {$name} kategori {$category->short_name} CPNS lengkap dengan pembahasan tuntas, combo XP, dan bintang stage di GoCPNS.",
                    'estimated_minutes' => $minutes,
                    'is_published' => true,
                ]
            );
            $map["{$catSlug}:{$slug}"] = $topic;
        }

        return $map;
    }

    private function seedBadges(): void
    {
        $badges = [
            [
                'slug' => 'langkah-pertama',
                'name' => 'Langkah Pertama ASN',
                'description' => 'Menyelesaikan sesi latihan atau Tryout pertama di GoCPNS.',
                'icon_key' => 'compass',
                'xp_bonus' => 50,
            ],
            [
                'slug' => 'pejuang-combo',
                'name' => 'Pejuang Combo x5',
                'description' => 'Mencapai minimal 5 jawaban benar beruntun dalam satu sesi latihan.',
                'icon_key' => 'flame',
                'xp_bonus' => 75,
            ],
            [
                'slug' => 'bintang-sempurna',
                'name' => 'Bintang Tiga Stage',
                'description' => 'Meraih 3 bintang penuh pada salah satu stage latihan CPNS.',
                'icon_key' => 'star',
                'xp_bonus' => 100,
            ],
            [
                'slug' => 'lulus-passing-grade',
                'name' => 'Lulus Passing Grade BKN',
                'description' => 'Melampaui ambang batas resmi TWK 65, TIU 80, dan TKP 166 dalam Tryout CAT.',
                'icon_key' => 'shield-check',
                'xp_bonus' => 250,
            ],
            [
                'slug' => 'konsisten-3-hari',
                'name' => 'Streak 3 Hari',
                'description' => 'Berlatih konsisten selama 3 hari berturut-turut (WIB).',
                'icon_key' => 'calendar',
                'xp_bonus' => 100,
            ],
            [
                'slug' => 'konsisten-7-hari',
                'name' => 'Disiplin 7 Hari',
                'description' => 'Menjaga nyala streak belajar selama 7 hari penuh tanpa putus.',
                'icon_key' => 'trophy',
                'xp_bonus' => 200,
            ],
            [
                'slug' => 'master-skd',
                'name' => 'Veteran 10 Sesi',
                'description' => 'Menyelesaikan minimal 10 sesi latihan dan Tryout CAT di GoCPNS.',
                'icon_key' => 'medal',
                'xp_bonus' => 150,
            ],
            [
                'slug' => 'pangkat-analis',
                'name' => 'Pangkat Analis Muda',
                'description' => 'Mencapai Level 5 dan menyandang pangkat Analis Muda Nusantara.',
                'icon_key' => 'crown',
                'xp_bonus' => 150,
            ],
        ];

        foreach ($badges as $badge) {
            Badge::updateOrCreate(['slug' => $badge['slug']], $badge);
        }
    }

    /**
     * @param  array<string, Category>  $categories
     * @param  array<string, Topic>  $topics
     */
    private function seedQuestions(array $categories, array &$topics): void
    {
        $items = [];
        foreach (['questions_curated.json', 'questions_extracted.json'] as $file) {
            $loaded = $this->readJsonData($file, 'questions');
            if ($loaded !== null) {
                $items = array_merge($items, $loaded);
            }
        }
        if (empty($items)) {
            return;
        }

        foreach ($items as $row) {
            if (! is_array($row) || empty($row['category_slug']) || empty($row['topic_slug']) || empty($row['stem'])) {
                continue;
            }

            $catSlug = strtolower((string) $row['category_slug']);
            $topicSlug = strtolower((string) $row['topic_slug']);

            if (! isset($categories[$catSlug])) {
                continue;
            }

            $category = $categories[$catSlug];
            $compositeKey = "{$catSlug}:{$topicSlug}";

            if (! isset($topics[$compositeKey])) {
                $nextStage = (int) Topic::query()->where('category_id', $category->id)->max('stage_number') + 1;
                $topicName = Str::title(str_replace('-', ' ', $topicSlug));
                $topics[$compositeKey] = Topic::create([
                    'category_id' => $category->id,
                    'slug' => $topicSlug,
                    'name' => $topicName,
                    'stage_number' => $nextStage,
                    'summary' => "Latihan soal terkurasi topik {$topicName} untuk persiapan {$category->short_name} CPNS.",
                    'seo_title' => "Latihan Soal {$topicName} ({$category->short_name} CPNS) | GoCPNS",
                    'seo_description' => "Kerjakan latihan soal {$topicName} kategori {$category->short_name} CPNS lengkap pembahasan di GoCPNS.",
                    'estimated_minutes' => 10,
                    'is_published' => true,
                ]);
            }

            $topic = $topics[$compositeKey];
            $stem = trim((string) $row['stem']);

            $options = [];
            foreach (($row['options'] ?? []) as $opt) {
                if (is_array($opt) && isset($opt['key'], $opt['text'])) {
                    $options[] = [
                        'key' => strtoupper(trim((string) $opt['key'])),
                        'text' => trim((string) $opt['text']),
                    ];
                }
            }

            $tkpScores = null;
            if ($catSlug === 'tkp' && is_array($row['tkp_scores'] ?? null)) {
                $tkpScores = [];
                foreach ($row['tkp_scores'] as $k => $v) {
                    $tkpScores[strtoupper((string) $k)] = (int) $v;
                }
            }

            Question::updateOrCreate(
                [
                    'category_id' => $category->id,
                    'topic_id' => $topic->id,
                    'stem' => $stem,
                ],
                [
                    'difficulty' => strtolower((string) ($row['difficulty'] ?? 'sedang')),
                    'options' => $options,
                    'correct_option' => $catSlug === 'tkp'
                        ? null
                        : (isset($row['correct_option']) ? strtoupper(trim((string) $row['correct_option'])) : null),
                    'tkp_scores' => $tkpScores,
                    'explanation' => trim((string) ($row['explanation'] ?? '')),
                    'source_label' => isset($row['source_label']) ? mb_substr(trim((string) $row['source_label']), 0, 191) : null,
                    'is_tryout_pool' => (bool) ($row['is_tryout_pool'] ?? false),
                    'is_published' => (bool) ($row['is_published'] ?? true),
                ]
            );
        }
    }

    /**
     * @param  array<string, Category>  $categories
     * @param  array<string, Topic>  $topics
     */
    private function seedStudyMaterials(array $categories, array $topics): void
    {
        $items = $this->readJsonData('study_materials.json', 'materials');
        if ($items === null) {
            return;
        }

        foreach ($items as $row) {
            if (! is_array($row) || empty($row['slug']) || empty($row['title'])) {
                continue;
            }

            $catSlug = strtolower((string) ($row['category_slug'] ?? 'twk'));
            if (! isset($categories[$catSlug])) {
                $catSlug = 'twk';
            }

            $category = $categories[$catSlug];
            $topicSlug = isset($row['topic_slug']) && is_string($row['topic_slug'])
                ? strtolower($row['topic_slug'])
                : null;
            $topic = $topicSlug !== null ? ($topics["{$catSlug}:{$topicSlug}"] ?? null) : null;

            StudyMaterial::updateOrCreate(
                ['slug' => mb_substr((string) $row['slug'], 0, 160)],
                [
                    'category_id' => $category->id,
                    'topic_id' => $topic?->id,
                    'title' => mb_substr(trim((string) $row['title']), 0, 200),
                    'excerpt' => trim((string) ($row['excerpt'] ?? '')),
                    'content_sections' => is_array($row['content_sections'] ?? null) ? $row['content_sections'] : [],
                    'reading_minutes' => max(1, (int) ($row['reading_minutes'] ?? 5)),
                    'source_reference' => isset($row['source_reference']) ? mb_substr(trim((string) $row['source_reference']), 0, 255) : null,
                    'seo_title' => mb_substr(trim((string) ($row['seo_title'] ?? $row['title'])), 0, 160),
                    'seo_description' => mb_substr(trim((string) ($row['seo_description'] ?? $row['excerpt'] ?? '')), 0, 320),
                    'is_published' => (bool) ($row['is_published'] ?? true),
                ]
            );
        }
    }

    private function seedLibraryResources(): void
    {
        $items = $this->readJsonData('library_resources.json', 'resources');
        if ($items === null) {
            return;
        }

        $now = now()->toDateTimeString();
        $batch = [];
        $activeSlugs = [];

        foreach ($items as $row) {
            if (! is_array($row) || empty($row['slug']) || empty($row['relative_path'])) {
                continue;
            }

            $slug = mb_substr((string) $row['slug'], 0, 191);
            $activeSlugs[] = $slug;

            $batch[] = [
                'slug' => $slug,
                'title' => mb_substr(trim((string) ($row['title'] ?? $row['original_filename'] ?? 'Arsip CPNS')), 0, 255),
                'original_filename' => mb_substr((string) ($row['original_filename'] ?? basename((string) $row['relative_path'])), 0, 255),
                'relative_path' => mb_substr((string) $row['relative_path'], 0, 500),
                'category_slug' => mb_substr(strtolower((string) ($row['category_slug'] ?? 'tryout')), 0, 40),
                'format_type' => mb_substr(strtolower((string) ($row['format_type'] ?? 'pdf')), 0, 30),
                'mime_type' => mb_substr((string) ($row['mime_type'] ?? 'application/pdf'), 0, 120),
                'file_size_bytes' => max(0, (int) ($row['file_size_bytes'] ?? 0)),
                'sha256_hash' => mb_substr((string) ($row['sha256_hash'] ?? str_repeat('0', 64)), 0, 64),
                'text_excerpt' => isset($row['text_excerpt']) && is_string($row['text_excerpt']) && trim($row['text_excerpt']) !== ''
                    ? mb_substr(trim($row['text_excerpt']), 0, 2000)
                    : null,
                'page_count' => isset($row['page_count']) && is_numeric($row['page_count']) ? (int) $row['page_count'] : null,
                'is_published' => (bool) ($row['is_published'] ?? true),
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (count($batch) >= 250) {
                LibraryResource::upsert(
                    $batch,
                    ['slug'],
                    [
                        'title', 'original_filename', 'relative_path', 'category_slug',
                        'format_type', 'mime_type', 'file_size_bytes', 'sha256_hash',
                        'text_excerpt', 'page_count', 'is_published', 'updated_at',
                    ]
                );
                $batch = [];
            }
        }

        if (count($batch) > 0) {
            LibraryResource::upsert(
                $batch,
                ['slug'],
                [
                    'title', 'original_filename', 'relative_path', 'category_slug',
                    'format_type', 'mime_type', 'file_size_bytes', 'sha256_hash',
                    'text_excerpt', 'page_count', 'is_published', 'updated_at',
                ]
            );
        }

        if (count($activeSlugs) > 0) {
            LibraryResource::query()->whereNotIn('slug', $activeSlugs)->delete();
        }
    }

    private function seedFaqs(): void
    {
        $raw = $this->readJsonRaw('faqs.json');
        if ($raw === null) {
            return;
        }

        $rows = [];

        if (isset($raw['faqs']) && is_array($raw['faqs'])) {
            $raw = $raw['faqs'];
        }

        if (array_is_list($raw)) {
            $rows = $raw;
        } else {
            // Support grouped format: { "home": [ {question, answer}, ... ], ... }
            foreach ($raw as $pageKey => $list) {
                if (! is_array($list)) {
                    continue;
                }
                foreach (array_values($list) as $idx => $faq) {
                    if (is_array($faq)) {
                        $faq['page_key'] = (string) $pageKey;
                        $faq['sort_order'] = (int) ($faq['sort_order'] ?? ($idx + 1));
                        $rows[] = $faq;
                    }
                }
            }
        }

        foreach ($rows as $index => $row) {
            if (! is_array($row) || empty($row['page_key']) || empty($row['question']) || empty($row['answer'])) {
                continue;
            }

            Faq::updateOrCreate(
                [
                    'page_key' => mb_substr(strtolower((string) $row['page_key']), 0, 60),
                    'question' => mb_substr(trim((string) $row['question']), 0, 255),
                ],
                [
                    'answer' => trim((string) $row['answer']),
                    'sort_order' => (int) ($row['sort_order'] ?? ($index + 1)),
                ]
            );
        }
    }

    /**
     * @return array<int, mixed>|null
     */
    private function readJsonData(string $filename, string $wrapperKey): ?array
    {
        $decoded = $this->readJsonRaw($filename);
        if ($decoded === null) {
            return null;
        }

        if (isset($decoded[$wrapperKey]) && is_array($decoded[$wrapperKey])) {
            return $decoded[$wrapperKey];
        }

        return array_is_list($decoded) ? $decoded : null;
    }

    /**
     * @return array<mixed>|null
     */
    private function readJsonRaw(string $filename): ?array
    {
        $path = database_path('data/' . $filename);
        if (! is_file($path) || ! is_readable($path)) {
            return null;
        }

        $content = file_get_contents($path);
        if ($content === false) {
            return null;
        }

        $decoded = json_decode($content, true);

        return (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) ? $decoded : null;
    }
}
