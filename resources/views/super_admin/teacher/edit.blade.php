@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Edit Teacher</h2>

    <form action="{{ route('teachers.update', $teacher->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-md-6 mb-3">
                <label>First Name</label>
                <input type="text" name="first_name" value="{{ $teacher->first_name }}" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Last Name</label>
                <input type="text" name="last_name" value="{{ $teacher->last_name }}" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>CNIC Number</label>
                <input type="text" name="cnic_number" value="{{ $teacher->cnic_number }}" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Email</label>
                <input type="email" name="email" value="{{ $teacher->email }}" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Phone Number</label>
                <input type="text" name="phone_number" value="{{ $teacher->phone_number }}" class="form-control">
            </div>

            <div class="col-md-12 mb-3">
                <label>Address</label>
                <textarea name="address" class="form-control">{{ $teacher->address }}</textarea>
            </div>

            <div class="col-md-4 mb-3">
                <label>City</label>
                <input type="text" name="city" value="{{ $teacher->city }}" class="form-control">
            </div>

            <div class="col-md-4 mb-3">
                <label>Province</label>
                <input type="text" name="province" value="{{ $teacher->province }}" class="form-control">
            </div>

            <div class="col-md-4 mb-3">
                <label>Postal Code</label>
                <input type="text" name="postal_code" value="{{ $teacher->postal_code }}" class="form-control">
            </div>

            <div class="col-md-4 mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="1" {{ $teacher->status == 1 ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ $teacher->status == 0 ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

        </div>

        <button class="btn btn-primary mt-3">Update Teacher</button>
        <a href="{{ route('teachers.index') }}" class="btn btn-secondary mt-3">Cancel</a>

    </form>
</div>
@endsection
