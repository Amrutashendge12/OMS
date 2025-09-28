<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;

    protected $table = 'admins'; // Table name

    protected $fillable = [
        'user_id',
        'created_by', // super admin who created this admin
    ];
}
