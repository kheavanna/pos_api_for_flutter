<?php

namespace App\Imports;

use App\Models\Products;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Products([
            'name'        => $row['name'],
            'desc'        => $row['description'] ?? $row['desc'] ?? null,
            'category_id' => $row['category_id'],
            'unit_id'     => $row['unit_id'],
            'cost'        => $row['cost'] ?? 0,
            'price'       => $row['price'] ?? 0,
            'qty'         => $row['qty'] ?? $row['quantity'] ?? 0,
            'active'      => $row['active'] ?? 1,
        ]);
    }
}