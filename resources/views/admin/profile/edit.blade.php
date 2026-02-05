@extends('admin.layouts.app')

@section('content')
<div class="page-content">
    <div class="page-content-wrapper border">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="h3">My Profile</h1>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Update Profile</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" placeholder="Enter full name">
                            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" placeholder="Enter email">
                            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Mobile No</label>
                            <input type="text" name="mobile_no" value="{{ old('mobile_no', $user->mobile_no) }}" class="form-control" placeholder="Enter mobile number">
                            @error('mobile_no') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="">Select Gender</option>
                                <option value="male" {{ strtolower(old('gender', $user->gender)) == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ strtolower(old('gender', $user->gender)) == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="not_prefer_to_say" {{ strtolower(old('gender', $user->gender ?? '')) == 'not_prefer_to_say' ? 'selected' : '' }}>Not Prefer to Say</option>
                            </select>
                            @error('gender') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control" rows="3" placeholder="Enter address">{{ old('address', $user->address) }}</textarea>
                            @error('address') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Education</label>
                            <input type="text" name="education" value="{{ old('education', $user->education) }}" class="form-control" placeholder="Enter education">
                            @error('education') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Profile Image</label>
                            <input type="file" name="profile" class="form-control">
                            @error('profile') <div class="text-danger">{{ $message }}</div> @enderror

                            @if ($user->profile)
                                <div class="mt-2">
                                    <img src="{{ asset($user->profile) }}" width="120" class="img-thumbnail" alt="Profile Image">
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-start gap-2">
                        <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i> Update</button>
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary"><i class="bi bi-x-circle me-1"></i> Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: '{{ session('success') }}',
        confirmButtonColor: '#3085d6',
    });
</script>
@endif
@endsection
