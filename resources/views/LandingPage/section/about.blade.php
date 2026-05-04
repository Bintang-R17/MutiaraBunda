<section id="tentang" class="py-24 bg-clinic-sand overflow-hidden relative border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($aboutSection)
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            
            <div class="relative order-2 lg:order-1">
                <!-- Minimal image arrangement -->
                <div class="relative rounded-[2rem] overflow-hidden aspect-[4/3] bg-slate-200 shadow-lg">
                    <!-- Use an authentic mother/baby or clinic interior placeholder -->
                    <img src="https://images.unsplash.com/photo-1584515933487-779824d29309?q=80&w=2070&auto=format&fit=crop" alt="Tentang Klinik" class="w-full h-full object-cover">
                </div>
                <!-- Floating element to break the grid -->
                <div class="absolute -bottom-6 -right-6 lg:-right-12 bg-white text-clinic-charcoal p-8 rounded-2xl shadow-xl w-72 hidden md:block border-l-4 border-clinic-orange">
                    <i class="fas fa-quote-left text-3xl text-clinic-teal/20 mb-3 block"></i>
                    <p class="font-serif text-lg font-medium leading-snug">"Setiap kelahiran adalah keajaiban. Kami memastikan perjalanan tersebut senyaman mungkin."</p>
                </div>
            </div>
            
            <div class="space-y-8 lg:pl-8 order-1 lg:order-2">
                <span class="text-clinic-orange font-bold tracking-widest uppercase text-sm">Cerita Kami</span>
                <h2 class="font-serif text-3xl md:text-4xl lg:text-5xl font-bold text-clinic-charcoal leading-tight">
                    {{ $aboutSection->title ?? 'Dedikasi Penuh Untuk Kesehatan Ibu & Anak' }}
                </h2>
                
                <div class="prose prose-slate max-w-none text-slate-600 font-light leading-relaxed">
                    <p>{{ $aboutSection->description }}</p>
                </div>
                
                <div class="grid sm:grid-cols-2 gap-8 pt-8 border-t border-slate-200/60">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                        <div class="flex items-center gap-3 mb-3 text-clinic-tealDark">
                            <div class="bg-clinic-50 p-2 rounded-lg"><i class="fas fa-eye text-lg"></i></div>
                            <h4 class="font-bold uppercase tracking-wider text-sm">Visi</h4>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed font-light">{{ $aboutSection->vision ?? 'Menjadi klinik ibu dan anak yang terpercaya dengan layanan kebidanan yang aman, nyaman, dan berfokus pada keluarga.' }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                        <div class="flex items-center gap-3 mb-3 text-clinic-tealDark">
                            <div class="bg-clinic-50 p-2 rounded-lg"><i class="fas fa-bullseye text-lg"></i></div>
                            <h4 class="font-bold uppercase tracking-wider text-sm">Misi</h4>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed font-light">{{ $aboutSection->mission ?? 'Memberikan pelayanan profesional, fasilitas yang bersih dan modern, serta pendampingan kesehatan ibu dan anak secara menyeluruh.' }}</p>
                    </div>
                </div>
            </div>
            
        </div>
        @endif
    </div>
</section>