<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;

class SupplierController extends Controller
{
    // Supplier view — search + table
    public function index(Request $request)
    {
        $search = $request->search;

        $suppliers = Supplier::when($search, function ($query, $search) {
            return $query->where('name', 'like', "%$search%")
                ->orWhere('email', 'like', "%$search%")
                ->orWhere('phone', 'like', "%$search%")
                ->orWhere('address', 'like', "%$search%");
        })->get();

        $supplier = null; // blank form by default

        return view('Supplier', compact('suppliers', 'supplier', 'search'));
    }

    // Store new supplier
    public function store(Request $request)
    {
        Supplier::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'address' => $request->address,
        ]);
        return redirect('/suppliers');
    }

    // Show edit form (pre-filled) + table
    public function edit($id)
    {
        $supplier  = Supplier::findOrFail($id);
        $suppliers = Supplier::all();

        return view('Supplier', compact('supplier', 'suppliers'));
    }

    // Update existing supplier
    public function update(Request $request, $id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->update([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'address' => $request->address,
        ]);
        return redirect('/suppliers');
    }

    // Delete supplier
    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();
        return redirect('/suppliers');
    }
}
