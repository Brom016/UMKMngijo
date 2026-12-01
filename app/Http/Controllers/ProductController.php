<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::published()
            ->with(['umkm', 'category'])
            ->when($request->string('q')->trim()->value(), fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->when($request->integer('kategori'), fn ($q, $id) => $q->where('category_id', $id))
            ->when($request->integer('umkm'), fn ($q, $id) => $q->where('umkm_id', $id))
            ->when($request->input('sort') === 'harga', fn ($q) => $q->orderBy('price'), fn ($q) => $q->latest())
            ->paginate(12)
            ->withQueryString();

        return view('public.produk.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
            'umkms' => Umkm::published()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->status === 'published', 404);

        return view('public.produk.show', [
            'product' => $product->load(['umkm', 'category', 'images']),
        ]);
    }
}
