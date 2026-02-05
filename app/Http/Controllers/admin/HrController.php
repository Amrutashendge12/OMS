<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Hr;
use Illuminate\Support\Facades\DB;

use App\Models\Admin; // Admin table to link super admin -> admin
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;


class HrController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index(Request $request)
{
    $user = Auth::user();

    $query = Hr::with('user');

    // ✅ If logged-in user is admin, only show their HRs
    if ($user->role === 'admin') {
        $query->where('owner_id', $user->id);
    }

    // ✅ If super_admin, show all HRs
    if ($request->filled('search')) {
        $search = $request->search;
        $query->whereHas('user', function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('mobile_no', 'like', "%{$search}%");
        });
    }

    $hrs = $query->latest()->get();

    return view('admin.hrs.index', compact('hrs'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $role = Auth::user()->role; // get current logged-in user's role
        return view('admin.hrs.create', compact('role'));

                //return view('admin.hrs.create');

    }

    /**
     * Store a newly created resource in storage.
     */
 public function store(Request $request)
{
    // 1️⃣ Validate input
    $validated = $request->validate([
        'name' => 'required|string|max:150',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6|confirmed',
        'gender' => 'required|in:male,female,other,not_prefer_to_say',
        'mobile_no' => 'nullable|string|max:20',
        'address' => 'nullable|string|max:255',
        'education' => 'nullable|string|max:255',
        'role' => 'required|in:admin,company_owner,hr,employee',
        'profile' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // 2️⃣ Handle profile image
    if ($request->hasFile('profile')) {
        $profile = $request->file('profile');
        $path = time() . '_' . $profile->getClientOriginalName();
        $profile->move(public_path('uploads/profile'), $path);
        $validated['profile'] = 'uploads/profile/' . $path;
    }

    // 3️⃣ Hash password
    $validated['password'] = Hash::make($validated['password']);

    // 4️⃣ Set default status
    $validated['status'] = 1;

    // 5️⃣ Transaction — Create user + HR
    DB::transaction(function () use ($validated) {

        // Create the user first
        $user = User::create($validated);

        // If HR, create the HR record
        if ($validated['role'] === 'hr') {
            Hr::create([
                'user_id' => $user->id,
                'company_id' => Auth::id(),
                'owner_id' => Auth::id(), // current admin creating HR
            ]);
        }
    });

    // 6️⃣ Redirect
    return redirect()->route('hrs.index')
                     ->with('success', ucfirst($validated['role']) . ' created successfully.');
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
   public function edit($hr_id)
{
    
    // 1️⃣ Find the HR record with its related user
    $hr = Hr::with('user')->findOrFail($hr_id);

    // 2️⃣ Pass HR + related User data to the view
    return view('admin.hrs.edit', compact('hr'));
}



    /**
     * Update the specified resource in storage.
     */
     public function update(Request $request, $hr_id)
{
    // 1️⃣ Find the HR record with its user
    $hr = Hr::with('user')->findOrFail($hr_id);
    $user = $hr->user;

    // 2️⃣ Validate input
    $validated = $request->validate([
        'name' => 'required|string|max:150',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'mobile_no' => 'nullable|string|max:20',
        'gender' => 'required|in:male,female,other,not_prefer_to_say',
        'address' => 'nullable|string|max:255',
        'education' => 'nullable|string|max:255',
        'role' => 'required|in:admin,company_owner,hr,employee',
        'profile' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // 3️⃣ Handle profile image
    if ($request->hasFile('profile')) {
        $profile = $request->file('profile');

        // Delete old profile if exists
        if ($user->profile && file_exists(public_path($user->profile))) {
            unlink(public_path($user->profile));
    }

        $path = time() . '_' . $profile->getClientOriginalName();
        $profile->move(public_path('uploads/profile'), $path);
        $validated['profile'] = 'uploads/profile/' . $path;
}

    // 4️⃣ Update user record
    $user->update($validated);

    // Optional: update HR metadata if needed
    // $hr->update([
    //     'company_id' => $request->company_id ?? $hr->company_id,
    //     'owner_id' => Auth::id(),
    // ]);

    return redirect()->route('hrs.index')->with('success', 'HR updated successfully.');
}

    /**
     * Remove the specified resource from storage.
     */
   /**
 * Remove the specified resource from storage.
 */
public function destroy($hr_id)
{
    // Use transaction to ensure both tables are updated
    DB::transaction(function () use ($hr_id) {
        //  Find HR with related User
        $hr = Hr::with('user')->findOrFail($hr_id);
        $user = $hr->user;

        // Delete profile image if exists
        if ($user && $user->profile && file_exists(public_path($user->profile))) {
            unlink(public_path($user->profile));
        }

        // Delete HR record
        $hr->delete();

        // Delete User record
        if ($user) {
            $user->delete();
        }
    });

    return redirect()->route('hrs.index')
                     ->with('success', 'HR deleted successfully.');
}

}
