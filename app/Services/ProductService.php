<?php

namespace App\Services;

use App\Interfaces\ProductRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use App\Imports\ProductsImport;
use Maatwebsite\Excel\Facades\Excel;
class ProductService
{
    protected $repository;
    public function __construct(ProductRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function handleStoreProduct(array $data, $imageFile = null)
    {
        return DB::transaction(function () use ($data, $imageFile) {
            if ($imageFile) {
                $filename = time() . '_' . $imageFile->getClientOriginalName();
                $imageFile->move(public_path('uploads/products'), $filename);
                $data['image'] = 'uploads/products/' . $filename;
            }
            return $this->repository->create($data);
        });
    }
    public function createstoresproduct(array $data, $imageFile = '')
    {
        return DB::transaction(function () use ($data, $imageFile){
            if ($imageFile) {
                $filename = time() . '_' . $imageFile->getClientOriginalName();
                $imageFile->move(public_path('uploads/products'), $filename);
                $data['image'] = 'uploads/products' . $filename;
            }
        });
       return $this->repository->create($data);
    }
    public function handleUpdateProduct($id, array $data, $imageFile = null)
    {
        return DB::transaction(function () use ($id, $data, $imageFile) {
            $product = $this->repository->findById($id);

            if ($imageFile) {
                if ($product->image && File::exists(public_path($product->image))) {
                    File::delete(public_path($product->image));
                }

                $filename = time() . '_' . $imageFile->getClientOriginalName();
                $imageFile->move(public_path('uploads/products'), $filename);
                $data['image'] = 'uploads/products/' . $filename;
            }

            return $this->repository->update($id, $data);
        });
    }

    public function deleteProduct($id)
    {
        $product = $this->repository->findById($id);
        if ($product->image && File::exists(public_path($product->image))) {
            File::delete(public_path($product->image));
        }
        return $this->repository->delete($id);
    }
    public function getProductList($search, $perPage)
    {
        return $this->repository->getAllPaginated($perPage, $search);
    }
    public function getProductById($id)
    {
        return $this->repository->findById($id);
    }
    public function importProducts($file)
    {
        return Excel::import(new ProductsImport, $file);
    }
}
