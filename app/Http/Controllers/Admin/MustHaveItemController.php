<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class MustHaveItemController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();
        $featuredProducts = Product::featured()->with('category')->get();
        
        return view('admin.dashboard-musthaveitem', compact('products', 'featuredProducts'));
    }

    public function addToFeatured($id)
    {
        $product = Product::findOrFail($id);
        $product->update(['is_featured' => true]);
        
        return redirect()->route('admin.musthaveitem')->with('success', 'Product added to must have items');
    }

    public function removeFromFeatured($id)
    {
        $product = Product::findOrFail($id);
        $product->update(['is_featured' => false]);
        
        return redirect()->route('admin.musthaveitem')->with('success', 'Product removed from must have items');
    }
}