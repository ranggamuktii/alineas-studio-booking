<section id="packages" class="studio-packages" aria-labelledby="package-heading">
    <div class="studio-section-heading">
        <div>
            @if (request()->routeIs('home', 'booking.start'))
                <h2 id="package-heading">Pilih jenis foto<span>.</span></h2>
            @else
                <h1 id="package-heading">Pilihan sesi foto<span>.</span></h1>
            @endif
            <p>Harga dan ketersediaan jadwal dikonfirmasi oleh admin melalui WhatsApp.</p>
        </div>
        <a href="{{ route('gallery') }}" class="studio-textlink">Galeri studio <span aria-hidden="true">↗</span></a>
    </div>
    <div class="studio-catalog">
        @foreach ($packages as $package)
            <a class="studio-ticket" href="{{ route('front.booking', $package['slug']) }}">
                <img src="{{ asset('images/portfolio/'.$package['image']) }}" alt="" loading="lazy" class="studio-cover" style="object-position: center 34%">
                <div class="studio-ticket-body">
                    <p class="studio-meta">{{ $package['duration_minutes'] }} menit <span>·</span> hingga {{ $package['included_pax'] }} orang</p>
                    <h3>{{ $package['name'] }}</h3>
                    <p class="studio-desc">Diskusikan paket dan harga dengan admin.</p>
                </div>
                <div class="studio-ticket-foot"><strong>Ajukan sesi</strong><span>Isi formulir <b aria-hidden="true">→</b></span></div>
            </a>
        @endforeach
    </div>
</section>
