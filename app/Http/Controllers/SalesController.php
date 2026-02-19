<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Customer;
use App\Models\Products; // Changed to Products
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SalesController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with(['product', 'customer']);

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhere('sale_date', 'like', "%{$search}%")
                  ->orWhere('quantity', 'like', "%{$search}%")
                  ->orWhere('total_amount', 'like', "%{$search}%")
                  ->orWhereHas('product', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('customer', function ($q) use ($search) {
                      $q->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $sales = $query->paginate(10); // Paginate with 10 items per page

        // Map the paginated results
        $sales->getCollection()->transform(function ($sale) {
            return [
                'sale_id'       => $sale->id,
                'sale_date'     => $sale->sale_date->format('Y-m-d H:i:s'),
                'quantity'      => $sale->quantity,
                'total_amount'  => $sale->total_amount,
                // $purchase->product_name = optional($purchase->product)->name ?? 'N/A';
                'product_name'  => optional($sale->product)->name ?? 'N/A',
                'customer_name' => $sale->customer->first_name . ' ' . $sale->customer->last_name,
                'email'         => $sale->customer->email,
            ];
        });

        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $products = Products::where('active', true)->where('qty', '>', 0)->get(); // Removed with('images')
        $customers = Customer::where('is_active', true)->get();
        return view('pos.index', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'customer_id'           => 'required|exists:customers,id',
                'products'              => 'required|array|min:1',
                'products.*.id'         => 'required|exists:products,id',
                'products.*.quantity'   => 'required|integer|min:1',
                'discount'              => 'nullable|numeric|min:0',
                'grandTotal'            => 'required|numeric|min:0',
                'sale_date'             => 'required|date',
            ]);

            DB::beginTransaction();
            $sale_id = null;
            $discountPerProduct = count($validated['products']) > 0 ? ($validated['discount'] ?? 0) / count($validated['products']) : 0;

            foreach ($validated['products'] as $item) {
                $product = Products::findOrFail($item['id']);
                if ($product->qty < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'products' => "មិនមានស្តុកគ្រប់គ្រាន់សម្រាប់ផលិតផល: {$product->name}",
                    ]);
                }

                $sale = Sale::create([
                    'sale_date'     => $validated['sale_date'],
                    'quantity'      => $item['quantity'],
                    'total_amount'  => ($item['quantity'] * $product->price) - $discountPerProduct,
                    'product_id'    => $item['id'],
                    'customer_id'   => $validated['customer_id'],
                ]);
                $sale_id = $sale->id;
            }

            DB::commit();
            return response()->json(['sale_id' => $sale_id, 'message' => 'ការបញ្ជាទិញបានជោគជ័យ'], 201);
        } catch (ValidationException $e) {
            return response()->json(['message' => 'កំហុសក្នុងការផ្ទៀងផ្ទាត់: ' . $e->getMessage(), 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'កំហុសម៉ាស៊ីនមេ: ' . $e->getMessage()], 500);
        }
    }

    public function edit(Sale $sale)
    {
        $products  = Products::where('active', true)->get();
        $customers = Customer::where('is_active', true)->get();
        return view('sales.edit', compact('sale', 'products', 'customers'));
    }

    public function update(Request $request, Sale $sale)
    {
        $request->validate([
            'product_id'    => 'required|exists:products,id',
            'customer_id'   => 'required|exists:customers,id',
            'quantity'      => 'required|integer|min:1',
            'sale_date'     => 'required|date',
        ]);

        try {
            $sale->update([
                'sale_date'     => $request->sale_date,
                'quantity'      => $request->quantity,
                'product_id'    => $request->product_id,
                'customer_id'   => $request->customer_id,
            ]);

            return redirect()->route('sales.index')->with('success', 'ការលក់ត្រូវបានកែប្រែជោគជ័យ!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function destroy(Sale $sale)
    {
        try {
            $sale->delete();
            return redirect()->route('sales.index')->with('success', 'ការលក់ត្រូវបានលុបជោគជ័យ!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    public function listDeliveries()
    {

        return view('sales.create');
    }
}
