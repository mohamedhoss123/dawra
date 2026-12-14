<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BudgetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where('type', 'expense'),
            ],
            'amount' => ['required', 'numeric', 'min:1', 'max:1000000'],
            'alert_threshold' => ['nullable', 'integer', 'between:50,100'],
            'period' => ['required', 'date_format:Y-m'],
        ];
    }
}
