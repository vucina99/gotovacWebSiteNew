@extends("content")
@section("seo")

    <title>Blog | Advokatska kancelarija Gotovac</title>
    <meta name="twitter:title" content="Blog | Advokatska kancelarija Gotovac">
    <meta property="og:title" content="Blog | Advokatska kancelarija Gotovac"/>
    <meta name="keywords" content="blog advokatska kancelarija, pravni saveti, pravne vesti, advokat Beograd, naknada štete, naplata štete saobraćajne nezgode, Gotovac i saradnici">
<meta property="og:description"
          content="Blog advokatske kancelarije Gotovac iz Beograda. Najnoviji pravni saveti, vesti i korisne informacije iz sveta prava. Naknada i naplata štete u saobraćajnim nezgodama"/>
    <meta name="twitter:description"
          content="Blog advokatske kancelarije Gotovac iz Beograda. Najnoviji pravni saveti, vesti i korisne informacije iz sveta prava. Naknada i naplata štete u saobraćajnim nezgodama">
    <meta name="description"
          content="Blog advokatske kancelarije Gotovac iz Beograda. Najnoviji pravni saveti, vesti i korisne informacije iz sveta prava. Naknada i naplata štete u saobraćajnim nezgodama">

    <meta name="robots" content="{{ request()->filled('search') ? 'noindex, follow' : 'index, follow' }}">

@endsection

@section("content")
    @include('partials.page-header', ['title' => __("index.blog"), 'crumbs' => [[__("index.blog"), '/blog']]])


    <blog-list :blog_categories="{{json_encode($blogCategory)}}" locale="{{app()->getLocale()}}" :translate="@js(__('index'))" :all_blogs="{{json_encode($allBlogs)}}"  :selected_category="{{json_encode($selectedCategory)}}"></blog-list>

@endsection
