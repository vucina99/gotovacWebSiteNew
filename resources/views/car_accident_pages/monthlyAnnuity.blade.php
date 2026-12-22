@extends("content")

@section("seo")

    <title>Mesečna renta | Advokat Gotovac</title>
    <meta name="twitter:title" content="Mesečna renta | Advokat Gotovac">
    <meta property="og:title" content="Mesečna renta | Advokat Gotovac"/>
    <meta name="keywords"
          content="mesečna renta,izgubljena zarada, kapitalizacija rente, aktuar, medicinsko veštačenje, umanjenje radne sposobnosti, naknada štete, saobraćajna nezgoda, advokat Beograd">
<meta property="og:description"
          content="Kako naplatiti izgubljenu zaradu i mesečnu rentu posle nezgode: veštačenja (aktuar, medicina rada), kapitalizacija rente i maksimalna odšteta. Besplatne konsultacije."/>
    <meta name="twitter:description"
          content="Izgubljena zarada i mesečna renta: kada pripadaju, kako se obračunavaju, kapitalizacija rente i potrebna veštačenja. Besplatne konsultacije – Advokat Gotovac.">
    <meta name="description"
          content="Izgubljena zarada i mesečna renta nakon saobraćajne nezgode: obračun, aktuar i medicina rada, kapitalizacija rente i maksimalna odšteta. Besplatne konsultacije.">

    <meta name="robots" content="index, follow">

@endsection
@section("content")

    @include('partials.page-header', ['title' => __("index.renta"), 'crumbs' => [[__("index.renta"), '/mesecna-renta']]])

    @include('partials.service-page', [
        'title' => __("index.renta"),
        'image' => 'img/opt/pages/renta.webp',
        'width' => 1000,
        'height' => 537,
        'alt' => 'Slika mesečne rente',
        'content' => 'pages.renta strana',
    ])

@endsection
