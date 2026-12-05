<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesFilesAndSlugs;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    use HandlesFilesAndSlugs;

    /** Pilihan kondisi barang thrift. */
    public const GRADES = ['A', 'A-', 'B+', 'B', 'B-', 'C'];

    public function index(Request $request): View
    {
        $products = Product::query()
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%' . $request->input('q') . '%'))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->input('category')))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'product' => new Product(['grade' => 'A', 'size' => 'All size']),
            'grades'  => self::GRADES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $data['slug']        = $this->uniqueSlug(Product::class, $data['name']);
        $data['features']    = $this->parseFeatures($request->input('features'));
        $data['is_featured'] = $request->boolean('is_featured');

        unset($data['image']);
        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'), 'products');
        }

        Product::create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product' => $product,
            'grades'  => self::GRADES,
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request, $product);

        // Slug sengaja tidak diubah: slug dipakai sebagai nama file foto lama (public/images/products).
        $data['features']    = $this->parseFeatures($request->input('features'));
        $data['is_featured'] = $request->boolean('is_featured');

        $oldImage = $product->image;

        unset($data['image']);
        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'), 'products');
        }

        $product->update($data);

        if ($request->hasFile('image')) {
            $this->deleteImage($oldImage);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        // Hanya foto hasil upload (storage/app/public) yang dihapus.
        // Foto lama di public/images/products tidak disentuh.
        $this->deleteImage($product->image);
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'name'        => ['required', 'string', 'max:100', Rule::unique('products', 'name')->ignore($product?->id)],
            'category'    => ['required', Rule::in(array_keys(Product::CATEGORIES))],
            'summary'     => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:10', 'max:3000'],
            'features'    => ['nullable', 'string', 'max:2000'],
            'price'       => ['required', 'integer', 'min:1000', 'max:100000000'],
            'grade'       => ['required', Rule::in(self::GRADES)],
            'size'        => ['required', 'string', 'max:50'],
            'image'       => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);
    }

    /** Textarea "satu fitur per baris" -> array untuk kolom JSON `features`. */
    private function parseFeatures(?string $text): array
    {
        return array_values(array_filter(array_map(
            'trim',
            preg_split('/\r\n|\r|\n/', (string) $text) ?: []
        )));
    }
}
