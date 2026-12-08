<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WhatsappBookingController extends Controller
{
    public function show(string $slug): View
    {
        $package = collect(config('booking_catalog'))->firstWhere('slug', $slug);
        abort_unless($package, 404);

        return view('front.booking', compact('package'));
    }

    public function send(Request $request): View
    {
        $data = $request->validate([
            'package' => 'required|string',
            'customer_name' => 'required|string|min:2|max:100',
            'customer_phone' => ['required', 'string', 'max:25', 'regex:/^\+?(?:[ ()\-]*[0-9]){8,15}$/D'],
            'customer_email' => 'nullable|email|max:150',
            'total_pax' => 'required|integer|between:1,50',
            'date' => 'required|date_format:Y-m-d|after_or_equal:'.now('Asia/Jakarta')->toDateString(),
            'time' => 'required|date_format:H:i',
            'notes' => 'nullable|string|max:500',
            'website' => 'prohibited',
        ]);

        $package = collect(config('booking_catalog'))->firstWhere('slug', $data['package']);
        if (! $package) {
            abort(422, 'Paket tidak tersedia.');
        }

        $start = \Carbon\Carbon::createFromFormat('Y-m-d H:i', $data['date'].' '.$data['time'], 'Asia/Jakarta');
        $end = $start->copy()->addMinutes($package['duration_minutes']);
        if ($start->lt(now('Asia/Jakarta')) || $start->format('H:i') < '11:00' || $end->format('H:i') > '18:00') {
            abort(422, 'Jam harus sesuai jam operasional studio.');
        }

        $lines = [
            'Halo Admin Alineas Studio, saya ingin mengajukan booking.',
            '',
            '*Nama:* '.trim($data['customer_name']),
            '*Nomor Telepon/WhatsApp:* '.trim($data['customer_phone']),
        ];
        if (! empty($data['customer_email'])) {
            $lines[] = '*Email:* '.trim($data['customer_email']);
        }
        array_push($lines,
            '*Paket:* '.$package['name'],
            '*Jumlah orang:* '.$data['total_pax'],
            '*Tanggal:* '.$start->locale('id')->isoFormat('dddd, D MMMM Y'),
            '*Jam:* '.$start->format('H:i').' - '.$end->format('H:i').' WIB'
        );
        if (! empty($data['notes'])) {
            $lines[] = '*Catatan:* '.trim($data['notes']);
        }
        array_push($lines, '', 'Mohon konfirmasi ketersediaan jadwal dan harga paketnya. Terima kasih!');
        $message = implode("\n", $lines);

        return view('front.whatsapp', [
            'message' => $message,
            'whatsappUrl' => 'https://wa.me/'.config('services.studio.whatsapp').'?text='.rawurlencode($message),
        ]);
    }
}
