<!-- Insurance companies we work with -->
<section class="py-5 partneri" aria-label="{{ __('index.osiguravajuce kuce') }}">
    <div class="container py-3">
        <p class="partners-title">{{ __('index.osiguravajuce kuce') }}</p>
        <div class="owl-carousel vendor-carousel">
            {{-- Transparent, trimmed logos; display sizes give every logo roughly the same visual area --}}
            @foreach([
                ['dunav', 'Dunav', 64, 70],
                ['milenium', 'Milenijum', 150, 27],
                ['ddor', 'DDOR', 72, 70],
                ['sava', 'Sava', 140, 51],
                ['ams', 'AMS', 91, 55],
                ['globos', 'Globos', 127, 39],
                ['generali', 'Generali', 78, 64],
                ['triglav', 'Triglav', 123, 41],
                ['uniqa', 'Uniqa', 80, 62],
                ['wiener', 'Wiener', 91, 55],
            ] as [$file, $name, $w, $h])
                <img src="{{ asset('img/opt/partneri/' . $file . '.webp') }}" width="{{ $w }}" height="{{ $h }}"
                     style="--logo-w: {{ $w }}px" loading="lazy" decoding="async" alt="{{ $name }} osiguranje">
            @endforeach
        </div>
    </div>
</section>
