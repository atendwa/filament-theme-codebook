@if (isset($code) || \Atendwa\CodebookTheme\Theme::PICTURE_ON_LOGIN)
    <div class="sk-scene" aria-hidden="true">
        @include('filament-theme-codebook::scene', ['code' => $code ?? null])
    </div>
@endif
