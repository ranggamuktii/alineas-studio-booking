<x-frontend-layout>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @php
        $isProd = config('services.midtrans.is_production') ?? env('MIDTRANS_IS_PRODUCTION', false);
        $snapUrl = $isProd ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js';
        $clientKey = config('services.midtrans.client_key') ?? env('MIDTRANS_CLIENT_KEY');
    @endphp
    <script src="{{ $snapUrl }}" data-client-key="{{ $clientKey }}"></script>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-3 lg:mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center mb-10">
                <h1 class="text-xl lg:text-2xl font-extrabold text-gray-900">Konfirmasi Pembayaran</h1>
                <p class="text-gray-500 mt-2">Selesaikan pembayaran dalam 15 menit untuk mengamankan slot foto Anda.</p>
            </div>

            <div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="bg-red-600 px-8 py-6 text-white flex justify-between items-center">
                    <div>
                        <p class="opacity-80 text-sm">Kode Booking</p>
                        <p class="font-bold text-2xl tracking-wide">{{ $booking->booking_code }}</p>
                    </div>
                    <div class="text-right">
                        <p class="opacity-80 text-sm">Total Tagihan (DP)</p>
                        <p class="font-bold text-xl">Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}</p>
                    </div>
                </div>

                <div class="p-8">
                    <div class="space-y-5">
                        <div class="flex justify-between items-center border-b border-gray-100 pb-4">
                            <span class="text-gray-600">Pemesan</span>
                            <div class="text-right">
                                <span class="block font-bold text-gray-900">{{ $booking->display_name }}</span>
                                <span class="block text-xs text-gray-500">{{ $booking->display_phone }}</span>
                            </div>
                        </div>

                        <div class="flex justify-between items-center border-b border-gray-100 pb-4">
                            <span class="text-gray-600">Paket Foto</span>
                            <span class="font-bold text-gray-900">{{ $booking->package->name }}</span>
                        </div>

                        <div class="flex justify-between items-center border-b border-gray-100 pb-4">
                            <span class="text-gray-600">Jadwal Sesi</span>
                            <div class="text-right">
                                <span class="block font-bold text-gray-900">
                                    {{ $booking->start_time->timezone('Asia/Jakarta')->locale('id')->isoFormat('dddd, D MMMM Y') }}
                                </span>
                                <span class="block text-sm text-gray-500">
                                    Jam {{ $booking->start_time_wib }} - {{ $booking->end_time_wib }} WIB
                                </span>
                            </div>
                        </div>

                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Status Pembayaran</span>
                            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-bold">
                                {{ strtoupper($booking->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-10 space-y-3">
                        <button id="pay-button"
                            class="w-full bg-red-600 hover:bg-red-700 text-white font-bold text-md py-4 rounded-xl transition">
                            Bayar Sekarang
                        </button>

                        <a href="{{ route('booking.status', $booking->access_token) }}"
                            class="block w-full text-center text-sm font-semibold text-gray-500 hover:text-gray-800 py-2">
                            Lihat Detail & Status Booking
                        </a>

                        <p class="text-center text-xs text-gray-400">
                            Pembayaran diamankan oleh Midtrans Payment Gateway.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script type="text/javascript">
        // Simpan ke riwayat browser lokal agar mudah dicek kembali tanpa login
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

        var payButton = document.getElementById('pay-button');
        payButton.addEventListener('click', function() {
            window.snap.pay('{{ $booking->snap_token }}', {
                onSuccess: function(result) {
                    window.location.href = "{{ route('booking.status', $booking->access_token) }}";
                },
                onPending: function(result) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Menunggu Pembayaran',
                        text: 'Silakan selesaikan pembayaran Anda sesuai instruksi.',
                        confirmButtonColor: '#dc2626'
                    }).then(() => {
                        window.location.href = "{{ route('booking.status', $booking->access_token) }}";
                    });
                },
                onError: function(result) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Pembayaran Gagal',
                        text: 'Terjadi kendala saat memproses pembayaran. Silakan coba lagi.',
                        confirmButtonColor: '#dc2626'
                    });
                },
                onClose: function() {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Pembayaran Belum Selesai',
                        text: 'Anda menutup popup pembayaran. Klik Bayar Sekarang untuk melanjutkan.',
                        confirmButtonColor: '#dc2626'
                    });
                }
            });
        });
    </script>
</x-frontend-layout>
