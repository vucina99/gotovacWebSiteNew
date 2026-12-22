@extends("content")

@section("seo")

    <title>Smrtni slučajevi | Advokat Gotovac Beograd</title>
    <meta name="twitter:title" content="Smrtni slučajevi | Advokat Gotovac Beograd">
    <meta property="og:title" content="Smrtni slučajevi | Advokat Gotovac Beograd"/>
    <meta name="keywords" content="smrtni slučajevi, naknada štete zbog smrti, duševni bolovi, troškovi sahrane, izgubljeno izdržavanje, advokat Beograd, osiguranje štete">
<meta property="og:description"
          content="Prava porodice nakon smrtnog slučaja u saobraćaju: naknada za duševne bolove, troškovi sahrane i izgubljeno izdržavanje. Besplatne konsultacije – Advokat Gotovac."/>
    <meta name="twitter:description"
          content="Smrtni slučajevi u saobraćaju: kako ostvariti pravičnu naknadu za duševne bolove, troškove sahrane i izgubljeno izdržavanje. Besplatne konsultacije – Advokat Gotovac.">
    <meta name="description"
          content="Smrtni slučajevi u saobraćaju: vodič kroz naknadu štete za porodicu – duševni bolovi, sahrana i izgubljeno izdržavanje. Besplatne konsultacije – Advokat Gotovac.">

    <meta name="robots" content="index, follow">

@endsection
@section("content")

    @include('partials.page-header', ['title' => __("index.smrtni slucajevi"), 'crumbs' => [[__("index.smrtni slucajevi"), '/smrtni-slucajevi']]])

    @include('partials.service-page', [
        'title' => __("index.smrtni slucajevi"),
        'image' => 'img/opt/pages/smrt.webp',
        'width' => 1000,
        'height' => 541,
        'alt' => 'Osoba u bolničkom krevetu dok joj najbliži drži ruku u znak podrške i oproštaja',
        'content' => 'pages.smrtni slucajevi strana',
    ])

@endsection
