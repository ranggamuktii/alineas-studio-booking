<x-frontend-layout>
    <x-slot name="title">Paket & Booking Foto | Alineas Studio Karawang</x-slot>
    <main class="studio-page">
        <div class="studio-wrap landing">
            <section class="catalog-hero">
                <div class="catalog-hero-copy">
                    <p class="location"><span aria-hidden="true">✳</span> Alineas Studio · Karawang</p>
                    <h1>Booking<br><em>foto studio.</em></h1>
                    <p>Pilih paket untuk momenmu, lalu cek jadwal bersama admin lewat WhatsApp.</p>
                    <a class="catalog-primary" href="#packages">Lihat paket foto <x-arrow-icon name="arrow-down" /></a>
                </div>
                <img class="catalog-hero-image" src="{{ asset('images/portfolio/family.webp') }}" alt="Potret keluarga di Alineas Studio Karawang" fetchpriority="high" width="1200" height="800">
            </section>
            @include('front.packages')
        </div>
    </main>
</x-frontend-layout>
