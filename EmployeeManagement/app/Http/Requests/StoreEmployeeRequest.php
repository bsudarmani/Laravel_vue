<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
{

    public function authorize(): bool
    {
        return ture;
    }
    public function rules(): array
    {
        return [
        'user_id' => 'required|exists:users,id',
        'department' => 'required|string|max:255',
        'designation' => 'required|string|max:255',
        'phone' => 'nullable|string|max:20',
        'salary' => 'required|numeric|min:0',
        'joining_date' => 'nullable|date',
        ];
    }
}
