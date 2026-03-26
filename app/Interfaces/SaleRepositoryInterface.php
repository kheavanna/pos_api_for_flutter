<?php

namespace App\Interfaces;

use Illuminate\Http\Request;

interface SaleRepositoryInterface
{
    public function getAllSales(Request $request);
    public function getSaleById($saleId);
    public function createSale(array $saleDetails);
    public function updateSale($saleId, array $newDetails);
    public function deleteSale($saleId);
}