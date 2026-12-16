@php
    $yogaItems = $treatments->get('yoga', collect());
    $yogaSchedule = $yogaItems->pluck('schedule')->filter()->first();
    $yogaAudience = $yogaItems->pluck('audience')->filter()->first();
    $yogaPhoto = $yogaItems->map(fn ($item) => \App\Support\Media::url($item->image))->filter()->first();
@endphp

@if ($yogaItems->isNotEmpty())
<section class="section wash" id="yoga">
    <div class="wrap">
        <div class="yoga">
            <x-landing.photo class="yoga-photo" :src="$yogaPhoto" scene="yoga" alt="Kelas yoga ibu hamil" />
            <div>
                <span class="yico">@include('LandingPage.partials.icon', ['name' => 'yoga', 'filled' => true])</span>
                <h2 class="h2">Kelas Yoga Ibu Hamil</h2>
                <p class="sub">Gerakan lembut dan latihan napas dalam kelompok kecil, dipandu di ruang praktik. Selain menyiapkan tubuh, kelas ini jadi tempat bertemu ibu hamil lain yang sedang menjalani fase yang sama.</p>
                <ul class="checks">
                    <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Latihan napas untuk persiapan persalinan</li>
                    <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Membantu meredakan pegal dan menjaga kelenturan</li>
                    <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Bunda berkonsultasi dulu dengan bidan sebelum ikut kelas</li>
                </ul>
            </div>
            <div class="y-card">
                <h3>Info kelas</h3>
                @if ($yogaSchedule)<div class="y-row"><span>Jadwal</span><b>{{ $yogaSchedule }}</b></div>@endif
                @if ($yogaAudience)<div class="y-row"><span>Peserta</span><b>{{ $yogaAudience }}</b></div>@endif
                @foreach ($yogaItems as $item)
                    <div class="y-row"><span>{{ $item->name }}</span><b>{{ $item->price_label ?? 'Tanyakan' }}</b></div>
                @endforeach
                <a href="{{ $wa('Halo Kak, saya ingin bertanya tentang Kelas Yoga Ibu Hamil.') }}" class="btn btn-orange" target="_blank" rel="noopener"><svg class="i" aria-hidden="true"><use href="#i-wa"/></svg>Tanya kelas yoga</a>
            </div>
        </div>
    </div>
</section>
@endif
