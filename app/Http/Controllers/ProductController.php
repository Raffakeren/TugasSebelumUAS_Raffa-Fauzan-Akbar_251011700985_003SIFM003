<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    /**
     * 10 produk dibagi 2 halaman (5 produk per halaman).
     * Detail produk tampil sebagai pop-up (modal), bukan halaman terpisah.
     */
    public function index()
    {
        $products = Product::orderBy('id')->paginate(5);

        return view('pages.products', compact('products'));
    }
}
