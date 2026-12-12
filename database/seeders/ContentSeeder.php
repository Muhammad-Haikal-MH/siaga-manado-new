<?php

namespace Database\Seeders;

use App\Models\ContentItem;
use App\Services\MitigationMockService;
use App\Services\NewsMockService;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $news = app(NewsMockService::class)->getAllNews();
        foreach ($news as $index => $item) {
            [$day, $month, $year] = explode(' ', $item['publishedAt']);
            $monthNumber = ['Januari' => 1, 'Februari' => 2, 'Maret' => 3, 'April' => 4, 'Mei' => 5, 'Juni' => 6, 'Juli' => 7, 'Agustus' => 8, 'September' => 9, 'Oktober' => 10, 'November' => 11, 'Desember' => 12][$month];
            ContentItem::firstOrCreate(['slug' => $item['slug']], [
                'type' => 'news',
                'title' => $item['title'],
                'category' => $item['category'],
                'summary' => $item['summary'],
                'body' => implode("\n\n", $item['content']),
                'image_url' => $item['imageUrl'],
                'payload' => $item,
                'status' => strtolower($item['status']),
                'published_at' => now()->setDate((int) $year, $monthNumber, (int) $day)->startOfDay(),
            ]);
        }

        foreach (app(MitigationMockService::class)->getAllMitigations() as $index => $item) {
            $body = [];
            foreach (['sebelum' => 'Sebelum Bencana', 'saat' => 'Saat Bencana', 'setelah' => 'Setelah Bencana'] as $phase => $label) {
                $body[] = $label;
                foreach ($item['phases'][$phase] ?? [] as $step) $body[] = $step['title'] . ': ' . $step['description'];
            }
            $entry = ContentItem::firstOrCreate(['slug' => $item['slug']], [
                'type' => 'mitigation',
                'title' => $item['title'],
                'category' => $item['badgeText'],
                'summary' => $item['summary'],
                'body' => implode("\n\n", $body),
                'image_url' => null,
                'payload' => $item,
                'status' => 'published',
                'published_at' => now()->setDate(2025, 5, 28)->startOfDay()->subDays($index),
            ]);
            if ($entry->body === $item['fullTitle'] && $entry->payload) $entry->update(['body' => implode("\n\n", $body)]);
        }
    }
}
