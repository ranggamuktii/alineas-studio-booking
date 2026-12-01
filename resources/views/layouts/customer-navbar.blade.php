<nav x-data="{ sidebarOpen: false, dropdownOpen: false }" class="bg-white py-4 px-4 border-b border-gray-200 sticky top-0 z-50 font-sans">
    <div class="max-w-7xl mx-1 lg:mx-14 flex justify-between items-center relative">

        <div class="flex items-center md:hidden">
            <button @click="sidebarOpen = true" class="text-gray-800 focus:outline-none hover:text-red-600 transition">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                    </path>
                </svg>
            </button>
        </div>

        <a href="{{ route('home') }}"
            class="absolute left-1/2 transform -translate-x-1/2 md:static md:transform-none md:flex items-center">
            @if (file_exists(public_path('images/alineas-logo.png')))
                <img src="{{ asset('images/alineas-logo.png') }}" alt="ALINEAS"
                    class="h-10 md:h-10 w-auto object-contain">
            @else
                <span class="text-2xl font-black tracking-tighter text-red-600">ALINEAS<span
                        class="text-gray-800">STUDIO</span></span>
            @endif
        </a>

        <div class="hidden space-x-8 sm:-my-px sm:ml-10 md:flex items-center">

            {{-- MENU 1: HOME (Semua User) --}}
            <a href="{{ route('home') }}"
                class="text-md {{ request()->routeIs('home') ? 'text-red-600 font-semibold' : 'text-gray-600 hover:text-red-600' }} transition">
                Home
            </a>

            {{-- MENU 2: PRICELIST (Semua User) --}}
            {{-- Menggunakan route('home') . '#id' agar bisa diklik dari halaman dashboard --}}
            <a href="{{ route('pricelist') }}"
                class="text-md {{ request()->routeIs('pricelist') ? 'text-red-600 font-semibold' : 'text-gray-600 hover:text-red-600' }} transition">
                Pricelist
            </a>

            {{-- MENU 3: GALLERY (Semua User) --}}
            <a href="{{ route('gallery') }}"
                class="text-md {{ request()->routeIs('gallery') ? 'text-red-600 font-semibold' : 'text-gray-600 hover:text-red-600' }} transition">
                Gallery
            </a>
        </div>

        <div class="flex items-center gap-3">
            @auth
                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                        class="hidden sm:inline-flex items-center px-4 py-2 rounded-full text-xs font-bold bg-gray-100 text-gray-700 hover:bg-gray-200 transition">
                        Dashboard Admin
                    </a>
                @endif
            @endauth

            <a href="{{ route('booking.lookup') }}"
                class="bg-red-600 text-white px-4 sm:px-5 py-2.5 rounded-full text-xs font-bold hover:bg-red-700 transition">
                Cek Booking
            </a>
        </div>
    </div>

    <div x-show="sidebarOpen" class="fixed inset-0 bg-black bg-opacity-50 z-40 md:hidden"
        @click="sidebarOpen = false" style="display: none;"></div>

    <div x-show="sidebarOpen" x-transition:enter="transition ease-in-out duration-300 transform"
        x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full"
        class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-2xl overflow-y-auto md:hidden" style="display: none;">

        <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100">
            <a href="{{ route('home') }}">
                @if (file_exists(public_path('images/alineas-logo.png')))
                    <img src="{{ asset('images/alineas-logo.png') }}" alt="ALINEAS"
                        class="h-10 md:h-10 w-auto object-contain">
                @else
                    <span class="text-2xl font-black tracking-tighter text-red-600">ALINEAS<span
                            class="text-gray-800">STUDIO</span></span>
                @endif
            </a>
            <button @click="sidebarOpen = false" class="text-gray-400 hover:text-red-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>

        <nav class="px-4 py-6 space-y-2">
            <a href="{{ route('home') }}"
                class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl {{ request()->routeIs('home') ? 'bg-red-600 text-white' : 'text-gray-600 hover:bg-red-50 hover:text-red-600' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                    </path>
                </svg>
                Home
            </a>

            <a href="{{ route('pricelist') }}"
                class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl {{ request()->routeIs('pricelist') ? 'bg-red-600 text-white' : 'text-gray-600 hover:bg-red-50 hover:text-red-600' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                    </path>
                </svg>
                Pricelist
            </a>

            <a href="{{ route('gallery') }}"
                class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl {{ request()->routeIs('gallery') ? 'bg-red-600 text-white' : 'text-gray-600 hover:bg-red-50 hover:text-red-600' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                    </path>
                </svg>
                Gallery
            </a>

            <a href="{{ route('booking.lookup') }}"
                class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl {{ request()->routeIs('booking.lookup') ? 'bg-red-600 text-white' : 'text-gray-600 hover:bg-red-50 hover:text-red-600' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                    </path>
                </svg>
                Cek Booking
            </a>
        </nav>
    </div>
</nav>
