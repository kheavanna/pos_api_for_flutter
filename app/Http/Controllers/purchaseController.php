<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Suppliers;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseController extends Controller
{
   public function index(Request $request)
    {
        $purchases = Purchase::with(['product', 'supplier'])->get();
        $purchases->transform(function ($purchase) {
            $purchase->product_name = optional($purchase->product)->name ?? 'N/A';
            $purchase->supplier_name = optional($purchase->supplier)->name ?? 'N/A';
            return $purchase;
        });
    
        return view('purchase.index', compact('purchases'));
    }


    public function create()
    {
        $products = Products::all();
        $suppliers = Suppliers::all();
        return view('purchase.create', compact('products', 'suppliers'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'supplier_id'   => 'required|exists:suppliers,id',
                'product_id'    => 'required|exists:products,id',
                'quantity'      => 'required|numeric|min:1',
                'unit_price'    => 'required|numeric|min:0',
                // 'total_amount'  => 'required|numeric|min:0',
            ]);

            DB::beginTransaction();
            $purchase = Purchase::create([
                'supplier_id'   => $request->supplier_id,
                'product_id'    => $request->product_id,
                'quantity'      => $request->quantity,
                'unit_price'    => $request->unit_price,
                // 'total_amount'  => $request->total_amount,
            ]);
            $product = Products::find($request->product_id);
            $product->qty = ($product->qty +  $request->quantity);
            $product->save();

            DB::commit();

            return redirect()->route('purchases.index')->with('success', 'Purchase created successfully');
        } catch (ValidationException $e) {
            DB::rollBack();
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to create purchase: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $purchase = Purchase::findOrFail($id);
        $products = Products::all();
        $suppliers = Suppliers::all();
        return view('purchase.edit', compact('purchase', 'products', 'suppliers'));
    }

    public function update(Request $request, $id)
    {
        // try {
            $purchase = Purchase::findOrFail($id);

            $validated = $request->validate([
                'supplier_id'   => 'required|exists:suppliers,id',
                'product_id'    => 'required|exists:products,id',
                'quantity'      => 'required|numeric|min:1',
                'unit_price'    => 'required|numeric|min:0',
                // 'total_amount'  => 'required|numeric|min:0',
            ]);

            DB::beginTransaction();
            $product = Products::find($purchase->product_id);
            $product->qty += $purchase->quantity;
            $product->save();
            $purchase->update([
                'supplier_id' => $validated['supplier_id'],
                'product_id'  => $validated['product_id'],
                'quantity'    => $validated['quantity'],
                'unit_price'  => $validated['unit_price'],
                // 'total_amount' => $validated['total_amount'],
            ]);
            $product = Products::find($validated['product_id']);
            $product->qty += $validated['quantity'];
            $product->save();

            DB::commit();

            return redirect()->route('purchases.index')->with('success', 'Purchase updated successfully');
        // } catch (ValidationException $e) {
        //     DB::rollBack();
        //     return redirect()->back()->withErrors($e->errors())->withInput();
        // } catch (\Exception $e) {
        //     DB::rollBack();
        //     return redirect()->back()->with('error', 'Failed to update purchase: ' . $e->getMessage())->withInput();
        // }
    }

    public function destroy($id)
    {
        // try {
            DB::beginTransaction();
            $purchase = Purchase::findOrFail($id);
            $product = Products::find($purchase->product_id);
            // $product->qty -= $purchase->quantity;
            // $product->save();
            $purchase->delete();

            DB::commit();

            return redirect()->route('purchases.index')->with('success', 'Purchase deleted successfully');
        // } catch (\Exception $e) {
        //     DB::rollBack();
        //     return redirect()->back()->with('error', 'Failed to delete purchase: ' . $e->getMessage());
        // }
    }
}
