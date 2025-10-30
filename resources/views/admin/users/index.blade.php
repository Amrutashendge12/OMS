@extends('admin.layouts.app')

@section('content') 

<div class="page-content"> 
    <div class="page-content-wrapper border">  

        <!-- Title -->
        <div class="row">
            <div class="col-12">
                <h1 class="h3 mb-2 mb-sm-0">Users</h1>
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
                            <input class="form-control bg-transparent" type="search" name="search" placeholder="Search users..." value="{{ request('search') }}">
                            <button class="bg-transparent p-2 position-absolute top-50 end-0 translate-middle-y border-0 text-primary-hover text-reset" type="submit">
                                <i class="fas fa-search fs-6"></i>
                            </button>
                        </form>
                    </div> 

                    <!-- Create button -->
                    <div class="col-md-3 text-end">
                        <a href="{{ route('users.create') }}" class="btn btn-sm btn-primary mb-0">Create a User</a>
                    </div>

                </div>
            </div>
            <!-- Card header END -->

            <!-- Card body START -->
            <div class="card-body px-0">
                <div class="table-responsive border-0">
                    <table id="myTable" class="display table table-dark-gray align-middle p-4 mb-0 table-hover">
                        <thead>
                            <tr>
                                <th>Profile</th>
                                <th>Email</th>
                                <th>Mobile No</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td>
                                        @if($user->profile)
                                            <img src="{{ asset($user->profile) }}" alt="Profile" width="40" height="40" class="rounded-circle">
                                        @else
                                            <img src="{{ asset('images/default.png') }}" width="40" height="40" class="rounded-circle" alt="No Image">
                                        @endif
                                        {{ $user->name }}
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->mobile_no ?? '-' }}</td> 

                                    <!-- Role -->
                                    <td>
                                        @if($user->role === 'admin')
                                            <span class="btn btn-sm btn-primary rounded-pill px-3 py-1">{{ ucfirst($user->role) }}</span>
                                        @else
                                            <span class="btn btn-sm btn-info rounded-pill px-3 py-1">{{ ucfirst($user->role) }}</span>
                                        @endif
                                    </td> 

                                    <!-- Status -->
                                    <td>
                                        @if($user->status)
                                            <span class="btn btn-sm btn-success rounded-pill px-3 py-1">Active</span>
                                        @else
                                            <span class="btn btn-sm btn-green rounded-pill px-3 py-1">Inactive</span>
                                        @endif
                                    </td> 

                                    <!-- Actions -->
                                    <td>
                                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No users found.</td>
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

<!-- Custom CSS for Status Buttons -->
<style>
    .btn-green {
        background-color: #28a745;
        color: #fff;
        border: none;
        transition: 0.3s;
    }
    .btn-green:hover {
        background-color: #218838;
        color: #fff;
    }

    /* Optional: adjust DataTables search input */
    #myTable_filter input {
        border-radius: 0.25rem;
        padding: 0.25rem 0.5rem;
    }
</style> 

<!-- jQuery & DataTables -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<!-- Initialize DataTables -->
<script>
$(document).ready(function () {
    $('#myTable').DataTable({
        "paging": true,
        "searching": true,
        "ordering": true,
        "order": [[1, 'asc']], // default sort by Email
        "columnDefs": [
            { "orderable": false, "targets": [0, 5] } // Disable sorting on Profile and Actions columns
        ],
        "language": {
            "search": "_INPUT_",
            "searchPlaceholder": "Search users..."
        }
    });
});
</script>

<!-- SweetAlert Delete Confirmation -->
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const forms = document.querySelectorAll('.delete-form');
    forms.forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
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
