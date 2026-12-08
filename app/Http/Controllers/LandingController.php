<?php

namespace App\Http\Controllers;

class LandingController extends Controller
{
    public function index()
    {
        return view('welcome', ['packages' => config('booking_catalog')]);
    }

    public function pricelist()
    {
        return view('pricelist', ['packages' => config('booking_catalog')]);
    }

    public function gallery()
    {
        return view('gallery', ['packages' => config('booking_catalog')]);
    }
}
