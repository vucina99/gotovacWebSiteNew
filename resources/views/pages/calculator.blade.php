@extends("content")

@section("seo")

    <title>Kalkulator trudničke naknade | Advokat Gotovac Beograd</title>
    <meta name="twitter:title" content="Kalkulator trudničke naknade | Advokat Gotovac Beograd">
    <meta property="og:title" content="Kalkulator trudničke naknade | Advokat Gotovac Beograd"/>
    <meta name="keywords" content="kalkulator trudničke naknade, advokat za trudničko bolovanje Beograd, naknada zarade u trudnoći, trudnička naknada obračun, advokatska kancelarija Gotovac">
<meta property="og:description"
          content="Kalkulator trudničke naknade – advokatska kancelarija Gotovac i saradnici iz Beograda. Brzo i jednostavno izračunajte vašu trudničku naknadu"/>
    <meta name="twitter:description"
          content="Kalkulator trudničke naknade – advokatska kancelarija Gotovac i saradnici iz Beograda. Brzo i jednostavno izračunajte vašu trudničku naknadu">
    <meta name="description"
          content="Kalkulator trudničke naknade – advokatska kancelarija Gotovac i saradnici iz Beograda. Brzo i jednostavno izračunajte vašu trudničku naknadu">

    <meta name="robots" content="index, follow">

@endsection
@section("content")

    @include('partials.page-header', ['title' => __("index.za trudnice"), 'crumbs' => [[__("index.za trudnice"), '/kalkulator-trudnicke-naknade']]])
    <!-- Navbar End -->

    <!-- Contact Start -->
    <div class="container-fluid py-5 pt-0 wow contact-container fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5 pt-0">
            <div class="section-title text-center position-relative pb-3 mb-4 mx-auto" style="max-width: 600px;">
                <h5 class="fw-bold text-primary text-uppercase">{{__("index.za trudnice")}}</h5>
                <h2 class="mb-0"> {{__("index.za trudnice podnaslov")}}</h2>
            </div>
            <br>
            <div class="row g-5 mb-5 mt-3">

                <maternity-calculator :translate="@js(__('index'))"></maternity-calculator>

            </div>

        </div>
    </div>
    <!-- Contact End -->


    <!-- Vendor Start -->
    @include("sections.insurances")
    <!-- Vendor End -->

@endsection
