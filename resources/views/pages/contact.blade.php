@extends('layouts.app')

@section('title', 'Hubungi Kami - PT Kita Makmur Bahagia')
@section('meta_description', 'Hubungi PT Kita Makmur Bahagia untuk konsultasi pengadaan. Alamat, telepon, WhatsApp, email, dan form permintaan penawaran.')

@section('content')
    <!-- Hero Section -->
    <section class="min-h-[50vh] pt-32 pb-20 bg-slate-900 text-white relative overflow-hidden flex items-center">
        <!-- Subtle Grid Background -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px]"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10">
            <div class="text-center max-w-3xl mx-auto">
                <h1 class="text-4xl md:text-5xl font-bold mb-6 tracking-tight">Hubungi Tim Kami</h1>
                <p class="text-lg md:text-xl text-slate-400 leading-relaxed font-light">Diskusikan kebutuhan kompleks rantai pasok perusahaan Anda dengan spesialis pengadaan kami.</p>
            </div>
        </div>
    </section>

    <!-- Contact Information Grid -->
    <section class="py-16 bg-white relative -mt-10 z-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Address -->
                <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-slate-900 mb-2">Kantor Pusat</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Griya Melati Mas 2 Blok S1 No. 16<br>
                        Jatimulya, Cilodong<br>
                        Depok, Jawa Barat
                    </p>
                </div>

                <!-- Phone -->
                <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773c.236.456.631 1.08 1.05 1.537.419.456 1.074.95 1.836 1.239.762.288 1.598.29 2.289-.037l.812-.812a1 1 0 011.414 1.414l-.812.812c-.326.327-.801.364-1.298.21-.496-.153-1.02-.537-1.439-.956-.419-.419-.803-.943-.956-1.439-.154-.497-.117-.972.21-1.298l.812-.812a1 1 0 00-.707-1.707h-.465C7.713 9.349 4 13.062 4 17v-2.757l-1.548.773a1 1 0 01-1.06-.54l-.74-4.435A1 1 0 012.153 3h2z" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-slate-900 mb-2">Telepon Langsung</h3>
                    <p class="text-blue-600 font-semibold mb-1">0823 1859 6607</p>
                    <p class="text-sm text-slate-500 font-light">Senin - Jumat: 08:00 - 17:00</p>
                </div>

                <!-- Email -->
                <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-slate-900 mb-2">Surel (Email)</h3>
                    <p class="text-slate-600 text-sm break-all mb-1">kitamakmurbahagia@gmail.com</p>
                    <p class="text-slate-600 text-sm break-all">lenarosiana86@gmail.com</p>
                </div>

                <!-- WhatsApp -->
                <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.67-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.076 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347M12 2a10 10 0 0110 10 10 10 0 01-10 10c-1.972 0-3.805-.572-5.342-1.547L2 22l1.62-4.5A9.954 9.954 0 012 12C2 6.477 6.477 2 12 2z" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-slate-900 mb-2">Layanan Cepat</h3>
                    <p class="text-emerald-600 font-semibold mb-1">WhatsApp Business</p>
                    <p class="text-sm text-slate-500 font-light">Tersedia 24/7</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content Form & Info -->
    <section class="py-16 bg-slate-50 border-t border-slate-200" data-animate>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">
                
                <!-- Contact Form (Takes 3 columns) -->
                <div class="lg:col-span-3">
                    <div class="bg-white p-10 rounded-3xl border border-slate-200 shadow-sm">
                        <div class="mb-8">
                            <h2 class="text-2xl font-bold text-slate-900 mb-2 tracking-tight">Kirim Permintaan Penawaran</h2>
                            <p class="text-slate-500 text-sm font-light">Lengkapi formulir di bawah ini dan representatif kami akan segera menghubungi Anda.</p>
                        </div>
                        
                        <form action="{{ route('inquiry.store') }}" method="POST" class="space-y-6">
                            @csrf

                            <!-- Validasi Alert & Success Alert jika ada -->
                            @if(session('success'))
                                <div class="bg-emerald-50 text-emerald-700 p-4 rounded-xl border border-emerald-100 mb-6 text-sm flex items-center">
                                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    {{ session('success') }}
                                </div>
                            @endif

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-slate-700 mb-2">Nama Lengkap *</label>
                                    <input type="text" id="name" name="name" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-slate-900 placeholder-slate-400" placeholder="John Doe">
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-medium text-slate-700 mb-2">Email Korporat *</label>
                                    <input type="email" id="email" name="email" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-slate-900 placeholder-slate-400" placeholder="john@perusahaan.com">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-slate-700 mb-2">Nomor Telepon *</label>
                                    <input type="tel" id="phone" name="phone" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-slate-900 placeholder-slate-400" placeholder="08xx xxxx xxxx">
                                </div>
                                <div>
                                    <label for="company" class="block text-sm font-medium text-slate-700 mb-2">Nama Perusahaan *</label>
                                    <input type="text" id="company" name="company" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-slate-900 placeholder-slate-400" placeholder="PT Nama Perusahaan">
                                </div>
                            </div>

                            <div>
                                <label for="subject" class="block text-sm font-medium text-slate-700 mb-2">Subjek Pengadaan *</label>
                                <input type="text" id="subject" name="subject" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-slate-900 placeholder-slate-400" placeholder="Contoh: Pengadaan Server IT 2026">
                            </div>

                            <div>
                                <label for="message" class="block text-sm font-medium text-slate-700 mb-2">Detail Kebutuhan *</label>
                                <textarea id="message" name="message" required rows="5" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-slate-900 placeholder-slate-400 resize-none" placeholder="Deskripsikan spesifikasi, volume, atau timeline yang Anda butuhkan..."></textarea>
                            </div>

                            <button type="submit" class="w-full sm:w-auto px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl transition-all shadow-sm flex items-center justify-center">
                                Kirim Pesan
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Sidebar Info (Takes 2 columns) -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Operational Hours -->
                    <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm">
                        <h3 class="text-xl font-bold text-slate-900 mb-6 flex items-center">
                            <svg class="w-5 h-5 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Jam Operasional
                        </h3>
                        <div class="space-y-4 text-sm">
                            <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                                <span class="font-medium text-slate-700">Senin - Jumat</span>
                                <span class="text-slate-500 bg-slate-100 px-2 py-1 rounded-md">08:00 - 17:00</span>
                            </div>
                            <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                                <span class="font-medium text-slate-700">Sabtu</span>
                                <span class="text-slate-500 bg-slate-100 px-2 py-1 rounded-md">09:00 - 13:00</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="font-medium text-slate-700">Minggu & Libur Nasional</span>
                                <span class="text-rose-500 font-medium bg-rose-50 px-2 py-1 rounded-md">Tutup</span>
                            </div>
                        </div>
                    </div>

                    <!-- Direct Contact Box -->
                    <div class="bg-slate-900 p-8 rounded-3xl border border-slate-800 shadow-sm relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/20 rounded-bl-full blur-2xl pointer-events-none"></div>
                        <h3 class="text-xl font-bold text-white mb-3 relative z-10">Butuh Respons Cepat?</h3>
                        <p class="text-slate-400 text-sm mb-6 font-light leading-relaxed relative z-10">
                            Gunakan jalur komunikasi langsung kami untuk kebutuhan pengadaan mendesak.
                        </p>
                        <a href="https://wa.me/6282318596607?text=Halo%20KMB%2C%20saya%20mewakili%20perusahaan%20dan%20ingin%20berkonsultasi%20mengenai%20pengadaan."
                           target="_blank"
                           rel="noopener noreferrer"
                           class="w-full inline-flex justify-center items-center px-6 py-3 bg-emerald-500 hover:bg-emerald-600 text-white font-medium rounded-xl transition-all relative z-10">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.67-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.076 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347M12 2a10 10 0 0110 10 10 10 0 01-10 10c-1.972 0-3.805-.572-5.342-1.547L2 22l1.62-4.5A9.954 9.954 0 012 12C2 6.477 6.477 2 12 2z" />
                            </svg>
                            Hubungi via WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-24 bg-white" data-animate>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-sm font-bold text-blue-600 tracking-wider uppercase mb-3">FAQ</h2>
                <h3 class="text-3xl font-bold text-slate-900 tracking-tight">Pertanyaan Umum</h3>
            </div>

            <div class="space-y-4">
                @foreach ($faqs as $index => $faq)
                <div class="border border-slate-200 rounded-2xl overflow-hidden hover:border-blue-300 transition-colors bg-white">
                    <button class="faq-trigger w-full px-8 py-5 flex items-center justify-between text-left focus:outline-none" data-faq="{{ $index }}">
                        <h3 class="font-semibold text-slate-800 text-lg pr-4">{{ $faq['question'] }}</h3>
                        <div class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center flex-shrink-0 transition-transform duration-300 ease-in-out">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </button>
                    <div class="faq-content hidden px-8 pb-6 pt-2" data-faq="{{ $index }}">
                        <p class="text-slate-600 leading-relaxed font-light">{{ $faq['answer'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.faq-trigger').forEach(trigger => {
                trigger.addEventListener('click', function() {
                    const faqIndex = this.getAttribute('data-faq');
                    const content = document.querySelector(`.faq-content[data-faq="${faqIndex}"]`);
                    const iconContainer = this.querySelector('div');
                    const icon = this.querySelector('svg');
                    
                    // Cek apakah yang diklik sudah terbuka
                    const isOpen = !content.classList.contains('hidden');
                    
                    // Tutup semua FAQ
                    document.querySelectorAll('.faq-content').forEach(item => {
                        item.classList.add('hidden');
                    });
                    
                    // Reset semua icon ke panah bawah (M19 9l-7 7-7-7)
                    document.querySelectorAll('.faq-trigger svg path').forEach(path => {
                        path.setAttribute('d', 'M19 9l-7 7-7-7');
                    });
                    document.querySelectorAll('.faq-trigger div').forEach(div => {
                        div.classList.remove('bg-blue-600', 'text-white');
                        div.classList.add('bg-slate-50', 'text-blue-600');
                    });
                    
                    // Jika sebelumnya tertutup, maka buka
                    if (!isOpen) {
                        content.classList.remove('hidden');
                        icon.querySelector('path').setAttribute('d', 'M5 15l7-7 7 7'); // Panah atas
                        iconContainer.classList.remove('bg-slate-50', 'text-blue-600');
                        iconContainer.classList.add('bg-blue-600', 'text-white');
                    }
                });
            });
        });
    </script>
@endsection