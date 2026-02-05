<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Admin; // Admin table to link super admin -> admin
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Display a listing of active users
     */
    public function index()
    {
        $users = User::where('status', 1)->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user
     */
    public function create()
    {
        $role = Auth::user()->role; // get logged-in user's role
        return view('admin.users.create', compact('role'));

        //return view('admin.users.create');
    }

    /**
     * Store a newly created user in storage
     */
    public function store(Request $request)
    {
        // Validate request
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed', // password_confirmation required
            'gender' => 'required|in:male,female,other,not_prefer_to_say',
            'mobile_no' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'education' => 'nullable|string|max:255',
            'role' => 'required|in:admin,company_owner,hr,employee', // role control
            'profile' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Handle profile image
        if ($request->hasFile('profile')) {
            $profile = $request->file('profile');
            $path = time() . '_' . $profile->getClientOriginalName();
            $profile->move(public_path('uploads/profile'), $path);
            $validated['profile'] = 'uploads/profile/' . $path;
        }

        // Hash password
        $validated['password'] = Hash::make($validated['password']);

        // Set default status to active
        $validated['status'] = 1;

        // Create user
        $user = User::create($validated);

        // Handle role hierarchy
        $currentUser = Auth::user(); // Super Admin logged in

        if ($validated['role'] === 'admin' && $currentUser->role === 'super_admin') {
            // Link Admin to Super Admin
            Admin::create([
                'user_id' => $user->id,
                'created_by' => $currentUser->id
            ]);
        }

        // You can extend this to assign company_owner, hr, employee links

        return redirect()->route('users.index')->with('success', ucfirst($validated['role']) . ' created successfully.');
    }

    /**
     * Show the form for editing a user
     */
    public function edit($id)
    {
        
        $user = User::findOrFail($id);
        $role = Auth::user()->role; // Get logged-in user's role
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email,' . $id,
            'mobile_no' => 'nullable|string|max:20',
            'gender' => 'required|in:male,female,other,not_prefer_to_say',
            'address' => 'nullable|string|max:255',
            'education' => 'nullable|string|max:255',
            'role' => 'required|in:admin,company_owner,hr,employee',
            'profile' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Handle profile image upload (same as store method)
        if ($request->hasFile('profile')) {
            $profile = $request->file('profile');

            // Optional: delete old profile if exists
            if ($user->profile && file_exists(public_path($user->profile))) {
                unlink(public_path($user->profile));
            }

            $path = time() . '_' . $profile->getClientOriginalName();
            $profile->move(public_path('uploads/profile'), $path);
            $validated['profile'] = 'uploads/profile/' . $path;
        }

        // Fill user data and save
        $user->fill($validated);
        $user->save();

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    /**
     * Soft delete (deactivate) user
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->status = 0;
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deactivated successfully.');
    }

    /**
     * List inactive users
     */
    public function inactive()
    {
        $users = User::where('status', 'inactive')->paginate(10);
        return view('admin.users.inactive', compact('users'));
    }

    /**
     * Activate a user
     */
    public function activate($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'active';
        $user->save();

        return redirect()->route('users.inactive')->with('success', 'User activated successfully.');
    }
}
