<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;


     protected $table = 'employees'; // your table name

    // Custom primary key
    protected $primaryKey = 'employee_id';

    protected $fillable = [
        'user_id',
        'company_id',
        'hr_id',
        'designation',
        'salary',
        'join_date',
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
