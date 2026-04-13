<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // Products view — simple list (name, category, description)
    public function index(Request $request)
    {
        $search = $request->search;

        $products = Product::when($search, function ($query, $search) {
            return $query->where('name', 'like', "%$search%")
                ->orWhere('category', 'like', "%$search%")
                ->orWhere('description', 'like', "%$search%");
        })->get();

        return view('Products', compact('products', 'search'));
    }

    // Show add form (blank)
    public function create()
    {
        return view('AddProducts');
    }

    // Store new product
    public function store(Request $request)
    {
        Product::create([
            'name'        => $request->name,
            'category'    => $request->category,
            'description' => $request->description,
            'price'       => $request->price,
        ]);
        return redirect('/products');
    }

    // Show edit form (pre-filled)
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('AddProduct', compact('product'));
    }

    // Update existing product
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update([
            'name'        => $request->name,
            'category'    => $request->category,
            'description' => $request->description,
            'price'       => $request->price,
        ]);
        return redirect('/products');
    }

    // Delete product
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect('/products');
    }
}
