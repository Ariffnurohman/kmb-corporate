<nav class="fixed w-full top-0 bg-white/90 backdrop-blur-md border-b border-slate-200 z-50 transition-all duration-300" id="main-navbar">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center mix-blend-multiply">
                <a href="{{ route('home') }}" class="flex items-center group">
                    <!-- Menampilkan Gambar Logo -->
                    <img src="{{ asset('images/logo-kmb.png') }}" alt="Logo PT Kita Makmur Bahagia" class="h-12 sm:h-14 w-auto transform group-hover:scale-105 transition-transform duration-300 drop-shadow-sm">
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-sm font-medium transition-colors hover:text-blue-600 {{ request()->routeIs('home') ? 'text-blue-600' : 'text-slate-600' }}">
                    Home
                </a>
                <a href="{{ route('about') }}" class="text-sm font-medium transition-colors hover:text-blue-600 {{ request()->routeIs('about') ? 'text-blue-600' : 'text-slate-600' }}">
                    Tentang Kami
                </a>
                <a href="{{ route('services') }}" class="text-sm font-medium transition-colors hover:text-blue-600 {{ request()->routeIs('services') ? 'text-blue-600' : 'text-slate-600' }}">
                    Layanan
                </a>
                <a href="{{ route('clients') }}" class="text-sm font-medium transition-colors hover:text-blue-600 {{ request()->routeIs('clients') ? 'text-blue-600' : 'text-slate-600' }}">
                    Klien
                </a>
                <a href="{{ route('contact') }}" class="text-sm font-medium transition-colors hover:text-blue-600 {{ request()->routeIs('contact') ? 'text-blue-600' : 'text-slate-600' }}">
                    Kontak
                </a>
            </div>

            <!-- CTA Buttons & Mobile Menu Toggle -->
            <div class="flex items-center space-x-4">
                <a href="https://wa.me/6282318596607?text=Halo%20KMB%2C%20saya%20mewakili%20perusahaan%20dan%20ingin%20berkonsultasi%20mengenai%20pengadaan."
                    target="_blank"
                    rel="noopener noreferrer"
                    class="hidden sm:inline-flex items-center space-x-2 px-5 py-2.5 bg-slate-900 hover:bg-blue-600 text-white rounded-lg font-medium transition-colors text-sm shadow-sm">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.67-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.076 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421-7.403h-.004a9.87 9.87 0 00-5.031 1.378c-1.87 1.246-2.945 3.066-2.945 5.824 0 1.404.292 2.74.84 3.986l1.05 1.799L3.12 23.26l1.923-.625.5-.858c1.262.737 2.713 1.123 4.158 1.123 5.043 0 9.137-4.093 9.137-9.137 0-2.427-.94-4.706-2.647-6.422-1.706-1.717-3.986-2.664-6.422-2.664z"></path>
                    </svg>
                    <span>Hubungi Kami</span>
                </a>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden inline-flex items-center justify-center p-2 rounded-lg text-slate-600 hover:bg-slate-100 focus:outline-none transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white border-b border-slate-200 absolute w-full shadow-lg">
        <div class="px-4 pt-2 pb-6 space-y-1">
            <a href="{{ route('home') }}" class="block px-4 py-3 rounded-xl text-base font-medium transition-colors {{ request()->routeIs('home') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:bg-slate-50' }}">
                Home
            </a>
            <a href="{{ route('about') }}" class="block px-4 py-3 rounded-xl text-base font-medium transition-colors {{ request()->routeIs('about') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:bg-slate-50' }}">
                Tentang Kami
            </a>
            <a href="{{ route('services') }}" class="block px-4 py-3 rounded-xl text-base font-medium transition-colors {{ request()->routeIs('services') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:bg-slate-50' }}">
                Layanan
            </a>
            <a href="{{ route('clients') }}" class="block px-4 py-3 rounded-xl text-base font-medium transition-colors {{ request()->routeIs('clients') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:bg-slate-50' }}">
                Klien
            </a>
            <a href="{{ route('contact') }}" class="block px-4 py-3 rounded-xl text-base font-medium transition-colors {{ request()->routeIs('contact') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:bg-slate-50' }}">
                Kontak
            </a>
            <div class="mt-6 pt-6 border-t border-slate-100">
                <a href="https://wa.me/6282318596607" target="_blank" rel="noopener noreferrer" class="flex justify-center w-full px-4 py-3 bg-slate-900 text-white rounded-xl font-medium hover:bg-blue-600 transition-colors">
                    Hubungi via WhatsApp
                </a>
            </div>
        </div>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const navbar = document.getElementById('main-navbar');

        // Toggle Mobile Menu
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');

            // Ubah icon hamburger menjadi 'X' saat terbuka
            const icon = mobileMenuBtn.querySelector('path');
            if (mobileMenu.classList.contains('hidden')) {
                icon.setAttribute('d', 'M4 6h16M4 12h16M4 18h16');
            } else {
                icon.setAttribute('d', 'M6 18L18 6M6 6l12 12');
            }
        });

        // Effect ketika di scroll (opsional, memberikan sedikit shadow saat scroll down)
        window.addEventListener('scroll', () => {
            if (window.scrollY > 10) {
                navbar.classList.add('shadow-sm');
                navbar.classList.remove('border-transparent');
            } else {
                navbar.classList.remove('shadow-sm');
            }
        });
    });
</script>