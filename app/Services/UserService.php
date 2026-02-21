<?php

namespace App\Services;
use App\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\DB;
class UserService
{
    protected $repository;

    public function __construct(UserRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getUserList($perPage = 10)
    {
        return $this->repository->getAllPaginated($perPage);
    }
    public function getUserById($id) {
        return $this->repository->findById($id);
    }
    public function handleStoreUser(array $data)
    {
        return DB::transaction(function () use ($data) {
            $data['active'] = isset($data['active']) ? 1 : 0;
            return $this->repository->create($data);
        });
    }
    public function handleUpdateUser($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $data['active'] = isset($data['active']) ? 1 : 0;
            return $this->repository->update($id, $data);
        });
    }

    public function handleDeleteUser($id)
    {
        return DB::transaction(function () use ($id) {
            return $this->repository->delete($id);
        });
    }
}
