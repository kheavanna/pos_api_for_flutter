<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code'  => 'required',
            'name'   => 'required|string|max:255',
            'active' => 'nullable|boolean',
            'note'   => 'nullable|string|max:1000',
        ];
    }
}
