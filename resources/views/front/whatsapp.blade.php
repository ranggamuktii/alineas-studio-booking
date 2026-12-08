<x-frontend-layout>
    <x-slot name="title">Kirim Booking | Alineas Studio</x-slot>
    <main class="studio-page">
        <div class="studio-wrap studio-confirm">
            <div class="studio-confirm-card">
                <span class="studio-confirm-icon">✓</span>
                <p class="studio-eyebrow">SATU LANGKAH LAGI</p>
                <h1>Siap dikirim<br>ke admin<span>.</span></h1>
                <p>Detail bookingmu sudah rapi. Buka WhatsApp lalu tekan Kirim agar admin bisa mengonfirmasi jadwal dan harga.</p>
                <a href="{{ $whatsappUrl }}" class="studio-button studio-confirm-button">Buka WhatsApp admin <span aria-hidden="true">↗</span></a>
                <details><summary>Lihat pesan yang akan dikirim</summary><pre>{{ $message }}</pre></details>
                <a href="{{ route('booking.start') }}#packages" class="studio-back">← Pilih sesi lain</a>
            </div>
        </div>
    </main>
</x-frontend-layout>
