<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Hr;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AdminDashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $adminCount = \App\Models\User::where('role', 'admin')->count();
    $hrCount = \App\Models\User::where('role', 'hr')->count();
    $employeeCount = \App\Models\User::where('role', 'employee')->count();

    // Get latest 5 admins
    $adminsGet = \App\Models\User::where('role', 'admin')
                  ->orderBy('created_at', 'desc')
                  ->take(5)
                  ->get();

     // Get latest 5 HRs
    $hrsGet = \App\Models\User::where('role', 'hr')
                    ->orderBy('created_at', 'desc')
                    ->take(5)
                    ->get();

    // Get latest 5 employees
    $employeesGet = \App\Models\User::where('role', 'employee')
                    ->orderBy('created_at', 'desc')
                    ->take(5)
                    ->get();  
    return view('admin.dashboard', compact('adminCount','hrCount','employeeCount','adminsGet','hrsGet',
        'employeesGet'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         if ($request->hasFile('profile')) {
            $profile = $request->file('profile');
            $path = time() . '_' . $profile->getClientOriginalName();
            $profile->move(public_path('uploads/profile'), $path);
            $validated['profile'] = 'uploads/profile/' . $path;
        }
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         //

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
