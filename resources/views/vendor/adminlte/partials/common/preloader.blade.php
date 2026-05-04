@inject('preloaderHelper', 'JeroenNoten\LaravelAdminLte\Helpers\PreloaderHelper')

@php
    $lottieEnabled = (bool) config('adminlte.preloader.lottie.enabled', false);
    $lottieUrl = config('adminlte.preloader.lottie.url');
    $lottieSpeed = (float) config('adminlte.preloader.lottie.speed', 1);
    $lottieFilter = config('adminlte.preloader.lottie.color_filter', 'none');
    $lottieWidth = (int) config('adminlte.preloader.lottie.width', 120);
    $lottieHeight = (int) config('adminlte.preloader.lottie.height', 120);
@endphp

<div class="{{ $preloaderHelper->makePreloaderClasses() }}" style="{{ $preloaderHelper->makePreloaderStyle() }}">

    @hasSection('preloader')

        {{-- Custom preloader from page section if provided. --}}
        @yield('preloader')

    @elseif($lottieEnabled && !empty($lottieUrl))

        <div class="mb-loader-lottie-wrap" style="width: {{ $lottieWidth }}px; height: {{ $lottieHeight }}px;">
            <lottie-player
                src="{{ $lottieUrl }}"
                background="transparent"
                speed="{{ $lottieSpeed }}"
                style="width: {{ $lottieWidth }}px; height: {{ $lottieHeight }}px; filter: {{ $lottieFilter }};"
                loop
                autoplay>
            </lottie-player>

            <div class="mb-loader-fallback" aria-hidden="true"></div>
        </div>

        <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>

        <style>
            .mb-loader-lottie-wrap {
                display: flex;
                align-items: center;
                justify-content: center;
                position: relative;
            }

            .mb-loader-fallback {
                position: absolute;
                width: 44px;
                height: 44px;
                border-radius: 50%;
                border: 3px solid rgba(20, 125, 115, 0.18);
                border-top-color: rgba(255, 138, 28, 0.95);
                animation: mb-spin 0.85s linear infinite;
                opacity: 0;
            }

            lottie-player:not(:defined) + .mb-loader-fallback {
                opacity: 1;
            }

            @keyframes mb-spin {
                to {
                    transform: rotate(360deg);
                }
            }
        </style>

    @else

        {{-- Default AdminLTE preloader image fallback. --}}
        <img src="{{ asset(config('adminlte.preloader.img.path', 'vendor/adminlte/dist/img/AdminLTELogo.png')) }}"
             class="img-circle {{ config('adminlte.preloader.img.effect', 'animation__shake') }}"
             alt="{{ config('adminlte.preloader.img.alt', 'AdminLTE Preloader Image') }}"
             width="{{ config('adminlte.preloader.img.width', 60) }}"
             height="{{ config('adminlte.preloader.img.height', 60) }}"
             style="animation-iteration-count:infinite;">

    @endif

</div>
