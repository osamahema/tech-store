<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;

class ProductController extends Controller
{
    // Display all products
    public function index()
    {
        $products = DB::table('products')->get();

        return view('products', compact('products'));
    }

    // Show add product form
    public function create()
    {
        return view('add-product');
    }

    // Store new product
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric|min:0',
            'category' => 'required'
        ]);

        $product = [
            'name' => $request->name,
            'price' => $request->price,
            'category' => $request->category,
            'created_at' => now(),
            'updated_at' => now()
        ];

        DB::table('products')->insert($product);

        return redirect('/products');
    }

    // Show edit form
    public function edit($id)
    {
        $product = DB::table('products')
            ->where('id', $id)
            ->first();

        if (!$product) {
            abort(404);
        }

        return view('edit-product', compact('product'));
    }

    // Update product using Eloquent
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric|min:0',
            'category' => 'required'
        ]);

        $product = Product::findOrFail($id);

        $product->name = $request->name;
        $product->price = $request->price;
        $product->category = $request->category;

        $product->save();

        return redirect('/products');
    }

    // Delete product using Eloquent
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return redirect('/products');
    }
}