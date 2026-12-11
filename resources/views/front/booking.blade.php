<x-frontend-layout>
    <x-slot name="title">Booking {{ $package['name'] }} | Alineas Studio</x-slot>
    @php
        $venue = $package['at_venue'] ?? false;
        $slotGroups = [
            'Pagi' => ['09:00', '10:00', '11:00'],
            'Siang' => ['12:00', '13:00', '14:00'],
            'Sore' => ['15:00', '16:00', '17:00'],
            'Malam' => ['18:00', '19:00', '20:00'],
        ];
    @endphp
    <main class="studio-page">
        <div class="studio-wrap request-layout">
            <a class="studio-back" href="{{ route('pricelist') }}">← Semua paket</a>

            <nav class="package-switch" aria-label="Ganti paket">
                @foreach ($packages as $item)
                    <a href="{{ route('front.booking', $item['slug']) }}" @if ($item['slug'] === $package['slug']) aria-current="page" @endif>
                        <img src="{{ asset('images/portfolio/'.$item['image']) }}" alt="" loading="lazy" width="56" height="56">
                        <span>{{ $item['name'] }}</span>
                    </a>
                @endforeach
            </nav>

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

                    <fieldset class="booking-section" data-step-for="date">
                        <legend><span class="step">1</span> Kapan mau foto?</legend>
                        <input type="hidden" name="date" value="{{ old('date') }}" data-min="{{ now('Asia/Jakarta')->toDateString() }}">
                        <div class="date-toolbar">
                            <div class="month-tabs" aria-label="Lompat ke bulan"></div>
                            <label class="date-other">
                                <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3" fill="none" stroke="currentColor" stroke-width="2"/><path d="M3 10h18M8 3v4M16 3v4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                                Kalender
                                <input type="date" class="date-picker" min="{{ now('Asia/Jakarta')->toDateString() }}" aria-label="Pilih tanggal dari kalender">
                            </label>
                        </div>
                        <div class="date-strip" role="radiogroup" aria-label="Tanggal foto"></div>
                    </fieldset>

                    <fieldset class="booking-section" data-step-for="time">
                        <legend><span class="step">2</span> Jam berapa? <small>WIB</small></legend>
                        @foreach ($slotGroups as $group => $groupSlots)
                            <p class="time-group">{{ $group }}</p>
                            <div class="time-grid">
                                @foreach ($groupSlots as $slot)
                                    <label class="time-chip"><input type="radio" name="time" value="{{ $slot }}" required @checked(old('time') === $slot)><span>{{ $slot }}</span></label>
                                @endforeach
                            </div>
                        @endforeach
                    </fieldset>

                    <fieldset class="booking-section" data-step-for="contact">
                        <legend><span class="step">3</span> Data kamu</legend>
                        <div class="form-stack">
                            <label>Nama<input name="customer_name" autocomplete="name" value="{{ old('customer_name') }}" required minlength="2" maxlength="100" placeholder="Nama panggilan juga boleh"></label>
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
                            <label>Catatan <small>opsional</small><textarea name="notes" rows="2" maxlength="500" placeholder="Tema, outfit, atau request lain">{{ old('notes') }}</textarea></label>
                        </div>
                    </fieldset>

                    <div class="submit-bar">
                        <p class="booking-summary" aria-live="polite">Pilih tanggal & jam dulu ya</p>
                        <p class="booking-error" role="alert" hidden></p>
                        <button class="studio-button studio-form-submit">Booking via WhatsApp <x-whatsapp-icon /></button>
                    </div>
                    <p class="request-note">Gratis, belum bayar apa-apa. Admin bakal balas buat konfirmasi jadwal & harga.</p>
                </form>
            </div>
        </div>
    </main>
</x-frontend-layout>
