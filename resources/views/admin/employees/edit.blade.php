@extends('admin.layouts.app')

@section('content')
<div class="page-content">
    <div class="page-content-wrapper border">

        <div class="row mb-4">
            <div class="col-12">
                <h1 class="h3">Edit Employee</h1>
            </div>
        </div>

        <div class="card bg-transparent">
            <div class="card-body">
                <form action="{{ route('employees.update', $employee->employee_id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Full Name</label>
                            <input type="text" name="name" value="{{ old('name', $employee->user->name) }}" class="form-control">
                            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ old('email', $employee->user->email) }}" class="form-control">
                            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Mobile No</label>
                            <input type="text" name="mobile_no" value="{{ old('mobile_no', $employee->user->mobile_no) }}" class="form-control">
                            @error('mobile_no') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Gender</label>
                            <select name="gender" class="form-control">
                                <option value="">Select</option>
                                <option value="male" {{ strtolower(old('gender', $employee->user->gender)) == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ strtolower(old('gender', $employee->user->gender)) == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ strtolower(old('gender', $employee->user->gender)) == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('gender') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Date of Birth</label>
                            <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $employee->date_of_birth) }}" class="form-control">
                            @error('date_of_birth') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Address</label>
                            <textarea name="address" class="form-control">{{ old('address', $employee->user->address) }}</textarea>
                            @error('address') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Education</label>
                            <input type="text" name="education" value="{{ old('education', $employee->user->education) }}" class="form-control">
                            @error('education') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
  
                         <!--  Designation -->
                        <div class="col-md-4 mb-3">
                            <label>Designation</label>
                            <input type="text" name="designation" value="{{ old('designation', $employee->designation) }}" class="form-control" required>
                            @error('designation') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <!-- Salary -->
                        <div class="col-md-4 mb-3">
                            <label>Salary</label>
                            <input type="number" name="salary" value="{{ old('salary', $employee->salary) }}" class="form-control" step="0.01" required>
                            @error('salary') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <!-- Join Date -->
                        <div class="col-md-4 mb-3">
                            <label>Join Date</label>
                            <input type="date" name="join_date" value="{{ old('join_date', $employee->join_date) }}" min="{{ date('Y-m-d') }}" class="form-control" required>
                            @error('join_date') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Designation</label>
                            <input type="text" name="designation" value="{{ old('designation', $employee->designation) }}" class="form-control">
                            @error('designation') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Department</label>
                            <select name="department" class="form-select">
                                <option value="">Select Department</option>
                                <option value="IT" {{ old('department', $employee->department) == 'IT' ? 'selected' : '' }}>IT</option>
                                <option value="HR" {{ old('department', $employee->department) == 'HR' ? 'selected' : '' }}>HR</option>
                                <option value="Finance" {{ old('department', $employee->department) == 'Finance' ? 'selected' : '' }}>Finance</option>
                                <option value="Marketing" {{ old('department', $employee->department) == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                            </select>
                            @error('department') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Salary</label>
                            <input type="number" step="0.01" name="salary" value="{{ old('salary', $employee->salary) }}" class="form-control">
                            @error('salary') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Join Date</label>
                            <input type="date" name="join_date" value="{{ old('join_date', $employee->join_date) }}" class="form-control">
                            @error('join_date') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Exit Date</label>
                            <input type="date" name="exit_date" value="{{ old('exit_date', $employee->exit_date) }}" class="form-control">
                            @error('exit_date') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>    
                                 
                        <div class="col-md-6 mb-3">
                            <label>Role</label>
                            <select class="form-select" name="role">
                                <option value="">Select Role</option>
                                <option value="branch_manager" {{ old('role', $employee->user->role) == 'branch_manager' ? 'selected' : '' }}>Branch Manager</option>
                                <option value="teamleader" {{ old('role', $employee->user->role) == 'teamleader' ? 'selected' : '' }}>Team Leader</option>
                                <option value="employee" {{ old('role', $employee->user->role) == 'employee' ? 'selected' : '' }}>Employee</option>
                            </select>
                            @error('role') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="1" {{ old('status', $employee->user->status) == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status', $employee->user->status) == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Profile Image</label>
                            <input type="file" name="profile" class="form-control">
                            @error('profile') <div class="text-danger">{{ $message }}</div> @enderror

                            @if ($employee->user->profile)
                                <div class="mt-2">
                                    <img src="{{ asset($employee->user->profile) }}" width="100" class="rounded border" alt="Current Image">
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Back</a>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>
@endsection
