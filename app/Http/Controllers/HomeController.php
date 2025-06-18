<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LogoSetting;
use App\Models\Carousel;
use App\Models\Faq;
use App\Models\ContactInformation;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    // Method untuk menampilkan halaman utama (Landing Page)
    public function index()
    {
        $setting = LogoSetting::first();
        $carousels = Carousel::all(); // Ambil semua data carousel
        $faqs = Faq::visible()->published()->orderBy('order')->get();
        $contact = \App\Models\ContactInformation::first();
        $categories = Category::with('products')->get();
        $featuredProducts = Product::featured()->with('category')->limit(6)->get();
        return view('landing', compact('setting', 'carousels', 'faqs', 'contact', 'categories', 'featuredProducts'));
    }

    // Method untuk menampilkan halaman "About"
    public function about()
    {
        return view('about');
    }

    // Method untuk menampilkan halaman "Must Have Items"
    public function mustHaveItems()
    {
        $featuredProducts = Product::featured()->with('category')->get();
        return view('must-have-items', compact('featuredProducts'));
    }

    // Method untuk menampilkan halaman "FAQ"
    public function faq()
    {
        return view('faq');
    }

    // Method untuk menampilkan halaman "Contact"
    public function contact()
    {
        return view('contact');
    }
}
