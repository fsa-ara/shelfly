<?php

namespace App\Http\Requests\Inventory;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Override;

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
            'categories.*' => Rule::forEach(
                fn($value) => $value === 'uncategorized'
                    ? [Rule::in(['uncategorized'])]
                    : [Rule::exists('categories', 'id')]
            ),
            'storage_areas' => [
                'array',
            ],
            'storage_areas.*' => Rule::forEach(
                fn($value) => $value === 'unassigned'
                    ? [Rule::in(['unassigned'])]
                    : [
                        Rule::exists('storage_areas', 'id')
                            ->where('user_id', Auth::id())
                    ]
            ),
            'expiration_date' => [
                'array',
            ],
            'expiration_date.*' => [
                'in:undated,today,soon,expired',
            ],
        ];
    }

    #[Override]
    protected function getRedirectUrl(): string
    {
        return Auth::user()->role->admin
            ? route('admin.products')
            : route('user.products');
    }
}
