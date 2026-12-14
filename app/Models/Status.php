<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Status extends Model
{
    use HasFactory;
    protected $fillable = ['display_name'];

    public function blog_user() {
        return $this->hasMany(BlogUser::class, 'status');
    }
}
