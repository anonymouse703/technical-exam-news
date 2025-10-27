<?php

namespace App\Http\Resources\Api;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArticleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'author' => $this->author ?? null,
            'title' => $this->title ?? null,
            'description' => $this->description ?? null,
            'url' => $this->url ?? null,
            'url_to_image' => $this->url_to_image ?? null,
            'published_at' => $this->published_at ?? null,
            'content' => $this->content ?? null,

            // Relationships
            'category' => new CategoryResource($this->whenLoaded('category')),
            'source' =>  new SourceResource($this->whenLoaded('source')),
        ];
    }
}
