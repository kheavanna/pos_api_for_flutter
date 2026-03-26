<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductSampleExport implements FromArray, WithHeadings
{
    public function headings(): array
    {
        return [
            'name',
            'desc',
            'category_id',
            'unit_id',
            'cost',
            'price',
            'qty',
            'active'
        ];
    }

    public function array(): array
    {
        return [
            [
                'Coca Cola', 
                'Soft drink 500ml', 
                '1', // Example Category ID
                '1', // Example Unit ID
                '0.45', 
                '0.60', 
                '100', 
                '1'
            ],
            [
                'Angkor Beer', 
                'Can 330ml', 
                '1', 
                '1', 
                '0.50', 
                '0.75', 
                '48', 
                '1'
            ],
        ];
    }
}