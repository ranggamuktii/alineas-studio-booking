<?php

use App\Models\Booking;
use App\Models\Package;

beforeEach(function () {
    $this->package = Package::create([
        'name' => 'Potret studio', 'slug' => 'potret', 'benefit' => 'Sesi potret',
        'price' => 120000, 'duration_minutes' => 60, 'max_pax' => 2,
        'extra_price_per_pax' => 15000, 'is_active' => true,
    ]);
    $this->details = [
        'package_id' => $this->package->id,
        'date' => now('Asia/Jakarta')->addDay()->toDateString(), 'time' => '17:00',
        'total_pax' => 3, 'customer_name' => 'Ayu & Dita', 'customer_phone' => '+62 812-3456-7890',
        'session_id' => 'guest-one',
    ];
});

it('takes a guest from either public entry through the last available hour to a formatted admin WhatsApp draft', function () {
    config(['services.studio.whatsapp' => '6281234567890']);
    foreach (['/', '/booking'] as $entry) {
        $this->get($entry)->assertOk()->assertSee(route('front.booking', 'potret'));
    }
    $this->get(route('front.booking', 'potret'))->assertOk()->assertSee('Nomor WhatsApp');
    $this->postJson(route('api.lock_slot'), $this->details)->assertOk();
    $response = $this->post(route('booking.store'), $this->details)->assertSessionHasNoErrors();

    $booking = Booking::sole();
    expect($booking->user_id)->toBeNull()
        ->and($booking->customer_email)->toBeNull()
        ->and($booking->total_price)->toBe(135000)
        ->and($booking->dp_amount)->toBe(50000);
    $status = route('booking.status', $booking->access_token);
    $response->assertRedirect($status);
    $this->get($status)->assertOk()->assertSee($booking->whatsapp_confirm_url);
    expect($booking->whatsapp_confirm_url)->toStartWith('https://wa.me/6281234567890?text=');
    parse_str(parse_url($booking->whatsapp_confirm_url, PHP_URL_QUERY), $query);
    expect($query['text'])->toContain('Ayu & Dita', '+62812-3456-7890', 'Potret studio', '17:00 - 18:00 WIB', 'Rp 135.000', $booking->booking_code);
    $this->travel(16)->minutes();
    $this->get($status)->assertDontSee($booking->whatsapp_confirm_url);
});

it('keeps a reserved slot for its guest and preserves the other guest’s form values', function () {
    $this->postJson(route('api.lock_slot'), $this->details)->assertOk();
    $other = array_merge($this->details, ['session_id' => 'guest-two']);
    $this->postJson(route('api.lock_slot'), $other)->assertConflict();
    $this->post(route('booking.store'), $other)->assertSessionHas('error')->assertSessionHasInput('customer_name', 'Ayu & Dita');
    expect(Booking::count())->toBe(0);
    $this->post(route('booking.store'), $this->details)->assertSessionHasNoErrors();
    expect(Booking::count())->toBe(1);
});

it('declines invalid guest contacts, times outside opening hours and inactive packages', function () {
    $this->post(route('booking.store'), array_merge($this->details, ['customer_phone' => '++++++++++']))->assertSessionHasErrors('customer_phone');
    $this->post(route('booking.store'), array_merge($this->details, ['time' => '18:00']))->assertSessionHas('error');
    $this->package->update(['is_active' => false]);
    $this->get(route('front.booking', 'potret'))->assertNotFound();
    $this->post(route('booking.store'), $this->details)->assertSessionHasErrors('package_id');
    expect(Booking::count())->toBe(0);
});
