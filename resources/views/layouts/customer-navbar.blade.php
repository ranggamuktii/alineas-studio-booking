<nav class="studio-nav" aria-label="Menu utama">
    <div class="studio-wrap studio-nav-inner">
        <a href="{{ route('home') }}" class="studio-brand"><img src="{{ asset('images/alineas-logo.png') }}" alt="Alineas Studio — beranda"></a>
        <div class="catalog-links">
            <a href="https://wa.me/{{ config('services.studio.whatsapp') }}" class="gap-1.5" aria-label="Hubungi Alineas Studio lewat WhatsApp"><x-whatsapp-icon /> WhatsApp</a>
            <a class="studio-nav-cta" href="{{ route('pricelist') }}">Pilih paket <x-arrow-icon name="arrow-right" /></a>
        </div>
    </div>
</nav>
