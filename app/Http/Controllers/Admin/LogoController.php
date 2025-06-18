<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LogoSetting;
use Illuminate\Support\Facades\Storage;

class LogoController extends Controller
{
    public function index()
    {
        $logo = LogoSetting::first();
        return view('admin.dashboard-navigasi', compact('logo'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'logo' => 'image|mimes:png,jpg,jpeg|max:2048',
        ]);

        $logoSetting = LogoSetting::first();

        // hapus file lama
        if ($logoSetting && $logoSetting->logo_path && file_exists(public_path('storage/' . $logoSetting->logo_path))) {
            unlink(public_path('storage/' . $logoSetting->logo_path));
        }

        // upload file baru
        $path = $request->file('logo')->store('logos', 'public');

        if ($logoSetting) {
            $logoSetting->update(['logo_path' => $path]);
        } else {
            LogoSetting::create(['logo_path' => $path]);
        }

        return redirect()->back()->with('success', 'Logo updated successfully!');
    }

    // use Illuminate\Support\Facades\View;

    public function boot()
    {
        // Ambil value logo dari tabel settings
        $logo = LogoSetting::where('key', 'logo')->value('value');

        // Bagikan ke semua view
        Storage::share('appLogo', $logo);
    }

}
