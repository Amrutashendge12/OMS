<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Hr extends Model
{
    use SoftDeletes;
    protected $dates = ['deleted_at'];
    protected $table = 'hrs'; // your table name

    protected $primaryKey = 'hr_id'; // if your PK is hr_id

    public $timestamps = false; // or false if no updated_at column

    protected $fillable = [
        'user_id',
        'company_id',
        'owner_id',
    ];
    public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}

}
