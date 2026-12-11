<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class WhatsappBookingController extends Controller
{
    public function show(string $slug): View
    {
        $package = collect(config('booking_catalog'))->firstWhere('slug', $slug);
        abort_unless($package, 404);

        $packages = config('booking_catalog');

        return view('front.booking', compact('package', 'packages'));
    }

    public function send(Request $request): RedirectResponse
    {
        $package = collect(config('booking_catalog'))->firstWhere('slug', $request->input('package'));
        abort_unless($package, 422, 'Paket tidak tersedia.');
        $event = $package['at_venue'] ?? false;
        $data = $request->validate([
            'venue' => $event ? 'required|string|max:180' : 'exclude',
            'customer_name' => 'required|string|min:2|max:100',
            'customer_phone' => ['required', 'string', 'max:25', 'regex:/^\+?(?:[ ()\-]*[0-9]){8,15}$/D'],
            'customer_email' => 'nullable|email|max:150',
            'total_pax' => 'required|integer|min:1|max:100',
            'date' => 'required|date_format:Y-m-d|after_or_equal:'.now('Asia/Jakarta')->toDateString(),
            'time' => 'required|date_format:H:i',
            'notes' => 'nullable|string|max:500',
            'website' => 'prohibited',
        ]);

        $start = \Carbon\Carbon::createFromFormat('Y-m-d H:i', $data['date'].' '.$data['time'], 'Asia/Jakarta');
        if ($start->isPast()) {
            throw ValidationException::withMessages(['time' => 'Pilih waktu yang belum lewat.']);
        }

        $lines = [
            'Halo Admin Alineas Studio, saya ingin mengajukan booking.',
            '',
            '*Nama pemesan:* '.trim($data['customer_name']),
            '*Nomor Telepon/WhatsApp:* '.trim($data['customer_phone']),
        ];
        if (! empty($data['customer_email'])) {
            $lines[] = '*Email:* '.trim($data['customer_email']);
        }
        array_push($lines,
            '*Paket:* '.$package['name'],
            '*Jumlah orang:* '.$data['total_pax'],
            '*Tanggal:* '.$start->locale('id')->isoFormat('dddd, D MMMM Y'),
            '*Jam foto:* '.$start->format('H:i').' WIB'
        );
        if ($event) {
            $lines[] = '*'.($package['venue_label'] ?? 'Lokasi').':* '.trim($data['venue']);
        }
        if (! empty($data['notes'])) {
            $lines[] = '*Catatan:* '.trim($data['notes']);
        }
        array_push($lines, '', 'Mohon konfirmasi ketersediaan jadwal dan harga paketnya. Terima kasih!');
        $message = implode("\n", $lines);

        $url = 'https://wa.me/'.config('services.studio.whatsapp').'?text='.rawurlencode($message);

        return redirect()->away($url, 303);
    }
}
