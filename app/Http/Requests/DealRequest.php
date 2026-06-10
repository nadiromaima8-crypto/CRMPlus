<?php

namespace App\Http\Requests;

use App\Enums\DealStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DealRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'client_id' => ['nullable', 'exists:clients,id'],
            'value' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::enum(DealStatus::class)],
            'contracts' => ['nullable', 'array'],
            'contracts.*' => ['file', 'max:10240', 'mimes:pdf,jpg,jpeg,png,gif,webp,doc,docx'],
        ];
    }
}
