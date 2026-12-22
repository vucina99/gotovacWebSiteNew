@php
    $currentPath = '/' . ltrim(request()->path(), '/');
    $sidebarLinks = array_merge(config('site.traffic_services'), [config('site.practice_areas')[0]]);
@endphp
<nav class="mt-1" aria-labelledby="sidebarServicesTitle">
    <div class="section-title section-title-sm position-relative">
        <h3 class="mb-0 h4" id="sidebarServicesTitle">{{ __('index.advokat za saobracaj') }}</h3>
    </div>
    <div class="link-animated categories-a d-flex flex-column justify-content-start">
        @foreach($sidebarLinks as $item)
            <a class="h5 fw-semi-bold rounded py-2 px-3 mb-2 {{ $currentPath === $item['url'] ? 'is-current' : '' }}"
               href="{{ $item['url'] }}" @if($currentPath === $item['url']) aria-current="page" @endif>
                <i class="bi bi-arrow-right me-2" aria-hidden="true"></i>{{ __($item['label']) }}
            </a>
        @endforeach
    </div>
</nav>
