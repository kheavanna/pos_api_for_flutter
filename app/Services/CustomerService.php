<?php

namespace App\Services;

use App\Interfaces\CustomerRepositoryInterface;
use Illuminate\Support\Facades\DB;

class CustomerService
{
    protected $repository;

    public function __construct(CustomerRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    // public function getCategoryList($search = null, $perPage = 10)
    // {
    //     return $this->repository->getAllPaginated($perPage, $search);
    // }
    public function getAllCustomer()
    {
        return $this->repository->all();
    }
    public function storeCustomer(array $data)
    {
        return DB::transaction(fn() => $this->repository->create($data));
    }

    public function updateCustomer($id, array $data)
    {
        return DB::transaction(fn() => $this->repository->update($id, $data));
    }
    public function getCustomerById($id)
    {
        return $this->repository->findById($id);
    }
    public function deleteCustomer($id)
    {
        return $this->repository->delete($id);
    }
}
