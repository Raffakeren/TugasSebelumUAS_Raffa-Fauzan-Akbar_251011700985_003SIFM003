<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::latest('id')->paginate(12);

        return view('pages.gallery', compact('galleries'));
    }
}
