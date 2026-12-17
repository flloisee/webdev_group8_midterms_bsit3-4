<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogUser extends Model
{
    use HasFactory, SoftDeletes;

    public $timestamps = false;

    protected $fillable = ['name', 'email', 'status'];

    public function blog()
    {
        return $this->hasMany(Blog::class, 'user_id');
    }

    public function statusInfo()
    {
        return $this->belongsTo(Status::class, 'status');
    }
}
