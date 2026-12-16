// Landing page: kalender kunjungan dokter, tab spa, galeri, testimoni, menu seluler.
const DAYS = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
const MONTHS = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const $ = (id) => document.getElementById(id);

const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (ch) => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
}[ch]));

const readData = () => {
    try {
        return JSON.parse($('landing-data')?.textContent || '{}');
    } catch {
        return {};
    }
};

const data = readData();
const waLink = (text) => (data.whatsapp ? `https://wa.me/${data.whatsapp}?text=${encodeURIComponent(text)}` : '#kontak');
const has = (obj, key) => obj != null && Object.prototype.hasOwnProperty.call(obj, key);

// --- kalender kunjungan dokter -------------------------------------------
function initCalendar() {
    const calDays = $('calDays');
    if (!calDays) return;

    const dIdx = (d) => (d.getDay() + 6) % 7;
    const iso = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
    const sameDay = (a, b) => iso(a) === iso(b);
    const fmt = (d) => `${DAYS[dIdx(d)]}, ${d.getDate()} ${MONTHS[d.getMonth()]} ${d.getFullYear()}`;

    const visits = {};
    (data.visits || []).forEach((visit) => { (visits[visit.date] = visits[visit.date] || []).push(visit); });
    const team = data.team || [];
    const openDays = new Set(data.openDays || []);

    const today = new Date();
    today.setHours(0, 0, 0, 0);
    const minMonth = new Date(today.getFullYear(), today.getMonth(), 1);
    const maxMonth = new Date(today.getFullYear(), today.getMonth() + 1, 1);

    // tanggal kunjungan dokter terdekat dipilih lebih dulu
    const nextVisit = Object.keys(visits).sort().find((date) => date >= iso(today));
    const state = { selected: nextVisit ? new Date(`${nextVisit}T00:00:00`) : today, view: new Date(minMonth) };

    function renderCal() {
        const y = state.view.getFullYear();
        const m = state.view.getMonth();
        $('calTitle').textContent = `${MONTHS[m]} ${y}`;
        $('calPrev').disabled = state.view <= minMonth;
        $('calNext').disabled = state.view >= maxMonth;

        const first = new Date(y, m, 1);
        const count = new Date(y, m + 1, 0).getDate();
        let html = '<span class="d blank" aria-hidden="true"></span>'.repeat(dIdx(first));

        for (let n = 1; n <= count; n += 1) {
            const d = new Date(y, m, n);
            const past = d < today;
            const doc = Boolean(visits[iso(d)]);
            const cls = ['d', doc && 'doc-day', sameDay(d, today) && 'today'].filter(Boolean).join(' ');
            const label = `${fmt(d)}${doc ? ', dokter kandungan hadir' : ''}`;
            html += `<button type="button" class="${cls}" data-day="${n}" aria-pressed="${sameDay(d, state.selected)}" aria-label="${label}"${past ? ' disabled' : ''}><span class="n">${n}</span>${doc ? '<span class="doc-tag">Dokter</span>' : ''}</button>`;
        }

        calDays.innerHTML = html;
    }

    function renderPanel() {
        const d = state.selected;
        const day = dIdx(d);
        const dayVisits = visits[iso(d)] || [];
        const isOpen = openDays.size === 0 || openDays.has(day);
        const openHours = data.openHours?.[day];

        $('pTitle').textContent = fmt(d);
        $('pMeta').textContent = isOpen
            ? `Praktik bidan buka${openHours ? ` ${openHours}` : ''}`
            : 'Praktik bidan tutup pada hari ini';

        $('pDoc').innerHTML = dayVisits.map((visit) => {
            const photo = visit.photo
                ? `<figure class="ph doc-ph"><img src="${escapeHtml(visit.photo)}" alt=""></figure>`
                : '<figure class="ph doc-ph"><svg viewBox="0 0 400 400" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><use href="#s-portrait"/></svg></figure>';
            const detail = [visit.title, [visit.services, visit.hours].filter(Boolean).join(', ')].filter(Boolean).join(' · ');
            return `<div class="doc-visit">${photo}<div><b>${escapeHtml(visit.name)}</b>${detail ? `<span>${escapeHtml(detail)}</span>` : ''}<span>${escapeHtml(visit.note || 'Datang langsung, dilayani sesuai urutan kedatangan.')}</span></div></div>`;
        }).join('');

        const onDuty = isOpen ? team.filter((member) => has(member.hours, day)) : [];
        $('pStaff').innerHTML = onDuty.length
            ? onDuty.map((member) => {
                const avatar = member.photo ? `<img src="${escapeHtml(member.photo)}" alt="">` : escapeHtml(member.initial);
                const hours = member.hours[day] || '';
                return `<div class="staff-row"><span class="av">${avatar}</span><span><b>${escapeHtml(member.name)}</b><small>${escapeHtml(member.role || '')}</small></span><span class="hrs">${escapeHtml(hours)}</span></div>`;
            }).join('')
            : '<p class="empty">Belum ada jadwal tim untuk tanggal ini. Tanyakan lewat WhatsApp sebelum datang.</p>';

        $('pAsk').href = waLink(`Halo Kak, saya ingin bertanya tentang jadwal praktik pada ${fmt(d)}.`);
    }

    function render() {
        state.view = new Date(state.selected.getFullYear(), state.selected.getMonth(), 1);
        renderCal();
        renderPanel();
    }

    calDays.addEventListener('click', (event) => {
        const button = event.target.closest('button[data-day]');
        if (!button || button.disabled) return;
        state.selected = new Date(state.view.getFullYear(), state.view.getMonth(), Number(button.dataset.day));
        render();
    });
    $('calPrev').addEventListener('click', () => {
        state.view = new Date(state.view.getFullYear(), state.view.getMonth() - 1, 1);
        renderCal();
    });
    $('calNext').addEventListener('click', () => {
        state.view = new Date(state.view.getFullYear(), state.view.getMonth() + 1, 1);
        renderCal();
    });

    render();
}

