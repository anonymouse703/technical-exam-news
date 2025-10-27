<?php

namespace App\Http\Controllers\Api\News;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\ArticleResource;
use App\Repositories\Contracts\ArticleRepositoryInterface;

class NewsController extends Controller
{
    public function __construct(
        protected ArticleRepositoryInterface $articleRepository,
    ) {}

    public function index(Request $request)
    {
        $articles = $this->articleRepository
            ->with(['category', 'source'])
            ->paginate(10);

         return $this->successWithResourceCollection(ArticleResource::class, $articles);;
    }
}
