<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInformation;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $contact = ContactInformation::first();
        return view('admin.dashboard-contactus', compact('contact'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'contact_email' => 'required|email',
            'order_email' => 'required|email',
            'phone' => 'required',
            'customer_service_hours' => 'required',
            'address' => 'required',
            'shopee_url' => 'nullable|url',
            'tokopedia_url' => 'nullable|url',
            'tiktok_url' => 'nullable|url',
            'whatsapp_group_url' => 'nullable|url',
        ]);

        $contact = ContactInformation::firstOrNew();
        $contact->fill($request->all());
        $contact->save();

        return redirect()->route('admin.contact-us')->with('success', 'Contact information updated successfully');
    }
}