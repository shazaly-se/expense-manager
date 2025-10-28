<?php

namespace Modules\Expenses\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Expenses\Enums\ExpenseCategory;

class UpdateExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|string|max:255',
            'amount' => 'sometimes|numeric|min:0.01',
            'category' => 'sometimes|in:' . implode(',', ExpenseCategory::values()),
            'expense_date' => 'sometimes|date',
            'notes' => 'nullable|string',
        ];
    }
}