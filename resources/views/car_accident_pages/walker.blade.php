@extends("content")

@section("seo")

    <title>Nezgode sa pešacima | Advokat Gotovac Beograd</title>
    <meta name="twitter:title" content="Nezgode sa pešacima | Advokat Gotovac Beograd">
    <meta property="og:title" content="Nezgode sa pešacima | Advokat Gotovac Beograd"/>


    <meta name="keywords" content="nezgode sa pešacima, advokat za pešake Beograd, saobraćajne nesreće, povrede pešaka, naknada štete u saobraćaju, pravna pomoć Beograd">
<meta name="description" content="Nezgode sa pešacima: ključni koraci posle nesreće, prikupljanje dokaza i ostvarivanje naknade štete uz pomoć advokata u Beogradu">
    <meta property="og:description" content="Nezgode sa pešacima: ključni koraci posle nesreće, prikupljanje dokaza i ostvarivanje naknade štete uz pomoć advokata u Beogradu">
    <meta name="twitter:description" content="Nezgode sa pešacima: ključni koraci posle nesreće, prikupljanje dokaza i ostvarivanje naknade štete uz pomoć advokata u Beogradu">


    <meta name="robots" content="index, follow">

@endsection
@section("content")

    @include('partials.page-header', ['title' => __("index.nezgode sa pesacima"), 'crumbs' => [[__("index.nezgode sa pesacima"), '/nezgode-sa-pesacima']]])

    @include('partials.service-page', [
        'title' => __("index.nezgode sa pesacima"),
        'image' => 'img/opt/pages/pesak.webp',
        'width' => 1000,
        'height' => 370,
        'alt' => 'Povređeni pešak sedi na trotoaru nakon saobraćajne nezgode',
        'content' => 'pages.nezgode sa pesacima strana',
    ])

@endsection
