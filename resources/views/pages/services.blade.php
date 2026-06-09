@extends('layouts.app')

@section('title', 'Produk & Layanan - PT Kita Makmur Bahagia')
@section('meta_description', 'Solusi procurement terintegrasi: Procure One, Supply Nation, Trade Desk, Capex Line, dan Logistic Execution. Kategori produk lengkap untuk industri.')

@section('content')
    <!-- Hero Section -->
    <section class="min-h-[50vh] pt-32 pb-20 bg-slate-900 text-white relative overflow-hidden flex items-center">
        <!-- Subtle Grid Background -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px]"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10">
            <div class="text-center max-w-3xl mx-auto">
                <h1 class="text-4xl md:text-5xl font-bold mb-6 tracking-tight">Produk & Layanan</h1>
                <p class="text-lg md:text-xl text-slate-400 leading-relaxed font-light">Solusi procurement komprehensif, platform terintegrasi, dan katalog produk berkualitas tinggi untuk memenuhi eskalasi bisnis Anda.</p>
            </div>
        </div>
    </section>

    <!-- Main Services Section -->
    <section class="py-24 bg-white" data-animate>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-sm font-bold text-blue-600 tracking-wider uppercase mb-3">Layanan Utama</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-slate-900 tracking-tight mb-4">Sistem & Platform Pengadaan</h3>
                <p class="text-lg text-slate-600 font-light">Layanan terpadu yang dirancang spesifik untuk menjawab tantangan rantai pasok modern.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Kita abaikan injeksi warna pelangi dari controller demi konsistensi B2B -->
                @foreach ($services as $service)
                <div class="group bg-white p-10 rounded-3xl border border-slate-200 hover:border-blue-400 hover:shadow-xl transition-all duration-300 hover:-translate-y-1 relative overflow-hidden flex flex-col h-full">
                    <!-- Subtle background accent -->
                    <div class="absolute -right-10 -top-10 w-40 h-40 bg-blue-50 rounded-full blur-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>
                    
                    <div class="w-16 h-16 bg-slate-50 border border-slate-100 text-slate-600 rounded-2xl flex items-center justify-center mb-8 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300 relative z-10">
                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                            @if ($service['icon'] == 'chart-bar')
                                <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z" />
                            @elseif ($service['icon'] == 'network')
                                <path fill-rule="evenodd" d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z" clip-rule="evenodd" />
                            @elseif ($service['icon'] == 'shopping-cart')
                                <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM5 16a2 2 0 11-4 0 2 2 0 014 0zm8 0a2 2 0 11-4 0 2 2 0 014 0z" />
                            @elseif ($service['icon'] == 'cog')
                                <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.72-2.368.42-1.648 1.793a1.532 1.532 0 01-.948 2.286c-1.56.38-1.56 2.6 0 2.98a1.533 1.533 0 01.948 2.286c-.72 1.372.42 2.368 1.794 1.648a1.532 1.532 0 012.286.949c.38 1.56 2.6 1.56 2.98 0a1.533 1.533 0 012.286-.949c1.372.72 2.368-.42 1.648-1.793a1.532 1.532 0 01.949-2.286c1.56-.38 1.56-2.6 0-2.98a1.532 1.532 0 01-.949-2.286c.72-1.372-.42-2.368-1.793-1.648a1.532 1.532 0 01-2.286-.948zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
                            @elseif ($service['icon'] == 'truck')
                                <path d="M13 7H7v6h6V7z" />
                                <path fill-rule="evenodd" d="M7 2a1 1 0 012 0v1h4V2a1 1 0 112 0v1h3a2 2 0 012 2v2.05A2.5 2.5 0 0115 7H5a2 2 0 00-2 2v5a2 2 0 002 2h10a2 2 0 002-2V9a2.5 2.5 0 001-2V4a2 2 0 00-2-2h-3V2zM5 9h10v5H5V9z" clip-rule="evenodd" />
                            @endif
                        </svg>
                    </div>
                    <div class="relative z-10 flex-grow">
                        <h3 class="text-2xl font-bold text-slate-900 mb-2">{{ $service['name'] }}</h3>
                        <p class="text-sm font-semibold text-blue-600 tracking-wide uppercase mb-4">{{ $service['type'] }}</p>
                        <p class="text-slate-600 leading-relaxed mb-8">{{ $service['description'] }}</p>
                    </div>
                    <div class="relative z-10 mt-auto pt-6 border-t border-slate-100">
                        <a href="{{ route('contact') }}" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium group/link">
                            Konsultasikan Layanan
                            <svg class="w-5 h-5 ml-2 transform group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Product Categories Section -->
    <section class="py-24 bg-slate-50 border-y border-slate-200" data-animate>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-sm font-bold text-blue-600 tracking-wider uppercase mb-3">Katalog Kategori</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-slate-900 tracking-tight mb-4">Pengadaan Barang Fisik & Proyek</h3>
                <p class="text-lg text-slate-600 font-light">Variasi peralatan industri dan kebutuhan korporat dengan standar sertifikasi resmi.</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach ($products as $index => $product)
                <div class="group bg-white p-6 rounded-2xl border border-slate-200 hover:border-blue-400 hover:shadow-md transition-all text-center cursor-pointer hover:-translate-y-1">
                    <div class="w-12 h-12 mx-auto mb-4 text-slate-400 group-hover:text-blue-600 transition-colors">
                        <svg class="w-full h-full" fill="currentColor" viewBox="0 0 20 20">
                            @if ($product['icon'] == 'sparkles')
                                <path fill-rule="evenodd" d="M9.504 1.132a1 1 0 01.992 0l1.788 1.068a1 1 0 00.82.023l1.88-.382a1 1 0 011.081 1.081l-.382 1.88a1 1 0 00.023.82l1.068 1.788a1 1 0 010 .992l-1.068 1.788a1 1 0 00-.023.82l.382 1.88a1 1 0 01-1.081 1.081l-1.88-.382a1 1 0 00-.82.023l-1.788 1.068a1 1 0 01-.992 0l-1.788-1.068a1 1 0 00-.82-.023l-1.88.382a1 1 0 01-1.081-1.081l.382-1.88a1 1 0 00-.023-.82l-1.068-1.788a1 1 0 010-.992l1.068-1.788a1 1 0 00.023-.82l-.382-1.88a1 1 0 011.081-1.081l1.88.382a1 1 0 00.82-.023l1.788-1.068zM7 10a3 3 0 106 0 3 3 0 00-6 0z" clip-rule="evenodd" />
                            @elseif ($product['icon'] == 'scissors')
                                <path fill-rule="evenodd" d="M5.5 2a1 1 0 11-2 0 1 1 0 012 0zM3.172 5.172a4 4 0 015.656 0l2.828-2.828a6 6 0 00-8.484 0l2.828 2.828zm2.828 2.828a4 4 0 015.656 0l2.828-2.828a6 6 0 00-8.484 0l2.828 2.828zm2.828 2.828a4 4 0 015.656 0l2.828-2.828a6 6 0 00-8.484 0l2.828 2.828zm2.828 2.828a4 4 0 015.656 0l2.828-2.828a6 6 0 00-8.484 0l2.828 2.828z" clip-rule="evenodd" />
                            @elseif ($product['icon'] == 'wrench')
                                <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0l2.828-2.828a6 6 0 00-8.484 0l2.828 2.828zm2.828 2.828a4 4 0 015.656 0l2.828-2.828a6 6 0 00-8.484 0l2.828 2.828zm2.828 2.828a4 4 0 015.656 0l2.828-2.828a6 6 0 00-8.484 0l2.828 2.828z" clip-rule="evenodd" />
                            @elseif ($product['icon'] == 'lightning-bolt')
                                <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0110 2v5H6a1 1 0 00-.82 1.573l2.211 2.711a1 1 0 11-1.582 1.282l-2.211-2.711A3 3 0 006 7h4v5a1 1 0 001.82.572l2.211-2.711a1 1 0 10-1.582-1.282l-2.211 2.711A1 1 0 0010 12v-5h4a1 1 0 00.82-1.573l-2.211-2.711a1 1 0 111.582-1.282l2.211 2.711A3 3 0 0014 5h-4V2a1 1 0 00-1.7-.954z" clip-rule="evenodd" />
                            @elseif ($product['icon'] == 'shield-check')
                                <path fill-rule="evenodd" d="M5.338 2.59a.5.5 0 00-.488.592l1.482 7.412.016.08c.033.164.147.729.54 1.201.392.473.942.868 1.612 1.055.67.187 1.293.137 1.84-.066.547-.203 1.047-.534 1.408-.901.36-.367.618-.787.769-1.209l.016-.08 1.482-7.412a.5.5 0 10-.975-.224l-1.482 7.412a2 2 0 01-.313.57c-.186.186-.38.286-.57.335-.19.05-.405.082-.647.082-.242 0-.457-.032-.647-.082-.19-.05-.384-.15-.57-.335a2 2 0 01-.313-.57l-1.482-7.412a.5.5 0 00-.487-.592z" clip-rule="evenodd" />
                            @else
                                <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z" />
                            @endif
                        </svg>
                    </div>
                    <h3 class="font-medium text-slate-900 text-sm">{{ $product['name'] }}</h3>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section class="py-24 bg-white" data-animate>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-sm font-bold text-blue-600 tracking-wider uppercase mb-3">Keuntungan Kemitraan</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-slate-900 tracking-tight mb-4">Value Addition untuk Bisnis Anda</h3>
                <p class="text-lg text-slate-600 font-light">Kami memastikan kemitraan pengadaan memberikan dampak langsung pada performa dan efisiensi korporasi Anda.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Data ini telah diseragamkan dengan warna slate/blue agar terlihat profesional B2B -->
                @php
                    $benefits = [
                        ['title' => 'Reduksi Biaya Operasional', 'desc' => 'Efisiensi sourcing mengurangi overhead dan berpotensi menaikkan ROI hingga 25%.', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                        ['title' => 'Transparansi Real-time', 'desc' => 'Akses dashboard analitik untuk visibilitas 100% pada setiap tahapan transaksi.', 'icon' => 'M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z'],
                        ['title' => 'Jaminan Kualitas', 'desc' => 'Protokol Quality Control berlapis untuk garansi kecocokan barang dengan spesifikasi.', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                        ['title' => 'On-Time Delivery', 'desc' => 'Manajemen logistik ketat yang didukung jaringan ekspedisi nasional terpercaya.', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                        ['title' => 'Kepatuhan Regulasi', 'desc' => 'Semua vendor terdaftar melewati proses verifikasi legalitas dan finansial (KYV).', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                        ['title' => 'Dedicated Support', 'desc' => 'Tim Account Manager profesional siap menangani kustomisasi permintaan SLA Anda.', 'icon' => 'M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z']
                    ];
                @endphp

                @foreach ($benefits as $benefit)
                <div class="bg-slate-50 p-8 rounded-2xl border border-slate-200 hover:border-blue-300 hover:bg-white transition-all shadow-sm hover:-translate-y-1">
                    <div class="w-12 h-12 bg-white border border-slate-200 rounded-xl flex items-center justify-center mb-5 text-blue-600 shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $benefit['icon'] }}"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">{{ $benefit['title'] }}</h3>
                    <p class="text-slate-600 leading-relaxed text-sm">{{ $benefit['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 bg-slate-900 text-white relative overflow-hidden" data-animate>
        <div class="absolute inset-0 bg-gradient-to-r from-blue-900/50 to-transparent"></div>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <h2 class="text-3xl md:text-5xl font-bold mb-6 tracking-tight">Siap Mengoptimalkan Rantai Pasok Anda?</h2>
            <p class="text-lg text-slate-400 mb-10 max-w-2xl mx-auto font-light">Hubungi kami untuk mendapatkan demonstrasi layanan atau berkonsultasi mengenai solusi khusus bagi model bisnis Anda.</p>
            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-all shadow-sm">
                Minta Penawaran
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                </svg>
            </a>
        </div>
    </section>
@endsection