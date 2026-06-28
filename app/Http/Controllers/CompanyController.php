<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Http\Requests\StoreCompanyRequest;
use App\Services\CompanyService;

class CompanyController extends Controller
{
    protected CompanyService $companyService;

    public function __construct(CompanyService $companyService)
    {
        $this->companyService = $companyService;
    }

    public function index()
    {
        $search = request('search');

        $companies = Company::when($search, function ($query) use ($search) {

                $query->where('company_name', 'like', "%{$search}%")
                    ->orWhere('company_code', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");

            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('companies.index', compact('companies', 'search'));
    }

    public function create()
    {
        return view('companies.create');
    }

    public function store(StoreCompanyRequest $request)
    {
        $this->companyService->create($request->validated());

        return redirect()
            ->route('companies.index')
            ->with('success','Company Created Successfully');
    }
    public function show(Company $company)
    {
        return view('companies.show', compact('company'));
    }
    public function edit(Company $company)
    {
        return view('companies.edit', compact('company'));
    }

    public function update(StoreCompanyRequest $request, Company $company)
    {
        $this->companyService->update(
            $company,
            $request->validated()
        );

        return redirect()
            ->route('companies.index')
            ->with('success', 'Company Updated Successfully.');
    }
    public function destroy(Company $company)
    {
        $this->companyService->delete($company);

        return redirect()
            ->route('companies.index')
            ->with('success', 'Company Deleted Successfully.');
    }
}