<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Image extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'title',
        'url'
    ];

    public function item_post(){
        return $this->morphMany(ItemPost::class, "item");
    }
}
