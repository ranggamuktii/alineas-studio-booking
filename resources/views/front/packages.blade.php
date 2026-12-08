<section id="packages" class="studio-packages" aria-labelledby="package-heading">
    <div class="studio-section-heading">
        <div>
            <p class="studio-eyebrow">SESI FOTO</p>
            @if (request()->routeIs('home', 'booking.start'))
                <h2 id="package-heading">Pilih momennya.</h2>
            @else
                <h1 id="package-heading">Pilih momennya.</h1>
            @endif
            <p>Temukan sesi yang pas, lalu ceritakan rencanamu ke kami.</p>
        </div>
        <a href="{{ route('gallery') }}" class="studio-textlink">Lihat galeri <span aria-hidden="true">↗</span></a>
    </div>
    <div class="studio-catalog">
        @foreach ($packages as $package)
            <a class="studio-ticket" href="{{ route('front.booking', $package['slug']) }}">
                <div class="studio-ticket-photo">
                    <img src="{{ asset('images/portfolio/'.$package['image']) }}" alt="Hasil {{ $package['name'] }} Alineas Studio" loading="lazy">
                    <span class="studio-ticket-arrow" aria-hidden="true">↗</span>
                </div>
                <div class="studio-ticket-body">
                    <div class="studio-ticket-top"><h3>{{ $package['name'] }}</h3><span>0{{ $loop->iteration }}</span></div>
                    <p>{{ $package['duration_minutes'] }} menit <span>·</span> hingga {{ $package['included_pax'] }} orang</p>
                    <span class="studio-ticket-action">Ajukan booking <span aria-hidden="true">↗</span></span>
                </div>
            </a>
        @endforeach
    </div>
    <p class="studio-packages-note">Pilihan waktu dan harga akhir akan dikonfirmasi admin melalui WhatsApp.</p>
</section>
