@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Teacher Details</h2>

    <div class="card">
        <div class="card-body">

            <h4 class="mb-4">
                {{ $teacher->first_name }} {{ $teacher->last_name }}
            </h4>

            <table class="table table-bordered">

                <tr>
                    <th>School</th>
                    <td>{{ $teacher->school->name }}</td>
                </tr>


                <tr>
                    <th>First Name</th>
                    <td>{{ $teacher->first_name }}</td>
                </tr>

                <tr>
                    <th>Last Name</th>
                    <td>{{ $teacher->last_name }}</td>
                </tr>

                <tr>
                    <th>CNIC Number</th>
                    <td>{{ $teacher->cnic_number }}</td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>{{ $teacher->email }}</td>
                </tr>

                <tr>
                    <th>Phone Number</th>
                    <td>{{ $teacher->phone_number }}</td>
                </tr>

                <tr>
                    <th>Address</th>
                    <td>{{ $teacher->address }}</td>
                </tr>

                <tr>
                    <th>City</th>
                    <td>{{ $teacher->city }}</td>
                </tr>

                <tr>
                    <th>Province</th>
                    <td>{{ $teacher->province }}</td>
                </tr>

                <tr>
                    <th>Postal Code</th>
                    <td>{{ $teacher->postal_code }}</td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>
                        @if($teacher->status == 1)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Created At</th>
                    <td>{{ $teacher->created_at->format('d-M-Y h:i A') }}</td>
                </tr>

                <tr>
                    <th>Updated At</th>
                    <td>{{ $teacher->updated_at->format('d-M-Y h:i A') }}</td>
                </tr>

            </table>

            <a href="{{ route('teachers.index') }}" class="btn btn-secondary mt-3">
                Back to List
            </a>

        </div>
    </div>
</div>
@endsection
