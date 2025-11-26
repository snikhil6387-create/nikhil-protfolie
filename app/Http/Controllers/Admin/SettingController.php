<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function edit()
    {
        $settings = [
            'name' => Setting::getValue('name', ''),
            'about_me' => Setting::getValue('about_me', ''),
            'bio' => Setting::getValue('bio', ''),
            'profile_image' => Setting::getValue('profile_image', ''),
            'email' => Setting::getValue('email', ''),
            'phone' => Setting::getValue('phone', ''),
            'location' => Setting::getValue('location', ''),
            'social_links' => json_decode(Setting::getValue('social_links', '{}'), true),
        ];

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'nullable|string',
            'about_me' => 'nullable|string',
            'bio' => 'nullable|string',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'location' => 'nullable|string',
            'github' => 'nullable|url',
            'linkedin' => 'nullable|url',
            'twitter' => 'nullable|url',
            'facebook' => 'nullable|url',
            'instagram' => 'nullable|url',
        ]);

        Setting::setValue('name', $validated['name'] ?? '');
        Setting::setValue('about_me', $validated['about_me'] ?? '');
        Setting::setValue('bio', $validated['bio'] ?? '');

        // Handle profile image upload
        if ($request->hasFile('profile_image')) {
            // Delete old image if exists
            $oldImage = Setting::getValue('profile_image', '');
            if ($oldImage && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }

            // Store new image
            $imagePath = $request->file('profile_image')->store('profile', 'public');
            Setting::setValue('profile_image', $imagePath);
        }

        Setting::setValue('email', $validated['email'] ?? '');
        Setting::setValue('phone', $validated['phone'] ?? '');
        Setting::setValue('location', $validated['location'] ?? '');

        $socialLinks = [
            'github' => $validated['github'] ?? '',
            'linkedin' => $validated['linkedin'] ?? '',
            'twitter' => $validated['twitter'] ?? '',
            'facebook' => $validated['facebook'] ?? '',
            'instagram' => $validated['instagram'] ?? '',
        ];

        Setting::setValue('social_links', json_encode($socialLinks));

        return redirect()->route('admin.settings.edit')
            ->with('success', 'Settings updated successfully.');
    }
}

