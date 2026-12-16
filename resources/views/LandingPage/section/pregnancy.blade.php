@php
    $usgItems = $treatments->get('usg', collect());
    $otherServices = $services
        ->reject(fn ($service) => preg_match('/kehamilan|kandungan|usg/i', $service->title))
        ->unique(fn ($service) => mb_strtolower($service->title))
        ->values();
@endphp

<section class="section" id="kehamilan">
    <div class="wrap">
        <div class="sec-head">
            <div>
                <h2 class="h2">Didampingi bidan sejak awal kehamilan</h2>
                <p class="sub">Bunda tidak perlu berpindah tempat. Konsultasi, pemantauan rutin, dan USG bersama dokter kandungan ada di satu praktik, dengan catatan yang tersambung dari kunjungan ke kunjungan.</p>
            </div>
        </div>
        <div class="care-grid">
            <article class="care">
                <span class="ico">@include('LandingPage.partials.icon', ['name' => 'pregnant', 'filled' => true])</span>
                <div><h3>Konsultasi kehamilan</h3><p class="who">Bersama bidan · setiap hari</p></div>
                <p>Ruang untuk bertanya tanpa terburu-buru: mual di trimester pertama, pola makan, keluhan pegal, sampai persiapan persalinan.</p>
                <ul class="checks">
                    <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Penjelasan dengan bahasa yang mudah dipahami</li>
                    <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Bisa didampingi suami atau keluarga</li>
                </ul>
                <div class="care-foot">
                    <span class="price"><small>Tanpa janji</small><b>Datang langsung</b></span>
                    <a href="{{ $wa('Halo Kak, saya ingin konsultasi kehamilan.') }}" class="ask" target="_blank" rel="noopener">Tanya <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                </div>
            </article>
            <article class="care">
                <span class="ico">@include('LandingPage.partials.icon', ['name' => 'heartbeat', 'filled' => true])</span>
                <div><h3>Pemantauan kehamilan rutin</h3><p class="who">Bersama bidan · setiap trimester</p></div>
                <p>Pemeriksaan berkala agar perkembangan Bunda dan janin terpantau, dan hasilnya dicatat di buku KIA sehingga mudah dilihat kembali.</p>
                <ul class="checks">
                    <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Tekanan darah, berat badan, dan lingkar lengan</li>
                    <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Tinggi rahim dan detak jantung janin</li>
                    <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>Edukasi gizi dan tanda bahaya kehamilan</li>
                </ul>
                <div class="care-foot">
                    <span class="price"><small>Jadwal</small><b>Setiap hari praktik</b></span>
                    <a href="{{ $wa('Halo Kak, saya ingin bertanya tentang pemeriksaan kehamilan rutin.') }}" class="ask" target="_blank" rel="noopener">Tanya <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                </div>
            </article>
            <article class="care">
                <span class="ico">@include('LandingPage.partials.icon', ['name' => 'usg', 'filled' => true])</span>
                <div><h3>USG bersama dokter kandungan</h3><p class="who">Dokter kandungan mitra · sesuai kalender</p></div>
                <p>Lihat posisi, pertumbuhan, dan perkiraan berat janin bersama dokter kandungan yang datang ke praktik kami. Cek tanggalnya di kalender.</p>
                @if ($usgItems->isNotEmpty())
                    <ul class="checks">
                        @foreach ($usgItems as $usg)
                            <li><svg class="i" aria-hidden="true"><use href="#i-check"/></svg>{{ $usg->name }}@if ($usg->price_label)<span class="price-row num">{{ $usg->price_label }}</span>@endif</li>
                        @endforeach
                    </ul>
                @endif
                <div class="care-foot">
                    <span class="price"><small>Jadwal</small><b>Lihat kalender</b></span>
                    <a href="#jadwal" class="ask">Lihat jadwal <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
                </div>
            </article>
        </div>
        @if ($otherServices->isNotEmpty())
            <div class="also">
                <h3>Layanan bidan lainnya</h3>
                <ul>
                    @foreach ($otherServices as $service)
                        <li title="{{ $service->description }}">@include('LandingPage.partials.icon', ['name' => \App\Support\LandingVisuals::icon($service->title)]){{ $service->title }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</section>
