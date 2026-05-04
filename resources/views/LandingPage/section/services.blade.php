<section id="layanan" class="py-24 bg-white relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
            <span class="text-clinic-orange font-bold tracking-widest uppercase text-sm">Fokus Kami</span>
            <h2 class="font-serif text-3xl md:text-4xl lg:text-5xl font-bold text-clinic-charcoal">
                Layanan Kesehatan Kebidanan
            </h2>
            <div class="w-24 h-1 bg-clinic-teal mx-auto rounded-full mt-6 mb-6"></div>
            <p class="text-slate-600 text-lg font-light leading-relaxed">
                Menyediakan perawatan medis yang aman, nyaman, dan personal sejak masa program kehamilan hingga pemulihan pasca persalinan.
            </p>
        </div>

        @if($services && $services->count() > 0)
        <div class="flex flex-wrap justify-center gap-6 lg:gap-8">
            @foreach($services as $service)
            <div class="group w-full md:w-[calc(50%-0.75rem)] lg:w-[calc(33.333%-1.35rem)] bg-clinic-sand/30 rounded-2xl p-8 border border-slate-200 hover:border-clinic-teal/40 hover:bg-white hover:shadow-xl transition-all duration-300 relative overflow-hidden flex flex-col">
                <div class="absolute top-0 right-0 w-24 h-24 bg-clinic-teal/5 rounded-bl-full -z-10 group-hover:scale-150 transition-transform duration-500"></div>
                
                <div class="w-14 h-14 bg-clinic-50 rounded-xl flex items-center justify-center text-clinic-teal text-2xl mb-6 group-hover:bg-clinic-teal group-hover:text-white transition-colors duration-300 shadow-sm border border-clinic-teal/10">
                    <i class="{{ $service->icon }}"></i>
                </div>
                
                <h3 class="font-serif text-xl font-bold text-clinic-charcoal mb-3">{{ $service->title }}</h3>
                
                <p class="text-slate-600 font-light leading-relaxed mb-6 text-sm">
                    {{ $service->description }}
                </p>
                
                <a href="#kontak" class="inline-flex items-center text-sm font-semibold text-clinic-teal group-hover:text-clinic-orange transition-colors mt-auto">
                    Pelajari Lebih Lanjut <i class="fas fa-arrow-right ml-2 text-xs transition-transform group-hover:translate-x-1"></i>
                </a>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-12 bg-slate-50 rounded-2xl border border-slate-100">
            <p class="text-slate-500">Belum ada layanan yang aktif ditambahkan.</p>
        </div>
        @endif
        
    </div>
</section>