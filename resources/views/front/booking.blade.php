<x-frontend-layout>
    <x-slot name="title">Booking {{ $package->name }} | Alineas Studio</x-slot>

    <main class="studio-page">
        <div class="studio-wrap studio-book">
            <a href="{{ route('home') }}#packages" class="studio-textlink">← Ganti paket</a>
            <h1 class="studio-title mt-5">{{ $package->name }}</h1>
            <p class="studio-desc">{{ $package->duration_minutes }} menit · {{ $package->max_pax }} orang termasuk dalam paket</p>
            @if (str_starts_with($package->slug, 'demo-'))
                <p class="studio-demo">Harga contoh untuk simulasi booking.</p>
            @endif

            @if ($errors->any() || session('error'))
                <div role="alert" class="mt-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                    {{ session('error') }}
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            @php
                $options = [
                    'packageId' => $package->id,
                    'sessionId' => old('session_id', (string) Str::uuid()),
                    'base' => (int) $package->price,
                    'included' => (int) $package->max_pax,
                    'extra' => (int) $package->extra_price_per_pax,
                    'duration' => $package->duration_minutes,
                    'pax' => (int) old('total_pax', 1),
                    'today' => now('Asia/Jakarta')->toDateString(),
                    'previousDate' => old('date'),
                    'calendarUrl' => route('api.check_calendar', $package),
                    'slotsUrl' => route('api.check_slots', $package),
                    'locksUrl' => route('api.get_active_locks', $package),
                    'lockUrl' => route('api.lock_slot'),
                    'unlockUrl' => route('api.unlock_all'),
                ];
            @endphp
            <form method="POST" action="{{ route('booking.store') }}" x-data="studioBooking(@js($options))"
                  @submit="submit($event)" @pagehide.window="releaseOnExit()" @pageshow.window="if ($event.persisted) { submitting = false; time = ''; if (date) loadSlots() }" class="studio-book-grid">
                @csrf
                <input type="hidden" name="package_id" value="{{ $package->id }}">
                <input type="hidden" name="date" :value="date">
                <input type="hidden" name="time" :value="time">
                <input type="hidden" name="session_id" :value="sessionId">
                <input type="text" name="website" class="hidden" aria-hidden="true" tabindex="-1" autocomplete="off">
                <div class="space-y-5">
                    <section class="studio-panel">
                        <h2>Data pemesan</h2>
                        <div class="studio-fields">
                            <label>Nama lengkap<input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()?->name) }}" autocomplete="name" required minlength="2" maxlength="100"></label>
                            <label>Nomor WhatsApp<input type="tel" name="customer_phone" value="{{ old('customer_phone', auth()->user()?->phone) }}" autocomplete="tel" required maxlength="25" placeholder="08… atau +62…"></label>
                            <label>Email <small>(opsional)</small><input type="email" name="customer_email" value="{{ old('customer_email', auth()->user()?->email) }}" autocomplete="email" maxlength="150"></label>
                            <label>Jumlah orang<input type="number" name="total_pax" x-model.number="pax" required min="1" max="50"></label>
                        </div>
                    </section>
                    <section class="studio-panel">
                        <h2>Pilih jadwal</h2>
                        <div class="studio-calendar">
                            <div>@include('front.calendar')</div>
                            <div class="studio-times">
                                <h3>Jam mulai <small>(WIB)</small></h3>
                                <p x-show="!date" class="studio-desc">Pilih tanggal untuk melihat jam yang tersedia.</p>
                                <p x-show="loading" role="status" class="studio-desc">Memuat jadwal…</p>
                                <p x-cloak x-show="date && !loading && !problem && !slots.some(slot => slot.is_available)" class="studio-desc">Jadwal penuh atau studio tutup. Silakan pilih tanggal lain.</p>
                                <div class="studio-time-grid">
                                    <template x-for="slot in slots" :key="slot.time">
                                        <button type="button" @click="chooseTime(slot.time)" :disabled="busy || !slot.is_available || heldByOther(slot.time)"
                                            :aria-pressed="time === slot.time" x-text="slot.time"></button>
                                    </template>
                                </div>
                                <div role="status" aria-live="polite">
                                    <p x-text="problem" class="mt-2 text-sm text-red-800"></p>
                                    <button x-cloak x-show="problem && date" type="button" @click="loadSlots()" class="studio-textlink mt-2">Muat ulang jadwal</button>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
                <aside class="studio-panel studio-summary">
                    <h2>Ringkasan sesi</h2>
                    <dl>
                        <div><dt>Paket</dt><dd>{{ $package->name }}</dd></div>
                        <div><dt>Jadwal</dt><dd x-text="summaryDate || 'Pilih tanggal'"></dd></div>
                        <div><dt>Jam mulai</dt><dd x-text="time ? time + ' WIB' : 'Pilih jam'"></dd></div>
                        <div><dt>Peserta</dt><dd x-text="(pax || 0) + ' orang'"></dd></div>
                        @if ($package->extra_price_per_pax)
                            <div><dt>Per orang tambahan</dt><dd>Rp {{ number_format($package->extra_price_per_pax, 0, ',', '.') }}</dd></div>
                        @endif
                        <div class="studio-total"><dt>Total</dt><dd x-text="price"></dd></div>
                        <div><dt>Uang muka</dt><dd>Rp {{ number_format(min(50000, $package->price), 0, ',', '.') }}</dd></div>
                    </dl>
                    <button type="submit" class="studio-button w-full" :disabled="!time || busy || submitting" x-text="submitting ? 'Menyimpan…' : 'Buat booking →'">Buat booking →</button>
                    <p class="studio-desc">Setelah mendapat kode booking, kirim ringkasannya ke WhatsApp admin untuk konfirmasi.</p>
                </aside>
            </form>
        </div>
    </main>
</x-frontend-layout>
