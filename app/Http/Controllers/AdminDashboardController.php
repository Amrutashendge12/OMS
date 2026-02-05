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
        $role = $user->role;

        $adminCount = \App\Models\User::where('role', 'admin')->count();
        $hrCount = \App\Models\User::where('role', 'hr')->count();
        $employeeCount = \App\Models\User::where('role', 'employee')->count();

           // Latest 5 admins
        $adminsGet = \App\Models\User::where('role', 'admin')
                  ->orderBy('created_at', 'desc')
                  ->take(5)
                  ->get();
        
        $hrQuery= Hr::with('user');
        if ($user->role === 'admin') 
        {
            $hrQuery->where('owner_id', $user->id);
        }

        $hrsGet= $hrQuery->latest()->take(5)->get();
        $hcount= $hrQuery->count();
        $employeeQuery = Employee::with(['user', 'hr']);

        if ($user->role === 'admin') 
        {
                $hrIds = Hr::withTrashed()->where('owner_id', $user->id)->pluck('user_id');
                if ($hrIds->isNotEmpty()) 
                {
                    $employeeQuery->whereIn('hr_id', $hrIds);
                } 
                else 
                {
                    $employeeQuery->whereRaw('1 = 0'); // no employees if no HRs
                }
        }   
        elseif ($user->role === 'hr') 
        {
            $employeeQuery->where('hr_id', $user->id);
        }

    $employeesGet  = $employeeQuery->latest()->take(5)->get();
    $ecount=$employeeQuery->count();
   
    $attendances = DB::table('attendances')
    ->select(
        DB::raw('DATE(date) as attendance_date'),
        DB::raw('SEC_TO_TIME(SUM(TIME_TO_SEC(duration))) as total_duration')
    )
    ->where('user_id', Auth::id())
    ->groupBy(DB::raw('DATE(date)'))
    ->orderBy('attendance_date', 'ASC')
    ->get();

        return view('admin.dashboard',compact('role','adminCount','hrCount','employeeCount','adminsGet','employeesGet','hrsGet','hcount','ecount','attendances'));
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
