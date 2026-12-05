<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\Gallery;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'totalArticles'  => Article::count(),
            'totalProducts'  => Product::count(),
            'totalGalleries' => Gallery::count(),
            'totalMessages'  => ContactMessage::count(),
            'latestMessages' => ContactMessage::latest()->take(5)->get(),
            'latestProducts' => Product::latest('id')->take(5)->get(),
        ]);
    }
}
