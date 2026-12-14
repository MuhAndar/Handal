<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FooterSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class FooterSettingController extends Controller
{
    public function edit()
    {
        $footer = FooterSetting::current();
        return view('admin.footer.edit', compact('footer'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:2048',
            'reset_logo' => 'nullable|boolean',
            'description' => 'required|string|max:500',
            'contact_institution' => 'required|string|max:150',
            'contact_address' => 'required|string|max:255',
            'contact_email' => 'required|email|max:150',
            'social_facebook' => 'nullable|string|max:255',
            'social_instagram' => 'nullable|string|max:255',
            'social_twitter' => 'nullable|string|max:255',
            'social_youtube' => 'nullable|string|max:255',
            'explore_labels' => 'nullable|array',
            'explore_labels.*' => 'nullable|string|max:100',
            'explore_urls' => 'nullable|array',
            'explore_urls.*' => 'nullable|string|max:255',
        ]);

        $setting = FooterSetting::first() ?? new FooterSetting();
        $defaults = FooterSetting::defaults();

        if ($request->boolean('reset_logo')) {
            $setting->logo_path = $defaults['logo_path'];
        } elseif ($request->hasFile('logo')) {
            $dir = public_path('uploads/footer');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $file = $request->file('logo');
            $filename = 'footer-logo-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $setting->logo_path = 'uploads/footer/' . $filename;
        } elseif (empty($setting->logo_path)) {
            $setting->logo_path = $defaults['logo_path'];
        }

        $links = [];
        $labels = $request->input('explore_labels', []);
        $urls = $request->input('explore_urls', []);
        foreach ($labels as $idx => $label) {
            $cleanLabel = trim((string) $label);
            $cleanUrl = trim((string) ($urls[$idx] ?? '#'));
            if ($cleanLabel !== '') {
                $links[] = [
                    'label' => $cleanLabel,
                    'url' => $cleanUrl !== '' ? $cleanUrl : '#',
                ];
            }
        }

        $setting->description = trim($validated['description']);
        $setting->explore_links = !empty($links) ? $links : $defaults['explore_links'];
        $setting->contact_institution = trim($validated['contact_institution']);
        $setting->contact_address = trim($validated['contact_address']);
        $setting->contact_email = trim($validated['contact_email']);
        $setting->social_facebook = trim((string) ($validated['social_facebook'] ?? '#')) ?: '#';
        $setting->social_instagram = trim((string) ($validated['social_instagram'] ?? '#')) ?: '#';
        $setting->social_twitter = trim((string) ($validated['social_twitter'] ?? '#')) ?: '#';
        $setting->social_youtube = trim((string) ($validated['social_youtube'] ?? '#')) ?: '#';
        $setting->save();

        FooterSetting::clearCache();

        return redirect()->route('admin.footer.edit')
            ->with('success', 'Pengaturan footer berhasil diperbarui.');
    }
}
