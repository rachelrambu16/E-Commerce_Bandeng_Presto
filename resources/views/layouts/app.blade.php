
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bandeng Presto Samudera</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-white text-gray-900 antialiased font-sans">
    <nav class="sticky top-0 z-50 border-b border-orange-100 bg-white/90 backdrop-blur-md shadow-sm" x-data="{ open: false }">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-6 lg:px-8">
            <a href="/" class="flex items-center gap-3 text-lg font-extrabold tracking-tight text-gray-900">
                <img src="{{ asset('images/logo-bandeng-samudera.svg') }}" alt="" class="size-11 shrink-0 drop-shadow-sm">
                <span class="flex flex-col leading-tight">
                    <span class="text-sm font-extrabold tracking-[0.12em]">BANDENG SAMUDERA</span>
                    <span class="mt-1 text-[10px] font-semibold tracking-[0.18em] text-gray-500">BANDENG PRESTO</span>
                </span>
            </a>

            
            <div class="hidden md:flex items-center gap-2 text-sm font-semibold">
                @auth

                    
                    <form action="{{ route('katalog') }}" method="GET" class="mr-1">
                        <input
                            type="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari produk..."
                            aria-label="Cari produk"
                            class="w-36 rounded-full border border-gray-300 bg-white px-4 py-2 text-sm font-normal outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-100 lg:w-44"
                        >
                    </form>

                    <a href="/katalog" class="rounded-full px-4 py-2 text-gray-600 transition hover:bg-orange-50 hover:text-orange-600">Katalog</a>
                    @if (in_array(auth()->user()->role, ['admin', 'karyawan']))
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 rounded-full border border-orange-200 bg-orange-50 px-4 py-2 text-orange-700 transition hover:bg-orange-500 hover:text-white" aria-label="Kembali ke Dashboard">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/><path d="M20 12H9"/></svg>
                            Dashboard
                        </a>
                    @endif
                    <a href="/keranjang" class="rounded-full px-4 py-2 text-gray-600 transition hover:bg-orange-50 hover:text-orange-600">Keranjang</a>
                    <a href="/riwayat" class="rounded-full px-4 py-2 text-gray-600 transition hover:bg-orange-50 hover:text-orange-600">Riwayat</a>

                    
                    @if (auth()->user()->role === 'pelanggan')
                        <a href="{{ route('pelanggan.profil') }}"
                           class="flex items-center justify-center rounded-full bg-orange-50 p-3 text-orange-600 transition hover:bg-orange-500 hover:text-white"
                           title="Profil Pelanggan"
                           aria-label="Profil Pelanggan">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5"
                                 viewBox="0 0 24 24"
                                 fill="currentColor">
                                <path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm0 2c-5 0-9 2.5-9 5.5V22h18v-2.5c0-3-4-5.5-9-5.5Z"/>
                            </svg>
                        </a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="rounded-full bg-orange-500 px-5 py-2.5 text-white shadow-md shadow-orange-500/25 transition hover:bg-orange-600 hover:shadow-lg hover:shadow-orange-500/30">Logout</button>
                    </form>
                @else

                    
                    <form action="{{ route('katalog') }}" method="GET" class="mr-1">
                        <input
                            type="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari produk..."
                            aria-label="Cari produk"
                            class="w-36 rounded-full border border-gray-300 bg-white px-4 py-2 text-sm font-normal outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-100 lg:w-44"
                        >
                    </form>

                    <a href="/katalog" class="rounded-full px-4 py-2 text-gray-600 transition hover:bg-orange-50 hover:text-orange-600">Katalog</a>
                    <a href="/login" class="rounded-full px-4 py-2 text-gray-600 transition hover:bg-orange-50 hover:text-orange-600">Login</a>
                    <a href="/register" class="rounded-full bg-orange-500 px-5 py-2.5 text-white shadow-md shadow-orange-500/25 transition hover:bg-orange-600 hover:shadow-lg hover:shadow-orange-500/30">Daftar</a>
                @endauth
            </div>

            
            <button @click="open = !open" class="md:hidden p-2 text-gray-600 hover:bg-orange-50 rounded-lg transition">
                <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="4" x2="20" y1="12" y2="12"/>
                    <line x1="4" x2="20" y1="6" y2="6"/>
                    <line x1="4" x2="20" y1="18" y2="18"/>
                </svg>
                <svg x-show="open" style="display: none;" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18"/>
                    <path d="m6 6 12 12"/>
                </svg>
            </button>
        </div>

        
        <div x-show="open" style="display: none;" class="md:hidden border-t border-orange-100 bg-white px-5 py-4 space-y-3 font-semibold text-sm">
            @auth

                
                <form action="{{ route('katalog') }}" method="GET" class="mb-3">
                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari produk..."
                        aria-label="Cari produk"
                        class="w-full rounded-full border border-gray-300 bg-white px-4 py-3 text-sm font-normal outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-100"
                    >
                </form>

                <a href="/katalog" class="block py-2 text-gray-600 hover:text-orange-600 transition">Katalog</a>
                @if (in_array(auth()->user()->role, ['admin', 'karyawan']))
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 rounded-lg bg-orange-50 px-3 py-2.5 text-orange-700 transition hover:bg-orange-500 hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/><path d="M20 12H9"/></svg>
                        Kembali ke Dashboard
                    </a>
                @endif
                <a href="/keranjang" class="block py-2 text-gray-600 hover:text-orange-600 transition">Keranjang</a>
                <a href="/riwayat" class="block py-2 text-gray-600 hover:text-orange-600 transition">Riwayat</a>

                @if (auth()->user()->role === 'pelanggan')
                    <a href="{{ route('pelanggan.profil') }}"
                       class="flex items-center gap-3 py-2 text-gray-600 transition hover:text-orange-600">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5"
                             viewBox="0 0 24 24"
                             fill="currentColor">
                            <path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm0 2c-5 0-9 2.5-9 5.5V22h18v-2.5c0-3-4-5.5-9-5.5Z"/>
                        </svg>

                        <span>Profil Pelanggan</span>
                    </a>
                @endif

                <form action="{{ route('logout') }}" method="POST" class="block mt-2">
                    @csrf
                    <button type="submit" class="w-full rounded-lg bg-orange-500 px-5 py-3 text-white text-center shadow-md shadow-orange-500/25 hover:bg-orange-600 transition">Logout</button>
                </form>
            @else

                
                <form action="{{ route('katalog') }}" method="GET" class="mb-3">
                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari produk..."
                        aria-label="Cari produk"
                        class="w-full rounded-full border border-gray-300 bg-white px-4 py-3 text-sm font-normal outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-100"
                    >
                </form>

                <a href="/katalog" class="block py-2 text-gray-600 hover:text-orange-600 transition">Katalog</a>
                <a href="/login" class="block py-2 text-gray-600 hover:text-orange-600 transition">Login</a>
                <a href="/register" class="block w-full rounded-lg bg-orange-500 px-5 py-3 text-white text-center shadow-md shadow-orange-500/25 hover:bg-orange-600 transition mt-2">Daftar</a>
            @endauth
        </div>
    </nav>

    <main>
        @yield('content')
    </main>
</body>
</html>
