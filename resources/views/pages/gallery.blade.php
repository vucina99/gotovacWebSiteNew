@extends("content")

@section("seo")

    <title>Galerija | Advokatska kancelarija Gotovac</title>
    <meta name="twitter:title" content="Galerija slika | Advokatska kancelarija Gotovac">
    <meta property="og:title" content="Galerija slika | Advokatska kancelarija Gotovac"/>
    <meta name="keywords" content="galerija slika advokatska kancelarija, slike advokat Beograd, Gotovac i saradnici, kancelarija Gotovac Beograd, advokat Beograd, advokatske usluge Beograd">
<meta property="og:description"
          content="Pogledajte galeriju advokatske kancelarije Gotovac i saradnici iz Beograda. Fotografije prostora, tima i atmosfere našeg pravnog tima"/>
    <meta name="twitter:description"
          content="Pogledajte galeriju advokatske kancelarije Gotovac i saradnici iz Beograda. Fotografije prostora, tima i atmosfere našeg pravnog tima">
    <meta name="description"
          content="Pogledajte galeriju advokatske kancelarije Gotovac i saradnici iz Beograda. Fotografije prostora, tima i atmosfere našeg pravnog tima">

    <meta name="robots" content="index, follow">

@endsection
@push('styles')
    <link href="{{ asset('lib/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    <script src="{{ asset('lib/glightbox/js/glightbox.min.js') }}" defer></script>
@endpush

@section("content")

    @include('partials.page-header', ['title' => __("index.galerija"), 'crumbs' => [[__("index.galerija"), '/galerija']]])

    <div class="container pb-5">
        <div class="text-center mx-auto mb-5" style="max-width: 680px;">
            <p class="eyebrow">{{ __("index.galerija") }}</p>
            <h2>{{ __("index.galerija podnaslov") }}</h2>
            <div class="ornament" aria-hidden="true"><span></span></div>
        </div>

        <div class="gallery-grid">
            @for ($i = 1; $i <= 24; $i++)
                @if (file_exists(public_path("img/opt/gallery/kancelarija_{$i}-thumb.webp")))
                    <div class="gallery-box">
                        <a href="{{ asset("img/opt/gallery/kancelarija_{$i}.webp") }}" class="glightbox" data-gallery="kancelarija"
                           aria-label="{{ __("index.galerija slika") }} {{ $i }}">
                            <img src="{{ asset("img/opt/gallery/kancelarija_{$i}-thumb.webp") }}" width="640" height="426"
                                 loading="{{ $i <= 3 ? 'eager' : 'lazy' }}" decoding="async"
                                 alt="{{ __("index.galerija alt") }} {{ $i }}">
                        </a>
                    </div>
                @endif
            @endfor
        </div>
    </div>

    @include("sections.insurances")

@endsection
