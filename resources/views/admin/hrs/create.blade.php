@extends('admin.layouts.app')

@section('content')
@if($role === 'admin')

<div class="page-content">
    <div class="page-content-wrapper border">

        <div class="row mb-4">
            <div class="col-12">
                <h1 class="h3">Create Hrs</h1>
            </div>
        </div>

        <div class="card bg-transparent">
            <div class="card-body">
                <form action="{{ route('hrs.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Full Name</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control">
                            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control">
                            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Mobile No</label>
                            <input type="text" name="mobile_no" value="{{ old('mobile_no') }}" class="form-control">
                            @error('mobile_no') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Gender</label>
                            <select name="gender" class="form-control">
                                <option value="">Select</option>
                                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="not_prefer_to_say" {{ old('gender') == 'not_prefer_to_say' ? 'selected' : '' }}>Not Prefer to Say</option>
                            </select>
                            @error('gender') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Address</label>
                            <textarea name="address" class="form-control">{{ old('address') }}</textarea>
                            @error('address') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Education</label>
                            <input type="text" name="education" value="{{ old('education') }}" class="form-control">
                            @error('education') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Role</label>
                            <select class="form-select" name="role">
                                <option value="">Select Role</option>
                                <option value="hr" {{ old('role') == 'hr' ? 'selected' : '' }}>Hr</option>
                            </select>
                            @error('role') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Profile Image</label>
                            <input type="file" name="profile" class="form-control">
                            @error('profile') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                            @error('password') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Create</button>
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
