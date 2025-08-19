<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
    //

    protected $table = 'leaves';

    protected $fillable = [
        'user_id',
        'type_of_leave',
        'description',
        'from_date',
        'to_date',
        'approval_status',

    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
