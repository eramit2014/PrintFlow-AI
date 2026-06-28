@extends('layouts.app')

@section('title','Company Details')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm">

        <div class="card-header d-flex justify-content-between">

            <h4>Company Details</h4>

            <a href="{{ route('companies.index') }}"
               class="btn btn-secondary">

                Back

            </a>

        </div>

        <div class="card-body">

            <table class="table">

                <tr>
                    <th width="220">Company Code</th>
                    <td>{{ $company->company_code }}</td>
                </tr>

                <tr>
                    <th>Company Name</th>
                    <td>{{ $company->company_name }}</td>
                </tr>

                <tr>
                    <th>Company Type</th>
                    <td>{{ $company->company_type }}</td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>{{ $company->email }}</td>
                </tr>

                <tr>
                    <th>Phone</th>
                    <td>{{ $company->phone }}</td>
                </tr>

                <tr>
                    <th>Website</th>
                    <td>{{ $company->website }}</td>
                </tr>

                <tr>
                    <th>VAT Number</th>
                    <td>{{ $company->vat_number }}</td>
                </tr>

                <tr>
                    <th>Country</th>
                    <td>{{ $company->country }}</td>
                </tr>

                <tr>
                    <th>Status</th>

                    <td>

                        @if($company->status)

                            <span class="badge bg-success">
                                Active
                            </span>

                        @else

                            <span class="badge bg-danger">
                                Inactive
                            </span>

                        @endif

                    </td>

                </tr>

                <tr>
                    <th>Billing Address</th>
                    <td>{{ $company->billing_address }}</td>
                </tr>

                <tr>
                    <th>Delivery Address</th>
                    <td>{{ $company->delivery_address }}</td>
                </tr>

            </table>

        </div>

    </div>

</div>

@endsection