<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use HasFactory, SoftDeletes;


     protected $table = 'employees'; // your table name

    // Custom primary key
    protected $primaryKey = 'employee_id';
    protected $dates = ['deleted_at'];
    public $timestamps = false; // or false if no updated_at column


    protected $fillable = [
        'user_id',
        'company_id',
        'hr_id',
        'date_of_birth',
        'designation', 
        'salary',    
        'department',  
        'join_date',  
        'exit_date',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function hr()
    {
        return $this->belongsTo(Hr::class, 'hr_id');
    }
}
