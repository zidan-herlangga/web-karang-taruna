<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings.edit', [
            'setting' => Setting::current(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'hero_title' => ['required', 'string', 'max:500'],
            'hero_subtitle' => ['nullable', 'string', 'max:1000'],
            'about_title' => ['nullable', 'string', 'max:255'],
            'about_text' => ['nullable', 'string', 'max:2000'],
            'address' => ['nullable', 'string', 'max:500'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'instagram' => ['nullable', 'url', 'max:255'],
            'tiktok' => ['nullable', 'url', 'max:255'],
            'youtube' => ['nullable', 'url', 'max:255'],
            'est_year' => ['nullable', 'digits:4', 'integer'],
            'map_embed_url' => ['nullable', 'url', 'max:1000'],
            'logo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'letterhead_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'remove_logo' => ['nullable', 'boolean'],
            'remove_letterhead' => ['nullable', 'boolean'],
            'favicon_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,ico', 'max:1024'],
            'remove_favicon' => ['nullable', 'boolean'],
            'paper_size' => ['nullable', 'in:'.implode(',', array_keys(Setting::PAPER_SIZES))],
            'letter_font' => ['nullable', 'in:times,arial'],
            'margin_top' => ['required', 'numeric', 'between:0.5,5'],
            'margin_right' => ['required', 'numeric', 'between:0.5,5'],
            'margin_bottom' => ['required', 'numeric', 'between:0.5,5'],
            'margin_left' => ['required', 'numeric', 'between:0.5,5'],
        ]);

        $setting = Setting::current();

        foreach (['logo' => 'remove_logo', 'letterhead' => 'remove_letterhead'] as $field => $removeKey) {
            if (! empty($data[$removeKey])) {
                $this->deleteImage($setting->{$field});
                $data[$field] = null;
            } elseif ($file = ($data[$field === 'logo' ? 'logo_file' : 'letterhead_file'] ?? null)) {
                $this->deleteImage($setting->{$field});
                $data[$field] = $file->store('site', 'public');
            }

            unset($data[$field === 'logo' ? 'logo_file' : 'letterhead_file'], $data[$removeKey]);
        }

        if (! empty($data['remove_favicon'])) {
            $this->deleteImage($setting->favicon);
            $data['favicon'] = null;
        } elseif ($file = ($data['favicon_file'] ?? null)) {
            $this->deleteImage($setting->favicon);
            $data['favicon'] = $file->store('site', 'public');
        }

        unset($data['favicon_file'], $data['remove_favicon']);

        $setting->update($data);

        return back()->with('success', 'Pengaturan situs berhasil disimpan.');
    }

    private function deleteImage(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'http') && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
