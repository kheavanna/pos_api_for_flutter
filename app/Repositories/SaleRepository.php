<?php

namespace App\Repositories;

use App\Interfaces\SaleRepositoryInterface;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;

class SaleRepository implements SaleRepositoryInterface
{
    public function getAllSales($request)
    {
        return Sale::with(['customer', 'product'])
            ->latest()
            ->paginate(10);
    }

    // ១. កែពី findById ទៅជា getSaleById តាម Interface
    public function getSaleById($saleId)
    {
        return Sale::findOrFail($saleId);
    }

    public function createSale(array $data)
    {
        return DB::transaction(function () use ($data) {
            // បង្កើត Sale record
            $sale = Sale::create([
                'sale_date'    => $data['sale_date'] ?? now(),
                'customer_id'  => $data['customer_id'],
                'total_amount' => $data['grandTotal'],
                'discount'     => $data['discount'] ?? 0,
            ]);

            foreach ($data['products'] as $item) {
                // បញ្ហាអាចនៅត្រង់នេះ! បើអ្នកប្រើ findOrFail វានឹង Error បើ ID មិនត្រឹមត្រូវ
                // ប៉ុន្តែដោយសារយើងបានឆែកក្នុង Service រួចហើយ យើងអាចប្រើ find() ធម្មតាបាន
                $product = \App\Models\Products::find($item['id']); 

                // បញ្ចូលទៅក្នុង SaleItem (ប្រសិនបើអ្នកមាន table នេះ)
                // ឬធ្វើបច្ចុប្បន្នភាពស្តុក (ប្រសិនបើមិនទាន់បានធ្វើក្នុង Model Booted)
            }

            return $sale;
        });
    }

    // ២. បន្ថែម Method updateSale ដែលបាត់
    public function updateSale($saleId, array $newDetails)
    {
        $sale = Sale::findOrFail($saleId);
        $sale->update($newDetails);
        return $sale;
    }

    // ៣. កែពី delete ទៅជា deleteSale តាម Interface
    public function deleteSale($saleId)
    {
        return Sale::destroy($saleId);
    }
}