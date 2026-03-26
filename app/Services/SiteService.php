<?php

namespace App\Services;
use App\Models\Category;
use App\Models\Product;
use App\Models\StoreLocation;
use App\Models\Customer;
use App\Models\Printer;
class SiteService
{
    public function getAllCategories()
    {
        $categories = Category::orderBy('code')->get();
        if ($categories->isNotEmpty()) {
            return $categories;
        }
        return false;
    }
    public function getAllProducts()
    {
        $products = Product::orderBy('name')->get();
        if ($products->isNotEmpty()) {
            return $products;
        }
        return false;
    }
    public function getAllSales()
    {
        $products  = Sale::orderBy('name')->get();
        if ($products->isNotEmpty()) {
            return $products;
        }
        return false;
    }
}