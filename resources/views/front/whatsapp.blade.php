<x-frontend-layout>
    <x-slot name="title">Kirim Permintaan Booking | Alineas Studio</x-slot>
    <main class="studio-page">
        <div class="studio-wrap studio-book">
            <div class="studio-panel max-w-2xl mx-auto">
                <h1 class="studio-title">Kirim ke admin</h1>
                <p class="studio-desc mt-3">Periksa pesan di bawah, lalu buka WhatsApp dan tekan Kirim. Admin akan mengonfirmasi jadwal serta harga.</p>
                <pre class="whitespace-pre-wrap break-words rounded-lg bg-gray-50 p-5 mt-5 font-sans text-sm text-gray-800">{{ $message }}</pre>
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="studio-button mt-5">Buka WhatsApp admin ↗</a>
                <p class="studio-desc mt-4"><a href="{{ route('booking.start') }}#packages" class="studio-textlink">Pilih paket lain</a></p>
            </div>
        </div>
    </main>
</x-frontend-layout>
