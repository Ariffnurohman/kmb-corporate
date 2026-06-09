@extends('layouts.app')

@section('title', 'PT Kita Makmur Bahagia - Solusi Pengadaan Terpercaya')
@section('meta_description', 'Solusi pengadaan barang dan jasa end-to-end untuk pemerintah, BUMN, swasta nasional, dan korporasi enterprise. Cepat, Transparan, Tepat.')

@section('content')
<section id="hero" class="min-h-[90vh] pt-24 bg-slate-900 text-white relative overflow-hidden flex items-center">
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px]"></div>

    <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 w-full">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div class="data-animate">
                <div class="inline-flex items-center px-3 py-1 rounded-full bg-blue-500/10 border border-blue-500/20 text-blue-300 text-sm font-medium mb-6">
                    <span class="flex w-2 h-2 rounded-full bg-blue-500 mr-2"></span>
                    Partner Pengadaan Enterprise Anda
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold tracking-tight leading-[1.1] mb-6">
                    Solusi Pengadaan <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-emerald-400">Terintegrasi</span> untuk Bisnis Anda
                </h1>
                <p class="text-lg md:text-xl text-slate-400 mb-8 leading-relaxed font-light">
                    Dari sourcing hingga fulfillment, kami adalah mitra strategis untuk efisiensi pengadaan barang dan jasa dengan standar kualitas internasional.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-all shadow-sm hover:shadow-blue-500/25">
                        Konsultasi Pengadaan
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </a>
                    <a href="#services" class="inline-flex items-center justify-center px-8 py-3.5 border border-slate-700 text-slate-300 hover:bg-slate-800 hover:text-white font-medium rounded-lg transition-all">
                        Lihat Layanan Kami
                    </a>
                </div>
                <div class="mt-12 pt-8 border-t border-slate-800 flex items-center gap-8 lg:gap-12">
                    <div>
                        <p class="text-3xl font-bold text-white mb-1">100+</p>
                        <p class="text-sm text-slate-400">Klien Enterprise</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-white mb-1">500+</p>
                        <p class="text-sm text-slate-400">Proyek Selesai</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-white mb-1">10+</p>
                        <p class="text-sm text-slate-400">Tahun Pengalaman</p>
                    </div>
                </div>
            </div>

            <div class="hidden md:flex justify-end items-center relative">
                <div class="absolute w-72 h-72 bg-blue-500/20 rounded-full blur-3xl -top-10 -right-10"></div>
                <div class="absolute w-72 h-72 bg-emerald-500/20 rounded-full blur-3xl bottom-10 right-20"></div>

                <div class="relative grid grid-cols-2 gap-4 w-full max-w-md">
                    <div class="space-y-4 pt-8">
                        <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 p-6 rounded-2xl h-40 flex flex-col justify-end">
                            <div class="w-10 h-10 bg-blue-500/20 rounded-lg flex items-center justify-center mb-auto text-blue-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <p class="text-slate-300 font-medium">Vendor Terverifikasi</p>
                        </div>
                        <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 p-6 rounded-2xl h-48 flex flex-col justify-end">
                            <div class="w-10 h-10 bg-emerald-500/20 rounded-lg flex items-center justify-center mb-auto text-emerald-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <p class="text-slate-300 font-medium">Pengiriman Cepat</p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 p-6 rounded-2xl h-48 flex flex-col justify-end">
                            <div class="w-10 h-10 bg-purple-500/20 rounded-lg flex items-center justify-center mb-auto text-purple-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <p class="text-slate-300 font-medium">Transparansi Data</p>
                        </div>
                        <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 p-6 rounded-2xl h-40 flex flex-col justify-end">
                            <div class="w-10 h-10 bg-orange-500/20 rounded-lg flex items-center justify-center mb-auto text-orange-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <p class="text-slate-300 font-medium">Cost Efficiency</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="about-brief" class="py-24 bg-white" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div>
                <h2 class="text-sm font-bold text-blue-600 tracking-wider uppercase mb-3">Tentang Kami</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-slate-900 tracking-tight mb-6">Mitra Pengadaan Skala Enterprise Anda</h3>
                <p class="text-lg text-slate-600 mb-8 leading-relaxed font-light">
                    PT Kita Makmur Bahagia adalah perusahaan procurement dan supply chain solution yang melayani kebutuhan industri dengan standar kualitas internasional. Kami menyederhanakan kompleksitas pengadaan menjadi proses yang efisien dan transparan.
                </p>
                <ul class="space-y-4 mb-8">
                    <li class="flex items-start">
                        <div class="flex-shrink-0 w-6 h-6 rounded-full bg-blue-50 flex items-center justify-center mt-0.5">
                            <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <span class="ml-3 text-slate-700">Penyedia resmi untuk sektor Pemerintah, BUMN, dan Swasta.</span>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0 w-6 h-6 rounded-full bg-blue-50 flex items-center justify-center mt-0.5">
                            <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <span class="ml-3 text-slate-700">Layanan komprehensif dari sourcing hingga fulfillment.</span>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0 w-6 h-6 rounded-full bg-blue-50 flex items-center justify-center mt-0.5">
                            <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <span class="ml-3 text-slate-700">Jaringan vendor tersertifikasi dan proses Quality Control ketat.</span>
                    </li>
                </ul>
                <a href="{{ route('about') }}" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium group">
                    Pelajari profil perusahaan kami
                    <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 hover:border-blue-100 transition-colors">
                    <div class="w-12 h-12 bg-white rounded-xl border border-slate-200 flex items-center justify-center mb-4 text-blue-600 shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-slate-900 mb-1">End-to-End Solution</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">Eksekusi pengadaan terpadu dalam satu pintu.</p>
                </div>
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 hover:border-blue-100 transition-colors mt-8">
                    <div class="w-12 h-12 bg-white rounded-xl border border-slate-200 flex items-center justify-center mb-4 text-blue-600 shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-slate-900 mb-1">Quality Assurance</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">Kontrol kualitas berlapis untuk hasil maksimal.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="why-choose" class="py-24 bg-slate-50" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-sm font-bold text-blue-600 tracking-wider uppercase mb-3">Keunggulan KMB</h2>
            <h3 class="text-3xl md:text-4xl font-bold text-slate-900 tracking-tight mb-4">Mengapa Memilih Kami?</h3>
            <p class="text-lg text-slate-600 font-light">Kami menghadirkan standarisasi pengadaan yang tidak hanya cepat, tetapi juga efisien, aman, dan dapat diandalkan oleh korporasi besar.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($why_choose as $item)
            <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        @if ($item['icon'] == 'eye')
                        <path fill-rule="evenodd" d="M3.707 2.293a1 1 0 00-1.414 1.414l14 14a1 1 0 001.414-1.414l-1.473-1.473A10.014 10.014 0 0019.542 9C18.268 5.943 14.478 3 10 3a9.958 9.958 0 00-4.512 1.074l-1.78-1.781zm4.261 4.26l1.514 1.515a2.003 2.003 0 012.45 2.45l1.514 1.514a4 4 0 00-5.478-5.478z" clip-rule="evenodd" />
                        <path d="M15.171 13.576l1.405 1.405A2.001 2.001 0 0016 13.999V14a2 2 0 11-4 0 2 2 0 011-1.768l.576.576zm-2.945 2.945l1.405 1.405a9.958 9.958 0 01-7.01-3.635l1.405-1.405a7.002 7.002 0 004.2 3.635z" />
                        @elseif ($item['icon'] == 'shield-check')
                        <path fill-rule="evenodd" d="M6.477 4.319C7.591 3.327 9.06 3 10 3s2.409.327 3.523 1.319l2.585 2.147.914 3.553-.281 2.813a6 6 0 01-5.41 4.79 6.001 6.001 0 01-5.41-4.79l-.28-2.813.913-3.553 2.585-2.147zM10 5a.5.5 0 00-.4.2l-2.5 3.333a.5.5 0 00.4.8h5a.5.5 0 00.4-.8l-2.5-3.333A.5.5 0 0010 5z" clip-rule="evenodd" />
                        @elseif ($item['icon'] == 'truck')
                        <path d="M13 7H7v6h6V7z" />
                        <path fill-rule="evenodd" d="M7 2a1 1 0 012 0v1h4V2a1 1 0 112 0v1h3a2 2 0 012 2v2.05A2.5 2.5 0 0115 7H5a2 2 0 00-2 2v5a2 2 0 002 2h10a2 2 0 002-2V9a2.5 2.5 0 001-2V4a2 2 0 00-2-2h-3V2zM5 9h10v5H5V9z" clip-rule="evenodd" />
                        @elseif ($item['icon'] == 'check-circle')
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        @elseif ($item['icon'] == 'cog')
                        <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.72-2.368.42-1.648 1.793a1.532 1.532 0 01-.948 2.286c-1.56.38-1.56 2.6 0 2.98a1.533 1.533 0 01.948 2.286c-.72 1.372.42 2.368 1.794 1.648a1.532 1.532 0 012.286.949c.38 1.56 2.6 1.56 2.98 0a1.533 1.533 0 012.286-.949c1.372.72 2.368-.42 1.648-1.793a1.532 1.532 0 01.949-2.286c1.56-.38 1.56-2.6 0-2.98a1.532 1.532 0 01-.949-2.286c.72-1.372-.42-2.368-1.793-1.648a1.532 1.532 0 01-2.286-.948zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
                        @elseif ($item['icon'] == 'phone')
                        <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773c.236.456.631 1.08 1.05 1.537.419.456 1.074.95 1.836 1.239.762.288 1.598.29 2.289-.037l.812-.812a1 1 0 011.414 1.414l-.812.812c-.326.327-.801.364-1.298.21-.496-.153-1.02-.537-1.439-.956-.419-.419-.803-.943-.956-1.439-.154-.497-.117-.972.21-1.298l.812-.812a1 1 0 00-.707-1.707h-.465C7.713 9.349 4 13.062 4 17v-2.757l-1.548.773a1 1 0 01-1.06-.54l-.74-4.435A1 1 0 012.153 3h2z" />
                        @else
                        <path d="M13 10V3L4 14h7v7l9-11h-7z" />
                        @endif
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">{{ $item['title'] }}</h3>
                <p class="text-slate-600 text-sm leading-relaxed">{{ $item['description'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section id="services" class="py-24 bg-white" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-sm font-bold text-blue-600 tracking-wider uppercase mb-3">Layanan Kami</h2>
            <h3 class="text-3xl md:text-4xl font-bold text-slate-900 tracking-tight mb-4">Solusi Procurement Komprehensif</h3>
            <p class="text-lg text-slate-600 font-light">Menjawab berbagai kebutuhan pengadaan industri melalui portofolio layanan terspesialisasi.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
            @foreach ($services as $service)
            <div class="group bg-white p-6 rounded-2xl border border-slate-200 hover:border-blue-500 hover:shadow-lg transition-all duration-300">
                <div class="w-14 h-14 bg-slate-50 border border-slate-100 text-slate-700 rounded-xl flex items-center justify-center mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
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
                <h3 class="text-lg font-bold text-slate-900 mb-1">{{ $service['name'] }}</h3>
                <p class="text-xs text-blue-600 font-semibold mb-3 tracking-wide uppercase">{{ $service['type'] }}</p>
                <p class="text-slate-600 text-sm leading-relaxed">{{ $service['description'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section id="products" class="py-24 bg-slate-50 border-y border-slate-200" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
            <div class="max-w-2xl">
                <h2 class="text-sm font-bold text-blue-600 tracking-wider uppercase mb-3">Katalog</h2>
                <h3 class="text-3xl font-bold text-slate-900 tracking-tight">Kategori Produk Utama</h3>
            </div>
            <a href="{{ route('services') }}" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium mt-4 md:mt-0">
                Lihat Semua Kategori <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach ($products as $product)
            <div class="bg-white p-6 rounded-2xl border border-slate-200 hover:border-blue-400 hover:shadow-md transition-all text-center group cursor-pointer">
                <div class="w-10 h-10 mx-auto mb-4 text-slate-400 group-hover:text-blue-600 transition-colors">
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

<section id="process" class="py-24 bg-white" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-sm font-bold text-blue-600 tracking-wider uppercase mb-3">Sistem Kerja</h2>
            <h3 class="text-3xl md:text-4xl font-bold text-slate-900 tracking-tight">Proses Pengadaan Sistematis</h3>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-6 lg:gap-4 relative">
            <div class="hidden lg:block absolute top-1/2 left-0 w-full h-0.5 bg-slate-100 -z-10 transform -translate-y-1/2"></div>

            @foreach ($process as $index => $step)
            <div class="bg-white lg:bg-transparent border lg:border-none border-slate-200 p-6 lg:p-0 rounded-2xl relative z-10 text-center lg:text-left h-full flex flex-col">
                <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold text-sm mb-4 mx-auto lg:mx-0 shadow-md shadow-blue-500/20">
                    {{ $step['step'] }}
                </div>
                <h3 class="font-bold text-slate-900 mb-2">{{ $step['title'] }}</h3>
                <p class="text-sm text-slate-500">{{ $step['description'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Trusted Clients Section (Simplified for Home) -->
<section id="clients" class="py-24 bg-slate-50 border-t border-slate-200" data-animate>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-center text-sm font-semibold text-slate-500 uppercase tracking-widest mb-10">Dipercaya oleh Perusahaan Terkemuka</p>

        <!-- Tempat Logo Klien -->
        <div class="flex flex-wrap justify-center items-center gap-10 md:gap-16">
            @foreach(array_slice($clients, 0, 6) as $client)
            <!-- Efek hover: logo aslinya abu-abu transparan, saat disorot jadi berwarna dan jelas -->
            <div class="opacity-50 grayscale hover:grayscale-0 hover:opacity-100 transition-all duration-300 transform hover:-translate-y-1">
                @if(isset($client['logo']))
                <!-- Jika ada file logo, tampilkan gambar -->
                <img src="{{ asset('images/clients/' . $client['logo']) }}"
                    alt="Logo {{ $client['name'] }}"
                    class="h-10 md:h-12 w-auto object-contain">
                @else
                <!-- Jika belum ada file logo, kembali ke teks (sebagai cadangan) -->
                <span class="text-lg font-bold text-slate-800">{{ $client['name'] }}</span>
                @endif
            </div>
            @endforeach
        </div>

    </div>
</section>

<section id="cta-final" class="py-24 bg-slate-900 text-white relative overflow-hidden" data-animate>
    <div class="absolute inset-0 bg-gradient-to-r from-blue-900/50 to-transparent"></div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <h2 class="text-3xl md:text-5xl font-bold mb-6 tracking-tight">Siap Mengefisiensikan Pengadaan Anda?</h2>
        <p class="text-lg text-slate-400 mb-10 max-w-2xl mx-auto font-light">Jadwalkan sesi konsultasi dengan tim ahli kami untuk menganalisis dan mendesain solusi supply chain terbaik bagi perusahaan Anda.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-all shadow-sm">
                Mulai Konsultasi
            </a>
            <a href="https://wa.me/6282318596607" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center px-8 py-3.5 border border-slate-700 text-slate-300 hover:bg-slate-800 hover:text-white font-medium rounded-lg transition-all">
                Hubungi via WhatsApp
            </a>
        </div>
    </div>
</section>
@endsection