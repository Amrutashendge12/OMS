@extends('admin.layouts.app')

@section('content')
<div class="page-content">
    <div class="page-content-wrapper border">
        <!-- Title -->
        <div class="row">
            <div class="col-12">
                <h1 class="h3 mb-2 mb-sm-0">HRs</h1>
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
                            <input class="form-control bg-transparent" type="search" name="search" placeholder="Search HRs..." value="{{ request('search') }}">
                            <button class="bg-transparent p-2 position-absolute top-50 end-0 translate-middle-y border-0 text-primary-hover text-reset" type="submit">
                                <i class="fas fa-search fs-6"></i>
                            </button>
                        </form>
                    </div>

                    <!-- Create button -->
                    <div class="col-md-3 text-end">
                        <a href="{{ route('hrs.create') }}" class="btn btn-sm btn-primary mb-0">Create a HR</a>
                    </div>

                </div>
            </div>
            <!-- Card header END -->

            <!-- Card body START -->
            <div class="card-body px-0">
                <div class="table-responsive border-0">
                    <table id="hrTable" class="display table table-dark-gray align-middle p-4 mb-0 table-hover">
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
                            @forelse ($hrs as $hr)
                                <tr>
                                    <td>
                                        @if($hr->user->profile)
                                            <img src="{{ asset($hr->user->profile) }}" alt="Profile" width="40" height="40" class="rounded-circle">
                                        @else
                                            <img src="{{ asset('images/default.png') }}" width="40" height="40" class="rounded-circle" alt="No Image">
                                        @endif
                                        {{ $hr->user->name }}
                                    </td>
                                    <td>{{ $hr->user->email }}</td>
                                    <td>{{ $hr->user->mobile_no ?? '-' }}</td>
                                    <td><span class="badge bg-info">{{ ucfirst($hr->user->role) }}</span></td>
                                    <td>
                                        @if($hr->user->status)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('hrs.edit' , $hr->hr_id) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('hrs.destroy', $hr->hr_id) }}" method="POST" class="d-inline delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No HRs found.</td>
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

<!-- DataTables CSS & JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<!-- Initialize DataTables -->
<script>
$(document).ready(function () {
    $('#hrTable').DataTable({
        "paging": true,
        "searching": true,
        "ordering": true,
        "order": [[1, 'asc']], // default sort by Email
        "columnDefs": [
            { "orderable": false, "targets": [0, 5] } // Disable sorting on Profile and Actions
        ],
        "language": {
            "search": "_INPUT_",
            "searchPlaceholder": "Search HRs..."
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
                text: "This HR will be deleted!",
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
