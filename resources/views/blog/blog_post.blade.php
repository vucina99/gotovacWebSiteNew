@extends("content")

@php
    $seoBase = rtrim(config('seo.base_url'), '/');
    $article = json_decode(json_encode($post), true);
    $articleUrl = $seoBase . '/blog/objava/' . $post->slug_sr;
    $articleTitle = $post->meta_title ?: $article['title'];
@endphp

@section("seo")
    <title>{{ $articleTitle }} | Advokatska kancelarija Gotovac</title>
    <meta name="description" content="{{ $post->meta_description }}">
    <meta property="og:title" content="{{ $articleTitle }} | Advokatska kancelarija Gotovac"/>
    <meta property="og:description" content="{{ $post->meta_description }}"/>
    <meta name="twitter:title" content="{{ $articleTitle }} | Advokatska kancelarija Gotovac">
    <meta name="twitter:description" content="{{ $post->meta_description }}"/>
    @if($post->meta_keywords)
        <meta name="keywords" content="{{ $post->meta_keywords }}">
    @endif
    <meta property="article:published_time" content="{{ \Carbon\Carbon::parse($post->date)->toIso8601String() }}">
    <meta name="robots" content="index, follow, max-image-preview:large">
@endsection

@section('canonical', $articleUrl)
@section('og_type', 'article')
@section('og_image', $article['image']['path'] ?? ($seoBase . '/img/social-media-image.jpg'))

@push('schema')
    @php
        $articleSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $article['title'],
            'description' => $post->meta_description,
            'image' => $article['image']['path'] ?? null,
            'datePublished' => \Carbon\Carbon::parse($post->date)->toIso8601String(),
            'dateModified' => \Carbon\Carbon::parse($post->updated_at ?? $post->date)->toIso8601String(),
            'author' => ['@type' => 'Person', 'name' => 'Vladan Gotovac'],
            'publisher' => ['@type' => 'LegalService', 'name' => 'Advokatska kancelarija Gotovac & Saradnici', 'url' => $seoBase . '/'],
            'mainEntityOfPage' => $articleUrl,
            'inLanguage' => app()->getLocale(),
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($articleSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush

@section("content")

    @include('partials.page-header', ['title' => $article['title'], 'crumbs' => [[__("index.blog"), '/blog'], [$article['title'], '/blog/objava/' . $post->slug_sr]]])

    <div class="container pb-5">
        <div class="row g-5">
            <article class="col-lg-8">
                <div class="article-meta">
                    <span><i class="far fa-calendar-alt" aria-hidden="true"></i><time datetime="{{ \Carbon\Carbon::parse($post->date)->toDateString() }}">{{ $article['date'] }}</time></span>
                    <span><i class="far fa-user" aria-hidden="true"></i>Vladan Gotovac</span>
                    @if(!empty($article['category']))
                        <span><i class="bi bi-bookmark" aria-hidden="true"></i>{{ $article['category'] }}</span>
                    @endif
                </div>
                @if(!empty($article['image']['path']))
                    <figure class="article-cover">
                        <img src="{{ $article['image']['path'] }}" class="img-fluid" decoding="async"
                             alt="{{ $article['image']['alt'] ?: $article['title'] }}">
                    </figure>
                @endif
                <div class="article-body allTextBackground">
                    {!! $article['content'] !!}
                </div>
            </article>

            <blog-sidebar :translate="@js(__('index'))" locale="{{ app()->getLocale() }}"
                          :blog_categories="{{ json_encode($blogCategories) }}"></blog-sidebar>
        </div>
    </div>

    @include("sections.insurances")
@endsection
