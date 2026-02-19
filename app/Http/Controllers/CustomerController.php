<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;


class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('first_name', 'like', "%$search%")
                  ->orWhere('last_name', 'like', "%$search%")
                  ->orWhere('email',     'like', "%$search%")
                  ->orWhere('phone',     'like', "%$search%")
                  ->orWhere('address',   'like', "%$search%");
        }
        $customers = $query->get();
        return view('customer.index', compact('customers'));
    }
    public function create()
    {
        return view('customer.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'first_name'   => 'required|string|max:255',
            'last_name'    => 'required|string|max:255',
            'email'        => 'required|string|max:255',
        ]);
        Customer::create($request->all());
        return redirect()->route('customer.index')->with('success', 'អតិថិជនបានបង្កើតដោយជោគជ័យ !.');
    }

    public function show(Customer $customer)
    {
        return view('customer.show', compact('customer'));
    }

   public function edit($id)
    {
         $customer = Customer::findOrFail($id);
        //  dd($customer);
        return view('customer.edit', compact('customer'));
    }

     public function update(Request $request, $id)
    {
        $request->validate([
            'first_name'   => 'required|string|max:255',
            'last_name'    => 'required|string|max:255',
            'email'        => 'required|string|max:255',
        ]);
        $customer = Customer::findOrFail($id);
        $customer->update($request->all());
       return redirect()->route('customer.index')->with('success', 'អតិថិជនបានកែបសម្រេចដោយជោគជ័យ !.');
    }

    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();
        return redirect()->route('customer.index')->with('success', 'អតិថិជនបានលុបដោយជោគជ័យ !.');
    }
}

