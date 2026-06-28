@extends('layouts.app')

@section('title','Create Company')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">
                Create Company
            </h2>

            <p class="text-muted mb-0">
                Add a new customer company
            </p>

        </div>

        <a href="{{ route('companies.index') }}"
           class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>

            Back

        </a>

    </div>


    <div class="card shadow-sm border-0">

        <div class="card-body">

            <form action="{{ route('companies.store') }}"
                  method="POST">

                @csrf


                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Company Name *
                        </label>

                        <input
                            type="text"
                            name="company_name"
                            value="{{ old('company_name') }}"
                            class="form-control @error('company_name') is-invalid @enderror">

                        @error('company_name')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                        @enderror

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Company Type
                        </label>

                        <input
                            type="text"
                            name="company_type"
                            value="{{ old('company_type') }}"
                            class="form-control">

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-control">

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Phone
                        </label>

                        <input
                            type="text"
                            name="phone"
                            value="{{ old('phone') }}"
                            class="form-control">

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Website
                        </label>

                        <input
                            type="url"
                            name="website"
                            value="{{ old('website') }}"
                            class="form-control">

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            VAT Number
                        </label>

                        <input
                            type="text"
                            name="vat_number"
                            value="{{ old('vat_number') }}"
                            class="form-control">

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Country
                        </label>

                        <select
                            name="country"
                            class="form-select">

                            <option>United Kingdom</option>

                            <option>Germany</option>

                            <option>France</option>

                            <option>Netherlands</option>

                        </select>

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Status
                        </label>

                        <select
                            name="status"
                            class="form-select">

                            <option value="1">
                                Active
                            </option>

                            <option value="0">
                                Inactive
                            </option>

                        </select>

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Billing Address
                        </label>

                        <textarea
                            name="billing_address"
                            rows="4"
                            class="form-control">{{ old('billing_address') }}</textarea>

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Delivery Address
                        </label>

                        <textarea
                            name="delivery_address"
                            rows="4"
                            class="form-control">{{ old('delivery_address') }}</textarea>

                    </div>

                </div>


                <hr>

                <button
                    class="btn btn-primary">

                    <i class="bi bi-check-circle"></i>

                    Save Company

                </button>


            </form>

        </div>

    </div>

</div>

@endsection