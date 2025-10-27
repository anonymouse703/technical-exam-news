<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Article;

class NewsArticle extends Page
{
    // Non-static property in Filament V4
    protected string $view = 'filament.pages.news-article';

    // Route as query (no placeholder)
    protected static ?string $route = '/news-article';

    public ?Article $article = null;

    public function mount(): void
    {
        $articleId = request()->query('article');

        if ($articleId) {
            $this->article = Article::with(['source', 'category'])->find($articleId);
        }
    }
}
