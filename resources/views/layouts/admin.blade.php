<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard - Handal')</title>
    <script>
        (function() {
            const saved = localStorage.getItem('handal_theme');
            if (saved === 'dark' || (!saved && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        @view-transition {
            navigation: auto;
        }
        @keyframes handalPageFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        main {
            animation: handalPageFadeIn 0.22s ease-out;
        }
        @media (prefers-reduced-motion: reduce) {
            main { animation: none; }
        }
        body {
            font-family: 'Inter', sans-serif;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Global Dark Mode Layer */
        html.theme-transitioning::view-transition-old(root),
        html.theme-transitioning::view-transition-new(root) {
            animation: none;
            mix-blend-mode: normal;
        }
        html.theme-transitioning::view-transition-new(root) {
            z-index: 9999;
        }
        html.dark body {
            background-color: #0f172a !important;
            color: #e2e8f0 !important;
        }
        html.dark main .bg-white,
        html.dark main .bg-white\/95,
        html.dark main .bg-white\/90,
        html.dark main .bg-white\/80,
        html.dark main .bg-white\/70,
        html.dark main .bg-white\/60,
        html.dark main .bg-white\/50,
        html.dark #handalModalCard {
            background-color: #1e293b !important;
        }
        html.dark main .border-white\/50 {
            border-color: #334155 !important;
        }
        html.dark main img.bg-white {
            background-color: #ffffff !important;
        }
        html.dark main .bg-slate-50,
        html.dark main .bg-slate-50\/30,
        html.dark main .bg-slate-50\/50,
        html.dark main .bg-slate-50\/60,
        html.dark main .bg-slate-50\/70,
        html.dark main .bg-slate-50\/80,
        html.dark main .bg-slate-100,
        html.dark main .bg-slate-100\/70,
        html.dark main .bg-slate-100\/80,
        html.dark main .bg-gray-50,
        html.dark main .bg-gray-100 {
            background-color: #0f172a !important;
        }
        html.dark main .bg-slate-200,
        html.dark main .bg-slate-200\/50,
        html.dark main .bg-slate-200\/75 {
            background-color: #334155 !important;
        }
        html.dark main .hover\:bg-slate-50:hover,
        html.dark main .hover\:bg-slate-50\/30:hover,
        html.dark main .hover\:bg-slate-50\/50:hover,
        html.dark main .hover\:bg-slate-50\/60:hover,
        html.dark main .hover\:bg-slate-50\/70:hover,
        html.dark main .hover\:bg-slate-50\/80:hover,
        html.dark main .hover\:bg-slate-50\/90:hover,
        html.dark main .hover\:bg-slate-100:hover,
        html.dark main .hover\:bg-slate-200:hover,
        html.dark #handalModalCard .hover\:bg-slate-100:hover {
            background-color: rgba(51, 65, 85, 0.55) !important;
        }
        html.dark main .border-slate-50,
        html.dark main .border-slate-100,
        html.dark main .border-slate-200,
        html.dark main .border-slate-200\/80,
        html.dark main .border-slate-300,
        html.dark #handalModalCard,
        html.dark #handalModalCard .border-slate-100,
        html.dark #handalModalCard .border-slate-200,
        html.dark main .divide-slate-50 > :not([hidden]) ~ :not([hidden]),
        html.dark main .divide-slate-100 > :not([hidden]) ~ :not([hidden]),
        html.dark main .divide-slate-200 > :not([hidden]) ~ :not([hidden]) {
            border-color: #334155 !important;
        }
        html.dark main .text-slate-900,
        html.dark main .text-slate-800,
        html.dark #handalModalCard .text-slate-800 {
            color: #f8fafc !important;
        }
        html.dark main .text-slate-700 {
            color: #e2e8f0 !important;
        }
        html.dark main .text-slate-600,
        html.dark #handalModalCard .text-slate-600 {
            color: #cbd5e1 !important;
        }
        html.dark main .text-slate-500,
        html.dark main .text-slate-400 {
            color: #94a3b8 !important;
        }
        html.dark main .bg-blue-50,
        html.dark main .bg-blue-50\/20,
        html.dark main .bg-blue-50\/50,
        html.dark main .bg-blue-50\/60,
        html.dark main .bg-blue-50\/70,
        html.dark main .bg-blue-50\/80,
        html.dark main .bg-blue-100 {
            background-color: rgba(37, 99, 235, 0.18) !important;
        }
        html.dark main .hover\:bg-blue-50:hover,
        html.dark main .hover\:bg-blue-100:hover {
            background-color: rgba(37, 99, 235, 0.28) !important;
        }
        html.dark main .border-blue-100,
        html.dark main .border-blue-200 {
            border-color: rgba(59, 130, 246, 0.35) !important;
        }
        html.dark main .text-blue-600,
        html.dark main .text-blue-700,
        html.dark main .text-blue-800,
        html.dark main .text-blue-900 {
            color: #93c5fd !important;
        }
        html.dark main .bg-indigo-50,
        html.dark main .bg-indigo-50\/30,
        html.dark main .bg-indigo-50\/50,
        html.dark main .bg-indigo-50\/70,
        html.dark main .bg-indigo-100 {
            background-color: rgba(99, 102, 241, 0.18) !important;
        }
        html.dark main .hover\:bg-indigo-100:hover {
            background-color: rgba(99, 102, 241, 0.28) !important;
        }
        html.dark main .border-indigo-100,
        html.dark main .border-indigo-200 {
            border-color: rgba(99, 102, 241, 0.35) !important;
        }
        html.dark main .text-indigo-600,
        html.dark main .text-indigo-700,
        html.dark main .text-indigo-800,
        html.dark main .text-indigo-900 {
            color: #a5b4fc !important;
        }
        html.dark main .bg-emerald-50,
        html.dark main .bg-emerald-50\/50,
        html.dark main .bg-emerald-50\/70,
        html.dark main .bg-emerald-100,
        html.dark main .bg-emerald-200\/60,
        html.dark main .bg-green-50,
        html.dark main .bg-green-100,
        html.dark main .bg-teal-50 {
            background-color: rgba(16, 185, 129, 0.16) !important;
        }
        html.dark main .hover\:bg-emerald-100:hover {
            background-color: rgba(16, 185, 129, 0.26) !important;
        }
        html.dark main .border-emerald-100,
        html.dark main .border-emerald-200,
        html.dark main .border-green-200 {
            border-color: rgba(16, 185, 129, 0.35) !important;
        }
        html.dark main .text-emerald-600,
        html.dark main .text-emerald-700,
        html.dark main .text-emerald-800,
        html.dark main .text-green-700 {
            color: #6ee7b7 !important;
        }
        html.dark main .bg-amber-50,
        html.dark main .bg-amber-50\/20,
        html.dark main .bg-amber-50\/30,
        html.dark main .bg-amber-50\/40,
        html.dark main .bg-amber-50\/60,
        html.dark main .bg-amber-50\/80,
        html.dark main .bg-amber-100,
        html.dark main .bg-orange-50,
        html.dark main .bg-orange-100,
        html.dark main .bg-yellow-50,
        html.dark main .bg-yellow-100 {
            background-color: rgba(245, 158, 11, 0.16) !important;
        }
        html.dark main .hover\:bg-amber-100:hover,
        html.dark main .hover\:bg-orange-100:hover {
            background-color: rgba(245, 158, 11, 0.26) !important;
        }
        html.dark main .border-amber-100,
        html.dark main .border-amber-200,
        html.dark main .border-amber-200\/80,
        html.dark main .border-orange-200,
        html.dark main .border-yellow-200 {
            border-color: rgba(245, 158, 11, 0.35) !important;
        }
        html.dark main .text-amber-600,
        html.dark main .text-amber-700,
        html.dark main .text-amber-800,
        html.dark main .text-amber-900:not(.bg-amber-400),
        html.dark main .text-orange-600,
        html.dark main .text-orange-700,
        html.dark main .text-yellow-700 {
            color: #fcd34d !important;
        }
        html.dark main .bg-red-50,
        html.dark main .bg-red-100,
        html.dark main .bg-rose-50,
        html.dark main .bg-rose-100 {
            background-color: rgba(244, 63, 94, 0.16) !important;
        }
        html.dark main .hover\:bg-red-100:hover,
        html.dark main .hover\:bg-rose-100:hover {
            background-color: rgba(244, 63, 94, 0.26) !important;
        }
        html.dark main .border-red-100,
        html.dark main .border-red-200,
        html.dark main .border-rose-100,
        html.dark main .border-rose-200 {
            border-color: rgba(244, 63, 94, 0.35) !important;
        }
        html.dark main .text-red-600,
        html.dark main .text-red-700,
        html.dark main .text-red-800,
        html.dark main .text-rose-600,
        html.dark main .text-rose-700,
        html.dark main .text-rose-800 {
            color: #fda4af !important;
        }
        html.dark main .bg-purple-50,
        html.dark main .bg-purple-100 {
            background-color: rgba(168, 85, 247, 0.16) !important;
        }
        html.dark main .border-purple-200 {
            border-color: rgba(168, 85, 247, 0.35) !important;
        }
        html.dark main .text-purple-700 {
            color: #d8b4fe !important;
        }
        html.dark main .shadow-slate-200,
        html.dark main .shadow-slate-200\/50,
        html.dark main .shadow-slate-300\/40 {
            --tw-shadow-color: rgba(2, 6, 23, 0.65) !important;
        }
        html.dark main .shadow-indigo-200,
        html.dark main .shadow-blue-200,
        html.dark main .shadow-emerald-200,
        html.dark main .shadow-amber-200,
        html.dark main .shadow-rose-200 {
            --tw-shadow-color: rgba(2, 6, 23, 0.55) !important;
        }
        html.dark main .from-blue-50,
        html.dark main .from-indigo-50,
        html.dark main .from-emerald-50,
        html.dark main .from-amber-50,
        html.dark main .from-rose-50,
        html.dark main .from-slate-50 {
            background-image: none !important;
            background-color: #1e293b !important;
        }
        html.dark main input:not([type="radio"]):not([type="checkbox"]),
        html.dark main select,
        html.dark main textarea {
            background-color: #0f172a !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
        }
    </style>
</head>

<body class="bg-slate-200/75 antialiased flex flex-col md:flex-row min-h-screen relative text-slate-800 transition-colors duration-200">

    <header
        class="bg-slate-900 text-white p-4 flex justify-between items-center md:hidden sticky top-0 z-40 shadow-lg border-b border-slate-800">
        <div class="flex items-center gap-3">
            <img src="{{ asset('img/logo_handal_shield_transparent.png') }}" class="h-9 w-auto object-contain" alt="Logo Handal">
            <span class="font-bold tracking-wider text-sm uppercase">
                {{ Auth::user()->role === 'validator' ? 'Validator Panel' : 'Admin Panel' }}
            </span>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="toggleHandalTheme(event)" title="Ganti Tema Gelap / Terang"
                class="text-slate-300 hover:text-amber-300 transition-colors p-1.5 rounded-lg bg-slate-800 border border-slate-700">
                <i class="bi bi-moon-stars-fill dark:hidden text-sm"></i>
                <i class="bi bi-sun-fill hidden dark:inline text-amber-300 text-sm"></i>
            </button>
            <button onclick="toggleSidebar()"
                class="text-white hover:text-blue-400 transition-colors focus:outline-none p-1">
                <i class="bi bi-list text-3xl"></i>
            </button>
        </div>
    </header>

    <div id="sidebarOverlay" onclick="closeSidebar()"
        class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-40 hidden transition-opacity opacity-0 md:hidden">
    </div>

    <aside id="sidebar"
        class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-slate-300 transform -translate-x-full transition-transform duration-300 ease-in-out 
               md:translate-x-0 md:static md:sticky md:top-0 md:h-screen md:flex md:flex-col shadow-2xl border-r border-slate-800">

        <div
            class="py-4 px-5 border-b border-slate-800 bg-slate-900 relative flex items-center gap-3">
            <button onclick="closeSidebar()"
                class="md:hidden absolute top-3.5 right-3.5 text-slate-500 hover:text-white transition-colors">
                <i class="bi bi-x-lg text-lg"></i>
            </button>

            <img src="{{ asset('img/logo_handal_shield_transparent.png') }}"
                class="h-11 w-auto object-contain drop-shadow-md flex-shrink-0" alt="Logo Handal">

            <div class="min-w-0">
                <span
                    class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-slate-800 uppercase tracking-wider border border-slate-700 whitespace-nowrap
                    {{ Auth::user()->role === 'validator' ? 'text-emerald-400' : 'text-blue-400' }}">
                    {{ Auth::user()->role === 'validator' ? 'Validator Panel' : 'Admin Panel' }}
                </span>
                <p class="text-[11px] font-semibold text-slate-400 mt-1 truncate">Sekolah Aman Digital</p>
            </div>
        </div>

        <nav class="flex-grow px-3.5 py-4 space-y-0.5 overflow-y-auto no-scrollbar text-sm">

            @if (Auth::user()->role === 'validator')
                <div class="px-3 mb-1.5 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Area Kerja</div>

                <a href="{{ route('validator.dashboard') }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-all duration-200 group
                   {{ request()->routeIs('validator.dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i
                        class="bi bi-speedometer2 text-base {{ request()->routeIs('validator.dashboard') ? 'text-white' : 'group-hover:text-blue-400' }}"></i>
                    <span>Dashboard &amp; Verifikasi</span>
                </a>
            @endif

            @if (Auth::user()->role === 'admin')
                <div class="px-3 mb-1.5 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Utama</div>

                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-all duration-200 group
                   {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i
                        class="bi bi-grid-1x2-fill text-base {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'group-hover:text-blue-400' }}"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.registrations.index') }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-all duration-200 group
                   {{ request()->routeIs('admin.registrations.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i
                        class="bi bi-person-check-fill text-base {{ request()->routeIs('admin.registrations.*') ? 'text-white' : 'group-hover:text-blue-400' }}"></i>
                    <span>Penerbitan Akun</span>
                </a>

                <a href="{{ route('admin.users.index') }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-all duration-200 group
                   {{ request()->routeIs('admin.users.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i
                        class="bi bi-people-fill text-base {{ request()->routeIs('admin.users.*') ? 'text-white' : 'group-hover:text-blue-400' }}"></i>
                    <span>Semua Pengguna</span>
                </a>

                <div class="px-3 mt-4 mb-1.5 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Manajemen Data</div>

                <a href="{{ route('admin.categories.index') }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-all duration-200 group
                   {{ request()->routeIs('admin.categories.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i
                        class="bi bi-tags-fill text-base {{ request()->routeIs('admin.categories.*') ? 'text-white' : 'group-hover:text-purple-400' }}"></i>
                    <span>Kategori (Bab)</span>
                </a>

                <a href="{{ route('admin.questions.index') }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-all duration-200 group
                   {{ request()->routeIs('admin.questions.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i
                        class="bi bi-question-circle-fill text-base {{ request()->routeIs('admin.questions.*') ? 'text-white' : 'group-hover:text-purple-400' }}"></i>
                    <span>Bank Pertanyaan</span>
                </a>

                <a href="{{ route('admin.footer.edit') }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-all duration-200 group
                   {{ request()->routeIs('admin.footer.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i
                        class="bi bi-layout-text-window-reverse text-base {{ request()->routeIs('admin.footer.*') ? 'text-white' : 'group-hover:text-cyan-400' }}"></i>
                    <span>Pengaturan Footer</span>
                </a>

                <div class="px-3 mt-4 mb-1.5 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Kompetisi</div>

                <a href="{{ route('admin.speed_coding.index') }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition-all duration-200 group
                   {{ request()->routeIs('admin.speed_coding.*') ? 'bg-amber-500 text-slate-950 font-bold shadow-lg shadow-amber-500/25' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i class="bi bi-lightning-charge-fill text-base {{ request()->routeIs('admin.speed_coding.*') ? 'text-slate-950' : 'group-hover:text-amber-400' }}"></i>
                    <span>Speed Coding</span>
                </a>
            @endif

        </nav>

        <div class="p-3.5 border-t border-slate-800 bg-slate-900/50 space-y-3">
            <div class="flex items-center gap-2">
                <a href="{{ route('landing') }}" target="_blank"
                    class="flex-1 flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-800/80 hover:bg-slate-800 text-slate-300 hover:text-white text-[11px] font-semibold transition-colors border border-slate-700/60" title="Buka Halaman Utama">
                    <i class="bi bi-box-arrow-up-right text-blue-400"></i>
                    <span>Beranda</span>
                </a>
                <button type="button" onclick="toggleHandalTheme(event)"
                    class="flex items-center justify-center px-3 py-1.5 rounded-lg bg-slate-800/80 hover:bg-slate-800 text-slate-300 hover:text-white text-xs transition-colors border border-slate-700/60" title="Ganti Tema Gelap / Terang" aria-label="Ganti Tema Gelap / Terang">
                    <i class="bi bi-moon-stars-fill dark:hidden text-indigo-300"></i>
                    <i class="bi bi-sun-fill hidden dark:inline text-amber-300"></i>
                </button>
            </div>

            <div class="flex items-center gap-2.5 px-1">
                <div
                    class="w-9 h-9 rounded-full bg-gradient-to-tr from-blue-500 to-cyan-400 flex items-center justify-center text-white font-bold text-sm shadow-md">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="overflow-hidden">
                    <p class="text-sm font-semibold text-white truncate w-32">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-slate-500 truncate capitalize">{{ Auth::user()->role }}</p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button
                    class="w-full flex items-center justify-center gap-2 px-4 py-2.5 text-xs font-bold text-red-400 bg-red-500/10 hover:bg-red-500 hover:text-white rounded-lg transition-all duration-200 group">
                    <i class="bi bi-box-arrow-right text-sm group-hover:text-white"></i>
                    <span>Keluar Sistem</span>
                </button>
            </form>
        </div>

    </aside>

    <main class="flex-grow p-4 md:p-8 w-full md:w-auto overflow-x-hidden min-h-screen">
        {{-- Area ini akan diisi oleh file dashboard.blade.php Anda --}}
        @yield('content')
    </main>

    {{-- ========================================================================= --}}
    {{-- HANDAL BRANDED CUSTOM DIALOG MODAL (PENGGANTI POPUP BROWSER NATIVE ALERT / CONFIRM) --}}
    {{-- ========================================================================= --}}
    <div id="handalModalDialog" class="hidden fixed inset-0 z-[9999] bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4 transition-opacity duration-200 opacity-0">
        <div id="handalModalCard" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 text-center transform scale-95 transition-transform duration-200 space-y-4">
            
            {{-- Ikon Status Dinamis --}}
            <div id="handalModalIconContainer" class="w-16 h-16 rounded-2xl mx-auto flex items-center justify-center text-3xl shadow-lg transition-colors">
                <i id="handalModalIcon" class="bi bi-shield-check"></i>
            </div>

            {{-- Teks & Pesan --}}
            <div>
                <h3 id="handalModalTitle" class="text-lg font-black text-slate-800 leading-snug mb-1.5">
                    Konfirmasi Tindakan
                </h3>
                <p id="handalModalMessage" class="text-xs text-slate-600 leading-relaxed font-medium">
                    Pesan dialog konfirmasi.
                </p>
            </div>

            {{-- Tombol Tindakan --}}
            <div class="flex items-center gap-2 pt-2">
                <button type="button" id="handalModalCancelBtn"
                        class="flex-1 py-2.5 px-4 rounded-xl text-slate-600 hover:bg-slate-100 font-bold text-xs border border-slate-200 transition-colors">
                    Batal
                </button>
                <button type="button" id="handalModalConfirmBtn"
                        class="flex-1 py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 transition-all">
                    Lanjutkan
                </button>
            </div>

        </div>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        function toggleSidebar() {
            sidebar.classList.toggle('-translate-x-full');

            if (overlay.classList.contains('hidden')) {
                overlay.classList.remove('hidden');
                setTimeout(() => overlay.classList.remove('opacity-0'), 10);
            } else {
                closeSidebar();
            }
        }

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('opacity-0');
            setTimeout(() => overlay.classList.add('hidden'), 300);
        }

        // =========================================================================
        // HANDAL GLOBAL DIALOG API (PENGGANTI POPUP BROWSER NATIVE)
        // =========================================================================
        window.handalConfirm = function(options = {}) {
            return new Promise((resolve) => {
                const title = options.title || 'Konfirmasi Tindakan';
                const message = options.message || options.text || '';
                const confirmText = options.confirmText || 'Lanjutkan';
                const cancelText = options.cancelText || 'Batal';
                const type = options.type || 'info'; // info | warning | danger | success

                const modal = document.getElementById('handalModalDialog');
                const card = document.getElementById('handalModalCard');
                const iconContainer = document.getElementById('handalModalIconContainer');
                const icon = document.getElementById('handalModalIcon');
                const titleEl = document.getElementById('handalModalTitle');
                const msgEl = document.getElementById('handalModalMessage');
                const confirmBtn = document.getElementById('handalModalConfirmBtn');
                const cancelBtn = document.getElementById('handalModalCancelBtn');

                titleEl.innerText = title;
                msgEl.innerText = message;
                confirmBtn.innerText = confirmText;
                cancelBtn.innerText = cancelText;
                cancelBtn.classList.remove('hidden');

                if (type === 'danger') {
                    iconContainer.className = "w-16 h-16 rounded-2xl mx-auto flex items-center justify-center text-3xl shadow-lg bg-red-100 text-red-600 shadow-red-500/15";
                    icon.className = "bi bi-trash3-fill";
                    confirmBtn.className = "flex-1 py-2.5 px-4 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-xs shadow-md shadow-red-500/20 transition-all";
                } else if (type === 'warning') {
                    iconContainer.className = "w-16 h-16 rounded-2xl mx-auto flex items-center justify-center text-3xl shadow-lg bg-amber-100 text-amber-700 shadow-amber-500/15";
                    icon.className = "bi bi-exclamation-triangle-fill";
                    confirmBtn.className = "flex-1 py-2.5 px-4 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-xs shadow-md shadow-amber-500/20 transition-all";
                } else if (type === 'success') {
                    iconContainer.className = "w-16 h-16 rounded-2xl mx-auto flex items-center justify-center text-3xl shadow-lg bg-emerald-100 text-emerald-600 shadow-emerald-500/15";
                    icon.className = "bi bi-check-circle-fill";
                    confirmBtn.className = "flex-1 py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md shadow-emerald-500/20 transition-all";
                } else {
                    iconContainer.className = "w-16 h-16 rounded-2xl mx-auto flex items-center justify-center text-3xl shadow-lg bg-blue-100 text-blue-600 shadow-blue-500/15";
                    icon.className = "bi bi-shield-check";
                    confirmBtn.className = "flex-1 py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 transition-all";
                }

                modal.classList.remove('hidden');
                setTimeout(() => {
                    modal.classList.remove('opacity-0');
                    card.classList.remove('scale-95');
                }, 10);

                const handleClose = (result) => {
                    modal.classList.add('opacity-0');
                    card.classList.add('scale-95');
                    setTimeout(() => {
                        modal.classList.add('hidden');
                        resolve(result);
                    }, 200);
                };

                confirmBtn.onclick = () => handleClose(true);
                cancelBtn.onclick = () => handleClose(false);
            });
        };

        window.handalAlert = function(options = {}) {
            return new Promise((resolve) => {
                const title = options.title || 'Pemberitahuan';
                const message = options.message || options.text || '';
                const buttonText = options.buttonText || 'Mengerti';
                const type = options.type || 'info';

                window.handalConfirm({ title, message, confirmText: buttonText, type }).then(resolve);
                const cancelBtn = document.getElementById('handalModalCancelBtn');
                if (cancelBtn) cancelBtn.classList.add('hidden');
            });
        };

        window.handalConfirmForm = async function(formElement, message, title = 'Konfirmasi Tindakan', type = 'info') {
            const confirmed = await window.handalConfirm({ title, message, type });
            if (confirmed) {
                formElement.submit();
            }
        };
    </script>

    <script>
        window.toggleHandalTheme = function(event) {
            const applyTheme = () => {
                const isDark = document.documentElement.classList.toggle('dark');
                localStorage.setItem('handal_theme', isDark ? 'dark' : 'light');
            };

            if (!document.startViewTransition || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                applyTheme();
                return;
            }

            const btn = event && event.currentTarget;
            const rect = btn ? btn.getBoundingClientRect() : null;
            const x = rect ? rect.left + rect.width / 2 : window.innerWidth - 24;
            const y = rect ? rect.top + rect.height / 2 : 24;
            const endRadius = Math.hypot(
                Math.max(x, window.innerWidth - x),
                Math.max(y, window.innerHeight - y)
            );

            document.documentElement.classList.add('theme-transitioning');
            const transition = document.startViewTransition(applyTheme);
            transition.ready.then(() => {
                document.documentElement.animate(
                    { clipPath: [`circle(0px at ${x}px ${y}px)`, `circle(${endRadius}px at ${x}px ${y}px)`] },
                    { duration: 480, easing: 'cubic-bezier(0.4, 0, 0.2, 1)', pseudoElement: '::view-transition-new(root)' }
                );
            });
            transition.finished.finally(() => {
                document.documentElement.classList.remove('theme-transitioning');
            });
        };
    </script>
</body>

</html>
