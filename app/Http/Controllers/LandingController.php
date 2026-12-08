<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Package;

class LandingController extends Controller
{
    public function index()
    {
        $packages = Package::where('is_active', true)->orderBy('price')->get();

        return view('welcome', compact('packages'));
    }

    public function pricelist()
    {
        $packages = Package::where('is_active', true)->orderBy('price')->get();
        
        return view('pricelist', compact('packages'));
    }

    public function show(Package $package)
    {
        $latestPhotos = $package->galleries()->latest()->take(4)->get();

        return view('package-detail', compact('package', 'latestPhotos'));
    }

    public function gallery()
    {
        $packages = Package::withCount('galleries')->get()->filter(
            fn (Package $package) => $package->galleries_count || ($package->is_active && $package->portfolio_image_url)
        );
        $portfolioPackages = $packages->where('galleries_count', 0);
        $galleries = Gallery::with('package')->latest()->get();

        return view('gallery', compact('packages', 'galleries', 'portfolioPackages'));
    }
}
