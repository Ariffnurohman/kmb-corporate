<footer class="bg-slate-950 pt-24 pb-12 border-t border-slate-800 text-slate-400">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-12 lg:gap-8 mb-16">
            
            <!-- Company Info (Takes 4 columns on large screens) -->
            <div class="lg:col-span-4">
                <a href="{{ route('home') }}" class="flex items-center space-x-3 mb-6 group">
                    <!-- Menampilkan Gambar Logo dengan background putih agar kontras di latar gelap -->
                    <div class="bg-white p-1.5 rounded-lg shadow-sm">
                         <img src="{{ asset('images/logo-kmb.png') }}"
                             alt="Logo PT Kita Makmur Bahagia" 
                             class="h-10 w-auto mix-blend-multiply transform group-hover:scale-105 transition-transform duration-300">
                    </div>
                </a>
                <p class="text-sm leading-relaxed mb-8 font-light pr-4">
                    Solusi pengadaan barang dan jasa end-to-end untuk sektor pemerintah, BUMN, swasta nasional, dan korporasi enterprise. Cepat, Transparan, Tepat.
                </p>
                <!-- Social Media Links -->
                <div class="flex space-x-4">
                    <a href="https://www.linkedin.com/company/kmb" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-lg bg-slate-900 border border-slate-800 flex items-center justify-center text-slate-500 hover:text-blue-400 hover:border-blue-400 transition-colors">
                        <span class="sr-only">LinkedIn</span>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                    <a href="https://www.facebook.com/kmb" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-lg bg-slate-900 border border-slate-800 flex items-center justify-center text-slate-500 hover:text-blue-400 hover:border-blue-400 transition-colors">
                        <span class="sr-only">Facebook</span>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" /></svg>
                    </a>
                </div>
            </div>

            <!-- Quick Links (Takes 2 columns) -->
            <div class="lg:col-span-2">
                <h3 class="text-white font-bold mb-6 tracking-tight">Perusahaan</h3>
                <ul class="space-y-4">
                    <li><a href="{{ route('about') }}" class="text-sm font-light hover:text-blue-400 transition-colors">Tentang Kami</a></li>
                    <li><a href="{{ route('about') }}#values" class="text-sm font-light hover:text-blue-400 transition-colors">Visi & Misi</a></li>
                    <li><a href="{{ route('clients') }}" class="text-sm font-light hover:text-blue-400 transition-colors">Klien & Mitra</a></li>
                    <li><a href="{{ route('contact') }}" class="text-sm font-light hover:text-blue-400 transition-colors">Karir</a></li>
                </ul>
            </div>

            <!-- Services (Takes 3 columns) -->
            <div class="lg:col-span-3">
                <h3 class="text-white font-bold mb-6 tracking-tight">Layanan Pengadaan</h3>
                <ul class="space-y-4">
                    <li><a href="{{ route('services') }}" class="text-sm font-light hover:text-blue-400 transition-colors">Procure One (Managed Service)</a></li>
                    <li><a href="{{ route('services') }}" class="text-sm font-light hover:text-blue-400 transition-colors">Supply Nation (Vendor Network)</a></li>
                    <li><a href="{{ route('services') }}" class="text-sm font-light hover:text-blue-400 transition-colors">Trade Desk (Barang Umum)</a></li>
                    <li><a href="{{ route('services') }}" class="text-sm font-light hover:text-blue-400 transition-colors">Capex Line (Barang Khusus/Proyek)</a></li>
                    <li><a href="{{ route('services') }}" class="text-sm font-light hover:text-blue-400 transition-colors">Logistic Execution</a></li>
                </ul>
            </div>

            <!-- Contact Info (Takes 3 columns) -->
            <div class="lg:col-span-3">
                <h3 class="text-white font-bold mb-6 tracking-tight">Hubungi Kami</h3>
                <ul class="space-y-4">
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-blue-500 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span class="text-sm font-light leading-relaxed">
                            Griya Melati Mas 2 Blok S1 No. 16<br>
                            Jatimulya, Cilodong<br>
                            Depok, Jawa Barat
                        </span>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-5 h-5 text-blue-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <span class="text-sm font-light">0823 1859 6607</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-5 h-5 text-blue-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <a href="mailto:kitamakmurbahagia@gmail.com" class="text-sm font-light hover:text-blue-400 transition-colors break-all">kitamakmurbahagia@gmail.com</a>
                    </li>
                </ul>
            </div>
            
        </div>

        <!-- Bottom Copyright Bar -->
        <div class="border-t border-slate-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-xs font-light text-slate-500 text-center md:text-left">
                &copy; {{ date('Y') }} PT Kita Makmur Bahagia. Hak Cipta Dilindungi Undang-Undang.
            </p>
            <div class="flex space-x-6 text-xs font-light text-slate-500">
                <a href="#" class="hover:text-blue-400 transition-colors">Kebijakan Privasi</a>
                <a href="#" class="hover:text-blue-400 transition-colors">Syarat & Ketentuan</a>
            </div>
        </div>
    </div>
</footer>