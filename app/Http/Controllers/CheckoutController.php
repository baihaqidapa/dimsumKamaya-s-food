<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;

class CheckoutController extends Controller
{
    private function getCart()
    {
        return Cart::where('session_id', session()->getId())->first();
    }

    public function index()
    {
        $cart = $this->getCart();
        $items = CartItem::with('product')->where('cart_id', $cart->id)->get();

        return view('checkout', compact('items'));
    }

    public function store(Request $request)
    {
        $cart = $this->getCart();
        $items = CartItem::with('product')->where('cart_id', $cart->id)->get();

        $total = 0;
        foreach ($items as $item) {
            $total += $item->product->price * $item->quantity;
        }

        $order = Order::create([
            'order_code' => 'ORD' . time(),
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'total_price' => $total,
            'status' => 'pending',
            'payment_status' => 'belum bayar'
        ]);

        foreach ($items as $item) {

            // ❗ CEK STOK DULU
            if ($item->product->stock < $item->quantity) {
                return back()->with('error', 'Stok tidak cukup untuk ' . $item->product->name);
            }

            // ❗ KURANGI STOK
            $item->product->decrement('stock', $item->quantity);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product->id,
                'quantity' => $item->quantity,
                'price' => $item->product->price
            ]);

            if ($item->product->stock < $item->quantity) {
            return redirect('/cart')->with('error', 'Stok tidak cukup!');
        }
        }

        // kosongkan cart
        CartItem::where('cart_id', $cart->id)->delete();

        return redirect('/payment/' . $order->id)->with('order_code', $order->order_code);
    }

    public function form()
    {
        return view('orders');
    }

    public function cek(Request $request)
    {
        $request->validate([
            'kode' => 'required'
        ]);

        $order = Order::with('items.product.category')
            ->where('order_code', $request->kode)
            ->first();

        if (!$order) {
            return back()->with('error', 'Kode order tidak ditemukan!');
        }

        return view('hasil', compact('order'));
    }

}
