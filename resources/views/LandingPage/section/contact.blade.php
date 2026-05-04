<section id="kontak" class="py-24 bg-clinic-tealDark text-white relative overflow-hidden">
    <!-- Decorative background circle -->
    <div class="absolute -top-64 -right-64 w-96 h-96 rounded-full bg-clinic-teal/50 blur-3xl lg:w-[40rem] lg:h-[40rem]"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
            
            <div>
                <span class="text-clinic-orange font-bold tracking-widest uppercase text-sm">Hubungi Kami</span>
                <h2 class="font-serif text-3xl md:text-4xl lg:text-5xl font-bold mt-4 mb-6 leading-tight">
                    Mari Bicarakan<br>Kebutuhan Anda
                </h2>
                <div class="w-16 h-1 bg-clinic-orange rounded-full mb-8"></div>
                <p class="text-clinic-50 font-light text-lg mb-12 max-w-lg leading-relaxed">
                    Jangan ragu untuk bertanya. Tim Mutiara Bunda siap memberikan informasi lengkap seputar layanan kebidanan dan fasilitas persalinan kami.
                </p>
                
                @if($contactSection)
                <div class="space-y-6">
                    <!-- Address -->
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center shrink-0">
                            <i class="fas fa-map-marker-alt text-clinic-orange text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg mb-1">Alamat Klinik</h4>
                            <p class="text-clinic-100/80 font-light leading-relaxed">{{ $contactSection->address }}</p>
                        </div>
                    </div>
                    <!-- Phone -->
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center shrink-0">
                            <i class="fas fa-phone-alt text-clinic-orange text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg mb-1">Telepon</h4>
                            <p class="text-clinic-100/80 font-light"><a href="tel:{{ $contactSection->phone }}" class="hover:text-white transition-colors">{{ $contactSection->phone }}</a></p>
                        </div>
                    </div>
                    <!-- Email -->
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center shrink-0">
                            <i class="fas fa-envelope text-clinic-orange text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg mb-1">Email</h4>
                            <p class="text-clinic-100/80 font-light"><a href="mailto:{{ $contactSection->email }}" class="hover:text-white transition-colors">{{ $contactSection->email }}</a></p>
                        </div>
                    </div>
                </div>
                @endif
            </div>
            
            <div class="bg-white rounded-3xl p-8 lg:p-10 shadow-2xl text-clinic-charcoal relative">
                <!-- Highlight accent corner -->
                <div class="absolute top-0 right-0 w-24 h-24 bg-clinic-orange rounded-bl-[4rem] rounded-tr-3xl z-0"></div>
                <i class="fab fa-whatsapp absolute top-6 right-6 text-white text-3xl z-10"></i>
                
                <h3 class="font-serif text-2xl font-bold mb-2">Konsultasi Langsung</h3>
                <p class="text-slate-500 text-sm mb-8">Admin kami siap merespons pertanyaan Anda via WhatsApp.</p>
                
                <div class="space-y-6">
                    <div class="p-4 rounded-xl border border-slate-100 bg-slate-50 flex items-center gap-4 hover:border-clinic-teal/30 transition-colors">
                        <div class="bg-clinic-teal/10 p-3 rounded-full text-clinic-teal">
                            <i class="fas fa-calendar-check text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-sm">Reservasi Periksa</h4>
                            <p class="text-xs text-slate-500">Janji temu layanan USG & Cek Kehamilan</p>
                        </div>
                    </div>
                    <div class="p-4 rounded-xl border border-slate-100 bg-slate-50 flex items-center gap-4 hover:border-clinic-teal/30 transition-colors">
                        <div class="bg-clinic-orange/10 p-3 rounded-full text-clinic-orange">
                            <i class="fas fa-baby text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-sm">Informasi Persalinan</h4>
                            <p class="text-xs text-slate-500">Tanya harga paket bersalin & fasilitas kamar</p>
                        </div>
                    </div>
                    <div class="p-4 rounded-xl border border-slate-100 bg-slate-50 flex items-center gap-4 hover:border-clinic-teal/30 transition-colors">
                        <div class="bg-clinic-teal/10 p-3 rounded-full text-clinic-teal">
                            <i class="fas fa-notes-medical text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-sm">Konsultasi Umum</h4>
                            <p class="text-xs text-slate-500">Pertanyaan keluhan kesehatan atau laktasi</p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-8 pt-6 border-t border-slate-100">
                    <a href="https://wa.me/{{ $contactSection->whatsapp ?? '' }}" target="_blank" class="w-full flex items-center justify-center gap-2 bg-[#25D366] hover:bg-[#1da851] text-white font-bold py-4 px-8 rounded-full transition-all duration-300 shadow-lg shadow-[#25D366]/30 transform hover:-translate-y-1">
                        <i class="fab fa-whatsapp text-xl"></i> Mulai Chat WhatsApp
                    </a>
                </div>
            </div>
            
        </div>
        
    </div>
</section>