<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>e-Pembayaran Retribusi | Dinas Perikanan Maluku</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Chart.js for Dashboard -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- jsPDF for Payment Receipt -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Playfair+Display:ital,wght@1,600&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        maluku: {
                            deep: '#003857',
                            primary: '#004c75',
                            light: '#3282b8',
                            accent: '#0ea5e9',
                            gold: '#f59e0b'
                        },
                        cyber: {
                            dark: '#0f172a',
                            panel: '#1e293b',
                            neon: '#00ff9d',
                            alert: '#ef4444',
                            info: '#3b82f6'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'ken-burns': 'kenBurns 25s ease-in-out infinite alternate',
                        'fade-in-up': 'fadeInUp 0.8s ease-out forwards',
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'marquee': 'marquee 25s linear infinite',
                        'scanline': 'scanline 8s linear infinite',
                        'flash-red': 'flashRed 1s infinite',
                    },
                    keyframes: {
                        marquee: {
                            '0%': { transform: 'translateX(100%)' },
                            '100%': { transform: 'translateX(-100%)' },
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-10px)' },
                        },
                        kenBurns: {
                            '0%': { transform: 'scale(1) translate(0, 0)' },
                            '100%': { transform: 'scale(1.15) translate(-1%, -1%)' },
                        },
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        scanline: {
                            '0%': { transform: 'translateY(-100%)' },
                            '100%': { transform: 'translateY(100%)' }
                        },
                        flashRed: {
                            '0%, 100%': { backgroundColor: 'rgba(220, 38, 38, 0.1)' },
                            '50%': { backgroundColor: 'rgba(220, 38, 38, 0.4)' },
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body { scroll-behavior: smooth; }
        .fade-in { animation: fadeIn 0.6s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #004c75; border-radius: 4px; }
        
        /* Security Terminal Scrollbar */
        .terminal-scroll::-webkit-scrollbar { width: 6px; }
        .terminal-scroll::-webkit-scrollbar-track { background: #0f172a; }
        .terminal-scroll::-webkit-scrollbar-thumb { background: #334155; border-radius: 2px; }

        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .selected-method {
            border-color: #0ea5e9 !important;
            background-color: #f0f9ff !important;
            box-shadow: 0 0 0 2px rgba(14, 165, 233, 0.4);
            transform: translateY(-2px);
        }
        
        .payment-option { transition: all 0.2s ease; }
        
        @keyframes highlightInput {
            0% { background-color: #ffffff; transform: scale(1); }
            50% { background-color: #e0f2fe; border-color: #0ea5e9; transform: scale(1.02); }
            100% { background-color: #f9fafb; transform: scale(1); }
        }
        .auto-generated { animation: highlightInput 0.6s ease-out; background-color: #f9fafb; }
        
        .modal-overlay { background-color: rgba(0, 0, 0, 0.6); backdrop-filter: blur(4px); }
        
        /* Toast Notification */
        #toast-container { position: fixed; top: 1rem; right: 1rem; z-index: 9999; display: flex; flex-direction: column; gap: 0.5rem; }
        .toast {
            padding: 1rem 1.5rem; border-radius: 0.5rem; background: white;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); border-left: 4px solid;
            display: flex; align-items: center; gap: 0.75rem;
            animation: slideIn 0.3s ease-out; font-size: 0.875rem; font-weight: 600;
        }
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        
        .live-dot {
            height: 10px; width: 10px; background-color: #22c55e; border-radius: 50%;
            display: inline-block; animation: pulse-ring 2s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
        }
        @keyframes pulse-ring { 0% { transform: scale(0.33); opacity: 1; } 80%, 100% { transform: scale(2); opacity: 0; } }
        
        .page-loader {
            position: fixed; inset: 0; background: white; z-index: 99999;
            display: flex; justify-content: center; align-items: center; transition: opacity 0.5s ease;
        }

        /* Security Specific Styles */
        .scanline-container { overflow: hidden; position: relative; }
        .scanline-bar {
            position: absolute; width: 100%; height: 2px; background: rgba(0, 255, 157, 0.5);
            box-shadow: 0 0 4px rgba(0, 255, 157, 0.8); animation: scanline 3s linear infinite;
        }
        .blinking-cursor::after {
            content: '_'; animation: blink 1s step-end infinite;
        }
        @keyframes blink { 50% { opacity: 0; } }
        
        /* Secure Shield Animation */
        .shield-animate { animation: shieldPulse 2s infinite; }
        @keyframes shieldPulse {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.1); opacity: 0.8; }
            100% { transform: scale(1); opacity: 1; }
        }
        
        /* SOP Alert Styles */
        .sop-active {
            animation: shake 0.5s cubic-bezier(.36,.07,.19,.97) both;
            transform: translate3d(0, 0, 0);
            backface-visibility: hidden;
            perspective: 1000px;
        }
        @keyframes shake {
            10%, 90% { transform: translate3d(-1px, 0, 0); }
            20%, 80% { transform: translate3d(2px, 0, 0); }
            30%, 50%, 70% { transform: translate3d(-4px, 0, 0); }
            40%, 60% { transform: translate3d(4px, 0, 0); }
        }
        .glitch-text {
            position: relative;
        }
        .glitch-text::before, .glitch-text::after {
            content: attr(data-text);
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        }
        .glitch-text::before {
            left: 2px; text-shadow: -1px 0 red; clip: rect(24px, 550px, 90px, 0); animation: glitch-anim-1 2.5s infinite linear alternate-reverse;
        }
        .glitch-text::after {
            left: -2px; text-shadow: -1px 0 blue; clip: rect(85px, 550px, 140px, 0); animation: glitch-anim-2 3s infinite linear alternate-reverse;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    <!-- Page Transition Loader -->
    <div id="pageLoader" class="page-loader pointer-events-none opacity-0">
        <div class="flex flex-col items-center">
            <span class="text-sm font-bold text-maluku-deep uppercase tracking-widest">Memuat...</span>
        </div>
    </div>

    <!-- Toast Container -->
    <div id="toast-container"></div>

  <nav class="sticky top-0 z-50 bg-maluku-deep/95 backdrop-blur-md text-white shadow-lg border-b border-white/10 transition-all duration-300">
    <div class="container mx-auto px-4 py-3 flex justify-between items-center">
        
        <div class="flex items-center gap-4 cursor-pointer group" onclick="showPage('landing')">
            <div class="relative">
                <img src="{{ asset('storage/logo.png') }}" 
                     alt="Logo Maluku" 
                     class="h-10 md:h-12 w-auto drop-shadow-lg transition-transform group-hover:scale-110">
                <div class="absolute inset-0 bg-cyan-400/20 blur-xl rounded-full scale-0 group-hover:scale-100 transition-transform"></div>
            </div>

            <div class="flex flex-col justify-center">
                <h1 class="font-bold text-lg md:text-xl leading-none tracking-wide font-serif">DKP MALUKU</h1>
                <p class="text-[10px] md:text-xs text-cyan-200 uppercase tracking-widest mt-1">e-Retribusi & Perizinan</p>
            </div>
        </div>

        <div class="hidden md:flex gap-8 items-center">
            <a href="javascript:void(0)" onclick="showPage('landing')" class="font-medium text-sm hover:text-cyan-300 transition border-b-2 border-transparent hover:border-cyan-300 py-1">Beranda</a>
            
            <div class="relative group">
                <button class="flex items-center gap-2 text-xs font-bold text-white hover:text-cyan-300 transition uppercase tracking-widest py-2">
                    Retribusi Pajak Daerah
                    <i class="fa-solid fa-chevron-down text-[10px] transition-transform group-hover:rotate-180"></i>
                </button>

                <div class="absolute top-full right-0 mt-2 w-64 bg-white rounded-2xl shadow-xl border border-slate-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform group-hover:translate-y-0 translate-y-2 z-50">
                    <div class="p-2 space-y-1">
                        <a href="{{ url('/parkir') }}" class="block px-4 py-3 rounded-xl text-xs font-bold text-slate-500 hover:text-blue-600 hover:bg-slate-50 transition">
                            <i class="fa-solid fa-anchor w-6"></i> Tarif Retribusi Tempat Parkir Khusus
                        </a>
                        <a href="{{ url('/tarif') }}" class="block px-4 py-3 rounded-xl text-xs font-bold text-slate-500 hover:text-blue-600 hover:bg-slate-50 transition">
                            <i class="fa-solid fa-gavel w-6"></i> Tarif Retribusi Penjualan Hasil Produksi
                        </a>
                        <a href="{{ url('/penjualan') }}" class="block px-4 py-3 rounded-xl text-xs font-bold text-slate-500 hover:text-blue-600 hover:bg-slate-50 transition">
                            <i class="fa-solid fa-file-contract w-6"></i> Pelayanan Penggunaan Peralatan
                        </a>
                        <a href="{{ url('/pemanfaatan') }}" class="block px-4 py-3 rounded-xl text-xs font-bold text-slate-500 hover:text-blue-600 hover:bg-slate-50 transition">
                            <i class="fa-solid fa-file-contract w-6"></i> Tarif Pemanfaatan Aset Daerah
                        </a>
                    </div>
                </div>
            </div>

            <button onclick="showPage('dashboard')" class="bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white px-6 py-2.5 rounded-full transition shadow-lg shadow-cyan-500/30 flex items-center gap-2 transform hover:scale-105 active:scale-95 font-bold tracking-wide text-sm">
                <i class="fa-solid fa-credit-card"></i> Bayar Retribusi
            </button>

            <button onclick="showAdminLogin()" class="text-gray-400 hover:text-red-400 transition ml-2" title="Security Admin Panel">
                <i class="fa-solid fa-lock"></i>
            </button>
        </div>

        <button onclick="toggleMobileMenu()" class="md:hidden text-2xl focus:outline-none text-cyan-100 hover:text-white transition p-2">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>
</nav>

    <!-- Running Text Bar -->
    <div class="bg-gradient-to-r from-cyan-800 to-blue-900 text-white text-xs md:text-sm py-2.5 border-b border-white/10 relative z-40 shadow-inner">
        <div class="container mx-auto max-w-6xl px-4 overflow-hidden">
            <div class="animate-marquee whitespace-nowrap flex items-center w-max">
                <span class="mx-2 font-bold text-cyan-200">Digitalisasi Sistem Pembayaran Dinas Kelautan dan Perikanan</span>
                <span class="mx-4 text-white/40">|</span>
                <span class="mx-2">Memudahkan Layanan, Transparan, dan Akuntabel</span>
                <span class="mx-4 text-white/40">|</span>
                <span class="mx-2">Mari Berkontribusi Membangun</span>
                <span class="mx-4 text-white/40">|</span>
                <span class="mx-2">Layanan Retribusi Online 24 Jam</span>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <main id="app-content" class="flex-grow relative">
        
        <!-- MODAL LOGIN ADMIN -->
        <div id="adminLoginModal" class="hidden fixed inset-0 z-[100] modal-overlay flex items-center justify-center p-4">
            <div class="bg-slate-900 rounded-xl shadow-2xl max-w-sm w-full border border-cyan-500/30 overflow-hidden">
                <div class="bg-slate-950 p-6 text-center border-b border-cyan-900/50">
                    <div class="w-16 h-16 bg-slate-900 rounded-full flex items-center justify-center mx-auto mb-4 text-red-500 shadow-[0_0_15px_rgba(239,68,68,0.5)] border border-red-900/50">
                        <i class="fa-solid fa-user-shield text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white tracking-widest">RESTRICTED ACCESS</h3>
                    <p class="text-xs text-cyan-500/70 mt-2 font-mono">Security Clearance Required</p>
                </div>
                
                <div class="p-6">
                    <div class="mb-4">
                        <label class="block text-xs font-bold text-slate-400 mb-1.5 font-mono">ACCESS CODE</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-cyan-600"><i class="fa-solid fa-key"></i></span>
                            <input type="password" id="adminPassword" placeholder="Enter root password..." class="w-full pl-10 px-3 py-2.5 bg-slate-950 border border-slate-700 text-white rounded-lg text-sm focus:ring-1 focus:ring-cyan-500 focus:border-cyan-500 outline-none transition font-mono tracking-widest" onkeyup="if(event.key === 'Enter') verifyAdmin()">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <button onclick="closeAdminLogin()" class="px-4 py-3 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold rounded-lg transition text-xs font-mono">
                            CANCEL
                        </button>
                        <button onclick="verifyAdmin()" class="px-4 py-3 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg shadow-lg shadow-red-900/20 flex justify-center items-center gap-2 transition transform hover:scale-[1.02] text-xs font-mono">
                            AUTHENTICATE
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- HACK ALERT SOP MODAL -->
        <div id="hackAlertModal" class="hidden fixed inset-0 z-[200] bg-red-950/90 backdrop-blur-md flex items-center justify-center p-4 font-mono animate-fade-in-up">
            <div class="bg-black border-4 border-red-600 w-full max-w-3xl shadow-[0_0_50px_rgba(220,38,38,0.8)] relative overflow-hidden sop-active">
                <!-- Scanning Line -->
                <div class="absolute top-0 left-0 w-full h-1 bg-red-500 z-10 animate-scanline"></div>
                
                <!-- Red Flashing Background -->
                <div class="absolute inset-0 bg-red-600/10 animate-flash-red pointer-events-none"></div>
                
                <div class="bg-red-700 text-white px-6 py-4 font-bold text-2xl flex justify-between items-center relative z-20">
                    <span class="flex items-center gap-3"><i class="fa-solid fa-triangle-exclamation animate-pulse"></i> SECURITY BREACH DETECTED</span>
                    <span class="text-xs bg-black/30 px-2 py-1 rounded border border-white/20">ERR_CODE: 0x99_CRITICAL</span>
                </div>
                
                <div class="p-8 text-red-500 relative z-20 bg-black/90">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Left: Automated SOP Steps -->
                        <div class="border-r border-red-900 md:pr-8">
                            <h3 class="text-white font-bold mb-4 text-lg border-b border-red-800 pb-2 flex items-center gap-2">
                                <i class="fa-solid fa-robot"></i> AUTOMATED SOP PROTOCOL
                            </h3>
                            <ul class="space-y-4 text-sm" id="sop-list">
                                <li class="flex items-center gap-3 opacity-50" id="sop-step-1">
                                    <span class="w-6 h-6 border border-red-500 flex items-center justify-center text-xs font-bold rounded bg-red-900/20">1</span>
                                    <span>LOCKDOWN API GATEWAY</span>
                                    <i class="fa-solid fa-spinner fa-spin ml-auto hidden" id="spin-1"></i>
                                    <i class="fa-solid fa-check text-green-500 ml-auto hidden" id="check-1"></i>
                                </li>
                                <li class="flex items-center gap-3 opacity-50" id="sop-step-2">
                                    <span class="w-6 h-6 border border-red-500 flex items-center justify-center text-xs font-bold rounded bg-red-900/20">2</span>
                                    <span>TERMINATE SESSIONS</span>
                                    <i class="fa-solid fa-spinner fa-spin ml-auto hidden" id="spin-2"></i>
                                    <i class="fa-solid fa-check text-green-500 ml-auto hidden" id="check-2"></i>
                                </li>
                                <li class="flex items-center gap-3 opacity-50" id="sop-step-3">
                                    <span class="w-6 h-6 border border-red-500 flex items-center justify-center text-xs font-bold rounded bg-red-900/20">3</span>
                                    <span>TRACE SOURCE IP</span>
                                    <i class="fa-solid fa-spinner fa-spin ml-auto hidden" id="spin-3"></i>
                                    <i class="fa-solid fa-check text-green-500 ml-auto hidden" id="check-3"></i>
                                </li>
                                <li class="flex items-center gap-3 opacity-50" id="sop-step-4">
                                    <span class="w-6 h-6 border border-red-500 flex items-center justify-center text-xs font-bold rounded bg-red-900/20">4</span>
                                    <span>ISOLATE DATABASE</span>
                                    <i class="fa-solid fa-spinner fa-spin ml-auto hidden" id="spin-4"></i>
                                    <i class="fa-solid fa-check text-green-500 ml-auto hidden" id="check-4"></i>
                                </li>
                                <li class="flex items-center gap-3 opacity-50" id="sop-step-5">
                                    <span class="w-6 h-6 border border-red-500 flex items-center justify-center text-xs font-bold rounded bg-red-900/20">5</span>
                                    <span>ALERT CYBER UNIT</span>
                                    <i class="fa-solid fa-spinner fa-spin ml-auto hidden" id="spin-5"></i>
                                    <i class="fa-solid fa-check text-green-500 ml-auto hidden" id="check-5"></i>
                                </li>
                            </ul>
                        </div>
                        
                        <!-- Right: Analysis Log -->
                        <div class="flex flex-col">
                            <h3 class="text-white font-bold mb-4 text-lg border-b border-red-800 pb-2 flex items-center gap-2">
                                <i class="fa-solid fa-magnifying-glass-chart"></i> THREAT ANALYSIS
                            </h3>
                            <div class="bg-red-950/30 p-4 border border-red-900 rounded text-xs font-mono h-48 overflow-y-auto" id="threat-log">
                                <div class="text-red-400">> [SYSTEM] INTRUSION DETECTION SYSTEM TRIGGERED</div>
                                <div class="text-red-400">> [ALERT] UNAUTHORIZED ACCESS AT PORT 443</div>
                                <div class="text-red-300">> [SCAN] ANALYZING PACKET SIGNATURE...</div>
                            </div>
                            
                            <div class="mt-auto pt-4">
                                <div class="text-[10px] text-red-400 mb-1 uppercase tracking-widest">System Status</div>
                                <div class="w-full bg-red-900/30 h-4 rounded-full overflow-hidden border border-red-800">
                                    <div id="lockdown-bar" class="h-full bg-red-600 w-0 transition-all duration-300 striped-bar"></div>
                                </div>
                                <div class="flex justify-between text-[10px] mt-1 text-white">
                                    <span>SECURING ASSETS...</span>
                                    <span id="lockdown-percent">0%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-8 border-t border-red-900 pt-6 flex justify-between items-center">
                        <div class="text-xs text-red-400 animate-pulse font-bold">⚠️ DO NOT CLOSE THIS WINDOW. AUTOMATED DEFENSE ACTIVE.</div>
                        <button onclick="resolveThreat()" id="resolveBtn" class="bg-red-600 hover:bg-red-500 text-white px-6 py-3 font-bold border border-red-400 hover:shadow-[0_0_20px_rgba(220,38,38,0.6)] transition uppercase text-sm disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                            <i class="fa-solid fa-power-off mr-2"></i> REBOOT SYSTEM (WAITING...)
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL KONFIRMASI PEMBAYARAN & OTP -->
        <div id="confirmationModal" class="hidden fixed inset-0 z-[100] modal-overlay flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-2xl max-w-sm w-full animate-[fadeIn_0.3s_ease-out] overflow-hidden">
                <div class="bg-maluku-deep p-6 text-center border-b border-maluku-primary">
                    <div class="w-16 h-16 bg-white/10 rounded-full flex items-center justify-center mx-auto mb-4 text-white shadow-sm">
                        <i class="fa-solid fa-shield-halved text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white">Verifikasi Transaksi</h3>
                    <p class="text-xs text-cyan-200 mt-2 leading-relaxed">
                        Kami telah mengirimkan kode OTP ke nomor yang terdaftar.
                    </p>
                </div>
                
                <div class="p-6">
                    <div class="bg-slate-50 p-4 rounded-lg border border-slate-200 mb-4 text-sm space-y-3">
                        <div class="flex justify-between border-b border-gray-200 pb-2">
                            <span class="text-gray-500">Pembayar:</span>
                            <span class="font-bold text-gray-800 text-right truncate max-w-[150px]" id="modalNama">-</span>
                        </div>
                        <div class="flex justify-between pt-1">
                            <span class="text-gray-500">Nominal:</span>
                            <span class="font-bold text-maluku-deep text-lg" id="modalTotal">Rp 0</span>
                        </div>
                        <div class="flex justify-between pt-1">
                            <span class="text-gray-500">No. HP:</span>
                            <span class="font-bold text-gray-800" id="modalHp">-</span>
                        </div>
                    </div>

                    <!-- OTP Input Section -->
                    <div class="mb-4 bg-blue-50 p-3 rounded-lg border border-blue-100">
                        <label class="block text-xs font-bold text-blue-800 mb-1">Kode OTP (SMS/WhatsApp)</label>
                        <div class="flex gap-2">
                            <input type="text" id="otpInput" maxlength="6" placeholder="Kode 4-6 digit..." class="w-full px-3 py-2 border border-blue-200 rounded text-center font-mono font-bold tracking-widest focus:ring-2 focus:ring-blue-500 outline-none text-gray-700">
                            <button onclick="kirimUlangOTP()" id="btnResendOTP" class="whitespace-nowrap px-3 py-2 bg-white border border-blue-200 text-blue-600 text-xs font-bold rounded hover:bg-blue-50 transition shadow-sm">
                                Kirim Kode
                            </button>
                        </div>
                        <p class="text-[10px] text-blue-600 mt-2" id="otpStatus"><i class="fa-regular fa-paper-plane"></i> Klik 'Kirim Kode' untuk mendapatkan OTP.</p>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <button onclick="tutupModal()" class="px-4 py-3 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-bold rounded-lg transition">
                            Batal
                        </button>
                        <button onclick="prosesVerifikasi()" class="px-4 py-3 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg shadow-md flex justify-center items-center gap-2 transition transform hover:scale-[1.02]">
                            <i class="fa-solid fa-check-double"></i> Verifikasi & Bayar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======================= LANDING PAGE ======================= -->
        <div id="landing-page" class="fade-in">
            <!-- HERO SECTION -->
            <section class="relative min-h-[90vh] flex items-center justify-center overflow-hidden bg-slate-900">
                <div class="absolute inset-0 z-0">
                    <img src="https://images.unsplash.com/photo-1534701937266-5c33ca548364?q=80&w=2000&auto=format&fit=crop" 
                         alt="Laut Maluku" 
                         class="w-full h-full object-cover animate-ken-burns opacity-60">
                </div>
                <div class="absolute inset-0 z-10 bg-gradient-to-r from-maluku-deep/95 via-maluku-deep/70 to-transparent"></div>
                
                <div class="relative z-20 container mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div class="text-white space-y-6 lg:pl-4">
                        <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md px-4 py-1.5 rounded-full border border-white/20 animate-fade-in-up">
                            <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                            <span class="text-xs font-bold tracking-widest uppercase text-cyan-300">Sistem Pembayaran Retribusi Resmi</span>
                        </div>
                        <h1 class="animate-fade-in-up" style="animation-delay: 0.1s;">
                            <span class="block text-5xl md:text-6xl lg:text-7xl font-serif font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-100 via-white to-cyan-200 mb-3 drop-shadow-md">Maluku Maju,</span>
                            <span class="block text-2xl md:text-3xl lg:text-4xl font-sans font-light text-slate-200 leading-tight tracking-wide">Optimalisasi Pendapatan Daerah</span>
                            <span class="block text-2xl md:text-3xl lg:text-4xl font-sans font-semibold text-cyan-400 mt-1 tracking-wide">untuk Kesejahteraan Rakyat</span>
                        </h1>
                        <p class="text-base md:text-lg text-gray-200 font-light max-w-xl leading-relaxed border-l-4 border-cyan-500 pl-4 animate-fade-in-up" style="animation-delay: 0.2s;">
                            Platform digital terintegrasi untuk pengelolaan retribusi perikanan yang transparan, akuntabel, dan mendukung percepatan PAD Provinsi Maluku.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 pt-4 animate-fade-in-up" style="animation-delay: 0.3s;">
                            <button onclick="showPage('dashboard')" class="px-8 py-4 bg-cyan-500 hover:bg-cyan-600 text-white rounded-lg font-bold shadow-lg shadow-cyan-500/30 transition transform hover:-translate-y-1 flex items-center justify-center gap-3">
                                <span>Bayar Sekarang</span><i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <div class="hidden lg:block relative animate-fade-in-up" style="animation-delay: 0.4s;">
                        <div class="absolute -top-10 -right-10 w-64 h-64 bg-cyan-500/30 rounded-full blur-3xl animate-pulse"></div>
                        <div class="glass-card rounded-2xl p-6 relative animate-float shadow-2xl">
                            <div class="flex justify-between items-center mb-6 border-b border-white/10 pb-4">
                                <div>
                                    <h3 class="text-white font-bold text-lg">Status Retribusi Daerah</h3>
                                    <p class="text-cyan-200 text-xs">Update Realtime • <span id="clock" class="font-mono">Loading...</span></p>
                                </div>
                                <div class="w-10 h-10 bg-cyan-500 rounded-lg flex items-center justify-center text-white shadow-lg"><i class="fa-solid fa-chart-pie"></i></div>
                            </div>
                            <div class="grid grid-cols-2 gap-4 mb-6">
                                <div class="bg-white/5 p-4 rounded-xl border border-white/10">
                                    <div class="text-xs text-gray-400 uppercase mb-1">Target PAD</div>
                                    <div class="text-2xl font-bold text-white">85%</div>
                                    <div class="w-full bg-white/10 h-1 mt-2 rounded-full overflow-hidden">
                                        <div class="bg-green-400 h-full w-[85%]"></div>
                                    </div>
                                </div>
                                <div class="bg-white/5 p-4 rounded-xl border border-white/10">
                                    <div class="text-xs text-gray-400 uppercase mb-1">Transaksi Hari Ini</div>
                                    <div class="text-2xl font-bold text-white" id="heroTransaksiCount">0</div>
                                    <div class="text-xs text-green-400 mt-1 flex items-center gap-1"><i class="fa-solid fa-arrow-trend-up"></i> +12.5%</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- ======================= DASHBOARD PAGE ======================= -->
        <div id="dashboard-page" class="hidden fade-in p-4 md:p-8 bg-gray-100 min-h-screen">
            <div class="container mx-auto max-w-6xl">
                
                <!-- DASHBOARD HEADER -->
                <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Dashboard Retribusi</h2>
                        <p class="text-sm text-gray-500">Kelola dan bayar tagihan retribusi Anda.</p>
                    </div>
                    <div class="bg-white px-4 py-2 rounded-lg shadow-sm text-sm border border-gray-200">
                        <span class="text-gray-500">Tanggal:</span> 
                        <span class="font-bold text-maluku-deep" id="currentDateDisplay"></span>
                    </div>
                </div>

                <!-- STATS CARDS -->
                <div id="stats-container" class="hidden grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                    <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-blue-500">
                        <p class="text-xs text-gray-500 uppercase">Total Pendapatan</p>
                        <div class="text-2xl font-bold text-gray-800" id="statsTotalTransaksi">Rp 0</div>
                        <span class="text-xs text-green-500 font-bold"><i class="fa-solid fa-arrow-up"></i> Realtime</span>
                    </div>
                    <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-cyan-500">
                        <p class="text-xs text-gray-500 uppercase">Persentase Pendapatan</p>
                        <div class="text-2xl font-bold text-gray-800" id="statsPersentasePendapatan">0%</div>
                        <span class="text-xs text-gray-400">Dari Target Harian</span>
                    </div>
                    <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-green-500">
                        <p class="text-xs text-gray-500 uppercase">Jumlah Transaksi</p>
                        <div class="text-2xl font-bold text-gray-800" id="statsJumlahTransaksi">0</div>
                        <span class="text-xs text-green-600 font-bold flex items-center gap-1"><i class="fa-solid fa-receipt"></i> Berhasil</span>
                    </div>
                    <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-yellow-500">
                        <p class="text-xs text-gray-500 uppercase">Tagihan Aktif</p>
                        <div class="text-2xl font-bold text-gray-800" id="statsTagihanAktif">0</div>
                        <span class="text-xs text-yellow-600">Pending</span>
                    </div>
                </div>

                <!-- HITUNG & BAYAR RETRIBUSI -->
                <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
                    <div class="bg-maluku-deep px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-white"><i class="fa-solid fa-calculator mr-2"></i> Hitung & Bayar</h3>
                        <div class="text-cyan-200 text-xs bg-white/10 px-2 py-1 rounded">Mode: Publik</div>
                    </div>
                    
                    <div class="p-6">
                        <!-- STEP 1: IDENTITAS -->
                        <div class="mb-8">
                            <h4 class="font-bold text-sm text-gray-500 uppercase tracking-wide mb-4 border-b pb-2">1. Identitas Wajib Retribusi</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Lengkap / Perusahaan <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400"><i class="fa-solid fa-user"></i></span>
                                        <input type="text" id="namaPembayar" placeholder="Masukkan nama..." class="w-full pl-10 px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 outline-none transition">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Nomor HP (WhatsApp/SMS) <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400"><i class="fa-solid fa-mobile-screen"></i></span>
                                        <input type="tel" id="hpPembayar" placeholder="08xxxxxxxxxx" class="w-full pl-10 px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 outline-none transition">
                                    </div>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Alamat Lengkap <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3 pt-3 text-gray-400"><i class="fa-solid fa-location-dot"></i></span>
                                        <textarea id="alamatPembayar" rows="2" placeholder="Masukkan alamat lengkap..." class="w-full pl-10 px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 outline-none transition resize-none"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- STEP 2: PILIH LAYANAN -->
                        <div class="mb-8">
                            <h4 class="font-bold text-sm text-gray-500 uppercase tracking-wide mb-4 border-b pb-2">2. Rincian Layanan</h4>
                            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 mb-4 bg-gray-50 p-4 rounded-lg border border-gray-200 items-end">
                                <div class="md:col-span-5">
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Jenis Layanan</label>
                                    <select id="jenisLayanan" onchange="hitungEstimasi()" class="w-full px-3 py-2 border border-gray-300 rounded-lg outline-none text-sm bg-white cursor-pointer focus:border-cyan-500 shadow-sm transition-all hover:border-cyan-400 focus:ring-2 focus:ring-cyan-100">
                                        <option value="" selected>-- Pilih Objek Retribusi --</option>
                                        <optgroup label="TARIF RETRIBUSI TEMPAT KHUSUS PARKIR (PASAR HIGIENIS)">
                                            <option value="3000">Sepeda Motor (Rp 3.000,00 / kendaraan / Jam)</option>
                                            <option value="5000">Mobil (Rp 5.000,00 / kendaraan / Jam)</option>
                                        </optgroup>
                                        <optgroup label="A.1. KAPAL PERIKANAN ≥ 30 GT (SAMUDERA/ZEE/ASING)">
                                            <option value="750">Jasa Tambat (Rp 750,00 / m / ¼ etmal)</option>
                                            <option value="200">Jasa Labuh (Rp 200,00 / m / ¼ etmal)</option>
                                        </optgroup>
                                        <optgroup label="A.2. KAPAL PERIKANAN S.D. 30 GT">
                                            <option value="0">5 GT (Gratis)</option>
                                            <option value="0">> 5 s.d. 10 GT (Gratis)</option>
                                            <option value="2500">> 10 s.d. 15 GT (Rp 2.500,00 / etmal)</option>
                                            <option value="3000">> 15 s.d. 20 GT (Rp 3.000,00 / etmal)</option>
                                            <option value="3500">> 20 s.d. 25 GT (Rp 3.500,00 / etmal)</option>
                                            <option value="4000">> 25 s.d. 30 GT (Rp 4.000,00 / etmal)</option>
                                            <option value="1000">Khusus Kapal 30 GT (Rp 1.000,00 / m / hari)</option>
                                        </optgroup>
                                        <optgroup label="C. KAPAL NON PERIKANAN">
                                            <option value="5000">Jasa Tambat (Samudra) (Rp 5.000,00 / m / etmal)</option>
                                            <option value="3000">Jasa Tambat (Nusantara) (Rp 3.000,00 / m / etmal)</option>
                                            <option value="2000">Jasa Tambat (Pantai) (Rp 2.000,00 / m / etmal)</option>
                                            <option value="1000">Jasa Labuh (Semua) (Rp 1.000,00 / m / etmal)</option>
                                        </optgroup>
                                        <optgroup label="D-G. KONDISI KHUSUS & KAPAL PEMERINTAH">
                                            <option value="3000">D. Kapal Rusak / Floating Repair (Rp 3.000,00 / GT / etmal)</option>
                                            <option value="4000">E. Tambat/Labuh > 30 Etmal (Rp 4.000,00 / GT / etmal)</option>
                                            <option value="0">F. Kapal Pemerintah/Penelitian (Gratis)</option>
                                            <option value="0">G. Kapal Patroli/Perang (Gratis)</option>
                                        </optgroup>
                                        <optgroup label="H. JASA KEPELABUHANAN LAINNYA">
                                            <option value="5000000">Sewa Cold Storage s.d 10 Ton (Rp 5.000.000,00 / Thn)</option>
                                            <option value="1000">Penjualan Es Balok (Rp 1.000,00 / kg)</option>
                                            <option value="40000">Pelayanan Air Bersih (Rp 40.000,00 / m³)</option>
                                            <option value="2000000">Sewa Mobil Forklift (Rp 2.000.000,00 / hari)</option>
                                            <option value="5000">Pas Masuk Truk/Bus (Rp 5.000,00)</option>
                                            <option value="2000">Pas Masuk Motor (Rp 2.000,00)</option>
                                            <option value="500">Jasa Kebersihan Kapal > 10-30 GT (Rp 500,00 / hari)</option>
                                        </optgroup>
                                    </select>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Volume</label>
                                    <input type="number" id="volumeItem" oninput="hitungEstimasi()" min="1" value="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 outline-none text-center">
                                </div>
                                <div class="md:col-span-3">
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Subtotal (Estimasi)</label>
                                    <input type="text" id="estimasiSubtotal" value="Rp 0,00" class="w-full px-3 py-2 border border-gray-200 bg-gray-100 rounded-lg text-sm font-bold text-maluku-deep cursor-not-allowed" readonly>
                                </div>
                                <div class="md:col-span-2">
                                    <button onclick="tambahItem()" class="w-full bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-2 rounded-lg text-sm flex justify-center items-center gap-2 transition transform active:scale-95 shadow-sm">
                                        <i class="fa-solid fa-plus"></i> Tambah
                                    </button>
                                </div>
                            </div>

                            <div class="overflow-x-auto rounded-lg border border-gray-200">
                                <table class="w-full text-sm text-left">
                                    <thead class="bg-gray-100 text-gray-600 font-bold uppercase text-xs">
                                        <tr>
                                            <th class="p-3">Uraian</th>
                                            <th class="p-3 text-right">Subtotal</th>
                                            <th class="p-3 text-center">Hapus</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tabelKeranjang" class="bg-white text-gray-700 divide-y divide-gray-100">
                                        <tr id="emptyRow"><td colspan="3" class="p-6 text-center text-gray-400 italic">Silakan pilih layanan dan klik Tambah.</td></tr>
                                    </tbody>
                                    <tfoot class="bg-maluku-deep text-white font-bold">
                                        <tr>
                                            <td class="p-3 text-right uppercase text-xs tracking-wider">Total Tagihan:</td>
                                            <td class="p-3 text-right text-lg text-cyan-300" id="grandTotal">Rp 0</td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <!-- STEP 3: PROSES BAYAR -->
                        <div class="pt-2">
                             <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-end">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 mb-1">ID Transaksi (Auto)</label>
                                    <div class="relative">
                                        <input type="text" id="kodeTransaksi" placeholder="Muncul setelah tambah item..." class="w-full pl-9 px-4 py-3 border border-gray-200 rounded-lg bg-gray-50 cursor-not-allowed font-mono text-maluku-deep font-bold text-sm" readonly>
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                            <i class="fa-solid fa-hashtag"></i>
                                        </div>
                                    </div>
                                </div>
                                <button onclick="tampilkanMetodeBayar()" class="w-full bg-maluku-deep hover:bg-[#003857] text-white font-bold py-3 rounded-lg shadow-lg flex justify-center items-center gap-2 transition transform hover:scale-[1.01]">
                                    Pilih Pembayaran <i class="fa-solid fa-chevron-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 4: METODE PEMBAYARAN -->
                    <div id="paymentMethodSection" class="hidden border-t border-gray-200 bg-slate-50 p-6 animate-[fadeIn_0.5s_ease-out]">
                        <h4 class="font-bold text-lg text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fa-regular fa-credit-card text-maluku-deep"></i> Metode Pembayaran
                        </h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
                                <h5 class="font-bold text-xs text-gray-500 uppercase mb-3">Transfer Virtual Account</h5>
                                <div class="space-y-2">
                                    <div onclick="selectBank(this, 'maluku')" class="payment-option p-3 border rounded-lg cursor-pointer hover:border-cyan-500 hover:bg-cyan-50 flex justify-between items-center transition">
                                        <div class="flex items-center gap-3"><div class="w-8 h-8 bg-blue-900 rounded flex items-center justify-center text-white text-[10px] font-bold">BPD</div><span class="font-bold text-gray-700 text-sm">Bank Maluku</span></div><i class="fa-solid fa-circle-check text-gray-200 check-icon"></i>
                                    </div>
                                    <div onclick="selectBank(this, 'bri')" class="payment-option p-3 border rounded-lg cursor-pointer hover:border-cyan-500 hover:bg-cyan-50 flex justify-between items-center transition">
                                        <div class="flex items-center gap-3"><div class="w-8 h-8 bg-[#00529c] rounded flex items-center justify-center text-white text-[10px] font-bold">BRI</div><span class="font-bold text-gray-700 text-sm">BRI</span></div><i class="fa-solid fa-circle-check text-gray-200 check-icon"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm flex flex-col">
                                <h5 class="font-bold text-xs text-gray-500 uppercase mb-3">QRIS (E-Wallet/Mobile Banking)</h5>
                                <div onclick="selectQRIS(this)" class="payment-option flex-1 w-full border-2 border-dashed border-gray-300 rounded-lg flex flex-col items-center justify-center cursor-pointer hover:border-cyan-500 hover:bg-cyan-50 transition p-6 group">
                                    <i class="fa-solid fa-qrcode text-5xl text-gray-300 group-hover:text-maluku-deep transition mb-3"></i>
                                    <div class="text-gray-500 group-hover:text-maluku-deep font-bold text-sm transition">Generate QR Code</div>
                                </div>
                            </div>
                        </div>
                        
                        <div id="detailPembayaran" class="hidden mt-6 p-6 bg-yellow-50 border border-yellow-200 rounded-lg text-center shadow-sm relative overflow-hidden">
                            <button onclick="tutupDetailPembayaran()" class="absolute top-2 right-2 text-yellow-600 hover:text-yellow-800 transition w-8 h-8 flex items-center justify-center rounded-full hover:bg-yellow-100" title="Batalkan Pembayaran"><i class="fa-solid fa-xmark text-lg"></i></button>
                            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-yellow-300 to-yellow-500"></div>
                            
                            <!-- Security Shield & Status -->
                            <div id="securityShield" class="hidden mb-4 flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center text-green-600 mb-2 shield-animate border-4 border-green-200">
                                    <i class="fa-solid fa-shield-halved text-3xl"></i>
                                </div>
                                <div class="text-xs font-bold text-green-700 tracking-wider uppercase">Enkripsi End-to-End Aktif</div>
                                <div class="text-[10px] text-gray-400 mt-1">Koneksi Aman Terverifikasi</div>
                            </div>

                            <!-- Loading Security Overlay -->
                            <div id="securityLoading" class="hidden flex-col items-center justify-center py-4">
                                <div class="w-12 h-12 border-4 border-gray-200 border-t-cyan-500 rounded-full animate-spin mb-3"></div>
                                <span class="text-sm font-bold text-gray-600 animate-pulse">Memverifikasi Saluran Aman...</span>
                                <span class="text-xs text-gray-400 mt-1">Pindai Malware & Enkripsi Data</span>
                            </div>

                            <div id="paymentInfoContent" class="hidden">
                                <div id="paymentStatusText" class="mb-4 text-sm font-bold text-gray-600 flex flex-col items-center justify-center gap-2"></div>
                                <p class="text-sm text-yellow-800 font-bold mb-1">Segera Selesaikan Pembayaran</p>
                                <div class="bg-white border border-gray-200 rounded-xl p-6 inline-block mb-4 max-w-full shadow-inner min-w-[280px]">
                                    <div id="nomorVA" class="flex flex-col items-center justify-center"></div>
                                </div>
                                <div id="actionContainer" class="w-full md:w-auto mx-auto">
                                    <button onclick="cekStatusManual()" id="btnCekStatus" class="w-full px-6 py-3 bg-maluku-deep hover:bg-[#003857] text-white font-bold rounded-lg shadow-md flex justify-center items-center gap-2 transition transform hover:scale-[1.02]">
                                        <i class="fa-solid fa-rotate"></i> Cek Status Pembayaran
                                    </button>
                                </div>
                            </div>

                            <div id="systemScanning" class="hidden w-full md:w-auto px-6 py-3 bg-slate-100 text-slate-500 rounded-xl border-2 border-dashed border-slate-300 flex-col justify-center items-center gap-2 mx-auto mt-2">
                                <div class="flex items-center gap-3">
                                    <div class="relative flex h-3 w-3">
                                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-maluku-accent opacity-75"></span>
                                      <span class="relative inline-flex rounded-full h-3 w-3 bg-maluku-accent"></span>
                                    </div>
                                    <span class="text-xs font-bold uppercase tracking-widest text-gray-600">Menghubungkan Server Bank...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- HASIL STATUS PEMBAYARAN & ARSIP -->
                <div id="hasilPencarian" class="hidden mt-8 bg-white rounded-xl overflow-hidden shadow-xl animate-[fadeIn_0.5s_ease-out] relative">
                    <button onclick="tutupHasilPencarian()" class="absolute top-4 right-4 text-white/70 hover:text-white transition w-8 h-8 flex items-center justify-center rounded-full hover:bg-white/20 z-20" title="Tutup Struk"><i class="fa-solid fa-xmark text-xl"></i></button>
                    <div class="bg-green-600 text-white p-6 text-center relative overflow-hidden">
                        <i class="fa-solid fa-circle-check text-6xl mb-3 animate-bounce shadow-sm rounded-full"></i>
                        <h4 class="font-bold text-2xl relative z-10">PEMBAYARAN SUKSES</h4>
                        <p class="text-green-100 relative z-10 text-sm">Terima kasih, retribusi Anda telah diterima.</p>
                        <!-- HASH DISPLAY -->
                        <div class="mt-4 p-2 bg-black/10 rounded border border-white/20 inline-block">
                            <div class="text-[10px] text-green-200 uppercase tracking-widest mb-1">Kode Validasi Hash (SHA-256)</div>
                            <div class="font-mono text-xs text-white break-all max-w-md mx-auto" id="displayHash">Loading Hash...</div>
                        </div>
                    </div>
                    
                    <div class="p-6 md:p-8">
                        <div class="flex flex-col md:flex-row gap-8">
                            <!-- Receipt Left -->
                            <div class="flex-1 space-y-4">
                                <div class="bg-slate-50 p-4 rounded-lg border border-slate-200">
                                    <div class="grid grid-cols-2 gap-4 text-sm">
                                        <div><p class="text-xs text-gray-500 uppercase">Nama Pembayar</p><p class="font-bold text-gray-800" id="receiptName">-</p></div>
                                        <div><p class="text-xs text-gray-500 uppercase">Total Bayar</p><p class="font-bold text-maluku-deep" id="receiptTotal">-</p></div>
                                        <div><p class="text-xs text-gray-500 uppercase">ID Transaksi</p><p class="font-mono text-gray-600" id="receiptId">-</p></div>
                                        <div><p class="text-xs text-gray-500 uppercase">Metode</p><p class="font-bold text-blue-600" id="receiptMethod">-</p></div>
                                    </div>
                                </div>
                                <button onclick="downloadBukti()" class="w-full border-2 border-maluku-deep text-maluku-deep hover:bg-maluku-deep hover:text-white font-bold py-3 rounded-lg flex justify-center items-center gap-2 transition group">
                                    <i class="fa-solid fa-file-pdf group-hover:scale-110 transition"></i> Unduh Tanda Terima Sah
                                </button>
                            </div>

                            <!-- Receipt Right: Cloud Sync & Archive -->
                            <div class="flex-1 relative">
                                <div id="cloudStatusContainer" class="h-full bg-blue-50 border border-blue-100 rounded-lg p-5 flex flex-col justify-center items-center text-center transition-all duration-500">
                                    <div id="cloudIcon" class="w-12 h-12 bg-white rounded-full shadow-sm text-blue-600 flex items-center justify-center mb-3">
                                        <i class="fa-solid fa-cloud-arrow-up text-xl animate-pulse"></i>
                                    </div>
                                    <h5 id="cloudTitle" class="text-sm font-bold text-blue-900 mb-2">Sinkronisasi Server</h5>
                                    <div class="w-full bg-gray-200 rounded-full h-2 mb-2 overflow-hidden max-w-[200px]">
                                        <div id="cloudProgressBar" class="bg-blue-600 h-2 rounded-full transition-all duration-1000" style="width: 5%"></div>
                                    </div>
                                    <p id="cloudText" class="text-xs text-blue-700">Menghubungkan ke elaporanretribusidaerah@gmail.com...</p>
                                </div>

                                <!-- Server Archive Panel -->
                                <div id="serverArchive" class="hidden h-full bg-slate-800 text-white rounded-lg p-5 flex flex-col relative overflow-hidden shadow-inner animate-[fadeIn_0.5s_ease-out]">
                                    <div class="flex justify-between items-center border-b border-slate-600 pb-3 mb-3">
                                        <div class="flex items-center gap-2">
                                            <i class="fa-solid fa-server text-cyan-400"></i>
                                            <span class="font-mono text-sm font-bold text-cyan-200">ARSIP SERVER DKP</span>
                                        </div>
                                    </div>
                                    <div class="flex-grow overflow-y-auto z-10 border border-slate-700 rounded bg-slate-900/50 mb-3 relative">
                                        <table class="w-full text-left border-collapse">
                                            <thead class="bg-slate-700 text-[10px] uppercase text-slate-300 sticky top-0">
                                                <tr>
                                                    <th class="p-2 font-semibold">No</th>
                                                    <th class="p-2 font-semibold">ID File</th>
                                                    <th class="p-2 font-semibold">Pengirim</th>
                                                    <th class="p-2 text-right font-semibold">Nominal</th>
                                                    <th class="p-2 text-center font-semibold">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody id="archiveTableBody" class="text-[10px] font-mono text-slate-200 divide-y divide-slate-700"></tbody>
                                        </table>
                                        <div id="emptyArchiveState" class="absolute inset-0 flex flex-col items-center justify-center text-slate-500 pointer-events-none hidden">
                                            <i class="fa-regular fa-folder-open text-3xl mb-2"></i>
                                            <span class="text-[10px]">Belum ada data arsip</span>
                                        </div>
                                    </div>
                                    <div class="mt-2 flex justify-end gap-2">
                                         <button onclick="hapusArsip('all')" class="text-[10px] bg-red-600/20 hover:bg-red-600 text-red-300 hover:text-white px-2 py-1 rounded transition">
                                            <i class="fa-solid fa-power-off"></i> Reset Sistem
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CHARTS AREA -->
                <div id="analytics-section" class="hidden mt-12 fade-in">
                    <h3 class="text-xl font-bold text-gray-800 mb-6 border-l-4 border-maluku-deep pl-4">Statistik Kontribusi Anda</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white p-6 rounded-xl shadow-sm"><h4 class="text-sm font-bold text-gray-500 mb-4 uppercase text-center">Tren Pendapatan Daerah</h4><div class="h-64"><canvas id="lineChart"></canvas></div></div>
                        <div class="bg-white p-6 rounded-xl shadow-sm"><h4 class="text-sm font-bold text-gray-500 mb-4 uppercase text-center">Sebaran Sektor</h4><div class="h-64 flex justify-center"><canvas id="doughnutChart"></canvas></div></div>
                    </div>
                </div>

            </div>
        </div>

        <!-- ======================= SECURITY CENTER ======================= -->
        <div id="security-page" class="hidden fade-in min-h-screen bg-slate-900 text-slate-300 font-mono">
            <!-- Top Status Bar -->
            <div class="bg-slate-950 border-b border-cyan-900/50 py-2 px-6 flex justify-between items-center text-xs sticky top-[60px] z-40">
                <div class="flex gap-4">
                    <div class="flex items-center gap-2 text-green-400"><span class="live-dot bg-green-500"></span> SYSTEM SECURE</div>
                    <div class="flex items-center gap-2 text-cyan-400"><i class="fa-solid fa-shield-halved"></i> FIREWALL ACTIVE</div>
                    <div class="flex items-center gap-2 text-yellow-400"><i class="fa-solid fa-lock"></i> AES-256 ENCRYPTED</div>
                </div>
                <div class="text-slate-500 font-mono">ADMIN_ACCESS_LEVEL: <span class="text-red-500 font-bold">ROOT</span></div>
            </div>

            <div class="p-6 container mx-auto max-w-7xl">
                <!-- Header -->
                <div class="mb-8 flex justify-between items-end border-b border-cyan-900/30 pb-4">
                    <div>
                        <h2 class="text-3xl font-bold text-white tracking-tight flex items-center gap-3">
                            <i class="fa-solid fa-user-secret text-cyan-500"></i> SECURITY CENTER
                        </h2>
                        <p class="text-sm text-cyan-600 mt-1 uppercase tracking-widest">Pusat Keamanan & Validasi QR Code Berstandar Ketat</p>
                    </div>
                    <div class="text-right">
                        <div class="text-xs text-slate-500">SERVER UPTIME</div>
                        <div class="text-xl font-bold text-white font-mono">99.98%</div>
                    </div>
                </div>

                <!-- Grid Layout -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    
                    <!-- COLUMN 1: QR INTEGRITY -->
                    <div class="lg:col-span-1 space-y-6">
                        <!-- QR Scan Visualizer -->
                        <div class="bg-slate-800/50 border border-cyan-900/50 rounded-lg p-1 relative overflow-hidden group">
                            <div class="absolute top-0 left-0 w-full h-1 bg-cyan-500/50 z-10 animate-scanline"></div>
                            <div class="bg-slate-950 p-6 rounded flex flex-col items-center justify-center h-64 relative">
                                <i class="fa-solid fa-qrcode text-8xl text-cyan-900 group-hover:text-cyan-600 transition duration-500 mb-4 opacity-50"></i>
                                <div class="text-cyan-400 font-bold text-sm tracking-widest animate-pulse">SCANNING INTEGRITY...</div>
                                <div class="text-[10px] text-cyan-700 mt-2 text-center max-w-[200px]">SHA-256 HASH VERIFICATION RUNNING</div>
                            </div>
                        </div>

                        <!-- NEW: SIMULATE ATTACK BUTTON -->
                        <div class="mt-4">
                            <button onclick="simulateHack()" class="w-full bg-red-900/30 border border-red-800 text-red-400 hover:text-white hover:bg-red-800 p-3 rounded font-bold transition flex items-center justify-center gap-2">
                                <i class="fa-solid fa-bug"></i> SIMULATE THREAT ATTACK
                            </button>
                        </div>

                        <!-- Stats Cards -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-slate-800 p-4 rounded border-l-2 border-green-500">
                                <div class="text-xs text-slate-400">VALID QRs</div>
                                <div class="text-2xl font-bold text-white">8,242</div>
                            </div>
                            <div class="bg-slate-800 p-4 rounded border-l-2 border-red-500">
                                <div class="text-xs text-slate-400">TAMPER ATTEMPTS</div>
                                <div class="text-2xl font-bold text-white">0</div>
                            </div>
                        </div>

                        <!-- Encryption Panel -->
                        <div class="bg-slate-800 p-5 rounded border border-slate-700">
                            <h4 class="text-sm font-bold text-white mb-4 border-b border-slate-700 pb-2"><i class="fa-solid fa-key text-yellow-500 mr-2"></i> ENCRYPTION LAYER</h4>
                            <div class="space-y-3 text-xs">
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Protocol</span>
                                    <span class="text-cyan-400">TLS 1.3 (Strict)</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Cipher Suite</span>
                                    <span class="text-cyan-400">AES_256_GCM</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Key Rotation</span>
                                    <span class="text-green-400">Auto (24h)</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- COLUMN 2: LIVE THREAT MAP (Simulated) -->
                    <div class="lg:col-span-2 space-y-6">
                        <div class="bg-slate-800/80 border border-slate-700 rounded-lg p-6 relative h-[400px]">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-white font-bold text-sm"><i class="fa-solid fa-globe text-cyan-500 mr-2"></i> LIVE THREAT MONITOR</h3>
                                <div class="flex gap-2">
                                    <span class="px-2 py-1 bg-green-500/10 text-green-400 text-[10px] rounded border border-green-500/20" id="threatStatusBadge">NO ACTIVE THREATS</span>
                                </div>
                            </div>
                            
                            <!-- Graph Canvas -->
                            <div class="w-full h-[300px] relative">
                                <canvas id="securityChart"></canvas>
                                <!-- Overlay Grid -->
                                <div class="absolute inset-0 bg-[linear-gradient(rgba(14,165,233,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(14,165,233,0.03)_1px,transparent_1px)] bg-[size:20px_20px] pointer-events-none"></div>
                            </div>
                        </div>

                        <!-- LIVE LOGS TERMINAL -->
                        <div class="bg-black rounded-lg border border-slate-800 p-4 font-mono text-xs h-[250px] overflow-hidden flex flex-col shadow-inner">
                            <div class="flex items-center justify-between mb-2 text-slate-500 border-b border-slate-800 pb-2">
                                <span>TERMINAL_OUTPUT :: /var/log/syslog/security</span>
                                <span class="flex gap-1"><div class="w-2 h-2 rounded-full bg-red-500"></div><div class="w-2 h-2 rounded-full bg-yellow-500"></div><div class="w-2 h-2 rounded-full bg-green-500"></div></span>
                            </div>
                            <div id="security-logs" class="terminal-scroll overflow-y-auto flex-grow space-y-1 text-green-500/80">
                                <!-- JS will populate this -->
                                <div>> SYSTEM_INIT... [OK]</div>
                                <div>> LOADING_MODULES: QR_VALIDATOR, FIREWALL, AUTH... [OK]</div>
                            </div>
                            <div class="mt-2 text-cyan-500 blinking-cursor">> _</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <footer class="bg-maluku-deep text-white py-10 border-t border-cyan-800 mt-auto">
        <div class="container mx-auto px-4 text-center">
            <div class="mb-4"><h3 class="font-bold text-lg leading-none">DKP PROVINSI MALUKU</h3><p class="text-xs text-cyan-200 mt-1">Maju, Mandiri, Berkeadilan</p></div>
            <p class="text-sm opacity-80 mb-2">Jl. Nona Saar Sopacua, Kel. Wainitu, Kec. Nusaniwe, Kota Ambon</p>
            <p class="text-xs opacity-60">&copy; 2026 Dinas Kelautan dan Perikanan Provinsi Maluku. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- JAVASCRIPT LOGIC -->
    <script>
        let myLineChart = null;
        let myDoughnutChart = null;
        let mySecurityChart = null;
        let serverArchives = []; 
        let securityInterval = null;
        let lastGeneratedHash = ""; 

        document.addEventListener('DOMContentLoaded', () => {
            const dateDisplay = document.getElementById('currentDateDisplay');
            if(dateDisplay) {
                const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                dateDisplay.innerText = new Date().toLocaleDateString('id-ID', options);
            }
            const clockEl = document.getElementById('clock');
            if(clockEl) {
                setInterval(() => { clockEl.innerText = new Date().toLocaleTimeString('id-ID'); }, 1000);
            }
        });

        // --- NEW: SHA-256 Hashing Function ---
        async function generateSHA256(message) {
            const msgBuffer = new TextEncoder().encode(message);
            const hashBuffer = await crypto.subtle.digest('SHA-256', msgBuffer);
            const hashArray = Array.from(new Uint8Array(hashBuffer));
            const hashHex = hashArray.map(b => b.toString(16).padStart(2, '0')).join('');
            return hashHex;
        }

        function showToast(message, type = 'error') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            let iconClass = type === 'success' ? 'fa-circle-check text-green-500' : 'fa-circle-exclamation text-red-500';
            let borderClass = type === 'success' ? 'border-green-500' : 'border-red-500';
            toast.className = `toast ${borderClass}`;
            toast.innerHTML = `<i class="fa-solid ${iconClass} text-lg"></i><span>${message}</span>`;
            container.appendChild(toast);
            setTimeout(() => { toast.style.animation = 'slideIn 0.3s ease-in reverse forwards'; setTimeout(() => toast.remove(), 300); }, 3000);
        }

        // --- NEW: ADMIN AUTHENTICATION LOGIC ---
        function showAdminLogin() {
            document.getElementById('adminLoginModal').classList.remove('hidden');
            document.getElementById('adminPassword').value = '';
            document.getElementById('adminPassword').focus();
        }

        function closeAdminLogin() {
            document.getElementById('adminLoginModal').classList.add('hidden');
        }

        function verifyAdmin() {
            const input = document.getElementById('adminPassword').value;
            // Simple hardcoded check for demo purposes
            if (input === 'admin123') {
                closeAdminLogin();
                showPage('security');
                showToast("Access Granted: Welcome Admin", "success");
            } else {
                showToast("Access Denied: Invalid Credentials", "error");
                const passInput = document.getElementById('adminPassword');
                passInput.classList.add('border-red-500', 'animate-pulse');
                setTimeout(() => {
                    passInput.classList.remove('border-red-500', 'animate-pulse');
                }, 1000);
            }
        }

        function showPage(pageId) {
            const loader = document.getElementById('pageLoader');
            loader.classList.remove('opacity-0');
            
            if (pageId !== 'security' && securityInterval) {
                clearInterval(securityInterval);
                securityInterval = null;
            }

            setTimeout(() => {
                const landing = document.getElementById('landing-page');
                const dashboard = document.getElementById('dashboard-page');
                const security = document.getElementById('security-page');
                
                landing.classList.add('hidden');
                dashboard.classList.add('hidden');
                security.classList.add('hidden');

                if (pageId === 'dashboard') {
                    dashboard.classList.remove('hidden');
                    document.getElementById('stats-container').classList.remove('hidden');
                    document.getElementById('stats-container').classList.add('grid');
                } else if (pageId === 'security') {
                    security.classList.remove('hidden');
                    initSecurityDashboard();
                } else {
                    landing.classList.remove('hidden');
                }
                
                window.scrollTo({ top: 0 });
                loader.classList.add('opacity-0');
            }, 400);
        }

        function toggleMobileMenu() { document.getElementById('mobile-menu').classList.toggle('hidden'); }

        let keranjang = [];
        let currentGrandTotal = 0;
        let selectedPaymentMethod = '';
        let statsTotal = 0;
        let statsCount = 0;
        const TARGET_HARIAN = 50000000; 

        function formatRupiah(amount) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(amount);
        }

        function hitungEstimasi() {
            const select = document.getElementById('jenisLayanan');
            const qtyInput = document.getElementById('volumeItem');
            const estimasiInput = document.getElementById('estimasiSubtotal');
            const harga = parseInt(select.value) || 0;
            const volume = parseInt(qtyInput.value) || 0;
            const total = harga * volume;
            if(estimasiInput) { estimasiInput.value = formatRupiah(total); }
        }

        function updateDashboardStats(isPaid) {
            if (isPaid) {
                statsTotal += currentGrandTotal;
                document.getElementById('statsTotalTransaksi').innerText = formatRupiah(statsTotal);
                let percentage = (statsTotal / TARGET_HARIAN) * 100;
                document.getElementById('statsPersentasePendapatan').innerText = percentage.toFixed(2) + "%";
                statsCount += 1;
                document.getElementById('statsJumlahTransaksi').innerText = statsCount;
                const heroCounter = document.getElementById('heroTransaksiCount');
                if(heroCounter) { heroCounter.innerText = statsCount; }
                document.getElementById('statsTagihanAktif').innerText = "0";
            } else {
                if (keranjang.length > 0) { document.getElementById('statsTagihanAktif').innerText = "1"; } 
                else { document.getElementById('statsTagihanAktif').innerText = "0"; }
            }
        }

        function tambahItem() {
            const select = document.getElementById('jenisLayanan');
            const qtyInput = document.getElementById('volumeItem');
            const namaPembayar = document.getElementById('namaPembayar').value;
            // Validate Phone Number
            const hpPembayar = document.getElementById('hpPembayar').value;

            if (namaPembayar.trim() === "") { showToast("Mohon isi Nama Pembayar terlebih dahulu."); document.getElementById('namaPembayar').focus(); return; }
            if (hpPembayar.trim() === "") { showToast("Mohon isi Nomor HP untuk OTP."); document.getElementById('hpPembayar').focus(); return; }
            
            if (!select.value) { showToast("Silakan pilih jenis layanan."); return; }
            if (qtyInput.value < 1) { showToast("Volume minimal 1."); return; }

            const kodeInput = document.getElementById('kodeTransaksi');
            if (kodeInput.value.trim() === "") {
                const now = new Date();
                const random = Math.floor(1000 + Math.random() * 9000);
                const code = `INV/DKP/${now.getFullYear()}${String(now.getMonth()+1).padStart(2,'0')}${String(now.getDate()).padStart(2,'0')}/${random}`;
                kodeInput.value = code;
                kodeInput.classList.add('auto-generated');
            }

            const harga = parseInt(select.value);
            const volume = parseInt(qtyInput.value);
            const namaLayanan = select.options[select.selectedIndex].text;
            const subtotal = harga * volume;

            keranjang.push({ id: Date.now(), nama: namaLayanan, volume: volume, harga: harga, total: subtotal });
            renderTabel();
            updateDashboardStats(false);
            select.value = ""; qtyInput.value = "1";
        }

        function renderTabel() {
            const tbody = document.getElementById('tabelKeranjang');
            tbody.innerHTML = "";
            let grandTotal = 0;
            if (keranjang.length === 0) {
                tbody.innerHTML = `<tr id="emptyRow"><td colspan="3" class="p-6 text-center text-gray-400 italic">Silakan pilih layanan dan klik Tambah.</td></tr>`;
                document.getElementById('kodeTransaksi').value = "";
                document.getElementById('kodeTransaksi').classList.remove('auto-generated');
            } else {
                keranjang.forEach((item, index) => {
                    grandTotal += item.total;
                    tbody.innerHTML += `<tr class="border-b hover:bg-gray-50 transition"><td class="p-3"><div class="font-bold text-gray-800">${item.nama}</div></td><td class="p-3 text-right font-bold text-maluku-deep">${formatRupiah(item.total)}</td><td class="p-3 text-center"><button onclick="hapusItem(${index})" class="text-red-400 hover:text-red-600 hover:bg-red-50 p-2 rounded-full transition"><i class="fa-solid fa-trash"></i></button></td></tr>`;
                });
            }
            document.getElementById('grandTotal').innerText = formatRupiah(grandTotal);
            currentGrandTotal = grandTotal;
        }

        function hapusItem(index) {
            keranjang.splice(index, 1);
            renderTabel();
            updateDashboardStats(false);
        }

        function tampilkanMetodeBayar() {
            if (keranjang.length === 0) { showToast("Keranjang masih kosong."); return; }
            const section = document.getElementById('paymentMethodSection');
            section.classList.remove('hidden');
            section.scrollIntoView({ behavior: 'smooth' });
        }

        function clearSelections() {
            document.querySelectorAll('.payment-option').forEach(el => {
                el.classList.remove('selected-method');
                const icon = el.querySelector('.check-icon');
                if(icon) { icon.classList.remove('text-cyan-500'); icon.classList.add('text-gray-200'); }
            });
        }

        function initiateSecurePayment(contentHtml) {
            const detailDiv = document.getElementById('detailPembayaran');
            const loadingDiv = document.getElementById('securityLoading');
            const contentDiv = document.getElementById('paymentInfoContent');
            const shieldDiv = document.getElementById('securityShield');
            
            detailDiv.classList.remove('hidden');
            loadingDiv.classList.remove('hidden');
            loadingDiv.classList.add('flex');
            contentDiv.classList.add('hidden');
            shieldDiv.classList.add('hidden');
            
            setTimeout(() => {
                loadingDiv.classList.add('hidden');
                loadingDiv.classList.remove('flex');
                contentDiv.classList.remove('hidden');
                shieldDiv.classList.remove('hidden');
                document.getElementById('nomorVA').innerHTML = contentHtml;
                const btn = document.getElementById('btnCekStatus');
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-rotate"></i> Cek Status Pembayaran';
                btn.classList.add('bg-maluku-deep');
                btn.classList.remove('bg-green-600', 'cursor-not-allowed');
                document.getElementById('systemScanning').classList.add('hidden');
            }, 1500); 
        }

        function selectBank(el, bankName) {
            clearSelections();
            el.classList.add('selected-method');
            const icon = el.querySelector('.check-icon');
            if(icon) { icon.classList.remove('text-gray-200'); icon.classList.add('text-cyan-500'); }
            selectedPaymentMethod = `Virtual Account ${bankName.toUpperCase()}`;
            
            let vaNumber = "77012026007"; 
            if (bankName === 'maluku') { vaNumber = "77017777777"; } 
            else if (bankName === 'bri') { vaNumber = "00277777777"; }
            
            const content = `<div class="text-sm text-gray-500 mb-1">Nomor Virtual Account</div><div class="text-2xl font-mono font-bold text-maluku-deep tracking-wider text-center">${vaNumber}</div><div class="text-xs text-green-600 font-bold mt-2"><i class="fa-solid fa-lock"></i> Secured Channel</div>`;
            initiateSecurePayment(content);
        }

        function selectQRIS(el) {
            clearSelections();
            el.classList.add('selected-method');
            selectedPaymentMethod = "QRIS Bersama";
            const content = `<i class="fa-solid fa-qrcode text-8xl text-gray-800 mb-2"></i><div class="text-xs font-mono bg-gray-100 px-2 py-1 rounded">NMID: ID777DKPMALUKU</div><div class="text-xs text-green-600 font-bold mt-2"><i class="fa-solid fa-lock"></i> Verified Merchant</div>`;
            initiateSecurePayment(content);
        }

        function cekStatusManual() {
            const btn = document.getElementById('btnCekStatus');
            const scanContainer = document.getElementById('systemScanning');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-satellite-dish fa-spin"></i> Sinkronisasi Data...';
            btn.classList.replace('bg-maluku-deep', 'bg-slate-400');
            scanContainer.classList.remove('hidden');
            
            setTimeout(() => {
                btn.innerHTML = '<i class="fa-solid fa-shield-halved"></i> Verifikasi OTP...';
                btn.classList.replace('bg-slate-400', 'bg-blue-600');
                btn.classList.replace('text-slate-500', 'text-white');
                const total = document.getElementById('grandTotal').innerText;
                
                // Trigger Modal OTP instead of direct verification
                setTimeout(() => { 
                    tampilkanKonfirmasiModal(); 
                }, 1000);
            }, 2000); 
        }

        function tutupDetailPembayaran() {
            document.getElementById('detailPembayaran').classList.add('hidden');
            clearSelections();
        }

        function tutupHasilPencarian() {
            document.getElementById('hasilPencarian').classList.add('hidden');
            document.getElementById('jenisLayanan').scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function tampilkanKonfirmasiModal() {
            const hp = document.getElementById('hpPembayar').value;
            if(!hp) { showToast("Nomor HP wajib diisi untuk verifikasi OTP!", "error"); return; }

            document.getElementById('modalNama').innerText = document.getElementById('namaPembayar').value;
            document.getElementById('modalTotal').innerText = formatRupiah(currentGrandTotal);
            document.getElementById('modalHp').innerText = hp;
            
            // Reset OTP Input
            document.getElementById('otpInput').value = '';
            document.getElementById('otpStatus').innerHTML = `<i class="fa-regular fa-paper-plane"></i> Klik 'Kirim Kode' untuk mendapatkan OTP.`;
            
            document.getElementById('confirmationModal').classList.remove('hidden');
        }

        function kirimUlangOTP() {
            const hp = document.getElementById('hpPembayar').value;
            const btn = document.getElementById('btnResendOTP');
            
            btn.disabled = true;
            btn.innerText = "Mengirim...";
            
            setTimeout(() => {
                btn.innerText = "Terkirim";
                btn.classList.add('bg-green-50', 'text-green-600', 'border-green-200');
                const randomOTP = Math.floor(1000 + Math.random() * 9000);
                document.getElementById('otpStatus').innerHTML = `<span class="text-green-600 font-bold"><i class="fa-solid fa-check"></i> Kode terkirim ke ${hp}</span> <span class="text-xs text-gray-400">(Simulasi: ${randomOTP})</span>`;
                
                // Auto fill for demo purposes after 2 seconds
                setTimeout(() => {
                    document.getElementById('otpInput').value = randomOTP;
                    btn.disabled = false;
                    btn.innerText = "Kirim Ulang";
                    btn.classList.remove('bg-green-50', 'text-green-600', 'border-green-200');
                }, 2000);
            }, 1500);
        }

        function tutupModal() { document.getElementById('confirmationModal').classList.add('hidden'); }

        function prosesVerifikasi() {
            const otp = document.getElementById('otpInput').value;
            if(otp.length < 4) { showToast("Masukkan kode OTP yang valid.", "error"); return; }

            tutupModal();
            document.getElementById('paymentMethodSection').classList.add('hidden');
            document.getElementById('receiptName').innerText = document.getElementById('namaPembayar').value;
            document.getElementById('receiptTotal').innerText = formatRupiah(currentGrandTotal);
            document.getElementById('receiptId').innerText = document.getElementById('kodeTransaksi').value;
            document.getElementById('receiptMethod').innerText = selectedPaymentMethod;
            
            const resultSection = document.getElementById('hasilPencarian');
            resultSection.classList.remove('hidden');
            resultSection.scrollIntoView({ behavior: 'smooth' });
            
            animateCloudSync();
            updateDashboardStats(true); 
        }

        async function animateCloudSync() {
            const bar = document.getElementById('cloudProgressBar');
            const title = document.getElementById('cloudTitle');
            const cloudContainer = document.getElementById('cloudStatusContainer');
            const archiveContainer = document.getElementById('serverArchive');

            const nama = document.getElementById('namaPembayar').value || "-";
            const total = document.getElementById('grandTotal').innerText;
            const trxId = document.getElementById('kodeTransaksi').value;
            const bank = selectedPaymentMethod;
            const alamat = document.getElementById('alamatPembayar').value || "-";
            const timestamp = new Date().toISOString();

            // --- GENERATE SHA-256 HASH ---
            const rawString = `${trxId}|${nama}|${total}|${bank}|${timestamp}`;
            const secureHash = await generateSHA256(rawString);
            const shortHash = secureHash.substring(0, 16).toUpperCase(); 
            lastGeneratedHash = secureHash; // Store globally for display

            serverArchives.push({
                id: trxId,
                nama: nama,
                bank: bank,
                total: total,
                waktu: new Date().toLocaleString('id-ID'),
                alamat: alamat,
                hash: secureHash // Save hash
            });

            // Display Hash in UI
            document.getElementById('displayHash').innerText = secureHash;

            bar.style.width = "40%";
            setTimeout(() => { bar.style.width = "80%"; title.innerText = "Verifikasi Hash SHA-256..."; }, 1500);
            setTimeout(() => {
                bar.style.width = "100%";
                cloudContainer.classList.add('hidden');
                archiveContainer.classList.remove('hidden');
                renderArchiveTable();
                document.getElementById('analytics-section').classList.remove('hidden');
                initCharts();
            }, 2500);
        }

        function renderArchiveTable() {
            const tbody = document.getElementById('archiveTableBody');
            const emptyState = document.getElementById('emptyArchiveState');
            tbody.innerHTML = '';
            if (serverArchives.length === 0) {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
                serverArchives.forEach((data, index) => {
                    const row = document.createElement('tr');
                    row.className = "hover:bg-slate-800 transition border-b border-slate-700 last:border-0";
                    row.innerHTML = `
                        <td class="p-2 text-slate-400">${index + 1}</td>
                        <td class="p-2 font-mono text-white">${data.id.split('/').pop()}</td>
                        <td class="p-2 truncate max-w-[80px]" title="${data.nama}">${data.nama}</td>
                        <td class="p-2 text-right text-green-400 font-bold">${data.total}</td>
                        <td class="p-2 text-center flex justify-center gap-2">
                            <button onclick="downloadArsip(${index})" class="text-blue-400 hover:text-blue-300" title="Unduh File"><i class="fa-solid fa-file-arrow-down"></i></button>
                            <button onclick="hapusArsip(${index})" class="text-red-400 hover:text-red-300" title="Hapus File"><i class="fa-solid fa-trash"></i></button>
                        </td>`;
                    tbody.prepend(row);
                });
            }
        }

        function downloadArsip(index) {
            const data = serverArchives[index];
            if(!data) return;
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();
            
            doc.setFontSize(14); doc.setFont("helvetica", "bold");
            doc.text("PEMERINTAH PROVINSI MALUKU", 105, 20, null, null, "center");
            doc.setFontSize(10); doc.setFont("helvetica", "normal");
            doc.text("ARSIP SERVER - VERIFIKASI KEAMANAN", 105, 30, null, null, "center");
            doc.line(15, 35, 195, 35);

            let y = 50;
            doc.text(`ID Transaksi: ${data.id}`, 20, y); y+=10;
            doc.text(`Nama: ${data.nama}`, 20, y); y+=10;
            doc.text(`Total: ${data.total}`, 20, y); y+=10;
            
            doc.setFillColor(230, 255, 230); // Light green background
            doc.rect(15, y, 180, 25, 'F');
            y+=5;
            doc.setFont("courier", "bold");
            doc.setFontSize(8);
            doc.text("KODE VALIDASI HASH (SHA-256):", 20, y); y+=5;
            doc.text(data.hash, 20, y); // Print full hash
            y+=10;
            doc.setFont("helvetica", "normal");
            doc.text("Data ini telah diverifikasi oleh Security Center DKP.", 20, y);
            
            doc.save(`Arsip_${data.id.split('/').pop()}.pdf`);
            showToast("File arsip diunduh.", "success");
        }

        function hapusArsip(index) {
            if (index === 'all') {
                if(confirm("Reset seluruh sistem?")) resetSystem();
            } else {
                if(confirm("Hapus file ini?")) {
                    serverArchives.splice(index, 1);
                    renderArchiveTable();
                }
            }
        }

        function resetSystem() {
            keranjang = [];
            currentGrandTotal = 0;
            serverArchives = [];
            document.getElementById('namaPembayar').value = '';
            document.getElementById('hpPembayar').value = ''; // Reset HP
            document.getElementById('kodeTransaksi').value = '';
            document.getElementById('tabelKeranjang').innerHTML = `<tr id="emptyRow"><td colspan="3" class="p-6 text-center text-gray-400 italic">Silakan pilih layanan dan klik Tambah.</td></tr>`;
            document.getElementById('grandTotal').innerText = 'Rp 0,00';
            document.getElementById('paymentMethodSection').classList.add('hidden');
            document.getElementById('hasilPencarian').classList.add('hidden');
            
            document.getElementById('serverArchive').classList.add('hidden');
            document.getElementById('cloudStatusContainer').classList.remove('hidden');
            document.getElementById('cloudProgressBar').style.width = '5%';
            document.getElementById('cloudTitle').innerText = 'Sinkronisasi Server';
            
            showToast("Sistem di-reset.", "success");
            document.getElementById('jenisLayanan').scrollIntoView({ behavior: 'smooth' });
        }

        function downloadBukti() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();
            const trxId = document.getElementById('receiptId').innerText;
            const nama = document.getElementById('receiptName').innerText;
            const currentHash = lastGeneratedHash || "PENDING_VERIFICATION";
            
            doc.setFontSize(14); doc.setFont("helvetica", "bold");
            doc.text("BUKTI PEMBAYARAN SAH", 105, 20, null, null, "center");
            doc.setFontSize(10); doc.setFont("helvetica", "normal");
            doc.text(`ID: ${trxId}`, 105, 30, null, null, "center");
            doc.text("LUNAS", 105, 40, null, null, "center");
            
            // SECURITY HASH SECTION IN PDF
            doc.setLineWidth(0.5);
            doc.line(15, 120, 195, 120);
            doc.setFont("helvetica", "bold");
            doc.text("DIGITAL SECURITY VALIDATION", 105, 130, null, null, "center");
            doc.setFontSize(8);
            doc.setFont("courier", "normal");
            doc.text("SHA-256 HASH:", 20, 140);
            // Split hash if too long (though usually fits in A4)
            doc.text(currentHash, 20, 145);
            
            // Simulation of QR Code Content (Text representation)
            doc.rect(80, 155, 50, 50); // QR Box placeholder
            doc.setFontSize(10);
            doc.text("QR VERIFIED", 105, 180, null, null, "center");
            
            doc.save(`Bukti_${trxId}.pdf`);
        }

        function initCharts() {
            if(myLineChart) myLineChart.destroy();
            const ctxLine = document.getElementById('lineChart');
            myLineChart = new Chart(ctxLine, {
                type: 'line',
                data: { labels: ['Jan', 'Feb', 'Mar'], datasets: [{ label: 'Pendapatan', data: [12, 19, 15], borderColor: '#004c75', tension: 0.4 }] }
            });
            
            if(myDoughnutChart) myDoughnutChart.destroy();
            const ctxDoughnut = document.getElementById('doughnutChart');
            myDoughnutChart = new Chart(ctxDoughnut, {
                type: 'doughnut',
                data: { labels: ['A', 'B'], datasets: [{ data: [70, 30], backgroundColor: ['#004c75', '#0ea5e9'] }] }
            });
        }

        // ================= SECURITY CENTER LOGIC =================
        function initSecurityDashboard() {
            if (mySecurityChart) mySecurityChart.destroy();
            const ctxSec = document.getElementById('securityChart');
            const initialData = Array(20).fill(0).map(() => Math.floor(Math.random() * 20));
            const labels = Array(20).fill('');

            mySecurityChart = new Chart(ctxSec, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Traffic Anomalies',
                        data: initialData,
                        borderColor: '#00ff9d',
                        borderWidth: 1,
                        backgroundColor: 'rgba(0, 255, 157, 0.1)',
                        fill: true,
                        tension: 0.4,
                        pointRadius: 0
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, scales: { x: { display: false }, y: { display: false, min: 0, max: 100 } }, plugins: { legend: { display: false } }, animation: false }
            });

            const logContainer = document.getElementById('security-logs');
            const messages = [
                "QR_VALIDATION: HASH_MATCH [OK]",
                "IP_FILTER: 192.168.1.4 ALLOWED",
                "ENCRYPTION: KEY_ROTATION_CHECK... [PASS]",
                "FIREWALL: BLOCK PORT 22 (SSH) ATTEMPT",
                "DB_SYNC: INTEGRITY_CHECK 100%",
                "QR_GENERATE: NEW_TOKEN ASSIGNED",
                "AUTH: ADMIN_SESSION_ACTIVE",
                "SSL: HANDSHAKE SUCCESS TLS 1.3"
            ];

            if (securityInterval) clearInterval(securityInterval);
            
            securityInterval = setInterval(() => {
                const randomMsg = messages[Math.floor(Math.random() * messages.length)];
                const time = new Date().toLocaleTimeString('en-US', {hour12: false});
                const logItem = document.createElement('div');
                logItem.className = "text-[10px] hover:text-white transition";
                
                let coloredMsg = "";
                if (lastGeneratedHash && Math.random() > 0.7) {
                     coloredMsg = `<span class='text-yellow-400'>VALIDATING TRANSACTION HASH:</span> ${lastGeneratedHash.substring(0, 20)}... [MATCHED]`;
                } else {
                    coloredMsg = randomMsg
                        .replace("BLOCK", "<span class='text-red-500'>BLOCK</span>")
                        .replace("OK", "<span class='text-green-400'>OK</span>")
                        .replace("PASS", "<span class='text-green-400'>PASS</span>")
                        .replace("SUCCESS", "<span class='text-cyan-400'>SUCCESS</span>");
                }

                logItem.innerHTML = `<span class="text-slate-500">[${time}]</span> ${coloredMsg}`;
                logContainer.appendChild(logItem);
                logContainer.scrollTop = logContainer.scrollHeight;
                if (logContainer.children.length > 50) logContainer.removeChild(logContainer.firstChild);

                if (mySecurityChart) {
                    const data = mySecurityChart.data.datasets[0].data;
                    data.shift();
                    data.push(Math.floor(Math.random() * 30));
                    mySecurityChart.update();
                }
            }, 800);
        }

        // --- NEW: SIMULATE HACK & SOP DISPLAY ---
        function simulateHack() {
            document.getElementById('hackAlertModal').classList.remove('hidden');
            
            // Start Auto SOP Sequence
            const steps = [1, 2, 3, 4, 5];
            let currentStep = 0;
            const bar = document.getElementById('lockdown-bar');
            const percent = document.getElementById('lockdown-percent');
            const resolveBtn = document.getElementById('resolveBtn');

            const interval = setInterval(() => {
                if (currentStep >= steps.length) {
                    clearInterval(interval);
                    // Enable Reboot Button
                    resolveBtn.disabled = false;
                    resolveBtn.innerHTML = '<i class="fa-solid fa-power-off mr-2"></i> SYSTEM SECURED - REBOOT NOW';
                    resolveBtn.classList.remove('opacity-50');
                    return;
                }

                const stepId = steps[currentStep];
                document.getElementById(`sop-step-${stepId}`).classList.remove('opacity-50');
                document.getElementById(`sop-step-${stepId}`).classList.add('text-white', 'font-bold');
                
                // Show spinner
                document.getElementById(`spin-${stepId}`).classList.remove('hidden');
                
                setTimeout(() => {
                    // Complete step
                    document.getElementById(`spin-${stepId}`).classList.add('hidden');
                    document.getElementById(`check-${stepId}`).classList.remove('hidden');
                    
                    // Update Bar
                    const progress = ((currentStep + 1) / steps.length) * 100;
                    bar.style.width = `${progress}%`;
                    percent.innerText = `${progress}%`;
                    
                    // Add log
                    const log = document.getElementById('threat-log');
                    const newLog = document.createElement('div');
                    newLog.className = "text-green-400";
                    newLog.innerText = `> [SOP] STEP ${stepId} EXECUTED SUCCESSFULLY.`;
                    log.appendChild(newLog);
                    log.scrollTop = log.scrollHeight;

                    currentStep++;
                }, 800); // Step delay

            }, 1200); // Sequence delay
        }

        function resolveThreat() {
            const btn = document.getElementById('resolveBtn');
            btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> REBOOTING...';
            setTimeout(() => {
                location.reload(); // Refresh page to simulate clean reboot
            }, 1500);
        }
    </script>
</body>
</html>