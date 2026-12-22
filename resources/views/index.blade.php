@extends("content")

@section("seo")
    <title>Advokat Beograd | Advokatska kancelarija Gotovac & Saradnici</title>
    <meta name="description"
          content="Advokatska kancelarija Gotovac & Saradnici iz Beograda, od 1996. godine. Naknada štete iz saobraćajnih nezgoda, povrede na radu, privredno, krivično i porodično pravo.">
    <meta property="og:title" content="Advokat Beograd | Advokatska kancelarija Gotovac & Saradnici"/>
    <meta property="og:description"
          content="Advokatska kancelarija Gotovac & Saradnici iz Beograda, od 1996. godine. Naknada štete iz saobraćajnih nezgoda, povrede na radu, privredno, krivično i porodično pravo."/>
    <meta name="twitter:title" content="Advokat Beograd | Advokatska kancelarija Gotovac & Saradnici">
    <meta name="twitter:description"
          content="Advokatska kancelarija Gotovac & Saradnici iz Beograda, od 1996. godine. Naknada štete iz saobraćajnih nezgoda, povrede na radu, privredno, krivično i porodično pravo.">
    <meta name="robots" content="index, follow, max-image-preview:large">
@endsection

@push('preload')
    <link rel="preload" as="image" href="{{ asset('img/opt/hero-1536.webp') }}"
          imagesrcset="{{ asset('img/opt/hero-640.webp') }} 640w, {{ asset('img/opt/hero-960.webp') }} 960w, {{ asset('img/opt/hero-1536.webp') }} 1536w"
          imagesizes="100vw" fetchpriority="high">
@endpush

@push('schema')
    @include('partials.schema-organization', ['withWebsite' => true])
@endpush

@php
    $locale = app()->getLocale();
    $fmt = fn ($n) => $locale === 'en' ? number_format($n, 0, '.', ',') : number_format($n, 0, ',', '.');
    // Google search with the reviews panel of the Belgrade office open (#lrd = its place ID, the same place as the map on the contact page)
    $googleReviewsUrl = 'https://www.google.com/search?q=LAW+OFFICE+Advokatska+kancelarija+Gotovac+Beograd#lrd=0x475a656f9b3fbb9d:0x6f323017b4f9faca,1,,,';
    $phones = config('site.phones');
@endphp

