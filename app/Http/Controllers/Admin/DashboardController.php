<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Product;
use App\Models\Umkm;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'umkm' => Umkm::count(),
                'umkm_published' => Umkm::where('status', 'published')->count(),
                'umkm_draft' => Umkm::where('status', 'draft')->count(),
                'products' => Product::count(),
                'products_published' => Product::where('status', 'published')->count(),
                'products_draft' => Product::where('status', 'draft')->count(),
                'categories' => Category::count(),
            ],
            'recentLogs' => ActivityLog::with('user')->latest()->take(10)->get(),
        ]);
    }
}
