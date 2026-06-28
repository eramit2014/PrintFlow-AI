@extends('layouts.app')

@section('title','Create Contact')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold">Create Contact</h2>
        <small class="text-muted">Add customer contact</small>
    </div>

    <a href="{{ route('contacts.index') }}" class="btn btn-secondary">
        Back
    </a>

</div>

<div class="card shadow-sm border-0">

<div class="card-body">

<form action="{{ route('contacts.store') }}" method="POST">

@csrf

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">Company</label>

<select name="company_id" class="form-select">

<option value="">Select Company</option>

@foreach($companies as $company)

<option value="{{ $company->id }}">

{{ $company->company_name }}

</option>

@endforeach

</select>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Designation</label>

<input type="text"
name="designation"
class="form-control">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">First Name</label>

<input type="text"
name="first_name"
class="form-control">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Last Name</label>

<input type="text"
name="last_name"
class="form-control">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Department</label>

<input type="text"
name="department"
class="form-control">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Email</label>

<input type="email"
name="email"
class="form-control">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Phone</label>

<input type="text"
name="phone"
class="form-control">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Mobile</label>

<input type="text"
name="mobile"
class="form-control">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">WhatsApp</label>

<input type="text"
name="whatsapp"
class="form-control">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Primary Contact</label>

<select name="is_primary" class="form-select">

<option value="1">Yes</option>

<option value="0" selected>No</option>

</select>

</div>

<div class="col-md-12 mb-3">

<label class="form-label">Notes</label>

<textarea
name="notes"
rows="4"
class="form-control"></textarea>

</div>

<div class="col-md-12">

<button class="btn btn-primary">

Save Contact

</button>

</div>

</div>

</form>

</div>

</div>

@endsection