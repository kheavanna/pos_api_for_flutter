<?php
namespace App\Interfaces;

interface CategoryRepositoryInterface
{
    public function getAllPaginated($perPage, $search);
    public function findById($id);
    public function create(array $details);
    public function update($id, array $newDetails);
    public function delete($id);
}
