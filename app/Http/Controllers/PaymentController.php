<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Cart;
use App\Models\CartItem;

class PaymentController extends Controller
{
    public function index($id)
    {
        $order = Order::findOrFail($id);
        // $items = CartItem::with('product')->where('cart_id', $cart->id)->get();
        return view('payment', compact('order'));
    }

    public function upload(Request $request, $id)
    {
        $request->validate([
            'bukti' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $order = Order::findOrFail($id);

        $file = $request->file('bukti');
        $filename = 'bukti_' . time() . '.' . $file->getClientOriginalExtension();

        $file->move(public_path('storage/payments'), $filename);

        $order->update([
            'payment_proof' => $filename,
            'payment_status' => 'sudah bayar'
        ]);

        return redirect('/')->with('success', 'Bukti pembayaran berhasil diupload!');
    }
}
