<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserProfile extends Model
{
    use SoftDeletes;
    protected $fillable=[
        'user_id',
        'profile_picture',
        'cover',
        'bio',
        'first_name',
        'last_name',
        'birth_date',
        'nickname'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
