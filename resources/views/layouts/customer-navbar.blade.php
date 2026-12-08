<nav class="studio-nav" aria-label="Menu utama" x-data="{ open: false }" @keydown.escape.window="open = false" @click.outside="open = false">
    <div class="studio-wrap studio-nav-inner">
        <a href="{{ route('home') }}" aria-label="Beranda Alineas Studio"><img class="studio-logo" src="{{ asset('images/alineas-logo.png') }}" alt="Alineas Studio"></a>
        <div class="studio-nav-links">
            <a href="{{ route('pricelist') }}" @class(['active' => request()->routeIs('pricelist','front.booking')])>Paket foto</a>
            <a href="{{ route('gallery') }}" @class(['active' => request()->routeIs('gallery')])>Galeri</a>
            <a href="https://alineasstudio.web.id">Portofolio ↗</a>
            @if (auth()->user()?->role === 'admin')
                <a href="{{ route('admin.dashboard') }}">Dashboard admin</a>
            @endif
        </div>
        <div class="studio-nav-end">
            <a href="{{ route('booking.lookup') }}" class="studio-nav-lookup">Cek booking <span aria-hidden="true">→</span></a>
            <button type="button" class="studio-menu-toggle" @click="open = !open" aria-label="Menu navigasi" :aria-expanded="open" aria-controls="studio-mobile-menu">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M3 7h18M3 12h18M3 17h18"/></svg>
            </button>
        </div>
    </div>
    <div x-cloak x-show="open" id="studio-mobile-menu" class="studio-mobile-links">
        <a href="{{ route('pricelist') }}">Paket foto</a>
        <a href="{{ route('gallery') }}">Galeri</a>
        <a href="https://alineasstudio.web.id">Portofolio ↗</a>
        @if (auth()->user()?->role === 'admin')
            <a href="{{ route('admin.dashboard') }}">Dashboard admin</a>
        @endif
    </div>
</nav>
