@php
    $locale = app()->getLocale();
    $seoBase = rtrim(config('seo.base_url'), '/');
    $canonicalUrl = $seoBase . (request()->path() === '/' ? '/' : '/' . request()->path());
    $currentPage = (int) request()->query('page', 1);
    if ($currentPage > 1) {
        $canonicalUrl .= '?page=' . $currentPage;
    }
    $trafficServices = config('site.traffic_services');
    $practiceAreas = config('site.practice_areas');
    $phones = config('site.phones');
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!--    SEO-->
    @section('seo')
        <meta name="robots" content="noindex, nofollow">
        <title>Advokat u Beogradu | Gotovac i Saradnici</title>
        <meta property="og:title" content="Advokat u Beogradu | Gotovac i Saradnici"/>
        <meta name="twitter:title" content="Advokat u Beogradu | Gotovac i Saradnici">
    @show
    <link rel="canonical" href="@yield('canonical', $canonicalUrl)">
    <meta property="og:url" content="@yield('canonical', $canonicalUrl)">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="Advokatska kancelarija Gotovac & Saradnici">
    <meta property="og:locale" content="{{ $locale === 'en' ? 'en_US' : 'sr_RS' }}">
    <meta property="og:image" content="@yield('og_image', $seoBase . '/img/social-media-image.jpg')">
    @unless(View::hasSection('og_image'))
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
    @endunless
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="@yield('og_image', $seoBase . '/img/social-media-image.jpg')">
    <meta name="author" content="Advokatska kancelarija Gotovac & Saradnici">
    <meta name="theme-color" content="#0e2442">
    <meta name="format-detection" content="telephone=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset('img/logo/favicon.png') }}" rel="icon" type="image/png">
    <link href="{{ asset('img/logo/logo-beli.png') }}" rel="apple-touch-icon">

    @stack('preload')

    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
                new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
            j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
            'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-WP5XTDPH');</script>
    <!-- End Google Tag Manager -->

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Lora:ital,wght@0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">

    <!-- Icon fonts (non-blocking) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css">
    </noscript>

    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    @stack('styles')
    <link href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}" rel="stylesheet">

    @stack('schema')
</head>

<body class="@yield('body_class')">
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WP5XTDPH"
                  height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<a class="skip-link" href="#main">{{ __('index.preskoci na sadrzaj') }}</a>

<!-- Loader used only for asynchronous actions (window.loader) -->
<div id="spinner" class="site-loader" aria-hidden="true">
    <img src="{{ asset('img/load-icon.png') }}" alt="" width="75" height="75">
</div>

@guest
    <div class="topbar d-none d-lg-block">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="topbar-group">
                <span><i class="fa fa-map-marker-alt" aria-hidden="true"></i> Španskih boraca 24v, Beograd</span>
                <span><i class="bi bi-clock" aria-hidden="true"></i> {{ __('index.radno vreme kratko') }}</span>
            </div>
            <div class="topbar-group">
                <a href="tel:{{ $phones['mobile']['href'] }}"><i class="fa fa-mobile-alt" aria-hidden="true"></i> {{ $phones['mobile']['label'] }}</a>
                <a href="tel:{{ $phones['landline']['href'] }}"><i class="fa fa-phone-alt" aria-hidden="true"></i> {{ $phones['landline']['label'] }}</a>
                <a href="mailto:advgotovac@gmail.com"><i class="bi bi-envelope" aria-hidden="true"></i> advgotovac@gmail.com</a>
            </div>
        </div>
    </div>
@endguest

