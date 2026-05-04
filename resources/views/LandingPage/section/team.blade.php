<section id="bidan" class="py-24 bg-clinic-sand">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
            <span class="text-clinic-orange font-bold tracking-widest uppercase text-sm">Tim Tenaga Medis</span>
            <h2 class="font-serif text-3xl md:text-4xl lg:text-5xl font-bold text-clinic-charcoal">
                Profesional & Berdedikasi
            </h2>
            <div class="w-24 h-1 bg-clinic-teal mx-auto rounded-full mt-6 mb-6"></div>
            <p class="text-slate-600 text-lg font-light leading-relaxed">
                Kesehatan Anda berada di tangan bidan dan perawat tersertifikasi yang berpengalaman melayani ribuan ibu dengan penuh kasih sayang.
            </p>
        </div>

        @if($teams && $teams->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($teams as $team)
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-shadow duration-300 border border-slate-100 flex flex-col h-full">
                <div class="aspect-[4/5] overflow-hidden relative bg-slate-100">
                    <img src="{{ $team->photo ? asset('storage/' . $team->photo) : 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=500&q=80' }}" 
                         alt="{{ $team->name }}" 
                         class="w-full h-full object-cover grayscale-[20%] hover:grayscale-0 transition-all duration-500">
                    <!-- Experience badge -->
                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm text-clinic-tealDark text-xs font-bold px-3 py-1.5 rounded-full shadow-sm flex items-center gap-1">
                        <i class="fas fa-medal text-clinic-orange"></i> {{ $team->experience_years }} Thn Pengalaman
                    </div>
                </div>
                
                <div class="p-6 flex-grow flex flex-col">
                    <h3 class="font-serif text-xl font-bold text-clinic-charcoal mb-1">{{ $team->name }}</h3>
                    <p class="text-clinic-orange text-sm font-medium mb-4 uppercase tracking-wider text-[11px]">{{ $team->specialization }}</p>
                    
                    <!-- Schedule -->
                    <div class="mt-auto pt-4 border-t border-slate-100 space-y-2">
                        @if($team->schedule_entries && count($team->schedule_entries) > 0)
                            @foreach($team->schedule_entries as $schedule)
                                <div class="flex justify-between items-center text-sm text-slate-500 gap-3">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <i class="far fa-calendar-alt text-clinic-teal"></i>
                                        <span class="truncate">{{ $schedule['day'] ?? ($schedule['label'] ?? '-') }}</span>
                                    </div>
                                    <span class="font-medium text-clinic-charcoal whitespace-nowrap">
                                        {{ !empty($schedule['start']) && !empty($schedule['end']) ? $schedule['start'] . ' - ' . $schedule['end'] : '-' }}
                                    </span>
                                </div>
                            @endforeach
                        @else
                            <div class="text-sm text-slate-400">Jadwal belum diatur</div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-12 bg-white rounded-2xl shadow-sm border border-slate-100">
            <p class="text-slate-500">Data tim medis belum ditambahkan.</p>
        </div>
        @endif
        
    </div>
</section>