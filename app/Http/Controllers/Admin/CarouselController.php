<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Carousel;
use Illuminate\Support\Facades\Storage;

class CarouselController extends Controller
{
    public function index()
    {
        $carousels = Carousel::all();
        return view('admin.dashboard-landingpage', compact('carousels'));
    }

    public function update(Request $request, $id)
    {
        $carousel = Carousel::findOrFail($id);

        $data = $request->only(['title', 'description', 'button_text', 'button_link']);

        if ($request->hasFile('image')) {
            if ($carousel->image && file_exists(public_path('storage/' . $carousel->image))) {
                unlink(public_path('storage/' . $carousel->image));
            }
            $image = $request->file('image')->store('carousel', 'public');
            $data['image'] = $image;
        }

        $carousel->update($data);

        return redirect()->back()->with('success', 'Carousel updated successfully');
    }
}