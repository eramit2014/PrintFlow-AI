<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [

            'company_id'=>'required|exists:companies,id',

            'first_name'=>'required|max:100',

            'last_name'=>'nullable|max:100',

            'designation'=>'nullable|max:100',

            'department'=>'nullable|max:100',

            'email'=>'nullable|email',

            'phone'=>'nullable|max:30',

            'mobile'=>'nullable|max:30',

            'whatsapp'=>'nullable|max:30',

            'notes'=>'nullable',

            'status'=>'nullable'

        ];
    }
}
