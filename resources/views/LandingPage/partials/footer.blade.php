<footer class="bg-clinic-tealDark text-clinic-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="space-y-4">
                <h3 class="font-serif text-2xl font-bold tracking-tight mb-4 text-white">
                    {{ $siteSetting?->site_name ?? 'BPM Mutiara Bunda' }}
                </h3>
                <p class="text-clinic-100/80 text-sm leading-relaxed">
                    Klinik kebidanan dan kandungan terpercaya, memberikan pelayanan medis dengan sepenuh hati layaknya keluarga sendiri.
                </p>
            </div>
            
            <div>
                <h4 class="font-bold text-white mb-4 uppercase text-xs tracking-wider">Tautan Cepat</h4>
                <ul class="space-y-2">
                    <li><a href="{{ route('home') }}#layanan" class="text-clinic-100/80 hover:text-clinic-orange transition-colors text-sm">Layanan Kami</a></li>
                    <li><a href="{{ route('home') }}#fasilitas" class="text-clinic-100/80 hover:text-clinic-orange transition-colors text-sm">Fasilitas Klinik</a></li>
                    <li><a href="{{ route('home') }}#bidan" class="text-clinic-100/80 hover:text-clinic-orange transition-colors text-sm">Dokter & Bidan</a></li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-bold text-white mb-4 uppercase text-xs tracking-wider">Jam Operasional</h4>
                <ul class="space-y-2 text-sm text-clinic-100/80">
                    <li class="flex justify-between"><span>Senin - Jumat</span> <span>08.00 - 20.00</span></li>
                    <li class="flex justify-between"><span>Sabtu</span> <span>08.00 - 17.00</span></li>
                    <li class="flex justify-between text-clinic-orange font-medium mt-2 pt-2 border-t border-white/10"><span>Persalinan/UGD</span> <span>24 Jam</span></li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-bold text-white mb-4 uppercase text-xs tracking-wider">Ikuti Kami</h4>
                <div class="flex space-x-4">
                    <a href="#" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-clinic-orange transition-colors">
                        <i class="fab fa-instagram text-white"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-clinic-orange transition-colors">
                        <i class="fab fa-facebook-f text-white"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-clinic-orange transition-colors">
                        <i class="fab fa-tiktok text-white"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="border-t border-white/10 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center">
            <p class="text-xs text-clinic-100/60">
                &copy; {{ date('Y') }} {{ $siteSetting?->site_name ?? 'BPM Mutiara Bunda' }}. Semua hak cipta dilindungi.
            </p>
        </div>
    </div>
</footer>