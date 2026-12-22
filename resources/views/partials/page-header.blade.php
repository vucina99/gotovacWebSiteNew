{{-- Inner page header with visible breadcrumbs and BreadcrumbList structured data.
     $title: page H1, $crumbs: [[label, path], ...] starting after "Home". --}}
@php
    $allCrumbs = array_merge([[__('index.pocetna'), '/']], $crumbs ?? []);
@endphp
<div class="container-fluid bg-header">
    <div class="row">
        <div class="col-12 d-flex align-items-center justify-content-center">
            <div class="text-center">
                <h1>{{ $title }}</h1>
                <div class="ornament" aria-hidden="true"><span></span></div>
                <nav aria-label="breadcrumb">
                    <ol class="page-breadcrumb">
                        @foreach($allCrumbs as $i => [$label, $path])
                            <li>
                                @if($i === count($allCrumbs) - 1)
                                    <span aria-current="page">{{ $label }}</span>
                                @else
                                    <a href="{{ $path }}">{{ $label }}</a>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
@push('schema')
    @include('partials.schema-breadcrumbs', ['crumbs' => $allCrumbs])
@endpush
