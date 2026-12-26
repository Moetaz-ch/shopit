<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(private ImageService $images) {}

    public function index(): View
    {
        $settings = [
            'store_name_ar' => Setting::get('store_name_ar', 'Shopit'),
            'store_name_fr' => Setting::get('store_name_fr', 'Shopit'),
            'store_name_en' => Setting::get('store_name_en', 'Shopit'),
            'primary_color' => Setting::get('primary_color', '#14325c'),
            'accent_color' => Setting::get('accent_color', '#ffc43d'),
            'navbar_color' => Setting::get('navbar_color', '#14325c'),
            'phone' => Setting::get('phone', ''),
            'whatsapp' => Setting::get('whatsapp', ''),
            'email' => Setting::get('email', ''),
            'address_ar' => Setting::get('address_ar', ''),
            'address_fr' => Setting::get('address_fr', ''),
            'address_en' => Setting::get('address_en', ''),
            'logo' => Setting::get('logo'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'store_name_ar' => 'required|string|max:120',
            'store_name_fr' => 'required|string|max:120',
            'store_name_en' => 'required|string|max:120',
            'primary_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'accent_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'navbar_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'phone' => 'nullable|string|max:30',
            'whatsapp' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:120',
            'address_ar' => 'nullable|string|max:500',
            'address_fr' => 'nullable|string|max:500',
            'address_en' => 'nullable|string|max:500',
            'logo' => 'nullable|image|max:2048',
        ]);

        $keys = [
            'store_name_ar', 'store_name_fr', 'store_name_en',
            'primary_color', 'accent_color', 'navbar_color',
            'phone', 'whatsapp', 'email',
            'address_ar', 'address_fr', 'address_en',
        ];

        foreach ($keys as $key) {
            Setting::set($key, $request->input($key, ''));
        }

        if ($request->hasFile('logo')) {
            $old = Setting::get('logo');
            if ($old) {
                $this->images->delete($old);
            }
            $path = $this->images->store($request->file('logo'), 'branding');
            Setting::set('logo', $path);
        }

        return back()->with('success', __('ui.saved'));
    }
}
