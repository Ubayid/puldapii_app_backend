<?php

namespace App\Console\Commands;

use App\Models\PosterCategory;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SyncPosterCategoriesFromWp extends Command
{
     protected $signature = 'poster-categories:sync-wp';

    protected $description = 'Sync poster categories from WordPress';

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
                $this->error('Gagal mengambil kategori dari WordPress.');
                $this->error($response->body());

                return self::FAILURE;
            }

            $categories = $response->json();

            foreach ($categories as $category) {
                PosterCategory::updateOrCreate(
                    [
                        'wordpress_category_id' => $category['id'],
                    ],
                    [
                        'name' => html_entity_decode($category['name']),
                        'slug' => $category['slug'] ?? Str::slug($category['name']),
                        'status' => 'published',
                    ]
                );

                $totalSynced++;
            }

            $page++;
        } while (count($categories) === 100);

        $this->info("Berhasil sync {$totalSynced} kategori dari WordPress.");

        return self::SUCCESS;
    }
}
