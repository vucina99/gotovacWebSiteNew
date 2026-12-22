@extends("content")

@section("seo")

    <title>Štete na kamionima | Advokat Gotovac Beograd</title>
    <meta name="twitter:title" content="Štete na kamionima | Advokat Gotovac Beograd">
    <meta property="og:title" content="Štete na kamionima | Advokat Gotovac Beograd"/>
    <meta name="keywords" content="štete na kamionima, udes kamiona, naknada štete kamion, procena štete, totalna šteta kamion, kasko osiguranje, izgubljena dobit, sudski veštak, advokat Beograd">
<meta property="og:description"
          content="Štete na kamionima: pravična naknada – totalna/kasko šteta, izgubljena dobit (lucrum cessans), procena sudskih veštaka i zastupanje protiv osiguranja. Besplatne konsultacije."/>
    <meta name="twitter:description"
          content="Povreda ili šteta na kamionu? Procena, naplata, izgubljena dobit i zastupanje protiv osiguravača. Advokat Gotovac Beograd – besplatne konsultacije.">
    <meta name="description"
          content="Štete na kamionima: kako do maksimalne naknade – totalna i kasko šteta, izgubljena dobit, veštačenje (AUDATEX) i pravna zaštita. Besplatne konsultacije.">

    <meta name="robots" content="index, follow">

@endsection
@section("content")

    @include('partials.page-header', ['title' => __("index.na kamionima"), 'crumbs' => [[__("index.na kamionima"), '/stete-na-kamionima']]])

    @include('partials.service-page', [
        'title' => __("index.na kamionima"),
        'image' => 'img/opt/pages/kamion.webp',
        'width' => 1000,
        'height' => 554,
        'alt' => 'Kamion sa oštećenim prednjim delom nakon manjeg sudara na putu.',
        'content' => 'pages.stete na kamionima strana',
    ])

@endsection
