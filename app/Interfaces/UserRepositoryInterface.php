<?php

namespace App\Interfaces;

interface UserRepositoryInterface
{
    public function getAll($perPage);
    public function getById($id);
    public function create(array $details);
    public function update($id, array $newDetails);
    public function delete($id);
}
