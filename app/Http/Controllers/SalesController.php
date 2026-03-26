<?php

namespace App\Http\Controllers;

use App\Services\SaleService;
use App\Services\CategoryService;
use App\Services\ProductService;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    protected $saleService;
    protected $categoryService;
    protected $productService;

    public function __construct(SaleService $saleService,CategoryService $categoryService, ProductService $productService) {
        $this->saleService = $saleService;
        $this->categoryService = $categoryService;
        $this->productService = $productService;
    }
    public function index(Request $request)
    {
        $sales = $this->saleService->getSalesList($request);
        return view('sales.index', compact('sales'));
    }
    public function create()
    {
        $categories = $this->categoryService->getAllCategories();
        $products = \App\Models\Products::where('active', true)
            ->where('qty', '>', 0)
            ->get();
        $customers = \App\Models\Customer::where('is_active', true)->get();
        return view('pos.index', compact('customers', 'products', 'categories'));
    }
    public function store(Request $request)
    {
           $validated = $request->validate([
                'sale_date'   => 'required|date',
                'customer_id' => 'required|exists:customers,id',
                'products'    => 'required|array',
                'grandTotal'  => 'required|numeric',
            ]);
            $sale = $this->saleService->processSale($validated);
    }
}