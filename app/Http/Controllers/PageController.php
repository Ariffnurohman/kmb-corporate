<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $data = [
            'title' => 'Home - PT Kita Makmur Bahagia',
            'services' => $this->getServices(),
            'products' => $this->getProductCategories(),
            'clients' => $this->getClients(),
            'values' => $this->getCoreValues(),
            'stats' => $this->getBusinessStats(),
            'testimonials' => $this->getTestimonials(),
            'why_choose' => $this->getWhyChoose(),
            'process' => $this->getProcurementProcess(),
            'industries' => $this->getIndustries(),
        ];

        return view('pages.home', $data);
        
    }

    public function about()
    {
        $data = [
            'title' => 'Tentang Kami - PT Kita Makmur Bahagia',
            'values' => $this->getCoreValues(),
            'vision' => 'Menjadi perusahaan kelas dunia dalam penyediaan kebutuhan industri dan kelengkapannya dengan memberikan pelayanan, kualitas, dan nilai terbaik untuk kepuasan pelanggan yang sesungguhnya.',
            'mission' => 'Memberikan pelayanan sepenuh hati dan selalu mengembangkan kemampuan SDM yang profesional berdasarkan nilai-nilai perusahaan dengan menjadikan kepuasan pelanggan sebagai prioritas utama.',
        ];

        return view('pages.about', $data);
    }

    public function services()
    {
        $data = [
            'title' => 'Produk & Layanan - PT Kita Makmur Bahagia',
            'services' => $this->getServices(),
            'products' => $this->getProductCategories(),
            'clients' => $this->getClients(),
        ];

        return view('pages.services', $data);
    }

    public function clients()
    {
        $data = [
            'title' => 'Klien Kami - PT Kita Makmur Bahagia',
            'clients' => $this->getClients(),
            'testimonials' => $this->getTestimonials(),
        ];

        return view('pages.clients', $data);
    }

    public function contact()
    {
        $data = [
            'title' => 'Hubungi Kami - PT Kita Makmur Bahagia',
            'faqs' => $this->getFAQs(),
        ];

        return view('pages.contact', $data);
    }

    public function storeInquiry(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'company' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // TODO: Simpan ke database nanti
        // Inquiry::create($validated);

        return redirect()->back()->with('success', 'Pesan Anda telah dikirim. Kami akan menghubungi Anda segera.');
    }

    private function getServices()
    {
        return [
            [
                'id' => 1,
                'name' => 'Procure One',
                'type' => 'Sistem Procurement Managed Service',
                'description' => 'Solusi pengadaan terintegrasi dari perencanaan, pembelian, hingga distribusi dengan dashboard real-time dan transparansi penuh.',
                'icon' => 'chart-bar',
                'color' => 'blue',
            ],
            [
                'id' => 2,
                'name' => 'Supply Nation',
                'type' => 'Vendor Sourcing & Approval Network',
                'description' => 'Jaringan vendor nasional terverifikasi untuk kebutuhan pengadaan cepat, berkualitas, dan terpercaya.',
                'icon' => 'network',
                'color' => 'green',
            ],
            [
                'id' => 3,
                'name' => 'Trade Desk',
                'type' => 'Pengadaan Barang Umum',
                'description' => 'Peralatan kantor, ATK, inventaris, elektronik, furniture, printer, laptop, dan device dengan harga kompetitif.',
                'icon' => 'shopping-cart',
                'color' => 'purple',
            ],
            [
                'id' => 4,
                'name' => 'Capex Line',
                'type' => 'Pengadaan Barang Khusus Proyek',
                'description' => 'Mesin, tools industri, dan kebutuhan proyek konstruksi ringan hingga sedang dengan spesifikasi teknis.',
                'icon' => 'cog',
                'color' => 'orange',
            ],
            [
                'id' => 5,
                'name' => 'Logistic Execution',
                'type' => 'Distribusi & Fulfillment',
                'description' => 'Pengiriman, pergudangan, dan fullchain logistic supply untuk memastikan barang sampai tepat waktu.',
                'icon' => 'truck',
                'color' => 'red',
            ],
        ];
    }

    private function getProductCategories()
    {
        return [
            ['name' => 'Abrasives', 'icon' => 'abrasive.png'],
            ['name' => 'Cutting Tools', 'icon' => 'cutting-tools.jpeg'],
            ['name' => 'Hand Tools', 'icon' => 'tools-set.jpeg'],
            ['name' => 'Power Tools', 'icon' => 'power-tools.jpg'],
            ['name' => 'Safety Equipment', 'icon' => 'safety.jpeg'],
            ['name' => 'Measuring & Inspection Tools', 'icon' => 'Measuring & Inspection Tools.jpg'],
        ];
    }

    private function getClients()
    {
        return [
            ['name' => 'PT Adhi Karya (Persero) Tbk', 'industry' => 'Konstruksi', 'logo' => 'Adhi_Karya.png'],
            ['name' => 'PT Sinar Cerah Sempurna', 'industry' => 'Industri', 'logo' => 'logo-scs.png'],
            ['name' => 'PT Nindya Karya', 'industry' => 'Konstruksi', 'logo' => 'logo-nindya-karya.png'],
            ['name' => 'Penta Architecture', 'industry' => 'Desain & Arsitektur', 'logo' => 'logo-penta.jpg'],
            ['name' => 'Jaya CM', 'industry' => 'Manufaktur', 'logo' => 'jayacm.png'],
            ['name' => 'OC Global', 'industry' => 'Perdagangan', 'logo' => 'OCG-logo-light-2.png'],
            ['name' => 'PT Alpha Buana Supplies', 'industry' => 'Perdagangan', 'logo' => 'pt-alpha.jpg'],
            ['name' => 'Asia Petrocom Services', 'industry' => 'Perdagangan', 'logo' => 'aps.png'],
            ['name' => 'PT Ragam Energi Solusi', 'industry' => 'Perdagangan', 'logo' => 'ragam.png'],
            ['name' => 'Pandawa Teknik Sintesa', 'industry' => 'Perdagangan', 'logo' => null ],
            ['name' => 'Tunas Jaya Teknik', 'industry' => 'Perdagangan', 'logo' => 'tunas-jaya-teknik.png'],
            ['name' => 'Teknikindo', 'industry' => 'Perdagangan', 'logo' => 'teknikindo.png'],
            ['name' => 'Alphasains Dinamika', 'industry' => 'Perdagangan', 'logo' => 'alphasains-dinamika.png'],
            ['name' => 'PT Arita Prima Indonesia Tbk', 'industry' => 'Perdagangan', 'logo' => 'arita.png'],
            ['name' => 'PT Bina Mitra Artha', 'industry' => 'Perdagangan', 'logo' => 'bina-mitra-artha.png'],
            ['name' => 'Eterna Industrian Automation', 'industry' => 'Perdagangan', 'logo' => 'eterna.png'],
            ['name' => 'Exspan Petrogas Intranusa', 'industry' => 'Perdagangan', 'logo' => 'epi.png'],
            ['name' => 'PT Zaen Arya Jaya Kargo', 'industry' => 'Perdagangan', 'logo' => 'zajk.png'],
            ['name' => 'Sentra Sarana Teknik', 'industry' => 'Perdagangan', 'logo' => 'sentra-sarana-teknik.png'],
            ['name' => 'Marunda Center Terminal', 'industry' => 'Perdagangan', 'logo' => 'marunda.png'],
        ];
    }

    private function getCoreValues()
    {
        return [
            [
                'name' => 'Harmonis',
                'description' => 'Membangun kerjasama yang saling menguntungkan dan harmonis dengan semua stakeholder.',
                'icon' => 'heart',
                'color' => 'red',
            ],
            [
                'name' => 'Integritas',
                'description' => 'Bertindak jujur, transparan, dan sesuai dengan komitmen yang telah diberikan.',
                'icon' => 'check-circle',
                'color' => 'green',
            ],
            [
                'name' => 'Disiplin',
                'description' => 'Menjalankan setiap tugas dengan tertib, teratur, dan sesuai standar yang berlaku.',
                'icon' => 'chart-line',
                'color' => 'blue',
            ],
            [
                'name' => 'Usaha Terbaik',
                'description' => 'Memberikan yang terbaik dalam setiap aspek pekerjaan dan pelayanan.',
                'icon' => 'star',
                'color' => 'yellow',
            ],
            [
                'name' => 'Peduli',
                'description' => 'Menunjukkan kepedulian terhadap pelanggan, karyawan, dan lingkungan sekitar.',
                'icon' => 'users',
                'color' => 'purple',
            ],
        ];
    }

    private function getBusinessStats()
    {
        return [
            ['label' => 'Klien Puas', 'value' => 100, 'icon' => 'users'],
            ['label' => 'Proyek Selesai', 'value' => 500, 'icon' => 'check-circle'],
            ['label' => 'Vendor Terverifikasi', 'value' => 50, 'icon' => 'shield-check'],
            ['label' => 'Tahun Pengalaman', 'value' => 10, 'icon' => 'calendar'],
        ];
    }

    private function getTestimonials()
    {
        return [
            [
                'name' => 'Budi Santoso',
                'position' => 'Direktur Procurement',
                'company' => 'PT Adhi Karya',
                'message' => 'KMB adalah mitra terpercaya kami dalam mengelola pengadaan barang. Transparansi dan ketepatan waktu mereka luar biasa.',
                'rating' => 5,
            ],
            [
                'name' => 'Siti Nurhaliza',
                'position' => 'Supply Chain Manager',
                'company' => 'PT Ragam Energi Solusi',
                'message' => 'Layanan end-to-end KMB telah membantu kami menghemat biaya operasional hingga 25% dengan kualitas terjamin.',
                'rating' => 5,
            ],
            [
                'name' => 'Rinto Harahap',
                'position' => 'Operations Manager',
                'company' => 'Pandawa Teknik Sintesa',
                'message' => 'Tim KMB sangat responsif dan profesional. Kami sangat puas dengan layanan vendor management mereka.',
                'rating' => 5,
            ],
        ];
    }

    private function getWhyChoose()
    {
        return [
            [
                'title' => 'Proses Transparansi Penuh',
                'description' => 'Setiap proses pengadaan dapat dilacak real-time dengan dashboard terintegrasi.',
                'icon' => 'eye',
            ],
            [
                'title' => 'Vendor Terverifikasi',
                'description' => 'Semua vendor melalui proses verifikasi ketat menjamin kualitas dan kredibilitas.',
                'icon' => 'shield-check',
            ],
            [
                'title' => 'Pengiriman Tepat Waktu',
                'description' => 'Jaringan logistik nasional memastikan barang tiba sesuai jadwal yang disepakati.',
                'icon' => 'truck',
            ],
            [
                'title' => 'Kualitas Terkontrol',
                'description' => 'Quality control berlapis menjamin setiap item memenuhi spesifikasi yang diinginkan.',
                'icon' => 'check-circle',
            ],
            [
                'title' => 'Solusi Customizable',
                'description' => 'Menyesuaikan layanan sesuai kebutuhan spesifik bisnis dan industri Anda.',
                'icon' => 'cog',
            ],
            [
                'title' => 'Dukungan 24/7',
                'description' => 'Tim customer success kami siap membantu setiap pertanyaan dan kebutuhan Anda.',
                'icon' => 'phone',
            ],
        ];
    }

    private function getProcurementProcess()
    {
        return [
            [
                'step' => 1,
                'title' => 'Perencanaan & Requirement',
                'description' => 'Analisis kebutuhan dan perencanaan detail dengan klien untuk memastikan akurasi.',
            ],
            [
                'step' => 2,
                'title' => 'Sourcing & Vendor Selection',
                'description' => 'Pencarian vendor terbaik dan proses seleksi sesuai kriteria kualitas.',
            ],
            [
                'step' => 3,
                'title' => 'Negotiation & Approval',
                'description' => 'Negosiasi harga dan syarat, perolehan approval dari klien.',
            ],
            [
                'step' => 4,
                'title' => 'Purchase Order & Execution',
                'description' => 'Pembuatan PO dan koordinasi eksekusi pengadaan dengan vendor.',
            ],
            [
                'step' => 5,
                'title' => 'Quality Control & Delivery',
                'description' => 'Inspeksi kualitas barang dan koordinasi pengiriman.',
            ],
            [
                'step' => 6,
                'title' => 'Fulfillment & Support',
                'description' => 'Penerimaan barang, dokumentasi lengkap, dan follow-up kepuasan.',
            ],
        ];
    }

    private function getIndustries()
    {
        return [
            ['name' => 'Pemerintah', 'description' => 'Mendukung kebutuhan procurement pemerintah sesuai regulasi.', 'icon' => 'building-office'],
            ['name' => 'BUMN', 'description' => 'Partner strategis untuk efisiensi operasional BUMN.', 'icon' => 'chart-bar'],
            ['name' => 'Korporasi Enterprise', 'description' => 'Solusi kompleks untuk perusahaan besar multinasional.', 'icon' => 'building-storefront'],
            ['name' => 'Industri Manufaktur', 'description' => 'Penyediaan parts dan tools produksi berkualitas.', 'icon' => 'wrench-screwdriver'],
            ['name' => 'Energi & Konstruksi', 'description' => 'Equipment dan material berkualitas untuk proyek besar.', 'icon' => 'bolt'],
            ['name' => 'Retail & Distribusi', 'description' => 'Inventory management terintegrasi untuk distribusi.', 'icon' => 'shopping-bag'],
        ];
    }

    private function getFAQs()
    {
        return [
            [
                'question' => 'Bagaimana cara memulai kerjasama dengan KMB?',
                'answer' => 'Hubungi kami melalui WhatsApp, email, atau isi form permintaan penawaran. Tim kami akan melakukan konsultasi gratis untuk memahami kebutuhan Anda.',
            ],
            [
                'question' => 'Apakah KMB melayani pengadaan barang dalam jumlah besar?',
                'answer' => 'Ya, KMB berpengalaman melayani pengadaan dalam skala besar untuk perusahaan korporasi, BUMN, dan pemerintah.',
            ],
            [
                'question' => 'Berapa lama proses pengadaan biasanya?',
                'answer' => 'Waktu proses tergantung kompleksitas kebutuhan. Umumnya 5-10 hari kerja untuk pengadaan standar, lebih cepat untuk barang yang sudah tersedia.',
            ],
            [
                'question' => 'Apakah KMB menyediakan layanan vendor management?',
                'answer' => 'Ya, kami menyediakan layanan Supply Nation untuk vendor sourcing dan vendor management yang terverifikasi.',
            ],
            [
                'question' => 'Bagaimana transparansi dalam proses pengadaan?',
                'answer' => 'Semua proses dapat dilacak melalui dashboard Procure One dengan update real-time dari sourcing hingga fulfillment.',
            ],
            [
                'question' => 'Apakah KMB menjamin kualitas barang?',
                'answer' => 'Ya, kami melakukan quality control berlapis dan semua vendor telah melalui proses verifikasi ketat.',
            ],
        ];
    }

    public function kirimWhatsApp(Request $request)
    {
        // 1. Validasi input dari form (sesuaikan nama field-nya)
        $request->validate([
            'name'    => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'required|string',
            'message' => 'required|string',
        ]);

        // 2. ATUR NOMOR WHATSAPP ADMIN DI SINI (Gunakan kode negara, misal: 62812xxx)
        $nomorAdmin = env('WA_ADMIN_NUMBER', '6281234567890'); 

        // 3. Format susunan teks pesan WhatsApp (menggunakan bold (*) dan baris baru (\n))
        $pesan = "*Permintaan Penawaran - PT Kita Makmur Bahagia*\n";
        $pesan .= "--------------------------------------------------\n\n";
        $pesan .= "*Nama Pengirim:* " . $request->name . "\n";
        $pesan .= "*Perusahaan:* " . ($request->company ?? '-') . "\n";
        $pesan .= "*Email:* " . $request->email . "\n";
        $pesan .= "*No. HP/WhatsApp:* " . $request->phone . "\n\n";
        $pesan .= "*Detail Kebutuhan / Pesan:*\n" . $request->message . "\n\n";
        $pesan .= "--------------------------------------------------\n";
        $pesan .= "_Dikirim otomatis melalui Form Website KMB_";

        // 4. Encode text agar aman digunakan di URL browser
        $urlWhatsApp = "https://api.whatsapp.com/send?phone=" . $nomorAdmin . "&text=" . urlencode($pesan);

        // 5. Alihkan user langsung ke WhatsApp aplikasi / web
        return redirect()->away($urlWhatsApp);
    }

}
