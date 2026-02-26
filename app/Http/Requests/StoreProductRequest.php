<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'unit_id'     => 'required|exists:unit,id',
            'cost'        => 'required|numeric|min:0',
            'price'       => 'required|numeric|min:0',
            'qty'         => 'nullable|numeric|min:0',
            'active'      => 'nullable|boolean',
            'desc'        => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }
}
