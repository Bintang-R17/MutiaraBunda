<nav class="fixed w-full z-50 bg-white/80 backdrop-blur-md border-b border-gray-100 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('home') }}" class="font-serif text-2xl font-bold tracking-tight text-clinic-tealDark">
                    {{ $siteSetting?->site_name ?? 'Mutiara Bunda' }}
                </a>
            </div>
            
            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-8 items-center">
                <a href="{{ route('home') }}" class="text-sm font-medium text-slate-600 hover:text-clinic-teal transition-colors">Beranda</a>
                <a href="{{ route('home') }}#layanan" class="text-sm font-medium text-slate-600 hover:text-clinic-teal transition-colors">Layanan</a>
                <a href="{{ route('home') }}#fasilitas" class="text-sm font-medium text-slate-600 hover:text-clinic-teal transition-colors">Fasilitas</a>
                <a href="{{ route('home') }}#bidan" class="text-sm font-medium text-slate-600 hover:text-clinic-teal transition-colors">Tim Kami</a>
                <a href="{{ route('home') }}#kontak" class="text-sm font-medium text-slate-600 hover:text-clinic-teal transition-colors">Kontak</a>
                
                <a href="{{ route('home') }}#kontak" class="inline-flex items-center justify-center px-6 py-2.5 border border-transparent text-sm font-medium rounded-full text-white bg-clinic-teal hover:bg-clinic-tealDark shadow-sm hover:shadow-md transition-all duration-300">
                    Konsultasi WA
                </a>
            </div>
            
            <!-- Mobile menu button -->
            <div class="md:hidden flex items-center">
                <button type="button" class="text-slate-500 hover:text-clinic-teal focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>
    </div>
</nav>