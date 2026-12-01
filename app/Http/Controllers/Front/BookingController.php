<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingLock;
use App\Models\Package;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;

class BookingController extends Controller
{
    protected $bookingService;

    // Inject BookingService melalui Constructor
    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function show(Package $package)
    {
        return view('front.booking', compact('package'));
    }

    public function checkSlots(Request $request, Package $package)
    {
        if (!$request->has('date')) return response()->json([]);

        $slots = $this->bookingService->getAvailableSlots(
            $request->input('date'), 
            $package->id, 
            $package->duration_minutes
        );

        return response()->json($slots);
    }

    public function checkCalendar(Request $request, Package $package)
    {
        $year = $request->input('year');
        $month = $request->input('month') + 1; 

        $calendarData = $this->bookingService->getCalendarMonthStatus(
            $year, 
            $month, 
            $package->duration_minutes
        );

        return response()->json($calendarData);
    }

    public function store(Request $request)
    {
        // Honeypot anti-bot
        if ($request->filled('website')) {
            return back()->with('error', 'Permintaan tidak valid.');
        }

        $request->validate([
            'package_id' => 'required|exists:packages,id',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|date_format:H:i',
            'total_pax' => 'required|integer|min:1|max:50',
            'customer_name' => 'required|string|min:2|max:100',
            'customer_phone' => ['required', 'string', 'min:8', 'max:25', 'regex:/^[0-9+\-\s()]+$/'],
            'customer_email' => 'required|email|max:150',
        ], [
            'customer_name.required' => 'Nama lengkap wajib diisi.',
            'customer_phone.required' => 'Nomor WhatsApp wajib diisi.',
            'customer_phone.regex' => 'Format nomor WhatsApp tidak valid.',
            'customer_email.required' => 'Email wajib diisi untuk pengiriman invoice.',
            'customer_email.email' => 'Format email tidak valid.',
        ]);

        $package = Package::findOrFail($request->package_id);
        $customerName = trim($request->customer_name);
        $customerPhone = preg_replace('/\s+/', '', trim($request->customer_phone));
        $customerEmail = strtolower(trim($request->customer_email));

        // LOGIKA PERHITUNGAN HARGA DINAMIS
        $extraPax = max(0, $request->total_pax - $package->max_pax);
        $extraFee = $extraPax * $package->extra_price_per_pax;
        $totalPrice = $package->price + $extraFee;

        $dpAmount = 50000;

        // Jika kebetulan harga paket di bawah 50rb, DP disamakan dengan harga paket
        if ($package->price < $dpAmount) {
            $dpAmount = $package->price;
        }

        $remainingBalance = $totalPrice - $dpAmount;

        $startTime = Carbon::createFromFormat('Y-m-d H:i', "{$request->date} {$request->time}", 'Asia/Jakarta');
        $endTime = $startTime->copy()->addMinutes($package->duration_minutes);

        $startUtc = $startTime->copy()->setTimezone('UTC');
        $endUtc = $endTime->copy()->setTimezone('UTC');

        // Atomic check & create untuk mencegah race-condition double booking
        $booking = DB::transaction(function () use ($startUtc, $endUtc, $package, $request, $customerName, $customerEmail, $customerPhone, $totalPrice, $dpAmount, $remainingBalance) {
            $conflict = Booking::where(function ($query) {
                    $query->where('status', 'paid')
                          ->orWhere(function ($q) {
                              $q->where('status', 'unpaid')
                                ->where('created_at', '>=', now()->subMinutes(15));
                          });
                })
                ->where('start_time', '<', $endUtc)
                ->where('end_time', '>', $startUtc)
                ->lockForUpdate()
                ->exists();

            if ($conflict) {
                return null;
            }

            return Booking::create([
                'booking_code' => 'ALN-' . strtoupper(Str::random(6)),
                'access_token' => Str::random(40),
                'user_id' => Auth::id(),
                'customer_name' => $customerName,
                'customer_email' => $customerEmail,
                'customer_phone' => $customerPhone,
                'package_id' => $package->id,
                'total_pax' => $request->total_pax,
                'start_time' => $startUtc,
                'end_time' => $endUtc,
                'total_price' => $totalPrice,
                'dp_amount' => $dpAmount,
                'remaining_balance' => $remainingBalance,
                'status' => 'unpaid',
            ]);
        });

        if (!$booking) {
            return back()->with('error', 'Maaf, slot waktu ini SUDAH TERISI. Silakan pilih jam lain.');
        }

        // Hapus Kuncian
        $slotsNeeded = max(1, ceil($package->duration_minutes / 30));
        $timesToDelete = [];
        $timeCursor = \Carbon\Carbon::parse($request->time);

        for ($i = 0; $i < $slotsNeeded; $i++) {
            $timesToDelete[] = $timeCursor->copy()->addMinutes($i * 30)->format('H:i');
        }

        \App\Models\BookingLock::where('date', $request->date)
            ->whereIn('time', $timesToDelete)
            ->delete();

        // Setup Midtrans
        Config::$serverKey = config('services.midtrans.server_key') ?? env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = config('services.midtrans.is_production') ?? env('MIDTRANS_IS_PRODUCTION', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $midtransParams = [
            'transaction_details' => [
                'order_id' => $booking->booking_code,
                'gross_amount' => $dpAmount,
            ],
            'customer_details' => [
                'first_name' => $customerName,
                'email' => $customerEmail,
                'phone' => $customerPhone,
            ],
            'item_details' => [
                [
                    'id' => 'DP-' . $package->id,
                    'price' => (int) $dpAmount,
                    'quantity' => 1,
                    'name' => 'DP Booking - ' . $package->name,
                ]
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($midtransParams);
            $booking->update(['snap_token' => $snapToken]);
            return redirect()->route('booking.payment', $booking->access_token);
        } catch (\Exception $e) {
            $booking->delete();
            return back()->with('error', 'Gagal payment gateway: ' . $e->getMessage());
        }
    }

    public function lockSlot(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'package_id' => 'required',
            'date' => 'required',
            'time' => 'required',
            'session_id' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'failed', 'message' => 'Validasi Gagal'], 422);
        }

