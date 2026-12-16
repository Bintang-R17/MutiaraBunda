@if ($faqs->isNotEmpty())
<section class="section wash" id="faq">
    <div class="wrap faq-grid">
        <div>
            <h2 class="h2">Pertanyaan yang sering diajukan</h2>
            <p class="sub">Belum menemukan jawabannya? Tanyakan langsung lewat WhatsApp.</p>
        </div>
        <div class="faq">
            @foreach ($faqs as $faq)
                <details @if ($loop->first) open @endif>
                    <summary>{{ $faq->question }}<svg class="i" aria-hidden="true"><use href="#i-plus"/></svg></summary>
                    <p class="ans">{!! nl2br(e($faq->answer)) !!}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
@endif
