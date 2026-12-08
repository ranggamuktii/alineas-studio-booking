<section id="packages" class="studio-packages" aria-labelledby="package-heading">
    <div class="studio-section-heading">
        <div>
            @if (request()->routeIs('home', 'booking.start'))
                <h2 id="package-heading">Pilih paket foto<span>.</span></h2>
            @else
                <h1 id="package-heading">Paket & harga<span>.</span></h1>
            @endif
            <p>Pilih sesi untuk melihat jadwal dan mengisi data pemesan.</p>
        </div>
        <a href="{{ route('gallery') }}" class="studio-textlink">Galeri studio <span aria-hidden="true">↗</span></a>
    </div>
    <div class="studio-catalog">
        @forelse ($packages as $package)
            <a class="studio-ticket" href="{{ route('front.booking', $package->slug) }}">
                @if ($cover = $package->cover_url)
                    <img src="{{ $cover }}" alt="" loading="lazy" class="studio-cover" @style(['object-position: center 34%' => !$package->thumbnail])>
                @endif
                <div class="studio-ticket-body">
                    <p class="studio-meta">{{ $package->duration_minutes }} menit <span>·</span> {{ $package->max_pax ?? 1 }} orang termasuk</p>
                    <h3>{{ $package->name }}</h3>
                    @if (str_starts_with($package->slug, 'demo-'))
                        <p class="studio-demo">Harga contoh untuk simulasi booking.</p>
                    @elseif ($package->tagline)
                        <p class="studio-desc">{{ $package->tagline }}</p>
                    @endif
                </div>
                <div class="studio-ticket-foot"><strong>Rp {{ number_format($package->price, 0, ',', '.') }}</strong><span>Pilih jadwal <b aria-hidden="true">→</b></span></div>
            </a>
        @empty
            <div class="studio-empty">
                <p>Belum ada paket yang tersedia untuk booking online.</p>
                <a class="studio-textlink" href="https://wa.me/{{ config('services.studio.whatsapp') }}">Tanya paket ke admin <span aria-hidden="true">↗</span></a>
            </div>
        @endforelse
    </div>
</section>
