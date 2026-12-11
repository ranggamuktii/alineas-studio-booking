<x-frontend-layout>
    <x-slot name="title">Booking {{ $package['name'] }} | Alineas Studio</x-slot>
    @php
        $venue = $package['at_venue'] ?? false;
        $slots = ['09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00', '20:00'];
    @endphp
    <main class="studio-page">
        <div class="studio-wrap request-layout">
            <a class="studio-back" href="{{ route('pricelist') }}"><x-arrow-icon name="arrow-left" /> Semua paket</a>

            <div class="booking-card">
                <header class="request-header">
                    <img src="{{ asset('images/portfolio/'.$package['image']) }}" alt="Contoh hasil foto {{ $package['name'] }} Alineas Studio" width="600" height="750">
                    <div>
                        <p class="studio-eyebrow">BOOKING{{ $venue ? ' · DI LOKASI' : ' · DI STUDIO' }}</p>
                        <h1>{{ $package['name'] }}</h1>
                        <p>{{ $package['description'] }}</p>
                    </div>
                </header>

                <form method="POST" action="{{ route('booking.store') }}" class="request-form">
                    @csrf
                    <input type="hidden" name="package" value="{{ $package['slug'] }}">
                    <input type="text" name="website" hidden tabindex="-1" autocomplete="off">
                    @if ($errors->any())
                        <div role="alert" class="studio-alert">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
                    @endif

                    <div class="form-stack">
                        <label>Tanggal foto<input type="date" name="date" value="{{ old('date') }}" min="{{ now('Asia/Jakarta')->toDateString() }}" required></label>

                        <div>
                            <p class="field-label">Jam <small>WIB</small></p>
                            <div class="time-grid">
                                @foreach ($slots as $slot)
                                    <label class="time-chip"><input type="radio" name="time" value="{{ $slot }}" required @checked(old('time') === $slot)><span>{{ $slot }}</span></label>
                                @endforeach
                            </div>
                        </div>

                        <label>Nama<input name="customer_name" autocomplete="name" value="{{ old('customer_name') }}" required minlength="2" maxlength="100"></label>
                        <label>Nomor WhatsApp<input type="tel" name="customer_phone" autocomplete="tel" inputmode="tel" value="{{ old('customer_phone') }}" required maxlength="25" placeholder="08xxxxxxxxxx"></label>
                        <div class="pax-row">
                            <span id="pax-label">Jumlah orang</span>
                            <div class="pax-stepper">
                                <button type="button" data-step="-1" aria-label="Kurangi">−</button>
                                <input type="number" name="total_pax" value="{{ old('total_pax', 1) }}" inputmode="numeric" min="1" max="100" required aria-labelledby="pax-label">
                                <button type="button" data-step="1" aria-label="Tambah">+</button>
                            </div>
                        </div>
                        @if ($venue)
                            <label>{{ $package['venue_label'] ?? 'Lokasi' }}<input name="venue" maxlength="180" value="{{ old('venue') }}" required placeholder="{{ $package['venue_hint'] ?? 'Alamat lokasi' }}"></label>
                        @endif
                        <label>Catatan <small>opsional</small><textarea name="notes" rows="2" maxlength="500">{{ old('notes') }}</textarea></label>
                    </div>

                    <button class="studio-button studio-form-submit">Booking via WhatsApp <x-whatsapp-icon /></button>
                    <p class="request-note">Admin akan membalas untuk konfirmasi jadwal & harga.</p>
                </form>
            </div>
        </div>
    </main>
</x-frontend-layout>
