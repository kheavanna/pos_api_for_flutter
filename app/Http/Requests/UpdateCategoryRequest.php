<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules(): array
    {
        // Get the ID from the route parameter
        $id = $this->route('category');

        return [
            'code'  => 'required',
            'name'   => 'required|string|max:255',
            'active' => 'nullable|boolean',
            'note'   => 'nullable|string|max:1000',
        ];
    }
}
