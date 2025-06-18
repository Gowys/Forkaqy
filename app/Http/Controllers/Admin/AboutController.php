<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\About;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    public function edit()
    {
        $about = About::first(); // Ambil 1 data saja
        return view('admin.dashboard-about', compact('about'));
    }

    public function update(Request $request)
    {
        $about = About::first() ?? new About();

        $validated = $request->validate([
            'title' => 'nullable|string',
            'lead_paragraph' => 'nullable|string',
            'paragraph_2' => 'nullable|string',
            'paragraph_3' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('about', 'public');
            $validated['logo'] = $path;
        }

        $about->fill($validated)->save();

        return redirect()->back()->with('success', 'About content updated!');
    }
}
