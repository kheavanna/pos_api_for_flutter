<?php
namespace App\Repositories;

use App\Interfaces\CategoryRepositoryInterface;
use App\Models\Category;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function getAllPaginated($perPage = 15, $search = null)
    {
        $query = Category::query();
        if (!empty($search)) {
            $query->where('name', 'LIKE', '%' . $search . '%')
                  ->orWhere('note', 'LIKE', '%' . $search . '%');
        }
        return $query->latest()->paginate($perPage);
    }
    public function all() {
        return Category::all();
    }
    public function findById($id) {
        return Category::findOrFail($id);
    }

    public function create(array $details) {
        return Category::create($details);
    }

    public function update($id, array $details) {
        $category = Category::findOrFail($id);
        $category->update($details);
        return $category;
    }

    public function delete($id) {
        return Category::destroy($id);
    }
}
