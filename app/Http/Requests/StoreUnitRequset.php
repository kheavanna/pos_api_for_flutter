<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUnitRequset extends FormRequest
{
    public function authorize() { return true; }
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:unit,name',
            'note' => 'nullable|string|max:1000',
        ];
    }
}
