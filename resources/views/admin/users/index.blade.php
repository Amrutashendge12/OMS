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
                <!-- Table START -->
                <div class="table-responsive border-0">
                    <table class="table table-dark-gray align-middle p-4 mb-0 table-hover">
                        <thead>
                            <tr>
                                <th scope="col" class="border-0">Profile</th>
                                <th scope="col" class="border-0">Email</th>
                                <th scope="col" class="border-0">Mobile No</th>
                                <th scope="col" class="border-0">Role</th>
                                <th scope="col" class="border-0">Status</th>
                                <th scope="col" class="border-0 rounded-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $index => $user)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center position-relative">
												<!-- Image -->
												<div class="avatar avatar-md">
                                                     @if ($user->profile)
													<img src="{{ asset('storage/' . $user->profile) }}" class="rounded-circle" alt="">
                                                     @else
                                                        <span class="text-muted">No Image</span>
                                                    @endif
												</div>
												<div class="mb-0 ms-2">
													<!-- Title -->
													<h6 class="mb-0"><a href="#" class="stretched-link">{{ $user->name }}</a></h6>
												</div>
											</div>
                                </td>
                                <td class="text-center text-sm-start">{{ $user->email }}</td>
                                <td>{{ $user->mobile_no }}</td>
                                <td>{{ ucfirst($user->role) }}</td>
                                <td>{{ $user->status == 1 ? 'Active' : 'Inactive' }}</td>
                                <td>
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0" data-bs-toggle="tooltip" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline-block delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger-soft btn-round mb-0" data-bs-toggle="tooltip" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">No users found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- Card body END -->

            <!-- Card footer START -->
            <div class="card-footer bg-transparent p-0">
                <div class="d-sm-flex justify-content-sm-between align-items-sm-center px-2">
                    <p class="mb-0 text-center text-sm-start">
                        @if($users instanceof \Illuminate\Pagination\LengthAwarePaginator && $users->total() > 0)
                            Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} entries
                        @endif
                    </p>
                    <div>
                        @if($users instanceof \Illuminate\Pagination\LengthAwarePaginator)
                            {{ $users->links('pagination::bootstrap-5') }}
                        @endif
                    </div>
                </div>
            </div>
            <!-- Card footer END -->
        </div>
        <!-- Card END -->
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
                    text: "This user will be deactivated!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, deactivate!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // Show success message
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ session('success') }}",
                timer: 2000,
                showConfirmButton: false
            });
        @endif
    });
</script>
@endsection
