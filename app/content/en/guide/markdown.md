# Markdown

Arix can read developer-owned Markdown documents from `app/content` and convert them to HTML. This directory is optional until your application reads a document.

## Reading Documents {#reading-documents}

Use `Markdown::html()` when you need an HTML string from a document. From a controller action, pass its path to the Markdown facade:

```php
use Arix\Facades\Markdown;
use Arix\Views\Contracts\View;

public function show(): View
{
    $html = Markdown::html('docs/intro.md');

    return view('document', ['content' => $html]);
}
```

The example reads `app/content/docs/intro.md`. Document paths are relative and case-sensitive, end in `.md`, and must not contain traversal.

For other uses, `Markdown::read('docs/intro.md')` returns the Markdown source, while `Markdown::parse($source)` converts a Markdown string to HTML. The facade uses the core `DocumentReader` to read documents.

Use `Markdown::render()` when you also need headings, for example to build a table of contents:

```php
use Arix\Facades\Markdown;
use Arix\Views\Contracts\View;

public function show(): View
{
    $document = Markdown::render('docs/intro.md');

    return view('document', [
        'content' => $document->html,
        'headings' => $document->headings,
    ]);
}
```

The result contains `html` and an ordered `headings` list. Each heading has `level`, `id`, and `title` properties. In `app/views/document.arix.php`, for example, display level-two headings as links to the rendered HTML:

```blade
<nav aria-label="On this page">
    @foreach ($headings as $heading)
        @if ($heading->level === 2)
            <a href="#{{ $heading->id }}">{{ $heading->title }}</a>
        @endif
    @endforeach
</nav>
<article>{!! $content !!}</article>
```

Unlike `html()`, `render()` adds the corresponding IDs to the HTML headings. The raw output above is appropriate only for trusted document content; heading IDs and titles use escaped template output.

To keep a link stable when a heading is renamed, declare its ID in the document:

```markdown
## Define a Route {#route}
```

Headings without an explicit ID receive a generated ID. Escape heading titles and IDs when displaying them in a template.

## Article Metadata {#article-metadata}

A document can start with YAML front matter. For example, save this as `app/content/blog/first-post.md`:

```markdown
---
title: A first article
excerpt: An introduction to the site.
publishedAt: 2026-11-04
---
# A first article

Welcome to the site.
```

`Markdown::render('blog/first-post.md')` returns the parsed mapping in `$document->frontmatter` and renders the body in `$document->html`. Validate the fields and their types in your application before using them. The blog on this site requires a title, excerpt and valid publication date.

The parser accepts a subset of YAML, including mappings, sequences, quoted and plain scalar values, and flow sequences. Unsupported or invalid YAML returns `null` for `frontmatter` and leaves the original source in the rendered document. A document without a front matter block also returns `null`; an empty valid block returns an empty array. Test the fields your application requires rather than assuming a document has valid metadata.

`html()` parses the entire source as Markdown and does not extract front matter. Use `render()` when you need metadata or heading IDs.

For a known relative path, `Markdown::document($path)` returns a document
entry, while `Markdown::metadata($path)` reads only the YAML header. The
metadata method returns `null` when the header is absent and `[]` when it is
empty. A delimited header with invalid YAML throws
`Arix\Markdown\InvalidFrontmatter`. An opening delimiter without a closing one
is treated as Markdown. `Markdown::exists($path)` returns `false` for a missing
file and raises an error for invalid or unreadable paths.
`DocumentNotFound` and `InvalidFrontmatter` extend
`Arix\Exceptions\CoreRuntimeException`.

## Content Safety {#safety}

The Markdown parser uses safe mode, but it is not a general-purpose HTML sanitizer. Treat documents as developer-owned content and map incoming route values to a fixed list of permitted documents rather than constructing paths from visitor input.

When rendering the converted HTML, use raw template output only for content whose source and handling you trust. Ordinary escaped template output displays HTML tags as text.

Markdown paths are case-sensitive and relative to the content root. The content root and its descendants cannot be symbolic links. For collection routes, pass the visitor-provided slug to `find()` and specify the collection in your PHP code.

## Query collections {#collections}

`Markdown::collection('blog')` scans direct children of `app/content/blog/`
on demand. Add `locale('en')` to read from `app/content/en/blog/`. The filename
without `.md` becomes the slug. Use lowercase names such as `first-post.md`.
Collection listings skip links, subdirectories, and filenames that do not
match the slug format.

```php
use Arix\Facades\Markdown;

$blog = Markdown::collection('blog')->locale('en');
$page = $blog->orderByDesc('publishedAt')->paginate(12);
$article = $blog->find('deploy-arix-hostinger-github');
$html = $article?->render()->html;
```

Use `where($key, $value)` to filter metadata by strict equality,
`whereContains($key, $value)` to match an item in a YAML list, or
`filter($callback)` for a rule such as excluding drafts and future publication
dates. Queries are immutable. Each chained call returns a new query. Filters
apply to `get()`, `first()`, `count()`, `paginate()`, and `find()`.

Use `orderBy()` or `orderByDesc()` to sort by a metadata key. Numbers sort
numerically and strings sort lexically. Missing or unsupported values sort
last in either direction, and slugs break ties.

Pagination starts at page 1. A page provides `items`, `total`, `page`,
`perPage`, `lastPage`, `hasPrevious()`, and `hasNext()`. A request past the
last page returns an empty item list. The controller validates page numbers
from the request and builds navigation links.

`find()` reads the matching file's header directly. The guide uses
`fallback('en')` when a translation is missing. A filter rejection, invalid
YAML, or a read error does not trigger fallback. Listings stay in the selected
locale.

A collection entry exposes `slug`, `path`, `locale`, and `frontmatter`.
Use `has($key)` or `get($key, $default)` to access metadata. Call `render()`
when you need the HTML, and use `$entry->render()->headings(2)` for a table of
contents with level-two headings.
