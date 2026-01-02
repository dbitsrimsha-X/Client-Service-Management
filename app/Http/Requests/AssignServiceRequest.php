<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssignServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_id'   => ['required', 'integer', 'exists:clients,id'],
            'service_id'  => ['required_without:service_ids', 'nullable', 'integer', 'exists:services,id'],
            'service_ids' => ['required_without:service_id', 'array'],
            'service_ids.*' => ['integer', 'exists:services,id'],
            'start_date'  => ['required', 'date']
        ];
    }

    public function messages(): array
    {
        return [
            'service_id.required_without'  => 'Select at least one service.',
            'service_ids.required_without' => 'Select at least one service.',
        ];
    }
}
