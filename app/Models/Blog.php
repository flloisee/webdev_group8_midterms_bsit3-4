<?php

namespace App\Models;

use App\Enums\BlogCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
    use SoftDeletes;

    public function blog_user()
    {
        return $this->belongsTo(BlogUser::class, 'user_id')->withTrashed();
    }

    public function comments() {
        return $this->hasMany(Comment::class,'blog_id')->latest();
    }

    protected $fillable = [
        'user_id', 'title', 'description', 'body', 'category', 'tag',
    ];

    protected $casts = [
        'category' => BlogCategory::class
    ];

    public function categoryLabel(): string
    {
        return $this->category?->label() ?? 'General';
    }
}
