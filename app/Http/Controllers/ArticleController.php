<?php

namespace App\Http\Controllers;

use App\Models\Article;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(6);

        return view('pages.articles', compact('articles'));
    }

    public function show(Article $article)
    {
        abort_if($article->published_at->isFuture(), 404);

        $others = Article::published()
            ->where('id', '!=', $article->id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('pages.article-show', compact('article', 'others'));
    }
}
