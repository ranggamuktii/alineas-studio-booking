<nav class="studio-nav" aria-label="Menu utama" x-data="{ open: false }" @keydown.escape.window="open = false" @click.outside="open = false">
    <div class="studio-wrap studio-nav-inner">
        <a href="{{ route('home') }}" aria-label="Beranda Alineas Studio" class="studio-brand"><img src="{{ asset('images/alineas-logo.png') }}" alt="Alineas Studio"></a>
        <div class="studio-nav-links">
            <a href="{{ route('pricelist') }}" @class(['active' => request()->routeIs('pricelist','front.booking')])>Sesi foto</a>
            <a href="{{ route('gallery') }}" @class(['active' => request()->routeIs('gallery')])>Galeri</a>
            <a href="https://alineasstudio.web.id">Portofolio ↗</a>
        </div>
        <div class="studio-nav-end">
            <a href="{{ route('booking.start') }}#packages" class="studio-nav-cta">Booking sekarang <span aria-hidden="true">↗</span></a>
            <button type="button" class="studio-menu-toggle" @click="open = !open" aria-label="Menu navigasi" :aria-expanded="open" aria-controls="studio-mobile-menu">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 7h18M3 12h18M3 17h18"/></svg>
            </button>
        </div>
    </div>
    <div x-cloak x-show="open" id="studio-mobile-menu" class="studio-mobile-links">
        <a href="{{ route('pricelist') }}">Sesi foto</a>
        <a href="{{ route('gallery') }}">Galeri</a>
        <a href="https://alineasstudio.web.id">Portofolio ↗</a>
    </div>
</nav>
