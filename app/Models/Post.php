<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes;
    protected $fillable=['created_by', 'description'];

    public function user(){
        return $this->belongsTo(User::class, 'created_by');
    }
    public function post_comments(){
        return $this->hasMany(PostComment::class, 'created_by');
    }

    public function item_post(){
        return $this->hasMany(ItemPost::class);
    }
}
