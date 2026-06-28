    @extends('layouts.app')

    @section('title','Companies')

    @section('content')

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h2 class="fw-bold mb-1">
                    Companies
                </h2>

                <small class="text-muted">
                    Manage all customer companies
                </small>

            </div>

            <a href="{{ route('companies.create') }}"
            class="btn btn-primary">

                <i class="bi bi-plus-circle"></i>

                Add Company

            </a>

        </div>

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <form method="GET" action="{{ route('companies.index') }}">

                    <div class="row mb-3">

                        <div class="col-md-4">

                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                class="form-control"
                                placeholder="Search Company...">

                        </div>

                        <div class="col-md-2">

                            <button class="btn btn-primary">

                                <i class="bi bi-search"></i>

                                Search

                            </button>

                        </div>

                    </div>

                </form>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">

                        <tr>

                            <th>Code</th>

                            <th>Company</th>

                            <th>Email</th>

                            <th>Country</th>

                            <th>Status</th>

                            <th width="180">
                                Action
                            </th>

                        </tr>

                        </thead>

                        <tbody>

                        @forelse($companies as $company)

                            <tr>

                                <td>

                                    {{ $company->company_code }}

                                </td>

                                <td>

                                    <strong>

                                        {{ $company->company_name }}

                                    </strong>

                                </td>

                                <td>

                                    {{ $company->email }}

                                </td>

                                <td>

                                    {{ $company->country }}

                                </td>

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

                                <td>

                                <a href="{{ route('companies.show', $company->id) }}"
                                class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('companies.edit', $company->id) }}"
                                class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('companies.destroy',$company) }}"
                                    method="POST"
                                    class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure you want to delete this company?')">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="text-center py-5">

                                    <i class="bi bi-building fs-1 text-secondary"></i>

                                    <h5 class="mt-3">
                                        No Companies Found
                                    </h5>

                                    <p class="text-muted">
                                        Click "Add Company" to create your first company.
                                    </p>

                                </td>

                            </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="mt-3">

                    {{ $companies->links() }}

                </div>

            </div>

        </div>

    </div>

    @endsection