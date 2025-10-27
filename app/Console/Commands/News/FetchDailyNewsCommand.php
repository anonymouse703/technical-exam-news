<?php

namespace App\Console\Commands\News;

use Illuminate\Console\Command;
use App\Models\Article;
use App\Models\Category;
use App\Models\Source;
use App\Services\News\NewsApiService;
use Illuminate\Support\Facades\Log;

class FetchDailyNewsCommand extends Command
{
    protected $signature = 'news:fetch:today';
    protected $description = 'Fetch today\'s news and store categories, sources, and articles';

    public function handle()
    {
        $this->info(" Fetching today's news...");

        $from = now()->startOfMonth()->toAtomString();
        $to   = now()->endOfMonth()->toAtomString();

        try {
            $service = new NewsApiService('news', [
                'from' => $from,
                'to' => $to,
                'sortBy' => 'publishedAt',
                'pageSize' => 100, // max per request
            ]);

            if (!$service->send()) {
                $this->error(" Failed to fetch news from API.");
                return;
            }

            $data = $service->getParsedLastOutput(true);

            if (empty($data['articles'])) {
                $this->info(" No articles returned for today.");
                return;
            }

            $batch = [];

            foreach ($data['articles'] as $article) {
                // Handle source
                $sourceName = $article['source']['name'] ?? 'Unknown';
                $source = Source::firstOrCreate(['name' => $sourceName]);

                // Handle category (API does not provide it, default to null)
                $category = null;

                // Skip if article URL is missing or already exists
                if (empty($article['url']) || Article::where('url', $article['url'])->exists()) {
                    continue;
                }

                $batch[] = [
                    'source_id'    => $source->id,
                    'category_id'  => $category?->id,
                    'author'       => $article['author'] ?? null,
                    'title'        => $article['title'] ?? 'Untitled',
                    'description'  => $article['description'] ?? null,
                    'url'          => $article['url'],
                    'url_to_image' => $article['urlToImage'] ?? null,
                    'published_at' => isset($article['publishedAt'])
                        ? date('Y-m-d H:i:s', strtotime($article['publishedAt']))
                        : now(),
                    'content'      => $article['content'] ?? null,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ];
            }

            if (!empty($batch)) {
                Article::insert($batch);
                $this->info("Stored " . count($batch) . " new articles for today.");
            } else {
                $this->info("No new articles to store for today.");
            }

        } catch (\Exception $e) {
            Log::error("News fetch failed: " . $e->getMessage());
            $this->error("News fetch failed. See logs for details.");
        }

        $this->info("FetchDailyNewsCommand completed.");
    }
}