        $packageId = $request->input('package_id');
        $date = $request->input('date');
        $time = $request->input('time');
        $sessionId = $request->input('session_id');
        $userId = Auth::id();

        $package = Package::find($packageId);
        $slotsNeeded = max(1, ceil($package->duration_minutes / 30));
        $timesToLock = [];
        $startTime = Carbon::createFromFormat('H:i', $time);

        for ($i = 0; $i < $slotsNeeded; $i++) {
            $timesToLock[] = $startTime->copy()->addMinutes($i * 30)->format('H:i');
        }

        $broadcastData = DB::transaction(function() use ($userId, $sessionId, $package, $timesToLock, $date) {
            $unlockedSlots = [];
            $lockedSlots = [];

            $existingLocks = BookingLock::where('date', $date)->whereIn('time', $timesToLock)->get();
            foreach ($existingLocks as $lock) {
                $isOwnLock = ($userId && $lock->user_id == $userId) || ($lock->session_id == $sessionId);
                if (!$isOwnLock && $lock->expires_at > now()) {
                    response()->json(['status' => 'failed', 'message' => 'Slot beririsan sudah diambil'], 409)->send();
                    exit; 
                }
            }

            $oldLocksQuery = BookingLock::where('session_id', $sessionId)
                ->where(function($query) use ($date, $timesToLock) {
                    $query->where('date', '!=', $date)
                        ->orWhereNotIn('time', $timesToLock);
                });

            $oldLocks = $oldLocksQuery->get();

            foreach ($oldLocks as $lock) {
                $unlockedSlots[] = [
                    'package_id' => $lock->package_id,
                    'date' => Carbon::parse($lock->date)->format('Y-m-d'),
                    'time' => $lock->time,
                    'session_id' => $sessionId,
                    'userId' => $sessionId 
                ];
            }

            $oldLocksQuery->delete();

            BookingLock::where('session_id', $sessionId)
                ->where('date', $date)
                ->whereIn('time', $timesToLock)
                ->delete();

            foreach ($timesToLock as $timeBlock) {
                BookingLock::create([
                    'package_id' => $package->id,
                    'date' => $date,
                    'time' => $timeBlock,
                    'user_id' => $userId,
                    'session_id' => $sessionId,
                    'expires_at' => now()->addMinutes(5),
                ]);
                
                $lockedSlots[] = [
                    'package_id' => $package->id,
                    'date' => $date,
                    'time' => $timeBlock,
                    'session_id' => $sessionId,
                    'userId' => $sessionId 
                ];
            }

            return ['unlocked' => $unlockedSlots, 'locked' => $lockedSlots];
        });

