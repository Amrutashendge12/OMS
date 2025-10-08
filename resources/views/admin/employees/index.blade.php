@extends('admin.layouts.app')

@section('content')
<div class="page-content">
    <div class="page-content-wrapper border">
        <!-- Title -->
        <div class="row">
            <div class="col-12">
                <h1 class="h3 mb-2 mb-sm-0">Employees</h1>
            </div>
        </div>

        <!-- Card START -->
        <div class="card bg-transparent">
            <!-- Card header START -->
            <div class="card-header bg-transparent border-bottom px-0">
                <div class="row g-3 align-items-center justify-content-between">
                    <!-- Search bar -->
                    <div class="col-md-8">
                        <form class="rounded position-relative" method="GET" action="">
                            <input class="form-control bg-transparent" type="search" name="search" placeholder="Search employees..." value="{{ request('search') }}">
                            <button class="bg-transparent p-2 position-absolute top-50 end-0 translate-middle-y border-0 text-primary-hover text-reset" type="submit">
                                <i class="fas fa-search fs-6"></i>
                            </button>
                        </form>
                    </div>

                    <!-- Create button -->
                     @if(Auth::check() && Auth::user()->role === 'hr')
                        <div class="col-md-3 text-end">
                            <a href="{{ route('employees.create') }}" class="btn btn-sm btn-primary mb-0">Create a Employees</a>
                        </div>
                    @endif
                </div>
            </div>
            <!-- Card header END -->

            <!-- Card body START -->
            <div class="card-body px-0">
                <div class="table-responsive border-0">
                    <table class="table table-dark-gray align-middle p-4 mb-0 table-hover">
                        <thead>
                            <tr>
                                <th scope="col" class="border-0">Profile</th>
                                <th scope="col" class="border-0">Email</th>
                                <th scope="col" class="border-0">Mobile No</th>
                                <th scope="col" class="border-0">Role</th>
                                <th scope="col" class="border-0">Status</th>
                                
                                @if(Auth::check() && Auth::user()->role === 'hr')
                                <th scope="col" class="border-0 rounded-end">Actions</th>
                                 @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($employees as $employee)
                                <tr>
                                    <td>
                                        @if($employee->user->profile)
                                            <img src="{{ asset($employee->user->profile) }}" alt="Profile" width="40" height="40" class="rounded-circle">
                                        @else
                                            <img src="{{ asset('images/default.png') }}" width="40" height="40" class="rounded-circle" alt="No Image">
                                        @endif
                                        {{ $employee->user->name }}
                                    </td>
                                    <td>{{ $employee->user->email }}</td>
                                    <td>{{ $employee->user->mobile_no ?? '-' }}</td>
                                    <td><span class="badge bg-info">{{ ucfirst($employee->user->role) }}</span></td>
                                    <td>
                                        @if($employee->user->status)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                       @if(Auth::check() && Auth::user()->role === 'hr')
                                        <a href="{{ route('employees.edit' , $employee->employee_id) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('employees.destroy', $employee->employee_id) }}" method="POST" class="d-inline delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                       @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No employees found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- Card body END -->
        </div>
    </div>
</div>

<script>
    // SweetAlert confirmation on delete
    document.addEventListener('DOMContentLoaded', function () {
        const forms = document.querySelectorAll('.delete-form');
        forms.forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault(); // prevent immediate submit
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This user will be deleted!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>
@endsection
