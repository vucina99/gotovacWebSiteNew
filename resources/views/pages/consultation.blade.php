@extends("content")

@section("seo")

    <title>Online konsultacije | Advokatska kancelarija Gotovac</title>
    <meta name="twitter:title" content="Online konsultacije | Advokatska kancelarija Gotovac">
    <meta property="og:title" content="Online konsultacije | Advokatska kancelarija Gotovac"/>
    <meta name="keywords" content="rezervacija online konsultacija, zakazivanje pravnog savetovanja, online advokat Beograd, pravne konsultacije, advokatska kancelarija Gotovac i saradnici">
<meta property="og:description"
          content="Rezervišite online konsultaciju sa advokatima kancelarije Gotovac iz Beograda. Brzo i lako zakazivanje pravnog savetovanja putem interneta"/>
    <meta name="twitter:description"
          content="Rezervišite online konsultaciju sa advokatima kancelarije Gotovac iz Beograda. Brzo i lako zakazivanje pravnog savetovanja putem interneta">
    <meta name="description"
          content="Rezervišite online konsultaciju sa advokatima kancelarije Gotovac iz Beograda. Brzo i lako zakazivanje pravnog savetovanja putem interneta">

    <meta name="robots" content="index, follow">

@endsection
@section("content")

    @include('partials.page-header', ['title' => __("index.konsultacije"), 'crumbs' => [[__("index.konsultacije"), '/online-konsultacije']]])
    <!-- Navbar End -->

    <!-- Contact Start -->
    <div class="container-fluid py-5 pt-0 wow contact-container fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5 pt-0">
            <div class="section-title text-center position-relative pb-3 mb-4 mx-auto" style="max-width: 600px;">
                <h5 class="fw-bold text-primary text-uppercase">{{__("index.konsultacije")}}</h5>
                <h2 class="mb-0"> {{__("index.konsultacije podnaslov")}}</h2>
            </div>
            <br>

            <div class="row g-5 my-3 contact-form">
                <consultation-form :translate="@js(__('index'))" lang="{{app()->getLocale()}}"></consultation-form>
            </div>
        </div>
    </div>
    <!-- Contact End -->


    <!-- Vendor Start -->
    @include("sections.insurances")
    <!-- Vendor End -->

@endsection
