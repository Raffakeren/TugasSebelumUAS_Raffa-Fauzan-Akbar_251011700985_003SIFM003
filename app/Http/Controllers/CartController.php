<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public const SHIPPING_RATES = [
        'Depok (Limo / Cinere / Sekitarnya)' => 10000,
        'Jakarta Selatan / Timur / Pusat / Barat / Utara' => 15000,
        'Bogor / Tangerang / Bekasi' => 18000,
        'Bandung & Jawa Barat' => 22000,
        'Jawa Tengah / Jawa Timur' => 28000,
        'Luar Pulau Jawa' => 40000,
    ];

    public function index()
    {
        $cart = session()->get('cart', []);
        $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['qty']);
        $rates = self::SHIPPING_RATES;
        return view('pages.cart', compact('cart', 'subtotal', 'rates'));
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
        return redirect()->route('cart.index')->with('success', $p->name . ' ditambahkan ke keranjang!');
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
            'customer_phone' => 'nullable|string|max:30',
            'city' => 'required|string',
            'customer_address' => 'required|string|max:255',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index');
        }

        $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['qty']);
        $shipping = self::SHIPPING_RATES[$request->city] ?? 15000;
        $total = $subtotal + $shipping;

        $order = Order::create([
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'city' => $request->city,
            'customer_address' => $request->customer_address,
            'shipping_cost' => $shipping,
            'subtotal' => $subtotal,
            'total' => $total,
            'items' => array_values($cart),
            'notes' => $request->notes,
            'status' => 'Baru',
        ]);

        $lines = ["Halo Raffa Thrift, saya ingin checkout pesanan (#ORD-{$order->id}):"];
        foreach ($cart as $i) {
            $sub = $i['price'] * $i['qty'];
            $lines[] = "- {$i['name']} (Grade {$i['grade']}) x{$i['qty']} = Rp " . number_format($sub, 0, ',', '.');
        }
        $lines[] = "\nSubtotal: Rp " . number_format($subtotal, 0, ',', '.');
        $lines[] = "Ongkir ({$request->city}): Rp " . number_format($shipping, 0, ',', '.');
        $lines[] = "*Total Bayar: Rp " . number_format($total, 0, ',', '.') . "*";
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