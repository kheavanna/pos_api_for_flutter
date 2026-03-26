<?php

namespace App\Services;

use App\Interfaces\SaleRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\Products;
use Exception;

class SaleService
{
    protected $saleRepository;

    public function __construct(SaleRepositoryInterface $saleRepository)
    {
        $this->saleRepository = $saleRepository;
    }

    public function processSale(array $data)
    {
        foreach ($data['products'] as $item) {
           $product = \App\Models\Products::find($item['id']);
            if (!$product) {
                throw new \Exception("រកមិនឃើញផលិតផលដែលមាន ID: " . $item['id']);
            }
            if ($product->qty < $item['quantity']) {
                throw new \Exception("ផលិតផល {$product->name} មិនមានស្តុកគ្រប់គ្រាន់ទេ!");
            }
        }
        return $this->saleRepository->createSale($data);
    }
    public function getSalesList($request)
    {
        return $this->saleRepository->getAllSales($request);
    }
}