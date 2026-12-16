<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\ArticleManager;
use Arix\Constants\HttpStatusCode;
use Arix\Http\HttpException;
use Arix\HttpFoundation\Request;
use Arix\Views\Contracts\View;

use function is_string;

class BlogController
{
    public function index(Request $request): View
    {
        $page = $request->query->all()['page'] ?? '1';

        if (! is_string($page) || filter_var($page, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
            throw new HttpException(HttpStatusCode::NOT_FOUND, trans('blog.article_not_found'));
        }

        $articles = new ArticleManager()->published($this->locale($request))->paginate(12, (int) $page);

        if ($articles->page > $articles->lastPage) {
            throw new HttpException(HttpStatusCode::NOT_FOUND, trans('blog.article_not_found'));
        }

        return view('blog.index', [
            'title' => trans('blog.title'),
            'description' => trans('blog.description'),
            'articles' => $articles,
        ]);
    }

    public function show(Request $request): View
    {
        $article = new ArticleManager()->published($this->locale($request))->find((string) $request->attributes->get('slug'));

        if ($article === null) {
            throw new HttpException(HttpStatusCode::NOT_FOUND, trans('blog.article_not_found'));
        }

        $document = $article->render();

        return view('blog.article', [
            'title' => $article->get('title'),
            'description' => $article->get('excerpt'),
            'publishedAt' => $article->get('publishedAt'),
            'content' => $document->html,
            'contentLanguage' => $article->locale,
            'contents' => $document->headings(2),
        ]);
    }

    private function locale(Request $request): string
    {
        return $request->getLocale() === 'es' ? 'es' : 'en';
    }
}
