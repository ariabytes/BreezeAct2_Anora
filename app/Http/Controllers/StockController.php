<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stock;
use App\Models\Product;
use App\Models\Supplier;

class StockController extends Controller
{
    // ProductList view — search + table (view only)
    public function index(Request $request)
    {
        $search = $request->search;

        $stocks = Stock::with(['product', 'supplier'])
            ->when($search, function ($query, $search) {
                return $query->whereHas('product', function ($q) use ($search) {
                    $q->where('name', 'like', "%$search%")
                        ->orWhere('category', 'like', "%$search%");
                })->orWhereHas('supplier', function ($q) use ($search) {
                    $q->where('name', 'like', "%$search%");
                })->orWhere('quantity', 'like', "%$search%");
            })
            ->get();

        return view('ProductList', compact('stocks', 'search'));
    }

    // Stock view — blank form + table
    public function create(Request $request)
    {
        $search = $request->search;

        $products  = Product::all();
        $suppliers = Supplier::all();
        $stocks    = Stock::with(['product', 'supplier'])
            ->when($search, function ($query, $search) {
                return $query->whereHas('product', function ($q) use ($search) {
                    $q->where('name', 'like', "%$search%")
                        ->orWhere('category', 'like', "%$search%");
                })->orWhereHas('supplier', function ($q) use ($search) {
                    $q->where('name', 'like', "%$search%");
                })->orWhere('quantity', 'like', "%$search%");
            })
            ->get();

        return view('Stock', compact('products', 'suppliers', 'stocks', 'search'));
    }

    // Store new stock
    public function store(Request $request)
    {
        Stock::create([
            'product_id'  => $request->product_id,
            'supplier_id' => $request->supplier_id,
            'quantity'    => $request->quantity,
            'type'        => $request->type,
            'remarks'     => $request->remarks,
        ]);
        return redirect('/stocks/create');
    }

    // Stock view — pre-filled form + table
    public function edit($id)
    {
        $stock     = Stock::findOrFail($id);
        $products  = Product::all();
        $suppliers = Supplier::all();
        $stocks    = Stock::with(['product', 'supplier'])->get();

        return view('Stock', compact('stock', 'products', 'suppliers', 'stocks'));
    }

    // Update existing stock
    public function update(Request $request, $id)
    {
        $stock = Stock::findOrFail($id);
        $stock->update([
            'product_id'  => $request->product_id,
            'supplier_id' => $request->supplier_id,
            'quantity'    => $request->quantity,
            'type'        => $request->type,
            'remarks'     => $request->remarks,
        ]);
        return redirect('/stocks/create');
    }

    // Delete stock
    public function destroy($id)
    {
        $stock = Stock::findOrFail($id);
        $stock->delete();
        return redirect('/stocks/create');
    }
}
