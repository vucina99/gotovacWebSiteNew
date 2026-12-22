<div class="contact-card">
    <h3>{{ __('index.posaljite upit') }}</h3>
    <form method="post" action="/contact" novalidate>
        @csrf
        @if(session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="cf-name">{{ __('index.vase ime') }}</label>
                <input type="text" name="name" id="cf-name" autocomplete="name" required maxlength="255"
                       value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror">
                @error('name')
                <div class="invalid-feedback" role="alert">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="cf-email">{{ __('index.vas email') }}</label>
                <input type="email" name="email" id="cf-email" autocomplete="email" required maxlength="255"
                       value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror">
                @error('email')
                <div class="invalid-feedback" role="alert">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-12">
                <label class="form-label" for="cf-subject">{{ __('index.vas subject') }}</label>
                <input type="text" name="subject" id="cf-subject" required maxlength="255"
                       value="{{ old('subject') }}"
                       class="form-control @error('subject') is-invalid @enderror">
                @error('subject')
                <div class="invalid-feedback" role="alert">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-12">
                <label class="form-label" for="cf-message">{{ __('index.vasa poruka') }}</label>
                <textarea name="message" id="cf-message" rows="5" required maxlength="1500"
                          class="form-control @error('message') is-invalid @enderror">{{ old('message') }}</textarea>
                @error('message')
                <div class="invalid-feedback" role="alert">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-12">
                <div class="recaptcha-wrapper">
                    <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                </div>
                @error('g-recaptcha-response')
                <div class="text-danger small mt-1" role="alert">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-12">
                <button class="btn btn-primary w-100 py-3" type="submit">{{ __('index.posalji poruku') }}</button>
            </div>
        </div>
    </form>
</div>
