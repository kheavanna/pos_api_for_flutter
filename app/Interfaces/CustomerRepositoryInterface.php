<?php

namespace App\Interfaces;

interface CustomerRepositoryInterface
{
    public function getAllPaginated($perPage, $search);
    public function findById($id);
    public function create(array $details);
    public function update($id, array $newDetails);
    public function delete($id);
}
