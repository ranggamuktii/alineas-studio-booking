<x-frontend-layout>
    <div class="min-h-screen bg-gray-50 py-12">
        <div class="max-w-3xl mx-3 lg:mx-auto px-4 sm:px-6 lg:px-8">

            @php
                $isExpired = $booking->status === 'unpaid' && $booking->created_at->lte(now()->subMinutes(15));
            @endphp

            <div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="bg-red-600 px-6 sm:px-8 py-6 text-white flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                    <div>
                        <p class="opacity-80 text-xs uppercase tracking-wider">Kode Booking</p>
                        <p class="font-extrabold text-2xl tracking-wide">{{ $booking->booking_code }}</p>
                    </div>
                    <div class="sm:text-right">
                        @if ($booking->status === 'paid' && $booking->remaining_balance == 0)
                            <span class="inline-block bg-green-500 text-white px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">LUNAS</span>
                        @elseif ($booking->status === 'paid' && $booking->remaining_balance > 0)
                            <span class="inline-block bg-blue-500 text-white px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">DP TERBAYAR</span>
                        @elseif ($booking->status === 'cancelled' || $isExpired)
                            <span class="inline-block bg-gray-900 text-white px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">BATAL / EXPIRED</span>
                        @else
                            <span class="inline-block bg-yellow-400 text-gray-900 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">MENUNGGU KONFIRMASI WA</span>
                        @endif
                    </div>
                </div>

                <div class="p-6 sm:p-8 space-y-5">
                        @if ($booking->status === 'unpaid' && !$isExpired)
                            <div class="space-y-3">
                            <h1 class="text-2xl font-bold text-gray-900">Kirim detail booking ke admin</h1>
                            <p class="text-sm text-gray-600">Jadwal ditahan sampai pukul {{ $booking->created_at->copy()->addMinutes(15)->timezone('Asia/Jakarta')->format('H:i') }} WIB. Buka WhatsApp, lalu tekan Kirim untuk mengonfirmasi dan meminta petunjuk pembayaran DP.</p>
                            <a href="{{ $booking->whatsapp_confirm_url }}" target="_blank" rel="noopener noreferrer"
                                class="w-full flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white font-bold py-4 rounded-xl transition shadow-sm">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.016-1.297-4.984-4.328-5.141-4.531-.141-.203-1.219-1.625-1.219-3.109 0-1.484.781-2.219 1.063-2.516.281-.297.609-.375.813-.375.203 0 .406.016.578.016.188 0 .438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.516-.156.188-.328.406-.469.547-.156.156-.328.328-.141.641.188.313.844 1.391 1.813 2.25 1.25 1.109 2.297 1.453 2.609 1.609.313.156.5.125.688-.078.188-.219.797-.922 1.016-1.234.219-.313.422-.266.719-.156.297.109 1.875.891 2.188 1.047.313.156.516.234.594.359.078.125.078.734-.172 1.438z"/>
                                </svg>
                                <span>Kirim ke WhatsApp admin</span>
                            </a>

                            <details class="text-sm">
                                <summary class="cursor-pointer font-semibold text-gray-700">Lihat atau salin pesan booking</summary>
                                <pre class="mt-3 whitespace-pre-wrap break-words rounded-xl bg-gray-50 p-4 font-sans text-sm">{{ $booking->whatsapp_message }}</pre>
                                <button type="button" onclick="copyBookingFormat(this)" class="mt-2 underline">Salin pesan</button>
                                <span role="status" class="ml-2 text-gray-600"></span>
                            </details>
                            </div>
                        @endif
                    <div class="flex justify-between items-center border-b border-gray-100 pb-4">
                        <span class="text-gray-500 text-sm">Pemesan</span>
                        <div class="text-right">
                            <span class="block font-bold text-gray-900">{{ $booking->display_name }}</span>
                            <span class="block text-xs text-gray-500">{{ $booking->display_phone }}</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center border-b border-gray-100 pb-4">
                        <span class="text-gray-500 text-sm">Paket Foto</span>
                        <span class="font-bold text-gray-900">{{ $booking->package->name ?? '-' }} ({{ $booking->total_pax }} Orang)</span>
                    </div>

                    <div class="flex justify-between items-center border-b border-gray-100 pb-4">
                        <span class="text-gray-500 text-sm">Jadwal Sesi</span>
                        <div class="text-right">
                            <span class="block font-bold text-gray-900">
                                {{ $booking->start_time->timezone('Asia/Jakarta')->locale('id')->isoFormat('dddd, D MMMM Y') }}
                            </span>
                            <span class="block text-sm text-gray-500">
                                Jam {{ $booking->start_time_wib }} - {{ $booking->end_time_wib }} WIB
                            </span>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-2xl p-4 space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Harga</span>
                            <span class="font-bold text-gray-900">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">DP (Uang Muka)</span>
                            <span class="font-bold text-gray-900">Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between border-t border-gray-200 pt-2">
                            <span class="font-semibold text-gray-800">Sisa Pelunasan di Studio</span>
                            <span class="font-extrabold text-red-600">Rp {{ number_format($booking->remaining_balance, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    @if ($booking->google_drive_link)
                        <div class="bg-green-50 border border-green-200 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div>
                                <p class="font-bold text-green-900 text-sm">Foto Anda Sudah Siap!</p>
                                <p class="text-xs text-green-700 mt-0.5">Klik tombol di samping untuk mengakses hasil foto Google Drive.</p>
                            </div>
                            <a href="{{ $booking->google_drive_link }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center justify-center px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white text-sm font-bold rounded-xl transition shrink-0">
                                Buka Google Drive
                            </a>
                        </div>
                    @endif

                    <div class="pt-4 space-y-3">


                        <div class="flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('pricelist') }}"
                                class="w-full text-center bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-3.5 rounded-xl transition">
                                Booking Lagi
                            </a>
                            <a href="{{ route('booking.lookup') }}"
                                class="w-full text-center border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold py-3.5 rounded-xl transition">
                                Cek Booking Lain
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        async function copyBookingFormat(button) {
            const status = button.nextElementSibling;
            try {
                await navigator.clipboard.writeText(@js($booking->whatsapp_message));
                status.textContent = 'Pesan disalin.';
            } catch {
                status.textContent = 'Pilih teks pesan di atas lalu salin secara manual.';
            }
        }

        (function() {
            try {
                let recent = JSON.parse(localStorage.getItem('alineas_recent_bookings') || '[]');
                const entry = {
                    code: @json($booking->booking_code),
                    token: @json($booking->access_token)
                };
                recent = [entry, ...recent.filter(item => item.code !== entry.code)].slice(0, 10);
                localStorage.setItem('alineas_recent_bookings', JSON.stringify(recent));
            } catch (e) {}
        })();
    </script>
</x-frontend-layout>
