<?php

namespace App\Services;

use App\Interfaces\CategoryRepositoryInterface;
use Illuminate\Support\Facades\DB;

class CategoryService
{
    protected $repository;

    public function __construct(CategoryRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getCategoryList($search = null, $perPage = 10)
    {
        return $this->repository->getAllPaginated($perPage, $search);
    }
    public function getAllCategories()
    {
        // return $this->repository->all();
    }
    public function storeCategory(array $data)
    {
        return DB::transaction(fn() => $this->repository->create($data));
    }

    public function updateCategory($id, array $data)
    {
        return DB::transaction(fn() => $this->repository->update($id, $data));
    }

    public function deleteCategory($id)
    {
        return $this->repository->delete($id);
    }
}
