<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $hidden = ['access_token'];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'total_price' => 'integer',
        'dp_amount' => 'integer',
        'remaining_balance' => 'integer',
        'total_pax' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    // Menambahkan 'timezone' otomatis untuk start_time
    public function getStartTimeWibAttribute()
    {
        return \Carbon\Carbon::parse($this->start_time)
                ->setTimezone('Asia/Jakarta')
                ->format('H:i');
    }

    // Menambahkan 'timezone' otomatis untuk end_time
    public function getEndTimeWibAttribute()
    {
        return \Carbon\Carbon::parse($this->end_time)
                ->setTimezone('Asia/Jakarta')
                ->format('H:i');
    }

    // Menambahkan 'timezone' otomatis untuk tanggal jika diperlukan
    public function getDateWibAttribute()
    {
        return \Carbon\Carbon::parse($this->start_time)
                ->setTimezone('Asia/Jakarta')
                ->format('d M Y');
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->customer_name ?: ($this->user->name ?? 'Guest');
    }

    public function getDisplayEmailAttribute(): ?string
    {
        return $this->customer_email ?: ($this->user->email ?? null);
    }

    public function getDisplayPhoneAttribute(): string
    {
        return $this->customer_phone ?: ($this->user->phone ?? '-');
    }

    /**
     * Format pesan WhatsApp konfirmasi booking.
     * Silakan ubah teks/format di bawah ini sesuai kebutuhan Anda.
     */
    public function getWhatsappMessageAttribute(): string
    {
        $tanggal = \Carbon\Carbon::parse($this->start_time)
            ->setTimezone('Asia/Jakarta')
            ->locale('id')
            ->isoFormat('dddd, D MMMM Y');

        $jam = $this->start_time_wib . ' - ' . $this->end_time_wib . ' WIB';
        $paket = $this->package->name ?? '-';
        $total = 'Rp ' . number_format($this->total_price, 0, ',', '.');
        $dp = 'Rp ' . number_format($this->dp_amount, 0, ',', '.');

        return implode("\n", [
            "Halo Admin Alineas Studio, saya ingin mengonfirmasi booking sesi foto.",
            "",
            "*DATA PEMESAN*",
            "*Nama:* {$this->display_name}",
            "*Nomor Telepon/WhatsApp:* {$this->display_phone}",
            "",
            "*DETAIL BOOKING*",
            "*Kode Booking:* {$this->booking_code}",
            "*Paket:* {$paket}",
            "*Jumlah orang:* {$this->total_pax}",
            "*Tanggal:* {$tanggal}",
            "*Jam:* {$jam}",
            "*Total Harga:* {$total}",
            "*DP:* {$dp}",
            "",
            "Mohon info pembayaran DP-nya ya kak. Terima kasih!",
        ]);
    }

    /**
     * URL WhatsApp (wa.me) siap klik untuk konfirmasi booking.
     * Ganti nomor WA default di bawah jika perlu (format 628xxx tanpa tanda +).
     */
    public function getWhatsappConfirmUrlAttribute(): string
    {
        $waNumber = config('services.studio.whatsapp');
        return 'https://wa.me/' . $waNumber . '?text=' . rawurlencode($this->whatsapp_message);
    }
}
