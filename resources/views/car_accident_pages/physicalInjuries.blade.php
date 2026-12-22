@extends("content")

@section("seo")

    <title>Telesne povrede | Advokat Gotovac Beograd</title>
    <meta name="twitter:title" content="Telesne povrede | Advokat Gotovac Beograd">
    <meta property="og:title" content="Telesne povrede | Advokat Gotovac Beograd"/>
    <meta name="keywords" content="telesne povrede, saobraćajna nezgoda, naknada štete, pretrpljeni bolovi, duševni bolovi, umanjenje životne aktivnosti, medicinsko veštačenje, advokat Beograd, besplatne konsultacije">
<meta property="og:description"
          content="Telesne povrede u saobraćaju: kako do pravične naknade za bol, strah i umanjenje životne aktivnosti uz medicinsko veštačenje. Besplatne konsultacije – Advokat Gotovac."/>
    <meta name="twitter:description"
          content="Telesne povrede u saobraćaju: kako do pravične naknade za bol, strah i umanjenje životne aktivnosti uz medicinsko veštačenje. Besplatne konsultacije – Advokat Gotovac.">
    <meta name="description"
          content="Telesne povrede u saobraćaju: kako do pravične naknade za bol, strah i umanjenje životne aktivnosti uz medicinsko veštačenje. Besplatne konsultacije – Advokat Gotovac.">

    <meta name="robots" content="index, follow">

@endsection
@section("content")

    @include('partials.page-header', ['title' => __("index.telesne povrede"), 'crumbs' => [[__("index.telesne povrede"), '/telesne-povrede']]])

    @include('partials.service-page', [
        'title' => __("index.telesne povrede"),
        'image' => 'img/opt/pages/telesne.webp',
        'width' => 1000,
        'height' => 526,
        'alt' => 'Muškarac sa vidljivim modricama i posekotinama na telu nakon nesreće',
        'content' => 'pages.telesne povrede strana',
    ])

@endsection
