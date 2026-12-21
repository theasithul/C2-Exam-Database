<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        // Get 4 latest products from database
        $products = Product::latest()->take(4)->get();

        // Send products to Blade view
        return view('layouts.app', compact('products'));
    }
}