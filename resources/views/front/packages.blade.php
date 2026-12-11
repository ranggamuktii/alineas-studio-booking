<section id="packages" class="package-section" aria-labelledby="package-heading">
    @if (request()->routeIs('home', 'booking.start'))
        <h2 id="package-heading">Pilih paket foto</h2>
    @else
        <h1 id="package-heading">Pilih paket foto</h1>
    @endif
    <div class="package-list">
        @foreach ($packages as $package)
            <a class="package-card" href="{{ route('front.booking', $package['slug']) }}">
                <img src="{{ asset('images/portfolio/'.$package['image']) }}" alt="" loading="lazy" width="400" height="320">
                <div><h3>{{ $package['name'] }}</h3><p>{{ $package['description'] }}</p><span class="package-cta">Booking <x-arrow-icon name="arrow-right" /></span></div>
            </a>
        @endforeach
    </div>
</section>
