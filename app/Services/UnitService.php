<?php
namespace App\Services;

use App\Interfaces\UnitRepositoryInterface;
use Illuminate\Support\Facades\DB;

class UnitService
{
    protected $repository;

    public function __construct(UnitRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getUnitList($perPage = 10)
    {
        return $this->repository->getAllPaginated($perPage);

    }
    public function getAllUnits()
    {
        return $this->repository->getAll();
    }
    public function handleStoreUnit(array $data)
    {
        return DB::transaction(function () use ($data) {
            $data['active'] = isset($data['active']) ? 1 : 0;
            return $this->repository->create($data);
        });
    }

    public function handleUpdateUnit($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $data['active'] = isset($data['active']) ? 1 : 0;
            return $this->repository->update($id, $data);
        });
    }

    public function deleteUnit($id)
    {
        return $this->repository->delete($id);
    }
}
