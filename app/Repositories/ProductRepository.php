<?php

namespace App\Repositories;

use App\Interfaces\ProductRepositoryInterface;
use App\Models\Products;

class ProductRepository implements ProductRepositoryInterface
{
    public function getAllPaginated($perPage = 15, $search = null)
    {
        return Products::with(['category', 'unit'])
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('desc', 'LIKE', "%{$search}%");
            })
            ->latest()
            ->paginate($perPage);
    }

    public function findById($id)
    {
        return Products::findOrFail($id);
    }

    public function create(array $details)
    {
        return Products::create($details);
    }

    public function update($id, array $details)
    {
        $product = Products::findOrFail($id);
        $product->update($details);
        return $product->fresh();
    }

    public function delete($id)
    {
        return Products::destroy($id);
    }
}
