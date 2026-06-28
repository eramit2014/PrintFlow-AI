<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'company_name' => 'required|max:255',

            'company_type' => 'nullable|max:100',

            'email' => 'nullable|email',

            'phone' => 'nullable|max:30',

            'website' => 'nullable|url',

            'vat_number' => 'nullable|max:100',

            'billing_address' => 'nullable',

            'delivery_address' => 'nullable',

            'country' => 'required',

            'status' => 'required|boolean',

        ];
    }
}