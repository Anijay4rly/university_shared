<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\InstitutionSetting;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InstitutionSettingController extends Controller
{
    public function edit()
    {
        $setting = InstitutionSetting::current();
        return view('settings.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $rules = [
            'institution_name' => ['required', 'string', 'max:255'],
            'short_name' => ['required', 'string', 'max:50'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:60'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
        ];

        for ($i = 1; $i <= 12; $i++) {
            $rules["front_image_{$i}"] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'];
        }

        $validated = $request->validate($rules);

        $setting = InstitutionSetting::query()->first() ?? new InstitutionSetting();

        if ($request->hasFile('logo')) {
            if (!empty($setting->logo_path) && Storage::disk('public')->exists($setting->logo_path)) {
                Storage::disk('public')->delete($setting->logo_path);
            }
            $setting->logo_path = $request->file('logo')->store('institution', 'public');
        }

        if ($request->hasFile('hero_image')) {
            if (!empty($setting->hero_image_path) && Storage::disk('public')->exists($setting->hero_image_path)) {
                Storage::disk('public')->delete($setting->hero_image_path);
            }
            $setting->hero_image_path = $request->file('hero_image')->store('institution', 'public');
        }

        $frontImages = is_array($setting->front_images) ? $setting->front_images : [];

        for ($i = 1; $i <= 12; $i++) {
            $inputName = "front_image_{$i}";
            if ($request->hasFile($inputName)) {
                $oldPath = $frontImages[$i] ?? ($i <= 2 ? ($setting->{"front_image_{$i}"} ?? null) : null);
                if (!empty($oldPath) && Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
                $newPath = $request->file($inputName)->store('institution/front', 'public');
                $frontImages[$i] = $newPath;

                if ($i === 1) {
                    $setting->front_image_1 = $newPath;
                } elseif ($i === 2) {
                    $setting->front_image_2 = $newPath;
                }
            }
        }

        $setting->front_images = $frontImages;
        $setting->institution_name = $validated['institution_name'];
        $setting->short_name = $validated['short_name'];
        $setting->tagline = $validated['tagline'] ?? null;
        $setting->phone = $validated['phone'] ?? null;
        $setting->email = $validated['email'] ?? null;
        $setting->address = $validated['address'] ?? null;
        $setting->website = $validated['website'] ?? null;
        $setting->save();
        ActivityLog::record('updated', 'Settings', 'Updated institution settings for ' . $setting->institution_name, $setting);

        return redirect()->route('settings.edit')
            ->with('success', 'Settings saved.');
    }
}
