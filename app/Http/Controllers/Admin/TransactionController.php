<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Events\BookingPaid;
use App\Models\StudioSchedule;
use App\Services\BookingService;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        // 1. Buat dasar query (mengambil relasi user dan package agar efisien)
        $query = Booking::with(['user', 'package'])->latest();

        // 2. Cek apakah ada parameter pencarian (search) dari input form admin
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            
            $query->where(function($q) use ($search) {
                // Cari berdasarkan Kode Booking, Nama/HP Tamu, atau Nama User
                $q->where('booking_code', 'like', '%' . $search . '%')
                  ->orWhere('customer_name', 'like', '%' . $search . '%')
                  ->orWhere('customer_phone', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        // 3. Eksekusi query dengan pagination (10 data per halaman)
        // Gunakan $bookings (bukan get()) agar fungsi pagination bekerja di Blade
        $bookings = $query->paginate(10);

        // Jika pencarian dilakukan tapi hasilnya kosong, kita bisa memberitahu admin
        // (Ini akan ditangani di file Blade bagian @empty)
        
        return view('admin.transactions.index', compact('bookings'));
    }

    // Fitur Approve Manual (Opsional, jika user bayar cash di lokasi)
    public function approve(Booking $booking)
    {
        $booking->update(['status' => 'paid']);
        return back()->with('success', 'Booking berhasil disetujui!');
    }

    // Fitur Cancel Manual
    public function destroy(Booking $booking)
    {
        $booking->delete();
        return back()->with('success', 'Booking berhasil dihapus!');
    }

    public function complete($id)
    {
        $booking = Booking::findOrFail($id);

        // Ubah sisa tagihan menjadi 0
        $booking->update([
            'remaining_balance' => 0
        ]);

        return back()->with('success', 'Pelunasan berhasil dikonfirmasi. Status sekarang sepenuhnya LUNAS.');
    }

    public function updateDrive(Request $request, $id)
    {
        $request->validate([
            'google_drive_link' => 'required|url' // Wajib diisi dan harus format URL/Link
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update([
            'google_drive_link' => $request->google_drive_link
        ]);

        return back()->with('success', 'Link Google Drive berhasil disimpan!');
    }

    // --- FUNGSI RESCHEDULE ---
    public function reschedule(Request $request, $id)
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|date_format:H:i',
        ]);

        $booking = Booking::findOrFail($id);
        $package = $booking->package;

        // 🔥 CEK JADWAL STUDIO
        $schedule = StudioSchedule::where('date', $request->date)->first();

        if ($schedule && $schedule->is_closed) {
            return back()->with('error', 'Studio tutup di tanggal ini.');
        }

        // default jam
        $open = '11:00';
        $close = '18:00';

        // jika ada jam khusus
        if ($schedule && !$schedule->is_closed) {
            $open = Carbon::parse($schedule->open_time)->format('H:i');
            $close = Carbon::parse($schedule->close_time)->format('H:i');
        }

        // 🔥 CEK JAM DI LUAR OPERASIONAL
        if ($request->time < $open || $request->time >= $close) {
            return back()->with('error', 'Jam di luar operasional studio.');
        }

        // buat datetime
        $startTime = Carbon::createFromFormat('Y-m-d H:i', "{$request->date} {$request->time}", 'Asia/Jakarta');
        $endTime = $startTime->copy()->addMinutes($package->duration_minutes);

        // 🔥 CEK JANGAN LEWAT JAM TUTUP
        if ($endTime->format('H:i') > $close) {
            return back()->with('error', 'Jam selesai melebihi jam operasional.');
        }

        $startUtc = $startTime->copy()->setTimezone('UTC');
        $endUtc = $endTime->copy()->setTimezone('UTC');

        // 🔥 CEK BENTROK (SUDAH BAGUS PUNYA KAMU)
        $conflict = Booking::where('id', '!=', $booking->id)
            ->where(function($query) {
                $query->where('status', 'paid')
                    ->orWhere(function($q) {
                        $q->where('status', 'unpaid')
                            ->where('created_at', '>=', now()->subMinutes(15));
                    });
            })
            ->where('start_time', '<', $endUtc)
            ->where('end_time', '>', $startUtc)
            ->exists();

        if ($conflict) {
            return back()->with('error', 'Jadwal bentrok dengan booking lain.');
        }

        // simpan tanggal lama
        $oldDateWib = Carbon::parse($booking->start_time)->setTimezone('Asia/Jakarta')->format('Y-m-d');

        // update
        $booking->update([
            'start_time' => $startUtc,
            'end_time' => $endUtc,
        ]);

        // broadcast (punya kamu sudah bagus 🔥)
        broadcast(new BookingPaid($oldDateWib));

        $newDateWib = $startTime->format('Y-m-d');
        if ($oldDateWib !== $newDateWib) {
            broadcast(new BookingPaid($newDateWib));
        }

        return back()->with('success', 'Reschedule berhasil.');
    }

    public function getRescheduleSlots(Request $request, Booking $booking, BookingService $bookingService)
    {
        $date = $request->date;

        if (!$date) return response()->json([]);

        // ambil slot dari service (INI YANG KEREN 🔥)
        $slots = $bookingService->getAvailableSlots(
            $date,
            $booking->package_id,
            $booking->package->duration_minutes
        );

        return response()->json($slots);
    }
}