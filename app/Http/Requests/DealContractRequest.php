<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DealContractRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'contracts' => ['required', 'array', 'min:1'],
            'contracts.*' => [
                'file',
                'max:10240',
                'mimes:pdf,jpg,jpeg,png,gif,webp,doc,docx',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'contracts.required' => 'Please select at least one file to upload.',
            'contracts.*.mimes' => 'Allowed formats: PDF, images, Word documents.',
            'contracts.*.max' => 'Each file must not exceed 10 MB.',
        ];
    }
}
