<!-- Navbar BahasaKita (Bersih: Beranda, Materi Kelas 10, Materi Kelas 11 + Logout) -->
<header class="bg-white border-b border-slate-100 sticky top-0 z-30 shadow-sm">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
        
        <!-- Logo Kiri -->
        <a href="{{ route('beranda') }}" class="flex items-center gap-3 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-navy rounded-lg">
            <div class="w-10 h-10 bg-brand-navy rounded-lg flex items-center justify-center font-bold text-xl text-white">
                B
            </div>
            <div>
                <span class="font-bold text-base tracking-tight leading-none text-brand-navy block">BahasaKita</span>
                <span class="text-[11px] text-slate-600 font-medium leading-tight block mt-0.5">Portal Belajar</span>
            </div>
        </a>

        <!-- Menu Navigasi Tengah -->
        <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-slate-600">
            <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'text-brand-accent border-b-2 border-brand-accent pb-1 font-bold' : 'hover:text-slate-900 transition' }}">
                Beranda
            </a>
            <a href="{{ route('materi.kelas10') }}" class="{{ request()->routeIs('materi.kelas10') ? 'text-brand-accent border-b-2 border-brand-accent pb-1 font-bold' : 'hover:text-slate-900 transition' }}">
                Materi Kelas 10
            </a>
            <a href="{{ route('materi.kelas11') }}" class="{{ request()->routeIs('materi.kelas11') ? 'text-brand-accent border-b-2 border-brand-accent pb-1 font-bold' : 'hover:text-slate-900 transition' }}">
                Materi Kelas 11
            </a>
            <a href="{{ route('ujian.index') }}" class="{{ request()->routeIs('ujian.*') ? 'text-brand-accent border-b-2 border-brand-accent pb-1 font-bold' : 'hover:text-slate-900 transition' }}">
                Pemantapan
            </a>
            <a href="{{ route('profil') }}" class="{{ request()->routeIs('profil') ? 'text-brand-accent border-b-2 border-brand-accent pb-1 font-bold' : 'hover:text-slate-900 transition' }}">
                Profil
            </a>
        </nav>

        <!-- Kanan: Profil Siswa, Tombol Keluar & Hamburger Mobile -->
        <div class="flex items-center gap-3 sm:gap-4">
            @auth
                <a href="{{ route('profil') }}" class="flex items-center gap-2.5 text-right group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-navy rounded-full">
                    <div class="hidden sm:block">
                        <p class="text-xs font-bold text-slate-800 group-hover:text-brand-accent transition leading-none">
                            {{ strtolower(Auth::user()->name) }}
                        </p>
                        <p class="text-[11px] text-slate-600 font-medium leading-tight mt-0.5">
                            {{ strtolower(Auth::user()->sekolah ?? 'smk wikrama') }}
                        </p>
                    </div>

                    <!-- Avatar / Inisial 2 Huruf -->
                    @if(Auth::user()->avatar_url)
                        <img src="{{ Auth::user()->avatar_url }}" 
                             alt="{{ Auth::user()->name }}" 
                             onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                             class="w-9 h-9 rounded-full object-cover border-2 border-slate-100 shadow-sm group-hover:border-brand-accent transition">
                        <div class="hidden w-9 h-9 rounded-full bg-brand-navy text-white text-xs font-bold items-center justify-center border-2 border-slate-100 shadow-sm group-hover:bg-brand-accent transition">
                            {{ Auth::user()->initials }}
                        </div>
                    @else
                        <div class="w-9 h-9 rounded-full bg-brand-navy text-white text-xs font-bold flex items-center justify-center border-2 border-slate-100 shadow-sm group-hover:bg-brand-accent transition">
                            {{ Auth::user()->initials }}
                        </div>
                    @endif
                </a>
            @endauth

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" 
                        title="Keluar" 
                        aria-label="Keluar dari akun"
                        class="p-2.5 text-xs font-semibold text-slate-600 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-navy">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </button>
            </form>

            <!-- Tombol Hamburger Mobile (Hanya muncul di layar HP) -->
            <button type="button" 
                    id="mobileMenuBtn" 
                    onclick="toggleMobileMenu()" 
                    aria-label="Buka menu navigasi" 
                    aria-expanded="false" 
                    class="md:hidden p-2 text-slate-600 hover:text-brand-navy hover:bg-slate-100 rounded-lg transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-navy">
                <svg id="menuIconClosed" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg id="menuIconOpen" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Dropdown Menu Mobile -->
    <div id="mobileMenu" class="hidden md:hidden border-t border-slate-100 bg-white px-4 py-3 space-y-1 text-sm font-semibold text-slate-600">
        <a href="{{ route('beranda') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('beranda') ? 'text-brand-accent bg-rose-50 font-bold' : 'hover:bg-slate-50' }}">
            Beranda
        </a>
        <a href="{{ route('materi.kelas10') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('materi.kelas10') ? 'text-brand-accent bg-rose-50 font-bold' : 'hover:bg-slate-50' }}">
            Materi Kelas 10
        </a>
        <a href="{{ route('materi.kelas11') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('materi.kelas11') ? 'text-brand-accent bg-rose-50 font-bold' : 'hover:bg-slate-50' }}">
            Materi Kelas 11
        </a>
        <a href="{{ route('ujian.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('ujian.*') ? 'text-brand-accent bg-rose-50 font-bold' : 'hover:bg-slate-50' }}">
            Pemantapan
        </a>
        <a href="{{ route('profil') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('profil') ? 'text-brand-accent bg-rose-50 font-bold' : 'hover:bg-slate-50' }}">
            Profil Siswa
        </a>
    </div>

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            const btn = document.getElementById('mobileMenuBtn');
            const iconClosed = document.getElementById('menuIconClosed');
            const iconOpen = document.getElementById('menuIconOpen');
            const isHidden = menu.classList.toggle('hidden');
            iconClosed.classList.toggle('hidden', !isHidden);
            iconOpen.classList.toggle('hidden', isHidden);
            btn.setAttribute('aria-expanded', !isHidden);
        }
    </script>
</header>
