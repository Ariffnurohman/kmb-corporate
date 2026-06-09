@extends('layouts.app')

@section('title', 'Tentang Kami - PT Kita Makmur Bahagia')
@section('meta_description', 'Profil, visi, misi, dan nilai-nilai perusahaan PT Kita Makmur Bahagia. Partner terpercaya untuk kebutuhan pengadaan industri Anda.')

@section('content')
    <!-- Hero Section -->
    <section class="min-h-[50vh] pt-32 pb-20 bg-slate-900 text-white relative overflow-hidden flex items-center">
        <!-- Subtle Grid Background -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px]"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10">
            <div class="text-center max-w-3xl mx-auto">
                <h1 class="text-4xl md:text-5xl font-bold mb-6 tracking-tight">Tentang Kami</h1>
                <p class="text-lg md:text-xl text-slate-400 leading-relaxed font-light">Mengenal lebih dekat dedikasi, rekam jejak, dan nilai-nilai fundamental yang membentuk integritas bisnis kami.</p>
            </div>
        </div>
    </section>

    <!-- Company Profile Section -->
    <section class="py-24 bg-white" data-animate>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="text-sm font-bold text-blue-600 tracking-wider uppercase mb-3">Profil Perusahaan</h2>
                    <h3 class="text-3xl md:text-4xl font-bold text-slate-900 tracking-tight mb-6">PT Kita Makmur Bahagia</h3>
                    
                    <div class="space-y-4 text-lg text-slate-600 font-light leading-relaxed mb-8">
                        <p>
                            PT Kita Makmur Bahagia adalah perusahaan yang berfokus pada penyediaan solusi pengadaan barang dan jasa secara end-to-end untuk sektor pemerintah, BUMN, swasta nasional, dan korporasi enterprise.
                        </p>
                        <p>
                            Layanan kami membentang dari proses sourcing, vendor management, procurement execution, distribusi, hingga fulfillment. Kami mengedepankan transparansi, efisiensi biaya, presisi kualitas barang, ketepatan waktu pengiriman, serta kepatuhan penuh terhadap regulasi yang berlaku.
                        </p>
                        <p>
                            Dengan jam terbang tinggi di berbagai industri krusial, kami telah membangun reputasi solid dan kepercayaan dari ratusan klien berskala besar yang mengandalkan kapabilitas supply chain management kami.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-all shadow-sm">
                            Hubungi Kami
                        </a>
                        <a href="#values" class="inline-flex items-center justify-center px-8 py-3.5 border border-slate-200 text-slate-700 hover:bg-slate-50 font-medium rounded-lg transition-all">
                            Lihat Nilai Kami
                        </a>
                    </div>
                </div>

                <!-- Commitment Box -->
                <div class="bg-slate-50 p-10 rounded-3xl border border-slate-200 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/5 rounded-bl-full"></div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-8 relative z-10">Komitmen Kami</h3>
                    <ul class="space-y-5 relative z-10">
                        <li class="flex items-start bg-white p-4 rounded-xl border border-slate-100 shadow-sm">
                            <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center mt-0.5">
                                <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                            </div>
                            <span class="ml-4 text-slate-700 font-medium">Transparansi penuh dalam setiap proses</span>
                        </li>
                        <li class="flex items-start bg-white p-4 rounded-xl border border-slate-100 shadow-sm">
                            <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center mt-0.5">
                                <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                            </div>
                            <span class="ml-4 text-slate-700 font-medium">Efisiensi operasional dan optimalisasi biaya</span>
                        </li>
                        <li class="flex items-start bg-white p-4 rounded-xl border border-slate-100 shadow-sm">
                            <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center mt-0.5">
                                <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                            </div>
                            <span class="ml-4 text-slate-700 font-medium">Kualitas barang terjamin via Quality Control</span>
                        </li>
                        <li class="flex items-start bg-white p-4 rounded-xl border border-slate-100 shadow-sm">
                            <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center mt-0.5">
                                <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                            </div>
                            <span class="ml-4 text-slate-700 font-medium">Akurasi dan ketepatan waktu pengiriman</span>
                        </li>
                        <li class="flex items-start bg-white p-4 rounded-xl border border-slate-100 shadow-sm">
                            <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center mt-0.5">
                                <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                            </div>
                            <span class="ml-4 text-slate-700 font-medium">Kepatuhan ketat terhadap regulasi hukum</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision & Mission Section -->
    <section class="py-24 bg-slate-50 border-y border-slate-200" data-animate>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Vision -->
                <div class="bg-white p-12 rounded-3xl border border-slate-200 shadow-sm relative overflow-hidden group hover:shadow-md transition-shadow">
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-blue-600"></div>
                    <div class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M15.898 4.045c-3.639 4.853-1.012 10.066 1.886 13.656.299.418-.156.93-.575.63-3.145-2.997-8.648-10.247-4.054-15.484.959-1.068 2.381.556 1.743 1.198zm-4.594 14.215c2.151 1.79 1.858 4.247.595 5.991.157.166.02.456-.282.605-3.406 1.763-7.897-.040-10.058-3.116-.287-.396.099-.788.473-.599 2.254 1.264 4.782 1.896 7.207 1.269.848-.18 1.432.721.065 1.85zm3.491-6.945c1.748.792 2.783 2.688 3.382 4.038.266.614.17 1.185-.374 1.502-.672.425-.918.435-1.537-.085-.923-.784-1.746-2.156-2.871-2.858-.307-.2-.232-.766.125-.901 1.273-.537 1.902-.625 1.275-.696zm2.347-14.042c-.847 1.407-.633 3.215 1.117 5.378 1.272 1.588 2.95 1.579 4.847 1.004.554-.162.902.376.468.745-3.328 2.827-7.635 1.406-9.289-1.962-1.271-2.535-.24-5.716 2.328-7.678.365-.292.89.002.529.513z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Visi Kami</h3>
                    <p class="text-slate-600 leading-relaxed text-lg font-light">
                        {{ $vision }}
                    </p>
                </div>

                <!-- Mission -->
                <div class="bg-white p-12 rounded-3xl border border-slate-200 shadow-sm relative overflow-hidden group hover:shadow-md transition-shadow">
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-emerald-500"></div>
                    <div class="w-14 h-14 bg-emerald-50 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Misi Kami</h3>
                    <p class="text-slate-600 leading-relaxed text-lg font-light">
                        {{ $mission }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values Section -->
    <section id="values" class="py-24 bg-white" data-animate>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-sm font-bold text-blue-600 tracking-wider uppercase mb-3">Core Values</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-slate-900 tracking-tight mb-4">Nilai-Nilai Fundamental</h3>
                <p class="text-lg text-slate-600 font-light">Prinsip kerja yang memandu setiap langkah, keputusan, dan cara kami berinteraksi dengan stakeholder.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6">
                <!-- Kita abaikan warna pelangi dari controller untuk menjaga kesan B2B Profesional -->
                @foreach ($values as $value)
                <div class="group bg-white p-8 rounded-2xl border border-slate-200 hover:border-blue-400 hover:shadow-md transition-all text-center hover:-translate-y-1">
                    <div class="w-14 h-14 mx-auto mb-6 bg-slate-50 border border-slate-100 text-slate-500 rounded-xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20">
                            @if ($value['icon'] == 'heart')
                                <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0l2.828-2.828a6 6 0 00-8.484 0l2.828 2.828zm2.828 2.828a4 4 0 015.656 0l2.828-2.828a6 6 0 00-8.484 0l2.828 2.828zm2.828 2.828a4 4 0 015.656 0l2.828-2.828a6 6 0 00-8.484 0l2.828 2.828z" clip-rule="evenodd" />
                            @elseif ($value['icon'] == 'check-circle')
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            @elseif ($value['icon'] == 'chart-line')
                                <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z" />
                            @elseif ($value['icon'] == 'star')
                                <path fill-rule="evenodd" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" clip-rule="evenodd" />
                            @elseif ($value['icon'] == 'users')
                                <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v4h8v-4zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z" />
                            @endif
                        </svg>
                    </div>
                    <h3 class="font-bold text-slate-900 mb-3">{{ $value['name'] }}</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">{{ $value['description'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Why Different Section -->
    <section class="py-24 bg-slate-50 border-t border-slate-200" data-animate>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-sm font-bold text-blue-600 tracking-wider uppercase mb-3">Keunggulan</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-slate-900 tracking-tight mb-4">Mengapa KMB Berbeda?</h3>
                <p class="text-lg text-slate-600 font-light">Keunggulan kompetitif yang menjadikan kami pilihan prioritas untuk sektor korporasi.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Data statis ini diseragamkan warnanya agar senada -->
                @php
                    $differentiators = [
                        ['title' => 'Pengalaman Terbukti', 'desc' => 'Bertahun-tahun melayani perusahaan dari berbagai sektor dengan track record yang solid dan klien yang puas.'],
                        ['title' => 'Solusi Terintegrasi', 'desc' => 'Dari perencanaan hingga fulfillment, kami menyediakan solusi lengkap tanpa perlu vendor tambahan.'],
                        ['title' => 'Tim Profesional', 'desc' => 'SDM berkualitas dengan keahlian mendalam dalam procurement dan supply chain management.'],
                        ['title' => 'Vendor Terverifikasi', 'desc' => 'Jaringan vendor nasional yang telah melalui proses verifikasi ketat menjamin kualitas.'],
                        ['title' => 'Transparansi Penuh', 'desc' => 'Dashboard real-time dan komunikasi terbuka memastikan Anda selalu tahu status pengadaan.'],
                        ['title' => 'Customer Success', 'desc' => 'Dukungan 24/7 dan dedicated account manager untuk memastikan kepuasan Anda.']
                    ];
                @endphp

                @foreach ($differentiators as $index => $diff)
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200 hover:border-blue-300 transition-colors flex items-start gap-5">
                    <div class="flex-shrink-0 w-12 h-12 bg-blue-50/50 border border-blue-100 text-blue-600 rounded-xl flex items-center justify-center font-bold text-xl">
                        {{ $index + 1 }}
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">{{ $diff['title'] }}</h3>
                        <p class="text-slate-500 leading-relaxed text-sm">{{ $diff['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Final CTA Section -->
    <section class="py-24 bg-slate-900 text-white relative overflow-hidden" data-animate>
        <div class="absolute inset-0 bg-gradient-to-r from-blue-900/50 to-transparent"></div>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <h2 class="text-3xl md:text-5xl font-bold mb-6 tracking-tight">Evolusi Pengadaan Bisnis Anda Dimulai di Sini</h2>
            <p class="text-lg text-slate-400 mb-10 max-w-2xl mx-auto font-light">Bergabunglah dengan ratusan perusahaan enterprise yang telah mempercayakan lini supply chain mereka kepada KMB.</p>
            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-all shadow-sm">
                Jadwalkan Konsultasi
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                </svg>
            </a>
        </div>
    </section>
@endsection