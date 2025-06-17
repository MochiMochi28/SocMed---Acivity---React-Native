<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemPost extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable=[
        'post_id', 
        'media_type',
        'media_id',
        'description'
    ];

    public function media()
    {
        return $this->morphTo();
    }
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
    public function video()
    {
        return $this->belongsToMany(Video::class);
    }
    public function image()
    {
        return $this->belongsToMany(Image::class);
    }


}