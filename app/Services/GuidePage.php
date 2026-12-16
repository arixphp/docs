<?php

declare(strict_types=1);

namespace App\Services;

use Arix\Exceptions\CoreRuntimeException;
use Arix\Facades\Markdown;
use Arix\HttpFoundation\Request;

class GuidePage
{
    public function prepare(Request $request): array
    {
        $path = $request->getPathInfo();
        $pages = Guide::pages();
        $page = $pages[$path] ?? $pages['/guide/'];
        $groups = [];
        $previous = null;
        $next = null;
        $found = false;
        $language = $request->getLocale() === 'es' ? 'es' : 'en';

        $documentEntry = Markdown::collection('guide')->locale($language)->fallback('en')->find($page[2]);

        if ($documentEntry === null) {
            throw new CoreRuntimeException('The configured guide page is missing.');
        }

        $document = $documentEntry->render();
        $contents = $document->headings(2);

        foreach ($pages as $url => $entry) {
            $groups[$entry[1]][$url] = $entry;

            if ($found && $next === null) {
                $next = ['url' => $url, 'title' => $entry[0], 'slug' => $entry[2]];
            }

            if ($url === $path) {
                $found = true;
            } elseif (! $found) {
                $previous = ['url' => $url, 'title' => $entry[0], 'slug' => $entry[2]];
            }
        }

        return [
            'page' => $page,
            'groups' => $groups,
            'currentPath' => $path,
            'contents' => $contents,
            'content' => $document->html,
            'contentLanguage' => $documentEntry->locale,
            'previous' => $previous,
            'next' => $next,
        ];
    }
}
