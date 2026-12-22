@extends("content")

@section("seo")

    <title>Štete u javnom prevozu | Advokat Gotovac Beograd</title>
    <meta name="twitter:title" content="Štete u javnom prevozu | Advokat Gotovac Beograd">
    <meta property="og:title" content="Štete u javnom prevozu | Advokat Gotovac Beograd"/>

    <meta name="keywords" content="štete u javnom prevozu, povreda putnika, advokat Beograd, naknada štete autobus, GSP nezgoda, osiguranje putnika, taxi povrede, rent a car nesreće">
<meta name="description" content="Štete u javnom prevozu: saznajte svoja prava, korake nakon povrede i kako ostvariti naknadu štete po dve polise osiguranja. Besplatne konsultacije – Advokat Gotovac.">
    <meta property="og:description" content="Štete u javnom prevozu: povrede putnika, prava na naknadu i postupak za ostvarivanje odštete po dve polise osiguranja. Besplatne konsultacije – Advokat Gotovac.">
    <meta name="twitter:description" content="Povreda u javnom prevozu? Otkrijte kako doći do pravične naknade štete po dve polise osiguranja. Besplatne konsultacije – Advokat Gotovac.">

    <meta name="robots" content="index, follow">

@endsection
@section("content")

    @include('partials.page-header', ['title' => __("index.stete u javnom prevozu"), 'crumbs' => [[__("index.stete u javnom prevozu"), '/stete-javni-prevoz']]])

    @include('partials.service-page', [
        'title' => __("index.stete u javnom prevozu"),
        'image' => 'img/opt/pages/bus.webp',
        'width' => 1000,
        'height' => 577,
        'alt' => 'Muškarac u autobusu drži povređenu nogu nakon saobraćajne nezgode',
        'content' => 'pages.stete u javnom prevozu strana',
    ])

@endsection
