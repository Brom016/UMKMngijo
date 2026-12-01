<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Setting;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class SettingController extends Controller
{
    private const STRING_KEYS = [
        'site_name', 'village_name', 'site_description', 'address', 'contact',
        'email', 'footer_text', 'hero_title', 'hero_description',
        'seo_default_title', 'seo_default_description', 'og_default_image',
        'gsc_verification', 'ga4_id', 'instagram_url', 'facebook_url', 'twitter_url',
    ];

    public function edit(): View
    {
        return view('admin.pengaturan', ['settings' => Setting::allCached()]);
    }

    public function update(Request $request): RedirectResponse
    {
        Validator::make($request->all(), [
            'email' => ['nullable', 'email'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'og_default_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ])->validate();

        foreach (self::STRING_KEYS as $key) {
            Setting::put($key, $request->input($key));
        }

        foreach (['logo', 'og_default_image'] as $fileKey) {
            if ($request->hasFile($fileKey)) {
                $old = Setting::get($fileKey);
                $path = ImageUploader::store($request->file($fileKey), 'site');
                Setting::put($fileKey, $path);
                if ($old && $old !== $path) {
                    ImageUploader::delete($old);
                }
            }
        }

        ActivityLog::record('settings.updated');

        return redirect()->route('admin.settings.edit')->with('status', 'Pengaturan disimpan.');
    }
}
