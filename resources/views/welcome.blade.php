<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>e-Retribusi Daerah | Portal Digital Retribusi Perikanan Maluku</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
        }

        /* Running Text Styles */
        .marquee-container {
            width: 100%;
            overflow: hidden;
            background: #1e293b; /* Slate 800 */
            color: #f8fafc;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .marquee-content {
            display: inline-block;
            white-space: nowrap;
            padding-left: 100%;
            animation: marquee 45s linear infinite;
        }

        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }

        /* Hero Visual Styles */
        .infographic-container {
            position: relative;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .info-slide {
            position: absolute;
            opacity: 0;
            transform: scale(0.95);
            transition: all 1s cubic-bezier(0.16, 1, 0.3, 1);
            width: 100%;
            pointer-events: none;
        }

        .info-slide.active {
            opacity: 1;
            transform: scale(1);
            pointer-events: auto;
        }

        /* Glassmorphism & Depth */
        .glass-panel {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .hidden-section {
            display: none;
        }

        /* Transitions */
        .fade-in {
            animation: fadeIn 0.8s ease-out forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes float-subtle {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        .float-anim {
            animation: float-subtle 6s ease-in-out infinite;
        }

        @keyframes draw {
            to { stroke-dashoffset: 0; }
        }

        .animate-draw {
            stroke-dasharray: 1000;
            stroke-dashoffset: 1000;
            animation: draw 3s ease-out forwards;
        }

        /* Chart Animations */
        .chart-bar {
            transition: height 1.5s cubic-bezier(0.16, 1, 0.3, 1);
        }
    </style>
</head>
<body class="text-slate-900 overflow-x-hidden">

    <nav class="bg-white/80 backdrop-blur-md border-b border-slate-200 sticky top-0 z-[100] transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center cursor-pointer group" onclick="switchPage('landing')">
                    <div>
                        <h1 class="text-xl font-extrabold text-[#0f172a] leading-none tracking-tight uppercase group-hover:text-blue-900 transition-colors">e-Retribusi Daerah</h1>
                        <p class="text-[9px] text-blue-600 font-bold tracking-[0.2em] uppercase mt-1">DKP maluku Portal digital</p>
                    </div>
                </div>
                
                <div class="hidden md:flex items-center space-x-10">
                    <button onclick="switchPage('landing')" class="text-xs font-bold text-slate-500 hover:text-[#0f172a] transition uppercase tracking-widest">Beranda</button>
                    <button onclick="scrollToSection('statistik')" class="text-xs font-bold text-slate-500 hover:text-[#0f172a] transition uppercase tracking-widest">Tentang Sistem</button>
                    <button onclick="scrollToSection('potensi')" class="text-xs font-bold text-slate-500 hover:text-[#0f172a] transition uppercase tracking-widest">Data & Potensi</button>
                    <button onclick="scrollToSection('layanan')" class="text-xs font-bold text-slate-500 hover:text-[#0f172a] transition uppercase tracking-widest">Layanan</button>
                    <a href="/retribusi" class="text-xs font-bold text-slate-500 hover:text-[#0f172a] transition uppercase tracking-widest">
    pembayaran Restribusi
</a>
                    <button onclick="switchPage('dashboard')" class="bg-[#0f172a] hover:bg-blue-900 text-white px-6 py-2.5 rounded-xl font-bold shadow-lg transition-all transform hover:-translate-y-0.5 active:scale-95 text-xs flex items-center gap-2 uppercase tracking-widest">
                        Portal Digital
                    </button>
                </div>
                
                <div class="flex items-center md:hidden">
                    <button onclick="toggleMobileMenu()" class="text-slate-600 text-2xl p-2"><i class="fa-solid fa-bars-staggered"></i></button>
                </div>
            </div>
        </div>
    </nav>

    <div class="marquee-container z-50">
        <div class="marquee-content">
            <span class="px-4 text-xs font-bold uppercase tracking-[0.15em] text-slate-200">
                Digitalisasi Sistem Pembayaran Dinas Kelautan dan Perikanan, Memudahkan Layanan, Transparan, dan Akuntabel. 
                <span class="mx-8 text-blue-500">|</span>
                Mari Berkontribusi Membangun Daerah demi Kesejahteraan Rakyat dan Kemajuan Ekonomi Sektor Kelautan
                <span class="mx-8 text-blue-500">|</span>
                Layanan Digital e-Retribusi Daerah: Transparan, Aman, dan Cepat Berbasis Teknologi 4.0.
                <span class="mx-8 text-blue-500">|</span>
            </span>
        </div>
    </div>

    <main id="landing-page" class="fade-in">
        
        <section class="relative min-h-[90vh] bg-[#0f172a] flex items-center overflow-hidden">
            <div class="absolute inset-0 z-0">
                <div class="absolute top-0 right-0 w-[800px] h-[800px] bg-blue-500/10 rounded-full blur-[120px] -translate-y-1/2 translate-x-1/2"></div>
                <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-cyan-500/5 rounded-full blur-[100px] translate-y-1/2 -translate-x-1/2"></div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full h-full py-20">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    
                    <div>
                        <div class="inline-flex items-center gap-3 px-4 py-1.5 rounded-full bg-blue-500/10 border border-blue-400/20 text-blue-400 text-[10px] font-bold uppercase tracking-[0.3em] mb-8">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-400 animate-pulse"></span> e-Retribusi Daerah DKP Maluku 2026
                        </div>
                        <h2 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white mb-8 leading-[1.1] tracking-tight">
                            Digitalisasi <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-400">Sistem Pembayaran Retribusi Daerah</span>
                        </h2>
                        <p class="text-lg text-slate-400 mb-12 max-w-xl leading-relaxed">
                            Transformasi tata kelola retribusi perikanan yang transparan, akuntabel, dan berbasis data untuk mewujudkan Maluku sebagai lumbung ikan nasional.
                        </p>
                        <div class="flex flex-wrap gap-5">
                            <button onclick="switchPage('dashboard')" class="bg-blue-600 hover:bg-blue-500 text-white px-10 py-4 rounded-2xl font-bold shadow-2xl shadow-blue-600/30 transition transform hover:-translate-y-1 active:scale-95">
                                Akses Portal Utama
                            </button>
                            <button onclick="scrollToSection('statistik')" class="bg-white/5 border border-white/10 text-white px-10 py-4 rounded-2xl font-bold hover:bg-white/10 transition backdrop-blur-md">
                                Lihat Info Sistem
                            </button>
                        </div>
                    </div>

                    <div class="relative h-[450px] md:h-[550px] w-full flex items-center justify-center">
                        <div class="infographic-container w-full h-full">
                            
                            <div class="info-slide active" id="hero-slide-1">
                                <div class="float-anim text-center">
                                    <div class="relative inline-block mb-10">
                                        <svg viewBox="0 0 200 200" class="w-64 h-64 md:w-80 md:h-80 mx-auto">
                                            <circle cx="100" cy="100" r="90" fill="none" stroke="#1e293b" stroke-width="12" />
                                            <circle cx="100" cy="100" r="90" fill="none" stroke="#3b82f6" stroke-width="12" stroke-dasharray="565" stroke-dashoffset="40" class="animate-draw" />
                                        </svg>
                                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                                            <span class="text-5xl font-extrabold text-white">92.4<span class="text-blue-400 text-2xl">%</span></span>
                                        </div>
                                    </div>
                                    <div class="glass-panel p-6 rounded-[2rem] max-w-sm mx-auto">
                                        <h4 class="text-blue-400 font-bold uppercase tracking-widest text-xs mb-2">Wilayah Perairan</h4>
                                        <p class="text-white text-sm opacity-80 leading-relaxed">Dominasi wilayah laut menjadikan Maluku pusat perikanan strategis Indonesia.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="info-slide" id="hero-slide-2">
                                <div class="float-anim text-center">
                                    <div class="relative inline-block mb-10">
                                        <div class="flex items-end gap-3 h-64 md:h-80 pb-10 px-10 border-b border-slate-700">
                                            <div class="w-12 bg-blue-900/40 border border-blue-500/30 rounded-t-xl h-[40%] transition-all duration-1000"></div>
                                            <div class="w-12 bg-blue-800/60 border border-blue-500/40 rounded-t-xl h-[65%] transition-all duration-1000"></div>
                                            <div class="w-12 bg-blue-600 border border-blue-400 rounded-t-xl h-[95%] transition-all duration-1000"></div>
                                            <div class="w-12 bg-cyan-500 border border-cyan-300 rounded-t-xl h-[80%] transition-all duration-1000"></div>
                                        </div>
                                        <div class="absolute top-0 right-0">
                                            <span class="text-cyan-400 font-bold text-4xl">+24.5<span class="text-xl">%</span></span>
                                        </div>
                                    </div>
                                    <div class="glass-panel p-6 rounded-[2rem] max-w-sm mx-auto">
                                        <h4 class="text-cyan-400 font-bold uppercase tracking-widest text-xs mb-2">Peningkatan PAD</h4>
                                        <p class="text-white text-sm opacity-80 leading-relaxed">Target kenaikan pendapatan daerah sektor perikanan tahun 2026.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="info-slide" id="hero-slide-3">
                                <div class="float-anim text-center">
                                    <div class="relative inline-block mb-10">
                                        <div class="w-64 h-64 md:w-80 md:h-80 mx-auto rounded-full border-2 border-dashed border-blue-500/30 flex items-center justify-center">
                                            <div class="w-48 h-48 rounded-full bg-blue-600/10 flex items-center justify-center animate-pulse">
                                                <i class="fa-solid fa-server text-6xl text-blue-400"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="glass-panel p-6 rounded-[2rem] max-w-sm mx-auto">
                                        <h4 class="text-blue-400 font-bold uppercase tracking-widest text-xs mb-2">Integrasi Gateway</h4>
                                        <p class="text-white text-sm opacity-80 leading-relaxed">Sistem terhubung langsung dengan Bank Maluku & QRIS Nasional.</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="absolute bottom-10 left-1/2 -translate-x-1/2 flex flex-col items-center gap-4">
                <div class="flex gap-2">
                    <div class="hero-dot w-8 h-1.5 bg-blue-600 rounded-full transition-all duration-500" id="dot-1"></div>
                    <div class="hero-dot w-2 h-1.5 bg-slate-700 rounded-full transition-all duration-500" id="dot-2"></div>
                    <div class="hero-dot w-2 h-1.5 bg-slate-700 rounded-full transition-all duration-500" id="dot-3"></div>
                </div>
            </div>
        </section>

        <section id="statistik" class="py-32 bg-[#f8fafc] relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row gap-20 items-center">
                    
                    <div class="lg:w-1/2">
                        <span class="text-blue-600 font-extrabold tracking-[0.4em] text-[10px] uppercase block mb-6">Efisiensi Digital</span>
                        <h3 class="text-4xl font-extrabold text-[#0f172a] mb-8 leading-tight">Transformasi Pembayaran Retribusi yang Transparan</h3>
                        <p class="text-slate-500 leading-relaxed mb-10">
                            e-Retribusi Daerah menghadirkan sistem monitoring real-time yang menjamin setiap rupiah kontribusi Anda tercatat dan digunakan untuk pembangunan infrastruktur kelautan Maluku.
                        </p>
                        
                        <div class="grid grid-cols-2 gap-8">
                            <div class="flex flex-col">
                                <span class="text-3xl font-extrabold text-[#0f172a] mb-2" id="val-speed">0<span class="text-blue-600">ms</span></span>
                                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Kecepatan Verifikasi</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-3xl font-extrabold text-[#0f172a] mb-2" id="val-accuracy">0<span class="text-blue-600">%</span></span>
                                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Akurasi Data</span>
                            </div>
                        </div>
                    </div>

                    <div class="lg:w-1/2 w-full">
                        <div class="bg-white p-8 md:p-12 rounded-[3rem] shadow-2xl shadow-blue-900/5 border border-slate-100 relative">
                            <div class="absolute top-0 right-0 p-8 opacity-5">
                                <i class="fa-solid fa-chart-line text-[150px]"></i>
                            </div>

                            <h4 class="text-sm font-extrabold text-[#0f172a] mb-10 uppercase tracking-widest flex items-center gap-3">
                                <i class="fa-solid fa-bolt-lightning text-blue-600"></i> Tren Efektivitas Digital
                            </h4>

                            <div class="flex items-end gap-4 h-48 mb-12 px-2">
                                <div class="flex-1 flex flex-col items-center gap-4 group">
                                    <div class="w-full bg-slate-100 rounded-full h-full relative overflow-hidden">
                                        <div class="absolute bottom-0 left-0 w-full bg-blue-900 chart-bar group-hover:bg-blue-600" style="height: 40%"></div>
                                    </div>
                                    <span class="text-[10px] font-bold text-slate-400">JAN</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center gap-4 group">
                                    <div class="w-full bg-slate-100 rounded-full h-full relative overflow-hidden">
                                        <div class="absolute bottom-0 left-0 w-full bg-blue-800 chart-bar group-hover:bg-blue-600" style="height: 65%"></div>
                                    </div>
                                    <span class="text-[10px] font-bold text-slate-400">FEB</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center gap-4 group">
                                    <div class="w-full bg-slate-100 rounded-full h-full relative overflow-hidden">
                                        <div class="absolute bottom-0 left-0 w-full bg-blue-700 chart-bar group-hover:bg-blue-600" style="height: 90%"></div>
                                    </div>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase text-blue-600">NOW</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center gap-4 group">
                                    <div class="w-full bg-slate-100 rounded-full h-full relative overflow-hidden">
                                        <div class="absolute bottom-0 left-0 w-full bg-slate-300 chart-bar group-hover:bg-blue-400" style="height: 55%"></div>
                                    </div>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase">AVG</span>
                                </div>
                            </div>

                            <div class="space-y-6">
                                <div class="p-5 bg-slate-50 rounded-2xl flex items-center justify-between border border-slate-100 group hover:border-blue-200 transition-colors">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center text-blue-600">
                                            <i class="fa-solid fa-qrcode"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs font-bold text-slate-400 uppercase tracking-tighter">Adopsi Cashless</p>
                                            <p class="text-sm font-extrabold text-[#0f172a]">QRIS & Bank Transfer</p>
                                        </div>
                                    </div>
                                    <span class="text-emerald-500 font-extrabold">98.2%</span>
                                </div>
                                
                                <div class="p-5 bg-slate-50 rounded-2xl flex items-center justify-between border border-slate-100 group hover:border-blue-200 transition-colors">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center text-blue-600">
                                            <i class="fa-solid fa-shield-halved"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs font-bold text-slate-400 uppercase tracking-tighter">Keamanan Sistem</p>
                                            <p class="text-sm font-extrabold text-[#0f172a]">Enkripsi Multi-Lapis</p>
                                        </div>
                                    </div>
                                    <span class="text-blue-500 font-extrabold">Aktif</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section id="potensi" class="py-32 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-20">
                    <span class="text-blue-600 font-extrabold tracking-[0.3em] text-[10px] uppercase border-b-2 border-blue-600 pb-2">Informasi Strategis</span>
                    <h3 class="text-3xl md:text-4xl font-extrabold text-[#0f172a] mt-8 leading-tight">Membangun Maluku Sebagai Lumbung Ikan Nasional</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                    <div class="bg-slate-50 p-10 rounded-[2.5rem] border border-slate-100 hover:shadow-2xl transition-all group">
                        <div class="w-14 h-14 bg-blue-600 text-white rounded-2xl flex items-center justify-center mb-8 shadow-lg group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-map-location-dot text-xl"></i>
                        </div>
                        <h4 class="text-xl font-extrabold text-[#0f172a] mb-4">Gugus Kepulauan</h4>
                        <p class="text-slate-500 text-sm leading-relaxed mb-8">Terbagi dalam 11 Kabupaten/Kota dengan 1.340 pulau, tantangan logistik diselesaikan dengan sistem digital.</p>
                        <div class="flex items-center gap-4 pt-6 border-t border-slate-200">
                            <div><p class="text-xs font-bold text-slate-400 uppercase">Pulau</p><p class="text-lg font-extrabold">1,340+</p></div>
                            <div class="w-[1px] h-8 bg-slate-200"></div>
                            <div><p class="text-xs font-bold text-slate-400 uppercase">Pantai</p><p class="text-lg font-extrabold">10K km</p></div>
                        </div>
                    </div>

                    <div class="bg-slate-50 p-10 rounded-[2.5rem] border border-slate-100 hover:shadow-2xl transition-all group">
                        <div class="w-14 h-14 bg-emerald-600 text-white rounded-2xl flex items-center justify-center mb-8 shadow-lg group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-fish-fins text-xl"></i>
                        </div>
                        <h4 class="text-xl font-extrabold text-[#0f172a] mb-4">Potensi Perikanan</h4>
                        <p class="text-slate-500 text-sm leading-relaxed mb-8">WPPNRI 714, 715, dan 718 menyumbang lebih dari 30% potensi perikanan tangkap nasional Indonesia.</p>
                        <div class="flex items-center gap-4 pt-6 border-t border-slate-200">
                            <div><p class="text-xs font-bold text-slate-400 uppercase">Potensi/Thn</p><p class="text-lg font-extrabold">1.6M Ton</p></div>
                            <div class="w-[1px] h-8 bg-slate-200"></div>
                            <div><p class="text-xs font-bold text-slate-400 uppercase">Komoditas</p><p class="text-lg font-extrabold">Tuna/Udang</p></div>
                        </div>
                    </div>

                    <div class="bg-slate-50 p-10 rounded-[2.5rem] border border-slate-100 hover:shadow-2xl transition-all group">
                        <div class="w-14 h-14 bg-orange-500 text-white rounded-2xl flex items-center justify-center mb-8 shadow-lg group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-vault text-xl"></i>
                        </div>
                        <h4 class="text-xl font-extrabold text-[#0f172a] mb-4">Efisiensi Transaksi</h4>
                        <p class="text-slate-500 text-sm leading-relaxed mb-8">Penerapan sistem pembayaran non-tunai meningkatkan akurasi data PAD secara real-time dan transparan.</p>
                        <div class="flex items-center gap-4 pt-6 border-t border-slate-200">
                            <div><p class="text-xs font-bold text-slate-400 uppercase">Error Rate</p><p class="text-lg font-extrabold">&lt; 0.1%</p></div>
                            <div class="w-[1px] h-8 bg-slate-200"></div>
                            <div><p class="text-xs font-bold text-slate-400 uppercase">Status</p><p class="text-lg font-extrabold">Aktif</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="layanan" class="py-32 bg-slate-50">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex flex-col md:flex-row justify-between items-end mb-20 gap-8">
                    <div class="max-w-xl">
                        <h3 class="text-3xl font-extrabold text-[#0f172a] leading-tight">Layanan Retribusi Berbasis Digital</h3>
                        <p class="text-slate-500 mt-4 leading-relaxed">Pilih kategori layanan untuk melakukan pendaftaran, pengecekan tagihan, atau pembayaran retribusi resmi.</p>
                    </div>
                    <button onclick="switchPage('dashboard')" class="bg-white border border-slate-200 text-[#0f172a] px-8 py-3.5 rounded-2xl font-bold hover:bg-slate-50 transition shadow-sm flex items-center gap-3">
                        Portal Layanan <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="bg-white p-8 rounded-3xl border border-slate-100 hover:border-blue-600/30 transition group cursor-pointer">
                        <i class="fa-solid fa-ship text-3xl text-blue-600 mb-6"></i>
                        <h5 class="font-extrabold text-[#0f172a] mb-2">Izin Kapal (SIPI)</h5>
                        <p class="text-[11px] text-slate-400 leading-relaxed uppercase font-bold mb-4 tracking-widest">Retribusi Izin Tangkap</p>
                        <div class="h-1 w-full bg-slate-50 group-hover:bg-blue-600 transition-colors rounded-full"></div>
                    </div>
                    <div class="bg-white p-8 rounded-3xl border border-slate-100 hover:border-cyan-600/30 transition group cursor-pointer">
                        <i class="fa-solid fa-anchor text-3xl text-cyan-600 mb-6"></i>
                        <h5 class="font-extrabold text-[#0f172a] mb-2">Labuh Tambat</h5>
                        <p class="text-[11px] text-slate-400 leading-relaxed uppercase font-bold mb-4 tracking-widest">Jasa Sandar Dermaga</p>
                        <div class="h-1 w-full bg-slate-50 group-hover:bg-cyan-600 transition-colors rounded-full"></div>
                    </div>
                    <div class="bg-white p-8 rounded-3xl border border-slate-100 hover:border-emerald-600/30 transition group cursor-pointer">
                        <i class="fa-solid fa-scale-balanced text-3xl text-emerald-600 mb-6"></i>
                        <h5 class="font-extrabold text-[#0f172a] mb-2">Lelang Ikan (TPI)</h5>
                        <p class="text-[11px] text-slate-400 leading-relaxed uppercase font-bold mb-4 tracking-widest">Jasa Pelelangan Ikan</p>
                        <div class="h-1 w-full bg-slate-50 group-hover:bg-emerald-600 transition-colors rounded-full"></div>
                    </div>
                    <div class="bg-white p-8 rounded-3xl border border-slate-100 hover:border-orange-600/30 transition group cursor-pointer">
                        <i class="fa-solid fa-warehouse text-3xl text-orange-600 mb-6"></i>
                        <h5 class="font-extrabold text-[#0f172a] mb-2">Sewa Fasilitas</h5>
                        <p class="text-[11px] text-slate-400 leading-relaxed uppercase font-bold mb-4 tracking-widest">Cold Storage & Lahan</p>
                        <div class="h-1 w-full bg-slate-50 group-hover:bg-orange-600 transition-colors rounded-full"></div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <main id="dashboard-page" class="hidden-section bg-slate-100 min-h-screen pb-20 fade-in">
        
        <div class="bg-[#0f172a] text-white pb-32 pt-16 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
            <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-start md:items-end gap-10 relative z-10">
                <div>
                    <h2 class="text-4xl font-extrabold tracking-tight uppercase">
                        Portal Eksekutif e-Retribusi Daerah
                    </h2>
                    <p class="text-blue-400 mt-4 font-semibold text-sm">Monitoring Realisasi Pendapatan Sektor Perikanan Maluku - TA 2026</p>
                </div>
                
                <div class="flex gap-4">
                    <button onclick="showToast('Memperbarui Dashboard...')" class="bg-blue-600 hover:bg-blue-500 px-8 py-3 rounded-2xl text-xs font-extrabold transition-all shadow-xl uppercase tracking-widest flex items-center gap-3">
                        <i class="fa-solid fa-arrows-rotate"></i> Sync Live Data
                    </button>
                    <button onclick="switchPage('landing')" class="bg-white/5 border border-white/10 px-5 py-3 rounded-2xl text-sm hover:bg-red-500/20 transition-all backdrop-blur-md">
                        <i class="fa-solid fa-power-off"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-20 relative z-20">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
                <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-slate-100 hover:shadow-2xl transition-all">
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-[0.2em] mb-3">Realisasi PAD (YTD)</p>
                    <h3 class="text-2xl font-extrabold text-[#0f172a] mb-6" id="stat-realisasi">Rp 0</h3>
                    <div class="flex items-center justify-between text-[10px] font-bold text-emerald-500">
                        <span><i class="fa-solid fa-arrow-trend-up"></i> +12.4%</span>
                        <span class="text-slate-400">Target: Rp 15.0M</span>
                    </div>
                </div>
                
                <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-slate-100 hover:shadow-2xl transition-all">
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-[0.2em] mb-3">Total Transaksi</p>
                    <h3 class="text-2xl font-extrabold text-[#0f172a] mb-6" id="stat-transaksi">0</h3>
                    <div class="w-full bg-slate-100 h-1 rounded-full overflow-hidden">
                        <div class="bg-blue-600 h-full" style="width: 78%"></div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-slate-100 hover:shadow-2xl transition-all">
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-[0.2em] mb-3">Izin SIPI Valid</p>
                    <h3 class="text-2xl font-extrabold text-[#0f172a] mb-6" id="stat-izin">0</h3>
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                        <span class="text-[10px] font-bold text-slate-500 uppercase">Sistem Aktif</span>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-slate-100 hover:shadow-2xl transition-all">
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-[0.2em] mb-3">Gateway Status</p>
                    <span class="text-lg font-extrabold text-emerald-600 uppercase tracking-tighter block mb-2">Connected</span>
                    <span class="text-[9px] font-bold text-slate-400 uppercase">API Latency: 42ms</span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                <div class="lg:col-span-2 bg-white rounded-[3rem] shadow-xl border border-slate-100 overflow-hidden">
                    <div class="p-10 border-b border-slate-50 flex justify-between items-center bg-white">
                        <h4 class="font-extrabold text-[#0f172a] flex items-center gap-4">Log Transaksi Live</h4>
                        <button class="text-[10px] font-extrabold text-blue-600 uppercase tracking-widest border border-blue-100 px-4 py-2 rounded-full hover:bg-blue-50 transition">Export CSV</button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50/50 text-slate-400 text-[10px] font-extrabold uppercase tracking-[0.2em]">
                                <tr>
                                    <th class="px-10 py-6">Subjek</th>
                                    <th class="px-10 py-6">Layanan</th>
                                    <th class="px-10 py-6">Nominal</th>
                                    <th class="px-10 py-6">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr class="hover:bg-slate-50 transition group cursor-pointer">
                                    <td class="px-10 py-7 font-extrabold text-[#0f172a]">PT. Maluku Bahari</td>
                                    <td class="px-10 py-7 text-slate-500 font-bold text-xs uppercase tracking-tighter">Labuh Tambat</td>
                                    <td class="px-10 py-7 font-extrabold text-[#0f172a]">Rp 12.500.000</td>
                                    <td class="px-10 py-7"><span class="bg-emerald-100 text-emerald-700 px-4 py-1.5 rounded-full text-[10px] font-extrabold tracking-widest">LUNAS</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white rounded-[3rem] shadow-xl border border-slate-100 p-10 flex flex-col">
                    <h4 class="font-extrabold text-[#0f172a] mb-10 text-sm uppercase tracking-widest flex items-center justify-between">
                        Distribusi Sektor
                        <i class="fa-solid fa-chart-pie text-slate-200"></i>
                    </h4>
                    
                    <div class="space-y-10 flex-1">
                        <div class="space-y-3">
                            <div class="flex justify-between text-[11px] font-extrabold uppercase tracking-widest">
                                <span class="text-slate-400">Pelelangan (TPI)</span>
                                <span class="text-blue-600">65%</span>
                            </div>
                            <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
                                <div class="bg-blue-600 h-full rounded-full" style="width: 65%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-[#0f172a] text-white py-24 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-20 relative z-10 text-center md:text-left">
            <div>
                <div class="flex items-center justify-center md:justify-start gap-4 mb-8">
                    <span class="font-extrabold text-xl tracking-tighter uppercase">e-Retribusi Daerah MALUKU</span>
                </div>
                <p class="text-slate-400 text-sm leading-relaxed mb-10 max-w-xs mx-auto md:mx-0">
                    Transformasi digital tata kelola retribusi perikanan untuk kemajuan sektor maritim Provinsi Maluku yang berkelanjutan.
                </p>
                <div class="flex justify-center md:justify-start gap-4">
                    <a href="#" class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center border border-white/5 transition-all hover:bg-white/10"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center border border-white/5 transition-all hover:bg-white/10"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center border border-white/5 transition-all hover:bg-white/10"><i class="fa-brands fa-x-twitter"></i></a>
                </div>
            </div>

            <div>
                <h5 class="font-extrabold text-xs uppercase tracking-[0.4em] text-blue-600 mb-10">Navigasi Utama</h5>
                <ul class="space-y-5 text-xs font-bold text-slate-400 uppercase tracking-widest">
                    <li><a href="#" class="hover:text-white transition-colors">Visi & Misi Dinas</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Dasar Hukum Tarif</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Layanan Pengaduan</a></li>
                </ul>
            </div>

            <div>
                <h5 class="font-extrabold text-xs uppercase tracking-[0.4em] text-blue-600 mb-10">Lokasi Kantor</h5>
                <p class="text-sm font-bold text-slate-400 leading-relaxed mb-8">
                    Jl. Nona Saar Sopacua, No. 16, Ambon, Maluku - 97116
                </p>
                <div class="flex items-center justify-center md:justify-start gap-4 text-white">
                    <div class="w-12 h-12 bg-white/5 border border-white/10 rounded-xl flex items-center justify-center"><i class="fa-solid fa-phone"></i></div>
                    <div><p class="text-[10px] font-extrabold text-slate-500 uppercase tracking-widest text-left">Hubungi Kami</p><p class="text-lg font-extrabold tracking-tight">(0911) 352216</p></div>
                </div>
            </div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 mt-24 pt-8 border-t border-white/5 text-center">
            <p class="text-[9px] font-extrabold text-slate-700 uppercase tracking-[0.6em]">&copy; 2026 Pemerintah Provinsi Maluku | DKP Digital</p>
        </div>
    </footer>

    <div id="toast-container"></div>

    <script>
        // Hero Infographic Slider Logic
        let activeHeroSlide = 1;
        const totalHeroSlides = 3;

        function rotateHeroSlides() {
            for(let i = 1; i <= totalHeroSlides; i++) {
                const slide = document.getElementById(`hero-slide-${i}`);
                const dot = document.getElementById(`dot-${i}`);
                if(slide) slide.classList.remove('active');
                if(dot) {
                    dot.classList.remove('w-8', 'bg-blue-600');
                    dot.classList.add('w-2', 'bg-slate-700');
                }
            }
            activeHeroSlide = activeHeroSlide >= totalHeroSlides ? 1 : activeHeroSlide + 1;
            const activeSlide = document.getElementById(`hero-slide-${activeHeroSlide}`);
            const activeDot = document.getElementById(`dot-${activeHeroSlide}`);
            if(activeSlide) activeSlide.classList.add('active');
            if(activeDot) {
                activeDot.classList.remove('w-2', 'bg-slate-700');
                activeDot.classList.add('w-8', 'bg-blue-600');
            }
        }

        setInterval(rotateHeroSlides, 5000);

        // Page Routing Logic
        function switchPage(pageId) {
            document.getElementById('landing-page').classList.add('hidden-section');
            document.getElementById('dashboard-page').classList.add('hidden-section');
            const activePage = document.getElementById(pageId + '-page');
            if(activePage) activePage.classList.remove('hidden-section');
            window.scrollTo(0, 0);
            if(pageId === 'dashboard') {
                setTimeout(animateDashboardNumbers, 500);
                showToast("Data Real-time Berhasil Dimuat");
            }
        }

        // Smooth Scroll Logic
        function scrollToSection(id) {
            switchPage('landing');
            setTimeout(() => {
                const element = document.getElementById(id);
                if (element) {
                    window.scrollTo({ top: element.offsetTop - 90, behavior: 'smooth' });
                    // Trigger stats animation if scrolling to statistik
                    if(id === 'statistik') animateAboutStats();
                }
            }, 100);
        }

        // Dashboard/About Animation Logic
        function animateValue(id, start, end, duration, prefix = "", suffix = "") {
            const obj = document.getElementById(id);
            if (!obj) return;
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                const value = Math.floor(progress * (end - start) + start);
                obj.innerHTML = prefix + value.toLocaleString('id-ID') + suffix;
                if (progress < 1) window.requestAnimationFrame(step);
            };
            window.requestAnimationFrame(step);
        }

        function animateAboutStats() {
            animateValue("val-speed", 0, 420, 2000, "", "ms");
            animateValue("val-accuracy", 0, 99.9, 2000, "", "%");
        }

        function animateDashboardNumbers() {
            animateValue("stat-realisasi", 0, 9812500000, 2500, "Rp ");
            animateValue("stat-transaksi", 0, 1420, 2000);
            animateValue("stat-izin", 0, 567, 2000);
        }

        // Custom Toast UI
        function showToast(message) {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-10 right-10 bg-[#0f172a] text-white px-8 py-5 rounded-[2rem] shadow-2xl flex items-center gap-4 z-[200] transform transition-all duration-500 translate-y-20 opacity-0 border border-white/10 backdrop-blur-md';
            toast.innerHTML = `<i class="fa-solid fa-circle-check text-emerald-400 text-xl"></i> <span class="text-[10px] font-extrabold uppercase tracking-widest">${message}</span>`;
            
            container.appendChild(toast);
            
            setTimeout(() => {
                toast.classList.remove('translate-y-20', 'opacity-0');
            }, 100);

            setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0');
                setTimeout(() => {
                    if(container.contains(toast)) container.removeChild(toast);
                }, 500);
            }, 4000);
        }

        // Observer for auto-triggering "Tentang" stats animation
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) animateAboutStats();
            });
        }, { threshold: 0.5 });

        document.addEventListener('DOMContentLoaded', () => {
            switchPage('landing');
            const statsSection = document.getElementById('statistik');
            if(statsSection) observer.observe(statsSection);
        });
    </script>
</body>
</html>