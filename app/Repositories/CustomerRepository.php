<?php

namespace App\Repositories;

use App\Interfaces\CustomerRepositoryInterface;
use App\Models\Customer;

class CustomerRepository implements CustomerRepositoryInterface
{
    public function getAllPaginated($perPage = 15, $search = null)
    {
        $query = Customer::query();
        if (!empty($search)) {
            $query->where('first_name', 'like', "%$search%")
                ->orWhere('last_name', 'like', "%$search%")
                ->orWhere('email',     'like', "%$search%")
                ->orWhere('phone',     'like', "%$search%")
                ->orWhere('address',   'like', "%$search%");
        }
        return $query->latest()->paginate($perPage);
    }
    public function all()
    {
        return Customer::all();
    }
    public function findById($id)
    {
        return Customer::findOrFail($id);
    }

    public function create(array $details)
    {
        return Customer::create($details);
    }

    public function update($id, array $details)
    {
        $category = Customer::findOrFail($id);
        $category->update($details);
        return $category;
    }

    public function delete($id)
    {
        return Customer::destroy($id);
    }
}
