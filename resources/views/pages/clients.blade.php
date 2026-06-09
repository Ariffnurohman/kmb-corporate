@extends('layouts.app')

@section('title', 'Klien Kami - PT Kita Makmur Bahagia')
@section('meta_description', 'Daftar klien dan mitra bisnis PT Kita Makmur Bahagia. Testimoni dan case studies dari perusahaan terkemuka di berbagai industri.')

@section('content')
    <!-- Hero Section -->
    <section class="min-h-[50vh] pt-32 pb-20 bg-slate-900 text-white relative overflow-hidden flex items-center">
        <!-- Subtle Grid Background -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px]"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10">
            <div class="text-center max-w-3xl mx-auto">
                <h1 class="text-4xl md:text-5xl font-bold mb-6 tracking-tight">Klien & Mitra Kami</h1>
                <p class="text-lg md:text-xl text-slate-400 leading-relaxed font-light">Membangun ekosistem pengadaan yang tangguh bersama perusahaan-perusahaan terkemuka dari berbagai sektor industri esensial.</p>
            </div>
        </div>
    </section>

    <!-- Client Directory Section -->
    <section class="py-24 bg-white" data-animate>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-sm font-bold text-blue-600 tracking-wider uppercase mb-3">Portofolio Klien</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-slate-900 tracking-tight mb-4">Dipercaya oleh Industri Terdepan</h3>
                <p class="text-lg text-slate-600 font-light">Kami bangga menjadi bagian dari kesuksesan operasional mitra-mitra strategis kami.</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach ($clients as $client)
                <div class="group bg-white p-8 rounded-2xl border border-slate-200 hover:border-blue-400 hover:shadow-md transition-all text-center hover:-translate-y-1">
                    <div class="w-14 h-14 mx-auto mb-5 bg-slate-50 border border-slate-100 text-slate-400 rounded-xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 2a1 1 0 011-1h8a1 1 0 011 1v1h1a2 2 0 012 2v2h1a1 1 0 110 2h-1v3h1a1 1 0 110 2h-1v3h1a1 1 0 110 2h-1v1a2 2 0 01-2 2h-1v1a1 1 0 11-2 0v-1H8v1a1 1 0 11-2 0v-1H5a2 2 0 01-2-2v-1H2a1 1 0 110-2h1v-3H2a1 1 0 110-2h1V7H2a1 1 0 112 0h1V6a2 2 0 012-2h1V2zM6 6h8v8H6V6z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-slate-900 mb-2">{{ $client['name'] }}</h3>
                    <p class="text-xs text-blue-600 font-semibold uppercase tracking-widest">{{ $client['industry'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-24 bg-slate-50 border-y border-slate-200" data-animate>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-sm font-bold text-blue-600 tracking-wider uppercase mb-3">Testimoni</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-slate-900 tracking-tight mb-4">Pengalaman Klien Kami</h3>
                <p class="text-lg text-slate-600 font-light">Validasi atas komitmen kami terhadap kualitas layanan dan kepuasan pelanggan korporat.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach ($testimonials as $testimonial)
                <div class="bg-white p-10 rounded-3xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow relative">
                    <!-- Decorative Quote Mark -->
                    <div class="absolute top-8 right-8 text-slate-100 opacity-50 pointer-events-none">
                        <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                        </svg>
                    </div>

                    <div class="flex items-center mb-6 relative z-10">
                        <div class="w-14 h-14 bg-blue-50 border border-blue-100 text-blue-600 rounded-2xl flex items-center justify-center font-bold text-xl uppercase">
                            {{ substr($testimonial['name'], 0, 1) }}
                        </div>
                        <div class="ml-4">
                            <p class="font-bold text-slate-900">{{ $testimonial['name'] }}</p>
                            <p class="text-xs text-slate-500 mb-0.5">{{ $testimonial['position'] }}</p>
                            <p class="text-sm font-semibold text-blue-600">{{ $testimonial['company'] }}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center mb-4 relative z-10">
                        @for ($i = 0; $i < $testimonial['rating']; $i++)
                        <svg class="w-5 h-5 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        @endfor
                    </div>
                    <p class="text-slate-600 font-light leading-relaxed relative z-10">"{{ $testimonial['message'] }}"</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Success Metrics Section -->
    <section class="py-24 bg-slate-900 text-white relative overflow-hidden" data-animate>
        <!-- Subtle Grid Background -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px]"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-blue-900/20 to-emerald-900/20"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-sm font-bold text-blue-400 tracking-wider uppercase mb-3">Dampak Nyata</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-white tracking-tight">Performa Terukur KMB</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12 divide-y md:divide-y-0 md:divide-x divide-slate-800">
                <div class="text-center pt-8 md:pt-0">
                    <div class="text-5xl font-bold text-blue-400 mb-3 tracking-tight">25%</div>
                    <p class="text-lg font-medium text-slate-200">Reduksi Biaya</p>
                    <p class="text-sm text-slate-500 mt-2 font-light">Rata-rata efisiensi biaya procurement klien</p>
                </div>
                <div class="text-center pt-8 md:pt-0">
                    <div class="text-5xl font-bold text-blue-400 mb-3 tracking-tight">99%</div>
                    <p class="text-lg font-medium text-slate-200">Akurasi Delivery</p>
                    <p class="text-sm text-slate-500 mt-2 font-light">Tingkat ketepatan logistik dan pengiriman</p>
                </div>
                <div class="text-center pt-8 md:pt-0">
                    <div class="text-5xl font-bold text-blue-400 mb-3 tracking-tight">30%</div>
                    <p class="text-lg font-medium text-slate-200">Akselerasi Proses</p>
                    <p class="text-sm text-slate-500 mt-2 font-light">Peningkatan kecepatan eksekusi pengadaan</p>
                </div>
                <div class="text-center pt-8 md:pt-0">
                    <div class="text-5xl font-bold text-blue-400 mb-3 tracking-tight">4.9/5</div>
                    <p class="text-lg font-medium text-slate-200">Kepuasan Klien</p>
                    <p class="text-sm text-slate-500 mt-2 font-light">Rating evaluasi rata-rata dari klien KMB</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 bg-white border-b border-slate-200" data-animate>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-5xl font-bold text-slate-900 mb-6 tracking-tight">Bergabunglah dengan Klien Kami</h2>
            <p class="text-lg text-slate-600 mb-10 max-w-2xl mx-auto font-light">Rasakan transformasi proses procurement yang transparan, aman, dan dapat diandalkan untuk menunjang skala operasi Anda.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-all shadow-sm">
                    Minta Konsultasi
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </a>
                <a href="https://wa.me/6282318596607" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center px-8 py-3.5 border border-slate-200 text-slate-700 hover:bg-slate-50 font-medium rounded-lg transition-all">
                    Hubungi via WhatsApp
                </a>
            </div>
        </div>
    </section>
@endsection

```