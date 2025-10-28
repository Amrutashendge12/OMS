<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    // Table name (optional if it follows Laravel naming convention)
    protected $table = 'attendances';

        protected $primaryKey = 'attendance_id';

    // Mass assignable fields
    protected $fillable = [
        'user_id',
        'date',
        'check_in',
        'check_out',
        'duration',
    ];


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    // Relationship with Employee model
   public function employee()
{
    return $this->belongsTo(Employee::class , 'employee_id' ,'employee_id');
}


}