<header class="site-header" id="siteHeader">

    <nav class="site-nav" aria-label="{{ __('index.glavni meni') }}">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="/" class="brand" title="{{ __('index.pocetna') }}">
                <img src="{{ asset('img/logo/logo-beli.png') }}" alt="Gotovac & Saradnici logo" width="80" height="77">
                <span class="brand-text">
                    <span class="brand-name">Gotovac <span class="amp">&amp;</span> Saradnici</span>
                    <span class="brand-sub">{{ __('index.advokatska kancelarija od') }}</span>
                </span>
            </a>

            @guest
                <ul class="nav-desktop d-none d-xl-flex">
                    <li class="dropdown">
                        <a href="/#about" class="nav-desktop-link dropdown-toggle" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false" role="button">{{ __('index.O nama') }}</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/#about">{{ __('index.o kancelariji') }}</a></li>
                            <li><a class="dropdown-item" href="/#team">{{ __('index.tim') }}</a></li>
                            <li><a class="dropdown-item" href="/#review">{{ __('index.Recenzije') }}</a></li>
                            <li><a class="dropdown-item" href="/#question">{{ __('index.najcesca pitanja') }}</a></li>
                            <li><a class="dropdown-item" href="/galerija">{{ __('index.galerija') }}</a></li>
                        </ul>
                    </li>
                    <li class="dropdown mega">
                        <a href="/#services" class="nav-desktop-link dropdown-toggle" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false" role="button">{{ __('index.usluge') }}</a>
                        <div class="dropdown-menu mega-menu">
                            <div class="mega-col mega-col-wide">
                                <p class="mega-title">{{ __('index.advokat za saobracaj') }}</p>
                                <ul class="mega-list mega-list-2">
                                    @foreach($trafficServices as $item)
                                        <li><a class="dropdown-item" href="{{ $item['url'] }}">{{ __($item['label']) }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mega-col">
                                <p class="mega-title">{{ __('index.ostale oblasti') }}</p>
                                <ul class="mega-list">
                                    @foreach($practiceAreas as $item)
                                        <li><a class="dropdown-item" href="{{ $item['url'] }}">{{ __($item['label']) }}</a></li>
                                    @endforeach
                                </ul>
                                <a href="/advokatska-tarifa" class="mega-cta">{{ __('index.tarifa') }} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                            </div>
                        </div>
                    </li>
                    <li><a href="/advokatska-tarifa" class="nav-desktop-link">{{ __('index.tarifa kratko') }}</a></li>
                    <li><a href="/blog" class="nav-desktop-link">{{ __('index.blog') }}</a></li>
                    <li><a href="/kontakt" class="nav-desktop-link">{{ __('index.kontakt') }}</a></li>
                </ul>
            @else
                <ul class="nav-desktop d-none d-xl-flex">
                    <li><a href="/home" class="nav-desktop-link">Zakazane konsultacije</a></li>
                    <li><a href="/admin/blog-kategorije" class="nav-desktop-link">Blog kategorije</a></li>
                    <li><a href="/admin/blog/kreiraj-objavu" class="nav-desktop-link">Blog kreiranje</a></li>
                    <li><a href="/admin/blog/sve-objave" class="nav-desktop-link">Blog objave</a></li>
                    <li><a href="{{ route('logout') }}" class="nav-desktop-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Odjavi se</a></li>
                </ul>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            @endguest

            <div class="nav-actions">
                @guest
                    <div class="lang-switch d-none d-xl-flex" aria-label="{{ __('index.jezik') }}">
                        <a href="/promeni-jezik/sr" rel="nofollow" lang="sr" class="{{ $locale === 'sr' ? 'is-active' : '' }}" @if($locale === 'sr') aria-current="true" @endif>SR</a>
                        <a href="/promeni-jezik/en" rel="nofollow" lang="en" class="{{ $locale === 'en' ? 'is-active' : '' }}" @if($locale === 'en') aria-current="true" @endif>EN</a>
                    </div>
                    <a href="/online-konsultacije" class="btn btn-brass d-none d-md-inline-flex">{{ __('index.konsultacije') }}</a>
                    <a href="tel:{{ $phones['mobile']['href'] }}" class="nav-icon-btn d-xl-none" aria-label="{{ __('index.pozovite') }} {{ $phones['mobile']['label'] }}">
                        <i class="fa fa-phone-alt" aria-hidden="true"></i>
                    </a>
                @endguest
                <button class="nav-icon-btn nav-toggler d-xl-none" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="{{ __('index.meni') }}">
                    <span class="burger" aria-hidden="true"><span></span><span></span><span></span></span>
                </button>
            </div>
        </div>
    </nav>
</header>

<!-- Mobile navigation -->
<div class="offcanvas offcanvas-end mobile-menu" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
    <div class="offcanvas-header">
        <p class="offcanvas-title" id="offcanvasNavbarLabel">Gotovac <span class="amp">&amp;</span> Saradnici</p>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="{{ __('index.zatvori') }}"></button>
    </div>
    <div class="offcanvas-body">
        @guest
            <nav aria-label="{{ __('index.glavni meni') }}">
                <ul class="mobile-nav">
                    <li><a href="/">{{ __('index.pocetna') }}</a></li>
                    <li><a href="/#about">{{ __('index.O nama') }}</a></li>
                    <li>
                        <button class="mobile-nav-toggle collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#mobileServices" aria-expanded="false" aria-controls="mobileServices">
                            {{ __('index.usluge') }} <i class="bi bi-chevron-down" aria-hidden="true"></i>
                        </button>
                        <div class="collapse" id="mobileServices">
                            <p class="mobile-nav-group">{{ __('index.advokat za saobracaj') }}</p>
                            <ul class="mobile-subnav">
                                @foreach($trafficServices as $item)
                                    <li><a href="{{ $item['url'] }}">{{ __($item['label']) }}</a></li>
                                @endforeach
                            </ul>
                            <p class="mobile-nav-group">{{ __('index.ostale oblasti') }}</p>
                            <ul class="mobile-subnav">
                                @foreach($practiceAreas as $item)
                                    <li><a href="{{ $item['url'] }}">{{ __($item['label']) }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </li>
                    <li><a href="/advokatska-tarifa">{{ __('index.tarifa') }}</a></li>
                    <li><a href="/online-konsultacije">{{ __('index.konsultacije') }}</a></li>
                    <li><a href="/#team">{{ __('index.tim') }}</a></li>
                    <li><a href="/#question">{{ __('index.najcesca pitanja') }}</a></li>
                    <li><a href="/galerija">{{ __('index.galerija') }}</a></li>
                    <li><a href="/blog">{{ __('index.blog') }}</a></li>
                    <li><a href="/kontakt">{{ __('index.kontakt') }}</a></li>
                </ul>
            </nav>
            <div class="mobile-menu-footer">
                <div class="lang-switch" aria-label="{{ __('index.jezik') }}">
                    <a href="/promeni-jezik/sr" rel="nofollow" lang="sr" class="{{ $locale === 'sr' ? 'is-active' : '' }}" @if($locale === 'sr') aria-current="true" @endif>SR</a>
                    <a href="/promeni-jezik/en" rel="nofollow" lang="en" class="{{ $locale === 'en' ? 'is-active' : '' }}" @if($locale === 'en') aria-current="true" @endif>EN</a>
                </div>
                <a href="tel:{{ $phones['mobile']['href'] }}" class="btn btn-brass w-100 mt-3"><i class="fa fa-phone-alt me-2" aria-hidden="true"></i>{{ $phones['mobile']['label'] }}</a>
                <p class="mobile-menu-meta"><i class="bi bi-clock me-2" aria-hidden="true"></i>{{ __('index.radno vreme kratko') }}</p>
            </div>
        @else
            <ul class="mobile-nav">
                <li><a href="/home">Zakazane konsultacije</a></li>
                <li><a href="/admin/blog-kategorije">Blog kategorije</a></li>
                <li><a href="/admin/blog/kreiraj-objavu">Blog kreiranje</a></li>
                <li><a href="/admin/blog/sve-objave">Blog objave</a></li>
                <li><a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Odjavi se</a></li>
            </ul>
        @endguest
    </div>
</div>

<main id="main">
    @yield('content')
</main>

<footer class="site-footer">
    @guest
        <div class="footer-cta">
            <div class="container">
                <div class="footer-cta-inner">
                    <div>
                        <p class="eyebrow eyebrow-light">{{ __('index.pravna pomoc') }}</p>
                        <p class="footer-cta-title">{{ __('index.footer cta naslov') }}</p>
                    </div>
                    <div class="footer-cta-actions">
                        <a href="tel:{{ $phones['mobile']['href'] }}" class="btn btn-brass"><i class="fa fa-phone-alt me-2" aria-hidden="true"></i>{{ $phones['mobile']['label'] }}</a>
                        <a href="/kontakt" class="btn btn-outline-parchment">{{ __('index.Kontaktirajte nas') }}</a>
                    </div>
                </div>
            </div>
        </div>
    @endguest

    <div class="footer-main">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <a href="/" class="footer-brand" title="{{ __('index.pocetna') }}">
                        <img src="{{ asset('img/logo/logo-beli.png') }}" alt="Gotovac & Saradnici logo" width="64" height="62" loading="lazy" decoding="async">
                        <span>Gotovac <span class="amp">&amp;</span> Saradnici</span>
                    </a>
                    <p class="footer-about">{{ __('index.footer opis') }}</p>
                    <p class="footer-maxim">„Audiatur et altera pars“</p>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <p class="footer-heading">{{ __('index.republika srbija') }}</p>
                    <ul class="footer-contact">
                        <li><i class="bi bi-geo-alt" aria-hidden="true"></i><span>Španskih boraca 24v, Beograd</span></li>
                        <li><i class="fa fa-mobile-alt" aria-hidden="true"></i><a href="tel:{{ $phones['mobile']['href'] }}">{{ $phones['mobile']['label'] }}</a></li>
                        <li><i class="bi bi-telephone" aria-hidden="true"></i><a href="tel:{{ $phones['landline']['href'] }}">{{ $phones['landline']['label'] }}</a></li>
                        <li><i class="bi bi-envelope" aria-hidden="true"></i><a href="mailto:advgotovac@gmail.com">advgotovac@gmail.com</a></li>
                        <li><i class="bi bi-clock" aria-hidden="true"></i><span>{{ __('index.radno vreme kratko') }}</span></li>
                    </ul>
                    <p class="footer-heading mt-4">{{ __('index.republika srpska') }}</p>
                    <ul class="footer-contact">
                        <li><i class="bi bi-geo-alt" aria-hidden="true"></i><span>Svetog Save 56, Zvornik</span></li>
                        <li><i class="fa fa-mobile-alt" aria-hidden="true"></i><a href="tel:+38765325077">+387 65 325 077</a></li>
                        <li><i class="bi bi-telephone" aria-hidden="true"></i><a href="tel:+38756210752">+387 56 210 752</a></li>
                        <li><i class="bi bi-envelope" aria-hidden="true"></i><a href="mailto:jovangotovac@gmail.com">jovangotovac@gmail.com</a></li>
                    </ul>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <p class="footer-heading">{{ __('index.usluge') }}</p>
                    <ul class="footer-links">
                        @foreach(array_slice($trafficServices, 0, 7) as $item)
                            <li><a href="{{ $item['url'] }}">{{ __($item['label']) }}</a></li>
                        @endforeach
                        <li><a href="/advokat-za-razvod-braka">{{ __('index.razvod braka') }}</a></li>
                        <li><a href="/advokatska-tarifa">{{ __('index.tarifa') }}</a></li>
                    </ul>
                </div>
                <div class="col-lg-2">
                    <p class="footer-heading">{{ __('index.korisni linkovi') }}</p>
                    <ul class="footer-links">
                        <li><a href="https://aks.org.rs/cir/" target="_blank" rel="noopener noreferrer nofollow">{{ __('index.advokatska komora') }}</a></li>
                        <li><a href="https://akbgd.org.rs/" target="_blank" rel="noopener noreferrer nofollow">{{ __('index.advokatska komora bg') }}</a></li>
                        <li><a href="https://www.apr.gov.rs/" target="_blank" rel="noopener noreferrer nofollow">{{ __('index.registri') }}</a></li>
                        <li><a href="https://www.prvi.os.sud.rs/" target="_blank" rel="noopener noreferrer nofollow">{{ __('index.sud') }}</a></li>
                        <li><a href="/blog">{{ __('index.blog') }}</a></li>
                        <li><a href="/galerija">{{ __('index.galerija') }}</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <p>&copy; {{ date('Y') }} Advokatska kancelarija Gotovac &amp; Saradnici. {{ __('index.sva prava') }}</p>
            <p>Designed &amp; developed by <a href="https://vugagency.com/" target="_blank" rel="noopener">VUG Digital Agency</a></p>
        </div>
    </div>
</footer>

<a href="#main" class="back-to-top" aria-label="{{ __('index.na vrh') }}"><i class="bi bi-arrow-up" aria-hidden="true"></i></a>

<script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
<script src="{{ asset('lib/owlcarousel/owl.carousel.min.js') }}" defer></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" defer></script>
@stack('scripts')
<script src="{{ asset('js/main.js') }}?v={{ filemtime(public_path('js/main.js')) }}" defer></script>
@vite('resources/js/app.js')

</body>

</html>
