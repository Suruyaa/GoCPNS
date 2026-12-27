<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Question;
use App\Models\Topic;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ImportQuestionsCommand extends Command
{
    protected $signature = 'gocpns:import-questions {file : Path ke berkas JSON bank soal GoCPNS} {--dry-run : Validasi skema tanpa menyimpan ke database}';

    protected $description = 'Validasi dan impor bank soal CPNS terkurasi dari berkas JSON ke database.';

    public function handle(): int
    {
        $filePath = (string) $this->argument('file');
        $resolvedPath = realpath($filePath);

        if ($resolvedPath === false || ! is_file($resolvedPath) || ! is_readable($resolvedPath)) {
            $this->error("Berkas tidak ditemukan atau tidak dapat dibaca: {$filePath}");

            return self::FAILURE;
        }

        $raw = file_get_contents($resolvedPath);
        if ($raw === false) {
            $this->error('Gagal membaca isi berkas.');

            return self::FAILURE;
        }

        $decoded = json_decode($raw, true);
        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decoded)) {
            $this->error('Format JSON tidak valid: ' . json_last_error_msg());

            return self::FAILURE;
        }

        $items = isset($decoded['questions']) && is_array($decoded['questions'])
            ? $decoded['questions']
            : $decoded;

        if (! array_is_list($items) || count($items) === 0) {
            $this->error('JSON tidak berisi daftar soal yang valid.');

            return self::FAILURE;
        }

        $categories = Category::query()->get()->keyBy('slug');
        $topicsByComposite = Topic::query()
            ->with('category')
            ->get()
            ->keyBy(fn (Topic $t) => ($t->category?->slug ?? '') . ':' . $t->slug);

        $dryRun = (bool) $this->option('dry-run');
        $imported = 0;
        $updated = 0;
        $skipped = 0;

        foreach ($items as $index => $row) {
            $rowNumber = $index + 1;
            if (! is_array($row)) {
                $this->warn("Baris #{$rowNumber} dilewati: bukan objek soal.");
                $skipped++;
                continue;
            }

            $validator = Validator::make($row, [
                'category_slug' => ['required', 'string', 'in:twk,tiu,tkp,skb'],
                'topic_slug' => ['required', 'string', 'max:100'],
                'difficulty' => ['required', 'string', 'in:mudah,sedang,hots'],
                'stem' => ['required', 'string', 'min:10'],
                'options' => ['required', 'array', 'size:5'],
                'options.*.key' => ['required', 'string', 'in:A,B,C,D,E'],
                'options.*.text' => ['required', 'string', 'min:1'],
                'correct_option' => ['nullable', 'string', 'in:A,B,C,D,E'],
                'tkp_scores' => ['nullable', 'array'],
                'explanation' => ['required', 'string', 'min:5'],
                'source_label' => ['nullable', 'string', 'max:191'],
                'is_tryout_pool' => ['nullable', 'boolean'],
                'is_published' => ['nullable', 'boolean'],
            ]);

            if ($validator->fails()) {
                $this->warn("Baris #{$rowNumber} gagal validasi: " . $validator->errors()->first());
                $skipped++;
                continue;
            }

            $categorySlug = strtolower((string) $row['category_slug']);
            $topicSlug = strtolower((string) $row['topic_slug']);

            if ($categorySlug === 'tkp') {
                $scores = $row['tkp_scores'] ?? null;
                if (! is_array($scores) || count($scores) !== 5) {
                    $this->warn("Baris #{$rowNumber} (TKP) wajib memiliki tkp_scores untuk 5 opsi A-E.");
                    $skipped++;
                    continue;
                }
                $scoreValues = array_map('intval', array_values($scores));
                sort($scoreValues);
                if ($scoreValues !== [1, 2, 3, 4, 5]) {
                    $this->warn("Baris #{$rowNumber} (TKP) bobot tkp_scores harus tepat 1, 2, 3, 4, 5.");
                    $skipped++;
                    continue;
                }
            } elseif (empty($row['correct_option'])) {
                $this->warn("Baris #{$rowNumber} ({$categorySlug}) wajib memiliki correct_option A-E.");
                $skipped++;
                continue;
            }

            /** @var Category|null $category */
            $category = $categories->get($categorySlug);
            if ($category === null) {
                $this->warn("Baris #{$rowNumber} dilewati: kategori '{$categorySlug}' belum ada di database.");
                $skipped++;
                continue;
            }

            $compositeKey = "{$categorySlug}:{$topicSlug}";
            /** @var Topic|null $topic */
            $topic = $topicsByComposite->get($compositeKey);
            if ($topic === null) {
                if ($dryRun) {
                    $imported++;
                    continue;
                }

                $nextStage = (int) Topic::query()->where('category_id', $category->id)->max('stage_number') + 1;
                $topicName = Str::title(str_replace('-', ' ', $topicSlug));
                $topic = Topic::create([
                    'category_id' => $category->id,
                    'slug' => $topicSlug,
                    'name' => $topicName,
                    'stage_number' => $nextStage,
                    'summary' => "Latihan soal terkurasi topik {$topicName} untuk kategori {$category->short_name} CPNS.",
                    'seo_title' => "Latihan Soal {$topicName} ({$category->short_name} CPNS) | GoCPNS",
                    'seo_description' => "Kerjakan soal latihan {$topicName} ({$category->short_name}) lengkap dengan pembahasan tuntas dan XP di GoCPNS.",
                    'estimated_minutes' => 10,
                    'is_published' => true,
                ]);
                $topic->setRelation('category', $category);
                $topicsByComposite->put($compositeKey, $topic);
            }

            if ($dryRun) {
                $imported++;
                continue;
            }

            $stem = trim((string) $row['stem']);
            $existing = Question::query()
                ->where('category_id', $category->id)
                ->where('topic_id', $topic->id)
                ->where('stem', $stem)
                ->first();

            $payload = [
                'category_id' => $category->id,
                'topic_id' => $topic->id,
                'difficulty' => strtolower((string) $row['difficulty']),
                'stem' => $stem,
                'options' => array_values(array_map(fn (array $opt): array => [
                    'key' => strtoupper(trim((string) $opt['key'])),
                    'text' => trim((string) $opt['text']),
                ], $row['options'])),
                'correct_option' => $categorySlug === 'tkp' ? null : strtoupper(trim((string) $row['correct_option'])),
                'tkp_scores' => $categorySlug === 'tkp'
                    ? array_combine(
                        array_map('strtoupper', array_keys($row['tkp_scores'])),
                        array_map('intval', array_values($row['tkp_scores']))
                    )
                    : null,
                'explanation' => trim((string) $row['explanation']),
                'source_label' => isset($row['source_label']) ? mb_substr(trim((string) $row['source_label']), 0, 191) : null,
                'is_tryout_pool' => (bool) ($row['is_tryout_pool'] ?? false),
                'is_published' => (bool) ($row['is_published'] ?? true),
            ];

            if ($existing !== null) {
                $existing->fill($payload)->save();
                $updated++;
            } else {
                Question::create($payload);
                $imported++;
            }
        }

        $modeLabel = $dryRun ? '[DRY-RUN] ' : '';
        $this->info("{$modeLabel}Selesai memproses bank soal: {$imported} baru, {$updated} diperbarui, {$skipped} dilewati.");

        return self::SUCCESS;
    }
}
