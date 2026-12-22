@extends("content")

@section("seo")

    <title>{{ __('tarifa.meta title') }}</title>
    <meta name="twitter:title" content="{{ __('tarifa.meta title') }}">
    <meta property="og:title" content="{{ __('tarifa.meta title') }}"/>
<meta property="og:description"
          content="{{ __('tarifa.meta description') }}"/>
    <meta name="twitter:description"
          content="{{ __('tarifa.meta description') }}">
    <meta name="description"
          content="{{ __('tarifa.meta description') }}">

    <meta name="robots" content="index, follow">

@endsection
@section("content")
@php
    $locale = app()->getLocale();
    // amounts are written in Serbian notation (10.000,00); English swaps the separators (10,000.00)
    $n = fn ($v) => $locale === 'en' ? strtr($v, ['.' => ',', ',' => '.']) : $v;

    // Tariff No. 13: [amount in dispute, submission, hearing, hearing not held, appeal]
    $byValue = [
        [__('tarifa.do', ['do' => $n('50.000,00')]), '10.000,00', '15.000,00', '10.000,00', '20.000,00'],
        [__('tarifa.od do', ['od' => $n('50.000,01'), 'do' => $n('850.000,00')]), '15.000,00', '20.000,00', '12.500,00', '30.000,00'],
        [__('tarifa.od do', ['od' => $n('850.000,01'), 'do' => $n('1.675.000,00')]), '18.750,00', '23.750,00', '14.375,00', '37.500,00'],
        [__('tarifa.od do', ['od' => $n('1.675.000,01'), 'do' => $n('3.350.000,00')]), '27.500,00', '32.500,00', '18.750,00', '55.000,00'],
        [__('tarifa.raspon', ['od' => $n('3.350.000,01'), 'do' => $n('6.700.000,00')]), '37.500,00', '42.500,00', '23.750,00', '75.000,00'],
        [__('tarifa.raspon', ['od' => $n('6.700.000,01'), 'do' => $n('13.350.000,00')]), '50.000,00', '55.000,00', '30.000,00', '100.000,00'],
        [__('tarifa.raspon', ['od' => $n('13.350.000,01'), 'do' => $n('26.700.000,00')]), '62.500,00', '67.500,00', '36.250,00', '125.000,00'],
        [__('tarifa.raspon', ['od' => $n('26.700.000,01'), 'do' => $n('33.350.000,00')]), '75.000,00', '80.000,00', '42.500,00', '150.000,00'],
    ];
    // the three top brackets grow per started amount, so their cells are full sentences
    $byValueHigh = [
        [__('tarifa.raspon', ['od' => $n('33.350.000,01'), 'do' => $n('135.000.000,00')]), 'uvecanje 1', 'podnesak 1', 'rociste 1'],
        [__('tarifa.raspon', ['od' => $n('135.000.000,01'), 'do' => $n('335.000.000,00')]), 'uvecanje 2', 'podnesak 2', 'rociste 2'],
        [__('tarifa.preko', ['od' => $n('335.000.000,01')]), 'uvecanje 3', 'podnesak 3', 'rociste 3'],
    ];
    // Tariff No. 14: [type of dispute key, submission, hearing, hearing not held, appeal]
    $byType = [
        ['spor 1', '27.500,00', '32.500,00', '18.750,00', '55.000,00'],
        ['spor 2', '30.000,00', '35.000,00', '20.000,00', '60.000,00'],
        ['spor 3', '37.500,00', '42.500,00', '23.750,00', '75.000,00'],
        ['spor 4', '35.000,00', '40.000,00', '22.500,00', '70.000,00'],
        ['spor 5', '42.500,00', '47.500,00', '26.250,00', '85.000,00'],
        ['spor 6', '32.500,00', '37.500,00', '21.250,00', '65.000,00'],
        ['spor 7', '15.000,00', '20.000,00', '12.500,00', '30.000,00'],
        ['spor 8', '50.000,00', '55.000,00', '30.000,00', '100.000,00'],
        ['spor 9', '60.000,00', '65.000,00', '35.000,00', '120.000,00'],
        ['spor 10', '75.000,00', '80.000,00', '42.500,00', '150.000,00'],
    ];
    $contracts = [
        ['ugovor 1', '50.000,00'],
        ['ugovor 2', '37.500,00'],
        ['ugovor 3', '32.500,00'],
        ['ugovor 4', '22.500,00'],
        ['ugovor 5', '18.750,00'],
        ['ugovor 6', '27.500,00'],
        ['ugovor 7', '42.500,00'],
        ['ugovor 8', '62.500,00'],
    ];
