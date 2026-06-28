@extends('layouts.app')

@section('title','Edit Company')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold">Edit Company</h2>
            <small class="text-muted">Update company information</small>
        </div>

        <a href="{{ route('companies.index') }}" class="btn btn-secondary">
            Back
        </a>

    </div>

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <form action="{{ route('companies.update',$company) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Company Name</label>

                        <input
                            type="text"
                            name="company_name"
                            value="{{ old('company_name',$company->company_name) }}"
                            class="form-control">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Company Type</label>

                        <input
                            type="text"
                            name="company_type"
                            value="{{ old('company_type',$company->company_type) }}"
                            class="form-control">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Email</label>

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email',$company->email) }}"
                            class="form-control">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Phone</label>

                        <input
                            type="text"
                            name="phone"
                            value="{{ old('phone',$company->phone) }}"
                            class="form-control">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Website</label>

                        <input
                            type="url"
                            name="website"
                            value="{{ old('website',$company->website) }}"
                            class="form-control">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>VAT Number</label>

                        <input
                            type="text"
                            name="vat_number"
                            value="{{ old('vat_number',$company->vat_number) }}"
                            class="form-control">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Country</label>

                        <select name="country" class="form-select">

                            <option value="United Kingdom"
                                {{ $company->country=='United Kingdom'?'selected':'' }}>
                                United Kingdom
                            </option>

                            <option value="Germany"
                                {{ $company->country=='Germany'?'selected':'' }}>
                                Germany
                            </option>

                            <option value="France"
                                {{ $company->country=='France'?'selected':'' }}>
                                France
                            </option>

                            <option value="Netherlands"
                                {{ $company->country=='Netherlands'?'selected':'' }}>
                                Netherlands
                            </option>

                        </select>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Status</label>

                        <select name="status" class="form-select">

                            <option value="1"
                                {{ $company->status ? 'selected':'' }}>
                                Active
                            </option>

                            <option value="0"
                                {{ !$company->status ? 'selected':'' }}>
                                Inactive
                            </option>

                        </select>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Billing Address</label>

                        <textarea
                            name="billing_address"
                            rows="4"
                            class="form-control">{{ old('billing_address',$company->billing_address) }}</textarea>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Delivery Address</label>

                        <textarea
                            name="delivery_address"
                            rows="4"
                            class="form-control">{{ old('delivery_address',$company->delivery_address) }}</textarea>

                    </div>

                </div>

                <hr>

                <button class="btn btn-primary">

                    <i class="bi bi-check-circle"></i>

                    Update Company

                </button>

            </form>

        </div>

    </div>

</div>

@endsection