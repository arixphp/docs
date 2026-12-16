@extends('layouts.main')

@section('content')
<div class="blog-index">
    <header class="blog-intro">
        <h1>{{ trans('blog.title') }}</h1>
        <p>{{ trans('blog.intro') }}</p>
    </header>
    <section class="blog-list" aria-label="{{ trans('blog.title') }}">
        @foreach ($articles->items as $article)
        <article class="blog-entry">
            <div class="blog-entry-category"><time datetime="{{ $article->get('publishedAt') }}">{{ $article->get('publishedAt') }}</time></div>
            <div>
                <h2><a href="{{ url('/blog/' . $article->slug) }}">{{ $article->get('title') }}</a></h2>
                <p>{{ $article->get('excerpt') }}</p>
                <a class="blog-read" href="{{ url('/blog/' . $article->slug) }}">{{ trans('blog.read') }} @include('components.icons.arrow-right')</a>
            </div>
        </article>
        @endforeach
    </section>
    @if ($articles->lastPage > 1)
    <nav aria-label="{{ trans('guide.pages') }}">
        @if ($articles->hasPrevious())
            <a href="{{ url('/blog') }}?page={{ $articles->page - 1 }}">{{ trans('guide.previous') }}</a>
        @endif
        @if ($articles->hasNext())
            <a href="{{ url('/blog') }}?page={{ $articles->page + 1 }}">{{ trans('guide.next') }}</a>
        @endif
    </nav>
    @endif
</div>
@endsection
