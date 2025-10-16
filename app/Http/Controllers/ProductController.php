<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(){
        return response()->json(Product::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric'
        ]);

        $product = Product::create([
            'name' => $request->name,
            'price' => $request->price
        ]);

        return response()->json([
            'message' => 'Produk berhasil dibuat',
            'product' => $product
        ]);
    }

    public function show($id){
        $product = Product::find($id);
        if(!$product) return response()->json(['message'=>'Produk tidak ditemukan'],404);
        return response()->json($product);
    }
}
