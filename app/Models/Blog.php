<?php

namespace App\Models;

use App\Enums\BlogCategory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    public function blog_user() {
        return $this->belongsTo(BlogUser::class, 'user_id'); // used to get the author name, how do models handle everything I swear I do this manually with nodejs
    }

    protected $fillable = [
        'user_id', 'title','description','body','category','tag',
    ] ;

    protected $casts = [
        'category' => BlogCategory::class
    ];

    public function categoryLabel(): string {
        return $this->category?->label() ?? 'General';
    }
}
