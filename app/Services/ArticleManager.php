<?php

declare(strict_types=1);

namespace App\Services;

use Arix\Facades\Markdown;
use Arix\Markdown\Collection;
use Arix\Markdown\Document;

use function is_string;

class ArticleManager
{
    public function published(string $locale, string|null $today = null): Collection
    {
        $today ??= gmdate('Y-m-d');

        return Markdown::collection('blog')
            ->locale($locale)
            ->filter(static function (Document $article) use ($today): bool {
                $title = $article->get('title');
                $excerpt = $article->get('excerpt');
                $date = $article->get('publishedAt');

                return is_string($title) && trim($title) !== ''
                    && is_string($excerpt) && trim($excerpt) !== ''
                    && is_string($date)
                    && preg_match('/\A(\d{4})-(\d{2})-(\d{2})\z/', $date, $parts) === 1
                    && checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])
                    && $date <= $today
                    && $article->get('draft', false) === false;
            })
            ->orderByDesc('publishedAt');
    }
}
