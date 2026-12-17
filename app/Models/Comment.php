<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = [
        "user_id",
        "blog_id",
        "message",
    ];

    public function author(){
        return $this->belongsTo(BlogUser::class, 'user_id');
    }
}
