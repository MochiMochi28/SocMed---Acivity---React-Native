<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PostComment extends Model
{
    use SoftDeletes;
    protected $fillable = ['post_id', 'created_by', 'comment'];

    public function users(){
        return $this->belongsTo(User::class, 'created_by');
    }
    public function post(){
        return $this->belongsTo(Post::class);
    }
}
