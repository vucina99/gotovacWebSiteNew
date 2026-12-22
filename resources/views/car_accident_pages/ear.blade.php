@extends("content")

@section("seo")

    <title>Evropski izveštaj | Advokat Gotovac Beograd</title>
    <meta name="twitter:title" content="Evropski izveštaj | Advokat Gotovac Beograd">
    <meta property="og:title" content="Evropski izveštaj | Advokat Gotovac Beograd"/>
    <meta name="keywords" content="evropski izveštaj, evropski izvestaj obrazac, saobraćajna nezgoda, kako popuniti evropski izveštaj, evropski izveštaj uputstvo prijava osiguranju, advokat za saobraćaj, sudar evropski izveštaj">
<meta property="og:description"
          content="Praktičan vodič kroz Evropski izveštaj: kada se koristi, kako ga ispravno popuniti, koje dokaze prikupiti i kako ostvariti naknadu štete. Saveti advokata iz Beograda."/>
    <meta name="twitter:description"
          content="Praktičan vodič kroz Evropski izveštaj: kada se koristi, kako ga ispravno popuniti, koje dokaze prikupiti i kako ostvariti naknadu štete. Saveti advokata iz Beograda.">
    <meta name="description"
          content="Praktičan vodič kroz Evropski izveštaj: kada se koristi, kako ga ispravno popuniti, koje dokaze prikupiti i kako ostvariti naknadu štete. Saveti advokata iz Beograda.">

    <meta name="robots" content="index, follow">

@endsection
@section("content")

    @include('partials.page-header', ['title' => __("index.evropski izvestaji"), 'crumbs' => [[__("index.evropski izvestaji"), '/evropski-izvestaj']]])

    @include('partials.service-page', [
        'title' => __("index.evropski izvestaji"),
        'image' => 'img/pages/eu_izvestaj.webp',
        'width' => 1536,
        'height' => 512,
        'alt' => 'Popunjavanje evropskog izveštaja o saobraćajnoj nezgodi',
        'content' => 'pages.evropski izvestaj strana',
    ])

@endsection
