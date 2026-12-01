<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Umkm;
use App\Support\ImageUploader;
use App\Support\Slugger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with(['umkm', 'category'])
            ->withTrashed()
            ->when($request->string('q')->trim()->value(), fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->when($request->integer('kategori'), fn ($q, $id) => $q->where('category_id', $id))
            ->when($request->integer('umkm'), fn ($q, $id) => $q->where('umkm_id', $id))
            ->when($status = $request->input('status'), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.produk.index', [
            'products' => $products,
            'umkms' => Umkm::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
            'filters' => $request->only(['q', 'kategori', 'umkm', 'status']),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Product());
    }

    public function edit(Product $product): View
    {
        return $this->form($product->load('images'));
    }

    private function form(Product $product): View
    {
        return view('admin.produk.form', [
            'product' => $product,
            'umkms' => Umkm::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $this->validated($request, null);
        if ($request->hasFile('image')) {
            $data['image'] = ImageUploader::store($request->file('image'), 'produk');
        }
        $product = Product::create($data);
        $this->syncGallery($request, $product);

        ActivityLog::record('product.created', $product, ['name' => $product->name]);

        return redirect()->route('admin.produk.index')->with('status', 'Produk berhasil ditambahkan.');
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request, $product);
        if ($request->hasFile('image')) {
            ImageUploader::delete($product->image);
            $data['image'] = ImageUploader::store($request->file('image'), 'produk');
        }
        $product->update($data);
        $this->syncGallery($request, $product);

        ActivityLog::record('product.updated', $product, ['name' => $product->name]);

        return redirect()->route('admin.produk.index')->with('status', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();
        ActivityLog::record('product.deleted', $product, ['name' => $product->name]);

        return back()->with('status', 'Produk dipindahkan ke sampah (soft delete).');
    }

    public function restore(int $id): RedirectResponse
    {
        $product = Product::withTrashed()->findOrFail($id);
        $product->restore();
        ActivityLog::record('product.restored', $product, ['name' => $product->name]);

        return back()->with('status', 'Produk dipulihkan.');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        $product = Product::withTrashed()->with('images')->findOrFail($id);
        ImageUploader::delete($product->image);
        $product->images->each(fn ($img) => ImageUploader::delete($img->path));
        $product->forceDelete();
        ActivityLog::record('product.force_deleted');

        return back()->with('status', 'Produk dihapus permanen.');
    }

    private function validated(ProductRequest $request, ?Product $existing): array
    {
        $data = $request->safe()->except(['image', 'gallery', 'remove_gallery']);
        $data['slug'] = Slugger::unique(Product::class, $data['slug'] ?? $data['name'], $existing?->id);
        if ($request->hasFile('image')) {
            if ($existing?->image) {
                ImageUploader::delete($existing->image);
            }
            $data['image'] = ImageUploader::store($request->file('image'), 'produk');
        }

        return $data;
    }

    private function syncGallery(ProductRequest $request, Product $product): void
    {
        // hapus gambar galeri yang ditandai
        $removeIds = $request->input('remove_gallery', []);
        if ($removeIds) {
            ProductImage::where('product_id', $product->id)->whereIn('id', $removeIds)
                ->get()->each(function ($img) {
                    ImageUploader::delete($img->path);
                    $img->delete();
                });
        }

        foreach ($request->file('gallery', []) as $file) {
            if ($file === null) {
                continue;
            }
            $product->images()->create([
                'path' => ImageUploader::store($file, 'produk/galeri'),
                'sort_order' => (int) $product->images()->max('sort_order') + 1,
            ]);
        }
    }
}
