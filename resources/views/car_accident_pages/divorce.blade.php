@extends("content")

@section("seo")

    <title>Razvod braka | Sporazumni i parnični razvod | Advokat Gotovac Beograd</title>
    <meta name="twitter:title" content="Razvod braka | Advokat Gotovac Beograd">
    <meta property="og:title" content="Razvod braka | Advokat Gotovac Beograd"/>
    <meta name="keywords"
          content="razvod braka, sporazumni razvod, tužba za razvod, advokat za razvod, starateljstvo nad detetom, alimentacija, podela imovine, porodično pravo, advokat Beograd">
<meta property="og:description"
          content="Razvod braka uz stručnu pravnu pomoć — sporazumni ili po tužbi. Savetovanje o starateljstvu, alimentaciji i podeli imovine. Brzo, diskretno i efikasno. Advokat Gotovac."/>
    <meta name="twitter:description"
          content="Razvod braka: sporazumni ili sudski postupak. Pravna pomoć za starateljstvo, alimentaciju i podelu imovine. Brzo i efikasno uz Advokata Gotovca.">
    <meta name="description"
          content="Razvod braka uz stručnu pravnu pomoć — sporazumni ili po tužbi. Savetovanje o starateljstvu, alimentaciji i podeli imovine. Brzo, diskretno i efikasno. Advokat Gotovac.">

    <meta name="robots" content="index, follow">

@endsection
@section("content")

    @include('partials.page-header', ['title' => __("index.razvod braka"), 'crumbs' => [[__("index.razvod braka"), '/advokat-za-razvod-braka']]])

    @include('partials.service-page', [
        'title' => __("index.razvod braka"),
        'image' => 'img/opt/pages/razvod.webp',
        'width' => 600,
        'height' => 400,
        'alt' => 'Svadja partnera u braku',
        'content' => 'pages.razvod',
    ])

@endsection
