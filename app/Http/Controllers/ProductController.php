<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function getProduct()
    {
        $data = Product::with('user')->get();
        return response()->json($data, 200);
    }

    public function store(Request $request)
    {

        $data = $request->validate([
            'pro_name' => 'required',
            'pro_desc' => 'required',
        ]);

        $data['user_id'] = Auth::id();
        Product::create($data);

        return response()->json(['message' => 'product created'], 201);
    }
    public function update(Request $request, $id)
    {
        $product= Product::find($id);
        $data = $request->validate([
            'pro_name' => 'required',
            'pro_desc' => 'required',
        ]);

        $data['user_id'] = Auth::id();

        $product->update($data);

        return response()->json(['message'=>'product updated successfully', ],200);
    }
    public function delete($id){
        $products= Product::findOrFail($id);

        $products->delete();

        return response()->json([
            'message'=>'product deleted'
        ], 200);
    }
}
