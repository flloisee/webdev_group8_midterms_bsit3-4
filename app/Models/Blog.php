<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    public function blog_user() {
        return $this->belongsTo(BlogUser::class, 'user_id'); // used to get the author name, how do models handle everything I swear I do this manually with nodejs
    }
}
