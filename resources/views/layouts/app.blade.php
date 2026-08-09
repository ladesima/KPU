<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'KPU GenBI Sulsel 2026/2027') - Pemilihan Ketua Wilayah & Komisariat</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: {
                            800: '#0b192c',
                            900: '#060e1a',
                            950: '#03070d',
                        },
                        bi: {
                            blue: '#0A2540',
                            lightBlue: '#1E3A8A',
                            gold: '#D4AF37',
                            amber: '#F59E0B',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Alpine.js & Chart.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Custom CSS for Glow & Glassmorphism -->
    <style>
        body {
            background-color: #060e1a;
            color: #f1f5f9;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-image: 
                radial-gradient(at 10% 10%, rgba(10, 37, 64, 0.7) 0px, transparent 50%),
                radial-gradient(at 90% 90%, rgba(212, 175, 55, 0.15) 0px, transparent 50%);
            background-attachment: fixed;
        }

        .glass-card {
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .glass-card-gold {
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(212, 175, 55, 0.3);
            box-shadow: 0 10px 30px -10px rgba(212, 175, 55, 0.2);
        }

        .gold-gradient-text {
            background: linear-gradient(135deg, #FDE68A 0%, #D4AF37 50%, #F59E0B 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .blue-gradient-btn {
            background: linear-gradient(135deg, #1D4ED8 0%, #1E3A8A 100%);
            box-shadow: 0 4px 15px rgba(29, 78, 216, 0.35);
        }
        .blue-gradient-btn:hover {
            background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        }

        .gold-gradient-btn {
            background: linear-gradient(135deg, #D4AF37 0%, #B48811 100%);
            color: #060e1a;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.35);
        }
        .gold-gradient-btn:hover {
            background: linear-gradient(135deg, #F59E0B 0%, #D4AF37 100%);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between">

    <!-- Header Navigation -->
    <header class="sticky top-0 z-50 glass-card border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-24 gap-4">
                
                <!-- Left Side: Brand Logo Icon + Navigation Links -->
                <div class="flex items-center gap-6">
                    <a href="{{ route('voting.index') }}" class="flex items-center gap-3 group">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-amber-500 to-blue-600 p-0.5 shadow-lg group-hover:scale-105 transition-transform">
                            <div class="w-full h-full bg-navy-900 rounded-[10px] flex items-center justify-center">
                                <i class="fa-solid fa-vote-yea text-lg text-amber-400"></i>
                            </div>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-lg font-extrabold tracking-wider text-white">KPU GenBI Sulsel</span>
                                <span class="text-[10px] px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-400 font-bold border border-amber-500/30">2026/2027</span>
                            </div>
                        </div>
                    </a>

                    <!-- Navigation Links (Integrated directly in Header) -->
                    <nav class="hidden lg:flex items-center gap-1 bg-slate-900/90 p-1.5 rounded-2xl border border-slate-800">
                        <a href="{{ route('candidates.index') }}" 
                           class="px-3.5 py-2 rounded-xl text-xs font-semibold transition-all flex items-center gap-2 {{ request()->routeIs('candidates.index') ? 'bg-blue-600 text-white shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                            <i class="fa-solid fa-user-plus text-xs"></i> 1. Input Calon
                        </a>
                        <a href="{{ route('candidates.draw-number') }}" 
                           class="px-3.5 py-2 rounded-xl text-xs font-semibold transition-all flex items-center gap-2 {{ request()->routeIs('candidates.draw-number') ? 'bg-amber-500 text-slate-950 font-bold shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                            <i class="fa-solid fa-dice text-xs"></i> 2. Acak Nomor Urut
                        </a>
                        <a href="{{ route('voting.index') }}" 
                           class="px-3.5 py-2 rounded-xl text-xs font-semibold transition-all flex items-center gap-2 {{ request()->routeIs('voting.index') ? 'bg-blue-600 text-white shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                            <i class="fa-solid fa-check-to-slot text-xs"></i> 3. Pemilihan
                        </a>
                        <a href="{{ route('results.index') }}" 
                           class="px-3.5 py-2 rounded-xl text-xs font-semibold transition-all flex items-center gap-2 {{ request()->routeIs('results.index') ? 'bg-emerald-600 text-white shadow-md' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                            <i class="fa-solid fa-chart-pie text-xs"></i> 4. Live Results
                        </a>
                    </nav>
                </div>

                <!-- Right Side: Dual Official Logos Container Pill (Replacing previous navigation position) -->
                <div class="hidden sm:flex items-center">
                    <div class="bg-white/95 px-4 py-2 rounded-2xl flex items-center gap-3.5 shadow-xl border border-white/20 hover:scale-105 transition-all">
                        <!-- Logo 1: Bank Indonesia -->
                        <img src="{{ asset('images/logo_bank_indonesia.png') }}" alt="Logo Bank Indonesia" class="h-8 sm:h-10 object-contain">
                        
                        <!-- Divider Line -->
                        <div class="h-7 w-[1.5px] bg-slate-300"></div>

                        <!-- Logo 2: GenBI Sulsel -->
                        <img src="{{ asset('images/logo_genbi_sulsel.png') }}" alt="Logo GenBI Sulawesi Selatan" class="h-8 sm:h-10 object-contain">
                    </div>
                </div>

                <!-- Mobile Menu Button -->
                <div class="lg:hidden" x-data="{ open: false }">
                    <button @click="open = !open" class="text-slate-300 hover:text-white p-2 rounded-lg bg-slate-800">
                        <i class="fa-solid" :class="open ? 'fa-xmark text-xl' : 'fa-bars text-xl'"></i>
                    </button>

                    <div x-show="open" @click.outside="open = false" 
                         class="absolute top-24 left-0 w-full glass-card border-b border-slate-800 p-4 space-y-3 shadow-2xl">
                        <!-- Dual Logos in Mobile Menu -->
                        <div class="bg-white/95 p-3 rounded-2xl flex items-center justify-center gap-3 shadow-md">
                            <img src="{{ asset('images/logo_bank_indonesia.png') }}" class="h-7 object-contain">
                            <div class="h-5 w-[1.5px] bg-slate-300"></div>
                            <img src="{{ asset('images/logo_genbi_sulsel.png') }}" class="h-7 object-contain">
                        </div>

                        <a href="{{ route('candidates.index') }}" class="block px-4 py-2.5 rounded-xl font-medium text-slate-200 hover:bg-slate-800">
                            <i class="fa-solid fa-user-plus mr-2 text-blue-400"></i> 1. Input Calon
                        </a>
                        <a href="{{ route('candidates.draw-number') }}" class="block px-4 py-2.5 rounded-xl font-medium text-slate-200 hover:bg-slate-800">
                            <i class="fa-solid fa-dice mr-2 text-amber-400"></i> 2. Acak Nomor Urut
                        </a>
                        <a href="{{ route('voting.index') }}" class="block px-4 py-2.5 rounded-xl font-medium text-slate-200 hover:bg-slate-800">
                            <i class="fa-solid fa-check-to-slot mr-2 text-emerald-400"></i> 3. Halaman Pemilihan
                        </a>
                        <a href="{{ route('results.index') }}" class="block px-4 py-2.5 rounded-xl font-medium text-slate-200 hover:bg-slate-800">
                            <i class="fa-solid fa-chart-pie mr-2 text-purple-400"></i> 4. Hasil Polling Realtime
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Alert Success / Error Messages -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 px-4 py-3 rounded-xl flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-circle-check text-xl text-emerald-400"></i>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        </div>
    @endif

    <!-- Main Content Area -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <!-- Footer with Dual Logos -->
    <footer class="glass-card border-t border-slate-800/80 py-8 mt-12 text-center text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <div class="bg-white/90 p-2 rounded-xl flex items-center gap-2">
                    <img src="{{ asset('images/logo_bank_indonesia.png') }}" class="h-6 object-contain">
                    <div class="h-4 w-[1px] bg-slate-300"></div>
                    <img src="{{ asset('images/logo_genbi_sulsel.png') }}" class="h-6 object-contain">
                </div>
                <div class="text-left">
                    <span class="font-bold text-slate-300 block">Panitia Pemilihan Umum (KPU) GenBI Sulawesi Selatan</span>
                    <span class="text-[11px] text-slate-500">Periode 2026/2027 • UINAM, UNM, UNHAS</span>
                </div>
            </div>
            <p class="text-slate-400 text-right">Generasi Baru Indonesia (GenBI) Sulsel • Bank Indonesia Representative Office</p>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>
