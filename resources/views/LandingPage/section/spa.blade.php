@php
    $spaGroups = collect([
        'mom' => ['label' => 'Untuk Bunda', 'icon' => 'lactation', 'items' => $treatments->get('spa_mom', collect()), 'scene' => 'mom'],
        'baby' => ['label' => 'Untuk si Kecil', 'icon' => 'baby', 'items' => $treatments->get('spa_baby', collect()), 'scene' => 'baby'],
    ])->filter(fn ($group) => $group['items']->isNotEmpty());
    $firstSpa = $spaGroups->keys()->first();
@endphp

@if ($spaGroups->isNotEmpty())
<section class="section" id="spa">
    <div class="wrap">
        <div class="spa-head">
            <div>
                <h2 class="h2">Spa Baby &amp; Mom</h2>
                <p class="sub">Perawatan untuk Bunda yang sedang hamil atau baru melahirkan, dan untuk si kecil hingga usia 5 tahun. Dilakukan di praktik bidan, jadi Bunda bisa sekalian bertanya soal kehamilan atau tumbuh kembang anak.</p>
            </div>
            @if ($spaGroups->count() > 1)
                <div class="tabs" role="tablist" aria-label="Pilihan spa">
                    @foreach ($spaGroups as $key => $group)
                        <button type="button" class="tab" role="tab" id="tab-spa-{{ $key }}" aria-selected="{{ $key === $firstSpa ? 'true' : 'false' }}" aria-controls="spa-{{ $key }}" @if ($key !== $firstSpa) tabindex="-1" @endif>@include('LandingPage.partials.icon', ['name' => $group['icon']]){{ $group['label'] }}</button>
                    @endforeach
                </div>
            @endif
        </div>
        <div class="spa-top">
            @foreach ($spaGroups as $key => $group)
                @php($cover = $group['items']->map(fn ($item) => \App\Support\Media::url($item->image))->filter()->first())
                <x-landing.photo class="spa-photo" data-tab="spa-{{ $key }}" :src="$cover" :scene="$group['scene']" :alt="'Spa ' . $group['label']" :hidden="$key !== $firstSpa" />
            @endforeach
            <div class="why">
                <div>@include('LandingPage.partials.icon', ['name' => 'pregnant'])<p><b>Disesuaikan usia kehamilan</b><span>Teknik dan posisi pijat menyesuaikan trimester dan kondisi Bunda.</span></p></div>
                <div>@include('LandingPage.partials.icon', ['name' => 'childcare'])<p><b>Sentuhan yang lembut</b><span>Minyak dan gerakan yang aman untuk kulit bayi dan ibu.</span></p></div>
                <div>@include('LandingPage.partials.icon', ['name' => 'worker'])<p><b>Satu tempat dengan bidan</b><span>Ada keluhan? Langsung tanyakan ke bidan yang berjaga.</span></p></div>
            </div>
        </div>
        @foreach ($spaGroups as $key => $group)
            <div class="treats" @if ($spaGroups->count() > 1) role="tabpanel" aria-labelledby="tab-spa-{{ $key }}" @endif id="spa-{{ $key }}" @if ($key !== $firstSpa) hidden @endif>
                @foreach ($group['items'] as $item)
                    <article class="treat">
                        <x-landing.photo class="thumb sm" :src="\App\Support\Media::url($item->image)" :scene="\App\Support\LandingVisuals::scene($item->name, $group['scene'])" :alt="$item->name" />
                        <div class="top">
                            <div>
                                <h3>{{ $item->name }}</h3>
                                @if ($item->audience)<p class="for">{{ $item->audience }}</p>@endif
                            </div>
                            @if ($item->duration_minutes)<span class="dur num">{{ $item->duration_minutes }} menit</span>@endif
                        </div>
                        @if ($item->description)<p>{{ $item->description }}</p>@endif
                        <div class="care-foot">
                            <span class="price"><small>Harga</small><b>{{ $item->price_label ?? 'Tanyakan' }}</b></span>
                            <a href="{{ $wa('Halo Kak, saya ingin bertanya tentang ' . $item->name . '.') }}" class="ask" target="_blank" rel="noopener">Tanya <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endforeach
    </div>
</section>
@endif
