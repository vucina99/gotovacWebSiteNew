@extends("content")

@section("seo")

    <title>Vrste štete u saobraćajnim nezgodama | Advokat Gotovac Beograd</title>
    <meta name="twitter:title" content="Vrste štete u saobraćajnim nezgodama | Advokat Gotovac Beograd">
    <meta property="og:title" content="Vrste štete u saobraćajnim nezgodama | Advokat Gotovac Beograd"/>
    <meta name="keywords"
          content="materijalna šteta na vozilu, izgubljene plate, gubitak buduće zarade, bol i patnja, medicinski računi, gubitak uživanja u životu, naknada štete, advokat Beograd">
<meta property="og:description"
          content="Koje sve štete možete naplatiti posle udesa: popravka ili total, izgubljene plate i buduća zarada, bol i patnja, medicinski i banjski troškovi, umanjenje OŽA."/>
    <meta name="twitter:description"
          content="Vrste štete posle saobraćajne nezgode: materijalna šteta na vozilu, izgubljene plate, gubitak buduće zarade, bol i patnja, medicinski troškovi i gubitak uživanja u životu.">
    <meta name="description"
          content="Vrste štete u saobraćajnim nezgodama: popravka/total šteta vozila, izgubljene plate i buduća zarada, bol i patnja, medicinski troškovi i umanjenje opšte životne aktivnosti.">

    <meta name="robots" content="index, follow">

@endsection
@section("content")

    @include('partials.page-header', ['title' => __("index.vrste štete"), 'crumbs' => [[__("index.vrste štete"), '/vrste-saobracajnih-steta']]])

    @include('partials.service-page', [
        'title' => __("index.vrste štete"),
        'image' => 'img/opt/pages/vrste_stete.webp',
        'width' => 1000,
        'height' => 594,
        'alt' => 'Slika čoveka koji je na štakama',
        'content' => 'pages.vrste štete strana',
    ])

@endsection
