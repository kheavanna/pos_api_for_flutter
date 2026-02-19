<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Products;
use App\Models\Purchase;
use App\Models\Suppliers;
use App\Models\Customer;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class ReportsController extends Controller
{
    public function index(Request $request)
    {
        try {
            $customers = Customer::where('is_active', true)->get();
            $products = Products::where('active', true)->get();
            $categories = Category::where('active', true)->get();
        } catch (\Exception $e) {
            Log::error('Error fetching dropdown data: ' . $e->getMessage());
            return view('reports.index', [
                'sales'         => collect([]),
                'totalSales'    => 0,
                'totalQuantity' => 0,
                'totalAmount'   => 0,
                'customers'     => collect([]),
                'products'      => collect([]),
                'categories'    => collect([]), 
                'request'       => $request,
                'error'         => 'មានបញ្ហាក្នុងការទាញទិន្នន័យ។ សូមទាក់ទងអ្នកគ្រប់គ្រង។',
                'filterDetails' => []
            ]);
        }
        $query = Sale::with(['product', 'customer']);
        $startDate = $request->filled('start_date') ? $request->start_date : null;
        $endDate = $request->filled('end_date') ? $request->end_date : null;
        if ($startDate && $endDate) {
            $query->whereBetween('sale_date', [$startDate, $endDate . ' 23:59:59']);
        }
        $customerName = null;
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
            $customer = $customers->find($request->customer_id);
            $customerName = $customer ? $customer->first_name . ' ' . $customer->last_name : 'N/A';
        }
        $categoryName = null;
        if ($request->filled('category_id')) {
            $query->whereHas('product', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
            $category = $categories->find($request->category_id);
            $categoryName = $category ? $category->name : 'N/A';
        }
        $productName = null;
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
            $product = $products->find($request->product_id);
            $productName = $product ? $product->name : 'N/A';
        }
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
        try {
            $sales = $query->get()->map(function ($sale) {
                return [
                    'sale_id'       => $sale->id,
                    'sale_date'     => $sale->sale_date->format('Y-m-d H:i:s'),
                    'quantity'      => $sale->quantity,
                    'price'         => $sale->product->price ?? 0,
                    'total_amount'  => $sale->total_amount,
                    'product_name'  => $sale->product->name ?? 'N/A',
                    'customer_name' => $sale->customer->first_name . ' ' . $sale->customer->last_name ?? 'N/A',
                    'email'         => $sale->customer->email ?? 'N/A',
                ];
            });
        } catch (\Exception $e) {
            Log::error('Error fetching sales data: ' . $e->getMessage());
            $sales = collect([]);
        }

        $totalSales = $sales->count();
        $totalQuantity = $sales->sum('quantity');
        $totalAmount = $sales->sum('total_amount');

        $filterDetails = [
            'start_date'    => $startDate,
            'end_date'      => $endDate,
            'customer'      => $customerName,
            'category'      => $categoryName,
            'product'       => $productName,
            'search'        => $request->query('search')
        ];
        return view('reports.index', compact('sales', 'totalSales', 'totalQuantity', 'totalAmount', 'customers', 'products', 'categories', 'request', 'filterDetails'));
    }
    public function getProductsByCategory(Request $request)
    {
        $categoryId = $request->query('category_id');
        $products = Products::where('active', true)
            ->when($categoryId, function ($query, $categoryId) {
                return $query->where('category_id', $categoryId);
            })
            ->get(['id', 'name']);

        return response()->json($products);
    }
    public function days(Request $request)
    {
        try {
            $customers  = Customer::where('is_active', true)->get();
            $products   = Products::where('active', true)->get();
            $categories = Category::where('active', true)->get();
        } catch (\Exception $e) {
            Log::error('Error fetching dropdown data for daily report: ' . $e->getMessage());
            return view('reports.days', [
                'sales'         => collect([]),
                'totalSales'    => 0,
                'totalQuantity' => 0,
                'totalAmount'   => 0,
                'customers'     => collect([]),
                'products'      => collect([]),
                'categories'    => collect([]),
                'request'       => $request,
                'error'         => 'មានបញ្ហាក្នុងការទាញទិន្នន័យ។ សូមទាក់ទងអ្នកគ្រប់គ្រង។',
                'filterDetails' => [],
                'startDate'     => null,
                'endDate'       => null,
                'chartData'     => []
            ]);
        }
        $query = Sale::with(['product', 'customer']);
        $startDate = $request->filled('start_date') ? $request->start_date : now()->format('Y-m-d');
        $endDate = $request->filled('end_date') ? $request->end_date : $startDate;
        if ($startDate && $endDate) {
            $query->whereBetween('sale_date', [$startDate, $endDate . ' 23:59:59']);
        } elseif ($startDate) {
            $query->whereDate('sale_date', $startDate);
        }
        $customerName = null;
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
            $customer = $customers->find($request->customer_id);
            $customerName = $customer ? $customer->first_name . ' ' . $customer->last_name : 'N/A';
        }
        $categoryName = null;
        if ($request->filled('category_id')) {
            $query->whereHas('product', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
            $category = $categories->find($request->category_id);
            $categoryName = $category ? $category->name : 'N/A';
        }
        $productName = null;
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
            $product = $products->find($request->product_id);
            $productName = $product ? $product->name : 'N/A';
        }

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
        try {
            $sales = $query->get()->map(function ($sale) {
                return [
                    'sale_id'       => $sale->id,
                    'sale_date'     => $sale->sale_date->format('Y-m-d H:i:s'),
                    'quantity'      => $sale->quantity,
                    'price'         => $sale->product->price ?? 0,
                    'total_amount'  => $sale->total_amount,
                    'product_name'  => $sale->product->name ?? 'N/A',
                    'customer_name' => $sale->customer->first_name . ' ' . $sale->customer->last_name ?? 'N/A',
                    'email'         => $sale->customer->email ?? 'N/A',
                ];
            });

            $chartQuery = Sale::selectRaw('DATE(sale_date) as sale_day, SUM(total_amount) as total')
                ->whereBetween('sale_date', [$startDate, $endDate . ' 23:59:59'])
                ->groupBy('sale_day')
                ->orderBy('sale_day')
                ->get();
            $chartData = [
                'labels' => $chartQuery->pluck('sale_day')->toArray(),
                'data' => $chartQuery->pluck('total')->toArray()
            ];
        } catch (\Exception $e) {
            Log::error('Error fetching daily sales data: ' . $e->getMessage());
            $sales      = collect([]);
            $chartData = ['labels' => [], 'data' => []];
        }
        $totalSales = $sales->count();
        $totalQuantity = $sales->sum('quantity');
        $totalAmount = $sales->sum('total_amount');
        $filterDetails = [
            'start_date'    => $startDate,
            'end_date'      => $endDate,
            'customer'      => $customerName,
            'category'      => $categoryName,
            'product'       => $productName,
            'search'        => $request->query('search')
        ];
        return view('reports.days', compact('sales', 'totalSales', 'totalQuantity', 'totalAmount', 'customers', 'products', 'categories', 'request', 'startDate', 'endDate', 'filterDetails', 'chartData'));
    }
    public function purchaseReport(Request $request)
    {
        try {
            $request->validate([
                'start_date'    => 'nullable|date',
                'end_date'      => 'nullable|date|after_or_equal:start_date',
                'supplier_id'   => 'nullable|exists:suppliers,id',
                'product_id'    => 'nullable|exists:products,id',
                'category_id'   => 'nullable|exists:categories,id',
            ]);

            $suppliers  = Suppliers::all();
            $products   = Products::where('active', true)->get();
            $categories = Category::where('active', true)->get();
            $query      = Purchase::with(['product', 'supplier']);
            $startDate  = $request->filled('start_date') ? $request->start_date : null;
            $endDate    = $request->filled('end_date') ? $request->end_date : null;
            if ($startDate && $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59']);
            }
            $supplierName = null;
            if ($request->filled('supplier_id')) {
                $query->where('supplier_id', $request->supplier_id);
                $supplier = $suppliers->find($request->supplier_id);
                $supplierName = $supplier ? $supplier->name : 'N/A';
            }
            $categoryName = null;
            if ($request->filled('category_id')) {
                $query->whereHas('product', function ($q) use ($request) {
                    $q->where('category_id', $request->category_id);
                });
                $category = $categories->find($request->category_id);
                $categoryName = $category ? $category->name : 'N/A';
            }
            $productName = null;
            if ($request->filled('product_id')) {
                $query->where('product_id', $request->product_id);
                $product = $products->find($request->product_id);
                $productName = $product ? $product->name : 'N/A';
            }
            if ($search = $request->query('search')) {
                $query->where(function ($q) use ($search) {
                    $q->where('id', 'like', "%{$search}%")
                      ->orWhere('created_at', 'like', "%{$search}%")
                      ->orWhere('quantity', 'like', "%{$search}%")
                      ->orWhere('total_amount', 'like', "%{$search}%")
                      ->orWhereHas('product', function ($q) use ($search) {
                          $q->where('name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('supplier', function ($q) use ($search) {
                          $q->where('name', 'like', "%{$search}%");
                      });
                });
            }
            $purchases = $query->paginate(10);
            $purchases->transform(function ($purchase) {
                $purchase->product_name = $purchase->product->name ?? 'N/A';
                $purchase->supplier_name = $purchase->supplier->name ?? 'N/A';
                return $purchase;
            });

            $totalQuantity = $query->sum('quantity');
            $totalAmount = $query->sum('total_amount');

            $filterDetails = [
                'start_date'    => $startDate,
                'end_date'      => $endDate,
                'supplier'      => $supplierName,
                'category'      => $categoryName,
                'product'       => $productName,
                'search'        => $request->query('search')
            ];

            return view('reports.purchase', compact('purchases', 'suppliers', 'products', 'categories', 'totalQuantity', 'totalAmount', 'request', 'filterDetails'));
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error fetching purchase report data: ' . $e->getMessage());
            return view('reports.purchase', [
                'purchases'     => collect([]),
                'suppliers'     => collect([]),
                'products'      => collect([]),
                'categories'    => collect([]),
                'totalQuantity' => 0,
                'totalAmount'   => 0,
                'request'       => $request,
                'error'         => 'មានបញ្ហាក្នុងការទាញទិន្នន័យ។ សូមទាក់ទងអ្នកគ្រប់គ្រង។',
                'filterDetails' => []
            ]);
        }
    }

    public function stockin_stockout(Request $request)
    {
        try {
            $request->validate([
                'stockin_start_date'    => 'nullable|date',
                'stockin_end_date'      => 'nullable|date|after_or_equal:stockin_start_date',
                'stockout_start_date'   => 'nullable|date',
                'stockout_end_date'     => 'nullable|date|after_or_equal:stockout_start_date',
                'supplier_id'           => 'nullable|exists:suppliers,id',
                'customer_id'           => 'nullable|exists:customers,id',
                'product_id'            => 'nullable|exists:products,id',
                'category_id'           => 'nullable|exists:categories,id',
            ]);

            $suppliers          = Suppliers::all();
            $customers          = Customer::where('is_active', true)->get();
            $products           = Products::where('active', true)->get();
            $categories         = Category::where('active', true)->get();
            $stockinStartDate   = $request->filled('stockin_start_date') ? $request->stockin_start_date : now()->format('Y-m-d');
            $stockinEndDate     = $request->filled('stockin_end_date') ? $request->stockin_end_date : $stockinStartDate;
            $stockoutStartDate  = $request->filled('stockout_start_date') ? $request->stockout_start_date : now()->format('Y-m-d');
            $stockoutEndDate    = $request->filled('stockout_end_date') ? $request->stockout_end_date : $stockoutStartDate;
            $purchaseQuery      = Purchase::with(['product', 'supplier'])
                ->whereBetween('created_at', [$stockinStartDate, $stockinEndDate . ' 23:59:59']);

            if ($request->filled('supplier_id')) {
                $purchaseQuery->where('supplier_id', $request->supplier_id);
            }

            if ($request->filled('product_id')) {
                $purchaseQuery->where('product_id', $request->product_id);
            }

            if ($request->filled('category_id')) {
                $purchaseQuery->whereHas('product', function ($q) use ($request) {
                    $q->where('category_id', $request->category_id);
                });
            }

            if ($search = $request->query('search')) {
                $purchaseQuery->where(function ($q) use ($search) {
                    $q->where('id', 'like', "%{$search}%")
                      ->orWhere('created_at', 'like', "%{$search}%")
                      ->orWhere('quantity', 'like', "%{$search}%")
                      ->orWhere('total_amount', 'like', "%{$search}%")
                      ->orWhereHas('product', function ($q) use ($search) {
                          $q->where('name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('supplier', function ($q) use ($search) {
                          $q->where('name', 'like', "%{$search}%");
                      });
                });
            }

            $purchases = $purchaseQuery->get()->map(function ($purchase) {
                return [
                    'id'                    => $purchase->id,
                    'date'                  => $purchase->created_at->format('Y-m-d'),
                    'type'                  => 'Stock In',
                    'product_name'          => $purchase->product->name ?? 'N/A',
                    'supplier_name'         => $purchase->supplier->name ?? 'N/A',
                    'customer_name'         => null,
                    'quantity'              => $purchase->quantity,
                    'unit_price'            => $purchase->unit_price,
                    'total_amount'          => $purchase->total_amount,
                    'sort_date'             => $purchase->created_at
                ];
            });
            $saleQuery = Sale::with(['product', 'customer'])
                ->whereBetween('sale_date', [$stockoutStartDate, $stockoutEndDate . ' 23:59:59']);
            if ($request->filled('customer_id')) {
                $saleQuery->where('customer_id', $request->customer_id);
            }
            if ($request->filled('product_id')) {
                $saleQuery->where('product_id', $request->product_id);
            }
            if ($request->filled('category_id')) {
                $saleQuery->whereHas('product', function ($q) use ($request) {
                    $q->where('category_id', $request->category_id);
                });
            }
            if ($search = $request->query('search')) {
                $saleQuery->where(function ($q) use ($search) {
                    $q->where('id', 'like', "%{$search}%")
                      ->orWhere('sale_date', 'like', "%{$search}%")
                      ->orWhere('quantity', 'like', "%{$search}%")
                      ->orWhere('total_amount', 'like', "%{$search}%")
                      ->orWhereHas('product', function ($q) use ($search) {
                          $q->where('name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('customer', function ($q) use ($search) {
                          $q->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                      });
                });
            }

            $sales = $saleQuery->get()->map(function ($sale) {
                return [
                    'id'                    => $sale->id,
                    'date'                  => $sale->sale_date->format('Y-m-d'),
                    'type'                  => 'Stock Out',
                    'product_name'          => $sale->product->name ?? 'N/A',
                    'supplier_name'         => null,
                    'customer_name'         => $sale->customer->first_name . ' ' . $sale->customer->last_name ?? 'N/A',
                    'quantity'              => $sale->quantity,
                    'unit_price'            => $sale->unit_price,
                    'total_amount'          => $sale->total_amount,
                    'sort_date'             => $sale->sale_date
                ];
            });

            // Combine and sort movements
            $movements = collect($purchases)->merge(collect($sales))->sortBy('sort_date') ->values(); // reset keys if needed
            // $movements = $purchases->merge($sales)->sortBy('sort_date');
            $total_stock_in = $purchases->sum('quantity');
            $total_stock_out = $sales->sum('quantity');
            $net_stock = $total_stock_in - $total_stock_out;

            $filterDetails = [
                'stockin_start_date'    => $stockinStartDate,
                'stockin_end_date'      => $stockinEndDate,
                'stockout_start_date'   => $stockoutStartDate,
                'stockout_end_date'     => $stockoutEndDate,
                'supplier'              => $request->filled('supplier_id') ? ($suppliers->find($request->supplier_id)->name ?? 'N/A') : null,
                'customer'              => $request->filled('customer_id') ? ($customers->find($request->customer_id)->first_name . ' ' . $customers->find($request->customer_id)->last_name ?? 'N/A') : null,
                'product'               => $request->filled('product_id') ? ($products->find($request->product_id)->name ?? 'N/A') : null,
                'category'              => $request->filled('category_id') ? ($categories->find($request->category_id)->name ?? 'N/A') : null,
                'search'                => $request->query('search')
            ];

            return view('reports.stockin_stockout', compact('movements', 'suppliers', 'customers', 'products', 'categories', 'total_stock_in', 'total_stock_out', 'net_stock', 'request', 'filterDetails'));
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error fetching stock in/out report data: ' . $e->getMessage());
            return view('reports.stockin_stockout', [
                'movements'         => collect([]),
                'suppliers'         => collect([]),
                'customers'         => collect([]),
                'products'          => collect([]),
                'categories'        => collect([]),
                'total_stock_in'    => 0,
                'total_stock_out'   => 0,
                'net_stock'         => 0,
                'request'           => $request,
                'error'             => 'មានបញ្ហាក្នុងការទាញទិន្នន័យ។ សូមទាក់ទងអ្នកគ្រប់គ្រង។',
                'filterDetails'     => []
            ]);
        }
    }
}
