<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\Customer;
use App\Models\Category;
use App\Models\Sale;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts      = Products::count();
        $totalUsers         = Customer::count();
        $totalCategories    = Category::count();
        $totalProductValue  = Sale::sum('total_amount') ?? 0;
        $totalProductPrice  = Products::sum('price') ?? 0;
        $salesData = Sale::selectRaw('MONTH(created_at) as month, SUM(total_amount) as total')
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $labels = array_map(function ($month) {
            return \DateTime::createFromFormat('!m', $month)->format('M');
        }, array_keys($salesData));
        $salesValues = array_values($salesData);
        if (empty($labels)) {
            $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
            $salesValues = [65000, 59000, 80000, 81000, 56000, 75000];
        }
        return view('dashboard.index', compact(
                    'totalProducts',
                    'totalUsers',
                    'totalCategories',
                    'totalProductValue',
                    'totalProductPrice',
                    'labels',
                    'salesValues'
                ));
    }
}
