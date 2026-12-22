@extends("content")

@section("seo")

    <title>Advokat za saobraćajke | Advokatska kancelarija Gotovac</title>
    <meta name="twitter:title" content="Advokat za saobraćajke | Advokatska kancelarija Gotovac">
    <meta property="og:title" content="Advokat za saobraćajke | Advokatska kancelarija Gotovac"/>
    <meta name="keywords"
          content="advokat za saobraćajke, saobraćajne nezgode, naknada štete, advokat Beograd, udes, telesne povrede, odšteta, sudski veštak, bez avansa">
<meta property="og:description"
          content="Advokat za saobraćajke u Beogradu: od 1996, ~96% uspeha (procena), bez avansa – naplata po uspehu. Maksimalna odšteta za vozila, povrede i izgubljenu zaradu."/>
    <meta name="twitter:description"
          content="Saobraćajna nezgoda? Gotovac – advokat za saobraćajke: 1996+, ~96% uspeha (procena), bez avansa. Maksimalna odšteta za vozila i telesne povrede.">
    <meta name="description"
          content="Advokat za saobraćajke u Beogradu: 1996+, ~96% uspeha (procena), bez avansa – naplata po uspehu. Maksimalna odšteta: vozila, povrede, izgubljena zarada.">

    <meta name="robots" content="index, follow">

@endsection
@section("content")

    @include('partials.page-header', ['title' => __("index.advokat za saobracajke"), 'crumbs' => [[__("index.advokat za saobracajke"), '/advokat-za-saobracajke']]])

    @include('partials.service-page', [
        'title' => __("index.advokat za saobracajke"),
        'image' => 'img/opt/pages/stete.webp',
        'width' => 1000,
        'height' => 573,
        'alt' => 'Dva oštećena automobila nakon sudara, dok žena pored vozila poziva pomoć telefonom.',
        'content' => 'pages.advokat za saobracajke strana',
    ])

@endsection
