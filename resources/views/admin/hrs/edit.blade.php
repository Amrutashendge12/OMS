@extends('admin.layouts.app')

@section('content')
 @if(auth()->user()->role === 'admin')

<div class="page-content">
    <div class="page-content-wrapper border">

        <div class="row mb-4">
            <div class="col-12">
                <h1 class="h3">Edit Hr</h1>
            </div>
        </div>

        <div class="card bg-transparent">
            <div class="card-body">
                <form action="{{ route('hrs.update', $hr->hr_id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Full Name</label>
                            <input type="text" name="name" value="{{ old('name', $hr->user->name) }}" class="form-control">
                            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ old('email', $hr->user->email) }}" class="form-control">
                            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Mobile No</label>
                            <input type="text" name="mobile_no" value="{{ old('mobile_no', $hr->user->mobile_no) }}" class="form-control">
                            @error('mobile_no') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Gender</label>
                            <select name="gender" class="form-control">
                                <option value="">Select</option>
                                <option value="male" {{ strtolower(old('gender', $hr->user->gender)) == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ strtolower(old('gender', $hr->user->gender)) == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ strtolower(old('gender', $hr->user->gender)) == 'other' ? 'selected' : '' }}>Other</option>
                                <option value="not_prefer_to_say"{{ strtolower(old('gender', $hr->user->gender)) == 'not_prefer_to_say' ? 'selected' : '' }}>Not Prefer to Say</option>
                            </select>
                            @error('gender') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Address</label>
                            <textarea name="address" class="form-control">{{ old('address', $hr->user->address) }}</textarea>
                            @error('address') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Education</label>
                            <input type="text" name="education" value="{{ old('education', $hr->user->education) }}" class="form-control">
                            @error('education') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Role</label>
                            <select class="form-select" name="role">
                                <option value="">Select Role</option>
                                <option value="admin" {{ old('role', $hr->user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="trainer" {{ old('role', $hr->user->role) == 'trainer' ? 'selected' : '' }}>Trainer</option>
                                <option value="hr" {{ old('role', $hr->user->role) == 'hr' ? 'selected' : '' }}>HR</option>
                            </select>
                            @error('role') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="1" {{ old('status', $hr->user->status) == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status', $hr->user->status) == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Profile Image</label>
                            <input type="file" name="profile" class="form-control">
                            @error('profile') <div class="text-danger">{{ $message }}</div> @enderror

                            @if ($hr->user->profile)
                                <div class="mt-2">
                                    <img src="{{ asset($hr->user->profile) }}" width="100" class="rounded border" alt="Current Image">
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('hrs.index') }}" class="btn btn-secondary">Back</a>
                    </div>

                </form>
            </div>
        </div>
         @else
            {{-- Access denied for admin or other roles --}}
            <div class="text-center mt-5">
                <div class="alert alert-danger p-5 rounded shadow-sm">
                    <h3 class="mb-3">Access Denied</h3>
                    <p>You are not authorized to access this page.</p>
                    <div class="d-flex justify-content-center mt-3">
                        <a href="{{ url('/') }}" class="btn btn-primary mt-3">Go Back Home</a>
                    </div>
                </div>
            </div>
        @endif 
    </div>
</div>
@endsection
