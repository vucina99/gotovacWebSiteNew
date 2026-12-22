@extends("content")

@section("seo")

    <title>Štete na vozilima | Advokat Gotovac Beograd</title>
    <meta name="twitter:title" content="Štete na vozilima | Advokat Gotovac Beograd">
    <meta property="og:title" content="Štete na vozilima | Advokat Gotovac Beograd"/>
    <meta name="keywords" content="štete na vozilima, procena štete, totalna šteta, kasko štete, rupe na kolovozu, štete na autoputu, štete od divljači, pad drveta, advokat Beograd, naknada štete">
<meta property="og:description"
          content="Štete na vozilima: kako do pravične naknade – totalna šteta, kasko, rupe na kolovozu, autoput, divljač i pad drveta. Besplatne konsultacije – Advokat Gotovac."/>
    <meta name="twitter:description"
          content="Štete na vozilima: procena i naplata štete (totalna, kasko, rupe, autoput, divljač, pad drveta). Besplatne konsultacije – Advokat Gotovac Beograd.">
    <meta name="description"
          content="Štete na vozilima: ostvarite naknadu štete uz stručnu procenu i zastupanje – totalna šteta, kasko, rupe na kolovozu, autoput, divljač i pad drveta. Besplatne konsultacije.">

    <meta name="robots" content="index, follow">

@endsection
@section("content")

    @include('partials.page-header', ['title' => __("index.stete na vozilima"), 'crumbs' => [[__("index.stete na vozilima"), '/stete-na-vozilima']]])

    @include('partials.service-page', [
        'title' => __("index.stete na vozilima"),
        'image' => 'img/opt/pages/stete.webp',
        'width' => 1000,
        'height' => 573,
        'alt' => 'Dva oštećena automobila nakon sudara, dok žena pored vozila poziva pomoć telefonom.',
        'content' => 'pages.stete na vozilima strana',
    ])

@endsection