// --- tab spa ---------------------------------------------------------------
function initTabs() {
    const tabs = [...document.querySelectorAll('.tab[role="tab"]')];
    if (!tabs.length) return;

    const pick = (tab) => tabs.forEach((t) => {
        const on = t === tab;
        const panel = $(t.getAttribute('aria-controls'));
        t.setAttribute('aria-selected', String(on));
        t.tabIndex = on ? 0 : -1;
        if (!panel) return;
        panel.hidden = !on;
        const photo = document.querySelector(`.spa-photo[data-tab="${panel.id}"]`);
        if (photo) photo.hidden = !on;
        if (on) {
            panel.classList.remove('fade');
            void panel.offsetWidth;
            panel.classList.add('fade');
        }
    });

    tabs.forEach((tab, i) => {
        tab.addEventListener('click', () => pick(tab));
        tab.addEventListener('keydown', (event) => {
            const step = event.key === 'ArrowRight' ? 1 : event.key === 'ArrowLeft' ? -1 : 0;
            if (!step) return;
            const next = tabs[(i + step + tabs.length) % tabs.length];
            pick(next);
            next.focus();
        });
    });
}

// --- galeri: saring kategori + lightbox ------------------------------------
function initGallery() {
    const grid = $('posts');
    if (!grid) return;

    const posts = [...grid.querySelectorAll('.post')];
    const filters = $('gFilters');
    let shown = posts;
    let at = 0;

    filters?.addEventListener('click', (event) => {
        const button = event.target.closest('.g-filter');
        if (!button) return;
        const cat = button.dataset.cat;
        filters.querySelectorAll('.g-filter').forEach((b) => b.setAttribute('aria-pressed', String(b === button)));
        shown = posts.filter((post) => !cat || post.dataset.cat === cat);
        posts.forEach((post) => {
            post.hidden = !shown.includes(post);
            // ukuran besar/lebar hanya untuk tampilan "Semua" supaya grid tetap rapat
            post.classList.remove('tall', 'wide');
            if (!cat && post.dataset.size) post.classList.add(post.dataset.size);
        });
    });

    const lb = $('lb');
    if (!lb) return;

    const show = (i) => {
        at = (i + shown.length) % shown.length;
        const post = shown[at];
        const visual = post.querySelector('.sc').cloneNode(true);
        visual.classList.remove('sc');
        $('lbImg').replaceChildren(visual);
        $('lbTitle').textContent = post.dataset.title;
        $('lbMeta').textContent = [post.dataset.meta, `${at + 1} dari ${shown.length}`].filter(Boolean).join(' · ');
    };

    grid.addEventListener('click', (event) => {
        const post = event.target.closest('.post');
        if (!post) return;
        show(shown.indexOf(post));
        if (typeof lb.showModal === 'function') lb.showModal();
        else lb.setAttribute('open', '');
    });
    $('lbPrev').addEventListener('click', () => show(at - 1));
    $('lbNext').addEventListener('click', () => show(at + 1));
    $('lbClose').addEventListener('click', () => lb.close());
    lb.addEventListener('click', (event) => { if (event.target === lb) lb.close(); });
    lb.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') show(at - 1);
        if (event.key === 'ArrowRight') show(at + 1);
    });
}

// --- header & menu seluler -------------------------------------------------
function initHeader() {
    const header = $('header');
    if (header) {
        const onScroll = () => header.classList.toggle('scrolled', window.scrollY > 8);
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    const menuBtn = $('menuBtn');
    const mnav = $('mnav');
    if (!menuBtn || !mnav) return;

    const setMenu = (open) => {
        mnav.classList.toggle('open', open);
        menuBtn.setAttribute('aria-expanded', String(open));
        menuBtn.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
    };
    menuBtn.addEventListener('click', () => setMenu(!mnav.classList.contains('open')));
    mnav.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => setMenu(false)));
    document.addEventListener('keydown', (event) => { if (event.key === 'Escape') setMenu(false); });
}

// --- carousel testimoni ----------------------------------------------------
function initCarousel() {
    const car = $('carousel');
    const prev = $('prev');
    const next = $('next');
    if (!car || !prev || !next || !car.firstElementChild) return;

    const step = () => car.firstElementChild.getBoundingClientRect().width + 18;
    const sync = () => {
        prev.disabled = car.scrollLeft < 4;
        next.disabled = car.scrollLeft + car.clientWidth > car.scrollWidth - 4;
    };
    prev.addEventListener('click', () => car.scrollBy({ left: -step(), behavior: reduceMotion ? 'auto' : 'smooth' }));
    next.addEventListener('click', () => car.scrollBy({ left: step(), behavior: reduceMotion ? 'auto' : 'smooth' }));
    car.addEventListener('scroll', sync, { passive: true });
    window.addEventListener('resize', sync);
    sync();
}

// --- bar WhatsApp di HP: muncul setelah tombol di hero terlewat ------------
function initMobileBar() {
    const bar = $('mbar');
    const heroWa = $('heroWa');
    if (!bar || !heroWa || !('IntersectionObserver' in window)) return;

    const observer = new IntersectionObserver(([entry]) => {
        bar.hidden = entry.isIntersecting || entry.boundingClientRect.top > 0;
    });
    observer.observe(heroWa);
}

initHeader();
initCalendar();
initTabs();
initGallery();
initCarousel();
initMobileBar();
