@php
    $fallbackTeams = [
        ['name' => 'Bidan Andini', 'speciality' => 'Kebidanan & Kehamilan', 'experience' => '12 tahun', 'description' => 'Mendampingi pemeriksaan kehamilan dan persalinan dengan pendekatan yang kalem dan informatif.', 'education' => 'S1 Kebidanan', 'schedule' => 'Senin - Jumat, 08.00 - 16.00', 'photo' => null],
        ['name' => 'dr. Raka Mahendra', 'speciality' => 'Kesehatan Anak', 'experience' => '10 tahun', 'description' => 'Fokus pada tumbuh kembang, imunisasi, dan konsultasi kesehatan anak usia dini.', 'education' => 'S1 Kedokteran', 'schedule' => 'Selasa - Sabtu, 09.00 - 17.00', 'photo' => null],
        ['name' => 'Bidan Kartika', 'speciality' => 'Persalinan & Pasca Persalinan', 'experience' => '9 tahun', 'description' => 'Menemani masa pemulihan ibu dan bayi, termasuk edukasi menyusui dan perawatan bayi baru lahir.', 'education' => 'D4 Kebidanan', 'schedule' => 'Senin - Kamis, 10.00 - 18.00', 'photo' => null],
        ['name' => 'Ns. Wulan Pratiwi', 'speciality' => 'Keperawatan Umum', 'experience' => '7 tahun', 'description' => 'Melayani pemeriksaan tanda vital, tindakan dasar, dan koordinasi rujukan bila diperlukan.', 'education' => 'S1 Keperawatan', 'schedule' => 'Jumat - Minggu, 08.00 - 16.00', 'photo' => null],
    ];

    $teamItems = ($teams ?? collect())->isNotEmpty()
        ? $teams
        : collect($fallbackTeams)->map(fn ($item) => (object) $item);
@endphp

<section id="tim" class="book-section">
    <div class="book-wrap">
        <div class="grid gap-8 lg:grid-cols-12 lg:gap-14">
            <div class="lg:col-span-5">
                <h2 class="book-title-sm">Wajah di balik setiap layanan.</h2>
                <p class="book-lede mt-5">
                    Bidan, dokter, dan perawat yang hadir bukan hanya untuk memeriksa, tetapi untuk mendengarkan dan menemani Anda sampai merasa siap.
                </p>
            </div>

            <div class="lg:col-span-7">
                <div class="book-list">
                    @foreach ($teamItems as $team)
                        @php
                            $speciality = $team->speciality ?? $team->specialization ?? 'Tim medis';
                            $teamSchedule = ($team->schedule_summary ?? null) ?: ($team->schedule ?? null);
                            $teamPhoto = $team->photo ? 'storage/' . $team->photo : null;
                            $hasTeamPhoto = $teamPhoto && file_exists(public_path($teamPhoto));
                        @endphp

                        <article class="book-row grid-cols-[auto_1fr]">
                            @if ($hasTeamPhoto)
                                <img src="{{ asset($teamPhoto) }}" alt="{{ $team->name }}" class="book-rule h-20 w-16 border object-cover" loading="lazy">
                            @else
                                <span class="book-avatar h-20 w-16 text-lg" aria-hidden="true">
                                    {{ strtoupper(mb_substr((string) $team->name, 0, 1)) }}
                                </span>
                            @endif

                            <div>
                                <h3 class="book-row-title">{{ $team->name }}</h3>
                                <p class="book-label-leaf mt-2">{{ $speciality }}</p>
                                <p class="book-row-copy">
                                    {{ $team->description ?? 'Berpengalaman dalam pelayanan kesehatan ibu dan keluarga.' }}
                                </p>

                                <div class="mt-4 flex flex-wrap gap-x-5 gap-y-1 text-xs text-muted">
                                    <span>{{ $team->experience ?? $team->experience_years ?? 'Berpengalaman' }}</span>
                                    @if ($team->education)
                                        <span>{{ $team->education }}</span>
                                    @endif
                                    @if ($teamSchedule && $teamSchedule !== '-')
                                        <span>{{ $teamSchedule }}</span>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
