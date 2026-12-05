<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = collect($cart)->sum(fn($i) => $i['price'] * $i['qty']);
        return view('pages.cart', compact('cart', 'total'));
    }

    public function add($id)
    {
        $p = Product::findOrFail($id);
        $cart = session()->get('cart', []);
        $cart[$id] = [
            'id' => $p->id,
            'name' => $p->name,
            'price' => $p->price,
            'grade' => $p->grade,
            'image' => $p->image_url,
            'qty' => ($cart[$id]['qty'] ?? 0) + 1,
        ];
        session()->put('cart', $cart);
        return back()->with('success', $p->name . ' masuk ke keranjang!');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);
        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_address' => 'required|string|max:255',
        ]);
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index');
        }

        $lines = ["Halo Raffa Thrift, saya ingin checkout pesanan:"];
        $total = 0;
        foreach ($cart as $i) {
            $sub = $i['price'] * $i['qty'];
            $total += $sub;
            $lines[] = "- {$i['name']} (Grade {$i['grade']}) x{$i['qty']} = Rp " . number_format($sub, 0, ',', '.');
        }
        $lines[] = "\nTotal: Rp " . number_format($total, 0, ',', '.');
        $lines[] = "Nama: " . $request->customer_name;
        $lines[] = "Alamat: " . $request->customer_address;
        if ($request->filled('notes')) {
            $lines[] = "Catatan: " . $request->notes;
        }

        session()->forget('cart');
        $wa = 'https://' . 'wa.me/' . config('company.whatsapp') . '?text=' . rawurlencode(implode("\n", $lines));
        return redirect()->away($wa);
    }
}