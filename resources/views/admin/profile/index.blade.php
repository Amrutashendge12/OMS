@extends('admin.layouts.app')

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <h2 class="mb-4">My Profile</h2>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="row g-4 align-items-center">
                    <!-- Profile Image -->
                    <div class="col-md-4 text-center">
                        <div class="avatar avatar-xl position-relative">
                            <img src="{{ $user->profile ? asset('storage/' . $user->profile) : asset('assets/images/avatar/default.jpg') }}" 
                                 class="rounded-circle shadow" 
                                 alt="Profile Image" 
                                 width="150" height="150">
                        </div>
                        <h4 class="mt-3">{{ $user->name }}</h4>
                        <p class="text-muted">{{ $user->email }}</p>
                    </div>

                    <!-- Profile Info -->
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-sm-6 mb-3">
                                <strong>Mobile No:</strong>
                                <p>{{ $user->mobile_no ?? '-' }}</p>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <strong>Gender:</strong>
                                <p>{{ ucfirst($user->gender) ?? '-' }}</p>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <strong>Address:</strong>
                                <p>{{ $user->address ?? '-' }}</p>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <strong>Education:</strong>
                                <p>{{ $user->education ?? '-' }}</p>
                            </div>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="btn btn-primary mt-3">
                            <i class="bi bi-pencil"></i> Edit Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
