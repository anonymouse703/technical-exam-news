<?php

namespace App\Repositories\Contracts;

use App\Models\Article;

/**
 * @method Article|null find(mixed $id)
 * @method Article|null first()
 */
interface ArticleRepositoryInterface extends RepositoryInterface
{
	//define set of methods that ArticleRepositoryInterface Repository must implement
}
