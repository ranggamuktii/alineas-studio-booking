<x-frontend-layout>
    <div class="min-h-screen bg-gray-50 pb-16">
        <div class="relative bg-red-700 pt-14 pb-24 overflow-hidden shadow-md">
            <div class="relative z-10 max-w-5xl text-center mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="font-extrabold text-3xl md:text-4xl text-white tracking-tight uppercase">
                    Cek Status Booking
                </h1>
                <p class="text-red-100 mt-2 text-sm md:text-base">
                    Tanpa login. Pantau jadwal, lanjutkan pembayaran, atau akses link foto Anda dengan cepat.
                </p>
            </div>
        </div>

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 relative z-20 space-y-8">
            {{-- Form Pencarian Kode Booking + Kontak --}}
            <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-6 sm:p-8">
                <h2 class="text-lg font-bold text-gray-900 mb-1">Cari Booking Anda</h2>
                <p class="text-xs text-gray-500 mb-5">Masukkan Kode Booking dan Nomor WhatsApp atau Email yang digunakan saat memesan.</p>

                @if (session('error'))
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('booking.lookup.search') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Kode Booking</label>
                            <input type="text" name="booking_code" value="{{ old('booking_code') }}" required
                                placeholder="Contoh: ALN-X7K9P2"
                                class="w-full rounded-xl border-gray-300 text-sm uppercase focus:border-red-500 focus:ring-red-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">No. WhatsApp / Email</label>
                            <input type="text" name="contact" value="{{ old('contact') }}" required
                                placeholder="081234567890 atau nama@email.com"
                                class="w-full rounded-xl border-gray-300 text-sm focus:border-red-500 focus:ring-red-500">
                        </div>
                    </div>
                    <button type="submit"
                        class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3.5 rounded-xl transition">
                        Cek Booking Sekarang
                    </button>
                </form>
            </div>

            {{-- Riwayat Otomatis di Perangkat Ini --}}
            <div x-data="recentBookingsList()" x-init="loadRecent()" x-show="items.length > 0" x-cloak
                class="bg-white rounded-3xl shadow-md border border-gray-100 p-6 sm:p-8">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Booking Terakhir di Perangkat Ini</h2>
                        <p class="text-xs text-gray-500">Tersimpan otomatis di browser Anda untuk akses instan.</p>
                    </div>
                </div>

                <div class="divide-y divide-gray-100">
                    <template x-for="item in items" :key="item.booking_code">
                        <div class="py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-gray-900 text-sm" x-text="item.booking_code"></span>
                                    <span x-show="item.status === 'paid' && item.remaining_balance === 0"
                                        class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-green-50 text-green-700 border border-green-200">Lunas</span>
                                    <span x-show="item.status === 'paid' && item.remaining_balance > 0"
                                        class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-200">DP</span>
                                    <span x-show="item.status === 'unpaid'"
                                        class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-yellow-50 text-yellow-700 border border-yellow-200">Menunggu</span>
                                    <span x-show="item.status === 'expired' || item.status === 'cancelled'"
                                        class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-red-50 text-red-700 border border-red-200">Batal</span>
                                </div>
                                <p class="text-sm font-semibold text-gray-700 mt-0.5" x-text="item.package_name"></p>
                                <p class="text-xs text-gray-500" x-text="item.date_wib + ' • ' + item.time_wib"></p>
                            </div>
                            <div class="flex items-center gap-2">
                                <a x-show="item.status === 'unpaid'" :href="item.status_url"
                                    class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-xs font-bold rounded-lg transition">
                                    Konfirmasi WA
                                </a>
                                <a :href="item.status_url"
                                    class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs font-bold rounded-lg transition">
                                    Detail
                                </a>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <script>
        function recentBookingsList() {
            return {
                items: [],
                loadRecent() {
                    let stored = [];
                    try {
                        stored = JSON.parse(localStorage.getItem('alineas_recent_bookings') || '[]');
                    } catch (e) {
                        stored = [];
                    }
                    if (!stored.length) return;

                    fetch('{{ route('api.recent_bookings') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ items: stored })
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (Array.isArray(data)) {
                            this.items = data;
                        }
                    })
                    .catch(() => {});
                }
            };
        }
    </script>
</x-frontend-layout>
