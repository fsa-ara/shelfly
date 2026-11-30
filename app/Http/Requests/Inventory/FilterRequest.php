<?php

namespace App\Http\Requests\Inventory;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class FilterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'brands' => [
                'array',
            ],
            'brands.*' => [
                'exists:products,brand',
            ],
            'categories' => [
                'array',
            ],
            'categories.*' => [
                'exists:categories,id',
            ],
            'expiration_date' => [
                'array',
            ],
            'expiration_date.*' => [
                'in:today,soon,expired',
            ],
            'storage_area' => [
                'array',
            ],
            'storage_area.*' => [
                'exists:inventories,storage_area',
            ],
        ];
    }
}
