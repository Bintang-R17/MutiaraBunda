@php
    $address = $contactSection?->address ?: $siteSetting?->address;
    $phone = $contactSection?->phone ?: $siteSetting?->phone;
    $email = $contactSection?->email ?: $siteSetting?->email;
    $hoursText = $contactSection?->operating_hours ?: null;
    $buildingPhoto = \App\Support\Media::url($siteSetting?->building_photo);

    // Hanya terima embed Google Maps: URL langsung atau src dari kode <iframe>.
    $embed = trim((string) $siteSetting?->google_maps_embed);
    if (preg_match('/src=["\']([^"\']+)["\']/i', $embed, $match)) {
        $embed = html_entity_decode($match[1]);
    }
    $mapSrc = preg_match('#^https://(www\.)?google\.[a-z.]+/maps/embed\?#i', $embed) ? $embed : null;
    $mapLink = $siteSetting?->google_maps_url ?: ($address ? 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($address) : null);
@endphp

<section class="section" id="kontak">
    <div class="wrap">
        <div class="sec-head">
            <div>
                <h2 class="h2">{{ $contactSection?->title ?: 'Datang langsung ke praktik' }}</h2>
                <p class="sub">{{ $contactSection?->description ?: 'Tidak perlu janji. Kalau ingin bertanya dulu, tim kami siap membalas lewat WhatsApp.' }}</p>
            </div>
        </div>
        <div class="contact">
            <div class="c-card">
                @if ($address)
                    <div class="c-row"><span class="ic"><svg class="i" aria-hidden="true"><use href="#i-pin"/></svg></span><div><small>Alamat</small>{{ $address }}</div></div>
                @endif
                @if ($hoursText)
                    <div class="c-row"><span class="ic"><svg class="i" aria-hidden="true"><use href="#i-clock"/></svg></span><div><small>Jam praktik bidan</small><span class="num">{{ $openingHours['label'] ?: $hoursText }}</span></div></div>
                @endif
                @if ($phone)
                    <div class="c-row"><span class="ic"><svg class="i" aria-hidden="true"><use href="#i-phone"/></svg></span><div><small>Telepon</small><a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}" class="num">{{ $phone }}</a></div></div>
                @endif
                @if ($email)
                    <div class="c-row"><span class="ic"><svg class="i" aria-hidden="true"><use href="#i-mail"/></svg></span><div><small>Email</small><a href="mailto:{{ $email }}">{{ $email }}</a></div></div>
                @endif
                <a href="{{ $wa('Halo Kak, saya ingin bertanya.') }}" class="btn btn-orange" target="_blank" rel="noopener"><svg class="i" aria-hidden="true"><use href="#i-wa"/></svg>Tanya via WhatsApp</a>
            </div>
            <div class="c-media">
                <x-landing.photo class="c-photo" :src="$buildingPhoto" scene="building" :alt="'Tampak depan ' . $siteName" />
                <div class="map">
                    @if ($mapSrc)
                        <iframe src="{{ $mapSrc }}" title="Peta lokasi {{ $siteName }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                    @else
                        <svg class="streets" viewBox="0 0 600 400" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                            <path d="M-20 130 L620 100 M-20 290 L620 320 M180 -20 L150 420 M430 -20 L460 420" stroke="#FFFFFF" stroke-width="18" fill="none"/>
                            <path d="M-20 210 C 150 190, 300 250, 620 220" stroke="#FFFFFF" stroke-width="10" fill="none"/>
                            <rect x="200" y="140" width="70" height="50" rx="6" fill="#D3EDE8"/><rect x="320" y="240" width="90" height="40" rx="6" fill="#D3EDE8"/><rect x="40" y="150" width="80" height="40" rx="6" fill="#D3EDE8"/>
                        </svg>
                        <span class="pin"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-pin"/></svg></span>
                        @if ($mapLink)
                            <a class="label" href="{{ $mapLink }}" target="_blank" rel="noopener">Buka lokasi di Google Maps</a>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
