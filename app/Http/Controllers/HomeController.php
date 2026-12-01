<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Umkm;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('public.home', [
            'heroTitle' => Setting::get('hero_title'),
            'heroDescription' => Setting::get('hero_description'),
            'categories' => Category::withCount(['umkms' => fn ($q) => $q->published()])
                ->orderBy('name')->get(),
            'featured' => Umkm::published()->with('category')->latest()->take(6)->get(),
            'latestProducts' => Product::published()->with('umkm')->latest()->take(8)->get(),
        ]);
    }

    public function about(): View
    {
        return view('public.about');
    }

    public function contact(): View
    {
        return view('public.contact');
    }
}
