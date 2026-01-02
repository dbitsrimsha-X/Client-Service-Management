<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClientRequest extends FormRequest
{
    public function authorize()
    {
        return true; // allow
    }

    public function rules()
    {
        $clientId = $this->route('client')->id;

        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email,' . $clientId,
            'contact' => 'nullable|string|max:50',
            'registration_date' => 'nullable|date',
        ];
    }
}
