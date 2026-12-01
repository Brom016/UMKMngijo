<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UmkmRequest;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Umkm;
use App\Support\ImageUploader;
use App\Support\Slugger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UmkmController extends Controller
{
    public function index(Request $request): View
    {
        $umkms = Umkm::with('category')
            ->withTrashed() // tampilkan yang soft-deleted, bisa dipulihkan
            ->when($request->string('q')->trim()->value(), fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->when($request->integer('kategori'), fn ($q, $id) => $q->where('category_id', $id))
            ->when($status = $request->input('status'), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.umkm.index', [
            'umkms' => $umkms,
            'categories' => Category::orderBy('name')->get(),
            'filters' => $request->only(['q', 'kategori', 'status']),
        ]);
    }

    public function create(): View
    {
        return view('admin.umkm.form', ['umkm' => new Umkm(), 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(UmkmRequest $request): RedirectResponse
    {
        $data = $this->validatedWithSlug($request);
        if ($request->hasFile('logo')) {
            $data['logo'] = ImageUploader::store($request->file('logo'), 'umkm');
        }
        $umkm = Umkm::create($data);

        ActivityLog::record('umkm.created', $umkm, ['name' => $umkm->name]);

        return redirect()->route('admin.umkm.index')->with('status', 'UMKM berhasil ditambahkan.');
    }

    public function edit(Umkm $umkm): View
    {
        return view('admin.umkm.form', ['umkm' => $umkm, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(UmkmRequest $request, Umkm $umkm): RedirectResponse
    {
        $data = $this->validatedWithSlug($request);
        if ($request->hasFile('logo')) {
            ImageUploader::delete($umkm->logo);
            $data['logo'] = ImageUploader::store($request->file('logo'), 'umkm');
        }
        $umkm->update($data);

        ActivityLog::record('umkm.updated', $umkm, ['name' => $umkm->name]);

        return redirect()->route('admin.umkm.index')->with('status', 'UMKM berhasil diperbarui.');
    }

    public function destroy(Umkm $umkm): RedirectResponse
    {
        $umkm->delete(); // soft delete
        ActivityLog::record('umkm.deleted', $umkm, ['name' => $umkm->name]);

        return back()->with('status', 'UMKM dipindahkan ke sampah (soft delete).');
    }

    public function restore(int $id): RedirectResponse
    {
        $umkm = Umkm::withTrashed()->findOrFail($id);
        $umkm->restore();
        ActivityLog::record('umkm.restored', $umkm, ['name' => $umkm->name]);

        return back()->with('status', 'UMKM dipulihkan.');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        $umkm = Umkm::withTrashed()->findOrFail($id);
        ImageUploader::delete($umkm->logo);
        $umkm->forceDelete();
        ActivityLog::record('umkm.force_deleted');

        return back()->with('status', 'UMKM dihapus permanen.');
    }

    private function validatedWithSlug(UmkmRequest $request): array
    {
        $data = $request->safe()->except(['logo']);
        $data['show_owner'] = $request->boolean('show_owner');
        $data['show_whatsapp'] = $request->boolean('show_whatsapp');
        $data['slug'] = Slugger::unique(Umkm::class, $data['slug'] ?? $data['name'], $request->route('umkm')?->id);

        return $data;
    }
}
