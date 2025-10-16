<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;

class OrderController extends Controller
{

    public function checkout(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer',
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::find($request->product_id);
        if (!$product) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        $totalPrice = $product->price * $request->quantity;

        $order = Order::create([
            'user_id' => $request->user_id,
            'product_name' => $product->name,
            'quantity' => $request->quantity,
            'total_price' => $totalPrice,
            'status' => 'pending'
        ]);

        return response()->json([
            'message' => 'Checkout berhasil',
            'order' => $order
        ]);
    }


    public function history()
    {
        $orders = Order::all();
        return response()->json($orders);
    }

}
