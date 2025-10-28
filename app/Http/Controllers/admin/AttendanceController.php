<?php

namespace App\Http\Controllers\admin;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;

use App\Models\Employee;


class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
 /*  public function index()
{
    $user = Auth::user();

    // Get attendances only for logged-in user
    $attendances = Attendance::where('user_id', $user->id)
        ->get();

    return view('admin.attendances.index', compact('attendances'));
}*/
public function index()
{
    $user = Auth::user();

    $attendances = Attendance::where('user_id', $user->id)
        ->select(
            DB::raw('DATE(date) as attendance_date'),
            DB::raw('SUM(duration) as total_duration')
        )
        ->groupBy('attendance_date')
        ->get()
        ->map(function($item) {
            return [
                'attendance_date' => $item->attendance_date, // already YYYY-MM-DD from DB
                'total_duration' => (float) $item->total_duration,
            ];
        })
        ->toArray(); // convert to plain array

    return view('dashboard', compact('attendances'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.attendances.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

         //$today = date('Y-m-d');
          $today = Carbon::now()->toDateString();
        // $currentTime = $request->current_time ?? date('H:i:s');
        $currentTime =  Carbon::now()->format('H:i:s');

        // Get today's attendance for this user
        $attendance = Attendance::where('user_id', $user->id)
                        ->where('date', $today)
                        ->latest()
                        ->first();

       
        if (!$attendance ||  ($attendance && ($attendance->check_out))  )
        {
            Attendance::create([
                'user_id' => $user->id,
                'date' => $today,
                'check_in' => $currentTime,
            ]);

            return back()->with('success', 'Check-in successful!');
        }

        if ($attendance && !$attendance->check_out) 
        {
             $endOfDay = strtotime('23:59:59');
            $now = strtotime($currentTime);

            if ($now <= $endOfDay) {
            // Calculate duration between check-in and check-out
            $duration = $this->calculateDuration($attendance->check_in, $currentTime);

            $attendance->update([
                'check_out' => $currentTime,
                'duration' => $duration,
            ]);

                if($duration < '08:00:00')
                {
                        return back()->with('not 8 hours complte');
                }
                return back()->with('success', 'Check-out successful!');
               
            } 
            else 
            {
                $attendance->update([
                    'check_out' => null,
                    'duration' => null,
                ]);
             
                $nextDay = date('Y-m-d', strtotime($today . ' +1 day'));

                Attendance::create([
                        'user_id' => $user->id,
                        'date' => $nextDay,
                       // 'check_in' => '00:00:00',
                ]);

                 return back()->with('info', 'New day started automatically — check-in added for next day.');
            }

        }
        return back()->with('info', 'You have already completed attendance for today!');
    }


    private function calculateDuration($checkIn, $checkOut)
    {
        $checkInTime = strtotime($checkIn);
        $checkOutTime = strtotime($checkOut);

        $seconds = $checkOutTime - $checkInTime;

        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $secs = $seconds % 60;

        return sprintf('%02d:%02d:%02d', $hours, $minutes,$secs); // Format → HH:MM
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
