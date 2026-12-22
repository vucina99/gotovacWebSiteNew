{{-- Shared layout for practice-area landing pages (car_accident_pages/*). --}}
<div class="container pb-5 contact-container">
    <div class="row g-5">
        <article class="col-lg-8">
            <h2 class="section-title saobracajke">{{ $title }}</h2>
            <figure class="article-cover">
                <img src="{{ asset($image) }}" width="{{ $width }}" height="{{ $height }}" decoding="async"
                     alt="{{ $alt }}" class="img-fluid">
            </figure>
            <div class="article-body no-copy">
                {!! __($content) !!}
            </div>
            <p class="fst-italic text-primary mt-5"><i class="bi bi-info-circle me-1" aria-hidden="true"></i> {{ __('index.copy') }}</p>
        </article>

        <aside class="col-lg-4">
            <div class="sidebar-sticky">
                @include('car_accident_pages.navigation')

                <div class="sidebar-cta">
                    <p class="title">{{ __('index.sidebar cta naslov') }}</p>
                    <p>{{ __('index.sidebar cta tekst') }}</p>
                    <a href="tel:{{ config('site.phones.mobile.href') }}" class="btn btn-brass w-100 mb-2">
                        <i class="fa fa-phone-alt me-2" aria-hidden="true"></i>{{ config('site.phones.mobile.label') }}
                    </a>
                    <a href="/kontakt" class="btn btn-outline-parchment w-100">{{ __('index.Kontaktirajte nas') }}</a>
                </div>
            </div>
        </aside>
    </div>
</div>

@include('sections.insurances')
