@extends("content")

@section("seo")

    <title>Povrede i štete na motociklima | Advokat Gotovac Beograd</title> <meta name="twitter:title" content="Povrede i štete na motociklima | Advokat Gotovac Beograd"> <meta property="og:title" content="Povrede i štete na motociklima | Advokat Gotovac Beograd"/>
    <meta name="keywords" content="povrede motociklista, štete na motociklima, nezgoda motocikl, advokat za motocikle, naknada štete, procena štete, sudski veštak, osiguranje, Beograd, Republika Srbija, Republika Srpska">
<meta property="og:description" content="Nezgoda na motociklu? Ostvarite maksimalnu naknadu: materijalna i nematerijalna šteta, procena veštaka i zastupanje protiv osiguranja. Besplatne konsultacije."/>
    <meta name="twitter:description" content="Nezgoda na motociklu? Maksimalna naknada štete uz tim veštaka i advokata. Materijalna/ nematerijalna šteta, pomoć u sporu sa osiguranjem. Besplatne konsultacije.">
    <meta name="description" content="Povrede i štete na motociklima: prava posle nezgode, procena štete, životna renta i zastupanje protiv osiguranja. Advokat Gotovac Beograd – besplatne konsultacije.">

    <meta name="robots" content="index, follow">

@endsection
@section("content")

    @include('partials.page-header', ['title' => __("index.motocikli"), 'crumbs' => [[__("index.motocikli"), '/stete-na-motociklima']]])

    @include('partials.service-page', [
        'title' => __("index.motocikli"),
        'image' => 'img/opt/pages/motor.webp',
        'width' => 1000,
        'height' => 560,
        'alt' => 'Oštečeni motor na autoputu',
        'content' => 'pages.motocikli strana',
    ])

@endsection
