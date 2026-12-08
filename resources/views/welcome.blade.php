<x-frontend-layout>
    <x-slot name="title">Booking Sesi Foto | Alineas Studio</x-slot>

    <main class="studio-page">
        <div class="studio-wrap">
            <section class="studio-hero" aria-labelledby="hero-title">
                <div class="studio-intro">
                    <p class="studio-kicker"><span aria-hidden="true"></span> Studio foto · Karawang</p>
                    <h1 id="hero-title">Booking sesi<br><em>foto kamu.</em></h1>
                    <p class="studio-lead">Pilih paket dan waktu yang diinginkan, lalu kirim detailnya ke WhatsApp admin untuk konfirmasi. Tanpa perlu akun.</p>
                    <div class="studio-actions">
                        <a href="#packages" class="studio-button">Pilih paket foto <span aria-hidden="true">↘</span></a>
                        <a href="https://alineasstudio.web.id" class="studio-textlink">Lihat portofolio <span aria-hidden="true">↗</span></a>
                    </div>
                </div>
                <div class="studio-film">
                    <img src="{{ asset('images/portfolio/studio-karawang.webp') }}" alt="Tampak depan Alineas Studio Karawang dengan tangga merah dan papan nama studio" fetchpriority="high" width="1086" height="1448">
                </div>
            </section>

            @include('front.packages')
        </div>
    </main>
</x-frontend-layout>
