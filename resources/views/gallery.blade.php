<x-frontend-layout>
    <x-slot name="title">Galeri | Alineas Studio</x-slot>
    <main class="studio-page">
        <div class="studio-wrap studio-book">
            <h1 class="studio-title">Hasil karya Alineas Studio</h1>
            <p class="studio-desc mt-3">Lihat pilihan sesi dan hasil foto dari portofolio studio.</p>
            <div class="studio-catalog mt-7">
                @foreach ($packages as $package)
                    <a href="{{ route('front.booking', $package['slug']) }}" class="studio-ticket">
                        <img src="{{ asset('images/portfolio/'.$package['image']) }}" alt="Hasil foto {{ $package['name'] }} Alineas Studio" loading="lazy" class="studio-cover !h-80">
                        <div class="studio-ticket-foot"><strong>{{ $package['name'] }}</strong><span>Ajukan booking →</span></div>
                    </a>
                @endforeach
            </div>
            <a href="https://alineasstudio.web.id" class="studio-textlink mt-7">Lihat portofolio lengkap ↗</a>
        </div>
    </main>
</x-frontend-layout>
