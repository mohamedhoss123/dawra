<?php

namespace App\Http\Requests;

use App\Enums\Recurrence;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBillRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:1000000'],
            'due_date' => ['required', 'date'],
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')],
            'recurrence' => ['required', Rule::enum(Recurrence::class)],
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }
}
