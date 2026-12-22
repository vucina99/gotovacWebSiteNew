@extends("content")

@section("seo")

    <title>Povreda na radu | Advokat Gotovac Beograd</title>
    <meta name="twitter:title" content="Povreda na radu | Advokat Gotovac Beograd">
    <meta property="og:title" content="Povreda na radu | Advokat Gotovac Beograd"/>
    <meta name="keywords"
          content="povreda na radu, naknada štete, odgovornost poslodavca, izgubljena zarada, mesečna renta, kapitalizacija rente, veštačenje, bezbednost na radu, MUP povrede, advokat Beograd">
<meta property="og:description"
          content="Povreda na radu: ostvarite naknadu štete – izgubljena zarada, mesečna renta i telesne povrede. Objektivna odgovornost poslodavca. Besplatne konsultacije."/>
    <meta name="twitter:description"
          content="Povreda na radu: prava zaposlenih i naplata štete (izgubljena zarada, mesečna renta). Poslodavac odgovara objektivno. Besplatne konsultacije – Advokat Gotovac.">
    <meta name="description"
          content="Povreda na radu: ostvarite naknadu štete – izgubljena zarada, mesečna renta i telesne povrede. Objektivna odgovornost poslodavca. Besplatne konsultacije.">

    <meta name="robots" content="index, follow">

@endsection
@section("content")

    @include('partials.page-header', ['title' => __("index.povrede na radu"), 'crumbs' => [[__("index.povrede na radu"), '/povrede-na-radu']]])

    @include('partials.service-page', [
        'title' => __("index.povrede na radu"),
        'image' => 'img/opt/pages/povreda.webp',
        'width' => 1000,
        'height' => 751,
        'alt' => 'Kolega pomaze kolegi nakon povrede na radu',
        'content' => 'pages.povrede na radu strana',
    ])

@endsection
