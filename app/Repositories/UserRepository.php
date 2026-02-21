<?php

namespace App\Repositories;

use App\Interfaces\UserRepositoryInterface;
use App\Models\User;

class UserRepository implements UserRepositoryInterface
{
    // Renamed from getAllPaginated to getAll to satisfy the Interface
    public function getAll($perPage = 15)
    {
        return User::latest()->paginate($perPage);
    }

    // Renamed from findById to getById to satisfy the Interface
    public function getById($id)
    {
        return User::findOrFail($id);
    }

    public function create(array $details)
    {
        return User::create($details);
    }

    public function update($id, array $newDetails)
    {
        $user = User::findOrFail($id);
        $user->update($newDetails);
        return $user;
    }

    public function delete($id)
    {
        return User::destroy($id);
    }
}
