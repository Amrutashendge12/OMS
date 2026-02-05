<?php


namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Hr;
use App\Models\Employee;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
    */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Employee::with(['user', 'hr']);

        if ($user->role === 'admin') {
            $hrIds = Hr::withTrashed()->where('owner_id', $user->id)->pluck('user_id'); // FIXED

            if ($hrIds->isNotEmpty()) {
                $query->whereIn('hr_id', $hrIds);
            } else {
                $query->whereNull('employee_id');
            }
        } elseif ($user->role === 'hr') {
            $query->where('hr_id', $user->id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('mobile_no', 'like', "%{$search}%");
            });
        }

        $employees = $query->latest()->paginate(10);

        return view('admin.employees.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
   public function create()
    {
        $role = Auth::user()->role; // get logged-in user's role
        return view('admin.employees.create', compact('role'));

               // return view('admin.employees.create');

    }


    /**
     * Store a newly created resource in storage.
    */
    public function store(Request $request)
    {
        $validRoles = ['employee', 'teamleader', 'branch_manager'];

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'gender' => 'required|in:male,female,other,not_prefer_to_say',
            'mobile_no' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'education' => 'nullable|string|max:255',
            'role' => 'required|in:' . implode(',', $validRoles),
            'profile' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'designation' => 'required|string|max:150',
            'salary' => 'required|numeric|min:0',
            'date_of_birth' => 'nullable|date',
            'department' => 'nullable|string|max:150',
            'exit_date' => 'nullable|date',
            'join_date' => 'required|date|after_or_equal:today', // ← only today or future
        ]);

        // Handle profile image
        if ($request->hasFile('profile')) {
            $file = $request->file('profile');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/profile'), $filename);
            $validated['profile'] = 'uploads/profile/' . $filename;
        }

        $validated['password'] = Hash::make($validated['password']);
        $validated['status'] = 1;

        DB::transaction(function () use ($validated, $validRoles) {
            $authUser = Auth::user();

            $role = in_array($validated['role'], $validRoles) ? $validated['role'] : 'employee';

            $user = User::create(array_merge($validated, ['role' => $role]));

            $hrId = null;
            if ($authUser->role === 'hr') {
                $hrId = $authUser->id;
            } elseif ($authUser->role === 'admin') {
                $firstHr = User::where('role', 'hr')->first();
                $hrId = $firstHr ? $firstHr->id : null;
            }

            Employee::create([
                'user_id' => $user->id,
                'company_id' => $authUser->id,
                'hr_id' => $hrId,
                 'designation' => $validated['designation'] ?? null,
                 'salary' => $validated['salary'] ?? null,
                 'join_date' => $validated['join_date'] ?? now()->format('Y-m-d'),
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                 'department' => $validated['department'] ?? null,
                 'exit_date' => $validated['exit_date'] ?? null,
            ]);
        });

        return redirect()->route('employees.index')
                        ->with('success', 'Employee created successfully.');
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // Find the employee with related user info
         $employee = Employee::findOrFail($id);

        // Get the logged-in user's role
        $role = Auth::user()->role; // adjust if your role column name is different
        return view('admin.employees.edit', compact('employee', 'role'));
        
        //$employee = Employee::with('user', 'hr')->findOrFail($id);    
        //return view('admin.employees.edit', compact('employee'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, $id)
    {
        $employee = Employee::with('user')->findOrFail($id);

        // Validate input
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email,' . $employee->user->id,
            'password' => 'nullable|min:6|confirmed',
            'gender' => 'required|in:male,female,other,not_prefer_to_say',
            'mobile_no' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'education' => 'nullable|string|max:255',
            'profile' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'role' => 'required|in:employee,teamleader,branch_manager',
            'hr_id' => 'nullable|exists:users,id',

            'designation' => 'required|string|max:150',  
            'salary' => 'nullable|numeric|min:0',
            'join_date' => 'nullable|date',
            'date_of_birth' => 'nullable|date',
            'department' => 'nullable|string|max:150',
            'exit_date' => 'nullable|date',
        ]);

        // Handle profile image upload
        if ($request->hasFile('profile')) {
            $file = $request->file('profile');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/profile'), $filename);
            $validated['profile'] = 'uploads/profile/' . $filename;
        }

        // Update user
        $user = $employee->user;
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->gender = $validated['gender'] ?? $user->gender;
        $user->mobile_no = $validated['mobile_no'] ?? $user->mobile_no;
        $user->address = $validated['address'] ?? $user->address;
        $user->education = $validated['education'] ?? $user->education;
        $user->role = $validated['role']; // <-- Update role

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        if (!empty($validated['profile'])) {
            $user->profile = $validated['profile'];
        }

        $user->save();

        // Update employee record (especially hr_id)
        $employee->update([
            'hr_id' => $validated['hr_id'] ?? $employee->hr_id,
            'designation' => $validated['designation'],
            'salary' => $validated['salary'],
            'join_date' => $validated['join_date'],
            'date_of_birth' => $validated['date_of_birth'] ?? $employee->date_of_birth,
            'department' => $validated['department'] ?? $employee->department,
            'exit_date' => $validated['exit_date'] ?? $employee->exit_date,

        ]);

        return redirect()->route('employees.index')
                        ->with('success', 'Employee updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(string $id)
    {
        $user = Auth::user();

        // Allow only Admin and HR to delete employees
        if (!in_array($user->role, ['admin', 'hr'])) {
            abort(403, 'Unauthorized Access');
        }

        $employee = Employee::findOrFail($id);

        // HR can delete only their own employees
        if ($user->role === 'hr' && $employee->hr_id !== $user->id) {
            abort(403, 'You can only delete your assigned employees');
        }

        // Optional: delete related user record (if exists)
        if ($employee->user) {
            $employee->user->delete();
        }

        // Delete employee record
        $employee->delete();

        return redirect()->back()->with('success', 'Employee deleted successfully.');
    }

}
