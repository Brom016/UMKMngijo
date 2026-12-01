<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Support\ImageUploader;
use App\Support\Slugger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.kategori.index', [
            'categories' => Category::withCount(['umkms', 'products'])->withTrashed()->orderBy('name')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.kategori.form', ['category' => new Category()]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $data = $this->validated($request);
        $category = Category::create($data);

        ActivityLog::record('category.created', $category, ['name' => $category->name]);

        return redirect()->route('admin.kategori.index')->with('status', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('admin.kategori.form', ['category' => $category]);
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $this->validated($request);
        if (isset($data['image']) && $category->image) {
            ImageUploader::delete($category->image);
        }
        $category->update($data);

        ActivityLog::record('category.updated', $category, ['name' => $category->name]);

        return redirect()->route('admin.kategori.index')->with('status', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();
        ActivityLog::record('category.deleted', $category, ['name' => $category->name]);

        return back()->with('status', 'Kategori dihapus (soft delete).');
    }

    public function restore(int $id): RedirectResponse
    {
        $category = Category::withTrashed()->findOrFail($id);
        $category->restore();
        ActivityLog::record('category.restored', $category, ['name' => $category->name]);

        return back()->with('status', 'Kategori dipulihkan.');
    }

    private function validated(CategoryRequest $request): array
    {
        $data = $request->safe()->except(['image']);
        $data['slug'] = Slugger::unique(Category::class, $data['slug'] ?? $data['name'], $request->route('category')?->id);
        if ($request->hasFile('image')) {
            $data['image'] = ImageUploader::store($request->file('image'), 'kategori');
        }

        return $data;
    }
}
