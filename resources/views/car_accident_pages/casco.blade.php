@extends("content")

@section("seo")

    <title>Kasko štete | Advokat Gotovac Beograd</title>
    <meta name="twitter:title" content="Kasko štete | Advokat Gotovac Beograd">
    <meta property="og:title" content="Kasko štete | Advokat Gotovac Beograd"/>
    <meta name="keywords" content="kasko štete, kasko osiguranje Srbija, advokat za kasko, kasko osiguranje Beograd, naknada kasko štete, kasko totalna šteta, odbijena kasko isplata">
<meta property="og:description"
          content="Kasko štete – advokatska kancelarija Gotovac Beograd. Zaštita vaših prava kod kasko osiguranja, totalne štete i odbijenih isplata. Stručna pomoć za punu naknadu"/>
    <meta name="twitter:description"
          content="Kasko štete – advokatska kancelarija Gotovac Beograd. Zaštita vaših prava kod kasko osiguranja, totalne štete i odbijenih isplata. Stručna pomoć za punu naknadu">
    <meta name="description"
          content="Kasko štete – advokatska kancelarija Gotovac Beograd. Zaštita vaših prava kod kasko osiguranja, totalne štete i odbijenih isplata. Stručna pomoć za punu naknadu">

    <meta name="robots" content="index, follow">

@endsection
@section("content")

    @include('partials.page-header', ['title' => __("index.kasko stete"), 'crumbs' => [[__("index.kasko stete"), '/kasko-stete']]])

    @include('partials.service-page', [
        'title' => __("index.kasko stete"),
        'image' => 'img/opt/pages/kasko.webp',
        'width' => 1000,
        'height' => 533,
        'alt' => 'Oštećen automobil nakon manjeg sudara, prikaz kasko štete',
        'content' => 'pages.kasko stete strana',
    ])

@endsection