        foreach ($broadcastData['unlocked'] as $u) {
            broadcast(new \App\Events\SlotUnlocked($u['package_id'], $u['date'], $u['time'], $u['session_id']));
        }

        foreach ($broadcastData['locked'] as $l) {
            broadcast(new \App\Events\SlotLocked($l['package_id'], $l['date'], $l['time'], $l['session_id']));
        }

        return response()->json(['status' => 'success']);
    }

    public function unlockAll(Request $request)
    {
        $sessionId = $request->input('session_id');
        $userId = Auth::id();
        
        $query = BookingLock::query();
        
        if ($userId) {
            $query->where('user_id', $userId);
        } else if ($sessionId) {
            $query->where('session_id', $sessionId);
        } else {
            return response()->json(['status' => 'no_session_provided']);
        }
        
        $locks = $query->get();
        
        foreach($locks as $lock) {
            broadcast(new \App\Events\SlotUnlocked($lock->package_id, $lock->date, $lock->time, $lock->session_id));
            $lock->delete();
        }
        
        return response()->json(['status' => 'cleared']);
    }

    public function getActiveLocks($packageId, Request $request)
    {
        // 1. Ambil data lock biasa yang sudah expired
        $expiredLocks = BookingLock::where('expires_at', '<', now())->get();

        // PENTING: Siarkan (Broadcast) ke WebSocket sebelum dihapus agar layar pelanggan lain kembali normal (terbuka)
        foreach ($expiredLocks as $lock) {
            broadcast(new \App\Events\SlotUnlocked($lock->package_id, $lock->date, $lock->time, $lock->session_id));
            $lock->delete();
        }

        // 2. Ambil lock dari user yang sedang milih-milih jam (Kuning Biasa)
        $locks = BookingLock::where('date', $request->date)
            ->where('expires_at', '>', now())
            ->get(['time', 'user_id', 'session_id'])
            ->toArray();

        // 3. Ambil booking UNPAID yang umurnya kurang dari 15 menit (Kuning Menunggu Pembayaran)
        $timezone = 'Asia/Jakarta';
        $startOfDay = \Carbon\Carbon::createFromFormat('Y-m-d', $request->date, $timezone)->startOfDay()->setTimezone('UTC');
        $endOfDay = \Carbon\Carbon::createFromFormat('Y-m-d', $request->date, $timezone)->endOfDay()->setTimezone('UTC');

        $unpaidBookings = Booking::where('status', 'unpaid')
            ->whereBetween('start_time', [$startOfDay, $endOfDay])
            ->where('created_at', '>=', now()->subMinutes(15)) // WAKTU TUNGGU MIDTRANS: 15 Menit
            ->get();

        foreach ($unpaidBookings as $ub) {
            $package = Package::find($ub->package_id);
            $duration = $package ? $package->duration_minutes : 30;
            $slotsNeeded = max(1, ceil($duration / 30));
            
            $slotTime = \Carbon\Carbon::parse($ub->start_time)->setTimezone($timezone);
            for ($i = 0; $i < $slotsNeeded; $i++) {
                $locks[] = [
                    'time' => $slotTime->copy()->addMinutes($i * 30)->format('H:i'),
                    'user_id' => $ub->user_id,
                    'session_id' => 'booking_pending_' . $ub->id // ID palsu agar terbaca sebagai orang lain
                ];
            }
        }

        return response()->json($locks);
    }

    public function payment(Booking $booking)
    {
        if ($booking->status === 'paid') {
            return redirect()->route('booking.status', $booking->access_token);
        }

        $booking->load('package');
        return view('front.payment', compact('booking'));
    }

    public function status(Booking $booking)
    {
        $booking->load('package');
        return view('front.status', compact('booking'));
    }

    public function lookup()
    {
        return view('front.lookup');
    }

    public function lookupSearch(Request $request)
    {
        $request->validate([
            'booking_code' => 'required|string|max:30',
            'contact' => 'required|string|max:150',
        ], [
            'booking_code.required' => 'Kode booking wajib diisi.',
            'contact.required' => 'Nomor WhatsApp atau Email wajib diisi.',
        ]);

        $code = strtoupper(trim($request->booking_code));
        $contact = trim($request->contact);
        $contactLower = strtolower($contact);
        $contactDigits = preg_replace('/\D/', '', $contact);

        $booking = Booking::with('user')
            ->where('booking_code', $code)
            ->first();

        if (!$booking) {
            return back()->withInput()->with('error', 'Booking tidak ditemukan. Periksa kembali Kode Booking Anda.');
        }

        // Verifikasi 2-faktor: cocokkan No. HP/WA atau Email
        $bookingEmail = strtolower((string) ($booking->display_email ?? ''));
        $bookingPhoneDigits = preg_replace('/\D/', '', (string) ($booking->display_phone ?? ''));

        $emailMatch = $bookingEmail !== '' && $bookingEmail === $contactLower;
        $phoneMatch = $contactDigits !== '' && $bookingPhoneDigits !== '' && $bookingPhoneDigits === $contactDigits;

        if (!$emailMatch && !$phoneMatch) {
            return back()->withInput()->with('error', 'No. WhatsApp atau Email tidak cocok dengan Kode Booking tersebut.');
        }

        if (!$booking->access_token) {
            $booking->update(['access_token' => Str::random(40)]);
        }

        return redirect()->route('booking.status', $booking->access_token);
    }

    public function recentBookings(Request $request)
    {
        $items = $request->input('items', []);
        if (!is_array($items) || empty($items)) {
            return response()->json([]);
        }

        $items = array_slice($items, 0, 10);
        $results = [];

        foreach ($items as $item) {
            $code = $item['code'] ?? null;
            $token = $item['token'] ?? null;
            if (!$code || !$token) {
                continue;
            }

            $booking = Booking::with('package')
                ->where('booking_code', $code)
                ->where('access_token', $token)
                ->first();

            if ($booking) {
                $isExpired = $booking->status === 'unpaid' && now()->diffInMinutes($booking->created_at) > 15;
                $results[] = [
                    'booking_code' => $booking->booking_code,
                    'access_token' => $booking->access_token,
                    'package_name' => $booking->package->name ?? 'Paket Foto',
                    'date_wib' => $booking->start_time->timezone('Asia/Jakarta')->locale('id')->isoFormat('dddd, D MMM Y'),
                    'time_wib' => $booking->start_time_wib . ' - ' . $booking->end_time_wib . ' WIB',
                    'status' => $isExpired ? 'expired' : $booking->status,
                    'remaining_balance' => $booking->remaining_balance,
                    'dp_amount' => $booking->dp_amount,
                    'payment_url' => route('booking.payment', $booking->access_token),
                    'status_url' => route('booking.status', $booking->access_token),
                ];
            }
        }

        return response()->json($results);
    }
}