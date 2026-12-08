<x-frontend-layout>
    <x-slot name="title">Booking {{ $package['name'] }} | Alineas Studio</x-slot>
    <main class="studio-page">
        <div class="studio-wrap studio-book">
            <a href="{{ route('booking.start') }}#packages" class="studio-back">← Semua sesi foto</a>
            <div class="studio-book-heading">
                <div><p class="studio-eyebrow">BOOKING SESI</p><h1>{{ $package['name'] }}<span>.</span></h1>
                    <p>Pilih waktu yang kamu inginkan. Admin akan mengonfirmasi jadwal dan harga melalui WhatsApp.</p></div>
                <span class="studio-book-heading-mark">A.</span>
            </div>
            @if ($errors->any())
                <div role="alert" class="studio-alert">
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif
            <form method="POST" action="{{ route('booking.store') }}" class="studio-book-grid">
                @csrf
                <input type="hidden" name="package" value="{{ $package['slug'] }}">
                <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                <div class="studio-form-main">
                    <section class="studio-panel">
                        <div class="studio-panel-heading"><span>01</span><h2>Kenalan dulu, yuk.</h2></div>
                        <div class="studio-fields">
                            <label>Nama lengkap <span>*</span><input type="text" name="customer_name" value="{{ old('customer_name') }}" autocomplete="name" required minlength="2" maxlength="100" placeholder="Nama kamu"></label>
                            <label>Nomor WhatsApp <span>*</span><input type="tel" name="customer_phone" value="{{ old('customer_phone') }}" autocomplete="tel" required maxlength="25" placeholder="08xxxxxxxxxx"></label>
                            <label>Email <small>(opsional)</small><input type="email" name="customer_email" value="{{ old('customer_email') }}" autocomplete="email" maxlength="150" placeholder="nama@email.com"></label>
                            <label>Jumlah orang <span>*</span><input type="number" name="total_pax" value="{{ old('total_pax', 1) }}" required min="1" max="50"></label>
                        </div>
                    </section>
                    <section class="studio-panel">
                        <div class="studio-panel-heading"><span>02</span><h2>Kapan mau foto?</h2></div>
                        <div class="studio-fields">
                            <label>Tanggal <span>*</span><input type="date" name="date" value="{{ old('date') }}" min="{{ now('Asia/Jakarta')->toDateString() }}" required></label>
                            <label>Jam mulai <small>(WIB)</small>
                                <select name="time" required>
                                    <option value="">Pilih jam</option>
                                    @for ($hour = 11; $hour <= 17; $hour++)
                                        @foreach (['00', '30'] as $minute)
                                            @php $time = sprintf('%02d:%s', $hour, $minute); @endphp
                                            @if ($hour * 60 + (int) $minute + $package['duration_minutes'] <= 18 * 60)
                                                <option value="{{ $time }}" @selected(old('time') === $time)>{{ $time }} WIB</option>
                                            @endif
                                        @endforeach
                                    @endfor
                                </select>
                            </label>
                        </div>
                        <label class="studio-notes-label">Catatan <small>(opsional)</small>
                            <textarea name="notes" maxlength="500" rows="3" placeholder="Ada yang ingin disampaikan ke admin?">{{ old('notes') }}</textarea>
                        </label>
                    </section>
                    <button type="submit" class="studio-button studio-form-submit">Kirim detail ke WhatsApp <span aria-hidden="true">↗</span></button>
                    <p class="studio-form-hint">Setelah pesan terbuka, tekan Kirim agar admin menerima permintaanmu.</p>
                </div>
                <aside class="studio-book-aside">
                    <img src="{{ asset('images/portfolio/'.$package['image']) }}" alt="Hasil sesi {{ $package['name'] }} Alineas Studio" width="900" height="1350">
                    <div><p>SESI PILIHANMU</p><h2>{{ $package['name'] }}</h2><span>{{ $package['duration_minutes'] }} menit · hingga {{ $package['included_pax'] }} orang</span></div>
                    <p class="studio-book-aside-note">Jadwal dan harga dikonfirmasi langsung oleh admin.</p>
                </aside>
            </form>
        </div>
    </main>
</x-frontend-layout>
