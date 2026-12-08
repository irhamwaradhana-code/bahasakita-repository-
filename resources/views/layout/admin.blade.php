<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin - BahasaKita')</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Chart.js CDN untuk Visualisasi Grafik Nilai Siswa (Rubrik 8 Poin) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            navy: '#1A324B',
                            dark: '#102235',
                            accent: '#E63946',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        a[href], button:not(:disabled), summary, select:not(:disabled), label[for], input[type="checkbox"], input[type="radio"] {
            cursor: pointer;
        }
        button:disabled, select:disabled, input:disabled {
            cursor: not-allowed;
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased min-h-screen flex">

    <!-- Backdrop Mobile Sidebar -->
    <div id="adminSidebarBackdrop" onclick="closeAdminSidebar()" class="fixed inset-0 bg-slate-950/60 z-30 hidden lg:hidden" aria-hidden="true"></div>

    <!-- SIDEBAR ADMIN (Responsif Desktop & Mobile Drawer) -->
    <aside id="adminSidebar" class="w-64 bg-brand-dark text-white flex flex-col shrink-0 h-screen border-r border-slate-800 fixed inset-y-0 left-0 z-40 transform -translate-x-full lg:sticky lg:top-0 lg:translate-x-0 transition-transform duration-200">
        
        <!-- Logo Sidebar -->
        <div class="h-20 px-6 flex items-center justify-between border-b border-slate-800/80">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-brand-accent rounded-lg flex items-center justify-center font-extrabold text-lg text-white">
                    B
                </div>
                <div>
                    <span class="font-extrabold text-base tracking-tight leading-none text-white block">BahasaKita</span>
                    <span class="text-[11px] text-slate-300 font-semibold block mt-0.5">Panel Admin</span>
                </div>
            </div>
            <button type="button" onclick="closeAdminSidebar()" aria-label="Tutup menu admin" class="lg:hidden p-2 text-slate-300 hover:text-white rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Menu Navigasi Sidebar (Terkelompok) -->
        <nav aria-label="Navigasi Panel Admin" class="flex-1 px-4 py-5 space-y-5 text-sm font-medium overflow-y-auto">
            
            <div class="space-y-1">
                <p class="px-3 text-[11px] font-bold text-slate-400 mb-1.5">Utama</p>
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->routeIs('admin.dashboard') ? 'bg-brand-navy text-white font-bold border-l-4 border-brand-accent' : 'text-slate-300 hover:text-white hover:bg-slate-800/70' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Dashboard</span>
                </a>
            </div>

            <div class="space-y-1">
                <p class="px-3 text-[11px] font-bold text-slate-400 mb-1.5">Akademik & Evaluasi</p>
                <a href="{{ route('admin.ujian.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->routeIs('admin.ujian.*') ? 'bg-brand-navy text-white font-bold border-l-4 border-brand-accent' : 'text-slate-300 hover:text-white hover:bg-slate-800/70' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    <span>Kontrol Ujian</span>
                </a>

                <div class="space-y-1">
                    <a href="{{ route('admin.rombel.index') }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->routeIs('admin.rombel.*') ? 'bg-brand-navy text-white font-bold border-l-4 border-brand-accent' : 'text-slate-300 hover:text-white hover:bg-slate-800/70' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span>Data Rombel</span>
                    </a>
                    <div class="pl-9 pr-2 space-y-0.5">
                        <a href="{{ route('admin.rombel.index', ['tingkat' => '10']) }}" class="block px-2.5 py-1.5 rounded-lg text-xs focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->get('tingkat') === '10' || (request()->routeIs('admin.rombel.index') && !request()->has('tingkat')) ? 'text-white font-bold bg-slate-800' : 'text-slate-300 hover:text-white' }}">
                            Kelas 10
                        </a>
                        <a href="{{ route('admin.rombel.index', ['tingkat' => '11']) }}" class="block px-2.5 py-1.5 rounded-lg text-xs focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->get('tingkat') === '11' ? 'text-white font-bold bg-slate-800' : 'text-slate-300 hover:text-white' }}">
                            Kelas 11
                        </a>
                    </div>
                </div>

                <a href="{{ route('admin.materi-link.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->routeIs('admin.materi-link.*') ? 'bg-brand-navy text-white font-bold border-l-4 border-brand-accent' : 'text-slate-300 hover:text-white hover:bg-slate-800/70' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                    </svg>
                    <span>Link Google Form</span>
                </a>
            </div>

            <div class="space-y-1">
                <p class="px-3 text-[11px] font-bold text-slate-400 mb-1.5">Laporan</p>
                <a href="{{ route('admin.statistik') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->routeIs('admin.statistik') ? 'bg-brand-navy text-white font-bold border-l-4 border-brand-accent' : 'text-slate-300 hover:text-white hover:bg-slate-800/70' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span>Statistik & Grafik</span>
                </a>

                <a href="{{ route('admin.laporan') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->routeIs('admin.laporan*') ? 'bg-brand-navy text-white font-bold border-l-4 border-brand-accent' : 'text-slate-300 hover:text-white hover:bg-slate-800/70' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Rekap & Export Excel</span>
                </a>
            </div>

        </nav>

        <!-- Bagian Bawah Sidebar: Profil Admin -->
        <div class="p-4 border-t border-slate-800/80">
            <div class="bg-slate-800/60 rounded-xl p-3">
                <p class="text-xs font-bold text-white truncate">{{ Auth::user()->name }}</p>
                <p class="text-[11px] text-slate-300 truncate">{{ Auth::user()->email }}</p>
            </div>
        </div>

    </aside>

    <!-- AREA KONTEN UTAMA (KANAN) -->
    <div class="flex-1 flex flex-col min-w-0">
        
        <!-- Header Atas -->
        <header class="bg-white border-b border-slate-200 h-20 px-4 sm:px-8 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <button type="button" id="adminMenuBtn" onclick="openAdminSidebar()" aria-label="Buka menu navigasi admin" aria-expanded="false" class="lg:hidden p-2.5 text-slate-700 hover:bg-slate-100 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-navy">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900">@yield('page_title', 'Panel Admin')</h2>
                    <p class="text-xs text-slate-600 hidden sm:block">BahasaKita: Portal Belajar & Evaluasi Bahasa Indonesia</p>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('beranda') }}" target="_blank" class="px-3.5 py-2 text-xs font-semibold text-slate-700 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 rounded-lg transition flex items-center gap-1.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-navy">
                    <span>Lihat Halaman Siswa</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" aria-label="Keluar dari akun admin" class="px-3.5 py-2 text-xs font-semibold text-rose-700 hover:text-white bg-rose-50 hover:bg-brand-accent rounded-lg transition flex items-center gap-1.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-accent">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        <!-- Notifikasi Flash Message -->
        <main class="flex-1 p-8 overflow-y-auto">
            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm px-4 py-3 rounded-xl flex items-center gap-3 shadow-xs">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 text-sm px-4 py-3 rounded-xl flex items-center gap-3 shadow-xs">
                    <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 text-sm px-4 py-3 rounded-xl shadow-xs">
                    <div class="font-bold mb-1 flex items-center gap-2">
                        <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        Terdapat kesalahan pengisian data:
                    </div>
                    <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-700">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Konten Halaman -->
            @yield('content')
        </main>

        <!-- Footer Admin -->
        <footer class="bg-white border-t border-slate-200 py-4 px-4 sm:px-8 text-xs text-slate-600 flex items-center justify-between">
            <span>&copy; 2026 BahasaKita: Panel Manajemen Portal Belajar.</span>
            <span>Versi 1.0</span>
        </footer>

    </div>

    <script>
        function openAdminSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('adminSidebarBackdrop');
            const btn = document.getElementById('adminMenuBtn');
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
            btn.setAttribute('aria-expanded', 'true');
        }
        function closeAdminSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('adminSidebarBackdrop');
            const btn = document.getElementById('adminMenuBtn');
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
            btn.setAttribute('aria-expanded', 'false');
            btn.focus();
        }
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !document.getElementById('adminSidebarBackdrop').classList.contains('hidden')) {
                closeAdminSidebar();
            }
        });
    </script>
</body>
</html>
