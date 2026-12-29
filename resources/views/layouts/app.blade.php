<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LAZ Persis KLP Banjaran')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/lazpersis-logo.jpg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-gray-50 font-sans antialiased">

    {{-- Mobile sidebar overlay --}}
    <div data-sidebar-overlay
         class="fixed inset-0 z-20 bg-black/40 hidden lg:hidden"></div>

    <div class="min-h-full flex">

        {{-- Sidebar --}}
        <aside data-sidebar
               class="fixed inset-y-0 left-0 z-30 w-64 h-screen bg-green-800 text-white transform -translate-x-full transition-transform duration-300 ease-in-out lg:translate-x-0 lg:sticky lg:top-0 lg:flex-shrink-0 flex flex-col">

            {{-- Logo --}}
            <div class="px-5 py-4 border-b border-green-700">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <div class="rounded-xl overflow-hidden bg-black px-2 py-1 ring-1 ring-yellow-400/60 flex-shrink-0">
                        <img src="{{ asset('images/lazpersis-logo.jpg') }}" alt="Logo LAZ Persis" class="h-8 w-auto object-contain">
                    </div>
                    <div class="min-w-0">
                        <p class="font-bold text-sm leading-tight truncate">LAZ Persis</p>
                        <p class="text-green-300 text-xs truncate">KLP Banjaran</p>
                    </div>
                </a>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                <x-nav-link href="{{ route('dashboard') }}" icon="home" :active="request()->routeIs('dashboard')">
                    Dashboard
                </x-nav-link>

                <div class="pt-4 pb-1">
                    <p class="px-3 text-xs font-semibold text-green-400 uppercase tracking-wider">Penghimpunan</p>
                </div>
                <x-nav-link href="{{ route('transactions.index') }}" icon="arrow-down-tray" :active="request()->routeIs('transactions*')">
                    Penerimaan Dana
                </x-nav-link>
                <x-nav-link href="{{ route('muzakis.index') }}" icon="users" :active="request()->routeIs('muzakis*')">
                    Muzaki / Donatur
                </x-nav-link>

                <div class="pt-4 pb-1">
                    <p class="px-3 text-xs font-semibold text-green-400 uppercase tracking-wider">Penyaluran</p>
                </div>
                <x-nav-link href="{{ route('programs.index') }}" icon="clipboard-document-list" :active="request()->routeIs('programs*')">
                    Program
                </x-nav-link>
                @hasanyrole('ketua|penyalur|penghimpun')
                <x-nav-link href="{{ route('disbursements.index') }}" icon="arrow-up-tray" :active="request()->routeIs('disbursements*')">
                    Penyaluran Dana
                </x-nav-link>
                @endhasanyrole

                @hasanyrole('ketua|penghimpun|keuangan')
                <div class="pt-4 pb-1">
                    <p class="px-3 text-xs font-semibold text-green-400 uppercase tracking-wider">Laporan</p>
                </div>
                <x-nav-link href="{{ route('reports.lspd') }}" icon="document-chart-bar" :active="request()->routeIs('reports.lspd')">
                    Laporan LSPD
                </x-nav-link>
                <x-nav-link href="{{ route('reports.rekap') }}" icon="table-cells" :active="request()->routeIs('reports.rekap')">
                    Rekap Alokasi
                </x-nav-link>
                @endhasanyrole
            </nav>

            {{-- User info --}}
            <div class="border-t border-green-700 p-4 flex-shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-yellow-400 flex items-center justify-center text-green-900 font-bold text-sm flex-shrink-0">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                        <p class="text-green-400 text-xs truncate">{{ auth()->user()->role_label }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button class="w-full text-left text-xs text-green-300 hover:text-white px-3 py-1.5 rounded hover:bg-green-700 transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main content --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Top bar --}}
            <header class="bg-white border-b border-gray-200 px-4 lg:px-8 py-4 flex items-center gap-4">
                <button data-sidebar-toggle class="lg:hidden text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div class="flex-1 min-w-0">
                    <h1 class="text-lg font-semibold text-gray-900 truncate">@yield('page-title', 'Dashboard')</h1>
                    @hasSection('breadcrumb')
                        <div class="text-sm text-gray-500">@yield('breadcrumb')</div>
                    @endif
                </div>
                <div class="flex items-center gap-3 text-sm text-gray-500">
                    <span class="hidden sm:block">{{ now()->translatedFormat('d F Y') }}</span>
                </div>
            </header>

            {{-- Flash messages --}}
            <div class="px-4 lg:px-8 pt-4">
                @if(session('success'))
                    <div class="mb-4 flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl text-sm">
                        <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-4 flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm">
                        <svg class="w-5 h-5 text-red-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ session('error') }}
                    </div>
                @endif
            </div>

            {{-- Page content --}}
            <main class="flex-1 px-4 lg:px-8 py-4 pb-8">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mobile sidebar toggle
            const btn = document.querySelector('[data-sidebar-toggle]');
            const sidebar = document.querySelector('[data-sidebar]');
            const overlay = document.querySelector('[data-sidebar-overlay]');
            if (btn && sidebar) {
                btn.addEventListener('click', () => {
                    sidebar.classList.toggle('-translate-x-full');
                    if (overlay) overlay.classList.toggle('hidden');
                });
                if (overlay) overlay.addEventListener('click', () => {
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('hidden');
                });
            }

            // Format input Rupiah (1.000,00) tanpa spinner
            const formatRupiah = (raw, padDecimals = false) => {
                if (raw === null || raw === undefined) return '';
                let str = String(raw).trim();
                if (str === '') return '';

                // Jika nilai awal dari server/DB berformat desimal titik (mis. 2000000.00)
                if (/^\d+(\.\d{1,2})?$/.test(str)) {
                    str = str.replace('.', ',');
                }

                // Sisakan angka dan koma
                str = str.replace(/[^\d,]/g, '');
                const parts = str.split(',');
                let intPart = parts[0].replace(/^0+(?=\d)/, '');
                if (intPart === '' && parts.length > 1) intPart = '0';
                const formattedInt = intPart.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

                if (parts.length > 1) {
                    const decPart = parts.slice(1).join('').slice(0, 2);
                    return padDecimals
                        ? formattedInt + ',' + decPart.padEnd(2, '0')
                        : formattedInt + ',' + decPart;
                }

                return padDecimals && formattedInt !== ''
                    ? formattedInt + ',00'
                    : formattedInt;
            };

            document.querySelectorAll('[data-rupiah-input]').forEach((input) => {
                if (input.value !== '') {
                    input.value = formatRupiah(input.value, true);
                }

                input.addEventListener('input', () => {
                    const formatted = formatRupiah(input.value, false);
                    input.value = formatted;
                });

                input.addEventListener('blur', () => {
                    if (input.value !== '') {
                        input.value = formatRupiah(input.value, true);
                    }
                });
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
