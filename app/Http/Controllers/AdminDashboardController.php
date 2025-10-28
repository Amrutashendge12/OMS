<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Hr;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Attendance;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index(Request $request)
    {
            $user = Auth::user();

        $adminCount = \App\Models\User::where('role', 'admin')->count();
        $hrCount = \App\Models\User::where('role', 'hr')->count();
        $employeeCount = \App\Models\User::where('role', 'employee')->count();

                $hrQuery= Hr::with('user');
        if ($user->role === 'admin') 
        {
            $hrQuery->where('owner_id', $user->id);
        }

        $hrsGet= $hrQuery->latest()->get();

       $attendances = DB::table('attendances')
    ->select(
        DB::raw('DATE(date) as attendance_date'),
        DB::raw('SEC_TO_TIME(SUM(TIME_TO_SEC(duration))) as total_duration')
    )
    ->where('user_id', Auth::id())
    ->groupBy(DB::raw('DATE(date)'))
    ->orderBy('attendance_date', 'ASC')
    ->get();

        return view('admin.dashboard',compact('adminCount','hrCount','employeeCount','attendances','hrsGet'));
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
        //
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
