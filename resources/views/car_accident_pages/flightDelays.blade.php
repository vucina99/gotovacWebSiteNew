@extends("content")

@section("seo")

    <title>Kašnjenje leta na aerodromu | Advokat Gotovac Beograd</title>
    <meta name="twitter:title" content="Kašnjenje leta na aerodromu | Advokat Gotovac Beograd">
    <meta property="og:title" content="Kašnjenje leta na aerodromu | Advokat Gotovac Beograd"/>
    <meta name="keywords" content="kašnjenje leta, EU 261/2004, prava putnika, naknada štete, uskraćeno ukrcavanje, otkazivanje leta, povraćaj karte, Air Serbia, advokat Beograd">
<meta property="og:description"
          content="Kašnjenje leta: vaša prava po EU 261/2004 — kompenzacija 250/400/600 €, pomoć oko povraćaja karte, smeštaja i obroka. Besplatne konsultacije – Advokat Gotovac."/>
    <meta name="twitter:description"
          content="Kašnjenje leta: saznajte svoja prava po EU 261/2004 i ostvarite 250/400/600 € kompenzacije. Pomoć sa povraćajem karte, smeštajem i obrocima. Besplatne konsultacije.">
    <meta name="description"
          content="Kašnjenje leta: vaša prava po EU 261/2004 — kompenzacija 250/400/600 €, pomoć oko povraćaja karte, smeštaja i obroka. Besplatne konsultacije – Advokat Gotovac.">

    <meta name="robots" content="index, follow">

@endsection
@section("content")

    @include('partials.page-header', ['title' => __("index.kasnjenje leta"), 'crumbs' => [[__("index.kasnjenje leta"), '/kasnjenje-leta-na-aerodromu']]])

    @include('partials.service-page', [
        'title' => __("index.kasnjenje leta"),
        'image' => 'img/opt/pages/airport.webp',
        'width' => 1000,
        'height' => 597,
        'alt' => 'Slika kašnjenja aviona na aerodromu',
        'content' => 'pages.kasnjenje leta strana',
    ])

@endsection
