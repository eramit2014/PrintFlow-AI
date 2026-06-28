<?php

namespace App\Services;

use App\Models\Company;
use Illuminate\Support\Str;

class CompanyService
{
    public function create(array $data): Company
    {
        $lastCompany = Company::latest('id')->first();

        $nextNumber = $lastCompany ? $lastCompany->id + 1 : 1;

        $companyCode = 'CMP' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

        return Company::create([

            'uuid' => Str::uuid(),

            'company_code' => $companyCode,

            'company_name' => $data['company_name'],

            'company_type' => $data['company_type'] ?? null,

            'email' => $data['email'] ?? null,

            'phone' => $data['phone'] ?? null,

            'website' => $data['website'] ?? null,

            'vat_number' => $data['vat_number'] ?? null,

            'billing_address' => $data['billing_address'] ?? null,

            'delivery_address' => $data['delivery_address'] ?? null,

            'country' => $data['country'],

            'status' => $data['status'],

            'created_by' => null // बाद में Auth::id() करेंगे
        ]);
    }

    public function update(Company $company, array $data): Company
    {
        $company->update($data);

        return $company;
    }

    public function delete(Company $company): void
    {
        $company->delete();
    }
}