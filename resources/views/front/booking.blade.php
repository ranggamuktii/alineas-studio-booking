<x-frontend-layout>
    <x-slot name="title">Booking {{ $package['name'] }} | Alineas Studio</x-slot>
    <main class="studio-page">
        <div class="studio-wrap studio-book">
            <a href="{{ route('booking.start') }}#packages" class="studio-textlink">← Ganti paket</a>
            <h1 class="studio-title mt-5">{{ $package['name'] }}</h1>
            <p class="studio-desc">Isi data dan waktu yang diinginkan. Admin akan memastikan jadwal dan harga melalui WhatsApp.</p>
            @if ($errors->any())
                <div role="alert" class="mt-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif
            <form method="POST" action="{{ route('booking.store') }}" class="studio-book-grid">
                @csrf
                <input type="hidden" name="package" value="{{ $package['slug'] }}">
                <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                <div class="space-y-5">
                    <section class="studio-panel">
                        <h2>Data pemesan</h2>
                        <div class="studio-fields">
                            <label>Nama lengkap<input type="text" name="customer_name" value="{{ old('customer_name') }}" autocomplete="name" required minlength="2" maxlength="100"></label>
                            <label>Nomor WhatsApp<input type="tel" name="customer_phone" value="{{ old('customer_phone') }}" autocomplete="tel" required maxlength="25" placeholder="08… atau +62…"></label>
                            <label>Email <small>(opsional)</small><input type="email" name="customer_email" value="{{ old('customer_email') }}" autocomplete="email" maxlength="150"></label>
                            <label>Jumlah orang<input type="number" name="total_pax" value="{{ old('total_pax', 1) }}" required min="1" max="50"></label>
                        </div>
                    </section>
                    <section class="studio-panel">
                        <h2>Waktu yang diinginkan</h2>
                        <div class="studio-fields">
                            <label>Tanggal<input type="date" name="date" value="{{ old('date') }}" min="{{ now('Asia/Jakarta')->toDateString() }}" required></label>
                            <label>Jam mulai <small>(WIB, 11.00–18.00)</small>
                                <select name="time" required class="block w-full mt-1 rounded-md border-gray-400">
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
                        <label class="block mt-4 text-sm font-semibold">Catatan <small class="font-normal text-gray-500">(opsional)</small>
                            <textarea name="notes" maxlength="500" rows="3" class="block w-full mt-1 rounded-md border-gray-400" placeholder="Kebutuhan khusus atau pertanyaan untuk admin">{{ old('notes') }}</textarea>
                        </label>
                    </section>
                </div>
                <aside class="studio-panel studio-summary">
                    <h2>Ringkasan pengajuan</h2>
                    <dl>
                        <div><dt>Paket</dt><dd>{{ $package['name'] }}</dd></div>
                        <div><dt>Durasi</dt><dd>{{ $package['duration_minutes'] }} menit</dd></div>
                        <div><dt>Jadwal dan harga</dt><dd>Konfirmasi admin</dd></div>
                    </dl>
                    <button type="submit" class="studio-button w-full">Lanjut ke WhatsApp →</button>
                    <p class="studio-desc">Setelah pesan terbuka, tekan Kirim agar admin menerima permintaan Anda.</p>
                </aside>
            </form>
        </div>
    </main>
</x-frontend-layout>
