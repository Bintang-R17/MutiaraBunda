<section id="testimonial" class="py-24 bg-white border-t border-slate-100 overflow-hidden relative">
    <!-- Decorative background elements -->
    <div class="absolute top-0 right-0 w-1/3 h-full bg-clinic-sand/50 -skew-x-12 transform origin-top hidden lg:block border-l border-slate-100"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        
        <div class="flex flex-col lg:flex-row gap-12 lg:gap-24 items-center">
            
            <div class="w-full lg:w-1/3">
                <span class="text-clinic-orange font-bold tracking-widest uppercase text-sm">Testimoni</span>
                <h2 class="font-serif text-3xl md:text-4xl lg:text-5xl font-bold text-clinic-charcoal mt-4 mb-6 leading-tight">
                    Mendengar Dari<br><span class="italic font-light text-clinic-teal">Pasien Kami</span>
                </h2>
                <div class="w-16 h-1 bg-clinic-teal rounded-full mb-6"></div>
                <p class="text-slate-600 font-light mb-8 text-lg">
                    Kepercayaan setiap pasien adalah pencapaian terbesar bagi kami. Lihatlah pengalaman nyata ibu-ibu yang mempercayakan momen kelahiran mereka di Mutiara Bunda.
                </p>
                <!-- Decorative element -->
                <div class="text-5xl font-serif text-clinic-100">"</div>
            </div>
            
            <div class="w-full lg:w-2/3">
                @if($testimonials && $testimonials->count() > 0)
                <!-- Custom elegant grid configuration -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($testimonials->take(4) as $index => $testimonial)
                    <div class="bg-white p-8 rounded-2xl border border-slate-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-xl hover:border-clinic-teal/20 transition-all duration-300 {{ $index % 2 != 0 ? 'md:mt-12' : '' }}">
                        <div class="flex text-clinic-orange text-xs mb-5">
                            @for($i=1; $i<=5; $i++)
                                <i class="{{ $i <= $testimonial->rating ? 'fas' : 'far' }} fa-star mr-1"></i>
                            @endfor
                        </div>
                        <p class="font-serif text-clinic-charcoal text-lg mb-8 leading-relaxed italic">
                            "{{ $testimonial->review }}"
                        </p>
                        <div class="flex items-center gap-4 mt-auto">
                            <!-- Avatar using initials -->
                            <div class="w-12 h-12 rounded-full bg-clinic-sand border border-clinic-teal/20 text-clinic-tealDark flex items-center justify-center font-bold text-lg font-serif">
                                {{ strtoupper(substr($testimonial->name, 0, 1)) }}
                            </div>
                            <div>
                                <h4 class="font-bold text-clinic-charcoal text-sm tracking-wide">{{ $testimonial->name }}</h4>
                                <span class="text-xs text-slate-500 font-medium">Pasien Klinik</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="flex items-center justify-center h-full min-h-[300px] bg-slate-50 rounded-3xl border border-dashed border-slate-300">
                    <p class="text-slate-500 font-light">Kisah pasien akan ditampilkan di sini.</p>
                </div>
                @endif
            </div>
            
        </div>
        
    </div>
</section>
