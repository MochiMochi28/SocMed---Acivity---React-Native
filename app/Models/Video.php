<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Video extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'title',
        'url',
        'thumbnail'
    ];


    public function item_post(){
        return $this->morphMany(ItemPost::class, "item");
    }
}
