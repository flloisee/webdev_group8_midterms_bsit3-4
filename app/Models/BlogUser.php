<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogUser extends Model
{
    public $timestamps = false; // excludes created_at and updated_at
    protected $fillable = [
        'name',
        'email',
        'status'
    ];

    public function blog() {
        return $this->hasMany(Blog::class, 'user_id'); // second arg tells laravel or Eloquent (idrk which) to not guess the FK, and use the one I gave it 
        // used for user posted blogs count
    }

    public function statusInfo() {
        return $this->belongsTo(Status::class, 'status');
    }
}
