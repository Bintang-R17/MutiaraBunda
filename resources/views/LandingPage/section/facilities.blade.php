<section id="fasilitas" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6">
            <div class="max-w-2xl">
                <span class="text-clinic-orange font-bold tracking-widest uppercase text-sm">Fasilitas Kami</span>
                <h2 class="font-serif text-3xl md:text-4xl lg:text-5xl font-bold text-clinic-charcoal mt-4 mb-4">
                    Kenyamanan Berstandar Tinggi
                </h2>
                <div class="w-20 h-1 bg-clinic-teal rounded-full mb-6"></div>
                <p class="text-slate-600 text-lg font-light leading-relaxed">
                    Lingkungan yang bersih, tenang, dan tertata rapi dirancang khusus untuk mengurangi kecemasan dan memberikan ketenangan batin bagi keluarga Anda.
                </p>
            </div>
            <div class="hidden md:block">
                <a href="#kontak" class="inline-flex items-center text-clinic-teal font-medium hover:text-clinic-orange transition-colors">
                    Lihat Peta Lokasi <i class="fas fa-map-marker-alt ml-2"></i>
                </a>
            </div>
        </div>

        @if($facilities && $facilities->count() > 0)
        <!-- Modern clean grid for facilities -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($facilities as $index => $facility)
                <div class="group relative aspect-square rounded-2xl overflow-hidden bg-slate-100">
                    <img src="{{ $facility->image ? asset('storage/' . $facility->image) : 'https://images.unsplash.com/photo-1516574187841-cb9cc2ca948b?q=80&w=2070&auto=format&fit=crop' }}" 
                         alt="{{ $facility->name }}" 
                         class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-in-out">
                    
                    <!-- Gradient overlay from bottom -->
                    <div class="absolute inset-0 bg-gradient-to-t from-clinic-charcoal/90 via-clinic-charcoal/20 to-transparent opacity-80"></div>
                    
                    <div class="absolute bottom-0 left-0 right-0 p-6 lg:p-8">
                        <h3 class="font-serif text-2xl font-bold text-white mb-2">{{ $facility->name }}</h3>
                        <p class="text-white/90 text-sm font-light leading-relaxed opacity-0 group-hover:opacity-100 transition-opacity duration-300 transform translate-y-4 group-hover:translate-y-0">
                            {{ $facility->description }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-16 bg-clinic-sand/50 rounded-2xl">
            <p class="text-slate-500">Galeri fasilitas belum tersedia.</p>
        </div>
        @endif
        
    </div>
</section>