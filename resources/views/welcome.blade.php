<x-frontend-layout>
    <x-slot name="title">Booking Foto | Alineas Studio</x-slot>

    <main class="studio-page">
        <section class="studio-hero" aria-labelledby="hero-title">
            <div class="studio-wrap studio-hero-inner">
                <div class="studio-intro">
                    <p class="studio-kicker">ALINEAS STUDIO <span>✦</span> KARAWANG</p>
                    <h1 id="hero-title">Pose with<br><em>Alineas.</em></h1>
                    <p class="studio-lead">Momenmu layak diabadikan. Pilih sesi foto, tentukan waktu, lalu kirim rencana booking ke WhatsApp kami.</p>
                    <div class="studio-actions">
                        <a href="#packages" class="studio-button studio-button-light">Pilih sesi foto <span aria-hidden="true">↗</span></a>
                        <a href="{{ route('gallery') }}" class="studio-hero-link">Lihat hasil foto <span aria-hidden="true">↗</span></a>
                    </div>
                    <p class="studio-hero-note">TANPA LOGIN <span>·</span> KONFIRMASI LEWAT WHATSAPP</p>
                </div>
                <div class="studio-hero-photos" aria-label="Hasil foto Alineas Studio">
                    <img class="studio-hero-photo studio-hero-photo-main" src="{{ asset('images/portfolio/self-photo.webp') }}" alt="Hasil sesi Self Photo Alineas Studio" fetchpriority="high" width="900" height="1350">
                    <img class="studio-hero-photo studio-hero-photo-side" src="{{ asset('images/portfolio/photobox.webp') }}" alt="Hasil sesi Photobox Alineas Studio" width="1200" height="1800">
                    <span class="studio-hero-stamp" aria-hidden="true">ALINEAS<br>STUDIO<span>✳</span></span>
                </div>
            </div>
            <div class="studio-hero-bottom" aria-hidden="true"></div>
        </section>

        <section class="studio-steps">
            <div class="studio-wrap studio-steps-inner">
                <p>Booking mudah, cukup tiga langkah</p>
                <div><span>01</span> Pilih sesi <b>→</b> <span>02</span> Isi detail <b>→</b> <span>03</span> Chat admin</div>
            </div>
        </section>

        <div class="studio-wrap">@include('front.packages')</div>
    </main>
</x-frontend-layout>
