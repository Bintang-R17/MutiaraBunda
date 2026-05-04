<section id="home" class="pt-32 pb-20 md:pt-40 md:pb-28 overflow-hidden bg-clinic-sand">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        @if($heroSection)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-8 items-center">
            
            <div class="order-2 md:order-1 space-y-8 z-10">
                @if($heroSection->badge_1_text)
                <div class="inline-flex items-center space-x-2 bg-clinic-teal/10 px-4 py-2 rounded-full border border-clinic-teal/20">
                    <span class="w-2 h-2 rounded-full bg-clinic-orange animate-pulse"></span>
                    <span class="text-xs font-semibold uppercase tracking-widest text-clinic-tealDark">{{ $heroSection->badge_1_text }}</span>
                </div>
                @endif
                
                <h1 class="font-serif text-4xl md:text-5xl lg:text-6xl font-bold text-clinic-charcoal leading-tight">
                    {{ $heroSection->title }} 
                    @if($heroSection->highlighted_text)
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-clinic-teal to-clinic-tealDark italic font-normal">
                        {{ $heroSection->highlighted_text }}
                    </span>
                    @endif
                </h1>
                
                <p class="text-slate-600 text-lg md:text-xl leading-relaxed max-w-lg font-light">
                    {{ $heroSection->description }}
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    <a href="{{ $heroSection->primary_button_link ?? '#kontak' }}" class="inline-flex justify-center items-center px-8 py-3.5 border border-transparent text-base font-medium rounded-full text-white bg-clinic-teal hover:bg-clinic-tealDark shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        {{ $heroSection->primary_button_text ?? 'Jadwalkan Kunjungan' }}
                    </a>
                    @if($heroSection->secondary_button_link)
                    <a href="{{ $heroSection->secondary_button_link }}" class="inline-flex justify-center items-center px-8 py-3.5 border-2 border-clinic-teal text-clinic-teal bg-transparent hover:bg-clinic-50 text-base font-medium rounded-full transition-colors duration-300">
                        {{ $heroSection->secondary_button_text }}
                    </a>
                    @endif
                </div>
                
                @if($heroSection->doctors_count)
                <div class="pt-8 flex items-center gap-4 border-t border-slate-200 mt-8">
                    <div class="flex -space-x-3">
                        <div class="w-10 h-10 rounded-full border-2 border-clinic-sand bg-slate-200 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1594824436951-7f12a321c834?w=100&h=100&fit=crop" alt="Dokter 1" class="w-full h-full object-cover">
                        </div>
                        <div class="w-10 h-10 rounded-full border-2 border-clinic-sand bg-slate-200 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=100&h=100&fit=crop" alt="Dokter 2" class="w-full h-full object-cover">
                        </div>
                        <div class="w-10 h-10 rounded-full border-2 border-clinic-sand bg-clinic-100 flex items-center justify-center text-clinic-tealDark font-bold text-sm">
                            +{{ $heroSection->doctors_count }}
                        </div>
                    </div>
                    <p class="text-sm text-slate-500"><strong class="text-clinic-charcoal font-semibold">Bidan & Dokter</strong> Siap Membantu Anda</p>
                </div>
                @endif
            </div>
            
            <div class="order-1 md:order-2 relative z-0">
                <div class="relative rounded-[2rem] overflow-hidden shadow-2xl border-8 border-white aspect-[4/5] md:aspect-auto md:h-[600px] w-full bg-slate-200">
                    @if($heroSection->hero_image)
                        <img src="{{ asset('storage/' . $heroSection->hero_image) }}" alt="Klinik Mutiara Bunda" class="absolute inset-0 w-full h-full object-cover">
                    @else
                        <!-- Authentic looking placeholder photo of a smiling professional in a clinic -->
                        <img src="https://images.unsplash.com/photo-1582750433449-348f95c80879?q=80&w=1974&auto=format&fit=crop" alt="Pelayanan Klinik" class="absolute inset-0 w-full h-full object-cover">
                    @endif
                    
                    <!-- Orange accent badge indicating 24/7 or priority -->
                    <div class="absolute bottom-6 left-6 right-6 backdrop-blur-md bg-white/95 p-4 rounded-2xl shadow-lg border border-slate-100 flex gap-4 items-center">
                        <div class="bg-clinic-orange/10 p-3 rounded-full text-clinic-orange shrink-0">
                            <i class="fas fa-heartbeat text-xl"></i>
                        </div>
                        <div>
                            <p class="font-bold text-clinic-charcoal leading-none mb-1">Siaga 24 Jam</p>
                            <p class="text-xs text-slate-500 leading-tight">Khusus Persalinan & UGD</p>
                        </div>
                    </div>
                </div>
                <!-- Background decorative dot pattern -->
                <div class="absolute -z-10 -bottom-6 -right-6 w-32 h-32 text-clinic-teal/20" style="background-image: radial-gradient(currentColor 2px, transparent 2px); background-size: 16px 16px;"></div>
            </div>
            
        </div>
        @else
        <div class="text-center py-20">
            <h1 class="text-4xl font-serif text-clinic-charcoal">Konten Hero Belum Diatur</h1>
            <p class="text-slate-500 mt-4">Silakan atur di panel admin.</p>
        </div>
        @endif
    </div>
</section>