@section("content")

    <!-- Hero -->
    <section class="hero" id="home">
        <div class="hero-media">
            <img src="{{ asset('img/opt/hero-1536.webp') }}"
                 srcset="{{ asset('img/opt/hero-640.webp') }} 640w, {{ asset('img/opt/hero-960.webp') }} 960w, {{ asset('img/opt/hero-1536.webp') }} 1536w"
                 sizes="100vw" width="1536" height="821" fetchpriority="high" decoding="async"
                 alt="{{ __('index.hero alt') }}">
        </div>
        <div class="container">
            <div class="hero-card">
                <div class="hero-seal" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3v17M8 20.5h8M4.5 7.5h15M12 3.5l-1 1.5h2z"/>
                        <path d="M6.5 7.5 4 13.2a2.6 2.6 0 0 0 5 0L6.5 7.5zM17.5 7.5 15 13.2a2.6 2.6 0 0 0 5 0l-2.5-5.7z"/>
                    </svg>
                </div>
                <p class="eyebrow">{{ __('index.hero eyebrow') }}</p>
                <h1>{!! str_replace('&amp;', '<span class="amp">&amp;</span>', e(__('index.Advokatska kancelarija Gotovac & Saradnici'))) !!}</h1>
                <p class="hero-lead">{{ __('index.hero lead') }}</p>
                <div class="hero-actions">
                    <a href="/kontakt" class="btn btn-primary">{{ __('index.Kontaktirajte nas') }}</a>
                    <a href="#services" class="btn btn-outline-navy">{{ __('index.Naše usluge') }}</a>
                </div>
                <a href="{{ $googleReviewsUrl }}" target="_blank" rel="noopener" class="hero-rating">
                    <span class="stars" aria-hidden="true">★★★★★</span>
                    <span><strong>{{ $locale === 'en' ? '4.9' : '4,9' }}</strong> · 129 Google {{ __('index.recenzija') }}</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Facts -->
    <div class="facts-wrap">
        <div class="container">
            <div class="facts-grid">
                <div class="fact-card is-navy">
                    <span class="fact-icon" aria-hidden="true"><i class="fa fa-users"></i></span>
                    <span class="fact-number" data-count="19886">{{ $fmt(19886) }}</span>
                    <span class="fact-label">{{ __('index.Zadovoljni klijenti') }}</span>
                </div>
                <div class="fact-card">
                    <span class="fact-icon" aria-hidden="true"><i class="fa fa-check"></i></span>
                    <span class="fact-number" data-count="21661">{{ $fmt(21661) }}</span>
                    <span class="fact-label">{{ __('index.Završenih predmeta') }}</span>
                </div>
                <div class="fact-card is-navy">
                    <span class="fact-icon" aria-hidden="true"><i class="fa fa-award"></i></span>
                    <span class="fact-number" data-count="31">31</span>
                    <span class="fact-label">{{ __('index.Godina postojanja') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- About -->
    <section class="section" id="about">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-7 order-2 order-lg-1 wow">
                    <p class="eyebrow">{{ __('index.O nama') }}</p>
                    <h2 class="mb-4">{{ __('index.Punih 30 godina') }}</h2>
                    <div class="about-text">{!! __('index.tekst o nama') !!}</div>
                    <ul class="check-list">
                        <li>{{ __('index.Online konsultacije') }}</li>
                        <li>{{ __('index.Međunarodno zastupanje') }}</li>
                        <li>{{ __('index.24/7 podrška') }}</li>
                        <li>{{ __('index.Pravno savetovanje') }}</li>
                    </ul>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="/kontakt" class="btn btn-primary">{{ __('index.Kontaktirajte nas') }}</a>
                        <a href="/online-konsultacije" class="btn btn-outline-navy">{{ __('index.konsultacije') }}</a>
                    </div>
                </div>
                <div class="col-lg-5 order-1 order-lg-2 wow">
                    <figure class="about-figure">
                        <img src="{{ asset('img/opt/about-800.webp') }}" width="800" height="533" loading="lazy" decoding="async"
                             alt="{{ __('index.about alt') }}">
                        <figcaption><strong>1996</strong><span>{{ __('index.godina osnivanja') }}</span></figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </section>

    <!-- Tariff seal -->
    <section class="seal-band" aria-labelledby="tariffBandTitle">
        <div class="container">
            <div class="seal-ticket wow">
                <a href="/advokatska-tarifa" class="seal-medal" aria-label="{{ __('index.tarifa') }}">
                    <svg class="seal-ring" viewBox="0 0 200 200" aria-hidden="true" focusable="false">
                        <circle cx="100" cy="100" r="96" fill="none" stroke="currentColor" stroke-width="1" opacity=".55"/>
                        <circle cx="100" cy="100" r="89" fill="none" stroke="currentColor" stroke-width="5" stroke-dasharray="1 5.2" opacity=".7"/>
                        <circle cx="100" cy="100" r="82" fill="none" stroke="currentColor" stroke-width=".8" opacity=".45"/>
                    </svg>
                    <img src="{{ asset($locale === 'sr' ? 'img/cenovnik-rs.png' : 'img/cenovnik-en.png') }}" width="170" height="170"
                         loading="lazy" decoding="async" alt="">
                </a>
                <div class="seal-copy">
                    <h2 id="tariffBandTitle">{{ __('index.tarifa') }}</h2>
                    <p>{{ __('index.tarifa podnaslov') }}</p>
                </div>
                <div class="seal-action">
                    <a href="/advokatska-tarifa" class="btn btn-brass">{{ __('index.pogledaj tarifu') }} <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section class="section" id="services">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 680px;">
                <p class="eyebrow">{{ __('index.usluge') }}</p>
                <h2>{{ __('index.usluge podnaslov') }}</h2>
                <div class="ornament" aria-hidden="true"><span></span></div>
            </div>

            <div class="row g-4">
                <div class="col-lg-8 wow">
                    <div class="service-feature">
                        <span class="service-numeral">I</span>
                        <h3>{{ __('index.advokat za saobracaj') }}</h3>
                        <p class="service-intro">{{ __('index.saobracaj uvod') }}</p>
                        <ul class="service-links">
                            @foreach(config('site.traffic_services') as $item)
                                <li><a href="{{ $item['url'] }}">{{ __($item['label']) }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 wow">
                    <article class="service-card">
                        <span class="service-numeral">II</span>
                        <div class="service-card-head">
                            <span class="service-card-icon"><img src="{{ asset('img/advokatske-usluge/privredno.png') }}" width="30" height="30" loading="lazy" decoding="async" alt=""></span>
                            <h3>{{ __('index.privredno pravo') }}</h3>
                        </div>
                        {!! __('index.privredno usluge') !!}
                        <a href="/kontakt" class="card-link">{{ __('index.zakazite konsultaciju') }} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                    </article>
                </div>

                <div class="col-lg-3 col-md-6 wow">
                    <article class="service-card">
                        <span class="service-numeral">III</span>
                        <div class="service-card-head">
                            <span class="service-card-icon"><img src="{{ asset('img/advokatske-usluge/obligaciono.png') }}" width="30" height="30" loading="lazy" decoding="async" alt=""></span>
                            <h3>{{ __('index.obligaciono pravo') }}</h3>
                        </div>
                        {!! __('index.obligaciono usluge') !!}
                        <a href="/kontakt" class="card-link">{{ __('index.zakazite konsultaciju') }} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                    </article>
                </div>

                <div class="col-lg-3 col-md-6 wow">
                    <article class="service-card">
                        <span class="service-numeral">IV</span>
                        <div class="service-card-head">
                            <span class="service-card-icon"><img src="{{ asset('img/advokatske-usluge/krivicno.png') }}" width="30" height="30" loading="lazy" decoding="async" alt=""></span>
                            <h3>{{ __('index.krivicno pravo') }}</h3>
                        </div>
                        {!! __('index.krivicno usluge') !!}
                        <a href="/kontakt" class="card-link">{{ __('index.zakazite konsultaciju') }} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                    </article>
                </div>

                <div class="col-lg-3 col-md-6 wow">
                    <article class="service-card">
                        <span class="service-numeral">V</span>
                        <div class="service-card-head">
                            <span class="service-card-icon"><img src="{{ asset('img/advokatske-usluge/osiguranje.png') }}" width="30" height="30" loading="lazy" decoding="async" alt=""></span>
                            <h3>{{ __('index.osiguranje pravo') }}</h3>
                        </div>
                        {!! __('index.osiguranje usluge') !!}
                        <a href="/kontakt" class="card-link">{{ __('index.zakazite konsultaciju') }} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                    </article>
                </div>

                <div class="col-lg-3 col-md-6 wow">
                    <article class="service-card">
                        <span class="service-numeral">VI</span>
                        <div class="service-card-head">
                            <span class="service-card-icon"><img src="{{ asset('img/advokatske-usluge/porodica.png') }}" width="30" height="30" loading="lazy" decoding="async" alt=""></span>
                            <h3>{{ __('index.porodica') }}</h3>
                        </div>
                        {!! __('index.porodica usluge') !!}
                        <a href="/advokat-za-razvod-braka" class="card-link">{{ __('index.saznaj vise') }} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <!-- Latin maxims: a small gallery of legal history, one artwork per maxim -->
    @php
        $maxims = [
            ['Nemo iudex in causa sua', 'prvi slajd', 'justinian', 800, 1000],
            ['Res iudicata pro veritate habetur', 'drugi slajd', 'iustitia', 800, 1000],
            ['Lex specialis derogat legi generali', 'treci slajd', 'ruins', 640, 800],
            ['Nullum crimen, nulla poena sine lege', 'cetvrti slajd', 'hammurabi', 571, 714],
            ['Ignorantia iuris nocet', 'peti slajd', 'moses', 800, 1000],
            ['Audiatur et altera pars', 'sesti slajd', 'cicero', 480, 600],
        ];
        $numerals = ['I', 'II', 'III', 'IV', 'V', 'VI'];
    @endphp
    <section class="maxims" aria-label="{{ __('index.pravne maksime') }}" data-maxims>
        <div class="maxims-backdrop" aria-hidden="true">
            @foreach($maxims as $i => $m)
                <img src="{{ asset('img/opt/maxims/' . $m[2] . '-thumb.webp') }}" width="120" height="150" alt=""
                     loading="lazy" decoding="async" class="{{ $i === 0 ? 'is-active' : '' }}">
            @endforeach
        </div>
        <div class="container">
            <div class="maxims-grid">
                <div class="maxims-frame" aria-hidden="true">
                    <div class="maxims-arch">
                        @foreach($maxims as $i => $m)
                            {{-- only the first artwork loads with the page; the slider fetches the others one step ahead --}}
                            <img @if($i === 0) src="{{ asset('img/opt/maxims/' . $m[2] . '-800.webp') }}" loading="lazy"
                                 @else data-src="{{ asset('img/opt/maxims/' . $m[2] . '-800.webp') }}" @endif
                                 width="{{ $m[3] }}" height="{{ $m[4] }}" alt="" decoding="async"
                                 class="maxims-art {{ $i === 0 ? 'is-active' : '' }}">
                        @endforeach
                    </div>
                    <span class="maxims-keystone"></span>
                </div>

                <div class="maxims-copy">
                    <div class="maxims-stage" aria-live="off">
                        @foreach($maxims as $i => [$maxim, $source])
                            <figure class="maxim-slide {{ $i === 0 ? 'is-active' : '' }}" role="group"
                                    aria-label="{{ $i + 1 }} / {{ count($maxims) }}" @if($i !== 0) aria-hidden="true" @endif>
                                <span class="maxim-numeral" aria-hidden="true">{{ $numerals[$i] }}</span>
                                <blockquote lang="la">{{ $maxim }}</blockquote>
                                <figcaption>{{ __('index.' . $source) }}</figcaption>
                            </figure>
                        @endforeach
                    </div>

                    <div class="maxims-bar">
                        <div class="maxims-coins">
                            @foreach($maxims as $i => $m)
                                <button type="button" class="maxims-coin {{ $i === 0 ? 'is-active' : '' }}" data-go="{{ $i }}"
                                        aria-label="{{ $i + 1 }} / {{ count($maxims) }}" @if($i === 0) aria-current="true" @endif>
                                    <img src="{{ asset('img/opt/maxims/' . $m[2] . '-thumb.webp') }}" width="120" height="150" alt=""
                                         loading="lazy" decoding="async">
                                    <svg class="maxims-coin-ring" viewBox="0 0 48 48" aria-hidden="true" focusable="false">
                                        <circle cx="24" cy="24" r="22.5"/>
                                    </svg>
                                </button>
                            @endforeach
                        </div>
                        <div class="maxims-nav">
                            <button type="button" class="maxims-btn" data-dir="-1" aria-label="{{ __('index.prethodna') }}"><i class="bi bi-arrow-left" aria-hidden="true"></i></button>
                            <button type="button" class="maxims-btn maxims-toggle" aria-pressed="false" aria-label="{{ __('index.pauziraj') }}">
                                <i class="bi bi-pause-fill" aria-hidden="true"></i><i class="bi bi-play-fill" aria-hidden="true"></i>
                            </button>
                            <button type="button" class="maxims-btn" data-dir="1" aria-label="{{ __('index.sledeca') }}"><i class="bi bi-arrow-right" aria-hidden="true"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="section section-paper" id="question">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 680px;">
                <p class="eyebrow">{{ __('index.najcesca pitanja') }}</p>
                <h2>{{ __('index.najcesca pitanja podnaslov') }}</h2>
                <div class="ornament" aria-hidden="true"><span></span></div>
            </div>
            <div class="accordion faq-list" id="faqAccordion">
                @foreach([
                    ['prvo', 'prvo text'],
                    ['naplata stete', 'naplata stete text'],
                    ['naplata potrazivanja', 'naplata potrazivanja text'],
                    ['cime se bavi gotovac', 'cime se bavi gotovac text'],
                    ['proces', 'proces text'],
                    ['postupak', 'postupak text'],
                    ['neosigurano', 'neosigurano text'],
                    ['nepoznato', 'nepoznato text'],
                ] as $i => [$question, $answer])
                    <div class="accordion-item">
                        <h3 class="accordion-header m-0" id="faqHeading{{ $i }}">
                            <button class="accordion-button {{ $i === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faqCollapse{{ $i }}" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}"
                                    aria-controls="faqCollapse{{ $i }}">
                                {{ __('faq.' . $question) }}
                            </button>
                        </h3>
                        <div id="faqCollapse{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}"
                             aria-labelledby="faqHeading{{ $i }}" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">{!! __('faq.' . $answer) !!}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section class="section">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow">
                    <p class="eyebrow">{{ __('index.savetovanje') }}</p>
                    <h2 class="mb-4">{{ __('index.savetovanje podnaslov') }}</h2>
                    <p class="lead-text">{{ __('index.brzi text') }}</p>
                    <ul class="check-list">
                        <li>{{ __('index.odgovor') }}</li>
                        <li>{{ __('index.dostupnost') }}</li>
                    </ul>
                    <div>
                        <div class="contact-line">
                            <span class="contact-line-icon" aria-hidden="true"><i class="fa fa-mobile-alt"></i></span>
                            <div><small>{{ __('index.mobilni') }}</small><a href="tel:{{ $phones['mobile']['href'] }}">{{ $phones['mobile']['label'] }}</a></div>
                        </div>
                        <div class="contact-line">
                            <span class="contact-line-icon" aria-hidden="true"><i class="fa fa-phone-alt"></i></span>
                            <div><small>{{ __('index.telefon') }}</small><a href="tel:{{ $phones['landline']['href'] }}">{{ $phones['landline']['label'] }}</a></div>
                        </div>
                        <div class="contact-line">
                            <span class="contact-line-icon" aria-hidden="true"><i class="bi bi-geo-alt"></i></span>
                            <div><small>{{ __('index.lokacija kancelarije') }}</small><span class="value">Španskih boraca 24v, Beograd</span></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 wow" id="contact-form">
                    @include('partials.contact-form')
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="section section-paper" id="review">
        <div class="container">
            <div class="text-center mx-auto mb-4" style="max-width: 680px;">
                <p class="eyebrow">{{ __('index.Recenzije') }}</p>
                <h2>{{ __('index.iskustva klijenata') }}</h2>
                <div class="ornament" aria-hidden="true"><span></span></div>
            </div>
            <div class="text-center mb-3">
                <a href="{{ $googleReviewsUrl }}" target="_blank" rel="noopener" class="rating-badge">
                    <span class="stars" aria-hidden="true">★★★★★</span>
                    <span>{{ $locale === 'en' ? '4.9' : '4,9' }} · 129 Google {{ __('index.recenzija') }}</span>
                </a>
            </div>
            <div class="owl-carousel testimonial-carousel">
                @foreach([
                    ['Hank Voight', '03.05.2025', 'en', 'Best law office in Belgrade and wide. The only office i can rely on. Every case i have, they solve. I never doubt in them, i highly recommend them to all my friends and who ever ask i can safely send to them. Keep up like this!'],
                    ['Olivera Janković', '10.03.2025', 'sr', 'Svaka pohvala za Vladana korektniji posteniji i iskreniji advokat mislim da nema svaka preporuka i pohvala za njega radi najbolje sto moze i daje sve od sebe po pitanju svakog slucaja.'],
                    ['Ana Ilić', '15.11.2024', 'sr', 'Maksimalno profesionalni, posveceni klijentu i predmetu u potpunosti. Dostupni u svakom momentu za pojasnjenja. Jako ljubazni. Svaka preporuka za saradnju i pravnu pomoc.'],
                    ['Jovan Obradovic', '15.08.2017', 'sr', 'Najbolja kancelarija u gradu! Rešili su mi radni spor i naplatili štetu posle saobracajne nezgode. Momci su mladi, ažurni i jako profesionalni. Svaka preporuka za Vladana i Luku!'],
                ] as [$author, $date, $lang, $text])
                    <figure class="testimonial-item">
                        <blockquote class="testimonial-text" lang="{{ $lang }}">{{ $text }}</blockquote>
                        <figcaption class="testimonial-author">
                            <span class="testimonial-avatar" aria-hidden="true">{{ mb_substr($author, 0, 1) }}</span>
                            <span><strong>{{ $author }}</strong><small>Google · {{ $date }}</small></span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Team -->
    <section class="section team-section" id="team">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 680px;">
                <p class="eyebrow">{{ __('index.tim') }}</p>
                <h2>{{ __('index.tim podnaslov') }}</h2>
                <div class="ornament" aria-hidden="true"><span></span></div>
            </div>

            @php
                $teams = [
                    'srbija' => [
                        ['Vladan Gotovac', 'advokat', false],
                        ['Dragan Gotovac', 'advokat', false],
                        ['Marko Zekić', 'advokat', false],
                        ['Ivana Gotovac', 'diplomirani pravnik', false],
                        ['Ivana Kalauzov', 'advokat', false],
                        ['Milica Veličković', 'advokat', false],
                        ['Nikola Čvorović', 'advokat', false],
                        ['Maria Lola Veinović', 'pripravnik', true],
                        ['Anastasija Bogdanović', 'pripravnik', true],
                        ['Milica Filipović', 'pripravnik', true],
                        ['Kristina Miketić', 'pripravnik', true],
                        ['Maja Dizdar', 'pripravnik', true],
                        ['Ana Albijanić', 'office manager', true],
                    ],
                    'srpska' => [
                        ['Jovan Gotovac', 'advokat', false],
                        ['Srdjan Nedić', 'saradnik', false],
                        ['Tijana Ristić', 'saradnik', false],
                        ['Djordje Marković', 'pripravnik', true],
                    ],
                ];
            @endphp

            @foreach($teams as $country => $members)
                <div class="team-group wow">
                    <h3 class="team-country">
                        {{ __('index.' . $country) }}
                    </h3>
                    <div class="team-grid">
                        @foreach($members as [$name, $role, $navy])
                            <div class="nameplate {{ $navy ? 'is-navy' : '' }}">
                                <strong>{{ $name }}</strong>
                                <span>{{ __('index.' . $role) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Blog -->
    <section class="section section-paper">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 680px;">
                <p class="eyebrow">{{ __('index.blog') }}</p>
                <h2>{{ __('index.latest podnaslov') }}</h2>
                <div class="ornament" aria-hidden="true"><span></span></div>
            </div>
            <new-blog-list locale="{{ $locale }}" :translate="@js(__('index'))"
                           :blogs="{{ json_encode($blogs) }}"></new-blog-list>
            <div class="text-center mt-5">
                <a href="/blog" class="btn btn-brass">{{ __('index.sve objave') }} <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i></a>
            </div>
        </div>
    </section>

    @include("sections.insurances")

@endsection
