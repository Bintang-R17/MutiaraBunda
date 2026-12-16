@if ($teams->isNotEmpty())
<section class="section" id="tim">
    <div class="wrap">
        <div class="sec-head">
            <div>
                <h2 class="h2">Tim yang menemani Bunda</h2>
                <p class="sub">Bidan dan tenaga kesehatan yang berjaga setiap hari, serta dokter kandungan mitra yang datang setiap bulan.</p>
            </div>
            <a href="#jadwal" class="more">Lihat kalender <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>
        </div>
        <div class="docs">
            @foreach ($teams as $member)
                @php
                    $scheduleLabel = $teamSchedules[$member->id]['label'] ?? '';
                    $info = collect([$member->education, $member->experience])->filter()->implode(' · ');
                @endphp
                <article class="dcard">
                    <x-landing.photo class="dphoto" :src="\App\Support\Media::url($member->photo)" :portrait="true" :alt="$member->name" />
                    <div class="body">
                        <h3>{{ $member->name }}</h3>
                        @if ($member->speciality)<span class="spec">{{ $member->speciality }}</span>@endif
                        @if ($info)<span class="info">{{ $info }}</span>@endif
                        @if ($scheduleLabel)<span class="sch">{{ $scheduleLabel }}</span>@endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif
