<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Product;

class PageController extends Controller
{
    public function home()
    {
        // Beranda hanya menampilkan 5 produk pilihan.
        $featured = Product::where('is_featured', true)->orderBy('id')->take(5)->get();

        // 3 artikel terbaru (dikelola admin).
        $latestArticles = Article::published()->orderByDesc('published_at')->orderByDesc('id')->take(3)->get();

        return view('pages.home', compact('featured', 'latestArticles'));
    }

    public function about()
    {
        // Deskripsi, visi, dan misi diambil dari menu "Profil Perusahaan" di admin.
        $profile = CompanyProfile::current();

        return view('pages.about', compact('profile'));
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
