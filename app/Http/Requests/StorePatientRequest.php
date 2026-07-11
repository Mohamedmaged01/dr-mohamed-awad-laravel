<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'firstNameAr' => ['required', 'string', 'max:100'],
            'lastNameAr' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'phoneAlt' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'dateOfBirth' => ['nullable', 'date'],
            'nationalId' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:2000'],
            'bloodType' => ['nullable', 'string', 'max:5'],
            'emergencyContact' => ['nullable', 'string', 'max:100'],
        ];
    }
}
