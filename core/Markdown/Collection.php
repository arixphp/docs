<?php

declare(strict_types=1);

namespace Arix\Markdown;

use Closure;
use InvalidArgumentException;

use function array_slice;
use function count;
use function in_array;
use function is_array;
use function is_float;
use function is_int;
use function is_string;

class Collection
{
    private string|null $language = null;

    private string|null $alternative = null;

    /** @var list<Closure(Document): bool> */
    private array $filters = [];

    /** @var list<array{string, int}> */
    private array $order = [];

    public function __construct(
        private readonly Markdown $markdown,
        private readonly DocumentReader $reader,
        private readonly string $name,
    ) {
        $this->validateSegment($name);
    }

    public function locale(string $locale): self
    {
        $this->validateSegment($locale);
        $query = clone $this;
        $query->language = $locale;

        return $query;
    }

    public function fallback(string $locale): self
    {
        $this->validateSegment($locale);
        $query = clone $this;
        $query->alternative = $locale;

        return $query;
    }

    public function where(string $key, mixed $value): self
    {
        return $this->filter(static fn (Document $document): bool => $document->has($key) && $document->get($key) === $value);
    }

    public function whereContains(string $key, mixed $value): self
    {
        return $this->filter(static function (Document $document) use ($key, $value): bool {
            $metadata = $document->get($key);

            return is_array($metadata) && array_is_list($metadata) && in_array($value, $metadata, true);
        });
    }

    /** @param Closure(Document): bool $callback */
    public function filter(Closure $callback): self
    {
        $query = clone $this;
        $query->filters[] = $callback;

        return $query;
    }

    public function orderBy(string $key): self
    {
        return $this->withOrder($key, 1);
    }

    public function orderByDesc(string $key): self
    {
        return $this->withOrder($key, -1);
    }

    /** @return list<Document> */
    public function get(): array
    {
        $documents = $this->matching();
        usort($documents, $this->compare(...));

        return $documents;
    }

    public function first(): Document|null
    {
        return $this->get()[0] ?? null;
    }

    public function count(): int
    {
        return count($this->matching());
    }

    public function paginate(int $perPage, int $page = 1): Page
    {
        if ($perPage < 1 || $page < 1) {
            throw new InvalidArgumentException('Page and page size must be positive.');
        }

        $documents = $this->get();
        $total = count($documents);
        $offset = $page - 1 > intdiv($total, $perPage) ? $total : ($page - 1) * $perPage;

        return new Page(array_slice($documents, $offset, $perPage), $total, $page, $perPage);
    }

    public function find(string $slug): Document|null
    {
        if (! preg_match('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', $slug)) {
            return null;
        }

        $document = $this->findIn($slug, $this->language);

        if ($document === null && $this->alternative !== null && $this->alternative !== $this->language) {
            $document = $this->findIn($slug, $this->alternative);
        }

        return $document !== null && $this->matches($document) ? $document : null;
    }

    private function findIn(string $slug, string|null $locale): Document|null
    {
        $directory = $this->directory($locale);

        try {
            return $this->markdown->document("{$directory}/{$slug}.md", $locale);
        } catch (DocumentNotFound) {

            return null;
        }
    }

    /** @return list<Document> */
    private function matching(): array
    {
        $directory = $this->directory($this->language);
        $documents = [];

        foreach ($this->reader->headers($directory) as $slug => $header) {
            $path = "{$directory}/{$slug}.md";
            $document = new Document((string) $slug, $path, $this->language, $this->markdown->parseMetadata($path, $header), $this->markdown);

            if ($this->matches($document)) {
                $documents[] = $document;
            }
        }

        return $documents;
    }

    private function matches(Document $document): bool
    {
        foreach ($this->filters as $filter) {
            if (! $filter($document)) {
                return false;
            }
        }

        return true;
    }

    private function withOrder(string $key, int $direction): self
    {
        $query = clone $this;
        $query->order[] = [$key, $direction];

        return $query;
    }

    private function compare(Document $left, Document $right): int
    {
        foreach ($this->order as [$key, $direction]) {
            $a = $left->get($key);
            $b = $right->get($key);
            $rank = $this->rank($a) <=> $this->rank($b);

            if ($rank !== 0) {
                return $rank;
            }

            $comparison = match ($this->rank($a)) {
                0 => $a <=> $b,
                1 => strcmp($a, $b),
                default => 0,
            };

            if ($comparison !== 0) {
                return $direction * $comparison;
            }
        }

        return strcmp($left->slug, $right->slug);
    }

    private function rank(mixed $value): int
    {
        return match (true) {
            is_int($value), is_float($value) => 0,
            is_string($value) => 1,
            default => 2,
        };
    }

    private function directory(string|null $locale): string
    {
        return $locale === null ? $this->name : "{$locale}/{$this->name}";
    }

    private function validateSegment(string $segment): void
    {
        if (! preg_match('/\A[A-Za-z0-9_-]+\z/', $segment)) {
            throw new InvalidArgumentException('Invalid Markdown collection or locale.');
        }
    }
}