@endphp

    @include('partials.page-header', ['title' => __("index.tarifa"), 'crumbs' => [[__("index.tarifa"), '/advokatska-tarifa']]])
    <!-- Navbar End -->

    <!-- Contact Start -->
    <div class="container-fluid py-5 pt-0 wow contact-container fadeInUp prices" data-wow-delay="0.1s">
        <div class="container py-5 pt-0">
            <div class="section-title text-center position-relative pb-3 mb-4 mx-auto" style="max-width: 600px;">
                <h5 class="fw-bold text-primary text-uppercase">{{__("index.tarifa")}}</h5>
                <h2 class="mb-0"> {{__("index.tarifa podnaslov")}}</h2>
            </div>
            <br>
            <a href="{{asset("files/tarifa-gotovac.pdf")}}" title="{{ __('tarifa.pdf title') }}"
               class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft" download>  {{__("index.preuzmi")}} PDF{{ __('tarifa.pdf napomena') }}  </a>
            <br> <br>
            @if(__('tarifa.valuta napomena') !== '')
                <p class="text-muted small">{{ __('tarifa.valuta napomena') }}</p>
            @endif
            <div class="table-responsive">
                <table class="table  table-striped table-bordered table-sm align-middle">
                    <thead class="table-light  ">
                    <tr>
                        <th rowspan="2" class="text-nowrap bg-primary text-white p-2">{{ __('tarifa.vrednost spora') }}</th>
                        <th rowspan="2" class="text-nowrap bg-primary text-white p-2">{{ __('tarifa.podnesak') }}</th>
                        <th colspan="1" class="text-nowrap bg-primary text-white p-2">{{ __('tarifa.rociste') }}</th>
                        <th colspan="1" class="text-nowrap bg-primary text-white p-2">{{ __('tarifa.neodrzano pod', ['iznos' => $n('5.000,00')]) }}
                        </th>
                        <th rowspan="2" class="text-nowrap bg-primary text-white p-2">{{ __('tarifa.zalba') }}</th>
                    </tr>

                    </thead>
                    <tbody>
                    @foreach($byValue as [$range, $submission, $hearing, $notHeld, $appeal])
                    <tr>
                       <td class="p-2">{{ $range }}</td>
                       <td class="p-2">{{ $n($submission) }}</td>
                       <td class="p-2">{{ $n($hearing) }}</td>
                       <td class="p-2">{{ $n($notHeld) }}</td>
                       <td class="p-2">{{ $n($appeal) }}</td>
                    </tr>
                    @endforeach

                    @foreach($byValueHigh as [$range, $increase, $submission, $hearing])
                    <tr>
                       <td class="p-2">
                            {{ $range }}<br>
                            <span class="text-muted">{{ __('tarifa.' . $increase) }}</span>
                        </td>
                       <td class="p-2">{{ __('tarifa.' . $submission) }}</td>
                       <td class="p-2">{{ __('tarifa.' . $hearing) }}</td>
                       <td class="p-2">{{ __('tarifa.pola podneska') }}</td>
                       <td class="p-2">{{ __('tarifa.podnesak plus') }}</td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <br><br>

            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle">
                    <thead class="table-light">
                    <tr>
                        <th class="text-nowrap  bg-primary text-white p-2">{{ __('tarifa.vrsta spora') }}</th>
                        <th class="text-nowrap  bg-primary text-white p-2">{{ __('tarifa.podnesak') }}</th>
                        <th class="text-nowrap  bg-primary text-white p-2">{{ __('tarifa.rociste') }}</th>
                        <th class="text-nowrap  bg-primary text-white p-2">{{ __('tarifa.neodrzano') }}</th>
                        <th class="text-nowrap  bg-primary text-white p-2">{{ __('tarifa.zalba') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($byType as [$type, $submission, $hearing, $notHeld, $appeal])
                    <tr>
                       <td class="p-2">{{ __('tarifa.' . $type) }}</td>
                       <td class="p-2">{{ $n($submission) }}</td>
                       <td class="p-2">{{ $n($hearing) }}</td>
                       <td class="p-2">{{ $n($notHeld) }}</td>
                       <td class="p-2">{{ $n($appeal) }}</td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <br><br>

            <tariff-table locale="{{ $locale }}" :t="@js(__('tarifa.krivicno'))"></tariff-table>
            <br><br>

            <!-- ========== UGOVORI I OPŠTI AKTI ========== -->
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle">
                    <thead class="table-light">
                    <tr>
                        <th colspan="2" class="text-center  bg-primary text-white p-2">{{ __('tarifa.ugovori') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                       <td class="p-2">{{ __('tarifa.ugovori izjave') }}</td>
                       <td class="p-2">{{ __('tarifa.ugovori iznos') }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <br><br>
            <!-- ========== NEPROCENJIVI UGOVORI I OPŠTI AKTI ========== -->
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle">
                    <thead class="table-light">
                    <tr>
                        <th colspan="2" class="text-center  bg-primary text-white p-2">{{ __('tarifa.neprocenjivi ugovori') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($contracts as [$contract, $amount])
                    <tr>
                       <td class="p-2">{{ __('tarifa.' . $contract) }}</td>
                       <td class="p-2">{{ $n($amount) }}</td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <br><br>

            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle">
                    <thead class="table-light">
                    <tr>
                        <th colspan="4" class="text-center  bg-primary text-white p-2">{{ __('tarifa.ostale radnje') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td colspan="2" class="p-2">{{ __('tarifa.zastupanje vise') }}</td>
                       <td class="p-2">{{ __('tarifa.sastanci', ['iznos' => $n('15.000,00')]) }}</td>
                       <td class="p-2">{{ __('tarifa.zapoceti sat', ['iznos' => $n('5.000,00')]) }}</td>
                    </tr>
                    <tr>
                       <td class="p-2">{{ __('tarifa.dopisi', ['iznos' => $n('5.000,00')]) }}</td>
                       <td class="p-2">{{ __('tarifa.katastar', ['iznos' => $n('2.500,00')]) }}</td>
                       <td class="p-2">{{ __('tarifa.opomene') }}</td>
                       <td class="p-2">{{ __('tarifa.procenat 50') }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="p-2">{{ __('tarifa.pregled knjiga') }}</td>
                       <td class="p-2">{{ __('tarifa.procenat 30') }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="p-2">{{ __('tarifa.pravni savet') }}</td>
                       <td class="p-2">{{ __('tarifa.procenat savet') }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>


        </div>
    </div>
    <!-- Contact End -->


    <!-- Vendor Start -->
    @include("sections.insurances")
    <!-- Vendor End -->

@endsection
