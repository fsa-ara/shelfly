<?php

namespace App\Http\Requests\Inventory\User;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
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
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
            'expiration_date' => [
                'nullable',
                Rule::date()
                    ->afterOrEqual(today()),
            ],
            'storage_area_id' => [
                'nullable',
                'integer',
                Rule::exists('storage_areas', 'id')
                    ->where('user_id', Auth::id()),
            ],
        ];
    }
}
