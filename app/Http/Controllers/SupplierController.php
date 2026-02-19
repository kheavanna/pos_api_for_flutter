<?php

namespace App\Http\Controllers;

use App\Models\Suppliers;
use Illuminate\Http\Request;


class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Suppliers::query();
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%$search%")
                  ->orWhere('email',     'like', "%$search%")
                  ->orWhere('phone',     'like', "%$search%")
                  ->orWhere('address',   'like', "%$search%");
        }
        $suppliers = $query->get();
        return view('supplier.index', compact('suppliers'));
    }
    public function create()
    {
        return view('supplier.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'    => 'required|string|max:255',
            'phone'        => 'required|string|max:255',
            'address'        => 'required|string|max:255',
        ]);
        Suppliers::create($request->all());
        return redirect()->route('supplier.index')->with('success', 'អតិថិជនបានបង្កើតដោយជោគជ័យ !.');
    }

    public function show(Suppliers $supplier)
    {
        return view('supplier.show', compact('supplier'));
    }

    public function edit($id)
    {
         $supplier = Suppliers::findOrFail($id);
        //  dd($customer);
        return view('supplier.edit', compact('supplier'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'    => 'required|string|max:255',
            'phone'        => 'required|string|max:255',
            'address'        => 'required|string|max:255',
        ]);
        $supplier = Suppliers::findOrFail($id);
        $supplier->update($request->all());
       return redirect()->route('supplier.index')->with('success', 'អតិថិជនបានកែបសម្រេចដោយជោគជ័យ !.');
    }

    public function destroy($id)
    {
        $supplier = Suppliers::findOrFail($id);
        $supplier->delete();
        return redirect()->route('supplier.index')->with('success', 'អតិថិជនបានលុបដោយជោគជ័យ !.');
    }
}

