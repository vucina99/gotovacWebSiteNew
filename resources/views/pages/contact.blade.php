@extends("content")

@section("seo")

    <title>Kontakt | Advokatska kancelarija Gotovac</title>
    <meta name="twitter:title" content="Kontakt | Advokatska kancelarija Gotovac">
    <meta property="og:title" content="Kontakt | Advokatska kancelarija Gotovac"/>
    <meta name="keywords"
          content="kontakt advokat Beograd, advokatska kancelarija Gotovac i saradnici, kontakt informacije, pravna pomoć Beograd">


    <meta property="og:description"
          content="Kontaktirajte advokatsku kancelariju Gotovac i saradnici u Beogradu. Dostupni smo za pravne savete, konsultacije i zakazivanje sastanaka"/>
    <meta name="twitter:description"
          content="Kontaktirajte advokatsku kancelariju Gotovac i saradnici u Beogradu. Dostupni smo za pravne savete, konsultacije i zakazivanje sastanaka">
    <meta name="description"
          content="Kontaktirajte advokatsku kancelariju Gotovac i saradnici u Beogradu. Dostupni smo za pravne savete, konsultacije i zakazivanje sastanaka">

    <meta name="robots" content="index, follow">

@endsection

@push('schema')
    @include('partials.schema-organization')
@endpush

@section("content")

    @include('partials.page-header', ['title' => __("index.kontaktirajte nas"), 'crumbs' => [[__("index.kontakt"), '/kontakt']]])

    <div class="container pb-5">
        <div class="text-center mx-auto mb-5" style="max-width: 680px;">
            <p class="eyebrow">{{ __("index.kontakt") }}</p>
            <h2>{{ __("index.kontakt podnaslov") }}</h2>
            <div class="ornament" aria-hidden="true"><span></span></div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-lg-8">
                <div class="contact-card contact-card--main h-100">
                    <p class="contact-card-tag">{{ __("index.sediste kancelarije") }}</p>
                    <h3>{{ __("index.republika srbija") }} <span class="d-block mt-1">Beograd</span></h3>
                    <div class="contact-lines">
                        <div class="contact-line">
                            <span class="contact-line-icon" aria-hidden="true"><i class="bi bi-geo-alt"></i></span>
                            <div><small>{{ __("index.lokacija kancelarije") }}</small><span class="value">Španskih boraca 24v, Beograd</span></div>
                        </div>
                        <div class="contact-line">
                            <span class="contact-line-icon" aria-hidden="true"><i class="fa fa-mobile-alt"></i></span>
                            <div><small>{{ __("index.mobilni") }}</small><a href="tel:+38163417117">+381 63 417 117</a></div>
                        </div>
                        <div class="contact-line">
                            <span class="contact-line-icon" aria-hidden="true"><i class="bi bi-telephone"></i></span>
                            <div><small>{{ __("index.telefon") }}</small><a href="tel:+381116906807">+381 11 690 6807</a></div>
                        </div>
                        <div class="contact-line">
                            <span class="contact-line-icon" aria-hidden="true"><i class="bi bi-envelope"></i></span>
                            <div><small>{{ __("index.email adresa") }}</small><a href="mailto:advgotovac@gmail.com">advgotovac@gmail.com</a></div>
                        </div>
                        <div class="contact-line">
                            <span class="contact-line-icon" aria-hidden="true"><i class="bi bi-clock"></i></span>
                            <div><small>{{ __("index.radno vreme naslov") }}</small><span class="value">{{ __("index.radno vreme") }}</span></div>
                        </div>
                    </div>
                    <a href="tel:+38163417117" class="btn btn-brass mt-4"><i class="bi bi-telephone me-2" aria-hidden="true"></i>{{ __("index.pozovite") }} +381 63 417 117</a>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="contact-card contact-card--secondary h-100">
                    <h3>{{ __("index.republika srpska") }} <span class="d-block mt-1">Zvornik</span></h3>
                    <div class="contact-line">
                        <span class="contact-line-icon" aria-hidden="true"><i class="bi bi-geo-alt"></i></span>
                        <div><small>{{ __("index.lokacija kancelarije") }}</small><span class="value">Svetog Save 56, Zvornik</span></div>
                    </div>
                    <div class="contact-line">
                        <span class="contact-line-icon" aria-hidden="true"><i class="fa fa-mobile-alt"></i></span>
                        <div><small>{{ __("index.mobilni") }}</small><a href="tel:+38765325077">+387 65 325 077</a></div>
                    </div>
                    <div class="contact-line">
                        <span class="contact-line-icon" aria-hidden="true"><i class="bi bi-telephone"></i></span>
                        <div><small>{{ __("index.telefon") }}</small><a href="tel:+38756210752">+387 56 210 752</a></div>
                    </div>
                    <div class="contact-line">
                        <span class="contact-line-icon" aria-hidden="true"><i class="bi bi-envelope"></i></span>
                        <div><small>{{ __("index.email adresa") }}</small><a href="mailto:jovangotovac@gmail.com">jovangotovac@gmail.com</a></div>
                    </div>
                    <div class="contact-line">
                        <span class="contact-line-icon" aria-hidden="true"><i class="bi bi-clock"></i></span>
                        <div><small>{{ __("index.radno vreme naslov") }}</small><span class="value">{{ __("index.radno vreme") }}</span></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6" id="contact-form">
                @include('partials.contact-form')
            </div>
            <div class="col-lg-6">
                <div class="map-frame">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2830.3302942790683!2d20.415630175685653!3d44.81483537107076!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x475a656f9b3fbb9d%3A0x6f323017b4f9faca!2sLAW%20OFFICE%20Advokatska%20kancelarija%20Gotovac%20Beograd!5e0!3m2!1ssr!2srs!4v1684940912625!5m2!1ssr!2srs" title="{{ __("index.mapa") }}" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>

    @include("sections.insurances")

@endsection
