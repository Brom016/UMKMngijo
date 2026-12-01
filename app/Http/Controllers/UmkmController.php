<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UmkmController extends Controller
{
    public function index(Request $request): View
    {
        $umkms = Umkm::published()
            ->with('category')
            ->when($request->string('q')->trim()->value(), fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->when($request->integer('kategori'), fn ($q, $id) => $q->where('category_id', $id))
            ->when($request->input('sort') === 'nama', fn ($q) => $q->orderBy('name'), fn ($q) => $q->latest())
            ->paginate(12)
            ->withQueryString();

        return view('public.umkm.index', [
            'umkms' => $umkms,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function show(Umkm $umkm): View
    {
        abort_unless($umkm->status === 'published', 404);

        return view('public.umkm.show', [
            'umkm' => $umkm->load(['category', 'products' => fn ($q) => $q->published()]),
        ]);
    }
}
