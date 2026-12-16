<section class="section wash" id="jadwal">
    <div class="wrap">
        <div class="sec-head">
            <div>
                <h2 class="h2">Kapan dokter kandungan hadir?</h2>
                <p class="sub">Bidan praktik setiap hari. Dokter kandungan datang pada tanggal bertanda untuk USG dan pemeriksaan kehamilan. Ketuk tanggal untuk melihat detailnya.</p>
            </div>
        </div>
        <div class="cal-grid">
            <div class="cal">
                <div class="cal-head">
                    <button type="button" class="cal-nav" id="calPrev" aria-label="Bulan sebelumnya"><svg class="i" aria-hidden="true"><use href="#i-left"/></svg></button>
                    <b id="calTitle" aria-live="polite"></b>
                    <button type="button" class="cal-nav" id="calNext" aria-label="Bulan berikutnya"><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></button>
                </div>
                <div class="dow" aria-hidden="true"><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span></div>
                <div class="days" id="calDays">
                    <noscript><p class="empty">Aktifkan JavaScript untuk melihat kalender kunjungan dokter, atau tanyakan jadwalnya lewat WhatsApp.</p></noscript>
                </div>
                <div class="legend"><span><i style="background:var(--teal)"></i>Dokter kandungan hadir</span><span><i style="border:1.5px solid var(--orange)"></i>Hari ini</span><span><i style="background:var(--orange)"></i>Dipilih</span></div>
            </div>
            <aside class="day-panel" aria-live="polite">
                <h3 id="pTitle">Jadwal praktik</h3>
                <p class="meta" id="pMeta">Praktik bidan buka {{ $hoursRange }}</p>
                <div id="pDoc"></div>
                <p class="panel-label">Tim yang berjaga</p>
                <div class="staff" id="pStaff"></div>
                <a class="btn btn-teal-line btn-sm" id="pAsk" href="{{ $wa('Halo Kak, saya ingin bertanya tentang jadwal praktik.') }}" target="_blank" rel="noopener"><svg class="i" aria-hidden="true"><use href="#i-wa"/></svg>Tanya jadwal tanggal ini</a>
            </aside>
        </div>
    </div>
</section>
