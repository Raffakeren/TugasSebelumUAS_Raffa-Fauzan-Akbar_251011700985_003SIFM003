<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesFilesAndSlugs;
use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    use HandlesFilesAndSlugs;

    public function index(Request $request): View
    {
        $articles = Article::query()
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%' . $request->input('q') . '%'))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.articles.index', compact('articles'));
    }

    public function create(): View
    {
        return view('admin.articles.create', [
            'article' => new Article(['published_at' => now()]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $data['slug'] = $this->uniqueSlug(Article::class, $data['title']);

        unset($data['image']);
        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'), 'articles');
        }

        Article::create($data);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $data = $this->validated($request);

        if ($data['title'] !== $article->title) {
            $data['slug'] = $this->uniqueSlug(Article::class, $data['title'], $article->id);
        }

        $oldImage = $article->image;

        unset($data['image']);
        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'), 'articles');
        }

        $article->update($data);

        // Gambar lama dihapus dari storage hanya jika diganti dengan yang baru.
        if ($request->hasFile('image')) {
            $this->deleteImage($oldImage);
        }

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $this->deleteImage($article->image);
        $article->delete();

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title'        => ['required', 'string', 'max:150'],
            'excerpt'      => ['nullable', 'string', 'max:300'],
            'content'      => ['required', 'string', 'min:20'],
            'published_at' => ['required', 'date'],
            'image'        => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);
    }
}
