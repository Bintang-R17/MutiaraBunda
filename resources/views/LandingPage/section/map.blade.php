<section id="map" class="h-[50vh] min-h-[400px] w-full bg-slate-200 relative">
    @if($siteSetting && $siteSetting->google_maps_embed)
        <div class="w-full h-full absolute inset-0 [&>iframe]:w-full [&>iframe]:h-full [&>iframe]:border-0 grayscale-[15%] contrast-[1.1]">
            {!! $siteSetting->google_maps_embed !!}
        </div>
    @else
        <div class="w-full h-full flex items-center justify-center bg-slate-100">
            <p class="text-slate-500">Map belum dikonfigurasi. Silakan tambahkan embed code Google Maps di pengaturan Situs.</p>
        </div>
    @endif
    <!-- Bottom overlay gradient to smoothly transition into footer if needed -->
    <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-clinic-tealDark to-transparent pointer-events-none"></div>
</section>