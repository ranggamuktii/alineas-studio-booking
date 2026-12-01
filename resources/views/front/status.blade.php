<x-frontend-layout>
    <div class="min-h-screen bg-gray-50 py-12">
        <div class="max-w-3xl mx-3 lg:mx-auto px-4 sm:px-6 lg:px-8">

            @php
                $isExpired = $booking->status === 'unpaid' && now()->diffInMinutes($booking->created_at) > 15;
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
                            <span class="inline-block bg-yellow-400 text-gray-900 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">MENUNGGU PEMBAYARAN</span>
                        @endif
                    </div>
                </div>

                <div class="p-6 sm:p-8 space-y-5">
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

                    <div class="pt-4 flex flex-col sm:flex-row gap-3">
                        @if ($booking->status === 'unpaid' && !$isExpired)
                            <a href="{{ route('booking.payment', $booking->access_token) }}"
                                class="w-full text-center bg-red-600 hover:bg-red-700 text-white font-bold py-3.5 rounded-xl transition">
                                Lanjutkan Pembayaran
                            </a>
                        @endif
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

    <script>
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
