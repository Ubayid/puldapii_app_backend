<?php

namespace App\Console\Commands;

use App\Models\BookCategory;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SyncBookCategoriesFromWp extends Command
{
    protected $signature = 'book-categories:sync-wp';

    protected $description = 'Sync book categories from WordPress';

    public function handle(): int
    {
        $baseUrl = 'https://portal.puldapii.or.id/wp-json/wp/v2/categories';

        $page = 1;
        $totalSynced = 0;

        do {
            $response = Http::get($baseUrl, [
                'per_page' => 100,
                'page' => $page,
            ]);

            if ($response->failed()) {
                $this->error('Gagal mengambil kategori buku dari WordPress.');
                $this->error($response->body());

                return self::FAILURE;
            }

            $categories = $response->json();

            foreach ($categories as $category) {
                $name = html_entity_decode($category['name']);

                BookCategory::updateOrCreate(
                    [
                        'wordpress_category_id' => $category['id'],
                    ],
                    [
                        'name' => $name,
                        'slug' => $category['slug'] ?? Str::slug($name),
                        'status' => 'published',
                    ]
                );

                $totalSynced++;
            }

            $page++;
        } while (count($categories) === 100);

        $this->info("Berhasil sync {$totalSynced} kategori buku dari WordPress.");

        return self::SUCCESS;
    }
}